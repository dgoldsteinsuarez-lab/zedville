<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The automation for 30, 45 or 60 minutes a month, and the Rookie's courses with more PISA (Daniel, 2026-12-25;
 * App\Support\AutomationCourses). What the classes have on already is the first year, for 30 minutes.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('class_spending_months', function (Blueprint $table) {
            $table->string('course', 8)->default('first')->after('plan');
            $table->unsignedSmallInteger('minutes')->default(30)->after('course');
        });
    }

    public function down(): void
    {
        Schema::table('class_spending_months', fn (Blueprint $table) => $table->dropColumn(['course', 'minutes']));
    }
};
