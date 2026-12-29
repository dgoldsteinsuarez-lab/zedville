// the clocks, the books and the desks of the activities to think in the long term (scenes/future.txt)
import * as THREE from 'three';
import { bx, pm, add, tex, coin, stack, slab, shape, win, door, tick, GOLD, WOOD, STEEL, GLASS } from './k2.js';
import { put, G, cyl, ball, torus, prism } from './kit.js';
import { tube, rod, shiny, lathe } from './pkit.js';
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
