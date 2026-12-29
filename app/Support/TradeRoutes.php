<?php

namespace App\Support;

use Illuminate\Support\Arr;

/**
 * Holistonomy's trade routes. Daniel, 2026-12-25: «que deban elegir un elemento necesario, por ejemplo, en maquillaje,
 * el plástico, y que luego elijan en un mapa de dónde una empresa toma ese plástico, luego, ir conectando todas las
 * líneas en el mapa. Añadir el coste para producir ese factor solamente en un país (costes adicionales, tiempo
 * requerido)». Made again on 2026-12-29: «la fuente es muy pequeña, no es intuitiva, no se sabe muy bien qué hacer o
 * para qué. No hay aprendizaje y no entretiene por la confusión».
 *
 * A shop orders a product, says what it pays and by which day it wants it, and what is left is the student's. They buy
 * three parts, one question at a time: a country, its price and its days. The parts travel at once, so the slowest one
 * decides when the factory can begin. Then something happens in the world, the order travels over the map and one sees
 * what is left. At the end: what if a single country made all of it?
 *
 * Prices are approximate, in Ƶ (1 Ƶ ≈ 1 €) for the whole order. Where they come from (December 2026):
 *  - raw materials: World Bank Pink Sheet, May 2026 (cotton 1.90 $/kg, sugar 0.3-0.4 $/kg); cocoa 5.4 $/kg (Trading
 *    Economics, 9 Dec); hazelnut kernels 7.4 €/kg (Commodity Board, 7 Dec) and 17.9 $/kg after the frost (Expana,
 *    Sept 2025); carmine 90-180 $/kg (Tridge);
 *  - a spread's recipe: 13 % hazelnuts, 7.4 % cocoa (the label of the best known one); its oil and its jars are in the
 *    factory's price, like the rivets of the jeans and the camera of the phone;
 *  - Bangladeshi jeans leave the factory at some 7 $ a pair; a pair made in Oklahoma costs 66 $ (NBC News);
 *  - the phone is a mid-range one, scaled from TechInsights' and Counterpoint's teardowns; made only in the United
 *    States, 3.5 times as much (Wedbush, for the iPhone);
 *  - cocoa in a heated greenhouse: 30 times as much, Adam Smith's sum for wine made in Scotland.
 * Days at sea are the distance at 14 knots plus four days in port: it gives the 29 days Shanghai-Genoa and the 19
 * Santos-Genoa that forwarders quote.
 *
 * What each country is known for (lang/<locale>/game_routes.php, why.*): Peru grows 70-80 % of the world's cochineal
 * (Midagri) and Mexico already used it before the Spanish came (Harvard's museums); Ivory Coast has some 36 % of the
 * cocoa and Ecuador's is of fine flavour (ICCO); Brazil is the first exporter of sugar and of cotton (USDA); cotton is
 * Benin's main export; synthetic indigo comes from China and the plant's from Tamil Nadu (Al Jazeera); Oregon has
 * almost all the hazelnuts of the United States (OPB) and Piedmont's have a protected name.
 */
class TradeRoutes
{
    /** An order that comes late is paid this much less, and after so many days nobody wants it any more. */
    public const LESS = .2;
    public const PATIENCE = 14;

    /**
     * work: what the factory charges and its days. from: place => [price, days, how it travels].
     * event: the part it hits, wherever it is bought (from: null) or only in some places, and what one can do: `up` is
     * what the part costs more there; a choice adds money (`cost`), days before it leaves (`hold`) or on the way
     * (`add`), or changes the days (`days`) and the way it travels (`by`; 'here' = nothing has to travel). 'switch' is
     * worked out: the cheapest of the other places. A choice that nobody could know how it would end is a `bet`.
     */
    private const PRODUCTS = [
        'lipstick' => [
            'icon' => '💄', 'home' => 'IT', 'work' => [350, 5], 'pays' => 1200, 'in' => 40,
            'parts' => [
                'wax' => ['icon' => '🌴', 'from' => ['BR' => [3, 16, 'ship']]],
                'red' => ['icon' => '🐞', 'from' => ['PE' => [15, 24, 'ship'], 'MX' => [20, 21, 'ship'], 'ES' => [40, 4, 'truck']]],
                'tube' => ['icon' => '🧴', 'from' => ['CN' => [180, 30, 'ship'], 'TR' => [250, 8, 'truck'], 'DE' => [340, 3, 'truck']]],
            ],
            'event' => ['part' => 'tube', 'from' => ['CN'], 'picture' => 'suez', 'choices' => [
                'wait' => ['icon' => '🚢', 'add' => 12, 'around' => 'cape'], 'switch' => [], 'plane' => ['icon' => '✈️', 'cost' => 75, 'days' => 4, 'by' => 'plane'],
            ]],
            'alone' => ['parts' => ['wax' => 9, 'red' => 110, 'tube' => 320], 'work' => 350, 'days' => 120, 'ask' => 'time', 'guess' => ['days', 'months', 'years'], 'right' => 'months'],
            'idea' => [1 => 'chain', 4 => 'chain'],
        ],
        'spread' => [
            'icon' => '🌰', 'home' => 'CA', 'work' => [445, 4], 'pays' => 2000, 'in' => 23,
            'parts' => [
                'cocoa' => ['icon' => '🍫', 'from' => ['CI' => [190, 17, 'ship'], 'GH' => [195, 18, 'ship'], 'EC' => [215, 16, 'ship']]],
                'sugar' => ['icon' => '🍬', 'from' => ['BR' => [75, 20, 'ship'], 'MX' => [90, 10, 'truck']]],
                'nuts' => ['icon' => '🌰', 'from' => ['TR' => [385, 19, 'ship'], 'US' => [440, 5, 'truck'], 'IT' => [480, 16, 'ship']]],
            ],
            'event' => ['part' => 'nuts', 'from' => null, 'up' => ['TR' => 415, 'IT' => 250, 'US' => 250], 'picture' => 'frost', 'choices' => [
                'pay' => ['icon' => '💸'], 'switch' => [], 'fewer' => ['icon' => '🤏', 'cost' => -160, 'bet' => true],
            ]],
            'alone' => ['parts' => ['cocoa' => 5700, 'sugar' => 110, 'nuts' => 620], 'work' => 470, 'days' => 2190, 'ask' => 'money', 'guess' => [1500, 3000, 6900], 'right' => 6900],
            'idea' => [1 => 'special', 4 => 'absolute'],
        ],
        'jeans' => [
            'icon' => '👖', 'home' => 'BD', 'work' => [490, 20], 'pays' => 900, 'in' => 45,
            'parts' => [
                'cotton' => ['icon' => 'cotton', 'from' => ['BR' => [120, 31, 'ship'], 'BJ' => [124, 29, 'ship'], 'IN' => [128, 10, 'truck']]],
                'dye' => ['icon' => '🎨', 'from' => ['CN' => [4, 15, 'ship'], 'IN' => [40, 10, 'ship']]],
                'zip' => ['icon' => '🧷', 'from' => ['CN' => [12, 15, 'ship'], 'JP' => [30, 18, 'ship']]],
            ],
            'event' => ['part' => 'cotton', 'from' => ['IN'], 'picture' => 'cotton', 'choices' => [
                'wait' => ['icon' => '⏳', 'hold' => 8, 'bet' => true], 'switch' => [], 'recycled' => ['icon' => '♻️', 'cost' => 25, 'days' => 5, 'by' => 'here'],
            ]],
            'alone' => ['parts' => ['cotton' => 130, 'dye' => 40, 'zip' => 35], 'work' => 5440, 'days' => 150, 'ask' => 'money', 'guess' => [900, 2000, 5600], 'right' => 5600],
            'idea' => [1 => 'labour', 4 => 'comparative'],
        ],
        'phone' => [
            'icon' => '📱', 'home' => 'IN', 'work' => [63, 3], 'pays' => 350, 'in' => 5,
            'parts' => [
                'chip' => ['icon' => 'chip', 'from' => ['KR' => [85, 3, 'plane'], 'TW' => [95, 2, 'plane']]],
                'screen' => ['icon' => '📱', 'from' => ['CN' => [45, 3, 'plane'], 'KR' => [70, 2, 'plane']]],
                'magnets' => ['icon' => '🧲', 'from' => ['CN' => [1, 2, 'plane'], 'JP' => [3, 2, 'plane']]],
            ],
            'event' => ['part' => 'magnets', 'from' => ['CN'], 'picture' => 'magnet', 'choices' => [
                'wait' => ['icon' => '⏳', 'hold' => 45], 'switch' => [], 'design' => ['icon' => '📐', 'days' => 365, 'by' => 'here'],
            ]],
            'alone' => ['parts' => [], 'work' => 720, 'days' => 1140, 'ask' => 'money', 'guess' => [250, 400, 720], 'right' => 720],
            'idea' => [1 => 'neck', 4 => 'neck'],
        ],
    ];

    /** Where the real cases come from: product => [the one of the event, the one of "all in one country"]. */
    public const SOURCES = [
        'lipstick' => [['Port Economics, Management and Policy', 'https://porteconomicsmanagement.org/suez-canal-blockage-2021/'], ['The Marginalian', 'https://www.themarginalian.org/2011/09/28/the-toaster-project/']],
        'spread' => [['FreshPlaza', 'https://www.freshplaza.com/europe/article/9861922/turkey-sets-2026-27-hazelnut-floor-price-at-us-5-25-kg/'], ['Adam Smith, The Wealth of Nations (IV, 2)', 'https://www.gutenberg.org/ebooks/3300']],
        'jeans' => [['Business Standard', 'https://www.business-standard.com/article/economy-policy/bangladesh-criticises-india-s-cotton-export-ban-112030900085_1.html'], ['NBC News', 'https://www.nbcnews.com/business/consumer/made-in-usa-blue-jeans-expensive-rcna224495']],
        'phone' => [['CTV News', 'https://www.ctvnews.ca/business/article/ford-struggles-with-supply-of-rare-earth-magnets/'], ['CTV News', 'https://www.ctvnews.ca/world/trumps-tariffs/article/iphone-could-triple-in-price-to-us3500-if-theyre-made-in-the-us/']],
    ];

    /** The pictures of tools/pictures/scenes/routes.txt (public/images/holistonomy/routes-*). */
    private const PICTURES = ['call', 'full', 'late', 'suez', 'frost', 'cotton', 'magnet', 'alone_lipstick', 'alone_spread', 'alone_jeans', 'alone_phone'];

    private const ICONS = ['ship' => '🚢', 'truck' => '🚚', 'plane' => '✈️', 'here' => '♻️', 'factory' => '🏭', 'pays' => '💰', 'in' => '📅', 'flag' => '🚩', 'late' => '⏰'];

    /** @return string[] */
    public static function keys(): array
    {
        return array_keys(self::PRODUCTS);
    }

    /** The parts of a product and where each one can be bought: ['wax' => ['BR'], ...]. */
    public static function places(string $key): array
    {
        return array_map(fn ($part) => array_keys($part['from']), self::PRODUCTS[$key]['parts']);
    }

    /**
     * What an order comes to with its parts bought in these places (['wax' => 'BR', ...]) and, if the news hits one of
     * them, with what is done about it: its cost, the day it arrives, what the shop pays and what is left. The page
     * works out the same sums in its script.
     */
    public static function sum(string $key, array $places, ?string $choice = null): array
    {
        $one = self::PRODUCTS[$key];
        [$cost, $days] = [$one['work'][0], 0];
        foreach ($one['parts'] as $part => $about) {
            [$price, $takes] = $choice && $part === $one['event']['part'] ? self::after($key, $places[$part], $choice) : $about['from'][$places[$part]];
            $cost += $price;
            $days = max($days, $takes);
        }
        $days += $one['work'][1];
        $late = max(0, $days - $one['in']);
        $pays = (int) round($late > self::PATIENCE ? 0 : $one['pays'] * ($late ? 1 - self::LESS : 1));

        return ['cost' => $cost, 'days' => $days, 'late' => $late, 'pays' => $pays, 'earn' => $pays - $cost];
    }

    /** What can be done about the news when its part is bought there: nothing if it doesn't touch it. */
    public static function choices(string $key, string $place): array
    {
        return self::isHit($key, $place)
            ? array_values(array_filter(array_keys(self::PRODUCTS[$key]['event']['choices']), fn ($choice) => $choice !== 'switch' || self::elsewhere($key, $place)))
            : [];
    }

    /** The most that can be left, without counting what nobody could know. */
    public static function best(string $key): int
    {
        $one = self::PRODUCTS[$key];
        $left = [];
        foreach (Arr::crossJoin(...array_values(self::places($key))) as $some) {
            $places = array_combine(array_keys($one['parts']), $some);
            foreach (self::choices($key, $places[$one['event']['part']]) ?: [null] as $choice) {
                if (!($one['event']['choices'][$choice]['bet'] ?? false)) {
                    $left[] = self::sum($key, $places, $choice)['earn'];
                }
            }
        }

        return max($left);
    }

    /** What all of it would cost in one country alone. */
    public static function alone(string $key): int
    {
        return array_sum(self::PRODUCTS[$key]['alone']['parts']) + self::PRODUCTS[$key]['alone']['work'];
    }

    private static function isHit(string $key, string $place): bool
    {
        $from = self::PRODUCTS[$key]['event']['from'];

        return $from === null || in_array($place, $from, true);
    }

    /** The part that the news hits, after what is done about it: [price, days]. */
    private static function after(string $key, string $place, string $choice): array
    {
        $event = self::PRODUCTS[$key]['event'];
        $from = self::PRODUCTS[$key]['parts'][$event['part']]['from'];
        if ($choice === 'switch') {
            $other = self::elsewhere($key, $place);

            return [$from[$other][0] + ($event['up'][$other] ?? 0), $from[$other][1]];
        }
        $change = $event['choices'][$choice];

        return [$from[$place][0] + ($event['up'][$place] ?? 0) + ($change['cost'] ?? 0), ($change['days'] ?? $from[$place][1]) + ($change['add'] ?? 0) + ($change['hold'] ?? 0)];
    }

    /** The cheapest of the other places for the part the news hits; none if all of them are hit, or none is cheaper where the price has gone up everywhere. */
    private static function elsewhere(string $key, string $place): ?string
    {
        $event = self::PRODUCTS[$key]['event'];
        $prices = [];
        foreach (self::PRODUCTS[$key]['parts'][$event['part']]['from'] as $one => [$price]) {
            $prices[$one] = $price + ($event['up'][$one] ?? 0);
        }
        $others = array_diff_key($prices, [$place => true], array_flip($event['from'] ?? []));
        asort($others);
        $other = array_key_first($others);

        return $other === null || ($event['from'] === null && $others[$other] >= $prices[$place]) ? null : $other;
    }

    /** The whole game in the student's language, ready for the page. */
    public static function all(?int $level): array
    {
        return [
            'products' => array_combine(self::keys(), array_map(fn ($key) => self::product($key, $level), self::keys())),
            'less' => self::LESS,
            'patience' => self::PATIENCE,
            'texts' => self::texts(),
            'places' => (array) __('game_routes.places'),
            'pictures' => collect(self::PICTURES)->mapWithKeys(fn ($one) => [$one => ['src' => PlacePicture::url('holistonomy', "routes-$one"), 'alt' => __("game_routes.alt.$one")]])->all(),
            'icons' => array_map([Icon::class, 'url'], self::ICONS),
        ];
    }

    private static function product(string $key, ?int $level): array
    {
        $one = self::PRODUCTS[$key];
        $event = $one['event'];
        $parts = [];
        foreach ($one['parts'] as $part => $about) {
            $from = [];
            foreach ($about['from'] as $place => [$price, $days, $by]) {
                // what the news does to it there: whether it is hit, what it costs more and which place is left
                $news = $part === $event['part'] ? ['hit' => self::isHit($key, $place), 'up' => $event['up'][$place] ?? 0,
                    'other' => ($other = self::elsewhere($key, $place)) ? array_search($other, array_keys($about['from']), true) : null] : [];
                $from[] = ['place' => $place, 'price' => $price, 'days' => $days, 'by' => $by, 'pin' => TradeMap::pin($place, $part)] + $news + TradeMap::way($place, $part, $one['home'], $by);
            }
            $parts[] = ['key' => $part, 'icon' => Icon::url($about['icon']), 'from' => $from];
        }
        $choices = [];
        foreach ($event['choices'] as $choice => $change) {
            // around Africa, or by plane: its way changes too
            $way = array_intersect_key($change, ['around' => 1]) || ($change['by'] ?? '') === 'plane'
                ? TradeMap::way($event['from'][0], $event['part'], $one['home'], $change['by'] ?? 'ship', $change['around'] ?? '') : [];
            $choices[] = ['key' => $choice, 'icon' => isset($change['icon']) ? Icon::url($change['icon']) : null] + array_diff_key($change, ['around' => 1]) + $way;
        }

        return [
            'key' => $key, 'icon' => Icon::url($one['icon']), 'home' => $one['home'], 'pin' => TradeMap::pin($one['home'], 'home'),
            'pays' => $one['pays'], 'in' => $one['in'], 'work' => $one['work'], 'parts' => $parts, 'best' => self::best($key),
            'event' => ['part' => array_search($event['part'], array_keys($one['parts']), true), 'picture' => $event['picture'], 'choices' => $choices, 'source' => self::SOURCES[$key][0]],
            'alone' => ['cost' => self::alone($key), 'source' => self::SOURCES[$key][1]] + array_intersect_key($one['alone'], ['days' => 1, 'ask' => 1, 'guess' => 1, 'right' => 1]),
            'idea' => $one['idea'][($level ?? 1) >= 4 ? 4 : 1],
        ];
    }

    /**
     * Every text as a piece of the page. What the page counts goes in as #name; in the English of a hybrid class, which
     * reads its two languages in it, as #en:name, because an amount is written there in English.
     */
    private static function texts(): array
    {
        $names = ['n', 'all', 'zeds'];
        $values = fn (string $locale) => array_combine($names, array_map(fn ($name) => ($locale === app()->getLocale() ? '#' : '#en:') . $name, $names)) + [
            'thousand' => Money::number(1000, 0, $locale), 'hundred' => Money::number(100, 0, $locale), 'less' => Money::percent(self::LESS, $locale),
            'one' => Money::short(1, 'Ƶ', $locale), 'two' => Money::short(2, 'Ƶ', $locale), 'whole' => Money::short(self::PRODUCTS['phone']['pays'], 'Ƶ', $locale),
        ];

        return collect(Arr::dot(trans('game_routes', [], 'en')))->keys()
            ->reject(fn ($key) => str_ends_with($key, '_hy') || preg_match('/^(alt|places)\./', $key))
            ->mapWithKeys(fn ($key) => [$key => Hybrid::fragment(e(Hybrid::text("game_routes.$key", $values)))])->all();
    }
}
