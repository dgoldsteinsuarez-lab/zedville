<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Services\Elections;
use App\Services\LearningActivities;
use App\Support\Kiosk;
use App\Support\Learning;
use App\Support\Level;
use App\Support\PlacePicture;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * The Kiosk of Civic Plaza (Daniel, 2026-12-29): the newspapers of Zedland and the tricks they use (App\Support\Kiosk).
 * Each activity can be given to a class (App\Support\Learning, kind "news"); its stories are its pieces.
 */
class KioskController extends Controller
{
    public function __construct(private LearningActivities $activities)
    {
    }

    public function index()
    {
        $user = Auth::user();
        $all = Learning::all('news');
        $states = $this->activities->states($user, array_keys($all));
        $event = Elections::of($user);

        return view('education.kiosk.index', [
            'activities' => collect($all)->each(fn ($one) => $one->state = $states[$one->key]),
            'found' => Kiosk::found(collect($states)->flatMap(fn ($state) => $state->pieces)->all()),
            'image' => PlacePicture::url('kiosk'),
            'event' => $event, 'result' => $event ? Elections::result($event) : null,
        ]);
    }

    /** The elections: their campaign, when the class has them; afterwards, the class's result. The staff see the campaign. */
    public function election()
    {
        $user = Auth::user();
        $event = Elections::of($user);
        if ((int) $user->role === 4 && !$event) {
            return redirect()->route('kiosk.index');
        }
        $open = !$event || Elections::isOpen($event);
        $one = Learning::get(Elections::KEY);

        return view('education.kiosk.election', [
            'one' => $one, 'state' => $this->activities->state($user, $one->key), 'event' => $event, 'open' => $open,
            'voted' => $event && Elections::hasVoted($user, $event), 'result' => $event && !$open ? Elections::result($event) : null,
            'pay' => Elections::pay($user),
            'pictures' => collect(Kiosk::PARTIES)->map(fn ($party, $key) => PlacePicture::url('kiosk', 'candidate-' . $key)),
        ]);
    }

    /** The vote, once, and nobody is told which. */
    public function vote(Request $request, Elections $elections)
    {
        $data = $request->validate(['vote' => ['required', 'string', 'in:' . implode(',', Elections::VOTES)]]);
        $user = Auth::user();
        if ((int) $user->role === 4) {
            $elections->vote($user, $data['vote']);
        }
        $state = $this->activities->state($user, Elections::KEY);

        return response()->json(['count' => $state->count, 'needs' => $state->needs, 'done' => $state->done]);
    }

    public function play(string $activity)
    {
        $one = Learning::get('news-' . $activity);
        abort_unless($one, 404);
        $user = Auth::user();
        $bias = isset(Kiosk::BIAS[$activity]);

        return view('education.kiosk.' . ($bias ? 'bias' : 'line'), [
            'one' => $one, 'activity' => $activity, 'state' => $this->activities->state($user, $one->key),
            'stories' => $bias ? Kiosk::stories($activity) : Kiosk::topics($activity),
            // Junior and Rookie also read the question that finds each trick, and what each newspaper's party says
            'help' => in_array(Level::order($user), [1, 2], true),
        ]);
    }

    /** A story answered, and whether it was right the first time. Only a student's is kept. */
    public function piece(Request $request, string $activity)
    {
        $key = 'news-' . $activity;
        abort_unless(Learning::get($key), 404);
        $data = $request->validate(['piece' => ['required', 'string', 'in:' . implode(',', Learning::pieces($key))], 'right' => ['nullable', 'boolean']]);
        $user = Auth::user();
        $state = (int) $user->role === 4 ? $this->activities->piece($user, $key, $data['piece'], (bool) ($data['right'] ?? true)) : $this->activities->state($user, $key);

        return response()->json(['count' => $state->count, 'needs' => $state->needs, 'done' => $state->done]);
    }
}
