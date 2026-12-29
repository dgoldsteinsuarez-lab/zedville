<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\LearningActivityController;
use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\SchoolClass;
use App\Models\User;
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

    private function classIn(string $sid, string $name): SchoolClass
    {
        $grade = Grade::create(['sid' => $sid, 'name' => 'Grade ' . uniqid(), 'grade_level_id' => GradeLevel::where('name', 'Rookie')->firstOrFail()->id]);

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

    /** «+ Add activity» lists the screens of the class's level, the same ones as the menu: the investments were missing (2026-12-29). */
    public function test_add_activity_offers_the_screens_of_the_level_menu(): void
    {
        $page = $this->actingAs(User::factory()->create(['role' => 1]))->withSession(['selected_school' => '1'])
            ->get('/admin/calendar')->assertOk()->getContent();
        $this->assertSame(1, preg_match("/zvAdminCalendarConfig = JSON\.parse\('(.+?)'\)/", $page, $found));
        $screens = collect(json_decode(json_decode('"' . $found[1] . '"'), true)['screens'])->keyBy(0);
        $ids = fn (string ...$names) => GradeLevel::whereIn('name', $names)->orderBy('id')->pluck('id')->all();

        $this->assertSame(array_keys(LearningActivityController::SECTIONS), array_keys(LearningActivityController::NAMES));
        foreach (LearningActivityController::NAMES as $section => $name) {
            $this->assertSame(route('admin.learning.index', $section), $screens[$name][1]);
        }
        $this->assertEqualsCanonicalizing($ids('Intermediate', 'Advance', 'Advance Economist'), $screens['Investments'][2]);
        $this->assertEqualsCanonicalizing($ids('Junior', 'Rookie', 'Intermediate'), $screens['Maths'][2]);
        $this->assertCount(5, $screens['Holistonomy games'][2]);
        $this->assertCount(2, $screens['Library']);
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
