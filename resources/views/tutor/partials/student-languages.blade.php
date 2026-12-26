{{-- The students of a class who need another language or level than the class (Daniel, 2026-12-25). Expects $class with its students. --}}
@php
    $own = $class->students->filter(fn ($student) => \App\Support\StudentLanguage::hasOwn($student));
    $shown = fn ($student) => \App\Support\StudentLanguage::label(...array_slice(array_values(\App\Support\StudentLanguage::of($student)), 0, 2));
@endphp
<details class="border-bottom px-3 py-2" id="student-languages-{{ $class->id }}">
    <summary>
        <strong>Students with their own language:</strong>
        @if ($own->isEmpty())
            none
        @else
            @foreach ($own as $student)<span class="badge bg-info text-dark">{{ $student->nickname ?: $student->name }}: {{ $shown($student) }}</span> @endforeach
        @endif
        <span class="btn btn-sm btn-outline-primary ms-2">Choose</span>
    </summary>
    <form method="POST" action="{{ route('admin.student-languages') }}" class="pt-3">
        @csrf
        @method('PUT')
        <p class="text-muted small mb-2" style="line-height: 1.45; max-width: 900px">
            Everyone starts with the language of the class. Choose another one, or another level, for a student who needs it.
            {{ $class->language_mode === 'locked'
                ? 'This class has only one language: each student always sees the one you choose here.'
                : 'This class lets its students switch: they start in the one you choose here and can change it. When you save, those with their own language start in it again.' }}
        </p>
        <div class="table-responsive">
            <table class="table table-sm align-middle" style="max-width: 900px">
                <thead><tr><th>Student</th><th>Language</th><th>Level</th><th>Sees Zedville in</th></tr></thead>
                <tbody>
                    @foreach ($class->students as $student)
                        <tr>
                            <td>{{ $student->name }}@if ($student->nickname) <span class="text-muted small">({{ $student->nickname }})</span>@endif</td>
                            @include('admin.partials.student-language-selects', ['student' => $student, 'wrap' => ['<td>', '</td>']])
                            <td class="small">{{ $shown($student) }}@if (\App\Support\StudentLanguage::of($student)['picked']) <span class="text-muted">(own choice)</span>@endif</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <button type="submit" class="btn btn-sm btn-primary mb-2">Save the students' languages</button>
    </form>
</details>
