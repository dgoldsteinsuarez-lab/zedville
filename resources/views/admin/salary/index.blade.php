@extends('layouts.admin')

@section('title', 'Monthly salary')

{{-- The city's salary, the same for every school: what it is, what it is going to be and what a student would spend of another one
     (Daniel, 2026-12-30: "change the salary option"). Admin\CitySalaryController. $now, $new, $months, $steps. --}}
@section('content')
@php
    $z = fn ($amount) => "Ƶ\u{00A0}" . number_format($amount);
    [$planned, $paid] = $steps->partition->isPlanned();
    $least = \App\Models\CitySalary::least();
@endphp
<div class="zvd zvs">
    @if ($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    <div class="zvs-two">
        <section class="zvd-card">
            <h2>The salary now</h2>
            <p class="zvs-big">{{ $z($now['salary']) }} <small>a month</small></p>
            @foreach ($planned as $step)
                <form method="POST" action="{{ route('admin.salary.destroy', $step) }}" class="zvs-plan">
                    @csrf @method('DELETE')
                    <span>From {{ $step->from_month->format('F Y') }}: <strong>{{ $z($step->amount) }}</strong></span>
                    <button type="submit" class="btn btn-sm btn-outline-primary" aria-label="Take back the salary from {{ $step->from_month->format('F Y') }}">Take it back</button>
                </form>
            @endforeach

            <form method="POST" action="{{ route('admin.salary.store') }}" class="zvs-form">
                @csrf
                <label>The new salary, in zeds
                    <input type="number" name="amount" id="zvs-amount" class="form-control" min="{{ $least }}" max="{{ \App\Models\CitySalary::MOST }}" step="{{ \App\Models\CitySalary::STEP }}" value="{{ old('amount', (int) $now['salary']) }}" required></label>
                <label>From
                    <select name="from" class="form-select">@foreach ($months as $month => $name)<option value="{{ $month }}" @selected(old('from') === $month)>{{ $name }}</option>@endforeach</select></label>
                <button type="submit" class="btn btn-primary">Change it</button>
            </form>
            <p class="zvs-note">In steps of {{ \App\Models\CitySalary::STEP }}, from {{ number_format($least) }}. It is paid on the 6th, and that day each student reads in a letter from the City Hall that it has changed.</p>
        </section>

        <section class="zvd-card">
            <h2>What a student spends of it in a month <small>Junior and Rookie, doing everything</small></h2>
            <div id="zvs-month" aria-live="polite">@include('admin.salary.month')</div>
        </section>
    </div>

    <details class="zv-fold">
        <summary><strong>What changes with the salary, and what doesn't</strong></summary>
        <div class="zv-fold-in zvs-lists">
            <div>
                <h3>It changes by itself, from that month on</h3>
                <ul>
                    <li>The part that goes to the Emergency Fund, and the 2% youth tax from the Intermediate on.</li>
                    <li>How much can be given to a charity every month: 4 to 6% of the salary.</li>
                    <li>The end of the month in the Junior and the Rookie: without a plan of the month, there is no fine from {{ round(\App\Services\MonthEndPenaltyService::ENOUGH * 100) }}% of the salary spent.</li>
                    <li>How much a loan can cost a month: 20% of the salary.</li>
                    <li>The salary in the FinHero exercises, if theirs is empty in {{ \App\Support\AdminMap::name('points') }}, and the percentages of the {{ \App\Support\AdminMap::name('automation') }}.</li>
                </ul>
            </div>
            <div>
                <h3>It stays as it is</h3>
                <ul>
                    <li>The bills, the prices of the shops, the plans of the month and the shopping lists.</li>
                    <li>What each student already gives to a charity.</li>
                    <li>The months that have been paid: the statements and the payslips keep the salary of then.</li>
                    <li>The lessons and the questions: their example is a salary of Ƶ 3,950, so they are right with any other.</li>
                </ul>
            </div>
        </div>
    </details>

    @if ($paid->isNotEmpty())
        <details class="zv-fold">
            <summary><strong>The salaries until now</strong></summary>
            <div class="zv-fold-in">
                <ul class="zvs-past">
                    <li>At the beginning: {{ $z(config('zedville.monthly_salary')) }}</li>
                    @foreach ($paid as $step)<li>From {{ $step->from_month->format('F Y') }}: {{ $z($step->amount) }}</li>@endforeach
                </ul>
            </div>
        </details>
    @endif
</div>
<script>
    // what a student would spend with the salary being written (Admin\CitySalaryController::index)
    (function (amount, month) {
        let wait, asked;
        amount.addEventListener('input', function () {
            clearTimeout(wait);
            wait = setTimeout(function () {
                if (asked) asked.abort();
                asked = new AbortController();
                fetch(@json(route('admin.salary.index')) + '?amount=' + encodeURIComponent(amount.value), { headers: { 'X-Requested-With': 'XMLHttpRequest' }, signal: asked.signal })
                    .then(answer => answer.ok ? answer.text() : Promise.reject(answer.status))
                    .then(html => { month.innerHTML = html; })
                    .catch(() => {});
            }, 250);
        });
        // written before, and the page came back with a mistake to correct
        if (amount.value !== amount.defaultValue || {{ old('amount') !== null ? 'true' : 'false' }}) amount.dispatchEvent(new Event('input'));
    })(document.getElementById('zvs-amount'), document.getElementById('zvs-month'));
</script>
@endsection
