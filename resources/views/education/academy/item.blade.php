@extends('layouts.profile')
@section('no_page_back', '1'){{-- has its own back link at the top --}}

@section('title', ct('curriculum', $item->title))

@section('content')
<div class="flex flex-col items-start justify-between pb-2 space-y-4 lg:items-center lg:space-y-0 lg:flex-row">
    @if ($item->category->is_pisa_practice)
        <a href="{{ $item->pisaLevel ? route('pisa.level', $item->pisaLevel) : route('pisa.index') }}" class="zvBackBtn inline-flex items-center gap-2 py-2 px-4 text-sm">&larr; {{ __('messages.nav_pisa') }}</a>
    @else
        <a href="{{ route('academy.category', $item->category) }}" class="zvBackBtn inline-flex items-center gap-2 py-2 px-4 text-sm">&larr; {{ ct('curriculum', $item->category->name) }}</a>
    @endif
</div>

{{-- The item's picture and text (the PISA "stimulus": a fare table, a
     chart...) stay on screen while the student answers, like the real test
     (Daniel, 2026-10-22) - beside the questions on a wide screen, above them
     (and foldable) on a narrow one. --}}
@php $hasStimulus = $item->image || $item->description; @endphp
<div class="grid grid-cols-1 gap-5 mt-2">
    <div class="themeTabspills">
        <div class="w-full">
            <div class="zv-item-card mx-auto w-full bg-white border border-color-[#D2DDDB] rounded" id="itemCard">
                @if ($questions->isEmpty())
                    <div class="p-10 text-center">
                        <p class="mb-0">{{ __('academy.no_questions_yet') }}</p>
                    </div>
                @else
                <form action="{{ route('academy.item.submit', $item) }}" method="post">
                    @csrf
                    <div class="quizeIntroSteps zv-intro" id="quizeIntroText">
                        @if ($item->pisaLevel)
                            {{-- a PISA activity says its level, in its level's colour (education/pisa/_styles) --}}
                            <p class="zv-intro-level zp-l{{ min(6, max(1, (int) $item->pisaLevel->sort_order)) }}">
                                <span class="zp-badge" aria-hidden="true">{{ \App\Support\PisaPath::badge($item->pisaLevel) }}</span>
                                PISA · {{ ct('activities', $item->pisaLevel->name) }}
                            </p>
                        @endif
                        <h2 class="zv-intro-title">{{ ct('curriculum', $item->title) }}</h2>
                        @if ($item->image)
                            <img src="{{ ct_image($item->image) }}" alt="" class="zv-intro-pic">
                        @endif
                        @if ($item->description)
                            <p class="zv-intro-text">{{ ct('curriculum', $item->description) }}</p>
                        @endif
                        @if ($item->is_real_exam)
                            <p class="text-center text-sm font-semibold text-red-700 mb-2">{{ __('exams.real_exam_intro') }}</p>
                        @endif
                        <p class="zv-intro-meta">
                            {{ trans_choice('academy.question_count_ready', $questions->count(), ['count' => $questions->count()]) }}
                            @if (request()->boolean('timed'))
                                <span class="zv-intro-timed">⏱ {{ __('pisa.timed_hint') }}</span>
                            @endif
                        </p>
                        <div class="tab-nav flex justify-center gap-4 mt-6">
                            <button type="button" class="themeBtn startQuiz zv-start" id="startQuiz">{{ __('academy.start') }} →</button>
                        </div>
                    </div>

                    <div class="quizeSecQuestion hidden" id="quizQuestions">
                        @if ($hasStimulus)
                        <div class="zv-split">
                        <details class="zv-stimulus" open>
                            <summary>{{ __('academy.stimulus_title') }}</summary>
                            <h3 class="text-lg font-semibold mt-3 mb-3">{{ ct('curriculum', $item->title) }}</h3>
                            @if ($item->image)
                                <img src="{{ ct_image($item->image) }}" alt="" class="rounded mb-3" style="max-width:100%;">
                            @endif
                            @if ($item->description)
                                <p class="text-gray-700 mb-0">{{ ct('curriculum', $item->description) }}</p>
                            @endif
                        </details>
                        @endif
                        <div class="quizQuestionSecItem" id="questionansSet">
                            <div class="quizQuestionSec">
                                @foreach ($questions as $index => $question)
                                    <div class="singleQuiz @if ($index === 0) active @endif">
                                        <div class="quesHeading p-4 border-b border-color-[#D2DDDB] shadow-sm">
                                            <div class="flex flex-wrap justify-between items-center gap-4 mb-2">
                                                <h4 class="text-xl font-semibold">{{ __('academy.question') }} {{ $index + 1 }}</h4>
                                                <span class="flex items-center gap-3">
                                                    @if (request()->boolean('timed'))
                                                        <span class="timerDisplay text-sm font-semibold text-red-600">&#9201; 20s</span>
                                                    @endif
                                                    <span class="text-sm font-semibold">{{ $index + 1 }}/{{ $questions->count() }}</span>
                                                </span>
                                            </div>
                                            <span class="zv-q-bar" aria-hidden="true"><span style="width: {{ round(($index + 1) / $questions->count() * 100) }}%"></span></span>
                                            <h2 class="questionTitle text-2xl font-semibold">{{ ct('curriculum', $question->question_text) }}</h2>
                                        </div>
                                        @if ($question->image)
                                            <div class="px-4 pt-4 flex flex-wrap justify-center gap-4">
                                                <img src="{{ ct_image($question->image) }}" alt="" class="rounded" style="max-width:100%;max-height:220px;">
                                                @if ($question->image_2)
                                                    <img src="{{ ct_image($question->image_2) }}" alt="" class="rounded" style="max-width:100%;max-height:220px;">
                                                @endif
                                            </div>
                                        @endif
                                        <div class="questionLists p-4">
                                            @foreach ($question->options as $option)
                                                <div class="quizItems">
                                                    <input type="radio" class="hidden" name="answers[{{ $question->id }}]" value="{{ $option->id }}" id="opt{{ $option->id }}">
                                                    <label for="opt{{ $option->id }}" class="quizLabel"><span class="zv-opt-letter" aria-hidden="true">{{ chr(65 + $loop->index) }}</span><span class="zv-opt-text">{{ ct('curriculum', $option->option_text) }}</span></label>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="quizeBtns flex flex-wrap justify-end items-center gap-4 mt-4 p-4">
                                <button type="button" class="secondaryBtn qs-prev hidden">{{ __('academy.previous') }}</button>
                                <button type="button" class="themeBtn qs-next @if ($questions->count() <= 1) hidden @endif">{{ __('academy.next') }}</button>
                                <button type="submit" class="themeBtn submitBtn @if ($questions->count() > 1) hidden @endif">{{ __('academy.submit') }}</button>
                            </div>
                        </div>
                        @if ($hasStimulus)
                        </div>
                        @endif
                    </div>
                </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
@include('education.pisa._styles')
<style>
    /* a question with its answers and Next on one screen (Daniel, 2026-10-28: "no
       scrolling up and down"): less white above the card, and a long "information"
       panel scrolls in its own place beside the question instead of the page */
    main:has(#itemCard) { padding-top: 24px; padding-bottom: 16px; }
    .zv-item-card { max-width: 760px; }
    /* bigger and friendlier (Daniel, 2026-11-16, for PISA): the level, the picture at its own size, the
       length, a big Start; then a progress bar and answers with their letter */
    .zv-intro { padding: clamp(20px, 4vw, 36px); text-align: center; }
    .zv-intro-level { display: inline-flex; align-items: center; gap: 10px; margin: 0 0 12px; padding: 4px 14px 4px 4px; border-radius: 999px;
        background: #F1FAF6; border: 1px solid #B7E3D6; font: 800 15px "Manrope", sans-serif; color: #016950; }
    .zv-intro-level .zp-badge { width: 34px; height: 34px; border-radius: 999px; font-size: 15px; box-shadow: none; }
    .zv-intro-title { margin: 0 0 16px; font: 800 clamp(24px, 3vw, 30px)/1.2 "Manrope", sans-serif; color: #0F2A22; }
    .zv-intro-pic { display: block; max-width: 100%; max-height: 440px; margin: 0 auto 16px; border-radius: 12px; border: 1px solid #E6ECEA; }
    .zv-intro-text { margin: 0 auto 14px; max-width: 60ch; font-size: 17px; line-height: 1.55; color: #3F524B; }
    .zv-intro-meta { margin: 0; font-size: 17px; font-weight: 700; color: #0F2A22; }
    .zv-intro-timed { display: inline-block; margin-left: 8px; padding: 2px 10px; border-radius: 999px; background: #FDECEA; color: #B4232B; font-size: 14px; }
    .zv-start { min-width: 200px; min-height: 52px; font-size: 17px; }
    .zv-q-bar { display: block; height: 8px; border-radius: 99px; background: #E6ECEA; overflow: hidden; margin-bottom: 14px; }
    .zv-q-bar span { display: block; height: 100%; border-radius: 99px; background: linear-gradient(90deg, #00A47D, #2BC79F); }
    #itemCard .quizQuestionSecItem .questionLists .quizItems label { justify-content: flex-start; flex-wrap: nowrap; gap: 12px; min-height: 56px; font-size: 17px; }
    .zv-opt-letter { flex: none; display: grid; place-items: center; width: 32px; height: 32px; border-radius: 10px; background: #F1F4F3; color: #3F524B;
        font: 800 15px "Manrope", sans-serif; }
    .zv-opt-text { flex: 1; min-width: 0; }
    #itemCard .quizItems input:checked + label .zv-opt-letter { background: #00A47D; color: #fff; }
    .zv-item-card.is-answering { max-width: 1120px; }
    .zv-split { display: grid; grid-template-columns: minmax(0, 5fr) minmax(0, 6fr); align-items: start; }
    .zv-stimulus {
        position: sticky; top: 0; max-height: calc(100vh - 170px); overflow-y: auto;
        padding: 16px 20px; background: #F7FAF9; border-right: 1px solid #D2DDDB;
    }
    .zv-stimulus summary {
        cursor: pointer; font-size: 12px; font-weight: 700; letter-spacing: .06em;
        text-transform: uppercase; color: #00A47D;
    }
    @media (max-width: 1023px) {
        .zv-split { grid-template-columns: 1fr; }
        .zv-stimulus { position: static; max-height: none; border-right: 0; border-bottom: 1px solid #D2DDDB; }
    }
</style>
@endpush

@push('scripts')
<script>
    jQuery(document).ready(function() {
        // Daniel, 2026-10-21: "a Game Option, where they play alone..." -
        // the "play timed" solo mode. No change to how answers are
        // submitted (still the normal academy.item.submit form below);
        // this only adds a visible countdown that advances the student
        // along the same Next/Submit buttons the untimed flow already has.
        var TIMED = {{ request()->boolean('timed') ? 'true' : 'false' }};
        var SECONDS_PER_QUESTION = 20;
        var timerInterval = null;

        function startTimer() {
            if (!TIMED) return;
            clearInterval(timerInterval);
            var remaining = SECONDS_PER_QUESTION;
            $(".timerDisplay").text('⏱ ' + remaining + 's');
            timerInterval = setInterval(function() {
                remaining--;
                if (remaining <= 0) {
                    clearInterval(timerInterval);
                    $(".timerDisplay").text('⏱ 0s');
                    var next = $(".qs-next:visible");
                    if (next.length) {
                        next.click();
                    } else {
                        $(".submitBtn:visible").click();
                    }
                } else {
                    $(".timerDisplay").text('⏱ ' + remaining + 's');
                }
            }, 1000);
        }

        $("#startQuiz").click(function() {
            $("#quizeIntroText").addClass("hidden");
            $("#quizQuestions").removeClass("hidden");
            // Wider only when there is information to show beside the questions.
            if ($("#quizQuestions .zv-split").length) $("#itemCard").addClass("is-answering");
            startTimer();
        });

        jQuery(".qs-next").click(function() {
            let qescur = $(this).closest("#questionansSet").find(".singleQuiz.active");
            if (jQuery(qescur).next().length > 0) {
                $(".qs-prev").removeClass("hidden");
                $(this).parent('.quizeBtns').addClass("justify-between");
                jQuery(".singleQuiz").removeClass("active");
                jQuery(qescur).next().addClass("active");
            }
            if (jQuery(qescur).next().next().length == 0) {
                $(".qs-next").addClass("hidden");
                $(".submitBtn").removeClass("hidden");
            }
            startTimer();
        });

        $(".qs-prev").click(function() {
            let qescur = $(this).closest("#questionansSet").find(".singleQuiz.active");
            if (jQuery(qescur).prev().length > 0) {
                $(".submitBtn").addClass("hidden");
                $(".qs-next").removeClass("hidden");
                jQuery(".singleQuiz").removeClass("active");
                jQuery(qescur).prev().addClass("active");
            }
            if (jQuery(qescur).prev().prev().length == 0) {
                $(".qs-prev").addClass("hidden");
                $(this).parent('.quizeBtns').removeClass("justify-between");
            }
        });
    });
</script>
@endpush
