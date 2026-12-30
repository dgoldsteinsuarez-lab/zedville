<?php

namespace App\Support;

use Carbon\Carbon;
use Illuminate\Support\Collection;

/**
 * The days that the Admin's forms propose when an activity is given to a class: from today to the last day of the month,
 * or of the next month when this one is almost over, so that nobody gets an activity of one or two days by mistake. From
 * the Calendar, the first day is the one pressed there (?from=2027-01-12).
 */
class GiveDates
{
    /** From this day of the month on, the last day proposed is the next month's. */
    private const ALMOST_OVER = 25;

    public static function first(): string
    {
        return self::day()->toDateString();
    }

    public static function last(): string
    {
        $month = self::day()->day >= self::ALMOST_OVER ? self::day()->addMonthNoOverflow() : self::day();

        return $month->endOfMonth()->toDateString();
    }

    /** A day in the lists of what the classes have: «21 Oct 2026». */
    public static function show(?string $day): string
    {
        return $day ? Carbon::parse($day)->format('j M Y') : '—';
    }

    /** Whether what a class has (a row with start_date and end_date) is on «now», «coming» or «over». */
    public static function state(object $row): string
    {
        $today = today()->toDateString();

        return match (true) {
            $row->end_date && substr($row->end_date, 0, 10) < $today => 'over',
            $row->start_date && substr($row->start_date, 0, 10) > $today => 'coming',
            default => 'now',
        };
    }

    /** What the classes have, in the order it is looked for: what is on now, what is coming and, at the end, what is over; in each, by grade and class. */
    public static function inOrder(Collection $rows): Collection
    {
        $first = ['now' => 0, 'coming' => 1, 'over' => 2];

        return $rows->sortBy(fn ($row) => $first[self::state($row)] . ' ' . (ClassLabel::make($row->class_grade_name, $row->class_name) ?: $row->grade_name ?? '') . ' ' . $row->start_date,
            SORT_NATURAL | SORT_FLAG_CASE)->values();
    }

    private static function day(): Carbon
    {
        $from = request()->query('from');
        $day = is_string($from) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $from) && strtotime($from) ? Carbon::parse($from) : today();

        return $day->gt(today()) ? $day : today();
    }
}
