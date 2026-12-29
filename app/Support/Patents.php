<?php

namespace App\Support;

/**
 * "The patent" (Daniel, 2026-12-25: «consecuencias de patentes, razones, pero también perjuicios, y países que no
 * respetan la patente para producir a menos coste»): one medicine and three decisions. Whoever invents it chooses
 * between a patent, a secret and giving it away and, with the patent, sets the price; whoever governs a country that
 * can't pay chooses between paying, negotiating, letting another factory make it and copying it; and whoever writes
 * the world's rule chooses how many years a patent lasts. Twenty people show each time who gets the medicine.
 *
 * What a new medicine costs (about a thousand million) and the prices of the treatment and of its copy (10,000 and
 * 350 a year) are the real ones of SOURCES. How many people can pay each price and how many medicines each length
 * brings are an example, and the page says so. The texts are in lang/<locale>/game_patent.php.
 */
class Patents
{
    public const ACTS = ['inventor' => '🔬', 'country' => '🏛️', 'years' => '📜'];

    /** What inventing it cost and the most a price can bring back, in millions. */
    public const SPENT = 1000;
    public const MOST = 3500;

    /** The prices of the slider => how many of the twenty can pay each one. Ten million people need a box, and making it costs 10. */
    private const PRICES = [12 => 20, 50 => 19, 100 => 18, 150 => 17, 200 => 16, 300 => 14, 500 => 11, 1000 => 7, 2000 => 3, 5000 => 1];

    /** How long the patent lasts => how many new medicines there are. */
    private const YEARS = [0 => 2, 5 => 6, 10 => 9, 15 => 11, 20 => 12, 25 => 13, 30 => 13, 35 => 14, 40 => 14];

    /** What each answer of the country does: [its picture, what a treatment costs, how many of the twenty get it, what the inventor gets for each]. */
    private const COUNTRY = ['pay' => ['💰', 10000, 1, 10000], 'negotiate' => ['🤝', 1000, 10, 1000], 'licence' => ['🏭', 400, 20, 20], 'copy' => ['📋', 350, 20, 0]];

    private const SOURCES = [
        'patent' => [['The Motley Fool', 'https://www.fool.com/investing/general/2014/09/07/is-a-cheap-generic-sovaldi-about-to-go-global.aspx']],
        'secret' => [['WIPO', 'https://www.wipo.int/en/web/wipo-magazine/articles/trade-secrets-the-hidden-ip-right-40225'], ['FPS Economy, Belgium', 'https://economie.fgov.be/en/protection-inventions-know-how']],
        'share' => [['Nobel Prize', 'https://nobelprize.org/the-miracle-discovery-that-reversed-the-diabetes-death-sentence']],
        'copy' => [['Doctors Without Borders', 'https://www.doctorswithoutborders.org/latest/aids-triple-therapy-less-1-day'], ['UNCTAD', 'https://unctad.org/node/5389']],
        'licence' => [['IP-Watch', 'https://www.ip-watch.org/2007/05/07/brazil-takes-steps-to-import-cheaper-aids-drug-under-trade-law'], ['KFF Health News', 'https://kffhealthnews.org/morning-breakout/dr00044603']],
        'years' => [['WTO', 'https://www.wto.org/english/tratop_e/trips_e/factsheet_pharm04_e.htm'], ['Project MUSE', 'https://muse.jhu.edu/book/38547'], ['UNCTAD', 'https://unctad.org/node/5389']],
    ];

    /** Where the cost of inventing a medicine comes from. */
    public const COST_SOURCE = ['LSE', 'https://www.lse.ac.uk/news/latest-news-from-lse/c-march-20/average-cost-of-developing-a-new-drug-could-be-up-to-1.5-billion-less-than-pharmaceutical-industry-claims'];

    /** @return string[] */
    public static function keys(): array
    {
        return array_keys(self::ACTS);
    }

    /** The three decisions in the student's language, ready for the page. */
    public static function all(): array
    {
        return [
            'inventor' => self::act('inventor', ['⏳', '💰', '💊']) + [
                'prices' => collect(self::PRICES)->map(function ($has, $price) {
                    $back = (int) round($has / 20 * 10 * ($price - 10));
                    $how = $back < self::SPENT ? 'low' : ($price < 500 ? 'fair' : 'high');

                    return ['say' => Money::short($price), 'has' => $has, 'back' => $back, 'say_back' => self::millions($back),
                        'out' => self::out('inventor', $how, 'patent', ['has' => $has, 'without' => 20 - $has, 'back' => self::millions($back)])];
                })->values()->all(),
                'choices' => [
                    ['key' => 'patent', 'icon' => Icon::url('📜')] + self::choice('inventor', 'patent'),
                    ['key' => 'secret', 'icon' => Icon::url('🤐'), 'has' => 20, 'back' => 300, 'say_back' => self::millions(300), 'out' => self::out('inventor', 'secret', 'secret')] + self::choice('inventor', 'secret'),
                    ['key' => 'share', 'icon' => Icon::url('🎁'), 'has' => 20, 'back' => 0, 'say_back' => self::millions(0), 'out' => self::out('inventor', 'share', 'share')] + self::choice('inventor', 'share'),
                ],
            ],
            'country' => self::act('country', ['📋', '🏦']) + [
                'choices' => collect(self::COUNTRY)->map(fn ($one, $key) => ['key' => $key, 'icon' => Icon::url($one[0]), 'has' => $one[2], 'costs' => Money::short($one[1]), 'gets' => Money::short($one[3]),
                    'out' => self::out('country', $key, $key === 'licence' ? 'licence' : 'copy')] + self::choice('country', $key))->values()->all(),
            ],
            'years' => self::act('years') + [
                'rows' => collect(self::YEARS)->map(function ($medicines, $years) {
                    $say = __('game_patent.n_years', ['n' => $years]);
                    // while it lasts, 8 of the twenty can pay; afterwards, all of them
                    $has = 20 - .3 * $years;

                    return ['say' => $say, 'n' => $medicines, 'has' => (int) round($has), 'cured' => (int) round($medicines * $has / 1.75),
                        'out' => self::out('years', $years < 10 ? 'short' : ($years < 30 ? 'middle' : 'long'), 'years', ['n' => $medicines, 'years' => $say])];
                })->values()->all(),
            ],
        ];
    }

    /** What an act says before anything is decided. */
    private static function act(string $act, array $facts = []): array
    {
        return ['key' => $act, 'icon' => Icon::url(self::ACTS[$act]), 'name' => __("game_patent.$act.name"), 'line' => __("game_patent.$act.line"), 'lesson' => __("game_patent.$act.lesson"), 'story' => __("game_patent.$act.story"), 'note' => __("game_patent.$act.note"),
            'facts' => array_map(fn ($icon, $i) => ['icon' => Icon::url($icon), 'text' => __("game_patent.$act.facts.$i")], $facts, array_keys($facts))];
    }

    private static function choice(string $act, string $key): array
    {
        $text = __("game_patent.$act.choices.$key");

        return ['name' => $text[0], 'sub' => Hybrid::on() ? null : $text[1] ?? null];
    }

    /** What happens because of a decision: its good side, its bad side and the real case. */
    private static function out(string $act, string $how, string $real, array $with = []): array
    {
        $text = fn ($key) => __("game_patent.$act.outcomes.$how.$key", $with);

        return ['title' => $text('title'), 'good' => $text('good'), 'bad' => $text('bad'), 'real' => __("game_patent.real.$real"), 'sources' => self::SOURCES[$real]];
    }

    public static function millions(int $n): string
    {
        // in a hybrid class each language writes its own number: 1.250 millones, 1,250 million
        return str_replace(' ', "\u{00A0}", Hybrid::text('game_patent.millions', fn ($locale) => ['n' => Money::number($n, 0, $locale)]));
    }
}
