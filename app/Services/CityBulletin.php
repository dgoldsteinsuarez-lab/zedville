<?php

namespace App\Services;

use App\Models\BankAccount;
use App\Models\Petition;
use App\Models\Referendum;
use App\Models\Transaction1;
use App\Models\User;
use App\Models\WellbeingPost;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * City Hall's figures, worked out from the city's own accounts (Daniel,
 * 2026-12-24: "haz los datos del ayuntamiento reales": they were 29 citizens,
 * a budget of 53,650 z, a referendum... for every class). The city is the
 * student's class, as in CityMood and CityBasket.
 *
 * What the classmates spend, save and own is shown from ENOUGH citizens on,
 * and never as someone's amount: in a class of two, the average would tell
 * each of them the other's money.
 */
class CityBulletin
{
    /** From this many citizens with a bank account the class's money is shown. */
    public const ENOUGH = 5;

    /** The bills go out on the 7th: before, the month says little and last month is shown. */
    private const MONTH_READY_ON = 8;

    /** The 50/30/20 rule (FinHero task 3), to compare the city with. */
    public const RULE = ['needs' => 50, 'wants' => 30, 'savings' => 20];

    /** An article or a video is new for this many days. */
    private const NEW_DAYS = 30;

    /** How many days the result of a referendum is told in the bulletin. */
    private const RESULT_DAYS = 31;

    /**
     * @return array{
     *     month: Carbon, citizens: int, with_account: int, enough: bool,
     *     salaries: float, spent: ?float,
     *     salary: float, cost: float, left: float,
     *     split: ?array<string, int>, wealth: ?array{share: int, equal: int, top: int}
     * }
     */
    public function for(User $user): array
    {
        $ids = $this->citizens($user);
        $accounts = Transaction1::whereIn('user_id', $ids)->distinct()->pluck('user_id');
        $enough = $accounts->count() >= self::ENOUGH;
        $month = $this->month($accounts);

        $salary = (float) config('zedville.monthly_salary', 3952.40);
        $cost = CityBasket::for($user)['now'];

        return [
            'month' => $month,
            'citizens' => $ids->count(),
            'with_account' => $accounts->count(),
            'enough' => $enough,
            'salaries' => $this->salaries($accounts, $month),
            'spent' => $enough ? $this->spent($accounts, $month) : null,
            'salary' => $salary,
            'cost' => $cost,
            'left' => round($salary - $cost, 2),
            'split' => $enough ? $this->split($accounts, $month) : null,
            'wealth' => $enough ? $this->wealth($accounts) : null,
        ];
    }

    /**
     * What waits for the student in the Civic Chamber: the open referendums
     * without their vote and the approved petitions without their signature
     * (the same lists as EFDController::civic_chamber()).
     *
     * @return array{referendums: Collection, petitions: Collection, count: int}
     */
    public function agenda(User $user): array
    {
        $referendums = Referendum::visibleToStudent($user)->openNow()
            ->whereDoesntHave('votes', fn ($votes) => $votes->where('student_id', $user->id))
            ->orderByDesc('id')->get()->map(fn (Referendum $referendum) => $referendum->isZedvilles() ? $referendum->title() : \Illuminate\Support\Str::limit($referendum->title(), 90));
        $petitions = Petition::inStudentScope($user)->where('status', 'approved')
            ->where('created_at', '>=', now()->subMonths(3))
            ->where('created_by', '!=', $user->id)
            ->whereDoesntHave('signatures', fn ($signatures) => $signatures->where('student_id', $user->id))
            ->orderByDesc('id')->pluck('title');

        return ['referendums' => $referendums, 'petitions' => $petitions, 'count' => $referendums->count() + $petitions->count()];
    }

    /** The last referendum that closed, for a month: its question and its result; null when nobody voted. */
    public function lastReferendum(User $user): ?array
    {
        $last = Referendum::visibleToStudent($user)->over()->has('votes')
            ->where('end_date', '>=', today()->subDays(self::RESULT_DAYS)->toDateString())->where('end_date', '<=', today()->toDateString())
            ->orderByDesc('end_date')->orderByDesc('id')->first();

        return $last ? ['title' => $last->title(), 'icon' => \App\Support\ReferendumCatalogue::icon($last->key)] + $last->tally() : null;
    }

    /** The Wellbeing Room's articles and videos of the last days. */
    public function newPosts(): int
    {
        return WellbeingPost::where('status', 1)->where('created_at', '>=', now()->subDays(self::NEW_DAYS))->count();
    }

    /** The students of the class. */
    private function citizens(User $user): Collection
    {
        return User::where('role', 4)->where('sid', $user->sid)->where('grade', $user->grade)->pluck('id');
    }

    /** This month - or the last one, in the first days, if the city already had accounts. */
    private function month(Collection $ids): Carbon
    {
        $month = now()->startOfMonth();
        $last = $month->copy()->subMonthNoOverflow();
        if (now()->day < self::MONTH_READY_ON && $this->lines($ids, $last)->exists()) {
            return $last;
        }

        return $month;
    }

    private function lines(Collection $ids, Carbon $month)
    {
        return Transaction1::whereIn('user_id', $ids)
            ->whereBetween('transaction_date', [$month->copy()->startOfMonth(), $month->copy()->endOfMonth()]);
    }

    /** The salaries paid in the month (BankController::creditMonthlySalary). */
    private function salaries(Collection $ids, Carbon $month): float
    {
        return round((float) $this->lines($ids, $month)->where('type', 'credit')->where('category', 'Income')
            ->where('description', 'like', '%Salary%')->sum('amount'), 2);
    }

    /** What the city spent, counted as in BankTransferService::spentThisMonth, without what went into savings. */
    private function spent(Collection $ids, Carbon $month): float
    {
        return round((float) $this->lines($ids, $month)->where('type', 'debit')->where('is_penalty', 0)
            ->whereNotIn('category', [...BankTransferService::NOT_SPENDING, 'Savings'])->sum('amount'), 2);
    }

    /**
     * Of every 100 zeds the city used, how many went to needs, wants and
     * savings, in the bank's own groups. Whole numbers that add up to 100.
     */
    private function split(Collection $ids, Carbon $month): ?array
    {
        $sums = array_fill_keys(array_keys(self::RULE), 0.0);
        $byCategory = $this->lines($ids, $month)->where('type', 'debit')->groupBy('category')
            ->select('category', DB::raw('sum(amount) as total'))->pluck('total', 'category');
        foreach ($byCategory as $category => $total) {
            $group = BankStatementService::GROUPS[$category] ?? null;
            if (isset($sums[$group])) {
                $sums[$group] += (float) $total;
            }
        }

        return self::shares($sums);
    }

    /** Amounts as whole percentages that add up to 100 (the largest remainders round up); null without money. */
    public static function shares(array $sums): ?array
    {
        $all = array_sum($sums);
        if ($all <= 0) {
            return null;
        }
        $exact = array_map(fn ($sum) => $sum / $all * 100, $sums);
        $whole = array_map(fn ($share) => (int) floor($share), $exact);
        $rest = array_map(fn ($share) => $share - floor($share), $exact);
        arsort($rest);
        foreach (array_slice(array_keys($rest), 0, 100 - array_sum($whole)) as $key) {
            $whole[$key]++;
        }

        return $whole;
    }

    /**
     * How much of the city's money - current accounts and savings - the
     * richest fifth has, and what it would have if everyone had the same.
     */
    private function wealth(Collection $ids): ?array
    {
        $current = Transaction1::whereIn('id', Transaction1::whereIn('user_id', $ids)->groupBy('user_id')->select(DB::raw('max(id)')))
            ->pluck('balance', 'user_id');
        $accounts = BankAccount::whereIn('student_id', $ids)->get()->keyBy('student_id');

        $money = $ids->map(function ($id) use ($current, $accounts) {
            $account = $accounts->get($id);
            $saved = $account
                ? collect(array_keys(SavingsLedger::ACCOUNTS))->sum(fn ($key) => SavingsLedger::isOpen($account, $key) ? SavingsLedger::balance($account, $key) : 0)
                : 0;

            return max(0, (float) ($current[$id] ?? 0)) + $saved;
        })->sortDesc()->values();

        $all = $money->sum();
        if ($all <= 0) {
            return null;
        }
        $top = (int) ceil($money->count() / 5);

        return [
            'share' => (int) round($money->take($top)->sum() / $all * 100),
            'equal' => (int) round($top / $money->count() * 100),
            'top' => $top,
        ];
    }
}
