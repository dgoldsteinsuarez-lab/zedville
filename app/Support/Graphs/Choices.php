<?php

namespace App\Support\Graphs;

use App\Support\Money;

/**
 * The IB course's topic 2.4 (HL): how people and firms really decide. The guide asks for no diagram here, so these are
 * Zedville's own drawings of its ideas. The figures are real:
 * the keyboard, Ariely, Loewenstein and Prelec (2003), "Coherent Arbitrariness"; the pension plan, Madrian and Shea
 * (2001), in the report GAO-10-31; what people offer others, Oosterbeek, Sloof and Van de Kuilen (2004).
 */
class Choices
{
    public static function behaviour(): array
    {
        $rows = fn (string $one, string $two, string $three, string $tone) => (new Plot())->flow([50, 74], [50, 62])->flow([50, 40], [50, 28])
            ->box(50, 85, $one, 'grey', 300, 64)->box(50, 51, $two, 'orange', 300, 64)->box(50, 17, $three, $tone, 300, 64);

        return [
            // what pulls a decision
            'bias-anchor' => ['near' => ['bias-framing', 'bias-available', 'bias-thumb'], 'draw' => fn () => self::keyboard(),
                'read' => [['offer_more', [], ['d:40', 'd:16', 'd:56', 'd:72'], fn () => self::keyboard(), 'd:56 − d:16 = d:40']]],
            'bias-framing' => ['near' => ['bias-anchor', 'bias-thumb', 'bias-available'], 'draw' => fn () => (new Plot())->flow([25, 66], [41, 38])->flow([75, 66], [59, 38])
                ->box(25, 78, 'no_fat', 'green', 166, 78)->box(75, 78, 'some_fat', 'red', 166, 78)->box(50, 25, 'same_yoghurt', 'grey', 210, 78)],
            'bias-available' => ['near' => ['bias-anchor', 'bias-framing', 'bounded-mind'], 'draw' => fn () => $rows('plane_news', 'comes_to_mind', 'by_car', 'red')],
            'bias-thumb' => ['near' => ['bias-anchor', 'bias-available', 'bounded-will'], 'draw' => function () {
                $plot = (new Plot())->note(50, 86, 'second_cheapest', 34, 'middle', 'b')->flow([37, 78], [37, 63], null, null, 'green');
                foreach ([4, 6, 9, 15] as $i => $price) {
                    $plot->box(13 + 24.6 * $i, 42, Money::short($price), $i === 1 ? 'green' : 'grey', 84, 116);
                }

                return $plot;
            }],
            // what limits it
            'bounded-mind' => ['near' => ['bounded-will', 'bounded-self', 'bias-framing'], 'pair' => 'bias-thumb', 'draw' => function () {
                $plot = (new Plot())->note(50, 93, 'phones_shop', 40, 'middle', 'b')->note(50, 7, 'looked_at', 40, 'middle', 'b');
                foreach (range(0, 23) as $i) {
                    $plot->box(9 + 11.7 * ($i % 8), 76 - 26 * intdiv($i, 8), '', in_array($i, [1, 10, 12], true) ? 'blue' : 'grey', 34, 62);
                }

                return $plot;
            }],
            'bounded-will' => ['near' => ['bounded-mind', 'bounded-self', 'bias-available'], 'draw' => fn () => (new Plot('months', 'savings_z'))
                ->curve(Curve::line(0, 4, 78, 86), 'my_plan', 'blue', ['dash' => true, 'at' => 'top', 'dx' => -14])
                ->path([[0, 4], [9, 13], [14, 6], [26, 17], [31, 8], [44, 20], [50, 9], [62, 21], [68, 11], [80, 20]], 'what_i_do', 'orange', ['at' => 'top', 'dy' => -4])],
            'bounded-self' => ['near' => ['bounded-will', 'bounded-mind', 'bias-anchor'], 'draw' => fn () => self::offers(),
                'read' => [['offers', [], ['z:40', 'z:1', 'z:50', 'z:99'], fn () => self::offers()]]],
            // how the options are laid out
            'choice-default' => ['near' => ['choice-restricted', 'choice-mandated', 'bias-framing'], 'draw' => fn () => self::pension(),
                'read' => [['save_more', [], ['n:49', 'n:37', 'n:86', 'n:14'], fn () => self::pension(), '86 − 37 = 49']]],
            'choice-restricted' => ['near' => ['choice-default', 'choice-mandated', 'bias-thumb'], 'draw' => fn () => (new Plot())->note(50, 88, 'school_canteen', 34, 'middle', 'b')
                ->box(27, 62, 'water', 'green', 170, 74)->box(73, 62, 'milk', 'green', 170, 74)->box(27, 28, 'juice', 'green', 170, 74)->box(73, 28, 'cola', 'off', 170, 74)],
            'choice-mandated' => ['near' => ['choice-default', 'choice-restricted', 'bounded-will'], 'draw' => fn () => (new Plot())->flow([38, 70], [28, 57])->flow([62, 70], [72, 57])->flow([28, 38], [38, 25])->flow([72, 38], [62, 25])
                ->box(50, 83, 'organ_donor', 'orange', 280, 72)->box(25, 48, 'yes', 'blue', 110, 58)->box(75, 48, 'no', 'blue', 110, 58)->box(50, 14, 'get_licence', 'grey', 280, 60)],
            // what a firm wants
            'aim-profit' => ['near' => ['aim-enough', 'aim-share', 'aim-csr'], 'draw' => fn () => self::profit()->guide(46, 80, 'Q_1', '')->dot(46, 80, 'A', 0, -12),
                'read' => [['best_output', [], ['n:50', 'n:25', 'n:75', 'n:100'], fn () => self::profits()], ['most_profit', [], ['z:1000', 'z:750', 'z:500', 'z:250'], fn () => self::profits()]]],
            'aim-enough' => ['near' => ['aim-profit', 'aim-csr', 'aim-share'], 'draw' => function () {
                $side = 46 * sqrt(1 - 56 / 80);   // the curve is at 56 this far from its top, on both sides

                return self::profit()->across(56, null, 'green', ['to' => 92, 'dash' => true])->say(46, 47, 'enough')->guide(46 - $side, 56, 'Q_1')->guide(46 + $side, 56, 'Q_2')
                    ->span(48 - $side, 9, 44 + $side, 9)->dot(46 - $side, 56, 'A', -9, -9)->dot(46 + $side, 56, 'B', 10, -9);
            },
                'read' => [['enough_to', ['a' => 'z:750'], ['n:75', 'n:50', 'n:100', 'n:60'], fn () => self::profits()]]],
            'aim-share' => ['near' => ['aim-csr', 'aim-profit', 'aim-enough'], 'draw' => fn () => self::shares(),
                'read' => [['share_gain', [], ['n:25', 'n:45', 'n:20', 'n:65'], fn () => self::shares(), '45 − 20 = 25']]],
            'aim-csr' => ['near' => ['aim-share', 'aim-profit', 'aim-enough'], 'draw' => fn () => (new Plot('', ''))->bar(15, [[82, 'blue', true]], 'before')->bar(34, [[68, 'blue']], 'after')->bar(64, [[78, 'orange', true]], 'before')->bar(83, [[28, 'orange']], 'after')
                ->say(24.5, 90, 'profit', 'middle', 'a')->say(73.5, 90, 'pollution', 'middle', 'a')->arrow(90, 74, 90, 36)],
        ];
    }

    /** What two groups would pay for the same keyboard, after writing down a low or a high number that had nothing to do with it. */
    private static function keyboard(): Plot
    {
        return (new Plot('', 'would_pay'))->bar(28, [[24, 'blue']], 'saw_low', Money::short(16, '$'), 84)->bar(72, [[84, 'orange']], 'saw_high', Money::short(56, '$'), 84);
    }

    /** What somebody gives to a stranger out of 100: what a selfish person would, and what people do. */
    private static function offers(): Plot
    {
        return (new Plot('', 'out_of_100'))->bar(28, [[2, 'grey']], 'only_selfish', Money::short(1), 84)->bar(72, [[80, 'green']], 'real_people', Money::short(40), 84);
    }

    /** How many save for their pension, when they have to ask and when it goes by itself. */
    private static function pension(): Plot
    {
        return (new Plot('', 'savers'))->bar(28, [[34, 'orange']], 'have_to_ask', Money::percent(.37), 84)->bar(72, [[79, 'green']], 'goes_by_itself', Money::percent(.86), 84);
    }

    /** What a firm earns with each quantity: more and more, up to a top, and then less. */
    private static function profit(): Plot
    {
        return (new Plot('quantity', 'profit'))->curve(new Curve(fn ($x) => 80 * (1 - (($x - 46) / 46) ** 2), 0, 92), null, 'blue');
    }

    private static function profits(): Plot
    {
        $s = new Scale(100, 1000);

        return $s->plot('quantity', 'profit_z', 25, 250)->curve(new Curve(fn ($x) => $s->y(1000 - .4 * ($x / $s->x(1) - 50) ** 2), 0, $s->x(100)), null, 'blue');
    }

    /** A firm's part of its market, before and after going for its rivals' customers. */
    private static function shares(): Plot
    {
        return (new Plot('', 'market_share'))->bar(28, [[17, 'blue'], [68, 'grey', true]], 'this_year', null, 84)->bar(72, [[38.25, 'blue'], [46.75, 'grey', true]], 'next_year', null, 84)
            ->say(28, 6, Money::percent(.2), 'middle', 'w')->say(72, 16, Money::percent(.45), 'middle', 'w')->say(28, 48, 'rivals', 'middle', 'w')->say(72, 58, 'rivals', 'middle', 'w');
    }
}
