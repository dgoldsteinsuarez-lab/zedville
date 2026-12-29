@extends('auth.layout')

@section('title', __('login.register.title') . ' · Zedville')
@section('look', 'is-wide')

{{-- A new account: the student makes it alone, with the link of the class (its code is already in it) or with the
     code, or finishes the one the school has made (RegisteredUserController). $code --}}
@section('card')
@php $given = $errors->has('current_password') || old('given'); @endphp
<h1>{{ __('login.register.title') }}</h1>

<form method="POST" action="{{ route('register') }}" class="lf">
    @csrf
    <x-timezone-field />
    <div class="lf-two">
        @include('auth.partials.field', ['name' => 'name', 'label' => __('login.register.name'), 'value' => old('name'), 'autocomplete' => 'given-name', 'hint' => __('login.register.name_hint'), 'more' => 'maxlength="255" autofocus'])
        @include('auth.partials.field', ['name' => 'nickname', 'label' => __('login.register.nickname'), 'value' => old('nickname'), 'autocomplete' => 'off', 'hint' => __('login.register.nickname_hint'), 'more' => 'minlength="2" maxlength="15" pattern="\S+" title="' . e(__('login.register.bad_nickname')) . '"'])
        @include('auth.partials.field', ['name' => 'email', 'type' => 'email', 'label' => __('login.register.email'), 'value' => old('email'), 'autocomplete' => 'username', 'placeholder' => __('login.email_placeholder')])
        @include('auth.partials.field', ['name' => 'classCode', 'label' => __('login.register.code'), 'value' => $code, 'autocomplete' => 'off', 'hint' => __('login.register.code_hint'), 'more' => 'maxlength="6" data-class-code'])
        <div>
            @include('auth.partials.password-field', ['name' => 'password', 'label' => __('login.password'), 'autocomplete' => 'new-password', 'hint' => $errors->has('password') ? null : __('login.reset.rule')])
            @error('password')<p class="lf-bad" role="alert">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="lf-remember lf-given"><input type="checkbox" name="given" value="1" id="given" @checked($given)> {{ __('login.register.given') }}</label>
            <div id="given-box" @if (!$given) hidden @endif>
                @include('auth.partials.password-field', ['name' => 'current_password', 'label' => __('login.register.given_label'), 'autocomplete' => 'off', 'off' => !$given])
                @error('current_password')<p class="lf-bad" role="alert">{{ $message }} <a href="{{ route('password.request', ['email' => old('email')]) }}">{{ __('login.forgot') }}</a></p>@enderror
            </div>
        </div>
    </div>
    @include('auth.partials.next', ['text' => __('login.register.submit')])
    <p class="lf-alt">{{ __('login.register.have') }} <a href="{{ route('login') }}">{{ __('login.submit') }}</a></p>
</form>
<style>
    .lf-given { font-size: 14px; line-height: 1.4; color: var(--lf-text); padding: 4px 0 8px; align-items: flex-start; }
    .lf-given input { flex: none; margin: 1px 0 0; }
</style>
@endsection

@section('script')
<script>
    // the school's password is only asked for if it gave one
    (function () {
        const given = document.getElementById('given'), box = document.getElementById('given-box'), field = box.querySelector('input');
        given.addEventListener('change', function () {
            box.hidden = field.disabled = !given.checked;
            if (given.checked) field.focus();
        });
        // the whole link, or the code with spaces, pasted as the code: only the code stays
        document.querySelector('[data-class-code]').addEventListener('paste', function (e) {
            const text = e.clipboardData.getData('text').trim(), code = text.match(/[?&]code=([^&#\s]+)/)?.[1] ?? text.split(/\s/)[0];
            e.preventDefault();
            this.value = code.slice(0, 6);
        });
        document.querySelectorAll('.timezone-field').forEach(field => { field.value = Intl.DateTimeFormat().resolvedOptions().timeZone || 'UTC'; });
    })();
</script>
@endsection
