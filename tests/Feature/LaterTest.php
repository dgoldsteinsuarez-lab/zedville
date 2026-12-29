<?php

namespace Tests\Feature;

use App\Models\LearningProgress;
use App\Models\Product;
use App\Models\SchoolClass;
use App\Models\User;
use App\Services\LearningActivities;
use App\Services\SavingsLedger;
use App\Support\Later;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * «Now or later?» (Daniel, 2026-12-29: «coste de gastar hoy ante el coste de gastar mañana ... no controlar su impulso de
 * comprar algo ... subsidiar ahora para ganar unas elecciones, cuando hay que pensar en invertir en otras cosas»). Its
 * texts are there in the four languages and for the five levels, with every number the page counts; what one saves by
 * waiting pays for the three goals within a year; investing every year loses the election and a present in the last one
 * wins it; and its last screen makes the activity done.
 */
class LaterTest extends TestCase
{
    use RefreshDatabase;

    private const LOCALES = ['en', 'es', 'fr', 'de'];

    protected function tearDown(): void
    {
        app()->setLocale('en');
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function student(array $class = []): User
    {
        $class = SchoolClass::create($class + ['sid' => '1', 'name' => '8A']);

        return User::factory()->create(['role' => 4, 'sid' => '1', 'grade' => $class->id]);
    }

    public function test_every_text_and_picture_is_there_for_every_level_in_every_language(): void
    {
        // what the page counts and puts in the texts (later.blade.php)
        $counted = ['prize' => ['zeds'], 'offer' => ['n', 'all'], 'pitch.skate' => ['part'], 'bought.skate' => ['rest'], 'pig' => ['zeds'], 'pig_year' => ['year'],
            'pig_you' => ['zeds'], 'pig_most' => ['zeds'], 'month' => ['n'], 'grow' => ['zeds'], 'years' => ['n'], 'turn' => ['n'], 'votes' => ['votes'], 'got' => ['votes'], 'norway_has' => ['zeds']];
        foreach (self::LOCALES as $locale) {
            app()->setLocale($locale);
            foreach ([null, 1, 2, 3, 4, 5] as $level) {
                $game = Later::all($level);
                foreach ($game['texts'] as $key => $text) {
                    $this->assertNotSame('', trim($text), "$locale: $key");
                    $this->assertDoesNotMatchRegularExpression('/game_later\.|(?<![\w:]):[a-z]{2,}/', $text, "$locale: $key");
                    preg_match_all('/(?<!&)#([a-z]+)/', $text, $names);
                    $this->assertEqualsCanonicalizing($counted[$key] ?? [], array_values(array_unique($names[1])), "$locale: $key");
                }
                foreach ($game['pictures'] as $name => $picture) {
                    $this->assertNotNull($picture['src'], "the picture of $name");
                    $this->assertStringNotContainsString('game_later.', $picture['alt'], "$locale: what the picture of $name shows");
                }
                $this->assertSame([], array_keys(array_filter($game['icons'], 'is_null')), 'a picture that is missing');
                foreach (['names', 'pitch', 'bought', 'waited', 'tricks'] as $part) {
                    foreach ($game['offers'] as $offer) {
                        $this->assertArrayHasKey("$part.{$offer['key']}", $game['texts'], "$locale: $part");
                        $this->assertNotNull($offer['image'], $offer['key']);
                    }
                }
                foreach ($game['term'] as [$gift, $lasts]) {
                    foreach (["spend.$gift", "gone.$gift", "spend.$lasts", "stays.$lasts"] as $key) {
                        $this->assertArrayHasKey($key, $game['texts'], $locale);
                    }
                    $this->assertArrayHasKey($gift, $game['icons']);
                    $this->assertArrayHasKey($lasts, $game['icons']);
                }
                foreach ($game['rules'] as $rule) {
                    $this->assertArrayHasKey("rules.$rule", $game['texts'], $locale);
                }
                $this->assertArrayHasKey('ideas_say.' . $game['idea'], $game['texts']);
            }
        }
        $this->assertSame(['saving', 'bias', 'capital'], [Later::all(1)['idea'], Later::all(2)['idea'], Later::all(5)['idea']]);
    }

    public function test_what_waiting_saves_pays_for_the_goals_and_the_glass_piggy_banks_are_there(): void
    {
        $game = Later::all(2);
        $saved = array_sum(array_column(array_filter($game['offers'], fn ($offer) => $offer['saves']), 'price'));
        $this->assertSame(179.0, $saved);
        $months = [];
        $sum = 0;
        foreach ($game['goals'] as $name => $price) {
            $months[$name] = (int) ceil(($sum += $price) / $saved);
        }
        $this->assertSame(['trip' => 3, 'laptop' => 5, 'course' => 12], $months);
        foreach ($game['pigs'] as [$full, $picture]) {
            $this->assertFileExists(public_path("images/piggy-banks/saved-$full.webp"));
            $this->assertStringEndsWith("saved-$full.webp", $picture);
        }
        $this->assertSame(SavingsLedger::RATES['money_market'], Later::RATE, 'the interest is the one Zedville’s bank pays');

        // the price is the shop's, whatever it is today
        Product::create(['sid' => 1, 'product_name' => 'Sunglasses', 'type' => 'Wants', 'category' => 'Accessories', 'goods_type' => 'Wants', 'price' => 120, 'image' => 'glasses.png']);
        $glasses = collect(Later::all(2)['offers'])->firstWhere('key', 'glasses');
        $this->assertSame(120.0, $glasses['price']);
        $this->assertStringEndsWith('uploads/products/glasses.png', $glasses['image']);
    }

    public function test_the_country_rewards_the_last_year_and_the_figures_are_the_ones_of_their_sources(): void
    {
        $votes = fn (string $years) => (int) round(collect(str_split($years))->map(fn ($one, $i) => ($one === 'g' ? Later::VOTES['gift'] : Later::VOTES['invest']) * Later::VOTES['left'] ** (3 - $i))->sum() + Later::VOTES['begin']);
        $this->assertCount(4, Later::TERM);
        $this->assertSame([42, 55, 67], [$votes('iiii'), $votes('iiig'), $votes('gggg')]);
        $this->assertLessThan(50, $votes('giii'), 'a present in the first year is forgotten');
        $this->assertLessThan(50, $votes('iigi'));
        $this->assertGreaterThan(50, $votes('gggi'), 'three presents are still remembered');

        // Ruggeri et al. 2022: 61 countries; Norskpetroleum: 3.8 million kroner for each inhabitant at the end of 2025 (11.84 for a euro) and 3 % a year
        $this->assertSame(61, Later::COUNTRIES);
        $this->assertEqualsWithDelta(3_800_000 / 11.84, Later::NORWAY['has'], 2000);
        $this->assertSame(.03, Later::NORWAY['spends']);
        foreach (Later::SOURCES as $one => [$name, $link]) {
            $this->assertNotSame('', $name, $one);
            $this->assertStringStartsWith('https://', $link, $one);
        }
        app()->setLocale('es');
        $texts = Later::all(2)['texts'];
        $this->assertStringContainsString('61 países', $texts['bias_world']);
        $this->assertMatchesRegularExpression('/4\s?%/u', $texts['grow_sub']);
        $this->assertMatchesRegularExpression('/3\s?%/u', $texts['norway']);
    }

    public function test_it_opens_for_a_class_and_on_ones_own_and_its_last_screen_makes_it_done(): void
    {
        Carbon::setTestNow('2026-12-10 10:00');
        $student = $this->student(['default_language' => 'es']);
        $hybrid = $this->student(['default_language' => 'de', 'language_level' => 'hybrid', 'name' => '8B']);
        $given = LearningActivities::give($hybrid->gradeRelation, 'game-later', 'required', Carbon::parse('2026-12-01'), Carbon::parse('2026-12-31'));
        foreach ([$student, $hybrid] as $one) {
            $page = $this->actingAs($one)->get(route('holistonomy.game', 'later'))->assertOk()->getContent();
            $this->assertStringNotContainsString('zvhy:', $page, 'a hybrid text left as a code');
            $this->assertDoesNotMatchRegularExpression('/>\s*(game_\w+|learning)\.[a-z_.]+\s*</', $page);
            $this->assertDoesNotMatchRegularExpression('/>[^<{]*[\s(]:(rate|zeds|spends|n|votes)\b[^<{]*</', $page, 'a text without its number');
            $this->postJson(route('holistonomy.piece', 'later'), ['piece' => 'offers'])->assertStatus(422);
            $this->postJson(route('holistonomy.piece', 'later'), ['piece' => 'end'])->assertOk()->assertJson(['count' => 1, 'needs' => 1, 'done' => true]);
            $this->assertNotNull(LearningProgress::where(['student_id' => $one->id, 'activity' => 'game-later'])->value('completed_at'));
        }
        $this->assertDatabaseHas('activity_completions', ['student_id' => $hybrid->id, 'activity_id' => $given->id]);
        $this->assertDatabaseHas('activity_completions', ['student_id' => $student->id, 'activity_id' => 0]); // on their own: their class doesn't have it

        $this->actingAs($student)->get(route('holistonomy.index'))->assertOk()->assertSeeInOrder(['¿Cuánto vale tu hora?', 'Pensar a largo plazo', '¿Ahora o más tarde?']);
    }
}
