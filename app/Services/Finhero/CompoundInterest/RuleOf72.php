<?php

namespace App\Services\Finhero\CompoundInterest;

use App\Models\User;
use App\Services\MoneyFactory\Activities;
use App\Services\SavingsLedger;
use App\Support\Money;

/**
 * FinHero Task 8, the rule of 72 (Intermediate, compound interest; Daniel,
 * 2026-11-08): years to double money ≈ 72 ÷ the interest rate. Two rates to work
 * out, the rate a goal needs, and the student's own Money Market. The example
 * (3%) is never asked: Ƶ 1,000 that become Ƶ 2,000, year by year, next to what
 * simple interest would give (Daniel, 2026-12-22: "explain better with an amount
 * like 1000 zed and the result of 2000 zed. And it's compound interest or not?").
 */
class RuleOf72
{
    /** Rates asked about, in %: 72 divides each, and none is 3 (the example) or the Money Market's. */
    public const RATES = [2, 6, 8, 9, 12];

    /** Goals, in years, to double the savings in. */
    public const GOALS = [6, 8, 9, 12];

    /** The example: Ƶ 1,000 at 3 % double in 72 ÷ 3 = 24 years. */
    public const AMOUNT = 1000;
    public const EXAMPLE = 3;

    public static function stage(int $studentId): array
    {
        $r = self::EXAMPLE;
        $years = intdiv(72, $r);
        $compound = fn (int $n) => self::AMOUNT * (1 + $r / 100) ** $n;
        $simple = fn (int $n) => self::AMOUNT * (1 + $r / 100 * $n);
        $top = $compound($years);

        return [
            'intro' => [],
            'words' => ['amount' => self::zeds(self::AMOUNT), 'double' => self::zeds(2 * self::AMOUNT), 'rate' => Activities::percent($r),
                'r' => $r, 'years' => $years, 'simple' => self::zeds($simple($years))],
            'rows' => array_map(fn (int $n) => [
                'years' => $n,
                'compound' => self::zeds($compound($n)), 'compound_pct' => round($compound($n) / $top * 100, 1),
                'simple' => self::zeds($simple($n)), 'simple_pct' => round($simple($n) / $top * 100, 1),
            ], [0, 8, 16, 24]),
        ];
    }

    /** Whole zeds: the example is a rule of thumb. */
    private static function zeds(float $amount): string
    {
        $number = Money::number($amount, 0);

        return Money::style()['before'] ? 'Ƶ ' . $number : $number . "\u{00A0}Ƶ";
    }

    /** "18 years" and the like: the right answer, the rate itself, and 100 ÷ the rate. */
    private static function years(int $n): array
    {
        return array_map(fn ($v) => trans_choice('compound.rule72.a_years', $v, ['n' => $v]), [intdiv(72, $n), $n, (int) round(100 / $n)]);
    }

    public static function questions(int $studentId): array
    {
        $rand = Activities::random('task_8', $studentId);
        $rates = $rand->shuffle(self::RATES);
        $goal = self::GOALS[$rand->between(0, count(self::GOALS) - 1)];
        // the student's own Money Market rate: 5 % in the Intermediate, 6 % from its third month
        $mm = (int) round(SavingsLedger::rate('money_market', User::find($studentId)) * 100);
        $ask = fn (int $r) => Activities::choice($rand,
            __('compound.rule72.q_years', ['rate' => Activities::percent($r)]),
            self::years($r),
            ['why' => __('compound.rule72.why_years', ['r' => $r, 'years' => intdiv(72, $r)])]);

        $words = ['amount' => self::zeds(self::AMOUNT), 'double' => self::zeds(2 * self::AMOUNT)];

        return [
            Activities::choice($rand, __('compound.rule72.q_amount', $words + ['rate' => Activities::percent($rates[0])]),
                self::years($rates[0]),
                ['why' => __('compound.rule72.why_amount', $words + ['r' => $rates[0], 'years' => intdiv(72, $rates[0])])]),
            $ask($rates[1]),
            Activities::choice($rand, __('compound.rule72.q_rate', ['years' => $goal]),
                array_map(fn ($v) => Activities::percent($v), [intdiv(72, $goal), $goal, (int) round(100 / $goal)]),
                ['why' => __('compound.rule72.why_rate', ['years' => $goal, 'r' => intdiv(72, $goal), 'rate' => Activities::percent(intdiv(72, $goal))])]),
            Activities::choice($rand, __('compound.rule72.q_mm', ['rate' => Activities::percent($mm)]),
                self::years($mm),
                ['why' => __('compound.rule72.why_mm', ['r' => $mm, 'years' => intdiv(72, $mm)])]),
        ];
    }
}
