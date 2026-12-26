{{-- One of the class's six ($item, from CityReferendums::plan): its month, its texts to read, and what can be done with it. --}}
@php
    use App\Models\Referendum;
    use App\Support\ReferendumCatalogue;
    [$key, $row, $state] = [$item['key'], $item['row'], $item['state']];
    $text = ReferendumCatalogue::text($key, 'en');
    [$sourceName, $sourceUrl] = ReferendumCatalogue::source($key);
    $button = fn (string $do) => route('admin.referendum.zedville', [$class, $key, $do]);
    $votes = $row && $state === Referendum::OPEN ? $row->votes()->count() : 0;
@endphp
<div class="ar-row" id="ar-{{ $key }}">
    <b>{{ $row && $state !== Referendum::SKIPPED ? $row->start_date->format('F Y') : ($item['month'] ? $item['month']->format('F') . ($item['turn'] ? ' ' . $item['month']->format('Y') : '') : 'No month') }}</b>
    <div class="ar-ask"><x-icon3d :e="ReferendumCatalogue::icon($key)" />
        <div><h3>{{ $text['q'] }}</h3><div class="ar-small">{{ ReferendumCatalogue::about($key) }}</div>
            <details class="ar-read"><summary>Read it</summary>
                <dl><dt>On the ballot</dt><dd>Today: {{ $text['now'] }}</dd>
                    @foreach (['yes' => 'With a Yes', 'no' => 'With a No'] as $vote => $name)
                        <dt>{{ $name }}, after voting: the student chooses</dt>
                        <dd>@foreach (['The good side', 'What it costs'] as $i => $side){{ $side }}: ✓ {{ $text[$vote][$i] }} <span class="ar-not">✗ {{ $text[$vote . '_not'][$i] }}</span>@if (!$i)<br>@endif @endforeach</dd>
                    @endforeach
                    <dt>In real life: {{ $text['where'] }}</dt><dd>{{ implode(' ', $text['real']) }}<br><a href="{{ $sourceUrl }}" target="_blank" rel="noopener">{{ $sourceName }}</a></dd></dl>
            </details></div></div>
    <div>
        @if ($item['turn'])
            <span @class(['ar-tag', 'ar-tag--open' => $state === Referendum::OPEN, 'ar-tag--soon' => $state === Referendum::SOON])>{{ [Referendum::OPEN => 'Open', Referendum::SOON => 'Opens by itself', Referendum::CLOSED => 'Closed', Referendum::SKIPPED => 'Taken out', 'missed' => 'Not held'][$state] }}</span>
            <div class="ar-small">{{ match ($state) {
                Referendum::OPEN => 'until ' . $day($row->end_date) . ' · ' . $turnout($row),
                Referendum::SOON => 'on ' . $day($row ? $row->start_date : $item['month']),
                Referendum::CLOSED => $result($row),
                Referendum::SKIPPED => 'It will not open',
                default => $item['month'] ? 'Its month has passed' : 'The class was on Autopilot',
            } }}</div>
        @endif
    </div>
    <div class="ar-do">
        @if ($canAct)
            @if (in_array($state, [Referendum::SOON, 'missed'], true))<form method="POST" action="{{ $button('open') }}">@csrf<button class="btn btn-sm btn-outline-primary">Open now</button></form>@endif
            @if ($state === Referendum::OPEN)<form method="POST" action="{{ route('admin.referendum.close', $row->id) }}" onsubmit="return confirm('Close it now? Students can no longer vote and the result comes out.')">@csrf<button class="btn btn-sm btn-outline-primary">Close now</button></form>@endif
            @if ($item['turn'] && in_array($state, [Referendum::SOON, Referendum::OPEN], true))<form method="POST" action="{{ $button('out') }}" @if ($votes) onsubmit="return confirm('{{ $votes }} already voted and their votes are deleted. Go on?')" @endif>@csrf<button class="btn btn-sm btn-outline-danger">Take out</button></form>@endif
            @if ($state === Referendum::SKIPPED)<form method="POST" action="{{ $button('back') }}">@csrf<button class="btn btn-sm btn-outline-primary">Put it back</button></form>@endif
        @endif
    </div>
</div>
