@extends('layouts.profile')
@section('no_page_back', '1'){{-- has its own back link at the top --}}

@section('title', __('pisa.leaderboard_title'))

@push('styles')
    @include('education.pisa._styles')
    <style>
        .zp-podium { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; align-items: end; margin-bottom: 16px; }
        .zp-place { background: #fff; border: 1px solid var(--zp-line); border-radius: 20px; padding: 16px 12px; text-align: center; }
        .zp-place.is-1 { order: 2; padding-top: 26px; border-color: #F1E2B0; background: linear-gradient(180deg, #FFF8DF, #fff 70%); }
        .zp-place.is-2 { order: 1; }
        .zp-place.is-3 { order: 3; }
        .zp-place.is-you { box-shadow: 0 0 0 3px var(--zp-green); }
        .zp-medal { display: block; font-size: 40px; line-height: 1; margin-bottom: 6px; }
        .zp-place.is-1 .zp-medal { font-size: 52px; }
        .zp-place-name { display: block; font: 800 16px/1.3 "Manrope", sans-serif; overflow-wrap: anywhere; }
        .zp-place-score { display: block; margin-top: 4px; font: 800 24px "Manrope", sans-serif; color: var(--zp-deep); }
        .zp-rows { list-style: none; margin: 0; padding: 0; background: #fff; border: 1px solid var(--zp-line); border-radius: 20px; overflow: hidden; }
        .zp-rows li { display: flex; align-items: center; gap: 14px; padding: 12px 18px; font-size: 16px; }
        .zp-rows li + li { border-top: 1px solid #E6ECEA; }
        .zp-rows li.is-you { background: #F1FAF6; font-weight: 700; }
        .zp-rows .zp-pos { width: 32px; text-align: center; font-weight: 800; color: var(--zp-soft); }
        .zp-rows .zp-who { flex: 1; min-width: 0; overflow-wrap: anywhere; }
        .zp-rows .zp-pts { font-weight: 800; color: var(--zp-deep); }
        .zp-you { font-size: 13px; font-weight: 800; color: #fff; background: var(--zp-green); border-radius: 999px; padding: 2px 8px; margin-left: 6px; }
        .zp-board-note { margin: 12px 0 0; font-size: 15px; color: var(--zp-soft); text-align: center; }
        .zp-board-intro { background: #fff; border: 1px solid var(--zp-line); border-radius: 18px; padding: 14px 18px; margin-bottom: 16px; font-size: 16px; line-height: 1.5; color: var(--zp-muted); }
    </style>
@endpush

{{-- This month's PISA ranking at the student's school (PisaController::leaderboard): the top three on a podium, then
     everyone else; the student's own place stands out. --}}
@section('content')
<div class="zp" style="max-width: 760px">
    <a href="{{ route('pisa.index') }}" class="zvBackBtn zp-back items-center gap-2 py-2 px-4 text-sm">&larr; {{ __('pisa.title') }}</a>
    <h1 class="zp-section-title" style="font-size: 30px">🏆 {{ __('pisa.leaderboard_title') }}</h1>
    <p class="zp-board-intro">{{ __('pisa.leaderboard_explainer') }}</p>

    @if ($leaderboard->isEmpty())
        <p class="zp-empty">{{ __('pisa.no_one_played_yet') }}</p>
    @else
        @php $medals = ['🥇', '🥈', '🥉']; @endphp
        <div class="zp-podium">
            @foreach ($leaderboard->take(3) as $i => $row)
                @php $you = $row['student']->id === auth()->id(); @endphp
                <div class="zp-place is-{{ $i + 1 }} {{ $you ? 'is-you' : '' }}">
                    <span class="zp-medal" aria-hidden="true">{{ $medals[$i] }}</span>
                    <span class="zp-place-name">{{ $row['student']->display_name }}@if ($you)<span class="zp-you">{{ __('pisa.you') }}</span>@endif</span>
                    <span class="zp-place-score">{{ $row['total'] }}</span>
                    <span class="sr-only">{{ __('pisa.rank') }} {{ $i + 1 }}, {{ __('pisa.score') }} {{ $row['total'] }}</span>
                </div>
            @endforeach
        </div>

        @if ($leaderboard->count() > 3)
            <ol class="zp-rows" start="4">
                @foreach ($leaderboard->slice(3) as $i => $row)
                    @php $you = $row['student']->id === auth()->id(); @endphp
                    <li class="{{ $you ? 'is-you' : '' }}">
                        <span class="zp-pos">{{ $i + 1 }}</span>
                        <span class="zp-who">{{ $row['student']->display_name }}@if ($you)<span class="zp-you">{{ __('pisa.you') }}</span>@endif</span>
                        <span class="zp-pts">{{ $row['total'] }}</span>
                    </li>
                @endforeach
            </ol>
        @endif

        <p class="zp-board-note">{{ $myRank ? __('pisa.ranked_this_month', ['rank' => $myRank]) : __('pisa.join_leaderboard_hint') }}</p>
    @endif
</div>
@endsection
