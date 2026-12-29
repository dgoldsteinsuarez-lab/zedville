// the clocks, the books and the desks of the activities to think in the long term (scenes/future.txt)
import * as THREE from 'three';
import { bx, pm, add, tex, coin, stack, slab, shape, win, door, tick, glow, piggy, plane, GOLD, WOOD, STEEL, GLASS, PLANKS, floor, wall } from './k2.js';
import { put, G, cyl, ball, torus, prism, rnd } from './kit.js';
import { tube, rod, shiny, dull, lathe } from './pkit.js';
import { flag, sky, cloud, hill, lawn, tree, bush, flowerbed, crowd } from './out.js';
import { who, H } from './cast.js';
import { WALK, WALK2 } from './pactkit.js';
const { PI, sin, cos } = Math;

// a clock's face with its two hands; slice colours the last minutes, up to the minute hand
const face = (h, m, { bg = '#FFFDF5', ink = '#14463A', hand = '#E2473C', slice = 0, tint = '#FFD166' } = {}) => (g, W) => {
  const x = W / 2, r = W / 2, at = (a, k) => [x + sin(a) * r * k, x - cos(a) * r * k], A = m / 30 * PI;
  g.fillStyle = bg; g.fillRect(0, 0, W, W);
  if (slice) { g.fillStyle = tint; g.beginPath(); g.moveTo(x, x); g.arc(x, x, r * .8, A - slice / 30 * PI - PI / 2, A - PI / 2); g.fill(); }
  g.strokeStyle = ink; g.lineCap = 'round';
  for (let i = 0; i < 12; i++) { const a = i * PI / 6; g.lineWidth = r * (i % 3 ? .045 : .085); g.beginPath(); g.moveTo(...at(a, .8)); g.lineTo(...at(a, .89)); g.stroke(); }
  g.lineWidth = r * .1; g.beginPath(); g.moveTo(x, x); g.lineTo(...at((h % 12 + m / 60) * PI / 6, .48)); g.stroke();
  g.strokeStyle = hand; g.lineWidth = r * .065; g.beginPath(); g.moveTo(x, x); g.lineTo(...at(A, .72)); g.stroke();
  g.fillStyle = ink; g.beginPath(); g.arc(x, x, r * .09, 0, 7); g.fill();
};

// a round clock to hang on a wall; it looks at +z, with its centre in 0
export const clock = (r = .5, h = 10, m = 10, { rim = '#00A47D', ...o } = {}) => {
  const g = G(), R = shiny(rim, { roughness: .3 });
  add(g, new THREE.CylinderGeometry(r * 1.04, r * 1.04, r * .16, 72), R, 0, 0, -r * .06, PI / 2);
  torus(g, r * 1.02, r * .085, R, 0, 0, r * .03);
  add(g, new THREE.CircleGeometry(r * .97, 72), new THREE.MeshPhysicalMaterial({ map: tex(768, 768, face(h, m, o)), roughness: .45, clearcoat: .5 }), 0, 0, r * .035);
  return g;
};

// an alarm clock with two bells, standing on 0
export const alarm = (r = .5, h = 7, m = 0, c = '#E2473C', o = {}) => {
  const g = G(), M = shiny(c, { roughness: .25 }), y = r * 1.32;
  add(g, new THREE.CylinderGeometry(r * 1.02, r * 1.02, r * .62, 72), M, 0, y, -r * .2, PI / 2);
  const f = clock(r, h, m, { rim: c, ...o }); f.position.set(0, y, r * .1); g.add(f);
  [-1, 1].forEach(k => {
    const b = add(g, new THREE.SphereGeometry(r * .4, 48, 24, 0, PI * 2, 0, PI / 2), GOLD, k * r * .66, y + r * .9, -r * .18); b.rotation.z = -k * .62;
    rod(g, [k * r * .5, y + r * .7, -r * .18], [k * r * .66, y + r * .92, -r * .18], r * .06, STEEL);
    rod(g, [k * r * .55, y - r * .8, -r * .1], [k * r * .78, 0, -r * .1], r * .09, STEEL, r * .06); ball(g, r * .1, STEEL, k * r * .78, r * .06, -r * .1);
  });
  tube(g, [[-r * .2, y + r * 1.12, -r * .18], [-r * .16, y + r * 1.5, -r * .18], [r * .16, y + r * 1.5, -r * .18], [r * .2, y + r * 1.12, -r * .18]], r * .055, STEEL, 40);
  return g;
};

// lines of writing on a page; some says how much of it is written
const written = (ink = '#8FA3AC', some = 1, title = '') => (g, W, H) => {
  g.fillStyle = '#FFFEFA'; g.fillRect(0, 0, W, H); let y = H * .1;
  if (title) { g.fillStyle = title; g.fillRect(W * .12, y, W * .5, H * .035); y += H * .09; }
  for (let i = 0; y < H * .92; i++, y += H * .07) if (i / 11 < some) { g.fillStyle = ink; g.fillRect(W * .12, y, W * (.6 + (i * 37 % 17) / 100), H * .02); }
};

// a closed book lying down: its back looks at +z
export const book = (w = .62, d = .44, h = .09, c = '#E2473C') => {
  const g = G(), M = shiny(c, { roughness: .45 });
  bx(g, w, h * .16, d, M, 0, 0, 0, .008); bx(g, w, h * .16, d, M, 0, h * .84, 0, .008); bx(g, w, h * .98, h * .2, M, 0, .001, d / 2 - h * .1, .01);
  bx(g, w * .96, h * .72, d * .94, '#FFF9EA', 0, h * .14, -d * .02, .004);
  return g;
};

// some books one on another
export const pileOfBooks = (cs = ['#4E8FD6', '#F6B73C', '#00A47D', '#E2473C'], k = 1) => {
  const g = G(); let y = 0;
  cs.forEach((c, i) => { const h = .09 + (i * 7 % 3) * .018, b = book(.66 - (i * 5 % 4) * .03, .46, h, c); b.position.set((i % 2 ? .03 : -.02), y, 0); b.rotation.y = [.08, -.12, .05, -.06][i % 4]; g.add(b); y += h; });
  g.scale.setScalar(k); return g;
};

// an open book: it lies on 0, or stands (up) as somebody reading it holds it, with the covers towards +z
export const openBook = (w = .46, h = .62, c = '#E2473C', { up = false, some = 1 } = {}) => {
  const g = G();
  [-1, 1].forEach(k => {
    const p = G(); bx(p, w, .02, h, shiny(c, { roughness: .45 }), k * w / 2, 0, 0, .006); bx(p, w * .95, .035, h * .95, '#FFF9EA', k * w * .48, .018, 0, .01);
    const t = add(p, new THREE.PlaneGeometry(w * .92, h * .92), new THREE.MeshPhysicalMaterial({ map: tex(420, 560, written('#93A6AE', some, k < 0 ? c : '')), roughness: .8 }), k * w * .48, .0545, 0); t.rotation.x = -PI / 2;
    p.rotation.z = k * (up ? .38 : .09); g.add(p);
  });
  if (!up) return g;
  const o = G(); g.rotation.x = -PI / 2 - .28; g.rotation.z = 0; g.scale.z = 1; o.add(g); return o;
};

// a sheet of paper on the table, written on as far as some
export const sheet = (w = .5, h = .66, some = .6, ink = '#3F6FB5') => {
  const g = G(); bx(g, w, .008, h, '#FFFFFF', 0, 0, 0, .002);
  const t = add(g, new THREE.PlaneGeometry(w * .97, h * .97), new THREE.MeshPhysicalMaterial({ map: tex(420, 560, written(ink, some)), roughness: .8 }), 0, .0095, 0); t.rotation.x = -PI / 2; return g;
};

// a pencil from its point to its end
export const pencil = (a, b, r = .016, c = '#F6B73C') => {
  const g = G(), A = new THREE.Vector3(...a), B = new THREE.Vector3(...b), n = B.clone().sub(A), at = k => A.clone().addScaledVector(n, k).toArray();
  rod(g, at(.02), at(.14), r * .35, '#EBC59A', r); rod(g, at(.14), at(.88), r, shiny(c), r); rod(g, at(.88), at(1), r, '#F28CA0', r); ball(g, r * .4, '#2B3238', ...at(.015)); return g;
};

// a pupil's table, seen from the front
export const table = (w = 2.6, d = .95, h = .98, c = WOOD('#E3B07A', '#C48C52')) => {
  const g = G(); bx(g, w, .075, d, c, 0, h - .075, 0, .03);
  [-1, 1].forEach(k => [-1, 1].forEach(z => cyl(g, .045, .034, h - .07, '#FFFDF6', k * (w / 2 - .16), 0, z * (d / 2 - .12))));
  bx(g, w - .4, .16, .04, c, 0, h - .24, -d / 2 + .1, .01); return g;
};

// a desk: a table with its board in front, so whoever sits behind it is seen from the waist up
export const schoolDesk = (w = 2.6, d = .95, h = .98, c = WOOD('#E3B07A', '#C48C52'), front = WOOD('#EBC08E', '#D19C62')) => {
  const g = table(w, d, h, c); bx(g, w - .2, h - .15, .05, front, 0, .08, d / 2 - .1, .02); for (const k of [-1, 1]) bx(g, .05, h - .15, d - .2, front, k * (w / 2 - .12), .08, 0, .02);
  return g;
};
// piles of coins that grow from left to right
export const rising = (n = 4, first = 2, more = 3, r = .13, gap = .3) => { const g = G(); for (let i = 0; i < n; i++) put(g, stack(first + i * more, r, .03), i * gap, 0); return g; };

// a table lamp with its bulb on
export const lampT = (c = '#F6B73C', k = 1) => {
  const g = G(), M = shiny(c, { roughness: .35 }); cyl(g, .17, .19, .035, M, 0, 0, 0); rod(g, [0, .03, 0], [-.12, .5, 0], .018, STEEL); rod(g, [-.12, .5, 0], [.16, .84, 0], .018, STEEL); ball(g, .034, M, -.12, .5, 0);
  const h = G(); add(h, new THREE.CylinderGeometry(.055, .19, .22, 48, 1, true), pm(c, { roughness: .35, side: 2 }), 0, 0, 0); ball(h, .075, new THREE.MeshStandardMaterial({ color: '#FFF3C9', emissive: '#FFE08A', emissiveIntensity: 1.6 }), 0, -.06, 0);
  h.position.set(.24, .84, 0); h.rotation.z = .5; g.add(h); g.scale.setScalar(k); return g;
};

// ---- now or later: a cookie, and what a country leaves behind
export const cookie = (r = .2) => {
  const g = G(), n = 11; lathe(g, [[0, 0], [r * .9, 0], [r, r * .09], [r * .99, r * .2], [r * .88, r * .3], [r * .5, r * .36], [0, r * .37]], pm('#DDA45E', { roughness: .8 }), 0, 0, 0, 56);
  for (let i = 0; i < n; i++) { const a = i * 2.4, q = r * (.16 + .62 * Math.sqrt(i / n)); ball(g, r * .12, '#5B3322', cos(a) * q, r * (.36 - .1 * (q / r) ** 2), sin(a) * q, 1, .62, 1); }
  return g;
};
export const dish = (r = .34, c = '#FFFFFF') => { const g = G(); lathe(g, [[0, 0], [r * .62, 0], [r * .68, .012], [r, .045], [r * .99, .058], [r * .64, .03], [0, .026]], shiny(c, { roughness: .22 }), 0, 0, 0, 72); return g; };
// a glass bell over what has to wait: a clear skin, its rim, two lights on it and a knob
export const dome = (r = .36, h = .42) => {
  const g = G(), p = []; for (let i = 0; i <= 24; i++) { const a = i / 24 * PI / 2; p.push([Math.max(r * cos(a) ** .55, 0), h * .3 + h * .7 * sin(a)]); }
  lathe(g, [[r, 0], ...p], pm('#CFEBF5', { roughness: .03, opacity: .22, transparent: true, clearcoat: 1, side: 2 }), 0, 0, 0, 72); const E = pm('#BFE2EE', { roughness: .1, clearcoat: 1 });
  torus(g, r, .016, E, 0, .012, 0, PI / 2); torus(g, .06, .012, E, 0, h, 0, PI / 2); ball(g, .052, '#E2734A', 0, h + .045, 0);
  const l = pm('#FFFFFF', { roughness: .3, emissive: '#FFFFFF', emissiveIntensity: .5 }); [[-.72, .013], [-.98, .007]].forEach(([a, k]) => tube(g, p.slice(2, 17).map(([x, y]) => [x * sin(a) * 1.01, y, x * cos(a) * 1.01]), k, l, 30));
  return g;
};

const boarded = (w, h, M = WOOD('#B08A5C', '#8E6A40')) => { const g = G(); bx(g, w, h, .03, '#4F5A60', 0, 0, 0, .005); [-1, 1].forEach(k => { const b = bx(g, w * 1.3, .13, .04, M, 0, h / 2 - .06 + k * h * .16, .035, .01); b.rotation.z = k * .22; }); return g; };
const hole = (shut, w, h, f) => shut ? boarded(w, h) : win(w, h, f, 2, 2);

// a school with its clock and its flag, or closed and boarded up
export const schoolB = ({ shut = 0 } = {}) => {
  const g = G(), W = shut ? '#CFC9BB' : '#FFE09A', W2 = shut ? '#C2BBAB' : '#FFD06F', R = shut ? '#8E8781' : '#E2574C', T = shut ? '#DDD8CC' : '#FFFDF6';
  bx(g, 5.6, 1.95, 2.0, W, 0, 0, -.1, .04); bx(g, 5.84, .17, 2.24, R, 0, 1.95, -.1, .04); bx(g, 5.66, .18, 2.06, T, 0, 0, -.1, .02); bx(g, 1.9, 2.65, 2.35, W2, 0, 0, 0, .04); prism(g, 2.2, .78, 2.5, R, 0, 2.65, 0);
  [-2.25, -1.4, 1.4, 2.25].forEach(x => put(g, hole(shut, .6, .88, T), x, .93, 0, 1, .66)); [-.48, .48].forEach(x => put(g, hole(shut, .42, .5, T), x, 1.2, 0, 1, 1.62));
  if (shut) { put(g, boarded(.95, 1.3), 0, 1.2); } else { put(g, door(.95, 1.3, '#FFFDF6'), 0, 1.18); flag(g, 2.55, 2.1, -.2, '#00A67E', 1.35); }
  const k = clock(.25, shut ? 3 : 9, shut ? 40 : 0, { rim: shut ? '#7C776F' : '#FFFDF6', hand: shut ? '#5B5B5B' : '#E2473C' }); k.position.set(0, 2.9, 1.3); g.add(k);
  return g;
};
// a health centre under its green cross, or closed and with the sign falling down
export const clinic = ({ shut = 0 } = {}) => {
  const g = G(), W = shut ? '#D3D2CC' : '#FFFFFF', B = shut ? '#9AA39F' : '#3DBE8B', T = shut ? '#DDD8CC' : '#EAF7F1';
  bx(g, 5.2, 2.35, 2.0, W, 0, 0, -.1, .05); bx(g, 5.3, .2, 2.1, B, 0, 2.35, -.1, .04); bx(g, 5.24, .16, 2.05, B, 0, 1.28, -.1, .02); bx(g, 1.9, .14, .95, B, 0, 1.5, 1.25, .04);
  [-1.95, -1.1, 1.1, 1.95].forEach(x => { put(g, hole(shut, .58, .7, T), x, .93, 0, 1, .4); put(g, hole(shut, .58, .55, T), x, .93, 0, 1, 1.62); });
  if (shut) put(g, boarded(1.3, 1.25), 0, .93); else { [-1, 1].forEach(k => { bx(g, .62, 1.3, .05, pm('#A9DDF0', { roughness: .08, clearcoat: 1 }), k * .33, .06, .93, .01); }); bx(g, 1.4, .08, .08, '#FFFFFF', 0, 1.36, .95, .01); }
  const s = G(); add(s, new THREE.CylinderGeometry(.52, .52, .12, 56), shiny(shut ? '#8C9692' : '#17A673'), 0, 0, 0, PI / 2); bx(s, .62, .2, .06, '#FFFFFF', 0, -.1, .07, .02); bx(s, .2, .62, .06, '#FFFFFF', 0, -.31, .07, .02);
  s.position.set(shut ? .12 : 0, shut ? 2.42 : 2.72, .98); s.rotation.z = shut ? -.42 : 0; g.add(s); return g;
};
// a bridge with one arch over the river, or fallen in the middle
export const archBridge = ({ broken = 0, w = 6, d = 2.2, up = 1.0 } = {}) => {
  const g = G(), top = x => up * cos(PI * x / w), low = x => .62 * Math.sqrt(Math.max(0, 1 - (x / 1.7) ** 2)), M = broken ? '#CFC6B4' : '#F0E2C6', edge = .95;
  const part = (a, b, cut) => {
    const p = [], n = 26; for (let i = 0; i <= n; i++) { const x = a + (b - a) * i / n; p.push([x, top(x)]); }
    if (b >= w / 2 - .01 && a <= -w / 2 + .01) { p.push([1.7, 0]); for (let i = 1; i <= 24; i++) { const x = 1.7 - 3.4 * i / 24; p.push([x, low(x)]); } }
    else if (b < 0) { p.push([b + .16, top(b) - .1], [b - .06, top(b) - .2], [b + .08, low(b)]); for (let i = 1; i <= 14; i++) { const x = b + (-1.7 - b) * i / 14; p.push([x, low(x)]); } }
    else { p.push([1.7, 0]); for (let i = 1; i <= 14; i++) { const x = 1.7 + (a - 1.7) * i / 14; p.push([x, low(x)]); } p.push([a - .1, top(a) - .22], [a + .07, top(a) - .12]); }
    slab(g, shape(p), d, pm(M, { roughness: .85 }), 0, 0, 0, .02);
    const r = [], q = []; for (let i = 0; i <= n; i++) { const x = a + (b - a) * i / n; r.push([x, top(x) + .025]); q.unshift([x, top(x) + .055]); } slab(g, shape([...r, ...q]), d - .5, '#76838D', 0, 0, 0, 0);
    [-1, 1].forEach(k => { const line = []; for (let i = 0; i <= 12; i++) { const x = a + (b - a) * i / 12; line.push([x, top(x) + .5, k * (d / 2 - .1)]); if (i % 2 === 0) bx(g, .1, .5, .1, M, x, top(x), k * (d / 2 - .1), .02); } tube(g, line, .055, pm(broken ? '#B9AF9B' : '#E2473C', { roughness: .4 }), 40); });
  };
  if (!broken) { part(-w / 2, w / 2); return g; }
  part(-w / 2, -edge, 1); part(edge, w / 2, 1);
  [[-.5, .02, .3, .4], [.15, 0, -.4, .3], [.55, .02, .35, .34], [-.1, .02, .75, .26], [.3, .05, .1, .2]].forEach(([x, y, z, k], i) => { const b = bx(g, k, k * .6, k * .8, M, x, y, z, .03); b.rotation.set(.3 * i, i, .2 * i); });
  return g;
};
// a barrier of road works
export const barrier = (w = 1.7) => { const g = G(); [-1, 1].forEach(k => { bx(g, .07, .78, .07, '#E8EDEF', k * w * .38, 0, 0, .01); bx(g, .1, .05, .6, '#5C6B72', k * w * .38, 0, 0, .01); }); for (let i = 0; i < 7; i++) bx(g, w / 7, .22, .06, i % 2 ? '#FFFFFF' : '#E2473C', -w / 2 + w / 7 * (i + .5), .56, .05, .006); [-1, 1].forEach(k => ball(g, .08, new THREE.MeshStandardMaterial({ color: '#FFB52E', emissive: '#FF9A1A', emissiveIntensity: 1.1 }), k * w * .38, .88, .02)); return g; };
// solar panels in two rows, looking at the sun
export const solar = (n = 4, rows = 2) => {
  const g = G(), P = new THREE.MeshPhysicalMaterial({ roughness: .18, clearcoat: 1, map: tex(384, 256, (c, w, h) => { c.fillStyle = '#23508F'; c.fillRect(0, 0, w, h); c.strokeStyle = '#9CC3EA'; c.lineWidth = 5; for (let i = 0; i <= 6; i++) { c.beginPath(); c.moveTo(i * w / 6, 0); c.lineTo(i * w / 6, h); c.stroke(); } for (let i = 0; i <= 4; i++) { c.beginPath(); c.moveTo(0, i * h / 4); c.lineTo(w, i * h / 4); c.stroke(); } }) });
  for (let r = 0; r < rows; r++) for (let i = 0; i < n; i++) { const p = G(); bx(p, 1.36, .05, .92, '#E8EDEF', 0, 0, 0, .015); const f = add(p, new THREE.PlaneGeometry(1.28, .84), P, 0, .053, 0); f.rotation.x = -PI / 2; p.rotation.x = .82; p.position.set((i - (n - 1) / 2) * 1.5, .55 + r * .5, -r * 1.25); g.add(p); cyl(g, .035, .035, .6 + r * .4, STEEL, p.position.x, 0, p.position.z - .1); }
  return g;
};
export const turbine = (h = 3.6, turn = .3) => { const g = G(), W = shiny('#FFFFFF', { roughness: .3 }); cyl(g, .06, .11, h, W, 0, 0, 0); bx(g, .2, .2, .5, W, 0, h - .06, 0, .08); const r = G(); ball(r, .12, W, 0, 0, 0); for (let i = 0; i < 3; i++) { const b = G(); slab(b, shape([[-.05, .05], [.09, .3], [.03, h * .47], [-.04, h * .47], [-.07, .3]]), .03, W, 0, 0, 0, .008); b.rotation.z = turn + i * 2 * PI / 3; r.add(b); } r.position.set(0, h + .04, .32); g.add(r); return g; };
// an old power station and its smoke
export const powerPlant = () => {
  const g = G(), B = '#A9A29A'; bx(g, 3.6, 1.35, 1.6, B, 0, 0, 0, .03); bx(g, 3.7, .12, 1.7, '#7E7871', 0, 1.35, 0, .02); for (let i = 0; i < 6; i++) bx(g, .34, .42, .04, '#5D666B', -1.45 + i * .58, .5, .81, .01);
  [[-.85, 3.1], [.75, 2.7]].forEach(([x, h], i) => { cyl(g, .23, .34, h, '#C7B8A6', x, .3, -.2); cyl(g, .25, .265, .28, '#C8473D', x, h - .15, -.2); cyl(g, .22, .22, .02, '#3E4448', x, h + .3, -.2);
    [[0, .3, .28], [.24, .72, .36], [.05, 1.2, .46], [.42, 1.68, .54], [.95, 2.05, .46]].forEach(([a, y, r], n) => ball(g, r, pm(['#8E8F92', '#9C9DA0', '#ABACAF', '#B9BABD', '#C6C7C9'][n], { roughness: 1 }), x + a, h + .3 + y, -.2, 1.15, .85, .9)); });
  return g;
};
export const urn = () => { const g = G(), W = shiny('#FFFFFF', { roughness: .35 }); bx(g, .86, .78, .62, W, 0, 0, 0, .05); bx(g, .92, .1, .68, '#00A47D', 0, .76, 0, .03); bx(g, .46, .016, .06, '#22313A', 0, .855, 0, .004); const p = bx(g, .36, .4, .012, '#FFFEFA', 0, .72, 0, .003); p.rotation.x = -.06; const t = add(g, new THREE.ExtrudeGeometry(tick(.85), { depth: .03, bevelEnabled: false }), shiny('#00A47D'), 0, .4, .312); t.scale.setScalar(.9); return g; };
export const lectern = (c = '#00936F') => { const g = G(); bx(g, .78, 1.02, .42, c, 0, 0, 0, .04); bx(g, .92, .07, .56, WOOD('#E3B07A', '#C48C52'), 0, 1.02, .02, .02).rotation.x = .16; const z = coin(.2); z.position.set(0, .62, .225); g.add(z); tube(g, [[.16, 1.06, .02], [.18, 1.24, .1], [.12, 1.36, .2]], .014, STEEL, 16); ball(g, .05, '#2B3238', .11, 1.38, .22, 1, 1.3, 1); return g; };

// the same country twenty years later, with what one invests in (good) or without it: the page puts one picture over
// the other by zones (school on the left, bridge in the middle, health centre on the right, energy on the hill)
export const countryL = async (s, good) => {
  sky(s, -34); lawn(s, '#8FD07E', 90, 60, -14); cloud(s, -9.4, 8.6, -30, .9); cloud(s, 9.8, 9.2, -30, 1.0); [[-11, -20, 7, 2.6], [11.5, -21, 8, 3.0]].forEach(a => hill(s, ...a)); hill(s, 0, -13, 7.4, 2.5, '#86CC74');
  [[-8.4, -4.4, 3.5, 0], [8.7, -4.6, 3.7, 1], [-3.05, -5.6, 2.9, 1], [3.1, -5.8, 2.8, 0], [-10.6, -1.2, 3.4, 1], [10.9, -1.4, 3.2, 0]].forEach(([x, z, h, k]) => put(s, tree(h, k), x, z)); [-3.15, 3.2].forEach(x => put(s, bush('#5DB95F', .9), x, -.6));
  { const w = pm('#5DB9EA', { roughness: .12, clearcoat: 1 }), q = shape([[-1.25, 9], [-1.35, 2.6], [-1.1, -1], [-1.0, -5], [-.6, -9.6], [.6, -9.6], [1.0, -5], [1.2, -1], [1.35, 2.6], [1.5, 9]].map(([x, z]) => [x, -z])), b = shape([[-1.6, 9], [-1.7, 2.6], [-1.42, -1], [-1.3, -5], [-.85, -9.7], [.85, -9.7], [1.3, -5], [1.52, -1], [1.7, 2.6], [1.85, 9]].map(([x, z]) => [x, -z])); const B = slab(s, b, .03, '#D9CBA3', 0, .005, 0, 0), m = slab(s, q, .03, w, 0, .018, 0, 0); B.rotation.x = m.rotation.x = -Math.PI / 2; }
  [-1, 1].forEach(k => { const x = k * 13.3; bx(s, 21, .05, 2.3, '#76838D', x, -.02, 2.6, .005); [-1, 1].forEach(q => bx(s, 21, .08, .14, '#F4EEE2', x, -.02, 2.6 + q * 1.2, .02)); for (let i = 0; i < 9; i++) bx(s, .8, .012, .1, '#F4F4EC', k * (4.1 + i * 1.7), .03, 2.6, .002); });
  put(s, archBridge({ broken: !good }), 0, 2.6); put(s, schoolB({ shut: !good }), -5.95, -.6); put(s, clinic({ shut: !good }), 5.95, -.6); [-4.0, 4.0].forEach(x => put(s, flowerbed(1.3), x, 5.0));
  const top = (x, z) => -.3 + 2.5 * Math.sqrt(Math.max(0, 1 - (x / 7.4) ** 2 - ((z + 13) / 4.44) ** 2));
  if (good) { put(s, solar(3, 2), .1, -11.4, 0, .92, top(0, -11.0) - .35); put(s, turbine(3.0, .2), -3.1, -13, .1, 1.0, top(-3.1, -13) - .1); put(s, turbine(2.8, .9), 3.2, -13, -.1, 1.0, top(3.2, -13) - .1); }
  else put(s, powerPlant(), 0, -12.6, 0, 1.0, top(0, -12.6) - .25);
  if (good) await crowd(s, [[who('girl', { ...WALK2 }), -5.15, 1.0, -.5], [who('boy', { hands: H.wave, mouth: 'open' }), -4.2, .95, .1], [who('clerk', { jacket: '#FFFFFF', tie: null, top: { color: '#3DBE8B' }, hands: { l: [.3, 1.0, .36, { dir: [.3, .1, 1], curl: .4 }] }, turn: [.3, .05, 0] }), 5.1, .95, .2], [who('grandma', { hands: H.front, turn: [-.35, 0, 0] }), 6.2, 1.0, -.3], [who('omar', { ...WALK }), -.75, 2.75, 1.3, .92], [who('mei', { ...WALK2 }), .7, 2.4, -1.3, .92]]);
  else { put(s, barrier(1.7), -2.3, 2.75, 1.15, 1, .3); put(s, barrier(1.7), 2.3, 2.75, -1.15, 1, .3); }
  return { from: [0, 6.4, 22], at: [0, 2.75, 0], fov: 26, sun: [-6, 11, 12], sunI: 3.1, skyI: .76, sat: 1.18 };
};

// ---- financial freedom: the months one can live without a salary are stones over the water
// one month: a green stone with its coin once it is saved, or only a ring on the water
export const monthStone = (saved = 1, r = .36) => {
  const g = G(); if (!saved) { torus(g, r * .9, .02, pm('#F2FBFF', { roughness: .5 }), 0, .03, 0, PI / 2); return g; }
  lathe(g, [[0, -.05], [r * .98, -.05], [r * 1.02, .04], [r * .98, .13], [r * .86, .175], [0, .18]], shiny('#13B083', { roughness: .4, clearcoat: .4 }), 0, 0, 0, 56);
  const c = coin(r * .6, r * .12); c.rotation.x = -PI / 2; c.position.y = .2; g.add(c); return g;
};
// one leaf of a palm: a strip that bends down, cut at its edges
const frond = (L, w, drop) => {
  const n = 26, P = [], I = []; for (let i = 0; i <= n; i++) { const t = i / n, x = L * (t - .16 * t * t), y = L * (.42 * t - drop * t * t), q = w * sin(PI * Math.min(1, .1 + t * .9)) ** .6 * (i % 2 ? 1 : .5); P.push(x, y, 0, x + q * .3, y - q * .5, q, x + q * .3, y - q * .5, -q); }
  for (let i = 0; i < n; i++) { const a = i * 3, b = a + 3; I.push(a, b, a + 1, b, b + 1, a + 1, a, a + 2, b, b, a + 2, b + 2); }
  const e = new THREE.BufferGeometry(); e.setAttribute('position', new THREE.Float32BufferAttribute(P, 3)); e.setAttribute('uv', new THREE.Float32BufferAttribute(new Float32Array(P.length / 3 * 2), 2)); e.setIndex(I); e.computeVertexNormals(); return e;
};
export const palmT = (h = 3.2, lean = .5, seed = 0) => {
  const g = G(), T = dull('#BE9060'), D = dull('#9C7146'), n = 18;
  for (let i = 0; i < n; i++) { const t = i / n, r = .17 - .07 * t, c = cyl(g, r * .84, r * 1.08, h / n * 1.14, i % 2 ? T : D, lean * t * t, h * t, 0); c.rotation.z = -Math.atan(2 * lean * t / h); }
  const top = G(); top.position.set(lean, h - .02, 0); for (let i = 0; i < 11; i++) { const o = add(top, frond(h * (.46 + (i * 7 % 3) * .035), h * .062, .74 + (i % 3) * .2), pm(i % 2 ? '#37A052' : '#5CC163', { roughness: .55, side: 2 })); o.rotation.y = i * 2 * PI / 11 + seed; }
  [[.12, .1], [-.1, .13], [.02, -.15]].forEach(([x, z]) => ball(top, .1, '#7A4B2A', x, -.1, z)); g.add(top); return g;
};
// a bag for the road, on the back of whoever stands in the same place; f makes it as big as the people
export const rucksack = (c = '#E2574C', f = 1.25) => {
  const g = G(), k = G(), M = pm(c, { roughness: .7, clearcoat: .15 }), D = pm('#B9433A', { roughness: .7 });
  bx(k, .5, .56, .26, M, 0, .62, -.3, .11); bx(k, .38, .24, .12, D, 0, .66, -.46, .05); bx(k, .46, .16, .3, D, 0, 1.08, -.3, .07); const r = cyl(k, .085, .085, .52, '#F6B73C', 0, 1.02, -.32); r.rotation.z = PI / 2;
  [-1, 1].forEach(q => tube(k, [[q * .15, 1.1, -.22], [q * .165, 1.17, -.04], [q * .175, 1.1, .12], [q * .19, .92, .185], [q * .235, .74, .08], [q * .2, .68, -.2]], .028, D, 40)); k.scale.setScalar(f); g.add(k); return g;
};
// the lake with twelve months across: only the first ones saved, or all of them and somebody on the island
export const lakeF = async (s, saved, there) => {
  sky(s, -34, { a: '#2A8FE0', b: '#C6EAFA' }); bx(s, 120, .4, 70, pm('#46B4E6', { roughness: .16, clearcoat: .9 }), 0, -.44, -4, .01); cloud(s, -5.6, 5.3, -27, .8); cloud(s, 1.6, 6.3, -28, .62); cloud(s, 8.2, 5.2, -28, .85);
  [[-12, -25, 7.5, 2.7, '#8CCB97'], [-3.2, -28, 6.5, 1.7, '#A9DCB4'], [4.6, -28, 7, 2.1, '#A9DCB4'], [13.5, -25, 7, 2.9, '#8CCB97']].forEach(a => hill(s, ...a));
  // the shore: its edge goes softly through these points
  const land = (edge, c, y) => { const q = new THREE.CatmullRomCurve3(edge.map(([x, z]) => new THREE.Vector3(x, 0, z))).getPoints(60).map(v => [v.x, -v.z]), o = slab(s, shape([[-16, 9], ...q, [-16, -9]]), .16, c, 0, y, 0, .05); o.rotation.x = -PI / 2; };
  land([[-9.4, -9], [-7.4, -6.2], [-5.2, -3.6], [-4.05, -1.4], [-3.72, .5], [-4.1, 2.4], [-5.2, 4.4], [-6.6, 6.6], [-8.4, 9]], '#F1DFB4', -.08); land([[-9.9, -9], [-8.0, -6.0], [-5.95, -3.6], [-4.8, -1.4], [-4.45, .5], [-4.85, 2.3], [-5.95, 4.2], [-7.4, 6.4], [-9.2, 9]], '#8FD07E', .0);
  ball(s, 1, '#F1DFB4', 4.95, -.32, -.3, 1.95, .6, 1.6); ball(s, 1, '#8FD07E', 5.2, -.3, -.6, 1.4, .78, 1.05); put(s, palmT(3.0, -.5, .2), 5.75, -.85, 0, 1, .28); put(s, palmT(2.35, .28, .5), 5.95, -.25, 0, 1, .24); { const f = G(); flag(f, 0, 0, 0, '#E2473C', 1.75); put(s, f, 4.15, -.95, 0, 1.15, .2); }
  [[-6.3, -4.6, 3.3, 0], [-7.7, -2.6, 3.6, 1], [-5.7, -6.6, 2.5, 0]].forEach(([x, z, h, k]) => put(s, tree(h, k), x, z)); put(s, flowerbed(1.2), -5.75, 2.75, .3); put(s, bush('#5DB95F', .8), -6.6, 1.9);
  for (let i = 0; i < 12; i++) { const t = i / 11, x = -3.3 + 6.35 * t, z = .62 * sin(t * PI * 2.05) + .55 - .55 * t; put(s, monthStone(i < saved, .27), x, z); }
  if (there) { await crowd(s, [[who('nia', { hands: H.up, turn: [0, -.05, 0], look: [0, .008], mouth: 'open' }), 4.45, .6, -.2, .2]]); put(s, rucksack(), 5.35, .85, .5, .72, -.32); }
  else { const at = [-4.75, .95, .95]; await crowd(s, [[who('nia', { hands: { local: 1, r: [-.21, .96, .2, { dir: [.4, .8, .1], palm: [0, 0, -1], curl: .9 }], l: [.21, .96, .2, { dir: [-.4, .8, .1], palm: [0, 0, -1], curl: .9 }] }, turn: [.1, .06, 0], look: [.012, .003], mouth: 'smile' }), at[0], at[1], at[2], .08]]); put(s, rucksack(), at[0], at[1], at[2], 1, .08); }
  return { from: [0, 3.9, 15.4], at: [0, 1.75, 0], fov: 24.6, sun: [-6, 10, 10], sunI: 3.0, skyI: .78, sat: 1.18 };
};

// a low sports car that looks at +x
export const sportF = (c = '#E2372C') => {
  const g = G(), M = pm(c, { roughness: .14, clearcoat: 1 }), K = pm('#1C242A', { roughness: .4 }), W = pm('#223747', { roughness: .05, clearcoat: 1 });
  slab(g, shape([[-1.9, .3], [-1.96, .56], [-1.86, .8], [-1.5, .87], [-.95, .9], [-.42, 1.2], [.18, 1.22], [.62, 1.05], [1.02, .82], [1.62, .68], [1.96, .5], [1.98, .3]]), 1.18, M, 0, 0, 0, .09); bx(g, 3.7, .12, 1.4, K, 0, .2, 0, .04);
  slab(g, shape([[-.86, .92], [-.4, 1.14], [.16, 1.16], [.54, 1.02], [.8, .88]]), 1.4, W, 0, 0, 0, .004); [-1, 1].forEach(k => bx(g, .05, .3, .012, M, .02, .88, k * .706, .003));
  [[-1.16], [1.2]].forEach(([x]) => [-1, 1].forEach(k => { add(g, new THREE.CylinderGeometry(.35, .35, .1, 48), K, x, .34, k * .645, PI / 2); add(g, new THREE.CylinderGeometry(.3, .3, .22, 48), '#2B3238', x, .3, k * .6, PI / 2); add(g, new THREE.CylinderGeometry(.19, .19, .25, 36), STEEL, x, .3, k * .6, PI / 2); }));
  bx(g, .34, .05, 1.42, M, -1.82, 1.02, 0, .02); [-1, 1].forEach(k => bx(g, .2, .2, .05, M, -1.8, .84, k * .5, .01)); [-1, 1].forEach(k => { ball(g, .1, glow('#FFF6D2', .8), 1.88, .6, k * .5, .7, .7, 1.4); bx(g, .04, .1, .34, glow('#FF4538', .7), -1.98, .62, k * .42, .015); }); return g;
};
export const pool = (w = 3, d = 1.7) => {
  const g = G(); bx(g, w + .44, .12, d + .44, '#FFF4DE', 0, 0, 0, .04); bx(g, w, .05, d, pm('#38B3EA', { roughness: .05, clearcoat: 1 }), 0, .085, 0, .02);
  [-.16, .16].forEach(z => tube(g, [[w / 2 + .2, .1, z], [w / 2 + .18, .62, z], [w / 2 - .02, .66, z], [w / 2 - .12, .1, z]], .025, STEEL, 24)); const r = torus(g, .3, .1, shiny('#FF8FAE'), -w * .18, .2, .1, PI / 2); return g;
};
// a bed for the sun
export const lounger = (c = '#FFC23D') => { const g = G(), L = WOOD('#E3B07A', '#C48C52'); bx(g, .72, .06, 1.25, L, 0, .3, .2, .02); [-1, 1].forEach(k => [-.3, .7].forEach(z => cyl(g, .03, .03, .3, L, k * .3, 0, z))); bx(g, .66, .1, 1.2, c, 0, .35, .22, .045); const b = G(); bx(b, .72, .8, .06, L, 0, 0, -.04, .02); bx(b, .66, .78, .1, c, 0, 0, .03, .045); b.position.set(0, .36, -.36); b.rotation.x = -.62; g.add(b); return g; };
// rows of lettuces and tomatoes
export const veg = (w = 2.4, d = 1.5) => {
  const g = G(); bx(g, w, .16, d, WOOD('#C98A52', '#A86B38'), 0, 0, 0, .03); bx(g, w - .14, .05, d - .14, '#6E4A33', 0, .13, 0, .02);
  for (let i = 0; i < 5; i++) { const x = -w / 2 + .34 + i * (w - .68) / 4; for (let k = 0; k < 7; k++) { const a = k * .9; ball(g, .11, k % 2 ? '#7CCB5E' : '#5DB95F', x + cos(a) * .08, .23, d * .27 + sin(a) * .08, 1, .8, 1); } ball(g, .09, '#A6DE7A', x, .28, d * .27);
    rod(g, [x, .15, -d * .2], [x, .95, -d * .2], .014, '#C98A52'); for (let k = 0; k < 5; k++) ball(g, .13, k % 2 ? '#4FAE57' : '#5DB95F', x + (k % 2 ? .07 : -.06), .3 + k * .13, -d * .2 + (k % 3 - 1) * .06, 1, .75, 1); [[.1, .42, .1], [-.09, .6, .12], [.04, .78, .1]].forEach(([a, y, z]) => ball(g, .065, shiny('#E8432F'), x + a, y, -d * .2 + z)); }
  return g;
};
export const waterCan = (c = '#4E8FD6') => { const g = G(), M = shiny(c, { roughness: .35 }); lathe(g, [[0, 0], [.17, 0], [.18, .02], [.16, .3], [.13, .33], [0, .33]], M, 0, 0, 0, 48); rod(g, [.13, .08, 0], [.42, .36, 0], .03, M, .022); const r = cyl(g, .07, .03, .06, M, .44, .34, 0); r.rotation.z = -.8; tube(g, [[-.12, .3, 0], [-.1, .5, 0], [.08, .5, 0], [.12, .3, 0]], .02, M, 24); return g; };

// ---- a private jet that never flies: a set in a studio, hired by the hour
export const jetSet = (w = 5.2) => {
  const g = G(), I = pm('#FBF6EC', { roughness: .4, clearcoat: .3 }), R = 3.1, p = [], q = [], A = Math.asin(1.0 / R); for (let i = 0; i <= 26; i++) { const a = i / 26 * 1.12; p.push([R - cos(a) * R, .62 + sin(a) * R]); } p.unshift([0, 0]); for (let i = p.length - 1; i >= 0; i--) q.push([p[i][0] - .1, p[i][1] + (i > 1 ? .06 : 0)]);
  { const o = slab(g, shape([...p, ...q].map(([x, y]) => [x, y])), w, I, 0, 0, 0, 0); o.rotation.y = -PI / 2; }
  const S = new THREE.MeshStandardMaterial({ emissive: '#ffffff', emissiveIntensity: .95, map: null }), t = tex(256, 340, (c, W, H) => { const l = c.createLinearGradient(0, 0, 0, H); l.addColorStop(0, '#2F8FE4'); l.addColorStop(.62, '#BFE6FB'); l.addColorStop(1, '#FFFFFF'); c.fillStyle = l; c.fillRect(0, 0, W, H); c.fillStyle = '#FFFFFF'; [[40, 270, 60], [120, 290, 70], [215, 265, 62], [70, 320, 70], [180, 330, 80]].forEach(([x, y, r]) => { c.beginPath(); c.arc(x, y, r, 0, 7); c.fill(); }); }); S.map = S.emissiveMap = t;
  for (let i = 0; i < 4; i++) { const x = -w / 2 + w / 4 * (i + .5), o = new THREE.Shape(); o.absellipse(0, 0, .3, .43, 0, PI * 2); const F = G(); add(F, new THREE.ShapeGeometry(o, 40), S, 0, 0, .012).geometry.computeBoundingBox(); { const e = F.children[0].geometry, P = e.attributes.position, u = e.attributes.uv; for (let k = 0; k < P.count; k++) u.setXY(k, P.getX(k) / .6 + .5, P.getY(k) / .86 + .5); }
    const n = new THREE.Shape(); n.absellipse(0, 0, .38, .51, 0, PI * 2); const c = new THREE.Path(); c.absellipse(0, 0, .3, .43, 0, PI * 2); n.holes.push(c); slab(F, n, .05, '#FFFFFF', 0, 0, .02, .02); F.position.set(x, 1.62, R - cos(A) * R + .03); F.rotation.x = A; g.add(F); }
  return g;
};
export const jetSeat = (c = '#E9D3AE') => { const g = G(), M = pm(c, { roughness: .42, clearcoat: .25 }), K = WOOD('#6E3F24', '#4E2A17'); bx(g, .84, .34, .82, M, 0, .26, .04, .12); bx(g, .7, .14, .66, '#F5E6CB', 0, .56, .08, .06); const b = bx(g, .8, 1.15, .26, M, 0, .5, -.36, .12); b.rotation.x = -.14; const p = bx(g, .5, .26, .14, '#F5E6CB', 0, 1.36, -.36, .06); p.rotation.x = -.14; [-1, 1].forEach(k => { bx(g, .15, .34, .78, M, k * .46, .5, .06, .06); bx(g, .11, .03, .6, K, k * .46, .84, .1, .012); }); cyl(g, .3, .34, .26, '#3C464C', 0, 0, 0); return g; };
export const flute = (k = 1) => { const g = G(); lathe(g, [[0, 0], [.1, 0], [.1, .008], [.012, .02], [.011, .2], [.05, .26], [.062, .38], [.055, .52], [.05, .52], [.056, .38], [.045, .27], [0, .22]], pm('#E8F6FB', { roughness: .03, opacity: .4, transparent: true, clearcoat: 1, side: 2 })); lathe(g, [[0, .225], [.043, .272], [.054, .38], [.052, .44], [0, .44]], pm('#FFD45E', { roughness: .1, clearcoat: 1 })); g.scale.setScalar(k); return g; };
export const ringLight = (h = 2.0, r = .46) => { const g = G(), K = '#2B3238'; cyl(g, .025, .025, h, K, 0, .2, 0); for (let i = 0; i < 3; i++) { const a = i * 2.1 + .4; rod(g, [0, .5, 0], [cos(a) * .48, 0, sin(a) * .48], .02, K); } torus(g, r, .07, glow('#FFF4D6', 1.7), 0, h + .2 + r, 0); torus(g, r, .085, '#F4F7F8', 0, h + .2 + r, -.03); return g; };
export const filmCam = (h = 1.35) => { const g = G(), K = pm('#262E34', { roughness: .4, clearcoat: .3 }); for (let i = 0; i < 3; i++) { const a = i * 2.1 + .5; rod(g, [0, h, 0], [cos(a) * .55, 0, sin(a) * .55], .03, '#5C6B72', .022); } bx(g, .16, .12, .16, K, 0, h, 0, .03); bx(g, .36, .4, .74, K, 0, h + .12, 0, .06); const l = add(g, new THREE.CylinderGeometry(.15, .13, .34, 48), K, 0, h + .32, -.5, PI / 2); add(g, new THREE.CylinderGeometry(.125, .125, .02, 48), pm('#4E7FC4', { roughness: .05, clearcoat: 1 }), 0, h + .32, -.675, PI / 2); bx(g, .05, .24, .34, '#3A464E', .24, h + .18, .16, .015); ball(g, .035, glow('#FF3B30', 2), .1, h + .56, .3); return g; };
// a board with the price: so much an hour
export const perHour = (w = 1.15, h = .62) => { const g = G(); bx(g, w + .08, h + .08, .05, '#2B3238', 0, 0, 0, .03); const t = tex(690, 372, (c, W, H) => { c.fillStyle = '#FFD84D'; c.fillRect(0, 0, W, H); c.fillStyle = '#1F2B32'; c.font = '900 210px Arial'; c.textAlign = 'center'; c.textBaseline = 'middle'; c.fillText('/ h', W * .67, H * .54); c.fillStyle = '#00A47D'; c.beginPath(); c.arc(W * .26, H * .5, H * .33, 0, 7); c.fill(); c.strokeStyle = '#FFFFFF'; c.lineWidth = 26; c.lineJoin = 'round'; const x = W * .26, y = H * .5, r = 56; c.beginPath(); c.moveTo(x - r, y - r); c.lineTo(x + r, y - r); c.lineTo(x - r, y + r); c.lineTo(x + r, y + r); c.moveTo(x - r * .6, y); c.lineTo(x + r * .6, y); c.stroke(); }); add(g, new THREE.PlaneGeometry(w, h), new THREE.MeshPhysicalMaterial({ map: t, roughness: .5, emissive: '#ffffff', emissiveMap: t, emissiveIntensity: .25 }), 0, h / 2 + .04, .027); return g; };

// ---- the office
export const papers = (h = .8, w = .46) => { const g = G(), n = Math.round(h / .034); for (let i = 0; i < n; i++) { const c = i % 9 === 5 ? ['#F6B73C', '#4E8FD6', '#E2473C'][(i / 9 | 0) % 3] : ['#FFFFFF', '#F1ECDF', '#FFFBF0'][i % 3], b = bx(g, w, .032, w * 1.3, c, (rnd() - .5) * .07, i * .034, (rnd() - .5) * .07, .004); b.rotation.y = (rnd() - .5) * .34; } return g; };

// ---- a balloon with a passenger
export const airBalloon = (R = 1.2, cs = ['#00A47D', '#FFFDF6', '#FFC23D', '#FFFDF6']) => {
  const g = G(), n = 12, y0 = 1.0 + R * 1.5, p = []; for (let i = 0; i <= 40; i++) { const a = i / 40 * PI * .88, l = Math.max(0, (a - PI / 2) / (PI * .38)); p.push(new THREE.Vector2(Math.max(0, R * sin(a) * (1 - .06 * l)), R * cos(a) * (1 + .2 * l))); }
  for (let i = 0; i < n; i++) { const e = new THREE.LatheGeometry(p, 10, i * 2 * PI / n, 2 * PI / n); add(g, e, pm(cs[i % cs.length], { roughness: .35, clearcoat: .5, side: 2 }), 0, y0, 0); } const e = p[p.length - 1]; torus(g, e.x, .03, '#8A5A34', 0, y0 + e.y, 0, PI / 2);
  [[-1, -1], [1, -1], [-1, 1], [1, 1]].forEach(([a, b]) => rod(g, [a * .36, .6, b * .27], [a * e.x * .72, y0 + e.y, b * e.x * .72], .018, '#8A5A34'));
  const W = '#D9A15F', D = '#B97C3E'; bx(g, .86, .1, .66, D, 0, 0, 0, .03); for (let r = 0; r < 5; r++) for (const [L, x, z, y] of [[.86, 0, .33, 0], [.86, 0, -.33, 0], [.66, .43, 0, 1], [.66, -.43, 0, 1]]) bx(g, y ? .07 : L, .1, y ? L : .07, r % 2 ? W : D, x, .08 + r * .1, z, .03); bx(g, .98, .08, .1, '#8A5A34', 0, .57, .35, .035); bx(g, .98, .08, .1, '#8A5A34', 0, .57, -.35, .035); [-1, 1].forEach(k => bx(g, .1, .08, .78, '#8A5A34', k * .45, .57, 0, .035)); return g;
};

// a game controller, held with both hands
export const gamepad = (k = 1, c = '#2E3A4C') => {
    const g = G();
    bx(g, .56, .25, .12, shiny(c, { roughness: .4 }), 0, -.1, 0, .06);
    [-1, 1].forEach(q => { const a = add(g, new THREE.CapsuleGeometry(.12, .24, 8, 24), shiny(c, { roughness: .4 }), q * .33, -.08, .01, 0, 0, q * .42); a.scale.z = .62; });
    bx(g, .15, .05, .03, '#C9D2D8', -.24, .015, .06, .01); bx(g, .05, .15, .03, '#C9D2D8', -.24, -.035, .06, .01);
    [['#59C08A', 0, -.06], ['#EF5A5A', .06, 0], ['#4FA8EE', -.06, 0], ['#FFC93C', 0, .06]].forEach(([w, x, y]) => ball(g, .032, shiny(w), .24 + x, .04 + y, .065, 1, 1, .5));
    g.scale.setScalar(k);
    return g;
};
// «What do you give up?»: the same boy, room and hour, with the homework to do (0) or finished (1)
export const roomC = async (s, done) => {
    floor(s, PLANKS()); wall(s, 26, 5, done ? '#FFE6BF' : '#D5E6F6', 0, -3, 0, { dado: done ? '#F4C077' : '#94BCE2' });
    put(s, win(1.7, 1.5, '#FFFDF6', 2, 2), -2.35, -2.95, 0, 1, 1.6);
    { const k = clock(.52, 5, 0, { rim: '#E2734A' }); k.position.set(1.55, 2.62, -2.84); s.add(k); }
    put(s, schoolDesk(4.9, 1.2, 1.0), 0, .4); put(s, lampT(done ? '#00A47D' : '#F6B73C', 1.3), -2.05, .1, .2, 1, 1.0);
    if (done) {
        put(s, pileOfBooks(['#4E8FD6', '#F6B73C', '#00A47D'], 1.3), 1.5, .28, -.1, 1, 1.0);
        const p = G(); bx(p, .78, .98, .03, '#FFFFFF', 0, 0, 0, .01); for (let i = 0; i < 4; i++) bx(p, .56 - (i % 2) * .12, .035, .01, '#A9BDD0', -.02, .82 - i * .13, .018, .004);
        const t = G(); slab(t, tick(.95), .06, pm('#00A47D', { roughness: .3, clearcoat: .5 }), 0, 0, 0, .015); t.position.set(.1, .24, .05); p.add(t); p.rotation.set(-.16, -.14, 0); p.position.set(1.32, 1.0, .82); s.add(p);
    } else {
        put(s, openBook(.62, .8, '#4E8FD6'), 1.18, .48, -.14, 1, 1.0); put(s, sheet(.56, .7, .1), -1.02, .55, .16, 1, 1.0); put(s, sheet(.56, .7, 0), -.98, .5, .02, 1, .996);
        s.add(pencil([-.72, 1.02, .78], [-1.05, 1.03, .92], .02)); put(s, pileOfBooks(['#E2473C', '#F6B73C', '#00A47D', '#4E8FD6', '#8E6BD0'], 1.3), 2.0, .1, .16, 1, 1.0);
    }
    { const c = gamepad(.62, '#2E3A4C'); c.position.set(0, 1.22, .42); c.rotation.set(-.5, 0, 0); s.add(c); }
    await crowd(s, [[who('max', { hands: { r: [-.27, 1.17, .4, { dir: [.45, .1, .85], palm: [.9, 0, -.3], curl: .7 }], l: [.27, 1.17, .4, { dir: [-.45, .1, .85], palm: [-.9, 0, -.3], curl: .7 }] },
        turn: done ? [0, .1, .05] : [.12, .1, .02], look: [0, -.014], brow: done ? .2 : -.3, mouth: done ? 'open' : 'smile' }), 0, -.5, 0, .2]]);
    return { from: [0, 2.45, 8.8], at: [0, 1.62, -.2], fov: 18.4, sun: [-5, 7, 8], sunI: done ? 3.0 : 2.6, skyI: .76, sat: 1.18 };
};
