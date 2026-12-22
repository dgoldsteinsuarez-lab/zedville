{{-- The language a Grade or Class uses: the language, whether students may
     switch - the choice first and in words (Daniel, 2026-12-22: "que el tutor
     pueda elegir si solo quiere un idioma, o si le permite al alumno cambiar
     de idiomas") - and standard/beginner wording. Expects $settings
     (language_mode, default_language, language_level) and a unique $idPrefix.
     Hybrid: for students who speak little of the language - see App\Support\Hybrid. --}}
<div class="mb-3">
    <label class="form-label" for="{{ $idPrefix }}Language">Language</label>
    <select name="default_language" id="{{ $idPrefix }}Language" class="form-control">
        @foreach (config('zedville.languages') as $code => $languageName)
            <option value="{{ $code }}" @selected(($settings['default_language'] ?? 'en') === $code)>{{ $languageName }}</option>
        @endforeach
    </select>
</div>
<fieldset>
    <legend class="form-label" style="float: none; font-size: inherit">Can students change the language?</legend>
    @foreach ([
        'free' => ['Yes, students can switch', 'The class starts in the language above. Each student can change to any other with the buttons at the top of Zedville (' . implode(', ', array_map('strtoupper', array_keys(config('zedville.languages')))) . ') and keeps the one they choose.'],
        'locked' => ['No, only this language', 'Every student sees Zedville in the language above, and the buttons to change it disappear.'],
    ] as $mode => [$label, $help])
        <div class="form-check mb-2">
            <input type="radio" class="form-check-input" style="appearance: auto; -webkit-appearance: radio" name="language_mode" value="{{ $mode }}" id="{{ $idPrefix }}Mode{{ ucfirst($mode) }}"
                   @checked(($settings['language_mode'] ?? 'free') === $mode)>
            <label class="form-check-label" for="{{ $idPrefix }}Mode{{ ucfirst($mode) }}"><strong>{{ $label }}</strong><br><span class="text-muted small">{{ $help }}</span></label>
        </div>
    @endforeach
</fieldset>
<div class="mb-3 mt-3">
    <label class="form-label" for="{{ $idPrefix }}Level">Language level</label>
    <select name="language_level" id="{{ $idPrefix }}Level" class="form-control">
        <option value="standard" @selected(($settings['language_level'] ?? 'standard') === 'standard')>Standard</option>
        <option value="beginner" @selected(($settings['language_level'] ?? 'standard') === 'beginner')>Beginner (A2/B1 - simpler wording)</option>
        <option value="hybrid" @selected(($settings['language_level'] ?? 'standard') === 'hybrid')>Hybrid (English + this language: words in the language, short texts in both, explanations in English)</option>
    </select>
</div>
