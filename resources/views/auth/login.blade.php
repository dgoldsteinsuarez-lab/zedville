@extends('auth.layout')

{{-- The log-in page - design 3c, chosen by Daniel on 2026-10-25: "Hello Citizen, Welcome to Zedville" in a box
     above the rooftops, and the levels and "What is Zedville?" for schools below. --}}
@section('card')
<div class="o3-kicker">{{ __('login.hello') }}</div>
<h1>{{ __('login.welcome') }}</h1>
<p>{{ __('login.intro') }}</p>

<form method="POST" action="{{ route('login') }}" class="lf">
    @csrf
    @if ($errors->any())
        <div class="lf-error" role="alert">{{ $errors->first('email') ?: $errors->first() }}</div>
    @elseif (session('page_expired'))
        {{-- sent from an expired page (App\Exceptions\Handler::pageExpired) --}}
        <div class="lf-note" role="status">{{ __('login.page_expired') }}</div>
    @elseif (session('password_saved') || session('success'))
        {{-- back from choosing a new password, or from making the account --}}
        <div class="lf-done" role="status">{{ __(session('password_saved') ? 'login.reset.saved' : 'login.registered') }}</div>
    @endif
    <label>
        <span class="lf-label">{{ __('login.email') }}</span>
        <input class="lf-input" type="email" name="email" value="{{ old('email') }}" required @if (!old('email')) autofocus @endif autocomplete="username" placeholder="{{ __('login.email_placeholder') }}">
    </label>
    @include('auth.partials.password-field', ['name' => 'password', 'label' => __('login.password'), 'autocomplete' => 'current-password', 'placeholder' => __('login.password_placeholder'), 'focus' => (bool) old('email')])
    <div class="lf-row">
        <label class="lf-remember"><input type="checkbox" name="remember"> {{ __('login.remember') }}</label>
        <a href="{{ route('password.request') }}" data-forgot>{{ __('login.forgot') }}</a>
    </div>
    @include('auth.partials.next', ['text' => __('login.submit')])
    <p class="lf-alt">{{ __('login.new') }} <a href="{{ route('register') }}">{{ __('login.create_account') }}</a></p>
</form>
@endsection

@section('below')
@include('auth.partials.login-levels')
@include('auth.partials.login-about')
@endsection

@section('script')
<script>
    // "Forgot password?" takes the e-mail already written along
    document.querySelector('[data-forgot]').addEventListener('click', function () {
        const email = document.querySelector('.lf [name="email"]').value.trim();
        if (email) this.href = @js(route('password.request')) + '?email=' + encodeURIComponent(email);
    });
</script>
@endsection
