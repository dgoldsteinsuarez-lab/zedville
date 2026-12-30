<?php

namespace Tests\Feature\Tutor;

use App\Models\AssignmentExtension;
use App\Models\BankAccount;
use App\Models\EasyActivity;
use App\Models\Grade;
use App\Models\SchoolClass;
use App\Models\User;
use App\Services\ActivityCompletionService;
use App\Services\ActivityFineService;
use App\Services\AutomationActivities;
use App\Services\Finished;
use App\Services\LearningActivities;
use App\Support\LevelFeatures;
use App\Support\StudentCalendar;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Admin > More time (extensions), 2026-12-30: until then the tutor's new last day only held the fine back; the student
 * didn't see it, and a game or a mission done in those days didn't count (App\Support\MoreTime).
 */
class MoreTimeTest extends TestCase
{
    use RefreshDatabase;

    private SchoolClass $class;
    private User $tutor;
    private User $student;

    protected function setUp(): void
    {
        parent::setUp();
        LevelFeatures::flush();
        Carbon::setTestNow('2027-01-12 10:00');
        $this->class = $this->newClass('Class Alpha');
        $this->tutor = User::factory()->create(['role' => 3, 'sid' => '1']);
        $this->tutor->tutoredClasses()->attach($this->class->id);
        $this->student = $this->studentOf($this->class, ['name' => 'Ana', 'nickname' => null]);
    }

    private function newClass(string $name): SchoolClass
    {
        return SchoolClass::create(['sid' => '1', 'name' => $name, 'grade_id' => Grade::create(['sid' => '1', 'name' => 'Grade 9'])->id]);
    }

    private function studentOf(SchoolClass $class, array $with = []): User
    {
        $student = User::factory()->create($with + ['role' => 4, 'sid' => '1', 'grade' => $class->id, 'created_at' => '2026-10-01']);
        BankAccount::create(['student_id' => $student->id, 'sid' => '1', 'student_name' => 'S', 'student_email' => $student->email, 'card_pin' => '1234']);
        DB::table('bank_accounts')->where('student_id', $student->id)->update(['created_at' => '2026-10-01']);

        return $student;
    }

    /** Over for the class on 10 January, two days ago. */
    private function give(string $code, string $first = '2027-01-01', string $last = '2027-01-10', ?SchoolClass $class = null): int
    {
        $class ??= $this->class;
        AutomationActivities::give((object) ['id' => $class->id, 'sid' => '1', 'grade_id' => $class->grade_id], $code, 'required', Carbon::parse($first), Carbon::parse($last));

        return (int) DB::table('calendar_events')->where('classId', $class->id)->max('id');
    }

    private function moreTime(int $event, string $until, ?User $student = null)
    {
        return $this->actingAs($this->tutor)->post(route('admin.tutor.extensions.store'),
            ['student_id' => ($student ?? $this->student)->id, 'calendar_event_id' => $event, 'extended_to' => $until, 'reason' => 'Ill for a week']);
    }

    /** What the student's Dashboard still lists: title => last day. */
    private function left(?User $student = null): array
    {
        $lists = $this->actingAs($student ?? $this->student)->get(route('dashboard'))->assertOk()->viewData('activities');

        return collect($lists)->flatMap(fn ($list) => $list['items'])->pluck('date', 'title')->all();
    }

    public function test_the_student_sees_the_new_last_day_everywhere_and_the_class_keeps_its_own(): void
    {
        $event = $this->give('task:task_1');
        $title = \App\Support\CalendarTitle::forStudent(DB::table('calendar_events')->find($event)->title);
        $classmate = $this->studentOf($this->class);
        $this->assertSame([], $this->left());

        $this->moreTime($event, '2027-01-20')->assertRedirect(route('admin.tutor.extensions.index'))->assertSessionHas('success', "Ana has until 20 January for «{$title}».");

        $this->assertSame([$title => '2027-01-20'], $this->left());
        $this->assertSame('2027-01-20', StudentCalendar::activities($this->student)[0]['last']);
        $board = $this->get(route('education.educational_finance_department'))->assertOk();
        $this->assertSame(['2027-01-20'], $board->viewData('taskActivities')->pluck('end_date')->all());

        $this->assertSame([], $this->left($classmate));
        $this->assertSame('2027-01-10', StudentCalendar::activities($classmate)[0]['last']);
        $this->assertCount(0, $this->get(route('education.educational_finance_department'))->viewData('taskActivities'));

        // the day after it, it is gone for the student too
        Carbon::setTestNow('2027-01-21 10:00');
        $this->assertSame([], $this->left());
    }

    /** A game's own page and a mission ask whether the class has them today. */
    public function test_a_game_and_a_mission_done_in_the_extra_days_count(): void
    {
        $game = $this->give('learn:game-domino');
        $mission = EasyActivity::create(['type' => 'word_match', 'title' => 'A mission for the test', 'words' => "casa = house\nluz = light"]);
        $one = $this->give($mission->key());
        $activities = app(LearningActivities::class);
        $this->assertNull($activities->state($this->student, 'game-domino')->position);

        $this->moreTime($game, '2027-01-20');
        $this->moreTime($one, '2027-01-20');

        $state = $activities->state($this->student, 'game-domino');
        $this->assertSame(['required', '2027-01-20'], [$state->position, $state->until->toDateString()]);
        $this->assertSame(['2027-01-20'], LearningActivities::toDo($this->student)->pluck('until')->all());
        foreach (range(1, $state->needs) as $n) {
            $state = $activities->piece($this->student, 'game-domino', "piece-{$n}");
        }
        $this->assertTrue($state->done);

        $running = EasyActivity::runningFor($this->class->id, null, $this->student->id);
        $this->assertSame([['2027-01-20', '2027-01']], $running->map(fn ($activity) => [$activity->until, $activity->month()])->all());
        $this->assertCount(0, EasyActivity::runningFor($this->class->id));
        app(ActivityCompletionService::class)->complete($this->student->id, $mission->key(), $mission->calendarTitle());

        $this->assertEqualsCanonicalizing([$game, $one], Finished::ids($this->student));
        $this->assertSame([], $this->left());
        Carbon::setTestNow('2027-01-21 00:20');
        $this->assertSame([], app(ActivityFineService::class)->run(null, false)->all());
    }

    /** More time for one of a month's missions is for the choice: the student may do another one of them. */
    public function test_more_time_for_a_months_missions_is_for_all_of_them(): void
    {
        [$a, $b] = [EasyActivity::create(['type' => 'mf_history', 'title' => 'Mission Alpha']), EasyActivity::create(['type' => 'mf_history', 'title' => 'Mission Beta'])];
        $this->give($a->key());
        $event = $this->give($b->key());
        $page = $this->actingAs($this->tutor)->get(route('admin.tutor.extensions.index'))->assertOk();
        $this->assertSame(['Zedville mission: choose one'], $page->viewData('activities')->flatten(1)->pluck('title')->all());

        $this->moreTime($event, '2027-01-20');

        $this->assertSame(['Zedville mission: choose one' => '2027-01-20'], $this->left());
        $this->assertCount(2, EasyActivity::runningFor($this->class->id, null, $this->student->id));
    }

    /** Last month's Match with more time and this month's: what the student does first is last month's, and then this one's. */
    public function test_last_months_goes_first_and_this_months_is_still_to_do(): void
    {
        $january = $this->give('mba', '2027-01-04', '2027-01-31');
        Carbon::setTestNow('2027-02-03 10:00');
        $february = DB::table('calendar_events')->insertGetId((array) collect((array) DB::table('calendar_events')->find($january))->except('id')->merge(['start' => '2027-02-01', 'end' => '2027-03-01'])->all());
        $this->moreTime($january, '2027-02-10');
        $complete = fn () => app(ActivityCompletionService::class)->complete($this->student->id, 'mba', 'Needs, Wants & Savings Match');

        $this->assertTrue($complete());
        $this->assertSame([$january], Finished::ids($this->student));
        $this->assertTrue($complete());
        $this->assertEqualsCanonicalizing([$january, $february], Finished::ids($this->student));
        $this->assertFalse($complete());
    }

    public function test_the_tutor_chooses_among_what_can_have_more_time_and_can_take_it_back(): void
    {
        $event = $this->give('task:task_1');
        DB::table('calendar_events')->insert([
            ['sid' => '1', 'classId' => $this->class->id, 'title' => 'Bring your calculator', 'position' => 'free', 'start' => '2027-01-11', 'end' => '2027-01-13'],
            ['sid' => '1', 'classId' => $this->class->id, 'title' => 'exam-Final', 'position' => 'required', 'start' => '2027-01-11', 'end' => '2027-01-13'],
            ['sid' => '1', 'classId' => $this->class->id, 'title' => 'task-Next month', 'position' => 'required', 'start' => '2027-02-01', 'end' => '2027-03-01'],
        ]);
        $other = $this->newClass('Class Beta');
        $theirs = $this->studentOf($other);
        $else = $this->give('task:task_1', '2027-01-01', '2027-01-31', $other);

        $page = $this->actingAs($this->tutor)->get(route('admin.tutor.extensions.index', ['student' => $this->student->id, 'event' => $event]))->assertOk()
            ->assertSee('Grade 9 · Class Alpha')->assertSee('until 10 Jan')->assertSee('value="' . $event . '" selected', false)->assertSee('value="2027-01-19"', false)
            ->assertDontSee('Class Beta')->assertSee('Nobody yet.');
        $this->assertSame([$event], $page->viewData('activities')->flatten(1)->pluck('id')->all());

        // a day that isn't later, the activity of another class, a student of another tutor
        $this->tutor->tutoredClasses()->attach($other->id);
        $this->moreTime($else, '2027-01-31', $theirs)->assertSessionHasErrors(['extended_to' => 'The class has until 31 January: choose a later day.']);
        $this->moreTime($event, '2027-01-11')->assertSessionHasErrors('extended_to');
        $this->moreTime($else, '2027-02-05')->assertSessionHasErrors('calendar_event_id');
        $this->tutor->tutoredClasses()->detach($other->id);
        $this->moreTime($else, '2027-02-05', $theirs)->assertForbidden();
        $this->assertSame(0, AssignmentExtension::count());

        $this->moreTime($event, '2027-01-20');
        $this->get(route('admin.tutor.extensions.index'))->assertOk()->assertSeeInOrder(['Ana', '10 Jan', '20 Jan', 'Ill for a week', 'Take back']);
        $given = AssignmentExtension::firstOrFail();
        $stranger = User::factory()->create(['role' => 3, 'sid' => '1']);
        $this->actingAs($stranger)->delete(route('admin.tutor.extensions.destroy', $given))->assertForbidden();
        $this->assertContains('2027-01-20', $this->left());
        $this->actingAs($this->tutor)->delete(route('admin.tutor.extensions.destroy', $given))->assertRedirect(route('admin.tutor.extensions.index'));
        $this->assertNotContains('2027-01-20', $this->left());
    }
}
