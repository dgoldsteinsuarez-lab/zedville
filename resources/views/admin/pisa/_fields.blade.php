{{-- What is written in a PISA level. $level: the one being changed, or null for a new one. --}}
@php $old = fn (string $field, $kept = null) => $level ? $level->$field : old($field, $kept); @endphp
<div class="col-md-3"><label class="form-label">Domain <input type="text" name="domain" class="form-control" value="{{ $old('domain', 'Financial Literacy') }}" required></label></div>
<div class="col-md-3"><label class="form-label">Name <input type="text" name="name" class="form-control" value="{{ $old('name') }}" required placeholder="Level 3"></label></div>
<div class="col-md-2"><label class="form-label">Order <input type="number" name="sort_order" class="form-control" value="{{ $old('sort_order') }}" required min="1"></label></div>
<div class="col-md-2"><label class="form-label">From (points) <input type="number" step="0.01" name="min_score" class="form-control" value="{{ $old('min_score') }}"></label></div>
<div class="col-md-2"><label class="form-label">To (points) <input type="number" step="0.01" name="max_score" class="form-control" value="{{ $old('max_score') }}"></label></div>
<div class="col-12"><label class="form-label w-100">What it asks for <textarea name="description" class="form-control" rows="3">{{ $old('description') }}</textarea></label></div>
