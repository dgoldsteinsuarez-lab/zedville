<?php

namespace App\Services;

use App\Models\Grade;
use App\Models\SchoolClass;
use App\Models\SchoolHoliday;
use App\Models\SchoolMonthSetting;
use App\Support\SchoolYear;
use Carbon\Carbon;
use Illuminate\Support\Collection;

/**
 * The days a school has class (Daniel, 2026-12-26: «¿dónde puedo poner las pausas por vacaciones? Esto debería
 * reflejarse cuando hago automation»). There is none:
 *  - in its holidays, which are put for the whole school, a grade or a class (App\Models\SchoolHoliday);
 *  - between its last month and the next school year's first one, when both have been chosen (App\Support\SchoolYear):
 *    nobody has to put the summer.
 * In those days the automation gives nothing (SpendingAutomation), nobody is fined (MonthEndPenaltyService,
 * ActivityFineService) and the students see them on their calendar. A student who is away alone, or a grade on a trip,
 * is what Autopilot is for (App\Models\AutopilotPeriod).
 */
class SchoolCalendar
{
    /** With fewer class days than these, a month is holidays: no activities and no plan of the month. */
    public const MIN_DAYS = 10;

    /** A Required activity had to be done with these class days, or all of its own if it was shorter, to be fined. */
    public const DAYS_TO_DO_IT = 7;

    /**
     * The breaks of a class, a grade or - with null - the whole school that touch some days, in order. The name is the school's; none for the months between two school years.
     *
     * @return Collection<int, object{name: ?string, first: Carbon, last: Carbon}>
     */
    public static function breaks(Grade|SchoolClass|null $who, $schoolId, Carbon $from, Carbon $to): Collection
    {
        $grade = $who instanceof SchoolClass ? $who->grade : $who;
        $class = $who instanceof SchoolClass ? $who->id : null;
        [$from, $to] = [Carbon::parse($from->toDateString()), Carbon::parse($to->toDateString())];

        return SchoolHoliday::where('school_id', $schoolId)->where('start_date', '<=', $to)->where('end_date', '>=', $from)
            ->where(fn ($q) => $q->where(fn ($q) => $q->whereNull('grade_id')->whereNull('class_id'))
                ->when($grade, fn ($q) => $q->orWhere('grade_id', $grade->id))->when($class, fn ($q) => $q->orWhere('class_id', $class)))->get()
            ->map(fn (SchoolHoliday $one) => (object) ['name' => $one->name, 'first' => Carbon::parse($one->start_date->toDateString()), 'last' => Carbon::parse($one->end_date->toDateString())])
            ->toBase()->concat(self::betweenYears($grade, $schoolId, $from, $to))
            ->sortBy(fn ($break) => $break->first->toDateString())->values();
    }

    /** The months after the school's last one, up to the day before its next school year. */
    private static function betweenYears(?Grade $grade, $schoolId, Carbon $from, Carbon $to): Collection
    {
        $months = self::monthsInYear($grade, $schoolId);
        $breaks = collect();
        if ($months < 12) {
            for ($year = Carbon::parse(SchoolYear::startOfYear(SchoolYear::startMonth($grade, $schoolId), $from)->toDateString()); $year->lte($to); $year->addYear()) {
                $break = (object) ['name' => null, 'first' => $year->copy()->addMonths($months), 'last' => $year->copy()->addYear()->subDay()];
                if ($break->first->lte($to) && $break->last->gte($from)) {
                    $breaks->push($break);
                }
            }
        }

        return $breaks;
    }

    /**
     * How many months the school year has: twelve unless its first and its last one have been chosen, both for the school or
     * both for the grade (a grade with only a first month of its own doesn't end when the school does). From a month to the
     * same one, "December to December", is a whole year too.
     */
    public static function monthsInYear(?Grade $grade, $schoolId): int
    {
        [$start, $end] = $grade?->start_month
            ? [$grade->start_month, $grade->end_month]
            : [SchoolMonthSetting::schoolStartMonth($schoolId), $grade?->end_month ?: SchoolMonthSetting::schoolEndMonth($schoolId)];

        return $start && $end && (int) $start !== (int) $end ? SchoolYear::courseMonth((int) $start, Carbon::create(2000, (int) $end, 1)) : 12;
    }

    /**
     * The days with class from one day to another, both included; weekends count as any other day.
     *
     * @return array<int, Carbon>
     */
    public static function classDays(Grade|SchoolClass|null $who, $schoolId, Carbon $from, Carbon $to): array
    {
        $breaks = self::breaks($who, $schoolId, $from, $to);
        $days = [];
        for ($day = Carbon::parse($from->toDateString()); $day->lte($to); $day->addDay()) {
            if (!$breaks->contains(fn ($break) => $day->betweenIncluded($break->first, $break->last))) {
                $days[] = $day->copy();
            }
        }

        return $days;
    }

    /** Whether a class has a month of holidays: hardly any class days in it. */
    public static function monthOff(?SchoolClass $class, Carbon $month): bool
    {
        return $class && count(self::classDays($class, $class->sid, $month->copy()->startOfMonth(), $month->copy()->endOfMonth())) < self::MIN_DAYS;
    }

    /** Whether a class had time to do an activity, from its first day to its last one, outside the holidays. */
    public static function hadTime(?SchoolClass $class, Carbon $first, Carbon $last): bool
    {
        $days = Carbon::parse($first->toDateString())->diffInDays(Carbon::parse($last->toDateString())) + 1;

        return !$class || count(self::classDays($class, $class->sid, $first, $last)) >= min(self::DAYS_TO_DO_IT, $days);
    }

    /** What the school has put for some days, for all or for some; with a grade, only what its students have. */
    public static function holidays($schoolId, Carbon $from, Carbon $to, ?Grade $grade = null): Collection
    {
        return SchoolHoliday::with('grade', 'schoolClass.grade')
            ->when($grade, fn ($q) => $q->where(fn ($q) => $q->where(fn ($q) => $q->whereNull('grade_id')->whereNull('class_id'))
                ->orWhere('grade_id', $grade->id)->orWhereIn('class_id', SchoolClass::where('grade_id', $grade->id)->select('id'))))
            ->where('school_id', $schoolId)->where('start_date', '<=', $to->toDateString())->where('end_date', '>=', $from->toDateString())
            ->orderBy('start_date')->orderBy('id')->get();
    }
}
