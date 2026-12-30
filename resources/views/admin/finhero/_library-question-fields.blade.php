{{-- The fields of a question of a Library lesson, for a new one ($question null) and for a change. --}}
@php $id = $question->id ?? 'new'; @endphp
<div class="mb-3">
    <label class="form-label" for="q-{{ $id }}">Question</label>
    <textarea name="question_text" id="q-{{ $id }}" class="form-control" rows="2" required>{{ $question->question_text ?? '' }}</textarea>
</div>
<span class="form-label d-block">Answers <span class="text-muted">(two at least; mark the right one)</span></span>
<div class="row g-2 mb-3">
    @for ($i = 0; $i < 4; $i++)
        @php $option = $question->options[$i] ?? null; @endphp
        <div class="col-md-6">
            <div class="input-group">
                <span class="input-group-text"><input type="radio" name="correct" value="{{ $i }}" @checked($option && $option->is_correct) required aria-label="Answer {{ $i + 1 }} is the right one"></span>
                @if ($option)<input type="hidden" name="option_ids[{{ $i }}]" value="{{ $option->id }}">@endif
                <input type="text" name="options[{{ $i }}]" class="form-control" value="{{ $option->option_text ?? '' }}" maxlength="255" aria-label="Answer {{ $i + 1 }}" placeholder="Answer {{ $i + 1 }}{{ $i < 2 ? '' : ' (optional)' }}">
            </div>
        </div>
    @endfor
</div>
<label class="form-label" for="p-{{ $id }}">Picture <span class="text-muted">(optional{{ ($question->image ?? null) ? '; a new one takes the place of this one' : '' }})</span></label>
<div class="d-flex align-items-center gap-2">
    @if ($question->image ?? null)<img src="{{ asset('uploads/finhero/' . $question->image) }}" alt="" style="width: 56px; height: 56px; object-fit: cover; border-radius: 6px">@endif
    <input type="file" name="image" id="p-{{ $id }}" class="form-control" accept="image/png,image/jpeg,image/webp">
</div>
