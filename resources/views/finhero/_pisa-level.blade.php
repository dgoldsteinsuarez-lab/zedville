{{-- The PISA levels a FinHero Task works on (App\Support\FinheroTaskCatalog::PISA; Daniel, 2026-11-15: "añadir a
     las actividades viejas y nuevas el nivel correspondiente de PISA"), and the way to the Academy's lesson with the
     maths it needs, if there is one (App\Support\Maths; Daniel, 2026-12-25: "para saber resolver las actividades").
     Needs $activityKey (task_1...). --}}
@php
    $pisaLevels = \App\Support\FinheroTaskCatalog::pisa($activityKey ?? '');
    $mathsLesson = \App\Support\Maths::forTask($activityKey ?? '');
@endphp
@if ($pisaLevels)
    <span class="zv-pisa-level" style="display:inline-block;padding:3px 11px;border-radius:999px;background:#E7F6F1;color:#0B5E47;font:700 13px/1.5 'Open Sans',Arial,sans-serif;vertical-align:middle;white-space:nowrap">
        {{ $pisaLevels[0] === $pisaLevels[1] ? __('quiz.pisa', ['level' => $pisaLevels[0]]) : __('quiz.pisa_range', ['from' => $pisaLevels[0], 'to' => $pisaLevels[1]]) }}
    </span>
@endif
@if ($mathsLesson)
    <a href="{{ route('academy.maths.lesson', [$mathsLesson, 'task' => str_replace('_', '-', $activityKey)]) }}" style="display:inline-block;padding:3px 12px;border-radius:999px;background:#FFF1D0;color:#6B4300;font:700 13px/1.5 'Open Sans',Arial,sans-serif;vertical-align:middle;white-space:nowrap;text-decoration:none"><span aria-hidden="true">🧮</span> {{ __('maths.help') }} →</a>
@endif
