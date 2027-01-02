<?php

namespace Tests\Feature;

use App\Models\BankAccount;
use App\Models\LearningProgress;
use App\Models\SchoolClass;
use App\Models\Transaction1;
use App\Models\User;
use App\Services\LearningActivities;
use App\Support\AutomationCourses;
use App\Support\Hybrid;
use App\Support\Learning;
use App\Support\Money;
use App\Support\Swan;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * «Did you see it coming?» (Daniel, 2027-01-02): the black swan. Its texts are there in the four languages and for the five
 * levels; every decision has its consequence; the sums are right and are the ones the texts tell; the terms are the
 * economists'; and the week without banks happens in a copy: nothing in the student's account, salary or other activities
 * changes (Daniel: «pero esto tiene repercusiones para todas las demás actividades»).
 */
class SwanTest extends TestCase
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

    private function student(array $class = [], ?float $balance = null): User
    {
        $class = SchoolClass::create($class + ['sid' => '1', 'name' => '8A']);
        $student = User::factory()->create(['role' => 4, 'sid' => '1', 'grade' => $class->id]);
        if ($balance !== null) {
            BankAccount::create(['student_id' => $student->id, 'sid' => '1', 'student_name' => $student->name, 'student_email' => $student->email, 'card_pin' => '1234',
                'primary_savings_account_amount' => $balance]);
        }

        return $student;
    }

    public function test_every_text_and_picture_is_there_for_every_level_in_every_language(): void
    {
        $student = $this->student();
        // what the page counts and puts in the texts (swan.blade.php)
        $counted = ['more' => ['n'], 'week.mon.out.pizza' => ['cash'], 'week.mon.out.food' => ['cash'], 'week.thu.out.lend' => ['cash'], 'ready_n' => ['n'], 'case_n' => ['n', 'all'], 'market_opt' => ['n']];
        foreach (self::LOCALES as $locale) {
            app()->setLocale($locale);
            foreach ([null, 1, 2, 3, 4, 5] as $level) {
                $game = Swan::all($student, $level);
                foreach ($game['texts'] as $key => $text) {
                    $this->assertNotSame('', trim($text), "$locale: $key");
                    $this->assertDoesNotMatchRegularExpression('/game_swan\.|(?<![\w:]):[a-z]{2,}/', $text, "$locale: $key");
                    preg_match_all('/(?<!&)#([a-z]+)/', $text, $names);
                    $this->assertEqualsCanonicalizing($counted[$key] ?? [], array_values(array_unique($names[1])), "$locale: $key");
                }
                foreach ($game['pictures'] + $game['creatures'] as $name => $picture) {
                    $this->assertNotNull($picture['src'], "the picture of $name");
                    $this->assertStringNotContainsString('game_swan.', $picture['alt'], "$locale: what the picture of $name shows");
                }
                $this->assertSame([], array_keys(array_filter($game['icons'], 'is_null')), 'a picture that is missing');
                foreach ($game['steps'] as $step => $screens) {
                    $this->assertArrayHasKey("steps.$step", $game['texts']);
                    $this->assertNotEmpty($screens);
                }
            }
        }
        $this->assertNotNull(Learning::get('game-swan')->picture, 'its picture on the page of the games');

        // the animals are for the Intermediate and up, the stock market for the two Advance levels; without a level, all of it
        $has = fn (string $screen) => array_map(fn ($level) => in_array($screen, array_merge(...array_values(Swan::all($student, $level)['steps'])), true), [1, 2, 3, 4, 5, null]);
        $this->assertSame([false, false, true, true, true, true], $has('animals'));
        $this->assertSame([false, false, true, true, true, true], $has('mine'));
        $this->assertSame([false, false, false, true, true, true], $has('market'));
        $this->assertSame([true, true, true, true, true, true], $has('end'));
    }

    public function test_every_decision_has_its_picture_and_its_consequence(): void
    {
        $texts = Swan::all($this->student(), 5)['texts'];
        $has = fn (string ...$keys) => array_map(fn ($key) => $this->assertArrayHasKey($key, $texts), $keys);
        foreach (array_keys(Swan::START) as $one) {
            $has("start_opts.$one", "turkey_say.$one");
        }
        array_map(fn ($one) => $has("risks.$one"), array_keys(Swan::RISKS));
        array_map(fn ($one) => $has("cause.$one", "cause_say.$one"), Swan::CAUSES);
        foreach (Swan::WEEK as $day => $options) {
            $has("week.$day.title");
            $this->assertCount(3, $options);
            foreach ($options as $one => $option) {
                $has("week.$day.do.$one", "week.$day.out.$one");
                $this->assertNotNull(Swan::icon($option), "$day: $one");
            }
        }
        // one domino after another: its question, three options with the right one among them, and why not the others
        foreach (Swan::FALLS as $fall => [$icon, $options]) {
            $has("falls.$fall");
            $this->assertNotNull(Swan::icon([$icon]), $fall);
            if (!$options) {
                continue;
            }
            $has("asks.$fall", "falls_why.$fall");
            $right = array_values(array_intersect($options, [$fall, 'last']));
            $this->assertCount(1, $right, $fall);
            foreach (array_diff($options, $right) as $wrong) {
                $has("nots.$wrong", "nots_why.$wrong");
            }
        }
        foreach (Swan::LOST as $one => [$icon, $where]) {
            $has("lost_items.$one", "lost_why.$one", "lost_opts.$where");
            $this->assertNotNull(Swan::icon([$icon]), $one);
        }
        // three of the six help whatever happens: as many as the page asks for
        $this->assertCount(Swan::CHOOSE, array_filter(array_column(Swan::READY, 1)));
        foreach (Swan::READY as $one => [$icon]) {
            $has("ready_items.$one", "ready_why.$one");
            $this->assertNotNull(Swan::icon([$icon]), $one);
        }
        foreach (Swan::ANIMALS as $one) {
            $has("names.$one", "is.$one", "eg.$one", "does.$one");
        }
        foreach (Swan::CASES as $one => $right) {
            $has("cases.$one.title", "cases.$one.say", "cases.$one.clue", "cases.$one.why");
            $this->assertSame([], array_diff($right, Swan::ANIMALS));
            $this->assertNotEmpty(Swan::SOURCES[$one], "where the case of $one comes from");
        }
        array_map(fn ($one) => $has("mine_opts.$one"), array_keys(Swan::MINE));
        foreach (array_merge(...array_values(Swan::SOURCES)) as [$name, $url]) {
            $this->assertStringStartsWith('https://', $url, $name);
        }
    }

    public function test_the_sums_are_right_and_are_the_ones_the_texts_tell(): void
    {
        // whoever has an account sees what is in it, without cents; whoever has almost nothing, an example with something to lose
        $this->assertSame([1234, Swan::EXAMPLE, Swan::EXAMPLE], [Swan::balance($this->student([], 1234.56)), Swan::balance($this->student([], 12)), Swan::balance($this->student())]);
        $game = Swan::all($this->student([], 1234.56), 1);
        $this->assertSame([1234, 494, 300], [$game['balance'], $game['left'], $game['stolen']]);
        // with the PIN, never more than half, and never less than the charge that somebody else makes
        $this->assertSame([50, 300, 300], array_map([Swan::class, 'stolen'], [100, 640, 3950]));
        $this->assertGreaterThan(Swan::CHARGE, Swan::stolen(Swan::ENOUGH));
        // nobody spends more cash than they have, whatever they choose
        $this->assertGreaterThan(0, Swan::CASH + array_sum(array_map(fn ($day) => min(array_column($day, 1)), Swan::WEEK)));

        $student = $this->student();
        foreach (self::LOCALES as $locale) {
            app()->setLocale($locale);
            $texts = Swan::all($student, 5)['texts'];
            $has = fn ($key, ...$amounts) => array_map(fn ($amount) => $this->assertStringContainsString(e(Money::short($amount)), $texts[$key], "$locale: $key"), $amounts);
            $has('week.mon.say', 20);
            $has('week.mon.do.pizza', 12);
            $has('week.mon.do.food', 9);
            $has('week.thu.do.lend', 5);
            $has('week.fri.pin', 300);
            $has('week.fri.out.look', 15);
            $this->assertStringContainsString(Money::number(1000, 0), $texts['start_sub'], $locale);
            $this->assertStringContainsString(Money::number(Swan::MARKET['all'], 0), $texts['market_say'], $locale);
        }
        // one of the three guesses is the one: what is left without the ten best days is almost two thirds less
        $close = array_filter(Swan::GUESSES, fn ($guess) => abs($guess - Swan::MARKET['few']) < 500);
        $this->assertCount(1, $close);
        $this->assertEqualsWithDelta(0.65, 1 - Swan::MARKET['few'] / Swan::MARKET['all'], 0.01);
    }

    public function test_it_uses_the_economists_words(): void
    {
        $words = [
            'en' => ['black swan', 'grey rhino', 'bank run', 'barter', 'promissory note', 'credit'],
            'es' => ['cisne negro', 'rinoceronte gris', 'pánico bancario', 'trueque', 'pagaré', 'crédito'],
            'fr' => ['cygne noir', 'rhinocéros gris', 'panique bancaire', 'troc', 'reconnaissance de dette', 'crédit'],
            'de' => ['schwarzer schwan', 'graues nashorn', 'bank-run', 'tauschhandel', 'schuldschein', 'kredit'],
        ];
        foreach ($words as $locale => $terms) {
            foreach (array_combine(['names.black', 'names.grey', 'week.wed.term', 'week.thu.out.swap', 'week.thu.out.lend', 'week.mon.out.tab'], $terms) as $key => $word) {
                $this->assertStringContainsStringIgnoringCase($word, __("game_swan.$key", [], $locale), "$locale: $key");
            }
        }
    }

    /** Daniel, 2027-01-02: «pero esto tiene repercusiones para todas las demás actividades». */
    public function test_the_week_without_banks_touches_nothing_of_the_student(): void
    {
        $student = $this->student([], 1234.56);
        $before = BankAccount::where('student_id', $student->id)->first()->getAttributes();
        $moves = Transaction1::count();

        $page = $this->actingAs($student)->get(route('holistonomy.game', 'swan'))->assertOk()->assertSee(__('game_swan.only'))->getContent();
        $this->postJson(route('holistonomy.piece', 'swan'), ['piece' => 'end'])->assertOk();

        $this->assertSame($before, BankAccount::where('student_id', $student->id)->first()->getAttributes());
        $this->assertSame($moves, Transaction1::count());
        // what they write or choose stays on their screen: the page has no form of its own and sends its last piece only
        preg_match('/<div[^>]+x-data="zswSwan.*?<script/s', $page, $activity);
        $this->assertNotEmpty($activity);
        $this->assertStringNotContainsString('<form', $activity[0]);
        $this->assertSame(1, substr_count(file_get_contents(resource_path('views/education/holistonomy/swan.blade.php')), 'zgPiece('));
    }

    /** Daniel, 2027-01-02: «no hace falta que cambies trade routes, deja esto para todos como opcional». */
    public function test_the_automation_gives_it_once_in_each_course_and_always_as_optional(): void
    {
        foreach ([1, 2] as $order) {
            foreach (array_keys(AutomationCourses::names($order)) as $course) {
                foreach (array_keys(AutomationCourses::VISITS) as $minutes) {
                    $given = array_filter(array_map(fn ($n) => AutomationCourses::month($order, $course, $n, $minutes)['learn:game-swan'] ?? null, range(1, 10)));
                    $this->assertSame(['optional'], array_values($given), "level $order, $course, $minutes minutes");
                }
            }
        }
        // and what was Required before it came still is
        $this->assertSame('required', AutomationCourses::month(1, AutomationCourses::FIRST, 10, 60)['learn:game-routes']);
        $second = AutomationCourses::month(2, AutomationCourses::PISA, 9, 60);
        $this->assertSame(['required', 'required'], [$second['task:task_17'], $second[AutomationCourses::MATCH]]);
    }

    public function test_it_opens_for_every_level_and_its_last_screen_makes_it_done(): void
    {
        Carbon::setTestNow('2027-01-10 10:00');
        $student = $this->student(['default_language' => 'es']);
        $hybrid = $this->student(['default_language' => 'de', 'language_level' => 'hybrid', 'name' => '8B']);
        $given = LearningActivities::give($hybrid->gradeRelation, 'game-swan', 'required', Carbon::parse('2027-01-01'), Carbon::parse('2027-01-31'));
        foreach ([$student, $hybrid] as $one) {
            $page = $this->actingAs($one)->get(route('holistonomy.game', 'swan'))->assertOk()->getContent();
            $this->assertStringNotContainsString('zvhy:', $page, 'a hybrid text left as a code');
            $this->assertDoesNotMatchRegularExpression('/>\s*(game_\w+|learning)\.[a-z_.]+\s*</', $page);
            $this->postJson(route('holistonomy.piece', 'swan'), ['piece' => 'week'])->assertStatus(422);
            $this->postJson(route('holistonomy.piece', 'swan'), ['piece' => 'end'])->assertOk()->assertJson(['count' => 1, 'needs' => 1, 'done' => true]);
            $this->assertNotNull(LearningProgress::where(['student_id' => $one->id, 'activity' => 'game-swan'])->value('completed_at'));
        }
        $this->assertDatabaseHas('activity_completions', ['student_id' => $hybrid->id, 'activity_id' => $given->id]);
        $this->assertSame([1, 2, 3, 4, 5], Learning::get('game-swan')->levels);
    }
}
