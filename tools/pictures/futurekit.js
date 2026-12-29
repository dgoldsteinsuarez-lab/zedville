// the clocks, the books and the desks of the activities to think in the long term (scenes/future.txt)
import * as THREE from 'three';
import { bx, pm, add, tex, coin, stack, GOLD, WOOD, STEEL } from './k2.js';
import { put, G, cyl, ball, torus } from './kit.js';
import { tube, rod, shiny } from './pkit.js';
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
