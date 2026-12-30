<?php

namespace App\Services;

use App\Models\AppNotification;
use App\Models\CalendarEvent;
use App\Models\LearningProgress;
use App\Models\User;
use App\Support\ClassColor;
use App\Support\Learning;
use App\Support\MoreTime;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * The activities of App\Support\Learning given to a class and done by its students (Daniel, 2026-12-25: «debería
 * poder ponerlo como actividad en Educational, es decir, en Admin»). The class's calendar event is the whole
 * assignment - its key as the title, Required or Optional, its days - so the calendar and the Admin screens
 * can't say different things (App\Services\CalendarSync has nothing to carry over).
 *
 * A student does an activity piece by piece (Learning::all()->needs): with enough pieces since the month it
 * was given for began, it is done for the class; done without being given, it counts as their own, towards
 * Gold in a month without Optional activities (ActivityCompletionService).
 */
class LearningActivities
{
    public function __construct(private ActivityCompletionService $completions)
    {
    }

    // ── Giving it to a class ────────────────────────────────────────

    /** Gives a class an activity from one day to another; if it already has it, it changes its days and position. */
    public static function give(object $class, string $key, string $position, Carbon $first, Carbon $last): ?CalendarEvent
    {
        if (!Learning::get($key)) {
            return null;
        }
        $event = self::events((int) $class->id, $key)->orderByDesc('id')->first();
        // this month's already: it keeps its first day, and what is done stays done
        if ($event && $event->start->gte($first->copy()->startOfMonth()) && $event->start->lt($first)) {
            $first = $event->start;
        }
        $values = ['position' => $position, 'start' => $first->copy()->startOfDay(), 'end' => $last->copy()->startOfDay()->addDay()];
        if ($event) {
            $event->update($values);

            return $event;
        }
        $colour = ClassColor::hex((int) $class->id);

        return CalendarEvent::create($values + ['sid' => $class->sid, 'classId' => $class->id, 'title' => $key,
            'description' => '', 'backgroundColor' => $colour, 'borderColor' => $colour]);
    }

    /** Takes it off the class's calendar, with the notices that announced it. What ended in an earlier month stays. */
    public static function take(int $classId, string $key): void
    {
        $ids = self::events($classId, $key)->pluck('id');
        AppNotification::where('source_type', (new CalendarEvent)->getMorphClass())->whereIn('source_id', $ids)->delete();
        CalendarEvent::whereIn('id', $ids)->delete();
    }

    /** A class's events of an activity that haven't ended, or that began this month. */
    private static function events(int $classId, string $key)
    {
        return CalendarEvent::where('classId', $classId)->where('title', $key)
            ->where(fn ($q) => $q->where('end', '>', now())->orWhere('start', '>=', now()->startOfMonth()));
    }

    /** What these classes have now or soon: event by class and key ("6|game-domino"). */
    public static function given(Collection $classIds): Collection
    {
        return CalendarEvent::whereIn('classId', $classIds)->where('end', '>', now())->orderBy('id')->get()
            ->filter(fn ($event) => Learning::is($event->title))->keyBy(fn ($event) => $event->classId . '|' . $event->title);
    }

    // ── Doing it ────────────────────────────────────────────────────

    /** The class's activities running today that the student hasn't done, for the Education board; `until`, their last day. */
    public static function toDo(User $student): Collection
    {
        if (!$student->grade) {
            return collect();
        }
        $more = MoreTime::of((int) $student->id);

        return self::running($student, $more)->orderBy('end')->orderBy('id')->get()
            ->filter(fn ($event) => Learning::is($event->title) && Learning::get($event->title))->unique('title')
            ->whereNotIn('id', Finished::ids($student))->values()
            ->each(function ($event) use ($more) {
                $event->until = $more->last($event);
            });
    }

    /** What the student's class has today, and what they have more time for (App\Support\MoreTime). */
    private static function running(User $student, MoreTime $more)
    {
        return CalendarEvent::where('classId', $student->grade)->where('start', '<=', now())
            ->where(fn ($q) => $q->where('end', '>', now())->orWhereIn('id', $more->open()));
    }

    private static function isDone(User $student, CalendarEvent $event): bool
    {
        // on any of its copies: the class may have it twice (App\Services\Finished)
        return DB::table('activity_completions')->where('student_id', $student->id)->whereIn('activity_id', CalendarEvent::where('classId', $event->classId)
            ->where('title', $event->title)->where('end', '>', $event->start->copy()->startOfMonth())->select('id'))
            ->where('completed_at', '>=', $event->start->copy()->startOfMonth())->exists();
    }

    /**
     * How the student is doing with an activity: the pieces done this time, how many it takes, whether it is done,
     * and - while the class has it - whether it is Required and its last day.
     *
     * 'pieces' are all the ones the student has ever done; 'now', the ones of this time.
     *
     * @return object{pieces: string[], now: string[], count: int, needs: int, done: bool, position: ?string, until: ?Carbon}
     */
    public function state(User $student, string $key): object
    {
        return $this->states($student, [$key])[$key];
    }

    /** The same for several at once: key => how the student is doing with it. */
    public function states(User $student, array $keys): array
    {
        $more = MoreTime::of((int) $student->id);
        $events = $student->grade ? self::running($student, $more)->whereIn('title', $keys)->orderBy('id')->get()->keyBy('title') : collect();
        $progress = LearningProgress::where('student_id', $student->id)->whereIn('activity', $keys)->get()->keyBy('activity');

        return collect($keys)->mapWithKeys(fn ($key) => [$key => $this->read($student, $key, $events->get($key), $progress->get($key), $more)])->all();
    }

    private function read(User $student, string $key, ?CalendarEvent $event, ?LearningProgress $progress, MoreTime $more): object
    {
        $one = Learning::get($key);
        $since = ($event ? $event->start : now())->copy()->startOfMonth();
        $now = $progress ? $progress->done($since)->keys()->map(fn ($piece) => (string) $piece)->all() : [];
        $count = count($now);
        $done = $event && self::isDone($student, $event);
        if ($event && !$done && $count >= $one->needs) {
            // done this month before the class had it
            $done = $this->completions->complete((int) $student->id, $key, $key) || self::isDone($student, $event);
        }

        return (object) [
            'pieces' => $progress ? $progress->done()->keys()->all() : [],
            'now' => $now,
            'count' => min($count, $one->needs),
            'needs' => $one->needs,
            'done' => $event ? $done : $count >= $one->needs,
            'position' => optional($event)->position,
            'until' => $event ? Carbon::parse($more->last($event)) : null,
        ];
    }

    /** The student has done a piece: kept, and with enough of them the activity is done. */
    public function piece(User $student, string $key, string $piece, bool $right = true): object
    {
        // one at a time: a double click on Submit sends the same piece twice at once
        $progress = DB::transaction(function () use ($student, $key, $piece, $right) {
            LearningProgress::insertOrIgnore(['student_id' => $student->id, 'activity' => $key, 'pieces' => '[]', 'created_at' => now(), 'updated_at' => now()]);
            $progress = LearningProgress::where('student_id', $student->id)->where('activity', $key)->lockForUpdate()->first();
            $progress->update(['pieces' => [$piece => [now()->toDateTimeString(), $right]] + ($progress->pieces ?: [])]);

            return $progress;
        });

        $state = $this->state($student, $key);
        if ($state->count >= $state->needs) {
            if (!$state->position) {
                $this->completions->completeOwn((int) $student->id, $key);
            }
            if (!$progress->completed_at) {
                $progress->update(['completed_at' => now()]);
            }
        }

        return $state;
    }

    /** For Admin: how many of the class's students have done an event, and how many there are. */
    public static function doneOf(CalendarEvent $event): array
    {
        $students = User::where('role', 4)->where('grade', $event->classId)->pluck('id');

        return [DB::table('activity_completions')->whereIn('student_id', $students)->where('activity_id', $event->id)->distinct()->count('student_id'), $students->count()];
    }
}
