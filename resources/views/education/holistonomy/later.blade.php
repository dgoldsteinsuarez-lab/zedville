@extends('layouts.profile')

@section('title', __('learning.names.game-later'))
@section('no_page_back', '1')

{{-- Now or later? (Student\HolistonomyController, App\Support\Later): the same temptation twice. The student's: a cookie,
     two questions about money that show why "today" weighs more, six offers on a phone - each with its trick and what is
     left of it a week later -, what a year of savings pays and what 100 zeds become. Then a country's: four years of
     government, an election and the country twenty years later, drawn with what lasted. Norway's rule and one of their own
     close it. Nothing they choose is sent or kept. Getting to the card of the end is the activity. --}}
@section('content')
@include('partials.story')
@php
    $t = fn ($key, $with = []) => __('game_later.' . $key, $with);
    $from = \App\Support\Later::SOURCES;
    $source = fn ($one) => '<a href="' . $from[$one][1] . '" target="_blank" rel="noopener">' . e(__('learning.source')) . colon() . ' ' . e($from[$one][0]) . '</a>';
@endphp
<div class="st zp zl{{ \App\Support\Hybrid::on() ? ' is-hybrid' : '' }}" x-data="zlLater(@js($game))">
    @include('education.holistonomy._shell')
    @include('education.holistonomy._desk')
    <section class="st-part"><div class="zp-desk" :class="['is-' + screen, !picture() && 'is-wide']">
        <figure class="zp-pic" x-show="picture()">
            <img src="{{ $game['pictures']['start']['src'] }}" alt="{{ $game['pictures']['start']['alt'] }}" width="1280" height="720" x-show="picture() === 'start'">
            <template x-for="one in [picture()].filter(name => name && name !== 'start')" :key="one"><img :src="cfg.pictures[one].src" :alt="one === 'bad' ? plain('twenty') : cfg.pictures[one].alt" width="1280" height="720"></template>
            {{-- what lasted, laid over the country that was left alone --}}
            <template x-for="one in screen === 'twenty' ? lasted() : []" :key="one"><img class="zl-lasts" :class="'is-' + (lasted().length === 4 ? 'all' : one)" :src="cfg.pictures.good.src" alt="" width="1280" height="720"></template>
        </figure>
        <template x-if="screen === 'twenty'"><ul class="zl-left"><template x-for="kind in spent" :key="kind"><li :class="{ 'is-gone': gift(kind) }"><img :src="cfg.icons[kind]" alt=""><span><b x-html="say('spend.' + kind)"></b><small x-html="say((gift(kind) ? 'gone.' : 'stays.') + kind)"></small></span><i aria-hidden="true" x-text="gift(kind) ? '✕' : '✓'"></i></li></template></ul></template>

        <div class="zp-side" x-ref="side" tabindex="-1">
            <div x-show="screen === 'start'">
                <h2 class="st-h zp-big">{{ $t('start') }}</h2>
                <p class="st-p">{{ $t('start_sub') }}</p>
                <div class="zp-picks">@foreach (['now', 'later'] as $one)<button type="button" class="st-choice" @click="cookie = '{{ $one }}'; go('ask')"><img src="{{ $game['icons'][$one] }}" alt=""><span>{{ $t("cookies.$one") }}</span></button>@endforeach</div>
            </div>

            {{-- 100 or 110: today, and a year away --}}
            <template x-if="screen === 'ask'"><div class="zl-ask">
                <p class="st-p" x-html="say('ask_sub.' + (asks.length ? 'second' : cookie))"></p>
                <h2 class="st-h zp-big" x-html="say('ask.' + (asks.length ? 'second' : 'first'))"></h2>
                <div class="zl-two">
                    <button type="button" class="zl-prize" @click="prefer('now')"><span class="zl-pile" aria-hidden="true">@for ($i = 0; $i < 10; $i++)<i></i>@endfor</span><b x-text="zgZeds(cfg.ask.less)"></b><span x-html="say('when.' + (asks.length ? 'year' : 'today'))"></span></button>
                    <span class="zl-wait" aria-hidden="true"><i></i>{{ $t('wait') }}</span>
                    <button type="button" class="zl-prize" @click="prefer('later')"><span class="zl-pile" aria-hidden="true">@for ($i = 0; $i < 11; $i++)<i></i>@endfor</span><b x-text="zgZeds(cfg.ask.more)"></b><span x-html="say('when.' + (asks.length ? 'after' : 'week'))"></span></button>
                </div>
            </div></template>

            {{-- the two answers side by side: the same wait and the same prize --}}
            <template x-if="screen === 'found'"><div class="zl-half">
                <div class="zl-lines">@foreach ([['today', 'week'], ['year', 'after']] as $i => $when)<div class="zl-line">
                    @foreach ($when as $k => $one)<span :class="{ 'is-on': asks[{{ $i }}] === '{{ ['now', 'later'][$k] }}' }"><b x-text="zgZeds(cfg.ask.{{ ['less', 'more'][$k] }})"></b><i></i><small>{{ $t("when.$one") }}</small></span>@if (!$k)<em>{{ $t('wait') }}</em>@endif @endforeach
                </div>@endforeach</div>
                <div>
                    <h2 class="st-h" x-html="say('found.' + found())"></h2>
                    <p class="st-p"><span x-html="say('found_say.' + found())"></span></p>
                    <p class="st-p zl-prized" x-html="say('prize', { zeds: zgZeds(cfg.ask.more - cfg.ask.less) })"></p>
                    <div class="zg-real"><b>{{ $t('real') }}</b><p x-html="say('bias')"></p><p x-html="say('bias_world')"></p>{!! $source('bias') !!}</div>
                    <button type="button" class="st-btn" @click="go('offers')">{{ $t('go') }}</button>
                </div>
            </div></template>

            {{-- six offers on the phone --}}
            <template x-if="screen === 'offers'"><div class="zl-offers">
                <div class="zl-phone" :class="['is-' + offer().key, answer && 'is-after', answer && spared() && 'is-gone']">
                    <p class="zl-ad" x-show="!answer"><span x-html="say('pitch.' + offer().key, { part: zgZeds(part()) })"></span><template x-if="offer().key === 'costume'"><b x-text="clock()"></b></template></p>
                    <p class="zl-ad is-week" x-show="answer">{{ $t('week') }}</p>
                    <template x-for="one in [offer()]" :key="one.key"><img :src="one.image" alt=""></template>
                    <strong x-html="say('names.' + offer().key)"></strong>
                    <p class="zl-price"><template x-if="offer().key === 'glasses'"><s x-text="zgZeds(cfg.before)"></s></template><b x-text="zgZeds(offer().price)"></b></p>
                </div>
                <div class="zl-choose">
                    <p class="zl-count" x-html="say('offer', { n: at + 1, all: cfg.offers.length })"></p>
                    <template x-if="!answer"><div>
                        <h2 class="st-h zp-big">{{ $t('offer_ask') }}</h2>
                        <div class="zp-picks"><button type="button" class="st-choice" @click="decide('buy')"><img src="{{ \App\Support\Icon::url('🛍️') }}" alt=""><span>{{ $t('buy') }}</span></button><button type="button" class="st-choice" @click="decide('wait')"><img src="{{ \App\Support\Icon::url('⏳') }}" alt=""><span>{{ $t('hold') }}</span></button></div>
                    </div></template>
                    <template x-if="answer"><div role="status">
                        <h2 class="st-h" x-html="say((answer === 'buy' ? 'bought.' : 'waited.') + offer().key, { rest: zgZeds(offer().price - part()) })"></h2>
                        <p class="zl-trick"><b>{{ $t('trick') }}</b><span x-html="say('tricks.' + offer().key)"></span></p>
                        <button type="button" class="st-btn" @click="next()">{{ $t('go') }}</button>
                    </div></template>
                </div>
                <div class="zl-pig"><template x-for="one in [pig()]" :key="one"><img :src="one" alt=""></template><p><span>{{ $t('piggy') }}</span><b x-text="zgZeds(saved())"></b></p></div>
            </div></template>

            {{-- a year of months like this one --}}
            <template x-if="screen === 'pig'"><div class="zl-half is-pig">
                <div class="zl-pig is-big"><img :src="pig()" alt=""></div>
                <div>
                    <h2 class="st-h" x-html="saved() ? say('pig', { zeds: zgZeds(saved()) }) : say('pig_none')"></h2>
                    <p class="st-p" x-html="saved() ? say('pig_year', { year: zgZeds(12 * saved()) }) : say('pig_say')"></p>
                    <template x-for="row in rows()" :key="row.who"><div class="zl-year">
                        <p x-html="say('pig_' + row.who, { zeds: zgZeds(row.month) })"></p>
                        <div aria-hidden="true"><template x-for="n in 12" :key="n"><i :class="{ 'is-on': row.month && n <= row.last }"><template x-for="goal in row.goals.filter(one => one.at === n)" :key="goal.name"><img :src="cfg.icons[goal.name]" alt=""></template></i></template></div>
                        <ul><template x-for="goal in row.goals" :key="goal.name"><li><img :src="cfg.icons[goal.name]" alt=""><span><b x-html="say('goals.' + goal.name)"></b><small><span x-text="zgZeds(cfg.goals[goal.name])"></span> · <span x-html="say('month', { n: goal.at })"></span></small></span></li></template></ul>
                    </div></template>
                    <template x-if="saved()"><p class="zl-note" x-html="say('pig_say')"></p></template>
                    <button type="button" class="st-btn" @click="go('grow')">{{ $t('go') }}</button>
                </div>
            </div></template>

            {{-- what 100 zeds become --}}
            <template x-if="screen === 'grow'"><div class="zl-half is-grow">
                <div class="zl-chart">
                    <div class="zl-bars" aria-hidden="true"><template x-for="n in cfg.years" :key="n"><i :class="{ 'is-past': n <= years, 'is-now': n === years }" :style="`--all: ${100 * grown(n) / grown(cfg.years)}%; --part: ${100 * cfg.ask.less / grown(n)}%`"></i></template><b :style="`left: ${100 * (years - .5) / cfg.years}%; bottom: ${100 * grown(years) / grown(cfg.years)}%`" x-text="zgZeds(grown(years))"></b></div>
                    <label><span class="sr-only" x-html="say('grow_sub')"></span><input type="range" min="1" :max="cfg.years" x-model.number="years" :aria-valuetext="plainYears()" :style="`--at: ${100 * (years - 1) / (cfg.years - 1)}%`"></label>
                    <p class="zl-keys"><span><i class="is-put"></i>{{ $t('put') }}</span><span><i class="is-interest"></i>{{ $t('interest') }}</span></p>
                </div>
                <div>
                    <h2 class="st-h" x-html="say('grow', { zeds: zgZeds(cfg.ask.less) })"></h2>
                    <p class="st-p" x-html="say('grow_sub')"></p>
                    <p class="zl-grown" role="status"><span x-html="yearsSay()"></span><b x-text="zgZeds(grown(years))"></b></p>
                    <p class="zl-note" :class="{ 'is-good': grown(years) >= 2 * cfg.ask.less }" x-html="say(grown(years) >= 2 * cfg.ask.less ? 'doubled' : 'prices')"></p>
                    <button type="button" class="st-btn" @click="go('country')">{{ $t('go') }}</button>
                </div>
            </div></template>

            <template x-if="screen === 'country'"><div>
                <h2 class="st-h zp-big">{{ $t('country') }}</h2>
                <p class="st-p">{{ $t('country_sub') }}</p>
                <button type="button" class="st-btn" @click="go('govern')">{{ $t('country_go') }}</button>
            </div></template>

            {{-- four years, a present for today or something that lasts --}}
            <template x-if="screen === 'govern'"><div class="zl-govern">
                <div>
                    <h2 class="st-h" x-html="say('turn', { n: spent.length + 1 })"></h2>
                    <div class="zl-spends"><template x-for="kind in pair()" :key="kind"><button type="button" class="zl-spend" @click="spend(kind)"><img :src="cfg.icons[kind]" alt=""><b x-html="say('spend.' + kind)"></b><small x-html="say('seen.' + (gift(kind) ? 'gift' : 'invest'))"></small></button></template></div>
                </div>
                <div class="zl-poll">
                    <ol><template x-for="n in 4" :key="n"><li :class="{ 'is-now': n === spent.length + 1 }"><template x-if="spent[n - 1]"><img :src="cfg.icons[spent[n - 1]]" :alt="plain('spend.' + spent[n - 1])"></template><template x-if="!spent[n - 1]"><span x-text="n"></span></template></li></template></ol>
                    <div aria-hidden="true" x-html="people()"></div>
                    <p class="zl-votes" role="status"><span x-html="say('votes', { votes: '<b>' + votes() + '</b>' })"></span><template x-if="spent.length"><em :class="{ 'is-up': change() > 0 }" x-text="(change() > 0 ? '▲ ' : '▼ ') + Math.abs(change())"></em></template></p>
                    <p class="zl-fades" :class="{ 'is-shown': spent.length }">{{ $t('fades') }}</p>
                </div>
            </div></template>

            <template x-if="screen === 'vote'"><div>
                <h2 class="st-h zp-big" x-html="say(won() ? 'won' : 'lost')"></h2>
                <p class="st-p" x-html="say('got', { votes: votes() })"></p>
                <div class="zg-real"><b>{{ $t('real') }}</b><p>{{ $t('memory') }}</p><p>{{ $t('cycle') }}</p>{!! $source('memory') !!}{!! $source('elections') !!}</div>
                <button type="button" class="st-btn" @click="go('twenty')">{{ $t('see') }}</button>
            </div></template>

            <template x-if="screen === 'twenty'"><div>
                <h2 class="st-h">{{ $t('twenty') }}</h2>
                <p class="zl-note is-good" x-html="say('end.' + ending())"></p>
                <div class="zg-real"><b>{{ $t('real') }}</b><p>{{ $t('lasts') }}</p><p>{{ $t('help') }}</p>{!! $source('lasts') !!}</div>
                <div class="zg-buttons"><button type="button" class="st-btn" @click="go('rule')">{{ $t('go') }}</button><button type="button" class="st-btn st-btn--soft" @click="govern()">{{ $t('govern_again') }}</button></div>
            </div></template>

            {{-- a rule: Norway's and the student's --}}
            <template x-if="screen === 'rule'"><div class="zl-half is-rule">
                <div class="zl-norway">
                    <div class="zl-flow" aria-hidden="true">@foreach (['earns' => '🛢️', 'saves' => '🏦', 'spends' => null] as $one => $icon)<span class="is-{{ $one }}">@if ($icon)<img src="{{ \App\Support\Icon::url($icon) }}" alt="">@else<b>{{ \App\Support\Money::percent($game['norway']['spends']) }}</b>@endif<small>{{ $t("flow.$one") }}</small></span>@endforeach</div>
                    <p>{{ $t('norway', ['spends' => \App\Support\Money::percent($game['norway']['spends'])]) }}</p>
                    <p><strong x-html="say('norway_has', { zeds: zgZeds(cfg.norway.has) })"></strong></p>
                    {!! $source('norway') !!}
                </div>
                <div>
                    <h2 class="st-h">{{ $t('rule') }}</h2>
                    <p class="zp-asks">{{ $t('rule_ask') }}</p>
                    <div class="zp-picks">@foreach ($game['rules'] as $one)<button type="button" class="st-choice" @click="rule = '{{ $one }}'; go('card')"><img src="{{ $game['icons'][$one] }}" alt=""><span>{{ $t("rules.$one") }}</span></button>@endforeach</div>
                </div>
            </div></template>

            <template x-if="screen === 'card'"><div class="zl-half is-card">
                <div class="zl-plan">
                    <h2 class="st-h">{{ $t('card') }}</h2>
                    <dl>
                        <div><dt>{{ $t('rows.month') }}</dt><dd><img :src="pig()" alt=""><b x-text="zgZeds(saved())"></b></dd></div>
                        <div><dt>{{ $t('rows.rule') }}</dt><dd><img :src="cfg.icons[rule]" alt=""><span x-html="say('rules.' + rule)"></span></dd></div>
                        <div><dt>{{ $t('rows.country') }}</dt><dd><template x-for="kind in lasted()" :key="kind"><img :src="cfg.icons[kind]" :alt="plain('spend.' + kind)"></template><template x-if="!lasted().length"><span>{{ $t('nothing') }}</span></template></dd></div>
                    </dl>
                </div>
                <div>
                    <h2 class="st-h">{{ $t('ideas.' . $game['idea']) }}</h2>
                    <p class="st-p">{{ $t('ideas_say.' . $game['idea']) }}</p>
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
    .zl { --base: #00805F; --extra: #FFB238; }
    .zl .zp-desk.is-wide { grid-template-columns: minmax(0, 1fr); } .st.zl .zl-half .st-p { max-width: none; } .zl .zp-pic { isolation: isolate; } .zl-half { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.05fr); gap: 48px; align-items: center; } .zl .zg-real { margin-bottom: 18px; } .st.zl .zg-real p { margin: 5px 0; font-size: 16px; } .st .zl-note { margin: 0 0 16px; font: 700 17px/1.4 "Manrope", "Open Sans", sans-serif; color: #33443E; } .st .zl-note.is-good { color: #016950; }
    /* 100 or 110 */
    .zl-ask { max-width: 860px; margin: 0 auto; text-align: center; } .st .zl-ask .st-p { max-width: none; margin: 0 0 6px; } .st .zl-ask .st-h { max-width: none; margin-bottom: 26px; } .zl-two { display: grid; grid-template-columns: minmax(0, 1fr) 132px minmax(0, 1fr); align-items: center; }
    .zl-prize { display: flex; flex-direction: column; align-items: center; gap: 5px; padding: 26px 18px 22px; border: 3px solid #DCE8E4; border-radius: 30px; background: linear-gradient(170deg, #E6F4FD, #F2FBF6); font: 700 19px/1.3 "Open Sans", sans-serif; color: #33443E; cursor: pointer; transition: transform .16s, border-color .16s, box-shadow .16s; } .zl-prize:hover, .zl-prize:focus-visible { transform: translateY(-5px); border-color: #00A47D; box-shadow: 0 22px 34px -24px rgba(15, 42, 34, .7); } .zl-prize > b { font: 800 42px/1.1 "Manrope", "Open Sans", sans-serif; letter-spacing: -.02em; color: #0F2A22; }
    .zl-pile { display: flex; flex-direction: column-reverse; align-items: center; height: 112px; } .zl-pile i { flex: none; width: 74px; height: 19px; margin-top: -10px; border-radius: 50%; background: linear-gradient(90deg, #E09A1B, #FFD36B 35%, #F6B73C 70%, #C98412); box-shadow: inset 0 -4px 0 -1px #B87710, inset 0 3px 3px rgba(255, 246, 214, .9); }
    .zl-wait { display: grid; gap: 8px; justify-items: center; font: 700 15px/1.25 "Manrope", "Open Sans", sans-serif; color: #44564F; text-align: center; } .zl-wait i { position: relative; width: 84px; height: 4px; border-radius: 9px; background: #9DB5AD; } .zl-wait i::after { content: ""; position: absolute; right: -2px; top: -6px; border: 8px solid transparent; border-left: 12px solid #9DB5AD; border-right: 0; }
    /* the two waits */
    .zl-lines { display: grid; gap: 22px; } .zl-line { position: relative; display: grid; grid-template-columns: 1fr auto 1fr; align-items: center; padding: 20px 14px 18px; border-radius: 28px; background: #F4F9F7; } .zl-line::before { content: ""; position: absolute; left: 25%; right: 25%; top: 50%; height: 5px; margin-top: -3px; border-radius: 9px; background: #BCD0C8; } .zl-line > span { position: relative; display: grid; grid-template-rows: 36px 34px minmax(36px, auto); justify-items: center; align-items: center; gap: 4px; text-align: center; } .zl-line b { font: 800 23px/1 "Manrope", "Open Sans", sans-serif; color: #44564F; } .zl-line small { align-self: start; font: 600 15px/1.25 "Open Sans", sans-serif; color: #33443E; }
    .zl-line span > i { display: grid; place-items: center; width: 24px; height: 24px; border: 5px solid #BCD0C8; border-radius: 99px; background: #fff; } .zl-line .is-on b { font-size: 29px; color: #016950; } .zl-line .is-on > i { width: 34px; height: 34px; border-color: #00A47D; background: #00A47D; } .zl-line .is-on > i::after { content: "✓"; color: #fff; font: 800 17px/1 "Manrope", sans-serif; } .zl-line > em { position: relative; margin-top: -46px; font: 800 14.5px/1.2 "Manrope", "Open Sans", sans-serif; color: #44564F; }
    .st .zl-prized { font-weight: 700; color: #0F2A22; }
    /* the phone */
    .zl-offers { display: grid; grid-template-columns: 246px minmax(0, 1fr) 210px; gap: 52px; align-items: center; } .zl-phone { --bg: #E9E2FF; position: relative; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 9px; height: 432px; padding: 34px 14px 20px; border: 9px solid #14231E; border-radius: 40px; background: radial-gradient(circle at 50% 44%, #fff 12%, var(--bg) 74%); box-shadow: 0 30px 50px -28px rgba(15, 42, 34, .75); text-align: center; } .zl-phone::before { content: ""; position: absolute; top: 10px; left: 50%; width: 66px; height: 13px; margin-left: -33px; border-radius: 99px; background: #14231E; }
    .zl-phone.is-glasses { --bg: #FFDCD1; } .zl-phone.is-pizza { --bg: #FFE7B8; } .zl-phone.is-shirt { --bg: #CDEFE2; } .zl-phone.is-skate { --bg: #CFE6FB; } .zl-phone.is-concert { --bg: #F8D3E8; }
    .zl-phone > img { width: 146px; height: 146px; object-fit: contain; mix-blend-mode: multiply; animation: zp-in .4s ease; transition: .5s; } .zl-phone > strong { font: 800 18px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .st .zl-ad { display: flex; flex-direction: column; margin: 0; padding: 8px 16px; border-radius: 15px; background: #B3261E; color: #fff; font: 800 17px/1.2 "Manrope", "Open Sans", sans-serif; transform: rotate(-2deg); } .zl-ad b { font-variant-numeric: tabular-nums; font-size: 22px; } .st .zl-ad.is-week { background: #0F2A22; transform: none; } .zl-phone.is-concert .zl-ad:not(.is-week) { background: #7A2660; transform: none; border-bottom-left-radius: 3px; }
    .st .zl-price { display: flex; align-items: baseline; gap: 10px; margin: 0; } .zl-price b { font: 800 31px/1 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zl-price s { font: 700 20px/1 "Manrope", "Open Sans", sans-serif; color: #8A3324; } .zl-phone.is-gone > img { opacity: .28; filter: grayscale(1); transform: scale(.86); } .zl-phone.is-gone .zl-price, .zl-phone.is-gone > strong { opacity: .55; }
    .zl-choose { min-height: 292px; display: flex; flex-direction: column; justify-content: center; } .st .zl-count { margin: 0 0 8px; font: 800 15px/1.3 "Manrope", "Open Sans", sans-serif; color: #016950; } .st .zl-choose .st-h { max-width: none; } .st .zl-trick { display: inline-flex; flex-wrap: wrap; align-items: center; gap: 2px 10px; margin: 4px 0 18px; padding: 10px 18px; border-radius: 18px; background: #FFF1C9; font: 700 17px/1.35 "Manrope", "Open Sans", sans-serif; color: #5C3B00; } .zl-trick b { font-weight: 800; } .zl-trick b::after { content: ":"; } .zl-choose [role=status] .st-btn { display: block; }
    .zl-pig { text-align: center; } .zl-pig img { width: 100%; max-width: 210px; height: auto; aspect-ratio: 1.15; object-fit: contain; animation: zl-pig .5s cubic-bezier(.3, 1.7, .5, 1); } .st .zl-pig p { display: grid; margin: 6px 0 0; font: 700 16px/1.3 "Open Sans", sans-serif; color: #33443E; } .zl-pig b { font: 800 30px/1.15 "Manrope", "Open Sans", sans-serif; color: #016950; } @keyframes zl-pig { from { transform: scale(.92); } }
    /* a year of savings */
    .zl-half.is-pig { grid-template-columns: minmax(0, .62fr) minmax(0, 1fr); } .zl-pig.is-big img { max-width: 330px; } .zl-year { margin: 0 0 16px; } .st .zl-year > p { margin: 0 0 7px; font: 800 16px/1.3 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zl-year > div { display: grid; grid-template-columns: repeat(12, minmax(0, 1fr)); gap: 4px; } .zl-year i { position: relative; height: 30px; border-radius: 8px; background: #E3ECE8; } .zl-year i.is-on { background: #7FD0B7; } .zl-year i img { position: absolute; left: 50%; top: 50%; width: 38px; height: 38px; margin: -19px 0 0 -19px; object-fit: contain; filter: drop-shadow(0 2px 3px rgba(15, 42, 34, .35)); }
    .st .zl-year ul { display: flex; flex-wrap: wrap; gap: 6px 22px; margin: 9px 0 0; padding: 0; list-style: none; } .zl-year li { display: flex; align-items: center; gap: 8px; } .zl-year li img { width: 26px; height: 26px; } .zl-year li b { display: block; font: 700 15px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zl-year li small { font: 600 14px/1.25 "Open Sans", sans-serif; color: #44564F; }
    /* 100 zeds through the years */
    .zl-half.is-grow { grid-template-columns: minmax(0, 1.25fr) minmax(0, 1fr); } .zl-chart { padding: 26px 26px 18px; border-radius: 30px; background: #F4F9F7; } .zl-bars { position: relative; display: flex; align-items: flex-end; gap: 3px; height: 236px; margin-top: 30px; } .zl-bars i { flex: 1; height: var(--all); border-radius: 5px 5px 0 0; background: #DDE8E3; } .zl-bars i.is-past { background: linear-gradient(0deg, var(--base) var(--part), var(--extra) 0); }
    .zl-bars > b { position: absolute; transform: translate(-50%, -8px); padding: 5px 12px; border-radius: 99px; background: #0F2A22; color: #fff; font: 800 17px/1.2 "Manrope", "Open Sans", sans-serif; white-space: nowrap; }
    .zl-chart input { -webkit-appearance: none; appearance: none; display: block; width: 100%; height: 12px; margin: 18px 0 14px; border-radius: 99px; background: linear-gradient(90deg, #00A47D var(--at), #DCE7E3 var(--at)); cursor: pointer; } .zl-chart input::-webkit-slider-thumb { -webkit-appearance: none; width: 32px; height: 32px; border-radius: 99px; border: 4px solid #fff; background: #00A47D; box-shadow: 0 4px 12px rgba(15, 42, 34, .4); } .zl-chart input::-moz-range-thumb { width: 26px; height: 26px; border-radius: 99px; border: 4px solid #fff; background: #00A47D; box-shadow: 0 4px 12px rgba(15, 42, 34, .4); } .zl-chart input:focus-visible { outline: 3px solid #0F2A22; outline-offset: 6px; }
    .st .zl-keys { display: flex; flex-wrap: wrap; gap: 4px 22px; margin: 0; font-size: 15px; line-height: 1.35; color: #33443E; } .zl-keys span { display: inline-flex; align-items: center; gap: 8px; } .zl-keys i { width: 16px; height: 16px; flex: none; border-radius: 5px; } .zl-keys .is-put { background: var(--base); } .zl-keys .is-interest { background: var(--extra); } .st .zl-grown { display: flex; flex-wrap: wrap; align-items: baseline; gap: 2px 14px; margin: 0 0 14px; } .zl-grown > span { font: 700 19px/1.3 "Manrope", "Open Sans", sans-serif; color: #33443E; } .zl-grown > b { font: 800 50px/1.1 "Manrope", "Open Sans", sans-serif; letter-spacing: -.02em; color: #016950; }
    /* the government */
    .zl-govern { display: grid; grid-template-columns: minmax(0, 1.3fr) minmax(0, 1fr); gap: 40px; align-items: center; } .st .zl-govern .st-h { max-width: none; margin-bottom: 20px; } .zl-spends { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; } .zl-spend { display: flex; flex-direction: column; align-items: center; gap: 8px; min-height: 264px; padding: 24px 16px 20px; border: 3px solid #DCE8E4; border-radius: 30px; background: linear-gradient(170deg, #E6F4FD, #F2FBF6); text-align: center; cursor: pointer; animation: zp-in .4s ease; transition: transform .16s, border-color .16s, box-shadow .16s; } .zl-spend:hover, .zl-spend:focus-visible { transform: translateY(-5px); border-color: #00A47D; box-shadow: 0 22px 34px -24px rgba(15, 42, 34, .7); } .zl-spend img { width: 116px; height: 116px; object-fit: contain; } .zl-spend b { font: 800 20px/1.25 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zl-spend small { margin-top: auto; font: 600 15.5px/1.3 "Open Sans", sans-serif; color: #44564F; }
    .zl-poll { padding: 22px 24px; border-radius: 30px; background: #F4F9F7; } .st .zl-poll ol { display: flex; gap: 8px; margin: 0 0 16px; padding: 0; list-style: none; } .zl-poll li { flex: 1; display: grid; place-items: center; height: 50px; border: 2px dashed #BCD0C8; border-radius: 16px; font: 800 17px/1 "Manrope", "Open Sans", sans-serif; color: #44564F; } .zl-poll li:has(img) { border: 2px solid #BCD0C8; background: #fff; } .zl-poll li.is-now { border: 3px solid #00A47D; background: #fff; color: #016950; } .zl-poll li img { width: 36px; height: 36px; object-fit: contain; }
    .zl-poll svg { display: block; width: 100%; height: auto; } .zl-poll g { fill: #C3D1CB; } .zl-poll g.is-on { fill: #00A47D; } .zl-poll .is-half { stroke: #0F2A22; stroke-width: .07; stroke-dasharray: .24 .16; } .st .zl-votes { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 2px 12px; margin: 14px 0 0; font: 700 18px/1.35 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zl-votes b { font-size: 25px; font-weight: 800; } .zl-votes em { padding: 3px 12px; border-radius: 99px; background: #FBE3DB; color: #8A2E12; font: 800 16px/1.3 "Manrope", "Open Sans", sans-serif; } .zl-votes em.is-up { background: #DDF6EC; color: #016950; } .st .zl-fades { margin: 6px 0 0; font-size: 15px; line-height: 1.35; color: #33443E; visibility: hidden; } .st .zl-fades.is-shown { visibility: visible; }
    /* twenty years later: where each thing that lasted is in the picture */
    .zl .zp-pic .zl-lasts { position: absolute; inset: 0; animation: zl-lasts .9s .35s both; } @keyframes zl-lasts { from { opacity: 0; } }
    .zl-lasts.is-school { clip-path: polygon(0 40%, 38% 40%, 38% 56%, 34.8% 58%, 34.8% 74.5%, 32.6% 74.8%, 32.6% 80%, 0 80%); } .zl-lasts.is-clinic { clip-path: polygon(66.7% 48.4%, 79% 48.4%, 79% 45%, 88% 45%, 88% 48.4%, 100% 48.4%, 100% 80%, 69.4% 80%, 68.2% 74%, 66.7% 70%); } .zl-lasts.is-bridge { clip-path: polygon(42% 50%, 58% 50%, 58% 62%, 68% 73%, 69.6% 80%, 70.6% 88.6%, 70.6% 100%, 29.4% 100%, 29.4% 80.5%, 32% 75%, 34.4% 72%, 42% 62%); } .zl-lasts.is-energy { clip-path: polygon(34% 0, 72% 0, 72% 47%, 38% 47%, 38% 41.4%, 34% 41.4%); }
    .zl .is-twenty { grid-template-columns: minmax(0, 1.16fr) minmax(0, 1fr); align-items: start; } .zl .is-twenty .zp-side { grid-column: 2; grid-row: 1 / 3; align-self: center; } .st .zl-left { grid-column: 1; display: grid; grid-template-columns: 1fr 1fr; gap: 7px 10px; margin: -18px 0 0; padding: 0; list-style: none; } .zl-left li { display: grid; grid-template-columns: 32px minmax(0, 1fr) 22px; gap: 9px; align-items: center; padding: 5px 10px; border-radius: 16px; background: #EAF9F3; } .zl-left li > img { width: 32px; height: 32px; object-fit: contain; } .zl-left b { display: block; font: 800 15px/1.15 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zl-left small { display: block; font: 600 14px/1.2 "Open Sans", sans-serif; color: #33443E; } .zl-left i { display: grid; place-items: center; width: 22px; height: 22px; border-radius: 99px; background: #00805F; color: #fff; font: 800 14px/1 "Manrope", sans-serif; } .zl-left .is-gone { background: #F1F3F2; } .zl-left .is-gone > img { filter: grayscale(1); opacity: .6; } .zl-left .is-gone i { background: #7B8A84; }
    .zl .is-twenty .zg-real { margin: 0; }
    /* Norway */
    .zl-norway { padding: 28px 28px 24px; border-radius: 30px; background: linear-gradient(170deg, #DDF2FF, #E6F8EC 70%); } .zl-flow { display: grid; grid-template-columns: 1fr 1.4fr 1fr; gap: 26px; margin-bottom: 18px; } .zl-flow > span { --h: 122px; position: relative; display: grid; grid-template-rows: var(--h) auto; justify-items: center; align-items: center; gap: 6px; text-align: center; } .zl-flow > span + span::before { content: ""; position: absolute; left: -20px; top: calc(var(--h) / 2 - 9px); border: 9px solid transparent; border-left: 14px solid #6E9C8D; border-right: 0; } .zl-flow img { width: 78px; height: 78px; object-fit: contain; } .zl-flow .is-saves img { width: 122px; height: 122px; } .zl-flow b { display: grid; place-items: center; width: 62px; height: 62px; border-radius: 99px; background: #FFB238; font: 800 18px/1 "Manrope", "Open Sans", sans-serif; color: #3B2600; } .zl-flow small { font: 800 15px/1.25 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .st .zl-norway p { margin: 0 0 8px; font-size: 17px; line-height: 1.45; color: #33443E; } .zl-norway strong { color: #0F2A22; } .zl-norway a { font-size: 13px; color: #33443E; text-decoration: underline; }
    .zl-plan { padding: 28px 30px; border-radius: 30px; background: linear-gradient(170deg, #DDF2FF, #E6F8EC 70%); } .zl-plan dl { display: grid; gap: 16px; margin: 0; } .zl-plan dt { margin-bottom: 4px; font: 700 15px/1.3 "Open Sans", sans-serif; color: #33443E; } .zl-plan dd { display: flex; align-items: center; gap: 12px; min-height: 46px; margin: 0; font: 800 19px/1.3 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zl-plan dd b { font-size: 28px; } .zl-plan dd img { width: 46px; height: 46px; object-fit: contain; mix-blend-mode: multiply; }

    .is-hybrid .zl-spend b { font-size: 17px; } .is-hybrid .zl-spend img { width: 88px; height: 88px; } .is-hybrid .zl-phone > img { width: 112px; height: 112px; } .is-hybrid .zl-phone > strong { font-size: 16px; } .st.is-hybrid .zl-ad { font-size: 15px; } .st.is-hybrid .zl-note { font-size: 15.5px; } .is-hybrid .zl-year li b { font-size: 14px; } .is-hybrid .zl-left b { font-size: 14px; } .is-hybrid .zl-left small { font-size: 13px; } .st.is-hybrid .zl-votes { font-size: 16px; } .zl-votes .zv-hy-e b { font-size: inherit; }
    @media (min-width: 901px) { .is-hybrid .is-twenty { grid-template-columns: minmax(0, 1fr) minmax(0, 1.14fr); } .st.is-hybrid .zl-left { gap: 6px 8px; margin-top: -24px; } .is-hybrid .zl-left li { gap: 7px; grid-template-columns: 30px minmax(0, 1fr) 20px; padding: 3px 7px; } .is-hybrid .zl-left li > img { width: 30px; height: 30px; } .is-hybrid .zl-left i { width: 20px; height: 20px; } }
    @media (max-width: 1240px) and (min-width: 901px) { .zl-offers { gap: 34px; grid-template-columns: 236px minmax(0, 1fr) 170px; } .zl-half { gap: 34px; } }
    @media (max-width: 900px) {
        .zl-half, .zl-half.is-pig, .zl-half.is-grow, .zl-govern { grid-template-columns: minmax(0, 1fr); gap: 16px; } .st .zl-ask .st-h { margin-bottom: 14px; } .zl-two { grid-template-columns: minmax(0, 1fr); gap: 10px; } .zl-prize { padding: 14px; border-radius: 22px; font-size: 17px; } .zl-prize > b { font-size: 32px; } .zl-pile { height: 84px; } .zl-pile i { width: 58px; height: 15px; margin-top: -8px; } .zl-wait i { width: 4px; height: 26px; } .zl-wait i::after { right: -6px; top: auto; bottom: -4px; border: 8px solid transparent; border-top: 12px solid #9DB5AD; border-bottom: 0; }
        .zl .is-twenty { grid-template-columns: minmax(0, 1fr); } .zl .is-twenty .zp-side { grid-column: 1; grid-row: auto; } .st .zl-left { margin: 0; grid-template-columns: minmax(0, 1fr); gap: 6px; } .zl-lines { gap: 10px; } .zl-line { padding: 10px 8px; border-radius: 20px; } .zl-line b { font-size: 19px; } .zl-line .is-on b { font-size: 23px; } .zl-line small { font-size: 14px; } .zl-line > em { font-size: 13px; }
        .zl-offers { grid-template-columns: minmax(0, 1fr) 118px; gap: 12px 14px; } .zl-phone { height: 296px; width: 206px; justify-self: center; padding: 28px 10px 12px; gap: 5px; border-width: 7px; border-radius: 32px; } .zl-phone > img { width: 98px; height: 98px; } .zl-phone > strong { font-size: 16px; } .st .zl-ad { padding: 6px 12px; font-size: 15px; } .zl-ad b { font-size: 18px; } .zl-price b { font-size: 24px; } .zl-price s { font-size: 17px; } .zl-choose { grid-row: 2; grid-column: 1 / 3; min-height: 0; } .st .zl-pig p { font-size: 14px; } .zl-pig b { font-size: 21px; } .st .zl-trick { font-size: 15px; margin-bottom: 12px; padding: 8px 14px; } .zl-pig.is-big img { max-width: 130px; }
        .zl-year i { height: 24px; } .zl-year i img { width: 28px; height: 28px; margin: -14px 0 0 -14px; } .st .zl-year ul { gap: 4px 14px; } .zl-chart { padding: 14px 14px 12px; border-radius: 22px; } .zl-bars { height: 150px; gap: 2px; } .zl-grown > b { font-size: 36px; }
        .zl-spends { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; } .zl-spend { min-height: 0; padding: 14px 10px; border-radius: 22px; } .zl-spend img { width: 70px; height: 70px; } .zl-spend b { font-size: 16px; } .is-hybrid .zl-spend b { font-size: 14px; } .zl-spend small { font-size: 14px; } .is-hybrid .zl-phone > img { width: 84px; height: 84px; } .zl-poll { padding: 14px; border-radius: 22px; } .zl-poll li { height: 42px; } .zl-poll li img { width: 28px; height: 28px; } .st .zl-poll ol { margin-bottom: 10px; } .st .zl-votes { margin-top: 9px; font-size: 16px; }
        .zl-norway { padding: 16px; border-radius: 22px; } .zl-flow img { width: 52px; height: 52px; } .zl-flow > span { --h: 80px; } .zl-flow .is-saves img { width: 80px; height: 80px; } .zl-flow b { width: 48px; height: 48px; font-size: 15px; } .zl-flow { margin-bottom: 12px; } .st .zl-norway p { font-size: 15px; } .zl-plan { padding: 18px; border-radius: 22px; } .zl-plan dl { gap: 10px; }
    }
    @media (prefers-reduced-motion: reduce) { .zl .zp-pic .zl-lasts, .zl-pig img, .zl-spend, .zl-phone > img { animation: none; } }
</style>
<script>
    window.zlLater = function (cfg) {
        const fresh = () => ({ cookie: null, asks: [], at: 0, did: [], answer: null, left: 899, years: 10, spent: [], rule: null, sides: cfg.term.map(() => Math.random() < .5) });
        const lasting = cfg.term.map((pair) => pair[1]), goals = Object.entries(cfg.goals);
        let timer = null;

        return {
            ...zpDesk(cfg), ...fresh(), screen: 'start',
            go(screen) {
                this.screen = screen;
                clearInterval(timer);
                if (screen === 'offers') timer = setInterval(() => { this.left = Math.max(0, this.left - 1); }, 1000);
                if (screen === 'card') zgPiece('end');
                this.settle();
            },
            again() { Object.assign(this, fresh()); this.go('start'); },
            picture() { return { start: 'start', country: 'vote', vote: 'vote', twenty: 'bad' }[this.screen]; },

            prefer(what) { this.asks.push(what); if (this.asks.length === 2) this.go('found'); else this.settle(); },
            found() { return { 'now later': 'today', 'later later': 'waits', 'now now': 'before', 'later now': 'turned' }[this.asks.join(' ')]; },

            offer() { return cfg.offers[this.at]; },
            /** The offer that ends today: the time it says is left. */
            clock() { return Math.floor(this.left / 60) + ':' + String(this.left % 60).padStart(2, '0'); },
            part() { return Math.round(100 * this.offer().price / cfg.payments) / 100; },
            decide(what) { this.answer = this.did[this.at] = what; this.settle(); },
            spared() { return this.answer === 'wait' && this.offer().saves; },
            next() { this.answer = null; if (this.at + 1 < cfg.offers.length) { this.at++; this.settle(); } else this.go('pig'); },

            saved() { return cfg.offers.reduce((all, one, i) => all + (one.saves && this.did[i] === 'wait' ? one.price : 0), 0); },
            most() { return cfg.offers.reduce((all, one) => all + (one.saves ? one.price : 0), 0); },
            /** The piggy bank as full as it is of what could be saved. */
            pig() { const full = 100 * this.saved() / this.most(); return cfg.pigs.reduce((best, one) => Math.abs(one[0] - full) < Math.abs(best[0] - full) ? one : best)[1]; },
            /** What twelve months like this one pay for, one thing after the other, and the month each one comes in. */
            reach(month) { let all = 0; return month ? goals.map(([name, price]) => ({ name, at: Math.ceil((all += price) / month) })).filter((goal) => goal.at <= 12) : []; },
            rows() {
                const you = this.saved(), most = this.most(), row = (who, month) => { const reached = this.reach(month); return { who, month, goals: reached, last: 12 }; };
                return you === most ? [row('you', you)] : [...(you ? [row('you', you)] : []), row('most', most)];
            },

            grown(n) { return Math.round(cfg.ask.less * (1 + cfg.rate) ** n); },
            yearsSay() { return this.years === 1 ? this.say('one_year') : this.say('years', { n: this.years }); },
            plainYears() { const box = document.createElement('div'); box.innerHTML = this.yearsSay(); return box.textContent; },

            gift(kind) { return !lasting.includes(kind); },
            pair() { const y = this.spent.length, two = cfg.term[y] ?? []; return this.sides[y] ? [...two].reverse() : two; },
            spend(kind) { this.spent.push(kind); if (this.spent.length === cfg.term.length) this.go('vote'); else this.settle(); },
            /** What each choice did to the votes, half of it every year that passes. */
            after(choices) { return Math.round(choices.reduce((all, kind, i) => all + (this.gift(kind) ? cfg.votes.gift : cfg.votes.invest) * cfg.votes.left ** (choices.length - 1 - i), cfg.votes.begin)); },
            votes() { return this.after(this.spent); },
            change() { return this.votes() - this.after(this.spent.slice(0, -1)); },
            won() { return this.votes() > 50; },
            lasted() { return this.spent.filter((kind) => !this.gift(kind)); },
            ending() { return !this.won() ? 'lost' : this.lasted().length ? 'won' : 'empty'; },
            govern() { this.spent = []; this.sides = cfg.term.map(() => Math.random() < .5); this.go('govern'); },
            /** A hundred voters in columns of five: the ones with the student from the left, and the line of the half. */
            people() {
                const one = (i) => `<g class="${i < this.votes() ? 'is-on' : ''}" transform="translate(${Math.floor(i / 5)} ${(i % 5) * 1.3})"><circle cx=".5" cy=".32" r=".22"/><path d="M.15 1.16V.93a.35.35 0 0 1 .7 0v.23z"/></g>`;
                return `<svg viewBox="0 0 20 6.5">${Array.from({ length: 100 }, (_, i) => one(i)).join('')}<path class="is-half" d="M10 0V6.5"/></svg>`;
            },
        };
    };
</script>
@endsection
