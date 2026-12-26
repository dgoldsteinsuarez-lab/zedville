{{-- A student has forgotten the password and waits with a number on the screen: whoever teaches them lets them in with
     one click, from the page they are on (Daniel, 2026-12-26: "quiero que la escuela haga el mínimo trabajo posible").
     In both layouts, for the staff only; it looks for new ones every fifteen seconds (Admin\PasswordHelpController). --}}
@if (auth()->check() && auth()->user()->isAdminOrTutor())
<div id="zvHelp" class="zvh" role="status" aria-live="polite" lang="en"></div>
<style>
    .zvh { position: fixed; z-index: 2000; right: 20px; bottom: 20px; width: min(380px, calc(100vw - 40px)); display: grid; gap: 10px; font-family: "Manrope", Inter, sans-serif; }
    .zvh-one { padding: 16px 18px; border-radius: 18px; background: #fff; color: #0F2A22; border: 1px solid #CFE3DB; box-shadow: 0 18px 44px rgba(15, 42, 34, .24); animation: zvhin .35s ease-out; }
    @keyframes zvhin { from { opacity: 0; transform: translateY(16px); } }
    .zvh-top { display: grid; grid-template-columns: 1fr auto; gap: 14px; align-items: center; }
    .zvh-one b { display: block; font-size: 17px; line-height: 1.3; font-weight: 800; overflow-wrap: anywhere; }
    .zvh-one p { margin: 4px 0 0; font-size: 14px; line-height: 1.45; color: #44564F; }
    .zvh-number { padding: 4px 14px 5px; border-radius: 14px; background: #0F2A22; color: #FFD45E; font-size: 34px; line-height: 1.15; font-weight: 800; letter-spacing: .05em; }
    .zvh-do { display: flex; gap: 8px; margin-top: 12px; }
    .zvh-do button { flex: 1; min-height: 42px; padding: 6px 12px; border-radius: 12px; border: 1.5px solid #B9C9C3; background: #fff; color: #33443E; font: inherit; font-size: 15px; font-weight: 700; cursor: pointer; }
    .zvh-do button.is-yes { flex: 1.5; border-color: #00805F; background: #00805F; color: #fff; }
    .zvh-do button:hover { filter: brightness(.96); } .zvh-do button:focus-visible { outline: 3px solid #7CCDB4; outline-offset: 2px; } .zvh-do button:disabled { opacity: .55; cursor: default; }
    @media (prefers-reduced-motion: reduce) { .zvh-one { animation: none; } }
    @media print { .zvh { display: none; } }
</style>
<script>
    (function () {
        const box = document.getElementById('zvHelp');
        const make = (tag, text, name) => { const el = document.createElement(tag); if (text) el.textContent = text; if (name) el.className = name; return el; };
        const answered = {}; // the ones already answered here, until the list no longer has them

        const answer = function (one, card, yes) {
            card.querySelectorAll('button').forEach(button => button.disabled = true);
            fetch(one.url, {
                method: 'POST', body: JSON.stringify({ yes: yes }),
                headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': @js(csrf_token()) },
            }).then(reply => reply.json()).then(function (reply) {
                answered[one.id] = true;
                card.replaceChildren(make('b', reply.text));
                setTimeout(() => { card.remove(); look(); }, 5000);
            }).catch(() => card.querySelectorAll('button').forEach(button => button.disabled = false));
        };

        const draw = function (list) {
            box.querySelectorAll('[data-id]').forEach(card => { if (!list.some(one => String(one.id) === card.dataset.id) && !answered[card.dataset.id]) card.remove(); });
            list.forEach(function (one) {
                if (answered[one.id] || box.querySelector('[data-id="' + one.id + '"]')) return;
                const card = make('div', '', 'zvh-one'), top = make('div', '', 'zvh-top'), words = make('div'), buttons = make('div', '', 'zvh-do');
                card.dataset.id = one.id;
                words.append(make('b', one.name), make('p', (one.class ? one.class + ' · ' : '') + 'Forgot the password. Is this number on their screen?'));
                top.append(words, make('span', one.number, 'zvh-number'));
                const yes = make('button', 'Yes, let them in', 'is-yes'), no = make('button', 'No');
                [yes, no].forEach(button => { button.type = 'button'; button.addEventListener('click', () => answer(one, card, button === yes)); });
                buttons.append(yes, no);
                card.append(top, buttons);
                box.append(card);
            });
        };

        const look = function () {
            if (document.visibilityState !== 'visible') return;
            fetch(@js(route('admin.password-help')), { headers: { Accept: 'application/json' } }).then(reply => reply.ok ? reply.json() : null).then(list => Array.isArray(list) && draw(list)).catch(() => {});
        };

        draw(@js(\App\Http\Controllers\Admin\PasswordHelpController::list(auth()->user())));
        setInterval(look, 15000);
        document.addEventListener('visibilitychange', look);
    })();
</script>
@endif
