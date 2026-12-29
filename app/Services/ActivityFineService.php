<?php

namespace App\Services;

use App\Models\ActivityFine;
use App\Models\ActivityFineSetting;
use App\Models\EasyActivity;
use App\Models\SchoolClass;
use App\Models\User;
use App\Support\Missions;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * The fine for a Required activity not done in time (Daniel, 2026-11-03: "Put
 * the penalty for the students that did not do the activities in the
 * educational finance department" - 50 Ƶ for each one, the day after its
 * deadline).
 *
 * An activity is a Required event on the class calendar with a real deadline
 * (every admin screen saves the last day + 1, FullCalendar's exclusive end).
 * Academy exams aren't Education Finance Department activities: not fined.
 * A student is fined once per event, unless they:
 *  - did it (a completion pointing at the event; the Emergency Fund one is done
 *    once their fund is open - as for the Engagement badge);
 *  - have a tutor's extension still running (Extensions);
 *  - are on an approved Autopilot during the activity;
 *  - joined Zedville after the activity started: opened their bank account then
 *    (their user may be older - Daniel's Maxi, made in October, opened the
 *    account on 28 November and was fined for four activities of that month).
 * A month's Required missions are one choice (App\Support\Missions): one done is
 * enough, and none done is one fine, after the last day of the last one.
 * Only deadlines from the day fines started (activity_fine_settings) on, and at
 * most two months back: old deadlines are never fined.
 */
class ActivityFineService
{
    public const LOOKBACK_DAYS = 60;

    /** The text on the bank line; App\Support\TransactionText shows it in the student's language. */
    public const DESCRIPTION = 'Fine: activity not done - ';

    /**
     * Fine everyone who missed a deadline. $write false only says who would be
     * fined.
     *
     * @return Collection<int, array{student: User, event: object, amount: float}>
     */
    public function run(?Carbon $now = null, bool $write = true): Collection
    {
        $now ??= now();
        $setting = ActivityFineSetting::current();
        $fines = collect();
        if ($setting->amount <= 0) {
            return $fines;
        }

        foreach ($this->dueEvents($now, $setting) as $event) {
            foreach ($this->studentsToFine($event, $now) as $student) {
                $fines->push(['student' => $student, 'event' => $event, 'amount' => $setting->amount]);
                if ($write) {
                    $this->fine($student, $event, $setting->amount);
                }
            }
        }

        return $fines;
    }

    /**
     * Required activities whose deadline has passed, since fines started. Copies
     * of one activity on a class calendar (same title, deadline the same month -
     * saves before 2026-10-25 made some) are one activity, with the latest
     * deadline: `ids` holds them all.
     */
    private function dueEvents(Carbon $now, ActivityFineSetting $setting): Collection
    {
        $since = $setting->active_since->copy()->startOfDay()->max($now->copy()->subDays(self::LOOKBACK_DAYS));

        return DB::table('calendar_events')
            ->where('position', 'required')
            ->whereNotNull('classId')
            ->where('title', 'not like', 'exam-%')
            ->whereColumn('end', '>', 'start')
            ->where('end', '<=', $now)
            ->where('end', '>', $since)
            ->orderBy('end')
            ->orderBy('id')
            ->get()
            ->groupBy(fn ($event) => $event->classId . '|' . self::nameOf($event) . '|' . Missions::month($event))
            // a month's missions with those that aren't over yet or ended before $since
            ->map(fn (Collection $copies) => self::one(Missions::required($copies->first())
                ? Missions::of((int) $copies->first()->classId, Missions::month($copies->first())) : $copies))
            // the student can still do one of them
            ->filter(fn (object $event) => Carbon::parse($event->end)->lte($now))
            ->values();
    }

    /**
     * A class's events with each activity once: the copies of one are one, and so are a month's Required missions.
     * What the tutor sees of each student (StudentWork) is read the same way as the fine.
     */
    public static function once(Collection $events): Collection
    {
        return $events
            ->groupBy(fn ($event) => self::nameOf($event) . '|' . $event->position . (Missions::required($event) ? '|' . Missions::month($event) : ''))
            ->map(fn (Collection $copies) => self::one($copies))
            ->values();
    }

    /** What an event counts as: its own activity, or its month's mission. */
    private static function nameOf(object $event): string
    {
        return Missions::required($event) ? EasyActivity::MISSION : $event->title;
    }

    /**
     * Several events that count as one activity: the one with the latest
     * deadline, with the first start and every id (`ids`, and each one's start in
     * `starts`). Missions carry their month (`mission`), and the shared name when
     * there was a choice.
     */
    private static function one(Collection $copies): object
    {
        $event = clone $copies->sortBy('end')->last();
        $event->ids = $copies->pluck('id')->all();
        $event->starts = $copies->pluck('start', 'id')->all();
        $event->mission = Missions::required($event) ? Missions::month($event) : null;
        if ($event->mission) {
            $event->start = $copies->min('start');
            if ($copies->pluck('title')->unique()->count() > 1) {
                $event->title = EasyActivity::MISSION;
            }
        }

        return $event;
    }

    /** The class's students who missed it and aren't excused, not fined for it yet. */
    private function studentsToFine(object $event, Carbon $now): Collection
    {
        $start = Carbon::parse($event->start);
        $end = Carbon::parse($event->end);
        if (!SchoolCalendar::hadTime(SchoolClass::with('grade')->find($event->classId), $start, $end->copy()->subDay())) {
            return collect(); // it was open in the holidays
        }

        return User::where('role', 4)
            ->where('grade', $event->classId)
            ->where('created_at', '<=', $start->copy()->endOfDay())
            ->get()
            ->reject(fn (User $student) => ActivityFine::where('student_id', $student->id)->whereIn('calendar_event_id', $event->ids)
                // a mission assigned again keeps its event: last month's fine isn't this month's
                ->when($event->mission, fn ($q) => $q->where('run_end', '>', Carbon::parse($event->mission . '-01')))->exists())
            ->reject(fn (User $student) => $this->joinedAfter($student, $start))
            ->reject(fn (User $student) => $this->done($student, $event))
            ->reject(fn (User $student) => $this->extended($student, $event, $now))
            ->reject(fn (User $student) => $this->onAutopilot($student, $start, $end))
            ->values();
    }

    /**
     * The class's Required activities of this month - started, running or over -
     * the student hasn't done, each once however many copies the calendar has.
     * The Money Market waits for them (BankTransferService::moneyMarketLock).
     */
    public function pending(User $student, ?Carbon $now = null): Collection
    {
        $now ??= now();
        if (!$student->grade) {
            return collect();
        }

        return self::once(DB::table('calendar_events')
            ->where('position', 'required')
            ->where('classId', $student->grade)
            ->where('title', 'not like', 'exam-%')
            ->where('start', '<=', $now)
            ->where('end', '>', $now->copy()->startOfMonth())
            ->get())
            ->reject(fn (object $event) => $this->done($student, $event))
            ->values();
    }

    /**
     * What is done once and for all, whatever month it was: the Emergency Fund once it is open, the monthly donation once
     * its standing order is set up in the bank. The Dashboard's list asks it too.
     */
    public static function settled(User $student, ?string $title): bool
    {
        return match ($title) {
            'Emergency Fund' => DB::table('bank_accounts')->where('student_id', $student->id)->where('is_open_emergency_account', 1)->exists(),
            DonationService::ACTIVITY => (bool) DonationService::active($student->id),
            default => false,
        };
    }

    private function done(User $student, object $event): bool
    {
        if (self::settled($student, $event->title)) {
            return true;
        }
        if (array_intersect($event->ids, Finished::ids($student))) {
            return true;
        }

        if ($event->mission) {
            return in_array($event->mission, Missions::doneMonths((int) $student->id), true);
        }

        return DB::table('activity_completions')
            ->where('student_id', $student->id)
            ->whereIn('activity_id', $event->ids)
            ->exists();
    }

    /** Opened their bank account - the first thing a citizen does - after the activity's first day. */
    private function joinedAfter(User $student, Carbon $start): bool
    {
        $opened = DB::table('bank_accounts')->where('student_id', $student->id)->min('created_at');

        return $opened && Carbon::parse($opened)->gt($start->copy()->endOfDay());
    }

    /** A tutor's extension whose last day hasn't passed. */
    private function extended(User $student, object $event, Carbon $now): bool
    {
        $until = DB::table('assignment_extensions')
            ->whereIn('calendar_event_id', $event->ids)
            ->where('student_id', $student->id)
            ->max('extended_to');

        return $until && $now->lt(Carbon::parse($until)->addDay()->startOfDay());
    }

    /** An approved Autopilot during the activity (its first to its last day). */
    private function onAutopilot(User $student, Carbon $start, Carbon $end): bool
    {
        return DB::table('autopilot_periods')
            ->where('student_id', $student->id)
            ->where('status', 'active')
            ->whereDate('start_date', '<=', $end->copy()->subDay()->toDateString())
            ->whereDate('end_date', '>=', $start->toDateString())
            ->exists();
    }

    private function fine(User $student, object $event, float $amount): void
    {
        DB::transaction(function () use ($student, $event, $amount) {
            $line = LedgerService::post($student->id, 'debit', 'Fine', $amount, self::DESCRIPTION . $event->title, [
                'sid' => $student->sid,
                'bank_account_id' => DB::table('bank_accounts')->where('student_id', $student->id)->value('id'),
                'transaction_date' => now(),
                'is_penalty' => true,
                'floor_at_zero' => true,
                'meta' => ['calendar_event_id' => $event->id],
            ]);

            ActivityFine::create([
                'student_id' => $student->id,
                'calendar_event_id' => $event->id,
                'activity_title' => $event->title,
                'run_start' => $event->start,
                'run_end' => $event->end,
                'amount' => $line ? (float) $line->amount : 0,
                'transaction_id' => $line?->id,
            ]);
        });
    }
}
