@extends('layouts.admin')

@section('title', 'More time (extensions)')

@section('content')
@php
    $name = fn ($student) => $student->nickname ? $student->nickname . ' (' . $student->name . ')' : $student->name;
    $day = fn ($date) => $date->format($date->year === now()->year ? 'j M' : 'j M Y');
    $picked = ['student' => old('student_id', $chosen['student']), 'event' => old('calendar_event_id', $chosen['event'])];
    $one = $activities->flatten(1)->firstWhere('id', (int) $picked['event']);
@endphp
<div class="container-fluid">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    <div class="card mb-4">
        <div class="card-header"><strong>Give a student more time</strong></div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.tutor.extensions.store') }}" id="moreTime">
                @csrf
                <div class="row g-3">
                    <div class="col-md-5">
                        <label class="form-label" for="mtStudent">Student</label>
                        <select name="student_id" id="mtStudent" class="form-select" required>
                            <option value="">Choose the student</option>
                            @foreach ($classes as $class)
                                @continue(!$students->has($class->id))
                                <optgroup label="{{ $class->label }}">
                                    @foreach ($students[$class->id] as $s)
                                        <option value="{{ $s->id }}" @selected($picked['student'] == $s->id) data-class="{{ $class->id }}">{{ $name($s) }}</option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-7">
                        <label class="form-label" for="mtActivity">Activity</label>
                        <select name="calendar_event_id" id="mtActivity" class="form-select" required>
                            <option value="">Choose the activity</option>
                            @foreach ($classes as $class)
                                @continue(!$activities->has($class->id))
                                <optgroup label="{{ $class->label }}" data-class="{{ $class->id }}">
                                    @foreach ($activities[$class->id] as $activity)
                                        <option value="{{ $activity->id }}" @selected($picked['event'] == $activity->id) data-last="{{ $activity->last->toDateString() }}">{{ $activity->title }}, until {{ $day($activity->last) }}</option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label" for="mtUntil">New last day</label>
                        <input type="date" name="extended_to" id="mtUntil" class="form-control" value="{{ old('extended_to', $one ? $one->last->max(today())->copy()->addWeek()->toDateString() : '') }}" min="{{ today()->toDateString() }}" required>
                    </div>
                    <div class="col-md-7">
                        <label class="form-label" for="mtReason">Reason</label>
                        <input type="text" name="reason" id="mtReason" class="form-control" value="{{ old('reason') }}" required minlength="5" maxlength="1000" placeholder="e.g. Ill for a week">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary mt-3">Give more time</button>
                <p class="form-text mt-3 mb-0">The rest of the class keeps its day. A fine already taken isn't given back: give more time before the last day, if you can.</p>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><strong>Who has more time</strong> <span class="text-muted small">(also those of the last month)</span></div>
        <div class="card-body p-0">
            @if ($extensions->isEmpty())
                <p class="text-muted p-3 mb-0">Nobody yet.</p>
            @else
                <table class="table mb-0 align-middle">
                    <thead><tr><th>Student</th><th>Activity</th><th>The class's last day</th><th>Their last day</th><th>Reason</th><th></th></tr></thead>
                    <tbody>
                    @foreach ($extensions as $ext)
                        <tr>
                            <td>{{ $ext->student ? $name($ext->student) : '—' }}</td>
                            <td>{{ $ext->calendarEvent ? \App\Support\CalendarTitle::forStudent($ext->calendarEvent->title) : 'No longer on the calendar' }}</td>
                            {{-- the calendar keeps the day after the last one --}}
                            <td class="text-nowrap">{{ $ext->original_due ? $day($ext->original_due->copy()->subDay()) : '—' }}</td>
                            <td class="text-nowrap"><strong>{{ $day($ext->extended_to) }}</strong></td>
                            <td>{{ $ext->reason }}</td>
                            <td class="text-end">
                                <form method="POST" action="{{ route('admin.tutor.extensions.destroy', $ext) }}" onsubmit="return confirm('Take it back? The class\'s last day counts again.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-secondary text-nowrap">Take back</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</div>

<script>
    // only the activities of the student's class; the new day is a week after the class's last one, until it is changed
    (function () {
        const student = document.getElementById('mtStudent'), activity = document.getElementById('mtActivity'), until = document.getElementById('mtUntil');
        const today = until.min;
        let own = until.value !== '';
        const narrow = () => {
            const its = student.selectedOptions[0]?.dataset.class;
            activity.querySelectorAll('optgroup').forEach((group) => { group.hidden = group.disabled = Boolean(its) && group.dataset.class !== its; });
            if (activity.selectedOptions[0]?.parentElement.disabled) activity.value = '';
        };
        const propose = () => {
            const last = activity.selectedOptions[0]?.dataset.last;
            if (!last) return;
            const day = new Date((last > today ? last : today) + 'T12:00:00');
            const after = (days) => { const d = new Date(day); d.setDate(d.getDate() + days); return d.toISOString().slice(0, 10); };
            until.min = last >= today ? after(1) : today;
            if (!own || until.value < until.min) until.value = after(7);
        };
        until.addEventListener('input', () => { own = true; });
        student.addEventListener('change', narrow);
        activity.addEventListener('change', propose);
        narrow();
    })();
</script>
@endsection
