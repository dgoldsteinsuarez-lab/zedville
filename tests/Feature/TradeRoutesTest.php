<?php

namespace Tests\Feature;

use App\Models\SchoolClass;
use App\Models\User;
use App\Support\Hybrid;
use App\Support\Learning;
use App\Support\TradeMap;
use App\Support\TradeRoutes;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Arr;
use Tests\TestCase;

/**
 * "Trade routes", made again (Daniel, 2026-12-29: «la fuente es muy pequeña, no es intuitiva, no se sabe muy bien qué hacer
 * o para qué. No hay aprendizaje y no entretiene por la confusión»). A shop orders a product, its three parts are bought
 * around the world, something happens and what is left is the student's. Every place, way, piece of news and answer has its
 * words in the four languages; the sums are the ones the page shows; and every ship and lorry has its way on the map.
 */
class TradeRoutesTest extends TestCase
{
    use RefreshDatabase;

    private const LOCALES = ['en', 'es', 'fr', 'de'];

    protected function tearDown(): void
    {
        Hybrid::enable(false);
        app()->setLocale('en');
        parent::tearDown();
    }

    private function student(array $class = []): User
    {
        $class = SchoolClass::create($class + ['sid' => '1', 'name' => '8A']);

        return User::factory()->create(['role' => 4, 'sid' => '1', 'grade' => $class->id]);
    }

    /** Every order there can be: [product, places by part, what is done about the news or null when it isn't hit]. */
    private function orders(): array
    {
        $all = [];
        foreach (TradeRoutes::keys() as $key) {
            $parts = array_keys(TradeRoutes::places($key));
            $hit = $parts[TradeRoutes::all(1)['products'][$key]['event']['part']];
            foreach (Arr::crossJoin(...array_values(TradeRoutes::places($key))) as $some) {
                $places = array_combine($parts, $some);
                foreach (TradeRoutes::choices($key, $places[$hit]) ?: [null] as $choice) {
                    $all[] = [$key, $places, $choice];
                }
            }
        }

        return $all;
    }

    public function test_every_text_and_picture_is_there_for_every_level_in_every_language(): void
    {
        foreach (self::LOCALES as $locale) {
            foreach ([false, true] as $hybrid) {
                app()->setLocale($locale);
                Hybrid::enable($hybrid);
                foreach ([null, 1, 3, 4, 5] as $level) {
                    $game = TradeRoutes::all($level);
                    $texts = $game['texts'];
                    foreach ($texts as $name => $text) {
                        $this->assertNotSame('', trim($text), "$locale: $name");
                        $this->assertDoesNotMatchRegularExpression('/game_routes\.|zvhy:|(?<![\w:]):[a-z]{2,}/', $text, "$locale: $name");
                    }
                    foreach ($game['pictures'] as $name => $picture) {
                        $this->assertNotNull($picture['src'], "the picture of $name");
                        $this->assertStringNotContainsString('game_routes.', $picture['alt'], "$locale: what the picture of $name shows");
                    }
                    $this->assertSame([], array_keys(array_filter($game['icons'], 'is_null')), 'a small picture that is missing');
                    $has = fn (string $name) => $this->assertArrayHasKey($name, $texts, $locale);

                    foreach ($game['products'] as $key => $one) {
                        foreach (['names', 'want', 'factory', 'event', 'event_say', 'real', 'alone', 'only', 'time', 'how', 'real_alone'] as $about) {
                            $has("$about.$key");
                        }
                        foreach (['idea', 'idea_say', 'term', 'term_say'] as $about) {
                            $has("$about.{$one['idea']}");
                        }
                        $this->assertNotNull($one['icon'], $key);
                        $this->assertArrayHasKey($one['event']['picture'], $game['pictures']);
                        $this->assertArrayHasKey("alone_$key", $game['pictures']);
                        $this->assertArrayHasKey($one['home'], $game['places']);
                        $this->assertCount(3, $one['parts'], "$key: three parts, so that it stays short");
                        foreach ($one['parts'] as $i => $part) {
                            $has("parts.{$part['key']}");
                            $has("about.{$part['key']}");
                            $this->assertNotNull($part['icon'], $part['key']);
                            foreach ($part['from'] as $from) {
                                $has("why.{$part['key']}.{$from['place']}");
                                $this->assertArrayHasKey($from['place'], $game['places'], $locale);
                                $this->assertArrayHasKey($from['by'], $game['icons']);
                                if ($i !== $one['event']['part']) {
                                    continue;
                                }
                                $choices = TradeRoutes::choices($key, $from['place']);
                                $this->assertSame($from['hit'], $choices !== [], "$key {$from['place']}");
                                // a frost in Turkey touches the hazelnuts of the whole world, so nobody is told they are safe
                                $from['hit'] || $has("safe.$key");
                                foreach ($choices as $choice) {
                                    $has("then.$key.$choice");
                                    $has($choice === 'switch' ? 'buy_in.' . $part['from'][$from['other']]['place'] : "choices.$key.$choice");
                                }
                            }
                        }
                    }
                }
            }
        }
        $ideas = fn (int $level) => array_values(array_map(fn ($one) => $one['idea'], TradeRoutes::all($level)['products']));
        $this->assertSame(['chain', 'special', 'labour', 'neck'], $ideas(1));
        $this->assertSame($ideas(1), $ideas(3));
        $this->assertSame(['chain', 'absolute', 'comparative', 'neck'], $ideas(4), 'the terms of the last two years');
    }

    public function test_the_sums_are_right(): void
    {
        $this->assertSame([582, 585, 241, 119], array_map([TradeRoutes::class, 'best'], TradeRoutes::keys()), 'the most that can be earned');
        $this->assertSame([789, 6900, 5645, 720], array_map([TradeRoutes::class, 'alone'], TradeRoutes::keys()), 'all of it in one country');

        $sum = fn (string $key, string $from, ?string $choice = null) => array_values(TradeRoutes::sum($key, array_combine(array_keys(TradeRoutes::places($key)), explode(' ', $from)), $choice));
        // [cost, days, days late, what the shop pays, what is left]
        $this->assertSame([548, 35, 0, 1200, 652], $sum('lipstick', 'BR PE CN'));
        $this->assertSame([548, 47, 7, 960, 412], $sum('lipstick', 'BR PE CN', 'wait'), 'around Africa: late, and paid a fifth less');
        $this->assertSame([618, 29, 0, 1200, 582], $sum('lipstick', 'BR PE CN', 'switch'));
        $this->assertSame([623, 29, 0, 1200, 577], $sum('lipstick', 'BR PE CN', 'plane'));
        $this->assertSame([1095, 24, 1, 1600, 505], $sum('spread', 'CI BR TR'), 'one day late');
        $this->assertSame([1415, 21, 0, 2000, 585], $sum('spread', 'CI MX TR', 'switch'));
        $this->assertSame([688, 38, 0, 900, 212], $sum('jeans', 'IN IN JP'), 'the zip from Japan decides');
        $this->assertSame([194, 6, 1, 280, 86], $sum('phone', 'KR CN CN'));
        $this->assertSame([231, 5, 0, 350, 119], $sum('phone', 'TW KR JP'));
        $this->assertSame(0, $sum('phone', 'TW KR CN', 'wait')[3], 'after two weeks nobody wants it any more');
    }

    public function test_every_order_can_be_sent_and_there_is_always_something_to_decide(): void
    {
        $seen = [];
        foreach ($this->orders() as [$key, $places, $choice]) {
            $sum = TradeRoutes::sum($key, $places, $choice);
            $name = $key . ' ' . implode(' ', $places) . " $choice";
            $this->assertGreaterThan(0, $sum['cost'], $name);
            $this->assertGreaterThan(0, $sum['days'], $name);
            $this->assertSame($sum['pays'] - $sum['cost'], $sum['earn'], $name);
            $seen[$key][$sum['late'] ? ($sum['pays'] ? 'late' : 'nobody') : 'time'][] = $sum['earn'];
        }
        foreach (TradeRoutes::keys() as $key) {
            // on time or late: the calendar matters in every product; and buying only by the price isn't the best of all
            $this->assertNotEmpty($seen[$key]['time'], $key);
            $this->assertNotEmpty($seen[$key]['late'] ?? $seen[$key]['nobody'] ?? [], $key);
            $this->assertGreaterThan(0, TradeRoutes::best($key), $key);
        }
        // the news of every product reaches someone, and there are always at least two ways out
        foreach (TradeRoutes::all(1)['products'] as $key => $one) {
            $hit = array_filter($one['parts'][$one['event']['part']]['from'], fn ($from) => $from['hit']);
            $this->assertNotEmpty($hit, $key);
            foreach ($hit as $from) {
                $this->assertGreaterThan(1, count(TradeRoutes::choices($key, $from['place'])), "$key {$from['place']}");
            }
        }
    }

    public function test_only_one_guess_is_right_about_one_country_making_it_all(): void
    {
        foreach (TradeRoutes::all(1)['products'] as $key => $one) {
            $alone = $one['alone'];
            $this->assertCount(3, array_unique($alone['guess']), $key);
            $this->assertContains($alone['right'], $alone['guess'], $key);
            $this->assertGreaterThan($one['work'][0], $alone['cost'], $key);
            if ($alone['ask'] === 'time') {
                $this->assertGreaterThan($one['in'], $alone['days'], $key);
                continue;
            }
            foreach ($alone['guess'] as $some) {
                $far = abs($some - $alone['cost']) / $alone['cost'];
                $some === $alone['right'] ? $this->assertLessThan(.02, $far, $key) : $this->assertGreaterThan(.4, $far, "$key: $some is too near");
            }
        }
    }

    public function test_every_ship_and_lorry_has_its_way_and_every_country_its_shape_on_the_map(): void
    {
        $map = file_get_contents(public_path('images/holistonomy/world-map.js'));
        $this->assertMatchesRegularExpression('/view"?: ?\[(\d+), ?(\d+), ?(\d+), ?(\d+)\]/', $map);
        preg_match('/view"?: ?\[(\d+), ?(\d+), ?(\d+), ?(\d+)\]/', $map, $view);
        foreach (array_keys(TradeRoutes::all(1)['places']) as $place) {
            $this->assertMatchesRegularExpression('/["{,]' . $place . '"?: ?"M/', $map, "$place has no shape");
        }
        foreach (TradeRoutes::all(1)['products'] as $key => $one) {
            foreach ($one['parts'] as $part) {
                foreach ($part['from'] as $from) {
                    $name = "$key: {$part['key']} from {$from['place']}";
                    if ($from['by'] !== 'plane') {
                        $this->assertTrue(TradeMap::knows($from['place'], $part['key'], $one['home']), $name);
                    }
                    $this->assertStringStartsWith("M{$from['pin']['x']} {$from['pin']['y']}", $from['d'], $name . ': it leaves from its pin');
                    $this->assertStringEndsWith("{$one['pin']['x']} {$one['pin']['y']}", $from['d'], $name . ': and reaches the factory');
                    foreach ([[$from['pin']['x'], $from['pin']['y']], [$one['pin']['x'], $one['pin']['y']]] as [$x, $y]) {
                        $this->assertTrue($x > $view[1] && $x < $view[1] + $view[3] && $y > $view[2] && $y < $view[2] + $view[4], $name . ': a pin off the map');
                    }
                }
            }
        }
        // around Africa the ship goes further south than through Suez
        $lipstick = TradeRoutes::all(1)['products']['lipstick'];
        $wait = collect($lipstick['event']['choices'])->firstWhere('key', 'wait');
        $china = collect($lipstick['parts'][2]['from'])->firstWhere('place', 'CN');
        $this->assertGreaterThan($china['box'][3] + 500, $wait['box'][3]);
    }

    public function test_an_amount_is_written_as_each_language_writes_it(): void
    {
        app()->setLocale('es');
        Hybrid::enable(true);
        $texts = TradeRoutes::all(1)['texts'];
        $this->assertStringContainsString('#zeds', $texts['earn']);
        $this->assertStringContainsString('#en:zeds', $texts['best']);
        $this->assertStringContainsString("1\u{A0}Ƶ", $texts['idea.neck']);
        $this->assertStringContainsString("Ƶ\u{A0}1", $texts['idea.neck']);
        Hybrid::enable(false);
        $this->assertStringContainsString('1.000', TradeRoutes::all(1)['texts']['want.lipstick']);
        app()->setLocale('en');
        $this->assertStringContainsString('1,000', TradeRoutes::all(1)['texts']['want.lipstick']);
    }

    public function test_the_real_cases_say_where_they_come_from(): void
    {
        $this->assertSame(TradeRoutes::keys(), array_keys(TradeRoutes::SOURCES));
        foreach (TradeRoutes::SOURCES as $key => $both) {
            $this->assertCount(2, $both, $key);
            foreach ($both as [$name, $link]) {
                $this->assertNotSame('', $name, $key);
                $this->assertStringStartsWith('https://', $link, $key);
            }
        }
    }

    public function test_the_page_opens_in_every_language_and_two_products_make_it_done(): void
    {
        foreach ([['en', 'standard'], ['es', 'standard'], ['fr', 'standard'], ['de', 'standard'], ['es', 'hybrid'], ['de', 'hybrid']] as [$language, $level]) {
            $student = $this->student(['language_mode' => 'fixed', 'default_language' => $language, 'language_level' => $level]);
            $html = $this->actingAs($student)->get(route('holistonomy.game', 'routes'))->assertOk()->getContent();
            $this->assertStringContainsString('zrRoutes(', $html);
            $this->assertStringNotContainsString('zvhy:', $html, "$language $level: a hybrid text left as a code");
            $this->assertDoesNotMatchRegularExpression('/>\s*(game_\w+|learning)\.[a-z_.]+\s*</', $html, "$language $level: a text without words");
        }

        $student = $this->student();
        $this->actingAs($student);
        $this->assertSame(2, Learning::get('game-routes')->needs);
        $this->postJson(route('holistonomy.piece', 'routes'), ['piece' => 'lipstick'])->assertOk()->assertJson(['done' => false]);
        $this->postJson(route('holistonomy.piece', 'routes'), ['piece' => 'bicycle'])->assertStatus(422);
        $this->postJson(route('holistonomy.piece', 'routes'), ['piece' => 'jeans'])->assertOk()->assertJson(['done' => true]);
        $this->assertDatabaseHas('activity_completions', ['student_id' => $student->id, 'activity_type' => 'own:game-routes']);
    }
}
