<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Investing from the Intermediate (Daniel, 2026-12-29: «Construye las inversiones»): what each student has bought, sold and
 * received in Zedville's market (App\Services\Investments), with real zeds or in the practice basket, and whether a school
 * wants it ("un módulo que cada escuela enciende"): yes, until it says no.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('investment_moves')) {
            Schema::create('investment_moves', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->boolean('practice')->default(false);
                $table->string('kind', 10);                       // buy, sell, dividend, prize, convert
                $table->string('place', 10)->nullable();          // App\Support\Market::PLACES; none for a prize
                $table->decimal('units', 18, 6)->default(0);
                $table->decimal('price', 14, 4)->nullable();
                $table->decimal('amount', 12, 2)->default(0);     // what they were worth: bought, sold or received
                $table->decimal('cost', 12, 2)->default(0);       // what had been paid for them
                $table->decimal('fee', 8, 2)->default(0);
                $table->string('pace', 8);                        // the student's market that day (Market::PACES) ...
                $table->smallInteger('period');                   // ... and its piece of news
                $table->string('account', 20)->nullable();        // where the money came from
                $table->dateTime('moved_at');
                $table->timestamps();
                $table->index(['user_id', 'practice', 'id']);
                $table->index(['kind', 'moved_at']);
            });
        }
        if (!Schema::hasColumn('school_domains', 'investments')) {
            Schema::table('school_domains', function (Blueprint $table) {
                $table->boolean('investments')->default(true);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('investment_moves');
        if (Schema::hasColumn('school_domains', 'investments')) {
            Schema::table('school_domains', function (Blueprint $table) {
                $table->dropColumn('investments');
            });
        }
    }
};
