<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\AutopilotPeriod;
use App\Models\BankAccount;
use App\Models\ClassSpendingMonth;
use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\Npo;
use App\Models\SchoolClass;
use App\Models\SchoolMonthSetting;
use App\Models\Transaction1;
use App\Models\User;
use App\Services\DonationService;
use App\Services\MonthEndPenaltyService;
use App\Services\SpendingAutomation;
use App\Services\WantsPlanService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * The automation of the monthly spending (Daniel, 2026-12-22): three plans in Admin, each month a Spending
 * activity, Spending 4 and a donation - two of the three at most - given by itself, until Autopilot.
 */
class SpendingAutomationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-12-22 10:00');
    }

    private function classAt(string $level = 'Rookie', string $name = '8A'): SchoolClass
    {
        $grade = Grade::create(['sid' => '1', 'name' => $level . ' ' . $name, 'grade_level_id' => GradeLevel::where('name', $level)->value('id')]);

        return SchoolClass::create(['sid' => '1', 'name' => $name, 'grade_id' => $grade->id, 'spending4' => 'low']);
    }

    private function student(SchoolClass $class): User
    {
        $user = User::factory()->create(['role' => 4, 'sid' => '1', 'grade' => $class->id, 'created_at' => '2026-10-01']);
        $account = BankAccount::create(['student_id' => $user->id, 'sid' => '1', 'student_name' => $user->name, 'student_email' => $user->email,
            'card_pin' => '1234', 'is_open_emergency_account' => 0, 'is_open_money_market_account' => 0]);
        Transaction1::create(['user_id' => $user->id, 'sid' => '1', 'bank_account_id' => $account->id, 'transaction_date' => now()->subDay(),
            'description' => 'Opening balance', 'type' => 'credit', 'category' => 'Income', 'amount' => 3000, 'balance' => 3000, 'is_penalty' => false]);
        $this->finishActivation($user);

        return $user;
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 1]);
    }

    private function given(SchoolClass $class): array
    {
        return DB::table('mba_position')->where('cid', $class->id)->whereDate('end_date', '>=', today())->orderBy('activity_key')->get()
            ->mapWithKeys(fn ($row) => [$row->activity_key => [Activity::where('id', $row->activity_id)->value('title'), $row->required, $row->start_date, $row->end_date]])->all();
    }

    public function test_each_plan_has_two_of_the_three_a_month_at_most_and_nothing_is_repeated(): void
    {
        foreach ([[4, 3], [9, 6], [10, 9]] as [$start, $end]) {
            $used = [];
            $first = Carbon::create(2027, $start, 1);
            foreach (array_keys(SpendingAutomation::PLANS) as $plan) {
                $months = SpendingAutomation::months($plan, $first, $start, $end);
                $this->assertCount(12, $months);
                foreach ($months as $month) {
                    $things = ($month['activity'] ? 1 : 0) + ($month['spending4'] !== 'none' ? 1 : 0) + ($month['npo'] ? 1 : 0);
                    $this->assertGreaterThanOrEqual(1, $things);
                    $this->assertLessThanOrEqual(2, $things);
                    // never High with High
                    $this->assertFalse(optional($month['activity'])->type === 'high' && $month['spending4'] === 'high');
                    // the final exam's month has no Spending activity
                    $this->assertFalse($month['activity'] && (int) substr($month['month'], 5) === $end);
                }
                $activities = $months->pluck('activity')->filter();
                $this->assertCount(4, $activities);
                $this->assertSame(1, $activities->where('type', 'high')->count());
                $this->assertCount(3, $months->pluck('npo')->filter()->pluck('name')->unique());
                $used = array_merge($used, $activities->pluck('title')->all());
            }
            $this->assertCount(12, array_unique($used), 'no activity twice in the three plans');
        }
    }

    public function test_seasonal_activities_go_in_their_season(): void
    {
        $when = fn (int $plan, int $start, string $title) => optional(SpendingAutomation::months($plan, Carbon::create(2027, $start, 1), $start, 12)
            ->first(fn ($m) => optional($m['activity'])->title === $title))['month'];

        $this->assertSame('2027-09', $when(1, 4, 'Back to School'));
        $this->assertSame('2027-05', $when(2, 4, 'Beach Day'));
        $this->assertNull($when(2, 9, 'Beach Day'));   // October, December...: another one instead
        $this->assertSame('2027-11', $when(3, 10, 'Cosy Winter'));
    }

    public function test_an_admin_turns_it_on_and_the_first_of_the_month_gives_the_activities(): void
    {
        SchoolMonthSetting::create(['school_id' => 1, 'start_month' => 10]);
        $class = $this->classAt();
        $student = $this->student($class);
        $this->assertSame('low', WantsPlanService::kindFor($student));

        $this->actingAs($this->admin())->post(route('admin.spending.automation.store'), ['cid' => $class->id, 'plan' => 2, 'first' => '2027-01'])
            ->assertRedirect()->assertSessionHas('success', '8A: Plan 2 from January 2027.');
        $this->assertSame(['2027-01', '2027-09', 9], [ClassSpendingMonth::min('month'), ClassSpendingMonth::max('month'), ClassSpendingMonth::count()]);
        $this->assertSame([], $this->given($class));          // December is as it was
        $this->assertSame('low', WantsPlanService::kindFor($student));

        // January: the donation, with its cause, and High Spending 4
        Carbon::setTestNow('2027-01-01 00:05');
        $this->artisan('automation:apply')->expectsOutputToContain('8A')->assertSuccessful();
        $this->assertSame(['donation' => [null, 1, '2027-01-01', '2027-01-31']], $this->given($class));
        $this->assertSame('high', WantsPlanService::kindFor($student));
        $this->assertSame('EcoFun', DonationService::cause($student)->name);
        $event = DB::table('calendar_events')->where('classId', $class->id)->sole();
        $this->assertSame(['Monthly Donation', 'required', '2027-01-01 00:00:00', '2027-02-01 00:00:00'], [$event->title, $event->position, $event->start, $event->end]);

        // once: the next day there is nothing to give
        Carbon::setTestNow('2027-01-02 00:05');
        $this->artisan('automation:apply')->expectsOutputToContain('0 class(es)')->assertSuccessful();

        // February: a Low Spending activity; the donation is no longer an activity
        Carbon::setTestNow('2027-02-01 00:05');
        $this->artisan('automation:apply')->assertSuccessful();
        $this->assertSame(['lba_position' => ['Community Food Drive', 1, '2027-02-01', '2027-02-28']], $this->given($class));
        $this->actingAs($student)->get(route('education.educational_finance_department'))->assertOk()->assertSee(__('efd.low_spending_activity'));

        // April: the High one, and no Spending 4: no window and no fine for not choosing
        Carbon::setTestNow('2027-04-01 00:05');
        $this->artisan('automation:apply')->assertSuccessful();
        $this->assertSame(['hba_position' => ['Phone Replacement Gift', 1, '2027-04-01', '2027-04-30']], $this->given($class));
        $this->assertSame('none', WantsPlanService::kindFor($student));
        $this->assertFalse(WantsPlanService::showsBox($student));
        Carbon::setTestNow('2027-04-30 23:50');
        $this->assertNull(app(MonthEndPenaltyService::class)->apply($student));
    }

    public function test_beginning_this_month_takes_the_place_of_what_the_class_had_by_hand(): void
    {
        $class = $this->classAt();
        $winter = Activity::where('title', 'Cosy Winter')->value('id');
        $admin = $this->admin();
        $this->actingAs($admin)->post(route('admin.spending-activity.save'), ['activity_id' => $winter, 'position' => 'required', 'cid' => $class->id,
            'start_date' => '2026-12-01', 'end_date' => '2026-12-31'])->assertSessionHas('success');

        $this->post(route('admin.spending.automation.store'), ['cid' => 'level', 'plan' => 1, 'first' => '2026-12'])->assertSessionHas('success');
        $this->assertSame(['donation' => [null, 1, '2026-12-22', '2026-12-31']], $this->given($class));
        $this->assertSame(['Monthly Donation'], DB::table('calendar_events')->where('classId', $class->id)->pluck('title')->all());

        // too late in the month: only from the next one
        Carbon::setTestNow('2026-12-27 10:00');
        $this->post(route('admin.spending.automation.store'), ['cid' => $class->id, 'plan' => 1, 'first' => '2026-12'])->assertSessionHasErrors('first');
    }

    public function test_an_admin_changes_a_month(): void
    {
        $class = $this->classAt();
        $admin = $this->admin();
        $this->actingAs($admin)->post(route('admin.spending.automation.store'), ['cid' => $class->id, 'plan' => 1, 'first' => '2026-12']);
        $id = fn (string $title) => Activity::where('title', $title)->value('id');
        $food = Npo::where('name', 'Food Bank')->value('id');

        // this month: an activity instead of the donation, given at once; January: too much
        $this->put(route('admin.spending.automation.update', $class), ['months' => [
            '2026-12' => ['activity_id' => $id('Cosy Winter'), 'spending4' => 'low', 'npo_id' => ''],
            '2027-01' => ['activity_id' => $id('Computer Donation'), 'spending4' => 'high', 'npo_id' => $food],
        ]])->assertRedirect()->assertSessionHas('warning', fn ($text) => str_contains($text, 'January: a student would spend more than the salary') && str_contains($text, 'the three in the same month'));
        $this->assertSame(['lba_position' => ['Cosy Winter', 1, '2026-12-22', '2026-12-31']], $this->given($class));
        $this->assertSame('low', WantsPlanService::kindForClass($class));
        $this->assertSame($food, (int) ClassSpendingMonth::where('month', '2027-01')->value('npo_id'));

        // only Spending 4 changes: the activity keeps its first day
        Carbon::setTestNow('2026-12-24 10:00');
        $this->put(route('admin.spending.automation.update', $class), ['months' => [
            '2026-12' => ['activity_id' => $id('Cosy Winter'), 'spending4' => 'none', 'npo_id' => $food]]])->assertSessionHas('success');
        $this->assertSame(['donation' => [null, 1, '2026-12-24', '2026-12-31'], 'lba_position' => ['Cosy Winter', 1, '2026-12-22', '2026-12-31']], $this->given($class));

        // the page shows it, and the same months go to the other classes of the level
        $other = $this->classAt('Rookie', '8B');
        $junior = $this->classAt('Junior', '6A');
        $rookie = GradeLevel::where('name', 'Rookie')->value('id');
        $this->get(route('admin.spending.automation', ['level' => $rookie]))->assertOk()->assertSee('Cosy Winter')->assertSee('Off, their activities are given by hand')->assertDontSee('6A');
        $this->post(route('admin.spending.automation.copy', $class))->assertSessionHas('success', '8B now has the same months as 8A.');
        $this->assertSame(ClassSpendingMonth::where('class_id', $class->id)->pluck('activity_id', 'month')->all(), ClassSpendingMonth::where('class_id', $other->id)->pluck('activity_id', 'month')->all());
        $this->assertSame(0, ClassSpendingMonth::where('class_id', $junior->id)->count());

        // off: this month stays, the next ones go
        $this->delete(route('admin.spending.automation.off', $class))->assertSessionHas('success');
        $this->assertSame(['2026-12'], ClassSpendingMonth::where('class_id', $class->id)->pluck('month')->all());
    }

    public function test_a_month_on_autopilot_is_skipped_and_a_few_days_make_it_shorter(): void
    {
        $class = $this->classAt();
        [$a, $b] = [$this->student($class), $this->student($class)];
        SpendingAutomation::turnOn($class, 1, Carbon::parse('2027-01-01'));
        $away = fn (User $student, string $from, string $to) => AutopilotPeriod::create(['sid' => '1', 'student_id' => $student->id, 'class_id' => $class->id,
            'start_date' => $from, 'end_date' => $to, 'reason' => 'Holidays', 'created_by' => 1, 'status' => 'active']);
        $away($a, '2026-12-20', '2027-01-07');
        $away($b, '2026-12-20', '2027-01-07');
        $away($a, '2027-02-01', '2027-02-28');
        $long = $away($b, '2027-02-03', '2027-02-28');
        $this->assertSame([false, true], [SpendingAutomation::onHoliday($class, Carbon::parse('2027-01-01')), SpendingAutomation::onHoliday($class, Carbon::parse('2027-02-01'))]);

        Carbon::setTestNow('2027-01-01 00:05');
        $this->assertCount(1, SpendingAutomation::applyDue());
        $this->assertSame(['donation' => [null, 1, '2027-01-08', '2027-01-31']], $this->given($class));

        Carbon::setTestNow('2027-02-01 00:05');
        $this->assertCount(0, SpendingAutomation::applyDue());
        $this->assertSame([], $this->given($class));

        // the holidays are cancelled: the next morning they get it
        $long->update(['status' => 'cancelled']);
        Carbon::setTestNow('2027-02-05 00:05');
        $this->assertCount(1, SpendingAutomation::applyDue());
        $this->assertSame(['lba_position' => ['Birthday Party Budget', 1, '2027-02-05', '2027-02-28']], $this->given($class));
    }

    /** "que pasa si por error, mi colaborador asigna dos High spending?" (Daniel, 2026-12-22) */
    public function test_an_automated_class_is_not_changed_by_hand(): void
    {
        [$on, $off] = [$this->classAt('Rookie', '8A'), $this->classAt('Rookie', '8B')];
        SpendingAutomation::turnOn($on, 1, now());
        $this->actingAs($this->admin());
        $phone = Activity::where('title', 'Phone Replacement Gift')->value('id');
        $save = fn (string $cid) => $this->post(route('admin.spending-activity.save'), ['activity_id' => $phone, 'position' => 'required', 'cid' => $cid,
            'start_date' => '2026-12-22', 'end_date' => '2026-12-31']);

        $save((string) $on->id)->assertSessionHas('error', '8A has the automation on (Plan 1): change its months in Automation.');
        $save('all')->assertSessionHas('success', 'Spending Activity assigned to 1 classes. Not to 8A: the automation is on.');
        $this->assertSame([0, 1], [DB::table('mba_position')->where('cid', $on->id)->where('activity_key', 'hba_position')->count(), DB::table('mba_position')->where('cid', $off->id)->where('activity_key', 'hba_position')->count()]);

        $this->post(route('admin.education.donation-position'), ['cid' => (string) $on->id, 'position' => 'optional'])->assertSessionHas('error');
        $donation = DB::table('mba_position')->where('cid', $on->id)->where('activity_key', 'donation')->sole();
        $this->assertSame(1, $donation->required);
        $this->get(route('admin.admin.education.mba-position.delete', $donation->id))->assertSessionHas('error');
        $this->post(route('admin.spending.class-kind', $on), ['spending4' => 'low'])->assertSessionHas('error');
        $this->post(route('admin.spending.level-kind'), ['grade_level_id' => $on->grade->grade_level_id, 'spending4' => 'high'])
            ->assertSessionHas('success', '1 class now have High Spending 4. Not 8A: the automation is on.')
            ->assertSessionHas('warning', fn ($text) => str_contains($text, '8B: High Spending 4 and a High Spending activity in the same month'));
        $this->get(route('admin.spending.plans', ['level' => $on->grade->grade_level_id]))->assertOk()->assertSee('Automation: Plan 1')->assertSee('High with High');
    }

    public function test_only_a_super_admin_and_only_junior_and_rookie(): void
    {
        $class = $this->classAt('Intermediate', '10A');
        $this->actingAs($this->admin())->post(route('admin.spending.automation.store'), ['cid' => $class->id, 'plan' => 1, 'first' => '2027-01'])->assertSessionHas('error');
        $this->put(route('admin.spending.automation.update', $class), ['months' => ['2027-01' => ['spending4' => 'low']]])->assertNotFound();
        $this->get(route('admin.spending.automation', ['level' => $class->grade->grade_level_id]))->assertOk()->assertSee('The automation is for Junior and Rookie.');
        $this->assertSame(0, ClassSpendingMonth::count());

        $this->actingAs(User::factory()->create(['role' => 2, 'sid' => '1']))->get(route('admin.spending.automation'))->assertForbidden();
    }

    /** "Donación, diferentes": each donation month is about another charity. */
    public function test_whoever_already_donates_is_invited_to_switch_to_the_months_charity(): void
    {
        $class = $this->classAt();
        $student = $this->student($class);
        SpendingAutomation::turnOn($class, 1, Carbon::parse('2027-01-01'));   // January: Animal Shelter
        $charity = fn (string $name) => Npo::where('name', $name)->first();

        Carbon::setTestNow('2027-01-10 10:00');
        SpendingAutomation::applyDue();
        // still to set up: the usual activity, with the month's charity marked
        $this->actingAs($student)->get(route('bank.transfer', ['to' => 'donation']))->assertOk()->assertSee('This month&#039;s charity', false)->assertDontSee('You can switch your donation to it');
        $this->get(route('education.educational_finance_department'))->assertOk()->assertSee('Monthly donation')->assertDontSee('Another charity for your donation');

        $this->post(route('bank.donation_store'), ['npo' => $charity('Food Bank')->id, 'amount' => 160, 'start_date' => '2027-01-10'])->assertSessionHas('success');
        $this->assertNull(DonationService::invitation($student));   // set up this month: nothing more to do

        // in a later month about another charity
        ClassSpendingMonth::where('month', '2027-02')->update(['npo_id' => $charity('EcoFun')->id, 'activity_id' => null]);
        Carbon::setTestNow('2027-02-03 10:00');
        SpendingAutomation::applyDue();
        $this->get(route('education.educational_finance_department'))->assertOk()->assertSee('Another charity for your donation');
        $this->get(route('bank.transfer', ['to' => 'donation']))->assertOk()->assertSee('This month&#039;s charity: EcoFun. You can switch your donation to it or leave it as it is.', false);

        // it is the student's choice: another one counts too, and they aren't asked again
        $this->post(route('bank.donation_change'), ['npo' => $charity('Local Library')->id])->assertSessionHas('success');
        $this->assertNull(DonationService::invitation($student));
        $this->assertSame('Local Library', DonationService::active($student->id)->beneficiary_name);
    }
}
