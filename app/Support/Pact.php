<?php

namespace App\Support;

use Illuminate\Support\Arr;

/**
 * "The pact" (Daniel's document «El pacto», 2026-12-29): the prisoner's dilemma told with two cafés. The student and
 * Otto, from the café opposite, agree on the same price every month, and each of them decides in secret whether to
 * keep the pact or to hand out discount vouchers. A weak month can be a betrayal or just bad luck, so the student has
 * to find out, talk to Otto and decide whether to trust him again. One plays first and the explanation comes at the
 * end: who Otto was (five characters, one by lot), what really happened, the numbers, and who paid for the pact.
 *
 * Here are the numbers and what the page needs; how a month is played is in public/asset/front/js/pact.js, the texts
 * in lang/<locale>/game_pact.php and the pictures in public/images/holistonomy/pact-*.webp (tools/pictures/scenes/pact.txt).
 * After changing a number, `node tools/pact/simulate.mjs` plays 50,000 games with each way of playing.
 */
class Pact
{
    public const RULES = [
        // the tills at the start (Otto's by lot, and never shown) and the month it ends in, by lot too
        'you' => 15,
        'other' => [15, 25],
        'months' => [6, 10],
        // what a month brings, [you, Otto], by what each one does
        'pays' => ['keep_keep' => [3, 3], 'keep_cheat' => [-4, 5], 'cheat_keep' => [5, -4], 'cheat_cheat' => [-2, -2]],
        // a month of bad luck takes this from both
        'bad_luck' => .15,
        'bad_luck_costs' => 3,
        // the café is full from this result on, and weak from 0 down; the till is full above the second and nearly empty below the first
        'full' => 4,
        'till' => [8, 18],
        // Leo always knows; the mother is right three times out of four
        'spy' => 1,
        'mother' => .75,
        // the inspector comes at most once, in a month when both keep the pact, and fines both
        'inspector' => .1,
        'fine' => 4,
        // how often the fair Otto and the one who holds grudges cheat without a reason, and after being accused without one
        'tempted' => .1,
        'tempted_accused' => .4,
        // the months in which the student guesses what Otto will do
        'guesses' => [2, 4, 6],
    ];

    /** What each way of playing leaves on average in 50,000 games: the last screen says it, and tests/Feature/PactTest.php checks it. */
    public const LEFT = ['keep' => 19.5, 'cheat' => 9];

    /** The three ideas of the end, by level: Junior, Rookie and Intermediate, and Advance and Economist. */
    private const TERMS = [
        1 => ['trust' => '🤝', 'effect' => '🔁', 'fund' => '🐖'],
        2 => ['incentive' => '🧲', 'war' => '📉', 'cartel' => '🤫'],
        3 => ['incentive' => '🧲', 'war' => '📉', 'cartel' => '🤫'],
        4 => ['dominant' => '♟️', 'nash' => '⚖️', 'collusion' => '🤫'],
        5 => ['dominant' => '♟️', 'nash' => '⚖️', 'collusion' => '🤫'],
    ];

    /** What there is to choose, with its icon. */
    private const ICONS = [
        'keep' => '🤝', 'cheat' => '🎟️', 'bad' => '🎲', 'fine' => '📋',
        'mother' => '👵', 'spy' => '🕵️', 'none' => '🤷',
        'accuse' => '👉', 'pass' => '🤐', 'confess' => '🙋',
        'you' => '🙂', 'other' => '☕', 'customers' => '🛍️',
        'ask' => '🔎', 'doubt' => '👀',
    ];

    public const PICTURES = ['street', 'deal', 'secret', 'otto', 'mother', 'spy', 'inspector', 'full', 'normal', 'weak', 'alliance', 'win', 'lose', 'ruin', 'cold'];

    /** The real pact of the end: the makers of light bulbs that fined each other. */
    public const SOURCE = ['IEEE Spectrum', 'https://spectrum.ieee.org/the-great-lightbulb-conspiracy'];

    /** The whole game in the student's language, ready for the page. */
    public static function all(?int $level): array
    {
        $terms = self::TERMS[$level] ?? self::TERMS[2];

        return [
            'rules' => self::RULES,
            'texts' => self::texts(),
            'pictures' => collect(self::PICTURES)->mapWithKeys(fn ($one) => [$one => ['src' => PlacePicture::url('holistonomy', "pact-$one"), 'alt' => __("game_pact.alt.$one")]])->all(),
            'tills' => ['full' => PlacePicture::url('holistonomy', 'pact-till2'), 'tight' => PlacePicture::url('holistonomy', 'pact-till1'), 'low' => PlacePicture::url('holistonomy', 'pact-till0')],
            'icons' => array_map([Icon::class, 'url'], self::ICONS + $terms),
            'terms' => array_keys($terms),
            'matrix' => ($level ?? 0) > 3,
        ];
    }

    /** Every text of the game as a piece of the page (a hybrid class reads its two languages in it), with the numbers of RULES. */
    private static function texts(): array
    {
        $pays = array_map(fn ($both) => self::signed($both[0]), self::RULES['pays']);
        $kept = ['more' => $pays['cheat_keep'], 'less' => $pays['keep_keep']];
        // each language writes the money its own way
        $values = fn ($locale) => [
            'ask_sub.spy' => ['cost' => Money::short(self::RULES['spy'], 'Ƶ', $locale)],
            'fine' => ['fine' => Money::short(self::RULES['fine'], 'Ƶ', $locale)],
            'steps.kept' => $kept,
            'steps.cheated' => ['more' => $pays['cheat_cheat'], 'less' => $pays['keep_cheat']],
            'terms_say.incentive' => $kept,
            'terms_say.nash' => ['both' => $pays['cheat_cheat']],
            'changes_say.keep' => array_map(fn ($zeds) => Money::short($zeds, 'Ƶ', $locale), self::LEFT),
        ];

        return collect(Arr::dot(trans('game_pact', [], 'en')))->keys()->reject(fn ($key) => str_ends_with($key, '_hy') || str_starts_with($key, 'alt.'))
            ->mapWithKeys(fn ($key) => [$key => Hybrid::fragment(e(Hybrid::text("game_pact.$key", fn ($locale) => ($values($locale)[$key] ?? []) + ['n' => '#n', 'all' => '#all'])))])->all();
    }

    /** +3 and −4, with the sign of the page. */
    public static function signed(int $zeds): string
    {
        return ($zeds < 0 ? '−' : '+') . abs($zeds);
    }
}
