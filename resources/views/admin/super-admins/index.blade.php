@extends('layouts.admin')

@section('title', 'Super Admins')

{{-- Who looks after the schools with the Owner (Daniel, 2026-12-30: "5 different superadmin, and each admin would handle about 20
     school"): each one with their account and their schools. Admin\SuperAdminController. $admins, $schools. --}}
@section('title_actions')
    <a href="#new" class="btn btn-primary">+ Add a Super Admin</a>
@endsection

@section('content')
@php
    $made = session('super_admin_password');
    $new = $made ? $admins->firstWhere('id', $made['id']) : null;
    $free = $schools->whereNull('super_admin_id');
@endphp
<div class="zvo">
    @if ($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    @if ($new)
        @php
            $theirs = \Illuminate\Support\Arr::join($new->schools->pluck('school_name')->all(), ', ', ' and ');
            $message = 'Hello ' . \Illuminate\Support\Str::before($new->name, ' ') . ",\n\n" . match (true) {
                $new->schools->isEmpty() => 'You are going to look after schools in Zedville.',
                $new->schools->count() > 10 => 'You look after ' . $new->schools->count() . ' schools in Zedville: you find them when you log in.',
                default => 'You look after ' . ($new->schools->count() === 1 ? 'this school' : 'these schools') . ' in Zedville: ' . $theirs . '.',
            } . "\n\n"
                . "Log in here: " . route('login') . "\nE-mail: " . $new->email . "\nPassword: " . $made['password'] . "\n\n"
                . ($new->promised_at ? '' : "The first time, Zedville asks you to promise that you keep the students' data secret. ")
                . "At the top of the screen you choose the school, and Help explains how to do each thing. If you ever need another password, ask me for it.";
        @endphp
        <section class="zvo-new" role="status">
            <h2>{{ session('success') }}</h2>
            <p>Copy this message and send it. The password is shown only this once: if it gets lost, give them another one.</p>
            <textarea class="form-control" rows="11" readonly aria-label="Message">{{ $message }}</textarea>
            <div>
                <button type="button" class="btn btn-primary" data-copy="{{ $message }}">Copy the message</button>
                <button type="button" class="btn btn-outline-primary" data-copy="{{ $made['password'] }}">Copy only the password</button>
            </div>
        </section>
        @include('admin.partials.copy-buttons')
    @endif

    @if ($admins->isEmpty())
        <p class="zvo-none">There is none yet: you look after every school yourself. When they are many, share them out: add somebody's account, choose their schools, and that person sees only those.</p>
    @else
        <div class="zvo-cards">
            @foreach ($admins as $admin)
                @include('admin.super-admins.card', ['admin' => $admin, 'change' => true])
            @endforeach
        </div>
    @endif

    <details class="zv-fold is-new" id="new" @if ($admins->isEmpty() || ($errors->any() && !old('admin') && old('name') !== null)) open @endif>
        <summary><strong>+ Add a Super Admin</strong></summary>
        <form method="POST" action="{{ route('admin.super-admins.store') }}" class="zv-fold-in">
            @csrf
            <div class="zvo-fields">
                <label>Name <input type="text" name="name" class="form-control" value="{{ old('admin') ? '' : old('name') }}" required maxlength="255"></label>
                <label>E-mail <input type="email" name="email" class="form-control" value="{{ old('admin') ? '' : old('email') }}" required maxlength="255"></label>
                <label>Password <input type="text" name="password" class="form-control" minlength="8" maxlength="72" autocomplete="off" placeholder="Empty: Zedville makes one"></label>
            </div>
            @if ($free->isNotEmpty())
                <fieldset>
                    <legend>Which schools do they look after?</legend>
                    @foreach ($free as $school)
                        <label><input type="checkbox" class="form-check-input" name="schools[]" value="{{ $school->id }}" @checked(in_array($school->id, (array) old('schools', [])))> {{ $school->school_name }}</label>
                    @endforeach
                </fieldset>
            @endif
            <button type="submit" class="btn btn-primary">Create the account</button>
            <span class="text-muted ms-2">Then you get a message with the password, ready to send.</span>
        </form>
    </details>

    @if ($admins->isNotEmpty() && $schools->isNotEmpty())
        {{-- with many schools it stays folded; «Choose their schools» and saving open it (#schools) --}}
        <details class="zv-fold zvo-share" id="schools" @if ($schools->count() <= 20) open @endif>
            <summary><strong>Who looks after each school</strong> <span class="zv-fold-say">{{ $schools->count() }} {{ \Illuminate\Support\Str::plural('school', $schools->count()) }}</span></summary>
            <form method="POST" action="{{ route('admin.super-admins.schools') }}" class="zv-fold-in">
                @csrf @method('PUT')
                @if ($schools->count() > 10)<input type="search" class="form-control" placeholder="Find a school" aria-label="Find a school" data-zvo-find>@endif
                <ul>
                    @foreach ($schools as $school)
                        <li data-name="{{ $school->school_name }}"><label for="of-{{ $school->id }}">{{ $school->school_name }}</label>
                            <select id="of-{{ $school->id }}" name="of[{{ $school->id }}]" class="form-select">
                                <option value="">You, the Owner</option>
                                @foreach ($admins as $admin)
                                    <option value="{{ $admin->id }}" @selected((int) $school->super_admin_id === (int) $admin->id)>{{ $admin->name }}</option>
                                @endforeach
                            </select></li>
                    @endforeach
                </ul>
                <button type="submit" class="btn btn-primary">Save</button>
            </form>
        </details>
    @endif
</div>
@endsection

@push('scripts')
<script>
    // the list of the schools, only those with what is written, with or without its accents
    const zvoPlain = (text) => text.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().trim();
    document.querySelector('[data-zvo-find]')?.addEventListener('input', (e) => {
        const words = zvoPlain(e.target.value);
        document.querySelectorAll('.zvo-share li').forEach((row) => { row.hidden = !zvoPlain(row.dataset.name).includes(words); });
    });
    // Enter in the box looks for a school: it doesn't save
    document.querySelector('[data-zvo-find]')?.addEventListener('keydown', (e) => { if (e.key === 'Enter') e.preventDefault(); });
</script>
@endpush
