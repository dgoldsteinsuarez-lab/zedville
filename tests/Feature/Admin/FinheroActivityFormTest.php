<?php

namespace Tests\Feature\Admin;

use App\Models\FinheroActivityDefault;
use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Daniel, 2026-10-21, from a screenshot of the "Add Activity" (FinHero
 * Task/Library) modal: "i can still see all the unnecesarry settings here
 * and i need to be able to add start and due date in all activities,
 * including the tasks, library and so on."
 *
 * "Unnecessary settings" read in context of his earlier statement the
 * same day ("there is one about adding points, but that is solved, as we
 * already assigned points in badges separately") - Max Points, not
 * Salary (he separately asked for a sensible default for that, not its
 * removal). Max Points is no longer collected per-activity; every
 * activity now always falls back to the global default
 * (FinheroActivityDefault), the same mechanism already used whenever an
 * activity's own max_points is null.
 */
class FinheroActivityFormTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Daniel, 2026-10-21 (Esperanza bug): a FinHero activity saved without
     * a class is invisible to every class-scoped read downstream (Required
     * Activities, the student's own calendar) - cid/classId is required
     * now, so every test here needs a real class to submit.
     */
    private function aClass(): SchoolClass
    {
        $level = GradeLevel::first() ?? GradeLevel::create(['name' => 'Rookie', 'sort_order' => 1]);
        $grade = Grade::create(['sid' => 1, 'name' => 'Grade ' . uniqid(), 'grade_level_id' => $level->id]);

        return SchoolClass::create(['sid' => 1, 'grade_id' => $grade->id, 'name' => 'Class ' . uniqid()]);
    }

    public function test_adding_an_activity_without_max_points_falls_back_to_the_global_default(): void
    {
        $admin = User::factory()->create(['role' => 1]);
        $class = $this->aClass();
        FinheroActivityDefault::create(['activity_key' => 'task_99', 'type' => 'task', 'max_points' => 42]);

        $response = $this->actingAs($admin)->post('/admin/finhero/activities', [
            'activity_key' => 'task_99',
            'activity_name' => 'Test Task',
            'position' => 'required',
            'type' => 'task',
            'is_active' => '1',
            'classId' => $class->id,
        ]);

        $response->assertRedirect();
        // The form never collects max_points at all any more - the row
        // itself stays null, relying entirely on the global default.
        $this->assertDatabaseHas('finhero_activity_registry', [
            'activity_key' => 'task_99',
            'max_points' => null,
        ]);
    }

    public function test_an_admin_can_set_a_start_and_due_date_on_a_task_activity(): void
    {
        $admin = User::factory()->create(['role' => 1]);
        $class = $this->aClass();

        $response = $this->actingAs($admin)->post('/admin/finhero/activities', [
            'activity_key' => 'task_99',
            'activity_name' => 'Test Task',
            'position' => 'required',
            'type' => 'task',
            'is_active' => '1',
            'start_date' => '2026-11-02',
            'end_date' => '2026-11-06',
            'classId' => $class->id,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('finhero_activity_registry', [
            'activity_key' => 'task_99',
            'start_date' => '2026-11-02',
            'end_date' => '2026-11-06',
        ]);
        // Same FullCalendar exclusive-end +1-day adjustment as the other
        // "position" screens.
        $this->assertDatabaseHas('calendar_events', [
            'title' => 'task-Test Task',
            'start' => '2026-11-02 00:00:00',
            'end' => '2026-11-07 00:00:00',
        ]);
    }

    public function test_an_admin_can_set_a_start_and_due_date_on_a_library_activity(): void
    {
        $admin = User::factory()->create(['role' => 1]);
        $class = $this->aClass();

        $response = $this->actingAs($admin)->post('/admin/finhero/activities', [
            'activity_key' => 'task_3',
            'activity_name' => 'Test Library Item',
            'position' => 'optional',
            'type' => 'library',
            'is_active' => '1',
            'start_date' => '2026-11-10',
            'end_date' => '2026-11-15',
            'classId' => $class->id,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('finhero_activity_registry', [
            'activity_key' => 'task_3',
            'type' => 'library',
            'start_date' => '2026-11-10',
            'end_date' => '2026-11-15',
        ]);
    }

    public function test_editing_an_activity_clears_max_points_and_updates_the_date_range(): void
    {
        $admin = User::factory()->create(['role' => 1]);
        $class = $this->aClass();

        $id = DB::table('finhero_activity_registry')->insertGetId([
            'activity_key' => 'task_99', 'activity_name' => 'Old Name', 'type' => 'task',
            'cid' => $class->id,
            'max_points' => 30, 'position' => 'required', 'is_active' => 1, 'salary' => 2000,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $response = $this->actingAs($admin)->put('/admin/finhero/activities/' . $id, [
            'activity_name' => 'Old Name',
            'position' => 'required',
            'salary' => 2000,
            'is_active' => '1',
            'start_date' => '2026-12-01',
            'end_date' => '2026-12-05',
            'classId' => $class->id,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('finhero_activity_registry', [
            'id' => $id,
            'max_points' => null,
            'start_date' => '2026-12-01',
            'end_date' => '2026-12-05',
        ]);
    }

    /**
     * Daniel, 2026-10-21: "classes have the same tasks, should be for
     * grade, the selection, by default... One grade can have many
     * classes." Assigning to the Grade reaches every class under it.
     */
    public function test_an_activity_assigned_to_a_grade_reaches_every_class_in_it(): void
    {
        $admin = User::factory()->create(['role' => 1]);
        $level = GradeLevel::first() ?? GradeLevel::create(['name' => 'Rookie', 'sort_order' => 1]);
        $grade = Grade::create(['sid' => 1, 'name' => 'Grade ' . uniqid(), 'grade_level_id' => $level->id]);
        $classA = SchoolClass::create(['sid' => 1, 'grade_id' => $grade->id, 'name' => 'A ' . uniqid()]);
        $classB = SchoolClass::create(['sid' => 1, 'grade_id' => $grade->id, 'name' => 'B ' . uniqid()]);

        $response = $this->actingAs($admin)->post('/admin/finhero/activities', [
            'activity_key' => 'task_99',
            'activity_name' => 'Grade-wide Task',
            'position' => 'required',
            'type' => 'task',
            'is_active' => '1',
            'grade_id' => $grade->id,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('finhero_activity_registry', [
            'activity_key' => 'task_99',
            'grade_id' => $grade->id,
            'cid' => null,
        ]);
        // One calendar_events row per class in the grade, not just one.
        $this->assertDatabaseHas('calendar_events', ['title' => 'task-Grade-wide Task', 'classId' => $classA->id]);
        $this->assertDatabaseHas('calendar_events', ['title' => 'task-Grade-wide Task', 'classId' => $classB->id]);
    }

    public function test_re_saving_an_activity_that_had_no_class_replaces_its_classless_calendar_entry(): void
    {
        $admin = User::factory()->create(['role' => 1]);
        $class = $this->aClass();

        $id = DB::table('finhero_activity_registry')->insertGetId([
            'activity_key' => 'task_1', 'activity_name' => 'Classify Your Salary', 'type' => 'task',
            'sid' => 1, 'cid' => null, 'position' => 'required', 'is_active' => 1, 'salary' => 2000,
            'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('calendar_events')->insert([
            'sid' => 1, 'classId' => null, 'title' => 'task-Classify Your Salary', 'position' => 'required',
            'start' => now(), 'end' => now(), 'created_at' => now(), 'updated_at' => now(),
        ]);

        $this->actingAs($admin)->withSession(['selected_school' => 1])->put('/admin/finhero/activities/' . $id, [
            'activity_name' => 'Classify Your Salary', 'position' => 'required', 'salary' => 2000, 'is_active' => '1',
            'grade_id' => $class->grade_id,
        ])->assertRedirect();

        $this->assertDatabaseMissing('calendar_events', ['title' => 'task-Classify Your Salary', 'classId' => null]);
        $this->assertDatabaseHas('calendar_events', ['title' => 'task-Classify Your Salary', 'classId' => $class->id]);
    }

    public function test_an_end_date_before_the_start_date_is_rejected(): void
    {
        $admin = User::factory()->create(['role' => 1]);
        $class = $this->aClass();

        $response = $this->actingAs($admin)->post('/admin/finhero/activities', [
            'activity_key' => 'task_99',
            'activity_name' => 'Test Task',
            'position' => 'required',
            'type' => 'task',
            'is_active' => '1',
            'start_date' => '2026-11-06',
            'end_date' => '2026-11-02',
            'classId' => $class->id,
        ]);

        $response->assertSessionHasErrors('end_date');
        $this->assertDatabaseMissing('finhero_activity_registry', ['activity_key' => 'task_99']);
    }

    /**
     * The salary in an exercise is the same in every school (FinHero points) unless the Owner writes another one for a class, and
     * then only that class has it: the student's page took the first one it found, of any school (2026-12-30).
     */
    public function test_a_salary_written_for_a_class_is_only_that_class_s(): void
    {
        config(['zedville.monthly_salary' => 3950]);
        $owner = User::factory()->create(['role' => 1]);
        [$one, $other] = [$this->aClass(), $this->aClass()];
        $give = fn (SchoolClass $class, ?int $salary) => $this->actingAs($owner)->post('/admin/finhero/activities', [
            'activity_key' => 'task_1', 'activity_name' => 'Classify Your Salary', 'position' => 'required', 'type' => 'task', 'classId' => $class->id, 'salary' => $salary,
        ])->assertSessionHasNoErrors();
        $give($one, 9000);
        $give($other, null);
        $exercise = fn (SchoolClass $class) => $this->actingAs(User::factory()->create(['role' => 4, 'sid' => 1, 'grade' => $class->id]))
            ->get('/finhero/task-1')->assertOk()->viewData('salary');

        $this->assertSame([9000.0, 3950.0], [$exercise($one), $exercise($other)]);
        // the list says the salary that each one has, and nothing for a task without one
        $this->actingAs($owner)->post('/admin/finhero/activities', ['activity_key' => 'task_19', 'activity_name' => 'Which is cheaper?', 'position' => 'required', 'type' => 'task', 'classId' => $other->id]);
        $this->actingAs($owner)->get('/admin/finhero/activities')->assertOk()->assertSee('Ƶ 9,000')->assertSee('Ƶ 3,950')->assertDontSee('Ƶ 0<', false);

        // the Owner writes it for every school: whoever has none of their own has it
        FinheroActivityDefault::updateOrCreate(['activity_key' => 'task_1'], ['type' => 'task', 'max_points' => 3, 'salary' => 3200]);
        $this->assertSame([9000.0, 3200.0], [$exercise($one), $exercise($other)]);

        // and «the same as in every school» can be chosen again
        $row = DB::table('finhero_activity_registry')->where('cid', $one->id)->first();
        $this->actingAs($owner)->put('/admin/finhero/activities/' . $row->id, [
            'activity_name' => 'Classify Your Salary', 'position' => 'required', 'salary' => '', 'classId' => $one->id,
        ])->assertSessionHasNoErrors();
        $this->assertSame(3200.0, $exercise($one));
    }

    /** The tasks that say they have a salary are the ones that use it. */
    public function test_the_tasks_with_a_salary_are_the_ones_that_use_it(): void
    {
        $use = collect(glob(resource_path('views/finhero/task-*.blade.php')))->filter(fn ($file) => preg_match('/\$(salary|budget)\b/', file_get_contents($file))) // $budget: a month with that salary (Finhero\BudgetMonth)
            ->map(fn ($file) => str_replace(['-', '.blade.php'], ['_', ''], basename($file)))->sort()->values()->all();

        $this->assertSame(\App\Support\FinheroTaskCatalog::WITH_SALARY, $use);
    }

    /**
     * Daniel, 2026-10-25: giving Grade 9 a library module another grade of
     * the same school already had crashed with "Duplicate entry
     * 'task_5-library-1' for key 'unique_activity_type'". An activity is
     * assigned per grade (or class), so each grade can have it once.
     */
    public function test_the_same_activity_can_be_given_to_two_grades_of_one_school(): void
    {
        $admin = User::factory()->create(['role' => 1]);
        $first = $this->aClass();
        $second = $this->aClass();
        $add = fn (SchoolClass $class) => $this->actingAs($admin)->withSession(['selected_school' => 1])
            ->post('/admin/finhero/activities', [
                'activity_key' => 'task_5',
                'activity_name' => 'Introduction to Banking',
                'position' => 'required',
                'type' => 'library',
                'grade_id' => $class->grade_id,
            ]);

        $add($first)->assertSessionHasNoErrors();
        $add($second)->assertSessionHasNoErrors();
        $this->assertSame(2, DB::table('finhero_activity_registry')->where('activity_key', 'task_5')->where('sid', 1)->count());

        // The same grade twice is still refused, with a message.
        $add($second)->assertSessionHasErrors('activity_key');
        $this->assertSame(2, DB::table('finhero_activity_registry')->where('activity_key', 'task_5')->count());
    }
}
