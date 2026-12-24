import { person, pack, quality } from './people.js';
onmessage = e => { try { quality(e.data.q); const d = pack(person(e.data.o)); postMessage(d, d.parts.flatMap(p => [p.p.buffer, p.n.buffer, p.i.buffer, ...(p.u ? [p.u.buffer] : []), ...(p.c ? [p.c.buffer] : [])])); } catch (x) { postMessage({ err: x.stack || String(x) }); } };
