<?php

namespace Tests\Feature;

use App\Models\BankAccount;
use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\LearningProgress;
use App\Models\SchoolClass;
use App\Models\Transaction1;
use App\Models\User;
use App\Services\FinancialFreedom;
use App\Services\LearningActivities;
use App\Services\MonthEndPenaltyService;
use App\Support\Freedom;
use App\Support\Hybrid;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * «Financial freedom» (Daniel, 2026-12-29: «número de meses que tienes ahorrados para poder vivir sin ingresos, puedes
 * hacer una tarea también sobre esto, pero esto se tendría que añadir al segundo año»). Its texts are there in the four
 * languages and for the five levels, with every number the page counts, and in a hybrid class each language has its own;
 * its stories and its prices add up; a Rookie has it when their class does; and once it is done, the bank shows the
 * student's own months, that are what they have saved divided by what a month costs them.
 */
class FreedomTest extends TestCase
{
    use RefreshDatabase;

    private const LOCALES = ['en', 'es', 'fr', 'de'];

    protected function tearDown(): void
    {
        Hybrid::enable(false);
        app()->setLocale('en');
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function student(array $class = [], string $level = 'Intermediate'): User
    {
        $grade = Grade::create(['sid' => '1', 'name' => $level, 'grade_level_id' => GradeLevel::where('name', $level)->value('id')]);
        $class = SchoolClass::create($class + ['sid' => '1', 'name' => '10A', 'grade_id' => $grade->id]);

        return User::factory()->create(['role' => 4, 'sid' => '1', 'grade' => $class->id]);
    }

    private function account(User $student, array $money = []): BankAccount
    {
        $account = BankAccount::create(['student_id' => $student->id, 'sid' => '1', 'student_name' => $student->name, 'student_email' => $student->email,
            'primary_savings_account_number' => 'P' . $student->id, 'emergency_fund_account_number' => 'E' . $student->id, 'money_market_account_number' => 'M' . $student->id, 'card_pin' => '1234']);
        $account->forceFill($money + ['primary_savings_account_amount' => 1000, 'emergency_fund_account_amount' => 0, 'is_open_emergency_account' => 1, 'money_market_account_amount' => 0, 'is_open_money_market_account' => 0])->save();

        return $account;
    }

    private function spent(User $student, float $amount, string $date, string $category = 'Bill', bool $fine = false): void
    {
        Transaction1::create(['user_id' => $student->id, 'type' => 'debit', 'category' => $category, 'amount' => $amount, 'transaction_date' => $date,
            'description' => 'x', 'balance' => 0, 'is_penalty' => $fine ? 1 : 0]);
    }

    public function test_every_text_and_picture_is_there_for_every_level_in_every_language(): void
    {
        // what the page counts and puts in the texts (freedom.blade.php)
        $counted = ['life_sub' => ['age', 'zeds'], 'short' => ['zeds'], 'need' => ['months', 'zeds'], 'dare' => ['age'], 'have_at' => ['age'], 'raise' => ['zeds'],
            'guru_video' => ['zeds'], 'guru_join' => ['zeds', 'months'], 'guru_pass' => ['zeds', 'months'], 'guru_money' => ['n', 'zeds'], 'boss_have' => ['months'], 'boss_stuck' => ['zeds'],
            'road' => ['months'], 'road_goal.yes' => ['months', 'age'], 'road_goal.no' => ['months', 'age'], 'road_goal.never' => ['months'], 'world_say' => ['n', 'all'], 'mine_say.none' => ['zeds']];
        $student = $this->student();
        foreach (self::LOCALES as $locale) {
            app()->setLocale($locale);
            foreach ([null, 1, 2, 3, 4, 5] as $level) {
                $game = Freedom::all($student, $level);
                foreach ($game['texts'] as $key => $text) {
                    $this->assertNotSame('', trim($text), "$locale: $key");
                    $this->assertDoesNotMatchRegularExpression('/game_freedom\.|(?<![\w:]):[a-z]{2,}/', $text, "$locale: $key");
                    preg_match_all('/(?<!&)#(?:en:)?([a-z]+)/', $text, $names);
                    $this->assertEqualsCanonicalizing($counted[$key] ?? [], array_values(array_unique($names[1])), "$locale: $key");
                }
                foreach ($game['pictures'] as $name => $picture) {
                    $this->assertNotNull($picture['src'], "the picture of $name");
                    $this->assertStringNotContainsString('game_freedom.', $picture['alt'], "$locale: what the picture of $name shows");
                }
                $this->assertSame([], array_keys(array_filter($game['icons'] + $game['faces'], 'is_null')), 'a picture that is missing');
                foreach ($game['life'] as $row => $options) {
                    $this->assertArrayHasKey("groups.$row", $game['texts'], $locale);
                    foreach (array_keys($options) as $one) {
                        $this->assertArrayHasKey("options.$row.$one", $game['texts'], $locale);
                        $this->assertArrayHasKey("$row.$one", $game['icons']);
                    }
                }
                foreach (array_keys($game['goals']) as $goal) {
                    $this->assertArrayHasKey("goals.$goal", $game['texts'], $locale);
                    $this->assertArrayHasKey($goal, $game['icons']);
                }
                $this->assertArrayHasKey('ideas_say.' . $game['idea'], $game['texts']);
                foreach ($game['units'] as $side => $units) {
                    $this->assertSame(['n_months', 'one_month', 'age', 'age_one', 'age_n'], array_keys($units));
                    $this->assertStringContainsString('#n', $units['n_months'], "$locale, $side");
                    foreach (['age', 'age_one', 'age_n'] as $one) {
                        $this->assertStringContainsString('#year', $units[$one], "$locale, $side");
                    }
                }
            }
        }
        $this->assertCount(10, Freedom::all($student, 2)['faces']);
        $this->assertSame(['fund', 'rate', 'independence'], [Freedom::all($student, 1)['idea'], Freedom::all($student, 3)['idea'], Freedom::all($student, 5)['idea']]);
    }

    public function test_a_hybrid_class_reads_the_months_in_each_language(): void
    {
        $student = $this->student();
        app()->setLocale('de');
        Hybrid::enable();
        $game = Freedom::all($student, 3);
        $this->assertSame(['#n Monate', '#n months'], [$game['units']['own']['n_months'], $game['units']['en']['n_months']]);
        // both languages in one text, each with its own; and a long one, only in English
        $this->assertStringContainsString('Mit 30 hast du #months Freiheit', $game['texts']['road']);
        $this->assertStringContainsString('At 30 you have #en:months of freedom', $game['texts']['road']);
        $this->assertSame('You have #en:months saved. What do you do?', $game['texts']['boss_have']);
        $this->assertStringContainsString('Der Kurs nimmt dir #months Freiheit.', $game['texts']['guru_join'], 'the short version of a hybrid class');
        $this->assertStringNotContainsString('zvhy:', json_encode($game));
    }

    public function test_the_stories_and_the_prices_add_up(): void
    {
        // Sam has half as much and spends a quarter: twice as long
        ['vera' => $vera, 'sam' => $sam] = Freedom::TWO;
        $this->assertSame([.5, .25, 3, 6], [$sam[2] / $vera[2], $sam[1] / $vera[1], $vera[2] / $vera[1], $sam[2] / $sam[1]]);

        $lives = [0];
        foreach (Freedom::LIFE as $options) {
            $prices = array_column($options, 0);
            $this->assertSame($prices, collect($prices)->sortDesc()->values()->all(), 'from the dearest to the cheapest');
            $lives = array_merge(...array_map(fn ($life) => array_map(fn ($price) => $life + $price, $prices), $lives));
        }
        $this->assertCount(81, $lives);
        $this->assertGreaterThan(Freedom::SALARY, max($lives), 'the dearest life can’t be paid');
        // every goal can be had by its age, in more than one way, and not just anyhow
        foreach (Freedom::GOALS as $goal => [$months, $by]) {
            $there = array_filter($lives, fn ($life) => $life < Freedom::SALARY && ceil($months * $life / (Freedom::SALARY - $life)) <= 12 * ($by - Freedom::AGE));
            $this->assertGreaterThanOrEqual(8, count($there), $goal);
            $this->assertLessThan(81 / 2, count($there), $goal);
        }
        // the rise, the course and the boss come one after the other, before the end
        $when = Freedom::WHEN;
        $this->assertTrue($when['raise'] < $when['course'][0] && $when['course'][0] < $when['boss'] && $when['course'][1] < $when['end']);
        $this->assertSame(30, Freedom::AGE + $when['end'] / 12);
        $this->assertSame(12, $when['course'][1] - $when['course'][0], 'a year of the course');

        // OECD/INFE 2023: 43 % on average in 39 countries and economies
        $this->assertSame(['of_ten' => 4, 'countries' => 39], Freedom::WORLD);
        $this->assertSame(25, (int) round(1 / Freedom::RETURN), 'a year’s spending, twenty-five times');
        foreach (Freedom::SOURCES as $one => [$name, $link]) {
            $this->assertNotSame('', $name, $one);
            $this->assertStringStartsWith('https://', $link, $one);
        }
    }

    public function test_the_months_are_what_is_saved_divided_by_what_a_month_costs(): void
    {
        Carbon::setTestNow('2026-12-10 10:00');
        $student = $this->student();
        $this->assertNull(FinancialFreedom::of($student->id), 'without a bank account there is nothing to count');

        // with no month behind, the salary less the fifth the fund starts with
        $account = $this->account($student, ['emergency_fund_account_amount' => 3000, 'money_market_account_amount' => 5000]);
        $month = round(MonthEndPenaltyService::salary() * .8, 2);
        $this->assertSame([3000.0, $month], [FinancialFreedom::of($student->id)['savings'], FinancialFreedom::of($student->id)['spend']], 'an account that isn’t open doesn’t count');

        // the last three complete months, neither this one nor a fine nor what went to the fund by itself
        foreach ([[2000, '2026-11-05'], [500, '2026-11-20'], [1500, '2026-10-05'], [9000, '2026-08-05'], [700, '2026-12-02']] as [$amount, $date]) {
            $this->spent($student, $amount, $date);
        }
        $this->spent($student, 300, '2026-10-30', 'Penalty', true);
        $this->spent($student, 790.48, '2026-11-06', 'Savings');
        $freedom = FinancialFreedom::of($student->id, $account->fresh());
        $this->assertSame(['months' => 1.5, 'savings' => 3000.0, 'spend' => 2000.0, 'goal' => 3, 'missing' => 3000.0], $freedom);

        $account->forceFill(['is_open_money_market_account' => 1])->save();
        $this->assertSame([4.0, 0.0], [FinancialFreedom::of($student->id)['months'], FinancialFreedom::of($student->id)['missing']]);

        app()->setLocale('es');
        $this->assertSame(['0 meses', '0,9 meses', '1 mes', '1,5 meses', '4 meses', '12 meses'], array_map([FinancialFreedom::class, 'say'], [0.0, .9, 1.0, 1.5, 4.0, 12.7]));
    }

    public function test_it_opens_for_a_class_and_its_last_screen_makes_it_done_and_puts_the_number_in_the_bank(): void
    {
        Carbon::setTestNow('2026-12-10 10:00');
        $student = $this->student(['default_language' => 'es']);
        $hybrid = $this->student(['default_language' => 'de', 'language_level' => 'hybrid', 'name' => '9B'], 'Rookie');
        foreach ([$student, $hybrid] as $one) {
            $this->account($one, ['emergency_fund_account_amount' => 3000]);
            $this->spent($one, 2000, '2026-11-05');
        }
        // a Rookie has it when their class does, and finds it again once it is done
        $this->actingAs($hybrid)->get(route('holistonomy.index'))->assertOk()->assertDontSee('Finanzielle Freiheit');
        $given = LearningActivities::give($hybrid->gradeRelation, 'game-freedom', 'required', Carbon::parse('2026-12-01'), Carbon::parse('2026-12-31'));
        $this->get(route('holistonomy.index'))->assertOk()->assertSee('Finanzielle Freiheit');

        foreach ([$student, $hybrid] as $one) {
            $this->assertNull(FinancialFreedom::forBank($one->id, BankAccount::where('student_id', $one->id)->first()));
            $page = $this->actingAs($one)->get(route('holistonomy.game', 'freedom'))->assertOk()->getContent();
            $this->assertStringNotContainsString('zvhy:', $page, 'a hybrid text left as a code');
            $this->assertDoesNotMatchRegularExpression('/>\s*(game_\w+|learning)\.[a-z_.]+\s*</', $page);
            $this->assertDoesNotMatchRegularExpression('/>[^<{]*[\s(]:(age|zeds|months|n|all)\b[^<{]*</', $page, 'a text without its number');
            $this->postJson(route('holistonomy.piece', 'freedom'), ['piece' => 'life'])->assertStatus(422);
            $this->postJson(route('holistonomy.piece', 'freedom'), ['piece' => 'end'])->assertOk()->assertJson(['count' => 1, 'needs' => 1, 'done' => true]);
            $this->assertNotNull(LearningProgress::where(['student_id' => $one->id, 'activity' => 'game-freedom'])->value('completed_at'));
            $this->assertSame(1.5, FinancialFreedom::forBank($one->id, BankAccount::where('student_id', $one->id)->first())['months']);
        }
        $this->assertDatabaseHas('activity_completions', ['student_id' => $hybrid->id, 'activity_id' => $given->id]);
        $this->actingAs($student)->get(route('holistonomy.index'))->assertOk()->assertSeeInOrder(['Pensar a largo plazo', '¿Ahora o más tarde?', 'Libertad financiera']);

        // the card of the bank, with a flag on the third stone
        app()->setLocale('es');
        $card = view('bank.partials.freedom', ['freedom' => FinancialFreedom::of($student->id)])->render();
        $this->assertStringContainsString('1,5 meses', $card);
        $this->assertStringContainsString('<b>3</b>', $card);
        $this->assertSame([1, 3], [substr_count($card, 'class="is-on"'), substr_count($card, '--full: ')]);
        Carbon::setTestNow('2027-02-10 10:00');
        $this->actingAs($hybrid)->get(route('holistonomy.index'))->assertOk()->assertSee('Finanzielle Freiheit');
    }
}
