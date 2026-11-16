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
            ->assertSeeInOrder([__('finhero.library.levels.Intermediate'), 'Save as much as you can', __('finhero.library.assigned'),
                'Rookie', 'Introduction to Budget', __('finhero.library.practice_tag')]);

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
}
