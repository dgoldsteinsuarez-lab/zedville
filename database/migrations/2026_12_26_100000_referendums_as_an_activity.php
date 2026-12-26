<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * A referendum is an activity of the class (Daniel, 2026-12-25: "¿Hay una forma de añadir una actividad que
 * sea el referéndum mismo?"): each class says whether it is Optional, Required or only a vote, and one of them
 * can be another way (`activity_as`: changed or taken off on the Admin calendar). After voting, the student
 * says what could happen with a Yes and with a No (`answers`: 1 for each found at once).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('classes', function (Blueprint $table) {
            $table->string('referendum_as', 10)->default('optional'); // App\Services\ReferendumActivity::OPTIONS
        });
        Schema::table('referendums', function (Blueprint $table) {
            $table->string('activity_as', 10)->nullable(); // null: as its class has them
        });
        Schema::table('referendum_votes', function (Blueprint $table) {
            $table->json('answers')->nullable();
            $table->timestamp('thought_at')->nullable();
        });
        // who voted before this had nothing else to do
        DB::table('referendum_votes')->update(['thought_at' => DB::raw('coalesce(created_at, now())')]);
    }

    public function down(): void
    {
        Schema::table('classes', fn (Blueprint $table) => $table->dropColumn('referendum_as'));
        Schema::table('referendums', fn (Blueprint $table) => $table->dropColumn('activity_as'));
        Schema::table('referendum_votes', fn (Blueprint $table) => $table->dropColumn(['answers', 'thought_at']));
    }
};
