@extends('layouts.profile')

@section('title', __('money.circ_title'))

{{-- Too little or too much money (Daniel, 2026-11-02: "consecuencias de tener poco dinero o mucho
     dinero circulando, con opción de ver gráficos, pero todo esto en una sección aparte"). Told in
     pictures since 2026-12-23 ("no quiero que tengan que leer tanto, quiero despertarles la
     curiosidad. Puedes mantener el contenido, pero no de golpe ... add that higher price means
     inflation, and that inflation is like a tax, because everyone pays a bit more any time they
     buy"): a question, the money tap, inflation, the hidden bill, debts paid with new money, Germany
     in 1923 and the euro area's real numbers (Eurostat, annual average, 2015-2025, against the ECB's
     2 % aim). The longer texts open with "Find out more". The bread costs what a loaf costs in
     Zedville's supermarket. One idea per screen since 2026-12-24 (partials/story), and the money tap
     became "print more money": the bakery always bakes 8 loaves, people spend 10, 20, 40 or 80 Zeds
     on them, and the price is simply one divided by the other ("en turn the money up, no se entiende
     bien lo que se quiere"). --}}
@section('content')
@include('education.money-factory._styles')
@include('partials.story')
@php
    $pic = fn ($name) => \App\Support\PlacePicture::url('money-factory', $name) ?? \App\Support\PlacePicture::url('money-factory');
    $icon = fn ($emoji) => \App\Support\Icon::url($emoji);
    $t = fn ($key, $with = []) => __('money_story.' . $key, $with);
    $inflation = [2015 => 0.2, 2016 => 0.2, 2017 => 1.5, 2018 => 1.8, 2019 => 1.2, 2020 => 0.3, 2021 => 2.6, 2022 => 8.4, 2023 => 5.4, 2024 => 2.4, 2025 => 2.1];
    $pct = fn ($value) => \App\Support\Money::number($value, 1) . (app()->getLocale() === 'en' ? '%' : "\u{00A0}%");
    // the chart's frame (SVG units)
    [$left, $right, $top, $base, $max] = [30, 636, 16, 256, 9];
    $band = ($right - $left) / count($inflation);
    $y = fn ($value) => $base - $value / $max * ($base - $top);
    $cfg = [
        'money' => \App\Support\Money::style(),
        'pct' => app()->getLocale() === 'en' ? '%' : "\u{00A0}%",
    ];
    // last year's prices of some things a student buys, in Zeds (1 Ƶ is about 1 €, Spain)
    $things = ['bread' => ['🍞', 2.5], 'bus' => ['🚌', 20], 'cinema' => ['🎬', 8], 'trainers' => ['👟', 60], 'shop' => ['🛒', 70], 'phone' => ['📱', 15]];
@endphp
<div class="st" x-data="zmStory(@js($cfg))">

    {{-- the question that opens the story, with a sum to think with: more money, the same bread, and the price? --}}
    <section class="st-part">
        <div class="st-row">
            <div>
                <figure class="st-pic"><img class="st-img" src="{{ $pic('rain') }}" alt=""></figure>
                <div class="zs-sum">
                    <div><span><img src="{{ $icon('💵') }}" alt=""><img src="{{ $icon('💵') }}" alt=""></span>{{ $t('sum_money') }}</div>
                    <i>+</i>
                    <div><span><img src="{{ $icon('🍞') }}" alt=""></span>{{ $t('sum_bread') }}</div>
                    <i>=</i>
                    <div><span><img src="{{ $icon('🏷️') }}" alt=""><b x-text="guess ? '×2' : '?'">?</b></span><em x-show="!guess">{{ $t('sum_price') }}</em><em x-show="guess" x-cloak>{{ $t('sum_double') }}</em></div>
                </div>
            </div>
            <div>
                <a class="st-crumb" href="{{ route('education.money-factory') }}">← {{ __('money.back_to_factory') }}</a>
                <h1 class="st-h" style="margin-top:10px">{{ $t('hook') }}</h1>
                <div class="st-choices st-choices--list">
                    @foreach (['rich' => '🤑', 'prices' => '🏷️', 'same' => '😴'] as $key => $emoji)
                        <button type="button" class="st-choice" :disabled="guess" :class="{ 'is-picked': guess === '{{ $key }}', 'is-right': guess && '{{ $key }}' === 'prices' }" @click="guess = '{{ $key }}'">
                            <img src="{{ $icon($emoji) }}" alt=""><span>{{ $t('hook_' . $key) }}</span>
                        </button>
                    @endforeach
                </div>
                <div aria-live="polite">
                    <p class="st-answer" x-show="guess" x-cloak x-text="guess === 'prices' ? @js($t('hook_yes')) : @js($t('hook_no'))"></p>
                </div>
            </div>
        </div>
    </section>

    {{-- print more money: money to spend ÷ loaves in the shop = price of a loaf --}}
    <section class="st-part st-in" id="tap">
        <div class="st-center">
            @unless (\App\Support\Hybrid::on())<span class="st-kicker">{{ $t('tap_kicker') }}</span>@endunless
            <h2 class="st-h">{{ $t('tap') }}</h2>
            <p class="st-p">{{ $t('tap_text') }}</p>
        </div>
        <div class="zs-print">
            <div class="st-card zs-box">
                <h3>{{ $t('tap_money') }}</h3>
                <div class="zs-bills" aria-hidden="true">
                    @for ($i = 1; $i <= 16; $i++)<i :class="{ 'is-on': {{ $i }} <= money() / 5 }" @class(['is-on' => $i <= 4])>5</i>@endfor
                </div>
                <strong x-text="zeds(money())">{{ zeds(20) }}</strong>
            </div>
            <span class="zs-op" aria-hidden="true">÷</span>
            <div class="st-card zs-box">
                <h3>{{ $t('tap_loaves') }}</h3>
                <div class="zs-eight" aria-hidden="true">@for ($i = 0; $i < 8; $i++)<img src="{{ $icon('🍞') }}" alt="">@endfor</div>
                <strong>8 <small>{{ $t('tap_always') }}</small></strong>
            </div>
            <span class="zs-op" aria-hidden="true">=</span>
            <div class="st-card zs-box zs-box--price" :class="'is-' + state()">
                <h3>{{ $t('bread_price') }}</h3>
                <div class="zs-tag"><img src="{{ $icon('🍞') }}" alt=""><img class="zs-trend" src="{{ $icon('⬆️') }}" alt="" x-show="money() > 20" x-cloak><img class="zs-trend" src="{{ $icon('⬇️') }}" alt="" x-show="money() < 20" x-cloak></div>
                <strong x-text="zeds(money() / 8)" aria-live="polite">{{ zeds(2.5) }}</strong>
            </div>
        </div>
        <div class="zs-press">
            <button type="button" class="st-btn st-btn--soft" :disabled="step === 0" @click="step--">− {{ $t('tap_less') }}</button>
            <button type="button" class="st-btn" :disabled="step === steps.length - 1" @click="step++"><img src="{{ $icon('🖨️') }}" alt=""> {{ $t('tap_more') }}</button>
            <details class="st-more">
                <summary>{{ $t('more') }}</summary>
                <div class="st-more-text">
                    @foreach (['little', 'right', 'much'] as $view)
                        <p><b>{{ __('money.' . $view . '_title') }}.</b> {{ __('money.' . $view . '_text') }}</p>
                    @endforeach
                    <p>{{ __('money.circ_intro') }}</p>
                    <p class="zm-small">{{ __('money.sim_note') }}</p>
                </div>
            </details>
        </div>
        <div class="zs-happens" aria-live="polite">
            @foreach (['less' => 'little', 'same' => 'right', 'more' => 'much', 'hyper' => 'much'] as $state => $view)
                <div x-show="state() === '{{ $state }}'" @if ($state !== 'same') x-cloak @endif>
                    <img src="{{ $pic($view) }}" alt="" loading="lazy"><p>{{ $t('tap_say.' . $state) }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- higher prices = inflation: the same banknote, fewer loaves; and one price alone isn't inflation --}}
    <section class="st-part st-in" id="inflation">
        <div class="st-row st-row--even">
            <div>
                <span class="st-kicker">{{ $t('up_kicker') }}</span>
                <h2 class="st-h">{{ $t('up') }}</h2>
                <p class="st-p">{{ $t('up_text') }}</p>
                <div class="zs-one-all">
                    <div>
                        <b class="zs-mark">❌</b>
                        <span><i><img src="{{ $icon('🍞') }}" alt=""><img src="{{ $icon('⬆️') }}" alt=""></i><i><img src="{{ $icon('🚌') }}" alt=""></i><i><img src="{{ $icon('🎬') }}" alt=""></i><i><img src="{{ $icon('👟') }}" alt=""></i></span>
                        <p>{{ $t('up_one') }}</p>
                    </div>
                    <div>
                        <b class="zs-mark">✅</b>
                        <span>@foreach (['🍞', '🚌', '🎬', '👟'] as $emoji)<i><img src="{{ $icon($emoji) }}" alt=""><img src="{{ $icon('⬆️') }}" alt=""></i>@endforeach</span>
                        <p>{{ $t('up_all') }}</p>
                    </div>
                </div>
            </div>
            <div class="st-card zs-loaves">
                <div class="zs-pays"><div class="zs-note" aria-hidden="true"><span>Ƶ</span><b>20</b></div>
                    <img src="{{ $icon('➡️') }}" alt="">
                    <div class="zs-shelf" aria-hidden="true">@for ($i = 1; $i <= 8; $i++)<img src="{{ $icon('🍞') }}" alt="" :class="{ 'is-gone': {{ $i }} > loaves() }">@endfor</div>
                </div>
                <p class="zs-state" aria-live="polite" x-text="@js($t('up_buys', ['amount' => zeds(20), 'count' => '#n'])).replaceAll('#n', loaves())"></p>
                <div>
                    <span class="zs-lab">{{ $t('up_prices') }}</span>
                    <div class="st-tabs">
                        @foreach ([[1, __('money.sim_today')], [1.25, '+25' . $cfg['pct']], [2, '×2'], [4, '×4']] as [$times, $label])
                            <button type="button" class="st-tab" :class="{ 'is-on': times === {{ $times }} }" @click="times = {{ $times }}">{{ $label }}</button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- inflation is like a tax: a little extra in every purchase --}}
    <section class="st-part st-in" id="tax">
        <div class="st-row">
            <div>
                <span class="st-kicker">{{ $t('tax_kicker') }}</span>
                <h2 class="st-h">{{ $t('tax') }}</h2>
                <p class="st-p">{{ $t('tax_text') }}</p>
                <figure class="st-pic zs-small"><img class="st-img" src="{{ $pic('tax') }}" alt="" loading="lazy"></figure>
                <details class="st-more"><summary>{{ $t('more') }}</summary><div class="st-more-text"><p>{{ $t('tax_more') }}</p></div></details>
            </div>
            <div class="st-card">
            <h3 class="st-h3 st-center" style="margin-bottom:14px">{{ $t('tax_try') }}</h3>
            <div class="zs-shop">
                @foreach ($things as $key => [$emoji, $price])
                    <button type="button" class="zs-thing" :class="{ 'is-bought': bought.{{ $key }} }" :disabled="!!bought.{{ $key }}" @click="buy('{{ $key }}', {{ round($price * .1, 2) }})">
                        <img src="{{ $icon($emoji) }}" alt="">
                        <span>{{ $t('tax_items.' . $key) }}</span>
                        <s>{{ zeds($price) }}</s><b>{{ zeds($price * 1.1) }}</b>
                        <i class="zs-extra">+{{ zeds($price * .1) }}</i>
                    </button>
                @endforeach
            </div>
            <div class="zs-jar">
                <img src="{{ $icon('🪙') }}" alt=""><span>{{ $t('tax_extra') }}</span><b x-text="zeds(extra)">{{ zeds(0) }}</b>
            </div>
            <div aria-live="polite"><p class="st-answer" x-show="Object.keys(bought).length === {{ count($things) }}" x-cloak x-transition>{{ $t('tax_done', ['amount' => zeds(array_sum(array_map(fn ($thing) => round($thing[1] * .1, 2), $things)))]) }}</p></div>
            </div>
        </div>
    </section>

    {{-- where too much money often comes from: a government's debts paid with new money, directly,
         indirectly or through inflation (Daniel, 2026-11-02: "¿no tienes que añadir también que se
         imprime dinero para pagar indirectamente las deudas del país?"). An explanation: not for
         hybrid classes. --}}
    @unless (\App\Support\Hybrid::on())
        <section class="st-part st-in" id="debts">
            <div class="st-row">
                <div>
                    <span class="st-kicker">{{ $t('debt_kicker') }}</span>
                    <h2 class="st-h">{{ $t('debt') }}</h2>
                    <p class="st-p">{{ $t('debt_text') }}</p>
                    <figure class="st-pic zs-small"><img class="st-img" src="{{ $pic('debt') }}" alt="" loading="lazy"></figure>
                    <details class="st-more">
                        <summary>{{ $t('more') }}</summary>
                        <div class="st-more-text">
                            @foreach (['direct' => '➡️', 'indirect' => '🔄', 'inflation' => '📉'] as $way => $emoji)
                                <p class="zs-way"><img src="{{ $icon($emoji) ?? $icon('💸') }}" alt=""><span>{{ __('money.debts_' . $way) }}</span></p>
                            @endforeach
                        </div>
                    </details>
                </div>
                <div class="st-card st-center">
                    <h3 class="st-h3" style="margin-bottom:14px">{{ $t('debt_owes', ['debt' => str_replace(' ', "\u{00A0}", zeds(100))]) }}</h3>
                    <div class="st-tabs">
                        <button type="button" class="st-tab" :class="{ 'is-on': !doubled }" @click="doubled = false">{{ __('money.debts_today') }}</button>
                        <button type="button" class="st-tab" :class="{ 'is-on': doubled }" @click="doubled = true">{{ __('money.debts_double') }}</button>
                    </div>
                    <div class="zs-debt" aria-hidden="true">
                        @for ($i = 1; $i <= 40; $i++)
                            <img src="{{ $icon('🍞') }}" alt="" :class="{ 'is-gone': doubled && {{ $i }} > 20 }">
                        @endfor
                    </div>
                    <p class="zs-state" aria-live="polite" x-text="doubled ? @js(__('money.debts_loaves', ['count' => 20]) . '. ' . $t('debt_after')) : @js(__('money.debts_loaves', ['count' => 40]))"></p>
                </div>
            </div>
        </section>
    @endunless

    {{-- Germany, 1923: the price of a loaf in Berlin (Bundestag, Deutsches Historisches Museum) --}}
    <section class="st-part st-in" id="germany" x-data="zmMarks(@js($cfg['money']))">
        <div class="st-row">
            <figure class="st-pic"><img class="st-img" src="{{ $pic('1923') }}" alt="" loading="lazy"></figure>
            <div>
                <span class="st-kicker">{{ $t('germany_kicker') }}</span>
                <h2 class="st-h">{{ $t('germany') }}</h2>
                <p class="st-p">{{ $t('germany_text') }}</p>
                <div class="zs-marks">
                    <span>{{ $t('germany_bread') }}</span>
                    <output aria-live="polite"><b x-text="write(now)">{{ \App\Support\Money::number(69000, 0) }}</b> {{ $t('germany_marks') }}</output>
                    <div class="st-tabs">
                        <button type="button" class="st-tab" :class="{ 'is-on': goal === 69000 }" @click="to(69000)">{{ $t('germany_dates.aug') }}</button>
                        <button type="button" class="st-tab" :class="{ 'is-on': goal !== 69000 }" @click="to(201000000000)">{{ $t('germany_dates.nov') }}</button>
                    </div>
                </div>
                <details class="st-more">
                    <summary>{{ $t('more') }}</summary>
                    <div class="st-more-text">
                        <p>{{ __('money.did_you_know') }}</p>
                        @unless (\App\Support\Hybrid::on())<p>{{ __('money.debts_germany') }}</p>@endunless
                    </div>
                </details>
            </div>
        </div>
    </section>

    {{-- the euro area's real numbers --}}
    <section class="st-part st-in" id="real" x-data="{ tip: null }">
        <div class="zs-real">
        <div>
            <span class="st-kicker">{{ $t('real_kicker') }}</span>
            <h2 class="st-h">{{ $t('real') }}</h2>
            <p class="st-p">{{ $t('real_text') }}</p>
            <div class="zs-two"><b>2022</b><span><i style="width:100%;background:#2a78d6"></i>{{ $pct(8.4) }}</span><b>{{ $t('real_goal') }}</b><span><i style="width:{{ round(2 / 8.4 * 100, 1) }}%;background:#52514e"></i>{{ $pct(2) }}</span></div>
        </div>
        <div class="st-card">
            <h3 class="st-h3">{{ __('money.chart_inflation_title') }}</h3>
            <p class="zm-small" style="margin:0">{{ __('money.chart_inflation_sub') }}</p>
            <p style="min-height:22px;margin:4px 0;font-weight:800;color:#0F2A22" aria-hidden="true" x-text="tip"></p>
            <svg class="zs-chart" viewBox="0 0 640 286" width="100%" role="img" aria-label="{{ __('money.chart_inflation_title') }}" style="display:block;overflow:visible">
                @foreach ([0, 2, 4, 6, 8] as $tick)
                    <line x1="{{ $left }}" x2="{{ $right }}" y1="{{ $y($tick) }}" y2="{{ $y($tick) }}" stroke="#E6ECEA" stroke-width="1"/>
                    <text x="{{ $left - 8 }}" y="{{ $y($tick) + 4 }}" text-anchor="end" font-size="13" fill="#5E7069">{{ $tick }}</text>
                @endforeach
                @foreach (array_values($inflation) as $i => $value)
                    @php
                        $year = array_keys($inflation)[$i];
                        $w = 30; $x = $left + $i * $band + ($band - $w) / 2; $h = $base - $y($value); $r = min(5, $h);
                    @endphp
                    <g @mouseenter="tip = @js($year . colon() . ' ' . $pct($value))" @mouseleave="tip = null">
                        <rect x="{{ $left + $i * $band }}" y="{{ $top }}" width="{{ $band }}" height="{{ $base - $top + 26 }}" fill="transparent"/>
                        <path d="M{{ $x }},{{ $base }} V{{ $base - $h + $r }} Q{{ $x }},{{ $base - $h }} {{ $x + $r }},{{ $base - $h }} H{{ $x + $w - $r }} Q{{ $x + $w }},{{ $base - $h }} {{ $x + $w }},{{ $base - $h + $r }} V{{ $base }} Z" fill="#2a78d6"/>
                        <text x="{{ $x + $w / 2 }}" y="{{ $base + 20 }}" text-anchor="middle" font-size="13" fill="#5E7069" @class(['zs-year' => $i % 2])>{{ $year }}</text>
                        @if (in_array($year, [2022, 2025], true))
                            <text x="{{ $x + $w / 2 }}" y="{{ $base - $h - 7 }}" text-anchor="middle" font-size="14" font-weight="700" fill="#0F2A22">{{ $pct($value) }}</text>
                        @endif
                    </g>
                @endforeach
                <line x1="{{ $left }}" x2="{{ $right }}" y1="{{ $y(2) }}" y2="{{ $y(2) }}" stroke="#52514e" stroke-width="2" stroke-dasharray="6 5"/>
                {{-- on the left, over the low years, so it doesn't sit on a bar --}}
                <text x="{{ $left + 4 }}" y="{{ $y(2) - 7 }}" font-size="13" font-weight="700" fill="#33443E">{{ \App\Support\Hybrid::side(__('money.chart_target'), 'target') }}</text>
                <line x1="{{ $left }}" x2="{{ $right }}" y1="{{ $base }}" y2="{{ $base }}" stroke="#8A9A95" stroke-width="1"/>
            </svg>
            <details class="zm-details">
                <summary>{{ __('money.table_view') }}</summary>
                <table class="zm-table">
                    <thead><tr><th>{{ __('money.year') }}</th><th class="num">{{ __('money.inflation') }}</th></tr></thead>
                    <tbody>
                        @foreach ($inflation as $year => $value)
                            <tr><td>{{ $year }}</td><td class="num">{{ $pct($value) }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </details>
        </div>
        </div>
    </section>

    {{-- prices also rise for other reasons: on to Holistonomy --}}
        <section class="st-part st-in">
        @if (Route::has('holistonomy.index'))
            <a class="zs-other" href="{{ route('holistonomy.game', 'domino') }}">
                <img src="{{ \App\Support\PlacePicture::url('holistonomy', 'globe') }}" alt="" loading="lazy">
                <span>
                    <strong>{{ $t('other') }}</strong>
                    <span class="zs-why" aria-hidden="true">@foreach (['🌵', '🚢', '⛽'] as $emoji)<img src="{{ $icon($emoji) }}" alt="">@endforeach<img class="zs-to" src="{{ $icon('➡️') }}" alt=""><img src="{{ $icon('🏷️') }}" alt=""><img src="{{ $icon('⬆️') }}" alt=""></span>
                    <span class="zs-other-text">{{ $t('other_text') }}</span><b class="st-btn">{{ $t('other_link') }} →</b>
                </span>
            </a>
        @endif
        <details class="st-more">
            <summary>{{ __('money.sources') }}</summary>
            <ul class="zm-sources st-more-text">
                <li><a href="https://ec.europa.eu/eurostat/databrowser/view/prc_hicp_aind/default/table" target="_blank" rel="noopener">Eurostat – HICP, annual average rate of change</a></li>
                <li><a href="https://www.ecb.europa.eu/mopo/strategy/html/index.en.html" target="_blank" rel="noopener">ECB – Monetary policy strategy</a></li>
                <li><a href="https://www.imf.org/Publications/fandd/issues/Series/Back-to-Basics/Inflation" target="_blank" rel="noopener">IMF – Inflation: Prices on the Rise</a></li>
                <li><a href="https://www.bundestag.de/parlament/geschichte/100-jahre-weimar/hyperinflation-970722" target="_blank" rel="noopener">Deutscher Bundestag – Hyperinflation 1923</a></li>
                <li><a href="https://www.dhm.de/lemo/bestand/objekt/verkauf-im-tausch-gegen-lebensmittel-1923.html" target="_blank" rel="noopener">Deutsches Historisches Museum (LeMO) – 1923</a></li>
                <li><a href="https://www.dhm.de/lemo/kapitel/weimarer-republik/innenpolitik/inflation-1923.html" target="_blank" rel="noopener">Deutsches Historisches Museum (LeMO) – Inflation 1923</a></li>
                <li><a href="https://eur-lex.europa.eu/eli/treaty/tfeu_2016/art_123/oj" target="_blank" rel="noopener">Treaty on the Functioning of the European Union – Article 123</a></li>
                <li><a href="https://curia.europa.eu/jcms/upload/docs/application/pdf/2018-12/cp180192en.pdf" target="_blank" rel="noopener">Court of Justice of the EU – Press release 192/18, Weiss and Others (2018)</a></li>
                <li><a href="https://www.imf.org/en/publications/fm/issues/2023/04/03/fiscal-monitor-april-2023" target="_blank" rel="noopener">IMF – Fiscal Monitor, April 2023 (inflation and public debt)</a></li>
            </ul>
        </details>
        </section>
</div>
<style>
    /* the sum under the first picture */
    .zs-sum { display: grid; grid-template-columns: 1fr auto 1fr auto 1fr; align-items: start; gap: 6px; margin-top: 16px; }
    .zs-sum > div { display: flex; flex-direction: column; align-items: center; gap: 6px; font: 700 14px/1.25 "Manrope", "Open Sans", sans-serif; color: #33443E; text-align: center; }
    .zs-sum span { display: flex; align-items: center; justify-content: center; height: 52px; } .zs-sum img { width: 48px; height: 48px; } .zs-sum img + img { margin-left: -18px; }
    .zs-sum em { font-style: normal; } .zs-sum b { margin-left: 4px; font: 800 28px/1 "Manrope", "Open Sans", sans-serif; color: #C8322B; } .zs-sum > i { height: 52px; display: grid; place-items: center; font: 800 26px/1 "Manrope", "Open Sans", sans-serif; color: #5E7069; }

    /* money ÷ loaves = price */
    .zs-print { display: grid; grid-template-columns: minmax(0, 1fr) auto minmax(0, 1fr) auto minmax(0, .8fr); gap: 12px; align-items: stretch; width: 100%; max-width: 960px; margin: 2px auto 0; }
    .zs-box { display: flex; flex-direction: column; align-items: center; justify-content: space-between; gap: 8px; padding: 14px 14px 12px; text-align: center; }
    .st .zs-box h3 { margin: 0; font: 800 15px/1.25 "Manrope", "Open Sans", sans-serif; color: #33443E; text-transform: none; } .zs-box > strong { font: 800 28px/1.1 "Manrope", "Open Sans", sans-serif; color: #0F2A22; font-variant-numeric: tabular-nums; white-space: nowrap; } .zs-box small { font: 700 14px/1.2 "Manrope", "Open Sans", sans-serif; color: #5E7069; }
    .zs-op { align-self: center; font: 800 34px/1 "Manrope", "Open Sans", sans-serif; color: #5E7069; }
    .zs-bills { display: grid; grid-template-columns: repeat(4, 46px); gap: 4px; align-content: center; min-height: 112px; }
    .zs-bills i { display: grid; place-items: center; height: 25px; border: 1.5px dashed #D3E0DB; border-radius: 5px; font: 800 13px/1 "Manrope", "Open Sans", sans-serif; color: transparent; transition: transform .35s cubic-bezier(.3, 1.7, .5, 1), background .2s; }
    .zs-bills i.is-on { border: 1.5px solid #1F8A66; background: radial-gradient(circle, #F4FCF8 0 9px, #BFE8D5 9.5px); color: #1F8A66; box-shadow: 0 3px 6px -3px rgba(31, 138, 102, .8); transform: rotate(-2deg); }
    .zs-eight { display: grid; grid-template-columns: repeat(4, 46px); gap: 6px; align-content: center; min-height: 120px; } .zs-eight img { width: 46px; height: 46px; }
    .zs-box--price { border: 2px solid #F2C14B; background: #FFFBEF; } .zs-tag { position: relative; display: grid; place-items: center; min-height: 120px; } .zs-tag > img:first-child { width: 88px; height: 88px; } .zs-tag .zs-trend { position: absolute; right: -36px; top: 40px; width: 40px; height: 40px; }
    .zs-box--price > strong { transform-origin: 50% 100%; transition: transform .35s cubic-bezier(.3, 1.6, .5, 1), color .2s; } .zs-box--price.is-less > strong { transform: scale(.86); color: #1F5FAD; } .zs-box--price.is-more > strong { transform: scale(1.12); color: #C8322B; } .zs-box--price.is-hyper > strong { transform: scale(1.28); color: #C8322B; }
    .st #tap .st-p { max-width: 84ch; }
    .zs-press { display: flex; justify-content: center; align-items: center; flex-wrap: wrap; gap: 12px; margin: 14px 0 12px; } .zs-press .st-more { margin: 0; } .zs-press img { width: 26px; height: 26px; } .zs-press .st-btn:disabled { opacity: .4; cursor: default; transform: none; }
    .zs-happens { display: grid; width: 100%; max-width: 760px; margin: 0 auto; } .zs-happens > div { grid-area: 1 / 1; display: grid; grid-template-columns: 150px 1fr; align-items: center; gap: 18px; padding: 8px; border-radius: 18px; background: #F1F7F5; }
    .zs-happens img { display: block; width: 150px; aspect-ratio: 16 / 9; border-radius: 12px; object-fit: cover; } .st .zs-happens p { margin: 0; font: 800 clamp(16px, 1.4vw, 19px)/1.4 "Manrope", "Open Sans", sans-serif; color: #0F2A22; }
    .st .zs-state { min-height: 1.4em; margin: 12px 0 4px; font: 800 clamp(16px, 1.4vw, 19px)/1.4 "Manrope", "Open Sans", sans-serif; color: #0F2A22; text-align: center; }
    .zs-loaves { display: flex; flex-direction: column; align-items: center; gap: 16px; padding: 24px 20px; }
    .zs-pays { display: flex; align-items: center; justify-content: center; gap: 14px; width: 100%; } .zs-pays > img { width: 34px; height: 34px; flex: none; }
    .zs-one-all { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; margin-top: 18px; } .zs-mark { position: absolute; right: -8px; top: -10px; font-size: 24px; line-height: 1; } .zs-one-all > div { position: relative; padding: 14px 10px 12px; border-radius: 16px; background: #F1F7F5; text-align: center; } .zs-one-all span { display: flex; justify-content: center; gap: 4px; }
    .zs-one-all i { position: relative; } .zs-one-all i img { width: 38px; height: 38px; } .zs-one-all i img + img { position: absolute; right: -5px; bottom: -7px; width: 21px; height: 21px; } .st .zs-one-all p { margin: 12px 0 0; font: 700 15px/1.35 "Manrope", "Open Sans", sans-serif; color: #0F2A22; }
    .zs-note { display: flex; align-items: center; justify-content: space-between; flex: none; width: 138px; height: 70px; padding: 0 12px; border: 3px solid #1F8A66; border-radius: 12px; background: repeating-radial-gradient(circle at 30% 50%, #F0FAF5 0 6px, #D9F1E6 6px 8px); color: #1F8A66; font: 800 30px/1 "Manrope", "Open Sans", sans-serif; box-shadow: 0 12px 26px -12px rgba(31, 138, 102, .7); transform: rotate(-3deg); }
    .zs-note span { width: 42px; height: 42px; display: grid; place-items: center; border-radius: 99px; background: #F4FCF8; border: 2px solid #1F8A66; font-size: 24px; }
    .zs-shelf { display: grid; grid-template-columns: repeat(4, minmax(0, 58px)); gap: 8px; justify-content: center; padding: 4px 6px 8px; border-bottom: 9px solid #D79A5E; border-radius: 4px; }
    .zs-shelf img, .zs-debt img { width: 100%; height: auto; transition: opacity .4s, transform .4s, filter .4s; }
    .zs-shelf img.is-gone, .zs-debt img.is-gone { opacity: .16; filter: grayscale(1); transform: scale(.72); }
    .zs-lab { margin-right: 8px; font-weight: 800; color: #33443E; }
    .zs-small { width: min(100%, 340px); margin: 4px 0 6px; } .zs-small img.st-img { max-height: 25svh; }
    .zs-shop { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; }
    .zs-thing { position: relative; display: flex; flex-direction: column; align-items: center; gap: 2px; padding: 8px 8px 9px; border: 2px solid #D9E4E0; border-radius: 18px; background: #fff; font-size: 15px; font-weight: 700; color: #0F2A22; cursor: pointer; transition: transform .15s, border-color .15s; }
    .zs-thing:hover:not(:disabled) { transform: translateY(-3px); border-color: #00A47D; }
    .zs-thing img { width: 50px; height: 50px; }
    .zs-thing s { font-size: 14px; font-weight: 600; color: #5E7069; } .zs-thing b { font-size: 17px; font-variant-numeric: tabular-nums; }
    .zs-thing.is-bought { background: #EAF9F3; border-color: #A7E3CD; cursor: default; }
    .zs-extra { position: absolute; top: -12px; right: -6px; padding: 4px 9px; border-radius: 99px; background: #C8322B; color: #fff; font: 800 13px/1.2 "Manrope", "Open Sans", sans-serif; opacity: 0; transform: scale(.4); transition: opacity .25s, transform .35s cubic-bezier(.3, 1.7, .5, 1); }
    .zs-thing.is-bought .zs-extra { opacity: 1; transform: none; }
    .zs-jar { display: flex; align-items: center; justify-content: center; gap: 12px; margin-top: 14px; font-size: 17px; font-weight: 700; color: #33443E; }
    .zs-jar img { width: 36px; height: 36px; } .zs-jar b { white-space: nowrap; font: 800 26px/1 "Manrope", "Open Sans", sans-serif; color: #C8322B; font-variant-numeric: tabular-nums; }
    .zs-debt { display: grid; grid-template-columns: repeat(10, minmax(0, 44px)); gap: 5px; justify-content: center; margin: 16px 0 4px; }
    .st .zs-way { display: grid; grid-template-columns: 40px 1fr; gap: 14px; align-items: start; margin-bottom: 14px; } .zs-way img { width: 40px; height: 40px; }
    .zs-real { display: grid; grid-template-columns: minmax(0, .72fr) minmax(0, 1fr); gap: clamp(22px, 3.4vw, 44px); align-items: center; width: 100%; } .zs-real .st-card { min-width: 0; }
    .zs-two { display: grid; grid-template-columns: auto 1fr; gap: 8px 14px; align-items: center; margin-top: 8px; font: 700 15px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zs-two span { display: flex; align-items: center; gap: 8px; padding-right: 62px; white-space: nowrap; } .zs-two i { display: block; flex: none; height: 18px; border-radius: 0 4px 4px 0; }
    .zs-marks { margin: 4px 0 6px; padding: 18px 20px; border-radius: 20px; background: #1F2A2A; color: #F4E9CE; }
    .zs-marks > span { display: block; font-size: 15px; } .zs-marks output { display: block; margin: 6px 0 14px; font: 700 17px/1.3 "Manrope", "Open Sans", sans-serif; }
    .zs-marks output b { display: block; font: 800 clamp(24px, 2.7vw, 34px)/1.15 "Manrope", "Open Sans", sans-serif; color: #FFD34D; font-variant-numeric: tabular-nums; }
    .zs-other { display: flex; align-items: center; gap: clamp(18px, 4vw, 48px); padding: clamp(20px, 3vw, 36px); border-radius: 26px; background: linear-gradient(120deg, #D8F0FF, #E4F8E4); }
    .zs-other > img { width: clamp(120px, 20vw, 220px); height: auto; flex: none; } .zs-other strong { display: block; font: 800 clamp(22px, 2.6vw, 32px)/1.15 "Manrope", "Open Sans", sans-serif; color: #0F2A22; }
    .zs-why { display: flex; align-items: center; gap: 8px; margin: 14px 0 4px; } .zs-why img { width: 46px; height: 46px; } .zs-why .zs-to { width: 28px; height: 28px; }
    .zs-other-text { display: block; margin: 8px 0 16px; font-size: 18px; line-height: 1.45; color: #33443E; }
    @media (max-width: 860px) {
        .zs-real { grid-template-columns: minmax(0, 1fr); } .zs-small { display: none; } .zs-one-all { margin-top: 8px; }
        /* money and loaves side by side, and the price under them */
        .zs-print { grid-template-columns: minmax(0, 1fr) auto minmax(0, 1fr); gap: 8px; } .zs-print .zs-op:nth-of-type(2) { display: none; } .zs-box--price { grid-column: 1 / -1; flex-direction: row; flex-wrap: wrap; justify-content: center; gap: 4px 20px; padding: 8px 14px; } .zs-box--price h3 { width: 100%; }
        .zs-tag { min-height: 0; } .zs-tag > img:first-child { width: 48px; height: 48px; } .zs-tag .zs-trend { right: -14px; top: 18px; width: 28px; height: 28px; } .zs-box--price > strong { margin-left: 14px; }
        .zs-box { padding: 10px 8px; } .zs-bills, .zs-eight { grid-template-columns: repeat(4, minmax(0, 32px)); gap: 4px; min-height: 90px; } .zs-bills i { height: 19px; font-size: 12px; } .zs-eight img { width: 100%; height: auto; } .zs-box > strong { font-size: 22px; }
        .zs-happens > div { grid-template-columns: 92px 1fr; gap: 12px; } .zs-happens img { width: 92px; aspect-ratio: 1; } .zs-press { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin: 10px 0; } .zs-press .st-btn { padding: 9px 10px; font-size: 14px; } .zs-press .st-more { grid-column: 1 / -1; justify-self: center; order: 3; } #tap .st-kicker { display: none; } #tap .st-p { margin-bottom: 10px; font-size: 15px; line-height: 1.4; }
        .zs-sum img { width: 38px; height: 38px; } .zs-sum span, .zs-sum > i { height: 40px; } .zs-sum { margin-top: 10px; }
    }
    @media (max-width: 520px) { .zs-shop { gap: 8px; } .zs-thing { padding: 6px 4px; font-size: 13px; } .zs-thing img { width: 40px; height: 40px; } .zs-thing b { font-size: 15px; } .zs-other { flex-direction: column; text-align: center; } .zs-why { justify-content: center; } .zs-why img { width: 38px; height: 38px; }
        .zs-pays { gap: 8px; } .zs-note { width: 104px; height: 56px; font-size: 22px; } .zs-note span { width: 32px; height: 32px; font-size: 18px; } .zs-pays > img { width: 24px; height: 24px; }
        /* the chart is drawn at half its size: bigger letters, every other year */
        .zs-chart text { font-size: 22px; } .zs-chart .zs-year { display: none; } }
    @media (prefers-reduced-motion: reduce) { .zs-shelf img, .zs-debt img, .zs-extra, .zs-bills i, .zs-box--price > strong { transition: none; } }
</style>
<script>
    // The bakery always bakes 8 loaves; the Money Factory prints more or less money (a simple model: prices follow the money).
    window.zmStory = function (cfg) {
        return {
            cfg, guess: null, bread: 2.5, step: 1, steps: [10, 20, 40, 80], times: 1, doubled: false, bought: {}, extra: 0,
            money() { return this.steps[this.step]; },
            state() { return ['less', 'same', 'more', 'hyper'][this.step]; },
            loaves() { return Math.floor(20 / (this.bread * this.times)); },
            buy(thing, more) { if (this.bought[thing]) return; this.bought = { ...this.bought, [thing]: true }; this.extra += more; },
            zeds(value) { const number = stMoney(cfg.money, value, Math.round(value * 100) % 100 ? 2 : 0); return cfg.money.before ? 'Ƶ\u00A0' + number : number + ' Ƶ'; },
        };
    };
    // The price of a loaf in Berlin runs up through all its zeros.
    window.zmMarks = function (style) {
        return {
            now: 69000, goal: 69000, run: 0,
            write(value) { return stMoney(style, Math.round(value), 0); },
            to(goal) {
                this.goal = goal;
                const run = ++this.run, from = Math.log(this.now), start = performance.now(), time = matchMedia('(prefers-reduced-motion: reduce)').matches ? 1 : 1800;
                const go = () => { if (run !== this.run) return; const k = Math.min(1, (performance.now() - start) / time); this.now = k === 1 ? goal : Math.exp(from + (Math.log(goal) - from) * k); if (k < 1) requestAnimationFrame(go); };
                go();
            },
        };
    };
</script>
@endsection
