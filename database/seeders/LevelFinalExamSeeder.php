<?php

namespace Database\Seeders;

use App\Models\CurriculumCategory;
use App\Models\CurriculumItem;
use App\Models\CurriculumQuestion;
use App\Models\CurriculumQuestionOption;
use App\Models\GradeLevel;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * A final exam for each level, on what that level teaches (Daniel, 2026-11-16:
 * "sí" to "un examen final para cada nivel con lo que ese nivel enseña"), from
 * database/seeders/data/final_exams.json. Each goes into its level's Exams
 * category, switched on: like the PISA exam, the tutor opens it for a class on
 * the exam day with a password (Admin > Exam results), and the students take it
 * once. Texts in es/fr/de: resources/content-translations/<locale>/curriculum.php.
 *
 * Safe to run more than once: an exam is matched by its category and title, and
 * its questions are only added while it has none, so edits made in the admin
 * panel and students' attempts are never touched.
 *
 *   php artisan db:seed --class=LevelFinalExamSeeder
 */
class LevelFinalExamSeeder extends Seeder
{
    public function run(): void
    {
        $content = json_decode(
            file_get_contents(database_path('seeders/data/final_exams.json')),
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        $added = ['exams' => 0, 'questions' => 0];

        DB::transaction(function () use ($content, &$added) {
            foreach ($content['exams'] as $exam) {
                $levelId = GradeLevel::where('name', $exam['level'])->value('id');
                if (!$levelId) {
                    $this->command?->warn("Level '{$exam['level']}' not found - skipped '{$exam['title']}'.");
                    continue;
                }

                $category = CurriculumCategory::firstOrCreate(
                    ['grade_level_id' => $levelId, 'name' => 'Exams'],
                    ['sort_order' => 2]
                );

                $item = CurriculumItem::firstOrCreate(
                    ['category_id' => $category->id, 'title' => $exam['title']],
                    [
                        'description' => $exam['description'],
                        'type' => 'quiz',
                        'is_real_exam' => true,
                        'is_active' => true,
                        'sort_order' => 1,
                    ]
                );
                $added['exams'] += $item->wasRecentlyCreated ? 1 : 0;

                if ($item->questions()->exists()) {
                    continue;
                }

                foreach ($exam['questions'] as $index => $q) {
                    $question = CurriculumQuestion::create([
                        'item_id' => $item->id,
                        'question_text' => $q['question'],
                        'explanation' => $q['explanation'],
                        'sort_order' => $index + 1,
                    ]);

                    foreach ($q['options'] as $optionIndex => $text) {
                        CurriculumQuestionOption::create([
                            'question_id' => $question->id,
                            'option_text' => $text,
                            'is_correct' => $optionIndex === $q['correct'],
                            'sort_order' => $optionIndex + 1,
                        ]);
                    }
                    $added['questions']++;
                }
            }
        });

        $this->command?->info("Final exams: {$added['exams']} exams and {$added['questions']} questions added.");
    }
}
