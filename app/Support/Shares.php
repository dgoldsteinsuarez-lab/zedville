<?php

namespace App\Support;

/**
 * "Behind a share" (Daniel, 2026-12-25: «una sobre acciones y sus conexiones (necesidad, chips, tierras raras)»):
 * nine companies that buy from each other, from the data centres to the mine of rare earths. News arrives; the
 * student says whether three of them go up or down, and then sees how the news reaches the others along the lines
 * and why. What each piece of news teaches stays on its card.
 *
 * The companies are types, not real ones: the real names are only in "It really happened". What the news does to
 * each is what happened in the real cases of SOURCES, or what follows from who buys from whom; a real share also
 * depends on what people already expected, and the page says so. The texts are in lang/<locale>/game_share.php.
 */
class Shares
{
    /** Where each company stands on the page (in %) and its picture. On the left what people buy, on the right where it begins. */
    private const COMPANIES = [
        'cloud' => [10, 15, '🖥️'], 'power' => [37, 15, '⚡'],
        'phone' => [10, 50, '📱'], 'design' => [37, 50, '📐'], 'fab' => [64, 50, '🏭'], 'machine' => [90, 50, '🖨️'],
        'car' => [10, 85, '🚗'], 'magnet' => [64, 85, '🧲'], 'mine' => [90, 85, '⛏️'],
    ];

    /** Who buys from whom. */
    private const BUYS = [['cloud', 'power'], ['cloud', 'design'], ['phone', 'design'], ['design', 'fab'], ['car', 'fab'], ['fab', 'machine'], ['car', 'magnet'], ['phone', 'magnet'], ['magnet', 'mine']];

    /** ask: the three companies asked about; moves: how each one's share moves, from 2 (a lot up) to -2 (a lot down). The ones that aren't here hardly change. */
    private const NEWS = [
        'ai' => ['icon' => '🤖', 'ask' => ['fab', 'phone', 'power'], 'moves' => ['cloud' => 1, 'design' => 2, 'fab' => 2, 'machine' => 2, 'power' => 1, 'phone' => -1]],
        'cheap' => ['icon' => '💡', 'ask' => ['design', 'phone', 'power'], 'moves' => ['design' => -2, 'power' => -2, 'fab' => -2, 'machine' => -1, 'cloud' => -1, 'phone' => 1]],
        'magnets' => ['icon' => '⛔', 'ask' => ['car', 'magnet', 'phone'], 'moves' => ['car' => -2, 'magnet' => 2, 'mine' => 2, 'phone' => -1]],
        'shortage' => ['icon' => '*chip', 'ask' => ['fab', 'car', 'magnet'], 'moves' => ['fab' => 2, 'car' => -2, 'magnet' => -1, 'phone' => -1, 'design' => 1, 'machine' => 2, 'mine' => -1]],
        'motor' => ['icon' => '*motor', 'ask' => ['mine', 'car', 'magnet'], 'moves' => ['mine' => -2, 'magnet' => -2, 'car' => 1]],
        'mine' => ['icon' => '*ore', 'ask' => ['mine', 'magnet', 'car'], 'moves' => ['mine' => -2, 'magnet' => 2, 'car' => 1]],
    ];

    /** Where the real cases, and the figures of the reasons, come from. */
    private const SOURCES = [
        'ai' => [['TechCrunch', 'https://techcrunch.com/2026/02/26/memory-shortage-will-cause-the-biggest-smartphone-shipment-dip-in-more-than-a-decade-report-says'], ['IEA', 'https://www.iea.org/reports/energy-and-ai/executive-summary']],
        'cheap' => [['Associated Press', 'https://usa.inquirer.net/165159/how-chinese-ai-company-deepseek-shook-up-us-markets-by-the-numbers']],
        'magnets' => [['IEA', 'https://www.iea.org/reports/rare-earth-elements/executive-summary'], ['Yahoo Finance', 'https://finance.yahoo.com/news/pentagon-taking-big-stake-rare-221823226.html']],
        'shortage' => [['Axios', 'https://www.axios.com/2021/04/29/ford-production-cards-chip-shortage'], ['The Motley Fool', 'https://www.fool.com/investing/2021/04/29/why-ford-motor-company-stock-is-getting-clobbered']],
        'motor' => [['S&P Global', 'https://www.spglobal.com/market-intelligence/en/news-insights/articles/2023/3/unfazed-by-tesla-s-comments-producers-say-rare-earths-to-keep-key-role-in-evs-74673065']],
        'mine' => [['High Country News', 'https://www.hcn.org/articles/the-u-s-s-only-rare-earth-mine-files-bankruptcy']],
    ];

    /** @return string[] */
    public static function keys(): array
    {
        return array_keys(self::NEWS);
    }

    /** The nine companies, with their place on the page. On it, in a hybrid class, only the name in the language to learn. */
    public static function companies(): array
    {
        return collect(self::COMPANIES)->map(fn ($one, $key) => [
            'key' => $key, 'x' => $one[0], 'y' => $one[1], 'icon' => Icon::url($one[2]),
            'name' => __('game_share.companies.' . $key), 'short' => Hybrid::side(__('game_share.companies.' . $key), 'target'),
        ])->values()->all();
    }

    /** @return array<int, array{0: string, 1: string}> who buys from whom */
    public static function buys(): array
    {
        return self::BUYS;
    }

    /** Every piece of news in the student's language, ready for the page. */
    public static function all(): array
    {
        $all = [];
        foreach (self::NEWS as $key => $news) {
            $text = (array) __('game_share.items.' . $key);
            // in a hybrid class, the short version when there is one
            $say = fn (string $what) => Hybrid::on() ? $text[$what . '_hy'] ?? $text[$what] : $text[$what];
            $all[] = [
                'key' => $key, 'icon' => self::picture($news['icon']), 'name' => $text['name'], 'line' => $say('line'), 'ask' => $news['ask'],
                'moves' => collect(array_keys(self::COMPANIES))->mapWithKeys(fn ($company) => [$company => $news['moves'][$company] ?? 0])->all(),
                'why' => collect(array_keys(self::COMPANIES))->mapWithKeys(fn ($company) => [$company => $text['why'][$company] ?? __('game_share.why_same')])->all(),
                'notes' => (object) array_map(fn ($note) => Hybrid::side($note, 'target'), $text['notes'] ?? []),
                'lesson' => $say('lesson'), 'real' => $say('real'), 'sources' => self::SOURCES[$key],
            ];
        }

        return $all;
    }

    private static function picture(string $picture): ?string
    {
        return $picture[0] === '*' ? PlacePicture::url('holistonomy', substr($picture, 1)) : Icon::url($picture);
    }
}
