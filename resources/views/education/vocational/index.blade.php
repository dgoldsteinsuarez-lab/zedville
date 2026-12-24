@extends('layouts.profile')

@section('title', __('vocational.name'))

{{-- The Vocational Training Centre (Student\VocationalTrainingController), told in pictures since
     2026-12-23 (Daniel: "¿es verdad que la formación profesional empieza con 16 en todos los países?
     ... relacionarlo también con las perspectivas de encontrar trabajo en la era de la IA. Además, los
     beneficios de poder ahorrar antes ... empezar a trabajar pronto versus estudiar una carrera"):
     the ages by country, the trades that lack workers, Alma and Leo's savings, and what is coming.
     Its pictures are public/images/vocational (scene, robot, roads). Hybrid classes: the facts and
     the things to try, without the longer explanations.
     For any school in the world since 2026-12-24 ("it should be done worldwide, as the school can be in Asia
     or US or Colombia"): what is true in most countries first, then ten examples from every continent - not a
     page for each country, which would never be complete - and world or OECD figures instead of Spain's and the
     EU's: jobs and pay (OECD, Education at a Glance 2023 and 2025) and what AI can do of each job (ILO, Working
     Paper 140, 2025). One idea per screen (partials/story). --}}
@section('content')
@include('partials.story')
@php
    $hybrid = \App\Support\Hybrid::on();
    $pic = fn ($name) => \App\Support\PlacePicture::url('vocational', $name) ?? $image;
    $icon = fn ($emoji) => \App\Support\Icon::url($emoji);
    $t = fn ($key, $with = []) => __('vocational.story.' . $key, $with);
    // the usual age to start: two or three examples from each part of the world (sources at the foot of the page)
    $steps = [14 => ['in' => '🇮🇳', 'us' => '🇺🇸', 'it' => '🇮🇹'], 15 => ['cn' => '🇨🇳', 'co' => '🇨🇴', 'au' => '🇦🇺', 'de' => '🇩🇪', 'es' => '🇪🇸'], 16 => ['za' => '🇿🇦', 'en' => '🇬🇧']];
    // ILO, WP 140, table A1: general office clerks 0.63 (gradient 4, the highest), graphic designers 0.49
    // (gradient 2), nurses 0.25, electricians 0.19, cooks and plumbers 0.18 (not exposed)
    $trades = ['electrician' => ['🔌', 1], 'clerk' => ['🗂️', 3], 'nurse' => ['🩺', 1], 'cook' => ['🍳', 1], 'designer' => ['🎨', 2], 'plumber' => ['🚿', 1]];
    // OECD average 2022, people aged 25 to 34 in work, out of 100 (Education at a Glance 2023, table A3.2)
    $working = ['gen' => [73, '#8A9A95'], 'voc' => [83, '#eb6834'], 'uni' => [86, '#2a78d6']];
    // 100 a month at 4 % a year, from 18 or from 23 to 65
    $grown = fn ($years) => 100 * ((1 + .04 / 12) ** ($years * 12) - 1) / (.04 / 12);
    $cfg = [
        'money' => \App\Support\Money::style(),
        'texts' => ['win_a' => $t('win_a', ['amount' => '#n']), 'win_l' => $t('win_l', ['amount' => '#n']), 'win_0' => $t('win_0'), 'early' => $t('early', ['extra' => '#n']),
            'cross' => $t('cross', ['age' => '#n']), 'never' => $t('never'), 'at_age' => $t('at_age', ['age' => '#n'])],
    ];
@endphp
<div class="st zv" x-data="zvStory(@js($cfg))">

    {{-- learning by doing: some days at work, some in class, and every road stays open --}}
    <section class="st-part">
        <div class="st-row">
            @if ($image)<figure class="st-pic"><img class="st-img" src="{{ $image }}" alt="{{ __('vocational.name') }}"></figure>@endif
            <div>
                <span class="st-kicker">{{ __('vocational.name') }}</span>
                <h1 class="st-h">{{ $t('lead') }}</h1>
                <p class="st-p">{{ $t('lead_text') }}</p>
                <div class="zv-week">
                    <div><span><img src="{{ $icon('🛠️') }}" alt=""></span>{{ $t('week_work') }}</div><i>+</i>
                    <div><span><img src="{{ $icon('📚') }}" alt=""></span>{{ $t('week_class') }}</div><i>→</i>
                    <div><span><img src="{{ $icon('💼') }}" alt=""><img src="{{ $icon('🎓') }}" alt=""></span>{{ $t('week_then') }}</div>
                </div>
            </div>
        </div>
    </section>

    {{-- the age: what is true in most countries, and then examples from every continent --}}
    <section class="st-part st-in st-center" id="age">
        <span class="st-kicker">{{ $t('age_k') }}</span>
        <h2 class="st-h">{{ $t('age') }}</h2>
        <div class="zv-guess" x-show="!guess">
            @foreach (['10', '14–16', '18'] as $age)
                <button type="button" class="zv-age" @click="guess = '{{ $age }}'">{{ $age }}</button>
            @endforeach
        </div>
        <div x-show="guess" x-cloak>
            <p class="st-answer" style="margin-top:4px" aria-live="polite" x-text="guess === '14–16' ? @js($t('age_yes')) : @js($t('age_no'))"></p>
            <div class="zv-steps">
                @foreach ($steps as $age => $countries)
                    <div class="zv-step zv-step--{{ $age }}">
                        <div class="zv-flags">
                            @foreach ($countries as $code => $flag)
                                <button type="button" class="zv-flag" :class="{ 'is-on': country === '{{ $code }}' }" :aria-pressed="country === '{{ $code }}'" @click="country = '{{ $code }}'"><img src="{{ $icon($flag) }}" alt=""><span>{{ $t('c.' . $code) }}</span></button>
                            @endforeach
                        </div>
                        <div class="zv-block"><b>{{ $age }}</b></div>
                    </div>
                @endforeach
            </div>
            <div class="zv-say" aria-live="polite">
                <p x-show="!country">👆 {{ $t('age_tap') }}</p>
                @foreach ($steps as $countries)
                    @foreach ($countries as $code => $flag)
                        <p x-show="country === '{{ $code }}'" x-cloak>{{ $t('n.' . $code) }}</p>
                    @endforeach
                @endforeach
            </div>
            <p class="st-note zv-yours"><img src="{{ $icon('🌍') }}" alt=""> {{ $t('age_yours') }}</p>
        </div>
    </section>

    {{-- work in the age of AI: how much of each job a machine could do --}}
    <section class="st-part st-in" id="ai">
        <div class="st-row">
            <div>
                <span class="st-kicker">{{ $t('ai_k') }}</span>
                <h2 class="st-h">{{ $t('ai') }}</h2>
                <p class="st-p">{{ $t('ai_text') }}</p>
                <figure class="st-pic zv-small"><img class="st-img" src="{{ $pic('robot') }}" alt="" loading="lazy"></figure>
                @unless ($hybrid)
                    <details class="st-more"><summary>{{ $t('more') }}</summary><div class="st-more-text">@foreach ((array) $t('ai_more') as $line)<p>{{ $line }}</p>@endforeach</div></details>
                @endunless
            </div>
            <div>
                <h3 class="st-h3 st-center" style="margin:0 0 14px">{{ $t('ai_try') }}</h3>
                <div class="zv-trades">
                    @foreach ($trades as $key => [$emoji, $level])
                        <button type="button" class="zv-trade zv-trade--{{ $level }}" :class="{ 'is-open': open.{{ $key }} }" :aria-expanded="!!open.{{ $key }}" @click="open = { ...open, {{ $key }}: true }">
                            <img src="{{ $icon($emoji) }}" alt=""><strong>{{ $t('j.' . $key) }}</strong>
                            <span class="zv-verdict" x-show="open.{{ $key }}" x-cloak><span aria-hidden="true">@for ($i = 1; $i <= 3; $i++)<img src="{{ $icon('🤖') }}" alt="" @class(['is-off' => $i > $level])>@endfor</span>{{ $t('ai_level.' . $level) }}</span>
                            <span class="zv-verdict" x-show="!open.{{ $key }}" aria-hidden="true"><b>?</b></span>
                        </button>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- do they find a job? 100 people with each kind of studies --}}
    <section class="st-part st-in st-center" id="jobs">
        <h2 class="st-h">{{ $t('jobs') }}</h2>
        <p class="st-p">{{ $t('jobs_text') }}</p>
        <div class="zv-hundreds">
            @foreach ($working as $key => [$count, $color])
                <div class="st-card">
                    <p class="zv-count"><b>{{ $count }}</b> {{ $t('jobs_' . $key) }}</p>
                    <svg viewBox="0 0 104 208" role="img" aria-label="{{ $t('jobs_' . $key) }}: {{ $count }} / 100">
                        @for ($i = 0; $i < 100; $i++)
                            @php($x = 7 + ($i % 10) * 10)
                            @php($y = 5 + intdiv($i, 10) * 20.5)
                            <g fill="{{ $i < $count ? $color : '#DCE5E2' }}"><circle cx="{{ $x }}" cy="{{ $y }}" r="3.2"/><path d="M{{ $x - 4 }},{{ $y + 13 }} v-5 a4,4 0 0 1 8,0 v5 z"/></g>
                        @endfor
                    </svg>
                </div>
            @endforeach
        </div>
    </section>

    {{-- starting to save at 18 or at 23: a guess first --}}
    <section class="st-part st-in" id="roads">
        <div class="st-row">
            <figure class="st-pic"><img class="st-img" src="{{ $pic('roads') }}" alt="" loading="lazy"></figure>
            <div>
                <span class="st-kicker">{{ $t('roads_k') }}</span>
                <h2 class="st-h">{{ $t('roads') }}</h2>
                <p class="st-p">{{ $t('roads_text', ['amount' => zeds(100)]) }}</p>
                <div class="st-choices st-choices--list">
                    @foreach (['alma' => '🛠️', 'leo' => '🎓', 'same' => '⚖️'] as $key => $emoji)
                        <button type="button" class="st-choice" :disabled="richer" :class="{ 'is-picked': richer === '{{ $key }}', 'is-right': richer && '{{ $key }}' === 'alma' }" @click="richer = '{{ $key }}'">
                            <img src="{{ $icon($emoji) }}" alt=""><span>{{ $key === 'same' ? $t('same') : $t($key) }}</span>
                        </button>
                    @endforeach
                </div>
                <div aria-live="polite"><p class="st-answer" x-show="richer" x-cloak>{{ $t('roads_answer', ['alma' => zeds(round($grown(47))), 'leo' => zeds(round($grown(42)))]) }}</p></div>
            </div>
        </div>
    </section>

    {{-- and now with their own amounts --}}
    <section class="st-part st-in" id="calc">
        <div class="zv-calc">
            <div>
                <h2 class="st-h">{{ $t('calc') }}</h2>
                <p class="st-p">{{ $t('roads_tip') }}</p>
                @foreach (['alma' => '#eb6834', 'leo' => '#2a78d6'] as $who => $color)
                    <label class="zv-saver"><span><i style="background:{{ $color }}"></i><b>{{ $t($who) }}</b> {{ $t('saves') }} <output x-text="zeds({{ $who }})">{{ zeds(100) }}</output></span>
                        <input class="st-range" style="background:{{ $color }}55" type="range" min="50" max="400" step="10" x-model.number="{{ $who }}"></label>
                @endforeach
                <label class="zv-saver"><span><b x-text="cfg.texts.at_age.replaceAll('#n', age)"></b></span><input class="st-range" style="background:#CFE0DA" type="range" min="18" max="65" step="1" x-model.number="age"></label>
                <p class="zv-small-note">{{ $t('roads_note') }}</p>
            </div>
            <div class="st-card">
                <p class="zv-win" aria-live="polite"><span x-text="cfg.texts.at_age.replaceAll('#n', age)"></span>: <b x-text="winner()"></b></p>
                <svg viewBox="0 0 640 300" width="100%" class="zv-chart" role="img" aria-label="{{ $t('roads') }}">
                    <g x-html="grid()"></g>
                    <line x1="8" x2="560" y1="266" y2="266" stroke="#8A9A95"/>
                    @foreach ([18, 23, 30, 40, 50, 65] as $age)
                        <text x="{{ 8 + ($age - 18) / 47 * 552 }}" y="286" text-anchor="{{ $age === 18 ? 'start' : 'middle' }}" font-size="13" fill="#5E7069">{{ $age }}</text>
                    @endforeach
                    <line :x1="x(age)" :x2="x(age)" y1="12" y2="266" stroke="#0F2A22" stroke-width="1.5" stroke-dasharray="4 4"/>
                    @foreach (['alma' => ['#eb6834', 18], 'leo' => ['#2a78d6', 23]] as $who => [$color, $from])
                        <path :d="line({{ $who }}, {{ $from }})" fill="none" stroke="{{ $color }}" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle :cx="x(age)" :cy="y(saved({{ $who }}, {{ $from }}, age))" r="6" fill="{{ $color }}" stroke="#fff" stroke-width="2"/>
                        <text x="568" :y="nameY('{{ $who }}')" font-size="14" font-weight="800" fill="#0F2A22">{{ \Illuminate\Support\Str::before($t($who), ',') }}</text>
                    @endforeach
                </svg>
                <div class="zv-totals">
                    @foreach (['alma' => ['#eb6834', 18], 'leo' => ['#2a78d6', 23]] as $who => [$color, $from])
                        <div style="border-color:{{ $color }}"><span>{{ $t($who) }}</span><b x-text="zeds(saved({{ $who }}, {{ $from }}, age))"></b></div>
                    @endforeach
                </div>
                <p class="zv-because" x-text="why()"></p>
            </div>
        </div>
    </section>

    {{-- does a degree pay more? one coin is 10: 100 against 154 --}}
    <section class="st-part st-in st-center" id="pay">
        <h2 class="st-h">{{ $t('pay') }}</h2>
        <p class="st-p">{{ $t('pay_text') }}</p>
        <div class="st-card zv-pay">
            @foreach (['second' => 100, 'uni' => 154] as $key => $amount)
                <p>{{ $t('pay_l.' . $key) }}</p>
                <div>
                    @for ($i = 0; $i < intdiv($amount, 10); $i++)<img src="{{ $icon('🪙') }}" alt="">@endfor
                    @if ($amount % 10)<span style="width:{{ $amount % 10 * .56 }}cqw"><img src="{{ $icon('🪙') }}" alt=""></span>@endif
                    <b>{{ $amount }}</b>
                </div>
            @endforeach
        </div>
        <p class="st-note zv-yours" style="margin-top:18px"><img src="{{ $icon('💡') }}" alt=""> {{ $t('pay_note') }}</p>
    </section>

    {{-- what is coming --}}
    <section class="st-part st-in st-center" aria-labelledby="zv-soon">
        <span class="st-kicker">{{ __('vocational.soon') }}</span>
        <h2 class="st-h" id="zv-soon">{{ __('vocational.soon_title') }}</h2>
        <div class="zv-coming">
            @foreach ((array) __('vocational.coming') as $i => $line)
                <div class="st-card"><img src="{{ $icon(['🧭', '💰', '🔭'][$i] ?? '✨') ?? $icon('✨') }}" alt=""><p>{{ $line }}</p></div>
            @endforeach
        </div>

    <details class="st-more" style="margin-top:26px">
        <summary>{{ $t('sources') }}</summary>
        <ul class="zv-sources st-more-text">
            @foreach ([
                'OECD – Education at a Glance 2025: pathways after lower secondary' => 'https://www.oecd.org/en/publications/2025/09/education-at-a-glance-2025_c58fc9ae/full-report/how-do-different-education-systems-shape-student-pathways-in-primary-and-lower-secondary-education_f9f4d15e.html',
                'NCES – Career and technical education (United States)' => 'https://nces.ed.gov/surveys/ctes/',
                'U.S. Department of Labor – Youth apprenticeship' => 'https://www.apprenticeship.gov/educators/youth-apprenticeship',
                'Vikaspedia – Craftsmen Training Scheme, ITI (India)' => 'https://en.vikaspedia.in/social-welfare/skill-development/schemes-for-skill-development/long-term-training/craftsmen-training-scheme',
                'Eurydice – Italy' => 'https://eurydice.eacea.ec.europa.eu/national-education-systems/italy/overview',
                'Beijing Municipality – Education in China' => 'https://english.beijing.gov.cn/livinginbeijing/educationforchildren/202104/t20210419_2362294.html',
                'Ministerio de Educación Nacional – Educación media (Colombia)' => 'https://www.mineducacion.gov.co/1621/propertyvalue-40521.html',
                'NSW Department of Education – School-based apprenticeships (Australia)' => 'https://education.nsw.gov.au/schooling/students/career-and-study-pathways/school-based-apprenticeships-and-traineeships/sbat-faq',
                'Eurydice – Germany' => 'https://eurydice.eacea.ec.europa.eu/national-education-systems/germany/overview',
                'Comunidad de Madrid – Grado Básico (Spain)' => 'https://sede.comunidad.madrid/node/280699',
                'South African Government – Education, TVET colleges' => 'https://www.gov.za/about-sa/education',
                'GOV.UK – Apprenticeships (England)' => 'https://www.gov.uk/apprenticeships-guide',
                'ILO – Generative AI and jobs (2025)' => 'https://www.ilo.org/publications/generative-ai-and-jobs-refined-global-index-occupational-exposure',
                'World Economic Forum – Future of Jobs Report 2025' => 'https://www.weforum.org/press/2025/01/future-of-jobs-report-2025-78-million-new-job-opportunities-by-2030-but-urgent-upskilling-needed-to-prepare-workforces/',
                'OECD – Education at a Glance 2023: people in work, by studies' => 'https://www.oecd.org/content/dam/oecd/en/publications/reports/2023/09/spotlight-on-vocational-education-and-training_9a3571d6/acff263d-en.pdf',
                'OECD – Education at a Glance 2025: what people earn, by studies' => 'https://www.oecd.org/en/publications/education-at-a-glance-2025_1c0d9c79-en/full-report/what-are-the-earnings-advantages-to-education_7a7e64e0.html',
            ] as $name => $url)
                <li><a href="{{ $url }}" target="_blank" rel="noopener">{{ $name }}</a></li>
            @endforeach
        </ul>
    </details>
    </section>
</div>
<style>
    .zv-week { display: flex; align-items: flex-start; gap: 10px; margin-top: 18px; } .zv-week > div { flex: 1; font: 700 15px/1.3 "Manrope", "Open Sans", sans-serif; color: #0F2A22; text-align: center; } .zv-week img { display: inline-block; width: 54px; height: 54px; } .zv-week > div > span { display: flex; justify-content: center; gap: 4px; margin-bottom: 6px; } .zv-week > i { height: 54px; display: grid; place-items: center; font: 800 26px/1 "Manrope", "Open Sans", sans-serif; color: #5E7069; }
    .st #age .st-h { max-width: 46ch; }
    .zv-guess { display: flex; justify-content: center; gap: clamp(12px, 3vw, 28px); margin-top: 20px; }
    .zv-age { min-width: clamp(94px, 14vw, 150px); height: clamp(88px, 11vw, 122px); padding: 0 14px; border: 4px solid #fff; border-radius: 30px; background: linear-gradient(160deg, #FFC95C, #F29A2E); color: #fff; font: 800 clamp(28px, 3.6vw, 44px)/1 "Manrope", "Open Sans", sans-serif; white-space: nowrap; box-shadow: 0 18px 34px -16px rgba(196, 112, 12, .8), inset 0 -8px 0 rgba(150, 80, 0, .18); cursor: pointer; transition: transform .18s; }
    .zv-age:nth-child(2) { background: linear-gradient(160deg, #57C7A4, #0B9A75); box-shadow: 0 18px 34px -16px rgba(1, 105, 80, .8), inset 0 -8px 0 rgba(0, 60, 45, .18); }
    .zv-age:nth-child(3) { background: linear-gradient(160deg, #6DB3F2, #2A78D6); box-shadow: 0 18px 34px -16px rgba(20, 80, 160, .8), inset 0 -8px 0 rgba(0, 40, 100, .18); }
    .zv-age:hover { transform: translateY(-6px) rotate(-2deg); }
    .zv-steps { display: grid; grid-template-columns: 3fr 5fr 2.2fr; gap: 14px; align-items: end; margin-top: 16px; }
    .zv-block { display: grid; place-items: center; border-radius: 18px 18px 8px 8px; color: #fff; font: 800 clamp(24px, 3vw, 36px)/1 "Manrope", "Open Sans", sans-serif; }
    .zv-step--14 .zv-block { height: 50px; background: linear-gradient(#FFC95C, #F29A2E); } .zv-step--15 .zv-block { height: 78px; background: linear-gradient(#57C7A4, #0B9A75); } .zv-step--16 .zv-block { height: 106px; background: linear-gradient(#6DB3F2, #2A78D6); }
    .zv-flags { display: flex; justify-content: center; flex-wrap: wrap; gap: 6px; margin-bottom: 8px; }
    .zv-flag { display: flex; flex-direction: column; align-items: center; gap: 2px; width: 92px; padding: 6px 4px; border: 2px solid transparent; border-radius: 16px; background: transparent; font: 700 14px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; cursor: pointer; transition: transform .15s; }
    .zv-flag img { width: 50px; height: auto; } .zv-flag:hover { transform: translateY(-4px); } .zv-flag.is-on { border-color: #00A47D; background: #EAF9F3; }
    .zv-say { min-height: 3em; margin-top: 14px; } .st .zv-say p { max-width: 70ch; margin: 0 auto; font: 700 17px/1.4 "Manrope", "Open Sans", sans-serif; color: #0F2A22; }
    .st .zv-yours { display: inline-flex; align-items: center; gap: 12px; max-width: 74ch; margin-top: 4px; padding: 8px 18px 8px 12px; border-radius: 16px; background: #EAF4FB; font-size: 15px; text-align: left; color: #33443E; } .zv-yours img { width: 34px; height: 34px; flex: none; }
    .zv-small { width: min(100%, 330px); margin: 4px 0 6px; } .zv-small img.st-img { max-height: 25svh; }
    .zv-trades { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; }
    .zv-trade { display: flex; flex-direction: column; align-items: center; gap: 6px; padding: 12px 8px 10px; border: 2px solid #D9E4E0; border-radius: 20px; background: #fff; color: #0F2A22; text-align: center; cursor: pointer; transition: transform .15s, background .2s, border-color .2s; }
    .zv-trade:hover { transform: translateY(-3px); } .zv-trade > img { width: 58px; height: 58px; } .zv-trade strong { font: 800 15px/1.2 "Manrope", "Open Sans", sans-serif; }
    .zv-verdict { min-height: 64px; display: flex; flex-direction: column; align-items: center; justify-content: flex-start; gap: 4px; font: 700 14px/1.25 "Manrope", "Open Sans", sans-serif; color: #33443E; } .zv-verdict b { font-size: 26px; line-height: 1.6; color: #9FB3AC; } .zv-verdict span { display: flex; gap: 2px; } .zv-verdict img { width: 24px; height: 24px; } .zv-verdict img.is-off { opacity: .22; filter: grayscale(1); }
    .zv-trade--1.is-open { background: #EAF9F3; border-color: #7FD3B7; } .zv-trade--2.is-open { background: #FFF8E6; border-color: #EBC566; } .zv-trade--3.is-open { background: #FFF1EB; border-color: #F2B48F; }
    .zv-hundreds { display: grid; grid-template-columns: repeat(3, minmax(0, 230px)); justify-content: center; gap: 20px; width: 100%; } .zv-hundreds .st-card { display: flex; flex-direction: column; align-items: center; justify-content: space-between; padding: 14px 16px; } .zv-hundreds svg { display: block; height: min(270px, 40svh); max-width: 100%; }
    .st .zv-count { margin: 0 0 10px; font: 700 15px/1.25 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zv-count b { display: block; font-size: 38px; line-height: 1.1; letter-spacing: -.02em; }
    .zv-calc { display: grid; grid-template-columns: minmax(0, .72fr) minmax(0, 1fr); gap: clamp(22px, 3.4vw, 44px); align-items: center; }
    .zv-saver { display: block; margin: 0 0 20px; font-size: 16px; } .zv-saver > span { display: flex; align-items: baseline; flex-wrap: wrap; gap: 6px; margin-bottom: 12px; } .zv-saver i { width: 14px; height: 14px; border-radius: 99px; align-self: center; } .zv-calc .st-range { height: 10px; } .zv-calc .st-range::-webkit-slider-thumb { width: 28px; height: 28px; } .zv-calc .st-range::-moz-range-thumb { width: 24px; height: 24px; }
    .zv-saver output { margin-left: auto; font: 800 18px/1 "Manrope", "Open Sans", sans-serif; color: #0F2A22; font-variant-numeric: tabular-nums; }
    .st .zv-win { margin: 0 0 6px; text-align: center; font: 700 clamp(17px, 1.6vw, 21px)/1.35 "Manrope", "Open Sans", sans-serif; color: #0F2A22; }
    .zv-chart { display: block; overflow: visible; max-height: 42svh; font-family: "Manrope", "Open Sans", sans-serif; }
    .zv-totals { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; margin-top: 10px; } .zv-totals div { padding: 6px 14px; border-left: 5px solid; border-radius: 12px; background: #F5F9F8; }
    .zv-totals span { display: block; font-size: 14px; } .zv-totals b { font: 800 clamp(18px, 1.8vw, 23px)/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; font-variant-numeric: tabular-nums; }
    .st .zv-because { min-height: 2.8em; margin: 10px 0 0; font-size: 15px; line-height: 1.4; color: #33443E; } .st .zv-small-note { margin: 0; font-size: 13px; line-height: 1.4; color: #5E7069; }
    .zv-pay { width: min(100%, 860px); text-align: left; } .st .zv-pay p { margin: 0 0 6px; font: 800 16px/1.3 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zv-pay > div { display: flex; align-items: center; container-type: inline-size; } .zv-pay > div + p { margin-top: 18px !important; }
    .zv-pay > div img { width: 5.6cqw; height: 5.6cqw; max-width: none; flex: none; } .zv-pay > div > span { display: block; flex: none; overflow: hidden; } .zv-pay b { margin-left: 12px; font: 800 28px/1 "Manrope", "Open Sans", sans-serif; color: #0F2A22; }
    .zv-coming { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; width: 100%; } .zv-coming .st-card > img { display: block; width: 74px; height: 74px; margin: 0 auto; } .st .zv-coming p { margin: 10px 0 0; font: 700 17px/1.4 "Manrope", "Open Sans", sans-serif; color: #0F2A22; }
    .zv-sources { margin: 0; font-size: 14px; } .zv-sources li { margin-bottom: 6px; } .zv-sources a { color: #016950; text-decoration: underline; }
    @media (max-width: 860px) { .zv-small { display: none; } .zv-calc { grid-template-columns: minmax(0, 1fr); gap: 14px; } .zv-saver { margin-bottom: 14px; } .zv-calc .st-h { font-size: 22px; } }
    @media (max-width: 560px) {
        .zv-chart text { font-size: 22px; } .zv-steps { gap: 6px; grid-template-columns: 1fr 1.7fr .8fr; } .zv-flag { width: 62px; padding: 4px 0; font-size: 12px; } .zv-flag img { width: 38px; } .zv-flags { gap: 2px; }
        .zv-trades { gap: 8px; } .zv-trade { padding: 8px 4px; } .zv-trade > img { width: 44px; height: 44px; } .zv-trade strong { font-size: 13px; overflow-wrap: anywhere; } .zv-verdict { font-size: 13px; } .zv-verdict img { width: 20px; height: 20px; }
        .zv-hundreds { gap: 8px; } .zv-hundreds .st-card { padding: 10px 6px; } .st .zv-count { font-size: 12px; hyphens: auto; overflow-wrap: anywhere; } .zv-count b { font-size: 28px; }
        .zv-coming { grid-template-columns: 1fr; gap: 10px; } .zv-coming .st-card { display: flex; align-items: center; gap: 14px; padding: 12px 16px; text-align: left; } .zv-coming .st-card > img { width: 52px; height: 52px; margin: 0; } .st .zv-coming p { margin: 0; font-size: 16px; }
        .zv-week img { width: 44px; height: 44px; } .zv-week { gap: 4px; } .zv-pay b { font-size: 22px; margin-left: 8px; }
    }
</style>
<script>
    // Alma saves from 18 and Leo from 23, both until 65: 4 % a year, added every month.
    window.zvStory = function (cfg) {
        const rate = 0.04 / 12;
        return {
            cfg, guess: null, richer: null, country: null, open: {}, alma: 100, leo: 100, age: 65,
            saved(monthly, from, age) { const n = Math.max(0, age - from) * 12; return monthly * (Math.pow(1 + rate, n) - 1) / rate; },
            a(age) { return this.saved(this.alma, 18, age); },
            l(age) { return this.saved(this.leo, 23, age); },
            top() { return Math.max(this.a(65), this.l(65)); },
            unit() { const rough = this.top() / 4, ten = Math.pow(10, Math.floor(Math.log10(rough))); return [1, 2, 2.5, 5, 10].map(n => n * ten).find(n => n >= rough); },
            // the amounts across the chart (drawn as text: Alpine's x-for doesn't work inside an svg)
            grid() { let all = ''; for (let v = this.unit(); v <= this.top() * 1.02; v += this.unit()) all += `<line x1="8" x2="560" y1="${this.y(v)}" y2="${this.y(v)}" stroke="#E6ECEA"/><text x="8" y="${this.y(v) - 5}" font-size="13" fill="#5E7069">${this.zeds(v)}</text>`; return all; },
            x(age) { return 8 + (age - 18) / 47 * 552; },
            y(value) { return 266 - value / (this.top() * 1.05) * 250; },
            line(monthly, from) { let d = ''; for (let age = from; age <= 65; age++) d += (d ? 'L' : 'M') + this.x(age).toFixed(1) + ',' + this.y(this.saved(monthly, from, age)).toFixed(1); return d; },
            // the two names beside the ends of the lines, never one on top of the other
            nameY(who) { const mine = this.y(who === 'alma' ? this.a(65) : this.l(65)), other = this.y(who === 'alma' ? this.l(65) : this.a(65)); const near = Math.abs(mine - other) < 18; return 5 + (near ? (mine + other) / 2 + ((mine < other || (mine === other && who === 'alma')) ? -9 : 9) : mine); },
            winner() { const gap = this.a(this.age) - this.l(this.age); return Math.abs(gap) < 1 ? cfg.texts.win_0 : cfg.texts[gap > 0 ? 'win_a' : 'win_l'].replaceAll('#n', this.zeds(Math.abs(gap))); },
            // why Alma leads although she put in little more, or when Leo passes her
            why() {
                for (let age = 24; age <= 65; age++) if (this.l(age) > this.a(age)) return cfg.texts.cross.replaceAll('#n', age);
                const extra = this.alma * (this.age - 18) * 12 - this.leo * Math.max(0, this.age - 23) * 12;
                if (this.age < 30) return '';
                return this.alma === this.leo ? cfg.texts.early.replaceAll('#n', this.zeds(extra)) : cfg.texts.never;
            },
            zeds(value) { const number = stMoney(cfg.money, value, 0); return cfg.money.before ? 'Ƶ\u00A0' + number : number + '\u00A0Ƶ'; },
        };
    };
</script>
@endsection
