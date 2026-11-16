<?php

namespace App\Http\Controllers;

use App\Models\BankAccount;
use App\Models\Transaction1;
use App\Services\YouthTax;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

/**
 * The bank's Pay slip tab (Daniel, 2026-11-15: "nómina en el banco", for PISA's
 * gross and net pay): for a month with a salary, what was earned - the salary
 * and the school's salary bonuses (Admin > Salary bonuses) -, what was withheld
 * - the Intermediate's youth tax (App\Services\YouthTax) - and the net pay that
 * reached the current account. The share that goes on to the Emergency Fund is
 * the student's own saving, not a deduction, and the page says so.
 */
class PayslipController extends Controller
{
    public const SALARY = 'Monthly Salary Credit%';

    public function index(Request $request)
    {
        $user = auth()->user();
        $account = BankAccount::where('student_id', $user->id)->first();
        if (!$account) {
            return redirect()->route('bank.index');
        }

        $salaries = Transaction1::where('user_id', $user->id)->where('category', 'Income')
            ->where('description', 'like', self::SALARY)->orderByDesc('transaction_date')->get();
        $months = $salaries->map(fn ($t) => Carbon::parse($t->transaction_date)->startOfMonth())
            ->unique(fn ($m) => $m->format('Y-m'))->values();
        $month = $months->first(fn ($m) => $m->format('Y-m') === $request->query('month')) ?? $months->first();

        return view('bank.payslip', [
            'user' => $user,
            'account' => $account,
            'months' => $months,
            'month' => $month,
            'slip' => $month ? self::slip($user->id, $month) : null,
        ]);
    }

    /**
     * One month's pay slip: earnings, deductions, gross, net, the pay date and
     * what went on to the Emergency Fund afterwards.
     *
     * @return array{paid_on: Carbon, earnings: array, deductions: array, gross: float, withheld: float, net: float, fund: float}
     */
    public static function slip(int $userId, Carbon $month): array
    {
        $lines = Transaction1::where('user_id', $userId)
            ->whereBetween('transaction_date', [$month->copy()->startOfMonth(), $month->copy()->endOfMonth()])
            ->orderBy('transaction_date')->orderBy('id')->get();

        $salary = $lines->first(fn ($t) => $t->category === 'Income' && str_starts_with((string) $t->description, 'Monthly Salary Credit'));
        $earnings = collect([['label' => __('bank_ui.payslip.base'), 'amount' => (float) $salary->amount]])
            ->merge($lines->filter(fn ($t) => $t->category === 'Bonus' && isset($t->meta['salary_bonus_id']))
                ->map(fn ($t) => ['label' => __('bank_ui.payslip.bonus'), 'amount' => (float) $t->amount]))
            ->values();
        $deductions = $lines->filter(fn ($t) => $t->category === YouthTax::CATEGORY && $t->description === YouthTax::LINE)
            ->map(fn ($t) => ['label' => __('bank_ui.payslip.youth_tax', ['rate' => \App\Support\Money::percent(YouthTax::WITHHELD)]), 'amount' => (float) $t->amount])
            ->values();

        $gross = round(self::sum($earnings), 2);
        $withheld = round(self::sum($deductions), 2);

        return [
            'paid_on' => Carbon::parse($salary->transaction_date),
            'earnings' => $earnings->all(),
            'deductions' => $deductions->all(),
            'gross' => $gross,
            'withheld' => $withheld,
            'net' => round($gross - $withheld, 2),
            'fund' => round((float) $lines->where('category', 'Savings')->where('description', 'Auto Transfer to Emergency Fund')->sum('amount'), 2),
        ];
    }

    private static function sum(Collection $lines): float
    {
        return (float) $lines->sum('amount');
    }
}
