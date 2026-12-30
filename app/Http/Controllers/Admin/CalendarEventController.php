<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CalendarEvent;
use App\Models\SchoolClass;
use App\Services\CalendarSync;
use App\Support\AdminCalendar;
use Carbon\Carbon;
use Illuminate\Http\Request;

/**
 * What the Admin calendar saves (/api/admin/calendar-events): a notice, or the days of an activity and whether it is
 * Required. Everybody only in the classes they look after (App\Support\AdminCalendar::mayChange, 2026-12-30): until then a
 * tutor could change the activities of any class, also of another school.
 */
class CalendarEventController extends Controller
{
    /** The events that haven't ended, of one class (?class=) or of all of them. */
    public function getEvents(Request $request)
    {
        $events = AdminCalendar::of(CalendarEvent::query(), $request->user())
            ->whereDate('end', '>=', Carbon::today())
            ->when($request->class, fn ($q, $class) => $q->where('classId', $class))
            ->orderBy('start')->get();

        return response()->json($events);
    }

    /** A notice for a class. */
    public function storeEvent(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'activitys' => 'nullable|integer',
            'activityType' => 'nullable|integer',
            'class' => 'nullable|string|max:255',
        ] + $this->rules());
        $class = SchoolClass::find($data['class'] ?? null);

        $event = new CalendarEvent([
            // its class's school, also when every school is being managed at once: without it, it was on no school's calendar
            'sid' => $class->sid ?? session('selected_school'),
            'title' => $data['title'],
            'activitys' => $data['activitys'] ?? null,
            'activityType' => $data['activityType'] ?? null,
            'start' => $data['start'],
            'end' => $data['end'],
            'description' => $data['description'] ?? null,
            'backgroundColor' => $data['backgroundColor'] ?? null,
            'borderColor' => $data['borderColor'] ?? null,
            'classId' => $data['class'] ?? null,
            // only a notice: nobody can complete what is added here, so it never counts
            // as required or optional (App\Services\CalendarSync, 2026-11-15)
            'position' => null,
            'repeatActivity' => $data['repeat_activity'] ?? false,
        ]);
        abort_unless(AdminCalendar::mayChange($request->user(), $event), 403);
        $event->save();

        return response()->json($event, 201);
    }

    /** A notice, or an activity's days and whether it is Required. */
    public function updateEvent(Request $request, $id)
    {
        $event = CalendarEvent::findOrFail($id);
        abort_unless(AdminCalendar::mayChange($request->user(), $event), 403);
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'class' => 'nullable|string|max:255',
            'position' => 'nullable|string|max:255',
        ] + $this->rules());

        // A notice stays one. Another screen's activity keeps its name and class (its
        // screen finds it by them), and its new days and position reach that screen
        // too (App\Services\CalendarSync, 2026-11-15).
        $notice = CalendarSync::isNotice($event);
        $position = $notice ? null : (in_array($data['position'] ?? null, ['required', 'optional'], true) ? $data['position'] : $event->position);

        $event->fill([
            'title' => $notice ? $data['title'] : $event->title,
            'start' => $data['start'],
            'end' => $data['end'],
            'description' => $data['description'] ?? null,
            'backgroundColor' => $data['backgroundColor'] ?? null,
            'borderColor' => $data['borderColor'] ?? null,
            'classId' => $notice ? ($data['class'] ?? $event->classId) : $event->classId,
            'position' => $position,
            'repeatActivity' => $data['repeat_activity'] ?? $event->repeatActivity,
        ]);
        // a notice can go to another class: one of theirs too
        abort_unless(!$notice || AdminCalendar::mayChange($request->user(), $event), 403);
        $event->save();
        if (!$notice && $position) {
            CalendarSync::updated($event, $position, Carbon::parse($data['start']), Carbon::parse($data['end']));
        }

        return response()->json($event);
    }

    /** Off the calendar, and off its screen too: for a whole grade's, from every class of it (CalendarSync). */
    public function deleteEvent(Request $request, $id)
    {
        if ($request->confirm_code != $request->delete_code) {
            return back()->with('error', 'Confirmation code does not match.');
        }
        $event = CalendarEvent::findOrFail($id);
        abort_unless(AdminCalendar::mayChange($request->user(), $event), 403);
        CalendarSync::deleted($event);
        CalendarEvent::where('id', $event->id)->delete();

        return response()->json(['message' => 'Event deleted successfully']);
    }

    /** What a notice and an activity share. */
    private function rules(): array
    {
        return [
            'start' => 'required|date',
            'end' => 'required|date|after_or_equal:start',
            'description' => 'nullable|string',
            'backgroundColor' => 'nullable|string|max:20',
            'borderColor' => 'nullable|string|max:20',
            'repeat_activity' => 'nullable|boolean',
        ];
    }
}
