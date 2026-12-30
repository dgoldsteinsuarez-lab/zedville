<?php

namespace App\Support;

use App\Models\SchoolClass;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * A class as admins pick it and see it in the assignment lists: with its
 * grade, "Grade 9 · 9A" (Daniel, 2026-10-28: "put the grade together with
 * the class ... on the data and also when selecting the class"). Grade
 * names are the school's own ("Grade 8", "10 Spanish"), shown as they are.
 */
class ClassLabel
{
    public static function make(?string $grade, ?string $class): string
    {
        if ($class === null || $class === '') {
            return '';
        }

        return $grade ? $grade . ' · ' . $class : $class;
    }

    /**
     * The same in a sentence or where there is little room: the name alone when it already says its grade («9A»), and with the
     * grade when it doesn't: many schools call their classes just «A» and «B» («Grade 7 · A»).
     */
    public static function short(?string $grade, ?string $class): string
    {
        return preg_match('/\d/', (string) $class) ? $class : self::make($grade, $class);
    }

    /**
     * Grades, or classes by their grade, in the order people read them: «Grade 9» before «Grade 10», which the database, going
     * by letters, puts the other way round.
     */
    public static function inOrder(Collection $rows): Collection
    {
        return $rows->sortBy(fn ($row) => $row instanceof SchoolClass ? $row->full_name : $row->name, SORT_NATURAL | SORT_FLAG_CASE)->values();
    }

    /**
     * The classes of a school (every school's when $sid is empty, and then each says
     * its school; a Super Admin's, only theirs: App\Support\Reach), each with grade_name, label and short, in grade then class order -
     * for the Class pickers. On an activity screen of one level (App\Support\AdminLevel),
     * only that level's classes.
     */
    public static function classes($sid): Collection
    {
        $rows = Reach::keep(DB::table('classes as c'), 'c.sid')
            ->leftJoin('grades as g', 'g.id', '=', 'c.grade_id')
            ->leftJoin('school_domains as s', 's.id', '=', 'c.sid')
            ->when($sid, fn ($q) => $q->where('c.sid', $sid))
            ->when(AdminLevel::id(), fn ($q, $level) => $q->where('g.grade_level_id', $level))
            ->get(['c.*', 'g.name as grade_name', 's.school_name']);
        $several = !$sid && $rows->pluck('sid')->unique()->count() > 1;

        return $rows->each(function ($class) use ($several) {
                $school = $several && $class->school_name ? $class->school_name . ' · ' : '';
                $class->label = $school . self::make($class->grade_name, $class->name);
                $class->short = $school . self::short($class->grade_name, $class->name);
            })
            ->sortBy('label', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();
    }
}
