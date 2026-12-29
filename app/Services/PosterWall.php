<?php

namespace App\Services;

use App\Models\RoomPoster;
use App\Models\User;
use App\Support\Posters;
use Carbon\Carbon;
use Carbon\CarbonInterface;

/**
 * What hangs in the poster room (Daniel, 2026-12-25: "hacer unas 50 que se van cambiando poco a poco cada mes,
 * conté que hay 13 posters"): thirteen places, and every month four posters come and the four that have been
 * there the longest go. The other nine stay where they were. The same wall for every school; after the last
 * poster of the list the first one comes back.
 *
 * An admin can take one of Zedville's down (the next one to come takes its place) and hang pictures, for one
 * school or for all: those take the first places.
 */
class PosterWall
{
    public const PLACES = 13;
    public const NEW_A_MONTH = 4;

    /** The month of the first wall. */
    private const START = '2026-12-01';

    /** The wall a student sees today: place => poster. */
    public function for(User $user): array
    {
        $month = $this->month();
        $wall = [];

        foreach ($this->uploaded($user->sid) as $poster) {
            $wall[] = [
                'key' => null,
                'ref' => 'own-' . $poster->id,
                'text' => $poster->poster_name,
                'picture' => $poster->picture(),
                'small' => $poster->picture(),
                'new' => $month > 0 && $poster->created_at?->isCurrentMonth(),
            ];
        }

        $new = $this->arrivals($month);
        foreach ($this->keys($month) as $place => $key) {
            if ($key && $place >= count($wall)) {
                $wall[$place] = Posters::get($key) + ['ref' => $key, 'new' => in_array($key, $new, true)];
            }
        }

        return $wall;
    }

    /** One poster by its 'ref', also when it doesn't hang any more: the student's favourite is in their closet (App\Services\Wardrobe). */
    public static function find(string $ref): ?array
    {
        if (Posters::exists($ref)) {
            return Posters::get($ref) + ['ref' => $ref];
        }
        $own = str_starts_with($ref, 'own-') ? RoomPoster::uploaded()->find((int) substr($ref, 4)) : null;

        return $own ? ['key' => null, 'ref' => $ref, 'text' => $own->poster_name, 'picture' => $own->picture(), 'small' => $own->picture()] : null;
    }

    /** Months since the first wall. */
    public function month(?CarbonInterface $date = null): int
    {
        return max(0, (int) Carbon::parse(self::START)->diffInMonths(($date ?? now())->copy()->startOfMonth(), false));
    }

    /** Zedville's posters in a month: place => key (null if so many are switched off that there is none left). */
    public function keys(int $month): array
    {
        $all = Posters::keys();
        $on = array_diff($all, RoomPoster::off());
        $first = $month * self::NEW_A_MONTH;
        $due = array_map(fn ($turn) => $all[$turn % count($all)], range($first, $first + self::PLACES - 1));
        $hung = array_intersect($due, $on);
        $next = $first + self::PLACES;
        $wall = [];

        foreach ($due as $i => $key) {
            for (; !in_array($key, $on, true) && $next < $first + count($all); $next++) {
                $candidate = $all[$next % count($all)];
                if (in_array($candidate, $on, true) && !in_array($candidate, $hung, true)) {
                    $hung[] = $key = $candidate;
                }
            }
            $wall[($first + $i) % self::PLACES] = in_array($key, $on, true) ? $key : null;
        }
        ksort($wall);

        return $wall;
    }

    /** The posters that weren't there the month before (none on the first wall: everything was new). */
    public function arrivals(int $month): array
    {
        return $month === 0 ? [] : array_values(array_diff(array_filter($this->keys($month)), $this->keys($month - 1)));
    }

    /** The posters of this month that won't be there the next one. */
    public function departures(int $month): array
    {
        return array_values(array_diff(array_filter($this->keys($month)), $this->keys($month + 1)));
    }

    /** key => the months, from this one on, in which it hangs (as "Dec 2026"), looking a whole round ahead. */
    public function calendar(): array
    {
        $from = $this->month();
        $round = (int) ceil(count(Posters::keys()) / self::NEW_A_MONTH);
        $months = [];
        for ($i = 0; $i < $round; $i++) {
            foreach (array_filter($this->keys($from + $i)) as $key) {
                $months[$key][] = now()->startOfMonth()->addMonths($i);
            }
        }

        return $months;
    }

    /** The pictures an admin hung that this school sees, the newest first. */
    private function uploaded($sid)
    {
        return RoomPoster::uploaded()->where('active', true)->forSchool($sid)->latest('id')->limit(self::PLACES)->get();
    }
}
