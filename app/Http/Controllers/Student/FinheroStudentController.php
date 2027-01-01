<?php
// ============================================================
// FILE: app/Http/Controllers/Student/FinheroStudentController.php
// ============================================================
namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\FinheroBadgeRecord;
use App\Models\FinheroLibraryModule;
use App\Services\FinheroBadgeCalculatorService;
use App\Services\Finhero\BudgetMonth;
use App\Services\FinheroPointService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FinheroStudentController extends Controller
{
    public function __construct(private FinheroBadgeCalculatorService $calculator)
    {
    }

    /** GET /finhero-badge — renders the student FinHero badge page */
    public function index()
    {
        return view('finhero.index');
    }

    /** GET /finhero-badge/data — JSON badge data for the logged-in student */
    public function data(): JsonResponse
    {
        // TODO: confirm how to get the logged-in student ID
        $studentId = Auth::id();
        $academicYear = $this->calculator->getAcademicYear(now()->month, now()->year, (int) Auth::id());

        $records = FinheroBadgeRecord::where('student_id', $studentId)
            ->where('academic_year', $academicYear)
            ->orderBy('year')->orderBy('month')
            ->get()
            ->map(fn($r) => [
                'month' => $r->month,
                'year' => $r->year,
                'quiz_pts' => $r->quiz_pts,
                'library_pts' => $r->library_pts,
                'activity_pts' => $r->activity_pts,
                'total_earned' => $r->total_earned,
                'total_available' => $r->total_available,
                'monthly_pct' => $r->monthly_pct,
                'monthly_badge' => $r->effective_monthly_badge,
                'monthly_badge_points' => $r->monthly_badge_points,
                'accumulated_points' => $r->accumulated_points,
                'accumulated_badge' => $r->accumulated_badge,
                'is_overridden' => $r->is_overridden,
                'badge_meta' => FinheroBadgeRecord::BADGE_META[$r->effective_monthly_badge],
            ]);

        $current = $records->last();

        return response()->json([
            'student_id' => $studentId,
            'academic_year' => $academicYear,
            'current_month' => $current,
            'accumulated_badge' => $current['accumulated_badge'] ?? 'NONE',
            'accumulated_points' => $current['accumulated_points'] ?? 0,
            'history' => $records,
            'badge_meta' => FinheroBadgeRecord::BADGE_META,
        ]);
    }

    /**
     * POST /finhero/award-points
     * Called by IT from within any activity when a student earns points.
     * Body: { activity_key: 'task_1', points: 1 }
     *
     * This is the INTEGRATION POINT for every new activity IT builds.
     * When a student completes an activity, IT calls this endpoint.
     * The badge calculator picks it up on the next monthly run.
     */
    public function awardPoints(Request $request): JsonResponse
    {
        $v = $request->validate([
            'activity_key' => [
                'required',
                'string',
                'exists:finhero_activity_registry,activity_key',
            ],
        ]);

        $studentId = Auth::id();
        $now = now();

        $academicYear = $this->calculator->getAcademicYear(
            $now->month,
            $now->year,
            (int) Auth::id()
        );

        // Get the activity from the database.
        // Never trust points sent by the browser.
        $activity = DB::table('finhero_activity_registry')
            ->where('activity_key', $v['activity_key'])
            ->where('is_active', true)
            ->first();

        if (!$activity) {
            return response()->json([
                'success' => false,
                'message' => 'Activity is not active.',
            ], 422);
        }

        // The row's own max_points overrides the global default for this
        // activity_key; null falls back to it.
        $maxPoints = $activity->max_points
            ?? \App\Models\FinheroActivityDefault::where('activity_key', $v['activity_key'])->value('max_points')
            ?? 0;

        // Check whether the student has already received points
        // for this activity during the current month.
        $alreadyEarned = DB::table('finhero_student_points')
            ->where('student_id', $studentId)
            ->where('source_type', 'activity')
            ->where('source_key', $v['activity_key'])
            ->whereMonth('earned_at', $now->month)
            ->whereYear('earned_at', $now->year)
            ->sum('points_earned');

        if ($alreadyEarned >= $maxPoints) {
            return response()->json([
                'success' => false,
                'message' => 'Max points already earned for this activity.',
            ], 422);
        }

        /*
         * IMPORTANT:
         * Points are now determined by the server.
         * The browser cannot submit:
         *
         * { "points": 100 }
         *
         * to control the number of points.
         */
        $toAward = $maxPoints - $alreadyEarned;

        if ($toAward <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'No points available for this activity.',
            ], 422);
        }

        DB::table('finhero_student_points')->insert([
            'student_id' => $studentId,
            'month' => $now->month,
            'year' => $now->year,
            'academic_year' => $academicYear,
            'source_type' => 'activity',
            'source_key' => $v['activity_key'],
            'points_earned' => $toAward,
            'earned_at' => $now,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return response()->json([
            'success' => true,
            'points_awarded' => $toAward,
            'message' => "{$toAward} FinHero point(s) awarded.",
        ]);
    }
    public function taskPage($task)
    {
        $viewPath = 'finhero.' . $task;

        if (!view()->exists($viewPath)) {
            abort(404);
        }

        // Convert task-1 => task_1
        $activityKey = str_replace('-', '_', $task);

        // The salary their own class was given (it took the first class's of any
        // school, until 2026-12-30) or, without one, every school's (Daniel,
        // 2026-10-21: "salary, set one as default if not picked"). Never 0: it
        // turned Task 4's shares into "Infinity%".
        $salary = (float) ($this->assignedActivityForStudent('task', $activityKey)?->salary
            ?: \App\Models\FinheroActivityDefault::salaries()[$activityKey] ?? \App\Models\CitySalary::of());

        // Task 4 compares the student's own last month (an example without one); Tasks 2 and 3 calculate with an example month.
        $budget = $activityKey === 'task_4'
            ? (BudgetMonth::real(Auth::user()) ?? BudgetMonth::typical($salary))
            : BudgetMonth::example($salary);

        return view($viewPath, compact('salary', 'activityKey', 'budget'));
    }

    /**
     * The current student's assignment of a FinHero activity (Task or
     * Library) - scoped the same way the Required Activities list is
     * (EFDController): assigned directly to the student's class, or to the
     * whole Grade it belongs to.
     */
    private function assignedActivityForStudent(string $type, string $activityKey)
    {
        // the one running now, if the class and its grade have it on different days
        return $this->assignedActivities($type)->where('activity_key', $activityKey)
            ->orderByRaw('(start_date is null or start_date <= ?) and (end_date is null or end_date >= ?) desc', [today()->toDateString(), today()->toDateString()])
            ->orderByDesc('id')->first();
    }

    /** The current student's assignments of one type (task or library), scoped as above. */
    private function assignedActivities(string $type)
    {
        $user = Auth::user();
        $userGradeId = DB::table('classes')->where('id', $user->grade)->value('grade_id');

        return DB::table('finhero_activity_registry')
            ->where('type', $type)
            ->where('sid', $user->sid)
            ->where('is_active', 1)
            ->where(function ($q) use ($user, $userGradeId) {
                $q->where('cid', $user->grade);
                if ($userGradeId) {
                    $q->orWhere('grade_id', $userGradeId);
                }
            });
    }

    private function libraryActivityForStudent(string $activityKey)
    {
        return $this->assignedActivityForStudent('library', $activityKey);
    }

    /**
     * POST /finhero/task-complete - a Task page reached its "all questions
     * done" screen. Records the Task as finished for this student (EFD
     * blackboard + Engagement badge), against their class's calendar event.
     */
    public function completeTask(Request $request): JsonResponse
    {
        $request->validate(['activity_key' => ['required', 'string', 'regex:/^task_\d+$/']]);

        $task = $this->assignedActivityForStudent('task', $request->activity_key);

        if (!$task) {
            return response()->json(['success' => false, 'message' => 'This task is not assigned to your class.'], 404);
        }

        $recorded = app(\App\Services\ActivityCompletionService::class)
            ->complete(Auth::id(), $task->activity_key, 'task-' . $task->activity_name);

        return response()->json(['success' => true, 'recorded' => $recorded]);
    }

    /**
     * POST /finhero/quiz/{task}/answers - a chart-and-questions Task (compound
     * interest: App\Services\Finhero\QuizTasks), graded here: which answers are
     * right and, for those, why (not to hybrid classes: "solo informar"). All
     * right and assigned to the class: the Task is done, with its points once
     * a month - unless the task's finish() says it isn't yet (Task 15: until
     * the student chooses a health insurance plan, sent with the answers).
     */
    public function quizAnswers(Request $request, string $task): JsonResponse
    {
        $activityKey = str_replace('-', '_', $task);
        abort_unless(\App\Services\Finhero\QuizTasks::has($activityKey), 404);
        // plan: Task 15 sends the health insurance plan chosen once the answers are right
        $data = $request->validate(['answers' => ['required', 'array'], 'plan' => ['nullable', 'string', 'in:basic,complete']]);

        $questions = \App\Services\Finhero\QuizTasks::questions($activityKey, (int) Auth::id());
        $right = \App\Services\Finhero\QuizTasks::grade($questions, $data['answers']);
        $done = !in_array(false, $right, true);
        $hybrid = \App\Support\Hybrid::on();
        $why = array_map(fn ($q, $ok) => $ok && !$hybrid ? ($q['why'] ?? null) : null, $questions, $right);
        $finish = $done ? \App\Services\Finhero\QuizTasks::finish($activityKey, Auth::user(), $data) : ['complete' => false];
        if (isset($finish['error'])) {
            return response()->json(['right' => $right, 'why' => $why, 'done' => true, 'choose' => true, 'error' => true, 'message' => $finish['error']]);
        }

        if ($finish['complete'] && ($assigned = $this->assignedActivityForStudent('task', $activityKey))) {
            app(\App\Services\ActivityCompletionService::class)->complete(Auth::id(), $assigned->activity_key, 'task-' . $assigned->activity_name);
            $this->awardQuizPoints($activityKey);
        }
        $wrong = count(array_filter($right, fn ($ok) => !$ok));

        return response()->json(array_merge([
            'right' => $right,
            'why' => $why,
            'done' => $done,
            'message' => $done ? __('quiz.all_right') : trans_choice('quiz.not_right', $wrong, ['count' => $wrong]),
        ], $finish['extra'] ?? []));
    }

    /** A quiz Task's points: first-try ones (the Approach System's tier 0), once a month. */
    private function awardQuizPoints(string $activityKey): void
    {
        $now = now();
        $sourceKey = $activityKey . '_question_1';
        $already = DB::table('finhero_student_points')->where('student_id', Auth::id())->where('source_type', 'task')
            ->where('source_key', $sourceKey)->whereMonth('earned_at', $now->month)->whereYear('earned_at', $now->year)->exists();
        $points = \App\Services\FinheroApproachSystem::pointsForTier(0);
        if ($already || $points <= 0) {
            return;
        }
        DB::table('finhero_student_points')->insert([
            'student_id' => Auth::id(),
            'month' => $now->month,
            'year' => $now->year,
            'academic_year' => $this->calculator->getAcademicYear($now->month, $now->year, (int) Auth::id()),
            'source_type' => 'task',
            'source_key' => $sourceKey,
            'points_earned' => $points,
            'earned_at' => $now,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    /**
     * GET /finhero/library - every level's Library (Daniel, 2026-11-09: "la
     * librería también es diferente para los niveles ... y todas se pueden
     * ver"), in chunks (2026-11-16: "you feel overwhelmed by all the lessons
     * ... present this in chunks, so that it's manageable"):
     * - what is for the student now: assigned to their class and not done yet,
     *   or else their level's module of this month, as practice;
     * - one level at a time, their own first, its modules in blocks of months
     *   with this month's block open.
     * A module assigned to their class earns points, any other is practice.
     */
    public function libraryIndex()
    {
        $user = Auth::user();
        $ownLevel = optional(optional(optional($user->gradeRelation)->grade)->level)->id;
        $modules = FinheroLibraryModule::orderBy('sort_order')->orderBy('id')->get();
        $assigned = $this->assignedActivities('library')->pluck('activity_key')->all();
        $startMonth = \App\Support\SchoolYear::startMonthFor($user);
        $month = \App\Models\SchoolMonthSetting::monthSinceItBegan($user->gradeRelation) ?? \App\Support\SchoolYear::courseMonth($startMonth, now());
        // done this school year (a completion is recorded for an assigned module)
        $done = DB::table('activity_completions')->where('student_id', $user->id)
            ->whereIn('activity_type', $modules->map(fn ($m) => 'library_' . $m->module_key))
            ->where('completed_at', '>=', \App\Support\SchoolYear::startOfYear($startMonth, now()))
            ->pluck('activity_type')->map(fn ($type) => substr($type, strlen('library_')))->all();

        $row = fn ($m) => ['module' => $m, 'assigned' => in_array($m->module_key, $assigned, true), 'done' => in_array($m->module_key, $done, true)];
        $levels = \App\Models\GradeLevel::orderBy('sort_order')->get()
            ->sortBy(fn ($level) => (int) $level->id === (int) $ownLevel ? -1 : (int) $level->sort_order)->values();
        // each level's own modules (finhero_library_modules.levels), then those for every level
        $shelves = $levels->map(fn ($level) => ['level' => $level, 'own' => (int) $level->id === (int) $ownLevel,
                'rows' => $modules->filter(fn ($m) => $m->levels && in_array((int) $level->id, array_map('intval', $m->levels), true))->map($row)->values()])
            ->push(['level' => null, 'own' => false, 'rows' => $modules->filter(fn ($m) => !$m->levels)->map($row)->values()])
            ->filter(fn ($shelf) => $shelf['rows']->isNotEmpty())->values()
            ->map(fn ($shelf) => $shelf + ['blocks' => self::libraryBlocks($shelf['rows'], $month)]);

        // this month's first: with the automation the ones left from other months pile up
        $running = $this->assignedActivities('library')->get()->filter(fn ($a) => \App\Support\Deadline::running($a->start_date, $a->end_date))->pluck('activity_key');
        $forYou = $modules->map($row)->filter(fn ($r) => $r['assigned'] && !$r['done'])
            ->sortBy(fn ($r) => $running->contains($r['module']->module_key) ? 0 : 1)->values();
        $own = $shelves->firstWhere('own', true);
        $thisMonth = $forYou->isEmpty() && $own
            ? $own['rows']->filter(fn ($r) => (int) $r['module']->sort_order === $month)->values()
            : collect();

        return view('finhero.library-index', compact('shelves', 'forYou', 'thisMonth'));
    }

    /** A level's modules in blocks of months - 1 to 3, 4 to 6, 7 to 10 - with this month's block open. */
    private static function libraryBlocks(\Illuminate\Support\Collection $rows, int $month): array
    {
        $monthOf = fn ($r) => min(10, max(1, (int) $r['module']->sort_order));
        $blocks = [];
        foreach ([[1, 3], [4, 6], [7, 10]] as [$from, $to]) {
            $in = $rows->filter(fn ($r) => $monthOf($r) >= $from && $monthOf($r) <= $to)->values();
            if ($in->isNotEmpty()) {
                $blocks[] = ['from' => $from, 'to' => $to, 'rows' => $in, 'open' => $month >= $from && $month <= $to];
            }
        }
        // the holidays (months 11 and 12): the last block
        if ($blocks && !in_array(true, array_column($blocks, 'open'), true)) {
            $blocks[count($blocks) - 1]['open'] = true;
        }

        return $blocks;
    }

    /**
     * GET /finhero/library/{key} - a Library module: its lesson, then its
     * quiz. The lesson and questions belong to the module
     * (finhero_library_modules), shared by every class it's assigned to; one
     * not assigned to the student's class is practice, without points.
     */
    public function libraryPage($key)
    {
        $activityKey = str_replace('-', '_', $key);
        $activity = $this->libraryActivityForStudent($activityKey);

        $module = FinheroLibraryModule::where('module_key', $activityKey)->firstOrFail();
        $questions = $module->questions()->with('options')->get();

        // Right after submitting: the result instead of the quiz.
        $result = session('library_result');
        if (($result['key'] ?? null) !== $activityKey) {
            $result = null;
        }

        return view('finhero.library', compact('activity', 'module', 'questions', 'result'));
    }

    /**
     * POST /finhero/library/{key}/submit - grades an assigned Library
     * module on the server. Used by the Library page and, as JSON, by the
     * Library pop-up on the EFD blackboard, so both credit the same way:
     *
     * - FinHero badge: 1 point per correct answer on the student's first
     *   attempt at the module (max 10), source_type 'library'.
     * - Engagement badge: once every question is answered, the activity is
     *   completed - linked to this class's calendar event, which is how the
     *   Engagement badge tells required from optional.
     */
    public function submitLibrary(Request $request, $key)
    {
        $activityKey = str_replace('-', '_', $key);
        // not assigned to the class: practice - graded, no points, nothing completed
        $activity = $this->libraryActivityForStudent($activityKey);

        $user = Auth::user();
        $module = FinheroLibraryModule::where('module_key', $activityKey)->firstOrFail();
        $questions = $module->questions()->with('options')->get();

        $answers = $request->input('answers', []);
        $correct = 0;
        $answered = 0;

        foreach ($questions as $question) {
            $selectedOptionId = (int) ($answers[$question->id] ?? 0);
            $correctOption = $question->options->firstWhere('is_correct', true);

            if ($question->options->contains('id', $selectedOptionId)) {
                $answered++;
            }
            if ($correctOption && $selectedOptionId === $correctOption->id) {
                $correct++;
            }
        }

        $total = $questions->count();
        $completed = $total > 0 && $answered === $total;
        $pointsEarned = 0;

        $firstAttempt = $activity && !DB::table('finhero_student_points')
            ->where('student_id', $user->id)
            ->where('source_type', 'library')
            ->where('source_key', (string) $module->id)
            ->exists();

        if ($completed && $firstAttempt) {
            // A 0-point row is still written: it marks the first attempt as used.
            $pointsEarned = min($correct, 10);
            app(FinheroPointService::class)->addPoints($user->id, 'library', (string) $module->id, $pointsEarned);
        }

        if ($completed && $activity) {
            // Its own prefix: Library and Task keys overlap (both use task_1...),
            // and the blackboard hides finished activities by this value.
            app(\App\Services\ActivityCompletionService::class)
                ->complete($user->id, 'library_' . $activity->activity_key, 'library-' . $activity->activity_name);
        }

        $score = ['correct' => $correct, 'total' => $total, 'completed' => $completed, 'points' => $pointsEarned, 'first_attempt' => $firstAttempt,
            'assigned' => (bool) $activity];

        if ($request->expectsJson()) {
            return response()->json($score);
        }

        // The result page (Daniel, 2026-10-26: "make acknowledgement after
        // clicking submit... then give a result after submitting"), shown
        // by libraryPage() after a redirect, so reloading it never sends
        // the answers again.
        return redirect()->route('library.page', $key)->with('library_result', $score + [
            'key' => $activityKey,
            'answers' => array_map('intval', (array) $answers),
        ]);
    }
    public function savePoints(Request $request)
    {
        $request->validate([
            'source_key' => ['required', 'string'],
            'approach' => ['nullable', 'integer', 'min:0', 'max:3'],
        ]);

        $studentId = auth()->id();
        $sourceKey = $request->source_key;
        $now = now();

        // A task's questions are scored individually (source_key like
        // "task_1_question_1"), but finhero_activity_registry only ever
        // has one row per whole task ("task_1") - admins configure
        // activation/points per task, not per question. Strip the
        // "_question_N" suffix to find the task that owns this question.
        $baseActivityKey = preg_replace('/_question_\d+$/', '', $sourceKey);

        // Make sure this is an active task.
        $activity = DB::table('finhero_activity_registry')
            ->where('activity_key', $baseActivityKey)
            ->where('type', 'task')
            ->where('is_active', true)
            ->first();

        if (!$activity) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or inactive activity.',
            ], 422);
        }

        // ── Tiered "Approach System" path (Zedville_FinHero_Point_Values_v1.pdf §2) ──
        // The client reports which attempt TIER the student is on; the
        // server - never the client - resolves that tier to a point value,
        // same principle as awardPoints() never trusting a raw point number.
        if ($request->filled('approach')) {
            $alreadyScored = DB::table('finhero_student_points')
                ->where('student_id', $studentId)
                ->where('source_type', 'task')
                ->where('source_key', $sourceKey)
                ->whereMonth('earned_at', $now->month)
                ->whereYear('earned_at', $now->year)
                ->exists();

            if ($alreadyScored) {
                return response()->json([
                    'success' => false,
                    'message' => 'This question has already been scored this month.',
                ], 422);
            }

            $pointsToAward = \App\Services\FinheroApproachSystem::pointsForTier((int) $request->approach);

            if ($pointsToAward > 0) {
                DB::table('finhero_student_points')->insert([
                    'student_id' => $studentId,
                    'month' => $now->month,
                    'year' => $now->year,
                    'academic_year' => $this->calculator->getAcademicYear($now->month, $now->year, (int) Auth::id()),
                    'source_type' => 'task',
                    'source_key' => $sourceKey,
                    'points_earned' => $pointsToAward,
                    'earned_at' => $now,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            return response()->json([
                'success' => true,
                'status' => 'saved',
                'points_awarded' => $pointsToAward,
            ]);
        }

        // ── Legacy flat path (Tasks 2-4, not yet migrated to the Approach System) ──
        // Check whether this student has already earned points
        // for this task during the current month.
        $alreadyEarned = DB::table('finhero_student_points')
            ->where('student_id', $studentId)
            ->where('source_type', 'task')
            ->where('source_key', $sourceKey)
            ->whereMonth('earned_at', $now->month)
            ->whereYear('earned_at', $now->year)
            ->sum('points_earned');

        $maxPoints = (int) ($activity->max_points
            ?? \App\Models\FinheroActivityDefault::where('activity_key', $baseActivityKey)->value('max_points')
            ?? 0);

        if ($alreadyEarned >= $maxPoints) {
            return response()->json([
                'success' => false,
                'message' => 'Maximum points already earned.',
            ], 422);
        }

        // Determine points on the server.
        $pointsToAward = min(
            1,
            $maxPoints - $alreadyEarned
        );

        DB::table('finhero_student_points')->insert([
            'student_id' => $studentId,
            'month' => $now->month,
            'year' => $now->year,
            'academic_year' => $this->calculator->getAcademicYear(
                $now->month,
                $now->year,
                (int) Auth::id()
            ),
            'source_type' => 'task',
            'source_key' => $sourceKey,
            'points_earned' => $pointsToAward,
            'earned_at' => $now,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return response()->json([
            'success' => true,
            'status' => 'saved',
            'points_awarded' => $pointsToAward,
        ]);
    }
}