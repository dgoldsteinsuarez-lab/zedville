{{-- A month of a student of the Junior or the Rookie who does everything, at the salary of now and at the one being written: what
     each thing costs and how much of the salary it makes. $now, $new (or null): [salary, rows, total, share] of Admin\CitySalaryController. --}}
@php
    $z = fn ($amount) => "Ƶ\u{00A0}" . number_format($amount);
    $percent = fn ($share) => floor($share * 100) . '%';
    $new = $new && $new['salary'] !== $now['salary'] ? $new : null;
    $share = ($new ?? $now)['share'];
    $goal = round(\App\Services\MonthEndPenaltyService::ENOUGH * 100) . '%';
    $names = [
        'bills' => ['Bills', 'rent, school, electricity, water and internet'],
        'shopping' => ['Shopping', 'as usual in the survey'],
        'fund' => ['Emergency Fund', '20% of the salary'],
        'donation' => ['Donation', '4% of the salary, the least'],
        'plan' => ['Plan of the month', 'the cheapest one'],
        'activity' => ['A Spending activity', 'the cheapest Low one'],
    ];
@endphp
<table class="zvs-table">
    <thead><tr><td></td><th scope="col">Now</th>@if ($new)<th scope="col" class="zvs-new">With {{ $z($new['salary']) }}</th>@endif</tr></thead>
    <tbody>
        @foreach ($names as $key => [$name, $what])
            <tr><th scope="row">{{ $name }} <small>{{ $what }}</small></th><td>{{ $z($now['rows'][$key]) }}</td>
                @if ($new)<td @class(['zvs-new', 'is-other' => round($new['rows'][$key]) !== round($now['rows'][$key])])>{{ $z($new['rows'][$key]) }}</td>@endif</tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr><th scope="row">In all</th><td>{{ $z($now['total']) }}</td>@if ($new)<td class="zvs-new">{{ $z($new['total']) }}</td>@endif</tr>
        <tr class="zvs-share"><th scope="row">Of the salary</th><td>{{ $percent($now['share']) }}</td>@if ($new)<td class="zvs-new">{{ $percent($new['share']) }}</td>@endif</tr>
    </tfoot>
</table>
@if ($share > 1)
    <p class="zvs-says is-bad"><strong>It isn't enough.</strong> A student who does everything would have to pay more than the salary.</p>
@elseif ($share < .8)
    <p class="zvs-says is-low"><strong>A lot of money would be left over.</strong> The guide is about {{ $goal }}. The bills and the prices don't go up with the salary: if you want the students to spend as much of it as now, make the plans of the month and the shopping lists dearer too.</p>
@else
    <p class="zvs-says"><strong>It fits.</strong> Whoever does everything can pay it all, and a dearer plan or activity takes them close to {{ $goal }}, the guide.</p>
@endif
