<?php

namespace App\Support\Graphs;

/**
 * A market with its two curves, whatever is bought in it: strawberries, work, money, a currency or everything a country
 * makes. The graphs of the other classes start from here.
 */
class Market
{
    public const GOODS = ['x' => 'quantity', 'y' => 'price', 'd' => 'D', 's' => 'S', 'q' => 'Q', 'p' => 'P'];

    public const ECONOMY = ['x' => 'real_gdp', 'y' => 'price_level', 'd' => 'AD', 's' => 'SRAS', 'q' => 'Y', 'p' => 'PL'];

    public const WORK = ['x' => 'workers', 'y' => 'wage', 'd' => 'D', 's' => 'S', 'q' => 'Q', 'p' => 'W'];

    public const CURRENCY = ['x' => 'zeds', 'y' => 'exchange_rate', 'd' => 'D', 's' => 'S', 'q' => 'Q', 'p' => 'ER'];

    public const MONEY = ['x' => 'money', 'y' => 'interest', 'd' => 'D', 's' => 'S', 'q' => 'Q', 'p' => 'i'];

    /** Demand from the top left to the bottom right; $x moves it. */
    public static function demand(float $x = 0): Curve
    {
        return Curve::line(10, 86, 86, 12)->move($x);
    }

    public static function supply(float $x = 0): Curve
    {
        return Curve::line(12, 12, 88, 86)->move($x);
    }

    public static function plot(array $of = self::GOODS): Plot
    {
        return new Plot($of['x'], $of['y']);
    }

    /** Both curves and where they meet. */
    public static function balance(array $of = self::GOODS, string $small = 'e'): Plot
    {
        [$d, $s] = [self::demand(), self::supply()];
        [$x, $y] = $d->meet($s);

        return self::plot($of)->guide($x, $y, $of['q'] . '_' . $small, $of['p'] . '_' . $small)->curve($d, $of['d'], 'blue')->curve($s, $of['s'], 'orange')->dot($x, $y);
    }

    /** One of the curves moves (by $by to the right) and the balance goes with it. */
    public static function change(bool $demand, float $by, array $of = self::GOODS): Plot
    {
        $start = -$by / 2;
        $before = $demand ? self::demand($start) : self::supply($start);
        $after = $demand ? self::demand($start + $by) : self::supply($start + $by);
        $still = $demand ? self::supply() : self::demand();
        [$tone, $other] = $demand ? ['blue', 'orange'] : ['orange', 'blue'];
        [$name, $stays] = $demand ? [$of['d'], $of['s']] : [$of['s'], $of['d']];
        [$x1, $y1] = $before->meet($still);
        [$x2, $y2] = $after->meet($still);

        return self::shift(self::plot($of)->guide($x1, $y1, $of['q'] . '_1', $of['p'] . '_1')->guide($x2, $y2, $of['q'] . '_2', $of['p'] . '_2'), $before, $after, $name, $tone)
            ->curve($still, $stays, $other)->dot($x1, $y1)->dot($x2, $y2);
    }

    /** A curve before (paler) and after, with the arrows from one to the other. */
    public static function shift(Plot $plot, Curve $before, Curve $after, string $name, string $tone, array $heights = [26, 70], array $names = ['_1', '_2']): Plot
    {
        $plot->curve($before, $names[0] === null ? null : $name . $names[0], $tone, ['soft' => true])->curve($after, $names[1] === null ? null : $name . $names[1], $tone);
        foreach ($heights as $y) {
            [$from, $to] = [$before->x($y), $after->x($y)];
            $side = $to > $from ? 3.5 : -3.5;
            $plot->arrow($from + $side, $y, $to - $side, $y);
        }

        return $plot;
    }

    /** A price that isn't the one of the balance: below it something is missing, above it something is left over. */
    public static function held(float $price, string $name, array $of = self::GOODS, ?string $span = null, string $tone = 'grey'): Plot
    {
        [$d, $s] = [self::demand(), self::supply()];
        [$xd, $xs] = [$d->x($price), $s->x($price)];
        [$x, $y] = $d->meet($s);
        $low = $price < $y;

        return self::plot($of)->guide($x, $y, null, $of['p'] . '_e')->guide($xs, $price, $of['q'] . '_s', $name)->guide($xd, $price, $of['q'] . '_d')
            ->across($price, null, $tone, ['to' => 92])->curve($d, $of['d'], 'blue')->curve($s, $of['s'], 'orange')
            ->span(min($xd, $xs) + 2, $price + ($low ? -7 : 7), max($xd, $xs) - 2, $price + ($low ? -7 : 7), $span, 0, $low ? 20 : -10)->dot($x, $y)->dot($xd, $price)->dot($xs, $price);
    }
}
