<?php

namespace Tests\Feature\Admin;

use App\Models\SchoolDomain;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Daniel, 2026-10-20: "when I enter the admin, I should be able to
 * select the school right away." The Dashboard's own inline school-select
 * form was removed in favor of a prompt reachable from every admin page
 * (the header badge, and - added later the same day after Daniel said the
 * badge alone was too easy to miss - the full-width "Managing"/"No school
 * selected" banner in layouts/admin.blade.php, see
 * ManagingSchoolBannerTest) - this guards that the Dashboard still
 * renders correctly without the old inline form, and that the underlying
 * AdminDashboardController::setSchool() the modal posts to still works
 * (bugs.md, 2026-10-20).
 */
class AdminDashboardSchoolSelectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_renders_for_a_super_admin_with_no_school_selected(): void
    {
        $superAdmin = User::factory()->create(['role' => 1]);

        $response = $this->actingAs($superAdmin)->get('/admin/dashboard');

        $response->assertOk();
        $response->assertSee('NO SCHOOL SELECTED');
    }

    public function test_dashboard_shows_school_month_settings_card_for_super_admin_but_not_tutor(): void
    {
        // Daniel, 2026-10-21: "Its better to add the school month settings
        // in Dashboard." Card is gated the same way the route itself is
        // (Super Admin/School Admin, not Tutor).
        $superAdmin = User::factory()->create(['role' => 1]);
        $this->actingAs($superAdmin)->get('/admin/dashboard')->assertSee('School year and holidays');

        $tutor = User::factory()->create(['role' => 3]);
        $this->actingAs($tutor)->get('/admin/dashboard')->assertDontSee('School year and holidays');
    }

    public function test_selecting_a_school_sets_the_session_and_dashboard_reflects_it(): void
    {
        $superAdmin = User::factory()->create(['role' => 1]);
        $school = SchoolDomain::create([
            'school_name' => 'Zedville Academy',
            'school_code' => 'ZED1',
            'school_domain' => 'zedville-academy.test',
        ]);

        $this->actingAs($superAdmin)
            ->post('/admin/school', ['school_id' => $school->id])
            ->assertRedirect('/admin/dashboard');

        $this->assertSame($school->id, session('selected_school'));

        $response = $this->actingAs($superAdmin)->get('/admin/dashboard');
        $response->assertOk();
        $response->assertSee('Zedville Academy');
        $response->assertDontSee('NO SCHOOL SELECTED');
    }

    /**
     * The school is chosen at the top of every page and, without one, on
     * the Dashboard itself; both are buttons since 2026-12-30.
     *
     * Found 2026-10-20: the "Change School" modal's actual <select> was
     * name="search" - a leftover from a copy-pasted user-picker - while
     * AdminDashboardController::setSchool() reads $request->school_id.
     * Submitting the real modal therefore always posted school_id as
     * null, which passed the controller's `nullable` validation rule and
     * redirected with a "School selected successfully!" flash message -
     * while actually clearing the selection instead of setting it. Silent
     * both ways: no error shown, and the test above posts school_id
     * directly, bypassing the real form entirely, so it never would have
     * caught this. This test takes what the real buttons send and sends it.
     */
    public function test_the_schools_at_the_top_and_on_the_dashboard_really_choose_the_school(): void
    {
        $superAdmin = User::factory()->create(['role' => 1]);
        $school = SchoolDomain::create(['school_name' => 'Zedville Academy', 'school_code' => 'ZED2', 'school_domain' => 'zedville-academy-2.test']);

        $html = $this->actingAs($superAdmin)->get('/admin/dashboard')->getContent();

        // the two forms: the list at the top and the Dashboard's own
        $this->assertSame(2, preg_match_all('~<form[^>]+method="POST"[^>]+action="([^"]+/admin/school)"[^>]*>(.+?)</form>~s', $html, $forms));
        foreach ($forms[2] as $i => $form) {
            $this->assertMatchesRegularExpression('~<button type="submit" name="(\w+)" value="(' . $school->id . ')"~', $form);
            preg_match('~<button type="submit" name="(\w+)" value="(' . $school->id . ')"~', $form, $sent);
            session()->forget('selected_school');
            $this->post($forms[1][$i], [$sent[1] => $sent[2]])->assertRedirect('/admin/dashboard');
            $this->assertEquals($school->id, session('selected_school'));
        }

        // and «See all the schools», once one is chosen, goes back to none
        $this->get('/admin/dashboard')->assertSee('<button type="submit" name="school_id" value="" class="zvt-item zvt-item--all">See all the schools</button>', false);
        $this->post('/admin/school', ['school_id' => ''])->assertRedirect('/admin/dashboard');
        $this->assertNull(session('selected_school'));
    }
}
