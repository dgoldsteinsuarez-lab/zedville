<?php

namespace App\Http\Controllers;

use App\Services\WantsPlanService;
use Illuminate\Http\Request;

/** The student's choice for the month in Spending 4 (the box after the question of the day, 2026-10-31). */
class WantsPlanController extends Controller
{
    public function choose(Request $request)
    {
        // one plan, nothing else (Daniel, 2026-10-31: "solo eligen una actividad de Spending 4")
        $data = $request->validate(['plan_id' => ['required', 'integer']]);
        abort_unless(WantsPlanService::canChoose($request->user()), 409);

        return response()->json(WantsPlanService::choose($request->user(), (int) $data['plan_id']));
    }

    /** No plan this month, the money is for savings (from the Intermediate on, 2026-12-22). */
    public function save(Request $request)
    {
        return response()->json(WantsPlanService::saveInstead($request->user()));
    }

    /** Another day: only in the month the bank account was opened (2026-12-22). */
    public function later(Request $request)
    {
        WantsPlanService::postpone($request->user());

        return response()->json(['ok' => true]);
    }
}
