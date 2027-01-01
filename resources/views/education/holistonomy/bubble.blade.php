@extends('layouts.profile')

@section('title', __('learning.names.game-bubble'))
@section('no_page_back', '1')

{{-- The bubble (Student\HolistonomyController, App\Support\Bubble): Comet, a digital coin that does nothing, goes up every
     week. With 100 pretend zeds the student buys, sells or waits while their friends, a singer in an advert and a stranger who
     «guarantees» double write to them, until it bursts - nobody knows which week. Then: what is left, where the winners'
     money came from, five sentences that are a warning or a good sign, and three times that it really happened. Nothing they
     choose is sent or kept. Getting to the last screen is the activity. --}}
@section('content')
@include('partials.story')
@php
    $t = fn ($key, $with = []) => __('game_bubble.' . $key, $with);
    $from = \App\Support\Bubble::SOURCES;
    $source = fn ($one) => '<a href="' . $from[$one][1] . '" target="_blank" rel="noopener">' . e(__('learning.source')) . colon() . ' ' . e($from[$one][0]) . '</a>';
@endphp
<div class="st zp zk{{ \App\Support\Hybrid::on() ? ' is-hybrid' : '' }}" x-data="zkBubble(@js($game))">
    @include('education.holistonomy._shell')
    @include('education.holistonomy._desk')
    <section class="st-part"><div class="zp-desk" :class="['is-' + screen, !picture() && 'is-wide']">
        <figure class="zp-pic" x-show="picture()">
            <img src="{{ $game['pictures']['start']['src'] }}" alt="{{ $game['pictures']['start']['alt'] }}" width="1280" height="720" x-show="picture() === 'start'">
            <template x-for="one in [picture()].filter(name => name && name !== 'start')" :key="one"><img :src="cfg.pictures[one].src" :alt="cfg.pictures[one].alt" width="1280" height="720"></template>
        </figure>

        <div class="zp-side" x-ref="side" tabindex="-1">
            <div x-show="screen === 'start'">
                <h2 class="st-h zp-big">{{ $t('start') }}</h2>
                <p class="st-p">{{ $t('start_sub') }}</p>
                <p class="st-p"><b x-html="say('start_have', { zeds: zeds(cfg.money) })">{{ \App\Support\Hybrid::text('game_bubble.start_have', fn ($locale) => ['zeds' => \App\Support\Money::short($game['money'], 'Ƶ', $locale)]) }}</b></p>
                <button type="button" class="st-btn" @click="go('weeks')">{{ $t('go') }}</button>
            </div>

            {{-- week after week: the price, a message and what one does --}}
            <template x-if="screen === 'weeks'"><div class="zk-weeks">
                <div class="zk-board" :class="{ 'is-fallen': fallen }">
                    <div class="zk-price"><img src="{{ $one->picture }}" alt=""><span><small>{{ $t('price') }}</small><b x-text="zeds(price()).own"></b></span></div>
                    <div class="zk-chart" role="img" :aria-label="spoken()">
                        <svg viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true"><path class="zk-area" :d="area()"></path><path class="zk-line" :d="line()"></path><path class="zk-line is-fall" x-show="fallen" :d="line(true)"></path></svg>
                        <template x-for="(point, i) in points()" :key="i"><i class="zk-dot" :class="{ 'is-last': i === points().length - 1 }" :style="`left: ${point.x}%; top: ${point.y}%`" :title="point.week > week ? '' : point.week + ': ' + zeds(cfg.prices[i]).own"></i></template>
                        <template x-for="n in week" :key="n"><b class="zk-week" :style="`left: ${across(n)}%`" x-text="n"></b></template>
                    </div>
                </div>
                <div class="zk-turn">
                    <h2 class="st-h" x-html="fallen ? say('fallen') : say('week', { n: week })"></h2>
                    <div role="status">
                        <template x-if="!fallen"><div class="zk-msg" :class="'is-' + chat()">
                            <img :src="cfg.icons[chat()]" alt="">
                            <div><b x-html="cfg.names[chat()] ?? say('stranger')"></b><em x-show="chat() === 'singer'">{{ $t('ad') }}</em>
                                <p x-html="say('chat.' + chat(), { zeds: zeds(cfg.step), from: zeds(cfg.money), to: zeds(cfg.money * cfg.prices[1]) })"></p></div>
                        </div></template>
                        <p class="zk-out" x-show="!fallen && chat() === 'scam' && scam" :class="{ 'is-lost': scam === 'send' }" x-html="scam ? say('scam_out.' + scam, { zeds: zeds(cfg.step) }) : ''"></p>
                        <template x-if="fallen"><p class="st-p zk-all">{{ $t('fallen_say') }}</p></template>
                    </div>
                    <dl class="zk-have">
                        <div><dt>{{ $t('have.account') }}</dt><dd x-text="round(cash)"></dd></div>
                        <div :class="{ 'is-in': coins }"><dt>{{ $t('have.coin') }}</dt><dd><span x-text="round(worth())"></span><small x-show="coins && Math.round(worth() - put)" :class="{ 'is-less': worth() < put }" x-text="(worth() < put ? '−' : '+') + round(Math.abs(worth() - put))"></small></dd></div>
                    </dl>
                    <template x-if="!fallen && chat() === 'scam' && !scam"><div class="zp-picks zp-picks--two">
                        <button type="button" class="st-choice" @click="answer('send')"><img src="{{ \App\Support\Icon::url('💸') }}" alt=""><span x-html="say('scam_do.send', { zeds: zeds(cfg.step) })"></span></button>
                        <button type="button" class="st-choice" @click="answer('block')"><img src="{{ \App\Support\Icon::url('🚫') }}" alt=""><span>{{ $t('scam_do.block') }}</span></button>
                    </div></template>
                    <template x-if="!fallen && (chat() !== 'scam' || scam)"><div class="zp-picks zp-picks--row">
                        <button type="button" class="st-choice" :disabled="cash < cfg.step" @click="turn('buy')"><img src="{{ \App\Support\Icon::url('🪙') }}" alt=""><span x-html="say('do.buy', { zeds: zeds(cfg.step) })"></span></button>
                        <button type="button" class="st-choice" :disabled="!coins" @click="turn('sell')"><img src="{{ \App\Support\Icon::url('💰') }}" alt=""><span>{{ $t('do.sell') }}</span></button>
                        <button type="button" class="st-choice" @click="turn('wait')"><img src="{{ \App\Support\Icon::url('⏳') }}" alt=""><span>{{ $t('do.wait') }}</span></button>
                    </div></template>
                    <button type="button" class="st-btn" x-show="fallen" @click="go('pop')">{{ $t('fallen_go') }}</button>
                </div>
            </div></template>

            {{-- what is left --}}
            <template x-if="screen === 'pop'"><div>
                <h2 class="st-h" x-html="say('pop', { from: zeds(cfg.prices[week - 1]), to: zeds(cfg.after) })"></h2>
                <dl class="zk-left"><div><dt>{{ $t('pop_rows.began') }}</dt><dd x-text="round(cfg.money)"></dd></div><i aria-hidden="true">→</i><div :class="have() < cfg.money ? 'is-less' : 'is-more'"><dt>{{ $t('pop_rows.now') }}</dt><dd x-text="round(have())"></dd></div></dl>
                <p class="st-p" x-html="say('pop_say.' + ended(), { top: whole(top) })"></p>
                <p class="st-p" x-show="scam === 'send'"><b x-html="say('pop_scam', { zeds: zeds(cfg.step) })"></b></p>
                <button type="button" class="st-btn" @click="go('who')">{{ $t('go') }}</button>
            </div></template>

            {{-- nothing comes in from outside: it adds up to zero --}}
            <template x-if="screen === 'who'"><div>
                <template x-if="!guess"><div>
                    <h2 class="st-h">{{ $t('who') }}</h2>
                    <div class="zp-picks">@foreach (\App\Support\Bubble::FROM as $one_from => $icon)<button type="button" class="st-choice" @click="guess = '{{ $one_from }}'; settle()"><img src="{{ $game['icons'][$one_from] }}" alt=""><span>{{ $t("who_opts.$one_from") }}</span></button>@endforeach</div>
                </div></template>
                <template x-if="guess"><div role="status">
                    <h2 class="st-h" x-html="say('who_found.' + (guess === 'later' ? 'right' : 'wrong'))"></h2>
                    <ul class="zk-ten" aria-hidden="true">@foreach ($game['ten'] as $i => $won)<li @class(['is-less' => $won < 0])><img src="{{ $game['faces'][$i] }}" alt=""><b>{{ ($won < 0 ? '−' : '+') . abs($won) }}</b></li>@endforeach</ul>
                    <p class="st-p" x-html="say('who_say', { few: {{ count(array_filter($game['ten'], fn ($won) => $won > 0)) }}, many: {{ count(array_filter($game['ten'], fn ($won) => $won < 0)) }} })"></p>
                    <p class="st-p"><b>{{ $t('who_firm') }}</b></p>
                    <button type="button" class="st-btn" @click="go('signs')">{{ $t('go') }}</button>
                </div></template>
            </div></template>

            {{-- five sentences: a warning or a good sign --}}
            <template x-if="screen === 'signs'"><div class="zk-signs">
                <div>
                    <h2 class="st-h">{{ $t('signs') }}</h2>
                    <ul>@foreach ($game['signs'] as $sign => $is)<li class="is-{{ $is }}" :class="{ 'is-told': signs.{{ $sign }} }">
                        <p>{{ $t("signs_says.$sign") }}</p>
                        <template x-if="!signs.{{ $sign }}"><span class="zk-pick">@foreach (['bad' => '⚠️', 'good' => '👍'] as $as => $icon)<button type="button" @click="signs.{{ $sign }} = '{{ $as }}'"><img src="{{ \App\Support\Icon::url($icon) }}" alt="">{{ $t("signs_opts.$as") }}</button>@endforeach</span></template>
                        <template x-if="signs.{{ $sign }}"><span class="zk-why" role="status"><i aria-hidden="true" x-text="signs.{{ $sign }} === '{{ $is }}' ? '✓' : '✕'" :class="{ 'is-no': signs.{{ $sign }} !== '{{ $is }}' }"></i><span><b>{{ $t("signs_opts.$is") }}</b> <span>{{ $t("signs_why.$sign") }}</span></span></span></template>
                    </li>@endforeach</ul>
                </div>
                <div class="zk-told" :class="{ 'is-ready': told() }">
                    <img x-show="!told()" src="{{ \App\Support\Icon::url('🕵️') }}" alt="">
                    <template x-if="told()"><div>
                        <div class="zg-real"><b>{{ $t('real') }}</b><p>{{ $t('signs_real') }}</p>{!! $source('famous') !!}</div>
                        <button type="button" class="st-btn" @click="go('past')">{{ $t('go') }}</button>
                    </div></template>
                </div>
            </div></template>

            {{-- three times --}}
            <template x-if="screen === 'past'"><div class="zk-times">
                <h2 class="st-h zp-big">{{ $t('past') }}</h2>
                <ul>@foreach (\App\Support\Bubble::PAST as $time => [$year, $icon])<li><img src="{{ $game['icons'][$time] }}" alt=""><b>{{ $year }}</b><i class="is-{{ $time }}" aria-hidden="true"><u></u><u></u></i><p>{{ $t("past_says.$time") }}</p>{!! $source($time) !!}</li>@endforeach</ul>
                <div class="zk-coin"><p>{{ $t('past_bitcoin') }} {!! $source('bitcoin') !!}</p><button type="button" class="st-btn" @click="go('end')">{{ $t('go') }}</button></div>
            </div></template>

            <template x-if="screen === 'end'"><div>
                <h2 class="st-h">{{ $t('end') }}</h2>
                <p class="st-p">{{ $t('end_say') }}</p>
                <div class="zk-idea"><b>{{ $t('ideas.' . $game['idea']) }}</b><p>{{ $t('ideas_say.' . $game['idea']) }}</p></div>
                <div class="zg-buttons">
                    <button type="button" class="st-btn" @click="again()">{{ $t('again') }}</button>
                    <a class="st-btn st-btn--soft" href="{{ route('holistonomy.index') }}">{{ __('learning.back') }}</a>
                </div>
                <p class="st-note">{{ $t('again_say') }}</p>
            </div></template>
        </div>
    </div></section>
</div>
<style>
    .zk { --up: #5B4BC4; --fall: #C8391E; } .zk .zp-desk.is-wide { grid-template-columns: minmax(0, 1fr); }
    /* the price of the coin and the week's message */
    .zk-weeks { display: grid; grid-template-columns: minmax(0, 1.12fr) minmax(0, 1fr); gap: 36px; align-items: stretch; }
    .zk-board { display: flex; flex-direction: column; padding: 20px 26px 16px; border-radius: 30px; background: linear-gradient(170deg, #E8E6FB, #EAF6FB 75%); transition: background .5s; } .zk-board.is-fallen { background: #FBE9E4; }
    .zk-price { display: flex; align-items: center; gap: 14px; } .zk-price img { width: 84px; height: 84px; object-fit: contain; } .zk-price small { display: block; font: 700 16px/1.3 "Open Sans", sans-serif; color: #33443E; } .zk-price b { font: 800 46px/1.05 "Manrope", "Open Sans", sans-serif; letter-spacing: -.02em; color: #0F2A22; font-variant-numeric: tabular-nums; } .is-fallen .zk-price b { color: #A33414; } .is-fallen .zk-price img { filter: grayscale(1); }
    .zk-chart { position: relative; flex: 1; min-height: 250px; margin: 14px 8px 26px; border-bottom: 2px solid #B9C3DC; } .zk-chart svg { position: absolute; inset: 0; width: 100%; height: 100%; overflow: visible; } .zk-area { fill: var(--up); opacity: .13; } .zk-line { fill: none; stroke: var(--up); stroke-width: 4; stroke-linejoin: round; stroke-linecap: round; vector-effect: non-scaling-stroke; } .zk-line.is-fall { stroke: var(--fall); }
    .zk-dot { position: absolute; width: 24px; height: 24px; margin: -12px 0 0 -12px; } .zk-dot::after { content: ""; position: absolute; inset: 7px; border-radius: 99px; background: var(--up); } .zk-dot.is-last::after { inset: 3px; border: 3px solid #fff; box-shadow: 0 3px 9px rgba(15, 42, 34, .35); } .is-fallen .zk-dot.is-last::after { background: var(--fall); }
    .zk-week { position: absolute; top: calc(100% + 5px); width: 30px; margin-left: -15px; text-align: center; font: 700 15px/1.2 "Open Sans", sans-serif; color: #44564F; }
    .zk-turn { display: flex; flex-direction: column; justify-content: center; } .st .zk-turn .st-h { font-size: 30px; margin-bottom: 10px; } .zk-turn .st-btn { align-self: flex-start; }
    .zk-msg { display: grid; grid-template-columns: 56px minmax(0, 1fr); gap: 12px; min-height: 104px; } .zk-msg > img { width: 56px; height: 56px; padding: 6px; border-radius: 99px; background: #E3EEF9; object-fit: contain; } .zk-msg b { font: 800 16px/1.3 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zk-msg em { margin-left: 8px; padding: 1px 10px; border-radius: 99px; background: #F2C86A; font: 800 13px/1.5 "Open Sans", sans-serif; color: #4A2E00; }
    .st .zk-msg p { margin: 4px 0 0; padding: 12px 17px; border: 2px solid #D6E3F0; border-radius: 5px 20px 20px; background: #fff; font: 700 18px/1.38 "Manrope", "Open Sans", sans-serif; color: #0F2A22; animation: zk-pops .35s cubic-bezier(.3, 1.6, .5, 1); transform-origin: 0 0; } @keyframes zk-pops { from { opacity: 0; transform: scale(.7); } } .st .zk-msg.is-singer p { border-color: #F2C86A; background: #FFF8E5; } .st .zk-msg.is-scam p { border-color: #F2B8A2; background: #FFF4F0; }
    .st .zk-out { margin: 10px 0 0 68px; font: 800 16px/1.4 "Manrope", "Open Sans", sans-serif; color: #016950; } .st .zk-out.is-lost { color: #A33414; } .st .zk-all { font-size: 20px; }
    .zk-have { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin: 16px 0 14px; } .zk-have > div { padding: 11px 16px; border-radius: 18px; background: #F1F6F4; } .zk-have > .is-in { background: #E8E6FB; } .zk-have dt { font: 700 15px/1.3 "Open Sans", sans-serif; color: #33443E; } .zk-have dd { display: flex; flex-wrap: wrap; align-items: baseline; gap: 0 10px; margin: 0; font: 800 26px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; font-variant-numeric: tabular-nums; } .zk-have small { font: 800 16px/1.2 "Manrope", "Open Sans", sans-serif; color: #016950; } .zk-have small.is-less { color: #A33414; }
    .zk-turn .zp-picks { margin: 0; }
    /* what is left */
    .zk-left { display: grid; grid-template-columns: 1fr auto 1fr; gap: 12px; align-items: center; margin: 4px 0 18px; } .zk-left > div { padding: 14px 18px; border-radius: 20px; background: #F1F6F4; } .zk-left i { font: 800 26px/1 "Manrope", sans-serif; font-style: normal; color: #44564F; } .zk-left dt { font: 700 15px/1.3 "Open Sans", sans-serif; color: #33443E; } .zk-left dd { margin: 0; font: 800 34px/1.15 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zk-left .is-less { background: #FBE9E4; } .zk-left .is-less dd { color: #A33414; } .zk-left .is-more { background: #DDF6EC; } .zk-left .is-more dd { color: #016950; }
    /* ten friends */
    .st .zk-ten { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 8px; margin: 0 0 14px; padding: 0; list-style: none; } .zk-ten li { display: grid; justify-items: center; gap: 1px; padding: 7px 2px 5px; border-radius: 16px; background: #DDF6EC; font: 800 16px/1.2 "Manrope", "Open Sans", sans-serif; color: #016950; } .zk-ten li.is-less { background: #FBE9E4; color: #A33414; } .zk-ten img { width: 38px; height: 38px; object-fit: contain; }
    /* a warning or a good sign */
    .zk-signs { display: grid; grid-template-columns: minmax(0, 1.75fr) minmax(0, 1fr); gap: 34px; align-items: center; } .st .zk-signs ul { display: grid; gap: 9px; margin: 0; padding: 0; list-style: none; } .zk-signs li { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 14px; align-items: center; min-height: 72px; padding: 9px 12px 9px 18px; border: 2px solid #DCE8E4; border-radius: 20px; background: #fff; transition: background .3s, border-color .3s; } .st .zk-signs li > p { margin: 0; font: 700 17px/1.32 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zk-signs li.is-told.is-bad { border-color: #F2C86A; background: #FFF8E5; } .zk-signs li.is-told.is-good { border-color: #9BDCC6; background: #EAF9F3; }
    .zk-pick { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; } .zk-pick button { display: flex; align-items: center; justify-content: center; gap: 7px; min-height: 50px; padding: 5px 8px; border: 2px solid #D9E4E0; border-radius: 16px; background: #F7FAF9; font: 800 15px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; cursor: pointer; transition: border-color .15s, transform .15s; } .zk-pick button:hover { border-color: #00A47D; transform: translateY(-2px); } .zk-pick img { width: 26px; height: 26px; object-fit: contain; flex: none; }
    .zk-why { display: flex; align-items: center; gap: 11px; font: 600 15.5px/1.32 "Open Sans", sans-serif; color: #33443E; } .zk-why b { display: block; font: 800 16px/1.25 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zk-why > i { display: grid; place-items: center; flex: none; width: 30px; height: 30px; border-radius: 99px; background: #00805F; color: #fff; font: 800 16px/1 "Manrope", sans-serif; font-style: normal; } .zk-why > i.is-no { background: #A33414; }
    .zk-told { display: grid; place-items: center; min-height: 260px; border-radius: 30px; background: linear-gradient(170deg, #DDF2FF, #E6F8EC 70%); } .zk-told > img { width: 132px; height: 132px; object-fit: contain; } .zk-told.is-ready { min-height: 0; background: none; } .st .zk .zg-real p, .st.zk .zg-real p { font-size: 17px; } .zk-told .st-btn { margin-top: 16px; }
    /* three times that it happened */
    .zk-times { text-align: center; } .st .zk-times .st-h { max-width: none; } .st .zk-times ul { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; margin: 18px 0 18px; padding: 0; list-style: none; } .zk-times li { position: relative; display: grid; grid-template-columns: auto 1fr; gap: 2px 14px; align-items: center; justify-items: start; align-content: start; padding: 18px 22px 16px; border-radius: 28px; background: linear-gradient(170deg, #E6F4FD, #F2FBF6); text-align: left; } .zk-times li > img { width: 64px; height: 64px; object-fit: contain; } .zk-times li > b { font: 800 34px/1.1 "Manrope", "Open Sans", sans-serif; color: #0F2A22; }
    .zk-times li > i { position: absolute; right: 22px; top: 20px; display: flex; align-items: flex-end; gap: 5px; height: 60px; } .zk-times u { width: 20px; height: 100%; border-radius: 6px 6px 2px 2px; background: var(--up); } .zk-times u + u { background: var(--fall); height: 20%; } .zk-times .is-web u + u { height: 22%; } .zk-times .is-coin u + u { height: 3px; border-radius: 2px; } .st .zk-times li > p { grid-column: 1 / 3; margin: 10px 0 6px; font-size: 17px; line-height: 1.42; color: #2B3B36; } .zk-times a { grid-column: 1 / 3; font-size: 13px; color: #44564F; text-decoration: underline; }
    .zk-coin { display: flex; align-items: center; justify-content: space-between; gap: 26px; padding: 14px 16px 14px 24px; border-radius: 24px; background: #FFF3D6; border: 2px solid #F2C86A; text-align: left; } .st .zk-coin p { margin: 0; font: 700 17px/1.4 "Manrope", "Open Sans", sans-serif; color: #2B2412; } .zk-coin a { font: 400 13px/1.4 "Open Sans", sans-serif; color: #7A4B00; white-space: nowrap; } .zk-coin .st-btn { flex: none; }
    .zk-idea { padding: 14px 20px; border-radius: 20px; background: #E8E6FB; } .zk-idea b { font: 800 19px/1.3 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .st .zk-idea p { margin: 4px 0 0; font-size: 17px; line-height: 1.42; }

    .zk .zv-hy-e { font-size: max(12px, .8em); } .st.is-hybrid .zk-msg p { font-size: 16px; } .is-hybrid .zk-have dt, .is-hybrid .zk-left dt { font-size: 14px; } .is-hybrid .zk-turn .zp-picks .st-choice { font-size: 14.5px; } .is-hybrid .zk-signs li { min-height: 66px; padding: 7px 10px 7px 15px; } .st.is-hybrid .zk-signs li > p { font-size: 15px; } .is-hybrid .zk-pick button { font-size: 13.5px; } .is-hybrid .zk-why { font-size: 14px; } .is-hybrid .zk-why b { font-size: 14.5px; } .st.is-hybrid .zg-real p, .st.is-hybrid .zk-times li > p, .st.is-hybrid .zk-coin p, .st.is-hybrid .zk-idea p { font-size: 15.5px; } .is-hybrid .zk-idea b { font-size: 17px; } .st.is-hybrid .zk-out { font-size: 15px; }
    @media (max-width: 1240px) and (min-width: 901px) { .zk-weeks, .zk-signs { gap: 24px; } .zk-turn .zp-picks .st-choice { flex-direction: column; gap: 4px; text-align: center; } }
    @media (max-width: 900px) {
        .zk-weeks, .zk-signs { grid-template-columns: minmax(0, 1fr); gap: 14px; } .zk-board { padding: 12px 16px 8px; border-radius: 22px; } .zk-price img { width: 52px; height: 52px; } .zk-price small { font-size: 14px; } .zk-price b { font-size: 32px; } .zk-chart { flex: none; height: 128px; min-height: 0; margin: 8px 4px 24px; } .zk-week { font-size: 14px; } .st .zk-turn .st-h { font-size: 22px; margin-bottom: 8px; } .zk-msg { grid-template-columns: 44px minmax(0, 1fr); gap: 9px; min-height: 84px; } .zk-msg > img { width: 44px; height: 44px; } .st .zk-msg p { padding: 9px 13px; font-size: 16px; } .st .zk-out { margin-left: 53px; font-size: 15px; } .zk-have { margin: 12px 0; } .zk-have > div { padding: 9px 13px; } .zk-have dt { font-size: 14px; } .zk-have dd { font-size: 21px; } .zk-left > div { padding: 10px 13px; } .zk-left dd { font-size: 26px; }
        .zk-signs li { grid-template-columns: minmax(0, 1fr); gap: 8px; padding: 11px 13px; } .zk-told:not(.is-ready) { display: none; } .st .zk-times ul { grid-template-columns: minmax(0, 1fr); gap: 10px; margin: 10px 0; } .zk-times li { padding: 12px 16px; border-radius: 22px; } .zk-times li > img { width: 46px; height: 46px; } .zk-times li > b { font-size: 26px; } .zk-times li > i { top: 14px; right: 16px; height: 42px; } .st .zk-times li > p { margin: 7px 0 4px; font-size: 16px; } .zk-coin { flex-direction: column; align-items: flex-start; gap: 12px; padding: 14px 16px; } .st .zk-coin p { font-size: 16px; }
    }
    @media (prefers-reduced-motion: reduce) { .st .zk-msg p { animation: none; } .zk-board { transition: none; } }
</style>
<script>
    window.zkBubble = function (cfg) {
        const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
        const fresh = () => ({ week: 1, cash: cfg.money, coins: 0, put: 0, bought: false, top: cfg.money, scam: null, fallen: false, at: 1, guess: null, signs: Object.fromEntries(Object.keys(cfg.signs).map((one) => [one, null])) });
        /** After which week it bursts: another one than the last time. */
        const some = ([first, last], not = 0) => { const weeks = []; for (let week = first; week <= last; week++) if (week !== not) weeks.push(week); return weeks[Math.floor(Math.random() * weeks.length)]; };
        const write = (style, value, decimals) => { const n = stMoney(style, value, decimals); return style.before ? 'Ƶ\u00A0' + n : n + '\u00A0Ƶ'; };
        let frame = null;

        return {
            ...zpDesk(cfg), ...fresh(), screen: 'start', burst: some(cfg.bursts.first),
            go(screen) {
                this.screen = screen;
                if (screen === 'end') zgPiece('end');
                this.settle();
            },
            again() { Object.assign(this, fresh(), { burst: some(cfg.bursts.again, this.burst) }); this.go('weeks'); },
            picture() { return { start: 'start', pop: 'pop', who: 'who', end: 'end' }[this.screen]; },

            /** A text with its values. An amount comes in two languages, for the English of a mixed class. */
            say(key, values = {}) { return Object.entries(values).reduce((text, [name, value]) => text.replaceAll('#en:' + name, value.en ?? value).replaceAll('#' + name, value.own ?? value), cfg.texts[key] ?? ''); },
            zeds(value) { const decimals = Number.isInteger(value) ? 0 : 2; return { own: write(cfg.styles.own, value, decimals), en: write(cfg.styles.en, value, decimals) }; },
            whole(value) { return this.zeds(Math.round(value)); },
            round(value) { return this.whole(value).own; },

            chat() { return cfg.chat[this.week - 1]; },
            price() { return this.fallen ? cfg.after : cfg.prices[this.week - 1]; },
            worth() { return this.coins * this.price(); },
            have() { return this.cash + this.worth(); },
            /** One decision, and a week goes by - or the bubble bursts. */
            turn(what) {
                if (what === 'buy') { this.coins += cfg.step / this.price(); this.put += cfg.step; this.cash -= cfg.step; this.bought = true; }
                if (what === 'sell') { this.cash += this.worth(); this.coins = this.put = 0; }
                if (this.week === this.burst) this.fallen = true; else this.week++;
                this.top = Math.max(this.top, this.have());
                this.draw();
                this.settle();
            },
            /** The stranger's 50 zeds come out of the account and, if it isn't enough, out of the coins. */
            answer(what) {
                this.scam = what;
                if (what === 'send') {
                    const cash = Math.min(this.cash, cfg.step), rest = (cfg.step - cash) / this.price();
                    this.cash -= cash;
                    this.put *= this.coins ? 1 - rest / this.coins : 0;
                    this.coins -= rest;
                }
                this.settle();
            },
            ended() { return this.coins ? (Math.round(this.top) > cfg.money ? 'in' : 'late') : this.bought ? 'out' : 'never'; },
            told() { return Object.values(this.signs).every(Boolean); },

            /** The line goes on to its new week. */
            draw() {
                const from = this.at, to = this.week + (this.fallen ? 1 : 0);
                cancelAnimationFrame(frame);
                if (calm) { this.at = to; return; }
                const began = performance.now(), step = (now) => { const part = Math.min(1, (now - began) / 650); this.at = from + (to - from) * part; if (part < 1) frame = requestAnimationFrame(step); };
                frame = requestAnimationFrame(step);
            },
            across(week) { return 3 + 93 * (week - 1) / (Math.max(5, this.at) - 1); },
            points() {
                const all = [...cfg.prices.slice(0, this.week), ...(this.fallen ? [cfg.after] : [])], whole = Math.floor(this.at), rest = this.at - whole;
                const line = all.slice(0, whole).map((price, i) => [i + 1, price]);
                if (rest > 0 && all[whole] !== undefined) line.push([this.at, all[whole - 1] + (all[whole] - all[whole - 1]) * rest]);
                const most = Math.max(2, ...line.map(([, price]) => price));
                return line.map(([week, price]) => ({ week, x: this.across(week), y: 97 - 91 * price / most }));
            },
            line(fall = false) { const all = this.points(), line = fall ? all.slice(this.week - 1) : all.slice(0, this.week); return line.length > 1 ? 'M' + line.map(({ x, y }) => `${x} ${y}`).join(' L') : ''; },
            area() { const all = this.points(); return all.length > 1 ? `M${all[0].x} 100 L` + all.map(({ x, y }) => `${x} ${y}`).join(' L') + ` L${all[all.length - 1].x} 100 Z` : ''; },
            spoken() { const box = document.createElement('div'), all = [...cfg.prices.slice(0, this.week), ...(this.fallen ? [cfg.after] : [])].map((price) => this.zeds(price)); box.innerHTML = this.say('chart', { all: { own: all.map((one) => one.own).join(' · '), en: all.map((one) => one.en).join(' · ') } }); return box.textContent; },
        };
    };
</script>
@endsection
