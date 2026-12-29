{{-- What «Is there a bias?» and «Who wrote it?» share (App\Support\Kiosk): the newspaper clipping, one story at a time, and
     its script. The words between { } of a text are its <mark>: they take colour once the story is answered. Every
     story is on the page from the beginning, so that a hybrid class reads it in its two languages. --}}
@once
<style>
    .zy { --zy-opportunity: #D9701E; --zy-solidarity: #5B4BC4; --zy-none: #5E7480; }
    .zy-desk { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 34px; align-items: center; width: 100%; min-height: 448px; }
    .zy-clip { position: relative; padding: 20px 26px 24px; background: #FCF8EC; border: 1px solid #E7DEC6; border-radius: 4px; box-shadow: 0 26px 50px -30px rgba(15, 42, 34, .65), 0 3px 10px rgba(15, 42, 34, .08); transform: rotate(-.6deg); animation: zy-in .45s ease; } @keyframes zy-in { from { opacity: 0; transform: translateY(14px) rotate(-2deg); } }
    .zy-mast { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin: 0 0 14px; padding-bottom: 9px; border-bottom: 3px double #3B474D; font: 800 14px/1.3 "Manrope", "Open Sans", sans-serif; color: #4A5650; }
    .zy-paper { display: inline-block; padding: 4px 13px; border-radius: 5px; background: var(--zy-none); color: #fff; font: 800 15px/1.3 "Manrope", "Open Sans", sans-serif; } .zy-paper.is-free { background: #B4530D; } .zy-paper.is-public { background: var(--zy-solidarity); }
    .st .zy-clip h2 { margin: 0 0 12px; font: 700 31px/1.14 Georgia, "Times New Roman", serif; letter-spacing: -.01em; color: #1B2624; text-transform: none; text-wrap: balance; } .st .zy-clip p { margin: 0 0 9px; font: 400 19px/1.45 Georgia, "Times New Roman", serif; color: #2B3734; } .st .zy-clip p:last-child { margin-bottom: 0; }
    .zy mark { padding: 0; background: none; color: inherit; transition: background .5s, box-shadow .5s; } .zy .is-told mark { background: #FFE08A; box-shadow: 0 0 0 3px #FFE08A; border-radius: 2px; }
    .zy-side { min-width: 0; outline: none; } .st .zy-side .st-h { font-size: 27px; line-height: 1.18; margin: 0 0 8px; } .st .zy-side .st-p { margin: 0 0 16px; font-size: 17px; line-height: 1.45; }
    .zy-said { display: flex; align-items: center; gap: 10px; margin: 0 0 12px; font: 800 19px/1.3 "Manrope", "Open Sans", sans-serif; color: #016950; } .zy-said::before { content: "✓"; display: grid; place-items: center; width: 28px; height: 28px; flex: none; border-radius: 99px; background: #00A47D; color: #fff; font-size: 16px; } .zy-said.is-not { color: #7A4300; } .zy-said.is-not::before { content: "→"; background: #E8A32B; color: #3B2500; }
    .zy-picks { display: grid; gap: 10px; } .zy-picks .st-choice { width: 100%; min-height: 58px; } .zy-picks .st-choice > img { width: 34px; height: 34px; } .zy-picks .st-choice > span { min-width: 0; } .zy-picks small { display: block; margin-top: 2px; font: 600 14.5px/1.3 "Open Sans", sans-serif; color: #44564F; }
    .zy-go { display: flex; justify-content: flex-end; margin-top: 16px; }
    .zy-end { display: flex; flex-direction: column; justify-content: center; min-height: 448px; } .zy-end .zg-buttons { margin-top: 20px; }
    .zy-asks { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 12px; margin: 8px 0 0; padding: 0; list-style: none; } .zy-asks li { padding: 14px 18px; border-radius: 18px; background: #FFF6DC; } .zy-asks b { display: block; font: 800 19px/1.28 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zy-asks span { display: block; margin-top: 4px; font-size: 15px; line-height: 1.35; color: #44564F; }
    .zy .sr-only { position: absolute; width: 1px; height: 1px; overflow: hidden; clip-path: inset(50%); }
    .zy.is-hybrid .zy-clip h2 { font-size: 24px; } .zy.is-hybrid .zy-clip p { font-size: 17px; line-height: 1.4; } .st.zy.is-hybrid .zy-side .st-h { font-size: 22px; } .st.zy.is-hybrid .zy-side .st-p { font-size: 16px; } .zy.is-hybrid .zy-said { font-size: 17px; } .zy.is-hybrid .zy-picks .st-choice { min-height: 50px; padding: 7px 14px; font-size: 15.5px; } .zy.is-hybrid .zy-picks small { font-size: 13.5px; } .zy.is-hybrid .zy-asks b { font-size: 16.5px; }
    @media (max-width: 900px) {
        .zy-desk { grid-template-columns: minmax(0, 1fr); gap: 20px; min-height: 0; align-items: start; } .zy-clip { padding: 15px 17px 17px; } .st .zy-clip h2, .zy.is-hybrid .zy-clip h2 { font-size: 23px; } .st .zy-clip p { font-size: 17px; } .st .zy-side .st-h { font-size: 22px; } .zy-end { min-height: 0; }
    }
    @media (prefers-reduced-motion: reduce) { .zy-clip { animation: none; } .zy mark { transition: none; } }
</style>
<script>
    /** Goes through the stories one by one. cfg.stories = [[name, right answer]...]; what is right the first time is kept as right. */
    window.zyKiosk = (cfg) => ({
        cfg, at: cfg.meet ? -1 : 0, step: 'ask', first: null, trick: null, picked: null, right: true,
        get key() { return cfg.stories[this.at]?.[0]; },
        /** The keyboard goes on from what has just come up; on a phone the page goes back to the story, or down to the answer. */
        settle(top) { this.$nextTick(() => { const side = document.getElementById('zy-now'); if (!side) return; side.focus({ preventScroll: true }); if (innerWidth <= 900) (top ? document.querySelector('.zg-top') : side).scrollIntoView({ behavior: 'smooth', block: 'start' }); }); },
        tell() { this.step = 'told'; zgPiece(this.key, this.right); this.settle(); },
        /** «Is there a bias?»: yes or no; with one, which trick. */
        judge(yes) { const biased = !!cfg.stories[this.at][1]; this.first = yes === biased; if (!this.first) this.right = false; if (biased) { this.step = 'which'; this.settle(); } else this.tell(); },
        name(trick) { this.trick = trick; if (trick !== cfg.stories[this.at][1]) this.right = false; this.tell(); },
        /** «Who wrote it?»: the newspaper. */
        guess(paper) { this.picked = paper; this.right = paper === cfg.stories[this.at][1]; this.tell(); },
        next() { this.at++; this.step = 'ask'; this.first = this.trick = this.picked = null; this.right = true; this.settle(true); },
    });
</script>
@endonce
