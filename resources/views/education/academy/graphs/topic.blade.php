@extends('layouts.profile')

@section('title', \App\Support\Learning::name($one->key))
@section('no_page_back', '1')

{{-- A topic of the economics graphs (Student\GraphsController, App\Support\Graphs): its graphs, to look at them one by
     one, and six questions. All of it on one screen: what is on it changes. Whoever has begun the questions comes back
     to them, and can see the graphs again. --}}
@section('content')
@include('partials.story')
@php
    [$code, $hl] = \App\Support\Graphs::code($topic);
    $begun = $state->count > 0;
    $hybrid = \App\Support\Hybrid::on();
@endphp
<div class="st zq" id="zq">
    @include('education.holistonomy._shell', ['back' => [route('academy.graphs'), __('graphs.back')], 'sub' => __('graphs.title') . ' · ' . $code . ($hl ? ' ' . __('graphs.hl') : '')])

    <section class="st-part">
    <div data-stage="look" @if ($begun) hidden @endif>
        @include('education.academy.graphs._look')
    </div>

    <div data-stage="do" @if (!$begun) hidden @endif>
        <div id="zq-question">@include('education.academy.graphs._question')</div>
        <p class="zq-under"><button type="button" class="zq-link" data-look>{{ __('graphs.see') }}</button></p>
    </div>

    <div data-stage="end" hidden>
        <div class="zq-end">
            <img src="{{ \App\Support\Icon::url('🎉') }}" alt="">
            <h2 class="st-h">{{ __('graphs.end') }}</h2>
            @unless ($hybrid)<p class="st-p">{{ __('graphs.end_text') }}</p>@endunless
            <div class="zg-buttons">
                <button type="button" class="st-btn st-btn--soft" data-more>{{ __('maths.more') }}</button>
                <a class="st-btn st-btn--soft" href="{{ route('academy.graphs') }}">{{ __('graphs.back') }}</a>
                @if ($next)<a class="st-btn" href="{{ route('academy.graphs.topic', $next) }}">{{ __('graphs.topic') }}{{ colon() }} {{ __('graphs.topics.' . $next) }}</a>@endif
            </div>
        </div>
    </div>
    </section>

    <dialog class="zq-big" id="zq-big" aria-label="{{ __('graphs.graph') }}">
        <div class="zq-big-in"><div data-big-graph></div><div><div data-big-text aria-live="polite"></div>
            <div class="zg-buttons"><button type="button" class="st-btn st-btn--soft" data-turn="-1">← {{ __('money_story.prev') }}</button><button type="button" class="st-btn" data-turn="1">{{ __('learning.next') }}</button><button type="button" class="zq-link" data-close>{{ __('graphs.close') }}</button></div></div></div>
    </dialog>
</div>
@include('education.academy.graphs._style')
<script>
    (function () {
        const root = document.getElementById('zq'), box = document.getElementById('zq-question'), big = document.getElementById('zq-big'), url = @js(route('academy.graphs.answer', $topic));
        const all = [...root.querySelectorAll('[data-open]')];
        let todo = @js($todo), next = null, busy = false, open = 0;
        const show = (stage) => root.querySelectorAll('[data-stage]').forEach((el) => { el.hidden = el.dataset.stage !== stage; });
        // what is new has to be in sight: on a phone a question is longer than the screen
        const see = (el) => el.scrollIntoView({ block: 'nearest', behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });

        /** A graph of the topic, bigger, with what there is to see in it. */
        const turn = (to) => {
            open = (to + all.length) % all.length;
            const graph = all[open].querySelector('svg').cloneNode(true);
            graph.classList.remove('is-small');
            graph.setAttribute('viewBox', '0 0 460 356');
            big.querySelector('[data-big-graph]').replaceChildren(graph);
            big.querySelector('[data-big-text]').innerHTML = all[open].querySelector('template').innerHTML;
        };

        async function answer(chosen) {
            if (busy || next !== null) return;
            busy = true;
            const now = todo[0];
            try {
                const reply = await fetch(url, { method: 'POST', headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                    body: JSON.stringify({ n: now.n, set: now.set, first: !now.again, answer: +chosen.dataset.choice, then: todo[1] ? { n: todo[1].n, set: todo[1].set } : null }) });
                if (!reply.ok) throw new Error(reply.status);
                const data = await reply.json(), options = [...box.querySelectorAll('[data-choice]')];
                box.querySelector('.zq-ask').classList.add('is-marked');
                chosen.classList.add('is-picked');
                options.forEach((el, i) => { el.disabled = true; el.classList.toggle('is-right', i === data.answer); if (data.names) el.querySelector('[data-name]').innerHTML = data.names[i]; });
                box.querySelector('.zq-verdict').innerHTML = data.how;
                todo.shift();
                // a wrong one comes back at the end, with its options in other places
                if (data.right) zgState(data.state); else todo.push({ n: now.n, set: now.set + 1, again: true });
                next = data.next || '';
                box.querySelector('[data-go]').focus({ preventScroll: true });
                see(box.querySelector('.zq-verdict'));
            } catch (e) { zgFailed(); }
            busy = false;
        }

        root.addEventListener('click', (e) => {
            const at = (name) => e.target.closest('[' + name + ']');
            if (at('data-practise')) show('do');
            else if (at('data-look')) show('look');
            else if (at('data-open')) { turn(+at('data-open').dataset.open); big.showModal(); }
            else if (at('data-turn')) turn(open + +at('data-turn').dataset.turn);
            else if (at('data-close') || e.target === big) big.close();
            else if (at('data-choice')) answer(at('data-choice'));
            else if (at('data-go')) { if (next) { box.innerHTML = next; next = null; see(box.querySelector('.zq-ask > *')); } else show('end'); }
            else if (at('data-more')) location.reload();
        });
        big.addEventListener('keydown', (e) => { if (e.key === 'ArrowRight') turn(open + 1); else if (e.key === 'ArrowLeft') turn(open - 1); });
    })();
</script>
@endsection
