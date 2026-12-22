<?php

namespace Tests\Feature\Admin;

use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Daniel's test of December 2026: the School Admin's menu "debe ser lo más fácil posible para él, solo
 * lo que él puede cambiar", and a tutor's Dashboard shows the classes that are theirs.
 */
class SchoolAdminMenuTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_link_of_the_school_admins_menu_opens(): void
    {
        $admin = User::factory()->create(['role' => 2, 'sid' => '1']);
        $page = $this->actingAs($admin)->get('/admin/dashboard')->assertOk();

        foreach (['dashboard', 'grades', 'grade', 'student', 'staff', 'salary-bonuses', 'exam-results', 'calendar'] as $path) {
            $page->assertSee('href="' . url("admin/$path") . '"', false);
            $this->get("/admin/$path")->assertOk();
        }
    }

    public function test_what_the_school_admin_cannot_change_is_neither_in_the_menu_nor_open(): void
    {
        $admin = User::factory()->create(['role' => 2, 'sid' => '1']);
        $page = $this->actingAs($admin)->get('/admin/dashboard');

        foreach (['engagement/easy-activities', 'money-factory', 'emergencies', 'intermediate/setup', 'education/donation', 'pisa', 'curriculum'] as $path) {
            $page->assertDontSee('href="' . url("admin/$path") . '"', false);
            $this->get("/admin/$path")->assertForbidden();
        }
    }

    public function test_a_tutor_sees_only_their_own_classes(): void
    {
        $level = GradeLevel::firstOrCreate(['name' => 'Rookie'], ['sort_order' => 1]);
        $class = function (string $grade, string $name) use ($level) {
            $grade = Grade::create(['sid' => '1', 'name' => $grade, 'grade_level_id' => $level->id]);

            return SchoolClass::create(['sid' => '1', 'name' => $name, 'grade_id' => $grade->id]);
        };
        $own = $class('Grade 8', 'Class own-8A');
        $class('Grade 9', 'Class other-9A');
        $tutor = User::factory()->create(['role' => 3, 'sid' => '1']);
        $own->tutors()->attach($tutor->id);

        $grades = $this->actingAs($tutor)->get('/admin/dashboard')->assertOk()->viewData('grades');
        $this->assertSame(['Class own-8A'], collect($grades)->flatMap(fn ($g) => $g->classes->pluck('name'))->all());
    }
}
