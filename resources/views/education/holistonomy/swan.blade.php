@extends('layouts.profile')

@section('title', __('learning.names.game-swan'))
@section('no_page_back', '1')

{{-- Did you see it coming? (Student\HolistonomyController, App\Support\Swan): the black swan. First one is a turkey; then come five
     days without banks, one small decision a day, with the student's own account in a phone that is only a copy; then the same days
     in the whole country, the name of it and what helps. From the Intermediate, the white swan and the grey rhino with real cases.
     Nothing they choose or write is sent or kept, and nothing here touches their account. Getting to the summary is the activity;
     playing again is the week once more, with the accounts blocked for another reason. --}}
@section('content')
@include('partials.story')
@php
    use App\Support\Swan;
    $x = fn ($key) => new \Illuminate\Support\HtmlString($game['texts'][$key]);
    $icon = fn ($key) => $game['icons'][$key];
    $source = fn ($key) => new \Illuminate\Support\HtmlString('<span class="zsw-from">' . e(__('learning.source')) . colon() . ' ' . collect(Swan::SOURCES[$key])
        ->map(fn ($one) => '<a href="' . e($one[1]) . '" target="_blank" rel="noopener">' . e($one[0]) . '</a>')->implode(' · ') . '</span>');
@endphp
<div class="st zp zsw{{ \App\Support\Hybrid::on() ? ' is-hybrid' : '' }}" x-data="zswSwan(@js($game))">
    @include('education.holistonomy._shell')
    @include('education.holistonomy._desk')
    <section class="st-part">
        <ol class="zsw-steps" x-show="screen !== 'start'" x-cloak>@foreach (array_keys($game['steps']) as $i => $step)<li x-show="!replay || ['week', 'end'].includes('{{ $step }}')" :class="{ 'is-now': step() === {{ $i }}, 'is-past': step() > {{ $i }} }" :aria-current="step() === {{ $i }} ? 'step' : null"><i aria-hidden="true" x-text="step() > {{ $i }} ? '✓' : replay ? {{ $step === 'end' ? 2 : 1 }} : {{ $i + 1 }}"></i><span>{{ $x("steps.$step") }}</span></li>@endforeach</ol>

        <div class="zp-desk" :class="['is-' + screen, !picture() && !scene() && 'is-wide']">
        <div class="zsw-left" x-show="picture() || scene()">
        <figure class="zp-pic" x-show="picture()">
            <img src="{{ $game['pictures']['start']['src'] }}" alt="{{ $game['pictures']['start']['alt'] }}" width="1280" height="720" x-show="picture() === 'start'">
            <template x-for="one in [picture()].filter(name => name && name !== 'start')" :key="one"><img :src="cfg.pictures[one].src" :alt="cfg.pictures[one].alt" width="1280" height="720"></template>
            @if ($game['animals'])<template x-if="cfg.cases[screen]"><figcaption x-html="say('case_n', { n: Object.keys(cfg.cases).indexOf(screen) + 1, all: Object.keys(cfg.cases).length })"></figcaption></template>@endif
        </figure>

        {{-- the student's phone, with a copy of their account; the dominoes of the country; and the newspaper of Saturday --}}
        <template x-if="scene() === 'phone'"><div class="zsw-scene"><div class="zsw-phone" :class="{ 'is-shut': shut() }">
            <p class="zsw-clock" aria-hidden="true"><b>08:00</b><span><i></i><i></i><i></i></span></p>
            <template x-if="screen !== 'tue'"><div>
                <p class="zsw-bank"><img src="{{ $icon('bank') }}" alt=""><b>Universal Bank</b></p>
                <div class="zsw-account">
                    <span>{{ __('bank_ui.current') }}</span>
                    <b x-text="screen === 'block' && !opened ? '•••••' : zgZeds(shown)"></b>
                    <template x-if="screen === 'fri' || opened"><em><img :src="cfg.icons[shut() ? 'shut' : 'back']" alt=""><span x-html="cfg.texts[shut() ? 'bank.shut' : 'bank.back']"></span></em></template>
                </div>
                <template x-if="!moved()"><p class="zsw-keys"><span>{{ $x('bank.pay') }}</span><span>{{ $x('bank.take') }}</span></p></template>
                <template x-if="moved()"><div class="zsw-moves"><b>{{ $x('bank.seen') }}</b><p><img src="{{ $icon('asks') }}" alt=""><span x-text="zgZeds(-(pin() ? cfg.stolen : cfg.charge))"></span></p></div></template>
            </div></template>
            <template x-if="screen === 'tue'"><div class="zsw-sms"><p>+99 555 0142</p><div>{{ $x('week.tue.sms') }}</div></div></template>
        </div></div></template>
        <template x-if="scene() === 'country'"><div class="zsw-scene zsw-table">
            <ol>@foreach (array_keys(Swan::FALLS) as $i => $fall)<template x-if="down > {{ $i }}"><li><i>{{ $i + 1 }}</i><span>{{ $x("falls.$fall") }}</span></li></template>@endforeach</ol>
            <div class="zsw-row" aria-hidden="true">@foreach (array_values(Swan::FALLS) as $i => $one)<span :class="{ 'is-next': down === {{ $i }}, 'is-lean': down === {{ $i + 1 }}, 'is-down': down > {{ $i + 1 }} }"><img src="{{ Swan::icon($one) }}" alt="" x-show="down > {{ $i }}"><b x-show="down <= {{ $i }}">?</b><i>{{ $i + 1 }}</i></span>@endforeach</div>
        </div></template>
        <template x-if="scene() === 'paper'"><div class="zsw-scene"><div class="zsw-paper">
            <p class="zsw-mast"><b>{{ __('kiosk.papers.daily') }}</b><span>{{ $x('paper_day') }}</span></p>
            <h3>{{ $x('paper') }}</h3>
            <p class="zsw-under">{{ $x('paper_sub') }}</p>
            <div class="zsw-lines" aria-hidden="true"><span></span><span></span><span></span></div>
        </div></div></template>
        <p class="zsw-only" x-show="week()" x-cloak><img src="{{ $icon('shut') }}" alt=""><span>{{ $x('only') }}</span></p>
        <template x-if="screen === 'swan'"><p class="zsw-book">{{ $x('swan_book') }} {{ $source('swan') }}</p></template>
        @if ($game['animals'])@foreach (array_keys(Swan::CASES) as $case)<template x-if="screen === '{{ $case }}' && (guesses.{{ $case }} ?? []).length > 1"><p class="zsw-book">{{ $source($case) }}</p></template>@endforeach @endif
        </div>

        <div class="zp-side" x-ref="side" tabindex="-1">
            {{-- 1. a thousand days: whoever is fed doesn't know why --}}
            <div x-show="screen === 'start'">
                <h2 class="st-h zp-big">{{ $x('start') }}</h2>
                <p class="st-p">{{ $x('start_sub') }}</p>
                <p class="zp-asks">{{ $x('start_ask') }}</p>
                <div class="zp-picks">@foreach (array_keys(Swan::START) as $one)<button type="button" class="st-choice" @click="first = '{{ $one }}'; go()"><img src="{{ $icon($one) }}" alt=""><span>{{ $x("start_opts.$one") }}</span></button>@endforeach</div>
            </div>
            <template x-if="screen === 'turkey'"><div>
                <h2 class="st-h zp-big">{{ $x('turkey') }}</h2>
                <p class="st-p" x-html="cfg.texts['turkey_say.' + first]"></p>
                <p class="st-answer">{{ $x('turkey_why') }}</p>
                <p class="st-p">{{ $x('turkey_who') }}</p>
                <button type="button" class="st-btn" @click="go()">{{ $x('go') }}</button>
            </div></template>

            {{-- 2. what they think may go wrong with their money: it will be compared with what does --}}
            <template x-if="screen === 'list'"><div>
                <h2 class="st-h">{{ $x('list') }}</h2>
                <p class="st-p">{{ $x('list_sub') }}</p>
                <div class="zsw-six">@foreach (array_keys(Swan::RISKS) as $one)<button type="button" class="st-choice" :class="{ 'is-right': list.includes('{{ $one }}'), 'is-off': !list.includes('{{ $one }}') && list.length === cfg.choose }" :aria-pressed="list.includes('{{ $one }}')" :disabled="!list.includes('{{ $one }}') && list.length === cfg.choose" @click="toggle(list, '{{ $one }}')"><img src="{{ $icon($one) }}" alt=""><span>{{ $x("risks.$one") }}</span></button>@endforeach</div>
                <label class="zsw-write"><span>{{ $x('own') }}</span><input type="text" x-model="own" maxlength="60" autocomplete="off" placeholder="{{ strip_tags(__('game_swan.own_eg')) }}"></label>
                <button type="button" class="st-btn" :disabled="list.length < cfg.choose" @click="go()" x-html="list.length < cfg.choose ? say('more', { n: cfg.choose - list.length }) : cfg.texts.list_go"></button>
            </div></template>

            {{-- 3. five days without banks --}}
            <template x-if="screen === 'block'"><div>
                <template x-if="!opened"><div>
                    <h2 class="st-h zp-big">{{ $x('block') }}</h2>
                    <p class="st-p">{{ $x('block_sub') }}</p>
                    <button type="button" class="st-btn" @click="open()">{{ $x('block_go') }}</button>
                </div></template>
                <template x-if="opened"><div role="status">
                    <h2 class="st-h zp-big" x-html="cfg.texts['cause.' + cause]"></h2>
                    <p class="st-p" x-html="cfg.texts['cause_say.' + cause]"></p>
                    <p class="st-answer">{{ $x('cause_all') }}</p>
                    <button type="button" class="st-btn" @click="go()">{{ $x('go') }}</button>
                </div></template>
            </div></template>

            @foreach (Swan::WEEK as $day => $options)<template x-if="screen === '{{ $day }}'"><div>
                @if (array_filter(array_column($options, 1)))<p class="zsw-pocket"><img src="{{ $icon('pocket') }}" alt=""><span>{{ $x('bank.pocket') }}</span> <b x-text="zgZeds(cash())"></b></p>@endif

                <h2 class="st-h">{{ $x("week.$day.title") }}</h2>
                @if ($day === 'fri')<p class="st-p" x-show="!(pin() && did.fri)" x-html="cfg.texts['week.fri.say.' + (cause === 'ai' ? 'ai' : 'copy')]"></p>
                <template x-if="pin()"><p class="st-p zsw-pin">{{ $x('week.fri.pin') }}</p></template>
                @else<p class="st-p">{{ $x("week.$day.say") }}</p>@endif
                <p class="zp-asks" x-show="!did.{{ $day }}">{{ $x($day === 'fri' ? 'week.fri.ask' : 'ask') }}</p>
                <div class="zp-picks">@foreach ($options as $one => $option)<button type="button" class="st-choice" x-show="!did.{{ $day }} || did.{{ $day }} === '{{ $one }}'" :class="{ 'is-mine': did.{{ $day }} === '{{ $one }}' }" :disabled="!!did.{{ $day }}" @click="choose('{{ $day }}', '{{ $one }}')"><img src="{{ Swan::icon($option) }}" alt=""><span>{{ $x("week.$day.do.$one") }}</span></button>@endforeach</div>
                <div role="status"><template x-if="did.{{ $day }}"><div>
                    <p class="st-answer" x-html="put(out('{{ $day }}'))"></p>
                    @if ($day === 'fri')<template x-if="did.fri !== 'look'"><p class="zsw-term"><span x-html="cfg.texts[pin() ? 'week.fri.missed_pin' : 'week.fri.missed']"></span></p></template>@endif
                    @if ($day === 'wed')<p class="zsw-term"><img src="{{ $icon('term') }}" alt=""><span><b>{{ $x('week.wed.term') }}{{ colon() }}</b> {{ $x('week.wed.term_is') }}</span></p>@endif
                </div></template></div>
                <button type="button" class="st-btn" x-show="did.{{ $day }}" @click="go()">@if ($day === 'fri')<span x-html="cfg.texts[replay ? 'go' : 'week_go']"></span>@else{{ $x('go') }}@endif</button>
            </div></template>@endforeach

            {{-- 4. the same days in the whole country: what falls, and what doesn't come back with the money --}}
            <template x-if="screen === 'country'"><div>
                <template x-if="down < cfg.falls.length"><div>
                    <h2 class="st-h">{{ $x('country') }}</h2>
                    <p class="st-p" x-show="down === 1 && !tried.length">{{ $x('country_sub') }}</p>
                </div></template>
                @foreach (Swan::FALLS as $fall => [$pic, $options])@continue(!$options)<template x-if="turn === '{{ $fall }}' && !(fell && down === cfg.falls.length)"><div role="group" aria-labelledby="zsw-{{ $fall }}">
                    <p class="zp-asks" id="zsw-{{ $fall }}">{{ $x("asks.$fall") }}</p>
                    <div class="zp-picks">@foreach ($options as $option)@php $right = in_array($option, [$fall, 'last'], true); @endphp<button type="button" class="st-choice" x-show="!fell || {{ $right ? 'true' : 'false' }}" :class="{ 'is-right': fell, 'is-out': tried.includes('{{ $option }}') }" :disabled="fell || tried.includes('{{ $option }}')" @click="guess('{{ $option }}', {{ $right ? 'true' : 'false' }})"><span>{{ $x($option === $fall ? "falls.$option" : "nots.$option") }}</span></button>@endforeach</div>
                    <div role="status">
                        <template x-if="fell"><p class="st-answer">{{ $x("falls_why.$fall") }}</p></template>
                        @foreach ($options as $option)@continue(in_array($option, [$fall, 'last'], true))<template x-if="!fell && tried.at(-1) === '{{ $option }}'"><p class="st-answer is-no">{{ $x("nots_why.$option") }}</p></template>@endforeach
                    </div>
                    <button type="button" class="st-btn" x-show="fell" @click="fall()">{{ $x('go') }}</button>
                </div></template>@endforeach
                <template x-if="down === cfg.falls.length"><div role="status">
                    <h2 class="st-h">{{ $x('country_end') }}</h2>
                    <p class="st-answer">{{ $x('falls_why.spend') }}</p>
                    <div class="zg-real"><b>{{ $x('real') }}</b><p>{{ $x('real_outage') }}</p>{{ $source('outage') }}</div>
                    <button type="button" class="st-btn" @click="go()">{{ $x('go') }}</button>
                </div></template>
            </div></template>

            <template x-if="screen === 'lost'"><div>
                <h2 class="st-h">{{ $x('lost') }}</h2>
                <ul class="zsw-lost">@foreach (Swan::LOST as $item => $one)<li :class="lost.{{ $item }} && (lost.{{ $item }} === '{{ $one[1] }}' ? 'is-right' : 'is-no')">
                    <img src="{{ Swan::icon($one) }}" alt=""><p><b>{{ $x("lost_items.$item") }}</b><template x-if="lost.{{ $item }}"><span role="status">{{ $x("lost_why.$item") }}</span></template></p>
                    <div role="group">@foreach (['back', 'lost'] as $opt)<button type="button" :class="{ 'is-it': lost.{{ $item }} && '{{ $opt }}' === '{{ $one[1] }}', 'is-wrong': lost.{{ $item }} === '{{ $opt }}' && '{{ $opt }}' !== '{{ $one[1] }}' }" :disabled="!!lost.{{ $item }}" @click="lost.{{ $item }} = '{{ $opt }}'">{{ $x("lost_opts.$opt") }}</button>@endforeach</div>
                </li>@endforeach</ul>
                <div role="status"><template x-if="Object.keys(lost).length === Object.keys(cfg.lost).length"><div class="zsw-so">
                    <p class="st-answer"><b x-html="cfg.texts[pin() ? 'lost_so_pin' : 'lost_so']"></b> {{ $x('lost_say') }}</p>
                    <button type="button" class="st-btn" @click="go()">{{ $x('go') }}</button>
                </div></template></div>
            </div></template>

            {{-- 5. afterwards: everybody saw it coming; its name, and what helps whatever comes --}}
            <template x-if="screen === 'paper'"><div>
                <h2 class="st-h">{{ $x('paper_ask') }}</h2>
                <div class="zsw-mine"><b>{{ $x('paper_list') }}</b><ul>@foreach (array_keys(Swan::RISKS) as $one)<template x-if="list.includes('{{ $one }}')"><li><img src="{{ $icon($one) }}" alt=""><span>{{ $x("risks.$one") }}</span></li></template>@endforeach<template x-if="own.trim()"><li><img src="{{ $icon('own') }}" alt=""><span x-text="own.trim()"></span></li></template></ul></div>
                <div class="zp-picks zp-picks--two">@foreach (['no', 'yes'] as $one)<button type="button" class="st-choice" :class="{ 'is-mine': seen === '{{ $one }}' }" :disabled="!!seen" @click="seen = '{{ $one }}'; show()"><span>{{ $x("paper_opts.$one") }}</span></button>@endforeach</div>
                <div role="status"><template x-if="seen"><p class="st-answer" x-html="cfg.texts['paper_say.' + seen]"></p></template></div>
                <button type="button" class="st-btn" x-show="seen" @click="go()">{{ $x('go') }}</button>
            </div></template>

            <template x-if="screen === 'swan'"><div>
                <h2 class="st-h">{{ $x('swan') }}</h2>
                <ol class="zsw-marks">@foreach ([0, 1, 2] as $i)<li><i>{{ $i + 1 }}</i><span>{{ $x("marks.$i") }}</span></li>@endforeach</ol>
                <p class="st-p">{{ $x('swan_why') }}</p>
                @if ($game['refute'])<p class="zsw-term"><img src="{{ $icon('term') }}" alt=""><span>{{ $x('swan_refute') }}</span></p>@endif
                <button type="button" class="st-btn" @click="go()">{{ $x('go') }}</button>
            </div></template>

            <template x-if="screen === 'ready'"><div>
                <h2 class="st-h">{{ $x('ready') }}</h2>
                <p class="st-p" x-show="!checked">{{ $x('ready_sub') }}</p>
                <template x-if="checked"><p class="zsw-score" role="status" x-html="say('ready_n', { n: hits() })"></p></template>
                <div class="zsw-six">@foreach (Swan::READY as $one => $item)<button type="button" class="st-choice" :class="checked ? ['is-{{ $item[1] ? 'right' : 'no' }}', ready.includes('{{ $one }}') && 'is-mine'] : { 'is-right': ready.includes('{{ $one }}'), 'is-off': !ready.includes('{{ $one }}') && ready.length === cfg.choose }" :aria-pressed="ready.includes('{{ $one }}')" :disabled="checked || (!ready.includes('{{ $one }}') && ready.length === cfg.choose)" @click="toggle(ready, '{{ $one }}')"><img src="{{ Swan::icon($item) }}" alt=""><span>{{ $x("ready_items.$one") }}<template x-if="checked"><small>{{ $x("ready_why.$one") }}</small></template></span><template x-if="checked"><i aria-hidden="true">{{ $item[1] ? '✓' : '✗' }}</i></template></button>@endforeach</div>
                <template x-if="!checked"><button type="button" class="st-btn" :disabled="ready.length < cfg.choose" @click="checked = true; show()" x-html="ready.length < cfg.choose ? say('more', { n: cfg.choose - ready.length }) : cfg.texts.ready_go"></button></template>
                <template x-if="checked"><div class="zsw-so">
                    <div class="zg-real"><b>{{ $x('real') }}</b><p>{{ $x('real_cash') }}</p>{{ $source('cash') }}</div>
                    <button type="button" class="st-btn" @click="go()">{{ $x('go') }}</button>
                </div></template>
            </div></template>

            @if ($game['animals'])
            {{-- 6. not every surprise is a black swan: three animals, the week once more and four cases that happened --}}
            <template x-if="screen === 'animals'"><div>
                <h2 class="st-h">{{ $x('animals') }}</h2>
                <div class="zsw-three">@foreach (Swan::ANIMALS as $one)<section class="is-{{ $one }}">
                    <img src="{{ $game['creatures'][$one]['src'] }}" alt="{{ $game['creatures'][$one]['alt'] }}" width="640" height="480"><h3>{{ $x("names.$one") }}</h3><p>{{ $x("is.$one") }}</p><p class="zsw-eg">{{ $x("eg.$one") }}</p><p class="zsw-does"><b>{{ $x('helps') }}</b>{{ $x("does.$one") }}</p>
                </section>@endforeach</div>
                <button type="button" class="st-btn" @click="go()">{{ $x('go') }}</button>
            </div></template>

            <template x-if="screen === 'both'"><div>
                <h2 class="st-h">{{ $x('both') }}</h2>
                <div class="zsw-both">@foreach (['you' => 'black', 'them' => 'grey'] as $who => $one)<section class="is-{{ $one }}"><img src="{{ $game['creatures'][$one]['src'] }}" alt="" width="640" height="480"><div><h3>{{ $x("both_$who") }}</h3><p>{{ $x("both_{$who}_say") }}</p></div></section>@endforeach</div>
                <div class="zg-real"><b>{{ $x('real') }}</b><p>{{ $x('real_attacks') }}</p>{{ $source('attacks') }}</div>
                <div class="zsw-so"><p class="st-answer">{{ $x('both_so') }}</p><button type="button" class="st-btn" @click="go()">{{ $x('both_go') }}</button></div>
            </div></template>

            @foreach (array_keys(Swan::CASES) as $i => $case)<template x-if="screen === '{{ $case }}'"><div class="zsw-case" :class="{ 'is-known': (guesses.{{ $case }} ?? []).length > 1 }">
                <h2 class="st-h">{{ $x("cases.$case.title") }}</h2>
                <p class="st-p" x-show="(guesses.{{ $case }} ?? []).length < 2">{{ $x("cases.$case.say") }}</p>
                <template x-if="guesses.{{ $case }}"><p class="zsw-clue"><b>{{ $x('case_clue') }}</b><span>{{ $x("cases.$case.clue") }}</span></p></template>
                <p class="zp-asks" x-show="(guesses.{{ $case }} ?? []).length < 2" x-html="cfg.texts[guesses.{{ $case }} ? 'case_again' : 'case_ask']"></p>
                <div class="zsw-pick3">@foreach (Swan::ANIMALS as $one)<button type="button" class="st-choice" :class="marks('{{ $case }}', '{{ $one }}')" :disabled="(guesses.{{ $case }} ?? []).length > 1" @click="name('{{ $case }}', '{{ $one }}')"><img src="{{ $game['creatures'][$one]['src'] }}" alt=""><span>{{ $x("names.$one") }}</span></button>@endforeach</div>
                <template x-if="(guesses.{{ $case }} ?? []).length > 1"><div role="status"><p class="st-answer">{{ $x("cases.$case.why") }}</p><button type="button" class="st-btn" @click="go()">{{ $x('go') }}</button></div></template>
            </div></template>@endforeach

            @if (in_array('market', $game['steps']['animals'], true))<template x-if="screen === 'market'"><div>
                <h2 class="st-h">{{ $x('market') }}</h2>
                <p class="st-p">{{ $x('market_say') }}</p>
                <p class="zp-asks">{{ $x('market_ask') }}</p>
                <div class="zsw-opts">@foreach (Swan::GUESSES as $n)<button type="button" class="st-choice" :class="market && { 'is-right': {{ $n }} === {{ last(Swan::GUESSES) }}, 'is-picked': market === {{ $n }} }" :disabled="!!market" @click="market = {{ $n }}; show()"><span x-html="say('market_opt', { n: @js(['own' => \App\Support\Money::number($n, 0), 'en' => \App\Support\Money::number($n, 0, 'en')]) })"></span></button>@endforeach</div>
                <template x-if="market"><div role="status">
                    <dl class="zp-bars zsw-bars">@foreach (Swan::MARKET as $row => $n)<div class="is-{{ $row }}"><dt>{{ $x("market_rows.$row") }}</dt><dd><i style="width: {{ round(78 * $n / max(Swan::MARKET), 1) }}%"></i><b>{{ \App\Support\Money::short($n, '$') }}</b></dd></div>@endforeach</dl>
                    <div class="zsw-so"><p class="st-answer">{{ $x('market_why') }}</p><button type="button" class="st-btn" @click="go()">{{ $x('go') }}</button></div>
                    {{ $source('market') }}
                </div></template>
            </div></template>@endif

            <template x-if="screen === 'mine'"><div>
                <h2 class="st-h">{{ $x('mine') }}</h2>
                <p class="st-p">{{ $x('mine_sub') }}</p>
                <div class="zsw-chips">@foreach (array_keys(Swan::MINE) as $one)<button type="button" :class="{ 'is-on': mine === '{{ $one }}' }" :aria-pressed="mine === '{{ $one }}'" x-show="!mine || mine === '{{ $one }}'" @click="mine = mine ? null : '{{ $one }}'; show()"><img src="{{ $icon($one) }}" alt=""><span>{{ $x("mine_opts.$one") }}</span></button>@endforeach</div>
                <template x-if="mine"><div>
                    <label class="zsw-write"><span>{{ $x('mine_then') }}</span><input type="text" x-model="move" maxlength="90" autocomplete="off"></label>
                    <p class="st-note">{{ $x('mine_note') }}</p>
                    <button type="button" class="st-btn" :disabled="!move.trim()" @click="go()">{{ $x('mine_go') }}</button>
                </div></template>
            </div></template>
            @endif

            {{-- 7. what they take with them; the second time, the cause is another one and what helps is the same --}}
            <template x-if="screen === 'end'"><div class="zsw-end">
                <div class="zsw-card"><h2 class="st-h">{{ $x('end') }}</h2><ol>@foreach ([0, 1, 2] as $i)<li><i>{{ $i + 1 }}</i><span>{{ $x("lines.$i") }}</span></li>@endforeach</ol></div>
                <div>
                    <template x-if="replay"><div class="zsw-same"><h2 class="st-h">{{ $x('same') }}</h2><p class="st-p">{{ $x('same_say') }}</p><ul>@foreach (array_keys(array_filter(Swan::READY, fn ($one) => $one[1])) as $one)<li><img src="{{ Swan::icon(Swan::READY[$one]) }}" alt=""><span>{{ $x("ready_items.$one") }}</span></li>@endforeach</ul></div></template>
                    <template x-if="!replay"><div class="zg-real"><b>{{ $x('end_week') }}</b><p>{{ $x('end_week_say') }}</p></div></template>
                    <div class="zg-buttons">
                        <button type="button" class="st-btn" @click="again()">{{ $x('again') }}</button>
                        <a class="st-btn st-btn--soft" href="{{ route('holistonomy.index') }}">{{ __('learning.back') }}</a>
                    </div>
                    <p class="st-note">{{ $x('again_say') }}</p>
                </div>
            </div></template>
        </div>
        </div>
    </section>
</div>
<style>
    .zsw [x-cloak] { display: none !important; }
    .zsw .st-part { display: flex; flex-direction: column; justify-content: center; gap: 14px; } .zsw .zp-desk { flex: 1; min-height: 390px; } .zsw .zp-desk.is-wide { grid-template-columns: minmax(0, 1fr); } .st.zsw .zp-side .st-p { max-width: none; } .zsw .is-wide .zp-side { width: 100%; max-width: 1000px; margin: 0 auto; }
    .zsw-steps { display: flex; gap: 8px; width: 100%; margin: 0; padding: 0; list-style: none; } .zsw-steps li { display: flex; flex: 1 1 auto; align-items: center; gap: 8px; min-width: 0; padding: 5px 11px 5px 5px; border-radius: 99px; background: #F1F6F4; font: 700 15px/1.2 "Manrope", "Open Sans", sans-serif; color: #44564F; }
    .zsw-steps i, .zsw-marks i, .zsw-card i { display: grid; place-items: center; flex: none; width: 28px; height: 28px; border-radius: 99px; background: #fff; font: 800 14.5px/1 "Manrope", "Open Sans", sans-serif; color: #33443E; } .zsw-steps .is-now { background: #0F2A22; color: #fff; } .zsw-steps .is-past { background: #DDF6EC; color: #016950; } .zsw-steps .is-past i { background: #00805F; color: #fff; }
    .zsw-left { min-width: 0; } .zsw figcaption { position: absolute; left: 14px; top: 14px; padding: 5px 15px; border-radius: 99px; background: #0F2A22; font: 800 14.5px/1.3 "Manrope", "Open Sans", sans-serif; color: #fff; }
    .st .zsw-only, .st .zsw-book { display: flex; align-items: center; justify-content: center; gap: 8px; margin: 11px 0 0; font-size: 15px; line-height: 1.4; color: #44564F; } .st .zsw-book { display: block; text-align: center; text-wrap: balance; } .zsw-only img { width: 20px; height: 20px; }
    .st .zsw .st-answer, .st.zsw .zp-side .st-answer { margin: 12px 0 14px; } .st.zsw .st-answer.is-no { background: #FFF1D6; color: #4A3000; } .zsw .st-choice.is-out { opacity: .5; text-decoration: line-through; } .zsw .zp-side .st-choice.is-mine:disabled, .zsw .zp-side .st-choice.is-mine { border-color: #0F2A22; background: #F4F9F7; opacity: 1; } .zsw .st-btn:disabled { background: #C7D5D0; color: #33443E; box-shadow: none; cursor: default; transform: none; }
    .zsw-from { font-size: 13px; line-height: 1.4; color: #5E7069; } .zsw .zsw-from a { font-size: 13px; color: inherit; text-decoration: underline; margin: 0; } .zg-real .zsw-from { color: #7A4B00; }

    /* the phone and the newspaper stand where the pictures do */
    .zsw-scene { position: relative; display: flex; justify-content: center; aspect-ratio: 16 / 9; min-width: 0; border-radius: 28px; overflow: hidden; background: radial-gradient(circle at 50% 30%, #F4FBF8, #CFE6DF); box-shadow: 0 24px 48px -28px rgba(15, 42, 34, .6); }
    .zsw-phone { width: 298px; height: 420px; margin-top: 20px; padding: 12px 14px; border: 9px solid #17211D; border-radius: 40px; background: #F7FBF9; box-shadow: 0 30px 50px -20px rgba(15, 42, 34, .55); } .st .zsw-phone p { margin: 0; }
    .zsw-clock { display: flex; align-items: center; justify-content: space-between; padding: 0 8px; font-size: 13px; color: #33443E; } .zsw-clock span { display: flex; align-items: flex-end; gap: 2px; } .zsw-clock i { width: 4px; height: 6px; border-radius: 1px; background: #33443E; } .zsw-clock i + i { height: 9px; } .zsw-clock i + i + i { height: 12px; }
    .st .zsw-phone .zsw-bank { display: flex; align-items: center; gap: 9px; margin: 9px 2px 11px; font: 800 17px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zsw-bank img { width: 30px; height: 30px; }
    .zsw-account { padding: 13px 16px; border-radius: 20px; background: linear-gradient(150deg, #00A47D, #016950); color: #fff; transition: background .5s; } .zsw-account > span { display: block; font-size: 14.5px; } .zsw-account > b { display: block; margin: 3px 0 7px; font: 800 30px/1.15 "Manrope", "Open Sans", sans-serif; font-variant-numeric: tabular-nums; white-space: nowrap; }
    .zsw-account em { display: inline-flex; align-items: center; gap: 6px; padding: 3px 12px 3px 7px; border-radius: 99px; background: #DDF6EC; font: 800 14.5px/1.4 "Manrope", "Open Sans", sans-serif; color: #016950; animation: zsw-in .4s cubic-bezier(.3, 1.6, .5, 1); } .zsw-account em img { width: 20px; height: 20px; } .is-shut .zsw-account { background: linear-gradient(150deg, #8B9894, #5B6964); } .is-shut .zsw-account em { background: #FFE1D6; color: #9A3412; } @keyframes zsw-in { from { opacity: 0; transform: scale(.5); } }
    .st .zsw-phone .zsw-keys { display: grid; grid-template-columns: 1fr 1fr; gap: 9px; margin-top: 11px; } .zsw-keys span { display: grid; place-items: center; min-height: 48px; padding: 6px 8px; border-radius: 15px; background: #E2F1EC; font: 700 14.5px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; text-align: center; } .is-shut .zsw-keys span { background: #E9EDEB; color: #6B7974; text-decoration: line-through; }
    .zsw-moves { margin-top: 10px; animation: zsw-in .4s ease; } .zsw-moves b { font: 800 14.5px/1.3 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .st .zsw-phone .zsw-moves p { display: flex; align-items: center; gap: 9px; margin-top: 5px; padding: 7px 12px; border-radius: 14px; background: #FFF1D6; font: 800 18px/1.2 "Manrope", "Open Sans", sans-serif; color: #9A3412; } .zsw-moves img { width: 24px; height: 24px; }
    .st .zsw-phone .zsw-sms > p { margin: 16px 0 12px; text-align: center; font: 700 15px/1.3 "Manrope", "Open Sans", sans-serif; color: #33443E; } .zsw-sms > div { padding: 15px 17px; border-radius: 22px 22px 22px 6px; background: #E3EAF1; font-size: 17.5px; line-height: 1.45; color: #0F2A22; animation: zsw-in .4s cubic-bezier(.3, 1.4, .5, 1); }
    .zsw-paper { align-self: center; width: 76%; padding: 18px 26px 24px; background: #FFFDF6; box-shadow: 0 26px 44px -22px rgba(15, 42, 34, .6); transform: rotate(-2deg); text-align: center; } .st .zsw-mast { display: flex; align-items: baseline; justify-content: space-between; gap: 12px; margin: 0 0 12px; padding-bottom: 7px; border-bottom: 3px double #2B2412; font-size: 15px; color: #33443E; } .zsw-mast b { font: 700 19px/1.2 Georgia, "Times New Roman", serif; color: #1C1809; }
    .st .zsw-paper h3 { margin: 0 0 9px; font: 800 38px/1.08 Georgia, "Times New Roman", serif; color: #1C1809; text-transform: none; text-wrap: balance; } .st .zsw-under { margin: 0 0 14px; font: 400 17px/1.4 Georgia, "Times New Roman", serif; color: #33301F; } .zsw-lines { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; } .zsw-lines span { height: 44px; background: repeating-linear-gradient(#DAD4BF 0 3px, transparent 3px 9px); }

    /* the week */
    .st .zsw-pocket { display: inline-flex; align-items: center; gap: 8px; margin: 0 0 10px; padding: 4px 14px 4px 8px; border-radius: 99px; background: #E2F6EF; font-size: 15px; color: #0F2A22; } .zsw-pocket img { width: 26px; height: 26px; } .zsw-pocket b { font: 800 17px/1.2 "Manrope", "Open Sans", sans-serif; color: #016950; }
    .st.zsw .zsw-pin { padding: 9px 14px; border-radius: 16px; background: #FFE9DF; color: #6B2410; } .st .zsw-term { display: flex; align-items: flex-start; gap: 10px; margin: 0 0 14px; padding: 9px 15px; border-radius: 16px; background: #FFF6DD; font-size: 16px; line-height: 1.4; color: #2B2412; } .zsw-term img { flex: none; width: 23px; height: 23px; }

    /* the dominoes of the country */
    .zsw-table { flex-direction: column; justify-content: space-between; align-items: stretch; background: linear-gradient(#EAF6F2 0 88%, #BFD9D0 88%); } .zsw-table ol { display: grid; gap: 5px; margin: 0; padding: 16px 22px 0; list-style: none; } .zsw-table li { display: flex; align-items: center; gap: 10px; font: 700 16.5px/1.25 "Manrope", "Open Sans", sans-serif; color: #0F2A22; animation: zsw-in .4s ease .25s backwards; } .zsw-table li i { display: grid; place-items: center; flex: none; width: 23px; height: 23px; border-radius: 99px; background: #0F2A22; font: 800 13px/1 "Manrope", "Open Sans", sans-serif; color: #fff; }
    .zsw-row { display: flex; gap: 38px; padding: 0 0 22px 30px; } .zsw-row > span { position: relative; z-index: 1; display: grid; grid-template-rows: 1fr 30px; place-items: center; flex: none; width: 62px; height: 112px; border: 2px solid #C5D6D0; border-radius: 12px; background: linear-gradient(90deg, #fff, #EDF4F1); box-shadow: 4px 3px 0 -1px #A9C1B9; transform-origin: 100% 100%; transition: transform .5s cubic-bezier(.5, 0, .9, .6); } .zsw-row img { width: 42px; height: 42px; } .zsw-row b { font: 800 36px/1 "Manrope", "Open Sans", sans-serif; color: #9DB5AD; } .zsw-row i { width: 100%; border-top: 2px solid #DCE7E3; font: 800 16px/28px "Manrope", "Open Sans", sans-serif; color: #44564F; text-align: center; }
    .zsw-row .is-next { border-color: #00A47D; box-shadow: 0 0 0 4px #BDECDC; } .zsw-row .is-next b { color: #00805F; } .zsw-row .is-lean { z-index: 2; transform: rotate(21deg); } .zsw-row .is-down { z-index: 3; transform: rotate(57deg); } .zsw-row .is-lean:last-child { transform: rotate(90deg); }
    .zsw-opts { display: grid; grid-auto-flow: column; grid-auto-columns: minmax(0, 1fr); gap: 11px; } .zsw-opts .st-choice { justify-content: center; min-height: 58px; text-align: center; font-size: 16.5px; line-height: 1.25; } .zsw .is-country .zg-real { margin-bottom: 14px; }
    .zsw-lost { display: grid; gap: 8px; margin: 4px 0 0; padding: 0; list-style: none; } .zsw-lost li { display: grid; grid-template-columns: 46px minmax(0, 1fr) auto; align-items: center; gap: 15px; min-height: 64px; padding: 7px 12px 7px 14px; border: 2px solid #DCE8E4; border-radius: 20px; background: #fff; } .zsw-lost li.is-right { border-color: #9BDCC6; background: #F0FAF5; } .zsw-lost li.is-no { border-color: #F2C86A; background: #FFF9EA; } .zsw-lost img { width: 42px; height: 42px; }
    .st .zsw-lost p { margin: 0; } .zsw-lost p b { display: block; font: 700 17px/1.3 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zsw-lost p span { font-size: 15.5px; line-height: 1.35; color: #33443E; } .zsw-lost [role=group] { display: flex; gap: 7px; }
    .zsw-lost button { min-width: 138px; padding: 9px 14px; border: 2px solid #CFE0DA; border-radius: 99px; background: #fff; font: 700 15px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; cursor: pointer; } .zsw-lost button:hover:not(:disabled) { border-color: #00A47D; } .zsw-lost button:disabled { cursor: default; color: #7B8A85; border-color: #E4ECE9; } .zsw-lost button.is-it { border-color: #00805F; background: #00805F; color: #fff; } .zsw-lost button.is-wrong { border-color: #E0A03C; color: #7A4B00; text-decoration: line-through; }
    .zsw-so { display: flex; align-items: center; gap: 18px; margin-top: 12px; } .zsw-so > :first-child { flex: 1; } .zsw-so .st-btn { flex: none; } .st.zsw .zp-side .zsw-so .st-answer { margin: 0; }

    /* afterwards */
    .zsw-mine { margin: 0 0 14px; padding: 12px 16px; border-radius: 20px; background: #F4F9F7; } .zsw-mine > b { font: 800 15.5px/1.3 "Manrope", "Open Sans", sans-serif; color: #016950; } .zsw-mine ul, .zsw-same ul { display: grid; gap: 5px; margin: 7px 0 0; padding: 0; list-style: none; } .zsw-mine li, .zsw-same li { display: flex; align-items: center; gap: 11px; font: 700 16.5px/1.3 "Manrope", "Open Sans", sans-serif; color: #0F2A22; overflow-wrap: anywhere; } .zsw-mine img, .zsw-same img { flex: none; width: 30px; height: 30px; }
    .zsw-marks, .zsw-card ol { display: grid; gap: 6px; margin: 0 0 12px; padding: 0; list-style: none; } .zsw-marks li { display: flex; align-items: center; gap: 12px; padding: 5px 16px 5px 7px; border-radius: 16px; background: #0F2A22; font: 700 17.5px/1.3 "Manrope", "Open Sans", sans-serif; color: #fff; } .zsw-marks i { background: #FFD979; color: #0F2A22; }
    .zsw-six { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; margin: 0 0 16px; } .zsw-six .st-choice { position: relative; min-height: 76px; font-size: 16.5px; line-height: 1.25; } .zsw-six .st-choice > span { min-width: 0; } .zsw-six small { display: block; margin-top: 3px; font: 400 15px/1.35 "Open Sans", sans-serif; color: #33443E; } .zsw .zsw-six .st-choice:disabled:not(.is-off) { opacity: 1; } .zsw .zsw-six .st-choice.is-off { opacity: .5; }
    .zsw-six .is-no { background: #F7F9F8; } .zsw-six .st-choice:has(> i) { padding-right: 38px; } .zsw-six .st-choice > i { position: absolute; right: 7px; top: 7px; display: grid; place-items: center; width: 27px; height: 27px; border-radius: 99px; background: #00805F; color: #fff; font: 800 14px/1 "Manrope", "Open Sans", sans-serif; } .zsw-six .is-no > i { background: #8B9894; } .zsw .zsw-six .st-choice.is-mine { border: 3px solid #0F2A22; padding-left: 15px; } .zsw .zsw-six .st-choice.is-mine.is-right { background: #EAF9F3; }
    .st .zsw-score { margin: 0 0 12px; font: 800 22px/1.2 "Manrope", "Open Sans", sans-serif; color: #016950; }
    .zsw-write { display: block; margin: 0 0 16px; } .zsw-write span { display: block; margin-bottom: 6px; font: 700 16px/1.4 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zsw-write input { box-sizing: border-box; width: 100%; max-width: 560px; height: 46px; padding: 0 16px; border: 2px solid #CFE0DA; border-radius: 15px; background: #fff; font-size: 17px; color: #0F2A22; } .zsw-write input:focus { border-color: #00A47D; outline: 3px solid #D5F3E8; }

    /* the animals */
    .zsw-three { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; margin: 0 0 16px; } .zsw-three section { display: flex; flex-direction: column; align-items: center; gap: 5px; padding: 10px 16px 12px; border-radius: 26px; background: linear-gradient(170deg, #E6F4FD, #F0FAF5); text-align: center; } .zsw-three .is-grey { background: linear-gradient(170deg, #E9ECEB, #F7F6F1); } .zsw-three .is-black { background: linear-gradient(170deg, #FFF1C9, #FFF9EA); }
    .zsw-three img { width: 138px; height: 96px; object-fit: contain; } .st .zsw-three h3, .st .zsw-both h3 { margin: 0; font: 800 20px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; text-transform: none; } .st .zsw-three p { margin: 0; font-size: 16px; line-height: 1.4; color: #33443E; } .st .zsw-three .zsw-eg { font-style: italic; } .st .zsw-three .zsw-does { width: 100%; margin-top: auto; padding: 7px 10px; border-radius: 14px; background: rgba(255, 255, 255, .8); font: 700 16px/1.35 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zsw-does b { display: block; font: 700 13.5px/1.3 "Open Sans", sans-serif; color: #016950; }
    .zsw-both { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; } .zsw-both section { display: flex; align-items: center; gap: 16px; padding: 10px 18px; border-radius: 24px; background: linear-gradient(170deg, #FFF1C9, #FFF9EA); } .zsw-both .is-grey { background: linear-gradient(170deg, #E9ECEB, #F7F6F1); } .zsw-both img { flex: none; width: 118px; height: 90px; object-fit: contain; } .st .zsw-both p { margin: 4px 0 0; font-size: 16px; line-height: 1.4; } .zsw .is-both .zg-real { margin-top: 14px; }
    .zsw-pick3 { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px; } .zsw-pick3 .st-choice { flex-direction: column; gap: 3px; padding: 7px 8px 9px; text-align: center; font-size: 15.5px; line-height: 1.2; } .zsw-pick3 .st-choice img { width: 74px; height: 54px; object-fit: contain; }
    .st .zsw-clue { margin: 0 0 12px; padding: 10px 15px; border-radius: 16px; background: #E6F4FD; font-size: 16px; line-height: 1.4; color: #14303F; } .zsw-clue b { display: block; font: 800 14.5px/1.3 "Manrope", "Open Sans", sans-serif; color: #0F4C75; } .zsw-case.is-known .st-choice { min-height: 42px; justify-content: center; padding: 6px 8px; } .zsw-case.is-known .st-choice img { display: none; }
    .st .zsw-bars { margin: 14px 0 0; gap: 7px; } .zsw-bars ~ .zsw-from { display: block; margin-top: 10px; } .zsw-bars .is-few i { background: #E2673A; } .zsw-chips { display: flex; flex-wrap: wrap; gap: 9px; margin: 0 0 16px; } .zsw-chips button { display: inline-flex; align-items: center; gap: 9px; padding: 7px 16px 7px 10px; border: 2px solid #D9E4E0; border-radius: 99px; background: #fff; font: 700 16px/1.25 "Manrope", "Open Sans", sans-serif; color: #0F2A22; cursor: pointer; text-align: left; } .zsw-chips button:hover { border-color: #00A47D; } .zsw-chips .is-on { border-color: #00A47D; background: #EAF9F3; } .zsw-chips img { width: 27px; height: 27px; } .st.zsw .is-mine .st-note { margin: -8px 0 14px; }
    .zsw-end { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 44px; align-items: center; } .zsw-card { padding: 26px 28px; border-radius: 30px; background: linear-gradient(170deg, #DDF2FF, #E6F8EC 70%); } .zsw-card ol { gap: 13px; margin: 0; } .zsw-card li { display: flex; align-items: flex-start; gap: 13px; font: 700 18px/1.4 "Manrope", "Open Sans", sans-serif; color: #0F2A22; }

    /* a small laptop: everything on the screen without scrolling */
    @media (min-width: 901px) and (max-height: 720px) {
        .zsw { margin-bottom: -18px; } .zsw .st-part { gap: 9px; } .st.zsw .zp-side .st-h { margin-bottom: 8px; } .st.zsw .zp-side .st-p { margin-bottom: 10px; } .st .zsw .st-answer, .st.zsw .zp-side .st-answer { margin: 10px 0 11px; } .st .zsw-term { margin-bottom: 11px; padding: 7px 14px; font-size: 15.5px; line-height: 1.35; } .st .zsw-pocket { margin-bottom: 8px; } .st.zsw .zsw-pin { padding: 7px 13px; font-size: 15.5px; line-height: 1.35; }
        .zsw-mine { margin-bottom: 10px; padding: 9px 14px; } .zsw-mine ul { gap: 2px; margin-top: 4px; } .zsw-mine img { width: 27px; height: 27px; } .zsw-marks { gap: 5px; margin-bottom: 9px; } .zsw-marks li { padding-block: 3px; font-size: 16.5px; } .st .zsw-clue { margin-bottom: 9px; padding: 8px 14px; font-size: 15.5px; }
        .st .zsw-score { margin-bottom: 8px; font-size: 19px; } .zsw-six { gap: 9px; margin-bottom: 11px; } .zsw-six .st-choice { min-height: 70px; } .zsw-three { margin-bottom: 11px; } .zsw-three img { height: 82px; }
        .st.zsw.is-hybrid .zp-side .st-h { margin-bottom: 5px; } .st.is-hybrid .zsw-score { margin-bottom: 5px; } .st.is-hybrid .zsw-term { padding: 5px 12px; line-height: 1.3; } .st.zsw.is-hybrid .zp-side .st-answer { margin: 8px 0 9px; } .is-hybrid .zsw-chips { gap: 6px 8px; }
        .is-hybrid .zsw-both section { padding: 6px 16px; } .zsw.is-hybrid .is-both .zg-real { margin-top: 10px; } .is-hybrid .is-ready .zsw-so { margin-top: 8px; }
        .is-hybrid .zsw-six { gap: 5px; margin-bottom: 6px; } .is-hybrid .zsw-six .st-choice { min-height: 58px; padding-block: 5px; } .is-hybrid .zsw-six small { margin-top: 1px; font-size: 13px; line-height: 1.3; } .st.is-hybrid .is-ready .zg-real p { font-size: 14.5px; line-height: 1.35; } .is-hybrid .is-ready .zg-real { padding-block: 8px; } .is-hybrid .zsw-lost { gap: 6px; } .is-hybrid .zsw-lost li { min-height: 58px; padding-block: 5px; } .is-hybrid .zsw-write, .is-hybrid .zsw-chips { margin-bottom: 9px; }
    }
    @media (min-width: 901px) { .zsw.is-hybrid .st-part { gap: 9px; } .zsw.is-hybrid .zp-desk { min-height: 350px; } .st.zsw.is-hybrid .zp-side .st-h { margin-bottom: 8px; } .st.zsw.is-hybrid .zp-side .st-p { margin-bottom: 10px; font-size: 16px; } }
    .zsw.is-hybrid .zv-hy-e { font-size: max(.8em, 12px); } .is-hybrid .zsw-steps li { font-size: 13.5px; } .st.is-hybrid .zsw-only, .st.is-hybrid .zsw-book { font-size: 14px; } .is-hybrid .zsw-six .st-choice, .is-hybrid .zsw-opts .st-choice, .is-hybrid .zsw-pick3 .st-choice { font-size: 14.5px; } .is-hybrid .zsw-six small { font-size: 13.5px; } .st.is-hybrid .zsw-three p, .st.is-hybrid .zsw-three .zsw-does, .st.is-hybrid .zsw-both p { font-size: 14.5px; } .is-hybrid .zsw-marks li { font-size: 15.5px; } .is-hybrid .zsw-card li { font-size: 16px; } .is-hybrid .zsw-table li { font-size: 15px; } .is-hybrid .zsw-table ol { gap: 3px; } .is-hybrid .zsw-lost p b { font-size: 15.5px; } .is-hybrid .zsw-lost p span { font-size: 14px; } .st.is-hybrid .zsw-term, .st.is-hybrid .zsw-clue { font-size: 15px; } .st.is-hybrid .zsw-paper h3 { font-size: 27px; } .st.is-hybrid .zsw-under { font-size: 15px; } .is-hybrid .zsw-sms > div { font-size: 16px; }
    @media (max-width: 900px) {
        .zsw .st-part { gap: 11px; justify-content: flex-start; } .zsw .zp-desk { flex: none; min-height: 0; } .zsw-steps { gap: 3px; justify-content: space-between; } .zsw-steps li { flex: none; gap: 6px; padding: 2px; font-size: 13.5px; } .zsw-steps i { width: 22px; height: 22px; font-size: 12.5px; } .zsw-steps li span { display: none; } .zsw-steps li.is-now { padding-right: 10px; } .zsw-steps li.is-now span { display: inline; }
        .st .zsw-only, .st .zsw-book { margin-top: 8px; font-size: 14px; } .zsw figcaption { left: 10px; top: 10px; font-size: 13.5px; } .zsw-scene { aspect-ratio: auto; height: 268px; border-radius: 20px; } .zsw-phone { width: 272px; height: 380px; margin-top: 12px; padding: 8px 11px; } .zsw-account { padding: 10px 14px; } .zsw-account > b { font-size: 26px; margin-bottom: 5px; } .st .zsw-keys { margin-top: 8px; } .zsw-keys span { min-height: 42px; font-size: 14px; } .zsw-paper { width: 88%; padding: 12px 16px 16px; } .st .zsw-paper h3 { font-size: 27px; } .st .zsw-under { font-size: 15px; } .zsw-mast b { font-size: 16px; }
        .zsw-six { grid-template-columns: 1fr 1fr; gap: 9px; } .zsw-six .st-choice { min-height: 60px; gap: 9px; padding: 7px 10px; font-size: 14.5px; } .zsw-six .st-choice img { width: 30px; height: 30px; } .zsw .is-ready .zsw-six { grid-template-columns: 1fr; }
        .zsw-table ol { padding: 11px 14px 0; gap: 3px; } .zsw-table li { font-size: 15px; gap: 8px; } .zsw-row { gap: 27px; padding: 0 0 15px 16px; } .zsw-row > span { grid-template-rows: 1fr 24px; width: 42px; height: 78px; border-radius: 9px; } .zsw-row img { width: 29px; height: 29px; } .zsw-row b { font-size: 26px; } .zsw-row i { font-size: 13px; line-height: 22px; }
        .zsw-opts { grid-auto-flow: row; gap: 8px; } .zsw-opts .st-choice { min-height: 50px; font-size: 15.5px; }
        .zsw-lost li { grid-template-columns: 36px minmax(0, 1fr); gap: 6px 11px; padding: 9px 11px; } .zsw-lost img { width: 34px; height: 34px; } .zsw-lost [role=group] { grid-column: 1 / 3; } .zsw-lost button { flex: 1; min-width: 0; } .zsw-so { flex-direction: column; align-items: flex-start; gap: 12px; }
        .zsw-three { grid-template-columns: minmax(0, 1fr); gap: 9px; } .zsw-three section { display: grid; grid-template-columns: 88px minmax(0, 1fr); gap: 3px 12px; padding: 10px 13px; border-radius: 20px; text-align: left; align-items: center; } .zsw-three img { width: 88px; height: 66px; grid-row: 1 / 4; } .st .zsw-three h3 { font-size: 17.5px; } .st .zsw-three p { font-size: 15px; grid-column: 2; } .st .zsw-three .zsw-does { grid-column: 1 / 3; margin-top: 4px; font-size: 15px; } .zsw-both { grid-template-columns: minmax(0, 1fr); gap: 9px; } .zsw-both section { padding: 8px 13px; gap: 12px; } .zsw-both img { width: 84px; height: 64px; } .st .zsw-both h3 { font-size: 17px; } .st .zsw-both p { font-size: 15px; }
        .zsw-marks li { font-size: 16px; padding: 6px 12px 6px 7px; } .zsw-end { grid-template-columns: minmax(0, 1fr); gap: 16px; } .zsw-card { padding: 18px; border-radius: 22px; } .zsw-card li { font-size: 16.5px; } .zsw-chips button { font-size: 15px; padding: 6px 13px 6px 8px; }
    }
    @media (prefers-reduced-motion: reduce) { .zsw-row > span { transition: none; } .zsw-account em, .zsw-moves, .zsw-sms > div, .zsw-table li { animation: none; } }
</style>
<script>
    window.zswSwan = function (cfg) {
        const names = Object.keys(cfg.steps), all = Object.values(cfg.steps).flat();
        const pictures = Object.keys(cfg.pictures);
        /** The accounts are blocked for another reason than last time. */
        const another = (last) => { const some = cfg.causes.filter((one) => one !== last); return some[Math.floor(Math.random() * some.length)]; };
        const week = () => ({ opened: false, shown: cfg.balance, did: {} });

        return {
            ...zpDesk(cfg), ...week(),
            screen: 'start', replay: false, cause: another(), first: 'sure',
            list: [], own: '', down: 1, turn: cfg.falls[1], tried: [], fell: false, lost: {}, seen: null,
            ready: [], checked: false, guesses: {}, market: null, mine: null, move: '',

            /** The next screen; the second time, only the week and the end. */
            go() {
                const order = this.replay ? [...cfg.steps.week, 'end'] : all;
                this.screen = order[order.indexOf(this.screen) + 1];
                if (this.screen === 'fri') this.runTo(cfg.balance - (this.pin() ? cfg.stolen : cfg.charge));
                if (this.screen === 'end' && !this.replay) zgPiece('end');
                this.settle();
            },
            again() { Object.assign(this, week(), { replay: true, cause: another(this.cause), screen: 'block' }); this.settle(); },
            step() { return names.findIndex((name) => cfg.steps[name].includes(this.screen)); },
            week() { return cfg.steps.week.includes(this.screen); },
            picture() { return pictures.includes(this.screen) ? this.screen : null; },
            scene() { return ['block', 'tue', 'fri'].includes(this.screen) ? 'phone' : ['country', 'paper'].includes(this.screen) ? this.screen : null; },
            /** What has just appeared comes into sight on a phone, and the keyboard goes on from it. */
            show() { const side = this.$refs.side; this.$nextTick(() => { side.focus({ preventScroll: true }); side.lastElementChild?.scrollIntoView({ block: 'nearest' }); }); },
            toggle(some, one) { const at = some.indexOf(one); at < 0 ? some.push(one) : some.splice(at, 1); },

            /* the week: the account is the student's, in a copy; the cash, what they have left of it */
            open() { this.opened = true; this.runTo({ empty: 0, part: cfg.left, ai: cfg.balance }[this.cause]); this.settle(); },
            shut() { return this.screen === 'block' && this.opened; },
            choose(day, one) { this.did[day] = one; if (day === 'fri' && !this.pin()) this.runTo(cfg.balance); this.show(); },
            cash() { return Object.entries(this.did).reduce((sum, [day, one]) => sum + cfg.moves[day][one], cfg.cash); },
            put(key) { return this.say(key, { cash: zgZeds(this.cash()) }); },
            pin() { return this.did.tue === 'pin'; },
            out(day) { return 'week.' + day + '.out.' + (day === 'fri' && this.did.fri === 'look' && this.pin() ? 'look_pin' : this.did[day]); },
            /** What the account shows that isn't the student's: what went with the PIN, or a payment they find once they look. */
            moved() { return this.screen === 'fri' && (this.pin() || !!this.did.fri); },
            /** The balance runs to what there is now, unless the student has asked for less movement. */
            runTo(to) {
                const from = this.opened ? this.shown : cfg.balance, began = performance.now();
                if (from === to || matchMedia('(prefers-reduced-motion: reduce)').matches) { this.shown = to; return; }
                const on = (now) => { const part = Math.min(1, Math.max(0, (now - began) / 1300)); this.shown = Math.round(from + (to - from) * (1 - (1 - part) ** 3)); if (part < 1) requestAnimationFrame(on); };
                requestAnimationFrame(on);
            },

            /* the country: a wrong answer says why and goes; the right one knocks the next domino down */
            guess(option, right) { if (right) { this.fell = true; this.down++; } else this.tried.push(option); this.show(); },
            fall() { Object.assign(this, { turn: cfg.falls[this.down], tried: [], fell: false }); this.settle(); },

            hits() { return this.ready.filter((one) => cfg.ready[one]).length; },

            /* a case: what they think at first, and once they know what was known the day before */
            name(which, one) { this.guesses[which] = [...(this.guesses[which] ?? []), one]; this.show(); },
            marks(which, one) { const some = this.guesses[which] ?? []; return some.length < 2 ? { 'is-mine': some[0] === one } : { 'is-right': cfg.cases[which].includes(one), 'is-picked': some[1] === one }; },
        };
    };
</script>
@endsection
