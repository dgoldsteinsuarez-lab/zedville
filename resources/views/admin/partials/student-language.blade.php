{{-- The language of one student, on the student's own page (Admin's details and the tutor's snapshot). Expects $student. --}}
@php $sees = \App\Support\StudentLanguage::of($student); @endphp
<div class="card mb-4" id="language">
    <div class="card-header">Language <span class="text-muted small">(sees Zedville in {{ \App\Support\StudentLanguage::label($sees['language'], $sees['level']) }}{{ $sees['picked'] ? ', the student\'s own choice' : '' }})</span></div>
    <form method="POST" action="{{ route('admin.student-languages') }}" class="card-body">
        @csrf
        @method('PUT')
        <div class="row g-2 align-items-end" style="max-width: 760px">
            @include('admin.partials.student-language-selects', ['student' => $student, 'wrap' => ['<div class="col-md-5">', '</div>']])
            <div class="col-md-2"><button type="submit" class="btn btn-sm btn-primary w-100">Save</button></div>
        </div>
        <div class="form-text mt-2">{{ $sees['locked'] ? 'The class has only one language: this student always sees the one chosen here.' : 'The class lets its students switch: this student starts in the one chosen here and can change it.' }}</div>
    </form>
</div>
