<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Daniel, 2026-10-20: "I also would like to be able to switch from my
 * superadmin to all other roles without having to sign in and out...
 * being able to see the rights of School Admin, tutor or student."
 *
 * Real-user impersonation (ImpersonateController) rather than a generic
 * role preview - every isSuperAdmin()/isSchoolAdmin()/isTutor()/
 * isStudent() check reads $this->role straight off the authenticated
 * user, so logging in as a real user of that role shows its exact real
 * rights with nothing else to keep in sync.
 */
class ImpersonateControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_view_as_a_student_and_return(): void
    {
        $superAdmin = User::factory()->create(['role' => 1]);
        $student = User::factory()->create(['role' => 4]);

        $start = $this->actingAs($superAdmin)->post("/admin/impersonate/{$student->id}");
        $start->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($student);
        $this->assertDatabaseHas('impersonation_logs', [
            'impersonator_id' => $superAdmin->id,
            'impersonated_id' => $student->id,
        ]);

        $stop = $this->post('/impersonate/stop');
        $stop->assertRedirect('/admin/dashboard');
        $this->assertAuthenticatedAs($superAdmin);
        $this->assertDatabaseHas('impersonation_logs', [
            'impersonator_id' => $superAdmin->id,
            'impersonated_id' => $student->id,
        ]);
        $this->assertNotNull(
            \DB::table('impersonation_logs')
                ->where('impersonator_id', $superAdmin->id)
                ->where('impersonated_id', $student->id)
                ->value('ended_at')
        );
    }

    /** MySQL moved the beginning to the end, and the log said that nobody had looked for longer than an instant. */
    public function test_the_log_keeps_when_it_began(): void
    {
        $superAdmin = User::factory()->create(['role' => 1]);
        $student = User::factory()->create(['role' => 4]);
        $log = fn (string $column) => \DB::table('impersonation_logs')->where('impersonated_id', $student->id)->value($column);

        $this->travelTo(now()->subHours(5)->startOfMinute());
        $this->actingAs($superAdmin)->post("/admin/impersonate/{$student->id}");
        $began = now()->toDateTimeString();
        $this->travel(20)->minutes();
        $this->post('/impersonate/stop');

        $this->assertSame($began, $log('started_at'));
        $this->assertSame(now()->toDateTimeString(), $log('ended_at'));
    }

    public function test_super_admin_can_view_as_a_tutor_and_lands_on_admin_dashboard(): void
    {
        $superAdmin = User::factory()->create(['role' => 1]);
        $tutor = User::factory()->create(['role' => 3]);

        $response = $this->actingAs($superAdmin)->post("/admin/impersonate/{$tutor->id}");

        $response->assertRedirect('/admin/dashboard');
        $this->assertAuthenticatedAs($tutor);
    }

    /** "Tener acceso a la plataforma de Tutor y Estudiante" (Daniel, 2026-12-22): those of their own school. */
    public function test_a_school_admin_sees_zedville_as_a_tutor_or_a_student_of_their_school(): void
    {
        $schoolAdmin = User::factory()->create(['role' => 2, 'sid' => '7']);
        foreach ([3 => '/admin/dashboard', 4 => '/dashboard'] as $role => $lands) {
            $person = User::factory()->create(['role' => $role, 'sid' => '7']);
            $this->actingAs($schoolAdmin)->post("/admin/impersonate/{$person->id}")->assertRedirect($lands);
            $this->assertAuthenticatedAs($person);
            $this->post('/impersonate/stop')->assertRedirect('/admin/dashboard');
            $this->assertAuthenticatedAs($schoolAdmin);
        }
    }

    public function test_a_school_admin_sees_nobody_of_another_school_nor_another_admin(): void
    {
        $schoolAdmin = User::factory()->create(['role' => 2, 'sid' => '7']);
        foreach ([['role' => 4, 'sid' => '8'], ['role' => 3, 'sid' => '8'], ['role' => 2, 'sid' => '7'], ['role' => 1, 'sid' => '7']] as $other) {
            $person = User::factory()->create($other);
            $this->actingAs($schoolAdmin)->post("/admin/impersonate/{$person->id}")->assertForbidden();
            $this->assertAuthenticatedAs($schoolAdmin);
        }
        // without a school of their own, nobody
        $lost = User::factory()->create(['role' => 2, 'sid' => null]);
        $this->actingAs($lost)->post('/admin/impersonate/' . User::factory()->create(['role' => 4, 'sid' => null])->id)->assertForbidden();
    }

    /** Only as the students of their own classes: Tests\Feature\Tutor\StudentWorkTest. */
    public function test_a_tutor_cannot_view_as_a_student_who_is_not_theirs(): void
    {
        $tutor = User::factory()->create(['role' => 3, 'sid' => '7']);
        $student = User::factory()->create(['role' => 4, 'sid' => '7']);

        $this->actingAs($tutor)->post("/admin/impersonate/{$student->id}")->assertForbidden();
        $this->assertAuthenticatedAs($tutor);
    }

    public function test_cannot_impersonate_another_super_admin(): void
    {
        $superAdmin = User::factory()->create(['role' => 1]);
        $otherSuperAdmin = User::factory()->create(['role' => 1]);

        $response = $this->actingAs($superAdmin)->post("/admin/impersonate/{$otherSuperAdmin->id}");

        $response->assertForbidden();
        $this->assertAuthenticatedAs($superAdmin);
    }

    public function test_cannot_start_a_second_impersonation_while_already_impersonating(): void
    {
        $superAdmin = User::factory()->create(['role' => 1]);
        $studentOne = User::factory()->create(['role' => 4]);
        $studentTwo = User::factory()->create(['role' => 4]);

        $this->actingAs($superAdmin)->post("/admin/impersonate/{$studentOne->id}");

        // Still authenticated as studentOne now - but the admin/impersonate
        // route is gated role:super_admin, so a student hitting it is
        // rejected before start() even runs; confirms stacking is blocked
        // either way.
        $response = $this->post("/admin/impersonate/{$studentTwo->id}");

        $response->assertForbidden();
        $this->assertAuthenticatedAs($studentOne);
    }

    public function test_stop_without_an_active_impersonation_is_forbidden(): void
    {
        $student = User::factory()->create(['role' => 4]);

        $response = $this->actingAs($student)->post('/impersonate/stop');

        $response->assertForbidden();
    }
}
