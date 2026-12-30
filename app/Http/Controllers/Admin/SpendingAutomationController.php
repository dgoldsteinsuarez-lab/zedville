<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\ActivityFineSetting;
use App\Models\ClassSpendingMonth;
use App\Models\Referendum;
use App\Models\SchoolClass;
use App\Models\SchoolDomain;
use App\Models\Transfer;
use App\Models\User;
use App\Services\AutomationActivities;
use App\Services\CityReferendums;
use App\Services\DonationService;
use App\Services\ReferendumActivity;
use App\Services\SchoolCalendar;
use App\Services\SpendingAutomation;
use App\Services\SpendingForecast;
use App\Support\AdminLevel;
use App\Support\AutomationCourses;
use App\Support\ClassLabel;
use App\Support\Level;
use App\Support\ReferendumCatalogue;
use App\Support\SchoolYear;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

/**
 * Admin > Junior or Rookie > Automation (Daniel, 2026-12-22): the three plans of
 * the monthly spending, which class has which, and its months, that can be
 * changed one by one (App\Services\SpendingAutomation) - with the month's Library
 * module, FinHero tasks and the rest of its activities since 2026-12-24
 * (App\Services\AutomationActivities), and since 2026-12-25 for 30, 45 or 60
 * minutes a month and with the Rookie's courses with PISA (App\Support\
 * AutomationCourses). Since 2026-12-26 the school's year and its holidays are put
 * in the same page (SchoolCalendarController), and a class can begin in the middle
 * of its school year. Super Admin only.
 */
class SpendingAutomationController extends Controller
{
    /** The first month "at the start of the next school year", which each class may have on another date. */
    private const NEXT_YEAR = 'next-year';

    /** How many months a plan can begin in: this one and the next ones, far enough to prepare the second semester. */
    private const FIRSTS = 8;

    public function index()
    {
        $classes = $this->classes();
        $rows = ClassSpendingMonth::with('activity', 'npo')->whereIn('class_id', $classes->pluck('id'))->orderBy('month')->get()->groupBy('class_id');
        $firsts = $this->firsts();
        foreach ($classes as $class) {
            $class->months = $this->monthsOf($class, $rows->get($class->id, collect()));
            $class->automatic = array_sum(SpendingForecast::automatic($class));
            // the plan it is on, or the one that is about to begin
            $class->row_now = $class->months->first(fn ($row) => !$row->isPast());
            $class->plan_now = optional($class->row_now)->plan;
            $class->begins = $this->begins($class, array_keys($firsts));
        }

        // the three plans over a whole school year: of the school being managed, or of the classes' if they are all of one
        $sid = session('selected_school') ?: ($classes->pluck('sid')->unique()->count() === 1 ? $classes->first()->sid : null);
        [$start, $end] = [SchoolYear::startMonth(null, $sid), SchoolYear::endMonth(null, $sid)];
        $levelId = AdminLevel::id();
        // the course, the minutes a month and the texts being looked at
        $order = self::order();
        $simple = request('texts') === 'simple';
        $course = AutomationCourses::of($order, request('course'));
        $minutes = isset(AutomationCourses::VISITS[(int) request('minutes')]) ? (int) request('minutes') : 30;
        // half a year is its last six months
        $from = SchoolYear::startOfYear($start, now())->addMonths($course === AutomationCourses::HALF
            ? max(0, SchoolYear::courseMonth($start, Carbon::create(2000, $end, 1)) - AutomationCourses::HALF_MONTHS) : 0);
        $off = collect(range(0, 11))->map(fn ($i) => $from->copy()->addMonths($i))
            ->filter(fn ($month) => count(SchoolCalendar::classDays(null, $sid, $month, $month->copy()->endOfMonth())) < SchoolCalendar::MIN_DAYS)
            ->map(fn ($month) => $month->format('Y-m'))->all();
        // the months of the school year with one of Zedville's referendums at this level
        $asking = array_keys(ReferendumCatalogue::months((int) optional(AdminLevel::current())->sort_order));
        $plans = collect(SpendingAutomation::PLANS)->map(fn ($plan, $number) => $this->withShares(
            SpendingAutomation::months($number, $from, $start, $end, $levelId, $course, $minutes, $off, simple: $simple), array_sum(SpendingForecast::automatic()))
            ->map(fn ($month) => $month + ['asks' => in_array(SchoolYear::courseMonth($start, Carbon::parse($month['month'] . '-01')), $asking, true)]));

        $catalogue = AutomationActivities::catalogue((int) optional(AdminLevel::current())->sort_order, $levelId);

        return view('admin.spending.automation', [
            'order' => $order,
            'course' => $course,
            'courses' => AutomationCourses::names($order),
            'time' => $minutes,
            'simple' => $simple,
            'exam' => AutomationCourses::hasExam($order) ? AutomationCourses::last($order, $course) : 0,
            'catalogue' => $catalogue,
            'all' => AutomationActivities::flat($catalogue),
            'classes' => $classes,
            'plans' => $plans,
            'firsts' => $firsts,
            // their years and their holidays, which decide the months of a plan
            'schools' => SchoolDomain::whereIn('id', $classes->pluck('sid')->push(session('selected_school'))->filter()->unique())->orderBy('school_name')->get(),
            'next' => now()->startOfMonth()->addMonth(),
            'activities' => AdminLevel::scope(Activity::query())->whereIn('type', ['high', 'low'])->orderBy('type')->orderBy('number')->get(),
            'charities' => DonationService::charities(),
            'basis' => SpendingForecast::basis(),
            'tooHigh' => optional(AdminLevel::current())->sort_order >= Level::INTERMEDIATE,
        ]);
    }

    /** Turns it on for a class, for every class of a grade ("grade:12") or for every class of the level. */
    public function store(Request $request)
    {
        $data = $request->validate([
            'cid' => ['required', 'regex:/^(level|grade:\d+|\d+)$/'],
            'plan' => ['required', 'integer', 'in:' . implode(',', array_keys(SpendingAutomation::PLANS))],
            'course' => ['nullable', 'in:' . implode(',', array_keys(AutomationCourses::names(self::order())))],
            'minutes' => ['nullable', 'integer', 'in:' . implode(',', array_keys(AutomationCourses::VISITS))],
            'first' => ['required', 'in:' . implode(',', array_keys($this->firsts()))],
        ]);
        $classes = $this->classes()->when($data['cid'] !== 'level', fn ($all) => str_starts_with((string) $data['cid'], 'grade:')
            ? $all->where('grade_id', (int) substr($data['cid'], 6)) : $all->where('id', (int) $data['cid']))->values();
        if ($classes->isEmpty()) {
            return back()->with('error', 'There are no classes to give this plan to.');
        }

        $minutes = (int) ($data['minutes'] ?? 30);
        foreach ($classes as $class) {
            $class->chosen = $this->firstDate($class, $data['first']);
            $class->first = SpendingAutomation::turnOn($class, (int) $data['plan'], $class->chosen, Auth::id(), $data['course'] ?? null, $minutes);
        }

        // a line for the classes with the same course and the same months, and another one for those that had holidays then
        $names = AutomationCourses::names(self::order());
        $rows = ClassSpendingMonth::whereIn('class_id', $classes->pluck('id'))->where('month', '>=', now()->format('Y-m'))->orderBy('month')->get()->groupBy('class_id');
        $done = $classes->groupBy(function ($class) use ($rows, $names, $data, $minutes) {
            $months = $rows[$class->id]->where('month', '>=', $class->first->format('Y-m'));

            return ': Plan ' . $data['plan'] . ' for ' . $minutes . ' minutes a month (' . $names[$months->first()->course] . '), from '
                . $class->first->format('F Y') . ' to ' . $months->last()->start()->format('F Y') . '.'
                . ($months->first()->applied_at ? ' Its activities are already on the board, until ' . SpendingAutomation::lastDay($class)->format('j F') . '.' : '');
        })->map(fn ($some, $text) => $this->names($some) . $text)->implode(' ');
        $moved = $classes->reject(fn ($class) => $class->first->isSameMonth($class->chosen))->groupBy(fn ($class) => $class->first->format('F Y'))
            ->map(fn ($some, $month) => $this->names($some) . ($some->count() === 1 ? ' has' : ' have') . ' holidays in ' . $some->first()->chosen->format('F') . ', so ' . ($some->count() === 1 ? 'it begins' : 'they begin') . ' in ' . $month . '.')->implode(' ');

        return $this->to($classes)->with('success', $done)->with('warning', $moved ?: null);
    }

    /** A class's months from this one on, as the admin has changed them: for it, or for its whole grade (Daniel, 2026-12-30). */
    public function update(Request $request, SchoolClass $class)
    {
        $class = $this->mine($class);
        $data = $request->validate([
            'for' => ['nullable', 'in:class,grade'],
            'months' => ['required', 'array'],
            'months.*.activity_id' => ['nullable', 'integer', 'exists:activities,id'],
            'months.*.spending4' => ['required', 'in:none,low,high'],
            'months.*.npo_id' => ['nullable', 'integer', 'exists:npos,id'],
            'months.*.others' => ['nullable', 'array'], // code => its place
            'months.*.others.*' => ['nullable', 'in:' . implode(',', AutomationActivities::places(max(AutomationCourses::VISITS)))],
        ]);

        $known = AutomationActivities::flat(AutomationActivities::catalogue((int) $class->grade->level->sort_order, (int) $class->grade->grade_level_id));
        $given = SpendingAutomation::given($class);
        $give = false;
        foreach (ClassSpendingMonth::where('class_id', $class->id)->where('month', '>=', now()->format('Y-m'))->get() as $row) {
            if (!($new = $data['months'][$row->month] ?? null) || $row->isHoliday()) {
                continue;
            }
            $row->fill(['activity_id' => $new['activity_id'] ?? null, 'spending4' => $new['spending4'], 'npo_id' => $new['npo_id'] ?? null]);
            // the form always sends the list, with an empty value when there is nothing in it - and in the order of the page, that isn't a change
            $others = array_key_exists('others', $new) ? array_intersect_key(array_filter((array) $new['others']), $known + (array) $row->others) : (array) $row->others;
            if (array_diff_assoc($others, (array) $row->others) || array_diff_assoc((array) $row->others, $others)) {
                $row->others = $others;
            }
            if ($row->isDirty()) {
                $give = $give || ($row->isNow() && $row->isDirty(['activity_id', 'npo_id', 'others']));
                $row->fill(['by_hand' => true])->save(); // new holidays don't share it out again
            }
        }
        if ($give) {
            SpendingAutomation::applyNow($class, $given);
        }

        $rows = $this->monthsOf($class, ClassSpendingMonth::with('activity', 'npo')->where('class_id', $class->id)->orderBy('month')->get())
            ->reject(fn ($row) => $row->isPast());
        $name = fn ($rows) => $rows->map(fn ($row) => $row->start()->format('F'))->implode(', ');
        $warnings = array_filter([
            ($over = $rows->filter(fn ($row) => $row->share > 1))->isNotEmpty()
                ? $name($over) . ': a student would spend more than the salary. Give a Low one instead of a High one.' : null,
            ($three = $rows->filter(fn ($row) => $row->activity_id && $row->npo_id && $row->spending4 !== 'none'))->isNotEmpty()
                ? $name($three) . ': the three in the same month. With ' . $three->first()->minutes . ' minutes a month, two leave time for the other activities.' : null,
        ]);

        $saved = $class->short_name . ': months saved.';
        if (($data['for'] ?? null) === 'grade' && ($others = $this->sisters($class))->isNotEmpty()) {
            $others->each(fn ($other) => SpendingAutomation::copy($class, $other, Auth::id()));
            // the sentence already says the grade
            $saved = $class->grade->name . ': months saved for ' . $others->concat([$class])->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)->pluck('name')->implode(', ') . '.';
        }

        return $this->to(collect([$class]))->with('success', $saved)->with('warning', implode(' ', $warnings) ?: null);
    }

    /** The same months for the other classes of its level. */
    public function copy(SchoolClass $class)
    {
        $class = $this->mine($class);
        $others = $this->classes()->where('id', '!=', $class->id)->values();
        if ($others->isEmpty()) {
            return back()->with('error', 'There are no other classes at this level.');
        }
        foreach ($others as $other) {
            SpendingAutomation::copy($class, $other, Auth::id());
        }

        return $this->to($others)->with('success', $this->names($others) . ' now ' . ($others->count() === 1 ? 'has' : 'have') . ' the same months as ' . $class->short_name . '.');
    }

    /** By hand again from next month on. */
    public function destroy(SchoolClass $class)
    {
        $class = $this->mine($class);
        SpendingAutomation::turnOff($class);

        return $this->to(collect())->with('success', $class->short_name . ': the automation is off from ' . now()->startOfMonth()->addMonth()->format('F')
            . ' on. Give its activities, Spending 4 and Monthly Donation in their own screens.');
    }

    // ────────────────────────────────────────────────────────────────

    /** The order of the level being worked on; with none chosen, the Rookie's. */
    private static function order(): int
    {
        return (int) optional(AdminLevel::current())->sort_order ?: Level::INTERMEDIATE - 1;
    }

    /** The classes of the level being worked on (Junior and Rookie), in the school being managed. */
    private function classes(): Collection
    {
        return SchoolClass::with('grade.level')->when(session('selected_school'), fn ($q, $sid) => $q->where('sid', $sid))
            ->when(AdminLevel::id(), fn ($q, $level) => $q->whereHas('grade', fn ($g) => $g->where('grade_level_id', $level)))
            ->get()->filter(fn ($class) => SpendingAutomation::covers($class))
            ->each(fn ($class) => $class->label = ClassLabel::make($class->grade->name, $class->name))
            ->sortBy('label', SORT_NATURAL | SORT_FLAG_CASE)->values();
    }

    /** The other classes of its grade. */
    private function sisters(SchoolClass $class): Collection
    {
        return $this->classes()->where('grade_id', $class->grade_id)->where('id', '!=', $class->id)->values();
    }

    private function mine(SchoolClass $class): SchoolClass
    {
        abort_unless(SpendingAutomation::covers($class) && (!session('selected_school') || (string) $class->sid === (string) session('selected_school')), 404);

        return $class;
    }

    /**
     * The months a plan can begin in: this one, also when it is ending (Daniel, 2026-12-26), the next ones - a class can
     * begin in the second semester -, and the next school year.
     */
    private function firsts(): array
    {
        $left = SpendingAutomation::daysLeft();
        $months = collect(range(0, self::FIRSTS - 1))->mapWithKeys(function ($i) use ($left) {
            $month = now()->startOfMonth()->addMonths($i);

            return [$month->format('Y-m') => $month->format('F Y') . ([' (now, ' . $left . ' ' . Str::plural('day', $left) . ' left)', ' (next month)'][$i] ?? '')];
        });

        return $months->all() + [self::NEXT_YEAR => 'The start of the next school year'];
    }

    /** One of firsts() for a class. */
    private function firstDate(SchoolClass $class, string $first): Carbon
    {
        return $first === self::NEXT_YEAR
            ? SchoolYear::startOfYear(SchoolYear::startMonth($class->grade, $class->sid), now())->addYear()
            : Carbon::parse($first . '-01')->startOfDay();
    }

    /**
     * What each of firsts() means for a class, in the words of the page: which months it gets and, this month, until when;
     * with the course that fits them (App\Services\SpendingAutomation::prospects).
     *
     * @return array<string, array{text: string, course: string, now: bool}>
     */
    private function begins(SchoolClass $class, array $firsts): array
    {
        $dates = array_combine($firsts, array_map(fn ($first) => $this->firstDate($class, $first), $firsts));
        $fine = (float) ActivityFineSetting::current()->amount;
        $names = AutomationCourses::names(self::order());

        return collect(SpendingAutomation::prospects($class, $dates))->map(function ($one, $key) use ($dates, $fine, $names) {
            $on = $one['months']->reject(fn ($month) => in_array($month->format('Y-m'), $one['off'], true))->values();
            if ($on->isEmpty()) {
                return ['text' => 'It has no class days: look at its holidays.', 'course' => $one['course'], 'now' => false];
            }
            $now = $one['first']->isCurrentMonth();
            $text = $one['first']->isSameMonth($dates[$key]) ? '' : $dates[$key]->format('F') . ' is holidays, so it begins in ' . $one['first']->format('F Y') . '. ';
            $text .= $on->count() === 1 ? 'One month, ' . $on[0]->format('F Y') . ', the last one of its school year.'
                : $on->count() . ' months, from ' . $on->first()->format('F' . ($on->first()->year === $on->last()->year ? '' : ' Y')) . ' to ' . $on->last()->format('F Y')
                    . ($one['off'] ? ' (' . collect($one['off'])->map(fn ($month) => Carbon::parse($month . '-01')->format('F'))->implode(' and ') . ', holidays)' : '') . '.';
            if ($one['course'] === AutomationCourses::HALF) {
                $text .= ' «' . $names[$one['course']] . '» is made for them.';
            }
            if ($now && $one['days']) {
                [$first, $last, $days] = $one['days'];
                $text .= ' ' . now()->format('F') . ' has ' . $days . ' ' . Str::plural('day', $days) . ' left: the class gets month 1 ' . ($first->isToday() ? 'today' : 'on ' . $first->format('j F'))
                    . ($days <= SpendingAutomation::VISIT_EVERY ? ', every visit at once' : '') . ($on->count() > 1 ? ', and month 2 on 1 ' . $on[1]->format('F') : '') . '.'
                    . ($fine > 0 ? ' A Required activity not done by ' . $last->format('j F') . ' costs the student the fine, Ƶ ' . number_format($fine, 0) . ' each.' : '');
            }

            return ['text' => $text, 'course' => $one['course'], 'now' => $now];
        })->all();
    }

    /**
     * A class's months with what the page says of each: what a student spends, the holidays in it, and whether they or
     * Autopilot leave it with nothing.
     */
    private function monthsOf(SchoolClass $class, Collection $rows): Collection
    {
        $next = $rows->reject(fn ($row) => $row->isPast())->values();
        [$days, $breaks] = $next->isEmpty() ? [[], collect()] : [
            SpendingAutomation::daysByMonth($class, $next->first()->start(), $next->last()->start()->endOfMonth()),
            SchoolCalendar::breaks($class, $class->sid, $next->first()->start(), $next->last()->start()->endOfMonth()),
        ];
        $start = SchoolYear::startMonth($class->grade, $class->sid);
        $yearOf = fn ($date) => SchoolYear::startOfYear($start, $date)->format('Y-m');
        // a donation runs to the end of its school year (DonationService)
        $running = Transfer::where('kind', DonationService::KIND)->where('status', 'scheduled')
            ->whereIn('user_id', User::where('role', 4)->where('grade', $class->id)->select('id'))->exists() ? [$yearOf(now())] : [];
        $automatic = array_sum(SpendingForecast::automatic($class));

        $basis = SpendingForecast::basis();

        $already = $running;
        // Zedville's referendums of this school year, when the class has them as an activity: its month => [Optional or Required, the question]
        $referendums = CityReferendums::plan($class)->filter(fn ($item) => $item['turn'] && in_array($item['state'], [Referendum::SOON, Referendum::OPEN, Referendum::CLOSED], true)
                && ReferendumActivity::as($class, $item['row']) !== 'none')
            ->mapWithKeys(fn ($item) => [($item['row'] ? ReferendumActivity::firstDay($item['row']) : $item['month'])->format('Y-m')
                => [ReferendumActivity::as($class, $item['row']), ReferendumCatalogue::text($item['key'], 'en')['q']]]);

        return $rows->each(function ($row) use (&$running, $already, $yearOf, $automatic, $basis, $referendums, $days, $breaks) {
            $row->referendum = $referendums->get($row->month);
            $row->year = $yearOf($row->start());
            $row->already_donating = in_array($row->year, $already, true); // whatever the plan says
            if ($row->npo_id) {
                $running[] = $row->year;
            }
            $row->share = SpendingForecast::estimate($basis, $automatic, $row->activity, $row->spending4, in_array($row->year, $running, true));
            $row->holiday = !$row->isPast() && ($days[$row->month][2] ?? 0) < SpendingAutomation::MIN_DAYS;
            $row->breaks = $row->isPast() ? collect() : $breaks->filter(fn ($break) => $break->name && $break->first->lte($row->start()->endOfMonth()) && $break->last->gte($row->start()))
                ->map(fn ($break) => $break->name . ' ' . SchoolCalendarController::days($break->first, $break->last))->values();
        });
    }

    /** The preview's months with their share: the donation runs from its first month on. */
    private function withShares(Collection $months, float $automatic): Collection
    {
        $donates = false;
        $basis = SpendingForecast::basis();

        return $months->map(function ($month) use (&$donates, $automatic, $basis) {
            $donates = $donates || $month['npo'];

            return $month + ['share' => SpendingForecast::estimate($basis, $automatic, $month['activity'], $month['spending4'], $donates)];
        });
    }

    private function names(Collection $classes): string
    {
        return $classes->pluck('short_name')->implode(', ');
    }

    /** Back to the page, on the class that was changed. */
    private function to(Collection $classes)
    {
        return redirect()->to(route('admin.spending.automation', array_filter(['level' => AdminLevel::id(), 'open' => optional($classes->first())->id]))
            . ($classes->isNotEmpty() ? '#class-' . $classes->first()->id : ''));
    }
}
