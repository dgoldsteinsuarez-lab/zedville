<?php

namespace App\Models;

use App\Models\Concerns\OfASchool;
use App\Support\SchoolYear;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class SchoolMonthSetting extends Model
{
    use OfASchool;

    public const REACH = ['school_id' => 'school'];

    protected $table = 'school_month_settings';

    protected $fillable = [
        'school_id',
        'start_month',
        'end_month',
    ];

    protected static function booted()
    {
        static::saving(fn (self $months) => SchoolYear::whole($months));
    }

    /**
     * Which progression month (1-12, matching a `months` row's position)
     * a year that starts in $startMonth (a calendar month, 1-12) is in
     * today. Wraps every 12 months. Null without a start month.
     */
    public static function progressionMonth($startMonth): ?int
    {
        if (!$startMonth) {
            return null;
        }

        $elapsed = (now()->month - (int) $startMonth + 12) % 12;
        return $elapsed + 1;
    }

    /** The school's start month (1-12), or null if the school has no setting yet. */
    public static function schoolStartMonth($schoolId): ?int
    {
        if ($schoolId === null) {
            return null;
        }

        $start = self::where('school_id', $schoolId)->value('start_month');
        return $start === null ? null : (int) $start;
    }

    /** The school's last month (1-12), the final exam's (App\Support\SchoolYear), or null if not set. */
    public static function schoolEndMonth($schoolId): ?int
    {
        if ($schoolId === null) {
            return null;
        }

        $end = self::where('school_id', $schoolId)->value('end_month');
        return $end === null ? null : (int) $end;
    }

    /**
     * A Grade's start month: its own (Daniel, 2026-10-31: "a grade ... can
     * be independent from the school"), else the school's.
     */
    public static function startMonthForGrade(?Grade $grade, $schoolId = null): ?int
    {
        return $grade?->start_month ?: self::schoolStartMonth($schoolId ?? $grade?->sid);
    }

    /**
     * The progression month a student is in: counted from the month their class began in Zedville when that was in the
     * middle of this school year; if not, from their Grade's start month, else their school's.
     */
    public static function progressionMonthForStudent($user): ?int
    {
        return self::monthSinceItBegan($user->gradeRelation)
            ?? self::progressionMonth(self::startMonthForGrade(optional($user->gradeRelation)->grade, $user->sid));
    }

    /**
     * A class that begins in February has its Month 1 in February (Daniel, 2026-12-26: «si empiezo con una escuela o grado
     * a partir de febrero, solo el segundo semestre»), and the next school year it goes with its school again, without
     * anybody changing anything. Null for the classes that began with the year.
     */
    public static function monthSinceItBegan(?SchoolClass $class): ?int
    {
        if (!$class?->first_month) {
            return null;
        }
        $began = Carbon::parse($class->first_month . '-01');
        $year = SchoolYear::startOfYear(SchoolYear::startMonth($class->grade, $class->sid), now());

        return $began->toDateString() < $year->toDateString() ? null : max(1, $began->diffInMonths(now()->startOfMonth(), false) + 1);
    }
}
