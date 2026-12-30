<?php

namespace App\Support;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * The later last day a tutor gave one student for one of the class's activities (Admin > More time (extensions)).
 *
 * Until 2026-12-30 it only held the fine back: the student's Dashboard, calendar and board went on with the class's last
 * day, and a game, a lesson or a mission done in those days didn't count. Every list of the student asks here for the
 * last day. More time for one of a month's Required missions is for all of them: they are one choice (Missions).
 */
class MoreTime
{
    /** @var array<string, string> what an activity counts as (key()) => the student's own last day, "2027-01-10" */
    private array $until = [];

    /** @var int[] the calendar events the student still has time for, over or not for the class */
    private array $open = [];

    public static function of(?int $studentId): self
    {
        $more = new self;
        $given = !$studentId ? [] : DB::table('assignment_extensions')->join('calendar_events', 'calendar_events.id', '=', 'assignment_extensions.calendar_event_id')
            ->where('student_id', $studentId)->get(['calendar_events.id', 'classId', 'title', 'position', 'start', 'end', 'extended_to']);
        foreach ($given as $one) {
            $day = Carbon::parse($one->extended_to)->toDateString();
            $more->until[self::key($one)] = max($day, $more->until[self::key($one)] ?? '');
            if ($day >= today()->toDateString()) {
                $same = Missions::required($one) ? Missions::of((int) $one->classId, Missions::month($one))->pluck('id')->all() : [$one->id];
                array_push($more->open, ...array_map('intval', $same));
            }
        }

        return $more;
    }

    /** An event of the class's calendar: its last day for this student. */
    public function last(object $event): string
    {
        return max(self::day($event), $this->until[self::key($event)] ?? '');
    }

    /** The same for what is kept outside the calendar, a FinHero task or a mission: its title there and its last day. */
    public function until(string $title, $last, bool $required = false): ?string
    {
        return $last ? $this->last((object) ['title' => $title, 'position' => $required ? 'required' : '',
            'start' => $last, 'end' => Carbon::parse($last)->addDay()->toDateString()]) : null;
    }

    /** @return int[] the calendar events the student still has time for */
    public function open(): array
    {
        return $this->open;
    }

    /** The class's last day: the calendar keeps the day after it. */
    private static function day(object $event): string
    {
        $start = Carbon::parse($event->start)->startOfDay();
        $end = $event->end ? Carbon::parse($event->end)->startOfDay() : null;

        return ($end && $end->gt($start) ? $end->subDay() : $start)->toDateString();
    }

    /** The same activity in another month is another one; its copies are one. */
    private static function key(object $event): string
    {
        return Missions::required($event) ? 'missions|' . Missions::month($event) : $event->title . '|' . self::day($event);
    }
}
