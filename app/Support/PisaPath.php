<?php

namespace App\Support;

use App\Models\CurriculumAttempt;
use App\Models\CurriculumCategory;
use App\Models\CurriculumItem;
use App\Models\PisaProficiencyLevel;
use Illuminate\Support\Collection;

/**
 * The PISA practice as a path (Daniel, 2026-11-16: "make it more attractive, more friendly and bigger in
 * PISA ... without losing the practical aspect"): the switched-on activities in order - by PISA level, then
 * their own order - what a student has done in them, and what to do next.
 */
class PisaPath
{
    /** Every switched-on practice activity, with its number of questions, in order. */
    public static function activities(): Collection
    {
        $category = CurriculumCategory::where('is_pisa_practice', true)->first();
        if (!$category) {
            return collect();
        }
        $levelOrder = PisaProficiencyLevel::pluck('sort_order', 'id');

        return CurriculumItem::where('category_id', $category->id)->where('is_active', true)->where('is_real_exam', false)
            ->whereNotNull('pisa_proficiency_level_id')->withCount('questions')->get()
            ->sortBy(fn (CurriculumItem $item) => [(int) ($levelOrder[$item->pisa_proficiency_level_id] ?? 99), (int) $item->sort_order, $item->id])
            ->values();
    }

    /** item id => the student's best attempt at it (the highest score, then the latest). */
    public static function bestAttempts(int $studentId, Collection $items): Collection
    {
        return CurriculumAttempt::where('student_id', $studentId)->whereIn('item_id', $items->pluck('id'))
            ->orderByDesc('score')->orderByDesc('completed_at')->get()
            ->unique('item_id')->keyBy('item_id');
    }

    public static function perfect(?CurriculumAttempt $attempt): bool
    {
        return $attempt && $attempt->total_questions > 0 && $attempt->score >= $attempt->total_questions;
    }

    /** What to do next: the first activity not tried yet, else the first not perfect yet; null once all are perfect. */
    public static function suggestion(Collection $items, Collection $best): ?CurriculumItem
    {
        return $items->first(fn ($item) => !$best->has($item->id))
            ?? $items->first(fn ($item) => !self::perfect($best->get($item->id)));
    }

    /** The activity after this one on the path, or null after the last. */
    public static function after(CurriculumItem $item): ?CurriculumItem
    {
        $items = self::activities();
        $index = $items->search(fn ($other) => $other->id === $item->id);

        return $index === false ? null : $items->get($index + 1);
    }

    /** How many done and how many perfect, of a list of activities. */
    public static function progress(Collection $items, Collection $best): array
    {
        return [
            'total' => $items->count(),
            'done' => $items->filter(fn ($item) => $best->has($item->id))->count(),
            'perfect' => $items->filter(fn ($item) => self::perfect($best->get($item->id)))->count(),
        ];
    }

    /** About how long an activity takes: a minute and a half a question. */
    public static function minutes(int $questions): int
    {
        return max(2, (int) ceil($questions * 1.5));
    }

    /** A level's short mark: "<1" for Below Level 1, else its number. */
    public static function badge(PisaProficiencyLevel $level): string
    {
        return preg_match('/(\d+)$/', $level->name, $m) && !str_starts_with($level->name, 'Below') ? $m[1] : '<1';
    }
}
