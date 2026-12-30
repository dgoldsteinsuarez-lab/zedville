@extends('layouts.admin')

@section('title', 'Dashboard')
@section('own_title', '1')

{{-- The first page of the Admin (App\Services\AdminHome; Daniel, 2026-12-30, «para una persona que empieza»): what waits for whoever
     opens it, what the school still needs, what people usually come to do, and the classes with what they have this month. The Super
     Admin without a school chooses one here. $steps, $allSchools, $tasks, $waiting, $platform, $grades with their classes. --}}
@section('content')
@php
    $me = auth()->user();
    $school = $selectedSchool;
    $todo = $steps->where('done', false);
    $next = $todo->first();
    $half = $steps->isNotEmpty() || $me->isSuperAdmin();
    $tick = '<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7"/></svg>';
@endphp
<div class="zvd">
    <h1 class="zv-title">Dashboard</h1>

    @include('admin.partials.start', ['closable' => true])

    @if ($waiting->isNotEmpty())
        <section class="zvd-card zvd-waiting">
            <h2>Waiting for you</h2>
            <ul>
                @foreach ($waiting as $one)
                    <li><span>{{ $one->text }}</span><a href="{{ $one->url }}" class="btn btn-sm btn-outline-primary">{{ $one->button }}</a></li>
                @endforeach
            </ul>
        </section>
    @endif

    <div @class(['zvd-two' => $half])>
        @if ($steps->isNotEmpty())
            <section class="zvd-card">
                @if ($next)
                    <h2>Getting {{ $school->school_name }} ready <span class="zvd-of">{{ $steps->count() - $todo->count() }} of {{ $steps->count() }} done</span></h2>
                    <span class="zvd-bar" aria-hidden="true">@foreach ($steps as $step)<i @class(['is-done' => $step->done])></i>@endforeach</span>
                @else
                    <h2><span class="zvd-tick">{!! $tick !!}</span> {{ $school->school_name }} is ready</h2>
                @endif
                <ol class="zvd-steps">
                    @foreach ($steps as $step)
                        <li @class(['is-done' => $step->done, 'is-next' => $step === $next])>
                            <span class="zvd-tick">@if ($step->done){!! $tick !!}@else{{ $loop->iteration }}@endif</span>
                            <div>
                                <b>{{ $step->name }}</b>
                                <span>{{ $step->text }}</span>
                                @unless ($step->done)<a href="{{ $step->url }}" @class(['btn btn-sm btn-primary' => $step === $next, 'zvd-see' => $step !== $next])>{{ $step->button }}</a>@endunless
                            </div>
                            @if ($step->done)<a href="{{ $step->url }}" class="zvd-see">See</a>@endif
                        </li>
                    @endforeach
                </ol>
            </section>
        @elseif ($me->isSuperAdmin())
            <section class="zvd-card" id="schools">
                <h2>Which school do you want to work on?</h2>
                @if ($allSchools->isEmpty())
                    <p>There is no school yet.</p>
                @else
                    <form method="POST" action="{{ url('admin/school') }}" class="zvd-schools">
                        @csrf
                        @foreach ($allSchools as $one)
                            <button type="submit" name="school_id" value="{{ $one->id }}">
                                <b>{{ $one->school_name }}</b>
                                <span>{{ $one->classes }} {{ \Illuminate\Support\Str::plural('class', $one->classes) }} · {{ $one->students }} {{ \Illuminate\Support\Str::plural('student', $one->students) }}</span>
                                @if ($one->missing?->isNotEmpty())<small>Still missing: {{ $one->missing->implode(', ') }}</small>@elseif ($one->missing)<small class="is-ready">Ready</small>@endif
                            </button>
                        @endforeach
                    </form>
                @endif
                <a href="{{ route('admin.school-forms.index') }}" class="btn {{ $allSchools->isEmpty() ? 'btn-primary' : 'btn-outline-primary' }}">+ A new school</a>
            </section>
        @endif

        <section class="zvd-card">
            <h2>What do you want to do?</h2>
            <div class="zvd-tasks">
                @foreach ($tasks as $task)
                    <a href="{{ $task->url }}" title="{{ $task->what }}" @if ($task->blank) target="_blank" rel="noopener" @endif>
                        @include('layouts.partials.admin-icon', ['icon' => $task->icon, 'colour' => $task->colour])
                        <span><b>{{ $task->name }}</b><small>{{ $task->where }}</small></span>
                    </a>
                @endforeach
                @if ($half)
                    <a href="{{ route('admin.help') }}">
                        @include('layouts.partials.admin-icon', ['icon' => 'help', 'colour' => '#0F766E'])
                        <span><b>Something else</b><small>Help explains each thing</small></span>
                    </a>
                @endif
            </div>
        </section>
    </div>

    @if ($school)
        <section class="zvd-card" id="classes">
            <h2>{{ $me->isTutor() ? 'Your classes' : 'The classes of ' . $school->school_name }}</h2>
            @if ($grades->isEmpty())
                @if ($me->isTutor())
                    <p>You don't have a class yet. Your school admin assigns it to you.</p>
                @else
                    <p>There is no grade yet. <a href="{{ url('admin/grades') }}">Make the first one</a>, and inside it its classes.</p>
                @endif
            @else
                <div class="zvd-table"><table>
                    <thead><tr><th>Grade</th><th>Class</th><th>Language</th><th>Tutors</th><th class="is-number">Students</th><th>This month, {{ now()->format('F') }}</th><th><span class="visually-hidden">Open</span></th></tr></thead>
                    @foreach ($grades as $grade)
                        <tbody>
                            <tr>
                                <th scope="rowgroup" rowspan="{{ max(1, $grade->classes->count()) }}">{{ $grade->name }}
                                    @if ($grade->level)<span class="zvd-level" style="--of: {{ \App\Support\AdminMap::COLOURS[(int) $grade->level->sort_order] ?? '#334155' }}">{{ $grade->level->name }}</span>@else<span class="zvd-no">No level yet</span>@endif
                                    @unless ($me->isTutor())<a href="{{ url('admin/grades/' . $grade->id . '/general-information') }}">Grade settings</a>@endunless</th>
                            @forelse ($grade->classes as $class)
                                @unless ($loop->first)<tr>@endunless
                                    <th scope="row">{{ $class->name }}</th>
                                    {{-- the language of each of the tutor's classes, theirs to choose (Daniel, 2026-12-22) --}}
                                    <td>@include('tutor.partials.class-language', ['class' => $class]) @if ($me->isTutor())<a href="{{ url('admin/my-students') . '#language-' . $class->id }}">Change</a>@endif</td>
                                    <td>@if ($class->tutors->isNotEmpty()){{ $class->tutors->pluck('display_name')->filter()->implode(', ') }}@else<span class="zvd-no">None yet</span>@endif</td>
                                    <td class="is-number">{{ $class->students_count }}</td>
                                    <td>
                                        @if ($class->away){{ $class->away }}
                                        @elseif ($class->activities){{ $class->activities }} {{ \Illuminate\Support\Str::plural('activity', $class->activities) }}@if ($class->plan)<small>Automation, plan {{ $class->plan }}</small>@endif
                                        @elseif ($class->plan)Automation, plan {{ $class->plan }}
                                        @else<span class="zvd-no">No activities yet</span>@endif
                                    </td>
                                    <td class="zvd-links">
                                        <a href="{{ url('admin/calendar') . '?class=' . $class->id }}">Calendar</a>
                                        <a href="{{ $me->isTutor() ? url('admin/my-students') . '#class-' . $class->id : url('admin/student') . '?class_id=' . $class->id }}">{{ $me->isTutor() ? 'My students' : 'Students' }}</a>
                                    </td>
                                </tr>
                            @empty
                                <td colspan="6"><span class="zvd-no">No class yet.</span> <a href="{{ url('admin/grades/' . $grade->id . '/general-information') }}">Add one</a></td></tr>
                            @endforelse
                        </tbody>
                    @endforeach
                </table></div>
            @endif
        </section>
    @endif

    {{-- The School Admin sees Zedville as a tutor or a student of the school does (Daniel, 2026-12-22: "tener acceso a la plataforma
         de Tutor y Estudiante") - ImpersonateController, read-only. --}}
    @if ($me->isSchoolAdmin())
        <section class="zvd-card" id="view-as">
            <h2>See Zedville as a tutor or a student</h2>
            <p>You see exactly what they see. You can look at everything, and nothing you do there is saved. The yellow bar at the top brings you back.</p>
            <div class="zvd-two">
                @foreach ([['Tutor', $viewTutors->isNotEmpty(), 'No tutors yet.'], ['Student', $viewClasses->isNotEmpty(), 'No students yet.']] as [$who, $any, $none])
                    @if ($any)
                        <form method="POST" action="" onsubmit="this.action = @js(url('admin/impersonate')) + '/' + this.querySelector('select').value" class="zvd-as">
                            @csrf
                            <label for="view-{{ $who }}">{{ $who }}</label>
                            <select id="view-{{ $who }}" class="form-select" required>
                                @if ($who === 'Tutor')
                                    @foreach ($viewTutors as $person)
                                        <option value="{{ $person->id }}">{{ $person->name }}</option>
                                    @endforeach
                                @else
                                    @foreach ($viewClasses as $class)
                                        <optgroup label="{{ $class->full_name }}">
                                            @foreach ($class->students as $person)
                                                <option value="{{ $person->id }}">{{ $person->name }}</option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                @endif
                            </select>
                            <button type="submit" class="btn btn-primary">Open {{ strtolower($who) }} view</button>
                        </form>
                    @else
                        <p>{{ $none }}</p>
                    @endif
                @endforeach
            </div>
        </section>
    @endif

    @if ($platform->isNotEmpty())
        <section class="zvd-card zvd-waiting">
            <h2>Once, for all of Zedville</h2>
            <ul>
                @foreach ($platform as $one)
                    <li><span><b>{{ $one->name }}.</b> {{ $one->text }}</span><a href="{{ $one->url }}" class="btn btn-sm btn-outline-primary">{{ $one->button }}</a></li>
                @endforeach
            </ul>
        </section>
    @endif

    {{-- the tutor's own account in the city, which is never fined for being quiet (App\Services\ParticipationService) --}}
    @if ($me->isTutor())
        @php
            $tutorActivitiesThisMonth = \Illuminate\Support\Facades\DB::table('activity_completions')
                ->where('student_id', $me->id)
                ->whereBetween('completed_at', [now()->startOfMonth(), now()->endOfMonth()])->count();
            $autopilotOn = $me->autopilot_enabled;
        @endphp
        <section class="zvd-card zvd-own">
            <h2>Your own account in the city</h2>
            <p>
                <strong>
                    @if (!$autopilotOn)
                        Autopilot is OFF for your account.
                    @elseif ($tutorActivitiesThisMonth > 0)
                        Autopilot is not needed this month - you have completed {{ $tutorActivitiesThisMonth }} {{ \Illuminate\Support\Str::plural('activity', $tutorActivitiesThisMonth) }}.
                    @else
                        You are on Autopilot this month.
                    @endif
                </strong>
                @if ($autopilotOn)
                    If you do not complete any activities during a month, the system applies your class's average activity to your account at month-end, so it shows how your class is doing. If you
                    complete activities yourself, Autopilot is not applied for that month.
                @else
                    Your account will <strong>not</strong> receive your class's average activity even if you don't do any activity this month. Turn it back on any time.
                @endif
            </p>
            <form action="{{ url('admin/autopilot/toggle-self') }}" method="POST">
                @csrf
                <input type="hidden" name="autopilot_enabled" value="{{ $autopilotOn ? 0 : 1 }}">
                <button type="submit" class="btn btn-sm {{ $autopilotOn ? 'btn-outline-secondary' : 'btn-primary' }}">{{ $autopilotOn ? 'Switch to manual' : 'Turn Autopilot back on' }}</button>
            </form>
        </section>
    @endif
</div>
@endsection
