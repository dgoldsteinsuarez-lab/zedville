<?php

namespace App\Services\Finhero\Pisa;

/**
 * FinHero Task 29, «Shop safely online» (Daniel, 2026-11-15: "crear
 * actividades tipo FinHero para estas preguntas de PISA"): the padlock and
 * https of a secure payment page, why not to pay on a public computer, the
 * safest ways to pay, a cost that repeats every day hidden in an advert's
 * small print, and the signs of a fake shop - which can have a padlock too.
 * PISA 2018's "Online shopping" and "Ring-tones" units, and the PISA practice
 * "Buying Online at a Café" and "The Sticker Pack Offer".
 */
class ShopSafelyOnline extends PisaTask
{
    public const SLUG = 'online';

    public const QUESTIONS = [
        ['pisa' => 2, 'image' => 'payment'],
        ['pisa' => 3, 'image' => 'cafe'],
        ['pisa' => 3, 'image' => 'payment'],
        ['pisa' => 4, 'image' => 'advert'],
        ['pisa' => 4, 'image' => 'advert'],
        ['pisa' => 5, 'image' => 'fakeshop'],
    ];
}
