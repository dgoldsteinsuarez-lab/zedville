{{-- The bar over a Holistonomy game: its name, how far the student is with it - and, when their class has
     it, whether it is Required and until when -, and the way back to the other games. Expects $one
     (App\Support\Learning), $state (App\Services\LearningActivities::state) and maybe $sub, a line under
     the name ('' for none), and $back, [where, what it says] (the games by default). A game says zgPiece('lipstick') when
     a piece of it is done; the server keeps it and the bar moves on. The Academy's maths and graphs, marked
     by the server, move the bar with zgState(state). An activity of the class, once done, turns the way back into the way to the Dashboard. A game or a talk of a single piece has nothing to count: the
     bar says only until when it is and, in the end, that it is done. --}}
@php $words = ['count' => __('learning.count', ['n' => '#n', 'all' => '#all']), 'done' => __('learning.done'), 'done_now' => __('learning.done_now'), 'not_saved' => __('learning.not_saved')]; @endphp
<header class="zg-top">
    <img src="{{ $one->picture }}" alt="">
    <div class="zg-name"><h1>{{ \App\Support\Learning::name($one->key) }}</h1>@if (($sub ?? null) !== '')<p>{{ $sub ?? \App\Support\Learning::what($one->key) }}</p>@endif</div>
    @php $single = $one->needs === 1 && in_array($one->kind, ['game', 'talk', 'invest']); @endphp
    <div @class(['zg-state', 'is-done' => $state->done, 'is-single' => $single, 'is-free' => $single && !$state->position]) id="zg-state" role="status">
        <span class="zg-pips" aria-hidden="true">@for ($i = 0; $i < $one->needs; $i++)<i @class(['is-on' => $i < $state->count])></i>@endfor</span>
        <span><b>{{ $state->done ? '✓ ' . $words['done'] : __('learning.count', ['n' => $state->count, 'all' => $one->needs]) }}</b>
            @if ($state->position)<small>{{ __('learning.yours') }} · {{ __('calendar.' . ($state->position === 'required' ? 'required' : 'optional') . '_one') }}@unless ($state->done) · {{ __('learning.until', ['date' => $state->until->locale(app()->getLocale())->shortDay()]) }}@endunless</small>@endif</span>
    </div>
    @php [$backTo, $backSays] = $back ?? [route('holistonomy.index'), __('learning.back')]; @endphp
    <a class="st-btn st-btn--soft" href="{{ $backTo }}">← {{ $backSays }}</a>
</header>
@once
<style>
    .zg-top { display: flex; align-items: center; gap: 14px; min-height: 58px; margin: -6px 0 10px; }
    .zg-top > img { width: 58px; height: 58px; object-fit: contain; flex: none; }
    .zg-name { flex: 1; min-width: 0; } .zg-top h1 { margin: 0; font: 800 23px/1.15 "Manrope", "Open Sans", sans-serif; letter-spacing: -.01em; color: #0F2A22; text-transform: none; } .zg-top p { margin: 2px 0 0; font-size: 16px; line-height: 1.3; color: #33443E; }
    .zg-top .st-btn { padding: 9px 16px; font-size: 15px; flex: none; }
    .zg-state { display: flex; align-items: center; gap: 10px; padding: 7px 16px; border-radius: 18px; background: #F1F6F4; font-size: 14px; line-height: 1.25; color: #0F2A22; } .zg-state b { font: 800 15px/1.2 "Manrope", "Open Sans", sans-serif; } .zg-state small { display: block; font-size: 13px; color: #44564F; }
    .zg-state.is-done { background: #DDF6EC; color: #016950; } .zg-pips { display: inline-flex; gap: 5px; } .zg-pips i { width: 13px; height: 13px; border-radius: 99px; border: 2px solid #9DB5AD; transition: .3s; } .zg-pips i.is-on { border-color: #00A47D; background: #00A47D; } .zg-pips i:only-child, .zg-state.is-single:not(.is-done) b, .zg-state.is-free:not(.is-done) { display: none; }
    .zg-toast { position: fixed; z-index: 80; left: 50%; top: 74px; transform: translateX(-50%); padding: 12px 24px; border-radius: 99px; background: #016950; color: #fff; font: 800 17px/1.3 "Manrope", "Open Sans", sans-serif; box-shadow: 0 18px 40px -14px rgba(1, 60, 46, .8); animation: zg-in .4s cubic-bezier(.3, 1.6, .5, 1); } .zg-toast.is-bad { background: #9A3412; }
    @keyframes zg-in { from { opacity: 0; transform: translate(-50%, -18px); } }
    /* what the games share: options with their figures, the end and the real case */
    .zg-picks { display: grid; grid-auto-flow: column; grid-auto-columns: minmax(0, 1fr); gap: 12px; width: 100%; } .zg-picks--list { grid-auto-flow: row; }
    .zg-pick { display: flex; flex-direction: column; gap: 5px; align-items: center; padding: 9px 12px; border: 3px solid #DCE8E4; border-radius: 18px; background: #fff; cursor: pointer; font: 800 17px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; transition: transform .15s, border-color .15s; } .zg-pick:hover:not(:disabled), .zg-pick:focus-visible { transform: translateY(-3px); border-color: var(--c, #00A47D); } .zg-pick.is-on { border-color: var(--c, #00A47D); background: #FFFBEF; } .zg-pick:disabled { cursor: default; } .zg-pick:disabled:not(.is-on) { opacity: .5; }
    .zg-pick span { display: flex; flex-wrap: wrap; justify-content: center; gap: 6px; } .zg-pick i { padding: 2px 10px; border-radius: 99px; background: #E9F1EE; font: 700 14px/1.4 "Manrope", "Open Sans", sans-serif; }
    .zg-end { display: grid; grid-template-columns: minmax(0, .8fr) minmax(0, 1fr); gap: clamp(22px, 3.4vw, 48px); align-items: center; width: 100%; }
    .zg-result { padding: 26px 24px; border-radius: 30px; background: linear-gradient(170deg, #DDF2FF, #E6F8EC 70%); text-align: center; } .zg-result img { display: block; width: 120px; height: 120px; margin: 0 auto 12px; object-fit: contain; } .st .zg-result p { margin: 8px 0 0; font-size: 17px; line-height: 1.4; } .st .zg-result .zg-then { font: 700 18px/1.4 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .st .zg-result .st-h { margin: 10px 0 0; color: #016950; } .st .zg-result .st-h.is-bad { color: #9A3412; }
    .zg-real { padding: 13px 18px; border-radius: 20px; background: #FFF3D6; border: 2px solid #F2C86A; text-align: left; } .zg-real > b { font: 800 14px/1.3 "Manrope", "Open Sans", sans-serif; color: #7A4B00; } .st .zg-real p { margin: 3px 0 4px; font-size: 16px; line-height: 1.45; color: #2B2412; } .zg-real a { font-size: 13px; color: #7A4B00; text-decoration: underline; } .zg-real a + a { margin-left: 14px; }
    .zg-buttons { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 16px; }
    .zg-cards { display: grid; gap: 16px; width: 100%; margin-top: 12px; grid-template-columns: repeat(var(--n, 4), minmax(0, 1fr)); }
    .zg-card { position: relative; display: flex; flex-direction: column; align-items: center; gap: 8px; padding: 20px 14px 18px; border: 3px solid #DCE8E4; border-radius: 28px; background: linear-gradient(170deg, #E6F4FD, #F2FBF6); font: 400 15px/1.35 "Open Sans", sans-serif; color: #33443E; text-align: center; cursor: pointer; transition: transform .18s, border-color .18s, box-shadow .18s; } .zg-card:hover, .zg-card:focus-visible { transform: translateY(-5px); border-color: #00A47D; box-shadow: 0 22px 34px -24px rgba(15, 42, 34, .7); }
    .zg-card > img { width: 104px; height: 104px; object-fit: contain; transition: transform .25s cubic-bezier(.3, 1.7, .5, 1); } .zg-card:hover > img { transform: scale(1.1) rotate(-4deg); } .zg-card > b { font: 800 18px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zg-card > span { text-wrap: balance; }
    .zg-card.is-found::after { content: "✓"; position: absolute; right: 12px; top: 10px; display: grid; place-items: center; width: 32px; height: 32px; border-radius: 99px; background: #00A47D; color: #fff; font: 800 17px/1 "Manrope", "Open Sans", sans-serif; } .zg-card.is-found { background: #EAF9F3; border-color: #9BDCC6; }
    .zg-news { animation: zg-news .6s cubic-bezier(.3, 1.7, .5, 1); } @keyframes zg-news { from { transform: scale(.3) rotate(-20deg); } }
    /* 118: also with a line that needs two rows under the name */
    .zg-top ~ .st-part:first-of-type { min-height: calc(var(--st-screen) - 118px); padding-top: 0; scroll-snap-align: none; }
    @media (max-width: 760px) { .zg-top { flex-wrap: wrap; gap: 10px; } .zg-top > img { width: 46px; height: 46px; } .zg-top h1 { font-size: 20px; } .zg-top p { font-size: 15px; } .zg-name { flex: 1 1 60%; } .zg-top .st-btn { order: 4; padding: 7px 14px; font-size: 14px; } .zg-top ~ .st-part:first-of-type { min-height: 0; } }
    @media (max-width: 900px) { .zg-end { grid-template-columns: 1fr; gap: 12px; } .zg-result { padding: 16px; } .zg-result img { width: 80px; height: 80px; } .zg-pick { padding: 7px 6px; font-size: 15px; } .zg-pick i { padding: 1px 7px; font-size: 13px; } .zg-cards { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; } .zg-card { padding: 12px 8px; font-size: 14px; } .zg-card > img { width: 70px; height: 70px; } .zg-card > b { font-size: 16px; } }
    @media (prefers-reduced-motion: reduce) { .zg-toast, .zg-news { animation: none; } }
</style>
<script>
    (function () {
        const words = @js($words), url = @js(($zgTo = ['game' => 'holistonomy.piece', 'talk' => 'academy.talks.piece', 'invest' => 'invest.piece', 'news' => 'kiosk.piece'][$one->kind] ?? null) ? route($zgTo, explode('-', $one->key, 2)[1]) : null);
        let wasDone = @js($state->done);
        const home = @js($state->position && !$state->done ? [route('dashboard'), \App\Support\Hybrid::without(fn () => __('learning.home'))] : null);
        /** An amount and a number the way the page's language writes them. */
        const style = @js(\App\Support\Money::style());
        window.zgNumber = (value) => (value < 0 ? '−' : '') + stMoney(style, Math.abs(value), Number.isInteger(value) ? 0 : 2);
        window.zgZeds = (value) => { const n = stMoney(style, Math.abs(value), Number.isInteger(value) ? 0 : 2); return (value < 0 ? '−' : '') + (style.before ? 'Ƶ\u00A0' + n : n + '\u00A0Ƶ'); };
        const toast = (text, bad) => { const t = document.createElement('div'); t.className = 'zg-toast' + (bad ? ' is-bad' : ''); t.setAttribute('role', 'status'); t.textContent = text; document.body.append(t); setTimeout(() => t.remove(), 3600); };
        /** The bar as the server says it is now: {count, needs, done}. */
        window.zgState = function (state) {
            const box = document.getElementById('zg-state');
            box.querySelectorAll('.zg-pips i').forEach((pip, i) => pip.classList.toggle('is-on', i < state.count));
            box.querySelector('b').textContent = state.done ? '✓ ' + words.done : words.count.replaceAll('#n', state.count).replaceAll('#all', state.needs);
            box.classList.toggle('is-done', state.done);
            if (!wasDone) toast(state.done ? '🎉 ' + words.done_now : '✓ ' + words.count.replaceAll('#n', state.count).replaceAll('#all', state.needs));
            if (state.done && !wasDone && home) { const back = document.querySelector('.zg-top > .st-btn'); back.href = home[0]; back.textContent = home[1] + ' →'; back.classList.remove('st-btn--soft'); }
            wasDone = state.done;
        };
        window.zgFailed = () => toast(words.not_saved, true);
        /** A piece of the game is done. Resolves to what the server says: {count, needs, done, pieces}. */
        window.zgPiece = async function (piece, right = true) {
            try {
                const answer = await fetch(url, { method: 'POST', headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }, body: JSON.stringify({ piece, right }) });
                if (!answer.ok) throw new Error(answer.status);
                const state = await answer.json();
                zgState(state);
                return state;
            } catch (e) { zgFailed(); return null; }
        };
    })();
</script>
@endonce
