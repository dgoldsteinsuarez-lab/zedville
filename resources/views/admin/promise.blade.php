@extends('auth.layout')

@section('title', 'Before you begin · Zedville')

{{-- What a Super Admin promises before they see anything, the first time they log in (Middleware\WithinReach sends them here). The
     contract with each school asks it of everybody who can see the students' data (clause 7.4 (b); lang/<language>/legal.php). --}}
@section('card')
<style>
    .zvp { margin: 0 0 18px; padding: 0; list-style: none; display: grid; gap: 10px; }
    .zvp li { display: grid; grid-template-columns: 26px 1fr; gap: 10px; align-items: start; font-size: 16px; line-height: 1.4; }
    .zvp svg { width: 24px; height: 24px; margin-top: -1px; }
    .zvp-no { width: 100%; margin-top: 10px; }
</style>
<div class="o3-kicker">Before you begin</div>
<h1>Your students' data is safe with you</h1>
<p class="is-kept">In your schools you see children's names, their results and how they feel. So, first, you promise:</p>
<ul class="zvp">
    @foreach ([
        'I only look at what I need to help my schools.',
        'I don\'t copy it, show it or tell it to anybody else.',
        'I keep it secret, also when I stop looking after schools.',
        'If something goes wrong, for example somebody gets into my account, I tell the Owner of Zedville at once.',
    ] as $promise)
        <li><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="11" fill="#E3F7EE"/><path d="m7 12.4 3.4 3.4L17.2 9" fill="none" stroke="#04805F" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg><span>{{ $promise }}</span></li>
    @endforeach
</ul>
<form method="POST" action="{{ route('admin.promise.store') }}" class="lf">
    @csrf
    <button type="submit" class="lf-submit">I promise</button>
</form>
<form method="POST" action="{{ route('logout') }}" class="zvp-no">
    @csrf
    <button type="submit" class="lf-second">Not now, log out</button>
</form>
@endsection
