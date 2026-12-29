<?php

namespace Tests\Feature;

use App\Models\AppNotification;
use App\Models\BankAccount;
use App\Models\CalendarEvent;
use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\Mailbox;
use App\Models\Referendum;
use App\Models\ReferendumVote;
use App\Models\SchoolClass;
use App\Models\Transaction1;
use App\Models\User;
use App\Services\CityReferendums;
use App\Services\ReferendumActivity;
use App\Support\AdminCalendar;
use App\Support\CalendarTitle;
use App\Support\NotificationText;
use App\Support\ReferendumCatalogue;
use App\Support\TransactionText;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * A referendum as an activity (Daniel, 2026-12-25): "una actividad que sea el referéndum mismo ... el alumno solo
 * tiene que votar ... fácil para Junior y Rookie"; "puede votar durante todo el mes ... después de votar, elija
 * entre dos opciones, tanto para el sí y para el no, cuál podría ser la consecuencia ... al final del mes, le
 * llegará el mensaje".
 */
class ReferendumActivityTest extends TestCase
{
    use RefreshDatabase;

    private Grade $grade;

    private SchoolClass $class;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-12-01 09:00'); // the 4th month of a year that begins in September
        $this->grade = Grade::create(['sid' => '1', 'name' => 'Grade 8', 'grade_level_id' => GradeLevel::where('name', 'Rookie')->value('id'), 'start_month' => 9]);
        $this->class = $this->classNamed('8A');
    }

    protected function tearDown(): void
    {
        app()->setLocale('en');
        parent::tearDown();
    }

    private function classNamed(string $name, array $class = []): SchoolClass
    {
        return SchoolClass::create($class + ['sid' => '1', 'name' => $name, 'grade_id' => $this->grade->id]);
    }

    private function student(?SchoolClass $class = null, array $attributes = []): User
    {
        $user = User::factory()->create($attributes + ['role' => 4, 'sid' => '1', 'grade' => ($class ?? $this->class)->id, 'created_at' => '2026-10-01']);
        $this->finishActivation($user);

        return $user;
    }

    private function tutor(SchoolClass ...$classes): User
    {
        $tutor = User::factory()->create(['role' => 3, 'sid' => '1']);
        $tutor->tutoredClasses()->attach(collect($classes ?: [$this->class])->pluck('id'));

        return $tutor;
    }

    private function vote(Referendum $referendum, User $student, string $vote = 'yes'): void
    {
        $this->actingAs($student)->postJson("/education/referendum/{$referendum->id}/vote", ['vote' => $vote])->assertOk()->assertJson(['success' => true]);
    }

    private function think(Referendum $referendum, User $student, array $yes = [1, 1], array $no = [1, 0])
    {
        return $this->actingAs($student)->postJson("/education/referendum/{$referendum->id}/think", ['yes' => $yes, 'no' => $no]);
    }

    /** Votes and says what could happen. */
    private function does(Referendum $referendum, User $student, string $vote = 'yes'): void
    {
        $this->vote($referendum, $student, $vote);
        $this->think($referendum, $student)->assertOk();
    }

    /** [Optional or Required, its first day, its last day] of each event of the class's referendums. */
    private function onCalendar(?SchoolClass $class = null): array
    {
        return CalendarEvent::where('title', 'like', 'referendum-%')->where('classId', ($class ?? $this->class)->id)->orderBy('id')->get()
            ->map(fn ($event) => [$event->position, Carbon::parse($event->start)->toDateString(), Carbon::parse($event->end)->subDay()->toDateString()])->all();
    }

    /** What the Education board has of it for the student. */
    private function onBoard(User $student): ?object
    {
        return $this->actingAs($student)->get('/education/educational-finance-department')->assertOk()->viewData('referendumActivity');
    }

    private function completions(User $student)
    {
        return DB::table('activity_completions')->where('student_id', $student->id)->where('activity_type', 'like', 'referendum_%');
    }

    // ── On the class's calendar ─────────────────────────────────────

    public function test_an_open_referendum_is_an_optional_activity_all_month(): void
    {
        $student = $this->student(null, ['preferred_language' => 'es']);
        $this->class->update(['default_language' => 'es']);
        $referendum = CityReferendums::openDue($this->class);

        $this->assertSame([['optional', '2026-12-01', '2026-12-31']], $this->onCalendar());
        $question = ReferendumCatalogue::text('windows', 'es')['q'];
        $this->assertEquals([$question, 'optional', '2026-12-31'], [$this->onBoard($student)->question, $this->onBoard($student)->position, $this->onBoard($student)->until->toDateString()]);
        $this->actingAs($student)->get('/education/educational-finance-department')->assertSee($question);
        app()->setLocale('es');
        $title = CalendarEvent::where('title', 'like', 'referendum-%')->sole()->title;
        $this->assertSame('Referéndum: ' . $question, CalendarTitle::forStudent($title));
        $this->assertSame('Vota y di qué podría pasar con el sí y con el no.', CalendarTitle::descriptionForStudent($title, 'x'));
        $this->assertSame(route('education.civic-chamber'), \App\Support\CalendarLink::forStudent($title, $student));

        // the bell says it in the student's language too, without its internal name
        $notice = AppNotification::where('user_id', $student->id)->where('type', 'activity_assigned')->sole();
        $this->assertSame(['Nueva actividad', 'Referéndum: ' . $question . ' · Opcional'], NotificationText::for($notice));

        // taken out, nothing of it is left
        CityReferendums::takeOut($this->class, 'windows');
        $this->assertSame([[], 0], [$this->onCalendar(), AppNotification::where('type', 'activity_assigned')->count()]);
        $this->assertSame(Referendum::SKIPPED, $referendum->fresh()->state());
    }

    public function test_one_that_was_open_before_goes_on_the_calendar_by_itself(): void
    {
        $this->student();
        CityReferendums::openDue($this->class);
        CalendarEvent::query()->delete();

        CityReferendums::openAll(); // every day
        CityReferendums::openAll();

        $this->assertSame([['optional', '2026-12-01', '2026-12-31']], $this->onCalendar());
    }

    // ── Doing it ────────────────────────────────────────────────────

    public function test_it_is_done_once_the_student_has_voted_and_said_what_could_happen(): void
    {
        $student = $this->student();
        $referendum = CityReferendums::openDue($this->class);
        $text = ReferendumCatalogue::text('windows', 'en');
        $this->think($referendum, $student)->assertNotFound(); // not before voting

        $this->vote($referendum, $student, 'no');
        $this->assertSame(0, $this->completions($student)->count(), 'a vote alone isn\'t the activity');
        $line = 'Say what could happen: ' . $text['q'];
        $this->actingAs($student)->get('/dashboard')->assertOk()->assertSee($line);
        $this->assertSame($text['q'], $this->onBoard($student)->question);

        // for each answer, the student's first: what it brings and what it costs, each with another that isn't so
        $page = $this->actingAs($student)->get('/education/civic-chamber?read=' . $referendum->id)->assertOk();
        foreach (['yes', 'no'] as $side) {
            foreach ([0, 1] as $i) {
                $page->assertSee($text[$side][$i])->assertSee($text[$side . '_not'][$i]);
            }
        }
        $html = $page->getContent();
        $this->assertLessThan(strpos($html, 'data-side="yes"'), strpos($html, 'data-side="no"'));
        $this->assertSame(8, substr_count($html, 'class="rf-opt"'));
        $this->assertSame(4, substr_count($html, 'data-right="1"'));

        $this->think($referendum, $student, ['yes' => 1])->assertStatus(422);
        $this->think($referendum, $student, [1, 0], [1, 1])->assertOk();
        $this->think($referendum, $student, [0, 0], [0, 0])->assertOk(); // the first answers stay
        $this->assertSame(['yes' => [1, 0], 'no' => [1, 1]], ReferendumVote::sole()->answers);
        $this->assertSame(1, $this->completions($student)->count());
        $this->actingAs($student)->get('/dashboard')->assertDontSee($line);
        $this->assertNull($this->onBoard($student));
        // from then on it reads what would happen
        $this->actingAs($student)->get('/education/civic-chamber?read=' . $referendum->id)->assertSee($text['no'][0])->assertDontSee($text['no_not'][0])->assertDontSee('class="rf-opt"', false);
    }

    public function test_a_tutors_own_question_is_done_with_the_vote(): void
    {
        $student = $this->student();
        $this->actingAs($this->tutor())->post('/admin/referendum/store', ['question' => 'Plants in class?', 'start_date' => '2026-12-02', 'end_date' => '2026-12-10', 'voters' => 'class:' . $this->class->id])
            ->assertSessionHasNoErrors();
        $referendum = Referendum::where('question', 'Plants in class?')->sole();
        $this->assertSame([['optional', '2026-12-02', '2026-12-10']], $this->onCalendar());

        Carbon::setTestNow('2026-12-03 09:00');
        $this->vote($referendum, $student);

        $this->assertSame(1, $this->completions($student)->count());
        // its last day can change: its activity goes along
        $this->actingAs(User::find($referendum->created_by))->put("/admin/referendum/update/{$referendum->id}", ['question' => 'Plants?', 'end_date' => '2026-12-14'])->assertRedirect();
        $this->assertSame([['optional', '2026-12-02', '2026-12-14']], $this->onCalendar());
        $this->actingAs(User::find($referendum->created_by))->delete("/admin/referendum/delete/{$referendum->id}")->assertRedirect();
        $this->assertSame([[], 0], [$this->onCalendar(), $this->completions($student)->count()]);
    }

    public function test_what_is_left_of_a_month_counts_in_the_next_one(): void
    {
        $student = $this->student();
        Carbon::setTestNow('2026-12-26 12:00');
        $referendum = CityReferendums::openDue($this->class);
        $this->assertSame([['optional', '2027-01-01', '2027-01-31']], $this->onCalendar());

        $this->does($referendum, $student);

        // done before January, it is January's all the same
        $this->assertSame('2027-01-01', Carbon::parse($this->completions($student)->value('completed_at'))->toDateString());
    }

    // ── Required ────────────────────────────────────────────────────

    public function test_a_required_one_that_isnt_done_is_fined(): void
    {
        DB::table('activity_fine_settings')->update(['amount' => 50, 'active_since' => '2026-11-03']);
        [$does, $onlyVotes, $nothing] = [$this->student(), $this->student(), $this->student(null, ['preferred_language' => 'es'])];
        foreach ([$does, $onlyVotes, $nothing] as $student) {
            $account = BankAccount::create(['student_id' => $student->id, 'sid' => '1', 'student_name' => $student->name, 'student_email' => $student->email, 'card_pin' => '1234']);
            DB::table('bank_accounts')->where('id', $account->id)->update(['created_at' => '2026-10-01']);
            Transaction1::create(['user_id' => $student->id, 'sid' => '1', 'bank_account_id' => $account->id, 'transaction_date' => '2026-12-06',
                'description' => 'Monthly Salary Credit', 'type' => 'credit', 'category' => 'Income', 'amount' => 1000, 'balance' => 1000]);
        }
        CityReferendums::openDue($this->class);
        $this->actingAs($this->tutor())->post("/admin/referendum/activity/{$this->class->id}", ['as' => 'required'])->assertRedirect();
        $this->assertSame([['required', '2026-12-01', '2026-12-31']], $this->onCalendar());
        $referendum = Referendum::sole();
        $this->does($referendum, $does);
        $this->vote($referendum, $onlyVotes);

        Carbon::setTestNow('2027-01-01 00:20');
        $this->artisan('fines:apply --write')->assertSuccessful();

        $fined = Transaction1::where('category', 'Fine')->orderBy('user_id')->get();
        $this->assertSame([$onlyVotes->id, $nothing->id], $fined->pluck('user_id')->map(fn ($id) => (int) $id)->all());
        app()->setLocale('es');
        $this->assertStringContainsString(ReferendumCatalogue::text('windows', 'es')['q'], TransactionText::forStudent($fined->last()->description));
        $this->assertStringNotContainsString('referendum-', TransactionText::forStudent($fined->last()->description));
    }

    public function test_closed_before_its_last_day_nobody_is_fined_for_the_days_they_didnt_have(): void
    {
        DB::table('activity_fine_settings')->update(['amount' => 50, 'active_since' => '2026-11-03']);
        $student = $this->student();
        $referendum = CityReferendums::openDue($this->class);
        $tutor = $this->tutor();
        $this->actingAs($tutor)->post("/admin/referendum/activity/{$this->class->id}", ['as' => 'required'])->assertRedirect();
        Carbon::setTestNow('2026-12-10 09:00');
        $this->actingAs($tutor)->post("/admin/referendum/close/{$referendum->id}")->assertRedirect();

        $this->assertSame([['optional', '2026-12-01', '2026-12-10']], $this->onCalendar());
        Carbon::setTestNow('2026-12-11 00:20');
        $this->artisan('fines:apply --write')->assertSuccessful();
        $this->assertSame(0, DB::table('activity_fines')->where('student_id', $student->id)->count());
    }

    // ── What the tutor decides ──────────────────────────────────────

    public function test_each_class_has_them_required_optional_or_only_as_a_vote(): void
    {
        $student = $this->student();
        $sister = $this->classNamed('8B');
        $tutor = $this->tutor();
        CityReferendums::openDue($this->class);
        $set = fn (User $who, string $as, ?SchoolClass $class = null) => $this->actingAs($who)->post('/admin/referendum/activity/' . ($class ?? $this->class)->id, ['as' => $as]);

        $this->actingAs($tutor)->get('/admin/referendum')->assertOk()->assertSee('an Optional activity')->assertSee('only a vote');
        $set($tutor, 'required')->assertRedirect()->assertSessionHas('success', 'From now on, a referendum is a Required activity of the class.');
        $this->assertSame([['required', '2026-12-01', '2026-12-31']], $this->onCalendar());

        // only a vote: off the calendar and the board, and it can still be voted on
        $set($tutor, 'none')->assertRedirect();
        $this->assertSame([], $this->onCalendar());
        $this->assertNull($this->onBoard($student));
        $this->assertSame(0, AppNotification::where('type', 'activity_assigned')->count(), 'nor announced');
        $this->actingAs($student)->get('/dashboard')->assertSee('Vote: ' . ReferendumCatalogue::text('windows', 'en')['q']);
        $this->does(Referendum::sole(), $student);
        $this->assertSame(0, $this->completions($student)->count());

        $set($tutor, 'optional')->assertRedirect();
        $this->assertSame([['optional', '2026-12-01', '2026-12-31']], $this->onCalendar());

        $set($tutor, 'whatever')->assertSessionHasErrors('as');
        $set($tutor, 'required', $sister)->assertNotFound();
        $set(User::factory()->create(['role' => 2, 'sid' => '1']), 'required')->assertForbidden();
        $set($student, 'required')->assertForbidden();
        $this->assertSame(['optional', 'optional'], SchoolClass::orderBy('id')->pluck('referendum_as')->all());
    }

    public function test_the_admin_calendar_changes_or_takes_off_this_one_only(): void
    {
        $student = $this->student();
        $referendum = CityReferendums::openDue($this->class);
        $event = CalendarEvent::where('title', 'like', 'referendum-%')->sole();
        $admin = User::factory()->create(['role' => 1]);
        $this->actingAs($admin);
        $shown = collect(AdminCalendar::activities())->firstWhere('id', $event->id);
        $this->assertSame([false, null], [$shown['notice'], $shown['grade']]);

        $this->putJson('/api/admin/calendar-events/' . $event->id, ['title' => $event->title, 'class' => (string) $this->class->id, 'position' => 'required',
            'start' => '2026-12-03', 'end' => '2026-12-21', 'description' => null, 'repeat_activity' => false])->assertOk();

        $this->assertSame([['required', '2026-12-03', '2026-12-20']], $this->onCalendar());
        $this->assertSame(['2026-12-03', '2026-12-20', 'required'], [$referendum->fresh()->start_date->toDateString(), $referendum->fresh()->end_date->toDateString(), $referendum->fresh()->activity_as]);
        $this->assertSame('optional', $this->class->fresh()->referendum_as, 'the class has the others as before');

        $this->deleteJson('/api/admin/calendar-events/' . $event->id)->assertOk();

        $this->assertSame([], $this->onCalendar());
        CityReferendums::openAll();
        $this->assertSame([], $this->onCalendar(), 'it doesn\'t come back the next day');
        Carbon::setTestNow('2026-12-04 09:00');
        $this->vote($referendum, $student); // the class still votes
    }

    public function test_one_for_a_whole_grade_is_on_every_class_and_changes_in_all_of_them(): void
    {
        $sister = $this->classNamed('8B', ['referendum_as' => 'required']);
        $this->actingAs(User::factory()->create(['role' => 1]))->post('/admin/referendum/store', ['question' => 'A Grade trip?', 'end_date' => '2026-12-20', 'voters' => 'grade:' . $this->grade->id])
            ->assertSessionHasNoErrors();
        $this->assertSame([[['optional', '2026-12-01', '2026-12-20']], [['required', '2026-12-01', '2026-12-20']]], [$this->onCalendar(), $this->onCalendar($sister)]);
        $event = CalendarEvent::where('title', 'referendum-A Grade trip?')->where('classId', $this->class->id)->sole();
        $this->assertSame('Grade 8', collect(AdminCalendar::activities())->firstWhere('id', $event->id)['grade']);

        $this->putJson('/api/admin/calendar-events/' . $event->id, ['title' => $event->title, 'class' => (string) $this->class->id, 'position' => 'optional',
            'start' => '2026-12-01', 'end' => '2026-12-16', 'description' => null, 'repeat_activity' => false])->assertOk();

        $this->assertSame([[['optional', '2026-12-01', '2026-12-15']], [['optional', '2026-12-01', '2026-12-15']]], [$this->onCalendar(), $this->onCalendar($sister)]);
    }

    // ── How it ended ────────────────────────────────────────────────

    public function test_how_it_ended_comes_in_a_letter_whose_subject_says_who_won(): void
    {
        [$a, $b, $c] = [$this->student(null, ['preferred_language' => 'es']), $this->student(), $this->student()];
        $this->class->update(['default_language' => 'es']);
        $referendum = CityReferendums::openNow($this->class, 'pension'); // «Broken windows» has a letter of its own (BrokenWindowsTest)
        foreach ([[$a, 'yes'], [$b, 'yes'], [$c, 'no']] as [$student, $vote]) {
            $this->vote($referendum, $student, $vote);
        }
        $letters = fn (User $student) => Mailbox::where('student_id', $student->id)->where('template', 'referendum-result');
        $this->actingAs($a)->get('/dashboard')->assertOk();
        $this->assertSame(0, $letters($a)->count(), 'not while it is open');

        Carbon::setTestNow('2027-01-07 09:00');
        $home = $this->actingAs($a)->get('/dashboard')->assertOk();
        $this->assertSame('Referéndum: ganó el sí', $home->viewData('mailbox')['latest']);
        $this->actingAs($a)->get('/dashboard')->assertOk();
        $letter = $letters($a)->sole();
        // the notice on Home opens the letter itself
        $home->assertSee('#primary/' . base64_encode($letter->id), false);
        $text = ReferendumCatalogue::text('pension', 'es');
        $html = $this->actingAs($a)->get('/profile/mailbox/show/' . base64_encode($letter->id))->assertOk()->json('html');
        $places = array_map(fn ($line) => strpos($html, e($line)), [$text['q'], $text['yes'][0], $text['yes'][1], $text['no'][0], $text['no'][1]]);
        $this->assertNotContains(false, $places);
        $this->assertSame(collect($places)->sort()->values()->all(), $places, 'the answer that won first');
        $this->assertNotSame('Referéndum: ganó el sí', $this->actingAs($a)->get('/dashboard')->viewData('mailbox')['latest'], 'once it is read');

        // whoever comes to the class afterwards isn't told of it
        $new = $this->student(null, ['created_at' => '2027-01-03']);
        $this->actingAs($new)->get('/dashboard')->assertOk();
        $this->assertSame(0, $letters($new)->count());

        // open again, there is no result yet
        $this->actingAs($this->tutor())->put("/admin/referendum/update/{$referendum->id}", ['end_date' => '2027-01-20'])->assertRedirect();
        $this->assertSame(0, $letters($a)->count());
        $this->vote($referendum->fresh(), $new, 'no');
        Carbon::setTestNow('2027-01-21 09:00');
        $this->assertSame('Referéndum: empate', $this->actingAs($b)->get('/dashboard')->viewData('mailbox')['latest']);
    }

    public function test_nobody_voted_no_letter(): void
    {
        $student = $this->student();
        CityReferendums::openDue($this->class);
        Carbon::setTestNow('2027-01-07 09:00');

        $this->actingAs($student)->get('/dashboard')->assertOk();

        $this->assertSame(0, Mailbox::where('template', 'referendum-result')->count());
    }

    // ── In the class's automatic plan ───────────────────────────────

    public function test_the_automation_shows_it_in_its_month(): void
    {
        $this->student();
        $this->class->update(['referendum_as' => 'required']);
        $level = (int) $this->grade->grade_level_id;

        $page = $this->actingAs(User::factory()->create(['role' => 1]))->get('/admin/spending/automation?level=' . $level)->assertOk();

        $page->assertSee('Referendum');
        $this->assertSame(4, ReferendumActivity::MINUTES);
    }
}
