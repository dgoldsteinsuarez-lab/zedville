@extends('layouts.admin')

@section('title', 'Register students')

{{-- How the students get their accounts (Daniel, 2026-12-29: «hacerlo más sencillo para alguien que use el Admin sin conocerlo»):
     the class, one of the three ways, and the message ready to send. $school, $classes, $class, $messages (way or 'school' =>
     language => subject and body), $students, $counts, $makes: whether they may make the accounts themselves. --}}
@section('content')
@php
    $languages = config('zedville.languages');
    $open = $errors->has('students') || session('made') ? 'made' : 'link';
@endphp
<style>
    .zrg { max-width: 1080px; } .zrg h1 { font-size: 26px; margin: 0 0 4px; } .zrg-lead { max-width: 74ch; margin: 0 0 20px; font-size: 16px; line-height: 1.45; color: #46554F; }
    .zrg-step { margin-bottom: 18px; padding: 18px 22px 20px; border: 1px solid #DCE5E1; border-radius: 16px; background: #fff; } .zrg-step > h2 { display: flex; align-items: center; gap: 11px; margin: 0 0 13px; font-size: 19px; font-weight: 700; }
    .zrg-step > h2 i { display: grid; place-items: center; flex: none; width: 30px; height: 30px; border-radius: 99px; background: #00805F; color: #fff; font: 700 15px/1 inherit; font-style: normal; }
    .zrg-line { display: flex; flex-wrap: wrap; align-items: center; gap: 10px 22px; padding: 14px 22px; } .zrg-line > h2 { margin: 0; }
    .zrg-ways { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; } .zrg-way { display: flex; flex-direction: column; gap: 5px; padding: 15px 17px; border: 2px solid #DCE5E1; border-radius: 14px; background: #fff; text-align: left; font-size: 15px; line-height: 1.45; color: #33443D; }
    .zrg-way b { font-size: 17px; color: #0F2A22; } .zrg-way small { margin-top: auto; padding-top: 5px; font-size: 14px; color: #5A6A63; } .zrg-way:hover { border-color: #8CCBB7; } .zrg-way[aria-pressed="true"] { border-color: #00805F; background: #F0FAF6; } .zrg-tag { align-self: flex-start; padding: 2px 10px; border-radius: 99px; background: #DDF6EC; font-size: 13px; font-weight: 700; color: #016950; }
    .zrg-bar { display: flex; flex-wrap: wrap; align-items: center; gap: 8px 18px; margin-bottom: 12px; font-size: 15px; } .zrg-bar label { margin: 0; font-weight: 700; } .zrg-bar select { width: auto; max-width: 100%; } .zrg-bar form, .zrg-line form { min-width: 0; max-width: 100%; } .zrg-table { overflow-x: auto; } .zrg-subject { margin: 0 0 8px; font-size: 15px; } .zrg textarea { font-size: 15px; line-height: 1.5; }
    .zrg-do { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 12px; } .zrg-note { margin: 12px 0 0; font-size: 15px; color: #46554F; } .zrg table { font-size: 15px; } .zrg code { font-size: 16px; color: #0F2A22; }
    @media (max-width: 820px) { .zrg-ways { grid-template-columns: 1fr; } .zrg-step { padding: 16px; } }
</style>
<div class="container-fluid zrg">
    <h1>Register students</h1>
    <p class="zrg-lead">The students make their own accounts: all you do is send their class a link. Choose the class and copy the message.</p>

    @if (!$school)
        <div class="zrg-step">
            <h2><i>1</i> Which school?</h2>
            <form method="GET" class="zrg-bar mb-0">
                <select name="school" class="form-select" aria-label="School" required><option value="">Choose the school</option>@foreach ($schools as $one)<option value="{{ $one->id }}">{{ $one->school_name }}</option>@endforeach</select>
                <button class="btn btn-primary">Next</button>
            </form>
        </div>
    @elseif ($classes->isEmpty())
        <div class="zrg-step"><h2>{{ $makes ? 'First, the school needs a class' : 'You have no class yet' }}</h2>
            @if ($makes)<p class="mb-3">Each class has its own link. Make the grade, and its classes inside it.</p><a href="{{ url('admin/grades') }}" class="btn btn-primary">Make a class</a>@else<p class="mb-0">Ask your School Admin to put you in one.</p>@endif</div>
    @else
        <div class="zrg-step zrg-line">
            <h2><i>1</i> Which class?</h2>
            <form method="GET" class="zrg-bar mb-0">
                <select name="class" class="form-select" aria-label="Class" onchange="this.form.submit()">
                    @unless ($class)<option value="">Choose the class</option>@endunless
                    @foreach ($classes as $one)<option value="{{ $one->id }}" @selected($class && $one->id === $class->id)>{{ $one->name }}{{ $one->grade ? ' · ' . $one->grade->name . ($one->grade->level ? ' (' . $one->grade->level->name . ')' : '') : '' }} · {{ $counts[$one->id] ?? 0 }} {{ ($counts[$one->id] ?? 0) == 1 ? 'student' : 'students' }}</option>@endforeach
                </select>
                <noscript><button class="btn btn-primary">Next</button></noscript>
            </form>
        </div>
    @endif

    @if ($class)
        <div class="zrg-step">
            <h2><i>2</i> How will they register?</h2>
            <div class="zrg-ways">
                <button type="button" class="zrg-way" data-way="link" aria-pressed="false"><span class="zrg-tag">The easiest</span><b>Send them a link</b>The students open it and make their own accounts. The code of the class is already in it.<small>You: one message for the whole class.</small></button>
                <button type="button" class="zrg-way" data-way="code" aria-pressed="false"><b>Show the code in class</b>Everybody opens Zedville and writes the class code from the board.<small>You: open a page on the board.</small></button>
                @if ($makes)<button type="button" class="zrg-way" data-way="made" aria-pressed="false"><b>Make the accounts yourself</b>You paste a list of names and e-mails, and give each student a password.<small>You: a list, and one message for each student.</small></button>@endif
            </div>
        </div>

        <div class="zrg-step" data-for="link code">
            <h2><i>3</i> <span data-for="link">Send this message</span><span data-for="code">Put the code on the board</span></h2>
            <div data-for="code">
                <p class="mb-2">Code of class {{ $class->name }}: @include('admin.partials.class-code')</p>
                <p class="mb-3"><a href="{{ route('admin.registration.sheet', $class->id) }}" target="_blank" rel="noopener" class="btn btn-primary">Open the page for the board</a></p>
                <p class="mb-2">Or send it in a message:</p>
            </div>
            <div class="zrg-bar">
                @if ($makes)<span data-for="link"><label for="zrg-to">For</label> <select id="zrg-to" class="form-select d-inline-block ms-1"><option value="students">the students of {{ $class->name }}</option><option value="school">the school: all its classes ({{ $classes->count() }})</option></select></span>@endif
                <span><label for="zrg-language">Language</label> <select id="zrg-language" class="form-select d-inline-block ms-1">@foreach ($languages as $code => $language)<option value="{{ $code }}" @selected($code === ($class->default_language ?: 'en'))>{{ $language }}</option>@endforeach</select></span>
            </div>
            <p class="zrg-subject"><strong>Subject:</strong> <span data-subject></span></p>
            <textarea class="form-control" rows="14" data-body aria-label="Message"></textarea>
            <div class="zrg-do"><button type="button" class="btn btn-primary" data-copy="" data-message>Copy the message</button><a class="btn btn-outline-primary" data-mail>Open it in my e-mail</a><span data-for="link" data-one-class>@include('admin.partials.join-link', ['text' => 'Copy only the link'])</span></div>
            <p class="zrg-note">{{ str_ends_with($school->school_domain, '.zedville.com') ? "This school has no addresses of its own: each student makes one up that ends in" : "Each student needs their school e-mail. It has to end in" }} <strong>{{ '@' . $school->school_domain }}</strong>.</p>
        </div>

        @if ($makes)
        <div class="zrg-step" data-for="made">
            <h2><i>3</i> {{ session('made') ? 'Give each student their message' : 'Paste the list' }}</h2>
            @if (session('made'))
                <div class="alert alert-warning">The passwords are shown <strong>only now</strong>. Copy the messages, or print this page, before you leave it.</div>
                <div class="zrg-table"><table class="table align-middle"><thead><tr><th>Name</th><th>E-mail</th><th>Password</th><th></th></tr></thead><tbody>
                    @foreach (session('made') as $one)<tr><td>{{ $one['name'] }}</td><td>{{ $one['email'] }}</td><td><code>{{ $one['password'] }}</code></td><td class="text-end"><button type="button" class="btn btn-sm btn-outline-primary" data-copy="{{ \App\Services\StudentRegistration::forOne($class, $one['email'], $one['password'], $class->default_language ?: 'en') }}">Copy the message</button></td></tr>@endforeach
                </tbody></table></div>
                <p class="zrg-note mb-0">With the message, each student opens the link, chooses a nickname and changes the password.</p>
            @else
                @if ($errors->has('students'))<div class="alert alert-danger"><strong>No account has been made yet.</strong><ul class="mb-0">@foreach ($errors->get('students') as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
                <form method="POST" action="{{ route('admin.registration.store', $class->id) }}">@csrf
                    <label for="zrg-list" class="mb-2">One student on each line: the name, without the family name, and the e-mail. You can paste two columns of a spreadsheet.</label>
                    <textarea id="zrg-list" name="students" class="form-control" rows="7" required placeholder="{{ 'Ana, ana@' . $school->school_domain }}&#10;{{ 'Ben, ben@' . $school->school_domain }}">{{ old('students') }}</textarea>
                    <div class="zrg-do"><button class="btn btn-primary">Make the accounts</button></div>
                </form>
                <p class="zrg-note">Zedville makes the passwords and shows them once, each with its message to send.</p>
            @endif
        </div>
        @endif

        <div class="zrg-step">
            <h2>Already in {{ $class->name }}: {{ $students->count() }}</h2>
            @if ($students->isEmpty())
                <p class="mb-0">Nobody yet. The names appear here as the students register.</p>
            @else
                <div class="zrg-table"><table class="table align-middle mb-0"><thead><tr><th>Name</th><th>E-mail</th><th>State</th></tr></thead><tbody>
                    @foreach ($students as $student)<tr><td>{{ $student->name }}@if ($student->nickname) <span class="text-muted">({{ $student->nickname }})</span>@endif</td><td>{{ $student->email }}</td>
                        <td>@if ($student->loginTime)Ready @elseif (!$student->nickname)Has to finish the account, with the password you gave @else Registered, but hasn't logged in yet @endif</td></tr>@endforeach
                </tbody></table></div>
            @endif
        </div>
    @endif
</div>
@endsection

@if ($class)
@push('scripts')
<script>
    (function () {
        const page = document.querySelector('.zrg'), messages = @js($messages), to = document.getElementById('zrg-to'), language = document.getElementById('zrg-language');
        const subject = page.querySelector('[data-subject]'), body = page.querySelector('[data-body]'), copy = page.querySelector('[data-message]'), mail = page.querySelector('[data-mail]');
        let way = @js($open);
        const ready = () => { copy.dataset.copy = body.value; mail.href = 'mailto:?subject=' + encodeURIComponent(subject.textContent) + '&body=' + encodeURIComponent(body.value.replace(/\n/g, '\r\n')); };
        const write = () => {
            const message = messages[way === 'link' && to?.value === 'school' ? 'school' : (way === 'code' ? 'code' : 'link')][language.value];
            subject.textContent = message.subject; body.value = message.body; ready();
            body.style.height = 'auto'; body.style.height = body.scrollHeight + 4 + 'px'; // the whole message, without a scroll bar
            page.querySelector('[data-one-class]').hidden = way !== 'link' || to?.value === 'school';
        };
        const show = () => {
            page.querySelectorAll('[data-way]').forEach((one) => one.setAttribute('aria-pressed', one.dataset.way === way));
            page.querySelectorAll('[data-for]').forEach((part) => { part.hidden = !part.dataset.for.split(' ').includes(way); });
            write();
        };
        page.addEventListener('click', (e) => { const chosen = e.target.closest('[data-way]'); if (chosen) { way = chosen.dataset.way; show(); } });
        to?.addEventListener('change', write); language.addEventListener('change', write); body.addEventListener('input', ready);
        show();
    })();
</script>
@endpush
@endif
