<!DOCTYPE html>
{{-- One of the legal pages (App\Http\Controllers\LegalController), in the language of $language: for anyone, or with the details
     of a school ($contract). Printable: only the document stays on paper. --}}
@php
    $text = __("legal.$page");
    $h = fn (string $line) => \App\Support\Legal::html($line, $facts, $language, $contract);
    $tabs = $contract ? \App\Support\Legal::SCHOOL_PAGES : array_keys(\App\Support\Legal::PAGES);
    $sections = $text['sections'] ?? [];
@endphp
<html lang="{{ $language }}" translate="no">
<head>
    <meta charset="utf-8">
    <meta name="google" content="notranslate">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @if ($contract)<meta name="robots" content="noindex, nofollow"><meta name="referrer" content="no-referrer">@endif
    <title>{{ $text['title'] }} · Zedville</title>
    <link rel="icon" href="{{ asset('asset/front/images/favicon.png') }}">
    @include('partials.fonts', ['of' => ['manrope']])
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body { margin: 0; font-family: "Manrope", sans-serif; -webkit-font-smoothing: antialiased; color: #0F2A22; background: #F7F5F0; font-size: 17px; line-height: 1.6; }
        a { color: #00664C; font-weight: 700; text-underline-offset: 3px; } a:focus-visible, button:focus-visible, input:focus-visible { outline: 3px solid #0B6BA6; outline-offset: 2px; }

        .lg-sky { position: relative; overflow: hidden; padding: 14px 20px 74px; background: linear-gradient(180deg, #3FA9F0 0%, #6DC0F5 30%, #A7DBF9 65%, #DCF1FB 100%); }
        .lg-sky::after { content: ''; position: absolute; inset: auto 0 0; height: 70px; background: url("{{ asset('asset/front/images/city/skyline.webp') }}") 50% 100% / auto 92px repeat-x; }
        .lg-wrap { position: relative; z-index: 2; max-width: 1120px; margin: 0 auto; }
        .lg-top { display: flex; align-items: center; justify-content: space-between; gap: 12px; } .lg-top > a img { height: 22px; display: block; }
        .lg-langs { display: flex; gap: 4px; } .lg-langs a { border-radius: 999px; padding: 6px 11px; background: rgba(255, 255, 255, .65); color: #2B3D66; font-size: 13px; font-weight: 800; text-decoration: none; } .lg-langs a[aria-current] { background: #0B6BA6; color: #fff; }
        .lg-sky h1 { margin: 12px 0 2px; font-size: clamp(25px, 3.6vw, 33px); line-height: 1.15; letter-spacing: -.02em; color: #0B2C4A; }
        .lg-lead { margin: 0; max-width: 78ch; font-size: 16px; line-height: 1.45; font-weight: 600; color: #12395C; }

        .lg-main { position: relative; z-index: 3; max-width: 1160px; margin: -22px auto 0; padding: 0 20px 60px; }
        .lg-tabs { display: flex; flex-wrap: wrap; gap: 3px; padding: 8px; margin: 0 0 16px; background: #fff; border: 1px solid #E6E0D3; border-radius: 18px; box-shadow: 0 10px 26px rgba(20, 50, 70, .1); }
        .lg-tabs a { padding: 8px 11px; border-radius: 12px; font-size: 14.5px; line-height: 1.3; font-weight: 700; color: #33443E; text-decoration: none; } .lg-tabs a:hover { background: #F1F5F3; } .lg-tabs a[aria-current] { background: #00805F; color: #fff; }
        .lg-print { margin-left: auto; white-space: nowrap; display: inline-flex; align-items: center; gap: 6px; border: 0; border-radius: 999px; padding: 7px 14px; background: rgba(255, 255, 255, .65); color: #2B3D66; font: 800 13px/1.3 "Manrope", sans-serif; cursor: pointer; } .lg-print:hover { background: #fff; }
        .lg-cols { display: grid; grid-template-columns: 236px minmax(0, 1fr); gap: 20px; align-items: start; } .lg-cols.is-one { grid-template-columns: minmax(0, 1fr); }
        .lg-toc { position: sticky; top: 14px; padding: 14px 12px 14px 16px; background: #fff; border: 1px solid #E6E0D3; border-radius: 18px; font-size: 15px; line-height: 1.35; max-height: calc(100vh - 28px); overflow: auto; }
        .lg-toc b { display: block; margin-bottom: 6px; font-size: 13px; color: #5E7069; } .lg-toc a { display: block; padding: 5px 0; color: #33443E; font-weight: 600; text-decoration: none; } .lg-toc a:hover { color: #00664C; text-decoration: underline; }
        .lg-doc { background: #fff; border: 1px solid #E6E0D3; border-radius: 22px; padding: 26px 34px 34px; box-shadow: 0 18px 40px rgba(20, 50, 70, .08); min-width: 0; }
        .lg-doc h2 { margin: 34px 0 8px; font-size: 22px; line-height: 1.25; letter-spacing: -.01em; scroll-margin-top: 16px; } .lg-doc > h2:first-child, .lg-doc > section:first-child h2 { margin-top: 0; }
        .lg-doc h3 { margin: 22px 0 6px; font-size: 18px; line-height: 1.3; }
        .lg-doc p { margin: 0 0 12px; max-width: 76ch; } .lg-doc ul, .lg-doc ol { margin: 0 0 14px; padding-left: 22px; max-width: 76ch; } .lg-doc li { margin-bottom: 7px; }
        .lg-foot { margin: 26px 0 0 !important; padding-top: 14px; border-top: 1px solid #E3E9E6; font-size: 15px; color: #4C5F58; }

        .lg-table { width: 100%; border-collapse: collapse; margin: 4px 0 18px; font-size: 15.5px; line-height: 1.45; } .lg-table th { text-align: left; font-size: 14px; color: #33443E; background: #F1F5F3; }
        .lg-table th, .lg-table td { padding: 10px 14px; vertical-align: top; border-bottom: 1px solid #E3E9E6; } .lg-table th:first-child { border-radius: 10px 0 0 10px; } .lg-table th:last-child { border-radius: 0 10px 10px 0; } .lg-table td:first-child { font-weight: 600; }
        .lg-table.is-rows th[scope=row] { width: 26%; font-size: 15.5px; background: none; color: #0F2A22; font-weight: 700; border-radius: 0; padding-left: 0; }

        .lg-short { margin: 0 0 8px; padding: 18px 22px 16px; border-radius: 18px; background: #E9F7F0; } .lg-short h2 { margin: 0 0 12px !important; font-size: 21px; }
        .lg-short ul { list-style: none; display: grid; grid-template-columns: 1fr 1fr; gap: 12px 26px; margin: 0; padding: 0; max-width: none; } .lg-short li { display: grid; grid-template-columns: 32px 1fr; gap: 8px; margin: 0; font-size: 16px; line-height: 1.45; font-weight: 500; } .lg-short li > span { font-size: 24px; line-height: 1.1; }
        .lg-short p { margin: 12px 0 0; font-size: 15px; color: #33564A; }

        @yield('style')
        .lg-btn { display: inline-flex; align-items: center; justify-content: center; min-height: 48px; padding: 0 24px; border: 0; border-radius: 14px; background: #00805F; color: #fff; font: 800 16px "Manrope", sans-serif; text-decoration: none; cursor: pointer; } .lg-btn:hover { background: #016950; }

        @media (max-width: 900px) { .lg-cols { grid-template-columns: minmax(0, 1fr); } .lg-toc { display: none; } }
        @media (max-width: 700px) {
            .lg-main { padding: 0 10px 40px; } .lg-doc { padding: 20px 16px 26px; border-radius: 18px; } .lg-short { padding: 16px; } .lg-short ul { grid-template-columns: minmax(0, 1fr); }
            .lg-print { display: none; } .lg-langs { margin-left: auto; }
            .lg-table, .lg-table tbody, .lg-table tr, .lg-table td, .lg-table th[scope=row] { display: block; width: auto !important; } .lg-table thead { display: none; } .lg-table tr { padding: 10px 0; border-bottom: 1px solid #DDE5E1; } .lg-table td, .lg-table th[scope=row] { padding: 3px 0 !important; border: 0; } .lg-table td[data-head]::before { content: attr(data-head) ': '; font-weight: 700; color: #4C5F58; } .lg-table td:first-child[data-head]::before { content: none; }
        }
        @page { margin: 16mm 15mm; }
        @media print {
            body { background: #fff; font-size: 10.5pt; line-height: 1.42; color: #000; } .lg-top, .lg-tabs, .lg-toc, .lg-noprint { display: none !important; } .lg-sky { padding: 0 0 4mm; background: none; } .lg-sky::after { display: none; } .lg-sky h1 { margin: 0; font-size: 18pt; color: #000; } .lg-lead { font-size: 11pt; color: #222; }
            .lg-main { margin: 0; padding: 0; max-width: none; } .lg-cols { display: block; } .lg-doc { border: 0; box-shadow: none; padding: 0; } .lg-doc h2 { font-size: 13pt; margin-top: 6mm; break-after: avoid; } .lg-doc h3 { font-size: 11.5pt; break-after: avoid; } .lg-doc p, .lg-doc ul, .lg-doc ol { max-width: none; } .lg-table { font-size: 9.5pt; } .lg-table th, .lg-table.is-rows th[scope=row] { font-size: 9.5pt; } .lg-table tr, .lg-doc li { break-inside: avoid; } .lg-table th, .lg-table td { padding: 1.6mm 2.5mm; } .lg-short { background: none; border: 1pt solid #BBB; } .lg-foot { font-size: 9pt; } a { color: #000; }
        }
    </style>
    @include('partials.icons')
</head>
<body>
<header class="lg-sky">
    <div class="lg-wrap">
        <div class="lg-top">
            <a href="{{ url('/') }}"><img src="{{ asset('asset/front/images/logo.svg') }}" alt="Zedville"></a>
            <button type="button" class="lg-print" onclick="window.print()">🖨️ {{ __('legal.print') }}</button>
            <nav class="lg-langs" aria-label="{{ __('legal.language') }}">
                @foreach (config('zedville.languages') as $code => $name)<a href="{{ \App\Support\Legal::url($page, $code, $contract) }}" lang="{{ $code }}" title="{{ $name }}" @if ($code === $language) aria-current="true" @endif>{{ strtoupper($code) }}</a>@endforeach
            </nav>
        </div>
        <h1>{{ $text['title'] }}</h1>
        <p class="lg-lead">{{ $text['lead'] }}</p>
    </div>
</header>
<main class="lg-main">
    <nav class="lg-tabs" aria-label="{{ __('legal.nav.label') }}">
        @foreach ($tabs as $tab)<a href="{{ \App\Support\Legal::url($tab, $language, $contract) }}" @if ($tab === $page) aria-current="page" @endif>{{ __("legal.nav.$tab") }}</a>@endforeach
    </nav>
    @includeWhen($page === 'contract' && $contract, 'legal._state')
    @php $toc = $page === 'contract' ? collect(\App\Support\Legal::clauses($language))->where(0, 'c')->mapWithKeys(fn ($line) => ['c' . $line[1] => $line[1] . '. ' . $line[2]])
        ->union(collect(['parties', 'processing', 'measures', 'subprocessors'])->mapWithKeys(fn ($key) => [$key => $text[$key]['title']])) : collect($sections)->map(fn ($section) => $section[0]); @endphp
    <div class="lg-cols {{ $toc->count() < 5 ? 'is-one' : '' }}">
        @if ($toc->count() >= 5)<nav class="lg-toc" aria-label="{{ __('legal.contents') }}"><b>{{ __('legal.contents') }}</b>@foreach ($toc as $id => $heading)<a href="#{{ $id }}">{{ $heading }}</a>@endforeach</nav>@endif
        <article class="lg-doc">
            @include("legal._$page")
            <p class="lg-foot">Zedville · {!! $h(__('legal.version')) !!}</p>
        </article>
    </div>
</main>
</body>
</html>
