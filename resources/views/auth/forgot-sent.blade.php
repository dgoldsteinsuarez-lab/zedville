@extends('auth.layout')

@section('title', __('login.reset.title') . ' · Zedville')

{{-- The link is on its way; the student whose e-mail doesn't arrive goes on with the tutor, and a Super Admin asks the Owner.
     $email, $sent, $student, $superAdmin --}}
@section('card')
@php $contact = config('zedville.contact_email'); @endphp
<div class="lf-step">
    <img src="{{ \App\Support\Icon::url($sent ? '📬' : '🔑') }}" alt="">
    @if ($sent)
        <h1>{{ __('login.reset.sent_title') }}</h1>
        <p>{!! __('login.reset.sent', ['email' => '<strong>' . e($email) . '</strong>']) !!}</p>
        <p class="lf-hint">{{ __('login.reset.spam') }}</p>
    @else
        {{-- the staff, when Zedville has no mailbox to write from --}}
        <h1>{{ __('login.reset.title') }}</h1>
        <p>{{ __($superAdmin ? 'login.reset.owner' : 'login.reset.staff_none') }}</p>
    @endif
    @if ($student)
        <form method="POST" action="{{ route('password.tutor') }}">@csrf<button class="lf-second">{{ __('login.reset.ask_tutor') }}</button></form>
    @elseif ($contact && !$superAdmin)
        <p class="lf-hint">{{ __('login.reset.staff') }} <a href="mailto:{{ $contact }}">{{ $contact }}</a></p>
    @endif
    <p class="lf-alt"><a href="{{ route('login') }}">{{ __('login.reset.back') }}</a></p>
</div>
@endsection
