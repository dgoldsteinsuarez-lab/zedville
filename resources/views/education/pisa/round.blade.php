@extends('layouts.profile')

@section('title', \App\Support\Learning::name($one->key))
@section('no_page_back', '1'){{-- has its own back link at the top --}}

{{-- A PISA round (Student\PisaController::round, App\Support\PisaRounds): on one screen, the three things to know and
     its two cases, the easier one first. A case opens at academy.item with "?round=", which brings the student to the
     other one and back here; the server counts what is done (App\Services\LearningActivities). --}}
@section('content')
@include('partials.story')
@include('education.pisa._styles')
@php $next = $items->first(fn ($item) => !in_array((string) $item->id, $state->now, true)); @endphp
<div class="st zr{{ \App\Support\Hybrid::on() ? ' is-hybrid' : '' }}">
    @include('education.holistonomy._shell', ['back' => [route('pisa.rounds'), __('pisa_rounds.back')], 'sub' => 'PISA · ' . __('learning.minutes', ['n' => $one->minutes])])
    <section class="st-part zr-page">
        <div class="zr-know">
            <h2>{{ __('pisa_rounds.know') }}</h2>
            <ol>
                @foreach (__('pisa_rounds.facts.' . $round->key) as $i => $fact)
                    <li><i aria-hidden="true">{{ $i + 1 }}</i><span>{{ $fact }}</span></li>
                @endforeach
            </ol>
            @if ($round->maths)
                <div class="zr-maths">
                    <b>{{ __('pisa_rounds.maths') }}</b>
                    @foreach ($round->maths as $lesson)
                        <a href="{{ route('academy.maths.lesson', $lesson) }}"><img src="{{ \App\Support\Learning::get('maths-' . $lesson)->picture }}" alt="">{{ \App\Support\Learning::name('maths-' . $lesson) }}</a>
                    @endforeach
                </div>
            @endif
        </div>
        <div class="zr-cases">
            <h2>{{ __('pisa_rounds.cases') }}</h2>
            @foreach ($items as $item)
                @php
                    $best = $item->best_score;
                    $did = in_array((string) $item->id, $state->now, true);
                    $to = fn ($with = []) => route('academy.item', ['item' => $item, 'round' => $round->key] + $with);
                    $level = $item->pisaLevel;
                @endphp
                <article @class(['zr-case', 'is-done' => $did])>
                    <a href="{{ $to() }}" class="zr-pic" tabindex="-1" aria-hidden="true">@if ($item->image)<img src="{{ ct_image($item->image) }}" alt="" loading="lazy">@else<img class="is-icon" src="{{ $one->picture }}" alt="">@endif</a>
                    <div>
                        <p class="zr-meta">
                            @if ($level)<i class="zp-l{{ min(6, max(1, (int) $level->sort_order)) }}">{{ \App\Support\PisaPath::badge($level) }}</i><span>{{ ct('activities', $level->name) }}</span>@endif
                            <span>{{ trans_choice('pisa.questions_minutes', $item->questions_count, ['count' => $item->questions_count, 'minutes' => \App\Support\PisaPath::minutes($item->questions_count)]) }}</span>
                            @if (\App\Support\PisaPath::perfect($best))<em class="is-perfect">✓ {{ __('pisa.status_perfect') }}</em>@elseif ($best)<em>{{ __('pisa.status_best', ['score' => $best->score, 'total' => $best->total_questions]) }}</em>@endif
                        </p>
                        <h3>{{ ct('curriculum', $item->title) }}</h3>
                        <div class="zr-go">
                            <a @class(['st-btn', 'st-btn--soft' => $next && $next->id !== $item->id || !$next]) href="{{ $to() }}">{{ __($best ? 'pisa.practise_again' : 'pisa.practise') }}</a>
                            <a class="zr-timed" href="{{ $to(['timed' => 1]) }}" title="{{ __('pisa.timed_hint') }}">⏱ {{ __('pisa.timed_play') }}</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
</div>
<style>
    .st .zr-page { display: grid; grid-template-columns: minmax(0, .86fr) minmax(0, 1fr); gap: clamp(20px, 3vw, 40px); align-items: stretch; align-content: center; } .st.zr .zg-top ~ .st-part:first-of-type { min-height: calc(var(--st-screen) - 108px); }
    .st .zr-page h2 { margin: 0 0 12px; font: 800 21px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; text-transform: none; }
    .zr-know { display: flex; flex-direction: column; padding: 20px 22px; border-radius: 26px; background: linear-gradient(165deg, #DDF2FF, #E6F8EC 75%); } .zr-know ol { display: flex; flex-direction: column; gap: 20px; margin: auto 0; padding: 0; list-style: none; } .zr-know li { display: flex; gap: 14px; align-items: flex-start; font: 700 20px/1.36 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zr-know li i { flex: none; display: grid; place-items: center; width: 30px; height: 30px; border-radius: 99px; background: #016950; color: #fff; font: 800 15px/1 "Manrope", "Open Sans", sans-serif; }
    .zr-maths { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; padding-top: 14px; } .zr-maths > b { flex: 1 0 100%; font: 700 14px/1.3 "Manrope", "Open Sans", sans-serif; color: #33443E; } .zr-maths a { display: inline-flex; align-items: center; gap: 8px; padding: 6px 16px 6px 8px; border: 2px solid #CFE3DC; border-radius: 99px; background: #fff; font: 800 15px/1.25 "Manrope", "Open Sans", sans-serif; color: #016950; } .zr-maths a:hover, .zr-maths a:focus-visible { border-color: #00A47D; } .zr-maths img { width: 30px; height: 30px; object-fit: contain; } .is-hybrid .zr-know { padding: 16px 20px; } .is-hybrid .zr-know ol { gap: 12px; } .is-hybrid .zr-know li { font-size: 18px; line-height: 1.32; } .is-hybrid .zr-maths { gap: 6px 8px; padding-top: 10px; } .is-hybrid .zr-maths a { font-size: 14px; padding: 4px 14px 4px 6px; }
    .zr-cases { display: flex; flex-direction: column; gap: 14px; } .st .zr-cases h2 { margin: 0; } .zr-case { flex: 1; display: grid; grid-template-columns: 38% minmax(0, 1fr); border: 2px solid #DCE8E4; border-radius: 24px; background: #fff; overflow: hidden; } .zr-case.is-done { border-color: #9BDCC6; background: #F4FCF9; } .zr-case > div { display: flex; flex-direction: column; justify-content: center; gap: 7px; padding: 14px 18px; min-width: 0; }
    .zr-pic { display: grid; place-items: center; min-height: 172px; padding: 10px; background: #F1F6F4; } .zr-pic img { max-width: 100%; max-height: 176px; object-fit: contain; border-radius: 8px; } .zr-pic img.is-icon { width: 92px; }
    .st .zr-meta { display: flex; flex-wrap: wrap; align-items: center; gap: 4px 10px; margin: 0; font-size: 14px; line-height: 1.3; color: #44564F; } .zr-meta i { display: grid; place-items: center; min-width: 26px; height: 26px; padding: 0 4px; border-radius: 9px; background: var(--zp-lv); color: var(--zp-lv-ink); font: 800 13px/1 "Manrope", "Open Sans", sans-serif; } .zr-meta em { padding: 2px 9px; border-radius: 99px; background: #FFF5D4; color: #7A5B0C; font: 800 13px/1.4 "Manrope", "Open Sans", sans-serif; } .zr-meta em.is-perfect { background: #DDF5EC; color: #016950; }
    .st .zr-case h3 { margin: 0; font: 800 19px/1.22 "Manrope", "Open Sans", sans-serif; color: #0F2A22; text-transform: none; } .zr-go { display: flex; flex-wrap: wrap; align-items: center; gap: 8px 16px; margin-top: 4px; } .zr-go .st-btn { padding: 10px 20px; font-size: 15px; } .zr-timed { font: 700 14px/1.3 "Manrope", "Open Sans", sans-serif; color: #016950; text-decoration: underline; text-underline-offset: 3px; }
    @media (max-width: 900px) { .st .zr-page { grid-template-columns: 1fr; align-content: start; } .zr-know li { font-size: 16px; } }
    @media (max-width: 560px) { .zr-case { grid-template-columns: 1fr; } .zr-pic { min-height: 0; } .zr-pic img { max-height: 130px; } }
</style>
@endsection
