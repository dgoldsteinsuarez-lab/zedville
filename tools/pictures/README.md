# Zedville's pictures, made by code

The scenes of the Money Factory, the piggy banks, the Tax Office, the Vocational Training Centre, Holistonomy, the poster
room, the Wellbeing Room, the Language School and FinHero tasks 6 to 32 are small 3D models written in JavaScript (three.js). A headless Chrome lights them, "photographs" them and saves a flat
picture: the website only loads that picture (30 to 200 KB), never the 3D.

## Change a picture

1. The first time: `cd tools/pictures && npm install` (and Python with Pillow, to save the `.webp`).
2. Open its scene in `scenes/`. In the `.txt` files each scene starts with `//// name`:

   | File | Scenes | Saved in `public/images/` |
   |---|---|---|
   | `money-factory.js` | `mf`, the big picture of the Money Factory | `money-factory/scene` |
   | `money-factory-story.txt` | `mf...`, the pictures one reads going down the page and in its three windows | `money-factory/<name without mf>` |
   | `places.txt` | `tax`, `vocational`, `vocai` (AI), `voctwo` (work or university) | `tax-office/scene`, `vocational/scene`, `vocational/robot`, `vocational/roads` |
   | `holistonomy.txt` | `holi`, `globe` and the small things of its games (`i...`: a chip, copper, a motor, a fan, a ship...); `mapiso` and `maptop`, the globe on the City Map (see below) | `holistonomy/...` |
   | `tasks-6-11.txt`, `tasks-12-18.txt`, `tasks-19-32.txt` | one for each FinHero task | `finhero/<name>/scene` |
   | `posters.txt` | `p_...`, one for each poster of the poster room (its words are in `lang/<language>/posters.php`, not in the picture) | `posters/<name without p_>`, and small in `<name>-s` |
   | `wellbeing.txt` | `w_...`, one for each article of City Hall's Wellbeing Room (words: `lang/<language>/wellbeing.php`) | `wellbeing/<name without w_>`, and small in `<name>-s` |
   | `talks.txt` | `t_<conversation>_<1, 2 or 3>`, the three pictures of each conversation of the Language School, and `t_i_...`, the small things one chooses (words: `lang/<language>/talks.php`) | `language-school/<conversation>-<number>`, `language-school/i-...` |
   | `pact.txt` | `g_<name>`, the pictures of the game «The pact» (words: `lang/<language>/game_pact.php`), `g_till0`...`2`, the till that says how it goes, and `ipact`, the game in the menu | `holistonomy/pact-<name>`, `holistonomy/game-pact` |
   | `future.txt` | «Think long term»: `h_<name>`, the pictures of «What is your hour worth?» (words: `lang/<language>/game_hours.php`), and `ihours`, the activity in the menu; `l_<name>` and `ilater`, the ones of «Now or later?» (words: `game_later.php`; `l_good` and `l_bad` are the same country and the page lays one over the other by zones, `.zl-lasts` in later.blade.php: move something in one and it moves in both); `f_<name>` and `ifreedom`, the ones of «Financial freedom» (words: `game_freedom.php`; `f_guru` is seen first through a phone, and `.is-phone` in freedom.blade.php says which part: if the presenter moves, that moves too) | `holistonomy/hours-<name>`, `holistonomy/game-hours`, `holistonomy/later-<name>`, `holistonomy/game-later`, `holistonomy/freedom-<name>`, `holistonomy/game-freedom` |
   | `cost.txt` | `c_<name>`, the pictures of «What do you give up?» (words: `lang/<language>/game_cost.php`; `c_work` and `c_rest` are the same room and hour, `roomC` in `futurekit.js`), and `icost`, the game in the menu | `holistonomy/cost-<name>`, `holistonomy/game-cost` |
   | `windows.txt` | «Broken windows»: `v_<name>`, the pictures of the vote (words: `lang/<language>/windows.php`), of «The broken bus stop» (`game_stop.php`) and of «Does it prove it?» (`game_proof.php`), and `istop` and `iproof`, the two games in the menu. Each broken place and the same one repaired are one function of `streetkit.js` | `holistonomy/windows-<name>`, `holistonomy/game-stop`, `holistonomy/game-proof` |
   | `swan.txt` | `z_<name>`, the pictures of «Did you see it coming?» (words: `lang/<language>/game_swan.php`): the turkey, the shop where no card works, the sale, the farm, the last screen and the small ones of the white swan, the grey rhino and the black swan with their cases, and `iswan`, the game in the menu. `z_swan` is the lake, with the black swan nobody expected | `holistonomy/swan-<name without z_>`, `holistonomy/game-swan` |
   | `monthly.txt` | `y_start`, the picture of «A treat every month» (words: `lang/<language>/game_monthly.php`), and `imonthly`, the game in the menu | `holistonomy/monthly-start`, `holistonomy/game-monthly` |
   | `machines.txt` | `m_<name>`, the pictures of «What about my job?» (words: `lang/<language>/game_machines.php`), and `imachines`, the game in the menu. Whoever speaks over a picture is in `App\Support\Machines::SPEAKERS`, in percent of it, and the seven of `m_end` in `VOICES`: if somebody moves, those numbers move too | `holistonomy/machines-<name>`, `holistonomy/game-machines` |
   | `routes.txt` | `r_<name>`, the pictures of «Trade routes»: the shop (`r_call`, `r_full`, `r_late`), what happens on the way (`r_suez`, `r_frost`, `r_cotton`, `r_magnet`) and `r_alone_<product>`, one country making all of it (words: `lang/<language>/game_routes.php`; its map isn't a picture: the ports and the ways are in `App\Support\TradeMap`) | `holistonomy/routes-<name>` |
   | `invest.txt` | The investments: `n_news-<name>`, one for each piece of news of the market (`App\Support\Market::STORIES`), `n_share`, `n_one`, `n_many`, `n_fund`, `n_iup` and `n_idiv`, the ones of «Your first investment», and `n_basket-0`...`10`, the basket with that many eggs (words: `lang/<language>/invest.php`); and `b_<name>` and `ibubble`, the ones of «The bubble» (words: `game_bubble.php`) | `invest/<name without n_>`, `holistonomy/bubble-<name>`, `holistonomy/game-bubble` |
   | `kiosk.txt` | The Kiosk: `k_scene`, `k_bias`, `k_line`, `k_election` (the ballot box), the two candidates `k_candidate-opportunity` and `k_candidate-solidarity` (words: `lang/<language>/election.php`), and `k_mapiso` and `k_maptop`, the kiosk on the City Map (see below) | `kiosk/<name without k_>` |
   | `closet.txt` | `closet`, the student's closet, empty: the page puts in it what each student has bought (see below) | `closet/scene` |
   | `shop.txt` | `s_<name>`, products of the shops that had no photo: cushion, blanket, curtains, rug, bean bag; the two footballs (`sewnBall` in `tkit.js` paints a real one, panel by panel); and the two basses and the two flutes, in `musickit.js`, where 1 is 10 cm, so they have the proportions of real ones | `shop/<name without s_>` |
   | `city-hall.txt` | `clerk`, the receptionist of City Hall (see below) | |
   | `piggy-banks.js` | `pigs`, the three glass piggy banks at fifteen levels, all in ten seconds | `piggy-banks/<pig>-<level>` |

   `node make.mjs` on its own lists every name.
3. Try it: `node make.mjs snowball --draft` writes `drafts/snowball.png` in about 20 seconds.
4. Make the good one: `node make.mjs snowball` writes the final picture in one to three minutes. Several names can go in
   one command.

It needs Google Chrome and a graphics card.

## What is in each file

- `cast.js`: the people with a name (zoe, omar, nia, grandma...): hair, skin, eyes and clothes. `people.js` sculpts them,
  in the style of the supermarket's and the Educational Finance Department's; `sdf.js` has the shapes they are sculpted
  from and `worker.js` makes several at once.
- `kit.js`, `k2.js`, `out.js`, `mfkit.js`, `wkit.js`, `pkit.js`, `tkit.js`, `pactkit.js`, `futurekit.js`, `machkit.js`, `tradekit.js`, `investkit.js`, `kioskkit.js`, `streetkit.js`, `musickit.js` and `swankit.js`: the furniture, animals, shops, money, machines, goods, houses, trees, instruments and
  vehicles the scenes share. `all.js` puts them all together.
- `world.js`: the countries of the globe (Natural Earth, public domain).
- `ic/`: the little colour pictures on some things (Fluent Emoji, MIT: see `public/images/icons/LICENSE.txt`).
- `pt.js`: the light (path tracing) and the cleaning of the grain.
- `world-map.py`: makes `public/images/holistonomy/world-map.js`, the flat map of the Trade routes game
  (its first lines say how to run it).
- `mk.py`: turns the `.txt` files into one script per scene. `serve.mjs`: opens Chrome and saves what it draws. `save.py`:
  makes the light `.webp`.

## If the Money Factory changes

Its clickable marks are placed by hand: move them in `MoneyFactoryController::SPOTS` (% across, % down) so that each
one sits on a corner of its place. The president's face on the page is cut from this picture
(`public/images/money-factory/president.webp`).

## The globe on the City Map

Holistonomy's globe is part of two map pictures in `public/asset/front/images/city/`: `overview.jpg` (from above) and
`district-5.jpg` (Civic Plaza). To change it:

1. `node make.mjs mapiso maptop` draws it from both angles in `drafts/`.
2. Take the two maps without the globe from git: commit `878da6c`, same folder.
3. `python map-globe.py drafts/mapiso.big.png drafts/maptop.big.png <folder of those maps> <folder for the new ones>`.

It turns Central Park's play area into lawn and puts the globe there. The place one clicks is `spots` in
`CityController::buildings()`.

## The Kiosk on the City Map

The Kiosk is on City Hall's square, in the same two pictures, on top of the globe's:

1. `node make.mjs k_mapiso k_maptop` draws it from both angles in `drafts/`.
2. Take the two maps with the globe and without the kiosk from git: commit `0ca06ba`, same folder. If the globe changes too, do the
   globe first and use its new maps here.
3. `python map-kiosk.py drafts/k_mapiso.big.png drafts/k_maptop.big.png <folder of those maps> <folder for the new ones>`.

## City Hall

Its hall was not made in 3D. `city-hall/make.py` takes the first picture and puts in it the words over the doors, the
receptionist and the words on the screen, in the four languages: `public/images/city-hall/scene.<language>.webp`.

The receptionist is one of our people: `node make.mjs clerk` draws her in `drafts/clerk.big.png`; save it as
`city-hall/clerk.png` and run `python city-hall/make.py`.

## The Language School

After drawing `t_...` pictures again, run `python talk-faces.py`: it cuts from them the round faces beside what each person says
(`language-school/f-<name>.webp`) and makes the small pictures of the menu (`language-school/<conversation>-s.webp`).

A new conversation needs its three scenes here, its words in `lang/<language>/talks.php` (the four languages, each line in
simple words and at native level) and who says what and the options in `App\Support\Talks::SCENES`; its name is in
`lang/<language>/learning.php`.

## The closet

`App\Services\Wardrobe` puts each thing in a free place of `closet/scene`: `BOXES` has the places in percent of the picture (move them
if the scene changes) and `PLACES` says which things go on the floor, below or on a hanger. A product added in Admin appears by
itself, with the shop's photo, if it lasts three years or more. To cut its white background away, so that it looks like the others:
`python closet-things.py <list.tsv>`, with one product a line (id, name and photo, separated by tabs).

## A new poster

1. Add its scene to `scenes/posters.txt` as `//// p_<key>`: `studio()` is the coloured paper and `cam7()` the camera. The top
   37 % of the picture stays free for the words.
2. `node make.mjs p_<key> --draft`, look at it, and `node make.mjs p_<key>`.
3. Add the key to `App\Support\Posters` and its words to `lang/<language>/posters.php` in the four languages.
