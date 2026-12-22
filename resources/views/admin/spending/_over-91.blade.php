{{-- on the screens that give part of the month's spending: where to see whether a class gets over 91% of the
     salary (Admin > level > Spending 4). Not on a level from the Intermediate on, where there is no such target. --}}
@if (session('warning'))<div class="alert alert-warning">⚠ {{ session('warning') }}</div>@endif
@php $automatedHere = \App\Services\SpendingAutomation::automated(); @endphp
@if ($automatedHere->isNotEmpty() && ($automatedNames = $classes->whereIn('id', $automatedHere->keys())->pluck('name'))->isNotEmpty())
    <p class="mab-15">With the <a href="{{ route('admin.spending.automation', \App\Support\AdminLevel::id() ? ['level' => \App\Support\AdminLevel::id()] : []) }}">automation</a> on: {{ $automatedNames->implode(', ') }}. Their activities are changed there, not here.</p>
@endif
@unless (optional(\App\Support\AdminLevel::current())->sort_order >= \App\Support\Level::INTERMEDIATE)
    <p class="text-muted mab-15">
        In Junior and Rookie this counts towards the {{ round(\App\Services\MonthEndPenaltyService::ENOUGH * 100) }}% of the salary a student should spend, a guide.
        <a href="{{ route('admin.spending.plans', \App\Support\AdminLevel::id() ? ['level' => \App\Support\AdminLevel::id()] : []) }}">Spending 4</a>
        shows how much each class gets to and what to add.
    </p>
@endunless
