<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\AdminLevel;
use App\Support\LevelFeatures;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Admin > level > Level features (App\Support\LevelFeatures): what the level
 * has switched on - the loan requests, the credit card, Zed Directo's deposit,
 * choosing the health plan and the youth tax. The same for every school, so
 * only a Super Admin changes it; everyone else sees it.
 */
class LevelFeaturesController extends Controller
{
    public function index()
    {
        $level = AdminLevel::current();
        abort_unless($level, 404);

        return view('admin.level-features.index', [
            'level' => $level,
            'features' => LevelFeatures::forLevel($level),
            'canEdit' => Auth::user()->isSuperAdmin(),
        ]);
    }

    public function update(Request $request)
    {
        $level = AdminLevel::current();
        abort_unless($level && Auth::user()->isSuperAdmin(), 403);
        $data = $request->validate(['on' => ['nullable', 'array'], 'on.*' => ['string']]);
        LevelFeatures::save($level, $data['on'] ?? []);

        return back()->with('success', 'Level features saved for ' . $level->name . '.');
    }
}
