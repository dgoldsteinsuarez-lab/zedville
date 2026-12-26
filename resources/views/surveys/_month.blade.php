{{-- The student's whole month against their salary (ConsumerSurvey::month): the bills, the survey's lines with
     their need and want parts, and what is left. The survey's last screen and Settings > Consumer Profile show
     the same one. --}}
@php $pct = fn ($n) => \App\Services\MoneyFactory\Activities::percent($n); $w = __('surveys.wizard'); @endphp
<div class="zvq-summary">
    <div class="zvq-summary-title">{{ $w['your_month'] }}</div>
    @foreach ($month['rows'] as $row)
        <div class="zvq-summary-row">
            <span class="zvq-summary-what">{{ $row['label'] }}@if ($row['detail'])<small title="{{ $row['detail'] }}">{{ $row['detail'] }}</small>@endif</span>
            <span class="zvq-summary-right">
                @if ($row['need'] !== null)<span><i class="is-need"></i>{{ zeds($row['need']) }}</span>@endif
                @if ($row['want'] !== null)<span><i class="is-want"></i>{{ zeds($row['want']) }}</span>@endif
            </span>
        </div>
    @endforeach
    <div class="zvq-split" aria-hidden="true">
        <div class="zvq-split-needs" style="width: {{ $month['pct']['needs'] }}%"></div>
        <div class="zvq-split-wants" style="width: {{ $month['pct']['wants'] }}%"></div>
    </div>
    <div class="zvq-parts">
        <span><i class="is-need"></i>{{ $w['needs'] }} <b>{{ $pct($month['pct']['needs']) }}</b><small>{{ zeds($month['needs']) }}</small></span>
        <span><i class="is-want"></i>{{ $w['wants'] }} <b>{{ $pct($month['pct']['wants']) }}</b><small>{{ zeds($month['wants']) }}</small></span>
        <span><i class="is-left"></i>{{ __('surveys.month.left') }} <b>{{ $pct($month['pct']['left']) }}</b><small>{{ zeds($month['left']) }} {{ __('surveys.month.left_is') }}</small></span>
    </div>
    <p class="zvq-guide">{{ __('surveys.month.guide', ['salary' => zeds($month['salary'])]) }}</p>
</div>
