@extends('layouts.profile')

@section('title', __('learning.names.game-freedom'))
@section('no_page_back', '1')

{{-- Financial freedom (Student\HolistonomyController, App\Support\Freedom): how many months one could live without pay,
     told with the stones that lead to an island. Two neighbours lose their job and the one who has less lasts longer; the
     student says what they want their months for and builds a life they can pay with; then come a pay rise, a video that
     sells «freedom» from a jet that never flies and a boss who shouts, and all of it is counted until they are 30. At the
     end, how many adults could do it and their own number in Zedville. Nothing they choose is sent or kept. Getting to the
     card of the end is the activity. --}}
@section('content')
@include('partials.story')
@include('education.holistonomy._stones')
@php
    $t = fn ($key, $with = []) => __('game_freedom.' . $key, $with);
    $from = \App\Support\Freedom::SOURCES;
    $source = fn ($one) => '<a href="' . $from[$one][1] . '" target="_blank" rel="noopener">' . e(__('learning.source')) . colon() . ' ' . e($from[$one][0]) . '</a>';
    // a row of stones on the water, one for each month: how many there are, how many are saved, which one has the flag and what it says
    $stones = fn ($all, $saved, $flag = '0', $says = "''", $class = '') => '<span class="zf-lake ' . $class . '" aria-hidden="true"><template x-for="n in ' . $all . '" :key="n"><i :class="{ \'is-on\': ' . $saved . ' >= n }" :style="`--full: ${part(' . $saved . ', n)}%`"><template x-if="n === ' . $flag . '"><b x-text="' . $says . '"></b></template></i></template></span>';
@endphp
<div class="st zp zf{{ \App\Support\Hybrid::on() ? ' is-hybrid' : '' }}" x-data="zfFreedom(@js($game))">
    @include('education.holistonomy._shell')
    @include('education.holistonomy._desk')
    <section class="st-part"><div class="zp-desk" :class="['is-' + screen, !picture() && 'is-wide']">
        <figure class="zp-pic" x-show="picture()" :class="['is-' + picture(), screen === 'guru' && !guru && 'is-phone']">
            <img src="{{ $game['pictures']['start']['src'] }}" alt="{{ $game['pictures']['start']['alt'] }}" width="1280" height="720" x-show="picture() === 'start'">
            <template x-for="one in [picture()].filter(name => name && name !== 'start')" :key="one"><img :src="cfg.pictures[one].src" :alt="screen === 'guru' && !guru ? '' : cfg.pictures[one].alt" width="1280" height="720"></template>
            <template x-if="screen === 'guru'"><div class="zf-video" :aria-hidden="!!guru"><span aria-hidden="true">@foreach (['❤️', '💬', '🔗'] as $icon)<img src="{{ \App\Support\Icon::url($icon) }}" alt="">@endforeach</span><p x-html="say('guru_video', { zeds: zgZeds(cfg.course.price) })"></p></div></template>
        </figure>
        <template x-if="screen === 'card'"><dl class="zf-strip">
            <div><dt>{{ $t('card_rows.goal') }}</dt><dd><img :src="cfg.icons[goal]" alt=""><span x-html="say('goals.' + goal)"></span></dd></div>
            <div><dt>{{ $t('card_rows.spend') }}</dt><dd><b x-text="zgZeds(spends())"></b><span>{{ $t('a_month') }}</span></dd></div>
            @if ($game['mine'])<div><dt>{{ $t('card_rows.mine') }}</dt><dd><b x-html="months(cfg.mine.months)"></b></dd></div>@endif
        </dl></template>

        <div class="zp-side" x-ref="side" tabindex="-1">
            <div x-show="screen === 'start'">
                <h2 class="st-h zp-big">{{ $t('start') }}</h2>
                <p class="st-p">{{ $t('start_sub') }}</p>
                <button type="button" class="st-btn" @click="go('two')">{{ $t('go') }}</button>
            </div>

            {{-- two neighbours without a job: their savings go down month by month --}}
            <template x-if="screen === 'two'"><div>
                <div class="zf-head" role="status">
                    <div><h2 class="st-h" x-html="say(!over() ? 'two' : bet === 'sam' ? 'two_found.right' : 'two_found.wrong')"></h2><p class="st-p" x-html="say(over() ? 'two_say' : 'two_ask')"></p></div>
                    <button type="button" class="st-btn" x-show="over()" @click="go('goal')">{{ $t('go') }}</button>
                </div>
                <div class="zf-both">@foreach ($game['two'] as $one => [$earns, $spends, $has])
                    <button type="button" class="zf-person" :class="{ 'is-bet': bet === '{{ $one }}', 'is-out': bet && month >= lasts('{{ $one }}') && !over(), 'is-longer': over() && '{{ $one }}' === 'sam' }" :disabled="!!bet" @click="choose('{{ $one }}')">
                        <span class="zf-photo"><img src="{{ $game['pictures'][$one]['src'] }}" alt="{{ $game['pictures'][$one]['alt'] }}" width="1280" height="720"><b>{{ ucfirst($one) }}</b></span>
                        <span class="zf-figures">
                            <span><small>{{ $t('rows.earns') }}</small><b x-text="zgZeds({{ $earns }})"></b></span>
                            <span><small>{{ $t('rows.spends') }}</small><b x-text="zgZeds({{ $spends }})"></b></span>
                            <span class="is-has"><small>{{ $t('rows.has') }}</small><b x-text="zgZeds(over() ? {{ $has }} : left('{{ $one }}'))"></b></span>
                        </span>
                        {!! $stones(6, "Math.min(month, lasts('$one'))", '0', "''", 'is-six') !!}
                        <span class="zf-sum" :class="{ 'is-shown': over() }"><span x-text="zgNumber({{ $has }}) + ' ÷ ' + zgNumber({{ $spends }}) + ' = '"></span><b x-html="months(lasts('{{ $one }}'))"></b></span>
                    </button>@endforeach
                </div>
            </div></template>

            {{-- what the months are for --}}
            <template x-if="screen === 'goal'"><div class="zf-goals">
                <h2 class="st-h zp-big">{{ $t('goal') }}</h2>
                <p class="st-p">{{ $t('goal_sub') }}</p>
                <div class="zg-cards">@foreach ($game['goals'] as $one => $goal)<button type="button" class="zg-card" @click="goal = '{{ $one }}'; go('life')"><img src="{{ $game['icons'][$one] }}" alt=""><b>{{ $t("goals.$one") }}</b><em x-html="months({{ $goal['months'] }})"></em>{!! $stones($goal['months'], $goal['months'], '0', "''", 'is-mini') !!}</button>@endforeach</div>
            </div></template>

            {{-- a life with real prices: what is left of the salary and when the goal is there --}}
            <template x-if="screen === 'life'"><div class="zf-life">
                <div class="zf-choose">
                    <h2 class="st-h">{{ $t('life') }}</h2>
                    <p class="st-p" x-html="say('life_sub', { age: cfg.age, zeds: zgZeds(cfg.salary) })"></p>
                    @foreach ($game['life'] as $row => $options)<div class="zf-group" role="group" aria-label="{{ strip_tags($t("groups.$row")) }}"><b>{{ $t("groups.$row") }}</b>@foreach ($options as $one => $price)<button type="button" :aria-pressed="life.{{ $row }} === '{{ $one }}'" @click="life.{{ $row }} = '{{ $one }}'"><img src="{{ $game['icons']["$row.$one"] }}" alt=""><span><b>{{ $t("options.$row.$one") }}</b><small x-text="zgZeds({{ $price }})"></small></span></button>@endforeach</div>@endforeach
                    <p class="zf-small">{{ $t('prices') }}</p>
                </div>
                <div class="zf-panel" :class="{ 'is-short': rest() < 0 }">
                    <div class="zf-now">
                        <div class="zf-pay" aria-hidden="true"><i class="is-spent" :style="`width: ${100 * Math.min(1, cfg.salary / spends()) * Math.min(1, spends() / cfg.salary)}%`"></i><i class="is-rest" :style="`width: ${rest() < 0 ? 100 - 100 * cfg.salary / spends() : 100 * rest() / cfg.salary}%`"></i></div>
                        <p class="zf-two"><span>{{ $t('spend') }}<b x-text="zgZeds(spends())"></b></span><span class="is-save">{{ $t('save') }}<b x-text="zgZeds(Math.max(0, rest()))"></b></span></p>
                    </div>
                    <div>
                        <p class="zf-need" x-html="say('need', { months: some(aim().months), zeds: zgZeds(aim().months * spends()) })"></p>
                        {!! $stones('aim().months', 'by()', 'aim().months', 'aim().by', 'is-flag') !!}
                        <div role="status">
                            <p class="zf-when" x-html="rest() > 0 ? say('have_at', { age: old(takes()) }) : rest() ? say('short', { zeds: zgZeds(-rest()) }) : say('nothing')"></p>
                            <p class="zf-dare" :class="{ 'is-made': made() }" x-html="made() ? '✓ ' + say('made') : say('dare', { age: aim().by })"></p>
                        </div>
                        <button type="button" class="st-btn" :disabled="rest() <= 0" @click="go('raise')">{{ $t('go') }}</button>
                    </div>
                </div>
            </div></template>

            {{-- 200 zeds more: spent, they count twice --}}
            <template x-if="screen === 'raise' && !raise"><div class="zf-goals">
                <h2 class="st-h zp-big" x-html="say('raise', { zeds: zgZeds(cfg.raise) })"></h2>
                <div class="zg-cards is-two">@foreach (['spend', 'save'] as $one)<button type="button" class="zg-card" @click="raise = '{{ $one }}'; settle()"><img src="{{ $game['icons']["raise.$one"] }}" alt=""><b>{{ $t("raise_opts.$one") }}</b></button>@endforeach</div>
            </div></template>
            <template x-if="screen === 'raise' && raise"><div class="zf-half">
                <div class="zf-card"><h3>{{ $t('raise_at') }}</h3>
                    <dl class="zf-bars">@foreach (['spend', 'save'] as $one)<div class="is-{{ $one }}" :class="{ 'is-yours': raise === '{{ $one }}' }"><dt>{{ $t("raise_ifs.$one") }}</dt><dd><i :style="`width: ${72 * freed({ raise: '{{ $one }}' }) / Math.max(freed({ raise: 'save' }), .1)}%`"></i><b x-html="months(freed({ raise: '{{ $one }}' }))"></b></dd></div>@endforeach</dl>
                </div>
                <div>
                    <h2 class="st-h">{{ $t('raise_why') }}</h2>
                    <p class="st-p">{{ $t('raise_say') }}</p>
                    <p class="st-p"><b>{{ $t('raise_name') }}</b></p>
                    <button type="button" class="st-btn" @click="go('guru')">{{ $t('go') }}</button>
                </div>
            </div></template>

            {{-- the video on the phone, and what was around it --}}
            <template x-if="screen === 'guru'"><div>
                <template x-if="!guru"><div>
                    <h2 class="st-h zp-big">{{ $t('guru') }}</h2>
                    <div class="zp-picks">@foreach (['join', 'pass'] as $one)<button type="button" class="st-choice" @click="guru = '{{ $one }}'; settle()"><img src="{{ $game['icons']["guru.$one"] }}" alt=""><span>{{ $t("guru_opts.$one") }}</span></button>@endforeach</div>
                </div></template>
                <template x-if="guru"><div role="status">
                    <h2 class="st-h">{{ $t('guru_out') }}</h2>
                    <p class="st-p" x-html="say('guru_money', { n: zgNumber(cfg.course.pupils), zeds: zgZeds(cfg.course.pupils * cfg.course.price) })"></p>
                    <p class="st-p"><b x-html="say('guru_' + guru, { zeds: zgZeds(12 * cfg.course.price), months: some(course()) })"></b></p>
                    <div class="zg-real"><b>{{ $t('real') }}</b><p>{{ $t('guru_jet') }}</p>{!! $source('jet') !!}</div>
                    <p class="zf-rule">{{ $t('guru_rule') }}</p>
                    <button type="button" class="st-btn" @click="go('boss')">{{ $t('go') }}</button>
                </div></template>
            </div></template>

            {{-- the boss who shouts: with months saved one can leave --}}
            <template x-if="screen === 'boss'"><div>
                <template x-if="!boss"><div>
                    <h2 class="st-h">{{ $t('boss') }}</h2>
                    <p class="st-p" x-html="say('boss_have', { months: some(until(cfg.when.boss).months) })"></p>
                    <div class="zp-picks">@foreach (['leave', 'look'] as $one)<button type="button" class="st-choice" @click="boss = '{{ $one }}'; settle()"><img src="{{ $game['icons']["boss.$one"] }}" alt=""><span>{{ $t("boss_opts.$one") }}</span></button>@endforeach</div>
                </div></template>
                <template x-if="boss"><div role="status">
                    <h2 class="st-h" x-html="say(boss === 'look' ? 'boss_look' : until(cfg.when.boss).months >= cfg.search ? 'boss_free' : 'boss_stuck', { zeds: zgZeds(cfg.less) })"></h2>
                    <p class="zf-rule">{{ $t('boss_rule') }}</p>
                    <button type="button" class="st-btn" @click="go('road')">{{ $t('go') }}</button>
                </div></template>
            </div></template>

            {{-- five years of it, stone by stone --}}
            <template x-if="screen === 'road'"><div class="zf-half is-road">
                {!! $stones('shown()', 'freed()', 'aim().months', "'★'", 'is-flag') !!}
                <div>
                    <h2 class="st-h" x-html="say('road', { months: some(freed()) })"></h2>
                    <p class="st-p" x-html="roadGoal()"></p>
                    <ul class="zf-events">@foreach (['raise', 'guru', 'boss'] as $one)<li><img :src="cfg.icons['{{ $one }}.' + {{ $one }}]" alt=""><span><b>{{ $t("events.$one") }}</b><small x-html="say('{{ $one }}_opts.' + {{ $one }})"></small></span><em :class="{ 'is-less': differs('{{ $one }}') < 0 }" x-html="['−', '', '+'][Math.sign(differs('{{ $one }}')) + 1] + months(Math.abs(differs('{{ $one }}')))"></em></li>@endforeach</ul>
                    <div class="zg-buttons"><button type="button" class="st-btn" @click="go('world')">{{ $t('go') }}</button><button type="button" class="st-btn st-btn--soft" @click="change()">{{ $t('road_change') }}</button></div>
                </div>
            </div></template>

            {{-- ten adults --}}
            <template x-if="screen === 'world'"><div class="zf-world">
                <h2 class="st-h zp-big">{{ $t('world') }}</h2>
                <p class="st-p">{{ $t('world_sub') }}</p>
                <div class="zf-ten" :class="{ 'is-told': guess }" @mouseleave="over10 = 0"><template x-for="(face, i) in cfg.faces" :key="i"><button type="button" :class="{ 'is-on': i < (guess ? cfg.world.of_ten : over10) }" :disabled="!!guess" :aria-label="i + 1" @mouseenter="over10 = i + 1" @focus="over10 = i + 1" @click="guess = i + 1; settle()"><img :src="face" alt=""><b x-text="i + 1"></b></button></template></div>
                <template x-if="guess"><div class="zf-told" role="status">
                    <div><h2 class="st-h" x-html="say('world_found.' + (guess === cfg.world.of_ten ? 'right' : guess > cfg.world.of_ten ? 'less' : 'more'))"></h2><p class="st-p" x-html="say('world_say', { n: cfg.world.of_ten, all: cfg.world.countries })"></p><button type="button" class="st-btn" @click="go(cfg.mine ? 'mine' : 'card')">{{ $t('go') }}</button></div>
                    <div class="zg-real"><b>{{ $t('real') }}</b><p>{{ $t('world_help') }}</p>{!! $source('world') !!}{!! $source('benefit') !!}</div>
                </div></template>
            </div></template>

            {{-- the student's own number --}}
            @if ($game['mine'])<template x-if="screen === 'mine'"><div class="zf-half is-mine">
                <div class="zf-card">
                    <div class="zf-own"><span><b x-text="zgZeds(Math.round(cfg.mine.savings))"></b><small>{{ $t('formula.has') }}</small></span><i>÷</i><span><b x-text="zgZeds(Math.round(cfg.mine.spend))"></b><small>{{ $t('formula.spends') }}</small></span></div>
                    {!! $stones('ownShown()', 'cfg.mine.months', 'cfg.mine.goal', 'cfg.mine.goal', 'is-flag' . ($game['mine']['months'] <= 6 ? ' is-few' : '')) !!}
                    <p class="zf-small">{{ $t('mine_how') }}</p>
                </div>
                <div>
                    <h2 class="st-h">{{ $t('mine') }}</h2>
                    <p class="zf-number" x-html="months(cfg.mine.months)"></p>
                    <p class="st-p" x-html="cfg.mine.missing > 0 ? say('mine_say.none', { zeds: zgZeds(Math.ceil(cfg.mine.missing)) }) : say('mine_say.good')"></p>
                    <p class="st-p"><b>{{ $t('mine_bank') }}</b></p>
                    <button type="button" class="st-btn" @click="go('card')">{{ $t('go') }}</button>
                </div>
            </div></template>@endif

            <template x-if="screen === 'card'"><div>
                <h2 class="st-h">{{ $t('ideas.' . $game['idea']) }}</h2>
                <p class="st-p">{{ $t('ideas_say.' . $game['idea']) }}</p>
                <div class="zg-buttons">
                    <button type="button" class="st-btn" @click="again()">{{ $t('again') }}</button>
                    <a class="st-btn st-btn--soft" href="{{ route('holistonomy.index') }}">{{ __('learning.back') }}</a>
                </div>
            </div></template>
        </div>
    </div></section>
</div>
<style>
    .zf { --spent: #FFB238; --saved: #00805F; }
    .zf .zp-desk.is-wide { grid-template-columns: minmax(0, 1fr); } .st.zf .zf-half .st-p { max-width: none; } .zf-half { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.05fr); gap: 48px; align-items: center; } .zf .zg-real { margin-bottom: 14px; } .st.zf .zg-real p { margin: 4px 0; font-size: 16px; } .zf-card { padding: 28px 30px; border-radius: 30px; background: linear-gradient(170deg, #DDF2FF, #E6F8EC 70%); } .st .zf-card h3 { margin: 0 0 16px; font: 800 20px/1.25 "Manrope", "Open Sans", sans-serif; color: #0F2A22; text-transform: none; } .st .zf-rule { margin: 0 0 16px; font: 800 18px/1.4 "Manrope", "Open Sans", sans-serif; color: #016950; } .st .zf-small { margin: 8px 0 0; font-size: 14px; line-height: 1.35; color: #44564F; }
    /* the two neighbours */
    .zf-head { display: flex; align-items: center; justify-content: space-between; gap: 24px; min-height: 78px; margin-bottom: 12px; } .st .zf-head .st-h { margin-bottom: 5px !important; max-width: none; } .st .zf-head .st-p { margin: 0; max-width: none; } .zf-head .st-btn { flex: none; } .zf-both { display: grid; grid-template-columns: 1fr 1fr; gap: 26px; }
    .zf-person { display: block; padding: 10px 10px 12px; border: 3px solid #DCE8E4; border-radius: 28px; background: #fff; text-align: left; font: inherit; color: #33443E; cursor: pointer; transition: transform .16s, border-color .16s, box-shadow .16s; } .zf-person:hover:not(:disabled), .zf-person:focus-visible { transform: translateY(-4px); border-color: #00A47D; box-shadow: 0 22px 34px -24px rgba(15, 42, 34, .7); } .zf-person:disabled { cursor: default; } .zf-person.is-bet { border-color: #7FA99C; } .zf-person.is-longer { border-color: #00A47D; background: #F1FBF7; }
    .zf-photo { position: relative; display: block; border-radius: 19px; overflow: hidden; } .zf-photo img { display: block; width: 100%; height: auto; aspect-ratio: 2.45; object-fit: cover; transition: filter .6s; } .zf-photo b { position: absolute; left: 12px; top: 11px; padding: 4px 15px; border-radius: 99px; background: rgba(255, 255, 255, .94); font: 800 17px/1.35 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .is-out .zf-photo img { filter: grayscale(1) brightness(.92); }
    .zf-figures { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 8px; margin: 10px 6px; } .zf-figures small { display: block; font: 600 14px/1.25 "Open Sans", sans-serif; color: #44564F; } .zf-figures b { font: 800 19px/1.25 "Manrope", "Open Sans", sans-serif; color: #0F2A22; font-variant-numeric: tabular-nums; } .zf-figures .is-has b { color: #016950; } .is-out .is-has b { color: #A33414; }
    .zf-lake.is-six { grid-template-columns: repeat(6, minmax(0, 1fr)); gap: 0 26px; padding: 7px 24px 10px; border-radius: 17px; } .zf-lake.is-six i { aspect-ratio: auto; height: 23px; } .zf-sum { display: flex; flex-wrap: wrap; justify-content: center; gap: 0 9px; margin-top: 9px; font: 700 18px/1.3 "Manrope", "Open Sans", sans-serif; color: #33443E; visibility: hidden; } .zf-sum.is-shown { visibility: visible; } .zf-sum > b { font-weight: 800; color: #016950; }
    /* what it is for */
    .zf-goals { text-align: center; } .st .zf-goals .st-h, .st .zf-goals .st-p { max-width: none; } .zf-goals .zg-cards { margin-top: 22px; } .zf-goals .zg-card { justify-content: flex-start; } .zf-goals .zg-card em { margin-top: auto; font: 800 24px/1.2 "Manrope", "Open Sans", sans-serif; color: #016950; } .zf-goals .is-two { --n: 2; max-width: 660px; margin-inline: auto; } .is-two .zg-card { padding: 30px 20px 26px; } .is-two .zg-card > img { width: 128px; height: 128px; } .is-two .zg-card > b { font-size: 21px; }
    .zf-lake.is-mini { width: 100%; align-content: start; grid-template-columns: repeat(12, minmax(0, 1fr)); gap: 5px 2px; min-height: 47px; padding: 8px 9px 11px; border-radius: 14px; } .zf-lake.is-mini i { border-width: 1px; } .zf-lake.is-mini i::after { box-shadow: 0 1px 0 #C9820F; }
    /* a life with its prices */
    .zf-life { display: grid; grid-template-columns: minmax(0, 1.5fr) minmax(0, 1fr); gap: 34px; align-items: center; } .st .zf-choose .st-h { max-width: none; margin-bottom: 4px !important; } .st .zf-choose .st-p { max-width: none; margin-bottom: 14px; }
    .zf-group { display: grid; grid-template-columns: 104px repeat(3, minmax(0, 1fr)); gap: 9px; align-items: center; margin-bottom: 9px; } .zf-group > b { font: 800 15px/1.25 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zf-group button { display: flex; align-items: center; gap: 8px; min-width: 0; min-height: 72px; padding: 7px 7px 7px 9px; border: 3px solid #DCE8E4; border-radius: 19px; background: #fff; text-align: left; cursor: pointer; transition: transform .15s, border-color .15s; } .zf-group button:hover { transform: translateY(-2px); border-color: #7FD0B7; } .zf-group button[aria-pressed=true] { border-color: #00A47D; background: #EAF9F3; }
    .zf-group img { width: 39px; height: 39px; flex: none; object-fit: contain; } .zf-group button > span { min-width: 0; } .zf-group button b { display: block; font: 800 15.5px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; overflow-wrap: anywhere; } .zf-group small { font: 700 15px/1.3 "Open Sans", sans-serif; color: #33443E; }
    .zf-panel { padding: 22px 24px; border-radius: 30px; background: #F4F9F7; } .zf-pay { display: flex; height: 30px; border-radius: 11px; overflow: hidden; background: #DDE8E3; } .zf-pay i { height: 100%; transition: width .45s cubic-bezier(.2, .8, .2, 1); } .zf-pay .is-spent { background: var(--spent); } .zf-pay .is-rest { background: var(--saved); box-shadow: inset 2px 0 #F4F9F7; } .is-short .zf-pay .is-rest { background: repeating-linear-gradient(135deg, #C8391E 0 8px, #E4694F 8px 16px); }
    .st .zf-two { display: flex; justify-content: space-between; gap: 12px; margin: 8px 0 10px; font: 600 15px/1.3 "Open Sans", sans-serif; color: #33443E; } .zf-two b { display: block; font: 800 25px/1.15 "Manrope", "Open Sans", sans-serif; color: #0F2A22; font-variant-numeric: tabular-nums; } .zf-two .is-save { text-align: right; } .zf-two .is-save b { color: #016950; } .st .zf-need { margin: 0 0 9px; font: 700 16px/1.35 "Manrope", "Open Sans", sans-serif; color: #0F2A22; }
    .st .zf-when { min-height: 2.5em; margin: 12px 0 4px; text-wrap: balance; font: 800 20px/1.25 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .is-short .zf-when { color: #A33414 !important; } .st .zf-dare { margin: 0 0 14px; font: 700 16px/1.35 "Manrope", "Open Sans", sans-serif; color: #44564F; } .st .zf-dare.is-made { color: #016950; font-weight: 800; } .zf-panel .st-btn { width: 100%; } .zf-panel .st-btn:disabled { background: #C5D3CD; box-shadow: none; cursor: default; transform: none; color: #33443E; }
    .zf-bars { display: grid; gap: 22px; margin: 0; } .zf-bars dt { margin-bottom: 6px; font: 700 17px/1.3 "Manrope", "Open Sans", sans-serif; color: #33443E; } .zf-bars dd { display: flex; align-items: center; gap: 12px; margin: 0; } .zf-bars i { min-width: 6px; height: 44px; border-radius: 0 12px 12px 0; background: var(--saved); animation: zf-grow .9s cubic-bezier(.2, .8, .2, 1); } .zf-bars .is-spend i { background: var(--spent); } .zf-bars dd > b { font: 800 21px/1.15 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zf-bars .is-yours dt::after { content: " ✓"; color: #016950; font-weight: 800; } @keyframes zf-grow { from { width: 0; } }
    /* the video: the picture seen through a phone, and then all of it */
    .zf .zp-desk.is-guru { overflow-x: clip; } .zf .zp-pic.is-guru { --s: 1.42; overflow: visible; background: none; box-shadow: none; } .zf .zp-pic.is-guru > img { animation: none; clip-path: inset(0 round 28px); transition: clip-path 1s cubic-bezier(.4, 0, .2, 1), transform 1s cubic-bezier(.4, 0, .2, 1); } .zf .zp-pic.is-phone > img { clip-path: inset(19.7% 39.3% 1.5% 35.2% round 18px); transform: scale(var(--s)) translate(2.05%, -9.1%); }
    .zf-video { position: absolute; left: 50%; top: 50%; width: calc(25.5% * var(--s)); height: calc(78.8% * var(--s)); transform: translate(-50%, -50%); border-radius: 26px; box-shadow: 0 0 0 9px #14231E, 0 34px 44px -8px rgba(15, 42, 34, .55); overflow: hidden; transition: opacity .3s; } .zp-pic:not(.is-phone) .zf-video { opacity: 0; pointer-events: none; } .st .zf-video p { position: absolute; inset: auto 0 0; margin: 0; padding: 54px 16px 17px; background: linear-gradient(transparent, rgba(8, 20, 16, .88) 42%); color: #fff; font: 800 17px/1.32 "Manrope", "Open Sans", sans-serif; } .zf-video > span { position: absolute; right: 11px; top: 17%; display: grid; gap: 12px; } .zp-pic .zf-video img { width: 38px; height: 38px; padding: 8px; border-radius: 99px; background: rgba(12, 28, 22, .58); aspect-ratio: 1; object-fit: contain; animation: none; }
    /* the road until 30 */
    .zf-half.is-road { grid-template-columns: minmax(0, 1.12fr) minmax(0, 1fr); } .is-road .zf-lake { gap: 15px 7px; padding: 44px 46px 24px 22px; border-radius: 30px; } .st .zf-events { display: grid; gap: 8px; margin: 0; padding: 0; list-style: none; } .zf-events li { display: grid; grid-template-columns: 38px minmax(0, 1fr) auto; gap: 12px; align-items: center; padding: 7px 15px 7px 11px; border-radius: 18px; background: #F4F9F7; } .zf-events img { width: 38px; height: 38px; object-fit: contain; } .zf-events li > span > b { display: block; font: 800 16px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zf-events small { display: block; font: 600 14.5px/1.25 "Open Sans", sans-serif; color: #44564F; } .zf-events em { font: 800 17px/1.2 "Manrope", "Open Sans", sans-serif; color: #016950; white-space: nowrap; } .zf-events em.is-less { color: #A33414; }
    /* ten adults */
    .zf-world { text-align: center; } .st .zf-world .st-h, .st .zf-world .st-p { max-width: none; } .zf-ten { display: grid; grid-template-columns: repeat(10, minmax(0, 1fr)); gap: 9px; margin: 20px 0 22px; } .zf-ten button { display: grid; justify-items: center; gap: 4px; padding: 12px 4px 9px; border: 3px solid #DCE8E4; border-radius: 22px; background: #fff; cursor: pointer; transition: transform .15s, border-color .15s, background .15s; } .zf-ten button:hover:not(:disabled) { transform: translateY(-4px); } .zf-ten img { width: 66px; height: 66px; max-width: 100%; object-fit: contain; transition: .4s; } .zf-ten b { font: 800 17px/1.2 "Manrope", "Open Sans", sans-serif; color: #33443E; } .zf-ten .is-on { border-color: #00A47D; background: #E3F7EF; } .zf-ten .is-on b { color: #016950; } .zf-ten button:disabled { cursor: default; } .zf-ten.is-told button:not(.is-on) img { filter: grayscale(1); opacity: .45; }
    .zf-told { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; align-items: center; text-align: left; }
    /* the student's own */
    .zf-own { display: grid; grid-template-columns: 1fr auto 1fr; gap: 14px; align-items: center; margin-bottom: 18px; text-align: center; } .zf-own i { font: 800 34px/1 "Manrope", sans-serif; font-style: normal; color: #44564F; } .zf-own b { display: block; font: 800 28px/1.15 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zf-own small { font: 700 15px/1.3 "Open Sans", sans-serif; color: #33443E; } .st .zf-number { margin: 0 0 8px; font: 800 58px/1.05 "Manrope", "Open Sans", sans-serif; letter-spacing: -.02em; color: #016950; }
    .zf .zp-desk.is-card { align-items: start; } .zf .is-card .zp-side { grid-column: 2; grid-row: 1 / 3; align-self: center; } .st .zf-strip { grid-column: 1; display: grid; grid-auto-flow: column; grid-auto-columns: minmax(0, 1fr); gap: 10px; margin: -18px 0 0; } .zf-strip > div { padding: 10px 14px; border-radius: 18px; background: #EAF9F3; } .zf-strip dt { margin-bottom: 3px; font: 700 14px/1.25 "Open Sans", sans-serif; color: #44564F; } .zf-strip dd { display: flex; flex-wrap: wrap; align-items: center; gap: 0 7px; margin: 0; font: 800 16px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zf-strip dd:has(img) { flex-wrap: nowrap; } .zf-strip dd > b { font-size: 20px; } .zf-strip img { width: 32px; height: 32px; flex: none; object-fit: contain; }

    .zf .zv-hy-e { font-size: max(12px, .8em); } .is-hybrid .zf-group button b { font-size: 14px; } .is-hybrid .zf-group > b { font-size: 14px; } .is-hybrid .zf-group img { width: 34px; height: 34px; } .st.is-hybrid .zf-when { font-size: 17px; } .st.is-hybrid .zf-dare, .st.is-hybrid .zf-need { font-size: 14.5px; } .st.is-hybrid .zf-two { font-size: 14px; } .is-hybrid .zf-goals .zg-card > b { font-size: 16.5px; } .is-hybrid .zf-goals .zg-card > img { width: 86px; height: 86px; } .is-hybrid .zf-goals .zg-card em { font-size: 21px; } .is-hybrid .zf-figures small { font-size: 13px; } .is-hybrid .zf-photo img { aspect-ratio: 2.7; } .st.is-hybrid .zf-video p { font-size: 15px; } .st.is-hybrid .zf-rule { font-size: 16px; } .is-hybrid .zf-strip dd { font-size: 14px; } .is-hybrid .zf-strip dd > b { font-size: 17px; } .st.is-hybrid .zf-number { font-size: 44px; } .is-hybrid .zf-events li > span > b { font-size: 15px; } .is-hybrid .zf-events small { font-size: 13px; } .is-hybrid .zf-events em { font-size: 15px; text-align: right; }
    @media (max-width: 1240px) and (min-width: 901px) { .zf-half, .zf-life { gap: 26px; } .zf-group { grid-template-columns: 88px repeat(3, minmax(0, 1fr)); gap: 7px; } }
    @media (max-width: 900px) {
        .zf-half, .zf-half.is-road, .zf-life, .zf-told { grid-template-columns: minmax(0, 1fr); gap: 16px; } .zf-card { padding: 18px; border-radius: 22px; } .zf-head { flex-wrap: wrap; gap: 8px; min-height: 0; } .zf-both { gap: 10px; } .zf-person { padding: 7px 7px 9px; border-radius: 20px; } .zf-photo { border-radius: 14px; } .zf-photo img { aspect-ratio: 1.35; } .zf-photo b { left: 7px; top: 7px; padding: 2px 11px; font-size: 15px; } .zf-figures { grid-template-columns: minmax(0, 1fr); gap: 5px; margin: 8px 3px; } .zf-figures b { font-size: 17px; } .zf-lake.is-six { gap: 0 4px; padding: 9px 7px 11px; } .zf-lake.is-six i { height: 11px; } .zf-sum { font-size: 15px; }
        .zf-goals .zg-card em { font-size: 19px; } .zf-lake.is-mini { min-height: 34px; padding: 6px 7px 8px; } .zf-group { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 5px 7px; margin-bottom: 11px; } .zf-group > b { grid-column: 1 / 4; } .zf-group button { flex-direction: column; justify-content: center; gap: 3px; min-height: 0; padding: 7px 5px; border-radius: 16px; text-align: center; } .zf-group button b { font-size: 14px; } .zf-group img { width: 34px; height: 34px; } .zf-life { display: flex; flex-direction: column; align-items: stretch; gap: 0; } .zf-choose, .zf-panel { display: contents; } .zf-now { order: 1; position: sticky; top: -1px; z-index: 5; margin: 0 -4px 12px; padding: 10px 14px 8px; border-radius: 18px; background: #F4F9F7; box-shadow: 0 12px 20px -14px rgba(15, 42, 34, .5); } .st .zf-now .zf-two { margin: 6px 0 0; } .zf-group { order: 2; } .st .zf-choose .zf-small { order: 3; margin: 0 0 12px; } .zf-now + div { order: 4; padding: 14px 16px; border-radius: 22px; background: #F4F9F7; } .zf-two b { font-size: 21px; } .st .zf-when { font-size: 17px; min-height: 0; margin-top: 9px; } .st .zf-dare { font-size: 15px; margin-bottom: 10px; } .zf-pay { height: 22px; }
        .zf .zp-pic.is-guru { --s: 2; } .zf .zp-pic.is-phone { margin: 32% 0; } .zf-video > span img:nth-child(3) { display: none; } .zf-ten { grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 7px; margin: 12px 0; } .zf-ten button { padding: 7px 3px 5px; border-radius: 17px; } .zf-ten img { width: 46px; height: 46px; } .zf-bars { gap: 12px; } .zf-bars i { height: 32px; } .zf-bars dd > b { font-size: 18px; } .is-road .zf-lake { gap: 9px 4px; padding: 36px 36px 14px 12px; border-radius: 22px; } .st .zf-number { font-size: 42px; } .zf-own b { font-size: 21px; }
        .zf .is-card .zp-side { grid-column: 1; grid-row: auto; } .st .zf-strip { margin: 0; grid-auto-flow: row; gap: 7px; } .zf-strip > div { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 2px 12px; padding: 7px 13px; } .zf-strip dt { margin: 0; }
    }
    @media (prefers-reduced-motion: reduce) { .zf-bars i { animation: none; } .zf .zp-pic.is-guru > img, .zf-pay i { transition: none; } }
</style>
<script>
    window.zfFreedom = function (cfg) {
        const dearest = () => Object.fromEntries(Object.entries(cfg.life).map(([row, options]) => [row, Object.keys(options)[0]]));
        const other = { raise: { spend: 'save', save: 'spend' }, guru: { join: 'pass', pass: 'join' }, boss: { leave: 'look', look: 'leave' } };
        const fresh = () => ({ bet: null, month: 0, goal: null, life: dearest(), raise: null, guru: null, boss: null, guess: 0, over10: 0 });
        const tenth = (value) => Math.floor(10 * value + 1e-6) / 10;
        let timer = null;

        return {
            ...zpDesk(cfg), ...fresh(), screen: 'start',
            go(screen) {
                this.screen = screen;
                clearInterval(timer);
                if (screen === 'card') zgPiece('end');
                this.settle();
            },
            again() { Object.assign(this, fresh()); this.go('start'); },
            /** The same goal with another life. */
            change() { Object.assign(this, { raise: null, guru: null, boss: null }); this.go('life'); },
            picture() { return { start: 'start', guru: 'guru', boss: 'boss', card: 'end' }[this.screen]; },

            /** A text with its values. The ones made of words come in two languages, for the English of a mixed class. */
            say(key, values = {}) { return Object.entries(values).reduce((text, [name, value]) => text.replaceAll('#en:' + name, value.en ?? value).replaceAll('#' + name, value.own ?? value), cfg.texts[key] ?? ''); },
            unit(name, values) { const fill = (text) => Object.entries(values).reduce((all, [key, value]) => all.replaceAll('#' + key, value), text); return { own: fill(cfg.units.own[name]), en: fill(cfg.units.en[name]) }; },
            /** Some months, with a decimal while they are few; and how old one is so many months after the first salary. */
            some(n) { const value = n >= 10 ? Math.floor(n) : Math.round(10 * n) / 10; return this.unit(value === 1 ? 'one_month' : 'n_months', { n: Number.isInteger(value) ? zgNumber(value) : stMoney(cfg.style, value, 1) }); },
            months(n) { return this.some(n).own; },
            old(months) { const year = cfg.age + Math.floor(months / 12), n = months % 12; return this.unit(!n ? 'age' : n === 1 ? 'age_one' : 'age_n', { year, n }); },
            /** How much of the stone of month n is there, in %. */
            part(saved, n) { return Math.round(100 * Math.min(1, Math.max(0, saved - n + 1))); },

            lasts(who) { return cfg.two[who][2] / cfg.two[who][1]; },
            left(who) { return Math.max(0, cfg.two[who][2] - this.month * cfg.two[who][1]); },
            over() { return !!this.bet && this.month >= Math.max(this.lasts('vera'), this.lasts('sam')); },
            choose(who) {
                this.bet = who;
                const step = () => { this.month++; if (this.over()) { clearInterval(timer); this.settle(); } };
                if (matchMedia('(prefers-reduced-motion: reduce)').matches) while (!this.over()) step(); else timer = setInterval(step, 700);
            },

            aim() { return cfg.goals[this.goal] ?? { months: 0, by: 0 }; },
            spends() { return Object.entries(this.life).reduce((all, [row, one]) => all + cfg.life[row][one], 0); },
            rest() { return cfg.salary - this.spends(); },
            /** The months it takes to have the goal, and how many of them are there at the age of the challenge. */
            takes() { return Math.ceil(this.aim().months * this.spends() / this.rest() - 1e-9); },
            made() { return this.rest() > 0 && this.takes() <= 12 * (this.aim().by - cfg.age); },
            by() { return Math.min(this.aim().months, Math.max(0, 12 * (this.aim().by - cfg.age) * this.rest() / this.spends())); },

            /** The life month by month, as far as asked: what is saved, the months it pays for and when the goal came. */
            until(end, change = {}) {
                const does = { raise: this.raise, guru: this.guru, boss: this.boss, ...change }, when = cfg.when;
                let pay = cfg.salary, spend = this.spends(), saved = 0, idle = 0, then = 0, reached = null;
                for (let month = 0; month < end; month++) {
                    if (month === when.raise) { pay += cfg.raise; if (does.raise === 'spend') spend += cfg.raise; }
                    if (month === when.boss && does.boss === 'leave') { const enough = saved >= cfg.search * spend; idle = enough ? cfg.search : Math.floor(saved / spend); then = enough ? cfg.raise : -cfg.less; if (!idle) { pay += then; then = 0; } }
                    if (month === when.boss + cfg.search && does.boss === 'look') pay += cfg.raise;
                    const course = does.guru === 'join' && month >= when.course[0] && month < when.course[1] ? cfg.course.price : 0;
                    saved = Math.max(0, saved + (idle ? 0 : pay) - spend - course);
                    if (idle && !--idle) { pay += then; then = 0; }
                    if (reached === null && saved >= this.aim().months * spend) reached = month + 1;
                }
                return { saved, months: tenth(saved / spend), reached };
            },
            /** The months of freedom at 30. */
            freed(change = {}) { return this.until(cfg.when.end, change).months; },
            /** What the course takes, once it is paid. */
            course() { const [, end] = cfg.when.course; return this.until(end, { guru: 'pass', boss: null }).months - this.until(end, { guru: 'join', boss: null }).months; },
            differs(what) { return Math.round(10 * (this.freed() - this.freed({ [what]: other[what][this[what]] }))) / 10; },
            /** As many stones as the goal or what is saved need, in rows of twelve. */
            shown() { return 12 * Math.max(2, Math.ceil(Math.max(this.aim().months, this.freed()) / 12)); },
            roadGoal() {
                const { reached } = this.until(480), months = this.some(this.aim().months);
                return reached === null ? this.say('road_goal.never', { months }) : this.say('road_goal.' + (reached <= cfg.when.end ? 'yes' : 'no'), { months, age: this.old(reached) });
            },

            ownShown() { const has = Math.ceil(cfg.mine.months); return has <= cfg.mine.goal ? cfg.mine.goal : has <= 6 ? 6 : Math.min(36, 12 * Math.ceil(has / 12)); },
        };
    };
</script>
@endsection
