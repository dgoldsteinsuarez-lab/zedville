<?php

namespace App\Support;

use Illuminate\Support\Arr;

/**
 * "The bubble" (2026-12-29), the only place in Zedville with a cryptocurrency. Daniel asked if the investments should have
 * one («incluir oro, plata, petróleo, gas y zedcoin (cripto), ¿o es mala idea incluir cripto?») and said yes to this: not as
 * one more investment, but once, as an example of a bubble, and without Zedville's name on it, which would look like
 * advice to buy it.
 *
 * Everyone talks about Comet, a digital coin that does nothing and is only worth what someone else pays for it. With 100
 * pretend zeds the student buys, sells or waits, week after week, while friends, a singer who is paid to say it and a
 * stranger who «guarantees» double write to them - until it bursts, nobody knows when. Then: where the winners' money came
 * from, how to tell a promise from a good sign, and three times that it really happened.
 *
 * Here are the numbers and their sources; the texts are in lang/<locale>/game_bubble.php, the page in
 * resources/views/education/holistonomy/bubble.blade.php and the pictures in tools/pictures/scenes/invest.txt.
 */
class Bubble
{
    /** The pretend money one begins with, and what each purchase puts in. */
    public const MONEY = 100;
    public const STEP = 50;

    /** What a coin costs each week, and once the bubble has burst. */
    public const PRICES = [1, 1.5, 2.6, 4.5, 8, 14, 23];
    public const AFTER = .3;

    /**
     * After which week it may burst. The first time there is a good part of the story to see; playing again, it may be almost
     * any week: whoever sold in time finds out that it was luck.
     */
    public const BURSTS = ['first' => [5, 7], 'again' => [2, 7]];

    /** Who writes each week, one message a week: [name (none for the stranger), face]. */
    public const CHAT = [
        'new' => ['Zoe', '👩‍🦱'],
        'cousin' => ['Leo', '👱'],
        'singer' => ['Nova', '👩‍🎤'],
        'scam' => [null, '👤'],
        'loan' => ['Zoe', '👩‍🦱'],
        'different' => ['Leo', '👱'],
        'work' => ['Zoe', '👩‍🦱'],
    ];

    /** Of ten friends who bought, what each one won or lost: nothing comes in from outside, so it adds up to zero. */
    public const TEN = [400, 400, -100, -100, -100, -100, -100, -100, -100, -100];
    private const FACES = ['👩‍🦱', '👨', '🧕', '👴', '👱', '🧔', '👵', '👳', '👩', '🧑‍🦱'];

    /** Where the winners' money comes from: the possible answers; and what one reads about an investment, a warning or a good sign. */
    public const FROM = ['sales' => '🛒', 'later' => '🙋', 'bank' => '🏦'];
    public const SIGNS = ['sure' => 'bad', 'accounts' => 'good', 'hurry' => 'bad', 'famous' => 'bad', 'lose' => 'good'];

    /** The times it really happened. */
    public const PAST = ['sea' => [1720, '⛵'], 'web' => [2000, '💻'], 'coin' => [2022, '🪙']];

    /** The idea of the end, by level. */
    private const IDEA = [4 => 'fool', 5 => 'fool'];

    /** Where the figures come from. */
    public const SOURCES = [
        'sea' => ['Bloomberg', 'https://www.bloomberg.com/view/articles/2013-04-05/how-the-south-sea-bubble-created-u-k-s-modern-monarchy'],
        'web' => ['Phys.org', 'https://phys.org/news/2015-04-years-nasdaq-recoups-losses-dot-com.pdf'],
        'coin' => ['DefiLlama', 'https://wiki.defillama.com/wiki/The_Great_Depegging'],
        'bitcoin' => ['BIS', 'https://www.bis.org/publ/bisbull69.htm'],
        'famous' => ['SEC', 'https://www.sec.gov/news/press-release/2022-183'],
    ];

    /** The whole activity in the student's language, ready for the page. */
    public static function all(?int $level): array
    {
        $picture = fn ($one) => ['src' => PlacePicture::url('holistonomy', "bubble-$one"), 'alt' => __("game_bubble.alt.$one")];
        $icons = array_map(fn ($one) => $one[1], self::CHAT) + self::FROM + array_map(fn ($one) => $one[1], self::PAST);

        return [
            'texts' => self::texts(),
            'money' => self::MONEY,
            'step' => self::STEP,
            'prices' => self::PRICES,
            'after' => self::AFTER,
            'bursts' => self::BURSTS,
            'chat' => array_keys(self::CHAT),
            'names' => array_map(fn ($one) => $one[0], self::CHAT),
            'ten' => self::TEN,
            'faces' => array_map([Icon::class, 'url'], self::FACES),
            'signs' => self::SIGNS,
            'idea' => self::IDEA[$level] ?? 'fomo',
            'styles' => ['own' => Money::style(), 'en' => Money::style('en')],
            'pictures' => array_map($picture, ['start' => 'start', 'pop' => 'pop', 'who' => 'who', 'end' => 'end']),
            'icons' => array_map([Icon::class, 'url'], $icons),
        ];
    }

    /**
     * Every text as a piece of the page. What the page counts goes in as #name; in the English of a hybrid class, which
     * reads its two languages in it, as #en:name, because "Ƶ 1.50" is written there in English.
     */
    private static function texts(): array
    {
        $names = ['n', 'all', 'zeds', 'from', 'to', 'top', 'few', 'many'];
        $counted = fn (string $locale) => array_combine($names, array_map(fn ($name) => ($locale === app()->getLocale() ? '#' : '#en:') . $name, $names));

        return collect(Arr::dot(trans('game_bubble', [], 'en')))->keys()
            ->reject(fn ($key) => str_ends_with($key, '_hy') || str_starts_with($key, 'alt.'))
            ->mapWithKeys(fn ($key) => [$key => Hybrid::fragment(e(Hybrid::text("game_bubble.$key", $counted)))])->all();
    }
}
