<?php

namespace App\Services\MoneyFactory;

use App\Support\Money;

/**
 * Who charged me this? (Daniel, 2026-11-16: "vale, haz las de Junior"; the checklist's idea «¿Quién me ha cobrado
 * esto?»: encontrar en el extracto tres cargos raros). The bank's activity on the Money Factory's engine, with its
 * page in the bank (route bank.activity).
 *
 * A month's statement with three charges that shouldn't be there: one shopping trip charged twice, a subscription
 * the student never took out, and a card payment in a city they weren't in. The student finds each one, then says
 * what to do first about the card payment. In the EU a payment you didn't authorise must be given back, at the
 * latest by the end of the next working day after you tell the bank (PSD2, Article 73; in Spain, Real Decreto-ley
 * 19/2018). Every student gets their own order of options.
 */
class WhoChargedMe
{
    public const START = 640.00;

    /** The month: [day, description key, amount]; the description is in money_tasks.charges.lines. */
    public const LINES = [
        [1, 'bus', -20.00],
        [3, 'zedmart', -34.80],
        [3, 'zedmart', -34.80],     // charged twice
        [5, 'leo', 9.00],
        [8, 'playzone', -12.99],    // a subscription never taken out
        [10, 'phone', -15.00],
        [14, 'cinema', -8.50],
        [16, 'lisbon', -23.40],     // a card payment in a city the student wasn't in
        [21, 'books', -14.95],
        [25, 'sports', -24.99],
    ];

    /** The statement with the balance after each line. */
    public static function stage(int $studentId): array
    {
        $balance = self::START;
        $lines = [];
        foreach (self::LINES as [$day, $key, $amount]) {
            $balance = round($balance + $amount, 2);
            $lines[] = ['day' => $day, 'text' => __('money_tasks.charges.lines.' . $key), 'amount' => $amount, 'balance' => $balance];
        }

        return ['start' => self::START, 'lines' => $lines, 'end' => $balance];
    }

    public static function questions(int $studentId): array
    {
        $rand = Activities::random('bank_charges', $studentId);
        $line = fn (string $key, float $amount) => __('money_tasks.charges.lines.' . $key) . ' · ' . Money::format(abs($amount));

        return [
            Activities::choice($rand, __('money_tasks.charges.q_twice'),
                [$line('zedmart', 34.80), $line('cinema', 8.50), $line('bus', 20.00), $line('books', 14.95)],
                ['why' => __('money_tasks.charges.why_twice')]),
            Activities::choice($rand, __('money_tasks.charges.q_subscription'),
                [$line('playzone', 12.99), $line('phone', 15.00), $line('bus', 20.00), $line('sports', 24.99)],
                ['why' => __('money_tasks.charges.why_subscription')]),
            Activities::choice($rand, __('money_tasks.charges.q_card'),
                [$line('lisbon', 23.40), $line('cinema', 8.50), $line('zedmart', 34.80), $line('books', 14.95)],
                ['why' => __('money_tasks.charges.why_card')]),
            Activities::choice($rand, __('money_tasks.charges.q_first'),
                [__('money_tasks.charges.a_block'), __('money_tasks.charges.a_wait'), __('money_tasks.charges.a_cafe'), __('money_tasks.charges.a_pay')],
                ['why' => __('money_tasks.charges.why_first')]),
        ];
    }
}
