// Zedville's people, in the style of the supermarket's girl: a big round head, big shiny eyes, rosy cheeks, a short soft body
import * as THREE from 'three';
import { cl, ss, ell, sph, cap, rbox, U, cut, both, rot, smin, smax, mesh, mixn } from './sdf.js';
const { abs, sin, cos, min, max, hypot, atan2, PI, sqrt, exp } = Math;
const lin = c => new THREE.Color(c).toArray(); const mx = (a, b, t) => [mixn(a[0], b[0], t), mixn(a[1], b[1], t), mixn(a[2], b[2], t)];
const REG = new Map();
export function matOf(key) {
  if (!REG.has(key)) {
    let m; const page = typeof document !== 'undefined';
    if (key.startsWith('eye:')) m = page ? eyeMat(JSON.parse(key.slice(4))) : {};
    else if (key.startsWith('mouth:')) m = page ? mouthMat(JSON.parse(key.slice(6))) : {};
    else { const o = JSON.parse(key); if (o.sheenColor) o.sheenColor = new THREE.Color(o.sheenColor); m = new THREE['MeshPhysicalMaterial'](o); }
    m.key = key; REG.set(key, m);
  }
  return REG.get(key);
}
const PM = o => matOf(JSON.stringify(o)); const vc = (o = {}) => PM({ vertexColors: true, color: '#ffffff', roughness: .55, ...o });
const SKINM = vc({ roughness: .48, sheen: .35, sheenColor: '#FF9E78', sheenRoughness: .45 }), CLOTH = vc({ roughness: .86, sheen: .2, sheenColor: '#FFFFFF', sheenRoughness: .6 }), LEATHER = vc({ roughness: .36, clearcoat: .2 });
const HAIRM = vc({ roughness: .36, clearcoat: .35, clearcoatRoughness: .3 });
const SKINLID = c => PM({ color: '#' + new THREE.Color(c).multiplyScalar(.93).getHexString(), roughness: .5 });
const Q = { head: .0115, body: .013 }; export const quality = q => Object.assign(Q, q);

// ---- what is painted: the eyes and an open mouth
const EA = .1, EB = .122; // half the width and half the height of an eye (the head is 1 high)
function canvas(n = 512) { const k = document.createElement('canvas'); k.width = k.height = n; return [k, k.getContext('2d', { willReadFrequently: true })]; }
function paintedMat(k, o = {}) { const t = new THREE.CanvasTexture(k); t.colorSpace = THREE.SRGBColorSpace; return new THREE.MeshPhysicalMaterial({ map: t, roughness: .22, clearcoat: .5, clearcoatRoughness: .04, emissive: '#ffffff', emissiveMap: t, emissiveIntensity: .22, ...o }); }
function eyeMat({ c, x = 0, y = 0, lid = 0 }) {
  const [k, g] = canvas(), n = 512, sx = n / 2 / EA, sy = n / 2 / EB, col = new THREE.Color(c), h = q => '#' + q.getHexString();
  let gr = g.createLinearGradient(0, 0, 0, n); gr.addColorStop(0, '#C9D3E4'); gr.addColorStop(.3, '#F6F8FC'); gr.addColorStop(1, '#FFFFFF'); g.fillStyle = gr; g.fillRect(0, 0, n, n);
  g.save(); g.translate(n / 2 + x * sx, n / 2 - y * sy); g.scale(sx, sy); const r = .081;
  const disc = (X, Y, R, f, a = 1, ry = R) => { g.globalAlpha = a; g.fillStyle = f; g.beginPath(); g.ellipse(X, Y, R, ry, 0, 0, 2 * PI); g.fill(); g.globalAlpha = 1; };
  disc(0, 0, r, h(col.clone().multiplyScalar(.16)));
  gr = g.createLinearGradient(0, -r, 0, r); gr.addColorStop(0, h(col.clone().multiplyScalar(.28))); gr.addColorStop(.5, h(col)); gr.addColorStop(1, h(col.clone().lerp(new THREE.Color('#FFC07A'), .62))); disc(0, 0, r * .9, gr);
  disc(0, -.002, r * .54, '#120B0A'); disc(0, r * .52, r * .5, h(col.clone().lerp(new THREE.Color('#FFD9A0'), .7)), .3, r * .22);
  disc(r * .36, -r * .34, r * .25, '#FFFFFF', .97); disc(-r * .4, r * .36, r * .12, '#FFFFFF', .75); g.restore();
  gr = g.createLinearGradient(0, 0, 0, n * .42); gr.addColorStop(0, 'rgba(50,30,45,.5)'); gr.addColorStop(1, 'rgba(50,30,45,0)'); g.fillStyle = gr; g.fillRect(0, 0, n, n * .42); return paintedMat(k);
}
function mouthMat({ kind }) {
  const [k, g] = canvas(256), n = 256; g.fillStyle = '#5E1A1C'; g.fillRect(0, 0, n, n); const gr = g.createLinearGradient(0, 0, 0, n); gr.addColorStop(0, 'rgba(30,5,8,.7)'); gr.addColorStop(.6, 'rgba(30,5,8,0)'); g.fillStyle = gr; g.fillRect(0, 0, n, n);
  g.fillStyle = '#E8707A'; g.beginPath(); g.ellipse(n / 2, n * (kind === 'o' ? 1.02 : .98), n * .36, n * .3, 0, 0, 2 * PI); g.fill(); if (kind === 'open') { g.fillStyle = '#FFFDF8'; g.beginPath(); g.roundRect(n * .14, -20, n * .72, n * .27, 18); g.fill(); } return paintedMat(k, { roughness: .4, clearcoat: .2 });
}
const tube = (pts, r, m, flat = 1) => { // a tapered brushstroke through points
  const c = new THREE.CatmullRomCurve3(pts.map(p => new THREE.Vector3(...p))), n = 30, g = new THREE.TubeGeometry(c, n, 1, 10), P = g.attributes.position, v = new THREE.Vector3();
  for (let i = 0; i <= n; i++) { const t = i / n, o = c.getPointAt(t), w = Array.isArray(r) ? (t < .5 ? mixn(r[0], r[1], ss(0, 1, t * 2)) : mixn(r[1], r[2], ss(0, 1, t * 2 - 1))) : r; for (let j = 0; j <= 10; j++) { const q = i * 11 + j; v.fromBufferAttribute(P, q).sub(o).multiplyScalar(w); v.z *= flat; P.setXYZ(q, o.x + v.x, o.y + v.y, o.z + v.z); } } g.computeVertexNormals(); return new THREE.Mesh(g, m);
};

/* the head: about 1 unit high (chin -.46, crown .5), looking at +z */
export function head({ skin = '#F7CBAB', hair = 'bob', color = '#4A2A20', eyes = '#7A4A28', mouth = 'smile', sex = 'f', brow = 0, age = 0, glasses = null, look = [0, 0], blush = 1, beard = 0, hat = null, kid = 0, tie = '#F0607A', mood = 'open', moustache = 0, shades = null } = {}) { look = look.map(v => Math.max(-.028, Math.min(.028, v)));
  const g = new THREE.Group(), man = sex === 'm' && !kid, ex = .192, ey = -.035 - kid * .02;
  // a wide soft head: the cheeks are the widest part, a small chin
  const jaw = man ? .395 : kid ? .425 : .405, chin = man ? ell(0, -.36, .13, .2, .1, .17) : ell(0, -.345, .15, .16, .085, .15);
  const base = U(.15, ell(0, .085, -.045, .445, .42, .435), ell(0, -.135, .035, jaw, .285, .36), chin);
  const cheeks = U(.1, ell(-.215, -.175, .185, .17, .15, .16), ell(.215, -.175, .185, .17, .15, .16));
  const nose = man ? U(.03, cap([0, -.07, .4], [0, -.13, .438], .02, .034), ell(0, -.135, .44, .045, .034, .034)) : ell(0, -.128, .418, .034, .026, .032);
  const ears = [-1, 1].map(k => cut(ell(k * .435, -.115, -.03, .062, .105, .066), ell(k * .478, -.11, -.0, .038, .07, .04), .02));
  const skinF = (x, y, z) => { let d = base(x, y, z); d = smin(d, cheeks(x, y, z), .13); d = smin(d, nose(x, y, z), .035); d = smin(d, min(ears[0](x, y, z), ears[1](x, y, z)), .03);
    for (const k of [-1, 1]) d += .013 * exp(-(((x - k * ex) / .1) ** 2 + ((y - ey) / .125) ** 2) * 1.1) * ss(.1, .25, z); return d; }; // a slight hollow where each eye goes
  const S = lin(skin), dark = S[0] < .32, red = mx(S, lin(dark ? '#B8402C' : '#FF6A4C'), dark ? .5 : .55), dk = mx(S, lin('#7A3A28'), .4), BR = lin(color);
  const paint = (x, y, z) => { let c = S; if (z > 0) for (const k of [-1, 1]) c = mx(c, red, .78 * blush * exp(-((x - k * .275) ** 2 / .0135 + (y + .172) ** 2 / .0085))); c = mx(c, red, .42 * exp(-(x * x / .0016 + (y + .128) ** 2 / .0011)) * ss(.3, .38, z)); if (abs(x) > .4 && y < .05) c = mx(c, red, .4 * ss(.4, .46, abs(x)));
    c = mx(c, dk, .1 * ss(-.28, -.42, y)); if (age && z > .1) for (const k of [-1, 1]) { const r = hypot((x - k * .13) * 1.15, (y + .2) * .8); c = mx(c, dk, .34 * exp(-(((r - .085) / .006) ** 2)) * (abs(x) > .15 && y < -.13 && y > -.28 ? 1 : 0)); }
    if (beard) { const b = ss(-.17, -.24, y - abs(x) * .3) * ss(-.05, .08, z + .1) * ss(.0, .02, hypot(x / .105, (y + .235) / .05) - 1); c = mx(c, BR, .92 * b * beard); } return c; };
  const add = (geo, mt) => { const o = new THREE.Mesh(geo, mt); g.add(o); return o; };
  add(mesh(skinF, [-.56, -.52, -.55], [.56, .56, .55], Q.head, paint), SKINM);
  const zAt = (x, y, f = skinF) => { let z = .62; for (let i = 0; i < 60; i++) { const d = f(x, y, z); if (d < .0008) break; z -= max(.0008, d * .8); } return z; };
  // something painted, laid on the face: rx, ry half its size, bulge how much it swells
  const decal = (cx, cy, rx, ry, m, { bulge = .016, off = .0035, shape = null } = {}) => { const P = [], T = [], I = [], R = 12, N = 44; for (let i = 0; i <= R; i++) for (let j = 0; j < N; j++) { const a = j / N * 2 * PI, t = i / R; let u = cos(a) * t, v = sin(a) * t; if (shape) [u, v] = shape(u, v); const x = cx + u * rx, y = cy + v * ry; P.push(x, y, zAt(x, y) + off * (1 - t ** 6 * 1.4) + bulge * (1 - t * t)); T.push(u * .5 + .5, v * .5 + .5); }
    for (let i = 0; i < R; i++) for (let j = 0; j < N; j++) { const a = i * N + j, b = i * N + (j + 1) % N; I.push(a, a + N, b, b, a + N, b + N); } const o = new THREE.BufferGeometry(); o.setAttribute('position', new THREE.Float32BufferAttribute(P, 3)); o.setAttribute('uv', new THREE.Float32BufferAttribute(T, 2)); o.setIndex(I); o.computeVertexNormals(); return add(o, m); };
  const LASH = PM({ color: '#24130F', roughness: .45 }), line = (pts, r, m, f = 1, o = .006) => add(tube(pts.map(([x, y]) => [x, y, zAt(x, y) + o]), r, m, f).geometry, m);
  const browC = '#' + new THREE.Color(age ? '#CFC9C2' : color).multiplyScalar(age ? 1 : .62).getHexString(), BM = PM({ color: browC, roughness: .7 });
  for (const k of [-1, 1]) {
    if (mood === 'happy') line([-1, -.6, 0, .6, 1].map(t => [k * ex + t * EA * .9, ey - .02 + (1 - t * t) * .062]), [.007, .017, .007], LASH);
    else {
      decal(k * ex, ey, EA, EB, matOf('eye:' + JSON.stringify({ c: eyes, x: look[0] - k * .006, y: look[1] + .008 })));
      { const E = []; for (let i = 0; i <= 12; i++) { const a = PI * (.06 + i / 12 * .88); E.push([k * (ex + cos(a) * (EA + .012)), ey + sin(a) * (EB + .017)]); } line(E, [.004, .017, .004], SKINLID(skin), 1, .002); } const L = []; for (let i = 0; i <= 12; i++) { const a = PI * (-.06 + i / 12 * 1.03); L.push([k * (ex + cos(a) * (EA + .003)), ey + sin(a) * (EB + .003)]); } line(L, sex === 'f' ? [.004, .0175, .006] : [.004, .0135, .005], LASH, 1, .009);
      if (sex === 'f') line([[k * (ex + EA * .93), ey + EB * .34], [k * (ex + EA * 1.12), ey + EB * .47], [k * (ex + EA * 1.28), ey + EB * .7]], [.009, .007, .002], LASH, 1, .008);
    }
    const by = ey + .19, t = man ? .021 : .0125; line([[.085, .0 - brow * .035], [.15, .025 - brow * .01], [.215, .022 + brow * .008], [.275, -.012 + brow * .01]].map(([x, y]) => [k * (x + .01), by + y]), [t * .75, t, t * .3], BM, .7, .006);
  }
  const MM = PM({ color: dark ? '#4A1C16' : '#9C3A30', roughness: .5 }), my = -.245;
  if (mouth === 'smile') line([-1, -.5, 0, .5, 1].map(t => [t * .078, my + t * t * .036]), [.0065, .0105, .0065], MM);
  else if (mouth === 'flat') line([-1, 0, 1].map(t => [t * .05, my]), [.006, .009, .006], MM);
  else if (mouth === 'sad') line([-1, -.5, 0, .5, 1].map(t => [t * .06, my + .012 - t * t * .03]), [.006, .01, .006], MM);
  else if (mouth === 'o') { decal(0, my - .008, .036, .042, matOf('mouth:{"kind":"o"}'), { bulge: -.004, off: .004 }); }
  else { const D = (u, v) => [u, v > 0 ? v * .3 : v]; decal(0, my + .008, .094, .098, matOf('mouth:{"kind":"open"}'), { bulge: -.003, off: .004, shape: D }); line([-1, -.5, 0, .5, 1].map(t => [t * .1, my + .036 + t * t * .008 - .004]), [.005, .007, .005], MM); }
  if (glasses) { const mt = PM({ color: glasses, roughness: .25, clearcoat: .5 }); for (const k of [-1, 1]) { const z = zAt(k * ex, ey) + .055, r = add(new THREE.TorusGeometry(.142, .0125, 12, 44), mt); r.position.set(k * .183, ey - .004, z); r.rotation.y = k * .2; g.add(tube([[k * .315, ey + .03, z - .04], [k * .44, ey + .03, .16], [k * .462, ey, -.03]], .0115, mt)); } const z0 = zAt(0, ey) + .03; g.add(tube([[-.05, ey + .03, z0], [0, ey + .045, z0 + .008], [.05, ey + .03, z0]], .0115, mt)); }
  if (moustache) { const HM = PM({ color: '#' + new THREE.Color(color).multiplyScalar(.8).getHexString(), roughness: .6 }); for (const k of [-1, 1]) line([[.0, -.184], [.045, -.176], [.1, -.192], [.15, -.176]].map(([x, y]) => [k * x, y]), [.026, .033, .007], HM, .85, .012); }
  if (shades) { const L = PM({ color: shades, roughness: .1, clearcoat: 1 }), F = PM({ color: '#20272C', roughness: .3, clearcoat: .6 }); for (const k of [-1, 1]) { decal(k * .19, ey - .005, .172, .15, L, { bulge: .035, off: .05 }); const o = add(new THREE.TorusGeometry(.17, .02, 14, 48), F); o.scale.y = .88; o.position.set(k * .19, ey - .005, zAt(k * .19, ey) + .055); o.rotation.y = k * .24; g.add(tube([[k * .35, ey + .04, zAt(k * .19, ey) + .0], [k * .45, ey + .03, .16], [k * .468, ey, -.03]], .015, F)); } const z0 = zAt(0, ey) + .05; g.add(tube([[-.04, ey + .03, z0], [0, ey + .042, z0 + .008], [.04, ey + .03, z0]], .017, F)); }
  const HH = hairOf(hair, (x, y, z) => smin(base(x, y, z), cheeks(x, y, z), .13), { kid, man, tie }); if (HH) { const c0 = lin(color), c1 = mx(c0, lin('#E09A66'), .2), c2 = mx(c0, [0, 0, 0], .38); add(mesh(HH.f, HH.lo, HH.hi, Q.head * .92, (x, y, z) => { const s = HH.strand ? HH.strand(x, y, z) : 0; return mx(mx(c0, c1, cl(s)), c2, cl(-s)); }), HH.matte ? vc({ roughness: .85 }) : HAIRM); for (const [x, y, z, rx, ry, rz, R = .062] of HH.ties || []) { const t = add(new THREE.TorusGeometry(R, .027, 14, 30), PM({ color: tie, roughness: .6 })); t.position.set(x, y, z); t.rotation.set(rx, ry, rz); } }
  if (hat) g.add(hatOf(hat, base)); return g;
}
function hairOf(style, base, { kid, man }) {
  if (style === 'none') return null; const lo = [-.72, -.8, -.78], hi = [.72, .78, .62];
  const shell = (t, up = .03) => (x, y, z) => base(x, y - .012, z) - t - up * ss(.1, .5, y) - .014 * ss(0, -.3, z);
  const ang = (x, y, z) => atan2(x - .08, y + .62 - z * .22), far = (x, y, z) => ss(.03, .22, hypot(x, z) + max(0, .42 - y));
  const groove = (x, y, z, n = 46, a = .0045) => { const p = ang(x, y, z); return a * sin(p * n + 2.5 * sin(p * 6)) * far(x, y, z); };
  const strand = (x, y, z) => { const p = ang(x, y, z); return (sin(p * 46 + 2.5 * sin(p * 6)) * .22 + sin(p * 97) * .12) * far(x, y, z) + .55 * exp(-(((y - .3 + abs(x) * .25) / .07) ** 2)) - .08; }; // strands, and a soft band of light round the crown
  // the hair comes down at the front to fr(x); behind the ears it goes as low as the style says
  const front = fr => (x, y, z) => z > -.02 ? min((fr(x) - y) * .82, (z + .02) * 1.2) : (z + .02) * .8;
  const earGap = (x, y, z) => ell(.45, -.12, .0, .085, .12, .1)(abs(x), y, z);
  const fringe = x => .168 + .012 * sin(x * 62) + .006 * sin(x * 131) + .05 * ss(.05, .0, abs(x - .07)) - 2.2 * max(0, abs(x) - .27) ** 1.5; // a straight fringe with a small parting
  const sweep = x => x < .12 ? .335 - .9 * max(0, .12 - x) ** 1.35 : .335 - 2.7 * (x - .12) ** 1.45; // swept to one side
  const mid = x => .345 - 1.55 * abs(x) ** 1.35; // parted in the middle
  const O = { lo, hi, strand }; let f;
  if (style === 'short' || style === 'crop' || style === 'quiff') {
    const t = style === 'crop' ? .024 : .042, fr = x => (style === 'crop' ? .3 : .262) + .035 * sin((x + .1) * 8) - 2.8 * max(0, abs(x) - .24) ** 1.5, top = shell(t, style === 'crop' ? .012 : .06);
    f = (x, y, z) => { let d = top(x, y, z) + groove(x, y, z, 34, style === 'crop' ? .002 : .006); d = smax(d, front(fr)(x, y, z), .03); d = smax(d, -.15 - .17 * ss(-.05, -.28, z) - y, .03); return smax(d, -earGap(x, y, z), .015); };
    if (style !== 'crop') { const lift = style === 'quiff' ? .07 : 0, q = U(.05, ell(-.13, .39 + lift, .28, .19, .09, .12), ell(.09, .43 + lift, .25, .15, .085, .12), ell(-.27, .31, .22, .1, .09, .11)), f0 = f; f = (x, y, z) => smin(f0(x, y, z), q(x, y, z) + groove(x, y, z, 34, .009), .045); }
    return { ...O, f };
  }
  if (style === 'curly' || style === 'afro') { const R = style === 'afro' ? .15 : .082, top = shell(R, .05), fr = x => .255 - 1.8 * max(0, abs(x) - .16) ** 1.5; const cu = (x, y, z) => sin(x * 30 + 2 * sin(y * 19)) * sin(y * 29 + 2 * sin(z * 17)) * sin(z * 28 + 2 * sin(x * 21)); f = (x, y, z) => { let d = top(x, y, z) - cu(x, y, z) * .026; d = smax(d, front(fr)(x, y, z), .05); return smax(d, (style === 'afro' ? -.27 : -.24) - y, .06); }; return { lo: [-.75, -.6, -.8], hi: [.75, .85, .7], f, matte: 1, strand: (x, y, z) => cu(x, y, z) * 1.1 - .1 }; }
  if (style === 'hijab') { const o = ell(0, .06, -.04, .53, .51, .52), drape = U(.12, ell(0, -.36, 0, .42, .28, .4), ell(0, -.56, .03, .4, .16, .32)), face = ell(0, -.06, .52, .39, .375, .46); f = (x, y, z) => { const d = smin(o(x, y, z), drape(x, y, z), .14) + .008 * sin((y * 1.2 + abs(x) * .9 - z * .4) * 28) * ss(.1, -.22, y); return smax(d, -face(x, y, z), .035); }; return { lo: [-.66, -.8, -.7], hi: [.66, .66, .62], f, matte: 1, strand: () => 0 }; }
  const cover = (t = .045, up = .045) => { const top = shell(t, up); return (x, y, z) => top(x, y, z) + groove(x, y, z); };
  if (style === 'bob' || style === 'long' || style === 'fringe' || style === 'longfringe') {
    const isLong = style.startsWith('long'), fr = style.endsWith('fringe') ? fringe : sweep, L = isLong ? -.72 : -.36, c = cover(), bell = isLong ? U(.12, ell(0, .02, -.1, .5, .47, .44), ell(0, -.4, -.17, .47, .46, .31)) : U(.1, ell(0, .02, -.08, .5, .46, .45), ell(0, -.21, -.08, .515, .25, .4));
    f = (x, y, z) => { let d = smin(c(x, y, z), bell(x, y, z) + groove(x, y, z, 46, .005), .06); d = smax(d, front(fr)(x, y, z), .03); const face = ell(0, -.24, .46, .385, .5, .46)(x, y, z); d = smax(d, -max(face, y - fr(x)), .035); return smax(d, L - y + .03 * cos(x * 8), .05); };
    // the locks beside the face
    const lock = (x, y, z) => { const X = abs(x); return cap([.4, .1, .2], [.43, isLong ? -.42 : -.27, .12], .05, isLong ? .03 : .04)(X, y, z) + groove(x, y, z, 40, .005); }, f1 = f; f = (x, y, z) => smin(f1(x, y, z), lock(x, y, z), .05); return { ...O, lo: [-.7, L - .14, -.75], f };
  }
  // tied back: ponytail, bun, bunches - the ears show
  const fr = kid || style === 'bunches' ? fringe : style === 'bun' ? mid : sweep, c = cover(.036, .04);
  const back = (x, y, z) => { let d = c(x, y, z); d = smax(d, front(fr)(x, y, z), .03); d = smax(d, -earGap(x, y, z), .02); return smax(d, -.27 - .1 * ss(0, -.3, z) - y, .04); };
  const wisp = (x, y, z) => cap([.385, .1, .22], [.41, -.17, .17], .034, .01)(abs(x), y, z); let tail, ties;
  if (style === 'bun') { tail = (x, y, z) => ell(0, .635, -.1, .175, .15, .17)(x, y, z) + .008 * sin(atan2(z + .1, x) * 8 + y * 30); ties = [[0, .52, -.1, PI / 2 - .1, 0, 0, .125]]; }
  else if (style === 'bunches') { tail = (x, y, z) => { const X = abs(x); return U(.08, ell(.52, .27, -.1, .07, .07, .07), ell(.61, .22, -.09, .1, .11, .1), ell(.68, .07, -.07, .115, .17, .105), ell(.71, -.07, -.06, .085, .14, .085))(X, y, z) + .009 * sin(atan2(X - .5, y - .3) * 30 + z * 30); }; ties = [[.5, .285, -.1, .25, PI / 2 - .3, 0], [-.5, .285, -.1, .25, -PI / 2 + .3, 0]]; }
  else { tail = (x, y, z) => U(.08, ell(.02, .2, -.52, .11, .11, .1), ell(.1, .1, -.62, .15, .19, .13), ell(.24, -.14, -.6, .14, .22, .13), ell(.34, -.36, -.52, .08, .16, .09))(x, y, z) + .01 * sin(atan2(x + .1, y + .4) * 44); ties = [[0, .215, -.47, .1, 0, 0, .085]]; }
  f = (x, y, z) => smin(smin(back(x, y, z), tail(x, y, z), .035), wisp(x, y, z), .05); return { ...O, lo: [-.86, -.62, -.85], hi: [.86, .86, .62], f, ties };
}
function hatOf({ kind = 'cap', color = '#24365C', trim = '#F4BE3C' }, base) {
  const g = new THREE.Group(), c = lin(color), add = (f, lo, hi, col = () => c, m = CLOTH) => g.add(new THREE.Mesh(mesh(f, lo, hi, Q.head, col), m)), T = lin(trim), GL = vc({ roughness: .22, clearcoat: .7 });
  if (kind === 'cap' || kind === 'cook') { add(both(ell(0, .16, -.05, .55, .5, .56), (x, y) => .2 - y, .02), [-.66, .1, -.68], [.66, .74, .6]); if (kind === 'cap') add(both(ell(0, .19, .36, .38, .075, .34), (x, y, z) => max(.2 - y, -z + .1), .02), [-.5, .1, 0], [.5, .38, .8]); }
  if (kind === 'police') { add(U(.03, both(ell(0, .2, -.04, .52, .34, .53), (x, y) => max(.2 - y, y - .38), .02), ell(0, .45, -.02, .62, .11, .62)), [-.72, .1, -.75], [.72, .66, .72], (x, y) => y < .34 && y > .25 ? T : c); add(both(ell(0, .2, .34, .42, .06, .32), (x, y, z) => .1 - z, .02), [-.55, .08, 0], [.55, .32, .75], () => lin('#15181C'), LEATHER); add(ell(0, .42, .575, .065, .075, .035), [-.12, .3, .45], [.12, .54, .65], () => T, PM({ vertexColors: true, metalness: .8, roughness: .3 })); }
  if (kind === 'helmet' || kind === 'fire') { add(U(.03, both(ell(0, .14, -.03, .56, .52, .59), (x, y) => .19 - y, .03), both(ell(0, .21, .03, .63, .045, kind === 'fire' ? .76 : .7), (x, y) => y - .26, .02)), [-.76, .1, -.85], [.76, .75, .9], () => c, GL); add(both(rbox(0, .38, 0, .06, .45, .7, .03), ell(0, .14, -.03, .582, .545, .615), .01), [-.12, .22, -.7], [.12, .74, .7], () => T, LEATHER); }
  if (kind === 'moto') { const sh = (x, y, z) => smax(smax(ell(0, .07, -.04, .57, .56, .6)(x, y, z), -.3 - y, .03), -smax(ell(0, -.12, .55, .43, .42, .55)(x, y, z), y - .19, .04), .03); add(sh, [-.7, -.45, -.8], [.7, .75, .75], (x, y, z) => abs(x) < .1 && y > .1 ? T : c, GL); add(both(ell(0, .22, .36, .42, .05, .34), (x, y, z) => .1 - z, .02), [-.55, .1, 0], [.55, .36, .85], () => T, GL); }
  if (kind === 'chef') { add(both(ell(0, .28, -.03, .5, .45, .5), (x, y) => max(.2 - y, y - .44), .01), [-.6, .1, -.65], [.6, .55, .6]); add((x, y, z) => { const a = atan2(z, x); return ell(0, .63, -.03, .6, .24, .6)(x, y, z) - .024 * sin(a * 11); }, [-.74, .32, -.78], [.74, .98, .72]); }
  if (kind === 'wool') { add(both(ell(0, .12, -.05, .59, .58, .61), (x, y) => .22 - y, .02), [-.7, .12, -.75], [.7, .8, .7], (x, y, z) => sin(atan2(x, z) * 28) > .2 ? c : mx(c, [1, 1, 1], .12)); add(both((x, y, z) => abs(ell(0, .16, -.05, .58, .56, .6)(x, y, z)) - .05, (x, y) => abs(y - .25) - .08, .03), [-.78, .1, -.82], [.78, .42, .78], () => T); add((x, y, z) => hypot(x, y - .78, z + .05) - .15 + .02 * sin(x * 55) * sin(y * 55) * sin(z * 55), [-.24, .52, -.3], [.24, 1, .2], () => T); }
  if (kind === 'laurel') { const m = PM({ color, roughness: .42, clearcoat: .35 }); for (const k of [-1, 1]) for (let i = 0; i < 9; i++) for (const q of [0, 1]) { const a = .1 + i * .3 + q * .15, y = .25 - .06 * cos(a) + q * .05, r = sqrt(1 - ((y - .085) / .47) ** 2), l = new THREE.Mesh(new THREE.SphereGeometry(1, 14, 10), m); l.scale.set(.03, .013, .078); l.position.set(k * .5 * r * sin(a), y, -.045 + .49 * r * cos(a)); l.rotation.order = 'YXZ'; l.rotation.set(q ? -.5 : .25, atan2(-cos(a) * k, sin(a)), 0); g.add(l); } }
  if (kind === 'crown') { const M = vc({ metalness: .85, roughness: .26 }), J = PM({ color: trim, roughness: .15, clearcoat: 1 }), W = PM({ color: '#FFFDF6', roughness: .2, clearcoat: 1 }); add((x, y, z) => { const r = hypot(x, z + .05); return max(abs(r - .31 - (y - .45) * .16) - .022, .43 - y, y - .64 - .07 * cos(atan2(z + .05, x) * 7)) * .72; }, [-.45, .36, -.5], [.45, .78, .4], () => c, M); for (let i = 0; i < 7; i++) { const a = i / 7 * 2 * PI, b = (i + .5) / 7 * 2 * PI, t = new THREE.Mesh(new THREE.SphereGeometry(.034, 16, 12), W), j = new THREE.Mesh(new THREE.SphereGeometry(.036, 16, 12), J); t.position.set(cos(a) * .35, .73, -.05 + sin(a) * .35); j.position.set(cos(b) * .345, .51, -.05 + sin(b) * .345); g.add(t, j); } }
  if (kind === 'beret') { add(U(.05, ell(.04, .45, -.07, .57, .125, .57), both(ell(0, .16, -.05, .52, .5, .54), (x, y) => max(.23 - y, y - .44), .02)), [-.66, .16, -.76], [.74, .66, .62]); add(U(.03, cap([.3, .5, .22], [.52, .68, .02], .02, .055), cap([.52, .68, .02], [.62, .66, -.3], .055, .02)), [.2, .4, -.42], [.76, .82, .34], () => T); }
  if (kind === 'straw') add(U(.05, both(ell(0, .2, -.05, .56, .58, .59), (x, y) => max(.2 - y, y - .64), .06), (x, y, z) => { const r = hypot(x, z + .03), a = atan2(z + .03, x); return max(abs(y - .225 - max(0, r - .5) * (.1 + .16 * cos(a * 2))) - .024, r - .98) * .7; }), [-1.08, .05, -1.12], [1.08, .78, 1.08], (x, y, z) => { const r = hypot(x, z + .03); return r < .63 && y > .255 && y < .365 ? T : mx(c, [1, 1, 1], .1 + .09 * sin(r * 70 + y * 60)); });
  if (kind === 'grad') { add(both(ell(0, .16, -.05, .53, .4, .54), (x, y) => max(.2 - y, y - .46), .02), [-.64, .1, -.7], [.64, .55, .6]); add(rot(rbox(0, .52, 0, .52, .022, .52, .015), [0, .52, 0], 0, PI / 4, 0), [-.82, .44, -.82], [.82, .6, .82]); add(U(.01, cap([0, .55, 0], [.44, .55, .3], .012), cap([.44, .55, .3], [.47, .28, .33], .012), ell(.47, .24, .33, .035, .08, .035)), [-.06, .1, -.06], [.58, .6, .42], () => T); }
  return g;
}
const V = (...a) => new THREE.Vector3(...a);
function ik(a, b, l1, l2, hint) { const A = V(...a), B = V(...b), d = B.clone().sub(A); let L = d.length(); const M = (l1 + l2) * .985; if (L > M) { d.multiplyScalar(M / L); B.copy(A).add(d); L = M; } const x = (l1 * l1 - l2 * l2 + L * L) / (2 * L), h = sqrt(max(0, l1 * l1 - x * x)), u = d.clone().normalize(), n = V(...hint); n.addScaledVector(u, -n.dot(u)).normalize(); return [A.clone().addScaledVector(u, x).addScaledVector(n, h).toArray(), B.toArray()]; }
/* a whole person, about 1.85 high (scaled by s), facing +z. hands/feet are where they should be; elbows and knees follow. sit = how high the seat is */
export function person(o = {}) {
  const { s = 1, sex = 'f', kid = 0, skin = '#F7CBAB', top = {}, legs = {}, shoes = '#F4F2EE', socks = null, hands = {}, feet = {}, turn = [0, 0, 0], sit = 0, headScale = 1, apron = null, vest = null, tie = null, jacket = null, badge = null, belt = null, toga = null, ruff = null, tape = null, plainVest = 0, ...hd } = o;
  const g = new THREE.Group(), man = sex === 'm' && !kid, W = man ? 1.1 : 1, HIP = kid ? .62 : .67, py = sit || HIP, dy = py - .86, bq = Q.body;
  const T = { color: '#2FA9B8', neck: 'round', sleeve: 'short', ...top }, B = { color: '#3E4E6E', kind: 'trousers', ...legs };
  const sy = 1.232, sh = k => [k * .142 * W, sy + dy, -.005], hip = k => [k * .082, py, 0], UA = kid ? .2 : .215, FA = kid ? .185 : .2;
  const hT = { l: [.285 * W, .85, .09], r: [-.285 * W, .85, .09], ...hands }, fT = { l: [.1, 0, .02], r: [-.1, 0, -.02], ...feet };
  const arm = {}, leg = {}; for (const [n, k] of [['l', 1], ['r', -1]]) { const t = hT[n]; arm[n] = [sh(k), ...ik(sh(k), [t[0], t[1] + (t[3] ? 0 : dy + (hands[n] ? .1 : 0)), t[2]], UA, FA, t[4] || [k * .75, -.3, -.7])]; const f = fT[n], a = hip(k), full = HIP - .1; leg[n] = [a, ...ik(a, [f[0], f[1] + .1, f[2]], full * .51, full * .5, f[3] || [k * .12, 0, 1])]; }
  const add = (f, lo, hi, col, m = CLOTH, h = bq) => { const c = typeof col === 'function' ? col : (() => { const q = lin(col); return () => q; })(); const M = new THREE.Mesh(mesh(f, lo, hi, h, c), m); g.add(M); return M; };
  const bb = (pts, r) => [[0, 1, 2].map(i => min(...pts.map(p => p[i])) - r), [0, 1, 2].map(i => max(...pts.map(p => p[i])) + r)], Y = f => (x, y, z) => f(x, y - dy, z);
  // a soft, simple body
  const waist = man ? .148 : .138, inner = Y(U(.09, ell(0, 1.13, -.004, .15 * W, .16, .112), ell(0, .98, 0, waist, .16, .112), ell(0, .87, 0, .152, .11, .124), cap([-.1 * W, 1.225, -.006], [.1 * W, 1.225, -.006], .05))), belly = o.belly ? Y(ell(0, .98, .05, .18, .16, .15)) : null;
  const torso = (x, y, z) => { const d = inner(x, y, z); return belly ? smin(d, belly(x, y, z), .08) : d; };
  const neckBase = V(0, 1.268 + dy, -.01), up = V(sin(turn[2]) * .25, 1, turn[1] * .25).normalize(), hs = (kid ? .66 : man ? .575 : .585) * headScale, hp = neckBase.clone().addScaledVector(up, hs * .43);
  const Sk = lin(skin), dark = Sk[0] < .32, Rd = mx(Sk, lin(dark ? '#B8402C' : '#FF6A4C'), .4), neck = cap(neckBase.toArray(), hp.clone().add(V(0, -.1, -.02)).toArray(), .062 * W, .06 * W);
  const chest = both((x, y, z) => torso(x, y, z) + .004, (x, y) => 1.1 + dy - y, .01); add((x, y, z) => smin(neck(x, y, z), chest(x, y, z), .035), [-.27, 1.06 + dy, -.18], [.27, 1.52 + dy, .2], () => Sk, SKINM);
  // arms and small round hands
  const slv0 = T.sleeve !== 'none';
  for (const [n, k] of [['l', 1], ['r', -1]]) {
    const [a, e, w] = arm[n], u = V(...w).sub(V(...e)).normalize(), grip = hT[n][3], f0 = grip && grip.dir ? V(...grip.dir).normalize() : u.clone().lerp(V(-k * .1, -.05, .1), .15).normalize(); let nrm = grip && grip.palm ? V(...grip.palm).normalize() : V(-k, 0, .15); nrm.addScaledVector(f0, -nrm.dot(f0)).normalize(); const sd = f0.clone().cross(nrm).normalize();
    const at = (x, y, z) => V(...w).addScaledVector(f0, x).addScaledVector(nrm, y).addScaledVector(sd, z).toArray(), curl = grip && grip.curl !== undefined ? grip.curl : .45, fan = (grip && grip.fan) || 0, parts = [cap(V(...a).lerp(V(...e), slv0 ? .5 : .05).toArray(), e, .05, .045), cap(e, w, .045, .037), cap(at(.012, 0, 0), at(.05, .002, 0), .041, .044)];
    [-.036, -.012, .012, .036].forEach((q, i) => { const cu = grip && grip.point && i === (grip.thumb < 0 ? 3 : 0) ? .03 : curl, l = [.036, .043, .041, .032][i], p1 = at(.074, 0, q * (1 + fan * .3)), p2 = at(.074 + l * cos(cu * .7), l * sin(cu * .7), q * (1.1 + fan)), p3 = at(.074 + l * cos(cu * .7) + l * .75 * cos(cu * 2), l * sin(cu * .7) + l * .75 * sin(cu * 2), q * (1.12 + fan * 1.6)); parts.push(cap(at(.05, 0, q * .9), p1, .018, .0175), cap(p1, p2, .0175, .0165), cap(p2, p3, .0165, .0145)); });
    const th = grip && grip.thumb ? grip.thumb : 1; parts.push(cap(at(.015, .008, -.03 * th), at(.05, .024, -.06 * th), .019, .0175), cap(at(.05, .024, -.06 * th), at(.08, .034, -.062 * th - fan * .04), .0175, .015));
    const fz = U(fan ? .007 : .016, ...parts), P = [a, e, w, at(.18, 0, 0), at(.05, .09, 0), at(.05, 0, -.09), at(.05, 0, .09)]; add(fz, ...bb(P, .06), (x, y, z) => mx(Sk, Rd, .4 * ss(.08, .19, V(x, y, z).distanceTo(V(...w)))), SKINM, fan ? .005 : .0085);
  }
  // clothes
  const slv = { short: .82, long: 1, none: 0 }[T.sleeve], tk = T.loose ? .032 : .02, dress = B.kind === 'dress', hem = (dress ? .84 : T.tuck ? .9 : .835) + dy, sl = [], cuffs = [];
  for (const n of ['l', 'r']) { const [a, e, w] = arm[n]; if (!slv) sl.push(cap(a, V(...a).lerp(V(...e), .1).toArray(), .064, .062)); else if (slv < 1) { const d = V(...e).sub(V(...a)).normalize(), c = V(...a).lerp(V(...e), .8), pl = (x, y, z) => (x - c.x) * d.x + (y - c.y) * d.y + (z - c.z) * d.z; cuffs.push(pl); sl.push(both(cap(a, V(...a).lerp(V(...e), 1.15).toArray(), .066, .078), pl, .012)); } else { sl.push(cap(a, e, .066, .06), cap(e, V(...e).lerp(V(...w), .95).toArray(), .06, .052)); } if (T.puff) sl.push(cap(a, V(...a).lerp(V(...e), .5).toArray(), .1, .09)); }
  const nk = T.neck === 'v' ? (x, y, z) => { const q = y - dy; return z < -.03 ? 1 : max(abs(x) - (q - 1.13) * .5, 1.13 - q); } : Y(ell(0, 1.3, .03, .09, .07, .11));
  const fold = (x, y, z) => .003 * sin(y * 40 + x * 15 + sin(x * 26) * 1.3) * ss(1.08 + dy, .92 + dy, y);
  const slU = U(.03, ...sl), shirt = (x, y, z) => { let d = smin(torso(x, y, z) - tk, slU(x, y, z), .02) + fold(x, y, z); d = smax(d, hem - y, .015); return smax(d, -nk(x, y, z), .012); };
  const tc = lin(T.color), tc2 = lin(T.trim || T.color), P = [...arm.l, ...arm.r, [-.26, hem, -.22], [.26, 1.36 + dy, .24]], stripes = T.stripes ? lin(T.stripes) : null;
  add(shirt, ...bb(P, .095), (x, y, z) => { if (stripes) return mx(tc, stripes, ss(-.25, .75, sin((y - dy) * 82))); if (T.trim && (nk(x, y, z) < .018 || (slU(x, y, z) < torso(x, y, z) - tk - .004 && cuffs.some(c => { const v = c(x, y, z); return v > -.028 && v < .02; })))) return tc2; return tc; });
  const zAt = (x, y, f) => { let z = .36; while (f(x, y, z) > .003 && z > 0) z -= .0025; return z; };
  if (T.neck === 'shirt') { for (const k of [-1, 1]) add(rot(rbox(k * .056, 1.272 + dy, .085, .055, .03, .009, .008), [k * .056, 1.272 + dy, .085], .55, k * .7, k * -.5), [-.15, 1.18 + dy, -.02], [.15, 1.37 + dy, .19], T.color, CLOTH, .007); }
  if (T.neck === 'collar') { const co = lin(T.trim || '#FFFFFF'); for (const k of [-1, 1]) add((x, y, z) => { const X = x * k; return max(abs(torso(x, y, z) - tk - .008) - .009, ell(.062, 1.235 + dy, .11, .078, .058, .11)(X, y, z), -X - .002); }, [-.18, 1.13 + dy, -.04], [.18, 1.34 + dy, .24], () => co, CLOTH, .008); }
  const buttons = T.buttons || (T.neck === 'shirt' && !tie && !jacket ? '#FFFFFF' : null); if (buttons) for (let i = 0; i < 3; i++) { const b = new THREE.Mesh(new THREE.SphereGeometry(.0125, 14, 10), PM({ color: buttons, roughness: .4 })), yy = 1.165 - i * .075 + dy; b.position.set(0, yy, zAt(0, yy, shirt)); g.add(b); }
  if (tie) add((x, y, z) => { const q = y - dy, w = q > 1.2 ? .021 : mixn(.036, .018, cl((q - .95) / .25)) * (q < .98 ? cl((q - .93) / .05) : 1); return max(abs(x) - w, abs(z - zAt(0, y, shirt)) - .009, .93 - q, q - 1.245); }, [-.06, .91 + dy, .03], [.06, 1.27 + dy, .28], tie, vc({ roughness: .4 }), .008);
  if (jacket) { const jc = lin(jacket), sj = U(.03, ...['l', 'r'].flatMap(n => { const [a, e, w] = arm[n]; return [cap(a, e, .074, .067), cap(e, V(...e).lerp(V(...w), .9).toArray(), .067, .058)]; })), op = (x, y, z) => { const q = y - dy; return z < 0 ? 1 : abs(x) - (q > 1.0 ? (q - 1.0) * .32 + .004 : (1.0 - q) * .2 + .004); }, hm = .79 + dy; const jf = (x, y, z) => { let d = smin(torso(x, y, z) - tk - .016, sj(x, y, z), .02) + fold(x, y, z) * .7; d = smax(d, hm - y, .02); d = smax(d, -Y(ell(0, 1.33, 0, .095, .07, .1))(x, y, z), .015); return smax(d, -op(x, y, z), .008); }; add(jf, ...bb([...P, [-.27, hm, -.22]], .1), (x, y, z) => { const o1 = op(x, y, z); return y - dy > 1.02 && o1 < .046 && z > 0 ? mx(jc, [0, 0, 0], .25) : jc; }); }
  if (apron) add((x, y, z) => { const d = abs(torso(x, y, z) - tk - .013) - .007, q = y - dy; return max(smax(d, -z, .01), q - 1.16, .66 - q, abs(x) - (q > 1.02 ? .1 : .175)); }, [-.22, .64 + dy, -.02], [.22, 1.2 + dy, .32], apron, CLOTH, .01);
  if (vest) { const vz = lin(vest), wh = lin('#F5F5E8'); add((x, y, z) => { let d = torso(x, y, z) - tk - .015; d = smax(d, hem + .02 - y, .01); d = smax(d, -nk(x, y, z) - .01, .01); return smax(d, abs(x) - .175 * W, .015); }, [-.27, hem, -.22], [.27, 1.34 + dy, .28], (x, y) => { const q = y - dy; return plainVest ? vz : abs(q - 1.0) < .024 || (q > 1.02 && abs(abs(x) - .09) < .02) ? wh : vz; }); }
  if (tape) { const front = (x, y, z) => shirt(x, y, z) - (jacket ? .022 : vest || apron ? .02 : .004); for (const k of [-1, 1]) add((x, y, z) => { const q = y - dy; return max(abs(x - k * .088) - .019, abs(z - zAt(k * .088, y, front) - .004) - .007, .9 + k * .03 - q, q - 1.245); }, [k * .088 - .035, .84 + dy, -.02], [k * .088 + .035, 1.27 + dy, .3], (x, y) => ((y - dy) * 36 % 1 + 1) % 1 < .22 ? [.05, .05, .05] : lin(tape), CLOTH, .007); add(U(.01, ...[-1, 1].map(k => cap([k * .088, 1.24 + dy, .075], [k * .082, 1.292 + dy, -.02], .016)), cap([-.082, 1.292 + dy, -.02], [.082, 1.292 + dy, -.02], .016)), [-.13, 1.2 + dy, -.06], [.13, 1.33 + dy, .12], tape, CLOTH, .008); }
  if (ruff) { const y0 = neckBase.y - .014; add((x, y, z) => { const Z = z + .012, r = hypot(x, Z), a = atan2(Z, x), yy = y - y0 + (r - .1) * .2 - .02 * sin(a * 20) * ss(.07, .2, r); return max(abs(yy) - .014, r - .272, .04 - r) * .5; }, [-.31, y0 - .11, -.32], [.31, y0 + .07, .3], ruff, CLOTH, .0075); }
  if (toga) { const c0 = lin(toga.color || '#FFFFFF'), c1 = lin(toga.trim || '#8E3F8F'), cut0 = (x, y, z) => ((y - dy) - 1.115 - x * (z > -.03 ? .95 : .8)) * .74; // over the left shoulder, under the right arm
    const wide = (x, y, z) => { const q = y - dy, t = cl((.95 - q) / .93), a = atan2(z, x), r = mixn(.165, .3, t ** .7) + .012 * sin(a * 9 + q * 7) * ss(0, .25, t); return smax((hypot(x, z * 1.06) - r) * .84, q - .98, .03); }, [a, e, w] = arm.l, h = V(...e).lerp(V(...w), .6), sleeve = U(.05, cap(a, e, .088, .094), cap(e, h.toArray(), .094, .085), cap(h.toArray(), [h.x + .02, h.y - .34, h.z - .02], .08, .035));
    add((x, y, z) => { let d = smin(smin(torso(x, y, z) - tk - .022, wide(x, y, z), .05), sleeve(x, y, z), .05); d += .0055 * sin((y - x * .95) * 62 + sin(x * 11) * 1.2) * ss(.55 + dy, .8 + dy, y); d = smax(d, cut0(x, y, z), .02); return smax(d, .17 + dy - y - .1 * x, .02); }, [-.38, .1 + dy, -.36], [max(.4, e[0] + .16, w[0] + .1), 1.36 + dy, max(.36, w[2] + .12)], (x, y, z) => cut0(x, y, z) > -.036 || y - dy < .215 + .1 * x ? c1 : c0); }
  if (belt) add((x, y, z) => max(abs(torso(x, y, z) - tk - .005) - .01, abs(y - hem - .02) - .02), [-.26, hem - .02, -.22], [.26, hem + .06, .26], belt, LEATHER, .009);
  if (badge) { const b = new THREE.Mesh(new THREE.CylinderGeometry(.028, .028, .01, 24), PM({ color: badge, metalness: .8, roughness: .3 })); b.position.set(.095, 1.12 + dy, zAt(.095, 1.12 + dy, shirt) + .006); b.rotation.x = PI / 2; g.add(b); }
  // legs, socks and round shoes
  const Bc = lin(B.color), hipS = Y(U(.06, ell(0, .87, 0, .156, .11, .128), ell(0, .8, -.005, .15, .09, .125))), lg = ['l', 'r'].map(n => leg[n]), LP = [...lg[0], ...lg[1], [-.2, py, -.16], [.2, py + .06, .16]], plane = (a, k, t) => { const d = V(...k).sub(V(...a)).normalize(), c = V(...a).lerp(V(...k), t); return (x, y, z) => (x - c.x) * d.x + (y - c.y) * d.y + (z - c.z) * d.z; };
  const bare = (col, m) => lg.forEach(([a, k, w]) => add(U(.02, cap(a, k, .068, .056), cap(k, w, .055, .043)), ...bb([a, k, w], .09), col, m, .011));
  if (B.kind === 'skirt' || dress) { const y0 = (dress ? .93 : .91) + dy, y1 = B.gown ? .02 : (B.len ? max(B.len, .3) - .03 : dress ? .4 : .46) + (sit ? dy : 0), wd = B.gown ? (B.gown > 1 ? .4 : .31) : .262; if (!sit) add((x, y, z) => { const t = cl((y0 - y) / (y0 - y1)), a = atan2(z, x), r = mixn(.158, wd, t ** (B.gown ? .55 : .75)) + .009 * sin(a * 12) * t, d = (hypot(x, z * 1.1) - r) * .88; return smax(d, max(y1 - y, y - y0), .022); }, [-.08 - wd, y1 - .04, -.06 - wd], [.08 + wd, y0 + .04, .06 + wd], B.panel ? (x, y, z) => { const a = abs(atan2(x, z)), t = cl((y0 - y) / (y0 - y1)), e = .2 + .34 * t; return y < y1 + .035 || abs(a - e) < .045 ? lin(B.trim || B.color) : a < e ? lin(B.panel) : Bc; } : B.trim ? (x, y) => y < y1 + .035 ? lin(B.trim) : Bc : B.color); else add((x, y, z) => { const f = U(.09, hipS, ...lg.map(([a, k]) => cap(a, k, .105, .1)))(x, y, z), kz = max(lg[0][1][2], lg[1][1][2]); return smax(f, z - kz + .02, .015); }, ...bb([...LP], .14), B.color); bare(B.tights || (() => Sk), B.tights ? CLOTH : SKINM); }
  else if (B.kind === 'shorts') { add(U(.04, hipS, ...lg.map(([a, k]) => both(cap(a, V(...a).lerp(V(...k), 1.1).toArray(), .098, .1), plane(a, k, .86), .01))), ...bb(LP, .13), B.color); bare(B.tights || (() => Sk), B.tights ? CLOTH : SKINM); }
  else { const w2 = B.wide ? 1.3 : 1, f = U(.04, hipS, ...lg.flatMap(([a, k, w]) => [cap(a, k, .09, .074 * w2), cap(k, w, .074 * w2, .068 * w2)])); add((x, y, z) => f(x, y, z) + .0016 * sin(y * 48 + x * 18) * ss(.5, .2, y - dy), ...bb(LP, .13), B.color); }
  const Sc = lin(shoes), So = lin(o.sole || '#FFFFFF'), soc = socks === 'none' ? null : socks || (B.kind !== 'trousers' && !B.tights ? '#FFFFFF' : null);
  for (const n of ['l', 'r']) { const [, k, w] = leg[n], f = fT[n], ty = f[4] !== undefined ? f[4] : (n === 'l' ? .16 : -.16), c = cos(ty), si = sin(ty); if (soc) add(both(cap(k, w, .058, .05), (() => { const p = plane(k, w, .62); return (x, y, z) => -p(x, y, z); })(), .008), ...bb([k, w], .09), soc, CLOTH, .011);
    add((x, y, z) => { const X = x - w[0], Z = z - w[2], a = c * X - si * Z, b = si * X + c * Z, yy = y - w[1] + .1, d = U(.05, ell(0, .05, .075, .064, .058, .1), ell(0, .065, -.012, .056, .066, .07))(a, yy, b); return smax(d, .004 - yy, .012); }, [w[0] - .18, w[1] - .12, w[2] - .18], [w[0] + .18, w[1] + .07, w[2] + .24], (x, y) => y - w[1] + .1 < .022 ? So : Sc, LEATHER, .009); }
  const h = head({ skin, sex, kid, ...hd }); h.scale.setScalar(hs); h.position.copy(hp); h.rotation.set(turn[1], turn[0], turn[2], 'YXZ'); g.add(h); g.scale.setScalar(s); g.userData.arm = arm; return g;
}

export function pack(g) { g.updateMatrixWorld(true); const out = []; g.traverse(m => { if (!m.isMesh) return; const a = m.geometry.attributes; out.push({ key: m.material.key, mt: m.matrixWorld.toArray(), p: new Float32Array(a.position.array), n: new Float32Array(a.normal.array), u: a.uv ? new Float32Array(a.uv.array) : null, c: a.color ? new Float32Array(a.color.array) : null, i: new Uint32Array(m.geometry.index.array) }); }); return { parts: out, arm: g.userData.arm }; }
export function unpack(d) { const g = new THREE.Group(); d.parts.forEach(q => { const e = new THREE.BufferGeometry(); e.setAttribute('position', new THREE.BufferAttribute(q.p, 3)); e.setAttribute('normal', new THREE.BufferAttribute(q.n, 3)); if (q.u) e.setAttribute('uv', new THREE.BufferAttribute(q.u, 2)); if (q.c) e.setAttribute('color', new THREE.BufferAttribute(q.c, 3)); e.setIndex(new THREE.BufferAttribute(q.i, 1)); const m = new THREE.Mesh(e, matOf(q.key)); m.applyMatrix4(new THREE.Matrix4().fromArray(q.mt)); g.add(m); }); g.userData.arm = d.arm; return g; }
/* many people at once, one per processor core */
export async function people(list) { const n = Math.min(8, list.length), out = Array(list.length); let next = 0; await Promise.all(Array.from({ length: n }, () => new Promise((ok, no) => { const w = new Worker('/worker.bundle.js', { type: 'module' }); const go = () => { if (next >= list.length) { w.terminate(); return ok(); } const i = next++; w.onmessage = e => { if (e.data.err) return no(new Error(e.data.err)); out[i] = unpack(e.data); go(); }; w.postMessage({ o: list[i], q: Q }); }; w.onerror = e => no(new Error('worker ' + e.message)); go(); }))); return out; }
