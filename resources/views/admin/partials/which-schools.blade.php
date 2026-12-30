{{-- Above a list that can have several schools (petitions, quotes): with a school open, only its own, and the way to the rest, with
     how many of them wait for an answer ($elsewhere). Nothing for the school's own people, nor with no school open. $all, $elsewhere. --}}
@php $open = auth()->user()->isSuperAdmin() ? \App\Models\SchoolDomain::find(session('selected_school')) : null; @endphp
@if ($open)
    <p class="mb-3">
        @if ($all)
            Those of every school. <a href="{{ url()->current() }}">See only those of {{ $open->school_name }}</a>
        @else
            Only those of <b>{{ $open->school_name }}</b>. <a href="{{ url()->current() }}?all=1">See those of every school</a>@if ($elsewhere): {{ $elsewhere === 1 ? 'one more waits' : $elsewhere . ' more wait' }} for your answer @endif
        @endif
    </p>
@endif
