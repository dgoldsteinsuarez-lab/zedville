@extends('layouts.profile')

@section('title', \App\Support\Learning::name($one->key))
@section('no_page_back', '1')

{{-- «Who wrote it?» (Student\KioskController::play): first the two parties, side by side and with the same space; then four
     stories without the name of their newspaper, and how the other two told the same. --}}
@section('content')
@include('partials.story')
@php
    use App\Support\Kiosk;
    $k = fn ($key, $with = []) => __('kiosk.' . $key, $with);
    $asks = ['loaded', 'opinion', 'oneside'];
@endphp
<div @class(['st zy', 'is-hybrid' => \App\Support\Hybrid::on()]) x-data="zyKiosk({ meet: true, stories: @js(array_values(array_map(fn ($story) => [$story->key, $story->paper], $stories))) })">
    @include('education.holistonomy._shell', ['back' => [route('kiosk.index'), $k('name')]])
    @include('education.kiosk._page')
    <section class="zy-meet" x-show="at === -1">
        <header><h2 class="st-h">{{ $k('meet') }}</h2><p>{{ $k('history') }}</p></header>
        @include('education.kiosk._parties')
        <div class="zy-foot"><p><span class="zy-paper">{{ $k('papers.daily') }}</span> <b>{{ $k('neutral') }}.</b> {{ $k('neutral_what') }}</p><button type="button" class="st-btn" @click="next()">{{ $k('start') }} →</button></div>
    </section>
    @foreach ($stories as $story)
        <div class="zy-desk" x-show="at === {{ $loop->index }}" x-cloak>
            <article class="zy-clip" :class="step === 'told' && 'is-told'">
                <p class="zy-mast"><span>{{ $loop->iteration }}/{{ count($stories) }}</span><span class="zy-paper is-{{ $story->paper }}" x-show="step === 'told'" x-cloak>{{ $k('papers.' . $story->paper) }}</span></p>
                <h2>{!! Kiosk::marked($story->head) !!}</h2>
                @foreach ($story->lines as $line)<p>{!! Kiosk::marked($line) !!}</p>@endforeach
            </article>
            <template x-if="at === {{ $loop->index }}">
            <div class="zy-side" id="zy-now" tabindex="-1" aria-live="polite">
                <div x-show="step === 'ask'">
                    <h2 class="st-h">{{ $k('which_paper') }}</h2>
                    <div class="zy-picks">
                        @foreach (Kiosk::PAPERS as $paper => $party)
                            <button type="button" class="st-choice zy-pick is-{{ $paper }}" @click="guess('{{ $paper }}')"><span>{{ $k('papers.' . $paper) }}
                                <small>@if ($party){{ $k("parties.$party.name") }}@if ($help): {{ $k("parties.$party.motto") }}@endif @else{{ $k('neutral') }}@endif</small></span></button>
                        @endforeach
                    </div>
                </div>
                <div x-show="step === 'told'" x-cloak>
                    <p class="zy-said" :class="!right && 'is-not'"><span x-show="right">{{ $k('right_paper', ['paper' => fn ($locale) => __('kiosk.papers.' . $story->paper, [], $locale)]) }}</span><span x-show="!right">{{ $k('wrong_paper', ['paper' => fn ($locale) => __('kiosk.papers.' . $story->paper, [], $locale)]) }}</span></p>
                    <h2 class="st-h">{{ $story->why }}</h2>
                    <p class="zy-asks-other">{{ $k('others') }}</p>
                    @foreach ($story->others as $paper => $head)
                        <p class="zy-other"><span class="zy-paper is-{{ $paper }}">{{ $k('papers.' . $paper) }}</span><b>{{ $head }}</b></p>
                    @endforeach
                    <div class="zy-go"><button type="button" class="st-btn" @click="next()">{{ $k($loop->last ? 'finish' : 'next') }} →</button></div>
                </div>
            </div>
            </template>
        </div>
    @endforeach
    @include('education.kiosk._end', ['index' => count($stories)])
</div>
<style>
    .zy-meet { display: flex; flex-direction: column; justify-content: center; gap: 12px; min-height: 448px; } .zy-meet header { display: flex; flex-wrap: wrap; align-items: baseline; gap: 2px 18px; } .st .zy-meet .st-h { margin: 0; font-size: 25px; } .st .zy-meet header p, .st .zy-foot p { margin: 0; font-size: 16px; line-height: 1.4; color: #33443E; }
    .zy-foot { display: flex; align-items: center; justify-content: space-between; gap: 20px; } .zy-foot .st-btn { flex: none; }
    .zy-pick { border-left-width: 9px; } .zy-pick.is-free { border-left-color: #B4530D; } .zy-pick.is-public { border-left-color: var(--zy-solidarity); } .zy-pick.is-daily { border-left-color: var(--zy-none); }
    .st .zy-asks-other { margin: 16px 0 8px; font: 700 15px/1.3 "Open Sans", sans-serif; color: #33443E; } .st .zy-other { margin: 0 0 9px; padding: 11px 15px 13px; border: 1px solid #E7DEC6; border-radius: 4px; background: #FCF8EC; } .zy-other .zy-paper { font-size: 13px; padding: 2px 10px; } .zy-other b { display: block; margin-top: 6px; font: 700 19px/1.25 Georgia, "Times New Roman", serif; color: #1B2624; }
    .zy.is-hybrid .zy-other b { font-size: 16.5px; } .st.zy.is-hybrid .zy-meet header p, .st.zy.is-hybrid .zy-foot p { font-size: 14.5px; }
    @media (max-width: 900px) { .zy-meet { min-height: 0; justify-content: flex-start; } .zy-foot { flex-direction: column; align-items: stretch; } }
</style>
@endsection
