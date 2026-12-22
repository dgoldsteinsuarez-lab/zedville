{{-- The step by step of Tasks 19 and 32, before the questions (Daniel, 2026-11-15: for question 3 of the final
     exam, "sencillas y con explicación esquemática de los pasos que debe realizar el alumno"): the steps, then
     the sum. $texts: the task's file (lang/<locale>/pisa_prices.php), $op: the sum's sign. Hybrid classes see
     only the sum: they inform, they don't explain. --}}
@php
    $example = fn (string $part) => __($texts . '.example.' . $part);
    $label = fn (string $part) => __($texts . '.formula.' . $part);
@endphp
<section class="zq-card" aria-labelledby="zq-steps-title">
    <h2 id="zq-steps-title">{{ __($texts . '.steps_title') }}</h2>
    @unless (\App\Support\Hybrid::on())
        <ol class="zq-steps">
            @foreach ((array) __($texts . '.steps') as $step)
                <li>{{ $step }}</li>
            @endforeach
        </ol>
    @endunless
    <div class="zq-sum" role="img" aria-label="{{ $example('price') }} {{ $op }} {{ $example('amount') }} = {{ $example('one') }} {{ $label('one') }}">
        <span class="zq-sum-box"><b>{{ $example('price') }}</b><small>{{ $label('price') }}</small></span>
        <span class="zq-sum-op" aria-hidden="true">{{ $op }}</span>
        <span class="zq-sum-box"><b>{{ $example('amount') }}</b><small>{{ $label('amount') }}</small></span>
        <span class="zq-sum-op" aria-hidden="true">=</span>
        <span class="zq-sum-box zq-sum-one"><b>{{ $example('one') }}</b><small>{{ $label('one') }}</small></span>
    </div>
</section>

<style>
    .zq-steps { margin: 0 0 14px; padding-left: 22px; list-style: decimal; }
    .zq-steps li { margin-bottom: 6px; }
    .zq-sum { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; }
    .zq-sum-box { display: flex; flex-direction: column; align-items: center; min-width: 92px; padding: 8px 12px; border: 2px solid #D2DDDB; border-radius: 12px; background: #F7FAF9; }
    .zq-sum-box b { font-size: 18px; font-weight: 800; white-space: nowrap; }
    .zq-sum-box small { font-size: 13px; color: #5E7069; }
    .zq-sum-one { border-color: #00A47D; background: #F0FBF7; }
    .zq-sum-op { font-size: 22px; font-weight: 800; color: #4F625B; }
</style>
