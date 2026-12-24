@extends('layouts.profile')

@section('title', __('holistonomy.name'))

{{-- Holistonomy (Student\HolistonomyController, App\Support\Dominoes): the products float around the
     globe; the student chooses one and guesses which domino falls next. A wrong guess says why not yet,
     another ending counts as found, and the detective goes the other way: from the end to the start.
     One idea per screen since 2026-12-24 (partials/story): the globe between two groups of products, a row
     of dominoes that fits with its question, and the detective. --}}
@section('content')
@include('partials.story')
@php
    $t = fn ($key, $with = []) => __('holistonomy.' . $key, $with);
    // the products on both sides of the globe, three columns of four, and the last one under it (percent of the panel)
    $places = [];
    foreach ($chains as $i => $chain) {
        [$column, $row] = [$i % 6, intdiv($i, 6)];
        $places[] = $i < 24 ? [[6.5, 19, 31.5, 68.5, 81, 93.5][$column], 14 + $row * 24.5 + [0, 3.5, 0, 0, 3.5, 0][$column]] : [50, 89];
    }
    $words = collect(['next', 'yes', 'later', 'side', 'no', 'case_no', 'case_yes'])->mapWithKeys(fn ($key) => [$key => $t($key)])
        ->merge(['path' => $t('path', ['a' => '#a', 'b' => '#b']), 'found' => $t('found', ['n' => '#n', 'all' => count($chains)])]);
@endphp
<div class="st zh" x-data="zhDominoes(@js(['chains' => $chains, 'words' => $words]))">
    {{-- three dominoes to see the idea at a glance: the price of gas ends in the price of bread --}}
    <section class="st-part">
        <div class="st-row">
            @if ($image)<figure class="st-pic"><img class="st-img" src="{{ $image }}" alt="{{ $t('sub') }}"></figure>@endif
            <div>
                <span class="st-kicker">{{ $t('name') }}</span>
                <h1 class="st-h">{{ $t('lead') }}</h1>
                @php($gas = collect($chains)->firstWhere('key', 'gas') ?? $chains[0])
                <div class="zh-taste" aria-hidden="true">
                    @foreach ([0, 2, 4] as $at)
                        @if ($at)<i>→</i>@endif
                        <div><img src="{{ $gas['falls'][$at]['icon'] }}" alt=""><span>{{ $gas['falls'][$at]['text'] }}</span></div>
                    @endforeach
                </div>
                <p class="st-note">{{ $t('word') }}</p>
            </div>
        </div>
    </section>

    <section class="st-part" id="play">
        {{-- the globe and everything around it --}}
        <div x-show="!chain">
            <div class="st-center">
                <h2 class="st-h">{{ $t('pick') }}</h2>
                <div class="st-tabs zh-groups">
                    @foreach ($groups as $group)
                        <button type="button" class="st-tab" :class="{ 'is-on': group === '{{ $group }}' }" :aria-pressed="group === '{{ $group }}'" @click="group = group === '{{ $group }}' ? null : '{{ $group }}'">{{ $t('groups.' . $group) }}</button>
                    @endforeach
                </div>
            </div>
            <div class="zh-space">
                <img class="zh-globe" src="{{ $globe }}" alt="">
                @foreach ($chains as $i => $chain)
                    <button type="button" class="zh-thing" style="--x:{{ $places[$i][0] }}%;--y:{{ $places[$i][1] }}%;--d:{{ -($i * 37 % 50) / 10 }}s"
                            :class="{ 'is-dim': group && group !== '{{ $chain['group'] }}', 'is-found': found.includes('{{ $chain['key'] }}') }" @click="open('{{ $chain['key'] }}')">
                        <img src="{{ $chain['icon'] }}" alt=""><span>{{ $chain['name'] }}</span>
                    </button>
                @endforeach
            </div>
            <p class="st-center zh-found" x-text="cfg.words.found.replaceAll('#n', found.length)"></p>
        </div>

        {{-- one row of dominoes --}}
        <div x-show="chain" x-cloak class="zh-board" x-ref="board">
            <div class="zh-top">
                <img :src="chain?.icon" alt=""><div><h2 class="st-h" style="margin:0" x-text="chain?.name"></h2><span x-text="chain?.when"></span></div>
                <button type="button" class="st-btn st-btn--soft" @click="close()">← {{ $t('other') }}</button>
            </div>
            <ol class="zh-row">
                <template x-for="(domino, i) in chain?.falls || []" :key="chain.key + i">
                    <li><button type="button" class="zh-domino" :class="{ 'is-down': i < step, 'is-last': i === step - 1 }" :disabled="i >= step" @click="say('', domino.why)">
                        <template x-if="i < step"><span class="zh-face"><img :src="domino.icon" alt=""><b x-text="domino.text"></b></span></template>
                        <template x-if="i >= step"><span class="zh-back" aria-hidden="true">?</span></template>
                    </button></li>
                </template>
            </ol>
            <div class="zh-say" aria-live="polite" x-show="note.head || note.text">
                <img src="{{ $globe }}" alt=""><p><b x-show="note.head" x-text="note.head"></b> <span x-text="note.text"></span></p>
            </div>
            <div x-show="step < 5">
                <h3 class="zh-ask">{{ $t('next') }}</h3>
                <div class="zh-options">
                    <template x-for="option in options" :key="option.text">
                        <button type="button" class="zh-option" :class="{ 'is-out': option.out }" :disabled="!!option.out" @click="pick(option)"><img :src="option.icon" alt=""><span x-text="option.text"></span></button>
                    </template>
                </div>
            </div>
            <div x-show="also.length || step === 5" class="zh-also">
                <h3 class="st-h3">{{ $t('more') }}</h3>
                <div>
                    <template x-for="(domino, i) in chain?.also || []" :key="chain.key + 'x' + i">
                        <div class="zh-side" x-show="step === 5 || also.includes(i)"><img :src="domino.icon" alt=""><span><b x-text="domino.text"></b><small x-text="domino.why"></small></span></div>
                    </template>
                </div>
            </div>
            <div x-show="step === 5" class="zh-end">
                <p class="st-answer">🎉 {{ $t('done') }} <span x-text="path()"></span></p>
                <button type="button" class="st-btn" @click="close()">{{ $t('other') }}</button>
                <button type="button" class="st-btn st-btn--soft" @click="open(chain.key)">{{ $t('again') }}</button>
            </div>
        </div>
    </section>

    {{-- the detective: from the end back to the start --}}
    <section class="st-part st-in st-center" id="detective">
        <span class="st-kicker">🕵️ {{ $t('case') }}</span>
        <h2 class="st-h">{{ $t('case_text') }}</h2>
        <div class="zh-case">
            <template x-for="clue in mystery.chain.falls.slice(3)" :key="mystery.chain.key + clue.text"><div><img :src="clue.icon" alt=""><b x-text="clue.text"></b></div></template>
        </div>
        <div class="zh-options">
            <template x-for="one in mystery.options" :key="one.key">
                <button type="button" class="zh-option" :class="{ 'is-out': mystery.out.includes(one.key), 'is-right': mystery.solved && one.key === mystery.chain.key }" :disabled="mystery.solved || mystery.out.includes(one.key)" @click="accuse(one.key)"><img :src="one.icon" alt=""><span x-text="one.name"></span></button>
            </template>
        </div>
        <div aria-live="polite"><p class="st-answer" x-show="mystery.solved || mystery.out.length" x-cloak x-text="mystery.solved ? cfg.words.case_yes : cfg.words.case_no"></p></div>
        <div class="zh-end" x-show="mystery.solved" x-cloak>
            <button type="button" class="st-btn" @click="open(mystery.chain.key, 5)">{{ $t('case_see') }}</button>
            <button type="button" class="st-btn st-btn--soft" @click="investigate()">{{ $t('case_new') }}</button>
        </div>
        <p class="st-note" style="margin-top:20px">{{ $t('real') }}</p>
    </section>
</div>
<style>
    .zh-taste { display: flex; align-items: flex-start; gap: 8px; margin: 18px 0; } .zh-taste > div { flex: 1; display: flex; flex-direction: column; align-items: center; gap: 6px; padding: 12px 8px; border-radius: 16px; background: #E9F5FB; font: 800 14px/1.25 "Manrope", "Open Sans", sans-serif; color: #0F2A22; text-align: center; } .zh-taste img { width: 56px; height: 56px; object-fit: contain; } .zh-taste > i { align-self: center; font: 800 24px/1 "Manrope", "Open Sans", sans-serif; color: #5E7069; }
    .zh-groups { margin: 0 0 12px; justify-content: center; } .st #play .st-h { margin-bottom: 10px; }
    .zh-space { position: relative; height: clamp(400px, calc(100svh - 56px - 178px), 600px); border-radius: 32px; background: radial-gradient(circle at 50% 48%, #FFFFFF 0, #DFF3FF 26%, #BFE4FB 58%, #A9DCEB 100%); overflow: hidden; }
    .zh-globe { position: absolute; left: 50%; top: 40%; width: clamp(170px, 32svh, 250px); height: clamp(170px, 32svh, 250px); transform: translate(-50%, -50%); filter: drop-shadow(0 24px 30px rgba(12, 70, 110, .3)); }
    .zh-thing { position: absolute; left: var(--x); top: var(--y); display: flex; flex-direction: column; align-items: center; gap: 2px; width: 128px; margin: -42px 0 0 -64px; padding: 2px; border: 0; background: none; cursor: pointer;
        font: 800 14px/1.15 "Manrope", "Open Sans", sans-serif; color: #0F2A22; animation: zh-float 5s ease-in-out var(--d) infinite; transition: opacity .25s; }
    .zh-thing img { width: 52px; height: 52px; object-fit: contain; filter: drop-shadow(0 8px 8px rgba(12, 70, 110, .28)); transition: transform .2s cubic-bezier(.3, 1.7, .5, 1); }
    .zh-thing span { padding: 2px 9px; border-radius: 99px; background: rgba(255, 255, 255, .82); }
    .zh-thing:hover img, .zh-thing:focus-visible img { transform: scale(1.22) rotate(-6deg); } .zh-thing.is-dim { opacity: .22; }
    .zh-thing.is-found span { background: #00A47D; color: #fff; } .zh-thing.is-found span::before { content: "✓ "; }
    @keyframes zh-float { 50% { transform: translateY(-9px); } }
    .st .zh-found { margin: 10px 0 0; font: 800 17px/1.3 "Manrope", "Open Sans", sans-serif; color: #016950; }

    .zh-board { padding: clamp(14px, 1.6vw, 22px) clamp(16px, 2.2vw, 28px); border-radius: 28px; background: linear-gradient(170deg, #DDF2FF, #E6F8EC 70%); scroll-margin-top: 12px; }
    .zh-top { display: flex; align-items: center; gap: 14px; margin-bottom: 14px; } .zh-top > img { width: 54px; height: 54px; object-fit: contain; } .zh-top span { font-size: 16px; font-weight: 700; color: #3F5A50; } .zh-top .st-btn { margin-left: auto; font-size: 15px; padding: 9px 16px; } .st .zh-top .st-h { font-size: 25px; }
    .zh-row { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 18px; margin: 0; padding: 0; list-style: none; }
    .zh-domino { position: relative; display: block; width: 100%; height: 100%; min-height: 158px; padding: 0; border: 0; border-radius: 20px; background: linear-gradient(160deg, #14866A, #0A5B49); box-shadow: 0 8px 0 #07453A, 0 20px 28px -14px rgba(7, 69, 58, .6); transform-origin: 0 100%; font: 800 15px/1.25 "Manrope", "Open Sans", sans-serif; color: #0F2A22; text-align: center; }
    .zh-back { display: grid; place-items: center; height: 100%; font-size: 58px; color: rgba(255, 255, 255, .32); }
    .zh-domino.is-down { background: #fff; box-shadow: 0 8px 0 #D3E0DB, 0 20px 28px -14px rgba(15, 42, 34, .5); cursor: pointer; } .zh-domino.is-last { animation: zh-knock .7s cubic-bezier(.3, 1.5, .5, 1); }
    .zh-domino.is-last::before { content: ""; position: absolute; inset: 0; border: 4px solid #FFB938; border-radius: 20px; }
    .zh-face { display: grid; grid-template-rows: 1fr auto; height: 100%; } .zh-face img { width: 66px; height: 66px; object-fit: contain; margin: 8px auto 6px; } .zh-face b { display: grid; place-items: center; min-height: 68px; margin: 0 10px; padding: 7px 0 9px; border-top: 3px solid #E3ECE9; }
    @keyframes zh-knock { 0% { transform: rotate(-16deg) translateY(-6px); } 55% { transform: rotate(5deg); } 100% { transform: none; } }
    .zh-say { display: flex; align-items: center; gap: 14px; margin-top: 20px; padding: 8px 20px 8px 10px; border-radius: 20px; background: #0F2A22; color: #fff; } .zh-say img { width: 46px; height: 46px; } .st .zh-say p { margin: 0; font: 700 clamp(16px, 1.3vw, 18px)/1.4 "Manrope", "Open Sans", sans-serif; color: #fff; } .zh-say b { color: #FFD34D; }
    .st h3.zh-ask { margin: 14px 0 10px; text-align: center; font: 800 clamp(19px, 1.7vw, 23px)/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; }
    .zh-options { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; }
    .zh-option { display: flex; align-items: center; gap: 12px; padding: 9px 14px; border: 3px solid #fff; border-radius: 18px; background: #fff; box-shadow: 0 14px 28px -18px rgba(15, 42, 34, .6); font: 800 16px/1.3 "Manrope", "Open Sans", sans-serif; color: #0F2A22; text-align: left; cursor: pointer; transition: transform .15s, border-color .15s; }
    .zh-option img { width: 48px; height: 48px; flex: none; object-fit: contain; } .zh-option:hover:not(:disabled) { transform: translateY(-4px); border-color: #00A47D; } .zh-option.is-out { opacity: .45; animation: zh-shake .35s; cursor: default; } .zh-option.is-right { border-color: #00A47D; background: #EAF9F3; }
    @keyframes zh-shake { 25% { transform: translateX(-7px); } 75% { transform: translateX(7px); } }
    .zh-also { margin-top: 14px; } .zh-also > div { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; margin-top: 6px; } .zh-side { display: flex; align-items: center; gap: 12px; padding: 7px 14px; border-radius: 20px; background: rgba(255, 255, 255, .8); } .zh-side img { width: 42px; height: 42px; object-fit: contain; flex: none; } .zh-side b { display: block; font: 800 16px/1.3 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zh-side small { font-size: 14px; line-height: 1.35; }
    .zh-end { display: flex; flex-wrap: wrap; justify-content: center; gap: 10px; margin-top: 10px; } .zh-end .st-answer { width: 100%; text-align: center; margin: 2px 0 4px; padding: 10px 16px; } .zh-end .st-btn { padding: 10px 20px; font-size: 15px; }
    .zh-case { display: inline-flex; flex-wrap: wrap; justify-content: center; gap: 14px 44px; margin: 6px 0 20px; padding: 14px 30px; border-radius: 26px; background: #FFF3D6; border: 3px dashed #F2B844; } .zh-case div { display: flex; align-items: center; gap: 16px; } .zh-case img { width: 72px; height: 72px; object-fit: contain; } .zh-case b { font: 800 clamp(18px, 2vw, 23px)/1.25 "Manrope", "Open Sans", sans-serif; color: #0F2A22; text-align: left; max-width: 15em; }
    #detective .zh-options { width: 100%; }
    @media (max-width: 1060px) {
        .zh-space { height: auto; display: grid; grid-template-columns: repeat(auto-fill, minmax(104px, 1fr)); gap: 14px 6px; justify-items: center; padding: 22px 10px; }
        .zh-globe { position: static; transform: none; grid-column: 1 / -1; width: 120px; height: 120px; } .zh-thing { position: static; margin: 0; width: 104px; animation: none; } .zh-thing.is-dim { display: none; }
    }
    /* a phone: the 25 in four columns, without the globe, so they are all in view */
    @media (max-width: 560px) { .zh-space { grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 8px 0; padding: 14px 4px; } .zh-globe { display: none; } .zh-thing { width: 100%; font-size: 12px; } .zh-thing img { width: 40px; height: 40px; } .zh-thing span { padding: 1px 3px; } .zh-groups { gap: 0; } .zh-groups .st-tab { padding: 5px 9px; font-size: 13px; } }
    @media (max-width: 760px) {
        .zh-row { grid-template-columns: 1fr; gap: 14px; } .zh-domino { min-height: 76px; border-radius: 16px; text-align: left; } .zh-domino.is-last::before { border-radius: 16px; } .zh-back { font-size: 34px; } .zh-face { grid-template-rows: none; grid-template-columns: 78px 1fr; align-items: center; } .zh-face img { width: 48px; height: 48px; margin: auto; } .zh-face b { display: block; min-height: 0; margin: 0; padding: 14px 14px 14px 16px; border-top: 0; border-left: 3px solid #E3ECE9; }
        .zh-taste { gap: 4px; } .zh-taste > div { padding: 8px 4px; font-size: 13px; } .zh-taste img { width: 42px; height: 42px; } .zh-domino { min-height: 60px; }
        .zh-top { flex-wrap: wrap; } .zh-top > img { width: 60px; height: 60px; } .zh-top .st-btn { margin-left: 0; } .zh-also > div { grid-template-columns: 1fr; } .zh-say { padding: 12px 16px 12px 10px; gap: 10px; } .zh-say img { width: 48px; height: 48px; }
    }
    @media (prefers-reduced-motion: reduce) { .zh-thing, .zh-domino.is-last, .zh-option.is-out { animation: none; } }
</style>
<script>
    window.zhDominoes = function (cfg) {
        const shuffle = (all) => all.map(one => [Math.random(), one]).sort((a, b) => a[0] - b[0]).map(pair => pair[1]);
        const read = () => { try { return JSON.parse(localStorage.getItem('zed-dominoes')) || []; } catch (e) { return []; } };
        return {
            cfg, group: null, chain: null, step: 1, options: [], also: [], note: { head: '', text: '' }, found: read().filter(key => cfg.chains.some(one => one.key === key)),
            mystery: null,
            init() { this.investigate(); const key = location.hash.slice(1); if (cfg.chains.some(one => one.key === key)) this.open(key); },
            open(key, step = 1) {
                this.chain = cfg.chains.find(one => one.key === key); this.step = step; this.also = []; this.say('', this.chain.falls[step - 1].why); this.deal();
                if (step === 5) this.save();
                this.$nextTick(() => this.$refs.board.scrollIntoView({ block: 'start', behavior: 'smooth' }));
            },
            close() { this.chain = null; this.$nextTick(() => document.getElementById('play').scrollIntoView({ block: 'start', behavior: 'smooth' })); },
            say(head, text) { this.note = { head, text }; },
            // the next domino and two others: one that falls later, another ending, or one that doesn't fall
            deal() {
                if (this.step >= 5) { this.options = []; return; }
                const later = shuffle(this.chain.falls.slice(this.step + 1).map(one => ({ ...one, kind: 'later' })))[0];
                const side = this.chain.also.map((one, i) => ({ ...one, i, kind: 'side' })).filter(one => one.after <= this.step && !this.also.includes(one.i))[0];
                const others = shuffle([later, side, { ...this.chain.stays, kind: 'no' }].filter(Boolean)).slice(0, 2);
                this.options = shuffle([{ ...this.chain.falls[this.step], kind: 'next' }, ...others]);
            },
            pick(option) {
                if (option.kind === 'next') { this.step++; this.say(cfg.words.yes, option.why); this.deal(); if (this.step === 5) this.save(); return; }
                option.out = true;
                if (option.kind === 'side') { this.also.push(option.i); this.say(cfg.words.side, option.why); return; }
                this.say(cfg.words[option.kind], '');
            },
            path() { return this.chain ? cfg.words.path.replaceAll('#a', this.chain.falls[0].text).replaceAll('#b', this.chain.falls[4].text) : ''; },
            save() { if (this.found.includes(this.chain.key)) return; this.found.push(this.chain.key); try { localStorage.setItem('zed-dominoes', JSON.stringify(this.found)); } catch (e) {} },
            // three things from three different parts of the economy; only one started it
            investigate() {
                const chain = shuffle(cfg.chains.filter(one => one.key !== this.mystery?.chain.key))[0], options = [chain];
                shuffle(cfg.chains).forEach(one => { if (options.length < 3 && !options.some(has => has.group === one.group)) options.push(one); });
                this.mystery = { chain, options: shuffle(options), out: [], solved: false };
            },
            accuse(key) { if (key === this.mystery.chain.key) this.mystery.solved = true; else this.mystery.out.push(key); },
        };
    };
</script>
@endsection
