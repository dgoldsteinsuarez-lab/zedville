<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Daniel, 2026-12-30: "at the beginning, I might have 2-5 schools at all, but later, I might have 100". Most of the tables came from
 * an old copy of the database without its indexes: to find the movements of one student the whole table was read, and with 100
 * schools (15,000 students, 600,000 movements) the page of the accounts took 5 seconds. Each table now has an index on what its rows
 * are looked for by. No data changes. The class of an activity of the calendar was kept as text, which an index can't help to
 * compare with a number: it is a number now, as in every other table.
 */
return new class extends Migration
{
    /** table => what its rows are looked for by: whose they are, or of which class or school */
    private const BY = [
        'users' => ['email', 'sid', 'grade'],
        'classes' => ['sid'],
        'calendar_events' => ['classId', 'sid'],
        'mba_position' => ['cid'],
        'finhero_activity_registry' => ['cid', 'grade_id'],
        'autopilot_periods' => ['class_id', 'grade_id'],
        'petitions' => ['class_id', 'sid'],
        'petition_signatures' => ['student_id'],
        'referendums' => ['sid'],
        'referendum_votes' => ['student_id'],
        'school_forms' => ['school_id'],
        'privacy_actions' => ['sid'],
        'login_questions' => ['sid'],
        'transactions1' => ['user_id', 'bank_account_id'],
        'transactions' => ['user_id'],
        'savings_transactions' => ['bank_account_id'],
        'bank_accounts' => ['sid'],
        'transfers' => ['user_id'],
        'pay_bills' => ['user_id'],
        'auto_debit_requests' => ['user_id'],
        'donations' => ['user_id'],
        'wants_plan_charges' => ['user_id'],
        'activity_completions' => ['student_id'],
        'mood_logs' => ['user_id'],
        'mailbox' => ['student_id'],
        'email_campaign_sends' => ['student_id'],
        'room_poster' => ['user_id'],
    ];

    public function up(): void
    {
        $class = collect(DB::select('show columns from calendar_events'))->firstWhere('Field', 'classId');
        if ($class && str_starts_with($class->Type, 'varchar')) {
            DB::table('calendar_events')->where('classId', '')->update(['classId' => null]);
            if (!DB::table('calendar_events')->whereNotNull('classId')->whereRaw("classId not regexp '^[0-9]+$'")->exists()) {
                DB::statement('alter table calendar_events modify classId bigint unsigned null');
            }
        }

        foreach ($this->each() as [$table, $column]) {
            if (!$this->indexed($table, $column)) {
                Schema::table($table, fn (Blueprint $t) => $t->index($column, $this->name($table, $column)));
            }
        }
    }

    public function down(): void
    {
        foreach ($this->each() as [$table, $column]) {
            if (collect(DB::select("show index from `{$table}`"))->contains('Key_name', $this->name($table, $column))) {
                Schema::table($table, fn (Blueprint $t) => $t->dropIndex($this->name($table, $column)));
            }
        }
    }

    /** @return array<int, array{0: string, 1: string}> the ones this database has */
    private function each(): array
    {
        return collect(self::BY)->flatMap(fn ($columns, $table) => collect($columns)->filter(fn ($column) => Schema::hasColumn($table, $column))->map(fn ($column) => [$table, $column]))->values()->all();
    }

    private function indexed(string $table, string $column): bool
    {
        return collect(DB::select("show index from `{$table}`"))->contains(fn ($one) => (int) $one->Seq_in_index === 1 && strcasecmp($one->Column_name, $column) === 0);
    }

    private function name(string $table, string $column): string
    {
        return strtolower("{$table}_{$column}_lookup");
    }
};
