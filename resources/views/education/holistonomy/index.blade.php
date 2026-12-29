@extends('layouts.profile')

@section('title', __('holistonomy.name'))
@section('no_page_back', '1'){{-- its own goes always to the city: the page before this one is often one of its games --}}

{{-- Holistonomy's menu of games (Student\HolistonomyController::index, App\Support\Learning): the ones of the
     student's level and any other their class has now or they have done, by parts, each with its question, its minutes and - given by
     the class - whether it is Required. All of it on one screen, so a new game goes in a part of Learning::PARTS. --}}
@section('content')
@include('partials.story')
@php
    $t = fn ($key, $with = []) => __('holistonomy.' . $key, $with);
    $rows = $parts->max->count();
@endphp
<div @class(['st zg-menu', 'is-hybrid' => \App\Support\Hybrid::on(), 'is-low' => $rows < 3, 'is-full' => $rows > 3])>
    <section class="st-part">
        <header class="zg-lead">
            <div>
                <p class="zg-where"><a class="st-btn st-btn--soft" href="{{ route('education.city') }}">← {{ __('messages.nav_city') }}</a><span class="st-kicker">{{ $t('name') }}</span></p>
                <h1 class="st-h">{{ $t('lead') }}</h1>
                <p class="st-note">{{ $t('word') }}</p>
            </div>
            @if ($image)<img src="{{ $image }}" alt="{{ $t('sub') }}">@endif
        </header>
        <div class="zg-parts" style="--n: {{ $parts->count() }}">
            @foreach ($parts as $part => $some)
                <section class="zg-part" aria-labelledby="zg-{{ $part }}">
                    <h2 id="zg-{{ $part }}">{{ $t('parts.' . $part) }}</h2>
                    @foreach ($some as $game)
                        @php $state = $game->state; @endphp
                        <a @class(['zg-game', 'is-mine' => $state->position && !$state->done]) href="{{ \App\Support\Learning::url($game->key) }}">
                            <span class="zg-look"><img src="{{ $game->picture }}" alt=""><i>{{ __('learning.minutes', ['n' => $game->minutes]) }}</i></span>
                            <span class="zg-about">
                                <b>{{ \App\Support\Learning::name($game->key) }}</b>
                                <span>{{ \App\Support\Learning::what($game->key) }}</span>
                                @if ($state->done || $state->position || $state->count)<span class="zg-tags">
                                    @if ($state->done)<i class="is-done">✓ {{ __('learning.done') }}</i>
                                    @elseif ($state->position)
                                        <i class="is-class">{{ __('learning.yours') }} · {{ __('calendar.' . ($state->position === 'required' ? 'required' : 'optional') . '_one') }} · {{ __('learning.until', ['date' => $state->until->locale(app()->getLocale())->shortDay()]) }}</i>
                                    @endif
                                    @if ($state->count && !$state->done)<i class="is-on">{{ __('learning.count', ['n' => $state->count, 'all' => $state->needs]) }}</i>@endif
                                </span>@endif
                            </span>
                        </a>
                    @endforeach
                </section>
            @endforeach
        </div>
    </section>
</div>
<style>
    .st.zg-menu > .st-part:first-child { min-height: calc(var(--st-screen) - 32px); padding: 0; margin: -10px 0; }
    .zg-lead { position: relative; display: flex; align-items: center; min-height: 104px; margin-bottom: 11px; padding: 10px 262px 11px 24px; border-radius: 28px; background: linear-gradient(100deg, #E3F3FF, #EAF9F1 65%); overflow: hidden; }
    .zg-lead > img { position: absolute; right: -30px; top: 0; width: 290px; height: 100%; object-fit: cover; object-position: 50% 74%; mask-image: linear-gradient(90deg, transparent, #000 26%); -webkit-mask-image: linear-gradient(90deg, transparent, #000 26%); }
    .zg-where { display: flex; align-items: center; gap: 12px; margin: 0; } .st .zg-where .st-btn { padding: 5px 15px; font-size: 14.5px; } .st .zg-where .st-kicker { margin: 0; } .st .zg-lead h1.st-h { margin: 6px 0 1px; font-size: 24px; line-height: 1.18; } .st .zg-lead .st-note { margin: 0; }
    .zg-parts { display: grid; grid-template-columns: repeat(var(--n), minmax(0, 1fr)); gap: 14px; align-items: start; } .zg-part { display: grid; gap: 8px; min-width: 0; }
    .st .zg-part h2 { margin: 0 0 -1px 6px; font: 800 17px/1.25 "Manrope", "Open Sans", sans-serif; color: #016950; }
    .zg-game { display: flex; align-items: center; gap: 12px; min-height: 90px; padding: 6px 14px 6px 10px; border: 2px solid #DCE8E4; border-radius: 22px; background: linear-gradient(160deg, #F3FAFF, #F2FBF6); color: #33443E; transition: transform .18s, border-color .18s, box-shadow .18s; }
    .zg-game:hover, .zg-game:focus-visible { transform: translateY(-3px); border-color: #00A47D; box-shadow: 0 18px 32px -22px rgba(15, 42, 34, .6); } .zg-game.is-mine { border-color: #F2B844; background: linear-gradient(160deg, #FFF9E9, #FFFDF6); }
    .zg-look img { width: 74px; height: 74px; object-fit: contain; flex: none; transition: transform .25s cubic-bezier(.3, 1.7, .5, 1); } .zg-game:hover .zg-look img { transform: scale(1.09) rotate(-3deg); }
    .zg-about { display: flex; flex-direction: column; gap: 2px; min-width: 0; font-size: 14.5px; line-height: 1.3; } .zg-about b { font: 800 17px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; }
    .is-low .zg-game { min-height: 124px; } .is-low .zg-look img { width: 100px; height: 100px; } .is-low .zg-about { font-size: 16px; gap: 3px; } .is-low .zg-about b { font-size: 20px; }
    .is-full .zg-part { gap: 7px; } .is-full .zg-game { gap: 10px; padding-left: 7px; padding-right: 10px; } .is-full .zg-look img { width: 58px; height: 58px; } .is-full .zg-about { font-size: 14px; line-height: 1.26; } .is-full .zg-about b { font-size: 16px; line-height: 1.18; } .is-full .zg-game { min-height: 82px; padding-top: 2px; padding-bottom: 2px; } .is-full .zg-lead { min-height: 92px; margin-bottom: 8px; } .is-full .zg-about { gap: 1px; } 
    .zg-look { display: flex; flex-direction: column; align-items: center; gap: 3px; flex: none; } .zg-look i { padding: 1px 8px; border-radius: 99px; background: #E4EEEA; font: 700 12.5px/1.35 "Manrope", "Open Sans", sans-serif; color: #33443E; white-space: nowrap; } .zg-tags { display: flex; flex-wrap: wrap; gap: 5px; margin-top: 3px; } .zg-tags i { padding: 2px 9px; border-radius: 99px; background: #E4EEEA; font: 700 12.5px/1.35 "Manrope", "Open Sans", sans-serif; color: #33443E; } .is-full .zg-tags { margin-top: 2px; } .zg-tags .is-done { background: #C9F0E1; color: #016950; } .zg-tags .is-on { background: #DCEEFB; color: #12507F; } .zg-tags .is-class { background: #FFE3A3; color: #6B4300; }
    .st.is-hybrid .zg-lead h1.st-h { font-size: 20px; } .is-hybrid .zg-game { gap: 9px; padding: 6px 10px 6px 7px; } .is-hybrid .zg-look img { width: 60px; height: 60px; } .is-hybrid .zg-about { font-size: 13.5px; line-height: 1.25; } .is-hybrid .zg-about b { font-size: 16px; } .st.is-hybrid .zg-part h2 { font-size: 15.5px; } .is-hybrid .zg-game .zg-about > span .zv-hy-e { font-size: 12px; letter-spacing: -.01em; }
    .st.is-hybrid.is-full .zg-part { gap: 5px; } .st.is-hybrid.is-full .zg-lead { min-height: 70px; margin-bottom: 6px; padding-top: 5px; padding-bottom: 5px; } .is-hybrid.is-full .zg-lead .st-note { display: none; } .is-hybrid.is-full .zg-game { gap: 7px; } .is-hybrid.is-full .zg-look img { width: 46px; height: 46px; } .is-hybrid.is-full .zg-about { font-size: 12.5px; line-height: 1.2; } .is-hybrid.is-full .zg-about b { font-size: 14.5px; } .is-hybrid.is-full .zg-look i { padding: 1px 6px; font-size: 12px; } .st.is-hybrid.is-full .zg-part h2 { font-size: 14.5px; } .is-hybrid.is-full .zg-part .zv-hy-e { font-size: 12px; }
    @media (max-width: 1000px) { .st.zg-menu > .st-part:first-child { min-height: 0; margin: 0; } .zg-parts { grid-template-columns: 1fr; } }
    @media (max-width: 640px) { .is-low .zg-game { min-height: 96px; } .is-low .zg-look img { width: 78px; height: 78px; } .is-low .zg-about { font-size: 15px; } .is-low .zg-about b { font-size: 18px; } .zg-lead { padding: 14px 18px; } .zg-lead > img { display: none; } .st .zg-lead h1.st-h { font-size: 21px; } }
</style>
@endsection
