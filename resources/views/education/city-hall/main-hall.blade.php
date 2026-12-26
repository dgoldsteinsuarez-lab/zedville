@extends('layouts.profile')

@section('title', 'Main Hall - Educational Finance Department')

@section('content')
@push('styles')
 @include('partials.fonts', ['of' => ['lora', 'dm-sans']])
  <link rel="stylesheet" href="{{ asset('libs/tabler/tabler-icons-2.47.0.min.css') }}">
  <style>
    :root {
      --gold: #B8860B;
      --gold-light: rgba(184,134,11,0.12);
      --gold-border: rgba(184,134,11,0.32);
      --blue: #185FA5;
      --blue-light: rgba(24,95,165,0.10);
      --blue-border: rgba(24,95,165,0.28);
      --green: #3B6D11;
      --red: #A32D2D;
      --purple: #534AB7;
      --glass: rgba(255,255,255,0.86);
      --shadow: 0 4px 24px rgba(0,0,0,0.12);
      --shadow-sm: 0 2px 10px rgba(0,0,0,0.08);
      --radius: 16px;
      --radius-sm: 10px;
    }

    

    .ch-layout {
      position: relative; z-index: 1;
      max-width: 1060px;
      margin: 0 auto;
      padding: 2rem 1.5rem 3rem;
      display: flex; flex-direction: column; gap: 1rem;
    }

    /* ── HEADER ── */
    .ch-header {
      background: var(--glass);
      backdrop-filter: blur(14px);
      -webkit-backdrop-filter: blur(14px);
      border: 0.5px solid var(--gold-border);
      border-radius: var(--radius);
      padding: 1rem 1.5rem 0.8rem;
      box-shadow: var(--shadow);
      animation: fadeUp 0.4s ease both;
    }
    .ch-header-top {
      display: flex; align-items: center; justify-content: space-between;
      margin-bottom: 0.7rem;
    }
    .ch-header-left { display: flex; align-items: center; gap: 14px; }
    .ch-seal {
      width: 50px; height: 50px; border-radius: 50%;
      background: var(--gold-light); border: 2px solid var(--gold-border);
      display: flex; align-items: center; justify-content: center; font-size: 22px; flex-shrink: 0;
    }
    .ch-city-name {
      font-family: 'Lora', serif; font-size: 22px; font-weight: 600; color: #2c2010;
    }
    .ch-city-sub { font-size: 12px; color: #7a6a50; margin-top: 2px; }
    .rename-btn {
      font-size: 12px; color: #a08040; background: none; border: none; cursor: pointer;
      display: inline-flex; align-items: center; gap: 3px;
      padding: 2px 7px; border-radius: 6px; transition: background 0.15s;
    }
    .rename-btn:hover { background: var(--gold-light); }
    .ch-mood-pill {
      display: flex; align-items: center; gap: 7px;
      padding: 6px 14px; border-radius: 20px;
      background: var(--m-bg, rgba(122,106,80,0.12)); border: 0.5px solid var(--m-line, rgba(122,106,80,0.30));
      text-decoration: none;
    }
    .mood-dot {
      width: 7px; height: 7px; border-radius: 50%; background: var(--m, #7a6a50);
      animation: moodpulse 3s ease-in-out infinite;
    }
    @keyframes moodpulse { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:0.6;transform:scale(1.3)} }
    .mood-txt { font-size: 12px; font-weight: 500; color: var(--m, #7a6a50); }
    .ch-quote-strip {
      border-top: 0.5px solid var(--gold-border); padding-top: 8px;
      display: flex; align-items: center; justify-content: space-between; gap: 12px;
    }
    .ch-quote-txt {
      font-family: 'Lora', serif; font-size: 12px; font-style: italic; color: #6b5a3a;
      padding-left: 12px; border-left: 2px solid var(--gold); flex: 1; line-height: 1.6;
    }
    .ch-quote-btn {
      font-size: 12px; font-weight: 500; color: var(--gold);
      background: var(--gold-light); border: 0.5px solid var(--gold-border);
      border-radius: 8px; padding: 4px 10px; cursor: pointer; white-space: nowrap;
      text-decoration: none; display: inline-flex; align-items: center; gap: 4px;
      transition: background 0.15s;
    }
    .ch-quote-btn:hover { background: rgba(184,134,11,0.22); }

    /* ── SALARY BANNER ── */
    .salary-bar {
      background: var(--glass);
      backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px);
      border: 0.5px solid var(--gold-border); border-radius: var(--radius-sm);
      padding: 9px 1.25rem;
      display: flex; align-items: center; justify-content: space-between;
      box-shadow: var(--shadow-sm);
      animation: fadeUp 0.4s 0.08s ease both;
    }
    .salary-lbl { font-size: 12px; color: #8a6a20; display: flex; align-items: center; gap: 6px; }
    .salary-val { font-family: 'Lora', serif; font-size: 17px; font-weight: 500; color: var(--gold); }

    /* ── ALERT STRIP ── */
    .alert-strip {
      background: rgba(24,95,165,0.11);
      backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);
      border: 0.5px solid rgba(24,95,165,0.28); border-radius: var(--radius-sm);
      padding: 8px 1rem;
      display: flex; align-items: center; gap: 10px;
      animation: fadeUp 0.4s 0.12s ease both;
    }
    .alert-dot { width: 7px; height: 7px; border-radius: 50%; background: var(--blue); flex-shrink: 0; }
    .alert-txt { font-size: 12px; color: #0e3d6e; flex: 1; line-height: 1.5; }
    .alert-link {
      font-size: 12px; font-weight: 500; color: var(--blue);
      white-space: nowrap; text-decoration: none;
      display: flex; align-items: center; gap: 3px;
    }

    /* ── MIDDLE ROW ── */
    .ch-mid-row {
      display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;
      animation: fadeUp 0.4s 0.18s ease both;
    }

    /* ── BULLETIN ── */
    .bulletin {
      background: var(--glass);
      backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px);
      border: 0.5px solid var(--gold-border); border-radius: var(--radius);
      padding: 1rem 1.25rem; box-shadow: var(--shadow); overflow: hidden;
      display: flex; flex-direction: column;
    }
    .bulletin-header {
      display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.85rem;
    }
    .panel-title { font-size: 13px; font-weight: 500; color: #2c2010; display: flex; align-items: center; gap: 6px; }
    .panel-title i { color: var(--gold); font-size: 15px; }
    .live-badge {
      display: flex; align-items: center; gap: 5px;
      padding: 3px 8px; border-radius: 10px;
      background: rgba(226,75,74,0.10); border: 0.5px solid rgba(226,75,74,0.25);
    }
    .live-dot-red { width: 6px; height: 6px; border-radius: 50%; background: #E24B4A; animation: livepulse 2s infinite; }
    @keyframes livepulse { 0%,100%{opacity:1} 50%{opacity:0.3} }
    .live-txt { font-size: 12px; font-weight: 500; color: #A32D2D; letter-spacing: 0.05em; text-transform: uppercase; }

    /* the slides share one cell, as tall as the longest one */
    .bulletin-viewport { display: grid; flex: 1; align-content: center; align-items: start; }
    .bslide { grid-area: 1 / 1; min-width: 0; opacity: 0; visibility: hidden; transition: opacity 0.7s ease, visibility 0.7s; }
    .bslide.active { opacity: 1; visibility: visible; }
    .slide-eyebrow { font-size: 12px; font-weight: 500; text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 5px; }
    .slide-headline { font-family: 'Lora', serif; font-size: 18px; font-weight: 500; color: #2c2010; line-height: 1.4; margin-bottom: 8px; }
    .slide-body { font-size: 14px; color: #6b5a3a; line-height: 1.5; }
    .stat-row { display: flex; gap: 8px; margin-top: 14px; }
    .stat-chip { flex: 1; min-width: 0; border-radius: 8px; padding: 9px 11px; }
    .stat-chip-lbl { font-size: 12px; font-weight: 500; margin-bottom: 2px; }
    .stat-chip-val { font-size: 18px; line-height: 26px; font-weight: 600; }
    .stat-chip-sub { font-size: 12px; line-height: 16px; color: #6b5a3a; }
    .slide-note { font-size: 12px; line-height: 16px; color: #7a6a50; margin-top: 8px; }
    .sc-blue   { background: rgba(24,95,165,0.10);  } .sc-blue   .stat-chip-lbl,.sc-blue   .stat-chip-val { color: var(--blue);   }
    .sc-green  { background: rgba(59,109,17,0.10);  } .sc-green  .stat-chip-lbl,.sc-green  .stat-chip-val { color: var(--green);  }
    .sc-amber  { background: rgba(184,134,11,0.10); } .sc-amber  .stat-chip-lbl,.sc-amber  .stat-chip-val { color: var(--gold);   }
    .sc-red    { background: rgba(163,45,45,0.10);  } .sc-red    .stat-chip-lbl,.sc-red    .stat-chip-val { color: var(--red);    }
    .sc-purple { background: rgba(83,74,183,0.10);  } .sc-purple .stat-chip-lbl,.sc-purple .stat-chip-val { color: var(--purple); }
    .sc-teal   { background: rgba(15,110,86,0.10);  } .sc-teal   .stat-chip-lbl,.sc-teal   .stat-chip-val { color: #0F6E56;       }

    .progress-dots { display: flex; gap: 5px; justify-content: center; margin-top: 0.75rem; }
    .pdot {
      width: 5px; height: 5px; border-radius: 50%;
      background: rgba(184,134,11,0.25); cursor: pointer;
      transition: background 0.3s; border: none; padding: 0;
    }
    .pdot.on { background: var(--gold); }

    /* ── CITY MOOD ── */
    .mood-card {
      background: var(--glass);
      backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px);
      border: 0.5px solid rgba(59,109,17,0.25); border-radius: var(--radius);
      padding: 1rem 1.25rem; box-shadow: var(--shadow);
      cursor: pointer; text-decoration: none; display: block;
      transition: border-color 0.2s;
    }
    .mood-card:hover { border-color: rgba(59,109,17,0.5); }
    .mood-card-top { display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.85rem; }
    .mood-see { font-size: 12px; color: var(--blue); display: flex; align-items: center; gap: 3px; }
    .quadrants { display: grid; grid-template-columns: 1fr 1fr; gap: 6px; }
    .quad { border-radius: 8px; padding: 10px 12px; }
    /* name, then the big share, then what it means - one under the other, not run together */
    .quad-name, .quad-pct, .quad-sub { display: block; }
    /* the colours of the Mood Meter, as on the City Mood page */
    .m-hc { --m: #b45309; --m-bg: rgba(217,119,6,0.12);  --m-line: rgba(217,119,6,0.35); }
    .m-hu { --m: #b91c1c; --m-bg: rgba(220,38,38,0.09);  --m-line: rgba(220,38,38,0.30); }
    .m-lc { --m: #0f766e; --m-bg: rgba(26,170,142,0.12); --m-line: rgba(26,170,142,0.35); }
    .m-lu { --m: #1d4ed8; --m-bg: rgba(37,99,235,0.09);  --m-line: rgba(37,99,235,0.30); }
    .quad { background: var(--m-bg); color: var(--m); }
    .quad.none { opacity: 0.75; }
    .mood-top { display: flex; align-items: center; gap: 10px; margin-bottom: 10px; }
    .mood-top b { display: block; font-size: 20px; line-height: 26px; font-weight: 600; color: var(--m); }
    .mood-top small { display: block; font-size: 12px; line-height: 16px; color: #7a6a50; }
    .mood-none { margin: 6px 0 10px; font-size: 14px; line-height: 20px; color: #7a6a50; }
    .quad-name { font-size: 12px; line-height: 16px; font-weight: 600; }
    .quad-pct  { font-size: 20px; line-height: 26px; font-weight: 600; }
    .quad-sub  { font-size: 12px; line-height: 16px; }
    .mood-footer { margin-top: 8px; font-size: 12px; color: #7a6a50; display: flex; justify-content: space-between; align-items: center; }

    /* ── ROOM DOORS ── */
    .ch-doors { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; animation: fadeUp 0.4s 0.26s ease both; }
    .door-btn {
      display: flex; align-items: center; gap: 14px;
      background: var(--glass);
      backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px);
      border: 0.5px solid var(--gold-border); border-radius: var(--radius);
      padding: 1rem 1.25rem; cursor: pointer; text-decoration: none;
      box-shadow: var(--shadow); transition: transform 0.18s, border-color 0.18s, box-shadow 0.18s;
    }
    .door-btn:hover { transform: translateY(-2px); border-color: rgba(184,134,11,0.55); box-shadow: 0 8px 30px rgba(0,0,0,0.15); }
    .door-icon { width: 46px; height: 46px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0; }
    .di-blue   { background: var(--blue-light);  color: var(--blue);   }
    .di-teal   { background: rgba(15,110,86,0.12); color: #0F6E56; }
    .door-info { flex: 1; }
    .door-name { font-family: 'Lora', serif; font-size: 15px; font-weight: 600; color: #2c2010; margin-bottom: 3px; }
    .door-desc { font-size: 12px; color: #7a6a50; line-height: 1.4; }
    .door-badge { font-size: 12px; font-weight: 500; padding: 2px 8px; border-radius: 10px; margin-top: 6px; display: inline-block; }
    .db-blue { background: var(--blue-light); color: var(--blue); }
    .db-teal { background: rgba(15,110,86,0.12); color: #0F6E56; }
    .door-arrow { font-size: 18px; color: rgba(184,134,11,0.45); }

    @keyframes fadeUp { from{opacity:0;transform:translateY(16px)} to{opacity:1;transform:translateY(0)} }

    @media (max-width: 700px) {
      .ch-mid-row, .ch-doors { grid-template-columns: 1fr; }
      .ch-header-top { flex-direction: column; align-items: flex-start; gap: 8px; }
      .salary-val { font-size: 15px; white-space: nowrap; }
      .alert-strip { flex-wrap: wrap; }
      .alert-txt { flex: 1 1 80%; }
      .alert-link { margin-left: 17px; }
      /* a figure per line: three amounts don't fit side by side */
      .stat-row { flex-direction: column; gap: 6px; }
      .stat-chip { display: flex; flex-wrap: wrap; align-items: baseline; justify-content: space-between; column-gap: 10px; padding: 6px 11px; }
      .stat-chip-sub { flex-basis: 100%; }
    }

    /* ── WELCOME OVERLAY ── */
    .welcome-overlay {
      display: none; position: fixed; inset: 0; z-index: 200; pointer-events: none;
    }
    .welcome-overlay.show { display: block; }

    .receptionist-area {
      position: fixed; bottom: 0; left: 15%;
      display: flex; flex-direction: column; align-items: flex-start;
      pointer-events: auto;
      animation: receptionistIn 0.5s 0.3s ease both;
    }
    @keyframes receptionistIn {
      from { opacity:0; transform:translateY(20px); }
      to   { opacity:1; transform:translateY(0); }
    }

    .speech-bubble {
      background: white;
      border: 2px solid rgba(184,134,11,0.35);
      border-radius: 16px;
      padding: 1rem 1.15rem;
      box-shadow: 0 8px 32px rgba(0,0,0,0.18);
      position: relative;
      width: 336px;
      margin-left: 20px;
      margin-bottom: 6px;
      animation: bubbleIn 0.4s 0.7s cubic-bezier(.4,0,.2,1) both;
    }
    @keyframes bubbleIn {
      from { opacity:0; transform:scale(0.88) translateY(10px); }
      to   { opacity:1; transform:scale(1) translateY(0); }
    }
    .speech-bubble::after {
      content:''; position:absolute; bottom:-11px; left:24px;
      border-left:11px solid transparent; border-right:11px solid transparent;
      border-top:11px solid white;
    }
    .speech-bubble::before {
      content:''; position:absolute; bottom:-14px; left:22px;
      border-left:13px solid transparent; border-right:13px solid transparent;
      border-top:13px solid rgba(184,134,11,0.35);
    }
    .bubble-greeting {
      font-size:12px; font-weight:500; color:#B8860B;
      text-transform:uppercase; letter-spacing:0.08em; margin-bottom:5px;
    }
    .bubble-text { font-size:13px; color:#3a2e1a; line-height:1.6; margin-bottom:0.8rem; }
    .bubble-items { display:flex; flex-direction:column; gap:6px; margin-bottom:0.8rem; }
    .bubble-item  { display:flex; align-items:center; gap:8px; font-size:12px; color:#3a2e1a; }
    .bicon { width:24px; height:24px; border-radius:6px; flex-shrink:0; display:flex; align-items:center; justify-content:center; font-size:13px; }
    .bicon-blue   { background:rgba(24,95,165,0.10);  color:#185FA5; }
    .bicon-purple { background:rgba(83,74,183,0.10);  color:#534AB7; }
    .bicon-teal   { background:rgba(15,110,86,0.10);  color:#0F6E56; }
    .bicon-gold   { background:rgba(184,134,11,0.10); color:#B8860B; }
    .bicon-green  { background:rgba(59,109,17,0.10);  color:#3B6D11; }
    .bubble-actions { display:flex; flex-wrap:wrap; gap:7px; }
    .bubble-btn-ok {
      flex:1 1 auto; max-width:100%; padding:8px 13px; border-radius:8px; cursor:pointer;
      font-family:'DM Sans',sans-serif; font-size:12.5px; font-weight:600;
      background:rgba(184,134,11,0.14); color:#7A5700;
      border:0.5px solid rgba(184,134,11,0.30); transition:background 0.15s;
    }
    .bubble-btn-ok:hover { background:rgba(184,134,11,0.20); }
    .bubble-btn-hide {
      flex:1 1 auto; padding:8px 11px; border-radius:8px; cursor:pointer;
      font-family:'DM Sans',sans-serif; font-size:12.5px; color:#6B5F47;
      background:transparent; border:0.5px solid rgba(0,0,0,0.10); max-width:100%;
    }
    .bubble-btn-hide:hover { background:rgba(0,0,0,0.05); }

    .receptionist-avatar {
      width:58px; height:58px; border-radius:50%;
      background:white; border:2px solid rgba(184,134,11,0.35);
      box-shadow:0 4px 16px rgba(0,0,0,0.15);
      display:flex; align-items:center; justify-content:center;
      font-size:28px; cursor:pointer; transition:transform 0.15s;
      margin-left:26px;
    }
    .receptionist-avatar:hover { transform:scale(1.08); }
    .receptionist-hint {
      font-size:12px; line-height:1.3; color:#7a6a45;
      margin-top:4px; margin-bottom:14px; width:110px; text-align:center;
    }
    /* no free margin beside the page (phones, open sidebar): the picture alone, in the right corner */
    .receptionist-area.narrow { left:auto; right:10px; align-items:flex-end; }
    .receptionist-area.narrow .receptionist-hint { display:none; }
    .receptionist-area.narrow .receptionist-avatar { margin:0 0 12px; width:50px; height:50px; font-size:24px; }
    .receptionist-area.narrow .speech-bubble { margin-left:0; max-width:calc(100vw - 24px); }
    .receptionist-area.narrow .speech-bubble::after { left:auto; right:14px; }
    .receptionist-area.narrow .speech-bubble::before { left:auto; right:12px; }
  </style>  
@endpush
<div class="ch-layout">

  <!-- HEADER -->
  <div class="ch-header">
    <div class="ch-header-top">
      <div class="ch-header-left">
        <div class="ch-seal">🏛️</div>
        <div>
          <div style="display:flex;align-items:center;gap:8px;">
            <span class="ch-city-name">{{ $cityName }}</span>
            <button class="rename-btn" onclick="location.href='{{ route('education.civic-chamber') }}?topic=city-name'">
              <i class="ti ti-pencil" style="font-size:12px;" aria-hidden="true"></i> {{ __('cityhall.propose_rename') }}
            </button>
          </div>
          <!-- <div class="ch-city-sub">City Hall · Gran Canaria</div> -->
        </div>
      </div>
      <a href="{{ url('city-mood') }}" class="ch-mood-pill{{ $cityMood ? ' m-' . strtolower($cityMood['corner'] ?? 'lc') : '' }}">
        <div class="mood-dot"></div>
        <span class="mood-txt">{{ $cityMood ? __('cityhall.city_mood_pill', ['mood' => \App\Services\CityMood::name($cityMood['dominantMood'])]) : __('cityhall.city_mood') }}</span>
      </a>
    </div>
    <div class="ch-quote-strip">
      <span class="ch-quote-txt">"{{ $cityQuote ?? __('cityhall.default_quote') }}"</span>
      <a href="{{ route('education.civic-chamber') }}?topic=city-quote" class="ch-quote-btn">
        <i class="ti ti-pencil" style="font-size:12px;" aria-hidden="true"></i> {{ __('cityhall.change_quote') }}
      </a>
    </div>
  </div>

  <!-- SALARY BANNER -->
  <div class="salary-bar">
    <span class="salary-lbl">
      <i class="ti ti-report-money" style="font-size:15px;" aria-hidden="true"></i>
      {{ __('cityhall.current_salary') }}
    </span>
    <span class="salary-val">{{ __('cityhall.per_month', ['amount' => zeds($bulletin['salary'])]) }}</span>
  </div>

  {{-- ALERT STRIP: what waits for the student in the Civic Chamber (App\Services\CityBulletin::agenda) --}}
  @if ($agenda['count'])
    @php
        $alerts = array_filter([
            $agenda['referendums']->isNotEmpty() ? __('cityhall.alert_referendum', ['title' => $agenda['referendums']->first()]) : null,
            $agenda['petitions']->isNotEmpty() ? __('cityhall.alert_petition', ['title' => \Illuminate\Support\Str::limit($agenda['petitions']->first(), 90)]) : null,
        ]);
        $more = $agenda['count'] - count($alerts);
    @endphp
    <div class="alert-strip">
      <div class="alert-dot"></div>
      <span class="alert-txt">{{ implode(' · ', $alerts) }}@if ($more > 0) · {{ __('cityhall.alert_more', ['count' => $more]) }}@endif</span>
      <a href="{{ route('education.civic-chamber') }}" class="alert-link">
        {{ __('cityhall.see_all') }} <i class="ti ti-arrow-right" style="font-size:12px;" aria-hidden="true"></i>
      </a>
    </div>
  @endif

  <!-- MIDDLE ROW -->
  <div class="ch-mid-row"@if (!$asksMood) style="grid-template-columns: 1fr"@endif>

    @include('education.city-hall._bulletin')

    {{-- CITY MOOD: this month's check-ins of the student's city, the same sums as the City Mood page (App\Services\CityMood) --}}
    @if ($asksMood)
    <a href="{{ url('city-mood') }}" class="mood-card">
      <div class="mood-card-top">
        <span class="panel-title">
          <i class="ti ti-heart" style="color:#0F6E56;font-size:15px;" aria-hidden="true"></i> {{ __('cityhall.city_mood') }} · {{ \Illuminate\Support\Str::ucfirst(now()->locale(app()->getLocale())->isoFormat('MMMM')) }}
        </span>
      </div>
      @if ($cityMood)
        <div class="mood-top m-{{ strtolower($cityMood['corner'] ?? 'lc') }}">
          <x-mood-face :mood="$cityMood['dominantMood']" :size="52" />
          <span>
            <b>{{ \App\Services\CityMood::name($cityMood['dominantMood']) }}</b>
            <small>{{ trans_choice('cityhall.mood_checkins', $cityMood['totalLogs']) }} · {{ trans_choice('cityhall.mood_students', $cityMood['students']) }}</small>
          </span>
        </div>
        <div class="quadrants">
          @foreach (['HC' => ['excited', 'happy', 'high_energy_comfortable'], 'HU' => ['nervous', 'angry', 'high_energy_uncomfortable'], 'LC' => ['calm', 'content', 'low_energy_comfortable'], 'LU' => ['sad', 'lonely', 'low_energy_uncomfortable']] as $corner => [$one, $two, $sub])
            <div class="quad m-{{ strtolower($corner) }}{{ $cityMood['corners'][$corner] ? '' : ' none' }}">
              <span class="quad-name">{{ \App\Services\CityMood::name($one) }} · {{ \App\Services\CityMood::name($two) }}</span>
              <span class="quad-pct">{{ $cityMood['corners'][$corner] }}%</span>
              <span class="quad-sub">{{ __('cityhall.' . $sub) }}</span>
            </div>
          @endforeach
        </div>
      @else
        <p class="mood-none">{{ __('cityhall.mood_none') }}</p>
      @endif
      <div class="mood-footer">
        <span class="mood-see">{{ __('cityhall.see_city_mood') }} <i class="ti ti-arrow-right" style="font-size:12px;" aria-hidden="true"></i></span>
      </div>
    </a>
    @endif

  </div><!-- /ch-mid-row -->

  <!-- ROOM DOORS -->
  <div class="ch-doors">

    <a href="{{ route('education.civic-chamber') }}" class="door-btn">
      <div class="door-icon di-blue">
        <i class="ti ti-checkup-list" aria-hidden="true"></i>
      </div>
      <div class="door-info">
        <div class="door-name">{{ __('cityhall.civic_chamber') }}</div>
        <div class="door-desc">{{ __('cityhall.civic_chamber_desc') }}</div>
        @if ($agenda['count'])
          <span class="door-badge db-blue">{{ trans_choice('cityhall.items_need_attention', $agenda['count']) }}</span>
        @endif
      </div>
      <span class="door-arrow"><i class="ti ti-arrow-right" aria-hidden="true"></i></span>
    </a>

    <a href="{{ route('education.well-being-room') }}" class="door-btn">
      <div class="door-icon di-teal">
        <i class="ti ti-heart" aria-hidden="true"></i>
      </div>
      <div class="door-info">
        <div class="door-name">{{ __('cityhall.wellbeing_room') }}</div>
        <div class="door-desc">{{ __('cityhall.wellbeing_desc') }}</div>
        @if ($newPosts)
          <span class="door-badge db-teal">{{ trans_choice('cityhall.new_posts', $newPosts) }}</span>
        @endif
      </div>
      <span class="door-arrow"><i class="ti ti-arrow-right" aria-hidden="true"></i></span>
    </a>

  </div><!-- /ch-doors -->


<!-- ── WELCOME OVERLAY ── -->
<!-- Shows on first visit, dismissed by student, stored in localStorage -->
<!-- IT TEAM: optionally use DB flag instead of localStorage to track per-student -->
<div class="welcome-overlay" id="welcomeOverlay">
  <div class="receptionist-area" id="receptionistArea">

    <!-- Speech bubble — shown on first visit -->
    <div class="speech-bubble" id="speechBubble">
      <div class="bubble-greeting">{{ __('cityhall.welcome') }}</div>
      <div class="bubble-text">{{ __('cityhall.welcome_text') }}</div>
      <div class="bubble-items">
        <div class="bubble-item">
          <span class="bicon bicon-blue"><i class="ti ti-checkup-list" aria-hidden="true"></i></span>
          <span>{!! __('cityhall.bubble_vote') !!}</span>
        </div>
        <div class="bubble-item">
          <span class="bicon bicon-purple"><i class="ti ti-writing" aria-hidden="true"></i></span>
          <span>{!! __('cityhall.bubble_petition') !!}</span>
        </div>
        <div class="bubble-item">
          <span class="bicon bicon-teal"><i class="ti ti-heart" aria-hidden="true"></i></span>
          <span>{!! __('cityhall.bubble_read') !!}</span>
        </div>
        <div class="bubble-item">
          <span class="bicon bicon-gold"><i class="ti ti-chart-bar" aria-hidden="true"></i></span>
          <span>{!! __('cityhall.bubble_follow') !!}</span>
        </div>
        @if ($asksMood)
        <div class="bubble-item">
          <span class="bicon bicon-green"><i class="ti ti-mood-smile" aria-hidden="true"></i></span>
          <span>{!! __('cityhall.bubble_see') !!}</span>
        </div>
        @endif
      </div>
      <div class="bubble-actions">
        <button class="bubble-btn-ok" onclick="closeBubble(false)">
          {{ __('cityhall.got_it') }}
        </button>
        <button class="bubble-btn-hide" onclick="closeBubble(true)">
          {{ __('cityhall.dont_show_again') }}
        </button>
      </div>
    </div>

    <!-- Avatar — always visible, click to reopen bubble -->
    <div class="receptionist-avatar" id="receptionistAvatar"
      onclick="toggleBubble()" title="{{ __('cityhall.click_for_help') }}">
      👩‍💼
    </div>
    <div class="receptionist-hint" id="avatarHint">{{ __('cityhall.click_for_help') }}</div>

  </div>
</div>

</div><!-- /ch-layout -->

<script>
  // ── BULLETIN AUTO-SCROLL ──
  const BULLETIN_TOTAL = document.querySelectorAll('#bulletinDots .pdot').length;
  const BULLETIN_PAUSE = 8000; // time to read a slide
  let bulletinCurrent = 0;

  function bulletinGoTo(n) {
    document.getElementById('bslide-' + bulletinCurrent).classList.remove('active');
    document.querySelectorAll('#bulletinDots .pdot')[bulletinCurrent].classList.remove('on');
    bulletinCurrent = n;
    document.getElementById('bslide-' + bulletinCurrent).classList.add('active');
    document.querySelectorAll('#bulletinDots .pdot')[bulletinCurrent].classList.add('on');
  }

  let bulletinTimer = setInterval(() => bulletinGoTo((bulletinCurrent + 1) % BULLETIN_TOTAL), BULLETIN_PAUSE);
  document.getElementById('bulletinBox').addEventListener('mouseenter', () => clearInterval(bulletinTimer));
  document.getElementById('bulletinBox').addEventListener('mouseleave', () => {
    bulletinTimer = setInterval(() => bulletinGoTo((bulletinCurrent + 1) % BULLETIN_TOTAL), BULLETIN_PAUSE);
  });

  // ── WELCOME BUBBLE ──
  // IT TEAM: replace localStorage key with student-specific DB flag if preferred
  // Key format: zedville_cityhall_welcome_{studentId}
  // For now uses localStorage so no DB change needed

  const WELCOME_KEY = 'zedville_cityhall_welcome';

  function initWelcome() {
    const dismissed = localStorage.getItem(WELCOME_KEY);
    const overlay   = document.getElementById('welcomeOverlay');
    const bubble    = document.getElementById('speechBubble');
    const hint      = document.getElementById('avatarHint');

    // Always show the overlay (avatar is always visible)
    overlay.classList.add('show');

    if (dismissed === 'permanent') {
      // Permanently dismissed — hide bubble, show only avatar
      bubble.style.display = 'none';
      hint.textContent = @json(__('cityhall.ask_me_anything'));
    } else if (dismissed === 'session') {
      // Dismissed this session — hide bubble on reload
      bubble.style.display = 'none';
    }
    // else: first visit — show bubble (default)
  }

  function closeBubble(permanent) {
    const bubble = document.getElementById('speechBubble');
    const hint   = document.getElementById('avatarHint');
    bubble.style.animation = 'none';
    bubble.style.opacity   = '0';
    bubble.style.transform = 'scale(0.88) translateY(10px)';
    bubble.style.transition = 'all 0.25s ease';
    setTimeout(() => {
      bubble.style.display = 'none';
      hint.textContent = @json(__('cityhall.ask_me_anything'));
    }, 250);
    localStorage.setItem(WELCOME_KEY, permanent ? 'permanent' : 'session');
  }

  function toggleBubble() {
    const bubble = document.getElementById('speechBubble');
    const hint   = document.getElementById('avatarHint');
    if (bubble.style.display === 'none' || bubble.style.display === '') {
      bubble.style.display = 'block';
      bubble.style.opacity = '0';
      bubble.style.transform = 'scale(0.88) translateY(10px)';
      bubble.style.transition = 'all 0.3s cubic-bezier(.4,0,.2,1)';
      requestAnimationFrame(() => {
        bubble.style.opacity   = '1';
        bubble.style.transform = 'scale(1) translateY(0)';
      });
      hint.textContent = @json(__('cityhall.click_for_help'));
      // Remove permanent dismissal so they can read again
      if (localStorage.getItem(WELCOME_KEY) !== 'permanent') return;
      localStorage.removeItem(WELCOME_KEY);
    } else {
      closeBubble(false);
    }
  }

  // the helper waits in the free margin beside the page, so that it doesn't cover the bulletin
  function placeHelper() {
    const area = document.querySelector('.receptionist-area');
    const page = document.querySelector('.ch-header');
    const from = document.querySelector('.ch-layout').parentElement.getBoundingClientRect().left;
    const margin = page.getBoundingClientRect().left - from;
    area.classList.toggle('narrow', margin < 112);
    area.style.left = margin < 112 ? '' : (from + margin / 2 - 55) + 'px';
  }
  new ResizeObserver(placeHelper).observe(document.querySelector('.ch-layout').parentElement);
  window.addEventListener('resize', placeHelper);

  // Init on load
  placeHelper();
  initWelcome();

</script>
@endsection