<?php

namespace App\Support;

use App\Models\User;
use App\Support\Graphs\Choices;
use App\Support\Graphs\Firm;
use App\Support\Graphs\Integration;
use App\Support\Graphs\Introduction;
use App\Support\Graphs\Macro;
use App\Support\Graphs\Micro;
use App\Support\Graphs\Plot;
use App\Support\Graphs\Sustainable;
use App\Support\Graphs\World;

/**
 * The graphs of the IB Economics course (Daniel, 2026-12-25: «se les muestra un gráfico, y deben elegir qué gráfico es,
 * multiple choice. Otra: ver un gráfico y elegir un dato. Otra: dos gráficos y elegir el nombre o, tras una descripción
 * de la situación, elegir qué gráfico explica esta situación»): one activity for each topic of the course and one more
 * for its HL part, in the course's order (App\Support\IbEconomics).
 *
 * A graph is ['near' => three names that aren't its own, 'pair' => the graph it is easily mixed up with (the first of
 * 'near' unless it says so; null is none), 'draw' => the drawing, 'read' => [[the question, its values, four options with
 * the right one first, the drawing with numbers, how it is worked out], ...]]. They are in App\Support\Graphs\
 * {Introduction, Micro, Choices, Firm, Macro, World, Integration, Sustainable}, and their texts in
 * lang/<locale>/graphs.php. An activity's key is
 * "graphs-<topic>", "graphs-2_5_hl" (App\Support\Learning).
 */
class Graphs
{
    /** So many questions answered right and the topic is done. */
    public const NEEDS = 6;

    /** topic => where its graphs are; "_hl" is what only the HL students do */
    private const TOPICS = [
        '1_1' => [Introduction::class, 'economics'],
        '2_1' => [Micro::class, 'demand'],
        '2_2' => [Micro::class, 'supply'],
        '2_3' => [Micro::class, 'equilibrium'],
        '2_4_hl' => [Choices::class, 'behaviour'],
        '2_5' => [Micro::class, 'demandElasticity'],
        '2_5_hl' => [Micro::class, 'demandElasticityHl'],
        '2_6' => [Micro::class, 'supplyElasticity'],
        '2_7' => [Micro::class, 'state'],
        '2_7_hl' => [Micro::class, 'stateHl'],
        '2_8' => [Micro::class, 'externalities'],
        '2_8_hl' => [Micro::class, 'externalitiesHl'],
        '2_11_hl' => [Firm::class, 'power'],
        '3_1' => [Macro::class, 'activity'],
        '3_2' => [Macro::class, 'aggregate'],
        '3_3' => [Macro::class, 'objectives'],
        '3_3_hl' => [Macro::class, 'phillips'],
        '3_4' => [Macro::class, 'inequality'],
        '3_5' => [Macro::class, 'monetary'],
        '3_5_hl' => [Macro::class, 'money'],
        '3_6' => [Macro::class, 'fiscal'],
        '3_6_hl' => [Macro::class, 'fiscalHl'],
        '3_7' => [Macro::class, 'supplySide'],
        '4_1' => [World::class, 'trade'],
        '4_1_hl' => [World::class, 'advantage'],
        '4_2' => [World::class, 'protection'],
        '4_2_hl' => [World::class, 'protectionHl'],
        '4_4' => [Integration::class, 'blocs'],
        '4_4_hl' => [Integration::class, 'blocsHl'],
        '4_5' => [World::class, 'currency'],
        '4_6_hl' => [World::class, 'payments'],
        '4_7' => [Sustainable::class, 'development'],
        '4_7_hl' => [Sustainable::class, 'developmentHl'],
        '4_9' => [World::class, 'poverty'],
    ];

    /** The graphs of the topic before, worked out: only their numbers are asked. */
    private const ONLY_NUMBERS = ['2_7_hl', '2_8_hl', '4_2_hl'];

    /** @return string[] in the course's order */
    public static function topics(): array
    {
        return array_keys(self::TOPICS);
    }

    /** Its number in the course ("2.5") and whether it is only for HL. */
    public static function code(string $topic): array
    {
        return [str_replace(['_hl', '_'], ['', '.'], $topic), str_ends_with($topic, '_hl')];
    }

    /** The topic's graphs: id => graph. */
    public static function graphs(string $topic): array
    {
        return call_user_func(self::TOPICS[$topic]);
    }

    // ── The questions ───────────────────────────────────────────────

    /** All the questions of a topic: "n:tax", which graph it is; "c:tax", that one or its pair; "r:tax:0", what it says. */
    public static function questions(string $topic): array
    {
        $all = [];
        foreach (self::graphs($topic) as $id => $graph) {
            if (!in_array($topic, self::ONLY_NUMBERS, true)) {
                $all[] = 'n:' . $id;
                if (self::pair($graph)) {
                    $all[] = 'c:' . $id;
                }
            }
            foreach (array_keys($graph['read'] ?? []) as $i) {
                $all[] = 'r:' . $id . ':' . $i;
            }
        }

        return $all;
    }

    /** The order of a student: one of each kind by turns, beginning with other graphs every month. */
    public static function order(string $topic, int $turn): array
    {
        $kinds = collect(self::questions($topic))->groupBy(fn ($id) => $id[0])->map(function ($list, $kind) use ($turn) {
            // the two graphs of a question aren't the ones of the question before
            $from = ($turn + ($kind === 'c' ? intdiv($list->count(), 2) : 0)) % $list->count();

            return $list->slice($from)->concat($list->take($from))->values();
        });
        $order = [];
        for ($i = 0; $i < $kinds->max->count(); $i++) {
            foreach (['n', 'c', 'r'] as $kind) {
                if (isset($kinds[$kind][$i])) {
                    $order[] = $kinds[$kind][$i];
                }
            }
        }

        return $order;
    }

    /** The ones the page asks now: enough to finish the topic and, once done, six more that the student hasn't had. */
    public static function queue(string $topic, User $user, object $state): array
    {
        $order = self::order($topic, self::turn($user));
        $left = array_values(array_diff($order, $state->now)) ?: $order;

        return array_slice($left, 0, $state->count < self::NEEDS ? self::NEEDS - $state->count : self::NEEDS);
    }

    /** The number that makes a student's questions, and the order of their options, their own and the month's. */
    public static function turn(User $user): int
    {
        return $user->id + now()->month;
    }

    /**
     * A question as the page shows it: the graphs, the options and which one is right. $set changes the order of the
     * options, so that whoever comes back to a question has to look again.
     *
     * @return array{id: string, set: int, kind: string, ask: string, says: ?string, plots: Plot[], options: string[], answer: int, how: ?string, why: string}
     */
    public static function question(string $topic, string $id, int $set = 0): array
    {
        [$kind, $name, $i] = explode(':', $id) + [2 => null];
        $graph = self::graphs($topic)[$name];
        $says = fn (string $what, ?string $of = null) => __('graphs.g.' . ($of ?? $name) . '.' . $what);
        $mix = fn (int $all) => collect(range(0, $all - 1))->sortBy(fn ($option) => md5("$id/$set/$option"))->values();
        $question = ['id' => $id, 'set' => $set, 'says' => null, 'how' => null, 'why' => $says('why')];

        if ($kind === 'c') {
            $two = [$graph, self::find($pair = self::pair($graph))];
            $order = $mix(2);
            // one in three gives the name of the graph; the others, what is happening
            $named = hexdec(substr(md5("$id/$set"), 0, 6)) % 3 === 0;

            return ['kind' => 'pair', 'ask' => __($named ? 'graphs.q_this' : 'graphs.q_case'), 'says' => $says($named ? 'name' : 'case'),
                'plots' => $order->map(fn ($at) => $two[$at]['draw']())->all(), 'options' => $order->map(fn ($at) => $says('name', [$name, $pair][$at]))->all(),
                'answer' => $order->search(0)] + $question;
        }

        if ($kind === 'n') {
            $options = array_map(fn ($of) => $says('name', $of), [$name, ...$graph['near']]);
            $question += ['kind' => 'name', 'ask' => __('graphs.q_name'), 'plots' => [$graph['draw']()]];
        } else {
            [$ask, $with, $options, $draw] = $graph['read'][$i];
            $options = array_map([self::class, 'says'], $options);
            $question = ['how' => isset($graph['read'][$i][4]) ? self::working($graph['read'][$i][4]) : null] + $question
                + ['kind' => 'read', 'ask' => Hybrid::text('graphs.ask.' . $ask, fn ($locale) => array_map(fn ($code) => self::says($code, $locale), $with)), 'plots' => [$draw()]];
        }
        $order = $mix(count($options));

        return ['options' => $order->map(fn ($at) => $options[$at])->all(), 'answer' => $order->search(0)] + $question;
    }

    /** The graph it is easily mixed up with, for the questions with two. */
    private static function pair(array $graph): ?string
    {
        return array_key_exists('pair', $graph) ? $graph['pair'] : $graph['near'][0];
    }

    /** A graph of any topic. */
    private static function find(string $id): array
    {
        foreach (self::topics() as $topic) {
            if ($graph = self::graphs($topic)[$id] ?? null) {
                return $graph;
            }
        }

        throw new \InvalidArgumentException("There is no graph called $id");
    }

    // ── What the options say ────────────────────────────────────────

    /**
     * An option or a value, as HTML: "n:40" a number, "z:6" zeds, "d:1.2" dollars, "p:5" a percentage, "t:40" tonnes,
     * "up:170" and "down:170" zeds more or less, "y:1968" a year, "l:S_2" the name of a curve or a point; anything
     * else is a word.
     */
    public static function says(string $code, ?string $locale = null): string
    {
        [$kind, $value] = explode(':', $code, 2) + [1 => null];
        if ($value === null) {
            return __(app('translator')->has('graphs.o.' . $kind) ? 'graphs.o.' . $kind : 'graphs.l.' . $kind);
        }
        $words = fn (string $key, callable $with) => $locale ? __($key, $with($locale), $locale) : Hybrid::text($key, $with);

        return match ($kind) {
            'n' => Money::plain((float) $value, 2, $locale),
            'z' => Money::short((float) $value, 'Ƶ', $locale),
            'd' => Money::short((float) $value, '$', $locale),
            'p' => Money::percent($value / 100, $locale),
            't' => $words('graphs.tonnes', fn ($locale) => ['n' => Money::plain((float) $value, 2, $locale)]),
            'up' => $words('graphs.more_money', fn ($locale) => ['z' => Money::short((float) $value, 'Ƶ', $locale)]),
            'down' => $words('graphs.less_money', fn ($locale) => ['z' => Money::short((float) $value, 'Ƶ', $locale)]),
            'y' => $value,
            'l' => Plot::label($value),
        };
    }

    /** How a number is worked out: "40 × z:2 = z:80" is 40 × Ƶ 2 = Ƶ 80. */
    private static function working(string $sum): string
    {
        return preg_replace_callback('/\b[nzdptl]:[^\s)]+/u', fn ($found) => self::says($found[0]), $sum);
    }
}
