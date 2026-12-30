<?php

namespace App\Services;

use App\Models\Activity;
use App\Models\AutopilotPeriod;
use App\Models\ClassSpendingMonth;
use App\Models\GradeLevel;
use App\Models\Npo;
use App\Models\SchoolClass;
use App\Support\AutomationCourses;
use App\Support\ClassLabel;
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
 * A plan is a school year. Every month has two of the three at most, and no
 * Spending activity is repeated, within a plan or in another one: a class can do
 * the three plans in three years.
 *  - Spending activity (about 10 minutes): months 2, 4, 6 and 8 (two of them in the
 *    courses with more PISA, AutomationCourses::spendingIn), each time in
 *    another shop; never in the month of the final exam or after it.
 *  - Donation: months 1, 5 and 9 (AutomationCourses::donationIn), each time another
 *    cause. Whoever has no monthly donation sets it up; whoever has one is invited to move it.
 *  - Spending 4: High and Low by turns; none in the month of the High
 *    Spending activity, which is a big purchase already.
 * The rest of the time is for the month's other activities - the Library
 * module, FinHero tasks, the Match, the missions... -, the same in the three plans
 * (App\Services\AutomationActivities; Daniel, 2026-12-23: "¿pusiste también los
 * módulos que deberían hacer y las otras actividades de FinHero?"). They depend on
 * the class's course (a Rookie's first year, its second one with PISA, or its only
 * one) and on its minutes a month: 30, 45 or 60, in one, two or three visits
 * (App\Support\AutomationCourses, 2026-12-25).
 *
 * With the bills, the fund and the shopping of the survey a student spends
 * about 84-91% of the salary: the 91% is a guide, not a target ("podemos ser
 * más flexibles también con lo de 91%"), and never over 100%.
 *
 * The class gets a copy of the plan, a row a month (class_spending_months),
 * that Admin > level > Automation shows and changes. On the 1st of each month
 * automation:apply gives the class its activities, Required, for the whole
 * month - with more than one visit, each visit's from its own day, a week apart,
 * and all of them to the end of the month, so that nobody is late; Spending 4 is read from the row (WantsPlanService::kindForClass).
 *
 * In the holidays the class gets nothing (Daniel, 2026-12-26: «¿dónde puedo poner las pausas por vacaciones? Esto
 * debería reflejarse cuando hago automation»): the school's (App\Services\SchoolCalendar), and the days all its
 * students are on Autopilot. A few days only make a month shorter; a month with hardly any class days is skipped and the
 * plan goes on in the next one, so nothing is lost. Holidays put later share the months out again (rearrange()).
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

    /** Spending 4 in the plan's months without a Spending activity, and in half a year's. */
    private const SPENDING4 = [1 => 'high', 3 => 'low', 5 => 'high', 7 => 'low', 9 => 'high', 10 => 'low', 11 => 'high', 12 => 'low'];
    private const SPENDING4_HALF = [1 => 'high', 2 => 'low', 4 => 'high', 5 => 'low', 6 => 'high'];

    /** A month needs this many class days to have activities. */
    public const MIN_DAYS = SchoolCalendar::MIN_DAYS;

    /** From one visit's activities to the next one's, in days; closer together when the month has fewer days left. */
    public const VISIT_EVERY = 7;

    /** With fewer days left than these, a class is better off beginning next month: it can begin in this one too (Daniel, 2026-12-26). */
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

    /** The days this month has left, today included. */
    public static function daysLeft(): int
    {
        return today()->diffInDays(now()->endOfMonth()->startOfDay()) + 1;
    }

    /** Why an activity of an automated class isn't changed by hand, or null when it can be. */
    public static function refusal(int $classId): ?string
    {
        $plan = self::automated()->get($classId);

        return $plan ? SchoolClass::whereKey($classId)->value('name') . ' has the automation on (Plan ' . $plan . '): change its months in Automation.' : null;
    }

    // ── A plan's months ─────────────────────────────────────────────

    /**
     * A plan from a first month to the school year's last one, for a grade (its
     * school year) at a level (its activities), with the other activities of a
     * course for so many minutes a month. The months in $off are holidays: they
     * have no number and nothing in them. A plan that goes on after $after of its
     * months doesn't repeat the Spending activities it $had. $simple: a class that
     * reads in simple words or mixed with English (AutomationCourses::TALKS).
     *
     * @param string[] $off ["2027-08"]
     * @param int[] $had
     * @return Collection<int, array{month: string, number: ?int, activity: ?Activity, spending4: string, npo: ?Npo, others: array<string, string>}>
     */
    public static function months(int $plan, Carbon $first, int $startMonth, int $endMonth, ?int $levelId = null, string $course = AutomationCourses::FIRST, int $minutes = 30, array $off = [], int $after = 0, array $had = [], bool $simple = false): Collection
    {
        $months = self::between($first, $startMonth, $endMonth);
        $level = (int) optional(GradeLevel::find($levelId))->sort_order ?: Level::INTERMEDIATE - 1; // the Rookie's
        $on = $months->reject(fn (Carbon $month) => in_array($month->format('Y-m'), $off, true))->values();
        $numbers = array_combine($on->map(fn ($month) => $month->format('Y-m'))->all(), AutomationCourses::numbers($level, $course, $on->count(), $after));

        $slots = array_intersect($numbers, AutomationCourses::spendingIn($course));
        $activities = self::activities($plan, $levelId);
        $highs = $activities->whereIn('id', $had)->where('type', 'high')->isNotEmpty();
        $activities = self::spread(array_map(fn ($month) => (int) substr($month, 5), array_keys($slots)),
            $activities->reject(fn ($one) => in_array($one->id, $had) || ($highs && $one->type === 'high'))->values());
        $activities = array_combine($slots, array_pad($activities, count($slots), null));
        $charities = self::charities($plan);
        $donations = AutomationCourses::donationIn($course);
        $spending4 = $course === AutomationCourses::HALF ? self::SPENDING4_HALF : self::SPENDING4;
        $all = self::catalogue($level, $levelId, $minutes);

        return $months->map(function (Carbon $month) use ($numbers, $activities, $charities, $donations, $spending4, $level, $course, $minutes, $all, $simple) {
            $n = $numbers[$month->format('Y-m')] ?? null;
            if (!$n) {
                return ['month' => $month->format('Y-m'), 'number' => null, 'activity' => null, 'spending4' => 'none', 'npo' => null, 'others' => []];
            }
            $activity = $activities[$n] ?? null;

            return [
                'month' => $month->format('Y-m'),
                'number' => $n,
                'activity' => $activity,
                'spending4' => $activity ? ($activity->type === 'high' ? 'none' : 'high') : ($spending4[$n] ?? 'high'),
                'npo' => ($cause = array_search($n, $donations, true)) !== false ? ($charities[$cause] ?? null) : null,
                'others' => self::others($all, $level, $n, $course, $minutes, (bool) $activity, $simple),
            ];
        });
    }

    /** What share() needs to know of each activity: nothing, with a single visit. */
    private static function catalogue(int $level, ?int $levelId, int $minutes): array
    {
        return (AutomationCourses::VISITS[$minutes] ?? 1) > 1 ? AutomationActivities::flat(AutomationActivities::catalogue($level, $levelId)) : [];
    }

    /** The other activities of a month of a course, shared among its visits. $all: catalogue()'s; $spending: whether it has a Spending activity too. */
    private static function others(array $all, int $level, int $n, string $course, int $minutes, bool $spending, bool $simple): array
    {
        $before = AutomationActivities::before($spending, $n === AutomationCourses::donationIn($course)[0])
            + ($n === 1 && AutomationCourses::isNew($course) ? AutomationActivities::OPENING : 0)
            + ($n === AutomationCourses::last($level, $course) && AutomationCourses::hasExam($level) ? AutomationActivities::EXAM : 0);

        return AutomationActivities::share($all, AutomationActivities::month($level, $n, $course, $minutes, $simple), AutomationCourses::VISITS[$minutes] ?? 1, $before);
    }

    /** The months from one on, to the last one of its school year. @return Collection<int, Carbon> */
    private static function between(Carbon $first, int $startMonth, int $endMonth): Collection
    {
        $last = SchoolYear::startOfYear($startMonth, $first)->addMonthsNoOverflow(SchoolYear::courseMonth($startMonth, Carbon::create(2000, $endMonth, 1)) - 1);
        $months = collect();
        for ($month = $first->copy()->startOfMonth(); $month->lte($last); $month->addMonthNoOverflow()) {
            $months->push($month->copy());
        }

        return $months;
    }

    /**
     * What a plan finds in a class from a month on: the first month it can begin in - in the holidays, the one after them; in
     * the next school year if this one is over -, the months from it to the last one of its school year, and the ones that
     * are holidays. $begins is false for a plan that goes on: its first month may be one of them, and this month
     * counts only with enough days left, while an admin can begin in it with a single one.
     *
     * @param ?array $days daysByMonth(), when it is already known
     * @return array{first: Carbon, months: Collection, off: string[]}
     */
    private static function outlook(SchoolClass $class, Carbon $first, bool $begins = true, ?array $days = null): array
    {
        $first = $first->copy()->startOfMonth();
        $days ??= self::daysByMonth($class, $first->copy()->max(today()), $first->copy()->addMonths(24)->endOfMonth());
        $on = fn (Carbon $month) => ($days[$month->format('Y-m')][2] ?? 0) >= ($begins && $month->isCurrentMonth() ? 1 : self::MIN_DAYS);
        for ($i = 0; $begins && $i < 12 && !$on($first); $i++) {
            $first->addMonthNoOverflow();
        }
        $months = self::between($first, SchoolYear::startMonth($class->grade, $class->sid), SchoolYear::endMonth($class->grade, $class->sid));

        return ['first' => $first, 'months' => $months, 'off' => $months->reject($on)->map(fn ($month) => $month->format('Y-m'))->values()->all()];
    }

    /** Which course a class would have from a month on, when nobody has chosen one: half a year's if little of its school year is left. */
    private static function suggested(SchoolClass $class, array $outlook): string
    {
        return AutomationCourses::suggested((int) optional(optional($class->grade)->level)->sort_order, $outlook['months']->count() - count($outlook['off']));
    }

    /**
     * For the page where a plan is given: what it would find in a class from each of these months on, and the first one's
     * class days (daysByMonth), from today on if it is this one.
     *
     * @param Carbon[] $firsts
     * @return array<string, array{first: Carbon, months: Collection, off: string[], course: string, days: ?array}>
     */
    public static function prospects(SchoolClass $class, array $firsts): array
    {
        $days = self::daysByMonth($class, today(), collect($firsts)->max()->copy()->addMonths(24)->endOfMonth());

        return array_map(function (Carbon $first) use ($class, $days) {
            $outlook = self::outlook($class, $first, true, $days);

            return $outlook + ['course' => self::suggested($class, $outlook), 'days' => $days[$outlook['first']->format('Y-m')] ?? null];
        }, $firsts);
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

    /**
     * Gives a class a plan from a month on, instead of what it had from then on: a course (null: the one for the months it
     * has left), for so many minutes a month. The first month it begins in, once the holidays are over.
     */
    public static function turnOn(SchoolClass $class, int $plan, Carbon $first, ?int $adminId = null, ?string $course = AutomationCourses::FIRST, int $minutes = 30): Carbon
    {
        $grade = $class->grade;
        $order = (int) optional($grade?->level)->sort_order;
        $outlook = self::outlook($class, $first);
        $course = AutomationCourses::of($order, $course ?? self::suggested($class, $outlook));

        self::replace($class, $outlook['first']->format('Y-m'), self::rows($class, $plan, $outlook, $course, $minutes), $adminId);
        if (AutomationCourses::isNew($course)) {
            self::beginIn($class, $outlook['first']);
        }

        return $outlook['first'];
    }

    /** A plan's months for a class, as they are kept. $outlook: outlook()'s. */
    private static function rows(SchoolClass $class, int $plan, array $outlook, string $course, int $minutes, int $after = 0, array $had = []): Collection
    {
        $grade = $class->grade;

        return self::months($plan, $outlook['first'], SchoolYear::startMonth($grade, $class->sid), SchoolYear::endMonth($grade, $class->sid), $grade?->grade_level_id,
            $course, $minutes, $outlook['off'], $after, $had, $class->readsSimply())->map(fn ($m) => [
                'month' => $m['month'], 'plan' => $plan, 'number' => $m['number'], 'activity_id' => $m['activity']?->id, 'spending4' => $m['spending4'], 'npo_id' => $m['npo']?->id,
                'others' => AutomationActivities::ids($m['others']), 'course' => $course, 'minutes' => $minutes,
            ]);
    }

    /**
     * A new class that begins in the middle of its school year has its Month 1 then: its questions of the day go with it
     * (SchoolMonthSetting::monthSinceItBegan). A class whose students had their accounts before goes on as it was.
     */
    private static function beginIn(SchoolClass $class, Carbon $first): void
    {
        $opened = DB::table('bank_accounts')->join('users', 'users.id', '=', 'bank_accounts.student_id')->where('users.role', 4)->where('users.grade', $class->id)->min('bank_accounts.created_at');
        if (!$opened || substr($opened, 0, 7) >= $first->format('Y-m')) {
            // not save(): the class can come with what a page says of it, which isn't in its table
            SchoolClass::whereKey($class->id)->update(['first_month' => $class->beginIn($first)->first_month]);
            $class->syncOriginalAttribute('first_month');
        }
    }

    /**
     * The school's year or its holidays have changed: the months that haven't begun are shared out again, after the ones
     * the class has had. Months an admin has changed stay as they are.
     *
     * @return ?bool whether they were; null when there was nothing to change
     */
    public static function rearrange(SchoolClass $class, ?int $adminId = null): ?bool
    {
        $all = ClassSpendingMonth::where('class_id', $class->id)->orderBy('month')->get();
        $next = $all->filter(fn ($row) => !$row->applied_at && !$row->isPast())->values();
        if ($next->isEmpty() || !self::covers($class)) {
            return null;
        }
        $before = $all->filter(fn ($row) => $row->number && $row->month < $next[0]->month)->values();
        $after = optional($next->first(fn ($row) => $row->number))->number === 1 ? 0 : (int) optional($before->last())->number;
        $had = $after ? $before->slice(-$after)->pluck('activity_id')->filter()->values()->all() : [];
        $row = $next[0];

        $rows = self::rows($class, $row->plan, self::outlook($class, $row->start(), false), $row->course, $row->minutes, $after, $had);
        if ($rows->pluck('number', 'month')->all() === $next->pluck('number', 'month')->all()) {
            return null;
        }
        if ($next->contains(fn ($one) => $one->by_hand)) {
            return false;
        }
        self::replace($class, $row->month, $rows, $adminId ?? $row->created_by);

        return true;
    }

    /**
     * The class reads in simple words now, or mixed with English, or no longer does (its admin or its tutor has changed its
     * language level): the months that haven't begun have what goes with that. Those an admin has changed stay as they are.
     */
    public static function followLanguage(SchoolClass $class): void
    {
        $rows = ClassSpendingMonth::where('class_id', $class->id)->where('month', '>=', now()->format('Y-m'))->whereNull('applied_at')->whereNotNull('number')->where('by_hand', false)->get();
        if ($rows->isEmpty() || !self::covers($class)) {
            return;
        }
        $level = $class->grade->level;
        foreach ($rows as $row) {
            $row->update(['others' => AutomationActivities::ids(self::others(self::catalogue((int) $level->sort_order, $level->id, $row->minutes), (int) $level->sort_order, $row->number,
                $row->course, $row->minutes, (bool) $row->activity_id, $class->readsSimply()))]);
        }
    }

    /**
     * rearrange() for some classes.
     *
     * @return array{again: string[], kept: string[]} the names of those shared out again, and of those left as an admin had put them
     */
    public static function rearrangeAll(Collection $classes, ?int $adminId = null): array
    {
        $names = ['again' => [], 'kept' => []];
        foreach ($classes as $class) {
            $again = self::rearrange($class, $adminId);
            if ($again !== null) {
                $names[$again ? 'again' : 'kept'][] = $class->short_name;
            }
        }

        return $names;
    }

    /**
     * rearrange() for a whole school, after its year or its holidays have changed: what to tell the admin of the classes
     * shared out again, and of those left as they were ('' when there are none).
     *
     * @return array{0: string, 1: string}
     */
    public static function followSchool($schoolId, ?int $adminId = null): array
    {
        $plans = self::rearrangeAll(ClassLabel::inOrder(SchoolClass::with('grade.level')->where('sid', $schoolId)->get()), $adminId);
        $has = fn (array $classes) => implode(', ', $classes) . (count($classes) === 1 ? ' has' : ' have');

        return [
            $plans['again'] ? $has($plans['again']) . ' the months of the automation shared out again.' : '',
            $plans['kept'] ? $has($plans['kept']) . ' months changed by hand, so that plan stays as it was. To share it out again, give it once more in Automation.' : '',
        ];
    }

    /**
     * Another class's months from this one on, as they have been changed. A month the class had already keeps the day it
     * began: this month's visits don't open again later. When one of the two reads in simple words and the other doesn't,
     * the months nobody has changed have what goes with the class's own level.
     */
    public static function copy(SchoolClass $from, SchoolClass $to, ?int $adminId = null): void
    {
        $rows = ClassSpendingMonth::where('class_id', $from->id)->where('month', '>=', now()->format('Y-m'))->orderBy('month')->get();
        if ($rows->isEmpty()) {
            return;
        }
        $given = self::given($to);
        DB::transaction(function () use ($rows, $to, $adminId) {
            ClassSpendingMonth::where('class_id', $to->id)->where('month', '>=', $rows->first()->month)->whereNotIn('month', $rows->pluck('month'))->delete();
            foreach ($rows as $row) {
                ClassSpendingMonth::updateOrCreate(['class_id' => $to->id, 'month' => $row->month],
                    $row->only(['plan', 'number', 'activity_id', 'spending4', 'npo_id', 'others', 'course', 'minutes', 'by_hand']) + ['created_by' => $adminId]);
            }
        });
        self::applyNow($to, $given);
        if ($from->readsSimply() !== $to->readsSimply()) {
            self::followLanguage($to);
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
        if (!self::covers($class) || $row->isHoliday()) {
            return false; // moved up to the Intermediate meanwhile, or nothing to give
        }
        [$first, $last, $days] = self::freeDays($class, today()->max($row->start()));
        if (!$first || (!$byAdmin && $days < self::MIN_DAYS)) {
            return false; // holidays or Autopilot: asked again tomorrow, in case that is changed
        }

        $opens = self::openings($row, $class, $first);

        $wanted = array_filter([
            $row->activity ? $row->activity->slot()[0] : null => ['activity_id' => $row->activity_id, 'activitys' => true],
            $row->npo_id ? DonationService::KEY : null => [],
        ], fn ($key) => $key !== '', ARRAY_FILTER_USE_KEY);

        DB::transaction(function () use ($row, $class, $wanted, $first, $last, $given, $opens) {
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
            foreach ($others as $code => $place) {
                $visit = AutomationActivities::visit($place);
                AutomationActivities::give($class, $code, $visit ? 'required' : 'optional', $opens[max(1, $visit)] ?? end($opens), $last, $row->created_by);
            }
            $row->update(['applied_at' => now()]);
        });

        return true;
    }

    /**
     * The day each visit's activities open: the first one's at once, the others a week apart - closer together when
     * the class begins, or comes back from its holidays, with few days left, and all at once in the month's last week.
     *
     * @return array<int, Carbon> visit => day
     */
    private static function openings(ClassSpendingMonth $row, SchoolClass $class, Carbon $first): array
    {
        $visits = AutomationCourses::VISITS[$row->minutes] ?? 1;
        // changed in the middle of the month: its visits stay where they were, from the day the class began it
        [$from, , $days] = self::freeDays($class, $row->applied_at ? $row->start()->max($row->created_at->copy()->startOfDay()) : $first);
        $step = $days <= self::VISIT_EVERY ? 0 : max(1, min(self::VISIT_EVERY, intdiv($days, $visits)));

        return collect(range(1, $visits))->mapWithKeys(fn ($visit) => [$visit => $first->copy()->max($from->copy()->addDays($step * ($visit - 1)))])->all();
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
     * The days that a class has class, by month: not its school's holidays, nor the days every student of the class is on
     * Autopilot.
     *
     * @return array<string, array{0: Carbon, 1: Carbon, 2: int}> "2027-02" => the first, the last and how many
     */
    public static function daysByMonth(SchoolClass $class, Carbon $from, Carbon $to): array
    {
        $days = SchoolCalendar::classDays($class, $class->sid, $from, $to);
        $students = $days ? DB::table('users')->where('role', 4)->where('grade', $class->id)->pluck('id') : collect();
        $periods = $students->isEmpty() ? collect() : AutopilotPeriod::where('status', 'active')->whereIn('student_id', $students)
            ->where('start_date', '<=', $to->toDateString())->where('end_date', '>=', $from->toDateString())->get();
        if ($periods->isNotEmpty()) {
            $days = array_filter($days, fn (Carbon $day) => $periods->filter(fn ($p) => $p->start_date->lte($day) && $p->end_date->gte($day))
                ->pluck('student_id')->unique()->count() < $students->count());
        }

        return collect($days)->groupBy(fn (Carbon $day) => $day->format('Y-m'))->map(fn ($some) => [$some->first(), $some->last(), $some->count()])->all();
    }

    /** The same from a day to the end of its month. @return array{0: ?Carbon, 1: ?Carbon, 2: int} */
    private static function freeDays(SchoolClass $class, Carbon $from): array
    {
        return self::daysByMonth($class, $from, $from->copy()->endOfMonth())[$from->format('Y-m')] ?? [null, null, 0];
    }

    /** The last day this month has for a class: what it is given now can be done until then. */
    public static function lastDay(SchoolClass $class): Carbon
    {
        return self::freeDays($class, today())[1] ?? now()->endOfMonth();
    }

    /** Whether a month is holidays for the class, or nearly all of it: the automation gives it nothing. */
    public static function onHoliday(SchoolClass $class, Carbon $month): bool
    {
        return self::freeDays($class, $month->copy()->startOfMonth())[2] < self::MIN_DAYS;
    }
}
