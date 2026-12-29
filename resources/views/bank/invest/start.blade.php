@extends('layouts.profile')

@section('title', __('learning.names.invest-start'))
@section('no_page_back', '1')

{{-- «Your first investment» (InvestController::start, App\Support\MarketNews::start): what a share is, the two ways of
     earning with one, a company that shares out and one that grows, «don't put all your eggs in one basket», with a
     hundred zeds in one place or in five when a piece of news comes, and what has to be saved first. It ends with the
     student's practice money in the market, which is saved, and with the end of the activity. --}}
@section('content')
@include('partials.story')
@php
    use App\Services\Investments;
    use App\Support\Hybrid;
    use App\Support\Icon;
    use App\Support\Market;
    use App\Support\MarketNews;
    use App\Support\Money;
    use App\Support\PlacePicture;
    $t = fn ($key, $with = []) => __('invest.' . $key, $with);
    $s = fn ($key, $with = []) => __('invest.start.' . $key, $with);
    $js = fn ($key, $with = []) => Hybrid::fragment(e(__('invest.' . $key, $with)));
    $earn = MarketNews::EARN;
    $room = $game['room'];
    $left = ['one' => MarketNews::left($game['one']), 'many' => MarketNews::left($game['many'])];
    $picture = fn ($name) => PlacePicture::url('invest', $name);
    $places = collect(Market::PLACES)->map(fn ($one, $place) => (object) ['kind' => $one[2], 'icon' => Icon::url($one[4]), 'eggs' => 0])->all();
    $short = fn (float $n) => fn ($locale) => Money::short($n, 'Ƶ', $locale);
    $amount = fn ($locale) => $locale === app()->getLocale() ? '#a' : '#en:a';
    $config = [
        'places' => array_keys($places),
        'zeds' => $game['zeds'],
        'whole' => $game['whole'],
        'rule' => ['places' => Investments::PLACES, 'most' => Investments::MOST],
        'money' => Money::style(),
        'english' => Money::style('en'),
        'baskets' => collect(range(0, 10))->map(fn ($n) => $picture("basket-$n"))->all(),
        'pictures' => collect(['share', 'one', 'many', 'fund'])->mapWithKeys(fn ($one) => [$one => ['src' => $picture($one)]])->all(),
        'url' => route('invest.practise'),
        'texts' => ['left' => $js('left', ['amount' => $amount]), 'done' => $js('shared_out'), 'one_place' => $js('one_place'), 'few' => $js('few_say', ['n' => Investments::PLACES]), 'spread' => $js('spread')]
            + collect($places)->keys()->mapWithKeys(fn ($place) => ["heavy.$place" => $js('heavy', ['place' => MarketNews::place($place)]) . '. ' . $js('heavy_say', ['n' => MarketNews::percent(Investments::MOST)])])->all(),
    ];
@endphp
@include('bank.invest._styles')
<div class="st zp zx{{ Hybrid::on() ? ' is-hybrid' : '' }}" x-data="zxStart(@js($config))">
    @include('education.holistonomy._shell')
    @include('education.holistonomy._desk')
    <section class="st-part"><div class="zp-desk" :class="['is-' + screen, !picture() && 'is-wide']">
        <figure class="zp-pic" x-show="picture()">
            <img src="{{ $picture('share') }}" alt="" width="1280" height="720" x-show="picture() === 'share'">
            <template x-for="one in [picture()].filter(name => name && name !== 'share')" :key="one"><img :src="cfg.pictures[one].src" alt="" width="1280" height="720"></template>
        </figure>

        <div class="zp-side" x-ref="side" tabindex="-1">
            <div x-show="screen === 'share'">
                <h2 class="st-h zp-big">{{ $s('share') }}</h2>
                <p class="st-p">{{ $s('share_say', ['price' => Money::said($game['price'])]) }}</p>
                <button type="button" class="st-btn" @click="go('earn')">{{ $t('go') }}</button>
            </div>

            {{-- the two ways of earning with a share --}}
            <template x-if="screen === 'earn'"><div class="zxs-wide">
                <h2 class="st-h zp-big">{{ $s('earn') }}</h2>
                <p class="st-p">{{ $s('earn_say') }}</p>
                <div class="zxs-two">
                    @foreach (['price' => 'iup', 'dividend' => 'idiv'] as $one => $image)
                        <button type="button" class="zxs-card" :class="{ 'is-open': seen.includes('{{ $one }}') }" :aria-expanded="seen.includes('{{ $one }}')" @click="look('{{ $one }}')">
                            <img src="{{ $picture($image) }}" alt="" width="320" height="320">
                            <span><b>{{ $s("earn_$one") }}</b>
                                <span x-show="seen.includes('{{ $one }}')" x-transition.opacity>
                                    {{ $one === 'price' ? $s('earn_price_say', ['buy' => Money::said($earn['buy']), 'sell' => Money::said($earn['sell']), 'low' => Money::said($earn['low']), 'gain' => Money::said($earn['sell'] - $earn['buy'])]) : $s('earn_dividend_say', ['amount' => Money::said($game['dividend'])]) }}
                                </span></span>
                        </button>
                    @endforeach
                </div>
                <button type="button" class="st-btn" x-show="seen.length === 2" x-transition.opacity @click="go('kind')">{{ $t('go') }}</button>
            </div></template>

            {{-- one that shares out and one that grows --}}
            <template x-if="screen === 'kind'"><div class="zxs-wide">
                <h2 class="st-h zp-big">{{ $s('kind') }}</h2>
                <div class="zxs-two is-kinds">
                    @foreach (['energy' => ['0,74 18,71 36,66 54,64 72,58 90,55 108,49 126,46 144,41 162,38 180,33', [18, 54, 90, 126, 162]], 'tech' => ['0,78 18,62 36,72 54,48 72,57 90,34 108,50 126,29 144,38 162,14 180,8', []]] as $place => [$line, $coins])
                        <button type="button" class="zxs-card is-kind" :class="{ 'is-right': kind && '{{ $place }}' === 'energy', 'is-picked': kind === '{{ $place }}' }" :disabled="!!kind" @click="choose('{{ $place }}')">
                            <span class="zx-name"><img src="{{ $places[$place]->icon }}" alt=""><b>{{ $t("places.$place") }}</b></span>
                            <svg viewBox="0 -4 180 100" aria-hidden="true"><path class="is-floor" d="M0 88H180"/><polyline points="{{ $line }}"/>@foreach ($coins as $x)<g transform="translate({{ $x }} 88)"><circle r="6.5"/><path d="M-2.6 -2.8H2.6L-2.6 2.8H2.6M-1.8 0H1.8"/></g>@endforeach</svg>
                            <span class="zx-kind is-{{ $places[$place]->kind }}" x-show="kind">{{ $t("kinds.{$places[$place]->kind}") }}</span>
                        </button>
                    @endforeach
                </div>
                <template x-if="kind"><div role="status" class="zxs-said">
                    <p class="st-answer"><span x-show="kind === 'energy'">✓ {{ $s('kind_right') }}</span><span x-show="kind !== 'energy'">✕ {{ $s('kind_wrong') }}</span></p>
                    <p class="st-p">{{ $s('kind_say') }}</p>
                    <button type="button" class="st-btn" @click="go('basket')">{{ $t('go') }}</button>
                </div></template>
            </div></template>

            {{-- a hundred zeds, all in one or in five --}}
            <template x-if="screen === 'basket'"><div class="zxs-wide">
                <h2 class="st-h zp-big">{{ $t('saying') }}</h2>
                <p class="st-p">{{ $t('saying_is') }} <b>{{ $s('basket', ['amount' => $short(Investments::PRACTICE)]) }}</b></p>
                <div class="zxs-two is-where">
                    <button type="button" class="zxs-card is-where" @click="where = 'one'; go('found')"><span class="zxs-some"><img src="{{ $picture('basket-10') }}" alt=""></span><b>{{ $s('basket_one') }}</b></button>
                    <button type="button" class="zxs-card is-where" @click="where = 'many'; go('found')"><span class="zxs-some is-many">@for ($i = 0; $i < 5; $i++)<img src="{{ $picture('basket-2') }}" alt="">@endfor</span><b>{{ $s('basket_many', ['amount' => $short(Investments::PRACTICE / 5)]) }}</b></button>
                </div>
            </div></template>

            <template x-if="screen === 'found'"><div>
                <p class="zxs-news"><img src="{{ $picture('news-' . MarketNews::BASKETS['story']) }}" alt=""><span>{{ $s('basket_news', ['title' => fn ($locale) => __('invest.stories.' . MarketNews::BASKETS['story'] . '.title', [], $locale)]) }}</span></p>
                @foreach (['one', 'many'] as $one)<h2 class="st-h" x-show="where === '{{ $one }}'">{{ $s("basket_found.$one") }}</h2>@endforeach
                <dl class="zxs-bars">
                    @foreach ($left as $one => $value)
                        <div :class="{ 'is-mine': where === '{{ $one }}' }"><dt>{{ $s("basket_$one", ['amount' => $short(Investments::PRACTICE / 5)]) }}</dt><dd><i style="width: {{ $value }}%" class="is-{{ $one }}"></i><b>{{ zeds($value) }}</b></dd></div>
                    @endforeach
                </dl>
                <p class="st-p">{{ $s('basket_say') }}</p>
                <button type="button" class="st-btn" @click="go('fund')">{{ $t('go') }}</button>
            </div></template>

            {{-- what comes before --}}
            <template x-if="screen === 'fund'"><div>
                <h2 class="st-h zp-big">{{ $s('fund') }}</h2>
                <ol class="zxs-steps">
                    @foreach (['month', 'half', 'years'] as $i => $one)
                        <li><b aria-hidden="true">{{ $i + 1 }}</b><span>{{ $s("fund_steps.$one", ['need' => Money::said($room['month'])]) }}
                            @if ($one === 'month')<small class="{{ $room['ready'] ? 'is-good' : '' }}">{{ $room['ready'] ? '✓ ' . $s('fund_ready', ['have' => Money::said($room['savings'])]) : $s('fund_not', ['have' => Money::said($room['savings']), 'missing' => Money::said($room['missing'])]) }}</small>@endif</span></li>
                    @endforeach
                </ol>
                <p class="zxs-scam"><img src="{{ Icon::url('🎣') }}" alt=""><span>{{ $s('fund_scam') }}</span></p>
                <button type="button" class="st-btn" @click="go('place')">{{ $t('go') }}</button>
            </div></template>

            {{-- now the student, with practice money --}}
            <template x-if="screen === 'place'"><div class="zxs-wide">
                <div class="zx-tray">
                    <div><h2>{{ $s('place') }}</h2><p>{{ $s('place_say', ['amount' => $short($game['whole'])]) }}</p></div>
                    <span class="zx-left" role="status"><b x-text="zeds(used())"></b><span x-html="left() ? text('left', left()) : text('done')"></span></span>
                </div>
                @include('bank.invest._baskets')
                <div class="zxs-foot"><p x-html="how()" role="status"></p><button type="button" class="st-btn" :disabled="left() || sending" @click="send()">{{ $t('confirm_practice') }}</button></div>
            </div></template>

            <template x-if="screen === 'done'"><div class="zxs-wide zxs-done">
                <h2 class="st-h zp-big">{{ $s('done') }}</h2>
                <div class="zxs-mine"><template x-for="place in chosen()" :key="place"><span><img :src="cfg.baskets[eggs(place)]" alt=""><b x-text="zeds(mine[place])"></b><img class="is-icon" :src="icon(place)" alt=""></span></template></div>
                <p class="st-p">{{ $s($game['pace'] === 'quarter' ? 'done_quarter' : 'done_month') }}</p>
                @if ($game['offered'])<p class="st-p">{{ $room['ready'] && $room['room'] >= Investments::LEAST ? $s('done_real', ['amount' => Money::said($room['room'])]) : ($room['ready'] ? '' : $s('done_later')) }}</p>@endif
                <div class="zg-buttons"><a class="st-btn" href="{{ route('invest.news') }}">{{ $t($game['pace'] === 'quarter' ? 'news_quarter' : 'news_month') }}</a><a class="st-btn st-btn--soft" href="{{ $back[0] }}">{{ $back[1] }}</a></div>
            </div></template>
        </div>
    </div></section>
</div>
<style>
    .zx.zp .zp-desk.is-wide { display: block; min-height: 0; } .zxs-wide { width: 100%; }
    .zxs-two { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; margin: 6px 0 18px; }
    .zxs-card { display: flex; align-items: center; gap: 20px; min-height: 212px; padding: 18px 24px 18px 16px; border: 3px solid #DCE8E4; border-radius: 28px; background: linear-gradient(170deg, #E6F4FD, #F2FBF6); text-align: left; cursor: pointer; transition: transform .18s, border-color .18s, box-shadow .18s; } .zxs-card:hover:not(:disabled) { transform: translateY(-4px); border-color: #00A47D; box-shadow: 0 22px 34px -24px rgba(15, 42, 34, .7); } .zxs-card.is-open { border-color: #9BDCC6; background: #F3FBF8; } .zxs-card:disabled { cursor: default; }
    .zxs-card > img { width: 164px; height: 164px; object-fit: contain; flex: none; } .zxs-card b { display: block; font: 800 24px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zxs-card > span > span { display: block; margin-top: 7px; font: 400 18px/1.45 "Open Sans", sans-serif; color: #33443E; }
    .zxs-card.is-kind, .zxs-card.is-where { flex-direction: column; justify-content: center; gap: 12px; padding: 16px 20px; text-align: center; } .zxs-card.is-kind { min-height: 236px; } .zxs-card .zx-name { min-height: 0; gap: 10px; } .zxs-card .zx-name img { width: 42px; height: 42px; } .zxs-card.is-kind svg { width: min(330px, 100%); height: auto; overflow: visible; } .zxs-card polyline { fill: none; stroke: #016950; stroke-width: 3; stroke-linejoin: round; stroke-linecap: round; } .zxs-card .is-floor { stroke: #C4D3CE; stroke-width: 1.4; } .zxs-card circle { fill: #F6B73C; stroke: #C98A1B; stroke-width: 1; } .zxs-card g path { fill: none; stroke: #7A4B00; stroke-width: 1.5; stroke-linecap: round; stroke-linejoin: round; } .zxs-card .zx-kind { margin: 0; font-size: 16px; }
    .zxs-card.is-right { border-color: #00A47D; background: #EAF9F3; } .zxs-card.is-picked:not(.is-right) { border-color: #F2B8A2; background: #FFF6F2; }
    .zxs-said { display: grid; grid-template-columns: auto minmax(0, 1fr) auto; align-items: center; gap: 20px; } .st .zxs-said .st-answer { margin: 0; } .st .zxs-said .st-p { margin: 0; font-size: 17px; line-height: 1.45; max-width: none; }
    .zxs-some { display: flex; justify-content: center; align-items: center; min-height: 170px; } .zxs-some img { width: 252px; height: auto; } .zxs-some.is-many { flex-wrap: wrap; gap: 4px 10px; max-width: 420px; } .zxs-some.is-many img { width: 126px; }
    .st .zxs-news { display: flex; align-items: center; gap: 14px; margin: 0 0 16px; padding: 9px 16px 9px 9px; border-radius: 16px; background: #EEF4F8; font: 700 16px/1.35 "Open Sans", sans-serif; color: #1F4467; } .zxs-news img { width: 104px; height: 58px; border-radius: 10px; object-fit: cover; flex: none; }
    .zxs-bars { margin: 0 0 14px; } .zxs-bars dt { margin: 0 0 3px; font: 700 15px/1.3 "Open Sans", sans-serif; color: #44564F; } .zxs-bars dd { display: flex; align-items: center; gap: 12px; margin: 0 0 11px; } .zxs-bars dd::after { content: none; } .zxs-bars i { height: 26px; border-radius: 4px; background: #9DB5AD; transition: width .8s; animation: zxs-grow .8s ease; } @keyframes zxs-grow { from { width: 100%; } } .zxs-bars dd { padding-right: 84px; position: relative; } .zxs-bars b { margin-right: -84px; font: 800 19px/1 "Manrope", sans-serif; color: #0F2A22; white-space: nowrap; } .zxs-bars .is-mine dt { font-weight: 800; color: #0F2A22; } .zxs-bars .is-mine i { background: #00A47D; } .zxs-bars .is-mine i.is-one { background: #D9583B; }
    .zxs-steps { display: grid; gap: 11px; margin: 0 0 14px; padding: 0; list-style: none; } .zxs-steps li { display: flex; align-items: flex-start; gap: 13px; font: 600 17px/1.4 "Open Sans", sans-serif; color: #0F2A22; } .zxs-steps li > b { display: grid; place-items: center; width: 33px; height: 33px; border-radius: 99px; background: #D9F3E8; font: 800 17px/1 "Manrope", sans-serif; color: #016950; flex: none; } .zxs-steps li > span { padding-top: 4px; } .zxs-steps small { display: block; margin-top: 3px; font: 700 15px/1.35 "Open Sans", sans-serif; color: #7A4F00; } .zxs-steps small.is-good { color: #016950; }
    .st .zxs-scam { display: flex; align-items: center; gap: 13px; margin: 0 0 18px; padding: 11px 17px; border-radius: 16px; background: #FDE7DF; font: 800 17px/1.35 "Manrope", "Open Sans", sans-serif; color: #7F2811; } .zxs-scam img { width: 38px; height: 38px; flex: none; }
    .is-place .zx-tray { margin-bottom: 14px; } .zxs-foot { display: flex; align-items: center; justify-content: flex-end; gap: 20px; margin-top: 16px; min-height: 48px; } .st .zxs-foot p { flex: 1; margin: 0; font: 700 16px/1.4 "Open Sans", sans-serif; color: #7A4F00; } .st-btn:disabled { opacity: .45; cursor: default; }
    .zxs-done { text-align: center; } .zxs-mine { display: flex; flex-wrap: wrap; justify-content: center; gap: 10px 22px; margin: 6px 0 20px; } .zxs-mine > span { position: relative; } .zxs-mine img { width: 148px; height: auto; } .zxs-mine .is-icon { position: absolute; left: -4px; top: -4px; width: 42px; height: 42px; } .zxs-mine b { position: absolute; right: 0; bottom: 0; display: grid; place-items: center; height: 30px; padding: 0 10px; border: 2px solid #fff; border-radius: 99px; background: #0F2A22; font: 800 15px/1 "Manrope", sans-serif; color: #fff; } .st .zxs-done .st-p { max-width: none; margin: 0 0 8px; } .zxs-done .zg-buttons { justify-content: center; }
    @media (max-width: 900px) { .zxs-said { grid-template-columns: minmax(0, 1fr); gap: 11px; justify-items: start; } }
    @media (max-width: 760px) { .zxs-two { grid-template-columns: minmax(0, 1fr); gap: 11px; } .zxs-card { min-height: 0; gap: 12px; padding: 11px 14px; } .zxs-card > img { width: 84px; height: 84px; } .zxs-card b { font-size: 18px; } .zxs-card > span > span { font-size: 16px; } .zxs-card.is-kind { min-height: 0; } .zxs-card.is-kind svg { width: 200px; } .zxs-some { min-height: 0; } .zxs-some img { width: 150px; } .zxs-some.is-many img { width: 84px; } .zxs-mine img { width: 104px; } .zxs-foot { flex-wrap: wrap; } }
    @media (prefers-reduced-motion: reduce) { .zxs-bars i { animation: none; } .zxs-card { transition: none; } }
</style>
<script>
    window.zxStart = (cfg) => ({
        ...zpDesk(cfg), ...zxMoney(cfg.places, cfg.zeds, cfg.rule, cfg.money), screen: 'share', seen: [], kind: null, where: null, sending: false,
        icons: @js(collect($places)->map->icon),
        go(screen) { this.screen = screen; if (screen === 'done') zgPiece('end'); this.settle(); },
        picture() { return { share: 'share', found: this.where, fund: 'fund' }[this.screen]; },
        look(one) { if (!this.seen.includes(one)) this.seen.push(one); },
        choose(place) { this.kind = place; },
        whole() { return cfg.whole; },
        each() { return 1; },
        shown(place) { return this.eggs(place); },
        share(place) { return this.part(place); },
        zeds(value) { return zxZeds(cfg.money, value); },
        /** A text with an amount, as each language of a mixed class writes it. */
        text(key, value = 0) { return cfg.texts[key].replaceAll('#en:a', zxZeds(cfg.english, value)).replaceAll('#a', this.zeds(value)); },
        icon(place) { return this.icons[place]; },
        how() {
            if (this.left()) return '';
            const n = this.chosen().length;
            return n === 1 ? cfg.texts.one_place : (n < cfg.rule.places ? cfg.texts.few : (this.heavy() ? cfg.texts['heavy.' + this.heavy()] : '✓ ' + cfg.texts.spread));
        },
        /** The practice money is kept: from now on every piece of news moves it. */
        async send() {
            this.sending = true;
            try {
                const answer = await fetch(cfg.url, { method: 'POST', headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }, body: JSON.stringify({ zeds: this.mine }) });
                if (!answer.ok) throw new Error(answer.status);
                this.go('done');
            } catch (e) { zgFailed(); }
            this.sending = false;
        },
    });
</script>
@endsection
