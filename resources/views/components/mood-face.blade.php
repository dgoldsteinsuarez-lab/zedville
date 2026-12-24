@props(['mood', 'size' => 44])
{{-- The face of a mood on the Mood Meter, in the colour of its corner: the same
     drawing as on the City Mood page (Dashboard and City Hall). --}}
@php
    $id = \App\Services\CityMood::key($mood);
    $c = ['HU' => '#dc2626', 'HC' => '#d97706', 'LU' => '#2563eb', 'LC' => '#1aaa8e'][\App\Services\CityMood::corner($id) ?? 'LC'];
@endphp
<svg width="{{ $size }}" height="{{ $size }}" viewBox="0 0 60 60" fill="none" stroke="{{ $c }}" stroke-width="2.2" stroke-linecap="round" aria-hidden="true" {{ $attributes }}>
    <circle cx="30" cy="30" r="22"/>
    @if (in_array($id, ['ecstatic', 'excited'], true))
        <path d="M21 26 Q23 23 25 26M35 26 Q37 23 39 26" stroke-width="2"/>
    @else
        @if (in_array($id, ['furious', 'angry'], true))<path d="M20 21 L26 24M34 24 L40 21" stroke-width="2"/>@endif
        <g fill="{{ $c }}" stroke="none"><circle cx="23" cy="26" r="2"/><circle cx="37" cy="26" r="2"/></g>
    @endif
    @if (in_array($id, ['happy', 'ecstatic', 'excited', 'joyful', 'calm', 'serene'], true))
        <path d="M21 35 Q30 43 39 35"/>
    @elseif (in_array($id, ['furious', 'angry', 'hopeless', 'lonely'], true))
        <path d="M21 39 Q30 33 39 39"/>
    @elseif ($id === 'worried')
        <ellipse cx="30" cy="38" rx="5" ry="4" stroke-width="2"/>
    @else
        <path d="M22 38 L38 38"/>
    @endif
</svg>
