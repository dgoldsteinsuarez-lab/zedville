<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\AutopilotPeriod;
use App\Models\BankAccount;
use App\Models\ClassSpendingMonth;
use App\Models\EasyActivity;
use App\Models\FinheroLibraryModule;
use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\Npo;
use App\Models\SchoolClass;
use App\Models\SchoolMonthSetting;
use App\Models\Transaction1;
use App\Models\User;
use App\Services\ActivityCompletionService;
use App\Services\AutomationActivities;
use App\Services\DonationService;
use App\Services\MonthEndPenaltyService;
use App\Services\SpendingAutomation;
use App\Services\WantsPlanService;
use App\Support\Missions;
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

    /** The Spending activity and the donation a class has: its other activities are learning()'s. */
    private function given(SchoolClass $class): array
    {
        return DB::table('mba_position')->where('cid', $class->id)->whereIn('activity_key', ['hba_position', 'lba_position', 'donation'])->whereDate('end_date', '>=', today())->orderBy('activity_key')->get()
            ->mapWithKeys(fn ($row) => [$row->activity_key => [Activity::where('id', $row->activity_id)->value('title'), $row->required, $row->start_date, $row->end_date]])->all();
    }

    public function test_each_plan_has_two_of_the_three_a_month_at_most_and_nothing_is_repeated(): void
    {
        foreach ([[4, 3], [9, 6], [10, 9]] as [$start, $end]) {
            $used = [];
            $first = Carbon::create(2027, $start, 1);
            foreach (array_keys(SpendingAutomation::PLANS) as $plan) {
                $months = SpendingAutomation::months($plan, $first, $start, $end);
                $this->assertCount(($end - $start + 12) % 12 + 1, $months); // to the school year's last month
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
                $this->assertCount(2, $activities); // from the sixth month on, a purchase that the bank repeats (MonthlyPurchaseTest)
                $this->assertSame(1, $activities->where('type', 'high')->count());
                $this->assertCount(3, $months->pluck('npo')->filter()->pluck('name')->unique());
                $used = array_merge($used, $activities->pluck('title')->all());
            }
            $this->assertCount(6, array_unique($used), 'no activity twice in the three plans');
        }
    }

    public function test_seasonal_activities_go_in_their_season(): void
    {
        $when = fn (int $plan, int $start, string $title) => optional(SpendingAutomation::months($plan, Carbon::create(2027, $start, 1), $start, 12)
            ->first(fn ($m) => optional($m['activity'])->title === $title))['month'];

        $this->assertSame('2027-10', $when(1, 9, 'Back to School'));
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
            ->assertRedirect()->assertSessionHas('success', '8A: Plan 2 for 30 minutes a month (First year of two), from January 2027 to September 2027.');
        $this->assertSame(['2027-01', '2027-09', 9], [ClassSpendingMonth::min('month'), ClassSpendingMonth::max('month'), ClassSpendingMonth::count()]);
        $this->assertSame([], $this->given($class));          // December is as it was
        $this->assertSame('low', WantsPlanService::kindFor($student));

        // January: the donation, with its cause, and High Spending 4
        Carbon::setTestNow('2027-01-01 00:05');
        $this->artisan('automation:apply')->expectsOutputToContain('8A')->assertSuccessful();
        $this->assertSame(['donation' => [null, 1, '2027-01-01', '2027-01-31']], $this->given($class));
        $this->assertSame('high', WantsPlanService::kindFor($student));
        $this->assertSame('EcoFun', DonationService::cause($student)->name);
        $event = DB::table('calendar_events')->where('classId', $class->id)->where('title', 'Monthly Donation')->sole();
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

        $this->post(route('admin.spending.automation.store'), ['cid' => 'level', 'plan' => 1, 'course' => 'first', 'first' => '2026-12'])->assertSessionHas('success');
        $this->assertSame(['donation' => [null, 1, '2026-12-22', '2026-12-31']], $this->given($class));
        $titles = DB::table('calendar_events')->where('classId', $class->id)->pluck('title');
        $this->assertContains('Monthly Donation', $titles);
        $this->assertNotContains('Low spending activity', $titles);

        // a month that is over can't be the first one
        $this->post(route('admin.spending.automation.store'), ['cid' => $class->id, 'plan' => 1, 'first' => '2026-11'])->assertSessionHasErrors('first');
    }

    /** "for automation, I should be able to make it the same month I am in even if it's ending, like today" (Daniel, 2026-12-26) */
    public function test_a_plan_can_begin_in_a_month_that_is_ending(): void
    {
        SchoolMonthSetting::create(['school_id' => 1, 'start_month' => 9]);
        $class = $this->classAt();
        $this->student($class);
        $page = fn () => $this->get(route('admin.spending.automation', ['level' => $class->grade->grade_level_id]))->assertOk();
        $this->actingAs($this->admin());

        // proposed: the next month; this one can be chosen, and the page says what it means
        Carbon::setTestNow('2026-12-26 10:00');
        $page()->assertSee('<option value="2026-12" >December 2026 (now, 6 days left)</option>', false)
            ->assertSee('<option value="2027-01" selected>January 2027 (next month)</option>', false)
            ->assertSee('9 months, from December 2026 to August 2027. December has 6 days left: the class gets month 1 today, every visit at once, and month 2 on 1 January.', false)
            ->assertSee('A Required activity not done by 31 December costs the student the fine', false);
        $this->post(route('admin.spending.automation.store'), ['cid' => $class->id, 'plan' => 1, 'first' => '2026-12'])
            ->assertSessionHas('success', '8A: Plan 1 for 30 minutes a month (First year of two), from December 2026 to August 2027. Its activities are already on the board, until 31 December.');
        $this->assertSame(['donation' => [null, 1, '2026-12-26', '2026-12-31']], $this->given($class));
        $this->assertSame(['2026-12', 9], [ClassSpendingMonth::min('month'), ClassSpendingMonth::count()]);
        // ...and the next month goes on by itself
        Carbon::setTestNow('2027-01-01 00:05');
        $this->artisan('automation:apply')->expectsOutputToContain('8A')->assertSuccessful();
        $this->assertSame(['2027-01-01', '2027-01-31'], array_slice($this->given($class)['lba_position'], 2));

        // its last day too
        Carbon::setTestNow('2027-01-31 22:00');
        $other = $this->classAt('Rookie', '8B');
        $this->student($other);
        $page()->assertSee('January 2027 (now, 1 day left)')->assertSee('January has 1 day left: the class gets month 1 today', false);
        $this->post(route('admin.spending.automation.store'), ['cid' => $other->id, 'plan' => 1, 'first' => '2027-01', 'minutes' => 60])->assertSessionHas('success');
        $this->assertSame(['donation' => [null, 1, '2027-01-31', '2027-01-31']], $this->given($other));
        $this->assertSame(['2027-01-31 00:00:00'], DB::table('calendar_events')->where('classId', $other->id)->distinct()->pluck('start')->all());
    }

    public function test_beginning_now_a_class_on_autopilot_gets_nothing_until_it_is_back(): void
    {
        $class = $this->classAt();
        $student = $this->student($class);
        AutopilotPeriod::create(['sid' => '1', 'student_id' => $student->id, 'start_date' => '2026-12-20', 'end_date' => '2027-01-07', 'reason' => 'Holidays', 'created_by' => 1, 'status' => 'active']);
        Carbon::setTestNow('2026-12-26 10:00');
        $this->actingAs($this->admin())->post(route('admin.spending.automation.store'), ['cid' => $class->id, 'plan' => 1, 'course' => 'first', 'first' => '2026-12'])
            ->assertSessionHas('success', '8A: Plan 1 for 30 minutes a month (First year of two), from January 2027 to March 2027.')
            ->assertSessionHas('warning', '8A has holidays in December, so it begins in January 2027.');
        $this->assertSame([], $this->given($class));
        Carbon::setTestNow('2027-01-01 00:05');
        $this->artisan('automation:apply')->expectsOutputToContain('8A')->assertSuccessful();
        $this->assertSame(['donation' => [null, 1, '2027-01-08', '2027-01-31']], $this->given($class)); // its month 1, from the day they are back
    }

    public function test_the_page_says_when_a_school_has_no_school_year(): void
    {
        \App\Models\SchoolDomain::forceCreate(['id' => 1, 'school_name' => 'German School', 'school_domain' => 'germanschool.example', 'school_code' => 'GS1']);
        $class = $this->classAt();
        $page = fn () => $this->actingAs($this->admin())->get(route('admin.spending.automation', ['level' => $class->grade->grade_level_id]))->assertOk();
        $page()->assertSee('Its school year is missing.')->assertSee('Zedville counts it from April to March');

        // chosen in the same page, and it ends this December: a plan begun now has one month
        $this->put(route('admin.school-calendar.update', 1), ['start_month' => 1, 'end_month' => 12])->assertSessionHas('calendar_saved', 'German School: its school year goes from January to December.');
        $page()->assertDontSee('Its school year is missing.')->assertSee('One month, December 2026, the last one of its school year.', false);
        $this->post(route('admin.spending.automation.store'), ['cid' => $class->id, 'plan' => 1, 'first' => '2026-12']);
        $this->assertSame(['2026-12'], ClassSpendingMonth::where('class_id', $class->id)->pluck('month')->all());
    }

    public function test_an_admin_changes_a_month(): void
    {
        $class = $this->classAt();
        $admin = $this->admin();
        $this->actingAs($admin)->post(route('admin.spending.automation.store'), ['cid' => $class->id, 'plan' => 1, 'course' => 'first', 'first' => '2026-12']);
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
        $junior = $this->classAt('Junior', 'Junior class');
        $rookie = GradeLevel::where('name', 'Rookie')->value('id');
        $this->get(route('admin.spending.automation', ['level' => $rookie]))->assertOk()->assertSee('Cosy Winter')->assertSee('Off, their activities are given by hand')->assertDontSee('Junior class'); // not a short name like 6A: the page's random token can have it
        $this->post(route('admin.spending.automation.copy', $class))->assertSessionHas('success', '8B now has the same months as 8A.');
        $this->assertSame(ClassSpendingMonth::where('class_id', $class->id)->pluck('activity_id', 'month')->all(), ClassSpendingMonth::where('class_id', $other->id)->pluck('activity_id', 'month')->all());
        $this->assertSame(0, ClassSpendingMonth::where('class_id', $junior->id)->count());

        // off: this month stays, the next ones go
        $this->delete(route('admin.spending.automation.off', $class))->assertSessionHas('success');
        $this->assertSame(['2026-12'], ClassSpendingMonth::where('class_id', $class->id)->pluck('month')->all());
    }

    public function test_a_plan_and_its_changes_can_be_for_a_whole_grade(): void
    {
        $a = $this->classAt('Rookie', 'Class Alpha');
        $sister = fn (string $name, string $texts = 'standard') => SchoolClass::create(['sid' => '1', 'name' => $name, 'grade_id' => $a->grade_id, 'spending4' => 'low', 'language_level' => $texts]);
        [$b, $simple, $other] = [$sister('Class Beta'), $sister('Class Gamma', 'beginner'), $this->classAt('Rookie', 'Class Omega')];
        $months = fn (SchoolClass $class) => ClassSpendingMonth::where('class_id', $class->id)->orderBy('month')->get()->keyBy('month');
        $food = Npo::where('name', 'Food Bank')->value('id');
        $page = route('admin.spending.automation', ['level' => $a->grade->grade_level_id]);
        $this->actingAs($this->admin())->get($page)->assertOk()->assertSee('A whole grade')->assertSee('value="grade:' . $a->grade_id . '"', false)->assertSee('(Class Alpha, Class Beta, Class Gamma)');

        // the plan, for the grade: not for the level's other grades
        $this->post(route('admin.spending.automation.store'), ['cid' => 'grade:' . $a->grade_id, 'plan' => 1, 'course' => 'first', 'first' => '2026-12', 'minutes' => 45])->assertSessionHas('success');
        $this->assertSame([true, true, true, false], array_map(fn ($class) => $months($class)->isNotEmpty(), [$a, $b, $simple, $other]));
        $this->post(route('admin.spending.automation.store'), ['cid' => 'grade:999', 'plan' => 1, 'course' => 'first', 'first' => '2026-12'])->assertSessionHas('error');
        $this->post(route('admin.spending.automation.store'), ['cid' => $other->id, 'plan' => 2, 'course' => 'first', 'first' => '2026-12']);
        $this->get($page)->assertOk()->assertSee('Save for all of Rookie Class Alpha (Class Alpha, Class Beta, Class Gamma)')->assertSee('Save only for ' . $a->short_name)->assertSee('Save the months');
        $before = $months($other)->map->only(['plan', 'activity_id', 'others'])->all();

        // two days later, something out and something in, this month and in January
        Carbon::setTestNow('2026-12-24 10:00');
        $change = function (string $month, ?string $out) use ($a, $months, $food) {
            $row = $months($a)[$month];

            return ['activity_id' => $row->activity_id, 'spending4' => $row->spending4, 'npo_id' => $food,
                'others' => ['none' => ''] + array_diff_key((array) $row->others, [$out => 1]) + ['learn:game-cost' => 'optional']];
        };
        $out = array_key_first((array) $months($a)['2026-12']->others);
        $new = ['2026-12' => $change('2026-12', $out), '2027-01' => $change('2027-01', null)];
        $begins = $months($b)['2026-12']->created_at;

        // only for one class first: its sisters stay as they were
        $was = $months($b)->map->others->all();
        $this->put(route('admin.spending.automation.update', $a), ['for' => 'class', 'months' => $new])->assertSessionHas('success', $a->short_name . ': months saved.');
        $this->assertSame($was, $months($b)->map->others->all());

        // and for the grade
        $this->put(route('admin.spending.automation.update', $a), ['for' => 'grade', 'months' => $new])
            ->assertSessionHas('success', 'Rookie Class Alpha: months saved for Class Alpha, Class Beta, Class Gamma.');
        $what = fn (SchoolClass $class) => $months($class)->map->only(['plan', 'number', 'activity_id', 'spending4', 'npo_id', 'others', 'course', 'minutes', 'by_hand'])->all();
        $this->assertEquals($what($a), $what($b));
        $this->assertArrayNotHasKey($out, $months($b)['2026-12']->others);
        $this->assertSame('optional', $months($b)['2027-01']->others['learn:game-cost']);
        $this->assertTrue($begins->equalTo($months($b)['2026-12']->created_at)); // this month's second visit opens when it did
        $this->assertSame($this->given($a), $this->given($b));
        $this->assertSame($before, $months($other)->map->only(['plan', 'activity_id', 'others'])->all());

        // the class that reads in simple words: the months changed as they are, the others with its own conversations
        $this->assertEquals($months($a)['2027-01']->others, $months($simple)['2027-01']->others);
        $talks = fn (SchoolClass $class) => $months($class)->where('month', '>', '2027-01')->flatMap(fn ($row) => array_filter((array) $row->others, fn ($place, $code) => str_starts_with($code, 'learn:talk-') && $place !== 'optional', ARRAY_FILTER_USE_BOTH))->all();
        $this->assertSame([], $talks($a));
        $this->assertNotSame([], $talks($simple));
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

    /** The class's calendar for the days ahead: title => [position, first day, the day after the last]. */
    private function learning(SchoolClass $class): array
    {
        return DB::table('calendar_events')->where('classId', $class->id)->where('end', '>', now())->whereNotIn('title', ['Monthly Donation', 'Low spending activity', 'Spending budget activity'])
            ->get()->mapWithKeys(fn ($e) => [$e->title => [$e->position, substr($e->start, 0, 10), substr($e->end, 0, 10)]])->sortKeys()->all();
    }

    /** The Library and its modules come from the seeders, which the tests don't run. */
    private function modules(array $modules): void
    {
        foreach ($modules as $key => $title) {
            FinheroLibraryModule::firstOrCreate(['module_key' => $key], ['title' => $title, 'icon' => '📘', 'sort_order' => 1, 'lesson' => []]);
        }
    }

    /** "¿pusiste también los módulos que deberían hacer y las otras actividades de FinHero?" (Daniel, 2026-12-23) */
    public function test_each_month_also_gives_its_library_module_finhero_tasks_and_missions(): void
    {
        $this->modules(['task_5' => 'Introduction to Banking', 'task_1' => 'Introduction to Budget']);
        $class = $this->classAt();
        $student = $this->student($class);
        SpendingAutomation::turnOn($class, 1, Carbon::parse('2027-01-01'));

        // month 1: the fund and a transfer; the module is Optional
        Carbon::setTestNow('2027-01-01 00:05');
        $this->artisan('automation:apply')->assertSuccessful();
        $days = ['2027-01-01', '2027-02-01'];
        $this->assertSame(['Emergency Fund' => ['required', ...$days], 'Substitute Goods: My Shopping Basket' => ['optional', ...$days],
            'city-street' => ['optional', ...$days], 'easy-Pocket money for New York' => ['optional', ...$days], 'easy-Transfer money to a friend' => ['required', ...$days],
            'library-Introduction to Banking' => ['optional', ...$days], 'talk-account' => ['optional', ...$days]], $this->learning($class));
        $this->assertSame(['Transfer money to a friend'], EasyActivity::choiceOf($class->id, '2027-01')->pluck('title')->all());
        // on the student's board, and they can do it
        $this->actingAs($student)->get(route('education.educational_finance_department'))->assertOk()->assertSee('Introduction to Banking');
        $this->get(route('library.index'))->assertOk()->assertSee(__('finhero.library.for_you'));

        // done in January; what is over stays in January's calendar, for its fines and badges
        app(ActivityCompletionService::class)->complete($student->id, EasyActivity::where('title', 'Transfer money to a friend')->first()->key(), 'easy-Transfer money to a friend');
        Carbon::setTestNow('2027-02-01 00:05');
        $this->artisan('automation:apply')->assertSuccessful();
        $days = ['2027-02-01', '2027-03-01'];
        $february = $this->learning($class);
        $this->assertSame(['required', ...$days], $february['task-Classify Your Salary']);
        $this->assertSame(['required', ...$days], $february['library-Introduction to Budget']);
        $this->assertSame(['required', ...$days], $february['Needs, Wants & Savings Match']);
        $this->assertSame(['optional', ...$days], $february['easy-Transfer money to a friend']);
        $this->assertArrayNotHasKey('Emergency Fund', $february);
        $this->assertSame(2, DB::table('calendar_events')->where('classId', $class->id)->where('title', 'easy-Transfer money to a friend')->count());
        $this->assertSame(['2027-01'], Missions::doneMonths($student->id));
        $this->assertSame(['required', '2027-02-01', '2027-02-28', (string) $class->id], array_values(array_map('strval', (array) DB::table('finhero_activity_registry')
            ->where('type', 'task')->where('activity_key', 'task_1')->first(['position', 'start_date', 'end_date', 'cid']))));
        $this->get(route('task.page', ['task' => 'task-1']))->assertOk();
        // once a class, however many months it comes back
        $this->assertSame(1, DB::table('mba_position')->where('cid', $class->id)->where('activity_key', 'substitute_goods')->count());
    }

    public function test_an_admin_changes_the_other_activities_of_a_month(): void
    {
        $this->modules(['task_5' => 'Introduction to Banking']);
        $class = $this->classAt();
        $rookie = $class->grade->grade_level_id;
        $this->actingAs($this->admin())->post(route('admin.spending.automation.store'), ['cid' => $class->id, 'plan' => 1, 'course' => 'first', 'first' => '2026-12'])->assertSessionHas('success');
        $friend = EasyActivity::where('title', 'Transfer money to a friend')->first()->key();
        $this->get(route('admin.spending.automation', ['level' => $rookie]))->assertOk()
            ->assertSee('name="months[2026-12][others][' . $friend . ']" value="required"', false)
            ->assertSee('Other activities you gave by hand stay')->assertSee('Read your bank statement')->assertSee('The other activities of each month');

        // two days later: the transfer is Optional, the module goes, a PISA task comes; an unknown one doesn't
        Carbon::setTestNow('2026-12-24 10:00');
        $npo = ClassSpendingMonth::where('month', '2026-12')->value('npo_id');
        $this->put(route('admin.spending.automation.update', $class), ['months' => ['2026-12' => ['activity_id' => '', 'spending4' => 'high', 'npo_id' => $npo, 'others' => [
            'none' => '', 'emeaccount' => 'required', $friend => 'optional', 'task:task_24' => 'required', 'task:task_99' => 'required']]]])->assertSessionHas('success');
        $this->assertSame(['Emergency Fund' => ['required', '2026-12-22', '2027-01-01'], 'easy-Transfer money to a friend' => ['optional', '2026-12-22', '2027-01-01'],
            'task-Read your bank statement' => ['required', '2026-12-24', '2027-01-01']], $this->learning($class));
        $this->assertSame(0, DB::table('finhero_activity_registry')->where('type', 'library')->count());
        $this->assertEquals(['emeaccount' => 'required', $friend => 'optional', 'task:task_24' => 'required'], ClassSpendingMonth::where('month', '2026-12')->first()->others);

        // another plan this month takes the place of the first one's
        $this->post(route('admin.spending.automation.store'), ['cid' => $class->id, 'plan' => 2, 'course' => 'first', 'first' => '2026-12'])->assertSessionHas('success');
        $this->assertArrayNotHasKey('task-Read your bank statement', $this->learning($class));
        $this->assertSame('required', $this->learning($class)['easy-Transfer money to a friend'][0]);

        // nothing at all
        $this->put(route('admin.spending.automation.update', $class), ['months' => ['2026-12' => ['spending4' => 'high', 'npo_id' => $npo, 'others' => ['none' => '']]]])->assertSessionHas('success');
        $this->assertSame([], $this->learning($class));
    }

    /** What the class or its grade has by hand stays: the automation doesn't give it twice. */
    public function test_what_the_whole_grade_has_already_is_not_given_twice(): void
    {
        $class = $this->classAt();
        $row = ['type' => 'task', 'activity_key' => 'task_1', 'activity_name' => 'Classify Your Salary', 'sid' => 1, 'position' => 'optional', 'is_active' => 1];
        DB::table('finhero_activity_registry')->insert($row + ['grade_id' => $class->grade_id, 'start_date' => '2027-02-01', 'end_date' => '2027-02-28']);
        SpendingAutomation::turnOn($class, 1, Carbon::parse('2027-01-01'));
        Carbon::setTestNow('2027-02-01 00:05');
        $this->assertCount(1, SpendingAutomation::applyDue());
        $this->assertSame(1, DB::table('finhero_activity_registry')->where('activity_key', 'task_1')->where('type', 'task')->count());
    }

    /** Every activity of the plan exists: its tasks, modules and missions, for both levels, and fits in 30 minutes. */
    public function test_the_months_of_both_levels(): void
    {
        foreach ([1 => 'Junior', 2 => 'Rookie'] as $order => $level) {
            $all = AutomationActivities::flat(AutomationActivities::catalogue($order, GradeLevel::where('name', $level)->value('id')));
            for ($n = 1; $n <= 10; $n++) {
                $others = AutomationActivities::month($order, $n);
                $this->assertContains('required', $others, "$level, month $n");
                $this->assertGreaterThanOrEqual(3, count(array_keys($others, 'optional', true)), "$level, month $n");
                $this->assertCount(count(array_filter(array_keys($others), fn ($code) => !str_starts_with($code, 'library:'))),
                    AutomationActivities::ids(array_filter($others, fn ($code) => !str_starts_with($code, 'library:'), ARRAY_FILTER_USE_KEY)));
                foreach (array_keys($others) as $code) {
                    if (str_starts_with($code, 'task:')) {
                        $this->assertArrayHasKey($code, $all, "$level, month $n");
                    }
                }
                $this->assertLessThanOrEqual(30, AutomationActivities::minutes($all, $others, in_array($n, [2, 4]), $n === 1), "$level, month $n");
            }
            $this->assertSame([], AutomationActivities::month($order, 11));
        }
        $this->assertSame([], AutomationActivities::month(3, 1));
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
