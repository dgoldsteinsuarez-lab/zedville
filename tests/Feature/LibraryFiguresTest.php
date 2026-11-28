<?php

namespace Tests\Feature;

use App\Models\FinheroLibraryModule;
use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\SchoolClass;
use App\Models\User;
use App\Support\LibraryFigures;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The charts in the Library's lessons (Daniel, 2026-11-16: "there are no graphics that can help explain the
 * content, for example, in Economist or Advance, work on this"): App\Support\LibraryFigures, drawn by
 * App\Support\Figure.
 */
class LibraryFiguresTest extends TestCase
{
    use RefreshDatabase;

    /** Every text a chart shows, in English. */
    private function texts(array $figure): array
    {
        $texts = array_filter([$figure['title'], $figure['note'] ?? null, $figure['x_label'] ?? null, $figure['x']['label'] ?? null, $figure['y']['label'] ?? null]);
        foreach ($figure['series'] ?? [] as $series) {
            $texts[] = $series['name'];
        }
        foreach (['rows' => 'label', 'parts' => 'name', 'marks' => 'label', 'gaps' => 'label'] as $list => $key) {
            foreach ($figure[$list] ?? [] as $item) {
                $texts[] = $item[$key];
            }
        }
        foreach ($figure['columns'] ?? [] as $column) {
            array_push($texts, ...(array) $column['label']);
        }
        if (isset($figure['reference'])) {
            $texts[] = $figure['reference']['label'];
        }
        if ($figure['type'] === 'market') {
            array_push($texts, 'Demand', 'Supply');
        }

        return array_filter($texts, fn ($text) => !ctype_digit($text));
    }

    public function test_every_chart_text_is_translated(): void
    {
        foreach (['es', 'fr', 'de'] as $locale) {
            $translations = require resource_path("content-translations/{$locale}/library.php");
            foreach (LibraryFigures::all() as $key => $figures) {
                foreach ($figures as $figure) {
                    foreach ($this->texts($figure) as $text) {
                        $this->assertArrayHasKey($text, $translations, "$locale: '$text' ($key)");
                    }
                }
            }
        }
    }

    /** Each chart comes after a section its lesson has, and its lesson is a real module. */
    public function test_every_chart_sits_in_a_real_lesson(): void
    {
        $lessons = [];
        foreach (glob(database_path('seeders/data/*_learning_content.json')) as $file) {
            foreach (json_decode(file_get_contents($file), true)['library_modules'] ?? [] as $module) {
                $lessons[$module['key']] = $module['lesson'];
            }
        }
        $this->assertNotEmpty(LibraryFigures::all());
        foreach (LibraryFigures::all() as $key => $figures) {
            $this->assertArrayHasKey($key, $lessons, $key);
            foreach ($figures as $figure) {
                $this->assertLessThan(count($lessons[$key]), $figure['after'], $key);
            }
        }
        // every Advance and Advance Economist module has its chart
        foreach (array_keys($lessons) as $key) {
            if (str_starts_with($key, 'lib_advance_') || str_starts_with($key, 'lib_economist_')) {
                $this->assertArrayHasKey($key, LibraryFigures::all(), $key);
            }
        }
    }

    public function test_a_lesson_shows_its_chart_in_the_students_language(): void
    {
        $level = GradeLevel::where('name', 'Advance')->first();
        $grade = Grade::create(['sid' => '1', 'name' => 'Grade ' . uniqid(), 'grade_level_id' => $level->id]);
        $class = SchoolClass::create(['sid' => '1', 'name' => 'Class ' . uniqid(), 'grade_id' => $grade->id]);
        $student = User::factory()->create(['role' => 4, 'sid' => '1', 'grade' => $class->id, 'preferred_language' => 'es']);
        FinheroLibraryModule::create(['module_key' => 'lib_advance_1', 'title' => 'Choosing Your Health Insurance', 'icon' => '🩺', 'sort_order' => 1,
            'lesson' => [['title' => 'One', 'lines' => ['A line']], ['title' => 'Two', 'lines' => ['Another line']], ['title' => 'Three', 'lines' => ['The last']]],
            'levels' => [$level->id]]);

        $this->actingAs($student)->get(route('library.page', 'lib-advance-1'))->assertOk()
            // after the second section, before the third
            ->assertSeeInOrder(['Another line', 'Un año con un problema de salud', '<svg class="zl-fig-svg"', 'Plan Básico', 'Plan Completo', 'The last'], false)
            // the numbers as Spanish writes them
            ->assertSee('Mismo coste: 1.085' . "\u{00A0}Ƶ", false)
            ->assertSee('<table class="sr-only">', false);
    }
}
