<?php

namespace Tests\Feature;

use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\SchoolClass;
use App\Models\User;
use App\Services\GradePromotion;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The new school year (Daniel, 2026-11-15: "pasar de curso me parece bien"): every grade of the school a year up,
 * with next year's name and level, keeping its classes; a class entering the Intermediate starts it with the year.
 */
class GradePromotionTest extends TestCase
{
    use RefreshDatabase;

    private function level(string $name): int
    {
        return (int) GradeLevel::where('name', $name)->value('id');
    }

    public function test_next_years_name_is_the_number_plus_one(): void
    {
        $this->assertSame('Grade 10', GradePromotion::nextName('Grade 9'));
        $this->assertSame('4.º ESO B', GradePromotion::nextName('3.º ESO B'));
        $this->assertSame('Year 12 IB', GradePromotion::nextName('Year 11 IB'));
        $this->assertSame('Seniors', GradePromotion::nextName('Seniors'));
    }

    public function test_the_grades_move_up_from_the_highest_and_keep_their_classes(): void
    {
        $nine = Grade::create(['sid' => '1', 'name' => 'Grade 9', 'grade_level_id' => $this->level('Rookie')]);
        $ten = Grade::create(['sid' => '1', 'name' => 'Grade 10', 'grade_level_id' => $this->level('Intermediate')]);
        $class = SchoolClass::create(['sid' => '1', 'name' => '9A', 'grade_id' => $nine->id, 'intermediate_started_on' => '2025-04-01']);

        $plan = collect(GradePromotion::plan('1'))->keyBy(fn ($row) => $row['grade']->name);
        $this->assertSame(['Grade 10', 'Grade 9'], $plan->keys()->all(), 'the highest level first');
        $this->assertSame([$this->level('Intermediate'), 'Grade 10'], [$plan['Grade 9']['level_id'], $plan['Grade 9']['name']]);

        $this->actingAs(User::factory()->create(['role' => 2, 'sid' => '1']))->withSession(['selected_school' => '1'])
            ->post(route('admin.grades.promote'), ['grades' => [
                $nine->id => ['move' => 1, 'name' => 'Grade 10', 'level_id' => $this->level('Intermediate')],
                $ten->id => ['move' => 1, 'name' => 'Grade 11', 'level_id' => $this->level('Advance')],
            ]])->assertRedirect();

        $this->assertSame(['Grade 11', $this->level('Advance')], [$ten->fresh()->name, (int) $ten->fresh()->grade_level_id]);
        $this->assertSame(['Grade 10', $this->level('Intermediate')], [$nine->fresh()->name, (int) $nine->fresh()->grade_level_id]);
        $this->assertSame($nine->id, (int) $class->fresh()->grade_id);
        $this->assertNull($class->fresh()->intermediate_started_on, 'it starts the Intermediate with the new year');
    }

    public function test_a_name_already_taken_is_kept(): void
    {
        $nine = Grade::create(['sid' => '1', 'name' => 'Grade 9', 'grade_level_id' => $this->level('Junior')]);
        Grade::create(['sid' => '1', 'name' => 'Grade 10', 'grade_level_id' => $this->level('Rookie')]);

        $problems = GradePromotion::apply('1', [$nine->id => ['name' => 'Grade 10', 'level_id' => $this->level('Junior')]]);

        $this->assertSame('Grade 9', $nine->fresh()->name);
        $this->assertCount(1, $problems);
    }
}
