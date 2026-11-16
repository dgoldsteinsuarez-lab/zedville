<?php

namespace Tests\Feature;

use App\Models\AutopilotPeriod;
use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\SchoolClass;
use App\Models\SchoolMonthSetting;
use App\Models\User;
use App\Services\DonationService;
use App\Services\IntermediateClassService;
use App\Support\SchoolYear;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Each school's own year (Daniel, 2026-11-09: "yo asigno a cada escuela cuál
 * es el primer mes de comienzo, puede ser abril o septiembre"): its first
 * month, its last (the final exam's) and the tax return's; what counts the
 * year - the Intermediate's months, the donation's end, the academic year of
 * points - follows it. And an Autopilot of half a month.
 */
class SchoolYearTest extends TestCase
{
    use RefreshDatabase;

    private function grade(?int $start = null, string $sid = '7'): Grade
    {
        if ($start) {
            SchoolMonthSetting::updateOrCreate(['school_id' => $sid], ['start_month' => $start]);
        }

        return Grade::create(['sid' => $sid, 'name' => 'Grade ' . uniqid(), 'grade_level_id' => GradeLevel::where('name', 'Intermediate')->value('id')]);
    }

    public function test_the_months_of_a_school_year(): void
    {
        // nothing set: config's April, a whole year, the tax return two months before the end
        $grade = $this->grade(null, '99');
        $this->assertSame([4, 3, 1], [SchoolYear::startMonth($grade), SchoolYear::endMonth($grade), SchoolYear::taxMonth($grade)]);
        // a school from September to June
        $grade = $this->grade(9);
        $this->assertSame([9, 8, 6], [SchoolYear::startMonth($grade), SchoolYear::endMonth($grade), SchoolYear::taxMonth($grade)]);
        SchoolMonthSetting::where('school_id', '7')->update(['end_month' => 6]);
        $this->assertSame([6, 4], [SchoolYear::endMonth($grade), SchoolYear::taxMonth($grade)]);
        $this->assertSame(['2026-2027', '2025-2026', 1, 12], [SchoolYear::label(9, 9, 2026), SchoolYear::label(9, 8, 2026),
            SchoolYear::courseMonth(9, Carbon::parse('2026-09-10')), SchoolYear::courseMonth(9, Carbon::parse('2027-08-01'))]);
    }

    public function test_the_admin_sets_the_last_month_and_the_tax_month(): void
    {
        $grade = $this->grade(4);
        $admin = User::factory()->create(['role' => 1]);
        $this->actingAs($admin)->put(route('admin.grades.start-month', $grade->id), ['start_month' => 9, 'end_month' => 6, 'tax_month' => ''])
            ->assertRedirect()->assertSessionHas('start_month_saved');
        $grade->refresh();
        $this->assertSame([9, 6, null, 4], [$grade->start_month, $grade->end_month, $grade->tax_month, SchoolYear::taxMonth($grade)]);
        $this->actingAs($admin)->put(route('admin.grades.school-start-month', $grade->id), ['school_start_month' => 9, 'school_end_month' => 7])->assertRedirect();
        $this->assertSame(7, SchoolMonthSetting::schoolEndMonth('7'));
        $this->actingAs($admin)->get(route('admin.grades.general-information', $grade->id))->assertOk()->assertSee('Tax return');
    }

    public function test_the_intermediate_and_the_donation_follow_the_schools_year(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-11-10 10:00:00'));
        $grade = $this->grade(9);
        $class = SchoolClass::create(['sid' => '7', 'name' => 'Class ' . uniqid(), 'grade_id' => $grade->id]);
        $student = User::factory()->create(['role' => 4, 'sid' => '7', 'grade' => $class->id]);
        $this->assertSame('2026-09-01', IntermediateClassService::start($class)->toDateString());
        $this->assertSame(3, IntermediateClassService::month($class));
        $this->assertSame('2027-08-31', DonationService::yearEnd(now(), $student)->toDateString());
        $this->assertSame('2026-2027', SchoolYear::labelFor($student->id, 11, 2026));
        $this->assertSame('2025-2026', SchoolYear::labelFor($student->id, 8, 2026));
    }

    public function test_an_autopilot_of_half_a_month(): void
    {
        // the December holidays: every month the period touches is on Autopilot
        $student = User::factory()->create(['role' => 4, 'sid' => '7']);
        AutopilotPeriod::create(['sid' => '7', 'student_id' => $student->id, 'start_date' => '2026-12-21', 'end_date' => '2027-01-07',
            'reason' => 'Christmas holidays', 'status' => 'active', 'created_by' => $student->id]);
        $this->assertSame(1, AutopilotPeriod::overlappingMonth(2026, 12)->count());
        $this->assertSame(1, AutopilotPeriod::overlappingMonth(2027, 1)->count());
        $this->assertSame(0, AutopilotPeriod::overlappingMonth(2027, 2)->count());
    }
}
