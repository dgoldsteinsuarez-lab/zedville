<?php

namespace App\Services\Finhero\Pisa;

/**
 * FinHero Task 30, «What is a share?» (Daniel, 2026-11-15: "crear
 * actividades tipo FinHero para estas preguntas de PISA"): a share is a small
 * part of a company; reading a share-price line chart; the gain or the loss
 * of buying and selling; the change in %; prices can fall, and past rises
 * don't promise future ones; spreading the risk over companies of different
 * sectors. The PISA practice "ZedTech Share Price" (other numbers, so it still
 * tests).
 */
class WhatIsAShare extends PisaTask
{
    public const SLUG = 'shares';

    public const QUESTIONS = [
        ['pisa' => 2, 'image' => 'app'],
        ['pisa' => 3, 'image' => 'chart'],
        ['pisa' => 3, 'image' => 'chart'],
        ['pisa' => 3, 'image' => 'chart'],
        ['pisa' => 4, 'image' => 'chart'],
        ['pisa' => 4, 'image' => 'chart'],
        ['pisa' => 4, 'image' => 'companies'],
    ];
}
