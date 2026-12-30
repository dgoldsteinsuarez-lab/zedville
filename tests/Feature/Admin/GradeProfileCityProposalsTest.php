<?php

namespace Tests\Feature\Admin;

use App\Models\CityProposal;
use App\Models\Grade;
use App\Models\SchoolClass;
use App\Models\SchoolDomain;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The quotes the students propose for their city are answered on the page «City quote» and on their Grade's own page (Daniel,
 * 2026-10-19: too small a thing for a section of its own; 2026-12-30: the city's name can't be changed any more).
 */
class GradeProfileCityProposalsTest extends TestCase
{
    use RefreshDatabase;

    private SchoolDomain $school;
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->school = SchoolDomain::create(['school_name' => 'Test School', 'school_code' => 'TS-' . uniqid(), 'school_domain' => uniqid() . '.test']);
        $this->admin = User::factory()->create(['role' => 1]);
    }

    private function grade(string $name): Grade
    {
        return Grade::create(['sid' => (string) $this->school->id, 'name' => $name]);
    }

    private function quote(Grade $grade, string $text, string $status = 'pending', ?User $by = null, int $minutesAgo = 0): CityProposal
    {
        return CityProposal::create(['sid' => $this->school->id, 'grade_id' => $grade->id, 'type' => 'quote', 'value' => $text, 'status' => $status,
            'proposed_by' => ($by ?? User::factory()->create(['role' => 4, 'nickname' => 'Riley']))->id, 'reviewed_at' => $status === 'pending' ? null : now()->subMinutes($minutesAgo)]);
    }

    public function test_a_grades_page_shows_only_its_own_quotes(): void
    {
        [$grade, $other] = [$this->grade('Grade 8'), $this->grade('Grade 9')];
        $this->quote($grade, 'Save first, spend later');
        $this->quote($other, 'Quote of another grade');

        $this->actingAs($this->admin)->get(route('admin.grades.general-information', $grade->id))->assertOk()
            ->assertSee('Save first, spend later')->assertSee('Waits for your answer')->assertSee('1 waiting for your answer')
            ->assertDontSee('Quote of another grade');
    }

    public function test_the_approved_one_is_the_grades_and_it_can_be_taken_away(): void
    {
        $grade = $this->grade('Grade 8');
        $before = $this->quote($grade, 'The one before', 'approved', null, 60);
        $new = $this->quote($grade, 'Save first, spend later');

        $this->actingAs($this->admin)->post(route('admin.city-proposals.approve', $new->id))
            ->assertRedirect()->assertSessionHas('success', 'The students of Grade 8 now read it on their Dashboard, on the City Map and in City Hall.');
        $this->assertSame($new->id, CityProposal::current($grade->id)->id);
        $this->get(route('admin.city-proposals.index'))->assertOk()->assertSee('City quote')->assertSee('On the website now')->assertSee('Shown before')->assertSee('Take it away');

        $this->post(route('admin.city-proposals.reject', $new->id))->assertSessionHas('success', "Taken away: the students read the quote before it, or Zedville's own.");
        $this->assertSame($before->id, CityProposal::current($grade->id)->id);
    }

    public function test_a_tutor_answers_only_for_the_grades_of_their_classes(): void
    {
        [$grade, $other] = [$this->grade('Grade 8'), $this->grade('Grade 9')];
        $class = SchoolClass::create(['name' => '8A', 'sid' => (string) $this->school->id, 'grade_id' => $grade->id]);
        $tutor = User::factory()->create(['role' => 3, 'sid' => $this->school->id]);
        $class->tutors()->attach($tutor->id);
        $mine = $this->quote($grade, 'Save first, spend later');
        $theirs = $this->quote($other, 'Quote of another grade');

        $this->actingAs($tutor)->get(route('admin.city-proposals.index'))->assertOk()->assertSee('Save first, spend later')->assertDontSee('Quote of another grade');
        $this->post(route('admin.city-proposals.approve', $theirs->id))->assertNotFound();
        $this->post(route('admin.city-proposals.approve', $mine->id))->assertRedirect();
        $this->assertSame(['approved', 'pending'], [$mine->fresh()->status, $theirs->fresh()->status]);
    }
}
