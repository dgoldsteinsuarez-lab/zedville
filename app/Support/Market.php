<?php

namespace App\Support;

use App\Models\User;
use Carbon\Carbon;

/**
 * Zedville's market (Daniel, 2026-12-29: «crear a partir del nivel intermedio la opción de invertir [...] empresas modelo
 * muy simples de cada sector, con nombres claros, y crear ciclos de unos 2 o 3 meses en los que algo en la economía cambia
 * y por ello estas acciones»). Six invented companies, one for each sector, and gold. Every few months one piece of news
 * changes the economy: with growth or in a slump, with prices calm or rising. Each company feels it in its own way.
 *
 * Nobody has to run it: a price is worked out from the date, the same for everybody who goes at the same pace, so a price
 * that has been seen never changes. What follows from the news has a rule, but a rule that fails now and then, as agreed
 * in November («siguen unas reglas, pero solo con una probabilidad: lo que pasó antes no siempre se repite»): USUAL against
 * the story's own moves, right about eight times out of ten. The price knows the news before whoever reads it, so buying
 * what has just gone up isn't worth it; having spread the money before is what helps.
 *
 * Over the twelve stories the moves cancel out and each place grows what PLACES says: about 10 % a year with dividends for
 * whoever has a bit of each, more than the bank's savings accounts, with bad quarters and even a bad school year (2028-29).
 *
 * The student's side - buying, selling, dividends - is App\Services\Investments; the texts, lang/<locale>/invest.php.
 */
class Market
{
    /** Each place: [price at the end of 2026, what it pays its owners a year, what kind it is, what it grows a year, its emblem]. */
    public const PLACES = [
        'food' => [24.00, .03, 'value', .06, '🥖'],
        'energy' => [38.00, .045, 'value', .065, '⛽'],
        'bank' => [12.00, .04, 'value', .07, '🏦'],
        'tech' => [62.00, 0.0, 'growth', .13, '💻'],
        'health' => [45.00, .015, 'growth', .095, '💊'],
        'travel' => [18.00, 0.0, 'growth', .11, '✈️'],
        'gold' => [109.00, 0.0, 'refuge', .06, '🥇'],
    ];

    /** The four situations of the economy: [is it growing?, do prices rise fast?]. */
    public const SITUATIONS = [
        'calm' => [true, false],
        'hot' => [true, true],
        'stuck' => [false, true],
        'cold' => [false, false],
    ];

    /** What usually happens in each: 1 goes up, -1 goes down, 0 hardly notices. */
    public const USUAL = [
        'calm' => ['food' => 1, 'energy' => 0, 'bank' => 1, 'tech' => 1, 'health' => 1, 'travel' => 1, 'gold' => -1],
        'hot' => ['food' => 0, 'energy' => 1, 'bank' => 1, 'tech' => -1, 'health' => 0, 'travel' => 1, 'gold' => 0],
        'stuck' => ['food' => 0, 'energy' => 1, 'bank' => -1, 'tech' => -1, 'health' => 0, 'travel' => -1, 'gold' => 1],
        'cold' => ['food' => 1, 'energy' => -1, 'bank' => -1, 'tech' => -1, 'health' => 1, 'travel' => -1, 'gold' => 1],
    ];

    /** The news: [the situation it brings, how much each price moves in %, who pays no dividend that time]. */
    public const STORIES = [
        'invention' => ['calm', ['food' => 1, 'energy' => 3, 'bank' => 4, 'tech' => 14, 'health' => 4, 'travel' => 4, 'gold' => -5], []],
        'deal' => ['calm', ['food' => -3, 'energy' => 3, 'bank' => 7, 'tech' => 6, 'health' => 2, 'travel' => 9, 'gold' => -4], []],
        'rates' => ['calm', ['food' => 2, 'energy' => 1, 'bank' => -3, 'tech' => 10, 'health' => 3, 'travel' => 8, 'gold' => 6], []],
        'travel' => ['hot', ['food' => 1, 'energy' => 9, 'bank' => 5, 'tech' => -4, 'health' => 0, 'travel' => 15, 'gold' => -2], []],
        'cheque' => ['hot', ['food' => 3, 'energy' => 7, 'bank' => 6, 'tech' => 7, 'health' => 1, 'travel' => 8, 'gold' => -2], []],
        'boom' => ['hot', ['food' => -4, 'energy' => 16, 'bank' => 4, 'tech' => -2, 'health' => 1, 'travel' => -5, 'gold' => 7], []],
        'oil' => ['stuck', ['food' => -3, 'energy' => 21, 'bank' => -7, 'tech' => -9, 'health' => -1, 'travel' => -15, 'gold' => 10], []],
        'tariffs' => ['stuck', ['food' => -2, 'energy' => -6, 'bank' => -5, 'tech' => -11, 'health' => 3, 'travel' => -6, 'gold' => 5], []],
        'chips' => ['stuck', ['food' => 1, 'energy' => 4, 'bank' => -2, 'tech' => -8, 'health' => -3, 'travel' => -4, 'gold' => -3], []],
        'houses' => ['cold', ['food' => -4, 'energy' => -13, 'bank' => -24, 'tech' => -12, 'health' => -5, 'travel' => -14, 'gold' => 4], ['bank']],
        'virus' => ['cold', ['food' => 6, 'energy' => -19, 'bank' => -10, 'tech' => 9, 'health' => 8, 'travel' => -26, 'gold' => 6], ['bank']],
        'borders' => ['cold', ['food' => -3, 'energy' => -8, 'bank' => -6, 'tech' => -7, 'health' => 1, 'travel' => -8, 'gold' => 3], []],
    ];

    /**
     * How time goes: [months between two pieces of news, months of the economy each one lasts]. The Intermediate gets one a
     * quarter; the Advance one a month, which counts as three; the Advance Economist one a month, which counts as six
     * (config zedville.turn_months, the same as for the money saved).
     */
    public const PACES = ['quarter' => [3, 3], 'month' => [1, 3], 'half' => [1, 6]];

    /** The order of the news in the Intermediate: three years, from the first quarter of 2027. */
    public const QUARTERS = ['oil', 'deal', 'travel', 'virus', 'rates', 'cheque', 'tariffs', 'invention', 'houses', 'borders', 'chips', 'boom'];

    /** And month by month: all twelve every school year, from August to July, in another order each of five years (the first, 2026-27). */
    public const MONTHS = [
        ['invention', 'rates', 'tariffs', 'borders', 'boom', 'oil', 'deal', 'cheque', 'houses', 'virus', 'chips', 'travel'],
        ['chips', 'deal', 'virus', 'invention', 'cheque', 'borders', 'rates', 'boom', 'tariffs', 'houses', 'travel', 'oil'],
        ['rates', 'houses', 'travel', 'oil', 'invention', 'deal', 'chips', 'borders', 'cheque', 'tariffs', 'boom', 'virus'],
        ['deal', 'boom', 'virus', 'tariffs', 'rates', 'travel', 'houses', 'chips', 'invention', 'oil', 'borders', 'cheque'],
        ['oil', 'invention', 'cheque', 'houses', 'deal', 'virus', 'boom', 'rates', 'borders', 'travel', 'chips', 'tariffs'],
    ];

    /**
     * The day of the news the whole move is in the price, a fifth more or a fifth less; the difference goes in a few weeks.
     * So nobody knows whether what has just risen still has some way to go or has gone too far.
     */
    private const TOO_FAR = .2;
    private const SETTLES = 8;

    /** How much a price trembles from one day to the next, in %. */
    private const TREMBLE = ['food' => .6, 'energy' => 1.1, 'bank' => .9, 'tech' => 1.3, 'health' => .7, 'travel' => 1.3, 'gold' => .7];

    /** The day of the month the companies pay their dividends: in a quarter, that of its third month. */
    private const PAYDAY = ['quarter' => 1, 'month' => 15, 'half' => 15];

    private static array $starts = [];

    /** The pace of a student's market, by their level. */
    public static function pace(?User $user): string
    {
        return match (true) {
            Level::turnMonths($user) >= 6 => 'half',
            Level::turnMonths($user) >= 3 => 'month',
            default => 'quarter',
        };
    }

    /** The number of a piece of news: 0 is the one of the end of 2026, 1 the next, and so on (before, below zero). */
    public static function period(string $pace, ?Carbon $day = null): int
    {
        $day ??= Carbon::now();
        $months = ($day->year - 2026) * 12 + $day->month - 12;

        return $pace === 'quarter' ? (int) floor(($months + 2) / 3) : $months;
    }

    /** The first day of a piece of news. */
    public static function begins(string $pace, int $period): Carbon
    {
        $first = Carbon::create(2026, 12, 1)->startOfDay();

        return $pace === 'quarter' ? $first->subMonths(2)->addMonths(3 * $period) : $first->addMonths($period);
    }

    /** The day its companies pay their dividends. */
    public static function payday(string $pace, int $period): Carbon
    {
        return self::begins($pace, $period)->addMonths(self::PACES[$pace][0] - 1)->day(self::PAYDAY[$pace]);
    }

    /** The piece of news of a period: a key of STORIES. */
    public static function story(string $pace, int $period): string
    {
        if ($pace === 'quarter') {
            return self::QUARTERS[self::wrap($period - 1, 12)];
        }
        $months = $period + 4;   // since August 2026

        return self::MONTHS[self::wrap((int) floor($months / 12), count(self::MONTHS))][self::wrap($months, 12)];
    }

    public static function situation(string $story): string
    {
        return self::STORIES[$story][0];
    }

    /** What it does to each place, in %. */
    public static function moves(string $story): array
    {
        return self::STORIES[$story][1];
    }

    /** Whether a place did the opposite of what is usual in that situation: the times the rule fails. */
    public static function surprise(string $story, string $place): bool
    {
        $usual = self::USUAL[self::situation($story)][$place];

        return $usual !== 0 && $usual !== (self::moves($story)[$place] <=> 0);
    }

    /** A place's price on a day. */
    public static function price(string $place, string $pace, ?Carbon $day = null): float
    {
        $day ??= Carbon::now();
        $period = self::period($pace, $day);
        $begins = self::begins($pace, $period);
        $gone = $begins->diffInDays($day->copy()->startOfDay()) / $begins->diffInDays(self::begins($pace, $period + 1));

        $luck = self::TOO_FAR * ((crc32("news|$place|$pace|$period") % 2001) / 1000 - 1);
        $news = pow(self::news($pace, $period, $place), 1 + $luck * exp(-self::SETTLES * $gone));
        $grown = exp(self::drift($place, $pace) * self::PACES[$pace][1] * $gone);

        return round(self::start($place, $pace, $period) * $news * $grown * self::tremble($place, $pace, $period, $gone), 2);
    }

    /** What one share pays its owner in a period: a part of the price it began with. Gold and those who grow pay nothing. */
    public static function dividend(string $place, string $pace, int $period): float
    {
        if (in_array($place, self::STORIES[self::story($pace, $period)][2], true)) {
            return 0.0;
        }

        return round(self::start($place, $pace, $period) * self::PLACES[$place][1] * self::PACES[$pace][1] / 12, 4);
    }

    /** The price at the end of the period before: what a period's news finds. */
    public static function start(string $place, string $pace, int $period): float
    {
        return self::$starts["$pace|$place|$period"] ??= match (true) {
            $period === 1 => self::PLACES[$place][0],
            $period > 1 => self::start($place, $pace, $period - 1) * self::whole($place, $pace, $period - 1),
            default => self::start($place, $pace, $period + 1) / self::whole($place, $pace, $period),
        };
    }

    /** What a whole period does to a price: 1.05 is 5 % up. */
    public static function whole(string $place, string $pace, int $period): float
    {
        return self::news($pace, $period, $place) * exp(self::drift($place, $pace) * self::PACES[$pace][1]);
    }

    /** For tests: forget what was worked out. */
    public static function flush(): void
    {
        self::$starts = [];
    }

    private static function news(string $pace, int $period, string $place): float
    {
        return 1 + self::moves(self::story($pace, $period))[$place] / 100;
    }

    /** What a price gains on its own in a month of the economy, so that the twelve stories together leave it where PLACES says. */
    private static function drift(string $place, string $pace): float
    {
        $moves = array_sum(array_map(fn ($story) => log(1 + $story[1][$place] / 100), self::STORIES));

        return log(1 + self::PLACES[$place][3]) / 12 - $moves / (count(self::STORIES) * self::PACES[$pace][1]);
    }

    /** The small ups and downs of every day: none on the first day nor on the last. */
    private static function tremble(string $place, string $pace, int $period, float $gone): float
    {
        $seed = crc32("$place|$pace|$period");
        [$a, $b, $c] = [($seed % 628) / 100, (intdiv($seed, 628) % 628) / 100, (intdiv($seed, 394384) % 628) / 100];
        $wave = .5 * sin(2 * M_PI * 3 * $gone + $a) + .3 * sin(2 * M_PI * 7 * $gone + $b) + .2 * sin(2 * M_PI * 13 * $gone + $c);

        return 1 + self::TREMBLE[$place] / 100 * 2 * sin(M_PI * $gone) * $wave;
    }

    private static function wrap(int $number, int $around): int
    {
        return (($number % $around) + $around) % $around;
    }
}
