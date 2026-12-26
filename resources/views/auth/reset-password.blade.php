@extends('auth.layout')

@section('title', __('login.reset.choose_title') . ' · Zedville')

{{-- The new password, from the link in the e-mail or after the tutor's click (NewPasswordController). $token, $email --}}
@section('card')
<h1>{{ __('login.reset.choose_title') }}</h1>

<form method="POST" action="{{ route('password.store') }}" class="lf">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    @if ($errors->any())<div class="lf-error" role="alert">{{ $errors->first() }}</div>@endif
    {{-- seen, so nobody changes another one's, and so the browser saves both together --}}
    <label>
        <span class="lf-label">{{ __('login.email') }}</span>
        <input class="lf-input" type="email" name="email" value="{{ $email }}" required autocomplete="username" @if ($email) readonly @endif>
    </label>
    <div>
        @include('auth.partials.password-field', ['name' => 'password', 'label' => __('login.reset.new_password'), 'autocomplete' => 'new-password', 'focus' => true])
        <p class="lf-hint">{{ __('login.reset.rule') }}</p>
    </div>
    @include('auth.partials.next', ['text' => __('login.reset.save')])
</form>
@endsection
