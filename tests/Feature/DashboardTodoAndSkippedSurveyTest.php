<?php

namespace Tests\Feature;

use App\Models\BankAccount;
use App\Models\ConsumerSurvey;
use App\Models\SchoolClass;
use App\Models\Transaction1;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Daniel, 2026-10-23: "why do you write overdue if it's completed. Also, I
 * can still not do the Survey with Esperanza."
 */
class DashboardTodoAndSkippedSurveyTest extends TestCase
{
    use RefreshDatabase;

    private function student(): User
    {
        $class = SchoolClass::create(['sid' => '1', 'name' => 'Class ' . uniqid()]);
        $user = User::factory()->create(['role' => 4, 'sid' => '1', 'grade' => $class->id]);
        $account = BankAccount::create([
            'student_id' => $user->id, 'sid' => '1', 'student_name' => $user->name, 'student_email' => $user->email,
            'card_pin' => '1234', 'is_open_emergency_account' => 0, 'is_open_money_market_account' => 0,
        ]);
        Transaction1::create([
            'user_id' => $user->id, 'sid' => '1', 'bank_account_id' => $account->id, 'transaction_date' => now(),
            'description' => 'Opening balance', 'type' => 'credit', 'category' => 'Income', 'amount' => 1000, 'balance' => 1000,
        ]);

        return $user;
    }

    private function event(User $student, string $title): int
    {
        // Like the admin screens: started a few days ago, last day in a week
        // (`end` is stored one day later, the calendar treats it as exclusive).
        return DB::table('calendar_events')->insertGetId([
            'sid' => '1', 'classId' => $student->grade, 'title' => $title, 'position' => 'required', 'repeatActivity' => '0',
            'start' => now()->subDays(3)->startOfDay(), 'end' => now()->addDays(8)->startOfDay(),
            'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    public function test_the_to_do_list_shows_the_last_day_and_hides_finished_activities(): void
    {
        $student = $this->student();
        $finished = $this->event($student, 'Needs, Wants & Savings Match');
        $this->event($student, 'Emergency Fund');
        DB::table('activity_completions')->insert([
            'student_id' => $student->id, 'activity_id' => $finished, 'activity_type' => 'mba',
            'completed_at' => now(), 'created_at' => now(), 'updated_at' => now(),
        ]);

        $activities = array_merge(...array_column($this->actingAs($student)->get(route('dashboard'))->assertOk()->viewData('activities'), 'items'));

        $this->assertSame(['Emergency Fund'], array_column($activities, 'title'));
        $this->assertSame(now()->addDays(7)->toDateString(), $activities[0]['date']);   // not "Overdue"
    }

    /** Daniel, 2026-12-29: «ya hice la donación y abrí el fondo de emergencia, pero aún aparece como hacer». */
    public function test_an_open_emergency_fund_and_a_running_donation_leave_the_list(): void
    {
        $student = $this->student();
        $this->event($student, 'Emergency Fund');
        $this->event($student, 'Monthly Donation');
        $this->event($student, 'Needs, Wants & Savings Match');
        $titles = fn () => array_column(array_merge(...array_column($this->actingAs($student)->get(route('dashboard'))->assertOk()->viewData('activities'), 'items')), 'title');
        $this->assertCount(3, $titles());

        // done in another month, or before the class had them: no completion of this month says so
        DB::table('bank_accounts')->updateOrInsert(['student_id' => $student->id], ['sid' => '1', 'is_open_emergency_account' => 1]);
        \App\Models\Transfer::create(['user_id' => $student->id, 'sid' => '1', 'from_account' => 'Current Account', 'account_number' => '1234-5678-9012', 'beneficiary_name' => 'Animal Shelter',
            'amount' => 160, 'type' => 'recurring', 'kind' => \App\Services\DonationService::KIND, 'status' => 'scheduled', 'start_date' => now(), 'end_date' => now()->addMonths(3), 'frequency' => 'monthly']);
        $this->assertCount(1, $titles());
    }

    /** Daniel, 2026-12-29: «debería verse claramente qué actividades son obligatorias y cuáles optativas». */
    public function test_the_required_activities_and_the_optional_ones_are_two_lists(): void
    {
        $student = $this->student();
        foreach (['game-world', 'game-mine', 'game-pact', 'game-hours', 'game-cost', 'game-later'] as $title) {
            $this->event($student, $title);
        }
        foreach (['talk-party', 'talk-match'] as $title) {
            DB::table('calendar_events')->where('id', $this->event($student, $title))->update(['position' => 'optional']);
        }

        $page = $this->actingAs($student)->get(route('dashboard'))->assertOk()->assertSeeInOrder(['Activities to do', 'zv-todo--required', 'Required', 'zv-todo--optional', 'Optional'], false);
        $lists = $page->viewData('activities');
        // six lines in all, and the Optional ones always have one
        $this->assertSame([5, 1, 1, 1], [count($lists['required']['items']), $lists['required']['more'], count($lists['optional']['items']), $lists['optional']['more']]);
        $page->assertSee('and 1 more');

        DB::table('calendar_events')->where('position', 'required')->delete();
        $lists = $this->get(route('dashboard'))->assertDontSee('id="zv-todo-required"', false)->viewData('activities');
        $this->assertSame(['optional'], array_keys($lists));
    }

    /** Daniel, 2026-10-25: "no puede clicar sobre actividades e ir a la actividad". */
    public function test_each_activity_links_to_its_page_and_shows_once(): void
    {
        $student = $this->student();
        $this->event($student, 'Emergency Fund');
        $this->event($student, 'Emergency Fund');   // put on the calendar twice
        $this->event($student, 'Needs, Wants & Savings Match');
        $this->event($student, 'task-Budget Calculations');
        $this->event($student, 'library-Introduction to Banking');
        foreach ([['task', 'task_2', 'Budget Calculations'], ['library', 'task_5', 'Introduction to Banking']] as [$type, $key, $name]) {
            DB::table('finhero_activity_registry')->insert([
                'sid' => null, 'cid' => $student->grade, 'type' => $type, 'activity_key' => $key, 'activity_name' => $name,
                'position' => 'required', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now(),
            ]);
        }

        $response = $this->actingAs($student)->get(route('dashboard'))->assertOk();
        $links = array_column(array_merge(...array_column($response->viewData('activities'), 'items')), 'url', 'title');

        $this->assertCount(4, $links);
        $this->assertSame(route('education.educational_finance_department', ['open' => 'emergency-fund']), $links['Emergency Fund']);
        $this->assertSame(route('education.index'), $links['Needs, Wants & Savings Match']);
        $this->assertSame(route('task.page', ['task' => 'task-2']), $links['Budget Calculations']);
        $this->assertSame(route('library.page', ['key' => 'task-5']), $links['Introduction to Banking']);
        $response->assertSee('href="' . route('task.page', ['task' => 'task-2']) . '"', false);
    }

    public function test_every_finhero_task_has_a_name_a_student_understands(): void
    {
        foreach (['es', 'fr', 'de'] as $locale) {
            app()->setLocale($locale);
            foreach (\App\Support\FinheroTaskCatalog::TASKS as [$name]) {
                $this->assertNotSame($name, \App\Support\CalendarTitle::forStudent('task-' . $name), "$locale: $name");
            }
        }
        app()->setLocale('en');
        $this->assertSame('Budget Reality Check', \App\Support\CalendarTitle::forStudent('task-IT TASK 4 Budgeting'));
    }

    public function test_a_survey_skipped_in_activation_can_still_be_taken_for_that_month(): void
    {
        $student = $this->student();
        ConsumerSurvey::create([
            'user_id' => $student->id, 'sid' => '1', 'diet' => null, 'groceries' => [], 'basket_cost' => 0,
            'lunch' => 0, 'transport' => 0, 'activities' => 0, 'restaurants' => 0, 'total_cost' => 0,
            'survey_month' => now()->format('M-Y'),
        ]);

        // The profile offers the survey, not locked zero results.
        $this->actingAs($student)->get(route('profile.edit'))->assertOk()->assertViewHas('ConsumersurveyExists', false);

        $this->actingAs($student)->postJson('/profile/storesurvey', [
            'diet' => 'omnivore',
            'groceries' => [['id' => 1, 'name' => 'Rice', 'unit_price' => 2, 'quantity' => 5, 'total_price' => 10]],
            'basketCost' => 10, 'lunch' => 20, 'transport' => 0, 'activities' => 0, 'restaurants' => 0, 'totalCost' => 30,
        ])->assertOk()->assertJson(['status' => true]);

        $surveys = ConsumerSurvey::where('user_id', $student->id)->get();
        $this->assertCount(1, $surveys);                                   // replaced, not a second month
        $this->assertSame(now()->format('M-Y'), $surveys[0]->survey_month);
        $this->assertSame('omnivore', $surveys[0]->diet);
        $this->assertSame(970.0, (float) Transaction1::where('user_id', $student->id)->latest('id')->value('balance'));

        $this->actingAs($student)->get(route('profile.edit'))->assertViewHas('ConsumersurveyExists', true);
    }
}
