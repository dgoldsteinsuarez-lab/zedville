{{-- The Admin's menu, of each role (App\Support\AdminMap; Daniel, 2026-12-30: «más intuitiva … para una persona que empieza»):
     always with its names, in a few groups. A group opens when it is pressed, never by itself (Daniel, 2026-10-28), and the
     one of the page being seen is open. A level's name goes to its own page, which says what each thing is for; its arrow
     shows the list here. Expects $user and $here. --}}
@php
    $waiting = \App\Services\AdminHome::waiting($user);
    $isHere = fn ($page) => $here && $here->key === $page->key && (int) optional($here->level)->id === (int) optional($page->level)->id;
@endphp
<nav class="zvm" id="adminMenu" aria-label="Menu">
    @foreach (\App\Support\AdminMap::menu($user, $here) + ['foot' => \App\Support\AdminMap::foot($user)] as $label => $entries)
        <div class="zvm-block{{ $label === 'foot' ? ' zvm-foot' : '' }}">
            @if ($label !== '' && $label !== 'foot')<p class="zvm-label">{{ $label }}</p>@endif
            @foreach ($entries as $entry)
                @if (!isset($entry->parts))
                    <a class="zvm-row" href="{{ $entry->url }}" title="{{ $entry->what }}" @if ($isHere($entry)) aria-current="page" @endif @if ($entry->blank) target="_blank" rel="noopener" @endif>
                        @include('layouts.partials.admin-icon', ['icon' => $entry->icon, 'colour' => $entry->colour])
                        <span class="navTxt">{{ $entry->name }}</span>
                    </a>
                @else
                    @php $count = $entry->level ? 0 : $entry->parts['']->sum(fn ($page) => $waiting[$page->key]->count ?? 0); @endphp
                    <div @class(['zvm-group', 'is-open' => $entry->open])>
                        <div class="zvm-head">
                            @if ($entry->url)
                                <a class="zvm-row" href="{{ $entry->url }}" title="{{ $entry->what }}" @if ($here && $here->key === 'level' && $entry->open) aria-current="page" @endif>
                                    @include('layouts.partials.admin-icon', ['icon' => $entry->icon, 'colour' => $entry->colour])
                                    <span class="navTxt">{{ $entry->name }}</span>
                                </a>
                            @endif
                            <button type="button" class="{{ $entry->url ? 'zvm-arrow' : 'zvm-row' }}" aria-expanded="{{ $entry->open ? 'true' : 'false' }}" aria-controls="menu-{{ $entry->key }}"
                                @if ($entry->url) aria-label="The pages of {{ $entry->name }}" @else title="{{ $entry->what }}" @endif>
                                @unless ($entry->url)
                                    @include('layouts.partials.admin-icon', ['icon' => $entry->icon, 'colour' => $entry->colour])
                                    <span class="navTxt">{{ $entry->name }}</span>
                                    @if ($count)<span class="zvm-count" title="{{ $count }} waiting for you">{{ $count }}</span>@endif
                                @endunless
                                <svg class="zvm-chevron" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                            </button>
                        </div>
                        <div class="zvm-in" id="menu-{{ $entry->key }}" @unless ($entry->open) hidden @endunless>
                            @foreach ($entry->parts as $part => $pages)
                                @if ($part !== '')<p class="zvm-part">{{ $part }}</p>@endif
                                @foreach ($pages as $page)
                                    <a class="zvm-page" href="{{ $page->url }}" title="{{ $page->what }}" @if ($isHere($page)) aria-current="page" @endif>
                                        <span class="navTxt">{{ $page->name }}</span>
                                        @if (!$entry->level && isset($waiting[$page->key]))<span class="zvm-count">{{ $waiting[$page->key]->count }}</span>@endif
                                    </a>
                                @endforeach
                            @endforeach
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    @endforeach
</nav>
