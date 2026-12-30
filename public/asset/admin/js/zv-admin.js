/* The frame of the Admin (resources/views/layouts/admin.blade.php): its menu, the small windows of the top and the search box
   (Daniel, 2026-12-30). Nothing opens because the cursor is on it: only when it is pressed (Daniel, 2026-10-28). */
/** The answer of a form sent without leaving the page: when it wasn't saved, why, instead of losing it in silence. */
window.zvSaved = (response) => response.ok ? response.json() : response.json().catch(() => ({})).then((answer) => {
    throw new Error(Object.values(answer.errors || {}).flat()[0] || 'It could not be saved. Try again.');
});

(function () {
    'use strict';
    const body = document.body, wide = window.matchMedia('(min-width: 1200px)');
    const toggle = document.getElementById('menuToggle'), menu = document.getElementById('adminMenu'), shade = document.getElementById('menuShade');
    if (!toggle || !menu) return;

    // ── The menu: open unless somebody folds it; on a narrow screen, closed until it is asked for ──
    const isOpen = () => wide.matches ? !body.classList.contains('zv-folded') : body.classList.contains('zv-menu-open');
    const tell = () => { toggle.setAttribute('aria-expanded', isOpen()); toggle.title = isOpen() ? 'Close the menu' : 'Open the menu'; };
    const show = (yes) => {
        if (wide.matches) {
            body.classList.toggle('zv-folded', !yes);
            try { yes ? localStorage.removeItem('zvMenu') : localStorage.setItem('zvMenu', 'folded'); } catch (e) { /* it isn't remembered */ }
        } else {
            body.classList.toggle('zv-menu-open', yes);
        }
        tell();
    };
    toggle.addEventListener('click', () => show(!isOpen()));
    shade?.addEventListener('click', () => show(false));
    wide.addEventListener('change', () => { body.classList.remove('zv-menu-open'); tell(); });
    tell();

    const groups = Array.from(menu.querySelectorAll('.zvm-group'));
    const openGroup = (group, yes) => {
        const button = group.querySelector('.zvm-head [aria-controls]');
        document.getElementById(button.getAttribute('aria-controls')).hidden = !yes;
        button.setAttribute('aria-expanded', yes);
        group.classList.toggle('is-open', yes);
    };
    groups.forEach((group) => group.querySelector('.zvm-head [aria-controls]').addEventListener('click', () => {
        const folded = wide.matches && body.classList.contains('zv-folded');
        const yes = folded || !group.classList.contains('is-open');
        if (folded) show(true); // from the icons: the whole menu, at that group
        groups.forEach((one) => openGroup(one, one === group && yes)); // one at a time, so the menu stays short
        if (yes) group.scrollIntoView({ block: 'nearest' });
    }));
    // a long level: the page one is on, in sight
    const current = menu.querySelector('.zvm-in:not([hidden]) [aria-current]');
    if (current && current.offsetTop + current.offsetHeight > menu.clientHeight) menu.scrollTop = current.offsetTop - menu.clientHeight / 2;

    // ── The small windows of the top: the school, what waits, the account ──
    const drops = Array.from(document.querySelectorAll('.zvt-drop'));
    const drop = (one, yes) => { const button = one.querySelector('[aria-controls]'); document.getElementById(button.getAttribute('aria-controls')).hidden = !yes; button.setAttribute('aria-expanded', yes); };
    const closeDrops = (but) => drops.forEach((one) => one !== but && drop(one, false));
    // many schools, at the top or in a page that asks which one: only those with what is written; Enter opens the first one left
    document.querySelectorAll('.zvt-filter').forEach((filter) => {
        const list = filter.parentElement.querySelector('.zvt-list, .zvd-schools');
        filter.addEventListener('input', () => {
            const words = plain(filter.value.trim());
            // by its name, not by how many classes it has
            list.querySelectorAll('button').forEach((one) => { one.hidden = !plain((one.querySelector('b') || one).textContent).includes(words); });
            list.querySelectorAll(':scope > div').forEach((of) => { of.hidden = !of.querySelector('button:not([hidden])'); });
        });
        filter.addEventListener('keydown', (e) => {
            if (e.key !== 'Enter') return;
            e.preventDefault();
            list.querySelector('button:not([hidden])')?.click();
        });
    });
    drops.forEach((one) => one.querySelector('[aria-controls]').addEventListener('click', (e) => { closeDrops(one); drop(one, e.currentTarget.getAttribute('aria-expanded') !== 'true'); }));

    // ── The search box: the pages and the questions of Help are looked for here; the students and the classes, by the server ──
    const input = document.getElementById('adminFind'), found = document.getElementById('adminFound'), box = input.closest('.zvt-find');
    // without accents, capitals or hyphens: «e-mail» is «email»
    const plain = (text) => String(text || '').normalize('NFD').replace(/[\u0300-\u036f-]/g, '').toLowerCase();
    const make = (tag, name, text) => { const el = document.createElement(tag); if (name) el.className = name; if (text) el.textContent = text; return el; };
    let index = null, people = [], asking = null, timer = 0, on = -1;

    const load = () => {
        index = index || fetch(input.dataset.index, { headers: { Accept: 'application/json' } }).then((reply) => reply.json())
            .then((rows) => rows.map((row) => Object.assign(row, { name: plain(row.n), words: plain(row.w), rest: plain((row.l || '') + ' ' + (row.g || '')) }))).catch(() => { index = null; return []; });
        return index;
    };
    // the beginning of a word of the text; a plural finds its singular too: «months», «taxes»
    const starts = (text, word) => [word, word.replace(/s$/, ''), word.replace(/es$/, '')].slice(0, word.length > 4 ? 3 : 1)
        .some((one) => text.startsWith(one) || text.includes(' ' + one) || text.includes('(' + one));
    // how well a page answers the words: 0, that it doesn't; the name of a level says which of its pages
    const score = (row, words) => {
        let total = row.name.startsWith(words.join(' ')) ? 6 : 0, level = null;
        for (const word of words) {
            const chosen = word.length > 2 && (row.v || []).find((one) => starts(plain(one[0]), word));
            const points = starts(row.name, word) ? 6 : row.name.includes(word) ? 4 : starts(row.words, word) ? 3 : starts(row.rest, word) ? 1 : 0;
            if (chosen) level = chosen;
            if (!points && !chosen) return null;
            total += points || 2;
        }
        return { row, total, url: level ? level[1] : row.u, level };
    };
    const hit = (name, small, url, blank) => {
        const link = make('a', 'zvt-hit');
        link.href = url; link.setAttribute('role', 'option'); link.id = 'found-' + found.querySelectorAll('.zvt-hit').length;
        if (blank) { link.target = '_blank'; link.rel = 'noopener'; }
        link.append(make('b', '', name)); if (small) link.append(make('small', '', small));
        found.append(link);
    };
    const draw = async () => {
        const text = input.value.trim(), words = plain(text).split(/[^\p{L}\p{N}]+/u).filter(Boolean);
        if (!words.length) return close();
        const rows = await load();
        if (input.value.trim() !== text) return; // they are still writing
        const best = rows.map((row) => score(row, words)).filter(Boolean).sort((a, b) => b.total - a.total);
        const pages = best.filter((one) => one.row.l).slice(0, 6), how = best.filter((one) => !one.row.l).slice(0, 4);
        found.replaceChildren(); on = -1;
        if (people.length) { found.append(make('p', 'zvt-kind', 'Students and classes')); people.forEach((one) => hit(one.n, one.s, one.u)); }
        if (pages.length) found.append(make('p', 'zvt-kind', 'Pages'));
        pages.forEach(({ row, url, level }) => {
            hit(row.n + (level ? ' · ' + level[0] : ''), row.l, url, row.b);
            if (row.v && !level) { // the same page of each level: which one?
                const levels = make('div', 'zvt-in');
                row.v.forEach(([name, address]) => { const link = make('a', '', name); link.href = address; levels.append(link); });
                found.append(levels);
            }
        });
        if (how.length) { found.append(make('p', 'zvt-kind', 'How do I…?')); how.forEach(({ row }) => hit(row.n, '', row.u)); }
        if (!found.children.length) found.append(make('p', 'zvt-none', 'Nothing with these words. Try another one, or open Help to see every page.'));
        found.hidden = false; input.setAttribute('aria-expanded', 'true');
    };
    const ask = () => {
        clearTimeout(timer); asking?.abort();
        const text = input.value.trim();
        if (text.length < 2) { people = []; return; }
        timer = setTimeout(() => {
            asking = new AbortController();
            fetch(input.dataset.people + '?q=' + encodeURIComponent(text), { headers: { Accept: 'application/json' }, signal: asking.signal })
                .then((reply) => reply.ok ? reply.json() : []).then((rows) => { people = rows; if (document.activeElement === input) draw(); }).catch(() => {});
        }, 220);
    };
    const close = () => { found.hidden = true; input.setAttribute('aria-expanded', 'false'); input.removeAttribute('aria-activedescendant'); on = -1; };
    const move = (step) => {
        const hits = found.querySelectorAll('.zvt-hit');
        if (!hits.length) return;
        hits[on]?.classList.remove('is-on');
        on = (on + step + hits.length) % hits.length;
        hits[on].classList.add('is-on'); hits[on].scrollIntoView({ block: 'nearest' }); input.setAttribute('aria-activedescendant', hits[on].id);
    };
    input.addEventListener('focus', () => { closeDrops(); load(); if (input.value.trim()) draw(); });
    input.addEventListener('input', () => { people = []; draw(); ask(); });
    input.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowDown' || e.key === 'ArrowUp') { e.preventDefault(); move(e.key === 'ArrowDown' ? 1 : -1); }
        if (e.key === 'Enter' && !found.hidden) { e.preventDefault(); (found.querySelectorAll('.zvt-hit')[Math.max(on, 0)])?.click(); }
        if (e.key === 'Escape') { close(); box.classList.remove('is-open'); input.blur(); }
    });
    // on a phone the box is only its magnifying glass until it is pressed
    box.addEventListener('click', () => { if (!box.classList.contains('is-open')) { box.classList.add('is-open'); input.focus(); } });

    document.addEventListener('click', (e) => {
        if (!e.target.closest('.zvt-drop')) closeDrops();
        if (!e.target.closest('.zvt-find')) { close(); box.classList.remove('is-open'); }
    });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') { closeDrops(); if (!wide.matches) show(false); } });

    // a row that opens, named in the address: a question of Help from the search box, the activity that has just been given…
    const openRow = () => {
        const row = location.hash.length > 1 && document.getElementById(decodeURIComponent(location.hash.slice(1)));
        const folded = row && row.closest('details[id]'); // the row itself, or the one with what is named
        if (folded) { folded.open = true; row.scrollIntoView({ block: 'start' }); }
    };
    window.addEventListener('hashchange', openRow); openRow();

    // what the classes had and is over comes last in its list; when it is much, a button shows it
    document.querySelectorAll('table').forEach((table) => {
        const over = table.querySelectorAll('tbody tr.zv-over');
        if (over.length < 6) return;
        const button = make('button', 'btn btn-sm btn-outline-secondary my-2 ms-2', 'Show the ' + over.length + ' that are over');
        button.type = 'button';
        over.forEach((row) => { row.hidden = true; });
        button.addEventListener('click', () => { over.forEach((row) => { row.hidden = false; }); button.remove(); });
        (table.closest('.table-responsive') || table).after(button);
    });

    // ── What a class has already, month by month, with what the Automation will give it (Daniel, 2026-12-30): under each form that
    //    gives something, for the class or the grade chosen in it and in the month of its last day, the one it counts in (admin/partials/class-months) ──
    const openMonth = (part, month) => {
        const picks = Array.from(part.querySelectorAll('[data-month]'));
        if (!picks.length) return;
        const last = picks[picks.length - 1], on = picks.find((pick) => pick.dataset.month === month) || (month > last.dataset.month ? last : picks[0]);
        picks.forEach((pick) => pick.setAttribute('aria-pressed', pick === on));
        part.querySelectorAll('[data-month-of]').forEach((one) => { one.hidden = one.dataset.monthOf !== on.dataset.month; });
    };
    document.addEventListener('click', (e) => {
        const pick = e.target.closest('.zv-months [data-month]');
        if (pick) openMonth(pick.closest('.zv-months'), pick.dataset.month);
        // on the page of a level: one of its classes, and pressed again all of them
        const one = e.target.closest('[data-months-of]'), box = one && document.getElementById('levelHas');
        if (box) {
            const all = Array.from(document.querySelectorAll('[data-months-of]')), only = one.getAttribute('aria-pressed') !== 'true';
            all.forEach((button) => button.setAttribute('aria-pressed', only && button === one));
            window.zvClassMonths(box, 'class=' + (only ? [one] : all).map((button) => button.dataset.monthsOf).join(','), box.querySelector('[data-month][aria-pressed="true"]')?.dataset.month || '')
                .then(() => box.scrollIntoView({ block: 'nearest', behavior: 'smooth' }));
        }
    });
    // in the lists to choose from, the months in which the Automation gives each thing, so that nothing is given twice by mistake
    const sayAutomatic = (where, given) => where.querySelectorAll('[data-gives]').forEach((one) => {
        const text = given[one.dataset.gives] ? 'Automation: ' + given[one.dataset.gives].join(', ') : '';
        if (one.tagName === 'OPTION') {
            one.dataset.plain = one.dataset.plain || one.textContent.trim();
            one.textContent = one.dataset.plain + (text ? ' (' + text + ')' : '');
        } else {
            one.querySelector('.zv-gives')?.remove();
            if (text) one.append(make('i', 'zv-tag zv-tag--amber zv-gives', text));
        }
    });
    /** Fills one of these boxes; the answer says what the Automation gives in each month, or null when another class was chosen meanwhile. */
    window.zvClassMonths = (box, query, month) => {
        box.dataset.asked = query;
        if (!query) { box.hidden = true; box.replaceChildren(); return Promise.resolve({}); }
        return fetch(box.dataset.classMonths + '?' + query + '&month=' + month, { headers: { Accept: 'text/html' } }).then((reply) => reply.ok ? reply.text() : '').catch(() => '').then((html) => {
            if (box.dataset.asked !== query) return null;
            box.innerHTML = html; box.hidden = !html.trim();
            return JSON.parse(box.querySelector('[data-automatic]')?.dataset.automatic || '{}');
        });
    };
    document.querySelectorAll('form [data-class-months]').forEach((box) => {
        const form = box.closest('form'), last = form.querySelector('[name="end_date"], [name="last"]');
        const month = () => (last?.value || '').slice(0, 7);
        const chosen = (name) => form.querySelector('[name="' + name + '"]')?.value || '';
        const asked = () => {
            const ticked = Array.from(form.querySelectorAll('[name="classes[]"]:checked'), (one) => one.value);
            const one = ticked.join(',') || chosen('classId') || chosen('cid');
            if (/^[\d,]+$/.test(one)) return 'class=' + one;
            return /^\d+$/.test(chosen('grade_id')) ? 'grade=' + chosen('grade_id') : ([one, chosen('grade_id')].includes('school') ? 'every=1' : '');
        };
        const look = () => {
            const query = asked();
            if (query !== (box.dataset.asked || '')) window.zvClassMonths(box, query, month()).then((given) => given && sayAutomatic(form.closest('[data-gives-in]') || form, given));
        };
        form.addEventListener('change', (e) => { e.target.type === 'date' ? openMonth(box, month()) : look(); });
        look();
    });

    // the class chosen before coming here (?class=6, from «+ Add activity» in the Calendar): already chosen in the forms that
    // give something, while nobody has chosen another one
    const from = new URLSearchParams(location.search).get('class');
    if (/^\d+$/.test(from || '')) {
        document.querySelectorAll('select[name="cid"]').forEach((select) => {
            if (select.value || !Array.from(select.options).some((option) => option.value === from)) return;
            select.value = from;
            select.dispatchEvent(new Event('change', { bubbles: true }));
        });
        const boxes = Array.from(document.querySelectorAll('input[type="checkbox"][name="classes[]"]'));
        if (!boxes.some((box) => box.checked)) boxes.find((box) => box.value === from)?.click();
    }
})();
