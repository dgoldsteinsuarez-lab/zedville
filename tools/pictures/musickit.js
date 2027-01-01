// the instruments of the music shop that had the photo of another one: two electric basses and two flutes (scenes/shop.txt). 1 = 10 cm
import * as THREE from 'three';
import { pm, add, tex } from './k2.js';
import { G } from './kit.js';
import { rod } from './pkit.js';

const V2 = (x, y) => new THREE.Vector2(x, y);
/** A closed curve through the points, as n points. */
const smooth = (pts, n = 320) => new THREE.CatmullRomCurve3(pts.map(([x, y]) => new THREE.Vector3(x, y, 0)), true, 'centripetal').getSpacedPoints(n).slice(0, -1).map(p => [p.x, p.y]);
/** A rectangle with round corners, as points. */
const round = (w, h, r, x = 0, y = 0, n = 10) => { const o = []; [[1, 1, 0], [-1, 1, 1], [-1, -1, 2], [1, -1, 3]].forEach(([a, b, q]) => { for (let i = 0; i <= n; i++) { const t = (q + i / n) * Math.PI / 2; o.push([x + a * (w / 2 - r) + Math.cos(t) * r, y + b * (h / 2 - r) + Math.sin(t) * r]); } }); return o; };
/** A flat piece with this outline, T thick, lying on z, its edge rounded with radius r and smooth in the light. */
const solid = (g, pts, T, r, m, z = 0) => {
  const n = pts.length, seg = 8, P = [], N = [], U = [], I = []; let area = 0; pts.forEach(([x, y], i) => { const [a, b] = pts[(i + 1) % n]; area += x * b - a * y; }); if (area < 0) pts = [...pts].reverse();
  const xs = pts.map(p => p[0]), ys = pts.map(p => p[1]), x0 = Math.min(...xs), y0 = Math.min(...ys), w = Math.max(...xs) - x0, h = Math.max(...ys) - y0;
  const out = pts.map((p, i) => { const a = pts[(i + n - 1) % n], b = pts[(i + 1) % n], dx = b[0] - a[0], dy = b[1] - a[1], l = Math.hypot(dx, dy) || 1; return [dy / l, -dx / l]; });
  const put = (x, y, q, nx, ny, nz) => { P.push(x, y, q); N.push(nx, ny, nz); U.push((x - x0) / w, (y - y0) / h); return P.length / 3 - 1; };
  const rings = []; for (const k of [-1, 1]) for (let j = 0; j <= seg; j++) { const t = (k < 0 ? 1 - j / seg : j / seg) * Math.PI / 2, c = Math.cos(t), s = Math.sin(t); rings.push(pts.map(([x, y], i) => put(x - out[i][0] * r * (1 - c), y - out[i][1] * r * (1 - c), z + k * (T / 2 - r + r * s), out[i][0] * c, out[i][1] * c, k * s))); }
  for (let a = 0; a < rings.length - 1; a++) for (let i = 0; i < n; i++) { const q = (i + 1) % n; I.push(rings[a][i], rings[a][q], rings[a + 1][q], rings[a][i], rings[a + 1][q], rings[a + 1][i]); }
  const inner = pts.map(([x, y], i) => V2(x - out[i][0] * r, y - out[i][1] * r)), F = THREE.ShapeUtils.triangulateShape(inner, []);
  for (const k of [-1, 1]) { const at = inner.map(p => put(p.x, p.y, z + k * T / 2, 0, 0, k)); F.forEach(([a, b, c]) => k > 0 ? I.push(at[a], at[b], at[c]) : I.push(at[a], at[c], at[b])); }
  const e = new THREE.BufferGeometry(); e.setAttribute('position', new THREE.Float32BufferAttribute(P, 3)); e.setAttribute('normal', new THREE.Float32BufferAttribute(N, 3)); e.setAttribute('uv', new THREE.Float32BufferAttribute(U, 2)); e.setIndex(I); return add(g, e, m);
};
/** Something turned on a lathe around z: pts = [radius, height]. */
const turned = (g, pts, m, x = 0, y = 0, z = 0, n = 48) => add(g, new THREE.LatheGeometry(pts.map(p => V2(...p)), n), m, x, y, z, Math.PI / 2);
const knob = (g, x, y, z, m, r = .1, h = .15) => turned(g, [[0, 0], [r, 0], [r, h * .85], [r * .88, h], [0, h]], m, x, y, z);
const screw = (g, x, y, z, m) => turned(g, [[0, 0], [.032, 0], [.026, .012], [0, .016]], m, x, y, z, 16);

// paint or wood for a piece with this outline: its grain goes along the instrument, bands = [from, to, colour] across it (0 to 1) and edge = the colour it darkens to
const finish = (pts, base, { edge = null, soft = .09, grain = 0, dark = '#000000', light = '#FFFFFF', bands = [], ...o } = {}) => {
  const xs = pts.map(p => p[0]), ys = pts.map(p => p[1]), x0 = Math.min(...xs), y0 = Math.min(...ys), w = Math.max(...xs) - x0, h = Math.max(...ys) - y0;
  return new THREE.MeshPhysicalMaterial({ roughness: .22, clearcoat: 1, clearcoatRoughness: .07, ...o, map: tex(1024, 1024, (k, n) => {
    let q = 11; const rnd = () => (q = (q * 16807) % 2147483647) / 2147483647; k.fillStyle = base; k.fillRect(0, 0, n, n);
    for (let i = 0; i < (grain ? 90 : 0); i++) { const x = rnd() * n, a = (rnd() - .5) * 90, b = (rnd() - .5) * 90; k.globalAlpha = .1 + rnd() * .22; k.strokeStyle = rnd() < .6 ? dark : light; k.lineWidth = (1 + rnd() * 5) * grain; k.beginPath(); k.moveTo(x, 0); k.bezierCurveTo(x + a, n * .33, x + b, n * .66, x + a * .5, n); k.stroke(); } k.globalAlpha = 1;
    bands.forEach(([a, b, c]) => { k.fillStyle = c; k.fillRect(a * n, 0, (b - a) * n, n); k.globalAlpha = .16; for (let i = 0; i < 9; i++) { k.fillStyle = i % 2 ? dark : light; k.fillRect((a + rnd() * (b - a) * .94) * n, 0, 1 + rnd() * 5, n); } k.globalAlpha = 1; });
    if (edge) { k.filter = `blur(${soft * n * .55}px)`; k.strokeStyle = edge; k.lineWidth = soft * n * 1.5; k.beginPath(); pts.forEach(([x, y], i) => k[i ? 'lineTo' : 'moveTo']((x - x0) / w * n, n - (y - y0) / h * n)); k.closePath(); k.stroke(); k.filter = 'none'; } }) });
};
const box1 = [[0, 0], [1, 0], [1, 1], [0, 1]];

const SCALE = 8.64, SADDLE = .4;   // 34 inches from the nut to the bridge, and how high the strings end
const fretY = n => SCALE * Math.pow(2, -n / 12);

/** An electric bass standing up, seen from the front: four thick strings. The bridge is at y = 0 and the nut at y = 8.64. */
export const bassGuitar = o => {
  const g = G(), { metal } = o, top = .22, nutX = .205, heel = o.heel, heelX = .305, atX = y => nutX + (heelX - nutX) * (SCALE - y) / (SCALE - heel);
  { const q = smooth(o.body); solid(g, q, .44, .1, finish(q, ...o.paint)); }
  if (o.guard) solid(g, smooth(o.guard), .03, .012, o.guardM, top + .012);
  // the neck, the fingerboard with its frets and marks, and the nut
  const strip = (e, y1, y2) => [[-atX(y1) - e, y1], [atX(y1) + e, y1], [atX(y2) + e, y2], [-atX(y2) - e, y2]];
  solid(g, strip(0, heel, SCALE + .1), .2, .06, MAPLE(), .17); solid(g, strip(.006, heel - .02, SCALE), .06, .018, o.boardM, .3);
  const steel = pm('#E8EDF0', { metalness: .85, roughness: .22 }); for (let n = 1; n <= o.frets; n++) { const y = fretY(n), x = atX(y); rod(g, [-x, y, .333], [x, y, .333], .0135, steel); }
  [3, 5, 7, 9, 12, 15, 17, 19, 21, 24].filter(n => n <= o.frets).forEach(n => { const y = (fretY(n) + fretY(n - 1)) / 2, w = atX(y); o.blocks ? solid(g, round(w * 1.35, Math.min(.19, (fretY(n - 1) - fretY(n)) * .5), .02, 0, y), .012, .004, o.markM, .331) : (n % 12 ? [0] : [-.13, .13]).forEach(x => turned(g, [[0, 0], [.045, 0], [.045, .006], [0, .006]], o.markM, x, y, .329, 28)); });
  solid(g, round(nutX * 2, .075, .015, 0, SCALE + .035), .12, .012, pm('#F7F1E3', { roughness: .35 }), .32);
  // the head, its big pegs and the strings around them
  const hq = smooth(o.head, 220), hz = o.face ? .227 : .21; solid(g, hq, .16, .03, MAPLE(), .13); if (o.face) solid(g, hq, .02, .008, finish(hq, ...o.face), .217);
  const S = [-.15, -.05, .05, .15], R = [.029, .024, .019, .015], wire = pm('#D9DEE1', { metalness: .8, roughness: .3 });
  o.pegs.forEach(([x, y, k], i) => {
    turned(g, [[0, 0], [.115, 0], [.115, .02], [.1, .035], [.075, .04], [.075, .15], [.055, .11], [.055, .19], [.075, .2], [.07, .22], [0, .22]], metal, x, y, hz);
    for (let j = 0; j < 3; j++) add(g, new THREE.TorusGeometry(.072, R[i] * .8, 10, 36), wire, x, y, hz + .075 + j * .03);
    rod(g, [x, y, .06], [x + k * o.reach, y, .06], .034, metal); rod(g, [x + k * (o.reach - .14), y, .06], [x + k * (o.reach - .08), y, .06], .06, metal);
    // the ear one turns: three lobes
    const ear = []; for (let j = 0; j < 90; j++) { const a = j / 90 * Math.PI * 2, r = .15 * (1 + .17 * Math.cos(3 * a)); ear.push([x + k * (o.reach + .09 + r * Math.cos(a) * .92), y + r * Math.sin(a) * 1.12]); } solid(g, ear, .075, .034, metal, .06);
  });
  S.forEach((x, i) => { const s = [-.285, -.095, .095, .285][i], [px, py, k] = o.pegs[i], side = o.pegs[i][3] ?? 1; rod(g, [s, .0, SADDLE], [x, SCALE + .03, .385], R[i], wire); rod(g, [x, SCALE + .03, .385], [px + side * .072, py, hz + .1], R[i], wire); rod(g, [s, 0, SADDLE], [s, -.36, .28], R[i], wire); });
  // the bridge, with a saddle for each string
  solid(g, round(.86, .78, .05, 0, -.13), .05, .018, metal, top + .03); solid(g, round(.86, .07, .02, 0, -.47), .2, .02, metal, top + .1);
  [-.285, -.095, .095, .285].forEach(x => { rod(g, [x, -.42, .32], [x, -.02, .32], .017, metal); add(g, new THREE.CylinderGeometry(.062, .062, .165, 24), metal, x, 0, .33, 0, 0, Math.PI / 2); });
  (o.pickups || []).forEach(([x, y, w, h]) => { solid(g, round(w, h, .05, x, y), .1, .03, o.pickM || pm('#15191D', { roughness: .38, clearcoat: .35 }), top + .05 + (o.guard ? .025 : 0)); if (o.poles) for (let i = 0; i < 4; i++) turned(g, [[0, 0], [.03, 0], [.026, .01], [0, .012]], steel, x - w / 2 + w * (i + .5) / 4, y, top + .1 + (o.guard ? .025 : 0), 20); });
  (o.knobs || []).forEach(([x, y, r]) => knob(g, x, y, top + (o.guard ? .027 : 0), o.knobM || metal, r));
  (o.screws || []).forEach(([x, y]) => screw(g, x, y, top + .026, steel)); (o.buttons || []).forEach(([x, y, nx, ny]) => { rod(g, [x, y, 0], [x + nx * .1, y + ny * .1, 0], .035, metal); rod(g, [x + nx * .1, y + ny * .1, 0], [x + nx * .15, y + ny * .15, 0], .075, metal); });
  return g;
};
const MAPLE = () => finish(box1, '#EBC893', { grain: 2, dark: '#C99755', light: '#F8E0B4', clearcoat: .6 });
export const ROSEWOOD = () => finish(box1, '#4A2A1C', { grain: 3, dark: '#2C160E', light: '#6E4430', roughness: .5, clearcoat: .15 });
export const EBONY = () => finish(box1, '#26201E', { grain: 3, dark: '#120E0D', light: '#3A302C', roughness: .42, clearcoat: .2 });
/** A lit room for shiny things: a white panel above on the left, a strip on the right and dark cloth below and behind the camera. None of it is seen in the picture. */
export const litRoom = (s, z = 24) => { const white = new THREE.MeshStandardMaterial({ color: '#000000', emissive: '#FFFFFF', emissiveIntensity: 2.2, side: 2 }), cloth = c => new THREE.MeshStandardMaterial({ color: c, roughness: 1, side: 2 });
  const one = (w, h, m, x, y, q) => { const p = add(s, new THREE.PlaneGeometry(w, h), m, x, y, q); p.lookAt(0, 0, 0); }; one(16, 9, white, -16, 15, z * .55); one(3, 22, white, 19, 3, z * .5); one(40, 18, cloth('#3C4A54'), 4, -20, z * .45); one(26, 12, cloth('#BCC7CE'), 0, -2, z * 1.9); };

/** A flute lying along y, from its closed end (y = 0) to the foot, with the keys towards z. open = the keys have a hole. */
export const sideFlute = ({ tube: T, keys: K, lip: L = T, rings: J = K, open = false }) => {
  const g = G(), R = .14, end = 6.95, dark = pm('#20272C', { roughness: .8 });
  const along = (pts, m) => add(g, new THREE.LatheGeometry(pts.map(p => V2(...p)), 72), m);
  along([[R, .1], [R, end], [R * .86, end], [R * .86, end - .5]], T); add(g, new THREE.CircleGeometry(R * .86, 40), dark, 0, end - .4, 0, -Math.PI / 2);
  // the crown, the two joints and the ring at the end
  along([[0, -.05], [.06, -.045], [.1, -.02], [.118, .03], [.15, .05], [.156, .09], [.15, .13], [R, .14]], J);
  const ring = (y, h = .05, r = .165) => along([[R, y], [r - .006, y + .004], [r, y + h * .3], [r, y + h * .7], [r - .006, y + h - .004], [R, y + h]], J);
  along([[R, 2.02], [.155, 2.03], [.155, 2.46], [R, 2.47]], T); ring(2.0); ring(2.44); along([[R, 5.62], [.155, 5.63], [.155, 5.84], [R, 5.85]], T); ring(5.6); ring(5.83); ring(end - .045, .05, .16);
  // the plate for the lip, bent over the tube, with its hole
  { const n = 72, m = 26, P = [], I = [], q = (u, a, k) => { const t = Math.sin(a) * u * 1.02, y = .78 + Math.cos(a) * u * .33, r = R + .012 + (k ? .05 - .038 * u ** 6 : 0) + .012 * Math.cos(t * 2); return [Math.sin(t) * r, y, Math.cos(t) * r]; };
    for (let i = 0; i <= m; i++) for (let j = 0; j <= n; j++) P.push(...q(i / m, j / n * Math.PI * 2, 1)); for (let i = 0; i < m; i++) for (let j = 0; j < n; j++) { const a = i * (n + 1) + j, b = a + n + 1; I.push(a, b, b + 1, a, b + 1, a + 1); }
    const e = new THREE.BufferGeometry(); e.setAttribute('position', new THREE.Float32BufferAttribute(P, 3)); e.setAttribute('uv', new THREE.Float32BufferAttribute(new Float32Array(P.length / 3 * 2), 2)); e.setIndex(I); e.computeVertexNormals(); const two = L.clone(); two.side = THREE.DoubleSide; add(g, e, two);
    const h = add(g, new THREE.SphereGeometry(1, 40, 24), dark, 0, .78, R + .066); h.scale.set(.08, .1, .018); }
  // the keys: each cup on its chimney, with its arm to the rod
  const X = .175, Z = .13, H = R + .075, key = (y, r, x = 0, arm = 1, hole = open) => {
    add(g, new THREE.CylinderGeometry(r * .84, r * .84, .1, 36), T, x, y, R + .02, Math.PI / 2);
    turned(g, hole ? [[r * .36, 0], [r, 0], [r * 1.02, .018], [r, .04], [r * .9, .052], [r * .5, .036], [r * .36, .044], [r * .36, 0]] : [[0, 0], [r, 0], [r * 1.02, .018], [r, .04], [r * .9, .052], [r * .62, .038], [0, .034]], K, x, y, H);
    if (hole) turned(g, [[0, 0], [r * .37, 0], [0, .001]], dark, x, y, H + .012, 30);
    if (arm) { const s = Math.sign(arm); rod(g, [x + s * r * .86, y, H + .018], [s * X, y, Z + .02], .022, K); rod(g, [s * X, y - r * .55, Z], [s * X, y + r * .55, Z], .036, K); }
  };
  [[2.66, .068, 0, -1, false], [2.86, .068, 0, -1, false], [3.06, .078, 0, 1, false], [3.32, .122], [3.6, .122], [3.88, .122], [4.16, .122, .03], [4.5, .122], [4.78, .122], [5.06, .122], [5.34, .11, 0, 1, false], [6.06, .124, 0, -1, false], [6.35, .124, 0, -1, false], [6.64, .124, 0, -1, false]].forEach(k => key(...k));
  const post = (x, y) => { rod(g, [x * .72, y, R * .72], [x, y, Z], .02, K); add(g, new THREE.SphereGeometry(.037, 20, 14), K, x, y, Z); };
  [[1, 2.92, 4.3], [1, 4.36, 5.5], [-1, 2.54, 3.0], [-1, 5.92, 6.8]].forEach(([s, a, b]) => { rod(g, [s * X, a, Z], [s * X, b, Z], .024, K); post(s * X, a); post(s * X, b); }); [3.46, 4.02, 4.64, 4.92].forEach(y => post(X, y)); post(-X, 6.5);
  // the levers of the little fingers
  const drop = (x, y, l, w, a) => { const q = []; for (let i = 0; i < 60; i++) { const t = i / 60 * Math.PI * 2, c = Math.cos(t), s = Math.sin(t) * (1 - .35 * c); q.push([x + (c * l * Math.cos(a) - s * w * Math.sin(a)), y + (c * l * Math.sin(a) + s * w * Math.cos(a))]); } const m = solid(g, q, .035, .014, K, .15); return m; };
  drop(-.25, 4.3, .17, .06, Math.PI / 2 + .25); rod(g, [-.13, 4.5, .12], [-.24, 4.36, .15], .02, K); drop(-.27, 5.98, .16, .06, Math.PI / 2 - .1); drop(-.3, 6.34, .15, .05, Math.PI / 2);
  return g;
};
export const SILVER = pm('#F1F4F6', { metalness: .96, roughness: .17 });
export const NICKEL = pm('#E6EBEF', { metalness: .95, roughness: .2 });
export const GILT = pm('#FFD062', { metalness: .92, roughness: .2 });
