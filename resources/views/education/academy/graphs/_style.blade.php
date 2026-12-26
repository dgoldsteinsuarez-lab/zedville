{{-- The look of the Academy's economics graphs: the drawings (App\Support\Graphs\Plot), the topic's graphs and the
     questions. A drawing's own measures are those of its 460 × 356 box. --}}
@once
<style>
    .zp { display: block; width: 100%; height: auto; }
    .zp text { font-family: "Manrope", "Open Sans", sans-serif; fill: #0F2A22; paint-order: stroke; stroke: #fff; stroke-width: 4px; stroke-linejoin: round; }
    .zp-c { font-size: 17px; font-weight: 800; } .zp-a { font-size: 15px; font-weight: 700; } .zp .zp-t { font-size: 15px; font-weight: 700; fill: #33443E; } .zp-s { font-size: 12px; }
    .zp .zp-b { font-size: 14px; font-weight: 700; stroke: none; } .zp-f { font-size: 13px; font-weight: 700; } .zp-q { font-size: 24px; font-weight: 800; } .zp .zp-w { font-size: 16px; font-weight: 800; fill: #fff; stroke: none; }
    /* in a list, only the lines and the names of the curves, bigger */
    .zp.is-small { overflow: visible; } .zp.is-small .zp-t, .zp.is-small .zp-a, .zp.is-small .zp-b, .zp.is-small .zp-f, .zp.is-small .zp-w { display: none; } .zp.is-small .zp-c { font-size: 30px; stroke-width: 6px; } .zp.is-small .zp-s { font-size: 22px; }

    .zq [hidden] { display: none !important; } .st.zq .st-part { padding-bottom: 6px; } .zq .st-h, .zq .st-choice, .zq-one > span, .zq-two span { hyphens: auto; overflow-wrap: anywhere; }
    .zq-graph { display: block; width: 100%; margin: 0; padding: 12px 14px 8px; border: 2px solid #DCE8E4; border-radius: 24px; background: #fff; box-shadow: 0 18px 34px -28px rgba(15, 42, 34, .6); }

    /* the topic's graphs, to look at them first */
    .zq-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 8px 24px; margin-bottom: 10px; } .zq-head .st-btn { padding: 10px 22px; } .st .zq-head .st-p { margin: 0; max-width: none; }
    .zq-all { display: grid; grid-template-columns: repeat(var(--n), minmax(0, 1fr)); gap: 12px; max-width: calc(var(--n) * 218px); margin: 0 auto; } .zq-all.is-few { max-width: calc(var(--n) * 330px); }
    .zq-one { display: flex; flex-direction: column; gap: 4px; min-width: 0; padding: 8px 8px 9px; border: 2px solid #DCE8E4; border-radius: 18px; background: #fff; text-align: left; font: 700 14px/1.25 "Manrope", "Open Sans", sans-serif; color: #0F2A22; cursor: zoom-in; transition: transform .15s, border-color .15s; } .zq-one:hover, .zq-one:focus-visible { transform: translateY(-3px); border-color: #00A47D; }
    .zq-one > span { padding: 0 4px; line-height: 1.2; } .zq-all.is-few .zq-one { padding: 12px 12px 14px; font-size: 16px; }
    .zq-big { margin: auto; width: min(900px, calc(100vw - 32px)); max-height: calc(100svh - 32px); padding: 26px 28px; border: 0; border-radius: 28px; background: #fff; box-shadow: 0 30px 80px -20px rgba(0, 0, 0, .5); overflow-y: auto; } .zq-big::backdrop { background: rgba(15, 42, 34, .55); }
    .zq-big-in { display: grid; grid-template-columns: minmax(0, 1.25fr) minmax(0, 1fr); gap: 28px; align-items: center; } .zq-big .st-h { font-size: clamp(21px, 2vw, 27px); } .zq-big .zg-buttons { margin-top: 22px; } .zq-big .st-btn { padding: 11px 18px; }

    /* a question: the graph and its options, or the two graphs to choose from */
    .zq-ask { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: clamp(20px, 3.4vw, 46px); align-items: center; animation: zq-in .4s ease both; } @keyframes zq-in { from { opacity: 0; transform: translateY(12px); } }
    .st .zq-ask .st-h { margin-bottom: 14px; font-size: clamp(21px, 2vw, 28px); line-height: 1.25; } .st .zq-ask .st-h.is-long { font-size: clamp(18px, 1.6vw, 22px); } .zq-ask .st-choice { width: 100%; font-size: 17px; line-height: 1.25; } .zq-ask .st-choice sub, .st-h sub, .zq-how sub { font-size: .7em; }
    .zq-verdict, .zq-ask > * { scroll-margin: 74px 0 18px; }
    .zq-look { max-width: 500px; width: 100%; justify-self: center; }
    .zq-verdict { min-height: 114px; padding-top: 14px; } .zq-marked { display: flex; flex-wrap: wrap; align-items: center; gap: 6px 22px; } .st .zq-mark { margin: 0; font: 800 20px/1.3 "Manrope", "Open Sans", sans-serif; color: #9A3412; } .st .zq-mark.is-right { color: #016950; }
    .st .zq-why { margin: 8px 0 0; font-size: 16px; line-height: 1.45; color: #33443E; } .zq-how { margin: 8px 0 0; font: 800 19px/1.35 "Manrope", "Open Sans", sans-serif; color: #0F2A22; }
    .zq-ask.is-pair { display: block; text-align: center; } .st .zq-ask.is-pair .st-h { max-width: none; margin: 0 auto 12px; font-size: clamp(20px, 1.8vw, 25px); } .zq-ask.is-pair .st-kicker { margin-bottom: 8px; }
    .zq-two { display: grid; grid-template-columns: repeat(2, minmax(0, 356px)); justify-content: center; gap: 26px; } .st-h.is-long + .zq-two { grid-template-columns: repeat(2, minmax(0, 334px)); }
    .zq-two .zq-graph { cursor: pointer; padding: 10px 12px 6px; font: 700 16px/1.25 "Manrope", "Open Sans", sans-serif; color: #0F2A22; transition: transform .15s, border-color .15s; } .zq-two .zq-graph:hover:not(:disabled), .zq-two .zq-graph:focus-visible { transform: translateY(-3px); border-color: #00A47D; }
    .zq-two .zq-graph span { display: grid; place-content: center; min-height: 2.5em; } .zq-two .is-right { border-color: #00A47D; background: #EAF9F3; } .zq-two .is-picked:not(.is-right) { border-color: #F2B8A2; background: #FFF6F2; } .zq-two .is-right .zp text { stroke: #EAF9F3; } .zq-two .is-picked:not(.is-right) .zp text { stroke: #FFF6F2; } .zq-two .zp .zp-b { stroke: none; }
    .zq-ask.is-pair .zq-verdict { display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 6px 18px; min-height: 64px; padding-top: 10px; text-align: left; } .zq-ask.is-pair .zq-marked { display: contents; } .zq-ask.is-pair .st-btn { order: 3; } .st .zq-ask.is-pair .zq-why { order: 2; flex: 0 1 auto; max-width: 66ch; margin: 0; }
    [data-stage="do"] { position: relative; } .zq-under { position: absolute; left: 0; top: 100%; width: calc(50% - 16px); margin: 6px 0 0; text-align: center; } [data-stage="do"]:has(.is-pair) .zq-under { left: auto; right: 0; top: 0; width: auto; margin: 0; } .zq-link { padding: 4px 10px; border: 0; background: none; font: 700 14px/1.4 "Manrope", "Open Sans", sans-serif; color: #016950; text-decoration: underline; text-underline-offset: 3px; cursor: pointer; }
    .zq-end { display: flex; flex-direction: column; align-items: center; text-align: center; animation: zq-in .4s ease both; } .zq-end img { width: 110px; height: 110px; } .zq-end .zg-buttons { justify-content: center; }

    @media (max-width: 900px) {
        .zp-c { font-size: 18px; } .zp.is-small .zp-c { font-size: 34px; } .zp.is-small .zp-s { font-size: 25px; } .zp-a, .zp .zp-t { font-size: 17px; } .zp-s { font-size: 14px; } .zp .zp-b, .zp-f { font-size: 15px; }
        .zq-all, .zq-all.is-few { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; } .zq-big { padding: 18px 16px; } .zq-big-in { grid-template-columns: 1fr; gap: 12px; }
        .zq-under, [data-stage="do"]:has(.is-pair) .zq-under { position: static; width: auto; margin-top: 8px; } .zq-ask { grid-template-columns: 1fr; gap: 12px; } .zq-graph { padding: 8px 4px 4px; border-radius: 18px; } .zq-two { grid-template-columns: 1fr; gap: 12px; } .zq-two .zq-graph { padding: 8px 6px; } .zq-look { max-width: 440px; }
        .zq-ask.is-marked .st-choice:disabled:not(.is-right):not(.is-picked) { display: none; }
    }
    @media (prefers-reduced-motion: reduce) { .zq-ask, .zq-end { animation: none; } }
</style>
@endonce
