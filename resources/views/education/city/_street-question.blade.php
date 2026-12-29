{{-- Under the biography of the street of the month: what made that person famous, one of three, and what it has to do with the student's
     own life (lang visits: 'famous' and 'life'). Kept by zvVisit('street'). Expects $monthStreet and $visits. --}}
@php
    $id = (int) $monthStreet->id;
    $answered = in_array((string) $id, $visits['city-street']->now, true);
@endphp
<section class="cq" x-data="{ picked: {{ $answered ? $id : 'null' }} }">
    <h5>{{ __('visits.ask', ['name' => \App\Support\CityVisits::NAMES[$id] ?? $monthStreet->name]) }}</h5>
    <p class="cq-says" role="status"><span x-show="picked === {{ $id }}" @unless ($answered) x-cloak @endunless>{{ __('visits.right') }}</span><span x-show="picked !== null && picked !== {{ $id }}" x-cloak>{{ __('visits.wrong') }}</span></p>
    @foreach (\App\Support\CityVisits::options($id) as $option)
        <button type="button" :disabled="picked !== null" :class="{ 'is-right': picked !== null && {{ $option }} === {{ $id }}, 'is-wrong': picked === {{ $option }} && picked !== {{ $id }} }" @click="picked = {{ $option }}; zvVisit('street', { choice: {{ $option }} })">{{ __('visits.famous.' . $option) }}</button>
    @endforeach
    <p class="cq-life" x-show="picked !== null" @unless ($answered) x-cloak @endunless><b>{{ __('visits.life_title') }}</b> {{ __('visits.life.' . $id) }}</p>
</section>
<style>
    .cq { margin-top: 18px; padding: 16px; border-radius: 18px; background: #F0F8F5; color: #33443E; }
    .cq h5 { margin: 0; font: 800 18px/1.25 "Manrope", "Open Sans", sans-serif; color: #0F2A22; }
    .cq button { display: block; width: 100%; margin-top: 7px; padding: 9px 14px; border: 2px solid #D9E4E0; border-radius: 14px; background: #fff; color: #0F2A22; font: 700 15px/1.35 "Manrope", "Open Sans", sans-serif; text-align: left; cursor: pointer; } .cq button:hover:not(:disabled) { border-color: #00A47D; }
    .cq button:disabled { cursor: default; opacity: .55; } .cq button.is-right:disabled { border-color: #00A47D; background: #E0F6EC; opacity: 1; } .cq button.is-wrong:disabled { border-color: #F2B8A2; background: #FFF6F2; opacity: 1; }
    .cq p { margin: 10px 0 0; font-size: 15px; line-height: 1.45; } .cq .cq-says { margin: 3px 0 0; font-weight: 700; color: #0F2A22; } .cq-life b { display: block; color: #016950; }
</style>
