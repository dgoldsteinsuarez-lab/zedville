@extends('layouts.admin')

@section('title', 'School year and holidays')

@push('styles')
<style>
    .zv-months th { white-space: nowrap; }
    .zv-months select.form-control { min-width: 210px; }
    /* over the theme's .themeTable .table tbody tr td */
    .themeTable .zv-months tbody tr.zv-months__school td { background-color: #f3f8f5; }
    .themeTable .zv-months tbody tr.zv-months__grade td:first-child { padding-left: 2rem; }
</style>
@endpush

@section('content')
{{-- Daniel, 2026-11-15: "puede darse el caso de que grados en la misma escuela tengan un inicio de mes
     diferente, debo poder modificarlo para cada grado" - the school's months, and under it each Grade's:
     its own, or "Same as the school" (App\Support\SchoolYear). And its holidays since 2026-12-26: «¿dónde puedo
     poner las pausas por vacaciones?» (admin.partials.school-calendar, App\Services\SchoolCalendar). --}}
@php
    $monthName = fn ($m) => date('F', mktime(0, 0, 0, $m, 1));
    $wrap = fn ($m) => ($m - 1 + 120) % 12 + 1;
    // after a failed save, what was chosen
    $value = fn (string $key, $stored) => session()->hasOldInput() ? old($key) : $stored;
@endphp
<div class="adminHeading">
    <h1 class="d-flex align-items-center theme-text-dark fw-500 fs-16 mab-20">School year and holidays</h1>
</div>
@if ($schools->isNotEmpty())
<div class="themeCard card card-custom card-stretch gutter-b mab-15">
    <div class="card-body pall-30">
        <h2 class="fs-18 fw-700 mb-1">Holidays</h2>
        <p class="text-muted small">The days without class, for the whole school, a Grade or a class. In them no activities are given, nobody is fined and the students see them on their calendar.</p>
        @foreach ($schools as $school)@include('admin.partials.school-calendar', ['holidaysOnly' => true])@endforeach
    </div>
</div>
@endif
<div class="themeCard card card-custom card-stretch gutter-b mab-15">
    <div class="card-body pall-30">
        <h2 class="fs-18 fw-700 mb-1">School year</h2>
        <p class="text-muted small mb-1">
            Month 1 decides which month's Log In Questions and Monthly Questions the students get. A Grade follows its
            school unless you choose its own months here, for example a Grade that starts in January.
        </p>
        <p class="text-muted small">
            The last month is the month of the final exam: the months after it, up to the next Month 1, are holidays by themselves. The tax return (from the Intermediate on) is two months before
            the last month unless you choose another month.
        </p>
        @if (session('months_saved'))
            <div class="alert alert-success py-2">{{ session('months_saved') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger py-2">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('admin.school-month-settings.update') }}">
            @csrf
            @method('PUT')
            @if (request('school'))<input type="hidden" name="school" value="{{ (int) request('school') }}">@endif
            <div class="themeTable">
                <div class="table-responsive">
                    <table class="table w-100 align-middle zv-months">
                        <thead>
                            <tr>
                                <th>School and its Grades</th>
                                <th>Starts in (Month 1)</th>
                                <th>Last month (final exam)</th>
                                <th>Tax return</th>
                                <th>{{ now()->format('F') }} is</th>
                            </tr>
                        </thead>
                        @forelse ($schools as $school)
                            @php
                                $schoolStart = $school->start_month ? (int) $school->start_month : null;
                                $schoolEnd = $school->end_month ? (int) $school->end_month : null;
                                $now = \App\Models\SchoolMonthSetting::progressionMonth($schoolStart);
                                $field = 'schools.' . $school->id . '.';
                            @endphp
                            <tbody>
                                <tr class="zv-months__school">
                                    <td>
                                        <strong>{{ $school->school_name }}</strong>
                                        <div class="text-muted small">The whole school</div>
                                    </td>
                                    <td>
                                        <select name="schools[{{ $school->id }}][start_month]" class="form-control" aria-label="{{ $school->school_name }} starts in">
                                            @unless ($schoolStart)
                                                <option value="">Choose a month</option>
                                            @endunless
                                            @for ($i = 1; $i <= 12; $i++)
                                                <option value="{{ $i }}" @selected((int) $value($field . 'start_month', $schoolStart) === $i)>{{ $monthName($i) }}</option>
                                            @endfor
                                        </select>
                                    </td>
                                    <td>
                                        <select name="schools[{{ $school->id }}][end_month]" class="form-control" aria-label="{{ $school->school_name }}'s last month">
                                            <option value="">The month before the start{{ $schoolStart ? ' (' . $monthName($wrap($schoolStart - 1)) . ')' : '' }}</option>
                                            @for ($i = 1; $i <= 12; $i++)
                                                <option value="{{ $i }}" @selected((int) $value($field . 'end_month', $schoolEnd) === $i)>{{ $monthName($i) }}</option>
                                            @endfor
                                        </select>
                                    </td>
                                    <td class="text-muted small">For each Grade</td>
                                    <td>{{ $now ? 'Month ' . $now : '—' }}</td>
                                </tr>
                                @forelse ($grades->get($school->id, collect()) as $grade)
                                    @php
                                        $autoEnd = $schoolEnd ?: $wrap(\App\Support\SchoolYear::startMonth($grade, $school->id) - 1);
                                        $autoTax = $wrap(\App\Support\SchoolYear::endMonth($grade, $school->id) - \App\Support\SchoolYear::TAX_BEFORE_END);
                                        $now = \App\Models\SchoolMonthSetting::progressionMonth($grade->start_month ?: $schoolStart);
                                        $field = 'grades.' . $grade->id . '.';
                                    @endphp
                                    <tr class="zv-months__grade">
                                        <td>
                                            <a href="{{ route('admin.grades.general-information', $grade->id) }}">{{ $grade->name }}</a>
                                            <div class="text-muted small">{{ $grade->level->name ?? 'No level yet' }}</div>
                                        </td>
                                        <td>
                                            <select name="grades[{{ $grade->id }}][start_month]" class="form-control" aria-label="{{ $grade->name }} starts in">
                                                <option value="">Same as the school{{ $schoolStart ? ' (' . $monthName($schoolStart) . ')' : '' }}</option>
                                                @for ($i = 1; $i <= 12; $i++)
                                                    <option value="{{ $i }}" @selected((int) $value($field . 'start_month', $grade->start_month) === $i)>{{ $monthName($i) }}</option>
                                                @endfor
                                            </select>
                                        </td>
                                        <td>
                                            <select name="grades[{{ $grade->id }}][end_month]" class="form-control" aria-label="{{ $grade->name }}'s last month">
                                                <option value="">{{ $schoolEnd ? 'Same as the school' : 'The month before its start' }} ({{ $monthName($autoEnd) }})</option>
                                                @for ($i = 1; $i <= 12; $i++)
                                                    <option value="{{ $i }}" @selected((int) $value($field . 'end_month', $grade->end_month) === $i)>{{ $monthName($i) }}</option>
                                                @endfor
                                            </select>
                                        </td>
                                        <td>
                                            <select name="grades[{{ $grade->id }}][tax_month]" class="form-control" aria-label="{{ $grade->name }}'s tax return">
                                                <option value="">Two months before the last ({{ $monthName($autoTax) }})</option>
                                                @for ($i = 1; $i <= 12; $i++)
                                                    <option value="{{ $i }}" @selected((int) $value($field . 'tax_month', $grade->tax_month) === $i)>{{ $monthName($i) }}</option>
                                                @endfor
                                            </select>
                                        </td>
                                        <td>{{ $now ? 'Month ' . $now : '—' }}</td>
                                    </tr>
                                @empty
                                    <tr class="zv-months__grade">
                                        <td colspan="5" class="text-muted">No Grades in {{ $school->school_name }} yet: add them in <a href="{{ route('admin.grades.index') }}">Grades</a>.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        @empty
                            <tbody>
                                <tr><td colspan="5" class="text-muted">No schools yet.</td></tr>
                            </tbody>
                        @endforelse
                    </table>
                </div>
            </div>
            <div class="text-center mt-3">
                <button type="submit" class="btn btn-primary px-4">Save</button>
            </div>
        </form>
    </div>
</div>
@endsection
