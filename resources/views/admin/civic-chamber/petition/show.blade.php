@extends('layouts.admin')

@section('title', $petition->title)

{{-- One petition and its answer. One form: what is written goes with any of the buttons (2026-12-30: whoever wrote the answer and
     pressed «Approve» without saving it first lost it), and each button says what the students see afterwards. --}}
@section('content')
<style>
    .zv-pet { max-width: 900px; } .zv-pet-text { margin: 0; font-size: 16px; line-height: 1.55; }
    .zv-pet-do { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 14px; margin-top: 16px; } .zv-pet-do > div { display: flex; flex-direction: column; gap: 8px; padding: 14px; border: 1px solid #DCE5E1; border-radius: 12px; }
    .zv-pet-do p { margin: 0; font-size: 14px; line-height: 1.45; } .zv-pet-do .btn { align-self: flex-start; }
</style>
<div class="container-fluid"><div class="zv-pet">
    <div class="zv-head"><div>
        <h1 class="zv-title">{{ $petition->title }} @include('admin.civic-chamber.petition.state')</h1>
        <p class="zv-what">From @include('admin.civic-chamber.petition.author'), for {{ $petition->audience() }} · {{ $petition->created_at->format('j M Y') }} · {{ $petition->signatures_count }} {{ Str::plural('signature', $petition->signatures_count) }}</p>
    </div></div>

    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if ($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

    <div class="card mb-3"><div class="card-body"><p class="zv-pet-text">{!! nl2br(e($petition->description)) !!}</p></div></div>

    @if ($answers)
        <form method="POST" action="{{ url('admin/petition/update-feedback/' . $petition->id) }}" class="card"><div class="card-body">
            @csrf
            <label class="form-label" for="answer"><strong>Your answer</strong></label>
            <textarea class="form-control" id="answer" name="tutor_feedback" rows="4" placeholder="Say why, in a sentence or two.">{{ old('tutor_feedback', $petition->tutor_feedback) }}</textarea>
            <div class="zv-pet-do">
                @if ($petition->status !== 'approved')
                    <div><button class="btn btn-success" formaction="{{ url('admin/petition/approve/' . $petition->id) }}">Approve</button>
                        <p>The students can read it and sign it for three months. They don't see who wrote it.</p></div>
                @endif
                @if ($petition->status !== 'rejected')
                    <div><button class="btn btn-outline-danger" formaction="{{ url('admin/petition/reject/' . $petition->id) }}">Reject</button>
                        <p>Only its author sees it, with your answer.</p></div>
                @endif
                @if ($petition->status !== 'closed')
                    <div><button class="btn btn-outline-secondary" formaction="{{ url('admin/petition/close/' . $petition->id) }}">Close</button>
                        <p>Nobody can sign it any more. The students read it with your answer, among the past petitions.</p></div>
                @endif
                <div><button class="btn btn-outline-primary">Save the answer</button>
                    <p>Only the answer: the petition stays as it is.</p></div>
            </div>
        </div></form>
    @elseif ($petition->tutor_feedback)
        <div class="card"><div class="card-body"><strong>The answer</strong><p class="zv-pet-text mt-2">{!! nl2br(e($petition->tutor_feedback)) !!}</p></div></div>
    @endif
</div></div>
@endsection
