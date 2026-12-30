<?php

namespace Tests\Feature\Admin;

use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\SchoolClass;
use App\Models\SchoolDomain;
use App\Models\StudentBadgeRecord;
use App\Models\User;
use App\Services\BadgeCalculatorService;
use App\Support\SchoolYear;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * A badge is put right on the student's page, by the school admin or the super admin: the month is counted again, or its badge is
 * set by hand, and the points of the school year follow. The page that did it before never loaded (App\Services\BadgeCorrection).
 */
class BadgeCorrectionTest extends TestCase
{
    use RefreshDatabase;

    private User $student;
    private SchoolClass $class;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-12-15 10:00:00');
        $school = SchoolDomain::create(['school_name' => 'Zedville Academy', 'school_code' => 'ZEDB', 'school_domain' => 'zedb.test']);
        $grade = Grade::create(['sid' => $school->id, 'name' => 'Grade 8', 'grade_level_id' => GradeLevel::where('name', 'Rookie')->value('id')]);
        $this->class = SchoolClass::create(['sid' => $school->id, 'name' => 'Class Alpha', 'grade_id' => $grade->id]);
        $this->student = User::factory()->create(['role' => 4, 'sid' => $school->id, 'grade' => $this->class->id, 'name' => 'Robin Family']);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function as(int $role): self
    {
        $user = User::factory()->create(['role' => $role, 'sid' => $this->student->sid]);
        $this->class->tutors()->syncWithoutDetaching($role === 3 ? [$user->id] : []);

        return $this->actingAs($user);
    }

    private function correct(string $type, string $month, string $badge = '')
    {
        return $this->post(route('admin.badges.correct', $this->student->id), compact('type', 'month', 'badge'));
    }

    private function record(int $month): StudentBadgeRecord
    {
        return StudentBadgeRecord::forStudent($this->student->id)->forMonth($month, 2026)->firstOrFail();
    }

    public function test_a_badge_set_by_hand_stays_and_gives_its_points_to_the_year(): void
    {
        $first = SchoolYear::startMonthFor($this->student);
        $this->assertLessThan(11, $first, 'the months of the test are in the same school year');
        $count = app(BadgeCalculatorService::class);
        foreach ([11, 12] as $month) {
            $count->calculateForStudent($this->student->id, $month, 2026);
        }

        $this->as(2)->get('admin/my-students/' . $this->student->id)->assertOk()->assertSee('Put a badge right')->assertSee('value="2026-11"', false)->assertDontSee('value="2027-01"', false);
        $this->correct('engagement', '2026-11', 'GOLD')->assertRedirect(url('admin/my-students/' . $this->student->id) . '#badges')->assertSessionHas('badge', ['engagement', 'November: Gold, set by hand.']);
        $this->assertSame(['GOLD', 3], [$this->record(11)->effective_monthly_badge, $this->record(11)->accumulated_points]);
        $this->assertSame(3, $this->record(12)->accumulated_points, 'the months after it follow');

        // opening Zedville counts the month going on again: the correction isn't lost
        $count->calculateForStudent($this->student->id, 11, 2026);
        $count->calculateForStudent($this->student->id, 12, 2026);
        $this->assertSame(['GOLD', 3, 3], [$this->record(11)->effective_monthly_badge, $this->record(11)->accumulated_points, $this->record(12)->accumulated_points]);
        $this->get('admin/my-students/' . $this->student->id)->assertSee('<span class="zv-tag">by hand</span>', false)->assertSee('the school year so far: No Badge, 3 points');

        // counted again, it is what the student has earned
        $this->correct('engagement', '2026-11')->assertSessionHas('badge', ['engagement', 'November: No Badge, counted again.']);
        $this->assertSame([false, 'NONE', 0], [$this->record(11)->is_overridden, $this->record(11)->effective_monthly_badge, $this->record(12)->accumulated_points]);

        // the FinHero one has its own levels
        $this->correct('finhero', '2026-12', 'LEGEND')->assertSessionHas('badge', ['finhero', 'December: FinHero Legend, set by hand.']);
        $this->correct('finhero', '2026-12', 'GOLD')->assertSessionHasErrors('badge');
        $this->correct('engagement', '2027-01', 'GOLD')->assertSessionHasErrors('month');
    }

    public function test_only_the_school_admin_and_the_super_admin_put_it_right(): void
    {
        $this->as(3)->get('admin/my-students/' . $this->student->id)->assertOk()->assertDontSee('Put a badge right');
        $this->correct('engagement', '2026-11', 'GOLD')->assertForbidden();
        $elsewhere = SchoolDomain::create(['school_name' => 'Other', 'school_code' => 'OTHB', 'school_domain' => 'othb.test']);
        $this->actingAs(User::factory()->create(['role' => 2, 'sid' => $elsewhere->id]));
        $this->correct('engagement', '2026-11', 'GOLD')->assertForbidden();
        $this->assertSame(0, StudentBadgeRecord::where('is_overridden', true)->count());

        // the address of the old page
        $this->as(1)->get('admin/badges/student/' . $this->student->id . '/view')->assertRedirect(url('admin/my-students/' . $this->student->id) . '#badges');
    }
}
