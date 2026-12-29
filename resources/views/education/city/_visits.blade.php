{{-- «Discover the city» beside the map (App\Support\CityVisits): the four visits of the month, each one in its own place. The first is
     here: the street of the month, on its plaque. Whoever doesn't find its name taps the plaque, and it lights up on the map; on a
     phone, where the names are too small, the street opens. Expects $visits (LearningActivities::states) and $monthStreet. --}}
@php $all = collect($visits)->every->done; @endphp
<section class="cv" aria-labelledby="cv-title">
    <h2 id="cv-title">{{ __('visits.title') }}</h2>
    <p>{{ $all ? __('visits.all_done') : \App\Support\Hybrid::without(fn () => __('visits.lead')) }}</p>
    @foreach ($visits as $key => $state)
        @php $one = \App\Support\Learning::get($key); $visit = substr($key, 5); @endphp
        @if ($visit === 'street')
            @if ($monthStreet)
                <div class="cv-one cv-street">
                    <div class="cv-name"><img src="{{ $one->picture }}" alt=""><div><b>{{ \App\Support\Learning::name($key) }}</b>@include('partials.city-visit', ['visit' => $visit, 'visitState' => $state, 'visitShort' => true])</div></div>
                    <button type="button" class="cv-plaque" data-street="{{ $monthStreet->name }}" title="{{ __('visits.show') }}">{{ $monthStreet->name }}</button>
                    <small>{{ __('visits.find') }}</small>
                </div>
            @endif
        @else
            <a class="cv-one" href="{{ \App\Support\Learning::url($key) }}">
                <div class="cv-name"><img src="{{ $one->picture }}" alt=""><div><b>{{ \App\Support\Learning::name($key) }}</b>@include('partials.city-visit', ['visit' => $visit, 'visitState' => $state, 'visitShort' => true])</div></div>
            </a>
        @endif
    @endforeach
</section>
<style>
    .cv { padding: 13px 11px 11px; border-radius: 22px; background: linear-gradient(170deg, #E6F4FD, #EDF9F2); color: #33443E; text-align: left; }
    .cv h2 { margin: 0 5px; font: 800 19px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .cv > p { margin: 2px 5px 0; font-size: 14px; line-height: 1.35; }
    .cv-one { display: block; margin-top: 8px; padding: 8px 10px; border: 2px solid #DCE8E4; border-radius: 16px; background: #fff; color: #33443E; transition: transform .15s, border-color .15s; } a.cv-one:hover, a.cv-one:focus-visible { transform: translateY(-2px); border-color: #00A47D; }
    .cv-name { display: flex; align-items: center; gap: 9px; } .cv-name img { width: 32px; height: 32px; object-fit: contain; flex: none; } .cv-name b { display: block; font: 800 15.5px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; }
    .cv .zv-visit:not([hidden]) { display: flex; width: fit-content; margin: 4px 0 0 -2px; padding: 1px 9px; font-size: 13px; }
    .cv-plaque { display: block; width: 100%; margin: 9px 0 7px; padding: 9px 8px; border: 0; border-radius: 9px; background: #14539A; box-shadow: inset 0 0 0 2px #14539A, inset 0 0 0 3.5px #fff, 0 6px 12px -6px rgba(10, 30, 60, .7); color: #fff; font: 800 15.5px/1.2 "Manrope", "Open Sans", sans-serif; text-align: center; cursor: pointer; transition: transform .15s; } .cv-plaque:hover { transform: scale(1.03); }
    .cv small { display: block; font-size: 13.5px; line-height: 1.35; }
    @media (min-width: 701px) { .zv-street.is-here { z-index: 5; scale: 2.3; background: #FFD54A; color: #2B2412; text-shadow: none; box-shadow: 0 0 0 2px #fff, 0 0 0 5px rgba(255, 170, 0, .75); animation: cv-here .7s ease-in-out infinite alternate; } }
    @keyframes cv-here { to { scale: 1.8; } }
    /* under the map, on a narrow page: side by side */
    @container (max-width: 859px) { .cv { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 8px; align-items: start; } .cv h2, .cv > p { grid-column: 1 / -1; } .cv-one { margin: 0; } }
    @media (prefers-reduced-motion: reduce) { .zv-street.is-here { animation: none; } }
</style>
<script>
    document.querySelector('.cv-plaque')?.addEventListener('click', (e) => {
        const name = [...document.querySelectorAll('.zv-street')].find((street) => street.textContent.trim() === e.currentTarget.dataset.street);
        if (!name) return;
        if (window.innerWidth <= 700) return name.click();
        name.classList.add('is-here');
        setTimeout(() => name.classList.remove('is-here'), 5000);
    });
</script>
