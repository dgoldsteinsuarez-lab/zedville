{{-- How the class's referendum ended (App\Services\ReferendumResult), rendered in the reader's language when the
     letter is opened (App\Models\Mailbox). $referendum: its id. First what would happen with the answer that won,
     then with the other one; a tutor's own says what the tutor wrote. --}}
@php
    $item = \App\Models\Referendum::find($referendum ?? 0);
    $count = $item ? $item->tally() : ['result' => 'none', 'total' => 0];
    $texts = $item ? $item->consequences() : [];
    $sides = array_filter($count['result'] === 'no' ? ['no', 'yes'] : ['yes', 'no'], fn ($side) => !empty($texts[$side]));
@endphp
<p><strong>{{ __('mail.dear', ['name' => $user->display_name]) }}</strong></p>
@if ($item && $count['total'])
    <p>{{ __('mail.referendum-result.over', ['question' => $item->title()]) }}</p>
    <p style="font-size: 18px">🗳️ {!! __('mail.referendum-result.' . $count['result'], [
        'percent' => \App\Services\PriceRise::pct($count[$count['result'] . '_pct'] ?? 0, false),
        'votes' => trans_choice('cityhall.votes', $count['total']),
    ]) !!}</p>
    @if ($item->changesMoney())
        {{-- «Broken windows»: what happens now, and not what would happen --}}
        @if ($count['result'] === 'tie')<p>{{ __('mail.vandalism.after_tie') }}</p>@endif
        <p>{{ $count['result'] === 'yes'
            ? \App\Support\Hybrid::text('mail.vandalism.after_yes', fn ($l) => ['date' => \App\Services\BrokenWindows::payDay($item)->locale($l)->isoFormat('LL'), 'fee' => zeds(\App\Services\BrokenWindows::FEE)])
            : __('mail.vandalism.after_no') }}</p>
    @else
    @foreach ($sides as $side)
        <p><strong>{{ __('mail.referendum-result.would_' . $side) }}</strong><br>
            @if (count($texts[$side]) > 1)
                🌟 {{ __('mail.referendum-result.good') }} {{ $texts[$side][0] }}<br>
                🏷️ {{ __('mail.referendum-result.costs') }} {{ $texts[$side][1] }}
            @else
                {!! nl2br(e(reset($texts[$side]))) !!}
            @endif</p>
    @endforeach
    <p>{{ __('referendums.opinion') }}</p>
    @endif
@endif
<p><a href="{{ route('education.civic-chamber') }}">{{ __('mail.referendum-result.link') }}</a></p>
<br>
<p>{{ __('mail.sincerely') }}<br><strong>{{ __('mail.city_hall') }}</strong></p>
