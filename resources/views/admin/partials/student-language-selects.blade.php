{{-- One student's language and level, "as the class" until someone chooses: App\Support\StudentLanguage.
     Expects $student and $wrap: how each select is wrapped, ['open html', 'close html'] for a table row or a form. --}}
@php
    $languages = config('zedville.languages');
    $classLanguage = $student->gradeRelation->default_language ?? 'en';
    $classLevel = \App\Support\LanguageLevel::for($classLanguage, $student->gradeRelation->language_level ?? 'standard');
    [$open, $close] = $wrap ?? ['', ''];
@endphp
{!! $open !!}<select name="students[{{ $student->id }}][language]" class="form-select form-select-sm" aria-label="Language of {{ $student->name }}" data-student-language data-class-language="{{ $classLanguage }}">
    <option value="">As the class ({{ $languages[$classLanguage] ?? strtoupper($classLanguage) }})</option>
    @foreach ($languages as $code => $languageName)
        <option value="{{ $code }}" @selected($student->tutor_language === $code)>{{ $languageName }}</option>
    @endforeach
</select>{!! $close !!}
{!! $open !!}<select name="students[{{ $student->id }}][level]" class="form-select form-select-sm" aria-label="Level of {{ $student->name }}">
    <option value="">As the class ({{ \App\Support\StudentLanguage::LEVELS[$classLevel] }})</option>
    @foreach (\App\Support\StudentLanguage::LEVELS as $value => $label)
        <option value="{{ $value }}" @selected($student->tutor_language_level === $value)>{{ $label }}</option>
    @endforeach
</select>{!! $close !!}
@once
    <script>
        // hybrid mixes a language with English, so English has none
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('[data-student-language]').forEach(function (language) {
                const level = document.getElementsByName(language.name.replace('[language]', '[level]'))[0];
                const hybrid = level.querySelector('[value="hybrid"]');
                const show = function () {
                    const english = (language.value || language.dataset.classLanguage) === 'en';
                    hybrid.hidden = hybrid.disabled = english;
                    if (english && level.value === 'hybrid') level.value = 'beginner';
                };
                language.addEventListener('change', show);
                show();
            });
        });
    </script>
@endonce
