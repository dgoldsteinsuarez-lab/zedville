<?php

namespace App\Support;

/**
 * The charts in the Library's lessons (Daniel, 2026-11-16: "in the library, there are no graphics that can help
 * explain the content, for example, in Economist or Advance, work on this"): for each module, the figures and the
 * lesson section each comes after ('after', from 0). Drawn by App\Support\Figure; every text is English here and
 * translated in resources/content-translations/<locale>/library.php.
 *
 * Every number comes from its lesson (database/seeders/data/{advance,economist}_learning_content.json) or from the
 * code the lesson describes (LoanService::quote, CreditCardService::payoff); change them together.
 */
class LibraryFigures
{
    /** A module's figures, keyed by the lesson section they come after. */
    public static function for(string $moduleKey): array
    {
        $figures = [];
        foreach (self::all()[$moduleKey] ?? [] as $figure) {
            $figures[$figure['after']][] = $figure;
        }

        return $figures;
    }

    public static function all(): array
    {
        return [
            // ---- Advance ----
            'lib_advance_1' => [[
                'after' => 1, 'type' => 'line', 'title' => 'A year with one health problem',
                'x' => ['label' => 'Cost of the health problem (zeds)', 'min' => 0, 'max' => 4000, 'ticks' => [0, 1000, 2000, 3000, 4000]],
                'y' => ['label' => 'What you pay in the year (zeds)', 'min' => 0, 'max' => 2000, 'ticks' => [0, 500, 1000, 1500, 2000], 'unit' => 'zeds'],
                'series' => [
                    // 12 × 30 + the first 500 + 30 % of the rest
                    ['name' => 'Basic', 'color' => 1, 'points' => [[0, 360], [500, 860], [4000, 1910]], 'label_at' => [3900, 1910], 'side' => 'above'],
                    // 12 × 80 + 10 %
                    ['name' => 'Complete', 'color' => 2, 'points' => [[0, 960], [4000, 1360]], 'label_at' => [3900, 1360], 'side' => 'below'],
                ],
                'marks' => [['x' => 1250, 'y' => 1085, 'label' => 'Same cost: :value', 'value' => 1085, 'side' => 'below', 'anchor' => 'start']],
            ]],
            'lib_advance_2' => [[
                'after' => 2, 'type' => 'bars', 'title' => 'Interest paid on 1,000 zeds', 'unit' => 'zeds', 'decimals' => 2,
                'rows' => [
                    ['label' => 'Loan over 6 months', 'value' => 22.64],
                    ['label' => 'Loan over 12 months', 'value' => 42.32],
                    ['label' => 'Loan over 24 months', 'value' => 82.39],
                    ['label' => 'Card, paying 100 zeds a month', 'value' => 75.90],
                    ['label' => 'Card, paying only the minimum', 'value' => 479.24],
                ],
                'emphasis' => 4,
                'note' => 'Paying only the minimum, the card takes 58 months to pay off.',
            ]],
            'lib_advance_3' => [[
                'after' => 2, 'type' => 'line', 'title' => '1,000 zeds at 6% a year',
                'x' => ['label' => 'Years', 'min' => 0, 'max' => 24, 'ticks' => [0, 6, 12, 18, 24]],
                'y' => ['label' => 'Zeds', 'min' => 0, 'max' => 5000, 'ticks' => [0, 1000, 2000, 3000, 4000, 5000], 'unit' => 'zeds'],
                'series' => [
                    ['name' => 'Compound interest', 'color' => 1, 'points' => self::curve(fn ($t) => 1000 * 1.06 ** $t, 0, 24, 2), 'label_at' => [24, 4049], 'side' => 'above'],
                    ['name' => 'Simple interest', 'color' => 2, 'points' => [[0, 1000], [24, 2440]], 'label_at' => [15, 1900], 'side' => 'below', 'anchor' => 'start'],
                ],
                'marks' => [['x' => 12, 'y' => 2012, 'label' => 'Doubled in about 12 years', 'side' => 'above', 'anchor' => 'end']],
            ]],
            'lib_advance_4' => [[
                'after' => 1, 'type' => 'bars', 'title' => 'How much prices rose, by product', 'unit' => 'percent', 'diverging' => true,
                'rows' => [
                    ['label' => 'Oil', 'value' => 20],
                    ['label' => 'Electricity', 'value' => 15],
                    ['label' => 'Fruit and vegetables', 'value' => 12],
                    ['label' => 'Transport', 'value' => 8],
                    ['label' => 'Clothes', 'value' => 2],
                    ['label' => 'Internet', 'value' => 0],
                    ['label' => 'Electronics', 'value' => -3],
                ],
                'reference' => ['value' => 5, 'label' => 'Price index: :value'],
            ]],
            'lib_advance_5' => [[
                'after' => 1, 'type' => 'bars', 'title' => 'Real interest with prices 5% up', 'unit' => 'percent', 'diverging' => true,
                'rows' => [
                    ['label' => 'Cash at home', 'value' => -5],
                    ['label' => 'Emergency Fund', 'value' => -3],
                    ['label' => 'Money Market Account', 'value' => 1],
                    ['label' => "Zed Directo's savings account", 'value' => 2],
                    ['label' => "Zed Directo's “CPI + 3%” deposit", 'value' => 3],
                ],
            ]],
            'lib_advance_6' => [[
                'after' => 1, 'type' => 'market', 'title' => "Zedville's weekly strawberry market",
                'x' => ['label' => 'Kilos a week', 'min' => 200, 'max' => 1000, 'ticks' => [200, 400, 600, 800, 1000]],
                'y' => ['label' => 'Zeds a kilo', 'min' => 2, 'max' => 6, 'ticks' => [2, 3, 4, 5, 6], 'unit' => 'zeds'],
                'demand' => [[300, 5.5], [860, 2.7]],
                'supply' => [[300, 2.5], [900, 5.5]],
                'marks' => [['x' => 600, 'y' => 4, 'label' => 'Equilibrium: 4 zeds, 600 kg', 'side' => 'middle', 'anchor' => 'end']],
            ]],
            'lib_advance_7' => [[
                'after' => 0, 'type' => 'columns', 'title' => 'Public debt, in millions of zeds',
                'parts' => [['name' => 'Debt at the start', 'color' => 'gray'], ['name' => 'Deficits added', 'color' => 3]],
                'columns' => [
                    ['label' => 'Today', 'parts' => [200, 0]],
                    ['label' => 'Year 1', 'parts' => [200, 20]],
                    ['label' => 'Year 2', 'parts' => [200, 40]],
                    ['label' => 'Year 3', 'parts' => [200, 60]],
                ],
                'note' => 'A deficit of 20 million a year, covered by borrowing.',
            ]],
            'lib_advance_8' => [[
                'after' => 1, 'type' => 'bars', 'title' => 'A 60-dollar game, in zeds', 'unit' => 'zeds',
                'rows' => [
                    ['label' => '1 zed = 1.00 dollar', 'value' => 60],
                    ['label' => '1 zed = 1.20 dollars', 'value' => 50],
                    ['label' => '1 zed = 1.50 dollars', 'value' => 40],
                ],
                'note' => 'The stronger the zed, the fewer zeds a thing from abroad costs.',
            ]],
            'lib_advance_9' => [[
                'after' => 1, 'type' => 'line', 'title' => "Zedville's income tax: marginal and average rate",
                'x' => ['label' => 'Income a year (thousands of zeds)', 'min' => 0, 'max' => 60, 'ticks' => [0, 12, 20, 30, 40, 50, 60]],
                'y' => ['label' => 'Tax rate (%)', 'min' => 0, 'max' => 40, 'ticks' => [0, 10, 20, 30, 40], 'unit' => 'percent', 'decimals' => 0],
                'series' => [
                    ['name' => 'Marginal rate', 'color' => 2, 'points' => [[0, 0], [12, 0], [12, 20], [40, 20], [40, 35], [60, 35]], 'label_at' => [60, 35], 'side' => 'above'],
                    ['name' => 'Average rate', 'color' => 1, 'points' => self::curve(fn ($i) => $i ? self::incomeTax($i * 1000) / ($i * 1000) * 100 : 0, 0, 60, 2),
                        'label_at' => [60, self::incomeTax(60000) / 600], 'side' => 'above'],
                ],
            ]],

            // ---- Advance Economist ----
            'lib_economist_1' => [[
                'after' => 2, 'type' => 'market', 'title' => 'Smoothies: shortage, surplus and equilibrium',
                'x' => ['label' => 'Smoothies a day', 'min' => 200, 'max' => 800, 'ticks' => [200, 300, 400, 500, 600, 700, 800]],
                'y' => ['label' => 'Zeds a smoothie', 'min' => 2, 'max' => 6, 'ticks' => [2, 3, 4, 5, 6], 'unit' => 'zeds'],
                // through 300 at 5 and 700 at 3; supply through 400 at 3 and 600 at 5
                'demand' => [[200, 5.5], [760, 2.7]],
                'supply' => [[350, 2.5], [650, 5.5]],
                'gaps' => [
                    ['price' => 3, 'from' => 400, 'to' => 700, 'label' => 'Shortage: :value', 'side' => 'below'],
                    ['price' => 5, 'from' => 300, 'to' => 600, 'label' => 'Surplus: :value', 'side' => 'above'],
                ],
                'marks' => [['x' => 500, 'y' => 4, 'label' => 'Equilibrium', 'side' => 'middle', 'anchor' => 'end']],
            ]],
            'lib_economist_2' => [[
                'after' => 1, 'type' => 'columns', 'title' => 'Bus tickets: revenue a day (zeds)', 'max' => 2500,
                'columns' => [
                    ['label' => ['Before', '1,000 tickets × 2.00'], 'value' => 2000],
                    ['label' => ['After', '900 tickets × 2.50'], 'value' => 2250],
                ],
                'emphasis' => 1,
                'note' => 'Price +25%, tickets −10%: demand is inelastic, so revenue rises.',
            ]],
            'lib_economist_3' => [[
                'after' => 0, 'type' => 'columns', 'title' => 'A tonne of paper (zeds)',
                'parts' => [['name' => 'Paid by the mill', 'color' => 1], ['name' => 'Harm downstream', 'color' => 3]],
                'columns' => [
                    ['label' => 'Private cost', 'parts' => [300, 0]],
                    ['label' => 'Social cost', 'parts' => [300, 60]],
                ],
            ]],
            'lib_economist_4' => [[
                'after' => 0, 'type' => 'columns', 'title' => 'A juice: who pays the 0.50-zed tax', 'unit' => 'zeds', 'decimals' => 2,
                'parts' => [['name' => 'The seller keeps', 'color' => 1], ['name' => 'Tax', 'color' => 3]],
                'columns' => [
                    ['label' => 'Before the tax', 'parts' => [2.00, 0]],
                    ['label' => 'With the tax', 'parts' => [1.90, 0.50]],
                ],
                'note' => 'The price rises 0.40 zeds (buyers pay that) and the seller keeps 0.10 less.',
            ]],
            'lib_economist_5' => [[
                'after' => 0, 'type' => 'columns', 'title' => 'Real growth ≈ nominal growth − inflation', 'unit' => 'percent',
                'columns' => [
                    ['label' => 'Nominal GDP', 'value' => 6],
                    ['label' => 'Prices', 'value' => 4],
                    ['label' => 'Real GDP', 'value' => 2],
                ],
                'emphasis' => 2,
            ]],
            'lib_economist_6' => [[
                'after' => 1, 'type' => 'columns', 'title' => 'Interest a year on a 60,000-zed variable-rate loan', 'unit' => 'zeds',
                'columns' => [
                    ['label' => 'At 3%', 'value' => 1800],
                    ['label' => 'At 4%', 'value' => 2400],
                ],
                'emphasis' => 1,
                'note' => 'One percentage point more: 600 zeds more a year.',
            ]],
            'lib_economist_7' => [[
                'after' => 2, 'type' => 'columns', 'title' => 'GDP rise from 10 million of new spending (MPC 0.75), in millions', 'decimals' => 1,
                'columns' => array_merge(
                    array_map(fn ($round) => ['label' => (string) $round, 'value' => round(10 * (1 - 0.75 ** $round) / 0.25, 1)], range(1, 6)),
                    [['label' => 'All', 'value' => 40]]
                ),
                'emphasis' => 6,
                'x_label' => 'Rounds of spending',
            ]],
            'lib_economist_8' => [[
                'after' => 0, 'type' => 'bars', 'title' => 'What one bike costs, in kilos of cheese given up',
                'rows' => [
                    ['label' => 'Zedland', 'value' => 2],
                    ['label' => 'The neighbouring country', 'value' => 4],
                ],
                'emphasis' => 0,
                'note' => 'Zedland gives up less cheese for each bike: its comparative advantage is in bikes.',
            ]],
            'lib_economist_9' => [[
                'after' => 1, 'type' => 'line', 'title' => 'A Lorenz curve',
                'x' => ['label' => 'People, poorest first (%)', 'min' => 0, 'max' => 100, 'ticks' => [0, 20, 40, 60, 80, 100]],
                'y' => ['label' => 'Share of all income (%)', 'min' => 0, 'max' => 100, 'ticks' => [0, 20, 40, 60, 80, 100], 'unit' => 'percent'],
                'series' => [
                    ['name' => 'Line of equality', 'color' => 'gray', 'points' => [[0, 0], [100, 100]], 'no_dot' => true],
                    // the area between the lines is about 0.2 of the 0.5 under the diagonal: a Gini of about 0.4
                    ['name' => 'Lorenz curve', 'color' => 1, 'points' => [[0, 0], [20, 5], [40, 14], [60, 29], [80, 51], [100, 100]], 'no_dot' => true,
                        'label_at' => [100, 30], 'side' => 'middle'],
                ],
                'fill_between' => [0, 1],
                'marks' => [['x' => 68, 'y' => 52, 'label' => 'Gini ≈ 0.4', 'dot' => false, 'side' => 'middle', 'anchor' => 'middle']],
            ]],
        ];
    }

    /** Points of a function from $from to $to every $step. */
    private static function curve(callable $f, float $from, float $to, float $step): array
    {
        $points = [];
        for ($x = $from; $x <= $to + 1e-9; $x += $step) {
            $points[] = [$x, round($f($x), 2)];
        }

        return $points;
    }

    /** Zedville's income tax (lib_advance_9): 0 % to 12,000 zeds a year, 20 % to 40,000, 35 % above. */
    private static function incomeTax(float $income): float
    {
        return 0.20 * max(0, min($income, 40000) - 12000) + 0.35 * max(0, $income - 40000);
    }
}
