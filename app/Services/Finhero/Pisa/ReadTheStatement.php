<?php

namespace App\Services\Finhero\Pisa;

/**
 * FinHero Task 24, «Lee tu extracto bancario» (Daniel, 2026-11-15: "crear
 * actividades tipo FinHero para estas preguntas de PISA"): a month of a
 * Universal Bank statement - the closing balance, the fee after each
 * transfer, what the interest line means, the wages paid every week, the
 * balance after the next day's wages, transfer and fee, and fewer transfers
 * to pay fewer fees. PISA 2018's "Bank statement" (the Academy's "Reading
 * Mr Ruiz's Bank Statement" and "The Next Day on the Statement").
 */
class ReadTheStatement extends PisaTask
{
    public const SLUG = 'statement';

    public const QUESTIONS = [
        ['pisa' => 2, 'image' => 'statement'],
        ['pisa' => 3, 'image' => 'statement'],
        ['pisa' => 3, 'image' => 'interest'],
        ['pisa' => 4, 'image' => 'statement'],
        ['pisa' => 4, 'image' => 'statement'],
        ['pisa' => 5, 'image' => 'fees'],
    ];
}
