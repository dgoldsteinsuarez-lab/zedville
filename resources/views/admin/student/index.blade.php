@extends('layouts.admin')

@section('title', 'Students')

@section('title_actions')
    <a href="{{ route('admin.registration.index', array_filter(['class' => request('class_id')])) }}" class="btn btn-primary">Register students</a>
@endsection

@section('content')
<form method="GET" action="{{ url('admin/student') }}" class="zv-filters">
    <input type="search" class="form-control" name="search" value="{{ request('search') }}" placeholder="Name, e-mail or Citizen ID" aria-label="Name, e-mail or Citizen ID">
    <select name="class_id" class="form-select" onchange="this.form.submit()" aria-label="Class">
        <option value="">All classes</option>
        @foreach ($grades as $class)
            <option value="{{ $class->id }}" @selected(request('class_id') == $class->id)>{{ $class->label }}</option>
        @endforeach
    </select>
    <button type="submit" class="btn btn-outline-primary">Search</button>
    <span class="zv-filters-say">{{ $students->count() }} {{ $students->count() === 1 ? 'student' : 'students' }}@if (request()->filled('search') || request()->filled('class_id')) · <a href="{{ url('admin/student') }}">see them all</a>@endif</span>
</form>

@php $mascots = $students->contains(fn ($student) => $student->mascotRelation); @endphp
<div class="card">
    <div class="table-responsive">
        <table class="table mb-0 align-middle zv-table">
            <thead>
                <tr><th>Student</th><th>Level</th><th>Class</th><th>Tutors</th><th>Citizen ID</th>@if ($mascots)<th>Mascot</th>@endif<th></th></tr>
            </thead>
            <tbody>
                @forelse ($students as $student)
                    @php $class = $student->gradeRelation; @endphp
                    <tr>
                        <td>
                            <a href="{{ url('admin/student/details/' . $student->id) }}" class="zv-who">{{ $student->name }}</a>
                            <span class="zv-under">{{ $student->email }}</span>
                        </td>
                        <td>{{ $class?->grade?->level?->name ?? '—' }}</td>
                        <td>{{ $class ? \App\Support\ClassLabel::make($class->grade?->name, $class->name) : 'No class yet' }}</td>
                        <td>{{ $class?->tutors->pluck('display_name')->filter()->implode(', ') ?: '—' }}</td>
                        <td class="text-nowrap">{{ $student->citizenId }}</td>
                        @if ($mascots)<td>{{ $student->mascotRelation?->name ?? '—' }}</td>@endif
                        <td>
                            <div class="zv-row-do">
                                <a href="{{ url('admin/student/details/' . $student->id) }}" class="btn btn-sm btn-outline-primary">Open</a>
                                <form action="{{ url('admin/impersonate/' . $student->id) }}" method="post">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-secondary" title="See Zedville as this student does">View as</button>
                                </form>
                                <a href="{{ url('admin/student/details/' . $student->id) }}#privacy" class="btn btn-sm btn-outline-danger">Delete</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-muted">No students here. <a href="{{ route('admin.registration.index') }}">Register students</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
