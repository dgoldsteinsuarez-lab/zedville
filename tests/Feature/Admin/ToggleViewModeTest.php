<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** «Student view»: everybody of the staff has the city too, and nobody else has anything to change to. */
class ToggleViewModeTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_staff_can_change_to_the_students_view(): void
    {
        foreach ([User::ROLE_OWNER, User::ROLE_SUPER_ADMIN, User::ROLE_SCHOOL_ADMIN, User::ROLE_TUTOR] as $role) {
            $this->actingAs(User::factory()->create(['role' => $role]))->withSession(['view_mode' => null])->get('/toggle-view-mode')
                ->assertRedirect('/dashboard')->assertSessionHas('view_mode', 'citizen');
        }
    }

    /** 0 was the first name of the Super Admin's role, and what an account made without a role got: it opens nothing now. */
    public function test_an_account_without_a_role_opens_nothing(): void
    {
        $nobody = User::factory()->create(['role' => 0]);
        $this->actingAs($nobody)->get('/toggle-view-mode')->assertSessionMissing('view_mode');
        $this->actingAs($nobody)->get('/admin/dashboard')->assertForbidden();
        $this->assertSame('Unknown', $nobody->role_name);
    }
}
