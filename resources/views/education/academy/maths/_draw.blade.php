{{-- One drawing of a maths lesson (App\Support\Maths\Lessons): a calculation, a bar cut into parts, jumps, a
     ticket, two amounts that grow together, things side by side or columns. Expects $draw. A value is
     ['say' => what is written, 'word' => maths.w.<word> under it, 'tone']; with keys, the things of 'tags' are
     the options of a question (data-choice). --}}
@php
    $word = fn ($value) => is_string($value) ? __('maths.w.' . $value) : (($value['word'] ?? null) ? __('maths.w.' . $value['word']) : null);
    $icon = fn ($emoji) => $emoji ? \App\Support\Icon::url($emoji) : null;
@endphp
@switch($draw['kind'])
    @case('sum')
        <div class="zm-sum">
            @foreach ($draw['parts'] as $part)
                @if (is_string($part))<i>{{ $part }}</i>
                @else<span @class(['zm-v', 'is-key' => $part['tone'] === 'key'])><b>{{ $part['say'] }}</b>@if ($word($part))<small>{{ $word($part) }}</small>@endif</span>@endif
            @endforeach
        </div>
        @break

    @case('bar')
        @php $grow = fn ($part) => 'flex-grow: ' . max(.001, abs($part[0]['v'])); @endphp
        <div class="zm-bar" @if ($draw['cuts']) style="--cuts: {{ $draw['cuts'] }}" @endif>
            @if ($draw['all'])<div class="zm-bar-all"><b>{{ $draw['all']['say'] }}</b>@if ($word($draw['all']))<small>{{ $word($draw['all']) }}</small>@endif</div>@endif
            @if (collect($draw['parts'])->contains(fn ($part) => $part[2] ?? null))
                <div class="zm-bar-row zm-bar-over">@foreach ($draw['parts'] as $part)<em style="{{ $grow($part) }}">{{ $part[2]['say'] ?? '' }}</em>@endforeach</div>
            @endif
            <div @class(['zm-bar-row', 'zm-bar-box', 'has-cuts' => $draw['cuts']])>
                @foreach ($draw['parts'] as $part)
                    <span class="is-{{ $part[1] }}" style="{{ $grow($part) }}">@if ($part[4] ?? null)<img src="{{ $icon($part[4]) }}" alt="">@endif<b>{{ ($part[3] ?? false) ? '' : $part[0]['say'] }}</b></span>
                @endforeach
            </div>
            @if (collect($draw['parts'])->contains(fn ($part) => $word($part[0])))
                <div class="zm-bar-row zm-bar-under">@foreach ($draw['parts'] as $part)<small style="{{ $grow($part) }}">{{ $word($part[0]) }}</small>@endforeach</div>
            @endif
        </div>
        @break

    @case('jumps')
        <div @class(['zm-jumps', 'is-long' => count($draw['stops']) > 4])>
            @foreach ($draw['stops'] as $i => $stop)
                @if ($i)<span class="zm-jump"><em>+{{ $draw['jumps'][$i - 1]['say'] }}</em><svg viewBox="0 0 100 30" preserveAspectRatio="none" aria-hidden="true"><path d="M2 28C22 2 78 2 97 25"/><path class="zm-tip" d="M88 24l10 3-2-11"/></svg></span>@endif
                <span @class(['zm-stop', 'is-key' => $stop['tone'] === 'key'])><b>{{ $stop['say'] }}</b>@if ($word($stop))<small>{{ $word($stop) }}</small>@endif</span>
            @endforeach
        </div>
        @break

    @case('near')
        @php
            $at = fn ($v) => round(($v - $draw['from']) / ($draw['to'] - $draw['from']) * 100, 2);
            [$a, $b] = [$at($draw['value']['v']), $at($draw['rounded']['v'])];
        @endphp
        <div class="zm-near">
            <span class="zm-near-line"></span>
            @for ($tick = $draw['from']; $tick <= $draw['to']; $tick += $draw['step'])
                <span @class(['zm-tick', 'is-key' => abs($tick - $draw['rounded']['v']) < .001]) style="left: {{ $at($tick) }}%"><b>{{ \App\Support\Money::number($tick, 0) }}</b></span>
            @endfor
            <span class="zm-dot" style="left: {{ $a }}%"><b>{{ $draw['value']['say'] }}</b></span>
            <span @class(['zm-to', 'is-back' => $b < $a]) style="left: {{ min($a, $b) }}%; width: {{ abs($b - $a) }}%"></span>
        </div>
        @break

    @case('rows')
        <table class="zm-rows">
            @if ($draw['other'])<thead><tr><th></th><th></th>@foreach ($draw['other'] as $one)<th>{{ __('maths.w.' . $one) }}</th>@endforeach</tr></thead>@endif
            <tbody>
                @foreach ($draw['rows'] as $row)
                    <tr><td class="zm-rows-pic">@if ($icon($row[0]))<img src="{{ $icon($row[0]) }}" alt="">@endif</td><th scope="row">{{ $word($row[1]) }}</th><td>{{ $row[1]['say'] }}</td>@isset($row[2])<td class="is-key">{{ $row[2]['say'] }}</td>@endisset</tr>
                @endforeach
            </tbody>
            @if ($draw['total'])<tfoot><tr><td></td><th scope="row">{{ $word($draw['total']) }}</th>@if ($draw['other'])<td></td>@endif<td>{{ $draw['total']['say'] }}</td></tr></tfoot>@endif
        </table>
        @break

    @case('ratio')
        <div class="zm-ratio">
            @foreach ($draw['columns'] as $i => $column)
                @if ($i)<span class="zm-times">@foreach ([0, 1] as $row)<em>× {{ $draw['steps'][$i - 1]['say'] }}<svg viewBox="0 0 60 14" aria-hidden="true"><path d="M2 7h52M46 1l9 6-9 6"/></svg></em>@endforeach</span>@endif
                <span class="zm-pair">@foreach ($column as $value)<span class="zm-v"><b>{{ $value['say'] }}</b>@if ($word($value))<small>{{ $word($value) }}</small>@endif</span>@endforeach</span>
            @endforeach
        </div>
        @break

    @case('tags')
        <div @class(['zm-tags', 'is-many' => count($draw['tags']) > 3])>
            @foreach ($draw['tags'] as $key => $tag)
                @php
                    [$picture, $big, $small, $sticker] = $tag + [null, null, null, null];
                    $choice = is_string($key);
                @endphp
                <{{ $choice ? 'button type=button data-choice=' . $key : 'div' }} class="zm-tag">
                    @if ($icon($picture))<img src="{{ $icon($picture) }}" alt="">@endif
                    <b>{{ $big['say'] }}</b>@if ($word($big))<small>{{ $word($big) }}</small>@endif
                    @if ($small)<span>{{ is_string($small) ? $word($small) : trim($small['say'] . ' ' . $word($small)) }}</span>@endif
                    @if ($sticker)<em>{{ $sticker['say'] }}@if ($word($sticker)) <small>{{ $word($sticker) }}</small>@endif</em>@endif
                </{{ $choice ? 'button' : 'div' }}>
            @endforeach
        </div>
        @break

    @case('cols')
        @php $most = max(array_map(fn ($col) => $col[0]['v'], $draw['cols'])); @endphp
        <div class="zm-cols">
            @foreach ($draw['cols'] as $col)
                <div><b>{{ $col[0]['say'] }}</b>
                    <span style="height: calc({{ round($col[0]['v'] / $most, 4) }} * var(--h))">@if ($col[2] ?? 0)<i style="height: {{ round($col[2] / $col[0]['v'] * 100, 2) }}%"></i>@endif</span>
                    <small>{{ is_string($col[1]) ? $word($col[1]) : $col[1]['say'] }}</small></div>
            @endforeach
        </div>
        @break
@endswitch
