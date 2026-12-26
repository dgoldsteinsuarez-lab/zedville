<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The language and the level a tutor chooses for one student (Daniel, 2026-12-25: "el tutor puede elegir
 * entre qué idioma ponerle al alumno, igual con que si le pone nivel básico o nivel nativo"). Null = as the
 * class. App\Support\StudentLanguage puts them together with the class's and the student's own choice.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('tutor_language', 5)->nullable()->after('preferred_language');
            $table->string('tutor_language_level', 10)->nullable()->after('tutor_language'); // standard|beginner|hybrid
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['tutor_language', 'tutor_language_level']);
        });
    }
};
