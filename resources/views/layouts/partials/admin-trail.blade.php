{{-- Where one is, on every page but the Dashboard: the way back, the path from the Dashboard and, on a page of the levels, the same
     page of the other levels (App\Support\AdminMap). The Back button is on every page (Daniel, 2026-10-22: «sometimes it's
     difficult to find the X»), except those with one of their own: @section('no_page_back', '1'). Expects $user and $here. --}}
@php
    $trail = \App\Support\AdminMap::trail($user, $here);
    $levels = \App\Support\AdminMap::levelsOf($user, $here);
@endphp
<div class="zvw">
    @unless (View::hasSection('no_page_back'))
        @include('partials.page-back', ['fallback' => $trail ? (collect($trail)->pluck(1)->filter()->last() ?? url('admin/dashboard')) : url('admin/dashboard'), 'label' => 'Back', 'buttonClass' => 'zvw-back'])
    @endunless
    @if ($trail)
        <ol class="zvw-path" aria-label="Where you are">
            @foreach ($trail as [$name, $address])
                <li>@if ($address)<a href="{{ $address }}">{{ $name }}</a>@else<span @if ($loop->last) aria-current="page" @endif>{{ $name }}</span>@endif</li>
            @endforeach
        </ol>
    @endif
    @if ($levels->count() > 1)
        <div class="zvw-levels" role="group" aria-label="The same page for another level">
            @foreach ($levels as [$level, $address, $chosen])
                <a href="{{ $address }}" @if ($chosen) aria-current="true" @endif>{{ $level->name }}</a>
            @endforeach
        </div>
    @endif
</div>
