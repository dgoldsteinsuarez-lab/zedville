{{-- One class of the school's form. Expects $i (its place in the list, or __i__ in the pattern that "Add another
     class" copies), $class (its answers), $months (YYYY-MM => name) and $form. --}}
@php
    $name = fn (string $key) => "classes[$i][$key]";
    $id = fn (string $key) => "c{$i}-{$key}";
    $q = fn (string $key) => __('school_form.classes.' . $key);
    $is = fn (string $key, $value, $default = null) => (string) ($class[$key] ?? $default) === (string) $value;
    // saved answers have the minutes as a number; the question has three of them, and "more"
    $minutes = $class['minutes'] ?? null;
    $more = $minutes !== null && !in_array((string) $minutes, ['30', '45', '60'], true);
@endphp
<fieldset class="sf-class" data-class>
    <legend>
        <span data-class-title>{{ __('school_form.class', ['n' => is_int($i) ? $i + 1 : '__n__']) }}</span>
        <button type="button" class="sf-link" data-remove>{{ $q('remove') }}</button>
    </legend>
    <div class="sf-grid">
        <div class="sf-f s3">
            <label for="{{ $id('name') }}">{{ $q('name') }}</label>
            <input id="{{ $id('name') }}" name="{{ $name('name') }}" value="{{ $class['name'] ?? '' }}" maxlength="60" required placeholder="{{ $q('name_example') }}">
        </div>
        <div class="sf-f s6">
            <label for="{{ $id('level') }}">{{ $q('level') }}</label>
            <select id="{{ $id('level') }}" name="{{ $name('level') }}" required data-level>
                <option value="">{{ __('school_form.choose') }}</option>
                @foreach (\App\Models\SchoolForm::AGES as $level => [$from, $to])
                    <option value="{{ $level }}" @selected($is('level', $level)) data-goal="{{ __('login.levels.items.' . $level . '.goal') }}">{{ __('school_form.options.level', ['name' => __('login.levels.items.' . $level . '.name'), 'from' => $from, 'to' => $to]) }}</option>
                @endforeach
                <option value="advise" @selected($is('level', 'advise'))>{{ __('school_form.options.advise') }}</option>
            </select>
            <p class="sf-help" data-goal-text></p>
        </div>
        <div class="sf-f s3">
            <label for="{{ $id('students') }}">{{ $q('students') }}</label>
            <input id="{{ $id('students') }}" name="{{ $name('students') }}" type="number" min="1" max="500" value="{{ $class['students'] ?? '' }}" required>
        </div>
        <div class="sf-f s4">
            <label for="{{ $id('first') }}">{{ $q('first') }}</label>
            <select id="{{ $id('first') }}" name="{{ $name('first') }}" required>
                @foreach ($months + (isset($class['first']) && is_string($class['first']) && !isset($months[$class['first']]) ? [$class['first'] => $class['first']] : []) as $month => $label)
                    <option value="{{ $month }}" @selected($is('first', $month, now()->startOfMonth()->addMonth()->format('Y-m')))>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="sf-f s4">
            <label for="{{ $id('minutes') }}">{{ $q('minutes') }}</label>
            <select id="{{ $id('minutes') }}" name="{{ $name('minutes') }}" required data-minutes>
                <option value="">{{ __('school_form.choose') }}</option>
                @foreach (__('school_form.options.minutes') as $value => $label)
                    <option value="{{ $value }}" @selected($value === 'more' ? $more : (string) $minutes === (string) $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="sf-f s4" data-when="minutes=more">
            <label for="{{ $id('minutes_more') }}">{{ $q('minutes_more') }}</label>
            <input id="{{ $id('minutes_more') }}" name="{{ $name('minutes_more') }}" type="number" min="61" max="1200" value="{{ $class['minutes_more'] ?? ($more && is_numeric($minutes) ? $minutes : '') }}" required>
        </div>
        <div class="sf-f s4" data-when="level=rookie">
            <label for="{{ $id('years') }}">{{ $q('years') }}</label>
            <select id="{{ $id('years') }}" name="{{ $name('years') }}" required>
                <option value="">{{ __('school_form.choose') }}</option>
                @foreach (array_keys(\App\Models\SchoolForm::YEARS) as $years)
                    <option value="{{ $years }}" @selected($is('years', $years))>{{ __('school_form.options.years.' . $years) }}</option>
                @endforeach
            </select>
            <p class="sf-help">{{ __('school_form.options.years_help') }}</p>
        </div>
        {{-- is the time enough? It follows the answers (Daniel, 2026-12-25: "si una clase solo tendrá un año de Rookie, pide a la escuela al menos 45 minutos al mes") --}}
        <div class="sf-advice" data-advice role="status" hidden><span data-advice-text></span> <button type="button" class="sf-btn" data-more-time>{{ __('school_form.advice.change') }}</button></div>
        <div class="sf-row">
            <div class="sf-f">
                <label for="{{ $id('language') }}">{{ $q('language') }}</label>
                <select id="{{ $id('language') }}" name="{{ $name('language') }}" required data-language>
                    @foreach (config('zedville.languages') as $code => $language)
                        <option value="{{ $code }}" @selected($is('language', $code, $form->language))>{{ $language }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sf-f">
                <label for="{{ $id('language_level') }}">{{ $q('language_level') }}</label>
                <select id="{{ $id('language_level') }}" name="{{ $name('language_level') }}" required>
                    @foreach (__('school_form.options.language_level') as $value => $label)
                        <option value="{{ $value }}" @selected($is('language_level', $value, 'standard')) data-help="{{ __('school_form.options.language_level_help.' . $value) }}">{{ $label }}</option>
                    @endforeach
                </select>
                <p class="sf-help" data-texts-help></p>
            </div>
            <div class="sf-f">
                <label for="{{ $id('switch') }}">{{ $q('switch') }}</label>
                <select id="{{ $id('switch') }}" name="{{ $name('switch') }}" required>
                    @foreach (__('school_form.options.switch') as $value => $label)
                        <option value="{{ $value }}" @selected($is('switch', $value, 'yes'))>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="sf-f s6">
            <label for="{{ $id('tutor_name') }}">{{ $q('tutor_name') }} <i>({{ __('school_form.optional') }})</i></label>
            <input id="{{ $id('tutor_name') }}" name="{{ $name('tutor_name') }}" value="{{ $class['tutor_name'] ?? '' }}" maxlength="255" autocomplete="off">
        </div>
        <div class="sf-f s6">
            <label for="{{ $id('tutor_email') }}">{{ $q('tutor_email') }} <i>({{ __('school_form.optional') }})</i></label>
            <input id="{{ $id('tutor_email') }}" name="{{ $name('tutor_email') }}" type="email" value="{{ $class['tutor_email'] ?? '' }}" maxlength="255" autocomplete="off">
        </div>
    </div>
</fieldset>
