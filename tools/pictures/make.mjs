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
const BAND = [2160, 720, 1440], STORY = [1920, 1080, 1280], ICON = [900, 900, 320];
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
};
const target = name => out[name] || (/^mf./.test(name) ? [`money-factory/${name.slice(2)}`, ...STORY] : [`finhero/${name}/scene`, ...BAND]);

const texts = readdirSync('scenes').filter(f => f.endsWith('.txt'));
if (!names.length) {
    console.log('node make.mjs name [name...] [--draft]\n\nmoney-factory.js: mf');
    for (const f of texts) console.log(`${f}: ${[...readFileSync(`scenes/${f}`, 'utf8').matchAll(/^\/\/\/\/ (\S+)/gm)].map(m => m[1]).join(' ')}`);
    process.exit(1);
}
for (const f of texts) execFileSync('python', ['-X', 'utf8', 'mk.py', `scenes/${f}`]);

for (const name of names) {
    const scene = name === 'mf' ? 'scenes/money-factory.js' : `sc_${name}.js`;
    if (!existsSync(scene)) { console.log(`${name}: there is no such scene`); continue; }
    const [file, w, h, saved] = target(name);
    // the Money Factory is the biggest: fewer rounds, because Chrome's graphics stop after about two minutes
    const size = draft ? [w >> 1, h >> 1, 12] : [w, h, name === 'mf' ? 22 : 40];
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
    if (!draft && file) execFileSync('python', ['save.py', png, join(here, '../../public/images', `${file}.webp`), String(saved)], { stdio: 'inherit' });
}
