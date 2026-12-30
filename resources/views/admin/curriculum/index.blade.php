@extends('layouts.admin')

@section('title', 'Curriculum')

{{-- The five levels, and the PISA cases, which are for all of them. --}}
@section('content')
<div class="container-fluid">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="zvd">
        <section class="zvd-card">
            <h2>What do you want to change?</h2>
            <div class="zvd-pages">
                @foreach ($levels as $level)
                    <a href="{{ url('admin/curriculum/levels/' . $level->id . '/categories') }}"><b>{{ $level->name }}</b>
                        <span>{{ ($names[$level->id] ?? collect())->implode(', ') ?: 'Nothing written yet' }}</span></a>
                @endforeach
                @if ($pisa)
                    <a href="{{ url('admin/curriculum/categories/' . $pisa->id . '/items') }}"><b>{{ \App\Support\AdminMap::name('pisa') }}, for every level</b>
                        <span>{{ $pisa->items_count }} {{ \Illuminate\Support\Str::plural('case', $pisa->items_count) }}, and the exam at the end of the year</span></a>
                @endif
            </div>
        </section>
    </div>
</div>
@endsection
