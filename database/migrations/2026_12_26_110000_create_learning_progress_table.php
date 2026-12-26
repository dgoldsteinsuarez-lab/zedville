<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * What each student has done of the Holistonomy games, the maths lessons and the IB course's graphs (Daniel,
 * 2026-12-25): one row per student and activity, with its pieces - a row of dominoes, a product, an exercise, a
 * graph - and when each was done (App\Services\LearningActivities).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('learning_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->string('activity', 40); // App\Support\Learning
            $table->json('pieces')->nullable(); // piece => [when it was last done, right at the first try]
            $table->timestamp('completed_at')->nullable(); // the first time
            $table->timestamps();
            $table->unique(['student_id', 'activity']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('learning_progress');
    }
};
