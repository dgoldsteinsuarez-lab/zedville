<?php

namespace Tests\Feature;

use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\LearningProgress;
use App\Models\SchoolClass;
use App\Models\Transaction1;
use App\Models\User;
use App\Services\LearningActivities;
use App\Support\Bubble;
use App\Support\Hybrid;
use App\Support\Learning;
use App\Support\Level;
use App\Support\Market;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * «The bubble» (Daniel, 2026-12-29, about the cryptocurrency of the investments): once, as an example of a bubble, with an
 * invented coin that doesn't carry Zedville's name, and never as one more thing to buy. Its texts are there in the four
 * languages and for the five levels, with every number the page counts; its figures say what they must; and its last screen
 * makes it done.
 */
class BubbleTest extends TestCase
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

    private function student(array $class = [], string $level = 'Intermediate'): User
    {
        $grade = Grade::create(['sid' => '1', 'name' => $level, 'grade_level_id' => GradeLevel::where('name', $level)->value('id')]);
        $class = SchoolClass::create($class + ['sid' => '1', 'name' => '10A', 'grade_id' => $grade->id]);

        return User::factory()->create(['role' => 4, 'sid' => '1', 'grade' => $class->id]);
    }

    public function test_every_text_and_picture_is_there_for_every_level_in_every_language(): void
    {
        // what the page counts and puts in the texts (bubble.blade.php)
        $counted = ['start_have' => ['zeds'], 'week' => ['n'], 'chart' => ['all'], 'do.buy' => ['zeds'], 'chat.cousin' => ['from', 'to'], 'chat.scam' => ['zeds'],
            'scam_do.send' => ['zeds'], 'scam_out.send' => ['zeds'], 'pop' => ['from', 'to'], 'pop_say.in' => ['top'], 'pop_scam' => ['zeds'], 'who_say' => ['few', 'many']];
        foreach (self::LOCALES as $locale) {
            app()->setLocale($locale);
            foreach ([null, 1, 2, 3, 4, 5] as $level) {
                $game = Bubble::all($level);
                foreach ($game['texts'] as $key => $text) {
                    $this->assertNotSame('', trim($text), "$locale: $key");
                    $this->assertDoesNotMatchRegularExpression('/game_bubble\.|(?<![\w:]):[a-z]{2,}/', $text, "$locale: $key");
                    preg_match_all('/(?<!&)#(?:en:)?([a-z]+)/', $text, $names);
                    $this->assertEqualsCanonicalizing($counted[$key] ?? [], array_values(array_unique($names[1])), "$locale: $key");
                }
                foreach ($game['pictures'] as $name => $picture) {
                    $this->assertNotNull($picture['src'], "the picture of $name");
                    $this->assertStringNotContainsString('game_bubble.', $picture['alt'], "$locale: what the picture of $name shows");
                }
                $this->assertSame([], array_keys(array_filter($game['icons'] + $game['faces'], 'is_null')), 'an icon that is missing');
                $lists = ['chat' => $game['chat'], 'who_opts' => array_keys(Bubble::FROM), 'signs_says' => array_keys($game['signs']), 'signs_why' => array_keys($game['signs']),
                    'past_says' => array_keys(Bubble::PAST), 'ideas' => [$game['idea']], 'ideas_say' => [$game['idea']], 'pop_say' => ['in', 'late', 'out', 'never']];
                foreach ($lists as $list => $ones) {
                    foreach ($ones as $one) {
                        $this->assertArrayHasKey("$list.$one", $game['texts'], $locale);
                    }
                }
            }
            // the coin is nobody's in particular, and never Zedville's
            $this->assertStringNotContainsStringIgnoringCase('zedcoin', json_encode(trans('game_bubble')));
        }
        $this->assertSame(['fomo', 'fomo', 'fool', 'fool'], array_map(fn ($level) => Bubble::all($level)['idea'], [null, 3, 4, 5]));
        $this->assertArrayNotHasKey('coin', Market::PLACES, 'it isn’t one more thing to buy');
    }

    public function test_a_hybrid_class_reads_the_amounts_in_each_language(): void
    {
        app()->setLocale('de');
        Hybrid::enable();
        $game = Bubble::all(3);
        $this->assertStringNotContainsString('zvhy:', json_encode($game));
        foreach (['pop_scam' => 'zeds', 'pop' => 'from', 'who_say' => 'few'] as $key => $name) {
            $this->assertStringContainsString("#$name", $game['texts'][$key], $key);
            $this->assertStringContainsString("#en:$name", $game['texts'][$key], $key);
        }
        // the same number, as each language writes it
        $this->assertSame([',', '.'], [$game['styles']['own']['dec'], $game['styles']['en']['dec']]);
    }

    public function test_its_figures_say_what_they_must(): void
    {
        // it goes up faster and faster, and in a day there is almost nothing left
        $jumps = array_map(fn ($i) => Bubble::PRICES[$i + 1] - Bubble::PRICES[$i], range(0, count(Bubble::PRICES) - 2));
        $this->assertSame($jumps, collect($jumps)->sort()->values()->all());
        $this->assertLessThan(Bubble::PRICES[0], Bubble::AFTER, 'whoever bought, even the first week, loses');
        // one message a week; and the first time nobody misses the stranger who «guarantees» double
        $this->assertCount(count(Bubble::PRICES), Bubble::CHAT);
        $this->assertLessThan(Bubble::BURSTS['first'][0], array_search('scam', array_keys(Bubble::CHAT), true) + 1);
        foreach (Bubble::BURSTS as [$from, $to]) {
            $this->assertTrue(1 < $from && $from < $to && $to <= count(Bubble::PRICES), 'there is a week more to find out that nobody knows it');
        }
        // nothing comes in from outside: what a few win is what many lose
        $this->assertSame([0, 10, 2], [array_sum(Bubble::TEN), count(Bubble::TEN), count(array_filter(Bubble::TEN, fn ($won) => $won > 0))]);
        $this->assertSame(['sure', 'hurry', 'famous'], array_keys(Bubble::SIGNS, 'bad'));
        foreach (Bubble::SOURCES as $one => [$name, $link]) {
            $this->assertNotSame('', $name, $one);
            $this->assertStringStartsWith('https://', $link, $one);
        }
    }

    public function test_it_opens_for_these_levels_and_its_last_screen_makes_it_done(): void
    {
        Carbon::setTestNow('2027-01-12 10:00');
        Level::flush();
        $student = $this->student(['default_language' => 'es']);
        $hybrid = $this->student(['default_language' => 'de', 'language_level' => 'hybrid', 'name' => '9B'], 'Rookie');
        $this->assertSame([3, 4, 5], Learning::get('game-bubble')->levels);
        // a Rookie has it when their class does
        $this->actingAs($hybrid)->get(route('holistonomy.index'))->assertOk()->assertDontSee('Die Blase');
        $given = LearningActivities::give($hybrid->gradeRelation, 'game-bubble', 'required', Carbon::parse('2027-01-01'), Carbon::parse('2027-01-31'));
        $this->get(route('holistonomy.index'))->assertOk()->assertSee('Die Blase');

        foreach ([$student, $hybrid] as $one) {
            $page = $this->actingAs($one)->get(route('holistonomy.game', 'bubble'))->assertOk()->getContent();
            $this->assertStringContainsString(route('holistonomy.index'), $page, 'the way back');
            $this->assertStringNotContainsString('zvhy:', $page, 'a hybrid text left as a code');
            $this->assertDoesNotMatchRegularExpression('/>\s*(game_\w+|learning)\.[a-z_.]+\s*</', $page);
            $this->assertDoesNotMatchRegularExpression('/>[^<{]*[\s(]:(zeds|from|to|top|few|many|n|all)\b[^<{]*</', $page, 'a text without its number');
            $this->postJson(route('holistonomy.piece', 'bubble'), ['piece' => 'pop'])->assertStatus(422);
            $this->postJson(route('holistonomy.piece', 'bubble'), ['piece' => 'end'])->assertOk()->assertJson(['count' => 1, 'needs' => 1, 'done' => true]);
            $this->assertNotNull(LearningProgress::where(['student_id' => $one->id, 'activity' => 'game-bubble'])->value('completed_at'));
        }
        $this->assertDatabaseHas('activity_completions', ['student_id' => $hybrid->id, 'activity_id' => $given->id]);
        $this->actingAs($student)->get(route('holistonomy.index'))->assertOk()->assertSeeInOrder(['Pensar a largo plazo', 'Libertad financiera', 'La burbuja']);
        // the money is pretend: nothing of theirs has moved
        $this->assertSame(0, Transaction1::whereIn('user_id', [$student->id, $hybrid->id])->count());
    }
}
