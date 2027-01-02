// node make.mjs name [name...] [--draft]   see README.md
import { execFileSync, spawnSync } from 'node:child_process';
import { existsSync, mkdirSync, rmSync, readdirSync, readFileSync } from 'node:fs';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';

const here = dirname(fileURLToPath(import.meta.url));
process.chdir(here);
const draft = process.argv.includes('--draft');
const names = process.argv.slice(2).filter(a => !a.startsWith('--'));

// where each picture goes in public/images, and its size: [folder/file, drawn width, drawn height, saved width]
const BAND = [2160, 720, 1440], STORY = [1920, 1080, 1280], ICON = [900, 900, 320], POSTER = [840, 1200, 800], TALK = [1600, 1000, 1200], PACT = [1760, 990, 1280];
const out = {
    mf: ['money-factory/scene', 2160, 1215, 1440],
    tax: ['tax-office/scene', ...BAND],
    vocational: ['vocational/scene', ...BAND],
    vocai: ['vocational/robot', ...STORY],
    voctwo: ['vocational/roads', ...STORY],
    holi: ['holistonomy/scene', 2160, 900, 1440],
    globe: ['holistonomy/globe', 1200, 1200, 640],
    mapiso: ['', 1056, 1056, 0],   // the globe on the two map pictures: drawn here, placed by map-globe.py
    maptop: ['', 864, 864, 0],
    ichip: ['holistonomy/chip', ...ICON],
    icopper: ['holistonomy/copper', ...ICON],
    ifert: ['holistonomy/fertiliser', ...ICON],
    icotton: ['holistonomy/cotton', ...ICON],
    idomino: ['holistonomy/game-domino', ...ICON],
    igate: ['holistonomy/game-tariff', ...ICON],
    ipatent: ['holistonomy/game-patent', ...ICON],
    iship: ['holistonomy/game-routes', ...ICON],
    iwasher: ['holistonomy/washer', ...ICON],
    isteel: ['holistonomy/steel', ...ICON],
    iore: ['holistonomy/ore', ...ICON],
    iwire: ['holistonomy/wire', ...ICON],
    imotor: ['holistonomy/motor', ...ICON],
    ifan: ['holistonomy/fan', ...ICON],
    ibrand: ['holistonomy/brand', ...ICON],
    ipact: ['holistonomy/game-pact', ...ICON],
    ihours: ['holistonomy/game-hours', ...ICON],
    ilater: ['holistonomy/game-later', ...ICON],
    ifreedom: ['holistonomy/game-freedom', ...ICON],
    imachines: ['holistonomy/game-machines', ...ICON],
    ibubble: ['holistonomy/game-bubble', ...ICON],
    icost: ['holistonomy/game-cost', ...ICON],
    iswan: ['holistonomy/game-swan', ...ICON],
    istop: ['holistonomy/game-stop', ...ICON],
    iproof: ['holistonomy/game-proof', ...ICON],
    imonthly: ['holistonomy/game-monthly', ...ICON],
    y_start: ['holistonomy/monthly-start', ...PACT],
    k_scene: ['kiosk/scene', 2160, 900, 1440],   // the Kiosk of Civic Plaza, and the two that are its place on the map
    k_bias: ['kiosk/bias', ...ICON],
    k_line: ['kiosk/line', ...ICON],
    k_election: ['kiosk/election', ...ICON],
    'k_candidate-opportunity': ['kiosk/candidate-opportunity', 1200, 1200, 640],
    'k_candidate-solidarity': ['kiosk/candidate-solidarity', 1200, 1200, 640],
    k_mapiso: ['', 1056, 1056, 0],
    k_maptop: ['', 864, 864, 0],
    closet: ['closet/scene', ...PACT],   // the student's wardrobe: what they own is placed on it by the page
    // the instruments of the music shop are drawn bigger, for their strings and keys
    ...Object.fromEntries(['bass', 'basspro', 'flute', 'concertflute'].map(n => [`s_${n}`, [`shop/${n}`, 1500, 1500, 600]])),
    clerk: ['', 870, 844, 0],   // City Hall's receptionist: drawn here, put behind her desk by city-hall/make.py
};
// the posters of the poster room (p_...) and of the Wellbeing Room (w_...): also a small one, "-s", this wide
const poster = name => ({ p: ['posters', 300], w: ['wellbeing', 480] })[(name.match(/^([pw])_/) || [])[1]];
const target = name => out[name] || (/^g_/.test(name) ? [`holistonomy/pact-${name.slice(2)}`, ...(/^g_till/.test(name) ? ICON : PACT)] : null) || (/^h_/.test(name) ? [`holistonomy/hours-${name.slice(2)}`, ...PACT] : null) || (/^v_/.test(name) ? [`holistonomy/windows-${name.slice(2)}`, ...PACT] : null) || (/^c_/.test(name) ? [`holistonomy/cost-${name.slice(2)}`, ...PACT] : null) || (/^l_/.test(name) ? [`holistonomy/later-${name.slice(2)}`, ...PACT] : null) || (/^f_/.test(name) ? [`holistonomy/freedom-${name.slice(2)}`, ...PACT] : null) || (/^m_/.test(name) ? [`holistonomy/machines-${name.slice(2)}`, ...PACT] : null) || (/^r_/.test(name) ? [`holistonomy/routes-${name.slice(2)}`, ...PACT] : null) || (/^n_/.test(name) ? [`invest/${name.slice(2)}`, ...(/^n_basket/.test(name) ? [1080, 720, 480] : /^n_i/.test(name) ? ICON : PACT)] : null) || (/^z_/.test(name) ? [`holistonomy/swan-${name.slice(2)}`, ...(/^z_(white|grey|black)$/.test(name) ? [1200, 900, 640] : PACT)] : null) || (/^b_/.test(name) ? [`holistonomy/bubble-${name.slice(2)}`, ...PACT] : null) || (/^s_/.test(name) ? [`shop/${name.slice(2)}`, 900, 900, 600] : null) || (/^t_/.test(name) ? [`language-school/${name.slice(2).replace('_', '-')}`, ...(/^t_i_/.test(name) ? ICON : TALK)] : null) || (poster(name) ? [`${poster(name)[0]}/${name.slice(2)}`, ...POSTER] : /^mf./.test(name) ? [`money-factory/${name.slice(2)}`, ...STORY] : [`finhero/${name}/scene`, ...BAND]);

const texts = readdirSync('scenes').filter(f => f.endsWith('.txt'));
if (!names.length) {
    console.log('node make.mjs name [name...] [--draft]\n\nmoney-factory.js: mf\npiggy-banks.js: pigs');
    for (const f of texts) console.log(`${f}: ${[...readFileSync(`scenes/${f}`, 'utf8').matchAll(/^\/\/\/\/ (\S+)/gm)].map(m => m[1]).join(' ')}`);
    process.exit(1);
}
for (const f of texts) execFileSync('python', ['-X', 'utf8', 'mk.py', `scenes/${f}`]);

// the three glass piggy banks at the fifteen levels of App\Services\PiggyBanks
if (names.includes('pigs')) {
    mkdirSync('drafts', { recursive: true });
    for (const lot of [0, 1, 2]) {
        spawnSync('node', ['serve.mjs', 'scenes/piggy-banks.js', `drafts/pigs-${lot}.png`, '400', '318', String(lot)], {
            stdio: 'inherit', env: { ...process.env, GPU: process.env.GPU || '--use-angle=vulkan --enable-features=Vulkan' },
        });
    }
    if (!draft) execFileSync('python', ['cut-pigs.py', 'drafts', join(here, '../../public/images/piggy-banks')], { stdio: 'inherit' });
}

for (const name of names.filter(n => n !== 'pigs')) {
    const scene = name === 'mf' ? 'scenes/money-factory.js' : `sc_${name}.js`;
    if (!existsSync(scene)) { console.log(`${name}: there is no such scene`); continue; }
    const [file, w, h, saved] = target(name);
    // the Money Factory is the biggest: fewer rounds, because Chrome's graphics stop after about two minutes
    const size = draft ? [w >> 1, h >> 1, 12] : [w, h, name === 'mf' ? 22 : poster(name) ? 64 : 40];
    mkdirSync('drafts', { recursive: true });
    const png = `drafts/${name}${draft ? '' : '.big'}.png`;
    rmSync(png, { force: true });
    // the graphics card sometimes restarts while Chrome opens: a second try is enough
    for (let i = 0; i < 2 && !existsSync(png); i++) {
        spawnSync('node', ['serve.mjs', scene, png, ...size.map(String)], {
            stdio: 'inherit',
            env: { ...process.env, T: draft ? '110' : '420', GPU: process.env.GPU || '--use-angle=vulkan --enable-features=Vulkan' },
        });
    }
    if (!existsSync(png)) { console.log(`${name}: not made`); continue; }
    if (draft || !file) continue;
    const save = (as, width) => execFileSync('python', ['save.py', png, join(here, '../../public/images', `${as}.webp`), String(width)], { stdio: 'inherit' });
    save(file, saved);
    if (poster(name)) save(`${file}-s`, poster(name)[1]);
}
