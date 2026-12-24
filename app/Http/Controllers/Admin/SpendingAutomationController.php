<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\ClassSpendingMonth;
use App\Models\SchoolClass;
use App\Models\Transfer;
use App\Models\User;
use App\Services\AutomationActivities;
use App\Services\DonationService;
use App\Services\SpendingAutomation;
use App\Services\SpendingForecast;
use App\Support\AdminLevel;
use App\Support\ClassLabel;
use App\Support\Level;
use App\Support\SchoolYear;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

/**
 * Admin > Junior or Rookie > Automation (Daniel, 2026-12-22): the three plans of
 * the monthly spending, which class has which, and its months, that can be
 * changed one by one (App\Services\SpendingAutomation) - with the month's Library
 * module, FinHero tasks and the rest of its activities since 2026-12-24
 * (App\Services\AutomationActivities). Super Admin only.
 */
class SpendingAutomationController extends Controller
{
    /** The first month "at the start of the next school year", which each class may have on another date. */
    private const NEXT_YEAR = 'next-year';

    public function index()
    {
        $classes = $this->classes();
        $rows = ClassSpendingMonth::with('activity', 'npo')->whereIn('class_id', $classes->pluck('id'))->orderBy('month')->get()->groupBy('class_id');
        foreach ($classes as $class) {
            $class->months = $this->monthsOf($class, $rows->get($class->id, collect()));
            $class->automatic = array_sum(SpendingForecast::automatic($class));
            // the plan it is on, or the one that is about to begin
            $class->plan_now = optional($class->months->first(fn ($row) => !$row->isPast()))->plan;
        }

        // the three plans over a whole school year: of the school being managed, or of the classes' if they are all of one
        $sid = session('selected_school') ?: ($classes->pluck('sid')->unique()->count() === 1 ? $classes->first()->sid : null);
        [$start, $end] = [SchoolYear::startMonth(null, $sid), SchoolYear::endMonth(null, $sid)];
        $year = SchoolYear::startOfYear($start, now());
        $levelId = AdminLevel::id();
        $plans = collect(SpendingAutomation::PLANS)->map(fn ($plan, $number) => $this->withShares(
            SpendingAutomation::months($number, $year, $start, $end, $levelId), array_sum(SpendingForecast::automatic())));

        $catalogue = AutomationActivities::catalogue((int) optional(AdminLevel::current())->sort_order, $levelId);

        return view('admin.spending.automation', [
            'catalogue' => $catalogue,
            'all' => AutomationActivities::flat($catalogue),
            'classes' => $classes,
            'plans' => $plans,
            'firsts' => $this->firsts(),
            'activities' => AdminLevel::scope(Activity::query())->whereIn('type', ['high', 'low'])->orderBy('type')->orderBy('number')->get(),
            'charities' => DonationService::charities(),
            'basis' => SpendingForecast::basis(),
            'tooHigh' => optional(AdminLevel::current())->sort_order >= Level::INTERMEDIATE,
        ]);
    }

    /** Turns it on for a class, or for every class of the level. */
    public function store(Request $request)
    {
        $data = $request->validate([
            'cid' => ['required'],
            'plan' => ['required', 'integer', 'in:' . implode(',', array_keys(SpendingAutomation::PLANS))],
            'first' => ['required', 'in:' . implode(',', array_keys($this->firsts()))],
        ]);
        $classes = $this->classes()->when($data['cid'] !== 'level', fn ($all) => $all->where('id', (int) $data['cid']))->values();
        if ($classes->isEmpty()) {
            return back()->with('error', 'There are no classes to give this plan to.');
        }

        foreach ($classes as $class) {
            $first = $data['first'] === self::NEXT_YEAR
                ? SchoolYear::startOfYear(SchoolYear::startMonth($class->grade, $class->sid), now())->addYear()
                : Carbon::parse($data['first'] . '-01');
            SpendingAutomation::turnOn($class, (int) $data['plan'], $first, Auth::id());
        }

        return $this->to($classes)->with('success', $this->names($classes) . ': Plan ' . $data['plan'] . ' from '
            . ($data['first'] === self::NEXT_YEAR ? 'the next school year' : Carbon::parse($data['first'] . '-01')->format('F Y')) . '.');
    }

    /** A class's months from this one on, as the admin has changed them. */
    public function update(Request $request, SchoolClass $class)
    {
        $class = $this->mine($class);
        $data = $request->validate([
            'months' => ['required', 'array'],
            'months.*.activity_id' => ['nullable', 'integer', 'exists:activities,id'],
            'months.*.spending4' => ['required', 'in:none,low,high'],
            'months.*.npo_id' => ['nullable', 'integer', 'exists:npos,id'],
            'months.*.others' => ['nullable', 'array'], // code => required|optional
            'months.*.others.*' => ['nullable', 'in:required,optional'],
        ]);

        $known = AutomationActivities::flat(AutomationActivities::catalogue((int) $class->grade->level->sort_order, (int) $class->grade->grade_level_id));
        $given = SpendingAutomation::given($class);
        $give = false;
        foreach (ClassSpendingMonth::where('class_id', $class->id)->where('month', '>=', now()->format('Y-m'))->get() as $row) {
            if (!$new = $data['months'][$row->month] ?? null) {
                continue;
            }
            $row->fill(['activity_id' => $new['activity_id'] ?? null, 'spending4' => $new['spending4'], 'npo_id' => $new['npo_id'] ?? null]);
            // the form always sends the list, with an empty value when there is nothing in it
            if (array_key_exists('others', $new)) {
                $row->others = array_intersect_key(array_filter((array) $new['others']), $known + (array) $row->others);
            }
            $give = $give || ($row->isNow() && $row->isDirty(['activity_id', 'npo_id', 'others']));
            $row->save();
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
                ? $name($three) . ': the three in the same month. With 30 minutes a month, two leave time for the other activities.' : null,
        ]);

        return $this->to(collect([$class]))->with('success', $class->name . ': months saved.')->with('warning', implode(' ', $warnings) ?: null);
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

        return $this->to($others)->with('success', $this->names($others) . ' now ' . ($others->count() === 1 ? 'has' : 'have') . ' the same months as ' . $class->name . '.');
    }

    /** By hand again from next month on. */
    public function destroy(SchoolClass $class)
    {
        $class = $this->mine($class);
        SpendingAutomation::turnOff($class);

        return $this->to(collect())->with('success', $class->name . ': the automation is off from ' . now()->startOfMonth()->addMonth()->format('F')
            . ' on. Give its activities, Spending 4 and Monthly Donation in their own screens.');
    }

    // ────────────────────────────────────────────────────────────────

    /** The classes of the level being worked on (Junior and Rookie), in the school being managed. */
    private function classes(): Collection
    {
        return SchoolClass::with('grade.level')->when(session('selected_school'), fn ($q, $sid) => $q->where('sid', $sid))
            ->when(AdminLevel::id(), fn ($q, $level) => $q->whereHas('grade', fn ($g) => $g->where('grade_level_id', $level)))
            ->get()->filter(fn ($class) => SpendingAutomation::covers($class))
            ->each(fn ($class) => $class->label = ClassLabel::make($class->grade->name, $class->name))
            ->sortBy('label', SORT_NATURAL | SORT_FLAG_CASE)->values();
    }

    private function mine(SchoolClass $class): SchoolClass
    {
        abort_unless(SpendingAutomation::covers($class) && (!session('selected_school') || (string) $class->sid === (string) session('selected_school')), 404);

        return $class;
    }

    /** The months a plan can begin in: this one while there is time, the next one, the next school year. */
    private function firsts(): array
    {
        $next = now()->startOfMonth()->addMonth();
        $left = today()->diffInDays(now()->endOfMonth()->startOfDay()) + 1;

        return array_filter([
            $next->format('Y-m') => $next->format('F Y') . ' (next month)',
            now()->format('Y-m') => $left >= SpendingAutomation::MIN_LEFT ? now()->format('F Y') . ' (now, ' . $left . ' days left)' : null,
            self::NEXT_YEAR => 'The start of the next school year',
        ]);
    }

    /** A class's months with what the page says of each: what a student spends, and whether it is on Autopilot. */
    private function monthsOf(SchoolClass $class, Collection $rows): Collection
    {
        $start = SchoolYear::startMonth($class->grade, $class->sid);
        $yearOf = fn ($date) => SchoolYear::startOfYear($start, $date)->format('Y-m');
        // a donation runs to the end of its school year (DonationService)
        $running = Transfer::where('kind', DonationService::KIND)->where('status', 'scheduled')
            ->whereIn('user_id', User::where('role', 4)->where('grade', $class->id)->select('id'))->exists() ? [$yearOf(now())] : [];
        $automatic = array_sum(SpendingForecast::automatic($class));

        $basis = SpendingForecast::basis();

        $already = $running;

        return $rows->each(function ($row) use (&$running, $already, $yearOf, $automatic, $basis, $class) {
            $row->year = $yearOf($row->start());
            $row->already_donating = in_array($row->year, $already, true); // whatever the plan says
            if ($row->npo_id) {
                $running[] = $row->year;
            }
            $row->share = SpendingForecast::estimate($basis, $automatic, $row->activity, $row->spending4, in_array($row->year, $running, true));
            $row->holiday = !$row->isPast() && SpendingAutomation::onHoliday($class, $row->start());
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
        return $classes->pluck('name')->implode(', ');
    }

    /** Back to the page, on the class that was changed. */
    private function to(Collection $classes)
    {
        return redirect()->to(route('admin.spending.automation', array_filter(['level' => AdminLevel::id(), 'open' => optional($classes->first())->id]))
            . ($classes->isNotEmpty() ? '#class-' . $classes->first()->id : ''));
    }
}
