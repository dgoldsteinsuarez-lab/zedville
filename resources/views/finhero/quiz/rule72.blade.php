{{-- Task 8, the rule of 72, big, and its example (App\Services\Finhero\CompoundInterest\RuleOf72; Daniel, 2026-12-22:
     "explain better with an amount like 1000 zed and the result of 2000 zed. And it's compound interest or not?"):
     Ƶ 1,000 that become Ƶ 2,000 with compound interest (green) and, under each year, with simple interest (grey).
     Hybrid classes: the facts, without the explanation. --}}
@php($words = $stage['words'])
<section class="zq-card" style="text-align:center">
    <p style="margin:0;font:800 22px/1.35 'Manrope', sans-serif">{{ __('compound.rule72.rule') }}</p>
</section>
<section class="zq-card" aria-labelledby="zq-rule72">
    <h2 id="zq-rule72">{{ __('compound.rule72.example', $words) }}</h2>
    <p style="margin:0 0 14px;font-size:18px;font-weight:700">{{ __('compound.rule72.example_text', $words) }}</p>
    <div class="zq-bars">
        @foreach ($stage['rows'] as $row)
            <div class="zq-bar-row">
                <span>{{ $row['years'] ? trans_choice('compound.rule72.years', $row['years'], ['n' => $row['years']]) : __('compound.rule72.now') }}</span>
                <span class="zq-bar"><span style="width:{{ $row['compound_pct'] }}%;background:#1baf7a"></span></span>
                <b>{{ $row['compound'] }}</b>
            </div>
            @if ($row['years'])
                <div class="zq-bar-row">
                    <span></span>
                    <span class="zq-bar" style="height:10px"><span style="width:{{ $row['simple_pct'] }}%;background:#9aa9a4"></span></span>
                    <span>{{ $row['simple'] }}</span>
                </div>
            @endif
        @endforeach
    </div>
    <p class="zq-legend">
        <span aria-hidden="true" style="color:#1baf7a">■</span> {{ __('compound.rule72.compound') }}
        · <span aria-hidden="true" style="color:#9aa9a4">■</span> {{ __('compound.rule72.simple') }}
    </p>
    <p style="margin:12px 0 0">{{ __('compound.rule72.' . (\App\Support\Hybrid::on() ? 'kind_hy' : 'kind'), $words) }}</p>
</section>
