{{-- «Discover the city» in the places it sends students to (App\Support\CityVisits): the closet, the poster room, the Wellbeing Room and
     the map. With $visit ('closet', 'posters', 'wellbeing' or 'street'), a line that says that the student's class has this visit and
     until when, or that it is done (with $visitShort, only until when, in one language). And once per page, zvVisit('closet', {choice: 12}): keeps that the student has done it
     (Student\CityVisitController) and says so; with quiet, nothing is said when it couldn't be kept, because the student hasn't
     asked for anything. It resolves to what the server says, {done, right}, or to null. --}}
@if ($visit ?? null)
    @php $visitState ??= app(\App\Services\LearningActivities::class)->state(auth()->user(), 'city-' . $visit); @endphp
    <span @class(['zv-visit', 'is-done' => $visitState->done]) data-visit="{{ $visit }}" role="status" @if (!$visitState->position && !$visitState->done) hidden @endif>@if ($visitState->done)✓ {{ __('visits.done') }}@elseif ($visitState->position){{ $visitShort ?? false ? \App\Support\Hybrid::without(fn () => __('visits.until', ['date' => $visitState->until->locale(app()->getLocale())->shortDay()])) : \App\Support\Hybrid::text('visits.yours', fn ($locale) => ['date' => $visitState->until->locale($locale)->shortDay()]) }}@endif</span>
@endif
@once
<style>
    .zv-visit { display: inline-flex; align-items: center; gap: 6px; padding: 4px 14px; border-radius: 99px; background: #FFE3A3; color: #6B4300; font: 700 14px/1.4 "Manrope", "Open Sans", sans-serif; }
    .zv-visit[hidden] { display: none; } .zv-visit.is-done { background: #C9F0E1; color: #016950; }
    .zv-visit-toast { position: fixed; z-index: 100000; left: 50%; top: 74px; transform: translateX(-50%); padding: 12px 24px; border-radius: 99px; background: #016950; color: #fff; font: 800 17px/1.3 "Manrope", "Open Sans", sans-serif; box-shadow: 0 18px 40px -14px rgba(1, 60, 46, .8); animation: zv-visit-in .4s cubic-bezier(.3, 1.6, .5, 1); }
    .zv-visit-toast.is-bad { background: #9A3412; } .zv-visit-toast a { margin-left: 16px; color: #fff; text-decoration: underline; white-space: nowrap; }
    @keyframes zv-visit-in { from { opacity: 0; transform: translate(-50%, -18px); } }
    @media (prefers-reduced-motion: reduce) { .zv-visit-toast { animation: none; } }
</style>
<script>
    (function () {
        const words = @js(['done' => '✓ ' . __('visits.done'), 'done_now' => '🎉 ' . __('learning.done_now'), 'not_saved' => __('learning.not_saved'), 'home' => \App\Support\Hybrid::without(fn () => __('learning.home'))]);
        const url = @js(route('education.city.visit', 'VISIT'));
        const toast = (text, bad, home) => { const t = document.createElement('div'); t.className = 'zv-visit-toast' + (bad ? ' is-bad' : ''); t.setAttribute('role', 'status'); t.textContent = text; if (home) { const a = document.createElement('a'); a.href = @js(route('dashboard')); a.textContent = words.home + ' →'; t.append(a); } /* an open window covers the page */ (document.querySelector('dialog[open]') || document.body).append(t); setTimeout(() => t.remove(), home ? 9000 : 3600); };
        window.zvVisit = async function (visit, data = {}, quiet = false) {
            const lines = document.querySelectorAll('.zv-visit[data-visit="' + visit + '"]');
            try {
                const answer = await fetch(url.replace('VISIT', visit), { method: 'POST', headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }, body: JSON.stringify(data) });
                if (!answer.ok) throw new Error(answer.status);
                const state = await answer.json();
                const news = state.done && ![...lines].some((line) => line.classList.contains('is-done'));
                if (state.done) lines.forEach((line) => { line.hidden = false; line.classList.add('is-done'); line.textContent = words.done; });
                if (news) toast(words.done_now, false, true);
                return state;
            } catch (e) { if (!quiet) toast(words.not_saved, true); return null; }
        };
    })();
</script>
@endonce
