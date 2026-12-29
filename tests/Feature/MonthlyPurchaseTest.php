<?php

namespace Tests\Feature;

use App\Models\BankAccount;
use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\SchoolClass;
use App\Models\Transfer;
use App\Models\User;
use App\Services\BankTransferService;
use App\Services\LearningActivities;
use App\Services\LedgerService;
use App\Services\MonthlyPurchase;
use App\Support\AutomationCourses;
use App\Support\Hybrid;
use App\Support\Learning;
use App\Support\Monthly;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * A treat every month (Daniel, 2026-12-29: «si ya hacen frecuentemente una compra, hacerla a partir de un mes recurrente para
 * añadir más actividades divertidas»): the student sets up a purchase that the bank repeats until the end of the school year.
 */
class MonthlyPurchaseTest extends TestCase
{
    use RefreshDatabase;

    private const LOCALES = ['en', 'es', 'fr', 'de'];

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2027-02-10 10:00');
        Hybrid::enable(false);
    }

    protected function tearDown(): void
    {
        app()->setLocale('en');
        Hybrid::enable(false);
        parent::tearDown();
    }

    /** A student of a school year from September to June, with money in the bank. */
    private function student(string $level = 'Junior', float $balance = 500, array $class = []): User
    {
        $grade = Grade::create(['sid' => '1', 'name' => $level . uniqid(), 'grade_level_id' => GradeLevel::where('name', $level)->value('id'), 'start_month' => 9, 'end_month' => 6]);
        $class = SchoolClass::create($class + ['sid' => '1', 'name' => 'C' . $grade->id, 'grade_id' => $grade->id]);
        $user = User::factory()->create(['role' => 4, 'sid' => '1', 'grade' => $class->id, 'created_at' => '2026-10-01']);
        $this->finishActivation($user);
        $account = BankAccount::firstOrCreate(['student_id' => $user->id], ['sid' => 1, 'student_name' => $user->name, 'student_email' => $user->email,
            'card_pin' => '1234', 'is_open_emergency_account' => 0, 'is_open_money_market_account' => 0]);
        LedgerService::post($user->id, 'credit', 'Income', $balance - LedgerService::lockedBalance($user->id), 'Opening balance', ['sid' => 1, 'bank_account_id' => $account->id]);

        return $user;
    }

    private function order(User $user, string $option)
    {
        return $this->actingAs($user)->postJson(route('holistonomy.order'), ['option' => $option]);
    }

    private function balance(User $user): float
    {
        return round(LedgerService::lockedBalance($user->id), 2);
    }

    public function test_the_first_payment_goes_out_at_once_and_the_bank_repeats_it_every_month(): void
    {
        $student = $this->student();
        $given = LearningActivities::give($student->gradeRelation, 'game-monthly', 'required', Carbon::parse('2027-02-01'), Carbon::parse('2027-02-28'));

        $this->order($student, 'pool')->assertOk()->assertJson(['done' => true, 'ok' => true]);
        $this->assertSame(460.0, $this->balance($student));
        $this->assertDatabaseHas('transactions1', ['user_id' => $student->id, 'category' => 'Wants', 'description' => 'Monthly purchase: Swimming pool']);
        $this->assertDatabaseHas('activity_completions', ['student_id' => $student->id, 'activity_id' => $given->id]);

        $order = MonthlyPurchase::active($student->id);
        $this->assertSame('2027-03-10', $order->next_run_at->toDateString());
        $bank = app(BankTransferService::class);
        $this->assertNull($bank->runScheduled($order->id, Carbon::parse('2027-03-09')), 'not before its day');
        $payments = 1;
        while ($order->refresh()->next_run_at) {
            $day = $order->next_run_at->copy();
            Carbon::setTestNow($day);
            $this->assertTrue($bank->runScheduled($order->id, $day)['ok']);
            $payments++;
        }
        Carbon::setTestNow('2027-02-10');
        $this->assertCount($payments, MonthlyPurchase::dates($student, today()), 'as many as the page said');
        $this->assertGreaterThan(1, $payments);
        $this->assertSame(500.0 - 40 * $payments, $this->balance($student));
        $this->assertNull(MonthlyPurchase::active($student->id), 'it ends with the school year');
    }

    public function test_without_money_it_is_set_up_all_the_same_and_the_bank_tries_the_next_month(): void
    {
        $student = $this->student('Rookie', 10);
        $this->order($student, 'cinema')->assertOk()->assertJson(['done' => true, 'ok' => false])->assertJsonPath('result', fn ($text) => str_contains($text, '10 March 2027') || str_contains($text, 'March 10, 2027'));
        $this->assertSame(10.0, $this->balance($student));
        $this->assertSame('2027-03-10', MonthlyPurchase::active($student->id)->next_run_at->toDateString());
    }

    public function test_it_can_be_changed_for_another_one_but_not_cancelled_and_there_is_never_a_second_one(): void
    {
        $student = $this->student();
        $this->order($student, 'guitar');
        $this->order($student, 'dance')->assertOk()->assertJson(['ok' => true]);
        $this->assertSame(1, Transfer::where('user_id', $student->id)->where('kind', MonthlyPurchase::KIND)->count());
        $order = MonthlyPurchase::active($student->id);
        $this->assertSame(['dance', 35.0], [$order->account_number, (float) $order->amount]);
        $this->assertSame(440.0, $this->balance($student), 'the change costs nothing until the next payment');

        $this->post(route('bank.transfer_cancel', $order))->assertRedirect(route('holistonomy.game', 'monthly'));
        $this->assertSame('scheduled', $order->refresh()->status);
        $this->get(route('bank.transfer'))->assertOk()->assertSee('Dance class')->assertSee(route('holistonomy.game', 'monthly'));
        $this->get(route('holistonomy.game', 'monthly'))->assertOk()->assertSee('You have this one now: Dance class.', false);
    }

    public function test_only_the_bank_makes_it_done_and_only_for_its_levels(): void
    {
        $student = $this->student();
        $this->actingAs($student)->postJson(route('holistonomy.piece', 'monthly'), ['piece' => 'end'])->assertStatus(422);
        $this->order($student, 'yacht')->assertStatus(422);
        $this->order($this->student('Intermediate'), 'pool')->assertForbidden();
        $this->assertSame(0, Transfer::where('kind', MonthlyPurchase::KIND)->count());
        $this->assertSame([1, 2], Learning::get('game-monthly')->levels);
    }

    public function test_without_an_account_the_bank_comes_first(): void
    {
        $student = $this->student();
        BankAccount::where('student_id', $student->id)->delete();
        $this->actingAs($student)->get(route('holistonomy.game', 'monthly'))->assertRedirect(route('bank.index'));
    }

    public function test_the_page_has_every_text_in_every_language(): void
    {
        $classes = [$this->student(), $this->student('Rookie', 500, ['default_language' => 'es', 'language_level' => 'beginner']), $this->student('Rookie', 500, ['default_language' => 'de', 'language_level' => 'hybrid'])];
        foreach ($classes as $student) {
            $page = $this->actingAs($student)->get(route('holistonomy.game', 'monthly'))->assertOk()->getContent();
            $this->assertStringNotContainsString('zvhy:', $page, 'a hybrid text left as a code');
            $this->assertDoesNotMatchRegularExpression('/>\s*(game_\w+|learning)\.[a-z_.]+\s*</', $page);
        }
        Hybrid::enable(false);
        foreach (self::LOCALES as $locale) {
            app()->setLocale($locale);
            $game = Monthly::all($classes[0]);
            foreach ($game['texts'] as $key => $text) {
                $this->assertDoesNotMatchRegularExpression('/game_monthly\.|(?<![\w:]):[a-z]{2,}/', $text, "$locale: $key");
            }
            $this->assertNotNull($game['pictures']['start']['src']);
            $this->assertNotContains(null, $game['icons'], $locale);
            foreach (MonthlyPurchase::OPTIONS as $option => [, , $name]) {
                $this->assertSame(__('game_monthly.options.' . $option), MonthlyPurchase::translated($name));
                $this->assertStringContainsString(__('game_monthly.options.' . $option), txn_text(MonthlyPurchase::LINE . $name), $locale);
            }
        }
    }

    public function test_the_automation_gives_it_in_the_sixth_month_of_a_first_year_instead_of_two_purchases(): void
    {
        $this->assertSame([2, 4], AutomationCourses::spendingIn(AutomationCourses::FIRST));
        foreach ([1, 2] as $level) {
            foreach (array_keys(AutomationCourses::VISITS) as $minutes) {
                foreach ([true, false] as $simple) {
                    $this->assertSame('required', AutomationCourses::month($level, AutomationCourses::FIRST, 6, $minutes, $simple)['learn:game-monthly']);
                }
            }
        }
    }
}
