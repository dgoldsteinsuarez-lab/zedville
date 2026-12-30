{{-- The quote of the city (App\Models\CityProposal::quote) between the marks of the student's language, and whose it is.
     On the Dashboard, on the sign beside the City Map and in City Hall; each place gives it its own size and colour. --}}
@props(['quote'])
<p {{ $attributes->merge(['class' => 'zv-cityquote']) }}><em>{{ __('cityhall.quoted', ['text' => $quote->text]) }}</em>@if ($quote->credit) <small>{{ $quote->credit }}</small>@endif</p>
