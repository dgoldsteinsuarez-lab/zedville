{{-- The fields of an item of the Academy, new ($item null) or to change. Expects $pisaLevels and $order. --}}
@php $of = $item ? $item->id : 'new'; $was = fn ($field) => old('_new') ? old($field) : null; @endphp
<div class="row g-3">
    <div class="col-md-5">
        <label class="form-label" for="i-title-{{ $of }}">Title</label>
        <input type="text" id="i-title-{{ $of }}" name="title" class="form-control" value="{{ $item->title ?? $was('title') }}" required>
    </div>
    <div class="col-md-7">
        <label class="form-label" for="i-text-{{ $of }}">Text for the student</label>
        <textarea id="i-text-{{ $of }}" name="description" class="form-control" rows="{{ $item && mb_strlen((string) $item->description) > 90 ? 3 : 1 }}">{{ $item->description ?? $was('description') }}</textarea>
    </div>
    <div class="col-md-5">
        <label class="form-label" for="i-type-{{ $of }}">What is it?</label>
        <select id="i-type-{{ $of }}" name="type" class="form-select">
            <option value="quiz" @selected(($item->type ?? $was('type')) === 'quiz')>Questions, with a mark</option>
            <option value="content" @selected(($item->type ?? $was('type')) === 'content')>A text or a graphic, without a mark</option>
        </select>
    </div>
    <div class="col-md-5">
        <label class="form-label" for="i-pisa-{{ $of }}">PISA level (optional)</label>
        <select id="i-pisa-{{ $of }}" name="pisa_proficiency_level_id" class="form-select">
            <option value="">None</option>
            @foreach ($pisaLevels as $pisaLevel)
                <option value="{{ $pisaLevel->id }}" @selected(($item->pisa_proficiency_level_id ?? $was('pisa_proficiency_level_id')) == $pisaLevel->id)>{{ $pisaLevel->domain }} - {{ $pisaLevel->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <label class="form-label" for="i-order-{{ $of }}">Place in the list</label>
        <input type="number" id="i-order-{{ $of }}" name="sort_order" class="form-control" value="{{ $order }}" required min="1">
    </div>
    <div class="col-md-5">
        <label class="form-label" for="i-image-{{ $of }}">Picture or graphic (optional)</label>
        <div class="d-flex align-items-center gap-2">
            @if ($item && $item->image)<img src="{{ asset('uploads/curriculum/' . $item->image) }}" alt="The picture it has now" style="width:38px;height:38px;object-fit:cover;border-radius:6px;">@endif
            <input type="file" id="i-image-{{ $of }}" name="image" class="form-control" accept="image/png,image/jpeg,image/webp">
        </div>
    </div>
    <div class="col-md-7 d-flex flex-wrap align-items-end gap-4">
        <div class="form-check">
            <input type="checkbox" name="is_active" value="1" class="form-check-input" id="i-active-{{ $of }}" @checked($item->is_active ?? true)>
            <label class="form-check-label" for="i-active-{{ $of }}">The students see it</label>
        </div>
        <div class="form-check">
            <input type="checkbox" name="is_real_exam" value="1" class="form-check-input" id="i-exam-{{ $of }}" @checked($item->is_real_exam ?? false)>
            <label class="form-check-label" for="i-exam-{{ $of }}">It is an exam</label>
        </div>
    </div>
    <div class="col-12">
        <details class="zv-how">
            <summary>The days of an exam (optional)</summary>
            <p>With these days, the exam is on the calendar of every class of the level, in every school. To open it for one class, on its own day and with a password, leave them empty and use {{ \App\Support\AdminMap::name('exams') }}.</p>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label" for="i-first-{{ $of }}">First day</label>
                    <input type="date" id="i-first-{{ $of }}" name="start_date" class="form-control" value="{{ $item?->start_date?->format('Y-m-d') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="i-last-{{ $of }}">Last day</label>
                    <input type="date" id="i-last-{{ $of }}" name="end_date" class="form-control" value="{{ $item?->end_date?->format('Y-m-d') }}">
                </div>
            </div>
        </details>
    </div>
</div>
