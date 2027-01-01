@extends('layouts.profile')

@section('title', __('learning.names.game-machines'))
@section('no_page_back', '1')

{{-- "What about my job?" (Student\HolistonomyController, App\Support\Machines): a journey through eight inventions that
     people feared, from the first wheel to artificial intelligence. On one side the line of the years and the picture,
     where somebody speaks; on the other one question at a time: the student is the emperor, a tailor or whoever is in
     charge of the robots, or guesses what happened, and then reads what did. At the end everybody they have met is in
     one picture and the student adds their own sentence. Nothing they choose is sent or kept. Getting to the card of
     the end is the activity. --}}
@section('content')
@include('partials.story')
@php
    $t = fn ($key, $with = []) => __('game_machines.' . $key, $with);
    $of = \App\Support\Machines::class;
    $sources = fn ($one) => '<p class="zj-from">' . e(__('learning.source')) . colon() . ' ' . collect($of::SOURCES[$one])->map(fn ($from) => '<a href="' . e($from[1]) . '" target="_blank" rel="noopener">' . e($from[0]) . '</a>')->implode(' · ') . '</p>';
    // so many times the same little picture
    $many = fn ($icon, $n) => collect(range(1, $n))->map(fn ($i) => '<img src="' . $game['icons'][$icon] . '" alt="" style="--i: ' . $i . '">')->implode('');
    // what each question is followed by, once it is answered
    $questions = ['rome', 'lee', 'frames', 'paris', 'india', 'phones', 'bank', 'today'];
@endphp
<div class="st zp zj{{ \App\Support\Hybrid::on() ? ' is-hybrid' : '' }}" x-data="zjMachines(@js($game))">
    @include('education.holistonomy._shell')
    @include('education.holistonomy._desk')
    <section class="st-part"><div class="zp-desk">
        <div class="zj-told">
            <ol class="zj-line" aria-hidden="true">@foreach ($of::STOPS as $one => $icon)<li :class="{ 'is-past': at() > {{ $loop->index }}, 'is-now': at() === {{ $loop->index }} }"><span><img src="{{ $game['icons'][$one] }}" alt=""></span><b>{{ $t("stops.$one") }}</b></li>@endforeach</ol>
            <figure class="zp-pic">
                <img x-show="picture() === 'start'" src="{{ $game['pictures']['start']['src'] }}" alt="{{ $game['pictures']['start']['alt'] }}" width="1280" height="720">
                <template x-for="one in [picture()].filter(name => name !== 'start')" :key="one"><img :src="cfg.pictures[one].src" :alt="cfg.pictures[one].alt" width="1280" height="720"></template>
                <template x-for="one in heard()" :key="screen + one.says"><p class="zj-says" role="status" :style="`--x: ${one.x}%; --y: ${one.y}%`"><template x-if="one.when"><small x-html="say(one.when)"></small></template><span x-html="say(one.says)"></span></p></template>
                {{-- the last picture: everybody says it again --}}
                <template x-if="screen === 'end' || screen === 'card'"><div class="zj-voices">@foreach ($of::VOICES as $one => $x)<button type="button" style="--x: {{ $x }}%" :class="{ 'is-on': who() === '{{ $one }}' }" aria-label="{{ $t('when.' . (['operator' => 'phones', 'mine' => 'today', 'robot' => 'today'][$one] ?? $one)) }}" @click="voice = '{{ $one }}'"></button>@endforeach</div></template>
            </figure>
            <p class="zj-tap" x-show="screen === 'end'" x-cloak>{{ $t('tap') }}</p>
        </div>

        <div class="zp-side" x-ref="side" tabindex="-1">
            <div x-show="screen === 'start'">
                <span class="st-kicker">{{ $t('when.start') }}</span>
                <h2 class="st-h zp-big">{{ $t('start') }}</h2>
                <p class="st-p">{{ $t('start_sub') }}</p>
                <p class="zp-asks">{{ $t('start_ask') }}</p>
                <div class="zp-picks">@foreach ($of::OPTIONS['start'] as $one => $icon)<button type="button" class="st-choice" @click="think('{{ $one }}')"><img src="{{ $game['icons']["start.$one"] }}" alt=""><span>{{ $t("think.$one") }}</span></button>@endforeach</div>
                {!! $sources('start') !!}
            </div>

            @foreach ($questions as $one)
            <template x-if="screen === '{{ $one }}'"><div>
                <span class="st-kicker">{{ $t("when.$one") }}</span>
                <template x-if="!answer()"><div>
                    <h2 class="st-h">{{ $t($one) }}</h2>
                    @if ($one !== 'india')<p class="st-p">{{ $t($one . '_sub') }}</p>@endif
                    <p class="zp-asks">{{ $t($one . '_ask') }}</p>
                    <div @class(['zp-picks', 'zp-picks--row' => $one === 'frames', 'zj-quotes' => $one === 'lee', 'zj-guesses' => $one === 'bank'])>@foreach ($of::OPTIONS[$one] as $what => $icon)<button type="button" class="st-choice" @click="guess('{{ $what }}')">@if ($icon)<img src="{{ $game['icons']["$one.$what"] }}" alt="">@endif<span>{{ $t("{$one}_opts.$what") }}</span>@if ($one === 'bank')<i aria-hidden="true">{!! $many('person', $game['guesses'][$what]) !!}</i>@endif</button>@endforeach</div>
                </div></template>
                <template x-if="answer()"><div role="status">
                    <h2 class="st-h" x-html="say('{{ $one }}_found.' + found())"></h2>
                    @if ($one === 'frames')<div class="zj-many" aria-hidden="true">{!! $many('sock', $of::FRAMES) !!}</div><p class="zj-key"><img src="{{ $game['icons']['sock'] }}" alt="1"> {{ $t('frames_key') }}</p>@endif
                    @if ($one === 'bank')
                        <dl class="zj-years">@foreach ($game['bank'] as $year => $people)<div><dt>{{ $year }}</dt><dd><span aria-hidden="true">{!! $many('person', $people) !!}</span><b>{{ $t("bank_years.$year") }}</b></dd></div>@endforeach</dl>
                        <p class="zj-key"><img src="{{ $game['icons']['person'] }}" alt="1"> {{ $t('bank_key') }}</p>
                    @endif
                    @if ($one === 'today')<p class="st-p" x-html="say('today_say.' + answer())"></p>@else<p class="st-p">{{ $t($one . '_say') }}</p>@endif
                    @if ($one === 'lee')<p class="st-note">{{ $t('lee_told') }}</p>@endif
                    @if ($one === 'paris')
                        <dl class="zp-bars zj-shirt">@foreach ($of::SHIRT as $how => $hours)<div><dt>{{ $t("paris_bars.$how") }}</dt><dd><i style="width: {{ round(62 * $hours / max($of::SHIRT)) }}%"></i><b>{{ $t("paris_hours.$how") }}</b></dd></div>@endforeach</dl>
                        <p class="st-p">{{ $t('paris_now') }}</p>
                    @endif
                    @if ($one === 'phones')<p class="zj-rule">{{ $t('rule') }}</p>@endif
                    <button type="button" class="st-btn" @click="next()">{{ $t('go') }}</button>
                    @if (isset($of::SOURCES[$one])){!! $sources($one) !!}@endif
                </div></template>
            </div></template>
            @endforeach

            {{-- the jobs that may come and go: one little person for every ten million --}}
            <template x-if="screen === 'world'"><div>
                <span class="st-kicker">2030</span>
                <h2 class="st-h">{{ $t('world') }}</h2>
                <dl class="zj-world">@foreach ($game['world'] as $one => $people)<div class="is-{{ $one }}"><dt><b>{{ $t("world_n.$one") }}</b> <span>{{ $t("world_rows.$one") }}</span></dt><dd aria-hidden="true">{!! $many('person', $people) !!}</dd></div>@endforeach</dl>
                <p class="zj-key"><img src="{{ $game['icons']['person'] }}" alt="1"> {{ $t('world_key') }}</p>
                <p class="st-p">{{ $t('world_say') }}</p>
                <button type="button" class="st-btn" @click="next()">{{ $t('go') }}</button>
                {!! $sources('world') !!}
            </div></template>

            <template x-if="screen === 'end'"><div>
                <h2 class="st-h">{{ $t('end') }}</h2>
                <p class="st-p" x-html="say('end_first.' + first)"></p>
                <p class="zj-rule">{{ $t('end_say') }}</p>
                <p class="zp-asks">{{ $t('end_ask') }}</p>
                <div class="zp-picks zj-mine">@foreach ($of::OPTIONS['mine'] as $one => $icon)<button type="button" class="st-choice" :class="{ 'is-right': mine === '{{ $one }}' }" :aria-pressed="mine === '{{ $one }}'" @click="mine = '{{ $one }}'; voice = 'mine'"><img src="{{ $game['icons']["mine.$one"] }}" alt=""><span>{{ $t("mine.$one") }}</span></button>@endforeach</div>
                <button type="button" class="st-btn zj-on" :disabled="!mine" @click="next()">{{ $t('go') }}</button>
            </div></template>

            <template x-if="screen === 'card'"><div>
                <h2 class="st-h zp-big">{{ $t('idea.' . $game['idea']) }}</h2>
                <p class="st-p">{{ $t('idea_say.' . $game['idea']) }}</p>
                <p class="zj-book"><img src="{{ \App\Support\Icon::url('📖') }}" alt=""><span>{{ $t('book') }}</span></p>
                <div class="zg-buttons">
                    <button type="button" class="st-btn" @click="again()">{{ $t('again') }}</button>
                    <a class="st-btn st-btn--soft" href="{{ route('holistonomy.index') }}">{{ __('learning.back') }}</a>
                </div>
            </div></template>
        </div>
    </div></section>
</div>
<style>
    /* the line of the years, over the picture */
    .st .zj-line { display: grid; grid-auto-flow: column; grid-auto-columns: minmax(0, 1fr); margin: 0 0 11px; padding: 0; list-style: none; } .zj-line li { position: relative; display: grid; justify-items: center; gap: 3px; min-width: 0; color: #5E7069; } .zj-line li + li::before { content: ""; position: absolute; top: 17px; right: 50%; width: 100%; height: 4px; background: #D9E4E0; transition: background .5s; } .zj-line li.is-past + li::before { background: #00A47D; }
    .zj-line span { position: relative; z-index: 1; display: grid; place-items: center; width: 38px; height: 38px; border: 3px solid #D9E4E0; border-radius: 99px; background: #fff; transition: border-color .3s, box-shadow .3s; } .zj-line img { width: 23px; height: 23px; filter: grayscale(1); opacity: .55; transition: .3s; } .zj-line b { max-width: 100%; font: 700 13px/1.15 "Open Sans", sans-serif; text-align: center; }
    .zj-line .is-past span { border-color: #00A47D; } .zj-line .is-past img, .zj-line .is-now img { filter: none; opacity: 1; } .zj-line .is-now { color: #0F2A22; } .zj-line .is-now b { font-weight: 800; } .zj-line .is-now span { border-color: #F2A71B; box-shadow: 0 0 0 4px #FFEDC2; }
    /* somebody speaks: the bubble never leaves the picture and its tail falls on whoever says it */
    .zj .zp-pic { overflow: hidden; } .st .zj-says { position: absolute; z-index: 2; left: var(--x); bottom: calc(100% - var(--y) + 14px); width: max-content; max-width: min(62%, 14.5em); margin: 0; padding: 10px 17px 11px; border-radius: 20px; background: #fff; box-shadow: 0 12px 26px -12px rgba(15, 42, 34, .65); font: 800 18px/1.25 "Manrope", "Open Sans", sans-serif; color: #0F2A22; text-align: center; text-wrap: balance; translate: calc(-1 * var(--x)) 0; transform-origin: var(--x) 100%; animation: zj-pop .45s cubic-bezier(.3, 1.6, .5, 1) .25s both; }
    .zj-says::after { content: ""; position: absolute; left: clamp(20px, var(--x), calc(100% - 20px)); bottom: -12px; width: 24px; height: 13px; margin-left: -12px; background: #fff; clip-path: polygon(0 0, 100% 0, 50% 100%); } .zj-says small { display: block; margin-bottom: 2px; font: 700 13px/1.25 "Open Sans", sans-serif; color: #44564F; }
    @keyframes zj-pop { from { opacity: 0; scale: .3; } }
    .zj-voices button { position: absolute; left: var(--x); top: 42%; width: 13%; height: 48%; padding: 0; border: 0; border-radius: 26px; background: none; transform: translateX(-50%); cursor: pointer; transition: background .15s; } .zj-voices button:hover { background: rgba(255, 255, 255, .25); } .zj-voices button.is-on { background: none; box-shadow: inset 0 0 0 4px rgba(255, 255, 255, .85); }
    .st .zj-tap { margin: 9px 0 0; font: 700 15px/1.3 "Open Sans", sans-serif; color: #33443E; text-align: center; }

    .st .zj-from { margin: 12px 0 0; font-size: 13px; line-height: 1.4; color: #5E7069; } .zj-from a { color: #3F5A50; text-decoration: underline; } .st.zj .st-kicker { margin-bottom: 9px; } .st.zj .st-note { margin: 0 0 15px; } .zj .zp-picks .st-choice { min-height: 54px; }
    .st .zj-rule { margin: 0 0 16px; padding: 11px 16px; border-left: 5px solid #F2A71B; border-radius: 6px 16px 16px 6px; background: #FFF6E0; font: 800 18px/1.35 "Manrope", "Open Sans", sans-serif; color: #0F2A22; }
    .zj-quotes .st-choice { border-radius: 20px 20px 20px 5px; } .zj .zp-picks--row .st-choice { justify-content: center; font-size: 20px; text-align: center; } .zj-guesses .st-choice { justify-content: space-between; } .zj-guesses i { display: grid; grid-template-columns: repeat(6, 24px); } .zj-guesses .st-choice i img { width: 24px; height: 24px; }
    .zj .zj-shirt { gap: 6px; margin-bottom: 12px; } .zj .zj-shirt dt { margin-bottom: 2px; } .zj .zj-shirt i { height: 22px; } .st .zp-side .st-p:has(+ .zj-shirt) { margin-bottom: 10px; }
    /* one little picture for every thousand machines, fifty thousand clerks or ten million jobs */
    .zj-many { display: grid; grid-template-columns: repeat(10, minmax(0, 32px)); gap: 3px 5px; margin: 0 0 6px; } .zj-many img { width: 100%; animation: zj-pop .35s cubic-bezier(.3, 1.6, .5, 1) calc(var(--i) * 45ms) both; } .st .zj-key { display: flex; align-items: center; gap: 6px; margin: 0 0 14px; font: 700 15px/1.3 "Open Sans", sans-serif; color: #44564F; } .zj-key img { width: 22px; height: 22px; }
    .zj-years { display: grid; gap: 6px; margin: 0 0 8px; } .zj-years > div { display: grid; grid-template-columns: 48px minmax(0, 1fr); align-items: center; } .zj-years dt { font: 700 16px/1.2 "Open Sans", sans-serif; color: #33443E; } .zj-years dd { display: flex; align-items: center; gap: 9px; margin: 0; } .zj-years dd span { display: flex; flex: 0 1 auto; min-width: 0; } .zj-years img { width: 24px; min-width: 0; height: 28px; object-fit: contain; animation: zj-pop .35s cubic-bezier(.3, 1.6, .5, 1) calc(var(--i) * 60ms) both; } .zj-years b { font: 800 18px/1 "Manrope", "Open Sans", sans-serif; color: #0F2A22; white-space: nowrap; }
    .zj-world { display: grid; gap: 11px; margin: 0 0 9px; } .zj-world > div { min-width: 0; } .zj-world dt { margin-bottom: 5px; font: 700 16px/1.3 "Open Sans", sans-serif; color: #33443E; } .zj-world dt b { margin-right: 5px; font: 800 23px/1.1 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zj-world dd { display: grid; grid-template-columns: repeat(10, minmax(0, 29px)); gap: 3px 6px; width: max-content; max-width: 100%; margin: 0; padding: 8px 12px; border-radius: 16px; background: #E3F6EE; } .zj-world .is-gone dd { background: #EEF0EF; } .zj-world img { width: 100%; height: auto; aspect-ratio: 1; animation: zj-pop .35s cubic-bezier(.3, 1.6, .5, 1) calc(var(--i) * 45ms) both; } .zj-world .is-gone img { filter: grayscale(1); opacity: .6; }
    .zj .zj-mine { gap: 7px; } .zj .zj-mine .st-choice { min-height: 46px; padding: 5px 14px; } .zj .zj-mine img { width: 30px; height: 30px; } .zj-on { margin-top: 12px; } .zj-on:disabled { visibility: hidden; } .st .zj-book { display: flex; align-items: center; gap: 14px; margin: 0; padding: 12px 17px; border-radius: 20px; background: #F1F6F4; font-size: 16px; line-height: 1.45; color: #33443E; } .zj-book img { width: 40px; height: 40px; flex: none; }

    .st.is-hybrid .zj-says { max-width: min(66%, 18em); font-size: 16px; } .zj-says .zv-hy-e { display: block; margin: 1px 0 0; } .st.is-hybrid .zj-rule { margin-bottom: 11px; padding: 8px 14px; font-size: 16px; } .st.is-hybrid .zj-from { margin-top: 8px; } .is-hybrid .zj-mine .st-choice { min-height: 42px; padding: 3px 14px; } .is-hybrid .zj-on { margin-top: 9px; } .is-hybrid .zj-world { gap: 8px; } .is-hybrid .zj-world dd { grid-template-columns: repeat(10, minmax(0, 26px)); padding: 6px 12px; } .st.is-hybrid .zj-key { margin-bottom: 8px; } .st.is-hybrid .zp-side .st-p { margin-bottom: 11px; } .st.is-hybrid .zp-side .st-h { margin-bottom: 9px; }
    @media (max-width: 900px) {
        .st .zj-line { margin-bottom: 8px; } .zj-line span { width: 32px; height: 32px; } .zj-line li + li::before { top: 14px; } .zj-line img { width: 19px; height: 19px; } .zj-line b { visibility: hidden; font-size: 12px; white-space: nowrap; } .zj-line .is-now b { visibility: visible; } .zj-line li:first-child b { justify-self: start; } .zj-line li:last-child b { justify-self: end; }
        .st .zj-says { max-width: 74%; padding: 6px 12px 7px; border-radius: 15px; bottom: calc(100% - var(--y) + 9px); font-size: 14px; line-height: 1.2; } .zj-says::after { bottom: -8px; width: 18px; height: 9px; margin-left: -9px; } .zj-says small { font-size: 12px; } .st.is-hybrid .zj-says { max-width: 94%; padding: 5px 10px 6px; font-size: 13px; line-height: 1.15; } .is-hybrid .zj-says small { display: none; }
        .st .zj-tap { margin-top: 6px; font-size: 14px; } .st .zj-rule { margin-bottom: 12px; padding: 9px 13px; font-size: 16px; } .zj-many { grid-template-columns: repeat(10, minmax(0, 28px)); } .zj .zj-shirt dd b { font-size: 17px; line-height: 1.15; white-space: normal; }
    }
    @media (prefers-reduced-motion: reduce) { .st .zj-says, .zj-many img, .zj-years img, .zj-world img { animation: none; } }
</style>
<script>
    window.zjMachines = function (cfg) {
        const order = Object.keys(cfg.screens), stops = [...new Set(Object.values(cfg.screens).filter(Boolean))];
        const fresh = () => ({ first: null, answers: {}, mine: null, voice: null });

        return {
            ...zpDesk(cfg), ...fresh(), screen: 'start',
            go(screen) {
                this.screen = screen;
                // in the last picture the first of them speaks, so one sees that they do
                this.voice = screen === 'end' ? 'start' : null;
                if (screen === 'card') zgPiece('end');
                this.settle();
            },
            next() { this.go(order[order.indexOf(this.screen) + 1]); },
            again() { Object.assign(this, fresh()); this.go('start'); },
            /** The stop of the line where this screen is; at the end, past all of them. */
            at() { const stop = cfg.screens[this.screen]; return stop ? stops.indexOf(stop) : stops.length; },
            /** A screen without its own picture keeps the one before. */
            picture() { return order.slice(0, order.indexOf(this.screen) + 1).reverse().find((one) => cfg.pictures[one]); },

            think(one) { this.first = one; this.next(); },
            answer() { return this.answers[this.screen]; },
            guess(one) { this.answers[this.screen] = one; this.settle(); },
            /** Whether the guess was right or, where there is nothing to guess, what was chosen. */
            found() { const right = cfg.right[this.screen]; return right ? (this.answer() === right ? 'right' : 'wrong') : this.answer(); },

            /** Who speaks in the last picture: the one that was tapped, or the student with their sentence. */
            who() { return this.voice ?? (this.mine ? 'mine' : null); },
            /** What is heard over the picture. A sentence that would give the answer away waits for it. */
            heard() {
                if (['end', 'card'].includes(this.screen)) {
                    const who = this.who();
                    return who ? [{ says: who === 'mine' ? (this.mine ? 'mine.' + this.mine : 'bubble.today') : 'bubble.' + who, when: 'when.' + ({ operator: 'phones', mine: 'today', robot: 'today' }[who] ?? who), x: cfg.voices[who], y: 43 }] : [];
                }
                const { before, after } = cfg.speakers[this.screen] ?? {}, one = this.answer() ? after ?? before : before;
                return one ? [{ says: 'bubble.' + one[0], x: one[1], y: one[2] }] : [];
            },
        };
    };
</script>
@endsection
