<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\LearningActivities;
use App\Support\Hybrid;
use App\Support\Learning;
use App\Support\StudentLanguage;
use App\Support\Talks;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * The Language School (Daniel, 2026-12-28: «esto se pondrá en un enlace en la escuela, para todos los idiomas, bajo
 * escuela de idiomas … Todos los niveles pueden acceder»): conversations about money to read in any of the four
 * languages, in simple words or as people really say it (App\Support\Talks). A student begins with the language and
 * the level of their class, and with simple words in any other language; both can be changed on the page, and the
 * links carry along what was chosen (?lang=es&level=easy).
 * A conversation given to a class is done in whichever language and level it is read.
 */
class TalksController extends Controller
{
    public function __construct(private LearningActivities $activities)
    {
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $all = Learning::all('talk');
        $states = $this->activities->states($user, array_keys($all));

        return view('education.academy.talks.index', $this->chosen($request, $user) + [
            'talks' => collect($all)->each(fn ($one) => $one->state = $states[$one->key]),
        ]);
    }

    public function talk(Request $request, string $scene)
    {
        $one = Learning::get('talk-' . $scene);
        abort_unless($one, 404);
        $user = Auth::user();
        $chosen = $this->chosen($request, $user);
        $site = app()->getLocale();

        return view('education.academy.talks.talk', $chosen + [
            'one' => $one, 'scene' => $scene, 'state' => $this->activities->state($user, $one->key),
            'play' => Talks::play($scene, $chosen['level']),
            // under each line: the page's language for whoever practises another one, English in a hybrid class
            'help' => $chosen['lang'] !== $site ? $site : (Hybrid::on() ? 'en' : ''),
        ]);
    }

    /** A decision taken: 1, 2 or 3, and whether it was right the first time. Only a student's is kept. */
    public function piece(Request $request, string $scene)
    {
        $key = 'talk-' . $scene;
        abort_unless(Learning::get($key), 404);
        $data = $request->validate(['piece' => ['required', 'string', 'in:' . implode(',', Learning::pieces($key))], 'right' => ['nullable', 'boolean']]);
        $user = Auth::user();
        $state = (int) $user->role === 4 ? $this->activities->piece($user, $key, $data['piece'], (bool) ($data['right'] ?? true)) : $this->activities->state($user, $key);

        return response()->json(['count' => $state->count, 'needs' => $state->needs, 'done' => $state->done]);
    }

    /**
     * The language, the level, and the level only if the student has chosen it ($asked): until then a language that isn't
     * the page's opens in simple words.
     *
     * @return array{lang: string, level: string, asked: ?string, languages: array<string, string>}
     */
    private function chosen(Request $request, User $user): array
    {
        $languages = config('zedville.languages');
        $lang = $request->query('lang');
        $lang = is_string($lang) && isset($languages[$lang]) ? $lang : app()->getLocale();
        $asked = in_array($request->query('level'), Talks::LEVELS, true) ? $request->query('level') : null;
        // whoever reads Zedville as it is written gets the conversations in that language that way too
        $native = $lang === app()->getLocale() && StudentLanguage::of($user)['level'] === 'standard';

        return ['languages' => $languages, 'lang' => $lang, 'asked' => $asked, 'level' => $asked ?? ($native ? 'full' : 'easy')];
    }
}
