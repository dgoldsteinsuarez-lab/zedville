@extends('layouts.admin')

@section('title', $form->name . ' — School form')

@section('content')
{{-- One school's form: its answers, and the school created from them once checked (App\Services\SchoolSetup). --}}
@php
    $languages = config('zedville.languages');
    $month = fn ($n) => \Carbon\Carbon::create(2000, (int) $n, 1)->format('F');
    $rows = old('classes', $draft['classes'] ?? []);
    $school = old('school', $draft['school'] ?? []);
    // from this month on, also when it is ending
    $firsts = collect(range(0, 15))->map(fn ($i) => now()->startOfMonth()->addMonths($i));
    $asked = collect($form->classes())->keyBy('name');
@endphp
<style>
    .zsf { max-width: 1180px; } .zsf h4 { font-size: 19px; margin: 0; } .zsf .card-header { padding: 14px 18px; }
    .zsf-class { padding: 14px 16px 16px; border: 1px solid #DCE5E1; border-radius: 14px; background: #FCFDFC; margin-bottom: 14px; }
    .zsf-class .form-label, .zsf-school .form-label { font-size: 13px; font-weight: 700; margin-bottom: 3px; }
    .zsf-ask { margin: 0 0 10px; padding: 8px 12px; border-radius: 10px; background: #FFF3DC; color: #6B3D00; font-size: 14px; }
    .zsf-codes td, .zsf-codes th { padding: 8px 12px; } .zsf-code { font: 700 17px/1 ui-monospace, Consolas, monospace; letter-spacing: .06em; }
    .zsf-todo { margin: 0; padding-left: 20px; } .zsf-todo li { margin: 0 0 8px; line-height: 1.5; }
</style>
<div class="container-fluid zsf">
    <a href="{{ route('admin.school-forms.index') }}" class="d-inline-block mb-2">&larr; School forms</a>
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
        <h2 class="mb-0">{{ $form->name }}</h2>
        <div class="d-flex flex-wrap gap-2">
            @if ($form->isOpen())<button type="button" class="btn btn-sm btn-outline-primary" data-copy="{{ $form->message() }}">Copy the message</button>
                <a href="{{ $form->link() }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary">Open the form</a>@endif
            @if ($state !== 'ready')
                <form method="POST" action="{{ route('admin.school-forms.toggle', $form) }}">@csrf @method('PUT')<button class="btn btn-sm btn-outline-secondary">{{ $form->closed_at ? 'Open the link again' : 'Close the link' }}</button></form>
            @endif
            <form method="POST" action="{{ route('admin.school-forms.destroy', $form) }}" onsubmit="return confirm('Delete this form and its answers?{{ $form->school_id ? ' The school stays.' : '' }}')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form>
        </div>
    </div>

    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if ($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach (array_unique($errors->all()) as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

    @if (session('passwords'))
        <div class="card mb-4" style="border: 2px solid #B45309">
            <div class="card-body">
                <h4 class="mb-2">Temporary passwords of the tutors: copy them now, they are shown only once</h4>
                <table class="table table-sm mb-2" style="max-width: 760px"><thead><tr><th>Tutor</th><th>E-mail</th><th>Password</th></tr></thead>
                    <tbody>@foreach (session('passwords') as $tutor)<tr><td>{{ $tutor['name'] }}</td><td>{{ $tutor['email'] }}</td><td><code>{{ $tutor['password'] }}</code></td></tr>@endforeach</tbody></table>
                <p class="text-muted small mb-0">Each tutor chooses a new one the first time they log in.</p>
            </div>
        </div>
    @endif

    @if ($state === 'ready')
        <div class="card mb-4">
            <div class="card-header"><h4>{{ optional($form->school)->school_name ?? 'The school was deleted' }}</h4></div>
            <div class="card-body">
                <p class="mb-2">Send each class its link. The students make their own accounts there, with their address at <strong>{{ '@' . optional($form->school)->school_domain }}</strong>:</p>
                <div class="table-responsive"><table class="table zsf-codes"><thead><tr><th>Class</th><th>Link</th><th>Code</th><th>Grade and level</th><th>Language</th><th>Tutor</th></tr></thead><tbody>
                    @foreach ($classes as $class)
                        <tr><td><strong>{{ $class->name }}</strong></td><td>@include('admin.partials.join-link', ['class' => $class])</td><td class="text-nowrap">@include('admin.partials.class-code', ['class' => $class])</td><td>{{ $class->grade?->name }} · {{ $class->grade?->level?->name }}</td>
                            <td>@include('tutor.partials.class-language', ['class' => $class])</td><td>{{ $class->tutors->pluck('name')->implode(', ') ?: '—' }}</td></tr>
                    @endforeach
                </tbody></table></div>
                @if ($toDo)<h5 class="mt-3">What is left to do</h5><ul class="zsf-todo">@foreach ($toDo as $thing)<li>{{ $thing }}</li>@endforeach</ul>@endif
            </div>
        </div>
    @elseif ($state === 'waiting')
        <div class="alert alert-info">The school hasn't answered yet.</div>
        <pre class="p-3 border rounded bg-white" style="white-space: pre-wrap; font: inherit">{{ $form->message() }}</pre>
    @endif

    @if ($contract)
        <div class="alert {{ $contract->isSigned() ? 'alert-success' : 'alert-warning' }} d-flex flex-wrap align-items-center gap-2">
            <span class="me-auto">@if ($contract->isSigned())<strong>The contract about the students' data is signed</strong>, by {{ $contract->signer_name }} ({{ $contract->signer_position }}) on {{ $contract->accepted_at->format('j F Y') }}.@else<strong>The contract about the students' data isn't signed yet.</strong> {{ $contract->canBeSigned() ? 'The school sees its link after sending the form.' : 'First write your details in Privacy and contracts: they are in it.' }}@endif</span>
            <a href="{{ $contract->link() }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary">Open it</a>
            @unless ($contract->isSigned())<a href="{{ route('admin.privacy') }}" class="btn btn-sm btn-outline-secondary">Privacy and contracts</a>@endunless
        </div>
    @endif

    @if ($form->sent_at)
        <div class="card mb-4">
            <div class="card-header"><h4>The answers <span class="text-muted fs-6">(sent on {{ $form->sent_at->format('j F Y, H:i') }})</span></h4></div>
            <div class="card-body">@include('school-form._answers', ['form' => $form])</div>
        </div>
    @endif

    @if ($state === 'answered')
        <form method="POST" action="{{ route('admin.school-forms.create', $form) }}" class="card mb-4" id="create">
            @csrf
            <div class="card-header"><h4>Create the school</h4></div>
            <div class="card-body">
                <p class="text-muted" style="max-width: 84ch">This is what the answers say. Change what you need: the button creates the school{{ empty($form->answers['school']['holidays']) ? '' : ' with its holidays' }}, its grades and classes with their language, the automation of the Junior and Rookie classes, and the tutors' accounts.</p>
                <div class="row g-3 mb-4 zsf-school">
                    <div class="col-md-5"><label class="form-label" for="sc-name">School</label><input id="sc-name" name="school[name]" class="form-control" required value="{{ $school['name'] ?? '' }}"></div>
                    <div class="col-md-2"><label class="form-label" for="sc-code">Code</label><input id="sc-code" name="school[code]" class="form-control" required value="{{ $school['code'] ?? '' }}"></div>
                    <div class="col-md-5"><label class="form-label" for="sc-domain">Students' addresses end in @</label><input id="sc-domain" name="school[domain]" class="form-control" required value="{{ $school['domain'] ?? '' }}">
                        @if (!empty($form->answers['school']['no_domain']))<div class="form-text">The students have no school address: Zedville makes one up. It is only for logging in.</div>@endif</div>
                    <div class="col-md-4"><label class="form-label" for="sc-place">City, country</label><input id="sc-place" name="school[country_region]" class="form-control" value="{{ $school['country_region'] ?? '' }}"></div>
                    <div class="col-md-4"><label class="form-label" for="sc-zone">Time zone</label><input id="sc-zone" name="school[timezone]" class="form-control" required value="{{ $school['timezone'] ?? '' }}"></div>
                    <div class="col-md-8"><label class="form-label" for="sc-mood">How the students feel</label><select id="sc-mood" name="school[mood]" class="form-select">@foreach (\App\Models\SchoolDomain::MOOD as $value => $label)<option value="{{ $value }}" @selected(($school['mood'] ?? 'class') === $value)>{{ $label }}</option>@endforeach</select>
                        @if (($form->answers['school']['mood'] ?? '') === 'tutor')<div class="form-text">The school wants the tutors to see each answer. Choose it when it has the families' written consent, here or later in School Domain.</div>@else<div class="form-text">{{ \App\Models\SchoolDomain::MOOD_HELP }}</div>@endif</div>
                    <div class="col-md-4"><label class="form-label" for="sc-investments">Investments</label><select id="sc-investments" name="school[investments]" class="form-select"><option value="1" @selected($school['investments'] ?? true)>On, from the Intermediate</option><option value="0" @selected(!($school['investments'] ?? true))>Off</option></select><div class="form-text">{{ \App\Models\SchoolDomain::INVESTMENTS_HELP }}</div></div>
                    @foreach (['start_month' => 'School year starts in', 'end_month' => 'and ends in'] as $key => $label)
                        <div class="col-md-2"><label class="form-label" for="sc-{{ $key }}">{{ $label }}</label><select id="sc-{{ $key }}" name="school[{{ $key }}]" class="form-select">@foreach (range(1, 12) as $n)<option value="{{ $n }}" @selected((int) ($school[$key] ?? 0) === $n)>{{ $month($n) }}</option>@endforeach</select></div>
                    @endforeach
                </div>

                @foreach ($rows as $i => $row)
                    @php $named = fn (string $key) => "classes[$i][$key]"; $on = fn (string $key, $value) => (string) ($row[$key] ?? '') === (string) $value; $was = $asked->get($row['name'] ?? '') ?? []; @endphp
                    <div class="zsf-class" data-class>
                        @if (($was['level'] ?? '') === 'advise')<p class="zsf-ask">The school isn't sure of the level and asks for advice: choose one.</p>@endif
                        @if (($was['minutes'] ?? 0) && !isset(\App\Support\AutomationCourses::VISITS[$was['minutes']]))<p class="zsf-ask">The school has {{ $was['minutes'] }} minutes a month. The automation fills 30, 45 or 60.</p>@endif
                        @if (\App\Models\SchoolForm::shortOfTime($was))<p class="zsf-ask">Only one Rookie year with {{ $was['minutes'] }} minutes a month: ask the school for at least {{ \App\Models\SchoolForm::PISA_MINUTES }}, or some of PISA's topics are left out. The form recommended it too.</p>@endif
                        <div class="row g-2">
                            <div class="col-md-2"><label class="form-label">Class</label><input name="{{ $named('name') }}" class="form-control form-control-sm" required value="{{ $row['name'] ?? '' }}"></div>
                            <div class="col-md-3"><label class="form-label">Grade</label><input name="{{ $named('grade') }}" class="form-control form-control-sm" required value="{{ $row['grade'] ?? '' }}"></div>
                            <div class="col-md-2"><label class="form-label">Level</label><select name="{{ $named('level') }}" class="form-select form-select-sm" required data-level><option value="">Choose</option>@foreach ($levels as $order => $level)<option value="{{ $order }}" @selected($on('level', $order))>{{ $level }}</option>@endforeach</select></div>
                            <div class="col-md-2"><label class="form-label">Starts in</label><select name="{{ $named('first') }}" class="form-select form-select-sm">@foreach ($firsts as $first)<option value="{{ $first->format('Y-m') }}" @selected($on('first', $first->format('Y-m')))>{{ $first->format('F Y') }}{{ $first->isCurrentMonth() ? ' (now)' : '' }}</option>@endforeach</select></div>
                            <div class="col-md-3" data-automation><label class="form-label">Automation</label><select name="{{ $named('minutes') }}" class="form-select form-select-sm"><option value="0">Off</option>@foreach (\App\Support\AutomationCourses::VISITS as $minutes => $visits)<option value="{{ $minutes }}" @selected($on('minutes', $minutes))>{{ $minutes }} minutes a month ({{ $visits }} {{ \Illuminate\Support\Str::plural('visit', $visits) }})</option>@endforeach</select></div>
                            <div class="col-md-3" data-automation><label class="form-label">What it does</label><select name="{{ $named('course') }}" class="form-select form-select-sm" data-course>@foreach ($courses as $order => $names)@foreach ($names as $course => $label)<option value="{{ $course }}" data-order="{{ $order }}" @selected($on('course', $course) && $on('level', $order))>{{ $label }}</option>@endforeach @endforeach</select></div>
                            <div class="col-md-2" data-automation><label class="form-label">Plan</label><select name="{{ $named('plan') }}" class="form-select form-select-sm">@foreach (array_keys(\App\Services\SpendingAutomation::PLANS) as $plan)<option value="{{ $plan }}" @selected($on('plan', $plan))>Plan {{ $plan }}</option>@endforeach</select></div>
                            <div class="col-md-2"><label class="form-label">Language</label><select name="{{ $named('language') }}" class="form-select form-select-sm">@foreach ($languages as $code => $language)<option value="{{ $code }}" @selected($on('language', $code))>{{ $language }}</option>@endforeach</select></div>
                            <div class="col-md-2"><label class="form-label">Its level</label><select name="{{ $named('language_level') }}" class="form-select form-select-sm">@foreach (\App\Support\StudentLanguage::LEVELS as $value => $label)<option value="{{ $value }}" @selected($on('language_level', $value))>{{ $label }}</option>@endforeach</select></div>
                            <div class="col-md-3"><label class="form-label">Can students change it?</label><select name="{{ $named('mode') }}" class="form-select form-select-sm"><option value="free" @selected($on('mode', 'free'))>Yes, students can switch</option><option value="locked" @selected($on('mode', 'locked'))>No, only this language</option></select></div>
                            <div class="col-md-4"><label class="form-label">Tutor</label><input name="{{ $named('tutor_name') }}" class="form-control form-control-sm" value="{{ $row['tutor_name'] ?? '' }}" placeholder="Name"></div>
                            <div class="col-md-5"><label class="form-label">Tutor's e-mail</label><input name="{{ $named('tutor_email') }}" type="email" class="form-control form-control-sm" value="{{ $row['tutor_email'] ?? '' }}" placeholder="With one, the account is created"></div>
                        </div>
                    </div>
                @endforeach
                <button type="submit" class="btn btn-primary">Create the school</button>
            </div>
        </form>
    @endif
</div>
@include('admin.partials.copy-buttons')
@push('scripts')
<script>
    // the automation is for the Junior and the Rookie, each with its own courses
    document.querySelectorAll('[data-class]').forEach(function (card) {
        const level = card.querySelector('[data-level]'), course = card.querySelector('[data-course]');
        const show = function () {
            const order = Number(level.value), was = course.value;
            card.querySelectorAll('[data-automation]').forEach(part => { part.hidden = !(order === 1 || order === 2); });
            const own = Array.from(course.options).filter(option => { option.hidden = option.disabled = Number(option.dataset.order) !== order; return !option.hidden; });
            if (own.length && !own.includes(course.selectedOptions[0])) (own.find(option => option.value === was) || own[0]).selected = true;
        };
        level.addEventListener('change', show);
        show();
    });
</script>
@endpush
@endsection
