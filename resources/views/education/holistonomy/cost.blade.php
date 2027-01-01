@extends('layouts.profile')

@section('title', __('learning.names.game-cost'))
@section('no_page_back', '1')

{{-- What do you give up? (Student\HolistonomyController, App\Support\Cost): opportunity cost for somebody who learns it alone. Five
     parts, always in sight over the page, with the way back to read a screen again; in each one an example is solved line by line
     and then the student does the same, and a wrong answer says why and lets them try again. Once the term has come up, it stays
     at the foot of the page. Nothing they answer is sent or kept. Getting to the card of the end is the activity. --}}
@section('content')
@include('partials.story')
@php
    $x = fn ($key) => new \Illuminate\Support\HtmlString($game['texts'][$key]);
    $icon = fn ($key) => $game['icons'][$key];
@endphp
<div class="st zp zu{{ \App\Support\Hybrid::on() ? ' is-hybrid' : '' }}" x-data="zuCost(@js($game))">
    @include('education.holistonomy._shell')
    @include('education.holistonomy._desk')
    <section class="st-part">
        <nav class="zu-steps" x-show="screen !== 'start'" x-cloak>
            <button type="button" class="zu-back" @click="back()"><span aria-hidden="true">←</span> {{ $x('back') }}</button>
            <ol>@foreach (array_keys($game['steps']) as $i => $step)<li :class="{ 'is-now': step() === {{ $i }}, 'is-past': step() > {{ $i }} }" :aria-current="step() === {{ $i }} ? 'step' : null"><i aria-hidden="true" x-text="step() > {{ $i }} ? '✓' : {{ $i + 1 }}"></i><span>{{ $x("steps.$step") }}</span></li>@endforeach</ol>
        </nav>
        <div class="zp-desk" :class="['is-' + screen, !picture() && 'is-wide']">
        <figure class="zp-pic" x-show="picture()">
            <img src="{{ $game['pictures']['start']['src'] }}" alt="{{ $game['pictures']['start']['alt'] }}" width="1280" height="720" x-show="picture() === 'start'">
            <template x-for="one in [picture()].filter(name => name && name !== 'start')" :key="one"><img :src="cfg.pictures[one].src" :alt="cfg.pictures[one].alt" width="1280" height="720"></template>
        </figure>

        <div class="zp-side" x-ref="side" tabindex="-1">
            <div x-show="screen === 'start'">
                <h2 class="st-h zp-big">{{ $x('start') }}</h2>
                <p class="st-p">{{ $x('start_sub') }}</p>
                <button type="button" class="st-btn" @click="go()">{{ $x('start_go') }}</button>
            </div>

            {{-- 1. the idea, with their own plans: the one they like most and the one they would do without it --}}
            <template x-if="screen === 'pick'"><div>
                <h2 class="st-h" x-html="cfg.texts[first ? 'second' : 'pick']"></h2>
                <p class="st-p" x-html="cfg.texts[first ? 'second_sub' : 'pick_sub']"></p>
                <div class="zp-picks">@foreach ($game['plans'] as $plan)<button type="button" class="st-choice" x-show="first !== '{{ $plan }}'" @click="plan('{{ $plan }}')"><img src="{{ $icon($plan) }}" alt=""><span>{{ $x("plans.$plan") }}</span></button>@endforeach</div>
            </div></template>

            <template x-if="screen === 'name'"><div>
                <h2 class="st-h">{{ $x('name') }}</h2>
                <div class="zu-ranks">@foreach (['is-first', 'is-cost', 'is-none'] as $i => $class)<section class="{{ $class }}">
                    <h3>{{ $x("ranks.$i") }}</h3><img :src="cfg.icons[ranks()[{{ $i }}]]" alt=""><b x-html="cfg.texts['plans.' + ranks()[{{ $i }}]]"></b><p>{{ $x("ranks_say.$i") }}</p>
                </section>@endforeach</div>
                <div class="zu-term"><img src="{{ $icon('term') }}" alt=""><p><b>{{ $x('term') }}</b><span>{{ $x('term_is') }}</span></p></div>
                <p class="zu-go"><button type="button" class="st-btn" @click="go()">{{ $x('go') }}</button><span>{{ $x('name_say') }}</span></p>
            </div></template>

            <template x-if="screen === 'check'"><div class="zu-two">
                <div>
                    <h2 class="st-h">{{ $x('check') }}</h2>
                    <p class="st-p">{{ $x('check_sub') }}</p>
                    <ol class="zu-list">@foreach (['concert', 'pool', 'games'] as $i => $one)<li @class(['is-mine' => !$i])><i>{{ $i + 1 }}</i><img src="{{ $icon($one) }}" alt=""><span>{{ $x("list.$i") }}</span></li>@endforeach</ol>
                </div>
                <div>@include('education.holistonomy._ask', ['ask' => 'check'])<button type="button" class="st-btn" x-show="right('check')" @click="go()">{{ $x('go') }}</button></div>
            </div></template>

            {{-- 2. with money: Nia's, line by line, and then Omar's --}}
            <template x-if="screen === 'nia'"><div>
                <h2 class="st-h">{{ $x('nia') }}</h2>
                <p class="st-p">{{ $x('nia_sub') }}</p>
                <dl class="zu-rows" role="status">@foreach (['pay' => 'film', 'miss' => 'stall', 'all' => 'both'] as $row => $sum)<template x-if="lines.nia > {{ $loop->index }}"><div @class(['is-all' => $row === 'all'])><dt><img src="{{ $icon($row) }}" alt=""><span><b>{{ $x("rows.$row") }}</b><small>{{ $x("rows_is.$row") }}</small></span></dt><dd>{{ $game['sums'][$sum] }}</dd></div></template>@endforeach</dl>
                <template x-if="lines.nia > 2"><p class="zu-so">{{ $x('nia_say') }}</p></template>
                <button type="button" class="st-btn" @click="line('nia')" x-html="cfg.texts[lines.nia > 2 ? 'go' : lines.nia ? 'see_next' : 'see']"></button>
            </div></template>

            <template x-if="screen === 'omar'"><div class="zu-two">
                <div>
                    <h2 class="st-h">{{ $x('omar') }}</h2>
                    <p class="st-p">{{ $x('omar_sub') }}</p>
                    <div class="zu-facts">@foreach (['concert', 'lesson'] as $one)<p><img src="{{ $icon($one) }}" alt=""><span><b>{{ $x("facts.$one") }}</b><span>{{ $x("facts_is.$one") }}</span></span></p>@endforeach</div>
                </div>
                <div>@include('education.holistonomy._ask', ['ask' => 'omar'])<button type="button" class="st-btn" x-show="right('omar')" @click="go()">{{ $x('go') }}</button></div>
            </div></template>

            {{-- 3. the student's own time: their salary per hour, an hour of study that goes on something else, and the same hour on a Saturday --}}
            <template x-if="screen === 'hour'"><div class="zu-narrow">
                <h2 class="st-h">{{ $x('hour') }}</h2>
                <p class="st-p">{{ $x('hour_sub') }}</p>
                <dl class="zu-rows" role="status">@foreach (['week', 'month', 'hour'] as $row)<template x-if="lines.hour > {{ $loop->index }}"><div @class(['is-all' => $row === 'hour'])><dt><img src="{{ $icon($row) }}" alt=""><span><b>{{ $x("sum.$row") }}</b><small>{{ $x("sum_is.$row") }}</small></span></dt><dd>{{ $x("sum_n.$row") }}</dd></div></template>@endforeach</dl>
                <template x-if="lines.hour > 2"><p class="zu-so">{{ $x('hour_say') }}</p></template>
                <button type="button" class="st-btn" @click="line('hour')" x-html="cfg.texts[lines.hour > 2 ? 'go' : lines.hour ? 'see_next' : 'see']"></button>
            </div></template>

            <template x-if="screen === 'fun'"><div>
                <h2 class="st-h">{{ $x('fun') }}</h2>
                <p class="st-p">{{ $x('fun_sub') }}</p>
                <div class="zp-picks">@foreach ($game['fun'] as $one)<button type="button" class="st-choice" @click="fun = '{{ $one }}'; go()"><img src="{{ $icon($one) }}" alt=""><span>{{ $x("funs.$one") }}</span></button>@endforeach</div>
            </div></template>

            <template x-if="screen === 'worth'"><div>
                <h2 class="st-h">{{ $x('worth') }}</h2>
                <p class="st-p">{{ $x('worth_sub') }}</p>
                <label class="zu-bar"><span><img :src="cfg.icons[fun]" alt=""><b x-text="zgZeds(value)"></b></span>
                    <input type="range" min="0" :max="cfg.most" x-model.number="value" :aria-valuetext="zgZeds(value)" aria-label="{{ strip_tags(__('game_cost.worth')) }}" :style="`--at: ${100 * value / cfg.most}%`"></label>
                <p class="zu-eg">{{ $x('worth_eg') }}</p>
                <button type="button" class="st-btn" @click="go()">{{ $x('worth_go') }}</button>
            </div></template>

            <template x-if="screen === 'cost'"><div>
                @include('education.holistonomy._ask', ['ask' => 'cost'])
                <button type="button" class="st-btn" x-show="right('cost')" @click="go()">{{ $x('go') }}</button>
            </div></template>

            <template x-if="screen === 'sums'"><div class="zu-two">
                <div>
                    <h2 class="st-h">{{ $x('sums') }}</h2>
                    <dl class="zp-bars zu-bars">
                        <div class="is-gives"><dt>{{ $x('gives') }}</dt><dd><i :style="`width: ${share(value)}%`"></i><b x-text="zgZeds(value)"></b></dd></div>
                        <div class="is-costs"><dt>{{ $x('costs') }}</dt><dd><i :style="`width: ${share(cfg.hour)}%`"></i><b x-text="zgZeds(cfg.hour)"></b></dd></div>
                    </dl>
                    <p class="zu-left" :class="{ 'is-lost': left() < 0 }" x-html="say(left() < 0 ? 'lose' : left() ? 'win' : 'even', { n: zgZeds(Math.abs(left())) })"></p>
                </div>
                <div>
                    <template x-if="left() < 0"><div>
                        <label class="zu-bar is-hours"><span class="zp-asks">{{ $x('often') }}</span><b x-text="often + '\u00A0h'"></b>
                            <input type="range" min="0" max="15" x-model.number="often" :aria-valuetext="often + ' h'" :style="`--at: ${100 * often / 15}%`"></label>
                        <p class="zu-month" role="status" x-html="say('a_month', { n: '<b>' + zgZeds(month()) + '</b>' })"></p>
                        <p class="st-p">{{ $x('same_pay') }}</p>
                    </div></template>
                    <template x-if="left() >= 0"><div>
                        <p class="st-p" x-html="put('sure')"></p>
                        <button type="button" class="st-btn st-btn--soft" @click="back('worth')">{{ $x('change') }}</button>
                    </div></template>
                    <button type="button" class="st-btn" @click="go()">{{ $x('go') }}</button>
                </div>
            </div></template>

            <template x-if="screen === 'rest'"><div>
                <h2 class="st-h">{{ $x('rest') }}</h2>
                <p class="st-p" x-show="!right('rest')">{{ $x('rest_sub') }}</p>
                @include('education.holistonomy._ask', ['ask' => 'rest'])
                <button type="button" class="st-btn" x-show="right('rest')" @click="go()">{{ $x('go') }}</button>
            </div></template>

            {{-- 4. real decisions: the first one with the three questions, one after the other --}}
            <template x-if="screen === 'shoes'"><div class="zu-two">
                <div>
                    <h2 class="st-h">{{ $x('shoes') }}</h2>
                    <p class="st-p">{{ $x('shoes_sub') }}</p>
                    <div class="zu-rules"><b>{{ $x('rules') }}</b><ol>@foreach ([0, 1, 2] as $i)<li :class="{ 'is-now': turn() === {{ $i }}, 'is-past': right('shoes{{ $i }}') }"><i aria-hidden="true" x-text="right('shoes{{ $i }}') ? '✓' : {{ $i + 1 }}"></i><span>{{ $x("asks.shoes$i.q") }}<template x-if="right('shoes{{ $i }}')"><em x-html="put('asks.shoes{{ $i }}.a.{{ \App\Support\Cost::ASKS["shoes$i"][1] }}')"></em></template></span></li>@endforeach</ol></div>
                </div>
                <div>@foreach ([0, 1, 2] as $i)<template x-if="ask === {{ $i }}"><div>@include('education.holistonomy._ask', ['ask' => "shoes$i"])<button type="button" class="st-btn" x-show="right('shoes{{ $i }}')" @click="{{ $i < 2 ? 'ask++; settle()' : 'go()' }}">{{ $x('go') }}</button></div></template>@endforeach</div>
            </div></template>

            @foreach (array_diff($game['steps']['real'], ['shoes']) as $one)<template x-if="screen === '{{ $one }}'"><div class="zu-two">
                <div class="zu-case"><img src="{{ $icon($one) }}" alt=""><h2 class="st-h">{{ $x($one) }}</h2><p class="st-p">{{ $x("{$one}_sub") }}</p></div>
                <div>@include('education.holistonomy._ask', ['ask' => $one])<button type="button" class="st-btn" x-show="right('{{ $one }}')" @click="go()">{{ $x('go') }}</button></div>
            </div></template>@endforeach

            {{-- 5. what they take with them --}}
            <template x-if="screen === 'card'"><div class="zu-two">
                <div class="zu-card">
                    <h2 class="st-h">{{ $x('card') }}</h2>
                    <p class="zu-word"><b>{{ $x('term') }}</b><span>{{ $x('term_is') }}</span></p>
                    <ol>@foreach ([0, 1, 2] as $i)<li><i>{{ $i + 1 }}</i><span>{{ $x("asks.shoes$i.q") }}</span></li>@endforeach</ol>
                </div>
                <div>
                    <dl class="zu-yours"><div><dt>{{ $x('yours.hour') }}</dt><dd x-text="zgZeds(cfg.hour)"></dd></div><div><dt>{{ $x('yours.gives') }}</dt><dd x-text="zgZeds(value)"></dd></div><div><dt>{{ $x('yours.lost') }}</dt><dd x-text="zgZeds(cfg.hour)"></dd></div></dl>
                    @if ($game['idea'])<div class="zu-idea"><b>{{ $x('ideas.' . $game['idea']) }}</b><p>{{ $x('ideas_say.' . $game['idea']) }}</p></div>@endif
                    <div class="zg-real"><b>{{ $x('week') }}</b><p>{{ $x('week_say') }}</p></div>
                    <div class="zg-buttons">
                        <a class="st-btn" href="{{ route('holistonomy.game', 'hours') }}">{{ $x('count') }}</a>
                        <button type="button" class="st-btn st-btn--soft" @click="again()">{{ $x('again') }}</button>
                        <a class="st-btn st-btn--soft" href="{{ route('holistonomy.index') }}">{{ __('learning.back') }}</a>
                    </div>
                </div>
            </div></template>
        </div>
        </div>
        <p class="zu-foot" x-show="known()" x-cloak><img src="{{ $icon('term') }}" alt=""><span><b>{{ $x('term') }}{{ colon() }}</b> {{ $x('term_is') }}</span></p>
    </section>
</div>
<style>
    .zu [x-cloak] { display: none !important; } .zu { --gives: #00A47D; --costs: #E2673A; }
    .zu .st-part { display: flex; flex-direction: column; justify-content: center; gap: 14px; } .zu .zp-desk { flex: 1; min-height: 390px; } .zu .zp-desk.is-wide { grid-template-columns: minmax(0, 1fr); }
    .zu-two { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.06fr); gap: 48px; align-items: center; } .zu-narrow { max-width: 820px; margin: 0 auto; } .st.zu .zp-side .st-p { max-width: none; } @media (min-width: 901px) { .zu .is-nia { grid-template-columns: minmax(0, 1.14fr) minmax(0, 1fr); } } .zu-two > * { min-width: 0; } .st.zu .is-nia .st-p, .st.zu .is-hour .st-p { margin-bottom: 11px; font-size: 17px; }
    .zu-steps { display: flex; align-items: center; gap: 22px; width: 100%; } .zu-steps ol { display: flex; flex: 1; gap: 8px; margin: 0; padding: 0; list-style: none; } .zu-steps li { display: flex; flex: 1; align-items: center; gap: 9px; min-width: 0; padding: 6px 12px 6px 6px; border-radius: 99px; background: #F1F6F4; font: 700 15px/1.2 "Manrope", "Open Sans", sans-serif; color: #44564F; }
    .zu-steps i, .zu-rules i, .zu-card li i, .zu-list i { display: grid; place-items: center; flex: none; width: 28px; height: 28px; border-radius: 99px; background: #fff; font: 800 14.5px/1 "Manrope", "Open Sans", sans-serif; color: #33443E; } .zu-steps .is-now { background: #0F2A22; color: #fff; } .zu-steps .is-past { background: #DDF6EC; color: #016950; } .zu .is-past > i { background: #00805F; color: #fff; }
    .zu-back { padding: 8px 15px; border: 2px solid #CFE0DA; border-radius: 99px; background: #fff; font: 700 15px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; white-space: nowrap; cursor: pointer; } .zu-back:hover, .zu-back:focus-visible { border-color: #00A47D; }
    .st .zu-foot { display: flex; align-items: center; justify-content: center; gap: 9px; width: 100%; margin: 0; padding: 8px 18px; border-radius: 99px; background: #FFF6DD; font-size: 16px; line-height: 1.35; color: #2B2412; } .zu-foot img { width: 22px; height: 22px; }
    .zu-ranks { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; margin: 0 0 16px; } .zu-ranks section { display: flex; flex-direction: column; align-items: center; gap: 5px; padding: 13px 14px; border: 3px solid #BFE6D9; border-radius: 26px; background: #F0FAF5; text-align: center; } .zu-ranks .is-cost { border-color: #F2B844; background: #FFF6DD; } .zu-ranks .is-none { border-style: dashed; border-color: #CBD6D2; background: #F7F9F8; } .zu-ranks .is-none img { filter: grayscale(1); opacity: .55; }
    .st .zu-ranks h3 { margin: 0; font: 800 17px/1.25 "Manrope", "Open Sans", sans-serif; color: #0F2A22; text-transform: none; } .zu-ranks img { width: 66px; height: 66px; object-fit: contain; } .zu-ranks b { font: 800 18px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .st .zu-ranks p { margin: 0; font-size: 15.5px; line-height: 1.35; color: #33443E; }
    .zu-term { display: flex; align-items: center; gap: 16px; margin: 0 0 16px; padding: 13px 22px; border-radius: 24px; background: #0F2A22; } .zu-term img { width: 38px; height: 38px; } .st .zu-term p { display: flex; flex-wrap: wrap; align-items: baseline; gap: 2px 14px; margin: 0; color: #fff; } .zu-term b { font: 800 26px/1.2 "Manrope", "Open Sans", sans-serif; color: #FFD979; } .zu-term span { font: 600 19px/1.35 "Manrope", "Open Sans", sans-serif; color: #fff; }
    .st .zu-go { display: flex; align-items: center; gap: 20px; margin: 0; font-size: 16.5px; line-height: 1.4; color: #33443E; }
    .zu-list { display: grid; gap: 9px; margin: 0; padding: 0; list-style: none; } .zu-list li { display: flex; align-items: center; gap: 13px; padding: 9px 16px 9px 10px; border-radius: 18px; background: #F4F9F7; font: 700 18px/1.25 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zu-list li.is-mine { background: #DDF6EC; box-shadow: inset 0 0 0 2px #00A47D; } .zu-list img { width: 40px; height: 40px; }
    .zu-ask .is-out { opacity: .55; text-decoration: line-through; } .st .zp-side .zu-ask .zu-why { margin-top: 12px; } .st .zp-side .zu-why.is-no { background: #FFF1D6; color: #4A3000; box-shadow: none; } .st .zu-ask .zp-asks { font-size: 21px; line-height: 1.25; margin-bottom: 12px; }
    .zu-rows { display: grid; gap: 6px; margin: 0 0 10px; } .zu-rows > div { display: flex; align-items: center; justify-content: space-between; gap: 14px; padding: 6px 18px 6px 12px; border-radius: 18px; background: #F4F9F7; animation: zu-in .4s ease; } @keyframes zu-in { from { opacity: 0; transform: translateY(10px); } } .zu-rows .is-all { background: #FFF1C9; } .zu-rows dt { display: flex; align-items: center; gap: 12px; margin: 0; } .zu-rows img { width: 36px; height: 36px; }
    .zu-rows b { display: block; font: 800 17px/1.25 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zu-rows small { display: block; font: 400 15px/1.3 "Open Sans", sans-serif; color: #33443E; } .zu-rows dd { margin: 0; font: 800 23px/1.1 "Manrope", "Open Sans", sans-serif; color: #0F2A22; white-space: nowrap; }
    .st .zu-so { margin: 0 0 10px; font: 700 17px/1.4 "Manrope", "Open Sans", sans-serif; color: #0F2A22; }
    .zu-facts { display: grid; gap: 10px; } .st .zu-facts > p { display: flex; align-items: center; gap: 15px; margin: 0; padding: 12px 18px 12px 14px; border-radius: 22px; background: linear-gradient(170deg, #E6F4FD, #F0FAF5); font-size: 16.5px; line-height: 1.35; color: #33443E; } .zu-facts img { width: 50px; height: 50px; } .zu-facts b { display: block; font: 800 18px/1.25 "Manrope", "Open Sans", sans-serif; color: #0F2A22; }
    .zu-bar { display: block; margin: 0 0 12px; } .zu-bar > span:not(.zp-asks) { display: flex; align-items: center; gap: 14px; } .zu-bar img { width: 52px; height: 52px; } .zu-bar b { font: 800 40px/1.1 "Manrope", "Open Sans", sans-serif; color: #016950; } .zu-bar.is-hours { display: grid; grid-template-columns: minmax(0, 1fr) auto; gap: 2px 14px; align-items: center; } .zu-bar.is-hours b { font-size: 28px; } .zu-bar.is-hours input { grid-column: span 2; } .st .zu-bar .zp-asks { margin: 0; }
    .zu-bar input { -webkit-appearance: none; appearance: none; width: 100%; height: 12px; margin: 16px 0 10px; border-radius: 99px; background: linear-gradient(90deg, #00A47D var(--at), #DCE7E3 var(--at)); cursor: pointer; } .zu-bar input::-webkit-slider-thumb { -webkit-appearance: none; width: 30px; height: 30px; border-radius: 99px; border: 4px solid #fff; background: #00805F; box-shadow: 0 4px 12px rgba(15, 42, 34, .4); } .zu-bar input::-moz-range-thumb { width: 24px; height: 24px; border-radius: 99px; border: 4px solid #fff; background: #00805F; box-shadow: 0 4px 12px rgba(15, 42, 34, .4); }
    .st .zu-eg { margin: 0 0 16px; font-size: 16.5px; color: #33443E; }
    .zu-bars .is-gives i { background: var(--gives); } .zu-bars .is-costs i { background: var(--costs); } .zu-bars i { height: 34px; } .st .zu-left { margin: 0; font: 800 32px/1.15 "Manrope", "Open Sans", sans-serif; color: #016950; } .st .zu-left.is-lost { color: #A63A12; }
    .st .zu-month { margin: 0 0 12px; font: 700 20px/1.35 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zu-month b { font-size: 28px; color: #A63A12; white-space: nowrap; }
    .zu-case > img { width: 96px; height: 96px; margin-bottom: 12px; }
    .zu-rules { padding: 13px 16px; border-radius: 22px; background: #F4F9F7; } .zu-rules > b { font: 800 15.5px/1.3 "Manrope", "Open Sans", sans-serif; color: #016950; } .zu-rules ol, .zu-card ol { display: grid; gap: 7px; margin: 8px 0 0; padding: 0; list-style: none; } .zu-rules li { display: flex; align-items: center; gap: 11px; padding: 6px 12px 6px 7px; border-radius: 14px; font: 700 16px/1.3 "Manrope", "Open Sans", sans-serif; color: #33443E; } .zu-rules li.is-now { background: #fff; box-shadow: inset 0 0 0 2px #00A47D; color: #0F2A22; } .zu-rules em { display: block; font: 400 15px/1.3 "Open Sans", sans-serif; color: #016950; }
    .zu-card { padding: 24px 26px; border-radius: 30px; background: linear-gradient(170deg, #DDF2FF, #E6F8EC 70%); } .st .zu-word { margin: 0 0 14px; padding: 12px 18px; border-radius: 18px; background: #0F2A22; } .zu-word b { display: block; font: 800 21px/1.25 "Manrope", "Open Sans", sans-serif; color: #FFD979; } .zu-word span { font: 600 17px/1.4 "Manrope", "Open Sans", sans-serif; color: #fff; } .zu-card li { display: flex; align-items: center; gap: 12px; font: 700 17px/1.3 "Manrope", "Open Sans", sans-serif; color: #0F2A22; }
    .zu-yours { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; margin: 0 0 14px; } .zu-yours > div { display: flex; flex-direction: column; justify-content: space-between; gap: 4px; padding: 11px 14px; border-radius: 18px; background: #F4F9F7; } .zu-yours dt { font: 600 14.5px/1.3 "Open Sans", sans-serif; color: #33443E; } .zu-yours dd { margin: 0; font: 800 25px/1.1 "Manrope", "Open Sans", sans-serif; color: #0F2A22; }
    .zu-idea { margin: 0 0 12px; padding: 11px 18px; border-radius: 20px; background: #E6F4FD; } .zu-idea b { font: 800 16px/1.3 "Manrope", "Open Sans", sans-serif; color: #0F4C75; } .st .zu-idea p { margin: 2px 0 0; font-size: 16px; line-height: 1.4; color: #14303F; }
    .zu .is-rest .st-choice { min-height: 50px; } .st.zu .is-rest .st-p, .st.zu .is-shoes .st-p { margin-bottom: 10px; } .zu .is-shoes .zu-rules { padding: 10px 14px; } .zu .is-shoes .zu-rules ol { gap: 3px; margin-top: 5px; }
    @media (min-width: 901px) { .zu.is-hybrid .st-part { gap: 9px; } .zu.is-hybrid .zp-desk { min-height: 350px; } .zu.is-hybrid .st-choice { min-height: 46px; } .st.zu.is-hybrid .zp-side .st-h { margin-bottom: 8px; } .st.zu.is-hybrid .zp-side .st-p { margin-bottom: 10px; font-size: 16px; } .zu.is-hybrid .is-nia .zu-rows { gap: 4px; margin-bottom: 7px; } .zu.is-hybrid .is-nia .zu-rows > div { padding-top: 3px; padding-bottom: 3px; } .zu.is-hybrid .is-nia .zu-so { margin-bottom: 5px; } .zu.is-hybrid .is-nia .zp-side .st-p { margin-bottom: 6px; } .zu.is-hybrid .is-nia .st-btn { padding-top: 9px; padding-bottom: 9px; } .is-hybrid .zu-yours dt { font-size: 13px; } .is-hybrid .zu-yours dd { font-size: 20px; } .is-hybrid .zu-yours > div { padding: 7px 12px; } .st.is-hybrid .zu-idea p, .st.zu.is-hybrid .zg-real p { font-size: 15px; } .zu.is-hybrid .zg-buttons { margin-top: 10px; gap: 7px; } .zu.is-hybrid .is-card .st-btn { padding: 8px 14px; font-size: 14.5px; } .is-hybrid .zu-yours, .is-hybrid .zu-idea { margin-bottom: 8px; } }
    .zu.is-hybrid .zv-hy-e { font-size: max(.8em, 12px); } .is-hybrid .zu-steps li { font-size: 13.5px; } .is-hybrid .zu-ranks img { width: 46px; height: 46px; } .is-hybrid .zu-ranks b { font-size: 16px; } .st.is-hybrid .zu-ranks h3 { font-size: 15px; } .st.is-hybrid .zu-ranks p { font-size: 14px; } .is-hybrid .zu-term b { font-size: 21px; } .is-hybrid .zu-term span { font-size: 16px; } .is-hybrid .zu-term { padding: 9px 18px; margin-bottom: 11px; } .st.is-hybrid .zu-foot { font-size: 14.5px; } .st.is-hybrid .zu-ask .zp-asks { font-size: 18px; } .is-hybrid .zu-rows b { font-size: 15.5px; } .is-hybrid .zu-rows small { font-size: 14px; } .is-hybrid .zu-rows > div { padding-top: 6px; padding-bottom: 6px; } .st.is-hybrid .zu-so { font-size: 15.5px; } .is-hybrid .zu-rules li { font-size: 14.5px; } .is-hybrid .zu-card li { font-size: 15.5px; } .is-hybrid .zu-card { padding: 18px 20px; } .st.is-hybrid .zu-left { font-size: 25px; }
    @media (max-width: 900px) {
        .zu .st-part { gap: 11px; justify-content: flex-start; } .zu .zp-desk { flex: none; min-height: 0; } .zu-two { grid-template-columns: minmax(0, 1fr); gap: 14px; } .zu-steps { gap: 8px; } .zu-steps ol { gap: 3px; justify-content: flex-end; min-width: 0; } .zu-steps li { flex: none; gap: 6px; padding: 2px; font-size: 13.5px; } .zu-steps i { width: 22px; height: 22px; font-size: 12.5px; } .zu-steps li span { display: none; } .zu-steps li.is-now { padding-right: 10px; } .zu-steps li.is-now span { display: inline; } .zu-back { flex: none; padding: 5px 9px; font-size: 13.5px; }
        .st .zu-foot { justify-content: flex-start; border-radius: 16px; padding: 8px 12px; font-size: 14.5px; } .zu-ranks { grid-template-columns: minmax(0, 1fr); gap: 7px; margin-bottom: 11px; } .zu-ranks section { display: grid; grid-template-columns: 44px minmax(0, 1fr); gap: 0 11px; padding: 7px 12px; border-radius: 18px; text-align: left; } .zu-ranks img, .is-hybrid .zu-ranks img { width: 42px; height: 42px; grid-row: 1 / 4; } .st .zu-ranks h3 { grid-column: 2; grid-row: 1; font-size: 14px; } .zu-ranks b { grid-column: 2; font-size: 16px; } .st .zu-ranks p { grid-column: 2; font-size: 14px; }
        .zu-term { gap: 11px; padding: 10px 14px; border-radius: 18px; margin-bottom: 11px; } .zu-term b { font-size: 19px; } .zu-term span { font-size: 15.5px; } .st .zu-go { flex-direction: column-reverse; align-items: flex-start; gap: 9px; font-size: 15px; } .zu-list { gap: 5px; } .zu-list li { padding: 5px 12px 5px 7px; font-size: 16px; } .zu-list img { width: 30px; height: 30px; } .st .zu-ask .zp-asks { font-size: 18px; margin-bottom: 9px; }
        .zu-rows > div { padding: 7px 12px 7px 9px; gap: 9px; } .zu-rows img { width: 30px; height: 30px; } .zu-rows b { font-size: 15.5px; } .zu-rows small { font-size: 14px; } .zu-rows dd { font-size: 18px; } .st .zu-so { font-size: 15.5px; } .st .zu-facts > p { padding: 8px 12px; font-size: 15px; } .zu-facts img { width: 38px; height: 38px; } .zu-facts b { font-size: 16px; } .zu-bar b { font-size: 32px; } .zu-bar img { width: 42px; height: 42px; } .st .zu-left { font-size: 25px; } .st .zu-month { font-size: 17px; } .zu-month b { font-size: 23px; }
        .zu-case { display: grid; grid-template-columns: 50px minmax(0, 1fr); gap: 0 12px; align-items: center; } .zu-case > img { width: 50px; height: 50px; margin: 0; } .zu-case .st-p { grid-column: span 2; } .zu-rules { padding: 9px 11px; border-radius: 18px; } .zu-rules li { padding: 4px 8px 4px 5px; font-size: 15px; } .zu-rules ol { gap: 3px; margin-top: 4px; } .zu-card { padding: 16px; border-radius: 22px; } .zu-card li { font-size: 16px; } .zu-yours { gap: 7px; } .zu-yours > div { padding: 8px 10px; } .zu-yours dt { font-size: 13px; } .zu-yours dd { font-size: 20px; }
    }
    @media (prefers-reduced-motion: reduce) { .zu-rows > div { animation: none; } }
</style>
<script>
    window.zuCost = function (cfg) {
        const order = Object.values(cfg.steps).flat(), steps = Object.values(cfg.steps);
        const pictures = { start: 'start', pick: 'start', nia: 'stall', fun: 'work', worth: 'work', cost: 'work', rest: 'rest' };
        const fresh = () => ({ screen: 'start', been: [], first: null, second: null, lines: { nia: 0, hour: 0 }, taken: {}, fun: cfg.fun[0], value: cfg.max, often: 1, ask: 0 });

        return {
            ...zpDesk(cfg), ...fresh(),
            /** The next screen; the ones before stay as they were, to go back to them. */
            go() { this.been.push(this.screen); this.screen = order[order.indexOf(this.screen) + 1]; if (this.screen === 'card') zgPiece('end'); this.settle(); },
            /** One screen back, or to the one that is said. The second plan is chosen again, and so is the third question. */
            back(to = null) {
                if (!to && this.screen === 'pick' && this.first) { this.first = null; return this.settle(); }
                if (!to && this.screen === 'shoes' && this.ask) { this.ask--; return this.settle(); }
                do { this.screen = this.been.pop(); } while (to && this.screen !== to);
                if (this.screen === 'pick') this.first = this.second = null;
                if (this.screen === 'worth') delete this.taken.cost;
                this.settle();
            },
            again() { Object.assign(this, fresh()); this.settle(); },
            step() { return steps.findIndex((some) => some.includes(this.screen)); },
            picture() { return pictures[this.screen]; },
            /** The term is at the foot of the page from the moment it has come up. */
            known() { return !['start', 'pick', 'name', 'card'].includes(this.screen); },
            put(key) { return this.say(key, { value: zgZeds(this.value) }); },

            plan(one) { if (!this.first) { this.first = one; this.settle(); } else { this.second = one; this.go(); } },
            ranks() { return [this.first, this.second, cfg.plans.find((one) => ![this.first, this.second].includes(one))]; },

            /** An example, one line more each time; after the third, the next screen. */
            line(which) { if (this.lines[which] > 2) this.go(); else this.lines[which]++; },

            /** The keyboard stays in the activity, and on a phone what has just been explained comes into sight. */
            answer(ask, option) {
                this.taken[ask] = [...(this.taken[ask] ?? []), option];
                const side = this.$refs.side;
                this.$nextTick(() => { side.focus({ preventScroll: true }); document.getElementById('zu-' + ask)?.closest('.zu-ask').parentElement.scrollIntoView({ block: 'nearest' }); });
            },
            took(ask, option) { return (this.taken[ask] ?? []).includes(option); },
            last(ask) { return (this.taken[ask] ?? []).slice(-1)[0]; },
            right(ask) { return this.took(ask, cfg.asks[ask][1]); },
            turn() { return this.right('shoes' + this.ask) ? null : this.ask; },

            left() { return this.value - cfg.hour; },
            share(amount) { return 72 * amount / Math.max(this.value, cfg.hour); },
            /** What goes in a month, to the nearest ten: the weeks of a month are not a whole number either. */
            month() { return Math.round(-this.left() * this.often * cfg.weeks / 10) * 10; },
        };
    };
</script>
@endsection
