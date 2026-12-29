@extends('layouts.profile')

@section('title', __('learning.names.game-routes'))
@section('no_page_back', '1')

{{-- The trade routes (Student\HolistonomyController, App\Support\TradeRoutes): the student chooses a product,
     finds each of its parts on the map (cheap and far, or dear and near), sees what it would cost if one
     country made all of it, and solves what goes wrong on the way. Everything happens on one screen, which
     changes: products, map, one country, event, end. A product taken to the end is a piece of the activity. --}}
@section('content')
@include('partials.story')
@php
    $t = fn ($key, $with = []) => __('game_routes.' . $key, $with);
    $words = collect(['days', 'late', 'cancel', 'earn', 'lose', 'said'])->mapWithKeys(fn ($key) => [$key => $t($key, ['n' => '#n'])])
        ->merge(['order' => $t('order', ['pay' => '#pay', 'n' => '#n']), 'where' => $t('where', ['part' => '#part']), 'on_time' => $t('on_time')]);
@endphp
<div class="st zr{{ \App\Support\Hybrid::on() ? ' is-hybrid' : '' }}" x-data="zrRoutes(@js(['products' => $products, 'places' => $t('places'), 'words' => $words, 'money' => \App\Support\Money::style(), 'found' => $state->pieces, 'factory' => \App\Support\Icon::url('🏭')]))">
    @include('education.holistonomy._shell')
    <section class="st-part">
        {{-- the products --}}
        <div x-show="screen === 'pick'" class="st-center">
            <h2 class="st-h">{{ $t('pick') }}</h2>
            <p class="st-p">{{ $t('pick_sub') }}</p>
            <div class="zr-products">
                @foreach ($products as $product)
                    <button type="button" class="zr-product" :class="{ 'is-found': found.includes('{{ $product['key'] }}') }" @click="start('{{ $product['key'] }}')">
                        <img src="{{ $product['icon'] }}" alt=""><b>{{ $product['name'] }}</b>
                        <span class="zr-mini">@foreach ($product['parts'] as $part)<img src="{{ $part['icon'] }}" alt="">@endforeach</span>
                    </button>
                @endforeach
            </div>
        </div>

        {{-- the map, for the parts and for the event --}}
        <div x-show="screen === 'map' || screen === 'event'" x-cloak class="zr-desk" :class="`is-${screen}`">
            <div class="zr-side">
                <template x-if="one && screen === 'map'"><div>
                    <p class="zr-order"><img :src="one.icon" alt=""><span><b x-text="one.lot"></b><span x-text="cfg.words.order.replaceAll('#pay', zeds(one.pays)).replaceAll('#n', one.in)"></span></span></p>
                    <div class="zr-parts">
                        <template x-for="(part, i) in one.parts" :key="part.key">
                            <button type="button" class="zr-part" :class="{ 'is-now': i === now, 'is-in': got[i] !== null }" :style="`--c:${colours[i]}`" :aria-pressed="i === now" @click="now = i; draw()">
                                <img :src="part.icon" alt=""><span><b x-text="part.name"></b><small x-text="got[i] === null ? '?' : place(part.from[got[i]].place) + ' · ' + zeds(part.from[got[i]].price) + ' · ' + days(part.from[got[i]].days)"></small></span>
                            </button>
                        </template>
                        <div class="zr-part is-work"><img :src="cfg.factory" alt=""><span><b x-text="one.workAbout"></b><small x-text="zeds(one.work) + ' · ' + days(one.workDays)"></small></span></div>
                    </div>
                </div></template>
                <template x-if="one && screen === 'event'"><div class="zr-news">
                    <img :src="one.event.icon" alt="">
                    <h2 class="st-h" x-text="one.event.title"></h2>
                    <p class="st-p" x-text="one.event.text"></p>
                    <p class="zr-order"><img :src="one.icon" alt=""><span><b x-text="one.lot"></b><span x-text="cfg.words.order.replaceAll('#pay', zeds(one.pays)).replaceAll('#n', one.in)"></span></span></p>
                </div></template>
                <div class="zr-sums" x-show="one">
                    <p><span>{{ $t('cost') }}</span><b x-text="zeds(sum().cost)"></b></p>
                    <p :class="{ 'is-late': sum().days > one?.in }"><span>{{ $t('time') }}</span><b x-text="days(sum().days)"></b></p>
                </div>
            </div>
            <div class="zr-main">
                <div class="zr-ask" aria-live="polite">
                    <template x-if="one && screen === 'map' && now !== null"><p><b x-text="cfg.words.where.replaceAll('#part', one.parts[now].name)"></b> <span x-text="one.parts[now].about"></span></p></template>
                    <template x-if="one && screen === 'map' && now === null"><p><b>{{ $t('connected') }}</b> <span>{{ $t('change') }}</span></p></template>
                    <template x-if="one && screen === 'event'"><p><b x-text="hit.length ? @js($t('do')) : ''"></b> <span x-text="hit.length ? '' : one.event.safe"></span></p></template>
                </div>
                <svg class="zr-map" x-ref="map" preserveAspectRatio="xMidYMid meet" aria-hidden="true" @click="tap($event)"></svg>
                <div class="zr-choices">
                    <template x-if="one && screen === 'map' && now !== null"><div class="zg-picks">
                        <template x-for="(from, i) in one.parts[now].from" :key="from.place">
                            <button type="button" class="zg-pick" :class="{ 'is-on': got[now] === i }" :style="`--c:${colours[now]}`" @click="pick(i)"><b x-text="place(from.place)"></b><span><i x-text="zeds(from.price)"></i><i x-text="days(from.days)"></i></span></button>
                        </template>
                    </div></template>
                    <template x-if="one && screen === 'map' && now === null"><button type="button" class="st-btn" @click="screen = 'alone'">{{ $t('one') }}</button></template>
                    <template x-if="one && screen === 'event' && hit.length"><div class="zg-picks">
                        <template x-for="choice in choices()" :key="choice.key">
                            <button type="button" class="zg-pick" style="--c:#C2410C" @click="solve(choice)"><b x-text="choice.name"></b><span><i x-text="more(choice.cost)"></i><i x-text="days(choice.days)"></i></span></button>
                        </template>
                    </div></template>
                    <template x-if="one && screen === 'event' && !hit.length"><button type="button" class="st-btn" @click="solve(null)">{{ __('learning.next') }}</button></template>
                </div>
            </div>
        </div>

        {{-- all of it in one country --}}
        <template x-if="one && screen === 'alone'"><div class="zr-alone">
            <div>
                <h2 class="st-h" x-text="one.alone.ask"></h2>
                <div class="st-choices st-choices--list" x-show="guess === null">
                    <template x-for="sum in one.alone.guess" :key="sum"><button type="button" class="st-choice zr-guess" @click="guess = sum" x-text="zeds(sum)"></button></template>
                </div>
                <div x-show="guess !== null" class="zr-bars">
                    <p class="zr-said" x-text="(guess === nearest() ? '✓ ' : '') + cfg.words.said.replaceAll('#n', zeds(guess || 0))"></p>
                    <p><span>{{ $t('yours') }}</span><i :style="`width:${wide(sum().cost)}%`"></i><b x-text="zeds(sum().cost)"></b><small x-text="days(sum().days)"></small></p>
                    <p class="is-alone"><span x-text="one.alone.only"></span><i :style="`width:${wide(one.alone.total)}%`"></i><b x-text="zeds(one.alone.total)"></b><small x-text="one.alone.time"></small></p>
                </div>
                <div x-show="guess !== null" class="zg-real"><b>{{ __('learning.really') }}</b><p x-text="one.alone.real"></p><a :href="one.alone.source[1]" target="_blank" rel="noopener" x-text="@js(__('learning.source')) + ': ' + one.alone.source[0]"></a></div>
            </div>
            <div x-show="guess !== null" class="st-center">
                <div class="zr-rows">
                    <template x-for="part in one.parts" :key="part.key">
                        <div><img :src="part.icon" alt=""><span><b x-text="part.name"></b><small x-text="part.alone.how"></small></span><em><b x-show="part.alone.price !== null" x-text="part.alone.price === null ? '' : zeds(part.alone.price)"></b><small x-text="part.alone.time"></small></em></div>
                    </template>
                    <div><img :src="cfg.factory" alt=""><span><b x-text="one.alone.workAbout"></b></span><em><b x-text="zeds(one.alone.work)"></b></em></div>
                </div>
                <button type="button" class="st-btn" @click="screen = 'event'; now = null; draw()">{{ $t('send') }}</button>
            </div>
            <img x-show="guess === null" class="zr-big" :src="one.icon" alt="">
        </div></template>

        {{-- how it ended --}}
        <template x-if="one && screen === 'end'"><div class="zg-end">
            <div class="zg-result">
                <img :src="one.icon" alt="">
                <p class="zg-then" x-show="done.then" x-text="done.then"></p>
                <p x-text="done.when"></p>
                <h2 class="st-h" :class="{ 'is-bad': done.earn < 0 }" x-text="cfg.words[done.earn < 0 ? 'lose' : 'earn'].replaceAll('#n', zeds(Math.abs(done.earn)))"></h2>
            </div>
            <div>
                <div class="zg-real"><b>{{ __('learning.really') }}</b><p x-text="one.event.real"></p><a :href="one.event.source[1]" target="_blank" rel="noopener" x-text="@js(__('learning.source')) + ': ' + one.event.source[0]"></a></div>
                <p class="st-answer" x-text="one.lesson"></p>
                <div class="zg-buttons">
                    <button type="button" class="st-btn" @click="screen = 'pick'">{{ $t('other') }}</button>
                    <button type="button" class="st-btn st-btn--soft" @click="start(one.key)">{{ __('learning.again') }}</button>
                    <a class="st-btn st-btn--soft" href="{{ route('holistonomy.index') }}">{{ __('learning.back') }}</a>
                </div>
                <p class="st-note">{{ $t('approx') }}</p>
            </div>
        </div></template>
    </section>
</div>
<style>
    .zr-products { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 18px; width: 100%; margin-top: 10px; }
    .zr-product { position: relative; display: flex; flex-direction: column; align-items: center; gap: 12px; padding: 22px 14px 18px; border: 3px solid #DCE8E4; border-radius: 28px; background: linear-gradient(170deg, #E6F4FD, #F2FBF6); font: 800 19px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; cursor: pointer; transition: transform .18s, border-color .18s, box-shadow .18s; }
    .zr-product:hover, .zr-product:focus-visible { transform: translateY(-5px); border-color: #00A47D; box-shadow: 0 22px 34px -24px rgba(15, 42, 34, .7); } .zr-product > img { width: 132px; height: 132px; object-fit: contain; transition: transform .25s cubic-bezier(.3, 1.7, .5, 1); } .zr-product:hover > img { transform: scale(1.1) rotate(-4deg); } .zr-product > b { display: grid; place-items: center; min-height: 46px; }
    .zr-mini { display: flex; gap: 8px; } .zr-mini img { width: 38px; height: 38px; padding: 5px; border-radius: 99px; background: #fff; object-fit: contain; }
    .zr-product.is-found::after { content: "✓"; position: absolute; right: 14px; top: 12px; display: grid; place-items: center; width: 34px; height: 34px; border-radius: 99px; background: #00A47D; color: #fff; }

    .zr-desk { display: grid; grid-template-columns: 292px minmax(0, 1fr); gap: 20px; width: 100%; }
    .zr-side { display: flex; flex-direction: column; justify-content: space-between; gap: 10px; }
    .st .zr-order { display: flex; align-items: center; gap: 10px; margin: 0 0 8px; font-size: 14px; line-height: 1.35; } .zr-order img { width: 48px; height: 48px; object-fit: contain; flex: none; } .zr-order b { display: block; font: 800 17px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; }
    .zr-parts { display: grid; gap: 6px; }
    .zr-part { display: flex; align-items: center; gap: 10px; width: 100%; padding: 5px 12px 5px 6px; border: 2px solid #DCE8E4; border-radius: 28px; background: #fff; text-align: left; cursor: pointer; font: 400 14px/1.25 "Open Sans", sans-serif; color: #33443E; }
    .zr-part img { width: 44px; height: 44px; padding: 5px; border: 4px solid var(--c, #0F5A47); border-radius: 99px; background: #fff; object-fit: contain; flex: none; } .zr-part b { display: block; font: 800 15px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zr-part small { font-size: 13px; } .zr-part.is-now { border-color: var(--c); background: #FFFBEF; box-shadow: 0 10px 20px -14px rgba(15, 42, 34, .8); } .zr-part.is-work { cursor: default; background: #F3F7F5; }
    .zr-sums { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; } .st .zr-sums p { margin: 0; padding: 7px 12px; border-radius: 16px; background: #0F2A22; color: #D5E8E1; font-size: 13px; line-height: 1.3; } .zr-sums b { display: block; font: 800 21px/1.15 "Manrope", "Open Sans", sans-serif; color: #fff; white-space: nowrap; } .st .zr-sums p.is-late { background: #9A3412; color: #FFE7DC; }
    .zr-main { display: flex; flex-direction: column; min-width: 0; }
    .zr-ask { display: flex; align-items: center; min-height: 48px; } .st .zr-ask p { margin: 0; font-size: 16px; line-height: 1.35; } .zr-ask b { font: 800 19px/1.25 "Manrope", "Open Sans", sans-serif; color: #0F2A22; }
    .zr-map { display: block; width: 100%; height: clamp(230px, calc(100svh - 56px - 86px - 48px - 122px), 560px); border-radius: 24px; background: linear-gradient(#D3ECFA, #B9E0F5); } .is-event .zr-map { height: clamp(220px, calc(100svh - 56px - 86px - 48px - 141px), 560px); }
    .zr-map text { font: 700 140px "Manrope", "Open Sans", sans-serif; fill: #0F2A22; paint-order: stroke; stroke: rgba(255, 255, 255, .9); stroke-width: 34px; stroke-linejoin: round; pointer-events: none; } .zr-map [data-i] { cursor: pointer; } .zr-map [data-i]:hover .zr-dot { r: 150px; }
    .zr-map .zr-land { fill: #A9D5BC; stroke: #fff; stroke-width: 5; } .zr-map .zr-wave { animation: zr-wave 1.6s ease-out infinite; transform-box: fill-box; transform-origin: center; }
    .zr-map .zr-line { fill: none; stroke-width: 34; stroke-linecap: round; } .zr-map .zr-line.is-new { stroke-dasharray: 1; animation: zr-line 1s ease-out both; } .zr-map .zr-line.is-hit { stroke: #C81E1E !important; stroke-dasharray: 60 80; animation: none; }
    @keyframes zr-wave { from { transform: scale(.6); opacity: .8; } to { transform: scale(2.1); opacity: 0; } } @keyframes zr-line { from { stroke-dashoffset: 1; } to { stroke-dashoffset: 0; } }
    .zr-choices { display: grid; place-items: center; min-height: 76px; padding-top: 10px; }
    .zr-news > img { width: 96px; height: 96px; object-fit: contain; margin-bottom: 6px; animation: zg-news .6s cubic-bezier(.3, 1.7, .5, 1); } .st .zr-news .st-h { font-size: 25px; margin-bottom: 8px; } @keyframes zg-news { from { transform: scale(.3) rotate(-20deg); } }

    .zr-alone { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: clamp(22px, 3.4vw, 48px); align-items: center; width: 100%; } .zr-big { width: min(260px, 70%); margin: auto; } .zr-guess { justify-content: center; font-size: 21px; padding: 14px; }
    .st .zr-bars p { position: relative; display: grid; grid-template-columns: auto 1fr; align-items: baseline; gap: 0 10px; margin: 0 0 12px; } .zr-bars span { grid-column: 1 / -1; font: 700 15px/1.4 "Manrope", "Open Sans", sans-serif; color: #33443E; } .zr-bars i { grid-column: 1 / -1; height: 24px; border-radius: 8px; background: #00A47D; min-width: 8px; animation: zr-bar .9s cubic-bezier(.2, .8, .2, 1); } .zr-bars .is-alone i { background: #E08A1E; } .zr-bars b { font: 800 22px/1.3 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zr-bars small { font-size: 16px; font-weight: 700; } @keyframes zr-bar { from { width: 0; } }
    .zr-rows { display: grid; gap: 7px; margin-bottom: 14px; text-align: left; } .zr-rows > div { display: flex; align-items: center; gap: 12px; padding: 7px 16px 7px 10px; border-radius: 18px; background: #F3F7F5; } .zr-rows img { width: 42px; height: 42px; object-fit: contain; flex: none; } .zr-rows span { flex: 1; min-width: 0; } .zr-rows b { display: block; font: 800 16px/1.25 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zr-rows small { font-size: 14px; line-height: 1.3; } .zr-rows em { flex: none; text-align: right; font-style: normal; }
    .st .zr-bars p.zr-said { display: block; font: 700 17px/1.4 "Manrope", "Open Sans", sans-serif; color: #016950; } 
    .is-hybrid .zr-desk { grid-template-columns: 330px minmax(0, 1fr); } .is-hybrid .zr-part { padding: 3px 11px 3px 5px; font-size: 13px; line-height: 1.2; } .is-hybrid .zr-part img { width: 38px; height: 38px; padding: 4px; border-width: 3px; } .is-hybrid .zr-part b { font-size: 14px; line-height: 1.15; } .st.is-hybrid .zr-order { font-size: 13.5px; line-height: 1.3; margin-bottom: 6px; } .is-hybrid .zr-order b { font-size: 16px; } .is-hybrid .zr-news > img { width: 60px; height: 60px; margin-bottom: 4px; } .st.is-hybrid .zr-news .st-h { font-size: 20px; margin-bottom: 6px; } .st.is-hybrid .zr-news .st-p { margin-bottom: 8px; font-size: 15px; line-height: 1.4; }
    .is-hybrid .is-event .zr-map { height: clamp(210px, calc(100svh - 56px - 86px - 48px - 164px), 560px); } .is-hybrid .is-event .zg-pick { padding: 6px 10px; font-size: 14.5px; line-height: 1.15; } .st.is-hybrid .zr-alone .st-h { font-size: 23px; margin-bottom: 10px; } .st.is-hybrid .zr-bars p { margin-bottom: 7px; } .is-hybrid .zr-bars i { height: 18px; } .is-hybrid .zr-bars b { font-size: 19px; } .st.is-hybrid .zr-alone .zg-real p { font-size: 15px; line-height: 1.4; } .is-hybrid .zr-rows > div { padding: 5px 14px 5px 9px; } .is-hybrid .zr-rows img { width: 36px; height: 36px; }
    @media (max-width: 900px) {
        .is-hybrid .zr-desk { grid-template-columns: 1fr; } .zr-products { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; } .zr-product { padding: 14px 8px; font-size: 16px; } .zr-product > img { width: 84px; height: 84px; } .zr-mini img { width: 28px; height: 28px; padding: 3px; }
        .zr-desk, .zr-alone { grid-template-columns: 1fr; gap: 12px; } .zr-main { order: -1; } .zr-parts { grid-template-columns: 1fr 1fr; } .zr-part { padding: 4px 8px 4px 5px; } .zr-part img { width: 34px; height: 34px; padding: 3px; border-width: 3px; } .zr-part b { font-size: 14px; } .zr-part small { font-size: 12px; } .zr-part.is-work { grid-column: 1 / -1; }
        .zr-map, .is-event .zr-map, .is-hybrid .is-event .zr-map { height: auto; aspect-ratio: 8640 / 3900; border-radius: 16px; } .zr-map text { font-size: calc(300px * var(--zoom, 1)); stroke-width: calc(60px * var(--zoom, 1)); } .zr-map text.is-quiet { display: none; } .zr-big { width: 110px; } .zr-news > img { width: 70px; height: 70px; }
        .zr .is-event .zg-picks { grid-auto-flow: row; gap: 8px; } .zr .is-event .zg-pick { flex-direction: row; justify-content: space-between; gap: 10px; padding: 10px 14px; text-align: left; } .zr .is-event .zg-pick > span { flex: none; flex-wrap: nowrap; }
        /* what has happened, and then what to do about it */
        .zr .is-event .zr-main { order: 0; } .zr .is-event .zr-news { display: grid; grid-template-columns: 58px minmax(0, 1fr); gap: 2px 12px; align-items: center; } .zr .is-event .zr-news > img { width: 58px; height: 58px; margin: 0; grid-row: span 2; } .zr .is-event .zr-news > .zr-order { grid-column: 1 / -1; margin-top: 6px; }
    }
    @media (prefers-reduced-motion: reduce) { .zr-map .zr-wave, .zr-map .zr-line.is-new, .zr-bars i, .zr-news > img { animation: none; } .zr-map .zr-boat { display: none; } }
</style>
<script src="{{ asset('images/holistonomy/world-map.js') }}?v={{ filemtime(public_path('images/holistonomy/world-map.js')) }}"></script>
<script>
    window.zrRoutes = function (cfg) {
        const world = window.ZV_WORLD, calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
        // where a place's name goes from its pin, so that neighbours don't cover each other: x, y, side
        const beside = { IT: [90, 200, 'start'], DE: [0, -170], ES: [-130, 120, 'end'], TR: [120, -90, 'start'], KR: [-40, -200, 'start'], JP: [150, -60, 'start'], TW: [150, 90, 'start'], IN: [-150, 60, 'end'], BD: [130, 170, 'start'], CI: [-130, 90, 'end'], GH: [60, 260, 'middle'], BJ: [150, 20, 'start'], EC: [-150, 60, 'end'], CO: [150, -40, 'start'], MY: [-60, 260], PE: [-160, 60, 'end'], MX: [-150, 120, 'end'] };
        return {
            cfg, screen: 'pick', one: null, now: null, got: [], hit: [], guess: null, done: {}, fresh: null, found: cfg.found,
            colours: ['#1F6FD0', '#D9480F', '#7B3FB8', '#C2185B'],
            zeds(value) { const number = stMoney(cfg.money, value, 0); return cfg.money.before ? 'Ƶ\u00A0' + number : number + '\u00A0Ƶ'; },
            more(value) { return (value < 0 ? '−' : '+') + this.zeds(Math.abs(value)); },
            days(n) { return cfg.words.days.replaceAll('#n', stMoney(cfg.money, n, 0)); },
            place(code) { return cfg.places[code]; },
            start(key) {
                this.one = cfg.products.find(one => one.key === key); this.got = this.one.parts.map(() => null); this.hit = []; this.guess = null; this.done = {}; this.fresh = null; this.now = 0; this.screen = 'map';
                this.$nextTick(() => this.draw());
            },
            // what it costs and how long it takes: the slowest part, and then the factory
            sum(got = this.got) {
                const chosen = this.one ? this.one.parts.map((part, i) => got[i] === null ? null : part.from[got[i]]).filter(Boolean) : [];
                return { cost: chosen.reduce((all, from) => all + from.price, this.one?.work || 0), days: Math.max(0, ...chosen.map(from => from.days)) + (this.one?.workDays || 0) };
            },
            tap(event) { const pin = event.target.closest('[data-i]'); if (pin && this.now !== null) this.pick(+pin.dataset.i); },
            pick(i) {
                const part = this.now; this.got[part] = i; this.fresh = part;
                const next = this.got.findIndex(one => one === null); this.now = next < 0 ? null : next;
                this.draw();
                if (this.now === null) this.hit = this.one.parts.map((one, k) => one.from[this.got[k]].hit ? k : null).filter(k => k !== null);
            },
            // of the three sums to choose from, the one that is right
            nearest() { const total = this.one.alone.total; return [...this.one.alone.guess].sort((a, b) => Math.abs(a - total) - Math.abs(b - total))[0]; },
            wide(value) { return Math.max(3, value / Math.max(this.sum().cost, this.one.alone.total) * 100); },

            // ── what goes wrong ──
            // the route with a change to each of the parts that are hit: [more price, more days or days in all]
            after(cost, how, n) {
                const froms = this.one.parts.map((part, i) => { const from = part.from[this.got[i]]; return this.hit.includes(i) ? { price: from.price + from.up, days: how === 'set' ? n : from.days + n } : from; });
                return { cost: froms.reduce((all, from) => all + from.price, this.one.work) + cost, days: Math.max(...froms.map(from => from.days)) + this.one.workDays };
            },
            // the cheapest other place for each part that is hit; none, or no better, and it isn't offered
            elsewhere() {
                const got = [...this.got];
                for (const i of this.hit) {
                    const from = this.one.parts[i].from, now = from[got[i]], best = from.map((one, k) => ({ k, price: one.price + one.up, hit: one.hit })).filter(one => one.k !== got[i] && (!one.hit || now.up)).sort((a, b) => a.price - b.price)[0];
                    if (!best || (now.up && best.price >= now.price + now.up)) return null;
                    got[i] = best.k;
                }
                const froms = this.one.parts.map((part, i) => part.from[got[i]]);
                return { got, cost: froms.reduce((all, from, i) => all + from.price + (this.hit.includes(i) ? from.up : 0), this.one.work), days: Math.max(...froms.map(from => from.days)) + this.one.workDays };
            },
            choices() {
                const before = this.sum().cost;
                return this.one.event.choices.map(choice => { const then = choice.key === 'switch' ? this.elsewhere() : this.after(...choice.change); return then && { key: choice.key, name: choice.name, then: choice.then, cost: then.cost - before, days: then.days, got: then.got }; }).filter(Boolean);
            },
            solve(choice) {
                const end = choice ? { cost: this.sum().cost + choice.cost, days: choice.days } : this.sum(), late = end.days - this.one.in;
                const pays = late > 14 ? 0 : late > 0 ? this.one.pays * .8 : this.one.pays;
                this.done = { then: choice?.then || '', when: late > 0 ? cfg.words[late > 14 ? 'cancel' : 'late'].replaceAll('#n', late) : cfg.words.on_time, earn: Math.round(pays - end.cost) };
                this.screen = 'end';
                if (!this.found.includes(this.one.key)) this.found.push(this.one.key);
                zgPiece(this.one.key);
            },

            // ── the map ──
            // what it shows: the whole world, or on a phone the part of it where this product's places are
            view() {
                const [x, y, width, height] = world.view;
                if (!matchMedia('(max-width: 900px)').matches) return world.view;
                const all = [this.one.home, ...this.one.parts.flatMap(part => part.from.map(from => from.place))].map(code => world.at[code]), xs = all.map(at => at[0]), ys = all.map(at => at[1]);
                const wide = Math.min(width, Math.max(Math.max(...xs) - Math.min(...xs) + 1900, (Math.max(...ys) - Math.min(...ys) + 1300) * width / height)), high = wide * height / width;
                const inside = (middle, size, from, all) => Math.round(Math.min(from + all - size, Math.max(from, middle - size / 2)));
                return [inside((Math.max(...xs) + Math.min(...xs)) / 2 + 150, wide, x, width), inside((Math.max(...ys) + Math.min(...ys)) / 2 - 100, high, y, height), Math.round(wide), Math.round(high)];
            },
            draw() {
                const map = this.$refs.map, at = code => world.at[code], home = this.one.home, event = this.screen === 'event';
                const view = this.view();
                map.setAttribute('viewBox', view.join(' ')); map.style.setProperty('--zoom', view[2] / world.view[2]);
                const chosen = this.one.parts.map((part, i) => this.got[i] === null ? null : { i, part, place: part.from[this.got[i]].place }).filter(Boolean);
                const options = !event && this.now !== null ? this.one.parts[this.now].from.map((from, i) => ({ i, place: from.place })) : [];
                const name = (code, quiet) => { const [x, y] = at(code), [dx, dy, side] = beside[code] || [0, -170]; return `<text x="${x + dx}" y="${y + dy}" text-anchor="${side || 'middle'}" class="${quiet ? 'is-quiet' : ''}">${this.place(code)}</text>`; };
                const shape = (code, colour, strength) => world.one[code] ? `<path d="${world.one[code]}" fill="${colour}" fill-opacity="${strength}" stroke="#fff" stroke-width="8"/>` : '';
                // the sea routes between two places bend up; more than one from the same place spread out
                const curve = (from, spread) => { const [x1, y1] = at(from), [x2, y2] = at(home), far = Math.hypot(x2 - x1, y2 - y1), up = .14 + spread * .1; return `M${x1} ${y1}Q${Math.round((x1 + x2) / 2)} ${Math.round((y1 + y2) / 2 - Math.max(260, far * up))} ${x2} ${y2}`; };
                let svg = `<path class="zr-land" d="${world.land}"/>` + shape(home, '#0F5A47', .9);
                chosen.forEach(({ i, place }) => svg += place === home ? '' : shape(place, this.colours[i], .5));
                options.forEach(({ place }) => svg += place === home ? '' : shape(place, this.colours[this.now], .75));
                const seen = {};
                chosen.forEach(one => {
                    one.nth = seen[one.place] = (seen[one.place] ?? -1) + 1;
                    const d = curve(one.place, one.nth), hit = event && this.hit.includes(one.i);
                    svg += `<path class="zr-line ${this.fresh === one.i && !event ? 'is-new' : ''} ${hit ? 'is-hit' : ''}" d="${d}" stroke="${this.colours[one.i]}" ${this.fresh === one.i && !event ? 'pathLength="1"' : ''}/>`;
                    if (!calm && !hit) svg += `<circle class="zr-boat" r="46" fill="#fff" stroke="${this.colours[one.i]}" stroke-width="26"><animateMotion dur="${4 + one.i * .7}s" repeatCount="indefinite" path="${d}"/></circle>`;
                });
                const [hx, hy] = at(home);
                svg += `<circle cx="${hx}" cy="${hy}" r="150" fill="#fff" stroke="#0F5A47" stroke-width="30"/><image href="${cfg.factory}" x="${hx - 105}" y="${hy - 110}" width="210" height="210"/>`;
                chosen.forEach(({ i, part, place, nth }) => {
                    const [x, y] = at(place), cx = x + nth * 300;
                    svg += `<circle cx="${cx}" cy="${y}" r="145" fill="#fff" stroke="${this.colours[i]}" stroke-width="30"/><image href="${part.icon}" x="${cx - 100}" y="${y - 100}" width="200" height="200"/>`;
                });
                const busy = new Set(chosen.map(one => one.place));
                options.forEach(({ i, place }) => {
                    const [x, y] = at(place);
                    svg += `<g data-i="${i}"><circle cx="${x}" cy="${y}" r="420" fill="transparent"/>` + (busy.has(place) ? `<circle cx="${x}" cy="${y}" r="190" fill="none" stroke="${this.colours[this.now]}" stroke-width="30"/>` : `<circle class="zr-wave" cx="${x}" cy="${y}" r="130" fill="${this.colours[this.now]}"/><circle class="zr-dot" cx="${x}" cy="${y}" r="110" fill="${this.colours[this.now]}" stroke="#fff" stroke-width="34"/>`) + '</g>';
                });
                const names = new Set(options.map(one => one.place));
                [home, ...busy].forEach(code => { if (!names.has(code)) svg += name(code, options.length > 0); });
                names.forEach(code => svg += name(code, false));
                map.innerHTML = svg;
                // no name leaves the map
                map.querySelectorAll('text').forEach(text => { const box = text.getBBox(), right = box.x + box.width + 50 - view[0] - view[2], left = view[0] + 50 - box.x; if (box.width && (right > 0 || left > 0)) text.setAttribute('x', +text.getAttribute('x') + (left > 0 ? left : -right)); });
            },
        };
    };
</script>
@endsection
