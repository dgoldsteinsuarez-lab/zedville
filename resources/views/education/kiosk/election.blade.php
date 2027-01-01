@extends('layouts.profile')

@section('title', \App\Support\Learning::name($one->key))
@section('no_page_back', '1')

{{-- The elections of Zedland (Student\KioskController::election, App\Services\Elections): the campaign, the same pay slip with each party, a
     debate in which each party uses one trick, and a secret vote. Both parties have the same space and the same number of
     words; who goes first changes from one step to the next. When the days are over, the class's result. --}}
@section('content')
@include('partials.story')
@php
    use App\Support\Kiosk;
    use App\Support\Money;
    $t = fn ($key, $with = []) => __('election.' . $key, $with);
    $parties = array_keys(Kiosk::PARTIES);
    $party = fn ($one) => __("kiosk.parties.$one.name");
    $day = fn ($date) => fn ($locale) => $date->copy()->locale($locale)->longDate();
    $until = $event ? $event->end->copy()->subDay() : null;
    $urn = $one->picture;
    $canVote = $event && $open && !$voted;
@endphp
<div @class(['st zy zy-vote', 'is-hybrid' => \App\Support\Hybrid::on()]) x-data="zyElection(@js(['start' => $voted || $result ? 'end' : 'campaign', 'canVote' => $canVote, 'url' => route('kiosk.vote')]))">
    @include('education.holistonomy._shell', ['back' => [route('kiosk.index'), __('kiosk.name')], 'sub' => ''])
    @include('education.kiosk._page')

    {{-- 1. the campaign --}}
    <section class="zy-step" x-show="step === 'campaign'" @if ($voted || $result) x-cloak @endif>
        <h2 class="st-h">{{ $t('campaign') }}</h2>
        <div class="zy-camps">
            @foreach ($parties as $one)
                <article class="zy-camp is-{{ $one }}">
                    <header>@if ($pictures[$one])<img src="{{ $pictures[$one] }}" alt="">@endif<div><h3>{{ $party($one) }}</h3><p>{{ $t("$one.slogan") }}</p><small>{{ $t("$one.candidate") }}</small></div></header>
                    <ul>
                        @foreach ($t("$one.promises") as [$promise, $cost, $who])
                            <li><b>{{ $promise }}</b><span><i>{{ $t('costs') }}{{ colon() }}</i> {{ $cost }}</span><span><i>{{ $t('pays') }}{{ colon() }}</i> {{ $who }}</span></li>
                        @endforeach
                    </ul>
                </article>
            @endforeach
        </div>
        <div class="zy-go"><button type="button" class="st-btn" @click="go('pay', 'campaign')">{{ $t('go') }} →</button></div>
    </section>

    {{-- 2. the pay slip: three people, two months --}}
    <section class="zy-step" x-show="step === 'pay'" x-cloak>
        <h2 class="st-h">{{ $t('pay') }}</h2>
        <p class="st-p">{{ $t('pay_try') }}</p>
        <div class="zy-turns">
            <div class="st-tabs" role="group">@foreach (['low', 'you', 'high'] as $who)<button type="button" class="st-tab" :class="who === '{{ $who }}' && 'is-on'" :aria-pressed="(who === '{{ $who }}').toString()" @click="see('{{ $who }}', month)">{{ $t($who) }}</button>@endforeach</div>
            <div class="st-tabs" role="group">@foreach (['good', 'bad'] as $month)<button type="button" class="st-tab" :class="month === '{{ $month }}' && 'is-on'" :aria-pressed="(month === '{{ $month }}').toString()" @click="see(who, '{{ $month }}')">{{ $t($month) }}</button>@endforeach</div>
        </div>
        @foreach ($pay as $who => $one)
            @foreach ($one['months'] as $month => $slips)
                @php $most = max(array_column($slips, 'left')); @endphp
                <div class="zy-slips" x-show="who === '{{ $who }}' && month === '{{ $month }}'" @if ($who !== 'you' || $month !== 'good') x-cloak @endif>
                    @foreach (array_reverse($slips, true) as $name => $slip)
                        <article class="zy-slip is-{{ $name }}">
                            <h3>{{ $party($name) }}</h3>
                            <dl>
                                <div><dt>{{ $t('salary') }}</dt><dd>{{ Money::short(round($one['salary'])) }}</dd></div>
                                <div><dt>{{ $t('tax') }} ({{ $slip->rate }})</dt><dd>{{ Money::short(-$slip->tax) }}</dd></div>
                                <div><dt>{{ $t('services') }}</dt><dd>{{ Money::short(-$slip->services) }}</dd></div>
                                @if ($month === 'bad')<div><dt>{{ $t('leg') }}</dt><dd>{{ Money::short(-$slip->leg) }}</dd></div>@endif
                                <div @class(['zy-left', 'is-most' => $slip->left === $most])><dt>{{ $t('left') }}</dt><dd>{{ Money::short($slip->left) }}</dd></div>
                            </dl>
                        </article>
                    @endforeach
                </div>
            @endforeach
        @endforeach
        <p class="st-note">{{ $t('pay_not') }}</p>
        <div class="zy-go"><button type="button" class="st-btn" :disabled="seen.length < 3" @click="go('debate', 'pay')">{{ $t('go') }} →</button></div>
    </section>

    {{-- 3. the debate --}}
    <section class="zy-step" x-show="step === 'debate'" x-cloak>
        @foreach (Kiosk::DEBATE as $question => [$guilty, $trick])
            <div x-show="round === {{ $loop->index }}" @if (!$loop->first) x-cloak @endif>
                <p class="zy-kick">{{ $t('debate') }} · {{ $loop->iteration }}/{{ count(Kiosk::DEBATE) }}</p>
                <h2 class="st-h">{{ $t("$question.ask") }}</h2>
                <p class="st-p">{{ $t('which') }}</p>
                <div class="zy-talk" :class="answer && 'is-told'">
                    @foreach ($loop->first ? $parties : array_reverse($parties) as $one)
                        <button type="button" class="zy-says is-{{ $one }}" :class="answer === '{{ $one }}' && 'is-picked'" :disabled="answer !== null" @click="spot('{{ $one }}', '{{ $guilty }}')">
                            @if ($pictures[$one])<img src="{{ $pictures[$one] }}" alt="">@endif<span><small>{{ $t("$one.candidate") }}, {{ $party($one) }}</small><b>{!! Kiosk::marked($t("$question.$one")) !!}</b></span>
                        </button>
                    @endforeach
                </div>
                <div x-show="answer" x-cloak aria-live="polite">
                    <p class="zy-said" :class="answer !== '{{ $guilty }}' && 'is-not'"><span><span x-show="answer === '{{ $guilty }}'">{{ __('kiosk.right') }}</span><span x-show="answer !== '{{ $guilty }}'">{{ $t('fine') }}</span></span></p>
                    <p class="zy-trick"><b>{{ __("kiosk.tricks.$trick.name") }}</b> {{ __("kiosk.tricks.$trick.ask") }}</p>
                    <div class="zy-go"><button type="button" class="st-btn" @click="{{ $loop->last ? "go('vote', 'debate')" : 'round++; answer = null; settle()' }}">{{ $t('go') }} →</button></div>
                </div>
            </div>
        @endforeach
    </section>

    {{-- 4. the vote --}}
    <section class="zy-step zy-ballot" x-show="step === 'vote'" x-cloak>
        <h2 class="st-h">{{ $t('vote') }}</h2>
        <p class="st-p">🔒 {{ $t('secret') }}</p>
        <div class="zy-papers" role="radiogroup" aria-label="{{ \App\Support\Hybrid::plain($t('choose')) }}">
            @foreach ($parties as $one)
                <button type="button" role="radio" class="zy-ball is-{{ $one }}" :class="vote === '{{ $one }}' && 'is-on'" :aria-checked="(vote === '{{ $one }}').toString()" @click="vote = '{{ $one }}'"><x-icon3d :e="Kiosk::PARTIES[$one][2]" /><b>{{ $party($one) }}</b><small>{{ $t("$one.candidate") }}</small></button>
            @endforeach
            <button type="button" role="radio" class="zy-ball" :class="vote === 'blank' && 'is-on'" :aria-checked="(vote === 'blank').toString()" @click="vote = 'blank'"><i aria-hidden="true"></i><b>{{ $t('blank') }}</b><small>{{ $t('blank_what') }}</small></button>
        </div>
        @if ($canVote || !$event)<div class="zg-buttons"><button type="button" class="st-btn" :disabled="!vote || sending" @click="cast()">{{ $t('cast') }}</button></div>@endif
        <p class="st-note">{{ $t('play') }}</p>
    </section>

    {{-- after the vote, and the result when the days are over --}}
    <section class="zy-step zy-ballot" x-show="step === 'end'" @if (!$voted && !$result) x-cloak @endif>
        <img class="zy-urn" src="{{ $urn }}" alt="">
        @if ($result)
            <h2 class="st-h">{{ $t('result') }}</h2>
            @if ($result->state === 'few')
                <p class="st-p">{{ $t('few') }}</p>
            @else
                <p class="zy-win">{{ $result->winner ? $t('wins', ['party' => fn ($locale) => __("kiosk.parties.$result->winner.name", [], $locale)]) : $t('tie') }}</p>
                @if ($result->clear)
                    <p class="st-p">{{ $t('clear') }}</p>
                @else
                    <dl class="zy-shares">
                        @foreach ($result->shares as $one => $share)<div class="is-{{ $one }}"><dt>{{ $one === 'blank' ? $t('blank') : $party($one) }}</dt><dd><i style="width: {{ round($share * 100, 1) }}%"></i><b>{{ Money::percent(round($share, 2)) }}</b></dd></div>@endforeach
                    </dl>
                @endif
            @endif
        @else
            <h2 class="st-h">{{ $t('thanks') }}</h2>
            @if ($until)<p class="st-p">{{ $t('when', ['date' => $day($event->end)]) }}</p>@endif
        @endif
        <p class="st-note">{{ $t('play') }}</p>
        <div class="zg-buttons"><a class="st-btn" href="{{ $state->position ? route('dashboard') : route('kiosk.index') }}">{{ __('kiosk.finish') }}</a><button type="button" class="st-btn st-btn--soft" @click="step = 'campaign'; settle()">{{ $t('again') }}</button></div>
    </section>
</div>
<script>
    window.zyElection = (cfg) => ({
        step: cfg.start, who: 'you', month: 'good', seen: ['you|good'], round: 0, answer: null, right: true, vote: null, sending: false,
        settle() { this.$nextTick(() => document.querySelector('.zv-main')?.scrollTo({ top: 0 })); },
        see(who, month) { this.who = who; this.month = month; const key = who + '|' + month; if (!this.seen.includes(key)) this.seen.push(key); },
        /** On to the next step: the one that ends is a piece of the activity, while there is a vote to come. */
        go(step, done) { if (cfg.canVote) zgPiece(done, this.right); this.right = true; this.answer = null; this.round = 0; this.step = step === 'vote' && !cfg.canVote && cfg.start === 'end' ? 'end' : step; this.settle(); },
        spot(party, guilty) { this.answer = party; if (party !== guilty) this.right = false; },
        async cast() {
            this.sending = true;
            try {
                const answer = await fetch(cfg.url, { method: 'POST', headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }, body: JSON.stringify({ vote: this.vote }) });
                if (!answer.ok) throw new Error(answer.status);
                // what was chosen doesn't stay on the screen
                this.vote = null; cfg.canVote = false; cfg.start = this.step = 'end'; zgState(await answer.json()); this.settle();
            } catch (e) { zgFailed(); }
            this.sending = false;
        },
    });
</script>
<style>
    .zy-step { display: flex; flex-direction: column; justify-content: center; min-height: 448px; } .st .zy-step .st-h { margin: 0 0 10px; font-size: 27px; line-height: 1.18; } .st .zy-step > .st-p, .st .zy-step > div > .st-p { margin: 0 0 12px; max-width: 70ch; font-size: 17px; } .zy .st-btn:disabled { opacity: .45; cursor: default; }
    .zy-camps, .zy-slips { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; } .zy-camp { border: 1px solid #DCE5E1; border-top: 7px solid var(--zy-opportunity); border-radius: 18px; background: #fff; overflow: hidden; box-shadow: 0 16px 34px -28px rgba(15, 42, 34, .6); } .zy-camp.is-solidarity { border-top-color: var(--zy-solidarity); }
    .zy-camp header { display: flex; align-items: center; gap: 16px; padding-right: 16px; background: #FDEBD8; } .zy-camp.is-solidarity header { background: #E9E5FB; } .zy-camp header img { width: 124px; height: 124px; object-fit: cover; flex: none; } .st .zy-camp h3, .st .zy-slip h3 { margin: 0; font: 800 21px/1.15 "Manrope", "Open Sans", sans-serif; color: #0F2A22; text-transform: none; } .st .zy-camp header p { margin: 3px 0; font: 700 19px/1.25 Georgia, "Times New Roman", serif; color: #1B2624; } .zy-camp header small { font-size: 14.5px; color: #44564F; }
    .zy-camp ul { margin: 0; padding: 6px 18px 10px; list-style: none; } .zy-camp li { padding: 7px 0; border-top: 1px solid #EDF2F0; } .zy-camp li:first-child { border-top: 0; } .zy-camp li b { display: block; font: 800 16px/1.3 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zy-camp li span { display: block; font-size: 14.5px; line-height: 1.35; color: #33443E; } .zy-camp li i { font-style: normal; font-weight: 700; color: #55665F; }
    .zy-turns { display: flex; flex-wrap: wrap; gap: 10px 16px; margin-bottom: 14px; } .zy-slip { padding: 14px 22px 16px; border: 1px solid #DCE5E1; border-top: 7px solid var(--zy-opportunity); border-radius: 18px; background: #fff; } .zy-slip.is-solidarity { border-top-color: var(--zy-solidarity); } .zy-slip dl { margin: 6px 0 0; } .zy-slip dl > div { display: flex; justify-content: space-between; gap: 12px; padding: 7px 0; border-top: 1px solid #EDF2F0; font-size: 17px; } .zy-slip dt { font-weight: 400; color: #33443E; } .zy-slip dd { margin: 0; font-variant-numeric: tabular-nums; color: #0F2A22; white-space: nowrap; }
    .zy-slip .zy-left { margin-top: 3px; padding: 9px 13px; border: 0; border-radius: 12px; background: #F1F6F4; font: 800 21px/1.25 "Manrope", "Open Sans", sans-serif; } .zy-left dt { font-weight: 800; color: #0F2A22; } .zy-slip .zy-left.is-most { background: #FFE9B5; } .zy-left.is-most dd::before { content: "▲ "; font-size: 14px; }
    .st .zy-kick { margin: 0 0 4px; font: 800 15px/1.3 "Manrope", "Open Sans", sans-serif; color: #016950; } .zy-talk { display: grid; gap: 14px; margin-bottom: 14px; } .zy-says { display: flex; align-items: center; gap: 18px; width: 100%; padding: 0 22px 0 0; border: 3px solid #DCE8E4; border-radius: 20px; background: #fff; overflow: hidden; text-align: left; cursor: pointer; transition: border-color .15s, transform .15s; } .zy-says:hover:not(:disabled) { transform: translateY(-2px); border-color: #00A47D; } .zy-says:disabled { cursor: default; } .zy-says.is-picked { border-color: #0F2A22; }
    .zy-says img { width: 108px; height: 108px; object-fit: cover; flex: none; } .zy-says small { display: block; font-size: 14.5px; color: #44564F; } .zy-says b { display: block; margin-top: 3px; font: 700 21px/1.3 Georgia, "Times New Roman", serif; color: #1B2624; } .st .zy-trick { margin: 0; font-size: 17px; color: #33443E; } .zy-trick b { color: #0F2A22; margin-right: 6px; }
    .zy-ballot { align-items: center; text-align: center; } .st .zy-ballot > .st-p { margin-left: auto; margin-right: auto; } .zy-ballot .zg-buttons { justify-content: center; } .zy-papers { display: grid; grid-template-columns: repeat(3, minmax(0, 220px)); gap: 18px; margin: 6px 0 4px; } .zy-ball { display: flex; flex-direction: column; align-items: center; gap: 5px; padding: 18px 14px; border: 3px solid #DCE8E4; border-top: 9px solid #8FA3AB; border-radius: 14px; background: #fff; cursor: pointer; transition: transform .15s, box-shadow .15s; } .zy-ball.is-opportunity { border-top-color: var(--zy-opportunity); } .zy-ball.is-solidarity { border-top-color: var(--zy-solidarity); }
    .zy-ball:hover, .zy-ball.is-on { transform: translateY(-4px); } .zy-ball.is-on { box-shadow: 0 0 0 4px #0F2A22; } .zy-ball img { width: 54px; height: 54px; } .zy-ball > i { width: 42px; height: 54px; border: 2px dashed #8FA3AB; border-radius: 5px; } .zy-ball b { font: 800 19px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .zy-ball small { font-size: 14.5px; line-height: 1.3; color: #44564F; }
    .zy-urn { width: 150px; height: 150px; object-fit: contain; } .st .zy-win { margin: 0 0 12px; font: 800 24px/1.2 "Manrope", "Open Sans", sans-serif; color: #016950; } .zy-shares { width: min(560px, 100%); margin: 0; text-align: left; } .zy-shares > div { display: grid; grid-template-columns: 130px 1fr; gap: 12px; align-items: center; padding: 5px 0; } .zy-shares dt { font-weight: 700; font-size: 16px; color: #0F2A22; } .zy-shares dd { display: flex; align-items: center; gap: 9px; margin: 0; } .zy-shares i { height: 24px; min-width: 3px; border-radius: 0 6px 6px 0; background: #8FA3AB; } .zy-shares .is-opportunity i { background: var(--zy-opportunity); } .zy-shares .is-solidarity i { background: var(--zy-solidarity); } .zy-shares dd b { font: 800 17px/1 "Manrope", "Open Sans", sans-serif; color: #0F2A22; white-space: nowrap; }
    .zy.is-hybrid .zy-camp header img { width: 84px; height: 84px; } .st.is-hybrid .zy-camp h3 { font-size: 18px; } .st.is-hybrid .zy-camp header p { font-size: 15.5px; } .is-hybrid .zy-camp header img { width: 72px; height: 72px; } .is-hybrid .zy-camp li { display: grid; grid-template-columns: 2fr 3fr; gap: 1px 14px; padding: 5px 0; } .is-hybrid .zy-camp li b { grid-column: 1 / -1; } .is-hybrid .zy-camp li b { font-size: 14px; } .is-hybrid .zy-camp li span { font-size: 12.5px; line-height: 1.28; } .st.zy.is-hybrid .zy-step .st-h { font-size: 21px; } .is-hybrid .zy-says b { font-size: 17px; } .is-hybrid .zy-says img { width: 90px; height: 90px; } .is-hybrid .zy-slip { padding: 9px 20px 11px; } .is-hybrid .zy-slip dl > div { padding: 5px 0; font-size: 15px; } .is-hybrid .zy-slip .zy-left { padding: 6px 13px; } .is-hybrid .zy-slip .zy-left { font-size: 18px; } .is-hybrid .zy-vote .st-tab { font-size: 13.5px; }
    @media (max-width: 900px) { .zy-step { min-height: 0; justify-content: flex-start; } .zy-camps { grid-template-columns: 1fr; } .zy-slips { gap: 9px; } .zy-slip { padding: 10px 12px; } .zy-slip dl > div { flex-direction: column; gap: 0; font-size: 15px; } .zy-slip .zy-left { font-size: 18px; } .zy-papers { grid-template-columns: 1fr; width: 100%; gap: 10px; } .zy-says img { width: 78px; height: 100%; } .zy-says { padding-right: 12px; gap: 12px; } .zy-says b { font-size: 17px; margin-bottom: 8px; } .zy-says small { margin-top: 8px; } .zy-shares > div { grid-template-columns: 1fr; gap: 3px; } }
</style>
@endsection
