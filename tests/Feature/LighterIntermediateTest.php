<?php

namespace Tests\Feature;

use App\Models\BankAccount;
use App\Models\Emergency;
use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\Mailbox;
use App\Models\SchoolClass;
use App\Models\User;
use App\Models\WantsPlan;
use App\Services\CreditCardService;
use App\Services\EmergencyService;
use App\Services\InsuranceService;
use App\Services\LedgerService;
use App\Services\LoanService;
use App\Services\PriceRise;
use App\Services\SavingsLedger;
use App\Services\WantsPlanService;
use App\Services\ZedDirecto;
use App\Support\FinheroTaskCatalog;
use App\Support\Level;
use App\Support\LevelFeatures;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The lighter Intermediate (Daniel, 2026-11-09: "no quiero que el alumno entre
 * en la vida real de forma tan pesada"; the table he confirmed): the loan
 * requests, the credit card, Zed Directo's deposit and choosing the health
 * plan start in the Advance (App\Support\LevelFeatures, switchable per level);
 * a simple 6-month loan pays an emergency or a fraud; two emergencies a year;
 * one or two FinHero tasks a theme; Spending 4 13 % for the youth tax.
 */
class LighterIntermediateTest extends TestCase
{
    use RefreshDatabase;

    private function setDay(string $date): void
    {
        Carbon::setTestNow(Carbon::parse($date . ' 10:00:00', 'Europe/Berlin'));
        Level::flush();
        LevelFeatures::flush();
        PriceRise::flush();
        ZedDirecto::flush();
    }

    private function student(string $level = 'Intermediate', float $fund = 0): User
    {
        $grade = Grade::create(['sid' => '1', 'name' => 'Grade ' . uniqid(), 'grade_level_id' => GradeLevel::where('name', $level)->value('id')]);
        $class = SchoolClass::create(['sid' => '1', 'name' => 'Class ' . uniqid(), 'grade_id' => $grade->id]);
        $class->forceFill(['intermediate_started_on' => '2026-04-01'])->save();
        $user = User::factory()->create(['role' => 4, 'sid' => '1', 'grade' => $class->id, 'created_at' => Carbon::parse('2026-03-01')]);
        $account = BankAccount::create(['student_id' => $user->id, 'sid' => '1', 'student_name' => $user->name, 'student_email' => $user->email, 'card_pin' => '1234']);
        // the bank's Overview, not the sign-up steps
        $account->forceFill(['primary_savings_account_amount' => 100])->save();
        \App\Models\AutoDebitRequest::create(['user_id' => $user->id, 'sid' => 1, 'type' => 'Rent']);
        if ($fund > 0) {
            $account->forceFill(['is_open_emergency_account' => 1])->save();
            SavingsLedger::post($account, 'emergency', 'credit', 'Transfer', $fund, 'Emergency Fund', null, Carbon::parse('2026-03-15'));
        }
        LedgerService::post($user->id, 'credit', 'Income', 3952.40, 'Monthly Salary Credit', ['sid' => '1', 'bank_account_id' => $account->id, 'transaction_date' => now()->startOfMonth()->addDays(5)]);

        return $user;
    }

    public function test_the_features_by_level_and_switching_them(): void
    {
        $intermediate = GradeLevel::where('name', 'Intermediate')->first();
        $advance = GradeLevel::where('name', 'Advance')->first();
        $this->assertSame(['loan_requests' => false, 'credit_card' => false, 'zd_deposit' => false, 'insurance_choice' => false, 'youth_tax' => true, 'investments' => true],
            LevelFeatures::forLevel($intermediate));
        $this->assertSame(['loan_requests' => true, 'credit_card' => true, 'zd_deposit' => true, 'insurance_choice' => true, 'youth_tax' => false, 'investments' => true],
            LevelFeatures::forLevel($advance));

        // only what differs from the default is kept; a Super Admin switches it on again
        $admin = User::factory()->create(['role' => 1]);
        $this->actingAs($admin)->get(route('admin.level-features.index', ['level' => $intermediate->id]))->assertOk()->assertSee('Level features');
        $this->actingAs($admin)->post(route('admin.level-features.update'), ['on' => ['credit_card', 'youth_tax', 'investments']])->assertRedirect();
        LevelFeatures::flush();
        $this->assertSame(['credit_card' => true], json_decode($intermediate->fresh()->features, true));
        $this->assertTrue(LevelFeatures::forLevel($intermediate->fresh())['credit_card']);
    }

    public function test_the_intermediate_borrows_only_to_pay_an_emergency(): void
    {
        $this->setDay('2026-06-10');
        $student = $this->student();
        $this->assertFalse(LoanService::requests($student));
        $this->assertFalse(LoanService::tab($student));
        $this->actingAs($student)->get(route('bank.loans'))->assertNotFound();
        $this->actingAs($student)->post(route('bank.loans.store'), ['amount' => 1000, 'months' => 6, 'accept' => 1])->assertNotFound();

        // the emergency: the fund (and the rest from the account), the account, one simple loan of 6 months
        $emergency = Emergency::create(['user_id' => $student->id, 'number' => 1, 'month_in_level' => 3, 'kind' => 'trip', 'cost' => 600,
            'amount' => 600, 'arrived_at' => now(), 'due_on' => now()->addDays(29)]);
        $this->assertSame(['current', 'loan_6'], array_keys(EmergencyService::options($emergency, $student)));
        $this->assertNull(EmergencyService::pay($student, $emergency, 'loan_6'));

        // then the tab, with the loan and no request form
        $this->assertTrue(LoanService::tab($student));
        $this->actingAs($student)->get(route('bank.loans'))->assertOk()
            ->assertSee(__('loans.simple_title'))->assertDontSee(__('loans.ask'));

        // the Advance asks the bank, and has both terms to pay an emergency
        $advanced = $this->student('Advance');
        $this->assertTrue(LoanService::requests($advanced));
        $this->assertSame([6, 12], EmergencyService::loanTerms($advanced));
    }

    public function test_without_the_money_the_simple_loan_pays_the_emergency(): void
    {
        // 2026-11-15: "i thought Intermediate also have a credit option or loan, in case they need it if they
        // can not pay de emergency activity" - it has: the simple loan, the only way when the money isn't there
        $this->setDay('2026-06-10');
        $student = $this->student();
        LedgerService::post($student->id, 'debit', 'Needs', 3900, 'Rent', ['sid' => '1', 'bank_account_id' => BankAccount::where('student_id', $student->id)->value('id')]);
        $emergency = Emergency::create(['user_id' => $student->id, 'number' => 1, 'month_in_level' => 3, 'kind' => 'trip', 'cost' => 600,
            'amount' => 600, 'arrived_at' => now(), 'due_on' => now()->addDays(29)]);

        $this->assertSame(['loan_6'], array_keys(EmergencyService::options($emergency, $student)));
        $this->actingAs($student)->get(route('emergency.show'))->assertOk()
            ->assertSee(__('emergency.opt_loan', ['amount' => zeds(600), 'months' => 6]))
            ->assertDontSee(__('emergency.no_way'));
    }

    public function test_two_emergencies_a_year_away_from_the_frauds(): void
    {
        $settings = EmergencyService::settings(GradeLevel::where('name', 'Intermediate')->value('id'));
        $this->assertSame([[3, 6], [5, 8], 4, 7], [$settings['A'], $settings['B'], $settings['call'], $settings['email']]);
    }

    public function test_no_credit_card_and_no_deposit_in_the_intermediate(): void
    {
        $this->setDay('2026-06-10');
        $student = $this->student();
        $this->assertFalse(CreditCardService::offered($student));
        $this->assertSame('card_not_offered', CreditCardService::refusal($student));
        $this->actingAs($student)->get(route('bank.card'))->assertNotFound();
        $this->actingAs($student)->get(route('bank.index'))->assertOk()->assertSee(__('bank_ui.tab_overview'))->assertDontSee(__('bank_ui.tab_card'));

        // Zed Directo, month 3: the savings account only
        $this->assertTrue(ZedDirecto::open($student));
        $this->assertFalse(ZedDirecto::deposits($student));
        $this->assertSame('zd_not_open', app(ZedDirecto::class)->openDeposit($student, 500));
        $this->actingAs($student)->get(route('zeddirecto.index'))->assertOk()
            ->assertSee(__('zeddirecto.row_savings'))->assertDontSee(__('zeddirecto.deposit_title'));

        $advanced = $this->student('Advance');
        $this->assertTrue(CreditCardService::offered($advanced));
        $this->assertTrue(ZedDirecto::deposits($advanced));
    }

    public function test_the_city_hall_gives_the_basic_plan_from_the_first_month(): void
    {
        $this->setDay('2026-04-10');
        $student = $this->student();
        $this->assertFalse(InsuranceService::choosing($student));
        $this->assertTrue(InsuranceService::assignDefault($student));
        $policy = InsuranceService::current($student->id);
        $this->assertSame(['basic', true], [$policy->plan, (bool) $policy->auto]);
        $letter = Mailbox::where('student_id', $student->id)->where('template', 'insurance-default')->firstOrFail();
        $this->assertTrue($letter->template_data['simple']);
        $this->assertStringContainsString(e(__('mail.insurance-default.pays')), $letter->content);
        $this->assertStringNotContainsString(e(__('mail.insurance-default.next', ['task' => __('insurance.choose.title')])), $letter->content);
        $this->assertSame('insurance_given', InsuranceService::choose($student, 'complete'));
        $this->actingAs($student)->get(route('bank.index'))->assertOk()
            ->assertSee(__('insurance.card_terms_simple'))->assertDontSee(__('insurance.card_choose'));

        // the Advance chooses; whoever hasn't by the end of the first month gets Basic then
        $advanced = $this->student('Advance');
        $this->assertTrue(InsuranceService::choosing($advanced));
        $this->assertFalse(InsuranceService::assignDefault($advanced));
    }

    public function test_one_or_two_tasks_a_theme_and_the_rest_under_other_levels(): void
    {
        [$own, $others] = FinheroTaskCatalog::forLevel(Level::INTERMEDIATE);
        $this->assertSame(['task_1', 'task_2', 'task_5', 'task_18', 'task_9', 'task_11', 'task_7', 'task_17'], array_keys($own));
        $this->assertSame(['task_3', 'task_31', 'task_4', 'task_6', 'task_8', 'task_10', 'task_12', 'task_13', 'task_14', 'task_15', 'task_16'], array_keys($others));
        [$advanced] = FinheroTaskCatalog::forLevel(4);
        $this->assertArrayHasKey('task_16', $advanced);
        $this->assertSame('Your money grows', $own['task_17'][0]);
    }

    public function test_spending_four_makes_room_for_the_youth_tax(): void
    {
        $this->assertSame(0.13, WantsPlanService::MID_TOTAL);
        $costs = WantsPlan::where('kind', 'mid')->orderBy('cost')->pluck('cost')->map(fn ($c) => (float) $c)->all();
        $this->assertSame([330.0, 480.0], [$costs[0], end($costs)]);
        foreach (WantsPlan::where('kind', 'mid')->get() as $plan) {
            preg_match_all('/\(Ƶ (\d+)\)/u', $plan->description, $m);
            $this->assertSame((float) $plan->cost, (float) array_sum($m[1]), $plan->name);
        }
    }
}
