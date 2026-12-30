@extends('layouts.admin')

@section('title', $referendum ? 'Edit the referendum' : 'Ask your own question')

@section('content')
{{-- A tutor's own referendum: what is read before voting and what is read after (Daniel, 2026-12-24). Of one of
     Zedville's, only its last day can be changed. --}}
@php
    $zedvilles = $referendum && $referendum->isZedvilles();
    $value = fn (string $field) => old($field, $referendum ? $referendum->$field : null);
    $date = fn (string $field, $default = null) => old($field, optional($referendum ? $referendum->$field : $default)->toDateString());
@endphp
<div class="container-fluid"><div style="max-width: 900px">
    <div class="zv-head"><div>
        <h1 class="zv-title">{{ $referendum ? 'Edit the referendum' : 'Ask your own question' }}</h1>
        <p class="zv-what">The students vote Yes or No, and nobody sees who voted what.</p>
    </div></div>

    @if ($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    @if (!$referendum && $voters->isEmpty())
        <div class="alert alert-info">You have no classes yet, so there is nobody to ask.</div>
    @else
    <form method="POST" action="{{ $referendum ? route('admin.referendum.update', $referendum->id) : route('admin.referendum.store') }}">
        @csrf
        @if ($referendum)@method('PUT')@endif
        <div class="card mb-3">
            <div class="card-header"><strong>Before voting</strong></div>
            <div class="card-body">
                @if ($zedvilles)
                    <p class="mb-1"><strong>{{ $referendum->title('en') }}</strong></p>
                    <p class="text-muted mb-0">This is one of Zedville's questions, in the four languages, so its text can't be changed. To ask something else, take it out and add your own.</p>
                @else
                    <label class="form-label" for="rf-question">The question</label>
                    <input type="text" class="form-control" id="rf-question" name="question" maxlength="255" required value="{{ $value('question') }}" placeholder="Should our class…?" @disabled($voted > 0)>
                    <div class="form-text mb-3">{{ $voted ? $voted . ' already voted, so the question can no longer be changed.' : 'A decision with a Yes and a No: say what would be done and, if it costs money, who pays. It is shown in the language you write it in.' }}</div>
                    <label class="form-label" for="rf-description">Explanation <span class="text-muted">(optional)</span></label>
                    <textarea class="form-control" id="rf-description" name="description" rows="3" maxlength="2000" placeholder="How things are today">{{ $value('description') }}</textarea>
                    <div class="form-text">Shown on the ballot paper, under the question.</div>
                @endif
            </div>
        </div>
        @unless ($zedvilles)
            <div class="card mb-3">
                <div class="card-header"><strong>After voting</strong> <span class="text-muted">optional</span></div>
                <div class="card-body">
                    <div class="row g-3">
                        @foreach (['yes' => 'What would happen with a Yes', 'no' => 'What would happen with a No'] as $vote => $label)
                            <div class="col-md-6"><label class="form-label" for="rf-{{ $vote }}">{{ $label }}</label>
                                <textarea class="form-control" id="rf-{{ $vote }}" name="{{ $vote }}_text" rows="4" maxlength="1000">{{ $value($vote . '_text') }}</textarea></div>
                        @endforeach
                    </div>
                    <div class="form-text">Each student reads it right after voting, not before.</div>
                </div>
            </div>
        @endunless
        <div class="card mb-3">
            <div class="card-header"><strong>{{ $referendum ? 'When' : 'Who votes and when' }}</strong></div>
            <div class="card-body">
                <div class="row g-3">
                    @unless ($referendum)
                        <div class="col-md-6"><label class="form-label" for="rf-voters">Who votes</label>
                            <select class="form-select" id="rf-voters" name="voters" required>
                                @foreach ($voters as $group => $options)<optgroup label="{{ $group }}">@foreach ($options as $id => $name)<option value="{{ $id }}" @selected(old('voters') === $id)>{{ $name }}</option>@endforeach</optgroup>@endforeach
                            </select></div>
                    @endunless
                    @unless ($zedvilles)
                        <div class="col-md-3"><label class="form-label" for="rf-start">First day</label>
                            <input type="date" class="form-control" id="rf-start" name="start_date" value="{{ $date('start_date', today()) }}"></div>
                    @endunless
                    <div class="col-md-3"><label class="form-label" for="rf-end">Last day to vote</label>
                        <input type="date" class="form-control" id="rf-end" name="end_date" required value="{{ $date('end_date', today()->addDays(14)) }}"></div>
                </div>
                <div class="form-text">The result comes out the day after the last day.{{ $referendum && $referendum->state() === \App\Models\Referendum::CLOSED ? ' A later last day opens it again.' : '' }}</div>
            </div>
        </div>
        <button class="btn btn-primary">{{ $referendum ? 'Save' : 'Create the referendum' }}</button>
    </form>
    @endif
</div></div>
@endsection
