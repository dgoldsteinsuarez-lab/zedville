<?php

namespace App\Services;

use App\Models\Referendum;
use App\Models\ReferendumVote;
use App\Models\SchoolClass;
use App\Models\User;
use App\Support\Level;
use App\Support\ReferendumCatalogue;
use App\Support\SchoolYear;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;

/**
 * Zedville's referendums in a class (Daniel, 2026-12-24): three a year, opened by themselves on the 1st of
 * their month (App\Support\ReferendumCatalogue) and closed at the end of it. The next year the class gets the
 * other question of each month. A month on Autopilot passes its referendum to the next one. In Admin > City
 * Hall > Referendums the tutor sees them, takes one out, puts it back or opens it another day.
 *
 * A row of `referendums` exists once a referendum has opened or has been taken out: the ones to come are
 * worked out here.
 */
class CityReferendums
{
    /** With fewer days left in the month, it stays open the next month too. */
    public const MIN_DAYS = 10;

    /** The class's months with a referendum, each with its two or three questions; none without a level. */
    private static function months(SchoolClass $class): array
    {
        return ReferendumCatalogue::months((int) optional(optional($class->grade)->level)->sort_order);
    }

    /** The first day of the class's year: its school year's, or its Intermediate's when an admin set another month. */
    private static function yearStart(SchoolClass $class): Carbon
    {
        if ($class->intermediate_started_on && (int) optional(optional($class->grade)->level)->sort_order === Level::INTERMEDIATE) {
            $start = Carbon::parse($class->intermediate_started_on->format('Y-m-01'));
            while ($start->copy()->addYearNoOverflow()->lte(today())) {
                $start->addYearNoOverflow();
            }

            return $start;
        }

        return Carbon::parse(SchoolYear::startOfYear(SchoolYear::startMonth($class->grade, $class->sid), now())->toDateString());
    }

    /** This year's rows of the class: its question => the row. */
    private static function thisYear(SchoolClass $class, Carbon $start): Collection
    {
        return Referendum::where('class_id', $class->id)->whereNotNull('key')
            ->where('start_date', '>=', $start->toDateString())->where('start_date', '<', $start->copy()->addYearNoOverflow()->toDateString())
            ->orderBy('start_date')->orderBy('id')->get()->keyBy('key')->toBase(); // toBase: only() by question, not by id
    }

    /** The month a referendum opens in: its own or, if the class is on Autopilot, the next one before the next referendum's. */
    private static function monthOf(SchoolClass $class, Carbon $start, int $n): ?Carbon
    {
        $next = collect(array_keys(self::months($class)))->first(fn ($other) => $other > $n) ?? 13;
        for ($i = $n; $i < $next; $i++) {
            $month = $start->copy()->addMonthsNoOverflow($i - 1);
            if (!SpendingAutomation::onHoliday($class, $month)) {
                return $month;
            }
        }

        return null;
    }

    /**
     * Which of a month's questions the class gets: the one fewer of its students have voted on - in
     * this class or another -, then one it never had or had longer ago, then the first.
     */
    private static function pick(SchoolClass $class, array $keys): string
    {
        $voted = ReferendumVote::join('referendums', 'referendums.id', '=', 'referendum_votes.referendum_id')
            ->whereIn('referendums.key', $keys)
            ->whereIn('referendum_votes.student_id', User::where('role', 4)->where('grade', $class->id)->select('id'))
            ->selectRaw('referendums.`key` as question, count(distinct referendum_votes.student_id) as n')
            ->groupBy('referendums.key')->pluck('n', 'question');
        $had = Referendum::where('class_id', $class->id)->whereIn('key', $keys)->where('status', '!=', 'skipped')
            ->selectRaw('`key` as question, max(start_date) as last')->groupBy('key')->pluck('last', 'question');

        return collect($keys)->sortBy([
            fn ($a, $b) => (int) $voted->get($a, 0) <=> (int) $voted->get($b, 0),
            fn ($a, $b) => (string) $had->get($a, '') <=> (string) $had->get($b, ''),
            fn ($a, $b) => array_search($a, $keys, true) <=> array_search($b, $keys, true),
        ])->first();
    }

    // ── Opening them ────────────────────────────────────────────────

    /**
     * Opens the class's referendum of this month, if it has one and it isn't open yet: every day (Kernel),
     * and when City Hall, the dashboard or Admin is opened.
     */
    public static function openDue(?SchoolClass $class): ?Referendum
    {
        $months = $class ? self::months($class) : [];
        if (!$months) {
            return null;
        }
        $start = self::yearStart($class);
        $passed = ($start->diffInMonths(today()->startOfMonth(), false)) + 1; // 1 in the year's first month
        $n = collect(array_keys($months))->filter(fn ($n) => $n <= $passed)->last();
        if (!$n || self::thisYear($class, $start)->only($months[$n])->isNotEmpty()) {
            return null; // had it, or the tutor took it out
        }
        if (optional(self::monthOf($class, $start, $n))->format('Y-m') !== now()->format('Y-m') || !$class->students()->exists()) {
            return null;
        }

        return self::open($class, self::pick($class, $months[$n]), today()->startOfMonth());
    }

    /** Every class's (Kernel, daily). */
    public static function openAll(): Collection
    {
        $opened = SchoolClass::with('grade.level')->get()->map(fn (SchoolClass $class) => self::openDue($class))->filter()->values();
        ReferendumActivity::syncOpen();

        return $opened;
    }

    /** Until the end of the month or, when little of it is left, of the next one. */
    private static function open(SchoolClass $class, string $key, Carbon $from, ?int $by = null): Referendum
    {
        $end = today()->endOfMonth();
        if (today()->diffInDays($end) < self::MIN_DAYS) {
            $end = today()->addMonthNoOverflow()->endOfMonth();
        }
        $id = ['class_id' => $class->id, 'key' => $key, 'start_date' => $from->toDateString()];
        $values = ['status' => 'open', 'end_date' => $end->toDateString()];
        try {
            $referendum = Referendum::updateOrCreate($id, $values + ['question' => ReferendumCatalogue::text($key, 'en')['q'], 'sid' => $class->sid, 'created_by' => $by]);
        } catch (QueryException $e) {
            return Referendum::where($id)->firstOrFail(); // another student's page opened it at the same moment
        }
        ReferendumActivity::sync($referendum); // it is an activity of the class too

        return $referendum;
    }

    // ── What the tutor can do with them ─────────────────────────────

    /**
     * All of the class's, in order: 'key', 'month' (null: on Autopilot from its month to the next referendum), 'row'
     * (this year's, or null), 'turn' (this year's question; the others are for another year) and 'state': a
     * Referendum state, or 'missed' when its month passed without it.
     */
    public static function plan(SchoolClass $class): Collection
    {
        $start = self::yearStart($class);
        $rows = self::thisYear($class, $start);

        return collect(self::months($class))->flatMap(function (array $keys, int $n) use ($class, $start, $rows) {
            $given = $rows->only($keys);
            $month = self::monthOf($class, $start, $n);
            $turn = $given->isNotEmpty() ? null : self::pick($class, $keys);

            return array_map(fn ($key) => [
                'key' => $key,
                'month' => $month,
                'row' => $row = $given->get($key),
                'turn' => $row !== null || $key === $turn,
                'state' => $row ? $row->state() : ($month && $month->copy()->endOfMonth()->gte(today()) ? Referendum::SOON : 'missed'),
            ], $keys);
        })->values();
    }

    /**
     * The ones of this school year that the class has as an activity: the month each counts in => [Optional or Required, the
     * question], for the pages that show what its months have.
     *
     * @return Collection<string, array{0: string, 1: string}> "2027-02" => ["optional", "…?"]
     */
    public static function activities(SchoolClass $class): Collection
    {
        return self::plan($class)->filter(fn ($item) => $item['turn'] && in_array($item['state'], [Referendum::SOON, Referendum::OPEN, Referendum::CLOSED], true)
                && ReferendumActivity::as($class, $item['row']) !== 'none')
            ->mapWithKeys(fn ($item) => [($item['row'] ? ReferendumActivity::firstDay($item['row']) : $item['month'])->format('Y-m')
                => [ReferendumActivity::as($class, $item['row']), ReferendumCatalogue::text($item['key'], 'en')['q']]]);
    }

    /** The day the class's next one opens; null when none is left this year. */
    public static function next(?SchoolClass $class): ?Carbon
    {
        $next = $class ? self::plan($class)->first(fn ($item) => $item['turn'] && $item['state'] === Referendum::SOON && $item['month']->gt(today())) : null;

        return $next ? $next['month'] : null;
    }

    /** One of the class's questions. */
    public static function belongs(SchoolClass $class, string $key): bool
    {
        return in_array($key, array_merge([], ...array_values(self::months($class))), true);
    }

    /** Opens one of them today, whatever its month. */
    public static function openNow(SchoolClass $class, string $key, ?int $by = null): Referendum
    {
        $row = self::thisYear($class, self::yearStart($class))->get($key);
        if ($row && $row->state() === Referendum::OPEN) {
            return $row;
        }
        if ($row && $row->state() === Referendum::SKIPPED) {
            $row->delete();
        }

        return self::open($class, $key, today(), $by);
    }

    /** This year's isn't held; one that is open closes, and its votes are deleted. */
    public static function takeOut(SchoolClass $class, string $key, ?int $by = null): void
    {
        $start = self::yearStart($class);
        $row = self::thisYear($class, $start)->get($key);
        if ($row) {
            self::forget($row);
            $row->update(['status' => 'skipped']);

            return;
        }
        $n = collect(self::months($class))->search(fn ($keys) => in_array($key, $keys, true));
        Referendum::create(['class_id' => $class->id, 'key' => $key, 'start_date' => $start->copy()->addMonthsNoOverflow($n - 1)->toDateString(),
            'question' => ReferendumCatalogue::text($key, 'en')['q'], 'status' => 'skipped', 'sid' => $class->sid, 'created_by' => $by]);
    }

    /** Back in its month - today, if this is it. */
    public static function putBack(SchoolClass $class, string $key): ?Referendum
    {
        Referendum::where('class_id', $class->id)->where('key', $key)->where('status', 'skipped')->delete();

        return self::openDue($class);
    }

    /** A referendum's votes, the notices that they were saved, its activity and the letters with its result. */
    public static function forget(Referendum $referendum): void
    {
        ReferendumActivity::remove($referendum);
        ReferendumResult::takeBack($referendum);
        $votes = $referendum->votes()->pluck('id');
        \App\Models\AppNotification::where('source_type', (new ReferendumVote)->getMorphClass())->whereIn('source_id', $votes)->delete();
        ReferendumVote::whereIn('id', $votes)->delete();
    }
}
