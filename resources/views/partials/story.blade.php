{{-- The look of the pages told in pictures (Daniel, 2026-12-23: "no quiero que tengan que leer tanto,
     quiero despertarles la curiosidad ... no de golpe, con imágenes mejores y aclarativas, más
     espacio, pueden bajar con el cursor"): one short idea per screen, something to try, and the
     longer text behind "Find out more". One idea fits in one screen since 2026-12-24 ("las imágenes
     son tan grandes que uno pierde el contexto ... make the illustration smaller, one idea should fit
     in one screen, without scrolling"): each .st-part is as tall as the screen, its picture is small and
     beside the question, "Find out more" opens over the page, and the dots and arrows at the side go
     from one idea to the next. Used by the Money Factory's story pages, Vocational training and
     Holistonomy. Each part appears as the student gets to it (.st-in); without JavaScript, or for
     whoever asks for less motion, everything is just there. --}}
@once
<style>
    .st { --st-ink: #0F2A22; --st-text: #33443E; --st-green: #00A47D; --st-deep: #016950; max-width: 1120px; margin: 0 auto; color: var(--st-text); --st-screen: calc(100svh - 56px); }
    .st-crumb { display: inline-flex; align-items: center; gap: 6px; font-size: 14px; font-weight: 700; color: var(--st-deep); }
    .st-crumb:hover { text-decoration: underline; }
    /* one idea, one screen (56px is the bar at the top; over the first one there is also the Back button) */
    .st-part { box-sizing: border-box; min-height: var(--st-screen); display: flex; flex-direction: column; justify-content: center; padding: 16px 0; scroll-snap-align: start; }
    .st > .st-part:first-child { min-height: calc(var(--st-screen) - 82px); padding-top: 0; scroll-snap-align: none; }
    .zv-main:has(.st-part) { scroll-snap-type: y proximity; }
    .st-part > .st-more:last-child { align-self: center; }
    .st-part.st-center { align-items: center; } .st-part.st-center > * { max-width: 100%; }
    .st-row { display: grid; grid-template-columns: minmax(0, .8fr) minmax(0, 1fr); gap: clamp(24px, 4vw, 52px); align-items: center; width: 100%; }
    .st-row--flip { grid-template-columns: minmax(0, 1fr) minmax(0, .8fr); }
    .st-row--even { grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); }
    .st-row--flip > :first-child { order: 2; }
    .st-kicker { display: inline-flex; align-items: center; gap: 8px; margin: 0 0 12px; padding: 6px 14px; border-radius: 999px; background: #E2F6EF; color: var(--st-deep);
        font: 800 13px/1.3 "Manrope", "Open Sans", sans-serif; letter-spacing: .02em; }
    .st h1.st-h, .st h2.st-h { margin: 0 0 14px; font: 800 clamp(24px, 2.6vw, 36px)/1.14 "Manrope", "Open Sans", sans-serif; letter-spacing: -.02em; color: var(--st-ink); text-transform: none; text-wrap: balance; }
    .st h1.st-h { font-size: clamp(26px, 2.9vw, 40px); }
    .st h3.st-h3 { margin: 0 0 6px; font: 800 19px/1.25 "Manrope", "Open Sans", sans-serif; color: var(--st-ink); text-transform: none; }
    .st .st-p { margin: 0 0 14px; font-size: clamp(16px, 1.35vw, 18px); line-height: 1.5; color: var(--st-text); max-width: 46ch; text-wrap: pretty; }
    .st .st-note { margin: 10px 0 0; font-size: 14px; line-height: 1.45; color: #5E7069; }
    .st-center { text-align: center; } .st .st-center .st-p, .st .st-center.st-p { margin-left: auto; margin-right: auto; max-width: 56ch; } .st .st-center .st-h { margin-left: auto; margin-right: auto; max-width: 30ch; }

    .st-pic { position: relative; container-type: inline-size; margin: 0; border-radius: 26px; overflow: hidden; background: #E9F3F0; box-shadow: 0 20px 44px -26px rgba(15, 42, 34, .45), 0 4px 12px rgba(15, 42, 34, .08); }
    .st-pic img.st-img { display: block; width: 100%; height: auto; aspect-ratio: 16 / 10; max-height: 46svh; object-fit: cover; }
    .st-pic--wide { width: min(100%, 640px); } .st-pic--wide img.st-img { aspect-ratio: 12 / 5; max-height: 38svh; }

    .st-btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 12px 24px; border: 0; border-radius: 999px; background: var(--st-green); color: #fff; font: 800 16px/1.2 "Manrope", "Open Sans", sans-serif; cursor: pointer;
        box-shadow: 0 12px 24px -12px rgba(0, 164, 125, .8); transition: transform .15s, background .15s; }
    .st-btn:hover { background: var(--st-deep); color: #fff; transform: translateY(-1px); }
    .st-btn--soft { background: #fff; color: var(--st-deep); border: 1px solid #B9D3CB; box-shadow: none; }
    .st-btn--soft:hover { background: #EEF9F5; color: var(--st-deep); }
    /* the theme takes the ring off every button: here whoever uses the keyboard sees where they are */
    .st button:focus-visible, .st a:focus-visible, .st summary:focus-visible { outline: 3px solid #0F2A22; outline-offset: 3px; }
    .st-card { padding: 20px 22px; border: 1px solid #D9E4E0; border-radius: 22px; background: #fff; box-shadow: 0 14px 34px -26px rgba(15, 42, 34, .5); }

    /* choices to tap: a big picture-icon and a few words */
    .st-choices { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 14px; }
    .st-choices--list { grid-template-columns: 1fr; gap: 9px; }
    .st-choice { display: flex; align-items: center; gap: 14px; padding: 9px 16px; border: 2px solid #D9E4E0; border-radius: 20px; background: #fff; text-align: left; font: 700 17px/1.3 "Manrope", "Open Sans", sans-serif; color: var(--st-ink); cursor: pointer; transition: transform .15s, border-color .15s, box-shadow .15s; }
    .st-choice:hover:not(:disabled) { border-color: var(--st-green); transform: translateY(-2px); box-shadow: 0 14px 28px -18px rgba(15, 42, 34, .5); }
    .st-choice img { width: 40px; height: 40px; flex: none; }
    .st-choice.is-right { border-color: var(--st-green); background: #EAF9F3; } .st-choice.is-picked:not(.is-right) { border-color: #F2B8A2; background: #FFF6F2; }
    .st-choice:disabled { cursor: default; } .st-choice:disabled:not(.is-right):not(.is-picked) { opacity: .55; }
    .st-answer { margin: 14px 0 0; padding: 13px 18px; border-radius: 16px; background: #0F2A22; color: #fff; font: 700 clamp(16px, 1.3vw, 18px)/1.4 "Manrope", "Open Sans", sans-serif; }

    /* a row of options (one is on) */
    .st-tabs { display: inline-flex; flex-wrap: wrap; gap: 6px; padding: 6px; border-radius: 999px; background: #E9F1EE; }
    .st-tab { padding: 9px 18px; border: 0; border-radius: 999px; background: transparent; font: 800 15px/1.2 "Manrope", "Open Sans", sans-serif; color: #33443E; cursor: pointer; }
    @media (max-width: 520px) { .st-tabs { gap: 2px; border-radius: 26px; } .st-tab { padding: 9px 12px; font-size: 14px; } }
    .st-tab:hover { background: rgba(255, 255, 255, .7); }
    .st-tab.is-on { background: #fff; color: var(--st-deep); box-shadow: 0 4px 12px rgba(15, 42, 34, .14); }

    /* a slider with a big, friendly knob */
    .st-range { -webkit-appearance: none; appearance: none; width: 100%; height: 14px; border-radius: 99px; background: linear-gradient(90deg, #7DB7EE, #00A47D 32%, #F6B73C 64%, #E5484D); outline-offset: 6px; cursor: pointer; }
    .st-range::-webkit-slider-thumb { -webkit-appearance: none; width: 38px; height: 38px; border-radius: 99px; border: 4px solid #fff; background: #F6B73C; box-shadow: 0 6px 16px rgba(15, 42, 34, .35); cursor: grab; }
    .st-range::-moz-range-thumb { width: 32px; height: 32px; border-radius: 99px; border: 4px solid #fff; background: #F6B73C; box-shadow: 0 6px 16px rgba(15, 42, 34, .35); cursor: grab; }

    /* the longer text, for whoever wants it */
    .st-more { margin-top: 14px; }
    .st-more > summary { display: inline-flex; align-items: center; gap: 8px; padding: 8px 16px; border: 1px solid #B9D3CB; border-radius: 999px; background: #fff; color: var(--st-deep); font: 700 15px/1.3 "Manrope", "Open Sans", sans-serif; cursor: pointer; list-style: none; }
    .st-more > summary::-webkit-details-marker { display: none; }
    .st-more > summary::after { content: "+"; font-weight: 800; font-size: 18px; line-height: 1; }
    .st-more[open] > summary::after { content: "–"; }
    .st-more > summary:hover { background: #EEF9F5; }
    .st-more-text { margin-top: 12px; padding: 18px 20px; border-radius: 18px; background: #F5F9F8; font-size: 16px; line-height: 1.55; color: var(--st-text); text-align: left; }
    /* it opens over the page, so the idea underneath stays where it was */
    .st-js .st-more[open]:not(.st-more--here)::before { content: ""; position: fixed; inset: 0; z-index: 60; background: rgba(15, 42, 34, .5); }
    .st-js .st-more[open]:not(.st-more--here) > .st-more-text { position: fixed; z-index: 61; left: 50%; top: 50%; transform: translate(-50%, -50%); width: min(620px, calc(100vw - 32px)); max-height: calc(100svh - 48px); overflow-y: auto; margin: 0; padding: 26px 58px 26px 28px; background: #fff; box-shadow: 0 30px 80px -20px rgba(0, 0, 0, .5); }
    .st-close { position: absolute; right: 12px; top: 12px; width: 38px; height: 38px; border: 0; border-radius: 99px; background: #E9F1EE; color: var(--st-deep); font: 800 20px/1 "Manrope", "Open Sans", sans-serif; cursor: pointer; } .st-close:hover { background: #D5E8E1; }
    .st-more-text p { margin: 0 0 10px; } .st-more-text p:last-child { margin: 0; }

    /* from one idea to the next: arrows, and a dot for each one */
    .st-nav { position: fixed; z-index: 40; right: 14px; top: calc(50% + 28px); transform: translateY(-50%); display: flex; flex-direction: column; align-items: center; gap: 9px; }
    .st-nav button { display: grid; place-items: center; width: 44px; height: 44px; padding: 0; border: 0; border-radius: 99px; background: var(--st-green, #00A47D); color: #fff; cursor: pointer; box-shadow: 0 10px 22px -10px rgba(1, 105, 80, .9); transition: opacity .2s, transform .15s; }
    .st-nav button:hover { transform: scale(1.08); } .st-nav button:disabled { opacity: 0; pointer-events: none; }
    .st-nav svg { width: 20px; height: 20px; }
    .st-nav button.st-dot { width: 12px; height: 12px; background: #B9D3CB; box-shadow: none; position: relative; } .st-nav button.st-dot::after { content: ""; position: absolute; inset: -5px -14px; }
    .st-nav button.st-dot.is-on { background: #016950; transform: scale(1.35); }
    .st-nav button.st-next { animation: st-bob 1.8s ease-in-out infinite; } .st-nav.is-moved button.st-next { animation: none; }
    @keyframes st-bob { 50% { translate: 0 6px; } }
    @media (max-width: 1290px) { .st-nav { top: auto; bottom: 18px; transform: none; } .st-nav .st-dot, .st-nav .st-prev { display: none !important; } .st-nav button.st-next { width: 50px; height: 50px; } }

    /* it comes in as the student gets to it */
    .st-js .st-in { opacity: 0; transform: translateY(34px); transition: opacity .7s ease, transform .7s cubic-bezier(.2, .8, .2, 1); }
    .st-js .st-in.is-here { opacity: 1; transform: none; }

    @media (max-width: 860px) {
        .st-row, .st-row--flip, .st-row--even { grid-template-columns: minmax(0, 1fr); gap: 16px; }
        .st-row--flip > :first-child { order: 0; }
        .st .st-p { max-width: none; }
        .st-pic { border-radius: 18px; }
        .st-pic img.st-img, .st-pic--wide img.st-img { aspect-ratio: 16 / 9; max-height: 24svh; }
        .st-part { padding: 20px 0 68px; } .st-choice { font-size: 16px; }
        /* once answered, only the right answer and the one that was picked stay, so the explanation fits */
        .st-choices--list .st-choice:disabled:not(.is-right):not(.is-picked) { display: none; }
    }
    @media (prefers-reduced-motion: reduce) { .st-js .st-in { opacity: 1; transform: none; transition: none; } .st-nav button.st-next { animation: none; } }
    @media print { .st-js .st-in { opacity: 1; transform: none; } }
</style>
<script>
    // The way the page's language writes a number (Money::style()).
    window.stMoney = function (style, value, decimals) {
        const [whole, cents] = value.toFixed(decimals).split('.');
        return whole.replace(/\B(?=(\d{3})+(?!\d))/g, style.thou) + (cents ? style.dec + cents : '');
    };
    // Each part of the story appears when it comes into view.
    (function () {
        if (!('IntersectionObserver' in window)) return;
        document.documentElement.classList.add('st-js');
        document.addEventListener('DOMContentLoaded', function () {
            const seen = new IntersectionObserver(function (all) {
                all.forEach(function (one) { if (one.isIntersecting) { one.target.classList.add('is-here'); seen.unobserve(one.target); } });
            }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
            document.querySelectorAll('.st-in').forEach(function (el) { seen.observe(el); });

            // the arrows and the dots at the side
            const parts = [...document.querySelectorAll('.st > .st-part')], box = document.querySelector('.zv-main'), words = @js([__('money_story.prev'), __('money_story.next')]);
            if (parts.length > 1 && box) {
                const nav = document.createElement('nav'), calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
                nav.className = 'st-nav';
                const add = function (name, label, go, inside) { const b = document.createElement('button'); b.type = 'button'; b.className = name; b.setAttribute('aria-label', label); b.innerHTML = inside || ''; b.addEventListener('click', go); nav.append(b); return b; };
                const arrow = (d) => `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="${d}"/></svg>`;
                const top = (el) => el.getBoundingClientRect().top - box.getBoundingClientRect().top;
                // a part that is taller than the screen (a small phone) counts as the one being read until the next begins
                const here = () => parts.reduce((now, el, i) => top(el) < box.clientHeight * .45 ? i : now, 0);
                const to = (i) => { nav.classList.add('is-moved'); box.scrollTo({ top: i ? box.scrollTop + top(parts[i]) : 0, behavior: calm ? 'auto' : 'smooth' }); };
                const prev = add('st-prev', words[0], () => to(Math.max(0, here() - 1)), arrow('M5 15l7-7 7 7'));
                const dots = parts.map((el, i) => add('st-dot', (i + 1) + ' / ' + parts.length, () => to(i)));
                const next = add('st-next', words[1], () => to(Math.min(parts.length - 1, here() + 1)), arrow('M5 9l7 7 7-7'));
                const paint = () => { const now = here(); dots.forEach((d, i) => d.classList.toggle('is-on', i === now)); prev.disabled = now === 0; next.disabled = now === parts.length - 1; };
                box.addEventListener('scroll', paint, { passive: true }); addEventListener('resize', paint);
                document.body.append(nav); paint();
            }

            // "Find out more" closes with its cross, a click outside or Escape
            document.querySelectorAll('.st-more:not(.st-more--here) > .st-more-text').forEach(function (text) {
                const more = text.parentElement, b = document.createElement('button');
                b.type = 'button'; b.className = 'st-close'; b.textContent = '×'; b.setAttribute('aria-label', @js(__('money_story.close')));
                b.addEventListener('click', () => { more.open = false; more.querySelector('summary').focus(); });
                text.prepend(b);
                more.addEventListener('toggle', () => { if (more.open) b.focus({ preventScroll: true }); });
                more.addEventListener('click', (e) => { if (e.target === more) more.open = false; });
            });
            document.addEventListener('keydown', (e) => { if (e.key === 'Escape') document.querySelectorAll('.st-more[open]:not(.st-more--here)').forEach((more) => { more.open = false; }); });
        });
    })();
</script>
@endonce
