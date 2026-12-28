<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class FinheroPointService
{
    public function addPoints(
        int $studentId,
        string $sourceType,   // quiz | library | activity
        string $sourceKey,    // daily_quiz, module_id, activity_key
        int $points = 1,
        ?string $academicYear = null
    ): void {
        $now = now();
        $month = $now->month;
        $year = $now->year;

        // the student's school year (each school has its own first month: App\Support\SchoolYear)
        if (!$academicYear) {
            $academicYear = \App\Support\SchoolYear::labelFor($studentId, $month, $year);
        }
        // ✅ CHECK: already inserted today?
        $alreadyExists = DB::table('finhero_student_points')
            ->where('student_id', $studentId)
            ->where('source_type', $sourceType)
            ->where('source_key', $sourceKey)
            ->whereDate('earned_at', $now->toDateString())
            ->exists();

        if ($alreadyExists) {
            return; // ❌ stop duplicate
        }
        DB::table('finhero_student_points')->insert([
            'student_id'    => $studentId,
            'month'         => $month,
            'year'          => $year,
            'academic_year' => $academicYear,
            'source_type'   => $sourceType,
            'source_key'    => $sourceKey,
            'points_earned' => $points,
            'earned_at'     => $now,
            'created_at'    => $now,
            'updated_at'    => $now,
        ]);
    }
}