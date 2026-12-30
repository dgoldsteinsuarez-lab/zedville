<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ClassMonths;
use App\Support\AdminLevel;
use App\Support\ClassLabel;
use Illuminate\Http\Request;

/**
 * What the classes chosen in a form that gives something already have, month by month, with what the Automation will give them
 * (Daniel, 2026-12-30): the piece of page that public/asset/admin/js/zv-admin.js puts under the form (App\Services\ClassMonths).
 */
class ClassMonthsController extends Controller
{
    /** With more classes than these, one has to be chosen: a page with fifty would say nothing. */
    private const MOST = 12;

    /** ?class=6 or 6,8; ?grade=4; or ?every=1, every class of the level in the school being managed. ?month=2027-03, the one to open. */
    public function __invoke(Request $request)
    {
        $ids = array_filter(array_map('intval', explode(',', (string) $request->query('class'))));
        $grade = (int) $request->query('grade');
        abort_unless($ids || $grade || $request->boolean('every'), 404);

        $classes = ClassLabel::inOrder($request->user()->classesInReach()->with('grade.level')
            ->when($ids, fn ($q) => $q->whereIn('classes.id', $ids))
            ->when(!$ids && $grade, fn ($q) => $q->where('classes.grade_id', $grade))
            ->when(!$ids && !$grade && AdminLevel::id(), fn ($q, $level) => $q->whereHas('grade', fn ($g) => $g->where('grade_level_id', $level)))
            ->limit(self::MOST + 1)->get());
        if ($classes->isEmpty()) {
            return response('');
        }

        return response()->view('admin.partials.class-months', $classes->count() > self::MOST ? ['classes' => $classes, 'months' => null]
            : ['classes' => $classes, 'months' => ClassMonths::of($classes), 'open' => (string) $request->query('month')])
            ->header('Cache-Control', 'private, no-store');
    }
}
