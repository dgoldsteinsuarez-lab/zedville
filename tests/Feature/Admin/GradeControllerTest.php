<?php

namespace Tests\Feature\Admin;

use App\Models\Grade;
use App\Models\SchoolDomain;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Daniel: "I can not get inside grades in Admin" - GradeController::index()
 * hard-aborted with a raw 422 exception page ("Select a school first.")
 * whenever no school was selected, instead of a friendly redirect. No
 * test previously existed for this controller at all. Fixed alongside
 * the "Managing: [School]" banner (layouts/admin.blade.php) that makes
 * the current/missing selection clearly visible on every admin page
 * (bugs.md, 2026-10-20).
 */
class GradeControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_visiting_grades_with_no_school_selected_asks_which_school(): void
    {
        $admin = User::factory()->create(['role' => 1]);
        SchoolDomain::create(['school_name' => 'Zedville Academy', 'school_code' => 'ZEDG', 'school_domain' => 'zedg.test']);

        $response = $this->actingAs($admin)->get('/admin/grades');

        // App\Http\Middleware\WhichSchool: the grades are made in one school
        $response->assertOk()->assertSee('In which school?')->assertSee('Zedville Academy');
    }

    public function test_visiting_grades_with_a_school_selected_lists_only_that_schools_grades(): void
    {
        $admin = User::factory()->create(['role' => 1]);
        $school = SchoolDomain::create(['school_name' => 'Zedville Academy', 'school_code' => 'ZEDG', 'school_domain' => 'zedg.test']);
        $otherSchool = SchoolDomain::create(['school_name' => 'Other School', 'school_code' => 'OTHG', 'school_domain' => 'othg.test']);

        Grade::create(['sid' => $school->id, 'name' => 'Grade 5']);
        Grade::create(['sid' => $otherSchool->id, 'name' => 'Grade 9']);

        session(['selected_school' => $school->id]);

        $response = $this->actingAs($admin)->get('/admin/grades');

        $response->assertOk();
        $response->assertSee('Grade 5');
        $response->assertDontSee('Grade 9');
    }

    public function test_creating_a_grade_with_no_school_selected_redirects_instead_of_crashing(): void
    {
        $admin = User::factory()->create(['role' => 1]);

        $response = $this->actingAs($admin)->post('/admin/grades', ['name' => 'Grade 6']);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertDatabaseMissing('grades', ['name' => 'Grade 6']);
    }

    /**
     * Daniel, 2026-10-25: "I want to add a Class here that runs in Spanish,
     * but I don't see where" - the language is now chosen when adding the
     * Grade, which then opens on its "Add Class" form.
     */
    public function test_a_grade_can_be_added_in_spanish_and_opens_on_its_add_class_form(): void
    {
        $admin = User::factory()->create(['role' => 1]);
        $school = SchoolDomain::create(['school_name' => 'Zedville Academy', 'school_code' => 'ZEDS', 'school_domain' => 'zeds.test']);
        session(['selected_school' => $school->id]);

        $this->actingAs($admin)->get('/admin/grades')->assertOk()->assertSee('newGradeLanguage', false)->assertSee('+ Add Class');

        $response = $this->actingAs($admin)->post('/admin/grades', ['name' => '10 Spanish', 'default_language' => 'es']);

        $grade = Grade::where('name', '10 Spanish')->firstOrFail();
        $this->assertSame('es', $grade->default_language);
        $this->assertSame('free', $grade->language_mode);
        $response->assertRedirect(route('admin.grades.general-information', $grade->id) . '#add-class');

        // The Add Class form starts in the Grade's language.
        $this->actingAs($admin)->get(route('admin.grades.general-information', $grade->id))
            ->assertOk()
            ->assertSee('Which language does this class run in?')
            ->assertSee('<option value="es" selected', false);
    }
}
