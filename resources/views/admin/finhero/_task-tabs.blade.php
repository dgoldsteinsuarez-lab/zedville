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
        <a class="nav-link {{ request()->is('admin/finhero/activities') ? 'active' : '' }}" href="{{ url('admin/finhero/activities') }}">Tasks</a>
    </li>
    @unless ($saverLevel)
        <li class="nav-item">
            <a class="nav-link {{ request()->is('admin/education/monthly-budget-activity*') ? 'active' : '' }}" href="{{ url('admin/education/monthly-budget-activity') }}">Needs, Wants &amp; Savings Match</a>
        </li>
    @endunless
</ul>
@if ($saverLevel)
    <details class="zv-how"><summary>Which task goes with what</summary>
        <p>From the Intermediate on there are no 50/30/20 tasks (Tasks 3 and 4, the Match): the students save as much as they can, and Task 5, «How much have I saved?», is their look at it each month. The list shows the level's own tasks first and the others under «Other levels»: you can give those too.</p>
        <ul>
            <li>Intermediate, month 1: Task 18, the two kinds of taxes, when the youth tax begins.</li>
            <li>Intermediate, from month 2: Tasks 9 and 11, the price rise.</li>
            <li>Intermediate, month 3: Tasks 7 and 17, compound interest. Task 17 uses the student's own Money Market.</li>
            <li>Advance: also Tasks 6, 8, 10, 12 to 14 and 16, «Compare two loans». Task 15, «Choose your health insurance», is Required in its first month: whoever has none when that month ends gets the Basic plan from the City Hall.</li>
        </ul>
    </details>
@endif
