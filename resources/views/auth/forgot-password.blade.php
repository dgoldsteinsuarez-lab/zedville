@extends('auth.layout')

@section('title', __('login.reset.title') . ' · Zedville')

{{-- A forgotten password, first step: whose it is (PasswordResetLinkController). --}}
@section('card')
<h1>{{ __('login.reset.title') }}</h1>
<p class="is-kept">{{ __('login.reset.intro') }}</p>

<form method="POST" action="{{ route('password.email') }}" class="lf">
    @csrf
    @error('email')<div class="lf-error" role="alert">{{ $message }}</div>@enderror
    <label>
        <span class="lf-label">{{ __('login.email') }}</span>
        <input class="lf-input" type="email" name="email" value="{{ $email }}" required autofocus autocomplete="username" placeholder="{{ __('login.email_placeholder') }}">
    </label>
    @include('auth.partials.next', ['text' => __('login.reset.next')])
    <p class="lf-alt"><a href="{{ route('login') }}">{{ __('login.reset.back') }}</a></p>
</form>
@endsection
