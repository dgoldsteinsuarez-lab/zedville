<?php

namespace Tests\Feature;

use App\Models\ConsumerSurvey;
use App\Models\LearningProgress;
use App\Models\SchoolClass;
use App\Models\User;
use App\Services\LearningActivities;
use App\Support\Hours;
use App\Support\Money;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * «What is your hour worth?» (Daniel, 2026-12-29: «cuántas horas trabajas o estudias, esa es tu tarifa por hora ... estás
 * por encima de las 40 horas por semana ... Approaches to learn»). Its texts are there in the four languages and for the
 * five levels, with every number the page counts; the hours one can put in never go past the week's; the page opens with
 * the student's own salary, and its last screen makes the activity done.
 */
class HoursTest extends TestCase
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
        // what the page counts and puts in the texts (hours.blade.php)
        $counted = ['start_sub' => ['salary'], 'total' => ['n'], 'few' => ['n'], 'month_is' => ['week', 'month'], 'takes' => ['price', 'hour', 'time'],
            'weak' => ['skill'], 'free_sub' => ['study', 'less'], 'free_have' => ['study', 'more'], 'free_left' => ['n'], 'yours' => ['price', 'then']];
        foreach (self::LOCALES as $locale) {
            app()->setLocale($locale);
            foreach ([null, 1, 2, 3, 4, 5] as $level) {
                $game = Hours::all($student, $level);
                foreach ($game['texts'] as $key => $text) {
                    $this->assertNotSame('', trim($text), "$locale: $key");
                    $this->assertDoesNotMatchRegularExpression('/game_hours\.|(?<![\w:]):[a-z]{2,}/', $text, "$locale: $key");
                    preg_match_all('/(?<!&)#([a-z]+)/', $text, $names);
                    $this->assertEqualsCanonicalizing($counted[$key] ?? [], array_values(array_unique($names[1])), "$locale: $key");
                }
                foreach ($game['pictures'] as $name => $picture) {
                    $this->assertNotNull($picture['src'], "the picture of $name");
                    $this->assertStringNotContainsString('game_hours.', $picture['alt'], "$locale: what the picture of $name shows");
                }
                $this->assertSame([], array_keys(array_filter($game['icons'], 'is_null')), 'a picture that is missing');
                $this->assertArrayHasKey('ideas.' . $game['idea'], $game['texts']);
                $this->assertArrayHasKey('ideas_say.' . $game['idea'], $game['texts']);
                foreach ($game['skills'] as $skill) {
                    $this->assertSame(["do.$skill.0", "do.$skill.1"], array_values(preg_grep("/^do\\.$skill\\./", array_keys($game['texts']))), 'two habits of each approach');
                    $this->assertArrayHasKey($skill, $game['icons']);
                }
            }
        }
        $this->assertSame(['cost', 'output', 'labour'], [Hours::all($student, 1)['idea'], Hours::all($student, 2)['idea'], Hours::all($student, 5)['idea']]);
    }

    public function test_the_hours_fit_in_a_week_and_the_figures_are_the_ones_of_their_sources(): void
    {
        // everything one can put in fits in the hours awake: the drawing always has a square for each one
        $this->assertLessThanOrEqual(7 * (24 - Hours::SLEEP), array_sum(array_column(Hours::KINDS, 1)));
        // only learning is counted, not helping at home (Daniel, 2026-12-29)
        $this->assertSame(['lessons', 'study', 'extra'], array_keys(Hours::KINDS));
        foreach (Hours::KINDS as $kind => [, $most, $days]) {
            $this->assertLessThanOrEqual($days * (24 - Hours::SLEEP), $most, $kind);
        }
        $this->assertEqualsWithDelta(52 / 12, Hours::WEEKS, .01);

        // OECD, PISA in Focus 73: 44 hours a week on average, Finland 36, the United Arab Emirates 58; Roediger & Karpicke 2006, experiment 1
        $this->assertSame([44, 36, 58], [Hours::WEEK['teens'], Hours::WEEK['least'], Hours::WEEK['most']]);
        $this->assertSame(['now' => ['mei' => 81, 'ben' => 75], 'later' => ['mei' => 42, 'ben' => 56]], Hours::REMEMBER);
        foreach (Hours::SOURCES as $one => [$name, $link]) {
            $this->assertNotSame('', $name, $one);
            $this->assertStringStartsWith('https://', $link, $one);
        }
        app()->setLocale('es');
        $texts = Hours::all($this->student(), 2)['texts'];
        $this->assertStringContainsString('36 horas', $texts['finland']);
        $this->assertStringContainsString('58 horas', $texts['finland']);
        $this->assertMatchesRegularExpression('/9\s?%/u', $texts['year']);
        $this->assertStringContainsString('4,33', $texts['month_is']);
        foreach (['en' => 'hourly wage', 'es' => 'salario por hora', 'fr' => 'salaire horaire', 'de' => 'Stundenlohn'] as $locale => $term) {
            foreach (['worth', 'rows.price', 'yours'] as $key) {
                $this->assertStringContainsStringIgnoringCase($term, __("game_hours.$key", [], $locale), "$locale: $key");
            }
        }
    }

    public function test_it_opens_with_the_students_salary_and_its_last_screen_makes_it_done(): void
    {
        Carbon::setTestNow('2026-12-10 10:00');
        $student = $this->student(['default_language' => 'es']);
        $hybrid = $this->student(['default_language' => 'de', 'language_level' => 'hybrid', 'name' => '8B']);
        $given = LearningActivities::give($hybrid->gradeRelation, 'game-hours', 'required', Carbon::parse('2026-12-01'), Carbon::parse('2026-12-31'));
        foreach ([$student, $hybrid] as $one) {
            $page = $this->actingAs($one)->get(route('holistonomy.game', 'hours'))->assertOk()->getContent();
            $this->assertStringNotContainsString('zvhy:', $page, 'a hybrid text left as a code');
            $this->assertDoesNotMatchRegularExpression('/>\s*(game_\w+|learning)\.[a-z_.]+\s*</', $page);
            $this->assertStringContainsString(Money::format(ConsumerSurvey::salaryFor($one->id)), $page);
            $this->postJson(route('holistonomy.piece', 'hours'), ['piece' => 'week'])->assertStatus(422);
            $this->postJson(route('holistonomy.piece', 'hours'), ['piece' => 'end'])->assertOk()->assertJson(['count' => 1, 'needs' => 1, 'done' => true]);
            $this->assertNotNull(LearningProgress::where(['student_id' => $one->id, 'activity' => 'game-hours'])->value('completed_at'));
        }
        $this->assertDatabaseHas('activity_completions', ['student_id' => $hybrid->id, 'activity_id' => $given->id]);
        $this->assertDatabaseHas('activity_completions', ['student_id' => $student->id, 'activity_id' => 0]); // on their own: their class doesn't have it

        $this->actingAs($student)->get(route('holistonomy.index'))->assertOk()->assertSeeInOrder(['Elegir bien', '¿Cuánto vale tu hora?', '¿A qué renuncias?']);
    }
}
