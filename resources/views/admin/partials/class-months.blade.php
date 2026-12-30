{{-- What some classes have, month by month, with what the Automation will give them (Daniel, 2026-12-30: «if there is an Automation,
     instead of showing the calendar, I should be able to also see the automation activities»). $classes, $months
     (App\Services\ClassMonths::of; null, too many classes) and $open, the month to see first. The months are changed by
     public/asset/admin/js/zv-admin.js, which also writes in the lists to choose from what data-automatic says. --}}
@php
    $one = $classes->count() === 1 ? $classes->first() : null;
    $plan = $months?->flatMap(fn ($month) => $month->groups->pluck('plan'))->filter()->unique()->sort();
    $open = $months && $months->has($open ?? '') ? $open : $months?->keys()->first();
    $level = $classes->first()->grade?->grade_level_id;
    $can = auth()->user()->isSuperAdmin();
    $rows = function ($items) {
        $visits = $items->where('automatic')->max('visit') > 1;
        $byPlan = $items->contains('automatic', true);

        // the Automation's by visit; in a class without it, all of them are by hand and the row says only whether they are Required
        return $items->groupBy(fn ($item) => match (true) {
            $byPlan && !$item->automatic && $item->kind !== 'ref' => 'By hand',
            !$item->required => 'Optional',
            $visits => 'Visit ' . max(1, $item->visit),
            default => 'Required',
        })->sortKeysUsing(fn ($a, $b) => strcmp(strtr($a, ['Required' => '0', 'Visit' => '0', 'Optional' => '1', 'By hand' => '2']), strtr($b, ['Required' => '0', 'Visit' => '0', 'Optional' => '1', 'By hand' => '2'])));
    };
@endphp
<section class="zv-months" data-automatic="{{ $months ? \App\Services\ClassMonths::automatic($months)->toJson() : '{}' }}" aria-label="What the class has already">
    <div class="zv-months-head">
        <b>What {{ $one ? $one->full_name . ' has' : 'these ' . $classes->count() . ' classes have' }}</b>
        @if ($plan?->isNotEmpty())<span class="zv-tag zv-tag--green">Automation, {{ $plan->count() > 1 ? 'plans' : 'plan' }} {{ $plan->implode(' and ') }}</span>@endif
        <span class="zv-months-go">
            @if ($can && $plan?->isNotEmpty())<a href="{{ route('admin.spending.automation', array_filter(['level' => $level, 'open' => $one?->id])) }}{{ $one ? '#class-' . $one->id : '' }}">Change {{ $one ? 'its' : 'their' }} months</a>@endif
            @if ($one)<a href="{{ url('admin/calendar') . '?class=' . $one->id }}">Calendar</a>@endif
        </span>
    </div>
    @if (!$months)
        <p>They are many: choose one class, or one grade, to see what it has.</p>
    @else
        <div class="zv-months-pick" role="group" aria-label="Month">
            @foreach ($months as $key => $month)
                <button type="button" data-month="{{ $key }}" aria-pressed="{{ $key === $open ? 'true' : 'false' }}" title="{{ $month->start->format('F Y') }}">{{ $month->start->format('M') }}@if ($month->start->isCurrentMonth()), now @endif <span title="{{ $month->count }} {{ \Illuminate\Support\Str::plural('activity', $month->count) }}">{{ $month->count }}</span></button>
            @endforeach
        </div>
        @foreach ($months as $key => $month)
            <div data-month-of="{{ $key }}" @if ($key !== $open) hidden @endif>
                @foreach ($month->groups as $group)
                    @if ($month->groups->count() > 1)<h4>{{ $group->classes->pluck('short_name')->implode(', ') }}</h4>@endif
                    @if ($group->away)
                        <p>{{ $group->away }}: {{ $group->plan ? 'the Automation gives nothing this month.' : 'there is hardly any class this month.' }}</p>
                    @elseif ($group->items->isEmpty())
                        <p>Nothing {{ $month->start->isCurrentMonth() ? 'this month' : 'in ' . $month->start->format('F') }} yet.</p>
                    @else
                        @foreach ($rows($group->items) as $name => $items)
                            <div class="za-group"><b>{{ $name }}</b><div>
                                @foreach ($items as $item)<span class="za-chip za-{{ $item->kind }}" title="{{ $item->where }} · {{ $item->required ? 'Required' : 'Optional' }}{{ $item->last ? ' · until ' . $item->last->format('j F') : '' }}">{{ $item->name }}@if ($name === 'By hand' || !$item->automatic && $item->last)<small>{{ $name === 'By hand' ? ($item->required ? 'Required, ' : 'Optional, ') : '' }}until {{ $item->last->format('j M') }}</small>@endif</span>@endforeach
                            </div></div>
                        @endforeach
                        @if ($group->plan && !$group->given)<p class="zv-months-when">The Automation puts them on the calendar on the first day of {{ $month->start->format('F') }}.</p>@endif
                    @endif
                @endforeach
            </div>
        @endforeach
    @endif
</section>
