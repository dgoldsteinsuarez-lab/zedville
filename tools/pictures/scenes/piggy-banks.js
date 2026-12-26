import { THREE, U, ell, cap, mesh, smax, smin } from '../all.js';
import { RoomEnvironment } from 'three/examples/jsm/environments/RoomEnvironment.js';
// The three glass piggy banks of App\Services\PiggyBanks (saved, spent, given), each filled with coins to its share.
// Drawn with WebGL, not traced like the other scenes: glass that refracts, a darker rim where it is seen edge-on, soft
// windows reflected on it, and gold coins inside. Seconds instead of minutes, and no grain.
let seed = 7; const rnd = () => (seed = (seed * 16807) % 2147483647) / 2147483647;
const clamp = (v, a, b) => Math.max(a, Math.min(b, v));
// ── the shape ──
const legs = [[-.155, .1], [-.155, -.1], [.13, .1], [.13, -.1]].map(([x, z]) => cap([x, .16, z], [x, .03, z], .052, .046));
const body = U(.055, ell(0, .3, 0, .3, .238, .225), ell(.235, .335, 0, .14, .14, .138), ...legs);
const snout = (x, y, z) => { // a short tube with a flat end
  const u = x - .36, r = Math.hypot(y - .315, z); return smax(r - .068, Math.abs(u) - .05, .02); };
const ear = (x, y, z) => { const Z = Math.abs(z) - .105, X = x - .215 + (y - .47) * .35, Y = y - .485; return Math.hypot(X / .85, Y / 1.25, (Z - Y * .25) / .42) * .42 - .021; };
const pigShape = (x, y, z) => { let d = smin(body(x, y, z), snout(x, y, z), .035); d = smin(d, ear(x, y, z), .018);
  const Z = Math.abs(z); d = smax(d, -(Math.hypot((x - .413) / .9, y - .318, Z - .024) - .0125), .006); // nostrils
  return smax(d, -Math.max(Math.abs(x + .02) - .075, Math.abs(z) - .013, .45 - y), .006); }; // the slot
let shell;
// ── the light: a bright room with two soft windows ──
const room = r => { const s = new THREE.Scene(); s.background = new THREE.Color('#DDE6EA');
  const box = (w, h, x, y, z, i) => { const m = new THREE.Mesh(new THREE.PlaneGeometry(w, h), new THREE.MeshBasicMaterial({ color: new THREE.Color(i, i, i), side: THREE.DoubleSide })); m.position.set(x, y, z); m.lookAt(0, 0, 0); s.add(m); };
  box(3.2, 3.4, -5, 5, 5.5, 14); box(1.1, 4.5, 6.4, 2.6, 4.6, 7); box(7, 5, 0, 8, -2, 3); box(12, 3, 0, -5, 2, .75); box(.16, 3.6, -4.93, 4.93, 5.4, .8); box(3.4, .16, -4.93, 4.93, 5.4, .8);
  const p = new THREE.PMREMGenerator(r), t = p.fromScene(s, .012).texture; return t; };
const rim = (color, side, power, strength) => new THREE.ShaderMaterial({ transparent: true, depthWrite: false, side, uniforms: { c: { value: new THREE.Color(color) }, p: { value: power }, a: { value: strength } },
  vertexShader: 'varying vec3 n, v; void main(){ vec4 q = modelViewMatrix * vec4(position,1.); n = normalMatrix * normal; v = -q.xyz; gl_Position = projectionMatrix * q; }',
  fragmentShader: 'uniform vec3 c; uniform float p, a; varying vec3 n, v; void main(){ float f = 1. - abs(dot(normalize(n), normalize(v))); gl_FragColor = vec4(c, a * pow(f, p)); \n#include <colorspace_fragment>\n }' });
// ── the coins: a heap in the belly, as high as its share of the belly's volume ──
const A = [.255, .2, .187], C = [0, .3, 0];
const heap = (g, share) => {
  const vol = t => (2 + 3 * t - t * t * t) / 4; let h = -1; while (h < 1 && vol(h) < share) h += .004;
  const r = .043, T = r * .27, ge = new THREE.CylinderGeometry(r, r, T, 48), ri = new THREE.TorusGeometry(r * .9, r * .07, 10, 48), mark = new THREE.TorusGeometry(r * .45, r * .06, 8, 30); ri.rotateX(Math.PI / 2); mark.rotateX(Math.PI / 2);
  const gold = k => new THREE.MeshStandardMaterial({ color: new THREE.Color('#FFC22E').multiplyScalar(k), metalness: .62, roughness: .3 }), M = [.5, .72, .9, 1, 1.08].map(gold);
  const one = (x, y, z, a, b, c, m) => { const k = new THREE.Group(), q = M[m]; [ge].forEach(e => k.add(new THREE.Mesh(e, q))); [-1, 1].forEach(s => { const w = new THREE.Mesh(ri, M[Math.min(4, m + 1)]); w.position.y = s * T * .5; k.add(w); const v = new THREE.Mesh(mark, M[Math.max(0, m - 1)]); v.position.y = s * T * .5; k.add(v); });
    k.position.set(x, y, z); k.rotation.set(a, b, c); k.traverse(o => { o.castShadow = o.receiveShadow = true; }); g.add(k); };
  const top = C[1] + h * A[1], bottom = C[1] - A[1];
  if (!share) return;
  if (share <= .03) { [[.0, 0, .035, .16], [.07, .4, -.01, -.2], [-.065, 1, .0, .12]].slice(0, share <= .02 ? 2 : 3).forEach(([x, b, z, c], i) => one(x, bottom + T * .75 + (x / A[0]) ** 2 * .09 + i * .002, z, .1, b, c + x * .9, 3)); return; }
  for (let y = bottom + T * .6; y < top; y += T * 1.02) { const q = Math.sqrt(Math.max(0, 1 - ((y - C[1]) / A[1]) ** 2)), RX = A[0] * q - r * .35, RZ = A[2] * q - r * .35; if (RX < r * .3) continue;
    const st = r * 1.55, near = top - y < r * 1.5;
    for (let x = -RX; x <= RX + .001; x += st) for (let z = -RZ; z <= RZ + .001; z += st) { const X = x + (rnd() - .5) * r, Z = z + (rnd() - .5) * r, e = (X / RX) ** 2 + (Z / RZ) ** 2; if (e > 1.02 || (!near && e < .42)) continue;
      const front = Z > 0 && e > .55 && rnd() < .42, lit = near ? 3 + (rnd() < .45 ? 1 : 0) : clamp(Math.round(1 + e * 2 + rnd()), 0, 4);
      one(X, y + (near ? rnd() * r * .35 : 0), Z, front ? .85 + rnd() * .6 : (rnd() - .5) * .55, front ? Math.atan2(X, Z) * .8 : rnd() * 6, (rnd() - .5) * .55, lit); } } };
const TINTS = { saved: ['#7FE3C0', '#0B8F6A', '#19A57B'], spent: ['#FFCB8A', '#D9730D', '#F08A24'], given: ['#FFB3DA', '#C2317F', '#E05BA0'] };
const pig = (r, env, name, share, W, H) => { seed = 7 + Math.round(share * 1000);
  const [soft, deep, tail] = TINTS[name], s = new THREE.Scene(); s.background = new THREE.Color('#FFFFFF'); s.environment = env; s.environmentIntensity = 1;
  const g = new THREE.Group(); g.rotation.y = -.5; s.add(g);
  const m = (geo, mat, x = 0, y = 0, z = 0) => { const o = new THREE.Mesh(geo, mat); o.position.set(x, y, z); g.add(o); return o; };
  heap(g, share);
  const eye = new THREE.MeshStandardMaterial({ color: '#1E1A22', roughness: .08, metalness: .1 }), shine = new THREE.MeshBasicMaterial({ color: '#FFFFFF' });
  [-1, 1].forEach(k => { m(new THREE.SphereGeometry(.0215, 32, 24), eye, .322, .395, k * .1); m(new THREE.SphereGeometry(.0065, 16, 12), shine, .337, .404, k * .1 + .012); });
  const curl = new THREE.CatmullRomCurve3(Array.from({ length: 40 }, (_, i) => { const t = i / 39; return new THREE.Vector3(-.292 - t * .055, .36 + Math.sin(t * 9) * .026, Math.cos(t * 9) * .026 - .026); }));
  m(new THREE.TubeGeometry(curl, 80, .0095, 14), new THREE.MeshPhysicalMaterial({ color: tail, roughness: .15, clearcoat: 1 }));
  // the glass: its back, its body and its rims
  shell = shell || mesh(pigShape, [-.36, -.03, -.27], [.47, .62, .27], .0062);
  const inner = m(shell, rim(deep, THREE.BackSide, 3.2, .5)); inner.renderOrder = 1;
  m(shell, new THREE.MeshPhysicalMaterial({ color: '#FFFFFF', roughness: .0, metalness: 0, transmission: 1, ior: 1.12, thickness: .13, attenuationColor: new THREE.Color(soft), attenuationDistance: .62, specularIntensity: 1, clearcoat: 1, clearcoatRoughness: 0, envMapIntensity: 1.35 })).renderOrder = 2;
  m(shell, rim(deep, THREE.FrontSide, 1.9, .8)).renderOrder = 3;
  // the table: white, with the pig's soft shadow and the light that comes through it
  const c = document.createElement('canvas'); c.width = c.height = 512; const x = c.getContext('2d'); x.fillStyle = '#fff'; x.fillRect(0, 0, 512, 512);
  const blot = (cx, cy, rx, ry, col, a) => { x.save(); x.translate(cx, cy); x.scale(rx, ry); const q = x.createRadialGradient(0, 0, 0, 0, 0, 1); q.addColorStop(0, col + a + ')'); q.addColorStop(.55, col + a * .5 + ')'); q.addColorStop(1, col + '0)'); x.fillStyle = q; x.fillRect(-1, -1, 2, 2); x.restore(); };
  const [R, Gc, B] = new THREE.Color(deep).toArray().map(v => Math.round(Math.pow(v, 1 / 2.2) * 255));
  blot(262, 262, 175, 120, 'rgba(38,58,66,', .3); blot(285, 275, 120, 80, `rgba(${R},${Gc},${B},`, .32); [[-.155, .1], [-.155, -.1], [.13, .1], [.13, -.1]].forEach(([a, b]) => blot(256 + a * 512 / 1.3, 256 + b * 512 / 1.3, 34, 28, 'rgba(30,46,52,', .42));
  const t = new THREE.CanvasTexture(c); t.colorSpace = THREE.SRGBColorSpace; const table = new THREE.Mesh(new THREE.PlaneGeometry(1.3, 1.3), new THREE.MeshBasicMaterial({ map: t })); table.rotation.x = -Math.PI / 2; table.position.y = -.018; g.add(table);
  const sun = new THREE.DirectionalLight('#FFF4DC', 2.1); sun.position.set(-1.6, 3, 2.2); sun.castShadow = true; sun.shadow.mapSize.set(2048, 2048); Object.assign(sun.shadow.camera, { left: -.6, right: .6, top: .7, bottom: -.4, near: .5, far: 8 }); sun.shadow.bias = -.0006; sun.shadow.normalBias = .004; sun.shadow.radius = 4; s.add(sun);
  const cam = new THREE.PerspectiveCamera(13.2, W / H, .1, 30); cam.position.set(0, 1.02, 3.0); cam.lookAt(.03, .226, 0);
  r.render(s, cam); };
const sheet = (shares, w = 400, h = 318, k = 3) => { const r = new THREE.WebGLRenderer({ antialias: true, preserveDrawingBuffer: true }); r.setPixelRatio(k); r.setSize(w, h, false); r.shadowMap.enabled = true; r.shadowMap.type = THREE.PCFSoftShadowMap; r.toneMapping = THREE.NoToneMapping;
  const env = room(r), out = document.createElement('canvas'); out.width = w * shares.length; out.height = h * 3; const x = out.getContext('2d'); x.imageSmoothingQuality = 'high'; x.fillStyle = '#fff'; x.fillRect(0, 0, out.width, out.height);
  shares.forEach((share, i) => ['saved', 'spent', 'given'].forEach((n, j) => { pig(r, env, n, share, w, h); x.drawImage(r.domElement, i * w, j * h, w, h); })); return out.toDataURL('image/png'); };
// five levels in one sheet, their three pigs one under another: more in one go and Chrome's graphics stop
const LEVELS = [[0, 2, 5, 10, 15], [20, 25, 30, 40, 50], [60, 70, 80, 90, 100]];
export default (w, h, lot) => sheet(LEVELS[lot].map(n => n / 100), w, h);
