@extends('layouts.profile')

@section('title', __('learning.names.game-pact'))
@section('no_page_back', '1')

{{-- The pact (Student\HolistonomyController, App\Support\Pact, public/asset/front/js/pact.js): the prisoner's dilemma
     with two cafés. On the left always the picture; on the right the month, how the till looks and one thing at a
     time: what happens, what somebody says or what there is to decide. Nothing on the screen says who Otto is or how
     much each thing is worth until the end, that tells it in six screens: how it ended, who Otto was, what really
     happened, the numbers, three ideas for the student's level and who paid for the pact. Getting to the last one is
     the activity; there is no mark for winning, because luck and cheating sometimes win. --}}
@section('content')
@include('partials.story')
@php
    $t = fn ($key, $with = []) => __('game_pact.' . $key, $with);
    $pays = \App\Support\Pact::RULES['pays'];
    [$from, $link] = \App\Support\Pact::SOURCE;
@endphp
<div class="st zp{{ \App\Support\Hybrid::on() ? ' is-hybrid' : '' }}" x-data="zpPact(@js($game))">
    @include('education.holistonomy._shell')
    <section class="st-part"><div class="zp-desk" :class="['is-' + screen, view && 'is-month']">
        <figure class="zp-pic" x-show="picture()">
            <img src="{{ $game['pictures']['street']['src'] }}" alt="{{ $game['pictures']['street']['alt'] }}" width="1280" height="720" x-show="picture() === 'street'">
            <template x-for="one in [picture()].filter(name => name && name !== 'street')" :key="one"><img :src="cfg.pictures[one].src" :alt="cfg.pictures[one].alt" width="1280" height="720"></template>
            {{-- the board and the drawer of the night can be tapped too --}}
            <template x-if="screen === 'decide'"><span>
                <button type="button" class="zp-spot is-keep" :class="{ 'is-hot': hot === 'keep' }" tabindex="-1" aria-hidden="true" @mouseenter="hot = 'keep'" @mouseleave="hot = null" @click="play('keep')"></button>
                <button type="button" class="zp-spot is-cheat" :class="{ 'is-hot': hot === 'cheat' }" tabindex="-1" aria-hidden="true" @mouseenter="hot = 'cheat'" @mouseleave="hot = null" @click="play('cheat')"></button>
            </span></template>
        </figure>

        <div class="zp-side" x-ref="side" tabindex="-1">
            <div x-show="screen === 'start'">
                <h2 class="st-h zp-big">{{ $t('start') }}</h2>
                <p class="st-p">{{ $t('start_sub') }}</p>
                <button type="button" class="st-btn" @click="begin()">{{ $t('start_go') }}</button>
            </div>

            {{-- a month: what happens, what somebody says or what there is to decide --}}
            <template x-if="view"><div>
                <div class="zp-now">
                    <b x-html="say('month', { n: number() })"></b>
                    <span class="zp-till"><template x-for="one in [till()]" :key="one"><img class="zg-news" :src="cfg.tills[one]" alt=""></template><span x-html="say('till.' + till())"></span></span>
                </div>
                <template x-if="view.says"><div class="zp-says"><b x-html="say('people.' + view.says[0])"></b><p x-html="say(view.says[1])"></p></div></template>
                <template x-if="view.title"><h2 class="st-h" x-html="say(view.title)"></h2></template>
                <template x-if="view.did"><p class="zp-did"><img :src="cfg.icons[view.did]" alt=""><span x-html="say('did.' + view.did)"></span></p></template>
                <template x-if="view.asks"><p class="zp-asks" x-html="say(view.asks)"></p></template>
                <template x-if="view.picks"><div class="zp-picks"><template x-for="one in view.picks" :key="one.text">
                    <button type="button" class="st-choice" @click="one.go()" @mouseenter="hot = one.icon" @mouseleave="hot = null" @focus="hot = one.icon" @blur="hot = null">
                        <img :src="cfg.icons[one.icon]" alt=""><span><span x-html="say(one.text)"></span><template x-if="one.sub"><small x-html="say(one.sub)"></small></template></span>
                    </button>
                </template></div></template>
                <template x-if="view.note"><p class="st-note" x-html="say(view.note)"></p></template>
                <template x-if="view.next"><button type="button" class="st-btn" @click="view.next[1]()" x-html="say(view.next[0], view.next[2])"></button></template>
            </div></template>

            {{-- how it ended, and what two cafés that always keep the pact would have --}}
            <template x-if="screen === 'end'"><div>
                <h2 class="st-h zp-big" x-html="say('ends.' + game.end)"></h2>
                <p class="st-p" x-html="say('ends_say.' + game.end)"></p>
                <dl class="zp-bars">
                    <div><dt x-html="say('after', { n: game.months.length })"></dt><dd><i :style="`width: ${share(left())}%`"></i><b x-text="zgZeds(left())"></b></dd></div>
                    <div class="is-both"><dt x-html="say('both_kept')"></dt><dd><i :style="`width: ${share(together())}%`"></i><b x-text="zgZeds(together())"></b></dd></div>
                </dl>
                <button type="button" class="st-btn" @click="go('who')">{{ $t('see_otto') }}</button>
            </div></template>

            <template x-if="screen === 'who'"><div>
                <h2 class="st-h zp-big" x-html="say('minds.' + game.mind)"></h2>
                <p class="st-p" x-html="say('minds_how.' + game.mind)"></p>
                <template x-if="['fair', 'grudge'].includes(game.mind)"><p class="st-p">{{ $t('tempted') }}</p></template>
                <p class="st-answer" x-html="say('minds_teach.' + game.mind)"></p>
                <template x-if="guesses().length"><p class="zp-guessed" x-html="say('guessed', { n: guesses().filter(month => month.guess === month.other).length, all: guesses().length })"></p></template>
                <button type="button" class="st-btn" @click="go('story')">{{ $t('see_story') }}</button>
            </div></template>

            <template x-if="screen === 'story'"><div>
                <h2 class="st-h">{{ $t('story') }}</h2>
                <div class="zp-scroll"><table class="zp-months">
                    <thead><tr><td></td><template x-for="month in game.months" :key="month.n"><th scope="col"><span aria-hidden="true" x-text="month.n"></span><span class="sr-only" x-html="say('month', { n: month.n })"></span></th></template></tr></thead>
                    <tbody>
                        <template x-for="who in ['you', 'other']" :key="who"><tr>
                            <th scope="row" x-html="say('rows.' + who)"></th>
                            <template x-for="month in game.months" :key="month.n"><td><img :class="'is-' + month[who]" :src="cfg.icons[month[who]]" :alt="plain('legend.' + month[who])"></td></template>
                        </tr></template>
                        <tr class="is-more"><td></td><template x-for="month in game.months" :key="month.n"><td><template x-if="month.bad"><img :src="cfg.icons.bad" :alt="plain('legend.bad')"></template><template x-if="month.fine"><img :src="cfg.icons.fine" :alt="plain('legend.fine')"></template></td></template></tr>
                    </tbody>
                </table></div>
                <p class="zp-legend" aria-hidden="true">@foreach (['keep', 'cheat', 'bad', 'fine'] as $one)<span x-show="shown('{{ $one }}')"><img class="is-{{ $one }}" src="{{ $game['icons'][$one] }}" alt=""><span>{{ $t('legend.' . $one) }}</span></span>@endforeach</p>
                <ul class="zp-notes"><template x-for="one in notes()" :key="one[0]"><li x-html="say('notes.' + one[0], { n: one[1] })"></li></template></ul>
                <button type="button" class="st-btn" @click="go('numbers')">{{ $t('see_numbers') }}</button>
            </div></template>

            <template x-if="screen === 'numbers'"><div class="zp-both">
                <table class="zp-matrix">
                    <caption>{{ $t($game['matrix'] ? 'table_matrix' : 'table') }}</caption>
                    <thead><tr><td></td>@foreach (['keep', 'cheat'] as $other)<th scope="col"><img src="{{ $game['icons'][$other] }}" alt="">{{ $t("cols.$other") }}</th>@endforeach</tr></thead>
                    <tbody>@foreach (['keep', 'cheat'] as $you)<tr>
                        <th scope="row"><img src="{{ $game['icons'][$you] }}" alt="">{{ $t("cells.$you") }}</th>
                        @foreach (['keep', 'cheat'] as $other)
                            @php $cell = $you . '_' . $other; @endphp
                            <td :class="{ 'is-lit': lit('{{ $cell }}') }">@foreach (['you', 'other'] as $i => $who)<span :class="{ 'is-lit': lit('{{ $cell }}', {{ $i }}) }"><small>{{ $t("rows.$who") }}</small><b @class(['is-less' => $pays[$cell][$i] < 0])>{{ \App\Support\Pact::signed($pays[$cell][$i]) }}</b></span>@endforeach</td>
                        @endforeach
                    </tr>@endforeach</tbody>
                </table>
                <div>
                    <h2 class="st-h">{{ $t('numbers') }}</h2>
                    <template x-for="one in [steps[step]]" :key="one"><p class="st-p zp-step" x-html="say('steps.' + one)"></p></template>
                    <p class="zp-dots" aria-hidden="true"><template x-for="(one, i) in steps" :key="one"><i :class="{ 'is-on': i <= step }"></i></template></p>
                    <button type="button" class="st-btn" @click="step + 1 < steps.length ? step++ : go('terms')"><span x-show="step + 1 < steps.length">{{ __('learning.next') }}</span><span x-show="step + 1 === steps.length">{{ $t('see_terms') }}</span></button>
                </div>
            </div></template>

            <template x-if="screen === 'terms'"><div>
                <h2 class="st-h">{{ $t('see_terms') }}</h2>
                <div class="zp-terms">@foreach ($game['terms'] as $one)<div><img src="{{ $game['icons'][$one] }}" alt=""><b>{{ $t("terms.$one") }}</b><p x-html="say('terms_say.{{ $one }}')"></p></div>@endforeach</div>
                <button type="button" class="st-btn" @click="go('victim')">{{ $t('go') }}</button>
            </div></template>

            <template x-if="screen === 'victim'"><div>
                <h2 class="st-h">{{ $t('victim') }}</h2>
                <div class="zp-picks zp-picks--row">@foreach (['you', 'other', 'customers'] as $one)<button type="button" class="st-choice" :class="{ 'is-right': chosen && '{{ $one }}' === 'customers', 'is-picked': chosen === '{{ $one }}' }" :disabled="chosen !== null" @click="chosen = '{{ $one }}'; settle()"><img src="{{ $game['icons'][$one] }}" alt=""><span>{{ $t("victims.$one") }}</span></button>@endforeach</div>
                <template x-if="chosen"><div role="status">
                    <p class="st-p">{{ $t('victim_says') }}</p>
                    <div class="zg-real"><b>{{ __('learning.really') }}</b><p>{{ $t('real') }}</p><a href="{{ $link }}" target="_blank" rel="noopener">{{ __('learning.source') }}: {{ $from }}</a></div>
                    <button type="button" class="st-btn" @click="go('change')">{{ $t('go') }}</button>
                </div></template>
            </div></template>

            <template x-if="screen === 'change'"><div>
                <h2 class="st-h">{{ $t('differently') }}</h2>
                <div class="zp-picks zp-picks--two">@foreach (['keep', 'ask', 'confess', 'doubt'] as $one)<button type="button" class="st-choice" :class="{ 'is-right': chosen === '{{ $one }}' }" :aria-pressed="chosen === '{{ $one }}'" @click="chosen = '{{ $one }}'"><img src="{{ $game['icons'][$one] }}" alt=""><span>{{ $t("changes.$one") }}</span></button>@endforeach</div>
                <template x-if="chosen"><p class="st-answer" role="status" x-html="say('changes_say.' + chosen)"></p></template>
                <div class="zg-buttons">
                    <button type="button" class="st-btn" @click="begin()">{{ $t('again') }}</button>
                    <a class="st-btn st-btn--soft" href="{{ route('holistonomy.index') }}">{{ __('learning.back') }}</a>
                </div>
            </div></template>
        </div>
    </div></section>
</div>
<style>
    .zp-desk { display: grid; grid-template-columns: minmax(0, 1.34fr) minmax(0, 1fr); gap: 32px; align-items: center; width: 100%; min-height: 430px; } .zp-desk.is-story, .zp-desk.is-numbers, .zp-desk.is-terms { grid-template-columns: minmax(0, 1fr); } .zp-desk.is-victim, .zp-desk.is-change, .zp-desk.is-who { grid-template-columns: minmax(0, 1fr) minmax(0, 1.06fr); }
    .zp-desk.is-month { align-items: start; align-content: center; } .zp-side { min-width: 0; outline: none; } .zp-side .sr-only { position: absolute; width: 1px; height: 1px; overflow: hidden; clip-path: inset(50%); }
    .zp-pic { position: relative; margin: 0; border-radius: 28px; overflow: hidden; background: #DDEBE7; box-shadow: 0 24px 48px -28px rgba(15, 42, 34, .6); } .zp-pic img { display: block; width: 100%; height: auto; aspect-ratio: 16 / 9; object-fit: cover; animation: zp-in .45s ease; } @keyframes zp-in { from { opacity: 0; transform: scale(1.03); } }
    .zp-spot { position: absolute; padding: 0; border: 4px solid transparent; border-radius: 18px; background: none; cursor: pointer; transition: .2s; } .zp-spot.is-hot { border-color: #FFD166; box-shadow: 0 0 34px 6px rgba(255, 209, 102, .55), inset 0 0 30px rgba(255, 209, 102, .35); } .zp-spot.is-keep { left: 20.5%; top: 30%; width: 22%; height: 30%; } .zp-spot.is-cheat { left: 57.5%; top: 67%; width: 35%; height: 30%; }
    .st .zp-big { margin: 0 0 12px; font-size: 38px; line-height: 1.12; } .st .zp-side .st-h { margin: 0 0 12px; } .st .zp-side .st-h:not(.zp-big) { font-size: 27px; line-height: 1.18; } .st .zp-side .st-p { margin: 0 0 16px; font-size: 18px; line-height: 1.45; }
    .zp-now { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 16px; font: 800 16px/1.2 "Manrope", "Open Sans", sans-serif; } .zp-now > b { padding: 8px 18px; border-radius: 99px; background: #0F2A22; color: #fff; font: inherit; white-space: nowrap; }
    .zp-till { display: inline-flex; align-items: center; gap: 8px; color: #0F2A22; } .zp-till img { width: 62px; height: 62px; margin: -8px 0; object-fit: contain; }
    .zp-says { position: relative; margin-bottom: 18px; padding: 18px 22px; border-radius: 24px; background: #fff; border: 2px solid #D9E4E0; box-shadow: 0 18px 34px -26px rgba(15, 42, 34, .7); } .zp-says::before { content: ""; position: absolute; left: -11px; top: 34px; width: 18px; height: 18px; background: #fff; border: solid #D9E4E0; border-width: 0 0 2px 2px; transform: rotate(45deg); }
    .zp-says > b { font: 800 14px/1.3 "Manrope", "Open Sans", sans-serif; color: #016950; } .st .zp-says p { margin: 4px 0 0; font: 700 20px/1.38 "Manrope", "Open Sans", sans-serif; color: #0F2A22; text-wrap: pretty; }
    .st .zp-did { display: flex; align-items: center; gap: 10px; margin: -2px 0 14px; font-size: 16px; line-height: 1.35; color: #33443E; } .zp-did img { width: 28px; height: 28px; } .st .zp-asks { margin: 0 0 9px; font: 800 17px/1.3 "Manrope", "Open Sans", sans-serif; color: #0F2A22; }
    .zp-picks { display: grid; gap: 9px; } .zp-picks .st-choice { width: 100%; min-height: 58px; } .zp-picks .st-choice img { width: 36px; height: 36px; object-fit: contain; } .zp-picks .st-choice > span { min-width: 0; } .zp-picks small { display: block; margin-top: 1px; font: 600 14px/1.3 "Open Sans", sans-serif; color: #44564F; }
    .zp-picks--row { grid-template-columns: repeat(3, minmax(0, 1fr)); margin-bottom: 14px; } .zp-picks--row .st-choice { padding: 8px 12px; gap: 9px; font-size: 16px; } .zp-picks--two { grid-template-columns: 1fr 1fr; } .zp-picks--two .st-choice { padding: 8px 13px; gap: 11px; font-size: 16px; } .st .zp-side .st-note { margin-top: 12px; }
    .zp-bars { display: grid; gap: 12px; margin: 0 0 20px; } .zp-bars dt { margin-bottom: 4px; font: 700 15px/1.3 "Open Sans", sans-serif; color: #33443E; } .zp-bars dd { display: flex; align-items: center; gap: 10px; margin: 0; } .zp-bars i { min-width: 6px; height: 26px; border-radius: 8px; background: #00A47D; transition: width .8s cubic-bezier(.2, .8, .2, 1); } .zp-bars .is-both i { background: #A9C4BB; } .zp-bars dd b { font: 800 20px/1 "Manrope", "Open Sans", sans-serif; color: #0F2A22; white-space: nowrap; }
    .st .zp-side .st-answer { margin: 0 0 14px; } .st .zp-guessed { margin: 0 0 16px; font: 700 16px/1.4 "Manrope", "Open Sans", sans-serif; color: #0F2A22; }
    .zp-scroll { overflow-x: auto; } .zp-months { width: 100%; border-collapse: separate; border-spacing: 6px; table-layout: fixed; } .zp-months thead td, .zp-months tbody th, .zp-months .is-more td:first-child { width: 92px; } .zp-months th { font: 800 16px/1.2 "Manrope", "Open Sans", sans-serif; color: #44564F; text-align: center; } .zp-months tbody th { text-align: left; color: #0F2A22; font-size: 18px; } .zp-months tbody tr:not(.is-more) td { height: 66px; border-radius: 18px; background: #F1F6F4; text-align: center; } .zp-months .is-more td { height: 38px; text-align: center; }
    .zp-months img { display: inline-block; width: 46px; height: 46px; padding: 6px; object-fit: contain; border-radius: 99px; } .zp-months .is-more img { width: 34px; height: 34px; padding: 2px; } img.is-keep { background: #CDEFE2; } img.is-cheat { background: #FFD9CC; }
    .st .zp-legend { display: flex; flex-wrap: wrap; gap: 8px 22px; margin: 4px 0 14px; font-size: 15px; line-height: 1.3; color: #33443E; } .zp-legend > span { display: inline-flex; align-items: center; gap: 8px; } .zp-legend img { width: 28px; height: 28px; padding: 3px; object-fit: contain; border-radius: 99px; }
    .zp-notes { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 12px; margin: 0 0 20px; padding: 0; list-style: none; } .zp-notes li { padding: 11px 16px; border-radius: 14px; background: #FFF7E2; font: 700 16px/1.35 "Manrope", "Open Sans", sans-serif; color: #2B2412; }
    .zp-both { display: grid; grid-template-columns: minmax(0, 1.25fr) minmax(0, 1fr); gap: 40px; align-items: center; } .zp-matrix { width: 100%; border-collapse: separate; border-spacing: 8px; table-layout: fixed; } .zp-matrix caption { caption-side: top; padding: 0 0 6px 8px; font: 700 15px/1.3 "Open Sans", sans-serif; color: #44564F; text-align: left; }
    .zp-matrix th { font: 800 15.5px/1.25 "Manrope", "Open Sans", sans-serif; color: #0F2A22; text-align: center; } .zp-matrix th img { display: block; width: 34px; height: 34px; margin: 0 auto 4px; object-fit: contain; } .zp-matrix tbody td { height: 124px; border: 3px solid #E3ECE9; border-radius: 22px; background: #fff; text-align: center; transition: .3s; } .zp-matrix td > span { display: inline-block; min-width: 68px; padding: 6px 4px; border-radius: 16px; opacity: .55; transition: .3s; } .zp-matrix td > span.is-lit { background: #FFF1C9; opacity: 1; transform: scale(1.1); } .zp-matrix tbody td.is-lit { border-color: #F2C86A; }
    .zp-matrix small { display: block; font: 700 14px/1.2 "Open Sans", sans-serif; color: #33443E; } .zp-matrix td b { font: 800 28px/1.2 "Manrope", "Open Sans", sans-serif; color: #016950; } .zp-matrix td b.is-less { color: #B3380F; }
    .st .zp-side .zp-step { min-height: 104px; font-size: 20px; line-height: 1.42; color: #0F2A22; animation: zp-in .4s ease; } .zp-dots { display: flex; gap: 7px; margin: 0 0 16px; } .zp-dots i { width: 11px; height: 11px; border-radius: 99px; background: #CADBD5; transition: .3s; } .zp-dots .is-on { background: #00A47D; }
    .zp-terms { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; margin: 6px 0 22px; } .zp-terms > div { padding: 24px 22px; border-radius: 28px; background: linear-gradient(170deg, #E6F4FD, #F0FAF5); } .zp-terms img { width: 66px; height: 66px; object-fit: contain; } .zp-terms b { display: block; margin: 12px 0 6px; font: 800 21px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .st .zp-terms p { margin: 0; font-size: 17px; line-height: 1.45; color: #33443E; }
    .st .is-victim .st-p { font-size: 16.5px; line-height: 1.42; margin-bottom: 12px; } .is-victim .zg-real { margin-bottom: 14px; padding: 11px 16px; } .st .is-victim .zg-real p { font-size: 15px; line-height: 1.4; } .zp-side .zg-buttons { margin-top: 18px; } .st .is-change .zp-side .st-answer { margin-top: 16px; }
    .st.is-hybrid .zp-big { font-size: 29px; } .st.is-hybrid .zp-side .st-h:not(.zp-big) { font-size: 22px; } .st.is-hybrid .zp-side .st-p, .st.is-hybrid .zp-says p { font-size: 17px; } .is-hybrid .zp-picks .st-choice { min-height: 52px; padding: 6px 14px; font-size: 15.5px; } .st.is-hybrid .zp-side .zp-step { font-size: 18px; } .st.is-hybrid .zp-terms p { font-size: 16px; } .is-hybrid .zp-matrix th { font-size: 14px; } .is-hybrid .zp-matrix tbody td { height: 104px; } .st.is-hybrid .zp-notes li { font-size: 15px; }
    @media (max-width: 900px) {
        .zp-desk, .zp-desk.is-victim, .zp-desk.is-change, .zp-desk.is-who { grid-template-columns: minmax(0, 1fr); gap: 14px; min-height: 0; } .zp-pic { border-radius: 20px; } .st .zp-big { font-size: 27px; } .st .zp-side .st-h:not(.zp-big) { font-size: 21px; margin-bottom: 9px; } .st .zp-side .st-p { font-size: 16px; margin-bottom: 12px; }
        .zp-now { margin-bottom: 11px; font-size: 15px; } .zp-now > b { padding: 6px 14px; } .zp-till img { width: 50px; height: 50px; } .zp-says { margin-bottom: 12px; padding: 13px 16px; } .zp-says::before { left: 30px; top: -11px; border-width: 2px 0 0 2px; } .st .zp-says p { font-size: 17px; }
        .zp-picks .st-choice { min-height: 52px; padding: 7px 12px; } .zp-picks--row .st-choice { flex-direction: column; gap: 4px; font-size: 14px; text-align: center; } .zp-picks--two .st-choice { font-size: 15px; }
        .zp-both { grid-template-columns: minmax(0, 1fr); gap: 12px; } .zp-matrix { border-spacing: 5px; } .zp-matrix th { font-size: 13px; } .zp-matrix th img { width: 26px; height: 26px; } .zp-matrix tbody td { height: 84px; border-radius: 16px; } .zp-matrix td > span { min-width: 44px; } .zp-matrix td b { font-size: 21px; } .zp-matrix small { font-size: 13px; } .st .zp-side .zp-step { min-height: 88px; font-size: 17px; }
        .zp-terms { grid-template-columns: 1fr; gap: 10px; margin-bottom: 14px; } .zp-terms > div { display: grid; grid-template-columns: 46px 1fr; column-gap: 14px; padding: 13px 16px; border-radius: 20px; } .zp-terms img { width: 46px; height: 46px; grid-row: span 2; } .zp-terms b { margin: 0 0 2px; font-size: 17px; } .st .zp-terms p { font-size: 15px; }
        .zp-months { border-spacing: 3px; min-width: 330px; } .zp-months thead td, .zp-months tbody th, .zp-months .is-more td:first-child { width: 42px; } .zp-months tbody th { font-size: 14px; } .zp-months tbody tr:not(.is-more) td { height: 46px; border-radius: 10px; } .zp-months img { width: 28px; height: 28px; padding: 3px; } .zp-months .is-more img { width: 24px; height: 24px; } .st .zp-legend { gap: 6px 14px; font-size: 14px; } .zp-notes { gap: 7px; margin-bottom: 14px; } .zp-notes li { padding: 8px 12px; font-size: 15px; }
    }
    @media (prefers-reduced-motion: reduce) { .zp-pic img, .st .zp-side .zp-step { animation: none; } .zp-bars i { transition: none; } }
</style>
<script src="{{ asset('asset/front/js/pact.js') }}?v={{ filemtime(public_path('asset/front/js/pact.js')) }}"></script>
<script>
    window.zpPact = function (cfg) {
        const pact = window.PactGame;

        /** The screens of a month: [picture, who says what, what it is about, what there is to choose, the button to go on]. */
        const month = {
            deal() { return { picture: 'deal', says: ['otto', 'deal'], next: ['deal_go', () => this.go(this.told ? 'decide' : 'advice')] }; },
            advice() { this.told = true; return { picture: 'mother', says: ['mother', 'advice'], next: ['go', () => this.go('decide')] }; },
            guess() { return { picture: 'otto', title: 'guess', picks: ['keep', 'cheat'].map((what) => ({ icon: what, text: 'guess_' + what, go: () => { this.guess = what; this.go('decide'); } })) }; },
            decide() { return { picture: 'secret', title: 'decide', note: 'unseen', picks: ['keep', 'cheat'].map((what) => ({ icon: what, text: what, go: () => this.play(what) })) }; },
            result() { const now = this.now(); return { picture: now.look, title: 'look.' + now.look, did: now.you, ...(now.fine ? { next: ['go', () => this.go('visit')] } : this.after(now)) }; },
            visit() { return { picture: 'inspector', says: ['inspector', 'fine'], next: this.game.end ? this.finish() : ['go', () => this.go(this.now().look === 'weak' ? 'ask' : 'talk')] }; },
            ask() { return { picture: 'weak', title: 'look.weak', picks: this.clues() }; },
            clue() { const now = this.now(); return { picture: now.clue, says: [now.clue, `heard.${now.clue}_${now.heard ? 'yes' : 'no'}`], ...(this.game.end ? { next: this.finish() } : { asks: 'talk', picks: this.words() }) }; },
            talk() { return { picture: 'otto', title: 'talk', picks: this.words() }; },
            reply() {
                const now = this.now(), says = now.talk !== 'accuse' ? now.talk : now.admits ? 'admits' : now.look === 'weak' ? 'denies' : 'denies_calm';
                return { picture: 'otto', says: ['otto', 'answers.' + says], next: ['next_month', () => this.next(), { n: now.n + 1 }] };
            },
        };

        return {
            cfg, screen: 'start', view: null, game: null, guess: null, told: false, hot: null, chosen: null, step: 0, steps: ['kept', 'cheated', 'both', 'name', 'again'],
            init() { addEventListener('load', () => Object.values(cfg.pictures).forEach((one) => { new Image().src = one.src; })); },
            /** A text of the game, with its values. */
            say(key, values = {}) { return Object.entries(values).reduce((text, [name, value]) => text.replaceAll('#' + name, value), cfg.texts[key] ?? ''); },
            plain(key) { const box = document.createElement('div'); box.innerHTML = this.say(key); return box.textContent; },
            picture() { return this.view?.picture ?? { start: 'street', end: this.game?.end, who: 'otto', victim: 'street', change: this.game?.end }[this.screen]; },
            begin() { this.game = pact.start(cfg.rules); this.guess = null; this.go('deal'); },
            go(screen) {
                this.screen = screen; this.hot = null; this.chosen = null; this.step = 0;
                this.view = month[screen]?.call(this) ?? null;
                if (screen === 'change') zgPiece('end');
                this.settle();
            },
            /** The keyboard goes on from what has just come up. */
            settle() { const side = this.$refs.side; this.$nextTick(() => { side.focus({ preventScroll: true }); if (innerWidth < 900) document.querySelector('.zv-main')?.scrollTo({ top: 0 }); }); },

            now() { return this.game.months[this.game.months.length - 1]; },
            number() { return this.game.months.length + (['deal', 'advice', 'guess', 'decide'].includes(this.screen) ? 1 : 0); },
            till() { return pact.till(this.game); },
            next() { this.guess = null; this.go(cfg.rules.guesses.includes(this.game.months.length + 1) ? 'guess' : 'decide'); },
            play(what) { pact.decide(this.game, what, this.guess); this.go('result'); },
            finish() { return ['see_end', () => this.go('end')]; },
            after(now) { return this.game.end ? { next: this.finish() } : now.look === 'weak' ? { picks: this.clues() } : { asks: 'talk', picks: this.words() }; },
            clues() {
                const ask = (who) => () => { pact.ask(this.game, who); this.go('clue'); };
                return [{ icon: 'mother', text: 'ask.mother', sub: 'ask_sub.mother', go: ask('mother') }, { icon: 'spy', text: 'ask.spy', sub: 'ask_sub.spy', go: ask('spy') }, { icon: 'none', text: 'ask.none', go: () => this.go('talk') }];
            },
            words() { return ['accuse', 'pass', ...(this.now().you === 'cheat' ? ['confess'] : [])].map((what) => ({ icon: what, text: 'say.' + what, go: () => { pact.talk(this.game, what); this.go('reply'); } })); },

            left() { return Math.max(0, this.game.you); },
            together() { return pact.together(this.game); },
            share(zeds) { return 78 * zeds / Math.max(1, this.left(), this.together()); },
            guesses() { return this.game.months.filter((one) => one.guess); },
            shown(what) { return this.game.months.some((one) => one[what] || one.you === what || one.other === what); },
            /** What wasn't as it looked: the first of each kind, three at most. */
            notes() {
                const kinds = {
                    wrong: (one) => one.talk === 'accuse' && one.other === 'keep',
                    lied: (one) => one.talk === 'accuse' && one.other === 'cheat' && !one.admits,
                    mother: (one) => one.clue === 'mother' && one.heard !== (one.other === 'cheat'),
                    luck: (one) => one.look === 'weak' && one.you === 'keep' && one.other === 'keep',
                    unseen: (one) => one.talk === 'pass' && one.you === 'keep' && one.other === 'cheat',
                };
                const found = Object.entries(kinds).map(([kind, is]) => [kind, this.game.months.find(is)?.n]).filter(([, n]) => n).slice(0, 3).sort((a, b) => a[1] - b[1]);
                return found.length ? found : [['none', 0]];
            },
            /** The boxes of the table each step is about; with who, 0 the student and 1 Otto, their number in it. */
            lit(cell, who = null) {
                const on = { kept: { keep_keep: [0], cheat_keep: [0] }, cheated: { keep_cheat: [0], cheat_cheat: [0] }, both: { cheat_cheat: [0, 1] }, name: { keep_keep: [0, 1], cheat_cheat: [0, 1] }, again: { keep_keep: [0, 1] } }[this.steps[this.step]][cell];
                return !!on && (who === null || on.includes(who));
            },
        };
    };
</script>
@endsection
