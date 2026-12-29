// the places and the things of the game «The pact» (scenes/pact.txt): a street with two cafés, one of them inside, and the till
import * as THREE from 'three';
import { bx, pm, add, plane, tex, floor, wall, win, door, coin, counter, pendant, shape, slab, GOLD, WOOD, PLANKS, TILES, STEEL, MARBLE } from './k2.js';
import { put, G, cyl, ball, torus, mat } from './kit.js';
import { sky, cloud, hill, lawn, tree, lamp, bench, house, STEEL_C } from './out.js';
import { people } from './people.js';
const { PI, sin, cos } = Math;
export const GREENC = '#00A47D';
export const REDC = '#E2473C';
export const PI2 = Math.PI / 2;
const lit = (c, i) => new THREE.MeshStandardMaterial({ color: c, emissive: c, emissiveIntensity: i, roughness: .8 });

// a mug on its saucer, with steam if it is hot
export const mugP = (c = '#FFFFFF', { saucer = 1, steam = 0, coffee = 1 } = {}) => { const g = G(), M = pm(c, { roughness: .2, clearcoat: .7, side: 2 }); if (saucer) cyl(g, .16, .12, .018, '#FFFFFF', 0, 0, 0); add(g, new THREE.LatheGeometry([[0, .012], [.06, .012], [.088, .05], [.1, .16], [.09, .162], [.08, .06], [0, .03]].map(p => new THREE.Vector2(...p)), 44), M); if (coffee) cyl(g, .091, .089, .004, '#6E4326', 0, .138, 0); torus(g, .047, .014, M, .115, .09, 0); if (steam) { const S = new THREE.MeshPhysicalMaterial({ color: '#FFFFFF', transparent: true, opacity: .3, roughness: 1 }); [[-.03, 0], [.035, 1.7]].forEach(([x, f], i) => add(g, new THREE.TubeGeometry(new THREE.CatmullRomCurve3([0, 1, 2, 3, 4].map(k => new THREE.Vector3(x + sin(k * 1.6 + f) * .026, .19 + k * .055 + i * .02, 0))), 30, .0105, 10), S)); } return g; };
// a discount voucher: a paper with a dashed edge and a cup, never a word
const VT = {}; const voucherT = c => VT[c] ??= tex(256, 128, (k, W, H) => { k.fillStyle = '#FFF8E4'; k.fillRect(0, 0, W, H); k.strokeStyle = c; k.lineWidth = 9; k.setLineDash([16, 11]); k.strokeRect(13, 13, W - 26, H - 26); k.setLineDash([]); k.fillStyle = c; k.beginPath(); k.roundRect(98, 42, 54, 48, [4, 4, 20, 20]); k.fill(); k.lineWidth = 8; k.beginPath(); k.arc(154, 62, 12, -1.5, 1.6); k.stroke(); });
export const voucher = (w = .3, c = REDC, curl = .1) => { const p = new THREE.PlaneGeometry(w, w / 2, 14, 1), P = p.attributes.position; for (let i = 0; i < P.count; i++) P.setZ(i, sin((P.getX(i) / w + .5) * PI) * w * curl); p.computeVertexNormals(); return new THREE.Mesh(p, new THREE.MeshPhysicalMaterial({ map: voucherT(c), side: 2, roughness: .7 })); };
export const pad = (w = .3, h = .06, c = REDC) => { const g = G(); for (let i = 0; i < 5; i++) { const b = bx(g, w, h / 5, w / 2, i % 2 ? '#F3E7C8' : '#FFFBEF', (i % 2) * .004, i * h / 5, 0, .002); b.rotation.y = (i % 3 - 1) * .02; } const v = voucher(w * .98, c, 0); v.rotation.x = -PI / 2; v.position.y = h + .003; g.add(v); return g; };
// the price board, with nothing on it
export const slate = (w = .7, h = .9) => { const g = G(); bx(g, w, h, .04, WOOD('#B9824C', '#8E5E30'), 0, 0, 0, .012); bx(g, w - .1, h - .1, .012, pm('#2F4A44', { roughness: .85 }), 0, .05, .02, .004); return g; };

// the café's furniture
export const bistro = () => { const g = G(); cyl(g, .47, .47, .045, WOOD('#E6B985', '#C6935C'), 0, .7, 0); cyl(g, .035, .035, .68, '#3C5A66', 0, .02, 0); cyl(g, .23, .27, .03, '#3C5A66', 0, 0, 0); return g; };
export const chairP = (c = GREENC) => { const g = G(), M = pm(c, { roughness: .5 }); cyl(g, .24, .24, .05, M, 0, .43, 0); [[-1, -1], [1, -1], [-1, 1], [1, 1]].forEach(([a, b]) => { const l = cyl(g, .018, .018, .44, WOOD(), a * .15, 0, b * .15); l.rotation.set(b * .08, 0, -a * .08); }); [-1, 1].forEach(k => cyl(g, .018, .018, .5, WOOD(), k * .17, .45, -.2)); bx(g, .42, .22, .04, M, 0, .74, -.2, .018); return g; };
export const espresso = (c = REDC) => { const m = G(); bx(m, 1.15, .62, .55, pm(c, { roughness: .25, clearcoat: .8 }), 0, .1, 0, .08); bx(m, 1.1, .08, .6, STEEL, 0, 0, .03, .02); bx(m, 1.05, .05, .5, STEEL, 0, .72, 0, .02); [-.28, .28].forEach(x => { cyl(m, .07, .07, .1, STEEL_C, x, .36, .32, { metalness: .8, roughness: .25 }); bx(m, .04, .04, .22, '#2B3238', x, .39, .42, .015); cyl(m, .06, .05, .1, '#FFFFFF', x, .08, .3, { roughness: .25 }); }); [-.35, -.15, .05, .25].forEach(x => cyl(m, .06, .05, .1, '#FFFFFF', x, .77, 0, { roughness: .25 })); return m; };
export const cakes = (k = 1) => { const d = G(); cyl(d, .3, .3, .02, '#FFFFFF', 0, .14, 0); cyl(d, .05, .1, .14, '#FFFFFF', 0, 0, 0); for (let i = 0; i < 7; i++) add(d, new THREE.TorusGeometry(.065, .035, 14, 30), ['#F49BAE', '#8A5A3C', '#F6D27A'][i % 3], cos(i * .9) * .19, .185 + (i === 6 ? .06 : 0), sin(i * .9) * .19, PI / 2); d.scale.setScalar(k); return d; };
const mugsOn = (s, x0, x1, y, z, step = .34, cs = ['#EF6F6F', '#FFFFFF', '#F6B73C', '#4E8FD6']) => { let i = 0; for (let x = x0; x <= x1; x += step) put(s, mugP(cs[i++ % 4], { saucer: 0, coffee: 0 }), x, z, .5, 1.15, y); };

// a café from the street. out: which way its door is (1 = right). state: open, shut (blinds of the shop down, awning rolled)
export const cafeFront = ({ c = '#FBEBD0', awn = GREENC, out = 1, shut = false, dim = false, blinds = false, seat = null } = {}) => {
  const g = G(), W = 5, H = 5, D = 3, z = D / 2, F = '#FFFDF6';
  bx(g, W, H, D, c, 0, 0, 0, .05); bx(g, W + .1, .34, D + .1, '#D8C6A8', 0, 0, 0, .03); bx(g, W + .34, .24, D + .34, F, 0, H - .02, 0, .05); bx(g, W + .1, .13, D + .1, F, 0, 3.0, 0, .03);
  [-1.55, 0, 1.55].forEach(x => { put(g, win(.78, 1.0, F, 2, 2), x, z, 0, 1, 3.55); const b = G(); bx(b, .95, .15, .2, '#C9745A', 0, 0, 0, .03); for (let k = 0; k < 8; k++) ball(b, .075, ['#FF8FA3', '#5DB95F', '#FFD166'][k % 3], -.38 + k * .11, .18, .02); put(g, b, x, z + .15, 0, 1, 3.33); });
  // the shop window sticks out a little; inside, warm light and cakes
  const X = -out * .72, w = 2.9, y0 = .8, h = 1.6, wood = WOOD('#A9713F', '#80512A');
  bx(g, w + .24, y0 - .12, .4, awn === GREENC ? '#0B7F63' : '#B8362D', X, .1, z + .1, .03); bx(g, w + .3, .12, .62, wood, X, y0 - .12, z + .2, .02); bx(g, w + .3, .12, .62, wood, X, y0 + h, z + .2, .02); [-1, 1].forEach(k => bx(g, .12, h + .1, .55, wood, X + k * (w / 2 + .07), y0 - .05, z + .18, .02));
  plane(g, w, h, lit(dim ? '#FFD9A0' : '#FFE6B8', dim ? .35 : .62), X, y0 + h / 2, z + .012);
  if (shut) shutterP(g, w + .1, h + .06, X, y0 - .03, z + .44);
  else { [-.95, 0, .95].forEach((x, i) => { cyl(g, .008, .008, .3, '#40525C', X + x, y0 + h - .3, z + .2); ball(g, .1, '#FFF3CF', X + x, y0 + h - .34, z + .2, 1, .8, 1, { emissive: '#FFDf90', emissiveIntensity: 1.4 }); }); if (!blinds) { put(g, cakes(1), X - .8, z + .24, 0, 1, y0); put(g, cakes(.9), X + .85, z + .24, 0, 1, y0); [-.28, .05, .36].forEach((x, i) => put(g, mugP(['#FFFFFF', '#F6B73C', '#4E8FD6'][i], { coffee: 0 }), X + x, z + .26, .4, 1.25, y0)); } else for (let i = 0; i < 15; i++) { if (seat && i > 5 && i < 10) continue; const q = bx(g, w, .016, .085, '#FFFDF6', X, y0 + .06 + i * .104, z + .46, .004); q.rotation.x = .7; } }
  // the door
  const dx = out * 1.72; bx(g, 1.16, 2.36, .16, wood, dx, .12, z + .02, .03); if (shut) shutterP(g, .98, 2.2, dx, .14, z + .12); else { bx(g, .96, 2.18, .08, awn === GREENC ? '#0B7F63' : '#B8362D', dx, .14, z + .08, .02); plane(g, .66, 1.25, lit('#FFE6B8', dim ? .3 : .6), dx, 1.5, z + .126); ball(g, .045, GOLD, dx + out * -.36, 1.12, z + .16); }
  bx(g, 1.5, .1, .7, '#CDBB9D', dx, 0, z + .3, .03);
  // the awning, open or rolled up
  if (shut) { const r = add(g, new THREE.CylinderGeometry(.14, .14, W + .1, 28), awn, 0, 2.78, z + .22, 0, 0, PI / 2); bx(g, W + .16, .1, .4, F, 0, 2.88, z + .16, .03); r.userData = {}; }
  else { const n = 11, q = (W + .2) / n, a = G(); for (let i = 0; i < n; i++) { const m = i % 2 ? '#FFFDF6' : awn, x = -(W + .2) / 2 + q * (i + .5), b = bx(a, q - .003, .04, 1.15, m, x, 0, 0, .008); b.position.set(x, -.2, .54); b.rotation.x = .4; const s = new THREE.Shape(); s.moveTo(-q / 2, 0); s.lineTo(q / 2, 0); s.absarc(0, 0, q / 2, 0, -PI, true); slab(a, s, .03, mat(m), x, -.41, 1.06, .002); } a.position.set(0, 2.98, z); g.add(a); }
  return g;
};
const shutterP = (g, w, h, x, y, z) => { const S = pm('#B9C4CA', { roughness: .45, metalness: .25 }), n = Math.round(h / .13); for (let i = 0; i < n; i++) bx(g, w, h / n - .012, .05, S, x, y + i * h / n, z, .016); bx(g, w + .04, .08, .09, '#8D9AA2', x, y, z + .01, .02); };

/* the street of the cover and of the five endings, always from the same place: left the player's café, right Otto's.
   o: { left, right: cafeFront's options, light, sky: [top, bottom], sunAt, coinSun, tables: how many each, F } */
export const streetP = (s, { left = {}, right = {}, top = '#1F86DE', low = '#A5DAF7', grass = '#8FD07E', coinSun = [0, 6.1, -14], sunR = .95, clouds = true, far = 1 } = {}) => {
  sky(s, -34, { a: top, b: low }); lawn(s, grass, 120, 60, -26);
  if (clouds) { cloud(s, -5.6, 7.4, -24, .62); cloud(s, 5.2, 7.9, -24, .7); }
  if (coinSun) { const k = coin(sunR); k.position.set(...coinSun); k.traverse(m => { if (m.isMesh) { m.material = m.material.clone(); m.material.emissive = new THREE.Color('#F0A81E'); m.material.emissiveIntensity = .5; } }); s.add(k); const o = add(s, new THREE.CylinderGeometry(sunR * 1.22, sunR * 1.22, .02, 64), lit('#FFE9A6', .75), ...coinSun, PI / 2); o.position.z -= .4; }
  [[-9.5, '#F9C7A0', '#C9604A'], [-6.4, '#CFE3F5', '#4F7FA8'], [-3.3, '#F6E08F', '#2F9E86'], [3.3, '#F5C6CF', '#7A5FA8'], [6.4, '#D3EBD0', '#C9745A'], [9.5, '#FBE3BE', '#4F7FA8']].forEach(([x, c, r], i) => put(s, house(2.9, 3.6 + (i % 3) * .3, 2.2, c, r), x * 1.0, -15 + Math.abs(x) * .16, 0, 1.25));
  // the ground: two pavements and the road that goes away between them
  bx(s, 60, .1, 34, '#EADBC2', 0, -.1, -3, .01); bx(s, 3.7, .06, 40, '#6E7A84', 0, -.05, -2, .01); [-1, 1].forEach(k => bx(s, .16, .12, 40, '#D8CBB2', k * 1.93, -.04, -2, .03)); for (let z = -18; z < 9; z += 1.5) if (z < .4 || z > 4.0) bx(s, .11, .012, .8, '#F4F4EC', 0, .008, z, .002);
  for (let i = -3; i <= 3; i++) bx(s, .32, .014, 2.1, '#FBFBF5', i * .52, .01, 2.35, .003);
  for (let z = -8; z < 9; z += 1.6) [-1, 1].forEach(k => bx(s, 9, .006, .02, '#D5C6AA', k * 6.5, .0, z, .001));
  put(s, cafeFront({ out: 1, awn: GREENC, ...left }), -4.55, -1.55, .5); put(s, cafeFront({ out: -1, awn: REDC, c: '#F4E3E0', ...right }), 4.55, -1.55, -.5);
  if (far) { put(s, tree(3.3, 0), -2.75, -6.6); put(s, tree(3.1, 1), 2.8, -6.4); put(s, tree(2.7, 0), -2.5, -10.2); put(s, tree(2.7, 0), 2.5, -10.4); [-1, 1].forEach(k => put(s, lamp(3.2), k * 2.25, -3.4)); }
};
// tables outside: at = [x, z], with their two chairs
export const terrace = (s, x, z, c, ry = 0) => { const g = G(); g.add(bistro()); put(g, chairP(c), -.72, 0, PI / 2 - .25); put(g, chairP(c), .72, 0, -PI / 2 + .25); put(s, g, x, z, ry); return g; };
export const SITP = { sit: .5, feet: { l: [.1, 0, .36], r: [-.1, 0, .36] }, hands: { l: [.17, .8, .34, {}], r: [-.17, .8, .34, {}] } };
export const WALK = { feet: { l: [.09, 0, .27], r: [-.09, .05, -.26] }, hands: { l: [.27, .86, -.14], r: [-.27, .9, .22] } };
export const WALK2 = { feet: { l: [.09, .05, -.26], r: [-.09, 0, .27] }, hands: { l: [.27, .9, .22], r: [-.27, .86, -.14] } };

// the player's café inside, always from the same place: six tables, the bar at the back
export const SIX = [[-3.25, -.85], [0, -.85], [3.25, -.85], [-3.25, 1.75], [0, 1.75], [3.25, 1.75]];
export const cafeRoom = (s, { wallC = '#FBEFD6', dado = '#1D9C7B' } = {}) => {
  floor(s, PLANKS('#D9A873', '#B98450'), 60, 40, 3); wall(s, 30, 6.4, wallC, 0, -4.4, 0, { dado, top: '#FFFDF6' });
  // the window: light, but neither the street nor the weather
  { const g = G(); plane(g, 2.7, 1.75, lit('#F3F8F6', .8), 0, .875, .02); [-1, 1].forEach(k => bx(g, .1, 1.85, .12, '#FFFDF6', k * 1.38, -.04, .05)); [0, 1].forEach(k => bx(g, 2.9, .1, .12, '#FFFDF6', 0, k * 1.75 - .06, .05)); bx(g, .05, 1.75, .07, '#FFFDF6', 0, 0, .05, .01); bx(g, 3.1, .08, .3, '#FFFDF6', 0, -.12, .12, .02); [-1, 1].forEach(k => { for (let i = 0; i < 5; i++) cyl(g, .075, .085, 1.8, i % 2 ? '#F6C36B' : '#F2B14A', k * (.98 + i * .1), -.02, .15); }); put(s, g, -4.05, -4.28, 0, 1.12, 2.05); }
  plane(s, 6.6, 1.35, TILES('#FFFFFF', '#CFE0DC', 6), 2.2, 2.35, -4.28, 0, 0, 1.2); [2.35, 3.15].forEach(y => bx(s, 5.6, .07, .32, WOOD(), 2.3, y, -4.1, .015)); mugsOn(s, -.3, 4.9, 2.42, -4.05, .37); mugsOn(s, -.1, 4.9, 3.22, -4.05, .41, ['#4E8FD6', '#F6B73C', '#FFFFFF', '#2FA98C']);
  put(s, counter(6.2, 1.1, .85, { n: 5, panel: '#F6EAD0' }), 2.35, -2.95); put(s, espresso('#2FA98C'), 3.95, -3.0, -.05, 1.12, 1.1); put(s, cakes(1.15), .15, -2.85, 0, 1, 1.1); { const t = registerP(1); t.scale.setScalar(.36); t.position.set(1.0, 1.1, -2.85); s.add(t); }
  [-3.25, 0, 3.25].forEach(x => put(s, pendant('#F6B73C', 4.35, 2.2), x, .2, 0, 1.25));
  SIX.forEach(([x, z]) => terrace(s, x, z, '#2FA98C'));
};

// the till: 2 full to the brim, 1 a few coins, 0 only one
export const registerP = (n = 2) => {
  const g = G(), B = pm('#0B7F63', { roughness: .3, clearcoat: .8 }), B2 = pm('#086A52', { roughness: .35, clearcoat: .6 }), K = '#FFFDF6';
  bx(g, 2.1, .62, 1.5, B, 0, 0, 0, .09); { const t = G(); bx(t, 1.9, .95, 1.0, B, 0, 0, 0, .14); t.position.set(0, .58, -.16); t.rotation.x = -.12; g.add(t); } bx(g, 1.3, .52, .42, B2, 0, 1.5, -.3, .08); bx(g, 1.12, .34, .06, pm('#EAF7F4', { roughness: .2, clearcoat: 1, emissive: '#CFEFE4', emissiveIntensity: .35 }), 0, 1.6, -.08, .03); { const c = coin(.13); c.position.set(0, 1.77, -.03); g.add(c); }
  for (let r = 0; r < 3; r++) for (let i = 0; i < 4; i++) { const b = cyl(g, .095, .1, .09, r === 0 && i === 3 ? '#F6B73C' : i === 3 ? '#EF6F6F' : K, -.45 + i * .3, .8 + r * .24, .43 - r * .035, { roughness: .35 }); b.rotation.x = PI / 2 - .12; }
  // the drawer
  const d = G(), w = 1.86, L = 1.15; bx(d, w, .04, L, '#8A5A34', 0, 0, L / 2, .01); [-1, 1].forEach(k => bx(d, .05, .3, L, '#A9713F', k * (w / 2 - .025), 0, L / 2, .015)); bx(d, w, .34, .07, B2, 0, -.02, L, .03); bx(d, .5, .07, .08, GOLD, 0, .12, L + .05, .03); [-.31, .31].forEach(x => bx(d, .03, .2, L - .06, '#A9713F', x, 0, L / 2, .01)); d.position.set(0, .16, .7); g.add(d);
  const C = (x, y, z, rx = 0, rz = 0, r = .15) => { const c = coin(r); c.rotation.set(-PI / 2 + rx, 0, rz); c.position.set(x, y, z); g.add(c); };
  if (n === 2) { let k = 7; const R = () => (k = (k * 16807) % 2147483647) / 2147483647; for (let l = 0; l < 9; l++) for (let i = 0; i < 26 - l * 2; i++) C((R() - .5) * (1.66 - l * .13), .23 + l * .048, 1.22 + (R() - .5) * (.92 - l * .07), (R() - .5) * .7, (R() - .5) * .8); [[-1.16, .03, 1.15, .02], [1.18, .03, 1.2, 0], [1.24, .03, 1.62, .02], [-1.12, .03, 1.7, 0], [.34, .03, 2.1, 0], [-.4, .03, 2.16, .01]].forEach(a => C(...a)); }
  if (n === 1) [[-.62, 1.5, 3], [-.02, 1.42, 4], [.62, 1.5, 2]].forEach(([x, z, up]) => { for (let i = 0; i < up; i++) C(x + (i % 2) * .03, .215 + i * .045, z - (i % 2) * .03, 0, 0, .21); });
  if (n === 0) C(.0, .34, 1.46, .75, 0, .21);
  return g;
};

// where the two chairs of a table are, for whoever sits on them: k = -1 the left one, 1 the right one
export const seatP = (x, z, ry = 0, k = -1) => [x + k * .72 * cos(ry), z - k * .72 * sin(ry), ry - k * (PI / 2 - .3)];

/* only a hand and its sleeve, coming from outside the picture: the player's, whose face is never seen.
   at: where the wrist is; dir: where the fingers point; palm: where the palm looks; from: where the sleeve comes from */
export const handP = async (s, { at, dir, palm, from, curl = .6, thumb = -1, fan = 0, skin = '#D9A07A', sleeve = GREENC, k = 1.25 }) => {
  const [p] = await people([{ skin, hands: { local: 1, r: [-.2, 1.0, .34, { dir, palm, curl, thumb, fan }] } }]), w = new THREE.Vector3(...p.userData.arm.r[2]), c = w.clone().addScaledVector(new THREE.Vector3(...dir).normalize(), .075), g = G(), v = new THREE.Vector3();
  p.updateMatrixWorld(true); p.traverse(m => { if (!m.isMesh) return; const P = m.geometry.attributes.position, I = m.geometry.index, near = []; for (let i = 0; i < P.count; i++) near.push(v.fromBufferAttribute(P, i).applyMatrix4(m.matrixWorld).distanceTo(c) < .15); const ix = []; for (let i = 0; i < I.count; i += 3) { const a = I.getX(i), b = I.getX(i + 1), d = I.getX(i + 2); if (near[a] && near[b] && near[d]) ix.push(a, b, d); } if (!ix.length || m.material.color.getHexString() !== 'ffffff') return; const e = m.geometry.clone(); e.setIndex(ix); const o = new THREE.Mesh(e, m.material); o.applyMatrix4(m.matrixWorld); g.add(o); });
  g.children.forEach(o => o.position.sub(w)); g.scale.setScalar(k); g.position.set(...at); s.add(g);
  const A = new THREE.Vector3(...at).addScaledVector(new THREE.Vector3(...dir).normalize(), -.012), B = new THREE.Vector3(...from), M = A.clone().lerp(B, .5).add(new THREE.Vector3(0, -.05, 0)), cv = new THREE.CatmullRomCurve3([A, A.clone().lerp(M, .4), M, B]);
  const t = new THREE.TubeGeometry(cv, 40, 1, 24), Q = t.attributes.position, o = new THREE.Vector3(), L = pm(sleeve, { roughness: .85 }); for (let i = 0; i <= 40; i++) { cv.getPointAt(i / 40, o); const r = (.062 + .035 * (i / 40)) * k; for (let j = 0; j <= 24; j++) { const q = i * 25 + j; v.fromBufferAttribute(Q, q).sub(o).multiplyScalar(r).add(o); Q.setXYZ(q, v.x, v.y, v.z); } } t.computeVertexNormals(); add(s, t, L);
  const cuff = add(s, new THREE.TorusGeometry(.056 * k, .017 * k, 14, 40), L, A.x, A.y, A.z); cuff.quaternion.setFromUnitVectors(new THREE.Vector3(0, 0, 1), cv.getTangentAt(0.02)); return g;
};
