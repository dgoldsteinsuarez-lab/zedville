{{-- Copies the link where the students of a class make their accounts (SchoolClass::joinLink). $class, and optionally $text --}}
<button type="button" class="btn btn-sm btn-outline-primary text-nowrap ms-1" data-copy="{{ $class->joinLink() }}">{{ $text ?? 'Copy the link' }}</button>
@include('admin.partials.copy-buttons')
