{{-- The levels, right after the log-in page's picture (Daniel, 2026-11-15: "la escuela debe poder ver
     desde la página principal, después de la imagen inicial, los diferentes niveles, explicación de cada,
     progresión"): one card per level, in order, with the grades it is for, what the student does with the
     salary and its main points; then why it works - slowly, like a stew -, the activities beyond the
     required ones, PISA as an extra and the economics of the higher levels. The months a class month is
     worth in Zedville come from config zedville.turn_months. --}}
@php
    $levelCards = ['junior' => ['#0F766E', null], 'rookie' => ['#15803D', null], 'intermediate' => ['#1D4ED8', null],
        'advance' => ['#6D28D9', 4], 'economist' => ['#334155', 5]];
@endphp
<style>
    .lv { --lv-bg: #F7F5F0; --lv-card: #fff; --lv-line: #E6E0D3; --lv-text: #0F2A22; --lv-muted: #5E7069; --lv-accent: #00805F; --lv-soft: #E2F6EF;
        position: relative; z-index: 3; background: var(--lv-bg); color: var(--lv-text); font-family: "Manrope", sans-serif; padding: 90px 16px 10px; }
    .lv + .ab { padding-top: 60px; }
    .lv-wrap { max-width: 1180px; margin: 0 auto; }
    .lv-kicker { font-size: 12px; font-weight: 800; letter-spacing: .18em; text-transform: uppercase; color: var(--lv-accent); }
    .lv h2 { font-size: clamp(28px, 4vw, 44px); line-height: 1.1; letter-spacing: -.03em; margin: 12px 0 16px; max-width: 820px; }
    .lv-lead { font-size: 18px; line-height: 1.7; color: var(--lv-muted); max-width: 800px; margin: 0; }
    /* the way up, one level a year: the levels' colours in a line over the cards */
    .lv-line { height: 6px; margin: 40px 0 14px; border-radius: 999px; background: linear-gradient(90deg, #0F766E, #15803D 25%, #1D4ED8 50%, #6D28D9 75%, #334155); }
    .lv-track { list-style: none; margin: 0; padding: 0; display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 14px; }
    .lv-level { display: flex; flex-direction: column; background: var(--lv-card); border: 1px solid var(--lv-line); border-radius: 20px; overflow: hidden; padding-bottom: 20px; }
    .lv-head { padding: 16px 18px 14px; background: var(--c); color: #fff; }
    .lv-step { font-size: 12px; font-weight: 800; letter-spacing: .14em; text-transform: uppercase; opacity: .9; }
    .lv-head h3 { margin: 4px 0 2px; font-size: 21px; letter-spacing: -.01em; }
    .lv-grades { margin: 0; font-size: 13px; font-weight: 600; line-height: 1.4; }
    .lv-goal { margin: 16px 18px 10px; font-size: 16px; font-weight: 800; line-height: 1.35; }
    .lv-turn { align-self: flex-start; margin: 0 18px 12px; padding: 4px 10px; border-radius: 999px; background: var(--lv-soft); color: #0B5E47; font-size: 12.5px; font-weight: 800; }
    .lv-level ul { margin: 0 18px; padding: 0; list-style: none; display: grid; gap: 8px; }
    .lv-level li { position: relative; padding-left: 18px; font-size: 14.5px; line-height: 1.5; color: var(--lv-muted); }
    .lv-level li::before { content: ''; position: absolute; left: 0; top: 8px; width: 8px; height: 8px; border-radius: 50%; background: var(--c); }
    /* five in a row: the heads as tall as Advance Economist's two lines, so the goals line up */
    @media (min-width: 1101px) {
        .lv-head { min-height: 132px; }
    }
    .lv-ideas { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; margin-top: 40px; }
    .lv-idea { display: grid; grid-template-columns: 48px minmax(0, 1fr); gap: 14px; align-items: start; background: var(--lv-card); border: 1px solid var(--lv-line); border-radius: 20px; padding: 22px; }
    .lv-icon { width: 48px; height: 48px; border-radius: 14px; display: grid; place-items: center; font-size: 24px; background: var(--lv-soft); }
    .lv-idea h3 { margin: 2px 0 6px; font-size: 18px; letter-spacing: -.01em; }
    .lv-idea p { margin: 0; font-size: 15px; line-height: 1.6; color: var(--lv-muted); }
    @media (max-width: 1100px) {
        .lv-track { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    }
    @media (max-width: 760px) {
        .lv { padding-top: 70px; }
        .lv-track, .lv-ideas { grid-template-columns: 1fr; }
    }
</style>

<section class="lv" id="levels" aria-labelledby="lv-title">
    <div class="lv-wrap">
        <div class="lv-kicker">{{ __('login.levels.kicker') }}</div>
        <h2 id="lv-title">{{ __('login.levels.title') }}</h2>
        <p class="lv-lead">{{ __('login.levels.lead') }}</p>

        <div class="lv-line" aria-hidden="true"></div>
        <ol class="lv-track">
            @foreach ($levelCards as $key => [$colour, $order])
                @php $months = $order ? (int) config('zedville.turn_months.' . $order, 1) : 1; @endphp
                <li class="lv-level" style="--c: {{ $colour }}">
                    <div class="lv-head">
                        <span class="lv-step">{{ __('login.levels.step', ['n' => $loop->iteration]) }}</span>
                        <h3>{{ __("login.levels.items.$key.name") }}</h3>
                        <p class="lv-grades">{{ __("login.levels.items.$key.grades") }}</p>
                    </div>
                    <p class="lv-goal">{{ __("login.levels.items.$key.goal") }}</p>
                    @if ($months > 1)
                        <span class="lv-turn">{{ __('login.levels.turn', ['months' => $months]) }}</span>
                    @endif
                    <ul>
                        @foreach (__("login.levels.items.$key.points", ['years' => round(10 * $months / 12)]) as $point)
                            <li>{{ $point }}</li>
                        @endforeach
                    </ul>
                </li>
            @endforeach
        </ol>

        <div class="lv-ideas">
            @foreach (__('login.levels.ideas') as [$icon, $title, $text])
                <div class="lv-idea">
                    <div class="lv-icon" aria-hidden="true">{{ $icon }}</div>
                    <div>
                        <h3>{{ $title }}</h3>
                        <p>{{ $text }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
