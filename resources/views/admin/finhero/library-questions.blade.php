@extends('layouts.admin')

@section('title', 'FinHero Library - ' . $module->title)

{{-- The questions of a lesson of the Library, each in a row that opens to change it, as the ones of an exam (curriculum/questions). --}}
@section('content')
<div class="container-fluid">
    <div class="zv-head"><div>
        <h1 class="zv-title">{!! \App\Support\ModuleIcon::html($module->icon) !!} {{ $module->title }}: its questions</h1>
        <p class="zv-what">Press one to change it. They are shared by every school, grade and class that has this lesson.</p>
    </div></div>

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
                @if ($question->image)<span class="zv-tag">With a picture</span>@endif
            </summary>
            <div class="zv-fold-in">
                <form method="POST" action="{{ url('admin/finhero/library-modules/' . $module->id . '/questions/save') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="id" value="{{ $question->id }}">
                    <input type="hidden" name="sort_order" value="{{ $question->sort_order }}">
                    @include('admin.finhero._library-question-fields', ['question' => $question])
                    <div class="d-flex gap-2 mt-3">
                        <button type="submit" class="btn btn-primary">Save the change</button>
                        <button type="submit" form="del-lq-{{ $question->id }}" class="btn btn-outline-danger" onclick="return confirm('Delete this question?')">Delete</button>
                    </div>
                </form>
                <form id="del-lq-{{ $question->id }}" action="{{ url('admin/finhero/library-modules/' . $module->id . '/questions/' . $question->id) }}" method="post" class="d-none">@csrf @method('DELETE')</form>
            </div>
        </details>
    @empty
        <p class="text-muted">It has no questions yet.</p>
    @endforelse

    <details class="zv-fold is-new" id="new" @if ($questions->isEmpty()) open @endif>
        <summary><strong>+ Add a question</strong></summary>
        <div class="zv-fold-in">
            <form method="POST" action="{{ url('admin/finhero/library-modules/' . $module->id . '/questions/save') }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="sort_order" value="{{ $questions->count() + 1 }}">
                @include('admin.finhero._library-question-fields', ['question' => null])
                <button type="submit" class="btn btn-primary mt-3">Add</button>
            </form>
        </div>
    </details>

    {{-- Which levels the module is for: the Library screen of each level offers only its modules (2026-11-02). --}}
    <details class="zv-fold" id="levels">
        <summary><strong>Which levels have this lesson</strong> <span class="zv-fold-say">{{ \App\Support\AdminLevel::names($module->levels) }}</span></summary>
        <div class="zv-fold-in">
            <form method="POST" action="{{ url('admin/finhero/library-modules/' . $module->id . '/levels') }}" class="row g-2">
                @csrf
                @include('admin.partials.levels-field', ['levels' => $module->levels, 'fieldId' => 'module-levels'])
                <div class="col-12"><button class="btn btn-primary">Save the levels</button></div>
            </form>
        </div>
    </details>
</div>
@endsection
