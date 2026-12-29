<?php

namespace Tests\Feature;

use App\Models\BankAccount;
use App\Models\LearningProgress;
use App\Models\SchoolClass;
use App\Models\User;
use App\Services\LearningActivities;
use App\Support\Hybrid;
use App\Support\Learning;
use App\Support\Machines;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Arr;
use Tests\TestCase;

/**
 * "What about my job?" (Daniel, 2026-12-29: «incluir qué opinaron ciertas personas cuando se inventó la rueda o la máquina
 * de hacer ropa, según se explica en el libro Por qué fracasan los países»). Its texts are there in the four languages and
 * for the five levels, each stop with what is asked, what is found out and who speaks; its figures are the ones of its
 * sources and the same in every language; and it comes after artificial intelligence in the domino effect.
 */
class MachinesTest extends TestCase
{
    use RefreshDatabase;

    private const LOCALES = ['en', 'es', 'fr', 'de'];

    protected function tearDown(): void
    {
        Hybrid::enable(false);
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
        foreach (self::LOCALES as $locale) {
            foreach ([false, true] as $hybrid) {
                app()->setLocale($locale);
                Hybrid::enable($hybrid);
                foreach ([null, 1, 2, 3, 4, 5] as $level) {
                    $game = Machines::all($level);
                    $texts = $game['texts'];
                    foreach ($texts as $key => $text) {
                        $this->assertNotSame('', trim($text), "$locale: $key");
                        $this->assertDoesNotMatchRegularExpression('/game_machines\.|zvhy:|(?<!&)#|(?<![\w:]):[a-z]{2,}/', $text, "$locale: $key");
                    }
                    foreach ($game['pictures'] as $name => $picture) {
                        $this->assertNotNull($picture['src'], "the picture of $name");
                        $this->assertStringNotContainsString('game_machines.', $picture['alt'], "$locale: what the picture of $name shows");
                    }
                    $this->assertSame([], array_keys(array_filter($game['icons'], 'is_null')), 'a picture that is missing');

                    // each stop: its name on the line, when it was, what can be answered and what is found out
                    foreach (array_keys(Machines::STOPS) as $stop) {
                        $this->assertArrayHasKey("stops.$stop", $texts);
                    }
                    foreach (Machines::OPTIONS as $screen => $options) {
                        foreach (array_keys($options) as $one) {
                            $this->assertArrayHasKey(['start' => "think.$one", 'mine' => "mine.$one"][$screen] ?? "{$screen}_opts.$one", $texts);
                        }
                        if (!in_array($screen, ['start', 'mine'], true)) {
                            $this->assertArrayHasKey("when.$screen", $texts);
                            $found = isset(Machines::RIGHT[$screen]) ? ['right', 'wrong'] : array_keys($options);
                            foreach ($found as $one) {
                                $this->assertArrayHasKey("{$screen}_found.$one", $texts);
                            }
                            $this->assertArrayHasKey($screen === 'today' ? 'today_say.help' : "{$screen}_say", $texts);
                        }
                    }
                    foreach (array_keys(Machines::OPTIONS['start']) as $one) {
                        $this->assertArrayHasKey("end_first.$one", $texts, 'what they thought at the start');
                    }
                    foreach (collect(Machines::SPEAKERS)->flatMap(fn ($some) => array_column($some, 0))->merge(array_diff(array_keys(Machines::VOICES), ['mine']))->all() as $who) {
                        $this->assertArrayHasKey("bubble.$who", $texts, "$who has nothing to say");
                    }
                    $this->assertArrayHasKey('idea.' . $game['idea'], $texts);
                    $this->assertArrayHasKey('idea_say.' . $game['idea'], $texts);
                }
            }
        }
        $this->assertSame(['tech', 'destruction', 'structural'], [Machines::all(1)['idea'], Machines::all(3)['idea'], Machines::all(5)['idea']]);
        foreach (Machines::RIGHT as $screen => $right) {
            $this->assertArrayHasKey($right, Machines::OPTIONS[$screen], 'the right answer can be chosen');
        }
        $this->assertSame([], array_diff(array_values(array_filter(Machines::SCREENS)), array_keys(Machines::STOPS)));
    }

    public function test_the_figures_are_the_ones_of_their_sources_in_every_language(): void
    {
        // 14 h 26 min and 1 h 16 min to sew a shirt, measured in 1861
        $this->assertEqualsWithDelta([14 + 26 / 60, 1 + 16 / 60], array_values(Machines::SHIRT), .01);
        // six little clerks, twelve and seven, of fifty thousand each; and seventeen jobs and nine, of ten million
        $game = Machines::all(1);
        $this->assertSame([1970 => 6, 2010 => 12, 2024 => 7], $game['bank']);
        $this->assertSame($game['bank'][2010], Machines::GUESSES[Machines::RIGHT['bank']], 'the right guess is what happened');
        $this->assertSame(['new' => 17, 'gone' => 9], $game['world']);

        $figures = fn ($text) => (int) preg_replace('/\D/u', '', $text);
        foreach (self::LOCALES as $locale) {
            app()->setLocale($locale);
            $say = fn ($key) => $figures(__("game_machines.$key"));
            $this->assertSame(Machines::FRAMES * 1000, $say('frames_opts.many'), $locale);
            $this->assertSame(1000, $say('frames_key'), $locale);
            $this->assertSame(Machines::EACH, $say('bank_key'), $locale);
            foreach (Machines::BANK as $year => $people) {
                $this->assertSame((int) round($people, -4) === 350000 ? 350000 : $people, $say("bank_years.$year"), "$locale: $year");
            }
            foreach (Machines::GUESSES as $one => $people) {
                $this->assertSame($people * Machines::EACH, $say("bank_opts.$one"), "$locale: $one");
            }
            foreach (Machines::WORLD as $one => $millions) {
                $this->assertSame($millions, $say("world_n.$one"), "$locale: $one");
            }
            // what the queen «answered» is one of the three sentences, and the one heard over the picture
            $this->assertSame(__('game_machines.lee_opts.poor'), __('game_machines.bubble.lee'), $locale);
        }
        foreach (Machines::SOURCES as $screen => $sources) {
            $this->assertArrayHasKey($screen, Machines::SCREENS);
            foreach ($sources as [$name, $link]) {
                $this->assertNotSame('', $name, $screen);
                $this->assertStringStartsWith('https://', $link, $screen);
            }
        }
        // wherever something is said to have happened there is a source
        $this->assertSame([], array_diff(array_keys(array_filter(Machines::SCREENS)), array_keys(Machines::SOURCES), ['today']));
    }

    public function test_it_comes_after_artificial_intelligence_and_its_last_screen_makes_it_done(): void
    {
        Carbon::setTestNow('2026-12-10 10:00');
        $student = $this->student(['default_language' => 'es']);
        $hybrid = $this->student(['default_language' => 'de', 'language_level' => 'hybrid', 'name' => '9B']);
        $given = LearningActivities::give(SchoolClass::find($hybrid->grade), 'game-machines', 'required', Carbon::parse('2026-12-01'), Carbon::parse('2026-12-31'));

        foreach ([$student, $hybrid] as $one) {
            // the domino of artificial intelligence leads to it
            $this->actingAs($one)->get(route('holistonomy.game', 'domino'))->assertOk()->assertSee("x-show=\"chain?.key === 'ai'\" href=\"" . Learning::url('game-machines') . '"', false);

            $page = $this->get(route('holistonomy.game', 'machines'))->assertOk()->assertSee(route('holistonomy.index'))->getContent();
            $this->assertStringNotContainsString('zvhy:', $page, 'a hybrid text left as a code');
            $this->assertDoesNotMatchRegularExpression('/>\s*(game_\w+|learning)\.[a-z_.]+\s*</', $page);
            foreach (Arr::flatten(Machines::SOURCES) as $source) {
                $this->assertStringContainsString(e($source), $page);
            }
            $this->postJson(route('holistonomy.piece', 'machines'), ['piece' => 'rome'])->assertStatus(422);
            $this->postJson(route('holistonomy.piece', 'machines'), ['piece' => 'end'])->assertOk()->assertJson(['count' => 1, 'needs' => 1, 'done' => true]);
            $this->assertNotNull(LearningProgress::where(['student_id' => $one->id, 'activity' => 'game-machines'])->value('completed_at'));
        }
        $this->assertDatabaseHas('activity_completions', ['student_id' => $hybrid->id, 'activity_id' => $given->id]);
        $this->actingAs($student)->get(route('holistonomy.index'))->assertOk()->assertSeeInOrder(['Empresas e inventos', '¿Y mi trabajo?']);
    }

    public function test_every_game_ends_with_the_way_back_to_holistonomy(): void
    {
        // «when finishing an activity, the student should see a tap to go back to the main page of Holistonomia»: once over
        // the game and once at its end
        $student = $this->student();
        // «A treat every month» needs an account to pay from
        BankAccount::firstOrCreate(['student_id' => $student->id], ['sid' => 1, 'student_name' => $student->name, 'student_email' => $student->email,
            'card_pin' => '1234', 'is_open_emergency_account' => 0, 'is_open_money_market_account' => 0]);
        foreach (Learning::all('game') as $key => $game) {
            $page = $this->actingAs($student)->get(Learning::url($key))->assertOk()->getContent();
            $this->assertSame(2, substr_count($page, '<a class="st-btn st-btn--soft" href="' . route('holistonomy.index') . '">'), $key);
        }
    }
}
