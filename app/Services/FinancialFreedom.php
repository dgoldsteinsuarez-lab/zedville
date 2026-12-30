<?php

namespace App\Services;

use App\Models\BankAccount;
use App\Models\CitySalary;
use App\Models\LearningProgress;
use App\Support\Money;
use Carbon\Carbon;

/**
 * A student's financial freedom (Daniel, 2026-12-29: «número de meses que tienes ahorrados para poder vivir sin
 * ingresos»): what they have in their savings accounts and investments, divided by what they spend in a month. The Holistonomy activity
 * works it out with them (App\Support\Freedom) and, once it is done, the bank goes on showing it.
 *
 * A month's spending is the average of the last complete months, three at most, so one dear month doesn't change it
 * much, without what went to savings; without any yet, the salary less the fifth the fund starts with.
 */
class FinancialFreedom
{
    public const KEY = 'game-freedom';

    /** The months whose spending counts, and the first goal. */
    public const LOOKS_AT = 3;
    public const GOAL = 3;

    /** @return array{months: float, savings: float, spend: float, goal: int, missing: float}|null null without a bank account */
    public static function of(int $userId, ?BankAccount $account = null): ?array
    {
        $account ??= BankAccount::where('student_id', $userId)->first();
        if (!$account) {
            return null;
        }
        // what is invested is theirs too, at what it is worth today
        $savings = round(SavingsLedger::total($account) + Investments::worth($userId), 2);
        $spend = self::usual($userId) ?? round(CitySalary::of() * (1 - config('zedville.emargency_fund_persentage', 20) / 100), 2);

        return [
            'months' => $spend > 0 ? floor(10 * $savings / $spend) / 10 : 0.0,
            'savings' => $savings,
            'spend' => $spend,
            'goal' => self::GOAL,
            'missing' => max(0.0, round(self::GOAL * $spend - $savings, 2)),
        ];
    }

    /** What a month costs the student: null in their first one, with nothing to go by. */
    public static function usual(int $userId): ?float
    {
        $months = collect(range(1, self::LOOKS_AT))
            ->map(fn ($ago) => BankTransferService::spentThisMonth($userId, Carbon::now()->startOfMonth()->subMonths($ago), false))
            ->filter(fn ($spent) => $spent > 0);

        return $months->isNotEmpty() ? round($months->avg(), 2) : null;
    }

    /** "1,8 meses", "1 mes", "12 meses": with a decimal while they are few. */
    public static function say(float $months): string
    {
        $value = $months >= 10 ? floor($months) : round($months, 1);

        return $value == 1 ? __('game_freedom.one_month') : __('game_freedom.n_months', ['n' => Money::number($value, $value == floor($value) ? 0 : 1)]);
    }

    /** The same for the bank: only for whoever has done the activity, so nobody finds a number they don't understand. */
    public static function forBank(int $userId, BankAccount $account): ?array
    {
        return LearningProgress::where('student_id', $userId)->where('activity', self::KEY)->whereNotNull('completed_at')->exists()
            ? self::of($userId, $account) : null;
    }
}
