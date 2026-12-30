<?php

namespace App\Services;

use App\Models\Activity;
use App\Models\BankAccount;
use App\Models\CitySalary;
use App\Models\ConsumerSurvey;
use App\Models\SchoolClass;
use App\Models\Transfer;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * How much of the salary a student of a class spends this month, for Admin >
 * (level) > Spending 4 (Daniel, 2026-12-22: "debes explicar claramente cómo
 * hacerlo para que el alumno gaste por encima del 91% de su salario"). Before
 * the Intermediate the target is MonthEndPenaltyService::ENOUGH; after it there
 * is none: what isn't spent is saved.
 *
 * What every student pays by themselves (the bills, 20% to the Emergency Fund,
 * the shopping of their survey) plus what staff give the class: the plan of the
 * month, the Spending activities and the Monthly Donation. Always the least it
 * can be - the cheapest plan offered, 4% to charity - and only Required
 * activities count: an Optional one may be left undone.
 */
class SpendingForecast
{
    /** The survey's monthly shopping where nobody has answered it yet: the usual one (they go from about Ƶ 150 to 800). */
    public const SHOPPING = 415.0;

    /** What the activities staff can add usually cost, for the ones a class doesn't have. */
    public static function budgets(string $type): array
    {
        $budgets = Activity::where('type', $type)->where('budget', '>', 0);

        return [(float) $budgets->min('budget'), (float) $budgets->max('budget')];
    }

    /** What every student pays without choosing anything: ['bills', 'fund', 'shopping']. */
    public static function automatic(?SchoolClass $class = null): array
    {
        return [
            'bills' => round(array_sum(array_column(PriceRise::bills(), 'before')), 2),
            'fund' => round(0.20 * CitySalary::of(), 2),
            'shopping' => $class ? self::shopping($class) : self::SHOPPING,
        ];
    }

    /** The class's average shopping: the survey in effect of the students who have answered it. */
    private static function shopping(SchoolClass $class): float
    {
        $costs = User::where('role', 4)->where('grade', $class->id)->pluck('id')
            ->map(fn ($id) => (float) optional(ConsumerSurvey::inEffect($id))->total_cost)->filter(fn ($cost) => $cost > 0);

        return $costs->isEmpty() ? self::SHOPPING : round($costs->avg(), 2);
    }

    /** The cheapest plan the class can be offered, of the kind it has or of another one. */
    public static function cheapestPlan(SchoolClass $class, ?string $kind = null): float
    {
        $kind ??= WantsPlanService::kindForClass($class);

        return (float) collect(WantsPlanService::levels($kind, WantsPlanService::minimum($kind, $class->id)))->flatten()->min(fn ($plan) => $plan->monthlyCost());
    }

    /**
     * The class's month: what each part costs, the total, whether it reaches the target
     * and, if not, what would add how much.
     *
     * 'no_fund' are the students with a bank account who haven't opened their Emergency Fund yet: until
     * they do, their 20% stays in the current account.
     *
     * @return array{automatic: float, no_fund: int, plan: float, low: ?array, high: ?array, donation: ?array, total: float, share: float, reached: bool, missing: float, add: array}
     */
    public static function for(SchoolClass $class): array
    {
        $salary = CitySalary::of();
        $automatic = array_sum(self::automatic($class));
        $plan = self::cheapestPlan($class);
        [$low, $high, $donation] = [self::activity($class, 'low'), self::activity($class, 'high'), self::donation($class)];

        $total = round($automatic + $plan + collect([$low, $high, $donation])->filter(fn ($part) => $part && $part['required'])->sum('amount'), 2);
        $missing = max(0, round(MonthEndPenaltyService::ENOUGH * $salary - $total, 2));

        $add = [];
        if ($missing > 0) {
            if (!$donation || !$donation['required']) {
                $add['donation'] = [DonationService::range()[0]];
            }
            if (WantsPlanService::kindForClass($class) === 'low') {
                $add['plan'] = [round(self::cheapestPlan($class, 'high') - $plan, 2)];
            }
            foreach (['low' => $low, 'high' => $high] as $type => $part) {
                if (!$part || !$part['required']) {
                    $add[$type] = self::budgets($type);
                }
            }
        }

        $noFund = BankAccount::where('is_open_emergency_account', 0)
            ->whereIn('student_id', User::where('role', 4)->where('grade', $class->id)->select('id'))->count();

        return compact('plan', 'low', 'high', 'donation', 'total', 'missing', 'add') + ['no_fund' => $noFund]
            + ['automatic' => round($automatic, 2), 'share' => $total / max(1, $salary), 'reached' => $missing <= 0];
    }

    /** The least each Spending 4 costs in a month: the cheapest plan offered. */
    private static function planCosts(): array
    {
        return ['none' => 0.0] + collect(['low', 'high'])->mapWithKeys(fn ($kind) => [$kind => (float) collect(
            WantsPlanService::levels($kind, WantsPlanService::minimum($kind, null)))->flatten()->min(fn ($plan) => $plan->monthlyCost())])->all();
    }

    /** What a student pays in a month whatever the salary is: the bills and the shopping. */
    public static function fixed(?SchoolClass $class = null): float
    {
        return array_sum(\Illuminate\Support\Arr::except(self::automatic($class), 'fund'));
    }

    /**
     * What estimate() needs of a month - this one, if none is said - besides that: its salary and what goes with it.
     *
     * @return array{plans: array, fund: float, donation: float, salary: float}
     */
    public static function basis(?Carbon $month = null): array
    {
        return CitySalary::supposing(CitySalary::of($month), fn () => ['plans' => self::planCosts(), 'fund' => self::automatic()['fund'],
            'donation' => DonationService::range()[0], 'salary' => max(1, CitySalary::of())]);
    }

    /** The share of the salary spent in a month planned like this (App\Services\SpendingAutomation), with what is $fixed. */
    public static function estimate(array $basis, float $fixed, ?Activity $activity, string $spending4, bool $donation): float
    {
        return ($fixed + $basis['fund'] + (float) optional($activity)->budget + $basis['plans'][$spending4] + ($donation ? $basis['donation'] : 0)) / $basis['salary'];
    }

    /**
     * After giving a class something by hand: what is wrong when its month is too expensive - over the salary,
     * or a High Spending activity on top of High Spending 4, which only some students can pay. Null when it isn't.
     */
    public static function warning(SchoolClass $class): ?string
    {
        if (WantsPlanService::kindForClass($class) === 'mid') {
            return null;
        }
        $month = self::for($class);
        $bothHigh = $month['high'] && $month['high']['required'] && WantsPlanService::kindForClass($class) === 'high';
        if (!$bothHigh && $month['share'] <= 1) {
            return null;
        }

        return $class->short_name . ': ' . ($bothHigh ? 'High Spending 4 and a High Spending activity in the same month' : 'what it has this month')
            . ' take a student to about ' . floor($month['share'] * 100) . '% of the salary. Whoever shops more than usual can\'t pay it all'
            . ($bothHigh ? ': change one of the two to Low.' : ': take something off.');
    }

    /** The class's Spending activity of this month: ['title', 'amount', 'required'], or null. */
    private static function activity(SchoolClass $class, string $type): ?array
    {
        $row = self::thisMonth($class, Activity::SLOTS[$type][0]);
        $activity = $row && $row->activity_id ? Activity::find($row->activity_id) : null;

        return $activity ? ['title' => $activity->title, 'amount' => (float) $activity->budget, 'required' => (bool) $row->required] : null;
    }

    /** The Monthly Donation: given this month, or already running (a standing order goes on until the school year ends). */
    private static function donation(SchoolClass $class): ?array
    {
        $row = self::thisMonth($class, DonationService::KEY);
        $running = Transfer::where('kind', DonationService::KIND)->where('status', 'scheduled')
            ->whereIn('user_id', User::where('role', 4)->where('grade', $class->id)->select('id'))->exists();

        return $row || $running ? ['amount' => DonationService::range()[0], 'required' => $running || (bool) $row->required] : null;
    }

    /** The class's assignment, if any of its days are in this month. */
    private static function thisMonth(SchoolClass $class, string $key): ?object
    {
        return DB::table('mba_position')->where('activity_key', $key)->where('cid', $class->id)->orderByDesc('id')->get()
            ->first(fn ($row) => (!$row->start_date || Carbon::parse($row->start_date)->lte(now()->endOfMonth()))
                && (!$row->end_date || Carbon::parse($row->end_date)->endOfDay()->gte(now()->startOfMonth())));
    }
}
