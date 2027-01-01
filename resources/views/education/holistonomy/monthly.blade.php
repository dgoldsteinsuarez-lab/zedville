@extends('layouts.profile')

@section('title', __('learning.names.game-monthly'))
@section('no_page_back', '1')

{{-- A treat every month (Student\HolistonomyController, App\Support\Monthly): what a small payment comes to in a year, one that
     nobody cancels, and then the student's own standing order - one of six things, with what it comes to until the end of the
     school year before they say yes. It is done when the bank has the order (App\Services\MonthlyPurchase); whoever comes back
     changes it for another one. The parts over the page, the lines of a sum and the questions look like the ones of
     «What do you give up?». --}}
@section('content')
@include('partials.story')
@php
    $x = fn ($key) => new \Illuminate\Support\HtmlString($game['texts'][$key]);
    $icon = fn ($key) => $game['icons'][$key];
    [$answers, $right] = $game['ask'];
@endphp
<div class="st zp zh2{{ \App\Support\Hybrid::on() ? ' is-hybrid' : '' }}" x-data="zhMonthly(@js($game))">
    @include('education.holistonomy._shell')
    @include('education.holistonomy._desk')
    <section class="st-part">
        <nav class="zh2-steps" x-show="!['start', 'card'].includes(screen)" x-cloak>
            <button type="button" class="zh2-back" @click="back()"><span aria-hidden="true">←</span> {{ $x('back') }}</button>
            <ol>@foreach (array_keys($game['steps']) as $i => $step)<li :class="{ 'is-now': step() === {{ $i }}, 'is-past': step() > {{ $i }} }" :aria-current="step() === {{ $i }} ? 'step' : null"><i aria-hidden="true" x-text="step() > {{ $i }} ? '✓' : {{ $i + 1 }}"></i><span>{{ $x("steps.$step") }}</span></li>@endforeach</ol>
        </nav>
        <div class="zp-desk" :class="screen !== 'start' && 'is-wide'">
        <figure class="zp-pic" x-show="screen === 'start'"><img src="{{ $game['pictures']['start']['src'] }}" alt="{{ $game['pictures']['start']['alt'] }}" width="1280" height="720"></figure>
        <div class="zp-side" x-ref="side" tabindex="-1">
            <div x-show="screen === 'start'">
                <h2 class="st-h zp-big">{{ $x('start') }}</h2>
                <p class="st-p">{{ $x('start_sub') }}</p>
                <button type="button" class="st-btn" @click="go()">{{ $x('start_go') }}</button>
            </div>

            {{-- 1. how it works: a small amount, twelve times; and one that nobody stops --}}
            <template x-if="screen === 'nia'"><div class="zh2-narrow">
                <h2 class="st-h">{{ $x('nia') }}</h2>
                <p class="st-p">{{ $x('nia_sub') }}</p>
                <dl class="zh2-rows" role="status">@foreach (['month' => \App\Support\Money::short(\App\Support\Monthly::APP), 'times' => '× 12', 'year' => \App\Support\Money::short(12 * \App\Support\Monthly::APP)] as $row => $sum)<template x-if="lines > {{ $loop->index }}"><div @class(['is-all' => $row === 'year'])><dt><img src="{{ $icon($row) }}" alt=""><b>{{ $x("rows.$row") }}</b></dt><dd>{{ $sum }}</dd></div></template>@endforeach</dl>
                <template x-if="lines > 2"><p class="zh2-so">{{ $x('nia_say') }}</p></template>
                <button type="button" class="st-btn" @click="lines > 2 ? go() : lines++" x-html="cfg.texts[lines > 2 ? 'go' : lines ? 'see_next' : 'see']"></button>
            </div></template>

            <template x-if="screen === 'omar'"><div class="zh2-two">
                <div class="zh2-case"><img src="{{ $icon('gym') }}" alt=""><h2 class="st-h">{{ $x('omar') }}</h2><p class="st-p">{{ $x('omar_sub') }}</p></div>
                <div role="group" aria-labelledby="zh2-ask">
                    <p class="zp-asks" id="zh2-ask">{{ $x('ask.q') }}</p>
                    <div class="zp-picks">@foreach ($answers as $one)<button type="button" class="st-choice" x-show="!right() || '{{ $one }}' === '{{ $right }}'" :class="{ 'is-right': right() && '{{ $one }}' === '{{ $right }}', 'is-out': taken.includes('{{ $one }}') && '{{ $one }}' !== '{{ $right }}' }" :disabled="right() || taken.includes('{{ $one }}')" @click="answer('{{ $one }}')"><span>{{ $x("ask.a.$one") }}</span></button>@endforeach</div>
                    <div role="status"><template x-if="taken.length"><p class="st-answer zh2-why" :class="{ 'is-no': !right() }" x-html="cfg.texts['ask.say.' + taken.slice(-1)[0]]"></p></template></div>
                    <button type="button" class="st-btn" x-show="right()" @click="go()">{{ $x('go') }}</button>
                </div>
            </div></template>

            {{-- 2. theirs, and what it comes to --}}
            <template x-if="screen === 'pick'"><div>
                <h2 class="st-h">{{ $x('pick') }}</h2>
                <p class="st-p">{{ $x($game['now'] ? 'pick_now' : 'pick_sub') }}</p>
                <div class="zh2-cards">@foreach ($game['prices'] as $option => $price)<button type="button" class="zh2-card" :class="option === '{{ $option }}' && 'is-mine'" @click="option = '{{ $option }}'; go()">
                    <img src="{{ $icon($option) }}" alt=""><b>{{ $x("options.$option") }}</b><span>{{ $x("options_are.$option") }}</span><i>{{ \App\Support\Money::short($price) }}</i>
                </button>@endforeach</div>
            </div></template>

            <template x-if="screen === 'sum'"><div class="zh2-two">
                <div class="zh2-case"><img :src="cfg.icons[option]" alt=""><h2 class="st-h" x-html="cfg.texts['options.' + option]"></h2><p class="st-p" x-html="cfg.texts['options_are.' + option]"></p></div>
                <div>
                    <p class="zp-asks">{{ $x('sum') }}</p>
                    <dl class="zh2-rows">
                        <div><dt><b>{{ $x('sum_rows.month') }}</b></dt><dd x-text="zgZeds(price())"></dd></div>
                        <div><dt><b>{{ $x('sum_rows.times') }}</b></dt><dd x-text="'× ' + cfg.payments"></dd></div>
                        <div class="is-all"><dt><b>{{ $x('sum_rows.all') }}</b></dt><dd x-text="zgZeds(price() * cfg.payments)"></dd></div>
                    </dl>
                    <p class="zh2-so">{{ $x('sum_say') }}</p>
                    <div class="zg-buttons"><button type="button" class="st-btn" @click="go()">{{ $x('yes') }}</button><button type="button" class="st-btn st-btn--soft" @click="back()">{{ $x('other') }}</button></div>
                </div>
            </div></template>

            {{-- 3. the order, as the bank shows one --}}
            <template x-if="screen === 'check'"><div class="zh2-narrow">
                <h2 class="st-h">{{ $x('check') }}</h2>
                <dl class="zh2-rows is-order">
                    <div><dt>{{ $x('check_rows.what') }}</dt><dd x-html="cfg.texts['options.' + option]"></dd></div>
                    <div><dt>{{ $x('check_rows.much') }}</dt><dd x-text="zgZeds(price())"></dd></div>
                    <div><dt>{{ $x('check_rows.often') }}</dt><dd>{{ $x('often') }}</dd></div>
                    <div><dt>{{ $x($game['now'] ? 'check_rows.next' : 'check_rows.first') }}</dt><dd>{!! $game['first'] !!}</dd></div>
                    <div><dt>{{ $x('check_rows.last') }}</dt><dd>{{ $game['last'] }}</dd></div>
                </dl>
                <p class="st-p">{{ $x('check_say') }}</p>
                <button type="button" class="st-btn" :disabled="busy" @click="order()" x-html="cfg.texts[!cfg.now ? 'confirm' : option === cfg.now ? 'keep' : 'change']"></button>
                <p class="st-answer zh2-why is-no" role="alert" x-show="failed" x-cloak>{{ $x('error') }}</p>
            </div></template>

            <template x-if="screen === 'card'"><div class="zh2-two">
                <div class="zg-result"><img :src="cfg.icons[option]" alt=""><h2 class="st-h">{{ $x('card') }}</h2><p x-html="result"></p></div>
                <div>
                    <div class="zh2-idea"><b>{{ $x('where') }}</b><p>{{ $x('where_say') }}</p></div>
                    <div class="zg-real"><b>{{ $x('real') }}</b><p>{{ $x('real_say') }}</p></div>
                    <div class="zg-buttons">
                        <a class="st-btn" href="{{ route('dashboard') }}">{{ __('learning.home') }}</a>
                        <a class="st-btn st-btn--soft" href="{{ route('bank.transfer') }}">{{ $x('bank') }}</a>
                        <a class="st-btn st-btn--soft" href="{{ route('holistonomy.index') }}">{{ __('learning.back') }}</a>
                    </div>
                </div>
            </div></template>
        </div>
        </div>
        <p class="zh2-foot" x-show="screen !== 'start'" x-cloak><img src="{{ $icon('term') }}" alt=""><span><b>{{ $x('term') }}{{ colon() }}</b> {{ $x('term_is') }}</span></p>
    </section>
</div>
<style>
    .zh2 [x-cloak] { display: none !important; } .zh2 .st-part { display: flex; flex-direction: column; justify-content: center; gap: 14px; } .zh2 .zp-desk { flex: 1; min-height: 360px; } .zh2 .zp-desk.is-wide { grid-template-columns: minmax(0, 1fr); }
    .zh2-two { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.1fr); gap: 48px; align-items: center; } .zh2-two > * { min-width: 0; } .zh2-narrow { max-width: 760px; margin: 0 auto; } .st.zh2 .zp-side .st-p { max-width: none; }
    .zh2-steps { display: flex; align-items: center; gap: 22px; width: 100%; } .zh2-steps ol { display: flex; flex: 1; gap: 8px; margin: 0; padding: 0; list-style: none; } .zh2-steps li { display: flex; flex: 1; align-items: center; gap: 9px; min-width: 0; padding: 6px 12px 6px 6px; border-radius: 99px; background: #F1F6F4; font: 700 15px/1.2 "Manrope", "Open Sans", sans-serif; color: #44564F; }
    .zh2-steps i { display: grid; place-items: center; flex: none; width: 28px; height: 28px; border-radius: 99px; background: #fff; font: 800 14.5px/1 "Manrope", "Open Sans", sans-serif; color: #33443E; } .zh2-steps .is-now { background: #0F2A22; color: #fff; } .zh2-steps .is-past { background: #DDF6EC; color: #016950; } .zh2-steps .is-past > i { background: #00805F; color: #fff; }
    .zh2-back { padding: 8px 15px; border: 2px solid #CFE0DA; border-radius: 99px; background: #fff; font: 700 15px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; white-space: nowrap; cursor: pointer; } .zh2-back:hover, .zh2-back:focus-visible { border-color: #00A47D; }
    .st .zh2-foot { display: flex; align-items: center; justify-content: center; gap: 9px; width: 100%; margin: 0; padding: 8px 18px; border-radius: 99px; background: #FFF6DD; font-size: 16px; line-height: 1.35; color: #2B2412; } .zh2-foot img { width: 22px; height: 22px; }
    .zh2-rows { display: grid; gap: 7px; margin: 0 0 14px; } .zh2-rows > div { display: flex; align-items: center; justify-content: space-between; gap: 16px; min-height: 54px; padding: 6px 20px 6px 16px; border-radius: 18px; background: #F4F9F7; animation: zh2-in .4s ease; } @keyframes zh2-in { from { opacity: 0; transform: translateY(10px); } } .zh2-rows .is-all { background: #FFF1C9; }
    .zh2-rows dt { display: flex; align-items: center; gap: 13px; margin: 0; font: 600 16.5px/1.3 "Open Sans", sans-serif; color: #33443E; } .zh2-rows dt img { width: 36px; height: 36px; } .zh2-rows dt b { font: 800 17px/1.25 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zh2-rows dd { margin: 0; font: 800 23px/1.15 "Manrope", "Open Sans", sans-serif; color: #0F2A22; white-space: nowrap; }
    .zh2-rows.is-order { gap: 5px; } .zh2-rows.is-order > div { min-height: 40px; animation: none; } .zh2-rows.is-order dd { font-size: 18px; text-align: right; white-space: normal; }
    .st .zh2-so { margin: 0 0 14px; font: 700 18px/1.4 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zh2-case > img { width: 104px; height: 104px; margin-bottom: 12px; object-fit: contain; }
    .zh2 .is-out { opacity: .55; text-decoration: line-through; } .st .zp-side .zh2-why { margin-top: 12px; } .st .zp-side .zh2-why.is-no { background: #FFF1D6; color: #4A3000; box-shadow: none; } .st.zh2 .zp-asks { margin-bottom: 12px; font-size: 21px; line-height: 1.25; }
    .zh2-cards { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; } .zh2-card { display: grid; grid-template-columns: 62px minmax(0, 1fr) auto; gap: 1px 14px; align-items: center; min-height: 104px; padding: 12px 16px; border: 3px solid #DCE8E4; border-radius: 24px; background: linear-gradient(170deg, #E6F4FD, #F2FBF6); text-align: left; color: #33443E; cursor: pointer; transition: transform .15s, border-color .15s; } .zh2-card:hover, .zh2-card:focus-visible { border-color: #00A47D; transform: translateY(-2px); } .zh2-card.is-mine { border-color: #00A47D; background: #DDF6EC; }
    .zh2-card img { grid-row: span 2; width: 62px; height: 62px; object-fit: contain; } .zh2-card b { align-self: end; font: 800 18px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zh2-card span:not([class]) { grid-column: 2; align-self: start; font-size: 15px; line-height: 1.3; } .zh2-card i { grid-column: 3; grid-row: 1 / span 2; font: 800 21px/1 "Manrope", "Open Sans", sans-serif; color: #016950; white-space: nowrap; }
    .zh2-idea { margin: 0 0 12px; padding: 13px 18px; border-radius: 20px; background: #E6F4FD; } .zh2-idea b { font: 800 16px/1.3 "Manrope", "Open Sans", sans-serif; color: #0F4C75; } .st .zh2-idea p { margin: 2px 0 0; font-size: 16px; line-height: 1.4; color: #14303F; }
    .is-hybrid .zh2-steps li { font-size: 13.5px; } .is-hybrid .zh2-card { min-height: 96px; padding: 8px 12px; } .is-hybrid .zh2-card img { width: 50px; height: 50px; } .is-hybrid .zh2-card { grid-template-columns: 50px minmax(0, 1fr) auto; } .is-hybrid .zh2-card b { font-size: 16px; } .is-hybrid .zh2-rows > div { min-height: 46px; } .is-hybrid .zh2-rows.is-order > div { min-height: 38px; padding-block: 3px; } .is-hybrid .zh2-case > img { width: 78px; height: 78px; } .st.is-hybrid .zp-asks { font-size: 18px; } .st.is-hybrid .zh2-foot { font-size: 14.5px; }
    @media (min-width: 901px) { .zh2.is-hybrid .zp-desk { min-height: 338px; } }
    @media (max-width: 900px) {
        .zh2 .st-part { gap: 11px; justify-content: flex-start; } .zh2 .zp-desk { flex: none; min-height: 0; } .zh2-two { grid-template-columns: minmax(0, 1fr); gap: 14px; } .zh2-steps { gap: 8px; } .zh2-steps ol { gap: 3px; justify-content: flex-end; min-width: 0; } .zh2-steps li { flex: none; gap: 6px; padding: 2px; font-size: 13.5px; } .zh2-steps li:not(.is-now) span { display: none; } .zh2-steps li.is-now { padding-right: 10px; } .zh2-steps i { width: 22px; height: 22px; font-size: 12.5px; } .zh2-back { padding: 6px 11px; font-size: 14px; }
        .st .zh2-foot { justify-content: flex-start; padding: 8px 12px; border-radius: 16px; font-size: 14.5px; } .zh2-cards { grid-template-columns: minmax(0, 1fr); gap: 7px; } .zh2-card, .is-hybrid .zh2-card { grid-template-columns: 42px minmax(0, 1fr) auto; min-height: 0; padding: 7px 13px; border-radius: 18px; } .zh2-card img, .is-hybrid .zh2-card img { width: 42px; height: 42px; } .zh2-card b { font-size: 16px; } .zh2-card span:not([class]) { font-size: 14px; } .zh2-card i { font-size: 18px; }
        .zh2-rows > div { min-height: 46px; padding: 5px 13px; } .zh2-rows dd { font-size: 19px; } .zh2-rows.is-order dd { font-size: 16px; } .zh2-rows dt, .zh2-rows dt b { font-size: 15px; } .zh2-case { display: grid; grid-template-columns: 50px minmax(0, 1fr); gap: 0 12px; align-items: center; } .zh2-case > img, .is-hybrid .zh2-case > img { width: 50px; height: 50px; margin: 0; } .zh2-case .st-p { grid-column: span 2; } .st.zh2 .zp-asks { font-size: 18px; }
    }
    @media (prefers-reduced-motion: reduce) { .zh2-rows > div { animation: none; } .zh2-card { transition: none; } }
</style>
<script>
    window.zhMonthly = function (cfg) {
        const steps = Object.values(cfg.steps), order = ['start', ...steps.flat()];
        return {
            ...zpDesk(cfg), screen: 'start', lines: 0, taken: [], option: cfg.now, busy: false, failed: false, result: '',
            go() { this.screen = order[order.indexOf(this.screen) + 1]; this.failed = false; this.settle(); },
            back() { this.screen = order[order.indexOf(this.screen) - 1]; this.failed = false; this.settle(); },
            step() { return steps.findIndex((some) => some.includes(this.screen)); },
            price() { return cfg.prices[this.option]; },
            right() { return this.taken.includes(cfg.ask[1]); },
            /** A wrong answer says why and goes away; the keyboard stays in the activity. */
            answer(one) { this.taken.push(one); const side = this.$refs.side; this.$nextTick(() => { side.focus({ preventScroll: true }); side.querySelector('.zh2-why')?.scrollIntoView({ block: 'nearest' }); }); },
            /** The bank gets the order, and says what has happened with it. */
            async order() {
                this.busy = true; this.failed = false;
                try {
                    const answer = await fetch(@js(route('holistonomy.order')), { method: 'POST', headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }, body: JSON.stringify({ option: this.option }) });
                    if (!answer.ok) throw new Error(answer.status);
                    const state = await answer.json();
                    this.result = state.result;
                    this.go();
                    zgState(state);
                } catch (e) { this.failed = true; }
                this.busy = false;
            },
        };
    };
</script>
@endsection
