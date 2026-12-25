@extends('layouts.admin')

@section('title', 'Automation')

@section('content')
{{-- The automation of the monthly spending (Daniel, 2026-12-22; App\Services\SpendingAutomation): the three
     plans, who has which, and each class's months to change. Junior and Rookie. Since 2026-12-24 also the
     month's Library module, FinHero tasks and the rest (App\Services\AutomationActivities). --}}
@php
    $monthName = fn (string $month) => \Carbon\Carbon::parse($month . '-01')->format('F Y');
    $spending4 = ['none' => 'None', 'low' => 'Low Spending 4', 'high' => 'High Spending 4'];
    // rounded down, as in Spending 4: 90.9% isn't 91%
    $percent = fn ($share) => floor($share * 100) . '%';
    $on = $classes->filter(fn ($class) => $class->months->contains(fn ($row) => !$row->isPast()))->values();
    $off = $classes->diff($on);
    $open = (int) request('open') ?: optional($on->first())->id;
    $about = fn ($code) => \App\Services\AutomationActivities::about($all, $code);
    $minutes = fn ($others, $spending, $donation) => \App\Services\AutomationActivities::minutes($all, (array) $others, (bool) $spending, (bool) $donation);
    $kinds = ['task' => 'FinHero and PISA tasks', 'library' => 'Library', 'class' => 'Class activities', 'mission' => 'Zedville missions'];
@endphp
<style>
    .za-tag { display: inline-block; padding: 2px 9px; border-radius: 99px; font-size: 13px; line-height: 1.5; white-space: nowrap; }
    .za-act { background: #E0ECFF; color: #1E3A8A; } .za-s4 { background: #FFF1DC; color: #8A4B06; } .za-don { background: #DFF5EC; color: #075E45; }
    .za-plans td { vertical-align: top; } .za-plans .za-tag { margin: 0 4px 4px 0; }
    .za-share { float: right; color: #5B6B66; font-size: 13px; }
    .za-list { padding-left: 20px; list-style: disc; } .za-list li { margin-bottom: 4px; line-height: 1.5; } .za-foot { line-height: 1.5; }
    .za-over { color: #B42318; font-weight: 700; }
    .za-months select { min-width: 170px; }
    .za-chip { display: inline-flex; align-items: center; margin: 0 4px 6px 0; border-radius: 8px; font-size: 13px; line-height: 1.4; padding: 3px 9px; }
    .za-chip button { border: 0; background: none; color: inherit; font: inherit; padding: 0; text-align: left; } .za-chip .za-x { padding: 0 0 0 8px; font-size: 16px; opacity: .6; }
    .za-chip button:hover { text-decoration: underline; } .za-chip .za-x:hover { opacity: 1; text-decoration: none; } .za-chip button:focus-visible { outline: 2px solid currentColor; outline-offset: 2px; border-radius: 4px; }
    .za-task { background: #E0ECFF; color: #1E3A8A; } .za-library { background: #EDE7FB; color: #4C2A92; } .za-class { background: #DFF5EC; color: #075E45; } .za-mission { background: #FFF1DC; color: #8A4B06; } .za-gone { background: #ECEFEE; color: #4A5753; }
    .za-also td { border-top: 0; padding-top: 0; } .za-group { display: flex; gap: 10px; align-items: baseline; } .za-group > b { flex: 0 0 70px; font-size: 13px; color: #42514C; } .za-group > div { flex: 1; min-height: 27px; }
    .za-add { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; } .za-months .za-add select { max-width: 340px; }
</style>
<div class="container-fluid">
    <h2 class="mb-1 d-flex align-items-center gap-2">Automation @include('admin.partials.level-badge')</h2>
    <p class="text-muted mb-2 za-foot">Give a class a plan once and every month it gets everything by itself: its Spending activity, Spending 4 and Monthly Donation, and its Library module, FinHero tasks, Match and Zedville missions.</p>
    <ul class="text-muted za-list mb-4">
        <li><strong>On the 1st of each month</strong> the class gets that month's activities for the whole month, on its calendar too: some Required, some Optional. It goes on until the school year ends.</li>
        <li><strong>Holidays:</strong> a month the class is on <a href="{{ route('admin.autopilot.index') }}">Autopilot</a> is skipped. If the holidays take only some days, the activities get the days that are left.</li>
        <li><strong>Made for 30 minutes a month.</strong> Of the Spending activity, Spending 4 and the donation, two a month at most, so there is time to learn from the others. A donation goes on by itself once it is set up.</li>
        <li><strong>Nothing is repeated:</strong> the three plans have different Spending activities, so a class can do another plan each year. The other activities are the same in the three.</li>
        <li><strong>Referendums open by themselves,</strong> three a year, with or without a plan. See them in <a href="{{ route('admin.referendum.index') }}">City Hall &gt; Civic Chamber Referendums</a>.</li>
        <li><strong>Exams are not included:</strong> open them in <a href="{{ route('admin.exam-results.index') }}">Exam Results</a> when you want them.</li>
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
                <p class="col-12 small text-muted mb-0">From that month on, the plan takes the place of the Spending activity and the Monthly Donation the class has by hand, and of the months of another plan. Other activities you gave by hand stay.</p>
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
                                                    <td>{{ $monthName($row->month) }}@if ($row->others)<div class="small">and {{ collect($row->others)->keys()->map(fn ($code) => $about($code)[0])->implode(', ') }}</div>@endif</td><td>{{ $row->activity->title ?? '—' }}</td><td>{{ $spending4[$row->spending4] }}</td><td>{{ $row->npo->name ?? '—' }}</td><td></td>
                                                </tr>
                                            @else
                                                @php $field = "months[{$row->month}]"; @endphp
                                                <tr data-year="{{ $row->year }}" data-donating="{{ $row->already_donating ? 1 : 0 }}">
                                                    <td rowspan="2"><strong>{{ $monthName($row->month) }}</strong>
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
                                                <tr class="za-also" data-field="{{ $field }}">
                                                    <td colspan="4">
                                                        <input type="hidden" name="{{ $field }}[others][none]" value="">
                                                        @foreach (['required' => 'Required', 'optional' => 'Optional'] as $position => $positionName)
                                                            <div class="za-group"><b>{{ $positionName }}</b><div data-position="{{ $position }}">
                                                                @foreach (array_keys((array) $row->others, $position, true) as $code)@include('admin.spending._automation-chip', ['about' => $about($code)])@endforeach
                                                            </div></div>
                                                        @endforeach
                                                        <div class="za-add"><button type="button" class="btn btn-sm btn-outline-primary" data-za="add">+ Add an activity</button>
                                                            <span class="small text-muted ms-auto">Required, with the spending above: about <strong data-za="minutes">{{ $minutes($row->others, $row->activity_id, $row->npo_id) }}</strong> minutes</span></div>
                                                    </td>
                                                </tr>
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </form>
                        <p class="small text-muted px-3 pt-3 mb-0">Click an activity to move it between Required and Optional, or × to take it out. When a month has several Required missions, the student chooses one of them.</p>
                        <div class="d-flex flex-wrap gap-2 p-3">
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

    <div class="card mb-4">
        <div class="card-header"><strong>4. The other activities of each month</strong> <span class="text-muted">The same in the three plans.</span></div>
        <div class="table-responsive">
            <table class="table mb-0 za-plans">
                <thead><tr><th style="width: 130px">Month</th><th>Required</th><th>Optional</th><th style="width: 130px">All Required<div class="small fw-normal text-muted">with the spending</div></th></tr></thead>
                <tbody>
                    @php $donating = false; @endphp
                    @foreach ($plans->first() as $i => $month)
                        @php [$setsUp, $donating] = [$month['npo'] && !$donating, $donating || $month['npo']]; @endphp
                        <tr>
                            <td>{{ $i + 1 }}. {{ \Carbon\Carbon::parse($month['month'] . '-01')->format('F') }}</td>
                            @foreach (['required', 'optional'] as $position)
                                <td>@forelse (array_keys($month['others'], $position, true) as $code)@include('admin.spending._automation-chip', ['about' => $about($code), 'field' => null])@empty<span class="text-muted">—</span>@endforelse</td>
                            @endforeach
                            <td>about {{ $minutes($month['others'], $month['activity'], $setsUp) }} min</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-body small text-muted za-foot">
            @foreach ($kinds as $kind => $name)<span class="za-chip za-{{ $kind }}">{{ $name }}</span>@endforeach
            <div>The minutes count each session's routine and, when there are several Required missions, only one: the student chooses. A new student also needs about 15 minutes, once, to open the account and answer the survey. A class with more than 30 minutes a month can have more: add activities to its months above.</div>
        </div>
    </div>

    {{-- every activity that can be added to a month; copied into the month when "Add an activity" is clicked --}}
    <template id="za-all">
        <select class="form-select form-select-sm" aria-label="Activity to add">
            <option value="">Choose an activity…</option>
            @foreach ($catalogue as $group => $items)
                <optgroup label="{{ $group }}">@foreach ($items as $code => $item)<option value="{{ $code }}" data-min="{{ $item[1] }}" data-kind="{{ $item[2] }}">{{ $item[0] }}</option>@endforeach</optgroup>
            @endforeach
        </select>
    </template>
    <template id="za-chip">@include('admin.spending._automation-chip', ['code' => '', 'about' => ['', 0, 'class'], 'field' => '', 'position' => 'optional'])</template>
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
                // setting the donation up takes time once; later it's only an invitation to switch
                row.nextElementSibling.dataset.setsUp = npo && !donating[row.dataset.year] && row.dataset.donating !== '1' ? 1 : '';
                if (npo || row.dataset.donating === '1') donating[row.dataset.year] = true;
                const share = (Number(table.dataset.automatic) + cost(row, 'activity') + cost(row, 'spending4') + (donating[row.dataset.year] ? basis.donation : 0)) / basis.salary;
                const three = row.querySelector('[data-za="activity"]').value !== '' && npo && row.querySelector('[data-za="spending4"]').value !== 'none';
                const label = row.querySelector('[data-za="share"]');
                label.textContent = Math.floor(share * 100) + '%';
                label.classList.toggle('za-over', share > 1);
                row.querySelector('[data-za="note"]').textContent = share > 1 ? 'More than the salary' : (three ? 'The three together: too much for 30 minutes' : '');
            });
            table.querySelectorAll('.za-also').forEach(function (also) {
                const row = also.previousElementSibling;
                const chips = Array.from(also.querySelectorAll('[data-position="required"] .za-chip'));
                const mission = chips.filter(c => c.dataset.kind === 'mission').map(c => Number(c.dataset.min));
                also.querySelector('[data-za="minutes"]').textContent = @json(\App\Services\AutomationActivities::ROUTINE)
                    + (row.querySelector('[data-za="activity"]').value ? @json(\App\Services\AutomationActivities::SPENDING) : 0) + (also.dataset.setsUp ? @json(\App\Services\AutomationActivities::DONATION) : 0)
                    + chips.filter(c => c.dataset.kind !== 'mission').reduce((sum, c) => sum + Number(c.dataset.min), 0) + Math.max(0, ...mission);
            });
        };
        table.addEventListener('change', refresh);
        refresh();

        // the month's other activities: move, take out, add
        const place = function (chip, position) {
            chip.querySelector('input').value = position;
            chip.querySelector('.za-move').title = 'Move to ' + (position === 'required' ? 'Optional' : 'Required');
        };
        table.addEventListener('click', function (e) {
            const also = e.target.closest('.za-also');
            if (!also) return;
            const chip = e.target.closest('.za-chip');
            if (chip && e.target.closest('.za-x')) {
                chip.remove();
            } else if (chip && e.target.closest('.za-move')) {
                const to = chip.parentElement.dataset.position === 'required' ? 'optional' : 'required';
                also.querySelector('[data-position="' + to + '"]').append(chip);
                place(chip, to);
                chip.querySelector('.za-move').focus();
            } else if (e.target.closest('[data-za="add"]')) {
                const button = e.target.closest('[data-za="add"]');
                button.before(document.getElementById('za-all').content.cloneNode(true));
                const select = button.previousElementSibling;
                also.querySelectorAll('.za-chip').forEach(c => { const o = Array.from(select.options).find(o => o.value === c.dataset.code); if (o) o.disabled = true; });
                button.hidden = true;
                select.focus();
                select.addEventListener('change', function (event) {
                    event.stopPropagation();
                    const option = select.selectedOptions[0];
                    const added = document.getElementById('za-chip').content.cloneNode(true).querySelector('.za-chip');
                    Object.assign(added.dataset, { code: option.value, min: option.dataset.min, kind: option.dataset.kind });
                    added.className = 'za-chip za-' + option.dataset.kind;
                    added.querySelector('input').name = also.dataset.field + '[others][' + option.value + ']';
                    added.querySelector('.za-move').textContent = option.textContent;
                    added.querySelector('.za-x').setAttribute('aria-label', 'Take out ' + option.textContent);
                    also.querySelector('[data-position="optional"]').append(added);
                    place(added, 'optional');
                    select.remove();
                    button.hidden = false;
                    button.focus();
                    refresh();
                });
            }
            refresh();
        });
    });
</script>
@endsection
