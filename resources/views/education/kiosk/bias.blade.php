@extends('layouts.profile')

@section('title', \App\Support\Learning::name($one->key))
@section('no_page_back', '1')

{{-- «Is there a bias?» (Student\KioskController::play): four short stories. Does it lean to one side? With which trick, out of
     three? Then the whole picture: the figures that were missing, and the story told without the trick. --}}
@section('content')
@include('partials.story')
@php
    use App\Support\Kiosk;
    $k = fn ($key, $with = []) => __('kiosk.' . $key, $with);
    $paper = fn ($key) => __('kiosk.papers.' . $key);
@endphp
<div @class(['st zy', 'is-hybrid' => \App\Support\Hybrid::on()]) x-data="zyKiosk({ stories: @js(array_values(array_map(fn ($story) => [$story->key, $story->trick], $stories))) })">
    @include('education.holistonomy._shell', ['back' => [route('kiosk.index'), $k('name')]])
    @include('education.kiosk._page')
    @foreach ($stories as $story)
        <div class="zy-desk" x-show="at === {{ $loop->index }}" @if (!$loop->first) x-cloak @endif>
            <article class="zy-clip" :class="step === 'told' && 'is-told'">
                <p class="zy-mast"><span>{{ $loop->iteration }}/{{ count($stories) }}</span><span class="zy-paper is-{{ $story->paper }}" x-show="step === 'told'" x-cloak>{{ $paper($story->paper) }}</span></p>
                <h2>{!! Kiosk::marked($story->head) !!}</h2>
                @foreach ($story->lines as $line)<p>{!! Kiosk::marked($line) !!}</p>@endforeach
                @if ($story->cut)@include('education.kiosk._bars', ['title' => $k('cut_chart'), 'bars' => $story->cut, 'floor' => $story->floor])@endif
            </article>
            <template x-if="at === {{ $loop->index }}">
            <div class="zy-side" id="zy-now" tabindex="-1" aria-live="polite">
                <div x-show="step === 'ask'">
                    <h2 class="st-h">{{ $k('ask') }}</h2>
                    <p class="st-p">{{ $k('bias_is') }}</p>
                    <div class="zy-picks">
                        <button type="button" class="st-choice" @click="judge(true)"><x-icon3d e="🔎" /><span>{{ $k('yes') }}</span></button>
                        <button type="button" class="st-choice" @click="judge(false)"><x-icon3d e="⚖️" /><span>{{ $k('no') }}</span></button>
                    </div>
                </div>
                @if ($story->trick)
                    <div x-show="step === 'which'" x-cloak>
                        <p class="zy-said" :class="!first && 'is-not'"><span x-show="first">{{ $k('right') }}</span><span x-show="!first">{{ $k('wrong_biased') }}</span></p>
                        <h2 class="st-h">{{ $k('which') }}</h2>
                        <div class="zy-picks">
                            @foreach ($story->options as $option)
                                <button type="button" class="st-choice" @click="name('{{ $option }}')"><span>{{ $k("tricks.$option.name") }}@if ($help)<small>{{ $k("tricks.$option.ask") }}</small>@endif</span></button>
                            @endforeach
                        </div>
                    </div>
                @endif
                <div x-show="step === 'told'" x-cloak class="zy-told">
                    @if ($story->trick)
                        <p class="zy-said" :class="trick !== '{{ $story->trick }}' && 'is-not'"><span><span x-show="trick === '{{ $story->trick }}'">{{ $k('trick_right') }}</span><span x-show="trick !== '{{ $story->trick }}'">{{ $k('trick_wrong') }}</span></span></p>
                        <h2 class="st-h">{{ $k("tricks.$story->trick.name") }}</h2>
                        <p class="st-p">{{ $story->why }}</p>
                        @if ($story->bars)@include('education.kiosk._bars', ['title' => $story->title, 'bars' => $story->bars, 'floor' => null])@endif
                        <p class="zy-fair"><small>{{ $k('fairly') }}</small><b>{{ $story->fair }}</b></p>
                    @else
                        <p class="zy-said" :class="!first && 'is-not'"><span x-show="first">{{ $k('right') }}</span><span x-show="!first">{{ $k('wrong_fair') }}</span></p>
                        <h2 class="st-h">{{ $story->why }}</h2>
                        <p class="st-p">{{ $k('from', ['paper' => fn ($locale) => __('kiosk.papers.' . $story->paper, [], $locale)]) }}</p>
                    @endif
                    <div class="zy-go"><button type="button" class="st-btn" @click="next()">{{ $k($loop->last ? 'finish' : 'next') }} →</button></div>
                </div>
            </div>
            </template>
        </div>
    @endforeach
    @php $asks = Kiosk::tricksOf($activity); @endphp
    @include('education.kiosk._end', ['index' => count($stories)])
</div>
<style>
    .zy-chart { margin: 0 0 14px; } .zy-chart figcaption { margin-bottom: 4px; font: 700 15px/1.3 "Open Sans", sans-serif; color: #33443E; } .zy-chart ol { display: grid; grid-template-columns: repeat(var(--n), minmax(0, 118px)); gap: 0 14px; margin: 0; padding: 0; list-style: none; }
    .zy-chart li { display: grid; grid-template-rows: 128px auto; } .zy-bar { display: flex; flex-direction: column; justify-content: flex-end; align-items: center; height: 128px; padding-top: 24px; border-bottom: 2px solid #9DB0A9; } .zy-bar b { font: 800 16px/1.35 "Manrope", "Open Sans", sans-serif; color: #0F2A22; white-space: nowrap; } .zy-bar i { width: min(54px, 76%); min-height: 3px; border-radius: 6px 6px 0 0; background: #8FA3AB; flex: none; }
    .zy-chart li small { padding-top: 4px; font-size: 13.5px; line-height: 1.25; text-align: center; color: #44564F; } .zy-chart .is-opportunity { background: var(--zy-opportunity); } .zy-chart .is-solidarity { background: var(--zy-solidarity); }
    .st .zy-legend { display: flex; flex-wrap: wrap; gap: 4px 18px; margin: 7px 0 0; font-size: 14px; line-height: 1.3; color: #33443E; } .zy-legend span { display: inline-flex; align-items: center; gap: 7px; } .zy-legend i { width: 14px; height: 14px; border-radius: 4px; flex: none; }
    .zy-chart.is-cut { position: relative; margin: 14px 0 0; padding: 10px 14px 12px 62px; background: #F5EED9; } .zy-chart.is-cut .zy-bar i { background: #B4530D; } .st .zy-clip .zy-floor { position: absolute; left: 10px; bottom: 28px; margin: 0; font: 700 14px/1 "Open Sans", sans-serif; color: #4A5650; }
    .zy-chart.is-cut li { grid-template-rows: 104px auto; } .zy-chart.is-cut .zy-bar { height: 104px; }
    .st .zy-fair { margin: 0; padding: 11px 16px; border-left: 5px solid #00A47D; border-radius: 4px 14px 14px 4px; background: #EAF7F2; } .zy-fair small { display: block; font: 700 14px/1.3 "Open Sans", sans-serif; color: #016950; } .zy-fair b { display: block; margin-top: 2px; font: 700 18px/1.3 Georgia, "Times New Roman", serif; color: #1B2624; }
    .st .zy-told .zy-said { margin-bottom: 7px; font-size: 16px; } .zy-told .zy-said::before { width: 24px; height: 24px; font-size: 14px; } .st .zy-told .st-p { margin-bottom: 10px; } .st .zy-told .st-h { margin-bottom: 5px; } .zy-told .zy-go { margin-top: 13px; }
    .zy.is-hybrid .zy-told .st-p { font-size: 15.5px; line-height: 1.35; } .zy.is-hybrid .zy-chart li { grid-template-rows: 96px auto; } .zy.is-hybrid .zy-bar { height: 96px; } .zy.is-hybrid .zy-chart li small { font-size: 12.5px; } .zy.is-hybrid .zy-fair b { font-size: 16px; } .zy.is-hybrid .zy-chart { margin-bottom: 10px; }
    @media (max-width: 900px) { .zy-chart li, .zy.is-hybrid .zy-chart li { grid-template-rows: 112px auto; } .zy-bar, .zy.is-hybrid .zy-bar { height: 112px; } .zy-chart ol { gap: 0 8px; } .zy-chart li small { font-size: 13px; } .zy-bar b { font-size: 14.5px; } }
</style>
@endsection
