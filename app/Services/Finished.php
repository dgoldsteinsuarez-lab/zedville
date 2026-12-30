<?php

namespace App\Services;

use App\Http\Controllers\Admin\EngagementActivityController;
use App\Models\Activity;
use App\Models\CurriculumItem;
use App\Models\EasyActivity;
use App\Models\User;
use App\Support\Learning;
use App\Support\Missions;
use App\Support\MoreTime;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Which of a class's activities a student has finished: one answer for every list that shows what is left to do - the
 * Dashboard, the Education board, the calendar - and for the fine (Daniel, 2026-12-29: «cuando se termina cualquier
 * actividad debe desaparecer de la tabla»).
 *
 * A completion points at one event of the class calendar (ActivityCompletionService), and is written once a month. So
 * a finished activity came back to the lists when its event wasn't that one any more: staff deleted it and gave it
 * again, or put it twice; it was done before the class had it that month; or it was done late, for the month before.
 * link() puts those completions on the event the class has now, and ids() counts an activity's copies as one.
 */
class Finished
{
    /** Events that ended up to this long ago can still be linked: as far back as the fine looks. */
    private const DAYS = ActivityFineService::LOOKBACK_DAYS;

    /** @return int[] the class's events, running or ended lately, whose activity the student has finished */
    public static function ids(User $student): array
    {
        if (!$student->grade) {
            return [];
        }
        $events = self::events($student);
        $done = self::link($student, $events);

        return $events->filter(fn ($event) => isset($done[self::run($event)]) || ActivityFineService::settled($student, $event->title))
            ->pluck('id')->map(fn ($id) => (int) $id)->values()->all();
    }

    /** The same activity in the same month is one, however many times it is on the calendar. */
    private static function run(object $event): string
    {
        return $event->title . '|' . Missions::month($event);
    }

    private static function events(User $student): Collection
    {
        return DB::table('calendar_events')->where('classId', $student->grade)->whereNotNull('start')
            ->where('end', '>', now()->subDays(self::DAYS))->where('start', '<=', now())->orderBy('start')->orderBy('id')->get(['id', 'title', 'position', 'start', 'end']);
    }

    /**
     * Points at the class's present events the completions that have lost theirs.
     *
     * @return array<string, true> the runs (run()) that are done
     */
    private static function link(User $student, Collection $events): array
    {
        if ($events->isEmpty()) {
            return [];
        }
        $completions = DB::table('activity_completions')->leftJoin('calendar_events', 'calendar_events.id', '=', 'activity_completions.activity_id')
            ->where('student_id', $student->id)->where('completed_at', '>=', self::since($events->min('start')))->orderBy('completed_at')
            ->get(['activity_completions.id', 'activity_id', 'activity_type', 'completed_at', 'title', 'position', 'start', 'end']);
        if ($completions->isEmpty()) {
            return [];
        }

        $done = [];
        foreach ($events as $event) {
            if ($completions->contains(fn ($one) => (int) $one->activity_id === (int) $event->id && $one->completed_at >= self::since($event->start))) {
                $done[self::run($event)] = true;
            }
        }
        // without an event of its own: none, one that was deleted, or one that was over, for this student too, when it was done
        $more = MoreTime::of((int) $student->id);
        $loose = $completions->filter(fn ($one) => !$one->end || substr($one->completed_at, 0, 10) > $more->last($one))->keyBy('id');
        foreach ($events as $event) {
            if ($loose->isEmpty() || isset($done[self::run($event)])) {
                continue;
            }
            $keys = self::keys($event->title, $student);
            $one = $loose->first(fn ($one) => in_array(preg_replace('/^own:/', '', (string) $one->activity_type), $keys, true)
                && $one->completed_at >= self::since($event->start) && substr($one->completed_at, 0, 10) <= $more->last($event));
            if ($one) {
                DB::table('activity_completions')->where('id', $one->id)->update(['activity_id' => $event->id, 'activity_type' => $keys[0], 'updated_at' => now()]);
                $loose->forget($one->id);
                $done[self::run($event)] = true;
            }
        }

        return $done;
    }

    /** What was done since the first day of the month in which the activity begins counts for it. */
    private static function since(string $start): string
    {
        return Carbon::parse($start)->startOfMonth()->toDateTimeString();
    }

    /**
     * What a completion of an activity on the calendar has as its activity_type, the one that is written first; a
     * Money Factory activity done on one's own has its type instead.
     *
     * @return string[]
     */
    public static function keys(string $title, User $student): array
    {
        $fixed = [
            'Needs, Wants & Savings Match' => 'mba',
            EngagementActivityController::SUBSTITUTE_GOODS_TITLE => EngagementActivityController::SUBSTITUTE_GOODS,
        ] + array_column(Activity::SLOTS, 2, 1);
        if (isset($fixed[$title])) {
            return [$fixed[$title]];
        }
        if (Learning::is($title)) {
            return [$title];
        }
        if (Missions::is($title)) {
            $mission = EasyActivity::where('title', substr($title, strlen(EasyActivity::CALENDAR_PREFIX)))->first();

            return $mission ? array_values(array_unique([$mission->key(), (string) $mission->type])) : [];
        }
        if (preg_match('/^(task|library)-(.+)$/s', $title, $m)) {
            return DB::table('finhero_activity_registry')->where('type', $m[1])->where('activity_name', $m[2])->where('sid', $student->sid)
                ->distinct()->pluck('activity_key')->map(fn ($key) => ($m[1] === 'library' ? 'library_' : '') . $key)->all();
        }
        if (str_starts_with($title, 'exam-')) {
            return CurriculumItem::where('title', substr($title, 5))->where('is_real_exam', true)->pluck('id')->map(fn ($id) => 'exam_' . $id)->all();
        }

        return [];
    }
}
