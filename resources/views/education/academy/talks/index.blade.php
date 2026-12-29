@extends('layouts.profile')

@section('title', __('talks.title'))
@section('no_page_back', '1')

{{-- The Language School (Student\TalksController::index, App\Support\Talks): the conversations about money, in the
     language and at the level chosen above them, with how the student is doing and what their class has given. A hybrid
     class sees the names only: the pictures say the rest. --}}
@section('content')
@include('partials.story')
@php
    $to = fn ($lang, $level) => route('academy.talks', ['lang' => $lang, 'level' => $level]);
    $hybrid = \App\Support\Hybrid::on();
@endphp
<div class="st zt-menu">
    <section class="st-part">
        <header class="zt-head"><div><h1 class="st-h">{{ __('talks.title') }}</h1>@unless ($hybrid)<p class="st-p">{{ __('talks.lead') }}</p>@endunless</div>
            <a class="st-btn st-btn--soft" href="{{ route('academy.index') }}">← {{ __('academy.title') }}</a></header>
        @include('education.academy.talks._choice')
        <div class="zt-cards">
            @foreach ($talks as $one)
                <a @class(['zt-card', 'is-mine' => $one->state->position && !$one->state->done]) href="{{ route('academy.talks.talk', ['scene' => substr($one->key, 5), 'lang' => $lang, 'level' => $asked]) }}">
                    <img src="{{ $one->picture }}" alt="" width="480" height="300">
                    <b lang="{{ $lang }}">{{ $lang === app()->getLocale() ? \App\Support\Learning::name($one->key) : __('learning.names.' . $one->key, [], $lang) }}</b>
                    @unless ($hybrid)<span>{{ \App\Support\Learning::what($one->key) }}</span>@endunless
                    @if ($one->state->done)<i class="is-done">✓ {{ __('learning.done') }}</i>
                    @elseif ($one->state->position)<i class="is-class">{{ __('learning.yours') }} · {{ __('learning.until', ['date' => $one->state->until->locale(app()->getLocale())->isoFormat('D MMM')]) }}</i>
                    @elseif ($one->state->count)<i class="is-on">{{ __('learning.count', ['n' => $one->state->count, 'all' => $one->state->needs]) }}</i>@endif
                </a>
            @endforeach
        </div>
    </section>
</div>
<style>
    .st.zt-menu > .st-part { min-height: var(--st-screen); justify-content: center; padding: 10px 0; }
    .zt-head { display: flex; align-items: center; justify-content: space-between; gap: 16px; margin-bottom: 10px; } .st.zt-menu .st-h { margin-bottom: 2px; font-size: 32px; } .st.zt-menu .st-p { max-width: none; margin: 0; } .zt-head .st-btn { flex: none; padding: 9px 16px; font-size: 15px; }
    .zt-cards { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; margin-top: 12px; }
    .zt-card { position: relative; display: flex; flex-direction: column; gap: 2px; padding: 0 0 10px; overflow: hidden; border: 2px solid #DCE8E4; border-radius: 20px; background: #fff; font-size: 14px; line-height: 1.3; color: #33443E; transition: transform .18s, border-color .18s, box-shadow .18s; }
    .zt-card:hover, .zt-card:focus-visible { transform: translateY(-3px); border-color: #00A47D; box-shadow: 0 18px 32px -22px rgba(15, 42, 34, .6); } .zt-card.is-mine { border-color: #F2B844; background: #FFFDF6; }
    .zt-card img { display: block; width: 100%; height: auto; aspect-ratio: 16 / 7; object-fit: cover; object-position: 50% 32%; margin-bottom: 6px; } .zt-card b, .zt-card > span { padding: 0 13px; } .zt-card b { font: 800 16px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; }
    .zt-card i { position: absolute; left: 9px; top: 9px; padding: 3px 11px; border-radius: 99px; font: 800 13px/1.35 "Manrope", "Open Sans", sans-serif; box-shadow: 0 4px 12px rgba(15, 42, 34, .22); } .zt-card .is-done { background: #C9F0E1; color: #016950; } .zt-card .is-on { background: #DCEEFB; color: #12507F; } .zt-card .is-class { background: #FFE3A3; color: #6B4300; }
    @media (max-width: 1000px) { .zt-cards { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 520px) { .zt-head { align-items: flex-start; } .st.zt-menu .st-h { font-size: 26px; } .zt-cards { gap: 9px; } .zt-card b, .zt-card > span { padding: 0 9px; } .zt-card b { font-size: 15px; } .zt-card i { font-size: 12px; padding: 2px 8px; left: 6px; top: 6px; } }
</style>
@endsection
