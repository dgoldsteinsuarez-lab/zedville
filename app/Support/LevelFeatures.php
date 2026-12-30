<?php

namespace App\Support;

use App\Models\GradeLevel;
use App\Models\User;

/**
 * What a level has (Daniel, 2026-11-09: "no quiero que el alumno entre en la
 * vida real de forma tan pesada ... no es necesario que se sepa al detalle la
 * diferencia entre TAE y TIN"; the lighter Intermediate he confirmed): the
 * heavier parts start in the Advance, and a level can have any of them
 * switched on or off in Admin > level > Level features
 * (grade_levels.features keeps only what differs from the default).
 *
 *  - loan_requests: asking the bank for a loan in its Loans tab (before: a
 *    simple loan only to pay an emergency or a fraud's loss, 6 months);
 *  - credit_card: the credit card (App\Services\CreditCardService);
 *  - zd_deposit: Zed Directo's 6-month deposit «IPC + 3 %» (its savings
 *    account stays);
 *  - insurance_choice: choosing the health plan (FinHero Task 15); without it
 *    the City Hall gives the Basic plan from the first bills;
 *  - youth_tax: Zedville's youth tax, 2 % withheld on payday and an automatic
 *    tax return (App\Services\YouthTax) - the Intermediate's;
 *  - investments: the bank's «Invest» tab (App\Services\Investments), which
 *    each school can also switch off for its own students (school_domains.investments).
 */
class LevelFeatures
{
    /** Each feature: [the levels (sort order) that have it by default, what the admin page calls it]. */
    public const FEATURES = [
        'loan_requests' => [[4, 5], 'Ask the bank for a loan (Loans tab). Off: a simple 6-month loan only to pay an emergency or a fraud.'],
        'credit_card' => [[4, 5], 'Credit card (bank tab, pay by card in the shops).'],
        'zd_deposit' => [[4, 5], 'Zed Directo 6-month deposit «IPC + 3 %» (the savings account is always there).'],
        'insurance_choice' => [[4, 5], 'Choose the health plan (FinHero Task 15). Off: the City Hall gives the Basic plan from the first bills.'],
        'youth_tax' => [[3], 'Youth tax: 2 % of the salary withheld on payday and an automatic tax return with the refund.'],
        'investments' => [[3, 4, 5], 'Investments (bank tab «Invest»: six companies and gold). A school can have them off: that is in Schools and classes > Schools.'],
    ];

    private static array $levels = [];

    /** Whether the student's level has it. */
    public static function on(string $feature, ?User $user): bool
    {
        $level = optional(optional(optional($user)->gradeRelation)->grade)->level;

        return $level ? self::forLevel($level)[$feature] ?? false : false;
    }

    /** @return array<string, bool> every feature for a level */
    public static function forLevel(GradeLevel $level): array
    {
        return self::$levels[$level->id] ??= self::resolve($level);
    }

    public static function default(string $feature, int $order): bool
    {
        return in_array($order, self::FEATURES[$feature][0] ?? [], true);
    }

    /** Saves a level's switches: only what differs from the default is kept. */
    public static function save(GradeLevel $level, array $on): void
    {
        $changed = [];
        foreach (array_keys(self::FEATURES) as $feature) {
            $value = in_array($feature, $on, true);
            if ($value !== self::default($feature, (int) $level->sort_order)) {
                $changed[$feature] = $value;
            }
        }
        $level->forceFill(['features' => $changed ? json_encode($changed) : null])->save();
        self::flush();
    }

    public static function flush(): void
    {
        self::$levels = [];
    }

    private static function resolve(GradeLevel $level): array
    {
        $saved = json_decode((string) $level->features, true) ?: [];
        $features = [];
        foreach (array_keys(self::FEATURES) as $feature) {
            $features[$feature] = array_key_exists($feature, $saved) ? (bool) $saved[$feature] : self::default($feature, (int) $level->sort_order);
        }

        return $features;
    }
}
