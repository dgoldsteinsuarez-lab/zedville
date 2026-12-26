{{-- The calendar's look, option A (2026-11-04): a month, a week and a day that fit on the
     screen. Shared by the student calendar and the Admin one (2026-11-10). --}}
<style>
.zvcal {
    --zc-ink: #0F2A22; --zc-muted: #4A5D56; --zc-line: #D2DDDB; --zc-line-soft: #EEF3F1; --zc-head: #F2F7F5;
    --zc-req: #016950; --zc-opt: #00A47D; --zc-done-bg: #E2E8E6; --zc-done-ink: #3F524B;
    --zc-free: #E3F1FB; --zc-free-ink: #12395C;
    --zc-today: #C2410C; --zc-today-ink: #9A3412; --zc-today-bg: #FFF4E8;
    display: flex; flex-direction: column; gap: 12px; min-height: 520px;
    color: var(--zc-ink); font-family: Manrope, system-ui, sans-serif;
}
.zvcal button { font-family: inherit; }
.zvcal button:focus-visible, .zvcal a:focus-visible { outline: 3px solid rgba(0, 164, 125, .45); outline-offset: 2px; }
.zvcal-bar { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; flex: none; }
.zvcal-nav { display: flex; align-items: center; gap: 8px; }
.zvcal-btn { height: 44px; min-width: 44px; padding: 0 16px; border-radius: 10px; border: 1px solid var(--zc-line); background: #fff; color: var(--zc-req); font-weight: 700; font-size: 14px; display: inline-grid; place-items: center; cursor: pointer; }
.zvcal-btn.is-icon { width: 44px; padding: 0; color: var(--zc-ink); }
.zvcal-btn:hover { background: var(--zc-head); }
.zvcal-heading { margin: 0; font-size: 22px; font-weight: 800; }
.zvcal-views { display: flex; border: 1px solid var(--zc-line); border-radius: 10px; overflow: hidden; }
.zvcal-views button { height: 44px; padding: 0 18px; border: 0; background: #fff; color: var(--zc-req); font-weight: 700; font-size: 14px; cursor: pointer; }
.zvcal-views button + button { border-left: 1px solid var(--zc-line); }
.zvcal-views button[aria-pressed="true"] { background: var(--zc-req); color: #fff; }
.zvcal-legend { display: flex; align-items: center; gap: 18px; flex-wrap: wrap; flex: none; font-size: 12px; font-weight: 600; color: var(--zc-muted); }
.zvcal-legend > span { display: inline-flex; align-items: center; gap: 6px; }
.zvcal-key { width: 12px; height: 12px; border-radius: 3px; box-sizing: border-box; display: inline-block; }
.zvcal-key.is-req { background: var(--zc-req); }
.zvcal-key.is-opt { border: 2px solid var(--zc-opt); }
.zvcal-key.is-done { background: var(--zc-done-bg); }
.zvcal-key.is-free { background: var(--zc-free); border: 1px solid #A9CFEA; }
.zvcal-key.is-today { border-radius: 99px; background: var(--zc-today); }
.zvcal-legend .zvcal-hint { margin-left: auto; }
.zvcal-frame { flex: 1; min-height: 0; display: flex; flex-direction: column; border: 1px solid var(--zc-line); border-radius: 12px; overflow: hidden; }

/* month */
.zvcal-names { height: 28px; flex: none; display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); background: var(--zc-head); font-size: 12px; font-weight: 700; color: var(--zc-muted); text-transform: uppercase; letter-spacing: .06em; }
.zvcal-names div { display: grid; place-items: center; }
.zvcal-row { flex: 1; min-height: 0; display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); border-top: 1px solid #E2E8E6; }
.zvcal-cell { min-width: 0; min-height: 0; box-sizing: border-box; padding: 6px 7px; border-left: 1px solid var(--zc-line-soft); display: flex; flex-direction: column; gap: 3px; overflow: hidden; }
.zvcal-cell:first-child { border-left: 0; }
.zvcal-top { flex: none; height: 24px; display: flex; align-items: center; gap: 4px; min-width: 0; }
.zvcal-num { margin-left: auto; flex: none; display: flex; justify-content: flex-end; align-items: center; gap: 6px; border: 0; background: none; padding: 0; cursor: pointer; color: var(--zc-ink); min-width: 0; max-width: 100%; }
.zvcal-n { height: 24px; min-width: 24px; display: grid; place-items: center; font-size: 13px; font-weight: 600; border-radius: 99px; }
.zvcal-cell.is-out .zvcal-n { color: #9AA9A3; }
.zvcal-cell.is-today .zvcal-n { background: var(--zc-today); color: #fff; font-weight: 800; }
.zvcal-todo { font-size: 12px; font-weight: 700; color: var(--zc-today-ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.zvcal .zvcal-pill { flex: none; height: 20px; box-sizing: border-box; display: flex; align-items: center; gap: 4px; padding: 0 6px; border-radius: 6px; font-size: 12px; line-height: 20px; font-weight: 600; white-space: nowrap; overflow: hidden; text-decoration: none; }
.zvcal-pill span { overflow: hidden; text-overflow: ellipsis; }
.zvcal-pill svg { flex: none; }
.zvcal .is-req.zvcal-pill, .zvcal .is-req.zvcal-pill:hover, .zvcal .is-req.zvcal-wbar, .zvcal .is-req.zvcal-wbar:hover { background: var(--zc-req); color: #fff; }
.zvcal .is-opt.zvcal-pill, .zvcal .is-opt.zvcal-pill:hover, .zvcal .is-opt.zvcal-wbar, .zvcal .is-opt.zvcal-wbar:hover { background: #fff; color: var(--zc-req); box-shadow: inset 0 0 0 1.5px var(--zc-opt); }
.zvcal .is-done.zvcal-pill, .zvcal .is-done.zvcal-pill:hover, .zvcal .is-done.zvcal-wbar, .zvcal .is-done.zvcal-wbar:hover { background: var(--zc-done-bg); color: var(--zc-done-ink); }
.zvcal-pill:hover, .zvcal-wbar:hover { filter: brightness(.94); }
.zvcal-more { flex: 0 1 auto; min-width: 0; border: 0; background: none; padding: 0 2px; font-size: 12px; font-weight: 700; color: var(--zc-req); cursor: pointer; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

/* the school's holidays: their days in blue, with the name in the first one of each week */
.zvcal-cell.is-free, .zvcal-notecol.is-free, .zvcal-wday.is-free { background: var(--zc-free); }
.zvcal-freename { flex: 0 1 auto; min-width: 0; font-size: 12px; font-weight: 700; line-height: 1.3; color: var(--zc-free-ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.zvcal-freeday { flex: none; margin: 0; padding: 12px 16px; border-radius: 12px; background: var(--zc-free); color: var(--zc-free-ink); font-size: 14px; font-weight: 700; line-height: 1.4; }

/* week */
.zvcal-weekhead { height: 54px; flex: none; display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); background: var(--zc-head); border-bottom: 1px solid #E2E8E6; }
.zvcal-wday { border: 0; background: none; padding: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 2px; cursor: pointer; color: var(--zc-ink); }
.zvcal-wday.is-today { background: var(--zc-today-bg); }
.zvcal-wname { font-size: 12px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: var(--zc-muted); }
.zvcal-wday.is-today .zvcal-wname { color: var(--zc-today-ink); }
.zvcal-wnum { height: 26px; min-width: 26px; display: grid; place-items: center; font-size: 14px; font-weight: 700; border-radius: 99px; }
.zvcal-wday.is-today .zvcal-wnum { background: var(--zc-today); color: #fff; font-weight: 800; }
.zvcal-bars { flex: none; max-height: 60%; overflow-y: auto; padding: 10px 0; display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); row-gap: 6px; border-bottom: 1px solid #E2E8E6; }
.zvcal-barcell { padding: 0 6px; min-width: 0; }
.zvcal .zvcal-wbar { height: 26px; box-sizing: border-box; padding: 0 10px; border-radius: 6px; display: flex; align-items: center; gap: 6px; font-size: 12.5px; font-weight: 600; white-space: nowrap; overflow: hidden; text-decoration: none; }
.zvcal-wbar svg { flex: none; }
.zvcal-wbar-title { overflow: hidden; text-overflow: ellipsis; }
.zvcal-wbar-tail { margin-left: auto; flex: none; font-weight: 700; opacity: .9; }
.zvcal-notes { flex: 1; min-height: 0; display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); }
.zvcal-notecol { min-width: 0; box-sizing: border-box; padding: 10px 8px; border-left: 1px solid var(--zc-line-soft); display: flex; flex-direction: column; gap: 6px; font-size: 12px; overflow: hidden; }
.zvcal-notecol:first-child { border-left: 0; }
.zvcal-note { padding: 6px 8px; border-radius: 8px; background: var(--zc-head); color: #33443E; line-height: 1.35; overflow-wrap: anywhere; }
.zvcal-notedate { display: none; font-size: 12px; font-weight: 800; }
.zvcal-note strong { color: var(--zc-ink); }

/* day */
.zvcal-dayview { flex: 1; min-height: 0; display: grid; grid-template-columns: minmax(0, 1fr) 300px; gap: 20px; }
.zvcal-daymain, .zvcal-dayside { min-height: 0; display: flex; flex-direction: column; gap: 10px; overflow-y: auto; }
.zvcal-sub { margin: 0; font-size: 15px; font-weight: 800; }
.zvcal-sub span { font-weight: 600; color: var(--zc-muted); }
.zvcal-card { flex: none; padding: 14px 16px; border: 1px solid var(--zc-line); border-radius: 12px; display: grid; grid-template-columns: minmax(0, 1fr) auto; align-items: center; column-gap: 16px; row-gap: 8px; }
.zvcal-card-top { display: flex; align-items: center; gap: 10px; min-width: 0; }
.zvcal-card-title { font-size: 15px; font-weight: 700; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.zvcal-chip { flex: none; padding: 2px 8px; border-radius: 99px; font-size: 12px; font-weight: 700; }
.zvcal-chip.is-req { background: var(--zc-req); color: #fff; }
.zvcal-chip.is-opt { box-shadow: inset 0 0 0 1.5px var(--zc-opt); color: var(--zc-req); }
.zvcal .zvcal-open { grid-row: span 2; height: 44px; padding: 0 18px; border-radius: 10px; background: var(--zc-opt); color: #fff; font-weight: 700; font-size: 14px; display: inline-grid; place-items: center; text-decoration: none; }
.zvcal .zvcal-open:hover { background: var(--zc-req); color: #fff; }
.zvcal-card-time { display: flex; align-items: center; gap: 12px; font-size: 12.5px; color: #33443E; min-width: 0; }
.zvcal-track { flex: 1; min-width: 40px; height: 8px; border-radius: 99px; background: var(--zc-done-bg); overflow: hidden; }
.zvcal-track div { height: 100%; border-radius: 99px; background: #F59E0B; }
.zvcal-card-time strong { flex: none; }
.zvcal-card-time .zvcal-last { flex: none; color: var(--zc-muted); }
.zvcal-doneline { flex: none; display: flex; align-items: center; gap: 10px; padding: 8px 12px; border-radius: 10px; background: var(--zc-head); font-size: 13px; color: var(--zc-done-ink); }
.zvcal-doneline svg { flex: none; color: var(--zc-opt); }
.zvcal-doneline .zvcal-done-title { font-weight: 600; }
.zvcal-doneline .zvcal-done-when { margin-left: auto; flex: none; }
.zvcal-soon { flex: none; padding: 12px 14px; border: 1px dashed #B9C7C2; border-radius: 12px; font-size: 13px; line-height: 1.4; }
.zvcal-soon-title { font-weight: 700; }
.zvcal-soon-when { color: var(--zc-muted); }
.zvcal-fine { margin-top: auto; flex: none; padding: 12px 14px; border-radius: 12px; background: var(--zc-today-bg); color: #7C2D12; font-size: 12.5px; line-height: 1.45; }
.zvcal-empty { margin: 0; padding: 4px 2px; color: var(--zc-muted); font-size: 13px; }
.zvcal-bars .zvcal-empty { grid-column: 1 / -1; padding: 0 12px; }

@media (max-width: 760px) {
    .zvcal-heading { order: -1; width: 100%; font-size: 19px; }
    .zvcal-legend .zvcal-hint, .zvcal-todo, .zvcal-wbar-tail, .zvcal-freename { display: none; }
    /* a phone: each day's activities as dots in rows, and the week's notes as one list */
    .zvcal-cell { flex-direction: row; flex-wrap: wrap; align-content: flex-start; }
    .zvcal-top { flex-basis: 100%; }
    .zvcal-more { display: none; }
    .zvcal .zvcal-pill { width: 10px; height: 10px; padding: 0; border-radius: 99px; }
    .zvcal-pill span, .zvcal-pill svg { display: none; }
    .zvcal-notes { grid-template-columns: minmax(0, 1fr); overflow-y: auto; }
    .zvcal-notecol { border-left: 0; padding: 6px 10px; }
    .zvcal-notecol.is-empty { display: none; }
    .zvcal-notedate { display: block; }
    .zvcal-dayview { grid-template-columns: minmax(0, 1fr); }
}
</style>
