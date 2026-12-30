<?php

namespace Tests\Feature\Tutor;

use App\Models\BankAccount;
use App\Models\EasyActivity;
use App\Models\FinheroLibraryModule;
use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\LearningProgress;
use App\Models\LoginQuestion;
use App\Models\LoginQuizAttempt;
use App\Models\SchoolClass;
use App\Models\Transfer;
use App\Models\User;
use App\Services\ActivityFineService;
use App\Services\DonationService;
use App\Services\StudentWork;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/** Daniel, 2026-12-26: "el tutor es importante y él ve todo": App\Services\StudentWork, My Students and "See Zedville as". */
class StudentWorkTest extends TestCase
{
    use RefreshDatabase;

    private SchoolClass $class;
    private User $tutor;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-12-20 10:00:00');
        $grade = Grade::create(['sid' => '1', 'name' => 'Grade', 'grade_level_id' => GradeLevel::where('name', 'Rookie')->value('id')]);
        $this->class = SchoolClass::create(['sid' => '1', 'grade_id' => $grade->id, 'name' => 'Class A']);
        $this->tutor = $this->tutorOf($this->class);
    }

    private function tutorOf(SchoolClass $class): User
    {
        $tutor = User::factory()->create(['role' => 3, 'sid' => $class->sid]);
        $tutor->tutoredClasses()->attach($class->id);

        return $tutor;
    }

    private function student(array $with = [], string $since = '2026-10-01'): User
    {
        $student = User::factory()->create($with + ['role' => 4, 'sid' => '1', 'grade' => $this->class->id, 'created_at' => $since]);
        BankAccount::create(['student_id' => $student->id, 'sid' => '1', 'student_name' => $student->name, 'student_email' => $student->email, 'card_pin' => '1234', 'created_at' => $since]);
        DB::table('bank_accounts')->where('student_id', $student->id)->update(['created_at' => $since]);

        return $student;
    }

    /** On the class's calendar; $last is its last day. */
    private function give(string $title, string $position, string $first, string $last): int
    {
        return DB::table('calendar_events')->insertGetId(['sid' => '1', 'classId' => $this->class->id, 'title' => $title, 'position' => $position,
            'start' => $first, 'end' => Carbon::parse($last)->addDay(), 'created_at' => $first, 'updated_at' => $first]);
    }

    private function done(User $student, int $event, string $key, string $when = '2026-12-10 09:00'): void
    {
        DB::table('activity_completions')->insert(['student_id' => $student->id, 'activity_id' => $event, 'activity_type' => $key, 'completed_at' => $when]);
    }

    public function test_the_tutor_reads_the_month_as_the_fine_does(): void
    {
        [$a, $b] = EasyActivity::limit(2)->get()->all();
        $this->give($a->calendarTitle(), 'required', '2026-12-01', '2026-12-31');
        $mission = $this->give($b->calendarTitle(), 'required', '2026-12-01', '2026-12-31');
        $this->give('Emergency Fund', 'required', '2026-12-01', '2026-12-31');
        $this->give(DonationService::ACTIVITY, 'required', '2026-12-01', '2026-12-31');
        $library = $this->give('library-Introduction to Banking', 'required', '2026-12-01', '2026-12-31');
        $task = $this->give('task-Classify Your Salary', 'required', '2026-12-01', '2026-12-15');
        $late = $this->give('task-Budget Rule', 'required', '2026-12-01', '2026-12-15');
        $given = $this->give('task-Budget Calculations', 'required', '2026-12-01', '2026-12-15');
        $this->give('game-domino', 'required', '2026-12-28', '2026-12-31');
        $extra = $this->give('game-routes', 'optional', '2026-12-01', '2026-12-31');
        $this->give('task-Which is cheaper?', 'required', '2026-11-01', '2026-11-30');   // another month's

        $ana = $this->student();
        $this->done($ana, $mission, $b->key());
        $this->done($ana, $task, 'task_1');
        $this->done($ana, $extra, 'game-routes');
        DB::table('bank_accounts')->where('student_id', $ana->id)->update(['is_open_emergency_account' => 1]);
        Transfer::create(['user_id' => $ana->id, 'sid' => '1', 'from_account' => 'Current Account', 'account_number' => '1', 'beneficiary_name' => 'Animal Shelter',
            'amount' => 160, 'type' => 'recurring', 'kind' => DonationService::KIND, 'status' => 'scheduled', 'start_date' => '2026-12-01', 'end_date' => '2027-06-30', 'frequency' => 'monthly']);
        DB::table('activity_fines')->insert(['student_id' => $ana->id, 'calendar_event_id' => $late, 'activity_title' => 'task-Budget Rule', 'run_start' => '2026-12-01',
            'run_end' => '2026-12-16', 'amount' => 50]);
        DB::table('assignment_extensions')->insert(['sid' => '1', 'calendar_event_id' => $given, 'student_id' => $ana->id, 'extended_to' => '2026-12-23', 'reason' => 'ill', 'granted_by' => $this->tutor->id]);
        $leo = $this->student([], '2026-12-18');   // came when some had ended

        $month = StudentWork::month(User::whereIn('id', [$ana->id, $leo->id])->get());
        $states = fn (User $student) => $month[$student->id]->pluck('state', 'title')->all();
        $this->assertSame([
            'Budget Calculations' => 'extended', 'Budget Rule' => 'fined', 'Classify Your Salary' => 'done', 'Emergency Fund' => 'done', 'Holistonomy: The domino effect' => 'later',
            'Holistonomy: Trade routes' => 'done', 'Introduction to Banking' => 'open', 'Monthly donation' => 'done', 'Zedville mission' => 'done',
        ], collect($states($ana))->sortKeys()->all());
        $this->assertSame(['joined', 'joined', 'joined'], array_values(array_intersect_key($states($leo), array_flip(['Budget Calculations', 'Budget Rule', 'Classify Your Salary']))));
        $this->assertSame(['required' => 8, 'required_done' => 4, 'optional' => 1, 'optional_done' => 1, 'late' => 1], StudentWork::counts($month[$ana->id]));

        // the same as the fine and the Money Market: what has begun, isn't done and is Required
        foreach ([$ana, $leo] as $student) {
            $this->assertEqualsCanonicalizing(app(ActivityFineService::class)->pending($student)->map(fn ($event) => (int) $event->id)->all(),
                $month[$student->id]->filter(fn ($one) => $one->required && !in_array($one->state, ['done', 'later'], true))->pluck('event')->all());
        }
        // a mission given again keeps its event: what was done before doesn't count
        DB::table('activity_completions')->where('activity_id', $mission)->update(['completed_at' => '2026-11-20']);
        $this->assertSame('open', StudentWork::month(collect([$ana]))[$ana->id]->firstWhere('title', 'Zedville mission')->state);
        $this->assertNotNull($library);
    }

    public function test_the_list_of_a_class_takes_the_same_queries_for_two_students_as_for_twelve(): void
    {
        $this->give('task-Budget Rule', 'required', '2026-12-01', '2026-12-31');
        $queries = function () {
            DB::flushQueryLog();
            DB::enableQueryLog();
            StudentWork::month(User::where('role', 4)->where('grade', $this->class->id)->get());

            return count(DB::getQueryLog());
        };
        $this->student();
        $this->student();
        $two = $queries();
        for ($i = 0; $i < 10; $i++) {
            $this->student();
        }
        $this->assertSame($two, $queries());
    }

    public function test_my_students_says_who_is_late_and_when_each_one_came(): void
    {
        $done = $this->give('task-Budget Rule', 'required', '2026-12-01', '2026-12-15');
        $this->give('task-Budget Calculations', 'required', '2026-12-01', '2026-12-15');
        $ana = $this->student(['nickname' => 'Ana', 'loginTime' => '2026-12-19 08:00']);
        $this->done($ana, $done, 'task_3');

        $this->actingAs($this->tutor)->get(route('admin.tutor.my-students'))->assertOk()
            ->assertSee('1 of 2')->assertSee('1 not done in time')->assertSee('yesterday');
    }

    public function test_the_page_of_a_student_has_everything_they_have_done(): void
    {
        $student = $this->student(['nickname' => 'Ana', 'loginTime' => '2026-12-20 08:00']);
        $module = FinheroLibraryModule::create(['module_key' => 'task_1', 'title' => 'Introduction to Budget', 'sort_order' => 1]);
        foreach (range(1, 9) as $n) {
            $module->questions()->create(['question_text' => "Question {$n}", 'sort_order' => $n]);
        }
        $event = $this->give('library-' . $module->title, 'required', '2026-12-01', '2026-12-31');
        $this->give('task-Budget Rule', 'required', '2026-12-01', '2026-12-31');
        $this->done($student, $event, 'library_task_1');
        DB::table('finhero_student_points')->insert(['student_id' => $student->id, 'month' => 12, 'year' => 2026, 'academic_year' => '2026-2027', 'source_type' => 'library',
            'source_key' => (string) $module->id, 'points_earned' => 8, 'earned_at' => now()]);
        $this->done($student, 0, 'own:maths-percent');
        LearningProgress::create(['student_id' => $student->id, 'activity' => 'maths-percent', 'pieces' => ['1' => ['2026-12-10 09:00:00', true], '2' => ['2026-12-10 09:00:00', false]], 'completed_at' => now()]);
        LearningProgress::create(['student_id' => $student->id, 'activity' => 'game-domino', 'pieces' => ['gas' => ['2026-12-11 09:00:00', true]]]);
        $question = LoginQuestion::create(['question' => 'What is a budget?', 'type' => 'mcq']);
        [$wrong] = [$question->options()->create(['option_text' => 'A bank', 'is_correct' => false]), $question->options()->create(['option_text' => 'A plan for your money', 'is_correct' => true])];
        LoginQuizAttempt::create(['user_id' => $student->id, 'question_id' => $question->id, 'option_id' => $wrong->id, 'is_correct' => false]);

        $this->actingAs($this->tutor)->get(route('admin.tutor.my-students.show', $student->id))->assertOk()
            ->assertSee('Last visit: <strong>today</strong>', false)
            ->assertSee('Everything Ana has done')->assertSee($module->title)->assertSee('8/9 right')->assertSee('1 of 2 right at the first try')
            ->assertSee('begun: 1 of 3')->assertSee('0 of 1 right')
            ->assertSee('What is a budget?')->assertSee('A plan for your money')
            ->assertSee('See Zedville as Ana')->assertSee('Budget Rule')->assertSee('Not yet')
            // one click: the student and the activity are already chosen
            ->assertSee(e(route('admin.tutor.extensions.index', ['student' => $student->id, 'event' => DB::table('calendar_events')->where('title', 'task-Budget Rule')->value('id')])), false);

        $this->actingAs($this->tutor)->get(route('admin.tutor.extensions.index', ['student' => $student->id, 'event' => $event]))->assertOk()
            ->assertSee('value="' . $student->id . '" selected', false)->assertSee('value="' . $event . '" selected', false)
            // a week after the class's last day: a week from today wasn't more time
            ->assertSee('value="2027-01-07"', false);
    }

    public function test_a_tutor_sees_zedville_as_their_own_student_and_comes_back_to_the_page(): void
    {
        $student = $this->student();
        $this->actingAs($this->tutor)->post(route('admin.impersonate.start', $student))->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($student);
        $this->assertDatabaseHas('impersonation_logs', ['impersonator_id' => $this->tutor->id, 'impersonated_id' => $student->id]);
        // nothing can be changed
        $this->postJson('/profile/save-mood', ['mood' => 'happy'])->assertForbidden();

        $this->post('/impersonate/stop')->assertRedirect(route('admin.tutor.my-students.show', $student->id));
        $this->assertAuthenticatedAs($this->tutor);
    }

    public function test_a_tutor_sees_neither_the_students_of_another_class_nor_the_staff_as_themselves(): void
    {
        $other = SchoolClass::create(['sid' => '1', 'grade_id' => $this->class->grade_id, 'name' => 'Class B']);
        $theirs = User::factory()->create(['role' => 4, 'sid' => '1', 'grade' => $other->id]);
        foreach ([$theirs, $this->tutorOf($this->class), User::factory()->create(['role' => 2, 'sid' => '1']), User::factory()->create(['role' => 1])] as $person) {
            $this->actingAs($this->tutor)->post(route('admin.impersonate.start', $person))->assertForbidden();
            $this->assertAuthenticatedAs($this->tutor);
        }
        $this->get(route('admin.tutor.my-students.show', $theirs->id))->assertForbidden();
    }
}
