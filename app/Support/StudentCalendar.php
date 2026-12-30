<?php

namespace App\Support;

use App\Models\User;
use App\Services\SchoolCalendar;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * What the student calendar shows (option A, Daniel 2026-11-04: "Make option A
 * for the calendar" - a month, a week and a day without scrolling and without
 * hours). Each activity of the class once - even if it was put on the
 * calendar twice - with its first and last day (the calendar stores the day
 * after the last one), whether it is Required, whether the student did it in
 * this run (a completion from its first day on, as the Dashboard counts it;
 * the Emergency Fund once the fund is open) and where it takes them. Of a
 * month's Required missions the student does one: until then they are one line,
 * "choose one", and once one is done the others leave (App\Support\Missions).
 */
class StudentCalendar
{
    /**
     * The days without class, a year back and a year ahead: the school's holidays, and the months between two school
     * years (App\Services\SchoolCalendar), those with only the word for holidays.
     *
     * @return array<int, array{name: string, start: string, last: string}>
     */
    public static function holidays(User $user): array
    {
        return self::breaks($user->gradeRelation, $user->sid);
    }

    /** The same for a school: its staff's calendar. */
    public static function breaks(\App\Models\SchoolClass|null $class, $schoolId): array
    {
        return SchoolCalendar::breaks($class, $schoolId, now()->subYear(), now()->addYear())
            ->map(fn ($break) => ['name' => $break->name ?? __('calendar.holidays'), 'start' => $break->first->toDateString(), 'last' => $break->last->toDateString()])->all();
    }

    /**
     * @return array<int, array{title: string, required: bool, start: string, last: string, done: bool, done_on: ?string, url: ?string}>
     */
    public static function activities(User $user): array
    {
        if (!$user->grade) {
            return [];
        }

        $finished = \App\Services\Finished::ids($user);
        $events = DB::table('calendar_events')->where('classId', $user->grade)->whereNotNull('start')
            ->orderBy('start')->orderBy('id')->get();
        $completions = DB::table('activity_completions')->where('student_id', $user->id)
            ->whereIn('activity_id', $events->pluck('id'))->get(['activity_id', 'completed_at']);
        $fundOpen = DB::table('bank_accounts')->where('student_id', $user->id)->where('is_open_emergency_account', 1)->exists();
        $donating = \App\Services\DonationService::active($user->id) !== null;
        $missionsDone = Missions::doneMonths((int) $user->id);
        $more = MoreTime::of((int) $user->id);

        return $events
            ->map(function ($event) {
                $start = Carbon::parse($event->start)->startOfDay();
                $end = $event->end ? Carbon::parse($event->end)->startOfDay() : null;

                return (object) ['event' => $event, 'start' => $start, 'last' => $end && $end->gt($start) ? $end->subDay() : $start->copy()];
            })
            ->groupBy(fn ($e) => $e->event->title . '|' . $e->last->toDateString())
            ->map(function ($copies) use ($completions, $fundOpen, $donating, $user, $missionsDone, $finished, $more) {
                $first = $copies->first();
                $ids = $copies->map(fn ($e) => (int) $e->event->id)->all();
                $doneAt = $completions
                    ->filter(fn ($c) => in_array((int) $c->activity_id, $ids, true) && Carbon::parse($c->completed_at)->gte($first->start->copy()->startOfMonth()))
                    ->min('completed_at');
                $mission = Missions::required($first->event) ? Missions::month($first->event) : null;
                if ($mission && !$doneAt && in_array($mission, $missionsDone, true)) {
                    return null;
                }

                return [
                    'title' => CalendarTitle::forStudent($first->event->title),
                    // "Require" too: an old Calendar > Add Activity saved that
                    'required' => str_starts_with(strtolower((string) $first->event->position), 'requir'),
                    'mission' => $doneAt ? null : $mission,
                    'start' => $first->start->toDateString(),
                    // later than the class's, if the tutor gave them more time
                    'last' => $more->last($first->event),
                    'done' => $doneAt !== null || array_intersect($ids, $finished) || ($first->event->title === 'Emergency Fund' && $fundOpen)
                        || ($first->event->title === \App\Services\DonationService::ACTIVITY && $donating),
                    'done_on' => $doneAt ? Carbon::parse($doneAt)->toDateString() : null,
                    'url' => CalendarLink::forStudent($first->event->title, $user),
                ];
            })
            ->filter()
            ->groupBy(fn ($activity, $key) => $activity['mission'] ? 'missions-' . $activity['mission'] : $key)
            ->map(fn ($same) => $same->count() === 1 ? $same->first() : [
                'title' => __('engagement.missions_choose'),
                'start' => $same->min('start'),
                'last' => $same->max('last'),
                'url' => Missions::url(),
            ] + $same->first())
            ->map(fn ($activity) => array_diff_key($activity, ['mission' => true]))
            ->values()
            ->all();
    }
}
