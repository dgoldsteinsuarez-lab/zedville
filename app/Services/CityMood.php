<?php

namespace App\Services;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * How the city feels, worked out in one place (Daniel, 2026-12-24: the City
 * Mood page and City Hall said different things). The "city" is the student's
 * own grade in their school, and the period is a calendar month.
 *
 * Energy and comfort come from the mood's name, not from the numbers saved
 * with it: older check-ins of "calm", "serene" and "joyful" were saved with
 * numbers that belonged to another corner of the Mood Meter.
 */
class CityMood
{
    /** mood => [corner of the Mood Meter, energy, comfort], both from 1 to 10 */
    public const MOODS = [
        'furious'      => ['HU', 9, 2],
        'angry'        => ['HU', 8, 2],
        'nervous'      => ['HU', 9, 4],
        'worried'      => ['HU', 8, 3],
        'excited'      => ['HC', 9, 8],
        'ecstatic'     => ['HC', 9, 9],
        'happy'        => ['HC', 8, 9],
        'joyful'       => ['HC', 7, 7],
        'lonely'       => ['LU', 3, 2],
        'sad'          => ['LU', 3, 3],
        'hopeless'     => ['LU', 2, 1],
        'disappointed' => ['LU', 2, 2],
        'calm'         => ['LC', 4, 8],
        'serene'       => ['LC', 3, 9],
        'at_ease'      => ['LC', 4, 8],
        'content'      => ['LC', 3, 8],
    ];

    /** The corners in the order they are shown: high or low energy, (un)comfortable. */
    public const CORNERS = ['HC', 'HU', 'LC', 'LU'];

    /** "At Ease" and "at_ease" are the same mood. */
    public static function key(?string $mood): string
    {
        return str_replace([' ', '-'], '_', strtolower(trim((string) $mood)));
    }

    public static function name(?string $mood): string
    {
        $key = 'layout.mood.' . self::key($mood);

        return \Illuminate\Support\Facades\Lang::has($key) ? __($key) : ucfirst((string) $mood);
    }

    public static function energy(?string $mood): int
    {
        return self::MOODS[self::key($mood)][1] ?? 5;
    }

    public static function comfort(?string $mood): int
    {
        return self::MOODS[self::key($mood)][2] ?? 5;
    }

    /** The corner of a mood that isn't on the Mood Meter is unknown. */
    public static function corner(?string $mood): ?string
    {
        return self::MOODS[self::key($mood)][0] ?? null;
    }

    /** The Mood Meter for the pages' scripts. */
    public static function table(): array
    {
        return collect(self::MOODS)->map(fn ($m, $id) => [
            'id' => $id, 'label' => self::name($id), 'q' => $m[0], 'e' => $m[1], 'p' => $m[2],
        ])->values()->all();
    }

    /** With fewer students than this, a percentage would tell how one of them feels. */
    public const MIN_STUDENTS = 5;

    /** What the student's school has chosen: off, class or tutor (App\Models\SchoolDomain::MOOD). */
    public static function mode(?User $user): string
    {
        $sid = (int) optional($user)->sid;

        return cache()->store('array')->rememberForever("mood-mode:{$sid}", fn () => \App\Models\SchoolDomain::whereKey($sid)->value('mood') ?: 'class');
    }

    public static function asks(?User $user): bool
    {
        return self::mode($user) !== 'off';
    }

    /** Whether the staff can see the mood of one student. */
    public static function tutorsSee(?User $user): bool
    {
        return self::mode($user) === 'tutor';
    }

    /** Someone from the school who looks at Zedville as this student ("View as") doesn't see their mood either. */
    public static function hiddenFromViewer(?User $user): bool
    {
        return session()->has('impersonator_id') && !self::tutorsSee($user);
    }

    /**
     * Every month with enough students who said how they feel in the student's city, the latest first:
     * year, month, dominantMood, avgEnergy, avgPleasantness, daysLogged,
     * totalLogs, students and the share of each corner in % (adds up to 100).
     */
    public function months(User $user): array
    {
        return $this->logs($user)
            ->get()
            ->groupBy(fn ($log) => substr($log->created_at, 0, 7))
            ->filter(fn (Collection $logs) => $this->enough($logs))
            ->map(fn (Collection $logs, string $month) => ['year' => (int) substr($month, 0, 4), 'month' => (int) substr($month, 5, 2)] + $this->summary($logs))
            ->sortByDesc(fn ($row) => $row['year'] * 100 + $row['month'])
            ->values()
            ->all();
    }

    /** The current month, or null until enough students have said how they feel. */
    public function thisMonth(User $user): ?array
    {
        $logs = $this->logs($user)->where('mood_logs.created_at', '>=', Carbon::now()->startOfMonth())->get();

        return $this->enough($logs) ? $this->summary($logs) : null;
    }

    private function enough(Collection $logs): bool
    {
        return $logs->pluck('user_id')->unique()->count() >= self::MIN_STUDENTS;
    }

    /** @param Collection $logs rows with user_id, mood and created_at, the oldest first */
    public function summary(Collection $logs): array
    {
        // the most repeated mood; if two are level, the one logged last
        $top = $logs->groupBy(fn ($log) => self::key($log->mood))
            ->sortByDesc(fn ($group) => sprintf('%06d %s', $group->count(), $group->max(fn ($log) => (string) $log->created_at)))
            ->keys()->first();

        return [
            'dominantMood'    => $top,
            'corner'          => self::corner($top),
            'avgEnergy'       => round($logs->avg(fn ($log) => self::energy($log->mood)), 1),
            'avgPleasantness' => round($logs->avg(fn ($log) => self::comfort($log->mood)), 1),
            'daysLogged'      => $logs->map(fn ($log) => substr((string) $log->created_at, 0, 10))->unique()->count(),
            'totalLogs'       => $logs->count(),
            'students'        => $logs->pluck('user_id')->unique()->count(),
            'corners'         => $this->shares($logs),
        ];
    }

    private function shares(Collection $logs): array
    {
        $counts = array_fill_keys(self::CORNERS, 0);
        foreach ($logs as $log) {
            if ($corner = self::corner($log->mood)) {
                $counts[$corner]++;
            }
        }
        if (! $total = array_sum($counts)) {
            return $counts;
        }

        // whole numbers that add up to 100: what is left goes to the largest remainders
        $shares = array_map(fn ($n) => intdiv($n * 100, $total), $counts);
        $rest = array_map(fn ($n) => ($n * 100) % $total, $counts);
        arsort($rest);
        foreach (array_slice(array_keys($rest), 0, 100 - array_sum($shares)) as $corner) {
            $shares[$corner]++;
        }

        return $shares;
    }

    private function logs(User $user)
    {
        return DB::table('mood_logs')
            ->join('users', 'users.id', '=', 'mood_logs.user_id')
            ->where('users.sid', $user->sid)
            ->where('users.grade', $user->grade)
            ->orderBy('mood_logs.created_at')
            ->select('mood_logs.user_id', 'mood_logs.mood', 'mood_logs.created_at');
    }
}
