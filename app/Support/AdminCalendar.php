<?php

namespace App\Support;

use App\Http\Controllers\Admin\EngagementActivityController;
use App\Models\ClassSpendingMonth;
use App\Models\EasyActivity;
use App\Models\GradeLevel;
use App\Models\SchoolClass;
use App\Models\User;
use App\Services\CalendarSync;
use App\Services\DonationService;
use App\Services\ReferendumActivity;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * What the Admin calendar shows (Daniel, 2026-11-10: "Apply the new calendar in
 * Admin as well"): the student calendar's month, week and day (option A,
 * App\Support\StudentCalendar) with the classes of the school being managed -
 * for a tutor, only theirs. One row per class, as stored; the page puts an
 * activity given to several classes together. Each row has its first and last
 * day (the calendar stores the day after the last one), its name as the
 * students read it, the page of the Admin it is given on, its class's colour
 * (App\Support\ClassColor) and whether whoever looks may change it. As the
 * Admin calendar always did, it leaves out what has ended.
 */
class AdminCalendar
{
    /** The prefixes of the activities other Admin screens put on the calendar (App\Support\CalendarTitle); the ones of App\Support\Learning, all of them. */
    private const SOURCES = ['task-' => 'task', 'library-' => 'library', 'exam-' => 'exam', EasyActivity::CALENDAR_PREFIX => 'easy', ReferendumActivity::PREFIX => 'referendum'];

    /** The page (App\Support\AdminMap) of the activities that have a title of their own and of each kind of Learning. */
    private const PAGES = [
        'Needs, Wants & Savings Match' => 'finhero', 'Emergency Fund' => 'fund', 'Spending budget activity' => 'spending', 'Low spending activity' => 'spending',
        DonationService::ACTIVITY => 'donation', EngagementActivityController::SUBSTITUTE_GOODS_TITLE => 'substitutes',
        'game' => 'games', 'maths' => 'maths', 'graphs' => 'economics', 'pisa' => 'pisa', 'talk' => 'talks', 'city' => 'city', 'invest' => 'invest', 'news' => 'news',
    ];

    /**
     * @return array<int, array{id: int, title: string, stored: string, source: string, page: array{0: string, 1: ?string}, required: bool, can: bool, start: string, last: string, class_id: ?int, class: ?string, color: string, description: string}>
     */
    public static function activities(): array
    {
        $user = auth()->user();
        $events = self::of(DB::table('calendar_events'), $user)->whereNotNull('start')
            ->whereDate('end', '>=', Carbon::today())
            ->orderBy('start')->orderBy('id')->get();
        $classes = DB::table('classes')->leftJoin('grades', 'grades.id', '=', 'classes.grade_id')->get(['classes.id', 'classes.name', 'classes.sid', 'grades.grade_level_id', 'grades.name as grade_name'])->keyBy('id');
        $levels = GradeLevel::all()->keyBy('id');
        $schools = self::schools($user);
        // all of this is asked once, not for each activity: with 20 schools there are thousands
        [$shared, $own, $pages] = [CalendarSync::shared($events), self::own($user), []];

        return $events->map(function ($event) use ($classes, $levels, $schools, $user, $shared, $own, &$pages) {
            $start = Carbon::parse($event->start)->startOfDay();
            $end = $event->end ? Carbon::parse($event->end)->startOfDay() : null;
            $classId = is_numeric($event->classId) ? (int) $event->classId : null;
            $class = $classId ? $classes->get($classId) : null;
            $level = $levels->get($class?->grade_level_id);

            return [
                'id' => (int) $event->id,
                'title' => CalendarTitle::forStudent($event->title),
                'stored' => (string) $event->title,
                'source' => self::source((string) $event->title),
                // the page it is given on, for whoever has that page
                'page' => $pages[$event->title . '|' . $level?->id] ??= self::page($event, $user, $level),
                // what the calendar itself added: shown, but nobody completes it and it never counts
                'notice' => CalendarSync::isNotice($event),
                // a FinHero task or module set for a whole grade: a change here reaches all its classes
                'grade' => ($shared[$event->id] ?? null)?->name,
                'can' => self::may($user, $classId ? $class?->sid : $event->sid, ($shared[$event->id] ?? null)?->classes ?? array_filter([$classId]), $own),
                // "Require" too: an old Calendar > Add Activity saved that
                'required' => str_starts_with(strtolower((string) $event->position), 'requir'),
                'start' => $start->toDateString(),
                'last' => ($end && $end->gt($start) ? $end->subDay() : $start)->toDateString(),
                'class_id' => $classId,
                'class' => $class ? $schools->get($class->sid) . ClassLabel::short($class->grade_name, $class->name) : null,
                'color' => ClassColor::hex($classId),
                // «This is Emergency Fund», which the forms write by themselves, says nothing
                'description' => str_starts_with((string) $event->description, 'This is ') ? '' : (string) $event->description,
            ];
        })->values()->all();
    }

    /**
     * The classes to choose from: those of the school being managed (a tutor's, only theirs), each with its grade, its level
     * (what it can be given depends on it) and the months the Automation gives it: from and until which one ("2027-01").
     */
    public static function classes(): array
    {
        $user = auth()->user();
        $automatic = ClassSpendingMonth::where('month', '>=', now()->format('Y-m'))->selectRaw('class_id, min(month) as first, max(month) as last')->groupBy('class_id')->get()->keyBy('class_id');
        $schools = self::schools($user);

        return SchoolClass::select('classes.id', 'classes.name', 'classes.sid', 'grades.grade_level_id', 'grades.name as grade_name')
            ->leftJoin('grades', 'grades.id', '=', 'classes.grade_id')
            ->when(session('selected_school'), fn ($q, $sid) => $q->where('classes.sid', $sid))
            ->when(self::own($user), fn ($q, $own) => $q->whereIn('classes.id', $own))
            ->get()
            ->map(fn ($class) => ['id' => (int) $class->id, 'name' => $schools->get($class->sid) . ClassLabel::short($class->grade_name, $class->name),
                'label' => $schools->get($class->sid) . ClassLabel::make($class->grade_name, $class->name),
                'color' => ClassColor::hex((int) $class->id), 'level' => (int) $class->grade_level_id,
                'from' => $automatic->get($class->id)?->first, 'until' => $automatic->get($class->id)?->last])
            ->sortBy('label', SORT_NATURAL | SORT_FLAG_CASE)->values()->all();
    }

    /** While every school is managed at once each class begins with its school («Test School · 9A»): two may have the same class. */
    private static function schools(User $user): Collection
    {
        $names = !session('selected_school') && $user->isSuperAdmin() ? Reach::keep(DB::table('school_domains'), 'id')->pluck('school_name', 'id') : collect();

        return $names->count() > 1 ? $names->map(fn ($name) => $name . ' · ') : collect();
    }

    /** The events of the classes somebody looks after: those of the school being managed, or of every school of theirs; for a tutor, only their classes'. */
    public static function of($query, User $user)
    {
        return Reach::keep($query)->when(session('selected_school'), fn ($q, $sid) => $q->where('sid', $sid))
            ->when(self::own($user), fn ($q, $own) => $q->whereIn('classId', $own->map(fn ($id) => (string) $id)));
    }

    /** A tutor's classes; null for whoever has every class of the school being managed. */
    private static function own(User $user): ?Collection
    {
        return $user->isTutor() ? $user->tutoredClasses()->pluck('classes.id') : null;
    }

    /**
     * Whether somebody may change or delete an event, or put a notice in its class: the Owner, always; a Super Admin, in their
     * schools; a School Admin, in their school; a tutor, in their classes - and what is set for a whole grade or a whole school, only when all its classes
     * are theirs, because a change reaches them all.
     */
    public static function mayChange(User $user, object $event): bool
    {
        // of the class's own school: an old event may not have one written
        $school = $event->classId ? DB::table('classes')->where('id', $event->classId)->value('sid') : $event->sid;
        $reached = $user->isTutor() ? (CalendarSync::shared([$event])[$event->id] ?? null)?->classes ?? array_filter([(int) $event->classId]) : [];

        return self::may($user, $school, $reached, self::own($user));
    }

    /** The rule of mayChange(): $reached are the classes that a change reaches, and $own a tutor's. */
    private static function may(User $user, $school, array $reached, ?Collection $own): bool
    {
        return match (true) {
            $user->isSuperAdmin() => Reach::has($school),
            $user->isTutor() => $reached && !array_diff($reached, $own->map(fn ($id) => (int) $id)->all()),
            default => (string) $school === (string) $user->sid,
        };
    }

    /** Where an activity comes from: Calendar > Add, or the Admin screen that puts it there. */
    private static function source(string $title): string
    {
        if (Learning::is($title)) {
            return 'learning';
        }
        foreach (self::SOURCES as $prefix => $source) {
            if (str_starts_with($title, $prefix)) {
                return $source;
            }
        }

        return CalendarTitle::builtIn($title) ? 'screen' : 'calendar';
    }

    /** The page of the Admin an activity is given on: its name, as the menu says it, and its address for whoever has it. */
    private static function page(object $event, User $user, ?GradeLevel $level): array
    {
        $title = (string) $event->title;
        $key = match (self::source($title)) {
            'task' => 'finhero',
            'library' => 'library',
            'exam' => 'exams',
            'referendum' => 'referendums',
            'easy' => ['transfer' => 'bank', 'money_factory' => 'factory', 'language' => 'language'][EasyActivity::sectionOf(
                (string) EasyActivity::where('title', substr($title, strlen(EasyActivity::CALENDAR_PREFIX)))->value('type'))],
            'learning' => self::PAGES[strstr($title, '-', true)] ?? 'games',
            'screen' => self::PAGES[$title] ?? 'calendar',
            default => 'calendar',
        };
        $page = $key === 'calendar' ? null : AdminMap::page($key, $user, $level);

        return [AdminMap::name($key), $page?->url];
    }
}
