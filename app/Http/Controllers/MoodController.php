<?php

namespace App\Http\Controllers;

use App\Models\MoodLog;
use App\Services\CityMood;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Daily mood logging and the "City Mood" summary page. Extracted out of
 * ProfileController (planning.md Phase 3 #4). getMoodData() is public
 * (was a private ProfileController method) because edit() still calls
 * it via app(MoodController::class)->getMoodData() to show the "today's
 * mood" chip on the main profile page. city_mood() and the old
 * ProfileController::getMoodData() were byte-for-byte identical except
 * for the final return (a view vs. the raw array) - consolidated into
 * one method instead of keeping both.
 */
class MoodController extends Controller
{
    public function saveMode(Request $request)
    {
        abort_unless(CityMood::asks($request->user()), 403);
        $request->validate([
            'mood' => ['required', 'string', \Illuminate\Validation\Rule::in(array_column(CityMood::table(), 'id'))],
        ]);
        $alreadyLogged = MoodLog::where('user_id', auth()->id())
            ->whereDate('created_at', now()->toDateString())
            ->exists();

        if ($alreadyLogged) {
            return response()->json(['message' => 'Mood already submitted today']);
        }
        $data = $this->getMoodCoordinates($request->mood);
        // Save mood in DB (assuming user is logged in)
        $moodlog = MoodLog::create([
            'user_id' => auth()->id(),
            'sid' => auth()->user()->sid,
            'mood' => $request->mood,
            'energy' => $data['energy'],
            'pleasantness' => $data['pleasantness'],
            'created_at' => now()
        ]);

        return response()->json(['message' => 'Mood saved successfully']);
    }

    /** "I'd rather not say": nothing is kept, and it isn't asked again until tomorrow or the next log-in. */
    public function skip()
    {
        session(['mood_skipped' => now()->toDateString()]);

        return response()->json(['message' => 'ok']);
    }

    public function getMoodCoordinates($mood)
    {
        return ['energy' => CityMood::energy($mood), 'pleasantness' => CityMood::comfort($mood)];
    }

    public function city_mood()
    {
        if (!CityMood::asks(Auth::user())) {
            return redirect()->route('dashboard');
        }

        return view('profile.city-mood', $this->getMoodData());
    }

    public function getMoodData()
    {
        // looking as this student ("View as"): their mood is theirs
        $hidden = CityMood::hiddenFromViewer(Auth::user());
        $userId = $hidden ? 0 : Auth::id();
        $today = Carbon::today()->toDateString();   // e.g. "2026-03-30"

        /* ══════════════════════════════════════════════════════════
           1. MY LOGS  — all rows for the logged-in user,
              flattened to one row per calendar day
              (loginCount = how many times they logged that day)
        ══════════════════════════════════════════════════════════ */
        $myLogs = DB::table('mood_logs')
            ->selectRaw('
            DATE(created_at)        AS date,
            mood,
            AVG(energy)             AS energy,
            AVG(pleasantness)       AS pleasantness,
            COUNT(*)                AS loginCount
        ')
            ->where('user_id', $userId)
            ->groupByRaw('DATE(created_at), mood')
            ->orderBy('date', 'asc')
            ->get()
            ->map(fn($r) => [
                'date' => $r->date,
                'mood' => $r->mood,
                'energy' => round($r->energy, 1),
                'pleasantness' => round($r->pleasantness, 1),
                'loginCount' => (int) $r->loginCount,
            ])
            ->values()
            ->toArray();

        /* ══════════════════════════════════════════════════════════
           2. TODAY'S LOG  — the most recent entry for the current
              user today (used in "Today" summary chip)
        ══════════════════════════════════════════════════════════ */
        $todayRaw = DB::table('mood_logs')
            ->selectRaw('mood, AVG(energy) AS energy, AVG(pleasantness) AS pleasantness, COUNT(*) AS loginCount')
            ->where('user_id', $userId)
            ->whereDate('created_at', $today)
            ->groupBy('mood')
            ->orderByRaw('MAX(created_at) DESC')
            ->first();

        $todayMyLog = $todayRaw ? [
            'mood' => $todayRaw->mood,
            'energy' => round($todayRaw->energy, 1),
            'pleasantness' => round($todayRaw->pleasantness, 1),
            'loginCount' => (int) $todayRaw->loginCount,
        ] : null;

        // 3. CITY MONTHS: the same sums as City Hall and the dashboard
        $cityMonths = app(CityMood::class)->months(Auth::user());

        return compact('myLogs', 'todayMyLog', 'cityMonths') + ['moodHidden' => $hidden];
    }
}
