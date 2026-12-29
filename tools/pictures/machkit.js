// the inventions people were afraid of: the wheel, the crane, the stocking machine, the sewing machine, the telephone exchange (scenes/machines.txt)
import * as THREE from 'three';
import { bx, pm, add, tex, slab, shape, plane, screen, glow, column, GOLD, WOOD, STEEL, MARBLE } from './k2.js';
import { put, G, cyl, ball, torus, prism, rnd } from './kit.js';
import { tube, rod, shiny, dull, lathe } from './pkit.js';
const { PI, sin, cos } = Math;
const OAK = () => WOOD('#B9814A', '#8A5A2E'), DARKW = () => WOOD('#7A4E2E', '#55331C');

// a wheel made of three planks, the oldest kind that has been found; it looks towards the camera
export const solidWheel = (r = .62, w = .15) => {
  const g = G(), M = WOOD('#C48A50', '#8E5C30'), K = DARKW();
  add(g, new THREE.CylinderGeometry(r, r, w, 56), M, 0, 0, 0, PI / 2);
  [-1, 1].forEach(k => [-1, 1].forEach(q => bx(g, .022, r * 1.86, .012, K, k * r * .36, -r * .93, q * (w / 2 + .002), .003)));
  [-1, 1].forEach(k => [-1, 1].forEach(q => { const b = bx(g, r * 1.42, r * .15, .045, K, 0, k * r * .5 - r * .075, q * (w / 2 + .02), .012); b.rotation.z = 0; }));
  add(g, new THREE.CylinderGeometry(r * .2, r * .22, w + .16, 32), OAK(), 0, 0, 0, PI / 2); add(g, new THREE.CylinderGeometry(r * .1, r * .1, w + .3, 24), K, 0, 0, 0, PI / 2);
  return g;
};
export const clayJar = (h = .8, c = '#C9713F', band = '#F2D9A8') => { const g = G(), M = dull(c), R = h * .34; lathe(g, [[0, 0], [R * .5, 0], [R * .62, h * .05], [R, h * .42], [R * .96, h * .6], [R * .5, h * .84], [R * .44, h * .9], [R * .62, h], [R * .5, h], [R * .34, h * .9], [0, h * .88]], M); const at = R * .99; torus(g, at, h * .018, band, 0, h * .5, 0, PI / 2); torus(g, at * .97, h * .012, band, 0, h * .57, 0, PI / 2); [-1, 1].forEach(k => tube(g, [[k * R * .46, h * .92, 0], [k * R * .95, h * .88, 0], [k * R * .9, h * .64, 0]], h * .025, M, 16)); return g; };
export const sackB = (k = 1, c = '#D9B988') => { const g = G(), M = dull(c); ball(g, .3, M, 0, .27, 0, 1, .95, .82); ball(g, .19, M, 0, .5, 0, 1, .8, .85); const n = cyl(g, .13, .07, .12, M, 0, .6, 0); n.rotation.z = .06; torus(g, .078, .018, '#8A5E3E', 0, .61, 0, PI / 2); g.scale.setScalar(k); return g; };
// a flat cart on solid wheels, loaded with jars; it moves along x and its pole points to the right
export const cartOld = () => {
  const g = G(), M = WOOD('#CF9A60', '#A06E3C'), K = DARKW();
  [-1, 1].forEach(z => [-.72, .72].forEach(x => { const w = solidWheel(.56, .14); w.position.set(x, .56, z * .66); g.add(w); }));
  [-.72, .72].forEach(x => { const a = cyl(g, .05, .05, 1.5, K, x, 0, 0); a.rotation.x = PI / 2; a.position.set(x, .56, 0); });
  bx(g, 2.75, .12, 1.12, M, 0, .72, 0, .03); for (let i = 0; i < 6; i++) bx(g, .02, .014, 1.1, K, -1.15 + i * .46, .835, 0, .003);
  [-1, 1].forEach(k => { bx(g, 2.75, .26, .07, M, 0, .84, k * .53, .02); }); rod(g, [1.3, .8, 0], [2.75, 1.02, 0], .05, K); rod(g, [2.7, 1.02, -.32], [2.7, 1.02, .32], .04, K);
  put(g, clayJar(1.02), -.85, .02, .2, 1, .84); put(g, clayJar(.92, '#D98A4E'), -.12, -.1, .8, 1, .84); put(g, clayJar(.98, '#B9623A'), .62, .05, 1.4, 1, .84); put(g, sackB(.85), .26, .3, .4, 1, .84); return g;
};
export const mudHouse = (w = 2.6, h = 1.9, d = 2, c = '#E6B985') => { const g = G(), M = dull(c); bx(g, w, h, d, M, 0, 0, 0, .09); bx(g, w + .1, .2, d + .1, M, 0, h - .06, 0, .06); for (let i = 0; i < Math.round(w / .5); i++) { const b = cyl(g, .05, .05, .26, '#8A5E3E', 0, 0, 0); b.rotation.x = PI / 2; b.position.set(-w / 2 + .3 + i * (w - .6) / Math.max(1, Math.round(w / .5) - 1), h * .82, d / 2 + .06); } bx(g, .62, 1.18, .06, '#5E3F2A', -w * .2, 0, d / 2, .05); bx(g, .78, .12, .1, '#8A5E3E', -w * .2, 1.18, d / 2 + .01, .02); bx(g, .36, .34, .06, '#5E3F2A', w * .26, h * .5, d / 2, .04); return g; };

// Rome: a temple, a column on its way and a wooden crane moved by a wheel
export const templeR = (n = 6, w = 7.2, h = 3.0) => { const g = G(), A = '#FBF3E2', B = '#EFE0C4'; [0, 1, 2, 3].forEach(i => bx(g, w + 1.1 - i * .32, .2, 4.6 - i * .32, i % 2 ? '#FFFDF6' : B, 0, i * .2, 0, .02)); bx(g, w - 1.6, h, 2.2, '#F3D9A6', 0, .8, -.5, .03); bx(g, 1.1, 2.2, .08, WOOD('#8A5A2E', '#5E3A1C'), 0, .8, .62, .02); for (let i = 0; i < n; i++) put(g, column(h, .2), -w / 2 + .3 + i * (w - .6) / (n - 1), 1.55, 0, 1, .8); bx(g, w + .3, .42, 4.1, A, 0, .8 + h, -.05, .03); bx(g, w + .6, .13, 4.4, '#FFFDF6', 0, 1.2 + h, -.05, .03); prism(g, w + .5, 1.35, 4.2, '#D9694F', 0, 1.33 + h, -.12); prism(g, w - .3, 1.1, .3, A, 0, 1.37 + h, 2.02); const k = add(g, new THREE.TorusGeometry(.3, .06, 14, 44), GOLD, 0, 1.78 + h, 2.22); k.scale.z = .6; return g; };
export const columnLying = (l = 5, r = .42) => { const g = G(), c = column(l, r, '#FFF8E8'); c.rotation.z = -PI / 2; c.position.set(-l / 2, r * 1.45, 0); g.add(c); return g; };
export const rollers = (n, w, r = .15, d = 1.7) => { const g = G(); for (let i = 0; i < n; i++) { const c = cyl(g, r, r, d, OAK(), 0, 0, 0); c.rotation.x = PI / 2; c.position.set(-w / 2 + i * w / (n - 1), r, 0); } return g; };
export const crane = (h = 3.6, load = true) => { // two beams, a rope and a wheel that people turn by walking inside it
  const g = G(), W = OAK(), K = DARKW(), R = dull('#D9B26C'), t = h * .24;
  bx(g, h * .72, h * .035, h * .5, K, 0, 0, 0, .02); [-1, 1].forEach(k => rod(g, [-h * .1, h * .03, k * h * .19], [h * .3, h, k * h * .035], h * .026, W, h * .02)); [.34, .62].forEach(q => rod(g, [-h * .1 + h * .4 * q, h * q, -h * .19 * (1 - q)], [-h * .1 + h * .4 * q, h * q, h * .19 * (1 - q)], h * .017, W)); rod(g, [-h * .34, h * .03, 0], [h * .22, h * .8, 0], h * .009, R);
  [-1, 1].forEach(k => torus(g, t, h * .017, W, -h * .12, t + h * .06, k * h * .075, 0, 0)); for (let i = 0; i < 20; i++) { const a = i / 20 * PI * 2, b = bx(g, h * .02, h * .014, h * .16, K, 0, 0, 0, .003); b.position.set(-h * .12 + cos(a) * t, t + h * .06 + sin(a) * t, 0); b.rotation.z = a; } for (let i = 0; i < 4; i++) { const a = i * PI / 4; [-1, 1].forEach(k => rod(g, [-h * .12 + cos(a) * t, t + h * .06 + sin(a) * t, k * h * .075], [-h * .12 - cos(a) * t, t + h * .06 - sin(a) * t, k * h * .075], h * .009, W)); } { const a = cyl(g, h * .03, h * .03, h * .3, K, 0, 0, 0); a.rotation.x = PI / 2; a.position.set(-h * .12, t + h * .06, 0); }
  { const p = cyl(g, h * .055, h * .055, h * .035, K, 0, 0, 0); p.rotation.x = PI / 2; p.position.set(h * .3, h * .97, 0); } tube(g, [[-h * .1, t + h * .09, 0], [h * .1, h * .62, 0], [h * .27, h * 1.0, 0]], h * .008, R, 20); if (load) { rod(g, [h * .355, h * .96, 0], [h * .355, h * .42, 0], h * .008, R); const c = column(h * .34, h * .045, '#FFF8E8'); c.position.set(h * .355, h * .07, 0); g.add(c); torus(g, h * .055, h * .009, R, h * .355, h * .36, 0, PI / 2); } return g;
};
export const pineR = (h = 4) => { const g = G(); cyl(g, h * .028, h * .045, h * .78, '#8A5E3E', 0, 0, 0); [[0, 0, 1], [.5, -.03, .72], [-.52, -.02, .7], [.2, .06, .7], [-.22, .05, .66]].forEach(([x, y, r], i) => ball(g, h * .2 * r, i % 2 ? '#4FA05E' : '#3F8F55', x * h * .3, h * (.82 + y), (i % 3 - 1) * h * .05, 1.25, .5, 1.1)); return g; };

// England, 1589: the frame that knits stockings, the wool and a throne
export const stocking = (c = '#C2384A', k = 1) => { const g = G(); slab(g, shape([[-.13, .62], [.13, .62], [.12, .12], [.3, .03], [.36, -.06], [.32, -.13], [.0, -.13], [-.11, -.05]]), .06, dull(c), 0, 0, 0, .035); bx(g, .3, .07, .13, '#FFF6E3', 0, .56, 0, .02); g.scale.setScalar(k); return g; };
export const stockingFrame = (c = '#C2384A') => {
  const g = G(), W = WOOD('#A86B38', '#7C4A24'), K = DARKW(), I = shiny('#8C979E', { metalness: .7, roughness: .3 });
  [-1, 1].forEach(k => { bx(g, .12, 1.95, .12, W, k * .82, 0, -.34, .02); bx(g, .12, 1.28, .12, W, k * .82, 0, .42, .02); bx(g, .1, .12, .9, W, k * .82, .1, .04, .02); bx(g, .1, .12, .9, W, k * .82, 1.18, .04, .02); }); bx(g, 1.78, .14, .13, W, 0, 1.86, -.34, .02); bx(g, 1.78, .12, .12, W, 0, 1.2, .42, .02); bx(g, 1.7, .1, .12, W, 0, .42, -.34, .02);
  bx(g, 1.52, .16, .34, I, 0, 1.3, .06, .02); for (let i = 0; i < 34; i++) { rod(g, [-.7 + i * 1.4 / 33, 1.42, .12], [-.7 + i * 1.4 / 33, 1.42, .4], .0085, STEEL); if (i % 2) bx(g, .014, .2, .1, I, -.7 + i * 1.4 / 33, 1.46, -.04, .003); } bx(g, 1.56, .07, .1, W, 0, 1.68, -.02, .015); [-1, 1].forEach(k => rod(g, [k * .66, 1.7, -.02], [k * .66, 1.9, -.3], .018, I));
  bx(g, 1.0, .72, .035, dull(c), 0, .66, .4, .012); for (let i = 0; i < 12; i++) bx(g, .98, .012, .012, '#A02A3C', 0, .7 + i * .056, .42, .003); { const r = cyl(g, .07, .07, 1.2, dull(c), 0, 0, 0); r.rotation.z = PI / 2; r.position.set(0, .64, .4); }
  [-.24, 0, .24].forEach((x, i) => { const p = bx(g, .15, .035, .62, K, x, .1 + i % 2 * .05, .42, .01); p.rotation.x = .14; rod(g, [x, .14, .2], [x, 1.16, .02], .007, '#D9B26C'); }); { const w = G(); torus(w, .24, .022, W, 0, 0, 0); for (let i = 0; i < 6; i++) { const a = i * PI / 3; rod(w, [0, 0, 0], [cos(a) * .24, sin(a) * .24, 0], .01, W); } w.position.set(.94, 1.02, .02); w.rotation.y = PI / 2; g.add(w); }
  [[-.5, '#FFF6E3'], [-.24, c], [.5, '#FFF6E3']].forEach(([x, q]) => { cyl(g, .075, .075, .2, dull(q), x, 2.0, -.34); cyl(g, .095, .095, .022, W, x, 1.99, -.34); cyl(g, .095, .095, .022, W, x, 2.2, -.34); }); return g;
};
export const yarn = (r = .13, c = '#C2384A') => { const g = G(), M = dull(c); ball(g, r, M, 0, r, 0); for (let i = 0; i < 7; i++) { const t = torus(g, r * 1.0, r * .06, M, 0, r, 0, rnd() * 3, rnd() * 3); t.rotation.z = rnd() * 3; } return g; };
export const throne = (c = '#B02A3E') => { const g = G(), V = dull(c), F = GOLD; bx(g, 1.3, .3, 1.1, F, 0, .22, 0, .05); [-1, 1].forEach(k => [-1, 1].forEach(q => { cyl(g, .06, .045, .26, F, k * .55, 0, q * .44); })); bx(g, 1.12, .16, .95, V, 0, .5, .03, .07); bx(g, 1.3, 1.85, .14, F, 0, .5, -.5, .07); bx(g, 1.02, 1.5, .1, V, 0, .7, -.41, .05); for (let i = 0; i < 3; i++) for (let j = 0; j < 4; j++) ball(g, .03, F, -.3 + i * .3, .9 + j * .34, -.35); [-1, 1].forEach(k => { bx(g, .13, .1, .95, F, k * .62, .96, -.02, .04); cyl(g, .045, .045, .46, F, k * .62, .5, .38); ball(g, .085, F, k * .62, 1.02, .46); ball(g, .1, F, k * .6, 2.42, -.5); }); { const k = add(g, new THREE.TorusGeometry(.2, .05, 12, 40), F, 0, 2.42, -.5); k.scale.y = .9; ball(g, .09, shiny('#4E8FD6'), 0, 2.42, -.47); } return g; };
export const mullion = (w = 1.3, h = 2.7) => { const g = G(), P = '#EFE3CC'; const L = glow('#CFEAF7', .7); plane(g, w, h, L, 0, h / 2, .02); bx(g, w + .3, .14, .16, P, 0, -.1, .04, .02); [-1, 1].forEach(k => bx(g, .15, h + .1, .16, P, k * (w / 2 + .04), 0, .04, .02)); bx(g, w + .3, .16, .16, P, 0, h, .04, .02); bx(g, .08, h, .1, P, 0, 0, .05, .01); [.36, .7].forEach(q => bx(g, w, .07, .1, P, 0, h * q, .05, .01)); const K = '#7F8C94'; for (let i = 1; i < 8; i++) bx(g, .012, h, .02, K, -w / 2 + i * w / 8, 0, .04, .002); for (let j = 1; j < 13; j++) bx(g, w, .012, .02, K, 0, j * h / 13, .04, .002); return g; };

// Paris, 1831: a wooden machine that sews and the coats of the army
export const sewOld = (cloth = '#2F5FB0') => {
  const g = G(), W = WOOD('#B9814A', '#8A5A2E'), K = DARKW(), I = shiny('#2F3A42', { metalness: .4 });
  bx(g, 1.5, .09, .74, W, 0, 1.0, 0, .03); [-1, 1].forEach(k => { [-1, 1].forEach(q => rod(g, [k * .62, 1.0, q * .28], [k * .7, 0, q * .32], .04, K)); rod(g, [k * .68, .2, -.31], [k * .68, .2, .31], .026, K); }); { const p = bx(g, .7, .04, .34, K, -.04, .13, .06, .01); p.rotation.x = .16; }
  { const w = G(); torus(w, .34, .035, W, 0, 0, 0); for (let i = 0; i < 6; i++) { const a = i * PI / 3 + .2; rod(w, [0, 0, 0], [cos(a) * .34, sin(a) * .34, 0], .016, W); } ball(w, .05, K, 0, 0, 0); w.position.set(.52, .52, .02); g.add(w); }
  bx(g, .2, .72, .22, W, .46, 1.09, -.06, .04); bx(g, .98, .17, .2, W, .06, 1.72, -.06, .05); { const w = G(); torus(w, .19, .026, I, 0, 0, 0); for (let i = 0; i < 4; i++) { const a = i * PI / 2 + .4; rod(w, [0, 0, 0], [cos(a) * .19, sin(a) * .19, 0], .012, I); } w.position.set(.64, 1.6, .0); w.rotation.y = PI / 2; g.add(w); } tube(g, [[.66, .84, .02], [.665, 1.2, .02], [.64, 1.42, 0]], .008, '#6A4030', 14);
  cyl(g, .035, .035, .42, I, -.36, 1.36, -.06); cyl(g, .009, .004, .2, STEEL, -.36, 1.17, -.06); bx(g, .16, .03, .13, I, -.36, 1.15, -.06, .01); cyl(g, .05, .05, .15, dull('#F2D24B'), -.12, 1.9, -.06);
  { const M = dull(cloth); bx(g, .74, .035, .5, M, -.42, 1.095, .04, .015); const d = bx(g, .56, .5, .03, M, -.5, .62, .36, .012); d.rotation.x = -.06; for (let i = 0; i < 4; i++) bx(g, .012, .46, .02, '#24498A', -.7 + i * .13, .63, .385, .004); }
  return g;
};
export const uniform = (c = '#2F5FB0', red = '#D8404A', k = 1) => { const g = G(), M = pm(c, { roughness: .85 }), R = dull(red); slab(g, shape([[-.13, .36], [-.34, .26], [-.5, -.3], [-.35, -.35], [-.25, .0], [-.25, -.24], [-.3, -.62], [.3, -.62], [.25, -.24], [.25, .0], [.35, -.35], [.5, -.3], [.34, .26], [.13, .36]]), .1, M, 0, 0, 0, .035); bx(g, .3, .12, .2, R, 0, .33, .0, .03); slab(g, shape([[-.14, .3], [.14, .3], [.1, -.16], [-.1, -.16]]), .03, '#FFF6E3', 0, 0, .085, .01); [-1, 1].forEach(q => { for (let i = 0; i < 4; i++) ball(g, .022, GOLD, q * (.105 - i * .006), .22 - i * .115, .115); const s = bx(g, .2, .045, .19, GOLD, q * .27, .27, 0, .02); s.rotation.z = -q * .32; for (let i = 0; i < 5; i++) bx(g, .018, .07, .02, GOLD, q * (.29 + i * .014), .185 - i * .008, .03 - i * .04, .004); const f = bx(g, .17, .1, .17, R, q * .425, -.36, 0, .02); f.rotation.z = q * .28; }); g.scale.setScalar(k); return g; };
export const dummyW = (o, h = 1.45) => { const g = G(), W = DARKW(); cyl(g, .035, .035, h, W, 0, 0, 0); [0, 1, 2].forEach(i => { const a = i * 2.094 + .5; rod(g, [0, .22, 0], [cos(a) * .34, .02, sin(a) * .34], .026, W); }); ball(g, .07, W, 0, h + .43, 0); o.position.set(0, h, .0); g.add(o); return g; };
export const scissorsB = (k = 1) => { const g = G(); [-1, 1].forEach(q => { const b = slab(g, shape([[-.035, 0], [.035, 0], [.012, .52], [0, .56]]), .016, STEEL, 0, 0, q * .012, .004); b.rotation.z = q * .24; const h = torus(g, .085, .022, '#2B3238', q * .1, -.2, q * .012); h.scale.y = 1.25; rod(g, [0, 0, q * .012], [q * .055, -.11, q * .012], .02, '#2B3238'); }); ball(g, .025, GOLD, 0, 0, .025); g.scale.setScalar(k); return g; };

// America, 1930: the telephone exchange and the new telephone, with its dial
export const switchboard = (w = 6.6, h = 2.5) => {
  const g = G(), W = WOOD('#9A5F34', '#6E3F20'), B = '#24303A'; bx(g, w, h, .5, W, 0, 0, 0, .03); bx(g, w + .16, .14, .62, W, 0, h, 0, .03); bx(g, w - .2, h - 1.2, .06, B, 0, 1.08, .25, .02); bx(g, w, .1, .82, W, 0, .92, .5, .03); bx(g, w - .1, .7, .06, W, 0, .16, .3, .02);
  const n = Math.round((w - .4) / .115), m = Math.round((h - 1.45) / .125), H = new THREE.CylinderGeometry(.026, .026, .02, 14), L = [glow('#FFD166', 1.5), '#C9A15A', '#8A6A3A'];
  for (let i = 0; i < n; i++) for (let j = 0; j < m; j++) add(g, H, (i * 7 + j * 13) % 17 === 0 ? L[0] : L[1], -w / 2 + .26 + i * .115, 1.2 + j * .125, .285, PI / 2); const sec = Math.round(w / 1.65); for (let i = 1; i < sec; i++) bx(g, .07, h - 1.1, .1, W, -w / 2 + i * w / sec, 1.04, .26, .01);
  const cs = ['#E2473C', '#2FA98C', '#F6B73C', '#4E8FD6']; for (let i = 0; i < Math.round(w * 2.7); i++) { const x = -w / 2 + .3 + (i + .5) * (w - .6) / Math.round(w * 2.7), c = cs[i % 4]; cyl(g, .022, .028, .13, GOLD, x, 1.02, .62); if (i % 3 !== 1) { const X = x + (rnd() - .5) * .8, Y = 1.28 + rnd() * (h - 1.75); tube(g, [[x, 1.0, .72], [x * .7 + X * .3, 1.18, .8], [X, Y - .14, .52], [X, Y, .33]], .014, shiny(c), 30); const p = cyl(g, .024, .024, .1, GOLD, 0, 0, 0); p.rotation.x = PI / 2; p.position.set(X, Y, .33); } } return g;
};
export const dialPhone = (k = 1, c = '#1F262C') => {
  const g = G(), M = pm(c, { roughness: .16, clearcoat: 1 }); lathe(g, [[0, 0], [.42, 0], [.44, .05], [.4, .12], [.27, .3], [.2, .42], [0, .44]], M); { const d = G(); cyl(d, .24, .25, .035, '#F4EEDF', 0, 0, 0); cyl(d, .235, .235, .02, STEEL, 0, .034, 0); for (let i = 0; i < 10; i++) { const a = -.5 + i * .52; cyl(d, .034, .034, .012, '#FFFDF6', cos(a) * .165, .05, sin(a) * .165); cyl(d, .012, .012, .006, '#1F262C', cos(a) * .165, .062, sin(a) * .165); } cyl(d, .085, .085, .02, '#F4EEDF', 0, .05, 0); d.position.set(0, .2, .27); d.rotation.x = .98; g.add(d); }
  [-1, 1].forEach(q => { rod(g, [q * .12, .4, 0], [q * .2, .56, 0], .035, M); ball(g, .04, M, q * .2, .57, .05); }); tube(g, [[-.42, .6, .02], [-.22, .7, 0], [.22, .7, 0], [.42, .6, .02]], .05, M, 30); [-1, 1].forEach(q => { const e = lathe(g, [[0, 0], [.14, 0], [.15, .04], [.1, .12], [0, .14]], M, 0, 0, 0, 40); e.position.set(q * .44, .48, .03); }); tube(g, [[-.44, .5, 0], [-.7, .22, .1], [-.62, .02, .22], [-.3, .02, -.3]], .018, '#6A4030', 40); g.scale.setScalar(k); return g;
};

// England, 1812: a cottage at night with its window lit and the machine inside, and the hammer of those who broke them
export const cottage = (inside = null, w = 5.4, h = 2.55) => {
  const g = G(), S = dull('#CDB993'), K = WOOD('#6E4A2E', '#4A2F1C'), T = dull('#C4924C'), ww = 2.6, wh = 1.9, wy = .42, wx = -.95, L = wx - ww / 2, R = wx + ww / 2;
  bx(g, L + w / 2, h, .3, S, (L - w / 2) / 2, 0, 0, .02); bx(g, w / 2 - R, h, .3, S, (R + w / 2) / 2, 0, 0, .02); bx(g, ww, wy, .3, S, wx, 0, 0, .01); bx(g, ww, h - wy - wh, .3, S, wx, wy + wh, 0, .01);
  [[-2.5, .3], [-2.42, .95], [-2.52, 1.6], [-2.4, 2.15], [.55, .5], [.72, 1.3], [.5, 2.0], [2.5, .4], [2.42, 1.15], [2.52, 1.85], [-1.7, .16], [-.6, .14], [.1, .16]].forEach(([x, y], i) => bx(g, .34 + i % 3 * .06, .17, .03, i % 2 ? '#B59F78' : '#DCCBA6', x, y, .15, .012));
  // the room, warm with the light of the lamp
  plane(g, 3.6, 3, glow('#FFD08A', .85), wx, 1.4, -1.9); [-1, 1].forEach(k => plane(g, 2, 3, dull('#E9B873'), wx + k * 1.6, 1.4, -.95, 0, -k * PI / 2)); bx(g, 3.4, .08, 1.9, WOOD('#A8703C', '#7A4E2A'), wx, .02, -1.0, .01); if (inside) { inside.position.set(wx, .1, -1.05); g.add(inside); }
  bx(g, ww + .24, .13, .42, K, wx, wy - .1, .04, .02); bx(g, ww + .24, .13, .36, K, wx, wy + wh, .04, .02); [-1, 1].forEach(k => bx(g, .12, wh + .1, .36, K, wx + k * (ww / 2 + .04), wy, .04, .02)); [-1, 1].forEach(k => bx(g, .05, wh, .08, K, wx + k * ww / 6, wy, .06, .008)); bx(g, ww, .05, .08, K, wx, wy + wh * .52, .06, .008);
  bx(g, 1.12, 1.95, .12, K, 1.62, 0, .12, .02); bx(g, .92, 1.84, .1, WOOD('#4F7A62', '#3A5C49'), 1.62, 0, .18, .02); ball(g, .045, GOLD, 1.95, .92, .26); bx(g, 1.3, .1, .6, '#B7A27C', 1.62, 0, .5, .02);
  // the roof of straw and the chimney
  { const r = G(); bx(r, w + .7, .4, 2.5, T, 0, 0, -1.25, .17); for (let j = 0; j < 4; j++) for (let i = 0; i < 46; i++) { const x = -w / 2 - .27 + i * (w + .54) / 45 + (rnd() - .5) * .06, l = .62 + rnd() * .12, b = bx(r, .1, .05, l, ['#D9AC63', '#C9964C', '#E2BA76'][Math.floor(rnd() * 3)], x, .39 + j * .012, -.36 - j * .6, .02); b.rotation.y = (rnd() - .5) * .12; } bx(r, w + .74, .2, .3, '#A97C40', 0, .4, -2.42, .07); r.position.set(0, h - .16, .62); r.rotation.x = .72; g.add(r); }
  bx(g, .62, 1.5, .5, '#A9745A', 1.75, h + .95, -1.1, .03); bx(g, .74, .14, .62, '#8E5D47', 1.75, h + 2.38, -1.1, .03); return g;
};
export const hammerB = (k = 1) => { const g = G(); rod(g, [0, -.16, 0], [0, 1.0, 0], .034, WOOD('#B9814A', '#8A5A2E')); bx(g, .5, .24, .24, shiny('#6A757E', { metalness: .65, roughness: .3 }), 0, .92, 0, .035); g.scale.setScalar(k); return g; };

// India, 1924: a village house with a tiled roof, and the wheel that spins cotton (the wheel on the left, the spindle on the right)
export const houseI = (w = 5, h = 1.95) => {
  const g = G(), M = dull('#FFF4DF'), T = dull('#DB6E45'), W = WOOD('#9A5F34', '#6E3F20'), B = WOOD('#3F93B8', '#2F7292'); bx(g, w + .7, .2, 3.7, '#E6C49A', 0, 0, .1, .04); bx(g, w, h, 2.2, M, 0, .2, -.6, .04);
  bx(g, 1.0, 1.5, .08, B, 0, .2, .52, .02); bx(g, 1.16, .1, .1, W, 0, 1.7, .53, .01); [-1, 1].forEach(k => { bx(g, .84, .78, .06, W, k * w * .32, .78, .5, .02); [-1, 1].forEach(q => bx(g, .34, .66, .07, B, k * w * .32 + q * .185, .84, .53, .015)); });
  { const r = G(), l = 2.75; bx(r, w + 1, .08, l, T, 0, 0, l / 2, .02); const n = Math.round((w + 1) / .24); for (let i = 0; i <= n; i++) rod(r, [-(w + 1) / 2 + i * (w + 1) / n, .09, .02], [-(w + 1) / 2 + i * (w + 1) / n, .09, l], .07, i % 2 ? T : dull('#C95F38')); r.position.set(0, h + 1.22, -.65); r.rotation.x = .44; g.add(r); } { const c = add(g, new THREE.CylinderGeometry(.1, .1, w + 1, 20), T, 0, h + 1.3, -.65); c.rotation.z = PI / 2; }
  [-1, -.4, .4, 1].forEach(k => { cyl(g, .065, .075, 1.86, W, k * (w / 2 + .08), .2, 1.62); bx(g, .24, .1, .24, W, k * (w / 2 + .08), .2, 1.62, .01); }); bx(g, w + .5, .1, .12, W, 0, 2.02, 1.62, .02); return g;
};
export const charkha = () => {
  const g = G(), W = WOOD('#C07A3E', '#8E5226'), K = DARKW(), C = '#FFFDF6', R = .47, x = -.46, y = .64; bx(g, 1.9, .09, .2, W, .06, .05, 0, .02); bx(g, .16, .1, .74, K, x, 0, 0, .02); bx(g, .14, .1, .52, K, .86, 0, 0, .02); [-1, 1].forEach(k => bx(g, .09, .7, .06, W, x, .08, k * .17, .015));
  { const w = G(); [-1, 1].forEach(k => { torus(w, R, .025, W, 0, 0, k * .08); for (let i = 0; i < 4; i++) { const a = i * PI / 4 + (k > 0 ? .1 : .49); rod(w, [-cos(a) * R, -sin(a) * R, k * .08], [cos(a) * R, sin(a) * R, k * .08], .015, W); } }); for (let i = 0; i < 18; i++) { const a = i * PI / 9, b = a + PI / 18; rod(w, [cos(a) * R, sin(a) * R, -.08], [cos(b) * R, sin(b) * R, .08], .006, C); }
    add(w, new THREE.CylinderGeometry(.07, .07, .3, 28), K, 0, 0, 0, PI / 2); rod(w, [0, 0, .1], [0, 0, .27], .022, K); rod(w, [0, 0, .26], [-.17, .1, .26], .02, K); rod(w, [-.17, .1, .25], [-.17, .1, .4], .024, W); w.position.set(x, y, 0); g.add(w); }
  [-1, 1].forEach(k => bx(g, .06, .36, .05, W, .86, .08, k * .13, .01)); rod(g, [.86, .4, -.18], [.86, .4, .46], .012, STEEL); { const c = add(g, new THREE.ConeGeometry(.075, .3, 28), dull(C), .86, .4, .3); c.rotation.x = PI / 2; }
  tube(g, [[x, y + R + .015, 0], [.86, .425, 0]], .007, C, 4); tube(g, [[x, y - R - .015, 0], [.86, .375, 0]], .007, C, 4); return g;
};
