{{-- The bank's Help (rewritten 2026-12-31: it was a template about a bank that isn't this one, with links that went
     nowhere): the bank's phone number, what is on each page, and a student's questions with what this bank really does. --}}
@extends('layouts.profile')

@section('title', __('bank_ui.help'))

@section('content')
@php
    $student = auth()->user();
    // the pages of the bank this student has, as in bank/partials/nav
    $helpPages = ['bank.transfer' => ['bank_ui.tab_pay', 'pay'], 'bank.bank_statement_show' => ['bank_ui.tab_statements', 'statements'],
        'bank.payslip' => ['bank_ui.tab_payslip', 'payslip'], 'bank.my_account' => ['bank_ui.tab_details', 'details']];
    if (\App\Services\LoanService::tab($student)) {
        $helpPages['bank.loans'] = ['bank_ui.tab_loans', 'loans'];
    }
    if (\App\Services\CreditCardService::tab($student)) {
        $helpPages['bank.card'] = ['bank_ui.tab_card', 'card'];
    }
    if (\App\Services\Investments::tab($student)) {
        $helpPages['invest.index'] = ['invest.tab', 'invest'];
    }
    // the names of the pages inside the answers, each in the language of its sentence (hybrid classes)
    $names = fn ($locale) => ['pay' => __('bank_ui.tab_pay', [], $locale), 'details' => __('bank_ui.tab_details', [], $locale),
        'statements' => __('bank_ui.tab_statements', [], $locale), 'settings' => __('messages.nav_settings', [], $locale),
        'password' => __('profile.password', [], $locale)];
@endphp
<div class="zb-page">
    @include('bank.partials.nav')

    {{-- the bank's official number: the one to call back after a suspicious call (App\Services\FraudService) --}}
    <section class="zb-card zb-hphone">
        <h2>📞 {{ __('fraud.bank_contact_title') }}{{ colon() }} <span style="white-space: nowrap">{{ \App\Services\FraudService::BANK_PHONE }}</span></h2>
        <p class="zb-muted" style="margin: 0">{{ __('fraud.bank_contact_text', ['phone' => \App\Services\FraudService::BANK_PHONE]) }}</p>
    </section>

    <h2 class="zb-h2">{{ __('bank_ui.help_page.where') }}</h2>
    <div class="zb-choices">
        @foreach ($helpPages as $route => [$label, $say])
            <a href="{{ route($route) }}" class="zb-choice"><b>{{ __($label) }}</b><span>{{ __("bank_ui.help_page.$say") }}</span></a>
        @endforeach
    </div>

    <section class="zb-card">
        <h2>{{ __('bank_ui.help_page.questions') }}</h2>
        @foreach (['salary', 'bills', 'friend', 'fund', 'unknown', 'code', 'pin'] as $question)
            <details class="zb-q">
                <summary>{{ __("bank_ui.help_page.q_$question") }}</summary>
                <p>{{ \App\Support\Hybrid::text("bank_ui.help_page.a_$question", $names) }}</p>
            </details>
        @endforeach
    </section>
</div>

<style>
    .zb-hphone { border-color: #9FD9C3; background: #F0FBF7; margin-bottom: 18px; }
    .zb-hphone h2 { margin-bottom: 6px; }
    .zb-q { border-bottom: 1px solid #EEF3F1; }
    .zb-q:last-child { border-bottom: 0; }
    .zb-q summary { padding: 12px 0; font: 700 15px/1.4 "Manrope", sans-serif; color: #0F2A22; cursor: pointer; }
    .zb-q summary:hover { color: #016950; }
    .zb-q p { margin: 0 0 14px; padding-left: 18px; font-size: 15px; line-height: 1.5; color: #33443E; max-width: 78ch; }
</style>
@endsection
