<?php

namespace App\Models;

use App\Http\Controllers\BankController;
use App\Services\SpendingForecast;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

/**
 * The city's salary: what every student of every school is paid on the 6th. The Owner changes it in Admin > City and shops > Monthly
 * salary (Daniel, 2026-12-30: «change the salary option»; «all schools will be the same, so I am the only one changing things»).
 *
 * A row is the salary from a month on; before the first one, it is config zedville.monthly_salary. Whatever is a share of the
 * salary asks here - the Emergency Fund's 20 %, the donation, the 91 % of the month, what the Automation expects a student to
 * spend - so all of it changes on the same day. A month that has been paid never changes: what was a share of it stays as it was.
 */
class CitySalary extends Model
{
    /** In steps of this: its shares (2 %, 4 %, 20 %) are then whole zeds. */
    public const STEP = 50;

    /** More than this is a typing mistake. */
    public const MOST = 10000;

    protected $fillable = ['amount', 'from_month', 'created_by'];

    protected $casts = ['amount' => 'float', 'from_month' => 'date'];

    /** What is being tried out (supposing()). */
    private static ?float $supposed = null;

    protected static function booted(): void
    {
        static::saved(fn () => self::forget());
        static::deleted(fn () => self::forget());
    }

    /** What the students are paid in a month: this one, if none is said. */
    public static function of(?Carbon $month = null): float
    {
        if (self::$supposed !== null) {
            return self::$supposed;
        }
        $month = ($month ?? now())->format('Y-m');

        return (float) (self::steps()->last(fn (self $step) => $step->from_month->format('Y-m') <= $month)->amount ?? config('zedville.monthly_salary', 3950));
    }

    /** Every salary the Owner has set, the oldest first; read once. */
    public static function steps(): Collection
    {
        if (!app()->bound(self::class . '.steps')) {
            app()->instance(self::class . '.steps', self::orderBy('from_month')->get());
        }

        return app(self::class . '.steps');
    }

    private static function forget(): void
    {
        app()->forgetInstance(self::class . '.steps');
    }

    /** The least it can be: with less, a student can't pay the bills, the Emergency Fund's 20 % and the usual shopping. */
    public static function least(): int
    {
        return (int) ceil(SpendingForecast::fixed() / .8 / self::STEP) * self::STEP;
    }

    /** The first month that nobody has been paid yet: this one until the day before payday (in Berlin, as it is paid), then the next one. */
    public static function firstUnpaid(): Carbon
    {
        $today = Carbon::now('Europe/Berlin');
        $month = Carbon::createFromFormat('!Y-m', $today->format('Y-m'));

        return $today->day < BankController::SALARY_DAY ? $month : $month->addMonthNoOverflow();
    }

    /** Whether nobody has been paid it yet: it can still be taken back. */
    public function isPlanned(): bool
    {
        return $this->from_month->gte(self::firstUnpaid());
    }

    /** What $do gives with another salary: the one of a month to come, or one to see before setting it. */
    public static function supposing(float $amount, callable $do): mixed
    {
        [$before, self::$supposed] = [self::$supposed, $amount];
        try {
            return $do();
        } finally {
            self::$supposed = $before;
        }
    }
}
