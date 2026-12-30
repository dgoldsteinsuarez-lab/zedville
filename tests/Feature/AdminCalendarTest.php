<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\LearningActivityController;
use App\Models\EasyActivity;
use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\SchoolClass;
use App\Models\SchoolDomain;
use App\Models\User;
use App\Support\GiveDates;
use App\Support\Learning;
use App\Support\StudentCalendar;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * The Admin calendar with the students' design (Daniel, 2026-11-10: "Apply the new
 * calendar in Admin as well"): the school's activities that haven't ended, each with
 * the name and the last day the students see, its class and the screen it comes from;
 * what is added here ends on the last day chosen.
 */
class AdminCalendarTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-11-10 10:00:00');
    }

    private function classIn(string $sid, string $name, string $level = 'Rookie'): SchoolClass
    {
        // one grade per class, in the order they are made: the lists go by grade, then class
        $grade = Grade::create(['sid' => $sid, 'name' => 'Grade ' . (Grade::count() + 1), 'grade_level_id' => GradeLevel::where('name', $level)->firstOrFail()->id]);

        return SchoolClass::create(['sid' => $sid, 'name' => $name, 'grade_id' => $grade->id]);
    }

    /** As the Admin screens store it: the day after the last one. */
    private function event(SchoolClass $class, string $title, string $start, string $end, string $position = 'required'): void
    {
        DB::table('calendar_events')->insert(['sid' => $class->sid, 'classId' => $class->id, 'title' => $title, 'position' => $position,
            'start' => $start . ' 00:00:00', 'end' => $end . ' 00:00:00', 'created_at' => now(), 'updated_at' => now()]);
    }

    public function test_the_calendar_shows_the_schools_activities_as_the_students_see_them(): void
    {
        $a = $this->classIn('1', 'Class 6A');
        $b = $this->classIn('1', 'Class 6B');
        $this->event($a, 'easy-Where has this banknote been?', '2026-11-02', '2026-12-01');
        $this->event($b, 'easy-Where has this banknote been?', '2026-11-02', '2026-12-01');
        $this->event($a, 'Ended in October', '2026-10-01', '2026-11-01');
        $this->event($this->classIn('2', 'Another school'), 'Not this school', '2026-11-02', '2026-12-01');

        $response = $this->actingAs(User::factory()->create(['role' => 2, 'sid' => '1']))->get('/admin/calendar')->assertOk()
            ->assertSee('zvAdminCalendar', false)
            ->assertSee('Class 6A')
            ->assertDontSee('Another school');

        $rows = $response->viewData('calendar')['activities'];
        $this->assertSame([['Where has this banknote been?', 'easy', '2026-11-02', '2026-11-30', true, 'Class 6A'],
            ['Where has this banknote been?', 'easy', '2026-11-02', '2026-11-30', true, 'Class 6B']],
            array_map(fn ($row) => [$row['title'], $row['source'], $row['start'], $row['last'], $row['required'], $row['class']], $rows));
        $this->assertSame(['Class 6A', 'Class 6B'], array_column($response->viewData('calendar')['classes'], 'name'));
    }

    /** While every school is managed at once each class says its school, because two may have the same class; with one chosen, no need. */
    public function test_with_every_school_at_once_each_class_says_its_school(): void
    {
        [$one, $two] = array_map(fn ($name) => SchoolDomain::create(['school_name' => $name, 'school_code' => 'C-' . $name, 'school_domain' => strtolower($name) . '.test']), ['North', 'South']);
        $this->event($this->classIn((string) $one->id, '8A'), 'Class outing', '2026-11-12', '2026-11-14');
        $this->event($this->classIn((string) $two->id, '8A'), 'Class outing', '2026-11-12', '2026-11-14');
        $names = fn ($page) => [array_column($page['classes'], 'name'), array_column($page['activities'], 'class')];

        $page = $this->actingAs($admin = User::factory()->create(['role' => 1]))->get('/admin/calendar')->assertOk()->viewData('calendar');
        $this->assertSame([['North · 8A', 'South · 8A'], ['North · 8A', 'South · 8A']], $names($page));

        $page = $this->actingAs($admin)->withSession(['selected_school' => (string) $one->id])->get('/admin/calendar')->assertOk()->viewData('calendar');
        $this->assertSame([['8A'], ['8A']], $names($page));
    }

    /** What the page tells its script (window.zvAdminCalendarConfig). */
    private function config(User $user, string $address = '/admin/calendar'): array
    {
        $page = $this->actingAs($user)->withSession(['selected_school' => $user->isSuperAdmin() ? '1' : $user->sid])->get($address)->assertOk()->getContent();
        $this->assertSame(1, preg_match("/zvAdminCalendarConfig = JSON\.parse\('(.+?)'\)/", $page, $found));

        return json_decode(json_decode('"' . $found[1] . '"'), true);
    }

    /** «+ Add activity» shows what the class's level can be given, as the menu has it (App\Support\AdminMap): the investments were missing (2026-12-29). */
    public function test_add_activity_offers_what_the_level_of_the_class_can_be_given(): void
    {
        $give = $this->config(User::factory()->create(['role' => 1]))['give'];
        // level name => [page => its address]
        $of = GradeLevel::all()->mapWithKeys(fn ($level) => [$level->name => collect($give[$level->id])->flatMap(fn ($part) => $part[1])->mapWithKeys(fn ($page) => [$page[0] => $page[1]])]);
        $level = fn (string $name) => GradeLevel::where('name', $name)->value('id');

        $this->assertCount(5, $of);
        $this->assertSame(array_keys(LearningActivityController::SECTIONS), array_keys(LearningActivityController::NAMES));
        foreach (LearningActivityController::NAMES as $section => $name) {
            $has = $of->filter(fn ($pages) => $pages->has($name));
            $this->assertNotEmpty($has, $name);
            foreach ($has as $levelName => $pages) {
                $this->assertSame(route('admin.learning.index', $section) . '?level=' . $level($levelName), $pages[$name]);
            }
        }
        $with = fn (string $page) => $of->filter(fn ($pages) => $pages->has($page))->keys()->sort()->values()->all();
        $this->assertSame(['Advance', 'Advance Economist', 'Intermediate'], $with('Investments'));
        $this->assertSame(['Intermediate', 'Junior', 'Rookie'], $with('Maths'));
        $this->assertCount(5, $with('Holistonomy games'));
        $this->assertCount(5, $with('FinHero tasks'));
        $this->assertCount(5, $with('Referendums'));
        // what sets the level up isn't something to give a class
        $this->assertSame([[], []], [$with('Automation'), $with('Level features')]);

        // for whoever doesn't give activities, «+ Add» is a notice straight away
        $this->assertSame([], $this->config(User::factory()->create(['role' => 2, 'sid' => '1']))['give']);
        $this->assertSame([], $this->config(User::factory()->create(['role' => 3, 'sid' => '1']))['give']);
    }

    /** From the calendar, the page where it is given opens with the class and the day already chosen (2026-12-30). */
    public function test_from_the_calendar_the_first_day_is_the_one_that_was_pressed(): void
    {
        $super = User::factory()->create(['role' => 1]);
        $class = $this->classIn('1', 'Class 6A');
        $rookie = GradeLevel::where('name', 'Rookie')->value('id');
        $dates = fn (string $query) => $this->actingAs($super)->withSession(['selected_school' => '1'])
            ->get('/admin/finhero/activities?level=' . $rookie . '&class=' . $class->id . $query)->assertOk();

        $dates('&from=2026-11-16')->assertSee('value="2026-11-16"', false)->assertSee('value="2026-11-30"', false);
        // almost at the end of a month, until the end of the next one
        $dates('&from=2026-11-27')->assertSee('value="2026-11-27"', false)->assertSee('value="2026-12-31"', false);
        // a day that is over, or that isn't one, is today
        foreach (['&from=2026-10-02', '&from=hello', '&from[]=2026-11-16', '&from=2026-99-99', ''] as $query) {
            $dates($query)->assertSee('value="2026-11-10"', false)->assertSee('value="2026-11-30"', false);
        }
        $this->assertSame(['2026-11-10', '2026-11-30'], [GiveDates::first(), GiveDates::last()]);
        Carbon::setTestNow('2026-11-25 10:00:00');
        $this->assertSame(['2026-11-25', '2026-12-31'], [GiveDates::first(), GiveDates::last()]);
    }

    /** What an activity's window says: where it was given, and Edit and Delete only for whoever may change it. */
    public function test_each_activity_says_where_it_was_given_and_whether_you_can_change_it(): void
    {
        $classes = ['Rookie' => $this->classIn('1', 'Class 6A'), 'Advance' => $this->classIn('1', 'Class 11A', 'Advance')];
        $b = $this->classIn('1', 'Class 6B');
        EasyActivity::create(['type' => 'bank_transfer', 'title' => 'Pay a friend']);
        EasyActivity::create(['type' => 'word_match', 'title' => 'Shop words', 'language' => 'fr', 'content' => ['pairs' => [['le pain', 'bread'], ['le lait', 'milk'], ['le prix', 'price']]]]);
        $names = ['Emergency Fund' => 'Emergency Fund', 'Needs, Wants & Savings Match' => 'FinHero tasks', 'Monthly Donation' => 'Monthly Donation', 'Low spending activity' => 'Spending activities',
            'task-Budget Rule' => 'FinHero tasks', 'library-What money is' => 'Library', 'easy-Pay a friend' => 'Bank activities', 'easy-Where has this banknote been?' => 'Money Factory',
            'easy-Shop words' => 'Language activities (hybrid)'];
        // one of each kind that App\Support\Learning knows: until 2026-12-30 the PISA rounds, the conversations, the visits, the
        // investments and the newspapers were taken for notices, and changing their days left them without counting
        $pages = ['game' => 'Holistonomy games', 'maths' => 'Maths', 'graphs' => 'Economics (IB)', 'pisa' => 'PISA practice', 'talk' => 'Language School', 'city' => 'Discover the city',
            'invest' => 'Investments', 'news' => 'Kiosk'];
        $this->assertSame(Learning::KINDS, array_keys($pages));
        foreach ($pages as $kind => $name) {
            $names[$kind === 'pisa' ? 'pisa-bills' : array_key_first(Learning::all($kind))] = $name;
        }
        foreach ($names as $title => $name) {
            $this->event($classes[in_array($name, ['Economics (IB)', 'Investments'], true) ? 'Advance' : 'Rookie'], $title, '2026-11-02', '2026-12-01');
        }
        $this->event($b, 'A trip to the bank', '2026-11-12', '2026-11-13');

        $rows = fn (User $user) => collect($this->actingAs($user)->withSession(['selected_school' => '1'])->getJson(route('admin.calendar.activities'))->assertOk()->json())->keyBy('stored');
        $super = $rows(User::factory()->create(['role' => 1]));
        foreach ($names as $title => $name) {
            $this->assertSame([$name, false, true], [$super[$title]['page'][0], $super[$title]['notice'], $super[$title]['can']], $title);
            $this->assertStringEndsWith('level=' . GradeLevel::where('name', $super[$title]['class'] === 'Class 6A' ? 'Rookie' : 'Advance')->value('id'), $super[$title]['page'][1], $title);
        }
        $this->assertSame([true, null], [$super['A trip to the bank']['notice'], $super['A trip to the bank']['page'][1]]);

        // the School Admin changes any of the school's, but has no such pages; a tutor sees and changes only what is of their class
        $school = $rows(User::factory()->create(['role' => 2, 'sid' => '1']));
        $this->assertSame(['Emergency Fund', null, true], [...$school['Emergency Fund']['page'], $school['Emergency Fund']['can']]);
        $tutor = User::factory()->create(['role' => 3, 'sid' => '1']);
        $b->tutors()->attach($tutor->id);
        $this->assertSame(['A trip to the bank'], $rows($tutor)->keys()->all());
        $this->assertTrue($rows($tutor)['A trip to the bank']['can']);
    }

    /** Changing the days of any of them leaves it an activity, Required as before, with its name (it used to turn five of the kinds into notices). */
    public function test_changing_its_days_keeps_an_activity_an_activity(): void
    {
        $class = $this->classIn('1', 'Class 6A');
        foreach (Learning::KINDS as $kind) {
            $this->event($class, $title = $kind === 'pisa' ? 'pisa-bills' : array_key_first(Learning::all($kind)), '2026-11-02', '2026-12-01');
            $id = DB::table('calendar_events')->where('title', $title)->value('id');
            $this->actingAs(User::factory()->create(['role' => 2, 'sid' => '1']))
                ->putJson('/api/admin/calendar-events/' . $id, ['title' => 'Another name', 'class' => '', 'start' => '2026-11-02', 'end' => '2026-11-21'])->assertOk();
            $event = DB::table('calendar_events')->find($id);
            $this->assertSame([$title, 'required', '2026-11-21 00:00:00', (string) $class->id], [$event->title, $event->position, (string) $event->end, (string) $event->classId], $kind);
        }
    }

    /** Until 2026-12-30 a tutor could change, by its number, an activity of any class, also of another school. */
    public function test_nobody_changes_the_activities_of_a_class_that_is_not_theirs(): void
    {
        $own = $this->classIn('1', 'Class 6A');
        $other = $this->classIn('1', 'Class 6B');
        $abroad = $this->classIn('2', 'Class 7A');
        foreach ([$own, $other, $abroad] as $class) {
            $this->event($class, 'Emergency Fund', '2026-11-02', '2026-12-01');
        }
        $id = fn (SchoolClass $class) => DB::table('calendar_events')->where('classId', $class->id)->value('id');
        $new = ['title' => 'Emergency Fund', 'position' => 'required', 'start' => '2026-11-02', 'end' => '2026-11-21'];
        $notice = fn (SchoolClass $class) => ['title' => 'Bring a calculator', 'class' => (string) $class->id, 'start' => '2026-11-16', 'end' => '2026-11-17'];

        $tutor = User::factory()->create(['role' => 3, 'sid' => '1']);
        $own->tutors()->attach($tutor->id);
        $this->actingAs($tutor);
        foreach ([$other, $abroad] as $class) {
            $this->putJson('/api/admin/calendar-events/' . $id($class), $new)->assertForbidden();
            $this->deleteJson('/api/admin/calendar-events/' . $id($class))->assertForbidden();
            $this->postJson('/api/admin/calendar-events', $notice($class))->assertForbidden();
        }
        $this->putJson('/api/admin/calendar-events/' . $id($own), $new)->assertOk();
        $this->postJson('/api/admin/calendar-events', $notice($own))->assertCreated();
        // a notice of theirs doesn't go to somebody else's class either
        $mine = DB::table('calendar_events')->where('title', 'Bring a calculator')->value('id');
        $this->putJson('/api/admin/calendar-events/' . $mine, $notice($other))->assertForbidden();
        $this->assertEquals($own->id, DB::table('calendar_events')->where('id', $mine)->value('classId'));
        $this->assertSame([], array_diff(collect($this->getJson('/api/admin/calendar-events')->assertOk()->json())->pluck('classId')->map(fn ($c) => (int) $c)->all(), [$own->id]));

        // a School Admin, in every class of their school and in none of another
        $this->actingAs(User::factory()->create(['role' => 2, 'sid' => '1']));
        $this->putJson('/api/admin/calendar-events/' . $id($other), $new)->assertOk();
        $this->putJson('/api/admin/calendar-events/' . $id($abroad), $new)->assertForbidden();
        $this->deleteJson('/api/admin/calendar-events/' . $id($abroad))->assertForbidden();
        $this->postJson('/api/admin/calendar-events', $notice($abroad))->assertForbidden();
        $this->assertSame('2026-12-01 00:00:00', DB::table('calendar_events')->where('classId', $abroad->id)->value('end'));
    }

    /** What is given to a whole grade changes for all its classes: a tutor of only one of them looks, but doesn't touch. */
    public function test_a_tutor_changes_a_whole_grades_task_only_with_all_its_classes(): void
    {
        $a = $this->classIn('1', 'Class 6A');
        $b = SchoolClass::create(['sid' => '1', 'name' => 'Class 6B', 'grade_id' => $a->grade_id]);
        $super = User::factory()->create(['role' => 1]);
        $this->actingAs($super)->withSession(['selected_school' => '1'])->post('/admin/finhero/activities', ['type' => 'task', 'activity_key' => 'task_3', 'activity_name' => 'Budget Rule',
            'grade_id' => $a->grade_id, 'position' => 'required', 'start_date' => '2026-11-10', 'end_date' => '2026-11-30', 'is_active' => 1, 'salary' => 2000])->assertSessionHasNoErrors();
        $events = DB::table('calendar_events')->whereIn('classId', [$a->id, $b->id])->get();
        $this->assertCount(2, $events);

        $tutor = User::factory()->create(['role' => 3, 'sid' => '1']);
        $a->tutors()->attach($tutor->id);
        $new = ['title' => $events[0]->title, 'position' => 'optional', 'start' => '2026-11-10', 'end' => '2026-11-21'];
        $id = $events->firstWhere('classId', $a->id)->id;
        $this->actingAs($tutor)->putJson('/api/admin/calendar-events/' . $id, $new)->assertForbidden();
        $this->assertFalse($this->getJson(route('admin.calendar.activities'))->assertOk()->json('0.can'));

        $b->tutors()->attach($tutor->id);
        $this->actingAs($tutor->fresh())->putJson('/api/admin/calendar-events/' . $id, $new)->assertOk();
        $this->assertSame(['optional', 'optional'], DB::table('calendar_events')->whereIn('classId', [$a->id, $b->id])->pluck('position')->all());
    }

    /** A notice written while every school is managed at once had no school, and no calendar showed it (2026-12-30). */
    public function test_a_notice_belongs_to_the_school_of_its_class(): void
    {
        $class = $this->classIn('1', 'Class 6A');
        $this->actingAs(User::factory()->create(['role' => 1]))->withSession(['selected_school' => null])
            ->postJson('/api/admin/calendar-events', ['title' => 'Bring a calculator', 'class' => (string) $class->id, 'start' => '2026-11-16', 'end' => '2026-11-17'])->assertCreated();

        $this->assertSame('1', (string) DB::table('calendar_events')->value('sid'));
        $student = User::factory()->create(['role' => 4, 'sid' => '1', 'grade' => $class->id]);
        $this->assertSame(['Bring a calculator'], array_column(StudentCalendar::activities($student), 'title'));
        $this->actingAs(User::factory()->create(['role' => 2, 'sid' => '1']))->getJson(route('admin.calendar.activities'))->assertJsonPath('0.title', 'Bring a calculator');
    }

    public function test_after_a_change_the_page_gets_the_activities_again(): void
    {
        $this->event($this->classIn('1', 'Class 6A'), 'Budget review', '2026-11-09', '2026-11-14', 'optional');

        $this->actingAs(User::factory()->create(['role' => 2, 'sid' => '1']))->getJson(route('admin.calendar.activities'))->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.title', 'Budget review')
            ->assertJsonPath('0.source', 'calendar')
            ->assertJsonPath('0.last', '2026-11-13')
            ->assertJsonPath('0.required', false)
            ->assertJsonPath('0.class', 'Class 6A');
    }

    public function test_an_activity_added_here_ends_on_the_last_day_chosen(): void
    {
        $class = $this->classIn('1', 'Class 6A');

        // what the page sends for a last day of 20 November
        $this->actingAs(User::factory()->create(['role' => 2, 'sid' => '1']))->postJson('/api/admin/calendar-events', [
            'title' => 'Budget review', 'activitys' => null, 'activityType' => null, 'class' => (string) $class->id,
            'position' => 'required', 'repeat_activity' => false, 'start' => '2026-11-16', 'end' => '2026-11-21',
            'description' => null, 'backgroundColor' => '#e5484d', 'borderColor' => '#e5484d',
        ])->assertCreated();

        $this->getJson(route('admin.calendar.activities'))->assertJsonPath('0.start', '2026-11-16')->assertJsonPath('0.last', '2026-11-20');
        // the same days the students see
        $student = User::factory()->create(['role' => 4, 'sid' => '1', 'grade' => $class->id]);
        $this->assertSame(['2026-11-16', '2026-11-20'], [StudentCalendar::activities($student)[0]['start'], StudentCalendar::activities($student)[0]['last']]);
    }
}
