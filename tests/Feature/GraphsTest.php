<?php

namespace Tests\Feature;

use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\LearningProgress;
use App\Models\SchoolClass;
use App\Models\User;
use App\Services\LearningActivities;
use App\Support\Graphs;
use App\Support\Hybrid;
use App\Support\Learning;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * The Academy's economics graphs (Daniel, 2026-12-25: «una sección de gráficos de Economía para IB: se les muestra un
 * gráfico y deben elegir qué gráfico es; ver un gráfico y elegir un dato; dos gráficos y elegir el nombre o, tras una
 * descripción de la situación, qué gráfico la explica»): App\Support\Graphs and its drawings.
 */
class GraphsTest extends TestCase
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

    private function student(string $level = 'Advance', array $class = []): User
    {
        $grade = Grade::create(['sid' => '1', 'name' => $level . ' ' . uniqid(), 'grade_level_id' => GradeLevel::where('name', $level)->value('id'), 'start_month' => 9]);
        $class = SchoolClass::create($class + ['sid' => '1', 'name' => 'C' . $grade->id, 'grade_id' => $grade->id]);
        $user = User::factory()->create(['role' => 4, 'sid' => '1', 'grade' => $class->id, 'created_at' => '2026-10-01']);
        $this->finishActivation($user);

        return $user;
    }

    /** Every graph once: id => [topic, graph]. */
    private function graphs(): array
    {
        $all = [];
        foreach (Graphs::topics() as $topic) {
            foreach (Graphs::graphs($topic) as $id => $graph) {
                $all[$id] ??= [$topic, $graph];
            }
        }

        return $all;
    }

    /** What an answer sends: which question it is, by its number. */
    private function number(string $topic, string $id): int
    {
        return array_search($id, Graphs::questions($topic), true);
    }

    public function test_every_graph_is_drawn_and_has_its_words_in_every_language(): void
    {
        $graphs = $this->graphs();
        foreach (self::LOCALES as $locale) {
            app()->setLocale($locale);
            foreach ($graphs as $id => [$topic, $graph]) {
                foreach ([false, true] as $small) {
                    $svg = $graph['draw']()->svg($small, 'A graph');
                    $this->assertNotFalse(@simplexml_load_string($svg), "$locale $id");
                    $this->assertStringNotContainsString('graphs.', $svg, "$locale $id");
                    $this->assertDoesNotMatchRegularExpression('/="[^"]*(NAN|INF)/', $svg, "$locale $id");
                }
                foreach (['name', 'why', 'case'] as $text) {
                    $this->assertTrue(trans()->hasForLocale("graphs.g.$id.$text", $locale), "$locale $id $text");
                }
            }
            foreach (Graphs::topics() as $topic) {
                $this->assertTrue(trans()->hasForLocale("graphs.topics.$topic", $locale), "$locale $topic");
            }
        }
        // the wrong names are other graphs, and all of them are different
        foreach ($graphs as $id => [, $graph]) {
            $this->assertCount(4, array_unique([$id, ...$graph['near']]), $id);
            foreach (array_filter([...$graph['near'], $graph['pair'] ?? null]) as $other) {
                $this->assertArrayHasKey($other, $graphs, "$id: $other");
            }
        }
    }

    public function test_every_question_has_one_right_answer_among_different_ones(): void
    {
        $places = [];
        foreach (self::LOCALES as $locale) {
            app()->setLocale($locale);
            foreach (Graphs::topics() as $topic) {
                $questions = Graphs::questions($topic);
                $this->assertGreaterThanOrEqual(Graphs::NEEDS, count($questions), $topic);
                $this->assertSame($questions, array_unique($questions), $topic);
                foreach ([1, 20] as $turn) {
                    $this->assertEqualsCanonicalizing($questions, Graphs::order($topic, $turn), $topic);
                }
                foreach ($questions as $id) {
                    foreach ([0, 1] as $set) {
                        $one = Graphs::question($topic, $id, $set);
                        $where = "$locale $topic $id/$set";
                        $this->assertCount($one['kind'] === 'pair' ? 2 : 4, array_unique(array_map(fn ($option) => mb_strtolower(strip_tags($option)), $one['options'])), "$where: " . implode(' | ', $one['options']));
                        $this->assertArrayHasKey($one['answer'], $one['options'], $where);
                        $this->assertCount($one['kind'] === 'pair' ? 2 : 1, $one['plots'], $where);
                        $words = strip_tags(implode(' ', [$one['ask'], $one['says'], $one['how'], $one['why'], ...$one['options']]));
                        $this->assertDoesNotMatchRegularExpression('/graphs\.|(^|\s):[a-z]|\b[nzdptly]:\S|\b(up|down):\d/', $words, $where);
                        $places[$one['kind']][$one['answer']] = true;
                    }
                }
            }
        }
        // the right one isn't always in the same place
        $this->assertCount(4, $places['name']);
        $this->assertCount(4, $places['read']);
        $this->assertCount(2, $places['pair']);
    }

    /** "40 × (10 − 7)" worked out. */
    private function work(string $sum): float
    {
        while (preg_match('/\(([^()]+)\)/', $sum, $found)) {
            $sum = str_replace($found[0], (string) $this->work($found[1]), $sum);
        }
        $total = 0;
        foreach (preg_split('/ (?=[+−] )/u', trim($sum)) as $part) {
            $sign = str_starts_with($part, '−') ? -1 : 1;
            $value = null;
            foreach (preg_split('/ (?=[×÷] )/u', trim(preg_replace('/^[+−] /u', '', $part))) as $factor) {
                $number = (float) preg_replace('/^[×÷] /u', '', $factor);
                $value = $value === null ? $number : (str_starts_with($factor, '×') ? $value * $number : $value / $number);
            }
            $total += $sign * $value;
        }

        return $total;
    }

    public function test_every_number_is_worked_out_right(): void
    {
        $sums = 0;
        foreach (Graphs::topics() as $topic) {
            foreach (Graphs::graphs($topic) as $id => $graph) {
                foreach ($graph['read'] ?? [] as $read) {
                    foreach (preg_split('/ (?:·|→) /u', preg_replace('/\b[AB]: /', '', $read[4] ?? '')) as $sum) {
                        if (!str_contains($sum, '=')) {
                            continue;
                        }
                        // "p:30 ÷ p:10" are both percentages; only an answer in % is a part of one
                        $plain = preg_replace('/\b[nzdpt]:/', '', $sum);
                        [$left, $right] = explode(' = ', $plain) + [1 => ''];
                        if (preg_match('/[A-Z]/', $left)) {
                            continue;   // where two curves cross: "D = S_2"
                        }
                        $worth = $this->work($left) * (str_contains(explode(' = ', $sum)[1], 'p:') && !str_contains($left, '100 −') ? 100 : 1);
                        $this->assertEqualsWithDelta((float) $right, $worth, .001, "$topic $id: $sum");
                        $sums++;
                    }
                }
            }
        }
        $this->assertGreaterThan(40, $sums);
    }

    public function test_the_topics_are_in_the_course_s_order_with_the_class_s_own_first(): void
    {
        $student = $this->student();
        $page = $this->actingAs($student)->get(route('academy.graphs'))->assertOk()->assertDontSee('graphs.');
        $this->assertSame([1, 2, 3, 4], $page->viewData('units')->keys()->all());
        $this->assertSame(['2.1', '2.2', '2.3', '2.4', '2.5', '2.6', '2.7', '2.8', '2.11'], $page->viewData('units')[2]->keys()->all());
        $this->assertSame(['4.1', '4.2', '4.4', '4.5', '4.6', '4.7', '4.9'], $page->viewData('units')[4]->keys()->all());
        $this->assertSame(['sl', 'hl'], $page->viewData('units')[2]['2.5']->keys()->all());
        $this->assertSame('graphs-1_1', $page->viewData('next')->key);
        foreach (Graphs::topics() as $topic) {
            $page->assertSee(route('academy.graphs.topic', $topic), false);
        }

        LearningActivities::give(SchoolClass::find($student->grade), 'graphs-3_4', 'required', Carbon::parse('2026-12-01'), Carbon::parse('2026-12-31'));
        $page = $this->actingAs($student)->get(route('academy.graphs'))->assertOk()->assertSee(__('learning.yours'));
        $this->assertSame('graphs-3_4', $page->viewData('next')->key);
    }

    public function test_every_topic_opens_in_every_language(): void
    {
        $student = $this->student();
        foreach (Graphs::topics() as $topic) {
            $page = $this->actingAs($student)->get(route('academy.graphs.topic', $topic))->assertOk()->assertSee(__('graphs.topics.' . $topic))->assertDontSee('graphs.g.')->assertDontSee('graphs.ask.');
            $this->assertCount(Graphs::NEEDS, $page->viewData('todo'), $topic);
            // the page asks by number: the ids would give the answers away
            foreach (Graphs::questions($topic) as $id) {
                $page->assertDontSee('"' . $id . '"', false);
            }
        }
        foreach (['es', 'fr', 'de'] as $locale) {
            $this->actingAs($this->student('Advance', ['default_language' => $locale]))->get(route('academy.graphs.topic', '2_3'))->assertOk()->assertSee(__('graphs.topics.2_3', [], $locale));
        }
        $this->actingAs($student)->get(route('academy.graphs.topic', '9_9'))->assertNotFound();
        // the topic after an SL one is SL too; after an HL one, the next of all
        $this->assertSame('2_6', $this->actingAs($student)->get(route('academy.graphs.topic', '2_5'))->viewData('next'));
        $this->assertSame('2_6', $this->actingAs($student)->get(route('academy.graphs.topic', '2_5_hl'))->viewData('next'));
        $this->assertNull($this->actingAs($student)->get(route('academy.graphs.topic', '4_9'))->viewData('next'));
    }

    public function test_six_right_answers_finish_a_topic_and_a_wrong_one_comes_back(): void
    {
        $student = $this->student();
        $event = LearningActivities::give(SchoolClass::find($student->grade), 'graphs-2_3', 'required', Carbon::parse('2026-12-01'), Carbon::parse('2026-12-31'));
        $post = fn (array $data) => $this->actingAs($student)->postJson(route('academy.graphs.answer', '2_3'), $data)->assertOk()->json();
        $todo = $this->actingAs($student)->get(route('academy.graphs.topic', '2_3'))->viewData('todo');
        $questions = Graphs::questions('2_3');

        // wrong: which one it was and what there was to see; the only one left comes back at once with its options moved
        ['n' => $n, 'set' => $set] = $todo[0];
        $one = Graphs::question('2_3', $questions[$n], $set);
        $wrong = $post(['n' => $n, 'set' => $set, 'answer' => $one['answer'] ? 0 : 1, 'then' => null]);
        $this->assertFalse($wrong['right']);
        $this->assertSame($one['answer'], $wrong['answer']);
        $this->assertStringContainsString(e(__('maths.wrong')), $wrong['how']);
        $this->assertStringContainsString('data-choice="0"', $wrong['next']);
        $this->assertSame(0, LearningProgress::count());

        // right: the question after it; the sixth one finishes the topic, on the class's calendar too
        foreach ($todo as $i => ['n' => $n, 'set' => $set]) {
            $one = Graphs::question('2_3', $questions[$n], $set);
            $right = $post(['n' => $n, 'set' => $set, 'answer' => $one['answer'], 'first' => $i > 0, 'then' => $todo[$i + 1] ?? null]);
            $this->assertTrue($right['right'], $one['id']);
            $this->assertSame($i + 1, $right['state']['count']);
            $this->assertSame($one['kind'] === 'pair', is_array($right['names']));
            isset($todo[$i + 1]) ? $this->assertStringContainsString('zq-ask', $right['next']) : $this->assertNull($right['next']);
        }
        $this->assertTrue($right['state']['done']);
        $this->assertTrue(DB::table('activity_completions')->where('student_id', $student->id)->where('activity_id', $event->id)->exists());
        $this->assertSame(Graphs::NEEDS - 1, LearningProgress::where('student_id', $student->id)->first()->right());

        // whoever goes on gets others
        $more = $this->actingAs($student)->get(route('academy.graphs.topic', '2_3'))->viewData('todo');
        $this->assertCount(Graphs::NEEDS, $more);
        $this->assertEmpty(array_intersect(array_column($more, 'n'), array_column($todo, 'n')));

        // a tutor trying it out leaves nothing behind, and a question that doesn't exist is no answer
        $tutor = User::factory()->create(['role' => 3, 'sid' => '1']);
        $this->actingAs($tutor)->postJson(route('academy.graphs.answer', '2_3'), ['n' => 0, 'set' => 0, 'answer' => Graphs::question('2_3', $questions[0], 0)['answer']])->assertOk()->assertJson(['right' => true]);
        $this->assertSame(0, LearningProgress::where('student_id', $tutor->id)->count());
        $this->actingAs($student)->postJson(route('academy.graphs.answer', '2_3'), ['n' => 999, 'set' => 0, 'answer' => 0])->assertUnprocessable();
        $this->actingAs($student)->postJson(route('academy.graphs.answer', '9_9'), ['n' => 0, 'set' => 0, 'answer' => 0])->assertNotFound();
    }

    public function test_a_topic_goes_on_where_the_student_left_it(): void
    {
        $student = $this->student();
        $todo = $this->actingAs($student)->get(route('academy.graphs.topic', '2_1'))->viewData('todo');
        foreach (array_slice($todo, 0, 2) as ['n' => $n, 'set' => $set]) {
            $this->postJson(route('academy.graphs.answer', '2_1'), ['n' => $n, 'set' => $set, 'answer' => Graphs::question('2_1', Graphs::questions('2_1')[$n], $set)['answer']])->assertJson(['right' => true]);
        }
        $this->assertSame(array_slice($todo, 2), $this->get(route('academy.graphs.topic', '2_1'))->viewData('todo'));
        $this->assertSame('graphs-2_1', $this->get(route('academy.graphs'))->viewData('next')->key);
    }

    /** In a hybrid class the question is in both languages; what there is to see in a graph isn't explained. */
    public function test_a_hybrid_class_gets_the_questions_in_both_languages_without_the_explanations(): void
    {
        $student = $this->student('Advance', ['default_language' => 'es', 'language_level' => 'hybrid']);
        $this->actingAs($student)->get(route('academy.graphs.topic', '2_3'))->assertOk()
            ->assertSee(__('graphs.g.eq.name', [], 'es'))->assertDontSee(__('graphs.g.eq.why', [], 'es'))->assertDontSee(__('graphs.g.eq.why', [], 'en'));
        $answer = $this->actingAs($student)->postJson(route('academy.graphs.answer', '2_3'), ['n' => $this->number('2_3', 'n:eq'), 'set' => 0, 'answer' => 0, 'then' => ['n' => $this->number('2_3', 'r:shortage:0'), 'set' => 0]])->assertOk()->json();
        $this->assertStringNotContainsString(__('graphs.g.eq.why', [], 'es'), $answer['how']);
        $this->assertStringContainsString('zq-ask', $answer['next']);
        $this->assertStringNotContainsString('graphs.', $answer['next']);
    }

    /** The Academy offers them to the two levels of the IB course, and to whoever's class has some. */
    public function test_the_academy_has_the_graphs_for_the_ib_levels(): void
    {
        foreach (['Advance' => true, 'Advance Economist' => true, 'Intermediate' => false, 'Junior' => false] as $level => $has) {
            $page = $this->actingAs($this->student($level))->get(route('academy.index'))->assertOk();
            $has ? $page->assertSee(route('academy.graphs'), false)->assertSee(__('graphs.card')) : $page->assertDontSee(route('academy.graphs'), false);
        }
        $student = $this->student('Intermediate');
        LearningActivities::give(SchoolClass::find($student->grade), 'graphs-2_1', 'optional', Carbon::parse('2026-12-01'), Carbon::parse('2026-12-31'));
        $this->actingAs($student)->get(route('academy.index'))->assertOk()->assertSee(route('academy.graphs'), false);
        $this->assertSame('Graphs: Demand', Learning::title('graphs-2_1'));
    }
}
