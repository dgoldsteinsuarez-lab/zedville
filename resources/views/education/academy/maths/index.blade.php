@extends('layouts.profile')

@section('title', __('maths.title'))

{{-- The Academy's maths (Student\MathsController::index, App\Support\Maths): the lessons of the student's level on the
     first screen, with how they are doing and what their class has given; the others on the next one. --}}
@section('content')
@include('partials.story')
@php
    $card = function ($one) {
        $state = $one->state;
        $tags = ['<i>' . e(__('learning.minutes', ['n' => $one->minutes])) . '</i>'];
        if ($state->done) {
            $tags[] = '<i class="is-done">✓ ' . e(__('learning.done')) . '</i>';
        } elseif ($state->position) {
            $tags[] = '<i class="is-class">' . e(__('learning.yours')) . ' · ' . e(__('learning.until', ['date' => $state->until->locale(app()->getLocale())->isoFormat('D MMM')])) . '</i>';
        }
        if ($state->count && !$state->done) {
            $tags[] = '<i class="is-on">' . e(__('learning.count', ['n' => $state->count, 'all' => $state->needs])) . '</i>';
        }

        return implode('', $tags);
    };
@endphp
<div class="st zm-menu">
    <section class="st-part">
        <span class="st-kicker">{{ __('academy.title') }}</span>
        <h1 class="st-h">{{ __('maths.title') }}</h1>
        <p class="st-p">{{ __('maths.lead') }} {{ __('maths.sub') }}</p>
        <div class="zm-lessons">
            @foreach ($own as $one)
                <a @class(['zm-lesson', 'is-mine' => $one->state->position && !$one->state->done]) href="{{ \App\Support\Learning::url($one->key) }}">
                    <span class="zm-name"><img src="{{ $one->picture }}" alt=""><b>{{ \App\Support\Learning::name($one->key) }}</b></span><span>{{ \App\Support\Learning::what($one->key) }}</span><span class="zm-tagline">{!! $card($one) !!}</span></a>
            @endforeach
        </div>
    </section>
    @if ($others->isNotEmpty())
        <section class="st-part">
            <h2 class="st-h">{{ __('maths.others') }}</h2>
            <div class="zm-lessons is-small">
                @foreach ($others as $one)
                    <a class="zm-lesson" href="{{ \App\Support\Learning::url($one->key) }}"><img src="{{ $one->picture }}" alt=""><b>{{ \App\Support\Learning::name($one->key) }}</b>@if ($one->state->done)<span class="zm-tagline"><i class="is-done">✓ {{ __('learning.done') }}</i></span>@endif</a>
                @endforeach
            </div>
        </section>
    @endif
</div>
<style>
    .st.zm-menu .st-h { margin-bottom: 6px; } .zm-menu .st-kicker { align-self: flex-start; margin-bottom: 8px; } .st.zm-menu .st-p { max-width: none; }
    .zm-lessons { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
    .zm-lesson { display: flex; flex-direction: column; align-items: flex-start; gap: 4px; padding: 13px 16px 14px; border: 2px solid #DCE8E4; border-radius: 22px; background: linear-gradient(160deg, #F3FAFF, #F2FBF6); font-size: 15px; line-height: 1.3; color: #33443E; transition: transform .18s, border-color .18s, box-shadow .18s; }
    .zm-lesson:hover, .zm-lesson:focus-visible { transform: translateY(-3px); border-color: #00A47D; box-shadow: 0 18px 32px -22px rgba(15, 42, 34, .6); } .zm-lesson.is-mine { border-color: #F2B844; background: linear-gradient(160deg, #FFF9E9, #FFFDF6); }
    .zm-lesson img { width: 54px; height: 54px; flex: none; object-fit: contain; transition: transform .25s cubic-bezier(.3, 1.7, .5, 1); } .zm-lesson:hover img { transform: scale(1.1) rotate(-4deg); } .zm-lesson b { font: 800 18px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; hyphens: auto; } .zm-name { display: flex; align-items: center; gap: 12px; margin-bottom: 2px; }
    .zm-tagline { display: flex; flex-wrap: wrap; gap: 6px; margin-top: auto; padding-top: 6px; } .zm-tagline i { padding: 3px 10px; border-radius: 99px; background: #E4EEEA; font: 700 13px/1.35 "Manrope", "Open Sans", sans-serif; color: #33443E; } .zm-tagline .is-done { background: #C9F0E1; color: #016950; } .zm-tagline .is-on { background: #DCEEFB; color: #12507F; } .zm-tagline .is-class { background: #FFE3A3; color: #6B4300; }
    .zm-lessons.is-small .zm-lesson { flex-direction: row; flex-wrap: wrap; align-items: center; gap: 12px; padding: 10px 14px; } .zm-lessons.is-small img { width: 44px; height: 44px; } .zm-lessons.is-small b { flex: 1; font-size: 16px; } .zm-lessons.is-small .zm-tagline { margin: 0; padding: 0; }
    @media (max-width: 1100px) { .zm-lessons { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 560px) { .zm-lessons { gap: 10px; } .zm-lesson { padding: 10px 12px; font-size: 14px; } .zm-lesson img { width: 38px; height: 38px; } .zm-lesson b { font-size: 16px; } .zm-name { gap: 8px; } .zm-lessons.is-small .zm-lesson { gap: 8px; } }
</style>
@endsection
