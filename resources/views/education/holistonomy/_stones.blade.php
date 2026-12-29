{{-- Months of freedom as stones on the water, one for each month: a ring until it is saved, with its coin when it is, and a
     flag on the goal. A stone is <i class="is-on" style="--full: 100%">, with the part of it that is there in --full, and maybe
     a <b> in it, the flag. In a .zf-lake: rows of twelve, .is-flag leaves room for a flag and .is-few makes them big. Used by
     the activity «Financial freedom» (App\Support\Freedom) and by the bank, that goes on showing the student's own. --}}
@once
<style>
    .zf-lake { display: grid; grid-template-columns: repeat(12, minmax(0, 1fr)); gap: 12px 5px; padding: 13px 14px 15px; border-radius: 22px; background: linear-gradient(175deg, #A9DCFA, #5CBAF3 75%); } .zf-lake i { position: relative; display: block; aspect-ratio: 1.55; border: 2px solid rgba(255, 255, 255, .95); border-radius: 50%; }
    .zf-lake i::before { content: ""; position: absolute; inset: -2px -2px -4px; border-radius: 50%; background: linear-gradient(#1DBB94 48%, #0A6E54 76%); clip-path: inset(0 calc(100% - var(--full)) 0 0); transition: clip-path .5s; } .zf-lake i::after { content: ""; position: absolute; left: 20%; right: 20%; top: 6%; height: 48%; border-radius: 50%; background: #FFC54D; box-shadow: 0 2px 0 #C9820F; opacity: 0; transform: translateY(-9px); transition: .35s .15s; } .zf-lake .is-on::after { opacity: 1; transform: none; }
    .zf-lake i b { position: absolute; z-index: 1; left: 46%; bottom: 48%; display: flex; justify-content: center; width: 40px; height: 42px; padding: 4px 0 0 5px; background: linear-gradient(90deg, #F7FAF9 4px, #D8322A 0); clip-path: polygon(0 0, 100% 3px, 100% 24px, 4px 27px, 4px 100%, 0 100%); font: 800 14px/1.3 "Manrope", "Open Sans", sans-serif; font-style: normal; color: #fff; } .zf-lake.is-flag { padding: 34px 38px 15px 14px; } .zf-lake.is-few { grid-template-columns: repeat(auto-fit, minmax(48px, 1fr)); justify-items: center; padding: 34px 14px 16px; } .is-few i { width: 100%; max-width: 92px; }
    @media (prefers-reduced-motion: reduce) { .zf-lake i::before, .zf-lake i::after { transition: none; } }
</style>
@endonce
