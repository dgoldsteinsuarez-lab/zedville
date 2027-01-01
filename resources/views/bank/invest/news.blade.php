@extends('layouts.profile')

@section('title', __('learning.names.invest-news'))
@section('no_page_back', '1')

{{-- «Market news» (InvestController::news, App\Support\MarketNews::all), another one every quarter or every month: what has
     happened; in the Advance, what kind of moment it is for the economy, and in the Advance Economist also which curve moves;
     whose price goes up and whose goes down; the seven with their why, the surprises and the rule, that is right about
     eight times in ten; what it did to the student's own money; and when it really happened. --}}
@section('content')
@include('partials.story')
@php
    use App\Support\Hybrid;
    use App\Support\Icon;
    use App\Support\Level;
    use App\Support\Market;
    use App\Support\MarketNews;
    use App\Support\Money;
    use App\Support\PlacePicture;
    $now = $game['now'];
    $story = $now->story;
    $t = fn ($key, $with = []) => __('invest.' . $key, $with);
    $n = fn ($key, $with = []) => __('invest.news.' . $key, $with);
    $percent = fn (float $value) => ($value > 0 ? '+' : ($value < 0 ? '−' : '')) . Money::percent(abs($value) / 100);
    $most = max(array_map('abs', $game['moves']));
    // the four moments, as on a map: growing above, prices calm on the left
    $square = ['calm', 'hot', 'cold', 'stuck'];
    $advance = $game['level'] >= Level::ADVANCE;
    $economist = $game['level'] >= Level::ADVANCE_ECONOMIST;
    $usually = fn ($way) => fn ($locale) => MarketNews::named(MarketNews::usually($now->situation, $way), $locale);
    $rule = ['situation' => fn ($locale) => __("invest.situations.{$now->situation}", [], $locale), 'up' => $usually(1), 'down' => $usually(-1)];
    $yours = ['yours' => $game['effect'], 'best' => $game['moves'][$game['best']], 'worst' => $game['moves'][$game['worst']]];
    $scale = max(array_map('abs', $yours));
    $config = [
        'moves' => array_intersect_key($game['moves'], array_flip($game['asks'])),
        'asks' => $game['asks'],
        'situation' => $now->situation,
        'curve' => $game['curve'],
        'steps' => array_values(array_filter(['news', $advance ? 'square' : null, $economist ? 'curve' : null, 'guess', 'found', 'yours', 'end'])),
        'piece' => $now->piece,
        'pictures' => ['news' => ['src' => $now->picture]],
        'texts' => ['found' => Hybrid::fragment(e($n('found', ['n' => '#n', 'all' => count($game['asks'])])))],
    ];
@endphp
@include('bank.invest._styles')
<div class="st zp zx zn{{ Hybrid::on() ? ' is-hybrid' : '' }}" x-data="znNews(@js($config))">
    @include('education.holistonomy._shell')
    @include('education.holistonomy._desk')
    <section class="st-part"><div class="zp-desk" :class="['is-' + screen, !picture() && 'is-wide']">
        <figure class="zp-pic" x-show="picture()"><img src="{{ $now->picture }}" alt="" width="1280" height="720"></figure>

        <div class="zp-side" x-ref="side" tabindex="-1">
            <div x-show="screen === 'news'">
                <p class="st-kicker">{{ $t($now->pace === 'quarter' ? 'news_quarter' : 'news_month') }}</p>
                <h2 class="st-h zp-big">{{ $t("stories.$story.title") }}</h2>
                <p class="st-p">{{ $t("stories.$story.lead") }}</p>
                <button type="button" class="st-btn" @click="next()">{{ $n('who') }}</button>
            </div>

            {{-- the Advance: how it leaves the economy --}}
            @if ($advance)
                <template x-if="screen === 'square'"><div>
                    <h2 class="st-h zp-big">{{ $n('square') }}</h2>
                    <div class="zn-square">
                        @foreach ($square as $i => $one)
                            <button type="button" class="st-choice" :class="{ 'is-right': moment && '{{ $one }}' === cfg.situation, 'is-picked': moment === '{{ $one }}' }" :disabled="!!moment" @click="moment = '{{ $one }}'">
                                <span class="zn-signs" aria-hidden="true"><i class="{{ $i < 2 ? 'is-up' : 'is-down' }}">{{ $i < 2 ? '▲' : '▼' }}</i><i class="{{ $i % 2 ? 'is-hot' : 'is-calm' }}">%{{ $i % 2 ? '↑' : '' }}</i></span>
                                <span>{{ $t("situations.$one") }}</span>
                            </button>
                        @endforeach
                    </div>
                    <template x-if="moment"><div role="status">
                        <p class="st-answer"><span x-show="moment === cfg.situation">✓ {{ $n('square_right') }}.</span><span x-show="moment !== cfg.situation">✕ {{ $n('square_wrong') }}.</span> {{ $t("situation_says.{$now->situation}") }}</p>
                        <div class="zg-buttons"><button type="button" class="st-btn" @click="next()">{{ $t('go') }}</button></div>
                    </div></template>
                </div></template>
            @endif

            {{-- the Advance Economist: which curve --}}
            @if ($economist)
                <template x-if="screen === 'curve'"><div>
                    <h2 class="st-h zp-big">{{ $n('curve') }}</h2>
                    <div class="zn-square is-curves">
                        @foreach (['ad-right' => [1, 14], 'ad-left' => [1, -14], 'as-right' => [0, 14], 'as-left' => [0, -14]] as $one => [$demand, $by])
                            <button type="button" class="st-choice" :class="{ 'is-right': curve && '{{ $one }}' === cfg.curve, 'is-picked': curve === '{{ $one }}' }" :disabled="!!curve" @click="curve = '{{ $one }}'">
                                <svg viewBox="0 0 74 58" aria-hidden="true"><path class="is-axis" d="M5 3V54H72"/><path class="is-demand" d="M16 10L58 48"/><path class="is-supply" d="M16 48L58 10"/><path class="{{ $demand ? 'is-demand' : 'is-supply' }} is-new" d="{{ $demand ? 'M' . (16 + $by) . ' 10L' . (58 + $by) . ' 48' : 'M' . (16 + $by) . ' 48L' . (58 + $by) . ' 10' }}"/></svg>
                                <span>{{ $n("curves.$one") }}</span>
                            </button>
                        @endforeach
                    </div>
                    <template x-if="curve"><div role="status">
                        <p class="st-answer"><span x-show="curve === cfg.curve">✓ {{ $n('square_right') }}.</span><span x-show="curve !== cfg.curve">✕ {{ $n('square_wrong') }}.</span> {{ $n("central.{$now->situation}") }}</p>
                        <div class="zg-buttons"><button type="button" class="st-btn" @click="next()">{{ $t('go') }}</button></div>
                    </div></template>
                </div></template>
            @endif

            <template x-if="screen === 'guess'"><div>
                <h2 class="st-h zp-big">{{ $n(in_array('gold', $game['asks'], true) ? 'guess_gold' : 'guess') }}</h2>
                <ul class="zn-asks">
                    @foreach ($game['asks'] as $place)
                        <li><img src="{{ Icon::url(Market::PLACES[$place][4]) }}" alt=""><b id="zn-{{ $place }}">{{ $t("places.$place") }}</b>
                            <span role="group" aria-labelledby="zn-{{ $place }}">@foreach (['up' => 1, 'down' => -1] as $way => $sign)<button type="button" class="is-{{ $way }}" :class="{ 'is-on': said.{{ $place }} === {{ $sign }} }" :aria-pressed="said.{{ $place }} === {{ $sign }}" @click="said.{{ $place }} = {{ $sign }}"><i aria-hidden="true">{{ $sign > 0 ? '▲' : '▼' }}</i> {{ $n($way) }}</button>@endforeach</span></li>
                    @endforeach
                </ul>
                <button type="button" class="st-btn" :disabled="cfg.asks.some(place => !said[place])" @click="next()">{{ $n('check') }}</button>
            </div></template>

            {{-- the seven, with the why of each and the surprises --}}
            <template x-if="screen === 'found'"><div class="zn-found">
                <h2 class="st-h" x-html="say('found', { n: right() })"></h2>
                <ul class="zn-seven">
                    @foreach ($game['moves'] as $place => $value)
                        <li>
                            <img src="{{ Icon::url(Market::PLACES[$place][4]) }}" alt=""><b>{{ $t("places.$place") }}</b>
                            <span class="zn-bar" aria-hidden="true"><i class="{{ $value > 0 ? 'is-up' : 'is-down' }}" style="width: {{ max(2, round(50 * abs($value) / $most, 1)) }}%"></i></span>
                            <span class="zx-move {{ $value > 0 ? 'is-up' : 'is-down' }}">{{ $percent($value) }}</span>
                            <span class="zn-why">{{ $t("stories.$story.why.$place") }}@if (in_array($place, $game['surprises'], true))<em><img src="{{ Icon::url('🎲') }}" alt="">{{ $n('surprise') }}</em>@endif</span>
                            @if (in_array($place, $game['asks'], true))<span class="zn-mark" :class="hit('{{ $place }}') ? 'is-good' : 'is-bad'" x-text="hit('{{ $place }}') ? '✓' : '✕'"></span>@endif
                        </li>
                    @endforeach
                </ul>
                <div class="zn-foot"><p>{{ $n('rule', $rule) }}</p><button type="button" class="st-btn" @click="next()">{{ $n($game['own'] ? 'yours' : 'yours_example') }}</button></div>
            </div></template>

            {{-- what it does to the student's own money, and to all of it in one place --}}
            <template x-if="screen === 'yours'"><div class="zn-yours">
                <h2 class="st-h zp-big">{{ $n($game['own'] ? 'yours' : 'yours_example') }}</h2>
                <dl>
                    @foreach ($yours as $one => $value)
                        <div class="is-{{ $one }}"><dt>{{ $one === 'yours' ? $n($game['own'] ? 'bar_yours' : 'bar_example') : $n('bar_all', ['place' => MarketNews::place($game[$one])]) }}</dt>
                            <dd><span class="zn-bar"><i class="{{ $value >= 0 ? 'is-up' : 'is-down' }}" style="width: {{ max(1, round(50 * abs($value) / $scale, 1)) }}%"></i></span><b class="zx-move {{ $value >= 0 ? 'is-up' : 'is-down' }}">{{ $percent($value) }}</b></dd></div>
                    @endforeach
                </dl>
                <p class="st-p">{{ $n('spread_say') }}</p>
                <p class="zn-late"><b>{{ $n('late') }}</b> {{ $n('late_say') }}</p>
                <button type="button" class="st-btn" @click="next()">{{ $t('go') }}</button>
            </div></template>

            <template x-if="screen === 'end'"><div>
                <h2 class="st-h zp-big">{{ $n('end') }}</h2>
                <div class="zg-real"><b>{{ $t("stories.$story.when") }}</b><p>{{ $t("stories.$story.real") }}</p>@foreach ($game['sources'] as [$from, $url])<a href="{{ $url }}" target="_blank" rel="noopener">{{ __('learning.source') }}{{ colon() }} {{ $from }}</a>@endforeach</div>
                <p class="zn-is"><small>{{ $n('square_is') }}</small> <span class="zx-sit is-{{ $now->situation }}">{{ $t("situations.{$now->situation}") }}</span><br>{{ $t("situation_says.{$now->situation}") }}</p>
                <div class="zg-buttons"><a class="st-btn" href="{{ $back[0] }}">{{ $back[1] }}</a>@unless ($game['own'])<a class="st-btn st-btn--soft" href="{{ route('invest.start') }}">{{ $t('practice_start') }}</a>@endunless</div>
            </div></template>
        </div>
    </div></section>
</div>
<style>
    .zx.zp .zp-desk.is-wide { display: block; min-height: 0; } .st-btn:disabled { opacity: .45; cursor: default; }
    .st .st-kicker { margin: 0 0 6px; font: 800 15px/1.3 "Manrope", "Open Sans", sans-serif; color: #016950; text-transform: none; letter-spacing: 0; }
    .zn-square { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; margin-bottom: 4px; } .zn-square .st-choice { flex-direction: column; align-items: flex-start; justify-content: center; gap: 8px; min-height: 104px; padding: 11px 15px; font-size: 16px; line-height: 1.25; }
    .zn-signs { display: flex; gap: 7px; } .zn-signs i { display: inline-grid; place-items: center; min-width: 36px; height: 30px; padding: 0 8px; border-radius: 9px; font: 800 15px/1 "Manrope", sans-serif; } .zn-signs .is-up { background: #D9F3E8; color: #017A5C; } .zn-signs .is-down { background: #FBE2DA; color: #B93A1E; } .zn-signs .is-calm { background: #EAF1EF; color: #44564F; } .zn-signs .is-hot { background: #FFE9B8; color: #7A4F00; }
    .zn-square.is-curves .st-choice { gap: 5px; min-height: 0; padding: 9px 13px 10px; } .zn-square svg { width: 78px; height: auto; flex: none; } .zn-square svg path { fill: none; stroke-width: 3; stroke-linecap: round; } .zn-square .is-axis { stroke: #9DB5AD; stroke-width: 1.6; } .zn-square .is-demand { stroke: #2F7DD1; } .zn-square .is-supply { stroke: #D9583B; } .zn-square svg path:not(.is-new):not(.is-axis) { stroke-width: 2; opacity: .45; }
    .zn-asks { display: grid; gap: 11px; margin: 4px 0 20px; padding: 0; list-style: none; } .zn-asks li { display: flex; flex-wrap: wrap; align-items: center; gap: 8px 13px; padding: 11px 14px; border: 2px solid #D9E4E0; border-radius: 20px; } .zn-asks li > img { width: 44px; height: 44px; flex: none; } .zn-asks li > b { flex: 1; min-width: 7em; font: 800 18px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zn-asks li > span { display: flex; gap: 7px; }
    .zn-asks button { min-height: 44px; padding: 7px 15px; border: 2px solid #D2DDDB; border-radius: 13px; background: #fff; font: 800 16px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; cursor: pointer; } .zn-asks button i { font-style: normal; } .zn-asks .is-up i { color: #017A5C; } .zn-asks .is-down i { color: #B93A1E; } .zn-asks button:hover { border-color: #00A47D; } .zn-asks .is-up.is-on { border-color: #00A47D; background: #E2F7EE; } .zn-asks .is-down.is-on { border-color: #D9583B; background: #FDEAE3; }
    .st .zn-found .st-h { margin-bottom: 6px; } .zn-seven { display: grid; margin: 0; padding: 0; list-style: none; } .zn-seven li { display: grid; grid-template-columns: 34px 138px 168px 66px minmax(0, 1fr) 30px; align-items: center; gap: 0 12px; min-height: 47px; border-top: 1px solid #E3EBE8; } .zn-seven li:first-child { border-top: 0; } .zn-seven li > img { width: 32px; height: 32px; } .zn-seven li > b { font: 800 16px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; }
    .zn-bar { position: relative; display: block; height: 18px; background: linear-gradient(#9DB5AD, #9DB5AD) center / 1.5px 100% no-repeat; } .zn-bar i { position: absolute; top: 1px; height: 16px; animation: zn-grow .7s ease; } .zn-bar .is-up { left: calc(50% + 1px); border-radius: 0 4px 4px 0; background: #00A47D; } .zn-bar .is-down { right: calc(50% + 1px); border-radius: 4px 0 0 4px; background: #D9583B; } @keyframes zn-grow { from { width: 0; } }
    .zn-seven .zx-move { text-align: right; font-size: 16px; } .zn-why { font-size: 15.5px; line-height: 1.32; } .zn-why em { display: inline-flex; align-items: center; gap: 5px; margin-left: 9px; padding: 1px 10px 1px 5px; border-radius: 99px; background: #FFE9B8; font: 800 13px/1.5 "Manrope", "Open Sans", sans-serif; color: #6B4300; white-space: nowrap; vertical-align: 1px; } .zn-why em img { width: 19px; height: 19px; }
    .zn-mark { display: grid; place-items: center; width: 28px; height: 28px; border-radius: 99px; font: 800 15px/1 "Manrope", sans-serif; } .zn-mark.is-good { background: #D9F3E8; color: #017A5C; } .zn-mark.is-bad { background: #FBE2DA; color: #B93A1E; }
    .zn-foot { display: flex; align-items: center; gap: 24px; margin-top: 10px; } .st .zn-foot p { flex: 1; margin: 0; padding: 10px 17px; border-radius: 15px; background: #F1F6F4; font-size: 15.5px; line-height: 1.42; color: #33443E; }
    .zn-yours { max-width: 860px; margin: 0 auto; } .zn-yours dl { margin: 0 0 18px; } .zn-yours dl > div { display: grid; grid-template-columns: minmax(150px, 230px) minmax(0, 1fr); align-items: center; gap: 18px; min-height: 54px; } .zn-yours dt { font: 700 17px/1.25 "Manrope", "Open Sans", sans-serif; color: #33443E; } .zn-yours dd { display: flex; align-items: center; gap: 14px; margin: 0; } .zn-yours .zn-bar { flex: 1; height: 32px; } .zn-yours .zn-bar i { height: 28px; top: 2px; opacity: .5; } .zn-yours .zx-move { min-width: 74px; font-size: 18px; } .zn-yours .is-yours dt { font-weight: 800; font-size: 19px; color: #0F2A22; } .zn-yours .is-yours .zn-bar i { opacity: 1; }
    .st .zn-late { margin: 0 0 18px; padding: 12px 18px; border-radius: 16px; background: #FFF6E0; font-size: 17px; line-height: 1.45; color: #4A3A12; } .zn-late b { font: 800 17px/1.4 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .st .zn-yours .st-p { max-width: none; }
    .st .zn-is { margin: 14px 0 0; font-size: 16px; line-height: 1.6; } .zn-is .zx-sit { display: inline-block; margin: 1px 0 4px; } .zn-is small { font: 700 14px/1.3 "Open Sans", sans-serif; color: #5E7069; }
    .is-hybrid .zn-seven li { min-height: 50px; } .is-hybrid .zn-why { font-size: 14px; line-height: 1.25; } .is-hybrid .zn-foot p { font-size: 14px; line-height: 1.35; } .is-hybrid .zn-square .st-choice { font-size: 14px; } .is-hybrid .zn-square.is-curves .st-choice { padding: 7px 12px 8px; gap: 3px; } .is-hybrid .zn-square.is-curves svg { width: 56px; } .st.is-hybrid .zn-square + div .st-answer { font-size: 15px; }
    @media (max-width: 900px) { .zn-seven li { grid-template-columns: 32px minmax(0, 1fr) 64px 28px; gap: 2px 10px; padding: 7px 0; } .zn-seven .zn-bar { display: none; } .zn-seven .zx-move { grid-column: 3; grid-row: 1; } .zn-seven .zn-mark { grid-column: 4; grid-row: 1; } .zn-why { grid-column: 2 / -1; } .zn-foot { flex-wrap: wrap; gap: 12px; } .zn-yours dl > div { grid-template-columns: minmax(0, 1fr); gap: 4px; margin-bottom: 9px; } .zn-square .st-choice { min-height: 88px; font-size: 15px; } }
    @media (prefers-reduced-motion: reduce) { .zn-bar i { animation: none; } }
</style>
<script>
    window.znNews = (cfg) => ({
        ...zpDesk(cfg), screen: 'news', moment: null, curve: null, said: Object.fromEntries(cfg.asks.map((place) => [place, 0])),
        next() { this.screen = cfg.steps[cfg.steps.indexOf(this.screen) + 1]; if (this.screen === 'end') zgPiece(cfg.piece); this.settle(); },
        picture() { return ['news', 'square', 'curve', 'guess', 'end'].includes(this.screen); },
        hit(place) { return Math.sign(cfg.moves[place]) === this.said[place]; },
        right() { return cfg.asks.filter((place) => this.hit(place)).length; },
    });
</script>
@endsection
