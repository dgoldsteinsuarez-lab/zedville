<?php

namespace App\Support;

/**
 * Holistonomy's 26 domino chains (Daniel, 2026-12-23: "the activity we did
 * about how the economy is connected together, for example, for the price of
 * gas, that affects fertilizer and so on"). Here are their order, their
 * pictures and the step after which each other ending can fall; what they say
 * is in lang/<locale>/holistonomy.php. A picture is an emoji (public/images/
 * icons) or, with a star, one of ours (public/images/holistonomy). The washing machines
 * came with his "añadir una subida de aduanas ... cómo afecta" (2026-12-25).
 */
class Dominoes
{
    private const CHAINS = [
        'food' => [
            'gas' => ['icon' => '🔥', 'falls' => ['🔥', '*fertiliser', '🚜', '🌽', '🥖'], 'also' => ['🥤', '🫘'], 'after' => [2, 3], 'stays' => '🍞'],
            'coffee' => ['icon' => '☕', 'falls' => ['❄️', '🌱', '📈', '☕', '🍵'], 'also' => ['🌍', '📦'], 'after' => [3, 4], 'stays' => '🎁'],
            'cocoa' => ['icon' => '🍫', 'falls' => ['🌧️', '🌳', '🏆', '🍫', '🤏'], 'also' => ['🍪', '🌱'], 'after' => [4, 3], 'stays' => '🎂'],
            'eggs' => ['icon' => '🥚', 'falls' => ['🦠', '🐔', '🪺', '🥚', '🧁'], 'also' => ['🚢', '🍗'], 'after' => [3, 4], 'stays' => '🍳'],
            'bees' => ['icon' => '🐝', 'falls' => ['🐝', '🌼', '🌳', '🍎', '🥛'], 'also' => ['🚚', '🍯'], 'after' => [2, 1], 'stays' => '🍇'],
        ],
        'energy' => [
            'oil' => ['icon' => '🛢️', 'falls' => ['🛢️', '⛽', '🚚', '🛒', '🏦'], 'also' => ['🚌', '✈️'], 'after' => [2, 2], 'stays' => '📦'],
            'suez' => ['icon' => '🚢', 'falls' => ['🚢', '⚓', '⏳', '🛋️', '🏷️'], 'also' => ['🏭', '💰'], 'after' => [4, 3], 'stays' => '🧸'],
            'rhine' => ['icon' => '🏞️', 'falls' => ['☀️', '🚢', '🛢️', '⛽', '🏭'], 'also' => ['🚆', '⚡'], 'after' => [3, 1], 'stays' => '🚤'],
            'lithium' => ['icon' => '🔋', 'falls' => ['⛏️', '📉', '🔋', '🚗', '⛽'], 'also' => ['🏘️', '🌙'], 'after' => [1, 3], 'stays' => '📈'],
            'heat' => ['icon' => '🌡️', 'falls' => ['☀️', '🥵', '⚡', '💡', '🏭'], 'also' => ['⚛️', '🍦'], 'after' => [3, 2], 'stays' => '🆓'],
        ],
        'tech' => [
            'chips' => ['icon' => '*chip', 'falls' => ['🏭', '*chip', '🚗', '🚙', '⏳'], 'also' => ['🎮', '🤖'], 'after' => [2, 2], 'stays' => '🚘'],
            'shares' => ['icon' => '📈', 'falls' => ['👋', '🤔', '📉', '💼', '🧓'], 'also' => ['📝', '💻'], 'after' => [1, 2], 'stays' => '🏆'],
            'ai' => ['icon' => '🤖', 'falls' => ['🤖', '💼', '🔍', '🎓', '✨'], 'also' => ['💬', '🔌'], 'after' => [1, 1], 'stays' => '😴'],
            'trainers' => ['icon' => '👟', 'falls' => ['🤩', '📱', '🛍️', '💸', '🏭'], 'also' => ['🎭', '🏷️'], 'after' => [4, 5], 'stays' => '🎁'],
            'cotton' => ['icon' => '*cotton', 'falls' => ['🏜️', '*cotton', '👕', '🧵', '🛢️'], 'also' => ['🧥', '🌱'], 'after' => [3, 2], 'stays' => '👖'],
        ],
        'money' => [
            'rates' => ['icon' => '🏦', 'falls' => ['🏦', '🏠', '🚗', '🏗️', '📉'], 'also' => ['🐷', '💪'], 'after' => [1, 1], 'stays' => '💸'],
            'zed' => ['icon' => '🪙', 'falls' => ['🪙', '📱', '🏷️', '🧳', '🏨'], 'also' => ['🚢', '✈️'], 'after' => [1, 1], 'stays' => '📲'],
            'sugar' => ['icon' => '🥤', 'falls' => ['🏛️', '🥤', '🛒', '🧪', '❤️'], 'also' => ['⚽', '💧'], 'after' => [1, 3], 'stays' => '🏷️'],
            'wage' => ['icon' => '🧾', 'falls' => ['⬆️', '💼', '🍽️', '🖥️', '🛍️'], 'also' => ['🏪', '😊'], 'after' => [2, 1], 'stays' => '✂️'],
            'wheat' => ['icon' => '🌾', 'falls' => ['🚧', '🌾', '📈', '🍝', '🍽️'], 'also' => ['🌍', '🏛️'], 'after' => [3, 4], 'stays' => '🍜'],
            'washers' => ['icon' => '🧺', 'falls' => ['🛃', '🏷️', '🏭', '👕', '💸'], 'also' => ['👷', '🏛️'], 'after' => [2, 1], 'stays' => '📉'],
        ],
        'mining' => [
            'copper' => ['icon' => '*copper', 'falls' => ['⚖️', '👷', '🚢', '📉', '🏦'], 'also' => ['🔥', '🏪'], 'after' => [1, 2], 'stays' => '💰'],
            'strike' => ['icon' => '✊', 'falls' => ['✊', '🛑', '📈', '🏔️', '💸'], 'also' => ['📦', '⛏️'], 'after' => [3, 3], 'stays' => '🚀'],
            'iron' => ['icon' => '🔩', 'falls' => ['🌊', '🚫', '🚢', '🔩', '🦘'], 'also' => ['🏭', '💵'], 'after' => [4, 1], 'stays' => '📉'],
            'ecar' => ['icon' => '🚗', 'falls' => ['🚗', '🔋', '🚀', '⛏️', '📉'], 'also' => ['🪫', '🔒'], 'after' => [3, 5], 'stays' => '🗑️'],
            'magnets' => ['icon' => '🧲', 'falls' => ['💎', '⏳', '🧲', '🛂', '🏭'], 'also' => ['📜', '🏗️'], 'after' => [2, 4], 'stays' => '🚚'],
        ],
    ];

    /** Every chain in the student's language, ready for the page. The reasons are left out for hybrid classes. */
    public static function all(bool $reasons = true): array
    {
        $chains = [];
        foreach (self::CHAINS as $group => $members) {
            foreach ($members as $key => $chain) {
                $text = (array) __('holistonomy.chains.' . $key);
                $domino = fn (array $line, string $picture) => ['text' => $line[0], 'why' => $reasons ? $line[1] : '', 'icon' => self::picture($picture)];
                $chains[] = [
                    'key' => $key,
                    'group' => $group,
                    'name' => $text['name'],
                    'when' => $text['when'],
                    'icon' => self::picture($chain['icon']),
                    'falls' => array_map($domino, $text['falls'], $chain['falls']),
                    'also' => array_map(fn ($line, $picture, $after) => $domino($line, $picture) + ['after' => $after], $text['also'], $chain['also'], $chain['after']),
                    'stays' => ['text' => $text['stays'], 'why' => '', 'icon' => self::picture($chain['stays'])],
                ];
            }
        }

        return $chains;
    }

    /** @return string[] */
    public static function keys(): array
    {
        return array_keys(array_merge(...array_values(self::CHAINS)));
    }

    public static function groups(): array
    {
        return array_keys(self::CHAINS);
    }

    private static function picture(string $picture): ?string
    {
        return str_starts_with($picture, '*') ? PlacePicture::url('holistonomy', substr($picture, 1)) : Icon::url($picture);
    }
}
