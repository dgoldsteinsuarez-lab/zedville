<?php

namespace Tests\Feature\Admin;

use App\Http\Controllers\Admin\SuperAdminController;
use App\Models\CityProposal;
use App\Models\EasyActivity;
use App\Models\EmailCampaign;
use App\Models\EmailTemplate;
use App\Models\FinheroLibraryModule;
use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\Petition;
use App\Models\SchoolClass;
use App\Models\SchoolDomain;
use App\Models\SchoolForm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

/**
 * The Owner and the Super Admins (Daniel, 2026-12-30: "can I have, for example, 5 different superadmin, and each admin would handle
 * about 20 school. If this superadmin enters, he will only see his schools. Myself, I would be the super super admin, only I can
 * change the password of the superadmin and my Dashboard only shows the superadmin name and schools. I should be able to enter their
 * superadmin and do the same that they do"). That nothing of another one's schools can be reached is in ReachTest.
 */
class SuperAdminsTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;

    protected function setUp(): void
    {
        parent::setUp();
        $this->owner = User::factory()->create(['role' => User::ROLE_OWNER, 'sid' => null, 'name' => 'Olivia Owner']);
    }

    private function school(string $name, ?User $admin = null): SchoolDomain
    {
        return SchoolDomain::create(['school_name' => $name, 'school_code' => 'Z' . strtoupper(uniqid()), 'school_domain' => uniqid() . '.test', 'super_admin_id' => $admin?->id]);
    }

    private function superAdmin(string $name, array $schools = [], bool $promised = true): User
    {
        $admin = User::factory()->create(['role' => User::ROLE_SUPER_ADMIN, 'sid' => null, 'name' => $name, 'promised_at' => $promised ? now() : null]);
        foreach ($schools as $school) {
            $this->school($school, $admin);
        }

        return $admin;
    }

    private function classIn(SchoolDomain $school, string $name = 'Class 8A'): SchoolClass
    {
        $grade = Grade::create(['sid' => $school->id, 'name' => 'Grade of ' . $name, 'grade_level_id' => GradeLevel::where('name', 'Rookie')->value('id')]);

        return SchoolClass::create(['sid' => $school->id, 'name' => $name, 'grade_id' => $grade->id]);
    }

    private function student(SchoolClass $class, string $name): User
    {
        return User::factory()->create(['role' => 4, 'sid' => $class->sid, 'grade' => $class->id, 'name' => $name]);
    }

    public function test_the_owner_adds_a_super_admin_with_their_schools_and_gets_the_message_to_send(): void
    {
        [$north, $south] = [$this->school('North School'), $this->school('South School')];
        $this->actingAs($this->owner)->get('/admin/super-admins')->assertOk()->assertSee('There is none yet')->assertSee('North School');

        $page = $this->followingRedirects()->post(route('admin.super-admins.store'), ['name' => 'Ana Prueba', 'email' => 'ANA@zedville.test', 'schools' => [$north->id]])
            ->assertOk()->assertSee('Ana Prueba is a Super Admin now.')->assertSee('You look after this school in Zedville: North School.')->assertSee('The password is shown only this once');
        $ana = User::where('email', 'ana@zedville.test')->firstOrFail();
        $this->assertSame([5, null, 'Super Admin'], [(int) $ana->role, $ana->sid, $ana->role_name]);
        $this->assertSame([$ana->id, null], [(int) $north->fresh()->super_admin_id, $south->fresh()->super_admin_id]);

        // the password of the message is the one that opens the account, and it isn't on the page any more afterwards
        preg_match('/Password: (\S+)/', html_entity_decode($page->getContent()), $said);
        $this->assertTrue(Hash::check($said[1], $ana->password));
        $this->get('/admin/super-admins')->assertOk()->assertSee('Ana Prueba')->assertDontSee($said[1]);

        // an e-mail that is somebody's already, and a school that somebody looks after
        $this->post(route('admin.super-admins.store'), ['name' => 'Two', 'email' => 'ana@zedville.test'])->assertSessionHasErrors('email');
        $this->post(route('admin.super-admins.store'), ['name' => 'Two', 'email' => 'two@zedville.test', 'schools' => [$north->id]])->assertSessionHasErrors('schools.0');
        $this->assertSame(1, User::where('role', User::ROLE_SUPER_ADMIN)->count());
    }

    /** "my Dashboard only shows the superadmin name and schools" */
    public function test_the_owner_s_dashboard_shows_the_super_admins_and_the_schools(): void
    {
        $ana = $this->superAdmin('Ana Prueba', ['North School', 'East School']);
        $this->superAdmin('Ben Prueba');
        $own = $this->school('South School');
        $this->student($this->classIn($ana->schools->first()), 'Leo Prueba');

        $page = $this->actingAs($this->owner)->get('/admin/dashboard')->assertOk()
            ->assertSeeInOrder(['Super Admins', 'Ana Prueba', '2 schools · 1 student', 'East School', 'North School', 'Ben Prueba', 'No school yet.', 'Schools you look after yourself', 'South School'])
            ->assertDontSee('What do you want to do?')->assertDontSee('Leo Prueba');
        $main = strstr($page->getContent(), 'class="zvd"');
        $this->assertSame(1, substr_count($main, 'value="' . $own->id . '"'), 'only the schools nobody else looks after are in the second list');

        // a school opened from there, whoever looks after it: the Dashboard of that school
        $north = $ana->schools->firstWhere('school_name', 'North School');
        $this->get('/admin/dashboard?school=' . $north->id)->assertRedirect(route('admin.dashboard'))->assertSessionHas('selected_school', $north->id);
        $this->get('/admin/dashboard')->assertOk()->assertSee('Getting North School ready')->assertSee('What do you want to do?');
        // and back to all of them
        $this->post('/admin/school', ['school_id' => '']);
        $this->get('/admin/dashboard')->assertOk()->assertSee('Schools you look after yourself');
    }

    /** "If this superadmin enters, he will only see his schools" */
    public function test_a_super_admin_promises_once_and_then_sees_only_their_schools(): void
    {
        $ana = $this->superAdmin('Ana Prueba', ['North School', 'East School'], promised: false);
        $this->superAdmin('Ben Prueba', ['West School']);
        $this->school('South School');

        $this->post('/login', ['email' => $ana->email, 'password' => 'password'])->assertRedirect();
        foreach (['/admin/dashboard', '/admin/student', '/admin/school-domain'] as $page) {
            $this->get($page)->assertRedirect(route('admin.promise'));
        }
        $this->getJson('/admin/find?q=west')->assertForbidden();
        $this->get('/admin/promise')->assertOk()->assertSee('I keep it secret, also when I stop looking after schools.')->assertSee('I promise');
        $this->post('/admin/promise')->assertRedirect(route('admin.dashboard'));
        $this->assertNotNull($ana->fresh()->promised_at);
        $this->get('/admin/promise')->assertRedirect(route('admin.dashboard'));   // only once

        foreach (['/admin/dashboard', '/admin/school-domain'] as $page) {
            $this->get($page)->assertOk()->assertSee('North School')->assertSee('East School')->assertDontSee('West School')->assertDontSee('South School')->assertDontSee('Ben Prueba');
        }
        // what is the same for every school, and the other Super Admins, are the Owner's
        foreach (['/admin/super-admins', '/admin/npos', '/admin/mail-sender', '/admin/curriculum'] as $page) {
            $this->get($page)->assertForbidden();
        }
    }

    public function test_with_only_one_school_there_is_nothing_to_choose(): void
    {
        $ana = $this->superAdmin('Ana Prueba', ['North School']);
        $this->actingAs($ana)->get('/admin/dashboard')->assertOk()->assertSee('Getting North School ready');

        // it goes to somebody else: it isn't open any more, and nothing of it is left
        $ana->schools()->first()->update(['super_admin_id' => null]);
        $this->actingAs($ana->fresh())->get('/admin/dashboard')->assertOk()->assertDontSee('North School')->assertSessionMissing('selected_school');
    }

    /** "only I can change the password of the superadmin" */
    public function test_only_the_owner_changes_the_password_of_a_super_admin(): void
    {
        Mail::fake();
        Notification::fake();
        $ana = $this->superAdmin('Ana Prueba', ['North School']);
        $before = $ana->password;

        $this->actingAs($ana)->get('/admin/profile')->assertOk()->assertSee('The Owner of Zedville gives you your password')->assertDontSee('name="current_password"', false);
        $this->post('/admin/profile/password', ['current_password' => 'password', 'password' => 'another-one-1', 'password_confirmation' => 'another-one-1'])->assertForbidden();
        $this->put('/password', ['current_password' => 'password', 'password' => 'another-one-1', 'password_confirmation' => 'another-one-1'])->assertForbidden();
        $this->post(route('admin.super-admins.password', $ana->id), ['password' => 'another-one-1'])->assertForbidden();
        auth()->logout();
        // «Forgot password?» sends no link: it says whom to ask
        $this->followingRedirects()->post('/forgot-password', ['email' => $ana->email])->assertOk()->assertSee('Whoever runs Zedville gives the Super Admins their passwords.');
        Mail::assertNothingSent();
        Notification::assertNothingSent();
        $this->assertDatabaseCount('password_resets', 0);
        $this->assertSame($before, $ana->fresh()->password);

        // the Owner: written by them, or made by Zedville
        $this->actingAs($this->owner)->post(route('admin.super-admins.password', $ana->id), ['password' => 'short'])->assertSessionHasErrors('password');
        $this->post(route('admin.super-admins.password', $ana->id), ['password' => 'a-good-one-22'])->assertRedirect(route('admin.super-admins.index'));
        $this->assertTrue(Hash::check('a-good-one-22', $ana->fresh()->password));
        $this->assertNotSame($ana->remember_token, $ana->fresh()->remember_token);
        $page = $this->followingRedirects()->post(route('admin.super-admins.password', $ana->id))->assertOk()->assertSee('Ana Prueba has a new password.');
        preg_match('/Password: (\S+)/', html_entity_decode($page->getContent()), $said);
        $this->assertTrue(Hash::check($said[1], $ana->fresh()->password));

        // and these addresses are only for the Super Admins' accounts: nobody else's password is given here, the Owner's own neither
        $tutor = User::factory()->create(['role' => 3, 'sid' => $ana->schools()->value('id')]);
        foreach ([$tutor, $this->owner] as $person) {
            $this->post(route('admin.super-admins.password', $person->id), ['password' => 'a-good-one-22'])->assertNotFound();
        }
    }

    /** "I should be able to enter their superadmin and do the same that they do" */
    public function test_the_owner_goes_into_the_account_of_a_super_admin_works_in_it_and_comes_back(): void
    {
        $ana = $this->superAdmin('Ana Prueba', ['North School', 'East School'], promised: false);
        $this->school('South School');
        $north = $ana->schools()->where('school_name', 'North School')->first();

        $this->actingAs($this->owner)->withSession(['selected_school' => 99])->post(route('admin.super-admins.enter', $ana->id))
            ->assertRedirect(route('admin.dashboard'))->assertSessionMissing('selected_school');
        $this->assertAuthenticatedAs($ana);
        // the promise is asked of whoever has the account, not of the Owner
        $this->get('/admin/dashboard')->assertOk()->assertSee('You are in Ana Prueba\'s account.', false)->assertSee('North School')->assertDontSee('South School');
        $this->post('/admin/promise');
        $this->assertNull($ana->fresh()->promised_at);

        // what is done there stays done
        $this->post('/admin/school', ['school_id' => $north->id]);
        $this->post('/admin/grades', ['name' => 'Grade 7', 'grade_level_id' => GradeLevel::where('name', 'Junior')->value('id')])->assertSessionHasNoErrors();
        $this->assertSame((string) $north->id, (string) Grade::anywhere()->where('name', 'Grade 7')->value('sid'));
        $this->get('/admin/super-admins')->assertForbidden();   // it is their account: only what they have

        $this->post(route('super-admin.leave'))->assertRedirect(route('admin.dashboard'))->assertSessionMissing('owner_id');
        $this->assertAuthenticatedAs($this->owner);
        $this->get('/admin/dashboard')->assertOk()->assertSee('Schools you look after yourself')->assertDontSee('You are in Ana');
        $log = DB::table('impersonation_logs')->first();
        $this->assertSame([$this->owner->id, $ana->id, true], [(int) $log->impersonator_id, (int) $log->impersonated_id, $log->ended_at !== null]);
    }

    public function test_nobody_else_goes_into_an_account_nor_comes_out_as_the_owner(): void
    {
        [$ana, $ben] = [$this->superAdmin('Ana Prueba', ['North School']), $this->superAdmin('Ben Prueba', ['West School'])];
        $this->actingAs($ana)->post(route('admin.super-admins.enter', $ben->id))->assertForbidden();
        $this->post(route('super-admin.leave'))->assertForbidden();
        $this->withSession([SuperAdminController::OWNER => $ben->id])->post(route('super-admin.leave'))->assertForbidden();
        $this->assertAuthenticatedAs($ana);
        // «View as» doesn't open the Owner's account nor a Super Admin's
        foreach ([$this->owner, $ben] as $person) {
            $this->assertContains($this->post(route('admin.impersonate.start', $person->id))->status(), [403, 404]);
        }
        $this->assertAuthenticatedAs($ana);
    }

    public function test_a_school_changes_hands_and_a_new_one_is_of_whoever_makes_it(): void
    {
        [$ana, $ben] = [$this->superAdmin('Ana Prueba', ['North School']), $this->superAdmin('Ben Prueba')];
        [$north, $south] = [$ana->schools()->first(), $this->school('South School')];
        $this->actingAs($this->owner)->put(route('admin.super-admins.schools'), ['of' => [$north->id => $ben->id, $south->id => $ana->id]])->assertSessionHas('success', '2 schools changed hands.');
        $this->assertSame([$ben->id, $ana->id], [(int) $north->fresh()->super_admin_id, (int) $south->fresh()->super_admin_id]);
        $this->put(route('admin.super-admins.schools'), ['of' => [$north->id => '', $south->id => $ana->id]])->assertSessionHas('success', '1 school changed hands.');
        $this->assertNull($north->fresh()->super_admin_id);
        // only to a Super Admin
        $this->put(route('admin.super-admins.schools'), ['of' => [$north->id => User::factory()->create(['role' => 2])->id]])->assertSessionHasErrors();

        $new = fn (string $name, string $code) => ['school_name' => $name, 'school_code' => $code, 'school_domain' => strtolower($code) . '.test', 'country_region' => 'Spain', 'timezone' => 'Europe/Madrid', 'start_month' => 9, 'end_month' => 6];
        $this->post('/admin/school-domain/add', $new('Of the Owner', 'OWNR'))->assertSessionHasNoErrors();
        $this->actingAs($ana)->post('/admin/school-domain/add', $new('Of Ana', 'ANAS'))->assertSessionHasNoErrors();
        $this->get('/admin/dashboard')->assertOk()->assertSee('Of Ana')->assertDontSee('Of the Owner');
        $this->assertSame([$ana->id, null], [(int) SchoolDomain::anywhere()->where('school_name', 'Of Ana')->value('super_admin_id'), SchoolDomain::anywhere()->where('school_name', 'Of the Owner')->value('super_admin_id')]);
    }

    /** What waits in a school that has its Super Admin waits for them; the Owner sees it when that school is open. */
    /** "i should be able to add more admins and they can add more than 20 schools" (Daniel, 2026-12-30) */
    public function test_there_can_be_any_number_of_super_admins_each_with_any_number_of_schools(): void
    {
        $many = collect(range(1, 30))->map(fn ($number) => $this->school('School number ' . $number)->id)->all();
        foreach (range(1, 8) as $number) {
            $this->actingAs($this->owner)->post(route('admin.super-admins.store'), [
                'name' => 'Helper ' . $number, 'email' => 'helper' . $number . '@zedville.test', 'schools' => $number === 1 ? $many : [],
            ])->assertSessionHasNoErrors();
        }
        $this->assertSame(8, User::where('role', User::ROLE_SUPER_ADMIN)->count());
        $this->get('/admin/super-admins')->assertOk()->assertSee('Helper 1')->assertSee('Helper 8');

        // with thirty already, they add another themselves: it is theirs, and the Owner sees it under their name
        $first = User::where('email', 'helper1@zedville.test')->firstOrFail();
        $first->forceFill(['promised_at' => now()])->save();
        $this->actingAs($first)->post('/admin/school-domain/add', [
            'school_name' => 'School number 31', 'school_code' => 'NUMBER31', 'school_domain' => 'number31.test', 'timezone' => 'Europe/Madrid', 'start_month' => 9, 'end_month' => 6,
        ])->assertSessionHasNoErrors();
        $this->assertSame(31, $first->schools()->count());
        $this->get('/admin/school-domain')->assertOk()->assertSee('School number 1')->assertSee('School number 31');
        $this->get('/admin/dashboard')->assertOk();

        $this->actingAs($this->owner)->get('/admin/dashboard')->assertOk()->assertSee('School number 31');
    }

    /** "all schools will be the same, so I am the only one changing things" (Daniel, 2026-12-30) */
    public function test_only_the_owner_makes_or_changes_a_mission_and_a_super_admin_gives_it(): void
    {
        $ana = $this->superAdmin('Ana Prueba', ['North School']);
        $class = $this->classIn($ana->schools()->first());
        $mission = EasyActivity::create(['type' => 'word_match', 'title' => 'Words of the bank', 'language' => 'es', 'content' => ['pairs' => [['banco', 'bank'], ['dinero', 'money'], ['cuenta', 'account']]]]);
        $form = ['type' => 'bank_transfer', 'title' => 'A new mission', 'min_amount' => 5];

        $this->actingAs($ana);
        foreach (['/admin/engagement/easy-activities', '/admin/money-factory', '/admin/hybrid/activities'] as $page) {
            $this->get($page)->assertOk()->assertDontSee('Change this activity')->assertDontSee('or delete it')->assertDontSee('name="title"', false);
        }
        $this->get('/admin/hybrid/activities')->assertSee('Words of the bank');
        $this->post(route('admin.engagement.easy-activities.store'), $form)->assertForbidden();
        $this->put(route('admin.engagement.easy-activities.update', $mission->id), $form)->assertForbidden();
        $this->delete(route('admin.engagement.easy-activities.delete', $mission->id))->assertForbidden();
        $this->assertSame('Words of the bank', $mission->fresh()->title);

        $this->post(route('admin.engagement.easy-activities.assign', $mission->id), [
            'cid' => $class->id, 'position' => 'optional', 'start_date' => today()->toDateString(), 'end_date' => today()->addWeek()->toDateString(),
        ])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('mba_position', ['activity_key' => $mission->key(), 'cid' => $class->id]);

        // the Owner makes one, and every school has it
        $this->actingAs($this->owner)->get('/admin/hybrid/activities')->assertOk()->assertSee('Change this activity')->assertSee('name="title"', false);
        $this->post(route('admin.engagement.easy-activities.store'), $form)->assertSessionHasNoErrors();
        $this->assertNull(EasyActivity::where('title', $form['title'])->firstOrFail()->sid);
        $this->actingAs($ana->fresh())->get('/admin/engagement/easy-activities')->assertOk()->assertSee($form['title']);
    }

    public function test_a_finhero_task_is_the_same_whichever_super_admin_gives_it(): void
    {
        $ana = $this->superAdmin('Ana Prueba', ['North School']);
        $class = $this->classIn($ana->schools()->first());
        $given = fn (string $key) => DB::table('finhero_activity_registry')->where('activity_key', $key)->where('cid', $class->id)->first();
        $form = ['type' => 'task', 'position' => 'required', 'classId' => $class->id, 'is_active' => '1', 'start_date' => today()->toDateString(), 'end_date' => today()->addWeek()->toDateString()];

        // neither its name nor its salary is asked for, and what is sent all the same doesn't count
        $this->actingAs($ana)->get('/admin/finhero/activities')->assertOk()->assertDontSee('name="activity_name"', false)->assertDontSee('name="salary"', false);
        $this->post('/admin/finhero/activities', $form + ['activity_key' => 'task_1', 'activity_name' => 'Another name', 'salary' => 9000])->assertSessionHasNoErrors();
        $this->assertSame(['Classify Your Salary', null], [$given('task_1')->activity_name, $given('task_1')->salary]);

        // what the Owner wrote for a class stays when the Super Admin changes its days
        $this->actingAs($this->owner)->get('/admin/finhero/activities')->assertOk()->assertSee('name="activity_name"', false)->assertSee('name="salary"', false);
        $this->post('/admin/finhero/activities', $form + ['activity_key' => 'task_2', 'activity_name' => 'My budget', 'salary' => 6000])->assertSessionHasNoErrors();
        $this->actingAs($ana->fresh())->put('/admin/finhero/activities/' . $given('task_2')->id, ['end_date' => today()->addWeeks(2)->toDateString(), 'activity_name' => 'Another name', 'salary' => 1] + $form)->assertSessionHasNoErrors();
        $this->assertSame(['My budget', 6000, today()->addWeeks(2)->toDateString()], [$given('task_2')->activity_name, (int) $given('task_2')->salary, $given('task_2')->end_date]);

        // a Library lesson, by its own title
        FinheroLibraryModule::create(['module_key' => 'lib_trial', 'title' => 'A lesson about banks', 'sort_order' => 1]);
        $this->get('/admin/finhero/task-activities')->assertOk()->assertSee('A lesson about banks')->assertDontSee('name="activity_name"', false);
        $this->post('/admin/finhero/activities', ['type' => 'library', 'activity_key' => 'lib_trial', 'activity_name' => 'Another name'] + $form)->assertSessionHasNoErrors();
        $this->assertSame('A lesson about banks', $given('lib_trial')->activity_name);
    }

    public function test_the_owner_is_not_told_what_waits_for_a_super_admin(): void
    {
        $ana = $this->superAdmin('Ana Prueba', ['North School']);
        foreach ([$ana->schools()->first(), $this->school('South School')] as $school) {
            $class = $this->classIn($school);
            Petition::create(['title' => 'Benches for ' . $school->school_name, 'description' => 'x', 'created_by' => $this->student($class, 'Leo')->id, 'sid' => $school->id, 'class_id' => $class->id, 'status' => 'pending']);
        }
        SchoolForm::create(['name' => 'Form of Ana', 'token' => str_repeat('a', 40), 'language' => 'en', 'answers' => [], 'sent_at' => now(), 'created_by' => $ana->id]);
        SchoolForm::create(['name' => 'Form of the Owner', 'token' => str_repeat('b', 40), 'language' => 'en', 'answers' => [], 'sent_at' => now(), 'created_by' => $this->owner->id]);

        $this->actingAs($this->owner)->get('/admin/dashboard')->assertOk()
            ->assertSee('One petition of the students waits for your answer.')->assertSee('Form of the Owner has answered the school form.')->assertDontSee('Form of Ana');
        $this->withSession(['selected_school' => $ana->schools()->value('id')])->get('/admin/dashboard')->assertSee('2 petitions of the students wait for your answer.');
        $this->actingAs($ana)->withSession(['selected_school' => null])->get('/admin/dashboard')->assertOk()
            ->assertSee('One petition of the students waits for your answer.')->assertSee('Form of Ana has answered the school form.')->assertDontSee('Form of the Owner');
    }

    /** With 20 schools: the lists of what the students write are of the school that is open, and the bell opens those of all of them. */
    public function test_petitions_and_quotes_are_of_the_school_that_is_open_or_of_every_one(): void
    {
        $ana = $this->superAdmin('Ana Prueba', ['North School', 'East School']);
        $write = function (SchoolDomain $school, string $words) {
            $class = $this->classIn($school, 'Class of ' . $words);
            $student = $this->student($class, 'Student of ' . $words);
            Petition::create(['sid' => $school->id, 'class_id' => $class->id, 'title' => 'Petition of ' . $words, 'description' => 'x', 'created_by' => $student->id, 'status' => 'pending']);
            CityProposal::create(['sid' => $school->id, 'grade_id' => $class->grade_id, 'proposed_by' => $student->id, 'type' => 'quote', 'value' => 'Quote of ' . $words, 'status' => 'pending']);
        };
        [$north, $east] = [$ana->schools()->where('school_name', 'North School')->first(), $ana->schools()->where('school_name', 'East School')->first()];
        $write($north, 'Nadia');
        $write($east, 'Emil');
        $write($east, 'Elsa');

        foreach (['admin/petition' => 'Petition of ', 'admin/city-proposals' => 'Quote of '] as $page => $what) {
            // no school open: all of theirs, each with its school
            $this->actingAs($ana)->withSession(['selected_school' => null])->get($page)->assertOk()
                ->assertSee($what . 'Nadia')->assertSee($what . 'Emil')->assertSee('East School')->assertDontSee('Only those of');
            // one open: its own, and how many more wait
            $this->withSession(['selected_school' => $north->id])->get($page)->assertOk()
                ->assertSee('Only those of <b>North School</b>', false)->assertSee('2 more wait')->assertSee($what . 'Nadia')->assertDontSee($what . 'Emil');
            $this->withSession(['selected_school' => $east->id])->get($page)->assertOk()->assertSee('one more waits')->assertDontSee($what . 'Nadia');
            // and all of them again, asked for
            $this->get($page . '?all=1')->assertOk()->assertSee('See only those of East School')->assertSee($what . 'Nadia')->assertSee($what . 'Emil')->assertSee('North School');
        }

        // the bell counts them all, so it opens them all
        $this->withSession(['selected_school' => $north->id])->get('/admin/dashboard')->assertOk()
            ->assertSee('3 petitions of the students wait for your answer.')->assertSee('admin/petition?all=1')->assertSee('admin/city-proposals?all=1');
        // whoever works in the school has only one, and nothing to choose
        $sam = User::factory()->create(['role' => 2, 'sid' => $north->id]);
        $this->actingAs($sam)->withSession(['selected_school' => null])->get('admin/petition?all=1')->assertOk()
            ->assertSee('Petition of Nadia')->assertDontSee('Petition of Emil')->assertDontSee('every school');
    }

    public function test_the_search_box_finds_the_schools_and_for_the_owner_the_super_admins(): void
    {
        $ana = $this->superAdmin('Ana Prueba', ['North School']);
        $this->superAdmin('Ben Prueba', ['Northern Lights']);
        $find = fn (User $user, string $words) => collect($this->actingAs($user)->withSession(['selected_school' => null])->getJson(route('admin.find', ['q' => $words]))->assertOk()->json())->pluck('n')->all();

        $this->assertEqualsCanonicalizing(['North School', 'Northern Lights'], $find($this->owner, 'north'));
        $this->assertSame(['North School'], $find($ana, 'north'));
        $this->assertSame(['Ben Prueba'], $find($this->owner, 'ben pru'));
        $this->assertSame([], $find($ana, 'ben pru'));
    }

    public function test_an_e_mail_to_everybody_goes_only_to_their_students(): void
    {
        $ana = $this->superAdmin('Ana Prueba', ['North School']);
        $mine = $this->student($this->classIn($ana->schools()->first()), 'Leo Uno');
        $other = $this->student($this->classIn($this->school('South School')), 'Leo Dos');
        $campaign = fn (User $by) => new EmailCampaign(['scope_type' => 'all', 'created_by' => $by->id]);

        $this->assertSame([$mine->id], collect($campaign($ana)->resolveRecipientIds())->map(fn ($id) => (int) $id)->all());
        $this->assertEqualsCanonicalizing([$mine->id, $other->id], collect($campaign($this->owner)->resolveRecipientIds())->map(fn ($id) => (int) $id)->all());
    }

    public function test_removing_a_super_admin_leaves_the_schools_with_the_owner(): void
    {
        $ana = $this->superAdmin('Ana Prueba', ['North School']);
        $north = $ana->schools()->first();
        $student = $this->student($this->classIn($north), 'Leo Prueba');
        $form = SchoolForm::create(['name' => 'Form of Ana', 'token' => str_repeat('a', 40), 'language' => 'en', 'created_by' => $ana->id]);
        $template = EmailTemplate::create(['name' => 'News', 'subject' => 'News', 'content' => 'Hello']);
        $later = EmailCampaign::create(['template_id' => $template->id, 'name' => 'In January', 'created_by' => $ana->id, 'scope_type' => 'all', 'trigger_type' => 'fixed_date', 'fixed_date' => now()->addMonth(), 'status' => 'scheduled']);

        $this->actingAs($ana)->delete(route('admin.super-admins.destroy', $ana->id))->assertForbidden();
        $this->actingAs($this->owner)->delete(route('admin.super-admins.destroy', $student->id))->assertNotFound();
        $this->delete(route('admin.super-admins.destroy', $ana->id))->assertRedirect(route('admin.super-admins.index'))
            ->assertSessionHas('success', 'Ana Prueba isn\'t a Super Admin any more. You look after their school now.');

        $this->assertNull(User::find($ana->id));
        $this->assertNotNull(User::find($student->id));
        $this->assertNull($north->fresh()->super_admin_id);
        $this->assertSame($this->owner->id, (int) $form->fresh()->created_by);
        $this->assertSame('cancelled', $later->fresh()->status);
    }
}
