<?php

namespace App\Services\Finhero\Pisa;

/**
 * FinHero Task 26, «El seguro y la franquicia» (the Intermediate and later): the
 * premium, the excess (the deductible) and what the insurer pays above it, a
 * repair that costs less than the excess, premiums set by risk, the no-claims
 * discount, and the co-payment of Zedville's own Basic health plan
 * (InsuranceService::PLANS and studentPart(): a Ƶ 800 broken arm, Ƶ 590 for the
 * student and Ƶ 210 for the insurer). PISA's "Scooter insurance" and question
 * 11 of the final exam (the excess), with other numbers so the exam stays a test.
 */
class InsuranceExcess extends PisaTask
{
    public const SLUG = 'excess';

    public const QUESTIONS = [
        ['pisa' => 2, 'image' => 'policy'],
        ['pisa' => 3, 'image' => 'repairs'],
        ['pisa' => 3, 'image' => 'repairs'],
        ['pisa' => 4, 'image' => 'ages'],
        ['pisa' => 4, 'image' => 'policy'],
        ['pisa' => 4, 'image' => 'health'],
    ];
}
