@extends('layouts.profile')

@section('title', __('vocational.name'))

{{-- The Vocational Training Centre (Student\VocationalTrainingController): what vocational training is and what is
     coming here - choosing a course or a trade at 16 and seeing that future. Its picture shows once there is one
     (public/images/vocational/scene.*). Hybrid classes: the short texts. --}}
@section('content')
@php
    $hybrid = \App\Support\Hybrid::on();
@endphp
<div class="zvt">
    <p class="zvt-eyebrow"><span aria-hidden="true">🛠️</span> {{ __('vocational.name') }}</p>
    <h1 class="zvt-title">{{ __('vocational.name') }}</h1>
    @if ($image)
        <img class="zvt-picture" src="{{ asset($image) }}" alt="{{ __('vocational.name') }}">
    @endif
    <section class="zvt-card"><p style="margin:0">{{ __($hybrid ? 'vocational.intro_hy' : 'vocational.intro') }}</p></section>

    <section class="zvt-card" aria-labelledby="zvt-soon">
        <h2 id="zvt-soon"><span class="zvt-chip">{{ __('vocational.soon') }}</span> {{ __('vocational.soon_title') }}</h2>
        <ul class="zvt-list">
            @foreach ((array) __('vocational.coming') as $line)
                <li>{{ $line }}</li>
            @endforeach
        </ul>
    </section>
</div>

<style>
    .zvt { max-width: 820px; margin: 0 auto; padding: 8px 4px 24px; color: #0F2A22; }
    .zvt-eyebrow { margin: 0 0 4px; font-size: 14px; font-weight: 700; color: #5E7069; text-transform: uppercase; letter-spacing: .04em; }
    .zvt-title { font: 800 26px/1.25 "Manrope", sans-serif; margin: 0 0 16px; }
    .zvt-picture { display: block; width: 100%; height: auto; border-radius: 16px; margin: 0 0 16px; }
    .zvt-card { background: #fff; border: 1px solid #D2DDDB; border-radius: 16px; padding: 18px 20px; margin-bottom: 16px; font-size: 16px; line-height: 1.5; }
    .zvt-card h2 { font: 800 18px/1.3 "Manrope", sans-serif; margin: 0 0 12px; }
    .zvt-chip { display: inline-block; margin-right: 6px; padding: 2px 10px; border-radius: 999px; background: #E7F6F1; color: #0B5E47; font-size: 13px; font-weight: 800; vertical-align: 2px; }
    .zvt-list { margin: 0; padding-left: 20px; }
    .zvt-list li { margin-bottom: 6px; }
</style>
@endsection
