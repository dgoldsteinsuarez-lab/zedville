// the bank's «Invest» tab: the baskets with their ten eggs, planes, petrol pumps, ports and streets of the news (scenes/invest.txt)
import * as THREE from 'three';
import { G, put, cyl, ball, torus, rnd } from './kit.js';
import { bx, pm, add, tex, slab, shape, plane, glow, coin, GLASS, GOLD, WOOD, STEEL } from './k2.js';
import { lathe, tube, rod, dull, shiny } from './pkit.js';

const PI = Math.PI;
const EGGC = ['#FFF6E8', '#F6D3AE', '#FFE7A6', '#FBE9DA', '#EFC49A', '#FFF1D6', '#F9DDBE', '#FFE9B8', '#F3CBA2', '#FFF8EE'];

export const eggI = (k = 1, c = EGGC[0]) => { const g = G(); lathe(g, [[0, -.2], [.1, -.185], [.16, -.12], [.18, -.02], [.165, .08], [.12, .17], [.06, .225], [0, .24]].map(p => p.map(v => v * k)), shiny(c, { roughness: .36 }), 0, 0, 0, 44); return g; };

/** A woven basket with its two handles: wide and low, so the eggs can be counted. */
export const wicker = (R = 1.25, h = .62, { a = '#D9A567', b = '#B87B43', rim = '#A7683A', cloth = null } = {}) => {
    const g = G(), n = 9, posts = 30;
    lathe(g, [[0, .03], [R * .74, .03], [R * .95, h * .95], [R * .9, h * .95], [R * .7, .08], [0, .08]], dull('#7A4E2B'), 0, 0, 0, 60);
    for (let i = 0; i < n; i++) { const t = i / (n - 1), r = R * (.78 + .22 * Math.pow(t, .8)), y = h * (.07 + t * .82);
        const P = []; for (let k = 0; k <= posts * 2; k++) { const q = k / (posts * 2) * PI * 2, w = r + ((k + i) % 2 ? .028 : -.022) * R; P.push([Math.cos(q) * w, y, Math.sin(q) * w]); } P.pop();
        tube(g, P, h * .072, dull(i % 2 ? a : b), 240, true); }
    for (let i = 0; i < posts; i++) { const q = i / posts * PI * 2; rod(g, [Math.cos(q) * R * .775, .02, Math.sin(q) * R * .775], [Math.cos(q) * R * 1.005, h * .95, Math.sin(q) * R * 1.005], h * .045, dull(b)); }
    // the plaited rim
    for (let k = 0; k < 2; k++) { const P = []; for (let i = 0; i < 90; i++) { const q = i / 90 * PI * 2, z = q * 15 + k * PI; P.push([Math.cos(q) * (R * 1.01 + Math.cos(z) * .04), h * .98 + Math.sin(z) * .04, Math.sin(q) * (R * 1.01 + Math.cos(z) * .04)]); } tube(g, P, .062, dull(k ? rim : a), 420, true); }
    [-1, 1].forEach(k => { const P = [], Q = []; for (let i = 0; i <= 12; i++) { const q = i / 12 * PI, x = k * (R * 1.03 + Math.sin(q) * .24), y = h * .92 + Math.sin(q) * .34, z = -Math.cos(q) * R * .36; P.push([x, y, z]); Q.push([x + Math.cos(i * 1.6) * .035, y + Math.sin(i * 1.6) * .035, z]); } tube(g, P, .062, dull(rim), 60); tube(g, Q, .035, dull(a), 90); });
    if (cloth) { const P = []; for (let i = 0; i < 48; i++) { const q = i / 48 * PI * 2; P.push([Math.cos(q) * R * .93, h * .86 + Math.sin(q * 9) * .02, Math.sin(q) * R * .93]); } tube(g, P, .06, dull(cloth), 200, true); }
    return g;
};

const lay = (e, i) => { e.rotation.order = 'YXZ'; e.rotation.set(.95 + (i % 3) * .12, [2.6, .5, -2.2, 1.7, -.7, 2.1, -1.4, .9, -2.5, 3.0][i % 10], 0); };

/** Straw inside, and as many eggs as there are: seven lie flat and three more on top. */
export const basketEggs = (n = 10, o = {}) => {
    const g = wicker(1.3, .62, o), S = ['#F3D48A', '#E7C06A', '#F8E2A8', '#D9AC55'].map(c => dull(c));
    lathe(g, [[0, .3], [1.02, .3], [1.06, .22], [0, .2]], dull('#E5BE6C'), 0, 0, 0, 50);
    for (let i = 0; i < 190; i++) { const q = rnd() * 6.283, r = Math.sqrt(rnd()) * .98, l = .16 + rnd() * .22, t = rnd() * 3.14, y = .31 + rnd() * .07, x = Math.cos(q) * r, z = Math.sin(q) * r; tube(g, [[x - Math.cos(t) * l, y - .02, z - Math.sin(t) * l], [x, y + .05 + rnd() * .05, z], [x + Math.cos(t) * l, y - .02, z + Math.sin(t) * l]], .013, S[i % 4], 6); }
    const low = [[0, .02], ...[0, 1, 2, 3, 4, 5].map(i => [Math.cos(i * PI / 3 + .52) * .7, Math.sin(i * PI / 3 + .52) * .62])], top = [[-.36, .3], [.36, .3], [0, -.33]];
    // one or two look best in the middle; from three on they fill the ring
    const spots = { 1: [[0, .1]], 2: [[-.36, .1], [.36, .06]], 3: [[-.42, -.12], [.42, -.14], [0, .4]], 4: [[-.42, -.3], [.42, -.3], [-.42, .38], [.42, .38]], 5: [[-.62, -.12], [.62, -.12], [0, -.38], [-.36, .46], [.36, .46]], 6: [[-.7, -.22], [0, -.4], [.7, -.22], [-.64, .4], [0, .34], [.64, .4]] }[n] || low.slice(0, 7);
    spots.slice(0, n).forEach(([x, z], i) => { const e = eggI(1.5, EGGC[i]); e.position.set(x, .6, z); lay(e, i); g.add(e); });
    for (let i = 7; i < n; i++) { const [x, z] = top[i - 7], e = eggI(1.5, EGGC[i]); e.position.set(x, 1.0, z); lay(e, i); g.add(e); }
    return g;
};

/** Broken on the floor: the white, the yolk and the two halves. */
export const brokenEgg = (k = 1, c = EGGC[0], seed = 0) => {
    const g = G(), w = add(g, new THREE.SphereGeometry(1, 44, 16), pm('#FFFFFF', { roughness: .12, clearcoat: 1 }), 0, .015, 0); w.scale.set(.44 * k, .035 * k, .33 * k); w.rotation.y = seed;
    ball(g, .145 * k, shiny('#FFB52E', { roughness: .1 }), .04 * k, .06 * k, .02 * k, 1, .62, 1);
    [[-.42, .2, .5], [.44, -.12, -.7]].forEach(([x, z, a]) => { const q = add(g, new THREE.SphereGeometry(.17 * k, 28, 14, 0, 6.283, 0, 1.45), pm(c, { side: 2, roughness: .4 }), x * k, .12 * k, z * k); q.rotation.set(2.5, a + seed, 0); });
    return g;
};

/** A passenger plane, seven long: it stands on its wheels at y = 0 and looks to +x. */
export const planeI = (c = '#2F7DD1') => {
    const g = G(), W = pm('#FFFFFF', { roughness: .25, clearcoat: .8 }), C = pm(c, { roughness: .3, clearcoat: .6 }), Y = 1.25;
    const b = lathe(g, [[0, -3.5], [.2, -3.3], [.42, -2.6], [.62, -1.7], [.66, -.6], [.66, 1.9], [.6, 2.6], [.42, 3.1], [.2, 3.36], [0, 3.42]], W, 0, Y, 0, 50); b.rotation.z = -PI / 2;
    { const s = add(g, new THREE.CylinderGeometry(.667, .667, 4.6, 50, 1, true), C, .1, Y - .02, 0); s.rotation.z = PI / 2; s.scale.set(.32, 1, 1.006); s.position.y = Y - .28; }
    for (let i = 0; i < 13; i++) [-1, 1].forEach(k => bx(g, .15, .2, .03, '#4A6E86', -1.75 + i * .33, Y + .1, k * .655, .03));
    bx(g, .34, .2, .74, '#22394A', 2.86, Y + .2, 0, .08); [-1, 1].forEach(k => bx(g, .3, .62, .03, '#DCE6EA', 2.25, Y - .28, k * .63, .03));
    [-1, 1].forEach(k => { const w = slab(g, shape([[-.75, 0], [.55, 0], [-.35, 3.3], [-.9, 3.3]]), .08, W, .15, Y - .3, k * .45, .02); w.rotation.x = k * PI / 2; const e = cyl(g, .23, .19, .72, C, .55, 0, 0); e.rotation.z = PI / 2; e.position.set(.62, Y - .55, k * 1.45); const t = slab(g, shape([[-.35, 0], [.3, 0], [-.2, 1.15], [-.52, 1.15]]), .06, W, -2.95, Y + .16, k * .2, .015); t.rotation.x = k * PI / 2; });
    slab(g, shape([[-.65, 0], [.62, 0], [-.35, 1.5], [-.8, 1.5]]), .09, C, -2.85, Y + .4, 0, .02);
    [[2.1, 0], [-.35, .55], [-.35, -.55]].forEach(([x, z]) => { cyl(g, .045, .045, .5, '#9AA8AE', x, .3, z); const q = cyl(g, .19, .19, .16, '#2A3339', x, .1, z); q.rotation.x = PI / 2; q.position.set(x, .19, z); });
    return g;
};

/** A petrol pump with its hose; `sad` puts a cross where the price was. */
export const pumpI = (c = '#E2473C', sad = false) => {
    const g = G(); bx(g, .78, .16, .56, '#C9D2D6', 0, 0, 0, .03); bx(g, .66, 1.5, .44, pm(c, { roughness: .3, clearcoat: .6 }), 0, .16, 0, .07); bx(g, .7, .2, .47, '#FFFDF6', 0, 1.6, 0, .05);
    plane(g, .5, .36, new THREE.MeshStandardMaterial({ map: tex(256, 184, (k, w, h) => { k.fillStyle = sad ? '#3A2320' : '#143A33'; k.fillRect(0, 0, w, h); k.strokeStyle = sad ? '#FF6B5C' : '#7CF0C0'; k.lineCap = 'round'; k.lineWidth = 22; k.beginPath(); if (sad) { k.moveTo(82, 46); k.lineTo(174, 138); k.moveTo(174, 46); k.lineTo(82, 138); } else { k.moveTo(60, 92); k.lineTo(196, 92); } k.stroke(); }), emissive: '#ffffff', emissiveIntensity: .25, roughness: .4 }), 0, 1.24, .235);
    bx(g, .34, .3, .03, '#FFFDF6', 0, .62, .225, .03); ball(g, .08, '#22303A', 0, .75, .24, .8, 1.15, .3);
    tube(g, [[.34, 1.42, 0], [.62, 1.3, .1], [.66, .7, .16], [.5, .42, .14], [.42, .9, .08]], .035, dull('#22303A'), 50); bx(g, .1, .26, .09, '#22303A', .4, .86, .08, .03);
    return g;
};

/** A steel drum of oil. */
export const drumI = (c = '#2B353C') => { const g = G(), m = pm(c, { roughness: .35, clearcoat: .5 }); cyl(g, .34, .34, .96, m, 0, 0, 0, undefined, 48); [.02, .32, .62, .92].forEach(y => torus(g, .345, .025, m, 0, y, 0, PI / 2)); ball(g, .1, '#FFC23D', 0, .5, .335, .85, 1.25, .25); cyl(g, .05, .05, .03, '#C9D2D6', .16, .95, .08); return g; };

/** A container, and a pile of them. */
export const boxI = (c = '#2F8FD6', w = 2.2) => { const g = G(); bx(g, w, 1.0, 1.0, pm(c, { roughness: .5 }), 0, 0, 0, .03); for (let i = 0; i < Math.round(w / .2); i++) bx(g, .06, .86, 1.04, pm(c, { roughness: .55 }), -w / 2 + .14 + i * .2, .07, 0, .015); return g; };

/** A shop with its shutter down. */
export const shutI = (w = 2.6, c = '#EF6F6F', wall = '#F6E2C4') => {
    const g = G(); bx(g, w, 3.5, .5, wall, 0, 0, 0, .02); bx(g, w + .1, .16, .62, '#FFFDF6', 0, 3.4, 0, .02); bx(g, w * .8, 2.1, .06, '#9FB0B8', 0, .1, .25, .01); for (let i = 0; i < 13; i++) bx(g, w * .8, .05, .05, '#C2CFD4', 0, .16 + i * .16, .3, .012); bx(g, w * .84, .14, .16, '#7F929B', 0, 2.2, .28, .02);
    bx(g, w * .86, .5, .1, c, 0, 2.55, .28, .04); [-.25, .25].forEach(k => plane(g, w * .26, .5, new THREE.MeshStandardMaterial({ color: '#BFDCEA', roughness: .1 }), k * w, 3.12 - .02, .262));
    return g;
};

/** An open gate between two posts for lorries and parcels; `shut` closes it. */
export const gateI = (w = 3, c = '#E2473C') => { const g = G(); [-1, 1].forEach(k => { bx(g, .34, 1.5, .34, '#FFFDF6', k * w / 2, 0, 0, .04); ball(g, .13, new THREE.MeshStandardMaterial({ color: '#FF4B3E', emissive: '#FF3020', emissiveIntensity: 1.2 }), k * w / 2, 1.62, 0); }); const n = Math.round(w / .4); for (let i = 0; i < n; i++) bx(g, w / n + .002, .2, .1, i % 2 ? '#FFFFFF' : c, -w / 2 + w / n * (i + .5), .95, .05, .005); for (let i = 0; i < n; i++) bx(g, w / n + .002, .14, .08, i % 2 ? c : '#FFFFFF', -w / 2 + w / n * (i + .5), .45, .05, .005); return g; };

/** A suitcase that stands. */
export const caseI = (c = '#EF5A5A', h = .72) => { const g = G(); bx(g, h * .68, h, .28, pm(c, { roughness: .4, clearcoat: .4 }), 0, .07, 0, .08); [-.16, 0, .16].forEach(x => bx(g, .035, h * .84, .3, pm(c, { roughness: .5 }), x * h * 1.3, .07 + h * .08, 0, .012)); [-1, 1].forEach(k => { rod(g, [k * h * .17, h, 0], [k * h * .17, h + .3, 0], .016, '#6B7A82'); const w = cyl(g, .05, .05, .05, '#2A3339', k * h * .24, 0, 0); w.rotation.z = PI / 2; w.position.y = .05; }); bx(g, h * .42, .05, .06, '#3A464D', 0, h + .28, 0, .02); return g; };

/** «For sale», without words: a little house on a board, and an arrow that goes down. */
export const saleI = (down = true) => { const g = G(); rod(g, [0, 0, 0], [0, 1.5, 0], .04, '#FFFDF6'); bx(g, .95, .7, .06, '#FFFDF6', 0, .95, 0, .04); plane(g, .86, .62, new THREE.MeshStandardMaterial({ map: tex(360, 260, (k, w, h) => { k.fillStyle = '#FFFDF6'; k.fillRect(0, 0, w, h); k.fillStyle = '#2F6FA8'; k.beginPath(); k.moveTo(40, 140); k.lineTo(120, 62); k.lineTo(200, 140); k.closePath(); k.fill(); k.fillRect(62, 136, 116, 82); k.fillStyle = '#FFFDF6'; k.fillRect(104, 162, 34, 56); k.fillStyle = down ? '#E2473C' : '#1FA36C'; k.beginPath(); if (down) { k.moveTo(278, 214); k.lineTo(330, 140); k.lineTo(298, 140); k.lineTo(298, 56); k.lineTo(258, 56); k.lineTo(258, 140); k.lineTo(226, 140); } else { k.moveTo(278, 50); k.lineTo(330, 124); k.lineTo(298, 124); k.lineTo(298, 210); k.lineTo(258, 210); k.lineTo(258, 124); k.lineTo(226, 124); } k.closePath(); k.fill(); }), roughness: .6 }), 0, 1.3, .04); return g; };

/** A coin with a comet on it: the invented one of the game about bubbles. */
export const cometI = (r = .5) => { const g = G(), m = pm('#8D6BEA', { metalness: .35, roughness: .25, clearcoat: 1 }), q = cyl(g, r, r, r * .2, m, 0, 0, 0, undefined, 80); q.rotation.x = PI / 2; q.position.set(0, 0, 0); torus(g, r * .94, r * .07, pm('#C9B4FF', { metalness: .4, roughness: .25 }), 0, 0, r * .1); const S = []; for (let i = 0; i < 10; i++) { const a = i / 10 * PI * 2 + PI / 2, d = i % 2 ? .2 : .44; S.push([Math.cos(a) * r * d + r * .22, Math.sin(a) * r * d - r * .18]); } slab(g, shape(S), r * .08, GOLD, 0, 0, r * .12, .01); [[-.05, .12, .62], [-.2, -.08, .5], [.08, .26, .4]].forEach(([x, y, l]) => { const t = rod(g, [x * r, y * r, r * .13], [(x - l * .8) * r, (y + l * .62) * r, r * .13], r * .045, GOLD, r * .012); }); return g; };

/** A chip for a phone or a car. */
export const chipI = (k = 1, c = '#1F7A63') => { const g = G(), B = pm(c, { roughness: .32, clearcoat: .8 }); bx(g, 1.0, .1, 1.0, B, 0, 0, 0, .04); bx(g, .62, .09, .62, pm('#33424B', { roughness: .3, metalness: .3, clearcoat: .7 }), 0, .09, 0, .03); bx(g, .36, .03, .36, pm('#DDE6EA', { roughness: .22, metalness: .5 }), 0, .17, 0, .015); for (let i = 0; i < 6; i++) { const p = -.4 + i * .16; [[p, .57, 0], [p, -.57, 0]].forEach(([x, z]) => bx(g, .07, .05, .18, GOLD, x, .02, z, .015)); [.57, -.57].forEach(x => bx(g, .18, .05, .07, GOLD, x, .02, p, .015)); } g.scale.setScalar(k); return g; };

/** A tower crane, yellow, with something hanging from it. */
export const craneI = (h = 6, arm = 4.4, load = null, c = '#FFC02E') => {
    const g = G(), Y = shiny(c, { roughness: .45 }), w = .3, bar = (a, b, r = .035) => rod(g, a, b, r, Y);
    [[-1, -1], [1, -1], [1, 1], [-1, 1]].forEach(([x, z]) => bar([x * w / 2, 0, z * w / 2], [x * w / 2, h, z * w / 2], .045)); const n = Math.round(h / .5); for (let i = 0; i < n; i++) { const a = i * h / n, b = (i + 1) * h / n, k = i % 2 ? 1 : -1; bar([-k * w / 2, a, w / 2], [k * w / 2, b, w / 2], .022); bar([w / 2, a, -k * w / 2], [w / 2, b, k * w / 2], .022); }
    bx(g, 1.0, .3, 1.0, '#9AA8AE', 0, 0, 0, .04); bx(g, .5, .55, .5, '#FFFDF6', 0, h, .1, .06); bx(g, .4, .26, .05, '#8FC9E8', 0, h + .18, .36, .02);
    const y = h + .62; [-1, 1].forEach(z => { bar([-1.5, y, z * .13], [arm, y, z * .13]); }); bar([-1.3, y + .32, 0], [arm - .3, y + .32, 0]); for (let i = 0; i < 12; i++) { const a = -1.3 + i * (arm + .9) / 12, b = a + (arm + .9) / 24, d = a + (arm + .9) / 12; [-1, 1].forEach(z => { bar([a, y, z * .13], [b, y + .32, 0], .02); bar([b, y + .32, 0], [d, y, z * .13], .02); }); }
    rod(g, [0, y, 0], [0, y + 1.0, 0], .05, Y); rod(g, [0, y + 1.0, 0], [arm * .8, y + .32, 0], .016, '#4A5B63'); rod(g, [0, y + 1.0, 0], [-1.3, y + .3, 0], .016, '#4A5B63'); bx(g, .55, .5, .5, '#8C9AA1', -1.35, y - .42, 0, .04);
    const x = arm * .72, d = 1.7; rod(g, [x, y, 0], [x, y - d, 0], .014, '#33424B'); torus(g, .07, .02, '#33424B', x, y - d - .06, 0); if (load) { load.position.set(x, y - d - .12, 0); g.add(load); }
    return g;
};

/** A flat sea for the islands and the ports. */
export const seaI = (s, c = '#3FA9CF') => bx(s, 160, .3, 120, pm(c, { roughness: .25, clearcoat: .6 }), 0, -.62, -8, .01);

/** A shop made of blocks, `wide` x `high`, without the block `out` = [column, row]: each one is a share. */
export const blocksI = (out = [9, 5], wide = 13, high = 9, k = .34) => {
    const g = G(), at = (i, j) => { // what each block is painted like
        if (j === high - 1) return (i % 2) ? '#D9483B' : '#D9483B'; if (j === 4) return i % 2 ? '#FFFDF6' : '#EF5A5A';
        if (j < 4) { if (i >= 5 && i <= 7) return j < 3 ? '#9C6236' : '#FFFDF6'; if ((i >= 1 && i <= 3) || (i >= 9 && i <= 11)) return j === 0 ? '#F2C98A' : '#8FD0EC'; return '#F8E3BE'; }
        if (j === 6 || j === 5) return [2, 6, 10].includes(i) ? '#8FD0EC' : '#F8E3BE'; return '#F8E3BE'; };
    for (let i = 0; i < wide; i++) for (let j = 0; j < high; j++) for (let d = 0; d < 3; d++) { if (i === out[0] && j === out[1] && !d) continue; if (j === high - 1 && (i < 1 || i > wide - 2)) { } bx(g, k * .955, k * .955, k * .955, pm(at(i, j), { roughness: .45, clearcoat: .35 }), (i - (wide - 1) / 2) * k, j * k, -d * k, .035); }
    // a board behind the first row of blocks, so the sky doesn't show through where the joints line up with the camera
    bx(g, wide * k * .985, high * k * .985, .02, pm('#A98757', { roughness: .8 }), 0, .004, -k * .52, .004);
    return g;
};

/** A big soft cushion with its four tassels. */
export const cushionI = (w = 3.4, h = 1, d = 2.2, c = '#8E6BD0') => {
    const g = G(), m = pm(c, { roughness: .75 }), q = add(g, new THREE.SphereGeometry(1, 80, 50), m, 0, h / 2, 0), p = q.geometry.attributes.position;
    // a ball squared off, thinner at its edges
    const sq = (v, e) => Math.sign(v) * Math.pow(Math.abs(v), e);
    for (let i = 0; i < p.count; i++) { const [x, y, z] = [p.getX(i), p.getY(i), p.getZ(i)], X = sq(x, .42), Z = sq(z, .42), edge = Math.pow(Math.max(Math.abs(X), Math.abs(Z)), 5); p.setXYZ(i, X * w / 2, sq(y, .8) * h / 2 * (1 - .45 * edge), Z * d / 2); }
    q.geometry.computeVertexNormals();
    const P = []; for (let i = 0; i < 80; i++) { const a = i / 80 * PI * 2; P.push([sq(Math.cos(a), .42) * w / 2 * 1.005, h / 2, sq(Math.sin(a), .42) * d / 2 * 1.005]); } tube(g, P, .045, dull('#F6D36B'), 240, true);
    [[-1, -1], [1, -1], [1, 1], [-1, 1]].forEach(([x, z]) => { ball(g, .1, dull('#F6D36B'), x * w * .485, h / 2, z * d * .485); lathe(g, [[0, 0], [.05, 0], [.11, -.34], [0, -.36]], dull('#F6D36B'), x * w * .5, h / 2 - .02, z * d * .5, 16); });
    return g;
};

/** A soap bubble: hardly there, with its two lights. */
export const bubbleI = (r = 1) => {
    const g = G(), skin = pm('#D9F1FF', { roughness: .02, opacity: .2, transparent: true, clearcoat: 1, side: 2 }), light = pm('#FFFFFF', { emissive: '#FFFFFF', emissiveIntensity: .5, opacity: .9, transparent: true, roughness: .3 });
    add(g, new THREE.SphereGeometry(r, 70, 46), skin, 0, 0, 0);
    const arc = (a, b, k, w) => { const P = []; for (let i = 0; i <= 14; i++) { const q = a + (b - a) * i / 14; P.push([Math.cos(q) * r * k, Math.sin(q) * r * k, Math.sqrt(Math.max(0, 1 - k * k)) * r + .01]); } tube(g, P, r * w, light, 40); };
    arc(1.95, 2.85, .84, .035); arc(3.02, 3.16, .84, .03); arc(-1.05, -.55, .87, .022);
    const rim = torus(g, r * .992, r * .012, pm('#8FD0F2', { opacity: .75, transparent: true }), 0, 0, 0); rim.renderOrder = 1;
    return g;
};

/** The bubble when it bursts: bits of its skin and drops that fly away. */
export const popI = (r = 1) => {
    const g = G(), m = pm('#BFE6FA', { roughness: .1, opacity: .75, transparent: true, clearcoat: 1, side: 2 }), d = pm('#8FD0F2', { roughness: .1, clearcoat: 1 });
    for (let i = 0; i < 16; i++) { const a = i / 16 * PI * 2, k = i % 2 ? 1.14 : .98; rod(g, [Math.cos(a) * r * k, Math.sin(a) * r * k, 0], [Math.cos(a) * r * (k + (i % 2 ? .2 : .32)), Math.sin(a) * r * (k + (i % 2 ? .2 : .32)), 0], r * .035, d); }
    for (let i = 0; i < 9; i++) { const a = i / 9 * PI * 2 + .3, s = add(g, new THREE.SphereGeometry(r, 20, 12, 0, .5, 1.2, .5), m, 0, 0, 0); s.rotation.set(.4 * Math.sin(i), a, a * .8); s.position.set(Math.cos(a) * r * .18, Math.sin(a) * r * .18, 0); }
    for (let i = 0; i < 22; i++) { const a = rnd() * PI * 2, q = r * (.75 + rnd() * .95); ball(g, r * (.025 + rnd() * .04), d, Math.cos(a) * q, Math.sin(a) * q, (rnd() - .5) * r * .5); }
    return g;
};

/** A sack full of zeds, open at the top. */
export const sackI = (k = 1) => {
    const g = G(), m = dull('#D9B07A'); lathe(g, [[0, 0], [.62, .02], [.78, .3], [.74, .72], [.52, 1.02], [.42, 1.12], [.52, 1.28], [.47, 1.28], [.37, 1.13], [0, 1.1]].map(p => p.map(v => v * k)), m, 0, 0, 0, 50); torus(g, .43 * k, .04 * k, dull('#A8683A'), 0, 1.12 * k, 0, PI / 2);
    for (let i = 0; i < 9; i++) { const c = coin(.2 * k), a = i * 2.4; c.position.set(Math.cos(a) * .2 * k * Math.sqrt(i / 4), (1.24 + (i % 3) * .07) * k, Math.sin(a) * .2 * k * Math.sqrt(i / 4)); c.rotation.set(-.9 + (i % 3) * .5, i, i * .4); g.add(c); }
    const z = coin(.26 * k); z.position.set(0, .55 * k, .76 * k); z.rotation.x = -.06; g.add(z); return g;
};
