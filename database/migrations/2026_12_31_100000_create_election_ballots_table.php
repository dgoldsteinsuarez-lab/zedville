<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The ballot box of a class's practice election (App\Services\Elections). A secret vote (Daniel, 2026-12-29): only how
     * many each party has, never whose they are, and no dates, which would tell it.
     */
    public function up(): void
    {
        Schema::create('election_ballots', function (Blueprint $table) {
            $table->unsignedBigInteger('event_id'); // the class's calendar event
            $table->string('party', 20); // App\Support\Kiosk::PARTIES, or "blank"
            $table->unsignedInteger('votes')->default(0);
            $table->primary(['event_id', 'party']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('election_ballots');
    }
};
