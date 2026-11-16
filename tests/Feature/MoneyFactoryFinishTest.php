<?php

namespace Tests\Feature;

use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\SchoolClass;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Finish on the Money Factory's activities and on its banknote tracker (Daniel,
 * 2026-11-10: "add the finish button once done and be back to the previous page
 * when clicked"): shown once every answer is right, it goes back to the page the
 * student came from - kept through a reload or a change of language, and never
 * another site or the login page.
 */
class MoneyFactoryFinishTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-11-03 10:00:00');
    }

    private function student(): User
    {
        $grade = Grade::create(['sid' => '1', 'name' => 'Grade ' . uniqid(), 'grade_level_id' => GradeLevel::where('name', 'Rookie')->firstOrFail()->id]);
        $class = SchoolClass::create(['sid' => '1', 'name' => 'Class ' . uniqid(), 'grade_id' => $grade->id]);

        return User::factory()->create(['role' => 4, 'sid' => '1', 'grade' => $class->id]);
    }

    public function test_an_activity_finishes_on_the_page_the_student_came_from(): void
    {
        $calendar = route('education.calendar');
        $page = route('education.money-factory.activity', 'real-or-fake');

        $this->actingAs($this->student())->get($page, ['referer' => $calendar])->assertOk()
            ->assertViewHas('finishTo', $calendar)
            ->assertSee('href="' . $calendar . '" class="themeBtn zv-finish-btn"', false);

        // a new language brings the page back to itself: Finish still goes to the calendar
        $this->get($page, ['referer' => $page])->assertViewHas('finishTo', $calendar);
    }

    public function test_with_no_page_before_an_activity_finishes_at_the_money_factory(): void
    {
        $this->actingAs($this->student())->get(route('education.money-factory.activity', 'story-of-money'))
            ->assertOk()->assertViewHas('finishTo', route('education.money-factory'));
    }

    public function test_another_site_and_the_login_page_dont_count(): void
    {
        $page = route('education.money-factory.activity', 'real-or-fake');

        $this->actingAs($this->student())->get($page, ['referer' => 'https://example.com/education/calendar'])
            ->assertViewHas('finishTo', route('education.money-factory'));
        $this->get($page, ['referer' => url('/login')])
            ->assertViewHas('finishTo', route('education.money-factory'));
    }

    public function test_the_same_site_counts_when_it_came_through_https(): void
    {
        // the live site behind a proxy: the browser was on https, Laravel sees http
        $calendar = str_replace('http://', 'https://', route('education.calendar'));

        $this->actingAs($this->student())->get(route('education.money-factory.activity', 'real-or-fake'), ['referer' => $calendar])
            ->assertViewHas('finishTo', $calendar);
    }

    public function test_the_tracker_finishes_where_the_student_was_before_the_money_factory(): void
    {
        $calendar = route('education.calendar');
        $factory = route('education.money-factory');

        // the calendar's link to the task
        $this->actingAs($this->student())->get($factory . '?task=6', ['referer' => $calendar])
            ->assertOk()->assertViewHas('finishTo', $calendar);

        // back from one of the Money Factory's activities: still the calendar
        $this->get($factory, ['referer' => route('education.money-factory.activity', 'real-or-fake')])
            ->assertViewHas('finishTo', $calendar);
    }

    public function test_with_no_page_before_the_tracker_finishes_at_the_department(): void
    {
        $this->actingAs($this->student())->get(route('education.money-factory'))
            ->assertOk()->assertViewHas('finishTo', route('education.educational_finance_department'));
    }
}
