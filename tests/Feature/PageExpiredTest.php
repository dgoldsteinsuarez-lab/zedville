<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

/**
 * A form sent from an expired page no longer shows Laravel's "419 Page Expired"
 * (App\Exceptions\Handler::pageExpired, Daniel 2026-11-16). The tests skip the
 * real CSRF check, so a route throws what VerifyCsrfToken throws.
 */
class PageExpiredTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Route::middleware('web')->post('/_test/expired-form', fn () => throw new TokenMismatchException('CSRF token mismatch.'));
    }

    public function test_a_guest_goes_back_to_the_log_in_page_with_a_notice_in_their_language(): void
    {
        $this->post('/_test/expired-form', ['email' => 'ana@school.test', 'password' => 'secret'])
            ->assertRedirect(route('login'))
            ->assertSessionHas('page_expired', true)
            ->assertSessionHasInput('email', 'ana@school.test')
            ->assertSessionMissing('_old_input.password');

        $this->withHeaders(['Accept-Language' => 'es'])->get(route('login'))->assertOk()
            ->assertSee('La página había caducado: la sesión se cierra tras un rato sin actividad. Vuelve a entrar.');
    }

    public function test_a_signed_in_student_goes_back_to_the_page_with_a_notice_in_their_language(): void
    {
        $student = User::factory()->create(['role' => 4, 'preferred_language' => 'de']);

        $this->actingAs($student)->from(route('dashboard'))
            ->post('/_test/expired-form', ['amount' => '25', 'pin' => '1234'])
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('error', 'Die Seite war abgelaufen, deshalb wurde nichts gespeichert. Versuch es bitte noch einmal.')
            ->assertSessionHasInput('amount', '25')
            ->assertSessionMissing('_old_input.pin');
    }

    public function test_a_page_script_gets_a_message_that_says_to_reload(): void
    {
        $student = User::factory()->create(['role' => 4, 'preferred_language' => 'fr']);

        $this->actingAs($student)->postJson('/_test/expired-form')
            ->assertStatus(419)
            ->assertExactJson(['status' => false, 'message' => "La page avait expiré\u{00A0}: rien n'a été enregistré. Recharge la page et réessaie."]);

        // like the shops' fetch(): a JSON body, without asking for JSON back
        $this->actingAs($student)->call('POST', '/_test/expired-form', [], [], [], ['CONTENT_TYPE' => 'application/json', 'HTTP_ACCEPT' => '*/*'], '{"pin":"1234"}')
            ->assertStatus(419)
            ->assertJson(['status' => false]);
    }
}
