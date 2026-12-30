@extends('layouts.admin')

@section('title', 'Automation')

@section('content')
{{-- The automation of the monthly spending (Daniel, 2026-12-22; App\Services\SpendingAutomation): the three
     plans, who has which, and each class's months to change. Junior and Rookie. Since 2026-12-24 also the
     month's Library module, FinHero tasks and the rest (App\Services\AutomationActivities), and since 2026-12-25
     for 30, 45 or 60 minutes a month and with the Rookie's courses with PISA (App\Support\AutomationCourses).
     Since 2026-12-26 it begins with the school's year and its holidays, which decide the months of a plan. --}}
@php
    $monthName = fn (string $month) => \Carbon\Carbon::parse($month . '-01')->format('F Y');
    $spending4 = ['none' => 'None', 'low' => 'Low Spending 4', 'high' => 'High Spending 4'];
    // rounded down, as in Spending 4: 90.9% isn't 91%
    $percent = fn ($share) => floor($share * 100) . '%';
    $on = $classes->filter(fn ($class) => $class->months->contains(fn ($row) => !$row->isPast()))->values();
    $off = $classes->diff($on);
    $open = (int) request('open') ?: optional($on->first())->id;
    // the classes by grade: a plan and its changes can be for a whole grade
    $grades = $classes->groupBy('grade_id');
    $schoolName = fn ($sid) => $classes->pluck('sid')->unique()->count() > 1 ? optional($schools->firstWhere('id', $sid))->school_name . ' · ' : '';
    $about = fn ($code) => \App\Services\AutomationActivities::about($all, $code);
    $visits = \App\Support\AutomationCourses::VISITS;
    // "about 22 + 20 = 42": each visit's minutes, and the month's
    $minutes = function ($others, $spending, $donation, $times) use ($all) {
        $each = \App\Services\AutomationActivities::visits($all, (array) $others, (bool) $spending, (bool) $donation, $times);

        return ($times > 1 ? implode(' + ', $each) . ' = ' : '') . array_sum($each);
    };
    $placeName = fn (string $place, int $times) => $place === 'optional' ? 'Optional' : ($times > 1 ? 'Visit ' . \App\Services\AutomationActivities::visit($place) : 'Required');
    $look = fn (array $to) => route('admin.spending.automation', array_filter(['level' => \App\Support\AdminLevel::id()]) + $to + ['course' => $course, 'minutes' => $time, 'texts' => $simple ? 'simple' : 'native']) . '#look';
    $kinds = ['task' => 'FinHero and PISA tasks', 'library' => 'Library', 'learn' => 'Holistonomy, maths and Language School', 'pisa' => 'PISA practice', 'class' => 'Class activities', 'mission' => 'Zedville missions'];
@endphp
<style>
    .za-tag { display: inline-block; padding: 2px 9px; border-radius: 99px; font-size: 13px; line-height: 1.5; white-space: nowrap; }
    .za-act { background: #E0ECFF; color: #1E3A8A; } .za-s4 { background: #FFF1DC; color: #8A4B06; } .za-don { background: #DFF5EC; color: #075E45; }
    .za-plans td { vertical-align: top; } .za-plans .za-tag { margin: 0 4px 4px 0; }
    .za-share { float: right; color: #5B6B66; font-size: 13px; }
    .za-list { padding-left: 20px; list-style: disc; } .za-list li { margin-bottom: 4px; line-height: 1.5; } .za-foot { line-height: 1.5; }
    .za-over { color: #B42318; font-weight: 700; } .za-how { width: max-content; cursor: pointer; color: #016950; font-weight: 600; }
    .za-begins { padding: 9px 14px; border-radius: 10px; background: #E9F5F1; color: #12463A; font-size: 14px; line-height: 1.5; } .za-begins.is-now { background: #FFF3DC; color: #6B3D00; } .za-begins p { margin: 0; } .za-begins p + p { margin-top: 6px; }
    .za-away td { background: #E3F1FB; color: #12395C; } .za-breaks { color: #12395C; font-size: 13px; line-height: 1.4; }
    .za-months select { min-width: 170px; }
    .za-chip { display: inline-flex; align-items: center; margin: 0 4px 6px 0; border-radius: 8px; font-size: 13px; line-height: 1.4; padding: 3px 9px; }
    .za-chip button { border: 0; background: none; color: inherit; font: inherit; padding: 0; text-align: left; } .za-chip .za-x { padding: 0 0 0 8px; font-size: 16px; opacity: .6; }
    .za-chip button:hover { text-decoration: underline; } .za-chip .za-x:hover { opacity: 1; text-decoration: none; } .za-chip button:focus-visible { outline: 2px solid currentColor; outline-offset: 2px; border-radius: 4px; }
    .za-task { background: #E0ECFF; color: #1E3A8A; } .za-library { background: #EDE7FB; color: #4C2A92; } .za-learn { background: #D5F3F6; color: #0B5560; } .za-pisa { background: #FFE3EA; color: #9B1C47; } .za-class { background: #DFF5EC; color: #075E45; } .za-mission { background: #FFF1DC; color: #8A4B06; } .za-gone { background: #ECEFEE; color: #4A5753; } .za-spend { border: 1px dashed #8FA39B; color: #42514C; } .za-ref { background: #F3E3D3; color: #6B3A0A; } a.za-ref:hover { color: #6B3A0A; text-decoration: underline; }
    .za-also td { border-top: 0; padding-top: 0; } .za-group { display: flex; gap: 10px; align-items: baseline; } .za-group > b { flex: 0 0 70px; font-size: 13px; color: #42514C; } .za-group > div { flex: 1; min-height: 27px; }
    .za-look { display: flex; flex-wrap: wrap; gap: 6px 8px; align-items: center; } .za-look a { padding: 6px 14px; border: 1px solid #B9C9C3; border-radius: 99px; background: #fff; color: #33443E; } .za-look a:hover { border-color: #016950; color: #016950; } .za-look a.is-on { background: #016950; border-color: #016950; color: #fff; } .za-look b { margin-right: 4px; } #look { scroll-margin-top: 90px; }
    .za-part { margin-bottom: 24px; } .bodyContent .za-part > summary { background: #F7F8F8; } .za-part[open] > summary { border-radius: 12px 12px 0 0; }
    .za-add { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; } .za-months .za-add select { max-width: 340px; }
</style>
<div class="container-fluid">
    <details class="zv-how"><summary>How it works</summary>
    <p>A plan is a school year. Every month the class gets its Spending activity, its Spending 4 and its Monthly Donation, and its Library module, FinHero tasks, Match and Zedville missions.</p>
    <ul class="za-list">
        <li><strong>On the 1st of each month</strong> the class gets that month's activities for the whole month, on its calendar too: some Required, some Optional. It goes on until the school's last month.</li>
        <li><strong>Holidays:</strong> put the school's once, just below. In those days nothing is given, nobody is fined and the students see them on their calendar. A month with hardly any class days is skipped, and the plan goes on in the next one. For one grade or one student who is away alone, use <a href="{{ route('admin.autopilot.index') }}">{{ \App\Support\AdminMap::name('autopilot') }}</a>.</li>
        <li><strong>For 30, 45 or 60 minutes a month,</strong> in one, two or three visits. Each visit has something to play or to do, not only to study. With more than one visit, each visit’s activities open a week after the last one’s, and all of them can be done until the end of the month.</li>
        @if (count($courses) > 1)<li><strong>PISA:</strong> a class that is a Rookie for two years does the first year and then the second one, with PISA; a class that is a Rookie for only one year has PISA from the second month on.</li>@endif
        <li><strong>Language School:</strong> some months have a conversation about money, Optional. A class that reads in simple words, or in the hybrid version, has one as Required every three months. If you change the class’s language level, its next months change too.</li>
        <li><strong>Little money left in the account:</strong> of the Spending activity, Spending 4 and the donation, two a month at most, so there is time to learn from the others. A donation goes on by itself once it is set up.</li>
        <li><strong>By grade:</strong> give the plan to a whole grade, and change its months for the whole grade or for only one class. The plan itself never changes, nor do the other grades. If the classes of a grade have different language levels, each keeps the conversations of its own level, except in this month and in the months you changed.</li>
        <li><strong>Nothing is repeated:</strong> the three plans have different Spending activities, so a class can do another plan each year. The other activities are the same in the three.</li>
        <li><strong>Referendums open by themselves,</strong> three a year, with or without a plan. Each class has them as an Optional or a Required activity, or only as a vote: choose it in <a href="{{ route('admin.referendum.index') }}">{{ \App\Support\AdminMap::name('referendums') }}</a>.</li>
        <li><strong>Exams are not included:</strong> open them in <a href="{{ route('admin.exam-results.index') }}">{{ \App\Support\AdminMap::name('exams') }}</a> when you want them.</li>
    </ul></details>

    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if (session('warning'))<div class="alert alert-warning">⚠ {{ session('warning') }}</div>@endif
    @if (session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
    @if ($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    @if ($tooHigh)
        <div class="alert alert-info">The automation is for Junior and Rookie. From the Intermediate on, Spending 4 is optional and what isn't spent is for savings.</div>
    @else
    @if ($schools->isNotEmpty())
    {{-- a row that opens, with what it says now; open while the school year is missing (2026-12-30) --}}
    @php
        $years = \App\Models\SchoolMonthSetting::whereIn('school_id', $schools->pluck('id'))->get()->keyBy('school_id');
        $missing = $schools->filter(fn ($school) => !optional($years->get($school->id))->start_month || !$years->get($school->id)->end_month);
        $inWords = fn ($month) => date('F', mktime(0, 0, 0, (int) $month, 1));
        $soon = $schools->count() === 1 ? \App\Services\SchoolCalendar::holidays($schools->first()->id, now(), now()->addYear())->count() : 0;
    @endphp
    <details class="zv-fold za-part" id="za-year" @if ($missing->isNotEmpty()) open @endif>
        <summary><strong>1. The school year and its holidays</strong>
            <span class="zv-fold-say">{{ $missing->isNotEmpty() ? 'choose its months' : ($schools->count() === 1 ? $inWords($years->get($schools->first()->id)->start_month) . ' to ' . $inWords($years->get($schools->first()->id)->end_month) . ' · ' . ($soon ?: 'no') . ' ' . \Illuminate\Support\Str::plural('holiday', $soon) . ' to come' : $schools->count() . ' schools') }}</span></summary>
        <div class="zv-fold-in">
            <p>For the whole school, a Grade or a class. A plan follows them: change them here and its months are shared out again.</p>
            @foreach ($schools as $school)@include('admin.partials.school-calendar')@endforeach
        </div>
    </details>
    @endif

    <div class="card mb-4">
        <div class="card-header"><strong>2. Give a grade or a class a plan</strong></div>
        <div class="card-body">
            @if ($classes->isEmpty())
                <p class="mb-0 text-muted">When there is a class of this level, give it its plan here.</p>
            @else
            <form method="POST" action="{{ route('admin.spending.automation.store') }}" class="row g-3 align-items-end" id="za-on">
                @csrf
                <div class="col-12 col-md-4">
                    <label class="form-label" for="za-cid">Grade or class</label>
                    <select class="form-select" name="cid" id="za-cid" required>
                        <option value="">Choose…</option>
                        @if ($classes->count() > 1)<option value="level">Every class of this level ({{ $classes->count() }})</option>@endif
                        <optgroup label="A whole grade">@foreach ($grades as $gradeId => $some)<option value="grade:{{ $gradeId }}">{{ $schoolName($some->first()->sid) }}{{ $some->first()->grade->name }} ({{ $some->pluck('name')->implode(', ') }})</option>@endforeach</optgroup>
                        <optgroup label="Only one class">@foreach ($classes as $class)<option value="{{ $class->id }}">{{ $class->label }} {{ $class->plan_now ? '(Plan ' . $class->plan_now . ')' : '(off)' }}</option>@endforeach</optgroup>
                    </select>
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label" for="za-first">Begins in</label>
                    <select class="form-select" name="first" id="za-first" required>@foreach ($firsts as $value => $name)<option value="{{ $value }}" @selected($value === old('first', $next->format('Y-m')))>{{ $name }}</option>@endforeach</select>
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label" for="za-course">What it does</label>
                    {{-- the page chooses it by the months the class has left (data-fits), until the admin does --}}
                    <select class="form-select" name="course" id="za-course">
                        <option value="" hidden>For each class, the one that fits its months</option>
                        @foreach ($courses as $key => $name)<option value="{{ $key }}" @selected($key === $course)>{{ $name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label" for="za-time">Time in Zedville</label>
                    <select class="form-select" name="minutes" id="za-time" required>@foreach ($visits as $amount => $times)<option value="{{ $amount }}" @selected($amount === $time)>{{ $amount }} minutes a month ({{ $times }} {{ $times === 1 ? 'visit' : 'visits' }})</option>@endforeach</select>
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label" for="za-plan">Plan of purchases and donations</label>
                    <select class="form-select" name="plan" id="za-plan" required>@foreach ($plans as $number => $months)<option value="{{ $number }}">Plan {{ $number }}</option>@endforeach</select>
                </div>
                <div class="col-12 col-md-4"><button class="btn btn-primary w-100">Turn it on</button></div>
                {{-- which months it gets, of each class chosen; this month, what it gets now and what not doing it costs too --}}
                <div class="col-12"><div class="za-begins" id="za-begins" hidden></div></div>
                <p class="col-12 small text-muted mb-0">From that month on, the plan takes the place of the Spending activity and the Monthly Donation the class has by hand, and of the months of another plan. Other activities you gave by hand stay.</p>
            </form>
            @endif
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header"><strong>3. The classes and their months</strong></div>
        <div class="card-body">
            @if ($off->isNotEmpty())
                <p class="{{ $on->isEmpty() ? 'mb-0' : '' }} text-muted">Off, their activities are given by hand: {{ $off->pluck('label')->implode(', ') }}.</p>
            @endif
            @foreach ($on as $class)
                <div class="border rounded mb-3" id="class-{{ $class->id }}">
                    <button type="button" class="btn w-100 text-start d-flex flex-wrap gap-2 align-items-center" data-bs-toggle="collapse" data-bs-target="#za-class-{{ $class->id }}" aria-expanded="{{ $open === $class->id ? 'true' : 'false' }}">
                        <strong>{{ $class->label }}</strong> <span class="badge bg-primary">Plan {{ $class->plan_now }}</span> <span class="badge bg-success">{{ $class->row_now->minutes }} min, {{ $class->row_now->visits() }} {{ $class->row_now->visits() === 1 ? 'visit' : 'visits' }}</span>
                        @if (count($own = \App\Support\AutomationCourses::names((int) $class->grade->level->sort_order)) > 1)<span class="badge bg-secondary">{{ $own[$class->row_now->course] ?? $class->row_now->course }}</span>@endif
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
                                                    <td>{{ $monthName($row->month) }}@if ($row->isHoliday())<div class="small">Holidays</div>@elseif ($row->others)<div class="small">and {{ collect($row->others)->keys()->map(fn ($code) => $about($code)[0])->implode(', ') }}</div>@endif</td><td>{{ $row->activity->title ?? '—' }}</td><td>{{ $spending4[$row->spending4] }}</td><td>{{ $row->npo->name ?? '—' }}</td><td></td>
                                                </tr>
                                            @elseif ($row->isHoliday())
                                                <tr class="za-away"><td><strong>{{ $monthName($row->month) }}</strong></td><td colspan="4"><strong>Holidays:</strong> {{ $row->breaks->implode(', ') ?: 'the class is on Autopilot' }}. Nothing is given and nobody is fined; the plan goes on in the next month.</td></tr>
                                            @else
                                                @php $field = "months[{$row->month}]"; @endphp
                                                <tr data-year="{{ $row->year }}" data-donating="{{ $row->already_donating ? 1 : 0 }}">
                                                    <td rowspan="2"><strong>{{ $monthName($row->month) }}</strong>
                                                        @if ($row->isNow())<span class="badge bg-success">now</span>@endif
                                                        @if ($row->breaks->isNotEmpty())<div class="za-breaks">{{ $row->breaks->implode(', ') }}</div>@endif
                                                        @if ($row->holiday)<div class="small"><span class="badge bg-secondary">Holidays</span> no activities this month</div>@endif</td>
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
                                                <tr class="za-also" data-field="{{ $field }}" data-visits="{{ $row->visits() }}">
                                                    <td colspan="4">
                                                        <input type="hidden" name="{{ $field }}[others][none]" value="">
                                                        @foreach (\App\Services\AutomationActivities::places($row->visits()) as $position)
                                                            <div class="za-group"><b>{{ $placeName($position, $row->visits()) }}</b><div data-position="{{ $position }}">
                                                                @if (optional($row->referendum)[0] === $position)<a class="za-chip za-ref" href="{{ route('admin.referendum.index', ['class' => $class->id]) }}" title="{{ $row->referendum[1] }}" data-min="{{ \App\Services\ReferendumActivity::MINUTES }}" data-kind="referendum">Referendum</a>@endif
                                                                @foreach (array_keys((array) $row->others, $position, true) as $code)@include('admin.spending._automation-chip', ['about' => $about($code)])@endforeach
                                                            </div></div>
                                                        @endforeach
                                                        <div class="za-add"><button type="button" class="btn btn-sm btn-outline-primary" data-za="add">+ Add an activity</button>
                                                            <span class="small text-muted ms-auto">Required, with the spending above: about <strong data-za="minutes">{{ $minutes($row->others, $row->activity_id, $row->npo_id, $row->visits()) }}</strong> minutes</span></div>
                                                    </td>
                                                </tr>
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </form>
                        <p class="small text-muted px-3 pt-3 mb-0">Click an activity to move it on ({{ $class->row_now->visits() > 1 ? 'to the next visit, and from the last one to Optional' : 'from Required to Optional or back' }}), or × to take it out. When a month has several Required missions, the student chooses one of them.</p>
                        <div class="d-flex flex-wrap gap-2 p-3">
                            @if (($grade = $grades[$class->grade_id])->count() > 1)
                                @php $rest = $grade->where('id', '!=', $class->id)->pluck('name')->implode(', '); @endphp
                                <button class="btn btn-primary" form="za-save-{{ $class->id }}" name="for" value="grade" onclick="return confirm({{ Js::from($rest . ($grade->count() > 2 ? ' get these same months too, in place of their own.' : ' gets these same months too, in place of its own.') . ' Go on?') }})">Save for all of {{ $class->grade->name }} ({{ $grade->pluck('name')->implode(', ') }})</button>
                                <button class="btn btn-outline-primary" form="za-save-{{ $class->id }}" name="for" value="class">Save only for {{ $class->short_name }}</button>
                            @else
                                <button class="btn btn-primary" form="za-save-{{ $class->id }}">Save the months</button>
                            @endif
                            @if ($classes->count() > $grade->count())
                                <form method="POST" action="{{ route('admin.spending.automation.copy', $class) }}" onsubmit="return confirm({{ Js::from('These classes get the months of ' . $class->short_name . ', as they were last saved, in place of their own: ' . $classes->where('id', '!=', $class->id)->map(fn ($one) => $schoolName($one->sid) . $one->label)->implode('; ') . '. Go on?') }})">@csrf<button class="btn btn-outline-primary">Copy to every class of this level</button></form>
                            @endif
                            <form method="POST" action="{{ route('admin.spending.automation.off', $class) }}" class="ms-auto" onsubmit="return confirm({{ Js::from($class->short_name . ' keeps what it has this month. From next month on you give its activities by hand. Go on?') }})">@csrf @method('DELETE')<button class="btn btn-outline-danger">Turn off</button></form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- to look at before turning a plan on; it opens by itself after choosing (#look) --}}
    <details class="zv-fold za-part" id="look">
        <summary><strong>4. What a class gets, month by month</strong> <span class="zv-fold-say">look at a plan before turning it on</span></summary>
        <div class="zv-fold-in">
        <div class="mb-4">
            @if (count($courses) > 1)
                <div class="za-look mb-2"><b>What it does</b>@foreach ($courses as $key => $name)<a href="{{ $look(['course' => $key]) }}" @class(['is-on' => $key === $course]) @if ($key === $course) aria-current="true" @endif>{{ $name }}</a>@endforeach</div>
            @endif
            <div class="za-look"><b>Time a month</b>@foreach ($visits as $amount => $times)<a href="{{ $look(['minutes' => $amount]) }}" @class(['is-on' => $amount === $time]) @if ($amount === $time) aria-current="true" @endif>{{ $amount }} minutes, {{ $times }} {{ $times === 1 ? 'visit' : 'visits' }}</a>@endforeach</div>
            <div class="za-look mt-2"><b>Its texts</b>@foreach (['native' => 'Native level', 'simple' => 'Simple words or hybrid'] as $key => $name)<a href="{{ $look(['texts' => $key]) }}" @class(['is-on' => $simple === ($key === 'simple')]) @if ($simple === ($key === 'simple')) aria-current="true" @endif>{{ $name }}</a>@endforeach</div>
            <p class="text-muted mt-3 mb-0">{{ \App\Support\AutomationCourses::about($order, $course) }}</p>
        </div>

    <div class="card mb-4">
        <div class="card-header"><strong>Its spending: the three plans</strong> <span class="text-muted">@if ($course === \App\Support\AutomationCourses::HALF)The last six months of the school year. With five, {{ $exam ? 'month 5 is left out' : 'it ends with month 5' }}.@else A whole school year. A class that begins later starts with month 1 of the plan, and seasonal activities move to their season.@endif</span></div>
        <div class="table-responsive">
            <table class="table mb-0 za-plans">
                <thead><tr><th style="width: 130px">Month</th>@foreach ($plans as $number => $months)<th>Plan {{ $number }}</th>@endforeach</tr></thead>
                <tbody>
                    @foreach ($plans->first() as $i => $first)
                        @if (!$first['number'])<tr class="za-away"><td>{{ \Carbon\Carbon::parse($first['month'] . '-01')->format('F') }}</td><td colspan="{{ $plans->count() }}">Holidays</td></tr>@continue @endif
                        <tr>
                            <td>{{ $first['number'] }}. {{ \Carbon\Carbon::parse($first['month'] . '-01')->format('F') }}</td>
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
            In a first year, students also set up a small purchase that repeats every month from month 6 (“A treat every month”, {{ collect(\App\Services\MonthlyPurchase::OPTIONS)->min(0) }} to {{ collect(\App\Services\MonthlyPurchase::OPTIONS)->max(0) }} Ƶ, their choice), which is not counted here.
            It is a guide: around 85–90% leaves little money in the account. The month's charity is marked in the bank, and students choose the one they want; whoever already donates is invited to switch.
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header"><strong>The other activities of each month</strong> <span class="text-muted">The same in the three plans. With a dashed line, the month’s spending.</span></div>
        <div class="table-responsive">
            <table class="table mb-0 za-plans">
                <thead><tr><th style="width: 130px">Month</th>@foreach (\App\Services\AutomationActivities::places($visits[$time]) as $place)<th>{{ $placeName($place, $visits[$time]) }}@if ($visits[$time] > 1 && $place !== 'optional')<div class="small fw-normal text-muted">Required</div>@endif</th>@endforeach<th style="width: 180px">All Required<div class="small fw-normal text-muted">with the spending</div></th></tr></thead>
                <tbody>
                    @php $donating = false; @endphp
                    @foreach ($plans->first() as $month)
                        @if (!$month['number'])<tr class="za-away"><td>{{ \Carbon\Carbon::parse($month['month'] . '-01')->format('F') }}</td><td colspan="{{ $visits[$time] + 2 }}">Holidays</td></tr>@continue @endif
                        @php [$setsUp, $donating] = [$month['npo'] && !$donating, $donating || $month['npo']]; @endphp
                        <tr>
                            <td>{{ $month['number'] }}. {{ \Carbon\Carbon::parse($month['month'] . '-01')->format('F') }}</td>
                            @foreach (\App\Services\AutomationActivities::places($visits[$time]) as $position)
                                @php $asks = $position === 'optional' && $month['asks']; @endphp
                                <td>
                                    {{-- the spending is done in the first visit --}}
                                    @if ($position === 'required' && $month['activity'])<span class="za-chip za-spend">Spending activity</span>@endif @if ($position === 'required' && $month['npo'])<span class="za-chip za-spend">Monthly Donation</span>@endif
                                    @if ($asks)<span class="za-chip za-ref">Referendum</span>@endif @forelse (array_keys($month['others'], $position, true) as $code)@include('admin.spending._automation-chip', ['about' => $about($code), 'field' => null])@empty @unless ($asks || $position === 'required' && ($month['activity'] || $month['npo']))<span class="text-muted">—</span>@endunless @endforelse</td>
                            @endforeach
                            <td><span class="text-nowrap">about {{ $minutes($month['others'], $month['activity'], $setsUp, $visits[$time]) }} min</span> @if ($month['number'] === $exam)<div class="small text-muted">and the final exam, about {{ \App\Services\AutomationActivities::EXAM }}</div>@endif @if ($month['number'] === 1 && \App\Support\AutomationCourses::isNew($course))<div class="small text-muted">and opening the account, about {{ \App\Services\AutomationActivities::OPENING }}</div>@endif</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-body small text-muted za-foot">
            @foreach ($kinds as $kind => $name)<span class="za-chip za-{{ $kind }}">{{ $name }}</span>@endforeach <span class="za-chip za-ref">Referendum: opens by itself, with or without a plan</span>
            <div>The minutes count each visit's routine and, when there are several Required missions, only one: the student chooses. A new student also needs about {{ \App\Services\AutomationActivities::OPENING }} minutes, once, to open the account and answer the survey. What a class with more time has as Required, one with less time has as Optional.</div>
        </div>
    </div>

        </div>
    </details>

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
    // the months the plan would have in the class chosen, and the course that fits them - until the admin chooses another one
    (function (first, box, cid, course) {
        if (!first) return;
        const classes = @js($classes->mapWithKeys(fn ($class) => [$class->id => ['name' => $class->short_name, 'grade' => 'grade:' . $class->grade_id, 'begins' => $class->begins]]));
        let chosen = false;
        const show = function () {
            const some = cid.value === 'level' ? Object.values(classes) : (classes[cid.value] ? [classes[cid.value]] : Object.values(classes).filter(one => one.grade === cid.value));
            const lines = new Map();
            some.forEach(one => lines.set(one.begins[first.value].text, (lines.get(one.begins[first.value].text) || []).concat(one.name)));
            box.replaceChildren(...Array.from(lines, function ([text, names]) {
                const line = document.createElement('p');
                if (lines.size > 1) line.append(Object.assign(document.createElement('strong'), { textContent: names.join(', ') + ': ' }));
                line.append(text);
                return line;
            }));
            box.hidden = !some.length;
            box.classList.toggle('is-now', some.some(one => one.begins[first.value].now));
            const fits = new Set(some.map(one => one.begins[first.value].course));
            course.options[0].hidden = fits.size < 2;
            if (fits.size && (!chosen || (course.value === '' && fits.size < 2))) course.value = fits.size === 1 ? Array.from(fits)[0] : '';
        };
        course.addEventListener('change', () => { chosen = true; });
        [first, cid].forEach(select => select.addEventListener('change', show));
        show();
    })(document.getElementById('za-first'), document.getElementById('za-begins'), document.getElementById('za-cid'), document.getElementById('za-course'));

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
                row.querySelector('[data-za="note"]').textContent = share > 1 ? 'More than the salary' : (three ? 'The three together: they leave little time for the rest' : '');
            });
            table.querySelectorAll('.za-also').forEach(function (also) {
                const row = also.previousElementSibling;
                // each visit's: its routine, the spending in the first one, and one of its missions
                const visits = Array.from(also.querySelectorAll('[data-position^="required"]')).map(function (place, i) {
                    const chips = Array.from(place.querySelectorAll('.za-chip'));
                    const mission = chips.filter(c => c.dataset.kind === 'mission').map(c => Number(c.dataset.min));
                    return (i ? @json(\App\Services\AutomationActivities::AGAIN) : @json(\App\Services\AutomationActivities::ROUTINE)
                            + (row.querySelector('[data-za="activity"]').value ? @json(\App\Services\AutomationActivities::SPENDING) : 0) + (also.dataset.setsUp ? @json(\App\Services\AutomationActivities::DONATION) : 0))
                        + chips.filter(c => c.dataset.kind !== 'mission').reduce((sum, c) => sum + Number(c.dataset.min), 0) + Math.max(0, ...mission);
                });
                also.querySelector('[data-za="minutes"]').textContent = (visits.length > 1 ? visits.join(' + ') + ' = ' : '') + visits.reduce((sum, one) => sum + one, 0);
            });
        };
        table.addEventListener('change', refresh);
        refresh();

        // the month's other activities: move, take out, add
        const places = (also) => Array.from(also.querySelectorAll('[data-position]')).map(place => place.dataset.position);
        const nextTo = (also, position) => { const all = places(also); return all[(all.indexOf(position) + 1) % all.length]; };
        const nameOf = (also, position) => position === 'optional' ? 'Optional' : (Number(also.dataset.visits) > 1 ? 'visit ' + (Number(position.slice(9)) || 1) : 'Required');
        const place = function (chip, position) {
            const also = chip.closest('.za-also');
            chip.querySelector('input').value = position;
            chip.querySelector('.za-move').title = 'Move to ' + nameOf(also, nextTo(also, position));
        };
        table.querySelectorAll('.za-also .za-chip input').forEach(input => place(input.closest('.za-chip'), input.value));
        table.addEventListener('click', function (e) {
            const also = e.target.closest('.za-also');
            if (!also) return;
            const chip = e.target.closest('.za-chip');
            if (chip && e.target.closest('.za-x')) {
                chip.remove();
            } else if (chip && e.target.closest('.za-move')) {
                const to = nextTo(also, chip.parentElement.dataset.position);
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
