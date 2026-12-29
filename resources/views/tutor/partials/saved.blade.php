{{-- What a student saves, in a cell of My Students (App\Services\SaverService; Daniel, 2026-12-29): the last six months in
     tiny columns, this month's share, and a warning when two whole months went by without putting anything aside. Expects $months. --}}
@php
    $idle = \App\Services\SaverService::idle($months);
    $some = array_slice($months, -6);
    $top = max(20, ...array_map(fn ($one) => abs($one['percent']), $some ?: [['percent' => 0]]));
    $percent = fn ($one) => ($one['percent'] < 0 ? '−' : '') . \App\Support\Money::percent(abs($one['percent']) / 100, 'en');
@endphp
@if (!$months)—
@else
    <span class="zsv" role="img" aria-label="{{ collect($some)->map(fn ($one) => $one['month']->format('F') . ' ' . $percent($one))->implode(', ') }}" title="{{ collect($some)->map(fn ($one) => $one['month']->format('M') . ' ' . $percent($one))->implode(' · ') }}">@foreach ($some as $one)<i @class(['is-now' => $loop->last, 'is-under' => $one['percent'] < 0]) style="height: {{ max(2, round(26 * abs($one['percent']) / $top)) }}px"></i>@endforeach</span>
    <strong>{{ $percent(end($months)) }}</strong> this month
    @if ($idle >= \App\Services\SaverService::IDLE)<br><small style="color: #8C1D18; font-weight: 700">nothing for {{ $idle }} months</small>@endif
@endif
@once
<style>.zsv { display: inline-flex; align-items: flex-end; gap: 2px; height: 26px; margin-right: 6px; border-bottom: 1px solid #C3D3CD; vertical-align: middle; } .zsv i { width: 7px; border-radius: 2px 2px 0 0; background: #7FCBB5; } .zsv .is-now { background: #00A47D; } .zsv .is-under { background: #C2571A; }</style>
@endonce
