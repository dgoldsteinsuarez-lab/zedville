<?php

namespace Tests\Feature;

use App\Models\FinheroLibraryModule;
use App\Models\GradeLevel;
use App\Models\LoginQuestion;
use App\Models\Month;
use Database\Seeders\LevelLearningContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The other levels' Log In questions and Libraries (Daniel, 2026-11-09:
 * "preguntas log in para intermedio y los demás niveles, incluido Junior, más
 * fáciles"): ten a month, one right answer each, every text in es/fr/de; the
 * Intermediate's Library is its own level's. The PISA topics (2026-11-15): the
 * Rookie's months 9-10 and Library modules, and a few more in the Intermediate.
 * The same day: the Junior's, the Advance's and the Advance Economist's
 * Libraries (one module a month: 10, 9 and 9).
 */
class LevelLearningContentTest extends TestCase
{
    use RefreshDatabase;

    private const LOCALES = ['es', 'fr', 'de'];

    private function content(string $file): array
    {
        return json_decode(file_get_contents(database_path('seeders/data/' . $file)), true, 512, JSON_THROW_ON_ERROR);
    }

    public function test_ten_questions_a_month_with_one_right_answer(): void
    {
        $this->seed(LevelLearningContentSeeder::class);
        // the Intermediate's months 1, 3, 5, 6, 7 and 9 have 3 more on the PISA topics (intermediate_pisa_learning_content.json)
        $pisa = [1 => 3, 3 => 3, 5 => 3, 6 => 3, 7 => 3, 9 => 3];
        foreach (['Junior' => range(1, 10), 'Intermediate' => range(1, 10), 'Rookie' => [9, 10],
            'Advance' => range(1, 10), 'Advance Economist' => range(1, 10)] as $level => $months) {
            $levelId = GradeLevel::where('name', $level)->value('id');
            foreach ($months as $n) {
                $questions = LoginQuestion::with('options')->where('grade_level_id', $levelId)
                    ->where('month_id', Month::where('name', "Month {$n}")->value('id'))->get();
                $this->assertCount(10 + ($level === 'Intermediate' ? ($pisa[$n] ?? 0) : 0), $questions, "$level month $n");
                foreach ($questions as $question) {
                    $this->assertSame(1, $question->options->where('is_correct', true)->count(), $question->question);
                }
            }
        }

        // each level's modules are its own: the Intermediate's 14, the Rookie's PISA ones, and (2026-11-15)
        // the Junior's, the Advance's and the Advance Economist's first Libraries
        foreach (['lib_int_%' => ['Intermediate', 14], 'lib_rookie_%' => ['Rookie', 5], 'lib_junior_%' => ['Junior', 10],
            'lib_advance_%' => ['Advance', 9], 'lib_economist_%' => ['Advance Economist', 9]] as $keys => [$level, $count]) {
            $modules = FinheroLibraryModule::where('module_key', 'like', $keys)->get();
            $this->assertCount($count, $modules, $keys);
            $levelId = (int) GradeLevel::where('name', $level)->value('id');
            foreach ($modules as $module) {
                $this->assertSame([$levelId], $module->levels);
                $this->assertCount(10, $module->questions, $module->module_key);
            }
        }

        // again: nothing new
        $before = [LoginQuestion::count(), FinheroLibraryModule::count()];
        $this->seed(LevelLearningContentSeeder::class);
        $this->assertSame($before, [LoginQuestion::count(), FinheroLibraryModule::count()]);
    }

    public function test_every_text_is_translated(): void
    {
        foreach (LevelLearningContentSeeder::FILES as $file) {
            $content = $this->content($file);
            $daily = collect($content['login_months'])->flatMap(fn ($month) => collect($month['questions'])
                ->flatMap(fn ($q) => array_merge([$q['question']], $q['options'])));
            $library = collect($content['library_modules'])->flatMap(fn ($m) => collect([$m['title']])
                ->merge(collect($m['lesson'])->flatMap(fn ($s) => array_merge([$s['title']], $s['lines'])))
                ->merge(collect($m['questions'])->flatMap(fn ($q) => array_merge([$q['question']], $q['options']))));
            foreach (self::LOCALES as $locale) {
                foreach (['daily_questions' => $daily, 'library' => $library] as $group => $texts) {
                    $map = require resource_path("content-translations/{$locale}/{$group}.php");
                    $missing = $texts->map(fn ($t) => trim($t))->unique()->reject(fn ($t) => isset($map[$t]))->values()->all();
                    $this->assertSame([], $missing, "{$file}: {$group} missing in {$locale}");
                }
            }
        }
    }
}
