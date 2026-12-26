<?php

namespace Tests\Feature;

use App\Models\CalendarEvent;
use App\Models\CurriculumCategory;
use App\Models\CurriculumItem;
use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\LearningProgress;
use App\Models\SchoolClass;
use App\Models\User;
use App\Services\LearningActivities;
use App\Support\FinheroTaskCatalog;
use App\Support\Hybrid;
use App\Support\Icon;
use App\Support\Learning;
use App\Support\Maths;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * The Academy's maths (Daniel, 2026-12-25: «Matemáticas por niveles para saber resolver las actividades, solo hasta
 * Intermediate y PISA, y para resolver casos de educación financiera personal»): App\Support\Maths and its lessons.
 */
class MathsTest extends TestCase
{
    use RefreshDatabase;

    private const LOCALES = ['en', 'es', 'fr', 'de'];

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-12-10 10:00');
    }

    protected function tearDown(): void
    {
        app()->setLocale('en');
        Hybrid::enable(false);
        parent::tearDown();
    }

    private function student(string $level = 'Rookie', array $class = [], array $attributes = []): User
    {
        $grade = Grade::create(['sid' => '1', 'name' => $level . ' ' . uniqid(), 'grade_level_id' => GradeLevel::where('name', $level)->value('id'), 'start_month' => 9]);
        $class = SchoolClass::create($class + ['sid' => '1', 'name' => 'C' . $grade->id, 'grade_id' => $grade->id]);
        $user = User::factory()->create($attributes + ['role' => 4, 'sid' => '1', 'grade' => $class->id, 'created_at' => '2026-10-01']);
        $this->finishActivation($user);

        return $user;
    }

    /** Every exercise there is: [lesson, kind, set, exercise]. */
    private function exercises(): \Generator
    {
        foreach (array_keys(Maths::all()) as $slug) {
            for ($n = 1; $n <= Maths::EXERCISES; $n++) {
                for ($set = 0; $exercise = Maths::exercise($slug, $n, $set); $set++) {
                    yield [$slug, $n, $set, $exercise];
                }
            }
        }
    }

    /** One side of a sum: × and ÷ before + and −. */
    private function work(array $side): float
    {
        [$total, $sign, $value, $times] = [0, 1, null, null];
        foreach ($side as $part) {
            if (is_string($part)) {
                if (in_array($part, ['+', '−'], true)) {
                    $total += $sign * $value;
                    [$sign, $value] = [$part === '+' ? 1 : -1, null];
                }
                $times = $part;
            } elseif ($value === null) {
                $value = $part['v'];
            } else {
                $value = $times === '×' ? $value * $part['v'] : $value / $part['v'];
            }
        }

        return $total + $sign * $value;
    }

    private function assertSumIsRight(array $drawing, string $where): void
    {
        [$sides, $signs] = [[[]], []];
        foreach ($drawing['parts'] as $part) {
            if (is_string($part) && in_array($part, ['=', '≈', '<', '>', '→'], true)) {
                $signs[] = $part;
                $sides[] = [];
            } else {
                $sides[count($sides) - 1][] = $part;
            }
        }
        $say = $where . ': ' . implode(' ', array_map(fn ($part) => is_string($part) ? $part : $part['say'], $drawing['parts']));
        // the exchange board: 1 Ƶ = 0.95 $
        if (preg_match('/: Ƶ\s1 = /u', $say)) {
            return;
        }
        foreach ($signs as $i => $sign) {
            [$a, $b] = [$this->work($sides[$i]), $this->work($sides[$i + 1])];
            $this->assertTrue(match ($sign) {
                '=' => abs($a - $b) < .0051,
                '≈' => abs($a - $b) <= max(.06, abs($a) * .05),
                '<' => $a < $b,
                '>' => $a > $b,
                '→' => (float) ceil($a) === (float) $b,
            }, $say);
        }
    }

    public function test_every_sum_is_right_and_ends_in_the_answer(): void
    {
        $count = 0;
        foreach (Maths::all() as $slug => $lesson) {
            $steps = Maths::steps($slug);
            $this->assertCount(3, $steps, $slug);
            foreach ($steps as $i => $step) {
                foreach (array_filter($step, fn ($drawing) => $drawing['kind'] === 'sum') as $drawing) {
                    $this->assertSumIsRight($drawing, "$slug, step $i");
                }
            }
        }
        foreach ($this->exercises() as [$slug, $n, $set, $exercise]) {
            $where = "$slug $n/$set";
            $count++;
            $keys = [];
            foreach ([...$exercise['scene'], ...$exercise['how']] as $drawing) {
                if ($drawing['kind'] === 'sum') {
                    $this->assertSumIsRight($drawing, $where);
                }
                foreach (['tags' => 'tags', 'rows' => 'rows'] as $kind => $list) {
                    foreach ($drawing['kind'] === $kind ? $drawing[$list] : [] as $thing) {
                        $this->assertTrue(!$thing[0] || Icon::url($thing[0]) !== null, "$where: no picture for {$thing[0]}");
                    }
                }
            }
            foreach ($exercise['how'] as $drawing) {
                foreach ($drawing['kind'] === 'sum' ? $drawing['parts'] : [] as $part) {
                    if (is_array($part) && $part['tone'] === 'key') {
                        $keys[] = str_contains($part['say'], '%') ? $part['v'] * 100 : $part['v'];
                    }
                }
                if ($drawing['kind'] === 'near') {
                    $keys[] = $drawing['rounded']['v'];
                }
            }
            $this->assertNotEmpty($keys, "$where doesn't point at anything");
            if ($exercise['choose']) {
                $options = $exercise['choices'] ? array_keys($exercise['choices']) : array_keys(collect($exercise['scene'])->where('kind', 'tags')->last()['tags']);
                $this->assertContains($exercise['answer'], $options, $where);
            } else {
                $this->assertNotEmpty(array_filter($keys, fn ($key) => abs($key - $exercise['answer']) < .006), "$where: {$exercise['answer']} isn't where the explanation points");
                $this->assertTrue(Maths::right($exercise, (string) $exercise['answer']), $where);
                $this->assertFalse(Maths::right($exercise, (string) ($exercise['answer'] + 1)), $where);
            }
        }
        // four sets of numbers of each kind: whoever gets one wrong has others
        $this->assertSame(count(Maths::all()) * Maths::EXERCISES * 4, $count);
    }

    public function test_a_number_is_read_however_it_is_written(): void
    {
        foreach (['en' => ['1,234.50' => 1234.5, '1,234' => 1234, '12.5' => 12.5, '12,5' => 12.5, 'Ƶ 4.70' => 4.7, '1.234' => 1.234],
            'es' => ['1.234,50 Ƶ' => 1234.5, '1.234' => 1234, '4,7' => 4.7, '4.70' => 4.7, '12 %' => 12, '12.5' => 12.5],
            'fr' => ["1\u{202F}234,50" => 1234.5, '1 234' => 1234, '0,25' => .25, '0.25' => .25],
            'de' => ['1.234.567' => 1234567, '1234,5' => 1234.5, '1.234' => 1234, '−5' => -5, 'abc' => null, '' => null]] as $locale => $texts) {
            app()->setLocale($locale);
            foreach ($texts as $typed => $number) {
                $this->assertEquals($number, Maths::read((string) $typed), "$locale: $typed");
            }
        }
    }

    public function test_every_question_and_word_is_in_every_language(): void
    {
        $used = ['ask' => [], 'w' => []];
        $words = function ($value) use (&$used, &$words) {
            if (is_array($value)) {
                if (array_key_exists('say', $value)) {
                    $value['word'] && $used['w'][$value['word']] = true;
                } else {
                    array_map($words, $value);
                }
            }
        };
        foreach ($this->exercises() as [, , , $exercise]) {
            $used['ask'][$exercise['ask']] = true;
            $words($exercise['scene']);
            $words($exercise['how']);
            foreach ($exercise['choices'] ?? [] as $word) {
                $used['w'][$word] = true;
            }
        }
        foreach (array_keys(Maths::all()) as $slug) {
            $words(Maths::steps($slug));
        }
        foreach (self::LOCALES as $locale) {
            app()->setLocale($locale);
            foreach ($used as $kind => $keys) {
                foreach (array_keys($keys) as $key) {
                    $this->assertTrue(trans()->hasForLocale("maths.$kind.$key", $locale), "$locale maths.$kind.$key");
                }
            }
            foreach (Maths::all() as $slug => $lesson) {
                $this->assertCount(3, __('maths.learn.' . $slug), "$locale $slug");
                $this->assertNotSame('learning.names.maths-' . $slug, __('learning.names.maths-' . $slug));
            }
        }
    }

    public function test_the_lessons_are_the_ones_of_the_level_and_each_level_has_its_own(): void
    {
        foreach (['Junior' => ['change', 'percent'], 'Rookie' => ['discount', 'pay'], 'Intermediate' => ['bands', 'compound']] as $level => $lessons) {
            $page = $this->actingAs($this->student($level))->get(route('academy.maths'))->assertOk();
            foreach (['own' => $lessons, 'others' => []] as $list => $slugs) {
                foreach ($slugs as $slug) {
                    $this->assertArrayHasKey('maths-' . $slug, $page->viewData($list)->all(), "$level $slug");
                }
            }
            $this->assertArrayHasKey('maths-pisa', $page->viewData('own')->all());
        }
        // after the Intermediate there is no maths of their own: the Intermediate's comes first
        $page = $this->actingAs($this->student('Advance'))->get(route('academy.maths'))->assertOk();
        $this->assertArrayHasKey('maths-shares', $page->viewData('own')->all());
        // all the lessons' FinHero tasks exist, and no task has two
        $tasks = collect(Maths::all())->flatMap->tasks;
        $this->assertSame($tasks->count(), $tasks->unique()->count());
        $this->assertEmpty($tasks->diff(array_keys(FinheroTaskCatalog::TASKS))->all());
    }

    public function test_every_lesson_opens_with_its_first_exercise(): void
    {
        $student = $this->student();
        foreach (Maths::all() as $slug => $lesson) {
            $this->actingAs($student)->get(route('academy.maths.lesson', $slug))->assertOk()
                ->assertSee(Learning::name('maths-' . $slug))->assertSee(__('maths.learn.' . $slug)[2])->assertDontSee('maths.w.')->assertDontSee('maths.ask.');
        }
        $this->actingAs($student)->get(route('academy.maths.lesson', 'magic'))->assertNotFound();
        foreach (['es', 'fr', 'de'] as $locale) {
            $this->actingAs($this->student('Rookie', ['default_language' => $locale]))->get(route('academy.maths.lesson', 'discount'))->assertOk()->assertSee(__('maths.learn.discount', [], $locale)[2])->assertDontSee('maths.');
        }
    }

    public function test_a_hybrid_class_gets_the_questions_in_both_languages(): void
    {
        $student = $this->student('Rookie', ['default_language' => 'es', 'language_level' => 'hybrid']);
        $this->actingAs($student)->get(route('academy.maths.lesson', 'discount'))->assertOk()->assertSee('class="zv-hy"', false);
        $answer = $this->actingAs($student)->postJson(route('academy.maths.answer', 'discount'), ['n' => 1, 'set' => 0, 'answer' => '99999', 'then' => 2])->assertOk()->json();
        $this->assertFalse($answer['right']);
        foreach (['how', 'next'] as $piece) {
            $this->assertStringNotContainsString('maths.', $answer[$piece]);
        }
    }

    public function test_a_lesson_is_done_kind_by_kind_and_a_wrong_answer_brings_another_like_it(): void
    {
        $student = $this->student();
        $class = SchoolClass::find($student->grade);
        $event = LearningActivities::give($class, 'maths-discount', 'required', Carbon::parse('2026-12-01'), Carbon::parse('2026-12-31'));
        $post = fn (array $data) => $this->actingAs($student)->postJson(route('academy.maths.answer', 'discount'), $data)->assertOk()->json();

        // wrong: how it is done, the same kind with other numbers and nothing kept
        $wrong = $post(['n' => 1, 'set' => 3, 'answer' => '1', 'then' => 2]);
        $this->assertFalse($wrong['right']);
        $this->assertStringContainsString('data-n="1" data-set="0"', $wrong['next']);
        $this->assertStringContainsString(__('maths.wrong'), $wrong['how']);
        $this->assertSame(0, LearningProgress::count());

        // right: the next kind; the last one finishes it, on the class's calendar too
        for ($n = 1; $n <= Maths::EXERCISES; $n++) {
            $right = $post(['n' => $n, 'set' => 0, 'answer' => (string) Maths::exercise('discount', $n, 0)['answer'], 'first' => $n > 1, 'then' => $n < Maths::EXERCISES ? $n + 1 : null]);
            $this->assertTrue($right['right'], "kind $n");
            $this->assertSame($n, $right['state']['count']);
            $n < Maths::EXERCISES ? $this->assertStringContainsString('data-n="' . ($n + 1) . '"', $right['next']) : $this->assertNull($right['next']);
        }
        $this->assertTrue($right['state']['done']);
        $this->assertTrue(DB::table('activity_completions')->where('student_id', $student->id)->where('activity_id', $event->id)->exists());
        $this->assertSame(Maths::EXERCISES - 1, LearningProgress::where('student_id', $student->id)->first()->right());

        // a tutor trying it out leaves nothing behind, and an exercise that doesn't exist is no answer
        $tutor = User::factory()->create(['role' => 3, 'sid' => '1']);
        $this->actingAs($tutor)->postJson(route('academy.maths.answer', 'discount'), ['n' => 1, 'set' => 0, 'answer' => (string) Maths::exercise('discount', 1, 0)['answer']])->assertOk()->assertJson(['right' => true]);
        $this->assertSame(0, LearningProgress::where('student_id', $tutor->id)->count());
        $this->actingAs($student)->postJson(route('academy.maths.answer', 'discount'), ['n' => 1, 'set' => 99, 'answer' => '1'])->assertNotFound();
        $this->actingAs($student)->postJson(route('academy.maths.answer', 'discount'), ['n' => 9, 'set' => 0, 'answer' => '1'])->assertUnprocessable();
    }

    public function test_the_lesson_goes_on_where_the_student_left_it(): void
    {
        $student = $this->student();
        foreach ([1, 2] as $n) {
            $this->actingAs($student)->postJson(route('academy.maths.answer', 'unit'), ['n' => $n, 'set' => 0, 'answer' => (string) Maths::exercise('unit', $n, 0)['answer']])->assertJson(['right' => true]);
        }
        $page = $this->actingAs($student)->get(route('academy.maths.lesson', 'unit'))->assertOk();
        $this->assertSame([3, 4, 5], $page->viewData('todo'));
        $this->assertSame(3, $page->viewData('exercise')['n']);
    }

    public function test_a_finhero_task_leads_to_its_maths_and_back(): void
    {
        $student = $this->student();
        $lesson = route('academy.maths.lesson', ['discount', 'task' => 'task-21']);
        $this->actingAs($student)->get(route('task.page', 'task-21'))->assertOk()->assertSee($lesson, false)->assertSee(__('maths.help'));
        // a task without a lesson has no link
        $this->actingAs($student)->get(route('task.page', 'task-1'))->assertOk()->assertDontSee(__('maths.help'));

        $this->actingAs($student)->get($lesson)->assertOk()->assertSee(__('maths.to_task'))->assertSee(__('maths.use'))->assertSee(route('task.page', 'task-21'), false);
        // not from a task, nor from one that isn't its own: to all the lessons
        foreach ([[], ['task' => 'task-1']] as $query) {
            $this->actingAs($student)->get(route('academy.maths.lesson', ['discount'] + $query))->assertOk()->assertDontSee(__('maths.to_task'))->assertDontSee(__('maths.use'));
        }
        // unless their class is doing that task now
        DB::table('finhero_activity_registry')->insert(['type' => 'task', 'activity_key' => 'task_21', 'activity_name' => 'Task 21', 'sid' => '1', 'cid' => $student->grade, 'is_active' => 1,
            'start_date' => '2026-12-01', 'end_date' => '2026-12-31', 'max_points' => 6, 'created_at' => now(), 'updated_at' => now()]);
        $this->actingAs($student)->get(route('academy.maths.lesson', 'discount'))->assertOk()->assertSee(__('maths.use'))->assertDontSee(__('maths.to_task'));
    }

    public function test_the_academy_shows_the_maths_and_only_boxes_with_something_in_them(): void
    {
        $student = $this->student();
        $level = GradeLevel::where('name', 'Rookie')->value('id');
        CurriculumCategory::where('grade_level_id', $level)->delete();
        $empty = CurriculumCategory::create(['grade_level_id' => $level, 'name' => 'Graphics', 'sort_order' => 1]);
        $full = CurriculumCategory::create(['grade_level_id' => $level, 'name' => 'Exams', 'sort_order' => 2]);
        CurriculumItem::create(['category_id' => $full->id, 'title' => 'An exam', 'type' => 'quiz', 'is_active' => true, 'sort_order' => 1]);

        $this->actingAs($student)->get(route('academy.index'))->assertOk()
            ->assertSee(route('academy.maths'), false)->assertSee(__('maths.card'))
            ->assertSee(route('academy.category', $full), false)->assertDontSee(route('academy.category', $empty), false);
        $this->actingAs($student)->get(route('pisa.index'))->assertOk()->assertSee(route('academy.maths.lesson', 'pisa'), false);
    }
}
