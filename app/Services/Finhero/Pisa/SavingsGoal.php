<?php

namespace App\Services\Finhero\Pisa;

/**
 * FinHero Task 25, «Alcanza tu meta de ahorro» (Daniel, 2026-11-15: "crear
 * actividades tipo FinHero para estas preguntas de PISA"): a savings chart
 * read month by month, its total and its average, the months still needed
 * for a bike, a week's pay from the hours worked and the tips, and the weeks
 * to a goal when saving a share of it. PISA 2012's "Money for travel" (the
 * Academy's "Saving for a Bike" and "Saving for a Holiday").
 */
class SavingsGoal extends PisaTask
{
    public const SLUG = 'goals';

    public const QUESTIONS = [
        ['pisa' => 2, 'image' => 'chart'],
        ['pisa' => 2, 'image' => 'chart'],
        ['pisa' => 3, 'image' => 'chart'],
        ['pisa' => 3, 'image' => 'bike'],
        ['pisa' => 3, 'image' => 'job'],
        ['pisa' => 4, 'image' => 'job'],
    ];
}
