{{-- The PISA pages' look (Daniel, 2026-11-16: "more attractive, more friendly and bigger ... without losing the
     practical aspect"): the app's greens, a colour per PISA level that darkens as the levels go up, big cards. --}}
<style>
    .zp { --zp-ink: #0F2A22; --zp-muted: #3F524B; --zp-soft: #5E7069; --zp-line: #D2DDDB; --zp-green: #00A47D; --zp-deep: #016950;
          --zp-mint: #E7FBF3; max-width: 1080px; margin: 0 auto; padding: 4px 4px 28px; color: var(--zp-ink); }
    .zp h1, .zp h2, .zp h3 { font-family: "Manrope", sans-serif; }
    .zp a { text-decoration: none; }

    /* a colour per PISA level (sort_order 1 = Below Level 1 ... 6 = Level 5) */
    .zp-l1 { --zp-lv: #CFEFE4; --zp-lv-ink: #016950; }
    .zp-l2 { --zp-lv: #9FE0CB; --zp-lv-ink: #0F2A22; }
    .zp-l3 { --zp-lv: #00A47D; --zp-lv-ink: #fff; }
    .zp-l4 { --zp-lv: #00866A; --zp-lv-ink: #fff; }
    .zp-l5 { --zp-lv: #016950; --zp-lv-ink: #fff; }
    .zp-l6 { --zp-lv: #0B3D31; --zp-lv-ink: #fff; }
    .zp-badge { flex: none; display: grid; place-items: center; width: 56px; height: 56px; border-radius: 16px; background: var(--zp-lv, #00A47D);
        color: var(--zp-lv-ink, #fff); font: 800 24px/1 "Manrope", sans-serif; box-shadow: 0 4px 12px rgba(1, 105, 80, .18); }
    .zp-badge-big { width: 76px; height: 76px; border-radius: 20px; font-size: 32px; }

    .zp-btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; min-height: 48px; padding: 10px 20px; border-radius: 999px;
        font: 800 16px/1.2 "Manrope", sans-serif; transition: transform .15s, box-shadow .15s, background .15s; cursor: pointer; border: 2px solid transparent; }
    .zp-btn:focus-visible { outline: 3px solid #FFD54F; outline-offset: 2px; }
    .zp-btn-main { background: #fff; color: var(--zp-deep); box-shadow: 0 6px 18px rgba(0, 0, 0, .18); }
    .zp-btn-main:hover { transform: translateY(-2px); }
    .zp-btn-ghost { background: rgba(255, 255, 255, .14); color: #fff; border-color: rgba(255, 255, 255, .6); }
    .zp-btn-ghost:hover { background: rgba(255, 255, 255, .24); }
    .zp-btn-green { background: var(--zp-green); color: #fff; }
    .zp-btn-green:hover { background: var(--zp-deep); }
    .zp-btn-line { background: #fff; color: var(--zp-deep); border-color: #B7E3D6; }
    .zp-btn-line:hover { border-color: var(--zp-green); }
    .zp-btn-green:focus-visible, .zp-btn-line:focus-visible { outline-color: var(--zp-green); }

    /* the hero */
    .zp-hero { display: grid; grid-template-columns: minmax(0, 1.6fr) minmax(240px, 1fr); gap: 24px; align-items: center; padding: 28px 30px; border-radius: 24px;
        background: radial-gradient(circle at 85% 15%, rgba(255, 255, 255, .16), transparent 45%), linear-gradient(135deg, #00A47D 0%, #016950 70%, #0B3D31 100%);
        color: #fff; box-shadow: 0 10px 30px rgba(1, 105, 80, .22); margin-bottom: 18px; }
    .zp-eyebrow { margin: 0 0 6px; font-size: 13px; font-weight: 800; letter-spacing: .1em; text-transform: uppercase; color: #CFF5E7; }
    .zp .zp-title { margin: 0; font-size: clamp(34px, 5vw, 48px); font-weight: 800; line-height: 1.05; color: #fff; }
    .zp-tagline { margin: 10px 0 18px; font-size: 18px; line-height: 1.45; color: #EAFBF4; max-width: 46ch; }
    .zp-actions { display: flex; flex-wrap: wrap; gap: 10px; }
    .zp-next { margin: 14px 0 0; font-size: 15px; color: #DDF7EE; }
    .zp-next strong { color: #fff; }
    .zp-hero-card { background: rgba(255, 255, 255, .12); border: 1px solid rgba(255, 255, 255, .28); border-radius: 20px; padding: 18px; text-align: center; }
    .zp-ring { width: 132px; height: 132px; display: block; margin: 0 auto 8px; }
    .zp-ring circle { fill: none; stroke-width: 12; }
    .zp-ring .zp-ring-track { stroke: rgba(255, 255, 255, .22); }
    .zp-ring .zp-ring-fill { stroke: #FFD54F; stroke-linecap: round; transform: rotate(-90deg); transform-origin: 50% 50%; }
    .zp-ring text { fill: #fff; font: 800 30px "Manrope", sans-serif; }
    .zp-ring .zp-ring-of { font-size: 15px; font-weight: 700; fill: #DDF7EE; }
    .zp-hero-card p { margin: 4px 0 0; font-size: 15px; color: #EAFBF4; }
    .zp-month { margin-top: 10px; padding-top: 10px; border-top: 1px solid rgba(255, 255, 255, .25); }
    .zp-stars { display: block; font-size: 24px; line-height: 1.1; letter-spacing: 3px; color: #FFD66B; }
    .zp-stars i { font-style: normal; color: rgba(255, 255, 255, .28); }
    .zp-hero-card .zp-month p:first-of-type { font-weight: 700; color: #fff; }

    /* what PISA is, in three tiles */
    .zp-facts { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; margin-bottom: 12px; }
    .zp-fact { background: #fff; border: 1px solid var(--zp-line); border-radius: 18px; padding: 16px 18px; display: flex; gap: 12px; align-items: flex-start; }
    .zp-fact-icon { flex: none; width: 44px; height: 44px; border-radius: 14px; background: var(--zp-mint); display: grid; place-items: center; font-size: 22px; }
    .zp-fact h2 { margin: 0 0 2px; font-size: 16px; font-weight: 800; }
    .zp-fact p { margin: 0; font-size: 15px; line-height: 1.45; color: var(--zp-muted); }
    .zp-more { background: #fff; border: 1px solid var(--zp-line); border-radius: 18px; margin-bottom: 22px; }
    .zp-more summary { cursor: pointer; padding: 14px 18px; font: 800 16px "Manrope", sans-serif; color: var(--zp-deep); list-style: none; }
    .zp-more summary::-webkit-details-marker { display: none; }
    .zp-more summary::after { content: "＋"; float: right; }
    .zp-more[open] summary::after { content: "－"; }
    .zp-more summary:focus-visible { outline: 3px solid var(--zp-green); outline-offset: -3px; border-radius: 18px; }
    .zp-more div { padding: 0 18px 16px; font-size: 16px; line-height: 1.55; color: var(--zp-muted); }
    .zp-more p { margin: 0 0 10px; }

    /* the levels as a path, from Below Level 1 up to Level 5 */
    .zp-section-title { margin: 0 0 4px; font-size: 22px; font-weight: 800; }
    .zp-section-hint { margin: 0 0 14px; font-size: 15px; color: var(--zp-soft); max-width: 70ch; }
    .zp-path { list-style: none; margin: 0; padding: 0; position: relative; }
    .zp-path::before { content: ""; position: absolute; left: 39px; top: 30px; bottom: 30px; width: 4px; border-radius: 4px;
        background: linear-gradient(#CFEFE4, #00A47D 45%, #0B3D31); }
    .zp-path li { position: relative; margin-bottom: 10px; }
    .zp-level { display: flex; align-items: center; gap: 16px; padding: 14px 16px 14px 12px; background: #fff; border: 1px solid var(--zp-line); border-radius: 20px;
        color: inherit; transition: border-color .15s, box-shadow .15s, transform .15s; }
    .zp-level:hover, .zp-level:focus-visible { border-color: var(--zp-green); box-shadow: 0 8px 22px rgba(1, 105, 80, .12); transform: translateX(3px); outline: none; }
    .zp-level .zp-badge { position: relative; z-index: 1; }
    .zp-level-text { flex: 1; min-width: 0; }
    .zp-level-name { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; margin: 0 0 2px; font: 800 18px/1.3 "Manrope", sans-serif; }
    .zp-baseline { font-size: 12px; font-weight: 800; color: #8a6d1d; background: #FFF5D4; border: 1px solid #F1E2B0; border-radius: 999px; padding: 2px 9px; }
    .zp-level-desc { margin: 0; font-size: 15px; line-height: 1.45; color: var(--zp-muted); }
    .zp-level-side { flex: none; width: 150px; display: flex; flex-direction: column; align-items: flex-end; gap: 6px; }
    .zp-bar { display: block; width: 100%; height: 10px; border-radius: 99px; background: #E6ECEA; overflow: hidden; }
    .zp-bar span { display: block; height: 100%; border-radius: 99px; background: linear-gradient(90deg, #00A47D, #2BC79F); }
    .zp-level-meta { font-size: 14px; font-weight: 700; color: var(--zp-soft); white-space: nowrap; }
    .zp-go { font-size: 22px; color: var(--zp-green); }

    /* a level's page */
    .zp-back { display: inline-flex; margin-bottom: 14px; }
    .zp-level-hero { display: flex; gap: 20px; align-items: center; padding: 22px 24px; background: #fff; border: 1px solid var(--zp-line); border-radius: 24px; margin-bottom: 18px; }
    .zp-level-hero h1 { margin: 0 0 4px; font-size: clamp(26px, 3.4vw, 34px); font-weight: 800; }
    .zp-level-hero .zp-level-desc { font-size: 16px; }
    .zp-level-hero .zp-bar { max-width: 360px; margin-top: 12px; }
    .zp-level-hero .zp-level-meta { display: block; margin-top: 6px; }
    .zp-level-nav { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 10px; margin-top: 18px; }

    .zp-cards { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 16px; }
    .zp-card { display: flex; flex-direction: column; background: #fff; border: 1px solid var(--zp-line); border-radius: 22px; overflow: hidden;
        transition: border-color .15s, box-shadow .15s, transform .15s; }
    .zp-card:hover { border-color: var(--zp-green); box-shadow: 0 10px 26px rgba(1, 105, 80, .12); transform: translateY(-2px); }
    /* flex, not grid: in a grid the picture's height had no limit, and a tall receipt ran over the card's text */
    .zp-card-pic { display: flex; align-items: center; justify-content: center; height: 190px; padding: 12px; overflow: hidden; background: #F4F8F6; border-bottom: 1px solid #E6ECEA; }
    .zp-card-pic img { width: 100%; height: 100%; object-fit: contain; border-radius: 8px; }
    .zp-card-pic span { font-size: 56px; }
    .zp-card-body { flex: 1; display: flex; flex-direction: column; gap: 8px; padding: 16px 18px 18px; }
    .zp-card-top { display: flex; align-items: center; justify-content: space-between; gap: 8px; }
    .zp-card h2 { margin: 0; font-size: 19px; font-weight: 800; line-height: 1.3; }
    .zp-card-desc { margin: 0; font-size: 15px; line-height: 1.45; color: var(--zp-muted); display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
    .zp-card-meta { margin: 0; font-size: 14px; color: var(--zp-soft); }
    .zp-chip { flex: none; font-size: 13px; font-weight: 800; border-radius: 999px; padding: 4px 10px; background: #F1F4F3; color: var(--zp-soft); }
    .zp-chip.is-best { background: #FFF5D4; color: #8a6d1d; }
    .zp-chip.is-perfect { background: #DDF5EC; color: var(--zp-deep); }
    .zp-card-actions { display: flex; flex-wrap: wrap; gap: 8px; margin-top: auto; padding-top: 6px; }
    .zp-card-actions .zp-btn { flex: 1 1 auto; min-height: 46px; font-size: 15px; padding: 8px 14px; }
    .zp-empty { background: #fff; border: 1px dashed var(--zp-line); border-radius: 20px; padding: 28px; text-align: center; font-size: 16px; }

    .zp-disclaimer { margin: 26px 0 0; text-align: center; font-size: 13px; color: var(--zp-soft); }

    @media (max-width: 860px) {
        .zp-hero { grid-template-columns: 1fr; padding: 22px 20px; }
        .zp-facts { grid-template-columns: 1fr; }
        .zp-level { flex-wrap: wrap; }
        .zp-level-side { width: 100%; flex-direction: row; align-items: center; }
        .zp-level-side .zp-bar { flex: 1; }
        .zp-go { display: none; }
        /* on a phone the path stays short: each level's whole text is on its own page */
        .zp-path .zp-level-desc { display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
        .zp-level-hero { flex-direction: column; align-items: flex-start; }
    }
    @media (prefers-reduced-motion: reduce) { .zp-level, .zp-card, .zp-btn { transition: none; } }
</style>
