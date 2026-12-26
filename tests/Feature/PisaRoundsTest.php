<?php

namespace Tests\Feature;

use App\Models\CalendarEvent;
use App\Models\CurriculumItem;
use App\Models\FinheroLibraryModule;
use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\SchoolClass;
use App\Models\User;
use App\Services\AutomationActivities;
use App\Services\LearningActivities;
use App\Support\Learning;
use App\Support\Maths;
use App\Support\PisaRounds;
use Carbon\Carbon;
use Database\Seeders\PisaPracticeContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * The PISA practice by topic (Daniel, 2026-12-25: «deberíamos hacer el segundo año de Rookie con un peso mayor en
 * PISA»): twenty-one rounds of two activities that are given to a class like any other.
 */
class PisaRoundsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-12-10 10:00');
        $this->seed(PisaPracticeContentSeeder::class);
    }

    protected function tearDown(): void
    {
        app()->setLocale('en');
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

    private function give(User $student, string $round): CalendarEvent
    {
        return LearningActivities::give(SchoolClass::find($student->grade), 'pisa-' . $round, 'required', Carbon::parse('2026-12-01'), Carbon::parse('2026-12-31'));
    }

    /** Hands an activity in, every answer right or every answer wrong. */
    private function handIn(User $student, CurriculumItem $item, bool $right, string $round = '')
    {
        $answers = $item->questions()->with('options')->get()->mapWithKeys(fn ($question) => [$question->id => $question->options->firstWhere('is_correct', $right)->id])->all();

        return $this->actingAs($student)->post(route('academy.item.submit', ['item' => $item] + ($round ? ['round' => $round] : [])), ['answers' => $answers])->assertOk();
    }

    public function test_every_practice_activity_is_in_one_round_the_easier_one_first(): void
    {
        $practice = CurriculumItem::where('is_real_exam', false)->whereNotNull('pisa_proficiency_level_id')->get();
        $this->assertCount(42, $practice);
        $this->assertSame([], $practice->whereNull('pisa_round')->pluck('title')->all());
        $this->assertNull(CurriculumItem::where('is_real_exam', true)->value('pisa_round'));

        $this->assertCount(21, PisaRounds::all());
        foreach (PisaRounds::all() as $key => $round) {
            $items = PisaRounds::items($key);
            $this->assertEqualsCanonicalizing($round->titles, $items->pluck('title')->all(), $key);
            $this->assertLessThanOrEqual($items[1]->pisaLevel->sort_order, $items[0]->pisaLevel->sort_order, $key);
            $this->assertArrayHasKey($round->group, PisaRounds::GROUPS);
            $this->assertSame(2, Learning::get('pisa-' . $key)->needs);
        }
        // a round's fifteen minutes at most, and every PISA level has a place in them
        $this->assertLessThanOrEqual(15, collect(PisaRounds::all())->max('minutes'));
        $this->assertEqualsCanonicalizing(['<1', '1', '2', '3', '4', '5'], collect(PisaRounds::levels())->flatten()->unique()->values()->all());
    }

    /** Daniel: Zedville itself teaches everything a PISA question asks. */
    public function test_what_a_round_needs_is_in_zedville(): void
    {
        $this->seedLibrary();
        $all = AutomationActivities::flat(AutomationActivities::catalogue(2));
        foreach (PisaRounds::all() as $key => $round) {
            $this->assertNotEmpty(array_merge($round->maths, $round->taught), $key);
            foreach ($round->maths as $lesson) {
                $this->assertArrayHasKey($lesson, Maths::all(), $key);
            }
            foreach (array_merge($round->taught, $round->junior) as $code) {
                $this->assertArrayHasKey($code, $all, $key);
            }
        }
    }

    public function test_the_rounds_say_the_same_in_every_language(): void
    {
        foreach (['en', 'es', 'fr', 'de'] as $locale) {
            app()->setLocale($locale);
            foreach (array_keys(PisaRounds::all()) as $key) {
                $this->assertStringNotContainsString('pisa_rounds.', Learning::name('pisa-' . $key), "$locale $key");
                $facts = __('pisa_rounds.facts.' . $key);
                $this->assertIsArray($facts, "$locale $key");
                $this->assertCount(3, $facts, "$locale $key");
            }
        }
    }

    public function test_the_student_does_the_round_of_their_class(): void
    {
        $student = $this->student();
        $event = $this->give($student, 'prices');
        [$first, $second] = PisaRounds::items('prices')->all();

        // on the board, on the PISA page and in the list of topics
        $this->actingAs($student)->get(route('education.educational_finance_department'))->assertOk()->assertSee('PISA: Compare prices');
        $this->get(route('pisa.index'))->assertOk()->assertSee('▶ Compare prices')->assertSee(route('pisa.round', 'prices'))->assertSee('By topic');
        $this->get(route('pisa.rounds'))->assertOk()->assertSee('is-mine', false)->assertSee('From your class');
        $this->get(route('pisa.round', 'prices'))->assertOk()->assertSee('Price ÷ amount')->assertSee($first->title)->assertSee($second->title)->assertSee('0 of 2');

        // the first one, all wrong: what counts is handing it in
        $this->get(route('academy.item', ['item' => $first, 'round' => 'prices']))->assertOk()->assertSee(route('pisa.round', 'prices'));
        $this->handIn($student, $first, false, 'prices')->assertSee(route('academy.item', ['item' => $second, 'round' => 'prices']));
        $this->assertFalse(DB::table('activity_completions')->where('activity_id', $event->id)->exists());
        $this->get(route('pisa.round', 'prices'))->assertSee('1 of 2');
        // again: still one of the two
        $this->handIn($student, $first, true, 'prices');
        $this->assertFalse(DB::table('activity_completions')->where('activity_id', $event->id)->exists());

        // the second one, and it is done
        $this->handIn($student, $second, true, 'prices')->assertSee(route('pisa.round', 'prices'));
        $this->assertTrue(DB::table('activity_completions')->where('student_id', $student->id)->where('activity_id', $event->id)->exists());
        $this->assertCount(0, $this->get(route('education.educational_finance_department'))->assertOk()->viewData('learningActivities'));
        $this->get(route('pisa.index'))->assertDontSee('▶ Compare prices');
    }

    public function test_the_path_by_levels_counts_for_the_round_too(): void
    {
        $student = $this->student();
        $event = $this->give($student, 'loans');
        foreach (PisaRounds::items('loans') as $item) {
            $this->handIn($student, $item, false);
        }
        $this->assertTrue(DB::table('activity_completions')->where('student_id', $student->id)->where('activity_id', $event->id)->exists());

        // the round of another activity in the address is not believed
        [$item] = PisaRounds::items('prices')->all();
        $this->get(route('academy.item', ['item' => $item, 'round' => 'loans']))->assertOk()->assertDontSee(route('pisa.round', 'loans'));
    }

    public function test_an_activity_that_is_switched_off_is_not_asked_for(): void
    {
        $student = $this->student();
        $event = $this->give($student, 'debt');
        [$first, $second] = PisaRounds::items('debt')->all();
        $second->update(['is_active' => false]);
        $this->actingAs($student)->get(route('pisa.round', 'debt'))->assertOk()->assertDontSee($second->title)->assertSee('0 of 1');
        $this->handIn($student, $first, true, 'debt');
        $this->assertTrue(DB::table('activity_completions')->where('activity_id', $event->id)->exists());

        $first->update(['is_active' => false]);
        $this->assertNull(Learning::get('pisa-debt'));
        $this->assertArrayNotHasKey('pisa-debt', Learning::all('pisa'));
        $this->get(route('pisa.round', 'debt'))->assertNotFound();
        $this->get(route('pisa.rounds'))->assertOk()->assertDontSee(route('pisa.round', 'debt'));
        // the class's calendar and its board stay standing
        $this->get(route('education.educational_finance_department'))->assertOk();
        $this->get(route('education.calendar'))->assertOk();
    }

    public function test_every_round_opens_in_every_language_and_in_a_hybrid_class(): void
    {
        foreach ([['es', 'standard'], ['fr', 'standard'], ['de', 'standard'], ['es', 'hybrid'], ['en', 'beginner']] as [$locale, $kind]) {
            $student = $this->student('Rookie', ['default_language' => $locale, 'language_level' => $kind, 'language_mode' => 'locked']);
            $this->actingAs($student)->get(route('pisa.rounds'))->assertOk()->assertDontSee('pisa_rounds.');
            foreach (['prices', 'pay', 'risk'] as $round) {
                $this->get(route('pisa.round', $round))->assertOk()->assertDontSee('pisa_rounds.');
            }
        }
    }

    public function test_the_admin_gives_the_rounds_and_reads_what_to_teach_before(): void
    {
        $this->seedLibrary();
        $student = $this->student();
        $admin = User::factory()->create(['role' => 1]);
        $rookie = GradeLevel::where('name', 'Rookie')->value('id');
        $page = $this->actingAs($admin)->get(route('admin.learning.index', ['pisa', 'level' => $rookie]))->assertOk()
            ->assertSee('PISA practice')->assertSee('Debt and risk')->assertSee('Teach first')->assertSee('Module lib_rookie_3 (Library)')->assertSee('PISA level 1');
        $this->assertSame(21, $page->viewData('items')->count());

        $this->post(route('admin.learning.store', 'pisa'), ['classes' => [$student->grade], 'activities' => ['learn:pisa-prices', 'learn:pisa-loans'], 'position' => 'required', 'first' => '2026-12-10', 'last' => '2026-12-31'])->assertSessionHas('success');
        $this->assertEqualsCanonicalizing(['pisa-prices', 'pisa-loans'], CalendarEvent::where('classId', $student->grade)->pluck('title')->all());

        $this->actingAs(User::factory()->create(['role' => 3, 'sid' => '1']))->get(route('admin.learning.index', 'pisa'))->assertForbidden();
    }

    /** The Library's modules are put there by a seeder: here, the ones the rounds name. */
    private function seedLibrary(): void
    {
        foreach (collect(PisaRounds::all())->flatMap(fn ($round) => array_merge($round->taught, $round->junior))->unique()->filter(fn ($code) => str_starts_with($code, 'library:')) as $code) {
            $key = substr($code, 8);
            FinheroLibraryModule::where('module_key', $key)->exists() ?: FinheroLibraryModule::create(['module_key' => $key, 'title' => 'Module ' . $key, 'icon' => '📘', 'sort_order' => 1, 'lesson' => []]);
        }
    }
}
