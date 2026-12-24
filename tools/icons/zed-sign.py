# Ƶ (U+01B5) in Manrope's own shapes: its Z with a bar across, as one small variable font. It has to be variable:
# a browser only joins faces of the same family that have the same range of weights (Google's is 200-800).
# pip install fonttools brotli; then: python tools/icons/zed-sign.py <Manrope variable .ttf> public/asset/front/fonts
import sys
from fontTools.ttLib import TTFont
from fontTools import subset
from fontTools.ttLib.tables import _g_l_y_f as G
import array, os
src, out = sys.argv[1], sys.argv[2]
f = TTFont(src); name = f.getBestCmap()[ord('Z')]
for t in f['cmap'].tables:
    if t.isUnicode(): t.cmap = {0x1B5: name}
f['cmap'].tables = [t for t in f['cmap'].tables if t.isUnicode()]
o = subset.Options(); o.flavor = 'woff2'; o.layout_features = []; o.name_IDs = [0, 1, 2, 13, 14, 256]; o.hinting = False; o.drop_tables += ['GSUB', 'GPOS', 'GDEF', 'STAT', 'MVAR']; o.notdef_outline = False; o.glyph_names = True
s = subset.Subsetter(o); s.populate(unicodes=[0x1B5]); s.subset(f)
g = f['glyf'][name]; pts = list(g.coordinates); n = len(pts)
P = lambda x, y: next(i for i, p in enumerate(pts) if (x is None or p[0] == x) and (y is None or p[1] == y))
xs, ys = [p[0] for p in pts], sorted({p[1] for p in pts})
L, R, T, B = xs.index(min(xs)), xs.index(max(xs)), P(None, ys[-1]), P(None, ys[2])   # left, right, top, the top of the lower stroke
def bar(v):   # the bar's four corners from any set of points (or of their changes): it is a sum of them
    x0, x1 = v[L][0] * .9 + v[R][0] * .1, v[L][0] * .1 + v[R][0] * .9
    m, h = v[T][1] / 2, v[B][1] * .33
    return [(x0, m - h), (x0, m + h), (x1, m + h), (x1, m - h)]
area = sum(a[0] * b[1] - b[0] * a[1] for a, b in zip(pts, pts[1:] + pts[:1]))
order = (lambda q: q) if area < 0 else (lambda q: q[::-1])
ends = list(g.endPtsOfContours)
from fontTools.varLib.iup import iup_delta
phantom, _ = f['glyf']._getCoordinatesAndControls(name, f['hmtx'].metrics)
allp = list(phantom)
for v in f['gvar'].variations[name]:
    v.calcInferredDeltas(allp, ends)
    d = [(c or (0, 0)) for c in v.coordinates]
    d = [(round(a), round(b)) for a, b in d]
    v.coordinates = d[:n] + [(round(a), round(b)) for a, b in order(bar(d[:n]))] + d[n:]
new = [(round(a), round(b)) for a, b in order(bar(pts))]
g.coordinates = G.GlyphCoordinates(pts + new); g.flags = array.array('B', list(g.flags) + [1] * 4); g.flags[0] |= 0x40   # overlapping shapes
g.endPtsOfContours = ends + [n + 3]; g.numberOfContours = len(g.endPtsOfContours); g.recalcBounds(f['glyf'])
for r in f['name'].names:
    if r.nameID == 1: r.string = 'Zed Sign'
p = os.path.join(out, 'zed-sign.woff2'); subset.save_font(f, p, o); print([ (a.axisTag, a.minValue, a.defaultValue, a.maxValue) for a in f['fvar'].axes], new, os.path.getsize(p), 'bytes')
