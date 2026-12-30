<?php

namespace Tests\Feature;

use App\Models\CalendarEvent;
use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\LearningProgress;
use App\Models\SchoolClass;
use App\Models\User;
use App\Services\AutomationActivities;
use App\Services\LearningActivities;
use App\Support\Hybrid;
use App\Support\Learning;
use App\Support\Talks;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * The Language School (Daniel, 2026-12-28): illustrated conversations about money, in the four languages and at two
 * levels, in which the student decides three times; for every level, and to give to a class.
 */
class TalksTest extends TestCase
{
    use RefreshDatabase;

    private const LOCALES = ['en', 'es', 'fr', 'de'];

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-12-10 10:00');
    }

    protected function tearDown(): void
    {
        app()->setLocale('en');
        Hybrid::enable(false);
        parent::tearDown();
    }

    private function student(string $level = 'Rookie', array $class = []): User
    {
        $grade = Grade::create(['sid' => '1', 'name' => $level . ' ' . uniqid(), 'grade_level_id' => GradeLevel::where('name', $level)->value('id'), 'start_month' => 9]);
        $class = SchoolClass::create($class + ['sid' => '1', 'name' => 'C' . $grade->id, 'grade_id' => $grade->id]);
        $user = User::factory()->create(['role' => 4, 'sid' => '1', 'grade' => $class->id, 'created_at' => '2026-10-01']);
        $this->finishActivation($user);

        return $user;
    }

    public function test_every_conversation_says_the_same_in_the_four_languages(): void
    {
        $this->assertCount(8, Talks::keys());
        foreach (Talks::keys() as $scene) {
            $lines = collect(Talks::script($scene))->flatten();
            $this->assertSame(Talks::ASKS, $lines->filter(fn ($who) => $who === '?')->count(), $scene);
            $said = $lines->count() - Talks::ASKS;
            foreach (self::LOCALES as $locale) {
                $all = trans('talks.scenes.' . $scene, [], $locale);
                $where = "$scene, $locale";
                $this->assertCount($said, $all['lines'], $where);
                $this->assertCount(Talks::ASKS, $all['ask'], $where);
                $this->assertCount(5, $all['words'], $where);
                foreach (Talks::LEVELS as $column => $level) {
                    $text = implode(' ', array_column($all['lines'], $column));
                    preg_match_all('/<(\d) /', $text, $words);
                    $this->assertEqualsCanonicalizing(range(1, 5), array_values(array_unique(array_map('intval', $words[1]))), "$where, $level: a key word that nobody says");
                    // the same amounts as in English, line by line
                    foreach ($all['lines'] as $n => $line) {
                        $this->assertSame($this->amounts(trans("talks.scenes.$scene.lines.$n", [], 'en')[$column]), $this->amounts($line[$column]), "$where, $level, line $n");
                    }
                }
            }
        }
    }

    private function amounts(string $text): array
    {
        preg_match_all('/\{([\d.]+)\}/', $text, $all);
        sort($all[1]);

        return $all[1];
    }

    public function test_every_option_has_its_text_and_its_picture(): void
    {
        foreach (Talks::keys() as $scene) {
            $right = Talks::right($scene);
            foreach (Talks::LEVELS as $level) {
                $play = Talks::play($scene, $level);
                $this->assertCount(3, array_filter($play['pictures']), $scene . ': its three pictures');
                $this->assertNotContains(null, $play['faces'], $scene . ': a face is missing');
                $this->assertNotNull(Learning::get('talk-' . $scene)->picture, $scene);
                foreach (self::LOCALES as $locale) {
                    foreach ($play['texts'][$locale]['options'] as $ask => $options) {
                        $this->assertArrayHasKey($right[$ask], $options);
                        foreach ($options as $option) {
                            $this->assertNotSame('', $option['label'], "$scene, $locale");
                            $this->assertTrue($option['big'] || $option['picture'] || $option['money'] || $option['digits'], "$scene, $locale: {$option['label']} has no picture");
                        }
                    }
                    $this->assertDoesNotMatchRegularExpression('/[{}|]|&lt;|talks\.|shop\./', implode(' ', \Illuminate\Support\Arr::flatten($play['texts'][$locale])), "$scene, $locale: a mark left in a text");
                }
            }
        }
    }

    public function test_the_right_answers_agree_with_the_figures(): void
    {
        $figures = fn ($scene) => collect(Talks::texts($scene, 'easy', 'en')['options']);
        // the pack that costs less per kilo or litre
        $this->assertSame([["Ƶ\u{00A0}1.20", "150\u{00A0}g", "Ƶ\u{00A0}8.00/kg"], ["Ƶ\u{00A0}2.70", "300\u{00A0}g", "Ƶ\u{00A0}9.00/kg"]], array_column($figures('party')[0], 'tag'));
        $this->assertEqualsWithDelta(8, 1.2 / .15, .001);
        $this->assertEqualsWithDelta(9, 2.7 / .3, .001);
        $this->assertLessThan(2 * 2.7, 4 * 1.2);
        $this->assertEqualsWithDelta(1.4, .7 / .5, .001);
        $this->assertEqualsWithDelta(1.27, 1.9 / 1.5, .005);
        $this->assertSame("1,90\u{00A0}Ƶ", Talks::texts('match', 'easy', 'es')['options'][0][1]['tag'][0]);
        $this->assertSame("1,5\u{00A0}L", Talks::texts('match', 'easy', 'es')['options'][0][1]['tag'][1]);
        // what fits in the budget, what is enough to pay, 25% off, a year of insurance
        $this->assertSame([0, 1, 1], Talks::right('party'));
        $this->assertSame([5], $figures('match')[1][Talks::right('match')[1]]['money']);
        $this->assertSame("Ƶ\u{00A0}30", $figures('jacket')[0][Talks::right('jacket')[0]]['label']);
        $this->assertSame("Ƶ\u{00A0}72", $figures('bike')[0][Talks::right('bike')[0]]['label']);
        $this->assertSame("Ƶ\u{00A0}50", $figures('bike')[1][Talks::right('bike')[1]]['label']);
    }

    public function test_the_school_opens_them_to_every_level_in_the_four_languages(): void
    {
        foreach (['Junior', 'Rookie', 'Intermediate', 'Advance', 'Advance Economist'] as $level) {
            $student = $this->student($level);
            $this->actingAs($student)->get(route('academy.index'))->assertOk()->assertSee(route('academy.talks'));
            $this->get(route('academy.talks'))->assertOk()->assertSee('A party on a budget');
        }
        foreach (self::LOCALES as $locale) {
            foreach (Talks::LEVELS as $talkLevel) {
                foreach (Talks::keys() as $scene) {
                    $this->get(route('academy.talks.talk', ['scene' => $scene, 'lang' => $locale, 'level' => $talkLevel]))->assertOk()->assertViewHas('lang', $locale)->assertViewHas('level', $talkLevel);
                }
                $this->get(route('academy.talks', ['lang' => $locale, 'level' => $talkLevel]))->assertOk()->assertSee(__('learning.names.talk-party', [], $locale));
            }
        }
        $this->get('/academy/language-school/nothing')->assertNotFound();
        $this->get('/academy/language-school/party?lang=xx&level[]=1')->assertOk()->assertViewHas('lang', 'en');
    }

    public function test_it_begins_with_the_language_and_the_level_of_the_class(): void
    {
        $open = fn (array $class, string $query = '') => $this->actingAs($this->student('Rookie', $class))->get('/academy/language-school/party' . $query)->assertOk();

        $open(['default_language' => 'de', 'language_level' => 'standard'])->assertViewHas('lang', 'de')->assertViewHas('level', 'full')->assertViewHas('help', '');
        $open(['default_language' => 'es', 'language_level' => 'beginner'])->assertViewHas('lang', 'es')->assertViewHas('level', 'easy')->assertViewHas('help', '');
        // another language opens in simple words, with the class's own under each line, until the student asks for more
        $page = $open(['default_language' => 'es', 'language_level' => 'standard'], '?lang=en')->assertViewHas('lang', 'en')->assertViewHas('level', 'easy')->assertViewHas('help', 'es')->getContent();
        $this->assertStringContainsString('lang=es"', $page, 'going back to Spanish carries no level that nobody chose');
        $open(['default_language' => 'es', 'language_level' => 'standard'], '?lang=en&level=full')->assertViewHas('level', 'full')->assertSee('lang=es&amp;level=full', false);
        // a hybrid class has the English under each line, and the conversation itself is never mixed with it
        $page = $open(['default_language' => 'fr', 'language_level' => 'hybrid'])->getContent();
        $this->assertStringContainsString('\u0022lang\u0022:\u0022fr\u0022,\u0022help\u0022:\u0022en\u0022', $page);
        $this->assertStringNotContainsString('zvhy', $page);
        $this->assertStringNotContainsString('hy-', substr($page, strpos($page, '\u0022script\u0022'), 9000));
        // and only what is needed around it
        $this->assertStringNotContainsString(__('learning.what.talk-party', [], 'en'), $page);
        $this->get('/academy/language-school')->assertOk()->assertDontSee(__('talks.lead', [], 'en'))->assertDontSee(__('learning.what.talk-party', [], 'en'));
    }

    public function test_three_decisions_finish_it_for_the_class(): void
    {
        $student = $this->student();
        $class = SchoolClass::find($student->grade);
        AutomationActivities::give($class, 'learn:talk-account', 'required', now(), now()->endOfMonth(), 1);
        $event = CalendarEvent::where('classId', $class->id)->where('title', 'talk-account')->firstOrFail();
        $this->assertSame(['talk-account'], LearningActivities::toDo($student)->pluck('title')->all());

        $this->actingAs($student)->get('/academy/language-school')->assertOk()->assertSee(__('learning.yours'));
        $say = fn ($piece, $right = true) => $this->postJson('/academy/language-school/account', ['piece' => $piece, 'right' => $right]);
        $say('1')->assertOk()->assertJson(['count' => 1, 'needs' => 3, 'done' => false]);
        $say('2', false)->assertJson(['count' => 2, 'done' => false]);
        $say('4')->assertStatus(422);
        $say('3')->assertJson(['count' => 3, 'done' => true]);
        $this->assertTrue(DB::table('activity_completions')->where('student_id', $student->id)->where('activity_id', $event->id)->exists());
        $this->assertSame(2, LearningProgress::where('student_id', $student->id)->where('activity', 'talk-account')->first()->right());
        $this->get('/academy/language-school')->assertSee('✓ Done');
        $this->assertSame('Language School: A bank account', Learning::title('talk-account'));
    }

    public function test_the_admin_gives_them_from_the_level_and_the_automation_has_them(): void
    {
        $class = SchoolClass::find($this->student('Junior')->grade);
        $level = GradeLevel::where('name', 'Junior')->value('id');
        $admin = User::factory()->create(['role' => 1]);
        $page = route('admin.learning.index', 'talks') . '?level=' . $level;
        $this->actingAs($admin)->withSession(['selected_school' => '1'])->get($page)->assertOk()->assertSee('Language School')->assertSee('The strange call');
        $this->post(route('admin.learning.store', 'talks'), ['classes' => [$class->id], 'activities' => ['learn:talk-party', 'learn:talk-fraud'], 'position' => 'required', 'first' => '2026-12-10', 'last' => '2026-12-31'])
            ->assertSessionHasNoErrors()->assertRedirect();
        $this->assertSame(2, CalendarEvent::where('classId', $class->id)->whereIn('title', ['talk-party', 'talk-fraud'])->where('position', 'required')->count());
        $this->assertCount(8, AutomationActivities::catalogue(1)['Language School']);

        // a tutor doesn't give them
        $this->actingAs(User::factory()->create(['role' => 3, 'sid' => '1']))->get($page)->assertForbidden();
    }
}
