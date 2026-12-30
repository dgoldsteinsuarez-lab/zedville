@extends('layouts.admin')

@php
    $who = $student->nickname ?: $student->name;
    $day = fn ($date) => !$date ? 'never' : ($date->isToday() ? 'today' : ($date->isYesterday() ? 'yesterday' : $date->format('j M Y')));
    $visit = $student->loginTime ? \Carbon\Carbon::parse($student->loginTime) : null;
    $counts = \App\Services\StudentWork::counts($month);
    // state of an activity => [what the tutor reads, background, ink]
    $states = [
        'done' => ['Done', '#D9F3E8', '#075E45'], 'open' => ['Not yet', '#E8EEF6', '#2F4366'], 'later' => ['Begins later', '#EFEFEF', '#4A4A4A'],
        'extended' => ['More time', '#FFF1CC', '#6B4A00'], 'fined' => ['Not done', '#FCE1DF', '#8C1D18'], 'missed' => ['Not done', '#FCE1DF', '#8C1D18'],
        'autopilot' => ['On Autopilot', '#EFEFEF', '#4A4A4A'], 'joined' => ['Came later', '#EFEFEF', '#4A4A4A'],
    ];
    $learned = $everything->countBy('area');
@endphp

@section('title', $who . ' — Student Snapshot')

@section('content')
<style>
    .zts { max-width: 1240px; } .zts h2 { margin: 0; } .zts-do { display: flex; flex-wrap: wrap; gap: 8px; }
    .zts-tiles { display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 14px; margin: 18px 0 22px; }
    .zts-tile { border: 1px solid rgba(0, 0, 0, .13); border-radius: 10px; padding: 14px 12px; text-align: center; background: #fff; }
    .zts-tile span, .zts-tile small { display: block; font-size: 13px; color: #5B6470; } .zts-tile b { display: block; font-size: 21px; line-height: 1.35; }
    .zts-state { display: inline-block; padding: 2px 11px; border-radius: 99px; font-size: 13px; font-weight: 700; white-space: nowrap; }
    .zts-scroll { max-height: 330px; overflow: auto; } .zts-scroll thead th { position: sticky; top: 0; background: #fff; }
    .zts td, .zts th { vertical-align: middle; } .zts summary { cursor: pointer; padding: 10px 16px; font-weight: 600; }
    .zts-saving { display: grid; grid-template-columns: minmax(0, 2fr) minmax(0, 1fr); gap: 32px; align-items: center; } .zts-saving dl { margin: 0; }
    .zts-saving dl > div { padding: 9px 0; border-bottom: 1px solid #E3EAE7; } .zts-saving dl > div:last-of-type { border: 0; } .zts-saving dt { font-weight: 400; font-size: 14px; line-height: 1.5; color: #5B6470; } .zts-saving dd { margin: 0; font-size: 18px; line-height: 1.4; font-weight: 700; }
    .zts-saving p { margin: 8px 0 0; padding: 8px 12px; border-radius: 8px; background: #FCE1DF; color: #8C1D18; font-weight: 700; } @media (max-width: 800px) { .zts-saving { grid-template-columns: minmax(0, 1fr); gap: 16px; } }
    .zts-saving p.zts-plain { margin: 0 0 10px; padding: 0; background: none; color: inherit; font-weight: 400; } .zts-eggs { display: flex; flex-wrap: wrap; gap: 10px; margin: 0 0 12px; padding: 0; list-style: none; } .zts-eggs li { display: flex; align-items: center; gap: 9px; padding: 7px 12px 7px 9px; border: 1px solid #DCE5E1; border-radius: 12px; font-weight: 600; } .zts-eggs img { width: 28px; height: 28px; } .zts-eggs small { display: block; font-size: 13px; font-weight: 400; color: #5B6470; } .zts-eggs b { display: grid; place-items: center; min-width: 26px; height: 26px; border-radius: 99px; background: #0F2A22; color: #fff; font-size: 14px; }
    .zts-chips { display: flex; flex-wrap: wrap; gap: 8px; } .zts-chips span { padding: 4px 12px; border-radius: 99px; background: #EEF3F1; font-size: 14px; }
</style>
<div class="container-fluid zts">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
        <div>
            <h1 class="zv-title">{{ $who }}</h1>
            <p class="text-muted mb-0">{{ $student->nickname ? $student->name . ' · ' : '' }}{{ $student->email }} &middot; {{ $student->citizenId }} &middot; Last visit: <strong>{{ $day($visit) }}</strong></p>
        </div>
        <div class="zts-do">
            @if (\App\Http\Controllers\Admin\ImpersonateController::may($viewer, $student))
                <form method="POST" action="{{ route('admin.impersonate.start', $student) }}">@csrf
                    <button type="submit" class="btn btn-sm btn-primary" title="Every page as {{ $who }} sees it. You can't change anything.">See Zedville as {{ $who }}</button>
                </form>
            @endif
            @if ($viewer->isTutor())<a href="{{ route('admin.tutor.extensions.index', ['student' => $student->id]) }}" class="btn btn-sm btn-outline-primary">Give more time</a>
            @else<a href="{{ url('admin/student/details/' . $student->id) }}" class="btn btn-sm btn-outline-primary">Account, bank and privacy</a>@endif
            <a href="{{ url('admin/salary-bonuses?student_id=' . $student->id) }}" class="btn btn-sm btn-outline-primary">Grant bonus</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success mt-3">{{ session('success') }}</div>
    @endif

    <div class="zts-tiles">
        <div class="zts-tile"><span>Required this month</span><b>{{ $counts['required'] ? $counts['required_done'] . ' of ' . $counts['required'] : '—' }}</b>
            <small>@if ($counts['late'])<strong style="color: #8C1D18">{{ $counts['late'] }} not done in time</strong>@else{{ !$counts['required'] ? 'none given' : ($counts['required_done'] === $counts['required'] ? 'all done' : 'still time') }}@endif</small></div>
        <div class="zts-tile"><span>Optional this month</span><b>{{ $counts['optional'] ? $counts['optional_done'] . ' of ' . $counts['optional'] : '—' }}</b><small>{{ $counts['optional'] ? '' : 'none given' }}</small></div>
        @php $current = $engagementHistory->last(); $meta = \App\Models\StudentBadgeRecord::BADGE_META[$current->effective_monthly_badge ?? 'NONE']; @endphp
        <div class="zts-tile"><span>Engagement badge</span><b style="color: {{ $meta['text'] }}">{{ $meta['emoji'] }} {{ $meta['label'] }}</b><small>{{ $current ? \Carbon\Carbon::create($current->year, $current->month, 1)->format('F') : 'nothing yet' }}</small></div>
        @php $currentFh = $finheroHistory->last(); $fhMeta = \App\Models\FinheroBadgeRecord::BADGE_META[$currentFh->effective_monthly_badge ?? 'NONE']; @endphp
        <div class="zts-tile"><span>FinHero (knowledge)</span><b style="color: {{ $fhMeta['text'] }}">{{ $fhMeta['emoji'] }} {{ $fhMeta['label_en'] }}</b><small>{{ $currentFh ? \Carbon\Carbon::create($currentFh->year, $currentFh->month, 1)->format('F') : 'nothing yet' }}</small></div>
        @if ($seesMoods)
            <div class="zts-tile"><span>Latest mood</span><b>{{ $moodHistory->last() ? \App\Services\CityMood::name($moodHistory->last()->mood) : '—' }}</b><small>{{ $moodHistory->last() ? $day($moodHistory->last()->created_at) : 'No entries yet' }}</small></div>
        @endif
    </div>

    <div class="card mb-4" id="month">
        <div class="card-header">This month's activities <span class="text-muted small">({{ now()->format('F') }})</span></div>
        <div class="card-body p-0">
            @if ($month->isEmpty())
                <p class="text-muted p-3 mb-0">The class has no activities this month.</p>
            @else
                <table class="table mb-0">
                    <thead><tr><th>Activity</th><th></th><th>Last day</th><th>How it is going</th><th></th></tr></thead>
                    <tbody>
                        @foreach ($month as $one)
                            @php [$label, $back, $ink] = $states[$one->state]; @endphp
                            <tr>
                                <td>{{ $one->title }}</td>
                                <td class="text-muted">{{ $one->required ? 'Required' : 'Optional' }}</td>
                                <td>{{ $one->last->format('j M') }}</td>
                                <td><span class="zts-state" style="background: {{ $back }}; color: {{ $ink }}">{{ $label }}</span>
                                    <span class="text-muted small ms-1">{{ match (true) {
                                        $one->state === 'done' => $one->at ? $day($one->at) : '',
                                        $one->state === 'later' => 'on ' . $one->first->format('j M'),
                                        $one->state === 'extended' => 'until ' . $one->until->format('j M'),
                                        $one->state === 'fined' => 'fine of ' . zeds($one->fine),
                                        default => '',
                                    } }}</span></td>
                                <td class="text-end">@if ($viewer->isTutor() && in_array($one->state, ['open', 'missed', 'fined'], true))<a class="small" href="{{ route('admin.tutor.extensions.index', ['student' => $student->id, 'event' => $one->event]) }}">Give more time</a>@endif</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">Bank account &amp; budget <span class="text-muted small">(this month)</span></div>
        <div class="card-body">
            <div class="row text-center">
                <div class="col-6 col-md-3 mb-3 mb-md-0">
                    <div class="text-muted small mb-1">Current account</div>
                    <div class="fs-4 fw-bold">Ƶ {{ number_format($balance, 2) }}</div>
                    @foreach ($savingsAccounts as $label => $amount)
                        <div class="small text-muted mt-1">{{ $label }}: Ƶ {{ number_format($amount, 2) }}</div>
                    @endforeach
                </div>
                @if ($budget)
                    @foreach (['Needs', 'Wants', 'Savings'] as $part)
                        <div class="col-6 col-md-3 mb-3 mb-md-0">
                            <div class="text-muted small mb-1">{{ $part }}</div>
                            <div class="fs-5 fw-bold">{{ number_format($budget["total{$part}"] ?? 0, 2) }} ({{ $budget[strtolower($part) . 'Percentage'] ?? 0 }}%)</div>
                        </div>
                    @endforeach
                @else
                    <div class="col-md-9 text-muted">No bank account yet.</div>
                @endif
            </div>
            @if ($plan || $planPending)
                <p class="mt-3 mb-0">Plan of the month: <strong>{{ $planPending ? 'not chosen yet' : ($plan->kind === 'save' ? 'none, the money is saved' : (optional($plan->plan)->name ?? 'three small plans') . ' (' . zeds($plan->total) . ')') }}</strong></p>
            @endif
            <p class="mt-2 mb-0">In the closet: <strong>{{ $owned->isEmpty() ? 'no durable goods yet' : $owned->count() . ' durable ' . \Illuminate\Support\Str::plural('good', $owned->count()) }}</strong>@if ($owned->isNotEmpty()) ({{ $owned->take(3)->pluck('name')->join(', ') }}{{ $owned->count() > 3 ? '…' : '' }}) <a href="{{ route('closet.index', ['student' => $student->id]) }}">See the closet</a>@endif</p>
        </div>
        @if ($movements->isNotEmpty())
            <details class="border-top">
                <summary>Last movements</summary>
                <div class="zts-scroll"><table class="table table-sm mb-0">
                    <thead><tr><th class="ps-3">Date</th><th>What</th><th class="text-end">Amount</th><th class="text-end pe-3">Balance</th></tr></thead>
                    <tbody>
                        @foreach ($movements as $line)
                            <tr><td class="ps-3 text-nowrap">{{ \Carbon\Carbon::parse($line->transaction_date)->format('j M') }}</td><td>{{ \App\Support\TransactionText::forStudent($line->description) }}</td>
                                <td class="text-end text-nowrap">{{ $line->type === 'credit' ? '+' : '−' }} {{ number_format(abs($line->amount), 2) }}</td><td class="text-end text-nowrap pe-3">{{ number_format($line->balance, 2) }}</td></tr>
                        @endforeach
                    </tbody>
                </table></div>
            </details>
        @endif
    </div>

    @if ($saving)
    @php $idle = \App\Services\SaverService::idle($saving['months']); @endphp
    <div class="card mb-4" id="savings">
        <div class="card-header">Savings, month by month <span class="text-muted small">(how much of the salary was put aside: from the Intermediate on, each student decides)</span></div>
        <div class="card-body zts-saving">
            <div style="--tall: 180px">@include('partials.saved-months', ['months' => $saving['months'], 'share' => $saving['share'], 'in' => 'en', 'caption' => 'What ' . $who . ' chose to save'])</div>
            <dl>
                <div><dt>In savings now</dt><dd>Ƶ {{ number_format($saving['freedom']['savings'], 2) }}</dd></div>
                <div><dt>{{ $who }} chose to save</dt><dd>{{ $saving['share'] === null ? 'nothing yet: the Emergency Fund isn\'t open' : \App\Support\Money::percent($saving['share'] / 100, 'en') . ' of the salary, on payday' }}</dd></div>
                <div><dt>Could live without a salary for</dt><dd>{{ $saving['freedom']['months'] == 1 ? '1 month' : \App\Support\Money::number($saving['freedom']['months'], $saving['freedom']['months'] == floor($saving['freedom']['months']) ? 0 : 1, 'en') . ' months' }}</dd></div>
                @if ($idle >= \App\Services\SaverService::IDLE)<p>Nothing put aside for {{ $idle }} months</p>@endif
            </dl>
        </div>
    </div>
    @endif

    @if ($investing)
    @php $basket = $investing->basket; @endphp
    <div class="card mb-4" id="investments">
        <div class="card-header">Investments <span class="text-muted small">(invented companies and gold, with Zedville's money)</span></div>
        <div class="card-body zts-saving">
            <div>
                @if ($basket['places'])
                    <p class="zts-plain">{{ $investing->practice ? 'Practice money, which is pretend' : 'Real zeds' }}, and how much of it is in each place.</p>
                    <ul class="zts-eggs">@foreach ($basket['shares'] as $place => $share)<li><img src="{{ \App\Support\Icon::url(\App\Support\Market::PLACES[$place][4]) }}" alt=""><span>{{ __("invest.places.$place", [], 'en') }}<small>Ƶ {{ number_format($basket['places'][$place]['value'], 2) }}</small></span><b>{{ $share }}%</b></li>@endforeach</ul>
                    <p class="zts-plain"><strong>{{ $basket['spread'] ? 'Well spread.' : ($basket['count'] < \App\Services\Investments::PLACES ? 'Only in ' . $basket['count'] . ' ' . \Illuminate\Support\Str::plural('place', $basket['count']) . '.' : 'Too much in ' . __('invest.places.' . $basket['heavy'], [], 'en') . '.') }}</strong></p>
                @else
                    <p class="zts-plain">{{ $who }} hasn't invested yet, not even practice money.</p>
                @endif
            </div>
            <dl>
                @if ($basket['places'])
                    <div><dt>Worth now</dt><dd>Ƶ {{ number_format($basket['value'], 2) }}</dd></div>
                    <div><dt>Won or lost</dt><dd>{{ ['−', '', '+'][($basket['gain'] <=> 0) + 1] }} Ƶ {{ number_format(abs($basket['gain']), 2) }}</dd></div>
                @endif
                @unless ($investing->practice)<div><dt>Dividends and prizes</dt><dd>Ƶ {{ number_format($basket['dividends'] + $basket['prizes'], 2) }}</dd></div>@endunless
                @unless ($investing->room['ready'])<div><dt>Before investing</dt><dd>Ƶ {{ number_format($investing->room['missing'], 2) }} still to save</dd></div>@endunless
            </dl>
        </div>
        @if ($investing->moves->isNotEmpty())
            <details class="border-top">
                <summary>Last moves</summary>
                <div class="zts-scroll"><table class="table table-sm mb-0">
                    <thead><tr><th class="ps-3">Date</th><th>What</th><th>Where</th><th class="text-end pe-3">Amount</th></tr></thead>
                    <tbody>
                        @foreach ($investing->moves as $move)
                            <tr><td class="ps-3 text-nowrap">{{ $move->moved_at->format('j M') }}</td><td>{{ ['buy' => 'Bought', 'sell' => 'Sold', 'dividend' => 'Dividend', 'prize' => 'Prize for spreading'][$move->kind] }}</td><td>{{ $move->place ? __("invest.places.{$move->place}", [], 'en') : '' }}</td><td class="text-end text-nowrap pe-3">{{ $move->kind === 'buy' ? '−' : '+' }} {{ number_format($move->amount, 2) }}</td></tr>
                        @endforeach
                    </tbody>
                </table></div>
            </details>
        @endif
    </div>
    @endif

    <div class="card mb-4" id="learned">
        <div class="card-header">Everything {{ $who }} has done</div>
        <div class="card-body">
            <div class="zts-chips">
                <span>Question of the day: <strong>{{ $questions->answered ? $questions->right . ' of ' . $questions->answered . ' right' : 'none yet' }}</strong></span>
                @foreach ($learned->except('Question of the day') as $area => $times)<span>{{ $area }}: <strong>{{ $times }}</strong></span>@endforeach
            </div>
        </div>
        @if ($everything->isNotEmpty())
            <div class="zts-scroll border-top"><table class="table mb-0">
                <thead><tr><th class="ps-3">Day</th><th>What</th><th>Where</th><th>Result</th></tr></thead>
                <tbody>
                    @foreach ($everything as $one)
                        <tr><td class="ps-3 text-nowrap">{{ $one->at->format('j M Y') }}</td><td>{{ $one->name }}</td><td class="text-muted">{{ $one->area }}</td><td>{{ $one->result }}</td></tr>
                    @endforeach
                </tbody>
            </table></div>
        @endif
        @if ($questions->wrong->isNotEmpty())
            <details class="border-top">
                <summary>Questions of the day to explain ({{ $questions->wrong->count() }})</summary>
                <ul class="mb-3">@foreach ($questions->wrong as $one)<li class="mb-1">{{ $one->question }} <span class="text-muted">The answer:</span> <strong>{{ $one->answer }}</strong></li>@endforeach</ul>
            </details>
        @endif
    </div>

    <div class="row">
        <div class="col-lg-6 mb-4"><div class="card h-100">
            <div class="card-header">PISA practice <span class="text-muted small">(the best result of each activity)</span></div>
            <div class="card-body p-0">
                @if ($pisaPractice->isEmpty())
                    <p class="text-muted p-3 mb-0">No PISA practice yet.</p>
                @else
                    <div class="zts-scroll"><table class="table mb-0">
                        <thead><tr><th>Activity</th><th>Right answers</th><th>Tries</th><th>Last time</th></tr></thead>
                        <tbody>
                            @foreach ($pisaPractice as $row)
                                <tr>
                                    <td>{{ $row->title }}</td>
                                    <td>{{ $row->best }}/{{ $row->questions }}</td>
                                    <td>{{ $row->tries }}</td>
                                    <td>{{ \Carbon\Carbon::parse($row->last_at)->format('d M Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table></div>
                @endif
            </div>
        </div></div>
        <div class="col-lg-6 mb-4"><div class="card h-100">
            <div class="card-header">Exam evidence</div>
            <div class="card-body p-0">
                @if ($realExamAttempts->isEmpty())
                    <p class="text-muted p-3 mb-0">No real exams completed yet.</p>
                @else
                    <table class="table mb-0">
                        <thead><tr><th>Exam</th><th>Score</th><th>Completed</th></tr></thead>
                        <tbody>
                            @foreach ($realExamAttempts as $attempt)
                                <tr>
                                    <td>{{ $attempt->item->title ?? '(exam removed)' }}</td>
                                    <td>{{ $attempt->score }}/{{ $attempt->total_questions }}</td>
                                    <td>{{ $attempt->completed_at?->format('d M Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div></div>
    </div>

    <div class="row" id="badges">
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header">Engagement badge history @includeWhen($engagementHistory->isNotEmpty(), 'tutor.students._badge-year', ['last' => $engagementHistory->last(), 'type' => 'engagement'])</div>
                <div class="card-body p-0">
                    @if ($engagementHistory->isEmpty())
                        <p class="text-muted p-3 mb-0">No records yet this academic year.</p>
                    @else
                        <table class="table mb-0">
                            <thead><tr><th>Month</th><th>Required</th><th>Optional</th><th>Participation</th><th>Badge</th></tr></thead>
                            <tbody>
                                @foreach ($engagementHistory as $r)
                                    @php $m = \App\Models\StudentBadgeRecord::BADGE_META[$r->effective_monthly_badge]; @endphp
                                    <tr>
                                        <td>{{ \Carbon\Carbon::create($r->year, $r->month, 1)->format('M Y') }}</td>
                                        <td>{{ $r->required_completed }}/{{ $r->required_assigned }}</td>
                                        <td>{{ $r->optional_completed }}/{{ $r->optional_assigned }}@if ($r->own_completed) (+{{ $r->own_completed }} own)@endif</td>
                                        <td>{{ $r->participation_points }}</td>
                                        <td><span style="color:{{ $m['text'] }}">{{ $m['emoji'] }} {{ $m['label'] }}</span>@if ($r->is_overridden) <span class="zv-tag">by hand</span>@endif</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                    @includeWhen($badgeMonths->isNotEmpty(), 'tutor.students._badge-right', ['type' => 'engagement'])
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header">FinHero badge history @includeWhen($finheroHistory->isNotEmpty(), 'tutor.students._badge-year', ['last' => $finheroHistory->last(), 'type' => 'finhero'])</div>
                <div class="card-body p-0">
                    @if ($finheroHistory->isEmpty())
                        <p class="text-muted p-3 mb-0">No records yet this academic year.</p>
                    @else
                        <table class="table mb-0">
                            <thead><tr><th>Month</th><th>Quiz</th><th>Library</th><th>Activity</th><th>Badge</th></tr></thead>
                            <tbody>
                                @foreach ($finheroHistory as $r)
                                    @php $m = \App\Models\FinheroBadgeRecord::BADGE_META[$r->effective_monthly_badge]; @endphp
                                    <tr>
                                        <td>{{ \Carbon\Carbon::create($r->year, $r->month, 1)->format('M Y') }}</td>
                                        <td>{{ $r->quiz_pts }}</td>
                                        <td>{{ $r->library_pts }}</td>
                                        <td>{{ $r->activity_pts }}</td>
                                        <td><span style="color:{{ $m['text'] }}">{{ $m['emoji'] }} {{ $m['label_en'] }}</span>@if ($r->is_overridden) <span class="zv-tag">by hand</span>@endif</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                    @includeWhen($badgeMonths->isNotEmpty(), 'tutor.students._badge-right', ['type' => 'finhero'])
                </div>
            </div>
        </div>
    </div>

    @if ($seesMoods)
    <div class="card mb-4">
        <div class="card-header">Recent mood (last {{ $moodHistory->count() }} entries)</div>
        <div class="card-body">
            @if ($moodHistory->isEmpty())
                <p class="text-muted mb-0">No mood entries yet.</p>
            @else
                <div class="d-flex flex-wrap gap-2">
                    @foreach ($moodHistory as $log)
                        <span class="badge bg-light text-dark border" title="{{ $log->created_at?->format('d M Y') }}">
                            {{ $log->created_at?->format('d/m') }}: {{ \App\Services\CityMood::name($log->mood) }}
                        </span>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
    @endif

    @include('admin.partials.student-language', ['student' => $student])
</div>
@endsection
