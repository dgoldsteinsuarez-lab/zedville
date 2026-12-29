<?php

namespace App\Support;

use App\Models\SchoolClass;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * What the Admin calendar shows (Daniel, 2026-11-10: "Apply the new calendar in
 * Admin as well"): the student calendar's month, week and day (option A,
 * App\Support\StudentCalendar) with the classes of the school being managed.
 * One row per class, as stored; the page puts an activity given to several
 * classes together. Each row has its first and last day (the calendar stores
 * the day after the last one), its name as the students read it, the screen
 * it comes from and its class's colour (App\Support\ClassColor). As the Admin
 * calendar always did, it leaves out what has ended.
 */
class AdminCalendar
{
    /** The prefixes of the activities other Admin screens put on the calendar (App\Support\CalendarTitle). */
    private const SOURCES = ['task-' => 'task', 'library-' => 'library', 'exam-' => 'exam', 'easy-' => 'easy',
        \App\Services\ReferendumActivity::PREFIX => 'referendum', 'game-' => 'learning', 'maths-' => 'learning', 'graphs-' => 'learning', 'talk-' => 'learning', 'city-' => 'learning', 'news-' => 'learning'];

    /**
     * @return array<int, array{id: int, title: string, stored: string, source: string, required: bool, start: string, last: string, class_id: ?int, class: ?string, color: string, description: string}>
     */
    public static function activities(): array
    {
        $query = DB::table('calendar_events')->whereNotNull('start')
            ->whereDate('end', '>=', Carbon::today())
            ->orderBy('start')->orderBy('id');
        if (session()->has('selected_school')) {
            $query->where('sid', session('selected_school'));
        }
        $names = DB::table('classes')->pluck('name', 'id');

        return $query->get()->map(function ($event) use ($names) {
            $start = Carbon::parse($event->start)->startOfDay();
            $end = $event->end ? Carbon::parse($event->end)->startOfDay() : null;
            $classId = is_numeric($event->classId) ? (int) $event->classId : null;

            return [
                'id' => (int) $event->id,
                'title' => CalendarTitle::forStudent($event->title),
                'stored' => (string) $event->title,
                'source' => self::source((string) $event->title),
                // what the calendar itself added: shown, but nobody completes it and it never counts
                'notice' => \App\Services\CalendarSync::isNotice($event),
                // a FinHero task or module set for a whole grade: a change here reaches all its classes
                'grade' => \App\Services\CalendarSync::wholeGrade($event),
                // "Require" too: an old Calendar > Add Activity saved that
                'required' => str_starts_with(strtolower((string) $event->position), 'requir'),
                'start' => $start->toDateString(),
                'last' => ($end && $end->gt($start) ? $end->subDay() : $start)->toDateString(),
                'class_id' => $classId,
                'class' => $classId ? ($names[$classId] ?? null) : null,
                'color' => ClassColor::hex($classId),
                'description' => (string) $event->description,
            ];
        })->values()->all();
    }

    /**
     * The classes to choose from: those of the school being managed, as Calendar > Add always listed them,
     * each with its level (the activity screens to assign from are the level's).
     */
    public static function classes(): array
    {
        $query = SchoolClass::select('classes.id', 'classes.name', 'grades.grade_level_id')
            ->leftJoin('grades', 'grades.id', '=', 'classes.grade_id');
        if (session()->has('selected_school')) {
            $query->where('classes.sid', session('selected_school'));
        }

        return $query->orderBy('classes.name')->get()
            ->map(fn ($class) => ['id' => (int) $class->id, 'name' => $class->name, 'color' => ClassColor::hex((int) $class->id),
                'level' => (int) $class->grade_level_id])
            ->all();
    }

    /** Where an activity comes from: Calendar > Add, or the Admin screen that puts it there. */
    private static function source(string $title): string
    {
        foreach (self::SOURCES as $prefix => $source) {
            if (str_starts_with($title, $prefix)) {
                return $source;
            }
        }

        return CalendarTitle::builtIn($title) ? 'screen' : 'calendar';
    }
}
