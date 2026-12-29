<?php

namespace Tests\Feature;

use App\Models\LearningProgress;
use App\Models\SchoolClass;
use App\Models\User;
use App\Services\LearningActivities;
use App\Support\Learning;
use App\Support\Pact;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * «The pact» (Daniel's document «El pacto», 2026-12-29): the prisoner's dilemma with two cafés. Its texts are there
 * in the four languages and for the five levels, the page opens and its last screen makes the activity done, and the
 * rules of public/asset/front/js/pact.js, played thousands of times by tools/pact/simulate.mjs, are the ones agreed:
 * keeping the pact pays more than cheating always, and nobody is caught in what they didn't do for sure.
 */
class PactTest extends TestCase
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
        $keys = null;
        foreach (self::LOCALES as $locale) {
            app()->setLocale($locale);
            foreach ([null, 1, 2, 3, 4, 5] as $level) {
                $game = Pact::all($level);
                $keys ??= array_keys($game['texts']);
                $this->assertSame($keys, array_keys($game['texts']), $locale);
                foreach ($game['texts'] as $key => $text) {
                    $this->assertNotSame('', trim($text), "$locale: $key");
                    $this->assertDoesNotMatchRegularExpression('/game_pact\.|(?<![\w:]):[a-z]{2,}/', $text, "$locale: $key");
                }
                foreach ($game['pictures'] as $name => $picture) {
                    $this->assertNotNull($picture['src'], "the picture of $name");
                    $this->assertStringNotContainsString('game_pact.', $picture['alt'], "$locale: what the picture of $name shows");
                }
                $this->assertSame([], array_keys(array_filter($game['tills'] + $game['icons'], 'is_null')), 'a picture that is missing');
                $this->assertCount(3, $game['terms']);
                foreach ($game['terms'] as $term) {
                    $this->assertArrayHasKey("terms_say.$term", $game['texts']);
                    $this->assertArrayHasKey($term, $game['icons']);
                }
                $this->assertSame(in_array($level, [4, 5], true), $game['matrix']);
            }
        }
        app()->setLocale('es');
        $this->assertStringContainsString('+5', Pact::all(2)['texts']['steps.kept']);
        $this->assertMatchesRegularExpression('/19,50\x{A0}Ƶ/u', Pact::all(2)['texts']['changes_say.keep']);
        $this->assertContains('nash', Pact::all(5)['terms']);
    }

    public function test_it_opens_for_everybody_and_its_last_screen_makes_it_done(): void
    {
        Carbon::setTestNow('2026-12-10 10:00');
        $student = $this->student(['default_language' => 'es']);
        $hybrid = $this->student(['default_language' => 'fr', 'language_level' => 'hybrid', 'name' => '8B']);
        $given = LearningActivities::give($hybrid->gradeRelation, 'game-pact', 'required', Carbon::parse('2026-12-01'), Carbon::parse('2026-12-31'));
        foreach ([$student, $hybrid] as $one) {
            $page = $this->actingAs($one)->get(route('holistonomy.game', 'pact'))->assertOk()->getContent();
            $this->assertStringNotContainsString('zvhy:', $page, 'a hybrid text left as a code');
            $this->assertDoesNotMatchRegularExpression('/>\s*(game_\w+|learning)\.[a-z_.]+\s*</', $page);
            $this->postJson(route('holistonomy.piece', 'pact'), ['piece' => 'start'])->assertStatus(422);
            $this->postJson(route('holistonomy.piece', 'pact'), ['piece' => 'end'])->assertOk()->assertJson(['count' => 1, 'needs' => 1, 'done' => true]);
            $this->assertNotNull(LearningProgress::where(['student_id' => $one->id, 'activity' => 'game-pact'])->value('completed_at'));
        }
        $this->assertDatabaseHas('activity_completions', ['student_id' => $hybrid->id, 'activity_id' => $given->id]);
        $this->assertDatabaseHas('activity_completions', ['student_id' => $student->id, 'activity_id' => 0]); // on their own: their class doesn't have it
    }

    public function test_its_menu_has_every_game_once(): void
    {
        $this->assertEqualsCanonicalizing(array_keys(Learning::all('game')), array_merge(...array_values(Learning::PARTS)));
        foreach (self::LOCALES as $locale) {
            foreach (array_keys(Learning::PARTS) as $part) {
                $this->assertTrue(trans()->hasForLocale("holistonomy.parts.$part", $locale), "$locale: $part");
            }
        }
        $this->actingAs($this->student())->get(route('holistonomy.index'))->assertOk()
            ->assertSeeInOrder(['The world', 'The domino effect', 'Companies and inventions', 'The pact'])->assertSee(route('education.city'), false);
    }

    public function test_thousands_of_games_go_as_agreed(): void
    {
        if (!trim((string) @shell_exec('node --version 2>&1')) || !str_starts_with(trim((string) @shell_exec('node --version 2>&1')), 'v')) {
            $this->markTestSkipped('node is not on this computer');
        }
        $all = json_decode((string) shell_exec('node ' . escapeshellarg(base_path('tools/pact/simulate.mjs')) . ' --json'), true);
        ['keep' => $keep, 'cheat' => $cheat, 'answer' => $answer] = $all['ways'];

        // what the last screen says about always doing the same
        $this->assertEqualsWithDelta(Pact::LEFT['keep'], $keep['zeds'], .3);
        $this->assertEqualsWithDelta(Pact::LEFT['cheat'], $cheat['zeds'], .3);
        // cheating sometimes wins, but it never makes an ally and leaves half; answering a betrayal and saying so does best
        $this->assertGreaterThan(45, $keep['alliance']);
        $this->assertEquals(0, $cheat['alliance']);
        $this->assertGreaterThan(40, $cheat['win']);
        $this->assertGreaterThan($keep['zeds'], $answer['zeds']);

        $facts = $all['facts'];
        $this->assertSame(1, $facts['fines'], 'the inspector comes once at most');
        $this->assertSame(0, $facts['spyWrong'], 'Leo is always right');
        $this->assertEqualsWithDelta(Pact::RULES['mother'], $facts['mother'], .02);
        $this->assertLessThanOrEqual(Pact::RULES['months'][1], $facts['months'][1]);
        $this->assertSame(0, $facts['ended'], 'a game with an empty till ends as won, lost or ruined, and only such a game');

        // the five characters: what Otto does the month after, by what the student did
        $after = $facts['after'];
        $this->assertEquals(1, $after['fair']['cheated'], 'the fair one answers vouchers with vouchers');
        $this->assertLessThan(.25, $after['fair']['confessed'], 'unless one confesses');
        $this->assertEquals(1, $after['grudge']['cheated'], 'the one who holds grudges never forgives what is not confessed');
        $this->assertSame([1, 1, 1], array_map('intval', array_values($after['trickster'])));
        $this->assertLessThan($after['trusting']['cheated'], $after['trusting']['kept']);
        $this->assertEqualsWithDelta(.5, $after['fickle']['kept'], .03);
    }
}
