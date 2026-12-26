<?php

namespace App\Services;

use App\Models\BankAccount;
use App\Models\Transaction1;
use App\Models\User;
use Carbon\Carbon;

/**
 * The student's three glass piggy banks (Daniel, 2026-12-25: "que el alumno
 * pudiera ver su Budget en forma de tres huchas ... transparentes, bonitas, que
 * muestren los porcentajes ... una especie de tu éxito en tus finanzas
 * personales"): of a month's salary, what is saved, what is already spent and
 * what is given away, each in % of that salary. The bank shows any month, the
 * home page the latest one with a salary - so before the 6th, last month's.
 *
 * Saved is what stayed in the savings accounts (as in "How much have I saved?");
 * spent is every other payment out of the current account, less the fines given
 * back; what is left of the salary is said beside them, so the four make 100 %.
 */
class PiggyBanks
{
    /** How full the pigs are drawn, in % (public/images/piggy-banks/<pig>-<level>.webp, tools/pictures). */
    public const LEVELS = [0, 2, 5, 10, 15, 20, 25, 30, 40, 50, 60, 70, 80, 90, 100];

    /** The pigs, in the order they stand. */
    public const PIGS = ['saved', 'spent', 'given'];

    /** Moves between the student's own accounts: neither spent nor given. */
    private const OWN = ['Savings', 'Own Transfer'];

    /**
     * The pigs of a month (the latest with a salary when none is given), or null
     * without a salary in it.
     *
     * @return array{month: Carbon, salary: float, goal: float, pigs: array<string, array{amount: float, percent: int, image: string}>, spent_on: array<string, float>, reached: bool, left: float, left_percent: int, over: float}|null
     */
    public static function of(User $user, ?BankAccount $account = null, ?Carbon $month = null): ?array
    {
        $account ??= BankAccount::where('student_id', $user->id)->first();
        $month ??= self::months($user)[0] ?? null;
        if (!$account || !$month) {
            return null;
        }

        $lines = Transaction1::where('user_id', $user->id)
            ->whereBetween('transaction_date', [$month->copy()->startOfMonth(), $month->copy()->endOfMonth()])
            ->get(['type', 'category', 'amount']);
        $sum = fn (string $type, callable $which) => (float) $lines->where('type', $type)->filter(fn ($l) => $which($l->category))->sum('amount');

        $salary = round($sum('credit', fn ($c) => $c === 'Income'), 2);
        if ($salary <= 0) {
            return null;
        }

        $amounts = [
            'saved' => max(0.0, SaverService::savedThisMonth($user->id, $month)['amount']),
            'spent' => max(0.0, $sum('debit', fn ($c) => $c !== 'Donation' && !in_array($c, self::OWN, true)) - $sum('credit', fn ($c) => $c === 'Reversal')),
            'given' => $sum('debit', fn ($c) => $c === 'Donation'),
        ];
        // the same groups as the statement: needs, wants, and the rest (transfers, loans, fines...)
        $needs = $sum('debit', fn ($c) => (BankStatementService::GROUPS[$c] ?? '') === 'needs');
        $wants = $sum('debit', fn ($c) => (BankStatementService::GROUPS[$c] ?? '') === 'wants');
        $pigs = [];
        foreach (self::PIGS as $pig) {
            $percent = (int) round($amounts[$pig] / $salary * 100);
            $pigs[$pig] = ['amount' => round($amounts[$pig], 2), 'percent' => $percent, 'image' => self::image($pig, $percent, $amounts[$pig] > 0)];
        }
        $used = array_sum(array_column($pigs, 'percent'));
        $left = round($salary - array_sum($amounts), 2);
        $goal = SaverService::fundPercent($user, $account) ?: (float) config('zedville.emargency_fund_persentage', 20);

        return [
            'month' => $month->copy()->startOfMonth(),
            'salary' => $salary,
            'goal' => $goal,
            'pigs' => $pigs,
            'spent_on' => ['needs' => round($needs, 2), 'wants' => round($wants, 2), 'other' => round(max(0.0, $amounts['spent'] - $needs - $wants), 2)],
            'reached' => $amounts['saved'] / $salary * 100 >= $goal - 0.05,
            'left' => max(0.0, $left),
            'left_percent' => max(0, 100 - $used),
            'over' => max(0.0, -$left),
        ];
    }

    /** The months with a salary, newest first. */
    public static function months(User $user): array
    {
        return Transaction1::where('user_id', $user->id)->where('type', 'credit')->where('category', 'Income')
            ->orderByDesc('transaction_date')->pluck('transaction_date')
            ->map(fn ($date) => Carbon::parse($date)->startOfMonth())
            ->unique(fn ($month) => $month->format('Y-m'))->values()->all();
    }

    /** The picture nearest to a share; a pig with money in it is never drawn empty. */
    public static function image(string $pig, float $percent, bool $some = true): string
    {
        $level = collect(self::LEVELS)->reject(fn ($l) => $l === 0 && $some)
            ->sortBy(fn ($l) => [abs($l - min(100, $percent)), $l])->first();

        return asset("images/piggy-banks/$pig-$level.webp");
    }

    /** "20 %" ("20%" in English). */
    public static function pct(float $percent): string
    {
        return PriceRise::pct($percent, false);
    }
}
