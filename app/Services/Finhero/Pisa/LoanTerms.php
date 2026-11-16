<?php

namespace App\Services\Finhero\Pisa;

/**
 * FinHero Task 27, «Más plazo, más intereses» (the Intermediate and later): the
 * same loan over more months has a smaller instalment but costs more interest in
 * all (total repaid = instalment × months, interest = total repaid − amount
 * borrowed), with Zedville's own 8 % APR loan (LoanService::quote(): Ƶ 2,700 over
 * 12 months, Ƶ 234.52 a month and Ƶ 114.24 of interest; over 24, Ƶ 121.77 and
 * Ƶ 222.48 - amounts whose last instalment equals the others, so instalment ×
 * months is exactly the bank's total); then switching to a cheaper loan when
 * there is a fee, counted with simple yearly interest as PISA does, and the
 * early-repayment fee in the small print. PISA's "Music system" and "Should Tom
 * switch his loan?", with other numbers.
 */
class LoanTerms extends PisaTask
{
    public const SLUG = 'loanterm';

    public const QUESTIONS = [
        ['pisa' => 3, 'image' => 'offer'],
        ['pisa' => 4, 'image' => 'offer'],
        ['pisa' => 4, 'image' => 'offer'],
        ['pisa' => 5, 'image' => 'switch'],
        ['pisa' => 5, 'image' => 'switch'],
        ['pisa' => 5, 'image' => 'contract'],
    ];
}
