<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\BankAccount;
use App\Services\LearningActivities;
use App\Services\MonthlyPurchase;
use App\Support\Bubble;
use App\Support\Cases;
use App\Support\Cost;
use App\Support\Dominoes;
use App\Support\Freedom;
use App\Support\Hours;
use App\Support\Hybrid;
use App\Support\Later;
use App\Support\Learning;
use App\Support\Level;
use App\Support\Machines;
use App\Support\Mine;
use App\Support\Monthly;
use App\Support\Pact;
use App\Support\Patents;
use App\Support\PlacePicture;
use App\Support\Shares;
use App\Support\Swan;
use App\Support\Tariffs;
use App\Support\TradeRoutes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/**
 * Holistonomy: how everything in the economy is connected (Daniel, 2026-12-23: "Can you put a globe in the
 * city map? and add this activity there? We could make a combinated name between economy and holistic, like
 * holistonomy?"). It began as the domino effect; since 2026-12-25 it is a menu of games ("pueden hacer más,
 * puedes presentarlo como juegos con sus nombres, el primero sería este que creaste"), each one an activity
 * that can be given to a class (App\Support\Learning, App\Services\LearningActivities).
 */
class HolistonomyController extends Controller
{
    public function __construct(private LearningActivities $activities)
    {
    }

    /** The games of the student's level, and any other their class has now or they have done. */
    public function index()
    {
        $user = Auth::user();
        $level = Level::order($user);
        $all = Learning::all('game');
        $states = $this->activities->states($user, array_keys($all));
        $games = collect($all)->each(fn ($game) => $game->state = $states[$game->key])
            ->filter(fn ($game) => !$level || in_array($level, $game->levels, true) || $game->state->position || $game->state->done);

        $parts = collect(Learning::PARTS)->map(fn ($keys) => $games->only($keys))->filter->isNotEmpty();

        return view('education.holistonomy.index', ['games' => $games, 'parts' => $parts, 'image' => PlacePicture::url('holistonomy')]);
    }

    public function game(string $game)
    {
        $one = Learning::get('game-' . $game);
        abort_unless($one, 404);
        if ($game === 'monthly' && (int) Auth::user()->role === 4 && !BankAccount::where('student_id', Auth::id())->exists()) {
            return redirect()->route('bank.index'); // the bank pays for it: the account first
        }

        return view('education.holistonomy.' . $game, ['one' => $one, 'state' => $this->activities->state(Auth::user(), $one->key)] + $this->{$game}());
    }

    /** A piece of a game done: a row of dominoes, a product, a situation... Only a student's is kept. */
    public function piece(Request $request, string $game)
    {
        $key = 'game-' . $game;
        abort_unless(Learning::get($key), 404);
        $data = $request->validate(['piece' => ['required', 'string', 'in:' . implode(',', Learning::pieces($key))], 'right' => ['nullable', 'boolean']]);
        $user = Auth::user();
        $state = (int) $user->role === 4 ? $this->activities->piece($user, $key, $data['piece'], (bool) ($data['right'] ?? true)) : $this->activities->state($user, $key);

        return response()->json(['count' => $state->count, 'needs' => $state->needs, 'done' => $state->done, 'pieces' => $state->pieces]);
    }

    /** A treat every month: the bank gets the student's standing order, or its change, and with that the game is done. */
    public function order(Request $request, MonthlyPurchase $purchases)
    {
        $one = Learning::get('game-monthly');
        $user = Auth::user();
        $state = $this->activities->state($user, $one->key);
        abort_unless((int) $user->role === 4 && (in_array(Level::order($user), $one->levels, true) || $state->position), 403);
        $data = $request->validate(['option' => ['required', Rule::in(array_keys(MonthlyPurchase::OPTIONS))]]);
        $bank = BankAccount::where('student_id', $user->id)->firstOrFail();

        [$what, $order] = $purchases->choose($user, $bank, $data['option']);
        $state = $this->activities->piece($user, $one->key, 'end');

        return response()->json(['count' => $state->count, 'needs' => $state->needs, 'done' => $state->done, 'result' => Monthly::result($what, $order), 'ok' => $what !== 'failed']);
    }

    /** The domino effect: the student chooses a product, sees what happens to it and guesses what falls next. */
    private function domino(): array
    {
        return [
            'chains' => Dominoes::all(!Hybrid::on()),
            'groups' => Dominoes::groups(),
            'globe' => PlacePicture::url('holistonomy', 'globe'),
        ];
    }

    /** The trade routes: a shop orders a product and the student buys its parts around the world. */
    private function routes(): array
    {
        return ['game' => TradeRoutes::all(Level::order(Auth::user()))];
    }

    /** Open or protect?: the student moves a tariff and sees who wins and who loses. */
    private function tariff(): array
    {
        return ['cases' => Tariffs::all()];
    }

    /** Behind a share: news arrives and the student says which of nine companies go up and which go down. */
    private function share(): array
    {
        return ['news' => Shares::all(), 'companies' => Shares::companies(), 'buys' => Shares::buys()];
    }

    /** The patent: one medicine and three decisions, the inventor's, a country's and the world's. */
    private function patent(): array
    {
        return ['acts' => Patents::all()];
    }

    /** From the mine to the brand: fifty years of a poor country that has copper. */
    private function mine(): array
    {
        return ['game' => Mine::all(), 'rungs' => Mine::rungs()];
    }

    /** The pact: two cafés agree on the same price every month, and each one may cheat. */
    private function pact(): array
    {
        return ['game' => Pact::all(Level::order(Auth::user()))];
    }

    /** What is your hour worth?: the student counts their week, prices an hour and makes it give more. */
    private function hours(): array
    {
        return ['game' => Hours::all(Auth::user(), Level::order(Auth::user()))];
    }

    /** What do you give up?: opportunity cost, step by step, with the student's own hour. */
    private function cost(): array
    {
        return ['game' => Cost::all(Auth::user(), Level::order(Auth::user()))];
    }

    /** Did you see it coming?: five days without banks, on a copy of the student's account, and the black swan. */
    private function swan(): array
    {
        return ['game' => Swan::all(Auth::user(), Level::order(Auth::user()))];
    }

    /** A treat every month: a purchase that the bank repeats, chosen after seeing what it comes to. */
    private function monthly(): array
    {
        return ['game' => Monthly::all(Auth::user())];
    }

    /** The broken bus stop: who pays for it, what it comes to in a year and what else that money buys. */
    private function stop(): array
    {
        return ['game' => Cases::all('stop')];
    }

    /** Does it prove it?: whether cleaning New York's trains lowered crime, and how one could know. */
    private function proof(): array
    {
        return ['game' => Cases::all('proof')];
    }

    /** Now or later?: the student resists six offers and then governs a country for four years. */
    private function later(): array
    {
        return ['game' => Later::all(Level::order(Auth::user()))];
    }

    /** Financial freedom: how many months one could live on what is saved, in a life with real prices and in Zedville. */
    private function freedom(): array
    {
        return ['game' => Freedom::all(Auth::user(), Level::order(Auth::user()))];
    }

    /** The bubble: a coin that does nothing goes up every week, until it bursts. */
    private function bubble(): array
    {
        return ['game' => Bubble::all(Level::order(Auth::user()))];
    }

    /** What about my job?: eight inventions that people feared, from the first wheel to artificial intelligence. */
    private function machines(): array
    {
        return ['game' => Machines::all(Level::order(Auth::user()))];
    }
}
