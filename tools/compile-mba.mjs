// The drag-and-drop budget activity is written in public/asset/front/js/mba.js (React with JSX). Browsers can't run JSX,
// so the page loads mba.build.js, made from it with this script. Run it after every change of mba.js:
//
//   npm install --no-save @babel/standalone@7.26.10     (once)
//   node tools/compile-mba.mjs [path to babel.min.js]
//
// (Until December 2026 the students' browsers downloaded the 3 MB compiler from another company's server each time.)
import { createHash } from 'node:crypto';
import { readFileSync, writeFileSync } from 'node:fs';
import { createRequire } from 'node:module';

const require = createRequire(import.meta.url);
const Babel = require(process.argv[2] ?? '@babel/standalone');
const folder = new URL('../public/asset/front/js/', import.meta.url);
const source = readFileSync(new URL('mba.js', folder), 'utf8').replace(/\r\n/g, '\n');
const { code } = Babel.transform(source, { presets: ['react', 'env'], compact: true, comments: false, filename: 'mba.js' });
const hash = createHash('sha1').update(source).digest('hex');

writeFileSync(new URL('mba.build.js', folder), `/* Made from mba.js by tools/compile-mba.mjs: change mba.js, not this file. ${hash} */\n${code}\n`);
console.log('mba.build.js', code.length, 'characters');
