<?php

namespace App\Support\Graphs;

/**
 * The graphs of a firm (IB unit 2.11, HL): what each unit costs, what it brings and the quantity where the firm earns
 * the most (MC = MR), from perfect competition to monopoly.
 *
 * Its costs come from one total cost, 1250 + 20 q − 0.7 q² + 0.012 q³, so marginal cost always cuts average cost at its
 * lowest point (50, 40).
 */
class Firm
{
    private static function mc(): Curve
    {
        return new Curve(fn ($q) => 20 - 1.4 * $q + .036 * $q * $q, 4, 69);
    }

    private static function ac(): Curve
    {
        return new Curve(fn ($q) => 1250 / $q + 20 - .7 * $q + .012 * $q * $q, 14.6, 92);
    }

    public static function power(): array
    {
        return [
            'pc-taker' => ['near' => ['mono-profit', 'natural', 'mc-normal'], 'draw' => fn () => self::plot()->across(50, null, 'blue', ['to' => 92])->say(60, 55, 'P = D = AR = MR')->guide(30, 50, 'Q_1', 'P_1')->guide(64, 50, 'Q_2')->dot(30, 50)->dot(64, 50)],
            'pc-profit' => ['near' => ['pc-normal', 'pc-loss', 'mono-loss'], 'draw' => fn () => self::competitive(62),
                'read' => [['profit', [], ['z:120', 'z:400', 'z:280', 'z:3'], fn () => self::numbers('pc'), '40 × (z:10 − z:7) = z:120']]],
            'pc-normal' => ['near' => ['pc-profit', 'pc-loss', 'mono-profit'], 'draw' => fn () => self::competitive(40)],
            'pc-loss' => ['near' => ['pc-profit', 'pc-normal', 'mono-profit'], 'draw' => fn () => self::competitive(28)],
            'mono-profit' => ['near' => ['mono-loss', 'pc-profit', 'natural'], 'draw' => fn () => self::maker(90, .8),
                'read' => [['profit', [], ['z:120', 'z:320', 'z:200', 'z:3'], fn () => self::numbers('mono'), '40 × (z:8 − z:5) = z:120'], ['best_output', [], ['n:40', 'n:50', 'n:60', 'n:80'], fn () => self::crossing(), 'l:MC = l:MR → 40']]],
            'mono-loss' => ['near' => ['mono-profit', 'pc-loss', 'natural'], 'draw' => fn () => self::maker(56, .6)],
            'mono-vs-pc' => ['near' => ['natural', 'mono-profit', 'pc-taker'], 'draw' => fn () => self::compare(),
                'read' => [['area', [], ['welfare_loss', 'firms_profit', 'consumer_surplus', 'tax_revenue'], fn () => self::compare()]]],
            'natural' => ['near' => ['mono-loss', 'mono-vs-pc', 'pc-normal'], 'pair' => 'mono-profit', 'draw' => fn () => self::natural()],
            'mc-profit' => ['near' => ['mc-normal', 'mc-loss', 'natural'], 'draw' => fn () => self::maker(72, .42)],
            'mc-normal' => ['near' => ['mc-profit', 'mc-loss', 'pc-normal'], 'draw' => fn () => self::maker(68.45, .654)],
            'mc-loss' => ['near' => ['mc-normal', 'mc-profit', 'pc-loss'], 'draw' => fn () => self::maker(50, .42)],
        ];
    }

    private static function plot(): Plot
    {
        return new Plot('quantity', 'costs');
    }

    /** Average and marginal cost, on any of the graphs. */
    private static function costs(Plot $plot): Plot
    {
        return $plot->curve(self::mc(), 'MC', 'orange', ['at' => 'top'])->curve(self::ac(), 'AC', 'green');
    }

    /** The rectangle between the price and the average cost: what the firm earns or loses. */
    private static function result(Plot $plot, float $q, float $price): Plot
    {
        $cost = self::ac()->y($q);

        return abs($price - $cost) < 1 ? $plot : $plot->area([[0, $price], [$q, $price], [$q, $cost], [0, $cost]], $price > $cost ? 'green' : 'red');
    }

    /** A firm that sells at the market's price: MC = MR = P. */
    private static function competitive(float $price): Plot
    {
        $q = self::mc()->between(20, 69)->x($price);

        return self::costs(self::result(self::plot(), $q, $price)->guide($q, $price, 'Q_1', 'P_1')->across($price, 'D=MR', 'blue', ['to' => 92, 'dy' => $price > 55 ? 11 : 0]))->dot($q, $price);
    }

    /** A firm that sets its price: it makes where MC = MR and asks what demand pays for that. */
    private static function maker(float $top, float $slope): Plot
    {
        $d = (new Curve(fn ($q) => $top - $slope * $q, 0, 92))->move(0)->between(2, min(92, ($top - 6) / $slope));
        $mr = new Curve(fn ($q) => $top - 2 * $slope * $q, 2, min(80, ($top - 3) / (2 * $slope)));
        [$q, $marginal] = self::mc()->between(20, 69)->meet($mr);
        $price = $d->y($q);

        return self::costs(self::result(self::plot(), $q, $price)->guide($q, $price, 'Q_1', 'P_1')->curve($d, 'D=AR', 'blue', ['dx' => -2])->curve($mr, 'MR', 'navy', ['dx' => -1, 'dy' => -3]))
            ->dot($q, $marginal)->dot($q, $price);
    }

    private static function compare(): Plot
    {
        [$d, $mr, $mc] = [Curve::line(2, 88.4, 92, 16.4), Curve::line(2, 86.8, 54, 3.6), Curve::line(6, 16.2, 88, 73.6)];
        [$qm, $cost] = $mr->meet($mc);
        [$qc, $pc] = $d->meet($mc);

        return self::plot()->area([[$qm, $cost], [$qm, $d->y($qm)], [$qc, $pc]], 'red')->guide($qm, $d->y($qm), 'Q_1', 'P_1')->guide($qc, $pc, 'Q_2', 'P_2')
            ->curve($d, 'D=AR', 'blue')->curve($mr, 'MR', 'navy')->curve($mc, 'MC', 'orange')->dot($qm, $cost)->dot($qm, $d->y($qm))->dot($qc, $pc);
    }

    /** One big firm makes it cheaper than two: average cost still falls when it meets all the demand. */
    private static function natural(): Plot
    {
        $ac = new Curve(fn ($q) => 1400 / $q + 12, 17, 94);
        $d = Curve::line(2, 86.3, 82, 18.3);
        // they cross twice: the second time is where all the demand is met
        [$q, $price] = $ac->between(40, 94)->meet($d);

        return self::plot()->guide($q, $price, 'Q_1', 'P_1')->curve($d, 'D', 'blue')->curve($ac, 'AC', 'green')->across(12, 'MC', 'orange', ['from' => 4, 'to' => 92])->dot($q, $price);
    }

    /** With numbers: 40 units at the price less the average cost. */
    private static function numbers(string $which): Plot
    {
        $s = new Scale(80, 12);
        $plot = $s->plot('quantity', 'price_z', 10, 1);
        // average cost is 7 (or 5) at 40 units, and marginal cost cuts it at its lowest point: 32 units (or 47)
        if ($which === 'pc') {
            return $plot->curve(self::through($s, [[10, 10.4], [24, 7], [32, 6.8], [40, 7], [60, 8.4], [74, 10]])->between($s->x(10), $s->x(70)), 'AC', 'green')->across($s->y(10), 'D=MR', 'blue', ['to' => 92])
                ->curve(self::through($s, [[8, 4], [20, 3.4], [32, 6.8], [40, 10], [44, 11.8]]), 'MC', 'orange', ['at' => 'top'])->guide($s->x(40), $s->y(10), '', null)->dot($s->x(40), $s->y(10))->dot($s->x(40), $s->y(7));
        }

        return $plot->curve(self::through($s, [[10, 9], [22, 6.2], [40, 5], [47, 4.9], [54, 5], [70, 6.2]]), 'AC', 'green', ['dy' => 6])
            ->curve($s->line(0, 12, 80, 4)->between(2, 92), 'D=AR', 'blue', ['dx' => -4, 'dy' => 14])->curve($s->line(0, 12, 60, 0)->between(2, $s->x(58)), 'MR', 'navy', ['dx' => 2, 'dy' => -4])
            ->curve(self::through($s, [[8, 3.4], [20, 2.2], [40, 4], [47, 4.9], [62, 8.6]]), 'MC', 'orange', ['at' => 'top'])->guide($s->x(40), $s->y(8), '', '')->dot($s->x(40), $s->y(8))->dot($s->x(40), $s->y(4))->dot($s->x(40), $s->y(5));
    }

    /** Which quantity to make: where marginal cost and marginal revenue cross. */
    private static function crossing(): Plot
    {
        $s = new Scale(100, 10);

        return $s->plot('quantity', 'price_z', 10, 1)->curve($s->line(0, 10, 100, 0)->between(2, 88), 'D=AR', 'blue', ['dx' => -8, 'dy' => -10])->curve($s->line(0, 10, 50, 0)->between(1, 44), 'MR', 'navy')
            ->curve(self::through($s, [[6, 1.8], [20, .9], [40, 2], [60, 4], [84, 8.6]]), 'MC', 'orange');
    }

    /** A smooth curve through points, in the numbers of the axes. */
    private static function through(Scale $s, array $points): Curve
    {
        $at = $s->points($points);
        $f = function ($x) use ($at) {
            $n = count($at);
            for ($i = 0; $i < $n - 2 && $x > $at[$i + 1][0]; $i++);
            [$a, $b] = [$at[$i], $at[$i + 1]];
            $slope = fn ($j) => $j === 0 ? ($at[1][1] - $at[0][1]) / ($at[1][0] - $at[0][0]) : ($j === $n - 1 ? ($at[$j][1] - $at[$j - 1][1]) / ($at[$j][0] - $at[$j - 1][0]) : ($at[$j + 1][1] - $at[$j - 1][1]) / ($at[$j + 1][0] - $at[$j - 1][0]));
            $wide = $b[0] - $a[0];
            $t = ($x - $a[0]) / $wide;

            return (2 * $t ** 3 - 3 * $t ** 2 + 1) * $a[1] + ($t ** 3 - 2 * $t ** 2 + $t) * $wide * $slope($i) + (-2 * $t ** 3 + 3 * $t ** 2) * $b[1] + ($t ** 3 - $t ** 2) * $wide * $slope($i + 1);
        };

        return new Curve($f, $at[0][0], end($at)[0]);
    }
}
