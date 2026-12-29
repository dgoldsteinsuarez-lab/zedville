<?php

namespace Tests\Feature;

use App\Models\BankAccount;
use App\Models\FinheroLibraryModule;
use App\Models\Npo;
use App\Models\SchoolClass;
use App\Models\Transfer;
use App\Models\User;
use App\Services\ActivityCompletionService;
use App\Services\ActivityFineService;
use App\Services\AutomationActivities;
use App\Services\DonationService;
use App\Services\Finished;
use App\Support\LevelFeatures;
use App\Support\StudentCalendar;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/** Daniel, 2026-12-29: «cuando se termina cualquier actividad debe desaparecer de la tabla» (App\Services\Finished). */
class FinishedTest extends TestCase
{
    use RefreshDatabase;

    private User $student;
    private object $class;

    protected function setUp(): void
    {
        parent::setUp();
        LevelFeatures::flush();
        Carbon::setTestNow('2027-01-12 10:00');
        $class = SchoolClass::create(['sid' => '1', 'name' => '7A']);
        $this->class = (object) ['id' => $class->id, 'sid' => '1', 'grade_id' => null];
        $this->student = User::factory()->create(['role' => 4, 'sid' => '1', 'grade' => $class->id, 'created_at' => '2026-10-01']);
        BankAccount::create(['student_id' => $this->student->id, 'sid' => '1', 'student_name' => 'S', 'student_email' => $this->student->email, 'card_pin' => '1234']);
        $this->actingAs($this->student);
    }

    private function give(string $code, string $first = '2027-01-01', string $last = '2027-01-31', string $position = 'required'): string
    {
        AutomationActivities::give($this->class, $code, $position, Carbon::parse($first), Carbon::parse($last));

        return str_starts_with($code, 'learn:') ? substr($code, 6) : AutomationActivities::calendarTitle($code);
    }

    /** The titles left on the Dashboard, asked as the page does. */
    private function left(): array
    {
        $lists = $this->get(route('dashboard'))->assertOk()->viewData('activities');

        return collect($lists)->flatMap(fn ($list) => $list['items'])->pluck('title')->all();
    }

    private function done(string $title): bool
    {
        $event = DB::table('calendar_events')->where('classId', $this->class->id)->where('title', $title)->orderByDesc('id')->first();

        return in_array((int) $event->id, Finished::ids($this->student), true);
    }

    /** One of each kind: a task, a module, a game, a conversation, the Match, the basket and a mission. */
    public function test_every_kind_of_activity_leaves_every_list_once_it_is_done(): void
    {
        $module = FinheroLibraryModule::query()->first() ?? FinheroLibraryModule::create(['module_key' => 'lib_test', 'title' => 'A module', 'sort_order' => 1]);
        $mission = \App\Models\EasyActivity::create(['type' => 'mf_history', 'title' => 'A mission for the test']);
        $codes = ['task:task_1', 'library:' . $module->module_key, 'learn:game-domino', 'learn:talk-party', 'mba', \App\Http\Controllers\Admin\EngagementActivityController::SUBSTITUTE_GOODS, $mission->key()];
        foreach ($codes as $code) {
            $title = $this->give($code);
            $this->assertFalse($this->done($title), $code);
            $this->assertCount(1, $this->left(), $code);
            $this->assertContains($title, app(ActivityFineService::class)->pending($this->student)->pluck('title')->all(), $code);

            app(ActivityCompletionService::class)->complete($this->student->id, Finished::keys($title, $this->student)[0], $title);
            $this->assertTrue($this->done($title), $code);
            $this->assertSame([], $this->left(), $code);
            $this->assertSame([], app(ActivityFineService::class)->pending($this->student)->all(), $code);
            $this->assertTrue(collect(StudentCalendar::activities($this->student))->last()['done'], $code);
        }
    }

    public function test_it_stays_done_when_staff_give_it_again_or_twice_in_the_same_month(): void
    {
        $title = $this->give('task:task_1');
        app(ActivityCompletionService::class)->complete($this->student->id, 'task_1', $title);

        AutomationActivities::take($this->class, 'task:task_1');
        $this->give('task:task_1', '2027-01-10');
        $this->assertSame([], $this->left());
        $this->assertSame(1, DB::table('activity_completions')->where('student_id', $this->student->id)->count());

        $copy = (array) DB::table('calendar_events')->where('title', $title)->first();
        unset($copy['id']);
        DB::table('calendar_events')->insert($copy);
        $this->assertSame([], $this->left());
    }

    public function test_what_was_done_on_ones_own_counts_when_the_class_gets_it_that_month(): void
    {
        app(ActivityCompletionService::class)->completeOwn($this->student->id, 'game-domino');
        $this->give('learn:game-domino');
        $this->assertSame([], $this->left());
    }

    /** Done on 20 January, it runs until 15 February: it doesn't come back with the new month. A new one does. */
    public function test_it_does_not_come_back_with_the_new_month_but_a_new_one_does(): void
    {
        $title = $this->give('task:task_1', '2027-01-15', '2027-02-15');
        Carbon::setTestNow('2027-01-20 10:00');
        app(ActivityCompletionService::class)->complete($this->student->id, 'task_1', $title);
        Carbon::setTestNow('2027-02-03 10:00');
        $this->assertSame([], $this->left());
        $this->assertContains('task_1', $this->get(route('education.educational_finance_department'))->assertOk()->viewData('completedActivities'));

        Carbon::setTestNow('2027-03-02 10:00');
        $this->give('task:task_1', '2027-03-01', '2027-03-31');
        $this->assertCount(1, $this->left());
    }

    /** In a month about another cause, a line asks whoever donates; it goes once they have said, also to stay. */
    public function test_the_question_about_the_charity_goes_once_it_is_answered(): void
    {
        $npos = DonationService::charities();
        $this->assertGreaterThan(1, $npos->count());
        Transfer::create(['user_id' => $this->student->id, 'sid' => '1', 'from_account' => 'x', 'account_number' => $npos[0]->account_number, 'beneficiary_name' => $npos[0]->name,
            'amount' => 160, 'type' => 'recurring', 'kind' => DonationService::KIND, 'status' => 'scheduled', 'start_date' => '2026-11-07', 'end_date' => '2027-03-31', 'next_run_at' => '2027-02-07', 'frequency' => 'monthly'])
            ->forceFill(['created_at' => '2026-11-07'])->save();
        \App\Models\ClassSpendingMonth::create(['class_id' => $this->class->id, 'month' => '2027-01', 'plan' => 1, 'number' => 5, 'spending4' => 'none', 'npo_id' => $npos[1]->id, 'others' => []]);

        $this->assertSame([__('npos.another_charity')], $this->left());
        $this->get(route('bank.transfer', ['to' => 'donation']))->assertOk()->assertSee(__('bank_ui.donation_keep', ['name' => ct('activities', $npos[0]->name)]));
        $this->post(route('bank.donation_change'), ['keep' => 1])->assertRedirect(route('dashboard'))->assertSessionHas('success');
        $this->assertSame([], $this->left());
        $this->assertSame($npos[0]->name, DonationService::active($this->student->id)->beneficiary_name);
    }
}
