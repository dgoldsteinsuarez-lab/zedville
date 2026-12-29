{{-- The seven places, drawn as baskets with eggs, inside a page that has zxMoney's functions (_styles): six invented
     companies and gold. Expects $places (InvestController::places) and maybe $panel: the page opens each one (index) and
     shows its price while no money is being shared out. Without it, it always is («Your first investment»). --}}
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
                <span class="zx-basket"><img src="{{ PlacePicture::url('invest', 'basket-' . $one->eggs) }}" :src="cfg.baskets[shown('{{ $place }}')]" alt="" width="480" height="320"><b x-show="share('{{ $place }}')" x-text="percent(share('{{ $place }}'))" x-cloak></b></span>
                @if ($panel)
                    <span class="zx-price" x-show="!mode">
                        <span>{{ zeds($one->price) }}</span><span class="zx-move {{ abs($one->change) < .05 ? 'is-flat' : ($one->change > 0 ? 'is-up' : 'is-down') }}">{{ $move($one->change) }}</span>
                        <small>{{ $one->own ? Hybrid::side(__('invest.valued', ['value' => Money::said($one->own['value'])]), 'target') : __($place === 'gold' ? 'invest.per_gram' : 'invest.per_share') }}</small>
                    </span>
                @endif
            </{{ $panel ? 'button' : 'div' }}>
            <div class="zx-step" @if ($panel) x-show="mode" x-cloak @endif>
                <button type="button" @click="take('{{ $place }}')" :disabled="!mine.{{ $place }}" aria-label="{{ Hybrid::plain(__('invest.less_in', ['place' => MarketNews::place($place)])) }}">−</button>
                <label><input type="text" inputmode="numeric" maxlength="6" autocomplete="off" placeholder="0" x-effect="document.activeElement === $el || ($el.value = mine.{{ $place }} || '')" @focus="$el.select()" @input="type('{{ $place }}', $el)" @change="leave('{{ $place }}', $el)" aria-label="{{ Hybrid::plain(__('invest.amount_in', ['place' => MarketNews::place($place)])) }}"><span aria-hidden="true">Ƶ</span></label>
                <button type="button" @click="put('{{ $place }}')" :disabled="!more('{{ $place }}')" aria-label="{{ Hybrid::plain(__('invest.more_in', ['place' => MarketNews::place($place)])) }}">+</button>
            </div>
        </li>
    @endforeach
</ol>
