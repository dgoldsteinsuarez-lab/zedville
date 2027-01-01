<?php

namespace Tests\Feature;

use App\Models\FinheroLibraryModule;
use App\Models\FinheroLibraryOption;
use App\Models\FinheroLibraryQuestion;
use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Every level's Library (Daniel, 2026-11-09: "la librería también es
 * diferente para los niveles ... y todas se pueden ver"): the student's own
 * level first; a module assigned to their class earns points, any other is
 * practice - read and answered, without points.
 */
class EveryLibraryTest extends TestCase
{
    use RefreshDatabase;

    private function module(string $key, string $title, string $level): FinheroLibraryModule
    {
        $module = FinheroLibraryModule::create(['module_key' => $key, 'title' => $title, 'icon' => '📘', 'sort_order' => 1,
            'lesson' => [['title' => 'Lesson', 'lines' => ['A line']]], 'levels' => [GradeLevel::where('name', $level)->value('id')]]);
        $question = FinheroLibraryQuestion::create(['module_id' => $module->id, 'question_text' => 'Q of ' . $key, 'sort_order' => 1]);
        FinheroLibraryOption::create(['question_id' => $question->id, 'option_text' => 'Right', 'is_correct' => true, 'sort_order' => 1]);
        FinheroLibraryOption::create(['question_id' => $question->id, 'option_text' => 'Wrong', 'is_correct' => false, 'sort_order' => 2]);

        return $module;
    }

    public function test_every_library_and_practice_without_points(): void
    {
        $grade = Grade::create(['sid' => '1', 'name' => 'Grade ' . uniqid(), 'grade_level_id' => GradeLevel::where('name', 'Intermediate')->value('id')]);
        $class = SchoolClass::create(['sid' => '1', 'name' => 'Class ' . uniqid(), 'grade_id' => $grade->id]);
        $student = User::factory()->create(['role' => 4, 'sid' => '1', 'grade' => $class->id]);
        $own = $this->module('lib_int_1', 'Save as much as you can', 'Intermediate');
        $other = $this->module('task_1', 'Introduction to Budget', 'Rookie');
        DB::table('finhero_activity_registry')->insert([
            'activity_key' => 'lib_int_1', 'activity_name' => 'Save as much as you can', 'type' => 'library',
            'sid' => 1, 'cid' => $class->id, 'position' => 'required', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now(),
        ]);

        $this->actingAs($student)->get(route('library.index'))->assertOk()
            // for the student now: given to the class and not done yet
            // (each module: its month and whether it earns points, over its name)
            ->assertSeeInOrder([__('finhero.library.for_you'), __('finhero.library.assigned'), 'Save as much as you can',
                // then one level at a time, their own first
                __('finhero.library.levels.Intermediate'), __('finhero.library.your_level'), 'Rookie',
                __('finhero.library.months', ['from' => 1, 'to' => 3]), 'Save as much as you can',
                __('finhero.library.practice_tag'), 'Introduction to Budget']);

        // another level's module: open to read and practise, no points
        $this->actingAs($student)->get(route('library.page', 'task-1'))->assertOk()->assertSee('Introduction to Budget');
        $right = $other->questions()->first()->options()->where('is_correct', true)->value('id');
        $this->actingAs($student)->postJson(route('library.submit', 'task-1'), ['answers' => [$other->questions()->first()->id => $right]])
            ->assertOk()->assertJson(['correct' => 1, 'points' => 0, 'first_attempt' => false, 'assigned' => false]);
        $this->assertSame(0, DB::table('finhero_student_points')->where('student_id', $student->id)->count());

        // its own, assigned: points on the first try
        $right = $own->questions()->first()->options()->where('is_correct', true)->value('id');
        $this->actingAs($student)->postJson(route('library.submit', 'lib-int-1'), ['answers' => [$own->questions()->first()->id => $right]])
            ->assertOk()->assertJson(['correct' => 1, 'points' => 1, 'first_attempt' => true, 'assigned' => true]);
    }

    /**
     * The Library in chunks (Daniel, 2026-11-16: "you feel overwhelmed by all the lessons ... present
     * this in chunks"): the level's modules in blocks of months with this month's block open, a module
     * done this school year ticked, and - with nothing left to do - the level's module of this month.
     */
    public function test_the_library_comes_in_chunks(): void
    {
        config(['zedville.academic_year_start_month' => 4]);
        $this->travelTo(\Carbon\Carbon::create(2026, 8, 12, 10)); // the school year's month 5
        $grade = Grade::create(['sid' => '1', 'name' => 'Grade ' . uniqid(), 'grade_level_id' => GradeLevel::where('name', 'Intermediate')->value('id')]);
        $class = SchoolClass::create(['sid' => '1', 'name' => 'Class ' . uniqid(), 'grade_id' => $grade->id]);
        $student = User::factory()->create(['role' => 4, 'sid' => '1', 'grade' => $class->id]);
        foreach ([2 => 'Taxes in month two', 5 => 'Insurance in month five', 8 => 'Frauds in month eight'] as $month => $title) {
            $this->module('lib_int_' . $month, $title, 'Intermediate')->update(['sort_order' => $month]);
        }
        // month 2's module was given to the class and done in May
        DB::table('finhero_activity_registry')->insert([
            'activity_key' => 'lib_int_2', 'activity_name' => 'Taxes in month two', 'type' => 'library',
            'sid' => 1, 'cid' => $class->id, 'position' => 'required', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('activity_completions')->insert(['student_id' => $student->id, 'activity_id' => 0, 'activity_type' => 'library_lib_int_2',
            'completed_at' => '2026-05-20 10:00:00', 'created_at' => now(), 'updated_at' => now()]);

        $page = $this->actingAs($student)->get(route('library.index'))->assertOk();
        // nothing left to do: this month's module of their level, as practice
        $page->assertDontSee(__('finhero.library.for_you'))
            ->assertSeeInOrder([__('finhero.library.this_month'), __('finhero.library.practice_tag'), 'Insurance in month five', __('finhero.library.levels.Intermediate')]);
        // three blocks, the one with this month open; the done module ticked
        $page->assertSeeInOrder([
            'data-months="1-3"', __('finhero.library.months', ['from' => 1, 'to' => 3]), '✓ ' . __('finhero.library.done_tag'), 'Taxes in month two',
            'data-months="4-6" open', 'Insurance in month five',
            'data-months="7-10"', 'Frauds in month eight',
        ], false);
        $page->assertDontSee('data-months="1-3" open', false)->assertDontSee('data-months="7-10" open', false);
    }

    /** A hybrid class reads each line of a list in its two languages: the bullet goes, never a piece of the mark that joins them (2026-12-31). */
    public function test_the_lists_of_a_lesson_in_a_hybrid_class(): void
    {
        $grade = Grade::create(['sid' => '1', 'name' => 'Grade ' . uniqid(), 'grade_level_id' => GradeLevel::where('name', 'Rookie')->value('id')]);
        $class = SchoolClass::create(['sid' => '1', 'name' => 'Class ' . uniqid(), 'grade_id' => $grade->id, 'language_mode' => 'locked', 'default_language' => 'es', 'language_level' => 'hybrid']);
        $student = User::factory()->create(['role' => 4, 'sid' => '1', 'grade' => $class->id]);
        $this->module('task_1', 'Introduction to Budget', 'Rookie')
            ->update(['lesson' => [['title' => 'Lesson', 'lines' => ['• Savings — money you keep for later']]]]);

        $this->actingAs($student)->get(route('library.page', 'task-1'))->assertOk()
            ->assertSee('<li><span class="zv-hy"><span class="zv-hy-t">Ahorro: el dinero que guardas para más adelante</span>', false)
            ->assertSee('Savings — money you keep for later')
            ->assertDontSee('zvhy', false)->assertDontSee('• ', false);
    }
}
