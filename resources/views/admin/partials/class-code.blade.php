{{-- The code of a class and a button that copies only it (the one of join-link copies the whole sign-up link). A click on
     the number selects it without the spaces around it. $class --}}
<span class="fw-semibold" style="user-select:all">{{ $class->classCode }}</span><button type="button" class="btn btn-sm btn-outline-primary text-nowrap ms-2" data-copy="{{ $class->classCode }}">Copy the code</button>
@include('admin.partials.copy-buttons')
