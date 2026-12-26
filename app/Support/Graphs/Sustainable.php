<?php

namespace App\Support\Graphs;

use App\Support\Money;

/**
 * The IB course's topic 4.7: growth that lasts, and what it has to do with poverty (HL). The guide asks for no diagram
 * here. The figures are real: the output and the emissions of the EU, European Commission (progress on climate action,
 * 1990-2024); the world's, World Bank and Global Carbon Budget (Our World in Data); extreme poverty, World Bank (3
 * international dollars a day); cod off the east of Canada, Schijns and others (2021); who emits, Oxfam and the
 * Stockholm Environment Institute (2019).
 */
class Sustainable
{
    /** Out of a hundred people in the world, how many lived in extreme poverty each year. */
    private const POVERTY = [1990 => 43.4, 43.1, 42.5, 42.1, 40.7, 39.4, 38.1, 37.7, 37.9, 37.3, 36.2, 35.3, 33.7, 32.2, 30.3, 28.3, 27, 25.3, 24.1, 23.1, 21, 19.1, 17.8, 15.5, 14.5, 13.4, 12.6, 11.8, 11.1, 10.8, 11.4, 11.3, 10.9, 10.5, 10.1, 9.9];

    /** Thousands of tonnes of cod caught off the east of Canada each year. */
    private const COD = [1950 => 272, 272, 265, 238, 316, 233, 263, 254, 207, 360, 468, 505, 507, 509, 603, 545, 525, 612, 810, 754, 520, 440, 458, 355, 373, 288, 214, 173, 139, 167, 176, 171, 230, 232, 232, 231, 267, 240, 269, 254, 219, 172, 41, 11, 1, 0, 2, 1, 5, 9, 5, 7, 4, 1, 1, 1, 3, 3, 3, 3, 3, 4, 4, 5, 5, 4, 7, 13, 11, 11];

    public static function development(): array
    {
        return [
            'sus-three' => ['near' => ['sus-lasts', 'sus-decouple', 'sus-goal'], 'draw' => fn () => self::three(),
                'read' => [['missing', [], ['environment', 'government', 'banks', 'abroad'], fn () => self::three(true)]]],
            'sus-used-up' => ['near' => ['sus-lasts', 'cycle-recession', 'sus-decouple'], 'draw' => fn () => self::over(new Curve(fn ($x) => 24 + 54 * sin(M_PI * min($x, 92) / 100) ** 1.5 * (1 - .0035 * $x), 2, 90), new Curve(fn ($x) => 82 - 72 * ($x / 90) ** 1.5, 2, 90))],
            'sus-lasts' => ['near' => ['sus-used-up', 'cycle-expansion', 'sus-coupled'], 'draw' => fn () => self::over(new Curve(fn ($x) => 20 + 42 * (1 - exp(-$x / 38)), 2, 90), new Curve(fn ($x) => 82 + 1.6 * sin($x / 7), 2, 90))],
            'sus-decouple' => ['near' => ['sus-coupled', 'sus-used-up', 'sus-goal'], 'draw' => fn () => self::since(171, 63),
                'read' => [['output_grew', [], ['p:71', 'p:171', 'p:37', 'p:63'], fn () => self::since(171, 63), '171 − 100 = 71'], ['emissions_fell', [], ['p:37', 'p:63', 'p:71', 'p:171'], fn () => self::since(171, 63), '100 − 63 = 37']]],
            'sus-coupled' => ['near' => ['sus-decouple', 'sus-lasts', 'sus-goal'], 'draw' => fn () => self::since(269, 170)],
            'sus-fish' => ['near' => ['sus-goal', 'sus-used-up', 'sus-lasts'], 'pair' => 'sus-lasts', 'draw' => fn () => self::cod(),
                'read' => [['most_fish', [], ['y:1968', 'y:1955', 'y:1985', 'y:2005'], fn () => self::cod()], ['fish_that_year', [], ['n:810', 'n:510', 'n:270', 'n:140'], fn () => self::cod()]]],
            'sus-goal' => ['near' => ['sus-fish', 'sus-decouple', 'sus-used-up'], 'draw' => fn () => self::poor(),
                'read' => [['poor_then', [], ['p:43', 'p:25', 'p:10', 'p:60'], fn () => self::poor()], ['poor_fewer', [], ['n:33', 'n:43', 'n:10', 'n:53'], fn () => self::poor(), '43 − 10 = 33']]],
        ];
    }

    /** HL: what poverty does to the environment and the other way round. */
    public static function developmentHl(): array
    {
        $soil = ['low_income', 'trees_cut', 'worn_soil', 'small_harvest'];
        $smoke = ['low_income', 'cook_wood', 'smoke_ill', 'less_work'];
        $way = ['clean_energy', 'more_study', 'better_jobs', 'more_income'];

        return [
            'sus-soil' => ['near' => ['sus-smoke', 'sus-way-out', 'poverty-school'], 'draw' => fn () => World::circle($soil),
                'read' => [['missing', [], ['worn_soil', 'high_wages', 'more_doctors', 'more_exports'], fn () => World::circle($soil, 2)]]],
            'sus-smoke' => ['near' => ['sus-soil', 'sus-way-out', 'poverty-income'], 'draw' => fn () => World::circle($smoke),
                'read' => [['missing', [], ['smoke_ill', 'better_jobs', 'high_savings', 'more_machines'], fn () => World::circle($smoke, 2)]]],
            'sus-way-out' => ['near' => ['sus-soil', 'sus-smoke', 'poverty-health'], 'draw' => fn () => World::circle($way, null, 'green'),
                'read' => [['missing', [], ['better_jobs', 'low_wages', 'poor_health', 'worn_soil'], fn () => World::circle($way, 2, 'green')]]],
            'sus-who' => ['near' => ['lorenz-out', 'sus-coupled', 'sus-goal'], 'pair' => 'sus-goal', 'draw' => fn () => self::who(),
                'read' => [['rich_part', [], ['p:50', 'p:10', 'p:8', 'p:90'], fn () => self::who()], ['poor_part', [], ['p:8', 'p:50', 'p:10', 'p:42'], fn () => self::who()]]],
        ];
    }

    /** The three things that have to go together, and what they share in the middle. */
    private static function three(bool $hide = false): Plot
    {
        return (new Plot())->disc(36, 63, 102, 'blue', 'economy', 25, 72)->disc(64, 63, 102, 'orange', 'society', 75, 72)->disc(50, 33, 102, 'green', $hide ? '?' : 'environment', 50, 18)->note(50, 53, '★', 5, 'middle', 'q');
    }

    /** Output and natural resources as the years go by. */
    private static function over(Curve $output, Curve $resources): Plot
    {
        return (new Plot('time', ''))->curve($resources, 'resources', 'green', ['dash' => true, 'at' => 'start', 'anchor' => 'start', 'dx' => 8, 'dy' => -16])->curve($output, 'output_word', 'blue', ['at' => 'start', 'anchor' => 'start', 'dx' => 8, 'dy' => 22]);
    }

    /** Output and emissions in 1990 and in 2024, with 1990 as a hundred. */
    private static function since(int $output, int $emissions): Plot
    {
        $scale = 74 / max($output, 100);
        $plot = new Plot('', '');
        foreach ([[15, 100, 'blue', true], [34, $output, 'blue', false], [66, 100, 'orange', true], [85, $emissions, 'orange', false]] as [$x, $value, $tone, $before]) {
            $plot->bar($x, [[$value * $scale, $tone, $before]], $before ? '1990' : '2024', (string) $value);
        }

        return $plot->say(24.5, 95, 'output_word', 'middle', 'a')->say(75.5, 95, 'emissions', 'middle', 'a');
    }

    private static function cod(): Plot
    {
        return self::years(self::COD, 10, 900, 100, 'fish_kt', 2, 'blue');
    }

    /** Extreme poverty since 1990 and the goal: nobody in 2030. */
    private static function poor(): Plot
    {
        $plot = self::years(self::POVERTY, 10, 50, 10, 'extreme_poverty', 1, 'orange', 2030);

        return $plot->path([[35 / 40 * 92, 9.9 / 50 * 92], [92, 0]], null, 'green', ['dash' => true])->dot(92, 0)->say(89, 25, 'goal_2030');
    }

    /** What happened year after year: the years across, with a number every $step of them. */
    private static function years(array $values, int $step, float $top, float $every, string $name, int $label, string $tone, ?int $last = null): Plot
    {
        $from = array_key_first($values);
        $to = $last ?? (int) ceil(array_key_last($values) / $step) * $step;
        $s = new Scale($to - $from, $top);
        $ticks = range($from, $to, $step * $label);
        $heights = range($every, $top, $every);
        $named = array_filter($heights, fn ($at) => $top / $every <= 6 || $at % ($every * 2) === 0);

        return (new Plot('', $name))->grid(array_map(fn ($year) => $s->x($year - $from), array_slice($ticks, 1)), array_map([$s, 'y'], $heights))
            ->ticks('x', collect($ticks)->mapWithKeys(fn ($year) => [(string) round($s->x($year - $from), 2) => (string) $year])->all())
            ->ticks('y', collect($named)->mapWithKeys(fn ($at) => [(string) round($s->y($at), 2) => Money::plain($at)])->all())
            ->path($s->points(array_map(fn ($year, $value) => [$year - $from, $value], array_keys($values), $values)), null, $tone);
    }

    /** Out of a hundred tonnes of the world's emissions, the ones of the richest tenth and the ones of the poorest half. */
    private static function who(): Plot
    {
        return (new Plot('', 'emissions_part'))->bar(28, [[80, 'orange']], 'richest_tenth', Money::percent(.5), 84)->bar(72, [[12.8, 'blue']], 'poorest_half', Money::percent(.08), 84);
    }
}
