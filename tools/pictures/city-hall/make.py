# City Hall's hall: clean lettering over the doors in each language, the receptionist's eyes, and a screen with real words.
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
base=Image.fromarray(np.clip(im,0,255).astype('uint8'))
# --- the eyes, painted four times bigger ---
K=16; X0,Y0,X1,Y1=640,1380,800,1460
f=base.crop((X0,Y0,X1,Y1)); a=np.array(f).astype(float)
def px(cx,cy): return cx/4+560-X0, cy/4+1300-Y0   # from the 4x crop I measured on
def heal(box,n=1500):
    x0,y0=px(*box[:2]); x1,y1=px(*box[2:]); yy,xx=np.mgrid[0:a.shape[0],0:a.shape[1]]
    cx,cy,rx,ry=(x0+x1)/2,(y0+y1)/2,(x1-x0)/2,(y1-y0)/2; m=((xx-cx)/rx)**2+((yy-cy)/ry)**2<=1
    for c in range(3): a[...,c][m]=a[...,c][~m & (((xx-cx)/(rx*1.25))**2+((yy-cy)/(ry*1.25))**2<=1)].mean()
    for _ in range(n):
        s=(np.roll(a,1,0)+np.roll(a,-1,0)+np.roll(a,1,1)+np.roll(a,-1,1))/4; a[m]=s[m]
heal((452,446,616,556)); heal((694,436,800,526))
face=Image.fromarray(np.clip(a,0,255).astype('uint8')).resize((f.width*K,f.height*K),Image.BICUBIC).convert('RGBA')
def P(cx,cy): x,y=px(cx,cy); return x*K,y*K
def curve(pts,n=40):
    # smooth line through points (Catmull-Rom)
    p=[pts[0]]+list(pts)+[pts[-1]]; out=[]
    for i in range(1,len(p)-2):
        p0,p1,p2,p3=[np.array(q,float) for q in p[i-1:i+3]]
        for t in np.linspace(0,1,n,endpoint=False): out.append(tuple(.5*((2*p1)+(-p0+p2)*t+(2*p0-5*p1+4*p2-p3)*t*t+(-p0+3*p1-3*p2+p3)*t**3)))
    return out+[tuple(pts[-1])]
def layer(draw,blur=0,alpha=1):
    L=Image.new('RGBA',face.size,(0,0,0,0)); draw(ImageDraw.Draw(L)); 
    if blur: L=L.filter(ImageFilter.GaussianBlur(blur))
    if alpha<1: L.putalpha(L.getchannel('A').point(lambda v:int(v*alpha)))
    return L
def eye(top,bot,iris,r,lash,flick,wing):
    T=curve([P(*q) for q in top]); B=curve([P(*q) for q in bot]); shape=T+B[::-1]; u=K/4
    m=Image.new('L',face.size,0); ImageDraw.Draw(m).polygon(shape,fill=255); m=m.filter(ImageFilter.GaussianBlur(K*.10))
    ball=Image.new('RGBA',face.size,(250,247,243,255)); d=ImageDraw.Draw(ball); cx,cy=P(*iris); R=r*u
    d.ellipse([cx-R,cy-R,cx+R,cy+R],fill=(66,34,20,255)); d.ellipse([cx-R*.88,cy-R*.88,cx+R*.88,cy+R*.88],fill=(112,62,34,255))
    g=layer(lambda q:q.ellipse([cx-R*.7,cy+R*.02,cx+R*.7,cy+R*.92],fill=(186,112,58,255)),R*.2,.9); ball.alpha_composite(g)
    d=ImageDraw.Draw(ball); d.ellipse([cx-R*.46,cy-R*.46,cx+R*.46,cy+R*.46],fill=(20,10,10,255))
    ball.alpha_composite(layer(lambda q:q.line(T,fill=(70,40,36,255),width=int(9*u)),4*u,.55))      # shade under the lid
    d=ImageDraw.Draw(ball); h=R*.30; d.ellipse([cx-R*.42-h,cy-R*.44-h,cx-R*.42+h,cy-R*.44+h],fill=(255,255,255,255)); h=R*.13; d.ellipse([cx+R*.38-h,cy+R*.36-h,cx+R*.38+h,cy+R*.36+h],fill=(255,255,255,220))
    face.alpha_composite(layer(lambda q:q.polygon(shape,fill=(176,96,70,255)),7*u,.30))                # warm shade round the eye
    face.paste(ball,(0,0),m)
    face.alpha_composite(layer(lambda q:q.line(B,fill=(140,70,54,255),width=int(3*u)),1.2*u,.65))
    # the upper lash: thick in the middle, thin at the ends, with a little wing
    n=len(T); up=[]; dn=[]
    for i,(x,y) in enumerate(T):
        t=i/(n-1); w=lash*u*(np.sin(np.pi*min(1,max(0,t*.86+(.02 if wing<0 else .12))))**.6); up.append((x,y-w)); dn.append((x,y+w*.25))
    face.alpha_composite(layer(lambda q:q.polygon(up+dn[::-1],fill=(44,20,18,255)),.6*u))
    for (x,y),(dx,dy) in flick: 
        x,y=P(x,y); face.alpha_composite(layer(lambda q:q.polygon([(x-3*u,y-4*u),(x+dx*u,y+dy*u),(x+3*u,y+3*u)],fill=(44,20,18,255)),.6*u))
# her right eye (left on the picture), the nearer one
eye([(474,500),(496,474),(532,462),(566,470),(590,494)],[(474,500),(500,519),(534,527),(566,518),(590,494)],(538,494),29,8,[((478,496),(-15,-10)),((489,482),(-13,-14))],-1)
# her left eye
eye([(706,490),(722,466),(750,457),(774,464),(788,482)],[(706,490),(724,510),(750,516),(774,506),(788,482)],(750,486),27,7.5,[((785,480),(12,-11)),((776,468),(11,-14))],1)
# her right eyebrow, which the retouch had left out, and the left one again
def brow(pts,w):
    c=curve([P(*q) for q in pts]); n=len(c); u=K/4; up=[(x,y-w*u*np.sin(np.pi*(.12+.8*i/(n-1)))) for i,(x,y) in enumerate(c)]; dn=[(x,y+w*u*.35) for x,y in c]
    face.alpha_composite(layer(lambda q:q.polygon(up+dn[::-1],fill=(66,32,26,255)),1.1*u,.95))
brow([(484,450),(510,436),(546,433),(582,442)],9)
small=face.convert('RGB').resize(f.size,Image.LANCZOS); base.paste(small,(X0,Y0))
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
