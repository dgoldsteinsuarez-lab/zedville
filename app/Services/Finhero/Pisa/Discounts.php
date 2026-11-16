<?php

namespace App\Services\Finhero\Pisa;

/**
 * FinHero Task 21, «Rebajas y descuentos» (Daniel, 2026-11-15: "crear actividades tipo FinHero para estas
 * preguntas de PISA ... de diferentes niveles con ayuda al final, con las imágenes correspondientes"): % off,
 * a % discount against a fixed one, "second one half price" (25% off each, not 50%), and two percentages in a
 * row that don't add up (10% up and then 10% down, an extra 10% off at the till). The PISA questions on sale
 * prices, and question 8 of the final exam (15% off Ƶ 60).
 */
class Discounts extends PisaTask
{
    public const SLUG = 'sales';

    public const QUESTIONS = [
        ['pisa' => 1, 'image' => 'tags'],
        ['pisa' => 2, 'image' => 'tags'],
        ['pisa' => 3, 'image' => 'shops'],
        ['pisa' => 3, 'image' => 'tshirts'],
        ['pisa' => 4, 'image' => 'updown'],
        ['pisa' => 4, 'image' => 'extra'],
    ];
}
