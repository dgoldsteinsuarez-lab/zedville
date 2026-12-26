<?php

namespace App\Support\Graphs;

/** The graphs of the IB course's unit 4: trade, protection, exchange rates, the balance of payments and poverty. */
class World
{
    // ── 4.1 The benefits of trade ───────────────────────────────────

    public static function trade(): array
    {
        return [
            'imports' => ['near' => ['exports', 'tariff', 'eq'], 'pair' => 'exports', 'draw' => fn () => self::open(28),
                'read' => [['imports_are', [], ['n:40', 'n:30', 'n:70', 'n:50'], fn () => self::numbers(3), '70 − 30 = 40'], ['made_here', [], ['n:30', 'n:40', 'n:70', 'n:50'], fn () => self::numbers(3), 'l:S → 30']]],
            'exports' => ['near' => ['imports', 'tariff', 'eq'], 'pair' => 'imports', 'draw' => fn () => self::open(70),
                'read' => [['exports_are', [], ['n:40', 'n:30', 'n:70', 'n:50'], fn () => self::numbers(7), '70 − 30 = 40'], ['bought_here', [], ['n:30', 'n:40', 'n:70', 'n:50'], fn () => self::numbers(7), 'l:D → 30']]],
        ];
    }

    /** HL: comparative advantage. */
    public static function advantage(): array
    {
        $plot = fn () => new Plot('cars', 'food');
        $two = fn (array $a, array $b) => $plot()->curve(Curve::line(...$a), null, 'blue')->curve(Curve::line(...$b), null, 'orange');
        $numbers = fn () => ($s = new Scale(100, 100))->plot('cars', 'food_t', 10, 10)->curve($s->line(0, 80, 40, 0), null, 'blue')->curve($s->line(0, 40, 80, 0), null, 'orange')->say($s->x(12), $s->y(70), 'A')->say($s->x(62), $s->y(16), 'B');

        return [
            'comp-adv' => ['near' => ['abs-adv', 'no-gain', 'trade-beyond'], 'pair' => 'no-gain', 'draw' => fn () => $two([0, 84, 40, 0], [0, 40, 84, 0])->say(16, 68, 'A')->say(66, 16, 'B'),
                'read' => [['cost_of_car', ['a' => 'l:A'], ['t:2', 't:0.5', 't:40', 't:80'], $numbers, '80 ÷ 40 = 2'], ['who_cars', [], ['l:B', 'l:A', 'both_same', 'cannot_tell'], $numbers, 'A: 80 ÷ 40 = 2 · B: 40 ÷ 80 = n:0.5']]],
            'abs-adv' => ['near' => ['comp-adv', 'no-gain', 'trade-beyond'], 'draw' => fn () => $two([0, 84, 84, 0], [0, 48, 26, 0])->say(52, 42, 'A')->say(10, 18, 'B')],
            'no-gain' => ['near' => ['comp-adv', 'trade-beyond', 'ppc-increasing'], 'draw' => fn () => $two([0, 84, 70, 0], [0, 48, 40, 0])->say(48, 36, 'A')->say(12, 22, 'B')],
            'trade-beyond' => ['near' => ['ppc-inside', 'abs-adv', 'no-gain'], 'pair' => 'comp-adv', 'draw' => fn () => $plot()->curve(Curve::line(0, 84, 40, 0), null, 'blue')->say(5, 22, 'PPC', 'start')
                ->curve(Curve::line(0, 84, 80, 0), null, 'green', ['dash' => true])->guide(38, 44.1, '', '')->dot(20, 42, 'A', -11, 12)->dot(38, 44.1, 'B', 10, -9)],
        ];
    }

    /** An open market: at the world price, what isn't made here comes in, and what isn't bought here goes out. */
    private static function open(float $price): Plot
    {
        [$d, $s] = [Market::demand(), Market::supply()];
        [$xd, $xs] = [$d->x($price), $s->x($price)];
        $low = $price < 48;

        return Market::plot()->guide(...[...$d->meet($s), null, 'P_d'])->guide($xs, $price, 'Q_s', 'P_w')->guide($xd, $price, 'Q_d')->across($price, null, 'green', ['to' => 92])->curve($d, 'D', 'blue')->curve($s, 'S', 'orange')
            ->span(min($xd, $xs) + 2, $price + ($low ? -7 : 7), max($xd, $xs) - 2, $price + ($low ? -7 : 7))->dot($xd, $price)->dot($xs, $price);
    }

    private static function numbers(float $world, ?float $new = null): Plot
    {
        $s = new Scale(100, 10);
        $plot = $s->plot('quantity', 'price_z', 10, 1)->curve($s->line(0, 10, 100, 0)->between(4, 88), 'D', 'blue')->curve($s->line(0, 0, 100, 10)->between(4, 88), 'S', 'orange')
            ->across($s->y($world), 'P_w', 'green', ['to' => 92]);

        return $new ? $plot->across($s->y($new), 'P_2', 'green', ['to' => 92, 'dash' => true]) : $plot;
    }

    // ── 4.2 Protection ──────────────────────────────────────────────

    public static function protection(): array
    {
        return [
            'tariff' => ['near' => ['quota', 'prod-subsidy', 'exp-subsidy'], 'draw' => fn () => self::tariff(),
                'read' => [['area', [], ['tariff_revenue', 'welfare_loss', 'firms_profit', 'consumer_surplus'], fn () => self::tariff('rectangle')], ['areas', [], ['welfare_loss', 'tariff_revenue', 'firms_profit', 'consumer_surplus'], fn () => self::tariff('triangles')]]],
            'quota' => ['near' => ['tariff', 'prod-subsidy', 'exp-subsidy'], 'draw' => function () {
                [$d, $s] = [Market::demand(), Market::supply()];
                $by = 20;
                $quota = $s->between($s->x(24), 88)->move($by);
                [$x, $y] = $quota->meet($d);

                return Market::plot()->guide($s->x(24), 24, 'Q_1', 'P_w')->guide($d->x(24), 24, 'Q_2')->guide($x, $y, 'Q_3', 'P_2')->across(24, null, 'green', ['to' => 92])->curve($d, 'D', 'blue')->curve($s, 'S_d', 'orange')->curve($quota, 'S_2', 'orange')
                    ->span($s->x($y) + 1, $y + 6, $x - 1, $y + 6)->dot($x, $y)->dot($s->x($y), $y);
            }],
            'prod-subsidy' => ['near' => ['tariff', 'quota', 'exp-subsidy'], 'draw' => function () {
                [$d, $s] = [Market::demand(), Market::supply(-6)];
                $more = $s->move(0, -20);
                $y = 28;

                return Market::shift(Market::plot()->guide($s->x($y), $y, 'Q_1', 'P_w')->guide($more->x($y), $y, 'Q_2')->guide($d->x($y), $y, 'Q_3'), $s, $more, 'S', 'orange', [66])->across($y, null, 'green', ['to' => 92])->curve($d, 'D', 'blue')
                    ->dot($s->x($y), $y)->dot($more->x($y), $y)->dot($d->x($y), $y);
            }],
            'exp-subsidy' => ['near' => ['tariff', 'quota', 'prod-subsidy'], 'draw' => function () {
                [$d, $s] = [Market::demand(), Market::supply()];
                $plot = Market::plot();
                foreach ([[62, 'P_w', false], [78, 'P_2', true]] as [$y, $name, $dash]) {
                    $plot->guide($d->x($y), $y, '', $name)->guide($s->x($y), $y, '')->across($y, null, 'green', ['to' => 92, 'dash' => $dash])->dot($d->x($y), $y)->dot($s->x($y), $y);
                }

                return $plot->curve($d, 'D', 'blue')->curve($s, 'S', 'orange', ['at' => 'top'])->span($d->x(78) + 2, 71, $s->x(78) - 8, 71)->arrow(4, 65, 4, 75);
            }],
        ];
    }

    /** HL: protection with its numbers. */
    public static function protectionHl(): array
    {
        $all = self::protection();
        $tariff = fn () => self::numbers(2, 3);
        $quota = function () {
            $s = new Scale(100, 10);

            return $s->plot('quantity', 'price_z', 10, 1)->curve($s->line(0, 10, 100, 0)->between(4, 88), 'D', 'blue')->curve($s->line(0, 0, 100, 10)->between(4, 88), 'S_d', 'orange')->curve($s->line(40, 2, 100, 8), 'S_2', 'orange')->across($s->y(2), 'P_w', 'green', ['to' => 92]);
        };
        $subsidy = function () {
            $s = new Scale(100, 10);

            return Market::shift($s->plot('quantity', 'price_z', 10, 1), $s->line(0, 0, 90, 9), $s->line(0, -2, 100, 8)->between($s->x(20), 92), 'S', 'orange', [])->curve($s->line(0, 10, 100, 0)->between(4, 88), 'D', 'blue')->across($s->y(3), 'P_w', 'green', ['to' => 92]);
        };

        return [
            'tariff' => ['read' => [['imports_after', [], ['n:40', 'n:60', 'n:30', 'n:70'], $tariff, '70 − 30 = 40'], ['tariff_income', [], ['z:40', 'z:60', 'z:120', 'z:80'], $tariff, '40 × z:1 = z:40'], ['imports_fall', [], ['n:20', 'n:40', 'n:60', 'n:10'], $tariff, '60 − 40 = 20']]] + $all['tariff'],
            'quota' => ['read' => [['quota_is', [], ['n:20', 'n:40', 'n:60', 'n:30'], $quota, '40 − 20 = 20'], ['price_quota', [], ['z:4', 'z:2', 'z:6', 'z:3'], $quota, 'l:D = l:S_2 → z:4']]] + $all['quota'],
            'prod-subsidy' => ['read' => [['imports_after_subsidy', [], ['n:20', 'n:40', 'n:50', 'n:70'], $subsidy, '70 − 50 = 20'], ['subsidy_unit', [], ['z:2', 'z:3', 'z:5', 'z:20'], $subsidy, 'z:5 − z:3 = z:2'], ['subsidy_total', [], ['z:100', 'z:150', 'z:60', 'z:50'], $subsidy, '50 × z:2 = z:100']]] + $all['prod-subsidy'],
        ];
    }

    private static function tariff(?string $only = null): Plot
    {
        [$d, $s] = [Market::demand(), Market::supply()];
        [$w, $t] = [24, 38];
        [$a, $b, $c, $e] = [$s->x($w), $s->x($t), $d->x($t), $d->x($w)];
        $plot = Market::plot()->guide($a, $w, 'Q_1', 'P_w')->guide($b, $t, 'Q_2', 'P_2')->guide($c, $t, 'Q_3')->guide($e, $w, 'Q_4');
        if ($only !== 'triangles') {
            $plot->area([[$b, $w], [$b, $t], [$c, $t], [$c, $w]], 'orange');
        }
        if ($only !== 'rectangle') {
            $plot->area([[$a, $w], [$b, $t], [$b, $w]], 'red')->area([[$c, $w], [$c, $t], [$e, $w]], 'red');
        }

        return $plot->across($w, null, 'green', ['to' => 92])->across($t, null, 'green', ['to' => 92, 'dash' => true])->curve($d, 'D', 'blue')->curve($s, 'S', 'orange')->arrow(5, $w + 2, 5, $t - 2)->dot($a, $w)->dot($b, $t)->dot($c, $t)->dot($e, $w);
    }

    // ── 4.5 Exchange rates ──────────────────────────────────────────

    public static function currency(): array
    {
        $fx = Market::CURRENCY;

        return [
            'fx-eq' => ['near' => ['fx-d-up', 'fx-s-up', 'fx-fixed'], 'draw' => fn () => Market::balance($fx),
                'read' => [['rate_eq', [], ['d:1.2', 'd:50', 'd:0.6', 'd:2'], fn () => self::currencyNumbers()]]],
            'fx-d-up' => ['near' => ['fx-s-up', 'fx-d-down', 'fx-s-down'], 'draw' => fn () => Market::change(true, 26, $fx),
                'read' => [['zed_is', [], ['stronger', 'weaker', 'same_value', 'cannot_tell'], fn () => Market::change(true, 26, $fx)]]],
            'fx-d-down' => ['near' => ['fx-s-down', 'fx-d-up', 'fx-s-up'], 'draw' => fn () => Market::change(true, -26, $fx)],
            'fx-s-up' => ['near' => ['fx-d-up', 'fx-s-down', 'fx-d-down'], 'draw' => fn () => Market::change(false, 26, $fx),
                'read' => [['zed_is', [], ['weaker', 'stronger', 'same_value', 'cannot_tell'], fn () => Market::change(false, 26, $fx)]]],
            'fx-s-down' => ['near' => ['fx-d-down', 'fx-s-up', 'fx-d-up'], 'draw' => fn () => Market::change(false, -26, $fx)],
            'fx-fixed' => ['near' => ['fx-managed', 'fx-s-up', 'fx-eq'], 'draw' => function () use ($fx) {
                [$d1, $s1, $s2] = [Market::demand(-12), Market::supply(-6), Market::supply(18)];
                [$x1, $y] = $d1->meet($s1);
                $d2 = $d1->move($s2->x($y) - $x1);
                $plot = Market::shift(Market::plot($fx)->guide($x1, $y, 'Q_1', 'ER_f')->guide($s2->x($y), $y, 'Q_2')->across($y, null, 'green', ['to' => 92]), $s1, $s2, 'S', 'orange', [70]);

                return Market::shift($plot, $d1, $d2, 'D', 'blue', [22])->dot($x1, $y)->dot($s2->x($y), $y);
            }],
            'fx-managed' => ['near' => ['fx-fixed', 'cycle-expansion', 'j-curve'], 'draw' => function () {
                $wave = new Curve(fn ($x) => 50 + 13 * sin($x / 7) + 6 * sin($x / 2.9), 2, 92);

                return (new Plot('time', 'exchange_rate'))->area([[0, 28], [92, 28], [92, 72], [0, 72]], 'green')->across(72, null, 'green', ['to' => 92, 'dash' => true])->across(28, null, 'green', ['to' => 92, 'dash' => true])->say(50, 78, 'upper')->say(50, 17, 'lower')->curve($wave, null, 'blue');
            }],
        ];
    }

    private static function currencyNumbers(): Plot
    {
        $s = new Scale(100, 2);

        return $s->plot('zeds', 'exchange_rate', 10, .2)->curve($s->line(0, 1.7, 100, .7)->between(4, 88), 'D', 'blue')->curve($s->line(0, .7, 100, 1.7)->between(4, 88), 'S', 'orange');
    }

    // ── 4.6 The balance of payments (HL) ────────────────────────────

    public static function payments(): array
    {
        $fx = Market::CURRENCY;
        $time = fn () => (new Plot('time', 'current_account'))->zero(50)->say(-1.5, 80, '+', 'end')->say(-1.5, 16, '−', 'end');
        $curve = new Curve(fn ($x) => $x <= 40 ? 34 - 18 * sin(M_PI / 2 * ($x - 16) / 24) : 16 + 66 * (1 - cos(M_PI * ($x - 40) / 84)) / 1.62, 16, 88);
        $fails = new Curve(fn ($x) => 34 - 20 * (1 - exp(-($x - 16) / 18)), 16, 88);

        return [
            'j-curve' => ['near' => ['j-fail', 'cycle-recession', 'fx-managed'], 'draw' => fn () => $time()->path([[2, 34], [16, 34]], null, 'blue')->curve($curve, null, 'blue')->path([[16, 4], [16, 94]], null, 'grey', ['wide' => 2, 'dash' => true])->say(18, 90, 'depreciation', 'start')->dot(16, 34)],
            'j-fail' => ['near' => ['j-curve', 'cycle-recession', 'fx-managed'], 'draw' => fn () => $time()->path([[2, 34], [16, 34]], null, 'blue')->curve($fails, null, 'blue')->path([[16, 4], [16, 94]], null, 'grey', ['wide' => 2, 'dash' => true])->say(18, 90, 'depreciation', 'start')->dot(16, 34)],
            'ca-deficit' => ['near' => ['ca-surplus', 'j-curve', 'fx-fixed'], 'draw' => fn () => Market::change(false, 26, $fx)],
            'ca-surplus' => ['near' => ['ca-deficit', 'j-curve', 'fx-fixed'], 'draw' => fn () => Market::change(true, 26, $fx)],
        ];
    }

    // ── 4.9 Poverty cycles ──────────────────────────────────────────

    public static function poverty(): array
    {
        return [
            'poverty-income' => ['near' => ['poverty-school', 'poverty-health', 'flow-simple'], 'draw' => fn () => self::circle(['low_income', 'low_savings', 'low_investment', 'low_productivity']),
                'read' => [['missing', [], ['low_investment', 'high_wages', 'more_exports', 'more_machines'], fn () => self::circle(['low_income', 'low_savings', 'low_investment', 'low_productivity'], 2)]]],
            'poverty-school' => ['near' => ['poverty-income', 'poverty-health', 'flow-leaks'], 'draw' => fn () => self::circle(['low_income', 'little_school', 'few_skills', 'low_wages']),
                'read' => [['missing', [], ['few_skills', 'better_jobs', 'high_savings', 'more_exports'], fn () => self::circle(['low_income', 'little_school', 'few_skills', 'low_wages'], 2)]]],
            'poverty-health' => ['near' => ['poverty-school', 'poverty-income', 'cycle-recession'], 'draw' => fn () => self::circle(['low_income', 'poor_food', 'poor_health', 'less_work']),
                'read' => [['missing', [], ['poor_health', 'more_doctors', 'high_wages', 'better_jobs'], fn () => self::circle(['low_income', 'poor_food', 'poor_health', 'less_work'], 2)]]],
        ];
    }

    /** Four things that lead to one another and back; $hide leaves one to work out and $first is the colour of the first. */
    public static function circle(array $words, ?int $hide = null, string $first = 'red'): Plot
    {
        $plot = new Plot();
        $places = [[50, 86], [83, 50], [50, 14], [17, 50]];
        foreach ([[[64, 86], [83, 64], [83, 86]], [[83, 36], [64, 14], [83, 14]], [[36, 14], [17, 36], [17, 14]], [[17, 64], [36, 86], [17, 86]]] as [$from, $to, $through]) {
            $plot->flow($from, $to, null, null, $first === 'green' ? 'green' : 'orange', $through);
        }
        foreach ($words as $i => $word) {
            $plot->box($places[$i][0], $places[$i][1], $word, $i === $hide ? 'ask' : ($i ? 'grey' : $first), 130, 72);
        }

        return $plot;
    }
}
