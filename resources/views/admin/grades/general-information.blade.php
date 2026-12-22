@extends('layouts.admin')

@section('title', $grade->name)

@section('content')
<div class="container-fluid">
    {{-- Admin Structure Proposal doc §2.3: breadcrumb of School > Grade > Level --}}
    <div class="mb-3 text-muted small">
        <a href="{{ url('admin/dashboard') }}">{{ $school->school_name ?? 'School' }}</a>
        <span class="mx-1">&rsaquo;</span>
        <strong>{{ $grade->name }}</strong>
        @if ($grade->level)
            <span class="mx-1">&rsaquo;</span>
            <span>{{ $grade->level->name }}</span>
        @endif
    </div>

    <h2 class="mb-4">{{ $grade->name }}</h2>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <strong>School</strong>
                    @if (auth()->user()->isSuperAdmin())
                        <a href="{{ url('admin/school-domain') }}" class="small">Edit school &rarr;</a>
                    @endif
                </div>
                <div class="card-body">
                    <p class="mb-1"><strong>Name:</strong> {{ $school->school_name ?? '—' }}</p>
                    <p class="mb-1"><strong>Domain:</strong> {{ $school->school_domain ?? '—' }}</p>
                    <p class="mb-1"><strong>Country/Region:</strong> {{ $school->country_region ?? '—' }}</p>
                    <p class="mb-0"><strong>Phone:</strong> {{ $school->school_phone ?? '—' }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header"><strong>Grade &amp; Level</strong></div>
                <div class="card-body">
                    <form method="POST" action="{{ url('admin/grades/' . $grade->id) }}">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label">Grade name</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $grade->name) }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Level</label>
                            <select name="grade_level_id" class="form-control">
                                <option value="">Unassigned</option>
                                @foreach ($levels as $level)
                                    <option value="{{ $level->id }}" @selected($grade->grade_level_id == $level->id)>{{ $level->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-sm btn-primary">Save</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Daniel, 2026-10-22: the language is chosen per Grade; saving copies it
         to every Class here. A Tutor can still change their own Class (My
         Students), and so can the Edit button in the Classes table below. --}}
    <div class="card mb-4" id="grade-language">
        <div class="card-header"><strong>Language for this Grade</strong></div>
        <div class="card-body">
            <p class="text-muted small">
                Saving applies this language to all {{ $grade->classes->count() }} {{ \Illuminate\Support\Str::plural('class', $grade->classes->count()) }}
                in {{ $grade->name }}, and to classes added later. A Tutor can change it afterwards for their own class.
            </p>
            <form method="POST" action="{{ route('admin.grades.language', $grade->id) }}" style="max-width: 520px">
                @csrf
                @method('PUT')
                @include('admin.partials.language-fields', ['settings' => $grade->languageSettings(), 'idPrefix' => 'grade'])
                <button type="submit" class="btn btn-sm btn-primary">Save for the whole Grade</button>
            </form>
        </div>
    </div>

    {{-- Daniel, 2026-10-31: "i should be able to choose the month that a grade starts, because it can be
         independent from the school" - the Grade's own Month 1, else the school's. --}}
    {{-- 2026-11-09: also the year's last month (the final exam's) and the tax return's, "unos dos o tres meses
         antes de finalizar el curso escolar" (App\Support\SchoolYear). --}}
    @php
        $monthName = fn ($m) => date('F', mktime(0, 0, 0, $m, 1));
        $schoolEnd = \App\Models\SchoolMonthSetting::schoolEndMonth($grade->sid);
        $yearEnd = \App\Support\SchoolYear::endMonth($grade);
        $taxMonth = \App\Support\SchoolYear::taxMonth($grade);
        $autoTax = ($yearEnd - 1 - \App\Support\SchoolYear::TAX_BEFORE_END + 12) % 12 + 1;
    @endphp
    <div class="card mb-4" id="start-month">
        <div class="card-header"><strong>School year: start month, last month and tax return</strong></div>
        <div class="card-body">
            <p class="text-muted small">
                The month that is Month 1 for {{ $grade->name }}: it decides which month's Log In Questions and Monthly
                Questions its students get. A Grade can start in a different month from the rest of the school.
                The last month is the month of the final exam; the tax return (from the Intermediate on) comes two
                months before it unless you choose another month.
            </p>
            @if (session('start_month_saved'))
                <div class="alert alert-success py-2">{{ session('start_month_saved') }}</div>
            @endif
            <div class="row g-4">
                <form method="POST" action="{{ route('admin.grades.start-month', $grade->id) }}" class="col-md-6">
                    @csrf
                    @method('PUT')
                    <label class="form-label" for="grade-start-month">{{ $grade->name }} starts in</label>
                    <select name="start_month" id="grade-start-month" class="form-control mb-2">
                        <option value="">Same as the school{{ $schoolStart ? ' (' . $monthName($schoolStart) . ')' : '' }}</option>
                        @for ($i = 1; $i <= 12; $i++)
                            <option value="{{ $i }}" @selected($grade->start_month === $i)>{{ $monthName($i) }}</option>
                        @endfor
                    </select>
                    <label class="form-label" for="grade-end-month">Its last month (final exam)</label>
                    <select name="end_month" id="grade-end-month" class="form-control mb-2">
                        <option value="">Same as the school ({{ $schoolEnd ? $monthName($schoolEnd) : 'the month before the start' }})</option>
                        @for ($i = 1; $i <= 12; $i++)
                            <option value="{{ $i }}" @selected($grade->end_month === $i)>{{ $monthName($i) }}</option>
                        @endfor
                    </select>
                    <label class="form-label" for="grade-tax-month">Tax return</label>
                    <div class="d-flex gap-2">
                        <select name="tax_month" id="grade-tax-month" class="form-control">
                            <option value="">Two months before the last ({{ $monthName($autoTax) }})</option>
                            @for ($i = 1; $i <= 12; $i++)
                                <option value="{{ $i }}" @selected($grade->tax_month === $i)>{{ $monthName($i) }}</option>
                            @endfor
                        </select>
                        <button type="submit" class="btn btn-sm btn-primary text-nowrap">Save for this Grade</button>
                    </div>
                    <div class="form-text">
                        @if ($progressionMonth)
                            {{ now()->format('F') }} is <strong>Month {{ $progressionMonth }}</strong> for {{ $grade->name }}.
                        @else
                            No start month yet, for this Grade or the school.
                        @endif
                        The school year ends in <strong>{{ $monthName($yearEnd) }}</strong>; the tax return is in <strong>{{ $monthName($taxMonth) }}</strong>.
                    </div>
                </form>
                <form method="POST" action="{{ route('admin.grades.school-start-month', $grade->id) }}" class="col-md-6">
                    @csrf
                    @method('PUT')
                    <label class="form-label" for="school-start-month">The school starts in</label>
                    <select name="school_start_month" id="school-start-month" class="form-control mb-2" required>
                        <option value="">Select month</option>
                        @for ($i = 1; $i <= 12; $i++)
                            <option value="{{ $i }}" @selected($schoolStart === $i)>{{ $monthName($i) }}</option>
                        @endfor
                    </select>
                    <label class="form-label" for="school-end-month">The school's last month (final exam)</label>
                    <div class="d-flex gap-2">
                        <select name="school_end_month" id="school-end-month" class="form-control">
                            <option value="">The month before the start (a whole year)</option>
                            @for ($i = 1; $i <= 12; $i++)
                                <option value="{{ $i }}" @selected($schoolEnd === $i)>{{ $monthName($i) }}</option>
                            @endfor
                        </select>
                        <button type="submit" class="btn btn-sm btn-outline-primary text-nowrap">Save for the school</button>
                    </div>
                    <div class="form-text">
                        For every Grade in {{ $school->school_name ?? 'the school' }} without its own months.
                        All the Grades at once: <a href="{{ route('admin.school-month-settings') }}">School Month Settings</a>.
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if ($canSeeCityProposals)
    <div class="card mb-4">
        <div class="card-header"><strong>City Proposals</strong></div>
        <div class="card-body p-0">
            <p class="text-muted small px-3 pt-3 mb-2">
                Students in this Grade vote on a new city name/quote; Tutors agree here on whether it goes live in City Hall.
            </p>
            <table class="table mb-0 align-middle">
                <thead><tr><th>Type</th><th>Proposed value</th><th>Proposed by</th><th>Status</th><th></th></tr></thead>
                <tbody>
                @forelse ($cityProposals as $p)
                    <tr>
                        <td>{{ ucfirst($p->type) }}</td>
                        <td>"{{ $p->value }}"</td>
                        <td>{{ $p->proposer->nickname ?? '—' }}</td>
                        <td>{{ ucfirst($p->status) }}</td>
                        <td class="d-flex gap-1">
                            @if ($p->status === 'pending')
                                <form method="POST" action="{{ route('admin.city-proposals.approve', $p->id) }}">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-success">Approve</button>
                                </form>
                                <form method="POST" action="{{ route('admin.city-proposals.reject', $p->id) }}">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-danger">Reject</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-muted p-3">No proposals yet for this Grade.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <strong>Classes in this Grade</strong>
            <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#addClassModal">+ Add Class</button>
        </div>
        <div class="card-body p-0">
            <table class="table mb-0">
                <thead><tr><th>Class Code</th><th>Name</th><th>Assigned Tutor</th><th>Students</th><th>Language</th><th class="text-end">Action</th></tr></thead>
                <tbody>
                    @forelse ($grade->classes as $class)
                        <tr>
                            <td>{{ $class->classCode }}</td>
                            <td>{{ $class->name }}</td>
                            <td>{{ $class->tutors->pluck('nickname')->filter()->implode(', ') ?: 'None assigned' }}</td>
                            <td>{{ $class->students_count }}</td>
                            <td>
                                @if (($class->language_mode ?? 'free') === 'locked')
                                    <span class="badge bg-warning text-dark">&#128274; {{ strtoupper($class->default_language ?? 'en') }} only</span>
                                @else
                                    <span class="text-muted small">Free ({{ strtoupper($class->default_language ?? 'en') }} default)</span>
                                @endif
                                @if (($class->language_level ?? 'standard') === 'beginner')
                                    <span class="badge bg-info text-dark">Beginner</span>
                                @elseif (($class->language_level ?? 'standard') === 'hybrid')
                                    <span class="badge bg-success">Hybrid + English</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-outline-primary edit-class-btn"
                                    data-bs-toggle="modal" data-bs-target="#editClassModal"
                                    data-id="{{ $class->id }}" data-name="{{ $class->name }}" data-code="{{ $class->classCode }}"
                                    data-language-mode="{{ $class->language_mode ?? 'free' }}" data-default-language="{{ $class->default_language ?? 'en' }}" data-language-level="{{ $class->language_level ?? 'standard' }}">
                                    Edit
                                </button>
                                <form method="POST" action="{{ url('admin/grade/delete/' . $class->id) }}" class="d-inline"
                                    onsubmit="return confirm('Delete this Class? Students must be moved out first.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-muted p-3">No Classes under this Grade yet - add the first one above.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer text-muted small">
            One Grade can contain several Classes (e.g. "8A", "8B") — each with its own Tutor(s) and its own
            student roster — while sharing this Grade's curriculum and Level. Assign a Tutor to a Class from the
            <a href="{{ url('admin/staff') }}">School User</a> screen. Looking for a Class from a different Grade?
            The <a href="{{ url('admin/grade') }}">Classes</a> screen lists every Class across every Grade.
        </div>
    </div>
</div>

{{-- Add Class - posts to the same admin/grade/add endpoint the Classes
     screen's own Add modal uses (AdminDashboardController::addGrade()) -
     grade_id is fixed to this Grade, so there's no dropdown to pick wrong. --}}
<section class="themeModal">
    <form action="{{ url('admin/grade/add') }}" method="post">
        @csrf
        <input type="hidden" name="grade_id" value="{{ $grade->id }}">
        <div class="modal fade" id="addClassModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Add Class to {{ $grade->name }}</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Class name</label>
                            <input type="text" class="form-control" name="name" placeholder="e.g. 8A" required>
                        </div>
                        <hr>
                        <p class="text-muted small mb-2">
                            Which language does this class run in? It starts with this Grade's language
                            ({{ config('zedville.languages')[$grade->default_language ?? 'en'] ?? 'English' }}) - pick another one here
                            if this class needs it, e.g. a Spanish-speaking class.
                        </p>
                        @include('admin.partials.language-fields', ['settings' => $grade->languageSettings(), 'idPrefix' => 'newClass'])
                    </div>
                    <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</section>

{{-- Edit Class - posts to the same admin/grade/edit/{id} endpoint
     (AdminDashboardController::updateGrade()); grade_id stays this Grade.
     action is set by JS below, per row clicked. --}}
<section class="themeModal">
    <form id="editClassForm" method="post">
        @csrf
        @method('PUT')
        <input type="hidden" name="grade_id" value="{{ $grade->id }}">
        <div class="modal fade" id="editClassModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Edit Class</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Class name</label>
                            <input type="text" class="form-control" name="name" id="editClassName" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Class Code</label>
                            <input type="text" class="form-control" name="classCode" id="editClassCode">
                        </div>
                        <hr>
                        <div class="mb-3">
                            <label class="form-label">Default language</label>
                            <select name="default_language" id="editClassDefaultLanguage" class="form-control">
                                @foreach (config('zedville.languages') as $code => $languageName)
                                    <option value="{{ $code }}">{{ $languageName }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" style="appearance: auto; -webkit-appearance: checkbox" name="language_mode" value="locked" id="editClassLocked">
                            <label class="form-check-label" for="editClassLocked">Lock to this language (students can't switch)</label>
                        </div>
                        <div class="mb-3 mt-3">
                            <label class="form-label">Language level</label>
                            <select name="language_level" id="editClassLanguageLevel" class="form-control">
                                <option value="standard">Standard</option>
                                <option value="beginner">Beginner (A2/B1 - simpler wording)</option>
                                <option value="hybrid">Hybrid (English + this language)</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</section>

@endsection

@push('scripts')
<script>
// "+ Add Class" on the Grades list (and a newly added Grade) land here with
// #add-class: open the form straight away.
document.addEventListener('DOMContentLoaded', function () {
    if (location.hash === '#add-class' && window.bootstrap) {
        bootstrap.Modal.getOrCreateInstance(document.getElementById('addClassModal')).show();
        setTimeout(function () { document.querySelector('#addClassModal input[name=name]').focus(); }, 400);
    }
});

document.querySelectorAll('.edit-class-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
        document.getElementById('editClassForm').action = '{{ url('admin/grade/edit') }}/' + this.dataset.id;
        document.getElementById('editClassName').value = this.dataset.name;
        document.getElementById('editClassCode').value = this.dataset.code;
        document.getElementById('editClassDefaultLanguage').value = this.dataset.defaultLanguage || 'en';
        document.getElementById('editClassLocked').checked = this.dataset.languageMode === 'locked';
        document.getElementById('editClassLanguageLevel').value = this.dataset.languageLevel || 'standard';
    });
});

</script>
@endpush
