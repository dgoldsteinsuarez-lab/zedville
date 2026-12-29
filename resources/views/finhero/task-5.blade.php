@extends('layouts.profile')

@section('title', __('savings_check.title'))

{{-- FinHero Task 5, "How much have I saved?" (Daniel, 2026-11-04: in the Intermediate "una tarea de reflexión sobre
     cuánto ha podido ahorrar, simple"; 2026-12-29: "¿cómo comprobar si está ahorrando o cuánto ... si ya no se aplica la
     regla de 20/30/50?"): the student's own months in a chart, a question about saving that is another one each month, and
     the share they put aside, with what it leaves them. The numbers and the questions are in App\Support\SavingsCheck.
     The end records the task (finhero.task-complete) and its points. Below the Intermediate the share isn't theirs to
     choose, so whoever opens it there ends with the question. --}}
@section('content')
@include('partials.story')
@include('education.holistonomy._desk')
@php
    $user = auth()->user();
    $account = \App\Models\BankAccount::where('student_id', $user->id)->first();
    $check = \App\Support\SavingsCheck::of($user, $account);
    $ask = $check['ask'];
    $usual = \App\Services\FinancialFreedom::usual($user->id);
    $open = $account && \App\Services\SavingsLedger::isOpen($account, 'emergency');
    $cfg = ['right' => $ask['right'], 'shares' => $check['shares'], 'share' => (int) round($check['share'] ?? 0), 'key' => $activityKey];
@endphp
<div @class(['st zp zsc', 'is-hybrid' => \App\Support\Hybrid::on()]) x-data="zscCheck(@js($cfg))">
    <header class="zsc-top">
        <h1><span aria-hidden="true">🐷</span> {{ __('savings_check.title') }}</h1>
        <p>@include('finhero._pisa-level')</p>
        <span class="zsc-steps" aria-hidden="true"><template x-for="one in steps"><i :class="{ 'is-on': steps.indexOf(one) <= steps.indexOf(step) || step === 'end' }"></i></template></span>
    </header>

    {{-- 1. the student's own months --}}
    <section class="zp-desk" data-step="months" x-show="step === 'months'">
        <div class="zsc-card">
            <h2>{{ __('bank_ui.saver_title') }}</h2>
            @if ($check['months'])
                @include('partials.saved-months', ['months' => $check['months'], 'share' => $check['share']])
            @endif
        </div>
        <div class="zp-side" tabindex="-1">
            <p class="zp-asks">{!! $check['now']['title'] !!}</p>
            <p class="zsc-amount">{{ $check['now']['amount'] }}</p>
            @if ($check['now']['percent'])<p class="zsc-line"><b>{!! $check['now']['percent'] !!}</b></p>@endif
            @if ($check['now']['says'])<p class="zsc-line">{!! $check['now']['says'] !!}</p>@endif
            @if ($check['shares'])<p class="zsc-line zsc-free">{{ __('savings_check.free') }}</p>@endif
            <div class="zg-buttons"><button type="button" class="st-btn" @click="go('ask')">{{ __('savings_check.go') }}</button></div>
        </div>
    </section>

    {{-- 2. the question of the month: guess first, then the drawing says --}}
    <section class="zp-desk" data-step="ask" x-show="step === 'ask'" x-cloak>
        <div @class(['zsc-card zsc-draw', 'is-few' => count($ask['rows']) < 5]) :class="{ 'is-told': picked !== null }">
            <header><img src="{{ $ask['picture'] }}" alt="" width="92" height="92"><h2>{!! $ask['chart'] !!}</h2></header>
            @if ($ask['dots'])
                <div class="zsc-dots" aria-hidden="true">@for ($i = 0; $i < 100; $i++)<i @class(['is-one' => $i < $ask['dots']]) style="--i: {{ $i }}"></i>@endfor</div>
            @else
                <dl class="zsc-rows"@if ($ask['mark']) style="--mark: {{ $ask['mark']['at'] / 100 }}"@endif>
                    @if ($ask['mark'])<div class="zsc-mark" aria-hidden="true"><dt></dt><dd><img src="{{ $ask['mark']['icon'] }}" alt=""></dd></div>@endif
                    @foreach ($ask['rows'] as $row)
                        <div @class(['is-asked' => $row['seen'] === null, 'is-later' => $row['seen'] === false])>
                            <dt>{!! $row['name'] !!}</dt>
                            <dd><span class="zsc-bar" aria-hidden="true">@foreach ($row['parts'] as [$size, $colour])<i class="is-{{ $colour }}" style="--w: {{ round($size / 100, 4) }}"></i>@endforeach</span><b>{!! $row['says'] !!}</b><em aria-hidden="true">?</em></dd>
                        </div>
                    @endforeach
                </dl>
                @if ($ask['legend'])<p class="zsc-legend"><i class="is-plain" aria-hidden="true"></i><span>{!! $ask['legend'][0] !!}</span><i class="is-own" aria-hidden="true"></i><span>{!! $ask['legend'][1] !!}</span></p>@endif
            @endif
        </div>
        <div class="zp-side" tabindex="-1">
            <p class="st-kicker">{{ __('savings_check.kicker') }}</p>
            <h2 class="st-h">{!! $ask['q'] !!}</h2>
            <div class="zp-picks">
                @foreach ($ask['options'] as $i => $option)
                    <button type="button" class="st-choice" x-show="picked === null || picked === {{ $i }} || cfg.right === {{ $i }}" :disabled="picked !== null" :class="{ 'is-right': picked !== null && cfg.right === {{ $i }}, 'is-picked': picked === {{ $i }} }" @click="pick({{ $i }})"><span>{!! $option !!}</span></button>
                @endforeach
            </div>
            <div x-show="picked !== null" x-cloak role="status">
                <p class="st-answer">{!! $ask['a'] !!}</p>
                @if ($ask['then'])<p class="zsc-line">{!! $ask['then'] !!}</p>@endif
                @if ($ask['source'])<p class="st-note"><a href="{{ $ask['source'][1] }}" target="_blank" rel="noopener">{{ $ask['source'][0] }}</a></p>@endif
                <div class="zg-buttons"><button type="button" class="st-btn" :disabled="busy" @click="{{ $check['shares'] ? "go('share')" : 'finish()' }}">{{ __('savings_check.go') }}</button></div>
            </div>
        </div>
    </section>

    @if ($check['shares'])
        {{-- 3. the share they put aside, and what it leaves them --}}
        <section class="zp-desk" data-step="share" x-show="step === 'share'" x-cloak>
            <div class="zsc-card zsc-pig"><img :src="mine.pig" alt="" width="400" height="318"><p x-html="mine.year"></p></div>
            <div class="zp-side" tabindex="-1">
                <h2 class="st-h" id="zsc-share">{{ __('savings_check.share_q') }}</h2>
                <div class="zsc-slide"><input type="range" class="st-range" min="0" max="{{ count($check['shares']) - 1 }}" step="1" x-model.number="at" aria-labelledby="zsc-share" :aria-valuetext="mine.says"><output x-text="mine.says"></output></div>
                <dl class="zsc-sum">
                    <dt>{{ __('savings_check.sum.salary') }}</dt><dd>{{ zeds(\App\Services\MonthEndPenaltyService::salary()) }}</dd>
                    <dt>{{ __('savings_check.sum.aside') }}</dt><dd x-text="mine.aside"></dd>
                    @if ($usual !== null)<dt>{{ __('savings_check.sum.usual') }}</dt><dd>−{{ zeds($usual) }}</dd>@endif
                    <dt class="is-total"><span x-show="!mine.short">{{ __('savings_check.sum.' . ($usual === null ? 'rest' : 'left')) }}</span><span x-show="mine.short" x-cloak>{{ __('savings_check.sum.short') }}</span></dt><dd class="is-total" :class="{ 'is-short': mine.short }" x-text="mine.left"></dd>
                </dl>
                <p class="zsc-failed" role="alert" x-show="failed" x-cloak>{{ __('learning.not_saved') }}</p>
                <div class="zg-buttons"><button type="button" class="st-btn" :disabled="busy" @click="save()" x-html="mine.button"></button></div>
            </div>
        </section>
    @endif

    <section class="zp-desk" data-step="end" x-show="step === 'end'" x-cloak>
        <div class="zsc-card zsc-pig"><img @if ($check['shares']) :src="mine.pig" @else src="{{ \App\Services\PiggyBanks::image('saved', 50) }}" @endif alt="" width="400" height="318"></div>
        <div class="zp-side" tabindex="-1">
            @if ($check['shares'])
                <h2 class="st-h zp-big" x-html="mine.done"></h2>
                @if ($open)<p class="st-p" x-show="mine.day" x-html="mine.day"></p>@else<p class="st-p">{{ __('savings_check.closed') }} <a href="{{ route('bank.index') }}">{{ __('savings_check.to_bank') }}</a></p>@endif
                <p class="st-p">{{ __('savings_check.later') }}</p>
            @else
                <h2 class="st-h zp-big">{{ __('learning.done') }}</h2>
            @endif
            <p class="st-p">{{ __('savings_check.next') }}</p>
            <div class="zg-buttons">@include('partials.finish', ['inline' => true])</div>
        </div>
    </section>
</div>

<style>
    .zsc-top { display: flex; align-items: center; gap: 14px; min-height: 38px; margin: -52px 0 14px 118px; } .zsc-top h1 { margin: 0; font: 800 25px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; text-transform: none; } .zsc-top p { margin: 0; }
    .zsc-steps { display: flex; gap: 6px; margin-left: auto; } .zsc-steps i { width: 34px; height: 7px; border-radius: 9px; background: #D5E3DE; transition: background .3s; } .zsc-steps i.is-on { background: #00A47D; }
    .zsc-card { padding: 20px 24px; border: 1px solid #D9E4E0; border-radius: 26px; background: #fff; box-shadow: 0 20px 44px -32px rgba(15, 42, 34, .6); } .st .zsc-card > h2 { margin: 0 0 12px; font: 800 19px/1.3 "Manrope", "Open Sans", sans-serif; color: #0F2A22; text-transform: none; } .zsc-card .zsm { --tall: 280px; }
    .zsc-amount { margin: 0 0 8px; font: 800 50px/1.05 "Manrope", "Open Sans", sans-serif; letter-spacing: -.02em; color: #0F2A22; } .zsc-line { margin: 0 0 8px; font-size: 18px; line-height: 1.4; color: #33443E; } .zsc-line b { color: #0F2A22; } .zsc-free { margin-top: 14px; padding-top: 14px; border-top: 1px solid #D9E4E0; }
    .zsc .zp-side .st-h:not(.zp-big) { font-size: 25px; } .zsc .zp-side .zp-big { font-size: 34px; } .zsc .zp-side .st-kicker { margin-bottom: 9px; } .zsc .zp-picks { margin-bottom: 14px; } .zsc .zp-picks .st-choice { min-height: 54px; } .zsc .st-choice.is-right > span::after { content: " ✓"; color: #016950; } .zsc .zp-side .st-note a { color: #016950; text-decoration: underline; }
    [data-step="ask"].zp-desk { align-items: start; padding-top: 6px; }
    /* the drawing of a question: a bar for each thing, with a "?" on what isn't told yet */
    .zsc-draw { --bar: 30px; padding: 0 0 24px; overflow: hidden; } .zsc-draw.is-few { --bar: 40px; } .zsc-draw > header { display: flex; align-items: center; gap: 16px; margin-bottom: 18px; padding: 12px 24px; background: linear-gradient(100deg, #DDF2FF, #E6F8EC 75%); } .zsc-draw > header img { width: 92px; height: 92px; object-fit: contain; } .st .zsc-draw > header h2 { margin: 0; font: 800 21px/1.25 "Manrope", "Open Sans", sans-serif; color: #0F2A22; text-transform: none; } .zsc-draw > :not(header) { margin-left: 24px; margin-right: 24px; }
    .zsc-rows { display: grid; grid-template-columns: fit-content(46%) minmax(0, 1fr); gap: 12px 14px; align-items: center; margin: 0; } .zsc-rows > div { display: contents; } .zsc-rows dt { font: 700 16px/1.3 "Open Sans", sans-serif; color: #33443E; } .zsc-rows dd { position: relative; display: flex; align-items: center; gap: 10px; min-width: 0; min-height: var(--bar); margin: 0; container-type: inline-size; }
    .zsc-bar { display: flex; gap: 2px; } .zsc-bar i { width: calc((100cqw - 122px) * var(--w)); min-width: 4px; height: var(--bar); background: #A9C4BB; transition: width .9s cubic-bezier(.2, .8, .2, 1); } .zsc-bar i:last-child { border-radius: 0 8px 8px 0; } .zsc-bar i.is-own { background: #00A47D; } .zsc-bar i.is-under { background: #C2571A; }
    .zsc-rows dd b { font: 800 18px/1.1 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zsc-rows em { display: none; width: calc(100cqw - 122px); height: var(--bar); border: 2px dashed #8FA79E; border-radius: 0 8px 8px 0; font: 800 17px/calc(var(--bar) - 4px) "Manrope", "Open Sans", sans-serif; color: #44564F; text-align: center; }
    .zsc-card:not(.is-told) .is-later { display: none; } .zsc-card:not(.is-told) .is-asked :is(b, .zsc-bar) { display: none; } .zsc-card:not(.is-told) .is-asked em { display: block; } .is-told .is-asked i, .is-told .is-later i { animation: zsc-grow .9s cubic-bezier(.2, .8, .2, 1); } @keyframes zsc-grow { from { width: 0; } }
    .zsc-mark dd { min-height: 46px; } .zsc-mark img { position: absolute; left: calc((100cqw - 122px) * var(--mark)); bottom: 0; width: 46px; height: 46px; object-fit: contain; transform: translateX(-50%); } .zsc-rows[style] > div:not(.zsc-mark) dd::before { content: ""; position: absolute; z-index: 1; left: calc((100cqw - 122px) * var(--mark)); top: -6px; bottom: -6px; border-left: 2px dashed #44564F; }
    .zsc-legend { display: flex; flex-wrap: wrap; align-items: center; gap: 6px 9px; margin: 16px 0 0; font: 600 15px/1.3 "Open Sans", sans-serif; color: #33443E; } .zsc-legend i { width: 16px; height: 16px; border-radius: 4px; background: #A9C4BB; } .zsc-legend i.is-own { margin-left: 12px; background: #00A47D; }
    .zsc-dots { display: grid; grid-template-columns: repeat(20, minmax(0, 1fr)); gap: 9px; } .zsc-dots i { aspect-ratio: 1; border-radius: 50%; background: #C9D9D3; transition: background .3s; } .is-told .zsc-dots .is-one { background: #C2571A; transition-delay: calc(var(--i) * 25ms); }
    /* the share: the glass pig fills up and the sum says what is left */
    .zsc-pig { display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 380px; border: 0; background: linear-gradient(172deg, #DDF2FF, #E6F8EC 75%); } .zsc-pig img { width: min(100%, 400px); height: auto; mix-blend-mode: multiply; } .zsc-pig p { margin: 8px 0 0; font: 800 22px/1.25 "Manrope", "Open Sans", sans-serif; color: #0F2A22; text-align: center; }
    .zsc-slide { display: flex; align-items: center; gap: 18px; margin: 6px 0 16px; } .zsc-slide output { flex: none; min-width: 92px; font: 800 36px/1 "Manrope", "Open Sans", sans-serif; color: #0F2A22; text-align: right; } .zsc .st-range { background: linear-gradient(90deg, #D5EFE6, #00A47D); } .zsc .st-range::-webkit-slider-thumb { background: #00A47D; } .zsc .st-range::-moz-range-thumb { background: #00A47D; }
    .zsc-sum { display: grid; grid-template-columns: minmax(0, 1fr) auto; gap: 8px 0; margin: 0; font-size: 17px; line-height: 1.35; color: #33443E; } .zsc-sum dt, .zsc-sum dd { margin: 0; font-weight: 400; } .zsc-sum dd { font-weight: 700; color: #0F2A22; text-align: right; font-variant-numeric: tabular-nums; white-space: nowrap; } .zsc-sum .is-total { padding-top: 9px; border-top: 2px solid #0F2A22; font: 800 20px/1.3 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zsc-sum .is-short { color: #A2400C; }
    .zsc .zg-buttons { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 18px; } .zsc-failed { margin: 12px 0 0; font-weight: 700; color: #8E1F25; } .zsc .zp-side .st-p a { font-weight: 700; color: #016950; text-decoration: underline; }
    .zsc.is-hybrid .zsc-top h1 { font-size: 21px; } .zsc.is-hybrid .zp-side .st-h:not(.zp-big) { font-size: 20px; } .zsc.is-hybrid .zsc-line { font-size: 16.5px; } .zsc.is-hybrid .zsc-rows dt { font-size: 15px; }
    @media (max-width: 900px) {
        .zsc-top { flex-wrap: wrap; gap: 8px 12px; margin: 0 0 12px; } .zsc-top h1 { font-size: 21px; } .zsc-card { padding: 14px 14px 16px; border-radius: 20px; } .zsc-draw, .zsc-draw.is-few { --bar: 24px; padding: 0 0 16px; } .zsc-draw > header { gap: 12px; margin-bottom: 12px; padding: 8px 14px; } .zsc-draw > header img { width: 54px; height: 54px; } .st .zsc-draw > header h2 { font-size: 17px; } .zsc-draw > :not(header) { margin-left: 14px; margin-right: 14px; } .zsc-card .zsm { --tall: 200px; } .zsc-amount { font-size: 38px; } .zsc-line { font-size: 16px; } .zsc .zp-side .st-h:not(.zp-big) { font-size: 21px; } .zsc .zp-side .zp-big { font-size: 26px; }
        .zsc-rows { gap: 8px 10px; } .zsc-rows dt { font-size: 14px; } .zsc-bar i { width: calc((100cqw - 92px) * var(--w)); } .zsc-rows em { width: calc(100cqw - 92px); } .zsc-rows dd b { font-size: 15px; } .zsc-mark dd { height: 40px; } .zsc-mark img, .zsc-rows[style] > div:not(.zsc-mark) dd::before { left: calc((100cqw - 92px) * var(--mark)); } .zsc-dots { gap: 5px; }
        .zsc-pig { min-height: 0; } .zsc-pig img { width: 190px; } .zsc-pig p { font-size: 18px; } .zsc-slide output { min-width: 74px; font-size: 28px; } .zsc-sum { font-size: 16px; }
    }
    @media (prefers-reduced-motion: reduce) { .zsc-bar i, .zsc-dots i { transition: none !important; animation: none !important; } }
</style>
<script>
    function zscCheck(cfg) {
        const post = (url, body) => fetch(url, { method: 'POST', headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': @js(csrf_token()) }, body: JSON.stringify(body) });
        return {
            cfg, step: 'months', steps: cfg.shares.length ? ['months', 'ask', 'share'] : ['months', 'ask'], picked: null, busy: false, failed: false,
            at: Math.max(0, cfg.shares.findIndex((one) => one.percent === cfg.share)),
            /** The share the slider is on. */
            get mine() { return cfg.shares[this.at] ?? {}; },
            /** The pigs come while the student reads the first screen. */
            init() { addEventListener('load', () => cfg.shares.forEach((one) => { new Image().src = one.pig; })); },
            go(step) { this.step = step; this.settle(); },
            pick(i) { this.picked ??= i; this.settle(); },
            /** The keyboard goes on from what has just come up. */
            settle() { this.$nextTick(() => { this.$root.querySelector(`[data-step="${this.step}"] .zp-side`).focus({ preventScroll: true }); if (innerWidth < 900 && this.step !== 'ask') document.querySelector('.zv-main')?.scrollTo({ top: 0 }); }); },
            /** The share for the next salary, and with it the task is done. */
            async save() {
                this.busy = true;
                const saved = await post(@js(route('bank.fund_percent')), { percent: this.mine.percent }).catch(() => null);
                this.failed = !saved?.ok;
                if (this.failed) this.busy = false; else await this.finish();
            },
            /** The task's points, then the task done (the board and the calendar). */
            async finish() {
                this.busy = true;
                await post(@js(route('finhero.save-points')), { source_key: cfg.key + '_question_1', approach: 0 }).catch(() => {});
                await post(@js(route('finhero.task-complete')), { activity_key: cfg.key }).catch(() => {});
                this.busy = false;
                this.go('end');
            },
        };
    }
</script>
@endsection
