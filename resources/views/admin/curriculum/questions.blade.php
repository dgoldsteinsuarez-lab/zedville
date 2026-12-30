@extends('layouts.admin')

@section('title', 'Curriculum - ' . $item->title)

{{-- The questions of an activity or an exam, each in a row that opens to change it. --}}
@section('content')
<div class="container-fluid">
    <h1 class="zv-title">{{ $item->title }}</h1>
    <p>In <a href="{{ url('admin/curriculum/categories/' . $item->category_id . '/items') }}">{{ $item->category->name }}</a>{{ $item->category->grade_level_id ? ', of the ' . \App\Models\GradeLevel::whereKey($item->category->grade_level_id)->value('name') : ', for every level' }}. Press a question to change it.</p>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    @forelse ($questions as $question)
        <details class="zv-fold" id="question-{{ $question->id }}">
            <summary>
                <strong>{{ $loop->iteration }}.</strong> <span class="zv-fold-text">{{ \Illuminate\Support\Str::limit($question->question_text, 160) }}</span>
                @if ($question->image || $question->image_2)<span class="zv-tag">With a picture</span>@endif
            </summary>
            <div class="zv-fold-in">
                <form method="POST" action="{{ url('admin/curriculum/items/' . $item->id . '/questions/save') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="id" value="{{ $question->id }}">
                    <input type="hidden" name="sort_order" value="{{ $question->sort_order }}">
                    @include('admin.curriculum._question-fields', ['question' => $question])
                    <div class="d-flex gap-2 mt-3">
                        <button type="submit" class="btn btn-primary">Save the change</button>
                        <button type="submit" form="del-q-{{ $question->id }}" class="btn btn-outline-danger"
                            onclick="return confirm('Delete this question?')">Delete</button>
                    </div>
                </form>
                <form id="del-q-{{ $question->id }}" action="{{ url('admin/curriculum/questions/' . $question->id) }}" method="post" class="d-none">@csrf @method('DELETE')</form>
            </div>
        </details>
    @empty
        <p class="text-muted">It has no questions yet.</p>
    @endforelse

    <details class="zv-fold is-new" id="new" @if ($questions->isEmpty()) open @endif>
        <summary><strong>+ Add a question</strong></summary>
        <div class="zv-fold-in">
            <form method="POST" action="{{ url('admin/curriculum/items/' . $item->id . '/questions/save') }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="sort_order" value="{{ $questions->count() + 1 }}">
                @include('admin.curriculum._question-fields', ['question' => null])
                <button type="submit" class="btn btn-primary mt-3">Add</button>
            </form>
        </div>
    </details>
</div>
@endsection
