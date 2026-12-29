@extends('layouts.profile')

@section('title', \App\Support\Learning::name($one->key))
@section('no_page_back', '1')

{{-- A case about vandalism (App\Support\Cases): the bus stop of the Junior and the proof of the Advance Economist. One screen says
     one thing and asks about it: a wrong answer says why and goes away, the right one is explained and may bring an economist's
     term with it. Getting to the last screen is the activity; nothing the student answers is sent or kept. --}}
@section('content')
@include('partials.story')
@php
    $x = fn ($key) => new \Illuminate\Support\HtmlString($game['texts'][$key]);
    $has = fn ($key) => isset($game['texts'][$key]);
    $names = array_keys($game['screens']);
@endphp
<div class="st zp zca{{ \App\Support\Hybrid::on() ? ' is-hybrid' : '' }}" x-data="zcaCase(@js($game))">
    @include('education.holistonomy._shell')
    @include('education.holistonomy._desk')
    <section class="st-part">
        <nav class="zca-nav" x-show="at" x-cloak>
            <button type="button" class="zca-back" @click="to(at - 1)"><span aria-hidden="true">←</span> {{ $x('back') }}</button>
            <span class="zca-dots" role="img" :aria-label="`${at} / {{ count($names) - 1 }}`">@for ($i = 1; $i < count($names); $i++)<i :class="{ 'is-on': at >= {{ $i }} }"></i>@endfor</span>
        </nav>
        <div class="zp-desk">
            <figure class="zp-pic">@foreach ($game['pictures'] as $name => $picture)<img src="{{ $picture['src'] }}" alt="{{ $picture['alt'] }}" width="1280" height="720" x-show="picture() === '{{ $name }}'" @unless ($loop->first) x-cloak @endunless>@endforeach</figure>
            <div class="zp-side" x-ref="side" tabindex="-1">
                @foreach ($game['screens'] as $name => $screen)
                    @php $asks = $screen->right !== false; $last = $loop->last; @endphp
                    <div x-show="screen() === '{{ $name }}'" @unless ($loop->first) x-cloak @endunless>
                        <h2 @class(['st-h', 'zp-big' => $loop->first])>{{ $x("$name.title") }}</h2>
                        @if ($has("$name.say"))<p class="st-p">{{ $x("$name.say") }}</p>@endif
                        @if ($screen->rows)<dl class="zca-rows">@foreach ($screen->rows as $row => $icon)<div><dt><img src="{{ $icon }}" alt="">{{ $x("$name.rows.$row") }}</dt><dd>{{ $x("$name.n.$row") }}</dd></div>@endforeach</dl>@endif
                        @if ($asks)
                            <p class="zp-asks" id="zca-{{ $name }}">{{ $x("$name.q") }}</p>
                            <div class="zp-picks" role="group" aria-labelledby="zca-{{ $name }}">@foreach ($screen->options as $option)
                                <button type="button" class="st-choice" x-show="!right('{{ $name }}') || took('{{ $name }}', '{{ $option }}') && good('{{ $name }}', '{{ $option }}')" :class="{ 'is-right': took('{{ $name }}', '{{ $option }}') && good('{{ $name }}', '{{ $option }}'), 'is-out': took('{{ $name }}', '{{ $option }}') && !good('{{ $name }}', '{{ $option }}') }" :disabled="right('{{ $name }}') || took('{{ $name }}', '{{ $option }}')" @click="answer('{{ $name }}', '{{ $option }}')"><span>{{ $x("$name.a.$option") }}</span></button>
                            @endforeach</div>
                            <div role="status"><template x-if="last('{{ $name }}')"><p class="st-answer zca-why" :class="{ 'is-no': !right('{{ $name }}') }" x-html="cfg.texts['{{ $name }}.why.' + last('{{ $name }}')]"></p></template>
                                @if ($has("$name.term"))<template x-if="right('{{ $name }}')"><p class="zca-term"><b>{{ $x("$name.term") }}</b><span>{{ $x("$name.term_is") }}</span></p></template>@endif</div>
                        @endif
                        @if ($last)
                            <ol class="zca-card">@foreach ([0, 1, 2] as $i)<li><i>{{ $i + 1 }}</i><span>{{ $x("$name.lines.$i") }}</span></li>@endforeach</ol>
                            <div class="zg-real"><b>{{ $x('real') }}</b><p>{{ $x('real_say') }}</p><p><a href="{{ $game['source'][1] }}" target="_blank" rel="noopener">{{ __('referendums.source', ['name' => $game['source'][0]]) }}</a></p></div>
                            <div class="zg-buttons"><a class="st-btn st-btn--soft" href="{{ route('holistonomy.index') }}">{{ __('learning.back') }}</a><button type="button" class="st-btn st-btn--soft" @click="again()">{{ $x('again') }}</button></div>
                        @else
                            <button type="button" class="st-btn zca-go" @if ($asks) x-show="right('{{ $name }}')" x-cloak @endif @click="to(at + 1)">{{ $x($loop->first ? 'start_go' : 'go') }}</button>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</div>
<style>
    .zca [x-cloak] { display: none !important; } .zca .st-part { display: flex; flex-direction: column; justify-content: center; gap: 12px; } .zca .zp-desk { flex: 1; min-height: 390px; }
    .zca-nav { display: flex; align-items: center; gap: 18px; width: 100%; } .zca-back { padding: 8px 15px; border: 2px solid #CFE0DA; border-radius: 99px; background: #fff; font: 700 15px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; cursor: pointer; } .zca-back:hover, .zca-back:focus-visible { border-color: #00A47D; }
    .zca-dots { display: flex; flex: 1; gap: 7px; } .zca-dots i { flex: 1; height: 8px; border-radius: 99px; background: #DCE8E4; transition: background .3s; } .zca-dots .is-on { background: #00A47D; }
    .st .zca-why { margin: 12px 0 0 !important; } .st .zca-why.is-no { background: #FFF1D6; color: #4A3000; box-shadow: none; } .zca .is-out { opacity: .55; text-decoration: line-through; } .st .zca-term { margin: 10px 0 0; padding: 10px 18px; border-radius: 18px; background: #0F2A22; color: #fff; font-size: 16px; line-height: 1.4; } .zca-term b { display: block; font: 800 18px/1.3 "Manrope", "Open Sans", sans-serif; color: #FFD979; } .zca-go { margin-top: 14px; }
    .zca-rows { display: grid; gap: 5px; margin: 0 0 14px; } .zca-rows > div { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 5px 16px 5px 10px; border-radius: 14px; background: #F4F9F7; } .zca-rows dt { display: flex; align-items: center; gap: 11px; margin: 0; font: 700 16px/1.3 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zca-rows img { width: 30px; height: 30px; } .zca-rows dd { margin: 0; font: 800 19px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; white-space: nowrap; }
    .zca-card { display: grid; gap: 9px; margin: 0 0 14px; padding: 0; list-style: none; } .zca-card li { display: flex; align-items: center; gap: 12px; font: 700 17px/1.3 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zca-card i { display: grid; place-items: center; flex: none; width: 28px; height: 28px; border-radius: 99px; background: #DDF6EC; font: 800 14.5px/1 "Manrope", "Open Sans", sans-serif; color: #016950; }
    .is-hybrid .zca-card li, .is-hybrid .zca-rows dt { font-size: 15px; } .st.is-hybrid .zca-term { font-size: 15px; } .st.is-hybrid .zca-why { font-size: 15.5px; } .st.is-hybrid .zg-real p { font-size: 15px; }
    @media (max-width: 900px) { .zca .zp-desk { min-height: 0; } .zca-card li { font-size: 16px; } .zca-rows dt { font-size: 15px; } }
</style>
<script>
    window.zcaCase = function (cfg) {
        const names = Object.keys(cfg.screens);

        return {
            ...zpDesk(cfg), at: 0, taken: {},
            screen() { return names[this.at]; },
            picture() { return cfg.screens[this.screen()].picture; },
            /** Another screen; the answers of the ones before stay, to go back to them. */
            to(at) { this.at = at; if (at === names.length - 1) zgPiece('end'); this.settle(); },
            again() { this.taken = {}; this.at = 0; this.settle(); },
            /** The keyboard stays in the activity, and on a phone what has just been explained comes into sight. */
            answer(name, option) { this.taken[name] = [...(this.taken[name] ?? []), option]; const side = this.$refs.side; this.$nextTick(() => { side.focus({ preventScroll: true }); [...side.querySelectorAll('.zca-go')].find((go) => go.offsetParent)?.scrollIntoView({ block: 'nearest' }); }); },
            took(name, option) { return (this.taken[name] ?? []).includes(option); },
            last(name) { return (this.taken[name] ?? []).slice(-1)[0]; },
            good(name, option) { return cfg.screens[name].right === null || cfg.screens[name].right === option; },
            right(name) { return (this.taken[name] ?? []).some((option) => this.good(name, option)); },
        };
    };
</script>
@endsection
