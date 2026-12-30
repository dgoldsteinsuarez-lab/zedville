<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Support\ClassColor;
use App\Support\ClassLabel;
use App\Support\Reach;

/**
 * Admin screen for the High (Spending) Budget Activity position: which
 * class has it required/optional, surfaced on the calendar. Extracted
 * out of AdminEducationController (planning.md Phase 3 #4) - fully
 * self-contained. Structurally identical to MbaPositionController,
 * just keyed by activity_key 'hba_position' / calendar title "Spending
 * budget activity".
 */
class HighBudgetActivityController extends Controller
{
    public function high_budget_activity()
    {
        $userId = Auth::id();
        $sid = session('selected_school');

        $positionQuery = DB::table('mba_position')
            ->where('user_id', $userId)
            ->where('activity_key', 'hba_position');

        if ($sid) {
            $positionQuery->where('sid', $sid);
        } else {
            $positionQuery->whereNull('sid');
        }

        $position = $positionQuery->first();

        $classes = ClassLabel::classes($sid);

        $mbaList = DB::table('mba_position as mp')
            ->leftJoin('school_domains as sd', 'mp.sid', '=', 'sd.id')
            ->leftJoin('classes as c', function ($join) {
                $join->on('mp.cid', '=', 'c.id')
                    ->on('mp.sid', '=', 'c.sid');
            })
            ->leftJoin('grades as cg', 'cg.id', '=', 'c.grade_id')
            ->where('mp.user_id', $userId)
            ->where('mp.activity_key', 'hba_position')
            ->tap(fn ($q) => Reach::keep($q, 'mp.cid', 'class'))
            ->when($sid, function ($q) use ($sid) {
                $q->where('mp.sid', $sid);
            }, function ($q) {
                $q->whereNull('mp.sid');
            })
            ->select(
                'mp.*',
                'sd.school_name',
                'sd.id as school_id',
                'c.name as class_name',
                'cg.name as class_grade_name',
                'c.classCode'
            )
            ->orderByDesc('mp.id')
            ->get();

        return view('admin.education.high-budget-activity', compact('position', 'classes', 'mbaList'));
    }

    public function hba_position(Request $request)
    {
        $request->validate([
            'cid' => ['required'], // without a class it was kept, and reached nobody
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ], ['cid.required' => 'Choose the class.']);

        $userId = Auth::id();
        $position = $request->input('position');
        $cid = $request->input('cid');
        $id = $request->id;
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $required = $position === 'required' ? 1 : 0;
        $optional = $position === 'optional' ? 1 : 0;

        $sid = session()->has('selected_school') ? session('selected_school') : null;

        // one a class, whoever gave it: it only looked at the admin's own, so two admins could give two (2026-12-22)
        $duplicate = DB::table('mba_position')
            ->where('activity_key', 'hba_position')
            ->where('cid', $cid)
            ->when($id, function ($q) use ($id) {
                $q->where('id', '!=', $id);
            })
            ->first();

        if ($duplicate) {
            return back()->with('error', 'This class already has an MBA Position.');
        }

        if ($id) {
            Reach::keep(DB::table('mba_position'), 'cid', 'class')
                ->where('id', $id)
                ->update([
                    'sid' => $sid,
                    'cid' => $cid,
                    'required' => $required,
                    'optional' => $optional,
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                    'updated_at' => now(),
                ]);
        } else {
            DB::table('mba_position')->insert([
                'user_id' => $userId,
                'activity_key' => 'hba_position',
                'sid' => $sid,
                'cid' => $cid,
                'required' => $required,
                'optional' => $optional,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // The event belongs to the class's own school - saving while managing
        // "all schools" used to add a second copy of it (2026-10-25).
        $eventSid = $sid ?: DB::table('classes')->where('id', $cid)->value('sid');

        $calendarEvent = DB::table('calendar_events')
            ->where('sid', $eventSid)
            ->where('classId', $cid)
            ->where('title', 'Spending budget activity')
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->first();

        // See MbaPositionController - FullCalendar's end is exclusive, +1
        // day so an admin-picked end_date is still shown as included.
        $calendarStart = $startDate ? \Carbon\Carbon::parse($startDate)->startOfDay() : now();
        $calendarEnd = $endDate ? \Carbon\Carbon::parse($endDate)->addDay()->startOfDay() : now();

        if ($calendarEvent) {
            DB::table('calendar_events')
                ->where('id', $calendarEvent->id)
                ->update([
                    'position' => $position,
                    'activitys' => 1,
                    'backgroundColor' => ClassColor::hex((int) $cid),
                    'borderColor' => ClassColor::hex((int) $cid),
                    'start' => $calendarStart,
                    'end' => $calendarEnd,
                    'updated_at' => now(),
                ]);
        } else {
            DB::table('calendar_events')->insert([
                'sid' => $eventSid,
                'classId' => $cid,
                'title' => 'Spending budget activity',
                'description' => 'This is Spending budget activity',
                'position' => $position,
                'activitys' => 1,
                'repeatActivity' => '0',
                'backgroundColor' => ClassColor::hex((int) $cid),
                'borderColor' => ClassColor::hex((int) $cid),
                'start' => $calendarStart,
                'end' => $calendarEnd,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return back()->with('success', 'High Budget Position updated successfully!');
    }
}
