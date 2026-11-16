<?php

namespace Tests\Feature;

use App\Models\CurriculumAttempt;
use App\Models\CurriculumCategory;
use App\Models\CurriculumItem;
use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\SchoolClass;
use App\Models\User;
use Database\Seeders\LevelFinalExamSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * A final exam for each level, on what that level teaches (Daniel, 2026-11-16):
 * database/seeders/data/final_exams.json, LevelFinalExamSeeder.
 */
class LevelFinalExamTest extends TestCase
{
    use RefreshDatabase;

    private const LEVELS = ['Junior', 'Rookie', 'Intermediate', 'Advance', 'Advance Economist'];

    private function exam(string $level): ?CurriculumItem
    {
        $category = CurriculumCategory::where('grade_level_id', GradeLevel::where('name', $level)->value('id'))->where('name', 'Exams')->first();

        return CurriculumItem::where('category_id', $category->id)->where('is_real_exam', true)->first();
    }

    public function test_each_level_has_its_final_exam_with_fifteen_questions(): void
    {
        $this->seed(LevelFinalExamSeeder::class);

        foreach (self::LEVELS as $level) {
            $exam = $this->exam($level);
            $this->assertNotNull($exam, $level);
            $this->assertSame($level . ' Final Exam', $exam->title);
            $this->assertTrue($exam->is_active);
            $this->assertCount(15, $exam->questions);

            // one right option of four, and on paper (the stored order) the right one is
            // spread over A-D, so marking always the same letter gets 4 at most
            $positions = [];
            foreach ($exam->questions as $question) {
                $this->assertCount(4, $question->options, $question->question_text);
                $this->assertSame(1, $question->options->where('is_correct', true)->count(), $question->question_text);
                $this->assertNotEmpty($question->explanation, $question->question_text);
                $positions[] = $question->options->search(fn ($option) => $option->is_correct);
            }
            $this->assertLessThanOrEqual(4, max(array_count_values($positions)), $level);
        }

        // running it again adds nothing
        $questions = DB::table('curriculum_questions')->count();
        $this->seed(LevelFinalExamSeeder::class);
        $this->assertSame($questions, DB::table('curriculum_questions')->count());
        $this->assertSame(5, CurriculumItem::where('is_real_exam', true)->where('title', 'like', '% Final Exam')->count());
    }

    public function test_every_text_is_translated(): void
    {
        $exams = json_decode(file_get_contents(database_path('seeders/data/final_exams.json')), true)['exams'];

        foreach (['es', 'fr', 'de'] as $locale) {
            $map = require resource_path("content-translations/{$locale}/curriculum.php");
            foreach ($exams as $exam) {
                $texts = [$exam['title'], $exam['description']];
                foreach ($exam['questions'] as $q) {
                    $texts = array_merge($texts, [$q['question'], $q['explanation']], $q['options']);
                }
                foreach ($texts as $text) {
                    $this->assertArrayHasKey($text, $map, "{$locale}: {$text}");
                }
            }
        }
    }

    public function test_a_student_has_only_their_levels_exam_and_takes_it_once_on_the_day(): void
    {
        $this->seed(LevelFinalExamSeeder::class);
        $rookie = GradeLevel::where('name', 'Rookie')->value('id');
        $grade = Grade::create(['sid' => 1, 'name' => 'Grade 9', 'grade_level_id' => $rookie]);
        $class = SchoolClass::create(['sid' => 1, 'grade_id' => $grade->id, 'name' => '9A']);
        $tutor = User::factory()->create(['role' => 3, 'sid' => 1]);
        DB::table('class_tutor')->insert(['class_id' => $class->id, 'user_id' => $tutor->id]);
        $student = User::factory()->create(['role' => 4, 'sid' => 1, 'grade' => $class->id, 'preferred_language' => 'es']);
        $exam = $this->exam('Rookie');

        // in the Rookie's Exams, waiting for the day; the Junior's isn't theirs
        $this->actingAs($student)->get(route('academy.category', $exam->category_id))->assertOk()
            ->assertSee('Examen final del nivel Rookie')
            ->assertSee('Se abre el día del examen');
        $this->actingAs($student)->get(route('academy.category', $this->exam('Junior')->category_id))->assertForbidden();

        // the tutor sees their level's exam (and not the Junior's) and opens it today
        $this->actingAs($tutor)->get(route('admin.exam-results.index'))->assertOk()
            ->assertSee('Rookie Final Exam')
            ->assertDontSee('Junior Final Exam');
        $this->actingAs($tutor)->post(route('admin.exam-results.open', [$exam, $class]), ['exam_date' => now()->toDateString(), 'password' => 'ABC234'])
            ->assertRedirect();

        // with the password the student takes it; every right answer gives 15/15
        $this->actingAs($student)->post(route('academy.item.unlock', $exam), ['password' => 'abc234'])->assertRedirect(route('academy.item', $exam));
        $answers = $exam->questions->mapWithKeys(fn ($q) => [$q->id => $q->options->firstWhere('is_correct', true)->id])->all();
        $this->actingAs($student)->post(route('academy.item.submit', $exam), ['answers' => $answers])->assertOk();
        $attempt = CurriculumAttempt::where('item_id', $exam->id)->where('student_id', $student->id)->first();
        $this->assertSame([15, 15], [$attempt->score, $attempt->total_questions]);

        // only once
        $this->actingAs($student)->post(route('academy.item.submit', $exam), ['answers' => $answers])->assertForbidden();

        // the tutor prints it in Spanish, with the answer key
        $this->actingAs($tutor)->get(route('admin.exam-results.print', ['item' => $exam, 'lang' => 'es', 'key' => 1]))->assertOk()
            ->assertSee('Examen final del nivel Rookie');
    }
}
