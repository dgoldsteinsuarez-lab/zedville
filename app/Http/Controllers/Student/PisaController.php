<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\CurriculumAttempt;
use App\Models\CurriculumCategory;
use App\Models\CurriculumItem;
use App\Models\PisaProficiencyLevel;
use App\Services\LearningActivities;
use App\Services\PisaLeaderboardService;
use App\Support\Learning;
use App\Support\PisaPath;
use App\Support\PisaRounds;
use Illuminate\Support\Facades\Auth;

/**
 * Daniel, 2026-10-21: "in PISA, you need to explain the student what PISA
 * is and when the exam is taken... use the PISA terminologie" + "divide in
 * the levels you search for." A dedicated student PISA experience,
 * replacing the old academy.pisa shortcut (which just redirected into the
 * generic Academy category view - no explainer, no level grouping).
 *
 * Grading isn't reimplemented here - every activity links out to the
 * existing academy.item/academy.item.submit routes, which already grade
 * server-side and award the participation point. This controller only
 * organizes PISA Practice content by PisaProficiencyLevel for browsing.
 */
class PisaController extends Controller
{
    /**
     * Daniel, 2026-10-21: "for PISA i don't need to divide in Zedville
     * levels, only the PISA levels... independent from if a student is
     * Junior, Rookie or else, they will have the same activities." One
     * global PISA Practice category now (grade_level_id null), not one
     * per Zedville Grade Level - every student reaches the same one.
     */
    private function studentsPisaCategory(): ?CurriculumCategory
    {
        return CurriculumCategory::where('is_pisa_practice', true)->first();
    }

    /**
     * The PISA page (Daniel, 2026-11-16: "more attractive, more friendly and bigger ... without losing the
     * practical aspect"): what PISA is, the student's progress and what to do next, their place this month,
     * and the levels as a staircase with how much of each they have done.
     */
    public function index(PisaLeaderboardService $leaderboardService)
    {
        $levels = PisaProficiencyLevel::orderBy('sort_order')->get();
        $category = $this->studentsPisaCategory();
        $items = PisaPath::activities();
        $best = PisaPath::bestAttempts(Auth::id(), $items);

        $progress = PisaPath::progress($items, $best);
        $levelProgress = $levels->mapWithKeys(fn ($level) => [$level->id => PisaPath::progress($items->where('pisa_proficiency_level_id', $level->id), $best)]);
        $next = PisaPath::suggestion($items, $best);

        $now = now();
        $ranking = $category ? $leaderboardService->rankingFor($category->id, Auth::user()->sid, $now->month, $now->year) : collect();
        $rank = $ranking->search(fn ($row) => $row['student']->id === Auth::id());
        $rank = $rank === false ? null : $rank + 1;

        // A real PISA exam covers every level, so it has no level of its own -
        // it is listed on this page once an admin switches it on.
        $realExams = $category
            ? CurriculumItem::where('category_id', $category->id)->where('is_real_exam', true)->where('is_active', true)
                ->orderBy('sort_order')->get()
                ->each(fn (CurriculumItem $item) => $item->best_score = CurriculumAttempt::where('item_id', $item->id)->where('student_id', Auth::id())->first())
            : collect();

        // the round their class has now comes before the path
        $mine = LearningActivities::toDo(Auth::user())->first(fn ($event) => str_starts_with($event->title, 'pisa-'));

        return view('education.pisa.index', compact('levels', 'progress', 'levelProgress', 'next', 'rank', 'realExams', 'mine'));
    }

    /**
     * The practice by topic (App\Support\PisaRounds, Daniel, 2026-12-25): every round in its column, with what the
     * student has done of it and the ones their class has now.
     */
    public function rounds(LearningActivities $activities)
    {
        $all = Learning::all('pisa');
        $states = $activities->states(Auth::user(), array_keys($all));
        $levels = PisaRounds::levels();
        $groups = collect(PisaRounds::all())->filter(fn ($round) => isset($all['pisa-' . $round->key]))
            ->each(function ($round) use ($all, $states, $levels) {
                $round->one = $all['pisa-' . $round->key];
                $round->state = $states['pisa-' . $round->key];
                $round->levels = $levels[$round->key];
            })->groupBy('group');

        return view('education.pisa.rounds', compact('groups'));
    }

    /** A round: the three things to know, and its two activities. */
    public function round(LearningActivities $activities, string $round)
    {
        $one = Learning::get('pisa-' . $round);
        abort_unless($one, 404);
        $user = Auth::user();
        $items = PisaRounds::items($round);
        $best = PisaPath::bestAttempts($user->id, $items);
        $items->each(fn (CurriculumItem $item) => $item->best_score = $best->get($item->id));

        return view('education.pisa.round', ['one' => $one, 'round' => PisaRounds::get($round), 'items' => $items, 'state' => $activities->state($user, $one->key)]);
    }

    public function level(PisaProficiencyLevel $pisaLevel)
    {
        $all = PisaPath::activities();
        $items = $all->where('pisa_proficiency_level_id', $pisaLevel->id)->values();
        $best = PisaPath::bestAttempts(Auth::id(), $items);
        $items->each(fn (CurriculumItem $item) => $item->best_score = $best->get($item->id));
        $progress = PisaPath::progress($items, $best);

        $levels = PisaProficiencyLevel::orderBy('sort_order')->get()->values();
        $index = $levels->search(fn ($level) => $level->id === $pisaLevel->id);
        $previous = $index > 0 ? $levels->get($index - 1) : null;
        $following = $index !== false ? $levels->get($index + 1) : null;

        return view('education.pisa.level', compact('pisaLevel', 'items', 'progress', 'previous', 'following'));
    }

    /**
     * Daniel, 2026-10-21: "a Game Option, where they play alone or with
     * other students of the same grade" - confirmed via AskUserQuestion as
     * an async leaderboard (not real-time/turn-based multiplayer), so this
     * is a live ranking query, not a new table or any new scoring logic.
     *
     * Scoped to the viewer's own school only now - PISA Practice became
     * one global category later the same day ("independent from if a
     * student is Junior, Rookie or else, they will have the same
     * activities"), so every student in a school is already doing the
     * exact same PISA content regardless of Grade Level, and ranking them
     * together is correct, not a privacy concern. School-scoping itself
     * is unchanged - ranking a student against a different school's
     * children would still cut against this app's one clear existing
     * convention (petitions, tutor/admin access already scoped to "your
     * own school").
     *
     * "This month" matches the one other cross-student query in this app
     * (MoodController's City Mood tab) and the app-wide participation_logs
     * month/year reset convention.
     */
    public function leaderboard(PisaLeaderboardService $leaderboardService)
    {
        $category = $this->studentsPisaCategory();
        $sid = Auth::user()->sid;
        $now = now();

        $leaderboard = $category
            ? $leaderboardService->rankingFor($category->id, $sid, $now->month, $now->year)
            : collect();

        $myRank = $leaderboard->search(fn ($row) => $row['student']->id === Auth::id());

        // The first three, and the student's own place: nobody else's points leave the server (a mark is only for the
        // student, AEPD's guide for schools, November 2026). The average, only when it can't tell a classmate's.
        return view('education.pisa.leaderboard', [
            'top' => $leaderboard->take(3),
            'mine' => $myRank === false ? null : ['rank' => $myRank + 1, 'total' => $leaderboard[$myRank]['total']],
            'average' => $leaderboard->count() >= \App\Services\CityMood::MIN_STUDENTS ? (int) round($leaderboard->avg('total')) : null,
        ]);
    }
}
