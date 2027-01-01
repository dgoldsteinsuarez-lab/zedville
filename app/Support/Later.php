<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Support\Arr;

/**
 * "Now or later?" (Daniel, 2026-12-29: «Coste de gastar hoy ante el coste de gastar mañana, ahorrar e interés aporta más
 * que el gasto actual, pensar en el largo plazo frente al corto [...] no controlar su impulso de comprar algo,
 * satisfacción inmediata, frente a un ahorro que te permita viajar o ahorrar para tus estudios. Cómo afecta esto a la
 * economía, subsidiar ahora para ganar unas elecciones, cuando hay que pensar en invertir en otras cosas»).
 *
 * The same temptation twice. First the student's: two questions about 100 and 110 zeds, six offers that arrive on a
 * phone - each one with its trick, and what is left of it a week later -, and what a year of not falling for them pays.
 * Then a country's: four years of government with a hundred million each, a present for today or something that lasts,
 * an election at the end and the same country twenty years later. A rule, Norway's and the student's own, closes it.
 *
 * Here are the numbers and their sources; the texts are in lang/<locale>/game_later.php, the page in
 * resources/views/education/holistonomy/later.blade.php and the pictures in tools/pictures/scenes/future.txt.
 */
class Later
{
    /** The two questions of the start: the same prize for the same week, today and in a year's time. */
    public const ASK = ['less' => 100, 'more' => 110];

    /** The countries where a big study found that today weighs more. */
    public const COUNTRIES = 61;

    /**
     * What arrives on the phone, in this order: [price, its picture or the shop's thing, whether waiting saves it].
     * The two that are still wanted a week later are bought either way: waiting is not the same as never buying.
     */
    public const OFFERS = [
        'costume' => [15, '🦸', true],
        'glasses' => [100, 'Sunglasses', true],
        'pizza' => [14, '🍕', true],
        'shirt' => [50, 'Fashion t-shirt', true],
        'skate' => [50, 'Simple Skateboard', false],
        'concert' => [35, '🎤', false],
    ];

    /** The price the glasses say they had, and the payments the skateboard is offered in. */
    public const BEFORE = 180;
    public const PAYMENTS = 3;

    /** What a year of savings can pay for, one after the other: [picture, price]. */
    public const GOALS = ['trip' => ['✈️', 450], 'laptop' => ['💻', 400], 'course' => ['🎓', 1200]];

    /** What the bank's Money Market pays a year (App\Services\SavingsLedger), and the years one can look at. */
    public const RATE = .04;
    public const YEARS = 30;

    /** Every year a hundred million goes to one of the two: a present for today, or something that lasts. */
    public const TERM = [['fuel', 'school'], ['cheque', 'clinic'], ['party', 'bridge'], ['light', 'energy']];
    public const SPEND = ['fuel' => '⛽', 'school' => '🏫', 'cheque' => '💵', 'clinic' => '🏥', 'party' => '🎆', 'bridge' => '🌉', 'light' => '💡', 'energy' => '☀️'];

    /** Voters out of a hundred: how many begin with the student, what each choice adds, and what is left of it a year later. */
    public const VOTES = ['begin' => 48, 'gift' => 10, 'invest' => -3, 'left' => .5];

    /** The rules one can choose from. */
    public const RULES = ['wait' => '⏳', 'first' => '🐷', 'card' => '💳', 'goal' => '🎯'];

    /** Norway's rule: what it may spend of its fund in a year, and what the fund has for each inhabitant (3.8 million kroner at the end of 2025, 11.8 for a euro). */
    public const NORWAY = ['spends' => .03, 'has' => 320000];

    /** The idea of the end, by level. */
    private const IDEA = [1 => 'saving', 2 => 'bias', 3 => 'bias', 4 => 'capital', 5 => 'capital'];

    /** Where the figures come from: today weighs more, election years, what voters remember, what lasts gives, and Norway. */
    public const SOURCES = [
        'bias' => ['Ruggeri et al., 2022', 'https://pubmed.ncbi.nlm.nih.gov/35817934/'],
        'elections' => ['IMF', 'https://www.imf.org/en/blogs/articles/2024/04/17/why-our-world-needs-fiscal-restraint-in-biggest-ever-election-year'],
        'memory' => ['Healy & Lenz, 2014', 'https://ideas.repec.org/a/wly/amposc/v58y2014i1p31-47.html'],
        'lasts' => ['World Bank', 'https://www.worldbank.org/en/news/press-release/2019/06/19/42-trillion-can-be-saved-by-investing-in-more-resilient-infrastructure-new-world-bank-report-finds'],
        'norway' => ['Norskpetroleum', 'https://www.norskpetroleum.no/en/economy/management-of-revenues/'],
    ];

    /** The whole activity in the student's language, ready for the page. */
    public static function all(?int $level): array
    {
        $picture = fn ($one) => ['src' => PlacePicture::url('holistonomy', "later-$one"), 'alt' => __("game_later.alt.$one")];

        return [
            'texts' => self::texts(),
            'ask' => self::ASK,
            'offers' => self::offers(),
            'before' => self::BEFORE,
            'payments' => self::PAYMENTS,
            'goals' => array_map(fn ($goal) => $goal[1], self::GOALS),
            'pigs' => self::pigs(),
            'rate' => self::RATE,
            'years' => self::YEARS,
            'term' => self::TERM,
            'votes' => self::VOTES,
            'rules' => array_keys(self::RULES),
            'norway' => self::NORWAY,
            'idea' => self::IDEA[$level] ?? 'bias',
            'pictures' => ['start' => $picture('start'), 'vote' => $picture('vote'), 'bad' => $picture('bad'), 'good' => $picture('good')],
            'icons' => array_map([Icon::class, 'url'], self::SPEND + self::RULES + array_map(fn ($goal) => $goal[0], self::GOALS) + ['now' => '🍪', 'later' => '⏳']),
        ];
    }

    /** What arrives on the phone, with the shop's picture and price when it is one of its things. */
    private static function offers(): array
    {
        $shop = Product::whereIn('product_name', array_column(self::OFFERS, 1))->get()->keyBy('product_name');

        return collect(self::OFFERS)->map(fn ($offer, $key) => [
            'key' => $key,
            'price' => (float) ($shop[$offer[1]]->price ?? $offer[0]),
            'saves' => $offer[2],
            'image' => isset($shop[$offer[1]]) ? ProductImage::url($shop[$offer[1]]) : Icon::url($offer[1]),
        ])->values()->all();
    }

    /** The glass piggy banks, from empty to full: [how full, its picture]. */
    private static function pigs(): array
    {
        return array_map(fn ($full) => [$full, asset("images/piggy-banks/saved-$full.webp")], [0, 10, 20, 30, 40, 50, 60, 70, 80, 90, 100]);
    }

    /** Every text as a piece of the page (a hybrid class reads its two languages in it). What the page counts goes in as #name. */
    private static function texts(): array
    {
        // each language writes the numbers its own way
        $values = fn ($locale) => ['bias_world' => ['n' => self::COUNTRIES], 'grow_sub' => ['rate' => Money::percent(self::RATE, $locale)], 'norway' => ['spends' => Money::percent(self::NORWAY['spends'], $locale)]];
        $names = ['n', 'all', 'zeds', 'year', 'part', 'rest', 'votes'];
        $counted = fn (string $locale) => array_combine($names, array_map(fn ($name) => ($locale === app()->getLocale() ? '#' : '#en:') . $name, $names));

        return collect(Arr::dot(trans('game_later', [], 'en')))->keys()->reject(fn ($key) => str_ends_with($key, '_hy') || str_starts_with($key, 'alt.'))
            ->mapWithKeys(fn ($key) => [$key => Hybrid::fragment(e(Hybrid::text("game_later.$key", fn ($locale) => ($values($locale)[$key] ?? []) + $counted($locale))))])->all();
    }
}
