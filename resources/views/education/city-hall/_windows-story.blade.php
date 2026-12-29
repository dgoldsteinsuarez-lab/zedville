{{-- What a student reads before voting on «Broken windows» (Daniel, 2026-12-29: «quiero que primero se explique brevemente el
     experimento, el alcalde y luego el voto»): the experiment of 1969, the idea and what New York did with it, Zedville's
     bill, and what each result does to their money. One thing at a time; the ballot paper comes after the last one and the
     story can be read again. Without JavaScript everything is in sight, the ballot paper too. $referendum: the open one. --}}
@php
    use App\Services\BrokenWindows;
    $picture = fn (string $name) => \App\Support\PlacePicture::url('holistonomy', "windows-$name");
    $number = fn ($n, $l = null) => \App\Support\Money::number($n, 0, $l);
    $money = fn ($l) => ['total' => \App\Support\Money::short(BrokenWindows::bill(), 'Ƶ', $l), 'residents' => $number(BrokenWindows::RESIDENTS, $l), 'fee' => \App\Support\Money::short(BrokenWindows::FEE, 'Ƶ', $l)];
@endphp
<section class="rw" id="rw" aria-label="{{ $referendum->title() }}">
    <ol class="rw-steps">@foreach (__('windows.steps') as $i => $step)<li @class(['is-now' => !$i])><i aria-hidden="true">{{ $i + 1 }}</i><span>{{ __("windows.steps.$i") }}</span></li>@endforeach</ol>

    <div class="rw-part is-on">
        <h2 class="rf-q" tabindex="-1">{{ __('windows.cars.title') }}</h2>
        <div class="rw-try"><div class="rw-cars">@foreach (['bronx', 'palo'] as $car)<figure><img src="{{ $picture($car) }}" alt="{{ __("windows.alt.$car") }}" width="1280" height="720"><figcaption><b>{{ __("windows.cars.$car") }}</b> {{ __("windows.cars.{$car}_say") }}</figcaption></figure>@endforeach</div>
        <div class="rw-asks"><p class="rw-ask" id="rw-ask">{{ __('windows.cars.ask') }}</p>
        <div class="rw-opts" role="group" aria-labelledby="rw-ask">@foreach (['fix', 'join', 'none'] as $option)<button type="button" class="rf-opt" data-right="{{ (int) ($option === 'join') }}"><i aria-hidden="true"></i><span>{{ __("windows.cars.a.$option") }}</span></button>@endforeach</div></div>
        <p class="rw-say" role="status"><span hidden>{{ __('windows.cars.say') }}</span></p></div>
    </div>

    <div class="rw-part rw-two">
        <figure><img src="{{ $picture('metro') }}" alt="{{ __('windows.alt.metro') }}" width="1280" height="720"></figure>
        <div><h2 class="rf-q" tabindex="-1">{{ __('windows.idea.title') }}</h2>
            <p>{{ __('windows.idea.say') }}</p><p>{{ __('windows.idea.metro') }}</p><p class="rw-doubt">{{ __('windows.idea.doubt') }}</p></div>
    </div>

    <div class="rw-part rw-two">
        <figure><img src="{{ $picture('broken') }}" alt="{{ __('windows.alt.broken') }}" width="1280" height="720"></figure>
        <div><h2 class="rf-q" tabindex="-1">{{ __('windows.bill.title') }}</h2><p>{{ __('windows.bill.say') }}</p>
            <dl class="rw-bill">
                @foreach (BrokenWindows::BILL as $line => [$icon, $n, $each])
                    <div><dt><x-icon3d :e="$icon" /><span>{{ __("windows.bill.$line", ['n' => $n]) }}@if ($n > 1) <small>{{ \App\Support\Hybrid::text('windows.bill.each', fn ($l) => ['n' => $number($each, $l)]) }}</small>@endif</span></dt><dd>{{ \App\Support\Money::short($n * $each) }}</dd></div>
                @endforeach
                <div class="is-all"><dt>{{ __('windows.bill.total') }}</dt><dd>{{ \App\Support\Money::short(BrokenWindows::bill()) }}</dd></div>
            </dl>
            <p class="rw-split">{{ \App\Support\Hybrid::text('windows.bill.split', $money) }}</p></div>
    </div>

    <div class="rw-part">
        <h2 class="rf-q" tabindex="-1">{{ __('windows.choice.title') }}</h2>
        <div class="rf-two">@foreach (['yes' => '🛠️', 'no' => '🏚️'] as $side => $icon)<div @class(['rf-idea', 'rf-idea--cost' => $side === 'no'])><x-icon3d :e="$icon" /><div><h3>{{ __("windows.choice.$side") }}</h3><p>{{ \App\Support\Hybrid::text("windows.choice.{$side}_say", fn ($l) => array_intersect_key($money($l), $side === 'yes' ? ['fee' => 1] : [])) }}</p></div></div>@endforeach</div>
    </div>

    <div class="rf-steps"><button type="button" class="rf-btn rf-btn--soft" data-rw="-1" hidden>{{ __('windows.back') }}</button><button type="button" class="rf-btn" data-rw="1" disabled>{{ __('windows.next') }} <span aria-hidden="true">→</span></button></div>
</section>
<style>
    .rw { padding: 16px 26px 20px; border: 1px solid #DCE3F1; border-radius: 20px; background: #fff; box-shadow: 0 18px 44px -28px rgba(20, 33, 61, .55); scroll-margin-top: 12px; }
    html:not(.rf-js) .rw > .rf-steps, .rf-js .rw-part:not(.is-on), .rf-js .rw.is-read, .rf-js .rw:not(.is-read) ~ .rf-vote, .rf-js .rw:not(.is-read) ~ .rw-again { display: none; }
    .rw-steps { display: flex; gap: 8px; margin: 0 0 14px; padding: 0; list-style: none; } .rw-steps li { display: flex; flex: 1; align-items: center; gap: 9px; min-width: 0; padding: 5px 12px 5px 5px; border-radius: 99px; background: #F1F4FA; font: 600 14.5px/1.2 'DM Sans', sans-serif; color: #46536B; }
    .rw-steps i { display: grid; place-items: center; flex: none; width: 27px; height: 27px; border-radius: 99px; background: #fff; font: 700 14px/1 'DM Sans', sans-serif; } .rw-steps .is-now { background: var(--rf-ink); color: #fff; } .rw-steps .is-now i { color: var(--rf-ink); } .rw-steps .is-past { background: #E9F8F2; color: #075E45; }
    .rw .rf-q { margin-bottom: 10px; } .rw .rf-q:focus { outline: none; } .rw figure { margin: 0; } .rw figure img { display: block; width: 100%; height: auto; border-radius: 16px; } .rw-part.is-on { animation: rf-in .35s ease-out; }
    .rw-try { display: grid; grid-template-columns: minmax(0, 1.75fr) minmax(0, 1fr); gap: 0 24px; grid-template-rows: auto 1fr; align-items: start; } .rw-asks { grid-area: 1 / 2 / 3 / 3; } .rw-cars { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; } .rw figcaption { margin-top: 7px; font-size: 15.5px; line-height: 1.35; color: #33405A; } .rw figcaption b { display: block; color: var(--rf-ink); }
    .rf .rw-ask { margin: 0 0 9px; font: 600 17.5px/1.35 'DM Sans', sans-serif; color: var(--rf-ink); } .rw-opts { display: grid; gap: 8px; } .rw-opts .rf-opt { min-height: 46px; padding: 8px 14px; font-size: 16px; }
    .rf .rw-say { margin: 10px 0 0; } .rw-say span { display: block; padding: 10px 16px; border-radius: 12px; background: #E9F8F2; font-size: 16px; line-height: 1.4; color: #075E45; } .rw-say span[hidden] { display: none; }
    .rf-js .rw-two.is-on, html:not(.rf-js) .rw-two { display: grid; grid-template-columns: minmax(0, 1.08fr) minmax(0, 1fr); gap: 28px; align-items: center; } .rf .rw-two p { margin-bottom: 10px; font-size: 17px; line-height: 1.42; color: #26324A; } .rf .rw-two .rw-doubt { padding: 10px 14px; border-left: 4px solid #F6B73C; border-radius: 4px 12px 12px 4px; background: #FBF8F0; font-size: 16px; }
    .rw-bill { display: grid; gap: 5px; margin: 0 0 10px; } .rw-bill > div { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 4px 14px 4px 9px; border-radius: 12px; background: #F3F6FD; font: 600 16px/1.3 'DM Sans', sans-serif; color: var(--rf-ink); } .rw-bill dt { display: flex; align-items: center; gap: 10px; margin: 0; font-weight: 600; } .rw-bill .zi3 { width: 28px; height: 28px; flex: none; } .rw-bill small { margin-left: 4px; font-size: 14px; font-weight: 500; color: #52607A; } .rw-bill dd { margin: 0; white-space: nowrap; } .rw-bill .is-all { padding-left: 14px; background: #FFF1C9; font-size: 18px; } .rf .rw-two .rw-split { margin: 0; font-weight: 600; color: var(--rf-ink); }
    .rw > .rf-steps { margin-top: 14px; } .rw > .rf-steps [hidden] { display: inline-flex; visibility: hidden; } .rw-again { align-self: flex-start; padding: 0; border: 0; background: none; font: 600 15px/1.4 'DM Sans', sans-serif; cursor: pointer; }
    @media (max-width: 860px) { .rw { padding: 14px 14px 16px; } .rw-steps span { display: none; } .rw-steps li { flex: none; padding: 4px; } .rw-try { grid-template-columns: minmax(0, 1fr); gap: 12px; } .rw-asks { grid-area: auto; } .rw-cars { gap: 10px; } .rw figcaption { font-size: 14.5px; } .rw-opts .rf-opt { min-height: 48px; } .rf-js .rw-two.is-on, html:not(.rf-js) .rw-two { grid-template-columns: minmax(0, 1fr); gap: 14px; } .rf .rw-two p { font-size: 16px; } }
</style>
<script>
    (function () {
        document.documentElement.classList.add('rf-js');
        const box = document.getElementById('rw'), parts = [...box.querySelectorAll('.rw-part')], steps = [...box.querySelectorAll('.rw-steps li')], [back, next] = box.querySelectorAll('[data-rw]');
        const words = { next: next.innerHTML, vote: @js(__('windows.vote')) + ' <span aria-hidden="true">→</span>' };
        let at = 0, answered = false;
        const show = (to) => {
            at = to;
            box.classList.toggle('is-read', at === parts.length);
            const now = Math.min(at, parts.length - 1);
            parts.forEach((part, i) => part.classList.toggle('is-on', i === now));
            steps.forEach((step, i) => { step.classList.toggle('is-now', i === now); step.classList.toggle('is-past', i < now); });
            back.hidden = !now; next.disabled = !now && !answered; next.innerHTML = now === parts.length - 1 ? words.vote : words.next;
            const head = at === parts.length ? box.parentElement.querySelector('.rf-vote .rf-q') : parts[now].querySelector('h2');
            head.tabIndex = -1; head.focus({ preventScroll: true });
            (at === parts.length ? box.parentElement.querySelector('.rf-vote') : box).scrollIntoView({ block: 'nearest' });
        };
        box.addEventListener('click', (e) => {
            const go = e.target.closest('[data-rw]'), chosen = e.target.closest('.rf-opt');
            if (go) show(at + Number(go.dataset.rw));
            if (!chosen || answered) return;
            answered = true;
            box.querySelectorAll('.rf-opt').forEach((option) => { option.disabled = true; if (option.dataset.right === '1') { option.classList.add('is-right'); option.querySelector('i').textContent = '✓'; } });
            if (chosen.dataset.right !== '1') { chosen.classList.add('is-wrong'); chosen.querySelector('i').textContent = '✗'; }
            box.querySelector('.rw-say span').hidden = false; next.disabled = false; next.focus({ preventScroll: true }); next.scrollIntoView({ block: 'nearest' });
        });
        addEventListener('DOMContentLoaded', () => document.querySelector('.rw-again')?.addEventListener('click', () => show(0)));
    })();
</script>
