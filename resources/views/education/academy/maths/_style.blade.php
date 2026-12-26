{{-- The look of the Academy's maths: its drawings (_draw), the exercises and the steps. --}}
@once
<style>
    .zm [hidden] { display: none !important; }
    .zm-step, .zm-end { width: 100%; display: flex; flex-direction: column; align-items: center; text-align: center; } .st .zm-step .st-h { max-width: 34ch; margin: 0 auto 14px; } .st .zm-step .st-h.is-long { max-width: 48ch; font-size: clamp(20px, 2vw, 27px); }
    .zm-step > *, .zm-exercise > *, .zm-end { animation: zm-in .45s ease both; } @keyframes zm-in { from { opacity: 0; transform: translateY(12px); } }
    .zm-draws { display: flex; flex-direction: column; align-items: center; gap: 20px; width: 100%; max-width: 820px; min-height: 210px; justify-content: center; }
    .zm-step .zg-buttons { align-items: center; margin-top: 18px; } .zm-skip { padding: 4px 10px; border: 0; background: none; font: 700 14px/1.4 "Manrope", "Open Sans", sans-serif; color: #016950; text-decoration: underline; text-underline-offset: 3px; cursor: pointer; }

    /* the exercise: what to look at, and the question */
    .zm-exercise { display: grid; grid-template-columns: minmax(0, .9fr) minmax(0, 1fr); gap: clamp(20px, 3.4vw, 46px); align-items: center; }
    .zm-look { display: flex; flex-direction: column; align-items: center; gap: 8px; } .zm-scene { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 18px; width: 100%; min-height: 300px; padding: 22px 18px; border-radius: 30px; background: linear-gradient(170deg, #DDF2FF, #E6F8EC 70%); }
    .st .zm-ask .st-h { margin-bottom: 16px; font-size: clamp(22px, 2.15vw, 30px); line-height: 1.25; } .st .zm-ask .st-h.is-long { margin-bottom: 12px; font-size: clamp(19px, 1.75vw, 25px); } .zm-under { display: flex; align-items: center; gap: 14px; } .zm-under .st-kicker { margin: 0; }
    .zm-reply { display: flex; flex-wrap: wrap; align-items: center; gap: 12px; } .zm-choices { display: flex; flex-wrap: wrap; gap: 12px; } .zm-choices .st-choice { padding: 12px 26px; }
    .zm-input { display: inline-flex; align-items: center; gap: 10px; padding: 6px 18px 6px 8px; border: 3px solid #B9D3CB; border-radius: 20px; background: #fff; font: 800 24px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zm-input:focus-within { border-color: #00A47D; }
    .zm-input input { width: 7ch; min-width: 0; padding: 6px 10px; border: 0; background: none; font: inherit; text-align: right; color: inherit; outline: 0; box-shadow: none; } .zm-input input::placeholder { color: #9DB5AD; } .zm-input span { font-size: 19px; }
    .zm-verdict { display: flex; flex-direction: column; align-items: flex-start; gap: 10px; } .zm-verdict:not(:empty) { margin-top: 12px; } .zm-verdict .zm-sum { justify-content: flex-start; gap: 6px 7px; } .zm-marked { display: flex; flex-wrap: wrap; align-items: center; gap: 6px 22px; margin-bottom: 4px; }
    .zm-verdict:has(> :nth-child(5)) { gap: 5px; } .zm-verdict .zm-v { gap: 2px; } .zm-verdict .zm-v b { padding: 5px 11px; font-size: 19px; border-radius: 12px; } .zm-verdict .zm-v small { font-size: 13px; line-height: 1.15; max-width: 160px; } .zm-verdict .zm-sum > i { padding-top: 5px; font-size: 20px; } .zm-verdict .zm-bar-box > span { height: 44px; font-size: 17px; } .zm-verdict .zm-bar-all { margin-bottom: 7px; padding-bottom: 13px; font-size: 18px; } .zm-verdict .zm-bar-over em { padding-bottom: 2px; font-size: 15px; } .zm-verdict .zm-bar-under small { padding-top: 3px; font-size: 13px; }
    .zm-verdict .zm-rows { padding: 5px 14px; font-size: 17px; } .zm-verdict .zm-rows td, .zm-verdict .zm-rows th { padding-top: 3px; padding-bottom: 3px; } .zm-verdict .zm-rows img { width: 28px; height: 28px; } .zm-verdict .zm-near { height: 112px; margin-top: 0; margin-bottom: 0; } .zm-verdict .zm-cols { --h: 96px; }
    .st .zm-mark { margin: 0; font: 800 20px/1.3 "Manrope", "Open Sans", sans-serif; color: #9A3412; } .st .zm-mark.is-right { color: #016950; }
    .zm-exercise.is-marked .zm-reply:has(.st-btn) .st-btn { display: none; } .zm-exercise.is-right .zm-input { border-color: #00A47D; background: #EAF9F3; } .zm-exercise.is-wrong .zm-input { border-color: #F2B8A2; background: #FFF6F2; }
    .zm-exercise .is-picked { border-color: #F2B8A2; background: #FFF6F2; } .zm-exercise.is-right .is-picked { border-color: #00A47D; background: #EAF9F3; } .zm-exercise :disabled:not(.is-picked):not(input) { opacity: .6; }
    .zm-end img { width: 110px; height: 110px; } .zm-end .zg-buttons { justify-content: center; }

    /* a value and the word under it; a calculation */
    .zm-v { display: inline-flex; flex-direction: column; align-items: center; gap: 4px; } .zm-v b { padding: 7px 14px; border: 2px solid #CFE0DA; border-radius: 14px; background: #fff; font: 800 21px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; white-space: nowrap; }
    .zm-v small { hyphens: auto; max-width: 116px; font-size: 14px; line-height: 1.2; color: #44564F; text-align: center; } .zm-v.is-key b { border-color: #00805F; background: #00805F; color: #fff; } .zm-v.is-key small { font-weight: 700; color: #016950; }
    .zm-sum { display: flex; flex-wrap: wrap; align-items: flex-start; justify-content: center; gap: 8px 9px; } .zm-sum > i { padding-top: 7px; font: 800 23px/1.2 "Manrope", "Open Sans", sans-serif; color: #5E7069; }
    .zm-draws .zm-v b { font-size: 26px; padding: 10px 18px; } .zm-draws .zm-v small { font-size: 15px; max-width: 150px; } .zm-draws .zm-sum > i { padding-top: 10px; font-size: 27px; }

    /* the whole, cut into its parts */
    .zm-bar { width: 100%; max-width: 720px; } .zm-bar-all { position: relative; margin: 0 4px 12px; padding-bottom: 16px; text-align: center; font: 800 21px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zm-bar-all small { margin-left: 7px; font: 600 15px/1.2 "Open Sans", sans-serif; color: #44564F; }
    .zm-bar-all::after { content: ""; position: absolute; left: 0; right: 0; bottom: 0; height: 9px; border: 2px solid #7E968D; border-bottom: 0; border-radius: 7px 7px 0 0; }
    .zm-bar-row { display: flex; gap: 3px; } .zm-bar-row > * { flex: 1 1 0; min-width: 78px; text-align: center; hyphens: auto; }
    .zm-bar-over em { padding-bottom: 5px; font: 800 17px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zm-bar-under small { padding-top: 6px; font-size: 15px; line-height: 1.2; color: #33443E; }
    .zm-bar-box { position: relative; border-radius: 16px; overflow: hidden; } .zm-bar-box > span { display: flex; align-items: center; justify-content: center; gap: 6px; height: 66px; padding: 0 4px; font: 800 19px/1.15 "Manrope", "Open Sans", sans-serif; color: #fff; } .zm-bar-box img { width: 42px; height: 42px; object-fit: contain; }
    .zm-bar-box .is-a { background: #00805F; } .zm-bar-box .is-b { background: #F6B73C; color: #3A2500; } .zm-bar-box .is-c { background: #2F6FB8; } .zm-bar-box .is-none { background: #D5E2DD; color: #0F2A22; }
    .zm-bar-box .is-off { background: repeating-linear-gradient(135deg, #FFE2D6 0 10px, #FFCDB9 10px 20px); color: #7C2D12; }
    .zm-bar-box.has-cuts { gap: 0; } .zm-bar-box.has-cuts > span { min-width: 0; padding: 0; } .zm-bar:has(.has-cuts) .zm-bar-row { gap: 0; } .zm-bar:has(.has-cuts) .zm-bar-row > * { min-width: 0; white-space: nowrap; }
    .zm-bar-box.has-cuts::after { content: ""; position: absolute; inset: 0; background: repeating-linear-gradient(90deg, transparent 0 calc(100% / var(--cuts) - 2px), rgba(255, 255, 255, .95) calc(100% / var(--cuts) - 2px) calc(100% / var(--cuts))); pointer-events: none; }

    /* from one amount to another in jumps */
    .zm-jumps { display: flex; align-items: flex-start; width: 100%; max-width: 640px; padding-top: 58px; } .zm-stop { display: flex; flex-direction: column; align-items: center; gap: 4px; flex: none; } .zm-stop b { padding: 6px 11px; border-radius: 12px; background: #0F2A22; color: #fff; font: 800 18px/1.2 "Manrope", "Open Sans", sans-serif; white-space: nowrap; } .zm-stop small { max-width: 104px; font-size: 14px; line-height: 1.2; color: #33443E; text-align: center; } .zm-stop.is-key b { background: #00805F; }
    .zm-jump { position: relative; flex: 1 1 0; min-width: 30px; height: 34px; } .zm-jump::after { content: ""; position: absolute; left: 0; right: 0; top: 16px; height: 3px; background: #9DB5AD; } .zm-jump svg { position: absolute; left: -22px; right: -22px; bottom: 34px; width: calc(100% + 44px); height: 30px; overflow: visible; } .zm-jump path { fill: none; stroke: #F08A24; stroke-width: 4; stroke-linecap: round; stroke-linejoin: round; vector-effect: non-scaling-stroke; } .zm-jump .zm-tip { display: none; }
    .zm-jump em { position: absolute; z-index: 1; left: 50%; bottom: 58px; transform: translateX(-50%); padding: 1px 8px; border-radius: 99px; background: #FFE9CC; font: 800 16px/1.4 "Manrope", "Open Sans", sans-serif; color: #7A3E00; white-space: nowrap; }
    .zm-jumps.is-long { max-width: 820px; } .zm-jumps.is-long .zm-stop b { font-size: 16px; padding: 6px 8px; } .zm-jumps.is-long .zm-jump em { font-size: 14px; padding: 1px 6px; }

    /* between two whole numbers */
    .zm-near { position: relative; width: calc(100% - 60px); max-width: 520px; height: 128px; margin: 6px 30px; } .zm-near-line { position: absolute; left: -16px; right: -16px; top: 74px; height: 4px; border-radius: 9px; background: #9DB5AD; }
    .zm-tick { position: absolute; top: 64px; width: 4px; height: 24px; margin-left: -2px; border-radius: 9px; background: #7E968D; } .zm-tick b { position: absolute; top: 30px; left: 50%; transform: translateX(-50%); padding: 1px 10px; border-radius: 99px; font: 800 20px/1.4 "Manrope", "Open Sans", sans-serif; color: #33443E; } .zm-tick.is-key { background: #00805F; } .zm-tick.is-key b { background: #00805F; color: #fff; }
    .zm-dot { position: absolute; top: 66px; width: 20px; height: 20px; margin-left: -10px; border: 4px solid #fff; border-radius: 99px; background: #F08A24; box-shadow: 0 2px 8px rgba(15, 42, 34, .35); } .zm-dot b { position: absolute; bottom: 34px; left: 50%; transform: translateX(-50%); padding: 3px 11px; border-radius: 12px; background: #FFE9CC; font: 800 19px/1.3 "Manrope", "Open Sans", sans-serif; color: #7A3E00; white-space: nowrap; }
    .zm-to { position: absolute; top: 46px; height: 16px; border: 4px solid #F08A24; border-bottom: 0; border-radius: 99px 99px 0 0; min-width: 10px; }

    /* a ticket */
    .zm-rows { min-width: 270px; border-collapse: separate; border-spacing: 0; padding: 10px 18px; border-radius: 16px; background: #fff; box-shadow: 0 16px 30px -22px rgba(15, 42, 34, .7); font: 700 19px/1.25 "Manrope", "Open Sans", sans-serif; color: #0F2A22; }
    .zm-rows td, .zm-rows th { padding: 6px 0 6px 12px; border: 0; background: none; text-align: right; vertical-align: middle; white-space: nowrap; } .zm-rows th { font: 600 16px/1.25 "Open Sans", sans-serif; color: #33443E; text-align: left; white-space: normal; text-transform: none; } .zm-rows td { font-variant-numeric: tabular-nums; } .zm-rows .zm-rows-pic { width: 38px; padding-left: 0; } .zm-rows img { width: 34px; height: 34px; object-fit: contain; }
    .zm-rows thead th { padding-bottom: 0; font-size: 14px; text-align: right; } .zm-rows td.is-key { color: #00805F; } .zm-rows tfoot td, .zm-rows tfoot th { border-top: 3px solid #0F2A22; padding-top: 8px; font-weight: 800; } .zm-draws .zm-rows { font-size: 23px; } .zm-draws .zm-rows img { width: 42px; height: 42px; }

    /* two amounts that grow together */
    .zm-ratio { display: flex; align-items: stretch; justify-content: center; gap: 6px; } .zm-pair { display: flex; flex-direction: column; justify-content: space-between; gap: 16px; padding: 14px; border-radius: 20px; background: #F1F7F5; } .zm-pair .zm-v:last-child b { border-color: #00805F; } .zm-times { display: flex; flex-direction: column; justify-content: space-around; } .zm-times em { display: flex; flex-direction: column; align-items: center; font: 800 17px/1.2 "Manrope", "Open Sans", sans-serif; color: #B45309; white-space: nowrap; } .zm-times svg { width: 54px; height: 14px; fill: none; stroke: #F08A24; stroke-width: 3; stroke-linecap: round; stroke-linejoin: round; }
    .zm-scene .zm-pair { background: rgba(255, 255, 255, .75); }

    /* things side by side */
    .zm-tags { display: flex; flex-wrap: wrap; align-items: stretch; justify-content: center; gap: 14px; } .zm-tag { position: relative; display: flex; flex-direction: column; align-items: center; justify-content: flex-start; gap: 3px; min-width: 132px; padding: 14px 16px; border: 3px solid #fff; border-radius: 24px; background: #fff; box-shadow: 0 16px 30px -22px rgba(15, 42, 34, .7); text-align: center; } .zm-tag img { width: 74px; height: 74px; object-fit: contain; }
    .zm-tag > b { font: 800 23px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; white-space: nowrap; } .zm-tag > small { font-size: 15px; line-height: 1.2; color: #44564F; } .zm-tag > span { font: 700 16px/1.25 "Manrope", "Open Sans", sans-serif; color: #33443E; } .zm-tag > em { position: absolute; right: -10px; top: -10px; padding: 5px 12px; border-radius: 99px; background: #D9381E; color: #fff; font: 800 18px/1.3 "Manrope", "Open Sans", sans-serif; transform: rotate(6deg); white-space: nowrap; } .zm-tag > em small { font-size: 13px; }
    .zm-tags.is-many .zm-tag { min-width: 112px; padding: 12px 10px; } .zm-scene .zm-tag > small, .zm-scene .zm-tag > span { max-width: 138px; } .zm-scene:has(> :nth-child(2)) { gap: 12px; padding: 14px 12px; } .zm-scene:has(> .zm-tags + .zm-tags) .zm-tag { padding: 9px 12px; } .zm-scene:has(> .zm-tags + .zm-tags) .zm-tag img { width: 54px; height: 54px; } button.zm-tag { cursor: pointer; border-color: #B9D3CB; transition: transform .15s, border-color .15s; } button.zm-tag:hover:not(:disabled), button.zm-tag:focus-visible { transform: translateY(-4px); border-color: #00A47D; }
    .zm-draws .zm-tag { min-width: 160px; } .zm-draws .zm-tag img { width: 92px; height: 92px; } .zm-draws .zm-tag > b { font-size: 26px; } .zm-scene > .zm-tags:only-child .zm-tag:only-child { min-width: 190px; padding: 20px; } .zm-scene > .zm-tags:only-child .zm-tag:only-child img { width: 116px; height: 116px; }
    .zm-draws:has(> :nth-child(2)) { gap: 16px; } .zm-draws:has(> :nth-child(2)) .zm-tag { padding: 9px 14px; } .zm-draws:has(> :nth-child(2)) .zm-tag img { width: 50px; height: 50px; } .zm-draws:has(> :nth-child(2)) .zm-bar-box > span { height: 52px; }

    /* columns that grow */
    .zm-cols { --h: 118px; display: flex; align-items: flex-end; justify-content: center; gap: 22px; } .zm-cols > div { display: flex; flex-direction: column; align-items: center; gap: 5px; } .zm-cols b { font: 800 18px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; white-space: nowrap; } .zm-cols span { position: relative; width: 74px; border-radius: 10px 10px 0 0; background: #00805F; overflow: hidden; } .zm-cols span i { position: absolute; left: 0; right: 0; top: 0; background: #F6B73C; border-bottom: 3px solid #fff; } .zm-cols small { font-size: 15px; line-height: 1.2; color: #33443E; }

    @media (max-width: 900px) {
        .zm-exercise { grid-template-columns: 1fr; gap: 14px; } .zm-scene { min-height: 0; padding: 14px 10px; border-radius: 22px; } .zm-draws { min-height: 0; gap: 14px; }
        .zm-draws .zm-v b, .zm-v b { font-size: 18px; padding: 6px 10px; } .zm-draws .zm-sum > i, .zm-sum > i { font-size: 19px; padding-top: 6px; } .zm-draws .zm-v small, .zm-v small { font-size: 13px; max-width: 92px; }
        .zm-tags { gap: 10px; } .zm-tag, .zm-draws .zm-tag { min-width: 104px; padding: 10px; border-radius: 18px; } .zm-tag img, .zm-draws .zm-tag img { width: 50px; height: 50px; } .zm-tag > b, .zm-draws .zm-tag > b { font-size: 19px; } .zm-tag > em { font-size: 15px; right: -6px; }
        .zm-rows, .zm-draws .zm-rows { min-width: 0; font-size: 17px; padding: 8px 12px; } .zm-draws .zm-rows img { width: 30px; height: 30px; } .zm-cols { --h: 100px; gap: 12px; } .zm-cols span { width: 52px; } .zm-cols b { font-size: 15px; }
        .zm-bar-box > span { height: 50px; font-size: 16px; } .zm-jumps { padding-top: 52px; } .zm-stop b { font-size: 15px; padding: 5px 7px; } .zm-jump { min-width: 22px; } .zm-jump em { font-size: 13px; padding: 1px 5px; } .zm-ratio { gap: 2px; } .zm-pair { padding: 8px; } .zm-times svg { width: 34px; } .zm-times em { font-size: 14px; }
        .zm-jumps.is-long .zm-stop:nth-of-type(4n + 3) { display: flex; }
    }
    @media (prefers-reduced-motion: reduce) { .zm-step > *, .zm-exercise > *, .zm-end { animation: none; } }
</style>
@endonce
