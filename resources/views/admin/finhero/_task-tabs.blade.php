{{-- Needs, Wants & Savings Match is one of the FinHero tasks (Daniel,
     2026-10-31: "should be inside the FinHero Task Activity") - a tab of that
     screen, not a menu entry of its own. Its assignments still live in
     mba_position, so the tab opens its own form. From the Intermediate on there
     is no 50/30/20: no Match, and Task 5 "How much have I saved?" takes its
     place (Daniel, 2026-11-04). --}}
@php
    $workingOrder = (int) optional(\App\Support\AdminLevel::current())->sort_order;
    $saverLevel = $workingOrder >= \App\Support\Level::INTERMEDIATE;
@endphp
<ul class="nav nav-tabs mab-15">
    <li class="nav-item">
        <a class="nav-link {{ request()->is('admin/finhero/activities') ? 'active' : '' }}" href="{{ url('admin/finhero/activities') }}">{{ $saverLevel ? 'Tasks' : 'Tasks 1–4' }}</a>
    </li>
    @unless ($saverLevel)
        <li class="nav-item">
            <a class="nav-link {{ request()->is('admin/education/monthly-budget-activity*') ? 'active' : '' }}" href="{{ url('admin/education/monthly-budget-activity') }}">Needs, Wants &amp; Savings Match</a>
        </li>
    @endunless
</ul>
@if ($saverLevel)
    <p class="text-muted small mab-15">From the Intermediate on there are no 50/30/20 tasks (Tasks 3 and 4, the Match): students save as much as they can, and Task 5 "How much have I saved?" is their monthly look at it. The list shows this level's tasks first and the others under "Other levels", which can still be assigned. The Intermediate keeps one or two a theme (2026-11-09): Task 18 on the two kinds of taxes (month 1, with the youth tax), Tasks 9 and 11 on the price rise (from month 2), Tasks 7 and 17 on compound interest (month 3; Task 17 uses the student's own Money Market). The Advance adds Tasks 6, 8, 10, 12–14, Task 15 "Choose your health insurance" (Required in its first month: whoever has none when that month ends gets the Basic plan from the City Hall) and Task 16 "Compare two loans".</p>
@endif
