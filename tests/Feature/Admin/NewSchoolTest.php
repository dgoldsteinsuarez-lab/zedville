<?php

namespace Tests\Feature\Admin;

use App\Models\EasyActivity;
use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\SchoolClass;
use App\Models\SchoolDomain;
use App\Models\SchoolMonthSetting;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * A whole new school, through the same screens Daniel uses (2026-12-22: "abriré cuentas nuevas para una
 * escuela ficticia, para hacer tests"): the school, a grade, a class, its admin and tutor, students added by
 * hand and signing up on their own, an activity, and everyone's first login.
 */
class NewSchoolTest extends TestCase
{
    use RefreshDatabase;

    private const PASSWORD = 'Zedville-2026!';

    public function test_a_new_school_from_the_first_screen_to_the_students_first_login(): void
    {
        Carbon::setTestNow('2026-12-22 10:00');
        $super = User::factory()->create(['role' => 1, 'sid' => null]);
        $this->actingAs($super);

        // the school, and it as the one being managed
        $this->post(route('admin.admin.school-domain.add'), ['school_name' => 'Fictitious School', 'school_code' => 'FIC001',
            'school_domain' => 'fictitious.example', 'timezone' => 'Europe/Berlin'])->assertSessionHasErrors(['start_month', 'end_month']);
        $this->post(route('admin.admin.school-domain.add'), ['school_name' => 'Fictitious School', 'school_code' => 'FIC001',
            'school_domain' => 'fictitious.example', 'timezone' => 'Europe/Berlin', 'start_month' => 9, 'end_month' => 6])->assertSessionHasNoErrors();
        $school = SchoolDomain::where('school_domain', 'fictitious.example')->sole();
        $this->assertSame([9, 6], [SchoolMonthSetting::schoolStartMonth($school->id), SchoolMonthSetting::schoolEndMonth($school->id)]);
        $this->post(route('admin.admin.school'), ['school_id' => $school->id])->assertSessionHasNoErrors();

        // a grade with its level and language, and its class
        $this->post(route('admin.grades.store'), ['name' => 'Grade 8', 'grade_level_id' => GradeLevel::where('name', 'Rookie')->value('id'),
            'default_language' => 'es', 'language_mode' => 'locked'])->assertSessionHasNoErrors();
        $grade = Grade::where('sid', $school->id)->sole();
        $this->post(route('admin.admin.grade.add'), ['name' => '8A', 'grade_id' => $grade->id])->assertSessionHasNoErrors();
        $class = SchoolClass::where('sid', $school->id)->sole();
        $this->assertSame(['locked', 'es'], [$class->language_mode, $class->default_language]);

        // the staff, each with a temporary password shown once
        $passwords = [];
        foreach ([2 => 'admin', 3 => 'tutor'] as $role => $who) {
            $passwords[$who] = $this->post(route('admin.staff.store'), ['name' => ucfirst($who) . ' Fictitious', 'nickname' => ucfirst($who),
                'email' => $who . '@fictitious.example', 'role' => $role, 'sid' => $school->id, 'class_ids' => $role === 3 ? [$class->id] : []])
                ->assertSessionHasNoErrors()->getSession()->get('temporary_password');
            $this->assertNotEmpty($passwords[$who]);
        }

        // a mission for the class this month
        $mission = EasyActivity::whereNull('sid')->orderBy('id')->first();
        $this->post(route('admin.engagement.easy-activities.assign', $mission->id), ['cid' => $class->id, 'position' => 'required',
            'start_date' => '2026-12-01', 'end_date' => '2026-12-31'])->assertSessionHasNoErrors();
        $this->assertSame(1, DB::table('calendar_events')->where('classId', $class->id)->count());

        // one student added by hand, who finishes the account in Register, and one who signs up
        $this->post(route('admin.admin.student.add-student'), ['name' => 'Ana Added', 'email' => 'ana@fictitious.example',
            'password' => self::PASSWORD, 'grade' => $class->id])->assertSessionHasNoErrors();
        $this->post('/logout');
        $register = ['classCode' => $class->classCode, 'password' => 'my-own-password', 'password_confirmation' => 'my-own-password'];
        $this->post('/register', ['name' => 'Ana Added', 'nickname' => 'Ana', 'email' => 'ana@fictitious.example', 'current_password' => self::PASSWORD] + $register)
            ->assertRedirect(route('login'));
        $this->post('/register', ['name' => 'Ben Signedup', 'nickname' => 'Ben', 'email' => 'ben@fictitious.example'] + $register)
            ->assertRedirect(route('login'));

        $students = User::where('role', 4)->where('sid', $school->id)->orderBy('email')->get();
        $this->assertSame(['ana@fictitious.example', 'ben@fictitious.example'], $students->pluck('email')->all());
        $this->assertSame([$class->id], $students->pluck('grade')->map(fn ($id) => (int) $id)->unique()->values()->all());
        $this->assertCount(2, $students->pluck('citizenId')->unique());

        // everyone's first login: the students start with the Mayor's welcome, in the class's language
        foreach ($students as $student) {
            $this->post('/login', ['email' => $student->email, 'password' => 'my-own-password'])->assertRedirect();
            $this->assertAuthenticatedAs($student);
            $this->followingRedirects()->get(route('dashboard'))->assertOk()->assertSee('lang="es"', false);
            $this->post('/logout');
        }
        foreach (['admin' => 'admin/dashboard', 'tutor' => 'admin/my-students'] as $who => $page) {
            $this->post('/login', ['email' => $who . '@fictitious.example', 'password' => $passwords[$who]])->assertRedirect();
            $this->followingRedirects()->get(url($page))->assertOk();
            User::where('email', $who . '@fictitious.example')->update(['must_change_password' => false]);
            $this->app['auth']->forgetGuards();
            $this->followingRedirects()->get(url($page))->assertOk()->assertSee('8A');
            $this->post('/logout');
        }
    }

    public function test_the_address_decides_the_school_of_a_student_added_by_hand(): void
    {
        $here = SchoolDomain::create(['school_name' => 'Here', 'school_code' => 'H1', 'school_domain' => 'here.example']);
        $there = SchoolDomain::create(['school_name' => 'There', 'school_code' => 'T1', 'school_domain' => 'there.example']);
        $class = SchoolClass::create(['sid' => (string) $there->id, 'name' => 'There 8A', 'classCode' => 'TH8A01']);
        $add = fn (string $email, ?int $classId = null) => $this->withSession(['selected_school' => (string) $here->id])
            ->post(route('admin.admin.student.add-student'), ['name' => 'Cleo', 'email' => $email, 'password' => self::PASSWORD, 'grade' => $classId]);

        $this->actingAs(User::factory()->create(['role' => 1]));
        $add('cleo@nowhere.example')->assertSessionHasErrors('email');
        $add('cleo@here.example', $class->id)->assertSessionHasErrors('grade');   // a class of another school
        $add('cleo@there.example', $class->id)->assertSessionHasNoErrors();
        $this->assertSame((string) $there->id, (string) User::where('email', 'cleo@there.example')->value('sid'));

        // a School Admin only adds to their own school
        $this->actingAs(User::factory()->create(['role' => 2, 'sid' => (string) $here->id]));
        $add('dan@there.example')->assertSessionHasErrors('email');
        $add('dan@here.example')->assertSessionHasNoErrors();
        $this->get(url('admin/student'))->assertOk()->assertSee('@here.example')->assertDontSee('@there.example');
    }

    /** Counting students gave a deleted student's number away again. */
    public function test_a_citizen_id_is_never_given_twice(): void
    {
        $year = now()->year;
        foreach ([1, 2, 3] as $n) {
            User::factory()->create(['role' => 4, 'citizenId' => "ZV-$year-000$n"]);
        }
        User::where('citizenId', "ZV-$year-0001")->delete();

        $this->assertSame("ZV-$year-0004", User::nextCitizenId());
    }
}
