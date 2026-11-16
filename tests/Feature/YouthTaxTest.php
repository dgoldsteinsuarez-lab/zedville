<?php

namespace Tests\Feature;

use App\Http\Controllers\BankController;
use App\Models\BankAccount;
use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\Mailbox;
use App\Models\SchoolClass;
use App\Models\SchoolMonthSetting;
use App\Models\TaxReturn;
use App\Models\Transaction1;
use App\Models\User;
use App\Services\Finhero\QuizTasks;
use App\Services\PriceRise;
use App\Services\YouthTax;
use App\Services\ZedDirecto;
use App\Support\Level;
use App\Support\LevelFeatures;
use App\Support\SchoolYear;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Zedville's youth tax, the Intermediate's (Daniel, 2026-11-09): 2 % of the
 * salary withheld on payday, and in the school's tax month - two months
 * before its last, January for a school year from April - the automatic
 * return: the tax is 1.5 %, the rest comes back. The Tax Office for every
 * level, and FinHero Task 18 on the two kinds of taxes.
 */
class YouthTaxTest extends TestCase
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

    private function student(string $level = 'Intermediate'): User
    {
        $grade = Grade::create(['sid' => '1', 'name' => 'Grade ' . uniqid(), 'grade_level_id' => GradeLevel::where('name', $level)->value('id')]);
        $class = SchoolClass::create(['sid' => '1', 'name' => 'Class ' . uniqid(), 'grade_id' => $grade->id]);
        $class->forceFill(['intermediate_started_on' => '2026-04-01'])->save();
        $user = User::factory()->create(['role' => 4, 'sid' => '1', 'grade' => $class->id, 'created_at' => Carbon::parse('2026-03-01')]);
        BankAccount::create(['student_id' => $user->id, 'sid' => '1', 'student_name' => $user->name, 'student_email' => $user->email, 'card_pin' => '1234']);

        return $user;
    }

    private function lines(User $user, string $line): array
    {
        return Transaction1::where('user_id', $user->id)->where('description', $line)->orderBy('id')->pluck('amount')->map(fn ($a) => (float) $a)->all();
    }

    public function test_two_percent_is_withheld_with_the_salary_in_the_intermediate_only(): void
    {
        $this->setDay('2026-05-06');
        $student = $this->student();
        $rookie = $this->student('Rookie');
        $advanced = $this->student('Advance');
        foreach ([$student, $rookie, $advanced] as $user) {
            app(BankController::class)->creditMonthlySalary($user->id);
        }
        $this->assertSame([79.05], $this->lines($student, YouthTax::LINE));
        $this->assertSame([], $this->lines($rookie, YouthTax::LINE));
        $this->assertSame([], $this->lines($advanced, YouthTax::LINE));
        // right after the salary, and once a month
        $salary = Transaction1::where('user_id', $student->id)->where('category', 'Income')->firstOrFail();
        $tax = Transaction1::where('user_id', $student->id)->where('description', YouthTax::LINE)->firstOrFail();
        $this->assertSame(round((float) $salary->balance - 79.05, 2), (float) $tax->balance);
        $this->assertSame(3952.4, (float) $tax->meta['salary']);
        $this->assertNull(YouthTax::withholdDue($student));
        $this->assertSame(1, count($this->lines($student, YouthTax::LINE)));
    }

    public function test_a_salary_paid_another_way_is_withheld_with_the_bills(): void
    {
        $this->setDay('2026-05-08');
        $student = $this->student();
        $account = BankAccount::where('student_id', $student->id)->first();
        \App\Services\LedgerService::post($student->id, 'credit', 'Income', 3952.40, 'Monthly Salary Credit - May 2026', ['sid' => '1', 'bank_account_id' => $account->id]);
        $this->assertNotNull(YouthTax::withholdDue($student));
        $this->assertSame([79.05], $this->lines($student, YouthTax::LINE));
    }

    public function test_the_automatic_return_in_the_schools_tax_month(): void
    {
        // a school year from April: the last month is March, the tax return January
        $student = $this->student();
        $this->assertSame([4, 3, 1], [SchoolYear::startMonthFor($student), SchoolYear::endMonth($student->gradeRelation->grade), SchoolYear::taxMonthFor($student)]);
        foreach (['2026-04-06', '2026-05-06', '2026-06-06', '2026-07-06'] as $day) {
            $this->setDay($day);
            app(BankController::class)->creditMonthlySalary($student->id);
        }
        $this->setDay('2026-12-15');
        $this->assertNull(YouthTax::fileDue($student));   // not the tax month

        $this->setDay('2027-01-02');
        $return = YouthTax::fileDue($student);
        $this->assertInstanceOf(TaxReturn::class, $return);
        // 4 salaries of 3,952.40: 316.20 withheld, the tax 1.5 % = 237.14, 79.06 back
        $this->assertSame(['2026-2027', 4, 15809.6, 316.2, 237.14, 79.06], [$return->school_year, $return->months, $return->income, $return->withheld, $return->due, $return->refund]);
        $this->assertSame([79.06], $this->lines($student, YouthTax::LINE_REFUND));
        $letter = Mailbox::where('student_id', $student->id)->where('template', 'tax-return')->firstOrFail();
        $this->assertStringContainsString(e(__('mail.tax-return.refund', ['amount' => zeds(79.06)])), $letter->content);
        // once a school year
        $this->assertNull(YouthTax::fileDue($student));
        $this->assertSame(0, YouthTax::figures($student->id)['months']);

        // a school that ends in June has it in April
        $september = $this->student();
        $grade = $september->gradeRelation->grade;
        $grade->update(['start_month' => 9, 'end_month' => 6]);
        $this->assertSame(4, SchoolYear::taxMonth($grade->fresh()));
        $grade->update(['tax_month' => 3]);
        $this->assertSame(3, SchoolYear::taxMonth($grade->fresh()));
    }

    public function test_the_tax_office_for_every_level(): void
    {
        $this->setDay('2026-05-06');
        $student = $this->student();
        app(BankController::class)->creditMonthlySalary($student->id);
        $this->actingAs($student)->get(route('tax-office.index'))->assertOk()
            ->assertSee(__('tax.kinds_title'))->assertSee(__('tax.youth_title'))->assertSee(zeds(79.05));
        $this->actingAs($this->student('Rookie'))->get(route('tax-office.index'))->assertOk()
            ->assertSee(__('tax.direct'))->assertSee(__('tax.later'))->assertDontSee(__('tax.youth_title'));
        $this->actingAs($this->student('Junior'))->get(route('tax-office.index'))->assertOk()->assertSee(__('tax.pays_title'));
        // a building of the city
        $this->assertContains('tax-office', array_column(\App\Http\Controllers\CityController::importantBuildings(), 'key'));
    }

    public function test_task_18_direct_or_indirect(): void
    {
        $this->setDay('2026-05-06');
        $student = $this->student();
        $questions = QuizTasks::questions('task_18', $student->id);
        $this->assertCount(7, $questions);
        $right = array_map(fn ($q) => $q['options'][$q['answer']], $questions);
        $this->assertSame([__('tax.kinds.w_direct'), __('tax.kinds.w_indirect'), __('tax.kinds.w_withholding'), __('tax.kinds.w_refund'),
            __('tax.kinds.w_indirect'), __('tax.kinds.w_direct'), zeds(79.05)], $right);
        $this->actingAs($student)->get(route('task.page', ['task' => 'task-18']))->assertOk()->assertSee(__('tax.kinds.title'))->assertSee(__('tax.kinds.w_refund'));
        $this->actingAs($student)->postJson(route('finhero.quiz.answers', 'task-18'), ['answers' => array_column($questions, 'answer')])
            ->assertOk()->assertJson(['done' => true]);
    }
}
