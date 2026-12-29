<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * What the «Broken windows» referendum cost each student once it closed (App\Services\BrokenWindows): the repairs of
     * the city or something broken at home. One row each, so that nobody pays twice. It says nothing of who voted what.
     */
    public function up(): void
    {
        Schema::create('vandalism_effects', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('referendum_id');
            $table->unsignedBigInteger('user_id')->index();
            $table->string('kind', 20); // 'repairs', or what was broken: App\Services\BrokenWindows::DAMAGE
            $table->decimal('amount', 10, 2);
            $table->unsignedBigInteger('emergency_id')->nullable(); // an Intermediate's: they choose how to pay it
            $table->timestamps();
            $table->unique(['referendum_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vandalism_effects');
    }
};
