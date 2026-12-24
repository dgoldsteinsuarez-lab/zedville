{{-- An emoji as a big 3D picture; the emoji itself where the set has none. --}}
@props(['e'])
@if ($picture = \App\Support\Icon::url($e))
    <img src="{{ $picture }}" alt="" draggable="false" {{ $attributes->merge(['class' => 'zi3']) }}>
@else
    <span aria-hidden="true" {{ $attributes->merge(['class' => 'zi3']) }}>{{ $e }}</span>
@endif
