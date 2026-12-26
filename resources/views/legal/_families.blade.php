{{-- The school's letter to its families: one page to print, with a second one for the consent only where the tutors see the moods. --}}
@php
    $mood = $contract?->mood() ?? 'class';
    $rows = collect($text['rows'])->except(match ($mood) { 'off' => ['mood', 'mood_tutor'], 'tutor' => ['mood'], default => ['mood_tutor'] })->except($contract && !$contract->dpo ? ['dpo'] : []);
@endphp
@unless ($contract)<p class="lg-noprint" style="padding: 12px 16px; border-radius: 12px; background: #EAF6FD; color: #12395C; font-weight: 600">{{ $text['hint'] }}</p>@endunless
<p>{{ $text['hello'] }}</p>
<p>{{ $text['intro'] }}</p>
@include('legal._rows', ['rows' => $rows->values()->all()])
<p>{{ $h($text['more']) }}</p>
<p>{{ $text['bye'] }}<br><strong>{{ $h(':school') }}</strong></p>
@if ($mood === 'tutor')
    @php $consent = $text['consent']; @endphp
    <section class="lg-consent">
        <h2>{{ $consent['title'] }}</h2>
        <p>{{ $consent['text'] }}</p><p>{{ $consent['note'] }}</p>
        <div class="lg-lines">@foreach (['student', 'adult', 'date', 'signature', 'student_signature'] as $line)<span>{{ $consent[$line] }}</span>@endforeach</div>
    </section>
    <style>.lg-consent { margin-top: 26px; padding-top: 4px; border-top: 2px dashed #B9C7C1; } .lg-lines { display: grid; grid-template-columns: 1fr 1fr; gap: 44px 30px; margin-top: 44px; } .lg-lines span { border-top: 1px solid #33443E; padding-top: 5px; font-size: 14px; } @media print { .lg-consent { break-before: page; border: 0; } .lg-lines span { font-size: 9.5pt; } }</style>
@endif
