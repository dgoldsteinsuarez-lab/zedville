@extends('layouts.profile')

@section('title', __('tax.name'))

{{-- The Tax Office (Student\TaxOfficeController), for every level: what taxes pay for and the two kinds of taxes; in
     the Intermediate also the student's youth tax and its automatic return (App\Services\YouthTax). Its picture shows
     once there is one (public/images/tax-office/scene.*). Hybrid classes: the facts, without the explanations. --}}
@section('content')
@php
    $hybrid = \App\Support\Hybrid::on();
    $pct = fn (float $share) => \App\Services\PriceRise::pct($share * 100, false);
    $withheld = $pct(\App\Services\YouthTax::WITHHELD);
    $rate = $pct(\App\Services\YouthTax::RATE);
    // what taxes pay for in Zedville, which has school fees and no public health care
    $pays = ['roads' => '🛣️', 'parks' => '🌳', 'police' => '👮', 'firefighters' => '🚒', 'lighting' => '💡', 'rubbish' => '♻️'];
@endphp
<div class="ztx">
    <h1 class="ztx-title">{{ __('tax.name') }}</h1>
    <p class="ztx-lead">{{ __($hybrid ? 'tax.intro_hy' : 'tax.intro') }}</p>
    @if ($image)
        <img class="ztx-picture" src="{{ $image }}" alt="{{ __('tax.name') }}">
    @endif

    <section class="ztx-card" aria-labelledby="ztx-pays">
        <h2 id="ztx-pays">{{ __('tax.pays_title') }}</h2>
        <ul class="ztx-pays">
            @foreach ($pays as $key => $icon)
                <li><x-icon3d :e="$icon" /><span>{{ __('tax.pays.' . $key) }}</span></li>
            @endforeach
        </ul>
        @unless ($hybrid)
            <p class="ztx-note">{{ __('tax.pays_note') }}</p>
        @endunless
    </section>

    <section class="ztx-card" aria-labelledby="ztx-kinds">
        <h2 id="ztx-kinds">{{ __('tax.kinds_title') }}</h2>
        <div class="ztx-kinds">
            <div class="ztx-kind ztx-kind--direct">
                <h3>{{ __('tax.direct') }}</h3>
                <p>{{ __('tax.direct_text') }}</p>
            </div>
            <div class="ztx-kind ztx-kind--indirect">
                <h3>{{ __('tax.indirect') }}</h3>
                <p>{{ __('tax.indirect_text') }}</p>
            </div>
        </div>
        @unless ($hybrid)
            <p class="ztx-note">{{ __('tax.kinds_note') }}</p>
        @endunless
    </section>

    @if ($youth)
        <section class="ztx-card" aria-labelledby="ztx-youth">
            <h2 id="ztx-youth">{{ __('tax.youth_title') }}</h2>
            <p>{{ __($hybrid ? 'tax.youth_text_hy' : 'tax.youth_text', ['withheld' => $withheld, 'rate' => $rate, 'month' => $taxMonth]) }}</p>
            <div class="ztx-stats">
                <div class="ztx-stat"><span>{{ __('tax.youth_month') }}</span><strong>{{ zeds($thisMonth) }}</strong></div>
                <div class="ztx-stat"><span>{{ trans_choice('tax.youth_total', $figures['months'], ['months' => $figures['months']]) }}</span><strong>{{ zeds($figures['withheld']) }}</strong></div>
                <div class="ztx-stat"><span>{{ __('tax.youth_next') }}</span><strong>{{ \Illuminate\Support\Str::ucfirst($taxMonth) }}</strong></div>
            </div>
            <p style="margin:12px 0 0"><a class="themeBtn" href="{{ route('task.page', ['task' => 'task-18']) }}">{{ __('tax.task_link', ['task' => __('tax.kinds.title')]) }}</a></p>
        </section>
    @elseif ($later)
        <section class="ztx-card"><p style="margin:0">{{ __('tax.later') }}</p></section>
    @endif

    @if ($lastReturn)
        <section class="ztx-card" aria-labelledby="ztx-return">
            <h2 id="ztx-return">{{ __('tax.youth_done', ['year' => $lastReturn->school_year]) }}</h2>
            <table class="ztx-table">
                <tr><th scope="row">{{ __('tax.row_income') }}</th><td>{{ zeds($lastReturn->income) }}</td></tr>
                <tr><th scope="row">{{ __('tax.row_withheld', ['rate' => $withheld]) }}</th><td>{{ zeds($lastReturn->withheld) }}</td></tr>
                <tr><th scope="row">{{ __('tax.row_due', ['rate' => $rate]) }}</th><td>{{ zeds($lastReturn->due) }}</td></tr>
                <tr class="ztx-total"><th scope="row">{{ __('tax.row_refund') }}</th><td>{{ zeds($lastReturn->refund) }}</td></tr>
            </table>
        </section>
    @endif
</div>

<style>
    .ztx { max-width: 960px; margin: 0 auto; padding: 8px 4px 24px; color: #0F2A22; }
    .ztx-lead { margin: 0 0 14px; font-size: 17px; line-height: 1.5; color: #33443E; }
    .ztx-title { font: 800 26px/1.25 "Manrope", sans-serif; margin: 0 0 4px; }
    /* the picture and what it shows share the first screen */
    .ztx-picture { display: block; width: 100%; height: auto; max-height: 34svh; object-fit: cover; object-position: 50% 75%; border-radius: 16px; margin: 0 0 16px; }
    .ztx-card { background: #fff; border: 1px solid #D2DDDB; border-radius: 16px; padding: 18px 20px; margin-bottom: 16px; font-size: 16px; line-height: 1.5; }
    .ztx-card h2 { font: 800 18px/1.3 "Manrope", sans-serif; margin: 0 0 12px; }
    .ztx-pays { list-style: none; margin: 0; padding: 0; display: grid; grid-template-columns: repeat(6, minmax(0, 1fr)); gap: 10px; }
    @media (max-width: 760px) { .ztx-pays { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
    .ztx-pays li { display: grid; justify-items: center; align-content: start; gap: 6px; padding: 12px 8px; border-radius: 12px; background: #F4F7F6; font-weight: 700; font-size: 14px; line-height: 1.3; text-align: center; }
    .ztx-pays img { width: 44px; height: 44px; }
    .ztx-kinds { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 12px; }
    .ztx-kind { border-radius: 12px; padding: 12px 14px; border: 2px solid; }
    .ztx-kind h3 { font: 800 16px/1.3 "Manrope", sans-serif; margin: 0 0 6px; }
    .ztx-kind p { margin: 0; }
    .ztx-kind--direct { border-color: #00A47D; background: #F0FBF7; }
    .ztx-kind--indirect { border-color: #3B82F6; background: #EFF5FF; }
    .ztx-note { margin: 12px 0 0; font-size: 14px; color: #5E7069; }
    .ztx-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 10px; margin-top: 8px; }
    .ztx-stat { border-radius: 12px; background: #F4F7F6; padding: 10px 12px; display: flex; flex-direction: column; gap: 4px; }
    .ztx-stat span { font-size: 14px; color: #5E7069; }
    .ztx-stat strong { font-size: 18px; }
    .ztx-table { width: 100%; border-collapse: collapse; font-size: 15px; }
    .ztx-table th, .ztx-table td { padding: 8px; border-bottom: 1px solid #D2DDDB; text-align: left; }
    .ztx-table td { text-align: right; white-space: nowrap; }
    .ztx-total th, .ztx-total td { font-weight: 800; border-bottom: 0; }
</style>
@endsection
