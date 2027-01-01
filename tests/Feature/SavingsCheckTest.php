<?php

namespace Tests\Feature;

use App\Models\BankAccount;
use App\Models\CitySalary;
use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\SavingsTransaction;
use App\Models\SchoolClass;
use App\Models\Transaction1;
use App\Models\User;
use App\Services\SaverService;
use App\Support\Hybrid;
use App\Support\Icon;
use App\Support\Level;
use App\Support\SavingsCheck;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Whether an Intermediate saves, and how much, without the 50/30/20 (Daniel, 2026-12-29): month by month in the bank, in
 * "How much have I saved?" with a question that is another one each month, and on the tutor's pages, with nobody filling in anything.
 */
class SavingsCheckTest extends TestCase
{
    use RefreshDatabase;

    private const SALARY = 3950.0;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow(Carbon::create(2026, 12, 4, 10, 0, 0, 'Europe/Berlin')); // before payday: opening the bank pays no salary
        Level::flush();
        Hybrid::enable(false);
    }

    private function classAt(string $level = 'Intermediate', array $language = []): SchoolClass
    {
        $grade = Grade::create(['sid' => '1', 'name' => $level . uniqid(), 'grade_level_id' => GradeLevel::where('name', $level)->value('id')]);

        return SchoolClass::create(['sid' => '1', 'name' => 'Class ' . uniqid(), 'grade_id' => $grade->id] + $language);
    }

    /** A student whose bank opened in $opened, with what went to their savings each month ("2026-10" => 300, or a list). */
    private function student(SchoolClass $class, string $opened = '2026-08-15', array $saved = [], array $account = []): User
    {
        $user = User::factory()->create(['role' => 4, 'sid' => '1', 'grade' => $class->id, 'created_at' => $opened]);
        $bank = BankAccount::create(['student_id' => $user->id, 'sid' => '1', 'student_name' => $user->name, 'student_email' => $user->email, 'card_pin' => '1234']);
        $bank->forceFill(['is_open_emergency_account' => 1, 'primary_savings_account_amount' => 100, 'created_at' => $opened] + $account)->save();
        \App\Models\AutoDebitRequest::create(['user_id' => $user->id, 'sid' => 1, 'type' => 'Rent']);
        foreach ($saved as $month => $amounts) {
            foreach ((array) $amounts as $amount) {
                $this->line($user, $bank, "$month-02", $amount);
            }
        }

        return $user;
    }

    private function line(User $user, BankAccount $bank, string $date, float $amount, string $category = 'Monthly transfer', string $account = 'emergency'): void
    {
        SavingsTransaction::create(['user_id' => $user->id, 'bank_account_id' => $bank->id, 'account' => $account, 'type' => $amount < 0 ? 'debit' : 'credit',
            'category' => $category, 'amount' => abs($amount), 'balance' => 0, 'description' => $category, 'transaction_date' => $date]);
    }

    public function test_the_months_of_a_student_with_the_empty_ones_and_the_ones_that_go_down(): void
    {
        $user = $this->student($this->classAt(), '2026-08-15', ['2026-08' => 790.48, '2026-10' => [200, -500], '2026-12' => 395.24]);
        $this->line($user, BankAccount::where('student_id', $user->id)->first(), '2026-11-30', 12.5, 'Interest'); // interest isn't saving

        $months = SaverService::history([$user->id])[$user->id];

        $this->assertSame(['2026-08', '2026-09', '2026-10', '2026-11', '2026-12'], array_map(fn ($one) => $one['month']->format('Y-m'), $months));
        $this->assertSame([790.48, 0.0, -300.0, 0.0, 395.24], array_column($months, 'amount'));
        $this->assertSame([20.0, 0.0, -7.6, 0.0, 10.0], array_column($months, 'percent'));
        $this->assertSame(SaverService::savedThisMonth($user->id), ['amount' => end($months)['amount'], 'percent' => end($months)['percent']]);
    }

    public function test_a_year_at_most_and_nothing_without_a_bank_account(): void
    {
        $class = $this->classAt();
        $old = $this->student($class, '2025-01-10', ['2025-02' => 500, '2026-01' => 300]);
        $none = User::factory()->create(['role' => 4, 'sid' => '1', 'grade' => $class->id]);

        $history = SaverService::history([$old->id, $none->id]);

        $this->assertCount(12, $history[$old->id]);
        $this->assertSame(['2026-01', 300.0], [$history[$old->id][0]['month']->format('Y-m'), $history[$old->id][0]['amount']]);
        $this->assertSame([], $history[$none->id]);
    }

    public function test_a_whole_class_takes_as_many_queries_as_one_student(): void
    {
        $class = $this->classAt();
        $ids = collect(range(1, 5))->map(fn () => $this->student($class, '2026-09-01', ['2026-10' => 100])->id);
        CitySalary::steps(); // the city's salaries are read once
        DB::enableQueryLog();

        $this->assertCount(1, SaverService::history($ids->take(1)));
        $one = count(DB::getQueryLog());
        $this->assertCount(5, SaverService::history($ids));

        $this->assertSame(2 * $one, count(DB::getQueryLog()));
    }

    public function test_the_whole_months_without_saving_that_a_tutor_is_told(): void
    {
        $months = fn (array $amounts) => array_map(fn ($amount) => ['amount' => $amount], $amounts);

        $this->assertSame(0, SaverService::idle([]));
        $this->assertSame(0, SaverService::idle($months([0])));             // the first month isn't over
        $this->assertSame(0, SaverService::idle($months([0, 0, 200, 0])));  // this one neither
        $this->assertSame(1, SaverService::idle($months([200, 0, 0])));
        $this->assertSame(2, SaverService::idle($months([200, 0, -50, 0])));
        $this->assertSame(3, SaverService::idle($months([0, 0, 0, 90])));   // saving again now: the tutor still sees how long it took
    }

    /** Every question in every language and in a hybrid class: three options, the right one, and no text missing. */
    public function test_the_ten_questions_in_every_language(): void
    {
        $user = $this->student($this->classAt(), '2026-08-15', ['2026-11' => 592.86, '2026-12' => 592.86], ['emergency_fund_account_amount' => 1000]);
        $account = BankAccount::where('student_id', $user->id)->first();
        $months = SaverService::history([$user->id])[$user->id];
        $this->assertCount(10, SavingsCheck::QUESTIONS);

        foreach ([['en'], ['es'], ['fr'], ['de'], ['es', true], ['fr', true], ['de', true]] as $class) {
            [$locale, $hybrid] = $class + [1 => false];
            app()->setLocale($locale);
            Hybrid::enable($hybrid);
            foreach (SavingsCheck::QUESTIONS as $key => $picture) {
                $this->assertNotNull(Icon::url($picture), $picture);
                $ask = SavingsCheck::ask($key, $user, $account, $months);

                $this->assertCount(3, array_unique($ask['options']), "$locale $key");
                $this->assertArrayHasKey($ask['right'], $ask['options']);
                $said = implode(' | ', [$ask['q'], $ask['a'], $ask['then'], $ask['chart'], ...$ask['options'], ...$ask['legend'], ...array_column($ask['rows'], 'name'), ...array_column($ask['rows'], 'says')]);
                $this->assertDoesNotMatchRegularExpression('/savings_check\.|bank_ui\.|:[a-z]/i', strip_tags($said), "$locale $key");
                foreach ($ask['rows'] as $row) {
                    $size = array_sum(array_column($row['parts'], 0));
                    $this->assertTrue($size > 0 && $size <= 100.2, "$locale $key $size");
                }
            }
        }
        Hybrid::enable(false);
    }

    /** What each answer says, worked out here on its own. */
    public function test_the_answers_are_right(): void
    {
        $user = $this->student($this->classAt(), '2026-08-15', ['2026-12' => 592.86], ['emergency_fund_account_amount' => 1000]);
        $account = BankAccount::where('student_id', $user->id)->first();
        $months = SaverService::history([$user->id])[$user->id];
        $ask = fn ($key, $months = null) => SavingsCheck::ask($key, $user, $account, $months ?? SaverService::history([$user->id])[$user->id]);
        $right = fn ($one) => strip_tags($one['options'][$one['right']]);

        $this->assertSame('Sweden', $right($ask('families')));
        $this->assertSame('29', $right($ask('surprise')));
        $this->assertStringContainsString('3 surprises', strip_tags($ask('surprise')['then'])); // Ƶ 1,000 pays three of Ƶ 300
        $this->assertStringContainsString('1,095', $right($ask('small')));                      // Ƶ 3 a day
        $this->assertStringContainsString('13.6', $right($ask('first')));
        $this->assertStringContainsString('74', $right($ask('prices')));                        // 100 / 1.03^10
        $this->assertSame('Nia', $right($ask('early')));                                        // 100 a month, 10 years, then 30 years growing
        $nia = 100 * (((1 + .07 / 12) ** 120 - 1) / (.07 / 12)) * (1 + .07 / 12) ** 360;
        $leo = 100 * (((1 + .07 / 12) ** 360 - 1) / (.07 / 12));
        $this->assertGreaterThan($leo, $nia);

        // the thing they could be saving for: the months are enough, and one fewer isn't
        foreach ([592.86, 120, 395.24, 1900, 0, -300] as $saved) {
            $one = $ask('goal', [['month' => now(), 'amount' => $saved, 'percent' => 0]]);
            preg_match_all('/Ƶ\s?([\d,.]+)/u', strip_tags($one['q']), $money);
            [$price, $monthly] = array_map(fn ($amount) => (float) str_replace(',', '', $amount), $money[1]);
            $n = (int) $right($one);
            $this->assertGreaterThanOrEqual($price, $n * $monthly, "$saved: $n months of $monthly for $price");
            $this->assertLessThan($price, ($n - 1) * $monthly, "$saved: $n months of $monthly for $price");
        }
    }

    public function test_a_hybrid_class_is_told_and_not_explained(): void
    {
        $user = $this->student($this->classAt('Intermediate', ['language_mode' => 'locked', 'default_language' => 'es', 'language_level' => 'hybrid']), '2026-08-15', ['2026-12' => 400]);

        $this->actingAs($user)->get(route('task.page', ['task' => 'task-5']))->assertOk()
            ->assertSee('¿En qué país ahorran más las familias?')->assertSee(__('savings_check.ask.families.q', [], 'en'))
            ->assertDontSee(__('savings_check.ask.families.then', [], 'en'))->assertDontSee(__('savings_check.ask.families.then', [], 'es'));
    }

    public function test_another_question_each_month_and_the_same_one_all_month(): void
    {
        $user = $this->student($this->classAt());
        $id = 0;
        $done = function (string $date) use ($user, &$id) {
            DB::table('activity_completions')->insert(['student_id' => $user->id, 'activity_id' => ++$id, 'activity_type' => 'task_5', 'completed_at' => $date, 'created_at' => now(), 'updated_at' => now()]);
        };
        $keys = array_keys(SavingsCheck::QUESTIONS);

        $this->assertSame($keys[0], SavingsCheck::question($user));
        $done('2026-12-02 10:00:00');
        $this->assertSame($keys[0], SavingsCheck::question($user)); // opened again this month
        foreach (range(1, 10) as $i) {
            $done(Carbon::create(2026, 12, 3)->subMonthsNoOverflow($i)->format('Y-m-d H:i:s'));
        }
        $this->assertSame($keys[0], SavingsCheck::question($user)); // ten months later it starts again
        $done('2026-10-20 10:00:00');
        $this->assertSame($keys[1], SavingsCheck::question($user));
    }

    public function test_the_task_ends_with_the_share_the_student_chooses(): void
    {
        $user = $this->student($this->classAt(), '2026-08-15', ['2026-11' => 592.86], ['emergency_fund_percent' => 15]);
        $account = BankAccount::where('student_id', $user->id)->first();
        Transaction1::create(['user_id' => $user->id, 'sid' => '1', 'bank_account_id' => $account->id, 'transaction_date' => '2026-11-10', 'description' => 'Groceries', 'type' => 'debit', 'category' => 'Groceries', 'amount' => 2400, 'balance' => 100]);

        $check = SavingsCheck::of($user, $account);
        $this->assertSame(SaverService::OPTIONS, array_column($check['shares'], 'percent'));
        $twenty = collect($check['shares'])->firstWhere('percent', 20);
        $this->assertSame([zeds(round(self::SALARY * .8 - 2400, 2)), false], [$twenty['left'], $twenty['short']]);
        $this->assertTrue(collect($check['shares'])->firstWhere('percent', 50)['short']); // 1,976.20 doesn't reach the usual 2,400

        $this->actingAs($user)->get(route('task.page', ['task' => 'task-5']))->assertOk()
            ->assertSee(__('savings_check.share_q'))->assertSee(__('savings_check.free'))->assertSee(zeds(2400));
        $this->postJson(route('bank.fund_percent'), ['percent' => 20])->assertOk()->assertExactJson(['percent' => 20]);
        $this->assertSame(20, (int) BankAccount::where('student_id', $user->id)->value('emergency_fund_percent'));
        $this->postJson(route('bank.fund_percent'), ['percent' => 21])->assertStatus(422);
    }

    /** Opened from another level, or before the bank: the question and no share to choose. */
    public function test_whoever_has_no_share_to_choose_ends_with_the_question(): void
    {
        $rookie = $this->student($this->classAt('Rookie'), '2026-08-15', ['2026-11' => 790.48]);
        $new = User::factory()->create(['role' => 4, 'sid' => '1', 'grade' => $this->classAt()->id]);

        foreach ([$rookie, $new] as $user) {
            $account = BankAccount::where('student_id', $user->id)->first();
            $this->assertSame([], SavingsCheck::of($user, $account)['shares']);
        }
        $this->actingAs($rookie)->get(route('task.page', ['task' => 'task-5']))->assertOk()
            ->assertSee(__('savings_check.ask.families.q'))->assertDontSee(__('savings_check.share_q'))->assertDontSee(__('savings_check.free'));
    }

    public function test_the_bank_shows_every_month_and_the_students_own_share(): void
    {
        $user = $this->student($this->classAt(), '2026-10-15', ['2026-10' => 790.48, '2026-11' => -200], ['emergency_fund_percent' => 35]);

        $this->actingAs($user)->get(route('bank.index'))->assertOk()->assertSee(__('bank_ui.saver_title'))
            ->assertSee(__('bank_ui.saver_month', ['month' => 'October 2026', 'amount' => \App\Support\Money::short(790.48), 'percent' => '20%']))
            ->assertSee('−5.1%')
            ->assertSee(__('bank_ui.emergency_hint', ['share' => '35%']));

        BankAccount::where('student_id', $user->id)->update(['emergency_fund_percent' => 0]);
        $this->get(route('bank.index'))->assertOk()->assertSee(__('bank_ui.emergency_hint_none'));
    }

    public function test_the_tutor_sees_who_saves_and_who_has_stopped(): void
    {
        $class = $this->classAt();
        $rookies = $this->classAt('Rookie');
        $tutor = User::factory()->create(['role' => 3, 'sid' => '1']);
        DB::table('class_tutor')->insert([['class_id' => $class->id, 'user_id' => $tutor->id], ['class_id' => $rookies->id, 'user_id' => $tutor->id]]);
        $saver = $this->student($class, '2026-08-15', ['2026-10' => 790.48, '2026-11' => 790.48, '2026-12' => 395.24], ['emergency_fund_percent' => 10]);
        $stopped = $this->student($class, '2026-08-15', ['2026-08' => 790.48]);
        $rookie = $this->student($rookies, '2026-08-15', ['2026-08' => 790.48]);

        $list = $this->actingAs($tutor)->get('/admin/my-students')->assertOk()
            ->assertSee('October 20%, November 20%, December 10%')->assertSee('nothing for 3 months')->getContent();
        $this->assertSame(1, substr_count($list, '<th>Saved</th>'));               // the Intermediate class only
        $this->assertSame(1, substr_count($list, 'nothing for'));                  // neither the one who saves nor the Rookie

        $this->get('/admin/my-students/' . $saver->id)->assertOk()->assertSee('Savings, month by month')
            ->assertSee('10% of the salary, on payday')->assertDontSee('Nothing put aside for');
        $this->get('/admin/my-students/' . $stopped->id)->assertOk()->assertSee('Nothing put aside for 3 months');
        $this->get('/admin/my-students/' . $rookie->id)->assertOk()->assertDontSee('Savings, month by month');
    }
}
