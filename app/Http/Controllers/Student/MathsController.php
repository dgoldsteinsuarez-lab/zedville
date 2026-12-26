<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\LearningActivities;
use App\Support\Hybrid;
use App\Support\Learning;
use App\Support\Level;
use App\Support\Maths;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * The Academy's maths (Daniel, 2026-12-25; App\Support\Maths): the lessons of the student's level first and the others
 * after them. A lesson is three drawings and five exercises, marked here: right, and the next one comes; wrong, and the
 * student sees how it is done and gets another like it with other numbers. Its five kinds of exercise solved, the
 * activity is done (App\Services\LearningActivities).
 */
class MathsController extends Controller
{
    public function __construct(private LearningActivities $activities)
    {
    }

    public function index()
    {
        $user = Auth::user();
        // the maths goes up to the Intermediate: the levels after it see the Intermediate's as theirs
        $level = min(Level::order($user), Level::INTERMEDIATE);
        $all = Learning::all('maths');
        $states = $this->activities->states($user, array_keys($all));
        [$own, $others] = collect($all)->each(fn ($one) => $one->state = $states[$one->key])
            ->partition(fn ($one) => !$level || in_array($level, $one->levels, true) || $one->state->position);

        return view('education.academy.maths.index', compact('own', 'others'));
    }

    public function lesson(Request $request, string $lesson)
    {
        $one = Learning::get('maths-' . $lesson);
        abort_unless($one, 404);
        $user = Auth::user();
        $tasks = Maths::all()[$lesson]->tasks;
        // a FinHero task links to its maths (finhero/_pisa-level): the way back is to the task
        $from = str_replace('-', '_', (string) $request->query('task'));
        $from = in_array($from, $tasks, true) ? $from : null;
        $state = $this->activities->state($user, $one->key);
        $all = range(1, Maths::EXERCISES);
        // the ones not solved yet this time; all of them for whoever comes back to practise
        $todo = array_values(array_diff($all, $state->now)) ?: $all;

        return view('education.academy.maths.lesson', [
            'one' => $one, 'state' => $state, 'steps' => Maths::steps($lesson), 'texts' => __('maths.learn.' . $lesson), 'todo' => $todo,
            'exercise' => Maths::exercise($lesson, $todo[0], Maths::firstSet($lesson, $todo[0], $user)),
            'from' => $this->taskUrl($from), 'use' => $this->taskUrl($from ?? $this->running($user, $tasks)),
        ]);
    }

    /** The FinHero task of these the student's class is doing now, to use the lesson in it. */
    private function running(User $user, array $tasks): ?string
    {
        $grade = $user->gradeRelation?->grade_id;

        return DB::table('finhero_activity_registry')->where('type', 'task')->whereIn('activity_key', $tasks)->where('sid', $user->sid)->where('is_active', 1)
            ->where(fn ($q) => $q->where('cid', $user->grade)->when($grade, fn ($q) => $q->orWhere('grade_id', $grade)))
            ->where(fn ($q) => $q->whereNull('start_date')->orWhere('start_date', '<=', today()->toDateString()))
            ->where(fn ($q) => $q->whereNull('end_date')->orWhere('end_date', '>=', today()->toDateString()))
            ->value('activity_key');
    }

    private function taskUrl(?string $task): ?string
    {
        return $task ? route('task.page', str_replace('_', '-', $task)) : null;
    }

    /** Marks an exercise and gives how it is done, how the student is doing and the one that comes after. */
    public function answer(Request $request, string $lesson)
    {
        $key = 'maths-' . $lesson;
        abort_unless(Learning::get($key), 404);
        $data = $request->validate([
            'n' => ['required', 'integer', 'between:1,' . Maths::EXERCISES],
            'set' => ['required', 'integer', 'min:0'],
            'answer' => ['required', 'string', 'max:40'],
            'first' => ['nullable', 'boolean'],
            // the kind of exercise the page shows after this one, if there are more
            'then' => ['nullable', 'integer', 'between:1,' . Maths::EXERCISES],
        ]);
        $exercise = Maths::exercise($lesson, $data['n'], $data['set']);
        abort_unless($exercise, 404);

        $user = Auth::user();
        $right = Maths::right($exercise, $data['answer']);
        $state = $right && (int) $user->role === 4 ? $this->activities->piece($user, $key, (string) $data['n'], (bool) ($data['first'] ?? true)) : $this->activities->state($user, $key);
        $next = match (true) {
            !$right => Maths::exercise($lesson, $data['n'], ($data['set'] + 1) % $exercise['sets']),
            isset($data['then']) => Maths::exercise($lesson, $data['then'], Maths::firstSet($lesson, $data['then'], $user)),
            default => null,
        };

        return response()->json([
            'right' => $right,
            'how' => Hybrid::fragment(view('education.academy.maths._how', ['exercise' => $exercise, 'right' => $right])->render()),
            'next' => $next ? Hybrid::fragment(view('education.academy.maths._exercise', ['exercise' => $next, 'lesson' => $lesson])->render()) : null,
            'state' => ['count' => $state->count, 'needs' => $state->needs, 'done' => $state->done],
        ]);
    }
}
