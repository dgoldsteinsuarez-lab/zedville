{{-- A class's practice election, for its tutor and for Admin (App\Services\Elections::lastOf): how many have voted and, when its
     days are over, the class's result. Never what anybody voted: Zedville doesn't keep it. Expects $election. --}}
@php
    $names = fn ($vote) => $vote === 'blank' ? 'Blank' : __("kiosk.parties.$vote.name", [], 'en');
    $result = $election->result;
@endphp
<strong>Elections in Zedland:</strong> {{ $result->voted }} of {{ max($election->students, $result->voted) }} voted.
@if ($result->state === 'open') The result comes out on {{ $election->event->end->format('j F Y') }}.
@elseif ($result->state === 'few') Fewer than five voted, so the result isn’t shown: it would tell what somebody voted.
@else {{ $result->winner ? $names($result->winner) . ' won' : 'It was a tie' }}@if ($result->clear), and nearly everybody voted the same.@else: {{ collect($result->shares)->map(fn ($share, $vote) => $names($vote) . ' ' . round($share * 100) . '%')->implode(', ') }}.@endif
@endif
{{ ' ' }}<span class="text-muted">The vote is secret, also for tutors.</span>
