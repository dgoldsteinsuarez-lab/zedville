{{-- The look the three pages of the investments share: the seven places as baskets with eggs, the colours of the three kinds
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
    /* how many zeds */
    .zx-step { display: flex; align-items: center; justify-content: center; gap: 4px; padding: 0 6px 11px; } .zx-step button { flex: none; display: grid; place-items: center; width: 34px; height: 34px; border: 2px solid #B9D3CB; border-radius: 99px; background: #fff; font: 800 21px/1 "Manrope", sans-serif; color: #016950; cursor: pointer; } .zx-step button:hover:not(:disabled) { border-color: #00A47D; background: #EAF9F3; } .zx-step button:disabled { opacity: .35; cursor: default; } .zx-step label { position: relative; flex: 0 1 82px; min-width: 0; margin: 0; } .zx-step input { width: 100%; height: 38px; padding: 0 19px 0 4px; border: 2px solid #B9D3CB; border-radius: 11px; background: #fff; font: 800 16px/1 "Manrope", sans-serif; text-align: right; color: var(--zx-ink); font-variant-numeric: tabular-nums; } .zx-step input:focus { border-color: #00A47D; outline: 3px solid #0F2A22; outline-offset: 1px; } .zx-step label span { position: absolute; right: 7px; top: 50%; translate: 0 -50%; font: 700 13px/1 "Manrope", sans-serif; color: #5E7069; }
    .zx-pop { animation: zx-pop .3s cubic-bezier(.3, 1.6, .5, 1); } @keyframes zx-pop { from { scale: .8; } }

    /* what is being shared out: the saying, and how much there is and is left */
    .zx-tray { display: flex; flex-wrap: wrap; align-items: center; gap: 6px 16px; min-height: 84px; padding: 10px 20px; border-radius: 18px; background: #FFF6E0; } .zx-tray > div:first-child { flex: 1 1 320px; } .zx-tray h2 { margin: 0; font: 800 20px/1.2 "Manrope", "Open Sans", sans-serif; color: var(--zx-ink); } .zx-tray p { margin: 3px 0 0; font-size: 15px; line-height: 1.35; }
    .zx-saying { display: flex; align-items: center; gap: 11px; } .zx-saying > img { width: 40px; height: 40px; flex: none; } .zx-saying b { font: 800 16px/1.3 "Manrope", "Open Sans", sans-serif; color: var(--zx-ink); }
    .zx-left { min-width: 9.5em; text-align: right; font: 700 14.5px/1.3 "Open Sans", sans-serif; color: #44564F; } .zx-left > b { display: block; font: 800 25px/1.15 "Manrope", "Open Sans", sans-serif; color: var(--zx-ink); font-variant-numeric: tabular-nums; }

    @media (max-width: 1100px) { .zx-row { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
    @media (max-width: 640px) { .zx-row { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px; } .zx-basket { max-width: 124px; } .zx-tray { padding: 10px 14px; } .zx-tray h2 { font-size: 18px; } .zx-left { text-align: left; } .zx-step button { width: 40px; height: 40px; } }
    @media (prefers-reduced-motion: reduce) { .zx-pop { animation: none; } .zx-one { transition: none; } }
</style>
<script>
    /**
     * What the pages where money is shared out do the same: how many zeds go to each of the seven places. The page says how
     * many there are, whole(), and the least a place can have, each(); rule is what being spread means (Investments).
     */
    window.zxMoney = (places, begin, rule, style) => ({
        mine: Object.fromEntries(places.map((place) => [place, begin[place] ?? 0])),
        used() { return places.reduce((sum, place) => sum + this.mine[place], 0); },
        left() { return this.whole() - this.used(); },
        /** What the + would add: ten, or what is left; nothing if the place would still have too little. */
        more(place) { const add = Math.min(10, this.left()); return add > 0 && this.mine[place] + add >= this.each() ? add : 0; },
        put(place) { this.mine[place] += this.more(place); },
        take(place) { const rest = this.mine[place] - 10; this.mine[place] = rest < this.each() ? 0 : rest; },
        /** Whole zeds: «1.000» is a thousand and «12,7» is twelve; never more than there is. */
        type(place, field) {
            const n = parseInt(field.value.replace(/[.,\s](?=\d{3}(\D|$))/g, ''), 10) || 0, most = Math.max(0, this.left() + this.mine[place]);
            this.mine[place] = Math.min(Math.max(0, n), most);
            if (n > most) field.value = most || '';
        },
        /** Leaving the field: less than the least is the least, if there is enough for it. */
        leave(place, field) { const n = this.mine[place], least = this.each(); if (n && n < least) this.mine[place] = this.left() + n >= least ? least : 0; field.value = this.mine[place] || ''; },
        chosen() { return places.filter((place) => this.mine[place] > 0); },
        part(place) { const used = this.used(); return used ? Math.round(100 * this.mine[place] / used) : 0; },
        /** The one that has too much of the money, if there is one. */
        heavy() { return places.find((place) => this.part(place) > rule.most); },
        /** The eggs a basket shows for these zeds: the more money, the more eggs. */
        eggs(place) { const n = this.mine[place]; return n ? Math.min(10, Math.max(1, Math.round(10 * n / Math.max(1, this.whole())))) : 0; },
        percent(n) { return n + (style.before ? '%' : '\u00A0%'); },
    });
    /** Whole zeds the way the page's language writes them. */
    window.zxZeds = (style, value) => { const cents = Number.isInteger(value) ? 0 : 2, [whole, part] = Math.abs(value).toFixed(cents).split('.'), n = whole.replace(/\B(?=(\d{3})+(?!\d))/g, style.thou) + (part ? style.dec + part : ''); return (value < 0 ? '−' : '') + (style.before ? 'Ƶ\u00A0' + n : n + '\u00A0Ƶ'); };
</script>
@endonce
