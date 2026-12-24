@extends('layouts.profile')

@section('title', __('finhero.library.all_title'))

{{-- Every level's Library (FinheroStudentController::libraryIndex; Daniel, 2026-11-09: "la librería también es
     diferente para los niveles ... y todas se pueden ver"), in chunks (2026-11-16: "you feel overwhelmed by all the
     lessons ... present this in chunks, so that it's manageable"): what is for the student now, then one level at a
     time - their own first - its modules in blocks of months with this month's block open. A module assigned to their
     class earns points, any other is practice. --}}
@section('content')
@php $now = $forYou->isNotEmpty() ? $forYou : $thisMonth; @endphp
<div class="zli" x-data="{ tab: 0, count: {{ $shelves->count() }}, go(n) { this.tab = (n + this.count) % this.count; this.$nextTick(() => this.$refs['tab' + this.tab].focus()); } }">
    <header class="zli-head">
        <x-icon3d e="📚" class="zli-head-icon" />
        <div>
            <h1 class="zli-title">{{ __('finhero.library.all_title') }}</h1>
            <p class="zli-intro">{{ __('finhero.library.all_intro') }}</p>
        </div>
    </header>

    @if ($now->isNotEmpty())
        <section class="zli-now" aria-labelledby="zli-now-title">
            <h2 id="zli-now-title">{{ __($forYou->isNotEmpty() ? 'finhero.library.for_you' : 'finhero.library.this_month') }}</h2>
            <p class="zli-now-hint">{{ __($forYou->isNotEmpty() ? 'finhero.library.for_you_hint' : 'finhero.library.this_month_hint') }}</p>
            <ul class="zli-list zli-list-now">
                @foreach ($now->take(4) as $row)
                    <li>@include('finhero._library-row', ['row' => $row])</li>
                @endforeach
            </ul>
        </section>
    @endif

    @if ($shelves->isEmpty())
        <p class="zli-none">{{ __('finhero.library.none') }}</p>
    @else
        <div class="zli-tabs" role="tablist" aria-label="{{ __('finhero.library.levels_label') }}">
            @foreach ($shelves as $i => $shelf)
                <button type="button" role="tab" class="zli-tab {{ $i ? '' : 'is-on' }}" id="zli-tab-{{ $i }}" aria-controls="zli-panel-{{ $i }}" x-ref="tab{{ $i }}"
                        :class="{ 'is-on': tab === {{ $i }} }" :aria-selected="tab === {{ $i }} ? 'true' : 'false'" :tabindex="tab === {{ $i }} ? 0 : -1"
                        aria-selected="{{ $i ? 'false' : 'true' }}" @click="tab = {{ $i }}"
                        @keydown.arrow-right.prevent="go(tab + 1)" @keydown.arrow-left.prevent="go(tab - 1)">
                    {{ $shelf['level'] ? __('finhero.library.levels.' . $shelf['level']->name) : __('finhero.library.every_level') }}
                    @if ($shelf['own'])<span class="zli-own">{{ __('finhero.library.your_level') }}</span>@endif
                </button>
            @endforeach
        </div>

        @foreach ($shelves as $i => $shelf)
            <section class="zli-panel" role="tabpanel" id="zli-panel-{{ $i }}" aria-labelledby="zli-tab-{{ $i }}" x-show="tab === {{ $i }}" @if ($i) x-cloak @endif>
                @foreach ($shelf['blocks'] as $block)
                    @php $doneHere = $block['rows']->where('done', true)->count(); @endphp
                    <details class="zli-block" data-months="{{ $block['from'] }}-{{ $block['to'] }}" {{ $block['open'] ? 'open' : '' }}>
                        <summary>
                            <span class="zli-block-title">{{ __('finhero.library.months', ['from' => $block['from'], 'to' => $block['to']]) }}</span>
                            <span class="zli-block-meta">
                                {{ trans_choice('finhero.library.module_count', $block['rows']->count(), ['count' => $block['rows']->count()]) }}
                                @if ($doneHere) · {{ trans_choice('finhero.library.done_count', $doneHere, ['count' => $doneHere]) }}@endif
                            </span>
                            <span class="zli-chevron" aria-hidden="true"></span>
                        </summary>
                        <ul class="zli-list">
                            @foreach ($block['rows'] as $row)
                                <li>@include('finhero._library-row', ['row' => $row])</li>
                            @endforeach
                        </ul>
                    </details>
                @endforeach
            </section>
        @endforeach
    @endif
</div>

<style>
    .zli { max-width: 1040px; margin: 0 auto; padding: 8px 4px 24px; color: #0F2A22; }
    .zli-head { display: flex; align-items: center; gap: 16px; margin-bottom: 18px; }
    .zli-head-icon { flex: none; width: 84px; height: 84px; object-fit: contain; filter: drop-shadow(0 8px 10px rgba(15, 42, 34, .18)); }
    .zli-title { font: 800 26px/1.2 "Manrope", sans-serif; margin: 0 0 4px; }
    .zli-intro { margin: 0; font-size: 16px; color: #3F524B; max-width: 62ch; }

    .zli-now { background: linear-gradient(135deg, #E7FBF3, #F7FCFA 70%); border: 1px solid #B7E3D6; border-radius: 16px; padding: 16px 18px; margin-bottom: 20px; }
    .zli-now h2 { font: 800 18px/1.3 "Manrope", sans-serif; margin: 0 0 2px; color: #016950; }
    .zli-now-hint { margin: 0 0 12px; font-size: 14px; color: #3F524B; }

    .zli-tabs { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 12px; }
    .zli-tab { display: inline-flex; align-items: center; gap: 8px; min-height: 44px; padding: 8px 16px; border-radius: 999px; border: 1px solid #D2DDDB; background: #fff;
        font: 700 15px/1.2 "Manrope", sans-serif; color: #3F524B; cursor: pointer; transition: background .15s, border-color .15s, color .15s; }
    .zli-tab:hover { border-color: #00A47D; color: #016950; }
    .zli-tab:focus-visible { outline: 3px solid #00A47D; outline-offset: 2px; }
    .zli-tab.is-on { background: #016950; border-color: #016950; color: #fff; }
    .zli-own { font-size: 12px; font-weight: 800; background: #00A47D; color: #fff; border-radius: 999px; padding: 2px 8px; }
    .zli-tab.is-on .zli-own { background: #fff; color: #016950; }

    .zli-block { background: #fff; border: 1px solid #D2DDDB; border-radius: 16px; margin-bottom: 10px; overflow: hidden; }
    .zli-block summary { display: flex; align-items: center; flex-wrap: wrap; gap: 4px 12px; padding: 14px 18px; cursor: pointer; list-style: none; min-height: 56px; }
    .zli-block summary::-webkit-details-marker { display: none; }
    .zli-block summary:focus-visible { outline: 3px solid #00A47D; outline-offset: -3px; }
    .zli-block-title { font: 800 17px/1.3 "Manrope", sans-serif; }
    .zli-block-meta { font-size: 14px; color: #5E7069; }
    .zli-chevron { margin-left: auto; width: 10px; height: 10px; border-right: 2.5px solid #016950; border-bottom: 2.5px solid #016950; transform: rotate(45deg); transition: transform .2s; }
    .zli-block[open] .zli-chevron { transform: rotate(225deg); }
    .zli-block[open] summary { border-bottom: 1px solid #E6ECEA; }
    .zli-block .zli-list { padding: 12px 14px 14px; }

    .zli-list { list-style: none; margin: 0; padding: 0; display: grid; grid-template-columns: repeat(auto-fill, minmax(212px, 1fr)); gap: 14px; }
    /* a module is the cover of a book: its picture on a colour, its name under it */
    .zli-module { position: relative; display: flex; flex-direction: column; border: 1px solid #D2DDDB; border-radius: 16px; background: #fff; overflow: hidden;
        color: inherit; text-decoration: none; height: 100%; transition: border-color .15s, box-shadow .2s, transform .2s; }
    .zli-module:hover, .zli-module:focus-visible { border-color: #00A47D; box-shadow: 0 12px 26px rgba(1, 105, 80, .16); transform: translateY(-3px); outline: none; }
    .zli-module:focus-visible { outline: 3px solid #00A47D; outline-offset: 2px; }
    .zli-cover { position: relative; display: grid; place-items: center; height: 116px; background: linear-gradient(140deg, var(--a), var(--b)); overflow: hidden; }
    .zli-cover::before, .zli-cover::after { content: ""; position: absolute; border-radius: 50%; background: rgba(255, 255, 255, .28); }
    .zli-cover::before { width: 130px; height: 130px; left: -46px; bottom: -70px; }
    .zli-cover::after { width: 90px; height: 90px; right: -26px; top: -40px; }
    .zli-cover[data-c="0"] { --a: #BFF0DF; --b: #7FD9BC; }
    .zli-cover[data-c="1"] { --a: #FFE7B0; --b: #FFC86B; }
    .zli-cover[data-c="2"] { --a: #CFE4FF; --b: #8DBDF7; }
    .zli-cover[data-c="3"] { --a: #FFD5CC; --b: #FFA594; }
    .zli-cover[data-c="4"] { --a: #E3D9FF; --b: #B7A1F5; }
    .zli-cover[data-c="5"] { --a: #D9F3B8; --b: #A8D870; }
    .zli-cover[data-c="6"] { --a: #FFD3E6; --b: #FA9CC4; }
    .zli-cover[data-c="7"] { --a: #C8F1F7; --b: #7FD3E2; }
    .zli-icon { position: relative; z-index: 1; font-size: 62px; line-height: 1; display: grid; place-items: center; filter: drop-shadow(0 8px 8px rgba(15, 42, 34, .22)); transition: transform .25s; }
    .zli-icon img { width: 80px; height: 80px; object-fit: contain; }
    .zli-module:hover .zli-icon { transform: scale(1.1) rotate(-4deg); }
    .zli-text { flex: 1; display: flex; flex-direction: column; gap: 5px; padding: 11px 14px 14px; }
    .zli-month { font-size: 12px; font-weight: 800; letter-spacing: .04em; text-transform: uppercase; color: #00805F; }
    .zli-name { font-weight: 700; font-size: 15.5px; line-height: 1.3; text-wrap: balance; }
    .zli-meta { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 4px 8px; }
    .zli-tag { flex: none; font-size: 12px; font-weight: 700; color: #5E7069; background: #F1F4F3; border-radius: 999px; padding: 3px 9px; }
    .zli-tag.is-assigned { color: #6F5410; background: #FFF5D4; }
    .zli-tag.is-done { color: #fff; background: #00805F; }
    .zli-none { font-size: 16px; }
    @media (max-width: 520px) { .zli-list { grid-template-columns: repeat(2, 1fr); gap: 10px; } .zli-cover { height: 96px; } .zli-icon { font-size: 50px; } .zli-icon img { width: 64px; height: 64px; } }
    @media (prefers-reduced-motion: reduce) { .zli-chevron, .zli-module, .zli-icon { transition: none; } .zli-module:hover, .zli-module:hover .zli-icon { transform: none; } }
</style>
@endsection
