// Plays «The pact» many times with each way of playing, to see that changing a number keeps the game fair.
//   node tools/pact/simulate.mjs [games]        prints a table; with --json, what tests/Feature/PactTest.php reads
// The rules come from App\Support\Pact through PHP, as in the page.
import { execFileSync } from 'node:child_process';
import { readFileSync } from 'node:fs';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';
import vm from 'node:vm';

const root = join(dirname(fileURLToPath(import.meta.url)), '../..');
vm.runInThisContext(readFileSync(join(root, 'public/asset/front/js/pact.js'), 'utf8'));
const php = process.env.PHP || 'php';
const rules = JSON.parse(execFileSync(php, ['-r', `require '${join(root, 'app/Support/Pact.php').replaceAll('\\', '/')}'; echo json_encode(App\\Support\\Pact::RULES);`], { encoding: 'utf8' }));
const games = +process.argv.slice(2).find((a) => /^\d+$/.test(a)) || 50000;

// always the same games: a small generator of numbers with a seed
const seeded = (a) => () => { a |= 0; a = a + 0x6D2B79F5 | 0; let t = Math.imul(a ^ a >>> 15, 1 | a); t = t + Math.imul(t ^ t >>> 7, 61 | t) ^ t; return ((t ^ t >>> 14) >>> 0) / 4294967296; };

// each one plays a month and answers for the next: () => ({ you, after(game, month) })
const WAYS = {
    keep: () => ({ next: () => 'keep', after: (game) => PactGame.talk(game, 'pass') }),
    cheat: () => ({ next: () => 'cheat', after: (game) => PactGame.talk(game, 'pass') }),
    // asks the mother after a weak month, answers a betrayal with vouchers and says so
    answer: () => { let back = false; return {
        next: () => (back ? 'cheat' : 'keep'),
        after: (game, month) => { const mine = month.you === 'cheat'; back = !mine && month.look === 'weak' && PactGame.ask(game, 'mother'); if (!game.end) PactGame.talk(game, mine ? 'confess' : 'pass'); },
    }; },
};

const table = {};
for (const [name, way] of Object.entries(WAYS)) {
    const random = seeded(20261229), ends = { alliance: 0, win: 0, lose: 0, ruin: 0, cold: 0 }; let money = 0, months = 0;
    for (let i = 0; i < games; i++) {
        const game = PactGame.start(rules, random), one = way();
        while (!game.end) { const month = PactGame.decide(game, one.next()); if (!game.end) one.after(game, month); }
        ends[game.end]++; money += Math.max(0, game.you); months += game.months.length;
    }
    table[name] = { ...Object.fromEntries(Object.entries(ends).map(([k, n]) => [k, +(n / games * 100).toFixed(1)])), zeds: +(money / games).toFixed(1), months: +(months / games).toFixed(1) };
}
// what has to be true of any game, playing 20,000 of them by lot
const random = seeded(7), lot = (some) => some[Math.floor(random() * some.length)], facts = { fines: 0, spyWrong: 0, mother: [0, 0], months: [99, 0], ended: 0 };
const after = Object.fromEntries(PactGame.MINDS.map((mind) => [mind, { kept: [0, 0], cheated: [0, 0], confessed: [0, 0] }])); // [times Otto cheats the month after, times]
for (let i = 0; i < 20000; i++) {
    const game = PactGame.start(rules, random);
    while (!game.end) {
        const month = PactGame.decide(game, lot(['keep', 'keep', 'cheat']));
        if (game.months.length > 1) { const last = game.months.at(-2), is = after[game.mind][last.you === 'keep' ? 'kept' : last.talk === 'confess' ? 'confessed' : 'cheated']; is[0] += month.other === 'cheat'; is[1]++; }
        if (game.end) break;
        if (month.look === 'weak' && random() < .6) {
            const who = lot(['mother', 'spy']), said = PactGame.ask(game, who), right = said === (month.other === 'cheat');
            if (who === 'spy') facts.spyWrong += !right; else { facts.mother[0] += right; facts.mother[1]++; }
        }
        if (!game.end) PactGame.talk(game, lot(['accuse', 'pass', ...(month.you === 'cheat' ? ['confess'] : [])]));
    }
    facts.fines = Math.max(facts.fines, game.months.filter((one) => one.fine).length);
    facts.months = [Math.min(facts.months[0], game.months.length), Math.max(facts.months[1], game.months.length)];
    facts.ended += (game.you <= 0 || game.other <= 0) !== ['win', 'lose', 'ruin'].includes(game.end);
}
facts.mother = +(facts.mother[0] / facts.mother[1]).toFixed(2);
facts.after = Object.fromEntries(Object.entries(after).map(([mind, all]) => [mind, Object.fromEntries(Object.entries(all).map(([what, [n, of]]) => [what, +(n / Math.max(1, of)).toFixed(2)]))]));

if (process.argv.includes('--json')) console.log(JSON.stringify({ ways: table, facts }));
else { console.table(table); console.log(JSON.stringify(facts, null, 1)); }
