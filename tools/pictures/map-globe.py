# Puts Holistonomy's globe (sc_mapiso.js, sc_maptop.js) on Central Park's play area, in the two map pictures.
# Run from the project: python tools/pictures/map-globe.py <mapiso.png> <maptop.png> <folder with the untouched originals> <output folder>
import sys, numpy as np
from PIL import Image, ImageDraw
iso, top, src, out = sys.argv[1:5]
def clean(im, box, lawn, keep):
    """The play area's sand and swings become lawn; keep(x, y) is what belongs to its neighbours."""
    a = np.array(im); x0, y0, x1, y1 = box; ys, xs = np.mgrid[y0:y1, x0:x1]
    m = ~keep(xs, ys); a[y0:y1, x0:x1][m] = lawn; return Image.fromarray(a)
def common(im, box):
    """The colour most pixels of a box have: the lawn around the play area."""
    a = np.array(im.crop(box)).reshape(-1, 3); c, n = np.unique(a, axis=0, return_counts=True); return tuple(int(v) for v in c[n.argmax()])
def back(im, orig, box, lawn):
    """What stands in front of the plaza (the picnic tables) goes on top of it again."""
    a, b = np.array(im), np.array(orig); x0, y0, x1, y1 = box; p = b[y0:y1, x0:x1]
    m = np.abs(p.astype(int) - lawn).sum(-1) > 60; a[y0:y1, x0:x1][m] = p[m]; return Image.fromarray(a)
def put(im, pic, size, centre, at):
    """pic scaled to size x size with its point `at` (0-1) on `centre`."""
    g = Image.open(pic).convert('RGBA').resize((size, size), Image.LANCZOS)
    im.paste(g, (round(centre[0] - at[0] * size), round(centre[1] - at[1] * size)), g)
d = Image.open(src + '/district-5.jpg').convert('RGB'); lawn = common(d, (760, 390, 1080, 545)); first = d.copy()
d = clean(d, (818, 405, 1064, 535), lawn, lambda x, y: ((x > 1030) & (y < 418)) | ((x < 832) & (y > 505)))
put(d, iso, 353, (925, 474), (.5, .5 + .9 * .8165 / 3.6))
for box in ((899, 533, 928, 566), (803, 508, 831, 540)): d = back(d, first, box, lawn)
d.save(out + '/district-5.jpg', quality=88, optimize=True, progressive=True)
o = Image.open(src + '/overview.jpg').convert('RGB'); lawn = common(o, (640, 480, 780, 600))
o = clean(o, (682, 488, 757, 582), lawn, lambda x, y: ((x < 694) & (y < 510)) | ((x > 747) & (y > 575)))
put(o, top, 108, (719.5, 541), (.5, .5)); o.save(out + '/overview.jpg', quality=88, optimize=True, progressive=True)
