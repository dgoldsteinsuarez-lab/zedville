@extends('layouts.profile')

@section('title', __('learning.names.game-tariff'))
@section('no_page_back', '1')

{{-- Open or protect? (Student\HolistonomyController, App\Support\Tariffs): the student governs. They choose a
     situation, move the tariff and see on twenty products and four people who wins and who loses; they decide,
     something happens because of it and they decide again. A situation taken to the end is a piece of the
     activity, and what it turned on stays on its card: it depends. --}}
@section('content')
@include('partials.story')
@php
    $t = fn ($key, $with = []) => __('game_tariff.' . $key, $with);
    $words = ['set' => \App\Support\Hybrid::forScript('game_tariff.set'), 'yours' => \App\Support\Hybrid::forScript('game_tariff.yours'), 'wins' => $t('wins'), 'loses' => $t('loses'), 'same' => $t('same')];
@endphp
<div class="st zt{{ \App\Support\Hybrid::on() ? ' is-hybrid' : '' }}" x-data="ztTariff(@js(['cases' => $cases, 'words' => $words, 'found' => $state->pieces]))">
    @include('education.holistonomy._shell')
    <section class="st-part">
        {{-- the situations --}}
        <div x-show="screen === 'pick'" class="st-center">
            <h2 class="st-h">{{ $t('pick') }}</h2>
            <p class="st-p" x-text="found.length > 2 ? @js($t('table')) : @js($t('pick_sub'))">{{ $t('pick_sub') }}</p>
            <div class="zg-cards" style="--n: 5">
                @foreach ($cases as $case)
                    <button type="button" class="zg-card zt-card" :class="{ 'is-found': found.includes('{{ $case['key'] }}') }" @click="start('{{ $case['key'] }}')">
                        <img src="{{ $case['icon'] }}" alt=""><b>{{ $case['name'] }}</b>
                        <span x-text="found.includes('{{ $case['key'] }}') ? @js($case['depends']) : @js($case['line'])" :class="{ 'zt-depends': found.includes('{{ $case['key'] }}') }">{{ $case['line'] }}</span>
                    </button>
                @endforeach
            </div>
        </div>

        {{-- the tariff, the twenty products and the four people --}}
        <template x-if="one && screen === 'try'"><div class="zt-desk">
            <div class="zt-side">
                <img class="zt-what" :src="one.icon" alt="">
                <h2 class="st-h" x-text="one.name"></h2>
                <p class="zt-ask" x-text="one.ask"></p>
                <img class="zt-boss" src="{{ \App\Support\Icon::url('👷') }}" alt="">
            </div>
            <div class="zt-main">
                <div class="zt-goods" aria-hidden="true">
                    <template x-for="n in 20" :key="n"><i :class="`is-${whose(n)}`"><img :src="one.icon" alt=""></i></template>
                </div>
                <p class="zt-legend">
                    <span class="is-abroad">{{ $t('abroad') }} <b x-text="row.shown[1]"></b></span><span class="is-here">{{ $t('here') }} <b x-text="row.shown[0]"></b></span><span class="is-gone">{{ $t('gone') }} <b x-text="row.shown[2]"></b></span>
                    <em x-show="one.tag" x-text="(one.tag || '') + ' ' + zgZeds(row.price)"></em>
                </p>
                <div class="zt-slide">
                    <label for="zt-range">{{ $t('slider') }}</label>
                    <input id="zt-range" class="st-range" type="range" min="0" max="10" step="1" x-model.number="at" :aria-valuetext="row.say.t">
                    <output x-text="row.say.t"></output>
                </div>
                <div class="zt-people">
                    <template x-for="who in one.people" :key="who.what">
                        <div class="zt-who" :class="`is-${feels(who)}`">
                            <img :src="who.icon" alt="">
                            <span><small x-text="who.name"></small><b x-text="show(who)"></b><em><i x-text="change(who)"></i> <span x-text="cfg.words[feels(who)]"></span></em></span>
                        </div>
                    </template>
                </div>
                <button type="button" class="st-btn" @click="screen = 'then'; choice = null" x-text="zvSay(cfg.words.set, { t: row.say.t })"></button>
            </div>
        </div></template>

        {{-- what happens because of it --}}
        <template x-if="one && screen === 'then'"><div class="zg-end zt-then">
            <div>
                <div class="zt-news"><img class="zg-news" :src="news().icon" alt=""><span><small x-text="zvSay(cfg.words.yours, { t: row.say.t })"></small><h2 class="st-h" x-text="news().title"></h2></span></div>
                <p class="st-p" x-text="fill(news().text)"></p>
                <p class="zt-do">{{ $t('do') }}</p>
                <div class="zg-picks zg-picks--list">
                    <template x-for="one_ in news().choices" :key="one_.key">
                        <button type="button" class="zg-pick" :class="{ 'is-on': choice?.key === one_.key }" @click="choose(one_)" x-text="fill(one_.name)"></button>
                    </template>
                </div>
                <p class="st-note" x-show="choice">{{ $t('approx') }}</p>
            </div>
            <div>
                <div x-show="!choice" class="zt-wait"><img :src="one.icon" alt=""></div>
                <template x-if="choice"><div>
                    <div class="zt-sides" :key="choice.key">
                        <p class="is-good"><b>{{ $t('good') }}</b><span x-text="fill(choice.good)"></span></p>
                        <p class="is-bad"><b>{{ $t('bad') }}</b><span x-text="fill(choice.bad)"></span></p>
                    </div>
                    <div class="zg-real"><b>{{ __('learning.really') }}</b><p x-text="one.real"></p><template x-for="source in one.sources" :key="source[1]"><a :href="source[1]" target="_blank" rel="noopener" x-text="@js(__('learning.source') . colon() . ' ') + source[0]"></a></template></div>
                    <p class="st-answer" x-text="one.depends"></p>
                    <div class="zg-buttons">
                        <button type="button" class="st-btn" @click="screen = 'pick'">{{ $t('other') }}</button>
                        <button type="button" class="st-btn st-btn--soft" @click="screen = 'try'">{{ $t('slider') }}</button>
                        <a class="st-btn st-btn--soft" href="{{ route('holistonomy.index') }}">{{ __('learning.back') }}</a>
                    </div>
                </div></template>
            </div>
        </div></template>
    </section>
</div>
<style>
    .zt-card .zt-depends { font-weight: 700; color: #016950; }
    .zt-desk { display: grid; grid-template-columns: 262px minmax(0, 1fr); gap: 26px; align-items: center; width: 100%; }
    .zt-side { text-align: center; } .zt-side > img { margin: 0 auto; } .zt-what { width: 132px; height: 132px; object-fit: contain; } .st .zt-side .st-h { font-size: 24px; margin: 6px 0 12px; }
    .st .zt-ask { position: relative; margin: 0 0 14px; padding: 12px 16px; border-radius: 18px; background: #0F2A22; color: #fff; font: 700 16px/1.4 "Manrope", "Open Sans", sans-serif; } .zt-ask::after { content: ""; position: absolute; left: 50%; bottom: -11px; border: 6px solid transparent; border-top-color: #0F2A22; margin-left: -6px; } .zt-boss { width: 62px; height: 62px; }
    .zt-main { display: grid; justify-items: center; gap: 12px; min-width: 0; }
    .zt-goods { display: grid; grid-template-columns: repeat(10, minmax(0, 1fr)); gap: 8px; width: 100%; max-width: 640px; } .zt-goods i { display: grid; place-items: center; aspect-ratio: 1; border-radius: 99px; border: 4px solid; background: #fff; transition: border-color .3s, background .3s, opacity .3s, transform .3s; } .zt-goods img { width: 66%; height: 66%; object-fit: contain; }
    .zt-goods .is-abroad { border-color: #1F6FD0; background: #E6F0FC; } .zt-goods .is-here { border-color: #00A47D; background: #E2F7F0; } .zt-goods .is-gone { border-color: #B9C4C0; border-style: dashed; opacity: .42; transform: scale(.84); } .zt-goods .is-gone img { filter: grayscale(1); }
    .st .zt-legend { display: flex; flex-wrap: wrap; justify-content: center; gap: 6px 20px; margin: 0; font-size: 15px; } .zt-legend > span::before { content: ""; display: inline-block; width: 13px; height: 13px; margin-right: 7px; border-radius: 99px; background: var(--c); vertical-align: -1px; } .zt-legend .is-abroad { --c: #1F6FD0; } .zt-legend .is-here { --c: #00A47D; } .zt-legend .is-gone { --c: #B9C4C0; } .zt-legend b { color: #0F2A22; } .zt-legend em { font-style: normal; font-weight: 700; color: #0F2A22; }
    .zt-slide { display: grid; grid-template-columns: auto minmax(0, 1fr) 96px; align-items: center; gap: 18px; width: 100%; padding: 10px 18px; border-radius: 22px; background: #F1F6F4; } .zt-slide label { font: 800 17px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zt-slide output { font: 800 32px/1 "Manrope", "Open Sans", sans-serif; color: #0F2A22; text-align: right; white-space: nowrap; }
    .zt-people { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 10px; width: 100%; }
    .zt-who { display: flex; align-items: flex-start; gap: 9px; padding: 10px 12px; border: 3px solid #DCE8E4; border-radius: 20px; background: #fff; transition: border-color .3s, background .3s; } .zt-who > img { width: 40px; height: 40px; object-fit: contain; flex: none; } .zt-who > span { min-width: 0; } .zt-who small { display: block; min-height: 35px; font-size: 14px; line-height: 1.25; color: #33443E; } .zt-who b { display: block; font: 800 18px/1.25 "Manrope", "Open Sans", sans-serif; letter-spacing: -.02em; color: #0F2A22; white-space: nowrap; } .zt-who em { display: block; font: 700 14px/1.35 "Manrope", "Open Sans", sans-serif; color: #56675F; } .zt-who em i { font-style: normal; }
    .zt-who.is-wins { border-color: #6FCDB0; background: #EDFAF5; } .zt-who.is-wins em { color: #016950; } .zt-who.is-loses { border-color: #F0A98C; background: #FFF5F0; } .zt-who.is-loses em { color: #9A3412; }
    .zt-news { display: flex; align-items: center; gap: 16px; margin-bottom: 12px; } .zt-news img { width: 84px; height: 84px; object-fit: contain; flex: none; } .zt-news small { font: 700 14px/1.3 "Manrope", "Open Sans", sans-serif; color: #56675F; } .st .zt-news .st-h { margin: 2px 0 0; font-size: 27px; } .st .zt-do { margin: 0 0 8px; font: 800 18px/1.3 "Manrope", "Open Sans", sans-serif; color: #0F2A22; }
    .zt-wait { display: grid; place-items: center; min-height: 300px; border-radius: 30px; background: linear-gradient(170deg, #DDF2FF, #E6F8EC 70%); } .zt-wait img { width: 170px; height: 170px; object-fit: contain; }
    .zt-sides { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 12px; } .st .zt-sides p { margin: 0; padding: 12px 16px; border-radius: 18px; background: #E9F9F2; font-size: 16px; line-height: 1.4; color: #0F2A22; } .st .zt-sides p.is-bad { background: #FFF0E9; } .zt-sides b { display: block; font: 800 15px/1.3 "Manrope", "Open Sans", sans-serif; color: #016950; } .zt-sides .is-bad b { color: #9A3412; } .zt-then .st-answer { margin-top: 12px; }
    /* a hybrid class reads everything in two languages, and each screen still fits without scrolling */
    @media (min-width: 901px) {
    .zt.is-hybrid > .st-part:first-of-type { min-height: calc(var(--st-screen) - 122px); }
    .st.is-hybrid .zt-news .st-h { font-size: 23px; } .is-hybrid .zt-news img { width: 70px; height: 70px; } .is-hybrid .zt-sides { margin-bottom: 9px; } .st.is-hybrid .zt-sides p { padding: 9px 14px; font-size: 14.5px; line-height: 1.35; } .is-hybrid .zt-then .zg-real { padding: 9px 15px; } .st.is-hybrid .zt-then .zg-real p { font-size: 14.5px; line-height: 1.4; } .st.is-hybrid .zt-then .st-answer { margin-top: 9px; padding: 9px 15px; font-size: 15px; } .is-hybrid .zt-then .zg-buttons { margin-top: 10px; }
    .is-hybrid .zt-what { width: 100px; height: 100px; } .st.is-hybrid .zt-side .st-h { font-size: 20px; margin: 4px 0 10px; } .st.is-hybrid .zt-ask { padding: 10px 14px; font-size: 14.5px; line-height: 1.35; } .is-hybrid .zt-boss { width: 52px; height: 52px; }
    }
    @media (max-width: 900px) {
        .zg-cards .zt-card:last-child:nth-child(odd) { grid-column: 1 / -1; }
        .zt-desk { grid-template-columns: 1fr; gap: 12px; } .zt-side { display: grid; grid-template-columns: 74px minmax(0, 1fr); gap: 0 12px; align-items: center; text-align: left; } .zt-what { width: 74px; height: 74px; grid-row: span 2; } .st .zt-side .st-h { font-size: 20px; margin: 0 0 4px; } .st .zt-ask { margin: 0; padding: 9px 13px; font-size: 14px; } .zt-ask::after, .zt-boss { display: none; }
        .zt-goods { gap: 5px; } .zt-goods i { border-width: 3px; } .st .zt-legend { gap: 3px 12px; font-size: 14px; } .zt-slide { grid-template-columns: minmax(0, 1fr) auto; gap: 8px 14px; padding: 10px 14px; } .zt-slide label { grid-column: 1; grid-row: 1; font-size: 15px; } .zt-slide output { grid-column: 2; grid-row: 1; font-size: 25px; } .zt-slide .st-range { grid-column: 1 / -1; }
        .zt-people { grid-template-columns: 1fr 1fr; gap: 8px; } .zt-who { padding: 8px; gap: 7px; } .zt-who > img { width: 30px; height: 30px; } .zt-who small { min-height: 0; font-size: 13px; } .zt-who b { font-size: 17px; } .zt-who em { font-size: 13px; }
        .zt-wait { display: none; } .zt-news img { width: 58px; height: 58px; } .st .zt-news .st-h { font-size: 21px; }
    }
    @media (max-width: 480px) { .zt-sides { grid-template-columns: 1fr; } }
</style>
<script>
    window.ztTariff = function (cfg) {
        return {
            cfg, screen: 'pick', one: null, at: 0, choice: null, found: cfg.found,
            get row() { return this.one?.rows[this.at]; },
            start(key) { this.one = cfg.cases.find(one => one.key === key); this.at = 0; this.choice = null; this.screen = 'try'; },
            // of the twenty: first the ones from abroad, then the ones made here, last the ones nobody buys any more
            whose(n) { const [here, abroad] = this.row.shown; return n <= abroad ? 'abroad' : n <= abroad + here ? 'here' : 'gone'; },
            show(who) { return who.money ? zgZeds(this.row[who.what]) : zgNumber(this.row[who.what]); },
            moved(who) { return this.row[who.what] - this.one.rows[0][who.what]; },
            change(who) { const by = this.moved(who); return by && this.one.rows[0][who.what] ? (by > 0 ? '▲ ' : '▼ ') + (who.money ? zgZeds(Math.abs(by)) : zgNumber(Math.abs(by))) : ''; },
            feels(who) { const by = this.moved(who) * who.better; return by > 0 ? 'wins' : by < 0 ? 'loses' : 'same'; },
            news() { return this.row.t >= this.one.since ? this.one.some : this.one.none; },
            fill(text) { return text.replace(/#(en:)?(\w+)/g, (mark, en, key) => { const said = this.row.say[key]; return said === undefined ? mark : (en ? zvEn : zvOwn)(said); }); },
            choose(choice) {
                this.choice = choice;
                if (!this.found.includes(this.one.key)) this.found.push(this.one.key);
                zgPiece(this.one.key);
            },
        };
    };
</script>
@endsection
