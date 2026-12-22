@extends('layouts.admin')

@section('title', 'Automation')

@section('content')
{{-- The automation of the monthly spending (Daniel, 2026-12-22; App\Services\SpendingAutomation): the three
     plans, who has which, and each class's months to change. Junior and Rookie. --}}
@php
    $monthName = fn (string $month) => \Carbon\Carbon::parse($month . '-01')->format('F Y');
    $spending4 = ['none' => 'None', 'low' => 'Low Spending 4', 'high' => 'High Spending 4'];
    // rounded down, as in Spending 4: 90.9% isn't 91%
    $percent = fn ($share) => floor($share * 100) . '%';
    $on = $classes->filter(fn ($class) => $class->months->contains(fn ($row) => !$row->isPast()))->values();
    $off = $classes->diff($on);
    $open = (int) request('open') ?: optional($on->first())->id;
@endphp
<style>
    .za-tag { display: inline-block; padding: 2px 9px; border-radius: 99px; font-size: 13px; line-height: 1.5; white-space: nowrap; }
    .za-act { background: #E0ECFF; color: #1E3A8A; } .za-s4 { background: #FFF1DC; color: #8A4B06; } .za-don { background: #DFF5EC; color: #075E45; }
    .za-plans td { vertical-align: top; } .za-plans .za-tag { margin: 0 4px 4px 0; }
    .za-share { float: right; color: #5B6B66; font-size: 13px; }
    .za-list { padding-left: 20px; list-style: disc; } .za-list li { margin-bottom: 4px; line-height: 1.5; } .za-foot { line-height: 1.5; }
    .za-over { color: #B42318; font-weight: 700; }
    .za-months select { min-width: 170px; }
</style>
<div class="container-fluid">
    <h2 class="mb-1 d-flex align-items-center gap-2">Automation @include('admin.partials.level-badge')</h2>
    <p class="text-muted mb-2">Give a class a plan once and every month it gets its Spending activity, its Spending 4 and its Monthly Donation by itself.</p>
    <ul class="text-muted za-list mb-4">
        <li><strong>On the 1st of each month</strong> the class gets that month's activities as Required, for the whole month, on its calendar too. It goes on until the school year ends.</li>
        <li><strong>Holidays:</strong> a month the class is on <a href="{{ route('admin.autopilot.index') }}">Autopilot</a> is skipped. If the holidays take only some days, the activities get the days that are left.</li>
        <li><strong>Two of the three a month at most</strong>, for classes with 30 minutes a month: the rest of the time is for the other activities. A donation goes on by itself once it is set up.</li>
        <li><strong>Nothing is repeated:</strong> the three plans have different Spending activities, so a class can do another plan each year.</li>
    </ul>

    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if (session('warning'))<div class="alert alert-warning">⚠ {{ session('warning') }}</div>@endif
    @if (session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
    @if ($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    @if ($tooHigh)
        <div class="alert alert-info">The automation is for Junior and Rookie. From the Intermediate on, Spending 4 is optional and what isn't spent is for savings.</div>
    @else
    <div class="card mb-4">
        <div class="card-header"><strong>1. Give a class a plan</strong></div>
        <div class="card-body">
            @if ($classes->isEmpty())
                <p class="mb-0 text-muted">There are no classes at this level yet.</p>
            @else
            <form method="POST" action="{{ route('admin.spending.automation.store') }}" class="row g-3 align-items-end" id="za-on">
                @csrf
                <div class="col-12 col-md-4">
                    <label class="form-label" for="za-cid">Class</label>
                    <select class="form-select" name="cid" id="za-cid" required>
                        <option value="">Choose…</option>
                        @if ($classes->count() > 1)<option value="level">Every class of this level ({{ $classes->count() }})</option>@endif
                        @foreach ($classes as $class)<option value="{{ $class->id }}">{{ $class->label }} {{ $class->plan_now ? '(Plan ' . $class->plan_now . ')' : '(off)' }}</option>@endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label" for="za-plan">Plan</label>
                    <select class="form-select" name="plan" id="za-plan" required>@foreach ($plans as $number => $months)<option value="{{ $number }}">Plan {{ $number }}</option>@endforeach</select>
                </div>
                <div class="col-6 col-md-4">
                    <label class="form-label" for="za-first">Begins in</label>
                    <select class="form-select" name="first" id="za-first" required>@foreach ($firsts as $value => $name)<option value="{{ $value }}">{{ $name }}</option>@endforeach</select>
                </div>
                <div class="col-12 col-md-2"><button class="btn btn-primary w-100">Turn it on</button></div>
                <p class="col-12 small text-muted mb-0">From that month on, the plan takes the place of the Spending activity and the Monthly Donation the class has by hand, and of the months of another plan.</p>
            </form>
            @endif
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header"><strong>2. The classes and their months</strong></div>
        <div class="card-body">
            @if ($off->isNotEmpty())
                <p class="{{ $on->isEmpty() ? 'mb-0' : '' }} text-muted">Off, their activities are given by hand: {{ $off->pluck('label')->implode(', ') }}.</p>
            @endif
            @foreach ($on as $class)
                <div class="border rounded mb-3" id="class-{{ $class->id }}">
                    <button type="button" class="btn w-100 text-start d-flex flex-wrap gap-2 align-items-center" data-bs-toggle="collapse" data-bs-target="#za-class-{{ $class->id }}" aria-expanded="{{ $open === $class->id ? 'true' : 'false' }}">
                        <strong>{{ $class->label }}</strong> <span class="badge bg-primary">Plan {{ $class->plan_now }}</span>
                        <span class="text-muted small">until {{ $monthName($class->months->last()->month) }}</span>
                    </button>
                    <div id="za-class-{{ $class->id }}" @class(['collapse', 'show' => $open === $class->id])>
                        <form method="POST" action="{{ route('admin.spending.automation.update', $class) }}" id="za-save-{{ $class->id }}">
                            @csrf @method('PUT')
                            <div class="table-responsive">
                                <table class="table align-middle mb-0 za-months" data-automatic="{{ $class->automatic }}">
                                    <thead><tr><th>Month</th><th>Spending activity<div class="small fw-normal text-muted">about 10 minutes</div></th><th>Spending 4<div class="small fw-normal text-muted">1 minute</div></th><th>Monthly Donation<div class="small fw-normal text-muted">3–5 minutes</div></th><th>A student spends</th></tr></thead>
                                    <tbody>
                                        @foreach ($class->months as $row)
                                            @if ($row->isPast())
                                                <tr class="table-light text-muted">
                                                    <td>{{ $monthName($row->month) }}</td><td>{{ $row->activity->title ?? '—' }}</td><td>{{ $spending4[$row->spending4] }}</td><td>{{ $row->npo->name ?? '—' }}</td><td></td>
                                                </tr>
                                            @else
                                                @php $field = "months[{$row->month}]"; @endphp
                                                <tr data-year="{{ $row->year }}" data-donating="{{ $row->already_donating ? 1 : 0 }}">
                                                    <td><strong>{{ $monthName($row->month) }}</strong>
                                                        @if ($row->isNow())<span class="badge bg-success">now</span>@endif
                                                        @if ($row->holiday)<div class="small"><span class="badge bg-secondary">Autopilot</span> no activities this month</div>@endif</td>
                                                    <td><select class="form-select form-select-sm" name="{{ $field }}[activity_id]" data-za="activity" aria-label="Spending activity, {{ $monthName($row->month) }}">
                                                        <option value="" data-cost="0">None</option>
                                                        @foreach (['low' => 'Low Spending', 'high' => 'High Spending'] as $type => $typeName)
                                                            <optgroup label="{{ $typeName }}">@foreach ($activities->where('type', $type) as $activity)<option value="{{ $activity->id }}" data-cost="{{ (float) $activity->budget }}" @selected($row->activity_id == $activity->id)>{{ $activity->title }} (Ƶ {{ number_format((float) $activity->budget, 0) }})</option>@endforeach</optgroup>
                                                        @endforeach
                                                    </select></td>
                                                    <td><select class="form-select form-select-sm" name="{{ $field }}[spending4]" data-za="spending4" aria-label="Spending 4, {{ $monthName($row->month) }}">
                                                        @foreach ($spending4 as $kind => $name)<option value="{{ $kind }}" data-cost="{{ $basis['plans'][$kind] }}" @selected($row->spending4 === $kind)>{{ $name }}{{ $basis['plans'][$kind] ? ' (from Ƶ ' . number_format($basis['plans'][$kind], 0) . ')' : '' }}</option>@endforeach
                                                    </select></td>
                                                    <td><select class="form-select form-select-sm" name="{{ $field }}[npo_id]" data-za="npo" aria-label="Monthly Donation, {{ $monthName($row->month) }}">
                                                        <option value="">No activity</option>
                                                        @foreach ($charities as $charity)<option value="{{ $charity->id }}" @selected($row->npo_id == $charity->id)>{{ $charity->name }}</option>@endforeach
                                                    </select></td>
                                                    <td><strong data-za="share" @class(['za-over' => $row->share > 1])>{{ $percent($row->share) }}</strong><div class="small text-danger" data-za="note"></div></td>
                                                </tr>
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </form>
                        <div class="d-flex flex-wrap gap-2 p-3 border-top">
                            <button class="btn btn-primary" form="za-save-{{ $class->id }}">Save the months</button>
                            @if ($classes->count() > 1)
                                <form method="POST" action="{{ route('admin.spending.automation.copy', $class) }}" onsubmit="return confirm('Every other class of this level gets the months of {{ $class->name }}, as they were last saved. Go on?')">@csrf<button class="btn btn-outline-primary">Copy to every class of this level</button></form>
                            @endif
                            <form method="POST" action="{{ route('admin.spending.automation.off', $class) }}" class="ms-auto" onsubmit="return confirm('{{ $class->name }} keeps what it has this month. From next month on you give its activities by hand. Go on?')">@csrf @method('DELETE')<button class="btn btn-outline-danger">Turn off</button></form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header"><strong>3. The three plans</strong> <span class="text-muted">A whole school year. A class that begins later starts with month 1 of the plan, and seasonal activities move to their season.</span></div>
        <div class="table-responsive">
            <table class="table mb-0 za-plans">
                <thead><tr><th style="width: 130px">Month</th>@foreach ($plans as $number => $months)<th>Plan {{ $number }}</th>@endforeach</tr></thead>
                <tbody>
                    @foreach ($plans->first() as $i => $first)
                        <tr>
                            <td>{{ $i + 1 }}. {{ \Carbon\Carbon::parse($first['month'] . '-01')->format('F') }}</td>
                            @foreach ($plans as $months)
                                @php $month = $months[$i]; @endphp
                                <td>
                                    <span class="za-share">{{ $percent($month['share']) }}</span>
                                    @if ($month['activity'])<span class="za-tag za-act">{{ $month['activity']->title }} · Ƶ {{ number_format((float) $month['activity']->budget, 0) }}</span>@endif
                                    @if ($month['spending4'] !== 'none')<span class="za-tag za-s4">{{ $spending4[$month['spending4']] }}</span>@endif
                                    @if ($month['npo'])<span class="za-tag za-don">Donation: {{ $month['npo']->name }}</span>@endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-body small text-muted za-foot">
            The percentage is what a student spends of the salary that month: the bills, the Emergency Fund, the usual shopping, the donation already set up and the least of what the plan gives.
            It is a guide: around 85–90% leaves little money in the account. The month's charity is marked in the bank, and students choose the one they want; whoever already donates is invited to switch.
        </div>
    </div>
    @endif
</div>
<script>
    // what a student would spend, as the months are changed (App\Services\SpendingForecast::estimate)
    document.querySelectorAll('.za-months').forEach(function (table) {
        const basis = @json(['donation' => $basis['donation'], 'salary' => $basis['salary']]);
        const cost = (row, what) => Number(row.querySelector('[data-za="' + what + '"]').selectedOptions[0].dataset.cost || 0);
        const refresh = function () {
            const donating = {};
            table.querySelectorAll('tr[data-year]').forEach(function (row) {
                const npo = row.querySelector('[data-za="npo"]').value !== '';
                if (npo || row.dataset.donating === '1') donating[row.dataset.year] = true;
                const share = (Number(table.dataset.automatic) + cost(row, 'activity') + cost(row, 'spending4') + (donating[row.dataset.year] ? basis.donation : 0)) / basis.salary;
                const three = row.querySelector('[data-za="activity"]').value !== '' && npo && row.querySelector('[data-za="spending4"]').value !== 'none';
                const label = row.querySelector('[data-za="share"]');
                label.textContent = Math.floor(share * 100) + '%';
                label.classList.toggle('za-over', share > 1);
                row.querySelector('[data-za="note"]').textContent = share > 1 ? 'More than the salary' : (three ? 'The three together: too much for 30 minutes' : '');
            });
        };
        table.addEventListener('change', refresh);
        refresh();
    });
</script>
@endsection
