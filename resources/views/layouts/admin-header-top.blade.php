{{-- The top of the Admin, the same on every page (Daniel, 2026-12-30): the school one is in, the search box, what waits for
     you, Help and your account. It stays in sight when the page scrolls. The Owner and the Super Admins choose the school here
     with one press (Daniel, 2026-10-20: «it should show clearly at the top the school that I am in»), a Super Admin one of
     theirs (App\Support\Reach) and the Owner any, by who looks after it; everybody else has only theirs (IsAdmin). Expects $user. --}}
@php
    $superAdmin = $user->isSuperAdmin();
    $school = \App\Models\SchoolDomain::find(session('selected_school'));
    $schools = $superAdmin ? \App\Models\SchoolDomain::inOrder(\App\Models\SchoolDomain::with('superAdmin:id,name')->get(['id', 'school_name', 'super_admin_id'])) : collect();
    $waiting = \App\Services\AdminHome::waiting($user);
    // what Zedville itself still needs, for the Owner: it was at the foot of their Dashboard, which now is only the Super Admins and the schools
    $platform = $user->isOwner() ? \App\Services\AdminHome::platform() : collect();
    $total = $waiting->sum('count') + $platform->count();
    $chevron = '<svg class="zvt-chevron" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>';
    $house = '<svg class="zvt-house" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3.5 20h17M5.5 20v-9.3L12 6.5l6.5 4.2V20M10 20v-5h4v5M12 6.5V3h3.5v2H12"/></svg>';
@endphp
<header class="zvt">
    <button type="button" class="zvt-icon" id="menuToggle" aria-controls="themeAside" aria-expanded="true" title="Close the menu">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
    </button>

    @if ($superAdmin)
        <div class="zvt-drop zvt-drop--school">
            <button type="button" @class(['zvt-school', 'is-none' => !$school]) aria-expanded="false" aria-controls="top-schools" title="{{ $school ? 'Go to another school' : 'Choose a school' }}">
                {!! $house !!}
                @if ($school)<span class="zvt-tag">MANAGING</span><b>{{ $school->school_name }}</b>@else<span class="zvt-tag">NO SCHOOL SELECTED</span><b>Choose one</b>@endif
                {!! $chevron !!}
            </button>
            <form class="zvt-panel" id="top-schools" method="POST" action="{{ url('admin/school') }}" hidden>
                @csrf
                <p class="zvt-title">Which school do you want to work on?</p>
                @include('admin.partials.choose-school', ['open' => $school])
                @if ($school)<button type="submit" name="school_id" value="" class="zvt-item zvt-item--all">See all the schools</button>@endif
                <a class="zvt-item zvt-item--all" href="{{ url(\App\Support\AdminMap::addresses()['forms']) }}">+ A new school</a>
            </form>
        </div>
    @elseif ($school)
        <span class="zvt-mine">{!! $house !!}<b>{{ $school->school_name }}</b></span>
    @endif

    <div class="zvt-find" role="search">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" aria-hidden="true"><path d="M11 18a7 7 0 1 0 0-14 7 7 0 0 0 0 14zM20 20l-4-4"/></svg>
        <input type="search" id="adminFind" placeholder="Find a page, a student or a how-to" aria-label="Find a page, a student or a how-to" autocomplete="off" spellcheck="false"
            role="combobox" aria-expanded="false" aria-controls="adminFound" aria-autocomplete="list" data-index="{{ route('admin.find.index') }}" data-people="{{ route('admin.find') }}">
        <div class="zvt-found" id="adminFound" role="listbox" aria-label="Found" hidden></div>
    </div>

    <div class="zvt-right">
        @if ($user->isTutor())
            <a class="zvt-view" href="{{ url('/dashboard') }}" title="Your own account in the city, to try what the students do">Student view <span aria-hidden="true">&rarr;</span></a>
        @endif
        <div class="zvt-drop">
            <button type="button" class="zvt-icon" aria-expanded="false" aria-controls="top-waiting" title="{{ $total ? $total . ' waiting for you' : 'Nothing waits for you' }}">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 17V10.5a6 6 0 0 1 12 0V17l1.5 1.5h-15zM10 21h4"/></svg>
                @if ($total)<span class="zvt-count">{{ $total }}</span>@endif
            </button>
            <div class="zvt-panel zvt-panel--right" id="top-waiting" hidden>
                <p class="zvt-title">{{ $total ? 'Waiting for you' : 'Nothing waits for you.' }}</p>
                @foreach ($waiting as $one)
                    <a class="zvt-item" href="{{ $one->url }}">{{ $one->text }} <span class="zvt-go">{{ $one->button }}</span></a>
                @endforeach
                @if ($platform->isNotEmpty())
                    <p class="zvt-kind">Once, for all of Zedville</p>
                    @foreach ($platform as $one)
                        <a class="zvt-item" href="{{ $one->url }}"><b>{{ $one->name }}.</b> {{ $one->text }} <span class="zvt-go">{{ $one->button }}</span></a>
                    @endforeach
                @endif
            </div>
        </div>
        <a class="zvt-icon" href="{{ route('admin.help') }}" title="Help: how to do each thing">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18zM9.4 9.6a2.7 2.7 0 1 1 3.8 2.5c-.9.4-1.2 1-1.2 1.8M12 16.9v.1"/></svg>
            <span class="zvt-hide">Help</span>
        </a>
        <div class="zvt-drop">
            <button type="button" class="zvt-user" aria-expanded="false" aria-controls="top-account" title="Your account">
                <span class="zvt-face" aria-hidden="true">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span><span class="zvt-name">{{ $user->name }}</span>{!! $chevron !!}
            </button>
            <div class="zvt-panel zvt-panel--right" id="top-account" hidden>
                <p class="zvt-title">{{ $user->name }}<small>{{ $user->role_name }}</small></p>
                <a class="zvt-item" href="{{ url('admin/profile') }}">{{ \App\Support\AdminMap::name('settings') }}</a>
                <form action="{{ url('logout') }}" method="POST">@csrf<button type="submit" class="zvt-item">Log out</button></form>
            </div>
        </div>
    </div>
</header>
