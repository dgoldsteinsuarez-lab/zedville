<?php

namespace App\Services;

use App\Models\CalendarEvent;
use App\Models\ConsumerSurvey;
use App\Models\LearningProgress;
use App\Models\User;
use App\Support\Kiosk;
use App\Support\Money;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * The elections of Zedland, in a class's second year (Daniel, 2026-12-29: «Habrá una votación, al segundo año,
 * crea una campaña que promueva cada ideología»): the activity "news-election", given to a class like any other. The
 * campaign, a pay slip with each party, a short debate and a vote, with the same space for both parties.
 *
 * The vote is secret for everybody, the tutor too: Zedville keeps that a student has voted (a piece of the activity, so
 * that nobody votes twice) and, apart, how many votes each party has. The class's result comes out when the days
 * are over, with five votes or more, and changes nothing in the city.
 */
class Elections
{
    public const KEY = 'news-election';

    /** What one can vote: a party or a blank vote. */
    public const VOTES = ['opportunity', 'solidarity', 'blank'];

    /** With fewer votes the result would tell what somebody voted. */
    public const ENOUGH = 5;

    /** The tax on a salary, before the other things: with one party the same rate for everybody; with the other, by what one earns. */
    private const TAX = ['opportunity' => [[PHP_INT_MAX, .18]], 'solidarity' => [[1500, .10], [5000, .26], [PHP_INT_MAX, .38]]];

    /** A month's bus and doctor, and what a broken leg costs. */
    private const SERVICES = ['opportunity' => 135, 'solidarity' => 25];
    private const LEG = ['opportunity' => 300, 'solidarity' => 0];

    /** Three people: a small salary, the student's own and a big one. */
    private const LOW = 1200;
    private const HIGH = 9000;

    /** The class's election: the one going on or, if none is, the last one it had. */
    public static function of(User $student): ?CalendarEvent
    {
        return $student->grade ? CalendarEvent::where('classId', $student->grade)->where('title', self::KEY)->where('start', '<=', now())
            ->orderByDesc('end')->orderByDesc('id')->first() : null;
    }

    public static function isOpen(CalendarEvent $event): bool
    {
        return $event->end->gt(now());
    }

    public static function hasVoted(User $student, CalendarEvent $event): bool
    {
        return self::votedSince(LearningProgress::where('student_id', $student->id)->where('activity', self::KEY)->first(), $event);
    }

    private static function votedSince(?LearningProgress $progress, CalendarEvent $event): bool
    {
        $vote = $progress ? ($progress->pieces['vote'] ?? null) : null;

        return $vote && $vote[0] >= $event->start->copy()->startOfMonth()->toDateTimeString();
    }

    /** A vote into the ballot box; false if the student had voted already, or if it isn't open. */
    public function vote(User $student, string $vote): bool
    {
        $event = self::of($student);
        if (!$event || !self::isOpen($event) || !in_array($vote, self::VOTES, true)) {
            return false;
        }

        return DB::transaction(function () use ($student, $event, $vote) {
            LearningProgress::insertOrIgnore(['student_id' => $student->id, 'activity' => self::KEY, 'pieces' => '[]', 'created_at' => now(), 'updated_at' => now()]);
            if (self::votedSince(LearningProgress::where('student_id', $student->id)->where('activity', self::KEY)->lockForUpdate()->first(), $event)) {
                return false;
            }
            // the three rows are there from the first vote on, so that a new one doesn't say who has just been
            DB::table('election_ballots')->insertOrIgnore(array_map(fn ($one) => ['event_id' => $event->id, 'party' => $one, 'votes' => 0], self::VOTES));
            DB::table('election_ballots')->where('event_id', $event->id)->where('party', $vote)->increment('votes');
            app(LearningActivities::class)->piece($student, self::KEY, 'vote');

            return true;
        });
    }

    /**
     * How an election has gone. Until its days are over, only how many have voted.
     *
     * state: open | few (too few votes to show) | done. 'winner' is null in a tie; 'clear' says that nearly everybody voted
     * the same, and then there are no figures, because they would say what each one voted.
     *
     * @return object{state: string, voted: int, winner: ?string, clear: bool, shares: array<string, float>}
     */
    public static function result(CalendarEvent $event): object
    {
        $votes = DB::table('election_ballots')->where('event_id', $event->id)->pluck('votes', 'party')->map(fn ($n) => (int) $n);
        $all = $votes->sum();
        $state = self::isOpen($event) ? 'open' : ($all < self::ENOUGH ? 'few' : 'done');
        if ($state !== 'done') {
            return (object) ['state' => $state, 'voted' => $all, 'winner' => null, 'clear' => false, 'shares' => []];
        }
        $parties = $votes->only(array_keys(Kiosk::PARTIES))->sortDesc();
        $clear = $votes->max() >= $all - 1;

        return (object) ['state' => $state, 'voted' => $all, 'winner' => $parties->first() === $parties->last() ? null : $parties->keys()->first(), 'clear' => $clear,
            'shares' => $clear ? [] : collect(self::VOTES)->mapWithKeys(fn ($one) => [$one => $votes[$one] / $all])->all()];
    }

    /** The last election of each of these classes: class id => {event, result, students}. */
    public static function lastOf(Collection $classIds): Collection
    {
        return CalendarEvent::whereIn('classId', $classIds)->where('title', self::KEY)->where('start', '<=', now())->orderBy('end')->orderBy('id')->get()->keyBy('classId')
            ->map(fn ($event) => (object) ['event' => $event, 'result' => self::result($event), 'students' => User::where('role', 4)->where('grade', $event->classId)->count()]);
    }

    /**
     * The same month with each party, for three people: person => month => party => [what is taken off, line by line, and what is left].
     * It is made so that neither party is the best for everybody: one is for the small salary, the other for the big one, and in
     * the student's own it depends on whether the month brings a broken leg.
     */
    public static function pay(User $student): array
    {
        $salaries = ['low' => self::LOW, 'you' => (float) ConsumerSurvey::salaryFor($student->id), 'high' => self::HIGH];

        return collect($salaries)->map(fn ($salary) => ['salary' => $salary, 'months' => collect(['good', 'bad'])->mapWithKeys(fn ($month) => [
            $month => collect(array_keys(Kiosk::PARTIES))->mapWithKeys(function ($party) use ($salary, $month) {
                $rate = collect(self::TAX[$party])->first(fn ($band) => $salary < $band[0])[1];
                $off = ['tax' => round($salary * $rate), 'services' => self::SERVICES[$party], 'leg' => $month === 'bad' ? self::LEG[$party] : 0];

                return [$party => (object) ($off + ['rate' => Money::percent($rate), 'left' => round($salary) - array_sum($off)])];
            })->all(),
        ])->all()])->all();
    }
}
