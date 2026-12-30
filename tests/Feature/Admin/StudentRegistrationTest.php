<?php

namespace Tests\Feature\Admin;

use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\SchoolClass;
use App\Models\SchoolDomain;
use App\Models\User;
use App\Services\StudentRegistration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Admin > Register students (Daniel, 2026-12-29: «en Admin es difícil entender cómo se puede registrar un alumno ... hacerlo
 * más sencillo para alguien que use el Admin sin conocerlo ... con un template para mandar a los alumnos o al colegio»).
 */
class StudentRegistrationTest extends TestCase
{
    use RefreshDatabase;

    private function school(string $name = 'Here', ?string $domain = null): SchoolDomain
    {
        return SchoolDomain::create(['school_name' => "$name School", 'school_code' => $name, 'school_domain' => $domain ?? strtolower($name) . '.example']);
    }

    private function classOf(SchoolDomain $school, string $name = 'Class Alpha', string $language = 'es'): SchoolClass
    {
        $grade = Grade::firstOrCreate(['sid' => (string) $school->id, 'name' => 'Grade 8'], ['grade_level_id' => GradeLevel::where('name', 'Rookie')->value('id')]);

        return SchoolClass::create(['sid' => (string) $school->id, 'name' => $name, 'grade_id' => $grade->id, 'classCode' => SchoolClass::newCode(), 'default_language' => $language]);
    }

    private function person(int $role, ?SchoolDomain $school = null): User
    {
        return User::factory()->create(['role' => $role, 'sid' => $school ? (string) $school->id : null]);
    }

    public function test_each_person_finds_it_in_their_menu_and_sees_only_their_classes(): void
    {
        [$here, $there] = [$this->school(), $this->school('There')];
        [$a, $b, $far] = [$this->classOf($here), $this->classOf($here, 'Class Beta'), $this->classOf($there, 'Class Zeta')];
        $tutor = $this->person(3, $here);
        $tutor->tutoredClasses()->attach($a->id);
        $url = route('admin.registration.index');

        // the School Admin: in the menu, both classes and the three ways
        $this->actingAs($this->person(2, $here));
        $this->get('/admin/dashboard')->assertOk()->assertSee('Register students');
        $this->get('/admin/student')->assertOk()->assertSee($url, false)->assertDontSee('Invite Student')->assertDontSee('Add Student');
        $this->get($url)->assertOk()->assertSee('Class Alpha')->assertSee('Class Beta')->assertDontSee('Class Zeta')->assertDontSee('Copy the message');
        $this->get("$url?class={$a->id}")->assertOk()->assertSee('Send them a link')->assertSee('Show the code in class')->assertSee('Make the accounts yourself')->assertSee($a->classCode);
        $this->get("$url?class={$far->id}")->assertOk()->assertDontSee($far->classCode);
        $this->get(route('admin.registration.sheet', $far->id))->assertForbidden();
        $this->post(route('admin.registration.store', $far->id), ['students' => 'Ana, ana@there.example'])->assertForbidden();

        // the tutor: their class, already chosen, and no lists of accounts
        $this->actingAs($tutor);
        $this->get('/admin/my-students')->assertOk()->assertSee('Register students')->assertSee("$url?class={$a->id}", false);
        $this->get($url)->assertOk()->assertSee('Copy the message')->assertDontSee('Class Beta')->assertDontSee('Make the accounts yourself')->assertDontSee('the school: all its classes');
        $this->get(route('admin.registration.sheet', $b->id))->assertForbidden();
        $this->post(route('admin.registration.store', $a->id), ['students' => 'Ana, ana@here.example'])->assertForbidden();

        // the Super Admin chooses the school there, or comes from one of its classes
        $this->actingAs($this->person(1));
        session()->forget('selected_school');
        $this->get($url)->assertOk()->assertSee('Which school?')->assertSee('There School');
        $this->get("$url?school={$there->id}")->assertOk()->assertSee('Class Zeta')->assertDontSee('Class Beta');
        $this->get("$url?class={$b->id}")->assertOk()->assertSee($b->classCode)->assertSee('Already in ' . $b->short_name);

        $this->actingAs(User::factory()->create(['role' => 4]))->get($url)->assertForbidden();
    }

    public function test_the_messages_have_everything_a_student_or_a_school_needs_in_each_language(): void
    {
        $school = $this->school();
        $classes = collect([$a, $b] = [$this->classOf($school), $this->classOf($school, 'Class Beta')]);
        $madeUp = $this->school('Small', 'small.zedville.com');
        foreach (['en', 'es', 'fr', 'de'] as $locale) {
            $link = StudentRegistration::forStudents($school, $a, 'link', $locale);
            $this->assertStringContainsString($a->joinLink(), $link['body']);
            $this->assertStringContainsString('@here.example', $link['body']);
            $code = StudentRegistration::forStudents($school, $a, 'code', $locale)['body'];
            $this->assertStringContainsString($a->classCode, $code);
            $this->assertStringNotContainsString('?code=', $code);
            $whole = StudentRegistration::forSchool($school, $classes, $locale)['body'];
            foreach ([$a, $b] as $class) {
                $this->assertStringContainsString($class->joinLink(), $whole);
            }
            $this->assertStringContainsString('Here School', $whole);
            $one = StudentRegistration::forOne($a, 'ana@here.example', 'mitokasu482', $locale);
            $this->assertStringContainsString('mitokasu482', $one);
            $this->assertStringContainsString(__('login.register.given', [], $locale), $one, 'what they tick on the page');
            $this->assertStringContainsString('alex27@small.zedville.com', StudentRegistration::forStudents($madeUp, $a, 'link', $locale)['body']);
            foreach ([$link['subject'], $link['body'], $code, $whole, $one] as $text) {
                $this->assertDoesNotMatchRegularExpression('/registration\.|:(class|link|code|page|domain|email|tick|password|school|classes|address|message)\b/', $text, $locale);
            }
        }
        $this->actingAs($this->person(2, $school))->get(route('admin.registration.sheet', $a->id))->assertOk()
            ->assertSee('Crea tu cuenta en Zedville')->assertSee($a->classCode)->assertSee('@here.example');
    }

    public function test_the_school_makes_the_accounts_from_a_list_and_the_students_finish_them(): void
    {
        $school = $this->school();
        $class = $this->classOf($school);
        $this->actingAs($this->person(2, $school));
        $list = "Ana, ana@here.example\nBen\tBEN@here.example\n\n<carla.lopez@here.example>\n";
        $made = $this->post(route('admin.registration.store', $class->id), ['students' => $list])->assertRedirect(route('admin.registration.index', ['class' => $class->id]))->getSession()->get('made');

        $this->assertSame([['Ana', 'ana@here.example'], ['Ben', 'ben@here.example'], ['Carla', 'carla.lopez@here.example']], array_map(fn ($one) => [$one['name'], $one['email']], $made));
        $this->assertCount(3, array_unique(array_column($made, 'password')));
        $this->assertSame([$class->id], User::where('role', 4)->pluck('grade')->map(fn ($id) => (int) $id)->unique()->all());
        $this->get(route('admin.registration.index', ['class' => $class->id]))->assertOk()->assertSee($made[0]['password'])->assertSee('Has to finish the account');
        $this->get(route('admin.registration.index', ['class' => $class->id]))->assertDontSee($made[0]['password']); // only once

        $this->post('/logout');
        $this->post('/register', ['name' => 'Ana', 'nickname' => 'Ani', 'email' => 'ana@here.example', 'classCode' => $class->classCode, 'current_password' => $made[0]['password'], 'password' => 'my-own-password'])
            ->assertSessionHasNoErrors()->assertRedirect(route('login'));
        $this->post('/login', ['email' => 'ana@here.example', 'password' => 'my-own-password'])->assertRedirect();
        $this->assertAuthenticatedAs(User::where('email', 'ana@here.example')->first());
    }

    public function test_a_list_with_a_mistake_makes_no_account_and_says_where_it_is(): void
    {
        $school = $this->school();
        $class = $this->classOf($school);
        User::factory()->create(['email' => 'old@here.example']);
        $this->actingAs($this->person(2, $school));
        $before = User::count();
        $this->post(route('admin.registration.store', $class->id), ['students' => "Ana, ana@here.example\nBen\nCleo, cleo@there.example\nOld, old@here.example\nAna again, ana@here.example"])
            ->assertSessionHasErrors('students');
        $said = implode(' ', session('errors')->get('students'));
        foreach (['Line 2', 'cleo@there.example', 'old@here.example already has an account', 'ana@here.example is there twice'] as $what) {
            $this->assertStringContainsString($what, $said);
        }
        $this->assertSame($before, User::count());
        $this->post(route('admin.registration.store', $class->id), ['students' => ' '])->assertSessionHasErrors('students');
    }
}
