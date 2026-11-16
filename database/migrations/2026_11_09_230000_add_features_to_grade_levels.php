<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * What each level has switched on, when it differs from the default
 * (App\Support\LevelFeatures; Daniel, 2026-11-09: a lighter Intermediate -
 * "no quiero que el alumno entre en la vida real de forma tan pesada" - with
 * nothing deleted: every feature can be switched on again per level).
 */
return new class extends Migration {
    public function up()
    {
        Schema::table('grade_levels', function (Blueprint $table) {
            if (!Schema::hasColumn('grade_levels', 'features')) {
                $table->json('features')->nullable()->after('sort_order');
            }
        });
    }

    public function down()
    {
        Schema::table('grade_levels', function (Blueprint $table) {
            $table->dropColumn('features');
        });
    }
};
