@extends('layouts.admin')

@section('title', 'Undo or correct a payment')

@section('content')
<div class="container-fluid">
    <p>A payment can be undone once, and an account can never go below zero. Your reason stays written in the student's account.</p>

    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if (session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
    @if ($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    <form method="GET" action="{{ route('admin.ledger.index') }}" class="zv-filters">
        <select name="student_id" class="form-select" onchange="if (this.value) this.form.submit()" aria-label="Student" required>
            <option value="">Choose the student</option>
            @foreach ($students as $place => $some)
                <optgroup label="{{ $place }}">
                    @foreach ($some as $s)<option value="{{ $s->id }}" @selected($student && $student->id === $s->id)>{{ $s->name }}{{ $s->nickname && $s->nickname !== $s->name ? ' (' . $s->nickname . ')' : '' }}</option>@endforeach
                </optgroup>
            @endforeach
        </select>
        <button class="btn btn-outline-primary">See the account</button>
    </form>

    @if ($student)
        <div class="card mb-3"><div class="card-body p-4 d-flex flex-wrap align-items-baseline gap-2">
            <span>Current account of <a href="{{ url('admin/student/details/' . $student->id) }}#bank">{{ $student->name }}</a>:</span> <strong style="font-size: 24px">Ƶ {{ number_format($balance, 2) }}</strong>
        </div></div>
        @include('admin.partials.movements')

        <details class="zv-fold" id="set-balance">
            <summary><strong>Set the balance by hand</strong> <span class="zv-fold-say">only when nothing else mends it: a new line says why</span></summary>
            <div class="zv-fold-in">
                <form method="POST" action="{{ route('admin.ledger.reset') }}" class="row g-3">
                    @csrf
                    <input type="hidden" name="student_id" value="{{ $student->id }}">
                    <div class="col-md-3"><label class="form-label" for="new-balance">New balance (Ƶ)</label><input type="number" step="0.01" min="0" name="new_balance" id="new-balance" class="form-control" required></div>
                    <div class="col-md-6"><label class="form-label" for="balance-why">Reason</label><input type="text" name="reason" id="balance-why" class="form-control" required minlength="5" maxlength="500"></div>
                    <div class="col-md-3 d-flex align-items-end"><button class="btn btn-warning" onclick="return confirm('Reset this balance? A new adjustment line will be added.')">Reset balance</button></div>
                </form>
            </div>
        </details>
    @endif
</div>
@endsection
