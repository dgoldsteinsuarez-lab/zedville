<?php

namespace App\Services\Finhero\Pisa;

/**
 * FinHero Task 28, «El impuesto sobre la renta por tramos» (the Intermediate and
 * later): Zedville's income tax for adults, in bands - 0 % up to Ƶ 12,000, 20 %
 * up to Ƶ 40,000 and 35 % above, the bands of the PISA practice "Zedville income
 * tax" - while the Intermediate's youth tax is a flat 1.5 % (YouthTax). The
 * tax-free amount, each rate only on the part of the income inside its band,
 * the tax return after a year of withholding, the average rate against the top
 * rate, and a raise that never lowers take-home pay. That practice and question
 * 12 of the final exam, with other incomes so the exam stays a test.
 */
class TaxBands extends PisaTask
{
    public const SLUG = 'bands';

    public const QUESTIONS = [
        ['pisa' => 3, 'image' => 'bands'],
        ['pisa' => 3, 'image' => 'bands'],
        ['pisa' => 4, 'image' => 'return'],
        ['pisa' => 5, 'image' => 'bands'],
        ['pisa' => 5, 'image' => 'bands'],
        ['pisa' => 5, 'image' => 'bands'],
    ];
}
