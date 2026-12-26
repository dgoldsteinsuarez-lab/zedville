@extends('auth.layout')

@section('title', __('login.reset.title') . ' · Zedville')

{{-- The number the tutor sees too (App\Models\PasswordHelp). It asks by itself until there is an answer. $help, $state --}}
@section('card')
<div class="lf-step" role="status">
    @if ($state === \App\Models\PasswordHelp::WAITING)
        <h1>{{ __('login.reset.wait_title') }}</h1>
        <div class="lf-number">{{ $help->number }}</div>
        <p>{{ __('login.reset.wait') }}</p>
        <p class="lf-hint lf-dots">{{ __('login.reset.waiting') }}</p>
    @else
        @php $refused = $state === \App\Models\PasswordHelp::REFUSED; @endphp
        <img src="{{ \App\Support\Icon::url($refused ? '✋' : '⏰') }}" alt="">
        <h1>{{ __($refused ? 'login.reset.refused_title' : 'login.reset.over_title') }}</h1>
        <p>{{ __($refused ? 'login.reset.refused' : 'login.reset.over') }}</p>
        <form method="POST" action="{{ route('password.tutor') }}">@csrf<button class="lf-submit" style="width:100%">{{ __('login.reset.again') }}</button></form>
    @endif
    <p class="lf-alt"><a href="{{ route('login') }}">{{ __('login.reset.back') }}</a></p>
</div>
@endsection

@if ($state === \App\Models\PasswordHelp::WAITING)
@section('script')
<script>
    // every few seconds, until the tutor answers; the page itself shows the answer
    (function ask() {
        setTimeout(() => fetch(@js(route('password.state')), { headers: { Accept: 'application/json' } })
            .then(answer => answer.ok ? answer.json() : null)
            .then(now => now && now.state !== 'waiting' ? location.reload() : ask())
            .catch(ask), 4000);
    })();
</script>
@endsection
@endif
