<?php

namespace App\Support;

use App\Models\ConsumerSurvey;
use App\Models\User;
use Illuminate\Support\Arr;

/**
 * "What do you give up?": opportunity cost (Daniel, 2026-12-29: «para coste de oportunidad, me gustaría hacer una tarea para
 * que lo entiendan [...] sus horas de trabajo son 40 más unas 5 horas de deberes [...] si dentro de esas horas no hace sus
 * tareas, juega a los videojuegos o ve una serie, ¿cuánto valen?»; and then: «debes guiarlo [...] para que el alumno aprenda
 * de forma autónoma, sin ayuda de ningún profesor»).
 *
 * So each idea comes in the same three steps: an example solved line by line, the same thing tried by the student - whoever
 * gets it wrong reads why and tries again -, and only then the next idea. The idea itself first, without money and with the
 * student's own plans (only the best option given up counts, not all of them); then with money (what one pays + what one
 * doesn't earn); then their own time, with their salary per hour; then real decisions with three questions that always
 * serve. What an hour of leisure is worth is said by the student, never by Zedville: there is no price for it, and resting
 * isn't worth nothing. The same hour on a Saturday, with the homework done, costs less: the cost is what one gives up.
 *
 * Here are the numbers; the texts are in lang/<locale>/game_cost.php, the page in
 * resources/views/education/holistonomy/cost.blade.php and the pictures in tools/pictures/scenes/cost.txt.
 * Nothing the student answers is kept: it stays on their screen.
 */
class Cost
{
    /** The parts of the activity, over the page, and the screens of each one. */
    public const STEPS = ['idea' => ['pick', 'name', 'check'], 'money' => ['nia', 'omar'], 'time' => ['hour', 'fun', 'worth', 'cost', 'sums', 'rest'], 'real' => ['shoes', 'piggy', 'study'], 'end' => ['card']];

    /** The three plans of the free afternoon, as in the signpost of the picture. */
    public const PLANS = ['cinema' => '🎬', 'match' => '⚽', 'guitar' => '🎸'];

    /** Nia's Saturday: the ticket, and what she would earn at the stall in the same three hours. */
    public const NIA = ['film' => 9, 'stall' => 30];

    /** Omar's concert: free, as long as two lessons of guitar. */
    public const OMAR = ['hours' => 2, 'rate' => 15];

    /** The hours of a week that the salary pays (Daniel: «40 más unas 5 horas de deberes o estudios en casa»). */
    public const WEEK = ['lessons' => 40, 'homework' => 5];

    /** What takes an hour of study away, what it can be worth at most on the bar, and what Max says (Daniel's own example). */
    public const FUN = ['phone' => '📱', 'series' => '📺', 'games' => '🎮'];
    public const MOST = 30;
    public const MAX = 3;

    /** The decisions of real life: the trainers next door and in the far shop, a thousand zeds at home, one more year of studies. */
    public const SHOES = ['near' => 60, 'far' => 52];
    public const PIGGY = ['cash' => 1000, 'rate' => .03];
    public const STUDY = ['fees' => 2000, 'wage' => 15000];

    /** Every question: its options, in order, and the right one. The far shop has three, the ones that always serve. */
    public const ASKS = [
        'check' => [['all', 'best', 'own'], 'best'],
        'omar' => [['none', 'one', 'two'], 'two'],
        'cost' => [['none', 'fun', 'study'], 'study'],
        'rest' => [['same', 'less'], 'less'],
        'shoes0' => [['far', 'save'], 'save'],
        'shoes1' => [['hour', 'none'], 'hour'],
        'shoes2' => [['far', 'near'], 'near'],
        'piggy' => [['none', 'interest', 'all'], 'interest'],
        'study' => [['fees', 'wage', 'both'], 'both'],
    ];

    /** The idea of the end, by level; a Junior and a Rookie have enough with the one of the whole activity. */
    private const IDEA = [3 => 'economic', 4 => 'kinds', 5 => 'kinds'];

    /** What an hour of the student is worth, to the nearest zed: with a round number the idea isn't lost among decimals. */
    public static function hour(User $user): int
    {
        return (int) round(ConsumerSurvey::salaryFor($user->id) / self::month());
    }

    /** The hours of a month. */
    public static function month(): int
    {
        return (int) round(array_sum(self::WEEK) * Hours::WEEKS);
    }

    /** The whole activity in the student's language, ready for the page. */
    public static function all(User $user, ?int $level): array
    {
        $picture = fn ($one) => ['src' => PlacePicture::url('holistonomy', "cost-$one"), 'alt' => __("game_cost.alt.$one")];
        // money at home and one more year of studies: from the Intermediate, which has the savings and is nearer to that choice
        $steps = self::STEPS;
        $steps['real'] = ($level ?? 3) >= 3 ? $steps['real'] : ['shoes'];

        return [
            'texts' => self::texts($user),
            'steps' => $steps,
            'plans' => array_keys(self::PLANS),
            'fun' => array_keys(self::FUN),
            'most' => self::MOST,
            'max' => self::MAX,
            'hour' => self::hour($user),
            'weeks' => Hours::WEEKS,
            'asks' => self::ASKS,
            'idea' => self::IDEA[$level ?? 3] ?? null,
            'sums' => ['film' => Money::short(self::NIA['film']), 'stall' => Money::short(self::NIA['stall']), 'both' => Money::short(array_sum(self::NIA))],
            'pictures' => ['start' => $picture('start'), 'stall' => $picture('stall'), 'work' => $picture('work'), 'rest' => $picture('rest')],
            'icons' => array_map([Icon::class, 'url'], self::PLANS + self::FUN + ['concert' => '🎵', 'lesson' => '🎸', 'pay' => '🎟️', 'miss' => '🍎', 'all' => '🧮', 'week' => '📅', 'month' => '🗓️', 'hour' => '⏰',
                'shoes' => '👟', 'piggy' => '🐷', 'study' => '🎓', 'pool' => '🏊', 'term' => '📌']),
        ];
    }

    /** Every text as a piece of the page (a hybrid class reads its two languages in it). What the page counts goes in as #name. */
    private static function texts(User $user): array
    {
        $values = function ($locale) use ($user) {
            $zeds = fn ($amount) => Money::short($amount, 'Ƶ', $locale);
            $salary = ConsumerSurvey::salaryFor($user->id);

            return [
                'film' => $zeds(self::NIA['film']), 'stall' => $zeds(self::NIA['stall']), 'both' => $zeds(array_sum(self::NIA)),
                'free' => $zeds(0), 'one' => $zeds(self::OMAR['rate']), 'two' => $zeds(self::OMAR['hours'] * self::OMAR['rate']), 'hours' => self::OMAR['hours'],
                'salary' => $zeds($salary), 'lessons' => self::WEEK['lessons'], 'homework' => self::WEEK['homework'], 'week' => array_sum(self::WEEK),
                'weeks' => Money::number(Hours::WEEKS, 2, $locale), 'month' => self::month(), 'exact' => $zeds(round($salary / self::month(), 2)), 'hour' => $zeds(self::hour($user)),
                'max' => $zeds(self::MAX), 'near' => $zeds(self::SHOES['near']), 'far' => $zeds(self::SHOES['far']), 'save' => $zeds(self::SHOES['near'] - self::SHOES['far']),
                'cash' => $zeds(self::PIGGY['cash']), 'rate' => Money::percent(self::PIGGY['rate'], $locale), 'interest' => $zeds(self::PIGGY['cash'] * self::PIGGY['rate']), 'then' => $zeds(self::PIGGY['cash'] * (1 + self::PIGGY['rate'])),
                'fees' => $zeds(self::STUDY['fees']), 'wage' => $zeds(self::STUDY['wage']), 'year' => $zeds(array_sum(self::STUDY)),
                'value' => ($locale === app()->getLocale() ? '#' : '#en:') . 'value', 'n' => ($locale === app()->getLocale() ? '#' : '#en:') . 'n',
            ];
        };

        return collect(Arr::dot(trans('game_cost', [], 'en')))->keys()->reject(fn ($key) => str_ends_with($key, '_hy') || str_starts_with($key, 'alt.'))
            ->mapWithKeys(fn ($key) => [$key => Hybrid::fragment(e(Hybrid::text("game_cost.$key", $values)))])->all();
    }
}
