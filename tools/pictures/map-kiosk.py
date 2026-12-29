# Puts the Kiosk (scenes/kiosk.txt, k_mapiso and k_maptop) on City Hall's square, in the two map pictures.
# Run from tools/pictures: python map-kiosk.py <mapiso.png> <maptop.png> <folder with the maps without it> <output folder>
import sys, numpy as np
from PIL import Image
iso, top, src, out = sys.argv[1:5]
def put(im, pic, size, centre, at, turn=0):
    """pic scaled to size x size with its point `at` (0-1) on `centre`."""
    g = Image.open(pic).convert('RGBA').resize((size, size), Image.LANCZOS)
    im.paste(g, (round(centre[0] - at[0] * size), round(centre[1] - at[1] * size)), g)
d = Image.open(src + '/district-5.jpg').convert('RGB')
put(d, iso, 215, (1392, 912), (.5, .5 + 1.5 * .8165 / 6))
# the tree in front of it goes on top again: its dark green, as it was
x0, y0, x1, y1 = 1235, 850, 1375, 1010; was = Image.open(src + '/district-5.jpg').convert('RGB').crop((x0, y0, x1, y1)); a = np.array(was).astype(int)
tree = (a[..., 1] > a[..., 0] * 2.2) & (a[..., 1] > a[..., 2] * 2.2) & (a[..., 1] < 175); d.paste(was, (x0, y0), Image.fromarray((tree * 255).astype('uint8')))
d.save(out + '/district-5.jpg', quality=88, optimize=True, progressive=True)
o = Image.open(src + '/overview.jpg').convert('RGB')
put(o, top, 62, (1035, 617), (.5, .5)); o.save(out + '/overview.jpg', quality=88, optimize=True, progressive=True)
