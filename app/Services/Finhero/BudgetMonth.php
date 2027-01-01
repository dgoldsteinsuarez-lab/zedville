<?php

namespace App\Services\Finhero;

use App\Http\Controllers\EFDController;
use App\Models\Transaction1;
use App\Models\User;
use App\Support\OrderLine;
use Carbon\Carbon;
use Illuminate\Support\Collection;

/**
 * A month's salary in Needs, Wants and Savings, for FinHero Tasks 2 to 4.
 *
 * Until 2026-12-31 the three tasks carried the totals of a 4,000 salary. With the
 * city's 3,950 the expenses were more than the salary, Task 4 asked how much of it
 * was left and called those fixed numbers "your real bank statement". Now Task 4
 * reads the student's own last month - the same lines, sorted the same way, as in
 * the Needs, Wants & Savings Match - and Tasks 2 and 3 an example month that adds up
 * for whatever salary the class has.
 */
class BudgetMonth
{
    /** How many whole months back Task 4 looks for one it can use. */
    private const BACK = 3;

    /**
     * The lines of a month to sort into Income, Needs, Wants and Savings (education.index).
     *
     * @return Collection<int, array{id: string, name: string, amount: float, category: string, type: string}>
     */
    public static function lines(User $user, Carbon $month): Collection
    {
        $transactions = Transaction1::where('user_id', $user->id)
            ->whereBetween('created_at', [$month->copy()->startOfMonth(), $month->copy()->endOfMonth()])
            ->where('amount', '!=', 0)   // "Autopilot - [Month]" history lines move no money
            ->orderBy('id', 'desc')
            ->get();
        $lines = collect();

        // The month-end penalty is one "Entertainment" line (Daniel, 2026-10-22); before that it was one line per item.
        $penalties = $transactions->filter(fn ($t) => strtolower((string) $t->category) === 'penalty');
        if ($penalties->isNotEmpty()) {
            $lines->push([
                'id' => 'penalty',
                'name' => txn_text($penalties->count() === 1 ? $penalties->first()->description : 'Entertainment'),
                'amount' => $penalties->sum(fn ($t) => $t->type === 'debit' ? -(float) $t->amount : (float) $t->amount),
                'category' => 'wants',
                'type' => 'expense',
            ]);
        }

        // Not part of the budget to sort (bank review, 2026-10-29): money to or from classmates, money coming back
        // from the student's own savings, and an admin's corrections. A fine for an activity not done in time
        // (ActivityFineService) is not sorted either. Moving money into savings is sorted as savings.
        $notBudget = ['penalty', 'fund transfer', 'reversal', 'admin adjustment', 'fine'];

        // Orders placed before one-line-per-order have one line per item ("Purchase: Chicken (Order #4)"): each order
        // is one line, named like new ones (App\Support\OrderLine, Daniel 2026-11-02).
        OrderLine::fold($transactions)
            ->reject(function ($t) use ($notBudget) {
                $category = strtolower((string) $t->category);

                return in_array($category, $notBudget, true) || ($category === 'own transfer' && $t->type === 'credit');
            })
            ->each(fn ($t) => $lines->push([
                'id' => (string) ($t->order_key ?? $t->id),
                'name' => txn_text($t->description),
                'amount' => $t->type === 'debit' ? -(float) $t->amount : (float) $t->amount,
                'category' => $t->type === 'credit' ? 'income' : EFDController::budgetCategory($t->category, $t->description),
                'type' => $t->type === 'credit' ? 'income' : 'expense',
            ]));

        return $lines;
    }

    /**
     * The student's own latest whole month, in whole zeds, or null when no month can be compared with the rule: a salary,
     * something spent on Needs and on Wants, and no more than the salary in all (question 7 asks what is left of it).
     *
     * @return array{month: Carbon, salary: int, needs: int, wants: int, savings: int}|null
     */
    public static function real(?User $user): ?array
    {
        for ($back = 1; $user && $back <= self::BACK; $back++) {
            $month = now()->startOfMonth()->subMonths($back);
            $lines = self::lines($user, $month);
            $spent = fn (string $category) => (int) round(max(0, -$lines->where('category', $category)->sum('amount')));
            $salary = (int) round((float) Transaction1::where('user_id', $user->id)
                ->whereBetween('created_at', [$month, $month->copy()->endOfMonth()])
                ->where('type', 'credit')->where('category', 'Income')->sum('amount'));
            [$needs, $wants, $savings] = [$spent('needs'), $spent('wants'), $spent('savings')];

            if ($salary > 0 && $needs > 0 && $wants > 0 && $needs + $wants + $savings <= $salary) {
                return compact('month', 'salary', 'needs', 'wants', 'savings');
            }
        }

        return null;
    }

    /**
     * Task 4 without a month of the student's own: a little too much for Needs, too little saved, and some zeds left
     * (3,950: 2,200 + 1,000 + 400, and 350 left).
     *
     * @return array{month: null, salary: int, needs: int, wants: int, savings: int}
     */
    public static function typical(float $salary): array
    {
        $salary = (int) round($salary);
        $step = self::step($salary);

        return [
            'month' => null,
            'salary' => $salary,
            'needs' => (int) (round($salary * .55 / $step) * $step),
            'wants' => (int) (floor($salary * .275 / $step) * $step),
            'savings' => (int) (floor($salary * .125 / $step) * $step),
        ];
    }

    /**
     * Tasks 2 and 3: a month in round numbers near the 50/30/20 rule, with a hundred zeds left (3,950: 2,000 + 1,150 +
     * 700), what Task 2 cuts from Wants and the savings goal it asks for.
     *
     * @return array{salary: int, needs: int, wants: int, savings: int, cut: int, goal: int}
     */
    public static function example(float $salary): array
    {
        $salary = (int) round($salary);
        $step = self::step($salary);
        $round = fn (float $part) => (int) (round($salary * $part / $step) * $step);
        $needs = $round(.5);
        $savings = $round(.2) - $step;

        return [
            'salary' => $salary,
            'needs' => $needs,
            'wants' => $salary - $needs - $savings - $step,
            'savings' => $savings,
            'cut' => $round(.1),
            'goal' => $round(.5),
        ];
    }

    /** What the amounts are rounded to: hundreds, or less for a salary under 1,000. */
    private static function step(int $salary): int
    {
        return match (true) {
            $salary >= 1000 => 100,
            $salary >= 100 => 10,
            default => 1,
        };
    }
}
