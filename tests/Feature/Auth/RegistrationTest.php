<?php

namespace Tests\Feature\Auth;

use App\Models\SchoolClass;
use App\Models\SchoolDomain;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    /**
     * Daniel, 2026-10-19: the Name field's HTML maxlength was 8 - a
     * student couldn't even finish typing "Esperanza". Server-side
     * validation has always allowed up to 255 (RegisteredUserController);
     * the HTML attribute just never matched it.
     */
    public function test_name_field_allows_a_full_name_not_just_eight_characters(): void
    {
        $response = $this->get('/register');

        $response->assertSee('name="name"', false);
        $response->assertDontSee('name="name" value="{{old(\'name\')}}" required autofocus minlength="3" maxlength="8"', false);

        preg_match('/<input[^>]*name="name"[^>]*maxlength="(\d+)"/', $response->getContent(), $matches);
        $this->assertNotEmpty($matches, 'Could not find a maxlength on the name field');
        $this->assertGreaterThanOrEqual(100, (int) $matches[1]);
    }

    /**
     * Zedville's sign-up (RegisteredUserController::store): a one-word
     * nickname, an email from an approved school domain and that school's
     * class code. The student then logs in themselves - they aren't signed
     * in automatically. Claiming an admin-created account is covered by
     * ClaimStagedAccountTest.
     */
    public function test_a_student_can_sign_up_with_a_school_email_and_class_code(): void
    {
        [$school, $class] = $this->schoolWithClass();

        $response = $this->post('/register', [
            'name' => 'Esperanza Gold',
            'nickname' => 'Esperanza',
            'email' => 'esperanza@zedville-school.test',
            'classCode' => 'ZV8A01',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('success');
        $this->assertGuest();
        $this->assertDatabaseHas('users', [
            'email' => 'esperanza@zedville-school.test', 'nickname' => 'Esperanza',
            'role' => '4', 'sid' => (string) $school->id, 'grade' => $class->id,
        ]);
    }

    public function test_an_email_from_an_unapproved_school_domain_cannot_sign_up(): void
    {
        $this->schoolWithClass();

        $response = $this->from('/register')->post('/register', [
            'name' => 'Someone Else',
            'nickname' => 'Someone',
            'email' => 'someone@gmail.com',
            'classCode' => 'ZV8A01',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertDatabaseMissing('users', ['email' => 'someone@gmail.com']);
    }

    /** Daniel, 2026-10-25: "todo tiene que estar en sus respectivos idiomas" - it was in English only until 2026-12-26. */
    public function test_the_page_is_in_the_visitors_language(): void
    {
        foreach (['en' => 'Create your account', 'es' => 'Crea tu cuenta', 'fr' => 'Crée ton compte', 'de' => 'Erstelle dein Konto'] as $language => $title) {
            $page = $this->get('/register?lang=' . $language)->assertOk()->assertSee($title)->assertDontSee('login.register.')
                ->assertDontSee('FinEdu')->assertDontSee('Get in Touch');
            foreach (__('login.register', [], $language) as $key => $text) {
                if (!preg_match('/^(bad|taken|not|other|need|wrong)/', $key)) {
                    $page->assertSee($text);
                }
            }
        }
    }

    /** Less work for the school (Daniel, 2026-12-26): it sends each class one link, and the code is already in it. */
    public function test_the_link_of_a_class_brings_its_code(): void
    {
        [, $class] = $this->schoolWithClass();
        $this->assertStringEndsWith('/register?code=ZV8A01', $class->joinLink());

        // in Admin one button copies the code and another the link
        $this->actingAs(\App\Models\User::factory()->create(['role' => 1]))->get('/admin/grade')->assertOk()
            ->assertSee('data-copy="ZV8A01"', false)->assertSee('data-copy="' . $class->joinLink() . '"', false);
        auth()->logout();
        $page = $this->get($class->joinLink())->assertOk();
        $this->assertMatchesRegularExpression('/<input[^>]*name="classCode"[^>]*value="ZV8A01"/', $page->getContent());
        // and it stays there when the language changes
        $this->assertMatchesRegularExpression('/href="[^"]*code=ZV8A01[^"]*lang=de"/', $page->getContent());
    }

    public function test_what_went_wrong_is_said_under_its_field_in_the_students_language(): void
    {
        $this->schoolWithClass();
        SchoolClass::create(['sid' => (string) SchoolDomain::create(['school_name' => 'Other', 'school_code' => 'OT-1', 'school_domain' => 'other.test'])->id,
            'name' => '7B', 'classCode' => 'OTHER1']);
        $this->get('/register?lang=es');
        $good = ['name' => 'Li Wei', 'nickname' => 'Li', 'email' => 'li@zedville-school.test', 'classCode' => 'ZV8A01', 'password' => 'tigre-nube'];

        foreach ([
            [['name' => ''], 'name', 'bad_name'], [['nickname' => 'Li Wei'], 'nickname', 'bad_nickname'], [['nickname' => 'L'], 'nickname', 'bad_nickname'],
            [['email' => 'li@gmail.com'], 'email', 'not_school'], [['classCode' => '000000'], 'classCode', 'bad_code'], [['classCode' => ''], 'classCode', 'bad_code'],
            [['classCode' => 'OTHER1'], 'classCode', 'bad_code'], // another school's
        ] as [$wrong, $field, $why]) {
            $this->from('/register')->post('/register', $wrong + $good)->assertRedirect('/register')
                ->assertSessionHasErrors([$field => __('login.register.' . $why, [], 'es')]);
        }
        $this->post('/register', ['password' => 'corta'] + $good)->assertSessionHasErrors(['password' => __('login.reset.short', [], 'es')]);
        $this->assertNull(session()->getOldInput('password'), 'A password is never kept');
        $this->assertDatabaseMissing('users', ['email' => 'li@zedville-school.test']);

        // a first name of two letters is a name; then the address is taken, however it is written
        $this->post('/register', ['email' => ' Li@Zedville-School.test '] + $good)->assertSessionHasNoErrors()->assertRedirect(route('login'));
        $this->assertDatabaseHas('users', ['email' => 'li@zedville-school.test', 'nickname' => 'Li']);
        $this->post('/register', $good)->assertSessionHasErrors(['email' => __('login.register.taken', [], 'es')]);
    }

    /** The log-in page says so, with the address already written. */
    public function test_after_signing_up_the_student_logs_in(): void
    {
        $this->schoolWithClass();
        $this->get('/register?lang=de');
        $this->followingRedirects()->post('/register', ['name' => 'Mia Roth', 'nickname' => 'Mia', 'email' => 'mia@zedville-school.test', 'classCode' => 'ZV8A01',
            'password' => 'tiger-wolke'])->assertOk()->assertSee(__('login.registered', [], 'de'))->assertSee('value="mia@zedville-school.test"', false);
        $this->post('/login', ['email' => 'mia@zedville-school.test', 'password' => 'tiger-wolke']);
        $this->assertAuthenticated();
    }

    /** A school is one address on the internet: thirty students at once are not an attack. */
    public function test_a_whole_class_can_sign_up_in_the_same_minute(): void
    {
        [, $class] = $this->schoolWithClass();
        foreach (range(1, 30) as $n) {
            $this->post('/register', ['name' => "Student {$n}", 'nickname' => "S{$n}", 'email' => "s{$n}@zedville-school.test", 'classCode' => 'ZV8A01', 'password' => 'tiger-wolke'])
                ->assertRedirect(route('login'));
        }
        $this->assertSame(30, $class->students()->count());
    }

    private function schoolWithClass(): array
    {
        $school = SchoolDomain::create([
            'school_name' => 'Zedville School', 'school_code' => 'ZS-' . uniqid(), 'school_domain' => 'zedville-school.test',
        ]);
        $class = SchoolClass::create(['sid' => (string) $school->id, 'name' => '8A', 'classCode' => 'ZV8A01']);

        return [$school, $class];
    }
}
