{{-- The quotes the students propose for their city (App\Models\CityProposal): on the page «City quote» and on each Grade's.
     $quotes: with proposer (and grade when $withGrade, and its school when they can be of several: $schools, id => name). The one its Grade reads now can be taken away: the one before it, or
     Zedville's own, comes back. --}}
@php
    $withGrade ??= false;
    $schools ??= collect();
    $shown = $quotes->pluck('grade_id')->unique()->map(fn ($grade) => \App\Models\CityProposal::current($grade)?->id)->filter();
@endphp
<div class="table-responsive">
<table class="table mb-0 align-middle zv-table">
    <thead><tr>@if ($withGrade)<th>Grade</th>@endif<th>Quote</th><th class="text-nowrap">Proposed by</th><th>State</th><th></th></tr></thead>
    <tbody>
    @forelse ($quotes as $quote)
        <tr>
            @if ($withGrade)<td class="text-nowrap">{{ $quote->grade->name ?? '—' }}@if ($schools->count() > 1)<span class="zv-under">{{ $schools->get((int) $quote->sid) }}</span>@endif</td>@endif
            <td>“{{ $quote->value }}”</td>
            <td>{{ $quote->proposer->nickname ?? '—' }}</td>
            <td>
                @if ($quote->status === 'pending')<span class="zv-tag zv-tag--amber">Waits for your answer</span>
                @elseif ($shown->contains($quote->id))<span class="zv-tag zv-tag--green">On the website now</span>
                @else<span class="zv-tag">{{ $quote->status === 'approved' ? 'Shown before' : 'Not chosen' }}</span>@endif
            </td>
            <td>
                @if ($quote->status === 'pending' || $shown->contains($quote->id))
                    <div class="zv-row-do">
                        @if ($quote->status === 'pending')
                            <form method="POST" action="{{ route('admin.city-proposals.approve', $quote->id) }}">@csrf<button class="btn btn-sm btn-primary">Approve</button></form>
                        @endif
                        <form method="POST" action="{{ route('admin.city-proposals.reject', $quote->id) }}">@csrf<button class="btn btn-sm btn-outline-danger">{{ $quote->status === 'pending' ? 'Reject' : 'Take it away' }}</button></form>
                    </div>
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="{{ $withGrade ? 5 : 4 }}" class="text-muted p-3">No student has proposed one yet. Until then everybody reads Zedville's own: “{{ __('cityhall.default_quote', [], 'en') }}” John C. Maxwell</td></tr>
    @endforelse
    </tbody>
</table>
</div>
