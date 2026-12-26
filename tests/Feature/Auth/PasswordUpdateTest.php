<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PasswordUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_password_can_be_updated(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->put('/password', [
                'current_password' => 'password',
                'password' => 'new-password',
                'password_confirmation' => 'new-password',
            ]);

        // Back to the settings page's password tab (PasswordController::update).
        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile#tab2');

        $this->assertTrue(Hash::check('new-password', $user->refresh()->password));
    }

    public function test_correct_password_must_be_provided_to_update_password(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->put('/password', [
                'current_password' => 'wrong-password',
                'password' => 'new-password',
                'password_confirmation' => 'new-password',
            ]);

        $response
            ->assertSessionHasErrorsIn('updatePassword', 'current_password')
            ->assertRedirect('/profile');
    }

    /**
     * Daniel, 2026-12-25: "cuál es el propósito de la página Password, no se ve el password": the page says why the
     * boxes are empty, and a mistake opens its tab with the reason in the student's language.
     */
    public function test_the_page_explains_itself_and_says_what_was_wrong(): void
    {
        $user = User::factory()->create(['role' => 4, 'sid' => '1', 'preferred_language' => 'es']);
        $this->actingAs($user)->get('/profile')->assertOk()->assertSee(__('profile.password_intro', [], 'es'))->assertDontSee('********');

        $this->actingAs($user)->from('/profile')->followingRedirects()
            ->put('/password', ['current_password' => 'wrong-password', 'password' => 'short', 'password_confirmation' => 'other'])
            ->assertOk()->assertSee('Esa no es tu contraseña actual. Prueba otra vez.')->assertSee("const hashTab = 'tab2'", false);
    }
}
