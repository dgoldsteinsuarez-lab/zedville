{{-- How many months the student could live on their savings without pay (App\Services\FinancialFreedom): here since they did
     the Holistonomy activity that works it out with them, with a flag on the first goal, three months. --}}
@include('education.holistonomy._stones')
@php
    $has = $freedom['months'];
    $shown = $has <= $freedom['goal'] ? $freedom['goal'] : ($has <= 6 ? 6 : min(36, 12 * (int) ceil($has / 12)));
@endphp
<section class="zb-card" style="margin-top:16px" aria-labelledby="zb-freedom">
    <h2 id="zb-freedom">{{ __('game_freedom.bank.title') }}</h2>
    <div class="zb-grid zb-grid--2" style="align-items:center">
        <div>
            <div class="zb-amount">{{ \App\Services\FinancialFreedom::say($has) }}</div>
            <p class="zb-muted" style="margin:0">{{ __('game_freedom.bank.say') }}</p>
            <p class="zb-small" style="margin:6px 0 0">{{ __('game_freedom.bank.sum', ['savings' => zeds($freedom['savings']), 'spend' => zeds($freedom['spend'])]) }}</p>
        </div>
        <span @class(['zf-lake is-flag', 'is-few' => $shown <= 6]) aria-hidden="true">@for ($n = 1; $n <= $shown; $n++)<i @class(['is-on' => $has >= $n]) style="--full: {{ round(100 * min(1, max(0, $has - $n + 1))) }}%">@if ($n === $freedom['goal'])<b>{{ $n }}</b>@endif</i>@endfor</span>
    </div>
</section>
