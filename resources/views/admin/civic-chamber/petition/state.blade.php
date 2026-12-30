{{-- how a petition stands, in a word --}}
@php [$word, $tone] = ['pending' => ['Waiting for an answer', 'amber'], 'approved' => ['Approved', 'green'], 'rejected' => ['Rejected', 'red']][$petition->status] ?? ['Closed', '']; @endphp
<span @class(['zv-tag', 'zv-tag--' . $tone => $tone])>{{ $word }}</span>
