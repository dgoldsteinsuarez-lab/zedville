<?php

namespace App\Support;

/**
 * "From the mine to the brand" (Daniel, 2026-12-25: «partir de un país pobre, con recursos, pero qué podría hacer,
 * paso por paso, para industrializar su país y crear productos de mayor valor»). A poor country has copper, and the
 * same kilo of copper is worth more on every step of the ladder: ore, copper, cable, motors, fans, a brand of its
 * own. Every five years the student decides. A decision changes three things - money, what the people can do and
 * electricity - and to go up a step the country needs some of them, so what was (or wasn't) paid for early on opens
 * or closes a door later. Each step has its own decision, that comes back until the country climbs.
 *
 * What a kilo is worth is real where it can be: copper cost about 11,900 dollars a tonne in December 2026, a roll of
 * 100 m of house cable (1.3 kg of copper) costs about 20 euros, a factory asks 9 to 11 dollars for a stand fan and
 * the shop sells a well-known brand's for 53. That a kilo makes about five fans, and what each person earns on each
 * step, are an example, and the page says so. The texts are in lang/<locale>/game_mine.php.
 */
class Mine
{
    /** Ten decisions, one every five years: a country that gets every one right is at the top after eight. */
    public const TURNS = 10;

    /** How much money, and how much of what the people can do, fits. */
    public const MOST = 8;

    /** The ladder: [its picture, what a kilo of copper is worth there, what each person earns in a year]. */
    public const RUNGS = [
        'ore' => ['ore', 9, 500],
        'copper' => ['copper', 10, 800],
        'cable' => ['wire', 16, 1500],
        'motor' => ['motor', 25, 4000],
        'fan' => ['fan', 50, 10000],
        'brand' => ['brand', 270, 30000],
    ];

    /** What a country buys a fan's maker for, and what the brand sells it for: the last decision says it. */
    private const FAN = [10, 54];

    /** The decision of each step, to climb to the next one. */
    public const CLIMB = ['melt', 'factory', 'learn', 'wages', 'brand'];

    /**
     * choice => [its picture, what it needs, what it changes]. m: money, s: what the people can do, p: electricity,
     * step: the country goes up, sold: the mine brings nothing while the country only sells ore. Of "first" the
     * student chooses two, and pays one of money for each.
     */
    public const EVENTS = [
        'mine' => ['⛏️', [
            'half' => ['🤝', [], ['m' => 2, 's' => 1]],
            'once' => ['💰', [], ['m' => 4, 'sold' => 1]],
            'alone' => ['👷', [], ['m' => 1, 's' => 2]],
        ]],
        'first' => ['🪙', [
            'schools' => ['🏫', [], ['m' => -1, 's' => 2]],
            'power' => ['⚡', [], ['m' => -1, 'p' => 1]],
            'petrol' => ['⛽', [], ['m' => -1]],
            'stadium' => ['🏟️', [], ['m' => -1]],
        ]],
        'boom' => ['📈', [
            'save' => ['🏦', [], ['m' => 2]],
            'schools' => ['🔬', ['m' => 1], ['m' => -1, 's' => 2]],
            'party' => ['🎉', [], ['m' => -1, 's' => -1]],
        ]],
        'melt' => ['🔥', [
            'ban' => ['🚫', ['p' => 1], ['m' => -1, 'step' => 1]],
            'build' => ['🏗️', ['p' => 1, 'm' => 2], ['m' => -2, 's' => 1, 'step' => 1]],
            'sell' => ['🚢', [], ['m' => 1, 'p' => 1]],
        ]],
        'factory' => ['🏭', [
            'goals' => ['🎯', ['s' => 3], ['m' => -1, 's' => 1, 'step' => 1]],
            'forever' => ['🧱', [], ['m' => -2, 's' => -1, 'step' => 1]],
            'open' => ['🚪', [], ['m' => 1]],
        ]],
        'learn' => ['🔧', [
            'partner' => ['🤝', ['m' => 2], ['m' => -2, 's' => 2, 'step' => 1]],
            'copy' => ['🔍', ['s' => 4], ['m' => -1, 's' => 1, 'step' => 1]],
            'stay' => ['📦', [], ['m' => 1]],
        ]],
        'wages' => ['💶', [
            'whole' => ['🤖', ['s' => 5, 'm' => 2], ['m' => -2, 's' => 1, 'step' => 1]],
            'low' => ['📉', [], ['m' => 2, 's' => -1]],
            'train' => ['🧑‍🏫', [], ['m' => -1, 's' => 2]],
        ]],
        'brand' => ['🏷️', [
            'own' => ['⭐', ['s' => 6, 'm' => 3], ['m' => -3, 'step' => 1]],
            'buy' => ['🛒', ['m' => 5], ['m' => -5, 'step' => 1]],
            'others' => ['📦', [], ['m' => 1]],
        ]],
    ];

    /** The real case of each decision; a choice can have its own ("brand.buy"). */
    private const SOURCES = [
        'mine' => [['Wikipedia', 'https://en.wikipedia.org/wiki/Debswana']],
        'first' => [['Al Jazeera', 'https://www.aljazeera.com/opinions/2026/10/1/botswana-at-60-challenges-the-story-of-postcolonial-african-failure'], ['World Bank', 'https://documents1.worldbank.org/curated/pt/304221468001788072/930107812_201408253094647/additional/634310PUB0Yes0061512B09780821387450.pdf']],
        'boom' => [['Ministerio de Hacienda, Chile', 'https://www.dipres.gob.cl/598/articles-58452_doc_pdf.pdf']],
        'melt' => [['World Bank', 'https://documents1.worldbank.org/curated/en/099457511102525232/pdf/IDU-dd5457e6-f5fe-419c-b0ef-ae05bd244854.pdf']],
        'factory' => [['The Korea Herald', 'https://www.koreaherald.com/article/1017546']],
        'learn' => [['Samsung', 'https://news.samsung.com/global/the-history-of-samsung-electronics-1-paving-a-new-path-19681970']],
        'wages' => [['International Federation of Robotics', 'https://ifr.org/ifr-press-releases/news/robot-density-highest-in-south-korea-singapore-and-germany']],
        'brand' => [['BikeBiz', 'https://www.bikebiz.com/giant-at-40-from-eels-to-bikes-via-baseball/']],
        'brand.buy' => [['CNN Money', 'https://money.cnn.com/2010/03/28/news/international/volvo_china.cnnw/index.htm']],
        'end' => [['FRED', 'https://fred.stlouisfed.org/data/PCAGDPKRA646NWDB'], ['UNU-WIDER', 'https://www3.wider.unu.edu/sites/default/files/WP2013-121.pdf']],
    ];

    /** What a turn's sales bring: more from the motors on, and nothing while a country that sold its mine only sells ore. */
    public static function sales(int $step, bool $sold): int
    {
        return $sold && !$step ? 0 : ($step < 3 ? 1 : 2);
    }

    /** The whole game in the student's language, ready for the page. */
    public static function all(): array
    {
        return [
            'turns' => self::TURNS,
            'most' => self::MOST,
            'climb' => self::CLIMB,
            'rungs' => self::rungs(),
            'sales' => array_map(fn ($step) => self::sales($step, false), array_keys(self::CLIMB)),
            'events' => collect(self::EVENTS)->map(fn ($event, $key) => self::event($key, ...$event))->all(),
            'ends' => array_map(fn ($key) => __("game_mine.ends.$key"), array_keys(self::RUNGS)),
            'held' => collect(['s', 'm', 'p', 'chose', 'none'])->mapWithKeys(fn ($key) => [$key => __("game_mine.held.$key")])->all(),
        ];
    }

    /** The ladder's steps. */
    public static function rungs(): array
    {
        return collect(self::RUNGS)->map(fn ($rung, $key) => (object) ['name' => __("game_mine.rungs.$key"), 'icon' => PlacePicture::url('holistonomy', $rung[0]),
            'worth' => Money::short($rung[1]), 'earns' => Money::short($rung[2])])->values()->all();
    }

    private static function event(string $key, string $icon, array $choices): array
    {
        $said = ['buys' => Money::short(self::FAN[0]), 'sells' => Money::short(self::FAN[1])];

        return ['key' => $key, 'icon' => Icon::url($icon), 'title' => __("game_mine.events.$key.title"), 'story' => __("game_mine.events.$key.story", $said), 'two' => $key === 'first',
            'choices' => collect($choices)->map(function ($choice, $one) use ($key) {
                $text = fn ($what) => __("game_mine.events.$key.choices.$one.$what");
                $real = isset(self::SOURCES["$key.$one"]) ? "$key.$one" : $key;

                return ['key' => $one, 'icon' => Icon::url($choice[0]), 'need' => $choice[1], 'does' => $choice[2], 'name' => $text('name'), 'good' => $text('good'),
                    'bad' => $key === 'first' ? null : $text('bad'), 'real' => __('game_mine.real.' . str_replace('.', '_', $real)), 'sources' => self::SOURCES[$real]];
            })->values()->all()];
    }

    /** Where the last screen's comparison comes from. */
    public static function endSources(): array
    {
        return self::SOURCES['end'];
    }
}
