{{-- A PISA practice activity on its level's page: its picture, name, scenario, length, the student's best try,
     and two ways in - practise, or against the clock (20 seconds a question, education/academy/item ?timed=1). --}}
@php
    $best = $item->best_score;
    $perfect = \App\Support\PisaPath::perfect($best);
    $count = $item->questions_count ?? $item->questions()->count();
@endphp
<article class="zp-card">
    <a href="{{ route('academy.item', $item) }}" class="zp-card-pic" tabindex="-1" aria-hidden="true">
        @if ($item->image)
            <img src="{{ ct_image($item->image) }}" alt="" loading="lazy">
        @else
            <span>📝</span>
        @endif
    </a>
    <div class="zp-card-body">
        <div class="zp-card-top">
            <span class="zp-card-meta">{{ trans_choice('pisa.questions_minutes', $count, ['count' => $count, 'minutes' => \App\Support\PisaPath::minutes($count)]) }}</span>
            @if ($perfect)
                <span class="zp-chip is-perfect">✓ {{ __('pisa.status_perfect') }}</span>
            @elseif ($best)
                <span class="zp-chip is-best">{{ __('pisa.status_best', ['score' => $best->score, 'total' => $best->total_questions]) }}</span>
            @else
                <span class="zp-chip">{{ __('pisa.status_new') }}</span>
            @endif
        </div>
        <h2>{{ ct('curriculum', $item->title) }}</h2>
        @if ($item->description)
            <p class="zp-card-desc">{{ ct('curriculum', $item->description) }}</p>
        @endif
        <div class="zp-card-actions">
            <a href="{{ route('academy.item', $item) }}" class="zp-btn zp-btn-green">{{ __($best ? 'pisa.practise_again' : 'pisa.practise') }}</a>
            <a href="{{ route('academy.item', $item) }}?timed=1" class="zp-btn zp-btn-line" title="{{ __('pisa.timed_hint') }}">⏱ {{ __('pisa.timed_play') }}</a>
        </div>
    </div>
</article>
