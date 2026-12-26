<?php

namespace App\Http\Controllers;

use App\Models\SchoolDomain;
use App\Models\User;
use App\Services\PersonalData;
use App\Support\Hybrid;
use Illuminate\Http\Request;

/**
 * Everything Zedville keeps about one person, to read, print or take away as a file (App\Services\PersonalData): the
 * student opens it in Settings, so no family needs to ask for it; the school can also open it in Admin > Users > Students.
 */
class PersonalDataController extends Controller
{
    /** The student's own page. Someone who looks at Zedville as the student sees what the school may see. */
    public function own(Request $request)
    {
        return self::page($request, $request->user(), !$request->session()->has('impersonator_id'), Hybrid::on() ? 'en' : app()->getLocale());
    }

    /** @param bool $own with what only the student may see: the votes and the moods */
    public static function page(Request $request, User $person, bool $own, string $language)
    {
        $asked = $request->query('lang');
        app()->setLocale(is_string($asked) && array_key_exists($asked, config('zedville.languages')) ? $asked : $language);
        $data = app(PersonalData::class)->of($person, $own);
        $private = ['X-Robots-Tag' => 'noindex, nofollow', 'Cache-Control' => 'no-store, private'];

        if ($request->boolean('file')) {
            return response()->json($data, 200, $private + ['Content-Disposition' => 'attachment; filename="zedville-' . $person->id . '.json"'],
                JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }

        // in one language, also for a student of a hybrid class
        return Hybrid::without(fn () => response()->view('privacy.person', [
            'person' => $person, 'data' => $data, 'school' => SchoolDomain::find($person->sid)?->school_name,
        ], 200, $private));
    }

    /** One value of the database as people read it: a letter without its tags, a list with its accents. */
    public static function readable($value): string
    {
        $text = trim((string) $value);
        if (preg_match('/^[\[{]/', $text) && ($list = json_decode($text, true)) !== null) {
            return json_encode($list, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }

        return preg_match('~</?[a-z][^>]*>~i', $text) ? trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags(str_replace('<', ' <', $text)), ENT_QUOTES | ENT_HTML5))) : $text;
    }
}
