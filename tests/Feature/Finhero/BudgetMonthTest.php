<?php

namespace Tests\Feature\Finhero;

use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\SchoolClass;
use App\Models\Transaction1;
use App\Models\User;
use App\Services\Finhero\BudgetMonth;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * FinHero Tasks 2 to 4 with months that add up. Until 2026-12-31 they carried the totals of a 4,000 salary: with the city's
 * 3,950 the expenses were more than the salary, Task 4 asked how much of it was left (−50) and called those numbers "your
 * real bank statement".
 */
class BudgetMonthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo(Carbon::parse('2026-12-31 10:00'));
    }

    private function student(string $language = 'en', string $level = 'standard'): User
    {
        $gradeLevel = GradeLevel::first() ?? GradeLevel::create(['name' => 'Rookie', 'sort_order' => 1]);
        $grade = Grade::create(['sid' => 1, 'name' => 'Grade ' . uniqid(), 'grade_level_id' => $gradeLevel->id]);
        $class = SchoolClass::create([
            'sid' => 1, 'grade_id' => $grade->id, 'name' => 'Class ' . uniqid(),
            'language_mode' => 'locked', 'default_language' => $language, 'language_level' => $level,
        ]);

        return User::factory()->create(['role' => 4, 'sid' => 1, 'grade' => $class->id]);
    }

    /** A month of the student's current account: [category, amount], the salary first. */
    private function month(User $student, string $month, float $salary, array $spent): void
    {
        $day = Carbon::parse($month . '-06 09:00');
        foreach (array_merge([['Income', $salary, 'credit', 'Monthly Salary Credit - ' . $day->format('F Y')]], $spent) as $line) {
            $row = Transaction1::create([
                'user_id' => $student->id, 'sid' => '1', 'description' => $line[3] ?? $line[0], 'category' => $line[0],
                'type' => $line[2] ?? 'debit', 'amount' => $line[1], 'balance' => 0, 'transaction_date' => $day,
            ]);
            $row->forceFill(['created_at' => $day])->save();
        }
    }

    public function test_an_example_month_adds_up_whatever_the_salary(): void
    {
        for ($salary = 1000; $salary <= 12000; $salary += 50) {
            $month = BudgetMonth::example($salary);
            $this->assertSame([$salary, 100], [$month['salary'], $salary - $month['needs'] - $month['wants'] - $month['savings']], "$salary");
            // every question of Tasks 2 and 3 has an answer above zero
            $this->assertGreaterThan(0, $month['savings']);
            $this->assertGreaterThan($month['wants'], $month['needs']);
            $this->assertGreaterThan($month['cut'], $month['wants']);
            $this->assertGreaterThan($month['savings'], $month['goal']);

            $month = BudgetMonth::typical($salary);
            $this->assertGreaterThan(0, $salary - $month['needs'] - $month['wants'] - $month['savings'], "$salary");
            $this->assertGreaterThan($salary * .5, $month['needs']);   // over the rule: question 8 moves it to Savings
            $this->assertLessThan($salary * .2, $month['savings']);
        }
        $this->assertSame(['salary' => 3950, 'needs' => 2000, 'wants' => 1150, 'savings' => 700, 'cut' => 400, 'goal' => 2000], BudgetMonth::example(3950));
    }

    public function test_task_4_reads_the_students_own_last_month(): void
    {
        $student = $this->student();
        $this->month($student, '2026-11', 3950, [
            ['Needs', 580, 'debit', 'Rent'], ['Needs', 1250.4, 'debit', 'Supermarket (Order #1)'], ['Wants', 900.2], ['Donation', 50],
            ['Savings', 790], ['Fund Transfer', 30], ['Fund Transfer', 12, 'credit'], ['Penalty', 40],
        ]);
        $this->month($student, '2026-12', 3950, [['Needs', 100], ['Wants', 5]]); // not a whole month yet

        $month = BudgetMonth::real($student);
        // sorted as in the Needs, Wants & Savings Match: a donation is a want, and money sent to a classmate isn't sorted
        $this->assertSame(['2026-11', 3950, 1830, 990, 790], [$month['month']->format('Y-m'), $month['salary'], $month['needs'], $month['wants'], $month['savings']]);

        $page = $this->actingAs($student)->get('/finhero/task-4')->assertOk()->assertViewHas('budget', fn ($budget) => $budget['needs'] === 1830);
        $page->assertSee('T.task.bank_title', false)->assertDontSee('T.task.example_title', false)->assertSee('November 2026');
        $shown = preg_replace('~<(script|style)\b.*?</\1>~s', '', $page->getContent()); // the script carries every text of the task
        $this->assertStringContainsString('REAL spending, from your bank statement', $shown);
        $this->assertStringNotContainsString('This is an example month', $shown);
    }

    public function test_a_month_that_cannot_be_compared_is_left_out(): void
    {
        $student = $this->student();
        $this->assertNull(BudgetMonth::real($student));
        $this->assertNull(BudgetMonth::real(null));

        // more spent than the salary (with money of other months), or nothing at all on Wants
        $this->month($student, '2026-11', 3950, [['Needs', 2000], ['Wants', 1500], ['Savings', 790]]);
        $this->month($student, '2026-10', 3950, [['Needs', 2000]]);
        $this->assertNull(BudgetMonth::real($student));
        $this->month($student, '2026-09', 3950, [['Needs', 2000], ['Wants', 1000]]);
        $this->assertSame('2026-09', BudgetMonth::real($student)['month']->format('Y-m'));
    }

    public function test_without_a_month_of_their_own_the_tasks_say_that_it_is_an_example(): void
    {
        $say = [
            'en' => ['Here is an example month with your salary.', 'Example month: ', 'This is an example month with your salary.'],
            'es' => ['Aquí tienes un mes de ejemplo con tu sueldo.', 'Mes de ejemplo: ', 'Este es un mes de ejemplo con tu sueldo.'],
            'fr' => ["Voici un mois d'exemple avec ton salaire.", 'Mois d', "Voici un mois d'exemple avec ton salaire."],
            'de' => ['Hier ist ein Beispielmonat mit deinem Gehalt.', 'Beispielmonat: ', 'Das ist ein Beispielmonat mit deinem Gehalt.'],
        ];
        foreach ($say as $language => [$two, $three, $four]) {
            $student = $this->student($language);
            $this->actingAs($student)->get('/finhero/task-2')->assertOk()->assertSee($two)->assertViewHas('budget', fn ($month) => $month['wants'] === 1150);
            $this->actingAs($student)->get('/finhero/task-3')->assertOk()->assertSee($three, false)->assertViewHas('budget', fn ($month) => $month['savings'] === 700);
            $this->actingAs($student)->get('/finhero/task-4')->assertOk()->assertSee($four)
                ->assertViewHas('budget', fn ($month) => [$month['needs'], $month['wants'], $month['savings']] === [2200, 1000, 400]);
        }
        foreach (['bank statement totals', 'Your Real Bank Statement', 'extracto bancario real', 'vrai relevé', 'echter Kontoauszug'] as $old) {
            foreach (['en', 'es', 'fr', 'de'] as $language) {
                $this->assertStringNotContainsString($old, json_encode(trans('finhero', [], $language), JSON_UNESCAPED_UNICODE));
            }
        }
    }
}
