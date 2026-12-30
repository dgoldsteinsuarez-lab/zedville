<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/** A new password for a student who has forgotten theirs. How accounts are made is in StudentRegistrationTest. */
class StudentPasswordTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_reset_an_existing_students_password(): void
    {
        $admin = User::factory()->create(['role' => 1]);
        $student = User::factory()->create(['role' => 4]);

        $response = $this->actingAs($admin)->post(route('admin.admin.student.reset-password', $student->id), [
            'password' => 'brand-new-password',
        ]);

        $response->assertRedirect();
        $this->assertTrue(Hash::check('brand-new-password', $student->fresh()->password));
    }
}
