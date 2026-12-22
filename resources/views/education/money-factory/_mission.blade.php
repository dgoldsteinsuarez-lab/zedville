{{-- A mission's card (App\Models\EasyActivity $mission): its name, why, what to do and the button. Gone once
     it's done. An exchange starts in the form of this page, the others open their own place. --}}
@php
    $exchange = $mission->type === 'currency_exchange';
    $icon = $exchange ? '💱' : ($mission->type === 'mf_journey' ? '🔎' : (\App\Services\MoneyFactory\Activities::ALL[$mission->type]['icon'] ?? '🏦'));
@endphp
<article class="zm-task"@if ($exchange) x-show="!done.includes({{ $mission->id }})"@endif>
    <h3><span aria-hidden="true">{{ $icon }}</span> {{ $mission->studentTitle() }}</h3>
    @if ($exchange)
        @if (!$hybrid && !empty($mission->content['reason']))<p>{{ ct('activities', $mission->content['reason']) }}</p>@endif
        <p class="zm-task-goal">{{ $mission->exchangeTask() }}</p>
    @endif
    <div class="zm-task-foot">
        @if ($exchange)
            <button type="button" class="zm-btn" @click="doTask({{ $mission->id }})">{{ $mission->startLabel() }} →</button>
        @else
            <a class="zm-btn" href="{{ $mission->studentUrl() }}">{{ $mission->startLabel() }} →</a>
        @endif
        @if ($mission->until)
            <span class="zm-small">{{ \App\Support\Hybrid::text('engagement.easy_until', fn ($l) => ['date' => \Carbon\Carbon::parse($mission->until)->locale($l)->isoFormat('LL')]) }}</span>
        @endif
    </div>
</article>
