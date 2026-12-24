/*
 * Zedville's 3D icons. Every emoji on a page is shown as a picture from
 * public/images/icons (Microsoft's Fluent Emoji 3D, the money ones with the
 * Ƶ), so they look the same, and good, on every computer - Windows 10 draws
 * flat emojis of its own (Daniel, 2026-12-23: "make visuals looks better").
 *
 * - The texts keep their emojis: nothing changes in the language files or the
 *   database, and a new emoji is shown as a picture by itself.
 * - Left as text: fields and lists (they can't hold pictures), SVG, code,
 *   anything inside [data-no-icons], and signs like → ✓ ★ that belong to the
 *   sentence.
 * - The list at the end is written by tools/icons/make.py.
 */
(function () {
    var me = document.currentScript, base = me.dataset.base, have = new Set(CODES.split(' '));
    var one = '\\p{Extended_Pictographic}(?:\\uFE0F|\\p{Emoji_Modifier})?';
    var find = new RegExp('\\p{Regional_Indicator}{2}|' + one + '(?:\\u200D' + one + ')*', 'gu');
    var skip = 'script,style,textarea,select,title,svg,noscript,code,pre,[contenteditable],[data-no-icons]';

    function code(e) {
        var all = Array.from(e, function (c) { return c.codePointAt(0); });
        return all.filter(function (c) { return c !== 0xFE0F && !(c >= 0x1F3FB && c <= 0x1F3FF); })
            .map(function (c) { return c.toString(16); }).join('-');
    }

    function swap(node) {
        var text = node.data, parent = node.parentElement, match, from = 0, parts = null;
        if (!parent || !text) return;
        find.lastIndex = 0;
        while ((match = find.exec(text))) {
            var c = code(match[0]);
            if (!have.has(c)) c = c.split('-200d-')[0];
            if (!have.has(c)) continue;
            if (!parts) {
                if (parent.closest(skip)) return;
                parts = document.createDocumentFragment();
            }
            if (match.index > from) parts.append(text.slice(from, match.index));
            var img = document.createElement('img');
            img.className = 'zi';
            img.alt = match[0];
            img.draggable = false;
            img.decoding = 'async';
            img.src = base + '/' + c + '.webp';
            parts.append(img);
            from = match.index + match[0].length;
        }
        if (!parts) return;
        if (from < text.length) parts.append(text.slice(from));
        // In a flex or grid box the text was one item: it stays one.
        if (text.trim() !== parts.textContent.trim() && parts.textContent.trim() !== '' && /flex|grid/.test(getComputedStyle(parent).display)) {
            var span = document.createElement('span');
            span.append(parts);
            parts = span;
        }
        node.replaceWith(parts);
    }

    function walk(root) {
        if (root.nodeType === 3) return swap(root);
        if (root.nodeType !== 1 || root.closest(skip)) return;
        var texts = [], w = document.createTreeWalker(root, NodeFilter.SHOW_TEXT);
        while (w.nextNode()) texts.push(w.currentNode);
        texts.forEach(swap);
    }

    new MutationObserver(function (list) {
        list.forEach(function (m) {
            if (m.type === 'characterData') swap(m.target);
            else m.addedNodes.forEach(walk);
        });
    }).observe(document.documentElement, { childList: true, subtree: true, characterData: true });
    walk(document.documentElement);
})();
