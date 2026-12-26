@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="adminHeading">
    <h1 class="d-flex align-items-center theme-text-dark fw-500 fs-16 mab-20">
        Home
    </h1>
</div>

{{-- a school has sent its form (App\Models\SchoolForm; Daniel, 2026-12-25) --}}
@if (auth()->user()->isSuperAdmin() && ($formsToSetUp = \App\Models\SchoolForm::toSetUp()->latest('sent_at')->get())->isNotEmpty())
    <div class="alert alert-info mab-15 d-flex justify-content-between align-items-center flex-wrap gap-3">
        <span><strong>{{ $formsToSetUp->pluck('name')->implode(', ') }}</strong> {{ $formsToSetUp->count() === 1 ? 'has' : 'have' }} answered the school form.</span>
        <a href="{{ $formsToSetUp->count() === 1 ? route('admin.school-forms.show', $formsToSetUp->first()) : route('admin.school-forms.index') }}" class="btn btn-sm btn-primary">See the answers</a>
    </div>
@endif

@if (auth()->user()->isTutor())
    @php
        $tutorActivitiesThisMonth = \Illuminate\Support\Facades\DB::table('activity_completions')
            ->where('student_id', auth()->id())
            ->whereBetween('completed_at', [now()->startOfMonth(), now()->endOfMonth()])->count();
        $autopilotOn = auth()->user()->autopilot_enabled;
    @endphp
    <div class="alert {{ $autopilotOn ? 'alert-info' : 'alert-warning' }} mab-15 d-flex justify-content-between align-items-start flex-wrap gap-3">
        <div>
            <strong>
                @if (!$autopilotOn)
                    Autopilot is OFF for your account.
                @elseif ($tutorActivitiesThisMonth > 0)
                    Autopilot is not needed this month - you have completed {{ $tutorActivitiesThisMonth }} {{ \Illuminate\Support\Str::plural('activity', $tutorActivitiesThisMonth) }}.
                @else
                    You are on Autopilot this month.
                @endif
            </strong>
            <div class="mt-1">
                @if ($autopilotOn)
                    <em>What is Autopilot?</em> Your own citizen account runs on Autopilot by default. If you do not
                    complete any activities during a month, the system applies your class's average activity to your
                    account at month-end, so it works as a passive benchmark of how your class is doing. If you
                    complete activities yourself, Autopilot is not applied for that month.
                @else
                    You switched Autopilot off, so your account will <strong>not</strong> receive your class's average
                    activity even if you don't log any activity this month. Turn it back on any time.
                @endif
            </div>
        </div>
        <form action="{{ url('admin/autopilot/toggle-self') }}" method="POST" class="flex-shrink-0">
            @csrf
            <input type="hidden" name="autopilot_enabled" value="{{ $autopilotOn ? 0 : 1 }}">
            <button type="submit" class="btn btn-sm {{ $autopilotOn ? 'btn-outline-secondary' : 'btn-primary' }}">
                {{ $autopilotOn ? 'Switch to manual' : 'Turn Autopilot back on' }}
            </button>
        </form>
    </div>
@endif

@if (auth()->user()->isSchoolAdmin() && \App\Models\LegalDetail::current()->isComplete() && !\App\Models\SchoolContract::signedBy((int) auth()->user()->sid))
    <div class="alert alert-warning mab-15 d-flex justify-content-between align-items-center flex-wrap gap-3">
        <span><strong>Your school still has to sign the contract about the students' data.</strong> Whoever may sign for the school does it on the internet, in five minutes.</span>
        <a href="{{ route('admin.data-protection') }}" target="_blank" rel="noopener" class="btn btn-sm btn-primary">Read and sign</a>
    </div>
@endif

{{-- The School Admin sees Zedville as a tutor or a student of the school does (Daniel, 2026-12-22:
     "tener acceso a la plataforma de Tutor y Estudiante") - ImpersonateController, read-only. --}}
@if (auth()->user()->isSchoolAdmin())
<div class="card mb-4" id="view-as">
    <div class="card-body">
        <h5 class="card-title mb-1">See Zedville as a tutor or a student</h5>
        <p class="text-muted small mb-3">You see exactly what they see. You can look at everything, and nothing you do there is saved. The yellow bar at the top brings you back.</p>
        <div class="row g-3">
            @foreach ([['Tutor', $viewTutors->isNotEmpty(), 'No tutors yet.'], ['Student', $viewClasses->isNotEmpty(), 'No students yet.']] as [$who, $any, $none])
                <div class="col-md-6">
                    @if ($any)
                        <form method="POST" action="" onsubmit="this.action = @js(url('admin/impersonate')) + '/' + this.querySelector('select').value" class="d-flex gap-2 align-items-end">
                            @csrf
                            <div class="flex-grow-1">
                                <label class="form-label mb-1" for="view-{{ $who }}">{{ $who }}</label>
                                <select id="view-{{ $who }}" class="form-select" required>
                                    @if ($who === 'Tutor')
                                        @foreach ($viewTutors as $person)
                                            <option value="{{ $person->id }}">{{ $person->name }}</option>
                                        @endforeach
                                    @else
                                        @foreach ($viewClasses as $class)
                                            <optgroup label="{{ $class->name }}">
                                                @foreach ($class->students as $person)
                                                    <option value="{{ $person->id }}">{{ $person->name }}</option>
                                                @endforeach
                                            </optgroup>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary text-nowrap">Open {{ strtolower($who) }} view</button>
                        </form>
                    @else
                        <p class="text-muted small mb-0">{{ $none }}</p>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</div>
@endif

{{-- Autopilot moved here from the main sidebar (Daniel, 2026-10-20: "I dont
     want autopilot to be in such a relevant place... add it inside
     dashboard, as its empty") - still a straight link to the existing,
     unchanged admin/autopilot page (student absence records), just
     surfaced from Dashboard instead of top-level nav. Reachable by whoever
     could already reach admin/autopilot (Tutor/School Admin/Super Admin). --}}
<div class="card mb-4">
    <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h5 class="card-title mb-1">Autopilot</h5>
            <p class="text-muted small mb-0">
                Record an approved absence for a student - their class's average activity is applied on their
                behalf for that period instead of counting as missed.
            </p>
        </div>
        <a href="{{ url('admin/autopilot') }}" class="btn btn-sm btn-primary flex-shrink-0">Manage Autopilot</a>
    </div>
</div>

{{-- School Month Settings moved here from the "Education (per Grade)"
     dropdown (Daniel, 2026-10-21: "Its better to add the school month
     settings in Dashboard") - same existing page/controller, just
     surfaced from Dashboard. Still gated the same way the route itself
     is (Super Admin/School Admin, not Tutor). --}}
@if (auth()->user()->isSuperAdmin() || auth()->user()->isSchoolAdmin())
<div class="card mb-4">
    <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h5 class="card-title mb-1">School year and holidays</h5>
            <p class="text-muted small mb-0">
                Set which calendar month is "Month 1" for the school and for each of its Grades - this determines when
                that month's Log In Questions appear -, the month of the final exam and of the tax return, and the school's holidays.
            </p>
        </div>
        <a href="{{ url('admin/login-question/school-month-settings') }}" class="btn btn-sm btn-primary flex-shrink-0">Months and holidays</a>
    </div>
</div>
@endif

{{-- Admin Structure Proposal doc §2.3: Grade/Class drill-down for the
     currently selected School. Which school that is, and picking a
     different one, is now shown by the "Managing: X" / "No school
     selected" banner at the very top of every admin page (layouts/admin
     .blade.php) - not repeated here (bugs.md, 2026-10-20). --}}
@if ($selectedSchool)
    <div class="row">
        @forelse ($grades as $grade)
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <h5 class="card-title mb-1">{{ $grade->name }}</h5>
                            @if ($grade->level)
                                <span class="badge bg-light text-dark border">{{ $grade->level->name }}</span>
                            @endif
                        </div>
                        <p class="text-muted small mb-2">{{ $grade->classes->count() }} {{ \Illuminate\Support\Str::plural('class', $grade->classes->count()) }}: {{ $grade->classes->pluck('name')->implode(', ') ?: '—' }}</p>
                        <p class="small mb-1">
                            <strong>Tutor{{ $grade->tutor_names->count() > 1 ? 's' : '' }}:</strong>
                            {{ $grade->tutor_names->implode(', ') ?: 'None assigned' }}
                        </p>
                        <p class="small mb-3"><strong>Students:</strong> {{ $grade->students_count }}</p>
                        @if (auth()->user()->isTutor())
                            {{-- the language of each of the tutor's classes, theirs to choose (Daniel, 2026-12-22) --}}
                            @foreach ($grade->classes as $class)
                                <p class="small mb-2">
                                    <strong>Language{{ $grade->classes->count() > 1 ? ' of ' . $class->name : '' }}:</strong>
                                    @include('tutor.partials.class-language', ['class' => $class])
                                    <a href="{{ url('admin/my-students') . '#language-' . $class->id }}">Change</a>
                                </p>
                            @endforeach
                            {{-- a tutor has no access to the grade's settings: straight to the class --}}
                            <a href="{{ url('admin/my-students') . '#class-' . $grade->classes->first()->id }}" class="btn btn-sm btn-primary">My students</a>
                        @else
                            <a href="{{ url('admin/grades/' . $grade->id . '/general-information') }}" class="btn btn-sm btn-primary">
                                General Information
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                @if (auth()->user()->isTutor())
                    <p class="text-muted">You don't have a class yet. Your school admin assigns it to you.</p>
                @else
                    <p class="text-muted">No Grades yet for this school. <a href="{{ url('admin/grades') }}">Add one</a>.</p>
                @endif
            </div>
        @endforelse
    </div>
@endif
@endsection
