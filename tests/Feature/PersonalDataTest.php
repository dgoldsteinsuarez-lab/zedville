<?php

namespace Tests\Feature;

use App\Models\BankAccount;
use App\Models\MoodLog;
use App\Models\SchoolDomain;
use App\Models\User;
use App\Services\PersonalData;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * Everything Zedville keeps about one person can be shown and deleted (Daniel, 2026-12-26: "céntrate en hacerlo bien";
 * arts. 15 and 17 GDPR). A new table with somebody's data has to be added to App\Services\PersonalData.
 */
class PersonalDataTest extends TestCase
{
    use RefreshDatabase;

    private SchoolDomain $school;

    protected function setUp(): void
    {
        parent::setUp();
        $this->school = SchoolDomain::create(['school_name' => 'Moon School', 'school_code' => 'MOON', 'school_phone' => '', 'school_domain' => 'moon.example']);
    }

    private function person(int $role = 4, array $more = []): User
    {
        return User::factory()->create($more + ['role' => $role, 'sid' => $this->school->id, 'citizenId' => 'ZV-' . uniqid()]);
    }

    /** A row with something in every column that needs it. */
    private function fill(string $table, array $values): int
    {
        foreach (DB::select("show columns from `$table`") as $column) {
            if (array_key_exists($column->Field, $values) || $column->Null === 'YES' || $column->Default !== null || str_contains($column->Extra, 'auto_increment')) {
                continue;
            }
            $values[$column->Field] = match (true) {
                // of nothing that exists: by chance it could be the petition of the student who is deleted
                str_ends_with($column->Field, '_id') && preg_match('/^(big)?int/', $column->Type) => random_int(800000, 899999),
                str_starts_with($column->Type, 'enum') => preg_match("/'([^']*)'/", $column->Type, $first) ? $first[1] : '',
                (bool) preg_match('/int|decimal|double|float|year/', $column->Type) => random_int(1, 99),
                str_starts_with($column->Type, 'date') || str_starts_with($column->Type, 'timestamp') => now(),
                str_contains($column->Type, 'text') => '[]', // some of them only take JSON
                default => substr(uniqid(), -min(6, preg_match('/char\((\d+)\)/', $column->Type, $size) ? (int) $size[1] : 6)),
            };
        }

        return DB::table($table)->insertGetId($values);
    }

    /** Something of this person in every table. */
    private function everywhere(User $person): array
    {
        DB::statement('set foreign_key_checks = 0');
        $rows = [];
        foreach (collect(PersonalData::TABLES)->collapse() as $table => $column) {
            $rows[$table] = $table === 'addresses'
                ? $this->fill($table, [$column => $person->id, 'grade_id' => $person->id, 'house_number' => $person->id])
                : $this->fill($table, [$column => $person->id]);
        }
        foreach (PersonalData::CHILDREN as $child => [$key, $parent]) {
            $rows["$child of $parent"] = $this->fill($child, [$key => $rows[$parent]]);
        }
        DB::statement('set foreign_key_checks = 1');

        return $rows;
    }

    public function test_no_table_with_somebodys_data_is_forgotten(): void
    {
        $known = array_merge(collect(PersonalData::TABLES)->collapse()->keys()->all(), array_keys(PersonalData::CHILDREN), PersonalData::CONTENT);
        $found = collect(DB::select("select table_name as t from information_schema.columns where table_schema = database() and column_name in ('user_id', 'student_id') group by table_name"))
            ->pluck('t')->reject(fn ($table) => in_array($table, $known, true))->values()->all();

        $this->assertSame([], $found, 'Add them to App\Services\PersonalData, with a name in lang/*/personal_data.php');
        foreach (array_merge(['users'], array_diff($known, PersonalData::CONTENT)) as $table) {
            $this->assertTrue(Schema::hasTable($table), $table);
            $this->assertNotSame("personal_data.tables.$table", __("personal_data.tables.$table"), "$table has no name for the family");
        }
        foreach (array_keys(PersonalData::TABLES) as $section) {
            $this->assertNotSame("personal_data.sections.$section", __("personal_data.sections.$section"));
        }
    }

    public function test_deleting_leaves_nothing_of_theirs_and_everything_of_the_others(): void
    {
        [$gone, $stays] = [$this->person(), $this->person()];
        $theirs = $this->everywhere($gone);
        $others = $this->everywhere($stays);
        $shown = collect(app(PersonalData::class)->of($gone, true))->collapse()->keys()->all();

        app(PersonalData::class)->delete($gone);

        foreach (collect(PersonalData::TABLES)->collapse() as $table => $column) {
            $this->assertContains($table, $shown, "$table isn't on the page");
            $this->assertSame(0, DB::table($table)->where($column, $gone->id)->count(), $table);
            $this->assertSame(1, DB::table($table)->where($column, $stays->id)->count(), "$table of the other student");
        }
        foreach (PersonalData::CHILDREN as $child => [$key, $parent]) {
            $this->assertSame(0, DB::table($child)->where($key, $theirs[$parent])->count(), $child);
            $this->assertSame(1, DB::table($child)->where($key, $others[$parent])->where('id', $others["$child of $parent"])->count(), "$child of the other student");
        }
        $this->assertNull(User::find($gone->id));
        $this->assertNotNull(User::find($stays->id));
        // the house stays in the city, free for somebody else
        $this->assertNull(DB::table('addresses')->where('id', $theirs['addresses'])->value('student_id'));
        $this->assertDatabaseHas('privacy_actions', ['action' => 'deleted', 'person' => $gone->id]);
    }

    public function test_the_statements_of_the_classmates_lose_the_name(): void
    {
        [$gone, $mate] = [$this->person(4, ['nickname' => 'Riley']), $this->person()];
        DB::statement('set foreign_key_checks = 0');
        $this->fill('bank_accounts', ['student_id' => $gone->id, 'primary_savings_account_number' => '123000-777777']);
        $sent = $this->fill('transactions1', ['user_id' => $mate->id, 'description' => 'Transfer to Riley (123000-777777)']);
        $got = $this->fill('transactions1', ['user_id' => $mate->id, 'description' => 'Received from Riley (123000-777777)']);
        $other = $this->fill('transactions1', ['user_id' => $mate->id, 'description' => 'Transfer to Sam (123000-111111)']);
        $payee = $this->fill('beneficiaries', ['user_id' => $mate->id, 'account_number' => '123000-777777']);
        DB::statement('set foreign_key_checks = 1');

        app(PersonalData::class)->delete($gone);

        $this->assertSame('Transfer to a former citizen', DB::table('transactions1')->where('id', $sent)->value('description'));
        $this->assertSame('Received from a former citizen', DB::table('transactions1')->where('id', $got)->value('description'));
        $this->assertSame('Transfer to Sam (123000-111111)', DB::table('transactions1')->where('id', $other)->value('description'));
        $this->assertNull(DB::table('beneficiaries')->find($payee));
        app()->setLocale('es');
        $this->assertSame('Transferencia a un antiguo ciudadano', \App\Support\TransactionText::forStudent('Transfer to a former citizen'));
    }

    public function test_the_student_sees_everything_and_the_school_not_the_votes_nor_the_moods(): void
    {
        $student = $this->person(4, ['name' => 'Ana', 'grade' => null]);
        $this->fill('mood_logs', ['user_id' => $student->id, 'mood' => 'hopeless']);
        DB::statement('set foreign_key_checks = 0');
        $this->fill('referendum_votes', ['student_id' => $student->id, 'vote' => 'no']);
        DB::statement('set foreign_key_checks = 1');

        $this->actingAs($student)->get('/profile/my-data?lang=es')->assertOk()
            ->assertSee('Todo lo que Zedville guarda sobre Ana')->assertSee('Moon School')->assertSee('hopeless')
            ->assertDontSee($student->password)->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        $this->assertDatabaseCount('privacy_actions', 0); // nobody else has looked

        $file = $this->get('/profile/my-data?file=1')->assertOk()->assertHeader('Content-Disposition', 'attachment; filename="zedville-' . $student->id . '.json"')->json();
        $this->assertSame('hopeless', $file['mood']['mood_logs'][0]['mood']);
        $this->assertArrayNotHasKey('password', $file['account']['users'][0]);

        // the School Admin opens it for a family that asks, and looks at Zedville as the student
        $admin = $this->person(2);
        $this->actingAs($admin)->get("/admin/student/{$student->id}/data?lang=en")->assertOk()
            ->assertSee('Everything Zedville keeps about Ana')->assertDontSee('hopeless')->assertSee('How many: 1')->assertSee('The votes are secret');
        $this->assertDatabaseHas('privacy_actions', ['action' => 'shown', 'person' => $student->id, 'done_by' => $admin->id]);
        $this->actingAs($student)->withSession(['impersonator_id' => $admin->id])->get('/profile/my-data?lang=en')->assertOk()->assertDontSee('hopeless');

        // a school whose families have agreed lets its tutors see the moods, never the votes
        $this->school->update(['mood' => 'tutor']);
        cache()->store('array')->flush();
        $data = app(PersonalData::class)->of($student);
        $this->assertSame('hopeless', $data['mood']['mood_logs'][0]['mood']);
        $this->assertSame(['how_many' => 1], $data['city']['referendum_votes'][0]);
    }

    public function test_only_the_school_of_the_student_can_see_or_delete_them_and_only_with_the_citizen_id(): void
    {
        $student = $this->person();
        $elsewhere = User::factory()->create(['role' => 2, 'sid' => $this->school->id + 1]);
        $delete = "/admin/student/{$student->id}";

        foreach ([$elsewhere, $this->person(3), $this->person()] as $nobody) {
            $this->actingAs($nobody);
            $this->assertNotSame(200, $this->get("$delete/data")->getStatusCode());
            $this->delete($delete, ['confirm' => $student->citizenId]);
            $this->assertNotNull(User::find($student->id));
        }

        $this->actingAs($this->person(2));
        $this->delete($delete, ['confirm' => 'ZV-0000'])->assertSessionHasErrors('confirm');
        $this->assertNotNull(User::find($student->id));
        $this->delete($delete, ['confirm' => strtolower($student->citizenId)])->assertRedirect('admin/student');
        $this->assertNull(User::find($student->id));
    }

    public function test_deleting_a_school_takes_its_people_and_its_classes_and_leaves_the_others(): void
    {
        $other = SchoolDomain::create(['school_name' => 'Sun School', 'school_code' => 'SUN', 'school_phone' => '', 'school_domain' => 'sun.example']);
        $class = fn ($school) => \App\Models\SchoolClass::create(['name' => 'A', 'sid' => $school->id, 'status' => 1, 'classCode' => (string) random_int(100000, 999999)]);
        [$mine, $theirs] = [$class($this->school), $class($other)];
        [$student, $tutor] = [$this->person(4, ['grade' => $mine->id]), $this->person(3)];
        $stays = User::factory()->create(['role' => 4, 'sid' => $other->id, 'grade' => $theirs->id]);
        $super = User::factory()->create(['role' => 1, 'sid' => $this->school->id]);

        app(PersonalData::class)->deleteSchool($this->school, $super);

        $this->assertNull(SchoolDomain::find($this->school->id));
        $this->assertNull(User::find($student->id));
        $this->assertNull(User::find($tutor->id));
        $this->assertNotNull(User::find($super->id), 'the Super Admin belongs to no school');
        $this->assertNotNull(User::find($stays->id));
        $this->assertSame([$theirs->id], \App\Models\SchoolClass::pluck('id')->all());
    }

    public function test_the_nightly_cleaning_deletes_only_what_is_over(): void
    {
        $gone = $this->person(4, ['loginTime' => now()->subMonths(13)]);
        $never = $this->person(4, ['loginTime' => null, 'created_at' => now()->subMonths(13)]);
        $here = $this->person(4, ['loginTime' => now()->subMonths(11), 'created_at' => now()->subYears(2)]);
        $tutor = $this->person(3, ['loginTime' => now()->subYears(3)]);
        $old = $this->fill('mood_logs', ['user_id' => $here->id, 'created_at' => now()->startOfMonth()->subMonths(3)->subDay()]);
        $new = $this->fill('mood_logs', ['user_id' => $here->id, 'created_at' => now()->startOfMonth()->subMonths(3)]);
        $visit = fn ($days) => $this->fill('user_login_sessions', ['user_id' => $here->id, 'ip_address' => '10.0.0.1', 'user_agent' => 'Firefox', 'device_hash' => 'x', 'created_at' => now()->subDays($days)]);
        [$recent, $older] = [$visit(9), $visit(11)];

        $this->artisan('privacy:clean')->assertSuccessful(); // only says what it would do
        $this->assertNotNull(User::find($gone->id));

        $this->artisan('privacy:clean', ['--write' => true])->assertSuccessful();
        $this->assertNull(User::find($gone->id));
        $this->assertNull(User::find($never->id));
        $this->assertNotNull(User::find($here->id));
        $this->assertNotNull(User::find($tutor->id));
        $this->assertNull(DB::table('mood_logs')->find($old));
        $this->assertNotNull(DB::table('mood_logs')->find($new));
        $this->assertSame('10.0.0.1', DB::table('user_login_sessions')->find($recent)->ip_address);
        $this->assertNull(DB::table('user_login_sessions')->find($older)->ip_address);
        $this->assertDatabaseHas('privacy_actions', ['action' => 'expired', 'person' => $gone->id, 'done_by' => null]);
    }

    public function test_a_student_can_only_change_their_names(): void
    {
        $student = $this->person(4, ['grade' => 7, 'address' => '1 Adam Smith Avenue']);

        $this->actingAs($student)->patch('/profile', ['name' => 'Lia', 'nickname' => 'Li', 'grade' => 9, 'address' => 'My real street 5', 'role' => 1])
            ->assertSessionHasNoErrors();

        $student->refresh();
        $this->assertSame(['Lia', 'Li', '7', '1 Adam Smith Avenue', 4], [$student->name, $student->nickname, (string) $student->grade, $student->address, (int) $student->role]);
        $this->get('/profile')->assertOk()->assertDontSee('name="grade"', false)->assertDontSee('name="address"', false)->assertSee(route('profile.data'));
        $this->assertNull(BankAccount::first());
        $this->get('/bank-account')->assertRedirect(route('CitizenActivation.index')); // no form that asks for a date of birth
    }

    public function test_the_school_sees_that_a_student_voted_never_what(): void
    {
        $class = \App\Models\SchoolClass::create(['name' => 'A', 'sid' => $this->school->id, 'status' => 1, 'classCode' => '123456']);
        $student = $this->person(4, ['grade' => $class->id]);
        $referendum = \App\Models\Referendum::create(['sid' => $this->school->id, 'class_id' => $class->id, 'question' => 'More trees?', 'description' => 'x', 'status' => 'open',
            'start_date' => now()->subDay(), 'end_date' => now()->addDays(3)]);
        \App\Models\ReferendumVote::create(['referendum_id' => $referendum->id, 'student_id' => $student->id, 'vote' => 'no']);

        $own = $this->actingAs($student)->get(route('education.civic-chamber'))->assertOk()->viewData('myVotes');
        $this->assertSame('no', $own->get($referendum->id));
        $seen = $this->withSession(['impersonator_id' => 1])->get(route('education.civic-chamber'))->assertOk()->viewData('myVotes');
        $this->assertTrue($seen->has($referendum->id));
        $this->assertNull($seen->get($referendum->id));
    }
}
