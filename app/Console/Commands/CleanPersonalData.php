<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\PersonalData;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * What Zedville no longer needs goes away by itself, so that no school has to remember it. The privacy page promises
 * these same periods (lang/<language>/legal.php and self::KEEP): change them together.
 *
 *   php artisan privacy:clean            says what it would delete
 *   php artisan privacy:clean --write    deletes it (every night, App\Console\Kernel)
 */
class CleanPersonalData extends Command
{
    /** months an account waits without a single log-in; months of moods besides this one; days of addresses and logs */
    public const KEEP = ['student_months' => 12, 'mood_months' => 3, 'login_days' => 10, 'help_days' => 30, 'trace_years' => 3];

    protected $signature = 'privacy:clean {--write}';
    protected $description = 'Delete the personal data whose time is over (12 months without a log-in, old moods, old log-ins and logs)';

    public function handle(PersonalData $data): int
    {
        $year = now()->subMonths(self::KEEP['student_months']);
        $this->students($data, $year);

        $this->sweep('moods', DB::table('mood_logs')->where('created_at', '<', now()->startOfMonth()->subMonths(self::KEEP['mood_months'])));
        $this->sweep('log-ins older than a year', DB::table('user_login_sessions')->where('created_at', '<', $year));
        $this->sweep('addresses of the devices', DB::table('user_login_sessions')->where('created_at', '<', now()->subDays(self::KEEP['login_days']))
            ->where(fn ($q) => $q->whereNotNull('ip_address')->orWhereNotNull('user_agent')), ['ip_address' => null, 'user_agent' => null]);
        $this->sweep('forgotten passwords', DB::table('password_helps')->where('created_at', '<', now()->subDays(self::KEEP['help_days'])));
        $this->sweep('links for a new password', DB::table('password_resets')->where('created_at', '<', now()->subDay()));
        $this->sweep('times somebody looked as a student', DB::table('impersonation_logs')->where('started_at', '<', $year));
        // a school that filled in the form and never started
        $forms = DB::table('school_forms')->whereNull('school_id')->where('updated_at', '<', $year);
        $this->sweep('contracts of schools that never started', DB::table('school_contracts')->whereNull('school_id')->whereNull('ended_at')->whereIn('school_form_id', (clone $forms)->pluck('id')));
        $this->sweep('contracts that ended', DB::table('school_contracts')->where('ended_at', '<', now()->subYears(self::KEEP['trace_years'])));
        $this->sweep('forms of schools that never started', $forms);
        $this->sweep('traces of what was deleted or shown', DB::table('privacy_actions')->where('created_at', '<', now()->subYears(self::KEEP['trace_years'])));
        $this->logs();
        if ($this->option('write')) {
            DB::table('privacy_actions')->updateOrInsert(['action' => 'clean'], ['created_at' => now()]); // its last night, for the Super Admin's page
        }

        return self::SUCCESS;
    }

    private function students(PersonalData $data, $limit): void
    {
        $gone = User::where('role', 4)->where(fn ($q) => $q
            ->where(fn ($q) => $q->whereNotNull('loginTime')->where('loginTime', '<', $limit))
            ->orWhere(fn ($q) => $q->whereNull('loginTime')->where('created_at', '<', $limit)))->get();
        $this->line($gone->count() . ' students without a log-in for ' . self::KEEP['student_months'] . ' months' . $this->ending());
        if ($this->option('write')) {
            $gone->each(fn (User $student) => $data->delete($student, null, 'expired'));
        }
    }

    private function sweep(string $what, $query, ?array $change = null): void
    {
        if ($count = (clone $query)->count()) {
            $this->line("$count $what" . $this->ending());
        }
        if ($count && $this->option('write')) {
            $change ? $query->update($change) : $query->delete();
        }
    }

    /** The logs of errors can name somebody: ten days are enough to look into a problem. */
    private function logs(): void
    {
        foreach (glob(storage_path('logs/*.log')) as $file) {
            if (filemtime($file) < now()->subDays(self::KEEP['login_days'])->timestamp) {
                $this->line(basename($file) . $this->ending());
                $this->option('write') && @unlink($file);
            }
        }
    }

    private function ending(): string
    {
        return $this->option('write') ? ': deleted' : ': would be deleted (add --write)';
    }
}
