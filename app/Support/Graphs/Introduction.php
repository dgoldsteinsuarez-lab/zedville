<?php

namespace App\Support\Graphs;

/** The graphs of the IB course's unit 1: the production possibilities curve and the circular flow of income. */
class Introduction
{
    /** 1.1 What is economics? */
    public static function economics(): array
    {
        return [
            'ppc-choice' => ['near' => ['ppc-inside', 'ppc-potential', 'ppc-actual'],
                'draw' => function () {
                    $ppc = self::ppc();

                    return self::plot()->path(self::arc(), null, 'blue')->say(87, 14, 'PPC')
                        ->guide(30, $ppc->y(30), '', '')->guide(66, $ppc->y(66), '', '')->along($ppc, 34, 63, 4, 4)
                        ->dot(30, $ppc->y(30), 'A', 2, -13)->dot(66, $ppc->y(66), 'B', 13, 2);
                },
                'read' => [['gives_up', [], ['t:40', 't:120', 't:160', 't:4'], function () {
                    $ppc = self::ppc();

                    return (new Plot('machines', 'food_t'))->path(self::arc(), null, 'blue')->guide(48, 64, '12', '160')->guide(64, 48, '16', '120')
                        ->dot(48, 64, 'A', 9, -10)->dot(64, 48, 'B', 12, 0);
                }, '160 − 120 = 40']]],
            'ppc-inside' => ['near' => ['ppc-actual', 'ppc-shrink', 'ppc-choice'], 'pair' => 'ppc-choice',
                'draw' => fn () => self::plot()->path(self::arc(), null, 'blue')->say(66, 66, 'PPC')->dot(32, 36, 'A'),
                'read' => [['cannot_reach', [], ['l:C', 'l:A', 'l:B', 'l:D'], fn () => self::plot()->path(self::arc(), null, 'blue')
                    ->dot(24, 30, 'A')->dot(48, 64, 'B', 9, -10)->dot(80, 62, 'C')->dot(73, 32.7, 'D', 12, -2)]]],
            'ppc-actual' => ['near' => ['ppc-potential', 'ppc-inside', 'ppc-choice'],
                'draw' => fn () => self::plot()->path(self::arc(), null, 'blue')->say(72, 60, 'PPC')
                    ->arrow(29, 34, 45, 57)->dot(26, 29.5, 'A', -10, 4)->dot(48, 64, 'B', 9, -10)],
            'ppc-potential' => ['near' => ['ppc-actual', 'ppc-shrink', 'ppc-choice'],
                'draw' => fn () => self::plot()->path(self::arc(.75), null, 'blue', ['soft' => true])->path(self::arc(1.12), null, 'blue')
                    ->say(29, 40, 'PPC_1')->say(76, 68, 'PPC_2')->arrow(46, 45, 59, 58)->arrow(23, 60, 30, 79)->arrow(60, 23, 79, 30)],
            'ppc-shrink' => ['near' => ['ppc-potential', 'ppc-inside', 'ppc-choice'], 'pair' => 'ppc-potential',
                'draw' => fn () => self::plot()->path(self::arc(1.12), null, 'blue', ['soft' => true])->path(self::arc(.75), null, 'blue')
                    ->say(76, 68, 'PPC_1')->say(29, 40, 'PPC_2')->arrow(60, 59, 46, 45)->arrow(31, 81, 23, 60)->arrow(81, 31, 60, 23)],
            'ppc-constant' => ['near' => ['ppc-increasing', 'ppc-shrink', 'ppc-inside'],
                'draw' => fn () => self::steps(self::plot(), Curve::line(0, 82, 82, 0), [20.5, 41, 61.5, 82], [[0, 82], [82, 0]])->say(56, 52, 'PPC'),
                'read' => [['cost_of_one', [], ['t:10', 't:80', 't:20', 't:40'], function () {
                    $s = new Scale(10, 100);

                    return $s->plot('machines', 'food_t', 2, 20)->curve($s->line(0, 80, 8, 0), null);
                }, '80 ÷ 8 = 10']]],
            'ppc-increasing' => ['near' => ['ppc-constant', 'ppc-potential', 'ppc-inside'],
                'draw' => fn () => self::steps(self::plot(), self::ppc(), [20, 40, 60, 80], self::arc())->say(80, 60, 'PPC')],
            'flow-leaks' => ['near' => ['poverty-income', 'cycle-recession', 'ppc-choice'], 'pair' => null,
                'draw' => fn () => self::leaks(),
                'read' => [['missing', [], ['taxes', 'exports', 'investment', 'state_spending'], fn () => self::leaks('taxes')]]],
        ];
    }

    private static function plot(): Plot
    {
        return new Plot('machines', 'food');
    }

    /** The production possibilities curve, bowed out; bigger or smaller by $size. */
    public static function ppc(float $size = 1): Curve
    {
        $r = 80 * $size;

        return new Curve(fn ($x) => $r * sqrt(max(0, 1 - ($x / $r) ** 2)), 0, $r);
    }

    /** The same curve as points, as many at its steep end as at the flat one. */
    private static function arc(float $size = 1): array
    {
        return array_map(fn ($i) => [80 * $size * sin(M_PI / 2 * $i / 40), 80 * $size * cos(M_PI / 2 * $i / 40)], range(0, 40));
    }

    /** What each step to the right costs: always the same, or more every time. */
    private static function steps(Plot $plot, Curve $ppc, array $places, array $curve): Plot
    {
        $before = null;
        foreach ($places as $i => $x) {
            if ($before !== null) {
                $plot->path([[$before, $ppc->y($before)], [$x, $ppc->y($before)]], null, 'grey', ['wide' => 2.4])
                    ->arrow($x, $ppc->y($before), $x, max($ppc->y($x), 1), 'orange', 3.2);
            }
            $before = $x;
        }

        return $plot->path($curve, null, 'blue');
    }

    /** The circular flow with its three leakages and its three injections; $hide leaves one as a question mark. */
    public static function leaks(?string $hide = null): Plot
    {
        $name = fn ($one) => $one === $hide ? '?' : $one;
        $plot = new Plot();
        foreach ([['banks', 74, 'savings', 'investment'], ['government', 50, 'taxes', 'state_spending'], ['abroad', 26, 'imports', 'exports']] as [$who, $y, $out, $in]) {
            $plot->flow([20.6, $y], [40.2, $y], $name($out), [30.5, $y + 6.5], 'orange')->flow([59.6, $y], [79.3, $y], $name($in), [69.5, $y + 6.5], 'green')->box(50, $y, $who, 'grey', 88, 44);
        }

        return $plot->flow([90, 86], [10, 86], $name('income'), [50, 95.5], 'blue', [50, 105])->flow([10, 14], [90, 14], $name('spending'), [50, 4.5], 'blue', [50, -5])
            ->box(10.5, 50, 'households', 'blue', 92, 250)->box(89.5, 50, 'firms', 'blue', 92, 250);
    }

    /** Only households and firms. */
    public static function simple(?string $hide = null): Plot
    {
        $name = fn ($one) => $one === $hide ? '?' : $one;

        return (new Plot())->flow([13, 63], [87, 63], $name('factors'), [50, 82], 'blue', [50, 118])->flow([75, 56], [25, 56], $name('income'), [50, 70], 'green', [50, 74])
            ->flow([25, 44], [75, 44], $name('spending'), [50, 30], 'green', [50, 26])->flow([87, 37], [13, 37], $name('goods'), [50, 18], 'blue', [50, -18])
            ->box(13, 50, 'households', 'blue', 106, 86)->box(87, 50, 'firms', 'blue', 106, 86);
    }
}
