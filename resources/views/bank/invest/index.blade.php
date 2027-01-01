@extends('layouts.profile')

@section('title', __('invest.title'))
@section('no_page_back', '1')

{{-- The bank's «Invest» tab (InvestController; Daniel, 2026-12-29): the piece of news that moves the prices now, the seven
     places - six invented companies and gold, drawn as baskets - with the student's money, and under them what it is worth,
     whether it is spread and how much more could be invested. In the same places they write how many zeds go to each, for
     practice or with real ones. Each opens with what the company does, a year of its price and the way to sell; and the
     City Hall's prize, with an example of who gets it. --}}
@section('content')
@php
    use App\Services\Investments;
    use App\Support\Hybrid;
    use App\Support\MarketNews;
    use App\Support\Money;
    $t = fn ($key, $with = []) => __('invest.' . $key, $with);
    // amounts the page writes itself: #a; in the English of whoever reads two languages, #en:a
    $amount = fn ($locale) => $locale === app()->getLocale() ? '#a' : '#en:a';
    $js = fn ($key, $with = []) => Hybrid::fragment(e(__('invest.' . $key, $with)));
    $way = fn (float $n) => abs($n) < .05 ? 'is-flat' : ($n > 0 ? 'is-up' : 'is-down');
    $move = fn (float $n) => (abs($n) < .05 ? '' : ($n > 0 ? '▲ ' : '▼ ')) . Money::percent(abs($n) / 100);
    $day = fn ($date) => fn ($locale) => $date->copy()->locale($locale)->shortDay();
    $has = (bool) $basket['places'];
    $share = fn (int $n) => MarketNews::percent($n);
    $short = fn (float $n) => fn ($locale) => Money::short($n, 'Ƶ', $locale);
    $prize = Investments::PRIZE[$now->pace];
    $pretend = Investments::pretend($practice ? $basket : ['value' => 0]);
    $can = $offered && $room['ready'] && $room['room'] > 0;
    $accounts = array_filter($room['accounts'], fn ($one) => $one['most'] >= Investments::LEAST);
    $locked = collect($room['accounts'])->pluck('lock')->filter()->first();
    // the question everybody asks has its answer in a game, not in a basket (App\Support\Bubble)
    $crypto = '<a href="' . route('holistonomy.game', 'bubble') . '">' . e($t('crypto')) . '</a>';
    $names = ['emergency' => __('bank_ui.emergency'), 'current' => __('bank_ui.current'), 'zd_savings' => 'Zed Directo'];
    $config = [
        'places' => array_keys($places),
        'practice' => $practice && $has ? MarketNews::zeds($basket, $pretend) : [],
        'pretend' => $pretend,
        'own' => array_map(fn ($one) => ['eggs' => $one->eggs, 'share' => $one->share], $places),
        'rule' => ['places' => Investments::PLACES, 'most' => Investments::MOST],
        'money' => Money::style(),
        'english' => Money::style('en'),
        'accounts' => array_map(fn ($one) => $one['most'], $accounts),
        'least' => Investments::LEAST,
        'each' => Investments::EACH,
        'baskets' => collect(range(0, 10))->map(fn ($n) => \App\Support\PlacePicture::url('invest', "basket-$n"))->all(),
        'charts' => array_map(fn ($one) => $one->chart, $places),
        'titles' => collect(\App\Support\Market::STORIES)->keys()->mapWithKeys(fn ($story) => [$story => Hybrid::plain($t("stories.$story.title"))])->all(),
        'locale' => app()->getLocale(),
        'texts' => ['left' => $js('left', ['amount' => $amount]), 'can_add' => $js('can_add', ['amount' => $amount]), 'done' => $js('shared_out'),
            'one_place' => $js('one_place'), 'spread' => $js('spread'), 'few' => $js('few_say', ['n' => Investments::PLACES]), 'least' => Hybrid::fragment(e(__('flash.invest_amount', ['least' => $short(Investments::LEAST)]))),
            'too_much' => Hybrid::fragment(e(__('flash.invest_too_much'))), 'confirm' => $js('confirm', ['amount' => $amount])]
            + collect($places)->keys()->mapWithKeys(fn ($place) => ["heavy.$place" => $js('heavy', ['place' => MarketNews::place($place)]) . '. ' . $js('heavy_say', ['n' => MarketNews::percent(Investments::MOST)])])->all(),
    ];
@endphp
@include('bank.invest._styles')
<div class="zb-page zx{{ Hybrid::on() ? ' is-hybrid' : '' }}" x-data="zxMarket(@js($config))" @keydown.escape.window="open = null; prize = false">
    @include('bank.partials.nav')

    {{-- what is happening in the economy --}}
    <a class="zx-news" href="{{ route('invest.news') }}" x-show="!mode">
        <img src="{{ $now->picture }}" alt="" width="1280" height="720">
        <span class="zx-news-text"><small>{{ $t($now->pace === 'quarter' ? 'news_quarter' : 'news_month') }}</small><b>{{ $t("stories.{$now->story}.title") }}</b></span>
        <span class="zx-sit is-{{ $now->situation }}">{{ $t("situations.{$now->situation}") }}</span>
        <span class="zx-news-go"><b>{{ in_array($now->piece, $seen, true) ? '✓ ' . $t('news_seen') : $t('news_see') }}</b><small>{{ $t('next_news', ['date' => $day($now->next)]) }}</small></span>
    </a>

    {{-- so many zeds in each place --}}
    <div class="zx-tray" x-show="mode" x-cloak>
        <div class="zx-saying"><img src="{{ \App\Support\Icon::url('🧺') }}" alt=""><div><h2>{{ $t('share_out') }}</h2><p><b>{{ $t('saying') }}.</b> {{ $t('saying_is') }}</p></div></div>
        <span class="zx-left" role="status"><b x-text="zeds(used())"></b><span x-html="left() > 0 ? text(mode === 'real' ? 'can_add' : 'left', { a: both(left()) }) : (left() < 0 ? text('too_much') : text('done'))"></span></span>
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
                    <p class="zx-worth">{{ $t('practice_none', ['amount' => $short(Investments::PRACTICE)]) }}</p>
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
                @php $state = $basket['spread'] ? 'spread' : ($basket['count'] >= Investments::PLACES ? 'heavy' : 'few'); @endphp
                <span class="zx-mark {{ $state === 'spread' ? 'is-good' : 'is-so' }}" aria-hidden="true">{{ $state === 'spread' ? '✓' : '!' }}</span>
                <h2>{{ $state === 'heavy' ? $t('heavy', ['place' => MarketNews::place($basket['heavy'])]) : ($state === 'few' ? ($basket['count'] === 1 ? $t('few_one') : $t('few', ['n' => $basket['count']])) : $t('spread')) }}</h2>
                <p>{{ match (true) {
                    $state === 'heavy' => $t('heavy_say', ['n' => $share(Investments::MOST)]),
                    $state === 'few' => $t('few_say', ['n' => Investments::PLACES]),
                    !$practice && $now->payday->isFuture() && $basket['value'] >= Investments::PRIZE_FROM => $t('spread_say', ['date' => $day($now->payday), 'amount' => $short($prize)]),
                    default => $t('spread_say_plain'),
                } }}</p>
            @else
                <span class="zx-mark" aria-hidden="true"><img src="{{ \App\Support\Icon::url('🧺') }}" alt=""></span>
                <h2>{{ $t('saying') }}</h2>
                <p>{{ $t('saying_is') }}</p>
            @endif
            <button type="button" class="zx-how" aria-haspopup="dialog" @click="prize = true">{{ $t('prize.how') }}</button>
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

    {{-- the practice money is shared out again, at today's prices --}}
    <form class="zx-foot is-form" x-show="mode === 'practice'" x-cloak method="POST" action="{{ route('invest.practise') }}">
        @csrf
        @foreach ($places as $place => $one)<input type="hidden" name="zeds[{{ $place }}]" :value="mine.{{ $place }}">@endforeach
        <p class="zx-warn" role="status" x-html="how()"></p>
        <div class="zx-end"><button type="button" class="whiteBtn" @click="mode = null">{{ $t('cancel') }}</button><button class="themeBtn" :disabled="left() !== 0">{{ $t('confirm_practice') }}</button></div>
    </form>

    @if ($can && $accounts)
        <form class="zx-foot is-form" x-show="mode === 'real'" x-cloak method="POST" action="{{ route('invest.buy') }}">
            @csrf
            @foreach ($places as $place => $one)<input type="hidden" name="zeds[{{ $place }}]" :value="mine.{{ $place }}">@endforeach
            <div class="zx-from"><label for="zx-from">{{ $t('from') }}</label><select id="zx-from" name="from" class="form-control" x-model="from">@foreach ($accounts as $key => $one)<option value="{{ $key }}">{{ Hybrid::plain($names[$key]) }} · {{ zeds($one['balance']) }}</option>@endforeach</select></div>
            <p class="zx-warn" role="status"><span x-html="how()"></span><br><small>{{ $t('can_fall') }}</small></p>
            <div class="zx-end"><button type="button" class="whiteBtn" @click="mode = null">{{ $t('cancel') }}</button><button class="themeBtn" :disabled="used() < cfg.least || left() < 0"><span x-html="text('confirm', { a: both(used()) })"></span></button><small>{{ $t('fee', ['fee' => Money::said(Investments::FEE)]) }}</small></div>
        </form>
    @endif
    <p class="zx-note zx-below" x-show="!mode">{{ $t('game_note') }} {!! $crypto !!}</p>

    {{-- the prize: its three conditions, and three ways of sharing out 500 zeds --}}
    <template x-if="prize">
        <div class="zx-over" @click.self="prize = false" x-init="$nextTick(() => $refs.prize.focus())">
            <section class="zx-panel is-prize" role="dialog" aria-modal="true" aria-labelledby="zx-prize-name" tabindex="-1" x-ref="prize">
                <button type="button" class="zx-close" @click="prize = false" aria-label="{{ Hybrid::plain($t('close')) }}">×</button>
                <div class="zx-about">
                    <h2 id="zx-prize-name"><img src="{{ \App\Support\Icon::url('🏆') }}" alt=""> <span>{{ $t('prize.title', ['amount' => $short($prize)]) }}</span></h2>
                    <ul class="zx-rules">
                        <li>{{ $t('prize.places', ['n' => Investments::PLACES]) }}</li>
                        <li>{{ $t('prize.most', ['n' => $share(Investments::MOST)]) }}</li>
                        <li>{{ $t('prize.least', ['amount' => $short(Investments::PRIZE_FROM)]) }}</li>
                    </ul>
                    <p><b>{{ $t('prize.any') }}</b> @if ($practice){{ $t('prize.pretend') }}@endif</p>
                    <p class="zx-dim">{{ $t('prize.' . ($now->pace === 'quarter' ? 'quarter' : 'month'), ['date' => $day($now->payday->isFuture() ? $now->payday : MarketNews::now($user, $now->next)->payday)]) }}</p>
                </div>
                <div class="zx-cases">
                    <h3>{{ $t('prize.example', ['amount' => $short(500)]) }}</h3>
                    @foreach (['even' => [100, 100, 100, 100, 100], 'one' => [300, 50, 50, 50, 50], 'two' => [250, 250]] as $case => $parts)
                        @php $good = Investments::spread($parts); @endphp
                        <div class="zx-case {{ $good ? 'is-good' : '' }}">
                            <p>{{ $t("prize.$case", ['a' => $short($parts[0]), 'b' => $short(end($parts))]) }}</p>
                            <span class="zx-split" aria-hidden="true">@foreach ($parts as $part)<i style="flex-grow: {{ $part }}" class="{{ $part > 200 ? 'is-big' : '' }}">{{ $part }}</i>@endforeach</span>
                            <p class="zx-why"><b aria-hidden="true">{{ $good ? '✓' : '✕' }}</b> {{ $t("prize.{$case}_why", ['n' => $share((int) (max($parts) / 5))]) }}</p>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>
    </template>

    {{-- a place, opened --}}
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
    .zx-box:has(.zx-mark) { padding-left: 58px; } .zx-mark { position: absolute; left: 16px; top: 14px; display: grid; place-items: center; width: 30px; height: 30px; border-radius: 99px; font: 800 17px/1 "Manrope", sans-serif; } .zx-mark.is-good { background: #D9F3E8; color: #017A5C; } .zx-mark.is-so { background: #FFE9B8; color: #7A4F00; } .zx-mark img { width: 32px; height: 32px; }
    .zx .zx-how { margin: 7px 0 0; padding: 0; border: 0; background: none; font: 700 15px/1.3 "Open Sans", sans-serif; color: #016950; text-align: left; text-decoration: underline; cursor: pointer; }
    .zx-fund { display: block; height: 12px; margin: 8px 0 7px; border-radius: 99px; overflow: hidden; background: #E9EFED; } .zx-fund i { display: block; height: 100%; border-radius: 99px; background: #F59E0B; }
    .zx .zx-note { margin: 0; font-size: 14px; line-height: 1.4; color: #5E7069; } .zx .zx-note a { color: #016950; font-weight: 700; text-decoration: underline; } .zx .zx-below { margin-top: 9px; text-align: center; font-size: 13px; }
    /* from where */
    .zx-foot.is-form { grid-template-columns: minmax(220px, 300px) minmax(0, 1fr) auto; align-items: center; gap: 12px 22px; padding: 14px 18px; border: 1px solid #D2DDDB; border-radius: 18px; background: #fff; } .zx-foot.is-form:has(> .zx-end:nth-last-child(1)):not(:has(.zx-from)) { grid-template-columns: minmax(0, 1fr) auto; } .zx-from label { margin: 0 0 7px; padding: 0; font: 800 15px/1.3 "Manrope", "Open Sans", sans-serif; color: var(--zx-ink); }
    .zx .zx-warn { margin: 0; font-weight: 700; font-size: 15.5px; line-height: 1.4; color: #6B4300; } .zx-end { display: flex; flex-wrap: wrap; align-items: center; justify-content: flex-end; gap: 6px 9px; } .zx-end .whiteBtn, .zx-end .themeBtn { padding: 10px 19px; font-size: 16px; } .zx-end small { flex-basis: 100%; font-size: 13.5px; color: #5E7069; text-align: right; } .zx-warn small { font: 600 14px/1.35 "Open Sans", sans-serif; color: #5E7069; } .zx .themeBtn:disabled { opacity: .45; cursor: default; }
    /* the prize */
    .zx-panel.is-prize { gap: 34px; width: min(960px, 100%); } .zx .zx-rules { display: grid; gap: 9px; margin: 0 0 14px; padding: 0; list-style: none; } .zx-rules li { position: relative; padding-left: 31px; font: 600 17px/1.35 "Open Sans", sans-serif; color: var(--zx-ink); } .zx-rules li::before { content: "✓"; position: absolute; left: 0; top: 0; display: grid; place-items: center; width: 22px; height: 22px; border-radius: 99px; background: #D9F3E8; font: 800 13px/1 "Manrope", sans-serif; color: #017A5C; }
    .zx .zx-cases h3 { margin: 5px 46px 12px 0; font: 800 18px/1.3 "Manrope", "Open Sans", sans-serif; color: var(--zx-ink); } .zx-case { padding: 10px 0 11px; border-top: 1px solid #E3EBE8; } .zx-case p { margin: 0; font: 700 15.5px/1.35 "Open Sans", sans-serif; color: var(--zx-ink); } .zx-split { display: flex; gap: 2px; margin: 6px 0; } .zx-split i { flex-basis: 0; min-width: 0; padding: 5px 0; border-radius: 5px; background: #DCE8E4; font: 800 13.5px/1.2 "Manrope", sans-serif; text-align: center; color: #33443E; } .zx-split i.is-big { background: #F6CDBE; color: #7F2811; } .is-good .zx-split i { background: #BFE8D9; color: #014D3A; } .zx-case .zx-why { font-size: 15px; color: #8E2D14; } .zx-case.is-good .zx-why { color: #016950; }
    /* a place, opened */
    .zx-over { position: fixed; inset: 0; z-index: 60; display: grid; place-items: center; padding: 16px; background: rgba(15, 42, 34, .5); } .zx-panel { position: relative; display: grid; grid-template-columns: minmax(0, .85fr) minmax(0, 1fr); gap: 28px; width: min(980px, 100%); max-height: calc(100svh - 32px); overflow: auto; padding: 26px 30px; border-radius: 24px; background: #fff; outline: none; }
    .zx-close { position: absolute; right: 12px; top: 10px; z-index: 1; width: 40px; height: 40px; border: 0; border-radius: 99px; background: #EEF3F1; font: 700 24px/1 "Manrope", sans-serif; color: var(--zx-ink); cursor: pointer; } .zx-close:hover { background: #DDE8E4; }
    .zx .zx-about h2 { display: flex; align-items: center; gap: 11px; margin: 0 0 10px; font: 800 25px/1.2 "Manrope", "Open Sans", sans-serif; color: var(--zx-ink); } .zx-about h2 img { width: 44px; height: 44px; } .zx-about p { margin: 0 0 10px; font-size: 16px; line-height: 1.45; } .zx-about .zx-kind { font-size: 15px; }
    .zx-own { margin-top: 14px; padding: 13px 16px 15px; border-radius: 16px; background: #F1F8F5; } .zx-own p { margin: 0 0 6px; } .zx-own .zx-end { justify-content: flex-start; margin-top: 9px; } .zx-own .whiteBtn, .zx-own .themeBtn { padding: 8px 16px; font-size: 15px; }
    .zx-chart { min-width: 0; margin: 0; padding-top: 6px; } .zx-chart figcaption { display: flex; flex-wrap: wrap; gap: 3px 14px; align-items: baseline; padding-right: 46px; font: 700 15px/1.4 "Open Sans", sans-serif; color: #44564F; } .zx-chart figcaption b { font: 800 18px/1.3 "Manrope", "Open Sans", sans-serif; color: var(--zx-ink); }
    .zx-plot { position: relative; margin-top: 6px; } .zx-plot svg { display: block; width: 100%; height: auto; overflow: visible; touch-action: pan-y; } .zx-plot text { font: 600 13px "Open Sans", sans-serif; fill: #5E7069; } .zx-tip { position: absolute; z-index: 2; left: 0; top: 0; max-width: min(235px, 86%); padding: 7px 12px 8px; border-radius: 11px; background: #0F2A22; font: 600 13.5px/1.35 "Open Sans", sans-serif; color: #fff; pointer-events: none; } .zx-tip b { display: block; font: 800 16px/1.3 "Manrope", sans-serif; }
    .zx.is-hybrid .zx-news-text b { font-size: 18px; } .zx.is-hybrid .zx-box p { font-size: 14px; line-height: 1.32; } .zx.is-hybrid .zx-box h2 { font-size: 15px; } .zx.is-hybrid .zx-name { font-size: 14px; }
    /* a school laptop: everything without moving the page */
    @media (min-width: 1101px) and (max-height: 720px) { .zx .zb-top { margin-bottom: 9px; } .zx-news, .zx-tray { min-height: 76px; margin-bottom: 9px; padding-top: 5px; padding-bottom: 5px; } .zx-basket { max-width: 126px; } .zx-foot { margin-top: 9px; } .zx-box { padding-top: 10px; padding-bottom: 11px; } .zx-box .whiteBtn, .zx-box .themeBtn { margin-top: 7px; padding: 6px 16px; } .zx .zx-below { margin-top: 6px; } .is-hybrid .zx-basket { max-width: 96px; } .is-hybrid .zx-box { padding-top: 8px; padding-bottom: 8px; } .zx.is-hybrid .zx-how { margin-top: 4px; font-size: 14px; } }
    @media (max-width: 1100px) { .zx-foot.is-form { grid-template-columns: 1fr 1fr; } }
    @media (max-width: 800px) { .zx-news { flex-wrap: wrap; gap: 8px 12px; padding: 10px 13px; } .zx-news > img { width: 84px; height: 48px; } .zx-news-text { flex: 1 1 60%; } .zx-news-text b { font-size: 17px; } .zx-news-go { margin-left: auto; } .zx-foot, .zx-foot.is-form { grid-template-columns: minmax(0, 1fr); } .zx-end { justify-content: stretch; } .zx-end .themeBtn { flex: 1; } .zx-panel { grid-template-columns: minmax(0, 1fr); gap: 12px; padding: 20px 18px; } }
</style>
<script>
    window.zxMarket = (cfg) => ({
        ...zxMoney(cfg.places, {}, cfg.rule, cfg.money), cfg, mode: null, open: null, prize: false, from: Object.keys(cfg.accounts)[0] ?? null,
        zeds(value) { return zxZeds(cfg.money, value); },
        /** An amount inside a text: as each language of a mixed class writes it. */
        both(value) { return { own: this.zeds(value), en: zxZeds(cfg.english, value) }; },
        text(key, values = {}) { return Object.entries(values).reduce((text, [name, value]) => text.replaceAll('#en:' + name, value.en ?? value).replaceAll('#' + name, value.own ?? value), cfg.texts[key]); },
        /** The eggs a basket shows, and its % of the money: of what is being shared out, or of what is there. */
        shown(place) { return this.mode ? this.eggs(place) : cfg.own[place].eggs; },
        share(place) { return this.mode ? this.part(place) : cfg.own[place].share; },
        begin(mode) { this.mode = mode; this.mine = Object.fromEntries(cfg.places.map((place) => [place, (mode === 'practice' && cfg.practice[place]) || 0])); document.querySelector('.zv-main')?.scrollTo({ top: 0 }); },
        whole() { return this.mode === 'practice' ? cfg.pretend : (cfg.accounts[this.from] ?? 0); },
        each() { return this.mode === 'practice' ? 1 : cfg.each; },
        /** Whether it is spread, said while it is being shared out - once there is something to say. */
        how() {
            const n = this.chosen().length;
            if (this.mode === 'practice' ? this.left() : !n) return '';
            if (this.mode === 'real' && this.used() < cfg.least) return cfg.texts.least;
            return n === 1 ? cfg.texts.one_place : (n < cfg.rule.places ? cfg.texts.few : (this.heavy() ? cfg.texts['heavy.' + this.heavy()] : '✓ ' + cfg.texts.spread));
        },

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
                tip.replaceChildren(Object.assign(document.createElement('b'), { textContent: this.zeds(Math.round(price * 100) / 100) }), new Date(when).toLocaleDateString(cfg.locale === 'en' ? 'en-GB' : cfg.locale, { day: 'numeric', month: 'long', timeZone: 'UTC' }).replace(/^1 (?=\p{L}{3})/u, cfg.locale === 'fr' ? '1er ' : '1 ') + (near ? ' · ' + cfg.titles[near[1]] : ''));
                tip.hidden = false; tip.style.left = Math.min(frame.width - tip.offsetWidth, Math.max(0, x(when) * scale - tip.offsetWidth / 2)) + 'px'; tip.style.top = Math.max(0, y(price) * scale - tip.offsetHeight - 14) + 'px';
            });
            image.addEventListener('pointerleave', leave);
        },
    });
</script>
@endsection
