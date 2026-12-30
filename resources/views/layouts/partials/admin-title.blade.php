{{-- The title of a page and what it is for, always as the menu says (App\Support\AdminMap; Daniel, 2026-12-30: «más intuitiva e
     informativa»), and on a page of the levels which one it shows. What the page has to press at the top goes at the right:
     @section('title_actions'). A page with a top of its own: @section('own_title', '1'). Expects $user and $page. --}}
<div class="zv-head">
    <div>
        <h1 class="zv-title">{{ $page->name }}
            @if ($user->isSuperAdmin() && \App\Support\AdminMap::isOfALevel($page->key))
                <span class="zv-level" style="--of: {{ $page->level ? \App\Support\AdminMap::COLOURS[(int) $page->level->sort_order] ?? '#334155' : '#5A6A64' }}" title="{{ $page->level ? 'Only this level\'s activities and classes are shown. Choose another level above.' : 'Every level\'s activities and classes are shown.' }}">{{ $page->level ? 'Level: ' . $page->level->name : 'All levels' }}</span>
            @endif
        </h1>
        <p class="zv-what">{{ $page->what }}</p>
    </div>
    @hasSection('title_actions')<div class="zv-head-do">@yield('title_actions')</div>@endif
</div>
{{-- nobody to give it to: why, and where there is somebody --}}
@if ($nobody = \App\Support\AdminMap::nobody($user, $page))
    <p class="zv-nobody" role="note"><strong>{{ $nobody->school ? $nobody->school . ' has' : 'There is' }} no class in the {{ $page->level->name }}.</strong>
        @if ($nobody->levels->isNotEmpty())
            {{ $nobody->school ? 'Its' : 'The' }} classes are in the
            @foreach ($nobody->levels as [$level, $address])@if ($address)<a href="{{ $address }}">{{ $level->name }}</a>@else{{ $level->name }}@endif{{ $loop->last ? '.' : ($loop->remaining === 1 ? ' and the ' : ', the ') }}@endforeach
        @elseif ($nobody->any)
            Its grades have no level yet: give them one in <a href="{{ route('admin.grades.index') }}">Grades</a>.
        @else
            Make its grades and classes first, in <a href="{{ route('admin.grades.index') }}">Grades</a>.
        @endif
    </p>
@endif
