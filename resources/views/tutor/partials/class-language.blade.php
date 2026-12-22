{{-- A class's language in one line: which one, whether students may switch, and its level. Expects $class. --}}
{{ config('zedville.languages')[$class->default_language ?? 'en'] ?? strtoupper($class->default_language ?? 'en') }}
@if (($class->language_mode ?? 'free') === 'locked')
    <span class="badge bg-warning text-dark">&#128274; Only this language</span>
@else
    <span class="badge bg-light text-dark border">Students can switch</span>
@endif
@if (($class->language_level ?? 'standard') === 'beginner')
    <span class="badge bg-info text-dark">Beginner</span>
@elseif (($class->language_level ?? 'standard') === 'hybrid')
    <span class="badge bg-success">Hybrid + English</span>
@endif
