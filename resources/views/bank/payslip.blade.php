@extends('layouts.profile')

@section('title', __('bank_ui.payslip.title'))

{{-- The pay slip (PayslipController; Daniel, 2026-11-15: "nómina en el banco"):
     a month's earnings and deductions, the gross and the net pay, laid out like
     a real one. Hybrid classes: the facts, without the why. --}}
@section('content')
@php
    $loc = app()->getLocale();
    $monthLabel = fn ($m) => $m->copy()->locale($loc)->isoFormat(__('transactions.month_year'));
@endphp
<div class="zb-page">
    @include('bank.partials.nav')

    @if (!$slip)
        <section class="zb-card"><p style="margin:0">{{ __('bank_ui.payslip.none') }}</p></section>
    @else
        <form method="GET" action="{{ route('bank.payslip') }}" class="zb-card zb-noprint" style="display:flex;flex-wrap:wrap;gap:14px;align-items:end;margin-bottom:16px">
            <div class="zb-field" style="margin:0">
                <label for="zb-slip-month">{{ __('bank_ui.st_month') }}</label>
                <select id="zb-slip-month" name="month" class="form-control" onchange="this.form.submit()">
                    @foreach ($months as $m)
                        <option value="{{ $m->format('Y-m') }}" @selected($m->format('Y-m') === $month->format('Y-m'))>{{ $monthLabel($m) }}</option>
                    @endforeach
                </select>
            </div>
            <noscript><button type="submit" class="themeBtn">{{ __('bank_ui.show') }}</button></noscript>
            <button type="button" class="whiteBtn" style="margin-left:auto" onclick="window.print()">{{ __('bank_ui.print') }}</button>
        </form>

        <section class="zb-card zps">
            <h2>{{ __('bank_ui.payslip.title') }} · {{ $monthLabel($month) }}</h2>
            <dl class="zps-who">
                <div><dt>{{ __('bank_ui.payslip.employer') }}</dt><dd>{{ __('bank_ui.payslip.employer_name') }}</dd></div>
                <div><dt>{{ __('bank_ui.payslip.employee') }}</dt><dd>{{ $user->name }}</dd></div>
                <div><dt>{{ __('bank_ui.payslip.period') }}</dt><dd>{{ $monthLabel($month) }}</dd></div>
                <div><dt>{{ __('bank_ui.payslip.paid_on') }}</dt><dd>{{ $slip['paid_on']->copy()->locale($loc)->isoFormat('LL') }}</dd></div>
            </dl>

            <table class="zps-table">
                <tbody>
                    <tr class="zps-head"><th colspan="2" scope="colgroup">{{ __('bank_ui.payslip.earnings') }}</th></tr>
                    @foreach ($slip['earnings'] as $line)
                        <tr><td>{{ $line['label'] }}</td><td class="num">{{ zeds($line['amount']) }}</td></tr>
                    @endforeach
                    <tr class="zps-total"><th scope="row">{{ __('bank_ui.payslip.gross') }}</th><td class="num">{{ zeds($slip['gross']) }}</td></tr>

                    <tr class="zps-head"><th colspan="2" scope="colgroup">{{ __('bank_ui.payslip.deductions') }}</th></tr>
                    @forelse ($slip['deductions'] as $line)
                        <tr><td>{{ $line['label'] }}</td><td class="num">−{{ zeds($line['amount']) }}</td></tr>
                    @empty
                        <tr><td colspan="2" class="zps-none">{{ __('bank_ui.payslip.no_deductions') }}</td></tr>
                    @endforelse
                    <tr class="zps-total"><th scope="row">{{ __('bank_ui.payslip.total_deductions') }}</th><td class="num">{{ zeds($slip['withheld']) }}</td></tr>
                </tbody>
                <tfoot>
                    <tr class="zps-net"><th scope="row">{{ __('bank_ui.payslip.net') }}</th><td class="num">{{ zeds($slip['net']) }}</td></tr>
                </tfoot>
            </table>
            <p class="zb-small" style="margin:12px 0 0">{{ __('bank_ui.payslip.paid_into', ['number' => \App\Services\BankTransferService::numberOf($account, \App\Services\BankTransferService::CURRENT)]) }}</p>
        </section>

        @unless (\App\Support\Hybrid::on())
            <section class="zb-card zb-noprint zps-why">
                <p>{{ __('bank_ui.payslip.explain') }}</p>
                @if ($slip['withheld'] > 0)
                    <p>{{ __('bank_ui.payslip.tax_note') }}</p>
                @endif
                @if ($slip['fund'] > 0)
                    <p>{{ __('bank_ui.payslip.fund_note', ['amount' => zeds($slip['fund'])]) }}</p>
                @endif
            </section>
        @endunless
    @endif
</div>

<style>
    .zps-who { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 10px 18px; margin: 0 0 16px; }
    .zps-who dt { font-size: 13px; color: #5E7069; }
    .zps-who dd { margin: 0; font-weight: 700; }
    .zps-table { width: 100%; border-collapse: collapse; font-size: 15px; }
    .zps-table td, .zps-table th { padding: 7px 4px; text-align: left; }
    .zps-table .num { text-align: right; white-space: nowrap; }
    .zps-head th { padding-top: 14px; font-size: 13px; text-transform: uppercase; letter-spacing: .03em; color: #5E7069; border-bottom: 1px solid #D2DDDB; }
    .zps-total th, .zps-total td { font-weight: 700; border-top: 1px dashed #D2DDDB; }
    .zps-none { color: #5E7069; }
    .zps-net th, .zps-net td { font-size: 18px; font-weight: 800; color: #016950; border-top: 2px solid #016950; padding-top: 10px; }
    .zps-why p { margin: 0 0 8px; }
    .zps-why p:last-child { margin-bottom: 0; }
</style>
@endsection
