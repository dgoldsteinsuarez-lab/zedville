<?php

namespace App\Services;

use App\Http\Controllers\Admin\EngagementActivityController;
use App\Models\EasyActivity;
use App\Models\FinheroLibraryModule;
use App\Support\AdminLevel;
use App\Support\AutomationCourses as Courses;
use App\Support\ClassColor;
use App\Support\FinheroTaskCatalog;
use App\Support\Learning;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * What the automation gives a class each month besides its spending (Daniel,
 * 2026-12-23: "En el modo automático de asignación de tareas, ¿pusiste también
 * los módulos que deberían hacer y las otras actividades de FinHero?"): the
 * month's Library module, FinHero and PISA tasks, the PISA practice, the maths that
 * goes with them, the Holistonomy games, the Language School's conversations, the
 * Match, Substitute Goods, the Emergency Fund and the Zedville missions, Required or
 * Optional. The lists are in
 * App\Support\AutomationCourses, by course and for 30, 45 or 60 minutes a month; they
 * are the tables of «Plan de actividades mes a mes», the same for the three plans of
 * SpendingAutomation, which keeps each month's list (`others`) and calls give() and
 * take().
 *
 * An activity's code says what it is: "task:task_1" and "library:lib_junior_1"
 * are rows of finhero_activity_registry; "learn:game-routes" is one of
 * App\Support\Learning (App\Services\LearningActivities gives it); any other is an
 * mba_position key ("mba", "easy_12"...), as its own screen writes it. In the courses a mission goes
 * by its title, because its id is not the same in every database.
 *
 * Its place in the month is "required" or "optional", and with two or three visits a month (Daniel,
 * 2026-12-25: «es decir, con dos o tres entradas al mes») also "required-2" and "required-3": the same,
 * but it opens in the second or the third visit.
 */
class AutomationActivities
{
    /** The mba_position ones: [calendar title, description, minutes, where they are given by hand]. */
    private const FIXED = [
        Courses::FUND => ['Emergency Fund', 'This is Emergency Fund', 2],
        Courses::MATCH => ['Needs, Wants & Savings Match', 'Needs, Wants & Savings Match - drag-and-drop budgeting activity', 5],
        Courses::BASKET => [EngagementActivityController::SUBSTITUTE_GOODS_TITLE, 'Substitute Goods: swap the unavailable items in your shopping basket', 5],
    ];

    /** The month's first visit begins with the mood, the question of the day and Spending 4; the others, with the first two. */
    public const ROUTINE = 3;
    public const AGAIN = 2;

    /** Opening the account and answering the survey, once, in a new class's first visit. */
    public const OPENING = 15;

    /** The final exam, in the course's last month; it is opened by hand, on its day. */
    public const EXAM = 20;

    /** The month's donation and Spending activity, in minutes. */
    public const DONATION = 5;
    public const SPENDING = 10;

    /** About how long each takes, in minutes («Cuánto tarda cada actividad» in the monthly plan). */
    private const TASK_MINUTES = ['task_1' => 3, 'task_2' => 8, 'task_3' => 8, 'task_4' => 6, 'task_5' => 3, 'task_15' => 8, 'task_19' => 6, 'task_32' => 5, 'task_31' => 5];
    private const MISSION_MINUTES = ['bank_transfer' => 3, 'bank_gift' => 5, 'bank_charges' => 7];

    // ── A month's list ──────────────────────────────────────────────

    /**
     * What a month of a course has for a level: code => its place, a mission as
     * "mission:<title>" (ids() gives the codes to keep). $simple: for a class that reads in simple words or mixed with English.
     */
    public static function month(int $levelOrder, int $n, string $course = Courses::FIRST, int $minutes = 30, bool $simple = false): array
    {
        return Courses::month($levelOrder, $course, $n, $minutes, $simple);
    }

    /** Which visit of the month a place is of: 1, 2, 3, or 0 when it is Optional. */
    public static function visit(string $place): int
    {
        return preg_match('/^required(?:-([23]))?$/', $place, $m) ? (int) ($m[1] ?? 1) : 0;
    }

    /** The places an activity can have with so many visits a month: "required", "required-2", ..., "optional". */
    public static function places(int $visits): array
    {
        return array_merge(array_map(fn ($visit) => $visit === 1 ? 'required' : 'required-' . $visit, range(1, $visits)), ['optional']);
    }

    /**
     * Shares a month's Required activities among its visits: each one with something to play or to do, so that none is
     * all theory (Daniel, 2026-12-26: «que no sea todo teoría, sino también contenido entretenido»), and about as long
     * as the others. What is studied goes in its order, a lesson before its practice, and so does what is played; between
     * the two, the list's order is worth a minute of the longest visit. The missions to choose from stay together.
     * $before: the minutes that the first visit already has; if they are more than the routine and the donation, it
     * has something to do in them: the spending, opening the account or the exam.
     */
    public static function share(array $all, array $others, int $visits, int $before = self::ROUTINE): array
    {
        $required = array_keys($others, 'required', true);
        if ($visits < 2 || !$required) {
            return $others;
        }
        $blocks = [];
        foreach ($required as $code) {
            $about = self::about($all, $code);
            $key = $about[2] === 'mission' ? 'missions' : $code;
            $blocks[$key] = [array_merge($blocks[$key][0] ?? [], [$code]), max($blocks[$key][1] ?? 0, $about[1])];
        }
        $blocks = array_values($blocks);
        $played = array_filter($blocks, fn ($block) => Courses::isPlayed($block[0][0]));
        $best = null;
        foreach (self::cuts(array_keys(array_diff_key($blocks, $played)), $visits) as $study) {
            foreach (self::cuts(array_keys($played), $visits) as $play) {
                $visit = $study + $play;
                $times = [$before] + array_fill(0, $visits, self::AGAIN);
                foreach ($visit as $i => $in) {
                    $times[$in] += $blocks[$i][1];
                }
                $theory = count(array_diff($before > self::ROUTINE + self::DONATION ? range(1, $visits - 1) : range(0, $visits - 1), $play));
                $moved = 0;
                foreach ($play as $i => $in) {
                    foreach ($study as $j => $other) {
                        $moved += (int) (($i <=> $j) * ($in <=> $other) < 0);
                    }
                }
                $cost = [$theory, max($times) + $moved, array_sum(array_map(fn ($minutes) => $minutes ** 2, $times))];
                if (!$best || $cost < $best[0]) {
                    $best = [$cost, $visit];
                }
            }
        }
        foreach ($blocks as $i => [$codes]) {
            foreach ($codes as $code) {
                $others[$code] = self::places(3)[$best[1][$i]];
            }
        }

        return $others;
    }

    /** Every way of sharing some things out among the visits in their order: thing => its visit, from 0. */
    private static function cuts(array $things, int $visits): array
    {
        $cuts = [];
        foreach (range(0, count($things)) as $one) {
            foreach ($visits > 2 ? range($one, count($things)) : [count($things)] as $two) {
                $cut = [];
                foreach ($things as $i => $thing) {
                    $cut[$thing] = $i < $one ? 0 : ($i < $two ? 1 : 2);
                }
                $cuts[] = $cut;
            }
        }

        return $cuts;
    }

    /** The same list with each mission's key; one that Zedville doesn't have (any more) is left out. */
    public static function ids(array $others): array
    {
        $kept = [];
        foreach ($others as $code => $position) {
            if (!str_starts_with($code, 'mission:')) {
                $kept[$code] = $position;
            } elseif ($mission = self::mission(substr($code, 8))) {
                $kept[$mission->key()] = $position;
            }
        }

        return $kept;
    }

    /** The two bank transfers are made by an admin, not by a migration: the plan makes the ones that are missing. */
    private static function mission(string $title): ?EasyActivity
    {
        $type = [Courses::FRIEND => 'bank_transfer', Courses::GIFT => 'bank_gift']['mission:' . $title] ?? null;

        return EasyActivity::where('title', $title)->first() ?? ($type ? EasyActivity::create(['type' => $type, 'title' => $title, 'min_amount' => $type === 'bank_gift' ? 10 : null]) : null);
    }

    /**
     * Everything an admin can put in a month, by group: name => [code => [name, minutes, kind]].
     * The level's own first; other levels' tasks last.
     */
    public static function catalogue(int $levelOrder, ?int $levelId = null): array
    {
        [$own, $others, $pisa] = FinheroTaskCatalog::forLevel($levelOrder);
        $task = fn (array $tasks) => collect($tasks)->mapWithKeys(fn ($names, $key) => ['task:' . $key => [$names[0], self::TASK_MINUTES[$key] ?? (in_array($key, FinheroTaskCatalog::PISA_TASKS, true) ? 10 : 5), 'task']])->all();
        $modules = FinheroLibraryModule::orderBy('sort_order')->orderBy('id')->get()->partition(fn ($module) => AdminLevel::covers($module->levels, $levelId));
        $learn = fn (string $kind, bool $own = true) => collect(Learning::all($kind))->filter(fn ($one) => (!$levelOrder || in_array($levelOrder, $one->levels, true)) === $own)
            ->mapWithKeys(fn ($one) => ['learn:' . $one->key => [Learning::name($one->key), $one->minutes, $kind === 'pisa' ? 'pisa' : 'learn']])->all();
        $library = fn ($some) => $some->mapWithKeys(fn ($module) => ['library:' . $module->module_key => [$module->title, preg_match('/^lib_(rookie|advance|economist)_|^lib_int_(9|1\d)$/', $module->module_key) ? 9 : 7, 'library']])->all();

        return array_filter([
            'FinHero tasks' => $task($own),
            'PISA tasks' => $task($pisa),
            'Library' => $library($modules[0]),
            'Holistonomy games' => $learn('game'),
            'Maths' => $learn('maths'),
            'Language School' => $learn('talk'),
            'Discover the city' => $learn('city'),
            'Kiosk' => $learn('news'),
            'PISA practice' => $learn('pisa'),
            'Class activities' => array_map(fn ($fixed) => [$fixed[0], $fixed[2], 'class'], self::FIXED),
            'Zedville missions' => EasyActivity::whereNull('sid')->orderBy('id')->get()->filter(fn ($mission) => AdminLevel::covers($mission->levels, $levelId))
                ->mapWithKeys(fn ($mission) => [$mission->key() => [$mission->title, self::MISSION_MINUTES[$mission->type] ?? 6, 'mission']])->all(),
            'FinHero tasks of other levels' => $task($others),
            'Library of other levels' => $library($modules[1]),
            'Holistonomy games of other levels' => $learn('game', false),
            'Maths of other levels' => $learn('maths', false),
        ]);
    }

    /** An activity's [name, minutes, kind] from a catalogue flattened by flat(); a deleted one keeps its code as its name. */
    public static function about(array $all, string $code): array
    {
        if (str_starts_with($code, 'mission:')) {
            $title = substr($code, 8);

            return collect($all)->first(fn ($about) => $about[2] === 'mission' && $about[0] === $title)
                ?? [$title, $code === Courses::FRIEND ? 3 : 5, 'mission'];
        }

        return $all[$code] ?? [$code, 0, 'gone'];
    }

    /** @return array<string, array{0: string, 1: int, 2: string}> the catalogue without its groups */
    public static function flat(array $catalogue): array
    {
        return array_merge(...array_values($catalogue) ?: [[]]);
    }

    /** About how many minutes a month's Required activities take, with the routine of its visits. */
    public static function minutes(array $all, array $others, bool $spending, bool $donation, int $visits = 1): int
    {
        return array_sum(self::visits($all, $others, $spending, $donation, $visits));
    }

    /**
     * About how many minutes each visit takes, the spending in the first one; of the missions, only one is done.
     *
     * @return array<int, int> visit => minutes
     */
    public static function visits(array $all, array $others, bool $spending, bool $donation, int $visits = 1): array
    {
        $times = [1 => self::before($spending, $donation)] + array_fill(1, $visits, self::AGAIN);
        $mission = [];
        foreach ($others as $code => $place) {
            if (!$visit = min($visits, self::visit((string) $place))) {
                continue;
            }
            [, $minutes, $kind] = self::about($all, $code);
            $kind === 'mission' ? $mission[$visit] = max($mission[$visit] ?? 0, $minutes) : $times[$visit] += $minutes;
        }
        foreach ($mission as $visit => $minutes) {
            $times[$visit] += $minutes;
        }
        ksort($times);

        return $times;
    }

    /** What the month's first visit has before its other activities. */
    public static function before(bool $spending, bool $donation): int
    {
        return self::ROUTINE + ($spending ? self::SPENDING : 0) + ($donation ? self::DONATION : 0);
    }

    // ── Giving it to a class and taking it back ─────────────────────

    /** Gives a class an activity from one day to another: its row and its calendar event, as its own screen does. */
    public static function give(object $class, string $code, string $position, Carbon $first, Carbon $last, ?int $adminId = null): void
    {
        [$type, $key] = self::split($code);
        if ($type === 'learn') {
            LearningActivities::give($class, $key, $position, $first, $last);

            return;
        }
        if (!$about = self::name($code)) {
            return; // deleted since
        }
        [$title, $description] = $about;

        $row = self::row($class, $code);
        if ($type && !$row && self::ofWholeGrade($class, $type, $key, $first, $last)) {
            return; // the whole grade has it these days already
        }
        // the class has it this month already: it keeps its first day, and what is done stays done
        if ($row && $row->start_date && $row->start_date >= $first->copy()->startOfMonth()->toDateString() && $row->start_date < $first->toDateString()) {
            $first = Carbon::parse($row->start_date);
        }
        $days = ['start_date' => $first->toDateString(), 'end_date' => $last->toDateString(), 'updated_at' => now()];

        if ($type) {
            $values = $days + ['position' => $position, 'activity_name' => $title, 'is_active' => 1];
            $row ? DB::table('finhero_activity_registry')->where('id', $row->id)->update($values)
                : DB::table('finhero_activity_registry')->insert($values + [
                    'sid' => $class->sid, 'cid' => $class->id, 'type' => $type, 'activity_key' => $key, 'max_points' => null, 'created_at' => now(),
                ]);
            $title = $type . '-' . $title;
        } else {
            $values = $days + ['required' => $position === 'required' ? 1 : 0, 'optional' => $position === 'optional' ? 1 : 0, 'sid' => $class->sid, 'user_id' => $adminId ?? 0];
            $row ? DB::table('mba_position')->where('id', $row->id)->update($values)
                : DB::table('mba_position')->insert($values + ['activity_key' => $key, 'cid' => $class->id, 'created_at' => now()]);
        }

        // The event of this month, if there is one; last month's stay as they were (their fines and badges count them).
        // The calendar's end is the day after the last one.
        $event = ['position' => $position, 'start' => $first->copy()->startOfDay(), 'end' => $last->copy()->addDay()->startOfDay(), 'updated_at' => now()];
        $id = self::events($class, $title)->orderByDesc('id')->value('id');
        $id ? DB::table('calendar_events')->where('id', $id)->update($event)
            : DB::table('calendar_events')->insert($event + [
                'sid' => $class->sid, 'classId' => $class->id, 'title' => $title, 'description' => $description, 'repeatActivity' => '0',
                'backgroundColor' => ClassColor::hex((int) $class->id), 'borderColor' => ClassColor::hex((int) $class->id), 'created_at' => now(),
            ]);
    }

    /** An activity the automation gave this month and an admin took out of it: off the class's board and calendar. */
    public static function take(object $class, string $code): void
    {
        [$type, $key] = self::split($code);
        if ($type === 'learn') {
            LearningActivities::take((int) $class->id, $key);

            return;
        }
        if ($row = self::row($class, $code)) {
            DB::table($type ? 'finhero_activity_registry' : 'mba_position')->where('id', $row->id)->delete();
        }
        if ($about = self::name($code)) {
            self::events($class, ($type ? $type . '-' : '') . $about[0])->delete();
        }
    }

    /** How an activity is called on the calendar, or '' when it is no longer there. */
    public static function calendarTitle(string $code): string
    {
        [$type] = self::split($code);
        $title = self::name($code)[0] ?? '';

        return $title === '' || !in_array($type, ['task', 'library'], true) ? $title : $type . '-' . $title;
    }

    /** ["task"|"library"|"learn"|null, its key]. */
    private static function split(string $code): array
    {
        return preg_match('/^(task|library|learn):(.+)$/', $code, $m) ? [$m[1], $m[2]] : [null, $code];
    }

    /** [its title as its screen writes it, its description], or null when it is no longer there. */
    private static function name(string $code): ?array
    {
        [$type, $key] = self::split($code);
        if ($type === 'learn') {
            return Learning::get($key) ? [$key, ''] : null;
        }
        if ($type === 'task') {
            return isset(FinheroTaskCatalog::TASKS[$key]) ? [FinheroTaskCatalog::TASKS[$key][0], ''] : null;
        }
        if ($type === 'library') {
            $title = FinheroLibraryModule::where('module_key', $key)->value('title');

            return $title ? [$title, ''] : null;
        }
        if (isset(self::FIXED[$key])) {
            return self::FIXED[$key];
        }
        $mission = EasyActivity::find(EasyActivity::idFromKey($key));

        return $mission ? [$mission->calendarTitle(), 'Zedville mission: ' . $mission->title] : null;
    }

    /** The class's own row of an activity. */
    private static function row(object $class, string $code): ?object
    {
        [$type, $key] = self::split($code);

        return $type
            ? DB::table('finhero_activity_registry')->where('type', $type)->where('activity_key', $key)->where('sid', $class->sid)->where('cid', $class->id)->orderByDesc('id')->first()
            : DB::table('mba_position')->where('activity_key', $key)->where('cid', $class->id)->first();
    }

    /** Whether the task or module is given to the class's whole grade during these days. */
    private static function ofWholeGrade(object $class, string $type, string $key, Carbon $first, Carbon $last): bool
    {
        return $class->grade_id && DB::table('finhero_activity_registry')->where('type', $type)->where('activity_key', $key)->where('sid', $class->sid)
            ->whereNull('cid')->where('grade_id', $class->grade_id)->where('is_active', 1)
            ->where(fn ($q) => $q->whereNull('start_date')->orWhere('start_date', '<=', $last->toDateString()))
            ->where(fn ($q) => $q->whereNull('end_date')->orWhere('end_date', '>=', $first->toDateString()))->exists();
    }

    /** The class's events with a title that haven't ended, or that began this month. */
    private static function events(object $class, string $title)
    {
        return DB::table('calendar_events')->where('classId', $class->id)->where('title', $title)
            ->where(fn ($q) => $q->where('end', '>', now())->orWhere('start', '>=', now()->startOfMonth()));
    }
}
