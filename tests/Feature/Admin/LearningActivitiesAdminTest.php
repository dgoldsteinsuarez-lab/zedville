<?php

namespace Tests\Feature\Admin;

use App\Http\Controllers\Admin\LearningActivityController;
use App\Models\CalendarEvent;
use App\Models\FinheroLibraryModule;
use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\SchoolClass;
use App\Models\User;
use App\Services\AutomationActivities;
use App\Services\SpendingAutomation;
use App\Support\IbEconomics;
use App\Support\Learning;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Giving the games, the maths and the IB economics (Daniel, 2026-12-25): «debes crear una forma fácil y cronológica,
 * según el progreso del IB, para que el mismo tutor o profesor de economía pueda asignar él mismo estas tareas,
 * todas las que quiera que estén relacionadas».
 */
class LearningActivitiesAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-12-10 10:00');
    }

    private function classAt(string $level, string $name): SchoolClass
    {
        $grade = Grade::create(['sid' => '1', 'name' => 'Grade ' . $name, 'grade_level_id' => GradeLevel::where('name', $level)->value('id'), 'start_month' => 9]);

        return SchoolClass::create(['sid' => '1', 'name' => $name, 'grade_id' => $grade->id]);
    }

    private function level(string $name): int
    {
        return (int) GradeLevel::where('name', $name)->value('id');
    }

    private function form(array $classes, array $activities, array $more = []): array
    {
        return $more + ['classes' => array_map(fn ($class) => $class->id, $classes), 'activities' => $activities, 'position' => 'required', 'first' => '2026-12-10', 'last' => '2026-12-31'];
    }

    public function test_the_super_admin_gives_several_games_to_several_classes_at_once(): void
    {
        [$a, $b, $c] = [$this->classAt('Rookie', '9A'), $this->classAt('Rookie', '9B'), $this->classAt('Advance', '11A')];
        $admin = User::factory()->create(['role' => 1]);
        $page = $this->actingAs($admin)->get(route('admin.learning.index', ['games', 'level' => $this->level('Rookie')]))->assertOk()
            ->assertSee('Trade routes')->assertSee('Of other levels')->assertSee('Behind a share');
        $this->assertEqualsCanonicalizing([$a->id, $b->id], $page->viewData('classes')->pluck('id')->all());

        $this->post(route('admin.learning.store', 'games'), $this->form([$a, $b], ['learn:game-domino', 'learn:game-routes']))->assertSessionHas('success');
        $this->assertSame(4, CalendarEvent::count());
        $this->assertSame(['required', '2026-12-10', '2027-01-01'], [($event = CalendarEvent::where('classId', $a->id)->where('title', 'game-routes')->sole())->position, $event->start->toDateString(), $event->end->toDateString()]);

        // who has done it
        [$one, $two] = User::factory()->count(2)->create(['role' => 4, 'sid' => '1', 'grade' => $a->id]);
        DB::table('activity_completions')->insert(['student_id' => $one->id, 'activity_id' => $event->id, 'activity_type' => 'game-routes', 'completed_at' => now(), 'created_at' => now(), 'updated_at' => now()]);
        $this->get(route('admin.learning.index', 'games'))->assertOk()->assertSee('9A: 1 of 2 done')->assertSee('What the classes have now');

        $this->delete(route('admin.learning.destroy', 'games'), ['class' => $a->id, 'activity' => 'learn:game-routes'])->assertSessionHas('success');
        $this->assertSame(3, CalendarEvent::count());

        // not a class of another level, nor an activity of another section, nor days that are over
        $this->post(route('admin.learning.store', 'games'), $this->form([$c], ['learn:game-domino']))->assertSessionHasErrors('classes.0');
        $this->post(route('admin.learning.store', 'games'), $this->form([$a], ['task:task_1']))->assertSessionHasErrors('activities.0');
        $this->post(route('admin.learning.store', 'games'), $this->form([$a], ['learn:game-routes'], ['first' => '2026-12-01']))->assertSessionHasErrors('first');
        $this->post(route('admin.learning.store', 'games'), $this->form([], []))->assertSessionHasErrors(['classes', 'activities']);
        $this->assertSame(3, CalendarEvent::count());
    }

    public function test_the_economics_course_goes_in_the_syllabus_order_with_what_zedville_has(): void
    {
        $topics = array_keys(IbEconomics::TOPICS);
        $this->assertCount(31, $topics);
        $sorted = $topics;
        usort($sorted, 'version_compare');
        $this->assertSame($sorted, array_map('strval', $topics));
        $this->seedLibrary();
        foreach (IbEconomics::groups() as $group) {
            foreach ($group['items'] as $item) {
                $this->assertNotSame($item['code'], $item['name'], $group['title'] . ': ' . $item['code'] . ' is in Zedville');
                $this->assertNotSame('', $item['name'], $item['code']);
                $this->assertNotSame('', AutomationActivities::calendarTitle($item['code']), $item['code']);
                $this->assertGreaterThan(0, $item['minutes'], $item['code']);
            }
        }
    }

    public function test_a_tutor_gives_the_economics_to_their_own_ib_classes(): void
    {
        $this->seedLibrary();
        [$mine, $other, $rookies] = [$this->classAt('Advance', '11A'), $this->classAt('Advance Economist', '12A'), $this->classAt('Rookie', '9A')];
        $tutor = User::factory()->create(['role' => 3, 'sid' => '1']);
        $tutor->tutoredClasses()->attach($rookies->id);
        $link = route('admin.learning.index', 'economics');
        $this->assertFalse(LearningActivityController::forTutor($tutor));
        $this->actingAs($tutor)->get(route('admin.tutor.extensions.index'))->assertOk()->assertDontSee($link, false);

        // the economics teacher is one more tutor of the class
        $tutor->tutoredClasses()->attach($mine->id);
        $this->get(route('admin.tutor.extensions.index'))->assertOk()->assertSee($link, false);
        $page = $this->get($link)->assertOk()->assertSeeInOrder(['Unit 1', '1.1', 'Unit 2', '2.1', '2.7', '2.11', 'HL only', 'Unit 3', '3.2', 'Unit 4', '4.2', 'Open or protect?', '4.10']);
        $this->assertSame([$mine->id], $page->viewData('classes')->pluck('id')->all());

        $this->post(route('admin.learning.store', 'economics'), $this->form([$mine], ['learn:game-tariff', 'task:task_14', 'library:lib_economist_1'], ['position' => 'optional']))->assertSessionHas('success');
        $this->assertSame(3, CalendarEvent::where('classId', $mine->id)->where('position', 'optional')->count());
        $this->assertSame(2, DB::table('finhero_activity_registry')->where('cid', $mine->id)->count());
        $this->get($link)->assertSee('What the classes have now (3)');
        $this->delete(route('admin.learning.destroy', 'economics'), ['class' => $mine->id, 'activity' => 'task:task_14'])->assertSessionHas('success');
        $this->assertSame(2, CalendarEvent::where('classId', $mine->id)->count());

        // only their own classes, and only the economics
        $this->post(route('admin.learning.store', 'economics'), $this->form([$other], ['learn:game-tariff']))->assertSessionHasErrors('classes.0');
        $this->post(route('admin.learning.store', 'economics'), $this->form([$rookies], ['learn:game-tariff']))->assertSessionHasErrors('classes.0');
        $this->delete(route('admin.learning.destroy', 'economics'), ['class' => $other->id, 'activity' => 'learn:game-tariff'])->assertSessionHasErrors('class');
        foreach (['games', 'maths'] as $section) {
            $this->get(route('admin.learning.index', $section))->assertForbidden();
            $this->post(route('admin.learning.store', $section), $this->form([$mine], ['learn:game-domino']))->assertForbidden();
        }
        foreach ([2, 4] as $role) {
            $this->actingAs(User::factory()->create(['role' => $role, 'sid' => '1', 'grade' => $role === 4 ? $mine->id : null]));
            $this->assertNotSame(200, $this->get($link)->status(), "role $role");
        }
    }

    /** The automation can have them too, and takes them back. */
    public function test_a_game_is_one_of_the_automations_activities(): void
    {
        $class = $this->classAt('Rookie', '9A');
        $catalogue = AutomationActivities::catalogue(2);
        $this->assertArrayHasKey('learn:game-routes', $catalogue['Holistonomy games']);
        $this->assertArrayNotHasKey('learn:game-share', $catalogue['Holistonomy games']);
        [$name, $minutes, $kind] = AutomationActivities::about(AutomationActivities::flat($catalogue), 'learn:game-routes');
        $this->assertSame(['Trade routes', Learning::get('game-routes')->minutes, 'learn'], [$name, $minutes, $kind]);

        AutomationActivities::give($class, 'learn:game-routes', 'optional', Carbon::parse('2026-12-10'), Carbon::parse('2026-12-31'));
        $this->assertDatabaseHas('calendar_events', ['classId' => $class->id, 'title' => 'game-routes', 'position' => 'optional']);
        AutomationActivities::take($class, 'learn:game-routes');
        $this->assertSame(0, CalendarEvent::count());

        // a month's list changed by the admin: the game is offered and kept
        SpendingAutomation::turnOn($class, 1, Carbon::parse('2026-12-01'));
        $admin = User::factory()->create(['role' => 1]);
        $this->actingAs($admin)->get(route('admin.spending.automation', ['level' => $this->level('Rookie')]))->assertOk()->assertSee('value="learn:game-routes"', false)->assertSee('Holistonomy, maths and Language School');
        $this->put(route('admin.spending.automation.update', $class), ['months' => ['2026-12' => ['spending4' => 'high', 'others' => ['none' => '', 'learn:game-routes' => 'required']]]])->assertSessionHas('success');
        $this->assertDatabaseHas('calendar_events', ['classId' => $class->id, 'title' => 'game-routes', 'position' => 'required']);
    }

    /** The Library's modules are put there by a seeder: here, the ones the course names. */
    private function seedLibrary(): void
    {
        foreach (collect(IbEconomics::TOPICS)->flatMap(fn ($topic) => $topic[2])->unique()->filter(fn ($code) => str_starts_with($code, 'library:')) as $code) {
            $key = substr($code, 8);
            FinheroLibraryModule::where('module_key', $key)->exists() ?: FinheroLibraryModule::create(['module_key' => $key, 'title' => 'Module ' . $key, 'icon' => '📘', 'sort_order' => 1, 'lesson' => []]);
        }
    }
}
