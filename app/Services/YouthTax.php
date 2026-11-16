<?php

namespace App\Services;

use App\Models\BankAccount;
use App\Models\Mailbox;
use App\Models\TaxReturn;
use App\Models\Transaction1;
use App\Models\User;
use App\Support\Hybrid;
use App\Support\Level;
use App\Support\LevelFeatures;
use App\Support\SchoolYear;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Zedville's youth tax, the Intermediate's (Daniel, 2026-11-09: "que se cobre
 * un impuesto muy pequeño, de impuesto joven, con una declaración automática,
 * sin que el alumno haga nada, con la explicación de los dos tipos de
 * impuestos"; App\Support\LevelFeatures 'youth_tax'):
 *  - on payday 2 % of the salary is withheld for the Tax Office, a line of its
 *    own after the salary (in Spain, 2 % is the least withheld from a contract
 *    of less than a year);
 *  - in the school's tax month (App\Support\SchoolYear: two months before the
 *    last, by default) the Tax Office does the return by itself: the youth tax
 *    is 1.5 % of the income of the months withheld, so the rest comes back into
 *    the current account, with its letter. Withholding is a payment in advance.
 * Spending 4's Intermediate plans went down by about the same (WantsPlanService::MID_TOTAL).
 */
class YouthTax
{
    /** Withheld on payday. */
    public const WITHHELD = 0.02;

    /** The youth tax itself, worked out by the return. */
    public const RATE = 0.015;

    public const CATEGORY = 'Tax';

    /** The current account's lines (lang/<locale>/transactions.php 'lines'). */
    public const LINE = 'Youth tax withheld';
    public const LINE_REFUND = 'Tax refund';

    public static function on(?User $user): bool
    {
        return $user && Level::saver($user) && LevelFeatures::on('youth_tax', $user);
    }

    public static function amount(float $salary): float
    {
        return round($salary * self::WITHHELD, 2);
    }

    /**
     * The month's withholding, right after its salary (BankController::creditMonthlySalary,
     * inside its transaction) - or, for a salary paid another way (a new citizen's first,
     * StatementGenerator), with the bills. Once a month.
     */
    public static function withhold(User $user, BankAccount $account, float $salary, Carbon $date): ?Transaction1
    {
        if (!self::on($user) || self::withheldIn($user->id, $date)) {
            return null;
        }

        return LedgerService::post($user->id, 'debit', self::CATEGORY, self::amount($salary), self::LINE, [
            'sid' => $account->sid,
            'bank_account_id' => $account->id,
            'transaction_date' => $date,
            'meta' => ['youth_tax' => true, 'salary' => round($salary, 2)],
        ]);
    }

    /** This month's salary without its withholding yet: withheld now. */
    public static function withholdDue(?User $user, ?Carbon $now = null): ?Transaction1
    {
        if (!self::on($user)) {
            return null;
        }
        $now ??= now();
        $salary = Transaction1::where('user_id', $user->id)->where('category', 'Income')->where('description', 'LIKE', 'Monthly Salary Credit%')
            ->whereYear('transaction_date', $now->year)->whereMonth('transaction_date', $now->month)->first();
        $account = BankAccount::where('student_id', $user->id)->first();
        if (!$salary || !$account || self::withheldIn($user->id, $now)) {
            return null;
        }

        return DB::transaction(function () use ($user, $account, $salary, $now) {
            BankAccount::whereKey($account->id)->lockForUpdate()->first();

            return self::withhold($user, $account, (float) $salary->amount, $now->copy()->max(Carbon::parse($salary->transaction_date)->addMinute()));
        });
    }

    public static function withheldIn(int $userId, Carbon $month): bool
    {
        return Transaction1::where('user_id', $userId)->where('description', self::LINE)
            ->whereYear('transaction_date', $month->year)->whereMonth('transaction_date', $month->month)->exists();
    }

    /** The withholdings no return has taken in yet. */
    public static function pending(int $userId): Collection
    {
        $last = TaxReturn::where('user_id', $userId)->max('filed_at');

        return Transaction1::where('user_id', $userId)->where('description', self::LINE)
            ->when($last, fn ($q) => $q->where('transaction_date', '>', $last))
            ->orderBy('transaction_date')->get();
    }

    /** What the return says: the income of the months withheld, what was withheld, the tax and the refund. */
    public static function figures(int $userId): array
    {
        $lines = self::pending($userId);
        $withheld = round((float) $lines->sum('amount'), 2);
        $income = round((float) $lines->sum(fn ($line) => (float) ($line->meta['salary'] ?? round($line->amount / self::WITHHELD, 2))), 2);
        $due = round($income * self::RATE, 2);

        return ['months' => $lines->count(), 'income' => $income, 'withheld' => $withheld, 'due' => $due, 'refund' => round(max(0, $withheld - $due), 2)];
    }

    /** The school year of $date for the student ("2026-2027"). */
    public static function schoolYear(User $user, Carbon $date): string
    {
        return SchoolYear::label(SchoolYear::startMonthFor($user), $date->month, $date->year);
    }

    /** The return of this school year, if it was done. */
    public static function filed(User $user, ?Carbon $now = null): ?TaxReturn
    {
        return TaxReturn::where('user_id', $user->id)->where('school_year', self::schoolYear($user, $now ?? now()))->first();
    }

    /**
     * In the school's tax month, the automatic return, once a school year: the
     * refund into the current account and the Tax Office's letter. From the
     * dashboard, the bank and the scheduler's daily loop.
     */
    public static function fileDue(?User $user, ?Carbon $now = null): ?TaxReturn
    {
        if (!self::on($user)) {
            return null;
        }
        $now ??= now();
        if ($now->month !== SchoolYear::taxMonthFor($user) || self::filed($user, $now)) {
            return null;
        }
        $account = BankAccount::where('student_id', $user->id)->first();
        $figures = self::figures($user->id);
        if (!$account || $figures['withheld'] <= 0) {
            return null;
        }
        $year = self::schoolYear($user, $now);

        return DB::transaction(function () use ($user, $account, $figures, $year, $now) {
            BankAccount::whereKey($account->id)->lockForUpdate()->first();
            if (TaxReturn::where('user_id', $user->id)->where('school_year', $year)->exists()) {
                return null;
            }
            $line = $figures['refund'] > 0
                ? LedgerService::post($user->id, 'credit', self::CATEGORY, $figures['refund'], self::LINE_REFUND, [
                    'sid' => $account->sid, 'bank_account_id' => $account->id, 'transaction_date' => $now,
                    'meta' => ['tax_return' => $year],
                ])
                : null;
            $return = TaxReturn::create($figures + [
                'user_id' => $user->id, 'sid' => $user->sid, 'school_year' => $year,
                'transaction_id' => $line?->id, 'filed_at' => $now,
            ]);

            $data = $figures + ['year' => $year];
            Mailbox::create([
                'student_id' => $user->id,
                'sid' => $user->sid,
                'subject' => 'Your tax return is done',
                'content' => Hybrid::without(fn () => view('mailbox_templates.tax-return', $data + ['user' => $user])->render()),
                'type' => 'primary',
                'template' => 'tax-return',
                'template_data' => $data,
                'read' => 0,
            ]);

            return $return;
        });
    }
}
