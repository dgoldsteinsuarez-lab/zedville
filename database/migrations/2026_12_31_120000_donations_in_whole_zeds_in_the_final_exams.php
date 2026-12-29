<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** A donation is in whole zeds since 2026-12-29 (DonationService::range), so the final exam says 159 to 237, without cents. */
return new class extends Migration
{
    private const OLD = 'from Ƶ 158.10 to Ƶ 237.14 a month';
    private const NEW = 'from Ƶ 159 to Ƶ 237 a month';

    public function up(): void
    {
        $this->change(self::OLD, self::NEW);
    }

    public function down(): void
    {
        $this->change(self::NEW, self::OLD);
    }

    private function change(string $from, string $to): void
    {
        DB::table('curriculum_questions')->where('explanation', 'like', "%{$from}%")
            ->update(['explanation' => DB::raw('REPLACE(explanation, ' . DB::getPdo()->quote($from) . ', ' . DB::getPdo()->quote($to) . ')')]);
    }
};
