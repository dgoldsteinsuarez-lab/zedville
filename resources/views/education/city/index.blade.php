@extends('layouts.profile')
@section('no_page_back', '1'){{-- Back is beside the map --}}

@section('title', 'City Map')

@section('content')
<div class="grid grid-cols-1 gap-5" x-data="{ modalTitle: '', modalBody: '', showModal: false }">

    {{-- Daniel's top view of Zedville (ZED_Infra - 3D View - WHOLE). Each of
         his 9 divisions is a clickable area; positions come from
         CityController::districts() ('area' = left, top, width, height in %).
         The whole map fits the first screen like City Hall (Daniel,
         2026-10-27), but nothing on top of the map: the name and where you
         live above it, on Back's row, the hint under it. The picture's white
         strip at the bottom (its last 30 rows) is cut off. --}}
    <x-city-scene class="zs--map zs--flat zv-street-map zv-street-map--top" :image="\App\Http\Controllers\CityController::picture('overview')" :width="2400" :height="1465" :crop-bottom="30"
        :title="__('city.title')" :alt="__('city.map_alt')" :hint="__('city.overview_hint')" :fallback="route('dashboard')" labels-outside
        :subtitle="$myAddress ? __('city.you_live_at', ['number' => $myAddress->house_number, 'street' => $myAddress->street->name]) : null" :quote="$cityQuote">
            @foreach ($districts as $district)
                @php [$left, $top, $width, $height] = $district['area']; @endphp
                <a href="{{ route('education.city.district', $district['key']) }}"
                   class="zv-district absolute block"
                   style="left:{{ $left }}%;top:{{ $top }}%;width:{{ $width }}%;height:{{ $height }}%;"
                   title="{{ __('city.district_number', ['number' => $district['number']]) }} - {{ $district['name'] }}"
                   aria-label="{{ __('city.district_number', ['number' => $district['number']]) }} - {{ $district['name'] }}"></a>
            @endforeach
            @include('education.city._building-spots')
            @include('education.city._street-labels')
            <x-slot:aside>@include('education.city._visits')</x-slot:aside>
    </x-city-scene>
    <style>
        .zv-district { border: 2px solid transparent; border-radius: 6px; transition: background .15s, border-color .15s; }
        .zv-district:hover, .zv-district:focus { background: rgba(0, 164, 125, .18); border-color: #00A47D; }
    </style>

    {{-- What a whole month costs one citizen, and how its price has moved (App\Services\CityBasket) --}}
    <div class="tailCard w-full rounded-lg p-6 zv-basket">
        <div class="zv-basket-head">
            <x-icon3d e="🧺" />
            <div>
                <h2 class="text-lg font-bold">{{ __('city.basket') }}</h2>
                <p class="text-gray-500">{{ __('city.basket_text') }}</p>
            </div>
            <p class="zv-basket-price"><b>{{ zeds($basket['now']) }}</b> <span>{{ $basket['students'] ? trans_choice('city.basket_students', $basket['students']) : __('city.basket_typical') }}</span></p>
        </div>
        <ul class="zv-basket-parts">
            @foreach ($basket['parts'] as $part => $amount)
                <li>
                    <x-icon3d :e="\App\Services\CityBasket::PARTS[$part][1]" />
                    <span>{{ __('city.basket_parts.' . $part) }}</span>
                    <b>{{ zeds($amount) }}</b>
                    <i style="--w: {{ round($amount / max($basket['parts']) * 100, 1) }}%"></i>
                </li>
            @endforeach
        </ul>
        @if ($basket['risen'])
            <div class="zv-basket-rise">
                <p><span>{{ __('city.basket_before') }}</span><i style="--w: {{ round($basket['before'] / $basket['now'] * 100, 1) }}%"></i><b>{{ zeds($basket['before']) }}</b></p>
                <p class="now"><span>{{ __('city.basket_now') }}</span><i style="--w: 100%"></i><b>{{ zeds($basket['now']) }}</b></p>
                <strong>📈 {{ __('city.basket_up', ['pct' => \App\Services\PriceRise::pct($basket['pct'])]) }}</strong>
            </div>
        @else
            <p class="zv-basket-same">{{ __('city.basket_same') }}</p>
        @endif
    </div>
    <style>
        .zv-basket-head { display: flex; align-items: center; gap: 14px; flex-wrap: wrap; }
        .zv-basket-head > img { width: 56px; height: 56px; }
        .zv-basket-head > div { flex: 1 1 260px; }
        .zv-basket-price { text-align: right; }
        .zv-basket-price b { display: block; font-size: 28px; line-height: 34px; font-weight: 700; }
        .zv-basket-price span { font-size: 13px; color: #6B7280; }
        .zv-basket-parts { display: grid; grid-template-columns: repeat(5, 1fr); gap: 12px; margin: 18px 0; }
        .zv-basket-parts li { display: grid; justify-items: center; gap: 2px; padding: 12px 10px; border-radius: 14px; background: #F3F8F6; text-align: center; font-size: 14px; }
        .zv-basket-parts img { width: 44px; height: 44px; }
        .zv-basket-parts b { font-size: 16px; }
        .zv-basket-parts i, .zv-basket-rise i { display: block; height: 8px; border-radius: 99px; background: linear-gradient(90deg, #00A47D var(--w), #DCE8E4 var(--w)); }
        .zv-basket-parts i { width: 100%; margin-top: 6px; }
        .zv-basket-rise { display: grid; grid-template-columns: 1fr auto; gap: 8px 24px; align-items: center; }
        .zv-basket-rise p { display: grid; grid-template-columns: 150px 1fr 110px; align-items: center; gap: 12px; font-size: 14px; }
        .zv-basket-rise p b { text-align: right; }
        .zv-basket-rise i { height: 14px; background: linear-gradient(90deg, #9DB8B0 var(--w), transparent var(--w)); }
        .zv-basket-rise .now i { background: #E07A2F; }
        .zv-basket-rise strong { grid-row: 1 / 3; grid-column: 2; padding: 10px 18px; border-radius: 99px; background: #FDEBDD; color: #9A3F08; font-size: 18px; }
        .zv-basket-same { padding: 10px 16px; border-radius: 12px; background: #E9F6F1; font-weight: 600; }
        @media (max-width: 800px) {
            .zv-basket-parts { grid-template-columns: repeat(auto-fit, minmax(130px, 1fr)); }
            .zv-basket-price { text-align: left; }
            .zv-basket-rise { grid-template-columns: 1fr; }
            .zv-basket-rise p { grid-template-columns: 1fr auto; }
            .zv-basket-rise p i { grid-row: 2; grid-column: 1 / 3; }
            .zv-basket-rise strong { grid-row: auto; grid-column: 1; justify-self: start; }
        }
    </style>

    {{-- The buildings you can go into, before the districts (Daniel, 2026-11-02). --}}
    @php
        $icons = ['senior-care-home' => '👵', 'bank' => '🏦', 'money-factory' => '🏭', 'city-mall' => '🛍️', 'community-center' => '🤝', 'efd' => '🎓',
            'library' => '📚', 'supermarket' => '🛒', 'orphanage' => '🧸', 'donation-center' => '🎁', 'city-hall' => '🏛️', 'post-office' => '📮', 'tax-office' => '🧾', 'vocational-school' => '🛠️', 'holistonomy' => '🌍', 'kiosk' => '📰'];
    @endphp
    <div class="tailCard w-full rounded-lg p-6">
        <h2 class="text-lg font-bold mb-1">{{ __('city.important_buildings') }}</h2>
        <p class="text-gray-500 mb-4">{{ __('city.important_buildings_text') }}</p>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3">
            @foreach ($importantBuildings as $building)
                <a href="{{ $building['route'] }}" class="flex items-center gap-3 rounded-md border border-[#D2DDDB] px-4 py-3 hover:bg-[#E9F0E9]">
                    <span class="text-2xl leading-none" aria-hidden="true">{{ $icons[$building['key']] ?? '🏢' }}</span>
                    <span class="min-w-0">
                        <span class="block text-sm font-semibold">
                            @if ($building['npo'] ?? false)<span class="text-xs font-bold text-[#B45309]">{{ __('city.npo_badge') }}</span>@endif
                            {{ $building['name'] }}
                        </span>
                        <span class="block text-xs text-gray-500">{{ __('city.district_number', ['number' => $building['district_number']]) }} · {{ $building['district_name'] }}</span>
                    </span>
                </a>
            @endforeach
        </div>
    </div>

    <div class="tailCard w-full rounded-lg p-6">
        <h2 class="text-lg font-bold mb-4">{{ __('city.districts_title') }}</h2>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
            @foreach ($districts as $district)
                <a href="{{ route('education.city.district', $district['key']) }}"
                   class="block rounded-md border border-[#D2DDDB] px-4 py-3 text-sm font-semibold hover:bg-[#E9F0E9]">
                    {{ $district['number'] }}. {{ $district['name'] }}
                </a>
            @endforeach
        </div>
    </div>

    @if ($streets->isNotEmpty())
    <div class="tailCard w-full rounded-lg p-6">
        <h2 class="text-lg font-bold mb-2">{{ __('city.street_plaques') }}</h2>
        <p class="text-gray-500 mb-4">{{ __('city.street_plaques_text') }}</p>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
            @foreach ($streets as $street)
                <button type="button"
                    @click="modalTitle = @js($street->name); modalBody = @js($street->localized_bio); showModal = true;
                        fetch('{{ route('participation.award') }}', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify({ action: 'street_sign_press', detail: '{{ $street->id }}' }),
                        })"
                    class="block w-full text-left rounded-md border border-[#D2DDDB] px-4 py-3 text-sm font-semibold hover:bg-[#E9F0E9]">
                    {{ $street->name }}
                </button>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Shared modal for street bios --}}
    <div x-show="showModal"
         x-cloak
         x-transition.opacity
         @keydown.escape.window="showModal = false"
         class="fixed w-full h-full z-[100] overflow-y-auto top-0 left-0 themeModal">
        <div class="fixed inset-0 bg-black bg-opacity-50" @click="showModal = false"></div>
        <div class="modalDilog max-w-[520px] mx-auto mt-24 relative">
            <div class="modalContent bg-white py-8 px-10 rounded-lg border border-[#D2DDDB]">
                <h4 class="text-xl font-semibold text-black mb-3" x-text="modalTitle"></h4>
                <p class="text-gray-600" x-text="modalBody"></p>
                @if ($monthStreet)
                    <div x-show="modalTitle === @js($monthStreet->name)">@include('education.city._street-question')</div>
                @endif
                <button type="button" @click="showModal = false" class="themeBtn w-full mt-6">{{ __('city.close') }}</button>
            </div>
        </div>
    </div>

</div>
@endsection
