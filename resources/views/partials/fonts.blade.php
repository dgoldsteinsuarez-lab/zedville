{{-- The typefaces, from Zedville's own server (public/libs/fonts). Asking Google for them would tell Google who opens
     Zedville and when. @include('partials.fonts', ['of' => ['manrope', 'open-sans']]) --}}
@foreach ($of as $family)
    <link href="{{ asset('libs/fonts/' . $family . '.css') }}" rel="stylesheet">
@endforeach
