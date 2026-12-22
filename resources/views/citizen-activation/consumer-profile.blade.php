@extends('layouts.profile')

@section('title', 'Consumer Profile')

@section('content')

<div class="grid grid-cols-1 gap-5">

    {{-- wide, with little above the survey, so each of its steps fits the screen
         without scrolling - as in Settings (Daniel, 2026-10-28) --}}
    <div class="page-shell page-shell--survey">

        {{-- Progress Bar --}}
        @include('citizen-activation.layouts.progress',['step'=>5])

        <div class="step-header">

            <div class="step-eyebrow">
                {{ __('citizen.eyebrow', ['step' => 5, 'total' => 6, 'name' => __('citizen.profile.step')]) }}
            </div>

            <div class="ca-step-title">
                {{ __('citizen.profile.title') }}
            </div>

            <div class="step-subtitle">
                {!! __('citizen.profile.subtitle') !!}
            </div>

        </div>

        <div class="step-body">

            <div class="survey-options">
             <!-- Consumer profile code -->
              @include('citizen-activation.layouts.surveys')
             <!-- Consumer profile code -->
            </div>
        </div>

    </div>

</div>

@endsection

@push('styles')
<style>
    main:has(.page-shell--survey) { padding-top: 20px; padding-bottom: 4px; position: relative; }
    main:has(.page-shell--survey) > .zv-page-back { position: absolute; top: 20px; left: 32px; }
    main:has(.page-shell--survey) > .zv-page-back > a { margin-bottom: 0; }
    .page-shell--survey { width: 100%; max-width: 1140px; padding: 0; }
    .page-shell--survey .progress-header { margin-bottom: 8px; padding-left: 120px; min-height: 38px; }
    .page-shell--survey .step-header { padding: 0 0 6px; margin-bottom: 8px; }
    .page-shell--survey .step-eyebrow { display: none; } /* the progress bar says which step this is */
    .page-shell--survey .ca-step-title { font-size: 1.2rem; margin-bottom: 2px; }
    .page-shell--survey .step-subtitle { font-size: .88rem; line-height: 1.45; }
    /* the page's title stands for the survey's own, and only on its first step: after that
       the question is the title (Daniel, 2026-12-22) */
    .page-shell--survey:has(.zvq[data-step]:not([data-step="1"])) .step-header { display: none; }
    .page-shell--survey .zvq-head { display: none; }
    .page-shell--survey .zvq { padding: 20px 20px 0; --zvq-chrome: 292px; }
    .page-shell--survey .step-body { padding: 0; }
    .page-shell--survey .survey-options { margin-bottom: 0; }
</style>
@endpush