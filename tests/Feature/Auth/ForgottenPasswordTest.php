<?php

namespace Tests\Feature\Auth;

use App\Mail\SenderTest;
use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\MailSender;
use App\Models\PasswordHelp;
use App\Models\SchoolClass;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Symfony\Component\Mailer\Exception\TransportException;
use Tests\TestCase;

/**
 * A forgotten password without work for the school (Daniel, 2026-12-26: "quiero que la escuela haga el mínimo trabajo
 * posible, por eso, esto, hay que hacerlo de otra forma"): a link by e-mail, or a number that the tutor answers with a click.
 */
class ForgottenPasswordTest extends TestCase
{
    use RefreshDatabase;

    private SchoolClass $class;
    private User $student;
    private User $tutor;

    protected function setUp(): void
    {
        parent::setUp();
        $grade = Grade::create(['sid' => '1', 'name' => 'Grade 9', 'grade_level_id' => GradeLevel::where('name', 'Rookie')->value('id')]);
        $this->class = SchoolClass::create(['sid' => '1', 'name' => '9A', 'grade_id' => $grade->id]);
        $this->student = User::factory()->create(['role' => 4, 'sid' => '1', 'grade' => $this->class->id, 'name' => 'Lily Damien', 'nickname' => 'Lily', 'email' => 'lily@myschool.org', 'password' => Hash::make('the-old-one')]);
        $this->tutor = User::factory()->create(['role' => 3, 'sid' => '1']);
        $this->tutor->tutoredClasses()->attach($this->class->id);
    }

    private function connect(): void
    {
        MailSender::create(['provider' => 'gmail', 'address' => 'sender@gmail.com', 'password' => 'abcdabcdabcdabcd']);
    }

    /** The tutor's answer from another browser: the student's session goes on as it was. */
    private function answer(User $staff, PasswordHelp $help, bool $yes)
    {
        $kept = session()->all();
        $response = $this->actingAs($staff)->postJson(route('admin.password-help.answer', $help), ['yes' => $yes]);
        auth()->logout();
        session()->flush();
        session()->put($kept);

        return $response;
    }

    public function test_the_link_by_email_and_the_new_password(): void
    {
        Notification::fake();
        $this->connect();
        $this->get('/login?lang=de')->assertOk()->assertSee('Passwort vergessen?');
        $this->get('/forgot-password?email=lily@myschool.org')->assertOk()->assertSee('Gib deine Schul-E-Mail-Adresse ein')->assertSee('value="lily@myschool.org"', false);
        $this->post('/forgot-password', ['email' => ' Lily@MySchool.org '])->assertRedirect(route('password.sent'));
        $this->get('/forgot-password/sent')->assertOk()->assertSee('Schau in deine E-Mails')->assertSee('lily@myschool.org')->assertSee('meinem Tutor Bescheid geben');
        $this->assertSame(0, PasswordHelp::count()); // the tutor isn't told while the e-mail is enough

        $link = null;
        Notification::assertSentTo($this->student, ResetPassword::class, function ($notification, $channels, $notifiable, $locale) use (&$link) {
            app()->setLocale($locale);
            $mail = $notification->toMail($notifiable);
            $link = $mail->viewData['link'];
            $this->assertSame(['de', 'Wähle ein neues Passwort · Zedville', 'zedville', ['sender@gmail.com', 'Zedville'], 'Lily'], [$locale, $mail->subject, $mail->mailer, $mail->from, $mail->viewData['name']]);
            $this->assertStringContainsString('Mein Passwort wählen', view($mail->view[0], $mail->viewData)->render());
            $this->assertStringContainsString($link, view($mail->view[1], $mail->viewData)->render());

            return true;
        });
        $this->assertSame(['smtp.gmail.com', 587, 'abcdabcdabcdabcd'], array_values(array_intersect_key(config('mail.mailers.zedville'), array_flip(['host', 'port', 'password']))));

        $this->assertStringStartsWith(config('app.url') . '/reset-password/', $link);
        $page = $this->get(str_replace(config('app.url'), '', $link))->assertOk()->assertSee('Wähle ein neues Passwort')->assertSee('value="lily@myschool.org"', false);
        preg_match('/name="token" value="([^"]+)"/', $page->getContent(), $token);
        $this->post('/reset-password', ['token' => $token[1], 'email' => 'lily@myschool.org', 'password' => 'short'])->assertSessionHasErrors(['password' => 'Das Passwort braucht mindestens 8 Zeichen.']);
        $this->post('/reset-password', ['token' => $token[1], 'email' => 'lily@myschool.org', 'password' => 'tigre-nube-mesa'])->assertRedirect(route('login'));
        $this->get('/login')->assertSee('Fertig! Melde dich mit deinem neuen Passwort an.')->assertSee('value="lily@myschool.org"', false);
        $this->assertTrue(Hash::check('tigre-nube-mesa', $this->student->fresh()->password));

        // the link works once
        $this->post('/reset-password', ['token' => $token[1], 'email' => 'lily@myschool.org', 'password' => 'another-one'])->assertRedirect(route('password.request'))
            ->assertSessionHasErrors(['email' => 'Dieser Link gilt nicht mehr. Hol dir einen neuen.']);
        $this->assertTrue(Hash::check('tigre-nube-mesa', $this->student->fresh()->password));
    }

    public function test_without_email_the_tutor_lets_them_in_with_one_click(): void
    {
        Notification::fake();
        // no mailbox connected: straight to the tutor
        $this->get('/login?lang=es');
        $this->followingRedirects()->post('/forgot-password', ['email' => 'lily@myschool.org'])->assertOk()->assertSee('Enséñale este número a tu tutor')->assertSee('class="lf-number"', false);
        Notification::assertNothingSent();
        $help = PasswordHelp::sole();
        $this->get('/forgot-password/wait')->assertSee('>' . $help->number . '<', false);
        $this->getJson('/forgot-password/state')->assertExactJson(['state' => 'waiting']);
        $this->get('/forgot-password/enter')->assertRedirect(route('password.wait')); // not yet

        $this->assertSame([['Lily Damien', '9A', $help->number]], collect(\App\Http\Controllers\Admin\PasswordHelpController::list($this->tutor))->map(fn ($one) => [$one['name'], $one['class'], $one['number']])->all());
        $this->answer($this->tutor, $help, true)->assertExactJson(['done' => true, 'text' => 'Lily Damien can choose a new password now.']);
        $this->assertSame([], \App\Http\Controllers\Admin\PasswordHelpController::list($this->tutor));
        $this->assertSame($this->tutor->id, $help->fresh()->approved_by);

        $this->getJson('/forgot-password/state')->assertExactJson(['state' => 'approved']);
        $page = $this->followingRedirects()->get('/forgot-password/wait')->assertOk()->assertSee('Elige una contraseña nueva')->assertSee('value="lily@myschool.org"', false);
        preg_match('/name="token" value="([^"]+)"/', $page->getContent(), $token);
        $this->followingRedirects()->post('/reset-password', ['token' => $token[1], 'email' => 'lily@myschool.org', 'password' => 'tigre-nube-mesa'])->assertOk()->assertSee('Entra con tu contraseña nueva.');
        $this->assertTrue(Hash::check('tigre-nube-mesa', $this->student->fresh()->password));

        // the click was for once
        $this->assertSame(PasswordHelp::OVER, $help->fresh()->state());
    }

    public function test_only_the_browser_that_asked_gets_in(): void
    {
        $this->post('/forgot-password', ['email' => 'lily@myschool.org'])->assertRedirect(route('password.wait'));
        $help = PasswordHelp::sole();
        $this->answer($this->tutor, $help, true)->assertJson(['done' => true]);

        // another one, even knowing the request
        session()->flush();
        $this->getJson('/forgot-password/state')->assertExactJson(['state' => 'over']);
        $this->get('/forgot-password/enter')->assertRedirect(route('password.wait'));
        $this->get('/forgot-password/wait')->assertRedirect(route('password.request'));
        $this->withSession(['forgot' => ['email' => 'lily@myschool.org', 'help' => $help->id, 'secret' => 'guessed']])->get('/forgot-password/enter')->assertRedirect(route('password.wait'));
        $this->assertSame(0, DB::table('password_resets')->count());
    }

    public function test_who_sees_it_and_who_can_answer(): void
    {
        [$help] = PasswordHelp::ask($this->student);
        $list = fn (User $staff) => collect(\App\Http\Controllers\Admin\PasswordHelpController::list($staff))->pluck('id')->all();
        $other = User::factory()->create(['role' => 3, 'sid' => '1']);
        $admin = User::factory()->create(['role' => 2, 'sid' => '1']);
        $stranger = User::factory()->create(['role' => 2, 'sid' => '2']);
        $super = User::factory()->create(['role' => 1]);
        $this->assertSame([[$help->id], [$help->id], [], []], [$list($this->tutor), $list($admin), $list($other), $list($stranger)]);
        $this->actingAs($other)->postJson(route('admin.password-help.answer', $help), ['yes' => true])->assertForbidden();
        $this->actingAs($stranger)->postJson(route('admin.password-help.answer', $help), ['yes' => true])->assertForbidden();
        $this->actingAs($this->student)->postJson(route('admin.password-help.answer', $help), ['yes' => true])->assertForbidden();
        $this->assertSame(PasswordHelp::WAITING, $help->fresh()->state());

        // the Super Admin: in the school being managed...
        $this->assertSame([], $list($super));
        session(['selected_school' => '1']);
        $this->assertSame([$help->id], $list($super));
        // ...or when the student has nobody else
        session()->forget('selected_school');
        $this->tutor->tutoredClasses()->detach();
        $admin->delete();
        $this->assertSame([$help->id], $list($super));

        // the notice is in the admin's pages and in the tutor's student view, never in a student's
        $this->actingAs($this->tutor->fresh())->get(route('dashboard'))->assertSee('id="zvHelp"', false);
        $this->actingAs($super)->get(route('admin.mail-sender'))->assertOk()->assertSee('id="zvHelp"', false)->assertSee('Lily Damien');
        $this->finishActivation($this->student);
        $this->actingAs($this->student)->followingRedirects()->get(route('dashboard'))->assertOk()->assertDontSee('id="zvHelp"', false);
    }

    public function test_a_no_and_a_number_that_is_over(): void
    {
        $this->get('/login?lang=fr');
        $this->post('/forgot-password', ['email' => 'lily@myschool.org']);
        $first = PasswordHelp::sole();
        $this->answer($this->tutor, $first, false)->assertExactJson(['done' => true, 'text' => 'Nobody has been let in.']);
        $this->getJson('/forgot-password/state')->assertExactJson(['state' => 'refused']);
        $this->get('/forgot-password/wait')->assertOk()->assertSee('Ton tuteur a dit non');
        $this->answer($this->tutor, $first, true)->assertJson(['done' => false]); // answered already

        // asked again: the number before is no longer in use, nor this one an hour later
        $this->post('/forgot-password/tutor')->assertRedirect(route('password.wait'));
        $this->post('/forgot-password/tutor');
        $this->assertSame([PasswordHelp::REFUSED, PasswordHelp::OVER, PasswordHelp::WAITING], PasswordHelp::orderBy('id')->get()->map->state()->all());
        Carbon::setTestNow(now()->addMinutes(61));
        $this->get('/forgot-password/wait')->assertOk()->assertSee('n’est plus valable', false);
        $this->assertSame([], \App\Http\Controllers\Admin\PasswordHelpController::list($this->tutor));
        Carbon::setTestNow();
    }

    public function test_an_address_that_isnt_an_account_and_too_many_tries(): void
    {
        $this->get('/login?lang=es');
        $this->post('/forgot-password', ['email' => 'lily@'])->assertSessionHasErrors(['email' => 'Escribe tu correo completo, como tu@colegio.org.']);
        $this->post('/forgot-password', ['email' => 'lyli@myschool.org'])->assertSessionHasErrors(['email' => 'Ninguna cuenta tiene este correo. ¿Está bien escrito?']);
        for ($i = 0; $i < 6; $i++) {
            $this->post('/forgot-password', ['email' => 'lily@myschool.org'])->assertRedirect(route('password.wait'));
        }
        $this->post('/forgot-password', ['email' => 'lily@myschool.org'])->assertSessionHasErrors(['email' => 'Demasiados intentos. Espera 10 minutos.']);
        // a classmate, from the same school's connection, isn't stopped
        $mate = User::factory()->create(['role' => 4, 'sid' => '1', 'grade' => $this->class->id]);
        $this->post('/forgot-password', ['email' => $mate->email])->assertRedirect(route('password.wait'));
    }

    public function test_made_up_addresses_and_a_mailbox_that_fails_go_to_the_tutor(): void
    {
        $this->connect();
        $this->student->update(['email' => 'lily@my-school.zedville.com']);
        Notification::fake();
        $this->post('/forgot-password', ['email' => 'lily@my-school.zedville.com'])->assertRedirect(route('password.wait'));
        Notification::assertNothingSent();

        $this->student->update(['email' => 'lily@myschool.org']);
        Notification::swap($broken = \Mockery::mock(\Illuminate\Contracts\Notifications\Dispatcher::class));
        $broken->shouldReceive('send')->andThrow(new TransportException('Connection could not be established'));
        $this->post('/forgot-password', ['email' => 'lily@myschool.org'])->assertRedirect(route('password.wait'));
    }

    public function test_the_staff_have_no_tutor_to_ask(): void
    {
        config(['zedville.contact_email' => 'hello@zedville.example']);
        $this->post('/forgot-password', ['email' => $this->tutor->email])->assertRedirect(route('password.sent'));
        $this->get('/forgot-password/sent')->assertOk()->assertSee('Your School Admin can give you a new one.')->assertSee('mailto:hello@zedville.example', false)->assertDontSee('tell my tutor');
        $this->post('/forgot-password/tutor')->assertRedirect(route('password.request'));
        $this->assertSame(0, PasswordHelp::count());

        // a temporary password is over once they choose their own
        $this->tutor->update(['must_change_password' => true]);
        $this->post('/reset-password', ['token' => \Illuminate\Support\Facades\Password::broker()->createToken($this->tutor), 'email' => $this->tutor->email, 'password' => 'my-very-own-one'])->assertRedirect(route('login'));
        $this->assertFalse((bool) $this->tutor->fresh()->must_change_password);
    }

    public function test_the_super_admin_connects_a_mailbox_only_if_it_works(): void
    {
        $super = User::factory()->create(['role' => 1]);
        $this->actingAs(User::factory()->create(['role' => 2, 'sid' => '1']))->get(route('admin.mail-sender'))->assertForbidden();
        $this->actingAs($super)->get(route('admin.mail-sender'))->assertOk()->assertSee('Not connected.')->assertSee('App passwords');

        Mail::shouldReceive('mailer')->andReturnUsing(fn () => throw new TransportException('Failed to authenticate on SMTP server with username "x@gmail.com": 535-5.7.8 Username and Password not accepted.'));
        $this->put(route('admin.mail-sender.update'), ['provider' => 'gmail', 'address' => 'x@gmail.com', 'password' => 'my normal one'])->assertSessionHasErrors('password');
        $this->assertStringContainsString('It has to be an app password', session('errors')->first('password'));
        $this->assertNull(MailSender::connected());

        Mail::swap(new \Illuminate\Support\Testing\Fakes\MailFake(app('mail.manager')));
        $this->put(route('admin.mail-sender.update'), ['provider' => 'gmail', 'address' => 'x@gmail.com', 'password' => 'abcd efgh ijkl mnop'])->assertRedirect(route('admin.mail-sender'));
        Mail::assertSent(SenderTest::class, fn ($mail) => $mail->hasTo('x@gmail.com'));
        $this->assertSame(['x@gmail.com', 'abcdefghijklmnop'], [MailSender::connected()->address, MailSender::connected()->password]);
        $this->assertStringNotContainsString('abcdefghijklmnop', DB::table('mail_senders')->value('password'));
        $this->get(route('admin.mail-sender'))->assertSee('Connected: x@gmail.com')->assertDontSee('abcdefghijklmnop');
        $this->assertTrue(MailSender::reaches('someone@school.org'));

        $this->delete(route('admin.mail-sender.off'));
        $this->assertFalse(MailSender::reaches('someone@school.org'));
    }

    public function test_from_the_password_page_without_the_current_one(): void
    {
        $this->finishActivation($this->student);
        $this->actingAs($this->student)->post(route('logout'), ['forgot' => 1, 'lang' => 'es'])->assertRedirect(route('password.request', ['email' => 'lily@myschool.org', 'lang' => 'es']));
        $this->assertGuest();
        $this->actingAs($this->student)->post(route('logout'))->assertRedirect('/');
    }
}
