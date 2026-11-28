@extends('layouts.profile')
@section('no_page_back', '1'){{-- has its own back link at the top --}}

@section('title', ct('curriculum', $item->title) . ' - Results')

@section('content')
@php
    $backUrl = $item->category->is_pisa_practice
        ? ($item->pisaLevel ? route('pisa.level', $item->pisaLevel) : route('pisa.index'))
        : route('academy.category', $item->category);
    $backLabel = $item->category->is_pisa_practice ? __('messages.nav_pisa') : ct('curriculum', $item->category->name);
@endphp
<div class="flex flex-col items-start justify-between pb-6 space-y-4 lg:items-center lg:space-y-0 lg:flex-row">
    <a href="{{ $backUrl }}" class="zvBackBtn inline-flex items-center gap-2 py-2 px-4 mb-3 text-sm">&larr; {{ $backLabel }}</a>
</div>

<style>
    .zv-score-ring { display: block; width: 132px; height: 132px; margin: 6px auto 8px; }
    .zv-score-ring circle { fill: none; stroke-width: 11; }
    .zv-score-ring .zv-ring-track { stroke: #E6ECEA; }
    .zv-score-ring .zv-ring-fill { stroke: #F2B705; stroke-linecap: round; transform: rotate(-90deg); transform-origin: 50% 50%; }
    .zv-score-ring.is-perfect .zv-ring-fill { stroke: #00A47D; }
    .zv-score-ring text { fill: #0F2A22; font: 800 32px "Manrope", sans-serif; }
    .zv-score-ring .zv-ring-of { font-size: 18px; fill: #5E7069; }
    .zv-cheer { margin: 0 0 22px; text-align: center; font-size: 18px; font-weight: 700; color: #016950; }
    .zv-next-name { margin: 10px 0 0; text-align: center; font-size: 15px; color: #5E7069; }
</style>
<div class="max-w-[640px] mx-auto w-full bg-white border border-color-[#D2DDDB] rounded p-8">
    <h2 class="text-xl font-semibold mb-2 text-center">{{ ct('curriculum', $item->title) }}</h2>

    @if ($item->is_real_exam && empty($released))
        {{-- A real exam's mark is the tutor's until they release it (Daniel,
             2026-10-22 and 2026-10-31) - until then the student only sees
             that it was handed in. --}}
        <div class="text-center py-4">
            <div class="text-4xl mb-3">&#9989;</div>
            <p class="text-lg font-semibold mb-2">{{ __('exams.submitted_title') }}</p>
            <p class="text-gray-600 mb-2">{{ __('exams.submitted_text') }}</p>
            <p class="text-sm text-gray-500 mb-0">{{ __('exams.submitted_on', ['date' => $attempt->completed_at?->isoFormat('LLL')]) }}</p>
        </div>
    @else
        @if ($item->is_real_exam)
            <p class="text-sm text-gray-500 text-center mb-1">{{ __('exams.your_result') }}</p>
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

        <div class="space-y-4">
            @foreach ($attempt->answers as $answer)
                @php
                    $question = $answer->question;
                    $rightOption = $question ? $question->options->firstWhere('is_correct', true) : null;
                @endphp
                <div class="border-b border-color-[#D2DDDB] pb-3">
                    <p class="font-semibold mb-1">{{ ct('curriculum', $question?->question_text) ?? __('academy.question_removed') }}</p>
                    <p class="text-sm mb-0 {{ $answer->is_correct ? 'text-green-700' : 'text-red-600' }}">
                        @if ($answer->is_correct)
                            {{ __('academy.correct') }}{{ $answer->option ? ' · ' . ct('curriculum', $answer->option->option_text) : '' }}
                        @else
                            {{ $answer->option ? __('academy.you_answered') . ': ' . ct('curriculum', $answer->option->option_text) : __('academy.not_answered') }}
                        @endif
                    </p>
                    {{-- Hidden until the student asks to check the right answers. --}}
                    @if ($rightOption || $question?->explanation)
                        <div class="zv-right-answer hidden mt-2 rounded bg-green-50 border border-green-200 p-3 text-sm">
                            @if ($rightOption)
                                <p class="mb-1"><strong>{{ __('exams.right_answer') }}:</strong> {{ ct('curriculum', $rightOption->option_text) }}</p>
                            @endif
                            @if ($question?->explanation)
                                <p class="mb-0 text-gray-700"><strong>{{ __('exams.why') }}:</strong> {{ ct('curriculum', $question->explanation) }}</p>
                            @endif
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <div class="text-center mt-5">
            <button type="button" class="secondaryBtn" id="zvToggleAnswers"
                data-show="{{ __('exams.check_answers') }}" data-hide="{{ __('exams.hide_answers') }}">
                {{ __('exams.check_answers') }}
            </button>
        </div>
    @endif

    {{-- PISA practice goes on to the next activity on the path (App\Support\PisaPath) --}}
    @php $nextActivity = $item->category->is_pisa_practice && !$item->is_real_exam ? \App\Support\PisaPath::after($item) : null; @endphp
    <div class="flex flex-wrap justify-center gap-4 mt-6">
        @unless ($item->is_real_exam)
            <a href="{{ route('academy.item', $item) }}" class="secondaryBtn">{{ __('academy.try_again') }}</a>
        @endunless
        @if ($nextActivity)
            <a href="{{ route('academy.item', $nextActivity) }}" class="themeBtn">{{ __('pisa.next_activity') }} →</a>
        @else
            @include('partials.finish', ['inline' => true, 'to' => $backUrl])
        @endif
    </div>
    @if ($nextActivity)
        <p class="zv-next-name">{{ ct('curriculum', $nextActivity->title) }} · {{ ct('activities', $nextActivity->pisaLevel->name) }}</p>
    @endif

    @if ($item->category->is_pisa_practice)
        <p class="text-xs text-gray-400 text-center mt-6 mb-0">{{ __('exams.disclaimer') }}</p>
    @endif
</div>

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
