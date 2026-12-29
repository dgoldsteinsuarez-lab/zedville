<?php

namespace App\Http\Controllers;

use App\Models\LearningProgress;
use App\Models\User;
use App\Services\Investments;
use App\Services\LearningActivities;
use App\Support\Hybrid;
use App\Support\Learning;
use App\Support\Level;
use App\Support\Market;
use App\Support\MarketNews;
use App\Support\Money;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * The bank's «Invest» tab (Daniel, 2026-12-29): seven places - six companies and gold - and the student's money in them,
 * drawn as baskets with eggs, with the piece of news that moves the prices now (App\Services\Investments, App\Support\Market). With its two activities,
 * «Your first investment» and «Market news» (App\Support\MarketNews), which also open for whoever can't invest yet.
 */
class InvestController extends Controller
{
    public function __construct(private LearningActivities $activities)
    {
    }

    public function index()
    {
        $user = Auth::user();
        if (!Investments::tab($user)) {
            return redirect()->route('bank.index');
        }
        // the dividends of today, for whoever comes in before the night's job
        Investments::payDue($user);
        $real = Investments::portfolio($user);
        $practice = !$real['places'];
        $basket = $practice ? Investments::portfolio($user, true) : $real;
        $now = MarketNews::now($user);

        return view('bank.invest.index', [
            'user' => $user,
            'now' => $now,
            'seen' => $this->activities->state($user, 'invest-news')->pieces,
            'practice' => $practice,
            'basket' => $basket,
            'offered' => Investments::offered($user),
            'room' => Investments::room($user),
            'places' => $this->places($user, $basket, $practice),
        ]);
    }

    /** The seven places, each with its price, what the news has done to it and a year of prices for its panel. */
    private function places(User $user, array $basket, bool $practice): array
    {
        $pace = Market::pace($user);
        $period = Market::period($pace);
        $places = [];
        foreach (Market::PLACES as $place => [, $yield, $kind, , $icon]) {
            $price = Market::price($place, $pace);
            $places[$place] = (object) [
                'kind' => $kind,
                'icon' => \App\Support\Icon::url($icon),
                'price' => $price,
                'change' => round(100 * ($price / Market::start($place, $pace, $period) - 1), 1),
                'dividend' => round($price * $yield, 2),
                'own' => $basket['places'][$place] ?? null,
                'eggs' => $basket['eggs'][$place] ?? 0,
                'share' => $basket['shares'][$place] ?? 0,
                'chart' => $this->chart($place, $pace),
            ];
        }

        return $places;
    }

    /** A price every five days for a year, and the news that came in it. */
    private function chart(string $place, string $pace): array
    {
        $today = Carbon::today();
        $points = [];
        for ($ago = 365; $ago >= 0; $ago -= 5) {
            $day = $today->copy()->subDays($ago);
            $points[] = [$day->toDateString(), Market::price($place, $pace, $day)];
        }
        $news = [];
        for ($period = Market::period($pace, $today->copy()->subYear()) + 1, $last = Market::period($pace, $today); $period <= $last; $period++) {
            $news[] = [Market::begins($pace, $period)->toDateString(), Market::story($pace, $period), Market::moves(Market::story($pace, $period))[$place]];
        }

        return ['points' => $points, 'news' => $news];
    }

    public function buy(Request $request)
    {
        $data = $request->validate(['zeds' => 'required|array', 'zeds.*' => 'nullable|integer|min:0|max:1000000', 'from' => 'required|string|max:20']);
        $error = app(Investments::class)->buy(Auth::user(), $data['zeds'], $data['from']);
        if ($error) {
            return redirect()->route('invest.index')->with('error', $this->message($error));
        }

        return redirect()->route('invest.index')->with('success', e(__('flash.invest_bought', ['amount' => Money::said((float) array_sum($data['zeds']))])));
    }

    public function practise(Request $request)
    {
        $data = $request->validate(['zeds' => 'required|array', 'zeds.*' => 'nullable|integer|min:0|max:1000000']);
        $error = $this->isStudent() ? app(Investments::class)->practise(Auth::user(), $data['zeds']) : null;
        if ($request->expectsJson()) {
            return $error ? response()->json(['error' => $this->message($error)], 422) : response()->json(['ok' => true]);
        }

        return redirect()->route('invest.index')->with($error ? 'error' : 'success', $error ? $this->message($error) : e(__('flash.invest_practised')));
    }

    public function sell(Request $request)
    {
        $data = $request->validate(['place' => 'required|in:' . implode(',', array_keys(Market::PLACES)), 'part' => 'required|in:half,all']);
        $before = Investments::portfolio(Auth::user())['places'][$data['place']]['value'] ?? 0;
        $error = app(Investments::class)->sell(Auth::user(), $data['place'], $data['part'] === 'half');
        if ($error) {
            return redirect()->route('invest.index')->with('error', $this->message($error));
        }

        return redirect()->route('invest.index')->with('success', e(__('flash.invest_sold', ['amount' => Money::said(round($before * ($data['part'] === 'half' ? .5 : 1) - Investments::FEE, 2))])));
    }

    // ── The two activities ──────────────────────────────────────────

    public function start()
    {
        return $this->activity('invest-start', ['game' => MarketNews::start(Auth::user())]);
    }

    public function news()
    {
        return $this->activity('invest-news', ['game' => MarketNews::all(Auth::user())]);
    }

    private function activity(string $key, array $data)
    {
        $user = Auth::user();

        return view('bank.' . str_replace('-', '.', $key), $data + ['one' => Learning::get($key), 'state' => $this->activities->state($user, $key),
            'back' => Investments::tab($user) ? [route('invest.index'), __('invest.to_baskets')] : [route('bank.index'), __('invest.back')]]);
    }

    /** An activity has got to its end. The news keeps which one it was, so the next is new. */
    public function piece(Request $request, string $activity)
    {
        $key = 'invest-' . $activity;
        abort_unless(Learning::get($key), 404);
        $user = Auth::user();
        $piece = $activity === 'news' ? MarketNews::now($user)->piece : 'end';
        $state = $this->isStudent() ? $this->activities->piece($user, $key, $piece) : $this->activities->state($user, $key);

        return response()->json(['count' => $state->count, 'needs' => $state->needs, 'done' => $state->done, 'pieces' => $state->pieces]);
    }

    private function isStudent(): bool
    {
        return (int) Auth::user()->role === 4;
    }

    /** Why it didn't happen, in the student's language. */
    private function message(string $error): string
    {
        return match ($error) {
            'invest_amount' => __('flash.invest_amount', ['least' => Money::said(Investments::LEAST)]),
            'invest_each' => __('flash.invest_each', ['least' => Money::said(Investments::EACH)]),
            'insufficient_balance' => __('flash.invest_no_money'),
            default => __('flash.' . $error),
        };
    }
}
