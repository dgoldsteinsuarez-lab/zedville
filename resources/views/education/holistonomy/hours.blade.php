@extends('layouts.profile')

@section('title', __('learning.names.game-hours'))
@section('no_page_back', '1')

{{-- What is your hour worth? (Student\HolistonomyController, App\Support\Hours): learning is the student's job, and
     Zedville pays for it. They count the hours of a week and see it drawn, divide a month's salary by a month's hours,
     tap things of the shops to see them in hours, compare their week with a full-time job and find out that the same
     time can give more: an experiment, the five approaches to learning, one change for this week and what to do with
     the time it leaves. Nothing they write is sent or kept. Getting to the card of the end is the activity. --}}
@section('content')
@include('partials.story')
@php
    $t = fn ($key, $with = []) => __('game_hours.' . $key, $with);
    $from = \App\Support\Hours::SOURCES;
@endphp
<div class="st zp zh{{ \App\Support\Hybrid::on() ? ' is-hybrid' : '' }}" x-data="zhHours(@js($game))">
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
                <p class="st-p">{{ $t('start_sub', ['salary' => \App\Support\Money::format($game['salary'])]) }}</p>
                <button type="button" class="st-btn" @click="go('week')">{{ $t('start_go') }}</button>
            </div>

            {{-- the hours of a week, and the week drawn with them --}}
            <template x-if="screen === 'week'"><div class="zh-two">
                <div>
                    <h2 class="st-h">{{ $t('week') }}</h2>
                    <p class="st-p">{{ $t('week_sub') }}</p>
                    @foreach ($game['kinds'] as $kind => [, $most])<label class="zh-kind is-{{ $kind }}">
                        <img src="{{ $game['icons'][$kind] }}" alt=""><span>{{ $t("kinds.$kind") }}@if ($kind === 'extra')<small>{{ $t('extra_eg') }}</small>@endif</span><b x-text="hours.{{ $kind }} + '\u00A0h'"></b>
                        <input type="range" min="0" max="{{ $most }}" x-model.number="hours.{{ $kind }}" :aria-valuetext="hours.{{ $kind }} + ' h'" :style="`--at: ${100 * hours.{{ $kind }} / {{ $most }}}%`" @input="few = false">
                    </label>@endforeach
                </div>
                <div class="zh-week">
                    <div aria-hidden="true" x-html="week()"></div>
                    <p class="zh-grid"><span>{{ $t('grid') }}</span><span><i class="is-sleep"></i>{{ $t('legend.sleep') }}</span><span><i class="is-free"></i>{{ $t('legend.free') }}</span></p>
                    <p class="zh-total" role="status" x-html="say('total', { n: total() })"></p>
                    <button type="button" class="st-btn" @click="counted()">{{ $t('go') }}</button>
                    <template x-if="few"><p class="zh-few" role="alert" x-html="say('few', { n: total() })"></p></template>
                </div>
            </div></template>

            {{-- a month's salary by a month's hours --}}
            <template x-if="screen === 'price'"><div class="zh-two">
                <div class="zh-month">
                    <p class="zh-chip"><img src="{{ $game['icons']['price'] }}" alt=""><span>{{ $t('a_month') }} = <span x-text="zgZeds(cfg.salary)"></span></span></p>
                    <div class="zh-weeks" aria-hidden="true">@for ($i = 0; $i < 5; $i++)<div><div x-html="week()"></div></div>@endfor</div>
                    <p class="zh-sum" :class="{ 'is-shown': sum === 'month' }"><span x-html="say('month_is', { week: total(), month: month() })"></span></p>
                </div>
                <div>
                    <h2 class="st-h">{{ $t('price') }}</h2>
                    <template x-if="sum !== 'month'"><p class="st-p">{{ $t('price_sub') }}</p></template>
                    <div class="zp-picks">@foreach (['week', 'month', 'turned'] as $sum)<button type="button" class="st-choice" :class="{ 'is-right': sum === 'month' && '{{ $sum }}' === 'month', 'is-picked': sum === '{{ $sum }}' }" :disabled="sum === 'month'" x-show="sum !== 'month' || '{{ $sum }}' === 'month'" @click="sum = '{{ $sum }}'; sum === 'month' && settle()">{{ $t("sums.$sum") }}</button>@endforeach</div>
                    <template x-if="sum"><p class="st-answer zh-why" role="status" x-html="say('sums_say.' + sum)"></p></template>
                    <template x-if="sum === 'month'"><div>
                        <p class="zh-worth"><span>{{ $t('worth') }}</span><b x-text="zgZeds(price())"></b></p>
                        <button type="button" class="st-btn" @click="go('things')">{{ $t('go') }}</button>
                    </div></template>
                </div>
            </div></template>

            {{-- what the shops sell, in hours --}}
            <template x-if="screen === 'things'"><div>
                <h2 class="st-h">{{ $t('things') }}</h2>
                <p class="st-p">{{ $t('things_sub') }}</p>
                <div class="zh-things"><template x-for="(one, i) in cfg.things" :key="i"><button type="button" class="zh-thing" :class="{ 'is-on': thing === i, 'is-seen': seen.includes(i) }" :aria-pressed="thing === i" @click="look(i)">
                    <template x-if="one.image"><img :src="one.image" alt=""></template><b x-html="one.name"></b><em x-text="seen.includes(i) ? time(one.price / price()) : zgZeds(one.price)"></em>
                </button></template></div>
                <div class="zh-takes" role="status"><template x-if="thing !== null"><div>
                    <p class="zh-long" x-html="say('takes', { price: zgZeds(cfg.things[thing].price), hour: zgZeds(price()), time: '<b>' + time(cfg.things[thing].price / price()) + '</b>' })"></p>
                    <p class="zh-clocks" aria-hidden="true" :style="`--d: ${clocks().length > 60 ? 14 : clocks().length > 32 ? 20 : 26}px`"><template x-for="(part, i) in clocks()" :key="i"><i :style="`--part: ${part}%`"></i></template></p>
                    <p class="zh-ask">{{ $t('things_end') }}</p>
                    <button type="button" class="st-btn" @click="go('forty')">{{ $t('go') }}</button>
                </div></template></div>
            </div></template>

            {{-- the week beside a full-time job and beside those who are 15 --}}
            <template x-if="screen === 'forty'"><div class="zh-two">
                <div>
                    <h2 class="st-h" x-html="say('forty.' + than())"></h2>
                    <dl class="zp-bars zh-bars">
                        <div><dt>{{ $t('bars.you') }}</dt><dd><i class="zh-stack" :style="`width: ${share(total())}%`"><template x-for="kind in Object.keys(hours)" :key="kind"><span :class="'is-' + kind" :style="`flex: ${hours[kind]}`"></span></template></i><b x-text="total() + '\u00A0h'"></b></dd></div>
                        @foreach (['job', 'teens'] as $one)<div class="is-both"><dt>{{ $t("bars.$one") }}</dt><dd><i :style="`width: ${share({{ $game['week'][$one] }})}%`"></i><b>{{ $game['week'][$one] }}&nbsp;h</b></dd></div>@endforeach
                    </dl>
                    <p class="zh-grid">@foreach (array_keys($game['kinds']) as $kind)<span x-show="hours.{{ $kind }}"><i class="is-{{ $kind }}"></i>{{ $t("kinds.$kind") }}</span>@endforeach</p>
                </div>
                <div>
                    <div class="zg-real"><b>{{ $t('real') }}</b>
                        <p x-html="say('job_note')"></p><p x-html="say('finland')"></p>
                        @foreach (['job', 'teens'] as $one)<a href="{{ $from[$one][1] }}" target="_blank" rel="noopener">{{ __('learning.source') }}: {{ $from[$one][0] }}</a>@endforeach
                    </div>
                    <button type="button" class="st-btn" @click="go('same')">{{ $t('go') }}</button>
                </div>
            </div></template>

            {{-- the same time, two ways of studying --}}
            <template x-if="screen === 'same'"><div :class="who && 'is-told'">
                <h2 class="st-h zp-big">{{ $t('same') }}</h2>
                <p class="st-p">{{ $t('same_sub') }}</p>
                <template x-if="!who"><p class="zp-asks">{{ $t('same_q') }}</p></template>
                <div class="zp-picks zp-picks--row">@foreach (['mei', 'ben', 'both'] as $one)<button type="button" class="st-choice" :class="{ 'is-right': who && '{{ $one }}' === 'ben', 'is-picked': who === '{{ $one }}' }" :disabled="who !== null" @click="who = '{{ $one }}'; settle()"><img src="{{ $game['icons'][$one] }}" alt=""><span>{{ $t("who.$one") }}</span></button>@endforeach</div>
                <template x-if="who"><div role="status">
                    <div class="zh-recall">@foreach ($game['remember'] as $when => $both)<div><b>{{ $t("after.$when") }}</b>@foreach ($both as $one => $part)<p class="is-{{ $one }}"><span>{{ $t("who.$one") }}</span><i style="--part: {{ $part }}%"></i><em>{{ \App\Support\Money::percent($part / 100) }}</em></p>@endforeach</div>@endforeach</div>
                    <p class="st-answer">{{ $t('same_says') }}</p>
                    <p class="zh-go"><button type="button" class="st-btn" @click="go('habits')">{{ $t('go') }}</button><a href="{{ $from['remember'][1] }}" target="_blank" rel="noopener">{{ __('learning.source') }}: {{ $from['remember'][0] }}</a></p>
                </div></template>
            </div></template>

            {{-- the five approaches to learning, with two habits of each --}}
            <template x-if="screen === 'habits'"><div>
                <h2 class="st-h">{{ $t('habits') }}</h2>
                <p class="st-p">{{ $t('habits_sub') }}</p>
                <div class="zh-skills">@foreach ($game['skills'] as $skill)<section>
                    <h3><img src="{{ $game['icons'][$skill] }}" alt="">{{ $t("skills.$skill") }}</h3>
                    @foreach ([0, 1] as $i)<button type="button" :class="{ 'is-on': does.includes('{{ $skill }}.{{ $i }}') }" :aria-pressed="does.includes('{{ $skill }}.{{ $i }}')" @click="toggle('{{ $skill }}.{{ $i }}')">{{ $t("do.$skill.$i") }}</button>@endforeach
                </section>@endforeach</div>
                <p class="zh-go"><button type="button" class="st-btn" @click="go('step')">{{ $t('go') }}</button><span>{{ $t('approaches') }}</span></p>
            </div></template>

            {{-- the weakest of the five, and one change for this week --}}
            <template x-if="screen === 'step'"><div class="zh-two">
                <dl class="zh-five">@foreach ($game['skills'] as $skill)<div :class="{ 'is-weak': weak() === '{{ $skill }}' && changes().length }"><dt><img src="{{ $game['icons'][$skill] }}" alt="">{{ $t("skills.$skill") }}</dt><dd><span class="sr-only" x-text="has('{{ $skill }}') + ' / 2'"></span><i :class="{ 'is-on': has('{{ $skill }}') > 0 }"></i><i :class="{ 'is-on': has('{{ $skill }}') > 1 }"></i></dd></div>@endforeach</dl>
                <div>
                    <template x-if="changes().length"><div>
                        <h2 class="st-h" x-html="say('weak', { skill: say('skills.' + weak()) })"></h2>
                        <p class="st-p">{{ $t('weak_sub') }}</p>
                        <div class="zp-picks"><template x-for="one in changes()" :key="one"><button type="button" class="st-choice" :class="{ 'is-right': change === one }" :aria-pressed="change === one" @click="change = one"><img :src="cfg.icons[one.split('.')[0]]" alt=""><span x-html="say('do.' + one)"></span></button></template></div>
                    </div></template>
                    <template x-if="!changes().length"><h2 class="st-h">{{ $t('all_done') }}</h2></template>
                    <button type="button" class="st-btn zh-next" x-show="change || !changes().length" @click="go(hours.study ? 'free' : 'card')">{{ $t('go') }}</button>
                </div>
            </div></template>

            {{-- what the change can give back --}}
            <template x-if="screen === 'free'"><div>
                <h2 class="st-h zp-big">{{ $t('free') }}</h2>
                <p class="st-p" x-html="say(like() ? 'free_have' : 'free_sub', { study: time(hours.study), less: time(hours.study * ratio), more: time(hours.study / ratio) })"></p>
                <p class="zp-asks" x-html="say('free_left', { n: '<b class=zh-gain>' + time(free()) + '</b>' })"></p>
                <div class="zp-picks zp-picks--two">@foreach (['sleep', 'sport', 'new', 'friends'] as $one)<button type="button" class="st-choice" @click="gift = '{{ $one }}'; go('card')"><img src="{{ $game['icons'][$one] }}" alt=""><span>{{ $t("for.$one") }}</span></button>@endforeach</div>
            </div></template>

            <template x-if="screen === 'card'"><div class="zh-two">
                <div class="zh-card">
                    <h2 class="st-h">{{ $t('card') }}</h2>
                    <div aria-hidden="true" x-html="week()"></div>
                    <dl>
                        <div><dt>{{ $t('rows.hours') }}</dt><dd x-text="total() + '\u00A0h'"></dd></div>
                        <div><dt>{{ $t('rows.price') }}</dt><dd x-text="zgZeds(price())"></dd></div>
                        <template x-if="change"><div class="is-text"><dt>{{ $t('rows.change') }}</dt><dd><img :src="cfg.icons.change" alt=""><span x-html="say('do.' + change)"></span></dd></div></template>
                        <template x-if="gift"><div class="is-text"><dt>{{ $t('rows.free') }}</dt><dd><img :src="cfg.icons[gift]" alt=""><span><span x-html="say('for.' + gift)"></span> · <span x-text="time(free())"></span></span></dd></div></template>
                    </dl>
                </div>
                <div>
                    <h2 class="st-h">{{ $t('ideas.' . $game['idea']) }}</h2>
                    <p class="st-p">{{ $t('ideas_say.' . $game['idea']) }}</p>
                    <div class="zg-real"><b>{{ $t('real') }}</b><p x-html="say('year')"></p><p><strong x-html="say('yours', { price: zgZeds(price()), then: zgZeds(price() * (1 + cfg.year)) })"></strong></p><a href="{{ $from['year'][1] }}" target="_blank" rel="noopener">{{ __('learning.source') }}: {{ $from['year'][0] }}</a></div>
                    <div class="zg-buttons">
                        <button type="button" class="st-btn" @click="again()">{{ $t('again') }}</button>
                        <a class="st-btn st-btn--soft" href="{{ route('holistonomy.index') }}">{{ __('learning.back') }}</a>
                    </div>
                </div>
            </div></template>
        </div>
    </div></section>
</div>
<style>
    /* what the hours go to: colours that are told apart with any sight (also in the drawing's small squares) */
    .zh { --lessons: #2C5FC4; --study: #00936F; --extra: #FFB238; --work: #E07BA8; --sleep: #C3CEDC; --free: #E6EFEB; }
    .zh .is-lessons { --c: var(--lessons); } .zh .is-study { --c: var(--study); } .zh .is-extra { --c: var(--extra); } .zh .is-work { --c: var(--work); } .zh .is-sleep { --c: var(--sleep); } .zh .is-free { --c: var(--free); }
    .zh .zp-desk.is-wide { grid-template-columns: minmax(0, 1fr); } .st.zh .is-things .st-p, .st.zh .is-habits .st-p { max-width: none; } .zh-two { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.12fr); gap: 48px; align-items: center; } .zh .is-step .zh-two { grid-template-columns: minmax(0, .8fr) minmax(0, 1fr); }
    .zh svg { display: block; width: 100%; height: auto; } .zh rect { fill: var(--c); transition: fill .25s; }
    .st .zh-kind { display: grid; grid-template-columns: 40px minmax(0, 1fr) auto; gap: 1px 12px; align-items: center; margin: 0 0 13px; cursor: pointer; } .zh-kind img { width: 38px; height: 38px; object-fit: contain; grid-row: span 2; } .zh-kind > span { font: 800 17px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zh-kind small { margin-left: 8px; font: 400 14px/1.2 "Open Sans", sans-serif; color: #44564F; } .zh-kind > b { font: 800 20px/1.1 "Manrope", "Open Sans", sans-serif; color: #0F2A22; }
    .zh-kind input { grid-column: 2 / 4; -webkit-appearance: none; appearance: none; width: 100%; height: 12px; margin: 9px 0; border-radius: 99px; background: linear-gradient(90deg, var(--c) var(--at), #DCE7E3 var(--at)); cursor: pointer; } .zh-kind input::-webkit-slider-thumb { -webkit-appearance: none; width: 30px; height: 30px; border-radius: 99px; border: 4px solid #fff; background: var(--c); box-shadow: 0 4px 12px rgba(15, 42, 34, .4); } .zh-kind input::-moz-range-thumb { width: 24px; height: 24px; border-radius: 99px; border: 4px solid #fff; background: var(--c); box-shadow: 0 4px 12px rgba(15, 42, 34, .4); } .zh-kind input:focus-visible { outline: 3px solid #0F2A22; outline-offset: 6px; }
    .zh-week { padding: 24px 26px; border-radius: 28px; background: #F4F9F7; } .st .zh-grid { display: flex; flex-wrap: wrap; gap: 4px 18px; margin: 12px 0 0; font-size: 14.5px; line-height: 1.35; color: #33443E; } .zh-grid > span { display: inline-flex; align-items: center; gap: 7px; } .zh-week .zh-grid > span:first-child { flex: 1 1 100%; } .zh-grid i { width: 15px; height: 15px; flex: none; border-radius: 4px; background: var(--c); } .zh-grid .is-free { box-shadow: inset 0 0 0 1px #B9CCC5; }
    .st .zh-total { margin: 16px 0 14px; font: 800 30px/1.15 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .st .zh-few { margin: 12px 0 0; padding: 9px 14px; border-radius: 14px; background: #FFF1C9; font: 700 16px/1.35 "Manrope", "Open Sans", sans-serif; color: #5C3B00; }
    .st .zh-chip { display: inline-flex; align-items: center; gap: 10px; margin: 0 0 16px; padding: 9px 20px 9px 12px; border-radius: 99px; background: #0F2A22; color: #fff; font: 800 20px/1.2 "Manrope", "Open Sans", sans-serif; } .zh-chip img { width: 30px; height: 30px; }
    .zh-month { padding: 26px; border-radius: 28px; background: #F4F9F7; } .zh-weeks { display: grid; grid-template-columns: 1fr 1fr; gap: 14px 20px; } .zh-weeks > div:last-child { aspect-ratio: 24 / 2.33; overflow: hidden; } .st .zh-sum { margin: 14px 0 0; font: 700 17px/1.4 "Manrope", "Open Sans", sans-serif; color: #0F2A22; opacity: 0; transition: opacity .5s; } .st .zh-sum.is-shown { opacity: 1; }
    .st .zp-side .zh-why { margin-top: 12px; } .st .zh-worth { display: flex; flex-wrap: wrap; align-items: baseline; gap: 2px 14px; margin: 4px 0 18px; } .zh-worth > span { font: 700 18px/1.3 "Manrope", "Open Sans", sans-serif; color: #33443E; } .zh-worth b { font: 800 46px/1.1 "Manrope", "Open Sans", sans-serif; letter-spacing: -.02em; color: #016950; }
    .zh-things { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 14px; } .zh-thing { display: flex; flex-direction: column; align-items: center; gap: 7px; padding: 12px 10px 14px; border: 3px solid #DCE8E4; border-radius: 24px; background: #fff; text-align: center; cursor: pointer; transition: transform .16s, border-color .16s; } .zh-thing:hover, .zh-thing:focus-visible { transform: translateY(-4px); border-color: #00A47D; } .zh-thing.is-on { border-color: #00A47D; background: #F1FBF7; } .zh-thing img { width: 100%; height: 96px; object-fit: contain; mix-blend-mode: multiply; } .zh-thing b { font: 700 16px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zh-thing em { margin-top: auto; padding: 4px 13px; border-radius: 99px; background: #E9F1EE; font: 800 16px/1.3 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zh-thing.is-seen em { background: #0F2A22; color: #fff; }
    .zh-takes { min-height: 196px; padding-top: 16px; } .st .zh-long { margin: 0 0 9px; font: 700 22px/1.3 "Manrope", "Open Sans", sans-serif; color: #33443E; } .zh-long b { font-weight: 800; font-size: 28px; color: #016950; } .st .zh-clocks { display: flex; flex-wrap: wrap; gap: 5px; margin: 0 0 11px; } .zh-clocks i { width: var(--d); height: var(--d); border-radius: 99px; background: conic-gradient(#00A47D var(--part), #DCE7E3 0); animation: zg-news .4s both; } .st .zh-ask { margin: 0 0 12px; font: 800 18px/1.35 "Manrope", "Open Sans", sans-serif; color: #0F2A22; }
    .zh-bars { gap: 14px; margin-bottom: 14px; } .zh-bars .zh-stack { display: flex; overflow: hidden; background: none; } .zh-stack span { background: var(--c); } .zh-bars i { height: 34px; } .zh .zg-real { margin-bottom: 18px; } .st .zh .zg-real p, .st.zh .zg-real p { margin: 6px 0 8px; font-size: 17px; }
    .zh-recall { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin: 0 0 14px; } .zh-recall b { font: 800 15px/1.3 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .st .zh-recall p { display: grid; grid-template-columns: 34px minmax(0, 1fr) auto; gap: 8px; align-items: center; margin: 6px 0 0; font: 700 15px/1.2 "Manrope", "Open Sans", sans-serif; color: #33443E; } .zh-recall i { height: 22px; border-radius: 7px; background: linear-gradient(90deg, var(--c) var(--part), #E6EFEB 0); } .zh-recall em { font: 800 17px/1 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zh-recall .is-mei { --c: #E8705A; } .zh-recall .is-ben { --c: #00936F; }
    .st .zh-go { display: flex; flex-wrap: wrap; align-items: center; gap: 8px 18px; margin: 0; } .zh-go a { font-size: 13px; color: #44564F; text-decoration: underline; } .zh-go > span { font-size: 16px; color: #33443E; }
    .zh-skills { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 14px; margin: 0 0 20px; } .zh-skills section { display: flex; flex-direction: column; gap: 9px; padding: 14px 12px; border-radius: 24px; background: linear-gradient(170deg, #E6F4FD, #F0FAF5); } .st .zh-skills h3 { display: flex; flex-direction: column; align-items: center; justify-content: flex-start; gap: 6px; min-height: 92px; margin: 0; font: 800 17px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; text-align: center; text-transform: none; } .zh-skills img { width: 46px; height: 46px; object-fit: contain; }
    .zh-skills button { position: relative; flex: 1; min-height: 78px; padding: 10px 12px; border: 2px solid #CFE0DA; border-radius: 16px; background: #fff; font: 700 15.5px/1.3 "Manrope", "Open Sans", sans-serif; color: #0F2A22; text-align: left; cursor: pointer; transition: .15s; } .zh-skills button:hover { border-color: #00A47D; } .zh-skills button.is-on { padding-right: 34px; border-color: #00A47D; background: #DDF6EC; } .zh-skills button.is-on::after { content: "✓"; position: absolute; right: 9px; top: 9px; display: grid; place-items: center; width: 22px; height: 22px; border-radius: 99px; background: #00A47D; color: #fff; font: 800 13px/1 "Manrope", sans-serif; }
    .zh-five { display: grid; gap: 9px; margin: 0; } .zh-five > div { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 9px 18px 9px 12px; border: 2px solid transparent; border-radius: 18px; background: #F4F9F7; } .zh-five .is-weak { border-color: #F2C86A; background: #FFF7E2; } .zh-five dt { display: flex; align-items: center; gap: 11px; font: 800 17px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zh-five img { width: 36px; height: 36px; object-fit: contain; } .zh-five dd { display: flex; gap: 6px; margin: 0; } .zh-five i { width: 34px; height: 15px; border-radius: 99px; background: #D5E1DC; } .zh-five i.is-on { background: #00A47D; } .zh-next { margin-top: 16px; }
    .zh .zh-gain { font-size: 24px; color: #016950; white-space: nowrap; } .zh .is-free .zp-asks { margin: 0 0 14px; font-size: 19px; }
    .zh-card { padding: 24px 26px; border-radius: 30px; background: linear-gradient(170deg, #DDF2FF, #E6F8EC 70%); } .zh-card dl { display: grid; grid-template-columns: 1fr 1fr; gap: 14px 18px; margin: 18px 0 0; } .zh-card .is-text { grid-column: span 2; } .zh-card dt { font: 700 14px/1.3 "Open Sans", sans-serif; color: #33443E; } .zh-card dd { display: flex; align-items: center; gap: 9px; margin: 0; font: 800 26px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zh-card .is-text dd { font-size: 18px; } .zh-card dd img { width: 30px; height: 30px; object-fit: contain; }
    .is-hybrid .zh-kind > span, .is-hybrid .zh-five dt { font-size: 15.5px; } .is-hybrid .is-told .st-p { display: none; } .is-hybrid .zh-thing img { height: 74px; } .is-hybrid .zh-takes { padding-top: 11px; } .is-hybrid .zh-skills button { font-size: 14px; } .st.is-hybrid .zh-total { font-size: 24px; } .st.is-hybrid .zh-ask { font-size: 16px; } .is-hybrid .zh-thing b { font-size: 14px; }
    @media (max-width: 900px) {
        .zh-two, .zh .is-step .zh-two { grid-template-columns: minmax(0, 1fr); gap: 16px; } .zh-week, .zh-month { padding: 14px; border-radius: 20px; } .st .zh-kind { margin-bottom: 7px; } .zh-kind img { width: 32px; height: 32px; } .zh-kind > span { font-size: 16px; } .zh-kind small { font-size: 13px; } .st .zh-total { margin: 10px 0; font-size: 24px; }
        .st .zh-chip { margin-bottom: 11px; font-size: 17px; } .zh-weeks { gap: 9px 14px; } .st .zh-sum { margin-top: 9px; font-size: 15px; } .zh-worth b { font-size: 34px; }
        .zh-things { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 8px; } .zh-thing { padding: 8px 6px 10px; border-radius: 18px; } .zh-thing img { height: 62px; } .zh-thing b { font-size: 14px; } .zh-thing em { padding: 3px 9px; font-size: 14px; } .st .zh-long { font-size: 17px; } .zh-long b { font-size: 21px; } .st .zh-ask { font-size: 16px; }
        .zh-skills { grid-template-columns: minmax(0, 1fr); gap: 9px; margin-bottom: 14px; } .zh-skills section { display: grid; grid-template-columns: 1fr 1fr; gap: 7px; padding: 9px; border-radius: 18px; } .st .zh-skills h3 { grid-column: span 2; flex-direction: row; justify-content: flex-start; min-height: 0; font-size: 16px; text-align: left; } .zh-skills img { width: 28px; height: 28px; } .zh-skills button { min-height: 50px; padding: 7px 10px; font-size: 14px; }
        .zh-five { gap: 5px; } .zh-five > div { padding: 5px 12px 5px 9px; } .zh-five img { width: 26px; height: 26px; } .zh-five dt { font-size: 15px; } .zh-recall { gap: 12px; } .zh-card { padding: 16px; border-radius: 22px; } .zh-card dd { font-size: 21px; } .zh-card .is-text dd { font-size: 16px; }
    }
    @media (prefers-reduced-motion: reduce) { .zh rect, .st .zh-sum { transition: none; } .zh-clocks i { animation: none; } }
</style>
<script>
    window.zhHours = function (cfg) {
        const kinds = Object.keys(cfg.kinds), days = [0, 1, 2, 3, 4, 5, 6], awake = 24 - cfg.sleep;
        /** Which approach goes first when two are as weak: managing oneself and research. */
        const order = ['self', 'research', 'thinking', 'communication', 'social'], tested = 'thinking.0';
        const fresh = () => ({ few: false, sum: null, thing: null, seen: [], who: null, does: [], change: null, gift: null });

        return {
            ...zpDesk(cfg), ...fresh(), screen: 'start', hours: Object.fromEntries(kinds.map((kind) => [kind, 0])),
            /** Mei's words by Ben's, a week later: what studying like Ben takes to know as much as Mei. */
            ratio: cfg.remember.later.mei / cfg.remember.later.ben,
            go(screen) { this.screen = screen; if (screen === 'card') zgPiece('end'); this.settle(); },
            again() { Object.assign(this, fresh()); this.go('week'); },
            picture() { return { start: 'start', same: 'two', free: 'free' }[this.screen]; },

            total() { return kinds.reduce((all, kind) => all + this.hours[kind], 0); },
            counted() { this.few = this.total() < 10; if (!this.few) this.go('price'); },
            month() { return Math.round(this.total() * cfg.weeks); },
            price() { return Math.round(100 * cfg.salary / this.month()) / 100; },
            than() { return this.total() > cfg.week.job ? 'more' : this.total() < cfg.week.job ? 'less' : 'same'; },
            share(hours) { return 80 * hours / Math.max(this.total(), cfg.week.teens); },
            /** Hours as one says them: 2 h 18 min. */
            time(hours) { const all = Math.round(hours * 60), h = Math.floor(all / 60), m = all % 60; return [h && h + '\u00A0h', (m || !h) && m + '\u00A0min'].filter(Boolean).join(' '); },
            look(i) { this.thing = i; if (!this.seen.includes(i)) this.seen.push(i); },
            /** A clock for each hour, and the part of the last one. */
            clocks() { const hours = cfg.things[this.thing].price / this.price(); return Array.from({ length: Math.ceil(hours) }, (_, i) => Math.round(100 * Math.min(1, hours - i))); },

            /** The week drawn: a row for each day, a square for each hour. What goes on five days fills five while they have room. */
            week() {
                const left = days.map(() => awake), put = kinds.map(() => days.map(() => 0));
                kinds.forEach((kind, k) => {
                    for (let hour = 0; hour < this.hours[kind]; hour++) {
                        const open = days.filter((day) => left[day]), usual = open.filter((day) => day < cfg.kinds[kind][2]);
                        const day = (usual.length ? usual : open).reduce((best, one) => (put[k][one] - put[k][best] || left[best] - left[one]) < 0 ? one : best);
                        put[k][day]++; left[day]--;
                    }
                });
                const row = (day) => [...Array(cfg.sleep).fill('sleep'), ...kinds.flatMap((kind, k) => Array(put[k][day]).fill(kind)), ...Array(left[day]).fill('free')];
                return `<svg viewBox="0 0 24 7">${days.map((day) => row(day).map((kind, hour) => `<rect class="is-${kind}" x="${hour + .07}" y="${day + .07}" width=".86" height=".86" rx=".2"/>`).join('')).join('')}</svg>`;
            },

            toggle(one) { this.does = this.does.includes(one) ? this.does.filter((other) => other !== one) : [...this.does, one]; },
            has(skill) { return [0, 1].filter((i) => this.does.includes(`${skill}.${i}`)).length; },
            weak() { return this.weakest()[0]; },
            weakest() { return [...order].sort((a, b) => this.has(a) - this.has(b)); },
            /** Three changes to choose from: the weakest approach's first and, always, testing oneself, the one that was measured. */
            changes() {
                const open = this.weakest().flatMap((skill) => [`${skill}.0`, `${skill}.1`]).filter((one) => !this.does.includes(one)), three = open.slice(0, 3);
                if (open.includes(tested) && !three.includes(tested)) three[2] = tested;
                return three;
            },
            like() { return this.does.includes(tested); },
            free() { return this.like() ? this.hours.study / this.ratio - this.hours.study : this.hours.study * (1 - this.ratio); },
        };
    };
</script>
@endsection
