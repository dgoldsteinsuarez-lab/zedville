<?php

namespace Tests\Feature;

use App\Models\LearningProgress;
use App\Models\SchoolClass;
use App\Models\User;
use App\Support\Learning;
use App\Support\Mine;
use App\Support\Patents;
use App\Support\Shares;
use App\Support\Tariffs;
use App\Support\TradeRoutes;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The Holistonomy games Daniel asked for on 2026-12-25: behind a share, the patent and from the mine to the brand -
 * besides the routes and the tariff, whose own rules are in LearningActivitiesTest. Every text there is in the four
 * languages, and the rules that make each one a game: something goes up and something goes down, a price has a good
 * side and a bad one, and a country is never left without anything to decide.
 */
class HolistonomyGamesTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        app()->setLocale('en');
        parent::tearDown();
    }

    private function student(array $class = []): User
    {
        $class = SchoolClass::create($class + ['sid' => '1', 'name' => '8A']);

        return User::factory()->create(['role' => 4, 'sid' => '1', 'grade' => $class->id]);
    }

    /** Every text of a game, by where it is. */
    private function texts($data): array
    {
        $all = [];
        $data = json_decode(json_encode($data), true);
        array_walk_recursive($data, function ($value, $key) use (&$all) {
            if (is_string($value)) {
                $all[] = [$key, $value];
            }
        });

        return $all;
    }

    public function test_every_text_of_the_games_is_there_in_every_language(): void
    {
        $games = [
            'routes' => fn () => TradeRoutes::all(1), 'tariff' => fn () => Tariffs::all(), 'share' => fn () => [Shares::all(), Shares::companies()],
            'patent' => fn () => Patents::all(), 'mine' => fn () => Mine::all(),
        ];
        foreach ($games as $name => $game) {
            $english = null;
            foreach (['en', 'es', 'fr', 'de'] as $locale) {
                app()->setLocale($locale);
                $texts = $this->texts($game());
                $this->assertNotEmpty($texts, "$name $locale");
                foreach ($texts as [$key, $text]) {
                    // these two say nothing when there is nothing to say: a route the news always touches, a tariff that saves no job
                    if (!in_array($key, ['safe', 'each'], true)) {
                        $this->assertNotSame('', trim($text), "$name $locale: $key");
                    }
                    $this->assertDoesNotMatchRegularExpression('/game_[a-z]+\.|(?<![\w:]):[a-z]{2,}/', $text, "$name $locale: $key");
                }
                $english ??= $texts;
                $this->assertCount(count($english), $texts, "$name $locale: as many texts as in English");
                if ($locale === 'en') {
                    continue;
                }
                foreach ($texts as $i => [$key, $text]) {
                    // a sentence that is the same in another language was left in English; addresses, names and the ways of the map (d) may be the same
                    if (substr_count($text, ' ') > 2 && !str_contains($text, '://') && !is_numeric($key) && $key !== 'd') {
                        $this->assertNotSame($english[$i][1], $text, "$name $locale: $key");
                    }
                }
            }
        }
    }

    public function test_each_piece_of_news_sends_some_shares_up_and_some_down(): void
    {
        $companies = array_column(Shares::companies(), 'key');
        $this->assertCount(9, $companies);
        foreach (Shares::buys() as [$buyer, $seller]) {
            $this->assertContains($buyer, $companies);
            $this->assertContains($seller, $companies);
        }
        $this->assertSame(Shares::keys(), array_column(Shares::all(), 'key'));
        foreach (Shares::all() as $news) {
            $this->assertCount(3, array_unique($news['ask']), $news['key']);
            $asked = array_map(fn ($company) => $news['moves'][$company], $news['ask']);
            // "all of them go up" would not be a question
            $this->assertGreaterThan(0, max($asked), $news['key']);
            $this->assertLessThan(0, min($asked), $news['key']);
            $this->assertNotContains(0, $asked, $news['key']);
            $this->assertCount(9, $news['why'], $news['key']);
            $this->assertStringStartsWith('https://', $news['sources'][0][1], $news['key']);
        }
    }

    public function test_a_patent_always_has_a_good_side_and_a_bad_one(): void
    {
        $acts = Patents::all();
        $this->assertSame(['inventor', 'country', 'years'], array_keys($acts));

        // the dearer, the fewer people can pay; somewhere in between the money comes back and most people still have it
        $prices = $acts['inventor']['prices'];
        $has = array_column($prices, 'has');
        $sorted = $has;
        rsort($sorted);
        $this->assertSame($sorted, $has);
        $titles = array_values(array_unique(array_map(fn ($row) => $row['out']['title'], $prices)));
        $this->assertSame([__('game_patent.inventor.outcomes.low.title'), __('game_patent.inventor.outcomes.fair.title'), __('game_patent.inventor.outcomes.high.title')], $titles);
        $fair = array_filter($prices, fn ($row) => $row['back'] >= Patents::SPENT && $row['has'] >= 14);
        $this->assertNotEmpty($fair);
        $this->assertLessThanOrEqual(Patents::MOST, max(array_column($prices, 'back')));

        // with no patent hardly anybody invents, and with a very long one hardly more than with twenty years: most people are cured in between
        $years = $acts['years']['rows'];
        $this->assertCount(9, $years);
        $most = array_search(max(array_column($years, 'cured')), array_column($years, 'cured'), true);
        $this->assertGreaterThan(1, $most);
        $this->assertLessThan(7, $most);
        foreach ([...array_column($prices, 'out'), ...array_column($years, 'out'), ...array_column($acts['country']['choices'], 'out')] as $out) {
            $this->assertNotSame('', $out['good']);
            $this->assertNotSame('', $out['bad']);
            $this->assertNotEmpty($out['sources']);
        }
    }

    public function test_the_country_with_copper_always_has_something_to_decide_and_can_reach_the_top(): void
    {
        $events = Mine::EVENTS;
        $this->assertCount(count(Mine::RUNGS) - 1, Mine::CLIMB);
        $worth = array_column(Mine::RUNGS, 1);
        $rising = $worth;
        sort($rising);
        $this->assertSame($rising, $worth, 'each step is worth more');
        foreach ($events as $key => [, $choices]) {
            $open = array_filter($choices, fn ($choice) => !$choice[1]);
            $this->assertNotEmpty($open, "$key: whoever has nothing can still decide");
            $up = array_filter($choices, fn ($choice) => isset($choice[2]['step']));
            $this->assertSame(in_array($key, Mine::CLIMB, true), $up !== [], $key);
        }

        // every way of playing it, as the page does: a country's state => the highest step it reaches from there
        $fit = fn (int $n) => max(0, min(Mine::MOST, $n));
        $seen = [];
        $play = function (int $turn, array $has) use (&$play, &$seen, $events, $fit): array {
            $top = count(Mine::CLIMB);
            if ($turn >= Mine::TURNS || $has['step'] === $top) {
                return [$has['step'] => true];
            }
            $key = $turn . json_encode($has);
            if (isset($seen[$key])) {
                return $seen[$key];
            }
            if ($turn) {
                $has['m'] = $fit($has['m'] + Mine::sales($has['step'], (bool) $has['sold']));
            }
            $event = [0 => 'mine', 1 => 'first', 3 => 'boom'][$turn] ?? Mine::CLIMB[$has['step']];
            $choices = array_map(fn ($choice) => [$choice[1], $choice[2]], $events[$event][1]);
            if ($event === 'first') {
                // two of them
                $pairs = [];
                foreach ($choices as $a => $one) {
                    foreach ($choices as $b => $other) {
                        if ($a < $b) {
                            $both = $one[1];
                            foreach ($other[1] as $what => $n) {
                                $both[$what] = ($both[$what] ?? 0) + $n;
                            }
                            $pairs["$a $b"] = [[], $both];
                        }
                    }
                }
                $choices = $pairs;
            }
            $ends = [];
            foreach ($choices as [$need, $does]) {
                foreach ($need as $what => $n) {
                    if ($has[$what] < $n) {
                        continue 2;
                    }
                }
                $after = ['m' => $fit($has['m'] + ($does['m'] ?? 0)), 's' => $fit($has['s'] + ($does['s'] ?? 0)), 'p' => (int) ($has['p'] || !empty($does['p'])),
                    'step' => $has['step'] + ($does['step'] ?? 0), 'sold' => (int) ($has['sold'] || !empty($does['sold']))];
                $ends += $play($turn + 1, $after);
            }

            return $seen[$key] = $ends;
        };
        $ends = $play(0, ['m' => 0, 's' => 0, 'p' => 0, 'step' => 0, 'sold' => 0]);
        ksort($ends);
        $this->assertSame([0, 1, 2, 3, 4, 5], array_keys($ends), 'every step can be the last one, the brand too');
        // paying for schools and electricity first gets there; a stadium and cheap petrol, with everything else right, also can, but later
        $well = $play(2, ['m' => 1, 's' => 3, 'p' => 1, 'step' => 0, 'sold' => 0]);
        $this->assertArrayHasKey(5, $well);
    }

    public function test_the_games_open_and_a_piece_of_each_counts(): void
    {
        $spanish = $this->student(['default_language' => 'es']);
        $hybrid = $this->student(['default_language' => 'de', 'language_level' => 'hybrid', 'name' => '8B']);
        foreach (['share' => 'ai', 'patent' => 'years', 'mine' => 'end'] as $game => $piece) {
            foreach ([$spanish, $hybrid] as $student) {
                $page = $this->actingAs($student)->get(route('holistonomy.game', $game))->assertOk()->getContent();
                $this->assertStringNotContainsString('zvhy:', $page, "$game: a hybrid text left as a code");
                $this->assertDoesNotMatchRegularExpression('/>\s*(game_\w+|learning)\.[a-z_.]+\s*</', $page, $game);
            }
            $this->postJson(route('holistonomy.piece', $game), ['piece' => 'nothing'])->assertStatus(422);
            $needs = Learning::get('game-' . $game)->needs;
            $this->postJson(route('holistonomy.piece', $game), ['piece' => $piece])->assertOk()->assertJson(['count' => 1, 'needs' => $needs, 'done' => $needs === 1]);
        }
        $this->assertNotNull(LearningProgress::where(['student_id' => $hybrid->id, 'activity' => 'game-mine'])->value('completed_at'));
        $this->assertNull(LearningProgress::where(['student_id' => $hybrid->id, 'activity' => 'game-share'])->value('completed_at'));
    }
}
