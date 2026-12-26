{{-- Styles shared by the survey (wizard) and its saved results (profile.partials.surveys-results). --}}
@once
<style>
    /* wide and compact, so a step fits the screen without scrolling (Daniel,
       2026-10-28: "expand the questions on the browser"). width: the steps size to
       the survey's own width, so it can't come from its content. */
    .zvq { width: 100%; max-width: 1100px; margin: 0 auto; background: #fff; border: 1px solid #D2DDDB; border-radius: 16px; padding: 18px 22px; position: relative; container-type: inline-size; }
    .zvq [x-cloak] { display: none !important; }
    .zvq-head { display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap; margin-bottom: 10px; }
    .zvq-title { font-size: 13px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: #00A47D; }
    .zvq-progress { display: flex; align-items: center; gap: 10px; font-size: 13px; line-height: 1.3; white-space: nowrap; color: #CFF3E6; }
    .zvq-bar { width: 110px; height: 8px; background: rgba(255, 255, 255, .25); border-radius: 999px; overflow: hidden; }
    .zvq-bar-fill { height: 100%; background: #FFE08A; border-radius: 999px; transition: width .3s; }
    .zvq-skip { margin: 0; line-height: 1; }
    .zvq-skip button { padding: 0; border: 0; background: none; color: #fff; font-size: 13px; line-height: 1.3; text-decoration: underline; cursor: pointer; }
    /* the question: the biggest text on the page, white on Zedville's green (Daniel, 2026-12-22) */
    .zvq-ask { display: flex; align-items: center; gap: 16px; margin-bottom: 14px; padding: 14px 20px; border-radius: 16px; background: linear-gradient(120deg, #014D3B, #017A5D); color: #fff; }
    .zvq-avatar { flex: none; width: 54px; height: 54px; border-radius: 999px; background: #E7FBF3; display: flex; align-items: center; justify-content: center; font-size: 30px; }
    .zvq-ask-main { flex: 1; min-width: 0; }
    .zvq-ask-top { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 4px 16px; margin-bottom: 4px; }
    .zvq-ask-topic { margin: 0; font-size: 13px; line-height: 1.3; color: #CFF3E6; }
    .zvq-ask-topic b { margin-right: 8px; font-weight: 800; letter-spacing: .06em; text-transform: uppercase; color: #FFE08A; }
    .zvq-ask-q { margin: 0; font-size: 25px; line-height: 1.25; font-weight: 800; color: #fff; }
    .zvq-ask-q.is-long { font-size: 22px; }
    .zvq-ask-q.is-longer { font-size: 20px; }
    .zvq-ask-q.is-text { font-size: 17px; line-height: 1.5; font-weight: 500; }
    .zvq-ask .zvq-count { flex: none; font-size: 15px; padding: 8px 16px; }
    .zvq-muted { color: #8A9A95; font-size: 14px; }
    .zvq-error { margin-bottom: 12px; padding: 10px 14px; border-radius: 10px; background: #FDECEC; color: #B4232B; font-size: 14px; font-weight: 600; }
    .zvq-note { padding: 12px 14px; border-radius: 10px; background: #FFF5D4; border: 1px solid #F1E2B0; color: #6b5417; font-size: 14px; }
    .zvq-link { color: #016950; font-weight: 700; text-decoration: underline; }
    .zvq-promise { display: flex; gap: 10px; align-items: center; padding: 14px; border: 1px solid #D2DDDB; border-radius: 12px; cursor: pointer; font-weight: 600; color: #0F2A22; }
    .zvq-promise input { width: 20px; height: 20px; accent-color: #00A47D; }
    .zvq-private { margin: 10px 2px 0; font-size: 15px; line-height: 1.45; color: #47564F; }
    /* the answers one under the other (Daniel, 2026-10-29: "not two columns of the
       choices"), as tall as the screen has room for: --n answers share the height left
       (--zvq-chrome: everything else on the page), so there's air between them and still
       no scrolling (2026-12-22: "the options are too tight, make more space") */
    .zvq-options { --h: clamp(42px, calc((100vh - var(--zvq-chrome, 330px)) / var(--n, 5) - 10px), 76px); display: grid; gap: var(--g, 10px); }
    .zvq-option { display: flex; align-items: center; gap: 16px; text-align: left; width: 100%; min-height: var(--h); padding: 4px 18px; border: 2px solid #DCE6E2; border-radius: 14px; background: #fff; cursor: pointer; transition: border-color .15s, background .15s, box-shadow .15s; }
    .zvq-option::before { content: ''; flex: none; width: 22px; height: 22px; border-radius: 999px; border: 2px solid #9DB8AF; background: #fff; transition: border .15s; }
    .zvq-option:hover { border-color: #00A47D; background: #F7FCFA; }
    .zvq-option.is-on { border-color: #00A47D; background: #E9FAF4; box-shadow: 0 0 0 3px rgba(0, 164, 125, .2); }
    .zvq-option.is-on::before { border: 7px solid #00A47D; }
    /* name and text on the left, Need/Want and the price on the right */
    .zvq-option-main { flex: 1; min-width: 0; display: flex; flex-wrap: wrap; align-items: baseline; column-gap: 12px; }
    .zvq-option-title { font-size: 17px; line-height: 1.3; font-weight: 700; color: #0F2A22; }
    .zvq-option-text { font-size: 14px; line-height: 1.3; color: #5B6B66; }
    .zvq-option-side { flex: none; display: flex; align-items: center; gap: 14px; }
    .zvq-option-side .zvq-option-price { min-width: 104px; text-align: right; font-size: 15px; font-weight: 700; color: #0F2A22; }
    .zvq-option-price { font-size: 13px; color: #5B6B66; white-space: nowrap; }
    .zvq-tag { display: inline-block; padding: 2px 9px; border-radius: 999px; font-size: 12px; font-weight: 700; white-space: nowrap; }
    .zvq-tag.is-need { background: #E7FBF3; color: #016950; }
    .zvq-tag.is-want { background: #FFF0E0; color: #A3550A; }
    .zvq-count { font-size: 13px; font-weight: 700; padding: 4px 12px; border-radius: 999px; background: #F1F4F3; color: #5B6B66; }
    .zvq-count.is-done { background: #E7FBF3; color: #016950; }
    .zvq-group { margin-top: 14px; }
    .zvq-group-title { font-size: 12px; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; color: #8A9A95; margin-bottom: 8px; }
    .zvq-items { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 8px; }
    .zvq-item { display: grid; grid-template-columns: auto 1fr; grid-template-areas: "check name" "check price"; column-gap: 10px; align-items: center; text-align: left; padding: 9px 12px; border: 1px solid #D2DDDB; border-radius: 10px; background: #fff; cursor: pointer; transition: border-color .15s, background .15s; }
    .zvq-item:hover:not(:disabled) { border-color: #00A47D; }
    .zvq-item.is-on { border-color: #00A47D; background: #F0FBF7; }
    .zvq-item.is-locked { cursor: default; }
    .zvq-item.is-full { opacity: .45; cursor: not-allowed; }
    .zvq-item-check { grid-area: check; width: 24px; height: 24px; border-radius: 999px; border: 1px solid #B7E3D6; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 700; color: #00A47D; }
    .zvq-item.is-on .zvq-item-check { background: #00A47D; border-color: #00A47D; color: #fff; }
    .zvq-item-name { grid-area: name; font-weight: 600; font-size: 14px; color: #0F2A22; line-height: 1.25; }
    .zvq-item-price { grid-area: price; font-size: 12px; color: #6B7B76; }
    /* Back, the month so far and Next in one bar that stays in sight */
    .zvq-dock { position: sticky; bottom: 0; z-index: 2; display: flex; justify-content: space-between; align-items: center; gap: 16px; margin-top: 14px; padding: 10px 0; background: #fff; border-top: 1px solid #E3ECE8; }
    .zvq-dock > .themeBtn { margin-left: auto; }
    .zvq-dock .themeBtn:disabled { opacity: .5; cursor: not-allowed; }
    .zvq-month { flex: 1; display: flex; align-items: center; justify-content: center; gap: 6px 12px; flex-wrap: wrap; }
    .zvq-month + .themeBtn, .zvq-month ~ .themeBtn { margin-left: 0; }
    .zvq-month-label { font-size: 13px; color: #5B6B66; }
    .zvq-month-total { font-size: 21px; font-weight: 800; color: #0F2A22; }
    .zvq-month-pct { font-size: 13px; color: #5B6B66; }
    .zvq-nav { display: flex; justify-content: space-between; align-items: center; gap: 10px; margin-top: 18px; }
    .zvq-nav .themeBtn:disabled { opacity: .5; cursor: not-allowed; }
    /* the profile and its month side by side */
    @container (min-width: 700px) {
        .zvq-result { display: grid; grid-template-columns: minmax(0, 5fr) minmax(0, 7fr); gap: 16px; align-items: stretch; }
        .zvq-result > .zvq-type { display: flex; flex-direction: column; justify-content: center; margin-bottom: 0; }
    }
    .zvq-type { padding: 18px; border-radius: 14px; background: linear-gradient(135deg, #E7FBF3, #F4F8F6); border: 1px solid #B7E3D6; text-align: center; margin-bottom: 12px; }
    .zvq-type-title { font-size: 26px; font-weight: 800; color: #016950; margin-bottom: 6px; }
    .zvq-type-text { margin: 0 0 8px; color: #2A3B36; }
    .zvq-type-tip { margin: 0; font-size: 14px; font-weight: 600; color: #7A5B0C; }
    .zvq-type-next { margin-top: 18px; padding-top: 14px; border-top: 1px solid #B7E3D6; font-size: 13px; line-height: 1.45; color: #44564F; }
    .zvq-type-next p { margin: 0 0 10px; }
    .zvq-summary { border: 1px solid #E3ECE8; border-radius: 12px; padding: 12px 16px; }
    .zvq-summary-title { font-size: 12px; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; color: #8A9A95; margin-bottom: 6px; }
    .zvq-summary-row { display: flex; justify-content: space-between; align-items: center; gap: 14px; padding: 5px 0; border-bottom: 1px dashed #E3ECE8; font-size: 15px; line-height: 1.3; }
    .zvq-summary-what { min-width: 0; font-weight: 600; color: #0F2A22; }
    .zvq-summary-what small { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; font-size: 12px; font-weight: 400; line-height: 1.35; color: #5B6B66; }
    .zvq-summary-right { flex: none; display: flex; flex-direction: column; align-items: flex-end; gap: 1px; font-weight: 700; color: #0F2A22; white-space: nowrap; }
    .zvq-summary-right i, .zvq-parts i { display: inline-block; width: 10px; height: 10px; margin-right: 6px; border-radius: 3px; background: #00A47D; vertical-align: 0; }
    .zvq-summary-right i.is-want, .zvq-parts i.is-want { background: #F39A3B; }
    .zvq-parts i.is-left { background: #C4D3CD; }
    .zvq-parts { display: grid; grid-template-columns: auto auto minmax(0, 1.3fr); gap: 6px 18px; margin-top: 8px; font-size: 14px; line-height: 1.35; color: #0F2A22; }
    .zvq-parts b { font-size: 16px; }
    .zvq-parts small { display: block; font-size: 12px; color: #5B6B66; }
    .zvq-guide { margin: 8px 0 0; font-size: 13px; line-height: 1.4; color: #44564F; }
    .zvq-split { display: flex; height: 14px; border-radius: 999px; overflow: hidden; background: #C4D3CD; margin-top: 10px; }
    .zvq-split-needs { background: #00A47D; }
    .zvq-split-wants { background: #F39A3B; }
    /* In Settings the survey has the card's whole width, without a card inside the
       card, and the page above it is tighter - a step fits the screen (2026-10-28) */
    main:has(.zv-settings) { padding-top: 24px; padding-bottom: 8px; position: relative; }
    /* Back beside the page's title, not on a row of its own */
    main:has(.zv-settings) > .zv-page-back { position: absolute; top: 24px; left: 32px; }
    main:has(.zv-settings) > .zv-page-back > a { margin-bottom: 0; }
    main:has(.zv-settings) .zv-settings-title { padding-left: 120px; min-height: 38px; }
    .zv-settings:has(#tab3.active) { max-width: 1140px; padding: 10px 18px 6px; margin-top: 8px; }
    .zv-settings .zvq { border: 0; padding: 0; max-width: none; }
    @media (max-width: 640px) {
        .zvq { padding: 16px; border-radius: 12px; }
        .zvq-ask { padding: 14px; gap: 12px; flex-wrap: wrap; }
        .zvq-avatar { display: none; }
        .zvq-ask-main { flex-basis: 100%; }
        .zvq-progress { width: 100%; }
        .zvq-bar { flex: 1; width: auto; min-width: 20px; }
        .zvq-ask-topic span, .zvq-month-pct, .zvq-month .zvq-tag { display: none; }
        .zvq-ask-q, .zvq-ask-q.is-long { font-size: 20px; }
        .zvq-ask-q.is-text { font-size: 16px; }
        /* narrow: Need/Want and the price under the name */
        .zvq-option { flex-wrap: wrap; padding: 10px 14px; row-gap: 6px; }
        .zvq-option-main { flex: 1 1 70%; }
        .zvq-option-side { width: 100%; padding-left: 38px; justify-content: space-between; }
        .zvq-month { order: -1; flex-basis: 100%; }
        .zvq-dock { flex-wrap: wrap; }
    }
</style>
@endonce
