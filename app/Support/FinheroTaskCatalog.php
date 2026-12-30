<?php

namespace App\Support;

/**
 * The FinHero Tasks an admin can assign, and the levels (sort order) each is
 * for. Admin > level > FinHero tasks offers the level's own first and the
 * rest under "Other levels", so nothing is lost (Daniel, 2026-11-09: a lighter
 * Intermediate - "cuáles actividades son realmente necesarias para
 * intermedio" - the table he confirmed): the Intermediate keeps one task a
 * theme, the rest move to the Advance.
 */
class FinheroTaskCatalog
{
    /** key => [name, levels, when (shown next to the name)]. */
    public const TASKS = [
        'task_1' => ['Classify Your Salary', [1, 2, 3, 4, 5], null],
        'task_2' => ['Budget Calculations', [1, 2, 3, 4, 5], null],
        // 50/30/20 for the Rookie (the Junior has its own, made easy: task 31); Task 5 replaces them from
        // the Intermediate on (Daniel, 2026-11-04)
        'task_3' => ['Budget Rule', [2], null],
        // Daniel, 2026-11-15: "el junior debería tener también la regla de 20-30-50%, aunque simplificada"
        'task_31' => ['The 50/30/20 rule, made easy', [1], 'month 5'],
        'task_4' => ['IT TASK 4 Budgeting', [1, 2], null],
        'task_5' => ['How much have I saved?', [3, 4, 5], 'every month'],
        // Zedville's two kinds of taxes, with the Intermediate's youth tax (App\Services\YouthTax)
        'task_18' => ['Direct or indirect? Taxes', [3, 4, 5], 'month 1'],
        // the price rise of the level's second month (App\Services\PriceRise)
        'task_9' => ['What went up?', [3, 4, 5], 'from month 2'],
        'task_11' => ['What is my salary worth?', [3, 4, 5], 'from month 2'],
        // compound interest (financial education, not the Money Factory)
        'task_7' => ['Who will have more?', [3, 4, 5], 'month 3'],
        'task_17' => ['Your money grows', [3, 4, 5], 'month 3, Required'],
        // the Advance's: more of the same themes, and the heavier ones
        'task_6' => ['The snowball: compound interest', [4, 5], null],
        'task_8' => ['The rule of 72', [4, 5], null],
        'task_10' => ['My shopping, before and after', [4, 5], null],
        'task_12' => ['How much is left to save?', [4, 5], null],
        'task_13' => ['What is my money worth?', [4, 5], null],
        'task_14' => ['Move the line: supply and demand', [4, 5], null],
        'task_15' => ['Choose your health insurance', [4, 5], 'Required, the first month'],
        'task_16' => ['Compare two loans', [4, 5], 'Required'],
        // what the PISA questions ask and Zedville didn't teach (App\Services\Finhero\Pisa, 2026-11-15)
        'task_19' => ['Which is cheaper?', [2], 'month 3'],
        // its second half: tickets, passes, too big a pack (Daniel, 2026-12-22: "a bit too long and boring to do all of them at once")
        'task_32' => ['Which is cheaper? 2', [2], 'month 4'],
        'task_20' => ['Receipts and invoices', [2], 'month 7'],
        'task_21' => ['Sales and discounts', [2], 'month 5'],
        'task_22' => ['Gross and net pay', [2, 3], 'month 3'],
        'task_23' => ['Contracts and safe giving', [2], 'month 7'],
        'task_24' => ['Read your bank statement', [2], 'month 7'],
        'task_25' => ['Reach your savings goal', [2], 'month 4'],
        'task_26' => ['Insurance and the excess', [3, 4, 5], 'month 5'],
        'task_27' => ['Longer loan, more interest', [3, 4, 5], 'month 6'],
        'task_28' => ['Income tax in bands', [3, 4, 5], 'month 9'],
        'task_29' => ['Shop safely online', [3, 4, 5], 'month 7'],
        'task_30' => ['What is a share?', [3, 4, 5], 'month 3'],
    ];

    /**
     * The PISA levels (1-5) each task works on, the easiest and the hardest
     * (Daniel, 2026-11-15: "añadir a las actividades viejas y nuevas el nivel
     * correspondiente de PISA"), after the OECD's description of each level of
     * financial literacy; a PISA task's are its questions' (Finhero\Pisa\*).
     */
    public const PISA = [
        'task_1' => [1, 2],
        'task_2' => [2, 3],
        'task_3' => [2, 3],
        'task_4' => [2, 3],
        'task_5' => [2, 3],
        'task_6' => [3, 4],
        'task_7' => [3, 4],
        'task_8' => [4, 5],
        'task_9' => [2, 3],
        'task_10' => [2, 3],
        'task_11' => [3, 4],
        'task_12' => [2, 3],
        'task_13' => [4, 5],
        'task_14' => [4, 5],
        'task_15' => [3, 4],
        'task_16' => [4, 5],
        'task_17' => [3, 4],
        'task_18' => [2, 3],
        'task_19' => [1, 3],
        'task_20' => [1, 5],
        'task_21' => [1, 4],
        'task_22' => [1, 4],
        'task_23' => [1, 4],
        'task_24' => [2, 5],
        'task_25' => [2, 4],
        'task_26' => [2, 4],
        'task_27' => [3, 5],
        'task_28' => [3, 5],
        'task_29' => [2, 5],
        'task_30' => [2, 4],
        'task_31' => [1, 2],
        'task_32' => [2, 4],
    ];

    /** [easiest, hardest], or null. */
    public static function pisa(string $key): ?array
    {
        return self::PISA[$key] ?? null;
    }

    /** The tasks with a salary in their exercise: the others don't use one. */
    public const WITH_SALARY = ['task_1', 'task_2', 'task_3', 'task_4'];

    /** The tasks for what the PISA questions ask (Finhero\Pisa, 2026-11-15): a group of their own in the list. */
    public const PISA_TASKS = ['task_19', 'task_32', 'task_20', 'task_21', 'task_22', 'task_23', 'task_24', 'task_25', 'task_26', 'task_27', 'task_28', 'task_29', 'task_30'];

    /**
     * [own, others, pisa]: each key => [its name (the activity's), its label (with when)], for the
     * level of that sort order (0: every task as the level's). The PISA tasks go apart - the
     * level's first -, so the level's own tasks stay the ones Daniel chose (the lighter
     * Intermediate, 2026-11-09).
     */
    public static function forLevel(int $order): array
    {
        $own = [];
        $others = [];
        $pisaOwn = [];
        $pisaOthers = [];
        foreach (self::TASKS as $key => [$name, $levels, $when]) {
            $pisa = self::pisa($key);
            $entry = [$name, $name . ($when ? ' (' . $when . ')' : '') . ($pisa ? ' · PISA ' . implode('–', array_unique($pisa)) : '')];
            $mine = !$order || in_array($order, $levels, true);
            if (in_array($key, self::PISA_TASKS, true)) {
                $mine ? $pisaOwn[$key] = $entry : $pisaOthers[$key] = $entry;
            } elseif ($mine) {
                $own[$key] = $entry;
            } else {
                $others[$key] = $entry;
            }
        }

        return [$own, $others, $pisaOwn + $pisaOthers];
    }
}
