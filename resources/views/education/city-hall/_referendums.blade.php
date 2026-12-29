{{-- The city's referendums (Daniel, 2026-12-24: "los referéndums deben estar escritos para el voto, después de
     votar, pueden leer las consecuencias de tal voto"). A ballot paper with only the question and how things are
     today; once the vote is in the ballot box, the student says what could happen with it and with the other one,
     each time one of two options ("elija entre dos opciones, tanto para el sí y para el no ... corto, buena y
     mala", 2026-12-25), and reads of a real place that tried it, one idea at a time. Nothing of that is in the
     page before voting. The result comes out when the referendum has closed. --}}
@php
    $day = fn ($date) => fn ($l) => ['date' => $date->copy()->locale($l)->isoFormat('LL')];
    $resultOn = fn ($referendum) => $referendum->end_date
        ? \App\Support\Hybrid::text('referendums.result_on', $day($referendum->end_date->copy()->addDay()))
        : __('referendums.result_when');
    $icon = fn ($referendum) => \App\Support\ReferendumCatalogue::icon($referendum->key);
    $side = fn (string $vote) => __('cityhall.' . $vote);
@endphp
<style>
    .rf { display: flex; flex-direction: column; gap: 1rem; --rf-ink: #14213D; --rf-yes: #1D4ED8; --rf-no: #C2570C; }
    .rf p, .rf h2, .rf h3 { margin: 0; }
    .rf-q { font: 600 clamp(20px, 2.1vw, 27px)/1.3 'Lora', serif; color: var(--rf-ink); text-transform: none; text-wrap: balance; }
    .rf-btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; min-height: 46px; padding: 10px 22px; border: 1px solid transparent; border-radius: 99px; background: var(--rf-yes); color: #fff;
        font: 600 16px/1.25 'DM Sans', sans-serif; text-align: center; cursor: pointer; transition: background .15s, transform .15s; }
    .rf-btn:hover { background: #163BA6; color: #fff; transform: translateY(-1px); }
    .rf-btn:disabled { background: #E3E8F2; color: #5B6678; cursor: default; transform: none; }
    .rf-btn--soft { background: #fff; color: #163BA6; border-color: #B8C7EE; } .rf-btn--soft:hover { background: #EEF3FF; color: #163BA6; }
    .rf-btn:focus-visible, .rf-box:focus-within, .rf-link:focus-visible { outline: 3px solid #F6B73C; outline-offset: 2px; }

    /* the ballot paper and the ballot box */
    .rf-vote { display: grid; grid-template-columns: minmax(0, 1.75fr) minmax(0, 1fr); gap: 1.25rem; align-items: stretch; }
    .rf-paper { position: relative; z-index: 1; padding: 20px 28px 24px; border: 1px solid #E2D9C4; border-radius: 6px; background: #FFFDF6; box-shadow: 0 18px 40px -24px rgba(20, 33, 61, .5), 0 2px 6px rgba(20, 33, 61, .08); }
    .rf-top { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 4px 16px; padding-bottom: 10px; border-bottom: 2px dashed #D9CDB2; font: 600 14px/1.4 'DM Sans', sans-serif; color: #6B5B34; }
    .rf-ask { display: flex; align-items: center; gap: 18px; margin: 18px 0 10px; }
    .rf-pic { width: 78px; height: 78px; flex: none; font-size: 60px; line-height: 78px; }
    .rf .rf-now { margin: 0 0 18px; font-size: 16px; line-height: 1.5; color: #3F4A5F; } .rf-now b { color: var(--rf-ink); }
    .rf-boxes { margin: 0; padding: 0; border: 0; display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
    .rf-boxes legend { float: none; width: auto; margin: 0 0 8px; padding: 0; font: 500 14px/1.4 'DM Sans', sans-serif; color: #5B6678; }
    .rf-box { display: flex; align-items: center; gap: 14px; margin: 0; padding: 12px 18px; border: 2px solid #CBD3E3; border-radius: 10px; background: #fff; font: 600 21px/1.2 'Lora', serif; color: var(--rf-ink); cursor: pointer; transition: border-color .15s, background .15s; }
    .rf-box:hover { border-color: #7F93C4; } .rf-box:has(input:checked) { border-color: var(--rf-ink); background: #F3F6FD; }
    .rf-box input { position: absolute; opacity: 0; width: 1px; height: 1px; }
    .rf-square { position: relative; width: 30px; height: 30px; flex: none; border: 2.5px solid var(--rf-ink); border-radius: 4px; background: #fff; }
    .rf-square::before, .rf-square::after { content: ""; position: absolute; left: 50%; top: 50%; width: 30px; height: 3.5px; border-radius: 2px; background: var(--rf-ink); transform: translate(-50%, -50%) rotate(45deg) scaleX(0); transition: transform .16s ease-out; }
    .rf-square::after { transform: translate(-50%, -50%) rotate(-45deg) scaleX(0); transition-delay: .08s; }
    input:checked + .rf-square::before { transform: translate(-50%, -50%) rotate(45deg) scaleX(1); } input:checked + .rf-square::after { transform: translate(-50%, -50%) rotate(-45deg) scaleX(1); }
    .rf-urn { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 12px; padding: 18px; border-radius: 16px; background: linear-gradient(180deg, #E8EFFF, #F6F9FF); text-align: center; }
    .rf-urn > .zi3 { width: clamp(96px, 11vw, 132px); height: auto; } .rf-urn .rf-btn { width: 100%; }
    .rf-urn p { font-size: 14px; line-height: 1.45; color: #46536B; }
    .rf-error { color: #B42318 !important; font-weight: 600; }
    .rf-vote.is-cast .rf-urn > .zi3 { animation: rf-thud .4s .75s ease-out; } @keyframes rf-thud { 35% { transform: translateY(5px) scale(1.05, .95); } }

    /* one that has been voted, or has closed */
    .rf-card { padding: 16px 20px; border: 1px solid #DCE3F1; border-radius: 16px; background: #fff; box-shadow: 0 10px 26px -20px rgba(20, 33, 61, .5); }
    .rf-head { display: flex; align-items: center; gap: 14px; } .rf-head > .zi3 { width: 46px; height: 46px; flex: none; font-size: 36px; line-height: 46px; } .rf-head > div { flex: 1; min-width: 0; }
    .rf-head .rf-btn { min-height: 42px; padding: 8px 18px; font-size: 15px; }
    .rf-title { font: 600 17px/1.35 'Lora', serif; color: var(--rf-ink); text-transform: none; }
    .rf .rf-sub { margin-top: 3px; font-size: 14px; line-height: 1.45; color: #52607A; }
    .rf-chip { flex: none; padding: 5px 13px; border-radius: 99px; background: #EEF1F7; color: var(--rf-ink); font: 600 14px/1.4 'DM Sans', sans-serif; }
    .rf-past { display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, 420px), 1fr)); gap: 1rem; }
    .rf-past .rf-card { display: flex; flex-direction: column; gap: 12px; } .rf-past .rf-head { align-items: flex-start; flex: 1; }
    .rf-bar { display: grid; grid-template-columns: 42px 1fr 52px; align-items: center; gap: 10px; font-size: 15px; font-weight: 600; color: var(--rf-ink); } .rf-bar + .rf-bar { margin-top: 6px; }
    .rf-bar i { display: block; height: 14px; border-radius: 4px; background: #EDF0F6; overflow: hidden; } .rf-bar i::before { content: ""; display: block; height: 100%; width: var(--share); border-radius: 4px; background: var(--side); } .rf-bar span:last-child { text-align: right; }
    .rf-foot { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 4px 16px; font-size: 14px; color: #52607A; }
    .rf-link { color: #163BA6; font-weight: 600; text-decoration: underline; text-underline-offset: 3px; }
    .rf-none { display: flex; align-items: center; gap: 16px; padding: 18px 22px; border: 1px dashed #C3CDE2; border-radius: 16px; background: #FAFBFE; font-size: 16px; line-height: 1.45; color: #46536B; } .rf-none .zi3 { width: 54px; height: 54px; flex: none; }

    /* what would happen, one idea at a time */
    .rf-read { scroll-margin-top: 12px; padding: 20px 28px 24px; border: 1px solid #DCE3F1; border-radius: 20px; background: #fff; box-shadow: 0 18px 44px -28px rgba(20, 33, 61, .55); }
    .rf-about { display: flex; align-items: center; gap: 14px; padding-bottom: 14px; border-bottom: 1px solid #E6EBF5; } .rf-about .zi3 { width: 44px; height: 44px; flex: none; font-size: 34px; line-height: 44px; }
    .rf-about p { flex: 1; font: 500 16px/1.4 'Lora', serif; color: #46536B; } .rf-about > b { flex: none; font: 600 14px/1.4 'DM Sans', sans-serif; color: #52607A; }
    .rf-part { padding-top: 20px; } .rf-part h2:focus { outline: none; }
    .rf-js .rf-part:not(.is-on) { display: none; } .rf-js .rf-part.is-on { animation: rf-in .35s ease-out; } @keyframes rf-in { from { opacity: 0; transform: translateX(18px); } }
    .rf-two { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin: 18px 0 20px; }
    .rf-idea { display: flex; align-items: center; gap: 18px; padding: 20px 22px; border-radius: 16px; background: #F3F6FD; } .rf-idea--cost { background: #FFF4E8; }
    .rf-idea .zi3 { width: 68px; height: 68px; flex: none; }
    .rf-idea h3 { margin-bottom: 4px; font: 600 14px/1.4 'DM Sans', sans-serif; color: #46536B; text-transform: none; } .rf .rf-idea p { font-size: clamp(17px, 1.45vw, 20px); line-height: 1.4; font-weight: 500; color: var(--rf-ink); }
    .rf .rf-place { display: flex; align-items: center; gap: 12px; margin: 16px 0 12px; font: 600 19px/1.35 'Lora', serif; color: var(--rf-ink); } .rf-place .zi3 { width: 40px; height: 40px; flex: none; }
    .rf-facts { display: grid; gap: 10px; margin: 0 0 12px; padding: 0; list-style: none; } .rf-facts li { padding: 13px 18px; border-left: 4px solid #F6B73C; border-radius: 4px 12px 12px 4px; background: #FBF8F0; font-size: clamp(17px, 1.4vw, 19px); line-height: 1.4; color: var(--rf-ink); }
    .rf .rf-source { margin-bottom: 18px; font-size: 14px; color: #52607A; }
    /* what could happen: one of two options, for the good side and for what it costs */
    .rf-picks { display: grid; gap: 12px; margin: 14px 0 18px; }
    .rf-pick { display: grid; grid-template-columns: 178px minmax(0, 1fr); align-items: center; gap: 10px 18px; padding: 12px 18px; border-radius: 16px; background: #F3F6FD; } .rf-pick--cost { background: #FFF4E8; }
    .rf-pick h3 { display: flex; align-items: center; gap: 10px; font: 600 16px/1.3 'DM Sans', sans-serif; color: var(--rf-ink); text-transform: none; } .rf-pick .zi3 { width: 44px; height: 44px; flex: none; }
    .rf-opts { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
    .rf-opt { display: flex; align-items: center; gap: 12px; min-height: 76px; padding: 12px 16px; border: 2px solid #C3CDE2; border-radius: 14px; background: #fff; font: 500 clamp(15px, 1.25vw, 18px)/1.35 'DM Sans', sans-serif; color: var(--rf-ink); text-align: left; cursor: pointer; transition: border-color .15s, background .15s, opacity .2s; }
    .rf-opt:hover:not(:disabled) { border-color: var(--rf-yes); background: #F7F9FF; } .rf-opt:disabled { cursor: default; color: var(--rf-ink); opacity: 1; }
    .rf-opt i { display: grid; place-items: center; width: 26px; height: 26px; flex: none; border: 2px solid #9AA8C4; border-radius: 50%; font: 700 15px/1 'DM Sans', sans-serif; font-style: normal; color: transparent; }
    .rf-opt.is-right { border-color: #0B8F6A; background: #E9F8F2; } .rf-opt.is-right i { border-color: #0B8F6A; background: #0B8F6A; color: #fff; }
    .rf-opt.is-wrong { border-color: #D9A08C; background: #FDF3EF; } .rf-opt.is-wrong i { border-color: #B8472A; background: #B8472A; color: #fff; }
    .rf-opt:disabled:not(.is-right):not(.is-wrong) { opacity: .55; }
    .rf .rf-choose { margin-top: 6px; font-size: 15px; color: #52607A; } .rf-found { align-self: center; padding: 6px 14px; border-radius: 99px; background: #E9F8F2; font: 600 15px/1.3 'DM Sans', sans-serif; color: #075E45; }
    .rf-steps { display: flex; justify-content: space-between; gap: 12px; } .rf-steps > :only-child { margin-left: auto; }
    @media (max-width: 860px) {
        .rf-vote, .rf-two { grid-template-columns: minmax(0, 1fr); gap: 12px; } .rf-two { margin: 14px 0 16px; }
        .rf-paper, .rf-read { padding: 16px 16px 18px; } .rf-pic { width: 58px; height: 58px; font-size: 44px; line-height: 58px; } .rf-ask { gap: 12px; margin: 14px 0 8px; } .rf .rf-now { margin-bottom: 14px; }
        .rf-urn { padding: 14px; } .rf-urn > .zi3 { width: 72px; } .rf-idea { padding: 14px 16px; gap: 14px; } .rf-idea .zi3 { width: 50px; height: 50px; }
        .rf-pick { grid-template-columns: minmax(0, 1fr); padding: 12px 14px; } .rf-opts { grid-template-columns: minmax(0, 1fr); gap: 8px; } .rf-opt { min-height: 56px; padding: 10px 14px; } .rf-pick .zi3 { width: 34px; height: 34px; }
        .rf-head { flex-wrap: wrap; } .rf-head > div { flex-basis: 60%; } .rf-head .rf-btn { width: 100%; }
    }
    /* a laptop's short screen: the whole idea and its buttons without scrolling */
    @media (min-width: 861px) and (max-height: 760px) {
        .rf-read { padding: 16px 28px 18px; } .rf-about { padding-bottom: 10px; } .rf-part { padding-top: 14px; } .rf-two { margin: 14px 0 16px; }
        .rf .rf-place { margin: 10px 0; } .rf-facts { gap: 8px; } .rf-facts li { padding: 10px 18px; } .rf .rf-source { margin-bottom: 12px; }
    }
    @media (prefers-reduced-motion: reduce) { .rf *, .rf *::before, .rf *::after { animation: none !important; transition: none !important; } }
</style>
<div class="rf">
@if ($reading)
    @php
        // what would happen with the student's vote first; then with the other one, then the real place
        $texts = $reading->consequences();
        $think = $unthought->contains($reading->id); // the student says it before reading on
        $nots = $think ? \App\Support\ReferendumCatalogue::text($reading->key) : [];
        // the right one is first in two of the four rows, not the same two for everyone
        $first = [[0, 0, 1, 1], [0, 1, 0, 1], [0, 1, 1, 0], [1, 0, 0, 1], [1, 0, 1, 0], [1, 1, 0, 0]][crc32(auth()->id() . '-' . $reading->id) % 6];
        $mine = $myVotes->get($reading->id);
        $votes = array_values(array_filter($mine === 'no' ? ['no', 'yes'] : ['yes', 'no'], fn ($vote) => !empty($texts[$vote])));
        $parts = array_merge($votes, empty($texts['real']) ? [] : ['real']);
    @endphp
    <section class="rf-read" id="rf-read">
        <div class="rf-about"><x-icon3d :e="$icon($reading)" /><p>{{ $reading->title() }}</p><b id="rf-count">1 / {{ count($parts) }}</b></div>
        @foreach ($parts as $n => $part)
            <div @class(['rf-part', 'is-on' => $n === 0])>
                <h2 class="rf-q" tabindex="-1">{{ match (true) {
                    $part === 'real' => __('referendums.real'),
                    $think && $part === $mine => \App\Support\Hybrid::text('referendums.think_mine', fn ($l) => ['vote' => __('referendums.vote_' . $part, [], $l)]),
                    $think => __('referendums.think_' . $part),
                    $part === $mine => \App\Support\Hybrid::text('referendums.mine', fn ($l) => ['vote' => __('referendums.vote_' . $part, [], $l)]),
                    default => __('referendums.with_' . $part),
                } }}</h2>
                @if ($part === 'real')
                    <p class="rf-place"><x-icon3d e="📍" />{{ $texts['real']['where'] }}</p>
                    <ul class="rf-facts">@foreach ($texts['real']['lines'] as $line)<li>{{ $line }}</li>@endforeach</ul>
                    <p class="rf-source"><a class="rf-link" href="{{ $texts['real']['source'][1] }}" target="_blank" rel="noopener">{{ __('referendums.source', ['name' => $texts['real']['source'][0]]) }}</a></p>
                @elseif ($think)
                    <p class="rf-choose">{{ __('referendums.choose') }}</p>
                    <div class="rf-picks">
                        @foreach (['won', 'pays'] as $i => $name)
                            @php
                                $options = [[$texts[$part][$i], 1], [$nots[$part . '_not'][$i], 0]];
                                $options = $first[$n * 2 + $i] ? $options : array_reverse($options);
                            @endphp
                            <div @class(['rf-pick', 'rf-pick--cost' => $i === 1]) role="group" aria-label="{{ __('referendums.' . $name) }}" data-side="{{ $part }}" data-i="{{ $i }}">
                                <h3><x-icon3d :e="$i === 0 ? '🌟' : '🏷️'" />{{ __('referendums.' . $name) }}</h3>
                                <div class="rf-opts">@foreach ($options as [$line, $right])<button type="button" class="rf-opt" data-right="{{ $right }}"><i aria-hidden="true"></i><span>{{ $line }}</span></button>@endforeach</div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="rf-two" @if (count($texts[$part]) === 1) style="grid-template-columns: 1fr" @endif>
                        @foreach (array_values($texts[$part]) as $i => $line)
                            @php $own = count($texts[$part]) === 1; @endphp
                            <div @class(['rf-idea', 'rf-idea--cost' => $i === 1])>
                                <x-icon3d :e="$own ? $icon($reading) : ($i === 0 ? '🌟' : '🏷️')" />
                                <div>@unless ($own)<h3>{{ __($i === 0 ? 'referendums.won' : 'referendums.pays') }}</h3>@endunless
                                    <p>{!! $own ? nl2br(e($line)) : e($line) !!}</p></div>
                            </div>
                        @endforeach
                    </div>
                @endif
                <div class="rf-steps">
                    @if ($n > 0)<button type="button" class="rf-btn rf-btn--soft" data-go="{{ $n - 1 }}">{{ __('referendums.back') }}</button>@endif
                    @if ($think && $part === 'real')<span class="rf-found" id="rf-found" hidden></span>@endif
                    @if ($next = $parts[$n + 1] ?? null)
                        <button type="button" class="rf-btn" data-go="{{ $n + 1 }}" @disabled($think && $part !== 'real')>{{ __('referendums.see_' . $next) }} <span aria-hidden="true">→</span></button>
                    @else
                        <a class="rf-btn" href="{{ route('education.civic-chamber') }}">{{ __('referendums.end') }}</a>
                    @endif
                </div>
            </div>
        @endforeach
    </section>
    <script>
        (function () {
            const box = document.getElementById('rf-read'), parts = [...box.querySelectorAll('.rf-part')];
            document.documentElement.classList.add('rf-js');
            // the part that is read starts in view, and its buttons too
            const fit = (behavior) => {
                const place = box.getBoundingClientRect();
                if (place.top < 60 || place.bottom > innerHeight) box.scrollIntoView({ block: 'start', behavior });
            };
            requestAnimationFrame(() => fit('auto'));
            // what could happen: the first choice of each row counts, and the right one is shown
            const said = { yes: [], no: [] }, words = {{ \Illuminate\Support\Js::from(['right' => __('referendums.right'), 'wrong' => __('referendums.wrong'), 'found' => __('referendums.found', ['n' => ':n'])]) }};
            box.querySelectorAll('.rf-pick').forEach(function (row) {
                row.addEventListener('click', function (e) {
                    const chosen = e.target.closest('.rf-opt');
                    if (!chosen || chosen.disabled) return;
                    const mark = (option, name, sign) => { option.classList.add('is-' + name); const i = option.querySelector('i'); i.textContent = sign; i.removeAttribute('aria-hidden'); i.setAttribute('role', 'img'); i.setAttribute('aria-label', words[name]); };
                    row.querySelectorAll('.rf-opt').forEach(option => { option.disabled = true; if (option.dataset.right === '1') mark(option, 'right', '✓'); });
                    if (chosen.dataset.right !== '1') mark(chosen, 'wrong', '✗');
                    said[row.dataset.side][row.dataset.i] = Number(chosen.dataset.right);
                    const part = row.closest('.rf-part');
                    if (![...part.querySelectorAll('.rf-pick')].every(r => r.querySelector('.is-right'))) return;
                    part.querySelector('.rf-steps .rf-btn:not(.rf-btn--soft)').disabled = false;
                    if ([...box.querySelectorAll('.rf-pick')].every(r => r.querySelector('.is-right'))) {
                        const found = document.getElementById('rf-found');
                        found.textContent = words.found.replaceAll(':n', [...said.yes, ...said.no].reduce((a, b) => a + b, 0)); found.hidden = false;
                        fetch('{{ route('education.referendum.think', $reading->id) }}', { method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }, body: JSON.stringify(said), keepalive: true }).catch(() => {});
                    }
                });
            });
            box.addEventListener('click', function (e) {
                const button = e.target.closest('[data-go]');
                if (!button) return;
                const to = Number(button.dataset.go);
                parts.forEach((part, i) => part.classList.toggle('is-on', i === to));
                document.getElementById('rf-count').textContent = (to + 1) + ' / ' + parts.length;
                parts[to].querySelector('h2').focus({ preventScroll: true });
                fit(matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth');
            });
        })();
    </script>
@else
    @forelse ($openReferendums as $referendum)
        @if ($myVotes->has($referendum->id))
            <article class="rf-card">
                <div class="rf-head"><x-icon3d :e="$icon($referendum)" />
                    <div><h2 class="rf-title">{{ $referendum->title() }}</h2>
                        <p class="rf-sub">✅ {{ __('referendums.voted') }} {{ $resultOn($referendum) }}</p></div>
                    @if ($unthought->contains($referendum->id))<a class="rf-btn" href="{{ route('education.civic-chamber', ['read' => $referendum->id]) }}">{{ __('referendums.go_on') }}</a>
                    @elseif ($referendum->consequences())<a class="rf-btn rf-btn--soft" href="{{ route('education.civic-chamber', ['read' => $referendum->id]) }}">{{ __('referendums.read') }}</a>@endif
                </div>
            </article>
        @else
            @if ($referendum->changesMoney())
                @include('education.city-hall._windows-story')
                <button type="button" class="rf-link rw-again">↺ {{ __('windows.again') }}</button>
            @endif
            <form class="rf-vote" action="{{ route('education.referendum.vote', $referendum->id) }}" method="POST">
                <div class="rf-paper">
                    <div class="rf-top"><span>{{ __('referendums.ballot') }}</span>@if ($referendum->end_date)<span>{{ \App\Support\Hybrid::text('cityhall.closes', $day($referendum->end_date)) }}</span>@endif</div>
                    <div class="rf-ask"><x-icon3d :e="$icon($referendum)" class="rf-pic" /><h2 class="rf-q">{{ $referendum->title() }}</h2></div>
                    @if ($referendum->isZedvilles())
                        <p class="rf-now"><b>{{ __('referendums.today') }}</b> {{ $referendum->situation() }}</p>
                    @elseif ($referendum->situation())
                        <p class="rf-now">{!! nl2br(e($referendum->situation())) !!}</p>
                    @endif
                    <fieldset class="rf-boxes"><legend>{{ __('referendums.mark') }}</legend>
                        @foreach (['yes', 'no'] as $vote)
                            <label class="rf-box"><input type="radio" name="vote" value="{{ $vote }}" required><span class="rf-square" aria-hidden="true"></span><span>{{ $side($vote) }}</span></label>
                        @endforeach
                    </fieldset>
                </div>
                <div class="rf-urn"><x-icon3d e="🗳️" />
                    <button class="rf-btn" disabled>{{ __('referendums.cast') }}</button>
                    <p>🔒 {{ __('referendums.secret') }}</p>
                    <p>{{ __($referendum->changesMoney() ? 'referendums.opinion_money' : 'referendums.opinion') }}</p>
                    <p class="rf-error" role="alert" hidden></p></div>
            </form>
        @endif
    @empty
        <div class="rf-none"><x-icon3d e="🗳️" /><p>{{ __('cityhall.no_open_referendums') }}@if ($nextVote) {{ \App\Support\Hybrid::text('referendums.next', $day($nextVote)) }}@endif</p></div>
    @endforelse

    @if ($closedReferendums->isNotEmpty())
        <div class="sec-label mt-2">{{ __('cityhall.past_referendums') }}</div>
        <div class="rf-past">
            @foreach ($closedReferendums as $referendum)
                @php $count = $referendum->tally(); @endphp
                <article class="rf-card">
                    <div class="rf-head"><x-icon3d :e="$icon($referendum)" /><div><h2 class="rf-title">{{ $referendum->title() }}</h2></div>
                        <span class="rf-chip">{{ match ($count['result']) { 'yes' => __('cityhall.yes_won'), 'no' => __('cityhall.no_won'), 'tie' => __('referendums.tie'), 'none' => __('referendums.nobody') } }}</span></div>
                    @if ($count['total'])
                        <div>@foreach (['yes', 'no'] as $vote)<div class="rf-bar" style="--share: {{ $count[$vote . '_pct'] }}%; --side: var(--rf-{{ $vote }})"><span>{{ $side($vote) }}</span><i aria-hidden="true"></i><span>{{ \App\Services\PriceRise::pct($count[$vote . '_pct'], false) }}</span></div>@endforeach</div>
                    @endif
                    <div class="rf-foot"><span>{{ trans_choice('cityhall.votes', $count['total']) }}@if ($referendum->end_date) · {{ $referendum->end_date->copy()->locale(app()->getLocale())->isoFormat('LL') }}@endif</span>
                        @if ($referendum->consequences())<a class="rf-link" href="{{ route('education.civic-chamber', ['read' => $referendum->id]) }}">{{ __('referendums.read') }}</a>@endif</div>
                </article>
            @endforeach
        </div>
    @endif
    <script>
        // the vote: a cross in a box, and the paper goes into the ballot box
        document.querySelectorAll('.rf-vote').forEach(function (form) {
            const button = form.querySelector('.rf-btn'), error = form.querySelector('.rf-error');
            form.addEventListener('change', () => { button.disabled = !form.querySelector('input:checked'); });
            const failed = (text) => { error.textContent = text; error.hidden = false; button.disabled = false; };
            form.addEventListener('submit', async function (e) {
                e.preventDefault();
                button.disabled = true; error.hidden = true;
                const vote = form.querySelector('input:checked').value;
                let answer;
                try {
                    answer = await (await fetch(form.action, { method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }, body: JSON.stringify({ vote: vote }) })).json();
                } catch (problem) { return failed(CC_T.connection_error); }
                if (!answer.success) return failed(answer.message || CC_T.went_wrong);
                const paper = form.querySelector('.rf-paper'), urn = form.querySelector('.rf-urn > .zi3');
                if (paper.animate && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
                    const from = paper.getBoundingClientRect(), to = urn.getBoundingClientRect();
                    const x = to.left + to.width / 2 - from.left - from.width / 2, y = to.top - from.top - from.height / 2;
                    form.classList.add('is-cast');
                    urn.scrollIntoView({ block: 'nearest' });
                    await paper.animate([{ transform: 'none', opacity: 1 }, { transform: `translate(${x}px, ${y - 60}px) scale(.17) rotate(3deg)`, opacity: 1, offset: .7 }, { transform: `translate(${x}px, ${y + 16}px) scale(.13)`, opacity: 0 }],
                        { duration: 1000, easing: 'cubic-bezier(.5, 0, .3, 1)', fill: 'forwards' }).finished;
                }
                location.href = answer.url;
            });
        });
    </script>
@endif
</div>
