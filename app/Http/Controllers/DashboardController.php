<?php

namespace App\Http\Controllers;

use App\Models\BankAccount;
use App\Models\CalendarEvent;
use App\Models\FinheroBadgeRecord;
use App\Models\Mailbox;
use App\Models\MoodLog;
use App\Models\StudentBadgeRecord;
use App\Models\Transaction1;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * ZEDVILLE — Student home / dashboard.
 *
 * Server-rendered summary shown when a citizen clicks "Home" in the
 * left sidebar. Every widget degrades gracefully (empty state) when the
 * underlying data is missing.
 */
class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        // the Intermediate's new prices (the City Hall's letter) and, in its third month, the
        // bank's and Zed Directo's letters - before the mailbox below counts them
        \App\Services\PriceRise::announce($user);
        \App\Services\ZedDirecto::announce($user);
        // an unexpected expense not paid in its 30 days is taken; in its month, the first visit from the 7th brings it
        \App\Services\EmergencyService::chargeDue($user);
        \App\Services\EmergencyService::arrive($user);
        // in their months, the fraud call (it rings in the layout) or the fake email (App\Services\FraudService)
        \App\Services\FraudService::arrive($user);
        // in the school's tax month, the Intermediate's automatic tax return (App\Services\YouthTax)
        \App\Services\YouthTax::fileDue($user);

        $data = [
            'studentName' => $user->display_name,
            'className'   => optional($user->gradeRelation)->name ?? __('dashboard.citizen_of_zedville'),
            'activities'  => $this->activities($user),
            'bank'        => $this->bankSummary($user),
            'badges'      => $this->badges($user),
            'mood'        => $this->moodSummary($user),
            'mailbox'     => $this->mailbox($user),
            'months'      => $this->recentMonths(),
        ];

        return view('dashboard.home', $data);
    }

    /* ---------------------------------------------------------------- */

    private function activities($user): array
    {
        try {
            $today = Carbon::today();

            // Daniel, 2026-10-23: "why do you write overdue if it's
            // completed". Finished activities aren't to-dos: a completion
            // points at its calendar event (ActivityCompletionService), and
            // only counts for the event's current run.
            $completed = \Illuminate\Support\Facades\DB::table('activity_completions')
                ->where('student_id', $user->id)
                ->get(['activity_id', 'completed_at']);

            // of a month's Required missions the student does one: none left once it's
            // done, and one line to choose from before (App\Support\Missions)
            $missionsDone = \App\Support\Missions::doneMonths((int) $user->id);
            $choose = fn ($e) => \App\Support\Missions::required($e) ? \App\Support\Missions::month($e) : null;

            $events = CalendarEvent::whereDate('end', '>=', $today)
                ->when($user->grade, fn ($q) => $q->where('classId', $user->grade))
                ->orderBy('end')
                ->get()
                ->reject(fn ($e) => in_array($choose($e), $missionsDone, true));
            $several = $events->filter($choose)->unique('title')->countBy($choose)->filter(fn ($n) => $n > 1)->keys();
            $votes = $this->votes($user);

            return $events
                ->reject(fn ($e) => $completed->contains(fn ($c) => (int) $c->activity_id === (int) $e->id
                    && (!$e->start || Carbon::parse($c->completed_at)->gte($e->start))))
                // One line per activity, even if it was put on the calendar twice.
                ->unique(fn ($e) => $several->contains($choose($e)) ? 'missions-' . $choose($e) : $e->title)
                ->take(6 - $votes->count())
                ->map(fn ($e) => [
                    'title' => $several->contains($choose($e)) ? __('engagement.missions_choose') : \App\Support\CalendarTitle::forStudent($e->title),
                    'url'   => $several->contains($choose($e)) ? \App\Support\Missions::url() : \App\Support\CalendarLink::forStudent($e->title, $user),
                    // The due date is the last day: `end` is stored one day
                    // later for the calendar (it treats end as exclusive).
                    // It used `start`, so a running activity showed "Overdue".
                    'date'  => $e->end ? Carbon::parse($e->end)->subDay()->toDateString() : optional($e->start)->toDateString(),
                ])
                ->values()
                ->concat($votes)
                ->all();
        } catch (\Throwable $e) {
            return [];
        }
    }

    /** The referendum the student hasn't voted on: optional, but it would go unseen inside City Hall (2026-12-24). */
    private function votes($user): \Illuminate\Support\Collection
    {
        \App\Services\CityReferendums::openDue($user->gradeRelation);

        return \App\Models\Referendum::visibleToStudent($user)->openNow()
            ->whereDoesntHave('votes', fn ($q) => $q->where('student_id', $user->id))
            ->orderByDesc('id')->limit(1)->get()
            ->map(fn ($referendum) => [
                'title' => __('cityhall.vote_on', ['question' => $referendum->title()]),
                'url' => route('education.civic-chamber'),
                'date' => optional($referendum->end_date)->toDateString(),
            ])->toBase();
    }

    private function bankSummary($user): array
    {
        $account = BankAccount::where('student_id', $user->id)->first();

        if (! $account) {
            return ['has_account' => false];
        }

        // The same numbers as the bank (bank review, 2026-10-29): before the first
        // line the balance is 0, not the salary column; "savings" is the
        // Emergency Fund, measured against its 3-month reserve (it was measured
        // against one month's 20%, so it read 100% after the first month).
        $balance = \App\Services\BankTransferService::balance($account, \App\Services\BankTransferService::CURRENT);
        $efOpen = (bool) $account->is_open_emergency_account;
        $savings = $efOpen ? (float) $account->emergency_fund_account_amount : 0.0;

        return [
            'has_account'  => true,
            'balance'      => $balance,
            'ef_open'      => $efOpen,
            'savings'      => $savings,
            'reserve_pct'  => $efOpen ? \App\Support\EmergencyFundGoal::for($user->id, $savings)['goals'][3]['pct'] : null,
        ];
    }

    private function badges($user): array
    {
        $out = [];

        // Engagement: read from the real, spec-delivered BadgeCalculatorService/
        // student_badge_records (same source as the Badges tab in Settings),
        // instead of a separate ad-hoc recalculation - this used to be its own
        // inline calculateEngagementBadge() querying a calendar_events column
        // (activityType) that no admin screen ever actually writes to (they all
        // write `position`), so it could never see a real required activity.
        // It also used to only get a fallback table-read when BOTH this and
        // FinHero's own ad-hoc calculation produced nothing, so a real
        // Engagement badge could be hidden by an unrelated FinHero quirk.
        // Fixed both problems by just reading the real system directly
        // (bugs.md, 2026-10-20).
        //
        // The latest badge earned (Daniel, 2026-11-02: "if someone gets a Badge
        // for last month, he should be able to see it in the main part"): a
        // badge is worked out when its month ends, so the current month's record
        // has none for most of the month and used to hide last month's badge.
        // Without one from a past month, a badge already reached this month.
        try {
            $overview = app(\App\Services\BadgeOverview::class)->forStudent((int) $user->id);
            foreach (['engagement' => 'levels', 'finhero' => 'fh_levels'] as $type => $levels) {
                $badge = $overview[$type];
                [$earned, $month] = $badge['latest']
                    ? [$badge['latest']['badge'], $badge['latest']['month']]
                    : [$badge['current']['badge'], now()->startOfMonth()];
                if ($earned === 'NONE') {
                    continue;
                }
                $out[] = [
                    'type'    => $type,
                    'name'    => ($type === 'engagement' ? __('badges.engagement') : 'FinHero') . ' (' . __('badges.js.' . $levels . '.' . strtolower($earned)) . ')',
                    // the medal itself (profile.partials.badge-medals), as on the Badges tab
                    'symbol'  => '#m-' . strtolower($earned),
                    'month'   => $month->copy()->locale(app()->getLocale())->isoFormat('MMMM YYYY'),
                    'message' => __('badges.dashboard_' . $type),
                ];
            }
        } catch (\Throwable $e) {}

        return $out;
    }

    private function moodSummary($user): ?array
    {
        try {
            $start = Carbon::now()->startOfMonth();
            $mood = app(\App\Services\CityMood::class);   // the same sums as City Mood and City Hall

            $mine = MoodLog::where('user_id', $user->id)
                ->where('created_at', '>=', $start)
                ->get();

            if ($mine->isEmpty()) {
                return null;
            }

            return [
                'my_mood'   => $this->moodLabel($mood->summary($mine)),
                'city_mood' => $this->moodLabel($mood->thisMonth($user) ?? $mood->summary($mine)),
            ];
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function moodLabel(array $summary): array
    {
        $corner = $summary['corner'];

        return [
            'mood'   => $summary['dominantMood'],
            'label'  => \App\Services\CityMood::name($summary['dominantMood']),
            'detail' => $corner === null ? '' : __($corner[0] === 'H' ? 'dashboard.mood_high_energy' : 'dashboard.mood_low_energy')
                . ' · ' . __($corner[1] === 'C' ? 'dashboard.mood_comfortable' : 'dashboard.mood_uncomfortable'),
        ];
    }

    private function mailbox($user): array
    {
        try {
            $unread = Mailbox::where('student_id', $user->id)->where('read', 0)->count();
            $latest = Mailbox::where('student_id', $user->id)->latest('id')->first()?->subject;   // in the reader's language

            return ['unread' => $unread, 'latest' => $latest];
        } catch (\Throwable $e) {
            return ['unread' => 0, 'latest' => null];
        }
    }

    private function recentMonths(): array
    {
        $out = [];
        $now = Carbon::now()->startOfMonth();

        for ($i = 0; $i < 6; $i++) {
            $m = (clone $now)->subMonths($i);
            $out[] = ['value' => $m->format('Y-m'), 'label' => $m->copy()->locale(app()->getLocale())->isoFormat(__('transactions.month_year'))];
        }

        return $out;
    }
}
