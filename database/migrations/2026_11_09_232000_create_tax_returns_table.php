<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * The Intermediate's automatic tax returns (App\Services\YouthTax; Daniel,
 * 2026-11-09: "un impuesto muy pequeño, de impuesto joven, con una
 * declaración automática, sin que el alumno haga nada"): one a school year,
 * in the school's tax month. And FinHero Task 18, the two kinds of taxes.
 */
return new class extends Migration {
    public function up()
    {
        if (!Schema::hasTable('tax_returns')) {
            Schema::create('tax_returns', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->index();
                $table->unsignedBigInteger('sid')->nullable();
                $table->string('school_year', 9);
                $table->decimal('income', 12, 2);
                $table->decimal('withheld', 12, 2);
                $table->decimal('due', 12, 2);
                $table->decimal('refund', 12, 2);
                $table->unsignedTinyInteger('months');
                $table->unsignedBigInteger('transaction_id')->nullable();
                $table->dateTime('filed_at');
                $table->timestamps();
                $table->unique(['user_id', 'school_year']);
            });
        }

        if (Schema::hasTable('finhero_activity_defaults') && !DB::table('finhero_activity_defaults')->where('activity_key', 'task_18')->exists()) {
            DB::table('finhero_activity_defaults')->insert([
                'activity_key' => 'task_18', 'activity_name' => 'Direct or indirect? Taxes', 'type' => 'task', 'max_points' => 3,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }

    public function down()
    {
        Schema::dropIfExists('tax_returns');
        DB::table('finhero_activity_defaults')->where('activity_key', 'task_18')->delete();
    }
};
