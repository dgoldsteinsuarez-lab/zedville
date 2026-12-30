<?php

namespace Tests\Feature\Admin;

use App\Models\ClassSpendingMonth;
use App\Models\EasyActivity;
use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\SchoolClass;
use App\Models\SchoolDomain;
use App\Models\SchoolMonthSetting;
use App\Models\User;
use App\Services\AutomationActivities;
use App\Services\ClassMonths;
use App\Services\SpendingAutomation;
use App\Support\AdminMap;
use App\Support\CalendarTitle;
use App\Support\Learning;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * What a class has month by month, with what the Automation will give it (Daniel, 2026-12-30: «when giving an activity in Admin,
 * if there is an Automation, instead of showing the calendar, I should be able to also see the automation activities»): on the
 * page of each level, in every form that gives something and in the Calendar. App\Services\ClassMonths.
 */
class ClassMonthsTest extends TestCase
{
    use RefreshDatabase;

    private SchoolDomain $school;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-11-02 10:00:00');
        $this->school = $this->school('Zedville Academy');
    }

    private function school(string $name): SchoolDomain
    {
        $school = SchoolDomain::create(['school_name' => $name, 'school_code' => 'Z' . strtoupper(uniqid()), 'school_domain' => uniqid() . '.test']);
        SchoolMonthSetting::create(['school_id' => $school->id, 'start_month' => 9, 'end_month' => 6]);

        return $school;
    }

    private function grade(string $name, string $level = 'Rookie', ?SchoolDomain $school = null): Grade
    {
        return Grade::create(['sid' => $school->id ?? $this->school->id, 'name' => $name, 'grade_level_id' => GradeLevel::where('name', $level)->value('id')]);
    }

    private function classOf(Grade $grade, string $name): SchoolClass
    {
        $class = SchoolClass::create(['sid' => $grade->sid, 'name' => $name, 'grade_id' => $grade->id]);
        User::factory()->create(['role' => 4, 'sid' => $grade->sid, 'grade' => $class->id]);

        return $class->load('grade.level');
    }

    private function person(int $role, ?SchoolDomain $school = null): User
    {
        return User::factory()->create(['role' => $role, 'sid' => $school->id ?? $this->school->id]);
    }

    private function byHand(SchoolClass $class, string $title, string $first, string $last, string $position = 'optional'): void
    {
        DB::table('calendar_events')->insert(['sid' => $class->sid, 'classId' => $class->id, 'title' => $title, 'position' => $position,
            'start' => $first . ' 00:00:00', 'end' => Carbon::parse($last)->addDay()->toDateString() . ' 00:00:00', 'created_at' => now(), 'updated_at' => now()]);
    }

    private function names(object $month): array
    {
        return $month->groups[0]->items->pluck('name')->all();
    }

    public function test_the_automation_shows_its_months_before_the_calendar_has_them(): void
    {
        $class = $this->classOf($this->grade('Grade 9'), '9A');
        SpendingAutomation::turnOn($class, 1, now()->startOfMonth(), null, 'first', 45);
        $months = ClassMonths::of(collect([$class]));

        $this->assertSame(['2026-11', '2026-12', '2027-01', '2027-02', '2027-03', '2027-04', '2027-05', '2027-06'], $months->keys()->all());
        // January isn't on the calendar yet, but here it has all that its row says, with the name the calendar will give it
        $row = ClassSpendingMonth::where('class_id', $class->id)->where('month', '2027-01')->first();
        $this->assertSame(0, DB::table('calendar_events')->where('classId', $class->id)->where('start', '>=', '2027-01-01')->count());
        $this->assertNotEmpty($row->others);
        $titles = collect($row->others)->keys()->map(fn ($code) => AutomationActivities::calendarTitle($code))->filter(); // the Library's modules aren't in the tests
        $this->assertNotEmpty($titles);
        foreach ($titles as $title) {
            $this->assertContains(CalendarTitle::forStudent($title), $this->names($months['2027-01']), $title);
        }
        if ($row->activity) {
            $this->assertContains($row->activity->title, $this->names($months['2027-01']));
        }
        $this->assertTrue($months['2027-01']->groups[0]->items->where('kind', '!=', 'ref')->every(fn ($item) => $item->automatic && !$item->last));
        $this->assertFalse($months['2027-01']->groups[0]->given);

        // this month is on the calendar: each activity once, from the Automation and with its last day
        $now = $months['2026-11']->groups[0];
        $this->assertTrue($now->given);
        $onCalendar = DB::table('calendar_events')->where('classId', $class->id)->pluck('title');
        $this->assertSame($onCalendar->count(), $now->items->whereNotNull('title')->count());
        $this->assertTrue($now->items->whereNotNull('title')->where('kind', '!=', 'ref')->every(fn ($item) => $item->automatic && $item->last->toDateString() === '2026-11-30'));
        // and what each thing is marked with in the lists to choose from
        $marks = ClassMonths::automatic($months);
        $this->assertContains('January', $marks[$titles->first()]);
    }

    public function test_what_is_given_by_hand_and_what_is_taken_out_by_hand(): void
    {
        $class = $this->classOf($this->grade('Grade 9'), '9A');
        SpendingAutomation::turnOn($class, 1, now()->startOfMonth());
        $planned = ClassSpendingMonth::where('class_id', $class->id)->get()->flatMap(fn ($row) => array_keys((array) $row->others));
        $game = collect(Learning::all('game'))->first(fn ($one) => !$planned->contains('learn:' . $one->key))->key; // one that the plan doesn't have
        $this->byHand($class, $game, '2026-11-20', '2026-12-10');
        $this->byHand($class, 'Bring your calculator', '2026-11-20', '2026-12-10'); // a notice isn't an activity
        $gone = ClassMonths::of(collect([$class]))['2026-11']->groups[0]->items->first(fn ($item) => $item->automatic && $item->title);
        DB::table('calendar_events')->where('classId', $class->id)->where('title', $gone->title)->delete();

        $months = ClassMonths::of(collect([$class]));
        foreach (['2026-11', '2026-12'] as $month) { // it runs in both
            $mine = $months[$month]->groups[0]->items->firstWhere('title', $game);
            $this->assertFalse($mine->automatic);
            $this->assertFalse($mine->required);
            $this->assertSame('2026-12-10', $mine->last->toDateString());
        }
        $this->assertNull($months['2027-01']->groups[0]->items->firstWhere('title', $game));
        $this->assertNotContains('Bring your calculator', $this->names($months['2026-11']));
        $this->assertNotContains($gone->name, $this->names($months['2026-11']));
    }

    public function test_the_classes_that_have_the_same_are_together(): void
    {
        $grade = $this->grade('Grade 9');
        [$a, $b, $c] = [$this->classOf($grade, '9A'), $this->classOf($grade, '9B'), $this->classOf($grade, '9C')];
        SpendingAutomation::turnOn($a, 1, now()->startOfMonth()->addMonth());
        SpendingAutomation::turnOn($b, 1, now()->startOfMonth()->addMonth());
        $december = ClassMonths::of(collect([$a, $b, $c]))['2026-12'];
        $this->assertSame([['9A', '9B'], ['9C']], $december->groups->map(fn ($group) => $group->classes->pluck('name')->all())->all());
        $this->assertSame([1, null], $december->groups->pluck('plan')->all());

        // for the whole grade, as the Library and the FinHero tasks are given; and for the classes ticked
        $super = $this->person(1);
        $see = fn (string $query) => $this->actingAs($super)->withSession(['selected_school' => $this->school->id])->get('/admin/class-months?' . $query)->assertOk();
        $see('grade=' . $grade->id . '&month=2026-12')->assertSee('What these 3 classes have')->assertSee('9A, 9B')->assertSee('Automation, plan 1')
            ->assertSee('data-month="2026-12" aria-pressed="true"', false)->assertSee('The Automation puts them on the calendar on the first day of December.');
        $see('class=' . $c->id)->assertSee('What Grade 9 · 9C has')->assertSee('Nothing this month yet.')->assertDontSee('Automation, plan');
        $see('every=1')->assertSee('What these 3 classes have');
        $this->get('/admin/class-months')->assertNotFound();
    }

    public function test_the_holidays_say_so(): void
    {
        $class = $this->classOf($this->grade('Grade 9'), '9A');
        DB::table('school_holidays')->insert(['school_id' => $this->school->id, 'name' => 'Long break', 'start_date' => '2026-12-01', 'end_date' => '2026-12-31', 'created_at' => now(), 'updated_at' => now()]);
        SpendingAutomation::turnOn($class, 1, now()->startOfMonth());
        $this->assertSame('Holidays', ClassMonths::of(collect([$class]))['2026-12']->groups[0]->away);
        $this->actingAs($this->person(1))->get('/admin/class-months?class=' . $class->id . '&month=2026-12')->assertSee('Holidays: the Automation gives nothing this month.');
    }

    public function test_nobody_sees_the_months_of_a_class_that_is_not_theirs(): void
    {
        [$mine, $other] = [$this->classOf($grade = $this->grade('Grade 9'), '9A'), $this->classOf($grade, '9B')];
        $far = $this->classOf($this->grade('Grade 9', 'Rookie', $school = $this->school('Another School')), '9Z');
        $tutor = $this->person(3);
        $mine->tutors()->attach($tutor->id);

        $this->actingAs($tutor)->get('/admin/class-months?class=' . $mine->id . ',' . $other->id . ',' . $far->id)->assertOk()->assertSee('What Grade 9 · 9A has')->assertDontSee('Change its months');
        $this->get('/admin/class-months?class=' . $other->id)->assertOk()->assertDontSee('9B');
        $this->actingAs($this->person(2))->get('/admin/class-months?class=' . $other->id . ',' . $far->id)->assertSee('What Grade 9 · 9B has');
        // the Super Admin, in the school that is being managed
        $this->actingAs($super = $this->person(1))->withSession(['selected_school' => $this->school->id])->get('/admin/class-months?class=' . $far->id)->assertDontSee('9Z');
        $this->actingAs($super)->withSession(['selected_school' => $school->id])->get('/admin/class-months?class=' . $far->id)->assertSee('What Grade 9 · 9Z has');
        $this->actingAs(User::where('role', 4)->first())->get('/admin/class-months?class=' . $mine->id)->assertStatus(403);
    }

    public function test_it_is_wherever_something_is_given_and_on_the_page_of_each_level(): void
    {
        $class = $this->classOf($this->grade('Grade 9'), '9A');
        $this->classOf($this->grade('Grade 12', 'Advance Economist'), '12A');
        SpendingAutomation::turnOn($class, 2, now()->startOfMonth()->addMonth());
        $this->actingAs($super = $this->person(1))->withSession(['selected_school' => $this->school->id]);

        $level = $class->grade->grade_level_id;
        $this->get('/admin/levels/' . $level)->assertOk()->assertSee('Begins in December'); // a new class: its Month 1 is the plan's first one
        SchoolClass::whereKey($class->id)->update(['first_month' => null]);
        $this->get('/admin/levels/' . $level)->assertOk()->assertSee('Automation from December')->assertSee('What Grade 9 · 9A has')->assertSee('Automation, plan 2');
        EasyActivity::create(['type' => 'word_match', 'title' => 'Words of the bank', 'language' => 'es', 'content' => ['pairs' => [['banco', 'bank']]]]);
        $pages = 0;
        foreach (AdminMap::toGive($super) as $id => $parts) {
            foreach ($parts as [, $some]) {
                foreach ($some as [$name, $url]) {
                    // the pages of a level that has no class say that instead; and a referendum opens by itself
                    if ($name !== AdminMap::name('referendums') && in_array((int) $id, [$level, (int) GradeLevel::where('name', 'Advance Economist')->value('id')], true)) {
                        $this->assertStringContainsString('data-class-months="' . route('admin.class-months') . '"', $this->get($url)->assertOk()->getContent(), $name . ' ' . $url);
                        $pages++;
                    }
                }
            }
        }
        $this->assertGreaterThan(20, $pages);

        // in the Calendar, «+ Add activity» has it, and the months to come say that there is more
        $calendar = $this->get('/admin/calendar')->assertOk()->assertSee('In :month the Automation gives more to :classes: see it')->viewData('calendar');
        $this->assertSame(['2026-12', '2027-06'], [$calendar['classes'][0]['from'], $calendar['classes'][0]['until']]);
    }
}
