<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\LearningActivities;
use App\Services\PosterWall;
use App\Services\Wardrobe;
use App\Support\CityVisits;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/**
 * A visit of «Discover the city» done (App\Support\CityVisits): the answer about the closet, the favourite poster, an article or a
 * video of the Wellbeing Room, the street of the month. A wrong answer is an answer too: the page says which one it was.
 * Of the Wellbeing Room only the visit is kept, never what the student read there.
 */
class CityVisitController extends Controller
{
    public function __construct(private LearningActivities $activities)
    {
    }

    public function store(Request $request, string $visit)
    {
        $user = Auth::user();
        [$piece, $right] = match ($visit) {
            'closet' => ['end', $this->closet($request, $user)],
            'posters' => [$this->poster($request, $user), true],
            'street' => $this->street($request),
            default => ['end', true],
        };
        $key = 'city-' . $visit;
        $state = (int) $user->role === 4 ? $this->activities->piece($user, $key, $piece, $right) : $this->activities->state($user, $key);

        return response()->json(['done' => $state->done, 'right' => $right]);
    }

    /** Whether the student chose the thing that costs the least per year. */
    private function closet(Request $request, User $user): bool
    {
        $examples = Wardrobe::examples($user);
        $data = $request->validate(['choice' => ['required', 'integer', Rule::in($examples->pluck('id')->all())]]);

        return $examples->firstWhere('id', (int) $data['choice'])->best;
    }

    /** The poster the student likes best: one that hangs today. */
    private function poster(Request $request, User $user): string
    {
        $wall = app(PosterWall::class)->for($user);

        return $request->validate(['choice' => ['required', 'string', Rule::in(array_column($wall, 'ref'))]])['choice'];
    }

    /** @return array{0: string, 1: bool} the street of the month, and whether the answer was its own */
    private function street(Request $request): array
    {
        $street = CityVisits::street();
        abort_unless($street, 404);
        $data = $request->validate(['choice' => ['required', 'integer', Rule::in(CityVisits::options($street->id))]]);

        return [(string) $street->id, (int) $data['choice'] === (int) $street->id];
    }
}
