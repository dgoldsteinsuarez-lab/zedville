{{-- The student's saved Consumer Profile (Settings): their consumer type,
     their whole month against the salary (surveys/_month), and when they can
     update it - the survey is once per calendar month (Daniel, 2026-10-23).
     Same look as the survey itself (surveys/wizard); it fits one screen. --}}
@include('surveys._styles')
@php $surveyProfile = !empty($Consumersurvey) ? $Consumersurvey->profile() : null; @endphp

<div class="zvq">
    @if ($surveyProfile)
        <div class="zvq-result">
            <div class="zvq-type">
                <div class="zvq-type-title">{{ $surveyProfile['title'] }}</div>
                <p class="zvq-type-text">{{ $surveyProfile['text'] }}</p>
                <p class="zvq-type-tip">{{ $surveyProfile['tip'] }}</p>
                <div class="zvq-type-next">
                    @if (!empty($upcomingSurvey))
                        <p>{{ __('surveys.upcoming', ['month' => $upcomingSurvey->monthStart()->translatedFormat('F Y')]) }}</p>
                    @endif
                    <p>{{ __('surveys.changed_habits') }}</p>
                    @if ($surveyDoneThisMonth ?? true)
                        <p><b>{{ __('surveys.once_per_month', ['date' => now()->startOfMonth()->addMonth()->translatedFormat('j F')]) }}</b></p>
                    @else
                        <a href="{{ route('consumer-profile-survey') }}" class="themeBtn">{{ __('surveys.update_profile') }}</a>
                    @endif
                </div>
            </div>
            @include('surveys._month', ['month' => $surveyProfile['month']])
        </div>
    @endif
</div>
