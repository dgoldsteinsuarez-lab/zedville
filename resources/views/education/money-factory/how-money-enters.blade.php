@extends('layouts.profile')

@section('title', __('money.enter_title'))

{{-- How money gets into the economy, for the advanced levels (Daniel, 2026-11-02:
     "en Avanzado, poner la opción de políticos irresponsables ... que en vez de bajar
     el gasto público, imprimen dinero creando inflación. Explica también cómo entra
     el dinero al mercado"). The doors - banknotes, loans, the government, bonds ("¿el
     dinero no entra al mercado a través de los bonos?"), printing to pay the bills - a
     picture of them, and what printing to pay the bills did. One door at a time since 2026-12-24
     ("puedes mantener el contenido, pero no de golpe"): the student opens a door, its arrows light
     up in the picture and its text comes beside them; doors, picture and text in one screen. --}}
@section('content')
@include('education.money-factory._styles')
@include('partials.story')
@php
    $pic = fn ($name) => \App\Support\PlacePicture::url('money-factory', $name) ?? \App\Support\PlacePicture::url('money-factory');
    $icon = fn ($emoji) => \App\Support\Icon::url($emoji);
    // a picture's texts come in one language: a hybrid class's second language doesn't fit inside an <svg>
    $say = fn ($key) => \App\Support\Hybrid::side(__('money.' . $key), 'target');
    $doors = ['cash' => '💵', 'loans' => '🤝', 'state' => '🏛️', 'bonds' => '📄', 'print' => '🖨️'];
@endphp
<div class="st" x-data="{ door: 'cash' }">
    <section class="st-part st-center">
        <p style="margin:0 0 8px;display:flex;flex-wrap:wrap;gap:8px 18px;align-items:center;justify-content:center"><a class="st-crumb" href="{{ route('education.money-factory') }}">← {{ __('money.back_to_factory') }}</a><span class="st-kicker" style="margin:0">{{ __('money.advanced') }}</span></p>
        <h1 class="st-h">{{ __('money.enter_title') }}</h1>
        <p class="st-p" style="max-width:90ch">{{ __('money.enter_intro') }}</p>

        {{-- the doors: the one that is open lights up its arrows --}}
        <div class="st-card zd-open">
        <div class="zd-doors" role="tablist" aria-label="{{ __('money.enter_title') }}">
            @foreach ($doors as $key => $emoji)
                <button type="button" role="tab" class="zd-door" :class="{ 'is-on': door === '{{ $key }}' }" :aria-selected="door === '{{ $key }}'" @click="door = '{{ $key }}'">
                    <img src="{{ $icon($emoji) }}" alt=""><span>{{ __('money.door_' . $key) }}</span>
                </button>
            @endforeach
        </div>
            {{-- notes, bond purchases and loans go down to people, the bonds' money across to the
                 government, taxes up and spending down, printing to pay the bills sideways --}}
            <svg viewBox="0 0 400 300" width="100%" role="img" aria-label="{{ __('money.enter_title') }}" class="zd-svg">
                <defs>
                    <marker id="zm-arrow" viewBox="0 0 10 10" refX="9" refY="5" markerWidth="7" markerHeight="7" orient="auto-start-reverse"><path d="M0,0 L10,5 L0,10 z" fill="#44564F"/></marker>
                    <marker id="zm-arrow-red" viewBox="0 0 10 10" refX="9" refY="5" markerWidth="7" markerHeight="7" orient="auto-start-reverse"><path d="M0,0 L10,5 L0,10 z" fill="#e34948"/></marker>
                    <marker id="zm-arrow-blue" viewBox="0 0 10 10" refX="9" refY="5" markerWidth="7" markerHeight="7" orient="auto-start-reverse"><path d="M0,0 L10,5 L0,10 z" fill="#2a78d6"/></marker>
                </defs>
                @foreach ([[20, 18, 'diagram_central', '#2a78d6'], [20, 128, 'diagram_bank', '#00A47D'], [20, 238, 'diagram_people', '#eda100'], [244, 128, 'diagram_state', '#6250d6']] as [$x, $y, $key, $colour])
                    <rect x="{{ $x }}" y="{{ $y }}" width="136" height="44" rx="10" fill="#fff" stroke="{{ $colour }}" stroke-width="2.5"/>
                    <text x="{{ $x + 68 }}" y="{{ $y + 27 }}" text-anchor="middle" font-size="{{ mb_strlen($say($key)) > 16 ? 11.5 : 13 }}" font-weight="800" fill="#0F2A22">{{ $say($key) }}</text>
                @endforeach
                <g class="zd" :class="{ 'is-off': door !== 'cash' }">
                <line x1="50" y1="64" x2="50" y2="124" stroke="#44564F" stroke-width="2" marker-end="url(#zm-arrow)"/>
                <text x="58" y="104" font-size="12" fill="#33443E">{{ $say('diagram_notes') }}</text>
                </g>
                <g class="zd" :class="{ 'is-off': door !== 'loans' }">
                <line x1="88" y1="174" x2="88" y2="234" stroke="#44564F" stroke-width="2" marker-end="url(#zm-arrow)"/>
                <text x="96" y="208" font-size="12" fill="#33443E">{{ $say('diagram_loans') }}</text>
                </g>
                <g class="zd" :class="{ 'is-off': door !== 'state' }">
                {{-- taxes up to the government, spending back down --}}
                <path d="M156,250 C230,250 300,230 300,176" fill="none" stroke="#44564F" stroke-width="2" marker-end="url(#zm-arrow)"/>
                <text x="166" y="234" font-size="12" fill="#33443E">{{ $say('diagram_taxes') }}</text>
                <path d="M330,176 C330,240 250,282 160,272" fill="none" stroke="#44564F" stroke-width="2" marker-end="url(#zm-arrow)"/>
                <text x="236" y="296" font-size="12" fill="#33443E">{{ $say('diagram_spending') }}</text>
                </g>
                <g class="zd" :class="{ 'is-off': door !== 'bonds' }">
                {{-- the central bank buys bonds from the banks with new money; the banks lend the government for its bonds --}}
                <line x1="132" y1="64" x2="132" y2="124" stroke="#2a78d6" stroke-width="2.5" marker-end="url(#zm-arrow-blue)"/>
                <text x="140" y="84" font-size="12" font-weight="700" fill="#1F5FAD">{{ $say('diagram_bond_buying') }}</text>
                <line x1="158" y1="150" x2="240" y2="150" stroke="#2a78d6" stroke-width="2.5" marker-end="url(#zm-arrow-blue)"/>
                <text x="199" y="143" text-anchor="middle" font-size="12" font-weight="700" fill="#1F5FAD">{{ $say('diagram_bonds') }}</text>
                </g>
                <g class="zd" :class="{ 'is-off': door !== 'print' }">
                {{-- printing to pay the bills: from the central bank to the government --}}
                <path d="M156,40 C250,40 312,60 312,124" fill="none" stroke="#e34948" stroke-width="2.5" stroke-dasharray="6 5" marker-end="url(#zm-arrow-red)"/>
                <text x="190" y="30" font-size="12" font-weight="700" fill="#B42318">{{ $say('diagram_print') }}</text>
                <text x="298" y="104" text-anchor="end" font-size="12" font-weight="800" fill="#B42318">↑ {{ $say('diagram_prices') }}</text>
                </g>
            </svg>
            <div class="zd-texts" aria-live="polite">
                @foreach ($doors as $key => $emoji)
                    <div x-show="door === '{{ $key }}'" @if (! $loop->first) x-cloak @endif>
                        <h2 class="st-h zd-h">{{ __('money.door_' . $key) }}</h2>
                        <p class="st-p">{{ __('money.door_' . $key . '_text') }}</p>
                        {{-- bonds: who buys them decides whether new money is made (2026-11-02) --}}
                        @if ($key === 'bonds')
                            <ul class="zm-points">
                                <li><span aria-hidden="true">👪</span>{{ __('money.bonds_people') }}</li>
                                <li><span aria-hidden="true">🏦</span>{{ __('money.bonds_banks') }}</li>
                                <li><span aria-hidden="true">🏛️</span>{{ __('money.bonds_central') }}</li>
                            </ul>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- what printing to pay the bills did --}}
    <section class="st-part st-in">
        <div class="st-row">
            <div>
                <h2 class="st-h">{{ __('money.politicians_title') }}</h2>
                <p class="st-p">{{ __('money.politicians_text') }}</p>
                <figure class="st-pic zd-pic"><img class="st-img" src="{{ $pic('debt') }}" alt="" loading="lazy"></figure>
                <details class="st-more">
                    <summary>{{ __('money_story.more') }}</summary>
                    <div class="st-more-text"><p>{{ __('money.politicians_debate') }}</p></div>
                </details>
            </div>
            <div class="zd-cases">
                @foreach (['politicians_germany' => '1923', 'politicians_zimbabwe' => 'much'] as $key => $name)
                    <article class="st-card zd-case"><img src="{{ $pic($name) }}" alt="" loading="lazy"><p>{{ __('money.' . $key) }}</p></article>
                @endforeach
                <article class="st-card zd-case zd-case--rule"><img src="{{ $icon('⚖️') }}" alt=""><p>{{ __('money.politicians_rule') }}</p></article>
            </div>
        </div>
        <details class="st-more">
            <summary>{{ __('money.sources') }}</summary>
            <ul class="zm-sources st-more-text">
                <li><a href="https://eur-lex.europa.eu/eli/treaty/tfeu_2016/art_123/oj" target="_blank" rel="noopener">Treaty on the Functioning of the European Union – Article 123</a></li>
                <li><a href="https://www.bankofengland.co.uk/quarterly-bulletin/2014/q1/money-creation-in-the-modern-economy" target="_blank" rel="noopener">Bank of England – Money creation in the modern economy (2014)</a></li>
                <li><a href="https://www.ecb.europa.eu/ecb-and-you/explainers/show-me/html/app_infographic.{{ in_array(app()->getLocale(), ['es', 'fr', 'de'], true) ? app()->getLocale() : 'en' }}.html" target="_blank" rel="noopener">{{ __('money.source_qe') }}</a></li>
                <li><a href="https://www.bankofengland.co.uk/monetary-policy/quantitative-easing" target="_blank" rel="noopener">Bank of England – Quantitative easing</a></li>
                <li><a href="https://www.ecb.europa.eu/mopo/implement/pepp/html/index.en.html" target="_blank" rel="noopener">European Central Bank – Pandemic emergency purchase programme (PEPP)</a></li>
                <li><a href="https://www.dhm.de/lemo/kapitel/weimarer-republik/innenpolitik/inflation-1923.html" target="_blank" rel="noopener">Deutsches Historisches Museum (LeMO) – Inflation 1923</a></li>
                <li><a href="https://www.cato.org/commentary/hyperinflation-much-talked-about-little-understood" target="_blank" rel="noopener">Steve H. Hanke (Cato Institute) – Hyperinflation: much talked about, little understood</a></li>
            </ul>
        </details>
    </section>
</div>
<style>
    .zd-doors { display: flex; flex-direction: column; gap: 6px; }
    .zd-door { display: flex; align-items: center; gap: 10px; width: 100%; padding: 4px 10px 4px 6px; border: 2px solid #D9E4E0; border-radius: 16px; background: #fff; font: 800 15px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; text-align: left; cursor: pointer; transition: transform .15s, border-color .15s; }
    .zd-door img { width: 34px; height: 34px; }
    .zd-door:hover { transform: translateX(3px); border-color: #00A47D; }
    .zd-door.is-on { border-color: #00A47D; background: #EAF9F3; }
    .zd-open { display: grid; grid-template-columns: 210px minmax(0, 1.1fr) minmax(0, 1fr); gap: clamp(16px, 2.4vw, 32px); align-items: center; width: 100%; padding: clamp(12px, 1.3vw, 18px) clamp(14px, 1.8vw, 24px); text-align: left; }
    .zd-svg { display: block; width: 100%; height: auto; max-height: 42svh; }
    .zd { transition: opacity .25s; } .zd.is-off { opacity: .13; }
    .st .zd-h.st-h { font-size: clamp(20px, 1.9vw, 25px); } .zd-texts .st-p { font-size: 16px; } .st .st-center .zd-texts .st-p, .st .st-center .zd-h.st-h { margin-left: 0; margin-right: 0; max-width: none; }
    .zd-pic { width: min(100%, 340px); } .zd-pic img.st-img { max-height: 25svh; }
    .zd-cases { display: flex; flex-direction: column; gap: 12px; }
    .zd-case { display: grid; grid-template-columns: 150px 1fr; align-items: center; overflow: hidden; padding: 0; } .zd-case img { display: block; width: 150px; height: 100%; min-height: 112px; object-fit: cover; }
    .st .zd-case p { margin: 0; padding: 12px 16px; font-size: 15px; line-height: 1.45; }
    .zd-case--rule img { width: 74px; height: 74px; min-height: 0; margin: 12px auto; object-fit: contain; }
    @media (max-width: 1000px) { .zd-open { grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); } .zd-doors { grid-column: 1 / -1; display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); } .zd-door { flex-direction: column; justify-content: flex-start; gap: 4px; padding: 8px 4px; font-size: 13px; text-align: center; } .zd-door:hover { transform: none; } }
    @media (max-width: 700px) {
        .zd-open { grid-template-columns: minmax(0, 1fr); gap: 10px; } .zd-doors { display: flex; flex-flow: row wrap; justify-content: center; gap: 6px; }
        .zd-door { flex-direction: row; width: auto; gap: 6px; padding: 3px 10px 3px 5px; border-radius: 99px; } .zd-door img { width: 26px; height: 26px; } .zd-svg { max-height: 30svh; }
        .zd-pic { display: none; } .zd-case { grid-template-columns: 84px 1fr; } .zd-case img { width: 84px; } .zd-case--rule img { width: 50px; height: 50px; } .st .zd-case p { font-size: 14px; padding: 10px 12px; }
    }
</style>
@endsection
