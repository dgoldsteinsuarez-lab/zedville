<?php

namespace App\Support\Graphs;

use App\Support\Money;

/** The graphs of the IB course's unit 3: the business cycle, aggregate demand and supply, work, inequality and the policies. */
class Macro
{
    // ── 3.1 Economic activity and its variations ────────────────────

    public static function activity(): array
    {
        return [
            'flow-simple' => ['near' => ['flow-leaks', 'cycle-expansion', 'poverty-income'], 'draw' => fn () => Introduction::simple(),
                'read' => [['missing', [], ['income', 'taxes', 'imports', 'savings'], fn () => Introduction::simple('income')]]],
            'flow-leaks' => ['near' => ['flow-simple', 'cycle-recession', 'poverty-income'], 'draw' => fn () => Introduction::leaks(),
                'read' => [['missing', [], ['exports', 'imports', 'savings', 'taxes'], fn () => Introduction::leaks('exports')], ['missing', [], ['savings', 'investment', 'exports', 'state_spending'], fn () => Introduction::leaks('savings')]]],
            'cycle-expansion' => ['near' => ['cycle-recession', 'lorenz-gini', 'flow-simple'], 'draw' => fn () => self::cycle('up'),
                'read' => [['peak', [], ['l:B', 'l:A', 'l:C', 'l:D'], fn () => self::cycle(null, true)], ['dashed', [], ['potential_output', 'actual_output', 'unemployment', 'inflation'], fn () => self::cycle(null, false, false)]]],
            'cycle-recession' => ['near' => ['cycle-expansion', 'lorenz-gini', 'flow-leaks'], 'draw' => fn () => self::cycle('down'),
                'read' => [['trough', [], ['l:C', 'l:A', 'l:B', 'l:D'], fn () => self::cycle(null, true)]]],
        ];
    }

    private static function cycle(?string $part, bool $letters = false, bool $names = true): Plot
    {
        $trend = Curve::line(2, 25, 94, 71);
        $wave = new Curve(fn ($x) => $trend->y($x) + 15 * sin(2 * M_PI * ($x - 4) / 50), 2, 94);
        $plot = (new Plot('time', 'real_gdp'))->curve($trend, null, 'green', ['dash' => true])->curve($wave, null, 'blue');
        if ($names && !$letters) {
            $plot->say(17, $part === 'down' ? 62 : 54, 'actual', 'middle', 'c', 13)->say(97, 80, 'potential', 'end');
        }
        if ($part) {
            [$from, $to] = $part === 'down' ? [18.5, 38] : [44, 66];
            $plot->path($wave->between($from, $to)->points(24), null, $part === 'down' ? 'orange' : 'blue', ['wide' => 9])->dot($from, $wave->y($from), 'A', -10, -6)->dot($to, $wave->y($to), 'B', 10, 16);
        }
        if ($letters) {
            foreach (['A' => [4, 11, 16], 'B' => [18.2, 0, -13], 'C' => [39.8, 0, 24], 'D' => [54, 11, 18]] as $name => [$x, $dx, $dy]) {
                $plot->dot($x, $wave->y($x), $name, $dx, $dy);
            }
        }

        return $plot;
    }

    // ── 3.2 Aggregate demand and aggregate supply ───────────────────

    public static function aggregate(): array
    {
        return [
            'ad-right' => ['near' => ['ad-left', 'sras-right', 'sras-left'], 'draw' => fn () => Market::change(true, 26, Market::ECONOMY)],
            'ad-left' => ['near' => ['ad-right', 'sras-left', 'sras-right'], 'draw' => fn () => Market::change(true, -26, Market::ECONOMY)],
            'sras-right' => ['near' => ['sras-left', 'ad-right', 'ad-left'], 'draw' => fn () => Market::change(false, 26, Market::ECONOMY)],
            'sras-left' => ['near' => ['sras-right', 'ad-left', 'ad-right'], 'draw' => fn () => Market::change(false, -26, Market::ECONOMY)],
            'lras' => ['near' => ['as-keynes', 'sras-right', 'ad-right'], 'draw' => fn () => Market::plot(Market::ECONOMY)->ticks('x', ['50' => 'Y_p'])->up(50, 'AS', 'green', ['to' => 90])],
            'as-keynes' => ['near' => ['lras', 'sras-left', 'ad-left'], 'draw' => fn () => Market::plot(Market::ECONOMY)->path(self::bend(), null, 'orange')->ticks('x', ['78' => 'Y_f'])->say(78, 97, 'AS')],
            'full-employment' => ['near' => ['gap-recession', 'gap-inflation', 'gap-keynes'], 'draw' => fn () => self::economy(0)],
            'gap-recession' => ['near' => ['gap-inflation', 'full-employment', 'sras-right'], 'draw' => fn () => self::economy(-28),
                'read' => [['distance', ['a' => 'l:Y_1', 'b' => 'l:Y_p'], ['recessionary_gap', 'inflationary_gap', 'economic_growth', 'unemployment'], fn () => self::economy(-28)]]],
            'gap-inflation' => ['near' => ['gap-recession', 'full-employment', 'sras-left'], 'draw' => fn () => self::economy(28),
                'read' => [['distance', ['a' => 'l:Y_p', 'b' => 'l:Y_1'], ['inflationary_gap', 'recessionary_gap', 'economic_growth', 'unemployment'], fn () => self::economy(28)]]],
            'gap-keynes' => ['near' => ['full-employment', 'gap-inflation', 'lras'], 'pair' => 'as-keynes', 'draw' => function () {
                [$as, $ad] = [self::keynes(), Curve::line(12, 66, 52, 6)];
                [$x, $y] = $as->meet($ad);

                return Market::plot(Market::ECONOMY)->guide($x, $y, 'Y_1', 'PL_1')->guide(78, 50, 'Y_f')->path(self::bend(), null, 'orange')->say(78, 97, 'AS')->curve($ad, 'AD', 'blue', ['at' => 'start', 'anchor' => 'start', 'dx' => 15, 'dy' => -4])->span($x + 2, 9, 76, 9)->dot($x, $y);
            }],
            'lras-right' => ['near' => ['ad-right', 'sras-left', 'lras'], 'draw' => fn () => self::growth()],
        ];
    }

    /** The Keynesian aggregate supply: flat with idle resources, steeper and steeper, and upright at full employment. */
    private static function keynes(float $by = 0): Curve
    {
        return new Curve(fn ($x) => 26 + ($x - $by <= 34 ? 0 : 64 * (1 - sqrt(max(0, 1 - (($x - $by - 34) / 44) ** 2)))), 3, 78 + $by);
    }

    /** The same curve as points, as many where it is upright as where it is flat. */
    private static function bend(float $by = 0): array
    {
        return array_merge([[3, 26]], array_map(fn ($i) => [34 + $by + 44 * sin(M_PI / 2 * $i / 30), 26 + 64 * (1 - cos(M_PI / 2 * $i / 30))], range(0, 30)), [[78 + $by, 93]]);
    }

    /** Aggregate demand and short-run supply around full employment; $by moves demand to one side of it. */
    private static function economy(float $by): Plot
    {
        [$ad, $as] = [Market::demand($by), Market::supply()];
        $full = Market::demand()->meet($as)[0];
        [$x, $y] = $ad->meet($as);
        $plot = Market::plot(Market::ECONOMY)->guide($x, $y, $by ? 'Y_1' : null, 'PL_1')->ticks('x', [(string) $full => 'Y_p'])->up($full, 'LRAS', 'green', ['to' => 92])->curve($ad, 'AD', 'blue')->curve($as, 'SRAS', 'orange');
        if ($by) {
            $plot->span($x + ($by > 0 ? -2 : 2), 8, $full + ($by > 0 ? 2 : -2), 8);
        }

        return $plot->dot($x, $y);
    }

    /** Long-run supply moves to the right. */
    private static function growth(bool $prices = true): Plot
    {
        $ad = Market::demand();
        $plot = Market::plot(Market::ECONOMY)->guide(36, $ad->y(36), 'Y_p1', 'PL_1')->guide(60, $ad->y(60), 'Y_p2', 'PL_2')->up(36, 'LRAS_1', 'green', ['to' => 90, 'soft' => true])->up(60, 'LRAS_2', 'green', ['to' => 90])->curve($ad, 'AD', 'blue');

        return $plot->arrow(39.5, 76, 56.5, 76)->arrow(39.5, 16, 56.5, 16)->dot(36, $ad->y(36))->dot(60, $ad->y(60));
    }

    // ── 3.3 The objectives: growth, work and stable prices ──────────

    public static function objectives(): array
    {
        return [
            'growth-short' => ['near' => ['growth-long', 'cost-push', 'deflation-demand'], 'draw' => fn () => self::policy(-30, 0)],
            'growth-long' => ['near' => ['growth-short', 'demand-pull', 'cost-push'], 'draw' => fn () => self::growth()],
            'demand-pull' => ['near' => ['cost-push', 'deflation-demand', 'deflation-supply'], 'draw' => fn () => self::policy(0, 30),
                'read' => [['price_rise', [], ['p:5', 'p:10', 'p:4', 'p:105'], fn () => self::index(), '(105 − 100) ÷ 100 = p:5']]],
            'cost-push' => ['near' => ['demand-pull', 'deflation-supply', 'growth-short'], 'draw' => fn () => Market::change(false, -30, Market::ECONOMY)],
            'deflation-demand' => ['near' => ['deflation-supply', 'demand-pull', 'cost-push'], 'draw' => fn () => Market::change(true, -30, Market::ECONOMY)],
            'deflation-supply' => ['near' => ['deflation-demand', 'cost-push', 'demand-pull'], 'draw' => fn () => Market::change(false, 30, Market::ECONOMY)],
            'minwage' => ['near' => ['labour-down', 'demand-pull', 'growth-long'], 'draw' => fn () => Market::held(68, 'W_1', Market::WORK, null, 'green'),
                'read' => [['jobless', ['a' => 'z:14'], ['n:40', 'n:30', 'n:70', 'n:50'], function () {
                    $s = new Scale(100, 20);

                    return $s->plot('workers', 'wage_z', 10, 2)->curve($s->line(0, 20, 100, 0)->between(4, 88), 'D', 'blue')->curve($s->line(0, 0, 100, 20)->between(4, 88), 'S', 'orange')->across($s->y(14), null, 'green', ['to' => 92]);
                }, '70 − 30 = 40']]],
            'labour-down' => ['near' => ['minwage', 'cost-push', 'growth-short'], 'draw' => fn () => Market::change(true, -28, Market::WORK)],
        ];
    }

    /** Aggregate demand goes from one place to another, with full employment in the middle. */
    private static function policy(float $from, float $to, bool $right = true): Plot
    {
        [$as, $a, $b] = [Market::supply(), Market::demand($from), Market::demand($to)];
        $full = Market::demand()->meet($as)[0];
        [$x1, $y1] = $a->meet($as);
        [$x2, $y2] = $b->meet($as);
        $plot = Market::plot(Market::ECONOMY)->guide($x1, $y1, abs($x1 - $full) < 1 ? null : 'Y_1', 'PL_1')->guide($x2, $y2, abs($x2 - $full) < 1 ? null : 'Y_2', 'PL_2')->ticks('x', [(string) $full => 'Y_p'])->up($full, 'LRAS', 'green', ['to' => 92]);

        return Market::shift($plot, $a, $b, 'AD', 'blue', [22])->curve($as, 'SRAS', 'orange')->dot($x1, $y1)->dot($x2, $y2);
    }

    /** Two price levels with their index. */
    private static function index(): Plot
    {
        [$as, $a, $b] = [Market::supply(), Market::demand(-14), Market::demand(16)];
        [$x1, $y1] = $a->meet($as);
        [$x2, $y2] = $b->meet($as);

        return Market::shift(Market::plot(Market::ECONOMY)->guide($x1, $y1, null, '100')->guide($x2, $y2, null, '105'), $a, $b, 'AD', 'blue', [22])->curve($as, 'SRAS', 'orange')->dot($x1, $y1)->dot($x2, $y2);
    }

    /** HL: the Phillips curve. */
    public static function phillips(): array
    {
        $curve = fn (float $by = 0) => new Curve(fn ($x) => 1150 / ($x - $by + 4) - 8, max(8, 9 + $by), min(92, 82 + $by));
        $plot = fn () => new Plot('unemployment_rate', 'inflation_rate');

        return [
            'phillips-short' => ['near' => ['phillips-long', 'phillips-shift', 'labour-down'], 'draw' => function () use ($curve, $plot) {
                $c = $curve();

                return $plot()->guide(16, $c->y(16), Money::percent(.03), Money::percent(.06))->guide(44, $c->y(44), Money::percent(.07), Money::percent(.02))->curve($c, null, 'blue')->along($c, 18, 40, 5, 5)->dot(16, $c->y(16), 'A')->dot(44, $c->y(44), 'B');
            }, 'read' => [['inflation_at', ['a' => 'p:4'], ['p:5', 'p:4', 'p:2', 'p:8'], function () {
                $s = new Scale(10, 10);

                return $s->plot('unemployment_rate', 'inflation_rate', 1, 1)->curve(new Curve(fn ($x) => $s->y(20 / ($x / 9.2)), $s->x(2.2), $s->x(9.8)), null, 'blue');
            }]]],
            'phillips-shift' => ['near' => ['phillips-short', 'phillips-long', 'growth-long'], 'draw' => function () use ($curve, $plot) {
                [$a, $b] = [$curve(-4), $curve(18)];

                return $plot()->guide(24, $a->y(24), '', '')->guide(36, $b->y(36), '', '')->curve($a, null, 'blue', ['soft' => true])->curve($b, null, 'blue')->arrow(26, $a->y(24) + 2, 34, $b->y(36) - 3)->dot(24, $a->y(24), 'A', -10, 14)->dot(36, $b->y(36), 'B');
            }],
            'phillips-long' => ['near' => ['phillips-short', 'phillips-shift', 'lras'], 'pair' => 'phillips-short', 'draw' => fn () => $plot()->ticks('x', ['44' => 'nru'])->up(44, null, 'green', ['to' => 90])],
        ];
    }

    // ── 3.4 Inequality ──────────────────────────────────────────────

    public static function inequality(): array
    {
        $lorenz = fn (float $bend) => new Curve(fn ($x) => 90 * ($x / 90) ** $bend, 0, 90);
        $even = Curve::line(0, 0, 90, 90);
        $base = fn () => (new Plot('population', 'income_share'))->ticks('x', ['90' => Money::percent(1)])->ticks('y', ['90' => Money::percent(1)])->path([[90, 0], [90, 90]], null, 'grey', ['wide' => 1.6])->curve($even, null, 'grey', ['wide' => 3])->say(4, 66, 'equality', 'start');
        $numbers = function (array $points, bool $other = false) {
            $s = new Scale(100, 100);
            $plot = $s->plot('population', 'income_share', 20, 20)->curve($s->line(0, 0, 100, 100), null, 'grey', ['wide' => 3]);
            $all = array_merge([[0, 0]], $points, [[100, 100]]);
            $plot->path($s->points($all), null, 'blue');
            foreach ($points as [$x, $y]) {
                $plot->dot($s->x($x), $s->y($y));
            }

            return $other ? $plot->path($s->points([[0, 0], [20, 3], [40, 9], [60, 20], [80, 40], [100, 100]]), null, 'orange')->say($s->x(56), $s->y(40), 'A')->say($s->x(74), $s->y(18), 'B') : $plot;
        };

        return [
            'lorenz-gini' => ['near' => ['lorenz-in', 'lorenz-out', 'phillips-short'], 'draw' => fn () => $base()->gap($even, $lorenz(2.6), 0, 90, 'blue')->curve($lorenz(2.6), null, 'blue'),
                'read' => [['poorest', [], ['p:5', 'p:20', 'p:15', 'p:45'], fn () => $numbers([[20, 5], [40, 15], [60, 30], [80, 55]])], ['richest', [], ['p:45', 'p:55', 'p:80', 'p:20'], fn () => $numbers([[20, 5], [40, 15], [60, 30], [80, 55]]), 'p:100 − p:55 = p:45']]],
            'lorenz-in' => ['near' => ['lorenz-out', 'lorenz-gini', 'phillips-shift'], 'draw' => fn () => $base()->curve($lorenz(3.6), null, 'blue', ['soft' => true])->curve($lorenz(1.8), null, 'blue')->arrow(66, 33, 54, 41)->arrow(50, 13, 40, 25)->say(87, 42, 'L_1')->say(74, 51, 'L_2')],
            'lorenz-out' => ['near' => ['lorenz-in', 'lorenz-gini', 'phillips-shift'], 'draw' => fn () => $base()->curve($lorenz(1.8), null, 'blue', ['soft' => true])->curve($lorenz(3.6), null, 'blue')->arrow(54, 41, 66, 33)->arrow(40, 25, 50, 13)->say(74, 51, 'L_1')->say(87, 42, 'L_2'),
                'read' => [['more_unequal', [], ['l:B', 'l:A', 'both_same', 'cannot_tell'], fn () => $numbers([[20, 8], [40, 20], [60, 37], [80, 60]], true)]]],
        ];
    }

    // ── 3.5 Monetary policy, 3.6 fiscal policy and 3.7 supply-side ──

    public static function monetary(): array
    {
        $gaps = self::aggregate();

        return [
            'gap-recession' => $gaps['gap-recession'],
            'gap-inflation' => $gaps['gap-inflation'],
            'mon-loose' => ['near' => ['mon-tight', 'cost-push', 'growth-long'], 'draw' => fn () => self::policy(-30, 0)],
            'mon-tight' => ['near' => ['mon-loose', 'deflation-supply', 'growth-long'], 'draw' => fn () => self::policy(30, 0)],
        ];
    }

    /** HL: the market for money. */
    public static function money(): array
    {
        $market = function (array $s, array $d) {
            $demand = Curve::line(14, 80, 80, 14);
            $plot = Market::plot(Market::MONEY);
            $names = count($s) + count($d) > 2 ? ['_1', '_2'] : ['_e'];
            $places = [];
            foreach ($s as $x) {
                foreach ($d as $by) {
                    $places[] = [$x, $demand->move($by)->y($x)];
                }
            }
            foreach ($places as $i => [$x, $y]) {
                $plot->guide($x, $y, count($s) > 1 || !$i ? 'Q' . (count($s) > 1 ? $names[$i] : '_e') : null, 'i' . $names[$i]);
            }
            foreach ($s as $i => $x) {
                $plot->up($x, 'S' . (count($s) > 1 ? $names[$i] : ''), 'orange', ['to' => 90, 'soft' => count($s) > 1 && !$i]);
            }
            if (count($d) > 1) {
                Market::shift($plot, $demand->move($d[0]), $demand->move($d[1]), 'D', 'blue', [24]);
            } else {
                $plot->curve($demand->move($d[0]), 'D', 'blue');
            }
            if (count($s) > 1) {
                $side = $s[1] > $s[0] ? 3.5 : -3.5;
                $plot->arrow($s[0] + $side, 82, $s[1] - $side, 82);
            }
            foreach ($places as [$x, $y]) {
                $plot->dot($x, $y);
            }

            return $plot;
        };

        return [
            'money-eq' => ['near' => ['money-more', 'money-less', 'money-want'], 'draw' => fn () => $market([46], [0]),
                'read' => [['interest_at', [], ['p:4', 'p:5', 'p:2', 'p:50'], function () {
                    $s = new Scale(100, 9);

                    return $s->plot('money', 'interest', 10, 1)->up($s->x(50), 'S', 'orange', ['to' => 95])->curve($s->line(0, 9, 90, 0)->between(4, 78), 'D', 'blue');
                }]]],
            'money-more' => ['near' => ['money-less', 'money-want', 'money-eq'], 'draw' => fn () => $market([34, 58], [0])],
            'money-less' => ['near' => ['money-more', 'money-want', 'money-eq'], 'draw' => fn () => $market([58, 34], [0])],
            'money-want' => ['near' => ['money-more', 'money-less', 'money-eq'], 'pair' => 'money-less', 'draw' => fn () => $market([46], [-12, 14])],
        ];
    }

    public static function fiscal(): array
    {
        return [
            'fis-loose-m' => ['near' => ['fis-tight-m', 'fis-loose-k', 'fis-tight-k'], 'draw' => fn () => self::policy(-30, 0)],
            'fis-tight-m' => ['near' => ['fis-loose-m', 'fis-tight-k', 'fis-loose-k'], 'draw' => fn () => self::policy(30, 0)],
            'fis-loose-k' => ['near' => ['fis-tight-k', 'fis-loose-m', 'fis-tight-m'], 'draw' => fn () => self::policyKeynes([12, 58], [36, 74])],
            'fis-tight-k' => ['near' => ['fis-loose-k', 'fis-tight-m', 'fis-loose-m'], 'draw' => fn () => self::policyKeynes([38, 92], [24, 70])],
        ];
    }

    /** Demand moves over the Keynesian supply; each place is where the demand line begins, across and up. */
    private static function policyKeynes(array $from, array $to): Plot
    {
        $as = self::keynes();
        $line = fn ($at) => (new Curve(fn ($x) => $at[1] - 1.05 * ($x - $at[0]), $at[0], 94))->move(0);
        [$a, $b] = [$line($from), $line($to)];
        [$x1, $y1] = $a->meet($as);
        [$x2, $y2] = $b->meet($as);
        $plot = Market::plot(Market::ECONOMY)->guide($x1, $y1, 'Y_1', abs($y1 - $y2) < 5 ? null : 'PL_1')->guide($x2, $y2, 'Y_2', abs($y1 - $y2) < 5 ? 'PL_1' : 'PL_2')->path(self::bend(), null, 'orange')->say(78, 97, 'AS');

        return Market::shift($plot, $a, $b, 'AD', 'blue', [$from[0] < $to[0] ? 14 : 40])->dot($x1, $y1)->dot($x2, $y2);
    }

    /** HL: crowding out and the multiplier. */
    public static function fiscalHl(): array
    {
        $loans = ['x' => 'loans', 'y' => 'interest', 'd' => 'D', 's' => 'S', 'q' => 'Q', 'p' => 'i'];
        $invest = Curve::line(12, 82, 84, 14);
        $three = function (array $moves) {
            $as = Market::supply();
            $plot = Market::plot(Market::ECONOMY);
            foreach ($moves as $i => $by) {
                $ad = Market::demand($by);
                [$x, $y] = $ad->meet($as);
                $plot->guide($x, $y, 'Y_' . ($i + 1), '')->curve($ad, 'AD_' . ($i + 1), 'blue', $i < 2 ? ['soft' => true] : [])->dot($x, $y);
            }
            [$a, $b, $c] = array_map(fn ($by) => Market::demand($by), $moves);
            $plot->arrow($a->x(30) + 3, 30, $b->x(30) - 3, 30);
            $back = $moves[2] < $moves[1];

            return $plot->arrow($b->x(18) + ($back ? -3 : 3), 18, $c->x(18) + ($back ? 3 : -3), 18, 'orange')->curve($as, 'SRAS', 'orange');
        };

        return [
            'crowd-rate' => ['near' => ['crowd-invest', 'multiplier', 'money-more'], 'draw' => fn () => Market::change(true, 26, $loans)],
            'crowd-invest' => ['near' => ['crowd-rate', 'multiplier', 'money-less'], 'draw' => fn () => (new Plot('investment', 'interest'))->guide(58, $invest->y(58), 'I_1', 'i_1')->guide(30, $invest->y(30), 'I_2', 'i_2')->curve($invest, 'D_I', 'blue')->along($invest, 55, 35, 5, 5)->dot(58, $invest->y(58))->dot(30, $invest->y(30))],
            'crowd-ad' => ['near' => ['multiplier', 'mon-loose', 'cost-push'], 'draw' => fn () => $three([-24, 20, 2])],
            'multiplier' => ['near' => ['crowd-ad', 'mon-tight', 'growth-long'], 'draw' => fn () => $three([-24, -4, 24])],
        ];
    }

    public static function supplySide(): array
    {
        $work = self::objectives();

        return [
            'supply-side' => ['near' => ['demand-pull', 'cost-push', 'growth-short'], 'draw' => fn () => self::growth()],
            'supply-keynes' => ['near' => ['demand-pull', 'cost-push', 'gap-keynes'], 'pair' => 'supply-side', 'draw' => fn () => Market::plot(Market::ECONOMY)->ticks('x', ['62' => 'Y_f1', '86' => 'Y_f2'])->path(self::bend(-16), null, 'orange', ['soft' => true])->path(self::bend(8), null, 'orange')
                ->say(62, 97, 'AS_1')->say(86, 97, 'AS_2')->arrow(65.5, 76, 82, 76)->arrow(55, 40, 70, 40)],
            'minwage' => $work['minwage'],
            'minwage-cut' => ['near' => ['minwage', 'labour-down', 'supply-side'], 'draw' => function () {
                [$d, $s] = [Market::demand(), Market::supply()];
                $plot = Market::plot(Market::WORK);
                foreach ([[76, 'W_1', true], [60, 'W_2', false]] as [$y, $name, $soft]) {
                    $plot->guide($d->x($y), $y, null, $name)->across($y, null, 'green', ['to' => 92, 'soft' => $soft])->dot($d->x($y), $y)->dot($s->x($y), $y);
                }

                return $plot->curve($d, 'D', 'blue')->curve($s, 'S', 'orange')->span($d->x(76) + 2, 82, $s->x(76) - 2, 82)->span($d->x(60) + 2, 66, $s->x(60) - 2, 66)->arrow(8, 73, 8, 63);
            }],
        ];
    }
}
