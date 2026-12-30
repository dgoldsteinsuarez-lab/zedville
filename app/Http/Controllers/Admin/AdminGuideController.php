<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GradeLevel;
use App\Models\SchoolDomain;
use App\Models\SchoolForm;
use App\Services\AdminHome;
use App\Services\ClassMonths;
use App\Support\AdminHelp;
use App\Support\AdminMap;
use Illuminate\Http\Request;

/**
 * The pages that explain the Admin (Daniel, 2026-12-30, for «una persona que empieza»): Help, the first page of each level, and
 * what the search box at the top finds. All of them read App\Support\AdminMap, as the menu does.
 */
class AdminGuideController extends Controller
{
    /** «How do I…?», and every page with what it is for. */
    public function help(Request $request)
    {
        return view('admin.help', ['questions' => AdminHelp::for($request->user()), 'groups' => AdminMap::everything($request->user())]);
    }

    /** A level: who it is for, the classes that are in it and everything a class of it can be given. */
    public function level(Request $request, GradeLevel $level)
    {
        $user = $request->user();
        $school = SchoolDomain::find(session('selected_school'));
        // as the home page tells it (auth/partials/login-levels)
        $months = (int) config('zedville.turn_months.' . $level->sort_order, 1);
        $classes = $school ? AdminHome::classes((int) $school->id, $user)->filter(fn ($class) => (int) optional($class->grade)->grade_level_id === (int) $level->id)->values() : collect();
        $about = ($key = array_search((int) $level->sort_order, SchoolForm::LEVELS, true)) ? __('login.levels.items.' . $key, ['years' => round(10 * $months / 12)], 'en') : null;

        return view('admin.level', [
            'level' => $level,
            'about' => $about,
            'turn' => $about && $months > 1 ? __('login.levels.turn', ['months' => $months], 'en') : null,
            'group' => AdminMap::level($level, $user),
            'school' => $school?->id,
            'schoolName' => $school?->school_name,
            'classes' => $classes,
            // what each one has this month and the next ones, the Automation's included (Daniel, 2026-12-30)
            'months' => ClassMonths::of($classes),
        ]);
    }

    /** What the search box looks through, asked the first time it is used: the pages and the questions of Help. */
    public function index(Request $request)
    {
        return response()->json(AdminMap::index($request->user()))->header('Cache-Control', 'private, no-store');
    }

    /** The students and the classes of a search, only those the person may open. */
    public function find(Request $request)
    {
        $words = trim((string) $request->query('q'));

        return response()->json(mb_strlen($words) < 2 ? [] : AdminHome::find($request->user(), mb_substr($words, 0, 60)))->header('Cache-Control', 'private, no-store');
    }
}
