<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * MySQL gives the first time column of a table "on update current_timestamp" by itself. In these four it says when
 * something happened, so no later change of the row may move it: when a "See Zedville as" ended, its beginning became
 * its end (found 2026-12-26). The other three only get new rows, so nothing had moved in them.
 */
return new class extends Migration
{
    private const TIMES = [
        'impersonation_logs' => 'started_at',
        'participation_logs' => 'earned_at',
        'finhero_student_points' => 'earned_at',
        'login_practice_attempts' => 'completed_at',
    ];

    public function up(): void
    {
        foreach (self::TIMES as $table => $column) {
            DB::statement("ALTER TABLE `{$table}` MODIFY `{$column}` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP");
        }

        DB::table('impersonation_logs')->whereNotNull('ended_at')->whereNotNull('created_at')->update(['started_at' => DB::raw('created_at')]);
    }

    public function down(): void
    {
        // the columns stay as they are: moving times were never wanted
    }
};
