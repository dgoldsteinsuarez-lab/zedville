@extends('layouts.profile')

@section('title', __('graphs.title'))

{{-- The Academy's economics graphs (Student\GraphsController::index): the topics of the IB course in its order, a column
     for each unit, with what the student has done and what their class has given. The HL part of a topic is the small
     button beside it. --}}
@section('content')
@include('partials.story')
@php
    $says = fn ($one) => \App\Support\Learning::name($one->key);
    // the list is only in the language to learn in a hybrid class: a name opens its graphs
    $short = fn ($one) => \App\Support\Hybrid::side($says($one), 'target');
    $about = function ($one) {
        $state = $one->state;

        return $state->done ? '✓' : ($state->count ? __('learning.count', ['n' => $state->count, 'all' => $state->needs]) : null);
    };
    $look = fn ($one) => ['is-done' => $one->state->done, 'is-on' => !$one->state->done && $one->state->count, 'is-mine' => $one->state->position && !$one->state->done];
@endphp
<div class="st zq-menu">
    <section class="st-part">
        <h1 class="st-h">{{ __('graphs.title') }}</h1>
        <p class="st-p">{{ __('graphs.lead') }} {{ __('graphs.sub') }}</p>
        <div class="zq-units">
            @foreach ($units as $unit => $topics)
                <div class="zq-unit">
                    <h2>{{ $unit }} · {{ \App\Support\Hybrid::side(__('graphs.units')[$unit], 'target') }}</h2>
                    @foreach ($topics as $code => $topic)
                        <div class="zq-line">
                            @foreach ($topic as $kind => $one)
                                @if ($kind === 'hl' && isset($topic['sl']))
                                    <a @class(['zq-hl'] + $look($one)) href="{{ \App\Support\Learning::url($one->key) }}" title="{{ $says($one) }}" aria-label="{{ $code }} {{ __('graphs.hl') }}{{ colon() }} {{ $says($one) }}">{{ __('graphs.hl') }}@if ($about($one)) <small>{{ $about($one) }}</small>@endif</a>
                                @else
                                    <a @class(['zq-topic'] + $look($one)) href="{{ \App\Support\Learning::url($one->key) }}"><i>{{ $code }}</i><span>{{ $short($one) }}</span>@if ($kind === 'hl')<b>{{ __('graphs.hl') }}</b>@endif @if ($about($one))<small>{{ $about($one) }}</small>@endif</a>
                                @endif
                            @endforeach
                        </div>
                    @endforeach
                    @if ($loop->first && $next)
                        <a class="zq-next" href="{{ \App\Support\Learning::url($next->key) }}">
                            <img src="{{ $next->picture }}" alt="">
                            <small>{{ __($next->state->count ? 'graphs.go_on' : 'graphs.begin') }}</small><b>{{ $next->code }}@if ($next->hl) {{ __('graphs.hl') }}@endif · {{ $says($next) }}</b>
                            @if ($next->state->position)<em>{{ __('learning.yours') }} · {{ __('learning.until', ['date' => $next->state->until->locale(app()->getLocale())->shortDay()]) }}</em>@endif
                        </a>
                    @endif
                </div>
            @endforeach
        </div>
    </section>
</div>
<style>
    .st.zq-menu .st-part { justify-content: flex-start; min-height: 0; padding-top: 2px; padding-bottom: 4px; } .st.zq-menu .st-h { margin-bottom: 0; font-size: 30px; } .st.zq-menu .st-p { max-width: none; margin-bottom: 10px; font-size: 16px; }
    .zq-units { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 18px; align-items: start; } .zq-unit { display: flex; flex-direction: column; gap: 4px; } .st .zq-unit h2 { margin: 0 0 2px; font: 800 17px/1.25 "Manrope", "Open Sans", sans-serif; color: #0F2A22; text-transform: none; }
    .zq-line { display: flex; gap: 6px; } .zq-line a { transition: transform .15s, border-color .15s; border: 2px solid #DCE8E4; border-radius: 14px; background: #fff; font: 700 14px/1.15 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zq-line a:hover, .zq-line a:focus-visible { transform: translateY(-2px); border-color: #00A47D; }
    .zq-topic { flex: 1; min-width: 0; display: flex; align-items: center; gap: 8px; min-height: 39px; padding: 1px 10px; } .zq-topic i { flex: none; font: 800 14px/1.2 "Manrope", "Open Sans", sans-serif; color: #016950; } .zq-topic span { flex: 1; min-width: 0; hyphens: auto; } .zq-topic b, .zq-hl { font: 800 13px/1.2 "Manrope", "Open Sans", sans-serif; color: #5B21B6; } .zq-line a.zq-hl { display: grid; place-content: center; justify-items: center; min-width: 40px; padding: 4px 7px; font: 800 13px/1.2 "Manrope", "Open Sans", sans-serif; color: #5B21B6; background: #F6F1FF; border-color: #E2D6F8; }
    .zq-line small { flex: none; font: 800 13px/1.2 "Manrope", "Open Sans", sans-serif; color: #12507F; } .zq-line a.is-done { background: #EAF9F3; border-color: #9BDCC6; } .zq-line .is-done small { color: #016950; } .zq-line a.is-mine { background: #FFF7E0; border-color: #F2B844; }
    .zq-next { display: flex; flex-direction: column; align-items: flex-start; gap: 3px; margin-top: 12px; padding: 16px; border-radius: 22px; background: linear-gradient(150deg, #FFF3D1, #FFF9EA); border: 2px solid #F2C86A; color: #33443E; transition: transform .18s, box-shadow .18s; } .zq-next:hover, .zq-next:focus-visible { transform: translateY(-3px); box-shadow: 0 20px 34px -24px rgba(15, 42, 34, .7); } .zq-next img { width: 62px; height: 62px; } .zq-next small { font: 700 14px/1.3 "Manrope", "Open Sans", sans-serif; } .zq-next b { font: 800 18px/1.25 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zq-next em { font: 700 13px/1.35 "Manrope", "Open Sans", sans-serif; color: #6B4300; }
    @media (max-width: 1100px) { .zq-units { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 620px) { .zq-units { grid-template-columns: 1fr; } }
</style>
@endsection
