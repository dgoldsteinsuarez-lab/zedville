{{-- The schools to choose one from, inside a form that sends its number: at the top of the Admin, and in the pages that need one
     (App\Http\Middleware\WhichSchool). The Owner sees them by who looks after each. $schools (with superAdmin), and $open: the one being managed. --}}
@php
    $shared = auth()->user()->isOwner() && $schools->contains(fn ($one) => $one->superAdmin);
    // by name; the number tells two people with the same name apart
    $groups = $schools->groupBy(fn ($one) => $shared && $one->superAdmin ? $one->superAdmin->name . '|' . $one->superAdmin->id : '')->sortKeys();
@endphp
@if ($schools->count() > 8)<input type="search" class="zvt-filter" placeholder="Write its name" aria-label="Find a school" autocomplete="off">@endif
<div class="zvt-list">
    @foreach ($groups as $who => $of)
        <div>
            @if ($shared)<p class="zvt-kind">{{ $who === '' ? 'You look after them' : \Illuminate\Support\Str::beforeLast($who, '|') }}</p>@endif
            @foreach ($of as $one)
                <button type="submit" name="school_id" value="{{ $one->id }}" class="zvt-item" @if (($open ?? null) && $one->id === $open->id) aria-current="true" @endif>{{ $one->school_name }}</button>
            @endforeach
        </div>
    @endforeach
    @if ($schools->isEmpty())<p class="zvt-none">{{ auth()->user()->isOwner() ? 'There is no school yet.' : 'You have no school yet.' }}</p>@endif
</div>
