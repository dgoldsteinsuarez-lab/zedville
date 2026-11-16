<?php

namespace App\Services\Finhero\Pisa;

/**
 * FinHero Task 22, «Sueldo bruto y neto» (Daniel, 2026-11-15: "crear actividades tipo FinHero para estas
 * preguntas de PISA ... de diferentes niveles con ayuda al final, con las imágenes correspondientes"): gross
 * pay, the deductions on a pay slip (income tax, social security contributions), net pay, hourly pay with tips,
 * a deduction as a % of the gross pay, the Intermediate's youth tax (App\Services\YouthTax: 2% withheld on
 * payday) and a pay rise with the deductions at the same share. The PISA pay slip questions (the practice's
 * "Nora's Pay Slip"), "Saving for a Holiday", and question 6 of the final exam.
 */
class GrossAndNet extends PisaTask
{
    public const SLUG = 'pay';

    public const QUESTIONS = [
        ['pisa' => 1, 'image' => 'grossnet'],
        ['pisa' => 2, 'image' => 'payslip'],
        ['pisa' => 3, 'image' => 'shifts'],
        ['pisa' => 3, 'image' => 'payslip'],
        ['pisa' => 3, 'image' => 'youthtax'],
        ['pisa' => 4, 'image' => 'payslip'],
    ];
}
