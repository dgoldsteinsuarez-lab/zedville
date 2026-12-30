@extends('layouts.admin')

@section('title', 'Curriculum - ' . $level->name)

@section('title_actions')<a href="{{ url('admin/curriculum') }}" class="btn btn-outline-primary">{{ \App\Support\AdminMap::name('curriculum') }}</a>@endsection

{{-- What is written for the level, category by category; to change one, its row opens (Daniel, 2026-12-30). --}}
@section('content')
<div class="container-fluid">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    <p>The students of the {{ $level->name }} find these categories in the Academy. Open one to write what is in it: activities and exams with questions, or graphics with a text.</p>

    @forelse ($categories as $category)
        <details class="zv-fold" id="category-{{ $category->id }}">
            <summary>
                <strong>{{ $category->name }}</strong>
                @if ($category->is_pisa_practice)<span class="zv-tag">{{ \App\Support\AdminMap::name('pisa') }}</span>@endif
                <span class="text-muted small">{{ $category->items_count ?: 'Nothing' }} in it</span>
                <span class="zv-fold-say"><a href="{{ url('admin/curriculum/categories/' . $category->id . '/items') }}" class="btn btn-sm btn-primary">Open</a></span>
            </summary>
            <div class="zv-fold-in">
                <form method="POST" action="{{ url('admin/curriculum/categories/' . $category->id) }}" class="row g-3 align-items-end">
                    @csrf @method('PUT')
                    <div class="col-md-5">
                        <label class="form-label" for="cat-name-{{ $category->id }}">Name</label>
                        <input type="text" id="cat-name-{{ $category->id }}" name="name" value="{{ $category->name }}" class="form-control" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label" for="cat-order-{{ $category->id }}">Place in the list</label>
                        <input type="number" id="cat-order-{{ $category->id }}" name="sort_order" value="{{ $category->sort_order }}" class="form-control" required min="1">
                    </div>
                    <div class="col-md-5 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Save the change</button>
                        <button type="submit" form="del-cat-{{ $category->id }}" class="btn btn-outline-danger"
                            onclick="return confirm('Delete this category and everything in it?')">Delete</button>
                    </div>
                </form>
                <form id="del-cat-{{ $category->id }}" action="{{ url('admin/curriculum/categories/' . $category->id) }}" method="post" class="d-none">@csrf @method('DELETE')</form>
            </div>
        </details>
    @empty
        <p class="text-muted">No categories yet.</p>
    @endforelse

    <details class="zv-fold is-new" id="new" @if ($categories->isEmpty() || old('_new')) open @endif>
        <summary><strong>+ Add a category</strong> <span class="zv-fold-say">for example, Insurance or Credit</span></summary>
        <div class="zv-fold-in">
            <form method="POST" action="{{ url('admin/curriculum/levels/' . $level->id . '/categories') }}" class="row g-3 align-items-end">
                @csrf
                <input type="hidden" name="_new" value="1">
                <div class="col-md-5">
                    <label class="form-label" for="new-name">Name</label>
                    <input type="text" id="new-name" name="name" class="form-control" value="{{ old('_new') ? old('name') : '' }}" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label" for="new-order">Place in the list</label>
                    <input type="number" id="new-order" name="sort_order" class="form-control" value="{{ $categories->count() + 1 }}" required min="1">
                </div>
                <div class="col-md-3"><button type="submit" class="btn btn-primary">Add</button></div>
            </form>
        </div>
    </details>
</div>
@endsection
