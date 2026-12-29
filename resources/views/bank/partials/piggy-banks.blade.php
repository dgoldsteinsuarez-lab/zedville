{{-- The three glass piggy banks of a month (Daniel, 2026-12-25; App\Services\PiggyBanks): what is
     saved, spent and given away of the salary, in %, with the months before one click away. --}}
@php
    $at = collect($pigMonths)->search(fn ($m) => $m->equalTo($pigs['month']));
    $older = $pigMonths[$at + 1] ?? null;
    $newer = $at > 0 ? $pigMonths[$at - 1] : null;
    $go = fn ($m) => route('bank.index', ['month' => $m->format('Y-m')]) . '#pigs';
    $pct = fn ($n) => \App\Services\PiggyBanks::pct($n);
@endphp
<section class="zb-card" id="pigs" aria-labelledby="zb-pigs-title">
    <div class="zb-pigs-top">
        <h2 id="zb-pigs-title">{{ __('pigs.title') }}</h2>
        <nav class="zb-pigs-nav" aria-label="{{ __('pigs.others') }}">
            @if ($older)<a href="{{ $go($older) }}" title="{{ __('pigs.before') }}" aria-label="{{ __('pigs.before') }}">‹</a>@endif
            <span>{{ $pigs['month']->locale(app()->getLocale())->isoFormat('MMMM YYYY') }}</span>
            @if ($newer)<a href="{{ $go($newer) }}" title="{{ __('pigs.after') }}" aria-label="{{ __('pigs.after') }}">›</a>@endif
        </nav>
    </div>
    <div class="zb-pigs">
        @foreach ($pigs['pigs'] as $pig => $p)
            <div class="zb-pig zb-pig--{{ $pig }}">
                <img src="{{ $p['image'] }}" alt="" width="400" height="318">
                <p>{{ __('pigs.' . $pig) }}</p>
                <b>{{ $pct($p['percent']) }}</b>
                <span>{{ zeds(round($p['amount'])) }}</span>
                @if ($pig === 'saved')
                    <small class="{{ $pigs['reached'] ? 'is-on' : '' }}">{{ $pigs['reached'] ? '✅ ' . __('pigs.reached') : __('pigs.goal', ['percent' => $pct($pigs['goal'])]) }}</small>
                @endif
            </div>
        @endforeach
    </div>
    @if ($pigs['over'] >= 0.01)
        <p class="zb-warn" style="margin:0 0 12px">{{ __('pigs.over', ['amount' => zeds($pigs['over'])]) }}</p>
    @endif
    <dl class="zb-legend">
        <dt>{{ __('bank_ui.m_salary') }}</dt><dd class="zb-in">{{ zeds($pigs['salary'], true) }}</dd>
        @foreach (['needs' => 'm_needs', 'wants' => 'm_wants', 'other' => 'm_other'] as $group => $label)
            @if ($pigs['spent_on'][$group] > 0)
                <dt><span class="zb-sw zb-c-{{ $group }}"></span>{{ __('bank_ui.' . $label) }}</dt><dd>{{ zeds($pigs['spent_on'][$group]) }}</dd>
            @endif
        @endforeach
        @if ($pigs['left_percent'] > 0)
            <dt class="is-total">{{ __('pigs.left') }}</dt><dd class="is-total">{{ zeds($pigs['left']) }} · {{ $pct($pigs['left_percent']) }}</dd>
        @endif
    </dl>
</section>
@once
<style>
    #pigs { scroll-margin-top: 80px; }
    .zb-pigs-top { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 6px 12px; }
    .zb-pigs-top h2 { margin: 0; }
    .zb-pigs-nav { display: inline-flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 700; color: #33443E; }
    .zb-pigs-nav a { display: grid; place-items: center; width: 32px; height: 32px; border-radius: 99px; border: 1px solid #B7E3D6; color: #016950; font: 800 18px/1 "Manrope", sans-serif; }
    .zb-pigs-nav a:hover { background: #F0FBF7; border-color: #00A47D; }
    .zb-pigs { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 6px 10px; margin: 4px 0 14px; }
    .zb-pig { display: flex; flex-direction: column; align-items: center; text-align: center; }
    .zb-pig > img { width: 100%; max-width: 190px; height: auto; }
    .zb-pig p { margin: 0; font-size: 14px; color: #33443E; }
    .zb-pig b { font: 800 26px/1.15 "Manrope", sans-serif; font-variant-numeric: tabular-nums; }
    .zb-pig span { font-size: 14px; font-weight: 700; color: #0F2A22; font-variant-numeric: tabular-nums; }
    .zb-pig small { margin-top: 4px; padding: 2px 10px; border-radius: 99px; background: #F4F8F6; font-size: 12px; color: #44564F; }
    .zb-pig small.is-on { background: #E2F6EF; color: #016950; font-weight: 700; }
    .zb-pig--saved b { color: #017A5C; }
    .zb-pig--spent b { color: #B45309; }
    .zb-pig--given b { color: #B0317A; }
</style>
@endonce
