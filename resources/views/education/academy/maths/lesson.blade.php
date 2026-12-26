@extends('layouts.profile')

@section('title', \App\Support\Learning::name($one->key))
@section('no_page_back', '1')

{{-- A maths lesson (Student\MathsController, App\Support\Maths): three drawings, one after another, with a short
     sentence each, and then five exercises. All of it on one screen: what is on it changes. Whoever has begun
     the exercises comes back to them, and can see the drawings again. --}}
@section('content')
@include('partials.story')
@php
    $slug = substr($one->key, 6);
    $begun = $state->count > 0;
@endphp
<div class="st zm" id="zm" data-slug="{{ $slug }}">
    @include('education.holistonomy._shell', ['back' => $from ? [$from, __('maths.to_task')] : [route('academy.maths'), __('maths.back')]])

    <section class="st-part">
    <div data-stage="learn" @if ($begun) hidden @endif>
        @foreach ($steps as $i => $draws)
            <div class="zm-step" data-step="{{ $i }}" @if ($i) hidden @endif>
                <span class="st-kicker">{{ __('learning.count', ['n' => $i + 1, 'all' => count($steps)]) }}</span>
                <h2 @class(['st-h', 'is-long' => \App\Support\Hybrid::on()])>{{ $texts[$i] }}</h2>
                <div class="zm-draws">@foreach ($draws as $draw) @include('education.academy.maths._draw') @endforeach</div>
                <div class="zg-buttons">
                    @if ($i)<button type="button" class="st-btn st-btn--soft" data-step-to="{{ $i - 1 }}">← {{ __('money_story.prev') }}</button>@endif
                    @if ($i < count($steps) - 1)<button type="button" class="st-btn" data-step-to="{{ $i + 1 }}">{{ __('learning.next') }}</button>
                    @else<button type="button" class="st-btn" data-practise>{{ __('maths.your_turn') }}</button>@endif
                    @if ($i < count($steps) - 1)<button type="button" class="zm-skip" data-practise>{{ __('maths.skip') }}</button>@endif
                </div>
            </div>
        @endforeach
    </div>

    <div data-stage="do" @if (!$begun) hidden @endif>
        <div id="zm-exercise">@include('education.academy.maths._exercise', ['lesson' => $slug])</div>
    </div>

    <div data-stage="end" hidden>
        <div class="zm-end">
            <img src="{{ \App\Support\Icon::url('🎉') }}" alt="">
            <h2 class="st-h">{{ __('maths.end') }}</h2>
            <p class="st-p">{{ __('maths.end_text') }}</p>
            <div class="zg-buttons">
                <button type="button" class="st-btn st-btn--soft" data-more>{{ __('maths.more') }}</button>
                <a @class(['st-btn', 'st-btn--soft' => $use]) href="{{ route('academy.maths') }}">{{ __('maths.back') }}</a>
                @if ($use)<a class="st-btn" href="{{ $use }}">{{ __('maths.use') }}</a>@endif
            </div>
        </div>
    </div>
    </section>
</div>
@include('education.academy.maths._style')
<script>
    (function () {
        const root = document.getElementById('zm'), box = document.getElementById('zm-exercise'), url = @js(route('academy.maths.answer', $slug));
        const write = @js(__('maths.write'));
        let todo = @js($todo), first = true, next = null, busy = false;
        const show = (stage) => { root.querySelectorAll('[data-stage]').forEach((el) => { el.hidden = el.dataset.stage !== stage; }); focus(stage); };
        const focus = (stage) => { if (stage === 'do') box.querySelector('input')?.focus({ preventScroll: true }); };
        const step = (n) => root.querySelectorAll('[data-step]').forEach((el) => { el.hidden = +el.dataset.step !== n; });
        const put = (html) => { box.innerHTML = html; next = null; focus('do'); };

        async function answer(value, chosen) {
            if (busy || next !== null) return;
            const form = box.querySelector('form'), verdict = form.querySelector('.zm-verdict');
            if (value.trim() === '' || (!chosen && !/\d/.test(value))) { verdict.innerHTML = ''; const p = document.createElement('p'); p.className = 'zm-mark'; p.textContent = write; verdict.append(p); return; }
            busy = true;
            try {
                const reply = await fetch(url, { method: 'POST', headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                    body: JSON.stringify({ n: +form.dataset.n, set: +form.dataset.set, answer: value, first, then: todo[1] || null }) });
                if (!reply.ok) throw new Error(reply.status);
                const data = await reply.json();
                form.classList.add('is-marked', data.right ? 'is-right' : 'is-wrong');
                form.querySelectorAll('input, button').forEach((el) => { el.disabled = true; });
                if (chosen) chosen.classList.add('is-picked');
                verdict.innerHTML = data.how;
                if (data.right) { todo.shift(); zgState(data.state); }
                first = data.right;
                next = data.next || '';
                verdict.querySelector('[data-go]').focus({ preventScroll: true });
            } catch (e) { zgFailed(); }
            busy = false;
        }

        root.addEventListener('submit', (e) => { e.preventDefault(); const input = box.querySelector('input'); if (input) answer(input.value); });
        root.addEventListener('click', (e) => {
            const at = (name) => e.target.closest('[' + name + ']');
            if (at('data-step-to')) step(+at('data-step-to').dataset.stepTo);
            else if (at('data-practise')) show('do');
            else if (at('data-learn')) { step(0); show('learn'); }
            else if (at('data-choice')) answer(at('data-choice').dataset.choice, at('data-choice'));
            else if (at('data-go')) { if (next) put(next); else show('end'); }
            else if (at('data-more')) location.reload();
        });
    })();
</script>
@endsection
