# python closet-things.py <list.tsv>  -> small pictures of the shop's products for the student's wardrobe
# The list has one product a line: id, name, file in public/uploads/products (or in public/images/shop).
# A white background is cut away, the empty margin too, and the picture is saved 280 px at most in public/images/closet/things.
import sys, os
from PIL import Image, ImageDraw, ImageFilter, ImageChops
root = os.path.join(os.path.dirname(os.path.abspath(__file__)), '..', '..', 'public'); out = os.path.join(root, 'images', 'closet', 'things'); os.makedirs(out, exist_ok=True)
total = 0
for line in open(sys.argv[1], encoding='utf-8'):
    _, name, f = line.rstrip('\r\n').split('\t')
    p = os.path.join(root, 'uploads', 'products', f)
    if not os.path.exists(p): p = os.path.join(root, 'images', 'shop', f)
    if not os.path.exists(p): print('no picture:', name); continue
    im = Image.open(p).convert('RGBA'); im.thumbnail((900, 900), Image.LANCZOS)
    if min(im.getpixel(q)[3] for q in ((2, 2), (im.width - 3, 2), (2, im.height - 3))) > 200:   # a picture on a white background
        big = Image.new('RGB', (im.width + 4, im.height + 4), '#FFFFFF'); big.paste(im.convert('RGB'), (2, 2)); mark = (255, 0, 255)
        ImageDraw.floodfill(big, (0, 0), mark, thresh=26)
        gone = Image.new('L', big.size, 0); gone.putdata([255 if q == mark else 0 for q in big.getdata()]); gone = gone.crop((2, 2, im.width + 2, im.height + 2))
        keep = ImageChops.invert(gone).filter(ImageFilter.MinFilter(3)).filter(ImageFilter.GaussianBlur(.8)); im.putalpha(ImageChops.darker(im.getchannel('A'), keep))
    box = im.getchannel('A').point(lambda v: 255 if v > 24 else 0).getbbox(); im = im.crop(box)
    k = 280 / max(im.size); im = im.convert('RGBa').resize((max(1, round(im.width * k)), max(1, round(im.height * k))), Image.LANCZOS).convert('RGBA')
    to = os.path.join(out, os.path.splitext(os.path.basename(f))[0] + '.webp'); im.save(to, quality=84, method=6); total += os.path.getsize(to)
print('done,', total // 1024, 'KB')
