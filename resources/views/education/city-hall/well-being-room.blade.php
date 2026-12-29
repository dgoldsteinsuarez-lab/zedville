@extends('layouts.profile')
@section('no_page_back', '1'){{-- has its own back link at the top --}}

@section('title', __('cityhall.wellbeing_room'))

{{-- City Hall's Wellbeing Room (Daniel, 2026-12-25: "puedes poner artículos, sobre los respectivos temas, y vídeos,
     de páginas fiables de internet y vídeos en YouTube, enlaces, de fuentes fiables"). $topics comes from
     App\Services\WellbeingRoom: Zedville's own (App\Support\Wellbeing) and what an admin added. One topic at a time, on
     one screen; an article opens in a window that also fits the screen. The address can say what to open:
     /education/well-being-room#breathe (an article) or #stress (a topic). --}}
@section('content')
@include('partials.poster-styles')
@php
    $t = fn ($key, $with = []) => __('wellbeing.' . $key, $with);
    $look = fn ($topic) => vsprintf('--light: %2$s; --strong: %3$s; --ink: %4$s', \App\Support\Wellbeing::TOPICS[$topic]);
    $icon = fn ($topic) => \App\Support\Icon::url(\App\Support\Wellbeing::TOPICS[$topic][0]);
    $hybrid = \App\Support\Hybrid::on();
@endphp
<div class="wr {{ $hybrid ? 'is-hybrid' : '' }}">
    <header class="wr-top">
        <a href="{{ route('education.city-hall') }}" class="zvBackBtn inline-flex items-center gap-2 py-2 px-4 text-sm font-semibold"><span aria-hidden="true">&larr;</span> {{ __('cityhall.back_to_city_hall') }}</a>
        <div class="wr-name"><h1>{{ __('cityhall.wellbeing_room') }}</h1> @include('partials.city-visit', ['visit' => 'wellbeing'])<p>{{ $t('lead') }}</p></div>
    </header>

    <div class="wr-tabs" role="tablist" aria-label="{{ __('cityhall.wellbeing_room') }}">
        @foreach ($topics as $topic => $has)
            <button type="button" role="tab" class="wr-tab" id="tab-{{ $topic }}" data-topic="{{ $topic }}" aria-controls="topic-{{ $topic }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}" tabindex="{{ $loop->first ? 0 : -1 }}" style="{{ $look($topic) }}">
                <img src="{{ $icon($topic) }}" alt=""><span>{{ $t('topics.' . $topic) }}</span>
            </button>
        @endforeach
    </div>

    @foreach ($topics as $topic => $has)
        <section class="wr-panel" role="tabpanel" id="topic-{{ $topic }}" aria-labelledby="tab-{{ $topic }}" style="{{ $look($topic) }}" @unless ($loop->first) hidden @endunless>
            @if ($has['articles'])
                <div class="wr-reads">
                    <h2>{{ $t('read') }}</h2>
                    <div class="wr-cards">
                        @foreach ($has['articles'] as $a)
                            <button type="button" class="wr-card" data-open="{{ $a['key'] }}">
                                @if ($a['tool'])
                                    <x-poster :poster="$a['poster']" />
                                @else
                                    <span class="wr-own"><img src="{{ $icon($topic) }}" alt=""><b>{{ $a['title'] }}</b></span>
                                @endif
                                @if ($a['english'] ?? null)<small lang="en"><i>{{ $a['english'] }}</i></small>@endif
                                @if ($a['source'])<small>{{ $a['source'] }}</small>@endif
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif
            @if ($has['videos'])
                <div class="wr-watch">
                    <h2>{{ $t('watch') }}</h2>
                    @foreach ($has['videos'] as $v)
                        @if ($v['embed'])
                            <button type="button" class="wr-video" data-embed="{{ $v['embed'] }}" data-watch="{{ $v['watch'] }}" data-title="{{ \App\Support\Hybrid::plain($v['title']) }}" data-by="{{ $v['channel'] }}">
                        @else
                            <a class="wr-video" href="{{ $v['watch'] }}" target="_blank" rel="noopener noreferrer">
                        @endif
                            <span class="wr-cover">
                                <img src="{{ $v['icon'] ?? $icon($topic) }}" alt="">
                                <i aria-hidden="true"><svg width="22" height="22" viewBox="0 0 24 24"><path d="M8 5.2v13.6L19 12z" fill="currentColor" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg></i>
                                @if ($v['length'])<em>{{ $v['length'] }}</em>@endif
                            </span>
                            <span class="wr-about"><b>{{ $v['title'] }}</b><span>{{ $v['channel'] }}</span>@if ($v['subtitled'] && !$hybrid)<small>{{ $t('subtitled') }}</small>@endif</span>
                        @if ($v['embed'])</button>@else</a>@endif
                    @endforeach
                    <p class="wr-note">{{ $t($hybrid ? 'subtitled' : 'from_youtube') }}</p>{{-- in a hybrid class every video is in English --}}
                </div>
            @endif
        </section>
    @endforeach

    <aside class="wr-help">
        <img src="{{ \App\Support\Icon::url('💬') }}" alt="">
        <p><b>{{ $t('help') }}</b> {{ $t('help_text') }}</p>
        <a href="{{ \App\Support\Wellbeing::HELPLINES }}" target="_blank" rel="noopener noreferrer">{{ $t('help_link') }} <span aria-hidden="true">↗</span></a>
    </aside>
</div>

{{-- one window for each article --}}
@foreach ($topics as $topic => $has)
    @foreach ($has['articles'] as $a)
        <dialog class="wr-window" id="read-{{ $a['key'] }}" data-topic="{{ $topic }}" style="{{ $look($topic) }}" aria-label="{{ \App\Support\Hybrid::plain($a['title']) }}">
            <button type="button" class="wr-close" aria-label="{{ __('cityhall.close') }}"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M17 7L7 17M7 7l10 10" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/></svg></button>
            <div class="wr-picture">
                @if ($a['tool'])<x-poster :poster="$a['poster']" picture="picture" attr="data-src" />@else<img src="{{ $icon($topic) }}" alt="">@endif
            </div>
            <div class="wr-text">
                @if ($a['tool'])
                    @if ($a['english'])<p class="wr-english" lang="en">{{ $a['english'] }}</p>@endif
                    <div class="wr-try">@include('education.city-hall._wellbeing-tool')</div>
                    <ol class="wr-points">@foreach (['p1', 'p2', 'p3'] as $point)<li><span>{{ $a['words'][$point] }}</span></li>@endforeach</ol>
                @else
                    <h2>{{ $a['title'] }}</h2>
                    <p class="wr-lead">{{ $a['lead'] }}</p>
                    @if ($a['text'])<div class="wr-long">{!! nl2br(e($a['text'])) !!}</div>@endif
                @endif
                <footer>
                    @if ($a['url'])<a href="{{ $a['url'] }}" target="_blank" rel="noopener noreferrer">{{ $t('more') }} {{ $a['source'] }} <span aria-hidden="true">↗</span></a>@endif
                    @if (count($has['articles']) > 1)
                        <button type="button" class="wr-next" data-open="{{ $has['articles'][($loop->index + 1) % count($has['articles'])]['key'] }}">{{ $t('next') }} <span aria-hidden="true">→</span></button>
                    @endif
                </footer>
            </div>
        </dialog>
    @endforeach
@endforeach

<dialog class="wr-window wr-cinema" id="wr-cinema">
    <button type="button" class="wr-close" aria-label="{{ __('cityhall.close') }}"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M17 7L7 17M7 7l10 10" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/></svg></button>
    <div class="wr-screen"></div>
    <div class="wr-credits"><p><b></b> <span></span></p><a href="#" target="_blank" rel="noopener noreferrer">{{ $t('youtube') }} <span aria-hidden="true">↗</span></a></div>
</dialog>

<style>
    .wr { --font: "Manrope", "Open Sans", sans-serif; --poster: clamp(150px, calc((100svh - 372px) * .7), 300px); max-width: 1440px; margin: 0 auto; color: #24332E; font-family: "Open Sans", sans-serif; }
    .wr.is-hybrid { --poster: clamp(150px, calc((100svh - 398px) * .7), 300px); }
    .wr-top { display: flex; align-items: center; gap: 20px; margin-bottom: 12px; }
    .wr-name { flex: 1; min-width: 0; } .wr-name h1 { display: inline-block; margin: 0 10px 0 0; font: 800 25px/1.15 var(--font); letter-spacing: -.015em; color: #0F2A22; } .wr-name p { margin: 2px 0 0; font-size: 16px; line-height: 1.35; color: #33443E; }

    .wr-tabs { display: grid; grid-auto-flow: column; grid-auto-columns: minmax(0, 1fr); gap: 10px; }
    .wr-tab { display: flex; align-items: center; justify-content: center; gap: 12px; min-height: 60px; padding: 6px 14px; border: 2px solid #DCE6E2; border-radius: 20px; background: #fff; color: #24332E; font: 800 17px/1.2 var(--font); text-align: left; cursor: pointer; transition: background-color .2s, border-color .2s, transform .15s; }
    .wr-tab img { width: 42px; height: 42px; object-fit: contain; flex: none; transition: transform .25s cubic-bezier(.3, 1.7, .5, 1); }
    .wr-tab:hover { border-color: var(--strong); } .wr-tab:hover img { transform: scale(1.12) rotate(-5deg); }
    .wr-tab[aria-selected=true] { background: var(--light); border-color: var(--strong); color: var(--ink); }

    .wr-panel { display: flex; gap: 28px; margin-top: 10px; padding: 12px 20px 14px; border-radius: 26px; background: var(--light); }
    .wr-panel[hidden] { display: none; }
    .wr-panel h2 { margin: 0 0 8px; font: 800 17px/1.3 var(--font); color: var(--ink); }
    .wr-reads { flex: none; max-width: 100%; } .wr-cards { display: grid; grid-template-columns: repeat(3, var(--poster)); gap: 12px 16px; }
    .wr-card { display: block; padding: 0; border: 0; background: none; text-align: left; cursor: pointer; }
    .wr-card .zp, .wr-own { border-radius: 16px; box-shadow: 0 10px 22px -12px rgba(30, 30, 20, .5); transition: transform .2s, box-shadow .2s; }
    .wr-card:hover .zp, .wr-card:hover .wr-own { transform: translateY(-5px) rotate(-.6deg); box-shadow: 0 22px 34px -16px rgba(30, 30, 20, .55); }
    .wr-card small + small { margin-top: 1px; } .wr-card small i { font-weight: 700; color: #B23A10; }
    .wr-card small:first-of-type { margin-top: 7px; } .wr-card small { display: block; overflow: hidden; font-size: 13px; line-height: 1.3; color: #46554F; text-overflow: ellipsis; white-space: nowrap; }
    .wr-own { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 14px; aspect-ratio: 7 / 10; padding: 16px; background: #fff; text-align: center; } .wr-own img { width: 45%; } .wr-own b { font: 800 20px/1.2 var(--font); color: #0F2A22; overflow-wrap: anywhere; }

    .wr-watch { flex: 1; min-width: 0; display: flex; flex-direction: column; } .wr-watch h2 { flex: none; }
    .wr-video { flex: 1; display: grid; grid-template-columns: minmax(0, 1.08fr) minmax(0, 1fr); align-items: center; gap: 16px; min-height: 118px; max-height: 210px; margin-bottom: 12px; padding: 0; overflow: hidden; border: 0; border-radius: 20px; background: #fff; box-shadow: 0 10px 22px -14px rgba(30, 30, 20, .45); text-align: left; cursor: pointer; transition: transform .2s, box-shadow .2s; }
    .wr-video:hover { transform: translateY(-4px); box-shadow: 0 20px 32px -18px rgba(30, 30, 20, .6); }
    .wr-cover { position: relative; display: grid; place-items: center; align-self: stretch; overflow: hidden; background: radial-gradient(circle at 26% 18%, var(--light), var(--strong) 78%); }
    .wr-cover > img { position: absolute; inset: 0; width: 62%; height: 72%; margin: auto; object-fit: contain; filter: drop-shadow(0 10px 12px rgba(30, 30, 20, .28)); transition: transform .3s cubic-bezier(.3, 1.7, .5, 1); } .wr-video:hover .wr-cover > img { transform: scale(1.08); }
    .wr-cover i { position: absolute; left: 12px; bottom: 12px; display: grid; place-items: center; width: 46px; height: 46px; border-radius: 50%; background: #fff; color: var(--ink); box-shadow: 0 6px 16px rgba(30, 30, 20, .35); }
    .wr-cover em { position: absolute; right: 10px; bottom: 10px; padding: 2px 9px; border-radius: 99px; background: rgba(15, 25, 22, .82); color: #fff; font: 700 13px/1.4 var(--font); }
    .wr-about { display: flex; flex-direction: column; gap: 5px; padding: 12px 16px 12px 0; font-size: 14.5px; line-height: 1.35; color: #46554F; } .wr-about b { font: 800 clamp(16px, 1.35vw, 20px)/1.22 var(--font); color: #0F2A22; text-wrap: balance; } .wr-about small { font-size: 13.5px; }
    .wr-note { margin: 0; font-size: 13px; line-height: 1.35; color: #46554F; }

    .wr-help { display: flex; align-items: center; gap: 12px; margin-top: 10px; padding: 7px 16px 7px 12px; border: 2px solid #DCE6E2; border-radius: 18px; background: #fff; font-size: 15px; line-height: 1.35; }
    .wr-help img { width: 32px; height: 32px; object-fit: contain; flex: none; } .wr-help p { flex: 1; margin: 0; } .wr-help b { font-family: var(--font); color: #0F2A22; } .wr-help a { flex: none; font-weight: 700; color: #016950; text-decoration: underline; text-underline-offset: 3px; }

    /* the windows */
    .wr-window { width: min(1180px, 95vw); max-width: none; max-height: 95svh; margin: auto; padding: 0; overflow: hidden; border: 0; border-radius: 28px; background: #fff; color: #24332E; font-family: "Open Sans", sans-serif; box-shadow: 0 40px 90px -20px rgba(0, 0, 0, .55); }
    .wr-window::backdrop { background: rgba(14, 26, 22, .72); }
    .wr-window[open] { display: grid; grid-template-columns: auto minmax(0, 1fr); animation: wr-in .28s ease-out; }
    @keyframes wr-in { from { opacity: 0; transform: translateY(18px); } }
    .wr-picture { height: min(95svh, 700px); aspect-ratio: 7 / 10; display: grid; place-items: center; background: var(--light); } .wr-picture > img { width: 46%; }
    .wr-text { --font: "Manrope", "Open Sans", sans-serif; display: flex; flex-direction: column; justify-content: center; gap: clamp(12px, 2.3svh, 22px); min-width: 0; max-height: min(95svh, 700px); padding: 26px 40px 22px; overflow: auto; }
    .wr-close { position: absolute; right: 14px; top: 14px; z-index: 2; display: grid; place-items: center; width: 42px; height: 42px; border: 0; border-radius: 50%; background: #EDF2F0; color: #24332E; cursor: pointer; } .wr-close:hover { background: #016950; color: #fff; }
    .wr-text h2 { margin: 0; padding-right: 40px; font: 800 30px/1.15 var(--font); color: #0F2A22; } .wr-lead { margin: 0; font-size: 18px; line-height: 1.5; } .wr-long { min-height: 0; overflow: auto; font-size: 16.5px; line-height: 1.6; }
    .wr-english { margin: 0 44px -6px 0; font: italic 700 16px/1.3 var(--font); color: #B23A10; }
    .wr-ask { margin: 0 44px 12px 0; font: 800 clamp(19px, 1.7vw, 23px)/1.25 var(--font); color: #0F2A22; text-wrap: balance; }
    .wr-try { padding-bottom: clamp(12px, 2.3svh, 22px); border-bottom: 2px solid var(--light); }
    .wr-points { display: grid; gap: clamp(8px, 1.5svh, 14px); margin: 0; padding: 0; list-style: none; counter-reset: p; }
    .wr-points li { display: flex; align-items: center; gap: 14px; font-size: clamp(16px, 1.25vw, 18px); line-height: 1.38; counter-increment: p; } .wr-points li::before { content: counter(p); flex: none; display: grid; place-items: center; width: 34px; height: 34px; border-radius: 50%; background: var(--light); color: var(--ink); font: 800 17px/1 var(--font); }
    .wr-text footer { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px 20px; padding-top: 2px; } .wr-text footer a { font-weight: 700; font-size: 15.5px; color: #016950; text-decoration: underline; text-underline-offset: 3px; }
    .wr-next { margin-left: auto; padding: 10px 20px; border: 2px solid #C4D6CF; border-radius: 99px; background: #fff; color: #016950; font: 800 15px/1.2 var(--font); cursor: pointer; } .wr-next:hover { background: #016950; border-color: #016950; color: #fff; }

    /* things to try */
    .wr-turn { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; perspective: 900px; }
    .wr-flip { position: relative; display: grid; min-height: clamp(128px, 23svh, 176px); padding: 0; border: 0; background: none; cursor: pointer; transform-style: preserve-3d; transition: transform .5s cubic-bezier(.4, .2, .2, 1); }
    .wr-flip > span { grid-area: 1 / 1; display: grid; place-items: center; padding: 12px; border-radius: 18px; backface-visibility: hidden; -webkit-backface-visibility: hidden; text-align: center; font: 800 17.5px/1.28 var(--font); text-wrap: balance; }
    .wr-front { background: var(--strong); color: #14232E; box-shadow: inset 0 0 0 7px #fff, 0 6px 18px -6px rgba(30, 30, 20, .5); } .wr-back { background: #14342B; color: #fff; transform: rotateY(180deg); } .wr-flip[aria-pressed=true] { transform: rotateY(180deg); } .wr-flip:hover:not([aria-pressed=true]) { transform: rotateY(12deg); }
    .wr-choose { display: grid; gap: 9px; }
    .wr-option { padding: 11px 18px; border: 2px solid #D5E0DC; border-radius: 16px; background: #fff; text-align: left; font: 700 17px/1.3 var(--font); color: #0F2A22; cursor: pointer; transition: border-color .15s, background-color .15s, transform .15s; } .wr-option:hover { border-color: var(--strong); transform: translateX(4px); }
    .wr-option[aria-pressed=true] { border-color: #E0906F; background: #FFF4EE; } .wr-option[aria-pressed=true][data-right="1"] { border-color: #00A47D; background: #E7F8F1; }
    .wr-says { min-height: 46px; margin-top: 10px; } .wr-says p { margin: 0; padding: 11px 18px; border-radius: 14px; background: #14342B; color: #fff; font: 700 16.5px/1.4 var(--font); animation: wr-in .3s ease-out; } .wr-says p[hidden] { display: none; }
    .wr-slide { display: grid; grid-template-columns: auto minmax(0, 1fr); align-items: center; gap: 12px 20px; } .wr-value { min-width: 92px; padding: 9px 16px; border-radius: 14px; background: var(--light); color: var(--ink); text-align: center; font: 800 24px/1.2 var(--font); }
    .wr-slide input { -webkit-appearance: none; appearance: none; width: 100%; height: 14px; border-radius: 99px; background: linear-gradient(90deg, var(--strong) var(--done, 30%), #E3EAE7 var(--done, 30%)); cursor: pointer; outline-offset: 8px; } .wr-slide input::-webkit-slider-thumb { -webkit-appearance: none; width: 34px; height: 34px; border: 4px solid #fff; border-radius: 50%; background: var(--ink); box-shadow: 0 4px 12px rgba(20, 30, 26, .4); } .wr-slide input::-moz-range-thumb { width: 28px; height: 28px; border: 4px solid #fff; border-radius: 50%; background: var(--ink); box-shadow: 0 4px 12px rgba(20, 30, 26, .4); }
    .wr-result { margin: 0; font: 700 18px/1.3 var(--font); color: #0F2A22; } .wr-slide .wr-result { grid-column: 1 / -1; display: flex; flex-wrap: wrap; align-items: baseline; gap: 4px 14px; padding: 12px 20px; border-radius: 16px; background: #14342B; color: #fff; } .wr-slide .wr-result b { font-size: clamp(26px, 2.6vw, 36px); line-height: 1.1; }
    .wr-breathe { position: relative; display: grid; place-items: center; height: clamp(190px, 33svh, 250px); border-radius: 20px; background: var(--light); overflow: hidden; }
    .wr-circle { position: relative; display: flex; flex-direction: column; align-items: center; justify-content: center; width: 148px; height: 148px; padding: 0; border: 0; border-radius: 50%; background: none; color: #14232E; cursor: pointer; font: 800 19px/1.2 var(--font); } .wr-ring { position: absolute; inset: 0; border-radius: 50%; background: radial-gradient(circle at 34% 28%, #fff, var(--strong) 74%); box-shadow: 0 14px 30px -12px rgba(30, 40, 90, .5); transform: scale(.78); } .wr-word, .wr-count { position: relative; } .wr-count { font-size: 30px; line-height: 1.1; } .wr-count:empty { display: none; }
    .wr-breathe.is-on .wr-ring { animation: wr-breath 10s cubic-bezier(.45, .05, .55, .95) infinite; } @keyframes wr-breath { 0%, 100% { transform: scale(.78); } 50% { transform: scale(1.42); } } .wr-time { position: absolute; right: 16px; bottom: 10px; font: 700 15px/1 var(--font); color: var(--ink); }
    .wr-chips { display: flex; flex-wrap: wrap; gap: 9px; } .wr-chip { padding: 9px 15px; border: 2px solid #D5E0DC; border-radius: 99px; background: #fff; font: 700 16px/1.25 var(--font); color: #0F2A22; cursor: pointer; } .wr-chip b { margin-left: 5px; color: var(--ink); } .wr-chip:hover { border-color: var(--strong); } .wr-chip[aria-pressed=true] { border-color: var(--strong); background: var(--light); }
    .wr-hour { height: 24px; margin: 14px 0 8px; overflow: hidden; border-radius: 99px; background: #E3EAE7; } .wr-hour i { display: block; width: 0; height: 100%; border-radius: 99px; background: var(--strong); transition: width .4s cubic-bezier(.3, 1.4, .5, 1); }

    /* the video */
    .wr-cinema { width: min(1120px, 94vw, calc((95svh - 78px) * 16 / 9)); background: #101A17; } .wr-cinema[open] { display: block; } .wr-screen { aspect-ratio: 16 / 9; background: #000; } .wr-screen iframe { display: block; width: 100%; height: 100%; border: 0; }
    .wr-credits { display: flex; align-items: center; gap: 20px; min-height: 66px; padding: 10px 76px 10px 22px; color: #D5E3DD; font-size: 15px; line-height: 1.4; } .wr-credits p { flex: 1; margin: 0; } .wr-credits b { color: #fff; font-size: 17px; margin-right: 8px; } .wr-credits a { flex: none; font-weight: 700; color: #8FE0C4; text-decoration: underline; text-underline-offset: 3px; } .wr-cinema .wr-close { top: auto; bottom: 12px; background: #fff; }

    .wr :focus-visible, .wr-window :focus-visible { outline: 3px solid #016950; outline-offset: 3px; } .wr-cinema :focus-visible { outline-color: #8FE0C4; }
    .zv-hy .zv-hy-e { font-size: .78em; }
    /* a tablet lying down: smaller posters, and the videos with their words under them */
    @media (max-width: 1180px) {
        .wr, .wr.is-hybrid { --poster: clamp(140px, min((100vw - 500px) / 3, (100svh - 372px) * .7), 220px); } .wr-panel { gap: 22px; } .wr-cards { gap: 12px; } .wr-tab { gap: 9px; padding: 6px 10px; font-size: 15.5px; } .wr-tab img { width: 36px; height: 36px; } .wr-name p { font-size: 15px; } .wr-help { font-size: 14.5px; } .wr-help a { flex: 0 1 auto; max-width: 46%; }
        .wr-video { display: flex; flex-direction: column; align-items: stretch; gap: 0; min-height: 0; max-height: 260px; } .wr-cover { flex: 1; min-height: clamp(60px, calc((100svh - 620px) * .4 + 24px), 110px); } .wr-about { flex: none; gap: 2px; padding: 9px 14px 11px; } .wr-about b { font-size: 16px; }
    }
    /* a tablet standing: the videos under the posters */
    @media (max-width: 960px) {
        .wr, .wr.is-hybrid { --poster: minmax(0, 1fr); } .wr-panel { flex-direction: column; gap: 14px; } .wr-watch { display: grid; grid-template-columns: 1fr 1fr; gap: 0 14px; } .wr-watch h2, .wr-note { grid-column: 1 / -1; } .wr-cover { min-height: 130px; } .wr-video { max-height: none; } .wr-tab { flex-direction: column; gap: 4px; text-align: center; font-size: 15px; }
    }
    @media (max-width: 760px) {
        .wr-top { flex-wrap: wrap; gap: 10px; } .wr-name { flex: 1 1 100%; } .wr-tabs { grid-auto-flow: row; grid-template-columns: 1fr 1fr; } .wr-cards { grid-template-columns: 1fr 1fr; } .wr-watch { display: block; } .wr-video { width: 100%; } .wr-panel { padding: 12px 14px 16px; } .wr-help { flex-wrap: wrap; } .wr-help p { flex: 1 1 70%; } .wr-help a { flex: 1 1 100%; max-width: none; }
        .wr-window { width: 100vw; max-height: 100svh; height: 100svh; border-radius: 0; } .wr-window[open] { display: block; overflow: auto; } .wr-picture { width: min(62vw, 34svh); height: auto; margin: 16px auto 0; border-radius: 16px; overflow: hidden; } .wr-text { max-height: none; padding: 16px 18px 24px; overflow: visible; } .wr-ask { margin-right: 0; } .wr-turn { gap: 8px; } .wr-flip > span { padding: 7px; font-size: 14.5px; } .wr-close { position: fixed; }
        .wr-cinema { height: auto; max-height: none; } .wr-cinema .wr-close { position: absolute; } .wr-credits { flex-wrap: wrap; }
    }
    @media (prefers-reduced-motion: reduce) { .wr-window[open], .wr-says p { animation: none; } .wr-flip { transition: none; } .wr-breathe.is-on .wr-ring { animation: none; transform: scale(1.1); } }
</style>
@endsection

@push('scripts')
<script>
    (function () {
        const all = (selector, inside = document) => [...inside.querySelectorAll(selector)];

        // the four topics
        const tabs = all('.wr-tab');
        function topic(name, focus) {
            const tab = tabs.find((one) => one.dataset.topic === name);
            if (!tab) return false;
            tabs.forEach((one) => { const on = one === tab; one.setAttribute('aria-selected', on); one.tabIndex = on ? 0 : -1; document.getElementById('topic-' + one.dataset.topic).hidden = !on; });
            if (focus) tab.focus();
            try { sessionStorage.setItem('wr-topic', name); } catch (e) { /* private window */ }
            return true;
        }
        tabs.forEach((tab, i) => {
            tab.addEventListener('click', () => topic(tab.dataset.topic));
            tab.addEventListener('keydown', (e) => {
                const step = { ArrowRight: 1, ArrowLeft: -1 }[e.key];
                if (step) { e.preventDefault(); topic(tabs[(i + step + tabs.length) % tabs.length].dataset.topic, true); }
            });
        });

        // «Discover the city»: something read for a while, watched or opened in its own page is the visit; which one it was isn't kept
        let visited = document.querySelector('.zv-visit[data-visit="wellbeing"]').classList.contains('is-done'), clock = null;
        const visit = () => { if (!visited) { visited = true; zvVisit('wellbeing', {}, true).then((kept) => { visited = !!kept; }); } };
        const visitAfter = (seconds) => { clearTimeout(clock); clock = setTimeout(visit, seconds * 1000); };
        all('dialog.wr-window').forEach((box) => box.addEventListener('close', () => clearTimeout(clock)));
        document.addEventListener('click', (e) => { if (e.target.closest('.wr-watch a, .wr-text footer a, .wr-credits a')) visit(); });

        // an article, in its window
        function read(key) {
            const box = document.getElementById('read-' + key);
            if (!box) return false;
            topic(box.dataset.topic);
            all('dialog[open]').forEach((other) => other.close());
            all('img[data-src]', box).forEach((img) => { img.src = img.dataset.src; img.removeAttribute('data-src'); });
            box.showModal();
            visitAfter(15);
            return true;
        }
        document.addEventListener('click', (e) => {
            const open = e.target.closest('[data-open]');
            if (open) read(open.dataset.open);
            if (e.target.closest('.wr-close') || e.target.matches('dialog.wr-window')) e.target.closest('dialog').close();
        });

        // a video: nothing comes from YouTube until the student presses it
        const cinema = document.getElementById('wr-cinema'), screen = cinema.querySelector('.wr-screen');
        all('button.wr-video').forEach((card) => card.addEventListener('click', () => {
            const player = document.createElement('iframe');
            Object.assign(player, { src: card.dataset.embed, title: card.dataset.title, allow: 'autoplay; encrypted-media; picture-in-picture; fullscreen', allowFullscreen: true, referrerPolicy: 'strict-origin-when-cross-origin' });
            screen.replaceChildren(player);
            cinema.querySelector('b').textContent = card.dataset.title;
            cinema.querySelector('p span').textContent = card.dataset.by;
            cinema.querySelector('a').href = card.dataset.watch;
            cinema.setAttribute('aria-label', card.dataset.title);
            cinema.showModal();
            visitAfter(45);
        }));
        cinema.addEventListener('close', () => screen.replaceChildren());

        // things to try
        const press = (one, on) => one.setAttribute('aria-pressed', on);
        const pressed = (one) => one.getAttribute('aria-pressed') === 'true';
        all('.wr-flip').forEach((card) => card.addEventListener('click', () => {
            const on = !pressed(card);
            press(card, on);
            card.querySelector('.wr-front').setAttribute('aria-hidden', on);
            card.querySelector('.wr-back').setAttribute('aria-hidden', !on);
        }));
        all('.wr-choose').forEach((list) => list.addEventListener('click', (e) => {
            const option = e.target.closest('.wr-option');
            if (!option) return;
            all('.wr-option', list).forEach((one) => press(one, one === option));
            all('[data-answer]', list.nextElementSibling).forEach((answer) => { answer.hidden = answer.dataset.answer !== (option.dataset.says || 'any'); });
        }));
        all('.wr-slide').forEach((box) => {
            const steps = JSON.parse(box.dataset.steps), slider = box.querySelector('input');
            const move = () => {
                const [says, result] = steps[slider.value];
                box.querySelector('.wr-value').textContent = says;
                box.querySelector('.wr-result b').textContent = result;
                slider.setAttribute('aria-valuetext', says);
                slider.style.setProperty('--done', slider.value / slider.max * 100 + '%');
            };
            slider.addEventListener('input', move);
            slider.style.setProperty('--done', slider.value / slider.max * 100 + '%');
        });
        all('.wr-fill').forEach((box) => box.addEventListener('click', (e) => {
            const chip = e.target.closest('.wr-chip');
            if (!chip) return;
            press(chip, !pressed(chip));
            const minutes = all('.wr-chip', box).filter(pressed).reduce((sum, one) => sum + Number(one.dataset.minutes), 0);
            box.querySelector('.wr-hour i').style.width = Math.min(100, minutes / 60 * 100) + '%';
            box.querySelector('.wr-result').textContent = box.dataset.text.replaceAll('#n', minutes) + (minutes >= 60 ? ' · ' + box.dataset.done : '');
        }));
        // five seconds in, five seconds out, for five minutes
        all('.wr-breathe').forEach((box) => {
            const word = box.querySelector('.wr-word'), count = box.querySelector('.wr-count'), time = box.querySelector('.wr-time');
            const first = word.innerHTML;
            let clock = null, second = 0;
            const say = () => {
                word.textContent = second % 10 < 5 ? box.dataset.in : box.dataset.out;
                count.textContent = second % 5 + 1;
                time.textContent = Math.floor(second / 60) + ':' + String(second % 60).padStart(2, '0');
            };
            function stop(done) {
                clearInterval(clock);
                clock = null;
                box.classList.remove('is-on');
                word.innerHTML = done ? '✓' : first;
                count.textContent = '';
            }
            box.querySelector('.wr-circle').addEventListener('click', () => {
                if (clock) return stop();
                second = 0;
                say();
                box.classList.add('is-on');
                clock = setInterval(() => { second++; second < 300 ? say() : stop(true); }, 1000);
            });
            box.closest('dialog').addEventListener('close', () => { if (clock) stop(); });
        });

        // where the address says, or where the student was
        const asked = () => {
            const name = decodeURIComponent(location.hash.slice(1));
            if (!name) return false;
            all('dialog[open]').forEach((open) => open.close());
            return read(name) || topic(name);
        };
        window.addEventListener('hashchange', asked);
        let before = null;
        try { before = sessionStorage.getItem('wr-topic'); } catch (e) { /* private window */ }
        if (!asked() && before) topic(before);
    })();
</script>
@endpush
