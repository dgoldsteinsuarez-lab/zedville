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
        <span class="zli-head-icon" aria-hidden="true">📚</span>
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
    .zli { max-width: 880px; margin: 0 auto; padding: 8px 4px 24px; color: #0F2A22; }
    .zli-head { display: flex; align-items: center; gap: 16px; margin-bottom: 18px; }
    .zli-head-icon { flex: none; width: 60px; height: 60px; border-radius: 16px; background: #E7FBF3; display: grid; place-items: center; font-size: 32px; }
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

    .zli-list { list-style: none; margin: 0; padding: 0; display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 8px; }
    .zli-module { display: flex; align-items: center; gap: 12px; padding: 10px 12px; border: 1px solid #D2DDDB; border-radius: 12px; background: #fff;
        color: inherit; text-decoration: none; min-height: 60px; height: 100%; transition: border-color .15s, box-shadow .15s; }
    .zli-module:hover, .zli-module:focus-visible { border-color: #00A47D; box-shadow: 0 4px 14px rgba(1, 105, 80, .10); outline: none; }
    .zli-module.is-done { background: #F3FBF8; border-color: #B7E3D6; }
    .zli-icon { flex: none; width: 40px; height: 40px; border-radius: 12px; background: #E7FBF3; display: grid; place-items: center; font-size: 22px; }
    .zli-text { flex: 1; min-width: 0; display: flex; flex-direction: column; gap: 4px; }
    .zli-meta { display: flex; align-items: center; justify-content: space-between; gap: 8px; }
    .zli-month { font-size: 12px; font-weight: 800; letter-spacing: .04em; text-transform: uppercase; color: #00A47D; }
    .zli-name { font-weight: 700; font-size: 15px; line-height: 1.3; }
    .zli-tag { flex: none; font-size: 12px; font-weight: 700; color: #5E7069; background: #F1F4F3; border-radius: 999px; padding: 3px 9px; }
    .zli-tag.is-assigned { color: #8a6d1d; background: #FFF5D4; }
    .zli-tag.is-done { color: #016950; background: #DDF5EC; }
    .zli-none { font-size: 16px; }
    @media (prefers-reduced-motion: reduce) { .zli-chevron { transition: none; } }
</style>
@endsection
