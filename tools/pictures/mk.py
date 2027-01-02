# mk.py scenes.txt : cuts the file into one script per scene ("//// name")
import re,sys
names=set()
for f in ('k2.js','out.js','mfkit.js','wkit.js','pkit.js','tkit.js','pactkit.js','futurekit.js','machkit.js','tradekit.js','investkit.js','kioskkit.js','streetkit.js','musickit.js','swankit.js'):
    t=open(f,encoding='utf-8').read(); names|=set(re.findall(r'^export const (\w+)',t,re.M))|set(re.findall(r'(?:;|\s)export const (\w+)',t))
    m=re.search(r'^export \{([^}]*)\};',t,re.M)
    if m: names|={x.strip() for x in m.group(1).split(',')}
names|={'GOLD2','STEEL','DARKM','GLASS','BLACK','GOLD','who','H','C','ell','cap','U','smin','smax','mesh','ss','rbox'}; names-={'people_'}
head="import { %s } from './all.js';\n"%', '.join(sorted(n for n in names if n))
for part in open(sys.argv[1],encoding='utf-8').read().split('//// ')[1:]:
    n,b=part.split('\n',1); n=n.strip(); open('sc_%s.js'%n,'w',encoding='utf-8').write(head+"export default async (W, Hh, N) => { fine(N); const s = new THREE.Scene(); let cam;%s\n"%(' s.userData.up = .13;' if n in ('receipts','pay','contracts','statement','basket','real','choose','compare') else '')+b.rstrip()+"\nreturn go(s, W, Hh, N, cam); };\n"); print(n,end=' ')
