{{-- Copies the link where the students of a class make their accounts (SchoolClass::joinLink), and the way to the message that goes with it. $class, and optionally $text --}}
<button type="button" class="btn btn-sm btn-outline-primary text-nowrap ms-1" data-copy="{{ $class->joinLink() }}">{{ $text ?? 'Copy the link' }}</button>@unless (request()->routeIs('admin.registration.*'))<a href="{{ route('admin.registration.index', ['class' => $class->id]) }}" class="btn btn-sm btn-outline-primary text-nowrap ms-1">Message to send</a>@endunless
@include('admin.partials.copy-buttons')
