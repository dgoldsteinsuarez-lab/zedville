<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Zedville puts its own referendums (Daniel, 2026-12-24; App\Services\CityReferendums): `key` is the question
 * in App\Support\ReferendumCatalogue, and nobody is its author. A tutor's own can say what would happen with a
 * Yes and with a No, for students to read after voting. A status more, 'skipped': taken out by the tutor.
 */
return new class extends Migration
{
    public function up()
    {
        Schema::table('referendums', function (Blueprint $table) {
            $table->string('key', 40)->nullable()->after('id');
            $table->text('yes_text')->nullable()->after('description');
            $table->text('no_text')->nullable()->after('yes_text');
            // two students opening the page at once don't open it twice
            $table->unique(['class_id', 'key', 'start_date'], 'referendums_once');
        });
        DB::statement("ALTER TABLE referendums MODIFY created_by BIGINT UNSIGNED NULL, MODIFY status VARCHAR(20) NOT NULL DEFAULT 'open'");
    }

    public function down()
    {
        DB::table('referendums')->whereNotNull('key')->delete();
        Schema::table('referendums', function (Blueprint $table) {
            $table->dropUnique('referendums_once');
            $table->dropColumn(['key', 'yes_text', 'no_text']);
        });
    }
};
