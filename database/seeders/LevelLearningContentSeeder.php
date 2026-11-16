<?php

namespace Database\Seeders;

use App\Models\FinheroLibraryModule;
use App\Models\FinheroLibraryOption;
use App\Models\FinheroLibraryQuestion;
use App\Models\GradeLevel;
use App\Models\LoginOption;
use App\Models\LoginQuestion;
use App\Models\Month;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * The other levels' Log In questions and Library modules (Daniel, 2026-11-09:
 * "tenemos que preparar preguntas log in para intermedio y los demás niveles,
 * incluido Junior, más fáciles"; "la librería también es diferente para los
 * niveles"), from database/seeders/data/<level>_learning_content.json - the
 * same shape as the Rookie's (RookieLearningContentSeeder). Their es/fr/de
 * texts are in resources/content-translations/<locale>/daily_questions.php
 * and library.php, keyed by the English.
 *
 * Safe to run more than once: a module is found by its key (and keeps its
 * id), a question is only added if the same text isn't there yet, so
 * students' attempts are never touched. Each module is for its file's level.
 *
 * The *_pisa_* files (Daniel, 2026-11-15: "para que pasen todas las preguntas
 * de PISA"): the PISA topics of FinHero tasks 19-30 as Log In questions and
 * Library modules - the Rookie's months 9-10 and 5 modules (lib_rookie_*), 3
 * more questions in 6 of the Intermediate's months and its modules lib_int_9
 * to 14. They go by key, like the rest: RookieLearningContentSeeder upserts
 * by id, which the other levels' modules already use.
 *
 *   php artisan db:seed --class=LevelLearningContentSeeder
 */
class LevelLearningContentSeeder extends Seeder
{
    public const FILES = ['junior_learning_content.json', 'intermediate_learning_content.json',
        'rookie_pisa_learning_content.json', 'intermediate_pisa_learning_content.json',
        // the Advance's and the Advance Economist's Log In questions and, like the Junior's file, their
        // first Library (2026-11-15: lib_junior_*, lib_advance_*, lib_economist_*)
        'advance_learning_content.json', 'economist_learning_content.json'];

    public function run(): void
    {
        foreach (self::FILES as $file) {
            $path = database_path('seeders/data/' . $file);
            if (!is_file($path)) {
                continue;
            }
            $added = $this->load(json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR));
            $this->command?->info(sprintf('%s: Library modules created %d, Library questions added %d, Log In questions added %d',
                $file, $added['modules'], $added['library'], $added['login']));
        }
    }

    /** @return array{modules: int, library: int, login: int} */
    public function load(array $content): array
    {
        $added = ['modules' => 0, 'library' => 0, 'login' => 0];
        $levelId = GradeLevel::where('name', $content['level'])->value('id');
        if (!$levelId) {
            return $added;
        }

        DB::transaction(function () use ($content, $levelId, &$added) {
            foreach ($content['library_modules'] ?? [] as $module) {
                $row = FinheroLibraryModule::where('module_key', $module['key'])->first();
                $values = ['title' => $module['title'], 'icon' => $module['icon'], 'sort_order' => $module['month'],
                    'lesson' => $module['lesson'], 'levels' => [(int) $levelId]];
                if ($row) {
                    $row->update($values);
                } else {
                    $row = FinheroLibraryModule::create(['module_key' => $module['key']] + $values);
                    $added['modules']++;
                }

                foreach ($module['questions'] as $index => $q) {
                    if (FinheroLibraryQuestion::where('module_id', $row->id)->where('question_text', $q['question'])->exists()) {
                        continue;
                    }
                    $question = FinheroLibraryQuestion::create(['module_id' => $row->id, 'question_text' => $q['question'], 'sort_order' => $index + 1]);
                    foreach ($q['options'] as $optionIndex => $text) {
                        FinheroLibraryOption::create(['question_id' => $question->id, 'option_text' => $text,
                            'is_correct' => $optionIndex === $q['correct'], 'sort_order' => $optionIndex + 1]);
                    }
                    $added['library']++;
                }
            }

            foreach ($content['login_months'] ?? [] as $month) {
                $monthId = Month::where('name', "Month {$month['month']}")->value('id');
                if (!$monthId) {
                    continue;
                }
                foreach ($month['questions'] as $q) {
                    if (LoginQuestion::where('grade_level_id', $levelId)->where('month_id', $monthId)->where('question', $q['question'])->exists()) {
                        continue;
                    }
                    $question = LoginQuestion::create(['sid' => null, 'grade_level_id' => $levelId, 'month_id' => $monthId,
                        'question' => $q['question'], 'type' => $q['type']]);
                    foreach ($q['options'] as $optionIndex => $text) {
                        LoginOption::create(['question_id' => $question->id, 'option_text' => $text, 'is_correct' => $optionIndex === $q['correct']]);
                    }
                    $added['login']++;
                }
            }
        });

        return $added;
    }
}
