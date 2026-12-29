{{-- A small bar chart: $title, $bars (App\Support\Kiosk::bars) and, if the newspaper cut it, $floor, where it begins. A bar has the
     colour of the party that governed then; without one, a neutral one. --}}
@php $parties = collect($bars)->pluck('party')->filter()->unique()->values(); @endphp
<figure @class(['zy-chart', 'is-cut' => $floor ?? null])>
    <figcaption>{{ $title }}</figcaption>
    <ol style="--n: {{ count($bars) }}">
        @foreach ($bars as $bar)
            <li><span class="zy-bar"><b>{{ $bar->value }}</b><i @class(['is-' . $bar->party => $bar->party]) style="height: {{ $bar->height }}%"></i></span><small>{{ $bar->label }}@if ($bar->party)<span class="sr-only"> · {{ __('kiosk.parties.' . $bar->party . '.name') }}</span>@endif</small></li>
        @endforeach
    </ol>
    @if ($floor ?? null)<p class="zy-floor">{{ $floor }}</p>@endif
    @if ($parties->isNotEmpty())
        <p class="zy-legend">@foreach ($parties as $party)<span><i class="is-{{ $party }}"></i>{{ __('kiosk.governed', ['party' => fn ($locale) => __('kiosk.parties.' . $party . '.name', [], $locale)]) }}</span>@endforeach</p>
    @endif
</figure>
