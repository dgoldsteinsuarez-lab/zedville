<?php

namespace App\Services;

use App\Models\CitySalary;
use App\Models\Mailbox;
use App\Models\User;
use App\Support\Hybrid;
use Carbon\Carbon;

/**
 * The City Hall's letter when the salary changes (Admin > City and shops > Monthly salary; Daniel, 2026-12-30): on the first payday
 * with the new one, to whoever had the one before. Without it, a student would find another amount on the statement and nobody to
 * say why.
 */
class NewSalary
{
    /** $month: the one that has just been paid (BankController::creditMonthlySalary, once a month). */
    public static function announce(User $user, Carbon $month): void
    {
        $data = ['month' => $month->format('Y-m'), 'before' => CitySalary::of($month->copy()->subMonthNoOverflow()), 'after' => CitySalary::of($month)];
        if ($data['before'] === $data['after'] || !$user->isStudent()) {
            return;
        }

        Mailbox::create([
            'student_id' => $user->id,
            'sid' => $user->sid,
            'subject' => 'Your salary has changed',
            'content' => Hybrid::without(fn () => view('mailbox_templates.new-salary', $data + ['user' => $user])->render()),
            'type' => 'primary',
            'template' => 'new-salary',
            'template_data' => $data,
            'read' => 0,
        ]);
    }
}
