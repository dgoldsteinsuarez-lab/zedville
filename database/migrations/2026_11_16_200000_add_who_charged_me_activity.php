<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * The bank's built-in activity "Who charged me this?" (Daniel, 2026-11-16: "vale, haz las de Junior"): three wrong
 * charges on a statement (App\Services\MoneyFactory\WhoChargedMe). Made here like the Money Factory's built-in
 * activities; admins assign it from Engagement > Bank activities. For the Junior and the Rookie; an admin can change
 * the levels.
 */
return new class extends Migration {
    private const TYPE = 'bank_charges';
    private const TITLE = 'Who charged me this?';

    public function up()
    {
        if (DB::table('easy_activities')->where('type', self::TYPE)->exists()) {
            return;
        }
        $levels = DB::table('grade_levels')->whereIn('name', ['Junior', 'Rookie'])->orderBy('sort_order')->pluck('id')->map(fn ($id) => (int) $id)->all();
        DB::table('easy_activities')->insert([
            'type' => self::TYPE, 'title' => self::TITLE, 'levels' => $levels ? json_encode($levels) : null,
            'sid' => null, 'created_by' => null, 'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    public function down()
    {
        $ids = DB::table('easy_activities')->where('type', self::TYPE)->pluck('id');
        DB::table('mba_position')->whereIn('activity_key', $ids->map(fn ($id) => 'easy_' . $id))->delete();
        DB::table('calendar_events')->where('title', 'easy-' . self::TITLE)->delete();
        DB::table('easy_activities')->whereIn('id', $ids)->delete();
    }
};
