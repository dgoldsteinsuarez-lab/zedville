<?php

namespace App\Support;

use App\Models\CurriculumAttempt;

/**
 * The FinHero point of the practice (Daniel, 2026-10-21: "if he has done more than 4, he already gets one point, and
 * thats it"): five different activities of a category with every answer right in the same month. It is about the
 * student alone - nobody is compared with anybody (Daniel, 2026-12-26: «es independiente para cada uno»), so the PISA
 * page shows them how far they are.
 */
class PerfectMonth
{
    public const GOAL = 5;

    /** How many different activities of a category the student has got all right this month; a real exam isn't practice. */
    public static function count(int $studentId, int $categoryId): int
    {
        return CurriculumAttempt::query()
            ->join('curriculum_items', 'curriculum_items.id', '=', 'curriculum_attempts.item_id')
            ->where('curriculum_attempts.student_id', $studentId)
            ->where('curriculum_items.category_id', $categoryId)
            ->where('curriculum_items.is_real_exam', false)
            ->where('curriculum_attempts.total_questions', '>', 0)
            ->whereColumn('curriculum_attempts.score', 'curriculum_attempts.total_questions')
            ->whereYear('curriculum_attempts.completed_at', now()->year)
            ->whereMonth('curriculum_attempts.completed_at', now()->month)
            ->distinct()
            ->count('curriculum_attempts.item_id');
    }
}
