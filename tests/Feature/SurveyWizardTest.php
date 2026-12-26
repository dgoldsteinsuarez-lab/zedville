<?php

namespace Tests\Feature;

use App\Models\BankAccount;
use App\Models\ConsumerSurvey;
use App\Models\Transaction1;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The Consumer Profile survey as "Your first month in Zedville" (Daniel,
 * 2026-10-23): Need/Want split and a consumer type at the end.
 */
class SurveyWizardTest extends TestCase
{
    use RefreshDatabase;

    private function student(): User
    {
        $student = User::factory()->create(['role' => 4, 'sid' => '1']);
        $account = BankAccount::create([
            'student_id' => $student->id, 'sid' => '1', 'student_name' => $student->name, 'student_email' => $student->email,
            'card_pin' => '1234', 'is_open_emergency_account' => 0, 'is_open_money_market_account' => 0,
        ]);
        Transaction1::create([
            'user_id' => $student->id, 'sid' => '1', 'bank_account_id' => $account->id, 'transaction_date' => now(),
            'description' => 'Monthly Salary', 'type' => 'credit', 'category' => 'Income', 'amount' => 3952.40, 'balance' => 3952.40,
        ]);

        return $student;
    }

    public function test_the_consumer_type_follows_needs_and_wants(): void
    {
        // basket, lunch, transport, activities, eating out
        $this->assertSame('cruiser', ConsumerSurvey::profileType(150, 25, 240, 0, 0));
        $this->assertSame('foodie', ConsumerSurvey::profileType(130, 25, 80, 50, 80));
        $this->assertSame('explorer', ConsumerSurvey::profileType(130, 25, 80, 155, 50));
        $this->assertSame('saver', ConsumerSurvey::profileType(150, 20, 0, 0, 0));
        $this->assertSame('balanced', ConsumerSurvey::profileType(150, 25, 80, 50, 0));

        // a taxi: what the bus costs is a need, the rest is comfort
        $this->assertSame(['needs' => 255.0, 'wants' => 210.0, 'total' => 465.0], ConsumerSurvey::needsWants(150, 25, 240, 50, 0));
    }

    /** Daniel, 2026-12-25: "Is the consumer profile accurate? SO much in Wants?" - it left the bills out. */
    public function test_the_profile_shows_the_whole_month_against_the_salary(): void
    {
        $student = $this->student();
        $survey = ConsumerSurvey::create(['user_id' => $student->id, 'sid' => '1', 'diet' => 'vegetarian', 'groceries' => [['id' => 1, 'name' => 'Rice', 'total_price' => 122.95]],
            'basket_cost' => 122.95, 'lunch' => 120, 'transport' => 240, 'activities' => 140, 'restaurants' => 140, 'total_cost' => 762.95, 'survey_month' => now()->format('M-Y')]);
        $month = $survey->month();

        // bills 1,720 + groceries + lunch + the bus; the taxi's comfort + activities + eating out
        $this->assertSame([2042.95, 440.0, 1469.45, 3952.40], [$month['needs'], $month['wants'], $month['left'], $month['salary']]);
        $this->assertSame(['needs' => 52, 'wants' => 11, 'left' => 37], $month['pct']);
        $this->assertSame([80.0, 160.0], [$month['rows'][3]['need'], $month['rows'][3]['want']]);

        $this->actingAs($student)->get(route('profile.edit'))->assertOk()
            ->assertSee('The City Cruiser')->assertSee(zeds(2042.95))
            ->assertSee('The bus costs ' . zeds(80) . '. The other ' . zeds(160) . ' is comfort.', false);
    }

    /** The bank says the same as the profile: the bus is a need, the taxi's comfort a want. */
    public function test_a_taxi_is_paid_as_a_need_and_a_want(): void
    {
        $student = $this->student();
        $this->actingAs($student)->postJson('/profile/storesurvey', [
            'diet' => 'vegan', 'groceries' => [], 'basketCost' => 0, 'lunch' => 0, 'transport' => 240, 'activities' => 0, 'restaurants' => 0, 'totalCost' => 240,
        ])->assertOk()->assertJsonPath('profile.type', 'cruiser')->assertJsonPath('profile.month.wants', 160);

        $paid = fn () => Transaction1::where('user_id', $student->id)->where('type', 'debit')->whereIn('description', ['Transportation', ConsumerSurvey::COMFORT])
            ->orderBy('id')->get()->map(fn ($line) => [$line->description, $line->category, (float) $line->amount])->all();
        $this->assertSame([['Transportation', 'Needs', 80.0], [ConsumerSurvey::COMFORT, 'Wants', 160.0]], $paid());
    }

    public function test_settings_shows_the_new_survey_and_no_longer_loads_surveys_js(): void
    {
        $this->actingAs($this->student())->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Your first month in Zedville')
            ->assertSee('Ms. Rodriguez')
            ->assertDontSee('asset/front/js/surveys.js', false);
    }

    public function test_saving_returns_the_consumer_type_and_settings_shows_it(): void
    {
        $student = $this->student();

        $this->actingAs($student)->postJson('/profile/storesurvey', [
            'diet' => 'vegan', 'groceries' => [['id' => 1, 'name' => 'Rice', 'unit_price' => 2, 'quantity' => 5, 'total_price' => 10]],
            'basketCost' => 10, 'lunch' => 20, 'transport' => 0, 'activities' => 0, 'restaurants' => 0, 'totalCost' => 30,
        ])->assertOk()
            ->assertJsonPath('profile.type', 'saver')
            ->assertJsonPath('profile.title', 'The Smart Saver 🐷')
            ->assertJsonPath('starts_next_month', false);

        $this->actingAs($student)->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('The Smart Saver')
            ->assertSee('Needs');
    }

    public function test_activation_uses_the_same_survey_with_a_quiet_skip(): void
    {
        // A student at activation step 5 (bank account, salary and auto-debit done).
        $student = $this->student();
        BankAccount::where('student_id', $student->id)->update(['primary_savings_account_amount' => 500]);
        \App\Models\AutoDebitRequest::create(['user_id' => $student->id, 'sid' => '1', 'type' => 'school']);

        $this->actingAs($student)->get(route('CitizenActivation.consumerProfile'))
            ->assertOk()
            ->assertSee('Your first month in Zedville')
            ->assertSee(route('CitizenActivation.consumerProfile.skip'), false)
            ->assertSee('activation-complete', false);   // where its last screen continues
    }
}
