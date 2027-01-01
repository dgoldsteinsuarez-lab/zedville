{{-- A FinHero chart-and-questions Task (App\Services\Finhero\QuizTasks: compound interest and the
     price rise, Daniel, 2026-11-08): the situation, its chart (finhero/quiz/<key>) and the student's own
     questions to choose an answer for. "Check" sends the answers to the server, which says which are right and, for those,
     why (not to hybrid classes); all right, the Task is done. Needs $activityKey (task_6...).
     A question with 'chart' => 'shift' (Task 14) draws supply and demand: the option picked moves its line
     and the chart shows where the prices go. finhero/quiz/<key>-after, if there is one, comes once the answers
     are right (Task 15: choosing the health insurance plan, check({ plan }) - 'choose' keeps the finish away).
     2026-11-15 (Daniel: "añadir a las actividades viejas y nuevas el nivel correspondiente de PISA ... con ayuda
     al final, con las imágenes correspondientes"): the task's PISA levels under its title, a question's own level
     and picture ('pisa', 'image': the PISA tasks, Finhero\Pisa\*), the task's picture (public/images/finhero/<key>/
     scene.*, App\Support\FinheroPicture) and the help at the end, opened when an answer isn't right - not in
     hybrid classes, which inform and don't explain.
     2026-12-24 (Daniel: "las imágenes son tan grandes que uno pierde el contexto, por ejemplo, la pregunta
     arriba te hace olvidar las opciones de multiple choice"): one question at a time, its picture beside the
     answers, the scene small beside the introduction, and the task's chart beside the questions. --}}
@php
    $quizTask = \App\Services\Finhero\QuizTasks::ALL[$activityKey];
    $quizKey = $quizTask['key'];
    // the topic's texts: compound.php, inflation.php... or the task's own file (pisa_prices.php)
    $quizText = $quizTask['text'] ?? $quizTask['lang'] . '.' . $quizKey;
    $stage = \App\Services\Finhero\QuizTasks::stage($activityKey, (int) auth()->id());
    $questions = \App\Services\Finhero\QuizTasks::forPage(\App\Services\Finhero\QuizTasks::questions($activityKey, (int) auth()->id()));
    $scene = $stage['scene'] ?? \App\Support\FinheroPicture::url($quizKey, 'scene');
    $help = \App\Support\Hybrid::on() ? [] : ($stage['help'] ?? []);
@endphp
<div class="zq">
    <header class="zq-top">
        <div>
            <h1 class="zq-title"><span aria-hidden="true">{{ $quizTask['icon'] }}</span> {{ __($quizText . '.title') }}</h1>
            <p class="zq-level">@include('finhero._pisa-level')</p>
            <p class="zq-intro">{{ __($quizText . '.' . ($stage['intro_key'] ?? 'intro'), $stage['intro'] ?? []) }}</p>
        </div>
        @if ($scene)
            <img class="zq-scene" src="{{ $scene }}" alt="">
        @endif
    </header>

    <div @class(['zq-work', 'has-chart' => view()->exists('finhero.quiz.' . $quizKey)])>
    @if (view()->exists('finhero.quiz.' . $quizKey))
        <div class="zq-chart">@include('finhero.quiz.' . $quizKey)</div>
    @endif

    <section class="zq-card zq-ask" aria-labelledby="zq-questions" x-data="zqQuiz(@js(['url' => route('finhero.quiz.answers', str_replace('_', '-', $activityKey)), 'questions' => $questions, 'error' => __('quiz.error'), 'chart' => $stage['chart'] ?? null, 'pisa' => \App\Support\Hybrid::forScript('quiz.pisa')]))">
        <div class="zq-bar-top">
            <h2 id="zq-questions">{{ __('quiz.questions') }} <span class="zq-qpisa" x-show="cfg.questions[at].pisa" x-text="zvSay(cfg.pisa, { level: cfg.questions[at].pisa })"></span></h2>
            {{-- one number for each question: answered, right or not right yet --}}
            <div class="zq-steps" x-show="cfg.questions.length > 1">
                <template x-for="(q, qi) in cfg.questions" :key="qi">
                    <button type="button" @click="go(qi)" x-text="qi + 1" :aria-current="at === qi ? 'step' : null"
                            :class="{ 'is-at': at === qi, 'is-done': answers[qi] !== null, 'is-right': result && result.right[qi], 'is-wrong': result && !result.right[qi] }"></button>
                </template>
            </div>
        </div>
        <template x-for="(q, qi) in cfg.questions" :key="qi">
            <fieldset class="zq-q" x-show="at === qi" :class="{ 'is-right': result && result.right[qi], 'is-wrong': result && !result.right[qi], 'has-pic': q.image || q.chart === 'shift' }">
                <legend><span x-text="(qi + 1) + '. ' + q.text"></span></legend>
                <template x-if="q.image">
                    <img class="zq-img" :src="q.image" :alt="q.alt">
                </template>
                <template x-if="q.chart === 'shift'">
                    {{-- supply (blue) and demand (orange); the one the option moves leaves its old place dashed --}}
                    <svg class="zq-shift" viewBox="0 0 320 226" role="img" :aria-label="cfg.chart.title + @js(colon() . ' ') + meet(qi).p">
                        <defs><clipPath :id="'zqc' + qi"><rect x="41" y="14" width="272" height="183"></rect></clipPath></defs>
                        <line x1="40" y1="198" x2="312" y2="198" class="zq-axis"></line>
                        <line x1="40" y1="14" x2="40" y2="198" class="zq-axis"></line>
                        <text x="312" y="218" text-anchor="end" class="zq-ax" x-text="cfg.chart.amount"></text>
                        <text x="46" y="12" class="zq-ax" x-text="cfg.chart.price"></text>
                        <g :clip-path="'url(#zqc' + qi + ')'">
                            <line x1="70" y1="40" x2="270" y2="180" class="zq-ghost" x-show="moved(qi)[1] !== 0"></line>
                            <line x1="70" y1="180" x2="270" y2="40" class="zq-ghost" x-show="moved(qi)[0] !== 0"></line>
                            <line :x1="70 + moved(qi)[1]" y1="40" :x2="270 + moved(qi)[1]" y2="180" class="zq-demand"></line>
                            <line :x1="70 + moved(qi)[0]" y1="180" :x2="270 + moved(qi)[0]" y2="40" class="zq-supply"></line>
                            <line x1="40" :y1="meet(qi).y" :x2="meet(qi).x" :y2="meet(qi).y" class="zq-guide"></line>
                            <line :x1="meet(qi).x" :y1="meet(qi).y" :x2="meet(qi).x" y2="198" class="zq-guide"></line>
                            <circle :cx="meet(qi).x" :cy="meet(qi).y" r="6" class="zq-meet"></circle>
                        </g>
                        {{-- the price level where they cross; before, 100 stays faint to compare --}}
                        <text x="34" y="115" text-anchor="end" class="zq-p0" x-show="meet(qi).p !== 100">100</text>
                        <text x="34" :y="meet(qi).y + 5" text-anchor="end" class="zq-p" x-text="meet(qi).p"></text>
                        {{-- supply named at its top end, demand at its top end too: clear of the lines --}}
                        <text :x="262 + moved(qi)[0]" y="34" text-anchor="end" class="zq-lbl zq-lbl-s" x-text="cfg.chart.supply"></text>
                        <text :x="Math.max(46, 76 + moved(qi)[1])" y="34" class="zq-lbl zq-lbl-d" x-text="cfg.chart.demand"></text>
                    </svg>
                </template>
                <div class="zq-opts">
                    <template x-for="(option, oi) in q.options" :key="oi">
                        <label class="zq-opt"><input type="radio" :name="'zq' + qi" :value="oi" x-model.number="answers[qi]"> <span x-text="option"></span></label>
                    </template>
                    <p class="zq-why" x-show="result && result.why[qi]" x-text="result ? result.why[qi] : ''"></p>
                </div>
            </fieldset>
        </template>
        <p class="zq-msg" x-show="message" x-text="message" :class="result && result.done && !result.error ? 'is-done' : ''"></p>
        {{-- what a task adds once the answers are right (Task 15: choosing the plan, with check({ plan })) --}}
        @includeIf('finhero.quiz.' . $quizKey . '-after')
        <div class="zq-go">
            <button type="button" class="zq-back" @click="go(at - 1)" x-show="at > 0">← {{ __('quiz.back') }}</button>
            <button type="button" class="themeBtn" @click="go(at + 1)" x-show="at < cfg.questions.length - 1">{{ __('quiz.next') }} →</button>
            <button type="button" class="themeBtn" @click="check()" x-bind:disabled="busy" x-show="!(result && result.done) && (at === cfg.questions.length - 1 || result)">{{ __('quiz.check') }}</button>
        </div>
        <div x-show="result && result.done && !result.choose" x-cloak>@include('partials.finish')</div>
        @if ($help)
            <details class="zq-help" x-ref="help">
                <summary>{{ __('quiz.help') }}</summary>
                <ol>
                    @foreach ($help as $line)
                        <li>{{ $line }}</li>
                    @endforeach
                </ol>
            </details>
        @endif
    </section>
    </div>
</div>

<style>
    .zq { max-width: 1060px; margin: 0 auto; padding: 0 4px 24px; color: #0F2A22; }
    .zq-top { display: flex; align-items: center; gap: 28px; margin-bottom: 14px; } .zq-top > div { flex: 1; min-width: 0; }
    .zq-title { font: 800 26px/1.25 "Manrope", sans-serif; margin: 0 0 12px; }
    .zq-intro { margin: 0; font-size: 16px; line-height: 1.5; max-width: 72ch; }
    /* the task's chart beside the questions, so both are in view */
    .zq-work.has-chart { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 16px; align-items: start; }
    .zq-bar-top { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px 16px; margin-bottom: 12px; } .zq-card .zq-bar-top h2 { margin: 0; }
    .zq-steps { display: flex; flex-wrap: wrap; gap: 6px; } .zq-steps button { width: 32px; height: 32px; border: 2px solid #D2DDDB; border-radius: 99px; background: #fff; color: #33443E; font: 800 14px/1 "Manrope", sans-serif; cursor: pointer; }
    .zq-steps button.is-done { border-color: #00A47D; background: #E7F6F1; color: #0B5E47; } .zq-steps button.is-right { border-color: #00A47D; background: #00A47D; color: #fff; } .zq-steps button.is-wrong { border-color: #C8463F; background: #FDECEB; color: #8E1F25; } .zq-steps button.is-at { box-shadow: 0 0 0 3px rgba(0, 164, 125, .28); }
    .zq-go { display: flex; align-items: center; flex-wrap: wrap; gap: 12px; } .zq-back { border: 0; background: none; padding: 10px 6px; font: 700 15px/1.2 "Manrope", sans-serif; color: #016950; cursor: pointer; } .zq-back:hover { text-decoration: underline; }
    .zq-card { background: #fff; border: 1px solid #D2DDDB; border-radius: 16px; padding: 14px 20px; margin-bottom: 16px; font-size: 16px; line-height: 1.5; }
    .zq-card h2 { font: 800 18px/1.3 "Manrope", sans-serif; margin: 0 0 12px; }
    .zq-bars { display: flex; flex-direction: column; gap: 10px; }
    .zq-bar-row { display: grid; grid-template-columns: minmax(110px, auto) minmax(0, 1fr) auto; align-items: center; gap: 10px; font-size: 14px; }
    .zq-bar { display: flex; height: 18px; border-radius: 6px; background: #EEF3F1; overflow: hidden; }
    .zq-bar span { display: block; height: 100%; }
    .zq-legend { margin: 12px 0 0; font-size: 14px; color: #5E7069; }
    /* a table never widens the page: if it doesn't fit, it scrolls inside its card */
    .zq-table-wrap { overflow-x: auto; width: 0; min-width: 100%; }
    .zq-table { width: 100%; border-collapse: collapse; font-size: 14px; }
    .zq-table th, .zq-table td { padding: 7px 8px; border-bottom: 1px solid #D2DDDB; text-align: left; }
    .zq-table thead th { color: #5E7069; font-weight: 700; }
    .zq-table tfoot th, .zq-table tfoot td { font-weight: 800; border-bottom: 0; }
    .zq-table .zq-num { text-align: right; white-space: nowrap; font-variant-numeric: tabular-nums; }
    .zq-q { border: 0; padding: 0; margin: 0 0 14px; min-width: 0; }
    .zq-q.has-pic { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.1fr); gap: 0 22px; align-items: center; } .zq-q.has-pic[style*="display: none"] { display: none; }
    .zq-q legend { font-weight: 700; font-size: 17px; line-height: 1.4; margin-bottom: 10px; }
    .zq-opt { display: flex; gap: 10px; align-items: center; padding: 9px 12px; border: 2px solid #D2DDDB; border-radius: 12px; margin-bottom: 8px; cursor: pointer; font-size: 15px; }
    .zq-opt:has(input:checked) { border-color: #00A47D; background: #F0FBF7; }
    .zq-opt input { accent-color: #00A47D; width: 18px; height: 18px; }
    .zq-q.is-right legend::after { content: " ✓"; color: #0B7A55; }
    .zq-q.is-wrong legend::after { content: " ✗"; color: #8E1F25; }
    .zq-why { margin: 4px 0 0; font-size: 14px; color: #0B7A55; }
    .zq-msg { font-weight: 700; color: #8E1F25; }
    .zq-msg.is-done { color: #0B7A55; }
    /* the PISA levels, the pictures and the help (2026-11-15) */
    .zq-level { margin: -8px 0 14px; }
    .zq-qpisa { display: inline-block; margin-left: 6px; vertical-align: 2px; padding: 2px 9px; border-radius: 999px; background: #E7F6F1; color: #0B5E47; font-size: 13px; font-weight: 700; }
    .zq-scene { display: block; flex: none; width: 280px; height: 117px; object-fit: cover; border-radius: 16px; }
    .zq-img { display: block; width: 100%; max-width: 420px; max-height: clamp(180px, 33svh, 310px); object-fit: contain; height: auto; margin: 0 0 10px; border-radius: 12px; }
    .zq-help { margin-top: 16px; padding: 12px 16px; border: 1px solid #D2DDDB; border-radius: 12px; background: #F7FAF9; }
    .zq-help summary { font-weight: 700; cursor: pointer; }
    .zq-help ol { margin: 10px 0 0; padding-left: 22px; list-style: decimal; }
    .zq-help li { margin-bottom: 6px; }
    /* Task 14's supply and demand */
    .zq-shift { display: block; width: 100%; max-width: min(380px, 46svh); height: auto; margin: 0 0 10px; }
    .zq-axis { stroke: #4F625B; stroke-width: 1.5; }
    .zq-ax { font-size: 13px; fill: #4F625B; }
    .zq-supply { stroke: #1F6FAE; stroke-width: 3; stroke-linecap: round; }
    .zq-demand { stroke: #C8541E; stroke-width: 3; stroke-linecap: round; }
    .zq-ghost { stroke: #9AA9A4; stroke-width: 2; stroke-dasharray: 5 5; }
    .zq-guide { stroke: #4F625B; stroke-width: 1; stroke-dasharray: 3 4; }
    .zq-meet { fill: #0F2A22; stroke: #fff; stroke-width: 2; }
    .zq-p { font-size: 15px; font-weight: 800; fill: #0F2A22; }
    .zq-p0 { font-size: 13px; fill: #9AA9A4; }
    .zq-lbl { font-size: 14px; font-weight: 700; }
    .zq-lbl-s { fill: #1F6FAE; }
    .zq-lbl-d { fill: #C8541E; }
    @media (max-width: 900px) { .zq-work.has-chart { grid-template-columns: minmax(0, 1fr); gap: 0; } }
    @media (max-width: 700px) {
        .zq-top { flex-direction: column-reverse; align-items: stretch; gap: 12px; } .zq-scene { width: 100%; height: 88px; }
        .zq-q.has-pic { grid-template-columns: minmax(0, 1fr); } .zq-img { max-height: 210px; } .zq-shift { max-width: 280px; }
    }
    @media (max-width: 560px) {
        .zq-card { padding: 14px 12px; }
        .zq-table { font-size: 13px; }
        .zq-table th, .zq-table td { padding: 6px 4px; }
    }
</style>

<script>
    function zqQuiz(cfg) {
        return {
            cfg, at: 0, answers: cfg.questions.map(() => null), result: null, message: '', busy: false,
            // Task 14: how far the option picked moves [supply, demand] - the options are always
            // supply left, supply right, demand left, demand right
            moved(qi) {
                const pick = this.answers[qi];
                return pick === null || pick === undefined ? [0, 0] : [[-40, 0], [40, 0], [0, -40], [0, 40]][pick];
            },
            // where the two lines cross, and the price level there (100 before anything moves)
            meet(qi) {
                const [s, d] = this.moved(qi);
                const y = 110 + 0.35 * (s - d);
                return { x: 170 + (s + d) / 2, y, p: Math.round(100 + (110 - y) * 5 / 14) };
            },
            // the whole question in view, without moving the page when it already is
            go(qi) {
                this.at = qi;
                this.$nextTick(() => this.$root.scrollIntoView({ block: 'nearest', behavior: 'smooth' }));
            },
            async check(extra = {}) {
                this.busy = true;
                try {
                    const response = await fetch(cfg.url, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': @json(csrf_token()) },
                        body: JSON.stringify({ answers: this.answers, ...extra }),
                    });
                    if (!response.ok) throw new Error(response.status);
                    this.result = await response.json();
                    this.message = this.result.message;
                    // on to the first answer that isn't right yet, and the help opens at the end
                    const wrong = (this.result.right || []).findIndex((ok) => !ok);
                    if (!this.result.done && wrong >= 0) this.go(wrong);
                    if (!this.result.done && this.$refs.help) this.$refs.help.open = true;
                } catch (e) {
                    this.message = cfg.error;
                }
                this.busy = false;
            },
        };
    }
</script>
