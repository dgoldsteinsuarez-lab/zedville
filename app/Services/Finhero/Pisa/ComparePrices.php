<?php

namespace App\Services\Finhero\Pisa;

/**
 * FinHero Task 19, «¿Cuál sale más barato?» (Daniel, 2026-11-15: "crear una
 * actividad para comparar dos precios con unidades diferentes"): the price
 * per kilo, per litre and per item, grams and kilos. PISA's "Sunny Fruit
 * Stall" and question 3 of the final exam - for which (Daniel, 2026-11-15:
 * "sencillas y con explicación esquemática de los pasos") it has the price of
 * one item in two packs (the yogurts, other numbers than the exam's) and the
 * step by step before the questions (finhero/quiz/prices). Tickets, passes
 * and packs that are too big are Task 32, ComparePasses (Daniel, 2026-12-22:
 * "create two Which is cheaper, and just take half of each", and "remove the
 * end price" from the answers, "as it's too easy").
 */
class ComparePrices extends PisaTask
{
    public const SLUG = 'prices';

    public const QUESTIONS = [
        ['pisa' => 1, 'image' => 'apples'],
        ['pisa' => 2, 'image' => 'yogurts'],
        ['pisa' => 2, 'image' => 'juice'],
        ['pisa' => 3, 'image' => 'rice'],
    ];
}
