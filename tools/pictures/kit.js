import * as THREE from 'three';
export { THREE };
const M = new Map();
export const mat = (c, o = {}) => { if (c && c.isMaterial) return c; const k = c + JSON.stringify(o); if (!M.has(k)) M.set(k, new THREE.MeshStandardMaterial({ color: c, roughness: .82, metalness: 0, ...o })); return M.get(k); };
const add = (g, m) => { m.castShadow = m.receiveShadow = true; g.add(m); return m; };
export const G = () => new THREE.Group();
// a box standing on y, with softened edges
export function box(g, w, h, d, c, x = 0, y = 0, z = 0, r = .05, o) {
  r = Math.min(r, w / 2.01, h / 2.01, d / 2.01);
  const s = new THREE.Shape(), a = w / 2 - r, b = d / 2 - r, q = r;
  s.moveTo(-a, -b - q); s.lineTo(a, -b - q); s.absarc(a, -b, q, -Math.PI / 2, 0); s.lineTo(a + q, b); s.absarc(a, b, q, 0, Math.PI / 2); s.lineTo(-a, b + q); s.absarc(-a, b, q, Math.PI / 2, Math.PI); s.lineTo(-a - q, -b); s.absarc(-a, -b, q, Math.PI, 1.5 * Math.PI);
  const bv = Math.min(r * .6, h / 3);
  const ge = new THREE.ExtrudeGeometry(s, { depth: h - 2 * bv, bevelEnabled: true, bevelThickness: bv, bevelSize: bv, bevelOffset: -bv, bevelSegments: 3, curveSegments: 5 });
  ge.rotateX(-Math.PI / 2); ge.translate(0, bv, 0);
  const m = add(g, new THREE.Mesh(ge, mat(c, o))); m.position.set(x, y, z); return m;
}
export function cyl(g, r1, r2, h, c, x = 0, y = 0, z = 0, o, seg = 36) { const m = add(g, new THREE.Mesh(new THREE.CylinderGeometry(r1, r2, h, seg), mat(c, o))); m.position.set(x, y + h / 2, z); return m; }
export function ball(g, r, c, x = 0, y = 0, z = 0, sx = 1, sy = 1, sz = 1, o) { const m = add(g, new THREE.Mesh(new THREE.SphereGeometry(r, 36, 24), mat(c, o))); m.position.set(x, y, z); m.scale.set(sx, sy, sz); return m; }
export function prism(g, w, h, d, c, x = 0, y = 0, z = 0, o) { const s = new THREE.Shape(); s.moveTo(-w / 2, 0); s.lineTo(w / 2, 0); s.lineTo(0, h); s.closePath(); const ge = new THREE.ExtrudeGeometry(s, { depth: d, bevelEnabled: true, bevelSize: .03, bevelThickness: .03, bevelSegments: 2 }); ge.translate(0, 0, -d / 2); const m = add(g, new THREE.Mesh(ge, mat(c, o))); m.position.set(x, y, z); return m; }
export function caps(g, r, l, c, x, y, z, rx = 0, rz = 0) { const m = add(g, new THREE.Mesh(new THREE.CapsuleGeometry(r, l, 8, 20), mat(c))); m.position.set(x, y, z); m.rotation.set(rx, 0, rz); return m; }
export function torus(g, R, r, c, x, y, z, rx = 0, ry = 0, arc = Math.PI * 2) { const m = add(g, new THREE.Mesh(new THREE.TorusGeometry(R, r, 14, 48, arc), mat(c))); m.position.set(x, y, z); m.rotation.set(rx, ry, 0); return m; }
export const put = (p, g, x, z, ry = 0, s = 1, y = 0) => { g.position.set(x, y, z); g.rotation.y = ry; g.scale.setScalar(s); p.add(g); return g; };
let seed = 7; export const rnd = () => (seed = (seed * 16807) % 2147483647) / 2147483647;

export function tree(kind = 0, h = 1) {
  const g = G(); cyl(g, .09, .13, .9 * h, '#8A5A3C', 0, 0, 0);
  const c = ['#5CBF6E', '#74CF80', '#4CAF66'][kind % 3];
  if (kind === 3) { const p = ['#3BA476', '#48B585', '#58C595']; [0, 1, 2].forEach(i => { const m = add(g, new THREE.Mesh(new THREE.ConeGeometry(.85 - i * .2, 1, 32), mat(p[i]))); m.position.y = .95 + i * .58; }); return g; }
  ball(g, .72, c, 0, .9 * h + .5, 0, 1, 1.02, 1); ball(g, .48, c, .42, .9 * h + .28, .2); ball(g, .5, c, -.4, .9 * h + .35, .12); ball(g, .42, c, .05, .9 * h + .95, .15); return g;
}
export function bush(c = '#58B36A') { const g = G(); ball(g, .32, c, 0, .22, 0); ball(g, .25, c, .28, .16, .05); ball(g, .24, c, -.27, .16, .04); return g; }
export function flowers(c) { const g = G(); for (let i = 0; i < 9; i++) { const a = rnd() * 6.3, r = rnd() * .45; ball(g, .16, '#5DB56B', Math.cos(a) * r * 1.3, .08, Math.sin(a) * r * .7); ball(g, .075, c[i % c.length], Math.cos(a) * r * 1.4, .24 + rnd() * .06, Math.sin(a) * r * .8 + .04); } return g; }
export function lamp() { const g = G(); cyl(g, .13, .17, .14, '#3C5A66', 0, 0, 0); cyl(g, .045, .06, 2.7, '#3C5A66', 0, .1, 0); torus(g, .32, .04, '#3C5A66', .32, 2.78, 0, 0, 0, Math.PI); cyl(g, .19, .1, .12, '#3C5A66', .64, 2.7, 0); ball(g, .16, '#FFE9A8', .64, 2.66, 0, 1, .8, 1, { emissive: '#FFD766', emissiveIntensity: .75 }); return g; }
export function bench() { const g = G(); [-.42, .42].forEach(x => { box(g, .07, .28, .34, '#4A5B63', x, 0, 0, .02); }); [0, 1, 2].forEach(i => box(g, 1.15, .05, .1, '#C98B54', 0, .28, -.13 + i * .13, .02)); [0, 1].forEach(i => box(g, 1.15, .1, .05, '#C98B54', 0, .42 + i * .14, -.2, .02)); return g; }

// little people: skin, hair, top, legs; opts: hat, skirt, arm up, hold
export function person({ skin = '#F0BE98', hair = '#5B3A29', top = '#2FA98C', legs = '#3E5C8A', s = 1, wave = 0, long = 0, skirt = 0, hat = null, walk = .22, bag = null } = {}) {
  const g = G();
  [-1, 1].forEach(k => { const l = caps(g, .075, .34, legs, k * .09, .29, k * walk * .5, -k * walk * 1.2); const f = ball(g, .085, '#F4F4F2', k * .09, .06, k * walk * 1.05 + .04, .9, .6, 1.4); });
  if (skirt) cyl(g, .15, .27, .34, skirt, 0, .42, 0);
  caps(g, .175, .26, top, 0, .8, 0);
  [-1, 1].forEach(k => { const up = wave && k === 1; const a = caps(g, .055, .3, top, k * .235, up ? 1.08 : .82, up ? .02 : -k * walk * .35, k * walk * .9, up ? -.55 : k * .22); ball(g, .068, skin, up ? .36 : k * .285, up ? 1.31 : .6, up ? .02 : -k * walk * .75); });
  cyl(g, .07, .08, .1, skin, 0, 1.06, 0);
  ball(g, .235, skin, 0, 1.31, 0, 1, 1.05, .98);
  ball(g, .25, hair, 0, 1.385, -.045, 1.02, .92, 1); if (long) ball(g, .2, hair, 0, 1.18, -.14, 1.05, 1.25, .7);
  ball(g, .235, skin, 0, 1.285, .045, .93, .9, .94);
  [-1, 1].forEach(k => { ball(g, .026, '#2B2B2B', k * .085, 1.31, .258); ball(g, .035, '#F19A87', k * .135, 1.235, .222, 1, .7, .5); });
  torus(g, .05, .012, '#B5503F', 0, 1.245, .258, 0, 0, Math.PI).rotation.z = Math.PI;
  if (hat) { cyl(g, .255, .27, .12, hat, 0, 1.46, -.01); cyl(g, .29, .29, .03, hat, 0, 1.45, .05); ball(g, .25, hat, 0, 1.56, -.01, 1, .42, 1); }
  if (bag) { box(g, .26, .3, .13, bag, .33, .28, 0, .03); torus(g, .08, .014, '#7A5A3A', .33, .6, 0); }
  g.scale.setScalar(s); return g;
}
const wheel = (g, x, z, r = .27) => { const t = cyl(g, r, r, .2, '#2F3A40', x, r - .1, z); t.rotation.x = Math.PI / 2; const h = cyl(g, r * .52, r * .52, .22, '#D9E0E3', x, r - .11, z); h.rotation.x = Math.PI / 2; };
const glass = { roughness: .18, metalness: .1 };
export function police() {
  const g = G(); box(g, 2.5, .46, 1.12, '#FDFEFE', 0, .24, 0, .16); box(g, 2.52, .15, 1.14, '#2E6FD0', 0, .4, 0, .06);
  box(g, 1.42, .46, .98, '#8CC8E8', -.06, .66, 0, .2, glass); box(g, 1.2, .1, .94, '#FDFEFE', -.06, 1.07, 0, .05);[-.62, 0, .5].forEach(x => box(g, .07, .42, 1.0, '#FDFEFE', x - .02, .67, 0, .02));
  box(g, .2, .13, .3, '#E8483F', -.06, 1.16, -.19, .05, { emissive: '#E8483F', emissiveIntensity: .35 }); box(g, .2, .13, .3, '#2E6FD0', -.06, 1.16, .19, .05, { emissive: '#2E6FD0', emissiveIntensity: .35 });
  [-.78, .78].forEach(x => [-.5, .5].forEach(z => wheel(g, x, z, .25)));[-.34, .34].forEach(z => { ball(g, .09, '#FFF1B8', 1.23, .52, z, .5, 1, 1); ball(g, .08, '#E8483F', -1.23, .52, z, .5, 1, 1); }); return g;
}
export function fireEngine() {
  const g = G(), R = '#E2473C'; box(g, 3.9, .5, 1.25, R, 0, .28, 0, .08); box(g, 1.15, 1.05, 1.25, R, 1.36, .72, 0, .14); box(g, 2.55, .82, 1.2, R, -.6, .74, 0, .07);
  box(g, .78, .5, 1.28, '#8CC8E8', 1.45, 1.1, 0, .08, glass); box(g, .07, .52, 1.0, '#8CC8E8', 1.93, 1.09, 0, .03, glass); box(g, .1, .6, 1.29, R, 1.36, 1.05, 0, .02);
  box(g, 3.92, .1, 1.27, '#FFFFFF', 0, .56, 0, .03); [-1.4, -.6, .2].forEach(x => { box(g, .64, .52, .05, '#C9D2D6', x, .9, .59, .02); [0, 1, 2].forEach(i => box(g, .6, .02, .06, '#9AA8AE', x, 1.0 + i * .13, .6, .005)); });
  const l = G(); [-.2, .2].forEach(z => box(l, 3.1, .08, .07, '#E6ECEF', 0, 0, z, .02)); for (let i = 0; i < 10; i++) box(l, .05, .05, .42, '#C2CCD1', -1.4 + i * .31, .01, 0, .015); l.position.set(-.35, 1.68, 0); l.rotation.z = .06; g.add(l); cyl(g, .2, .24, .14, '#8E9BA1', -1.3, 1.54, 0);
  [-.25, .25].forEach(z => box(g, .22, .13, .26, '#2E6FD0', 1.42, 1.77, z, .05, { emissive: '#2E6FD0', emissiveIntensity: .5 })); [-1.25, 1.3].forEach(x => [-.56, .56].forEach(z => wheel(g, x, z, .33)));
  box(g, .12, .16, 1.2, '#DDE4E7', 1.96, .3, 0, .04);[-.42, .42].forEach(z => ball(g, .09, '#FFF1B8', 1.96, .62, z, .5, 1, 1)); return g;
}
export function rubbishTruck() {
  const g = G(), C = '#38A169'; box(g, 3.4, .3, 1.15, '#44555D', 0, .3, 0, .05); box(g, 1.0, 1.12, 1.2, '#F6F8F8', 1.2, .52, 0, .15); box(g, .72, .46, 1.23, '#8CC8E8', 1.32, 1.02, 0, .08, glass); box(g, .06, .46, .96, '#8CC8E8', 1.69, 1.02, 0, .03, glass);
  box(g, 2.0, 1.3, 1.22, C, -.42, .56, 0, .16); [-1, -.5, 0].forEach(x => box(g, .07, 1.2, 1.27, '#2C8655', x + .1, .6, 0, .02)); box(g, .5, 1.0, 1.16, '#2C8655', -1.5, .56, 0, .14);
  const s = new THREE.Shape(); [0, 1, 2].forEach(i => { const a = i * 2.094 + .5; const t = torus(g, .25, .05, '#FFFFFF', -.15, 1.2, .64, 0, 0, 1.5); t.rotation.z = a; });
  [-1.05, 1.1].forEach(x => [-.52, .52].forEach(z => wheel(g, x, z, .31)));[-.4, .4].forEach(z => ball(g, .08, '#FFF1B8', 1.7, .7, z, .5, 1, 1)); return g;
}
export function bin(c) { const g = G(); box(g, .42, .62, .42, c, 0, .06, 0, .06); box(g, .48, .09, .48, c, 0, .68, 0, .04); [-.14, .14].forEach(x => { const w = cyl(g, .06, .06, .06, '#2F3A40', x, .02, .2); w.rotation.x = Math.PI / 2; }); return g; }
export function house(w, h, d, wall, roof, floors = 2, door = '#A8693F') {
  const g = G(); box(g, w, h, d, wall, 0, 0, 0, .05); prism(g, d + .3, .95, w + .25, roof, 0, h, 0).rotation.y = Math.PI / 2;
  const n = Math.max(2, Math.round(w / .95)); for (let f = 0; f < floors; f++) for (let i = 0; i < n; i++) { const x = -w / 2 + w / n * (i + .5), y = .5 + f * (h / floors); if (f === 0 && i === 0) { box(g, .5, .95, .08, door, x, 0, d / 2, .03); continue; } box(g, .52, .62, .06, '#FFFFFF', x, y, d / 2, .02); box(g, .42, .52, .08, '#9DD3EC', x, y + .05, d / 2, .02, glass); box(g, .6, .06, .16, '#FFFFFF', x, y - .06, d / 2 + .05, .02); }
  for (let f = 0; f < floors; f++) box(g, .08, .55, .5, '#9DD3EC', w / 2, .55 + f * (h / floors), 0, .02, glass); box(g, .3, .6, .3, '#C9745A', w / 4, h + .45, -.2, .03); return g;
}
// the picture is the mean of many lights: a sun with a soft edge and a sky all around, so the shadows are soft
export async function render({ scene, camera, W, H, N = 160, sun = [-6, 11, 8], sky = '#CFE9F7', focus = [0, 0, 0], reach = 16, sunI = 2.5, skyI = 3.2, exposure = 1 }) {
  const r = new THREE.WebGLRenderer({ antialias: false, preserveDrawingBuffer: true }); r.setSize(W, H, false); document.body.append(r.domElement);
  r.shadowMap.enabled = true; r.shadowMap.type = THREE.PCFShadowMap; r.toneMapping = THREE.NoToneMapping;
  const mk = () => new THREE.WebGLRenderTarget(W, H, { type: THREE.FloatType, colorSpace: THREE.LinearSRGBColorSpace }); const one = mk(); let A = mk(), B = mk();
  const L = new THREE.DirectionalLight('#fff', 1); L.castShadow = true; L.shadow.mapSize.set(2048, 2048); Object.assign(L.shadow.camera, { left: -reach, right: reach, top: reach, bottom: -reach, near: 1, far: 90 }); L.shadow.normalBias = .035; L.shadow.bias = -.0004; scene.add(L, L.target); L.target.position.set(...focus);
  scene.add(new THREE.HemisphereLight('#E8F5FF', '#E9DCC6', .42));
  const Q = new THREE.PlaneGeometry(2, 2), oc = new THREE.OrthographicCamera(-1, 1, 1, -1, 0, 1), vs = 'varying vec2 v;void main(){v=uv;gl_Position=vec4(position.xy,0.,1.);}';
  const mix = new THREE.ShaderMaterial({ uniforms: { a: { value: null }, b: { value: null } }, vertexShader: vs, fragmentShader: 'uniform sampler2D a,b;varying vec2 v;void main(){gl_FragColor=texture2D(a,v)+texture2D(b,v);}' });
  const out = new THREE.ShaderMaterial({ uniforms: { a: { value: null }, n: { value: 1 }, e: { value: exposure } }, vertexShader: vs, fragmentShader: `uniform sampler2D a;uniform float n,e;varying vec2 v;
    vec3 tone(vec3 c){c*=e;return mix(c,1.-exp(-c*1.55),smoothstep(.45,1.3,max(c.r,max(c.g,c.b))));}
    void main(){vec3 c=tone(texture2D(a,v).rgb/n);c=mix(c*12.92,1.055*pow(max(c,vec3(0.)),vec3(1./2.4))-.055,step(.0031308,c));float g=dot(c,vec3(.3,.59,.11));c=mix(vec3(g),c,1.1);gl_FragColor=vec4(c,1.);}` });
  const qm = new THREE.Mesh(Q, mix), qs = new THREE.Scene(); qs.add(qm);
  const hal = (i, b) => { let f = 1, x = 0; while (i) { f /= b; x += f * (i % b); i = Math.floor(i / b); } return x; };
  const S = new THREE.Vector3(...sun).normalize();
  for (let i = 1; i <= N; i++) {
    const isSun = i % 2 === 0, u = hal(i, 3), w = hal(i, 5); const dir = new THREE.Vector3();
    if (isSun) { dir.copy(S).add(new THREE.Vector3(hal(i, 7) - .5, hal(i, 11) - .5, hal(i, 13) - .5).multiplyScalar(.11)).normalize(); L.color.set('#FFF0D6'); L.intensity = sunI * 2; }
    else { const y = Math.sqrt(.06 + .94 * u), s = Math.sqrt(1 - y * y); dir.set(Math.cos(6.2832 * w) * s, y, Math.sin(6.2832 * w) * s); L.color.set(sky); L.intensity = skyI; }
    L.position.set(...focus).addScaledVector(dir, 45); camera.setViewOffset(W, H, hal(i, 2) - .5, hal(i, 3) - .5, W, H);
    r.setRenderTarget(one); r.render(scene, camera); mix.uniforms.a.value = A.texture; mix.uniforms.b.value = one.texture; qm.material = mix; r.setRenderTarget(B); r.render(qs, oc); [A, B] = [B, A]; if (i % 8 === 0) await new Promise(k => setTimeout(k, 0));
  }
  out.uniforms.a.value = A.texture; out.uniforms.n.value = N; qm.material = out; r.setRenderTarget(null); r.render(qs, oc); return r.domElement.toDataURL('image/png');
}
