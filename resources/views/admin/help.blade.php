@extends('layouts.admin')

@section('title', 'Help')

{{-- Help of the Admin (Daniel, 2026-12-30, «para una persona que empieza»): the usual things in a few steps (App\Support\AdminHelp),
     and every page this person has with what it is for (App\Support\AdminMap). The search box finds both. --}}
@section('content')
<div class="zvd">
    @include('admin.partials.start')

    <section class="zvd-card">
        <h2>How do I…?</h2>
        <div class="zvd-questions">
            @foreach ($questions as $one)
                <details id="{{ $one->key }}" name="how">
                    <summary>{{ $one->question }}</summary>
                    <ol>@foreach ($one->steps as $step)<li>{{ $step }}</li>@endforeach</ol>
                </details>
            @endforeach
        </div>
    </section>

    <section class="zvd-card">
        <h2>Every page, with what it is for</h2>
        @foreach ($groups as $group)
            <details class="zvd-group" id="{{ $group->key }}" @if ($groups->sum(fn ($one) => $one->pages->count()) <= 20) open @endif>
            <summary>{{ $group->name }}@if ($group->what) <span>{{ $group->what }}</span>@endif</summary>
            <div class="zvd-pages">
                @foreach ($group->pages as $page)
                    @if ($page->levels ?? null)
                        <div><b>{{ $page->name }}</b><span>{{ $page->what }}</span><span class="zvd-in">@foreach ($page->levels as [$level, $url])<a href="{{ $url }}">{{ $level->name }}</a>@endforeach</span></div>
                    @else
                        <a href="{{ $page->url }}" @if ($page->blank) target="_blank" rel="noopener" @endif><b>{{ $page->name }}</b><span>{{ $page->what }}</span></a>
                    @endif
                @endforeach
            </div>
            </details>
        @endforeach
    </section>
</div>
@endsection
