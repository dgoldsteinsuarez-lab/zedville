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
        // how the class's referendum ended (App\Services\ReferendumResult)
        \App\Services\ReferendumResult::announce($user);
        // and what «Broken windows» costs after its result, the only one that does
        \App\Services\BrokenWindows::settle($user);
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
            'pigs'        => \App\Services\PiggyBanks::of($user),
            'cityQuote'   => \App\Models\CityProposal::quote($user),
        ];

        return view('dashboard.home', $data);
    }

    /* ---------------------------------------------------------------- */

    /** How many lines the list has, so that the page still fits on one screen. */
    private const LINES = 6;

    /**
     * What is left to do, in two lists: the Required activities and the Optional ones (Daniel, 2026-12-29: «debería verse
     * claramente qué actividades son obligatorias y cuáles optativas»), the soonest first. The Required ones have their
     * place first; 'more' says how many aren't shown, and the calendar has them all.
     *
     * @return array<string, array{items: array, more: int}>
     */
    private function activities($user): array
    {
        try {
            $today = Carbon::today();

            // Daniel, 2026-10-23: "why do you write overdue if it's
            // completed", and 2026-12-29: whatever is finished leaves the list.
            $finished = \App\Services\Finished::ids($user);

            // of a month's Required missions the student does one: none left once it's
            // done, and one line to choose from before (App\Support\Missions)
            $missionsDone = \App\Support\Missions::doneMonths((int) $user->id);
            $choose = fn ($e) => \App\Support\Missions::required($e) ? \App\Support\Missions::month($e) : null;

            // the tutor can have given this student a later last day
            $more = \App\Support\MoreTime::of((int) $user->id);
            $events = CalendarEvent::where(fn ($q) => $q->whereDate('end', '>=', $today)->orWhereIn('id', $more->open()))
                ->when($user->grade, fn ($q) => $q->where('classId', $user->grade))
                ->orderBy('end')
                ->get()
                ->sortBy(fn ($e) => $more->last($e))
                ->reject(fn ($e) => in_array($choose($e), $missionsDone, true))
                // the referendum has its own line, the vote's (votes())
                ->reject(fn ($e) => \App\Services\ReferendumActivity::is($e->title));
            $several = $events->filter($choose)->unique('title')->countBy($choose)->filter(fn ($n) => $n > 1)->keys();
            $votes = $this->votes($user);

            $all = $events
                ->reject(fn ($e) => in_array((int) $e->id, $finished, true))
                // One line per activity, even if it was put on the calendar twice.
                ->unique(fn ($e) => $several->contains($choose($e)) ? 'missions-' . $choose($e) : $e->title)
                ->map(fn ($e) => [
                    'required' => str_starts_with(strtolower((string) $e->position), 'requir'),
                    'title' => $several->contains($choose($e)) ? __('engagement.missions_choose') : \App\Support\CalendarTitle::forStudent($e->title),
                    'url'   => $several->contains($choose($e)) ? \App\Support\Missions::url() : \App\Support\CalendarLink::forStudent($e->title, $user),
                    // The due date is the last day: `end` is stored one day
                    // later for the calendar (it treats end as exclusive).
                    // It used `start`, so a running activity showed "Overdue".
                    'date'  => $more->last($e),
                ])
                ->values()->toBase()
                ->concat($votes)
                ->concat($this->charity($user));

            [$required, $optional] = $all->partition('required')->map->values();
            // an Optional one always has a line, if there is any
            $first = min($required->count(), self::LINES - min(1, $optional->count()));
            $list = fn ($items, int $lines) => ['items' => $items->take($lines)->all(), 'more' => max(0, $items->count() - $lines)];

            return array_filter(['required' => $list($required, $first), 'optional' => $list($optional, self::LINES - $first)], fn ($one) => $one['items']);
        } catch (\Throwable $e) {
            return [];
        }
    }

    /**
     * The referendum that waits for the student, to vote on or to say what could happen: it would go unseen inside
     * City Hall (2026-12-24). Its result comes in a letter (App\Services\ReferendumResult).
     */
    private function votes($user): \Illuminate\Support\Collection
    {
        \App\Services\CityReferendums::openDue($user->gradeRelation);
        $referendum = \App\Services\ReferendumActivity::waiting($user);
        $url = $referendum ? \App\Services\ReferendumActivity::url($referendum, $user) : null;

        return collect($referendum ? [[
            'required' => \App\Services\ReferendumActivity::as($user->gradeRelation, $referendum) === 'required',
            'title' => __(str_contains($url, 'read=') ? 'referendums.to_think' : 'cityhall.vote_on', ['question' => $referendum->title()]),
            'url' => $url,
            'date' => optional($referendum->end_date)->toDateString(),
        ]] : []);
    }

    /** In the months about another cause: whoever donates already can change their charity, or stay with it (DonationService::invitation()). */
    private function charity($user): array
    {
        return \App\Services\DonationService::invitation($user) ? [[
            'required' => false,
            'title' => __('npos.another_charity'),
            'url' => route('bank.transfer', ['to' => 'donation']),
            'date' => now()->endOfMonth()->toDateString(),
        ]] : [];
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
                $category = $type === 'engagement' ? __('badges.engagement') : 'FinHero';
                $level = __('badges.js.' . $levels . '.' . strtolower($earned));
                $out[] = [
                    'type'    => $type,
                    'name'    => $level === $category ? $category : "$category ($level)", // «FinHero» is also one of its levels
                    // the medal itself (profile.partials.badge-medals), as on the Badges tab
                    'symbol'  => '#m-' . strtolower($earned),
                    'month'   => $month->copy()->locale(app()->getLocale())->monthYear(),
                    'message' => __('badges.dashboard_' . $type),
                ];
            }
        } catch (\Throwable $e) {}

        return $out;
    }

    private function moodSummary($user): ?array
    {
        if (!\App\Services\CityMood::asks($user) || \App\Services\CityMood::hiddenFromViewer($user)) {
            return null;
        }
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
                'city_mood' => ($city = $mood->thisMonth($user)) ? $this->moodLabel($city) : null,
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
            // not the ones the student threw away; the notice names the newest one to read and opens it
            $new = Mailbox::where('student_id', $user->id)->where('read', 0)->whereIn('type', ['primary', 'starred'])->latest('id')->get();
            $latest = $new->first();

            return ['unread' => $new->count(), 'latest' => $latest?->subject,   // in the reader's language
                'url' => route('profile.mailbox') . ($latest ? '#' . $latest->type . '/' . base64_encode((string) $latest->id) : '')];
        } catch (\Throwable $e) {
            return ['unread' => 0, 'latest' => null, 'url' => route('profile.mailbox')];
        }
    }

    private function recentMonths(): array
    {
        $out = [];
        $now = Carbon::now()->startOfMonth();

        for ($i = 0; $i < 6; $i++) {
            $m = (clone $now)->subMonths($i);
            $out[] = ['value' => $m->format('Y-m'), 'label' => $m->copy()->locale(app()->getLocale())->monthYear()];
        }

        return $out;
    }
}
