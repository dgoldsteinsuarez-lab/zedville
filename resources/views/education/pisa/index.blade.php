@extends('layouts.profile')

@section('title', __('pisa.title'))

@push('styles')
    @include('education.pisa._styles')
@endpush

{{-- The PISA page (PisaController::index; Daniel, 2026-11-16: "more attractive, more friendly and bigger ...
     without losing the practical aspect"): the student's progress and what to do next, what PISA is, then the
     levels as a path from Below Level 1 to Level 5. --}}
@section('content')
@php
    $pct = $progress['total'] ? $progress['done'] / $progress['total'] : 0;
    $circle = 2 * M_PI * 54;
@endphp
<div class="zp">
    <section class="zp-hero" aria-labelledby="zp-title">
        <div>
            <p class="zp-eyebrow">{{ __('pisa.eyebrow') }}</p>
            <h1 class="zp-title" id="zp-title">{{ __('pisa.title') }}</h1>
            <p class="zp-tagline">{{ __('pisa.tagline') }}</p>
            <div class="zp-actions">
                @if ($mine)
                    {{-- the round their class has (App\Support\PisaRounds) comes first --}}
                    <a href="{{ \App\Support\Learning::url($mine->title) }}" class="zp-btn zp-btn-main">▶ {{ \App\Support\Learning::name($mine->title) }}</a>
                @elseif ($next)
                    <a href="{{ route('academy.item', $next) }}" class="zp-btn zp-btn-main">▶ {{ __($progress['done'] ? 'pisa.continue' : 'pisa.start') }}</a>
                @endif
                <a href="{{ route('pisa.rounds') }}" class="zp-btn zp-btn-ghost">🗂️ {{ __('pisa_rounds.button') }}</a>
                <a href="{{ route('academy.maths.lesson', 'pisa') }}" class="zp-btn zp-btn-ghost">🧮 {{ __('maths.pisa') }}</a>
            </div>
            <p class="zp-next">
                @if ($mine)
                    {{ __('learning.yours') }} · {{ __('calendar.' . ($mine->position === 'required' ? 'required' : 'optional') . '_one') }} · {{ __('learning.until', ['date' => \Carbon\Carbon::parse($mine->until)->locale(app()->getLocale())->shortDay()]) }}
                @elseif ($next)
                    {{ __('pisa.next_up') }}{{ colon() }} <strong>{{ ct('curriculum', $next->title) }}</strong> · {{ ct('activities', $next->pisaLevel->name) }}
                @else
                    {{ __('pisa.all_done') }}
                @endif
            </p>
        </div>
        <div class="zp-hero-card">
            <svg class="zp-ring" viewBox="0 0 132 132" role="img" aria-label="{{ __('pisa.progress_done', ['done' => $progress['done'], 'total' => $progress['total']]) }}">
                <circle class="zp-ring-track" cx="66" cy="66" r="54"/>
                <circle class="zp-ring-fill" cx="66" cy="66" r="54" stroke-dasharray="{{ round($circle, 2) }}" stroke-dashoffset="{{ round($circle * (1 - $pct), 2) }}"/>
                <text x="66" y="70" text-anchor="middle">{{ $progress['done'] }}</text>
                <text x="66" y="92" text-anchor="middle" class="zp-ring-of">/ {{ $progress['total'] }}</text>
            </svg>
            <p>{{ __('pisa.progress_done', ['done' => $progress['done'], 'total' => $progress['total']]) }}</p>
            <p>⭐ {{ trans_choice('pisa.progress_perfect', $progress['perfect'], ['count' => $progress['perfect']]) }}</p>
            {{-- the student's own month (App\Support\PerfectMonth): five perfect ones give a FinHero point --}}
            @php $goal = \App\Support\PerfectMonth::GOAL; @endphp
            <div class="zp-month">
                <span class="zp-stars" aria-hidden="true">{{ str_repeat('★', $perfect) }}<i>{{ str_repeat('★', $goal - $perfect) }}</i></span>
                <p>{{ __('pisa.month_count', ['count' => $perfect, 'goal' => $goal]) }}</p>
                <p>{{ $perfect >= $goal ? __('pisa.month_won') : __('pisa.month_point', ['goal' => $goal]) }}</p>
            </div>
        </div>
    </section>

    <div class="zp-facts">
        <div class="zp-fact">
            <span class="zp-fact-icon" aria-hidden="true">🌍</span>
            <div>
                <h2>{{ __('pisa.fact_test_title') }}</h2>
                <p>{{ __('pisa.fact_test', ['grade' => __('pisa.explainer_grade')]) }}</p>
            </div>
        </div>
        <div class="zp-fact">
            <span class="zp-fact-icon" aria-hidden="true">🧾</span>
            <div>
                <h2>{{ __('pisa.fact_life_title') }}</h2>
                <p>{{ __('pisa.fact_life') }}</p>
            </div>
        </div>
        <div class="zp-fact">
            <span class="zp-fact-icon" aria-hidden="true">📶</span>
            <div>
                <h2>{{ __('pisa.fact_levels_title') }}</h2>
                <p>{{ __('pisa.fact_levels') }}</p>
            </div>
        </div>
    </div>
    {{-- the longer explanation: not for hybrid classes ("no es necesario explicar, solo informar") --}}
    @unless (\App\Support\Hybrid::on())
        <details class="zp-more">
            <summary>{{ __('pisa.what_is_pisa') }}</summary>
            <div>
                <p>{!! str_replace(':grade', '<strong>' . e(__('pisa.explainer_grade')) . '</strong>', e(__('pisa.explainer_p1'))) !!}</p>
                <p>{!! str_replace(':fla', '<strong>' . e(__('pisa.financial_literacy_assessment')) . '</strong>', e(__('pisa.explainer_p2'))) !!}</p>
            </div>
        </details>
    @endunless

    @if ($realExams->isNotEmpty())
        <h2 class="zp-section-title">{{ __('academy.real_exam_section') }}</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 mb-6 mt-3">
            @foreach ($realExams as $exam)
                @include('education.academy._item-card', ['item' => $exam])
            @endforeach
        </div>
    @endif

    <h2 class="zp-section-title">{{ __('pisa.proficiency_levels') }}</h2>
    <p class="zp-section-hint">{{ __('pisa.proficiency_levels_hint') }}</p>
    @if ($levels->isEmpty())
        <p class="zp-empty">{{ __('pisa.no_levels_yet') }}</p>
    @else
        <ol class="zp-path">
            @foreach ($levels as $level)
                @php $p = $levelProgress[$level->id]; @endphp
                <li class="zp-l{{ min(6, max(1, (int) $level->sort_order)) }}">
                    <a href="{{ route('pisa.level', $level) }}" class="zp-level">
                        <span class="zp-badge" aria-hidden="true">{{ \App\Support\PisaPath::badge($level) }}</span>
                        <span class="zp-level-text">
                            <span class="zp-level-name">
                                {{ ct('activities', $level->name) }}
                                @if ($level->name === 'Level 2')<span class="zp-baseline">{{ __('pisa.baseline') }}</span>@endif
                            </span>
                            @if ($level->description)
                                <span class="zp-level-desc">{{ ct('activities', $level->description) }}</span>
                            @endif
                        </span>
                        <span class="zp-level-side">
                            <span class="zp-bar" aria-hidden="true"><span style="width: {{ $p['total'] ? round($p['done'] / $p['total'] * 100) : 0 }}%"></span></span>
                            <span class="zp-level-meta">
                                {{ __('pisa.level_done', ['done' => $p['done'], 'total' => $p['total']]) }}@if ($p['perfect']) · ⭐ {{ $p['perfect'] }}@endif
                            </span>
                        </span>
                        <span class="zp-go" aria-hidden="true">›</span>
                    </a>
                </li>
            @endforeach
        </ol>
    @endif

    <p class="zp-disclaimer">{{ __('exams.disclaimer') }}</p>
</div>
@endsection
