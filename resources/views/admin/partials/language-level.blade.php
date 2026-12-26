{{-- How simple the texts are, named with the chosen language ("Beginner English"): App\Support\LanguageLevel.
     Hybrid isn't offered in English. Expects $id, $languageId (the id of the language's select), $language and $level. --}}
@php $chosen = \App\Support\LanguageLevel::for($language ?? 'en', $level ?? 'standard'); @endphp
<label class="form-label" for="{{ $id }}">Language level</label>
<select name="language_level" id="{{ $id }}" class="form-control" data-level-of="{{ $languageId }}">
    @foreach (\App\Support\LanguageLevel::OPTIONS as $value => $label)
        <option value="{{ $value }}" data-label="{{ $label }}" @selected($chosen === $value) @if ($value === 'hybrid' && ($language ?? 'en') === 'en') hidden disabled @endif>{{ str_replace(':language', config('zedville.languages')[$language ?? 'en'] ?? 'English', $label) }}</option>
    @endforeach
</select>
<div class="form-text">Beginner: for students who are still learning the language, for example in a school that doesn't teach in it.
    <span data-hybrid-help @if (($language ?? 'en') === 'en') hidden @endif>Hybrid: words in the language, short texts in both, longer explanations in English.</span></div>
@once
    <script>
        // the levels say the language that is chosen, and English has no hybrid
        document.addEventListener('DOMContentLoaded', function () {
            const names = {{ \Illuminate\Support\Js::from(config('zedville.languages')) }};
            document.querySelectorAll('[data-level-of]').forEach(function (level) {
                const language = document.getElementById(level.dataset.levelOf);
                const show = function () {
                    const english = language.value === 'en';
                    level.querySelectorAll('option').forEach(option => { option.textContent = option.dataset.label.replace(':language', names[language.value]); });
                    const hybrid = level.querySelector('[value="hybrid"]');
                    hybrid.hidden = hybrid.disabled = english;
                    level.parentElement.querySelector('[data-hybrid-help]').hidden = english;
                    if (english && level.value === 'hybrid') level.value = 'beginner';
                };
                language.addEventListener('change', show);
                show();
            });
        });
    </script>
@endonce
