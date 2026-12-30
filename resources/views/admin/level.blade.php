@extends('layouts.admin')

@section('title', $level->name)
@section('own_title', '1')

{{-- A level, before its pages (Daniel, 2026-12-30, «más informativa»): who it is for, its classes in the school chosen and everything a
     class of it can be given, with what each thing is for. $about and $turn: what the home page says of the level (login.levels).
     App\Http\Controllers\Admin\AdminGuideController. --}}
@section('content')
<div class="zvd">
    <h1 class="zv-title">{{ $level->name }} @if ($about)<span class="zv-tag">{{ $about['grades'] }}</span>@endif @if ($turn)<span class="zv-tag">{{ $turn }}</span>@endif</h1>
    @if ($about)
        <p class="zv-what">{{ $about['goal'] }}. <a href="#learns">What this level teaches</a></p>
    @endif

    <section class="zvd-card zvd-now">
        @if (!$school)
            <p>Choose a school at the top of the screen to see here which of its classes are in this level.</p>
        @elseif ($classes->isEmpty())
            <p>{{ $schoolName }} has no class in this level. The level is chosen for each grade, in <a href="{{ url('admin/grades') }}">Grades</a>.</p>
        @else
            <h2>{{ $classes->count() === 1 ? 'The class' : 'The classes' }} of {{ $schoolName }}</h2>
            <ul>
                @foreach ($classes as $class)
                    <li><b>{{ $class->full_name }}</b> {{ $class->students_count }} {{ \Illuminate\Support\Str::plural('student', $class->students_count) }} ·
                        @if ($class->away){{ $class->away }}@elseif ($class->activities){{ $class->activities }} {{ \Illuminate\Support\Str::plural('activity', $class->activities) }} this month @elseif ($class->plan)Automation, plan {{ $class->plan }}@elseif ($class->begins)Automation from {{ $class->begins }}@else<span class="zvd-no">nothing to do yet this month</span>@endif
                        <a href="{{ url('admin/calendar') . '?class=' . $class->id }}">Calendar</a>@if ($classes->count() > 1) <button type="button" data-months-of="{{ $class->id }}" aria-pressed="false" title="What {{ $class->full_name }} has, month by month">Activities</button>@endif</li>
                @endforeach
            </ul>
            {{-- of all of them, and of one when its «Activities» is pressed --}}
            <div class="zv-has" id="levelHas" data-class-months="{{ route('admin.class-months') }}" data-asked="class={{ $classes->pluck('id')->implode(',') }}">@include('admin.partials.class-months')</div>
        @endif
        <p class="zvd-how">
            @if ((int) $level->sort_order < \App\Support\Level::INTERMEDIATE)
                <b>The easy way:</b> <a href="{{ route('admin.spending.automation', ['level' => $level->id]) }}">Automation</a> gives a grade or a class its whole year at once. To add something by hand, open it below, choose the class and the dates, and say whether it is Required or Optional.
            @else
                <b>How to give an activity:</b> open it below, choose the class or the grade and the dates, and say whether it is Required or Optional. The students find it on their calendar.
            @endif
        </p>
    </section>

    @foreach ($group->parts as $part => $pages)
        <section class="zvd-card">
            <h2>{{ $part }}</h2>
            <div class="zvd-pages">
                @foreach ($pages as $page)
                    <a href="{{ $page->url }}"><b>{{ $page->name }}</b><span>{{ $page->what }}</span></a>
                @endforeach
            </div>
        </section>
    @endforeach

    @if ($about)
        <section class="zvd-card" id="learns">
            <h2>What this level teaches</h2>
            <ul class="zvd-list">@foreach ($about['points'] as $point)<li>{{ $point }}</li>@endforeach</ul>
        </section>
    @endif
</div>
@endsection
