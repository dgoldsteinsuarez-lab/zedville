<?php

namespace App\Support\Graphs;

/** The graphs of the IB course's unit 2 up to externalities: demand, supply, their balance, elasticity and the State. */
class Micro
{
    // ── 2.1 Demand and 2.2 Supply ───────────────────────────────────

    public static function demand(): array
    {
        $d = Curve::line(10, 84, 82, 12);

        return [
            'd-falls' => ['near' => ['d-right', 'd-rises', 'd-left'], 'draw' => fn () => self::along($d, 28, 58, 'D', 'blue'),
                'read' => [['more_sold', ['a' => 'z:6', 'b' => 'z:4'], ['n:20', 'n:60', 'n:40', 'n:2'], fn () => self::numbers('D'), '60 − 40 = 20']]],
            'd-rises' => ['near' => ['d-left', 'd-falls', 'd-right'], 'draw' => fn () => self::along($d, 58, 28, 'D', 'blue'),
                'read' => [['how_many', ['a' => 'z:7'], ['n:30', 'n:70', 'n:20', 'n:40'], fn () => self::numbers('D'), 'z:7 → 30']]],
            'd-right' => ['near' => ['d-falls', 'd-left', 's-right'], 'draw' => fn () => self::moved(true, 24),
                'read' => [['how_many_more', ['a' => 'z:5'], ['n:30', 'n:70', 'n:40', 'n:50'], fn () => self::twoNumbers('D', [0, 9, 90, 0], [30, 9, 120, 0]), '70 − 40 = 30']]],
            'd-left' => ['near' => ['d-rises', 'd-right', 's-left'], 'draw' => fn () => self::moved(true, -24)],
        ];
    }

    public static function supply(): array
    {
        $s = Curve::line(14, 14, 84, 84);

        return [
            's-rises' => ['near' => ['s-right', 's-falls', 'd-rises'], 'draw' => fn () => self::along($s, 30, 62, 'S', 'orange', -4, 5),
                'read' => [['more_made', ['a' => 'z:4', 'b' => 'z:6'], ['n:20', 'n:60', 'n:40', 'n:2'], fn () => self::numbers('S'), '60 − 40 = 20']]],
            's-falls' => ['near' => ['s-left', 's-rises', 'd-falls'], 'draw' => fn () => self::along($s, 62, 30, 'S', 'orange', -4, 5),
                'read' => [['how_many_made', ['a' => 'z:3'], ['n:30', 'n:70', 'n:40', 'n:20'], fn () => self::numbers('S'), 'z:3 → 30']]],
            's-right' => ['near' => ['s-rises', 's-left', 'd-right'], 'draw' => fn () => self::moved(false, 24)],
            's-left' => ['near' => ['s-falls', 's-right', 'd-left'], 'draw' => fn () => self::moved(false, -24),
                'read' => [['how_many_less', ['a' => 'z:6'], ['n:30', 'n:60', 'n:90', 'n:40'], fn () => self::twoNumbers('S', [30, 0, 120, 9], [0, 0, 90, 9]), '90 − 60 = 30']]],
        ];
    }

    /** Only the price changes: from one point of the curve to another. */
    private static function along(Curve $curve, float $from, float $to, string $name, string $tone, float $dx = 5, float $dy = 5): Plot
    {
        $side = $to > $from ? 4 : -4;

        return (new Plot('quantity', 'price'))->guide($from, $curve->y($from), 'Q_1', 'P_1')->guide($to, $curve->y($to), 'Q_2', 'P_2')->curve($curve, $name, $tone)
            ->along($curve, $from + $side / 2, $to - $side, $dx, $dy)->dot($from, $curve->y($from), 'A', $dx > 0 ? -9 : 10, 20)->dot($to, $curve->y($to), 'B', $dx > 0 ? -9 : 10, 20);
    }

    /** The whole curve moves. */
    private static function moved(bool $demand, float $by): Plot
    {
        $curve = $demand ? Curve::line(22, 82, 78, 18) : Curve::line(22, 18, 78, 82);

        return Market::shift(new Plot('quantity', 'price'), $curve->move(-$by / 2), $curve->move($by / 2), $demand ? 'D' : 'S', $demand ? 'blue' : 'orange', [32, 50, 68]);
    }

    /** One curve with numbers: ten more for each zed the price changes. */
    private static function numbers(string $which): Plot
    {
        $s = new Scale(100, 10);

        return $s->plot('quantity', 'price_z', 20, 2)->curve($which === 'D' ? $s->line(0, 10, 100, 0)->between(3, 89) : $s->line(0, 0, 100, 10)->between(0, 88), $which, $which === 'D' ? 'blue' : 'orange');
    }

    private static function twoNumbers(string $name, array $before, array $after): Plot
    {
        $s = new Scale(120, 10);
        // they stop before the axis, where the numbers are
        [$a, $b] = array_map(fn ($line) => $s->line(...$line)->between($s->x($line[0] + ($name === 'D' ? 0 : 6)), $s->x($line[2] - ($name === 'D' ? 7 : 0))), [$before, $after]);

        return Market::shift($s->plot('quantity', 'price_z', 20, 1), $a, $b, $name, $name === 'D' ? 'blue' : 'orange', [18.4]);
    }

    // ── 2.3 Competitive market equilibrium ──────────────────────────

    public static function equilibrium(): array
    {
        [$d, $s] = [Market::demand(), Market::supply()];
        [$x, $y] = $d->meet($s);
        $surplus = fn (bool $buyers) => Market::plot()->guide($x, $y, 'Q_e', 'P_e')->area($buyers ? [[0, $d->y(0)], [$x, $y], [0, $y]] : [[0, $s->y(0) > 0 ? $s->y(0) : 0], [$x, $y], [0, $y]], $buyers ? 'blue' : 'orange')
            ->curve(Curve::line(0, $d->y(0), 86, 12), 'D', 'blue')->curve(Curve::line(0, max(0, $s->y(0)), 88, 86), 'S', 'orange')->dot($x, $y);

        return [
            'eq' => ['near' => ['shortage', 'surplus', 'cs'], 'draw' => fn () => Market::balance(),
                'read' => [['price_eq', [], ['z:5', 'z:50', 'z:10', 'z:3'], fn () => self::cross()]]],
            'eq-d-up' => ['near' => ['eq-s-up', 'eq-d-down', 'eq-s-down'], 'draw' => fn () => Market::change(true, 26)],
            'eq-d-down' => ['near' => ['eq-s-down', 'eq-d-up', 'eq-s-up'], 'draw' => fn () => Market::change(true, -26)],
            'eq-s-up' => ['near' => ['eq-d-up', 'eq-s-down', 'eq-d-down'], 'draw' => fn () => Market::change(false, 26)],
            'eq-s-down' => ['near' => ['eq-d-down', 'eq-s-up', 'eq-d-up'], 'draw' => fn () => Market::change(false, -26)],
            'shortage' => ['near' => ['surplus', 'eq', 'cs'], 'draw' => fn () => Market::held(28, 'P_1'),
                'read' => [['missing_at', ['a' => 'z:3'], ['n:40', 'n:70', 'n:30', 'n:50'], fn () => self::cross(3), '70 − 30 = 40']]],
            'surplus' => ['near' => ['shortage', 'eq', 'ps'], 'draw' => fn () => Market::held(70, 'P_1'),
                'read' => [['left_at', ['a' => 'z:7'], ['n:40', 'n:30', 'n:70', 'n:50'], fn () => self::cross(7), '70 − 30 = 40']]],
            'cs' => ['near' => ['ps', 'surplus', 'shortage'], 'draw' => fn () => $surplus(true)],
            'ps' => ['near' => ['cs', 'shortage', 'surplus'], 'draw' => fn () => $surplus(false)],
        ];
    }

    /** Demand and supply with numbers; $price draws a line at another price. */
    private static function cross(?float $price = null): Plot
    {
        $s = new Scale(100, 10);
        $plot = $s->plot('quantity', 'price_z', 10, 1)->curve($s->line(0, 10, 100, 0)->between(4, 88), 'D', 'blue')->curve($s->line(0, 0, 100, 10)->between(4, 88), 'S', 'orange');

        return $price ? $plot->across($s->y($price), null, 'grey', ['to' => 92, 'dash' => true, 'wide' => 3]) : $plot;
    }

    // ── 2.5 Elasticities of demand ──────────────────────────────────

    public static function demandElasticity(): array
    {
        [$flat, $steep] = [Curve::line(8, 66, 92, 36), Curve::line(30, 92, 64, 8)];
        $unit = new Curve(fn ($x) => 1500 / $x, 17, 92);

        return [
            'ped-elastic' => ['near' => ['ped-inelastic', 'ped-perfect-elastic', 'ped-unit'], 'draw' => fn () => self::response($flat, 56, 46, 'D', 'blue'),
                'read' => [['ped', [], ['n:3', 'n:0.3', 'n:30', 'n:1'], fn () => self::percents(100, 130, 10, 9, 'D'), 'p:30 ÷ p:10 = 3']]],
            'ped-inelastic' => ['near' => ['ped-elastic', 'ped-perfect-inelastic', 'ped-unit'], 'draw' => fn () => self::response($steep, 70, 34, 'D', 'blue'),
                'read' => [['ped', [], ['n:0.5', 'n:2', 'n:10', 'n:1'], fn () => self::percents(100, 90, 10, 12, 'D'), 'p:10 ÷ p:20 = n:0.5']]],
            'ped-perfect-elastic' => ['near' => ['ped-perfect-inelastic', 'ped-elastic', 'ped-unit'], 'draw' => fn () => (new Plot('quantity', 'price'))->across(50, 'D', 'blue', ['to' => 92])->ticks('y', ['50' => 'P_1'])],
            'ped-perfect-inelastic' => ['near' => ['ped-perfect-elastic', 'ped-inelastic', 'ped-unit'], 'draw' => fn () => (new Plot('quantity', 'price'))->guide(48, 34, 'Q_1', 'P_1')->guide(48, 66, null, 'P_2')->up(48, 'D', 'blue', ['to' => 90])->dot(48, 34)->dot(48, 66)],
            'ped-unit' => ['near' => ['ped-elastic', 'ped-inelastic', 'ped-perfect-elastic'], 'draw' => fn () => (new Plot('quantity', 'price'))
                ->area([[0, 0], [0, 60], [25, 60], [25, 0]], 'blue')->area([[0, 0], [0, 27.3], [55, 27.3], [55, 0]], 'orange')->guide(25, 60, 'Q_1', 'P_1')->guide(55, 27.3, 'Q_2', 'P_2')->curve($unit, 'D', 'blue')->dot(25, 60)->dot(55, 27.3)],
            'rev-elastic' => ['near' => ['rev-inelastic', 'cs', 'surplus'], 'draw' => fn () => self::revenue($flat, 58, 46),
                'read' => [['revenue_change', [], ['up:170', 'down:170', 'up:30', 'down:100'], fn () => self::percents(100, 130, 10, 9, 'D'), '130 × z:9 − 100 × z:10 = z:170']]],
            'rev-inelastic' => ['near' => ['rev-elastic', 'ps', 'shortage'], 'draw' => fn () => self::revenue($steep, 38, 66),
                'read' => [['revenue_change', [], ['up:80', 'down:80', 'up:20', 'down:100'], fn () => self::percents(100, 90, 10, 12, 'D'), '90 × z:12 − 100 × z:10 = z:80']]],
            'engel-lux' => ['near' => ['engel-need', 'engel-inferior', 'ped-elastic'], 'draw' => fn () => self::engel(Curve::line(2, 26, 88, 78), 40, 58)],
            'engel-need' => ['near' => ['engel-lux', 'engel-inferior', 'ped-inelastic'], 'draw' => fn () => self::engel(Curve::line(28, 2, 62, 92), 34, 66)],
            'engel-inferior' => ['near' => ['engel-lux', 'engel-need', 'd-falls'], 'pair' => 'engel-lux', 'draw' => fn () => self::engel(Curve::line(24, 86, 78, 16), 34, 66)],
        ];
    }

    /** HL: along a straight demand curve, elasticity goes from high to low. */
    public static function demandElasticityHl(): array
    {
        $part = function (string $where) {
            $d = Curve::line(6, 88, 88, 6);
            $plot = (new Plot('quantity', 'price'))->curve($d, 'D', 'blue', ['soft' => true, 'dash' => false]);

            return match ($where) {
                'top' => $plot->path($d->between(8, 42)->points(4), null, 'blue', ['wide' => 9])->dot(47, $d->y(47)),
                'low' => $plot->path($d->between(52, 86)->points(4), null, 'blue', ['wide' => 9])->dot(47, $d->y(47)),
                default => $plot->guide(47, $d->y(47), 'Q_1', 'P_1')->dot(47, $d->y(47)),
            };
        };
        $numbers = function () {
            $s = new Scale(100, 10);

            return $s->plot('quantity', 'price_z', 10, 1)->curve($s->line(0, 10, 100, 0)->between(0, 88), 'D', 'blue');
        };

        return [
            'ped-top' => ['near' => ['ped-low', 'ped-middle', 'ped-perfect-elastic'], 'draw' => fn () => $part('top')],
            'ped-middle' => ['near' => ['ped-top', 'ped-low', 'ped-perfect-inelastic'], 'draw' => fn () => $part('middle'),
                'read' => [['best_revenue', [], ['z:5', 'z:10', 'z:8', 'z:2'], $numbers, '50 × z:5 = z:250']]],
            'ped-low' => ['near' => ['ped-top', 'ped-middle', 'ped-perfect-inelastic'], 'draw' => fn () => $part('low'),
                'read' => [['revenue_change_to', ['a' => 'z:4', 'b' => 'z:3'], ['down:30', 'up:30', 'down:10', 'up:10'], $numbers, '60 × z:4 = z:240 → 70 × z:3 = z:210'], ['revenue_change_to', ['a' => 'z:8', 'b' => 'z:7'], ['up:50', 'down:50', 'up:10', 'down:10'], $numbers, '20 × z:8 = z:160 → 30 × z:7 = z:210']]],
        ];
    }

    /** How much the quantity answers to the same kind of change in the price. */
    private static function response(Curve $curve, float $p1, float $p2, string $name, string $tone): Plot
    {
        [$x1, $x2] = [$curve->x($p1), $curve->x($p2)];

        return (new Plot('quantity', 'price'))->guide($x1, $p1, 'Q_1', 'P_1')->guide($x2, $p2, 'Q_2', 'P_2')->curve($curve, $name, $tone)->dot($x1, $p1)->dot($x2, $p2);
    }

    /** What a firm takes before and after changing the price: orange what it loses, green what it gains. */
    private static function revenue(Curve $d, float $p1, float $p2): Plot
    {
        [$x1, $x2] = [$d->x($p1), $d->x($p2)];
        [$high, $low, $few, $many] = [max($p1, $p2), min($p1, $p2), min($x1, $x2), max($x1, $x2)];
        $rises = $p2 > $p1;

        return (new Plot('quantity', 'price'))->area([[0, 0], [0, $low], [$few, $low], [$few, 0]], 'grey')->area([[0, $low], [0, $high], [$few, $high], [$few, $low]], $rises ? 'green' : 'orange', $rises ? '+' : '−')
            ->area([[$few, 0], [$few, $low], [$many, $low], [$many, 0]], $rises ? 'orange' : 'green', $rises ? '−' : '+')->guide($x1, $p1, 'Q_1', 'P_1')->guide($x2, $p2, 'Q_2', 'P_2')->curve($d, 'D', 'blue')->dot($x1, $p1)->dot($x2, $p2);
    }

    /** Two points of a curve with their numbers, to work out an elasticity. */
    private static function percents(float $q1, float $q2, float $p1, float $p2, string $name): Plot
    {
        $rises = $p2 > $p1;
        $up = $name === 'S';
        [$x1, $x2] = $q2 > $q1 ? [40, 40 + abs($q2 - $q1) * 1.1] : [52, 52 - abs($q2 - $q1) * 1.1];
        [$y1, $y2] = $rises ? [44, 44 + ($p2 - $p1) * 11] : [58, 58 - ($p1 - $p2) * 16];
        $slope = ($y2 - $y1) / ($x2 - $x1);
        $curve = (new Curve(fn ($x) => $y1 + $slope * ($x - $x1), 0, 100))->move(0);

        return (new Plot('quantity', 'price_z'))->guide($x1, $y1, (string) $q1, (string) $p1)->guide($x2, $y2, (string) $q2, (string) $p2)->curve($curve->between(max($curve->from, 6), min($curve->to, 92)), $name, $up ? 'orange' : 'blue')
            ->dot($x1, $y1, 'A', $up ? -9 : 9, -9)->dot($x2, $y2, 'B', $up ? -9 : 9, -9);
    }

    /** What people buy with a higher income. */
    private static function engel(Curve $curve, float $y1, float $y2): Plot
    {
        [$x1, $x2] = [$curve->x($y1), $curve->x($y2)];

        return (new Plot('quantity', 'income'))->guide($x1, $y1, 'Q_1', 'Y_1')->guide($x2, $y2, 'Q_2', 'Y_2')->curve($curve, null, 'green')->arrow($x1 + ($x2 - $x1) * .2, $curve->y($x1 + ($x2 - $x1) * .2), $x1 + ($x2 - $x1) * .86, $curve->y($x1 + ($x2 - $x1) * .86))->dot($x1, $y1)->dot($x2, $y2);
    }

    // ── 2.6 Elasticity of supply ────────────────────────────────────

    public static function supplyElasticity(): array
    {
        return [
            'pes-elastic' => ['near' => ['pes-inelastic', 'pes-perfect-elastic', 'pes-unit'], 'draw' => fn () => self::response(Curve::line(2, 32, 90, 66), 44, 56, 'S', 'orange'),
                'read' => [['pes', [], ['n:2', 'n:0.5', 'n:20', 'n:1'], fn () => self::percents(100, 120, 10, 11, 'S'), 'p:20 ÷ p:10 = 2']]],
            'pes-inelastic' => ['near' => ['pes-elastic', 'pes-perfect-inelastic', 'pes-unit'], 'draw' => fn () => self::response(Curve::line(30, 2, 64, 90), 34, 70, 'S', 'orange'),
                'read' => [['pes', [], ['n:0.5', 'n:2', 'n:10', 'n:1'], fn () => self::percents(100, 110, 10, 12, 'S'), 'p:10 ÷ p:20 = n:0.5']]],
            'pes-perfect-elastic' => ['near' => ['pes-perfect-inelastic', 'pes-elastic', 'pes-unit'], 'draw' => fn () => (new Plot('quantity', 'price'))->across(50, 'S', 'orange', ['to' => 92])->ticks('y', ['50' => 'P_1'])],
            'pes-perfect-inelastic' => ['near' => ['pes-perfect-elastic', 'pes-inelastic', 'pes-unit'], 'draw' => fn () => (new Plot('quantity', 'price'))->guide(48, 34, 'Q_1', 'P_1')->guide(48, 66, null, 'P_2')->up(48, 'S', 'orange', ['to' => 90])->dot(48, 34)->dot(48, 66)],
            'pes-unit' => ['near' => ['pes-elastic', 'pes-inelastic', 'pes-perfect-elastic'], 'draw' => fn () => (new Plot('quantity', 'price'))->curve(Curve::line(0, 0, 90, 60), 'S_1', 'orange')->curve(Curve::line(0, 0, 54, 88), 'S_2', 'orange')->dot(0, 0)],
        ];
    }

    // ── 2.7 The State in the market ─────────────────────────────────

    public static function state(): array
    {
        return [
            'ceiling' => ['near' => ['floor', 'tax', 'subsidy'], 'draw' => fn () => Market::held(28, 'P_1', Market::GOODS, null, 'green'),
                'read' => [['without', ['a' => 'z:3'], ['n:40', 'n:70', 'n:30', 'n:50'], fn () => self::cross(3), '70 − 30 = 40']]],
            'floor' => ['near' => ['ceiling', 'subsidy', 'tax'], 'draw' => fn () => Market::held(70, 'P_1', Market::GOODS, null, 'green'),
                'read' => [['nobody_buys', ['a' => 'z:7'], ['n:40', 'n:70', 'n:30', 'n:50'], fn () => self::cross(7), '70 − 30 = 40']]],
            'tax' => ['near' => ['subsidy', 'floor', 'ceiling'], 'draw' => fn () => self::levy(22),
                'read' => [['area', [], ['tax_revenue', 'consumer_surplus', 'firms_profit', 'welfare_loss'], fn () => self::levy(22, true)]]],
            'subsidy' => ['near' => ['tax', 'ceiling', 'floor'], 'draw' => fn () => self::levy(-22),
                'read' => [['area', [], ['subsidy_cost', 'tax_revenue', 'consumer_surplus', 'welfare_loss'], fn () => self::levy(-22, true)]]],
        ];
    }

    /** HL: the same measures, worked out. */
    public static function stateHl(): array
    {
        $state = self::state();

        return [
            'ceiling' => ['read' => [['revenue_after', ['a' => 'z:3'], ['z:90', 'z:210', 'z:250', 'z:150'], fn () => self::cross(3), '30 × z:3 = z:90']]] + $state['ceiling'],
            'floor' => ['read' => [['buys_surplus', ['a' => 'z:7'], ['z:280', 'z:210', 'z:490', 'z:200'], fn () => self::cross(7), '(70 − 30) × z:7 = z:280']]] + $state['floor'],
            'tax' => ['read' => [['tax_income', [], ['z:80', 'z:100', 'z:240', 'z:120'], fn () => self::levyNumbers(2), '40 × z:2 = z:80'], ['consumers_pay', [], ['z:6', 'z:5', 'z:4', 'z:2'], fn () => self::levyNumbers(2), 'l:D = l:S_2 → z:6']]] + $state['tax'],
            'subsidy' => ['read' => [['subsidy_cost', [], ['z:120', 'z:100', 'z:240', 'z:80'], fn () => self::levyNumbers(-2), '60 × z:2 = z:120'], ['firms_receive', [], ['z:6', 'z:5', 'z:4', 'z:2'], fn () => self::levyNumbers(-2), 'z:4 + z:2 = z:6']]] + $state['subsidy'],
        ];
    }

    /** A tax lifts supply by what it is ($by); a subsidy lowers it. */
    private static function levy(float $by, bool $fill = false): Plot
    {
        $d = Market::demand();
        $s1 = Curve::line(12, 12, 88, 86)->move(0, -$by / 2);
        $s2 = $s1->move(0, $by);
        [$x1, $y1] = $d->meet($s1);
        [$x2, $y2] = $d->meet($s2);
        $firms = $s1->y($x2);
        $plot = Market::plot()->guide($x1, $y1, 'Q_1', null)->guide($x2, $y2, 'Q_2', 'P_c')->guide($x2, $firms, null, 'P_p')
            ->area([[0, $y2], [$x2, $y2], [$x2, $firms], [0, $firms]], 'orange')->curve($d, 'D', 'blue')
            ->curve($s1, 'S_1', 'orange', ['soft' => true])->curve($s2, 'S_2', 'orange');
        foreach ([26, 74] as $x) {
            $plot->arrow($x, $s1->y($x) + ($by > 0 ? 3 : -3), $x, $s2->y($x) - ($by > 0 ? 3 : -3));
        }

        return $plot->dot($x1, $y1)->dot($x2, $y2)->dot($x2, $firms);
    }

    /** With numbers: 50 units at 5 zeds; a tax of 2 leaves 40 units and a subsidy of 2 takes them to 60. */
    private static function levyNumbers(float $by): Plot
    {
        $s = new Scale(100, 10);
        $after = $by > 0 ? $s->line(0, $by, 100 - 10 * $by, 10)->between(0, $s->x(96 - 10 * $by)) : $s->line(-10 * $by, 0, 100, 10 + $by)->between($s->x(4 - 10 * $by), 92);

        return Market::shift($s->plot('quantity', 'price_z', 10, 1), $s->line(0, 0, 100, 10)->between(4, 88), $after, 'S', 'orange', [])->curve($s->line(0, 10, 100, 0)->between(4, 88), 'D', 'blue');
    }

    // ── 2.8 Externalities ───────────────────────────────────────────

    public static function externalities(): array
    {
        return [
            'alloc' => ['near' => ['neg-prod', 'pos-prod', 'neg-cons'], 'draw' => function () {
                [$d, $s] = [Market::demand(), Market::supply()];
                [$x, $y] = $d->meet($s);

                return Market::plot()->guide($x, $y, 'Q_opt', 'P_opt')->curve($d, 'MSB', 'blue')->curve($s, 'MSC', 'orange')->dot($x, $y);
            }],
            'neg-prod' => ['near' => ['neg-cons', 'pos-prod', 'pos-cons'], 'draw' => fn () => self::external('cost', 22),
                'read' => [['too_many', [], ['n:10', 'n:50', 'n:40', 'n:3'], fn () => self::externalNumbers('cost', 1.5), '50 − 40 = 10']]],
            'neg-cons' => ['near' => ['neg-prod', 'pos-cons', 'pos-prod'], 'draw' => fn () => self::external('benefit', -22),
                'read' => [['area', [], ['welfare_loss', 'tax_revenue', 'consumer_surplus', 'firms_profit'], fn () => self::external('benefit', -22)]]],
            'pos-prod' => ['near' => ['pos-cons', 'neg-prod', 'neg-cons'], 'draw' => fn () => self::external('cost', -22)],
            'pos-cons' => ['near' => ['pos-prod', 'neg-cons', 'neg-prod'], 'draw' => fn () => self::external('benefit', 22),
                'read' => [['too_few', [], ['n:10', 'n:50', 'n:60', 'n:3'], fn () => self::externalNumbers('benefit', 1.5), '60 − 50 = 10']]],
            'pigou' => ['near' => ['ext-subsidy', 'awareness', 'pos-cons'], 'draw' => fn () => self::corrected('tax')],
            'awareness' => ['near' => ['pigou', 'ext-subsidy', 'pos-prod'], 'draw' => fn () => self::corrected('awareness')],
            'ext-subsidy' => ['near' => ['pigou', 'awareness', 'neg-prod'], 'draw' => fn () => self::corrected('subsidy')],
        ];
    }

    /** HL: how much welfare is lost. */
    public static function externalitiesHl(): array
    {
        $all = self::externalities();
        $loss = fn ($which, $by) => [['loss', [], ['z:7.5', 'z:15', 'z:75', 'z:1.5'], fn () => self::externalNumbers($which, $by, true), '10 × z:1.5 ÷ 2 = z:7.5']];

        return [
            'neg-prod' => ['read' => array_merge($loss('cost', 1.5), [['best_quantity', [], ['n:40', 'n:50', 'n:10', 'n:60'], fn () => self::externalNumbers('cost', 1.5), 'l:MSB = l:MSC → 40']])] + $all['neg-prod'],
            'neg-cons' => ['read' => $loss('benefit', -1.5)] + $all['neg-cons'],
            'pos-prod' => ['read' => array_merge($loss('cost', -1.5), [['best_quantity', [], ['n:60', 'n:50', 'n:10', 'n:40'], fn () => self::externalNumbers('cost', -1.5), 'l:MSB = l:MSC → 60']])] + $all['pos-prod'],
            'pos-cons' => ['read' => $loss('benefit', 1.5)] + $all['pos-cons'],
        ];
    }

    /** What others pay or gain ($by) separates the social curve from the private one: of the cost or of the benefit. */
    private static function external(string $which, float $by): Plot
    {
        [$d, $s] = [Market::demand(), Market::supply()];
        [$private, $still, $tone, $other] = $which === 'cost' ? [$s, $d, 'orange', 'blue'] : [$d, $s, 'blue', 'orange'];
        $social = $private->move(0, $by);
        [$xm, $ym] = $private->meet($still);
        [$xo, $yo] = $social->meet($still);
        [$names, $stays] = $which === 'cost' ? [['MPC', 'MSC'], 'MSB'] : [['MPB', 'MSB'], 'MSC'];
        $edge = $social->y($xm);

        return Market::plot()->guide($xm, $ym, 'Q_m', '')->guide($xo, $yo, 'Q_opt', '')->area([[$xo, $yo], [$xm, $ym], [$xm, $edge]], 'red')
            ->curve($still, $stays, $other)->curve($private, $names[0], $tone, ['soft' => true, 'dash' => false])->curve($social, $names[1], $tone)->dot($xm, $ym)->dot($xo, $yo);
    }

    /** The same with numbers: at 50 units the market, and at 40 or 60 the best for everybody. */
    private static function externalNumbers(string $which, float $by, bool $fill = false): Plot
    {
        $s = new Scale(100, 9);
        [$d, $c] = [$s->line(0, 8.25, 100, .75), $s->line(0, .75, 100, 8.25)];
        [$private, $still, $tone, $other] = $which === 'cost' ? [$c, $d, 'orange', 'blue'] : [$d, $c, 'blue', 'orange'];
        $social = $private->move(0, $s->y($by));
        [$names, $stays] = $which === 'cost' ? [['MPC', 'MSC'], 'MSB'] : [['MPB', 'MSB'], 'MSC'];
        [$xm, $ym] = $private->meet($still);
        [$xo, $yo] = $social->meet($still);
        $plot = $s->plot('quantity', 'price_z', 10, 1.5);
        if ($fill) {
            $plot->area([[$xo, $yo], [$xm, $ym], [$xm, $social->y($xm)]], 'red');
        }

        return $plot->curve($still, $stays, $other)->curve($private, $names[0], $tone, ['soft' => true, 'dash' => false])->curve($social, $names[1], $tone)->dot($xm, $ym)->dot($xo, $yo);
    }

    /** The State brings the market to the best quantity: with a tax, a subsidy or by making people think. */
    private static function corrected(string $how): Plot
    {
        [$d, $s] = [Market::demand(), Market::supply()];
        if ($how === 'awareness') {
            $social = $d->move(0, -22);
            [$x1, $y1] = $d->meet($s);
            [$x2, $y2] = $social->meet($s);

            return Market::shift(Market::plot()->guide($x1, $y1, 'Q_m', '')->guide($x2, $y2, 'Q_opt', ''), $d->between(10, 75), $social->between($social->from, 60), 'MPB', 'blue', [24, 56], ['_1', null])->say(61, 9, 'MPB_2 = MSB', 'start')->curve($s, 'MSC', 'orange')->dot($x1, $y1)->dot($x2, $y2);
        }
        if ($how === 'tax') {
            $social = $s->move(0, 22);
            [$x1, $y1] = $d->meet($s);
            [$x2, $y2] = $social->meet($d);
            $plot = Market::plot()->guide($x1, $y1, 'Q_m', '')->guide($x2, $y2, 'Q_opt', '')->curve($d, 'MSB', 'blue')->curve($s, 'MPC', 'orange', ['soft' => true])->curve($social, null, 'orange')->say(50, 96, 'MPC_2 = MSC');
            foreach ([22, 66] as $x) {
                $plot->arrow($x, $s->y($x) + 3, $x, min(97, $social->y($x)) - 3);
            }

            return $plot->dot($x1, $y1)->dot($x2, $y2);
        }
        // the benefit to others is above what each buyer sees; the subsidy lowers the cost until they buy the best quantity
        $benefit = $d->move(0, 22);
        $best = $benefit->meet($s)[0];
        $drop = $s->y($best) - $d->y($best);
        $cheaper = $s->move(0, -$drop);
        [$x1, $y1] = $d->meet($s);
        $plot = Market::plot()->guide($x1, $y1, 'Q_m', '')->guide($best, $s->y($best), 'Q_opt', null)->curve($benefit, 'MSB', 'blue')->curve($d, 'MPB', 'blue', ['soft' => true, 'dash' => false])
            ->curve($s, 'MSC', 'orange', ['soft' => true])->curve($cheaper, 'MPC_2', 'orange', ['dy' => 4]);
        foreach ([40, 78] as $x) {
            $plot->arrow($x, $s->y($x) - 3, $x, $cheaper->y($x) + 3);
        }

        return $plot->dot($x1, $y1)->dot($best, $d->y($best));
    }
}
