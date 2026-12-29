<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Holidays for one grade or one class, not only for the whole school (App\Services\SchoolCalendar): neither is the whole
 * school. And a school year saved from a month to the same one, "December to December", is a whole year: it ends the
 * month before (Daniel, 2026-12-29: "why does it show a holiday between January and November, I didn't do that").
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('school_holidays', function (Blueprint $table) {
            $table->unsignedBigInteger('grade_id')->nullable()->after('school_id')->index();
            $table->unsignedBigInteger('class_id')->nullable()->after('grade_id')->index();
        });
        foreach (['school_month_settings', 'grades'] as $table) {
            DB::table($table)->whereNotNull('start_month')->whereColumn('end_month', 'start_month')
                ->update(['end_month' => DB::raw('CASE WHEN start_month = 1 THEN 12 ELSE start_month - 1 END')]);
        }
    }

    public function down(): void
    {
        Schema::table('school_holidays', fn (Blueprint $table) => $table->dropColumn(['grade_id', 'class_id']));
    }
};
