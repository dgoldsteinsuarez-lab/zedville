<?php

use App\Support\PisaRounds;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * The round (topic) of each PISA practice activity (App\Support\PisaRounds, Daniel, 2026-12-25), so that a class
 * can be given PISA by topics. The activities that are there get theirs by their title.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('curriculum_items', function (Blueprint $table) {
            $table->string('pisa_round', 20)->nullable()->index()->after('pisa_proficiency_level_id');
        });

        $practice = DB::table('curriculum_items as i')->join('curriculum_categories as c', 'c.id', '=', 'i.category_id')
            ->where('c.is_pisa_practice', true)->where('i.is_real_exam', false)->pluck('i.title', 'i.id');
        foreach ($practice as $id => $title) {
            if ($round = PisaRounds::ofTitle($title)) {
                DB::table('curriculum_items')->where('id', $id)->update(['pisa_round' => $round]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('curriculum_items', function (Blueprint $table) {
            $table->dropIndex(['pisa_round']);
            $table->dropColumn('pisa_round');
        });
    }
};
