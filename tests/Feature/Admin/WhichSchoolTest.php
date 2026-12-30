<?php

namespace Tests\Feature\Admin;

use App\Models\AutopilotPeriod;
use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\Loan;
use App\Models\SalaryBonus;
use App\Models\SchoolClass;
use App\Models\SchoolDomain;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * With many schools, the pages with classes and students ask first which one (Daniel, 2026-12-30: "at the beginning, I might have 2-5
 * schools at all, but later, I might have 100"). App\Http\Middleware\WhichSchool.
 */
class WhichSchoolTest extends TestCase
{
    use RefreshDatabase;

    private const ASK = 'In which school?';

    private function schools(int $many, ?User $admin = null): void
    {
        foreach (range(1, $many) as $n) {
            $school = SchoolDomain::create(['school_name' => ($admin ? $admin->name . ' ' : 'Own ') . $n, 'school_code' => 'Z' . strtoupper(uniqid()), 'school_domain' => uniqid() . '.test', 'super_admin_id' => $admin?->id]);
            $grade = Grade::create(['sid' => $school->id, 'name' => 'Grade 8', 'grade_level_id' => GradeLevel::where('name', 'Rookie')->value('id')]);
            SchoolClass::create(['sid' => $school->id, 'name' => 'Class of ' . $school->school_name, 'grade_id' => $grade->id]);
        }
    }

    private function person(int $role, string $name = 'Nora'): User
    {
        return User::factory()->create(['role' => $role, 'sid' => null, 'name' => $name, 'promised_at' => now()]);
    }

    public function test_up_to_five_schools_are_seen_together(): void
    {
        $nora = $this->person(User::ROLE_SUPER_ADMIN);
        $this->schools(5, $nora);
        foreach (['admin/calendar', 'admin/grade', 'admin/student', 'admin/learning/games'] as $page) {
            $this->actingAs($nora)->get($page)->assertOk()->assertDontSee(self::ASK);
        }
        // the grades are made in a school, so even two schools ask; it used to send to the Dashboard with an error
        $this->get('admin/grades')->assertOk()->assertSee(self::ASK)->assertSee('Nora 5');
    }

    public function test_with_more_the_page_asks_which_one_and_then_opens(): void
    {
        $nora = $this->person(User::ROLE_SUPER_ADMIN);
        $this->schools(6, $nora);
        $this->schools(1, $this->person(User::ROLE_SUPER_ADMIN, 'Oscar'));
        $this->actingAs($nora);
        foreach (['calendar', 'student', 'grade', 'staff', 'autopilot', 'salary-bonuses', 'ledger', 'login-question/school-month-settings', 'spending/automation', 'spending/plans', 'intermediate/setup'] as $page) {
            $this->get('admin/' . $page)->assertOk()->assertSee(self::ASK)->assertSee('Nora 6')->assertDontSee('Oscar 1')->assertDontSee('all your schools together');
        }

        // the page they wanted, as they wanted it
        $third = SchoolDomain::where('school_name', 'Nora 3')->value('id');
        $this->get('admin/calendar?add=1')->assertSee('name="then" value="admin/calendar?add=1"', false);
        $this->post('admin/school', ['school_id' => $third, 'then' => 'admin/calendar?add=1'])->assertRedirect('admin/calendar?add=1')->assertSessionHas('selected_school', (string) $third);
        $this->get('admin/calendar?add=1')->assertOk()->assertDontSee(self::ASK)->assertSee('Class of Nora 3')->assertDontSee('Class of Nora 4');
        // no school again: it asks again. What a page asks for by itself, without being opened, is never a question
        $this->post('admin/school', ['school_id' => '']);
        $this->get('admin/calendar')->assertSee(self::ASK);
        $this->getJson('admin/calendar/activities')->assertOk()->assertJson([]);
        // a page that isn't of a school, and one that names it
        $this->get('admin/petition')->assertOk()->assertDontSee(self::ASK);
        $this->get('admin/login-question/school-month-settings?school=' . $third)->assertOk()->assertDontSee(self::ASK);
    }

    public function test_the_same_can_still_be_given_in_every_school_at_once(): void
    {
        $nora = $this->person(User::ROLE_SUPER_ADMIN);
        $this->schools(6, $nora);
        $this->actingAs($nora)->get('admin/learning/games')->assertOk()->assertSee(self::ASK)->assertSee('Show the classes of all your schools together');
        $this->get('admin/learning/games?schools=every')->assertOk()->assertDontSee(self::ASK)->assertSee('Class of Nora 1')->assertSee('Class of Nora 6');
        // from then on it doesn't ask where something is given, and it does in the lists
        $this->get('admin/education/donation')->assertOk()->assertDontSee(self::ASK);
        $this->get('admin/student')->assertOk()->assertSee(self::ASK);
        // until a school is chosen and left
        $this->post('admin/school', ['school_id' => SchoolDomain::where('school_name', 'Nora 2')->value('id')]);
        $this->get('admin/learning/games')->assertOk()->assertSee('Class of Nora 2')->assertDontSee('Class of Nora 1');
        $this->post('admin/school', ['school_id' => '']);
        $this->get('admin/learning/games')->assertOk()->assertSee(self::ASK);
    }

    public function test_the_owner_chooses_among_all_of_them_by_who_looks_after_each(): void
    {
        $this->schools(3, $this->person(User::ROLE_SUPER_ADMIN));
        $this->schools(3);
        $this->actingAs($this->person(User::ROLE_OWNER, 'Olivia'))->get('admin/grade')->assertOk()
            ->assertSeeInOrder([self::ASK, 'You look after them', 'Own 1', 'Own 3', 'Nora', 'Nora 1', 'Nora 3']);
        // of what is the same for every school there is nothing to choose
        $this->get('admin/npos')->assertOk()->assertDontSee(self::ASK);
    }

    /** Their loans, bonuses, absences… followed whoever asked, not the school that says the top of the page. */
    public function test_the_lists_of_students_are_of_the_open_school(): void
    {
        $nora = $this->person(User::ROLE_SUPER_ADMIN);
        $this->schools(2, $nora);
        foreach ([1 => 'Ada', 2 => 'Blas'] as $n => $name) {
            $school = SchoolDomain::where('school_name', 'Nora ' . $n)->first();
            $student = User::factory()->create(['role' => 4, 'sid' => $school->id, 'grade' => SchoolClass::where('sid', $school->id)->value('id'), 'name' => $name . ' Prueba', 'nickname' => $name]);
            SalaryBonus::create(['sid' => $school->id, 'student_id' => $student->id, 'granted_by' => $nora->id, 'amount' => 10, 'type' => 'Bonus', 'reason' => 'Helped a classmate', 'start_date' => today(), 'status' => 'active']);
            AutopilotPeriod::create(['sid' => $school->id, 'student_id' => $student->id, 'class_id' => $student->grade, 'start_date' => today(), 'end_date' => today()->addDay(), 'reason' => 'Hospital', 'created_by' => $nora->id, 'status' => 'active']);
            Loan::create(['user_id' => $student->id, 'sid' => $school->id, 'amount' => 1000, 'months' => 12, 'tae' => 0.1, 'instalment' => 88, 'interest_total' => 56, 'status' => 'active', 'cancel_until' => today()]);
        }
        $first = SchoolDomain::where('school_name', 'Nora 1')->value('id');
        foreach ([$nora, $this->person(User::ROLE_OWNER, 'Olivia')] as $who) {
            foreach (['admin/salary-bonuses', 'admin/autopilot', 'admin/loans'] as $page) {
                $this->actingAs($who)->withSession(['selected_school' => (string) $first])->get($page)->assertOk()->assertSee('Ada')->assertDontSee('Blas');
                $this->withSession(['selected_school' => null])->get($page)->assertOk()->assertSee('Ada')->assertSee('Blas');
            }
        }
        // what is done to one student doesn't depend on it: a notice can be about another school
        $this->actingAs($nora)->withSession(['selected_school' => (string) $first]);
        $this->assertTrue($nora->canManageStudent(User::where('nickname', 'Blas')->value('id')));
    }

    public function test_the_school_s_own_people_are_never_asked_and_the_address_to_go_to_is_of_the_admin(): void
    {
        $this->schools(7);
        $school = SchoolDomain::where('school_name', 'Own 4')->first();
        foreach ([2 => 'admin/student', 3 => 'admin/calendar'] as $role => $page) {
            $this->actingAs(User::factory()->create(['role' => $role, 'sid' => $school->id]))->get($page)->assertOk()->assertDontSee(self::ASK);
        }
        $this->actingAs($this->person(User::ROLE_OWNER, 'Olivia'));
        foreach (['https://example.com/admin/x', '//example.com', 'admin/../logout', 'logout', "admin/calendar\nx", 'admin//example.com:80'] as $bad) {
            $this->post('admin/school', ['school_id' => $school->id, 'then' => $bad])->assertRedirect('admin/dashboard');
        }
    }
}
