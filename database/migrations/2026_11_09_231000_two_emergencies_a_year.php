<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Two unexpected expenses a school year instead of three (the lighter
 * Intermediate, Daniel 2026-11-09; App\Services\EmergencyService::MONTHS):
 * a level still on the old default months moves to the new ones.
 */
return new class extends Migration {
    public function up()
    {
        DB::table('emergency_settings')->where('months_a', '3,6,9')->update(['months_a' => '3,6']);
        DB::table('emergency_settings')->where('months_b', '5,7,9')->update(['months_b' => '5,8']);
    }

    public function down()
    {
        DB::table('emergency_settings')->where('months_a', '3,6')->update(['months_a' => '3,6,9']);
        DB::table('emergency_settings')->where('months_b', '5,8')->update(['months_b' => '5,7,9']);
    }
};
