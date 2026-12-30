<?php

namespace Tests\Feature\Admin;

use App\Models\BankAccount;
use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\LoginQuestion;
use App\Models\Month;
use App\Models\Npo;
use App\Models\Petition;
use App\Models\Product;
use App\Models\SchoolClass;
use App\Models\SchoolDomain;
use App\Models\Transaction1;
use App\Models\User;
use App\Services\DonationService;
use App\Services\StudentRegistration;
use App\Support\AdminCalendar;
use App\Support\AdminMap;
use App\Support\ClassLabel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * The pages of the Admin for somebody who begins (Daniel, 2026-12-30): what most people come for is first, the rest is a closed
 * row that says what it is now, the long lists go in parts, and each page inside another has its title and the way back.
 */
class AdminPagesTest extends TestCase
{
    use RefreshDatabase;

    private SchoolDomain $school;

    protected function setUp(): void
    {
        parent::setUp();
        $this->school = SchoolDomain::create(['school_name' => 'Zedville Academy', 'school_code' => 'ZEDP', 'school_domain' => 'zedp.test']);
    }

    private function grade(string $name, ?string $level = 'Rookie'): Grade
    {
        return Grade::create(['sid' => $this->school->id, 'name' => $name, 'grade_level_id' => $level ? GradeLevel::where('name', $level)->value('id') : null]);
    }

    private function classOf(Grade $grade, string $name): SchoolClass
    {
        return SchoolClass::create(['sid' => $this->school->id, 'name' => $name, 'grade_id' => $grade->id]);
    }

    private function student(SchoolClass $class, string $name): User
    {
        return User::factory()->create(['role' => 4, 'sid' => $this->school->id, 'grade' => $class->id, 'name' => $name . ' Family', 'nickname' => $name]);
    }

    private function as(int $role, SchoolClass ...$classes): User
    {
        $user = User::factory()->create(['role' => $role, 'sid' => $this->school->id]);
        foreach ($classes as $class) {
            $class->tutors()->attach($user->id);
        }
        $this->actingAs($user)->withSession(['selected_school' => $this->school->id]);

        return $user;
    }

    public function test_grade_9_comes_before_grade_10_and_a_class_says_its_grade(): void
    {
        // the last one first, as nobody makes them in order
        [$ten, $nine] = [$this->grade('Grade 10'), $this->grade('Grade 9')];
        [$tenth, $second, $a] = [$this->classOf($ten, '10A'), $this->classOf($nine, 'B'), $this->classOf($nine, 'A')];
        $student = $this->student($a, 'Robin');
        $level = GradeLevel::where('name', 'Rookie')->value('id');
        $tutor = $this->as(3, $tenth, $second, $a);
        $this->get('admin/my-students')->assertOk()->assertSeeInOrder(['<strong>Grade 9 · A</strong>', '<strong>Grade 9 · B</strong>', '<strong>Grade 10 · 10A</strong>'], false);

        $this->as(1);
        $this->get('admin/grades')->assertOk()->assertSeeInOrder(['Grade 9', 'Grade 10']);
        $this->get('admin/grade')->assertOk()->assertSeeInOrder(['Grade 9', 'A', 'Grade 9', 'B', 'Grade 10', '10A']);
        $this->get('admin/levels/' . $level)->assertOk()->assertSeeInOrder(['<b>Grade 9 · A</b>', '<b>Grade 9 · B</b>', '<b>Grade 10 · 10A</b>'], false);
        $this->get('admin/staff')->assertOk()->assertSee($tutor->name)->assertSeeInOrder(['> Grade 9 · A', '> Grade 9 · B', '> Grade 10 · 10A'], false);
        $this->get(route('admin.school-month-settings'))->assertOk()->assertSeeInOrder(['Grade 9', 'Grade 10']);
        $this->getJson('admin/find?q=Robin')->assertOk()->assertJsonFragment(['s' => 'Student of Grade 9 · A']);
        // in the calendar, a name that says its grade goes alone: there is little room
        $this->assertSame(['Grade 9 · A', 'Grade 9 · B', '10A'], array_column(AdminCalendar::classes(), 'name'));
        $this->assertSame(['Grade 9 · A', 'Grade 9 · B', 'Grade 10 · 10A'], array_column(AdminCalendar::classes(), 'label'));
        // and in the message for the school, two classes «A» of different grades aren't the same
        $this->assertStringContainsString('Class Grade 9 · A: ', StudentRegistration::forSchool($this->school, StudentRegistration::classes($student), 'en')['body']);
        // a school admin sees Zedville as a student of a class
        $this->as(2);
        $this->get('admin/dashboard')->assertOk()->assertSee('<optgroup label="Grade 9 · A">', false);
    }

    public function test_what_the_classes_had_and_is_over_comes_last(): void
    {
        $grade = $this->grade('Grade 9');
        $classes = collect(['9A', '9B', '9C'])->map(fn ($name) => $this->classOf($grade, $name));
        $this->as(1);
        $days = [[today()->subDays(40), today()->subDays(10)], [today()->addDays(5), today()->addDays(9)], [today()->subDay(), today()]];
        foreach ($classes as $i => $class) {
            foreach (['mba', DonationService::KEY] as $key) {
                DB::table('mba_position')->insert(['sid' => $this->school->id, 'cid' => $class->id, 'user_id' => 1, 'activity_key' => $key, 'required' => 1, 'optional' => 0,
                    'start_date' => $days[$i][0]->toDateString(), 'end_date' => $days[$i][1]->toDateString(), 'created_at' => now(), 'updated_at' => now()]);
            }
            DB::table('finhero_activity_registry')->insert(['sid' => $this->school->id, 'cid' => $class->id, 'type' => 'task', 'activity_key' => 'task_19', 'activity_name' => 'Which is cheaper?',
                'position' => 'required', 'is_active' => $i !== 1, 'start_date' => $days[$i][0]->toDateString(), 'end_date' => $days[$i][1]->toDateString(), 'created_at' => now(), 'updated_at' => now()]);
        }
        foreach (['monthly-budget-activity', 'donation'] as $page) {
            $this->get('admin/education/' . $page)->assertOk()->assertSeeInOrder(['<td>Grade 9 · 9C</td>', 'On now', '<td>Grade 9 · 9B</td>', 'Coming', 'zv-over', '<td>Grade 9 · 9A</td>', $days[0][1]->format('j M Y'), 'Over'], false)
                ->assertDontSee('<th>#</th>', false)->assertDontSee('<th>School</th>', false); // the school is already at the top
        }
        // FinHero: the number that the guides use, and what the students don't see
        $this->get('admin/finhero/activities')->assertOk()->assertSee('Which is cheaper?<span class="zv-under">Task 19</span>', false)
            ->assertSeeInOrder(['Grade 9 · 9C', 'On now', 'Grade 9 · 9B', 'Hidden', 'Grade 9 · 9A', 'Over'])->assertDontSee('<th>Key</th>', false);
    }

    public function test_the_way_back_goes_to_a_page_one_can_open(): void
    {
        $class = $this->classOf($this->grade('Grade 8'), 'Class Alpha');
        $student = $this->student($class, 'Robin');

        $this->as(3, $class);
        $this->get('admin/my-students/' . $student->id)->assertOk()->assertSee('<h1 class="zv-title">Robin</h1>', false)
            ->assertSeeInOrder(['class="zvw-path"', '<a href="' . url('admin/my-students') . '">My students</a>', '</ol>'], false);
        $this->as(2);
        $this->get('admin/my-students/' . $student->id)->assertOk()->assertSeeInOrder(['class="zvw-path"', '<a href="' . url('admin/student') . '">Students</a>', '</ol>'], false);
    }

    public function test_a_grade_begins_with_its_classes_and_folds_what_they_share(): void
    {
        $grade = $this->grade('Grade 8');
        $this->as(1);
        $folded = ['Classes in this Grade', 'Class Alpha', 'Name and level', 'Language for this Grade', 'School year', 'Holidays', 'City Proposals', 'Its school'];

        $this->classOf($grade, 'Class Alpha');
        $page = $this->get(route('admin.grades.general-information', $grade->id))->assertOk()->assertSeeInOrder($folded)
            ->assertSee('Grade 8 · Rookie')->assertSee('No tutor yet:')->assertDontSee('has no level yet');
        $this->assertSame(0, preg_match('/<details class="zv-fold"[^>]*\sopen\b/', $page->getContent()), 'every row is closed when nothing waits');

        // without a level nothing works: the page says so, and the row that mends it is open
        $empty = $this->grade('Grade 9', null);
        $this->get(route('admin.grades.general-information', $empty->id))->assertSee('Grade 9 has no level yet')->assertSee('<details class="zv-fold" id="name-level"  open >', false);

        $this->get('admin/grades')->assertOk()->assertSeeInOrder(['All Grades', 'Grade 8', '+ Add Class', 'Grade 9', 'id="new"', 'id="move-up"', 'id="levels"'], false)->assertDontSee('id="new"  open', false);
        Grade::query()->delete();
        $this->get('admin/grades')->assertOk()->assertSee('id="new"  open', false); // the first grade of a school: its form is open
    }

    public function test_the_questions_of_the_day_go_month_by_month(): void
    {
        $this->as(1);
        LoginQuestion::query()->delete();
        [$first, $second] = Month::orderBy('id')->take(2)->pluck('id')->all();
        $level = GradeLevel::where('name', 'Rookie')->value('id');
        foreach ([[$first, 'What is a wage?'], [$second, 'What is a loan?']] as [$month, $question]) {
            LoginQuestion::create(['grade_level_id' => $level, 'month_id' => $month, 'question' => $question, 'type' => 'true_false']);
        }
        $this->get('admin/login-question')->assertOk()->assertSee('What is a wage?')->assertDontSee('What is a loan?');
        $this->get('admin/login-question?month=' . $second)->assertSee('What is a loan?')->assertDontSee('What is a wage?');
        $this->get('admin/login-question?month=all')->assertSee('What is a wage?')->assertSee('What is a loan?');
        $this->get('admin/login-question?search=loan')->assertSee('What is a loan?')->assertDontSee('What is a wage?'); // a search looks in every month
        $this->get('admin/login-question?search=nothing')->assertSee('No question here with those words.');
    }

    public function test_each_topic_of_the_economics_is_a_row_that_opens(): void
    {
        $class = $this->classOf($this->grade('Grade 11', 'Advance'), 'Class Beta');
        $this->as(3, $class);
        $html = $this->get(route('admin.learning.index', 'economics'))->assertOk()->assertSee('Open the topic you are teaching')->getContent();
        preg_match_all('/<details class="zv-fold zl-row[^>]*>/', $html, $rows);
        $this->assertGreaterThan(20, count($rows[0]));
        $this->assertCount(1, preg_grep('/\sopen\b/', $rows[0]), 'only one topic is open');

        // once a class has had a topic, the one after it is the open one
        $this->post(route('admin.learning.store', 'economics'), ['classes' => [$class->id], 'activities' => ['learn:graphs-' . $this->graphsOf($html)], 'position' => 'optional',
            'first' => now()->toDateString(), 'last' => now()->addDays(20)->toDateString()])->assertSessionHasNoErrors();
        $page = $this->get(route('admin.learning.index', 'economics'))->assertSee('Given to Grade 11 · Class Beta')->assertSee('Comes next');
        $this->assertMatchesRegularExpression('/id="next"[^>]*\sopen\b/', $page->getContent());
    }

    /** The first graphs activity of the page. */
    private function graphsOf(string $html): string
    {
        $this->assertSame(1, preg_match('/value="learn:graphs-([\w-]+)"/', $html, $found));

        return $found[1];
    }

    public function test_a_petition_is_answered_in_one_go(): void
    {
        $grade = $this->grade('Grade 8');
        [$alpha, $beta] = [$this->classOf($grade, 'Class Alpha'), $this->classOf($grade, 'Class Beta')];
        [$robin, $kim] = [$this->student($alpha, 'Robin'), $this->student($beta, 'Kim')];
        $ask = fn ($title, $who, $class = null) => Petition::create(['title' => $title, 'description' => 'x', 'created_by' => $who->id, 'sid' => $this->school->id, 'class_id' => $class?->id, 'grade_id' => $grade->id, 'status' => 'pending']);
        $benches = $ask('More benches', $robin, $alpha);
        $library = $ask('A longer library hour', $kim); // for the whole grade
        $ask('A plant in class', $kim, $beta);

        // the tutor of Alpha answers their class's and the whole grade's; of another class's student they only read the class
        $this->as(3, $alpha);
        $this->get('admin/petition')->assertOk()->assertSee('More benches')->assertSee('A longer library hour')->assertDontSee('A plant in class')
            ->assertSee('Robin')->assertSee('A student of Grade 8 · Class Beta')->assertDontSee('Kim')->assertSee('The whole Grade 8');
        $page = $this->get('admin/petition/show/' . $benches->id)->assertOk()->assertSee('Waiting for an answer');
        foreach (['approve', 'reject', 'close'] as $what) {
            $page->assertSee('formaction="' . url("admin/petition/$what/{$benches->id}") . '"', false); // one form: the answer goes with any button
        }
        $this->post('admin/petition/approve/' . $benches->id, ['tutor_feedback' => 'Good idea: two in the yard.'])->assertSessionHas('success');
        $this->assertSame(['approved', 'Good idea: two in the yard.'], array_values($benches->fresh()->only(['status', 'tutor_feedback'])));
        $this->post('admin/petition/close/' . $library->id, ['tutor_feedback' => 'The library has said yes.']);
        $this->assertSame(['closed', 'The library has said yes.'], array_values($library->fresh()->only(['status', 'tutor_feedback'])));

        // a school admin only reads them
        $this->as(2);
        $this->get('admin/petition')->assertOk()->assertSee('A plant in class')->assertDontSee('Delete this petition?');
        $this->get('admin/petition/show/' . $benches->id)->assertOk()->assertSee('Good idea: two in the yard.')->assertDontSee('formaction=', false);
    }

    public function test_the_account_of_a_student_has_their_name_and_every_tool(): void
    {
        $class = $this->classOf($this->grade('Grade 8'), 'Class Alpha');
        $other = $this->classOf($this->grade('Grade 9'), 'Class Beta');
        $robin = $this->student($class, 'Robin');
        $this->as(2);
        $page = $this->get('admin/student/details/' . $robin->id)->assertOk()
            ->assertSee('<h1 class="zv-title">Robin Family</h1>', false)->assertSee('Grade 8 · Class Alpha')->assertSee('Grade 9 · Class Beta')
            ->assertSee('What this student has done')->assertSee('See Zedville as this student')
            ->assertSee('Edit Profile')->assertSee('Reset Password')->assertSee('Open the page')->assertSee('Delete for good')->assertSee('Give extra money')
            ->assertDontSee('Movements of the account')->assertDontSee('Reset balance') // only the Super Admin corrects an account
            ->assertDontSee('Edinburgh')->assertDontSee('Student Details'); // an invented time zone that every student had
        foreach (['profile', 'bank', 'privacy'] as $tab) {
            $page->assertSee('id="' . $tab . '"', false);
        }
        $this->get('admin/my-students/' . $robin->id)->assertOk(); // «What this student has done»

        // the money of the tab: after saving, the page opens in the same tab again
        $page->assertSee('action="' . route('admin.salary-bonuses.store') . '#bank"', false);
        $this->post('admin/student/update-details/' . $robin->id, ['fullName' => 'Robin Family', 'school' => $this->school->id, 'grade' => $other->id, 'mascot' => '', 'address' => ''])->assertSessionHasNoErrors();
        $this->assertSame($other->id, (int) $robin->fresh()->grade);

        $this->as(1);
        $this->get('admin/student/details/' . $robin->id)->assertOk()->assertSee('Movements of the account')->assertSee('Reset balance')->assertSee('action="' . route('admin.ledger.reset') . '#bank"', false);
    }

    public function test_a_charity_is_added_and_changed_in_one_window(): void
    {
        $this->as(1);
        $npo = Npo::create(['name' => 'Sea Rescue', 'category' => 'Animals', 'slug' => 'sea-rescue', 'status' => 0, 'account_number' => '1111-2222-3333', 'sort_order' => 3]);
        $this->get('admin/npos')->assertOk()->assertSee('+ Add a charity')->assertSee('Sea Rescue')->assertSee('Hidden from the students')->assertSee('data-npo=', false)->assertDontSee('Slug');
        $this->get('admin/npo/edit/' . $npo->id)->assertRedirect('admin/npos'); // an old address that ended in an error
    }

    public function test_a_page_of_a_level_without_classes_says_so_and_where_they_are(): void
    {
        $level = fn (string $name) => (int) GradeLevel::where('name', $name)->value('id');
        $this->as(1);
        $nobody = 'has no class in the Junior.';
        // a school with nothing yet
        $this->get('admin/learning/games?level=' . $level('Junior'))->assertOk()->assertSee('Zedville Academy ' . $nobody)->assertSee('Make its grades and classes first')
            ->assertDontSee('There are no classes for this yet');

        $class = $this->classOf($this->grade('Grade 9'), 'A');
        foreach (['admin/learning/games', 'admin/education/emergency-fund-account', 'admin/education/spending-activity', 'admin/spending/automation'] as $page) {
            $this->get($page . '?level=' . $level('Junior'))->assertOk()->assertSee('Zedville Academy ' . $nobody)
                ->assertSee('Its classes are in the')->assertSee('<a href="' . url($page) . '?level=' . $level('Rookie') . '">Rookie</a>', false);
            $this->get($page . '?level=' . $level('Rookie'))->assertOk()->assertDontSee('has no class in the');
        }
        // where nobody is given anything, nothing is missing
        $this->get('admin/spending/shopping-lists?level=' . $level('Junior'))->assertOk()->assertDontSee($nobody);

        // every school's classes in one list: each says which school it is of
        $other = SchoolDomain::create(['school_name' => 'Riverside', 'school_code' => 'RIVP', 'school_domain' => 'rivp.test']);
        $grade = Grade::create(['sid' => $other->id, 'name' => 'Grade 9', 'grade_level_id' => $level('Rookie')]);
        SchoolClass::create(['sid' => $other->id, 'name' => 'A', 'grade_id' => $grade->id]);
        $this->assertSame(['Riverside · Grade 9 · A', 'Zedville Academy · Grade 9 · A'], ClassLabel::classes(null)->pluck('label')->all());
        $this->assertSame(['Grade 9 · A'], ClassLabel::classes($this->school->id)->pluck('label')->all());
    }

    public function test_the_accounts_say_the_class_and_lead_to_the_movements(): void
    {
        [$robin, $kim] = [$this->student($class = $this->classOf($this->grade('Grade 9'), 'A'), 'Robin'), $this->student($class, 'Kim')];
        foreach ([$robin, $kim] as $i => $student) {
            $account = BankAccount::create(['student_id' => $student->id, 'sid' => $this->school->id, 'student_name' => $student->name, 'student_email' => $student->email,
                'bank_name' => 'City Bank', 'primary_savings_account_number' => '123000-00000' . $i, 'card_number' => '200012345678900' . $i]);
            Transaction1::create(['user_id' => $student->id, 'sid' => $this->school->id, 'bank_account_id' => $account->id, 'transaction_date' => now(), 'description' => 'Salary of the month', 'type' => 'credit', 'category' => 'Salary', 'amount' => 3950, 'balance' => 3950]);
        }
        $this->as(1);
        $this->get('admin/accounts')->assertOk()->assertSeeInOrder(['Kim Family', 'Grade 9 · A', 'Card 2000 1234 5678 9001', 'Robin Family', '123000-000000', '3,950.00'])
            ->assertSee(url('admin/student/details/' . $robin->id) . '#bank', false);

        // undoing a payment: the students by their class, and only the chosen school's
        $this->get('admin/ledger')->assertOk()->assertSeeInOrder(['<optgroup label="Grade 9 · A">', 'Kim Family (Kim)', 'Robin Family (Robin)'], false);
        $this->get('admin/ledger?student_id=' . $robin->id)->assertOk()->assertSee('Current account of')->assertSee('Salary of the month')->assertSee('Set the balance by hand');
        $line = Transaction1::where('user_id', $robin->id)->value('id');
        $this->post(route('admin.ledger.reverse', $line), ['reason' => 'Paid twice by mistake'])->assertSessionHasNoErrors();
        $this->get('admin/ledger?student_id=' . $robin->id)->assertOk()->assertSee('Undone');
    }

    public function test_the_products_are_changed_with_words_and_what_is_wrong_is_said(): void
    {
        $this->as(1);
        foreach (['admin/education/city-mall', 'admin/education/supermarket', 'admin/education/city-mall-store'] as $page) {
            $this->get($page)->assertOk()->assertSee('>Change</button>', false)->assertSee('>Delete</button>', false)->assertSee('.then(zvSaved)', false)->assertDontSee('<th>ID</th>', false);
        }
        $pen = Product::create(['product_name' => 'Pen', 'type' => 'BookWorld', 'category' => 'School', 'price' => 1]);
        $this->postJson('admin/education/products-update/' . $pen->id, ['product_name' => '', 'type' => 'BookWorld', 'category' => 'School', 'price' => 'a lot'])->assertStatus(422)->assertJsonValidationErrors(['product_name', 'price']);
        $this->assertSame('Pen', $pen->fresh()->product_name);
    }
}
