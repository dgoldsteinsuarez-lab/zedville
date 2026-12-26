<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Services\LearningActivities;
use App\Support\Graphs;
use App\Support\Hybrid;
use App\Support\Learning;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * The Academy's economics graphs (Daniel, 2026-12-25; App\Support\Graphs): the topics of the IB course in its order,
 * each with its graphs to look at and six questions about them. They are marked here: a wrong one shows the right
 * answer and comes back at the end. With the six answered the activity is done (App\Services\LearningActivities).
 */
class GraphsController extends Controller
{
    public function __construct(private LearningActivities $activities)
    {
    }

    public function index()
    {
        $user = Auth::user();
        $all = Learning::all('graphs');
        $states = $this->activities->states($user, array_keys($all));
        foreach ($all as $key => $one) {
            $one->state = $states[$key];
            [$one->code, $one->hl] = Graphs::code(substr($key, 7));
        }
        // a line for each topic of the course, with its HL part beside it
        $units = collect($all)->groupBy('code')->map(fn ($topic) => $topic->keyBy(fn ($one) => $one->hl ? 'hl' : 'sl'))
            ->groupBy(fn ($topic) => (int) $topic->first()->code, true);
        // what their class has given goes first, then what is half done and then the course's order
        $next = collect($all)->reject(fn ($one) => $one->state->done)->sortBy(fn ($one) => match (true) {
            $one->state->position === 'required' => 0,
            $one->state->position !== null => 1,
            $one->state->count > 0 => 2,
            !$one->hl => 3,
            default => 4,
        })->first();

        return view('education.academy.graphs.index', compact('units', 'next'));
    }

    public function topic(string $topic)
    {
        $one = Learning::get('graphs-' . $topic);
        abort_unless($one, 404);
        $user = Auth::user();
        $state = $this->activities->state($user, $one->key);
        $questions = Graphs::questions($topic);
        $queue = Graphs::queue($topic, $user, $state);
        $set = Graphs::turn($user);
        // the topic after this one; the HL parts are only for the ones who come from another
        $after = collect(Graphs::topics())->skipUntil(fn ($other) => $other === $topic)->skip(1);

        return view('education.academy.graphs.topic', [
            'one' => $one, 'topic' => $topic, 'state' => $state, 'graphs' => Graphs::graphs($topic),
            // the page knows the questions by their number, so that it doesn't say what they are about
            'todo' => array_map(fn ($id) => ['n' => array_search($id, $questions, true), 'set' => $set], $queue),
            'question' => Graphs::question($topic, $queue[0], $set),
            'next' => $after->first(fn ($other) => Graphs::code($topic)[1] || !Graphs::code($other)[1]),
        ]);
    }

    /** Marks a question, and gives what there is to see in it, how the student is doing and the question after it. */
    public function answer(Request $request, string $topic)
    {
        $key = 'graphs-' . $topic;
        abort_unless(Learning::get($key), 404);
        $questions = Graphs::questions($topic);
        $number = ['integer', 'between:0,' . (count($questions) - 1)];
        $data = $request->validate([
            'n' => ['required', ...$number],
            'set' => ['required', 'integer', 'min:0'],
            'answer' => ['required', 'integer', 'between:0,3'],
            'first' => ['nullable', 'boolean'],
            // the question the page has after this one, if there are more
            'then.n' => ['nullable', ...$number],
            'then.set' => ['required_with:then.n', 'integer', 'min:0'],
        ]);

        $user = Auth::user();
        $question = Graphs::question($topic, $questions[$data['n']], $data['set']);
        $right = $question['answer'] === (int) $data['answer'];
        $state = $right && (int) $user->role === 4 ? $this->activities->piece($user, $key, $question['id'], (bool) ($data['first'] ?? true)) : $this->activities->state($user, $key);
        $next = match (true) {
            isset($data['then']['n']) => Graphs::question($topic, $questions[$data['then']['n']], $data['then']['set']),
            !$right => Graphs::question($topic, $question['id'], $data['set'] + 1),
            default => null,
        };

        return response()->json([
            'right' => $right,
            'answer' => $question['answer'],
            'names' => $question['kind'] === 'pair' ? array_map(fn ($name) => Hybrid::fragment(Hybrid::side($name, 'target')), $question['options']) : null,
            'how' => Hybrid::fragment(view('education.academy.graphs._how', compact('question', 'right'))->render()),
            'next' => $next ? Hybrid::fragment(view('education.academy.graphs._question', ['question' => $next])->render()) : null,
            'state' => ['count' => $state->count, 'needs' => $state->needs, 'done' => $state->done],
        ]);
    }
}
