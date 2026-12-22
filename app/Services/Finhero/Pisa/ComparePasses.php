<?php

namespace App\Services\Finhero\Pisa;

/**
 * FinHero Task 32, «¿Cuál sale más barato? 2»: the second half of Task 19
 * (Daniel, 2026-12-22: "create two Which is cheaper, and just take half of
 * each, as it's a bit too long and boring to do all of them at once"). Here
 * the cheapest one depends on how much it's really used: bus tickets and
 * passes, a pack that is cheaper but too big, a gym by the month or the year.
 * PISA's "Bus fares".
 */
class ComparePasses extends PisaTask
{
    public const SLUG = 'passes';

    public const QUESTIONS = [
        ['pisa' => 2, 'image' => 'bus'],
        ['pisa' => 3, 'image' => 'strawberries'],
        ['pisa' => 4, 'image' => 'gym'],
    ];
}
