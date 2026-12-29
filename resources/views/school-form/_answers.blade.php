{{-- A school's answers, in the language of the page: for the school once it has sent them, and for the Super Admin. Expects $form. --}}
@php
    $school = $form->answers['school'] ?? [];
    $month = fn ($n) => $n ? \Illuminate\Support\Str::ucfirst(\Carbon\Carbon::create(2000, (int) $n, 1)->locale(app()->getLocale())->isoFormat('MMMM')) : '—';
    $q = fn (string $key) => __('school_form.classes.' . $key);
    $day = fn ($date) => \Carbon\Carbon::parse($date)->locale(app()->getLocale())->isoFormat('D MMM YYYY');
    $holidays = collect($school['holidays'] ?? [])->map(fn ($one) => $one['name'] . ' (' . $day($one['start_date']) . ($one['end_date'] === $one['start_date'] ? '' : ' – ' . $day($one['end_date'])) . ')');
    $contact = trim(($school['contact_name'] ?? '') . ' · ' . ($school['contact_email'] ?? ''), ' ·');
    $facts = [
        __('school_form.school.name') => $school['name'] ?? '',
        __('school_form.school.city') => trim(($school['city'] ?? '') . ', ' . ($school['country'] ?? ''), ', '),
        __('school_form.school.timezone') => $school['timezone'] ?? '',
        __('school_form.school.start_month') => $month($school['start_month'] ?? null),
        __('school_form.school.end_month') => $month($school['end_month'] ?? null),
        __('school_form.school.domain') => ($school['domain'] ?? null) ?: __('school_form.school.no_domain'),
        __('school_form.school.contact_name') => $contact,
    ] + (isset($school['mood']) ? [__('school_form.mood') => __('school_form.moods.' . $school['mood'])] : []) + (isset($school['investments']) ? [__('school_form.investments') => __('school_form.' . ($school['investments'] ? 'yes' : 'no'))] : []) + ($holidays->isEmpty() ? [] : [__('school_form.school.holidays') => $holidays->implode(', ')]);
@endphp
<style>
    .sfa { display: grid; gap: 22px; }
    .sfa dl { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 12px 24px; margin: 0; }
    .sfa dt { font-size: 13px; font-weight: 600; color: #5E7069; line-height: 1.4; }
    .sfa dd { margin: 2px 0 0; font-size: 16px; font-weight: 600; line-height: 1.45; overflow-wrap: anywhere; }
    .sfa-class { border: 1px solid #DDE5E1; border-radius: 16px; padding: 16px 18px 18px; }
    .sfa-class h3 { margin: 0 0 12px; font-size: 19px; }
    .sfa-advice { margin: 14px 0 0; padding: 10px 14px; border-radius: 12px; background: #FFF0D6; color: #6B3D00; font-size: 15px; font-weight: 600; line-height: 1.4; }
</style>
<div class="sfa">
    <dl>@foreach ($facts as $label => $value)<div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>@endforeach</dl>
    @foreach ($form->classes() as $class)
        <section class="sfa-class">
            <h3>{{ $class['name'] }}</h3>
            <dl>
                <div><dt>{{ $q('level') }}</dt><dd>{{ $class['level'] === 'advise' ? __('school_form.options.advise') : __('login.levels.items.' . $class['level'] . '.name') }}{{ $class['years'] ? '. ' . __('school_form.options.years.' . $class['years']) : '' }}</dd></div>
                <div><dt>{{ $q('students') }}</dt><dd>{{ $class['students'] }}</dd></div>
                <div><dt>{{ $q('first') }}</dt><dd>{{ \Illuminate\Support\Str::ucfirst(\Carbon\Carbon::parse($class['first'] . '-01')->locale(app()->getLocale())->isoFormat('MMMM YYYY')) }}</dd></div>
                <div><dt>{{ $q('minutes') }}</dt><dd>{{ __('school_form.options.minutes')[$class['minutes']] ?? __('school_form.options.minutes_n', ['n' => $class['minutes']]) }}</dd></div>
                <div><dt>{{ $q('language') }}</dt><dd>{{ config('zedville.languages')[$class['language']] ?? $class['language'] }}</dd></div>
                <div><dt>{{ $q('language_level') }}</dt><dd>{{ __('school_form.options.language_level.' . $class['language_level']) }}</dd></div>
                <div><dt>{{ $q('switch') }}</dt><dd>{{ __('school_form.options.switch.' . $class['switch']) }}</dd></div>
                @if ($class['tutor_name'] || $class['tutor_email'])
                    <div><dt>{{ $q('tutor_name') }}</dt><dd>{{ trim($class['tutor_name'] . ' · ' . $class['tutor_email'], ' ·') }}</dd></div>
                @endif
            </dl>
            @if (\App\Models\SchoolForm::shortOfTime($class))<p class="sfa-advice">⏱️ {{ __('school_form.advice.short') }}</p>@endif
        </section>
    @endforeach
    @if (!empty($form->answers['notes']))
        <dl><div style="grid-column: 1 / -1"><dt>{{ __('school_form.notes') }}</dt><dd style="white-space: pre-line; font-weight: 500">{{ $form->answers['notes'] }}</dd></div></dl>
    @endif
</div>
