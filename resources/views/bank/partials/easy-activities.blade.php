{{-- The bank's Zedville missions still to do, while they run for the student's class (Admin > Engagement >
     Bank activities): what to do, step by step. Once done they're gone (Daniel, 2026-12-22: "It did not disappear
     after finishing them"). $link: show the button that opens it. --}}
@foreach ($easyActivities as $activity)
    <section class="zb-card zb-task" aria-labelledby="zb-task-{{ $activity->id }}">
        <h2 id="zb-task-{{ $activity->id }}">{{ $activity->studentTitle() }}</h2>
        <ol class="zb-task-steps">
            @foreach ($activity->steps() as $step)
                <li>{{ $step }}</li>
            @endforeach
        </ol>
        <div class="zb-task-foot">
            @if ($activity->until)
                <span class="zb-small">{{ \App\Support\Hybrid::text('engagement.easy_until', fn ($l) => ['date' => \Carbon\Carbon::parse($activity->until)->locale($l)->isoFormat('LL')]) }}</span>
            @endif
            @if ($link ?? false)
                <a class="themeBtn" href="{{ $activity->studentUrl() }}">{{ $activity->startLabel() }} →</a>
            @endif
        </div>
    </section>
@endforeach
