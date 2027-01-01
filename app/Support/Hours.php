<?php

namespace App\Support;

use App\Models\ConsumerSurvey;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Arr;

/**
 * "What is your hour worth?" (Daniel, 2026-12-29: «Cuántas horas trabajas o estudias, esa es tu tarifa por hora [...]
 * estás por encima de las 40 horas por semana, cuán efectivas son esas horas, podrías mejorar tu efectividad y reducir
 * tus horas de estudio, esto se llama Approaches to learn»). The mayor pays the student a salary to learn, so learning
 * is a job with its hours: the student counts them, divides the month's salary by the month's hours, sees what the
 * things of Zedville's shops cost in hours, and then that the same time can give more: an experiment with two ways of
 * studying, the five approaches to learning of the IB and one habit to begin this week.
 *
 * Here are the numbers and their sources; the texts are in lang/<locale>/game_hours.php, the page in
 * resources/views/education/holistonomy/hours.blade.php and the pictures in tools/pictures/scenes/future.txt.
 * Nothing the student writes is kept: it stays on their screen.
 */
class Hours
{
    /**
     * What the hours of a week go to: [icon, the most one can put, days it is spread over]. Only learning, which is what the
     * salary pays: helping at home isn't counted (Daniel, 2026-12-29: «no hay que añadir las horas que ayuda a la familia, sí
     * los deberes o horas de estudio»).
     */
    public const KINDS = ['lessons' => ['🏫', 40, 5], 'study' => ['📝', 35, 7], 'extra' => ['🎹', 15, 5]];

    /** The hours of sleep the week's drawing begins with, every night. */
    public const SLEEP = 8;

    /** The weeks of a month (52 ÷ 12), as the page writes them. */
    public const WEEKS = 4.33;

    /** Things from the shops of Zedville and what they cost there; the shop's own price goes first. */
    public const THINGS = ['Bluetooth Headphones' => 50, 'Acoustic Guitar' => 80, 'Basic Bicycle' => 100, 'Quality Jacket' => 250, 'Only me Phone' => 800];

    /** Hours a week: a full-time job, what somebody of 15 studies on average, and where they study least and most. */
    public const WEEK = ['job' => 40, 'teens' => 44, 'least' => 36, 'most' => 58];

    /** What each one remembers of the text, out of a hundred: reading it twice, or reading it once and writing down what one remembers. */
    public const REMEMBER = ['now' => ['mei' => 81, 'ben' => 75], 'later' => ['mei' => 42, 'ben' => 56]];

    /** The five approaches to learning, with the two habits of each one in lang/<locale>/game_hours.php. */
    public const SKILLS = ['thinking' => '🧠', 'research' => '🔎', 'communication' => '💬', 'social' => '🤝', 'self' => '⏰'];

    /** What to do with the hours that are left. */
    public const FREE = ['sleep' => '😴', 'sport' => '⚽', 'new' => '🎸', 'friends' => '🎉'];

    /** How much more a salary is with one more year of studies, on average in the world. */
    public const YEAR = .09;

    /** The idea of the end, by level. */
    private const IDEA = [1 => 'cost', 2 => 'output', 3 => 'output', 4 => 'labour', 5 => 'labour'];

    /** Where the figures come from: the legal week, the hours at 15, the experiment and the year of studies. */
    public const SOURCES = [
        'job' => ['WageIndicator', 'https://wageindicator.org/work/labour-law/index/2024/2024-the-index-in-text-explanation/decent-working-hours'],
        'teens' => ['OECD, PISA 2015', 'https://www.oecd.org/en/publications/do-students-spend-enough-time-learning_744d881a-en.html'],
        'remember' => ['Roediger & Karpicke, 2006', 'https://pubmed.ncbi.nlm.nih.gov/16507066/'],
        'year' => ['World Bank', 'https://openknowledge.worldbank.org/entities/publication/604f36b2-3890-5fbe-929c-6576f29dd109'],
    ];

    /** The whole activity in the student's language, ready for the page. */
    public static function all(User $user, ?int $level): array
    {
        $picture = fn ($one) => ['src' => PlacePicture::url('holistonomy', "hours-$one"), 'alt' => __("game_hours.alt.$one")];

        return [
            'texts' => self::texts(),
            'salary' => ConsumerSurvey::salaryFor($user->id),
            'kinds' => self::KINDS,
            'sleep' => self::SLEEP,
            'weeks' => self::WEEKS,
            'things' => self::things(),
            'week' => self::WEEK,
            'remember' => self::REMEMBER,
            'skills' => array_keys(self::SKILLS),
            'year' => self::YEAR,
            'idea' => self::IDEA[$level] ?? 'output',
            'pictures' => ['start' => $picture('start'), 'two' => $picture('two'), 'free' => $picture('free')],
            'icons' => array_map([Icon::class, 'url'], self::SKILLS + self::FREE + array_map(fn ($kind) => $kind[0], self::KINDS) + ['price' => '🪙', 'change' => '🌱', 'mei' => '📖', 'ben' => '✍️', 'both' => '⚖️']),
        ];
    }

    /** The things of the shops, with the shop's picture and price. */
    private static function things(): array
    {
        $shop = Product::whereIn('product_name', array_keys(self::THINGS))->get()->keyBy('product_name');

        return collect(self::THINGS)->map(fn ($price, $name) => [
            'name' => Hybrid::fragment(e(ContentTranslations::get('products', $name))),
            'price' => (float) ($shop[$name]->price ?? $price),
            'image' => isset($shop[$name]) ? ProductImage::url($shop[$name]) : null,
        ])->values()->all();
    }

    /** Every text as a piece of the page (a hybrid class reads its two languages in it). What the page counts goes in as #name. */
    private static function texts(): array
    {
        // each language writes the numbers its own way
        $values = fn ($locale) => ['month_is' => ['weeks' => Money::number(self::WEEKS, 2, $locale)], 'finland' => ['least' => self::WEEK['least'], 'most' => self::WEEK['most']],
            'job_note' => ['job' => self::WEEK['job']], 'year' => ['more' => Money::percent(self::YEAR, $locale)]];
        $names = ['n', 'week', 'month', 'price', 'hour', 'time', 'study', 'less', 'more', 'skill', 'salary', 'then'];
        $counted = fn (string $locale) => array_combine($names, array_map(fn ($name) => ($locale === app()->getLocale() ? '#' : '#en:') . $name, $names));

        return collect(Arr::dot(trans('game_hours', [], 'en')))->keys()->reject(fn ($key) => str_ends_with($key, '_hy') || str_starts_with($key, 'alt.'))
            ->mapWithKeys(fn ($key) => [$key => Hybrid::fragment(e(Hybrid::text("game_hours.$key", fn ($locale) => ($values($locale)[$key] ?? []) + $counted($locale))))])->all();
    }
}
