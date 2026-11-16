<?php

namespace App\Services\Finhero\Pisa;

/**
 * FinHero Task 31, «The 50/30/20 rule, made easy», the Junior's (Daniel,
 * 2026-11-15: "el junior debería tener también la regla de 20-30-50%, aunque
 * simplificada"): needs, wants and savings with round amounts (100 and 200
 * zeds), told apart and shared out - the Rookie's «Budget Rule» works with the
 * whole salary. No pictures in the questions; the scene shows three jars.
 */
class EasyBudgetRule extends PisaTask
{
    public const SLUG = 'jars';

    public const QUESTIONS = [
        ['pisa' => 1, 'image' => null],
        ['pisa' => 1, 'image' => null],
        ['pisa' => 1, 'image' => null],
        ['pisa' => 2, 'image' => null],
        ['pisa' => 2, 'image' => null],
        ['pisa' => 2, 'image' => null],
    ];
}
