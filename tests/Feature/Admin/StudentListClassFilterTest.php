<?php

namespace Tests\Feature\Admin;

use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Bank Admin Functions doc, Screen 1: "Filter by Class". AdminStudentController::index
 * already supported school-level filtering and name/email search; class-level
 * filtering (via users.grade, which holds the student's Class id) was missing.
 */
class StudentListClassFilterTest extends TestCase
{
    use RefreshDatabase;

    public function test_filtering_by_class_only_shows_students_in_that_class(): void
    {
        $admin = User::factory()->create(['role' => 1]); // super admin
        $classA = SchoolClass::create(['name' => 'Grade 6 - A']);
        $classB = SchoolClass::create(['name' => 'Grade 6 - B']);

        $inA = User::factory()->create(['role' => 4, 'grade' => $classA->id]);
        $inB = User::factory()->create(['role' => 4, 'grade' => $classB->id]);

        $response = $this->actingAs($admin)->get('/admin/student?class_id=' . $classA->id);

        $response->assertOk();
        $response->assertSee($inA->name);
        $response->assertDontSee($inB->name);
    }

    /** The level of each student was always «—», and the classes to choose from had no grade (2026-12-30). */
    public function test_each_student_is_with_their_class_grade_and_level_and_is_found_by_the_name_they_use(): void
    {
        $of = function (string $level, string $grade, string $class) {
            $grade = Grade::create(['sid' => '1', 'name' => $grade, 'grade_level_id' => GradeLevel::where('name', $level)->value('id')]);

            return SchoolClass::create(['sid' => '1', 'name' => $class, 'grade_id' => $grade->id]);
        };
        $advance = $of('Advance', 'Grade 11', 'Class 11A');
        $junior = $of('Junior', 'Grade 7', 'Class 7A');
        User::factory()->create(['role' => 4, 'sid' => '1', 'grade' => $advance->id, 'name' => 'Ana Prueba']);
        User::factory()->create(['role' => 4, 'sid' => '1', 'grade' => $junior->id, 'name' => 'Zoe Prueba', 'nickname' => 'Zed fan']);

        $this->actingAs(User::factory()->create(['role' => 1]))->withSession(['selected_school' => 1])->get('/admin/student')->assertOk()
            ->assertSee('Grade 7 · Class 7A')->assertSee('Grade 11 · Class 11A')
            ->assertSeeInOrder(['Zoe Prueba', 'Junior', 'Ana Prueba', 'Advance']);   // the levels in their order, not in the alphabet's
        $this->get('/admin/student?search=Zed+fan')->assertOk()->assertSee('Zoe Prueba')->assertDontSee('Ana Prueba');
    }
}
