"""The world map of the Holistonomy games: public/images/holistonomy/world-map.js.

    python -I tools/pictures/world-map.py <countries-110m.json>

The shapes are Natural Earth's (public domain), 1:110m, as TopoJSON from the npm package world-atlas 2.0.2
(countries-110m.json). They are drawn in the Natural Earth projection, in tenths of a unit so that every number is
whole: `land` is all the land without borders, `one` the outline of the places the games light up, and `at` where a
place's pin goes. Antarctica is left out.
"""
import json
import math
import sys

# ISO code: (name in the file, longitude and latitude of its pin)
PLACES = {
    'AU': ('Australia', 134, -25), 'BD': ('Bangladesh', 90.2, 23.8), 'BJ': ('Benin', 2.3, 9.6), 'BR': ('Brazil', -51, -10),
    'CA': ('Canada', -100, 55), 'CH': ('Switzerland', 8.2, 46.8), 'CI': ("Côte d'Ivoire", -5.6, 7.5), 'CL': ('Chile', -70.5, -30),
    'CN': ('China', 105, 34), 'CO': ('Colombia', -73.5, 4), 'DE': ('Germany', 10.3, 51), 'EC': ('Ecuador', -78.5, -1.5),
    'ES': ('Spain', -3.6, 40.2), 'FR': ('France', 2.5, 46.6), 'GB': ('United Kingdom', -1.5, 52.6), 'GH': ('Ghana', -1.1, 7.8),
    'ID': ('Indonesia', 113.5, -1), 'IN': ('India', 78.5, 22.5), 'IT': ('Italy', 12.4, 43), 'JP': ('Japan', 138.2, 36.4),
    'KR': ('South Korea', 127.9, 36.4), 'MX': ('Mexico', -102.5, 23.8), 'MY': ('Malaysia', 102.3, 4), 'NL': ('Netherlands', 5.6, 52.3),
    'PE': ('Peru', -75.2, -9.6), 'TR': ('Turkey', 35, 39), 'TW': ('Taiwan', 121, 23.7), 'US': ('United States of America', -98.5, 39),
    'VN': ('Vietnam', 107.8, 14.5), 'ZA': ('South Africa', 24.5, -29),
}
SCALE = 1700  # the globe's radius, in tenths


def project(lon, lat):
    """Natural Earth projection (Tom Patterson, Bojan Savric)."""
    l, p = math.radians(lon), math.radians(lat)
    p2 = p * p
    p4 = p2 * p2
    x = l * (0.8707 - 0.131979 * p2 + p4 * (-0.013791 + p4 * (0.003971 * p2 - 0.001529 * p4)))
    y = p * (1.007226 + p2 * (0.015085 + p4 * (-0.044475 + 0.028874 * p2 - 0.005916 * p4)))
    return 5000 + x * SCALE, 2600 - y * SCALE


topo = json.load(open(sys.argv[1], encoding='utf-8'))
(sx, sy), (tx, ty) = topo['transform']['scale'], topo['transform']['translate']
arcs = []
for arc in topo['arcs']:
    x = y = 0
    line = []
    for dx, dy in arc:
        x, y = x + dx, y + dy
        line.append((x * sx + tx, y * sy + ty))
    arcs.append(line)


def unwrap(ring):
    """A ring that crosses the 180th meridian goes on past it instead of jumping to the other side of the map."""
    out = [ring[0]]
    for lon, lat in ring[1:]:
        while lon - out[-1][0] > 180:
            lon -= 360
        while lon - out[-1][0] < -180:
            lon += 360
        out.append((lon, lat))
    return out


def path(geometry, near=None):
    """An SVG path in relative whole numbers; points that fall on the one before are left out. With `near`, only what
    is around that longitude (France without French Guiana)."""
    out = ''
    for polygon in geometry['arcs'] if geometry['type'] == 'MultiPolygon' else [geometry['arcs']]:
        for ids in polygon:
            ring = []
            for i in ids:
                line = arcs[i] if i >= 0 else arcs[~i][::-1]
                ring += line if not ring else line[1:]
            ring = unwrap(ring)
            if min(lat for _, lat in ring) < -60 or (near is not None and abs(ring[0][0] - near) > 45):
                continue
            points = [tuple(round(v) for v in project(*point)) for point in ring]
            area = sum(a[0] * b[1] - b[0] * a[1] for a, b in zip(points, points[1:])) / 2
            if abs(area) < 60 and len(points) > 3:  # a dot of an island nobody would see
                continue
            (px, py), steps = points[0], []
            for x, y in points[1:]:
                if (x, y) != (px, py):
                    steps.append(f'{x - px}' + (f' {y - py}' if y >= py else f'{y - py}'))
                    px, py = x, y
            out += f'M{points[0][0]} {points[0][1]}l' + ' '.join(steps) + 'z'
    return out


countries = {g['properties']['name']: g for g in topo['objects']['countries']['geometries']}
land = topo['objects']['land']
land = ''.join(path(g) for g in land.get('geometries', [land]))
data = {
    'view': [680, 240, 8640, 3900],
    'land': land,
    'one': {code: path(countries[name], None if code in ('US', 'CA') else lon) for code, (name, lon, _) in PLACES.items()},
    'at': {code: [round(v) for v in project(lon, lat)] for code, (_, lon, lat) in PLACES.items()},
}
out = 'public/images/holistonomy/world-map.js'
with open(out, 'w', encoding='utf-8', newline='\n') as f:
    f.write('// Made by tools/pictures/world-map.py from Natural Earth 1:110m (public domain).\nwindow.ZV_WORLD = '
            + json.dumps(data, ensure_ascii=False, separators=(',', ':')) + ';\n')
print(out, len(open(out, encoding='utf-8').read()) // 1024, 'KB')
