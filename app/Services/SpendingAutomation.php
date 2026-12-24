<?php

namespace App\Services;

use App\Models\Activity;
use App\Models\AutopilotPeriod;
use App\Models\ClassSpendingMonth;
use App\Models\GradeLevel;
use App\Models\Npo;
use App\Models\SchoolClass;
use App\Support\Level;
use App\Support\SchoolYear;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * The automation of the monthly spending, Junior and Rookie (Daniel,
 * 2026-12-22: "incluyendo para cada mes un Spending, Spending 4 y Donación,
 * diferentes, para evitar aburrimiento ... visible para el admin, y podría
 * cambiarlo ... para todos los meses hasta que se active el autopiloto por
 * vacaciones ... puedes incluir solo dos, para que puedan aprender de las
 * otras ... ¿puedes crear 3 planes automatizados en Admin?").
 *
 * A plan is a school year for 30 minutes a month. Every month has two of the
 * three at most, and no Spending activity is repeated, within a plan or in
 * another one: a class can do the three plans in three years.
 *  - Spending activity (about 10 minutes): months 2, 4, 6 and 8, each time in
 *    another shop; never in the month of the final exam or after it.
 *  - Donation: months 1, 5 and 9, each time another cause. Whoever has no
 *    monthly donation sets it up; whoever has one is invited to move it.
 *  - Spending 4: High and Low by turns; none in the month of the High
 *    Spending activity, which is a big purchase already.
 * The rest of the 30 minutes is for the month's other activities - the Library
 * module, FinHero tasks, the Match, the missions... -, the same in the three plans
 * (App\Services\AutomationActivities; Daniel, 2026-12-23: "¿pusiste también los
 * módulos que deberían hacer y las otras actividades de FinHero?").
 *
 * With the bills, the fund and the shopping of the survey a student spends
 * about 84-91% of the salary: the 91% is a guide, not a target ("podemos ser
 * más flexibles también con lo de 91%"), and never over 100%.
 *
 * The class gets a copy of the plan, a row a month (class_spending_months),
 * that Admin > level > Automation shows and changes. On the 1st of each month
 * automation:apply gives the class its activities, Required, for the whole
 * month; Spending 4 is read from the row (WantsPlanService::kindForClass). A
 * month the class is on Autopilot is skipped, and a few days of holidays only
 * make it shorter.
 */
class SpendingAutomation
{
    /**
     * The High and the Low activities of each plan (the first four that suit the
     * months are used) and its charities' causes (DonationService::category).
     */
    public const PLANS = [
        1 => ['high' => 'Digital Upgrade', 'low' => ['Back to School', 'Birthday Party Budget', 'New Sport Starter Kit', 'Room Makeover'],
            'causes' => ['animals', 'food', 'education']],
        2 => ['high' => 'Phone Replacement Gift', 'low' => ['Beach Day', 'Community Food Drive', 'Study Space Setup', 'Closet Restock'],
            'causes' => ['environment', 'children', 'elderly']],
        3 => ['high' => 'Music Program Donation', 'low' => ['Cosy Winter', 'A Gift for Your Parents', 'Racket Sports Day', 'Ride to School'],
            'causes' => ['community', 'animals', 'children']],
    ];

    /** The months (1-12) an activity makes sense in; the others, any month. */
    private const SEASONS = [
        'Back to School' => [8, 9, 10], 'Beach Day' => [5, 6, 7, 8], 'Cosy Winter' => [11, 12, 1, 2],
        'Racket Sports Day' => [3, 4, 5, 6, 7, 8, 9, 10], 'Ride to School' => [3, 4, 5, 6, 7, 8, 9, 10],
    ];

    /** The plan's months with a Spending activity, those with a donation, and Spending 4 in the others. */
    private const SPENDING_IN = [2, 4, 6, 8];
    private const DONATION_IN = [1, 5, 9];
    private const SPENDING4 = [1 => 'high', 3 => 'low', 5 => 'high', 7 => 'low', 9 => 'high', 10 => 'low', 11 => 'high', 12 => 'low'];

    /** A month needs this many days without Autopilot to have activities. */
    public const MIN_DAYS = 10;

    /** This month can still be the first one while it has this many days left. */
    public const MIN_LEFT = 7;

    /** The month's three activities: mba_position key => [calendar title, description]. */
    private const PARTS = [
        'hba_position' => ['Spending budget activity', 'This is Spending budget activity'],
        'lba_position' => ['Low spending activity', 'This is Low spending activity'],
        DonationService::KEY => [DonationService::ACTIVITY, 'Set up the monthly donation to a charity in the bank'],
    ];

    /** Junior and Rookie: from the Intermediate on Spending 4 is optional and the money is for savings. */
    public static function covers(?SchoolClass $class): bool
    {
        $level = (int) optional(optional(optional($class)->grade)->level)->sort_order;

        return $level > 0 && $level < Level::INTERMEDIATE;
    }

    /** What the class's automation has for a month (this one), or null without automation. */
    public static function month(?SchoolClass $class, ?string $month = null): ?ClassSpendingMonth
    {
        return $class ? ClassSpendingMonth::where('class_id', $class->id)->where('month', $month ?? now()->format('Y-m'))->first() : null;
    }

    /** The classes ({id}) that are automated this month, for the screens that give activities by hand. */
    public static function automated(): Collection
    {
        return ClassSpendingMonth::where('month', now()->format('Y-m'))->pluck('plan', 'class_id');
    }

    /** Why an activity of an automated class isn't changed by hand, or null when it can be. */
    public static function refusal(int $classId): ?string
    {
        $plan = self::automated()->get($classId);

        return $plan ? SchoolClass::whereKey($classId)->value('name') . ' has the automation on (Plan ' . $plan . '): change its months in Automation.' : null;
    }

    // ── A plan's months ─────────────────────────────────────────────

    /**
     * A plan from a first month to the end of its school year, for a grade (its
     * school year, its final exam) at a level (its activities).
     *
     * @return Collection<int, array{month: string, activity: ?Activity, spending4: string, npo: ?Npo, others: array<string, string>}>
     */
    public static function months(int $plan, Carbon $first, int $startMonth, int $endMonth, ?int $levelId = null): Collection
    {
        $first = $first->copy()->startOfMonth();
        $months = collect();
        for ($month = $first->copy(); $month->lte(SchoolYear::endOfYear($startMonth, $first)); $month->addMonthNoOverflow()) {
            $months->push($month->copy());
        }

        // the last school month is the final exam's; after it come the holidays
        $exam = SchoolYear::courseMonth($startMonth, Carbon::create(2000, $endMonth, 1));
        $slots = collect(self::SPENDING_IN)->filter(fn ($n) => isset($months[$n - 1]) && SchoolYear::courseMonth($startMonth, $months[$n - 1]) < $exam)->values()->all();
        $activities = self::spread(array_map(fn ($n) => $months[$n - 1]->month, $slots), self::activities($plan, $levelId));
        $activities = array_combine($slots, array_pad($activities, count($slots), null));
        $charities = self::charities($plan);
        $level = (int) optional(GradeLevel::find($levelId))->sort_order ?: Level::INTERMEDIATE - 1; // the Rookie's

        return $months->map(function (Carbon $month, int $i) use ($activities, $charities, $level) {
            $n = $i + 1;
            $activity = $activities[$n] ?? null;

            return [
                'month' => $month->format('Y-m'),
                'activity' => $activity,
                'spending4' => $activity ? ($activity->type === 'high' ? 'none' : 'high') : (self::SPENDING4[$n] ?? 'high'),
                'npo' => ($cause = array_search($n, self::DONATION_IN, true)) !== false ? ($charities[$cause] ?? null) : null,
                'others' => AutomationActivities::month($level, $n),
            ];
        });
    }

    /** The plan's activities: the High one, then the Low ones; one that is no longer in the catalogue is left out. */
    private static function activities(int $plan, ?int $levelId): Collection
    {
        $titles = array_merge([self::PLANS[$plan]['high']], self::PLANS[$plan]['low']);

        return Activity::whereIn('title', $titles)->get()
            ->filter(fn (Activity $a) => !$levelId || !$a->levels || in_array($levelId, array_map('intval', $a->levels), true))
            ->unique('title')->sortBy(fn (Activity $a) => array_search($a->title, $titles, true))->values();
    }

    /**
     * An activity for each month (1-12), none of them twice: in season first, then one High among
     * them - in the second place if it can be - and the Low ones in the plan's order.
     *
     * @param int[] $months
     * @return array<int, Activity>
     */
    private static function spread(array $months, Collection $activities): array
    {
        $best = [];
        $least = INF;
        $try = function (int $place, array $chosen, float $cost) use (&$try, &$best, &$least, $months, $activities) {
            if ($place === count($months) || count($chosen) === $activities->count()) {
                $highs = count(array_filter($chosen, fn ($i) => $activities[$i]->type === 'high'));
                $cost += $highs === (count($months) > 1 ? 1 : 0) ? 0 : 50;
                if ($cost < $least) {
                    [$least, $best] = [$cost, $chosen];
                }

                return;
            }
            foreach ($activities as $i => $activity) {
                if (in_array($i, $chosen, true)) {
                    continue;
                }
                $season = self::SEASONS[$activity->title] ?? null;
                $try($place + 1, array_merge($chosen, [$i]), $cost
                    + ($season && !in_array($months[$place], $season, true) ? 100 : 0)
                    + ($activity->type === 'high' ? abs($place - 1) : 0.1 * $i - 0.001 * $i * $place));
            }
        };
        $try(0, [], 0);

        return array_map(fn ($i) => $activities[$i], $best);
    }

    /** The plan's charities, in the order of its causes. @return array<int, ?Npo> */
    private static function charities(int $plan): array
    {
        $all = DonationService::charities();

        return array_map(fn ($cause) => $all->first(fn (Npo $npo) => DonationService::category($npo) === $cause), self::PLANS[$plan]['causes']);
    }

    // ── Turning it on and off ───────────────────────────────────────

    /** Gives a class a plan from a month on, instead of what it had from then on. */
    public static function turnOn(SchoolClass $class, int $plan, Carbon $first, ?int $adminId = null): void
    {
        $grade = $class->grade;
        $months = self::months($plan, $first, SchoolYear::startMonth($grade, $class->sid), SchoolYear::endMonth($grade, $class->sid), $grade?->grade_level_id);

        self::replace($class, $first->format('Y-m'), $months->map(fn ($m) => [
            'month' => $m['month'], 'plan' => $plan, 'activity_id' => $m['activity']?->id, 'spending4' => $m['spending4'], 'npo_id' => $m['npo']?->id,
            'others' => AutomationActivities::ids($m['others']),
        ]), $adminId);
    }

    /** Another class's months from this one on, as they have been changed. */
    public static function copy(SchoolClass $from, SchoolClass $to, ?int $adminId = null): void
    {
        $rows = ClassSpendingMonth::where('class_id', $from->id)->where('month', '>=', now()->format('Y-m'))->orderBy('month')->get();
        if ($rows->isNotEmpty()) {
            self::replace($to, $rows->first()->month, $rows->map(fn ($row) => $row->only(['month', 'plan', 'activity_id', 'spending4', 'npo_id', 'others'])), $adminId);
        }
    }

    private static function replace(SchoolClass $class, string $from, Collection $rows, ?int $adminId): void
    {
        $given = self::given($class);
        DB::transaction(function () use ($class, $from, $rows, $adminId) {
            ClassSpendingMonth::where('class_id', $class->id)->where('month', '>=', $from)->delete();
            foreach ($rows as $row) {
                ClassSpendingMonth::create($row + ['class_id' => $class->id, 'created_by' => $adminId]);
            }
        });
        self::applyNow($class, $from <= now()->format('Y-m') ? $given : []);
    }

    /** The other activities the class has already been given this month: what a change takes away. */
    public static function given(SchoolClass $class): array
    {
        $row = self::month($class);

        return $row && $row->applied_at ? (array) $row->others : [];
    }

    /** From next month on, by hand again; what the class has this month stays. */
    public static function turnOff(SchoolClass $class): void
    {
        ClassSpendingMonth::where('class_id', $class->id)->where('month', '>', now()->format('Y-m'))->delete();
    }

    // ── Giving a month its activities ───────────────────────────────

    /** This month's activities for every class that doesn't have them yet (automation:apply, every day). */
    public static function applyDue(): Collection
    {
        return ClassSpendingMonth::with('schoolClass.grade.level', 'activity')->where('month', now()->format('Y-m'))->whereNull('applied_at')->get()
            ->filter(fn (ClassSpendingMonth $row) => self::apply($row))->values();
    }

    /** This month's, right after an admin turned it on or changed it, however few days are left. $given: given() before the change. */
    public static function applyNow(SchoolClass $class, array $given = []): void
    {
        if ($row = self::month($class)) {
            self::apply($row->load('schoolClass.grade.level', 'activity'), true, $given);
        }
    }

    private static function apply(ClassSpendingMonth $row, bool $byAdmin = false, array $given = []): bool
    {
        $class = $row->schoolClass;
        if (!self::covers($class)) {
            return false; // moved up to the Intermediate meanwhile
        }
        [$first, $last, $days] = self::freeDays($class, today()->max($row->start()));
        if (!$first || (!$byAdmin && $days < self::MIN_DAYS)) {
            return false; // on Autopilot: asked again tomorrow, in case it is cancelled
        }

        $wanted = array_filter([
            $row->activity ? $row->activity->slot()[0] : null => ['activity_id' => $row->activity_id, 'activitys' => true],
            $row->npo_id ? DonationService::KEY : null => [],
        ], fn ($key) => $key !== '', ARRAY_FILTER_USE_KEY);

        DB::transaction(function () use ($row, $class, $wanted, $first, $last, $given) {
            foreach (self::PARTS as $key => [$title, $description]) {
                // changed in the middle of the month: what stays the same keeps its first day
                if ($row->applied_at && isset($wanted[$key]) && DB::table('mba_position')->where('cid', $class->id)->where('activity_key', $key)
                    ->where('activity_id', $wanted[$key]['activity_id'] ?? null)->where('end_date', '>=', today()->toDateString())->exists()) {
                    continue;
                }
                self::clear($class, $key, $title, isset($wanted[$key]));
                if (isset($wanted[$key])) {
                    ClassActivityAssigner::assign($class, $wanted[$key] + [
                        'key' => $key, 'title' => $title, 'description' => $description, 'position' => 'required',
                        'start_date' => $first->toDateString(), 'end_date' => $last->toDateString(),
                        'user_id' => $row->created_by,
                    ]);
                }
            }
            $others = (array) $row->others;
            foreach (array_keys(array_diff_key($given, $others)) as $code) {
                AutomationActivities::take($class, $code);
            }
            foreach ($others as $code => $position) {
                AutomationActivities::give($class, $code, $position, $first, $last, $row->created_by);
            }
            $row->update(['applied_at' => now()]);
        });

        return true;
    }

    /**
     * What the class still has running of one of the three goes: the month has the row's. This month's
     * own event stays when the activity is given again (its completions point at it).
     */
    private static function clear(SchoolClass $class, string $key, string $title, bool $again): void
    {
        DB::table('calendar_events')->where('classId', $class->id)->where('title', $title)->where('end', '>', now())
            ->when($again, fn ($q) => $q->where('created_at', '<', now()->startOfMonth()))->delete();
        if (!$again) {
            DB::table('mba_position')->where('cid', $class->id)->where('activity_key', $key)
                ->where(fn ($q) => $q->whereNull('end_date')->orWhere('end_date', '>=', today()->toDateString()))->delete();
        }
    }

    /**
     * The days of a month, from one on, that the class isn't on Autopilot: a day counts as Autopilot
     * when every student of the class is on it.
     *
     * @return array{0: ?Carbon, 1: ?Carbon, 2: int} the first, the last and how many
     */
    private static function freeDays(SchoolClass $class, Carbon $from): array
    {
        $first = $from->copy()->startOfDay();
        $last = $from->copy()->endOfMonth()->startOfDay();
        $month = $from;
        $students = DB::table('users')->where('role', 4)->where('grade', $class->id)->pluck('id');
        $periods = AutopilotPeriod::overlappingMonth($month->year, $month->month)->whereIn('student_id', $students)->get();

        $free = [];
        for ($day = $first->copy(); $day->lte($last); $day->addDay()) {
            $away = $periods->filter(fn ($p) => $p->start_date->lte($day) && $p->end_date->gte($day))->pluck('student_id')->unique()->count();
            if ($students->isEmpty() || $away < $students->count()) {
                $free[] = $day->copy();
            }
        }

        return [$free[0] ?? null, $free ? end($free) : null, count($free)];
    }

    /** Whether the class is on Autopilot for (nearly) the whole month: the automation gives it nothing. */
    public static function onHoliday(SchoolClass $class, Carbon $month): bool
    {
        return self::freeDays($class, $month->copy()->startOfMonth())[2] < self::MIN_DAYS;
    }
}
