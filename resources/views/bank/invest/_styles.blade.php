{{-- The look the three pages of the investments share: the seven baskets with their eggs, the colours of the three kinds
     of place and the numbers that go up and down (InvestController). --}}
@once
<style>
    .zx { --zx-ink: #0F2A22; --zx-text: #33443E; --zx-up: #017A5C; --zx-down: #B93A1E; color: var(--zx-text); }
    /* what kind of place it is */
    .zx-kind { display: inline-flex; align-items: center; gap: 6px; font: 700 13px/1.2 "Open Sans", sans-serif; color: #44564F; } .zx-kind::before { content: ""; width: 10px; height: 10px; border-radius: 99px; background: var(--kind); flex: none; }
    .is-growth { --kind: #2F7DD1; } .is-value { --kind: #E29A12; } .is-refuge { --kind: #7B8A85; }
    .zx-move { font: 800 14px/1.2 "Manrope", "Open Sans", sans-serif; white-space: nowrap; font-variant-numeric: tabular-nums; } .zx-move.is-up { color: var(--zx-up); } .zx-move.is-down { color: var(--zx-down); } .zx-move.is-flat { color: #5E7069; }
    /* the moment the economy is in */
    .zx-sit { padding: 6px 13px; border-radius: 99px; font: 700 14px/1.25 "Open Sans", sans-serif; text-align: center; background: #EAF1EF; color: #33443E; } .zx-sit.is-calm { background: #DFF5EC; color: #015640; } .zx-sit.is-hot { background: #FFEFC9; color: #6B4300; } .zx-sit.is-stuck { background: #FBE2DA; color: #7F2811; } .zx-sit.is-cold { background: #E1EBF6; color: #1F4467; }

    /* the seven baskets */
    .zx-row { display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); gap: 10px; margin: 0; padding: 0; list-style: none; }
    .zx-one { position: relative; display: flex; flex-direction: column; min-width: 0; border: 1px solid #D2DDDB; border-radius: 18px; background: #fff; transition: border-color .15s, box-shadow .15s, transform .15s; } .zx-one.has-eggs { border-color: #9CCFBE; background: linear-gradient(#F3FBF8, #fff 60%); }
    .zx-face { display: flex; flex-direction: column; align-items: center; width: 100%; padding: 11px 8px 10px; border: 0; background: none; text-align: center; color: var(--zx-ink); }
    button.zx-face { cursor: pointer; } .zx-one:has(button.zx-face:hover) { border-color: #00A47D; box-shadow: 0 14px 26px -20px rgba(15, 42, 34, .6); transform: translateY(-2px); } .zx button:focus-visible, .zx a:focus-visible, .zx summary:focus-visible { outline: 3px solid #0F2A22; outline-offset: 2px; }
    .zx-name { display: flex; align-items: center; justify-content: center; gap: 6px; min-height: 36px; font: 800 15px/1.15 "Manrope", "Open Sans", sans-serif; text-wrap: balance; } .zx-name img { width: 26px; height: 26px; flex: none; }
    .zx-basket { position: relative; display: block; width: 100%; max-width: 156px; margin: 4px auto 5px; aspect-ratio: 3 / 2; } .zx-basket img { display: block; width: 100%; height: 100%; object-fit: contain; } .zx-basket b { position: absolute; right: 4px; bottom: 2px; display: grid; place-items: center; min-width: 27px; height: 27px; padding: 0 6px; border: 2px solid #fff; border-radius: 99px; background: #0F2A22; font: 800 15px/1 "Manrope", sans-serif; color: #fff; }
    .zx-price { display: flex; flex-wrap: wrap; align-items: baseline; justify-content: center; gap: 1px 8px; font: 800 17px/1.25 "Manrope", "Open Sans", sans-serif; font-variant-numeric: tabular-nums; } .zx-price small { flex-basis: 100%; font: 600 12.5px/1.2 "Open Sans", sans-serif; color: #5E7069; }
    /* an egg more, an egg less */
    .zx-step { display: flex; align-items: center; justify-content: center; gap: 7px; padding: 0 6px 11px; } .zx-step button { display: grid; place-items: center; width: 38px; height: 38px; border: 2px solid #B9D3CB; border-radius: 99px; background: #fff; font: 800 21px/1 "Manrope", sans-serif; color: #016950; cursor: pointer; } .zx-step button:hover:not(:disabled) { border-color: #00A47D; background: #EAF9F3; } .zx-step button:disabled { opacity: .35; cursor: default; } .zx-step b { min-width: 25px; font: 800 21px/1 "Manrope", sans-serif; text-align: center; color: var(--zx-ink); font-variant-numeric: tabular-nums; }
    .zx-pop { animation: zx-pop .3s cubic-bezier(.3, 1.6, .5, 1); } @keyframes zx-pop { from { scale: .8; } }

    /* the ten eggs that still have no basket */
    .zx-tray { display: flex; flex-wrap: wrap; align-items: center; gap: 6px 16px; min-height: 84px; padding: 10px 20px; border-radius: 18px; background: #FFF6E0; } .zx-tray > div:first-child { flex: 1 1 320px; } .zx-tray h2 { margin: 0; font: 800 20px/1.2 "Manrope", "Open Sans", sans-serif; color: var(--zx-ink); } .zx-tray p { margin: 3px 0 0; font-size: 15px; line-height: 1.35; }
    .zx-loose { display: flex; align-items: center; min-height: 42px; } .zx-loose img { width: 38px; height: 38px; margin-left: -7px; transition: opacity .2s, scale .2s; } .zx-loose img:not(.is-left) { opacity: .13; scale: .8; } .zx-left { min-width: 9.5em; font: 800 16px/1.2 "Manrope", "Open Sans", sans-serif; color: var(--zx-ink); }

    @media (max-width: 1100px) { .zx-row { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
    @media (max-width: 640px) { .zx-row { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px; } .zx-basket { max-width: 124px; } .zx-tray { padding: 10px 14px; } .zx-tray h2 { font-size: 18px; } .zx-loose img { width: 32px; height: 32px; } .zx-step button { width: 42px; height: 42px; } }
    @media (prefers-reduced-motion: reduce) { .zx-pop { animation: none; } .zx-one { transition: none; } }
</style>
<script>
    /** What the pages with eggs do the same: ten eggs, seven baskets. */
    window.zxEggs = (places, begin = {}) => ({
        eggs: Object.fromEntries(places.map((place) => [place, begin[place] ?? 0])),
        used() { return places.reduce((sum, place) => sum + this.eggs[place], 0); },
        left() { return 10 - this.used(); },
        put(place) { if (this.left() > 0) this.eggs[place]++; },
        take(place) { if (this.eggs[place] > 0) this.eggs[place]--; },
        baskets() { return places.filter((place) => this.eggs[place] > 0); },
        /** The one that has more than four, if there is one. */
        heavy() { return places.find((place) => this.eggs[place] > 4); },
    });
    /** Whole zeds the way the page's language writes them. */
    window.zxZeds = (style, value) => { const cents = Number.isInteger(value) ? 0 : 2, [whole, part] = Math.abs(value).toFixed(cents).split('.'), n = whole.replace(/\B(?=(\d{3})+(?!\d))/g, style.thou) + (part ? style.dec + part : ''); return (value < 0 ? '−' : '') + (style.before ? 'Ƶ\u00A0' + n : n + '\u00A0Ƶ'); };
</script>
@endonce
