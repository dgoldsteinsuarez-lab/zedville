<?php

namespace App\Services;

use App\Http\Controllers\Admin\EngagementActivityController;
use App\Models\EasyActivity;
use App\Support\CalendarTitle;
use App\Support\Learning;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Keeps the Admin calendar and the activity screens in step (Daniel,
 * 2026-11-15: "Soluciona lo del calendario, debe estar todo sincronizado").
 * Each screen writes its own row and the class's calendar event; this is the
 * way back. Changing an activity's days or whether it is required on the
 * calendar, or deleting it there, changes the screen's row too:
 *  - mba_position, one row per class and activity: the Match, the Emergency
 *    Fund, the Monthly Donation, the spending activities, Substitute goods and
 *    the easy activities (transfers, Money Factory, language);
 *  - finhero_activity_registry, FinHero tasks and Library modules, for one
 *    class or for a whole grade: a grade's change reaches all its classes;
 *  - referendums: its days and whether it is required, and deleting it only
 *    takes it off the calendar - the class still votes (ReferendumActivity).
 * The Holistonomy games, the maths lessons and the IB graphs have no row of
 * their own: their event is the whole assignment (LearningActivities).
 * The real exam keeps its own screen. What the calendar itself adds is a
 * notice: no student can complete it, so it is never required or optional (a
 * required one used to fine the whole class and cost everyone the badge).
 */
class CalendarSync
{
    /** The fixed titles the screens use, and their mba_position key. */
    public const MBA_TITLES = [
        'Needs, Wants & Savings Match' => 'mba',
        'Emergency Fund' => 'emeaccount',
        'Spending budget activity' => 'hba_position',
        'Low spending activity' => 'lba_position',
        DonationService::ACTIVITY => DonationService::KEY,
        EngagementActivityController::SUBSTITUTE_GOODS_TITLE => EngagementActivityController::SUBSTITUTE_GOODS,
    ];

    /** Titles another screen gives its events (CalendarTitle's prefixes); the games, the lessons and the visits, App\Support\Learning knows. */
    private const PREFIXED = '/^(task|library|exam|easy|referendum)-/';

    /** Whether the calendar itself added it: a notice, which nobody can complete. */
    public static function isNotice(object $event): bool
    {
        $title = (string) $event->title;

        return !CalendarTitle::builtIn($title) && !preg_match(self::PREFIXED, $title) && !Learning::is($title);
    }

    /**
     * Where an event's activity is kept: ['mba', its key, [its class]], ['finhero',
     * the registry row, the classes it covers] or ['referendum', it, []]; null for a
     * notice, a real exam or an activity its screen no longer has.
     */
    public static function source(object $event): ?array
    {
        $title = (string) $event->title;
        $classId = (int) $event->classId;
        if (!$classId) {
            return null;
        }

        if (ReferendumActivity::is($title)) {
            return ($referendum = ReferendumActivity::of($event)) ? ['referendum', $referendum, []] : null;
        }

        $key = self::MBA_TITLES[$title] ?? null;
        if (!$key && str_starts_with($title, EasyActivity::CALENDAR_PREFIX)) {
            $key = optional(EasyActivity::where('title', substr($title, strlen(EasyActivity::CALENDAR_PREFIX)))->first())->key();
        }
        if ($key) {
            return DB::table('mba_position')->where('activity_key', $key)->where('cid', $classId)->exists() ? ['mba', $key, [$classId]] : null;
        }

        foreach (['task', 'library'] as $type) {
            if (str_starts_with($title, $type . '-')) {
                $row = self::registryRow($type, substr($title, strlen($type) + 1), $classId);

                return $row ? ['finhero', $row, self::classesOf($row)] : null;
            }
        }

        return null;
    }

    /**
     * The calendar changed an event's days or whether it is required: the same
     * on its screen, and on the other classes' events when it is a whole
     * grade's. $start is its first day, $end the day after its last, as the
     * calendar keeps them.
     */
    public static function updated(object $event, string $position, Carbon $start, Carbon $end): void
    {
        if (!$source = self::source($event)) {
            return;
        }
        [$kind, $what, $classIds] = $source;
        if ($kind === 'referendum') {
            ReferendumActivity::changedOnCalendar($what, $event, $position, $start->copy()->startOfDay(), $end->copy()->startOfDay()->subDay());

            return;
        }
        $days = ['start_date' => $start->toDateString(), 'end_date' => $end->copy()->subDay()->toDateString(), 'updated_at' => now()];

        if ($kind === 'mba') {
            DB::table('mba_position')->where('activity_key', $what)->where('cid', $event->classId)
                ->update($days + ['required' => $position === 'required' ? 1 : 0, 'optional' => $position === 'optional' ? 1 : 0]);

            return;
        }

        DB::table('finhero_activity_registry')->where('id', $what->id)->update($days + ['position' => $position]);
        self::current((string) $event->title, $classIds)->where('id', '!=', $event->id)->update([
            'position' => $position,
            'start' => $start->copy()->startOfDay(),
            'end' => $end->copy()->startOfDay(),
            'updated_at' => now(),
        ]);
    }

    /** Deleting an event takes its activity off its screen too: for a whole grade's, from every class of it. */
    public static function deleted(object $event): void
    {
        if (!$source = self::source($event)) {
            return;
        }
        [$kind, $what, $classIds] = $source;

        if ($kind === 'referendum') {
            ReferendumActivity::takeOffCalendar($what);

            return;
        }
        if ($kind === 'mba') {
            DB::table('mba_position')->where('activity_key', $what)->where('cid', $event->classId)->delete();
        } else {
            DB::table('finhero_activity_registry')->where('id', $what->id)->delete();
        }
        self::current((string) $event->title, $classIds)->delete();
    }

    /** The classes a change of an event reaches: its own, or every class of the grade or the school it is set for. @return int[] */
    public static function reaches(object $event): array
    {
        [$kind, $what, $classIds] = self::source($event) ?? [null, null, []];

        return match (true) {
            $kind === 'referendum' => ReferendumActivity::classIds($what),
            $kind === 'finhero' => $classIds,
            default => (int) $event->classId ? [(int) $event->classId] : [],
        };
    }

    /** For the calendar: the grade an event's activity is set for as a whole, if it is ("the school", for a referendum of all of it). */
    public static function wholeGrade(object $event): ?string
    {
        $source = self::source($event);
        if ($source && $source[0] === 'referendum') {
            return $source[1]->class_id ? null : (DB::table('grades')->where('id', $source[1]->grade_id)->value('name') ?? 'the school');
        }
        if (!$source || $source[0] !== 'finhero' || $source[1]->cid) {
            return null;
        }

        return DB::table('grades')->where('id', $source[1]->grade_id)->value('name');
    }

    /** A task's or module's row for the class: its own, else its grade's (FinheroAdminController's scope). */
    private static function registryRow(string $type, string $name, int $classId): ?object
    {
        $gradeId = DB::table('classes')->where('id', $classId)->value('grade_id');
        $rows = DB::table('finhero_activity_registry')->where('type', $type)->where('activity_name', $name);

        return (clone $rows)->where('cid', $classId)->orderByDesc('id')->first()
            ?? ($gradeId ? (clone $rows)->whereNull('cid')->where('grade_id', $gradeId)->orderByDesc('id')->first() : null);
    }

    /** @return int[] its class, or every class of its grade */
    private static function classesOf(object $row): array
    {
        return $row->cid
            ? [(int) $row->cid]
            : DB::table('classes')->where('grade_id', $row->grade_id)->pluck('id')->map(fn ($id) => (int) $id)->all();
    }

    /** An activity's events for these classes that run this month or later: earlier months stay, as their history. */
    private static function current(string $title, array $classIds)
    {
        return DB::table('calendar_events')->where('title', $title)->whereIn('classId', $classIds)->where('end', '>', now()->startOfMonth());
    }
}
