<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Models\AssignmentExtension;
use App\Models\User;
use App\Services\CalendarSync;
use App\Services\ReferendumActivity;
use App\Support\CalendarTitle;
use App\Support\ClassLabel;
use App\Support\Missions;
use App\Support\MoreTime;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * More time (extensions): a tutor gives one student a later last day for one of the class's activities, with the reason
 * (Admin Roles & Permissions doc §2.3). The student sees that day on the Dashboard, the calendar and the board, what they
 * do until then counts, and they aren't fined before it (App\Support\MoreTime, ActivityFineService).
 */
class AssignmentExtensionController extends Controller
{
    public function index(Request $request)
    {
        $classes = $this->classes($request);
        $students = User::where('role', 4)->whereIn('grade', $classes->pluck('id'))->orderBy('name')->get(['id', 'name', 'nickname', 'grade'])->groupBy('grade');
        $activities = $this->activities($classes->pluck('id'));

        $extensions = AssignmentExtension::whereIn('student_id', $students->flatten(1)->pluck('id'))
            ->where('extended_to', '>=', now()->subMonth())
            ->with(['calendarEvent', 'student:id,name,nickname'])
            ->latest('id')
            ->get();

        // "Give more time" on a student's page comes with both already chosen
        $event = $request->integer('event');
        $chosen = ['event' => $event ? optional($activities->flatten(1)->first(fn ($one) => in_array($event, $one->ids, true)))->id : null,
            'student' => $request->integer('student') ?: null];

        return view('tutor.extensions.index', compact('classes', 'students', 'activities', 'extensions', 'chosen'));
    }

    public function store(Request $request)
    {
        $classes = $this->classes($request);
        $data = $request->validate([
            'student_id' => ['required', 'integer'],
            'calendar_event_id' => ['required', 'integer', 'exists:calendar_events,id'],
            'extended_to' => ['required', 'date', 'after_or_equal:today'],
            'reason' => ['required', 'string', 'min:5', 'max:1000'],
        ], ['extended_to.after_or_equal' => 'The new last day is over already.'], ['calendar_event_id' => 'activity', 'student_id' => 'student', 'extended_to' => 'new last day']);

        abort_unless($request->user()->canManageStudent($data['student_id']), 403);
        $student = User::findOrFail($data['student_id']);
        $event = DB::table('calendar_events')->find($data['calendar_event_id']);
        abort_unless($classes->contains('id', (int) $event->classId), 403);

        $until = Carbon::parse($data['extended_to']);
        $last = (new MoreTime)->last($event);
        $wrong = match (true) {
            (int) $student->grade !== (int) $event->classId => ['calendar_event_id' => 'That activity is of another class: choose one of the student\'s own.'],
            $until->toDateString() <= $last => ['extended_to' => 'The class has until ' . Carbon::parse($last)->format('j F') . ': choose a later day.'],
            default => null,
        };
        if ($wrong) {
            return back()->withErrors($wrong)->withInput();
        }

        AssignmentExtension::create([
            'sid' => $student->sid,
            'calendar_event_id' => $event->id,
            'student_id' => $student->id,
            'original_due' => $event->end,
            'extended_to' => $until,
            'reason' => $data['reason'],
            'granted_by' => $request->user()->id,
        ]);

        return redirect()->route('admin.tutor.extensions.index')
            ->with('success', ($student->nickname ?: $student->name) . ' has until ' . $until->format('j F') . ' for «' . CalendarTitle::forStudent($event->title) . '».');
    }

    /** Given by mistake: the class's last day counts again. */
    public function destroy(Request $request, AssignmentExtension $extension)
    {
        $this->classes($request);
        abort_unless($request->user()->canManageStudent($extension->student_id), 403);
        $extension->delete();

        return redirect()->route('admin.tutor.extensions.index')->with('success', 'Taken back: the class\'s last day counts again.');
    }

    /** The tutor's classes, «Grade 9 · 9A». */
    private function classes(Request $request): Collection
    {
        abort_unless($request->user()->isTutor(), 403);

        return ClassLabel::classes($request->user()->sid)->whereIn('id', $request->user()->tutoredClasses()->pluck('classes.id'))->values();
    }

    /**
     * What more time can be given for, by class: the activities that have begun or begin this month, and those over for less
     * than a month. Each one once, and a month's missions as the choice they are. An exam has its day, a referendum its
     * last day for everybody, and nobody does a notice.
     */
    private function activities(Collection $classIds): Collection
    {
        return DB::table('calendar_events')->whereIn('classId', $classIds->map(fn ($id) => (string) $id))
            ->where('end', '>=', now()->subMonth())->where('start', '<=', now()->endOfMonth())
            ->orderBy('end')->orderBy('id')->get()
            ->reject(fn ($event) => CalendarSync::isNotice($event) || ReferendumActivity::is($event->title) || str_starts_with($event->title, 'exam-'))
            ->groupBy('classId')->map(fn (Collection $events) => $events
                ->groupBy(fn ($event) => (Missions::required($event) ? 'mission' : $event->title) . '|' . Missions::month($event))
                ->map(function (Collection $copies) {
                    $event = $copies->last();

                    return (object) ['id' => (int) $event->id, 'ids' => $copies->pluck('id')->map(fn ($id) => (int) $id)->all(), 'last' => Carbon::parse((new MoreTime)->last($event)),
                        'title' => $copies->pluck('title')->unique()->count() > 1 ? __('engagement.missions_choose') : CalendarTitle::forStudent($event->title)];
                })->values());
    }
}
