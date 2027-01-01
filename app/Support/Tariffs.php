<?php

namespace App\Support;

/**
 * "Open or protect?" (Daniel, 2026-12-25: «Juego: proteccionismo o apertura. Añadir una subida de aduanas, cómo
 * afecta. Cómo afecta, depende»): five situations in which the student governs. They move the tariff and see who
 * wins and who loses; they decide; something happens because of it, and they decide again. What each one turns on -
 * how much each job costs, whether it is for a time, what the other country answers, who needs the product to work,
 * whether it can't be missing - is what the student takes away: it depends.
 *
 * The numbers are a small country's: its price is the world's plus the tariff, people buy a little less of what goes
 * up and the factory here makes more of it. Prices are the real ones of 2026 (a washing machine about 400 Ƶ, a city
 * e-bike about 1,000, steel in Europe about 780 a tonne and cheaper elsewhere, a box of 50 masks about 6); the
 * quantities, the jobs and what happens afterwards are the game's, in the proportions of the real cases of SOURCES.
 * The texts are in lang/<locale>/game_tariff.php.
 */
class Tariffs
{
    /** The slider goes from 0 to 50 %, five by five. */
    public const STEPS = [0, 5, 10, 15, 20, 25, 30, 35, 40, 45, 50];

    /** How many products the picture shows. */
    public const SHOWN = 20;

    /**
     * price: what one costs coming from abroad; sold: how many are sold without a tariff; less: how much less is bought
     * when it costs 1 % more; here: how many the factory here sells, and more: how much more when it costs 1 % more; from: the tariff
     * from which the factory here can sell at all ([tariff, how many, how many more for each 1 %]); each: how many
     * one worker makes in a year. people: who the page looks at: [icon, what changes for them, whether more is better].
     */
    private const CASES = [
        'washer' => ['icon' => '*washer', 'then' => ['👷', '👷'], 'price' => 400, 'sold' => 100000, 'less' => .5, 'here' => 20000, 'more' => 3, 'each' => 400, 'since' => 5,
            'people' => ['price' => ['🛒', -1], 'jobs' => ['👷', 1], 'state' => ['🏛️', 1], 'abroad' => ['🚢', 1]]],
        'young' => ['icon' => '🚲', 'then' => ['🏭', '🏚️'], 'price' => 1000, 'sold' => 40000, 'less' => .8, 'from' => [20, 8000, 400], 'each' => 100, 'since' => 20,
            'people' => ['price' => ['🛒', -1], 'jobs' => ['👷', 1], 'state' => ['🏛️', 1], 'abroad' => ['🚢', 1]]],
        'neighbour' => ['icon' => '👟', 'then' => ['🍊', '🍊'], 'price' => 50, 'sold' => 2000000, 'less' => .6, 'here' => 600000, 'more' => 2, 'each' => 2000, 'since' => 5,
            'people' => ['price' => ['🛒', -1], 'jobs' => ['👷', 1], 'state' => ['🏛️', 1], 'farm' => ['🍊', 0]]],
        'steel' => ['icon' => '*steel', 'then' => ['🚗', '🔥'], 'price' => 600, 'sold' => 1000000, 'less' => .3, 'here' => 400000, 'more' => 1, 'each' => 400, 'since' => 5,
            'people' => ['jobs' => ['👷', 1], 'users' => ['🚗', 1], 'car' => ['🛒', -1], 'state' => ['🏛️', 1]]],
        'masks' => ['icon' => '😷', 'then' => ['🏥', '🏥'], 'price' => 6, 'sold' => 4000000, 'less' => .1, 'from' => [35, 1000000, 40000], 'each' => 20000, 'since' => 35,
            'people' => ['price' => ['🛒', -1], 'jobs' => ['👷', 1], 'state' => ['🏛️', 1], 'abroad' => ['🚢', 1]]],
    ];

    /** What each choice after the event does, in the order of the page; the ones of whoever put no (or too little) tariff come second. */
    private const CHOICES = [
        'washer' => [['keep', 'train'], ['train', 'leave']],
        'young' => [['remove', 'keep'], ['help', 'buy']],
        'neighbour' => [['up', 'talk', 'hold'], ['up', 'talk', 'other']],
        'steel' => [['cars', 'remove'], ['help', 'leave']],
        'masks' => [['share', 'close'], ['pay', 'make', 'reserve']],
    ];

    /** Where the real cases come from. */
    private const SOURCES = [
        'washer' => [['NBER', 'https://www.nber.org/papers/w25767']],
        'young' => [['Lane, The Quarterly Journal of Economics (2025)', 'https://arxiv.org/abs/2505.20566'], ['Luzio & Greenstein, The Review of Economics and Statistics (1995)', 'https://ideas.repec.org/a/tpr/restat/v77y1995i4p622-33.html']],
        'neighbour' => [['USDA', 'https://www.ers.usda.gov/amber-waves/2022/march/retaliatory-tariffs-reduced-u-s-states-exports-of-agricultural-commodities']],
        'steel' => [['Federal Reserve', 'https://www.federalreserve.gov/econres/feds/disentangling-the-effects-of-the-2018-2019-tariffs-on-a-globally-connected-us-manufacturing-sector.htm']],
        'masks' => [['WTO', 'https://www.wto.org/english/tratop_e/covid19_e/export_prohibitions_report_e.pdf']],
    ];

    /** What the texts can say: :price, :jobs... */
    private const SAID = ['t', 'price', 'up', 'extra', 'jobs', 'each', 'lost', 'won'];

    /** @return string[] */
    public static function keys(): array
    {
        return array_keys(self::CASES);
    }

    /** What a tariff does in a situation: the price, how many come from abroad, are made here or aren't bought, the jobs, the State's income... */
    public static function row(string $key, int $tariff): array
    {
        $case = self::CASES[$key];
        $t = $tariff / 100;
        $price = $case['price'] * (1 + $t);
        $sold = $case['sold'] * (1 - $case['less'] * $t);
        if (isset($case['from'])) {
            [$least, $first, $more] = $case['from'];
            $here = $tariff < $least ? 0 : $first + ($tariff - $least) * $more;
        } else {
            $here = $case['here'] * (1 + $case['more'] * $t);
        }
        $abroad = $sold - $here;
        $jobs = $here / $case['each'];
        $before = ($case['here'] ?? 0) / $case['each'];
        // of the twenty the page shows, how many are made here, come from abroad and aren't bought any more
        $one = $case['sold'] / self::SHOWN;
        $gone = (int) round(($case['sold'] - $sold) / $one);
        $mine = (int) round($here / $one);

        return [
            't' => $tariff,
            'price' => round($price, 2), 'sold' => (int) round($sold), 'here' => (int) round($here), 'abroad' => (int) round($abroad),
            'shown' => [$mine, self::SHOWN - $mine - $gone, $gone],
            'jobs' => (int) round($jobs), 'won' => (int) round($jobs - $before),
            'state' => (int) round($case['price'] * $t * $abroad),
            'extra' => (int) round($case['price'] * $t * $sold),
            // the growers who live from the neighbour's buying, and those who work with steel
            'farm' => 2000, 'users' => 50000 - (int) round(50000 * .06 * $t), 'car' => 20000 + (int) round($case['price'] * $t),
            'lost' => $key === 'steel' ? (int) round(50000 * .06 * $t) : (int) round(min(1, 2 * $t) * 1000),
        ];
    }

    /** Every situation in the student's language, ready for the page. */
    public static function all(): array
    {
        $all = [];
        foreach (self::CASES as $key => $case) {
            $text = self::marks((array) Hybrid::forScript('game_tariff.cases.' . $key));
            $then = fn (int $i, string $which) => [
                'icon' => self::picture($case['then'][$i]), 'title' => $text[$which][0], 'text' => $text[$which][1],
                'choices' => collect(self::CHOICES[$key][$i])->map(fn ($choice) => ['key' => $choice, 'name' => $text['choices'][$choice][0], 'good' => $text['choices'][$choice][1], 'bad' => $text['choices'][$choice][2]])->all(),
            ];
            $all[] = [
                'key' => $key, 'icon' => self::picture($case['icon']), 'name' => $text['name'], 'line' => $text['line'], 'ask' => $text['ask'], 'tag' => $text['tag'] ?? null,
                'rows' => array_map(fn ($tariff) => self::row($key, $tariff) + ['say' => self::say($key, self::row($key, $tariff))], self::STEPS),
                'people' => collect($case['people'])->map(fn ($one, $what) => ['what' => $what, 'icon' => Icon::url($one[0]), 'better' => $one[1], 'name' => $text['people'][$what] ?? __('game_tariff.people.' . $what), 'money' => in_array($what, ['price', 'state', 'car'], true)])->values()->all(),
                'since' => $case['since'], 'some' => $then(0, 'some'), 'none' => $then(1, 'none'),
                'real' => $text['real'], 'sources' => self::SOURCES[$key], 'depends' => $text['depends'],
            ];
        }

        return $all;
    }

    /** The row's figures as the texts write them. */
    private static function say(string $key, array $row): array
    {
        $zeds = fn ($amount) => Money::style()['before'] ? "Ƶ\u{00A0}" . Money::number($amount, 0) : Money::number($amount, 0) . "\u{00A0}Ƶ";

        return [
            't' => Money::percent($row['t'] / 100), 'price' => $zeds($row['price']), 'up' => $zeds($row['price'] - self::CASES[$key]['price']), 'extra' => $zeds($row['extra']),
            'jobs' => Money::number($row['jobs'], 0), 'won' => Money::number($row['won'], 0), 'lost' => Money::number($row['lost'], 0),
            'each' => $row['won'] > 0 ? $zeds(round($row['extra'] / $row['won'], -4)) : '',
        ];
    }

    /** ":price" as "#price", which the page changes when the slider moves. */
    private static function marks(array $texts): array
    {
        array_walk_recursive($texts, function (&$text) {
            $text = preg_replace(['/:(' . implode('|', self::SAID) . ')\b/', '/:en_(' . implode('|', self::SAID) . ')\b/'], ['#$1', '#en:$1'], $text);
        });

        return $texts;
    }

    private static function picture(string $picture): ?string
    {
        return str_starts_with($picture, '*') ? PlacePicture::url('holistonomy', substr($picture, 1)) : Icon::url($picture);
    }
}
