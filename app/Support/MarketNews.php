<?php

namespace App\Support;

use App\Models\User;
use App\Services\FinancialFreedom;
use App\Services\Investments;
use Carbon\Carbon;

/**
 * The two activities about investing (App\Support\Learning 'invest-start' and 'invest-news'), in the bank's «Invest» tab.
 *
 * «Your first investment»: what a share is, the two ways of earning with one, a company that grows and one that shares out,
 * why the money goes to several places - «don't put all your eggs in one basket» -, what has to be saved first; and the
 * student's first hundred practice zeds in the market.
 *
 * «Market news», another one every quarter or every month (App\Support\Market): what has happened, whose shares go up and
 * down because of it - and who does the opposite of what is usual -, what it has done to the student's own money, and when
 * it really happened. The Advance also says what kind of moment it is for the economy, and the Advance Economist which
 * curve moves and what a central bank does.
 *
 * The texts are in lang/<locale>/invest.php; the pages, in resources/views/bank/invest.
 */
class MarketNews
{
    /** Where each real case comes from. */
    public const SOURCES = [
        'invention' => [['Federal Reserve Bank of New York', 'https://www.newyorkfed.org/medialibrary/media/research/current_issues/ci7-6.pdf']],
        'deal' => [['CEPR', 'https://cepr.org/article/price-effects-trade']],
        'rates' => [['Nasdaq', 'https://www.nasdaq.com/articles/2019-review-and-outlook-2020-01-07']],
        'travel' => [['Marketplace', 'https://marketplace.org/2022/10/13/up-up-and-away-airfare-ascends-43-in-a-year']],
        'cheque' => [['AP', 'https://spokesman.com/stories/2022/jan/12/explainer-why-us-inflation-is-so-high']],
        'boom' => [['Bank of England', 'https://www.bankofengland.co.uk/-/media/boe/files/quarterly-bulletin/2009/what-can-be-said-about-the-rise-and-fall-in-oil-prices.pdf']],
        'oil' => [['Federal Reserve History', 'https://www.federalreservehistory.org/essays/oil-shock-of-1973-74']],
        'tariffs' => [['Novel Investor (S&P 500)', 'https://novelinvestor.com/sector-performance/']],
        'chips' => [['AlixPartners', 'https://alixpartners.com/newsroom/press-release-shortages-related-to-semiconductors-to-cost-the-auto-industry-210-billion-in-revenues-this-year-says-new-alixpartners-forecast'], ['World Gold Council', 'https://www.gold.org/goldhub/research/gold-demand-trends/gold-demand-trends-full-year-2021']],
        'houses' => [['The Motley Fool', 'https://www.fool.com/investing/2018/01/28/5-things-that-stick-out-over-the-last-10-years-in.aspx']],
        'virus' => [['Novel Investor (S&P 500)', 'https://novelinvestor.com/sector-performance/'], ['EIA', 'https://www.eia.gov/todayinenergy/detail.php?id=43495']],
        'borders' => [['Office of the Historian', 'https://history.state.gov/milestones/1921-1936/protectionism']],
    ];

    /** The curve each piece of news moves: aggregate demand or supply, to the right or to the left. */
    public const CURVES = [
        'invention' => 'as-right', 'deal' => 'as-right', 'rates' => 'ad-right',
        'travel' => 'ad-right', 'cheque' => 'ad-right', 'boom' => 'ad-right',
        'oil' => 'as-left', 'tariffs' => 'as-left', 'chips' => 'as-left',
        'houses' => 'ad-left', 'virus' => 'ad-left', 'borders' => 'ad-left',
    ];

    /** A hundred zeds with a bit of each, for whoever has nothing yet. */
    public const EXAMPLE = ['food' => 20, 'energy' => 10, 'bank' => 10, 'tech' => 20, 'health' => 20, 'travel' => 10, 'gold' => 10];

    /** «Your first investment»: the price a share is bought at in the example, the one it is sold at and a lower one. */
    public const EARN = ['buy' => 24, 'sell' => 27, 'low' => 21];

    /** Its hundred zeds, all in one place or an even part in five, when a virus empties the streets. */
    public const BASKETS = ['story' => 'virus', 'one' => ['travel' => 100], 'many' => ['food' => 20, 'tech' => 20, 'health' => 20, 'bank' => 20, 'travel' => 20]];

    /** The piece of news a student has now. */
    public static function now(User $user, ?Carbon $day = null): object
    {
        $pace = Market::pace($user);
        $period = Market::period($pace, $day);
        $story = Market::story($pace, $period);

        return (object) [
            'pace' => $pace,
            'period' => $period,
            'story' => $story,
            'situation' => Market::situation($story),
            'begins' => Market::begins($pace, $period),
            'next' => Market::begins($pace, $period + 1),
            'payday' => Market::payday($pace, $period),
            'piece' => $pace . '-' . $period,
            'picture' => PlacePicture::url('invest', 'news-' . $story),
        ];
    }

    /**
     * The three places it asks about: whoever moves most each way and one more, a surprise where there is one - but only one.
     * The Advance and the Advance Economist, who may have met the news in another year, get others.
     *
     * @return string[]
     */
    public static function asks(string $story, int $level): array
    {
        $moves = Market::moves($story);
        $size = $moves;
        uasort($size, fn ($a, $b) => abs($b) <=> abs($a));
        $first = [array_search(max($moves), $moves, true), array_search(min($moves), $moves, true)];
        $surprises = fn ($some) => array_filter($some, fn ($place) => Market::surprise($story, $place));
        $rest = array_values(array_diff(array_keys($size), $first));
        $pick = $surprises($first) ? array_diff($rest, $surprises($rest)) : ($surprises($rest) ?: $rest);
        $first[] = reset($pick);
        if ($level >= Level::ADVANCE) {
            $others = array_values(array_filter(array_diff($rest, $first), fn ($place) => abs($moves[$place]) >= 2));
            $first = count($others) >= 3 ? array_slice($others, 0, 3) : array_merge($others, array_slice($first, 0, 3 - count($others)));
        }
        // in the market's own order, so their place says nothing
        return array_values(array_intersect(array_keys(Market::PLACES), $first));
    }

    /** The places that usually go up in a situation, or down (-1). */
    public static function usually(string $situation, int $way): array
    {
        return array_keys(array_filter(Market::USUAL[$situation], fn ($usual) => $usual === $way));
    }

    /** A place's name inside a text, in each of the languages of whoever reads two (App\Support\HybridTranslator). */
    public static function place(string $place): \Closure
    {
        return fn (string $locale) => __("invest.places.$place", [], $locale);
    }

    /** «Zed Energía y Oro», «Zed Banca, Zed Tecnología y Zed Viajes». */
    public static function named(array $places, ?string $locale = null): string
    {
        $names = array_map(fn ($place) => __("invest.places.$place", [], $locale), array_values($places));
        $last = array_pop($names);

        return $names ? __('invest.news.and', ['a' => implode(', ', $names), 'b' => $last], $locale) : (string) $last;
    }

    /** All the page of the news needs. */
    public static function all(User $user): array
    {
        $now = self::now($user);
        $level = Level::order($user);
        $moves = Market::moves($now->story);
        $own = Investments::own($user);
        [$best, $worst] = [array_search(max($moves), $moves, true), array_search(min($moves), $moves, true)];

        return [
            'now' => $now,
            'level' => $level,
            'asks' => self::asks($now->story, $level),
            'moves' => $moves,
            'surprises' => array_values(array_filter(array_keys($moves), fn ($place) => Market::surprise($now->story, $place))),
            'curve' => self::CURVES[$now->story],
            'sources' => self::SOURCES[$now->story],
            'own' => (bool) $own,
            'effect' => Investments::effect($own ?: self::EXAMPLE, $now->story),
            'best' => $best,
            'worst' => $worst,
        ];
    }

    /** All «Your first investment» needs. */
    public static function start(User $user): array
    {
        $pace = Market::pace($user);
        $room = Investments::room($user);
        $day = Carbon::now();
        $dividend = fn ($place) => round(Market::price($place, $pace, $day) * Market::PLACES[$place][1], 2);
        $practice = Investments::portfolio($user, true);
        $whole = Investments::pretend($practice);

        return [
            'pace' => $pace,
            'price' => Market::price('food', $pace, $day),
            'dividend' => $dividend('food'),
            'room' => $room,
            'have' => min($room['savings'], $room['month']),
            'offered' => Investments::offered($user),
            'whole' => $whole,
            'zeds' => self::zeds($practice, $whole),
            'one' => Investments::effect(self::BASKETS['one'], self::BASKETS['story']),
            'many' => Investments::effect(self::BASKETS['many'], self::BASKETS['story']),
        ];
    }

    /** What there is in each place, in whole zeds that add up to this. */
    public static function zeds(array $portfolio, int $whole): array
    {
        return Investments::parts(array_map(fn ($one) => $one['value'], $portfolio['places']), $whole);
    }

    /** A % inside a text, in each of the languages of whoever reads two (App\Support\HybridTranslator). */
    public static function percent(int $share): \Closure
    {
        return fn (string $locale) => Money::percent($share / 100, $locale);
    }

    /** The practice's hundred zeds after what has happened to it: 74, 97. */
    public static function left(float $effect): float
    {
        return round(Investments::PRACTICE * (1 + $effect / 100));
    }
}
