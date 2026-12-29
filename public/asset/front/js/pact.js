/**
 * «The pact»: how the game works, without a word or a picture of it (they are in lang/<locale>/game_pact.php and
 * App\Support\Pact, that also has the numbers, `rules`). A game is one object; the page calls start(), decide(),
 * ask() and talk(), and shows only what the player may know: the numbers and who the other one is stay here until
 * the last screen. tools/pact/simulate.mjs plays it 50,000 times with each way of playing.
 */
(function (root) {
    const cheated = (month) => month.you === 'cheat';
    const before = (game) => game.months[game.months.length - 1];

    /** Even if nobody has failed them, the fair one and the one who holds grudges give in some months; more often after being accused without a reason. */
    const tempted = (game) => {
        const last = before(game);

        return !!last && game.random() < (last.talk === 'accuse' && last.other === 'keep' ? game.rules.tempted_accused : game.rules.tempted);
    };

    /** How each character decides, from the months before and never from the player's decision of this one: true = keeps the pact. */
    const MINDS = {
        fair: (game) => !(before(game) && cheated(before(game)) && before(game).talk !== 'confess') && !tempted(game),
        grudge: (game) => {
            const failed = game.months.filter(cheated);

            return failed.length < 2 && failed.every((month) => month.talk === 'confess') && !tempted(game);
        },
        trickster: () => false,
        trusting: (game) => game.months.filter(cheated).length < 2,
        fickle: (game) => game.random() < 0.5,
    };

    const between = (random, [from, to]) => from + Math.floor(random() * (to - from + 1));

    /** A new game against one of the five, by lot, that ends in a month nobody knows. */
    function start(rules, random = Math.random, mind = null) {
        const minds = Object.keys(MINDS);

        return {
            rules, random, mind: mind || minds[Math.floor(random() * minds.length)], last: between(random, rules.months),
            you: rules.you, other: between(random, rules.other), months: [], fined: false, end: null,
        };
    }

    /** A month: the player keeps the pact or hands out vouchers ('keep' | 'cheat'). Returns what happened in it. */
    function decide(game, you, guess = null) {
        const { rules, random } = game, other = MINDS[game.mind](game) ? 'keep' : 'cheat';
        const [mine, theirs] = rules.pays[`${you}_${other}`], bad = random() < rules.bad_luck, less = bad ? rules.bad_luck_costs : 0;
        const fine = you === 'keep' && other === 'keep' && !game.fined && random() < rules.inspector ? rules.fine : 0;
        const result = mine - less;
        const month = {
            n: game.months.length + 1, you, other, bad, result, guess, fine, clue: null, heard: null, talk: null, admits: null,
            look: result >= rules.full ? 'full' : result > 0 ? 'normal' : 'weak', // the fine is told apart: it doesn't empty the café
        };
        game.you += result - fine;
        game.other += theirs - less - fine;
        game.fined = game.fined || fine > 0;
        game.months.push(month);
        finish(game, month.n >= game.last);

        return month;
    }

    /** A clue about a weak month: the mother is free and sometimes wrong, the spy costs a coin and is always right. Returns whether they say that the other one cheated. */
    function ask(game, who) {
        const month = before(game), truth = month.other === 'cheat';
        month.clue = who;
        month.heard = who === 'spy' || game.random() < game.rules.mother ? truth : !truth;
        if (who === 'spy') {
            game.you -= game.rules.spy;
            finish(game, false);
        }

        return month.heard;
    }

    /** What the player says to the other one: 'accuse' | 'pass' | 'confess'. Whoever kept the pact always denies it, and so do two of those who didn't. */
    function talk(game, what) {
        const month = before(game);
        month.talk = what;
        month.admits = what === 'accuse' ? month.other === 'cheat' && !['trickster', 'fickle'].includes(game.mind) : null;

        return month.admits;
    }

    /** Whether it has ended, and how: with a till empty at once; otherwise in its last month. */
    function finish(game, time) {
        if (game.you <= 0 || game.other <= 0) {
            game.end = game.you > 0 ? 'win' : game.other > 0 ? 'lose' : 'ruin';
        } else if (time) {
            const two = game.months.slice(-2);
            game.end = two.length === 2 && two.every((month) => month.you === 'keep' && month.other === 'keep') ? 'alliance' : 'cold';
        }
    }

    /** How the till looks: full, tight or nearly empty. */
    const till = (game) => (game.you > game.rules.till[1] ? 'full' : game.you >= game.rules.till[0] ? 'tight' : 'low');

    /** What the player would have now if both had kept the pact every month, with the same bad months. */
    const together = (game) => game.rules.you + game.months.reduce((sum, month) => sum + game.rules.pays.keep_keep[0] - (month.bad ? game.rules.bad_luck_costs : 0), 0);

    root.PactGame = { MINDS: Object.keys(MINDS), start, decide, ask, talk, till, together };
})(typeof window === 'undefined' ? globalThis : window);
