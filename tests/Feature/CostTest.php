<?php

namespace Tests\Feature;

use App\Models\LearningProgress;
use App\Models\SchoolClass;
use App\Models\User;
use App\Services\LearningActivities;
use App\Support\Cost;
use App\Support\Learning;
use App\Support\Money;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * «What do you give up?» (Daniel, 2026-12-29: «para coste de oportunidad, me gustaría hacer una tarea para que lo entiendan»,
 * «debes guiarlo ... para que el alumno aprenda de forma autónoma»). Its texts are there in the four languages and for the five
 * levels; every question has one right option and an explanation for each one; the sums are right and are the ones the texts
 * tell; the term is the economists' one; and its last screen makes the activity done.
 */
class CostTest extends TestCase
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
        $student = $this->student();
        // what the page puts in the texts (cost.blade.php): what the student says the hour is worth, and what it counts
        $counted = ['asks.cost.a.fun' => ['value'], 'sure' => ['value'], 'lose' => ['n'], 'win' => ['n'], 'a_month' => ['n']];
        foreach (self::LOCALES as $locale) {
            app()->setLocale($locale);
            foreach ([null, 1, 2, 3, 4, 5] as $level) {
                $game = Cost::all($student, $level);
                foreach ($game['texts'] as $key => $text) {
                    $this->assertNotSame('', trim($text), "$locale: $key");
                    $this->assertDoesNotMatchRegularExpression('/game_cost\.|(?<![\w:]):[a-z]{2,}/', $text, "$locale: $key");
                    preg_match_all('/(?<!&)#([a-z]+)/', $text, $names);
                    $this->assertEqualsCanonicalizing($counted[$key] ?? [], array_values(array_unique($names[1])), "$locale: $key");
                }
                foreach ($game['pictures'] as $name => $picture) {
                    $this->assertNotNull($picture['src'], "the picture of $name");
                    $this->assertStringNotContainsString('game_cost.', $picture['alt'], "$locale: what the picture of $name shows");
                }
                $this->assertSame([], array_keys(array_filter($game['icons'], 'is_null')), 'a picture that is missing');
                foreach ($game['steps'] as $step => $screens) {
                    $this->assertArrayHasKey("steps.$step", $game['texts']);
                    $this->assertNotEmpty($screens);
                }
                // whoever is wrong reads why, and the right one is explained too
                foreach ($game['asks'] as $ask => [$options, $right]) {
                    $this->assertContains($right, $options, $ask);
                    $this->assertArrayHasKey("asks.$ask.q", $game['texts']);
                    foreach ($options as $option) {
                        $this->assertArrayHasKey("asks.$ask.a.$option", $game['texts']);
                        $this->assertArrayHasKey("asks.$ask.say.$option", $game['texts']);
                    }
                }
                if ($game['idea']) {
                    $this->assertArrayHasKey('ideas_say.' . $game['idea'], $game['texts']);
                }
            }
        }
        // the youngest have one real decision; from the Intermediate, also the savings and the studies
        $this->assertSame([['shoes'], ['shoes'], ['shoes', 'piggy', 'study']], array_map(fn ($level) => Cost::all($student, $level)['steps']['real'], [1, 2, 3]));
        $this->assertSame([null, null, 'economic', 'kinds', 'kinds'], array_map(fn ($level) => Cost::all($student, $level)['idea'], [1, 2, 3, 4, 5]));
    }

    public function test_the_sums_are_right_and_are_the_ones_the_texts_tell(): void
    {
        $student = $this->student();
        // 40 hours of lessons and 5 of homework (Daniel), a month of 4.33 weeks and the salary of everyone: 3,952.40 ÷ 195
        $this->assertSame([45, 195, 20], [array_sum(Cost::WEEK), Cost::month(), Cost::hour($student)]);
        // the far shop saves less than an hour of study is worth: "next door" is the right answer
        $this->assertLessThan(Cost::hour($student), Cost::SHOES['near'] - Cost::SHOES['far']);
        // both answers fit on the bar: the hour is worth less than studying, or more
        $this->assertLessThan(Cost::MOST, Cost::hour($student));

        foreach (self::LOCALES as $locale) {
            app()->setLocale($locale);
            $texts = Cost::all($student, 3)['texts'];
            $has = fn ($key, ...$amounts) => array_map(fn ($amount) => $this->assertStringContainsString(e(Money::short($amount)), $texts[$key], "$locale: $key"), $amounts);
            $has('nia_sub', 9, 30);
            $has('nia_say', 39);
            $has('asks.omar.say.two', 0, 15, 30);
            $has('sum_n.hour', 20.27);
            $has('hour_say', 20);
            $has('asks.shoes0.say.far', 60, 52);
            $has('asks.shoes0.say.save', 8);
            $has('asks.piggy.say.interest', 1000, 30);
            $has('asks.study.a.both', 17000);
        }
    }

    public function test_it_uses_the_economists_words(): void
    {
        $words = ['en' => ['opportunity cost', 'economic cost', 'explicit', 'implicit'], 'es' => ['coste de oportunidad', 'coste económico', 'explícito', 'implícito'],
            'fr' => ['coût d’opportunité', 'coût économique', 'explicite', 'implicite'], 'de' => ['Opportunitätskosten', 'ökonomische', 'explizite', 'implizite']];
        foreach ($words as $locale => [$cost, $economic, $explicit, $implicit]) {
            foreach (['term' => $cost, 'asks.check.q' => $cost, 'rows_is.all' => $economic, 'ideas.economic' => $economic, 'ideas.kinds' => $explicit, 'ideas_say.kinds' => $implicit] as $key => $word) {
                $this->assertStringContainsStringIgnoringCase($word, __("game_cost.$key", [], $locale), "$locale: $key");
            }
        }
    }

    public function test_it_opens_for_every_level_and_its_last_screen_makes_it_done(): void
    {
        Carbon::setTestNow('2026-12-10 10:00');
        $student = $this->student(['default_language' => 'es']);
        $hybrid = $this->student(['default_language' => 'de', 'language_level' => 'hybrid', 'name' => '8B']);
        $given = LearningActivities::give($hybrid->gradeRelation, 'game-cost', 'required', Carbon::parse('2026-12-01'), Carbon::parse('2026-12-31'));
        foreach ([$student, $hybrid] as $one) {
            $page = $this->actingAs($one)->get(route('holistonomy.game', 'cost'))->assertOk()->getContent();
            $this->assertStringNotContainsString('zvhy:', $page, 'a hybrid text left as a code');
            $this->assertDoesNotMatchRegularExpression('/>\s*(game_\w+|learning)\.[a-z_.]+\s*</', $page);
            $this->postJson(route('holistonomy.piece', 'cost'), ['piece' => 'check'])->assertStatus(422);
            $this->postJson(route('holistonomy.piece', 'cost'), ['piece' => 'end'])->assertOk()->assertJson(['count' => 1, 'needs' => 1, 'done' => true]);
            $this->assertNotNull(LearningProgress::where(['student_id' => $one->id, 'activity' => 'game-cost'])->value('completed_at'));
        }
        $this->assertDatabaseHas('activity_completions', ['student_id' => $hybrid->id, 'activity_id' => $given->id]);
        $this->assertSame([1, 2, 3, 4, 5], Learning::get('game-cost')->levels);
    }
}
