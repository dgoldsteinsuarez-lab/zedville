// the Kiosk of Civic Plaza and its three newspapers (scenes/kiosk.txt). The colours are the ones of App\Support\Kiosk:
// orange is close to one party, violet to the other and slate to none
import * as THREE from 'three';
import { bx, pm, add, plane, tex, slab, shape, WOOD, GOLD } from './k2.js';
import { put, G, cyl, ball } from './kit.js';
import { awning } from './out.js';

export const PRESS = ['#D9701E', '#5B4BC4', '#5E7480'];
const INK = '#3B474D', RULE = '#A9B3B5';
/** The front page: its name in a band, a headline, a picture with bars or a landscape, and columns of lines nobody can read. */
const front = (c, kind) => (k, W, H) => {
  k.fillStyle = '#FCF8EC'; k.fillRect(0, 0, W, H); k.fillStyle = c; k.fillRect(W * .06, H * .045, W * .88, H * .12); k.fillStyle = '#FFFFFF'; k.fillRect(W * .2, H * .088, W * .6, H * .034);
  k.fillStyle = INK; k.fillRect(W * .06, H * .2, W * .88, H * .038); k.fillRect(W * .06, H * .258, W * .6, H * .038);
  k.fillStyle = kind % 3 === 1 ? '#CFE3F2' : '#EFE6D0'; k.fillRect(W * .06, H * .34, W * .52, H * .27);
  if (kind % 3 === 1) { k.fillStyle = '#7DB58B'; k.beginPath(); k.moveTo(W * .06, H * .61); k.lineTo(W * .24, H * .43); k.lineTo(W * .37, H * .55); k.lineTo(W * .46, H * .48); k.lineTo(W * .58, H * .61); k.fill(); k.fillStyle = '#F6B73C'; k.beginPath(); k.arc(W * .49, H * .41, W * .04, 0, 7); k.fill(); }
  else [.07, .11, kind % 3 ? .09 : .16, kind % 3 ? .13 : .22].forEach((h, i) => { k.fillStyle = c; k.fillRect(W * (.1 + i * .115), H * (.595 - h), W * .08, H * h); });
  k.fillStyle = RULE; for (let i = 0; i < 8; i++) k.fillRect(W * .64, H * (.345 + i * .036), W * (i === 7 ? .18 : .3), H * .015);
  for (let r = 0; r < 8; r++) [.06, .37, .67].forEach((x, i) => k.fillRect(W * x, H * (.66 + r * .036), W * (r === 7 && i === 1 ? .15 : .27), H * .015)); };
const pages = new Map(), page = (c, kind) => { const id = c + kind; if (!pages.has(id)) pages.set(id, new THREE.MeshStandardMaterial({ map: tex(640, 860, front(c, kind)), roughness: .85 })); return pages.get(id); };
/** One newspaper, standing, its front page to the front. */
export const newspaper = (c, kind = 0, w = .7, h = .94) => { const g = G(), P = '#EFE8D6'; [-.024, -.012, 0].forEach((z, i) => bx(g, w - i * .008, h - i * .006, .01, P, 0, 0, z, .002)); plane(g, w - .02, h - .016, page(c, kind), 0, h / 2, .0062); return g; };
/** Open, as one reads it: seen from the back, with its front and last pages out. */
export const openPaper = (c, kind = 0, h = .8) => { const g = G(), w = h * .72; [-1, 1].forEach(q => { const p = G(); plane(p, w, h, page(c, kind + (q < 0 ? 1 : 0)), q * w / 2, h / 2, .004); bx(p, w, h, .006, '#F5EFDF', q * w / 2, 0, 0, .001); p.rotation.y = q * .24; g.add(p); }); return g; };
/** The newsstand, 3.6 wide; its icon is the picture of a newspaper. */
export const newsstand = (icon, { inside = true } = {}) => { const g = G(), GR = pm('#1F8A72', { roughness: .42, clearcoat: .4 }), DK = pm('#16695A', { roughness: .5 }), CR = '#FFF6E2';
  bx(g, 4.0, .14, 2.5, '#E3D2B2', 0, 0, .1, .03); bx(g, 3.5, .98, .12, GR, 0, .14, .72, .02); bx(g, 3.5, 2.62, .12, DK, 0, .14, -.92, .02); [-1.7, 1.7].forEach(x => { bx(g, .12, .98, 1.7, GR, x, .14, -.1, .02); bx(g, .14, 2.62, .14, GR, x, .14, .7, .03); bx(g, .1, 2.62, .8, GR, x, .14, -.5, .02); });
  bx(g, 3.8, .09, .66, WOOD('#D79A5E', '#B27540'), 0, 1.1, .82, .03);
  if (inside) [1.45, 2.02].forEach((y, r) => { bx(g, 3.2, .05, .24, CR, 0, y, -.74, .01); for (let i = 0; i < 7; i++) { const m = bx(g, .36, .42, .03, ['#F6B73C', '#EF6F6F', '#4E8FD6', '#7CCB6A', '#E5588A', '#62CFE8', '#F2784B'][(i + r * 3) % 7], -1.35 + i * .45, y + .05, -.7, .01); m.rotation.x = -.14; } });
  bx(g, 4.1, .16, 2.5, CR, 0, 2.76, -.05, .05); const r = add(g, new THREE.ConeGeometry(1.62, .74, 4, 1).rotateY(Math.PI / 4).toNonIndexed(), GR, 0, 3.29, -.05); r.scale.set(1.66, 1, 1.0); ball(g, .11, GOLD, 0, 3.72, -.05); awning(g, 3.9, '#1F8A72', 0, 2.72, 1.02, .74);
  const lean = G(); for (let i = 0; i < 5; i++) { const n = newspaper(PRESS[i % 3], i, .56, .76); n.position.set(-1.3 + i * .65, 0, 0); lean.add(n); } bx(lean, 3.4, .05, .1, CR, 0, -.05, .04, .01); lean.position.set(0, .26, 1.0); lean.rotation.x = -.2; g.add(lean);
  if (icon) { const t = tex(512, 512, k => { k.fillStyle = '#FFFDF6'; k.fillRect(0, 0, 512, 512); k.drawImage(icon, 76, 76, 360, 360); }); const S = G(); cyl(S, .52, .52, .1, GOLD, 0, 0, 0, undefined, 64).rotation.x = Math.PI / 2; add(S, new THREE.CircleGeometry(.46, 64), new THREE.MeshStandardMaterial({ map: t, roughness: .6 }), 0, .05, .056); S.position.set(0, 3.22, 1.12); g.add(S); }
  return g; };
/** Newspapers in a pile on the counter. */
export const newsPile = (c, n = 7, kind = 0) => { const g = G(); for (let i = 0; i < n; i++) { const b = bx(g, .56, .024, .4, i % 2 ? '#F5EFDF' : '#E9E1CD', 0, i * .025, 0, .004); b.rotation.y = ((i * 7) % 5 - 2) * .02; } const t = plane(g, .54, .385, page(c, kind), 0, n * .025 + .002, 0, -Math.PI / 2); return g; };
