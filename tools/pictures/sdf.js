// Sculpting with distance functions: smooth unions of simple shapes, turned into a mesh (surface nets)
import * as THREE from 'three';
const { sqrt, max, min, abs, hypot } = Math;
export const cl = (v, a = 0, b = 1) => v < a ? a : v > b ? b : v;
export const mixn = (a, b, t) => a + (b - a) * t;
export const ss = (a, b, v) => { const t = cl((v - a) / (b - a)); return t * t * (3 - 2 * t); };
export const ell = (cx, cy, cz, a, b, c) => (x, y, z) => { const X = x - cx, Y = y - cy, Z = z - cz; const k0 = hypot(X / a, Y / b, Z / c), k1 = hypot(X / (a * a), Y / (b * b), Z / (c * c)); return k1 < 1e-6 ? -min(a, b, c) : k0 * (k0 - 1) / k1; };
export const sph = (cx, cy, cz, r) => (x, y, z) => hypot(x - cx, y - cy, z - cz) - r;
export const cap = (a, b, r1, r2 = r1) => { const [ax, ay, az] = a, bx = b[0] - ax, by = b[1] - ay, bz = b[2] - az, l = bx * bx + by * by + bz * bz || 1e-9; return (x, y, z) => { const X = x - ax, Y = y - ay, Z = z - az, t = cl((X * bx + Y * by + Z * bz) / l); return hypot(X - bx * t, Y - by * t, Z - bz * t) - mixn(r1, r2, t); }; };
export const rbox = (cx, cy, cz, a, b, c, r) => (x, y, z) => { const X = abs(x - cx) - a + r, Y = abs(y - cy) - b + r, Z = abs(z - cz) - c + r; return hypot(max(X, 0), max(Y, 0), max(Z, 0)) + min(max(X, Y, Z), 0) - r; };
export const smin = (a, b, k) => { const h = max(k - abs(a - b), 0) / k; return min(a, b) - h * h * k * .25; };
export const smax = (a, b, k) => -smin(-a, -b, k);
export const U = (k, ...f) => (x, y, z) => { let d = f[0](x, y, z); for (let i = 1; i < f.length; i++) d = smin(d, f[i](x, y, z), k); return d; };
export const cut = (f, g, k = .01) => (x, y, z) => smax(f(x, y, z), -g(x, y, z), k);
export const both = (f, g, k = .01) => (x, y, z) => smax(f(x, y, z), g(x, y, z), k);
export const rot = (f, o, rx = 0, ry = 0, rz = 0) => { const m = new THREE.Matrix4().makeRotationFromEuler(new THREE.Euler(rx, ry, rz)).transpose().elements; return (x, y, z) => { const X = x - o[0], Y = y - o[1], Z = z - o[2]; return f(m[0] * X + m[4] * Y + m[8] * Z + o[0], m[1] * X + m[5] * Y + m[9] * Z + o[1], m[2] * X + m[6] * Y + m[10] * Z + o[2]); }; };

export function mesh(f, lo, hi, h, color) {
  const nx = Math.ceil((hi[0] - lo[0]) / h) + 1, ny = Math.ceil((hi[1] - lo[1]) / h) + 1, nz = Math.ceil((hi[2] - lo[2]) / h) + 1, D = new Float32Array(nx * ny * nz), S = 4;
  const at = (i, j, k) => i + nx * (j + ny * k);
  // a coarse pass first: only the blocks near the surface are worked out in full
  for (let k = 0; k < nz; k += S) for (let j = 0; j < ny; j += S) for (let i = 0; i < nx; i += S) {
    const c = f(lo[0] + (i + S / 2 - .5) * h, lo[1] + (j + S / 2 - .5) * h, lo[2] + (k + S / 2 - .5) * h), far = abs(c) > S * h * 1.9;
    for (let c3 = k; c3 < min(k + S, nz); c3++) for (let b = j; b < min(j + S, ny); b++) for (let a = i; a < min(i + S, nx); a++) D[at(a, b, c3)] = far ? c : f(lo[0] + a * h, lo[1] + b * h, lo[2] + c3 * h);
  }
  const P = [], Nn = [], C = [], I = [], V = new Int32Array(nx * ny * nz).fill(-1), e = h * .5;
  for (let k = 0; k < nz - 1; k++) for (let j = 0; j < ny - 1; j++) for (let i = 0; i < nx - 1; i++) {
    let sx = 0, sy = 0, sz = 0, n = 0; const v = [];
    for (let q = 0; q < 8; q++) v.push(D[at(i + (q & 1), j + (q >> 1 & 1), k + (q >> 2))]);
    const s0 = v[0] < 0; if (v.every(d => (d < 0) === s0)) continue;
    for (let q = 0; q < 8; q++) for (const b of [1, 2, 4]) if (!(q & b)) { const A = v[q], B = v[q | b]; if ((A < 0) !== (B < 0)) { const t = A / (A - B); sx += (q & 1) + (b === 1 ? t : 0); sy += (q >> 1 & 1) + (b === 2 ? t : 0); sz += (q >> 2) + (b === 4 ? t : 0); n++; } }
    let x = lo[0] + (i + sx / n) * h, y = lo[1] + (j + sy / n) * h, z = lo[2] + (k + sz / n) * h;
    let gx = f(x + e, y, z) - f(x - e, y, z), gy = f(x, y + e, z) - f(x, y - e, z), gz = f(x, y, z + e) - f(x, y, z - e), l = hypot(gx, gy, gz) || 1; gx /= l; gy /= l; gz /= l;
    const d = cl(f(x, y, z), -h * .4, h * .4); x -= gx * d; y -= gy * d; z -= gz * d;
    V[at(i, j, k)] = P.length / 3; P.push(x, y, z); Nn.push(gx, gy, gz); if (color) C.push(...color(x, y, z, gx, gy, gz));
  }
  const quad = (a, b, c, d, flip) => { if (a < 0 || b < 0 || c < 0 || d < 0) return; flip ? I.push(a, c, b, a, d, c) : I.push(a, b, c, a, c, d); };
  for (let k = 1; k < nz - 1; k++) for (let j = 1; j < ny - 1; j++) for (let i = 1; i < nx - 1; i++) {
    const a = D[at(i, j, k)] < 0;
    if (a !== D[at(i + 1, j, k)] < 0) quad(V[at(i, j - 1, k - 1)], V[at(i, j, k - 1)], V[at(i, j, k)], V[at(i, j - 1, k)], !a);
    if (a !== D[at(i, j + 1, k)] < 0) quad(V[at(i - 1, j, k - 1)], V[at(i - 1, j, k)], V[at(i, j, k)], V[at(i, j, k - 1)], !a);
    if (a !== D[at(i, j, k + 1)] < 0) quad(V[at(i - 1, j - 1, k)], V[at(i, j - 1, k)], V[at(i, j, k)], V[at(i - 1, j, k)], !a);
  }
  const g = new THREE.BufferGeometry(); g.setAttribute('position', new THREE.Float32BufferAttribute(P, 3)); g.setAttribute('normal', new THREE.Float32BufferAttribute(Nn, 3)); if (color) g.setAttribute('color', new THREE.Float32BufferAttribute(C, 3)); g.setIndex(I); return g;
}
