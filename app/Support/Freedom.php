<?php

namespace App\Support;

use App\Models\User;
use App\Services\FinancialFreedom;
use Illuminate\Support\Arr;

/**
 * "Financial freedom" (Daniel, 2026-12-29: «Libertad financiera: número de meses que tienes ahorrados para poder vivir
 * sin ingresos, puedes hacer una tarea también sobre esto, pero esto se tendría que añadir al segundo año de tener esta
 * página, al final»).
 *
 * The number is savings ÷ what one spends in a month. Two neighbours show that it isn't who earns more; the student
 * chooses what they want their months for and builds a life they can pay with real prices; then come a pay rise, a video
 * that sells «freedom» from a jet that never flies and a boss who shouts. At the end, their own number in Zedville, which
 * the bank keeps showing them from then on (App\Services\FinancialFreedom).
 *
 * Here are the numbers and their sources; the texts are in lang/<locale>/game_freedom.php, the page in
 * resources/views/education/holistonomy/freedom.blade.php and the pictures in tools/pictures/scenes/future.txt.
 */
class Freedom
{
    /** The two neighbours who lose their job on the same day: what they earn, spend and have. */
    public const TWO = ['vera' => [4500, 4000, 12000], 'sam' => [1600, 1000, 6000]];

    /** What the months are for: [how many, the age to have them by, picture]. */
    public const GOALS = ['job' => [3, 26, '💼'], 'travel' => [6, 26, '🎒'], 'study' => [12, 27, '🎓'], 'business' => [24, 29, '🏪']];

    /** The life one begins with, and the pay rise of a year later. */
    public const AGE = 25;
    public const SALARY = 1800;
    public const RAISE = 200;

    /**
     * What each thing costs a month, from the dearest to the cheapest, as it is in Spain in 2026 (homes with power,
     * water and internet): rents from idealista and Fotocasa, bills from Selectra and the CNMC, the car with everything it
     * costs in a year from coches.com, food from the INE.
     */
    public const LIFE = [
        'home' => ['big' => [1300, '🏡'], 'small' => [930, '🏢'], 'room' => [480, '🛏️']],
        'move' => ['car' => [340, '🚗'], 'bus' => [40, '🚌'], 'bike' => [10, '🚲']],
        'food' => ['order' => [560, '🛵'], 'mixed' => [340, '🍝'], 'cook' => [220, '🍳']],
        'fun' => ['lots' => [450, '🛍️'], 'some' => [240, '🍿'], 'little' => [100, '⚽']],
    ];

    /** The course the video sells: what it costs a month and how many pay for it. */
    public const COURSE = ['price' => 150, 'pupils' => 1000];

    /** How long it takes to find a better job, and what whoever can't wait earns less. */
    public const SEARCH = 3;
    public const LESS = 200;

    /** When each thing comes, in months from the first salary: the rise, the course (from, until), the boss; and the end, at 30. */
    public const WHEN = ['raise' => 12, 'course' => [18, 30], 'boss' => 24, 'end' => 60];

    /** The pictures of what one can answer to each of the three. */
    private const ANSWERS = [
        'raise' => ['spend' => '🛋️', 'save' => '💰'],
        'guru' => ['join' => '🙋', 'pass' => '🙅'],
        'boss' => ['leave' => '🚪', 'look' => '🔎'],
    ];

    /** Of ten adults, how many could live three months without their salary (43% on average), and in how many countries it was asked. */
    public const WORLD = ['of_ten' => 4, 'countries' => 39];
    private const FACES = ['👩', '👨', '🧕', '👴', '👩‍🦱', '🧔', '👵', '👳', '👱', '🧑‍🦱'];

    /** The idea of the end, by level. */
    private const IDEA = [1 => 'fund', 2 => 'rate', 3 => 'rate', 4 => 'independence', 5 => 'independence'];

    /** What a year's savings have to earn for the interest to pay for everything. */
    public const RETURN = .04;

    /** Where the figures come from. */
    public const SOURCES = [
        'world' => ['OECD', 'https://www.oecd.org/en/publications/oecd-infe-2023-international-survey-of-adult-financial-literacy_56003a32-en.html'],
        'jet' => ['Hypebeast, 2020', 'https://hypebeast.com/2020/9/peerspace-social-media-influencers-fake-private-jet-room-rental-info'],
        'benefit' => ['ILO', 'https://www.ilo.org/resource/article/world-social-protection-report-2024-26-figures'],
    ];

    /** The whole activity in the student's language, ready for the page. */
    public static function all(User $user, ?int $level): array
    {
        $picture = fn ($one) => ['src' => PlacePicture::url('holistonomy', "freedom-$one"), 'alt' => __("game_freedom.alt.$one")];
        $icons = Arr::dot(array_map(fn ($options) => array_map(fn ($one) => $one[1], $options), self::LIFE) + self::ANSWERS)
            + array_map(fn ($goal) => $goal[2], self::GOALS);

        return [
            'texts' => self::texts(),
            'units' => self::units(),
            'two' => self::TWO,
            'goals' => array_map(fn ($goal) => ['months' => $goal[0], 'by' => $goal[1]], self::GOALS),
            'age' => self::AGE,
            'salary' => self::SALARY,
            'raise' => self::RAISE,
            'life' => array_map(fn ($options) => array_map(fn ($one) => $one[0], $options), self::LIFE),
            'course' => self::COURSE,
            'search' => self::SEARCH,
            'less' => self::LESS,
            'when' => self::WHEN,
            'world' => self::WORLD,
            'faces' => array_map([Icon::class, 'url'], self::FACES),
            'idea' => self::IDEA[$level] ?? 'rate',
            'mine' => FinancialFreedom::of($user->id),
            'style' => Money::style(),
            'pictures' => array_map($picture, ['start' => 'start', 'vera' => 'vera', 'sam' => 'sam', 'guru' => 'guru', 'boss' => 'boss', 'end' => 'end']),
            'icons' => array_map([Icon::class, 'url'], $icons),
        ];
    }

    /** What is counted in words, like "3 months" or "26 years and 1 month": in the student's language and in English. */
    private const UNITS = ['n_months', 'one_month', 'age', 'age_one', 'age_n'];

    private static function units(): array
    {
        $say = fn (?string $locale) => Hybrid::without(fn () => collect(self::UNITS)->mapWithKeys(fn ($key) => [$key => e(__("game_freedom.$key", ['n' => '#n', 'year' => '#year'], $locale))])->all());

        return ['own' => $say(null), 'en' => $say('en')];
    }

    /**
     * Every text as a piece of the page. What the page counts goes in as #name; in the English of a hybrid class, which
     * reads its two languages in it, as #en:name, because "3 months" is written there in English.
     */
    private static function texts(): array
    {
        $names = ['n', 'all', 'zeds', 'spend', 'save', 'age', 'months', 'part'];
        $counted = fn (string $locale) => array_combine($names, array_map(fn ($name) => ($locale === app()->getLocale() ? '#' : '#en:') . $name, $names));

        return collect(Arr::dot(trans('game_freedom', [], 'en')))->keys()
            ->reject(fn ($key) => str_ends_with($key, '_hy') || in_array($key, self::UNITS, true) || str_starts_with($key, 'alt.') || str_starts_with($key, 'bank.'))
            ->mapWithKeys(fn ($key) => [$key => Hybrid::fragment(e(Hybrid::text("game_freedom.$key", $counted)))])->all();
    }
}
