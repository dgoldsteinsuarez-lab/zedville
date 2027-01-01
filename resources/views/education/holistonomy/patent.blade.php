@extends('layouts.profile')

@section('title', __('learning.names.game-patent'))
@section('no_page_back', '1')

{{-- The patent (Student\HolistonomyController, App\Support\Patents): one medicine and three decisions - whoever
     invents it, whoever governs a country that can't pay for it and whoever writes the rule. On the left what is
     decided and what comes of it, its good side and its bad side; on the right, always, twenty people and which of
     them get the medicine. A decision taken is a piece of the activity, and its lesson stays on its card. --}}
@section('content')
@include('partials.story')
@php
    $t = fn ($key, $with = []) => __('game_patent.' . $key, $with);
    $hybrid = \App\Support\Hybrid::on();
    $faces = ['👩', '👦', '👴', '🧕', '👧', '👨', '👵', '👶', '👨‍🦱', '👩‍🦰', '🧒', '🧔', '👳', '👩‍🦳', '👱‍♀️', '👨‍🦰', '🧓', '👩‍🦱', '🧑', '👱'];
    $words = ['price' => \App\Support\Hybrid::forScript('game_patent.price_set'), 'years' => \App\Support\Hybrid::forScript('game_patent.years_set')];
    $source = \App\Support\Patents::COST_SOURCE;
@endphp
<div class="st zp{{ $hybrid ? ' is-hybrid' : '' }}" x-data="zpPatent(@js(['acts' => $acts, 'words' => $words, 'spent' => \App\Support\Patents::SPENT, 'most' => \App\Support\Patents::MOST, 'found' => $state->pieces]))">
    @include('education.holistonomy._shell')
    <section class="st-part">
        {{-- the three decisions --}}
        <div x-show="!act" class="st-center">
            <h2 class="st-h">{{ $t('pick') }}</h2>
            <p class="st-p" x-text="found.length > 2 ? @js($t('table')) : @js($t('pick_sub'))">{{ $t('pick_sub') }}</p>
            <div class="zg-cards zp-cards" style="--n: 3">
                @foreach ($acts as $key => $one)
                    <button type="button" class="zg-card" :class="{ 'is-found': found.includes('{{ $key }}') }" @click="start('{{ $key }}')">
                        <img src="{{ $one['icon'] }}" alt=""><b>{{ $one['name'] }}</b>
                        <span x-text="found.includes('{{ $key }}') ? @js($one['lesson']) : @js($one['line'])" :class="{ 'zp-learnt': found.includes('{{ $key }}') }">{{ $one['line'] }}</span>
                    </button>
                @endforeach
            </div>
        </div>

        <template x-if="act"><div class="zp-desk">
            <div class="zp-side">
                <div class="zp-title"><img class="zg-news" :src="(out && choice ? choice : act).icon" alt=""><h2 class="st-h" x-text="out ? out.title : act.name"></h2></div>

                {{-- what there is to decide --}}
                <template x-if="!out"><div>
                    <p class="st-p" x-text="act.story"></p>
                    <ul class="zp-facts" x-show="act.facts.length && !choice"><template x-for="fact in act.facts" :key="fact.text"><li><img :src="fact.icon" alt=""><span x-text="fact.text"></span></li></template></ul>
                    <div class="zg-picks zg-picks--list" x-show="act.choices && !choice">
                        <template x-for="one in act.choices || []" :key="one.key">
                            <button type="button" class="zg-pick zp-pick" :class="{ 'is-seen': seen.includes(act.key + one.key) }" @click="choose(one)"><img :src="one.icon" alt=""><span><b x-text="one.name"></b><small x-show="one.sub" x-text="one.sub"></small></span></button>
                        </template>
                    </div>
                    {{-- the price, or the years --}}
                    <template x-if="choice?.key === 'patent'"><div class="zp-slide">
                        <p>{{ $t('price_ask') }}</p>
                        <div><label for="zp-price">{{ $t('price') }}</label><output x-text="row.say"></output></div>
                        <input id="zp-price" class="st-range" type="range" min="0" :max="act.prices.length - 1" step="1" x-model.number="at" :aria-valuetext="row.say">
                        <button type="button" class="st-btn" @click="settle()" x-text="zvSay(cfg.words.price, { price: row.say })"></button>
                    </div></template>
                    <template x-if="act.rows"><div class="zp-slide">
                        <div><label for="zp-years">{{ $t('years_ask') }}</label><output x-text="row.say"></output></div>
                        <input id="zp-years" class="st-range" type="range" min="0" :max="act.rows.length - 1" step="1" x-model.number="at" :aria-valuetext="row.say">
                        <button type="button" class="st-btn" @click="settle()" x-text="zvSay(cfg.words.years, { years: row.say })"></button>
                    </div></template>
                </div></template>

                {{-- what comes of it --}}
                <template x-if="out"><div aria-live="polite">
                    <div class="zp-sides">
                        <p class="is-good"><b>{{ $t('good') }}</b><span x-text="out.good"></span></p>
                        <p class="is-bad"><b>{{ $t('bad') }}</b><span x-text="out.bad"></span></p>
                    </div>
                    <div class="zg-real"><b>{{ __('learning.really') }}</b><p x-text="out.real"></p><template x-for="source in out.sources" :key="source[1]"><a :href="source[1]" target="_blank" rel="noopener" x-text="@js(__('learning.source') . colon() . ' ') + source[0]"></a></template></div>
                    <p class="st-answer" x-text="act.lesson"></p>
                    <div class="zg-buttons">
                        <button type="button" class="st-btn st-btn--soft" @click="again()">{{ $t('again') }}</button>
                        <button type="button" class="st-btn" @click="act = null">{{ $t('other') }}</button>
                        <a class="st-btn st-btn--soft" href="{{ route('holistonomy.index') }}">{{ __('learning.back') }}</a>
                    </div>
                </div></template>
            </div>

            {{-- twenty people, and the money --}}
            <div class="zp-scene">
                <template x-if="act.rows"><div class="zp-pills">
                    <p class="zp-label">{{ $t('medicines') }} <b x-text="row.n"></b></p>
                    <div aria-hidden="true"><template x-for="n in 14" :key="n"><i :class="{ 'is-on': n <= row.n }"><img src="{{ \App\Support\Icon::url('💊') }}" alt=""></i></template></div>
                    <p class="zp-label">{{ $t('who') }} <b x-text="row.has + ' / 20'"></b></p>
                </div></template>
                <div class="zp-people" :class="{ 'is-waiting': has === null }" aria-hidden="true">
                    @foreach ($faces as $n => $face)
                        <i :class="has === null ? '' : {{ $n }} < has ? 'is-has' : 'is-out'"><img src="{{ \App\Support\Icon::url($face) ?? \App\Support\Icon::url('🧑') }}" alt=""></i>
                    @endforeach
                </div>
                <p class="zp-legend" x-show="!act.rows"><span class="is-has">{{ $t('has') }} <b x-text="has === null ? '–' : has"></b></span><span class="is-out">{{ $t('without') }} <b x-text="has === null ? '–' : 20 - has"></b></span></p>
                <template x-if="act.key === 'inventor'"><div class="zp-money">
                    <p class="zp-label">{{ $t('back') }} <b x-text="view?.say_back ?? @js(\App\Support\Patents::millions(0))"></b></p>
                    <div class="zp-bar"><i :class="{ 'is-short': (view?.back ?? 0) < cfg.spent }" :style="`width:${(view?.back ?? 0) / cfg.most * 100}%`"></i><s :style="`left:${cfg.spent / cfg.most * 100}%`"></s></div>
                    <p class="zp-mark" :style="`left:${cfg.spent / cfg.most * 100}%`">{{ $t('spent', ['amount' => \App\Support\Patents::millions(\App\Support\Patents::SPENT)]) }}</p>
                </div></template>
                <template x-if="act.key === 'country'"><div class="zp-two">
                    <p><small>{{ $t('costs') }}</small><b x-text="view?.costs ?? @js(\App\Support\Money::short(10000))"></b></p>
                    <p><small>{{ $t('gets') }}</small><b x-text="view?.gets ?? '–'"></b></p>
                </div></template>
                <template x-if="act.rows"><div class="zp-money is-cured">
                    <p class="zp-label">{{ $t('cured') }}</p>
                    <div class="zp-bar"><i :style="`width:${row.cured}%`"></i></div>
                </div></template>
                @unless ($hybrid)<p class="st-note"><span x-text="act.note"></span> <a x-show="act.key === 'inventor'" href="{{ $source[1] }}" target="_blank" rel="noopener">{{ __('learning.source') }}{{ colon() }} {{ $source[0] }}</a></p>@endunless
            </div>
        </div></template>
    </section>
</div>
<style>
    .zp .st-center > .st-h { max-width: none; } .zp-cards { max-width: 940px; margin-left: auto; margin-right: auto; } .zp-cards .zg-card > img { width: 124px; height: 124px; } .zp-cards .zg-card > b { font-size: 20px; } .zp-cards .zg-card > span { font-size: 16px; } .zp-cards .zp-learnt { font-weight: 700; color: #016950; }
    .zp-desk { display: grid; grid-template-columns: minmax(0, 500px) minmax(0, 1fr); gap: 30px; align-items: center; width: 100%; }
    .zp-title { display: flex; align-items: center; gap: 14px; margin-bottom: 8px; } .zp-title img { width: 64px; height: 64px; object-fit: contain; flex: none; } .st .zp-title .st-h { margin: 0; font-size: 25px; line-height: 1.15; }
    .st .zp-side .st-p { margin: 0 0 12px; font-size: 17px; line-height: 1.42; }
    .zp-facts { display: grid; gap: 4px; margin: 0 0 11px; padding: 9px 16px; list-style: none; border-radius: 20px; background: #F1F6F4; } .zp-facts li { display: flex; align-items: center; gap: 11px; font: 700 16px/1.3 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zp-facts img { width: 26px; height: 26px; object-fit: contain; flex: none; }
    .zp .zg-picks { gap: 7px; } .zp-pick { flex-direction: row; gap: 13px; min-height: 52px; padding: 3px 14px; text-align: left; } .zp-pick > img { width: 38px; height: 38px; object-fit: contain; flex: none; } .zp-pick > span { display: block; flex: 1; min-width: 0; } .zp-pick b { display: block; font: inherit; } .zp-pick small { display: block; margin-top: 1px; font: 400 14px/1.3 "Open Sans", sans-serif; color: #44564F; } .zp-pick.is-seen::after { content: "✓"; color: #016950; font-size: 18px; }
    .zp-slide { padding: 16px 20px; border-radius: 26px; background: #F1F6F4; } .st .zp-slide > p { margin: 0 0 10px; font: 700 17px/1.35 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zp-slide > div { display: flex; justify-content: space-between; align-items: baseline; gap: 12px; } .zp-slide label { font: 700 17px/1.2 "Manrope", "Open Sans", sans-serif; color: #33443E; } .zp-slide output { font: 800 34px/1 "Manrope", "Open Sans", sans-serif; letter-spacing: -.02em; color: #0F2A22; white-space: nowrap; } .zp-slide .st-range { width: 100%; margin: 14px 0 16px; }
    .zp-sides { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 10px; } .st .zp-sides p { margin: 0; padding: 11px 15px; border-radius: 18px; background: #E9F9F2; font-size: 15px; line-height: 1.4; color: #0F2A22; } .st .zp-sides p.is-bad { background: #FFF0E9; } .zp-sides b { display: block; font: 800 15px/1.3 "Manrope", "Open Sans", sans-serif; color: #016950; } .zp-sides .is-bad b { color: #9A3412; }
    .zp-side .zg-real { padding: 11px 16px; } .st .zp-side .zg-real p { font-size: 15px; line-height: 1.42; } .zp-side .st-answer { margin: 9px 0 0; padding: 10px 16px; font-size: 16px; line-height: 1.35; } .zp-side .zg-buttons { margin-top: 10px; } .zp-side .zg-buttons .st-btn { padding: 9px 20px; font-size: 16px; }
    .zp-scene { display: grid; gap: 14px; min-width: 0; padding: 24px 28px 18px; border-radius: 34px; background: linear-gradient(170deg, #E6F4FD, #F2FBF6); }
    .zp-people { display: grid; grid-template-columns: repeat(10, minmax(0, 1fr)); gap: 9px; } .zp-people i { position: relative; display: grid; place-items: center; aspect-ratio: 1; border: 3px solid #C9D8D2; border-radius: 99px; background: #fff; transition: border-color .35s, background .35s, opacity .35s, transform .35s; } .zp-people img { width: 74%; height: 74%; object-fit: contain; transition: filter .35s; }
    .zp-people .is-has { border-color: #00A47D; background: #E2F7F0; } .zp-people .is-has::after { content: "✓"; position: absolute; right: -5px; bottom: -4px; display: grid; place-items: center; width: 19px; height: 19px; border-radius: 99px; background: #016950; color: #fff; font: 800 12px/1 "Manrope", "Open Sans", sans-serif; } .zp-people .is-out { border-style: dashed; border-color: #A9B9B2; background: #F4F7F6; opacity: .6; transform: scale(.9); } .zp-people .is-out img { filter: grayscale(1); }
    .st .zp-legend { display: flex; flex-wrap: wrap; justify-content: center; gap: 4px 24px; margin: 0; font-size: 16px; color: #33443E; } .zp-legend > span::before { content: ""; display: inline-block; width: 13px; height: 13px; margin-right: 7px; border-radius: 99px; background: #00A47D; vertical-align: -1px; } .zp-legend .is-out::before { box-sizing: border-box; border: 2px dashed #7D918A; background: none; } .zp-legend b { color: #0F2A22; }
    .st .zp-label { margin: 0 0 5px; font: 700 16px/1.3 "Manrope", "Open Sans", sans-serif; color: #33443E; } .zp-label b { font-size: 20px; font-weight: 800; color: #0F2A22; }
    .zp-money { position: relative; padding-bottom: 24px; } .zp-money.is-cured { padding: 0; } .zp-bar { position: relative; height: 26px; border-radius: 99px; background: #fff; box-shadow: inset 0 0 0 2px #DCE8E4; } .zp-bar i { display: block; height: 100%; min-width: 0; border-radius: 99px; background: #00A47D; transition: width .4s, background .3s; } .zp-bar i.is-short { background: #E08A2E; } .zp-bar s { position: absolute; top: -5px; bottom: -7px; width: 3px; margin-left: -1px; border-radius: 9px; background: #0F2A22; } .st .zp-mark { position: absolute; bottom: 0; margin: 0; transform: translateX(-50%); font: 700 14px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; white-space: nowrap; }
    .zp-two { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; } .st .zp-two p { margin: 0; padding: 12px 18px; border-radius: 20px; background: #fff; text-align: center; } .zp-two small { display: block; font-size: 15px; line-height: 1.3; color: #33443E; } .zp-two b { font: 800 26px/1.2 "Manrope", "Open Sans", sans-serif; letter-spacing: -.02em; color: #0F2A22; }
    .zp-pills > div { display: grid; grid-template-columns: repeat(14, minmax(0, 1fr)); gap: 7px; margin-bottom: 14px; } .zp-pills i { display: grid; place-items: center; aspect-ratio: 1; border-radius: 12px; border: 2px dashed #B9C9C3; transition: .3s; } .zp-pills i img { width: 78%; opacity: 0; transform: scale(.4); transition: .3s; } .zp-pills i.is-on { border: 2px solid #00A47D; background: #fff; } .zp-pills i.is-on img { opacity: 1; transform: none; } .st .zp-pills .zp-label:last-child { margin-bottom: 0; }
    .zp-scene .st-note { margin: 0; font-size: 13px; line-height: 1.4; } .zp-scene .st-note a { color: inherit; text-decoration: underline; }
    .is-hybrid .zp-money:not(.is-cured) { padding-bottom: 40px; } .is-hybrid .zp-mark .zv-hy-e { display: block; margin: 0; text-align: center; }
    .st.is-hybrid .zp-title .st-h { font-size: 21px; } .is-hybrid .zp-title img { width: 50px; height: 50px; } .st.is-hybrid .zp-side .st-p { font-size: 15.5px; margin-bottom: 8px; } .is-hybrid .zp-facts { padding: 7px 14px; margin-bottom: 8px; } .is-hybrid .zp-facts li { font-size: 15px; } .is-hybrid .zp-pick { min-height: 48px; padding: 3px 12px; font-size: 15px; } .is-hybrid .zp-pick > img { width: 34px; height: 34px; } .zp.is-hybrid .zg-picks { gap: 6px; } .st.is-hybrid .zp-sides p { font-size: 14.5px; padding: 9px 13px; } .st.is-hybrid .zp-side .zg-real p { font-size: 14.5px; } .is-hybrid .zp-side .st-answer { margin-top: 8px; font-size: 15px; } .is-hybrid .zp-side .zg-buttons { margin-top: 9px; }
    @media (max-width: 900px) {
        .zp-desk, .is-hybrid .zp-desk { grid-template-columns: 1fr; gap: 14px; } .zp-title img { width: 46px; height: 46px; } .st .zp-title .st-h, .st.is-hybrid .zp-title .st-h { font-size: 20px; } .st .zp-side .st-p { font-size: 15px; margin-bottom: 9px; } .zp-facts { gap: 3px; padding: 8px 12px; } .zp-facts li { font-size: 14px; } .zp-facts img { width: 22px; height: 22px; } .zp-pick { padding: 7px 11px; } .zp-pick > img { width: 34px; height: 34px; } .zp-slide { padding: 12px 14px; } .zp-slide output { font-size: 27px; } .st .zp-slide > p { font-size: 15px; } .zp-slide .st-range { margin: 9px 0 11px; }
        .zp-scene { gap: 10px; padding: 14px; border-radius: 24px; } .zp-people { gap: 5px; } .zp-people i { border-width: 2px; } .zp-people .is-has::after { width: 14px; height: 14px; right: -3px; bottom: -3px; font-size: 12px; } .st .zp-legend { font-size: 14px; } .zp-pills > div { gap: 3px; } .zp-pills i { border-radius: 7px; } .st .zp-label { font-size: 14px; } .zp-label b { font-size: 17px; } .zp-two b { font-size: 21px; } .zp-two small { font-size: 13px; } .st .zp-two p { padding: 8px; } .zp-cards .zg-card { grid-column: 1 / -1; display: grid; grid-template-columns: 78px minmax(0, 1fr); gap: 2px 12px; text-align: left; } .zp-cards .zg-card > img { width: 78px; height: 78px; grid-row: span 2; } .zp-cards .zg-card > b { align-self: end; } .zp-cards .zg-card.is-found { padding-right: 46px; } .st .zp-mark { left: 0 !important; transform: none; font-size: 13px; }
        .zp-desk:has(.zp-slide) .zp-scene { order: -1; }
    }
    @media (max-width: 480px) { .zp-sides { grid-template-columns: 1fr; } }
</style>
<script>
    window.zpPatent = function (cfg) {
        return {
            cfg, act: null, choice: null, at: 0, out: null, seen: [], found: cfg.found,
            start(key) { this.act = cfg.acts[key]; this.choice = null; this.out = null; this.at = 0; if (innerWidth < 900) scrollTo({ top: 0 }); },
            /** The step of the slider: a price or a number of years. */
            get row() { return this.act?.rows?.[this.at] ?? this.act?.prices?.[this.at] ?? this.act?.prices?.[0] ?? { say: '', out: {}, n: 0, has: 0, cured: 0 }; },
            /** What the picture shows: the price's or the answer's. Nothing yet while the student is reading. */
            get view() { return this.act?.rows || this.choice?.key === 'patent' ? this.row : this.choice; },
            get has() { return this.view ? this.view.has : null; },
            choose(one) { this.choice = one; if (one.out) this.finish(one.out); },
            settle() { this.finish(this.row.out); },
            finish(out) {
                const act = this.act.key;
                this.out = out;
                if (this.choice) this.seen.push(act + this.choice.key);
                if (!this.found.includes(act)) this.found.push(act);
                zgPiece(act);
                if (innerWidth < 900) this.$nextTick(() => scrollTo({ top: 0, behavior: 'smooth' }));
            },
            again() { this.out = null; this.choice = null; },
        };
    };
</script>
@endsection
