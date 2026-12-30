@extends('layouts.admin')

@section('title', 'PISA levels')

@section('content')
{{-- PISA's official levels, to read; «Change» opens what is written in each one. --}}
@php
    $points = fn ($level) => match (true) {
        $level->min_score !== null && $level->max_score !== null => 'from ' . round($level->min_score) . ' to ' . round($level->max_score) . ' points',
        $level->max_score !== null => 'less than ' . round($level->max_score) . ' points',
        $level->min_score !== null => 'more than ' . round($level->min_score) . ' points',
        default => null,
    };
    $domains = $levels->pluck('domain')->unique()->count() > 1;
@endphp
<div class="container-fluid">
    <p>They are an international standard, the same for every school and for the five levels of Zedville.</p>
    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if ($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    <details class="zv-how"><summary>Zedville and the OECD</summary>
        <p>PISA activities are original Zedville practice material inspired by the published PISA financial literacy framework.
            Zedville is not affiliated with or endorsed by the OECD - many activities are adapted from the OECD's released sample units (new names, figures and graphics); students see this disclaimer on every PISA page.</p>
    </details>

    @forelse ($levels as $level)
        <div class="card mb-3"><div class="card-body p-3">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
                <h2 class="fs-18 fw-700 mb-0">{{ $level->name }} <span class="fw-normal text-muted fs-16">{{ collect([$domains ? $level->domain : null, $points($level)])->filter()->map(fn ($one) => '· ' . $one)->implode(' ') }}</span></h2>
                <div class="zv-row-do">
                    <a href="{{ route('admin.pisa.activities', $level) }}" class="btn btn-sm btn-outline-primary">Its activities</a>
                    <form method="POST" action="{{ url('admin/pisa/' . $level->id) }}" onsubmit="return confirm('Delete this PISA level?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                    </form>
                </div>
            </div>
            @if ($level->description)<p class="mt-2 mb-0" style="line-height: 1.5">{{ $level->description }}</p>@endif
            <details class="zv-change">
                <summary>Change it</summary>
                <form method="POST" action="{{ url('admin/pisa/' . $level->id) }}" class="row g-2">
                    @csrf @method('PUT')
                    @include('admin.pisa._fields')
                    <div class="col-12"><button type="submit" class="btn btn-sm btn-primary">Save</button></div>
                </form>
            </details>
        </div></div>
    @empty
        <p class="text-muted">No PISA levels yet.</p>
    @endforelse

    <details class="zv-fold" id="new">
        <summary><strong>Add a level</strong> <span class="zv-fold-say">only if PISA adds one</span></summary>
        <div class="zv-fold-in">
            <form method="POST" action="{{ url('admin/pisa') }}" class="row g-3">
                @csrf
                @include('admin.pisa._fields', ['level' => null])
                <div class="col-12"><button type="submit" class="btn btn-primary">Add level</button></div>
            </form>
        </div>
    </details>

    @if ($pisaCategory)
    <div class="card mt-4 mb-4">
        <div class="card-header"><strong>PISA exams</strong> <span class="text-muted">· one attempt per student; only the tutors and the school see the result, in {{ \App\Support\AdminMap::name('exams') }}</span></div>
        <ul class="list-group list-group-flush">
            @forelse ($realExams as $exam)
                <li class="list-group-item d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <span>
                        {{ $exam->title }} <span class="text-muted">({{ $exam->questions_count }} questions)</span>
                        @if ($exam->is_active)
                            <span class="zv-tag zv-tag--green">Active</span>
                        @else
                            <span class="zv-tag">Draft: the students don't see it yet</span>
                        @endif
                        @if ($exam->start_date) <span class="text-muted small">{{ $exam->start_date->format('j M Y') }}@if ($exam->end_date) – {{ $exam->end_date->format('j M Y') }}@endif</span> @endif
                    </span>
                    <span class="d-flex gap-2">
                        <a href="{{ url('admin/curriculum/items/' . $exam->id . '/questions') }}" class="btn btn-sm btn-outline-primary">Questions</a>
                        <a href="{{ url('admin/curriculum/categories/' . $pisaCategory->id . '/items') }}" class="btn btn-sm btn-outline-secondary">Switch it on and set its days</a>
                    </span>
                </li>
            @empty
                <li class="list-group-item text-muted">None yet: add one in {{ \App\Support\AdminMap::name('curriculum') }} and tick "Real exam".</li>
            @endforelse
        </ul>
    </div>
    @endif
</div>
@endsection
