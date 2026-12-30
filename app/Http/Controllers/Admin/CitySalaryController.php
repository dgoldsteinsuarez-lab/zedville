<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CitySalary;
use App\Services\SpendingForecast;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * City and shops > Monthly salary: what every student of every school is paid on the 6th (App\Models\CitySalary). Only the Owner's,
 * as it is the same for all of them (Daniel, 2026-12-30: «change the salary option»). It changes from a month on that nobody has
 * been paid yet, and next to the new one the page says what a student would spend of it: the bills and the prices don't change with it.
 */
class CitySalaryController extends Controller
{
    /** How many months ahead it can be planned. */
    private const AHEAD = 12;

    public function index(Request $request)
    {
        $compare = [
            'now' => $this->month(),
            'new' => is_numeric($request->amount) && $request->amount >= CitySalary::least() && $request->amount <= CitySalary::MOST
                ? CitySalary::supposing((float) $request->amount, fn () => $this->month()) : null,
        ];
        // while another salary is being written, only the table
        if ($request->ajax()) {
            return view('admin.salary.month', $compare);
        }

        return view('admin.salary.index', $compare + ['months' => $this->months(), 'steps' => CitySalary::steps()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'amount' => ['required', 'integer', 'min:' . CitySalary::least(), 'max:' . CitySalary::MOST, 'multiple_of:' . CitySalary::STEP],
            'from' => ['required', Rule::in(array_keys($this->months()))],
        ], [
            'amount.min' => 'The salary has to be at least Ƶ ' . number_format(CitySalary::least()) . ': with less, a student can\'t pay the bills, the Emergency Fund and the usual shopping.',
            'amount.max' => 'The salary can be Ƶ ' . number_format(CitySalary::MOST) . ' at most.',
            'amount.multiple_of' => 'Write it in steps of ' . CitySalary::STEP . ', so that its shares are whole zeds: 4,000, 4,050, 4,100…',
            'from.in' => 'That month has been paid already: choose a later one.',
        ]);
        $month = Carbon::createFromFormat('!Y-m', $data['from']);
        $name = $month->format('F Y');
        if (CitySalary::of($month) === (float) $data['amount']) {
            throw ValidationException::withMessages(['amount' => "The salary of $name is Ƶ " . number_format($data['amount']) . ' already.']);
        }
        $change = CitySalary::updateOrCreate(['from_month' => $month->toDateString()], ['amount' => $data['amount'], 'created_by' => $request->user()->id]);
        // the same as in the month before: that month has no change any more
        if (CitySalary::of($month->copy()->subMonthNoOverflow()) === (float) $data['amount']) {
            $change->delete();
        }

        return redirect()->route('admin.salary.index')->with('success', "From $name, every student is paid Ƶ " . number_format($data['amount']) . ' a month.');
    }

    /** Takes back a change that nobody has been paid yet. */
    public function destroy(CitySalary $salary)
    {
        if (!$salary->isPlanned()) {
            return back()->withErrors(['amount' => 'That salary has been paid already. Set another one from the next month on.']);
        }
        $salary->delete();

        return redirect()->route('admin.salary.index')->with('success', 'Taken back: from ' . $salary->from_month->format('F Y') . ', every student is paid Ƶ ' . number_format(CitySalary::of($salary->from_month)) . ' a month.');
    }

    /** The months it can change in: 'Y-m' => its name. */
    private function months(): array
    {
        return collect(range(0, self::AHEAD - 1))->map(fn ($i) => CitySalary::firstUnpaid()->addMonthsNoOverflow($i))
            ->mapWithKeys(fn ($month) => [$month->format('Y-m') => $month->format('F Y')])->all();
    }

    /**
     * What a student of the Junior or the Rookie who does everything pays in a month: always the least it can be (SpendingForecast).
     *
     * @return array{salary: float, rows: array<string, float>, total: float, share: float}
     */
    private function month(): array
    {
        $basis = SpendingForecast::basis();
        $automatic = SpendingForecast::automatic();
        $rows = ['bills' => $automatic['bills'], 'shopping' => $automatic['shopping'], 'fund' => $basis['fund'], 'donation' => $basis['donation'],
            'plan' => $basis['plans']['low'], 'activity' => SpendingForecast::budgets('low')[0]];

        return ['salary' => $basis['salary'], 'rows' => $rows, 'total' => array_sum($rows), 'share' => array_sum($rows) / $basis['salary']];
    }
}
