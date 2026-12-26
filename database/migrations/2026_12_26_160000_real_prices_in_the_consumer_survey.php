<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * The survey's school lunch and eating out at what they really cost (Daniel, 2026-12-25: "Is the consumer
 * profile accurate?"): a school lunch is about Ƶ 6 a day, not Ƶ 30 a month, and a meal out about Ƶ 11, not
 * Ƶ 5 every day of the month. The answers stay the same - "always from school", "twice a week" - with their
 * new price. What was already paid isn't touched.
 */
return new class extends Migration
{
    private const LUNCH = [22 => 45, 25 => 70, 27 => 95, 30 => 120];

    /** 2 times a week; 3 times a week or more */
    private const OUT = [65 => 95, 80 => 140, 95 => 140, 110 => 140, 125 => 140];

    public function up(): void
    {
        DB::table('consumer_surveys')->orderBy('id')->get(['id', 'lunch', 'restaurants', 'total_cost'])->each(function ($survey) {
            $lunch = self::LUNCH[(int) $survey->lunch] ?? (float) $survey->lunch;
            $out = self::OUT[(int) $survey->restaurants] ?? (float) $survey->restaurants;
            $more = $lunch - (float) $survey->lunch + $out - (float) $survey->restaurants;
            if ($more != 0) {
                DB::table('consumer_surveys')->where('id', $survey->id)
                    ->update(['lunch' => $lunch, 'restaurants' => $out, 'total_cost' => round((float) $survey->total_cost + $more, 2)]);
            }
        });
    }

    /** The old amounts of different answers are the same now, so there is no way back. */
    public function down(): void
    {
    }
};
