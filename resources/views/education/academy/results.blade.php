@extends('layouts.profile')
@section('no_page_back', '1'){{-- has its own back link at the top --}}

@section('title', ct('curriculum', $item->title) . ' - Results')

@section('content')
@php
    $round = $round ?? null;
    $backUrl = match (true) {
        $round !== null => route('pisa.round', $round),
        (bool) $item->category->is_pisa_practice => $item->pisaLevel ? route('pisa.level', $item->pisaLevel) : route('pisa.index'),
        default => route('academy.category', $item->category),
    };
    $backLabel = match (true) {
        $round !== null => \App\Support\Learning::name('pisa-' . $round),
        (bool) $item->category->is_pisa_practice => __('messages.nav_pisa'),
        default => ct('curriculum', $item->category->name),
    };
@endphp
<div class="flex flex-col items-start justify-between pb-2 space-y-4 lg:items-center lg:space-y-0 lg:flex-row">
    <a href="{{ $backUrl }}" class="zvBackBtn inline-flex items-center gap-2 py-2 px-4 text-sm">&larr; {{ $backLabel }}</a>
</div>

{{-- The mark and what to do next on the left, the answers beside them in their own panel: one screen (Daniel,
     2026-12-25: "en PISA tengo que scroll down para ver la parte final"). --}}
@php $handedIn = $item->is_real_exam && empty($released); @endphp
<div @class(['zv-result', 'is-plain' => $handedIn])>
    <section class="zv-result-side">
        @if ($item->pisaLevel)
            <p class="zv-result-level zp-l{{ min(6, max(1, (int) $item->pisaLevel->sort_order)) }}">
                <span class="zp-badge" aria-hidden="true">{{ \App\Support\PisaPath::badge($item->pisaLevel) }}</span>
                {{ ct('activities', $item->pisaLevel->name) }}
            </p>
        @endif
        <h2>{{ ct('curriculum', $item->title) }}</h2>

    @if ($handedIn)
        {{-- A real exam's mark is the tutor's until they release it (Daniel,
             2026-10-22 and 2026-10-31) - until then the student only sees
             that it was handed in. --}}
        <div class="text-center py-4">
            <div class="text-4xl mb-3">&#9989;</div>
            <p class="text-lg font-semibold mb-2">{{ __('exams.submitted_title') }}</p>
            <p class="text-gray-600 mb-2">{{ __('exams.submitted_text') }}</p>
            <p class="text-sm text-gray-500 mb-0">{{ __('exams.submitted_on', ['date' => $attempt->completed_at?->longDateTime()]) }}</p>
        </div>
    @else
        @if ($item->is_real_exam)
            <p class="text-sm text-gray-500 mb-0">{{ __('exams.your_result') }}</p>
        @endif
        {{-- the mark in a ring, and a word of encouragement for practice (Daniel, 2026-11-16: "more friendly") --}}
        @php
            $share = $attempt->total_questions ? $attempt->score / $attempt->total_questions : 0;
            $circle = 2 * M_PI * 48;
            $cheer = $share >= 1 ? 'cheer_perfect' : ($share >= 0.5 ? 'cheer_good' : 'cheer_try');
        @endphp
        <svg class="zv-score-ring {{ $share >= 1 ? 'is-perfect' : '' }}" viewBox="0 0 120 120" role="img" aria-label="{{ $attempt->score }} / {{ $attempt->total_questions }}">
            <circle class="zv-ring-track" cx="60" cy="60" r="48"/>
            <circle class="zv-ring-fill" cx="60" cy="60" r="48" stroke-dasharray="{{ round($circle, 2) }}" stroke-dashoffset="{{ round($circle * (1 - $share), 2) }}"/>
            <text x="60" y="68" text-anchor="middle">{{ $attempt->score }}<tspan class="zv-ring-of">/{{ $attempt->total_questions }}</tspan></text>
        </svg>
        @unless ($item->is_real_exam)
            <p class="zv-cheer">{{ __('pisa.' . $cheer) }}</p>
        @endunless
    @endif

    {{-- PISA practice goes on to the next activity on the path (App\Support\PisaPath) - or, in a topic's round, to the
         one of its activities that isn't done yet, and then back to the round --}}
    @php
        $nextActivity = null;
        if ($round) {
            $did = app(\App\Services\LearningActivities::class)->state(auth()->user(), 'pisa-' . $round)->now;
            $nextActivity = \App\Support\PisaRounds::items($round)->first(fn ($other) => $other->id !== $item->id && !in_array((string) $other->id, $did, true));
        } elseif ($item->category->is_pisa_practice && !$item->is_real_exam) {
            $nextActivity = \App\Support\PisaPath::after($item);
        }
        $to = fn ($activity) => route('academy.item', array_filter(['item' => $activity, 'round' => $round]));
    @endphp
        <div class="zv-result-go">
            @if ($nextActivity)
                <a href="{{ $to($nextActivity) }}" class="themeBtn">{{ __('pisa.next_activity') }} →</a>
            @else
                @include('partials.finish', ['inline' => true, 'to' => $item->is_real_exam ? route('dashboard') : $backUrl])
            @endif
            @unless ($item->is_real_exam)
                <a href="{{ $to($item) }}" class="secondaryBtn">{{ __('academy.try_again') }}</a>
            @endunless
        </div>
        @if ($nextActivity)
            <p class="zv-next-name">{{ ct('curriculum', $nextActivity->title) }} · {{ ct('activities', $nextActivity->pisaLevel->name) }}</p>
        @endif
    </section>

    @unless ($handedIn)
        <section class="zv-result-answers">
            <header>
                <h3>{{ __('academy.your_answers') }}</h3>
                <button type="button" class="secondaryBtn" id="zvToggleAnswers"
                    data-show="{{ __('exams.check_answers') }}" data-hide="{{ __('exams.hide_answers') }}">
                    {{ __('exams.check_answers') }}
                </button>
            </header>
            <ol class="zv-result-list" tabindex="0">
                @foreach ($attempt->answers as $answer)
                    @php
                        $question = $answer->question;
                        $rightOption = $question ? $question->options->firstWhere('is_correct', true) : null;
                    @endphp
                    <li class="{{ $answer->is_correct ? 'is-right' : 'is-wrong' }}">
                        <span class="zv-mark" aria-hidden="true">{{ $answer->is_correct ? '✓' : '✗' }}</span>
                        <div>
                            <p class="zv-result-q">{{ ct('curriculum', $question?->question_text) ?? __('academy.question_removed') }}</p>
                            <p class="zv-result-a">
                                @if ($answer->is_correct)
                                    {{ __('academy.correct') }}{{ $answer->option ? ' · ' . ct('curriculum', $answer->option->option_text) : '' }}
                                @else
                                    {{ $answer->option ? __('academy.you_answered') . colon() . ' ' . ct('curriculum', $answer->option->option_text) : __('academy.not_answered') }}
                                @endif
                            </p>
                            {{-- Hidden until the student asks to check the right answers. --}}
                            @if ($rightOption || $question?->explanation)
                                <div class="zv-right-answer hidden">
                                    @if ($rightOption && !$answer->is_correct)
                                        <p><strong>{{ __('exams.right_answer') }}{{ colon() }}</strong> {{ ct('curriculum', $rightOption->option_text) }}</p>
                                    @endif
                                    @if ($question?->explanation)
                                        <p><strong>{{ __('exams.why') }}{{ colon() }}</strong> {{ ct('curriculum', $question->explanation) }}</p>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ol>
        </section>
    @endunless
</div>

@if ($item->category->is_pisa_practice)
    <p class="zv-result-note">{{ __('exams.disclaimer') }}</p>
@endif

<script>
    (function () {
        var button = document.getElementById('zvToggleAnswers');
        if (!button) return;
        var shown = false;
        button.addEventListener('click', function () {
            shown = !shown;
            document.querySelectorAll('.zv-right-answer').forEach(function (el) { el.classList.toggle('hidden', !shown); });
            button.textContent = shown ? button.dataset.hide : button.dataset.show;
        });
    })();
</script>
@endsection

@push('styles')
@include('education.pisa._styles')
<style>
    main:has(.zv-result) { padding-top: 20px; padding-bottom: 12px; }
    .zv-result { display: grid; grid-template-columns: 310px minmax(0, 1fr); max-width: 1060px; margin: 8px auto 0; background: #fff; border: 1px solid #D2DDDB; border-radius: 12px; overflow: hidden; }
    .zv-result.is-plain { grid-template-columns: minmax(0, 1fr); max-width: 640px; }
    .zv-result-side { display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 18px 20px; text-align: center; background: #F7FAF9; border-right: 1px solid #D2DDDB; }
    .is-plain .zv-result-side { background: #fff; border: 0; padding: 28px; }
    .zv-result-side h2 { margin: 0; font: 800 20px/1.25 "Manrope", sans-serif; color: #0F2A22; }
    .zv-result-level { display: inline-flex; align-items: center; gap: 8px; margin: 0 0 8px; padding: 3px 12px 3px 3px; border-radius: 999px; background: #fff; border: 1px solid #B7E3D6; font: 800 13px "Manrope", sans-serif; color: #016950; }
    .zv-result-level .zp-badge { width: 28px; height: 28px; border-radius: 999px; font-size: 13px; box-shadow: none; }
    .zv-score-ring { display: block; width: 124px; height: 124px; margin: 10px auto 6px; }
    .zv-score-ring circle { fill: none; stroke-width: 11; }
    .zv-score-ring .zv-ring-track { stroke: #E6ECEA; }
    .zv-score-ring .zv-ring-fill { stroke: #F2B705; stroke-linecap: round; transform: rotate(-90deg); transform-origin: 50% 50%; }
    .zv-score-ring.is-perfect .zv-ring-fill { stroke: #00A47D; }
    .zv-score-ring text { fill: #0F2A22; font: 800 32px "Manrope", sans-serif; }
    .zv-score-ring .zv-ring-of { font-size: 18px; fill: #5E7069; }
    .zv-cheer { margin: 0 0 14px; font-size: 16px; line-height: 1.35; font-weight: 700; color: #016950; }
    .zv-result-go { display: grid; gap: 8px; width: 100%; max-width: 250px; }
    .zv-result-go > a, .zv-result-go > button { width: 100%; justify-content: center; text-align: center; margin: 0; }
    .zv-next-name { margin: 10px 0 0; font-size: 14px; line-height: 1.35; color: #5E7069; }
    .zv-result-answers { display: flex; flex-direction: column; min-width: 0; min-height: 0; }
    .zv-result-answers header { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 8px 16px; padding: 12px 20px; border-bottom: 1px solid #D2DDDB; }
    .zv-result-answers h3 { margin: 0; font: 800 18px/1.3 "Manrope", sans-serif; color: #0F2A22; }
    .zv-result-list { list-style: none; margin: 0; padding: 0 20px; }
    .zv-result-list li { display: flex; gap: 12px; padding: 12px 0; border-bottom: 1px solid #E6ECEA; }
    .zv-result-list li:last-child { border-bottom: 0; }
    .zv-mark { flex: none; display: grid; place-items: center; width: 28px; height: 28px; border-radius: 99px; font: 800 15px/1 "Manrope", sans-serif; }
    .is-right .zv-mark { background: #DDF4EC; color: #016950; }
    .is-wrong .zv-mark { background: #FDECEA; color: #B4232B; }
    .zv-result-q { margin: 2px 0 2px; font-size: 16px; line-height: 1.4; font-weight: 700; color: #0F2A22; }
    .zv-result-a { margin: 0; font-size: 15px; line-height: 1.4; color: #016950; }
    .is-wrong .zv-result-a { color: #B4232B; }
    .zv-right-answer { margin-top: 8px; padding: 10px 12px; border-radius: 8px; background: #F1FAF6; border: 1px solid #B7E3D6; font-size: 14px; line-height: 1.45; color: #33443E; }
    .zv-right-answer p { margin: 0; } .zv-right-answer p + p { margin-top: 4px; }
    .zv-result-note { max-width: 1060px; margin: 8px auto 0; font-size: 12px; line-height: 1.35; text-align: center; color: #6B7280; }
    @media (min-width: 1024px) {
        .zv-result-list { max-height: calc(100vh - 262px); overflow-y: auto; }
        @media (max-height: 760px) {
            main:has(.zv-result) { padding-top: 12px; padding-bottom: 6px; }
            .zv-result-side { padding: 12px 20px; }
            .zv-score-ring { width: 104px; height: 104px; margin: 8px auto 4px; }
            .zv-cheer { margin-bottom: 10px; font-size: 15px; }
            .zv-next-name { margin-top: 6px; font-size: 13px; }
            .zv-result-note { margin-top: 6px; }
        }
        .zv-result-answers:only-child { grid-column: 1 / -1; }
    }
    @media (max-width: 1023px) {
        .zv-result { grid-template-columns: minmax(0, 1fr); }
        .zv-result-side { border-right: 0; border-bottom: 1px solid #D2DDDB; }
        .zv-result-go { grid-template-columns: 1fr 1fr; max-width: 420px; }
        .zv-result-go > :only-child { grid-column: 1 / -1; }
    }
</style>
@endpush
