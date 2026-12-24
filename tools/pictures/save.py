import sys,os
from PIL import Image,ImageFilter
src,out,w=sys.argv[1],sys.argv[2],int(sys.argv[3]); i=Image.open(src); a=i.mode=='RGBA' and i.getextrema()[3][0]<255; i=i.convert('RGBA' if a else 'RGB'); h=round(i.height*w/i.width)
if a:
    q=i.convert('RGBa').resize((w,h),Image.LANCZOS).convert('RGBA')
else: q=i.resize((w,h),Image.LANCZOS).filter(ImageFilter.UnsharpMask(1.2,45,2))
os.makedirs(os.path.dirname(out),exist_ok=True); q.save(out,quality=86,method=6); print('OK',out[-34:],q.size,os.path.getsize(out)//1024,'KB')
