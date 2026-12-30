{{-- The fields of a question of the Academy, new ($question null) or to change. --}}
@php $of = $question ? $question->id : 'new'; @endphp
<div class="row g-3">
    <div class="col-12">
        <label class="form-label" for="q-text-{{ $of }}">Question</label>
        <textarea id="q-text-{{ $of }}" name="question_text" class="form-control" rows="2" required>{{ $question->question_text ?? '' }}</textarea>
    </div>
    <div class="col-12">
        <span class="form-label d-block">Answers: at least two, and mark the right one</span>
        <div class="row g-2">
            @for ($i = 0; $i < 4; $i++)
                @php $option = $question->options[$i] ?? null; @endphp
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text">
                            <input type="radio" class="form-check-input mt-0" name="correct" value="{{ $i }}" @checked($option && $option->is_correct) @required(!$question) aria-label="Answer {{ $i + 1 }} is the right one">
                        </span>
                        @if ($option)
                            <input type="hidden" name="option_ids[{{ $i }}]" value="{{ $option->id }}">
                        @endif
                        <input type="text" name="options[{{ $i }}]" class="form-control" value="{{ $option->option_text ?? '' }}" aria-label="Answer {{ $i + 1 }}" placeholder="Answer {{ $i + 1 }}{{ $i < 2 ? '' : ' (optional)' }}">
                    </div>
                </div>
            @endfor
        </div>
    </div>
    <div class="col-12">
        <label class="form-label" for="q-why-{{ $of }}">Why is the right answer right? (optional)</label>
        <textarea id="q-why-{{ $of }}" name="explanation" class="form-control" rows="2">{{ $question->explanation ?? '' }}</textarea>
        <div class="form-text">The student reads it after a practice, never in an exam.</div>
    </div>
    @foreach (['image' => 'Picture or graphic (optional)', 'image_2' => 'Second picture, to compare two (optional)'] as $field => $label)
        <div class="col-md-6">
            <label class="form-label" for="q-{{ $field }}-{{ $of }}">{{ $label }}</label>
            <div class="d-flex align-items-center gap-2">
                @if ($question && $question->$field)<img src="{{ asset('uploads/curriculum/' . $question->$field) }}" alt="The picture it has now" style="width:38px;height:38px;object-fit:cover;border-radius:6px;">@endif
                <input type="file" id="q-{{ $field }}-{{ $of }}" name="{{ $field }}" class="form-control" accept="image/png,image/jpeg,image/webp">
            </div>
        </div>
    @endforeach
</div>
