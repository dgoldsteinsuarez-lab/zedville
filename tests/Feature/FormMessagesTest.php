<?php

namespace Tests\Feature;

use App\Models\BankAccount;
use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * What a form says when something is wrong, and the page of an address that can't be opened: until 2026-12-31 both were in
 * English for every student (Daniel: «que suene natural, claramente comprensible ... en todos los idiomas»).
 */
class FormMessagesTest extends TestCase
{
    use RefreshDatabase;

    private function student(string $language, string $level = 'standard'): User
    {
        $grade = Grade::create(['sid' => 1, 'name' => 'Grade ' . uniqid(), 'grade_level_id' => GradeLevel::firstOrCreate(['name' => 'Rookie'], ['sort_order' => 2])->id]);
        $class = SchoolClass::create(['sid' => 1, 'grade_id' => $grade->id, 'name' => 'Class ' . uniqid(), 'default_language' => $language, 'language_level' => $level]);
        $user = User::factory()->create(['role' => 4, 'sid' => 1, 'grade' => $class->id]);
        BankAccount::create(['student_id' => $user->id, 'sid' => 1, 'student_name' => 'Ana López', 'student_email' => $user->email,
            'primary_savings_account_number' => '123000-' . $user->id, 'emergency_fund_account_number' => '7000000001', 'money_market_account_number' => '8000000001',
            'card_iban' => 'ZV9288864684', 'card_swift' => 'UNIBYTHU', 'card_number' => '2000833288170212', 'card_valid' => now()->addYear()->toDateString(),
            'card_cvv' => '795', 'card_pin' => '1234', 'bank_name' => 'Universal Bank']);

        return $user;
    }

    private function wrongPin(User $user): \Illuminate\Testing\TestResponse
    {
        $this->actingAs($user)->from(route('bank.my_account'))->post(route('bank.updatePin'), [
            'bank_account_id' => BankAccount::where('student_id', $user->id)->value('id'), 'security_answer' => 1, 'new_pin' => '12', 'confirm_pin' => '13',
        ])->assertRedirect(route('bank.my_account'));

        return $this->actingAs($user)->get(route('bank.my_account'))->assertOk();
    }

    public function test_the_bank_says_what_is_wrong_in_the_students_language(): void
    {
        foreach ([
            'en' => ['The answer to the security question is not right.', 'The new PIN must have 4 digits.', 'The two PINs are not the same.'],
            'es' => ['La respuesta a la pregunta de seguridad no es correcta.', 'El PIN nuevo tiene que tener 4 cifras.', 'Los dos PIN no coinciden.'],
            'fr' => ['La réponse à la question de sécurité n’est pas correcte.', 'Le nouveau code secret doit avoir 4 chiffres.', 'Les deux codes secrets ne sont pas identiques.'],
            'de' => ['Die Antwort auf die Sicherheitsfrage stimmt nicht.', 'Die neue PIN muss 4 Ziffern haben.', 'Die beiden PINs stimmen nicht überein.'],
        ] as $language => $said) {
            $page = $this->wrongPin($this->student($language))->assertSeeInOrder($said);
            // nor «Pregunta de seguridad:: …»
            $this->assertDoesNotMatchRegularExpression('/:\s*:\s/u', strip_tags(strstr($page->getContent(), 'zb-question')));
        }
    }

    public function test_a_class_with_two_languages_reads_it_in_both(): void
    {
        $page = $this->wrongPin($this->student('es', 'hybrid'));

        $page->assertSee('<span class="zv-hy-t">Los dos PIN no coinciden.</span> <span class="zv-hy-e" lang="en">The two PINs are not the same.</span>', false)
            ->assertDontSee('zvhy:', false);
    }

    public function test_amounts_are_written_as_in_the_students_language(): void
    {
        $send = function (User $user, array $what) {
            $this->actingAs($user)->from(route('bank.transfer'))->post(route('bank.transfer_store'), $what + ['from_account' => 'x', 'to' => 'friend']);

            return $this->actingAs($user)->get(route('bank.transfer'))->assertOk();
        };

        $send($this->student('es'), ['amount' => 0])->assertSee('Escribe el número de cuenta.')->assertSee('Escribe el nombre que aparece en la cuenta.')
            ->assertSee("La cantidad mínima es de 0,01\u{00A0}Ƶ.")->assertDontSee('field is required');
        $send($this->student('de'), ['amount' => 5000000])->assertSee("Der Betrag darf höchstens 1.000.000\u{00A0}Ƶ sein.");
        // each language with its own numbers, and without the name of the field in the other one
        $both = $send($this->student('fr', 'hybrid'), ['amount' => 5000000, 'account_number' => 'a', 'beneficiary_name' => 'b', 'type' => 'soon']);
        $both->assertSee("Le montant maximum est de 1\u{202F}000\u{202F}000\u{00A0}Ƶ.")->assertSee("The maximum amount is Ƶ\u{00A0}1,000,000.")->assertDontSee('zvhy:', false);
    }

    public function test_the_nickname_has_the_same_rule_and_words_as_at_the_sign_up(): void
    {
        $user = $this->student('es');

        $this->actingAs($user)->from('/profile')->patch('/profile', ['nickname' => 'Ana María'])
            ->assertSessionHasErrors(['nickname' => 'Una sola palabra, de 2 a 15 caracteres.']);
    }

    public function test_a_page_that_does_not_exist_says_so_in_the_visitors_language(): void
    {
        foreach (['en' => 'This page doesn’t exist', 'es' => 'Esta página no existe', 'fr' => 'Cette page n’existe pas', 'de' => 'Diese Seite gibt es nicht'] as $language => $title) {
            // nobody logged in: the browser's language, and an address that isn't any page of Zedville
            $this->get('/no-such-page', ['Accept-Language' => $language])->assertNotFound()->assertSee($title)->assertSee('<html lang="' . $language . '">', false)->assertSee(url('/'));
        }
    }

    public function test_a_student_is_told_in_their_language_what_they_cannot_open_and_the_staff_why(): void
    {
        $german = $this->student('de');
        $this->actingAs($german)->get(route('admin.dashboard'), ['Accept-Language' => 'en'])->assertForbidden()
            ->assertSee('Du kannst diese Seite nicht öffnen')->assertSee('Zurück zu Zedville')->assertDontSee('Unauthorized')->assertDontSee('permission');
        // a class with two languages reads one here
        $this->actingAs($this->student('es', 'hybrid'))->get(route('admin.dashboard'))->assertForbidden()->assertSee('No puedes abrir esta página')->assertDontSee('zvhy:', false);

        $tutor = User::factory()->create(['role' => 3, 'sid' => 1]);
        $this->actingAs($tutor)->get(route('admin.city-map.index'))->assertForbidden()->assertSee('You do not have permission to access this.')->assertDontSee('ask your tutor');
    }
}
