# python cut-pigs.py <folder with pigs-0.png, pigs-1.png and pigs-2.png> <folder for the 45 pictures>
import sys
from PIL import Image
src, out = sys.argv[1:3]
for lot, levels in enumerate(([0, 2, 5, 10, 15], [20, 25, 30, 40, 50], [60, 70, 80, 90, 100])):  # scenes/piggy-banks.js
    sheet = Image.open(f'{src}/pigs-{lot}.png').convert('RGB')
    w, h = sheet.width // 5, sheet.height // 3
    assert sheet.getpixel((2, 2)) == (255, 255, 255), 'the graphics card stopped: try again'
    for i, level in enumerate(levels):
        for j, pig in enumerate(('saved', 'spent', 'given')):
            sheet.crop((i * w, j * h, (i + 1) * w, (j + 1) * h)).save(f'{out}/{pig}-{level}.webp', quality=88, method=6)
print('OK the 45 piggy banks')
