<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The form a school fills in before it starts (Daniel, 2026-12-25: "cuando hable con escuelas, necesito que
 * rellenen un formulario, por ejemplo, con cuántos minutos al mes dispondrán, el idioma o si los alumnos pueden
 * cambiar de idioma, para cada clase"): App\Models\SchoolForm. No student's data is asked for.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_forms', function (Blueprint $table) {
            $table->id();
            $table->string('token', 40)->unique();      // the private link
            $table->string('name');                     // the school, as Daniel knows it
            $table->string('language', 5)->default('en');
            $table->json('answers')->nullable();
            $table->timestamp('sent_at')->nullable();   // the last time the school sent it
            $table->timestamp('closed_at')->nullable();
            $table->unsignedBigInteger('school_id')->nullable(); // the school made from it (school_domains)
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_forms');
    }
};
