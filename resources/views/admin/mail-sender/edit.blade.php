@extends('layouts.admin')

@section('title', 'E-mails')

@section('content')
{{-- The mailbox Zedville sends the link of a forgotten password from (App\Models\MailSender; Daniel, 2026-12-26). It is only
     connected if a test message goes out with it, and its password is never shown again. --}}
<style>
    .zms { max-width: 1000px; } .zms p, .zms li { line-height: 1.55; }
    .zms-state { display: flex; flex-wrap: wrap; gap: 10px 16px; align-items: center; padding: 14px 18px; border-radius: 14px; font-size: 15px; margin-bottom: 20px; }
    .zms-state.is-on { background: #E3F7EE; color: #04553F; } .zms-state.is-off { background: #FFF3DC; color: #6B3D00; }
    .zms-state form { margin-left: auto; }
    .zms ol { padding-left: 20px; list-style: decimal; margin: 0; } .zms ol li { margin-bottom: 8px; }
</style>
<div class="container-fluid zms">
    <h2 class="mb-1">E-mails</h2>
    <p class="text-muted mb-3">Whoever forgets the password gets a link by e-mail to choose a new one, and the school has nothing to do. Connect the mailbox it is sent from once, for every school.</p>

    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

    @if ($sender)
        <div class="zms-state is-on"><span><strong>Connected: {{ $sender->address }}</strong> since {{ $sender->created_at->format('j F Y') }}.</span>
            <form method="POST" action="{{ route('admin.mail-sender.off') }}" onsubmit="return confirm('Zedville stops sending e-mails. Students who forget the password show their tutor a number instead. Go on?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Disconnect</button></form></div>
    @else
        <div class="zms-state is-off"><span><strong>Not connected.</strong> For now, a student who forgets the password gets a number on the screen, and the tutor lets them in with one click.</span></div>
    @endif

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header"><strong>{{ $sender ? 'Change the mailbox' : 'Connect a mailbox' }}</strong></div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.mail-sender.update') }}" class="d-grid gap-3" autocomplete="off">
                        @csrf @method('PUT')
                        @if ($errors->any())<div class="alert alert-danger mb-0">{{ $errors->first() }}</div>@endif
                        <div><label class="form-label" for="zms-provider">Where is it?</label>
                            <select class="form-select" name="provider" id="zms-provider">@foreach (\App\Models\MailSender::PROVIDERS as $key => [$name])<option value="{{ $key }}" @selected(old('provider', $sender->provider ?? 'gmail') === $key)>{{ $name }}</option>@endforeach</select></div>
                        <div><label class="form-label" for="zms-address">Its address</label>
                            <input class="form-control" type="email" name="address" id="zms-address" required value="{{ old('address', $sender->address ?? config('zedville.contact_email')) }}"></div>
                        <div><label class="form-label" for="zms-password"><span data-for="gmail">App password (16 letters)</span><span data-for="hostinger">The mailbox’s password</span></label>
                            <input class="form-control" type="password" name="password" id="zms-password" required autocomplete="new-password">
                            <p class="small text-muted mt-1 mb-0">It is kept encrypted, and nobody can see it here again.</p></div>
                        <div><button class="btn btn-primary">Send a test and connect</button></div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header"><strong>Where the password comes from</strong></div>
                <div class="card-body">
                    <ol data-for="gmail">
                        <li>Log in to that Gmail account and open <a href="https://myaccount.google.com/signinoptions/twosv" target="_blank" rel="noopener">2-Step Verification</a>. Turn it on, if it isn't yet.</li>
                        <li>Open <a href="https://myaccount.google.com/apppasswords" target="_blank" rel="noopener">App passwords</a>, write <strong>Zedville</strong> and press <strong>Create</strong>.</li>
                        <li>Google shows 16 letters, once. Copy them into the box here.</li>
                    </ol>
                    <ol data-for="hostinger">
                        <li>In hPanel, open <strong>Emails</strong> and create the mailbox, for example no-reply@ and your domain.</li>
                        <li>Write here its address and the password you gave it.</li>
                    </ol>
                    <p class="small mt-3 mb-0" data-for="gmail"><strong>A personal Gmail is for tests.</strong> Google gives no contract for its data, so from it Zedville doesn't write to a school that has signed the contract: there the student asks the tutor.</p>
                    <p class="small text-muted mt-2 mb-0" data-for="gmail">A Gmail account sends up to 500 e-mails a day. This password only works for sending from Zedville, and you can delete it at Google whenever you like.</p>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    (function () {
        const provider = document.getElementById('zms-provider');
        const show = () => document.querySelectorAll('[data-for]').forEach(el => { el.hidden = el.dataset.for !== provider.value; });
        provider.addEventListener('change', show);
        show();
    })();
</script>
@endsection
