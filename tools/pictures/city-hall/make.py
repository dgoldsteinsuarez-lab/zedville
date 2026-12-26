# City Hall's hall: clean lettering over the doors in each language, a new receptionist (clerk.png), and a screen with real words.
# It starts from the first picture (public/asset/front/images/city-hall.png) and writes public/images/city-hall/scene.<language>.webp.
#   python make.py          (needs Pillow, numpy and the Gill Sans font that comes with Office: GIL_____.TTF)
# The words over the doors are in WORDS. The screen's words are in screen.html: open it in Chrome as screen.html#es, 1569 x 452,
# and save the screenshot as scr_es.png.
import os
import numpy as np
from PIL import Image, ImageDraw, ImageFont, ImageFilter
HERE=os.path.dirname(os.path.abspath(__file__)); PUBLIC=os.path.join(HERE,'..','..','..','public')
SRC=os.path.join(PUBLIC,'asset','front','images','city-hall.png')
rng=np.random.default_rng(3)
im=np.array(Image.open(SRC).convert('RGB')).astype(float)
def blur1(row,n):  # smooth a row of colours
    k=np.ones(n)/n; p=np.pad(row,((n//2,n//2),(0,0)),'edge'); return np.stack([np.convolve(p[:,c],k,'valid') for c in range(3)],1)
def wall(x0,x1,y0,y1):
    top=blur1(im[y0-6:y0,x0:x1].mean(0),25); bot=blur1(im[y1:y1+6,x0:x1].mean(0),25)
    h=y1-y0; t=(np.arange(h)[:,None,None]+.5)/h; new=top[None]*(1-t)+bot[None]*t
    g=rng.normal(0,1.6,(h,x1-x0,1)); g=(g+np.roll(g,1,0)+np.roll(g,1,1))/1.7
    im[y0:y1,x0:x1]=new[:, :x1-x0]+g
# the joint above WELLBEING ROOM ends in the lettering: the whole of it goes
for y in range(1047,1106):
    a,b=im[y,2700:2705].mean(0),im[y,2722:2727].mean(0); t=np.linspace(0,1,18)[:,None]; im[y,2705:2723]=a*(1-t)+b*t+rng.normal(0,1.2,(18,1))
wall(1286,1592,1092,1142); wall(2494,2824,1092,1142)
# --- the receptionist: the drawing of the first picture was deformed, so the wall and the desk are painted again where she
# stood and the one of clerk.png (node ../make.mjs clerk, one of our own characters) stands there ---
X0,X1,Y0,Y1=616,890,1318,1625
EDGE=np.interp(np.arange(im.shape[1]),[545,600,700,800,900,1000],[1615.5,1611.5,1606.5,1600.5,1594.5,1590.5])   # the top of the desk, column by column
# 1. the wall: the colours over her head, darkened down the wall as at both sides of her
top=im[Y0-14:Y0-2,X0:X1].mean(0); yy=np.arange(Y0,Y1)
def down(a,b,last):
    v=im[Y0:Y1,a:b].mean(1); r=v/im[Y0-14:Y0-2,a:b].mean((0,1)); bad=yy>last; r[bad]=r[~bad][-6:].mean(0); return blur1(r,15)
L,R=down(604,614,1600),down(796,808,1566); t=np.clip((np.arange(X0,X1)-610)/(802-610),0,1)[None,:,None]
new=top[None]*(L[:,None]*(1-t)+R[:,None]*t)+rng.normal(0,1.1,(Y1-Y0,X1-X0,1))
low=im[1546:1558,X0:X1].mean(0); g=np.clip((np.arange(X0,X1)-800)/6,0,1)[None,:,None]*np.clip((yy-1556)/8,0,1)[:,None,None]   # by the books: as just above
new=new*(1-g)+(low[None]+rng.normal(0,1.1,(Y1-Y0,X1-X0,1)))*g
k=Image.new('L',(X1-X0,Y1-Y0),0); ImageDraw.Draw(k).polygon([(p-X0,q-Y0) for p,q in ((619,1322),(780,1322),(786,1470),(776,1500),(800,1572),(884,1566),(884,1625),(619,1625))],fill=255)
a=np.array(k.filter(ImageFilter.GaussianBlur(3))).astype(float)[...,None]/255*np.clip(EDGE[X0:X1][None,:]-yy[:,None]+.5,0,1)[...,None]
im[Y0:Y1,X0:X1]=im[Y0:Y1,X0:X1]*(1-a)+new*a
# 2. the wood her arm covered: the desk's edge as at both sides
def wood(a,b): return np.stack([[np.interp(EDGE[x]+r,np.arange(im.shape[0]),im[:,x,c]) for c in range(3)] for x in range(a,b) for r in range(14)]).reshape(b-a,14,3).mean(0)
A,B=wood(606,618),wood(990,1000)
for x in range(626,900):
    q=(x-612)/(995-612); e=EDGE[x]; w=min(1,(x-626)/14,(900-x)/14)
    for y in range(int(e),int(e)+13):
        r=y+.5-e; c=np.array([np.interp(r,np.arange(14),(A*(1-q)+B*q)[:,n]) for n in range(3)])+rng.normal(0,1.2)
        cover=np.clip(r+.5,0,1); f=w*(1 if r<8 else np.clip((12-r)/4,0,1)); im[y,x]=im[y,x]*(1-f)+(im[y,x]*(1-cover)+c*cover)*f
desk=np.clip(im,0,255)
# 3. she: cut a little inside her outline, which takes the colours of the inside
c=np.array(Image.open(os.path.join(HERE,'clerk.png')).convert('RGBA')).astype(float); al=c[...,3]/255; rgb=c[...,:3]
ok=np.array(Image.fromarray(((al>.995)*255).astype('uint8')).filter(ImageFilter.MinFilter(11)))>128
for _ in range(10):
    s=np.zeros_like(rgb); n=np.zeros(ok.shape)
    for dy,dx in ((0,1),(0,-1),(1,0),(-1,0),(1,1),(-1,-1),(1,-1),(-1,1)):
        m=np.roll(ok,(dy,dx),(0,1)); s+=np.roll(rgb,(dy,dx),(0,1))*m[...,None]; n+=m
    g=(~ok)&(n>0); rgb[g]=s[g]/n[g][:,None]; ok=ok|g
# her hair shines grey along its outline (the sky of the drawing): this hall is warm, so it stays brown
m=Image.fromarray(((al>.5)*255).astype('uint8')); dist=np.zeros(al.shape)
for _ in range(17): dist+=np.array(m)>128; m=m.filter(ImageFilter.MinFilter(5))
lum=rgb.mean(2); hair=(rgb[...,0]>=rgb[...,1])&(rgb[...,0]<178)&(lum<160); hair=np.array(Image.fromarray((hair*255).astype('uint8')).filter(ImageFilter.GaussianBlur(2))).astype(float)/255
w=(np.clip(1-dist/17,0,1)**.8*.85*hair)[...,None]; rgb=rgb*(1-w)+np.array([104,60,36])*(.62+.38*np.clip(lum/105,0,1.35))[...,None]*w
al=np.array(Image.fromarray((np.clip((al-.5)*2,0,1)*255).astype('uint8')).filter(ImageFilter.MinFilter(3)))
she=Image.fromarray(np.dstack([np.clip(rgb,0,255).astype('uint8'),al])).convert('RGBa'); z=.418; she=she.resize((round(she.width*z),round(she.height*z)),Image.LANCZOS).convert('RGBA')
ox=700-round(she.width*.47); oy=1332-she.getchannel('A').getbbox()[1]; al=np.array(she.getchannel('A')).astype(float)/255; h,w=al.shape; yy,xx=np.mgrid[0:h,0:w]
al*=np.clip(EDGE[xx+ox]-(yy+oy),0,1)   # behind the desk
rgb=np.clip(np.array(she.convert('RGB')).astype(float)*np.array([1.03,.985,.93])*(1-.10*np.clip((yy+oy-1520)/90,0,1))[...,None]*(1+.03*(xx/w-.5))[...,None],0,255)   # the light of the hall
sh=np.array(Image.fromarray((al*255).astype('uint8')).filter(ImageFilter.GaussianBlur(10))).astype(float)/255*.30
d=desk.copy(); d[oy+4:oy+4+h,ox-8:ox-8+w]*=1-sh[...,None]*np.array([.35,.5,.62])   # her shadow on the wall
d[oy:oy+h,ox:ox+w]=d[oy:oy+h,ox:ox+w]*(1-al[...,None])+rgb*al[...,None]
Y,X=np.mgrid[0:d.shape[0],0:d.shape[1]]; q=(Y>=EDGE[X]-.5)&(X>545)&(X<1010)&(Y<1700); d[q]=desk[q]
base=Image.fromarray(np.clip(d,0,255).astype('uint8'))
# --- lettering and screen in each language ---
OUT=os.environ.get('OUT',os.path.join(PUBLIC,'images','city-hall')); os.makedirs(OUT,exist_ok=True)
WORDS={'en':('CIVIC CHAMBER','WELLBEING ROOM'),'es':('CÁMARA CÍVICA','SALA DE BIENESTAR'),'fr':('CHAMBRE CIVIQUE','SALLE DU BIEN-ÊTRE'),'de':('BÜRGERKAMMER','RAUM FÜR WOHLBEFINDEN')}
def sign(img,text,cx,baseline,cap=29,track=2.2,most=408):
    q=6
    while True:
        f=ImageFont.truetype('GIL_____.TTF',int(cap*q/.682)); w=sum(f.getlength(c) for c in text)+track*q*(len(text)-1)
        if w/q<=most: break
        cap-=.5
    L=Image.new('L',(int(w)+80*q,int(cap*q*2.4)),0); d=ImageDraw.Draw(L); x=40*q
    for c in text: d.text((x,cap*q*1.7),c,font=f,fill=255,anchor='ls',stroke_width=int(q*.55),stroke_fill=255); x+=f.getlength(c)+track*q
    s=L.resize((L.width//q,L.height//q),Image.LANCZOS); ox,oy=int(cx-s.width/2),int(baseline-cap*1.7)
    def lay(m,dx,dy,col,al): img.paste(Image.new('RGB',m.size,col),(ox+dx,oy+dy),m.point(lambda v:int(v*al)))
    lay(s.filter(ImageFilter.GaussianBlur(3)),3,5,(120,92,62),.55); lay(s,1,2,(96,74,52),.8); lay(s,0,0,(33,26,24),1)
for l,(a_,b_) in WORDS.items():
    o=base.copy(); sign(o,a_,1436,1133); sign(o,b_,2656,1133)
    sc=Image.open(os.path.join(HERE,f'scr_{l}.png')).convert('RGB').resize((1571,454),Image.LANCZOS); o.paste(sc,(1259,579))
    o.resize((2400,1341),Image.LANCZOS).save(os.path.join(OUT,f'scene.{l}.webp'),quality=86,method=6)
