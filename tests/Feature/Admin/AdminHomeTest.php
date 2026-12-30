<?php

namespace Tests\Feature\Admin;

use App\Models\CityProposal;
use App\Models\ClassSpendingMonth;
use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\LegalDetail;
use App\Models\MailSender;
use App\Models\Petition;
use App\Models\SchoolClass;
use App\Models\SchoolContract;
use App\Models\SchoolDomain;
use App\Models\SchoolForm;
use App\Models\SchoolHoliday;
use App\Models\SchoolMonthSetting;
use App\Models\User;
use App\Services\AdminHome;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * The Dashboard of the Admin for somebody who begins (Daniel, 2026-12-30: «para una persona que empieza, que sea más intuitiva e
 * informativa»): what their school still needs, what waits for them, what people usually come to do and the classes with what
 * they have this month; and the students that the search box finds. App\Services\AdminHome.
 */
class AdminHomeTest extends TestCase
{
    use RefreshDatabase;

    private SchoolDomain $school;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-11-10 10:00:00');
        $this->school = $this->school('Zedville Academy');
    }

    private function school(string $name): SchoolDomain
    {
        return SchoolDomain::create(['school_name' => $name, 'school_code' => 'Z' . strtoupper(uniqid()), 'school_domain' => uniqid() . '.test']);
    }

    private function classOf(SchoolDomain $school, string $name, ?string $level = 'Rookie'): SchoolClass
    {
        $grade = Grade::create(['sid' => $school->id, 'name' => 'Grade of ' . $name, 'grade_level_id' => $level ? GradeLevel::where('name', $level)->value('id') : null]);

        return SchoolClass::create(['sid' => $school->id, 'name' => $name, 'grade_id' => $grade->id]);
    }

    private function person(int $role, ?SchoolDomain $school = null): User
    {
        return User::factory()->create(['role' => $role, 'sid' => $school->id ?? $this->school->id]);
    }

    private function student(SchoolClass $class, string $name): User
    {
        return User::factory()->create(['role' => 4, 'sid' => $class->sid, 'grade' => $class->id, 'name' => $name]);
    }

    /** Who runs Zedville is written: until then no school can sign its contract. */
    private function owner(): void
    {
        config(['zedville.contact_email' => 'hello@zedville.example']);
        LegalDetail::current()->fill(['name' => 'Dana Prueba', 'address' => 'Calle Uno 1, 28001 Madrid', 'country' => 'ES'])->save();
    }

    /** The Dashboard of somebody, in the school. */
    private function home(User $user, ?SchoolDomain $school = null)
    {
        return $this->actingAs($user)->withSession(['selected_school' => $school->id ?? $this->school->id])->get('/admin/dashboard')->assertOk();
    }

    public function test_a_new_school_says_what_it_still_needs_until_it_is_ready(): void
    {
        $super = $this->person(1);
        $missing = fn () => $this->home($super)->viewData('steps')->where('done', false)->pluck('name')->all();

        $this->home($super)->assertSee('Getting Zedville Academy ready')->assertSee('0 of 7 done');
        $this->assertSame(['Grades and classes', 'School year', 'Holidays', 'Tutors', 'Contract', 'Students', 'This month\'s activities'], $missing());

        // a grade without a level gives nothing to its classes: it says which
        $class = $this->classOf($this->school, 'Class 8A', null);
        $this->home($super)->assertSee('Without a level, so without activities: Class 8A.');
        $class->grade->update(['grade_level_id' => GradeLevel::where('name', 'Rookie')->value('id')]);
        $this->home($super)->assertSee('1 grade, 1 class');

        $months = SchoolMonthSetting::create(['school_id' => $this->school->id, 'start_month' => 9]);
        $this->home($super)->assertSee('It starts in September. Choose its last month too');
        $months->update(['end_month' => 6]);
        $this->home($super)->assertSee('From September to June');

        SchoolHoliday::create(['school_id' => $this->school->id, 'name' => 'Winter holidays', 'start_date' => '2026-12-22', 'end_date' => '2027-01-07']);
        $this->home($super)->assertSee('Next: Winter holidays, from 22 December')->assertSee('No tutor yet: Class 8A.');
        $class->tutors()->attach($this->person(3)->id);

        $this->owner();
        SchoolContract::ofSchool($this->school)->sign(['school_name' => 'Zedville Academy', 'school_address' => 'Calle Mayor 5, Madrid', 'signer_name' => 'Ana Prueba', 'signer_position' => 'Head',
            'signer_email' => 'ana@school.example', 'dpo' => '', 'accept' => '1'], 'en');
        $this->home($super)->assertSee('Nobody yet in Class 8A. Send the class its link.')
            ->assertSee(route('admin.registration.index', ['class' => $class->id]), false);

        $this->student($class, 'Leo Prueba');
        $this->assertSame(['This month\'s activities'], $missing());
        $this->home($super)->assertSee('6 of 7 done')->assertSee('Nothing to do yet in Class 8A. The Automation gives a class its whole year at once.');

        // a notice isn't an activity
        $event = fn (string $title) => DB::table('calendar_events')->insert(['sid' => $this->school->id, 'classId' => $class->id, 'title' => $title, 'position' => 'required',
            'start' => '2026-11-02 00:00:00', 'end' => '2026-12-01 00:00:00', 'created_at' => now(), 'updated_at' => now()]);
        $event('Bring a calculator');
        $this->assertSame(['This month\'s activities'], $missing());
        $event('Emergency Fund');
        $this->home($super)->assertSee('Zedville Academy is ready')->assertDontSee('Getting Zedville Academy ready')->assertSee('1 activity');
    }

    /** What the school doesn't do isn't among its steps, and the contract only once there is somebody on the other side. */
    public function test_a_school_admin_sees_their_own_steps_and_a_tutor_none(): void
    {
        $this->assertSame(['Grades and classes', 'School year', 'Holidays', 'Tutors', 'Students'], $this->home($this->person(2))->viewData('steps')->pluck('name')->all());
        $this->owner();
        $this->home($this->person(2))->assertSee('Your school still has to sign the contract')->assertSee(route('admin.data-protection'), false);

        $this->assertCount(0, $this->home($this->person(3))->assertSee('You don\'t have a class yet.', false)->viewData('steps'));
    }

    public function test_a_school_that_begins_later_or_is_on_holiday_is_not_missing_activities(): void
    {
        $class = $this->classOf($this->school, 'Class 8A');
        $this->student($class, 'Leo Prueba');
        $row = fn () => $this->home($this->person(1))->viewData('grades')->first()->classes->first();

        $this->assertSame([null, null, 0], [$row()->away, $row()->plan, $row()->activities]);
        $class->update(['first_month' => '2027-02']);
        $this->assertSame('Begins in February', $row()->away);
        $class->update(['first_month' => null]);
        SchoolHoliday::create(['school_id' => $this->school->id, 'name' => 'A long rest', 'start_date' => '2026-11-01', 'end_date' => '2026-11-30']);
        $this->assertSame('Holidays', $row()->away);
        $this->assertTrue($this->home($this->person(1))->viewData('steps')->firstWhere('key', 'activities')->done);
        SchoolHoliday::query()->delete();
        ClassSpendingMonth::create(['class_id' => $class->id, 'month' => '2026-11', 'plan' => 2]);
        $this->home($this->person(1))->assertSee('Automation, plan 2');
    }

    public function test_without_a_school_a_super_admin_sees_all_of_theirs_with_what_each_needs(): void
    {
        $other = $this->school('Other School');
        $this->student($this->classOf($other, 'Class 7B'), 'Eva Prueba');
        $this->school('School of Somebody Else');
        $admin = User::factory()->create(['role' => User::ROLE_SUPER_ADMIN, 'promised_at' => now()]);
        SchoolDomain::whereIn('id', [$this->school->id, $other->id])->update(['super_admin_id' => $admin->id]);

        $page = $this->actingAs($admin)->withSession(['selected_school' => null])->get('/admin/dashboard')->assertOk()
            ->assertSee('Which school do you want to work on?')->assertSee('NO SCHOOL SELECTED')->assertDontSee('Getting ')->assertDontSee('School of Somebody Else');
        $schools = $page->viewData('allSchools')->keyBy('school_name');
        $this->assertCount(2, $schools);
        $this->assertSame([[1, 1], [0, 0]], [[$schools['Other School']->classes, $schools['Other School']->students], [$schools['Zedville Academy']->classes, $schools['Zedville Academy']->students]]);
        $this->assertSame(['School year', 'Holidays', 'Tutors', 'Contract', 'This month\'s activities'], $schools['Other School']->missing->all());
        $page->assertSee('Still missing: School year, Holidays, Tutors, Contract, This month');
    }

    /** The first explanation closes, and stays in Help; what people come to do opens. */
    public function test_the_dashboard_begins_with_three_points_and_the_everyday_things_open(): void
    {
        $class = $this->classOf($this->school, 'Class 8A');
        foreach ([1 => 'The schools', 2 => 'Your school', 3 => 'Your classes'] as $role => $first) {
            $user = $this->person($role);
            $role === 3 && $class->tutors()->attach($user->id);
            $this->home($user)->assertSeeInOrder(['New here? The Admin in three points', '<b>' . $first . '</b>', 'Got it, close this', 'What do you want to do?'], false);
            foreach (AdminHome::tasks($user) as $task) {
                $task->blank || $this->get($task->url)->assertOk();
            }
            $this->get('/admin/help')->assertOk()->assertSee('The Admin in three points')->assertDontSee('Got it, close this');
        }
    }

    /** The number on the bell, in the menu and on the Dashboard: only what this person answers. */
    public function test_what_waits_is_only_what_this_person_answers(): void
    {
        $mine = $this->classOf($this->school, 'Class 8A');
        $theirs = $this->classOf($this->school, 'Class 8B');
        foreach ([$mine, $theirs, $theirs] as $i => $class) {
            Petition::create(['title' => 'More benches ' . $i, 'description' => 'x', 'created_by' => $this->student($class, 'Student ' . $i)->id, 'sid' => $class->sid, 'class_id' => $class->id, 'status' => 'pending']);
        }
        CityProposal::create(['sid' => $this->school->id, 'grade_id' => $theirs->grade_id, 'type' => 'quote', 'value' => 'Save first, spend later', 'status' => 'pending', 'proposed_by' => $this->student($theirs, 'Student 4')->id]);
        SchoolForm::create(['name' => 'New School', 'token' => str_repeat('a', 40), 'lang' => 'en', 'answers' => [], 'sent_at' => now()]);
        $tutor = $this->person(3);
        $mine->tutors()->attach($tutor->id);
        $counts = fn (User $user) => $this->home($user)->viewData('waiting')->map->count->all();

        $this->assertSame(['forms' => 1, 'petitions' => 3, 'proposals' => 1], $counts($this->person(1)));
        $this->assertSame(['petitions' => 1], $counts($tutor));
        $this->assertSame([], $counts($this->person(2)));   // they only look at them: the tutors answer

        $this->home($this->person(1))->assertSee('New School has answered the school form.')->assertSee('3 petitions of the students wait for your answer.')
            ->assertSee('<span class="zvt-count">7</span>', false)   // and two things that Zedville itself still needs (platform)
            ->assertSee('title="4 waiting for you"', false);
        $this->home($tutor)->assertSee('One petition of the students waits for your answer.')->assertSee('<span class="zvt-count">1</span>', false);
        $this->home($this->person(2))->assertDontSee('zvt-count', false)->assertSee('Nothing waits for you.');
    }

    public function test_what_zedville_needs_once_is_only_for_the_owner_and_goes_away(): void
    {
        $this->home($this->person(1))->assertSee('Once, for all of Zedville')->assertSee('Connect the address Zedville writes from.')->assertSee('Write who is responsible');
        $superAdmin = User::factory()->create(['role' => User::ROLE_SUPER_ADMIN, 'promised_at' => now()]);
        $this->school->update(['super_admin_id' => $superAdmin->id]);
        foreach ([$superAdmin, $this->person(2)] as $other) {
            $this->home($other)->assertDontSee('Once, for all of Zedville');
        }

        $this->owner();
        MailSender::create(['provider' => 'gmail', 'address' => 'sender@gmail.com', 'password' => 'abcdabcdabcdabcd']);
        $this->home($this->person(1))->assertDontSee('Once, for all of Zedville');
    }

    /** The students of the search box: only those the person may open. */
    public function test_the_search_box_finds_only_the_students_one_may_open(): void
    {
        $mine = $this->classOf($this->school, 'Class 8A');
        $other = $this->classOf($this->school, 'Class 8B');
        $abroad = $this->classOf($this->school('Other School'), 'Class 8C');
        [$a, $b, $c] = [$this->student($mine, 'Leonor Uno'), $this->student($other, 'Leonor Dos'), $this->student($abroad, 'Leonor Tres')];
        $tutor = $this->person(3);
        $mine->tutors()->attach($tutor->id);
        $find = fn (User $user, string $words, $school = 'own') => collect($this->actingAs($user)->withSession(['selected_school' => $school === 'own' ? $this->school->id : $school])
            ->getJson(route('admin.find', ['q' => $words]))->assertOk()->json());

        $this->assertSame([['n' => 'Leonor Uno', 's' => 'Student of ' . $mine->full_name, 'u' => url('admin/my-students/' . $a->id)]], $find($tutor, 'leonor')->all());
        $this->assertSame(['Leonor Dos', 'Leonor Uno'], $find($this->person(2), 'leonor')->pluck('n')->all());
        $this->assertSame(['Leonor Dos', 'Leonor Uno'], $find($this->person(1), 'leonor')->pluck('n')->all());   // the school chosen
        $this->assertSame(['Leonor Dos', 'Leonor Tres', 'Leonor Uno'], $find($this->person(1), 'leonor', null)->pluck('n')->all());
        $this->get($find($tutor, 'leonor')[0]['u'])->assertOk();
        $this->actingAs($this->person(2))->get($find($this->person(2), $b->email)[0]['u'])->assertOk()->assertSee('Leonor Dos');

        // the classes too, with their students
        $this->assertSame(['Class Class 8A', 'Class Class 8B'], $find($this->person(2), 'class 8')->pluck('n')->all());
        $this->assertSame([url('admin/my-students') . '#class-' . $mine->id], $find($tutor, 'class 8')->pluck('u')->all());
        // one letter, or a sign that means «anything» for the database, finds nobody
        $this->assertSame([[], [], []], [$find($tutor, 'l')->all(), $find($this->person(1), '%%')->all(), $find($this->person(1), '__')->all()]);

        // more than there is room for: the last one opens the list of Students with the same words
        foreach (range(1, 7) as $i) {
            $this->student($other, 'Berta ' . $i);
        }
        $rows = $find($super = $this->person(1), 'berta');
        $this->assertSame([7, 'See every student with «berta»'], [$rows->count(), $rows->last()['n']]);
        $this->actingAs($super)->withSession(['selected_school' => $this->school->id])->get($rows->last()['u'])->assertOk()->assertSee('Berta 7')->assertDontSee('Leonor Uno');
        auth()->logout();
        $this->getJson(route('admin.find', ['q' => 'leonor']))->assertUnauthorized();
    }
}
