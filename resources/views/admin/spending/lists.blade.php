@extends('layouts.admin')

@section('title', 'Shopping lists')

@section('content')
@php
    $groupNames = ['protein' => 'Proteins', 'carbs' => 'Carbohydrates', 'vegetables' => 'Vegetables', 'fruit' => 'Fruit', 'dairy' => 'Dairy', 'fats' => 'Fats'];
    $byShop = $products->groupBy('type');
    $canEdit = auth()->user()->isOwner(); // the same for every school: a Super Admin sees them
@endphp
<div class="container-fluid">
    <p>To give one of these lists to a class, open <a href="{{ url('admin/education/spending-activity') }}">{{ \App\Support\AdminMap::name('spending') }}</a>.</p>
    <details class="zv-how"><summary>How a list works</summary>
        <p>Each activity is a short shopping list with a budget. Students buy what is on it - nothing else - and stay within the budget;
            something off the list is refused with the reason. A line asks for a number of products: from a food group (Supermarket), from a few
            products you name (one shop), or anything from one shop. The same product may count more than once (e.g. two of the same fruit).</p>
        <p>A <strong>food list</strong>'s budget leaves room for what students choose: it is at least {{ \App\Services\ShoppingList::ROOM * 100 }}% of the
            way from the cheapest basket to the dearest one (rounded up to Ƶ 5) - a lower budget is raised when you save.</p>
    </details>

    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if ($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    @foreach ($canEdit ? $activities->push(null) : $activities as $activity)
        @php
            $isNew = $activity === null;
            $list = $isNew ? [['qty' => 1, 'products' => []]] : ($activity->shopping_list ?? []);
            $formId = $isNew ? 'new' : $activity->id;
        @endphp
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-start gap-3">
                <div style="min-width: 0; line-height: 1.5">
                    @if ($isNew)
                        <strong>+ New activity</strong>
                    @else
                        @php $lines = \App\Services\ShoppingList::lines($activity); $range = \App\Services\ShoppingList::range($lines); @endphp
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <span class="zv-tag {{ $activity->type === 'low' ? 'zv-tag--blue' : 'zv-tag--red' }}">{{ $activity->type === 'low' ? 'Low' : 'High' }} Spending</span>
                            <strong>{{ $activity->number }}. {{ $activity->title }}</strong>
                            <span class="zv-tag zv-tag--amber">Budget Ƶ {{ number_format($activity->budget, 2) }}</span>
                            <span class="zv-tag">{{ \App\Support\AdminLevel::names($activity->levels) }}</span>
                        </div>
                        <div class="mt-1">{{ collect($lines)->map(fn ($l) => \App\Services\ShoppingList::label($l))->implode(' · ') }}</div>
                        <div class="small text-muted" title="What the list costs bought all at the cheapest and all at the dearest">{{ str_replace(',', ', ', $activity->shop) }} → {{ $activity->destination }} · the list costs Ƶ {{ number_format($range['min'], 2) }}–{{ number_format($range['max'], 2) }} · suggested budget Ƶ {{ number_format(\App\Services\ShoppingList::suggestedBudget($lines), 0) }}</div>
                    @endif
                </div>
                @if ($canEdit)<button class="btn btn-sm btn-outline-primary flex-shrink-0" type="button" data-bs-toggle="collapse" data-bs-target="#list-{{ $formId }}">{{ $isNew ? 'Create' : 'Change' }}</button>@endif
            </div>
            @if ($canEdit)
            <div class="collapse" id="list-{{ $formId }}">
                <form method="POST" action="{{ $isNew ? route('admin.spending.lists.store') : route('admin.spending.lists.update', $activity) }}" class="card-body">
                    @csrf
                    @unless ($isNew) @method('PUT') @endunless
                    <div class="row g-3 mb-2">
                        <div class="col-md-2"><label class="form-label">Kind</label>
                            <select name="type" class="form-select">
                                <option value="high" @selected(($activity->type ?? 'low') === 'high')>High Spending</option>
                                <option value="low" @selected(($activity->type ?? 'low') === 'low')>Low Spending</option>
                            </select></div>
                        <div class="col-md-4"><label class="form-label">Title</label><input name="title" class="form-control" required value="{{ $activity->title ?? '' }}"></div>
                        <div class="col-md-2"><label class="form-label">Delivered to</label><input name="destination" class="form-control" required value="{{ $activity->destination ?? '' }}"></div>
                        <div class="col-md-2"><label class="form-label">Budget (Ƶ)</label><input name="budget" type="number" step="0.01" min="1" class="form-control" required value="{{ $activity->budget ?? '' }}"></div>
                        <div class="col-12"><label class="form-label">Mission</label><textarea name="mission" class="form-control" rows="2" required>{{ $activity->mission ?? '' }}</textarea></div>
                        @include('admin.partials.levels-field', ['levels' => $activity->levels ?? null, 'isNew' => $isNew, 'fieldId' => 'list-levels-' . $formId])
                    </div>

                    <label class="form-label fw-semibold mt-2">Shopping list</label>
                    <div class="zv-lines" data-next="{{ count($list) }}">
                        @foreach ($list as $i => $line)
                            @include('admin.spending._list-line', ['i' => $i, 'line' => $line])
                        @endforeach
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-secondary mt-1 zv-add-line">+ Add a line</button>

                    <details class="mt-3">
                        <summary class="small">Translations (title, mission, delivered to) - the 10 original activities already have theirs</summary>
                        <div class="row g-2 mt-1">
                            @foreach (['es' => 'Spanish', 'fr' => 'French', 'de' => 'German'] as $lang => $language)
                                <div class="col-md-4">
                                    <div class="small fw-semibold">{{ $language }}</div>
                                    <input name="translations[{{ $lang }}][title]" class="form-control form-control-sm mb-1" placeholder="Title" value="{{ $activity->translations[$lang]['title'] ?? '' }}">
                                    <textarea name="translations[{{ $lang }}][mission]" class="form-control form-control-sm mb-1" rows="2" placeholder="Mission">{{ $activity->translations[$lang]['mission'] ?? '' }}</textarea>
                                    <input name="translations[{{ $lang }}][destination]" class="form-control form-control-sm" placeholder="Delivered to" value="{{ $activity->translations[$lang]['destination'] ?? '' }}">
                                </div>
                            @endforeach
                        </div>
                    </details>

                    <button class="btn btn-primary mt-3">Save</button>
                </form>
            </div>
            @endif
        </div>
    @endforeach
</div>

{{-- one line's fields, copied by "+ Add a line" --}}
<template id="zvLineTemplate">@include('admin.spending._list-line', ['i' => '__I__', 'line' => ['qty' => 1, 'products' => []]])</template>

<script>
    // the line's value fields follow its kind (food group / products / a shop)
    function zvLineKind(row) {
        const kind = row.querySelector('.zv-kind').value;
        row.querySelectorAll('[data-for]').forEach((el) => { el.hidden = el.dataset.for !== kind; });
    }
    document.querySelectorAll('.zv-line').forEach(zvLineKind);
    document.addEventListener('change', (e) => { if (e.target.classList.contains('zv-kind')) zvLineKind(e.target.closest('.zv-line')); });
    document.addEventListener('click', (e) => {
        if (e.target.classList.contains('zv-remove-line')) {
            const lines = e.target.closest('.zv-lines');
            if (lines.querySelectorAll('.zv-line').length > 1) e.target.closest('.zv-line').remove();
        }
        if (e.target.classList.contains('zv-add-line')) {
            const lines = e.target.previousElementSibling;
            const i = Number(lines.dataset.next);
            lines.dataset.next = i + 1;
            lines.insertAdjacentHTML('beforeend', document.getElementById('zvLineTemplate').innerHTML.replaceAll('__I__', i));
            zvLineKind(lines.lastElementChild);
        }
    });
</script>
@endsection
