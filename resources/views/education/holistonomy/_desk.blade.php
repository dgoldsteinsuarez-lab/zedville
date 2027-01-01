{{-- The desk of the newer Holistonomy games (the pact, "Think long term"): on one side the picture and on the other
     one thing at a time, all of it on one screen. Each game adds what is only its own. In its script, ...zpDesk(cfg)
     gives it what they all do: say a text of cfg.texts with its values and put the keyboard on what has just come up. --}}
@once
<style>
    .zp-desk { display: grid; grid-template-columns: minmax(0, 1.34fr) minmax(0, 1fr); gap: 32px; align-items: center; width: 100%; min-height: 430px; }
    .zp-side { min-width: 0; outline: none; } .zp-side .sr-only { position: absolute; width: 1px; height: 1px; overflow: hidden; clip-path: inset(50%); }
    .zp-pic { position: relative; margin: 0; border-radius: 28px; overflow: hidden; background: #DDEBE7; box-shadow: 0 24px 48px -28px rgba(15, 42, 34, .6); } .zp-pic img { display: block; width: 100%; height: auto; aspect-ratio: 16 / 9; object-fit: cover; animation: zp-in .45s ease; } @keyframes zp-in { from { opacity: 0; transform: scale(1.03); } }
    .st .zp-big { margin: 0 0 12px; font-size: 38px; line-height: 1.12; } .st .zp-side .st-h { margin: 0 0 12px; } .st .zp-side .st-h:not(.zp-big) { font-size: 27px; line-height: 1.18; } .st .zp-side .st-p { margin: 0 0 16px; font-size: 18px; line-height: 1.45; }
    .st .zp-asks { margin: 0 0 9px; font: 800 17px/1.3 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .st .zp-side .st-note { margin-top: 12px; } .st .zp-side .st-answer { margin: 0 0 14px; } .zp-side .zg-buttons { margin-top: 18px; }
    .zp-picks { display: grid; gap: 9px; } .zp-picks .st-choice { width: 100%; min-height: 58px; } .zp-picks .st-choice img { width: 36px; height: 36px; object-fit: contain; } .zp-picks .st-choice > span { min-width: 0; } .zp-picks small { display: block; margin-top: 1px; font: 600 14px/1.3 "Open Sans", sans-serif; color: #44564F; }
    .zp-picks--row { grid-template-columns: repeat(3, minmax(0, 1fr)); margin-bottom: 14px; } .zp-picks--row .st-choice { padding: 8px 12px; gap: 9px; font-size: 16px; } .zp-picks--two { grid-template-columns: 1fr 1fr; } .zp-picks--two .st-choice { padding: 8px 13px; gap: 11px; font-size: 16px; }
    .zp-bars { display: grid; gap: 12px; margin: 0 0 20px; } .zp-bars dt { margin-bottom: 4px; font: 700 15px/1.3 "Open Sans", sans-serif; color: #33443E; } .zp-bars dd { display: flex; align-items: center; gap: 10px; margin: 0; } .zp-bars i { min-width: 6px; height: 26px; border-radius: 8px; background: #00A47D; transition: width .8s cubic-bezier(.2, .8, .2, 1); } .zp-bars .is-both i { background: #A9C4BB; } .zp-bars dd b { font: 800 20px/1 "Manrope", "Open Sans", sans-serif; color: #0F2A22; white-space: nowrap; }
    .st.is-hybrid .zp-big { font-size: 29px; } .st.is-hybrid .zp-side .st-h:not(.zp-big) { font-size: 22px; } .st.is-hybrid .zp-side .st-p { font-size: 17px; } .is-hybrid .zp-picks .st-choice { min-height: 52px; padding: 6px 14px; font-size: 15.5px; }
    @media (max-width: 900px) {
        .zp-desk { grid-template-columns: minmax(0, 1fr); gap: 14px; min-height: 0; } .zp-pic { border-radius: 20px; } .st .zp-big { font-size: 27px; } .st .zp-side .st-h:not(.zp-big) { font-size: 21px; margin-bottom: 9px; } .st .zp-side .st-p { font-size: 16px; margin-bottom: 12px; }
        .zp-picks .st-choice { min-height: 52px; padding: 7px 12px; } .zp-picks--row .st-choice { flex-direction: column; gap: 4px; font-size: 14px; text-align: center; } .zp-picks--two .st-choice { font-size: 15px; }
    }
    @media (prefers-reduced-motion: reduce) { .zp-pic img { animation: none; } .zp-bars i { transition: none; } }
</style>
<script>
    window.zpDesk = (cfg) => ({
        cfg,
        /** The pictures come while the student reads the first screen. */
        init() { addEventListener('load', () => Object.values(cfg.pictures).forEach((one) => { new Image().src = one.src; })); },
        /** A text of the game, with its values. */
        say(key, values = {}) { return Object.entries(values).reduce((text, [name, value]) => text.replaceAll('#en:' + name, zvEn(value)).replaceAll('#' + name, zvOwn(value)), cfg.texts[key] ?? ''); },
        plain(key) { const box = document.createElement('div'); box.innerHTML = this.say(key); return box.textContent; },
        /** The keyboard goes on from what has just come up. (The side is taken before: a button that goes takes its $refs with it.) */
        settle() { const side = this.$refs.side; this.$nextTick(() => { side.focus({ preventScroll: true }); if (innerWidth < 900) document.querySelector('.zv-main')?.scrollTo({ top: 0 }); }); },
    });
</script>
@endonce
