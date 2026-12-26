@extends('layouts.profile')

@section('title', __('pisa_rounds.title'))
@section('no_page_back', '1'){{-- has its own back link at the top --}}

{{-- The PISA practice by topic (Student\PisaController::rounds, App\Support\PisaRounds): the rounds in four columns, all
     on one screen, with the PISA level of each one's two cases, what the student has done and what their class has. --}}
@section('content')
@include('partials.story')
@include('education.pisa._styles')
<div class="st zr">
    <section class="st-part">
        <div class="zr-head">
            <div><h1 class="st-h">{{ __('pisa_rounds.title') }}</h1><p class="st-p">{{ __('pisa_rounds.lead') }} <span>{{ __('pisa_rounds.numbers') }}</span></p></div>
            <a class="st-btn st-btn--soft" href="{{ route('pisa.index') }}">← {{ __('pisa.title') }}</a>
        </div>
        <div class="zr-groups">
            @foreach ($groups as $group => $rounds)
                <div class="zr-group">
                    <h2>{{ __('pisa_rounds.groups.' . $group) }}</h2>
                    @foreach ($rounds as $round)
                        @php
                            $did = min(count($round->state->pieces), $round->one->needs);
                            $mine = $round->state->position && !$round->state->done;
                        @endphp
                        <a @class(['zr-round', 'is-done' => $did >= $round->one->needs, 'is-mine' => $mine]) href="{{ route('pisa.round', $round->key) }}"
                            @if ($mine) title="{{ __('learning.yours') }} · {{ __('learning.until', ['date' => $round->state->until->locale(app()->getLocale())->isoFormat('D MMM')]) }}" @endif>
                            <img src="{{ $round->one->picture }}" alt="">
                            <b>{{ \App\Support\Hybrid::side(\App\Support\Learning::name($round->one->key), 'target') }}</b>
                            <span>
                                @if ($did >= $round->one->needs)<em>✓</em>@elseif ($did)<em>{{ $did }}/{{ $round->one->needs }}</em>@endif
                                @foreach ($round->levels as $level)<i class="zp-l{{ $level === '<1' ? 1 : (int) $level + 1 }}">{{ $level }}</i>@endforeach
                            </span>
                        </a>
                    @endforeach
                </div>
            @endforeach
        </div>
    </section>
</div>
<style>
    .st.zr .st-part { justify-content: flex-start; min-height: 0; padding: 2px 0 4px; } .zr-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 20px; } .st.zr .st-h { margin-bottom: 2px; font-size: 30px; } .st.zr .st-p { max-width: none; margin-bottom: 12px; font-size: 16px; } .st.zr .st-p span { color: #5E7069; } .zr-head .st-btn { flex: none; padding: 9px 16px; font-size: 15px; }
    .zr-groups { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; align-items: start; } .zr-group { display: flex; flex-direction: column; gap: 8px; } .st .zr-group h2 { margin: 0; font: 800 18px/1.25 "Manrope", "Open Sans", sans-serif; color: #0F2A22; text-transform: none; }
    .zr-round { display: grid; grid-template-columns: 42px minmax(0, 1fr) auto; gap: 10px; align-items: center; min-height: 64px; padding: 8px 12px; border: 2px solid #DCE8E4; border-radius: 18px; background: linear-gradient(160deg, #F3FAFF, #F2FBF6); color: #33443E; transition: transform .15s, border-color .15s, box-shadow .15s; } .zr-round:hover, .zr-round:focus-visible { transform: translateY(-2px); border-color: #00A47D; box-shadow: 0 16px 28px -22px rgba(15, 42, 34, .7); }
    .zr-round img { width: 42px; height: 42px; object-fit: contain; } .zr-round b { font: 800 15px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; hyphens: auto; } .zr-round span { display: flex; gap: 4px; align-items: center; }
    .zr-round i { display: grid; place-items: center; min-width: 26px; height: 26px; padding: 0 4px; border-radius: 9px; background: var(--zp-lv); color: var(--zp-lv-ink); font: 800 13px/1 "Manrope", "Open Sans", sans-serif; } .zr-round em { font: 800 14px/1 "Manrope", "Open Sans", sans-serif; color: #12507F; }
    .zr-round.is-done { background: #EAF9F3; border-color: #9BDCC6; } .zr-round.is-done em { color: #016950; } .zr-round.is-mine { background: linear-gradient(160deg, #FFF9E9, #FFFDF6); border-color: #F2B844; }
    @media (max-width: 1100px) { .zr-groups { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 620px) { .zr-groups { grid-template-columns: 1fr; } .zr-head { flex-direction: column-reverse; gap: 8px; } }
</style>
@endsection
