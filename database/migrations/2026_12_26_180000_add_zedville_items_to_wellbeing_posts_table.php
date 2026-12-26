<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * The Wellbeing Room has Zedville's own articles and videos (App\Support\Wellbeing). A row here is one that an
 * admin wrote - with the web page it comes from, and the language of the students who see it - or, with an "item"
 * ("article:sleep"), one of Zedville's that an admin took out (status = 0).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wellbeing_posts', function (Blueprint $table) {
            $table->string('item', 40)->nullable()->unique()->after('id');
            $table->string('language', 5)->nullable()->after('category');
            $table->string('link_url', 500)->nullable()->after('youtube_url');
        });
    }

    public function down(): void
    {
        DB::table('wellbeing_posts')->whereNotNull('item')->delete();
        Schema::table('wellbeing_posts', function (Blueprint $table) {
            $table->dropColumn(['item', 'language', 'link_url']);
        });
    }
};
