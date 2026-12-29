<?php

namespace App\Services;

use App\Models\ActivityFine;
use App\Models\CurriculumItem;
use App\Models\EasyActivity;
use App\Models\FinheroLibraryModule;
use App\Models\LearningProgress;
use App\Models\LoginPracticeAttempt;
use App\Models\LoginQuizAttempt;
use App\Models\Transfer;
use App\Models\User;
use App\Support\CalendarTitle;
use App\Support\FinheroTaskCatalog;
use App\Support\Learning;
use App\Support\Missions;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * What a tutor sees of the work of their students (Daniel, 2026-12-26: "el tutor es importante y él ve todo"): what each
 * one has to do this month and how it is going, and everything they have done and learned.
 *
 * month() is for all the students of a tutor at once, in the same few queries for one class or for ten. What counts as
 * done is what the fine and the badge say (ActivityFineService::pending(), BadgeCalculatorService): a month's Required
 * missions are one choice, the Emergency Fund is done once it is open, the donation once its order is set up.
 */
class StudentWork
{
    /** What a kind of activity is called in the list of everything done. */
    private const AREAS = [
        'library_' => 'Library', 'task_' => 'FinHero', 'easy_' => 'Mission', 'exam_' => 'Exam', 'referendum' => 'City Hall',
        'game-' => 'Holistonomy', 'maths-' => 'Maths', 'graphs-' => 'Economics graphs', 'pisa-' => 'PISA practice',
        'talk-' => 'Language School', 'city-' => 'Discover the city', 'invest-' => 'Investments', 'news-' => 'Kiosk',
    ];

    /**
     * This month's activities: student id => rows, the Required ones first, then by their last day. A row's state is
     *  done | open (still time) | later (hasn't begun) | extended (the tutor gave more time) | fined | missed (not done)
     *  | autopilot | joined (began before the student came).
     *
     * @return array<int, Collection<int, object{title: string, required: bool, event: int, first: Carbon, last: Carbon, state: string, at: ?Carbon, until: ?Carbon, fine: ?float}>>
     */
    public static function month(Collection $students, ?Carbon $now = null): array
    {
        $now ??= now();
        $from = $now->copy()->startOfMonth();
        $ids = $students->pluck('id');
        $classes = DB::table('calendar_events')->whereIn('classId', $students->pluck('grade')->filter()->unique()->values())
            ->where('start', '<=', $now->copy()->endOfMonth())->where('end', '>', $from)->whereColumn('end', '>', 'start')
            ->orderBy('end')->orderBy('id')->get()
            ->reject(fn ($event) => CalendarSync::isNotice($event))
            ->groupBy('classId')->map(fn (Collection $events) => ActivityFineService::once($events));
        $events = $classes->flatMap(fn ($activities) => $activities->flatMap(fn ($one) => $one->ids))->all();
        $byStudent = fn ($query) => $query->whereIn('student_id', $ids)->get()->groupBy('student_id');

        $facts = (object) [
            'done' => $byStudent(DB::table('activity_completions')->whereIn('activity_id', $events)->orderBy('completed_at')),
            'fines' => $byStudent(ActivityFine::whereIn('calendar_event_id', $events)->where('run_end', '>', $from)),
            'extensions' => $byStudent(DB::table('assignment_extensions')->whereIn('calendar_event_id', $events)),
            'autopilots' => $byStudent(DB::table('autopilot_periods')->where('status', 'active')->whereDate('end_date', '>=', $from)),
            'accounts' => $byStudent(DB::table('bank_accounts'))->map->first(),
            'donors' => Transfer::whereIn('user_id', $ids)->where('kind', DonationService::KIND)->where('status', 'scheduled')->pluck('user_id')->flip(),
        ];

        return $students->mapWithKeys(fn (User $student) => [$student->id => $classes->get($student->grade, collect())
            ->map(fn ($activity) => self::row($student, $activity, $facts, $now))
            ->sortBy([fn ($a, $b) => $b->required <=> $a->required, fn ($a, $b) => $a->last <=> $b->last])->values()])->all();
    }

    private static function row(User $student, object $activity, object $facts, Carbon $now): object
    {
        $of = fn (string $fact, string $column = 'calendar_event_id') => $facts->$fact->get($student->id, collect())->whereIn($column, $activity->ids);
        $account = $facts->accounts->get($student->id);
        $start = Carbon::parse($activity->start);
        $end = Carbon::parse($activity->end);
        // a mission given again keeps its event: only what was done since then
        $done = $of('done', 'activity_id')->first(fn ($one) => !$activity->mission || $one->completed_at >= $activity->starts[$one->activity_id]);
        $until = ($extended = $of('extensions')->max('extended_to')) ? Carbon::parse($extended) : null;
        $fine = $of('fines')->first();

        return (object) [
            'title' => CalendarTitle::forStudent($activity->title),
            'required' => str_starts_with(strtolower((string) $activity->position), 'requir'),
            'event' => (int) $activity->id,
            'first' => $start,
            'last' => $end->copy()->subDay(),
            'at' => $done ? Carbon::parse($done->completed_at) : null,
            'until' => $until,
            'fine' => $fine ? (float) $fine->amount : null,
            'state' => match (true) {
                (bool) $done,
                $activity->title === 'Emergency Fund' && (bool) optional($account)->is_open_emergency_account,
                $activity->title === DonationService::ACTIVITY && $facts->donors->has($student->id) => 'done',
                $start->gt($now) => 'later',
                $until && $now->lt($until->copy()->addDay()->startOfDay()) && $until->gte($end->copy()->subDay()) => 'extended',
                $end->gt($now) => 'open',
                (bool) $fine => 'fined',
                $facts->autopilots->get($student->id, collect())->contains(fn ($one) => $one->start_date <= $end->copy()->subDay()->toDateString()
                    && $one->end_date >= $start->toDateString()) => 'autopilot',
                Carbon::parse(optional($account)->created_at ?? $student->created_at)->gt($start->copy()->endOfDay()) => 'joined',
                default => 'missed',
            },
        ];
    }

    /** For the list of a class: how many of this month's are done, of each kind, and how many are late. */
    public static function counts(Collection $rows): array
    {
        [$required, $optional] = $rows->partition(fn ($row) => $row->required);

        return [
            'required' => $required->count(), 'required_done' => $required->where('state', 'done')->count(),
            'optional' => $optional->count(), 'optional_done' => $optional->where('state', 'done')->count(),
            'late' => $required->whereIn('state', ['missed', 'fined'])->count(),
        ];
    }

    /**
     * Everything the student has done, the latest first, with the result where there is one; and what they have begun.
     *
     * @return Collection<int, object{at: Carbon, name: string, area: string, result: string}>
     */
    public static function everything(User $student): Collection
    {
        $modules = FinheroLibraryModule::withCount('questions')->get()->keyBy('module_key');
        $points = DB::table('finhero_student_points')->where('student_id', $student->id)->whereIn('source_type', ['library', 'task'])->get()
            ->groupBy(fn ($row) => $row->source_type . ':' . preg_replace('/_question_\d+$/', '', $row->source_key))->map(fn ($rows) => (int) $rows->sum('points_earned'));
        $progress = LearningProgress::where('student_id', $student->id)->get()->keyBy('activity');

        $done = DB::table('activity_completions')->leftJoin('calendar_events', 'calendar_events.id', '=', 'activity_completions.activity_id')
            ->where('student_id', $student->id)->orderByDesc('completed_at')->get(['activity_type', 'completed_at', 'title'])
            ->map(function ($row) use ($modules, $points, $progress, $student) {
                $key = preg_replace('/^own:/', '', (string) $row->activity_type);
                $module = str_starts_with($key, 'library_') ? $modules->get(substr($key, 8)) : null;
                $result = match (true) {
                    $module && $points->has('library:' . $module->id) => $points['library:' . $module->id] . '/' . min(10, $module->questions_count) . ' right',
                    $points->has('task:' . $key) => $points['task:' . $key] . ' points',
                    $key === 'city-posters' => 'their favourite: ' . (Wardrobe::poster($student)['text'] ?? 'not chosen'),
                    Learning::is($key) && $progress->has($key) => self::right($key, $progress[$key]),
                    default => '',
                };

                return (object) ['at' => Carbon::parse($row->completed_at), 'name' => self::name($key, $row->title, $module), 'area' => self::area($key), 'result' => $result];
            });
        $begun = $progress->whereNull('completed_at')->filter(fn ($one) => Learning::get($one->activity) && $one->done()->isNotEmpty())
            ->map(fn ($one) => (object) ['at' => Carbon::parse($one->done()->max(fn ($piece) => $piece[0])), 'name' => Learning::name($one->activity),
                'area' => self::area($one->activity), 'result' => 'begun: ' . $one->done()->count() . ' of ' . Learning::get($one->activity)->needs]);
        $practice = LoginPracticeAttempt::where('student_id', $student->id)->get()
            ->map(fn ($one) => (object) ['at' => $one->created_at, 'name' => $one->month_number ? 'Questions of month ' . $one->month_number : 'Final review of the questions',
                'area' => 'Question of the day', 'result' => $one->score . '/' . $one->total . ' right']);

        return $done->concat($begun)->concat($practice)->sortByDesc('at')->values();
    }

    /** The question of the day: how many answered, how many right, and the last ones that weren't. */
    public static function questions(User $student): object
    {
        $answers = LoginQuizAttempt::where('user_id', $student->id);

        return (object) [
            'answered' => (clone $answers)->count(),
            'right' => (clone $answers)->where('is_correct', true)->count(),
            'wrong' => (clone $answers)->where('is_correct', false)->with('question.options')->latest('id')->limit(5)->get()->filter(fn ($one) => $one->question)
                ->map(fn ($one) => (object) ['at' => $one->created_at, 'question' => $one->question->question,
                    'answer' => optional($one->question->options->firstWhere('is_correct', true))->option_text])->values(),
        ];
    }

    /** "8 of 10 right at the first try"; a game only counts what was played, and of the Wellbeing Room only the visit is kept. */
    private static function right(string $key, LearningProgress $progress): string
    {
        return str_starts_with($key, 'game-') || $key === 'city-wellbeing' ? '' : $progress->right() . ' of ' . $progress->done()->count() . ' right at the first try';
    }

    private static function area(string $key): string
    {
        foreach (self::AREAS as $start => $area) {
            if (str_starts_with($key, $start)) {
                return $area;
            }
        }

        return isset(EasyActivity::TYPES[$key]) ? 'Mission' : 'My money';
    }

    /** An activity's name: from its key, or as the class's calendar has it. */
    private static function name(string $key, ?string $title, ?FinheroLibraryModule $module): string
    {
        return match (true) {
            Learning::is($key) => Learning::name($key),
            $title !== null => CalendarTitle::forStudent($title),
            (bool) $module => $module->title,
            isset(EasyActivity::TYPES[$key]) => EasyActivity::TYPES[$key]['title'],
            isset(FinheroTaskCatalog::TASKS[$key]) => FinheroTaskCatalog::TASKS[$key][0],
            str_starts_with($key, 'easy_') => (string) (EasyActivity::find(EasyActivity::idFromKey($key))->title ?? 'Mission'),
            str_starts_with($key, 'exam_') => (string) (CurriculumItem::find(substr($key, 5))->title ?? 'Exam'),
            default => ucfirst(str_replace('_', ' ', $key)),
        };
    }
}
