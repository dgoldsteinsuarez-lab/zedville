@extends('layouts.profile')

@section('title', __('invest.title'))
@section('no_page_back', '1')

{{-- The bank's «Invest» tab (InvestController; Daniel, 2026-12-29): the piece of news that moves the prices now, the seven
     baskets - six invented companies and gold - with the student's ten eggs, and under them what they are worth, whether
     they are spread and how much more could be invested. The same baskets are where the eggs are put, for practice or
     with real zeds. A basket opens with what the company does, a year of its price and the way to sell. --}}
@section('content')
@php
    use App\Services\Investments;
    use App\Support\Hybrid;
    use App\Support\MarketNews;
    use App\Support\Money;
    $t = fn ($key, $with = []) => __('invest.' . $key, $with);
    // numbers the page writes itself: #a an amount, #n how many; in the English of whoever reads two languages, #en:a
    $amount = fn ($locale) => $locale === app()->getLocale() ? '#a' : '#en:a';
    $js = fn ($key, $with = []) => Hybrid::fragment(e(__('invest.' . $key, $with)));
    $way = fn (float $n) => abs($n) < .05 ? 'is-flat' : ($n > 0 ? 'is-up' : 'is-down');
    $move = fn (float $n) => (abs($n) < .05 ? '' : ($n > 0 ? '▲ ' : '▼ ')) . Money::percent(abs($n) / 100);
    $day = fn ($date) => fn ($locale) => $date->copy()->locale($locale)->shortDay();
    $has = (bool) $basket['places'];
    $eggs = array_filter($basket['eggs']);
    $can = $offered && $room['ready'] && $room['room'] > 0;
    $accounts = array_filter($room['accounts'], fn ($one) => $one['most'] >= Investments::LEAST);
    $locked = collect($room['accounts'])->pluck('lock')->filter()->first();
    // the question everybody asks has its answer in a game, not in a basket (App\Support\Bubble)
    $crypto = '<a href="' . route('holistonomy.game', 'bubble') . '">' . e($t('crypto')) . '</a>';
    $names = ['emergency' => __('bank_ui.emergency'), 'current' => __('bank_ui.current'), 'zd_savings' => 'Zed Directo'];
    $config = [
        'places' => array_keys($places),
        'eggs' => $eggs ?: MarketNews::EXAMPLE,
        'own' => $eggs,
        'money' => Money::style(),
        'english' => Money::style('en'),
        'accounts' => array_map(fn ($one) => $one['most'], $accounts),
        'least' => Investments::LEAST,
        'practice' => Investments::PRACTICE,
        'worth' => $basket['value'],
        'fee' => Investments::FEE,
        'baskets' => collect(range(0, 10))->map(fn ($n) => \App\Support\PlacePicture::url('invest', "basket-$n"))->all(),
        'charts' => array_map(fn ($one) => $one->chart, $places),
        'titles' => collect(\App\Support\Market::STORIES)->keys()->mapWithKeys(fn ($story) => [$story => Hybrid::plain($t("stories.$story.title"))])->all(),
        'locale' => app()->getLocale(),
        'texts' => ['left' => $js('eggs_left', ['n' => '#n']), 'left_one' => $js('eggs_left_one'), 'done' => $js('eggs_done'), 'say' => $js('eggs_say', ['amount' => $amount]),
            'confirm' => $js('confirm', ['amount' => $amount])]
            + collect($places)->keys()->mapWithKeys(fn ($place) => ["heavy.$place" => $js('heavy', ['place' => MarketNews::place($place)])])->all(),
    ];
@endphp
@include('bank.invest._styles')
<div class="zb-page zx{{ Hybrid::on() ? ' is-hybrid' : '' }}" x-data="zxMarket(@js($config))" @keydown.escape.window="open && (open = null)">
    @include('bank.partials.nav')

    {{-- what is happening in the economy --}}
    <a class="zx-news" href="{{ route('invest.news') }}" x-show="!mode">
        <img src="{{ $now->picture }}" alt="" width="1280" height="720">
        <span class="zx-news-text"><small>{{ $t($now->pace === 'quarter' ? 'news_quarter' : 'news_month') }}</small><b>{{ $t("stories.{$now->story}.title") }}</b></span>
        <span class="zx-sit is-{{ $now->situation }}">{{ $t("situations.{$now->situation}") }}</span>
        <span class="zx-news-go"><b>{{ in_array($now->piece, $seen, true) ? '✓ ' . $t('news_seen') : $t('news_see') }}</b><small>{{ $t('next_news', ['date' => $day($now->next)]) }}</small></span>
    </a>

    {{-- ten eggs to put in the baskets --}}
    <div class="zx-tray" x-show="mode" x-cloak role="status">
        <div><h2>{{ $t('eggs') }}</h2><p x-html="text('say', { a: both(each()) })"></p></div>
        <span class="zx-loose" aria-hidden="true"><template x-for="n in 10" :key="n"><img src="{{ \App\Support\Icon::url('🥚') }}" alt="" :class="{ 'is-left': n <= left() }"></template></span>
        <span class="zx-left" x-html="left() ? text(left() === 1 ? 'left_one' : 'left', { n: left() }) : text('done')"></span>
    </div>

    @include('bank.invest._baskets', ['panel' => true])

    {{-- how they are doing --}}
    <div class="zx-foot" x-show="!mode">
        <section class="zx-box">
            @if ($practice)
                <h2 class="zx-tag">{{ $t('practice') }}</h2>
                @if ($has)
                    <p class="zx-worth"><b>{{ zeds($basket['value']) }}</b> <span class="zx-move {{ $way($basket['gain'] / max(1, $basket['cost']) * 100) }}">{{ $move(100 * $basket['gain'] / max(1, $basket['cost'])) }}</span></p>
                    <p>{{ $t('practice_say', ['amount' => Money::said(Investments::PRACTICE)]) }}</p>
                    <button type="button" class="whiteBtn" @click="begin('practice')">{{ $t('practice_move') }}</button>
                @else
                    <p class="zx-worth">{{ $t('practice_none') }}</p>
                    <a class="themeBtn" href="{{ route('invest.start') }}">{{ __('learning.names.invest-start') }}</a>
                @endif
            @else
                <h2 class="zx-tag">{{ $t('worth') }}</h2>
                <p class="zx-worth"><b>{{ zeds($basket['value']) }}</b></p>
                <p><span class="zx-move {{ $way($basket['gain']) }}">{{ $t('since', ['change' => Money::said($basket['gain'], true)]) }}</span></p>
                <p>{{ $t('dividends', ['amount' => Money::said($basket['dividends'])]) }}</p>
            @endif
        </section>

        <section class="zx-box">
            @if ($has)
                @php $state = $basket['spread'] ? 'spread' : ($basket['heavy'] && $basket['baskets'] >= Investments::BASKETS ? 'heavy' : 'few'); @endphp
                <span class="zx-mark {{ $state === 'spread' ? 'is-good' : 'is-so' }}" aria-hidden="true">{{ $state === 'spread' ? '✓' : '!' }}</span>
                <h2>{{ $state === 'heavy' ? $t('heavy', ['place' => MarketNews::place($basket['heavy'])]) : ($state === 'few' ? ($basket['baskets'] === 1 ? $t('few_one') : $t('few', ['n' => $basket['baskets']])) : $t('spread')) }}</h2>
                <p>{{ match (true) {
                    $state === 'heavy' => $t('heavy_say', ['n' => Investments::MOST]),
                    $state === 'few' => $t('few_say', ['n' => Investments::BASKETS]),
                    !$practice && $now->payday->isFuture() && $basket['value'] >= Investments::PRIZE_FROM => $t('spread_say', ['date' => $day($now->payday), 'amount' => Money::said(Investments::PRIZE[$now->pace])]),
                    default => $t('spread_say_plain'),
                } }}</p>
                @unless (Hybrid::on())<p class="zx-dim">{{ $t('egg_is_now') }}</p>@endunless
            @else
                <p class="zx-note">{{ $t('game_note') }} {!! $crypto !!}</p>
            @endif
        </section>

        <section class="zx-box">
            @if ($can && $accounts)
                <h2>{{ $t('up_to', ['amount' => Money::said(max(array_column($accounts, 'most')))]) }}</h2>
                @unless (Hybrid::on())<p>{{ $t('up_to_say') }}</p>@endunless
                <button type="button" class="themeBtn" @click="begin('real')">{{ $t($practice ? 'invest' : 'invest_more') }}</button>
            @elseif ($offered && !$room['ready'])
                <h2>{{ $t('fund') }}</h2>
                <span class="zx-fund" aria-hidden="true"><i style="width: {{ round(100 * min(1, $room['savings'] / max(1, $room['month']))) }}%"></i></span>
                <p>{{ $t('fund_say', ['have' => Money::said($room['savings']), 'need' => Money::said($room['month'])]) }}</p>
                <p><strong>{{ $t('fund_missing', ['amount' => Money::said($room['missing'])]) }}</strong></p>
            @elseif ($offered)
                <h2>{{ $t($room['limit'] < Investments::LEAST ? 'small_room' : 'full') }}</h2>
                <p>{{ $can && $locked ? __('flash.' . $locked) : ($room['limit'] < Investments::LEAST ? $t('small_room_say', ['least' => Money::said(Investments::LEAST)]) : $t('full_say')) }}</p>
            @endif
        </section>
    </div>

    {{-- the practice basket is changed at today's prices --}}
    <form class="zx-foot is-form" x-show="mode === 'practice'" x-cloak method="POST" action="{{ route('invest.practise') }}">
        @csrf
        @foreach ($places as $place => $one)<input type="hidden" name="eggs[{{ $place }}]" :value="eggs.{{ $place }}">@endforeach
        <p class="zx-warn" x-html="warning()" x-show="warning()"></p>
        <div class="zx-end"><button type="button" class="whiteBtn" @click="mode = null">{{ $t('cancel') }}</button><button class="themeBtn" :disabled="left() > 0">{{ $t('confirm_practice') }}</button></div>
    </form>

    @if ($can && $accounts)
        <form class="zx-foot is-form" x-show="mode === 'real'" x-cloak method="POST" action="{{ route('invest.buy') }}">
            @csrf
            @foreach ($places as $place => $one)<input type="hidden" name="eggs[{{ $place }}]" :value="eggs.{{ $place }}">@endforeach
            <input type="hidden" name="amount" :value="amount">
            <fieldset><legend>{{ $t('how_much') }}</legend><div class="zx-amounts"><template x-for="one in amounts()" :key="one"><button type="button" :class="{ 'is-on': amount === one }" :aria-pressed="amount === one" @click="amount = one" x-text="zeds(one)"></button></template></div></fieldset>
            <div class="zx-from"><label for="zx-from">{{ $t('from') }}</label><select id="zx-from" name="from" class="form-control" x-model="from" @change="fit()">@foreach ($accounts as $key => $one)<option value="{{ $key }}">{{ Hybrid::plain($names[$key]) }} · {{ zeds($one['balance']) }}</option>@endforeach</select></div>
            <p class="zx-warn"><span x-html="warning() || @js(Hybrid::fragment(e($t('can_fall'))))"></span></p>
            <div class="zx-end"><button type="button" class="whiteBtn" @click="mode = null">{{ $t('cancel') }}</button><button class="themeBtn" :disabled="left() > 0"><span x-html="text('confirm', { a: both(amount) })"></span></button><small>{{ $t('fee', ['fee' => Money::said(Investments::FEE)]) }}</small></div>
        </form>
    @endif
    @if ($has)<p class="zx-note zx-below" x-show="!mode">{{ $t('game_note') }} {!! $crypto !!}</p>@endif

    {{-- a basket, opened --}}
    @foreach ($places as $place => $one)
        <template x-if="open === '{{ $place }}'">
            <div class="zx-over" @click.self="open = null" x-init="$nextTick(() => { $refs.panel.focus(); draw($refs.chart, '{{ $place }}'); })">
                <section class="zx-panel" role="dialog" aria-modal="true" aria-labelledby="zx-panel-name" tabindex="-1" x-ref="panel">
                    <button type="button" class="zx-close" @click="open = null" aria-label="{{ Hybrid::plain($t('close')) }}">×</button>
                    <div class="zx-about">
                        <h2 id="zx-panel-name"><img src="{{ $one->icon }}" alt=""> <span>{{ $t("places.$place") }}</span></h2>
                        <p>{{ $t("does.$place") }} {{ $t("feels.$place") }}</p>
                        <p><span class="zx-kind is-{{ $one->kind }}">{{ $t("kinds.{$one->kind}") }}</span><br>{{ $t("kind_says.{$one->kind}") }}</p>
                        <p class="zx-dim">{{ $one->dividend > 0 ? $t('dividend_year', ['amount' => Money::said($one->dividend)]) : $t('dividend_none') }}</p>
                        @if ($one->own && !$practice)
                            @php $own = $one->own; $gain = round($own['value'] - $own['cost'], 2); $units = round($own['units'], 2); $single = $units == 1 || ($units < 2 && app()->getLocale() === 'fr' && !Hybrid::on()); @endphp
                            <div class="zx-own" x-data="{ ask: null }">
                                <p><b>{{ $t(($place === 'gold' ? 'gram' : 'share') . ($single ? '_one' : 's'), ['n' => fn ($locale) => Money::number($units, $units == (int) $units ? 0 : 2, $locale)]) }}</b> · {{ $t('today', ['value' => Money::said($own['value'])]) }}@if (abs($gain) >= .01) <span class="zx-move {{ $way($gain) }}">{{ zeds($gain, true) }}</span>@endif</p>
                                <p class="zx-dim">{{ $t('paid', ['cost' => Money::said($own['cost'])]) }}</p>
                                <div class="zx-end" x-show="!ask"><button type="button" class="whiteBtn" @click="ask = 'half'">{{ $t('sell_half') }}</button><button type="button" class="whiteBtn" @click="ask = 'all'">{{ $t('sell_all') }}</button></div>
                                @foreach (['half' => .5, 'all' => 1] as $part => $of)
                                    <form method="POST" action="{{ route('invest.sell') }}" x-show="ask === '{{ $part }}'" x-cloak>
                                        @csrf
                                        <input type="hidden" name="place" value="{{ $place }}"><input type="hidden" name="part" value="{{ $part }}">
                                        <p><strong>{{ $t('sell_sure', ['amount' => Money::said(round($own['value'] * $of, 2))]) }}</strong> {{ $t('sell_fee', ['fee' => Money::said(Investments::FEE)]) }}</p>
                                        @if ($gain * $of <= -1)<p class="zx-warn">{{ $t('sell_loss', ['amount' => Money::said(-round($gain * $of, 2))]) }}</p>@endif
                                        <div class="zx-end"><button type="button" class="whiteBtn" @click="ask = null">{{ $t('sell_no') }}</button><button class="themeBtn">{{ $t('sell_yes') }}</button></div>
                                    </form>
                                @endforeach
                            </div>
                        @endif
                    </div>
                    <figure class="zx-chart">
                        @php $prices = array_column($one->chart['points'], 1); @endphp
                        <figcaption><b>{{ $t('last_year') }}</b> <span>{{ zeds($one->price) }} · {{ $t($place === 'gold' ? 'per_gram' : 'per_share') }}</span></figcaption>
                        <div class="zx-plot" x-ref="chart" role="img" aria-label="{{ Hybrid::plain($t('chart', ['place' => MarketNews::place($place), 'from' => Money::said($prices[0]), 'to' => Money::said(end($prices)), 'low' => Money::said(min($prices)), 'high' => Money::said(max($prices))])) }}"></div>
                    </figure>
                </section>
            </div>
        </template>
    @endforeach
</div>
<style>
    .zx .zb-top { margin-bottom: 14px; }
    /* the news */
    .zx-news { display: flex; align-items: center; gap: 16px; min-height: 84px; margin-bottom: 12px; padding: 9px 18px 9px 10px; border: 1px solid #D2DDDB; border-radius: 18px; background: #fff; color: var(--zx-ink); transition: border-color .15s, box-shadow .15s; } .zx-news:hover { border-color: #00A47D; box-shadow: 0 14px 26px -20px rgba(15, 42, 34, .6); }
    .zx-news > img { width: 117px; height: 66px; border-radius: 12px; object-fit: cover; flex: none; background: #E9F3F0; } .zx-news-text { flex: 1; min-width: 0; } .zx-news small { display: block; font: 700 13px/1.3 "Open Sans", sans-serif; color: #5E7069; } .zx-news-text b { display: block; font: 800 21px/1.2 "Manrope", "Open Sans", sans-serif; text-wrap: balance; }
    .zx-news-go { flex: none; text-align: right; } .zx-news-go b { font: 800 16px/1.3 "Manrope", "Open Sans", sans-serif; color: #016950; }
    .zx-tray { margin-bottom: 12px; }
    /* what they are worth, whether they are spread, how much more */
    .zx-foot { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px; margin-top: 12px; } .zx-box { position: relative; padding: 13px 18px 14px; border: 1px solid #D2DDDB; border-radius: 18px; background: #fff; } .zx-box:empty { display: none; } .zx-box p { margin: 4px 0 0; font-size: 15px; line-height: 1.4; } .zx .zx-box h2 { margin: 0; font: 800 17px/1.25 "Manrope", "Open Sans", sans-serif; color: var(--zx-ink); } .zx .zx-box h2.zx-tag { font-size: 14px; color: #44564F; }
    .zx .zx-worth { margin: 1px 0 0; font: 700 16px/1.35 "Open Sans", sans-serif; color: var(--zx-ink); } .zx-worth b { font: 800 29px/1.15 "Manrope", "Open Sans", sans-serif; font-variant-numeric: tabular-nums; } .zx .zx-dim { color: #5E7069; font-size: 14px; } .zx-box .whiteBtn, .zx-box .themeBtn { display: inline-block; margin-top: 9px; padding: 8px 17px; font-size: 15px; }
    .zx-box:has(.zx-mark) { padding-left: 58px; } .zx-mark { position: absolute; left: 16px; top: 14px; display: grid; place-items: center; width: 30px; height: 30px; border-radius: 99px; font: 800 17px/1 "Manrope", sans-serif; } .zx-mark.is-good { background: #D9F3E8; color: #017A5C; } .zx-mark.is-so { background: #FFE9B8; color: #7A4F00; }
    .zx-fund { display: block; height: 12px; margin: 8px 0 7px; border-radius: 99px; overflow: hidden; background: #E9EFED; } .zx-fund i { display: block; height: 100%; border-radius: 99px; background: #F59E0B; }
    .zx .zx-note { margin: 0; font-size: 14px; line-height: 1.4; color: #5E7069; } .zx .zx-note a { color: #016950; font-weight: 700; text-decoration: underline; } .zx .zx-below { margin-top: 9px; text-align: center; font-size: 13px; }
    /* how much and from where */
    .zx-foot.is-form { grid-template-columns: auto minmax(200px, 270px) minmax(0, 1fr) auto; align-items: end; gap: 12px 22px; padding: 14px 18px; border: 1px solid #D2DDDB; border-radius: 18px; background: #fff; } .zx-foot.is-form:has(> .zx-end:nth-last-child(1)):not(:has(fieldset)) { grid-template-columns: minmax(0, 1fr) auto; align-items: center; } .zx fieldset { margin: 0; padding: 0; border: 0; min-width: 0; } .zx legend, .zx-from label { margin: 0 0 7px; padding: 0; font: 800 15px/1.3 "Manrope", "Open Sans", sans-serif; color: var(--zx-ink); }
    .zx-amounts { display: flex; flex-wrap: wrap; gap: 7px; } .zx-amounts button { min-height: 44px; padding: 6px 15px; border: 2px solid #D2DDDB; border-radius: 13px; background: #fff; font: 800 16px/1.2 "Manrope", "Open Sans", sans-serif; color: var(--zx-ink); cursor: pointer; font-variant-numeric: tabular-nums; } .zx-amounts button:hover { border-color: #00A47D; } .zx-amounts button.is-on { border-color: #00A47D; background: #EAF9F3; }
    .zx .zx-warn { margin: 0; font-size: 15px; line-height: 1.4; color: #6B4300; } .zx-end { display: flex; flex-wrap: wrap; align-items: center; justify-content: flex-end; gap: 6px 9px; } .zx-end .whiteBtn, .zx-end .themeBtn { padding: 10px 19px; font-size: 16px; } .zx-end small { flex-basis: 100%; font-size: 13.5px; color: #5E7069; text-align: right; } .zx .themeBtn:disabled { opacity: .45; cursor: default; }
    /* a basket, opened */
    .zx-over { position: fixed; inset: 0; z-index: 60; display: grid; place-items: center; padding: 16px; background: rgba(15, 42, 34, .5); } .zx-panel { position: relative; display: grid; grid-template-columns: minmax(0, .85fr) minmax(0, 1fr); gap: 28px; width: min(980px, 100%); max-height: calc(100svh - 32px); overflow: auto; padding: 26px 30px; border-radius: 24px; background: #fff; outline: none; }
    .zx-close { position: absolute; right: 12px; top: 10px; z-index: 1; width: 40px; height: 40px; border: 0; border-radius: 99px; background: #EEF3F1; font: 700 24px/1 "Manrope", sans-serif; color: var(--zx-ink); cursor: pointer; } .zx-close:hover { background: #DDE8E4; }
    .zx .zx-about h2 { display: flex; align-items: center; gap: 11px; margin: 0 0 10px; font: 800 25px/1.2 "Manrope", "Open Sans", sans-serif; color: var(--zx-ink); } .zx-about h2 img { width: 44px; height: 44px; } .zx-about p { margin: 0 0 10px; font-size: 16px; line-height: 1.45; } .zx-about .zx-kind { font-size: 15px; }
    .zx-own { margin-top: 14px; padding: 13px 16px 15px; border-radius: 16px; background: #F1F8F5; } .zx-own p { margin: 0 0 6px; } .zx-own .zx-end { justify-content: flex-start; margin-top: 9px; } .zx-own .whiteBtn, .zx-own .themeBtn { padding: 8px 16px; font-size: 15px; }
    .zx-chart { min-width: 0; margin: 0; padding-top: 6px; } .zx-chart figcaption { display: flex; flex-wrap: wrap; gap: 3px 14px; align-items: baseline; padding-right: 46px; font: 700 15px/1.4 "Open Sans", sans-serif; color: #44564F; } .zx-chart figcaption b { font: 800 18px/1.3 "Manrope", "Open Sans", sans-serif; color: var(--zx-ink); }
    .zx-plot { position: relative; margin-top: 6px; } .zx-plot svg { display: block; width: 100%; height: auto; overflow: visible; touch-action: pan-y; } .zx-plot text { font: 600 13px "Open Sans", sans-serif; fill: #5E7069; } .zx-tip { position: absolute; z-index: 2; left: 0; top: 0; max-width: min(235px, 86%); padding: 7px 12px 8px; border-radius: 11px; background: #0F2A22; font: 600 13.5px/1.35 "Open Sans", sans-serif; color: #fff; pointer-events: none; } .zx-tip b { display: block; font: 800 16px/1.3 "Manrope", sans-serif; }
    .zx.is-hybrid .zx-news-text b { font-size: 18px; } .zx.is-hybrid .zx-box p { font-size: 14px; line-height: 1.32; } .zx.is-hybrid .zx-box h2 { font-size: 15px; } .zx.is-hybrid .zx-name { font-size: 14px; }
    .zx.is-hybrid .zx-foot.is-form:has(fieldset) { grid-template-columns: auto minmax(190px, 260px) minmax(0, 1fr); gap: 9px 20px; padding: 11px 18px; } .zx.is-hybrid .zx-foot.is-form:has(fieldset) .zx-warn { grid-row: 2; grid-column: 1 / 4; font-size: 14px; }
    @media (max-width: 1100px) { .zx-foot.is-form { grid-template-columns: 1fr 1fr; } }
    @media (max-width: 800px) { .zx-news { flex-wrap: wrap; gap: 8px 12px; padding: 10px 13px; } .zx-news > img { width: 84px; height: 48px; } .zx-news-text { flex: 1 1 60%; } .zx-news-text b { font-size: 17px; } .zx-news-go { margin-left: auto; } .zx-foot, .zx-foot.is-form { grid-template-columns: minmax(0, 1fr); } .zx-end { justify-content: stretch; } .zx-end .themeBtn { flex: 1; } .zx-panel { grid-template-columns: minmax(0, 1fr); gap: 12px; padding: 20px 18px; } }
</style>
<script>
    window.zxMarket = (cfg) => ({
        ...zxEggs(cfg.places, cfg.own), cfg, mode: null, open: null, amount: cfg.least, from: Object.keys(cfg.accounts)[0] ?? null,
        zeds(value) { return zxZeds(cfg.money, value); },
        /** An amount inside a text: as each language of a mixed class writes it. */
        both(value) { return { own: this.zeds(value), en: zxZeds(cfg.english, value) }; },
        text(key, values = {}) { return Object.entries(values).reduce((text, [name, value]) => text.replaceAll('#en:' + name, value.en ?? value).replaceAll('#' + name, value.own ?? value), cfg.texts[key]); },
        /** The eggs a basket shows: the ones being put, or the ones that are there. */
        shown(place) { return this.mode ? this.eggs[place] : (cfg.own[place] ?? 0); },
        begin(mode) { this.mode = mode; this.eggs = Object.fromEntries(cfg.places.map((place) => [place, cfg.eggs[place] ?? 0])); this.fit(); document.querySelector('.zv-main')?.scrollTo({ top: 0 }); },
        most() { return cfg.accounts[this.from] ?? 0; },
        /** A few amounts to choose from, up to the most there can be. */
        amounts() { const most = this.most(), some = [50, 100, 200, 500, 1000, 2000, 5000].filter((one) => one >= cfg.least && one < most); return [...some.slice(-3), most].filter((one, i, all) => one && all.indexOf(one) === i); },
        fit() { const all = this.amounts(); if (!all.includes(this.amount)) this.amount = all[Math.min(1, all.length - 1)] ?? cfg.least; },
        each() { return Math.round((this.mode === 'practice' ? cfg.worth || cfg.practice : this.amount) * 10) / 100; },
        warning() { if (this.left()) return ''; return this.baskets().length === 1 ? @js(Hybrid::fragment(e($t('one_basket')))) : (this.heavy() ? cfg.texts['heavy.' + this.heavy()] + '.' : ''); },

        /** A year of the price, with a dot for every piece of news. */
        draw(box, place) {
            const { points, news } = cfg.charts[place], W = Math.max(270, box.clientWidth), H = Math.round(Math.min(300, W * .64)), L = 46, R = 10, T = 14, B = 28;
            const times = points.map(([day]) => Date.parse(day)), prices = points.map(([, price]) => price);
            const low = Math.min(...prices), high = Math.max(...prices), span = high - low || 1, step = [1, 2, 5, 10, 20, 50, 100, 200, 500, 1000].find((one) => span / one <= 5) ?? 2000;
            const from = Math.floor((low - span * .06) / step) * step, to = Math.ceil((high + span * .06) / step) * step;
            const x = (time) => L + (W - L - R) * (time - times[0]) / (times.at(-1) - times[0]), y = (price) => T + (H - T - B) * (to - price) / (to - from);
            const at = (time) => { const i = times.findLastIndex((one) => one <= time), j = Math.min(i + 1, times.length - 1), part = j > i ? (time - times[i]) / (times[j] - times[i]) : 0; return prices[i] + part * (prices[j] - prices[i]); };
            let svg = '';
            for (let line = from; line <= to + step / 9; line += step) svg += `<line x1="${L}" x2="${W - R}" y1="${y(line)}" y2="${y(line)}" stroke="#E1E9E6"/><text x="${L - 8}" y="${y(line) + 4}" text-anchor="end">${line}</text>`;
            const first = new Date(points[0][0]);
            for (let month = 1; month <= 12; month += 3) { const day = new Date(Date.UTC(first.getUTCFullYear(), first.getUTCMonth() + month, 1)); if (+day < times.at(-1)) svg += `<text x="${x(+day)}" y="${H - 6}" text-anchor="${x(+day) > W - 40 ? 'end' : 'middle'}">${day.toLocaleDateString(cfg.locale, { month: 'short', timeZone: 'UTC' })}</text>`; }
            svg += `<polyline points="${points.map(([, price], i) => `${x(times[i]).toFixed(1)},${y(price).toFixed(1)}`).join(' ')}" fill="none" stroke="#016950" stroke-width="2.4" stroke-linejoin="round" stroke-linecap="round"/>`;
            svg += news.map(([day]) => `<circle cx="${x(Date.parse(day))}" cy="${y(at(Date.parse(day)))}" r="5.5" fill="#F2A71B" stroke="#fff" stroke-width="2"/>`).join('');
            svg += '<g class="zx-here" visibility="hidden"><line y1="' + T + '" y2="' + (H - B) + '" stroke="#5E7069" stroke-dasharray="3 3"/><circle r="5" fill="#016950" stroke="#fff" stroke-width="2"/></g>';
            box.innerHTML = `<svg viewBox="0 0 ${W} ${H}" aria-hidden="true">${svg}</svg><div class="zx-tip" hidden></div>`;
            const image = box.firstChild, tip = box.lastChild, here = image.querySelector('.zx-here');
            const leave = () => { tip.hidden = true; here.setAttribute('visibility', 'hidden'); };
            image.addEventListener('pointermove', (event) => {
                const frame = image.getBoundingClientRect(), scale = frame.width / W, time = times[0] + (times.at(-1) - times[0]) * Math.min(1, Math.max(0, ((event.clientX - frame.left) / scale - L) / (W - L - R)));
                const near = news.find(([day]) => Math.abs(x(Date.parse(day)) - x(time)) < 9), when = near ? Date.parse(near[0]) : time, price = at(when);
                here.setAttribute('visibility', 'visible'); here.firstChild.setAttribute('x1', x(when)); here.firstChild.setAttribute('x2', x(when)); here.lastChild.setAttribute('cx', x(when)); here.lastChild.setAttribute('cy', y(price));
                tip.replaceChildren(Object.assign(document.createElement('b'), { textContent: this.zeds(Math.round(price * 100) / 100) }), new Date(when).toLocaleDateString(cfg.locale, { day: 'numeric', month: 'long', timeZone: 'UTC' }) + (near ? ' · ' + cfg.titles[near[1]] : ''));
                tip.hidden = false; tip.style.left = Math.min(frame.width - tip.offsetWidth, Math.max(0, x(when) * scale - tip.offsetWidth / 2)) + 'px'; tip.style.top = Math.max(0, y(price) * scale - tip.offsetHeight - 14) + 'px';
            });
            image.addEventListener('pointerleave', leave);
        },
    });
</script>
@endsection
