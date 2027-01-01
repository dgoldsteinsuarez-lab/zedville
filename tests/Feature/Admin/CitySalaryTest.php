<?php

namespace Tests\Feature\Admin;

use App\Http\Controllers\BankController;
use App\Models\BankAccount;
use App\Models\CitySalary;
use App\Models\ConsumerSurvey;
use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\Mailbox;
use App\Models\SavingsTransaction;
use App\Models\SchoolClass;
use App\Models\SchoolDomain;
use App\Models\SchoolMonthSetting;
use App\Models\Transaction1;
use App\Models\User;
use App\Services\DonationService;
use App\Services\LedgerService;
use App\Services\MonthEndPenaltyService;
use App\Services\SaverService;
use App\Services\SpendingForecast;
use App\Services\StatementGenerator;
use App\Support\Hybrid;
use App\Support\Level;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The city's salary, changed by the Owner for every student of every school (Daniel, 2026-12-30: «yes, change the salary option»;
 * «all schools will be the same, so I am the only one changing things»): the page, what is paid on the 6th, the letter, and that
 * whatever is a share of the salary follows it.
 */
class CitySalaryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow(Carbon::create(2026, 12, 22, 10, 0, 0, 'Europe/Berlin'));
        Level::flush();
        Hybrid::enable(false);
    }

    private function owner(): User
    {
        return User::factory()->create(['role' => User::ROLE_OWNER, 'sid' => null]);
    }

    private function change(int|string|float $amount, string $from = '2027-01')
    {
        return $this->actingAs($this->owner())->post('/admin/salary', ['amount' => $amount, 'from' => $from]);
    }

    private function classAt(string $level = 'Rookie', array $language = []): SchoolClass
    {
        $grade = Grade::create(['sid' => '1', 'name' => $level . uniqid(), 'grade_level_id' => GradeLevel::where('name', $level)->value('id')]);

        return SchoolClass::create(['sid' => '1', 'name' => 'Class ' . uniqid(), 'grade_id' => $grade->id] + $language);
    }

    /** A student who has been paid until now, with nothing else in the bank. */
    private function student(?SchoolClass $class = null, array $account = [], int $role = 4): User
    {
        $user = User::factory()->create(['role' => $role, 'sid' => '1', 'grade' => ($class ?? $this->classAt())->id, 'created_at' => '2026-10-01']);
        $bank = BankAccount::create(['student_id' => $user->id, 'sid' => '1', 'student_name' => $user->name, 'student_email' => $user->email, 'card_pin' => '1234']);
        $bank->forceFill($account + ['created_at' => '2026-10-01', 'is_open_emergency_account' => 0])->save();
        $this->finishActivation($user);
        Transaction1::create(['user_id' => $user->id, 'sid' => '1', 'bank_account_id' => $bank->id, 'transaction_date' => '2026-12-06 08:00', 'type' => 'credit', 'category' => 'Income',
            'description' => 'Monthly Salary Credit - December 2026', 'amount' => 3950, 'balance' => 3950, 'is_penalty' => false]);

        return $user;
    }

    /** What a student has been paid as salary: 'December 2026' => 3950.0. */
    private function paid(User $user): array
    {
        return Transaction1::where('user_id', $user->id)->where('description', 'like', 'Monthly Salary Credit - %')->orderBy('id')->get()
            ->mapWithKeys(fn ($line) => [str_replace('Monthly Salary Credit - ', '', $line->description) => (float) $line->amount])->all();
    }

    private function spend(User $user, float $amount): void
    {
        LedgerService::post($user->id, 'debit', 'Groceries', $amount, 'The shopping', ['sid' => '1', 'bank_account_id' => BankAccount::where('student_id', $user->id)->value('id'), 'transaction_date' => now()]);
    }

    private function payday(string $day, User $user): void
    {
        Carbon::setTestNow(Carbon::parse("$day 09:00", 'Europe/Berlin'));
        app(BankController::class)->creditMonthlySalary($user->id);
    }

    public function test_only_the_owner_sees_the_page_and_changes_the_salary(): void
    {
        $school = SchoolDomain::create(['school_name' => 'First School', 'school_code' => 'Z1', 'school_domain' => 'first.test']);
        $others = [User::factory()->create(['role' => User::ROLE_SUPER_ADMIN, 'sid' => null, 'promised_at' => now()]),
            User::factory()->create(['role' => 2, 'sid' => $school->id]), User::factory()->create(['role' => 3, 'sid' => $school->id]), $this->student()];
        SchoolDomain::whereKey($school->id)->update(['super_admin_id' => $others[0]->id]);

        foreach ($others as $user) {
            foreach ([$this->actingAs($user)->get('/admin/salary'), $this->actingAs($user)->post('/admin/salary', ['amount' => 4200, 'from' => '2027-01'])] as $answer) {
                $this->assertContains($answer->status(), [302, 403], "role $user->role");
            }
        }
        $this->assertSame(0, CitySalary::count());

        $this->actingAs($this->owner())->get('/admin/salary')->assertOk()->assertSee('Monthly salary')->assertSee("Ƶ\u{00A0}3,950")->assertSee('January 2027')->assertDontSee('Take it back');
        // it is in the Owner's menu, and nobody else's
        $this->actingAs($this->owner())->get('/admin/dashboard')->assertSee('/admin/salary"', false);
        $this->actingAs($others[0])->get('/admin/dashboard')->assertDontSee('/admin/salary"', false);
    }

    public function test_a_new_salary_is_whole_in_steps_and_enough_to_live_on(): void
    {
        $least = CitySalary::least();
        // with it, the bills, the Emergency Fund's 20 % and the usual shopping can be paid; with a step less, they can't
        $pays = fn (int $salary) => SpendingForecast::fixed() + .2 * $salary <= $salary;
        $this->assertTrue($pays($least));
        $this->assertFalse($pays($least - CitySalary::STEP));

        foreach (['' => 'Enter an amount', '4010' => 'steps', '4000.5' => 'whole number', (string) ($least - 50) => 'at least', '10050' => 'at most', 'lots' => 'whole number', '3950' => 'already'] as $amount => $why) {
            $answer = $this->change((string) $amount);
            $answer->assertSessionHasErrors('amount');
            $this->assertStringContainsString($why, implode(' ', session('errors')->get('amount')), "«{$amount}»");
        }
        foreach (['2026-12' => 'paid already', '2028-06' => 'choose a later', 'soon' => 'choose'] as $from => $why) { // paid on the 6th; too far; not a month
            $this->change(4200, $from)->assertSessionHasErrors('from');
        }
        $this->assertSame(0, CitySalary::count());

        $this->change(4200)->assertSessionHasNoErrors()->assertRedirect('/admin/salary');
        $this->assertSame([3950.0, 4200.0, 4200.0], [CitySalary::of(), CitySalary::of(Carbon::create(2027, 1, 1)), CitySalary::of(Carbon::create(2027, 8, 31))]);
    }

    public function test_this_month_can_change_until_the_day_before_payday(): void
    {
        foreach (['2026-12-05 23:30' => 'December 2026', '2026-12-06 00:30' => 'January 2027', '2026-12-31 12:00' => 'January 2027'] as $now => $first) {
            Carbon::setTestNow(Carbon::parse($now, 'Europe/Berlin'));
            $page = $this->actingAs($this->owner())->get('/admin/salary')->assertOk();
            preg_match('/<select name="from".*?<option[^>]*>([^<]+)</s', $page->getContent(), $option);
            $this->assertSame($first, $option[1], $now);
            $this->assertSame(12, substr_count(explode('</select>', explode('<select name="from"', $page->getContent())[1])[0], '<option'));
        }
        // on the 3rd, the salary of this month
        Carbon::setTestNow(Carbon::create(2027, 2, 3, 12, 0, 0, 'Europe/Berlin'));
        $this->change(4300, '2027-02')->assertSessionHasNoErrors();
        $this->assertSame([3950.0, 4300.0], [CitySalary::of(Carbon::create(2027, 1, 20)), CitySalary::of()]);
    }

    public function test_the_table_says_what_a_student_would_spend_of_it_while_it_is_written(): void
    {
        $table = fn ($amount) => $this->actingAs($this->owner())->get('/admin/salary?amount=' . $amount, ['X-Requested-With' => 'XMLHttpRequest'])->assertOk()->assertDontSee('<form', false);

        $table(4100)->assertSee("With Ƶ\u{00A0}4,100")->assertSee('It fits.')->assertSee("Ƶ\u{00A0}820"); // 20 % for the Emergency Fund
        $table(CitySalary::least())->assertSee("It isn't enough.", false);
        $table(6000)->assertSee('A lot of money would be left over.');
        foreach (['', 'lots', 3950, 100, 99999] as $nothing) { // not a salary, or the one there is: only the table of now
            $table($nothing)->assertDontSee('With Ƶ', false)->assertDontSee('With Ƶ')->assertSee('Of the salary');
        }
        $this->assertSame(0, CitySalary::count());
        $this->assertSame(3950.0, CitySalary::of()); // it was only supposed
    }

    public function test_a_month_has_one_salary_and_only_one_that_nobody_has_been_paid_is_taken_back(): void
    {
        $this->change(4200);
        $this->change(4300); // changed my mind
        $this->change(4500, '2027-04');
        $this->assertSame([4300.0, 4500.0], CitySalary::steps()->pluck('amount')->all());
        // the salary of the month before, written again: there is nothing left to change that month
        $this->change(4600, '2027-06');
        $this->change(4500, '2027-06')->assertSessionHas('success', 'From June 2027, every student is paid Ƶ 4,500 a month.');
        $this->assertSame([4300.0, 4500.0], CitySalary::steps()->pluck('amount')->all());
        $this->actingAs($this->owner())->get('/admin/salary')->assertSee('From January 2027:')->assertSee('From April 2027:')->assertDontSee('The salaries until now');

        [$january, $april] = CitySalary::steps()->all();
        Carbon::setTestNow(Carbon::create(2027, 1, 6, 9, 0, 0, 'Europe/Berlin'));
        $this->actingAs($this->owner())->delete("/admin/salary/{$january->id}")->assertSessionHasErrors('amount');
        $this->actingAs($this->owner())->delete("/admin/salary/{$april->id}")->assertSessionHasNoErrors();
        $this->assertSame([4300.0], CitySalary::steps()->pluck('amount')->all());
        $this->assertSame(4300.0, CitySalary::of(Carbon::create(2027, 5, 1)));
        $this->actingAs($this->owner())->get('/admin/salary')->assertSee('The salaries until now')->assertSee('At the beginning:')->assertDontSee('Take it back');
    }

    public function test_payday_pays_the_new_salary_once_and_the_months_before_stay(): void
    {
        $user = $this->student(null, ['is_open_emergency_account' => 1]);
        $this->change(4200);

        $this->payday('2026-12-30', $user); // December has been paid
        $this->assertSame(['December 2026' => 3950.0], $this->paid($user));
        $this->payday('2027-01-05', $user);
        $this->payday('2027-01-06', $user);
        $this->payday('2027-01-07', $user);
        $this->payday('2027-02-06', $user);

        $this->assertSame(['December 2026' => 3950.0, 'January 2027' => 4200.0, 'February 2027' => 4200.0], $this->paid($user));
        $this->assertSame(4200.0, ConsumerSurvey::salaryFor($user->id));
        // 20 % of what was paid goes to the Emergency Fund
        $this->assertEquals([840.0, 840.0], SavingsTransaction::where('user_id', $user->id)->where('category', 'Monthly transfer')->orderBy('id')->pluck('amount')->map(fn ($n) => (float) $n)->all());
        // one letter, the day it changed
        $this->assertSame(1, Mailbox::where('student_id', $user->id)->where('template', 'new-salary')->count());
    }

    public function test_the_letter_says_it_in_the_readers_language(): void
    {
        $this->change(4200);
        $says = [
            'en' => ['Your salary has changed', 'From January on', "Ƶ\u{00A0}4,200", "Ƶ\u{00A0}3,950", "Ƶ\u{00A0}250 more", 'Before you get used to spending it'],
            'es' => ['Tu sueldo ha cambiado', 'enero', "4.200\u{00A0}Ƶ", "3.950\u{00A0}Ƶ", "250\u{00A0}Ƶ"],
            'fr' => ['Ton salaire a changé', 'janvier', "4\u{202F}200\u{00A0}Ƶ", "3\u{202F}950\u{00A0}Ƶ", "250\u{00A0}Ƶ"],
            'de' => ['Dein Gehalt hat sich geändert', 'Januar', "4.200\u{00A0}Ƶ", "3.950\u{00A0}Ƶ", "250\u{00A0}Ƶ"],
        ];
        foreach ($says as $language => $words) {
            $user = $this->student($this->classAt('Rookie', ['language_mode' => 'free', 'language' => $language]));
            $user->forceFill(['preferred_language' => $language])->save();
            Carbon::setTestNow(Carbon::create(2026, 12, 22, 10, 0, 0, 'Europe/Berlin'));
            $this->payday('2027-01-06', $user);
            $letter = Mailbox::where('student_id', $user->id)->where('template', 'new-salary')->sole();
            $page = $this->actingAs($user)->get(route('profile.showMail', base64_encode($letter->id)))->assertOk()->json('html');
            foreach ($words as $word) {
                $this->assertStringContainsString($word, $page);
            }
        }
    }

    public function test_a_lower_salary_says_how_much_less_and_a_hybrid_class_reads_only_the_facts(): void
    {
        $this->change(3600);
        $user = $this->student();
        $this->payday('2027-01-06', $user);
        $letter = Mailbox::where('student_id', $user->id)->where('template', 'new-salary')->sole();
        $this->assertStringContainsString("Ƶ\u{00A0}350 less every month", $letter->content);
        $this->assertStringContainsString('as many companies do', $letter->content);

        app()->setLocale('es');
        Hybrid::enable();
        $short = Hybrid::html(view('mailbox_templates.new-salary', $letter->template_data + ['user' => $user])->render());
        Hybrid::enable(false);
        foreach (['From January on', "Ƶ\u{00A0}3,600", "Ƶ\u{00A0}350 less every month", "350\u{00A0}Ƶ menos cada mes"] as $fact) { // each language writes the month and the money its own way
            $this->assertStringContainsString($fact, $short);
        }
        foreach (['as many companies do', 'muchas empresas', 'what you can cut', 'recortar'] as $why) {
            $this->assertStringNotContainsString($why, $short);
        }
    }

    public function test_no_letter_when_nothing_has_changed_nor_to_whoever_starts_with_it_nor_to_a_tutor(): void
    {
        $same = $this->student();
        $this->payday('2027-01-06', $same);
        $this->assertSame(['December 2026' => 3950.0, 'January 2027' => 3950.0], $this->paid($same));

        Carbon::setTestNow(Carbon::create(2027, 1, 10, 9, 0, 0, 'Europe/Berlin'));
        $this->change(4200, '2027-02');
        $tutor = $this->student(null, [], 3);
        // whoever opens the bank in February is paid it from the first day
        Carbon::setTestNow(Carbon::create(2027, 2, 10, 9, 0, 0, 'Europe/Berlin'));
        $new = User::factory()->create(['role' => 4, 'sid' => '1', 'grade' => $this->classAt()->id]);
        BankAccount::create(['student_id' => $new->id, 'sid' => '1', 'student_name' => $new->name, 'student_email' => $new->email, 'card_pin' => '1234']);
        app(StatementGenerator::class)->generateForUser($new->id);
        $this->assertSame(4200.0, ConsumerSurvey::salaryFor($new->id));
        foreach (['2027-02-10', '2027-03-06'] as $day) {
            $this->payday($day, $new);
            $this->payday($day, $tutor);
        }

        $this->assertSame(4200.0, $this->paid($tutor)['March 2027']);
        $this->assertSame(0, Mailbox::where('template', 'new-salary')->count());
    }

    public function test_whatever_is_a_share_of_the_salary_follows_it(): void
    {
        $user = $this->student();
        $this->assertSame([158.0, 237.0], DonationService::range());
        $spent = fn () => round(MonthEndPenaltyService::spentShare($user->id), 4);
        $this->spend($user, 1975);
        $this->assertSame(.5, $spent());

        $this->change(5000);
        $this->assertSame([158.0, 237.0], DonationService::range(), 'It is still December');

        Carbon::setTestNow(Carbon::create(2027, 1, 8, 9, 0, 0, 'Europe/Berlin'));
        $this->assertSame([200.0, 300.0], DonationService::range());
        $this->spend($user, 2500);
        $this->assertSame(.5, $spent());
        $this->assertSame(['fund' => 1000.0, 'salary' => 5000.0], array_intersect_key(SpendingForecast::basis(), ['fund' => 1, 'salary' => 1]));
    }

    public function test_what_was_saved_in_a_month_is_measured_with_the_salary_of_that_month(): void
    {
        $user = $this->student($this->classAt('Intermediate'), ['is_open_emergency_account' => 1, 'created_at' => '2026-12-01']);
        $this->change(5000);
        foreach (['2026-12-10' => 395, '2027-01-10' => 500] as $day => $amount) {
            SavingsTransaction::create(['user_id' => $user->id, 'bank_account_id' => BankAccount::where('student_id', $user->id)->value('id'), 'account' => 'emergency', 'type' => 'credit',
                'category' => 'Monthly transfer', 'amount' => $amount, 'balance' => 0, 'description' => 'Monthly transfer', 'transaction_date' => $day]);
        }
        Carbon::setTestNow(Carbon::create(2027, 1, 20, 9, 0, 0, 'Europe/Berlin'));

        $this->assertSame([10.0, 10.0], array_column(SaverService::history([$user->id])[$user->id], 'percent'));
        $this->assertSame(10.0, (float) SaverService::savedThisMonth($user->id)['percent']);
    }

    public function test_the_automation_counts_each_month_with_its_own_salary(): void
    {
        SchoolMonthSetting::create(['school_id' => 1, 'start_month' => 10]);
        $class = $this->classAt();
        $this->student($class);
        $this->actingAs($this->owner())->post(route('admin.spending.automation.store'), ['cid' => $class->id, 'plan' => 1, 'first' => '2027-01'])->assertSessionHas('success');
        $rows = function () use ($class) {
            $page = $this->actingAs($this->owner())->get(route('admin.spending.automation', ['level' => GradeLevel::where('name', 'Rookie')->value('id'), 'cid' => $class->id]))->assertOk();
            preg_match_all('/data-salary="([\d.]+)" data-fund="([\d.]+)"/', $page->getContent(), $found, PREG_SET_ORDER);

            return array_map(fn ($row) => [(float) $row[1], (float) $row[2]], $found);
        };
        $before = $rows();
        $this->assertGreaterThan(3, count($before));
        $this->assertSame([[3950.0, 790.0]], array_values(array_unique($before, SORT_REGULAR)));

        $this->change(5000, '2027-03');
        $after = $rows();
        $this->assertSame([[3950.0, 790.0], [3950.0, 790.0], [5000.0, 1000.0]], array_slice($after, 0, 3)); // January, February, March
        $this->assertCount(count($before), $after);
    }
}
