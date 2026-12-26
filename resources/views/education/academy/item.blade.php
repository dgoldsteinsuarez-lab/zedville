@extends('layouts.profile')
@section('no_page_back', '1'){{-- has its own back link at the top --}}

@section('title', ct('curriculum', $item->title))

@section('content')
<div class="flex flex-col items-start justify-between pb-2 space-y-4 lg:items-center lg:space-y-0 lg:flex-row">
    @if ($round ?? null)
        {{-- from its topic's round (education/pisa/round) --}}
        <a href="{{ route('pisa.round', $round) }}" class="zvBackBtn inline-flex items-center gap-2 py-2 px-4 text-sm">&larr; {{ \App\Support\Learning::name('pisa-' . $round) }}</a>
    @elseif ($item->category->is_pisa_practice)
        <a href="{{ $item->pisaLevel ? route('pisa.level', $item->pisaLevel) : route('pisa.index') }}" class="zvBackBtn inline-flex items-center gap-2 py-2 px-4 text-sm">&larr; {{ __('messages.nav_pisa') }}</a>
    @else
        <a href="{{ route('academy.category', $item->category) }}" class="zvBackBtn inline-flex items-center gap-2 py-2 px-4 text-sm">&larr; {{ ct('curriculum', $item->category->name) }}</a>
    @endif
</div>

{{-- The item's picture and text (the PISA "stimulus": a fare table, a
     chart...) stay on screen while the student answers, like the real test
     (Daniel, 2026-10-22) - beside the questions on a wide screen, above them
     (and foldable) on a narrow one. Everything fits one screen, from the first
     page to the last question (Daniel, 2026-12-25: "tengo que scroll down para
     ver la parte final"): the picture takes the height that is left, and a
     click opens it bigger. --}}
@php $hasStimulus = $item->image || $item->description; @endphp
<div class="grid grid-cols-1 gap-5 mt-2">
    <div class="themeTabspills">
        <div class="w-full">
            <div @class(['zv-item-card mx-auto w-full bg-white border border-color-[#D2DDDB] rounded', 'has-pic' => $item->image]) id="itemCard">
                @if ($questions->isEmpty())
                    <div class="p-10 text-center">
                        <p class="mb-0">{{ __('academy.no_questions_yet') }}</p>
                    </div>
                @else
                <form action="{{ route('academy.item.submit', array_filter(['item' => $item, 'round' => $round ?? null])) }}" method="post">
                    @csrf
                    <div class="quizeIntroSteps zv-intro" id="quizeIntroText">
                        @if ($item->image)
                            <button type="button" class="zv-pic zv-intro-pic" data-zoom aria-label="{{ __('academy.see_bigger') }}">
                                <img src="{{ ct_image($item->image) }}" alt=""><span aria-hidden="true">🔍 <b>{{ __('academy.see_bigger') }}</b></span>
                            </button>
                        @endif
                        <div class="zv-intro-side">
                        @if ($item->pisaLevel)
                            {{-- a PISA activity says its level, in its level's colour (education/pisa/_styles) --}}
                            <p class="zv-intro-level zp-l{{ min(6, max(1, (int) $item->pisaLevel->sort_order)) }}">
                                <span class="zp-badge" aria-hidden="true">{{ \App\Support\PisaPath::badge($item->pisaLevel) }}</span>
                                PISA · {{ ct('activities', $item->pisaLevel->name) }}
                            </p>
                        @endif
                        <h2 class="zv-intro-title">{{ ct('curriculum', $item->title) }}</h2>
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
                        <div class="zv-intro-go">
                            <button type="button" class="themeBtn startQuiz zv-start" id="startQuiz">{{ __('academy.start') }} →</button>
                        </div>
                        </div>
                    </div>

                    <div class="quizeSecQuestion hidden" id="quizQuestions">
                        @if ($hasStimulus)
                        <div class="zv-split">
                        <details class="zv-stimulus" open>
                            <summary>{{ __('academy.stimulus_title') }}</summary>
                            @if ($item->image)
                                <button type="button" class="zv-pic" data-zoom aria-label="{{ __('academy.see_bigger') }}">
                                    <img src="{{ ct_image($item->image) }}" alt=""><span aria-hidden="true">🔍 <b>{{ __('academy.see_bigger') }}</b></span>
                                </button>
                            @else
                                <h3>{{ ct('curriculum', $item->title) }}</h3>
                            @endif
                            @if ($item->description)
                                <p>{{ ct('curriculum', $item->description) }}</p>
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
@if ($item->image)
    <dialog class="zv-zoom" id="zvZoom" aria-label="{{ ct('curriculum', $item->title) }}">
        <button type="button" aria-label="{{ __('city.close') }}">×</button>
        <img src="{{ ct_image($item->image) }}" alt="">
    </dialog>
@endif
@endsection

@push('styles')
@include('education.pisa._styles')
<style>
    /* a question with its answers and Next on one screen (Daniel, 2026-10-28: "no
       scrolling up and down"): less white above the card, and a long "information"
       panel scrolls in its own place beside the question instead of the page */
    main:has(#itemCard) { padding-top: 24px; padding-bottom: 16px; }
    .zv-item-card { max-width: 760px; --zv-room: calc(100vh - 152px); }
    .zv-item-card.has-pic, .zv-item-card.is-answering { max-width: 1120px; }
    /* bigger and friendlier (Daniel, 2026-11-16, for PISA): the level, the length, a big Start; then a
       progress bar and answers with their letter */
    .zv-intro { padding: clamp(20px, 4vw, 36px); text-align: center; }
    .has-pic .zv-intro:not(.hidden) { display: grid; grid-template-columns: minmax(0, 11fr) minmax(0, 9fr); gap: 28px; align-items: center; padding: 16px 28px 16px 16px; min-height: min(440px, var(--zv-room)); }
    .zv-intro-level { display: inline-flex; align-items: center; gap: 10px; margin: 0 0 12px; padding: 4px 14px 4px 4px; border-radius: 999px;
        background: #F1FAF6; border: 1px solid #B7E3D6; font: 800 15px "Manrope", sans-serif; color: #016950; }
    .zv-intro-level .zp-badge { width: 34px; height: 34px; border-radius: 999px; font-size: 15px; box-shadow: none; }
    .zv-intro-title { margin: 0 0 14px; font: 800 clamp(24px, 3vw, 30px)/1.2 "Manrope", sans-serif; color: #0F2A22; }
    .zv-intro-text { margin: 0 auto 14px; max-width: 60ch; font-size: 17px; line-height: 1.5; color: #3F524B; }
    .zv-intro-meta { margin: 0; font-size: 16px; line-height: 1.45; font-weight: 700; color: #0F2A22; }
    .zv-intro-timed { display: inline-block; margin-left: 8px; padding: 2px 10px; border-radius: 999px; background: #FDECEA; color: #B4232B; font-size: 14px; }
    .zv-intro-go { display: flex; justify-content: center; margin-top: 20px; }
    .zv-start { min-width: 200px; min-height: 52px; font-size: 17px; }
    /* the picture: as big as the space lets it be, and bigger with a click. --zv-pic is the height that is left (script below) */
    .zv-pic { position: relative; display: grid; place-items: center; width: 100%; margin: 0; padding: 10px; border: 0; border-radius: 12px; background: #F4F8F6; cursor: zoom-in; }
    .zv-pic img { display: block; width: 100%; max-height: var(--zv-pic, calc(100vh - 270px)); object-fit: contain; border-radius: 8px; }
    .zv-pic span { position: absolute; right: 14px; bottom: 14px; padding: 5px 11px; border-radius: 99px; background: rgba(15, 42, 34, .82); color: #fff; font: 700 13px/1.2 "Manrope", sans-serif; opacity: 0; transition: opacity .15s; pointer-events: none; }
    .zv-pic span b { font-weight: inherit; }
    .zv-pic:hover span, .zv-pic:focus-visible span { opacity: 1; }
    .zv-pic:focus-visible { outline: 3px solid #00A47D; outline-offset: 2px; }
    .zv-intro-pic img { max-height: calc(var(--zv-room) - 54px); }
    .zv-zoom { width: min(1100px, 96vw); max-width: none; max-height: 94vh; margin: auto; padding: 18px; border: 0; border-radius: 18px; background: #fff; overflow: auto; }
    .zv-zoom::backdrop { background: rgba(15, 42, 34, .62); }
    .zv-zoom img { display: block; width: 100%; max-height: calc(94vh - 36px); object-fit: contain; margin: 0 auto; }
    .zv-zoom img.is-tall { width: min(100%, 860px); max-height: none; }
    .zv-zoom button { position: sticky; top: 0; float: right; z-index: 1; width: 44px; height: 44px; margin: 0 0 -44px; border: 0; border-radius: 99px; background: #0F2A22; color: #fff; font: 700 24px/1 "Manrope", sans-serif; cursor: pointer; }
    .zv-zoom button:focus-visible { outline: 3px solid #FFD54F; }
    .zv-q-bar { display: block; height: 8px; border-radius: 99px; background: #E6ECEA; overflow: hidden; margin-bottom: 14px; }
    .zv-q-bar span { display: block; height: 100%; border-radius: 99px; background: linear-gradient(90deg, #00A47D, #2BC79F); }
    #itemCard .quizQuestionSecItem .questionLists .quizItems label { justify-content: flex-start; flex-wrap: nowrap; gap: 12px; min-height: 56px; font-size: 17px; }
    .zv-opt-letter { flex: none; display: grid; place-items: center; width: 32px; height: 32px; border-radius: 10px; background: #F1F4F3; color: #3F524B;
        font: 800 15px "Manrope", sans-serif; }
    .zv-opt-text { flex: 1; min-width: 0; }
    #itemCard .quizItems input:checked + label .zv-opt-letter { background: #00A47D; color: #fff; }
    .zv-split { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); align-items: stretch; }
    .zv-stimulus { max-height: var(--zv-room); overflow-y: auto; padding: 16px; background: #F7FAF9; border-right: 1px solid #D2DDDB; }
    .zv-stimulus .zv-pic { padding: 0; background: none; }
    .zv-stimulus h3 { margin: 0 0 10px; font: 800 18px/1.3 "Manrope", sans-serif; color: #0F2A22; }
    .zv-stimulus p { margin: 12px 0 0; font-size: 15px; line-height: 1.5; color: #33443E; }
    .zv-stimulus h3 + p { margin: 0; font-size: 17px; line-height: 1.6; }
    .zv-stimulus summary { cursor: pointer; font-size: 12px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: #016950; }
    #itemCard .quizQuestionSecItem { display: flex; flex-direction: column; min-height: min(420px, var(--zv-room)); }
    #itemCard .quizQuestionSec { flex: 1; }
    #itemCard .quizeBtns { margin-top: 0; padding: 8px 16px 12px; }
    @media (min-width: 1024px) {
        .zv-stimulus summary { display: none; }
        /* a low screen (a school laptop): a little less air, and it all fits */
        @media (max-height: 760px) {
            main:has(#itemCard) { padding-top: 12px; padding-bottom: 8px; }
            .zv-item-card { --zv-room: calc(100vh - 140px); }
            #itemCard .quesHeading { padding: 12px 18px 10px; }
            #itemCard .quesHeading > div { margin-bottom: 4px; }
            .zv-q-bar { margin-bottom: 10px; }
            #itemCard .quesHeading h2.questionTitle { font-size: 19px; line-height: 1.28; }
            #itemCard .questionLists { padding: 8px 16px 0; }
            #itemCard .quizQuestionSecItem .questionLists .quizItems label { min-height: 48px; font-size: 16px; line-height: 1.3; padding-top: 6px; padding-bottom: 6px; }
            #itemCard .quizQuestionSecItem .questionLists .quizItems { margin-bottom: 8px; }
        }
        #itemCard.is-tight .quizQuestionSecItem .questionLists { gap: 0; }
        #itemCard.is-tight .quizQuestionSecItem .questionLists .quizItems { margin-bottom: 6px; }
        #itemCard.is-tight .quizQuestionSecItem .questionLists .quizItems label { min-height: 44px; padding-top: 4px; padding-bottom: 4px; }
    }
    @media (max-width: 1023px) {
        .has-pic .zv-intro:not(.hidden) { display: flex; flex-direction: column; gap: 0; min-height: 0; padding: 18px; }
        .has-pic .zv-intro-side { display: contents; }
        .has-pic .zv-intro-level { order: 1; } .has-pic .zv-intro-title { order: 2; } .has-pic .zv-intro-pic { order: 3; margin-bottom: 12px; }
        .has-pic .zv-intro-side > * { order: 4; }
        .has-pic .zv-intro-side > .zv-intro-level { order: 1; } .has-pic .zv-intro-side > .zv-intro-title { order: 2; }
        .zv-intro-text { font-size: 16px; }
        .zv-intro-pic img { max-height: 28vh; }
        .zv-split { grid-template-columns: 1fr; }
        .zv-stimulus { max-height: none; border-right: 0; border-bottom: 1px solid #D2DDDB; }
        .zv-stimulus .zv-pic { margin-top: 10px; }
        .zv-stimulus .zv-pic img { max-height: 30vh; }
        .zv-pic span { opacity: 1; right: 8px; bottom: 8px; padding: 8px 10px; } .zv-pic span b { display: none; }
        /* Start and Next are always at hand */
        .zv-intro-go, #itemCard .quizeBtns { position: sticky; bottom: 0; z-index: 2; background: #fff; }
        .zv-intro-go { width: 100%; margin-top: 8px; padding: 10px 0 2px; }
        #itemCard .quizQuestionSecItem { min-height: 0; }
        #itemCard .quizeBtns { border-top: 1px solid #E6ECEA; }
    }
</style>
@endpush

@push('scripts')
<script>
    // the picture: a click opens it bigger, and beside the questions it takes the height that its text leaves
    (function () {
        var card = document.getElementById('itemCard'), zoom = document.getElementById('zvZoom');
        // long answers, in two languages: less air between them before the page has to scroll
        window.zvTighten = function () {
            var page = card && card.closest('.zv-main');
            if (!page) return;
            card.classList.remove('is-tight');
            if (innerWidth >= 1024 && page.scrollHeight > page.clientHeight + 1) card.classList.add('is-tight');
        };
        addEventListener('resize', zvTighten);
        if (!card || !zoom) return;
        document.querySelectorAll('[data-zoom]').forEach(function (b) { b.addEventListener('click', function () { zoom.showModal(); }); });
        zoom.addEventListener('click', function (e) { if (e.target === zoom || e.target.closest('button')) zoom.close(); });
        window.zvFitPicture = function () {
            var panel = card.querySelector('.zv-stimulus'), pic = panel && panel.querySelector('.zv-pic img'), text = panel && panel.querySelector('p');
            if (!pic || !pic.naturalWidth) return;
            // a page of a bank statement is read at its own size: its panel scrolls, the question stays
            var tall = pic.naturalHeight / pic.naturalWidth > 1.15;
            document.querySelectorAll('.zv-zoom img').forEach(function (i) { i.classList.toggle('is-tall', tall); });
            if (innerWidth < 1024) { panel.style.removeProperty('--zv-pic'); return; }
            var room = innerHeight - (innerHeight > 760 ? 152 : 140) - 34 - (text ? text.offsetHeight + 12 : 0);
            panel.style.setProperty('--zv-pic', tall ? 'none' : Math.max(200, room) + 'px');
        };
        addEventListener('resize', zvFitPicture);
        addEventListener('load', zvFitPicture);
    })();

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
            if (window.zvFitPicture) zvFitPicture();
            zvTighten();
            window.scrollTo(0, 0);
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
            zvTighten();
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
            zvTighten();
        });
    });
</script>
@endpush
