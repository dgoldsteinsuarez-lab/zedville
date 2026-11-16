<?php

namespace App\Services\Finhero\Tax;

use App\Models\ConsumerSurvey;
use App\Services\MoneyFactory\Activities;
use App\Services\PriceRise;
use App\Services\YouthTax;

/**
 * FinHero Task 18, «¿Directo o indirecto?» (Daniel, 2026-11-09: "con la
 * explicación de los dos tipos de impuestos y una breve actividad en la que
 * tengan que distinguir o poner la explicación o definición en la palabra
 * correspondiente"): four definitions to match with their words - direct tax,
 * indirect tax, withholding, refund -, two taxes to tell apart (VAT, the
 * youth tax) and the student's own withholding. The explanation is at the Tax
 * Office (education/tax-office); the page links to it.
 */
class DirectOrIndirect
{
    public const WORDS = ['direct', 'indirect', 'withholding', 'refund'];

    public static function stage(int $studentId): array
    {
        return ['words' => array_map(fn ($w) => __('tax.kinds.w_' . $w), self::WORDS)];
    }

    public static function questions(int $studentId): array
    {
        $rand = Activities::random('task_18', $studentId);
        $words = fn (string $right) => array_map(fn ($w) => __('tax.kinds.w_' . $w), array_merge([$right], array_values(array_diff(self::WORDS, [$right]))));
        $kinds = [__('tax.kinds.w_direct'), __('tax.kinds.w_indirect')];
        $salary = ConsumerSurvey::salaryFor($studentId);
        $pct = fn (float $share) => PriceRise::pct($share * 100, false);
        $amount = YouthTax::amount($salary);

        $questions = [];
        foreach (self::WORDS as $word) {
            $questions[] = Activities::choice($rand, __('tax.kinds.q_' . $word), $words($word), ['why' => __('tax.kinds.why_' . $word)]);
        }
        $questions[] = Activities::fixed(__('tax.kinds.q_vat'), $kinds, 1, ['why' => __('tax.kinds.why_vat')]);
        $questions[] = Activities::fixed(__('tax.kinds.q_youth'), $kinds, 0, ['why' => __('tax.kinds.why_youth')]);
        $questions[] = Activities::choice($rand, __('tax.kinds.q_amount', ['salary' => zeds($salary), 'rate' => $pct(YouthTax::WITHHELD)]),
            [zeds($amount), zeds(round($salary * YouthTax::RATE, 2)), zeds(round($salary * 0.2, 2)), zeds(round($salary * 0.002, 2))],
            ['why' => __('tax.kinds.why_amount', ['rate' => $pct(YouthTax::WITHHELD), 'salary' => zeds($salary), 'amount' => zeds($amount)])]);

        return $questions;
    }
}
