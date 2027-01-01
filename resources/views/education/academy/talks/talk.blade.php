@extends('layouts.profile')

@section('title', __('talks.title'))
@section('no_page_back', '1')

{{-- A conversation of the Language School (Student\TalksController::talk, App\Support\Talks): two people talk beside a
     picture, a line at a time. Three times they stop and the student decides, with a picture for each option: right, and
     they go on; wrong, and there is a hint and another try. The key words are buttons that say what they mean, and each
     line can have its translation under it. What is said is in the language chosen; the rest of the page, in its own. --}}
@section('content')
@include('partials.story')
@php
    $t = fn ($key, $with = []) => __('talks.' . $key, $with);
    $to = fn ($lang, $level) => route('academy.talks.talk', ['scene' => $scene, 'lang' => $lang, 'level' => $level]);
    $other = $level === 'easy' ? 'full' : 'easy';
    $menu = route('academy.talks', ['lang' => $lang, 'level' => $asked]);
    // the buttons at the end, in one language so that they fit side by side
    [$again, $others] = \App\Support\Hybrid::without(fn () => [__('talks.again', ['level' => __('talks.levels.' . $other)]), __('talks.all')]);
@endphp
<div class="st zt" x-data="ztTalk(@js($play + ['lang' => $lang, 'help' => $help]))">
    @include('education.holistonomy._shell', ['back' => [$menu, $t('all')]] + (\App\Support\Hybrid::on() ? ['sub' => ''] : []))
    <section class="st-part">
        <div class="zt-desk">
            <div class="zt-side">
                <div class="zt-bar">
                    <label><span>{{ $t('language') }}</span><select onchange="location = this.value">@foreach ($languages as $code => $name)<option value="{{ $to($code, $asked) }}" @selected($code === $lang)>{{ $name }}</option>@endforeach</select></label>
                    <label><span>{{ $t('level') }}</span><select onchange="location = this.value">@foreach (\App\Support\Talks::LEVELS as $one_level)<option value="{{ $to($lang, $one_level) }}" @selected($one_level === $level)>{{ $t('levels.' . $one_level) }}</option>@endforeach</select></label>
                    <label><span>{{ $t('help') }}</span><select x-model="help"><option value="">–</option>@foreach ($languages as $code => $name)@if ($code !== $lang)<option value="{{ $code }}">{{ $name }}</option>@endif @endforeach</select></label>
                </div>
                <figure class="st-pic zt-pic"><template x-for="(url, i) in cfg.pictures" :key="url"><img :src="url" alt="" x-show="i === part" width="1200" height="750"></template>
                    <template x-if="word && !over"><p class="zt-means" aria-live="polite"><b lang="{{ $lang }}" x-text="now.words[word - 1][0]"></b> <span lang="{{ $lang }}" x-text="now.words[word - 1][1]"></span><template x-if="help"><small :lang="help" x-text="cfg.texts[help].words[word - 1].join(help === 'fr' ? '\u00A0: ' : ': ')"></small></template></p></template>
                </figure>
                <div class="zt-words" lang="{{ $lang }}">
                    <template x-for="n in heard" :key="n"><button type="button" :class="{ 'is-on': word === n }" @click="word = word === n ? 0 : n" x-text="now.words[n - 1][0]"></button></template>
                </div>
            </div>

            <div class="zt-talk" :class="{ 'is-helped': help }">
                <template x-if="!over"><div class="zt-log" x-ref="log" aria-live="polite" @click="tap($event)" @keydown.enter.prevent="tap($event)">
                    <template x-for="line in said" :key="line.n">
                        <div class="zt-line" :class="{ 'is-second': line.second }">
                            <img :src="cfg.faces[line.who]" alt="" width="46" height="46">
                            <div><small lang="{{ $lang }}" x-text="now.who[line.who]"></small><p lang="{{ $lang }}" x-html="now.lines[line.n]"></p><template x-if="help"><p class="zt-under" :lang="help" x-text="plain(cfg.texts[help].lines[line.n])"></p></template></div>
                        </div>
                    </template>
                </div></template>

                {{-- the student decides --}}
                <template x-if="asking && !over"><div class="zt-ask" :class="{ 'is-hinted': wrong.length }">
                    <h2 lang="{{ $lang }}" x-html="now.ask[part][0]"></h2>
                    <template x-if="help"><p class="zt-under" :lang="help" x-text="plain(cfg.texts[help].ask[part][0])"></p></template>
                    <div class="zt-options" :class="`is-${now.options[part].length}`">
                        <template x-for="(one, i) in now.options[part]" :key="i">
                            <button type="button" lang="{{ $lang }}" :class="{ 'is-wrong': wrong.includes(i), 'is-right': chosen && i === cfg.right[part], 'is-big': one.big }" :disabled="chosen || wrong.includes(i)" @click="choose(i)">
                                <template x-if="one.picture"><img :src="one.picture" alt="" :class="{ 'is-small': one.small }"></template>
                                <template x-if="one.digits"><em x-text="one.digits"></em></template>
                                <template x-if="one.money.length"><span class="zt-money" aria-hidden="true"><template x-for="(coin, c) in one.money" :key="c"><i :class="coin >= 5 ? 'is-note' : 'is-coin'" x-text="coin"></i></template></span></template>
                                <b x-html="whole(one.label)"></b>
                                <template x-if="one.note"><small x-text="one.note"></small></template>
                                <template x-if="one.tag.length"><span class="zt-tag" :class="{ 'is-pack': one.tag.length > 1 }"><template x-for="(figure, f) in one.tag" :key="f"><i :class="{ 'is-price': f === 0, 'is-each': f === 2 }" x-text="figure"></i></template></span></template>
                                <template x-if="help && one.label && !one.big"><small class="zt-under" :lang="help" x-html="whole(cfg.texts[help].options[part][i].label + (one.note ? ' – ' + cfg.texts[help].options[part][i].note : ''))"></small></template>
                            </button>
                        </template>
                    </div>
                    <p class="zt-hint" aria-live="polite" x-show="wrong.length && !chosen"><b>{{ $t('not_yet') }}</b> <span lang="{{ $lang }}" x-text="plain(now.ask[part][1])"></span><template x-if="help"><small :lang="help" x-text="plain(cfg.texts[help].ask[part][1])"></small></template></p>
                </div></template>

                <template x-if="!over"><div class="zt-go">
                    <p class="zt-yes" x-show="asking && chosen">✓ {{ $t('yes') }}</p>
                    <button type="button" class="st-btn" x-ref="next" x-show="!asking || chosen" @click="next()">{{ $t('next') }} →</button>
                </div></template>

                {{-- the end: how it went and the words learnt --}}
                <template x-if="over"><div class="zt-end">
                    <div class="zt-top"><h2 class="st-h">{{ $t('over') }}</h2><p class="zt-score" x-text="@js($t('score', ['n' => '#n', 'all' => '#all'])).replaceAll('#n', first).replaceAll('#all', 3)"></p></div>
                    <h3>{{ $t('learnt') }}</h3>
                    <dl lang="{{ $lang }}"><template x-for="(one, i) in now.words" :key="i"><div><dt><span x-text="one[0]"></span><template x-if="help"><small :lang="help" x-text="cfg.texts[help].words[i][0]"></small></template></dt><dd x-text="one[1]"></dd></div></template></dl>
                    <div class="zg-buttons"><a class="st-btn" href="{{ $menu }}">{{ $others }}</a><a class="st-btn st-btn--soft" href="{{ $to($lang, $other) }}">{{ $again }}</a></div>
                </div></template>
            </div>
        </div>
    </section>
</div>
<style>
    .st.zt .st-part { justify-content: flex-start; }
    .zt-bar { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px; margin-bottom: 10px; } .zt-bar label { display: block; margin: 0; } .zt-bar span { display: block; margin: 0 0 2px 13px; font: 700 13px/1.2 "Manrope", "Open Sans", sans-serif; color: #44564F; }
    .zt-bar select { width: 100%; height: 36px; padding: 0 30px 0 13px; border: 1px solid #B9D3CB; border-radius: 99px; background-color: #fff; font: 800 14px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; cursor: pointer; text-overflow: ellipsis; } .zt-bar select:hover { border-color: #00A47D; }
    .zt-desk { --h: max(440px, calc(var(--st-screen) - 123px)); display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.02fr); gap: 24px; align-items: start; }
    .zt-side { display: flex; flex-direction: column; height: var(--h); min-width: 0; } .zt-pic { flex: 0 1 auto; min-height: 0; aspect-ratio: 16 / 10; } .zt-bar, .zt-words { flex: none; }
    .zt-pic img { display: block; width: 100%; height: 100%; object-fit: cover; object-position: 50% 40%; animation: zt-pic .5s; } @keyframes zt-pic { from { opacity: 0; } }
    .zt-words { display: flex; flex-wrap: wrap; gap: 7px; min-height: 36px; margin-top: 11px; } .zt-words button { padding: 6px 14px; border: 2px solid #F2C86A; border-radius: 99px; background: #FFF7E2; font: 800 14px/1.3 "Manrope", "Open Sans", sans-serif; color: #5E3F00; cursor: pointer; animation: zg-news .45s cubic-bezier(.3, 1.7, .5, 1); } .zt-words button.is-on, .zt-words button:hover { background: #F2C86A; }
    .st .zt-means { position: absolute; left: 12px; right: 12px; bottom: 12px; margin: 0; padding: 10px 16px; border-radius: 16px; box-shadow: 0 12px 28px -10px rgba(15, 42, 34, .6); background: #FFF3D6; font-size: 16px; line-height: 1.4; color: #2B2412; } .zt-means b::after { content: ":"; } .zt-means small { display: block; margin-top: 2px; font-size: 14px; color: #6B5320; }
    .zt-talk { display: flex; flex-direction: column; height: var(--h); padding: 14px 16px; border-radius: 26px; background: linear-gradient(170deg, #E6F4FD, #F2FBF6); }
    /* what no longer fits goes away softly at the top */ .zt-log { flex: 1 1 0; min-height: 0; overflow-y: auto; display: flex; flex-direction: column; gap: 9px; padding: 0 4px 6px 0; -webkit-mask-image: linear-gradient(transparent, #000 16px); mask-image: linear-gradient(transparent, #000 16px); } .zt-log > :first-child { margin-top: auto; }
    .zt-line { flex: none; display: flex; align-items: flex-end; gap: 9px; max-width: 93%; animation: zt-say .35s cubic-bezier(.3, 1.4, .5, 1); } @keyframes zt-say { from { opacity: 0; transform: translateY(14px); } }
    .zt-line.is-second { align-self: flex-end; flex-direction: row-reverse; } .zt-line > img { width: 46px; height: 46px; flex: none; border-radius: 99px; background: #fff; border: 2px solid #fff; box-shadow: 0 4px 12px -4px rgba(15, 42, 34, .5); }
    .zt-line > div { padding: 8px 15px 9px; border-radius: 20px 20px 20px 5px; background: #fff; box-shadow: 0 8px 18px -14px rgba(15, 42, 34, .7); } .zt-line.is-second > div { border-radius: 20px 20px 5px 20px; background: #DDF6EC; }
    .zt-line small { display: block; font: 800 13px/1.2 "Manrope", "Open Sans", sans-serif; color: #4C6059; } .st .zt-line p { margin: 2px 0 0; font-size: 17px; line-height: 1.38; color: #0F2A22; }
    .st .zt .zt-under, .st .zt-talk .zt-under { margin-top: 3px; font: 400 14px/1.35 "Open Sans", sans-serif; color: #4C6059; }
    .zt-word { padding: 0 4px; border-radius: 7px; background: #FFE9B5; font-weight: 700; cursor: pointer; -webkit-box-decoration-break: clone; box-decoration-break: clone; } .zt-word:hover, .zt-word:focus-visible { background: #F2C86A; }
    .zt-ask { flex: none; margin-top: 10px; padding: 11px 14px; border-radius: 20px; background: #fff; box-shadow: 0 14px 30px -20px rgba(15, 42, 34, .7); animation: zt-say .35s; } .st .zt-ask h2 { margin: 0; font: 800 18px/1.25 "Manrope", "Open Sans", sans-serif; color: #0F2A22; text-transform: none; text-align: center; } .st .zt-ask > .zt-under { text-align: center; }
    .zt-options { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 9px; margin-top: 9px; } .zt-options.is-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .zt-options button { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 3px; padding: 8px 7px; border: 3px solid #DCE8E4; border-radius: 18px; background: #F9FCFB; color: #0F2A22; cursor: pointer; transition: transform .15s, border-color .15s; } .zt-options button:hover:not(:disabled), .zt-options button:focus-visible { transform: translateY(-3px); border-color: #00A47D; }
    .zt-options img { width: 66px; height: 66px; object-fit: contain; } .zt-options img.is-small { transform: scale(.72); transform-origin: 50% 100%; } .zt-options :is(b, small) { max-width: 100%; overflow-wrap: anywhere; hyphens: auto; } .zt-long { display: inline-block; max-width: 100%; } .zt-options b { font: 700 15px/1.2 "Manrope", "Open Sans", sans-serif; text-align: center; } .is-helped .zt-options img { width: 54px; height: 54px; } .is-helped .is-hinted .zt-options img { width: 42px; height: 42px; } .is-helped .zt-options em { height: 42px; margin: 6px 0; } .is-helped .zt-money { min-height: 50px; } .zt-options .is-big { min-height: 92px; } .is-helped .zt-options .is-big { min-height: 68px; } .zt-options .is-big b { font-size: 25px; font-weight: 800; } .zt-options small { font-size: 13px; line-height: 1.25; color: #4C6059; text-align: center; } .st .zt-options .zt-under { font-size: 13px; margin: 0; }
    .zt-options em { display: grid; place-items: center; height: 54px; padding: 0 12px; margin: 10px 0; border-radius: 13px; background: #0F2A22; color: #fff; font: 800 20px/1 "Manrope", "Open Sans", sans-serif; letter-spacing: .06em; white-space: nowrap; }
    .zt-options button:disabled { cursor: default; } .zt-options .is-wrong { border-color: #F2B8A2; background: #FFF6F2; opacity: .6; } .zt-options .is-right { border-color: #00A47D; background: #E2F7F0; }
    /* a shop's label: the price big, the rest small under it */ .zt-tag { display: flex; flex-wrap: wrap; align-items: baseline; justify-content: center; gap: 0 9px; } .zt-tag i { font: 700 14px/1.4 "Manrope", "Open Sans", sans-serif; color: #2B2412; white-space: nowrap; }
    .zt-tag .is-price { padding: 1px 10px; border-radius: 7px; background: #FFF1B8; font-weight: 800; font-size: 17px; } .zt-tag.is-pack .is-price { flex: 0 0 auto; font-size: 21px; } .zt-tag .is-each { flex-basis: 100%; text-align: center; font: 400 12px/1.35 "Open Sans", sans-serif; color: #4C6059; }
    .zt-money { display: flex; align-items: center; justify-content: center; gap: 4px; min-height: 62px; } .zt-money i { display: grid; place-items: center; font: 800 17px/1 "Manrope", "Open Sans", sans-serif; } .zt-money .is-coin { width: 40px; height: 40px; border-radius: 99px; border: 4px solid #C98A12; background: radial-gradient(circle at 35% 30%, #FFE79C, #F0B93A); color: #6B4300; } .zt-money .is-coin + .is-coin { margin-left: -9px; } .zt-money .is-note { width: 88px; height: 48px; border-radius: 7px; border: 3px solid #0B7D61; background: linear-gradient(120deg, #BFF0DD, #7ED9B9); color: #064E3B; font-size: 22px; }
    .st .zt-hint { margin: 8px 0 0; padding: 7px 14px; border-radius: 13px; background: #FFF0E9; font-size: 15px; line-height: 1.35; color: #4A2412; } .zt-hint b { color: #9A3412; } .zt-hint small { display: block; font-size: 13px; line-height: 1.3; color: #6B4B3C; }
    .zt-go { flex: none; display: flex; align-items: center; justify-content: flex-end; gap: 14px; min-height: 0; } .zt-go .st-btn { margin-top: 10px; padding: 10px 24px; } .st .zt-yes { margin: 10px 0 0; font: 800 18px/1.2 "Manrope", "Open Sans", sans-serif; color: #016950; }
    .zt-end { margin: auto 0; } .zt-top { display: flex; flex-wrap: wrap; align-items: baseline; justify-content: space-between; gap: 2px 14px; margin-bottom: 8px; } .st .zt-end .st-h { margin: 0; font-size: 23px; } .st .zt-score { margin: 0; font: 700 16px/1.3 "Manrope", "Open Sans", sans-serif; color: #016950; } .st .zt-end h3 { margin: 0 0 7px; font: 800 16px/1.3 "Manrope", "Open Sans", sans-serif; color: #0F2A22; text-transform: none; }
    .zt-end dl { display: grid; gap: 5px; margin: 0; } .zt-end dl > div { display: grid; grid-template-columns: 148px minmax(0, 1fr); gap: 12px; align-items: baseline; padding: 5px 13px; border-radius: 12px; background: #fff; } .zt-end dt { font: 800 15px/1.3 "Manrope", "Open Sans", sans-serif; color: #5E3F00; overflow-wrap: anywhere; hyphens: auto; } .zt-end dd { margin: 0; font-size: 14.5px; line-height: 1.35; color: #33443E; } .zt-end dt small { display: block; font: 400 13px/1.3 "Open Sans", sans-serif; color: #4C6059; } .zt-end .zg-buttons { margin-top: 12px; } .zt-end .st-btn { padding: 10px 18px; font-size: 15px; }
    @media (max-width: 900px) {
        .zt-bar { gap: 6px; margin-bottom: 8px; } .zt-bar select { padding: 0 22px 0 10px; font-size: 13px; } .zt-desk { grid-template-columns: 1fr; gap: 10px; } .zt-side { height: auto; } .zt-pic { aspect-ratio: 16 / 7.4; } .zt-pic img { object-position: 50% 32%; } .st .zt-means { left: 7px; right: 7px; bottom: 7px; padding: 7px 12px; font-size: 14.5px; line-height: 1.32; } .zt-means small { font-size: 13px; } .zt-words { margin-top: 7px; min-height: 0; } .zt-words button { padding: 4px 11px; }
        .zt-talk { height: auto; min-height: 330px; padding: 11px; border-radius: 20px; } .zt-log { flex: none; overflow: visible; padding: 0; -webkit-mask-image: none; mask-image: none; } .st .zt-line p { font-size: 16px; } .zt-line > img { width: 38px; height: 38px; } .zt-ask { padding: 10px 8px; } .zt-options { gap: 6px; } .zt-options button { padding: 6px 4px; border-width: 2px; } .zt-options img { width: 58px; height: 58px; } .zt-options b { font-size: 14px; } .zt-options em { padding: 0 6px; font-size: 16px; height: 44px; } .zt-options .is-big b { font-size: 21px; } .zt-tag i { font-size: 13px; padding: 1px 6px; } .zt-money .is-coin { width: 32px; height: 32px; } .zt-money .is-note { width: 70px; height: 40px; }
        .zt-end dl > div { grid-template-columns: 1fr; gap: 1px; }
    }
    @media (prefers-reduced-motion: reduce) { .zt-pic img, .zt-line, .zt-ask, .zt-words button { animation: none; } }
</style>
<script>
    window.ztTalk = function (cfg) {
        const now = cfg.texts[cfg.lang], calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
        // the number of each picture's first line
        const firsts = cfg.script.map((_, i) => cfg.script.slice(0, i).flat().filter(who => who !== '?').length);
        return {
            cfg, now, help: cfg.help, part: 0, at: 0, asking: false, chosen: false, wrong: [], first: 0, heard: [], word: 0, over: false,
            init() { this.hear(); this.$watch('help', () => this.down()); },
            /** The lines said so far in this picture: who, which, and whether whoever says it is at the right of the picture. */
            get said() {
                const script = cfg.script[this.part];
                let n = firsts[this.part] - 1;
                return script.slice(0, this.at + 1).flatMap(who => who === '?' ? [] : [{ n: ++n, who, second: who !== cfg.left[this.part] }]);
            },
            /** A long word (one with a soft hyphen) goes whole to the next line, and is cut only if it doesn't fit there either. */
            whole(text) {
                const box = document.createElement('span');
                text.split(' ').forEach((word, i) => {
                    const one = document.createElement('span');
                    one.textContent = word;
                    if (word.includes('\u00AD')) one.className = 'zt-long';
                    box.append(i ? ' ' : '', one);
                });
                return box.innerHTML;
            },
            plain(html) { const box = document.createElement('div'); box.innerHTML = html; return box.textContent; },
            next() {
                const script = cfg.script[this.part];
                this.word = 0;
                if (this.at < script.length - 1) {
                    this.at++;
                    this.asking = script[this.at] === '?';
                    this.chosen = false;
                    if (!this.asking) this.hear();
                } else if (this.part < cfg.script.length - 1) {
                    this.part++;
                    Object.assign(this, { at: 0, asking: false, chosen: false, wrong: [] });
                    this.hear();
                } else {
                    this.over = true;
                }
                this.down();
            },
            /** The key words of the line just said go under the picture. */
            hear() {
                const line = this.said[this.said.length - 1];
                [...now.lines[line.n].matchAll(/data-word="(\d)"/g)].forEach(([, n]) => { if (!this.heard.includes(+n)) this.heard.push(+n); });
            },
            tap(event) { const word = event.target.closest('.zt-word'); if (word) this.word = this.word === +word.dataset.word ? 0 : +word.dataset.word; },
            choose(i) {
                if (i !== cfg.right[this.part]) { this.wrong.push(i); this.down(); return; }
                this.chosen = true;
                if (!this.wrong.length) this.first++;
                zgPiece(String(this.part + 1), !this.wrong.length);
                this.down();
            },
            /** The last thing said stays in sight, and the keyboard on the way on. */
            down() {
                // once the new lines and the question have their size
                setTimeout(() => {
                    const log = this.$refs.log;
                    if (log) log.scrollTo({ top: log.scrollHeight, behavior: calm ? 'auto' : 'smooth' });
                    if (innerWidth < 900) document.querySelector('.zt-talk').scrollIntoView({ block: 'end', behavior: calm ? 'auto' : 'smooth' });
                    if (this.$refs.next && (!this.asking || this.chosen)) this.$refs.next.focus({ preventScroll: true });
                }, 40);
            },
        };
    };
</script>
@endsection
