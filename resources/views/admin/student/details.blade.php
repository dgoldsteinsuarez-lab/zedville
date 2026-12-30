@extends('layouts.admin')

@section('title', $student->name)

{{-- The account of one student, for the Super Admin and the School Admin: who they are, their money and their privacy, each in
     a tab with its name in the address (#bank, #privacy). What the student has done is on the tutor's page of the student. --}}
@section('content')
@php
    $short = $student->nickname ?: $student->name;
    $class = $student->gradeRelation;
    $visit = $student->loginTime ? \Carbon\Carbon::parse($student->loginTime) : null;
    $super = auth()->user()->isSuperAdmin();
    $facts = [
        'Citizen ID' => $student->citizenId,
        'E-mail' => $student->email,
        'Nickname' => $student->nickname,
        'Class' => $class ? \App\Support\ClassLabel::make($class->grade->name ?? null, $class->name) : 'No class yet',
        'School' => optional($student->schoolRelation)->school_name,
        'House in the city' => $student->address,
        'Mascot' => optional($student->mascotRelation)->name,
        'Last visit' => $visit ? $visit->format('j M Y, H:i') : 'Never',
    ];
@endphp
<style>
    .zv-facts { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 280px), 1fr)); gap: 18px 28px; margin: 0; } .zv-facts dt { font-size: 14px; font-weight: 400; line-height: 1.4; color: #5B6A64; }
    .zv-facts dd { margin: 2px 0 0; font-size: 16px; line-height: 1.4; color: #0F2A22; overflow-wrap: anywhere; }
</style>
<div class="container-fluid">
    <div class="zv-head">
        <div class="d-flex align-items-center gap-3">
            <img src="{{ asset('asset/front/images/' . ($student->avatarRelation->name ?? 'default-avatar.png')) }}" alt="" width="54" height="54" style="border-radius: 50%; object-fit: cover">
            <div>
                <h1 class="zv-title">{{ $student->name }}</h1>
                <p class="zv-what">{{ $facts['Class'] }} · last visit: {{ $visit ? $visit->format('j M Y') : 'never' }}</p>
            </div>
        </div>
        <div class="zv-head-do">
            <a href="{{ url('admin/my-students/' . $student->id) }}" class="btn btn-primary" title="Activities, badges, PISA practice and mood">What this student has done</a>
            @if (\App\Http\Controllers\Admin\ImpersonateController::may(auth()->user(), $student))
                <form method="POST" action="{{ route('admin.impersonate.start', $student) }}">@csrf
                    <button type="submit" class="btn btn-outline-primary" title="Every page as {{ $short }} sees it. Nothing you do there is saved.">See Zedville as this student</button></form>
            @endif
        </div>
    </div>

    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if (session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
    @if ($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

    <ul class="nav nav-tabs mb-3" role="tablist">
        <li class="nav-item" role="presentation"><button class="nav-link active" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button" role="tab" aria-controls="profile" aria-selected="true">Account</button></li>
        <li class="nav-item" role="presentation"><button class="nav-link" id="bank-tab" data-bs-toggle="tab" data-bs-target="#bank" type="button" role="tab" aria-controls="bank" aria-selected="false">Bank</button></li>
        <li class="nav-item" role="presentation"><button class="nav-link" id="privacy-tab" data-bs-toggle="tab" data-bs-target="#privacy" type="button" role="tab" aria-controls="privacy" aria-selected="false">Privacy</button></li>
    </ul>

    <div class="tab-content">
        <div class="tab-pane show active" id="profile" role="tabpanel" aria-labelledby="profile-tab">
            <div class="card mb-4"><div class="card-body p-4">
                <dl class="zv-facts">@foreach ($facts as $name => $value)@if (filled($value))<div><dt>{{ $name }}</dt><dd>{{ $value }}</dd></div>@endif @endforeach</dl>
                <div class="d-flex flex-wrap gap-2 mt-4">
                    <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editprofile">Edit Profile</button>
                    <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#resetPassword">Reset Password</button>
                </div>
            </div></div>
            @include('admin.partials.student-language', ['student' => $student])
        </div>

        <div class="tab-pane" id="bank" role="tabpanel" aria-labelledby="bank-tab">
            <div class="card mb-3"><div class="card-body p-4 d-flex flex-wrap align-items-baseline gap-2"><span>Current account:</span> <strong style="font-size: 24px">Ƶ {{ number_format($balance, 2) }}</strong></div></div>

            {{-- the addresses of the forms end in #bank: after saving, the page opens again in this tab --}}
            <details class="zv-fold" id="bonus" @if ($errors->hasAny(['amount', 'reason', 'type', 'start_date', 'end_date'])) open @endif>
                <summary><strong>Give extra money</strong> <span class="zv-fold-say">once, every week or every month, on top of the salary</span></summary>
                <div class="zv-fold-in">
                    <form method="POST" action="{{ route('admin.salary-bonuses.store') }}#bank" class="row g-3">
                        @csrf
                        <input type="hidden" name="student_id" value="{{ $student->id }}">
                        <div class="col-md-3">
                            <label class="form-label" for="bonus-type">What it is</label>
                            <input type="text" name="type" id="bonus-type" class="form-control" list="salaryTypeOptions" placeholder="Bonus" value="{{ old('type') }}">
                            <datalist id="salaryTypeOptions"><option value="Salary"><option value="Allowance"><option value="Bonus"><option value="Payment"><option value="Other"></datalist>
                        </div>
                        <div class="col-md-2"><label class="form-label" for="bonus-amount">Amount (Ƶ)</label><input type="number" step="0.01" min="0.01" name="amount" id="bonus-amount" class="form-control" value="{{ old('amount') }}" required></div>
                        <div class="col-md-3"><label class="form-label" for="bonus-often">How often</label>
                            <select name="frequency" id="bonus-often" class="form-select"><option value="">Only once</option><option value="weekly" @selected(old('frequency') === 'weekly')>Every week</option><option value="monthly" @selected(old('frequency') === 'monthly')>Every month</option></select></div>
                        <div class="col-md-2"><label class="form-label" for="bonus-from">From</label><input type="date" name="start_date" id="bonus-from" class="form-control" value="{{ old('start_date', now()->toDateString()) }}" required></div>
                        <div class="col-md-2"><label class="form-label" for="bonus-to">Until <span class="text-muted">(optional)</span></label><input type="date" name="end_date" id="bonus-to" class="form-control" value="{{ old('end_date') }}"></div>
                        <div class="col-12"><label class="form-label" for="bonus-why">Reason <span class="text-muted">({{ $short }} reads it)</span></label><input type="text" name="reason" id="bonus-why" class="form-control" value="{{ old('reason') }}" required minlength="5" maxlength="1000"></div>
                        <div class="col-12"><button type="submit" class="btn btn-primary">Grant bonus</button></div>
                    </form>
                </div>
            </details>
            @if ($super)
                <details class="zv-fold" id="set-balance">
                    <summary><strong>Set the balance by hand</strong> <span class="zv-fold-say">only when nothing else mends it: a new line says why</span></summary>
                    <div class="zv-fold-in">
                        <form method="POST" action="{{ route('admin.ledger.reset') }}#bank" class="row g-3">
                            @csrf
                            <input type="hidden" name="student_id" value="{{ $student->id }}">
                            <div class="col-md-3"><label class="form-label" for="new-balance">New balance (Ƶ)</label><input type="number" step="0.01" min="0" name="new_balance" id="new-balance" class="form-control" required></div>
                            <div class="col-md-6"><label class="form-label" for="balance-why">Reason</label><input type="text" name="reason" id="balance-why" class="form-control" required minlength="5" maxlength="500"></div>
                            <div class="col-md-3 d-flex align-items-end"><button class="btn btn-warning" onclick="return confirm('Reset this balance? A new adjustment line will be added.')">Reset balance</button></div>
                        </form>
                    </div>
                </details>
            @endif

            <div class="card mt-3 mb-3">
                <div class="card-header"><strong>Extra money given</strong></div>
                <div class="card-body p-0"><table class="table mb-0 align-middle">
                    <thead><tr><th>What</th><th>Amount</th><th>How often</th><th>Days</th><th>Reason</th><th></th><th></th></tr></thead>
                    <tbody>
                    @forelse ($salaryBonuses as $bonus)
                        <tr>
                            <td>{{ $bonus->type }}</td>
                            <td class="text-nowrap">Ƶ {{ number_format($bonus->amount, 2) }}</td>
                            <td>{{ ['weekly' => 'Every week', 'monthly' => 'Every month'][$bonus->frequency] ?? 'Once' }}</td>
                            <td class="text-nowrap">{{ $bonus->start_date->format('j M Y') }}@if ($bonus->end_date) – {{ $bonus->end_date->format('j M Y') }}@endif</td>
                            <td>{{ $bonus->reason }}</td>
                            <td><span class="zv-tag">{{ ucfirst($bonus->status) }}</span></td>
                            <td><div class="zv-row-do">
                                @if ($bonus->status === 'active')
                                    <form method="POST" action="{{ route('admin.salary-bonuses.pause', $bonus->id) }}#bank">@csrf<button class="btn btn-sm btn-outline-primary">Pause</button></form>
                                @elseif ($bonus->status === 'paused')
                                    <form method="POST" action="{{ route('admin.salary-bonuses.resume', $bonus->id) }}#bank">@csrf<button class="btn btn-sm btn-outline-primary">Resume</button></form>
                                @endif
                                @if ($bonus->status !== 'cancelled')
                                    <form method="POST" action="{{ route('admin.salary-bonuses.cancel', $bonus->id) }}#bank" onsubmit="return confirm('Take this extra money away?')">@csrf<button class="btn btn-sm btn-outline-danger">Remove</button></form>
                                @endif
                            </div></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-muted p-3">None yet.</td></tr>
                    @endforelse
                    </tbody>
                </table></div>
            </div>

            @if ($super)
                @include('admin.partials.movements', ['back' => '#bank'])
            @endif
        </div>

        {{-- what a family can ask the school for: to see everything, and to have it deleted (App\Services\PersonalData) --}}
        <div class="tab-pane" id="privacy" role="tabpanel" aria-labelledby="privacy-tab">
            <div class="row g-3">
                <div class="col-lg-6"><div class="card h-100"><div class="card-body p-4">
                    <h2 class="fs-16 fw-bold">Everything Zedville keeps about {{ $student->name }}</h2>
                    <p class="fs-14 mb-3">If the family asks to see it, open the page and give it to them. It is in the student's language, ready to print or to save as PDF.</p>
                    <a href="{{ route('admin.admin.student.data', $student->id) }}" target="_blank" class="btn btn-primary">Open the page</a>
                </div></div></div>
                <div class="col-lg-6"><div class="card h-100 border-danger"><div class="card-body p-4">
                    <h2 class="fs-16 fw-bold text-danger">Delete {{ $student->name }} for good</h2>
                    <p class="fs-14 mb-2">The account, the bank, the answers, the results and the letters. Nobody can bring them back. Zedville does it by itself after 12 months without a log-in.</p>
                    <form method="POST" action="{{ route('admin.admin.student.destroy', $student->id) }}" class="d-flex flex-wrap gap-2 align-items-end">
                        @csrf @method('DELETE')
                        <label class="fs-14">Write the Citizen ID, <b>{{ $student->citizenId }}</b>
                            <input type="text" name="confirm" class="form-control mt-1" autocomplete="off" required></label>
                        <button type="submit" class="btn btn-danger">Delete for good</button>
                    </form>
                </div></div></div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="resetPassword" tabindex="-1" aria-labelledby="resetPasswordLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><form action="{{ route('admin.admin.student.reset-password', $student->id) }}" method="post" class="modal-content">
        @csrf
        <div class="modal-header"><h4 class="modal-title fs-16 fw-700" id="resetPasswordLabel">A new password for {{ $short }}</h4><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
        <div class="modal-body">
            <label for="resetPasswordInput" class="form-label">New password</label>
            <div class="input-group">
                <input type="text" class="form-control" id="resetPasswordInput" name="password" minlength="8" autocomplete="off" required>
                <button class="btn btn-outline-secondary" type="button" id="makePassword">Generate</button>
            </div>
            <div class="form-text">Write it down for {{ $short }} before you save: it isn't shown again.</div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Save new password</button></div>
    </form></div>
</div>

<div class="modal fade" id="editprofile" tabindex="-1" aria-labelledby="editprofileLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><form action="{{ url('admin/student/update-details/' . $student->id) }}" method="post" class="modal-content">
        @csrf
        <input type="hidden" name="mascot" value="{{ $student->mascot }}">
        <div class="modal-header"><h4 class="modal-title fs-16 fw-700" id="editprofileLabel">Change {{ $student->name }}</h4><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
        <div class="modal-body">
            <div class="mb-3"><label for="fullName" class="form-label">Name</label><input type="text" class="form-control" id="fullName" name="fullName" value="{{ $student->name }}" maxlength="255" required></div>
            <div class="mb-3" @if ($schools->count() < 2) hidden @endif><label for="school" class="form-label">School</label>
                <select class="form-select" id="school" name="school">@foreach ($schools as $school)<option value="{{ $school->id }}" @selected($student->sid == $school->id)>{{ $school->school_name }}</option>@endforeach</select></div>
            <div class="mb-3"><label for="student-class" class="form-label">Class</label>
                <select class="form-select" id="student-class" name="grade"><option value="">No class</option>
                    @foreach ($grades as $one)<option value="{{ $one->id }}" data-school="{{ $one->sid }}" @selected($student->grade == $one->id)>{{ \App\Support\ClassLabel::make($one->grade->name ?? null, $one->name) }}</option>@endforeach</select>
                <div class="form-text">The account, the money and the badges go with the student to the new class.</div></div>
            <div><label for="address" class="form-label">House in the city</label><input type="text" class="form-control" id="address" name="address" value="{{ $student->address }}"></div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Save changes</button></div>
    </form></div>
</div>
@endsection
@push('scripts')
<script>
(function () {
    // the tab in the address: the list's «Delete» goes straight to #privacy, and the bank's forms come back to #bank
    const tab = { '#privacy': 'privacy-tab', '#bank': 'bank-tab' }[location.hash];
    if (tab) { document.getElementById(tab).click(); window.scrollTo(0, 0); }

    document.getElementById('makePassword').addEventListener('click', function () {
        const letters = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz23456789', some = crypto.getRandomValues(new Uint32Array(10));
        document.getElementById('resetPasswordInput').value = Array.from(some, (n) => letters[n % letters.length]).join('');
    });

    // only the classes of the chosen school
    const school = document.getElementById('school'), classes = document.getElementById('student-class');
    function ofSchool() {
        classes.querySelectorAll('[data-school]').forEach((option) => { option.hidden = option.disabled = option.dataset.school !== school.value; });
        if (classes.selectedOptions[0] && classes.selectedOptions[0].disabled) { classes.value = ''; }
    }
    school.addEventListener('change', ofSchool);
    ofSchool();
})();
</script>
@endpush
