<?php

namespace Tests\Feature;

use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\SchoolClass;
use App\Models\User;
use App\Services\Finhero\QuizTasks;
use App\Support\FinheroPicture;
use App\Support\FinheroTaskCatalog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

/**
 * The PISA FinHero tasks on the page (Daniel, 2026-11-15: "de diferentes
 * niveles con ayuda al final, con las imágenes correspondientes"): the
 * task's PISA levels under its title, each question's level and picture in
 * the student's language, the help at the end - not in hybrid classes -,
 * graded on the server; and every task, old or new, says its PISA levels.
 */
class PisaTaskPageTest extends TestCase
{
    use RefreshDatabase;

    private function student(array $class = [], ?string $language = null): User
    {
        $grade = Grade::create(['sid' => 1, 'name' => 'Grade ' . uniqid(), 'grade_level_id' => GradeLevel::where('name', 'Rookie')->value('id')]);
        $class = SchoolClass::create(['sid' => 1, 'grade_id' => $grade->id, 'name' => 'Class ' . uniqid()] + $class);

        return User::factory()->create(['role' => 4, 'sid' => 1, 'grade' => $class->id, 'preferred_language' => $language]);
    }

    public function test_the_page_shows_the_levels_the_pictures_and_the_help(): void
    {
        $this->actingAs($this->student([], 'es'))->get('/finhero/task-19')->assertOk()
            ->assertSee('¿Cuál sale más barato?')
            ->assertSee('Niveles PISA 1–3')
            ->assertSee('images/finhero/prices/scene.webp', false)
            ->assertSee('apples.es.svg', false)
            ->assertSee('Nivel PISA :level', false)
            ->assertSee('¿Necesitas ayuda?')
            ->assertSee("Divide el precio entre la cantidad: 2,25\u{A0}Ƶ ÷ 1,5 litros = 1,50\u{A0}Ƶ el litro.")
            // question 3 of the final exam: the price of one yogurt, and the step by step before the questions
            ->assertSee('yogurts.es.svg', false)
            ->assertSee('Paso a paso')
            ->assertSee('Divide el precio entre la cantidad: es el precio de uno.');
    }

    public function test_the_answers_are_graded_on_the_server_in_each_students_order(): void
    {
        [$ana, $ben] = [$this->student(), $this->student()];
        $questions = QuizTasks::questions('task_19', $ana->id);
        $this->assertNotSame(array_column($questions, 'options'), array_column(QuizTasks::questions('task_19', $ben->id), 'options'));
        $this->assertSame([1, 2, 2, 3], array_column($questions, 'pisa'));

        $right = array_column($questions, 'answer');
        $this->actingAs($ana)->postJson(route('finhero.quiz.answers', 'task-19'), ['answers' => $right])->assertOk()
            ->assertJson(['done' => true])->assertJsonPath('why.0', __('pisa_prices.questions')[0]['why']);

        $wrong = $right;
        $wrong[3] = ($wrong[3] + 1) % 4;
        $this->actingAs($ana)->postJson(route('finhero.quiz.answers', 'task-19'), ['answers' => $wrong])->assertOk()
            ->assertJson(['done' => false])->assertJsonPath('right.3', false)->assertJsonPath('why.3', null);
    }

    /**
     * Daniel, 2026-12-22: "remove the end price, as it's too easy" and "create two Which is cheaper, and just
     * take half of each": the answers don't say what the student has to work out.
     */
    public function test_which_is_cheaper_is_two_short_tasks_without_the_end_prices(): void
    {
        $this->actingAs($this->student([], 'es'))->get('/finhero/task-32')->assertOk()
            ->assertSee('¿Cuál sale más barato? 2')->assertSee('images/finhero/passes/scene.webp', false)->assertSee('bus.es.svg', false)
            ->assertSee('Compara los totales: el más pequeño es el más barato.');

        $this->assertCount(4, QuizTasks::questions('task_19', 1));
        $this->assertCount(3, QuizTasks::questions('task_32', 1));
        $options = collect(__('pisa_prices.questions'))->merge(__('pisa_passes.questions'))->pluck('options')->flatten();
        foreach (['3.60', '4', '0.45', '0.50', '1.40', '17.50', '21', '45', '2.40', '2.20', '1.50'] as $price) {
            $this->assertFalse($options->contains(fn ($option) => preg_match('/Ƶ ' . preg_quote($price, '/') . '(?![\d.,]\d|\d)/u', $option)), $price);
        }
    }

    public function test_a_hybrid_class_gets_no_help(): void
    {
        $this->actingAs($this->student(['default_language' => 'es', 'language_level' => 'hybrid'], 'es'))->get('/finhero/task-19')->assertOk()
            ->assertDontSee('<details class="zq-help"', false)
            // the step by step: the sum, not the steps that explain it
            ->assertSee('class="zq-sum"', false)
            ->assertDontSee('<ol class="zq-steps">', false);
    }

    public function test_every_task_old_or_new_says_its_pisa_levels(): void
    {
        $this->assertSame([], array_diff(array_keys(FinheroTaskCatalog::TASKS), array_keys(FinheroTaskCatalog::PISA)));
        $student = $this->student();
        $this->actingAs($student)->get('/finhero/task-1')->assertOk()->assertSee('PISA levels 1–2');
        $this->actingAs($student)->get('/finhero/task-18')->assertOk()->assertSee('PISA levels 2–3');

        // and the admin's list of tasks to assign: the PISA tasks in a group of their own, the level's first
        [$own, , $pisa] = FinheroTaskCatalog::forLevel(2);
        $this->assertArrayNotHasKey('task_19', $own);
        $this->assertSame('Which is cheaper? (month 3) · PISA 1–3', $pisa['task_19'][1]);
        $this->assertSame('Which is cheaper? 2 (month 4) · PISA 2–4', $pisa['task_32'][1]);
        $this->assertSame(FinheroTaskCatalog::PISA_TASKS, array_keys($pisa));
        [, , $pisa] = FinheroTaskCatalog::forLevel(3);
        $this->assertSame(['task_22', 'task_26', 'task_27', 'task_28', 'task_29', 'task_30'], array_slice(array_keys($pisa), 0, 6));
    }

    public function test_admins_find_the_pisa_tasks_in_a_group_of_their_own(): void
    {
        $admin = User::factory()->create(['role' => 1]);

        // the level's own tasks as Daniel chose them, then the PISA tasks (the level's first), then the other levels'
        $this->actingAs($admin)->get('/admin/finhero/activities?level=' . GradeLevel::where('name', 'Intermediate')->value('id'))->assertOk()
            ->assertSeeInOrder(['How much have I saved?', 'PISA tasks', 'Gross and net pay (month 3) · PISA 1–4',
                'Insurance and the excess', 'What is a share?', 'Which is cheaper?', 'Other levels', 'Budget Rule']);
    }

    public function test_a_picture_dropped_in_the_folder_takes_the_drawn_ones_place(): void
    {
        $folder = public_path('images/finhero/test-' . uniqid());
        File::ensureDirectoryExists($folder);
        try {
            File::put($folder . '/scene.svg', '<svg xmlns="http://www.w3.org/2000/svg"/>');
            File::put($folder . '/bill.svg', '<svg xmlns="http://www.w3.org/2000/svg"/>');
            File::put($folder . '/bill.es.svg', '<svg xmlns="http://www.w3.org/2000/svg"/>');
            $slug = basename($folder);

            $this->assertStringContainsString('/bill.es.svg?v=', FinheroPicture::url($slug, 'bill', 'es'));
            $this->assertStringContainsString('/bill.svg?v=', FinheroPicture::url($slug, 'bill', 'fr'));
            $this->assertNull(FinheroPicture::url($slug, 'nothing'));

            File::put($folder . '/bill.png', 'png');
            File::put($folder . '/scene.webp', 'webp');
            $this->assertStringContainsString('/bill.png?v=', FinheroPicture::url($slug, 'bill', 'es'));
            $this->assertStringContainsString('/scene.webp?v=', FinheroPicture::url($slug, 'scene'));
        } finally {
            File::deleteDirectory($folder);
        }
    }
}
