@extends('layouts.profile')

@section('title', __('learning.names.game-share'))
@section('no_page_back', '1')

{{-- Behind a share (Student\HolistonomyController, App\Support\Shares): nine companies that buy from each other.
     News arrives and the student says whether three of them go up or down; then the news runs along the lines to
     all the others, and tapping one says why it moves. A piece of news taken to the end is a piece of the activity,
     and what it teaches stays on its card. --}}
@section('content')
@include('partials.story')
@php
    $t = fn ($key) => __('game_share.' . $key);
    $hybrid = \App\Support\Hybrid::on();
@endphp
<div class="st zs{{ $hybrid ? ' is-hybrid' : '' }}" x-data="zsShares(@js(['news' => $news, 'companies' => $companies, 'buys' => $buys, 'found' => $state->pieces, 'words' => ['yes' => [1 => $t('yes_up'), -1 => $t('yes_down')], 'no' => [1 => $t('no_up'), -1 => $t('no_down')], 'moves' => [1 => $t('up'), 0 => $t('same'), -1 => $t('down')]]]))">
    @include('education.holistonomy._shell')
    <section class="st-part">
        {{-- the news --}}
        <div x-show="screen === 'pick'" class="st-center">
            <h2 class="st-h">{{ $t('pick') }}</h2>
            <p class="st-p" x-text="found.length > 3 ? @js($t('table')) : @js($t('pick_sub'))">{{ $t('pick_sub') }}</p>
            <div class="zg-cards zs-cards" style="--n: 3">
                @foreach ($news as $one)
                    <button type="button" class="zg-card" :class="{ 'is-found': found.includes('{{ $one['key'] }}') }" @click="start('{{ $one['key'] }}')">
                        <img src="{{ $one['icon'] }}" alt=""><b>{{ $one['name'] }}</b>
                        <span x-text="found.includes('{{ $one['key'] }}') ? @js($one['lesson']) : @js($hybrid ? '' : $one['line'])" :class="{ 'zs-learnt': found.includes('{{ $one['key'] }}') }">{{ $hybrid ? '' : $one['line'] }}</span>
                    </button>
                @endforeach
            </div>
        </div>

        <template x-if="one"><div class="zs-desk" :class="{ 'is-all': all }">
            <div class="zs-side">
                <div class="zs-news" :key="one.key"><img class="zg-news" :src="one.icon" alt=""><span><small>{{ $t('news') }}</small><h2 class="st-h" x-text="one.name"></h2></span></div>

                {{-- three companies: up or down? --}}
                <template x-if="!all"><div>
                    <p class="st-p" x-text="one.line"></p>
                    <div class="zs-ask">
                        <div class="zs-who"><img :src="who.icon" alt=""><span><b x-text="who.name"></b><small x-show="one.notes[who.key]" x-text="one.notes[who.key]"></small><em>{{ $t('ask') }}</em></span><span class="zs-pips" aria-hidden="true"><template x-for="n in 3" :key="n"><i :class="{ 'is-on': n - 1 <= at }"></i></template></span></div>
                        <div class="zs-two">
                            <button type="button" class="is-up" :class="{ 'is-on': said === 1 }" :disabled="said !== null" @click="say(1)"><i aria-hidden="true">▲</i>{{ $t('up') }}</button>
                            <button type="button" class="is-down" :class="{ 'is-on': said === -1 }" :disabled="said !== null" @click="say(-1)"><i aria-hidden="true">▼</i>{{ $t('down') }}</button>
                        </div>
                        <div class="zs-verdict" aria-live="polite">
                            <template x-if="said !== null"><div>
                                <p :class="right ? 'is-right' : 'is-wrong'"><b x-text="(right ? '✓ ' : '') + cfg.words[right ? 'yes' : 'no'][way(who.key)]"></b> <span x-text="one.why[who.key]"></span></p>
                                <button type="button" class="st-btn" @click="next()" x-text="at < 2 ? @js(__('learning.next')) : @js($t('rest'))"></button>
                            </div></template>
                        </div>
                    </div>
                </div></template>

                {{-- all of them: why each one moves, what it teaches and the real case --}}
                <template x-if="all"><div>
                    <div class="zs-why" aria-live="polite">
                        <template x-if="!seen"><p class="zs-tap">{{ $t('tap') }}</p></template>
                        <template x-if="seen"><p><img :src="seen.icon" alt=""><span><b><span x-text="seen.name"></span> <i :class="`is-${tone(seen.key)}`" x-text="mark(seen.key)"></i></b><span x-text="one.why[seen.key]"></span></span></p></template>
                    </div>
                    <p class="st-answer" x-text="one.lesson"></p>
                    <div class="zg-real"><b>{{ __('learning.really') }}</b><p x-text="one.real"></p><template x-for="source in one.sources" :key="source[1]"><a :href="source[1]" target="_blank" rel="noopener" x-text="@js(__('learning.source') . colon() . ' ') + source[0]"></a></template></div>
                    <div class="zg-buttons"><button type="button" class="st-btn" @click="one = null; screen = 'pick'">{{ $t('other') }}</button><a class="st-btn st-btn--soft" href="{{ route('holistonomy.index') }}">{{ __('learning.back') }}</a></div>
                </div></template>
            </div>

            {{-- who buys from whom --}}
            <div class="zs-net" x-ref="net">
                <svg aria-hidden="true"><defs>@foreach (['tip' => ['#7F9A91', 16], 'hot' => ['#0F2A22', 20], 'tip-s' => ['#7F9A91', 10], 'hot-s' => ['#0F2A22', 11]] as $id => [$ink, $size])<marker id="zs-{{ $id }}" viewBox="0 0 10 10" refX="9" refY="5" markerUnits="userSpaceOnUse" markerWidth="{{ $size }}" markerHeight="{{ $size }}" orient="auto"><path d="M0 0 10 5 0 10z" fill="{{ $ink }}"/></marker>@endforeach</defs>
                    @foreach ($buys as $i => $pair)<path :d="lines[{{ $i }}] || 'M0 0'" :class="{ 'is-hot': moved('{{ $pair[0] }}') && moved('{{ $pair[1] }}') }"></path>@endforeach
                </svg>
                <template x-for="company in cfg.companies" :key="company.key">
                    <button type="button" class="zs-node" :class="[shown.includes(company.key) ? `is-${tone(company.key)}` : '', !all && company.key === who.key ? 'is-asked' : '', seen?.key === company.key ? 'is-seen' : '']" :style="`--x:${company.x};--y:${company.y}`" :data-node="company.key" :disabled="!all" @click="seen = company"
                        :aria-label="company.name + (shown.includes(company.key) ? ': ' + cfg.words.moves[way(company.key)] : '')">
                        <img :src="company.icon" alt=""><b x-text="company.short"></b>
                        <svg class="zs-spark" viewBox="0 0 64 22" aria-hidden="true"><path :d="spark(company.key)"></path></svg>
                        <i aria-hidden="true" x-text="shown.includes(company.key) ? mark(company.key) : ''"></i>
                    </button>
                </template>
                <p class="zs-key"><span><svg viewBox="0 0 30 10" aria-hidden="true"><path d="M0 5h20" stroke="#7F9A91" stroke-width="2.5"/><path d="M19 0l10 5-10 5z" fill="#7F9A91"/></svg>{{ $t('buys') }}</span><span><i class="is-up">▲</i>{{ $t('up') }}</span><span><i class="is-down">▼</i>{{ $t('down') }}</span><span><i>=</i>{{ $t('same') }}</span></p>
                @unless ($hybrid)<p class="zs-note" x-show="all">{{ $t('approx') }}</p>@endunless
            </div>
        </div></template>
    </section>
</div>
<style>
    .zs .st-center > .st-h { max-width: none; } .zs-cards .zg-card { display: grid; grid-template-columns: 84px minmax(0, 1fr); gap: 2px 14px; align-content: center; min-height: 146px; padding: 14px 18px 14px 14px; text-align: left; } .zs-cards .zg-card > img { width: 84px; height: 84px; grid-row: span 2; align-self: center; } .zs-cards .zg-card > b { align-self: end; padding-right: 26px; } .zs-cards .zg-card > span { align-self: start; } .zs-cards .zs-learnt { font-weight: 700; color: #016950; }
    .zs-desk { display: grid; grid-template-columns: minmax(0, 396px) minmax(0, 1fr); gap: 26px; align-items: center; width: 100%; }
    .zs-news { display: flex; align-items: center; gap: 14px; margin-bottom: 8px; } .zs-news img { width: 68px; height: 68px; object-fit: contain; flex: none; } .zs-news small { font: 800 14px/1.2 "Manrope", "Open Sans", sans-serif; color: #56675F; } .st .zs-news .st-h { margin: 1px 0 0; font-size: 23px; line-height: 1.15; } .is-all .zs-news img { width: 52px; height: 52px; } .st .is-all .zs-news .st-h { font-size: 20px; }
    .st .zs-side .st-p { margin: 0 0 12px; font-size: 17px; line-height: 1.4; }
    .zs-ask { padding: 14px 16px; border-radius: 26px; background: #F1F6F4; }
    .zs-who { display: flex; align-items: center; gap: 12px; } .zs-who > img { width: 56px; height: 56px; object-fit: contain; flex: none; } .zs-who > span:not(.zs-pips) { flex: 1; min-width: 0; } .zs-who b { display: block; font: 800 20px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zs-who small { display: block; font-size: 14px; line-height: 1.3; color: #44564F; }
    .zs-pips { display: inline-flex; gap: 5px; align-self: flex-start; } .zs-pips i { width: 11px; height: 11px; border-radius: 99px; background: #C9D8D2; } .zs-pips i.is-on { background: #0F2A22; }
    .zs-who em { display: block; margin-top: 2px; font: 700 16px/1.3 "Manrope", "Open Sans", sans-serif; color: #0F2A22; }
    .zs-two { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 12px; } .zs-two button { display: flex; align-items: center; justify-content: center; gap: 10px; min-height: 54px; padding: 8px 12px; border: 3px solid var(--c); border-radius: 18px; background: #fff; cursor: pointer; font: 800 19px/1.15 "Manrope", "Open Sans", sans-serif; color: #0F2A22; transition: transform .15s, background .15s; } .zs-two button:hover:not(:disabled), .zs-two button:focus-visible { transform: translateY(-3px); background: var(--b); } .zs-two i { font-style: normal; color: var(--c); } .zs-two .is-on { background: var(--b); } .zs-two button:disabled { cursor: default; } .zs-two button:disabled:not(.is-on) { opacity: .42; }
    .zs .is-up { --c: #00A47D; --b: #E2F7F0; --ink: #016950; } .zs .is-down { --c: #D9622B; --b: #FFF0E9; --ink: #9A3412; } .zs .is-same { --c: #8FA39B; --b: #F1F6F4; --ink: #44564F; }
    .zs-verdict { min-height: 134px; padding-top: 12px; } .st .zs-verdict p { margin: 0 0 12px; font-size: 16px; line-height: 1.4; color: #0F2A22; } .zs-verdict p b { font: 800 17px/1.35 "Manrope", "Open Sans", sans-serif; } .zs-verdict .is-right b { color: #016950; } .zs-verdict .is-wrong b { color: #9A3412; } .zs-verdict .st-btn, .zs-side .zg-buttons .st-btn { padding: 9px 20px; font-size: 16px; }
    .zs-why { display: grid; align-items: center; min-height: 86px; margin-bottom: 8px; padding: 8px 14px; border-radius: 22px; background: #F1F6F4; } .st .zs-why p { display: flex; align-items: center; gap: 12px; margin: 0; font-size: 16px; line-height: 1.35; color: #0F2A22; } .zs-why img { width: 50px; height: 50px; object-fit: contain; flex: none; } .zs-why b { display: block; font: 800 17px/1.3 "Manrope", "Open Sans", sans-serif; } .zs-why b i { font-style: normal; color: var(--ink); } .st .zs-why .zs-tap { font: 700 18px/1.35 "Manrope", "Open Sans", sans-serif; }
    .zs-side .st-answer { margin: 0 0 8px; padding: 11px 16px; font-size: 16px; line-height: 1.35; } .zs-side .zg-real { padding: 10px 16px; } .st .zs-side .zg-real p { font-size: 15px; line-height: 1.42; } .zs-side .zg-buttons { margin-top: 10px; }
    .zs-net { position: relative; aspect-ratio: 800 / 486; max-height: calc(var(--st-screen) - 130px); min-width: 0; width: 100%; border-radius: 34px; background: linear-gradient(170deg, #E6F4FD, #F2FBF6); } .zs-net > svg { position: absolute; inset: 0; width: 100%; height: 100%; } .zs-net > svg > path { fill: none; stroke: #7F9A91; stroke-width: 2.5; marker-end: url(#zs-tip); transition: stroke .5s; } .zs-net > svg > .is-hot { stroke: #0F2A22; stroke-width: 4; marker-end: url(#zs-hot); }
    .zs-node { position: absolute; left: calc(var(--x) * 1%); top: calc(var(--y) * 1%); transform: translate(-50%, -50%); display: grid; justify-items: center; align-content: center; gap: 1px; width: 18.4%; height: 27%; padding: 6px 4px 4px; border: 3px solid #DCE8E4; border-radius: 22px; background: #fff; transition: border-color .4s, background .4s, box-shadow .2s; } .zs-node:not(:disabled) { cursor: pointer; } .zs-node:not(:disabled):hover, .zs-node:focus-visible { box-shadow: 0 14px 24px -14px rgba(15, 42, 34, .6); }
    .zs-node > img { width: 46px; height: 46px; object-fit: contain; } .zs-node > b { font: 800 14px/1.15 "Manrope", "Open Sans", sans-serif; color: #0F2A22; text-align: center; overflow-wrap: break-word; max-width: 100%; } .zs-spark { width: 78px; height: 24px; } .zs-spark path { fill: none; stroke: var(--c, #B9C9C3); stroke-width: 2.6; stroke-linecap: round; stroke-linejoin: round; transition: d .6s; }
    .zs-node > i { position: absolute; right: -11px; top: -11px; display: grid; place-items: center; width: 32px; height: 32px; border-radius: 99px; background: var(--ink); color: #fff; font: 800 15px/1 "Manrope", "Open Sans", sans-serif; transform: scale(0); transition: transform .35s cubic-bezier(.3, 1.8, .5, 1); } .zs-node:is(.is-up, .is-down, .is-same) { border-color: var(--c); background: var(--b); } .zs-node:is(.is-up, .is-down, .is-same) > i { transform: none; } .zs-node.is-same > i { background: #6E837A; }
    .zs-node.is-asked { border-color: #0F2A22; box-shadow: 0 0 0 5px rgba(245, 180, 0, .55); } .zs-node.is-seen { box-shadow: 0 0 0 5px rgba(245, 180, 0, .75); }
    .st .zs-key { position: absolute; right: 2.5%; top: 4%; display: grid; grid-template-columns: auto auto; gap: 5px 18px; margin: 0; font: 700 14px/1.3 "Manrope", "Open Sans", sans-serif; color: #33443E; } .zs-key span { display: flex; align-items: center; gap: 7px; } .zs-key svg { width: 28px; height: 10px; flex: none; } .zs-key i { width: 28px; text-align: center; font-style: normal; color: var(--ink, #44564F); }
    .st .zs-note { position: absolute; right: 2.5%; top: 21%; width: 40%; margin: 0; font-size: 13px; line-height: 1.35; color: #44564F; text-align: right; }
    .is-hybrid .zs-desk { grid-template-columns: minmax(0, 440px) minmax(0, 1fr); } .st.is-hybrid .zs-side .st-p { font-size: 15px; line-height: 1.35; margin-bottom: 8px; } .is-hybrid .zs-news { margin-bottom: 5px; } .is-hybrid .zs-news img { width: 52px; height: 52px; } .is-hybrid .zs-ask { padding: 11px 16px; } .st.is-hybrid .zs-why p, .st.is-hybrid .zs-side .st-answer { font-size: 15px; } .st.is-hybrid .zs-side .zg-real p { font-size: 14.5px; } .st.is-hybrid .zs-news .st-h { font-size: 20px; } .is-hybrid .zs-verdict { min-height: 158px; } .st.is-hybrid .zs-verdict p { font-size: 15px; } .is-hybrid .zs-node > b { font-size: 13px; } .is-hybrid .zs-cards .zg-card { grid-template-columns: 64px minmax(0, 1fr); min-height: 0; padding: 11px 14px 11px 12px; font-size: 14px; line-height: 1.3; } .is-hybrid .zs-cards .zg-card > img { width: 64px; height: 64px; } .is-hybrid .zs-cards .zg-card > b { font-size: 16px; padding-right: 30px; } .is-hybrid .zs-cards .zg-card.is-found::after { width: 26px; height: 26px; font-size: 14px; } .is-hybrid .zs-cards { gap: 12px; } .is-hybrid .zs-cards .zg-card > span:empty { display: none; } .is-hybrid .zs-cards .zg-card > b:has(+ span:empty) { align-self: center; grid-row: span 2; }
    @media (max-width: 900px) {
        .is-hybrid .zs-desk { grid-template-columns: 1fr; } .is-hybrid .zs-cards .zg-card { grid-template-columns: 1fr; }
        .zs-cards .zg-card { grid-template-columns: 1fr; justify-items: center; text-align: center; min-height: 0; padding: 12px 8px; } .zs-cards .zg-card > img { width: 62px; height: 62px; grid-row: auto; } .zs-cards .zg-card > b { padding: 0; }
        .zs-desk { grid-template-columns: 1fr; gap: 12px; } .zs-desk.is-all .zs-net { order: -1; } .zs-news img { width: 52px; height: 52px; } .st .zs-news .st-h { font-size: 21px; } .st .zs-side .st-p { margin-bottom: 8px; font-size: 15px; } .zs-ask { padding: 12px; border-radius: 20px; } .zs-who > img { width: 40px; height: 40px; } .zs-who b { font-size: 18px; } .zs-who em { font-size: 15px; } .zs-two button { min-height: 48px; font-size: 17px; } .zs-verdict { min-height: 116px; padding-top: 8px; } .st .zs-verdict p { margin-bottom: 8px; font-size: 15px; } .zs-verdict .st-btn { padding: 9px 18px; font-size: 15px; } .zs-desk.is-all .zs-news { display: none; }
        .zs-net { aspect-ratio: auto; height: 366px; max-height: none; border-radius: 24px; } .zs-node { left: calc((var(--x) - 10) * .965% + 11.4%); width: 21.6%; height: 100px; padding: 4px 1px 2px; border-radius: 16px; border-width: 2px; } .zs-node > img { width: 30px; height: 30px; } .zs-node > b, .is-hybrid .zs-node > b { font-size: 12px; line-height: 1.12; letter-spacing: -.025em; } .zs-net > svg > path { stroke-width: 2; marker-end: url(#zs-tip-s); } .zs-net > svg > .is-hot { stroke-width: 2.5; marker-end: url(#zs-hot-s); } .zs-spark { width: 46px; height: 13px; } .zs-node > i { width: 24px; height: 24px; right: -6px; top: -8px; font-size: 12px; } .st .zs-key { grid-template-columns: auto; gap: 1px; right: 2%; top: 3%; font-size: 12px; } .st .zs-note { display: none; }
    }
    @media (prefers-reduced-motion: reduce) { .zs-node, .zs-node > i, .zs-spark path { transition: none; } }
</style>
<script>
    window.zsShares = function (cfg) {
        const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
        return {
            cfg, screen: 'pick', one: null, at: 0, said: null, right: false, misses: 0, shown: [], all: false, seen: null, found: cfg.found, lines: [],
            init() { this.$watch('one', (one) => one && this.$nextTick(() => this.draw())); addEventListener('resize', () => this.draw()); },
            start(key) { this.one = cfg.news.find(one => one.key === key); Object.assign(this, { at: 0, said: null, misses: 0, shown: [], all: false, seen: null, screen: 'news' }); if (innerWidth < 900) scrollTo({ top: 0 }); },
            get who() { return cfg.companies.find(company => company.key === (this.one?.ask[this.at] ?? 'fab')); },
            way(key) { return Math.sign(this.one?.moves[key] ?? 0); },
            tone(key) { return ['down', 'same', 'up'][this.way(key) + 1]; },
            moved(key) { return this.shown.includes(key) && this.way(key) !== 0; },
            mark(key) { return ['▼', '=', '▲'][this.way(key) + 1]; },
            say(way) {
                this.said = way; this.right = way === this.way(this.who.key);
                if (!this.right) this.misses++;
                this.shown = [...this.shown, this.who.key];
            },
            next() {
                if (this.at < 2) { this.at++; this.said = null; return; }
                this.all = true;
                // the news runs along the lines to the companies nobody has asked about
                cfg.companies.filter(company => !this.shown.includes(company.key)).forEach((company, i) => setTimeout(() => { if (this.all) this.shown = [...this.shown, company.key]; }, calm ? 0 : 250 + i * 220));
                if (!this.found.includes(this.one.key)) this.found.push(this.one.key);
                zgPiece(this.one.key, !this.misses);
                if (innerWidth < 900) this.$nextTick(() => scrollTo({ top: 0, behavior: calm ? 'auto' : 'smooth' }));
            },
            /** The price of a share: it was quiet, and then the news arrived. */
            spark(key) {
                const v = this.shown.includes(key) ? this.one.moves[key] : 0;
                return `M2 11 9 10 17 12 25 10.5 32 11 40 ${11 - 2.6 * v} 47 ${11.8 - 2.4 * v} 54 ${10.6 - 4 * v} 62 ${11 - 4.3 * v}`;
            },
            /** Each line, from the edge of the one who buys to the edge of the one who sells. */
            draw() {
                const net = this.$refs.net;
                if (!net) return;
                const box = {}, gap = innerWidth < 900 ? 1 : 4;
                net.querySelectorAll('[data-node]').forEach(node => box[node.dataset.node] = { x: node.offsetLeft, y: node.offsetTop, w: node.offsetWidth / 2 + gap, h: node.offsetHeight / 2 + gap });
                const edge = (from, to) => { const dx = to.x - from.x, dy = to.y - from.y, k = Math.min(dx ? from.w / Math.abs(dx) : 9, dy ? from.h / Math.abs(dy) : 9); return [from.x + dx * k, from.y + dy * k].map(n => n.toFixed(1)); };
                if (box.mine) this.lines = cfg.buys.map(([a, b]) => `M${edge(box[a], box[b])}L${edge(box[b], box[a])}`);
            },
        };
    };
</script>
@endsection
