<?php

namespace App\Services;

use App\Support\MoreTime;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Records that a student finished one of the activities admins put on the
 * calendar: Needs, Wants & Savings Match, Emergency Fund, Spending
 * Activity, FinHero Tasks and Library modules, and Academy real exams.
 *
 * The completion points at the student's own class's calendar event for
 * that activity - that's how the Engagement badge knows whether it was
 * required or optional (BadgeCalculatorService). activity_type holds the
 * activity's key, which the EFD blackboard uses to hide finished ones.
 * Recorded once per activity per month - and once more for last month's, if
 * the tutor gave the student more time for it (App\Support\MoreTime): that one
 * goes first. Activities done on the student's own, not on the calendar, go
 * through completeOwn().
 */
class ActivityCompletionService
{
    /**
     * @return bool true if this is the first completion this month
     */
    public function complete(int $studentId, string $activityKey, string $calendarTitle): bool
    {
        $completions = DB::table('activity_completions')->where('student_id', $studentId)->where('activity_type', $activityKey);
        $late = $this->late($studentId, $calendarTitle);
        $first = $late->diff((clone $completions)->whereIn('activity_id', $late)->pluck('activity_id'))->first();
        $alreadyCompleted = (clone $completions)
            ->whereNotIn('activity_id', $late)
            ->whereMonth('completed_at', now()->month)
            ->whereYear('completed_at', now()->year)
            ->exists();

        if (!$first && $alreadyCompleted) {
            return false;
        }

        DB::table('activity_completions')->insert([
            'student_id' => $studentId,
            // No calendar event for the class (e.g. deleted): still recorded,
            // so the blackboard marks it done, but no badge rule matches id 0.
            'activity_id' => $first ?? $this->calendarEventId($studentId, $calendarTitle) ?? 0,
            'activity_type' => $activityKey,
            'completed_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return true;
    }

    /**
     * An activity the student did on their own - not on their class calendar
     * (e.g. a Money Factory activity answered all right as practice). With no
     * calendar event (activity_id 0) and its own key ("own:<type>"), so it
     * never stands in for the class's Required or Optional run of it; in a
     * month with no Optional activity it counts towards Gold (Daniel,
     * 2026-11-02: "Oro si hace otras actividades no asignadas"). Once a month.
     *
     * @return bool true if this is the first time this month
     */
    public function completeOwn(int $studentId, string $type): bool
    {
        $key = 'own:' . $type;
        $alreadyCompleted = DB::table('activity_completions')
            ->where('student_id', $studentId)
            ->where('activity_type', $key)
            ->whereMonth('completed_at', now()->month)
            ->whereYear('completed_at', now()->year)
            ->exists();

        if ($alreadyCompleted) {
            return false;
        }

        DB::table('activity_completions')->insert([
            'student_id' => $studentId,
            'activity_id' => 0,
            'activity_type' => $key,
            'completed_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return true;
    }

    /** The activity's events that are over for the class and the student still has time for, the oldest first. */
    private function late(int $studentId, string $calendarTitle): Collection
    {
        return DB::table('calendar_events')->whereIn('id', MoreTime::of($studentId)->open())
            ->where('title', $calendarTitle)->where('end', '<=', now())->orderBy('end')->pluck('id');
    }

    /**
     * The student's class's event with this title - the one already
     * running if there are several (admins re-save activities monthly).
     */
    private function calendarEventId(int $studentId, string $calendarTitle): ?int
    {
        $classId = DB::table('users')->where('id', $studentId)->value('grade');
        if (!$classId) {
            return null;
        }

        $events = DB::table('calendar_events')->where('classId', $classId)->where('title', $calendarTitle);

        return (clone $events)->where('start', '<=', now())->orderByDesc('start')->value('id')
            ?? $events->orderByDesc('id')->value('id');
    }
}
