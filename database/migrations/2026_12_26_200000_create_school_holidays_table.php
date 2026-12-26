<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Daniel, 2026-12-26: «¿Dónde puedo poner las pausas por vacaciones? Esto debería reflejarse cuando hago automation. Si
 * empiezo con una escuela o grado a partir de febrero, solo el segundo semestre, ¿cómo podríamos hacerlo?».
 *
 * - school_holidays: the school's holidays, put once for all its classes (App\Services\SchoolCalendar).
 * - classes.first_month: "2027-02", the month a class begins in Zedville when it isn't its school year's first one.
 * - class_spending_months.number: which month of its plan it is (1, 2, 3...; null in the holidays), so that a month of
 *   holidays loses nothing; by_hand: an admin has changed it, so new holidays don't rewrite it.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_holidays', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('school_id')->index();
            $table->string('name', 80);
            $table->date('start_date');
            $table->date('end_date');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
        });

        Schema::table('classes', function (Blueprint $table) {
            $table->char('first_month', 7)->nullable()->after('grade_id');
        });

        Schema::table('class_spending_months', function (Blueprint $table) {
            $table->unsignedTinyInteger('number')->nullable()->after('plan');
            $table->boolean('by_hand')->default(false)->after('applied_at');
        });
        // the plans there are: their months in order
        foreach (DB::table('class_spending_months')->orderBy('month')->get(['id', 'class_id'])->groupBy('class_id') as $rows) {
            foreach ($rows->values() as $i => $row) {
                DB::table('class_spending_months')->where('id', $row->id)->update(['number' => $i + 1]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('class_spending_months', fn (Blueprint $table) => $table->dropColumn(['number', 'by_hand']));
        Schema::table('classes', fn (Blueprint $table) => $table->dropColumn('first_month'));
        Schema::dropIfExists('school_holidays');
    }
};
