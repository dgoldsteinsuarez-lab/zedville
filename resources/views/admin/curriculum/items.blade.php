@extends('layouts.admin')

@section('title', 'Curriculum - ' . $category->name)

{{-- What is in a category of the Academy: each thing in a row that opens to change it, and its questions one press away
     (Daniel, 2026-12-30: until then every row was a form without names). --}}
@section('content')
<div class="container-fluid">
    <h1 class="zv-title">{{ $category->name }}</h1>
    <p>{{ $category->grade_level_id ? 'What the students of the ' . \App\Models\GradeLevel::whereKey($category->grade_level_id)->value('name') . ' find in this part of the Academy.' : 'For the students of every level.' }} Press one to change it, or its questions to write them.
        @if ($category->grade_level_id)<a href="{{ url('admin/curriculum/levels/' . $category->grade_level_id . '/categories') }}">Every category</a>@endif</p>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    @forelse ($items as $item)
        <details class="zv-fold" id="item-{{ $item->id }}">
            <summary>
                <strong>{{ $item->title }}</strong>
                @if ($item->is_real_exam)<span class="zv-tag">Exam</span>@endif
                @if (!$item->is_active)<span class="zv-tag is-off">The students don't see it</span>@endif
                <span class="text-muted small">{{ $item->type === 'quiz' ? '' : 'Text or graphic' }}{{ $item->start_date ? ($item->type === 'quiz' ? '' : ' · ') . $item->start_date->format('j M Y') . ($item->end_date ? ' – ' . $item->end_date->format('j M Y') : '') : '' }}</span>
                @if ($item->type === 'quiz')
                    <span class="zv-fold-say"><a href="{{ url('admin/curriculum/items/' . $item->id . '/questions') }}" class="btn btn-sm btn-primary">{{ $item->questions_count }} {{ \Illuminate\Support\Str::plural('question', $item->questions_count) }}</a></span>
                @endif
            </summary>
            <div class="zv-fold-in">
                <form method="POST" action="{{ url('admin/curriculum/items/' . $item->id) }}" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    @include('admin.curriculum._item-fields', ['item' => $item, 'order' => $item->sort_order])
                    <div class="d-flex gap-2 mt-3">
                        <button type="submit" class="btn btn-primary">Save the change</button>
                        <button type="submit" form="del-item-{{ $item->id }}" class="btn btn-outline-danger"
                            onclick="return confirm('Delete this and all its questions and results?')">Delete</button>
                    </div>
                </form>
                <form id="del-item-{{ $item->id }}" action="{{ url('admin/curriculum/items/' . $item->id) }}" method="post" class="d-none">@csrf @method('DELETE')</form>
            </div>
        </details>
    @empty
        <p class="text-muted">There is nothing in this category yet.</p>
    @endforelse

    <details class="zv-fold is-new" id="new" @if ($items->isEmpty() || old('_new')) open @endif>
        <summary><strong>+ Add an activity, an exam or a graphic</strong> <span class="zv-fold-say">the questions are written afterwards</span></summary>
        <div class="zv-fold-in">
            <form method="POST" action="{{ url('admin/curriculum/categories/' . $category->id . '/items') }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="_new" value="1">
                @include('admin.curriculum._item-fields', ['item' => null, 'order' => $items->count() + 1])
                <button type="submit" class="btn btn-primary mt-3">Add</button>
            </form>
        </div>
    </details>
</div>
@endsection
