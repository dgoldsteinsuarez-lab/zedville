@extends('layouts.admin')

@section('title', 'Referendums')

@section('content')
{{-- The city's referendums (Daniel, 2026-12-24; App\Services\CityReferendums): the class's three of the year, that
     Zedville opens by itself, the three for a second year at the level, and every one that has been held. --}}
@php
    use App\Models\Referendum;
    use App\Services\ReferendumActivity;
    use App\Support\ReferendumCatalogue;
    $as = ReferendumActivity::as($class);
    $day = fn ($date) => $date ? $date->format('j F Y') : '—';
    $result = function ($referendum) {
        $count = $referendum->tally();

        return match ($count['result']) {
            'none' => 'Nobody voted',
            'tie' => 'A tie, ' . $count['total'] . ' votes',
            default => ucfirst($count['result']) . ' won with ' . $count[$count['result'] . '_pct'] . '% of ' . $count['total'] . ($count['total'] === 1 ? ' vote' : ' votes'),
        };
    };
    $turnout = fn ($referendum) => $referendum->votes()->count() . ' of ' . $referendum->voters()->count() . ' have voted';
    [$thisYear, $nextYear] = [$plan->where('turn', true), $plan->where('turn', false)];
@endphp
<style>
    .ar-list { padding-left: 20px; list-style: disc; } .ar-list li { margin-bottom: 4px; line-height: 1.5; }
    .ar-row { display: grid; grid-template-columns: 136px minmax(0, 1fr) 210px auto; gap: 8px 18px; align-items: start; padding: 14px 16px; border-top: 1px solid #E3EAE7; } .ar-row:first-child { border-top: 0; }
    .ar-row > b { font-size: 15px; line-height: 1.5; } .ar-ask { display: flex; gap: 12px; } .ar-ask > .zi3 { width: 34px; height: 34px; flex: none; font-size: 26px; line-height: 34px; } .ar-ask > div { min-width: 0; flex: 1; }
    .ar-ask h3 { margin: 0; font-size: 16px; font-weight: 700; line-height: 1.4; text-transform: none; } .ar-small { font-size: 14px; color: #55645F; line-height: 1.45; }
    .ar-tag { display: inline-block; padding: 2px 10px; border-radius: 99px; background: #ECEFEE; color: #42514C; font-size: 13px; font-weight: 600; line-height: 1.6; } .ar-tag--open { background: #DFF5EC; color: #075E45; } .ar-tag--soon { background: #E0ECFF; color: #1E3A8A; }
    .ar-do { display: flex; flex-wrap: wrap; gap: 6px; justify-content: flex-end; min-width: 170px; } .ar-do form { margin: 0; }
    .ar-read { margin-top: 6px; } .ar-read summary { cursor: pointer; font-size: 14px; font-weight: 600; color: #0B6B53; } .ar-read dl { margin: 10px 0 0; padding: 12px 16px; border-radius: 10px; background: #F5F9F8; font-size: 14px; line-height: 1.5; } .ar-read dt { font-weight: 700; } .ar-read dd { margin: 0 0 8px; } .ar-read dd:last-child { margin: 0; } .ar-not { color: #6B7A75; margin-left: 6px; }
    .ar-more > summary { cursor: pointer; padding: 12px 16px; border-top: 1px solid #E3EAE7; font-weight: 600; background: #FAFCFB; }
    .ar-as { display: flex; flex-wrap: wrap; gap: 8px 12px; align-items: center; padding: 14px 16px; background: #F5F9F8; border-bottom: 1px solid #E3EAE7; } .ar-as label { margin: 0; font-weight: 600; } .ar-as select { width: auto; } .ar-as .ar-small { flex: 1 1 300px; }
    @media (max-width: 991px) { .ar-row { grid-template-columns: minmax(0, 1fr); } .ar-do { justify-content: flex-start; } }
</style>
<div class="container-fluid">
    <details class="zv-how"><summary>How it works</summary>
        <p>Zedville asks each class three questions a year. Each one opens by itself on the 1st of its month and closes at the end of it: students vote any day of the month. It is an activity of about {{ ReferendumActivity::MINUTES }} minutes.</p>
        <ul>
            <li><strong>Before voting,</strong> a student sees only the question and how things are today. <strong>After voting,</strong> they say what could happen with a Yes and with a No: the good side and the cost, each time one of two short answers. Then they read about a real place that tried it.</li>
            <li><strong>The result</strong> comes out when it closes. Each student gets a letter in the Zedville mailbox: who won, and what it would bring, good and bad. It is also in the Civic Chamber and, for a month, in City Hall. It changes no price and no account, except in the vote about the broken windows, which says so.</li>
            <li><strong>The vote is secret.</strong> Here you see how many have voted and, once it has closed, the result. Never who voted what.</li>
            @if ($canAct)<li><strong>You decide:</strong> take one out, open it another day or ask a question of your own.</li>@endif
        </ul>
    </details>

    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

    <div class="card mb-4" id="zedville">
        <div class="card-header d-flex flex-wrap align-items-center gap-2">
            <strong class="me-auto">1. Zedville's referendums</strong>
            @if ($classes->count() > 1)
                <form method="GET" action="{{ route('admin.referendum.index') }}" class="d-flex align-items-center gap-2">
                    <label for="ar-class" class="mb-0">Class</label>
                    <select class="form-select form-select-sm" id="ar-class" name="class" onchange="this.form.submit()">
                        @foreach ($classes as $one)<option value="{{ $one->id }}" @selected($one->is($class))>{{ $one->label }}</option>@endforeach
                    </select>
                </form>
            @elseif ($class)
                <span>{{ $class->label }}</span>
            @endif
        </div>
        {{-- an activity of the class, or only a vote (App\Services\ReferendumActivity) --}}
        @if ($class)
            <form method="POST" action="{{ route('admin.referendum.activity', $class) }}" class="ar-as">
                @csrf
                <label for="ar-as">In {{ $class->label }}, a referendum is</label>
                <select class="form-select form-select-sm" id="ar-as" name="as" @disabled(!$canAct) onchange="this.form.requestSubmit()">
                    @foreach (['optional' => 'an Optional activity', 'required' => 'a Required activity', 'none' => 'only a vote'] as $value => $name)<option value="{{ $value }}" @selected($as === $value)>{{ $name }}</option>@endforeach
                </select>
                <span class="ar-small">{{ [
                    'optional' => 'It is on the class calendar and counts for the badge. Nobody is fined.',
                    'required' => 'It is on the class calendar and counts for the badge.' . ($fine > 0 ? ' Whoever has not done it by its last day is fined Ƶ ' . number_format($fine, 0) . '.' : ''),
                    'none' => 'It is not on the class calendar. Students still see it on their Home page and in City Hall.',
                ][$as] }}</span>
            </form>
        @endif
        @if (!$class)
            <div class="card-body text-muted">There are no classes yet.</div>
        @elseif ($plan->isEmpty())
            <div class="card-body text-muted">This class's Grade has no level yet. Give it one and its referendums will appear here.</div>
        @else
            @foreach ($thisYear as $item)@include('admin.civic-chamber.referendum._zedville')@endforeach
            <details class="ar-more">
                <summary>For a second year at this level ({{ $nextYear->count() }})</summary>
                <p class="ar-small px-3 pt-3 mb-0">A class that stays in {{ $class->grade->level->name }} for another year gets these by itself.{{ $canAct ? ' You can also open one now.' : '' }}</p>
                @foreach ($nextYear as $item)@include('admin.civic-chamber.referendum._zedville')@endforeach
            </details>
        @endif
    </div>

    <div class="card mb-4">
        <div class="card-header d-flex flex-wrap align-items-center gap-2">
            <strong class="me-auto">2. All the referendums</strong>
            @if ($canAct)<a href="{{ route('admin.referendum.create') }}" class="btn btn-primary btn-sm">+ Ask your own question</a>@endif
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr><th>Question</th><th>Who votes</th><th>Dates</th><th>Votes</th><th></th></tr></thead>
                <tbody>
                    @forelse ($referendums as $referendum)
                        @php $state = $referendum->state(); @endphp
                        <tr>
                            <td style="min-width: 260px"><strong>{{ $referendum->title('en') }}</strong>
                                <div class="ar-small">{{ $referendum->isZedvilles() ? 'Zedville' : 'Your own question' }}{{ $asActivity[$referendum->id] ? ' · ' . $asActivity[$referendum->id] : '' }}</div></td>
                            <td>{{ $names[$referendum->id] }}</td>
                            <td><span @class(['ar-tag', 'ar-tag--open' => $state === Referendum::OPEN, 'ar-tag--soon' => $state === Referendum::SOON])>{{ ucfirst($state) }}</span>
                                <div class="ar-small">{{ match (true) { $state === Referendum::SOON => 'opens ' . $day($referendum->start_date), $referendum->end_date === null => 'no last day', default => ($state === Referendum::OPEN ? 'until ' : '') . $day($referendum->end_date) } }}</div></td>
                            <td>{{ $state === Referendum::CLOSED ? $result($referendum) : ($state === Referendum::OPEN ? $turnout($referendum) : '—') }}</td>
                            <td>
                                @if ($changes->contains($referendum->id))
                                    <div class="ar-do">
                                        @if ($state === Referendum::OPEN)<form method="POST" action="{{ route('admin.referendum.close', $referendum->id) }}" onsubmit="return confirm('Close it now? Students can no longer vote and the result comes out.')">@csrf<button class="btn btn-sm btn-outline-primary">Close now</button></form>@endif
                                        <a href="{{ route('admin.referendum.edit', $referendum->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                        <form method="POST" action="{{ route('admin.referendum.destroy', $referendum->id) }}" onsubmit="return confirm('Its votes are deleted too. Go on?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">{{ $referendum->isZedvilles() ? 'Take out' : 'Delete' }}</button></form>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-muted">None has opened yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($referendums->hasPages())<div class="card-body">{{ $referendums->links() }}</div>@endif
    </div>
</div>
@endsection
