<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * The poster room shows Zedville's own posters (App\Support\Posters), four new ones every month. A row here is
 * a picture an admin uploaded, or - with a poster_key - one of Zedville's that was taken down.
 *
 * The pictures uploaded until now only filled the frames ("1111", "2222"...): they are switched off, not deleted,
 * and Admin > Poster room can hang them again.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('room_poster', function (Blueprint $table) {
            $table->string('poster_key', 40)->nullable()->unique()->after('sid');
            $table->boolean('active')->default(true)->after('poster_image');
        });

        DB::table('room_poster')->update(['active' => false]);
    }

    public function down(): void
    {
        DB::table('room_poster')->whereNotNull('poster_key')->delete();
        Schema::table('room_poster', function (Blueprint $table) {
            $table->dropColumn(['poster_key', 'active']);
        });
    }
};
