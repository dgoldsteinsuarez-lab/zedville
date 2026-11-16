<?php

namespace App\Services\Finhero\Pisa;

/**
 * FinHero Task 23, «Contratos y donaciones seguras» (Daniel, 2026-11-15: "crear
 * actividades tipo FinHero para estas preguntas de PISA"): whoever signs a
 * contract has to pay it, what its months and its monthly fee cost in all,
 * giving the phone back doesn't end it, keeping it or ending it early for a
 * fee, and giving to a charity safely - its official website or a transfer
 * to its account, never card details to a caller. PISA 2018's "Mobile phone
 * contract" and "Charitable giving" (the Academy's "Who Pays the Phone
 * Bill?" and "A Call Asking for Donations").
 */
class ContractsAndGiving extends PisaTask
{
    public const SLUG = 'contracts';

    public const QUESTIONS = [
        ['pisa' => 1, 'image' => 'sign'],
        ['pisa' => 2, 'image' => 'contract'],
        ['pisa' => 2, 'image' => 'giveback'],
        ['pisa' => 2, 'image' => 'charity'],
        ['pisa' => 3, 'image' => 'contract'],
        ['pisa' => 3, 'image' => 'call'],
        ['pisa' => 4, 'image' => 'switch'],
    ];
}
