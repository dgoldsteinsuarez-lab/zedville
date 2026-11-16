<?php

namespace Tests\Feature\Admin;

use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\SchoolDomain;
use App\Models\SchoolMonthSetting;
use App\Models\User;
use App\Support\SchoolYear;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * School Month Settings (Daniel, 2026-11-15: "puede darse el caso de que grados
 * en la misma escuela tengan un inicio de mes diferente, debo poder modificarlo
 * para cada grado"): the school's months and, under it, each Grade's - its own
 * or the school's -, for the school being managed only.
 */
class SchoolMonthSettingsTest extends TestCase
{
    use RefreshDatabase;

    private SchoolDomain $test;
    private SchoolDomain $other;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-11-15 10:00');
        $this->test = SchoolDomain::create(['school_name' => 'Test School', 'school_code' => 'T1', 'school_domain' => 'test.example']);
        $this->other = SchoolDomain::create(['school_name' => 'Other School', 'school_code' => 'O1', 'school_domain' => 'other.example']);
        SchoolMonthSetting::create(['school_id' => $this->test->id, 'start_month' => 10]); // October
    }

    private function grade(SchoolDomain $school, string $name, array $months = []): Grade
    {
        return Grade::create(['sid' => (string) $school->id, 'name' => $name, 'grade_level_id' => GradeLevel::where('name', 'Rookie')->value('id')] + $months);
    }

    public function test_each_grade_of_the_managed_school_has_its_months(): void
    {
        $this->grade($this->test, 'Grade 8');
        $this->grade($this->test, 'Grade 9', ['start_month' => 1]);
        $this->grade($this->other, 'Other 9A');
        $admin = User::factory()->create(['role' => 1]);

        // no school chosen: a Super Admin sees every school
        $this->actingAs($admin)->get(route('admin.school-month-settings'))->assertOk()
            ->assertSee('Other School')->assertSee('Other 9A');

        // November: Month 2 for the school and Grade 8, Month 11 for Grade 9 (from January); the other
        // school only in the Super Admin's list to switch school
        $this->actingAs($admin)->withSession(['selected_school' => $this->test->id])->get(route('admin.school-month-settings'))->assertOk()
            ->assertSeeInOrder(['Test School', 'Month 2', 'Grade 8', 'Same as the school (October)', 'Month 2', 'Grade 9', 'Month 11'])
            ->assertDontSee('schools[' . $this->other->id . ']', false)->assertDontSee('Other 9A');

        $this->actingAs(User::factory()->create(['role' => 3, 'sid' => $this->test->id]))->get(route('admin.school-month-settings'))->assertForbidden();
    }

    public function test_saving_gives_a_grade_its_own_months_or_the_schools(): void
    {
        $eight = $this->grade($this->test, 'Grade 8');
        $nine = $this->grade($this->test, 'Grade 9', ['start_month' => 1, 'end_month' => 12]);
        $admin = User::factory()->create(['role' => 2, 'sid' => $this->test->id]);

        $this->actingAs($admin)->put(route('admin.school-month-settings.update'), [
            'schools' => [$this->test->id => ['start_month' => 9, 'end_month' => 6]],
            'grades' => [
                $eight->id => ['start_month' => 1, 'end_month' => '', 'tax_month' => 10],
                $nine->id => ['start_month' => '', 'end_month' => '', 'tax_month' => ''],
            ],
        ])->assertRedirect(route('admin.school-month-settings'))->assertSessionHas('months_saved');

        $this->assertSame([9, 6], [SchoolMonthSetting::schoolStartMonth($this->test->id), SchoolMonthSetting::schoolEndMonth($this->test->id)]);
        $this->assertSame([1, null, 10], [$eight->fresh()->start_month, $eight->fresh()->end_month, $eight->fresh()->tax_month]);
        $this->assertSame([null, null, null], [$nine->fresh()->start_month, $nine->fresh()->end_month, $nine->fresh()->tax_month]);

        // what the students get: Grade 8 from January to the school's June, Grade 9 the school's September
        $this->assertSame([1, 6, 10], [SchoolYear::startMonth($eight->fresh()), SchoolYear::endMonth($eight->fresh()), SchoolYear::taxMonth($eight->fresh())]);
        $this->assertSame(9, SchoolYear::startMonth($nine->fresh()));
    }

    public function test_a_school_admin_only_changes_their_own_school(): void
    {
        $theirs = $this->grade($this->test, 'Grade 8');
        $other = $this->grade($this->other, 'Other 9A');
        $admin = User::factory()->create(['role' => 2, 'sid' => $this->test->id]);

        $this->actingAs($admin)->get(route('admin.school-month-settings'))->assertOk()
            ->assertSee('Grade 8')->assertDontSee('Other School')->assertDontSee('Other 9A');

        $this->actingAs($admin)->put(route('admin.school-month-settings.update'), [
            'schools' => [$this->other->id => ['start_month' => 3]],
            'grades' => [$other->id => ['start_month' => 3], $theirs->id => ['start_month' => 2]],
        ])->assertRedirect();

        $this->assertNull(SchoolMonthSetting::schoolStartMonth($this->other->id));
        $this->assertNull($other->fresh()->start_month);
        $this->assertSame(2, $theirs->fresh()->start_month);
    }

    public function test_a_schools_start_month_stays_and_comes_before_its_last(): void
    {
        $admin = User::factory()->create(['role' => 1]);

        // emptied, the school's start month stays
        $this->actingAs($admin)->withSession(['selected_school' => $this->test->id])->put(route('admin.school-month-settings.update'), [
            'schools' => [$this->test->id => ['start_month' => '', 'end_month' => 7]],
        ])->assertRedirect();
        $this->assertSame([10, 7], [SchoolMonthSetting::schoolStartMonth($this->test->id), SchoolMonthSetting::schoolEndMonth($this->test->id)]);

        // a school without one: its last month needs its start month, and nothing is saved
        $grade = $this->grade($this->other, 'Other 9A');
        $this->actingAs($admin)->withSession(['selected_school' => $this->other->id])->put(route('admin.school-month-settings.update'), [
            'schools' => [$this->other->id => ['start_month' => '', 'end_month' => 6]],
            'grades' => [$grade->id => ['start_month' => 4]],
        ])->assertSessionHasErrors('schools');
        $this->assertNull(SchoolMonthSetting::schoolEndMonth($this->other->id));
        $this->assertNull($grade->fresh()->start_month);

        $this->actingAs($admin)->put(route('admin.school-month-settings.update'), ['grades' => [$grade->id => ['start_month' => 13]]])
            ->assertSessionHasErrors('grades.' . $grade->id . '.start_month');
    }
}
