<?php

namespace Tests\Feature;

use App\Services\Investments;
use App\Support\Market;
use App\Support\MarketNews;
use App\Support\PlacePicture;
use Carbon\Carbon;
use Tests\TestCase;

/**
 * Zedville's market (Daniel, 2026-12-29: «empresas modelo muy simples de cada sector [...] y crear ciclos de unos 2 o 3
 * meses en los que algo en la economía cambia y por ello estas acciones»). Its prices are worked out from the date, so the
 * ones students have seen must never change; its news follows a rule that fails now and then; in the long run each place
 * grows what it says; and every piece of news has its texts in the four languages, its picture and its source.
 */
class MarketTest extends TestCase
{
    private const LOCALES = ['en', 'es', 'fr', 'de'];

    protected function tearDown(): void
    {
        app()->setLocale('en');
        parent::tearDown();
    }

    /**
     * What students have seen and paid. If this fails, something in App\Support\Market has changed the past: what they own
     * would be worth something else from one day to the next. New stories or numbers need a way to begin on a date.
     */
    public function test_a_price_that_has_been_seen_never_changes(): void
    {
        foreach ([
            ['quarter', '2026-12-31', ['food' => 24, 'energy' => 38, 'bank' => 11.99, 'tech' => 62, 'health' => 44.99, 'travel' => 17.99, 'gold' => 108.99]],
            ['quarter', '2027-01-01', ['food' => 23.21, 'energy' => 47.56, 'bank' => 11.16, 'tech' => 56.07, 'health' => 44.58, 'travel' => 15.09, 'gold' => 120.22]],
            ['quarter', '2027-02-15', ['food' => 23.34, 'energy' => 47.12, 'bank' => 11.48, 'tech' => 56.91, 'health' => 45.12, 'travel' => 15.5, 'gold' => 118.72]],
            ['quarter', '2029-12-31', ['food' => 28.57, 'energy' => 45.91, 'bank' => 14.7, 'tech' => 89.36, 'health' => 59.08, 'travel' => 24.59, 'gold' => 129.85]],
            ['month', '2026-12-31', ['food' => 23.96, 'energy' => 38.07, 'bank' => 11.98, 'tech' => 61.92, 'health' => 45, 'travel' => 17.97, 'gold' => 109]],
            ['month', '2028-06-10', ['food' => 32.79, 'energy' => 41.52, 'bank' => 14.95, 'tech' => 107.28, 'health' => 64.21, 'travel' => 28.45, 'gold' => 124.62]],
            ['half', '2027-01-20', ['food' => 23.71, 'energy' => 46.07, 'bank' => 11.56, 'tech' => 60.36, 'health' => 45.26, 'travel' => 16.09, 'gold' => 121.36]],
        ] as [$pace, $day, $prices]) {
            foreach ($prices as $place => $price) {
                $this->assertEqualsWithDelta($price, Market::price($place, $pace, Carbon::parse($day)), .011, "$place, $pace, $day");
            }
        }
        // the hour doesn't matter, nor the order in which the days are asked for
        $this->assertSame(Market::price('tech', 'quarter', Carbon::parse('2027-05-03 08:00')), Market::price('tech', 'quarter', Carbon::parse('2027-05-03 23:59')));
        $before = Market::price('gold', 'month', Carbon::parse('2027-09-09'));
        Market::flush();
        Market::price('gold', 'month', Carbon::parse('2031-01-01'));
        $this->assertSame($before, Market::price('gold', 'month', Carbon::parse('2027-09-09')));
    }

    public function test_each_piece_of_news_comes_in_its_time(): void
    {
        $day = fn ($date) => Carbon::parse($date);
        $this->assertSame([0, 0, 1, 1, 2], array_map(fn ($date) => Market::period('quarter', $day($date)), ['2026-10-01', '2026-12-31', '2027-01-01', '2027-03-31', '2027-04-01']));
        $this->assertSame([-1, 0, 1, 13], array_map(fn ($date) => Market::period('month', $day($date)), ['2026-11-30', '2026-12-01', '2027-01-31', '2028-01-01']));
        $this->assertSame(['2026-10-01', '2027-01-01', '2027-04-01'], array_map(fn ($period) => Market::begins('quarter', $period)->toDateString(), [0, 1, 2]));
        // the dividends: the first day of the quarter's third month; every 15th for those who get a piece of news a month
        $this->assertSame(['2027-03-01', '2027-01-15', '2027-01-15'], array_map(fn ($pace) => Market::payday($pace, 1)->toDateString(), ['quarter', 'month', 'half']));
        $this->assertSame(['boom', 'oil', 'deal', 'boom', 'oil'], array_map(fn ($period) => Market::story('quarter', $period), [0, 1, 2, 12, 13]));

        // twelve stories, three for each situation; all of them every three years, and every school year in the Advance
        $all = array_keys(Market::STORIES);
        $this->assertSame([3, 3, 3, 3], array_values(array_count_values(array_map([Market::class, 'situation'], $all))));
        $this->assertEqualsCanonicalizing($all, Market::QUARTERS);
        foreach (Market::MONTHS as $year => $stories) {
            $this->assertEqualsCanonicalizing($all, $stories, "school year $year");
        }
        $this->assertSame(Market::MONTHS[0][0], Market::story('month', Market::period('month', $day('2026-08-15'))));
        $this->assertSame(Market::MONTHS[1][0], Market::story('month', Market::period('month', $day('2027-08-15'))));
        $this->assertCount(count(Market::MONTHS), array_unique(array_map(fn ($year) => implode(',', $year), Market::MONTHS)), 'another order each year');
    }

    public function test_the_rule_is_right_about_eight_times_out_of_ten(): void
    {
        $times = $right = 0;
        foreach (Market::STORIES as $story => [$situation, $moves, $unpaid]) {
            $this->assertSame(array_keys(Market::PLACES), array_keys($moves), $story);
            $this->assertSame([], array_diff($unpaid, array_keys(array_filter(Market::PLACES, fn ($place) => $place[1] > 0))), $story);
            foreach (Market::USUAL[$situation] as $place => $usual) {
                if ($usual) {
                    $times++;
                    $right += Market::surprise($story, $place) ? 0 : 1;
                }
            }
            // whoever has a bit of everything never loses as much as whoever has it all in the worst place
            $this->assertGreaterThan(min($moves), Investments::effect(MarketNews::EXAMPLE, $story), $story);
        }
        $this->assertEqualsWithDelta(.8, $right / $times, .05, "$right of $times");
    }

    public function test_in_three_years_each_place_grows_what_it_says(): void
    {
        foreach (Market::PLACES as $place => [, , $kind, $yearly]) {
            $grown = Market::price($place, 'quarter', Carbon::parse('2029-12-31')) / Market::price($place, 'quarter', Carbon::parse('2026-12-31'));
            $this->assertEqualsWithDelta((1 + $yearly) ** 3, $grown, .01, $place);
        }
        // with a bit of each, more than the 7 % of Zed Directo; and one school year of the three goes badly
        $basket = function (string $from, string $to) {
            $value = 0;
            foreach (MarketNews::EXAMPLE as $place => $zeds) {
                $value += $zeds / 100 * Market::price($place, 'quarter', Carbon::parse($to)) / Market::price($place, 'quarter', Carbon::parse($from));
            }

            return $value;
        };
        $this->assertGreaterThan(1.07 ** 3, $basket('2026-12-31', '2029-12-31'));
        $this->assertLessThan(1, $basket('2028-08-31', '2029-06-30'));
        // buying what has just gone up most isn't a trick that works: the day after, half of the times it goes on and half it goes back
        $goes = collect(range(1, 24))->map(function ($period) {
            $moves = Market::moves(Market::story('quarter', $period));
            $best = array_search(max($moves), $moves, true);
            $begins = Market::begins('quarter', $period);

            return Market::price($best, 'quarter', $begins->copy()->addWeeks(3)) <=> Market::price($best, 'quarter', $begins);
        });
        $this->assertGreaterThanOrEqual(8, $goes->filter(fn ($way) => $way > 0)->count());
        $this->assertGreaterThanOrEqual(8, $goes->filter(fn ($way) => $way < 0)->count());
    }

    public function test_every_piece_of_news_is_told_in_every_language_with_its_picture_and_its_source(): void
    {
        $this->assertSame(array_keys(Market::STORIES), array_keys(array_replace(array_flip(array_keys(Market::STORIES)), MarketNews::CURVES)));
        foreach (self::LOCALES as $locale) {
            foreach (Market::STORIES as $story => [$situation]) {
                $said = trans("invest.stories.$story", [], $locale);
                $this->assertIsArray($said, "$locale: $story");
                foreach (['title', 'lead', 'when', 'real'] as $one) {
                    $this->assertNotSame('', trim($said[$one] ?? ''), "$locale: $story.$one");
                }
                $this->assertSame(array_keys(Market::PLACES), array_keys($said['why']), "$locale: why each place feels $story");
                $this->assertNotNull(PlacePicture::url('invest', "news-$story"), "the picture of $story");
                $this->assertArrayHasKey($story, MarketNews::CURVES);
                foreach (MarketNews::SOURCES[$story] as [$name, $link]) {
                    $this->assertStringStartsWith('https://', $link, $story);
                }
                $this->assertNotSame("invest.situations.$situation", __("invest.situations.$situation", [], $locale));
            }
            foreach (Market::PLACES as $place => [, , $kind]) {
                foreach (["places.$place", "does.$place", "feels.$place", "kinds.$kind", "kind_says.$kind"] as $key) {
                    $this->assertNotSame("invest.$key", __("invest.$key", [], $locale), $locale);
                }
            }
            // a title fits in the bank's line, and a list of names has its «and»
            $this->assertLessThanOrEqual(60, max(array_map(fn ($story) => mb_strlen(__("invest.stories.$story.title", [], $locale)), array_keys(Market::STORIES))), $locale);
        }
        app()->setLocale('es');
        $this->assertSame(['Oro', 'Zed Energía y Oro', 'Zed Banca, Zed Tecnología y Zed Viajes'],
            [MarketNews::named(['gold']), MarketNews::named(['energy', 'gold']), MarketNews::named(['bank', 'tech', 'travel'])]);
        foreach (range(0, 10) as $eggs) {
            $this->assertNotNull(PlacePicture::url('invest', "basket-$eggs"));
        }
        // aggregate demand or supply moves the way the situation says
        $ways = ['calm' => ['as-right', 'ad-right'], 'hot' => ['ad-right'], 'stuck' => ['as-left'], 'cold' => ['ad-left']];
        foreach (MarketNews::CURVES as $story => $curve) {
            $this->assertContains($curve, $ways[Market::situation($story)], $story);
        }
    }

    public function test_it_asks_about_three_places_with_one_surprise_at_most(): void
    {
        foreach (Market::STORIES as $story => [, $moves]) {
            foreach ([3, 4, 5] as $level) {
                $asks = MarketNews::asks($story, $level);
                $this->assertCount(3, array_unique($asks), "$story, $level");
                $this->assertSame([], array_filter($asks, fn ($place) => $moves[$place] === 0), "$story, $level: a place that doesn’t move");
            }
            $this->assertLessThanOrEqual(1, count(array_filter(MarketNews::asks($story, 3), fn ($place) => Market::surprise($story, $place))), $story);
            $this->assertNotSame(MarketNews::asks($story, 3), MarketNews::asks($story, 4), "$story: the Advance is asked about others");
        }
    }
}
