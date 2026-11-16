<?php

namespace App\Services;

use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\SchoolClass;
use App\Support\Level;

/**
 * Moving a school's grades up a year at the start of the new school year
 * (Daniel, 2026-11-15: "¿se puede hacer fácil el cambio?" - "pasar de curso
 * me parece bien"). Each grade keeps its classes, students and money and gets
 * next year's name and level: by default the number in its name plus one
 * ("Grade 9" becomes "Grade 10") and the next level, both changeable - the
 * Junior takes two school years. Grades are moved from the highest level down,
 * so "Grade 10" is free before "Grade 9" takes its name. A class that enters
 * the Intermediate starts it with the new school year (Intermediate setup is
 * cleared), so its unexpected expenses come in the right months.
 */
class GradePromotion
{
    /** @return array<int, array{grade: Grade, name: string, level_id: ?int}> next year's name and level for each grade, highest level first */
    public static function plan(string $sid): array
    {
        $levels = GradeLevel::orderBy('sort_order')->get()->values();

        return Grade::with(['level', 'classes'])->where('sid', $sid)->get()
            ->sortByDesc(fn (Grade $grade) => (int) optional($grade->level)->sort_order)
            ->map(function (Grade $grade) use ($levels) {
                $at = $levels->search(fn ($level) => (int) $level->id === (int) $grade->grade_level_id);
                $next = $at === false ? null : $levels->get($at + 1);

                return ['grade' => $grade, 'name' => self::nextName($grade->name), 'level_id' => $next ? (int) $next->id : null];
            })
            ->values()->all();
    }

    /** "Grade 9" -> "Grade 10", "3.º ESO B" -> "4.º ESO B": the last number in the name, plus one. */
    public static function nextName(string $name): string
    {
        return preg_replace_callback('/(\d+)(?!.*\d)/', fn ($m) => (string) ((int) $m[1] + 1), $name, 1);
    }

    /**
     * Applies next year's names and levels to the chosen grades, highest level first.
     *
     * @param array<int, array{name: string, level_id: int}> $changes by grade id
     * @return string[] what could not be done, to tell the admin
     */
    public static function apply(string $sid, array $changes): array
    {
        $problems = [];
        $intermediate = (int) GradeLevel::where('sort_order', Level::INTERMEDIATE)->value('id');

        foreach (self::plan($sid) as ['grade' => $grade]) {
            $change = $changes[$grade->id] ?? null;
            if (!$change) {
                continue;
            }
            $name = trim((string) $change['name']) ?: $grade->name;
            $levelId = (int) $change['level_id'] ?: (int) $grade->grade_level_id;

            // another grade of the school still has that name: keep this one's
            if ($name !== $grade->name && Grade::where('sid', $sid)->where('name', $name)->where('id', '!=', $grade->id)->exists()) {
                $problems[] = "\"{$grade->name}\" kept its name: another grade is already called \"{$name}\".";
                $name = $grade->name;
            }

            $entersIntermediate = $levelId === $intermediate && (int) $grade->grade_level_id !== $intermediate;
            $grade->update(['name' => $name, 'grade_level_id' => $levelId]);
            if ($entersIntermediate) {
                SchoolClass::where('grade_id', $grade->id)->update(['intermediate_started_on' => null]);
            }
        }

        return $problems;
    }
}
