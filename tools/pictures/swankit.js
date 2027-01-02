// Pieces for «Did you see it coming?»: a turkey, swans, a rhino that charges, a farmhouse with the table laid, the first computer of a house, a home-made camera, buckets of roses
import { THREE, G, cyl, ball, torus, put, rnd, add, bx, pm, glow, tex, plane, slab, shape, screen, GOLD, STEEL, WOOD } from './k2.js';
import { ell, cap, U, mesh } from './sdf.js';
import { tube, rod, soft, shiny, dull, lathe } from './pkit.js';
const PI = Math.PI, { sin, cos } = Math;

// ---- the animals look at +x
export const turkey = () => {
  const g = G(), B = pm('#7A4729', { roughness: .62, clearcoat: .2 }), D = pm('#432617', { roughness: .65 }), N = pm('#8DB6D6', { roughness: .5 }), R = shiny('#E2392F', { roughness: .32 }), O = shiny('#F2A33A'), T = pm('#F6E6C6', { roughness: .7 }), L = pm('#B9743F', { roughness: .6 });
  // the fan, in two rows; each feather ends in a dark band and a light edge
  const F = G(), row = (n, span, len, w, m, x) => { for (let i = 0; i < n; i++) { const a = -span + 2 * span * i / (n - 1), q = (d, c, h, k = 1, y = 0) => { const o = ball(F, 1, c, x + y, cos(a) * d, sin(a) * d, .035, h, w * k); o.rotation.x = a; }; q(len * .55, m, len * .46); q(len * .86, D, len * .17, 1.03, .012); q(len * .965, T, len * .085, .92, .02); } };
  row(15, 1.95, 1.22, .155, B, 0); row(11, 1.75, .86, .15, L, .07); F.position.set(-.38, 1.0, 0); F.rotation.z = .16; g.add(F);
  soft(g, U(.15, ell(.02, .9, 0, .6, .54, .52), cap([.3, 1.04, 0], [.5, 1.46, 0], .3, .15)), [-.8, .25, -.7], [.95, 1.75, .7], .024, B);
  soft(g, U(.07, cap([.48, 1.36, 0], [.57, 1.76, 0], .135, .105), ell(.62, 1.9, 0, .185, .17, .16)), [.25, 1.15, -.3], [.95, 2.15, .3], .014, N);
  // scales of the breast, and the wings
  for (let i = 0; i < 16; i++) { const a = -1.05 + (i % 4) * .7 + (Math.floor(i / 4) % 2) * .35, y = .62 + Math.floor(i / 4) * .2; const o = ball(g, .1, pm('#8C5533', { roughness: .65 }), .05 + cos(a) * .5, y, sin(a) * .46, .32, .8, 1); o.rotation.y = -a; }
  [-1, 1].forEach(k => { for (let i = 0; i < 4; i++) { const w = ball(g, 1, i % 2 ? L : D, -.16 - i * .07, .98 - i * .1, k * (.49 - i * .012), .36 - i * .02, .1, .055); w.rotation.z = .28; }
    ball(g, .052, '#FFFFFF', .73, 1.96, k * .11); ball(g, .03, '#1B2530', .768, 1.965, k * .125);
    rod(g, [k * .1 + .04, .06, k * .16], [k * .08, .52, k * .16], .042, O); [-.45, 0, .45].forEach(a => rod(g, [k * .1 + .04, .05, k * .16], [k * .1 + .04 + cos(a) * .24, .03, k * .16 + sin(a) * .24], .031, O)); });
  const b = add(g, new THREE.ConeGeometry(.085, .24, 24), O, .87, 1.87, 0, 0, 0, -PI / 2 - .2); b.scale.set(1, 1, .85);
  soft(g, U(.05, ell(.73, 1.68, 0, .06, .1, .055), ell(.69, 1.5, 0, .08, .13, .075)), [.5, 1.3, -.2], [.9, 1.85, .2], .012, R); tube(g, [[.72, 2.02, 0], [.84, 2.01, .03], [.93, 1.9, .06], [.92, 1.72, .07]], .036, R, 24); ball(g, .045, R, .92, 1.71, .07);
  return g;
};

// a swan on the water: y = 0 is the surface
const lin = c => new THREE.Color(c).toArray();
export const swan = (black = false) => {
  const g = G(), M = pm(black ? '#20262F' : '#F4F6FA', { roughness: black ? .38 : .7, clearcoat: black ? .45 : 0, clearcoatRoughness: .4 }), S = pm(black ? '#39424F' : '#D3DDE9', { roughness: .65, clearcoat: black ? .3 : 0 }), K = pm('#1B2027', { roughness: .35 });
  soft(g, U(.16, ell(-.04, .2, 0, .84, .37, .46), ell(.48, .28, 0, .37, .36, .37), cap([-.55, .34, 0], [-1.04, .64, 0], .2, .045)), [-1.25, -.25, -.65], [1.05, .9, .65], .024, M);
  // the neck: one curve, thick at the breast and thin under the head
  const c = new THREE.CatmullRomCurve3([[.52, .34], [.8, .52], [.92, .78], [.84, 1.05], [.72, 1.3], [.74, 1.52], [.92, 1.64]].map(([x, y]) => new THREE.Vector3(x, y, 0))), P = c.getPoints(26).map(p => p.toArray()), r = i => .098 + .15 * (1 - i / 26) ** 2.6;
  soft(g, U(.05, ...P.slice(1).map((p, i) => cap(P[i], p, r(i), r(i + 1))), ell(1.0, 1.635, 0, .18, .135, .125)), [.2, .05, -.4], [1.25, 1.85, .4], .016, M);
  // the wings, a little open, with their long feathers
  [-1, 1].forEach(k => {
    const w = ball(g, 1, M, -.06, .5, k * .37, .6, .29, .13); w.rotation.set(k * .18, 0, -.16);
    for (let i = 0; i < 5; i++) { const f = ball(g, 1, i % 2 ? S : M, -.5 - i * .045, .38 + i * .115, k * (.4 - i * .028), .46 - i * .025, .085, .045); f.rotation.set(k * .1, k * .1, -.12 - i * .1); }
    if (black) [0, 1].forEach(i => { const f = ball(g, 1, '#F7F8FA', -.66 - i * .03, .23 + i * .09, k * (.4 - i * .01), .3, .05, .035); f.rotation.z = -.16; });
    ball(g, .038, '#FFFFFF', 1.055, 1.7, k * .1); ball(g, .024, black ? '#C22A22' : '#1B2530', 1.078, 1.703, k * .116);
  });
  // the beak: orange with its black knob, or red with a white band
  const A = lin(black ? '#E5281F' : '#F4831A'), B = lin('#FFFFFF'), D = lin('#1B2027');
  add(g, mesh((x, y, z) => cap([1.1, 1.625, 0], [1.4, 1.505, 0], .088, .038)(x, y, z * .92), [.95, 1.35, -.16], [1.5, 1.8, .16], .008, (x, y) => black ? (x > 1.3 && x < 1.36 ? B : A) : (x > 1.405 || x < 1.145 ? D : A)), new THREE.MeshPhysicalMaterial({ vertexColors: true, color: '#ffffff', roughness: .28, clearcoat: .6 }));
  if (!black) ball(g, .05, K, 1.16, 1.685, 0, 1.1, .85, .85);
  return g;
};
// the rings a swan leaves on the water
export const ripples = (n = 3, r = 1.15) => { const g = G(); for (let i = 0; i < n; i++) { const t = torus(g, r + i * .34, .012 - i * .002, pm('#FFFFFF', { roughness: .3, transparent: true, opacity: .55 - i * .14 }), 0, .012, 0, PI / 2); t.scale.set(1, .55, 1); } return g; };

// a horn: a cone that bends
const horn = (g, x, y, L, r, lean, m) => { let a = [x, y, 0]; const n = 14; for (let i = 1; i <= n; i++) { const t = i / n, b = [x + lean * L * (t * .9 - t * t * .75), y + L * t, 0]; rod(g, a, b, r * (1 - (i - 1) / n) ** .8 + .004, m, r * (1 - t) ** .8 + .004); a = b; } };
export const rhino = (run = true, c = '#8C98A4') => {
  const g = G(), M = pm(c, { roughness: .7, clearcoat: .12 }), D = pm(new THREE.Color(c).multiplyScalar(.72).getStyle(), { roughness: .8 }), H = pm('#F3EAD3', { roughness: .35, clearcoat: .4 }), t = run ? .1 : 0;
  // where the legs start and where they stand: in the gallop two go forward and two push back
  const legs = run ? [[.62, .27, 1.22, .36], [.55, -.27, .78, .16], [-.66, .28, -1.3, .42], [-.6, -.28, -.86, .16]] : [[.6, .28, .62, .18], [.6, -.28, .62, .18], [-.64, .28, -.62, .18], [-.64, -.28, -.62, .18]];
  const f = U(.17, ell(-.05, 1.2 + t, 0, .98, .58, .56), ell(.46, 1.34 + t, 0, .52, .56, .5), ell(-.66, 1.18 + t, 0, .5, .56, .53), cap([.84, 1.26 + t, 0], [1.34, 1.02 + t, 0], .42, .31), ell(1.62, .9 + t, 0, .32, .25, .27), cap([-1.05, 1.4 + t, 0], [-1.42, run ? 1.62 : 1.0, 0], .06, .035), ...legs.map(([x, z, X, y]) => cap([x, .92 + t, z], [X, y, z], .24, .17))), fold = (x, y, x0, w, d) => d * Math.exp(-(((x - x0 - .05 * sin(y * 3)) / w) ** 2)) * Math.min(1, Math.max(0, (y - .72 - t) * 5));
  soft(g, (x, y, z) => f(x, y, z) + fold(x, y, .2, .034, .05) + fold(x, y, -.36, .034, .05) + fold(x, y, .93, .03, .032) + fold(x, y, 1.04, .03, .026), [-1.62, -.06, -.72], [2.05, 2.12, .72], .03, M);
  legs.forEach(([, z, X, y]) => [-1, 0, 1].forEach(q => ball(g, .058, '#EFE7D6', X + .145 - Math.abs(q) * .035, y - .1, z + q * .085, .8, .85, .85)));
  horn(g, 1.7, 1.1 + t, .78, .15, .62, H); horn(g, 1.36, 1.28 + t, .36, .11, .3, H);
  [-1, 1].forEach(k => {
    const e = G(); ball(e, 1, M, 0, 0, 0, .1, .2, .07); ball(e, 1, pm('#E9B7B5', { roughness: .8 }), .035, -.01, k * .03, .07, .15, .05); e.position.set(.98, 1.82 + t, k * .29); e.rotation.set(k * .35, -k * .55, -.25); g.add(e);
    ball(g, .082, '#FFFFFF', 1.3, 1.25 + t, k * .275); ball(g, .046, '#1B2530', 1.348, 1.245 + t, k * .315); rod(g, [1.2, 1.385 + t, k * .31], [1.42, 1.315 + t, k * .315], .032, D);
    ball(g, .034, '#3A434C', 1.87, .96 + t, k * .13, .8, 1, 1); tube(g, [[1.86, .78 + t, k * .1], [1.68, .74 + t, k * .24], [1.45, .8 + t, k * .29]], .014, D, 20);
  });
  return g;
};
export const dust = (s, x, z, k = 1, c = '#E8DCC4') => [[0, .18, .26], [-.32, .14, .2], [.28, .12, .17], [-.06, .38, .16], [-.58, .1, .12]].forEach(([a, y, r], i) => ball(s, r * k, pm(c, { roughness: 1 }), x + a * k, y * k, z + (i % 2 ? .12 : -.08) * k, 1, .86, 1));

// ---- things
export const bowlCorn = (k = 1) => { const g = G(); lathe(g, [[0, 0], [.2, 0], [.22, .03], [.4, .24], [.46, .36], [.43, .37], [.36, .26], [0, .16]], shiny('#D9663F', { roughness: .4 }), 0, 0, 0, 60); const a = pm('#FFC928', { roughness: .35, clearcoat: .4 }), b = pm('#FFB114', { roughness: .35, clearcoat: .4 }); for (let i = 0; i < 150; i++) { const r = .4 * Math.sqrt(rnd()), q = rnd() * 6.283; const o = ball(g, .038, i % 3 ? a : b, cos(q) * r, .33 + .12 * (1 - (r / .4) ** 2) + rnd() * .02, sin(q) * r, 1, .8, .85); o.rotation.set(rnd() * 3, rnd() * 3, 0); } g.scale.setScalar(k); return g; };
// a fence of wooden posts along x
export const fenceW = (n = 8, w = 1.5, c = '#C49263') => { const g = G(), W = WOOD(c, '#9A6A40'); for (let i = 0; i <= n; i++) bx(g, .14, 1.05, .12, W, i * w, 0, 0, .03); [.42, .8].forEach(y => bx(g, n * w, .11, .06, W, n * w / 2, y, .07, .02)); return g; };
// a farmhouse without its front glass: inside, the table is laid for a big dinner
export const feast = (w = 6.4, h = 3.1, d = 2.6) => {
  const g = G(), W = '#FFF1D6', y0 = .5, oh = 1.95, ow = w - 1.1, CH = WOOD('#B97F4C', '#8F5E34'); bx(g, w, .2, d, '#C98A52', 0, 0, 0, .02); bx(g, w, h, .12, glow('#FFE6BE', .3), 0, 0, -d / 2 + .06, .01); bx(g, 1.5, .95, .05, '#C98A52', 0, 1.62, -d / 2 + .16, .02); bx(g, 1.34, .79, .06, '#8FC7E8', 0, 1.7, -d / 2 + .165, .01); ball(g, .5, '#7CC46B', -.25, 1.66, -d / 2 + .17, .8, .6, .06); [-1, 1].forEach(k => bx(g, .14, h, d, W, k * (w / 2 - .07), 0, 0, .01));
  bx(g, w, y0, .16, W, 0, 0, d / 2, .01); bx(g, w, h - y0 - oh, .16, W, 0, y0 + oh, d / 2, .01); [-1, 1].forEach(k => { bx(g, (w - ow) / 2, oh, .16, W, k * (ow / 2 + (w - ow) / 4), y0, d / 2, .01); bx(g, .14, oh + .1, .24, '#FFFFFF', k * ow / 2, y0 - .05, d / 2 + .02, .02); }); [y0 - .1, y0 + oh].forEach(y => bx(g, ow + .3, .13, .26, '#FFFFFF', 0, y, d / 2 + .03, .02));
  { const r = slab(g, shape([[-d / 2 - .42, 0], [d / 2 + .42, 0], [0, 1.15]]), w + .7, '#D8584A', 0, 0, 0, .02); r.geometry.computeBoundingBox(); const q = r.geometry.boundingBox; r.geometry.translate(0, 0, -(q.min.z + q.max.z) / 2); r.position.set(0, h, 0); r.rotation.y = PI / 2; } bx(g, .5, 1.3, .5, '#B9604A', w * .3, h + .5, -.1, .03);
  // the table
  bx(g, ow - .3, .06, .95, '#FFFFFF', 0, 1.0, .2, .02); bx(g, ow - .28, .42, .97, '#FFFFFF', 0, .6, .2, .02); bx(g, ow - .3, .065, .3, '#E2473C', 0, 1.0, .2, .01);
  for (let i = 0; i < 6; i++) { const x = -(ow - 1.0) / 2 + i * (ow - 1.0) / 5; if (Math.abs(x) > .7) { const p = G(); cyl(p, .24, .18, .03, '#DCEBF5', 0, 0, 0, undefined, 48); cyl(p, .17, .13, .016, '#FFFFFF', 0, .03, 0, undefined, 48); p.position.set(x, 1.07, .42); p.rotation.x = .5; g.add(p); lathe(g, [[0, 0], [.045, 0], [.008, .02], [.008, .1], [.045, .15], [.05, .24], [.045, .24], [.038, .15], [0, .12]].map(q => q.map(v => v * 1.7)), pm('#C63A45', { roughness: .1, clearcoat: 1 }), x + .34, 1.065, .15, 24); } [-.24, .24].forEach(q => bx(g, .06, .62, .06, CH, x + q, 1.02, -.5, .02)); [1.2, 1.38, 1.56].forEach(y => bx(g, .5, .1, .05, CH, x, y, -.5, .02)); }
  // an empty dish in the middle, the big knife and fork beside it, and two candles
  { const p = cyl(g, .5, .42, .04, pm('#E6EEF2', { metalness: .6, roughness: .25 }), 0, 1.065, .28, undefined, 64); p.scale.z = .62; torus(g, .47, .022, STEEL, 0, 1.11, .28, PI / 2).scale.set(1, .62, 1); } [-1, 1].forEach(k => { cyl(g, .035, .035, .42, '#FFF6E0', k * .72, 1.065, .1); const f = ball(g, .045, glow('#FFB53C', 2.6), k * .72, 1.55, .1, .8, 1.7, .8); });
  return g;
};
// the machine that reads cards: its screen shows a cross or a tick
export const cardMachine = (ok = false, k = 1) => { const g = G(); bx(g, .5, .92, .14, pm('#33414B', { roughness: .35, clearcoat: .4 }), 0, 0, 0, .07); bx(g, .46, .1, .2, '#22303A', 0, .86, -.02, .04); plane(g, .4, .34, screen((c, w, h) => { c.fillStyle = ok ? '#DFF7EC' : '#FFE9E6'; c.fillRect(0, 0, w, h); c.strokeStyle = ok ? '#1FA36C' : '#E02B24'; c.lineWidth = h * .17; c.lineCap = 'round'; c.beginPath(); if (ok) { c.moveTo(w * .3, h * .52); c.lineTo(w * .45, h * .72); c.lineTo(w * .72, h * .28); } else { c.moveTo(w * .33, h * .22); c.lineTo(w * .67, h * .78); c.moveTo(w * .67, h * .22); c.lineTo(w * .33, h * .78); } c.stroke(); }, 400, 340, .9), 0, .64, .073); for (let i = 0; i < 12; i++) bx(g, .095, .055, .02, i === 9 ? '#EF5A5A' : i === 11 ? '#4FC38A' : '#E9EEF1', -.125 + (i % 3) * .125, .34 - Math.floor(i / 3) * .085, .075, .012); g.scale.setScalar(k); return g; };
// a bicycle's chain that has come off
export const chainOff = g => { const M = pm('#3A434A', { roughness: .4, metalness: .5 }); const P = [[-.5, .33, .07], [-.34, .24, .09], [-.22, .06, .12], [-.06, .025, .16], [.1, .03, .2], [.16, .02, .1], [.02, .1, .09], [-.06, .27, .07]]; const c = new THREE.CatmullRomCurve3(P.map(p => new THREE.Vector3(...p))); for (let i = 0; i < 46; i++) { const t = i / 45, p = c.getPoint(t), q = c.getTangent(t), o = bx(g, .05, .026, i % 2 ? .016 : .028, M, 0, 0, 0, .008); o.position.copy(p); o.quaternion.setFromUnitVectors(new THREE.Vector3(1, 0, 0), q); } return g; };
// the first computer of a house
export const oldPC = draw => {
  const g = G(), C = pm('#E8DFC8', { roughness: .6 }), E = pm('#CDC3A8', { roughness: .7 }); bx(g, 1.5, .26, 1.1, C, 0, 0, 0, .04); [0, 1].forEach(i => bx(g, .42, .05, .02, '#4A4F55', .38, .07 + i * .09, .56, .006)); ball(g, .025, glow('#4FE38A', 2), -.6, .13, .56);
  bx(g, .8, .08, .6, E, 0, .26, 0, .03); bx(g, 1.32, 1.1, .5, C, 0, .34, .2, .08); { const b = add(g, new THREE.CylinderGeometry(.42, .78, .6, 4, 1), C, 0, .89, -.32, 0, PI / 4); b.rotation.set(-PI / 2, 0, 0); b.rotateY(PI / 4); } bx(g, 1.1, .84, .02, '#3A3F44', 0, .5, .452, .06);
  const e = new THREE.PlaneGeometry(1.0, .75, 20, 16), p = e.attributes.position; for (let i = 0; i < p.count; i++) p.setZ(i, .05 * (1 - (p.getX(i) / .5) ** 2) * (1 - (p.getY(i) / .375) ** 2)); e.computeVertexNormals(); add(g, e, screen(draw, 640, 480, .95), 0, .92, .468);
  const k = G(); bx(k, 1.4, .07, .5, C, 0, 0, 0, .02); for (let r = 0; r < 4; r++) for (let i = 0; i < 13; i++) bx(k, .078, .035, .078, r === 3 && i > 3 && i < 9 ? E : '#FFFDF4', -.58 + i * .0965, .065, -.15 + r * .1, .012); k.rotation.x = .07; k.position.set(0, .02, .95); g.add(k);
  const m = ball(g, .1, C, .95, .05, .95, .8, .5, 1.25); tube(g, [[.95, .07, .84], [1.0, .05, .55], [.8, .05, .3]], .014, E, 20); return g;
};
// the first digital camera, made at home from pieces: a lens, a tape recorder and boards full of wires
export const homeCam = () => {
  const g = G(), M = pm('#5F86A8', { roughness: .45, clearcoat: .3 }), A = pm('#D9E0E4', { roughness: .3, metalness: .5 }), K = pm('#22292F', { roughness: .35, clearcoat: .5 });
  bx(g, 1.3, .62, .8, M, 0, .5, 0, .05); [[-.6, .36], [.6, .36], [-.6, -.36], [.6, -.36]].forEach(([x, z]) => bx(g, .06, .52, .06, A, x, 0, z, .01)); bx(g, 1.3, .05, .8, A, 0, 0, 0, .01);
  [0, 1, 2].forEach(i => { bx(g, 1.12, .03, .66, '#2F9E5B', 0, .12 + i * .13, 0, .005); for (let q = 0; q < 7; q++) bx(g, .11, .05, .08, ['#22292F', '#F2B82E', '#22292F', '#E2473C'][(q + i) % 4], -.46 + q * .155, .145 + i * .13, .26, .008); });
  [['#E2473C', -.3], ['#F6C23C', -.1], ['#4E8FD6', .12], ['#FFFFFF', .3]].forEach(([c, x], i) => tube(g, [[x, .2, .36], [x + .05, .3, .52], [x - .06, .46, .5], [x + .04, .58, .41]], .016, shiny(c), 24));
  // the lens, in front, and the tape at the side
  [[.34, .2, .1], [.3, .16, .24], [.25, .12, .36]].forEach(([r, h, z]) => { const c = cyl(g, r, r, h, K, 0, 0, 0, undefined, 56); c.rotation.x = PI / 2; c.position.set(-.16, .82, .4 + z); }); { const l = ball(g, .2, pm('#3F7FD6', { roughness: .03, clearcoat: 1 }), -.16, .82, .8, 1, 1, .3); ball(g, .045, '#FFFFFF', -.22, .89, .86); torus(g, .3, .018, GOLD, -.16, .82, .735); }
  const t = G(); bx(t, .1, .46, .62, K, 0, 0, 0, .03); bx(t, .02, .26, .44, '#F4E8C8', .055, .1, 0, .01); [-.11, .11].forEach(z => { const r = cyl(t, .055, .055, .02, '#22292F', 0, 0, 0); r.rotation.z = PI / 2; r.position.set(.07, .23, z); }); t.position.set(.7, .56, 0); g.add(t);
  bx(g, .5, .1, .18, A, -.1, 1.18, -.1, .04); [-.3, .1].forEach(x => bx(g, .05, .1, .1, A, x, 1.1, -.1, .01)); ball(g, .055, shiny('#E2392F'), .42, 1.14, .2, 1, .7, 1); return g;
};
// boxes and rolls of film, in piles
export const films = (n = 5, c = '#FFC21F', d = '#E2392F') => { const g = G(); for (let r = 0; r < n; r++) for (let i = 0; i < n - r; i++) { const x = (i - (n - r - 1) / 2) * .4, y = r * .29; bx(g, .37, .28, .28, c, x, y, 0, .015); bx(g, .374, .07, .284, d, x, y + .05, 0, .01); const k = cyl(g, .06, .06, .01, '#22292F', 0, 0, 0); k.rotation.x = PI / 2; k.position.set(x, y + .195, .142); } return g; };
export const filmRoll = (c = '#FFC21F') => { const g = G(); cyl(g, .13, .13, .28, c, 0, .02, 0, undefined, 40); [0, .3].forEach(y => cyl(g, .145, .145, .03, '#3A434A', 0, y, 0, undefined, 40)); cyl(g, .05, .05, .07, '#3A434A', 0, .33, 0); const p = new THREE.PlaneGeometry(.5, .24, 20, 1), q = p.attributes.position; for (let i = 0; i < q.count; i++) q.setZ(i, .05 * sin(q.getX(i) * 7)); p.computeVertexNormals(); add(g, p, pm('#6B4A35', { roughness: .3, side: 2 }), .37, .17, .08); return g; };
// a rose, and a bucket full of them
const rose = (g, x, y, z, r, c) => { const m = pm(c, { roughness: .55, clearcoat: .15 }), d = pm(new THREE.Color(c).multiplyScalar(.8).getStyle(), { roughness: .6 }); ball(g, r * .62, d, x, y + r * .25, z, 1, 1.05, 1); for (let i = 0; i < 8; i++) { const a = i * 2.4, q = i < 3 ? .3 : .62; const p = ball(g, r * (i < 3 ? .5 : .62), i % 2 ? m : d, x + cos(a) * r * q, y + (i < 3 ? r * .3 : 0), z + sin(a) * r * q, .5, .85, .95); p.rotation.y = -a; p.rotation.z = -.25; } };
export const roseBucket = (c = '#E2304A', k = 1, b = '#7FB7D6', seed = 0) => { const g = G(), S = '#3E9A55'; lathe(g, [[0, 0], [.27, 0], [.38, .58], [.4, .6], [.38, .62], [.34, .58], [.24, .05], [0, .05]], pm(b, { roughness: .35, clearcoat: .4 }), 0, 0, 0, 50); torus(g, .385, .02, '#FFFFFF', 0, .6, 0, PI / 2); for (let i = 0; i < 19; i++) { const q = Math.sqrt((i + .5) / 19), a = i * 2.39996 + seed, x = cos(a) * q * .44, z = sin(a) * q * .44, y = 1.08 - q * q * .2 + (i % 3) * .035; rod(g, [x * .5, .5, z * .5], [x, y, z], .013, S); rose(g, x, y, z, .125, c); if (i % 2) { const l = ball(g, .1, pm('#56B56B', { roughness: .6 }), x * 1.1, y - .2, z * 1.1, 1, .25, .55); l.rotation.set(.3, -a, .5); } } g.scale.setScalar(k); return g; };
// a flat-topped tree of the savanna
export const acacia = (h = 3.2) => { const g = G(), T = '#7A5A3C', L = ['#7FA65A', '#93B868', '#6E9650']; rod(g, [0, 0, 0], [.06 * h, h * .55, 0], .05 * h * .6, T, .03 * h * .6); [[-.34, .8, 0], [.42, .84, .05], [.08, .9, -.2]].forEach(([x, y, z]) => rod(g, [.06 * h, h * .52, 0], [x * h, y * h, z * h], .028 * h * .6, T, .014 * h * .6)); [[-.34, .86, 0, .36], [.42, .9, .05, .4], [.06, .97, -.15, .42], [.02, .88, .15, .3]].forEach(([x, y, z, r], i) => ball(g, r * h, pm(L[i % 3], { roughness: .95 }), x * h, y * h, z * h, 1, .2, .8)); return g; };
// signs that fly out of the computer: a note of music, an envelope, a parcel
export const musicNote = (c = '#8E5BC9') => { const g = G(), M = shiny(c, { roughness: .3 }); [[-.17, 0], [.2, .07]].forEach(([x, y]) => { const b = ball(g, .115, M, x, y, 0, 1.2, .88, .8); b.rotation.z = .35; rod(g, [x + .11, y + .03, 0], [x + .11, y + .55, 0], .026, M); }); const q = bx(g, .42, .12, .06, M, .125, .49, 0, .015); q.rotation.z = .187; return g; };
export const envelopeZ = (c = '#FFFFFF', d = '#4E8FD6') => { const g = G(); bx(g, .66, .44, .05, c, 0, 0, 0, .025); slab(g, shape([[-.3, .42], [.3, .42], [0, .16]]), .02, d, 0, 0, .03, .008); return g; };
export const parcelZ = (k = 1, c = '#D9A567') => { const g = G(); bx(g, .5, .42, .42, c, 0, 0, 0, .02); bx(g, .1, .424, .424, '#F4DFA8', 0, 0, 0, .004); bx(g, .16, .1, .005, '#FFFFFF', .15, .24, .212, .004); g.scale.setScalar(k); return g; };
