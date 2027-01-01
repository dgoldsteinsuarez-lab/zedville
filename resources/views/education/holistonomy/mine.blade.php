@extends('layouts.profile')

@section('title', __('learning.names.game-mine'))
@section('no_page_back', '1')

{{-- From the mine to the brand (Student\HolistonomyController, App\Support\Mine): fifty years of a poor country that
     has copper, one decision every five. On the left what there is to decide and what comes of it; on the right,
     always, the ladder - the same kilo of copper, worth more on every step - with where the country stands, its
     money, what its people can do and its electricity. Whatever a decision needs and the country lacks says so on
     its button. Playing it to the end, on whatever step, is the activity. --}}
@section('content')
@include('partials.story')
@php
    $t = fn ($key, $with = []) => __('game_mine.' . $key, $with);
    $hybrid = \App\Support\Hybrid::on();
    $words = ['year' => \App\Support\Hybrid::forScript('game_mine.year'), 'a_year' => \App\Support\Hybrid::forScript('game_mine.a_year'), 'summary' => \App\Support\Hybrid::forScript('game_mine.summary'),
        'm' => $t('money'), 's' => $t('skills'), 'p' => $t('power')];
    $icons = ['m' => \App\Support\Icon::url('🪙'), 's' => \App\Support\Icon::url('🎓'), 'p' => \App\Support\Icon::url('⚡')];
@endphp
<div class="st zm{{ $hybrid ? ' is-hybrid' : '' }}" x-data="zmMine(@js($game + ['words' => $words, 'icons' => $icons, 'earns' => array_column($rungs, 'earns')]))">
    @include('education.holistonomy._shell')
    <section class="st-part"><div class="zm-desk">
        <div class="zm-side" aria-live="polite">
            {{-- before the first decision --}}
            <div x-show="screen === 'start'">
                <h2 class="st-h zm-big">{{ $t('start') }}</h2>
                <p class="st-p">{{ $t('start_sub') }}</p>
                <button type="button" class="st-btn" @click="begin()">{{ __('learning.begin') }}</button>
            </div>

            {{-- a decision, and what comes of it --}}
            <template x-if="screen === 'play'"><div>
                <div class="zm-title"><img class="zg-news" :src="(out ? out.icon : event.icon)" alt="" :key="turn + (out ? 'b' : 'a')"><span><small x-text="year()"></small><h2 class="st-h" x-text="out ? out.name : event.title"></h2></span></div>
                <template x-if="!out"><div>
                    <p class="st-p" x-text="event.story"></p>
                    <div class="zg-picks zg-picks--list">
                        <template x-for="one in event.choices" :key="one.key">
                            <button type="button" class="zg-pick zm-pick" :class="{ 'is-on': picked.includes(one.key), 'is-shut': lacks(one).length }" :disabled="lacks(one).length > 0" :aria-pressed="event.two ? picked.includes(one.key) : null" @click="choose(one)">
                                <img :src="one.icon" alt=""><b x-text="one.name"></b>
                                <template x-if="Object.keys(one.need).length"><span class="zm-need"><small>{{ $t('need') }}</small><template x-for="(n, what) in one.need" :key="what"><i :class="{ 'is-short': has[what] < n }"><img :src="cfg.icons[what]" :alt="cfg.words[what]"><span x-text="what === 'p' ? '' : n"></span></i></template></span></template>
                            </button>
                        </template>
                    </div>
                    <button type="button" class="st-btn zm-spend" x-show="event.two" :disabled="picked.length !== 2" @click="spend()"><span x-text="picked.length === 2 ? @js($t('spend')) : @js($t('two'))"></span></button>
                </div></template>
                <template x-if="out"><div>
                    <p class="zm-changes"><template x-for="[what, n] in out.changes" :key="what"><span :class="{ 'is-less': n < 0, 'is-up': what === 'step' }"><template x-if="what !== 'step'"><img :src="cfg.icons[what]" :alt="cfg.words[what]"></template><span x-text="what === 'step' ? '⬆ ' + @js($t('up')) : what === 'p' ? '✓' : (n > 0 ? '+' : '−') + Math.abs(n)"></span></span></template></p>
                    <template x-if="out.two"><div class="zm-both"><template x-for="one in out.two" :key="one.key"><p><img :src="one.icon" alt=""><span><b x-text="one.name"></b><span x-text="one.good"></span></span></p></template></div></template>
                    <template x-if="!out.two"><div class="zm-sides">
                        <p class="is-good"><b>{{ $t('good') }}</b><span x-text="out.good"></span></p>
                        <p class="is-bad"><b>{{ $t('bad') }}</b><span x-text="out.bad"></span></p>
                    </div></template>
                    <div class="zg-real"><b>{{ __('learning.really') }}</b><p x-text="out.real"></p><template x-for="source in out.sources" :key="source[1]"><a :href="source[1]" target="_blank" rel="noopener" x-text="@js(__('learning.source') . colon() . ' ') + source[0]"></a></template></div>
                    <div class="zg-buttons"><button type="button" class="st-btn" @click="next()" x-text="last() ? @js($t('last')) : @js($t('later'))"></button></div>
                </div></template>
            </div></template>

            {{-- how it ended --}}
            <template x-if="screen === 'end'"><div>
                <div class="zm-title"><img class="zg-news" src="{{ \App\Support\Icon::url('🏆') }}" x-show="has.step === 5" alt=""><h2 class="st-h" x-text="cfg.ends[has.step]"></h2></div>
                <p class="st-p" x-text="zvSay(cfg.words.summary, { years: turn * 5, from: cfg.earns[0], to: cfg.earns[has.step] })"></p>
                <p class="zm-held" x-text="cfg.held[held()]"></p>
                <div class="zg-real"><b>{{ __('learning.really') }}</b><p>{{ $t('real.end') }}</p>@foreach (\App\Support\Mine::endSources() as $source)<a href="{{ $source[1] }}" target="_blank" rel="noopener">{{ __('learning.source') }}{{ colon() }} {{ $source[0] }}</a>@endforeach</div>
                <p class="st-answer">{{ $t('lesson') }}</p>
                <div class="zg-buttons">
                    <button type="button" class="st-btn" @click="begin()">{{ __('learning.again') }}</button>
                    <a class="st-btn st-btn--soft" href="{{ route('holistonomy.index') }}">{{ __('learning.back') }}</a>
                </div>
            </div></template>
        </div>

        {{-- the ladder and what the country has --}}
        <div class="zm-scene" :class="`is-${screen}`">
            <p class="zm-kilo">{{ $t('kilo') }}</p>
            <ol class="zm-stairs">
                @foreach ($rungs as $i => $rung)
                    <li style="--i: {{ $i }}" :class="{ 'is-on': screen === 'start' || {{ $i }} <= has.step, 'is-here': screen !== 'start' && {{ $i }} === has.step }" :aria-current="screen !== 'start' && {{ $i }} === has.step ? 'step' : null">
                        <span class="zm-flag" aria-hidden="true"><img src="{{ \App\Support\Icon::url('🚩') }}" alt=""></span>
                        <img src="{{ $rung->icon }}" alt="">
                        <b>{{ $rung->worth }}</b>
                        <small>{{ $rung->name }}</small>
                    </li>
                @endforeach
            </ol>
            <div class="zm-has" x-show="screen === 'play'">
                <template x-for="what in ['m', 's']" :key="what">
                    <p><b x-text="cfg.words[what]"></b><span class="zm-dots"><template x-for="n in cfg.most" :key="n"><i :class="{ 'is-on': n <= has[what] }"><img :src="cfg.icons[what]" alt=""></i></template></span><em class="sr-only" x-text="has[what]"></em>
                        <s x-show="what === 'm' && sold > 0 && !out" x-text="`+${sold}`" title="{{ strip_tags($t('sales')) }}"></s></p>
                </template>
                <p><b x-text="cfg.words.p"></b><span class="zm-dots"><i :class="{ 'is-on': has.p }"><img :src="cfg.icons.p" alt=""></i></span><span class="zm-earns">{{ $t('earns') }} <b x-text="zvSay(cfg.words.a_year, { amount: cfg.earns[has.step] })"></b></span></p>
            </div>
            @unless ($hybrid)<p class="st-note" x-show="screen !== 'play'">{{ $t('note') }}</p>@endunless
        </div>
    </div></section>
</div>
<style>
    .zm-desk { display: grid; grid-template-columns: minmax(0, 500px) minmax(0, 1fr); gap: 30px; align-items: center; width: 100%; }
    .st .zm-big { margin: 0 0 14px; font-size: 38px; line-height: 1.12; } .st .zm-side .st-p { margin: 0 0 14px; font-size: 18px; line-height: 1.42; }
    .zm-title { display: flex; align-items: center; gap: 14px; margin-bottom: 7px; } .zm-title img { width: 62px; height: 62px; object-fit: contain; flex: none; } .zm-title small { display: block; font: 800 14px/1.3 "Manrope", "Open Sans", sans-serif; color: #016950; } .st .zm-title .st-h { margin: 0; font-size: 25px; line-height: 1.15; }
    .zm .zg-picks { gap: 8px; } .zm-pick { flex-direction: row; gap: 13px; min-height: 60px; padding: 5px 14px; text-align: left; } .zm-pick > img { width: 38px; height: 38px; object-fit: contain; flex: none; } .zm-pick > b { flex: 1; min-width: 0; font: inherit; } .zg-pick.zm-pick.is-shut:disabled { opacity: 1; background: #F4F6F5; color: #56675F; } .zm-pick.is-shut > img { filter: grayscale(1); opacity: .55; }
    .zm-pick .zm-need { flex: none; display: flex; flex-wrap: nowrap; align-items: center; gap: 5px; } .zm-need small { font: 700 13px/1.2 "Open Sans", sans-serif; color: #44564F; } .zm-pick .zm-need i { display: inline-flex; align-items: center; gap: 4px; padding: 3px 8px; border-radius: 99px; background: #DDF6EC; font: 800 15px/1.2 "Manrope", "Open Sans", sans-serif; color: #016950; } .zm-need i img { width: 19px; height: 19px; object-fit: contain; } .zm-need i > span:empty { display: none; } .zm-pick .zm-need i.is-short { background: #FFE6DC; color: #9A3412; }
    .zm-spend { margin-top: 12px; } .zm-spend:disabled { background: #DCE8E4; color: #44564F; box-shadow: none; cursor: default; }
    .st .zm-changes { display: flex; flex-wrap: wrap; gap: 8px; margin: 0 0 10px; } .zm-changes > span { display: inline-flex; align-items: center; gap: 6px; padding: 5px 13px; border-radius: 99px; background: #DDF6EC; font: 800 17px/1.2 "Manrope", "Open Sans", sans-serif; color: #016950; animation: zg-news .5s cubic-bezier(.3, 1.7, .5, 1) backwards; } .zm-changes > .is-less { background: #FFE6DC; color: #9A3412; } .zm-changes > .is-up { background: #0F2A22; color: #fff; } .zm-changes img { width: 22px; height: 22px; object-fit: contain; }
    .zm-sides { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 10px; } .st .zm-sides p { margin: 0; padding: 11px 15px; border-radius: 18px; background: #E9F9F2; font-size: 15.5px; line-height: 1.4; color: #0F2A22; } .st .zm-sides p.is-bad { background: #FFF0E9; } .zm-sides b { display: block; font: 800 15px/1.3 "Manrope", "Open Sans", sans-serif; color: #016950; } .zm-sides .is-bad b { color: #9A3412; }
    .zm-both { display: grid; gap: 7px; margin-bottom: 9px; } .st .zm-both p { display: flex; align-items: center; gap: 13px; margin: 0; padding: 7px 14px; border-radius: 18px; background: #F1F6F4; font-size: 15px; line-height: 1.35; color: #0F2A22; } .zm-both img { width: 36px; height: 36px; object-fit: contain; flex: none; } .zm-both b { display: block; font: 800 16px/1.3 "Manrope", "Open Sans", sans-serif; }
    .zm-side .zg-real { padding: 11px 16px; } .st .zm-side .zg-real p { font-size: 15px; line-height: 1.42; } .zm-side .zg-buttons { margin-top: 10px; } .st .zm-held { margin: 0 0 8px; padding: 9px 16px; border-radius: 18px; background: #F1F6F4; font: 700 16px/1.4 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zm-side .st-answer { margin: 8px 0 0; padding: 10px 16px; font-size: 16px; line-height: 1.35; }
    .zm-scene { display: grid; gap: 12px; min-width: 0; padding: 18px 24px 16px; border-radius: 34px; background: linear-gradient(175deg, #DDF1FF, #F4FBF7 80%); } .st .zm-kilo { margin: 0; font: 700 16px/1.3 "Manrope", "Open Sans", sans-serif; color: #33443E; }
    .zm-stairs { display: grid; grid-template-columns: repeat(6, minmax(0, 1fr)); gap: 6px; align-items: end; margin: 0; padding: 0; list-style: none; } .zm-stairs li { position: relative; display: flex; flex-direction: column; align-items: center; min-width: 0; }
    .zm-stairs li > img { width: 66px; height: 66px; margin-bottom: 4px; object-fit: contain; filter: grayscale(1); opacity: .42; transition: filter .5s, opacity .5s, transform .5s cubic-bezier(.3, 1.7, .5, 1); } .zm-stairs .is-on > img { filter: none; opacity: 1; } .zm-stairs .is-here > img { transform: scale(1.12); transform-origin: 50% 100%; }
    .zm-stairs b { display: grid; place-items: start center; width: 100%; height: calc(36px + var(--i) * 25px); padding-top: 8px; border-radius: 14px 14px 4px 4px; background: #D3E0DB; font: 800 18px/1.1 "Manrope", "Open Sans", sans-serif; letter-spacing: -.02em; color: #3C4E47; white-space: nowrap; transition: background .5s, color .5s; } .zm-stairs .is-on b { background: linear-gradient(#0B8F6E, #016950); color: #fff; }
    .zm-stairs small { margin-top: 5px; font: 700 14px/1.2 "Manrope", "Open Sans", sans-serif; letter-spacing: -.01em; color: #33443E; white-space: nowrap; } .zm-stairs .is-here small { color: #016950; }
    .zm-flag { position: absolute; left: 50%; top: -10px; z-index: 1; margin-left: 20px; opacity: 0; transform: translateY(14px) scale(.4); transition: .45s cubic-bezier(.3, 1.7, .5, 1); } .zm-flag img { width: 30px; height: 30px; } .is-here .zm-flag { opacity: 1; transform: none; }
    .zm-has { display: grid; gap: 6px; padding: 11px 16px; border-radius: 20px; background: #fff; } .st .zm-has p { display: flex; align-items: center; gap: 12px; margin: 0; font-size: 15px; line-height: 1.25; color: #33443E; } .zm-has p > b { flex: 0 0 122px; font: 800 15px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; }
    .zm-dots { display: inline-flex; gap: 4px; } .zm-dots i { display: grid; place-items: center; width: 28px; height: 28px; border-radius: 99px; border: 2px dashed #C3D2CC; transition: .35s; } .zm-dots img { width: 24px; height: 24px; object-fit: contain; opacity: 0; transform: scale(.3); transition: .35s cubic-bezier(.3, 1.7, .5, 1); } .zm-dots .is-on { border-color: transparent; } .zm-dots .is-on img { opacity: 1; transform: none; }
    .zm-has s { text-decoration: none; padding: 2px 10px; border-radius: 99px; background: #DDF6EC; font: 800 15px/1.3 "Manrope", "Open Sans", sans-serif; color: #016950; animation: zg-news .6s cubic-bezier(.3, 1.7, .5, 1); } .zm-earns { margin-left: auto; text-align: right; } .zm-earns b { font: 800 18px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; white-space: nowrap; }
    .zm-scene .st-note { margin: 0; font-size: 13px; line-height: 1.4; } .sr-only { position: absolute; width: 1px; height: 1px; overflow: hidden; clip-path: inset(50%); }
    .st.is-hybrid .zm-big { font-size: 28px; } .st.is-hybrid .zm-side .st-p { font-size: 16px; margin-bottom: 10px; } .st.is-hybrid .zm-title .st-h { font-size: 21px; } .is-hybrid .zm-title img { width: 50px; height: 50px; } .is-hybrid .zm-pick { min-height: 54px; font-size: 15.5px; } .st.is-hybrid .zm-sides p, .st.is-hybrid .zm-both p, .st.is-hybrid .zm-side .zg-real p { font-size: 14.5px; }
    @media (max-width: 900px) {
        .zm-desk { grid-template-columns: 1fr; gap: 12px; } .zm-scene { order: -1; gap: 8px; padding: 12px 12px 10px; border-radius: 24px; } .st .zm-kilo { font-size: 14px; }
        .zm-stairs { gap: 4px; } .zm-stairs li > img { width: 42px; height: 42px; } .zm-stairs b { height: calc(24px + var(--i) * 11px); padding-top: 5px; border-radius: 9px 9px 3px 3px; font-size: 13px; } .zm-stairs small { display: none; } .zm-scene.is-start .zm-stairs small { display: block; font-size: 12px; white-space: normal; text-align: center; overflow-wrap: anywhere; hyphens: auto; min-height: 29px; } .zm-flag { top: -7px; margin-left: 8px; } .zm-flag img { width: 21px; height: 21px; }
        .zm-has { gap: 4px; padding: 8px 10px; border-radius: 16px; } .st .zm-has p { gap: 8px; font-size: 13px; } .zm-has p > b { flex-basis: 92px; font-size: 13px; letter-spacing: -.01em; } .zm-dots { gap: 1px; } .zm-dots i { width: 19px; height: 19px; border-width: 1.5px; } .zm-dots img { width: 17px; height: 17px; } .zm-has s { margin-left: -4px; padding: 1px 6px; font-size: 13px; } .zm-earns b { font-size: 14px; }
        .st .zm-big { font-size: 25px; } .st .zm-side .st-p { font-size: 15.5px; margin-bottom: 10px; } .zm-title img { width: 46px; height: 46px; } .st .zm-title .st-h { font-size: 20px; } .zm-pick { min-height: 52px; padding: 5px 10px; font-size: 15px; } .zm-pick > img { width: 32px; height: 32px; } .zm-need small { display: none; }
    }
    @media (max-width: 480px) { .zm-sides { grid-template-columns: 1fr; } }
</style>
<script>
    window.zmMine = function (cfg) {
        const fresh = () => ({ m: 0, s: 0, p: 0, step: 0, gone: 0 }), top = cfg.climb.length;
        const fit = (n) => Math.max(0, Math.min(cfg.most, n));
        return {
            cfg, screen: 'start', turn: 0, has: fresh(), event: null, out: null, picked: [], sold: 0, held_: {},
            begin() { this.has = fresh(); this.turn = 0; this.sold = 0; this.held_ = { s: 0, m: 0, p: 0, chose: 0 }; this.screen = 'play'; this.open(); },
            year() { return zvSay(cfg.words.year, { n: this.turn * 5 }); },
            /** The decision of this turn: three have their own year, and the rest is the next step's, until the country climbs it. */
            open() {
                this.event = cfg.events[{ 0: 'mine', 1: 'first', 3: 'boom' }[this.turn] ?? cfg.climb[this.has.step]];
                this.out = null; this.picked = [];
                if (innerWidth < 900) scrollTo({ top: 0 });
            },
            /** What a choice needs and the country doesn't have. */
            lacks(one) { return Object.entries(one.need).filter(([what, n]) => this.has[what] < n).map(([what]) => what); },
            choose(one) {
                if (!this.event.two) return this.settle([one]);
                this.picked = this.picked.includes(one.key) ? this.picked.filter(key => key !== one.key) : [...this.picked, one.key].slice(-2);
            },
            spend() { this.settle(this.event.choices.filter(one => this.picked.includes(one.key))); },
            settle(chosen) {
                const before = { ...this.has }, does = {};
                chosen.forEach(one => Object.entries(one.does).forEach(([what, n]) => does[what] = (does[what] ?? 0) + n));
                if (!does.step) this.holds();
                this.has = { m: fit(before.m + (does.m ?? 0)), s: fit(before.s + (does.s ?? 0)), p: does.p || before.p ? 1 : 0, step: before.step + (does.step ?? 0), gone: does.sold || before.gone ? 1 : 0 };
                this.out = { ...chosen[0], two: chosen.length > 1 ? chosen : null, icon: chosen.length > 1 ? this.event.icon : chosen[0].icon, name: chosen.length > 1 ? this.event.title : chosen[0].name,
                    changes: ['step', 'm', 's', 'p'].map(what => [what, this.has[what] - before[what]]).filter(([, n]) => n) };
                this.sold = 0;
            },
            /** Why the country doesn't climb now: what the ways up lack, or that the student chose not to. */
            holds() {
                const up = this.event.choices.filter(one => one.does.step);
                if (!up.length) return;
                if (up.some(one => !this.lacks(one).length)) this.held_.chose++;
                else up.flatMap(one => this.lacks(one)).forEach(what => this.held_[what]++);
            },
            held() { const most = Math.max(...Object.values(this.held_)); return most ? ['s', 'p', 'm', 'chose'].find(why => this.held_[why] === most) : 'none'; },
            last() { return this.turn + 1 >= cfg.turns || this.has.step === top; },
            next() {
                const last = this.last();
                this.turn++;
                if (last) { this.screen = 'end'; zgPiece('end'); if (innerWidth < 900) scrollTo({ top: 0 }); return; }
                this.sold = this.has.gone && !this.has.step ? 0 : cfg.sales[this.has.step];
                this.has.m = fit(this.has.m + this.sold);
                this.open();
            },
        };
    };
</script>
@endsection
