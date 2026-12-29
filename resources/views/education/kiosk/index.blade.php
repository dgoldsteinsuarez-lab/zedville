@extends('layouts.profile')

@section('title', __('kiosk.name'))
@section('no_page_back', '1')

{{-- The Kiosk of Civic Plaza (Student\KioskController::index): its two kinds of activities and the album of the tricks the
     student has found, all on one screen. --}}
@section('content')
@include('partials.story')
@php
    use App\Support\Kiosk;
    $k = fn ($key, $with = []) => __('kiosk.' . $key, $with);
    $groups = ['bias' => $activities->filter(fn ($one) => str_starts_with($one->key, 'news-bias')), 'line' => $activities->filter(fn ($one) => str_starts_with($one->key, 'news-line'))];
@endphp
<div @class(['st zy-home', 'is-hybrid' => \App\Support\Hybrid::on()])>
    <section class="st-part">
        <header class="zy-lead">
            <div>
                <p class="zy-where"><a class="st-btn st-btn--soft" href="{{ route('education.city') }}">← {{ __('messages.nav_city') }}</a><span class="st-kicker">{{ $k('name') }}</span></p>
                <h1 class="st-h">{{ $k('lead') }}</h1>
                <p class="st-note">{{ $k('note') }}</p>
            </div>
            @if ($image)<img src="{{ $image }}" alt="">@endif
        </header>
        <div class="zy-cols">
            <div class="zy-acts">
                @foreach ($groups as $group => $some)
                    <section class="zy-act" aria-labelledby="zy-{{ $group }}">
                        <img src="{{ $some->first()->picture }}" alt="">
                        <div>
                            <h2 id="zy-{{ $group }}">{{ $k($group) }}</h2>
                            <p>{{ $k($group . '_what') }}</p>
                            <ul>
                                @foreach ($some as $one)
                                    @php $state = $one->state; @endphp
                                    <li><a @class(['is-done' => $state->done, 'is-mine' => $state->position && !$state->done]) href="{{ \App\Support\Learning::url($one->key) }}" aria-label="{{ \App\Support\Hybrid::plain(\App\Support\Learning::name($one->key)) }}@if ($state->done) · {{ \App\Support\Hybrid::plain(__('learning.done')) }}@endif"><b>{{ $loop->iteration }}</b><small>{!! $state->done ? '✓' : ($state->count ? $state->count . '/' . $state->needs : __('learning.minutes', ['n' => $one->minutes])) !!}</small></a></li>
                                @endforeach
                            </ul>
                            @foreach ($some->filter(fn ($one) => $one->state->position && !$one->state->done) as $one)
                                <p class="zy-yours">{{ $loop->first ? '' : ' ' }}<b>{{ (int) substr($one->key, -1) }}</b> {{ __('learning.yours') }} · {{ __('calendar.' . ($one->state->position === 'required' ? 'required' : 'optional') . '_one') }} · {{ __('learning.until', ['date' => $one->state->until->locale(app()->getLocale())->shortDay()]) }}</p>
                            @endforeach
                        </div>
                    </section>
                @endforeach
                @php $vote = $activities['news-election']; $open = $event && \App\Services\Elections::isOpen($event); @endphp
                <section @class(['zy-act zy-act--vote', 'is-later' => !$event]) aria-labelledby="zy-vote">
                    <img src="{{ $vote->picture }}" alt="">
                    <div>
                        <h2 id="zy-vote">{{ __('learning.names.news-election') }}</h2>
                        @if (!$event)<p>{{ __('election.later') }}</p>
                        @else
                            <p>{{ __($open ? 'learning.what.news-election' : 'election.result') }}</p>
                            <a class="st-btn" href="{{ route('kiosk.election') }}">{{ $open ? __('election.until', ['date' => fn ($locale) => $event->end->copy()->subDay()->locale($locale)->isoFormat('LL')]) : ($result->winner ? __('election.wins', ['party' => fn ($locale) => __("kiosk.parties.$result->winner.name", [], $locale)]) : __('election.result')) }}@if ($vote->state->done) ✓@endif</a>
                        @endif
                    </div>
                </section>
            </div>
            <section class="zy-album" aria-labelledby="zy-album">
                <h2 id="zy-album">{{ $k('tricks_found', ['n' => count($found), 'all' => count(Kiosk::TRICKS)]) }}</h2>
                <ol>
                    @foreach (Kiosk::TRICKS as $trick)
                        @php $has = in_array($trick, $found, true); @endphp
                        <li @class(['is-found' => $has])>@if ($has)<b>{{ $k("tricks.$trick.name") }}</b><span>{{ $k("tricks.$trick.ask") }}</span>@else<i aria-hidden="true">?</i><span class="sr-only">{{ $k('trick_hidden') }}</span>@endif</li>
                    @endforeach
                </ol>
            </section>
        </div>
    </section>
</div>
<style>
    .st.zy-home > .st-part:first-child { min-height: calc(var(--st-screen) - 32px); padding: 0; margin: -10px 0; }
    .zy-lead { position: relative; display: flex; align-items: center; min-height: 116px; margin-bottom: 12px; padding: 8px 440px 9px 24px; border-radius: 28px; background: linear-gradient(100deg, #FFF6DF, #E6F5FF 70%); overflow: hidden; } .zy-lead > img { position: absolute; right: 0; top: 0; width: 430px; height: 100%; object-fit: cover; object-position: 50% 62%; mask-image: linear-gradient(90deg, transparent, #000 20%); -webkit-mask-image: linear-gradient(90deg, transparent, #000 20%); }
    .zy-where { display: flex; align-items: center; gap: 12px; margin: 0; } .st .zy-where .st-btn { padding: 5px 15px; font-size: 14.5px; } .st .zy-where .st-kicker { margin: 0; } .st .zy-lead h1.st-h { margin: 8px 0 2px; font-size: 26px; line-height: 1.18; } .st .zy-lead .st-note { margin: 0; font-size: 15px; }
    .zy-cols { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.08fr); gap: 18px; align-items: stretch; } .zy-acts { display: grid; gap: 10px; }
    .zy-act { display: flex; align-items: center; gap: 14px; padding: 8px 18px 9px 12px; border: 2px solid #DCE8E4; border-radius: 24px; background: linear-gradient(160deg, #F3FAFF, #F2FBF6); } .zy-act > img { width: 88px; height: 88px; object-fit: contain; flex: none; } .zy-act > div { min-width: 0; } .st .zy-act h2, .st .zy-album h2 { margin: 0; font: 800 20px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; text-transform: none; } .st .zy-act p { margin: 2px 0 6px; font-size: 15px; line-height: 1.3; color: #33443E; }
    .zy-act ul { display: flex; flex-wrap: wrap; gap: 8px; margin: 0; padding: 0; list-style: none; } .zy-act li a { display: grid; place-items: center; min-width: 58px; padding: 3px 9px; border: 2px solid #B9D3CB; border-radius: 14px; background: #fff; color: #0F2A22; transition: transform .15s, border-color .15s; } .zy-act li a:hover { transform: translateY(-2px); border-color: #00A47D; } .zy-act li b { font: 800 19px/1.1 "Manrope", "Open Sans", sans-serif; } .zy-act li small { font-size: 12.5px; line-height: 1.25; color: #44564F; }
    .zy-act li .is-done { border-color: #9BDCC5; background: #DDF6EC; } .zy-act li .is-done small { color: #016950; font-weight: 800; } .zy-act li .is-mine { border-color: #F2B844; background: #FFF6DC; } .st .zy-act .zy-yours { margin: 7px 0 0; padding: 4px 11px; border-radius: 10px; background: #FFE9B5; font-size: 13.5px; color: #5C3B00; }
    .zy-act--vote { border-color: #DAD4F5; background: linear-gradient(160deg, #FFF3E6, #F1EEFD); } .zy-act--vote > img { width: 74px; height: 74px; margin: 0 7px; } .st .zy-act--vote .st-btn { padding: 8px 18px; font-size: 15px; } .st .zy-act--vote.is-later p { margin-bottom: 0; } .zy-act--vote.is-later > img { opacity: .55; }
    .zy-album { padding: 14px 18px 16px; border: 2px solid #E7DEC6; border-radius: 24px; background: #FCF8EC; } .zy-album ol { display: grid; grid-template-columns: 1fr 1fr; gap: 7px; margin: 10px 0 0; padding: 0; list-style: none; } .zy-album li { display: flex; flex-direction: column; justify-content: center; min-height: 48px; padding: 4px 12px; border-radius: 11px; background: #F2EAD3; } .zy-album li.is-found { background: #fff; box-shadow: 0 4px 12px -8px rgba(15, 42, 34, .6); } .zy-album li b { font: 800 14px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zy-album li span { font-size: 13px; line-height: 1.25; color: #44564F; } .zy-album li i { font: 800 20px/1 "Manrope", "Open Sans", sans-serif; text-align: center; color: #A3946B; }
    .zy-album .sr-only { position: absolute; width: 1px; height: 1px; overflow: hidden; clip-path: inset(50%); }
    .st.is-hybrid .zy-lead h1.st-h { font-size: 21px; } .st.is-hybrid .zy-act h2, .st.is-hybrid .zy-album h2 { font-size: 17px; } .st.is-hybrid .zy-act p { font-size: 14px; } .is-hybrid .zy-act > img { width: 66px; height: 66px; } .is-hybrid .zy-album li b { font-size: 13px; } .is-hybrid .zy-album li span { font-size: 12px; } .is-hybrid .zy-album ol { gap: 5px; }
    @media (max-width: 1000px) { .st.zy-home > .st-part:first-child { min-height: 0; margin: 0; } .zy-cols { grid-template-columns: 1fr; } }
    @media (max-width: 640px) { .zy-lead { padding: 14px 18px 150px; } .zy-lead > img { top: auto; bottom: 0; width: 100%; height: 142px; mask-image: none; -webkit-mask-image: none; } .st .zy-lead h1.st-h { font-size: 21px; } .zy-act > img { width: 70px; height: 70px; } .zy-act { padding: 12px; gap: 11px; } }
</style>
@endsection
