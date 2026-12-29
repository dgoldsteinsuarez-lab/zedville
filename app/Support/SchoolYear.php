<?php

namespace App\Support;

use App\Models\Grade;
use App\Models\SchoolClass;
use App\Models\SchoolMonthSetting;
use App\Models\User;
use Carbon\Carbon;

/**
 * A school's year (Daniel, 2026-11-09: "yo asigno a cada escuela cuál es el
 * primer mes de comienzo, puede ser abril o septiembre o cualquier otro"):
 * its first month - the Grade's own, else the school's (Admin > Grade >
 * General Information), else config zedville.academic_year_start_month -;
 * its last month, the one of the final exam (by default the month before the
 * first: a whole year); and the month of the tax return, "unos dos o tres
 * meses antes de finalizar el curso escolar, ya que en el último mes harán un
 * examen" - by default two months before the last (January for a school year
 * from April to March).
 */
class SchoolYear
{
    /** Months between the tax return and the last month, by default. */
    public const TAX_BEFORE_END = 2;

    public static function gradeOf(?User $user): ?Grade
    {
        return optional(optional($user)->gradeRelation)->grade;
    }

    public static function gradeOfClass(?SchoolClass $class): ?Grade
    {
        return optional($class)->grade;
    }

    /** The first month (1-12). */
    public static function startMonth(?Grade $grade, $schoolId = null): int
    {
        return SchoolMonthSetting::startMonthForGrade($grade, $schoolId ?? $grade?->sid)
            ?: (int) config('zedville.academic_year_start_month', 4);
    }

    public static function startMonthFor(?User $user): int
    {
        return self::startMonth(self::gradeOf($user), $user?->sid);
    }

    /** The last month (1-12): the Grade's, else the school's, else the month before the first. */
    public static function endMonth(?Grade $grade, $schoolId = null): int
    {
        $own = $grade?->end_month ?: SchoolMonthSetting::schoolEndMonth($schoolId ?? $grade?->sid);

        return $own ?: self::wrap(self::startMonth($grade, $schoolId) - 1);
    }

    /** The month of the tax return (1-12): the Grade's, else two months before the last. */
    public static function taxMonth(?Grade $grade, $schoolId = null): int
    {
        return $grade?->tax_month ?: self::wrap(self::endMonth($grade, $schoolId) - self::TAX_BEFORE_END);
    }

    public static function taxMonthFor(?User $user): int
    {
        return self::taxMonth(self::gradeOf($user), $user?->sid);
    }

    /** The first day of the school year $date is in. */
    public static function startOfYear(int $startMonth, Carbon $date): Carbon
    {
        return Carbon::create($date->month >= $startMonth ? $date->year : $date->year - 1, $startMonth, 1, 0, 0, 0, $date->getTimezone());
    }

    /** The last moment of the school year $date is in: the day before the next first month. */
    public static function endOfYear(int $startMonth, Carbon $date): Carbon
    {
        return self::startOfYear($startMonth, $date)->addYear()->subDay()->endOfDay();
    }

    /** "2026-2027": the school year a month is in. */
    public static function label(int $startMonth, int $month, int $year): string
    {
        return $month >= $startMonth ? $year . '-' . ($year + 1) : ($year - 1) . '-' . $year;
    }

    /** The school year a student's month is in. */
    public static function labelFor($userOrId, int $month, int $year): string
    {
        $user = $userOrId instanceof User ? $userOrId : ($userOrId ? User::find($userOrId) : null);

        return self::label(self::startMonthFor($user), $month, $year);
    }

    /** 1-12, the month of the school year $date is in. */
    public static function courseMonth(int $startMonth, Carbon $date): int
    {
        return ($date->month - $startMonth + 12) % 12 + 1;
    }

    public static function monthName(int $month, ?string $locale = null): string
    {
        return Carbon::create(2000, $month, 1)->locale($locale ?? app()->getLocale())->isoFormat('MMMM');
    }

    /**
     * "From December to December" is a whole year, that ends the month before; as it was, it was a year of one month with
     * eleven of holidays (Daniel, 2026-12-29). $months: a school's or a Grade's, before it is saved.
     */
    public static function whole(object $months): void
    {
        if ($months->start_month && (int) $months->start_month === (int) $months->end_month) {
            $months->end_month = self::wrap((int) $months->start_month - 1);
        }
    }

    private static function wrap(int $month): int
    {
        return ($month - 1 + 120) % 12 + 1;
    }
}
