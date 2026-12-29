<?php

namespace App\Support;

use App\Models\EasyActivity;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * The Zedville missions on the class calendar (Daniel, 2026-12-22: "Debería ser
 * una, en vez de todas, cansa tener que hacer todas, es decir, debo poder elegir
 * individualmente cada una"). A mission is a short task from real life - an
 * exchange, a transfer to a friend, a Money Factory activity, matching words
 * (App\Models\EasyActivity). The Required missions whose last day is in the same
 * month are one choice: the student does the one they like, and that month's
 * mission is done. It is one fine if none was done (ActivityFineService), one
 * Required activity for the badge, and each one more counts as an Optional
 * activity (BadgeCalculatorService). An Optional mission is on its own.
 */
class Missions
{
    /** Where the student chooses: the list on the Money Factory's page. */
    public static function url(): string
    {
        return route('education.money-factory') . '#missions';
    }

    /** Whether a calendar title is a mission's. */
    public static function is(?string $title): bool
    {
        return str_starts_with((string) $title, EasyActivity::CALENDAR_PREFIX);
    }

    /** Whether a calendar event is one of a month's missions to choose from. */
    public static function required(object $event): bool
    {
        // "Require" too: an old Calendar > Add Activity saved that
        return self::is($event->title) && str_starts_with(strtolower((string) $event->position), 'requir');
    }

    /** "2026-12": the month of an event's last day (the calendar stores the day after it). */
    public static function month(object $event): string
    {
        $start = Carbon::parse($event->start);
        $end = $event->end ? Carbon::parse($event->end) : null;

        return ($end && $end->gt($start) ? $end->copy()->subDay() : $start)->format('Y-m');
    }

    /** A class's Required missions of a month, as on its calendar. */
    public static function of(int $classId, string $month): \Illuminate\Support\Collection
    {
        return DB::table('calendar_events')
            ->where('classId', $classId)
            ->where('position', 'required')
            ->where('title', 'like', EasyActivity::CALENDAR_PREFIX . '%')
            ->orderBy('end')->orderBy('id')
            ->get()
            ->filter(fn ($event) => self::month($event) === $month)
            ->values();
    }

    /**
     * The months whose mission a student has done: any one of that month's
     * Required missions, since it started.
     *
     * @return array<int, string>
     */
    public static function doneMonths(int $studentId): array
    {
        return DB::table('activity_completions')
            ->join('calendar_events', 'calendar_events.id', '=', 'activity_completions.activity_id')
            ->where('activity_completions.student_id', $studentId)
            ->where('calendar_events.position', 'required')
            ->where('calendar_events.title', 'like', EasyActivity::CALENDAR_PREFIX . '%')
            ->get(['calendar_events.start', 'calendar_events.end', 'activity_completions.completed_at'])
            // since the month it began in, even if its first day was moved after it was done (App\Services\Finished)
            ->filter(fn ($event) => $event->completed_at >= Carbon::parse($event->start)->startOfMonth()->toDateTimeString())
            ->map(fn ($event) => self::month($event))
            ->unique()
            ->values()
            ->all();
    }
}
