<?php

namespace App\Support;

use Carbon\Carbon;

/**
 * Zedville is a small town, almost a village (Daniel, 2026-12-25: "pones que solo hay 3 citizens, no es cierto, este es
 * el número de alumnos, pero la ciudad tiene más habitantes, calcula una ciudad pequeña, casi una aldea"). The students
 * of the class are some of its people; these are the others, made up with the proportions of real ones, so that City
 * Hall's bulletin (App\Services\CityBulletin) talks about a whole town and never about a classmate.
 *
 * Checked on 2026-12-25:
 * - who they are: Spain, 2025 (INE: 14 % under 16 and 20.7 % over 64; 45.6 % with a job; 9.9 % unemployment);
 * - what they save: about 14 % of what comes in, like the EU's households in 2025 (Eurostat: 13.6 to 14.5 %);
 * - what they own: like the euro area (ECB, Distributional Wealth Accounts: the richest tenth has 56 %, half of the
 *   people 5 %).
 */
class Town
{
    /** Everyone but the students of the class. */
    public const PEOPLE = ['children' => 168, 'workers' => 547, 'unemployed' => 60, 'retired' => 248, 'others' => 177];

    /**
     * What comes in each month, in city salaries (config zedville.monthly_salary), and how much of it goes into needs and
     * wants; the rest is saved. The workers are five groups of the same size whose average is the city's salary: the
     * less someone earns, the more of it goes into needs.
     */
    private const WORKERS = [[.55, .72, .22], [.75, .64, .25], [.95, .57, .28], [1.15, .52, .30], [1.60, .44, .32]];

    private const RETIRED = [.50, .72, .21];

    private const UNEMPLOYED = [.30, .90, .10];

    /** The students earn the city's salary and live like the middle group. */
    private const STUDENT = [1.0, .57, .28];

    /** Wants through the year: presents and holidays, and quieter months after them. They come out of the savings. */
    private const SEASON = [1 => .95, .90, .95, 1.0, 1.0, 1.05, 1.12, 1.10, .92, .95, 1.0, 1.20];

    /** Of every 100 zeds of the town, what each tenth of its people has, the poorest first. */
    private const WEALTH = [0, .3, .7, 1.4, 2.6, 4.5, 7.5, 12, 15, 56];

    public static function inhabitants(int $students): int
    {
        return array_sum(self::PEOPLE) + $students;
    }

    public static function withJob(int $students): int
    {
        return self::PEOPLE['workers'] + $students;
    }

    /**
     * The town's month: the salaries, pensions and benefits that come in, what has gone into needs and wants up to
     * $day, and the whole month's shares. $rise: how much dearer needs and wants are (App\Services\PriceRise), 0.05 for 5 %.
     *
     * @return array{income: float, spent: float, needs: float, wants: float, savings: float}
     */
    public static function month(Carbon $month, int $students, float $rise = 0.0, ?int $day = null): array
    {
        $salary = (float) config('zedville.monthly_salary', 3952.40);
        $groups = array_map(fn ($group) => [self::PEOPLE['workers'] / count(self::WORKERS), ...$group], self::WORKERS);
        array_push($groups, [self::PEOPLE['retired'], ...self::RETIRED], [self::PEOPLE['unemployed'], ...self::UNEMPLOYED], [$students, ...self::STUDENT]);

        $income = $needs = $wants = 0.0;
        foreach ($groups as [$people, $earns, $need, $want]) {
            $comes = $people * $earns * $salary;
            $income += $comes;
            $needs += $comes * $need;
            $wants += $comes * $want;
        }
        $needs *= 1 + $rise;
        $wants *= (1 + $rise) * self::SEASON[$month->month];

        // the bills go out on the 7th, over half of the needs; the rest is bought day by day
        $done = $day === null ? 1.0 : min(1.0, $day / $month->daysInMonth);

        return [
            'income' => $income,
            'spent' => $needs * (.55 + .45 * $done) + $wants * $done,
            'needs' => $needs, 'wants' => $wants, 'savings' => max(0.0, $income - $needs - $wants),
        ];
    }

    /** How the town's money is shared, in %: what the richest fifth and the poorest half have. */
    public static function wealth(): array
    {
        return ['fifth' => (int) round(array_sum(array_slice(self::WEALTH, -2))), 'half' => (int) round(array_sum(array_slice(self::WEALTH, 0, 5)))];
    }
}
