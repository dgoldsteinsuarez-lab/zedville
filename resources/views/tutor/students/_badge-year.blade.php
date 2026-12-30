{{-- The badge of the school year so far, beside the name of the history. Expects $last (the newest record) and $type. --}}
<span class="text-muted small">· the school year so far: {{ \App\Services\BadgeCorrection::levels($type)[$last->accumulated_badge ?: 'NONE'] }}, {{ (int) $last->accumulated_points }} {{ (int) $last->accumulated_points === 1 ? 'point' : 'points' }}</span>
