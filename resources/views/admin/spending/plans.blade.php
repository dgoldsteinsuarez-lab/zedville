@extends('layouts.admin')

@section('title', 'Spending 4')

@section('content')
@php
    $frequencies = [1 => 'Once', 2 => 'Every other Saturday (2×)', 4 => 'Every Saturday (4×)'];
    $target = \App\Services\MonthEndPenaltyService::ENOUGH;
    $to = \App\Services\MonthEndPenaltyService::SPEND_TO;
    // Ƶ 1,720 · Ƶ 240–300, and the same as a share of the salary
    $z = fn ($amounts) => 'Ƶ ' . implode('–', array_unique(array_map(fn ($a) => number_format((float) $a, 0), (array) $amounts)));
    $pc = fn ($amounts) => implode('–', array_unique(array_map(fn ($a) => (int) round($a / $salary * 100), (array) $amounts))) . '%';
    $keep = \App\Support\AdminLevel::id() ? ['level' => \App\Support\AdminLevel::id()] : [];
    $activityPage = route('admin.spending-activity.index', $keep);
    $donationPage = route('admin.education.donation', $keep);
@endphp
<div class="container-fluid">
    <details class="zv-how"><summary>How it works</summary>
        <p>Once a month, after the question of the day, every student chooses one of four plans: the same four for the whole class, the next
            four every month. A plan is a Want, paid from the current account; if there is no money yet, it is paid right after the salary.
            A new student gets them as soon as the activation is finished, and like in any month has to choose one before going on.</p>
        <ul>
            <li><strong>Junior and Rookie:</strong> the plan is Required. Whoever has no plan on the last day of the month <strong>and</strong> has spent less than
                {{ round($target * 100) }}% of the salary pays the City Hall's fine, up to {{ round($to * 100) }}% of the salary. Whoever has a plan, or has spent {{ round($target * 100) }}% or more, pays nothing, and neither does a new student who hasn't finished the activation.</li>
            @if ($guide)<li><strong>By itself:</strong> the <a href="{{ route('admin.spending.automation', $keep) }}">Automation</a> gives a class its Spending 4, Spending activity and donation every month, so there is nothing to work out here.</li>@endif
            <li><strong>From the Intermediate on:</strong> the plan is optional, without a fine. What isn't spent is for savings.</li>
        </ul>
    </details>
    <p class="small">This month {{ $chosen->sum() }} {{ \Illuminate\Support\Str::plural('student', $chosen->sum()) }} chose a plan.</p>

    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if (session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
    @if (session('warning'))<div class="alert alert-warning">⚠ {{ session('warning') }}</div>@endif
    @if ($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    {{-- how to get a student over 91% of the salary (Daniel, 2026-12-22): what each part costs and where it is given --}}
    @if ($guide)
        @php
            $auto = array_sum($guide['automatic']);
            // [what the class is given, the least and the most it costs]: the donation counts at its least
            $mixes = [
                ['Low Spending 4 + Monthly Donation + a Low Spending activity', [$guide['plans']['low'][0], $guide['low']]],
                ['Low Spending 4 + Monthly Donation + a High Spending activity', [$guide['plans']['low'][0], $guide['high']]],
                ['High Spending 4 + Monthly Donation + a Low Spending activity', [$guide['plans']['high'][0], $guide['low']]],
            ];
        @endphp
        <details class="zv-fold mb-3" id="over-91">
            <summary><strong>How to get a student over {{ round($target * 100) }}% of the salary</strong>
                <span class="text-muted">{{ round($target * 100) }}% of Ƶ {{ number_format($salary, 2) }} = Ƶ {{ number_format($target * $salary, 2) }}</span></summary>
            <div class="row g-0 border-top">
                <div class="col-12 col-xl-8">
                    <table class="table mb-0 align-middle">
                        <thead><tr><th>What the student pays</th><th>A month</th><th>Of the salary</th><th>Where it comes from</th></tr></thead>
                        <tbody>
                            <tr class="table-light"><td colspan="4"><strong>By itself: about {{ $pc($auto) }}</strong></td></tr>
                            <tr><td>Bills: rent, school fees, electricity, water, internet</td><td class="text-nowrap">{{ $z($guide['automatic']['bills']) }}</td><td class="text-nowrap">{{ $pc($guide['automatic']['bills']) }}</td><td>Automatic, on the 7th</td></tr>
                            <tr><td>Emergency Fund</td><td class="text-nowrap">{{ $z($guide['automatic']['fund']) }}</td><td class="text-nowrap">{{ $pc($guide['automatic']['fund']) }}</td><td>Automatic with the salary, once the student has opened it</td></tr>
                            <tr><td>Shopping of the consumer survey</td><td class="text-nowrap">about {{ $z($guide['automatic']['shopping']) }}</td><td class="text-nowrap">about {{ $pc($guide['automatic']['shopping']) }}</td><td>Each student's answers (about Ƶ 250–660)</td></tr>
                            <tr class="table-light"><td colspan="4"><strong>What you give the class: about {{ $pc($target * $salary - $auto) }} more is needed</strong></td></tr>
                            <tr><td>Low Spending 4</td><td class="text-nowrap">{{ $z($guide['plans']['low']) }}</td><td class="text-nowrap">{{ $pc($guide['plans']['low']) }}</td><td rowspan="2">The table below: one or the other for each class</td></tr>
                            <tr><td>High Spending 4</td><td class="text-nowrap">{{ $z($guide['plans']['high']) }}</td><td class="text-nowrap">{{ $pc($guide['plans']['high']) }}</td></tr>
                            <tr><td>Monthly Donation</td><td class="text-nowrap">{{ $z($guide['donation']) }}</td><td class="text-nowrap">{{ $pc($guide['donation']) }}</td><td><a href="{{ $donationPage }}">Monthly Donation</a>: give it once, it is paid every month until the school year ends</td></tr>
                            <tr><td>A Low Spending activity</td><td class="text-nowrap">{{ $z($guide['low']) }}</td><td class="text-nowrap">{{ $pc($guide['low']) }}</td><td rowspan="2"><a href="{{ $activityPage }}">Spending activity</a>: one Low and one High a month at most, given again each month</td></tr>
                            <tr><td>A High Spending activity</td><td class="text-nowrap">{{ $z($guide['high']) }}</td><td class="text-nowrap">{{ $pc($guide['high']) }}</td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="col-12 col-xl-4 border-start">
                    <div class="p-3">
                        <strong>Combinations</strong>
                        <p class="small text-muted mb-2">With the usual shopping, the cheapest plan and the least donation ({{ $z($guide['donation'][0]) }}).</p>
                        <ul class="list-unstyled mb-3">
                            @foreach ($mixes as [$name, [$planCost, $activity]])
                                @php
                                    $base = $auto + $planCost + $guide['donation'][0];
                                    $from = $target * $salary - $base; // the activity's budget that reaches the target
                                @endphp
                                <li class="mb-2">
                                    @if ($from <= $activity[0])<span class="text-success">✓</span>@elseif ($from <= $activity[1])<span class="text-warning">✓</span>@else<span class="text-danger">✗</span>@endif
                                    {{ $name }}: <strong>{{ $pc([$base + $activity[0], $base + $activity[1]]) }}</strong>
                                    @if ($from > $activity[0] && $from <= $activity[1])<div class="small text-muted">With an activity of Ƶ {{ number_format(ceil($from / 10) * 10, 0) }} or more.</div>
                                    @elseif ($from > $activity[1])<div class="small text-muted">Not enough by itself: change to High Spending 4 or give a High Spending activity too.</div>@endif
                                </li>
                            @endforeach
                        </ul>
                        <p class="small text-muted">Set the activities and the donation as <strong>Required</strong>: an Optional one may be left undone. A student who shops little stays a few points lower.</p>
                        <p class="small mb-0"><strong class="text-danger">Not High with High:</strong> High Spending 4 and a High Spending activity in the same month can cost more than the salary, and whoever can't pay the activity is fined for it.</p>
                    </div>
                </div>
            </div>
        </details>
    @endif

    {{-- each class: Low or High Spending 4, what else it has and how much of the salary that makes --}}
    <div class="card mb-4">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <strong>What a student of each class spends this month</strong>
            <form method="POST" action="{{ route('admin.spending.level-kind') }}" class="d-flex gap-2 align-items-center small">
                @csrf
                Every class at level
                <select name="grade_level_id" class="form-select form-select-sm" style="width: auto">
                    @foreach ($gradeLevels as $level)<option value="{{ $level->id }}" @selected((int) $level->id === \App\Support\AdminLevel::id())>{{ $level->name }}</option>@endforeach
                </select>
                gets
                <select name="spending4" class="form-select form-select-sm" style="width: auto"><option value="low">Low Spending 4</option><option value="high">High Spending 4</option></select>
                <button class="btn btn-sm btn-outline-primary">Apply</button>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table mb-0 align-middle">
                <thead><tr><th>Class</th><th>Level</th><th>By itself</th><th>Spending 4</th><th>Low Spending activity</th><th>High Spending activity</th><th>Monthly Donation</th><th>A student spends</th></tr></thead>
                <tbody>
                    @forelse ($classes as $class)
                        @php $month = $class->month; @endphp
                        <tr>
                            <td>{{ \App\Support\ClassLabel::make($class->grade->name ?? null, $class->name) }}</td>
                            <td>{{ $class->grade->level->name ?? '—' }}</td>
                            @if ($class->s4_kind === 'mid')
                                <td class="text-muted">—</td>
                                <td>Intermediate plans<div class="small text-muted">optional, from Ƶ {{ number_format((float) $class->s4_cheapest, 2) }}</div></td>
                                <td>@if ($class->s4_low){{ $class->s4_low->title }} <span class="text-muted">(Ƶ {{ number_format($class->s4_low->budget, 2) }})</span>@else<span class="text-danger small">none assigned</span>@endif</td>
                                <td class="text-muted">—</td><td class="text-muted">—</td>
                                <td>
                                    <span class="small">No {{ round($target * 100) }}% to reach: what isn't spent is saved.</span>
                                    <div class="small">
                                        @if (!$class->s4_low)<span class="text-danger">⚠ give it a Low Spending activity in <a href="{{ $activityPage }}">Spending activity</a></span>
                                        @else<span class="{{ $class->s4_ok ? 'text-success' : 'text-danger' }}">{{ $class->s4_ok ? '✓' : '⚠' }} plan + Low activity: Ƶ {{ number_format($class->s4_total, 2) }} ({{ round($class->s4_total / $salary * 100) }}%)</span>@endif
                                    </div>
                                </td>
                            @else
                                <td><span class="text-nowrap">Ƶ {{ number_format($month['automatic'], 2) }}</span>
                                    @if ($month['no_fund'])<div class="small text-danger">{{ $month['no_fund'] }} {{ \Illuminate\Support\Str::plural('student', $month['no_fund']) }} without an Emergency Fund yet: {{ $z($guide['automatic']['fund'] ?? 0.2 * $salary) }} less</div>@endif</td>
                                <td>
                                    @if ($class->automation)
                                        {{ ['none' => 'None this month', 'low' => 'Low Spending 4', 'high' => 'High Spending 4'][$class->s4_kind] }}
                                        <div class="small"><a href="{{ route('admin.spending.automation', $keep + ['open' => $class->id]) }}#class-{{ $class->id }}">Automation: Plan {{ $class->automation->plan }}</a></div>
                                    @else
                                    <form method="POST" action="{{ route('admin.spending.class-kind', $class) }}">@csrf
                                        <select name="spending4" class="form-select form-select-sm" style="width: auto" onchange="this.form.submit()" aria-label="Spending 4 of {{ $class->full_name }}">
                                            <option value="low" @selected($class->s4_kind === 'low')>Low Spending 4</option>
                                            <option value="high" @selected($class->s4_kind === 'high')>High Spending 4</option>
                                        </select>
                                    </form>
                                    @endif
                                    @if ($month['plan'] > 0)<div class="small text-muted">from Ƶ {{ number_format($month['plan'], 2) }}</div>@endif
                                </td>
                                @foreach (['low', 'high', 'donation'] as $part)
                                    <td>
                                        @if (!$month[$part])
                                            <span class="text-muted small">none this month</span>
                                        @else
                                            {{ $month[$part]['title'] ?? 'Yes' }} <span class="text-muted">(Ƶ {{ number_format($month[$part]['amount'], 2) }})</span>
                                            @unless ($month[$part]['required'])<div class="small text-danger">Optional: not counted</div>@endunless
                                        @endif
                                    </td>
                                @endforeach
                                <td>
                                    @php
                                        $bothHigh = $class->s4_kind === 'high' && $month['high'] && $month['high']['required'];
                                        $tooMuch = $month['share'] > 1 || $bothHigh;
                                    @endphp
                                    {{-- rounded down: 90.9% isn't 91% yet. With the automation the 91% is only a guide --}}
                                    <strong @class(['text-danger' => $tooMuch || (!$month['reached'] && !$class->automation), 'text-success' => !$tooMuch && $month['reached']])>{{ $tooMuch ? '⚠' : ($month['reached'] ? '✓' : ($class->automation ? '' : '⚠')) }} about {{ floor($month['share'] * 100) }}%</strong>
                                    <span class="text-muted">(Ƶ {{ number_format($month['total'], 2) }})</span>
                                    @if ($tooMuch)
                                        <div class="small text-danger">{{ $month['share'] > 1 ? 'More than the salary' : 'High with High: over the salary for whoever shops more than usual' }}. {{ $bothHigh ? 'Change one of the two to Low.' : 'Take something off.' }}</div>
                                    @endif
                                    @if ($month['add'] && !$class->automation && !$tooMuch)
                                        <div class="small">Ƶ {{ number_format($month['missing'], 2) }} to go. You can add:</div>
                                        <ul class="small mb-0 ps-3" style="line-height: 1.5">
                                            @foreach ($month['add'] as $what => $amounts)
                                                <li>
                                                    @if ($what === 'donation')<a href="{{ $donationPage }}">Monthly Donation</a>
                                                    @elseif ($what === 'plan')High Spending 4
                                                    @else<a href="{{ $activityPage }}">a {{ ucfirst($what) }} Spending activity</a>@endif
                                                    <span class="text-muted">+{{ $z($amounts) }}</span>
                                                    @if (min($amounts) >= $month['missing'])<span class="text-success">✓ enough</span>@elseif (max($amounts) >= $month['missing'])<span class="text-success">✓ enough from Ƶ {{ number_format(ceil($month['missing']), 0) }}</span>@endif
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-muted p-3">No classes.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- the plans themselves are the same for every school: only the Owner's --}}
    @if (auth()->user()->isOwner())
    <details class="zv-fold" id="plans" @if ($errors->any()) open @endif>
        <summary><strong>Every plan: {{ $plans->count() }}</strong> <span class="zv-fold-say">what each one costs, how many chose it, and to change it</span></summary>
        <div class="table-responsive border-top">
            <table class="table mb-0 align-middle">
                <thead><tr><th style="width: 120px"></th><th>Kind</th><th>Plan</th><th>Cost</th><th>A full month</th><th>Price level</th><th>Chosen this month</th><th>Offered</th><th class="text-end"></th></tr></thead>
                <tbody>
                    @foreach ($plans as $plan)
                        <tr @class(['table-light text-muted' => !$plan->is_active])>
                            <td><img src="{{ $plan->imageUrl() }}" alt="" style="width: 112px; aspect-ratio: 8/5; object-fit: cover; border-radius: 8px;"></td>
                            <td><span class="badge {{ match ($plan->kind) { 'high' => 'bg-danger', 'mid' => 'bg-warning text-dark', default => 'bg-info text-dark' } }}">{{ match ($plan->kind) { 'high' => 'High', 'mid' => 'Intermediate', default => 'Low' } }}</span></td>
                            <td><strong>{{ $plan->name }}</strong><div class="small text-muted" style="max-width: 460px">{{ $plan->description }}</div>
                                <div class="small">ES: {{ $plan->translations['es']['name'] ?? '—' }} · FR: {{ $plan->translations['fr']['name'] ?? '—' }} · DE: {{ $plan->translations['de']['name'] ?? '—' }}</div></td>
                            <td>Ƶ {{ number_format($plan->cost, 2) }}<div class="small text-muted">{{ $frequencies[$plan->times_per_month] ?? $plan->times_per_month . '×' }}</div></td>
                            <td>Ƶ {{ number_format($plan->monthlyCost(), 2) }}</td>
                            <td>{{ $levels[$plan->id] ?? '—' }}</td>
                            <td>{{ $chosen[$plan->id] ?? 0 }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.spending.plans.toggle', $plan) }}">@csrf
                                    <button class="btn btn-sm {{ $plan->is_active ? 'btn-success' : 'btn-outline-secondary' }}">{{ $plan->is_active ? 'Yes' : 'No' }}</button>
                                </form>
                            </td>
                            <td class="text-end"><button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#plan-{{ $plan->id }}">Edit</button></td>
                        </tr>
                        <tr class="collapse" id="plan-{{ $plan->id }}"><td colspan="9">@include('admin.spending._plan-form', ['plan' => $plan])</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </details>

    <details class="zv-fold is-new" id="new">
        <summary><strong>+ Add a plan</strong> <span class="zv-fold-say">for example, a concert or a day trip</span></summary>
        <div class="zv-fold-in">@include('admin.spending._plan-form', ['plan' => null])</div>
    </details>
    @endif
</div>
@endsection
