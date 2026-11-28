<?php

namespace Tests\Feature\Academy;

use App\Models\CurriculumCategory;
use App\Models\CurriculumItem;
use App\Models\CurriculumQuestion;
use App\Models\CurriculumQuestionOption;
use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The right answer was B in most PISA questions (Daniel, 2026-11-15: "para que
 * no salga siempre B u otros alumnos lo vean, pero esto solo para Online,
 * porque el examen impreso debería ser igual para facilitar las respuestas"):
 * online each student gets the options in their own order, a new one for each
 * try; on paper the exam is the same for everyone, its right answers spread
 * over A-D.
 */
class AnswerOrderTest extends TestCase
{
    use RefreshDatabase;

    private function student(): User
    {
        $grade = Grade::create(['sid' => 1, 'name' => 'Grade ' . uniqid(), 'grade_level_id' => GradeLevel::where('name', 'Rookie')->value('id')]);
        $class = SchoolClass::create(['sid' => 1, 'grade_id' => $grade->id, 'name' => 'Class ' . uniqid()]);

        return User::factory()->create(['role' => 4, 'sid' => 1, 'grade' => $class->id]);
    }

    /** Six questions, each with the right answer first and three wrong ones. */
    private function quiz(CurriculumCategory $category, array $fields = []): CurriculumItem
    {
        $item = CurriculumItem::create(['category_id' => $category->id, 'title' => 'Quiz ' . uniqid(), 'type' => 'quiz', 'sort_order' => 1] + $fields);
        for ($q = 1; $q <= 6; $q++) {
            $question = CurriculumQuestion::create(['item_id' => $item->id, 'question_text' => "Question $q", 'sort_order' => $q]);
            foreach (["Right $q", "Wrong $q-a", "Wrong $q-b", "Wrong $q-c"] as $i => $text) {
                CurriculumQuestionOption::create(['question_id' => $question->id, 'option_text' => $text, 'is_correct' => $i === 0, 'sort_order' => $i + 1]);
            }
        }

        return $item;
    }

    /** The options as the page lists them, question by question. */
    private function order($response): array
    {
        return $response->viewData('questions')->map(fn ($q) => $q->options->pluck('option_text')->all())->all();
    }

    public function test_online_each_student_has_their_own_order(): void
    {
        $item = $this->quiz(CurriculumCategory::where('grade_level_id', GradeLevel::where('name', 'Rookie')->value('id'))->where('name', 'Activities')->first());
        [$ana, $ben] = [$this->student(), $this->student()];

        $first = $this->order($this->actingAs($ana)->get(route('academy.item', $item))->assertOk());
        $this->assertSame($first, $this->order($this->actingAs($ana)->get(route('academy.item', $item))));   // a reload keeps it
        $theirs = $this->order($this->actingAs($ben)->get(route('academy.item', $item)));
        $this->assertNotSame($first, $theirs);

        // the right answer isn't always in the same place
        $places = array_map(fn ($options) => (int) array_search(true, array_map(fn ($o) => str_starts_with($o, 'Right'), $options), true), array_merge($first, $theirs));
        $this->assertGreaterThan(1, count(array_unique($places)));

        // graded by the answer, whatever its place; a new try brings a new order
        $answers = $item->questions()->with('options')->get()->mapWithKeys(fn ($q) => [$q->id => $q->options->firstWhere('is_correct', true)->id])->all();
        $this->actingAs($ana)->post(route('academy.item.submit', $item), ['answers' => $answers]);
        $this->assertDatabaseHas('curriculum_attempts', ['item_id' => $item->id, 'student_id' => $ana->id, 'score' => 6]);
        $this->assertNotSame($first, $this->order($this->actingAs($ana)->get(route('academy.item', $item))));
    }

    public function test_on_paper_the_exam_keeps_one_order_with_its_answers_spread(): void
    {
        $category = CurriculumCategory::firstOrCreate(['is_pisa_practice' => true], ['grade_level_id' => null, 'name' => 'PISA Practice', 'sort_order' => 99]);
        $exam = $this->quiz($category, ['is_real_exam' => true, 'is_active' => true]);
        $admin = User::factory()->create(['role' => 1]);

        $this->actingAs($admin)->get(route('admin.exam-results.print', $exam))->assertOk()
            ->assertSeeInOrder(['Question 1', 'Right 1', 'Wrong 1-a', 'Wrong 1-b', 'Wrong 1-c', 'Question 2', 'Right 2']);

        // the seed: three right answers on each letter in the final exam, and the practice evened out
        $content = json_decode(file_get_contents(database_path('seeders/data/pisa_practice_content.json')), true);
        $letters = array_count_values(array_column($content['real_exam']['questions'], 'correct'));
        ksort($letters);
        $this->assertSame([3, 3, 3, 3], array_values($letters));
        $practice = array_count_values(array_merge(...array_map(fn ($unit) => array_column($unit['questions'], 'correct'), $content['practice'])));
        $this->assertCount(4, $practice);
        // no letter far above a quarter of them (2026-11-16: 14 more activities, 152 questions)
        $this->assertLessThanOrEqual(intdiv(array_sum($practice), 4) + 6, max($practice));
    }

    public function test_the_pisa_questions_already_loaded_take_the_new_order(): void
    {
        $content = json_decode(file_get_contents(database_path('seeders/data/pisa_practice_content.json')), true);
        $unit = $content['practice'][0];
        [$moved, $edited] = $unit['questions'];
        $category = CurriculumCategory::firstOrCreate(['is_pisa_practice' => true], ['grade_level_id' => null, 'name' => 'PISA Practice', 'sort_order' => 99]);
        $item = CurriculumItem::create(['category_id' => $category->id, 'title' => $unit['title'], 'type' => 'quiz', 'sort_order' => 1]);
        $load = function (array $q, array $texts) use ($item) {
            $question = CurriculumQuestion::create(['item_id' => $item->id, 'question_text' => $q['question'], 'sort_order' => 1]);
            foreach (array_reverse($texts) as $i => $text) {   // loaded in another order
                CurriculumQuestionOption::create(['question_id' => $question->id, 'option_text' => $text, 'is_correct' => $text === $q['options'][$q['correct']], 'sort_order' => $i + 1]);
            }

            return $question;
        };
        $one = $load($moved, $moved['options']);
        // an option changed in the admin panel: that question is left alone
        $two = $load($edited, array_merge(array_slice($edited['options'], 0, -1), ['Something else']));
        $before = $two->options()->pluck('option_text')->all();

        (require database_path('migrations/2026_11_15_120000_spread_pisa_right_answers.php'))->up();

        $this->assertSame($moved['options'], $one->options()->pluck('option_text')->all());
        $this->assertSame($before, $two->options()->pluck('option_text')->all());
    }
}
