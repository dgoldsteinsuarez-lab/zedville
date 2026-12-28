@extends('layouts.profile')
@section('no_page_back', '1'){{-- has its own back link at the top --}}

@section('title', ct('activities', $pisaLevel->domain) . ' - ' . ct('activities', $pisaLevel->name))

@push('styles')
    @include('education.pisa._styles')
@endpush

{{-- A PISA level (PisaController::level): what students at that level can do, how much of it this student has
     done, and its activities as big cards - each to practise, or to play against the clock (Daniel, 2026-10-21: "a
     Game Option, where they play alone"), which feeds the same submit and the month's five perfect ones. --}}
@section('content')
<div class="zp zp-l{{ min(6, max(1, (int) $pisaLevel->sort_order)) }}">
    <a href="{{ route('pisa.index') }}" class="zvBackBtn zp-back items-center gap-2 py-2 px-4 text-sm">&larr; {{ __('pisa.title') }}</a>

    <section class="zp-level-hero">
        <span class="zp-badge zp-badge-big" aria-hidden="true">{{ \App\Support\PisaPath::badge($pisaLevel) }}</span>
        <div>
            <p class="zp-eyebrow" style="color: var(--zp-green)">{{ ct('activities', $pisaLevel->domain) }}</p>
            <h1>
                {{ ct('activities', $pisaLevel->name) }}
                @if ($pisaLevel->name === 'Level 2')<span class="zp-baseline" style="vertical-align: middle">{{ __('pisa.baseline') }}</span>@endif
            </h1>
            @if ($pisaLevel->description)
                <p class="zp-level-desc">{{ ct('activities', $pisaLevel->description) }}</p>
            @endif
            <span class="zp-bar" aria-hidden="true"><span style="width: {{ $progress['total'] ? round($progress['done'] / $progress['total'] * 100) : 0 }}%"></span></span>
            <span class="zp-level-meta">
                {{ __('pisa.level_done', ['done' => $progress['done'], 'total' => $progress['total']]) }}@if ($progress['perfect']) · ⭐ {{ trans_choice('pisa.progress_perfect', $progress['perfect'], ['count' => $progress['perfect']]) }}@endif
            </span>
        </div>
    </section>

    @if ($items->isEmpty())
        <p class="zp-empty">{{ __('pisa.no_activities_for_your_grade') }}</p>
    @else
        <div class="zp-cards">
            @foreach ($items as $item)
                @include('education.pisa._activity-card', ['item' => $item])
            @endforeach
        </div>
    @endif

    <nav class="zp-level-nav" aria-label="{{ __('pisa.proficiency_levels') }}">
        @if ($previous)
            <a href="{{ route('pisa.level', $previous) }}" class="zp-btn zp-btn-line">← {{ ct('activities', $previous->name) }}</a>
        @else
            <span></span>
        @endif
        @if ($following)
            <a href="{{ route('pisa.level', $following) }}" class="zp-btn zp-btn-line">{{ ct('activities', $following->name) }} →</a>
        @endif
    </nav>

    <p class="zp-disclaimer">{{ __('exams.disclaimer') }}</p>
</div>
@endsection
