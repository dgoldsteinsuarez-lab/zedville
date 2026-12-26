<?php

namespace App\Support\Graphs;

use App\Support\Money;

/**
 * The IB course's topic 4.4: countries that agree to trade, from two of them to one currency for several, and what they
 * gain and lose (HL). The guide asks for no diagram here: A, B and C are the countries that agree, and D one that is
 * outside and pays at the border.
 */
class Integration
{
    public static function blocs(): array
    {
        $zone = [.05, .1, .2];
        $union = [.1, .1, .1];

        return [
            'int-bilateral' => ['near' => ['int-multilateral', 'int-customs', 'int-market'], 'pair' => 'int-multilateral', 'draw' => fn () => (new Plot())->frame(4, 56, 96, 96)->link([24, 76], [76, 76])->note(50, 83, Money::percent(0), 9, 'middle', 'b')
                ->flow([44, 25], [20, 67], null, null, 'orange')->flow([56, 25], [80, 67], null, null, 'orange')->land(16, 76, 'A')->land(84, 76, 'B')->land(50, 17, 'D', 'grey')
                ->box(31, 48, Money::percent(.1), 'orange', 62, 28)->box(69, 48, Money::percent(.15), 'orange', 62, 28)],
            'int-multilateral' => ['near' => ['int-bilateral', 'int-customs', 'int-fta'], 'draw' => function () {
                $plot = new Plot();
                foreach (['A', 'B', 'C', 'D', 'E', 'F'] as $i => $letter) {
                    [$dx, $dy] = [cos(M_PI / 3 * $i + M_PI / 6), sin(M_PI / 3 * $i + M_PI / 6)];
                    $plot->link([50 + 15 * $dx, 50 + (abs($dx) < .1 ? 10 : 17) * $dy], [50 + 33 * $dx, 50 + 32 * $dy])->land(50 + 41 * $dx, 50 + 40 * $dy, $letter);
                }

                return $plot->box(50, 50, 'wto', 'green', 118, 58);
            }],
            'int-fta' => ['near' => ['int-customs', 'int-market', 'int-multilateral'], 'draw' => fn () => self::bloc($zone),
                'read' => [['border_b', [], ['z:20', 'z:10', 'z:40', 'z:0'], fn () => self::bloc($zone), '200 × 10 ÷ 100 = z:20'], ['from_a', [], ['z:0', 'z:10', 'z:20', 'z:40'], fn () => self::bloc($zone)], ['cheapest_door', [], ['l:A', 'l:B', 'l:C', 'the_same_door'], fn () => self::bloc($zone)]]],
            'int-customs' => ['near' => ['int-fta', 'int-market', 'int-bilateral'], 'draw' => fn () => self::bloc($union, true),
                'read' => [['border_c', [], ['z:20', 'z:0', 'z:10', 'z:40'], fn () => self::bloc($union, true), '200 × 10 ÷ 100 = z:20'], ['cheapest_door', [], ['the_same_door', 'l:A', 'l:B', 'l:C'], fn () => self::bloc($union, true)]]],
            'int-market' => ['near' => ['int-customs', 'int-fta', 'int-bilateral'], 'draw' => fn () => self::bloc($union, true, 'workers_capital'),
                'read' => [['also_moves', [], ['workers_capital', 'tariffs_too', 'only_goods', 'quotas_too'], fn () => self::bloc($union, true, '?')]]],
        ];
    }

    /** HL: what a bloc gains and loses, and one currency for all of it. */
    public static function blocsHl(): array
    {
        return [
            'trade-creation' => ['near' => ['trade-diversion', 'tariff', 'exports'], 'draw' => fn () => self::creation(),
                'read' => [['more_imports', ['a' => 'z:4', 'b' => 'z:2'], ['n:40', 'n:20', 'n:60', 'n:80'], fn () => self::numbers(4, 2), '(80 − 20) − (60 − 40) = 40']]],
            'trade-diversion' => ['near' => ['trade-creation', 'tariff', 'quota'], 'draw' => fn () => self::diversion(),
                'read' => [['buys_from', [], ['from_world', 'from_partner', 'from_both', 'from_nobody'], fn () => self::costs(false), '3 + 2 = z:5 · 4 + 2 = z:6'], ['buys_from_now', [], ['from_partner', 'from_world', 'from_both', 'from_nobody'], fn () => self::costs(true), '3 + 2 = z:5 · 4 + 0 = z:4']]],
            'int-money' => ['near' => ['int-market', 'int-customs', 'int-fta'], 'draw' => fn () => self::bloc([.1, .1, .1], true, 'workers_capital', ['1 Ƶ', '1 $'])],
            'money-fees' => ['near' => ['int-money', 'multiplier', 'trade-diversion'], 'draw' => fn () => self::fees(),
                'read' => [['left_after', [], ['z:81', 'z:80', 'z:90', 'z:72.9'], fn () => self::fees(), '100 × 90 ÷ 100 × 90 ÷ 100 = z:81']]],
            'one-rate' => ['near' => ['int-money', 'mon-tight', 'mon-loose'], 'draw' => fn () => (new Plot())->flow([40, 70], [28, 55])->flow([60, 70], [72, 55])
                ->box(50, 84, 'one_interest', 'green', 270, 74)->box(25, 38, 'a_prices', 'red', 200, 82)->box(75, 38, 'b_no_work', 'blue', 200, 82)->note(25, 12, 'wants_higher', 24, 'middle', 'b')->note(75, 12, 'wants_lower', 24, 'middle', 'b')],
        ];
    }

    /** Three countries that trade freely and what D pays at the border of each one. $wall: one border for the three. */
    private static function bloc(array $tariffs, bool $wall = false, ?string $moves = null, ?array $money = null): Plot
    {
        $plot = (new Plot())->frame(3, 3, 66, 97, $wall)->link([17, 71], [17, 29])->link([25, 75], [43, 59])->link([43, 41], [25, 25]);
        $moves === '?' ? $plot->note(30, 57, Money::percent(0), 9, 'middle', 'b')->note(30, 45, '?', 9, 'middle', 'q') : $plot->note(30, $moves ? 60 : 50, Money::percent(0), 9, 'middle', 'b');
        if ($moves && $moves !== '?') {
            $plot->note(30, 47, $moves, 13);
        }
        foreach ([[85, 60, 25, 85, 76], [82, 50, 59, 50, 50], [85, 40, 25, 15, 24]] as $i => [$x1, $y1, $x2, $y2, $at]) {
            $plot->flow([$x1, $y1], [$x2, $y2], null, null, 'orange')->box($i === 1 ? 69 : 67, $at - ($i === 0 ? 7.5 : ($i === 2 ? -7.5 : 0)), Money::percent($tariffs[$i]), 'orange', 58, 28);
        }

        return $plot->land(17, 82, 'A', 'blue', $money[0] ?? null)->land(51, 50, 'B', 'blue', $money[0] ?? null)->land(17, 18, 'C', 'blue', $money[0] ?? null)->land(91, 50, 'D', 'grey', $money[1] ?? null);
    }

    /** The tariff between the partners goes: what was made here at a higher cost is bought from them, and more is bought. */
    private static function creation(): Plot
    {
        [$d, $s] = [Market::demand(), Market::supply()];
        [$before, $after] = [40, 24];
        [$a, $b, $c, $e] = [$s->x($after), $s->x($before), $d->x($before), $d->x($after)];

        return Market::plot()->guide($a, $after, 'Q_3', 'P_2')->guide($b, $before, 'Q_1', 'P_1')->guide($c, $before, 'Q_2')->guide($e, $after, 'Q_4')
            ->area([[$a, $after], [$b, $before], [$b, $after]], 'green')->area([[$c, $after], [$c, $before], [$e, $after]], 'green')
            ->across($before, null, 'green', ['to' => 92, 'dash' => true])->across($after, null, 'green', ['to' => 92])->curve($d, 'D', 'blue')->curve($s, 'S', 'orange')->arrow(5, $before - 2, 5, $after + 2)
            ->dot($a, $after)->dot($b, $before)->dot($c, $before)->dot($e, $after);
    }

    /** It bought from the cheapest country of the world and paid the tariff; now a partner that costs more, without it. */
    private static function diversion(): Plot
    {
        [$d, $s] = [Market::demand(), Market::supply()];
        [$world, $partner, $taxed] = [20, 30, 41];
        [$b, $c] = [$s->x($taxed), $d->x($taxed)];

        return Market::plot()->area([[$b, $world], [$b, $partner], [$c, $partner], [$c, $world]], 'red')->guide($s->x($partner), $partner, 'Q_1', 'P_u')->guide($d->x($partner), $partner, 'Q_2')->guide($b, $partner)->guide($c, $partner)
            ->across($taxed, null, 'green', ['to' => 92, 'dash' => true])->across($partner, null, 'navy', ['to' => 92])->across($world, null, 'green', ['to' => 92])->guide(0, $world, null, 'P_w')->guide(0, $taxed, null, 'P_w+t')
            ->curve($d, 'D', 'blue')->curve($s, 'S', 'orange')->arrow(6, $taxed - 2, 6, $partner + 2)->dot($s->x($partner), $partner)->dot($d->x($partner), $partner);
    }

    /** What one costs from the cheapest country of the world and from the partner, with the tariff each one pays. */
    private static function costs(bool $union): Plot
    {
        $price = fn ($zeds) => $zeds * 13.5;

        return (new Plot('', 'price_z'))->bar(28, [[$price(3), 'blue'], [$price(2), 'orange']], 'the_world', null, 84)->bar(72, $union ? [[$price(4), 'blue']] : [[$price(4), 'blue'], [$price(2), 'orange']], 'the_partner', null, 84)
            ->say(28, $price(1.3), Money::short(3), 'middle', 'w')->say(72, $price(1.8), Money::short(4), 'middle', 'w')->say(28, $price(3.8), '+ ' . Money::short(2), 'middle', 'w')->say($union ? 0 : 72, $price(4.8), $union ? '' : '+ ' . Money::short(2), 'middle', 'w')
            ->say(28, $price(5) + 4, 'tariff_word', 'middle')->say(72, $price($union ? 4 : 6) + 4, $union ? 'no_tariff' : 'tariff_word', 'middle');
    }

    /** What is left of a hundred zeds after changing them at each border, when every change costs ten in a hundred. */
    private static function fees(): Plot
    {
        $plot = new Plot('', 'left_z');
        foreach ([100, 90, 81, 72.9, 65.61] as $i => $left) {
            $plot->bar(11 + 19.5 * $i, [[$left * .82, $i ? 'orange' : 'blue']], (string) $i, $i === 0 || $i === 4 ? Money::short(round($left)) : null, 46);
        }

        return $plot->say(50, -17.5, 'changes', 'middle', 'a');
    }

    private static function numbers(float $before, float $after): Plot
    {
        $s = new Scale(100, 10);

        return $s->plot('quantity', 'price_z', 10, 1)->curve($s->line(0, 10, 100, 0)->between(4, 88), 'D', 'blue')->curve($s->line(0, 0, 100, 10)->between(4, 88), 'S', 'orange')
            ->across($s->y($before), 'P_1', 'green', ['to' => 92, 'dash' => true])->across($s->y($after), 'P_2', 'green', ['to' => 92]);
    }
}
