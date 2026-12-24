<?php

use App\Models\ClassSpendingMonth;
use App\Services\AutomationActivities;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The automation also gives each month's Library module, FinHero tasks, Match and
 * missions (App\Services\AutomationActivities; Daniel, 2026-12-23). A class that
 * already has the automation on gets them from next month on: this month's
 * activities were given by hand.
 */
return new class extends Migration {
    public function up()
    {
        if (!Schema::hasColumn('class_spending_months', 'others')) {
            Schema::table('class_spending_months', fn (Blueprint $table) => $table->json('others')->nullable()->after('npo_id'));
        }

        foreach (ClassSpendingMonth::with('schoolClass.grade.level')->orderBy('month')->get()->groupBy('class_id') as $rows) {
            $level = (int) optional(optional(optional($rows->first()->schoolClass)->grade)->level)->sort_order;
            foreach ($rows->values() as $i => $row) {
                if ($row->others === null && $row->month > now()->format('Y-m')) {
                    $row->update(['others' => AutomationActivities::ids(AutomationActivities::month($level, $i + 1))]);
                }
            }
        }
    }

    public function down()
    {
        if (Schema::hasColumn('class_spending_months', 'others')) {
            Schema::table('class_spending_months', fn (Blueprint $table) => $table->dropColumn('others'));
        }
    }
};
