{{-- The schools to choose one from, with what each still needs ($schools as App\Services\AdminHome::schools() gives them). Pressing one
     opens it. With many, a box that leaves only those with what is written (zv-admin.js). --}}
<form method="POST" action="{{ url('admin/school') }}">
    @csrf
    @if ($schools->count() > 8)<input type="search" class="zvt-filter" placeholder="Find a school" aria-label="Find a school" autocomplete="off">@endif
    <div @class(['zvd-schools', 'zvd-schools--many' => $schools->count() > 8, 'zvd-schools--dense' => $schools->count() > 30])>
        @foreach ($schools as $one)
            <button type="submit" name="school_id" value="{{ $one->id }}">
                <b>{{ $one->school_name }}</b>
                <span>{{ $one->classes }} {{ \Illuminate\Support\Str::plural('class', $one->classes) }} · {{ $one->students }} {{ \Illuminate\Support\Str::plural('student', $one->students) }}</span>
                @if ($one->missing?->isNotEmpty())<small>Still missing: {{ $one->missing->implode(', ') }}</small>@elseif ($one->missing)<small class="is-ready">Ready</small>@endif
            </button>
        @endforeach
    </div>
</form>
