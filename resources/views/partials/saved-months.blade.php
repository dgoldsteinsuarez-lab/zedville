{{-- What a student has put aside month by month, as a share of the salary (App\Services\SaverService::history; Daniel,
     2026-12-29: "¿cómo comprobar si está ahorrando o cuánto en nivel intermedio si ya no se aplica la regla de 20/30/50?"):
     in the bank, in "How much have I saved?" and on the tutor's page. A column a month with its share on top, this month's
     darker; one that goes down is a month when more came out than went in. The amount comes up on it, and a screen reader is
     told both. The dashed line is the share the student puts aside now.
     Expects $months (one student's history) and maybe $share (in %), $in, the language (the page's own by default), and
     $caption, what the line is when it isn't the student who looks. --}}
@php
    $lang = $in ?? null; // without one, the page's: in a hybrid class, both
    $in ??= app()->getLocale();
    $share ??= null;
    $values = array_column($months, 'percent');
    $top = max(10, (float) $share, ...$values);
    $under = min(0, ...$values);
    // where a share falls between the foot of the chart and its top
    $at = fn ($percent) => round(100 * $percent / ($top - $under), 2) . '%';
    $say = fn ($percent) => ($percent < 0 ? '−' : '') . \App\Support\Money::percent(abs($percent) / 100, $in);
    $places = max(6, count($months));
    $last = end($months)['month'];
@endphp
<figure @class(['zsm', 'has-under' => $under < 0]) style="--zero: {{ $at(-$under) }}">
    <div class="zsm-plot">
        <ol>
            @foreach ($months as $i => $one)
                <li tabindex="0" @class(['is-now' => $loop->last, 'is-under' => $one['percent'] < 0, 'is-old' => $i < count($months) - 7])>
                    <span class="sr-only">{{ __('bank_ui.saver_month', ['month' => $one['month']->copy()->locale($in)->isoFormat('MMMM YYYY'), 'amount' => \App\Support\Money::short($one['amount'], 'Ƶ', $in), 'percent' => $say($one['percent'])], $lang) }}</span>
                    <span class="zsm-at" aria-hidden="true"><i style="--v: {{ $at(abs($one['percent'])) }}"><b>{{ $say(round($one['percent'])) }}</b></i><em>{{ \App\Support\Money::short($one['amount'], 'Ƶ', $in) }}</em></span>
                    <small aria-hidden="true">{{ rtrim($one['month']->copy()->locale($in)->isoFormat('MMM'), '.') }}</small>
                </li>
            @endforeach
            {{-- the months to come --}}
            @for ($i = 1; $i <= $places - count($months); $i++)
                <li class="is-next" aria-hidden="true"><span class="zsm-at"></span><small>{{ rtrim($last->copy()->addMonthsNoOverflow($i)->locale($in)->isoFormat('MMM'), '.') }}</small></li>
            @endfor
        </ol>
        @if ($share)<span class="zsm-line" aria-hidden="true"><i style="bottom: calc(var(--zero) + {{ $at($share) }})"></i></span>@endif
    </div>
    @if ($share)<figcaption><i aria-hidden="true"></i><span>{{ $caption ?? __('bank_ui.saver_line', ['percent' => $say($share)], $lang) }}</span></figcaption>@endif
</figure>
@once
<style>
    .zsm { --top: 24px; --foot: 27px; margin: 0; } .zsm.has-under { --foot: 47px; } .zsm .sr-only { position: absolute; width: 1px; height: 1px; overflow: hidden; clip-path: inset(50%); }
    .zsm-plot { position: relative; height: var(--tall, 190px); }
    .zsm ol { display: flex; gap: 6px; height: 100%; margin: 0; padding: 0; list-style: none; }
    .zsm li { position: relative; flex: 1 1 0; min-width: 0; margin: 0; border-radius: 10px; }
    .zsm li:hover:not(.is-next), .zsm li:focus { background: #F1F6F4; outline: none; } .zsm li:focus-visible { outline: 3px solid #0F2A22; outline-offset: 1px; }
    .zsm-at { position: absolute; inset: var(--top) 0 var(--foot); } .zsm-at::after { content: ""; position: absolute; inset: auto -3px var(--zero); border-top: 2px solid #C3D3CD; }
    .zsm-at > i { position: absolute; z-index: 1; left: 50%; bottom: var(--zero); width: min(76%, 52px); height: var(--v); transform: translateX(-50%); border-radius: 7px 7px 0 0; background: #7FCBB5; }
    .zsm .is-now .zsm-at > i { background: #00A47D; } .zsm .is-under .zsm-at > i { bottom: auto; top: calc(100% - var(--zero)); border-radius: 0 0 7px 7px; background: #C2571A; }
    .zsm-at b { position: absolute; z-index: 2; left: 50%; bottom: calc(100% + 4px); transform: translateX(-50%); padding: 0 2px; font: 800 14px/1 "Manrope", "Open Sans", sans-serif; color: #0F2A22; white-space: nowrap; text-shadow: 0 0 3px #fff, 0 0 3px #fff, 0 0 3px #fff; } .zsm .is-under .zsm-at b { bottom: auto; top: calc(100% + 4px); }
    .zsm-at em { position: absolute; z-index: 3; left: 50%; bottom: calc(100% - 2px); transform: translateX(-50%); padding: 5px 10px; border-radius: 9px; background: #0F2A22; color: #fff; font: 700 13px/1.2 "Open Sans", sans-serif; white-space: nowrap; opacity: 0; pointer-events: none; transition: opacity .15s; }
    .zsm li:hover em, .zsm li:focus em { opacity: 1; } .zsm li:first-child em { left: 0; transform: none; } .zsm li:last-child em { left: auto; right: 0; transform: none; }
    .zsm small { position: absolute; inset: auto 0 0; font: 600 13px/20px "Open Sans", sans-serif; color: #44564F; text-align: center; } .zsm .is-now small { font-weight: 800; color: #0F2A22; } .zsm .is-next small { color: #5E7069; }
    .zsm-line { position: absolute; inset: var(--top) 0 var(--foot); pointer-events: none; } .zsm-line > i { position: absolute; left: 0; right: 0; border-top: 2px dashed #44564F; }
    .zsm figcaption { display: flex; align-items: center; gap: 9px; margin-top: 10px; font: 600 14px/1.35 "Open Sans", sans-serif; color: #33443E; } .zsm figcaption > i { flex: none; width: 26px; border-top: 2px dashed #44564F; }
    @media (max-width: 620px) { .zsm li.is-old { display: none; } .zsm ol { gap: 3px; } .zsm-at b { font-size: 13px; } }
</style>
@endonce
