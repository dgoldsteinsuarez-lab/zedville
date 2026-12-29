<?php

namespace Tests\Feature;

use App\Models\ActivityFine;
use App\Models\BankAccount;
use App\Models\ClassSpendingMonth;
use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\SchoolClass;
use App\Models\SchoolDomain;
use App\Models\SchoolHoliday;
use App\Models\SchoolMonthSetting;
use App\Models\Transaction1;
use App\Models\User;
use App\Services\ActivityFineService;
use App\Services\MonthEndPenaltyService;
use App\Services\SchoolCalendar;
use App\Services\SpendingAutomation;
use App\Services\WantsPlanService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Daniel, 2026-12-26: "no entiendo que German School no tiene curso escolar puesto. Donde puedo poner las pausas por
 * vacaciones, esto deberia reflejarse cuando hago automation. Si empiezo con una escuela o grado a partir de febrero, solo
 * el segundo semestre, como podriamos hacerlo?" A school's year and its holidays are put once: the automation, the fines,
 * the monthly plan and the calendars follow them.
 */
class SchoolCalendarTest extends TestCase
{
    use RefreshDatabase;

    private SchoolDomain $school;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-12-26 10:00');
        $this->school = SchoolDomain::forceCreate(['school_name' => 'German School', 'school_domain' => 'germanschool.example', 'school_code' => 'GS1']);
    }

    private function year(int $start = 9, int $end = 6): void
    {
        SchoolMonthSetting::updateOrCreate(['school_id' => $this->school->id], ['start_month' => $start, 'end_month' => $end]);
    }

    private function holidays(string $name, string $first, string $last): SchoolHoliday
    {
        return SchoolHoliday::create(['school_id' => $this->school->id, 'name' => $name, 'start_date' => $first, 'end_date' => $last]);
    }

    private function classAt(string $level = 'Rookie', string $name = '9A', array $grade = []): SchoolClass
    {
        $grade = Grade::create($grade + ['sid' => (string) $this->school->id, 'name' => 'Grade of ' . $name, 'grade_level_id' => GradeLevel::where('name', $level)->value('id')]);

        return SchoolClass::create(['sid' => (string) $this->school->id, 'name' => $name, 'grade_id' => $grade->id, 'spending4' => 'high']);
    }

    /** A student whose account was opened on a day, with money on it and the activation finished. */
    private function student(SchoolClass $class, string $since = '2026-10-01'): User
    {
        $user = User::factory()->create(['role' => 4, 'sid' => (string) $this->school->id, 'grade' => $class->id, 'created_at' => $since]);
        $account = BankAccount::create(['student_id' => $user->id, 'sid' => (string) $this->school->id, 'student_name' => $user->name, 'student_email' => $user->email,
            'card_pin' => '1234', 'is_open_emergency_account' => 0, 'is_open_money_market_account' => 0]);
        DB::table('bank_accounts')->where('id', $account->id)->update(['created_at' => $since]);
        Transaction1::create(['user_id' => $user->id, 'sid' => (string) $this->school->id, 'bank_account_id' => $account->id, 'transaction_date' => $since,
            'description' => 'Opening balance', 'type' => 'credit', 'category' => 'Income', 'amount' => 3000, 'balance' => 3000, 'is_penalty' => false]);
        $this->finishActivation($user);

        return $user;
    }

    private function admin(int $role = 1, $sid = null): User
    {
        return User::factory()->create(['role' => $role, 'sid' => $sid]);
    }

    private function balance(User $user): float
    {
        return (float) Transaction1::where('user_id', $user->id)->latest('id')->value('balance');
    }

    /** @return array<string, ?int> month => its number in the plan */
    private function numbers(SchoolClass $class): array
    {
        return ClassSpendingMonth::where('class_id', $class->id)->orderBy('month')->pluck('number', 'month')->map(fn ($n) => $n === null ? null : (int) $n)->all();
    }

    // ── The days without class ──────────────────────────────────────

    public function test_the_days_without_class_are_the_holidays_and_what_is_between_two_school_years(): void
    {
        $this->year();
        $class = $this->classAt();
        $this->holidays('Christmas', '2026-12-23', '2027-01-07');
        $this->holidays('Easter', '2027-03-15', '2027-04-04');

        $breaks = SchoolCalendar::breaks($class->grade, $class->sid, Carbon::parse('2026-12-31 18:00'), Carbon::parse('2027-09-10'));
        $this->assertSame([['Christmas', '2026-12-23', '2027-01-07'], ['Easter', '2027-03-15', '2027-04-04'], [null, '2027-07-01', '2027-08-31']],
            $breaks->map(fn ($b) => [$b->name, $b->first->toDateString(), $b->last->toDateString()])->all());

        // a month with fewer than ten class days is holidays: only the summer's here
        $off = collect(range(0, 11))->map(fn ($i) => Carbon::create(2026, 9, 1)->addMonths($i))->filter(fn ($month) => SchoolCalendar::monthOff($class, $month));
        $this->assertSame(['2027-07', '2027-08'], $off->map(fn ($month) => $month->format('Y-m'))->values()->all());
        $this->assertCount(24, SchoolCalendar::classDays($class->grade, $class->sid, Carbon::parse('2027-01-01'), Carbon::parse('2027-01-31')));

        // seven class days, or all of its own, to do an activity
        $had = fn (string $first, string $last) => SchoolCalendar::hadTime($class, Carbon::parse($first), Carbon::parse($last));
        $this->assertSame([false, true, false, true, false], [$had('2027-01-01', '2027-01-13'), $had('2027-01-01', '2027-01-14'), $had('2026-12-24', '2026-12-24'), $had('2027-01-08', '2027-01-09'), $had('2027-07-01', '2027-07-31')]);
        $this->assertTrue(SchoolCalendar::hadTime(null, Carbon::parse('2027-07-01'), Carbon::parse('2027-07-31')));
    }

    /** Without its last month nobody knows when the summer is: a school that has only said when it begins has none. */
    public function test_there_is_a_summer_only_when_the_school_has_said_both_months(): void
    {
        $class = $this->classAt();
        $this->assertSame(12, SchoolCalendar::monthsInYear($class->grade, $class->sid));
        SchoolMonthSetting::create(['school_id' => $this->school->id, 'start_month' => 9]);
        $this->assertSame(12, SchoolCalendar::monthsInYear($class->grade, $class->sid));
        $this->year();
        $this->assertSame(10, SchoolCalendar::monthsInYear($class->grade, $class->sid));

        // a grade of its own: its two months, or no summer at all
        $this->assertSame(12, SchoolCalendar::monthsInYear($this->classAt('Rookie', '9B', ['start_month' => 2])->grade, $class->sid));
        $this->assertSame(5, SchoolCalendar::monthsInYear($this->classAt('Rookie', '9C', ['start_month' => 2, 'end_month' => 6])->grade, $class->sid));
    }

    // ── Who puts them ───────────────────────────────────────────────

    public function test_the_year_and_the_holidays_are_put_once_for_the_whole_school(): void
    {
        $class = $this->classAt();
        $this->actingAs($this->admin());
        $page = fn () => $this->get(route('admin.spending.automation', ['level' => $class->grade->grade_level_id]))->assertOk();
        $page()->assertSee('Its school year is missing.')->assertSee('Zedville counts it from April to March');

        $this->from('/admin/spending-automation')->put(route('admin.school-calendar.update', $this->school), ['start_month' => 9, 'end_month' => 7])
            ->assertRedirect(url('/admin/spending-automation') . '#school-' . $this->school->id)
            ->assertSessionHas('calendar_saved', 'German School: its school year goes from September to July.');
        $this->assertSame([9, 7], [SchoolMonthSetting::schoolStartMonth($this->school->id), SchoolMonthSetting::schoolEndMonth($this->school->id)]);
        $page()->assertDontSee('Its school year is missing.')->assertSee('August, by itself:');

        $this->post(route('admin.school-calendar.holidays.store', $this->school), ['name' => 'Christmas', 'start_date' => '2026-12-23', 'end_date' => '2027-01-07'])
            ->assertSessionHas('calendar_saved', 'German School: Christmas, 23 December 2026 – 7 January 2027.');
        $this->post(route('admin.school-calendar.holidays.store', $this->school), ['name' => 'Christmas', 'start_date' => '2026-12-23', 'end_date' => '2027-01-07']); // twice: once
        $this->assertSame(1, SchoolHoliday::count());
        $page()->assertSee('value="Christmas"', false)->assertSee('value="2026-12-23"', false)->assertSee('value="2027-01-07"', false);

        // the same box in School year and holidays
        $this->withSession(['selected_school' => $this->school->id])->get(route('admin.school-month-settings'))->assertOk()->assertSee('value="2026-12-23"', false);

        $this->delete(route('admin.school-calendar.holidays.destroy', SchoolHoliday::sole()))->assertSessionHas('calendar_saved', 'German School: Christmas taken out.');
        $this->assertSame(0, SchoolHoliday::count());
    }

    /** Daniel, 2026-12-29: "holidays should be in the same page to manage each" school, grade or class. */
    public function test_holidays_can_be_for_a_grade_or_a_class_and_are_changed_where_they_are(): void
    {
        $this->year();
        $class = $this->classAt();
        $sister = SchoolClass::create(['sid' => (string) $this->school->id, 'name' => '9Z', 'grade_id' => $class->grade_id]);
        $other = $this->classAt('Rookie', '8A');
        $this->actingAs($this->admin());
        $trip = ['name' => 'Trip', 'start_date' => '2027-02-08', 'end_date' => '2027-02-12'];
        $has = fn (?SchoolClass $one) => SchoolCalendar::breaks($one, $this->school->id, Carbon::parse('2027-02-01'), Carbon::parse('2027-02-28'))->pluck('name')->all();

        $this->post(route('admin.school-calendar.holidays.store', $this->school), $trip + ['whose' => 'grade-' . $class->grade_id])
            ->assertSessionHas('calendar_saved', 'German School: Trip (Grade of 9A), 8 February – 12 February 2027.');
        $this->assertSame([['Trip'], ['Trip'], [], []], [$has($class), $has($sister->load('grade')), $has($other), $has(null)]);

        // the same one, now only for 9Z and a day longer
        $trip['end_date'] = '2027-02-13';
        $holiday = SchoolHoliday::sole();
        $this->put(route('admin.school-calendar.holidays.change', $holiday), $trip + ['whose' => 'class-' . $sister->id])->assertSessionHasNoErrors();
        $this->assertSame([1, '2027-02-13', [], ['Trip']], [SchoolHoliday::count(), SchoolHoliday::sole()->end_date->toDateString(), $has($class), $has($sister)]);
        $this->assertCount(22, SchoolCalendar::classDays($sister, $sister->sid, Carbon::parse('2027-02-01'), Carbon::parse('2027-02-28')));

        // the grade's own page has the same box, and another grade's doesn't show them
        $this->get(route('admin.grades.general-information', $class->grade_id))->assertOk()->assertSee('Holidays of Grade of 9A')->assertSee('value="Trip"', false);
        $this->get(route('admin.grades.general-information', $other->grade_id))->assertOk()->assertDontSee('value="Trip"', false);

        // nobody else's class
        $far = SchoolClass::create(['sid' => '999', 'name' => 'Far', 'grade_id' => $class->grade_id]);
        $this->post(route('admin.school-calendar.holidays.store', $this->school), $trip + ['whose' => 'class-' . $far->id])->assertNotFound();
        $sister->delete();
        $this->assertSame(0, SchoolHoliday::count());
    }

    /** "Why does it show a holiday between January and November, I didn't do that": December to December. */
    public function test_a_year_from_a_month_to_the_same_one_is_a_whole_year(): void
    {
        $class = $this->classAt();
        $this->actingAs($this->admin())->put(route('admin.school-calendar.update', $this->school), ['start_month' => 12, 'end_month' => 12])
            ->assertSessionHas('calendar_saved', 'German School: its school year goes from December to November.');
        $this->assertSame([11, 12], [SchoolMonthSetting::schoolEndMonth($this->school->id), SchoolCalendar::monthsInYear($class->grade, $class->sid)]);
        $class->grade->update(['start_month' => 1, 'end_month' => 1]);
        $this->assertSame([12, 12], [$class->grade->fresh()->end_month, SchoolCalendar::monthsInYear($class->grade->fresh(), $class->sid)]);
        $this->get(route('admin.spending.automation', ['level' => $class->grade->grade_level_id]))->assertOk()->assertDontSee('zsc-by-itself">', false);
    }

    public function test_what_is_wrong_with_some_holidays(): void
    {
        $this->actingAs($this->admin());
        $add = fn (array $change) => $this->post(route('admin.school-calendar.holidays.store', $this->school), $change + ['name' => 'Christmas', 'start_date' => '2026-12-23', 'end_date' => '2027-01-07']);

        $add(['name' => ''])->assertSessionHasErrors('name');
        $add(['end_date' => '2026-12-22'])->assertSessionHasErrors(['end_date' => 'The last day is before the first one.']);
        $add(['end_date' => '2027-12-07'])->assertSessionHasErrors('end_date');   // the year is wrong
        $add(['start_date' => '2025-12-23', 'end_date' => '2026-01-07'])->assertSessionHasErrors('start_date');
        $add(['start_date' => 'tomorrow'])->assertSessionHasErrors('start_date');
        $this->put(route('admin.school-calendar.update', $this->school), ['start_month' => 13, 'end_month' => ''])->assertSessionHasErrors(['start_month', 'end_month']);
        $this->assertSame([0, 0], [SchoolHoliday::count(), SchoolMonthSetting::count()]);
    }

    public function test_a_school_admin_puts_those_of_their_school_and_nobody_elses(): void
    {
        $other = SchoolDomain::forceCreate(['school_name' => 'Other School', 'school_domain' => 'other.example', 'school_code' => 'OS1']);
        $theirs = SchoolHoliday::create(['school_id' => $other->id, 'name' => 'Easter', 'start_date' => '2027-03-22', 'end_date' => '2027-04-04']);
        $christmas = ['name' => 'Christmas', 'start_date' => '2026-12-23', 'end_date' => '2027-01-07'];

        $this->actingAs($this->admin(2, $this->school->id));
        $this->post(route('admin.school-calendar.holidays.store', $this->school), $christmas)->assertSessionHasNoErrors()->assertRedirect();
        $this->post(route('admin.school-calendar.holidays.store', $other), $christmas)->assertNotFound();
        $this->put(route('admin.school-calendar.update', $other), ['start_month' => 9, 'end_month' => 6])->assertNotFound();
        $this->delete(route('admin.school-calendar.holidays.destroy', $theirs))->assertNotFound();
        // the school of the address isn't looked at for them
        $this->get(route('admin.school-month-settings', ['school' => $other->id]))->assertOk()->assertSee('German School')->assertDontSee('Other School');

        foreach ([3, 4] as $role) {
            $this->actingAs($this->admin($role, $this->school->id));
            $this->assertContains($this->post(route('admin.school-calendar.holidays.store', $this->school), ['name' => 'Mine'] + $christmas)->status(), [302, 403]);
        }
        $this->assertSame(['Christmas', 'Easter'], SchoolHoliday::orderBy('name')->pluck('name')->all());
    }

    // ── Fines and the month's plan ──────────────────────────────────

    public function test_nobody_is_fined_for_an_activity_of_the_holidays(): void
    {
        $this->year();
        DB::table('activity_fine_settings')->update(['amount' => 50, 'active_since' => '2026-11-03']);
        $class = $this->classAt();
        $student = $this->student($class);
        $give = fn (string $title, string $first, string $last) => DB::table('calendar_events')->insert(['sid' => $class->sid, 'classId' => $class->id, 'title' => $title,
            'position' => 'required', 'start' => $first . ' 00:00:00', 'end' => Carbon::parse($last)->addDay()->toDateString() . ' 00:00:00', 'created_at' => now(), 'updated_at' => now()]);
        $give('Emergency Fund', '2026-12-21', '2027-01-08');                       // two days before them and one after
        $give('Needs, Wants & Savings Match', '2026-12-01', '2026-12-31');         // three weeks before them

        // put later: December has no holidays yet, and both are owed
        Carbon::setTestNow('2027-01-09 00:20');
        app(ActivityFineService::class)->run();
        $this->assertSame([2, 2900.0], [ActivityFine::whereNotNull('transaction_id')->count(), $this->balance($student)]);

        // the holidays: the fund's fine comes back
        $this->actingAs($this->admin())->post(route('admin.school-calendar.holidays.store', $this->school), ['name' => 'Christmas', 'start_date' => '2026-12-23', 'end_date' => '2027-01-07'])
            ->assertSessionHas('calendar_saved', fn ($text) => str_contains($text, '1 fine of those days given back (Ƶ 50).'));
        $this->assertSame(2950.0, $this->balance($student));

        // ...and with the holidays put before, there was none
        $other = $this->student($class);
        app(ActivityFineService::class)->run();
        $this->assertSame(['Needs, Wants & Savings Match'], ActivityFine::where('student_id', $other->id)->pluck('activity_title')->all());
    }

    public function test_a_month_of_holidays_has_no_plan_and_no_fine_and_goes_to_the_history(): void
    {
        $this->year();
        $student = $this->student($this->classAt());
        Carbon::setTestNow('2027-06-15 10:00');
        $this->assertTrue(WantsPlanService::needsChoice($student));

        Carbon::setTestNow('2027-07-15 10:00');
        $this->assertFalse(WantsPlanService::canChoose($student));
        Carbon::setTestNow('2027-07-31 23:50');
        $this->assertNull(app(MonthEndPenaltyService::class)->apply($student));
        $this->artisan('autopilot:apply', ['--write' => true])->assertSuccessful();
        $line = Transaction1::where('user_id', $student->id)->where('category', 'Autopilot')->sole();
        $this->assertSame(['Autopilot - July', 0.0], [$line->description, (float) $line->amount]);
    }

    // ── The automation ──────────────────────────────────────────────

    public function test_a_plan_follows_the_schools_holidays(): void
    {
        $this->year(2, 11); // a school year with its holidays in the middle
        $this->holidays('Winter holidays', '2027-06-28', '2027-08-02');
        $this->holidays('Holy Week', '2027-03-22', '2027-04-04');
        $class = $this->classAt();
        $this->actingAs($this->admin());

        // proposed for February, when the year begins: July is holidays, so it has no month of the plan
        $page = $this->get(route('admin.spending.automation', ['level' => $class->grade->grade_level_id]))->assertOk();
        $page->assertSee('January is holidays, so it begins in February 2027. 9 months, from February to November 2027 (July, holidays).', false);
        $this->post(route('admin.spending.automation.store'), ['cid' => $class->id, 'plan' => 1, 'first' => '2027-01', 'minutes' => 30])
            ->assertSessionHas('success', '9A: Plan 1 for 30 minutes a month (First year of two), from February 2027 to November 2027.')
            ->assertSessionHas('warning', '9A has holidays in January, so it begins in February 2027.');
        $this->assertSame(['2027-02' => 1, '2027-03' => 2, '2027-04' => 3, '2027-05' => 4, '2027-06' => 5, '2027-07' => null, '2027-08' => 6, '2027-09' => 7, '2027-10' => 8, '2027-11' => 10], $this->numbers($class));
        $july = ClassSpendingMonth::where('month', '2027-07')->sole();
        $this->assertSame([true, null, 'none', null, []], [$july->isHoliday(), $july->activity_id, $july->spending4, $july->npo_id, (array) $july->others]);
        $this->get(route('admin.spending.automation', ['level' => $class->grade->grade_level_id]))->assertOk()->assertSee('Winter holidays 28 June – 2 August 2027', false);

        // April begins when they are back, July gives nothing and August is the plan's sixth month
        $given = fn () => DB::table('calendar_events')->where('classId', $class->id)->where('end', '>', now())->orderBy('start')->pluck('start')->map(fn ($day) => substr($day, 0, 10))->unique()->values()->all();
        foreach (['2027-04-01' => ['2027-04-05'], '2027-07-01' => [], '2027-08-01' => ['2027-08-03']] as $day => $first) {
            DB::table('calendar_events')->where('classId', $class->id)->delete();
            Carbon::setTestNow($day . ' 00:05');
            $this->artisan('automation:apply')->assertSuccessful();
            $this->assertSame($first, $given(), $day);
        }
    }

    public function test_new_holidays_share_the_plan_out_again_but_not_over_what_an_admin_has_changed(): void
    {
        $this->year(2, 11);
        [$class, $mine] = [$this->classAt(), $this->classAt('Rookie', '9B')];
        foreach ([$class, $mine] as $one) {
            SpendingAutomation::turnOn($one, 1, Carbon::parse('2027-02-01'));
        }
        $before = $this->numbers($class);
        $this->assertSame(range(1, 10), array_values($before));

        // a month changed by hand in 9B
        $this->actingAs($this->admin());
        $row = ClassSpendingMonth::where('class_id', $mine->id)->where('month', '2027-05')->sole();
        $this->put(route('admin.spending.automation.update', $mine), ['months' => ['2027-05' => ['activity_id' => '', 'spending4' => 'low', 'npo_id' => $row->npo_id, 'others' => (array) $row->others]]])->assertSessionHas('success');

        // a few days change nothing
        $add = fn (string $name, string $first, string $last) => $this->post(route('admin.school-calendar.holidays.store', $this->school), ['name' => $name, 'start_date' => $first, 'end_date' => $last]);
        $add('Holy Week', '2027-03-22', '2027-04-04')->assertSessionHas('calendar_saved', 'German School: Holy Week, 22 March – 4 April 2027.')->assertSessionMissing('calendar_kept');
        $this->assertSame($before, $this->numbers($class));

        // a whole month does, from the months that haven't begun on
        Carbon::setTestNow('2027-03-10 10:00');
        SpendingAutomation::applyDue();
        $add('Winter holidays', '2027-06-28', '2027-08-02')
            ->assertSessionHas('calendar_saved', 'German School: Winter holidays, 28 June – 2 August. 9A has the months of the automation shared out again.')
            ->assertSessionHas('calendar_kept', '9B has months changed by hand, so that plan stays as it was. To share it out again, give it once more in Automation.');
        $this->assertSame(['2027-06' => 5, '2027-07' => null, '2027-08' => 6], array_slice($this->numbers($class), 4, 3, true));
        $this->assertSame($before, $this->numbers($mine));

        // taken out again: as it was, and what began isn't given twice
        $this->delete(route('admin.school-calendar.holidays.destroy', SchoolHoliday::where('name', 'Winter holidays')->sole()));
        $this->assertSame($before, $this->numbers($class));
        $titles = ClassSpendingMonth::where('class_id', $class->id)->whereNotNull('activity_id')->pluck('activity_id');
        $this->assertSame($titles->count(), $titles->unique()->count());
    }

    /** "Si empiezo con una escuela o grado a partir de febrero, solo el segundo semestre" */
    public function test_a_class_that_begins_in_february_does_half_a_year_and_has_its_month_1_then(): void
    {
        $this->year();
        $class = $this->classAt();
        $this->actingAs($this->admin());
        $this->get(route('admin.spending.automation', ['level' => $class->grade->grade_level_id]))->assertOk()
            ->assertSee('5 months, from February to June 2027.', false);
        $this->post(route('admin.spending.automation.store'), ['cid' => $class->id, 'plan' => 1, 'first' => '2027-02', 'minutes' => 45])
            ->assertSessionHas('success', '9A: Plan 1 for 45 minutes a month (Half a school year, with PISA), from February 2027 to June 2027.');
        // five of its six months: the last one is always the course's last, with less in it because of the final exam
        $this->assertSame(['2027-02' => 1, '2027-03' => 2, '2027-04' => 3, '2027-05' => 4, '2027-06' => 6], $this->numbers($class));

        // its first questions are Month 1's; a class that began in September is in Month 6
        $class->refresh();
        $this->assertSame('2027-02', $class->first_month);
        $student = $this->student($class, '2027-02-01');
        $since = $this->student($this->classAt('Rookie', '9B'));
        // ...and the next school year it goes with the others, without anybody changing anything
        foreach (['2027-02-10' => [1, 6], '2027-06-10' => [5, 10], '2027-09-10' => [1, 1]] as $day => $months) {
            Carbon::setTestNow($day . ' 10:00');
            $this->assertSame($months, array_map(fn ($user) => SchoolMonthSetting::progressionMonthForStudent($user->fresh()), [$student, $since]), $day);
        }
    }

    /** A class that was already in Zedville keeps its month of the questions when its automation begins in February. */
    public function test_a_plan_that_begins_later_doesnt_move_the_month_of_a_class_already_in_zedville(): void
    {
        $this->year();
        $class = $this->classAt();
        $this->student($class, '2026-10-01');
        SpendingAutomation::turnOn($class, 1, Carbon::parse('2027-02-01'), null, null);
        $this->assertNull($class->fresh()->first_month);
        $this->assertSame('semester', ClassSpendingMonth::where('class_id', $class->id)->value('course'));
    }

    // ── Classes and schools ─────────────────────────────────────────

    public function test_a_class_made_by_hand_can_begin_in_the_middle_of_the_year(): void
    {
        $this->year();
        $grade = $this->classAt()->grade;
        $this->actingAs($this->admin())->withSession(['selected_school' => $this->school->id]);
        $add = fn (string $name, string $first) => $this->post(route('admin.admin.grade.add'), ['name' => $name, 'first_month' => $first, 'grade_id' => $grade->id])->assertSessionHas('success');
        $first = fn (string $name) => SchoolClass::where('name', $name)->value('first_month');

        $add('9F', '2027-02');
        $add('9S', '');
        $add('9X', '2027-08'); // the summer: it begins with the next school year
        $this->assertSame(['2027-02', null, null], [$first('9F'), $first('9S'), $first('9X')]);

        $class = SchoolClass::where('name', '9S')->sole();
        $this->put(route('admin.admin.grade.update', $class->id), ['name' => '9S', 'first_month' => '2027-03', 'grade_id' => $grade->id])->assertSessionHas('success');
        $this->assertSame('2027-03', $first('9S'));
    }

    public function test_the_calendars_show_the_holidays(): void
    {
        $this->year();
        $this->holidays('Christmas', '2026-12-23', '2027-01-07');
        $student = $this->student($this->classAt());

        $this->actingAs($student)->get(route('education.calendar'))->assertOk()->assertSee('Christmas')->assertSee('2026-12-23')->assertSee('2027-07-01');
        $student->update(['preferred_language' => 'es']);
        $this->get(route('education.calendar'))->assertOk()->assertSee('Vacaciones');
        $this->actingAs($this->admin(2, $this->school->id))->get(route('admin.admin.calendar'))->assertOk()->assertSee('Christmas')->assertSee(route('admin.school-month-settings'), false);
    }
}
