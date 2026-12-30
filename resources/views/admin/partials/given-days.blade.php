{{-- The first and the last day of what a class has, and whether it is on now, coming or over (App\Support\GiveDates). $row: start_date and end_date --}}
<td class="text-nowrap">{{ \App\Support\GiveDates::show($row->start_date) }}</td>
<td class="text-nowrap">{{ \App\Support\GiveDates::show($row->end_date) }}
    @if (!($row->is_active ?? true))<span class="zv-tag zv-tag--amber" title="The students don’t see it">Hidden</span>
    @else @switch(\App\Support\GiveDates::state($row)) @case('now')<span class="zv-tag zv-tag--green">On now</span>@break @case('coming')<span class="zv-tag zv-tag--blue">Coming</span>@break @default<span class="zv-tag">Over</span>@endswitch @endif</td>
