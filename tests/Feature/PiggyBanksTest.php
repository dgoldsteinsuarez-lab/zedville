<?php

namespace Tests\Feature;

use App\Models\BankAccount;
use App\Models\SchoolClass;
use App\Models\User;
use App\Services\LedgerService;
use App\Services\PiggyBanks;
use App\Services\SavingsLedger;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The student's three glass piggy banks (Daniel, 2026-12-25: "ver su Budget en forma de tres huchas ... una para el
 * ahorro, otra para gastar y otra para las donaciones hechas ... que muestren los porcentajes"): in the bank with
 * every month, and on the home page with the latest one that has a salary. Spent is what is already spent.
 */
class PiggyBanksTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private BankAccount $account;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-11-20 10:00:00');
        $class = SchoolClass::create(['sid' => '1', 'name' => '8A']);
        $this->user = User::factory()->create(['role' => 4, 'sid' => '1', 'grade' => $class->id]);
        $this->account = BankAccount::create(['student_id' => $this->user->id, 'sid' => '1', 'student_name' => $this->user->name, 'student_email' => $this->user->email, 'card_pin' => '1234']);
        $this->account->forceFill(['is_open_emergency_account' => 1])->save();
        $this->finishActivation($this->user);
    }

    private function line(string $type, string $category, float $amount, string $date = '2026-11-08'): void
    {
        LedgerService::post($this->user->id, $type, $category, $amount, $category, ['sid' => '1', 'bank_account_id' => $this->account->id, 'transaction_date' => $date]);
    }

    private function saves(float $amount, string $type = 'credit', string $date = '2026-11-08', string $category = 'Monthly transfer'): void
    {
        SavingsLedger::post($this->account, 'emergency', $type, $category, $amount, $category, null, Carbon::parse($date));
    }

    /** [saved, spent, given] in %. */
    private function percents(?array $month): array
    {
        return array_column($month['pigs'], 'percent');
    }

    public function test_each_pig_has_its_part_of_the_salary_and_what_is_left_makes_100(): void
    {
        $this->line('credit', 'Income', 4000, '2026-11-06');
        $this->line('debit', 'Savings', 800);     // to the Emergency Fund: saved, not spent
        $this->saves(800);
        $this->line('debit', 'Groceries', 500);
        $this->line('debit', 'Entertainment', 300);
        $this->line('debit', 'Own Transfer', 200); // to the Money Market
        $this->saves(200);
        $this->line('debit', 'Donation', 100);
        $this->line('debit', 'Fine', 50);
        $this->line('credit', 'Reversal', 50);    // the fine, given back

        $month = PiggyBanks::of($this->user);

        $this->assertSame([25, 20, 3], $this->percents($month));
        $this->assertSame([1000.0, 800.0, 100.0], array_column($month['pigs'], 'amount'));
        $this->assertSame([2100.0, 52, 0.0], [$month['left'], $month['left_percent'], $month['over']]);
        $this->assertTrue($month['reached'], '20 % is the goal');
        $this->assertSame(['saved', 'spent', 'given'], array_keys($month['pigs']));
    }

    public function test_before_payday_it_is_last_months(): void
    {
        $this->line('credit', 'Income', 4000, '2026-10-06');
        $this->line('debit', 'Donation', 400, '2026-10-20');
        $this->line('credit', 'Income', 4000, '2026-11-06');
        $this->line('debit', 'Rent', 2000, '2026-11-06');

        $this->assertSame([0, 50, 0], $this->percents(PiggyBanks::of($this->user)));

        Carbon::setTestNow('2026-12-03 10:00:00');
        $this->line('debit', 'Groceries', 100, '2026-12-02'); // no salary yet in December
        $this->assertSame('2026-11', PiggyBanks::of($this->user)['month']->format('Y-m'));
        $this->assertSame(['2026-11', '2026-10'], array_map(fn ($m) => $m->format('Y-m'), PiggyBanks::months($this->user)));
        $this->assertSame([0, 0, 10], $this->percents(PiggyBanks::of($this->user, null, Carbon::parse('2026-10-01'))));
        $this->assertNull(PiggyBanks::of($this->user, null, Carbon::parse('2026-12-01')), 'a month without a salary');
    }

    public function test_who_spends_more_than_the_salary_reads_by_how_much(): void
    {
        $this->line('credit', 'Income', 1000, '2026-10-06');
        $this->line('credit', 'Income', 1000, '2026-11-06');
        $this->line('debit', 'Shopping', 1300);
        $this->saves(300, 'credit', '2026-10-08');
        $this->saves(100, 'debit'); // taken out of the savings: nothing saved this month

        $month = PiggyBanks::of($this->user);

        $this->assertSame([0, 130, 0], $this->percents($month));
        $this->assertSame([300.0, 0.0, 0], [$month['over'], $month['left'], $month['left_percent']]);
        $this->assertStringEndsWith('spent-100.webp', $month['pigs']['spent']['image']);
        $this->assertFalse($month['reached']);
    }

    public function test_a_pig_with_money_in_it_is_never_drawn_empty(): void
    {
        $level = fn (float $percent, bool $some = true) => (int) preg_replace('/^.*saved-(\d+)\.webp$/', '$1', PiggyBanks::image('saved', $percent, $some));

        $this->assertSame([0, 2, 2, 10, 20, 100, 100], [$level(0, false), $level(0), $level(1), $level(8), $level(21), $level(97), $level(240)]);
        foreach (PiggyBanks::PIGS as $pig) {
            foreach (PiggyBanks::LEVELS as $drawn) {
                $this->assertFileExists(public_path("images/piggy-banks/$pig-$drawn.webp"));
            }
        }
    }

    public function test_the_bank_shows_any_month_and_home_the_latest(): void
    {
        $this->line('credit', 'Income', 4000, '2026-10-06');
        $this->line('debit', 'Donation', 400, '2026-10-20');
        $this->line('credit', 'Income', 4000, '2026-11-06');
        $this->line('debit', 'Donation', 1200, '2026-11-08');

        $month = fn (string $query) => $this->actingAs($this->user)->get(route('bank.index') . $query)->assertOk()->viewData('pigs')['month']->format('Y-m');
        $this->assertSame(['2026-11', '2026-10', '2026-11', '2026-11'], [$month(''), $month('?month=2026-10'), $month('?month=2025-01'), $month('?month=x')]);

        $this->actingAs($this->user)->get('/dashboard')->assertOk()->assertSee('My three piggy banks')->assertSee('images/piggy-banks/given-30.webp', false);
    }

    /** @dataProvider languages */
    public function test_they_read_well_in_every_language(string $locale, string $level): void
    {
        SchoolClass::query()->update(['default_language' => $locale, 'language_mode' => 'locked', 'language_level' => $level]);
        $this->line('credit', 'Income', 4000, '2026-11-06');
        $this->line('debit', 'Shopping', 4500);

        foreach (['/dashboard', route('bank.index', [], false)] as $url) {
            $html = $this->actingAs($this->user->fresh())->get($url)->assertOk()->getContent();
            $this->assertStringContainsString('images/piggy-banks/spent-100.webp', $html, "$locale $url");
            $this->assertDoesNotMatchRegularExpression('/zvhy|\bpigs\.\w/', strip_tags(preg_replace('~<(script|style)\b.*?</\1>~s', '', $html)), "$locale $url");
        }
    }

    public function languages(): array
    {
        return ['English' => ['en', 'standard'], 'English, for beginners' => ['en', 'beginner'], 'Spanish' => ['es', 'standard'], 'French, for beginners' => ['fr', 'beginner'], 'German, hybrid' => ['de', 'hybrid']];
    }

    public function test_without_a_salary_there_are_none(): void
    {
        $this->assertNull(PiggyBanks::of($this->user));
        $this->assertNull(PiggyBanks::of(User::factory()->create(['role' => 4])));
        Carbon::setTestNow('2026-11-03 10:00:00');
        $this->actingAs($this->user)->get('/dashboard')->assertOk()->assertDontSee('images/piggy-banks', false);
    }
}
