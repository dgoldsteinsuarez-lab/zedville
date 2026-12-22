@extends('layouts.profile')

@section('title', __('citizen.complete.step'))

{{-- Step 6, all done - on one screen (Daniel, 2026-12-22: "avoid scrolling down ... should be
     userfriendly and less work for avoiding getting bored by not important aspects"). It was a long
     diary explaining again what each step had just explained; now the four things they set up, with
     their own numbers, and where to go next. --}}
@section('content')
@php
    // The onboarding survey can be skipped - that leaves a zero-cost record.
    $surveyDone = $survey && (float) $survey->total_cost > 0;
    $tiles = [
        ['🏦', __('citizen.complete.bank'), zeds($balance), __('citizen.complete.bank_text', ['account' => $bankAccount->primary_savings_account_number ?? '—']), null],
        ['💰', __('citizen.complete.salary'), zeds(\App\Models\ConsumerSurvey::salaryFor($user->id)), __('citizen.complete.salary_text'), ['in', __('citizen.complete.money_in')]],
        ['🧾', __('citizen.complete.bills'), null, __('citizen.complete.bills_text', ['amount' => zeds(config('zedville.school_fees', 1000))]), ['out', __('citizen.complete.money_out')]],
        ['🛒', __('citizen.complete.month'), $surveyDone ? zeds($survey->total_cost) : null, $surveyDone ? __('citizen.complete.month_text') : __('citizen.complete.month_skipped'), $surveyDone ? ['out', __('citizen.complete.money_out')] : null],
    ];
@endphp

<div class="page-shell zv-done">
    @include('citizen-activation.layouts.progress', ['step' => 6])

    <section class="zv-done-hero">
        <span class="zv-done-party" aria-hidden="true">🎉</span>
        <div>
            <h1>{!! __('citizen.complete.title', ['name' => e($user->nickname ?: $user->name)]) !!}</h1>
            <p>{{ __('citizen.complete.lead') }}</p>
        </div>
    </section>

    <div class="zv-done-tiles">
        @foreach ($tiles as [$icon, $title, $amount, $text, $flow])
            <section class="zv-done-tile">
                <span class="zv-done-icon" aria-hidden="true">{{ $icon }}</span>
                <div>
                    <h2>{{ $title }} @if ($flow)<span class="zv-done-flow is-{{ $flow[0] }}">{{ $flow[1] }}</span>@endif</h2>
                    @if ($amount)<p class="zv-done-amount">{{ $amount }}</p>@endif
                    <p>{{ $text }}</p>
                </div>
            </section>
        @endforeach
    </div>

    <div class="zv-done-next">
        <a href="{{ route('CitizenActivation.consumerProfile') }}" class="whiteBtn">{{ __('citizen.back') }}</a>
        <span></span>
        <a href="{{ route('bank.index') }}" class="whiteBtn">{{ __('citizen.complete.go_bank') }}</a>
        <a href="{{ route('dashboard') }}" class="themeBtn">{{ __('citizen.complete.go_city') }} →</a>
    </div>
</div>
@endsection

@push('styles')
<style>
    main:has(.zv-done) { padding-top: 20px; padding-bottom: 12px; position: relative; }
    main:has(.zv-done) > .zv-page-back { position: absolute; top: 20px; left: 32px; }
    main:has(.zv-done) > .zv-page-back > a { margin-bottom: 0; }
    .page-shell.zv-done { width: 100%; max-width: 1040px; padding: 0; }
    .zv-done .progress-header { margin-bottom: 16px; padding-left: 120px; min-height: 38px; }
    .zv-done-hero { display: flex; align-items: center; gap: 18px; padding: 18px 24px; border-radius: 18px; background: linear-gradient(120deg, #014D3B, #017A5D); color: #fff; }
    .zv-done-party { font-size: 44px; line-height: 1; }
    .zv-done-hero h1 { margin: 0 0 2px; font: 800 28px/1.2 'Manrope', sans-serif; color: #fff; }
    .zv-done-hero h1 span { color: #FFE08A; }
    .zv-done-hero p { margin: 0; font-size: 16px; color: #E7FBF3; }
    .zv-done-tiles { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; margin: 16px 0; }
    .zv-done-tile { display: flex; gap: 16px; align-items: flex-start; padding: 16px 20px; border: 1px solid #D2DDDB; border-radius: 16px; background: #fff; }
    .zv-done-icon { flex: none; width: 48px; height: 48px; border-radius: 14px; background: #E7FBF3; display: flex; align-items: center; justify-content: center; font-size: 25px; }
    .zv-done-tile h2 { margin: 0; font: 700 16px/1.4 'Manrope', sans-serif; color: #0F2A22; }
    .zv-done-tile p { margin: 0; font-size: 14px; line-height: 1.45; color: #4F5F5A; }
    .zv-done-tile .zv-done-amount { font-size: 21px; line-height: 1.3; font-weight: 800; color: #016950; }
    .zv-done-flow { margin-left: 6px; padding: 2px 9px; border-radius: 999px; font: 700 12px/1.4 'Manrope', sans-serif; white-space: nowrap; }
    .zv-done-flow.is-in { background: #E7FBF3; color: #016950; }
    .zv-done-flow.is-out { background: #FFF0E0; color: #A3550A; }
    .zv-done-next { display: flex; align-items: center; gap: 12px; }
    .zv-done-next > span { flex: 1; }
    @media (max-width: 700px) {
        .zv-done .progress-header { padding: 46px 0 0; }
        .zv-done-tiles { grid-template-columns: 1fr; gap: 10px; }
        .zv-done-hero { padding: 16px; }
        .zv-done-hero h1 { font-size: 22px; }
        .zv-done-next { flex-wrap: wrap; }
        .zv-done-next > span { display: none; }
    }
</style>
@endpush
