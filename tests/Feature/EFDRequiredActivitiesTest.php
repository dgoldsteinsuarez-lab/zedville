<?php

namespace Tests\Feature;

use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Esperanza bug, Daniel 2026-10-21: "I have added Discretional Activity,
 * Finhero and Finhero Library activity, but it doesn't show in
 * Esperanza's Required Activities." A FinHero Task assigned to the whole
 * Grade (grade_id set, cid null - see FinheroActivityFormTest) must reach
 * every student in every class under that grade, not just one exact
 * class-id match.
 */
class EFDRequiredActivitiesTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_grade_wide_task_activity_shows_for_a_student_in_any_class_under_that_grade(): void
    {
        $level = GradeLevel::first() ?? GradeLevel::create(['name' => 'Rookie', 'sort_order' => 1]);
        $grade = Grade::create(['sid' => 1, 'name' => 'Grade ' . uniqid(), 'grade_level_id' => $level->id]);
        $class = SchoolClass::create(['sid' => 1, 'grade_id' => $grade->id, 'name' => 'Class ' . uniqid()]);
        $student = User::factory()->create(['role' => 4, 'sid' => 1, 'grade' => $class->id]);

        DB::table('finhero_activity_registry')->insert([
            'activity_key' => 'task_9', 'activity_name' => 'Grade-wide Task', 'type' => 'task',
            'sid' => 1, 'cid' => null, 'grade_id' => $grade->id,
            'position' => 'required', 'is_active' => 1,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $response = $this->actingAs($student)->get(route('education.educational_finance_department'));

        $response->assertOk();
        $response->assertSee('Grade-wide Task');
    }

    /**
     * Daniel, 2026-10-21: "I have added Discretional Activity, Finhero
     * and Finhero Library activity, but it doesn't show in Esperanza's
     * Required Activities" - the page never read type='library' rows at
     * all before this fix.
     */
    public function test_a_library_activity_shows_in_required_activities(): void
    {
        $level = GradeLevel::first() ?? GradeLevel::create(['name' => 'Rookie', 'sort_order' => 1]);
        $grade = Grade::create(['sid' => 1, 'name' => 'Grade ' . uniqid(), 'grade_level_id' => $level->id]);
        $class = SchoolClass::create(['sid' => 1, 'grade_id' => $grade->id, 'name' => 'Class ' . uniqid()]);
        $student = User::factory()->create(['role' => 4, 'sid' => 1, 'grade' => $class->id]);

        DB::table('finhero_activity_registry')->insert([
            'activity_key' => 'task_1', 'activity_name' => 'Introduction to Budget', 'type' => 'library',
            'sid' => 1, 'cid' => $class->id, 'position' => 'required', 'is_active' => 1,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $response = $this->actingAs($student)->get(route('education.educational_finance_department'));

        $response->assertOk();
        $response->assertSee('Introduction to Budget');
    }

    /**
     * The Library on the Department's picture opens the Library page, which shows the modules in
     * chunks (Daniel, 2026-11-16: the pop-up with every level's modules in one list was overwhelming).
     */
    public function test_the_library_spot_opens_the_library_page(): void
    {
        $level = GradeLevel::first() ?? GradeLevel::create(['name' => 'Rookie', 'sort_order' => 1]);
        $grade = Grade::create(['sid' => 1, 'name' => 'Grade ' . uniqid(), 'grade_level_id' => $level->id]);
        $class = SchoolClass::create(['sid' => 1, 'grade_id' => $grade->id, 'name' => 'Class ' . uniqid()]);
        $student = User::factory()->create(['role' => 4, 'sid' => 1, 'grade' => $class->id]);

        $response = $this->actingAs($student)->get(route('education.educational_finance_department'));

        $response->assertOk();
        $response->assertSee('<a href="' . route('library.index') . '" class="floatingContainer library"', false);
        $response->assertDontSee('const modules =', false);
        $response->assertDontSee('libraryModal', false);
    }
}
