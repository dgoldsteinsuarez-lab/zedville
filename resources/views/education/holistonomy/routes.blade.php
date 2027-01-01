@extends('layouts.profile')

@section('title', __('learning.names.game-routes'))
@section('no_page_back', '1')

{{-- The trade routes (Student\HolistonomyController, App\Support\TradeRoutes). A shop calls: it wants a product, says what
     it pays and by when, and what is left is the student's. They buy three parts, one question at a time, and always see
     the same two things under the map: how much is left for them and the day it all arrives. Then something happens in
     the world, the order travels and they see what they earned; at the end, what it would cost if one country made all of
     it. A product taken to the end is a piece of the activity. --}}
@section('content')
@include('partials.story')
@php
    $t = fn ($key, $with = []) => __('game_routes.' . $key, $with);
@endphp
<div class="st zp zr{{ \App\Support\Hybrid::on() ? ' is-hybrid' : '' }}" x-data="zrRoutes(@js($game + ['found' => $state->pieces]))">
    @include('education.holistonomy._shell')
    @include('education.holistonomy._desk')
    <section class="st-part">
        {{-- what to make --}}
        <div class="st-center zr-pick" x-show="screen === 'pick'">
            <h2 class="st-h zp-big">{{ $t('pick') }}</h2>
            <p class="st-p">{{ $t('pick_sub') }}</p>
            <div class="zg-cards">
                @foreach ($game['products'] as $key => $product)
                    <button type="button" class="zg-card" :class="{ 'is-found': found.includes('{{ $key }}') }" @click="start('{{ $key }}')"><img src="{{ $product['icon'] }}" alt=""><b>{{ $t("names.$key") }}</b><span class="zr-mini" aria-hidden="true">@foreach ($product['parts'] as $part)<img src="{{ $part['icon'] }}" alt="">@endforeach</span></button>
                @endforeach
            </div>
        </div>

        <template x-if="one"><div class="zp-desk" x-show="screen !== 'pick'" :class="'is-' + screen">
            {{-- the picture or the map and, while the order is being made, what is left and the day it arrives --}}
            <div class="zr-left">
                <div class="zr-map" x-ref="map" x-show="onMap()" aria-hidden="true" @click="tap($event)"></div>
                <template x-for="name in [picture()].filter(Boolean)" :key="name"><figure class="zp-pic">
                    <img :src="cfg.pictures[name].src" :alt="cfg.pictures[name].alt" width="1280" height="720">
                    <template x-if="screen === 'order'"><p class="zr-says"><img :src="one.icon" alt=""><span x-html="say('want.' + one.key)"></span></p></template>
                </figure></template>
                <template x-if="screen === 'alone' && guess !== null"><div class="zg-real" role="status"><b>{{ __('learning.really') }}</b><p x-html="say('real_alone.' + one.key)"></p><a :href="one.alone.source[1]" target="_blank" rel="noopener" x-text="@js(__('learning.source') . colon() . ' ') + one.alone.source[0]"></a></div></template>
                <template x-if="counting()"><div class="zr-gauges">
                    <div class="zr-money">
                        <p><span><img :src="cfg.icons.pays" alt=""><span>{{ $t('shop') }}</span> <b x-text="zgZeds(sum().pays)"></b></span><span class="is-left" :class="{ 'is-bad': sum().earn < 0 }"><span>{{ $t('left') }}</span> <b x-text="zgZeds(sum().earn)"></b></span></p>
                        <div class="zr-bar" aria-hidden="true">
                            <i class="is-work" :style="`width: ${100 * one.work[0] / one.pays}%`"><img :src="cfg.icons.factory" alt="" x-show="one.work[0] / one.pays > .06"></i>
                            @for ($i = 0; $i < 3; $i++)<i :class="{ 'is-none': !leg({{ $i }}) }" :style="`--c: ${colours[{{ $i }}]}; width: ${leg({{ $i }}) ? 100 * leg({{ $i }}).price / one.pays : 0}%`"><img :src="one.parts[{{ $i }}].icon" alt="" x-show="leg({{ $i }}) && leg({{ $i }}).price / one.pays > .06"></i>@endfor
                            <i class="is-lost" :class="{ 'is-none': !sum().late }" :style="`width: ${100 * lost() / one.pays}%`"></i>
                        </div>
                    </div>
                    <div class="zr-days">
                        <p><span><img :src="cfg.icons.flag" alt=""><span>{{ $t('limit') }}</span> <b x-html="time(one.in)"></b></span><span class="is-left" :class="{ 'is-bad': sum().late }" x-show="legs().some(Boolean)"><span>{{ $t('arrives') }}</span> <b x-html="say('day', { n: zgNumber(sum().days) })"></b></span></p>
                        <div class="zr-lines" aria-hidden="true">
                            @for ($i = 0; $i < 3; $i++)<i :class="{ 'is-none': !leg({{ $i }}) }" :style="`--c: ${colours[{{ $i }}]}; width: ${leg({{ $i }}) ? wide(leg({{ $i }}).days) : 0}%`"><img :src="one.parts[{{ $i }}].icon" alt=""></i>@endfor
                            <b class="is-work" :class="{ 'is-none': !legs().some(Boolean) }" :style="`left: ${wide(sum().days - one.work[1])}%; width: ${wide(one.work[1])}%`"><img :src="cfg.icons.factory" alt="" x-show="wide(one.work[1]) > 5"></b>
                            <em :style="`left: ${wide(one.in)}%`"></em>
                            <u :class="{ 'is-none': screen !== 'trip' }" :style="`left: ${wide(day)}%`"></u>
                        </div>
                    </div>
                </div></template>
            </div>

            <div class="zp-side" x-ref="side" tabindex="-1">
                {{-- the order --}}
                <template x-if="screen === 'order'"><div>
                    <h2 class="st-h zp-big">{{ $t('order') }}</h2>
                    <p class="sr-only" x-html="say('want.' + one.key)"></p>
                    <dl class="zr-facts">
                        <div><img :src="cfg.icons.pays" alt=""><dt>{{ $t('pays') }}</dt><dd x-text="zgZeds(one.pays)"></dd></div>
                        <div><img :src="cfg.icons.flag" alt=""><dt>{{ $t('limit') }}</dt><dd x-html="time(one.in)"></dd></div>
                        <div class="is-wide"><img :src="cfg.icons.factory" alt=""><dt x-html="say('factory.' + one.key)"></dt><dd><span x-text="zgZeds(one.work[0])"></span> · <span x-html="time(one.work[1])"></span></dd></div>
                    </dl>
                    <p class="st-p">{{ $t('you') }}</p>
                    <button type="button" class="st-btn" @click="go('part')">{{ $t('begin') }}</button>
                </div></template>

                {{-- one part after another: a country, its price and its days --}}
                <template x-if="screen === 'part'"><div>
                    <p class="zr-step" x-html="say('part', { n: at + 1, all: one.parts.length })"></p>
                    <div class="zr-what"><img :src="part().icon" alt=""><h2 class="st-h" x-html="say('parts.' + part().key)"></h2></div>
                    <p class="st-p" x-html="say('about.' + part().key)"></p>
                    <p class="zp-asks" x-html="say(part().from.length > 1 ? 'where' : 'where_one')"></p>
                    <div class="zp-picks zr-picks">
                        <template x-for="(from, k) in part().from" :key="part().key + from.place"><button type="button" class="st-choice" :style="`--c: ${colours[at]}`" :class="{ 'is-on': look === k }" :aria-pressed="look === k" @click="see(k)">
                            <img :src="cfg.icons[from.by]" alt=""><span><b x-text="cfg.places[from.place]"></b><small class="zr-why" x-html="say(`why.${part().key}.${from.place}`)"></small></span>
                            <span class="zr-price"><b x-text="zgZeds(from.price)"></b><small x-html="time(from.days)"></small></span>
                        </button></template>
                    </div>
                    <button type="button" class="st-btn" :disabled="look === null" @click="buy()">{{ $t('buy') }}</button>
                </div></template>

                {{-- the three of them: the slowest one decides --}}
                <template x-if="screen === 'ready'"><div>
                    <h2 class="st-h">{{ $t('ready') }}</h2>
                    <p class="st-p">{{ $t('slowest') }}</p>
                    <p class="zp-asks">{{ $t('change') }}</p>
                    <div class="zp-picks zr-picks">
                        <template x-for="(some, i) in one.parts" :key="some.key"><button type="button" class="st-choice" :style="`--c: ${colours[i]}`" :class="{ 'is-slow': leg(i).days === slowest() }" @click="change(i)">
                            <img :src="some.icon" alt=""><span><b x-html="say('parts.' + some.key)"></b><small x-text="cfg.places[leg(i).place]"></small></span>
                            <span class="zr-price"><b x-text="zgZeds(leg(i).price)"></b><small><img :src="cfg.icons.late" alt="" x-show="leg(i).days === slowest()"><span x-html="time(leg(i).days)"></span></small></span>
                        </button></template>
                    </div>
                    <p class="zr-when" :class="{ 'is-bad': sum().late }" x-html="when()"></p>
                    <button type="button" class="st-btn" @click="go('news')">{{ $t('send') }}</button>
                </div></template>

                {{-- something happens in the world --}}
                <template x-if="screen === 'news'"><div>
                    <p class="zr-news zg-news"><img src="{{ \App\Support\Icon::url('🚨') }}" alt="">{{ $t('news') }}</p>
                    <h2 class="st-h" x-html="say('event.' + one.key)"></h2>
                    <template x-if="hit() && !choice"><div>
                        <p class="st-p" x-html="say('event_say.' + one.key)"></p>
                        <p class="zp-asks">{{ $t('do') }}</p>
                        <div class="zp-picks zr-picks">
                            <template x-for="some in choices()" :key="some.key"><button type="button" class="st-choice" @click="decide(some.key)">
                                <img :src="some.icon" alt=""><span x-html="some.says"></span>
                                <span class="zr-price"><b x-text="(some.more > 0 ? '+' : '') + zgZeds(some.more)"></b><small :class="{ 'is-bad': some.late && !some.bet }" x-html="some.bet && some.hold ? say('unknown') : say('day', { n: zgNumber(some.days) })"></small></span>
                            </button></template>
                        </div>
                    </div></template>
                    <template x-if="!hit() || choice"><div role="status">
                        <p class="st-p" x-html="say(choice ? `then.${one.key}.${choice}` : 'safe.' + one.key)"></p>
                        <p class="zr-when" x-show="choice" :class="{ 'is-bad': sum().late }" x-html="when()"></p>
                        <div class="zg-real"><b>{{ __('learning.really') }}</b><p x-html="say('real.' + one.key)"></p><a :href="one.event.source[1]" target="_blank" rel="noopener" x-text="@js(__('learning.source') . colon() . ' ') + one.event.source[0]"></a></div>
                        <button type="button" class="st-btn" @click="leave()">{{ $t('watch') }}</button>
                    </div></template>
                </div></template>

                {{-- the order travels --}}
                <template x-if="screen === 'trip'"><div>
                    <h2 class="st-h">{{ $t('trip') }}</h2>
                    <p class="zr-day" x-html="say('day', { n: zgNumber(day) })"></p>
                    <ul class="zr-way">
                        <template x-for="(some, i) in one.parts" :key="some.key"><li :class="{ 'is-here': day >= leg(i).days }"><img :src="some.icon" alt=""><b x-html="say('parts.' + some.key)"></b><img :src="cfg.icons[leg(i).by]" alt=""></li></template>
                        <li :class="{ 'is-here': day >= sum().days, 'is-off': day < slowest() }"><img :src="cfg.icons.factory" alt=""><b>{{ $t('making') }}</b></li>
                    </ul>
                </div></template>

                {{-- what is left --}}
                <template x-if="screen === 'paid'"><div>
                    <h2 class="st-h zp-big" :class="{ 'is-bad': sum().earn < 0 }" x-html="say(sum().earn < 0 ? 'lose' : 'earn', { zeds: both(Math.abs(sum().earn)) })"></h2>
                    <p class="zr-when" :class="{ 'is-bad': sum().late }" x-html="when()"></p>
                    <dl class="zr-rows"><template x-for="row in rows()" :key="row[0]"><div :class="'is-' + row[0]"><dt x-html="say('rows.' + row[0])"></dt><dd x-text="zgZeds(row[1])"></dd></div></template></dl>
                    <p class="st-p" x-html="sum().earn < one.best ? say('best', { zeds: both(one.best) }) : '🏆 ' + say('most')"></p>
                    <div class="zg-buttons">
                        <button type="button" class="st-btn" @click="go('alone')">{{ __('learning.next') }}</button>
                        <button type="button" class="st-btn st-btn--soft" x-show="sum().earn < one.best" @click="retry()">{{ __('learning.again') }}</button>
                    </div>
                </div></template>

                {{-- all of it in one country --}}
                <template x-if="screen === 'alone'"><div>
                    <h2 class="st-h" x-html="say('alone.' + one.key)"></h2>
                    <p class="zp-asks" x-html="say('ask.' + one.alone.ask)"></p>
                    <div class="zp-picks zp-picks--row"><template x-for="some in one.alone.guess" :key="some"><button type="button" class="st-choice" :class="{ 'is-right': guess !== null && some === one.alone.right, 'is-picked': guess === some }" :disabled="guess !== null" @click="guess = some; settle()"><span x-html="one.alone.ask === 'time' ? say('guess.' + some) : zgZeds(some)"></span><em x-show="guess !== null && (some === one.alone.right || some === guess)" x-text="some === one.alone.right ? '✓' : '✗'"></em></button></template></div>
                    <template x-if="guess !== null"><div role="status">
                        <dl class="zp-bars">
                            <div class="is-both"><dt>{{ $t('world') }}</dt><dd><i :style="`width: ${alone()[0]}%`"></i><b x-html="one.alone.ask === 'time' ? time(sum().days) : zgZeds(sum().cost)"></b><small x-html="one.alone.ask === 'time' ? zgZeds(sum().cost) : time(sum().days)"></small></dd></div>
                            <div><dt x-html="say('only.' + one.key)"></dt><dd><i :style="`width: ${alone()[1]}%`"></i><b x-html="one.alone.ask === 'time' ? say('time.' + one.key) : zgZeds(one.alone.cost)"></b><small x-html="one.alone.ask === 'time' ? zgZeds(one.alone.cost) : say('time.' + one.key)"></small></dd></div>
                        </dl>
                        <p class="st-p" x-html="say('how.' + one.key)"></p>
                        <button type="button" class="st-btn" @click="go('idea')">{{ __('learning.next') }}</button>
                    </div></template>
                </div></template>

                {{-- what one takes away --}}
                <template x-if="screen === 'idea'"><div>
                    <h2 class="st-h" x-html="say('idea.' + one.idea)"></h2>
                    <p class="st-p" x-html="say('idea_say.' + one.idea)"></p>
                    <div class="zr-term"><b x-html="say('term.' + one.idea)"></b><p x-html="say('term_say.' + one.idea)"></p></div>
                    <div class="zg-buttons">
                        <button type="button" class="st-btn" @click="screen = 'pick'">{{ $t('other') }}</button>
                        <button type="button" class="st-btn st-btn--soft" @click="start(one.key)">{{ __('learning.again') }}</button>
                        <a class="st-btn st-btn--soft" href="{{ route('holistonomy.index') }}">{{ __('learning.back') }}</a>
                    </div>
                    <p class="st-note">{{ $t('approx') }}</p>
                </div></template>
            </div>
        </div></template>
    </section>
</div>
<style>
    .zr { --work: #0F5A47; --mine: #00A47D; --less: 0px; --map: clamp(210px, calc(100svh - 56px - 118px - 163px - var(--less)), 470px); } .zr.is-hybrid { --less: 13px; } .zr-pick { width: 100%; } .zr .zg-card { padding-bottom: 14px; } .zr .zr-mini { display: flex; justify-content: center; gap: 8px; } .zr-mini img { width: 38px; height: 38px; padding: 6px; border-radius: 99px; background: #fff; object-fit: contain; } .st .zr-pick .st-p { margin-bottom: 6px; }
    .zr-left { display: grid; gap: 12px; min-width: 0; align-content: center; } .zr .is-news .zp-pic > img, .zr .is-alone .zp-pic > img { aspect-ratio: auto; height: var(--map); } .zr .is-alone .zp-pic > img { height: clamp(210px, calc(100svh - 56px - 118px - 142px - var(--less)), 351px); } .st .zr .is-bad, .st.zr .is-bad { color: #B42318; }
    .zr-says { position: absolute; left: 4%; top: 11%; display: flex; align-items: center; gap: 12px; max-width: 54%; margin: 0; padding: 12px 20px 12px 14px; border-radius: 24px; background: #fff; box-shadow: 0 14px 28px -12px rgba(15, 42, 34, .55); font: 800 20px/1.22 "Manrope", "Open Sans", sans-serif; color: #0F2A22; text-wrap: balance; transform-origin: 100% 100%; animation: zr-pop .45s cubic-bezier(.3, 1.6, .5, 1) .2s both; } .zr-says img { flex: none; width: 58px; height: 58px; object-fit: contain; } .zr-says::after { content: ""; position: absolute; right: 26px; bottom: -15px; width: 30px; height: 17px; background: #fff; clip-path: polygon(0 0, 78% 0, 100% 100%); } @keyframes zr-pop { from { opacity: 0; scale: .5; } }
    .zr-left .zr-says img { aspect-ratio: auto; animation: none; }

    /* the order */
    .zr-facts { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin: 0 0 16px; } .zr-facts > div { display: grid; grid-template-columns: auto 1fr; align-items: center; gap: 0 12px; padding: 11px 16px; border-radius: 20px; background: #F1F6F4; } .zr-facts img { grid-row: span 2; width: 44px; height: 44px; object-fit: contain; } .zr-facts dt { font: 700 15px/1.3 "Open Sans", sans-serif; color: #44564F; } .zr-facts dd { margin: 0; font: 800 25px/1.15 "Manrope", "Open Sans", sans-serif; color: #0F2A22; white-space: nowrap; } .zr-facts .is-wide { grid-column: 1 / -1; } .zr-facts .is-wide dd { font-size: 19px; }

    /* what is left and the day it arrives */
    .zr-gauges { display: grid; gap: 10px; } .st .zr-gauges p { display: flex; justify-content: space-between; align-items: center; gap: 14px; margin: 0 0 5px; font: 700 15px/1.3 "Open Sans", sans-serif; color: #33443E; } .zr-gauges p > span { display: inline-flex; align-items: center; gap: 6px; } .zr-gauges p b { font: 800 17px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; white-space: nowrap; } .zr-gauges p img { width: 20px; height: 20px; object-fit: contain; } .zr-gauges .is-left b { font-size: 20px; color: #016950; } .zr-gauges .is-left.is-bad b { color: #B42318; }
    .zr-bar { display: flex; height: 26px; border-radius: 9px; background: var(--mine); overflow: hidden; } .zr-bar i { display: grid; place-items: center; box-sizing: border-box; min-width: 6px; border-right: 2px solid #fff; background: var(--c); transition: width .5s cubic-bezier(.2, .8, .2, 1); } .zr-bar i.is-work { background: var(--work); } .zr-bar img, .zr-lines img { width: 20px; height: 20px; padding: 2px; border-radius: 99px; background: #fff; object-fit: contain; } .zr-bar i.is-none, .zr-lines i.is-none { min-width: 0; width: 0 !important; border: 0; overflow: hidden; } .zr-bar i.is-lost { margin-left: auto; border: 0; border-left: 2px solid #fff; background: repeating-linear-gradient(135deg, #F3C5BD 0 7px, #FBE9E5 7px 14px); } .zr-bar i.is-lost.is-none { border: 0; }
    .zr-lines { position: relative; display: grid; grid-template-rows: repeat(3, 15px); gap: 3px; border-radius: 9px; background: repeating-linear-gradient(#F1F6F4 0 15px, transparent 15px 18px); } .zr-lines i { display: flex; align-items: center; box-sizing: border-box; min-width: 15px; border-radius: 4px; background: var(--c); transition: width .5s cubic-bezier(.2, .8, .2, 1); } .zr-lines i img { width: 15px; height: 15px; padding: 1px; }
    .zr-lines b.is-work { position: absolute; top: 0; bottom: 0; display: grid; place-items: center; box-sizing: border-box; border-left: 2px solid #fff; border-radius: 0 6px 6px 0; background: var(--work); transition: left .5s cubic-bezier(.2, .8, .2, 1), width .5s cubic-bezier(.2, .8, .2, 1); } .zr-lines b.is-none, .zr-lines u.is-none { opacity: 0; } .zr-lines em { position: absolute; top: -4px; bottom: -3px; width: 0; border-left: 3px dashed #C81E4B; transition: left .5s cubic-bezier(.2, .8, .2, 1); } .zr-lines u { position: absolute; top: -4px; bottom: -4px; width: 4px; margin-left: -2px; border-radius: 9px; background: #0F2A22; box-shadow: 0 0 0 2px #fff; }

    /* the parts */
    .st .zr-step { margin: 0 0 4px; font: 800 15px/1.3 "Manrope", "Open Sans", sans-serif; color: #44564F; } .zr-what { display: flex; align-items: center; gap: 12px; margin-bottom: 8px; } .zr-what img { width: 54px; height: 54px; object-fit: contain; } .st .zp-side .zr-what .st-h { margin: 0; font-size: 32px; } .zr .zp-side .st-btn:disabled { background: #C9D6D1; box-shadow: none; cursor: default; transform: none; } .zr .zp-side > div > .st-btn, .zr .zp-side [role=status] > .st-btn { margin-top: 14px; }
    .zr-picks .st-choice > span:not(.zr-price) { flex: 1; } .zr-picks .st-choice b { font-weight: 800; } .zr-picks .st-choice.is-on { border-color: var(--c); background: #FFFBEF; box-shadow: inset 0 0 0 1px var(--c); } .zr-price { flex: none; text-align: right; } .zr-price b { display: block; font: 800 19px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; white-space: nowrap; } .zp-picks .zr-price small { display: flex; justify-content: flex-end; align-items: center; gap: 4px; font-size: 15px; font-weight: 700; white-space: nowrap; } .zp-picks .zr-price small img { width: 18px; height: 18px; } .zp-picks .is-slow .zr-price small { color: #B42318; }
    .st .zr-when { margin: 12px 0 0; font: 800 17px/1.35 "Manrope", "Open Sans", sans-serif; color: #016950; } .st .zr-when.is-bad { color: #B42318; } .zr .is-news .zr-when, .zr .is-paid .zr-when { margin: 0 0 12px; }

    /* the news, the trip and what is left */
    .st .zr-news { display: flex; align-items: center; gap: 8px; margin: 0 0 6px; font: 800 17px/1.3 "Manrope", "Open Sans", sans-serif; color: #B42318; } .zr-news img { width: 32px; height: 32px; }
    .st .zr-day { margin: 0 0 14px; font: 800 52px/1 "Manrope", "Open Sans", sans-serif; letter-spacing: -.02em; color: #016950; font-variant-numeric: tabular-nums; } .zr-way { display: grid; gap: 8px; margin: 0; padding: 0; list-style: none; } .zr-way li { display: flex; align-items: center; gap: 12px; min-height: 50px; padding: 5px 16px; border-radius: 18px; background: #F1F6F4; font: 800 17px/1.25 "Manrope", "Open Sans", sans-serif; color: #0F2A22; transition: background .3s, opacity .3s; } .zr-way li b { flex: 1; } .zr-way img { width: 34px; height: 34px; object-fit: contain; } .zr-way li.is-here { background: #DDF6EC; } .zr-way li.is-here::after { content: "✓"; display: grid; place-items: center; width: 28px; height: 28px; border-radius: 99px; background: #00A47D; color: #fff; } .zr-way li.is-off { opacity: .55; }
    .zr-rows { margin: 0 0 14px; } .zr-rows > div { display: flex; justify-content: space-between; gap: 16px; padding: 6px 2px; border-bottom: 1px solid #DCE8E4; font-size: 17px; line-height: 1.35; } .zr-rows dt { font-weight: 600; color: #33443E; } .zr-rows dd { margin: 0; font: 800 18px/1.3 "Manrope", "Open Sans", sans-serif; color: #0F2A22; white-space: nowrap; font-variant-numeric: tabular-nums; } .zr-rows .is-late dd, .zr-rows .is-late dt { color: #B42318; }
    .zr .is-alone .st-choice { justify-content: center; min-height: 54px; font-size: 18px; } .zr .is-alone .st-choice > span { flex: none; } .zr .is-alone .st-choice em { font-style: normal; font-weight: 800; color: #016950; } .zr .is-alone .st-choice.is-picked:not(.is-right) em { color: #B42318; } .zr .is-alone .zp-bars { gap: 8px; margin-bottom: 12px; } .zr .is-alone .zp-bars small { font: 700 15px/1.2 "Open Sans", sans-serif; color: #44564F; white-space: nowrap; } .zr .zp-bars div:not(.is-both) i { background: #E08A1E; } .st.zr .is-alone .st-p { margin-bottom: 12px; font-size: 17px; line-height: 1.4; }
    .zr-term { padding: 14px 20px; border-radius: 20px; background: #0F2A22; } .zr-term b { font: 800 20px/1.25 "Manrope", "Open Sans", sans-serif; color: #fff; } .st .zr-term p { margin: 4px 0 0; font-size: 17px; line-height: 1.4; color: #D5E8E1; }

    /* the map */
    .zr-map { position: relative; height: var(--map); border-radius: 26px; overflow: hidden; background: linear-gradient(#CFEAFA, #B5DEF4); box-shadow: 0 24px 48px -28px rgba(15, 42, 34, .6); --u: 14; } .zr .is-idea .zr-map { height: clamp(250px, calc(100svh - 56px - 118px - 60px), 470px); } .zr-map svg { position: absolute; inset: 0; width: 100%; height: 100%; } .zr-land { fill: #BCDFC8; stroke: #fff; stroke-width: calc(var(--u) * .7px); } .zr-map svg [data-shape] { stroke: #fff; stroke-width: calc(var(--u) * 1px); }
    .zr-map .zr-line, .zr-map .zr-case { fill: none; stroke-linecap: round; stroke-linejoin: round; } .zr-case { stroke: #fff; stroke-width: calc(var(--u) * 7px); } .zr-line { stroke: var(--c); stroke-width: calc(var(--u) * 4px); } .is-thin .zr-case { stroke-width: calc(var(--u) * 4.4px); opacity: .8; } .is-thin .zr-line { stroke-width: calc(var(--u) * 2.2px); } .zr-line.is-faint { opacity: .28; }
    .zr-pin { position: absolute; left: 0; top: 0; width: 0; height: 0; } .zr-pin > i { position: absolute; left: -9px; top: -9px; box-sizing: border-box; width: 18px; height: 18px; border: 3px solid #fff; border-radius: 99px; background: var(--c); box-shadow: 0 3px 8px rgba(15, 42, 34, .45); } .zr-pin > img { position: absolute; max-width: none; left: -17px; top: -17px; box-sizing: border-box; width: 34px; height: 34px; padding: 4px; border: 3px solid var(--c); border-radius: 99px; background: #fff; object-fit: contain; box-shadow: 0 4px 10px rgba(15, 42, 34, .4); } .zr-pin[data-k] { cursor: pointer; } .zr-pin[data-k]::after { content: ""; position: absolute; left: -24px; top: -24px; width: 48px; height: 48px; border-radius: 99px; } .zr-pin.is-small > img { left: -13px; top: -13px; width: 26px; height: 26px; padding: 3px; border-width: 2px; }
    .zr-pin > b { position: absolute; width: max-content; font: 800 15px/1 "Manrope", "Open Sans", sans-serif; color: #0F2A22; text-shadow: 0 0 3px #fff, 0 0 3px #fff, 0 0 3px #fff, 0 0 5px #fff, 0 0 7px #fff; --r: 13px; } .zr-pin > img ~ b { --r: 21px; } .zr-pin.is-t > b { bottom: var(--r); translate: calc(-50% + var(--dx, 0px)) 0; } .zr-pin.is-b > b { top: var(--r); translate: calc(-50% + var(--dx, 0px)) 0; } .zr-pin.is-l > b { right: var(--r); top: -7px; } .zr-pin.is-r > b { left: var(--r); top: -7px; }
    .zr-runs img { position: absolute; max-width: none; left: -19px; top: -21px; width: 38px; height: 38px; object-fit: contain; filter: drop-shadow(0 4px 5px rgba(15, 42, 34, .45)); } .zr-runs img.is-gone { opacity: 0; transition: opacity .3s; }

    .is-hybrid .zr-why { display: none; } .st.is-hybrid .is-ready .st-p { margin-bottom: 11px; } .st.is-hybrid .zr-says { font-size: 17px; } .st.is-hybrid .zr-says .zv-hy-e, .is-hybrid .zr-when .zv-hy-e { display: block; margin: 1px 0 0; } .is-hybrid .zr-facts dt { font-size: 14px; line-height: 1.2; } .st.is-hybrid .zp-side .zr-what .st-h { font-size: 28px; } .st.is-hybrid .zr-when { font-size: 16px; line-height: 1.25; } .is-hybrid .zr-rows > div { padding: 4px 2px; font-size: 16px; } .st.is-hybrid .zr-term p { font-size: 16px; } .is-hybrid .zr-way li { min-height: 46px; font-size: 16px; }
    @media (max-width: 900px) {
        .zr, .zr.is-hybrid { --map: clamp(150px, 20.5svh, 230px); } .zr-left { gap: 8px; } .zr .is-idea .zr-map { height: clamp(170px, 26svh, 260px); } .zr .is-alone .zp-pic > img { height: auto; aspect-ratio: 16 / 9; } .zr-map { border-radius: 18px; } .zr-pin > b { font-size: 13px; }
        .zr-says { gap: 8px; max-width: 58%; padding: 7px 12px 7px 9px; border-radius: 16px; font-size: 14px; } .zr-says img { width: 34px; height: 34px; } .zr-says::after { bottom: -10px; width: 20px; height: 11px; } .st.is-hybrid .zr-says { font-size: 13px; }
        .zr-gauges { gap: 6px; } .st .zr-gauges p { margin-bottom: 3px; font-size: 14px; } .zr-gauges p b { font-size: 15px; } .zr-gauges .is-left b { font-size: 17px; } .zr-bar { height: 20px; } .zr-bar img { width: 16px; height: 16px; } .zr-lines { grid-template-rows: repeat(3, 10px); gap: 2px; background: repeating-linear-gradient(#F1F6F4 0 10px, transparent 10px 12px); } .zr-lines i { min-width: 10px; } .zr-lines i img { width: 10px; height: 10px; padding: 0; }
        .zr .is-alone .zr-left { display: contents; } .zr .is-alone .zg-real { order: 3; }
        .zr .is-part .zp-side > div { position: relative; } .st:not(.is-hybrid) .is-part .zr-step { position: absolute; right: 2px; top: 9px; font-size: 14px; } .zr-money .zv-hy-e { display: none; } .zr-picks { gap: 7px; } .zr .zr-picks .st-choice { min-height: 48px; padding: 5px 11px; gap: 10px; font-size: 16px; } .zr-picks .st-choice > img { width: 30px; height: 30px; } .zr-price b { font-size: 17px; } .zp-picks .zr-price small { font-size: 14px; } .st .zp-side .zp-asks { margin-bottom: 6px; font-size: 16px; }
        .zr-what { gap: 9px; margin-bottom: 4px; } .zr-what img { width: 38px; height: 38px; } .st .zp-side .zr-what .st-h, .st.is-hybrid .zp-side .zr-what .st-h { font-size: 23px; } .st .zr-step { margin-bottom: 0; } .zr .zp-side > div > .st-btn, .zr .zp-side [role=status] > .st-btn { width: 100%; margin-top: 10px; }
        .zr-facts dd { font-size: 21px; } .zr-facts > div { padding: 8px 12px; gap: 0 9px; } .zr-facts img { width: 36px; height: 36px; } .zr-facts .is-wide dd { font-size: 17px; } .st .zr-day { font-size: 38px; margin-bottom: 10px; } .zr-way li { min-height: 42px; font-size: 16px; } .zr-way { gap: 6px; } .zr .is-alone .st-choice { flex-direction: row; font-size: 16px; } .zr .is-alone .zp-bars b { font-size: 18px; }
    }
    @media (prefers-reduced-motion: reduce) { .zr-says { animation: none; } .zr-bar i, .zr-lines i, .zr-lines b.is-work, .zr-lines em { transition: none; } }
</style>
<script src="{{ asset('images/holistonomy/world-map.js') }}?v={{ filemtime(public_path('images/holistonomy/world-map.js')) }}"></script>
<script>
    (function () {
        const world = window.ZV_WORLD, calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
        const between = (value, least, most) => Math.max(least, Math.min(most, value));

        /** The map: the part of the world it looks at, the ways, the pins with their names and what runs over it. */
        const map = {
            box: null, view: null, goal: null, boxes: [], pins: [], runs: [], frame: 0, last: 0,
            /** Its layers, once for each time it comes onto the page. */
            open(box) {
                if (this.box === box) return;
                this.box = box; this.view = null;
                box.innerHTML = `<svg preserveAspectRatio="xMidYMid slice"><path class="zr-land" d="${world.land}"/><g></g><g></g></svg><div></div><div class="zr-runs"></div>`;
                [this.svg, this.names, this.riders] = box.children;
                [, this.shapes, this.ways] = this.svg.children;
                new ResizeObserver(() => { if (box.clientWidth && this.boxes.length) { this.goal = this.fit(this.boxes); this.view = [...this.goal]; this.beside(); this.wake(); } }).observe(box);
            },
            /** What it has to look at to show these boxes with room for the names: [x, y, units in a pixel]. It never leaves the world. */
            fit(boxes) {
                const [w, h] = [this.box.clientWidth, this.box.clientHeight], [wx, wy, ww, wh] = world.view, side = Math.min(86, w * .16), up = Math.min(42, h * .17);
                const from = [0, 1].map((i) => Math.min(...boxes.map((one) => one[i]))), to = [2, 3].map((i) => Math.max(...boxes.map((one) => one[i])));
                const unit = Math.min(ww / w, wh / h, Math.max((to[0] - from[0]) / (w - 2 * side), (to[1] - from[1]) / (h - 2 * up), 3.2));
                return [between((from[0] + to[0] - w * unit) / 2, wx, wx + ww - w * unit), between((from[1] + to[1] - h * unit) / 2, wy, wy + wh - h * unit), unit];
            },
            show({ shapes, ways, pins, boxes }) {
                this.shapes.innerHTML = shapes.map(([place, colour, strength]) => world.one[place] ? `<path data-shape d="${world.one[place]}" fill="${colour}" fill-opacity="${strength}"/>` : '').join('');
                this.ways.innerHTML = ways.map((way) => `<g class="${way.thin ? 'is-thin' : ''}" style="--c: ${way.colour}"><path class="zr-case" d="${way.d}"/>${way.run ? `<path class="zr-line is-faint" d="${way.d}"/>` : ''}<path class="zr-line" d="${way.d}"${way.run ? ' pathLength="1" stroke-dasharray="1 1" stroke-dashoffset="1"' : ''}/></g>`).join('');
                this.riders.innerHTML = '';
                this.runs = ways.map((way, i) => ({ way, line: this.ways.children[i].lastElementChild })).filter(({ way }) => way.run).map(({ way, line }) => {
                    const rider = document.createElement('img');
                    rider.src = way.icon; rider.alt = ''; this.riders.append(rider);
                    return { ...way, line, rider, long: line.getTotalLength(), done: 0 };
                });
                const there = {};
                this.names.innerHTML = '';
                this.pins = pins.map((pin) => {
                    const box = document.createElement('span'), nth = there[`${pin.x} ${pin.y}`] = (there[`${pin.x} ${pin.y}`] ?? -1) + 1;
                    box.style.setProperty('--c', pin.colour);
                    if (pin.k !== undefined) box.dataset.k = pin.k;
                    box.append(document.createElement(pin.icon ? 'img' : 'i'));
                    if (pin.icon) { box.firstChild.src = pin.icon; box.firstChild.alt = ''; }
                    if (pin.name && !nth) { box.append(document.createElement('b')); box.lastChild.textContent = pin.name; }
                    this.names.append(box);
                    return { ...pin, box, nth };
                });
                this.boxes = boxes; this.goal = this.fit(boxes); this.view ??= [...this.goal];
                if (calm) this.view = [...this.goal];
                this.beside();
                this.wake();
            },
            /** On which side of its pin each name goes: the one of App\Support\TradeMap or, if something else is there or it leaves the map, another. */
            beside() {
                const [w, h] = [this.box.clientWidth, this.box.clientHeight], [vx, vy, unit] = this.goal, taken = [];
                const over = (a, b) => Math.max(0, Math.min(a[2], b[2]) - Math.max(a[0], b[0])) * Math.max(0, Math.min(a[3], b[3]) - Math.max(a[1], b[1]));
                const spots = this.pins.map((pin) => { const x = (pin.x - vx) / unit + pin.nth * 27, y = (pin.y - vy) / unit, r = pin.small ? 13 : pin.icon ? 17 : 9; return { pin, x, y, r, disc: [x - r, y - r, x + r, y + r] }; });
                for (const { pin, x, y, r, disc } of spots) {
                    const name = pin.box.querySelector('b'), wide = name?.offsetWidth ?? 0, dx = between(0, wide / 2 + 4 - x, w - wide / 2 - 4 - x);
                    const at = { l: [x - r - 5 - wide, y - 8, x - r - 4, y + 8], r: [x + r + 4, y - 8, x + r + 5 + wide, y + 8], t: [x + dx - wide / 2, y - r - 20, x + dx + wide / 2, y - r - 3], b: [x + dx - wide / 2, y + r + 3, x + dx + wide / 2, y + r + 20] };
                    const cost = (side) => spots.reduce((all, one) => all + (one.disc === disc ? 0 : over(at[side], one.disc)), 0) + taken.reduce((all, one) => all + 2 * over(at[side], one), 0) + (at[side][0] < 3 || at[side][1] < 3 || at[side][2] > w - 3 || at[side][3] > h - 3 ? 900 : 0) + (side === pin.side ? 0 : 12);
                    const side = name ? ['l', 'r', 't', 'b'].reduce((best, one) => cost(one) < cost(best) ? one : best) : pin.side;
                    if (name) taken.push(at[side]);
                    pin.box.className = `zr-pin is-${side}${pin.small ? ' is-small' : ''}`;
                    pin.box.style.setProperty('--dx', dx + 'px');
                }
            },
            wake() { if (!this.frame) { this.last = performance.now(); this.frame = requestAnimationFrame((now) => this.draw(now)); } },
            /** One picture of it: a step nearer to where it looks, and each lorry, ship or plane where it is by now. */
            draw(now) {
                const step = 1 - Math.exp(-(now - this.last) / 170), far = Math.max(...this.goal.map((value, i) => Math.abs(value - this.view[i]) / (i === 2 ? .01 : this.goal[2])));
                this.last = now; this.frame = 0;
                this.view = far < .4 ? [...this.goal] : this.view.map((value, i) => value + (this.goal[i] - value) * step);
                const [vx, vy, unit] = this.view;
                this.svg.setAttribute('viewBox', `${vx} ${vy} ${this.box.clientWidth * unit} ${this.box.clientHeight * unit}`);
                this.box.style.setProperty('--u', unit);
                for (const pin of this.pins) pin.box.style.transform = `translate(${((pin.x - vx) / unit + pin.nth * 27).toFixed(1)}px, ${((pin.y - vy) / unit).toFixed(1)}px)`;
                for (const run of this.runs) {
                    run.done = between(run.at(now), 0, 1);
                    const at = run.line.getPointAtLength(run.done * run.long), next = run.line.getPointAtLength(Math.min(1, run.done + .02) * run.long), right = next.x - at.x;
                    if (Math.abs(right) > 1) run.flip = (right > 0) !== (run.by === 'plane');
                    run.line.setAttribute('stroke-dashoffset', 1 - run.done);
                    run.rider.style.transform = `translate(${((at.x - vx) / unit).toFixed(1)}px, ${((at.y - vy) / unit).toFixed(1)}px) scaleX(${run.flip ? -1 : 1})`;
                    run.rider.classList.toggle('is-gone', run.done >= 1);
                }
                if (this.box.clientWidth && (far >= .4 || this.runs.some((run) => run.done < 1))) this.wake();
            },
        };

        window.zrRoutes = function (cfg) {
            const desk = zpDesk(cfg);
            let clock = 0;
            return {
                ...desk, screen: 'pick', one: null, at: 0, got: [], look: null, choice: null, guess: null, day: 0, found: cfg.found,
                colours: ['#1F6FD0', '#D9480F', '#6B2C91'],
                say(key, values = {}) { return Object.entries(values).reduce((text, [name, value]) => text.replaceAll('#en:' + name, value.en ?? value).replaceAll('#' + name, value.own ?? value), cfg.texts[key] ?? ''); },
                /** An amount for a text: the English half of a hybrid class writes it in English. */
                both: (value) => ({ own: zgZeds(value), en: 'Ƶ\u00A0' + value.toLocaleString('en-GB') }),
                time(days) { return days === 1 ? this.say('one_day') : this.say('days', { n: zgNumber(days) }); },

                // ── the order ──
                part() { return this.one.parts[this.at]; },
                /** How a part comes: where it was bought - or, while it is being bought, where one looks - and what the news and the answer to it change. */
                leg(i, choice = this.choice) {
                    const { from } = this.one.parts[i], one = from[this.screen === 'part' && i === this.at ? this.look : this.got[i]], { event } = this.one;
                    if (!one || !choice || i !== event.part) return one ?? null;
                    const change = event.choices.find((some) => some.key === choice), other = from[one.other];
                    return choice === 'switch' ? { ...other, price: other.price + other.up }
                        : { ...one, by: change.by ?? one.by, d: change.d ?? one.d, box: change.box ?? one.box, price: one.price + one.up + (change.cost ?? 0), days: (change.days ?? one.days) + (change.add ?? 0) + (change.hold ?? 0), hold: change.hold ?? 0 };
                },
                legs(choice = this.choice) { return this.one.parts.map((part, i) => this.leg(i, choice)); },
                slowest(choice = this.choice) { return Math.max(0, ...this.legs(choice).map((leg) => leg?.days ?? 0)); },
                /** The same sum as App\Support\TradeRoutes::sum(). */
                sum(choice = this.choice) {
                    const cost = this.legs(choice).reduce((all, leg) => all + (leg?.price ?? 0), this.one.work[0]), days = this.slowest(choice) + this.one.work[1], late = Math.max(0, days - this.one.in);
                    const pays = late > cfg.patience ? 0 : Math.round(this.one.pays * (late ? 1 - cfg.less : 1));
                    return { cost, days, late, pays, earn: pays - cost };
                },
                /** What is not paid for being late, as far as there is room for it in the bar. */
                lost() { const { cost, pays } = this.sum(); return Math.min(this.one.pays - pays, Math.max(0, this.one.pays - cost)); },
                /** A number of days on the calendar, in per cent of its width. */
                wide(days) { return 100 * days / Math.max(this.one.in * 1.12, this.sum().days * 1.03); },
                when() { const { late, days } = this.sum(); return this.say(late > cfg.patience ? 'cancel' : late === 1 ? 'late_one' : late ? 'late' : 'on_time', { n: zgNumber(late || days) }); },

                hit() { const { event, parts } = this.one; return parts[event.part].from[this.got[event.part]].hit; },
                choices() {
                    const { key, event, parts } = this.one, from = parts[event.part].from[this.got[event.part]], other = parts[event.part].from[from.other];
                    return event.choices.filter((some) => some.key !== 'switch' || other).map((some) => ({ ...some, ...this.sum(some.key), more: this.leg(event.part, some.key).price - from.price,
                        icon: some.icon ?? cfg.icons[other.by], says: some.key === 'switch' ? this.say('buy_in.' + other.place) : this.say(`choices.${key}.${some.key}`) }));
                },
                rows() {
                    const { cost, pays } = this.sum(), first = this.legs(null).reduce((all, leg) => all + leg.price, 0), late = this.one.pays - pays, more = cost - this.one.work[0] - first;
                    return [['pays', this.one.pays], late && ['late', -late], ['work', -this.one.work[0]], ['parts', -first], more && ['event', -more]].filter(Boolean);
                },
                /** The two bars of "all of it in one country": days or money, whichever was asked. */
                alone() { const both = this.one.alone.ask === 'time' ? [this.sum().days, this.one.alone.days] : [this.sum().cost, this.one.alone.cost]; return both.map((value) => 56 * value / Math.max(...both)); },

                // ── from one screen to the next ──
                onMap() { return ['part', 'ready', 'trip', 'idea'].includes(this.screen); },
                counting() { return ['part', 'ready', 'news', 'trip'].includes(this.screen); },
                picture() { return { order: 'call', news: this.one.event.picture, paid: this.sum().late ? 'late' : 'full', alone: 'alone_' + this.one.key }[this.screen]; },
                go(screen) { this.screen = screen; this.draw(); this.settle(); if (innerWidth >= 900) document.querySelector('.zv-main')?.scrollTo({ top: 0 }); },
                start(key) { this.one = cfg.products[key]; this.got = this.one.parts.map(() => null); this.at = 0; this.look = this.choice = this.guess = null; this.screen = 'order'; this.$nextTick(() => this.settle()); },
                see(k) { this.look = k; this.draw(); },
                tap(event) { const pin = event.target.closest('[data-k]'); if (pin && this.screen === 'part') this.see(+pin.dataset.k); },
                buy() { this.got[this.at] = this.look; this.look = null; const next = this.got.indexOf(null); if (next >= 0) this.at = next; this.go(next < 0 ? 'ready' : 'part'); },
                change(i) { this.at = i; this.look = this.got[i]; this.go('part'); },
                decide(key) { this.choice = key; this.settle(); },
                retry() { this.choice = this.guess = null; this.go('ready'); },
                /** The order leaves: the days go by, faster the more there are. */
                leave() {
                    if (calm) return this.go('paid');
                    const end = this.sum().days, takes = 2600 + Math.min(2400, end * 50), from = performance.now();
                    clearInterval(clock); this.day = 0; this.go('trip');
                    clock = setInterval(() => {
                        this.day = Math.min(end, Math.floor((performance.now() - from) / takes * end));
                        if (this.day >= end) { clearInterval(clock); setTimeout(() => { if (this.screen === 'trip') this.go('paid'); }, 1100); }
                    }, 40);
                    this.gone = (now) => (now - from) / takes * end;
                },
                settle() { desk.settle.call(this); if (this.screen === 'idea') { if (!this.found.includes(this.one.key)) this.found.push(this.one.key); zgPiece(this.one.key); } },

                // ── what the map shows ──
                draw() {
                    if (!this.onMap()) return;
                    this.$nextTick(() => {
                        const { one, screen } = this, shapes = [[one.home, '#0F5A47', .9]], ways = [], pins = [], boxes = [], named = new Set(), buying = screen === 'part', trip = screen === 'trip', now = performance.now();
                        one.parts.forEach((part, i) => {
                            const colour = this.colours[i], leg = this.leg(i), here = buying && i === this.at;
                            if (here) part.from.forEach((from, k) => {
                                shapes.push([from.place, colour, k === this.look ? .85 : .4]); boxes.push(from.box);
                                pins.push({ ...from.pin, k, colour, icon: k === this.look ? part.icon : '', name: cfg.places[from.place] });
                            });
                            if (!leg || leg.by === 'here') return;
                            const icon = cfg.icons[leg.by], hold = leg.hold ?? 0;
                            ways.push({ d: leg.d, colour, icon, by: leg.by, thin: buying && !here, run: !calm && (here || trip), at: trip ? (time) => (this.gone(time) - hold) / (leg.days - hold) : (time) => (time - now) / (500 + 50 * leg.days) });
                            if (here) return;
                            shapes.push([leg.place, colour, .4]); if (!buying) boxes.push(leg.box);
                            pins.push({ ...leg.pin, colour, icon: part.icon, small: buying, name: buying || named.has(leg.place) ? '' : cfg.places[leg.place] }); named.add(leg.place);
                        });
                        pins.push({ ...one.pin, colour: '#0F5A47', icon: cfg.icons.factory, name: cfg.places[one.home] });
                        if (!boxes.length) boxes.push([one.pin.x - 900, one.pin.y - 400, one.pin.x + 900, one.pin.y + 400]);
                        map.open(this.$refs.map); map.show({ shapes, ways, pins, boxes });
                    });
                },
            };
        };
    })();
</script>
@endsection
