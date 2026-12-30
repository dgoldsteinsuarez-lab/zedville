<?php

namespace App\Services;

use App\Models\AppNotification;
use App\Models\CalendarEvent;
use App\Models\Referendum;
use App\Models\ReferendumVote;
use App\Models\SchoolClass;
use App\Models\User;
use App\Support\ReferendumCatalogue;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * A referendum as an activity of the class (Daniel, 2026-12-25: "una actividad que sea el referéndum mismo ...
 * el alumno solo tiene que votar ... fácil para Junior y Rookie"; "puede votar durante todo el mes ... después
 * de votar, elija entre dos opciones, tanto para el sí y para el no, cuál podría ser la consecuencia").
 *
 * It is on the class's calendar while it can be voted on, Optional or Required as the class has it
 * (classes.referendum_as, Admin > City Hall > Referendums) or as it was changed on the Admin
 * calendar (referendums.activity_as), and it is done once the student has voted and said what could happen. It
 * follows the referendum: opened, moved, closed or taken out, its event goes along. It counts in the month it
 * ends in: one that opens in the last days of a month and stays open the next is the next month's activity, also
 * for who votes before.
 */
class ReferendumActivity
{
    /** Its calendar title: this and the question in English (App\Support\CalendarTitle). */
    public const PREFIX = 'referendum-';

    public const OPTIONS = ['optional' => 'Optional', 'required' => 'Required', 'none' => 'Only a vote'];

    /** How long it takes: the vote and what could happen (App\Services\AutomationActivities counts minutes). */
    public const MINUTES = 4;

    public static function is(?string $title): bool
    {
        return str_starts_with((string) $title, self::PREFIX);
    }

    public static function title(Referendum $referendum): string
    {
        return self::PREFIX . Str::limit((string) $referendum->question, 255 - strlen(self::PREFIX), '');
    }

    /** The question of an event, in the reader's language when it is one of Zedville's. */
    public static function question(string $title): string
    {
        $question = substr($title, strlen(self::PREFIX));
        $key = ReferendumCatalogue::keyOf($question);

        return $key ? ReferendumCatalogue::text($key)['q'] : $question;
    }

    /** How a class has them, or this one of them. */
    public static function as(?SchoolClass $class, ?Referendum $referendum = null): string
    {
        $as = (string) (optional($referendum)->activity_as ?? optional($class)->referendum_as);

        return isset(self::OPTIONS[$as]) ? $as : 'optional';
    }

    // ── Its place on the calendar ───────────────────────────────────

    /** The classes that vote on it. */
    private static function classes(Referendum $referendum): Collection
    {
        return SchoolClass::query()
            ->when($referendum->class_id, fn ($q) => $q->where('id', $referendum->class_id))
            ->when(!$referendum->class_id && $referendum->grade_id, fn ($q) => $q->where('grade_id', $referendum->grade_id))
            ->when(!$referendum->class_id && !$referendum->grade_id, fn ($q) => $q->where('sid', $referendum->sid))
            ->get();
    }

    /** @return int[] the classes that vote on it */
    public static function classIds(Referendum $referendum): array
    {
        return self::classes($referendum)->pluck('id')->map(fn ($id) => (int) $id)->all();
    }

    /** Its events: the ones with its title that end from its first day on (a question can come back years later). */
    public static function events(Referendum $referendum)
    {
        $from = $referendum->start_date ?? Carbon::parse($referendum->created_at ?? now());

        return CalendarEvent::where('title', self::title($referendum))->where('end', '>', $from->copy()->startOfDay())
            ->when($referendum->class_id, fn ($q) => $q->where('classId', $referendum->class_id))
            ->when(!$referendum->class_id, fn ($q) => $q->whereIn('classId', self::classes($referendum)->pluck('id')));
    }

    /** The referendum an event stands for: of its class, its Grade or its school - the last time it was asked. */
    public static function of(object $event): ?Referendum
    {
        $class = SchoolClass::find((int) $event->classId);
        if (!$class || !self::is($event->title)) {
            return null;
        }
        $question = substr((string) $event->title, strlen(self::PREFIX));

        return Referendum::where('sid', $class->sid)->where('status', '!=', 'skipped')
            ->whereRaw('left(question, ?) = ?', [mb_strlen($question), $question])
            ->where(fn ($q) => $q->where('class_id', $class->id)->orWhere(fn ($q) => $q->whereNull('class_id')
                ->where(fn ($q) => $q->whereNull('grade_id')->orWhere('grade_id', $class->grade_id))))
            ->orderByRaw('class_id is null')->orderByDesc('id')->first();
    }

    /** Its first day on the calendar: it counts in the month it ends in. */
    public static function firstDay(Referendum $referendum): Carbon
    {
        $end = $referendum->end_date->copy()->startOfDay();

        return ($referendum->start_date ?? today())->copy()->startOfDay()->max($end->copy()->startOfMonth())->min($end);
    }

    /** Puts it on its classes' calendars as it is today, or takes it off. */
    public static function sync(Referendum $referendum): void
    {
        if ($referendum->state() === Referendum::SKIPPED || !$referendum->end_date) {
            self::remove($referendum);

            return;
        }
        [$first, $end] = [self::firstDay($referendum), $referendum->end_date->copy()->startOfDay()];
        foreach (self::classes($referendum) as $class) {
            $events = self::events($referendum)->where('classId', $class->id);
            if (($as = self::as($class, $referendum)) === 'none') {
                self::drop($events);
                continue;
            }
            // closed by hand before its last day: nobody is fined for the days they didn't have
            $early = $referendum->status === 'closed';
            $values = ['start' => $first, 'end' => $end->copy()->addDay(), 'position' => $early ? 'optional' : $as, 'sid' => $class->sid];
            $event = $events->orderBy('id')->first();
            if ($event) {
                $event->update($values);
            } elseif ($referendum->state() !== Referendum::CLOSED) {
                CalendarEvent::create($values + ['title' => self::title($referendum), 'classId' => $class->id,
                    'description' => 'Vote, and say what could happen with a Yes and with a No.', 'backgroundColor' => '#1D4ED8', 'borderColor' => '#1D4ED8']);
            }
        }
    }

    /** The open ones that aren't on the calendar yet: once a day, for those that were open before this existed. */
    public static function syncOpen(): void
    {
        Referendum::openNow()->get()->each(fn (Referendum $referendum) => self::sync($referendum));
    }

    /** The class has them another way from now on, the open one too. What already ended stays as it was. */
    public static function change(SchoolClass $class, string $as): void
    {
        $class->referendum_as = $as;
        $class->save();
        Referendum::where('sid', $class->sid)->where(fn ($q) => $q->where('class_id', $class->id)
            ->orWhere(fn ($q) => $q->whereNull('class_id')->where(fn ($q) => $q->whereNull('grade_id')->orWhere('grade_id', $class->grade_id))))
            ->where('status', 'open')->where('end_date', '>=', today()->toDateString())->get()
            ->each(function (Referendum $referendum) use ($class) {
                if ($referendum->class_id === $class->id) {
                    $referendum->update(['activity_as' => null]); // whatever was changed on the calendar before
                }
                self::sync($referendum);
            });
    }

    /** Its event was changed on the Admin calendar (App\Services\CalendarSync): this one only, in every class that votes on it. */
    public static function changedOnCalendar(Referendum $referendum, object $event, string $as, Carbon $start, Carbon $last): void
    {
        $values = ['activity_as' => $as];
        if (!$start->isSameDay(self::firstDay($referendum))) {
            $values['start_date'] = $start->toDateString();
        }
        if (!$last->isSameDay($referendum->end_date)) {
            $values += ['end_date' => $last->toDateString(), 'status' => 'open']; // a new last day opens it again
        }
        $events = self::events($referendum)->pluck('id')->push($event->id); // found by its days, which change now
        $referendum->update($values);
        CalendarEvent::whereIn('id', $events)->update(['start' => self::firstDay($referendum), 'end' => $last->copy()->addDay()]);
        self::moved($referendum);
    }

    /** Its days changed: its events with them, and no result while it is open again. */
    public static function moved(Referendum $referendum): void
    {
        self::sync($referendum);
        if ($referendum->state() !== Referendum::CLOSED) {
            ReferendumResult::takeBack($referendum);
        }
    }

    /** Taken off the Admin calendar: the class can still vote. */
    public static function takeOffCalendar(Referendum $referendum): void
    {
        $referendum->update(['activity_as' => 'none']);
        self::sync($referendum);
    }

    /** Its events, and the notices that announced them: the bell would send the student to look for it. */
    private static function drop($events): void
    {
        $ids = $events->pluck('id');
        AppNotification::where('source_type', (new CalendarEvent)->getMorphClass())->whereIn('source_id', $ids)->delete();
        CalendarEvent::whereIn('id', $ids)->delete();
    }

    /** Off the calendars, and its completions with it. */
    public static function remove(Referendum $referendum): void
    {
        self::drop(self::events($referendum));
        DB::table('activity_completions')->where('activity_type', self::key($referendum))->delete();
    }

    // ── Doing it ────────────────────────────────────────────────────

    private static function key(Referendum $referendum): string
    {
        return 'referendum_' . $referendum->id;
    }

    /** Whether there is something to say after voting: Zedville's have two options for each consequence. */
    public static function thinks(Referendum $referendum): bool
    {
        return $referendum->isZedvilles();
    }

    /** The student has voted and has nothing left to say: done, once, in the month of its activity. */
    public static function done(User $student, Referendum $referendum): void
    {
        $event = self::events($referendum)->where('classId', $student->grade)->orderByDesc('id')->first();
        if (!$event || DB::table('activity_completions')->where('student_id', $student->id)->where('activity_type', self::key($referendum))->exists()) {
            return;
        }
        DB::table('activity_completions')->insert([
            'student_id' => $student->id,
            'activity_id' => $event->id,
            'activity_type' => self::key($referendum),
            'completed_at' => now()->max(Carbon::parse($event->start)),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /** What waits for the student: an open referendum not voted on, or voted on without saying what could happen. */
    public static function waiting(User $student): ?Referendum
    {
        return Referendum::visibleToStudent($student)->openNow()
            ->whereDoesntHave('votes', fn ($q) => $q->where('student_id', $student->id)->whereNotNull('thought_at'))
            ->orderByDesc('id')->first();
    }

    /**
     * What waits for the student as an activity, for the Education board: its question, whether it is
     * 'required' or 'optional', its last day and where it is done. Null when the class only votes.
     */
    public static function board(User $student): ?object
    {
        $referendum = self::waiting($student);
        $event = $referendum ? self::events($referendum)->where('classId', $student->grade)->orderByDesc('id')->first() : null;

        return $event ? (object) ['question' => $referendum->title(), 'position' => $event->position, 'until' => $referendum->end_date, 'url' => self::url($referendum, $student)] : null;
    }

    /** Where the student goes on with it: the ballot, or what could happen once the vote is in the box. */
    public static function url(Referendum $referendum, User $student): string
    {
        $voted = ReferendumVote::where('referendum_id', $referendum->id)->where('student_id', $student->id)->exists();

        return route('education.civic-chamber', $voted ? ['read' => $referendum->id] : []);
    }
}
