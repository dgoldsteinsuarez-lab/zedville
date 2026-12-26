@extends('layouts.profile')

@section('title', __('holistonomy.name'))

{{-- Holistonomy's menu of games (Student\HolistonomyController::index, App\Support\Learning): the ones of the
     student's level and any other their class has now, each with its question, its minutes and - given by the
     class - whether it is Required. All of it on one screen. --}}
@section('content')
@include('partials.story')
@php $t = fn ($key, $with = []) => __('holistonomy.' . $key, $with); @endphp
<div class="st zg-menu{{ \App\Support\Hybrid::on() ? ' is-hybrid' : '' }}">
    <section class="st-part">
        <div class="zg-both">
            <div class="zg-lead">
                @if ($image)<figure class="st-pic"><img class="st-img" src="{{ $image }}" alt="{{ $t('sub') }}"></figure>@endif
                <span class="st-kicker">{{ $t('name') }}</span>
                <h1 class="st-h">{{ $t('lead') }}</h1>
                <p class="st-note">{{ $t('word') }}</p>
            </div>
            <div @class(['zg-games', 'is-few' => $games->count() < 4])>
                @foreach ($games as $game)
                    @php $state = $game->state; @endphp
                    <a @class(['zg-game', 'is-mine' => $state->position && !$state->done]) href="{{ \App\Support\Learning::url($game->key) }}">
                        <img src="{{ $game->picture }}" alt="">
                        <span class="zg-about">
                            <b>{{ \App\Support\Learning::name($game->key) }}</b>
                            <span>{{ \App\Support\Learning::what($game->key) }}</span>
                            <span class="zg-tags">
                                <i>{{ __('learning.minutes', ['n' => $game->minutes]) }}</i>
                                @if ($state->done)<i class="is-done">✓ {{ __('learning.done') }}</i>
                                @elseif ($state->position)
                                    <i class="is-class">{{ __('learning.yours') }} · {{ __('calendar.' . ($state->position === 'required' ? 'required' : 'optional') . '_one') }} · {{ __('learning.until', ['date' => $state->until->locale(app()->getLocale())->isoFormat('D MMM')]) }}</i>
                                @endif
                                @if ($state->count && !$state->done)<i class="is-on">{{ __('learning.count', ['n' => $state->count, 'all' => $state->needs]) }}</i>@endif
                            </span>
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
</div>
<style>
    .st.zg-menu > .st-part:first-child { min-height: calc(var(--st-screen) - 100px); padding-bottom: 0; }
    .zg-both { display: grid; grid-template-columns: minmax(0, .5fr) minmax(0, 1fr); gap: clamp(20px, 2.6vw, 40px); align-items: center; width: 100%; }
    .zg-lead .st-pic { margin-bottom: 16px; } .st .zg-lead h1.st-h { font-size: clamp(24px, 2.4vw, 32px); margin-bottom: 8px; }
    .zg-games { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; } .zg-games.is-few { grid-template-columns: 1fr; }
    .zg-game { display: flex; align-items: center; gap: 12px; padding: 10px 14px 10px 10px; border: 2px solid #DCE8E4; border-radius: 24px; background: linear-gradient(160deg, #F3FAFF, #F2FBF6); color: #33443E; transition: transform .18s, border-color .18s, box-shadow .18s; }
    .zg-game:hover, .zg-game:focus-visible { transform: translateY(-3px); border-color: #00A47D; box-shadow: 0 18px 32px -22px rgba(15, 42, 34, .6); } .zg-game.is-mine { border-color: #F2B844; background: linear-gradient(160deg, #FFF9E9, #FFFDF6); }
    .zg-game > img { width: 92px; height: 92px; object-fit: contain; flex: none; transition: transform .25s cubic-bezier(.3, 1.7, .5, 1); } .zg-game:hover > img { transform: scale(1.09) rotate(-3deg); } .is-few .zg-game > img { width: 138px; height: 138px; }
    .zg-about { display: flex; flex-direction: column; gap: 4px; min-width: 0; font-size: 15px; line-height: 1.35; } .zg-about b { font: 800 18px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .is-few .zg-about { font-size: 17px; } .is-few .zg-about b { font-size: 24px; }
    .zg-tags { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 4px; } .zg-tags i { padding: 3px 10px; border-radius: 99px; background: #E4EEEA; font: 700 13px/1.35 "Manrope", "Open Sans", sans-serif; color: #33443E; } .zg-tags .is-done { background: #C9F0E1; color: #016950; } .zg-tags .is-on { background: #DCEEFB; color: #12507F; } .zg-tags .is-class { background: #FFE3A3; color: #6B4300; }
    .is-hybrid .zg-both { grid-template-columns: minmax(0, .42fr) minmax(0, 1fr); gap: 26px; } .st.is-hybrid .zg-lead h1.st-h { font-size: 23px; } .is-hybrid .zg-games { gap: 10px; } .is-hybrid .zg-game { gap: 12px; padding: 8px 12px 8px 8px; } .is-hybrid .zg-game > img { width: 78px; height: 78px; } .is-hybrid .zg-about { gap: 2px; font-size: 14px; line-height: 1.3; } .is-hybrid .zg-about b { font-size: 17px; }
    @media (max-width: 1000px) { .zg-both, .is-hybrid .zg-both { grid-template-columns: 1fr; } .zg-lead .st-pic { display: none; } }
    @media (max-width: 640px) { .zg-games, .is-hybrid .zg-games { grid-template-columns: 1fr; gap: 10px; } .zg-game > img, .is-few .zg-game > img { width: 82px; height: 82px; } .is-few .zg-about b { font-size: 20px; } .is-few .zg-about { font-size: 15px; } }
</style>
@endsection
