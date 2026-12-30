@extends('layouts.admin')

@section('title', 'Privacy and contracts')

@section('content')
{{-- Who runs Zedville, the contract of each school and whether everything is ready for real students (Daniel, 2026-12-26). --}}
@php
    $ready = $details->isComplete();
    $owner = auth()->user()->isOwner(); // a Super Admin: only the contracts of their schools
    $documents = ['notice' => 'Legal notice', 'privacy' => 'Privacy policy', 'terms' => 'Terms of use', 'contract' => 'Contract for schools', 'families' => 'Letter for the families', 'sheet' => 'Data protection sheet'];
@endphp
<style>
    .zpv { max-width: 1080px; } .zpv p, .zpv li { line-height: 1.55; } .zpv .card { margin-bottom: 20px; } .zpv .card-header { padding: 14px 18px; } .zpv .card-header h4 { font-size: 19px; margin: 0; }
    .zpv-checks { list-style: none; margin: 0; padding: 0; } .zpv-checks li { display: grid; grid-template-columns: 26px 200px minmax(0, 1fr); gap: 10px; padding: 9px 0; border-top: 1px solid #E6ECE9; } .zpv-checks li:first-child { border: 0; padding-top: 0; }
    .zpv td, .zpv th { padding: 12px 10px; vertical-align: middle; } .zpv .badge { font-size: 13px; font-weight: 600; } .zpv-docs { display: flex; flex-wrap: wrap; gap: 8px 22px; margin: 0; padding: 0; list-style: none; }
    .zpv-kind { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; } .zpv-kind label { display: flex; gap: 10px; align-items: flex-start; padding: 12px 14px; border: 1.5px solid #CFDAD6; border-radius: 10px; cursor: pointer; line-height: 1.45; } .zpv-kind label.is-on { border-color: #00805F; background: #F3FAF7; } .zpv-kind input { margin-top: 5px; } .zpv-kind strong { display: block; }
    @media (max-width: 700px) { .zpv-kind { grid-template-columns: minmax(0, 1fr); } }
    .zpv ol { list-style: decimal; } .zpv ol li { margin-bottom: 7px; padding-left: 4px; }
    @media (max-width: 700px) { .zpv-checks li { grid-template-columns: 26px minmax(0, 1fr); } .zpv-checks li > :last-child { grid-column: 2; } }
</style>
<div class="container-fluid zpv">
    <p>Before real students come in, their school signs a contract with {{ $owner ? 'you' : 'Zedville' }} about their data. It does so on the internet, behind its own link, and Zedville keeps the text.</p>
    @if (!$owner && !$ready)<div class="alert alert-warning">No school can sign yet: first the Owner has to write here who runs Zedville.</div>@endif

    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if ($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif

    @if ($owner)
    <div class="card">
        <div class="card-header"><h4>Ready for real students?</h4></div>
        <div class="card-body">
            <ul class="zpv-checks">@foreach ($checks as [$right, $what, $why])<li><span aria-label="{{ $right === null ? 'Worth knowing' : ($right ? 'Right' : 'To do') }}">{{ $right === null ? 'ℹ️' : ($right ? '✅' : '⚠️') }}</span><strong>{{ $what }}</strong><span>{{ $why }}</span></li>@endforeach</ul>
        </div>
    </div>

    <div class="card" id="details">
        <div class="card-header"><h4>Who runs Zedville</h4></div>
        <div class="card-body">
            <p class="text-muted" style="max-width: 80ch">The law asks for it. It is in the contracts and in the <a href="{{ route('legal.notice') }}" target="_blank" rel="noopener">legal notice</a>, which everybody can see, with your contact address ({{ config('zedville.contact_email') ?: 'missing: ZEDVILLE_CONTACT_EMAIL in the .env' }}).
                While you only test with invented students and sell nothing, you can leave it empty: the legal pages say that Zedville is being tested.</p>
            @php $company = old('kind', $details->kind) === 'company'; @endphp
            <form method="POST" action="{{ route('admin.privacy.update') }}" class="row g-3" id="pv-form">
                @csrf @method('PUT')
                <div class="col-12 zpv-kind">
                    <label class="{{ $company ? '' : 'is-on' }}"><input type="radio" name="kind" value="person" @checked(!$company)> <span><strong>A person</strong>Your full name and your address are on the website.</span></label>
                    <label class="{{ $company ? 'is-on' : '' }}"><input type="radio" name="kind" value="company" @checked($company)> <span><strong>A company or an association</strong>Its name and address are on the website, not yours. It has to be registered already: “Zedville” alone, as a brand, can't sign a contract.</span></label>
                </div>
                <div class="col-md-6"><label class="form-label" for="pv-name"><span data-for="person">Your full name</span><span data-for="company">Name of the company or association, as it is registered</span></label><input class="form-control" id="pv-name" name="name" required maxlength="255" value="{{ old('name', $details->name) }}"></div>
                <div class="col-md-6"><label class="form-label" for="pv-tax">Tax number<span data-for="person"> (only if you have a business)</span></label><input class="form-control" id="pv-tax" name="tax_id" maxlength="60" value="{{ old('tax_id', $details->tax_id) }}"></div>
                <div class="col-12" data-for="company"><label class="form-label" for="pv-registry">Registration: which registry, and its number or sheet there</label><input class="form-control" id="pv-registry" name="registry" maxlength="255" value="{{ old('registry', $details->registry) }}"></div>
                <div class="col-md-8"><label class="form-label" for="pv-address">Address: street and number, postcode and city</label><input class="form-control" id="pv-address" name="address" required maxlength="255" autocomplete="street-address" value="{{ old('address', $details->address) }}">
                    <div class="form-text">Where you can receive post. A P.O. box isn't enough.</div></div>
                <div class="col-md-4"><label class="form-label" for="pv-country">Country</label><select class="form-select" id="pv-country" name="country" required><option value="">Choose…</option>@foreach ($countries as $code => $name)<option value="{{ $code }}" @selected(old('country', $details->country) === $code)>{{ $name }}</option>@endforeach</select></div>
                <div class="col-md-6" data-for="company"><label class="form-label" for="pv-signer">Who signs for it: full name</label><input class="form-control" id="pv-signer" name="signer_name" maxlength="255" value="{{ old('signer_name', $details->signer_name) }}">
                    <div class="form-text">Only in the contract that each school signs and keeps, never on the public pages.</div></div>
                <div class="col-md-6" data-for="company"><label class="form-label" for="pv-position">Position</label><input class="form-control" id="pv-position" name="signer_position" maxlength="255" placeholder="Sole director" value="{{ old('signer_position', $details->signer_position) }}"></div>
                <div class="col-12"><button class="btn btn-primary">Save</button></div>
            </form>
            <script>
                (function () {
                    const form = document.getElementById('pv-form');
                    const show = () => {
                        const kind = form.elements.kind.value;
                        form.querySelectorAll('[data-for]').forEach(part => part.hidden = part.dataset.for !== kind);
                        ['tax_id', 'registry', 'signer_name', 'signer_position'].forEach(name => form.elements[name].required = kind === 'company');
                        form.querySelectorAll('.zpv-kind label').forEach(label => label.classList.toggle('is-on', label.querySelector('input').checked));
                    };
                    form.addEventListener('change', event => event.target.name === 'kind' && show());
                    show();
                })();
            </script>
        </div>
    </div>
    @endif

    <div class="card">
        <div class="card-header"><h4>The contract of each school</h4></div>
        <div class="card-body">
            <p class="text-muted" style="max-width: 80ch">A school that fills in the school form gets the link by itself. For the others, make it here and send the message to the school. A school you only use for tests doesn't need one.</p>
            <div class="table-responsive"><table class="table mb-0"><thead><tr><th>School</th><th>Students</th><th>Contract</th><th></th></tr></thead><tbody>
                @forelse ($schools as $row)
                    <tr id="school-{{ $row->school->id }}">
                        <td><strong>{{ $row->school->school_name }}</strong></td><td>{{ $row->students }}</td>
                        <td>
                            @if ($row->signed)<span class="badge bg-success">Signed</span> <span class="small">by {{ $row->signed->signer_name }} ({{ $row->signed->signer_position }}), {{ $row->signed->accepted_at->format('j F Y') }}</span>
                                @if ($row->signed->isOld())<div class="small text-muted">The contract has changed since then: ask the school to sign the new one.</div>@endif
                            @elseif ($row->contract)<span class="badge bg-warning text-dark">Waiting for the signature</span>
                            @else<span class="text-muted">None</span>@endif
                        </td>
                        <td class="text-end"><div class="d-inline-flex flex-wrap gap-2 justify-content-end">
                            @if ($row->contract && !$row->contract->isSigned())<button type="button" class="btn btn-sm btn-primary" data-copy="{{ $row->contract->message() }}">Copy the message</button>@endif
                            @if (!$row->contract || $row->contract->isOld())<form method="POST" action="{{ route('admin.privacy.contract', $row->school) }}">@csrf<button class="btn btn-sm btn-outline-primary" @disabled(!$ready) @if (!$ready) title="{{ $owner ? 'First write your details above' : 'First the Owner has to write who runs Zedville' }}" @endif>Make its link</button></form>@endif
                            @if ($open = $row->signed ?? $row->contract)<a class="btn btn-sm btn-outline-secondary" href="{{ $open->link() }}" target="_blank" rel="noopener">Contract and letter</a>@endif
                        </div></td>
                    </tr>
                @empty<tr><td colspan="4">No schools yet.</td></tr>@endforelse
            </tbody></table></div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6"><div class="card h-100"><div class="card-header"><h4>If data is lost, or seen by the wrong person</h4></div><div class="card-body"><ol class="mb-0 ps-3">
            @unless ($owner)<li>Tell the Owner of Zedville at once, by phone if you can.</li>@endunless
            <li>Stop it: change the password, close the link or take the page away.</li>
            <li>Write to every school concerned the same day: what happened, whose data, and what you have done.</li>
            <li>The school has 72 hours to tell its data protection authority. Help it with what it asks.</li>
            <li class="mb-0">Keep a note of it, with the dates.</li></ol></div></div></div>
        <div class="col-lg-6"><div class="card h-100"><div class="card-header"><h4>If a family asks for its data</h4></div><div class="card-body"><ol class="mb-0 ps-3">
            <li>If they write to you, send the question to the school: it decides.</li>
            <li>In <a href="{{ url('admin/student') }}">{{ \App\Support\AdminMap::name('students') }}</a>, the student's page shows everything Zedville keeps, to print or save.</li>
            <li class="mb-0">The bin in the same list deletes the student with everything. The answer has to reach the family within a month.</li></ol></div></div></div>
    </div>

    <div class="card mt-4">
        <div class="card-header"><h4>The documents, for everybody</h4></div>
        <div class="card-body"><ul class="zpv-docs">@foreach ($documents as $page => $name)<li><a href="{{ \App\Support\Legal::url($page, 'en') }}" target="_blank" rel="noopener">{{ $name }}</a></li>@endforeach</ul>
            <p class="small text-muted mt-2 mb-0">In English, Spanish, French and German. Version of {{ \App\Support\Legal::date(\App\Support\Legal::VERSION, 'en') }}.</p></div>
    </div>

    @if ($actions->isNotEmpty())
        <div class="card">
            <div class="card-header"><h4>What was shown and deleted last</h4></div>
            <div class="card-body"><div class="table-responsive"><table class="table table-sm mb-0"><thead><tr><th>When</th><th>What</th><th>Account</th><th>By</th></tr></thead><tbody>
                @foreach ($actions as $action)<tr><td>{{ \Carbon\Carbon::parse($action->created_at)->format('j M Y, H:i') }}</td><td>{{ ['shown' => 'All their data was opened', 'deleted' => 'Deleted', 'expired' => 'Deleted by itself after ' . \App\Console\Commands\CleanPersonalData::KEEP['student_months'] . ' months', 'school' => 'Deleted with the school'][$action->action] ?? $action->action }}</td><td>{{ $action->person ? '#' . $action->person : 'The school' }}</td><td>{{ $action->name ?? 'Zedville' }}</td></tr>@endforeach
            </tbody></table></div></div>
        </div>
    @endif
</div>
@include('admin.partials.copy-buttons')
@endsection
