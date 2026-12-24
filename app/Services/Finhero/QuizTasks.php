<?php

namespace App\Services\Finhero;

use App\Services\Finhero\CompoundInterest\EarlyStart;
use App\Services\Finhero\CompoundInterest\RuleOf72;
use App\Services\Finhero\CompoundInterest\Snowball;
use App\Services\Finhero\CompoundInterest\YourMoneyGrows;
use App\Services\Finhero\Credit\CompareLoans;
use App\Services\Finhero\Inflation\LeftToSave;
use App\Services\Finhero\Inflation\MoveTheLine;
use App\Services\Finhero\Inflation\MyBasket;
use App\Services\Finhero\Inflation\MySalary;
use App\Services\Finhero\Inflation\RealInterest;
use App\Services\Finhero\Inflation\WhatRose;
use App\Services\Finhero\Insurance\ChoosePlan;
use App\Services\Finhero\Tax\DirectOrIndirect;
use App\Services\MoneyFactory\Activities;
use App\Models\User;

/**
 * FinHero Tasks made of a chart and questions to choose an answer for, graded
 * on the server (the answers never reach the page), for the Intermediate:
 * compound interest, Tasks 6-8 (Daniel, 2026-11-08: financial education, "no
 * tanto a la circulación del dinero" - not the Money Factory), and the price
 * rise of its second month, Tasks 9-13 (what went up, my shopping before and
 * after, what my salary is worth, what is left to save, the real interest)
 * and Task 14, the macro chart behind it, where the student moves the line;
 * Task 15, the health insurance: work out the cases, then choose a plan;
 * Task 16, two loans compared; Task 17, the student's own Money Market growing;
 * Task 18, the two kinds of taxes, with the Intermediate's youth tax.
 * Each student gets their own numbers; a task is done when every answer is
 * right (and, with a finish() of its own, when that says so). The questions
 * use the Money Factory's format (MoneyFactory\Activities::choice); 'lang' is
 * the file of the task's texts, 'text' where they are when the task has a
 * file of its own. From Task 19, what the PISA questions ask (Finhero\Pisa,
 * 2026-11-15): each question with its PISA level and picture, help at the end.
 */
class QuizTasks
{
    public const ALL = [
        'task_6' => ['class' => Snowball::class, 'key' => 'snowball', 'icon' => '⛄', 'lang' => 'compound'],
        'task_7' => ['class' => EarlyStart::class, 'key' => 'early', 'icon' => '⏳', 'lang' => 'compound'],
        'task_8' => ['class' => RuleOf72::class, 'key' => 'rule72', 'icon' => '✖️', 'lang' => 'compound'],
        'task_9' => ['class' => WhatRose::class, 'key' => 'rise', 'icon' => '📈', 'lang' => 'inflation'],
        'task_10' => ['class' => MyBasket::class, 'key' => 'basket', 'icon' => '🧺', 'lang' => 'inflation'],
        'task_11' => ['class' => MySalary::class, 'key' => 'salary', 'icon' => '💶', 'lang' => 'inflation'],
        'task_12' => ['class' => LeftToSave::class, 'key' => 'left', 'icon' => '🐷', 'lang' => 'inflation'],
        'task_13' => ['class' => RealInterest::class, 'key' => 'real', 'icon' => '🏦', 'lang' => 'inflation'],
        'task_14' => ['class' => MoveTheLine::class, 'key' => 'shift', 'icon' => '⚖️', 'lang' => 'inflation'],
        'task_15' => ['class' => ChoosePlan::class, 'key' => 'choose', 'icon' => '🩺', 'lang' => 'insurance'],
        'task_16' => ['class' => CompareLoans::class, 'key' => 'compare', 'icon' => '🔍', 'lang' => 'credit'],
        'task_17' => ['class' => YourMoneyGrows::class, 'key' => 'grows', 'icon' => '🌱', 'lang' => 'compound'],
        'task_18' => ['class' => DirectOrIndirect::class, 'key' => 'kinds', 'icon' => '🏛️', 'lang' => 'tax'],
        'task_19' => ['class' => Pisa\ComparePrices::class, 'key' => 'prices', 'icon' => '🏷️', 'lang' => 'pisa_prices', 'text' => 'pisa_prices'],
        'task_20' => ['class' => Pisa\ReceiptsAndInvoices::class, 'key' => 'receipts', 'icon' => '🧾', 'lang' => 'pisa_receipts', 'text' => 'pisa_receipts'],
        'task_21' => ['class' => Pisa\Discounts::class, 'key' => 'sales', 'icon' => '🛍️', 'lang' => 'pisa_sales', 'text' => 'pisa_sales'],
        'task_22' => ['class' => Pisa\GrossAndNet::class, 'key' => 'pay', 'icon' => '💼', 'lang' => 'pisa_pay', 'text' => 'pisa_pay'],
        'task_23' => ['class' => Pisa\ContractsAndGiving::class, 'key' => 'contracts', 'icon' => '✍️', 'lang' => 'pisa_contracts', 'text' => 'pisa_contracts'],
        'task_24' => ['class' => Pisa\ReadTheStatement::class, 'key' => 'statement', 'icon' => '📄', 'lang' => 'pisa_statement', 'text' => 'pisa_statement'],
        'task_25' => ['class' => Pisa\SavingsGoal::class, 'key' => 'goals', 'icon' => '🎯', 'lang' => 'pisa_goals', 'text' => 'pisa_goals'],
        'task_26' => ['class' => Pisa\InsuranceExcess::class, 'key' => 'excess', 'icon' => '🛵', 'lang' => 'pisa_excess', 'text' => 'pisa_excess'],
        'task_27' => ['class' => Pisa\LoanTerms::class, 'key' => 'loanterm', 'icon' => '📆', 'lang' => 'pisa_loanterm', 'text' => 'pisa_loanterm'],
        'task_28' => ['class' => Pisa\TaxBands::class, 'key' => 'bands', 'icon' => '📶', 'lang' => 'pisa_bands', 'text' => 'pisa_bands'],
        'task_29' => ['class' => Pisa\ShopSafelyOnline::class, 'key' => 'online', 'icon' => '🔒', 'lang' => 'pisa_online', 'text' => 'pisa_online'],
        'task_30' => ['class' => Pisa\WhatIsAShare::class, 'key' => 'shares', 'icon' => '📊', 'lang' => 'pisa_shares', 'text' => 'pisa_shares'],
        // the Junior's 50/30/20, made easy (2026-11-15): the same engine as the PISA tasks
        'task_31' => ['class' => Pisa\EasyBudgetRule::class, 'key' => 'jars', 'icon' => '🍯', 'lang' => 'pisa_jars', 'text' => 'pisa_jars'],
        // the second half of Task 19 (2026-12-22)
        'task_32' => ['class' => Pisa\ComparePasses::class, 'key' => 'passes', 'icon' => '🎫', 'lang' => 'pisa_passes', 'text' => 'pisa_passes'],
    ];

    public static function has(string $activityKey): bool
    {
        return isset(self::ALL[$activityKey]);
    }

    /** The questions, with the right answers and the explanations. */
    public static function questions(string $activityKey, int $studentId): array
    {
        return self::ALL[$activityKey]['class']::questions($studentId);
    }

    /** What the page shows above the questions. */
    public static function stage(string $activityKey, int $studentId): array
    {
        return self::ALL[$activityKey]['class']::stage($studentId);
    }

    /** The questions as the page gets them: without the answers and the explanations. */
    public static function forPage(array $questions): array
    {
        return Activities::forPage($questions);
    }

    /** @return array<int, bool> whether each answer is right */
    public static function grade(array $questions, array $answers): array
    {
        return Activities::grade($questions, $answers);
    }

    /**
     * Every answer right: what else the task does with the request (Task 15
     * chooses the plan sent). ['complete' => whether the task is done now,
     * 'extra' => more for the page, 'error' => why the request was refused].
     */
    public static function finish(string $activityKey, User $user, array $input): array
    {
        $class = self::ALL[$activityKey]['class'];

        return method_exists($class, 'finish') ? $class::finish($user, $input) : ['complete' => true];
    }
}
