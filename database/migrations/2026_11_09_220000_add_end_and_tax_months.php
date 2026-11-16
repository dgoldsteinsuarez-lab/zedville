<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * A school year's last month - the final exam's - and the month of the tax
 * return, "unos dos o tres meses antes de finalizar el curso escolar"
 * (Daniel, 2026-11-09; App\Support\SchoolYear): the school's for every Grade
 * there, a Grade's own when it differs.
 */
return new class extends Migration {
    public function up()
    {
        Schema::table('school_month_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('school_month_settings', 'end_month')) {
                $table->unsignedTinyInteger('end_month')->nullable()->after('start_month');
            }
        });
        Schema::table('grades', function (Blueprint $table) {
            if (!Schema::hasColumn('grades', 'end_month')) {
                $table->unsignedTinyInteger('end_month')->nullable()->after('start_month');
            }
            if (!Schema::hasColumn('grades', 'tax_month')) {
                $table->unsignedTinyInteger('tax_month')->nullable()->after('end_month');
            }
        });
    }

    public function down()
    {
        Schema::table('grades', function (Blueprint $table) {
            $table->dropColumn(['end_month', 'tax_month']);
        });
        Schema::table('school_month_settings', function (Blueprint $table) {
            $table->dropColumn('end_month');
        });
    }
};
