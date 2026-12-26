@extends('layouts.admin')

@section('title', 'School forms')

@section('content')
{{-- The forms schools fill in before they start (Admin\SchoolFormController; Daniel, 2026-12-25). --}}
@php
    $states = ['answered' => ['Answered: set it up', '#FFE9C7', '#7A4300'], 'waiting' => ['Waiting for the school', '#E8EEF6', '#2F4366'],
        'ready' => ['School created', '#D9F3E8', '#075E45'], 'closed' => ['Closed', '#ECECEC', '#4A4A4A']];
    $new = $forms->firstWhere('id', session('new_form'));
@endphp
<style>
    .zsf { max-width: 1180px; } .zsf-intro { max-width: 84ch; line-height: 1.55; }
    .zsf-state { display: inline-block; padding: 3px 11px; border-radius: 99px; font-size: 13px; font-weight: 700; white-space: nowrap; }
    .zsf-text { width: 100%; min-height: 236px; padding: 12px 14px; border: 1px solid #CFDAD6; border-radius: 10px; font-size: 15px; line-height: 1.5; background: #FAFCFB; }
    .zsf td { vertical-align: middle; } .zsf-do { display: flex; flex-wrap: wrap; gap: 6px; justify-content: flex-end; }
</style>
<div class="container-fluid zsf">
    <h2 class="mb-1">School forms</h2>
    <p class="text-muted zsf-intro">A school fills in its form before it starts: the school, and for each class its level, the minutes a month, the language and whether the students can change it.
        Make a link, send it, and when the answers come you create the school from them with one button.</p>

    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if ($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach (array_unique($errors->all()) as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

    @if ($new)
        <div class="card mb-4" style="border: 2px solid #016950">
            <div class="card-body">
                <h5 class="mb-2">Send this to {{ $new->name }}</h5>
                <textarea class="zsf-text" id="new-message" readonly>{{ $new->message() }}</textarea>
                <button type="button" class="btn btn-primary mt-2" data-copy="{{ $new->message() }}">Copy the message</button>
                <button type="button" class="btn btn-outline-primary mt-2" data-copy="{{ $new->link() }}">Copy only the link</button>
            </div>
        </div>
    @endif

    <div class="card mb-4">
        <form method="POST" action="{{ route('admin.school-forms.store') }}" class="card-body row g-3 align-items-end">
            @csrf
            <div class="col-md-6"><label class="form-label" for="form-name">School</label><input id="form-name" name="name" class="form-control" maxlength="255" required value="{{ old('name') }}" placeholder="For you, to know which one it is"></div>
            <div class="col-md-3"><label class="form-label" for="form-language">Language of the form</label>
                <select id="form-language" name="language" class="form-select">@foreach (config('zedville.languages') as $code => $language)<option value="{{ $code }}" @selected(old('language', 'en') === $code)>{{ $language }}</option>@endforeach</select></div>
            <div class="col-md-3"><button type="submit" class="btn btn-primary w-100">Make the link</button></div>
        </form>
    </div>

    @if ($forms->isEmpty())
        <div class="alert alert-info">No forms yet.</div>
    @else
        <div class="card"><div class="table-responsive"><table class="table mb-0">
            <thead><tr><th>School</th><th>Classes</th><th>Answers</th><th>State</th><th></th></tr></thead>
            <tbody>
                @foreach ($forms as $form)
                    @php [$label, $back, $ink] = $states[$form->state()]; @endphp
                    <tr>
                        <td><a href="{{ route('admin.school-forms.show', $form) }}"><strong>{{ $form->name }}</strong></a><br><span class="text-muted small">Link made on {{ $form->created_at->format('j M Y') }}, in {{ config('zedville.languages')[$form->language] ?? $form->language }}</span></td>
                        <td>{{ $form->sent_at ? count($form->classes()) . ' (' . array_sum(array_column($form->classes(), 'students')) . ' students)' : '—' }}</td>
                        <td>{{ $form->sent_at?->format('j M Y, H:i') ?? '—' }}</td>
                        <td><span class="zsf-state" style="background: {{ $back }}; color: {{ $ink }}">{{ $label }}</span></td>
                        <td><div class="zsf-do">
                            <a href="{{ route('admin.school-forms.show', $form) }}" class="btn btn-sm {{ $form->state() === 'answered' ? 'btn-primary' : 'btn-outline-secondary' }}">{{ $form->sent_at ? 'See the answers' : 'Open' }}</a>
                            @if ($form->isOpen())<button type="button" class="btn btn-sm btn-outline-primary" data-copy="{{ $form->message() }}">Copy the message</button>@endif
                        </div></td>
                    </tr>
                @endforeach
            </tbody>
        </table></div></div>
    @endif
</div>
@include('admin.partials.copy-buttons')
@endsection
