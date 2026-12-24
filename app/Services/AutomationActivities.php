<?php

namespace App\Services;

use App\Http\Controllers\Admin\EngagementActivityController;
use App\Models\EasyActivity;
use App\Models\FinheroLibraryModule;
use App\Support\AdminLevel;
use App\Support\ClassColor;
use App\Support\FinheroTaskCatalog;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * What the automation gives a class each month besides its spending (Daniel,
 * 2026-12-23: "En el modo automático de asignación de tareas, ¿pusiste también
 * los módulos que deberían hacer y las otras actividades de FinHero?"): the
 * month's Library module, FinHero and PISA tasks, the Match, Substitute Goods,
 * the Emergency Fund and the Zedville missions, Required or Optional. They are
 * the 30-minute tables of «Plan de actividades mes a mes», the same for the
 * three plans of SpendingAutomation, which keeps each month's list (`others`)
 * and calls give() and take().
 *
 * An activity's code says what it is: "task:task_1" and "library:lib_junior_1"
 * are rows of finhero_activity_registry; any other is an mba_position key
 * ("mba", "easy_12"...), as its own screen writes it. In MONTHS a mission goes
 * by its title, because its id is not the same in every database.
 */
class AutomationActivities
{
    private const FUND = 'emeaccount';
    private const MATCH = 'mba';
    private const BASKET = EngagementActivityController::SUBSTITUTE_GOODS;
    private const FRIEND = 'mission:Transfer money to a friend';
    private const GIFT = 'mission:Send the gift';
    private const CHARGES = 'mission:Who charged me this?';
    private const NEW_YORK = 'mission:Pocket money for New York';
    private const PARIS = 'mission:A weekend in Paris';
    private const LONDON = 'mission:Football tournament in London';
    private const TOKYO = 'mission:Visiting a pen friend in Tokyo';
    private const ALPS = 'mission:Ski day in the Swiss Alps';
    private const CANADA = 'mission:Summer camp in Canada';
    private const FAKE = 'mission:Real or fake banknote?';
    private const HISTORY = 'mission:The story of money';
    private const PRICES = 'mission:How much is it in other currencies?';
    private const JOURNEY = 'mission:Where has this banknote been?';

    /** The mba_position ones: [calendar title, description, minutes, where they are given by hand]. */
    private const FIXED = [
        self::FUND => ['Emergency Fund', 'This is Emergency Fund', 2],
        self::MATCH => ['Needs, Wants & Savings Match', 'Needs, Wants & Savings Match - drag-and-drop budgeting activity', 5],
        self::BASKET => [EngagementActivityController::SUBSTITUTE_GOODS_TITLE, 'Substitute Goods: swap the unavailable items in your shopping basket', 5],
    ];

    /**
     * Level (its order) => month of the plan => [Required, Optional]. Months 11
     * and 12 are the holidays. The Spending activity, Spending 4 and the donation
     * of the same months are SpendingAutomation's, and the final exams are opened
     * by hand (Exam Results). Several Required missions are one choice
     * (App\Support\Missions).
     */
    private const MONTHS = [
        1 => [
            1 => [[self::FUND, self::FRIEND], ['library:lib_junior_1', self::BASKET, self::NEW_YORK]],
            2 => [['task:task_1', self::MATCH, self::FRIEND, self::BASKET], ['library:lib_junior_2', self::PARIS, self::LONDON, self::TOKYO]],
            3 => [['task:task_2', 'library:lib_junior_3', self::MATCH, self::FRIEND], [self::BASKET, self::LONDON, self::TOKYO]],
            4 => [[self::MATCH, self::FRIEND, self::BASKET], ['library:lib_junior_4', self::TOKYO, self::ALPS, self::CANADA]],
            5 => [['task:task_31', 'library:lib_junior_5', self::MATCH, self::BASKET], [self::FRIEND, self::ALPS, self::CANADA, self::FAKE]],
            6 => [[self::MATCH, self::FRIEND, self::BASKET], ['library:lib_junior_6', self::CANADA, self::FAKE, self::HISTORY]],
            7 => [[self::CHARGES, 'library:lib_junior_7', self::MATCH, self::BASKET], [self::FRIEND, self::FAKE, self::HISTORY, self::PRICES]],
            8 => [['task:task_4', self::MATCH, self::BASKET], ['library:lib_junior_8', self::FRIEND, self::HISTORY, self::PRICES]],
            9 => [[self::HISTORY, self::FAKE, 'library:lib_junior_9', self::MATCH], [self::BASKET, self::NEW_YORK, self::LONDON]],
            10 => [[self::PRICES, self::GIFT, 'library:lib_junior_10', self::MATCH], [self::BASKET, self::NEW_YORK, self::LONDON]],
        ],
        2 => [
            1 => [[self::FUND, self::FRIEND], ['library:task_5', self::BASKET, self::NEW_YORK]],
            2 => [['task:task_1', 'library:task_1', self::MATCH], [self::HISTORY, self::BASKET, self::FRIEND]],
            3 => [['task:task_2', 'library:task_2', 'task:task_19'], ['library:lib_rookie_1', self::MATCH, 'task:task_22', self::PRICES, self::BASKET]],
            4 => [['library:task_3', 'task:task_25'], [self::MATCH, 'library:lib_rookie_2', self::FRIEND, self::BASKET, self::TOKYO]],
            5 => [['task:task_3', 'library:task_4', self::MATCH, self::BASKET], ['library:lib_rookie_3', 'task:task_21', self::FRIEND]],
            6 => [['library:task_6', self::MATCH, self::BASKET], [self::FRIEND, self::CANADA, self::FAKE]],
            7 => [['library:task_8', self::MATCH, 'task:task_24', self::BASKET], ['library:lib_rookie_4', 'library:lib_rookie_5', 'task:task_20', 'task:task_23']],
            8 => [['task:task_4', 'library:task_7', self::FRIEND], [self::MATCH, self::BASKET, self::HISTORY, self::PRICES]],
            9 => [[self::MATCH, 'task:task_32', self::CHARGES, self::BASKET], [self::FRIEND, self::PRICES, self::JOURNEY, self::PARIS]],
            10 => [[self::MATCH], [self::LONDON, self::FRIEND, self::BASKET]],
        ],
    ];

    /** Each session's routine: the mood, the question of the day and, once a month, Spending 4. */
    public const ROUTINE = 3;

    /** The month's donation and Spending activity, in minutes. */
    public const DONATION = 5;
    public const SPENDING = 10;

    /** About how long each takes, in minutes («Cuánto tarda cada actividad» in the monthly plan). */
    private const TASK_MINUTES = ['task_1' => 3, 'task_2' => 8, 'task_3' => 8, 'task_4' => 6, 'task_5' => 2, 'task_15' => 8, 'task_19' => 6, 'task_32' => 5, 'task_31' => 5];
    private const MISSION_MINUTES = ['bank_transfer' => 3, 'bank_gift' => 5, 'bank_charges' => 7];

    // ── A month's list ──────────────────────────────────────────────

    /**
     * What a month of the plan has for a level: code => required|optional, a
     * mission as "mission:<title>" (ids() gives the codes to keep).
     */
    public static function month(int $levelOrder, int $n): array
    {
        [$required, $optional] = self::MONTHS[$levelOrder][$n] ?? [[], []];

        return array_fill_keys($required, 'required') + array_fill_keys($optional, 'optional');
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
        $type = [self::FRIEND => 'bank_transfer', self::GIFT => 'bank_gift']['mission:' . $title] ?? null;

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
        $library = fn ($some) => $some->mapWithKeys(fn ($module) => ['library:' . $module->module_key => [$module->title, preg_match('/^lib_(rookie|advance|economist)_/', $module->module_key) ? 9 : 7, 'library']])->all();

        return array_filter([
            'FinHero tasks' => $task($own),
            'PISA tasks' => $task($pisa),
            'Library' => $library($modules[0]),
            'Class activities' => array_map(fn ($fixed) => [$fixed[0], $fixed[2], 'class'], self::FIXED),
            'Zedville missions' => EasyActivity::whereNull('sid')->orderBy('id')->get()->filter(fn ($mission) => AdminLevel::covers($mission->levels, $levelId))
                ->mapWithKeys(fn ($mission) => [$mission->key() => [$mission->title, self::MISSION_MINUTES[$mission->type] ?? 6, 'mission']])->all(),
            'FinHero tasks of other levels' => $task($others),
            'Library of other levels' => $library($modules[1]),
        ]);
    }

    /** An activity's [name, minutes, kind] from a catalogue flattened by flat(); a deleted one keeps its code as its name. */
    public static function about(array $all, string $code): array
    {
        if (str_starts_with($code, 'mission:')) {
            $title = substr($code, 8);

            return collect($all)->first(fn ($about) => $about[2] === 'mission' && $about[0] === $title)
                ?? [$title, $code === self::FRIEND ? 3 : 5, 'mission'];
        }

        return $all[$code] ?? [$code, 0, 'gone'];
    }

    /** @return array<string, array{0: string, 1: int, 2: string}> the catalogue without its groups */
    public static function flat(array $catalogue): array
    {
        return array_merge(...array_values($catalogue) ?: [[]]);
    }

    /** About how many minutes a month's Required activities take, with the routine: of the missions, only one is done. */
    public static function minutes(array $all, array $others, bool $spending, bool $donation): int
    {
        $required = collect(array_keys($others, 'required', true))->map(fn ($code) => self::about($all, $code));
        [$missions, $rest] = $required->partition(fn ($about) => $about[2] === 'mission');

        return self::ROUTINE + ($spending ? self::SPENDING : 0) + ($donation ? self::DONATION : 0) + (int) $rest->sum(1) + (int) $missions->max(1);
    }

    // ── Giving it to a class and taking it back ─────────────────────

    /** Gives a class an activity from one day to another: its row and its calendar event, as its own screen does. */
    public static function give(object $class, string $code, string $position, Carbon $first, Carbon $last, ?int $adminId = null): void
    {
        [$type, $key] = self::split($code);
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
        [$type] = self::split($code);
        if ($row = self::row($class, $code)) {
            DB::table($type ? 'finhero_activity_registry' : 'mba_position')->where('id', $row->id)->delete();
        }
        if ($about = self::name($code)) {
            self::events($class, ($type ? $type . '-' : '') . $about[0])->delete();
        }
    }

    /** ["task"|"library"|null, its key]. */
    private static function split(string $code): array
    {
        return preg_match('/^(task|library):(.+)$/', $code, $m) ? [$m[1], $m[2]] : [null, $code];
    }

    /** [its title as its screen writes it, its description], or null when it is no longer there. */
    private static function name(string $code): ?array
    {
        [$type, $key] = self::split($code);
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
