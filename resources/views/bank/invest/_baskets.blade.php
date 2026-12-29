{{-- The seven baskets with their eggs, inside a page that has zxEggs' functions (_styles): six invented companies and gold.
     Expects $places (InvestController::places) and maybe $panel: the page opens each basket (index) and shows its price
     while no eggs are being put. Without it, the eggs are always being put («Your first investment»). --}}
@php
    use App\Support\Hybrid;
    use App\Support\PlacePicture;
    use App\Support\MarketNews;
    use App\Support\Money;
    $panel = $panel ?? false;
    $move = fn (float $n) => (abs($n) < .05 ? '' : ($n > 0 ? '▲ ' : '▼ ')) . Money::percent(abs($n) / 100);
@endphp
<ol class="zx-row">
    @foreach ($places as $place => $one)
        <li class="zx-one" :class="{ 'has-eggs': shown('{{ $place }}') > 0 }">
            <{{ $panel ? 'button type=button aria-haspopup=dialog' : 'div' }} class="zx-face" @if ($panel) @click="open = '{{ $place }}'" @endif>
                <span class="zx-name"><img src="{{ $one->icon }}" alt=""><span>{{ __("invest.places.$place") }}</span></span>
                <span class="zx-kind is-{{ $one->kind }}">{{ __("invest.kinds.{$one->kind}") }}</span>
                <span class="zx-basket"><img src="{{ PlacePicture::url('invest', 'basket-' . $one->eggs) }}" :src="cfg.baskets[shown('{{ $place }}')]" alt="" width="480" height="320">@if ($panel)<b x-show="!mode && shown('{{ $place }}')" x-text="shown('{{ $place }}')" @if (!$one->eggs) x-cloak @endif></b>@endif</span>
                @if ($panel)
                    <span class="zx-price" x-show="!mode">
                        <span>{{ zeds($one->price) }}</span><span class="zx-move {{ abs($one->change) < .05 ? 'is-flat' : ($one->change > 0 ? 'is-up' : 'is-down') }}">{{ $move($one->change) }}</span>
                        <small>{{ $one->own ? Hybrid::side(__('invest.valued', ['value' => Money::said($one->own['value'])]), 'target') : __($place === 'gold' ? 'invest.per_gram' : 'invest.per_share') }}</small>
                    </span>
                @endif
            </{{ $panel ? 'button' : 'div' }}>
            <div class="zx-step" @if ($panel) x-show="mode" x-cloak @endif>
                <button type="button" @click="take('{{ $place }}')" :disabled="!eggs.{{ $place }}" aria-label="{{ Hybrid::plain(__('invest.less_in', ['place' => MarketNews::place($place)])) }}">−</button>
                <b x-text="eggs.{{ $place }}" aria-live="polite"></b>
                <button type="button" @click="put('{{ $place }}')" :disabled="!left()" aria-label="{{ Hybrid::plain(__('invest.more_in', ['place' => MarketNews::place($place)])) }}">+</button>
            </div>
        </li>
    @endforeach
</ol>
