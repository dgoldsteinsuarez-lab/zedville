@extends('layouts.profile')

@section('title', __('shop.receipt.title'))

{{-- A paid order's receipt (OrderController::receipt; Daniel, 2026-11-15: "tique
     después de comprar"): what a shop's receipt shows - the shop, the date, each
     item with its quantity × price, the total, the VAT inside it (2026-11-16) and
     how it was paid. Linked after paying and from the bank statement. Hybrid
     classes: without the why. --}}
@section('content')
@php
    // the app keeps UTC; the time of day as the schools live it (Kernel: business timezone)
    $date = \Carbon\Carbon::parse($order->created_at, 'UTC')->timezone('Europe/Berlin')->locale(app()->getLocale() === 'en' ? 'en_GB' : app()->getLocale());
@endphp
<div class="zvr">
    <h1 class="zvr-title">{{ __('shop.receipt.title') }}</h1>
    <article class="zvr-paper" aria-labelledby="zvr-shop">
        <header class="zvr-head">
            <p class="zvr-shop" id="zvr-shop"><span aria-hidden="true">🧾</span> {{ $shop }}</p>
            <p>Zedville</p>
            <p>{{ $date->isoFormat('L LT') }} · {{ __('shop.receipt.number', ['n' => $order->id]) }}</p>
        </header>
        <table class="zvr-lines">
            <thead>
                <tr><th scope="col">{{ __('shop.receipt.item') }}</th><th scope="col" class="num">{{ __('shop.receipt.amount') }}</th></tr>
            </thead>
            <tbody>
                @foreach ($lines as $line)
                    <tr>
                        <td>
                            <span class="zvr-name">{{ $line['name'] }}</span>
                            <span class="zvr-detail">{{ $line['qty'] }} × {{ $line['price'] }}@if ($line['pack']) ({{ $line['pack'] }})@endif</span>
                        </td>
                        <td class="num">{{ $line['amount'] }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="zvr-total"><th scope="row">{{ __('shop.receipt.total') }}</th><td class="num">{{ zeds($order->total) }}</td></tr>
                <tr class="zvr-tax"><th scope="row">{{ __('shop.receipt.vat', ['rate' => $vat['rate']]) }}</th><td class="num">{{ $vat['amount'] }}</td></tr>
                <tr class="zvr-tax"><th scope="row">{{ __('shop.receipt.vat_base') }}</th><td class="num">{{ $vat['base'] }}</td></tr>
            </tfoot>
        </table>
        <p class="zvr-paid">{{ $paid }}</p>
        <p class="zvr-thanks">{{ __('shop.receipt.thanks') }}</p>
    </article>

    @unless (\App\Support\Hybrid::on())
        <p class="zvr-keep">{{ __('shop.receipt.keep') }}</p>
        <p class="zvr-keep">{{ __('shop.receipt.vat_note', ['rate' => $vat['rate']]) }}</p>
    @endunless
    <p class="zvr-noprint"><button type="button" class="themeBtn" onclick="window.print()">{{ __('shop.receipt.print') }}</button></p>
</div>

<style>
    .zvr { max-width: 460px; margin: 0 auto; padding: 8px 4px 24px; color: #0F2A22; }
    .zvr-title { font: 800 24px/1.25 "Manrope", sans-serif; margin: 0 0 14px; }
    .zvr-paper { background: #fff; border: 1px solid #D2DDDB; border-radius: 6px; padding: 22px 22px 18px;
        font-family: "Courier New", Courier, monospace; font-size: 15px; line-height: 1.45;
        box-shadow: 0 2px 10px rgba(0, 0, 0, .06); }
    .zvr-head { text-align: center; border-bottom: 1px dashed #9AA8A4; padding-bottom: 12px; margin-bottom: 10px; }
    .zvr-head p { margin: 0; }
    .zvr-shop { font-size: 19px; font-weight: 700; }
    .zvr-lines { width: 100%; border-collapse: collapse; }
    .zvr-lines th { font-size: 13px; text-align: left; text-transform: uppercase; padding: 4px 0; }
    .zvr-lines td { vertical-align: top; padding: 6px 0; }
    .zvr-lines .num { text-align: right; white-space: nowrap; padding-left: 12px; }
    .zvr-name { display: block; font-weight: 700; }
    .zvr-detail { display: block; font-size: 13px; color: #44524E; }
    .zvr-lines .zvr-total th, .zvr-lines .zvr-total td { border-top: 1px dashed #9AA8A4; padding-top: 10px; font-size: 17px; font-weight: 700; }
    .zvr-lines .zvr-tax th, .zvr-lines .zvr-tax td { padding: 2px 0 0; font-size: 14px; font-weight: 400; text-transform: none; }
    .zvr-paid { margin: 12px 0 0; font-size: 14px; }
    .zvr-thanks { margin: 10px 0 0; text-align: center; border-top: 1px dashed #9AA8A4; padding-top: 10px; }
    .zvr-keep { margin: 16px 2px 0; font-size: 15px; line-height: 1.5; color: #44524E; }
    .zvr-noprint { margin-top: 16px; }
    @media print { .zvr-noprint, .zvr-keep { display: none; } }
</style>
@endsection
