<?php

namespace App\Services;

use App\Models\BankAccount;
use App\Models\CitySalary;
use App\Models\InvestmentMove;
use App\Models\SavingsTransaction;
use App\Models\User;
use App\Support\Level;
use Carbon\Carbon;

/**
 * Saving in the Intermediate and after it (Daniel, 2026-11-04: "en intermedio,
 * los 20% de ahorro no es regla fija, él deberá ajustarlo cada mes si lo
 * necesita"): the share of the salary that goes to the Emergency Fund on
 * payday is the student's to choose. Without a rule to follow, what one saves
 * has to be seen (Daniel, 2026-12-29: "¿cómo comprobar si está ahorrando o
 * cuánto en nivel intermedio si ya no se aplica la regla de 20/30/50?"): month
 * by month, in the bank, in "How much have I saved?" and on the tutor's pages.
 */
class SaverService
{
    /** The shares a student can choose, in % of the salary. */
    public const OPTIONS = [0, 5, 10, 15, 20, 25, 30, 35, 40, 45, 50];

    /** The share of the salary that goes to the Emergency Fund on payday: 20%, or the student's own from the Intermediate on. */
    public static function fundPercent(?User $user, BankAccount $account): float
    {
        $default = (float) config('zedville.emargency_fund_persentage', 20);

        return Level::saver($user) && $account->emergency_fund_percent !== null ? (float) $account->emergency_fund_percent : $default;
    }

    /**
     * What went into the Emergency Fund and the Money Market this month, less
     * what came out - interest isn't saving - and that as a share of the salary.
     * What they have put in investments is still saved, at what they paid for it.
     *
     * @return array{amount: float, percent: float}
     */
    public static function savedThisMonth(int $userId, ?Carbon $month = null): array
    {
        $month ??= now();
        $rows = SavingsTransaction::where('user_id', $userId)
            ->whereBetween('transaction_date', [$month->copy()->startOfMonth(), $month->copy()->endOfMonth()])
            ->where('category', '!=', 'Interest')
            ->get(['type', 'amount']);
        $invested = InvestmentMove::where('user_id', $userId)->where('practice', false)->whereIn('kind', ['buy', 'sell'])
            ->whereBetween('moved_at', [$month->copy()->startOfMonth(), $month->copy()->endOfMonth()])->get(['kind', 'cost']);
        $amount = round($rows->sum(fn ($t) => $t->type === 'credit' ? (float) $t->amount : -(float) $t->amount)
            + $invested->sum(fn ($move) => $move->kind === 'buy' ? $move->cost : -$move->cost), 2);
        $salary = CitySalary::of($month);

        return ['amount' => $amount, 'percent' => $salary > 0 ? round($amount / $salary * 100, 1) : 0.0];
    }

    /**
     * What each of these students has put aside month by month, counted like savedThisMonth(): from the month their bank
     * account was opened, twelve at most, to this one, with the months without anything too. A whole class at once.
     *
     * @return array<int, list<array{month: Carbon, amount: float, percent: float}>> by student; an empty list without a bank account
     */
    public static function history($userIds, int $most = 12): array
    {
        $ids = collect($userIds)->map(fn ($id) => (int) $id)->unique()->values();
        $first = now()->startOfMonth()->subMonthsNoOverflow($most - 1);
        $opened = BankAccount::whereIn('student_id', $ids)->pluck('created_at', 'student_id');
        $saved = SavingsTransaction::whereIn('user_id', $ids)->where('transaction_date', '>=', $first)->where('category', '!=', 'Interest')
            ->selectRaw("user_id, DATE_FORMAT(transaction_date, '%Y-%m') as month, SUM(CASE WHEN type = 'credit' THEN amount ELSE -amount END) as amount")
            ->groupBy('user_id', 'month')->get()->groupBy('user_id')->map(fn ($rows) => $rows->pluck('amount', 'month'));
        $invested = InvestmentMove::whereIn('user_id', $ids)->where('practice', false)->whereIn('kind', ['buy', 'sell'])->where('moved_at', '>=', $first)
            ->selectRaw("user_id, DATE_FORMAT(moved_at, '%Y-%m') as month, SUM(CASE WHEN kind = 'buy' THEN cost ELSE -cost END) as amount")
            ->groupBy('user_id', 'month')->get();
        foreach ($invested as $row) {
            $own = $saved->get($row->user_id) ?? collect();
            $saved->put($row->user_id, $own->put($row->month, (float) $own->get($row->month, 0) + (float) $row->amount));
        }

        return $ids->mapWithKeys(function ($id) use ($opened, $saved, $first) {
            if (!$opened->has($id)) {
                return [$id => []];
            }
            $own = $saved[$id] ?? collect();
            // an account whose first line is older than the account itself: from that line
            $from = collect([$opened[$id] ? Carbon::parse($opened[$id])->format('Y-m') : null, $own->keys()->min()])->filter()->min() ?? now()->format('Y-m');
            $months = [];
            for ($month = max($from, $first->format('Y-m')), $now = now()->format('Y-m'); $month <= $now; $month = $at->copy()->addMonthNoOverflow()->format('Y-m')) {
                $at = Carbon::createFromFormat('!Y-m', $month);
                $amount = round((float) ($own[$month] ?? 0), 2);
                $salary = CitySalary::of($at);
                $months[] = ['month' => $at, 'amount' => $amount, 'percent' => $salary > 0 ? round($amount / $salary * 100, 1) : 0.0];
            }

            return [$id => $months];
        })->all();
    }

    /** From how many months in a row without putting anything aside a tutor is told. */
    public const IDLE = 2;

    /** How many whole months in a row, up to the last one, went by without putting anything aside (this one isn't over, nor maybe its salary come). */
    public static function idle(array $months): int
    {
        $last = collect(array_slice($months, 0, -1))->reverse()->values()->search(fn ($one) => $one['amount'] > 0);

        return $last === false ? max(0, count($months) - 1) : $last;
    }
}
