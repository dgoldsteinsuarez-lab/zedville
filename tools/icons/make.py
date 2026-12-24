"""Zedville's 3D icons (see README.md).

    python tools/icons/make.py <the package's assets folder>

Copies the emojis the site uses to public/images/icons (<codes>.webp, 256 px), paints the money ones again with
the Zed sign instead of the dollar's, and writes public/asset/front/js/zed-icons.js with the list of codes.
"""
import os, re, shutil, sys
import numpy as np
from PIL import Image, ImageDraw, ImageFilter

if len(sys.argv) < 2 or not os.path.isdir(sys.argv[1]):
    sys.exit(__doc__)
A = os.path.join(sys.argv[1], '')
HERE = os.path.dirname(os.path.abspath(__file__))
ROOT = os.path.dirname(os.path.dirname(HERE))
OUT = os.path.join(ROOT, 'public', 'images', 'icons', '')
os.makedirs(OUT, exist_ok=True)

# text-like signs stay as text: they are black in the set or part of a sentence
TEXT={'2714','2716','25b6','2795','2796','2797','1f539','1f538','25c0','23cf','2640','2642','267e','26a7','2611','a9','ae','2122','3030','303d','203c','2049','2139','24c2','1f51a','1f51b','1f51c','1f51d','2b1b','2b1c','25aa','25ab','25fb','25fc','25fd','25fe','3297','3299','2934','2935','2194','2195','2196','2197','2198','2199','21a9','21aa','27b0','27bf','1f4b2'}

codes = set()
for f in sorted(os.listdir(A)):
    h = f[:-5]
    # no skin tones, no keycaps, no private codes
    if not f.endswith('.webp') or re.search(r'1f3f[b-f]', h) or h.startswith('00') or re.match(r'(23|2a|3\d)-', h) or h.startswith('e00') or 'e006' in h:
        continue
    k = '-'.join(p for p in h.split('-') if p != 'fe0f')
    if k in TEXT:
        continue
    codes.add(k)
    shutil.copyfile(A + f, OUT + k + '.webp')


# ── the money ones, with the Zed sign ───────────────────────────────
def fill(a,m,n=2600):
    # smooth filling of the hole from its edges
    a=a.astype(float).copy(); ys,xs=np.where(m); y0,y1,x0,x1=ys.min()-3,ys.max()+4,xs.min()-3,xs.max()+4
    b=a[y0:y1,x0:x1]; k=m[y0:y1,x0:x1]
    for c in range(3): b[...,c][k]=b[...,c][~k].mean()
    for _ in range(n):
        s=(np.roll(b,1,0)+np.roll(b,-1,0)+np.roll(b,1,1)+np.roll(b,-1,1))/4
        b[k]=s[k]
    a[y0:y1,x0:x1]=b; return a
def zed(w,h,t,slash,K=8):
    # the Ƶ as a mask, w x h, stroke t, round ends
    W,H=int((w+2*t)*K),int((h+2*t)*K); im=Image.new('L',(W,H),0); d=ImageDraw.Draw(im); T=t*K; r=T/2
    def ln(p,q):
        d.line([p,q],fill=255,width=int(T)); [d.ellipse([x-r,y-r,x+r,y+r],fill=255) for x,y in (p,q)]
    x0,x1,y0,y1=T+r,W-T-r,T+r,H-T-r
    ln((x0,y0),(x1,y0)); ln((x1,y0),(x0,y1)); ln((x0,y1),(x1,y1))
    cx,cy=W/2,H/2; e=slash*K/2; ln((cx-e,cy),(cx+e,cy))
    return im
def put(src,out,box,test,size,centre,color,light,dark,rot=0,grow=2):
    i=Image.open(A+src+'.webp').convert('RGBA'); a=np.array(i); x0,y0,x1,y1=box
    m=np.zeros(a.shape[:2],bool); sub=a[y0:y1,x0:x1].astype(int); m[y0:y1,x0:x1]=test(sub)
    mm=Image.fromarray((m*255).astype('uint8')).filter(ImageFilter.MaxFilter(2*grow+1)); m=np.array(mm)>0
    rgb=fill(a[...,:3],m); base=Image.fromarray(np.dstack([np.clip(rgb,0,255).astype('uint8'),a[...,3]]),'RGBA')
    w,h,t,sl=size; K=8; z=zed(w,h,t,sl,K)
    if rot: z=z.rotate(rot,Image.BICUBIC,expand=True)
    big=Image.new('L',(256*K,256*K),0); big.paste(z,(int(centre[0]*K-z.width/2),int(centre[1]*K-z.height/2)))
    def lay(shift,blur,col,al):
        q=big.filter(ImageFilter.GaussianBlur(blur*K)) if blur else big
        q=q.transform(q.size,Image.AFFINE,(1,0,-shift[0]*K,0,1,-shift[1]*K)).resize((256,256),Image.LANCZOS).point(lambda v:int(v*al))
        L=Image.new('RGBA',(256,256),col+(0,)); L.putalpha(q); base.alpha_composite(L)
    lay((1.2,1.6),1.4,dark,.45); lay((0,0),0,color,1)
    # a soft light on the upper left edge, like the rest of the set
    e=np.array(big.resize((256,256),Image.LANCZOS)).astype(int); sh=np.roll(np.roll(e,1,0),1,1); hi=np.clip(e-sh,0,255); L=Image.new('RGBA',(256,256),light+(0,)); L.putalpha(Image.fromarray((hi*.75).astype('uint8'))); base.alpha_composite(L)
    base.save(out, quality=90, method=6); return base

r=[]
lum=lambda s:s[...,0]*.3+s[...,1]*.59+s[...,2]*.11
r.append(put('1f4b0',OUT+'1f4b0.webp',(98,102,162,226),lambda s:(lum(s)<128)|((s[...,2]>62)&(s[...,0]<190)),(50,72,13,50),(128,164),(115,66,66),(158,104,98),(120,50,20)))
r.append(put('1f4b5',OUT+'1f4b5.webp',(52,97,102,182),lambda s:(s[...,0]>95),(33,47,8,33),(78,139),(240,240,240),(255,255,255),(8,110,60)))
r.append(put('1f4b8',OUT+'1f4b8.webp',(66,114,120,168),lambda s:(s[...,0]>95)&(s[...,2]>95),(27,38,7,27),(93,141),(240,240,240),(255,255,255),(8,110,60),rot=44))
r.append(put('1f3e6',OUT+'1f3e6.webp',(108,44,146,102),lambda s:(s[...,2]-s[...,1]>30),(23,33,6.4,23),(127,72.5),(118,72,190),(160,120,224),(120,110,150)))
def disc(s,c=(128,128),R=76):
    y0,x0=128-84,128-84; yy,xx=np.mgrid[y0:y0+s.shape[0],x0:x0+s.shape[1]]
    return (xx-c[0])**2+(yy-c[1])**2<R*R
put('1fa99',OUT+'1fa99.webp',(44,44,212,212),disc,(62,80,15,64),(128,128),(255,206,74),(255,240,170),(140,70,6),grow=1)

script = open(os.path.join(HERE, 'zed-icons.template.js'), encoding='utf-8').read()
open(os.path.join(ROOT, 'public', 'asset', 'front', 'js', 'zed-icons.js'), 'w', encoding='utf-8', newline='\n').write(
    script.replace('CODES.split', "'" + ' '.join(sorted(codes)) + "'.split"))
print(len(codes), 'icons')
