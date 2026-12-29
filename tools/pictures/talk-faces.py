# The round faces beside what each person says in the Language School, and the small pictures of its menu, cut from the
# conversations' pictures (public/images/language-school). Run it after drawing any `t_...` picture again:
#   python talk-faces.py
import os
from PIL import Image

HERE = os.path.dirname(os.path.abspath(__file__))
DIR = os.path.join(HERE, '..', '..', 'public', 'images', 'language-school')

# who: the picture, the middle of the face (% across, % down) and how wide the cut is (% of the picture's width).
# The clerk opens Nia's account and the adviser gives Ben his card: both are 'employee' in App\Support\Talks.
FACES = {
    'zoe': ('party-1', 19.5, 37, 21), 'max': ('party-1', 82, 37, 21), 'cashier': ('party-3', 71.5, 37, 19),
    'omar': ('match-1', 20, 39.5, 20.5), 'mei': ('match-1', 80.5, 39.5, 20), 'seller': ('match-2', 71.3, 37, 18.5),
    'leo': ('jacket-1', 21.5, 35.5, 18.5), 'assistant': ('jacket-1', 79, 38.5, 20),
    'nia': ('account-1', 24.5, 40, 22.5), 'clerk': ('account-1', 71, 38, 18.5),
    'ben': ('card-1', 20, 40.5, 18.5), 'adviser': ('card-1', 78.5, 38, 19),
    'lola': ('lost-2', 24.3, 42.5, 19.5), 'agent': ('lost-2', 76.5, 38.5, 19.5),
    'caller': ('fraud-1', 20.8, 37.5, 17.5), 'grandma': ('fraud-2', 26, 36.5, 21), 'insurer': ('bike-1', 76, 39, 20),
}
SCENES = ['party', 'match', 'jacket', 'account', 'card', 'lost', 'fraud', 'bike']


def picture(name):
    path = os.path.join(DIR, name + '.webp')
    return Image.open(path).convert('RGB') if os.path.isfile(path) and os.path.getsize(path) else None


for who, (name, x, y, wide) in FACES.items():
    full = picture(name)
    if not full:
        print('no', name)
        continue
    side = full.width * wide / 100
    left, top = full.width * x / 100 - side / 2, full.height * y / 100 - side / 2
    face = full.resize((144, 144), Image.LANCZOS, box=(left, top, left + side, top + side))
    face.save(os.path.join(DIR, 'f-' + who + '.webp'), quality=86, method=6)

for scene in SCENES:
    full = picture(scene + '-1')
    if not full:
        print('no', scene + '-1')
        continue
    full.resize((560, 350), Image.LANCZOS).save(os.path.join(DIR, scene + '-s.webp'), quality=84, method=6)
print('faces and small pictures made')
