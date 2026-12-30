@extends('layouts.admin')

@section('title', 'Tutors and staff')

@php
    // the school being managed is already chosen, and only its classes are offered (2026-12-30)
    $chosen = (int) old('sid', session('selected_school') ?: ($schools->count() === 1 ? $schools->first()->id : 0));
    $super = auth()->user()->isSuperAdmin();
@endphp

@section('content')
<div class="container-fluid">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('temporary_password'))
        <div class="alert alert-warning">
            <strong>Temporary password (shown once — copy it now and give it to the user):</strong>
            <code>{{ session('temporary_password') }}</code>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-header"><strong>Add a tutor{{ $super ? ' or a school admin' : '' }}</strong></div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.staff.store') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Full name</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Name for the students</label>
                        <input type="text" name="nickname" class="form-control" value="{{ old('nickname') }}" required minlength="2" maxlength="30">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">E-mail</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">What are they?</label>
                        <select name="role" class="form-control" required>
                            <option value="3" @selected(old('role') == 3)>Tutor</option>
                            @if (auth()->user()->isSuperAdmin())
                                <option value="2" @selected(old('role') == 2)>School Admin</option>
                            @endif
                        </select>
                    </div>
                    @if ($super)
                        <div class="col-md-2">
                            <label class="form-label" for="staff-school">School</label>
                            <select name="sid" id="staff-school" class="form-control" required>
                                <option value="">Choose the school</option>
                                @foreach ($schools as $school)
                                    <option value="{{ $school->id }}" @selected($chosen === (int) $school->id)>{{ $school->school_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                    <div class="col-12">
                        <span class="form-label d-block">Which classes does the tutor have?</span>
                        <div id="staff-classes">
                            @foreach ($classes as $class)
                                <label class="me-3 mb-1" data-school="{{ $class->sid }}" @if ($super && $chosen !== (int) $class->sid) hidden @endif>
                                    <input type="checkbox" name="class_ids[]" value="{{ $class->id }}" @checked(in_array($class->id, (array) old('class_ids', [])))> {{ $class->full_name }}
                                </label>
                            @endforeach
                            <span class="text-muted" data-none @if ($classes->contains(fn ($class) => !$super || $chosen === (int) $class->sid)) hidden @endif>{{ $super && !$chosen ? 'Choose the school and its classes appear here.' : 'This school has no classes yet.' }}</span>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary mt-3">Create the account</button>
                <span class="text-muted ms-2">Then you see the password, once: copy it and give it to them.</span>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><strong>Accounts</strong></div>
        <div class="card-body p-0">
            <table class="table mb-0">
                <thead>
                    <tr><th>Name</th><th>For the students</th><th>E-mail</th><th>What they are</th><th>Classes</th><th></th></tr>
                </thead>
                <tbody>
                    @forelse ($staff as $member)
                        <tr>
                            <td>{{ $member->name }}@unless (session('selected_school'))<span class="zv-under">{{ $member->schoolRelation?->school_name ?? 'No school' }}</span>@endunless</td>
                            <td>{{ $member->nickname }}</td>
                            <td>{{ $member->email }}</td>
                            <td>{{ $member->role_name }}</td>
                            @if ($member->isTutor())
                                <td>
                                    @if ($member->tutoredClasses->isEmpty())<span class="text-danger">None yet</span>@else{{ \App\Support\ClassLabel::inOrder($member->tutoredClasses)->pluck('full_name')->implode(', ') }}@endif
                                    <details class="zv-change"><summary>Change</summary>
                                    <form method="POST" action="{{ route('admin.staff.classes', $member->id) }}">
                                        @csrf
                                        @foreach ($classes->where('sid', $member->sid) as $class)
                                            <label>
                                                <input type="checkbox" name="class_ids[]" value="{{ $class->id }}"
                                                    @checked($member->tutoredClasses->contains('id', $class->id))> {{ $class->full_name }}
                                            </label>
                                        @endforeach
                                        <button type="submit" class="btn btn-sm btn-primary">Save classes</button>
                                    </form></details>
                                </td>
                            @else
                                <td class="text-muted">—</td>
                            @endif
                            <td><div class="zv-row-do">
                                @if ((auth()->user()->isSuperAdmin() && !$member->isSuperAdmin()) || (auth()->user()->isSchoolAdmin() && $member->isTutor()))
                                    <form method="POST" action="{{ url('admin/impersonate/' . $member->id) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-secondary text-nowrap" title="See Zedville as this person does">View as</button>
                                    </form>
                                @endif
                                <form method="POST" action="{{ route('admin.staff.destroy', $member->id) }}" onsubmit="return confirm(@js("Delete the account of {$member->name}? It can't be undone. Their classes and students stay."))">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </div></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-muted p-3">No accounts yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // only the classes of the school that is chosen
    document.getElementById('staff-school')?.addEventListener('change', (e) => {
        const box = document.getElementById('staff-classes'), none = box.querySelector('[data-none]');
        let some = 0;
        box.querySelectorAll('[data-school]').forEach((label) => {
            const here = label.dataset.school === e.target.value;
            label.hidden = !here; some += here ? 1 : 0;
            if (!here) label.querySelector('input').checked = false;
        });
        none.hidden = some > 0; none.textContent = e.target.value ? 'This school has no classes yet.' : 'Choose the school and its classes appear here.';
    });
</script>
@endpush
