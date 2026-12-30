@extends('layouts.admin')

@section('title', $grade->name)

{{-- One grade: its classes first, which is what most people come for, and what all of them share folded below, with what it is
     now in the closed row (Daniel, 2026-12-30: «más intuitiva e informativa… sin perder nada»). A saved row opens again by
     itself (its id in the address, zv-admin.js). --}}
@section('content')
@php
    use App\Support\AdminMap;
    use App\Support\LanguageLevel;
    use App\Support\SchoolYear;

    $monthName = fn ($m) => date('F', mktime(0, 0, 0, $m, 1));
    $schoolEnd = \App\Models\SchoolMonthSetting::schoolEndMonth($grade->sid);
    $yearStart = SchoolYear::startMonth($grade, $grade->sid);
    $yearEnd = SchoolYear::endMonth($grade);
    $taxMonth = SchoolYear::taxMonth($grade);
    $autoTax = ($yearEnd - 1 - SchoolYear::TAX_BEFORE_END + 12) % 12 + 1;
    $languageOf = fn ($one) => (config('zedville.languages')[$one->default_language ?? 'en'] ?? 'English')
        . (($one->language_mode ?? 'free') === 'locked' ? ' · only this language' : ' · students can switch')
        . (($badge = LanguageLevel::badge($one->default_language, $one->language_level)) ? ' · ' . $badge : '');
    $nextHoliday = \App\Services\SchoolCalendar::holidays($grade->sid, now(), now()->addYear(), $grade)->first();
    $waiting = $cityProposals->where('status', 'pending')->count();
@endphp
<div class="container-fluid">
    <div class="zv-head">
        <div>
            <h1 class="zv-title">{{ $grade->name }}
                @if ($grade->level)<span class="zv-level" style="--of: {{ AdminMap::COLOURS[(int) $grade->level->sort_order] ?? '#334155' }}">Level: {{ $grade->level->name }}</span>@endif
            </h1>
            <p class="zv-what">Its classes, and what all of them share: the level, the language and the school year. Open a row to change it.</p>
        </div>
        <div class="zv-head-do"><button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addClassModal">+ Add Class</button></div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    @unless ($grade->level)
        <div class="alert alert-warning">{{ $grade->name }} has no level yet, so its students have no activities. Choose one in «Name and level».</div>
    @endunless

    <div class="card mb-3">
        <div class="card-header"><strong>Classes in this Grade</strong></div>
        <div class="card-body p-0">
            <table class="table mb-0 align-middle">
                <thead><tr><th>Class</th><th>Tutors</th><th>Students</th><th>Language</th><th>Its students make their accounts with</th><th></th></tr></thead>
                <tbody>
                    @forelse ($grade->classes as $class)
                        <tr>
                            <td><strong>{{ $class->name }}</strong></td>
                            <td>{{ $class->tutors->pluck('display_name')->filter()->implode(', ') }}@if ($class->tutors->isEmpty())<span class="text-muted">No tutor yet:</span> <a href="{{ url('admin/staff') }}">choose one</a>@endif</td>
                            <td>{{ $class->students_count }}</td>
                            <td>@include('tutor.partials.class-language', ['class' => $class])</td>
                            <td class="text-nowrap">@include('admin.partials.class-code', ['class' => $class])@include('admin.partials.join-link', ['class' => $class])</td>
                            <td class="text-end text-nowrap">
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
                        <tr><td colspan="6" class="text-muted p-3">No Classes under this Grade yet: press «+ Add Class».</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">Send each class its link, or the message with it already written: its students make their own accounts, with their school e-mail. The classes of a grade have the same level and the same activities, each with its own tutors.</div>
    </div>

    <details class="zv-fold" id="name-level" @unless ($grade->level) open @endunless>
        <summary><strong>Name and level</strong> <span class="zv-fold-say">{{ $grade->name }} · {{ $grade->level->name ?? 'no level yet' }}</span></summary>
        <div class="zv-fold-in">
            <form method="POST" action="{{ url('admin/grades/' . $grade->id) }}" class="row g-3 align-items-end">
                @csrf
                @method('PUT')
                <div class="col-md-4">
                    <label class="form-label" for="grade-name">Grade name</label>
                    <input type="text" name="name" id="grade-name" class="form-control" value="{{ old('name', $grade->name) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="grade-level">Level</label>
                    <select name="grade_level_id" id="grade-level" class="form-control">
                        <option value="">Unassigned</option>
                        @foreach ($levels as $level)
                            <option value="{{ $level->id }}" @selected($grade->grade_level_id == $level->id)>{{ $level->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4"><button type="submit" class="btn btn-primary">Save</button></div>
            </form>
        </div>
    </details>

    {{-- Daniel, 2026-10-22: the language is chosen per Grade; saving copies it to every Class here. A Tutor can still change
         their own Class (My Students), and so can the Edit button in the Classes table above. --}}
    <details class="zv-fold" id="grade-language">
        <summary><strong>Language for this Grade</strong> <span class="zv-fold-say">{{ $languageOf($grade) }}</span></summary>
        <div class="zv-fold-in">
            <p>It is saved for every class of {{ $grade->name }}, also the ones added later. A tutor can change it afterwards for their own class.</p>
            <form method="POST" action="{{ route('admin.grades.language', $grade->id) }}" style="max-width: 520px">
                @csrf
                @method('PUT')
                @include('admin.partials.language-fields', ['settings' => $grade->languageSettings(), 'idPrefix' => 'grade'])
                <button type="submit" class="btn btn-primary">Save for the whole Grade</button>
            </form>
        </div>
    </details>

    {{-- Daniel, 2026-10-31: "i should be able to choose the month that a grade starts, because it can be
         independent from the school" - the Grade's own Month 1, else the school's. 2026-11-09: also the year's last month
         (the final exam's) and the tax return's, "unos dos o tres meses antes de finalizar el curso escolar"
         (App\Support\SchoolYear). --}}
    <details class="zv-fold" id="start-month">
        <summary><strong>School year: start month, last month and tax return</strong>
            <span class="zv-fold-say">{{ $monthName($yearStart) }} to {{ $monthName($yearEnd) }}{{ $progressionMonth ? ' · ' . now()->format('F') . ' is Month ' . $progressionMonth : '' }}</span></summary>
        <div class="zv-fold-in">
            @if (session('start_month_saved'))
                <div class="alert alert-success py-2">{{ session('start_month_saved') }}</div>
            @endif
            <p>
                The first month is Month 1 for {{ $grade->name }}: it decides which month's questions of the day its students get.
                The last one is the month of the final exam; the tax return (from the Intermediate on) comes two months before it
                unless you choose another month. A grade can have months of its own.
            </p>
            <div class="row g-4">
                <form method="POST" action="{{ route('admin.grades.start-month', $grade->id) }}" class="col-md-6">
                    @csrf
                    @method('PUT')
                    <label class="form-label" for="grade-start-month">{{ $grade->name }} starts in</label>
                    <select name="start_month" id="grade-start-month" class="form-control mb-2">
                        <option value="">As the school{{ $schoolStart ? ' (' . $monthName($schoolStart) . ')' : '' }}</option>
                        @for ($i = 1; $i <= 12; $i++)
                            <option value="{{ $i }}" @selected($grade->start_month === $i)>{{ $monthName($i) }}</option>
                        @endfor
                    </select>
                    <label class="form-label" for="grade-end-month">Its last month (final exam)</label>
                    <select name="end_month" id="grade-end-month" class="form-control mb-2">
                        <option value="">As the school ({{ $schoolEnd ? $monthName($schoolEnd) : 'the month before the start' }})</option>
                        @for ($i = 1; $i <= 12; $i++)
                            <option value="{{ $i }}" @selected($grade->end_month === $i)>{{ $monthName($i) }}</option>
                        @endfor
                    </select>
                    <label class="form-label" for="grade-tax-month">Tax return</label>
                    <select name="tax_month" id="grade-tax-month" class="form-control mb-3">
                        <option value="">Two months before the last ({{ $monthName($autoTax) }})</option>
                        @for ($i = 1; $i <= 12; $i++)
                            <option value="{{ $i }}" @selected($grade->tax_month === $i)>{{ $monthName($i) }}</option>
                        @endfor
                    </select>
                    <button type="submit" class="btn btn-primary">Save for this Grade</button>
                    <p class="mt-2 mb-0">
                        @if ($progressionMonth)
                            {{ now()->format('F') }} is <strong>Month {{ $progressionMonth }}</strong> for {{ $grade->name }}.
                        @else
                            No start month yet, for this Grade or the school.
                        @endif
                        The school year ends in <strong>{{ $monthName($yearEnd) }}</strong>; the tax return is in <strong>{{ $monthName($taxMonth) }}</strong>.
                    </p>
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
                    <select name="school_end_month" id="school-end-month" class="form-control mb-3">
                        <option value="">The month before the start (a whole year)</option>
                        @for ($i = 1; $i <= 12; $i++)
                            <option value="{{ $i }}" @selected($schoolEnd === $i)>{{ $monthName($i) }}</option>
                        @endfor
                    </select>
                    <button type="submit" class="btn btn-outline-primary">Save for the school</button>
                    <p class="mt-2 mb-0">
                        For every Grade in {{ $school->school_name ?? 'the school' }} without its own months.
                        All the Grades at once, and the holidays: <a href="{{ route('admin.school-month-settings') }}">{{ AdminMap::name('year') }}</a>.
                    </p>
                </form>
            </div>
        </div>
    </details>

    {{-- the same box as in Automation, with what this Grade's students have (Daniel, 2026-12-29) --}}
    @if ($school && !auth()->user()->isTutor())
    <details class="zv-fold" id="holidays">
        <summary><strong>Holidays</strong>
            <span class="zv-fold-say">{{ $nextHoliday ? $nextHoliday->name . ', ' . \App\Http\Controllers\Admin\SchoolCalendarController::days($nextHoliday->start_date, $nextHoliday->end_date) : 'none written yet' }}</span></summary>
        <div class="zv-fold-in">
            <p>The days without class: no activities are given, nobody is fined and the students see them on their calendar. They can be for the whole school, for {{ $grade->name }} or for one of its classes.</p>
            @include('admin.partials.school-calendar', ['holidaysOnly' => true, 'forGrade' => $grade])
        </div>
    </details>
    @endif

    @if ($canSeeCityProposals)
    <details class="zv-fold" id="city-proposals" @if ($waiting) open @endif>
        <summary><strong>City Proposals</strong> <span class="zv-fold-say">{{ $waiting ? $waiting . ' waiting for your answer' : ($cityProposals->count() ?: 'none yet') }}</span></summary>
        <div class="zv-fold-in">
            <p>The students of this grade propose a new name or a new quote for the city and vote on them. The one approved here is the one City Hall shows.</p>
            <div class="table-responsive">
            <table class="table mb-0 align-middle">
                <thead><tr><th>Type</th><th>Proposed value</th><th>Proposed by</th><th>Status</th><th></th></tr></thead>
                <tbody>
                @forelse ($cityProposals as $p)
                    <tr>
                        <td>{{ ucfirst($p->type) }}</td>
                        <td>"{{ $p->value }}"</td>
                        <td>{{ $p->proposer->nickname ?? '—' }}</td>
                        <td>{{ ucfirst($p->status) }}</td>
                        <td>
                            @if ($p->status === 'pending')
                                <div class="d-flex gap-1">
                                <form method="POST" action="{{ route('admin.city-proposals.approve', $p->id) }}">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-success">Approve</button>
                                </form>
                                <form method="POST" action="{{ route('admin.city-proposals.reject', $p->id) }}">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-danger">Reject</button>
                                </form>
                                </div>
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
    </details>
    @endif

    <details class="zv-fold" id="school">
        <summary><strong>Its school</strong> <span class="zv-fold-say">{{ $school->school_name ?? '—' }}</span></summary>
        <div class="zv-fold-in">
            <p class="mb-1"><strong>Name:</strong> {{ $school->school_name ?? '—' }}</p>
            <p class="mb-1"><strong>Domain:</strong> {{ $school->school_domain ?? '—' }}</p>
            <p class="mb-1"><strong>Country/Region:</strong> {{ $school->country_region ?? '—' }}</p>
            <p class="mb-2"><strong>Phone:</strong> {{ $school->school_phone ?? '—' }}</p>
            @if (auth()->user()->isSuperAdmin())
                <a href="{{ url('admin/school-domain') }}" class="btn btn-sm btn-outline-primary">Edit school</a>
            @endif
        </div>
    </details>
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
                        {{-- filled in by the Edit button's script below --}}
                        @include('admin.partials.language-fields', ['settings' => [], 'idPrefix' => 'editClass'])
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
        const language = document.getElementById('editClassLanguage');
        language.value = this.dataset.defaultLanguage || 'en';
        language.dispatchEvent(new Event('change')); // the levels say the class's language
        document.getElementById(this.dataset.languageMode === 'locked' ? 'editClassModeLocked' : 'editClassModeFree').checked = true;
        document.getElementById('editClassLevel').value = this.dataset.languageLevel || 'standard';
    });
});

</script>
@endpush
