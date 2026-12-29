<?php

namespace Tests\Feature;

use App\Console\Commands\CleanPersonalData;
use App\Models\LegalDetail;
use App\Models\MailSender;
use App\Models\SchoolClass;
use App\Models\SchoolContract;
use App\Models\SchoolDomain;
use App\Models\SchoolForm;
use App\Models\User;
use App\Services\PersonalData;
use App\Services\SchoolSetup;
use App\Support\Legal;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * The legal pages, the contract each school signs and the Super Admin's page for them (Daniel, 2026-12-26: "No tengo
 * dinero para que un experto revise la política de privacidad, céntrate en hacerlo bien"). What the texts promise has to
 * be what the program does: the periods, the companies and the names come from the code.
 */
class LegalPagesTest extends TestCase
{
    use RefreshDatabase;

    private const PARTY = ['school_name' => 'Colegio San José', 'school_address' => 'Calle Mayor 5, Madrid', 'signer_name' => 'Ana Prueba',
        'signer_position' => 'Directora', 'signer_email' => 'ana@colegio.example', 'dpo' => '', 'accept' => '1'];

    private function owner(array $details = []): void
    {
        config(['zedville.contact_email' => 'hello@zedville.example']);
        LegalDetail::current()->fill($details + ['name' => 'Dana Prueba', 'address' => 'Calle Uno 1, 28001 Madrid', 'country' => 'ES'])->save();
    }

    private function school(string $name = 'Colegio San José', array $more = []): SchoolDomain
    {
        return SchoolDomain::create($more + ['school_name' => $name, 'school_code' => substr(md5($name), 0, 6), 'school_domain' => md5($name) . '.example', 'timezone' => 'Europe/Madrid']);
    }

    public function test_every_page_says_it_all_in_the_four_languages(): void
    {
        foreach ([false, true] as $complete) {
            $complete && $this->owner();
            foreach (array_keys(config('zedville.languages')) as $language) {
                foreach (Legal::PAGES as $page => $route) {
                    $html = $this->get(route($route, ['lang' => $language]))->assertOk()->getContent();
                    $text = strip_tags(preg_replace('~<(script|style)\b.*?</\1>~s', '', $html));
                    $this->assertDoesNotMatchRegularExpression('/(?<![\w:\/]):[a-z]+(_[a-z]+)*\b/', $text, "$page in $language has something without filling in");
                    $this->assertDoesNotMatchRegularExpression('/\blegal\.[a-z_.]+/', $text, "$page in $language misses a text");
                    $this->assertDoesNotMatchRegularExpression('/\*\*|\]\(/', $text, "$page in $language shows its marks");
                    if ($complete && !in_array($page, ['terms'], true)) {
                        $this->assertStringContainsString('Dana Prueba', $text, "$page in $language doesn't say who runs Zedville");
                    }
                }
            }
        }
    }

    public function test_the_periods_of_the_privacy_page_are_those_of_the_nightly_cleaning(): void
    {
        $text = strip_tags($this->get(route('privacy-policy', ['lang' => 'en']))->getContent());
        foreach (['student_months' => '%d months without', 'mood_months' => 'the %d before', 'login_days' => '%d days', 'help_days' => '%d days', 'trace_years' => '%d years'] as $what => $says) {
            $this->assertStringContainsString(sprintf($says, CleanPersonalData::KEEP[$what]), $text);
        }
        $this->artisan('schedule:list')->expectsOutputToContain('privacy:clean --write');
    }

    public function test_a_school_signs_once_and_the_contract_stays_as_it_was(): void
    {
        $contract = SchoolContract::ofSchool($this->school());
        $this->get(route('legal.school.contract', 'guess'))->assertNotFound();

        // nothing to sign while nobody knows who runs Zedville
        $this->get($contract->link())->assertOk()->assertDontSee('id="sign"', false)->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        $this->post(route('legal.school.sign', $contract->token), self::PARTY)->assertRedirect();
        $this->assertFalse($contract->fresh()->isSigned());

        $this->owner();
        $this->get($contract->link('contract', ['lang' => 'es']))->assertOk()->assertSee('id="sign"', false)->assertSee('Firmar por el colegio');
        $this->post(route('legal.school.sign', $contract->token), ['lang' => 'es', 'accept' => '', 'signer_position' => ''] + self::PARTY)
            ->assertSessionHasErrors(['accept' => 'Para firmar, marque esta casilla.', 'signer_position' => 'Falta esta respuesta.']);
        $this->assertFalse($contract->fresh()->isSigned());

        $this->post(route('legal.school.sign', $contract->token), ['lang' => 'es'] + self::PARTY)->assertSessionHasNoErrors()->assertRedirect();
        $contract->refresh();
        $this->assertSame([Legal::VERSION, 'es', 'Directora'], [$contract->version, $contract->language, $contract->signer_position]);
        $this->assertSame(hash('sha256', $contract->document), $contract->document_hash);
        foreach (['Dana Prueba', 'Colegio San José', 'Calle Mayor 5, Madrid', 'Ana Prueba', 'Hostinger International Ltd.'] as $says) {
            $this->assertStringContainsString($says, $contract->document);
        }

        // what was accepted doesn't move, whatever changes later, and nobody signs over it
        $this->owner(['name' => 'Another Name']);
        $this->post(route('legal.school.sign', $contract->token), ['signer_name' => 'Somebody Else'] + self::PARTY)->assertRedirect();
        $this->assertSame('Ana Prueba', $contract->fresh()->signer_name);
        $this->get($contract->link('contract', ['lang' => 'es']))->assertSee('El contrato está firmado')->assertSee('Dana Prueba')->assertDontSee('Another Name')->assertDontSee('id="sign"', false);
        $this->get($contract->link('families', ['lang' => 'es']))->assertOk()->assertSee('Calle Mayor 5, Madrid');
        $this->get($contract->link('sheet', ['lang' => 'es']))->assertOk()->assertSee('Colegio San José');
    }

    public function test_a_new_version_is_signed_apart_from_the_old_one(): void
    {
        $this->owner();
        $school = $this->school();
        $old = SchoolContract::ofSchool($school);
        $old->sign(self::PARTY, 'es');
        $this->assertTrue(SchoolContract::ofSchool($school)->is($old));

        $old->update(['version' => '2020-01-01']);
        $new = SchoolContract::ofSchool($school);
        $this->assertFalse($new->is($old));
        $this->assertSame([false, 'es', 'Ana Prueba'], [$new->isSigned(), $new->language, $new->suggested('signer_name')]);
        $this->assertTrue(SchoolContract::signedBy($school->id));
        $this->assertTrue(SchoolContract::ofSchool($school)->is($new));
    }

    public function test_the_letter_to_the_families_follows_what_the_school_chose_about_the_moods(): void
    {
        $this->owner();
        $school = $this->school();
        $contract = SchoolContract::ofSchool($school);
        $letter = fn () => $this->get($contract->link('families', ['lang' => 'en']))->assertOk();
        $question = '“How are you feeling today?”';
        $slip = e(__('legal.families.consent.title', [], 'en'));

        $letter()->assertSee($question)->assertDontSee($slip, false);
        $school->update(['mood' => 'tutor']);
        $letter()->assertSee($slip, false);
        $school->update(['mood' => 'off']);
        $letter()->assertDontSee($question)->assertDontSee($slip, false);
    }

    public function test_the_form_of_the_school_brings_its_contract(): void
    {
        $this->owner();
        $form = SchoolForm::start('San José', 'es');
        $answers = ['school' => ['name' => 'Colegio San José', 'city' => 'Madrid', 'country' => 'España', 'timezone' => 'Europe/Madrid', 'start_month' => 9, 'end_month' => 6,
            'domain' => 'colegio.example', 'contact_name' => 'Ana Prueba', 'contact_email' => 'ana@colegio.example', 'mood' => 'tutor'],
            'classes' => [['name' => '9A', 'level' => 'rookie', 'students' => 25, 'first' => now()->startOfMonth()->addMonth()->format('Y-m'), 'minutes' => '30', 'years' => 'two', 'language' => 'es',
                'language_level' => 'standard', 'switch' => 'yes', 'tutor_name' => null, 'tutor_email' => null]]];
        $this->post(route('school-form.store', $form->token), array_replace_recursive($answers, ['school' => ['mood' => 'everybody']]))->assertSessionHasErrors('school.mood');
        $this->assertDatabaseCount('school_contracts', 0);

        $this->post(route('school-form.store', $form->token), $answers)->assertSessionHasNoErrors();
        $contract = SchoolContract::sole();
        $this->assertSame(['Colegio San José', 'es', 'tutor', 'Ana Prueba'], [$contract->school_name, $contract->language, $contract->mood(), $contract->suggested('signer_name')]);
        $this->get($form->link())->assertOk()->assertSee('Falta un paso: firmar el contrato')->assertSee($contract->link(), false);

        // the answers can still change, and the contract follows the name until it is signed
        $this->post(route('school-form.store', $form->token), array_replace_recursive($answers, ['school' => ['name' => 'Colegio San José de Madrid']]))->assertSessionHasNoErrors();
        $this->assertSame('Colegio San José de Madrid', SchoolContract::sole()->school_name);

        // the school is created: with the contract, and with percentages until the families have accepted more
        $admin = User::factory()->create(['role' => 1]);
        $this->actingAs($admin);
        $this->get(route('admin.school-forms.show', $form))->assertOk()->assertSee("isn't signed yet", false)->assertSee('The school wants the tutors to see each answer.');
        $this->post(route('admin.school-forms.create', $form), SchoolSetup::draft($form->fresh()))->assertSessionHasNoErrors();
        $school = SchoolDomain::where('school_domain', 'colegio.example')->sole();
        $this->assertSame('class', $school->mood);
        $this->assertSame($school->id, (int) $contract->fresh()->school_id);
        $this->assertStringContainsString("isn't signed yet", implode(' ', SchoolSetup::toDo($form->fresh())));
        $this->assertStringContainsString("the families' written consent", implode(' ', SchoolSetup::toDo($form->fresh())));

        $contract->fresh()->sign(self::PARTY, 'es');
        $school->update(['mood' => 'tutor']);
        $this->assertStringNotContainsString('contract', implode(' ', SchoolSetup::toDo($form->fresh())));
        $this->assertStringNotContainsString('consent', implode(' ', SchoolSetup::toDo($form->fresh())));
        $this->post('/logout');
        $this->get($form->link())->assertOk()->assertSee('El contrato está firmado');
    }

    public function test_the_super_admin_writes_who_runs_zedville_and_sends_the_contracts(): void
    {
        config(['zedville.contact_email' => 'hello@zedville.example']);
        $school = $this->school();
        SchoolClass::create(['sid' => $school->id, 'name' => '9A', 'classCode' => '111111', 'default_language' => 'fr']);
        $this->actingAs(User::factory()->create(['role' => 1]));

        $this->get(route('admin.privacy'))->assertOk()->assertSee('Before real ones, write it below')->assertSee('Make its link')->assertSee('disabled', false);
        $this->post(route('admin.privacy.contract', $school))->assertStatus(422);
        $this->put(route('admin.privacy.update'), ['kind' => 'person', 'name' => 'Dana Prueba', 'address' => 'Calle Uno 1', 'country' => 'Spain'])->assertSessionHasErrors('country');
        $this->put(route('admin.privacy.update'), ['kind' => 'person', 'name' => 'Dana Prueba', 'address' => 'Calle Uno 1', 'country' => 'ES'])->assertSessionHasNoErrors();
        $this->put(route('admin.privacy.update'), ['kind' => 'person', 'name' => 'Dana Prueba', 'address' => 'Calle Dos 2', 'country' => 'ES'])->assertSessionHasNoErrors();
        $this->assertSame('Calle Dos 2', LegalDetail::sole()->address);

        $this->post(route('admin.privacy.contract', $school))->assertRedirect(route('admin.privacy') . '#school-' . $school->id);
        $contract = SchoolContract::sole();
        $this->assertSame('fr', $contract->language); // as most of its classes
        $this->get(route('admin.privacy'))->assertOk()->assertSee('Waiting for the signature')->assertSee($contract->link(), false);
        $contract->sign(self::PARTY, 'fr');
        $this->get(route('admin.privacy'))->assertSee('by Ana Prueba (Directora)');

        foreach ([2, 3, 4] as $role) {
            $this->actingAs(User::factory()->create(['role' => $role, 'sid' => $school->id]))->get(route('admin.privacy'))->assertForbidden();
        }
    }

    /** Daniel, 2026-12-26: "no quiero poner mi nombre". */
    public function test_a_company_runs_zedville_and_only_the_schools_read_who_signs_for_it(): void
    {
        config(['zedville.contact_email' => 'hello@zedville.example']);
        $this->actingAs(User::factory()->create(['role' => 1]));
        $company = ['kind' => 'company', 'name' => 'Ciudad de Prueba S.L.', 'address' => 'Calle Uno 1, 28001 Madrid', 'country' => 'ES', 'tax_id' => 'B00000000',
            'registry' => 'Registro Mercantil de Madrid, hoja M-1', 'signer_name' => 'Dana Prueba', 'signer_position' => 'Administradora única'];
        foreach (['tax_id', 'registry', 'signer_name', 'signer_position'] as $missing) {
            $this->put(route('admin.privacy.update'), array_diff_key($company, [$missing => 1]))->assertSessionHasErrors($missing);
        }
        $this->put(route('admin.privacy.update'), $company)->assertSessionHasNoErrors();
        $this->assertTrue(LegalDetail::sole()->isComplete());
        $contract = SchoolContract::ofSchool($this->school());
        $this->post('/logout');

        foreach (array_keys(config('zedville.languages')) as $language) {
            foreach (Legal::PAGES as $page => $route) {
                $this->get(route($route, ['lang' => $language]))->assertOk()->assertDontSee('Dana Prueba')->assertDontSee(':signer');
            }
            $this->get(route('legal.notice', ['lang' => $language]))->assertSee('Ciudad de Prueba S.L.')->assertSee('B00000000')->assertSee('hoja M-1');
            $this->get($contract->link('contract', ['lang' => $language]))->assertOk()->assertSee('Dana Prueba, Administradora única, ')->assertSee('Dana Prueba (Administradora única)');
        }
        $contract->sign(self::PARTY, 'es');
        $this->assertStringContainsString('Ofrecido por Ciudad de Prueba S.L., representada por Dana Prueba (Administradora única)', $contract->fresh()->document);

        // a person again: nothing of the company stays
        $this->actingAs(User::factory()->create(['role' => 1]))->put(route('admin.privacy.update'), ['kind' => 'person', 'name' => 'Dana Prueba', 'tax_id' => ''] + $company)->assertSessionHasNoErrors();
        $this->assertSame([null, null, null, null], array_values(LegalDetail::sole()->only('tax_id', 'registry', 'signer_name', 'signer_position')));
    }

    public function test_while_nobody_runs_it_yet_the_pages_say_that_zedville_is_being_tested(): void
    {
        config(['zedville.contact_email' => 'hello@zedville.example']);
        $this->get(route('legal.notice', ['lang' => 'es']))->assertOk()->assertSee('Zedville está en pruebas')->assertSee('hello@zedville.example');
        $this->get(route('privacy-policy', ['lang' => 'es']))->assertOk()->assertSee('sin alumnos reales')->assertDontSee('[nombre pendiente');
        $this->owner();
        $this->get(route('legal.notice', ['lang' => 'es']))->assertDontSee('en pruebas')->assertSee('Dana Prueba');
        $this->get(route('privacy-policy', ['lang' => 'es']))->assertDontSee('en pruebas')->assertSee('Dana Prueba');
    }

    public function test_the_school_admin_gets_to_the_contract_without_asking_anybody(): void
    {
        $this->owner();
        $school = $this->school();
        $admin = User::factory()->create(['role' => 2, 'sid' => $school->id]);

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()->assertSee('Your school still has to sign the contract')->assertSee('Data protection');
        $this->get(route('admin.data-protection'))->assertRedirect(SchoolContract::ofSchool($school)->link('contract', ['lang' => 'en']));
        SchoolContract::sole()->sign(self::PARTY, 'es');
        $this->get(route('admin.dashboard'))->assertOk()->assertDontSee('Your school still has to sign the contract');
    }

    public function test_zedville_does_not_write_from_a_personal_gmail_to_a_school_with_a_contract(): void
    {
        $this->owner();
        [$tests, $real] = [$this->school('Tests'), $this->school('Real')];
        SchoolContract::ofSchool($real)->sign(self::PARTY, 'es');
        [$a, $b] = [User::factory()->create(['role' => 4, 'sid' => $tests->id]), User::factory()->create(['role' => 4, 'sid' => $real->id])];

        MailSender::create(['provider' => 'gmail', 'address' => 'somebody@gmail.com', 'password' => 'secret']);
        $this->assertSame([true, false], [MailSender::reaches('a@school.org', $a), MailSender::reaches('b@school.org', $b)]);
        $this->assertSame(['Hostinger International Ltd.'], array_column(Legal::subprocessors(), 'name'));

        MailSender::query()->update(['provider' => 'hostinger', 'address' => 'no-reply@zedville.example']);
        $this->assertTrue(MailSender::reaches('b@school.org', $b));
        $this->assertSame([['hosting', 'mailbox']], array_column(Legal::subprocessors(), 'does'));
    }

    public function test_a_contract_ends_with_its_school_and_goes_three_years_later(): void
    {
        $this->owner();
        [$signed, $unsigned] = [$this->school('Signed'), $this->school('Unsigned')];
        SchoolContract::ofSchool($signed)->sign(self::PARTY, 'es');
        SchoolContract::ofSchool($unsigned);

        foreach ([$signed, $unsigned] as $school) {
            app(PersonalData::class)->deleteSchool($school);
        }
        $this->assertSame([$signed->id], SchoolContract::pluck('school_id')->map(fn ($id) => (int) $id)->all());
        $this->assertNotNull(SchoolContract::sole()->ended_at);

        $this->travel(CleanPersonalData::KEEP['trace_years'])->years();
        $this->travel(-1)->days(); // the clock goes on during the test: on the very day, a slow second would count
        $this->artisan('privacy:clean --write');
        $this->assertDatabaseCount('school_contracts', 1);
        $this->travel(2)->days();
        $this->artisan('privacy:clean --write');
        $this->assertDatabaseCount('school_contracts', 0);
        $this->assertSame(1, DB::table('privacy_actions')->where('action', 'clean')->count());
    }

    public function test_a_student_can_read_them_before_finishing_the_activation(): void
    {
        $student = User::factory()->create(['role' => 4, 'sid' => $this->school()->id]);
        $this->withMiddleware(\App\Http\Middleware\EnsureCitizenActivation::class)->actingAs($student);
        $this->get(route('dashboard'))->assertRedirect();
        foreach (['legal.notice', 'privacy-policy', 'terms-conditions', 'profile.data'] as $page) {
            $this->get(route($page))->assertOk();
        }
    }

    public function test_a_new_password_logs_out_the_other_devices(): void
    {
        $tutor = User::factory()->create(['role' => 3, 'sid' => $this->school()->id]);
        $this->post('/login', ['email' => $tutor->email, 'password' => 'password'])->assertSessionHasNoErrors();
        $this->get(route('profile.data'))->assertOk();

        // changed here, this device stays inside
        $this->post(route('admin.updatePassword'), ['current_password' => 'password', 'password' => 'another-one-1', 'confirm_password' => 'another-one-1'])->assertSessionHasNoErrors();
        $this->get(route('profile.data'))->assertOk();

        $student = User::factory()->create(['role' => 4, 'sid' => $tutor->sid]);
        app('auth')->forgetGuards();
        session()->flush();
        $this->post('/login', ['email' => $student->email, 'password' => 'password'])->assertSessionHasNoErrors();
        $this->put(route('password.update'), ['current_password' => 'password', 'password' => 'another-one-2', 'password_confirmation' => 'another-one-2'])->assertSessionHasNoErrors();
        $this->get(route('profile.data'))->assertOk();
        session()->flush();
        app('auth')->forgetGuards();
        $this->post('/login', ['email' => $tutor->email, 'password' => 'another-one-1'])->assertSessionHasNoErrors();
        $this->get(route('profile.data'))->assertOk();

        // changed on another one, it doesn't
        User::find($tutor->id)->forceFill(['password' => \Illuminate\Support\Facades\Hash::make('from-elsewhere-1')])->save();
        app('auth')->forgetGuards();
        $this->get(route('profile.data'))->assertRedirect(route('login'));
    }

    public function test_the_pages_load_nothing_from_other_companies(): void
    {
        $headers = $this->get('/login')->assertOk()->headers;
        foreach (["default-src 'self'", "object-src 'none'", "frame-ancestors 'self'", 'https://www.youtube-nocookie.com'] as $rule) {
            $this->assertStringContainsString($rule, $headers->get('Content-Security-Policy'));
        }
        $this->assertSame(['SAMEORIGIN', 'nosniff', 'same-origin', null], [$headers->get('X-Frame-Options'), $headers->get('X-Content-Type-Options'), $headers->get('Referrer-Policy'), $headers->get('Strict-Transport-Security')]);
        $this->assertSame('max-age=31536000', $this->get('https://zedville.example/login')->headers->get('Strict-Transport-Security'));

        // what a page asks for by itself: programs, styles, typefaces, pictures and frames
        $outside = '~<(?:script|img|iframe|source|video|audio)\b[^>]*\bsrc\s*=\s*["\'](?:https?:)?//(?!www\.w3\.org)[^"\']+|<link\b[^>]*\bhref\s*=\s*["\'](?:https?:)?//[^"\']+|@import\s+(?:url\()?["\']?(?:https?:)?//[^"\')]+|url\(["\']?(?:https?:)?//[^"\')]+~i';
        $found = [];
        foreach ([resource_path('views'), public_path('asset/front/css'), public_path('asset/admin/css')] as $folder) {
            foreach (is_dir($folder) ? \Illuminate\Support\Facades\File::allFiles($folder) : [] as $file) {
                if (in_array($file->getExtension(), ['php', 'css'], true) && !str_contains(str_replace('\\', '/', $file->getPathname()), '/emails/')
                    && preg_match($outside, preg_replace('~\{\{--.*?--\}\}|/\*.*?\*/|<!--.*?-->~s', '', $file->getContents()), $match)) {
                    $found[] = $file->getRelativePathname() . ': ' . $match[0];
                }
            }
        }
        $this->assertSame([], $found);
    }

    public function test_the_budget_activity_is_built_from_its_source(): void
    {
        $source = str_replace("\r\n", "\n", file_get_contents(public_path('asset/front/js/mba.js')));
        $this->assertStringContainsString(sha1($source), strtok(file_get_contents(public_path('asset/front/js/mba.build.js')), "\n"),
            'mba.js has changed: run "node tools/compile-mba.mjs"');
    }
}
