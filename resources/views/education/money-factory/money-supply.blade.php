@extends('layouts.profile')

@section('title', __('money.supply_title'))

{{-- The money supply, for the advanced levels (Daniel, 2026-11-02: "con una
     opción de click, se puede explicar más al respecto, para los niveles
     avanzados, los tipos de dinero que hay ... M1, M2, M3, pero esto en una
     sección aparte"). The ECB's definitions, and the euro area's real money
     in September 2026 (ECB press release of 27 October 2026, EUR billions). In pictures since
     2026-12-24: one euro in eleven, the rings one at a time, then the real numbers. --}}
@section('content')
@include('education.money-factory._styles')
@include('partials.story')
@php
    // [key, EUR billions, colour] - each ring adds one part
    $parts = [
        ['cash', 1618, '#2a78d6'],
        ['overnight', 9715, '#eb6834'],
        ['short', 5158, '#1baf7a'],
        ['market', 1225, '#eda100'],
    ];
    // the ECB's own totals (its parts are rounded, so they add up to one less)
    [$m1, $m2, $m3] = [11334, 16492, 17717];
    // the rings, inside out: [key, radius, colour]
    $rings = [['m3', 148, '#eda100'], ['m2', 116, '#1baf7a'], ['m1', 84, '#eb6834'], ['cash', 48, '#2a78d6']];
    $pic = fn ($name) => \App\Support\PlacePicture::url('money-factory', $name) ?? \App\Support\PlacePicture::url('money-factory');
    $n = fn ($value) => \App\Support\Money::number($value, 0);
@endphp
<div class="st" x-data="{ ring: 'cash' }">
    {{-- one euro in eleven is cash: the other ten are numbers in accounts --}}
    <section class="st-part st-center">
        <p style="margin:0 0 8px;display:flex;flex-wrap:wrap;gap:8px 18px;align-items:center;justify-content:center"><a class="st-crumb" href="{{ route('education.money-factory') }}">← {{ __('money.back_to_factory') }}</a><span class="st-kicker" style="margin:0">{{ __('money.advanced') }}</span></p>
        <h1 class="st-h">{{ __('money.supply_title') }}</h1>
        <div class="zr-eleven" aria-hidden="true">
            @for ($i = 0; $i < 11; $i++)
                <img src="{{ \App\Support\Icon::url($i ? '📱' : '💶') }}" alt="" @class(['is-cash' => ! $i])>
            @endfor
        </div>
        <p class="st-p" style="font-weight:700;color:#0F2A22">{{ __('money.supply_share', ['cash' => $n(1618), 'm3' => $n($m3)]) }}</p>
        <details class="st-more">
            <summary>{{ __('money_story.more') }}</summary>
            <div class="st-more-text" style="text-align:left"><p>{{ __('money.supply_intro') }}</p></div>
        </details>
    </section>

    {{-- the rings: each one adds a part to the one inside --}}
    <section class="st-part st-in st-center">
        <div class="st-tabs">
            @foreach (['cash', 'm1', 'm2', 'm3'] as $key)
                <button type="button" class="st-tab" :class="{ 'is-on': ring === '{{ $key }}' }" @click="ring = '{{ $key }}'">{{ $key === 'cash' ? __('money.ring_cash') : strtoupper($key) }}</button>
            @endforeach
        </div>
        <div class="st-card zr-open" style="margin-top:18px">
            <svg class="zr-svg" viewBox="0 0 310 310" aria-hidden="true">
                @foreach ($rings as [$key, $r, $colour])
                    <g @click="ring = '{{ $key }}'">
                        <circle cx="155" cy="{{ 304 - $r }}" r="{{ $r }}" fill="#fff"/>
                        <circle cx="155" cy="{{ 304 - $r }}" r="{{ $r }}" fill="{{ $colour }}" stroke="{{ $colour }}" stroke-width="3" :fill-opacity="order.indexOf('{{ $key }}') <= order.indexOf(ring) ? .42 : .08" x-data="{ order: ['cash', 'm1', 'm2', 'm3'] }"/>
                        @if ($key !== 'cash')
                            <text x="155" y="{{ 304 - 2 * $r + 25 }}" text-anchor="middle" font-size="18" font-weight="800" fill="#0F2A22">{{ strtoupper($key) }}</text>
                        @endif
                    </g>
                @endforeach
                <image href="{{ \App\Support\Icon::url('💶') }}" x="125" y="226" width="60" height="60" style="pointer-events:none"/>
            </svg>
            <div class="zr-texts" aria-live="polite">
                @foreach (['cash', 'm1', 'm2', 'm3'] as $key)
                    <div x-show="ring === '{{ $key }}'" @if (! $loop->first) x-cloak @endif>
                        <h2 class="st-h zr-h">{{ __('money.ring_' . $key) }}</h2>
                        <p class="st-p">{{ __('money.ring_' . $key . '_text') }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- the real numbers --}}
    <section class="st-part st-in">
    <div class="zm-card" x-data="{ tip: null }">
        <h2>{{ __('money.supply_chart_title') }}</h2>
        <p class="zm-small" style="margin:-6px 0 12px">{{ __('money.supply_chart_sub') }}</p>

        {{-- M1, M2, M3: brackets over the bar --}}
        <div class="zm-brackets" aria-hidden="true">
            @foreach ([['M1', $m1], ['M2', $m2], ['M3', $m3]] as [$name, $value])
                <div class="zm-bracket" style="width:{{ round($value / $m3 * 100, 2) }}%"><span>{{ $name }} · {{ $n($value) }}</span></div>
            @endforeach
        </div>
        <div class="zm-stack" role="img" aria-label="{{ __('money.supply_chart_title') }}">
            @foreach ($parts as [$key, $value, $colour])
                <span style="flex:{{ $value }};background:{{ $colour }}"
                      @mouseenter="tip = @js(__('money.seg_' . $key) . colon() . ' ' . $n($value) . ' ' . __('money.billions') . ' (' . \App\Support\Money::number($value / $m3 * 100, 1) . ' %)')"
                      @mouseleave="tip = null"></span>
            @endforeach
        </div>
        <p class="zm-tip" x-show="tip" x-text="tip" x-cloak></p>
        <ul class="zm-legend">
            @foreach ($parts as [$key, $value, $colour])
                <li><span class="zm-sw" style="background:{{ $colour }}"></span>{{ __('money.seg_' . $key) }}<b>{{ $n($value) }}</b></li>
            @endforeach
        </ul>
        <details class="zm-details">
            <summary>{{ __('money.table_view') }}</summary>
            <table class="zm-table">
                <tbody>
                    @foreach ($parts as [$key, $value])
                        <tr><td>{{ __('money.seg_' . $key) }}</td><td class="num">{{ $n($value) }}</td></tr>
                    @endforeach
                    <tr><th>M1</th><th class="num">{{ $n($m1) }}</th></tr>
                    <tr><th>M2</th><th class="num">{{ $n($m2) }}</th></tr>
                    <tr><th>M3</th><th class="num">{{ $n($m3) }}</th></tr>
                </tbody>
            </table>
        </details>
    </div>
    </section>

    @foreach (['banks' => \App\Support\PlacePicture::url('finhero/compare') ?? $pic('swap'), 'watch' => $pic('much')] as $key => $src)
        <section class="st-part st-in">
            <div class="st-row{{ $loop->first ? '' : ' st-row--flip' }}">
                <figure class="st-pic"><img class="st-img" src="{{ $src }}" alt="" loading="lazy"></figure>
                <div>
                    <h2 class="st-h">{{ __('money.' . $key . '_title') }}</h2>
                    <p class="st-p">{{ __('money.' . $key . '_text') }}</p>
                </div>
            </div>
            @if ($loop->last)
                <details class="st-more">
                    <summary>{{ __('money.sources') }}</summary>
                    <ul class="zm-sources st-more-text">
                        <li><a href="https://www.bde.es/f/webbe/GAP/Secciones/SalaPrensa/ComunicadosBCE/NotasInformativasBCE/26/presbce2026-144en.pdf" target="_blank" rel="noopener">ECB – Monetary developments in the euro area: September 2026 (27/10/2026)</a></li>
                        <li><a href="https://www.ecb.europa.eu/stats/money_credit_banking/monetary_aggregates/html/index.en.html" target="_blank" rel="noopener">ECB – Monetary aggregates</a></li>
                        <li><a href="https://www.bankofengland.co.uk/quarterly-bulletin/2014/q1/money-creation-in-the-modern-economy" target="_blank" rel="noopener">Bank of England – Money creation in the modern economy (2014)</a></li>
                    </ul>
                </details>
            @endif
        </section>
    @endforeach
</div>
<style>
    .zr-eleven { display: flex; flex-wrap: wrap; justify-content: center; gap: 10px; margin: 26px 0 16px; }
    .zr-eleven img { width: clamp(46px, 6.6vw, 74px); height: auto; aspect-ratio: 1; padding: 8px; border-radius: 18px; background: #EEF3F8; }
    .zr-eleven img.is-cash { background: #DDF6EA; box-shadow: 0 0 0 3px #00A47D; }
    .zr-open { width: 100%; display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: clamp(20px, 4vw, 56px); align-items: center; padding: clamp(16px, 2.4vw, 32px); text-align: left; }
    .zr-svg { display: block; width: 100%; max-width: min(440px, 54svh); margin: 0 auto; }
    .zr-svg g { cursor: pointer; outline: none; } .zr-svg circle { transition: fill-opacity .25s, stroke-width .2s; } .zr-svg g:hover circle, .zr-svg g:focus-visible circle { stroke-width: 6; }
    .st .zr-h.st-h { font-size: clamp(22px, 2.2vw, 28px); } .st .st-center .zr-texts .st-p, .st .st-center .zr-h.st-h { margin-left: 0; margin-right: 0; max-width: none; }
    @media (max-width: 860px) { .zr-open { grid-template-columns: 1fr; gap: 10px; } .zr-svg { max-width: 30svh; } }
    .zm-brackets { display: flex; flex-direction: column; gap: 3px; margin-bottom: 6px; }
    .zm-bracket { border: 1.5px solid #8A9A95; border-bottom: 0; border-radius: 6px 6px 0 0; height: 19px; position: relative; }
    .zm-bracket span { position: absolute; left: 6px; top: -1px; font-size: 12px; font-weight: 800; color: #44564F; background: #fff; padding: 0 4px; line-height: 15px; white-space: nowrap; }
    .zm-stack { display: flex; gap: 2px; height: 34px; }
    .zm-stack span { display: block; min-width: 4px; cursor: default; }
    .zm-stack span:first-child { border-radius: 4px 0 0 4px; }
    .zm-stack span:last-child { border-radius: 0 4px 4px 0; }
    .zm-tip { margin: 8px 0 0 !important; font-size: 13px !important; font-weight: 700; color: #0F2A22 !important; }
    .zm-legend { list-style: none; margin: 12px 0 0; padding: 0; display: grid; grid-template-columns: 1fr; gap: 6px; font-size: 14px; color: #33443E; }
    .zm-legend li { display: flex; align-items: center; gap: 8px; }
    .zm-legend b { margin-left: auto; font-variant-numeric: tabular-nums; color: #0F2A22; }
    .zm-sw { width: 12px; height: 12px; border-radius: 3px; flex: none; }
</style>
@endsection
