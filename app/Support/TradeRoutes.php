<?php

namespace App\Support;

/**
 * Holistonomy's trade routes (Daniel, 2026-12-25: «que deban elegir un elemento necesario, por ejemplo, en
 * maquillaje, el plástico, y que luego elijan en un mapa de dónde una empresa toma ese plástico, luego, ir
 * conectando todas las líneas en el mapa. Añadir el coste para producir ese factor solamente en un país (costes
 * adicionales, tiempo requerido)»). A product has parts; each part can come from two or three places, at a price
 * and in some days. Then: what it would cost to make all of it in one country, and an event that breaks a line.
 *
 * Prices are approximate, in Ƶ (1 Ƶ ≈ 1 €) for the product's lot. Where they come from (December 2026):
 *  - raw materials: World Bank Pink Sheet, May 2026 (palm oil 1.15 $/kg, cotton 1.90 $/kg, sugar 0.3-0.4 $/kg);
 *    cocoa 5.4 $/kg (Trading Economics, 9 Dec); hazelnut kernels 7.4 €/kg (Commodity Board, 7 Dec) and 17.9 $/kg
 *    after the frost (Expana, Sept 2025); carmine 90-180 $/kg (Tridge);
 *  - a spread's recipe: 13 % hazelnuts, 7.4 % cocoa (the label of the best known one);
 *  - Bangladeshi jeans leave the factory at some 7 $ a pair; a pair made in Oklahoma costs 66 $ (NBC News);
 *  - the phone is a mid-range one, scaled from TechInsights' and Counterpoint's teardowns; made only in the United
 *    States, 3.5 times as much (Wedbush, for the iPhone);
 *  - cocoa in a heated greenhouse: 30 times as much, Adam Smith's sum for wine made in Scotland.
 * Days at sea are the distance at 14 knots plus four days in port: it gives the 29 days Shanghai-Genoa and the 19
 * Santos-Genoa that forwarders quote. What each place says is in lang/<locale>/game_routes.php.
 */
class TradeRoutes
{
    /**
     * from: place => [price, days]. alone: place, and for each part [price, or null if it only makes sense as a whole].
     * event: the part it hits; `if` = the places it hits (null: wherever it comes from), `up` = what it adds to
     * the price there, choices = [more price, the part takes so many days more ('add') or in all ('set')]; 'switch'
     * is worked out from the other places.
     */
    private const PRODUCTS = [
        'lipstick' => [
            'icon' => '💄', 'lot' => 1000, 'home' => 'IT', 'work' => [350, 5], 'pays' => 1200, 'in' => 40,
            'parts' => [
                'oil' => ['icon' => '🌱', 'from' => ['IN' => [4, 18], 'BR' => [5, 20], 'CN' => [6, 30]]],
                'wax' => ['icon' => '🌴', 'from' => ['BR' => [3, 16]]],
                'red' => ['icon' => '🐞', 'from' => ['PE' => [15, 24], 'MX' => [20, 21], 'ES' => [40, 4]]],
                'tube' => ['icon' => '🧴', 'from' => ['CN' => [180, 30], 'TR' => [250, 8], 'DE' => [340, 3]]],
            ],
            'alone' => ['place' => 'IT', 'parts' => ['oil' => 12, 'wax' => 9, 'red' => 110, 'tube' => 320], 'work' => 350, 'guess' => [450, 800, 5000]],
            'event' => ['icon' => '🚢', 'parts' => ['oil', 'tube'], 'if' => ['IN', 'CN'], 'choices' => ['wait' => [0, 'add', 12], 'switch' => null, 'other' => [75, 'set', 4]]],
        ],
        'spread' => [
            'icon' => '🌰', 'lot' => 1000, 'home' => 'CA', 'work' => [350, 4], 'pays' => 2000, 'in' => 45,
            'parts' => [
                'nuts' => ['icon' => '🌰', 'from' => ['TR' => [385, 19], 'IT' => [480, 16], 'US' => [440, 5]]],
                'cocoa' => ['icon' => '🍫', 'from' => ['CI' => [190, 17], 'GH' => [195, 18], 'EC' => [215, 16]]],
                'palm' => ['icon' => '🌴', 'from' => ['MY' => [95, 34], 'CO' => [105, 12]]],
                'sugar' => ['icon' => '🍬', 'from' => ['BR' => [75, 20], 'MX' => [90, 10]]],
            ],
            'alone' => ['place' => 'CA', 'parts' => ['nuts' => 620, 'cocoa' => 5700, 'palm' => 120, 'sugar' => 110], 'work' => 350, 'guess' => [1200, 2500, 6900]],
            'event' => ['icon' => '❄️', 'parts' => ['nuts'], 'if' => null, 'up' => ['TR' => 415, 'IT' => 250, 'US' => 250], 'choices' => ['wait' => [0, 'add', 0], 'switch' => null, 'other' => [-160, 'add', 3]]],
        ],
        'jeans' => [
            'icon' => '👖', 'lot' => 100, 'home' => 'BD', 'work' => [480, 20], 'pays' => 900, 'in' => 55,
            'parts' => [
                'cotton' => ['icon' => '*cotton', 'from' => ['IN' => [128, 10], 'BR' => [120, 31], 'BJ' => [124, 29]]],
                'dye' => ['icon' => '🎨', 'from' => ['CN' => [4, 15], 'IN' => [40, 10]]],
                'zip' => ['icon' => '🧷', 'from' => ['CN' => [12, 15], 'JP' => [30, 18]]],
                'rivets' => ['icon' => '🔩', 'from' => ['CN' => [14, 15], 'TR' => [18, 20], 'DE' => [35, 30]]],
            ],
            'alone' => ['place' => 'US', 'parts' => ['cotton' => 130, 'dye' => 40, 'zip' => 35, 'rivets' => 40], 'work' => 5400, 'guess' => [700, 1500, 5600]],
            'event' => ['icon' => '🚫', 'parts' => ['cotton'], 'if' => ['IN'], 'choices' => ['wait' => [0, 'add', 8], 'switch' => null, 'other' => [25, 'set', 5]]],
        ],
        'phone' => [
            'icon' => '📱', 'lot' => 1, 'home' => 'IN', 'work' => [18, 3], 'pays' => 350, 'in' => 8,
            'parts' => [
                'chip' => ['icon' => '*chip', 'from' => ['TW' => [95, 2], 'KR' => [85, 3]]],
                'screen' => ['icon' => '📱', 'from' => ['KR' => [70, 2], 'CN' => [45, 3]]],
                'camera' => ['icon' => '📷', 'from' => ['JP' => [45, 2], 'KR' => [35, 2]]],
                'magnets' => ['icon' => '🧲', 'from' => ['CN' => [1, 2], 'JP' => [3, 2]]],
            ],
            'alone' => ['place' => 'US', 'parts' => ['chip' => null, 'screen' => null, 'camera' => null, 'magnets' => null], 'work' => 720, 'guess' => [200, 300, 720]],
            'event' => ['icon' => '🧲', 'parts' => ['magnets'], 'if' => ['CN'], 'choices' => ['wait' => [0, 'add', 45], 'switch' => null, 'other' => [0, 'add', 365]]],
        ],
    ];

    /** Where the real cases come from: product => [the one of "all in one country", the one of the event]. */
    private const SOURCES = [
        'lipstick' => [['The Marginalian', 'https://www.themarginalian.org/2011/09/28/the-toaster-project/'], ['Port Economics, Management and Policy', 'https://porteconomicsmanagement.org/suez-canal-blockage-2021/']],
        'spread' => [['Adam Smith, The Wealth of Nations (IV, 2)', 'https://www.gutenberg.org/ebooks/3300'], ['FreshPlaza', 'https://www.freshplaza.com/europe/article/9861922/turkey-sets-2026-27-hazelnut-floor-price-at-us-5-25-kg/']],
        'jeans' => [['NBC News', 'https://www.nbcnews.com/business/consumer/made-in-usa-blue-jeans-expensive-rcna224495'], ['Business Standard', 'https://www.business-standard.com/article/economy-policy/bangladesh-criticises-india-s-cotton-export-ban-112030900085_1.html']],
        'phone' => [['CTV News', 'https://www.ctvnews.ca/world/trumps-tariffs/article/iphone-could-triple-in-price-to-us3500-if-theyre-made-in-the-us/'], ['CTV News', 'https://www.ctvnews.ca/business/article/ford-struggles-with-supply-of-rare-earth-magnets/']],
    ];

    /** @return string[] */
    public static function keys(): array
    {
        return array_keys(self::PRODUCTS);
    }

    /** Every product in the student's language, ready for the page. What explains is left out for hybrid classes. */
    public static function all(bool $explain = true): array
    {
        $all = [];
        foreach (self::PRODUCTS as $key => $product) {
            $text = (array) __('game_routes.products.' . $key);
            $why = fn (string $line) => $explain ? $line : '';
            $parts = [];
            foreach ($product['parts'] as $part => $data) {
                [$name, $about, $time, $how] = $text['parts'][$part];
                $from = [];
                foreach ($data['from'] as $place => [$price, $days]) {
                    $from[] = ['place' => $place, 'price' => $price, 'days' => $days, 'up' => $product['event']['up'][$place] ?? 0,
                        'hit' => in_array($part, $product['event']['parts'], true) && in_array($place, $product['event']['if'] ?? [$place], true)];
                }
                $parts[] = ['key' => $part, 'name' => $name, 'about' => $why($about), 'icon' => self::picture($data['icon']), 'from' => $from,
                    'alone' => ['price' => $product['alone']['parts'][$part], 'time' => $time, 'how' => $why($how)]];
            }
            $all[] = [
                'key' => $key, 'name' => $text['name'], 'lot' => $text['lot'], 'icon' => self::picture($product['icon']),
                'home' => $product['home'], 'work' => $product['work'][0], 'workDays' => $product['work'][1], 'workAbout' => $text['work'],
                'pays' => $product['pays'], 'in' => $product['in'], 'parts' => $parts,
                'alone' => ['place' => $product['alone']['place'], 'work' => $product['alone']['work'], 'guess' => $product['alone']['guess'], 'workAbout' => $text['alone_work'], 'ask' => $text['alone_q'], 'only' => $text['alone_only'],
                    'total' => array_sum($product['alone']['parts']) + $product['alone']['work'], 'time' => $text['alone_time'], 'real' => $text['alone_real'], 'source' => self::SOURCES[$key][0]],
                'event' => ['icon' => self::picture($product['event']['icon']), 'title' => $text['event'], 'text' => $text['event_text'], 'safe' => $text['event_safe'],
                    'choices' => collect($product['event']['choices'])->map(fn ($change, $choice) => ['key' => $choice, 'change' => $change,
                        'name' => $text['choices'][$choice][0], 'then' => $text['choices'][$choice][1]])->values()->all(),
                    'real' => $text['event_real'], 'source' => self::SOURCES[$key][1]],
                'lesson' => $text['lesson'],
            ];
        }

        return $all;
    }

    private static function picture(string $picture): ?string
    {
        return str_starts_with($picture, '*') ? PlacePicture::url('holistonomy', substr($picture, 1)) : Icon::url($picture);
    }
}
