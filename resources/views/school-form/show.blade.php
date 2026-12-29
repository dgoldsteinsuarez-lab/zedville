<!DOCTYPE html>
{{-- The form a school fills in before it starts (App\Http\Controllers\SchoolFormController): its school, its classes
     and sending it, one step at a time. Without an account: whoever has the private link. --}}
@php
    $languages = config('zedville.languages');
    $locale = app()->getLocale();
    $school = (array) old('school', $answers['school'] ?? []);
    $classes = array_values((array) old('classes', $answers['classes'] ?? [[]])) ?: [[]];
    $months = collect(range(0, 14))->mapWithKeys(function ($i) use ($locale) {
        $month = now()->startOfMonth()->addMonths($i);

        return [$month->format('Y-m') => \Illuminate\Support\Str::ucfirst($month->copy()->locale($locale)->isoFormat('MMMM YYYY'))];
    })->all();
    $names = collect(range(1, 12))->mapWithKeys(fn ($n) => [$n => \Illuminate\Support\Str::ucfirst(\Carbon\Carbon::create(2000, $n, 1)->locale($locale)->isoFormat('MMMM'))]);
    $zones = collect(DateTimeZone::listIdentifiers())->groupBy(fn ($zone) => \Illuminate\Support\Str::before($zone, '/'));
    $email = config('zedville.contact_email');
    $state = $form->state();
@endphp
<html lang="{{ $locale }}" translate="no">
<head>
    <meta charset="utf-8">
    <meta name="google" content="notranslate">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="referrer" content="no-referrer">
    <title>{{ __('school_form.title') }}</title>
    <link rel="icon" href="{{ asset('asset/front/images/favicon.png') }}">
    @include('partials.fonts', ['of' => ['manrope']])
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body { margin: 0; font-family: "Manrope", sans-serif; -webkit-font-smoothing: antialiased; color: #0F2A22; background: #F7F5F0; font-size: 16px; line-height: 1.5; }
        button, input, select, textarea { font: inherit; color: inherit; }
        [hidden] { display: none !important; }

        /* the city under a clear sky, as on the home page */
        .sf-sky { position: relative; overflow: hidden; padding: 14px 20px 88px; background: linear-gradient(180deg, #3FA9F0 0%, #6DC0F5 30%, #A7DBF9 65%, #DCF1FB 100%); }
        .sf-sky::after { content: ''; position: absolute; inset: auto 0 0; height: 86px; background: url("{{ asset('asset/front/images/city/skyline.webp') }}") 50% 100% / auto 104px repeat-x; }
        .sf-wrap { position: relative; z-index: 2; max-width: 1020px; margin: 0 auto; }
        .sf-top { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
        .sf-top img { height: 22px; display: block; }
        .sf-langs { display: flex; gap: 4px; margin: 0; }
        .sf-langs button { border: 0; border-radius: 999px; padding: 6px 11px; background: rgba(255, 255, 255, .65); color: #2B3D66; font-size: 13px; font-weight: 800; cursor: pointer; }
        .sf-langs button[aria-current] { background: #0B6BA6; color: #fff; }
        .sf h1 { margin: 10px 0 2px; font-size: clamp(26px, 4vw, 34px); line-height: 1.15; letter-spacing: -.02em; color: #0B2C4A; }
        .sf-lead { margin: 0; font-size: 17px; font-weight: 600; color: #12395C; }

        .sf-main { margin-top: -26px; padding: 0 20px 60px; position: relative; z-index: 3; }
        .sf-card { max-width: 1020px; margin: 0 auto; background: #fff; border: 1px solid #E6E0D3; border-radius: 24px; padding: 22px 28px 26px; box-shadow: 0 18px 40px rgba(20, 50, 70, .1); }
        .sf-steps { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; list-style: none; margin: 0 0 18px; padding: 0; }
        .sf-steps button { width: 100%; display: flex; align-items: center; gap: 10px; border: 0; background: none; padding: 8px 4px 10px; border-bottom: 4px solid #E3E9E6; font-weight: 700; color: #5E7069; text-align: left; cursor: pointer; }
        .sf-steps b { flex: none; width: 28px; height: 28px; border-radius: 50%; display: grid; place-items: center; background: #E3E9E6; color: #33443E; font-size: 14px; }
        .sf-steps [aria-current] { border-color: #00805F; color: #0F2A22; } .sf-steps [aria-current] b { background: #00805F; color: #fff; }

        .sf-grid { display: grid; grid-template-columns: repeat(12, minmax(0, 1fr)); gap: 16px 18px; align-items: start; }
        .s3 { grid-column: span 3; } .s4 { grid-column: span 4; } .s6 { grid-column: span 6; } .s8 { grid-column: span 8; }
        .sf-row { grid-column: 1 / -1; display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px 18px; align-items: start; }
        .sf-f label { display: block; margin-bottom: 6px; font-size: 14px; font-weight: 700; line-height: 1.35; } .sf-f label i { font-weight: 500; font-style: normal; color: #5E7069; }
        .sf-f input:not([type=checkbox]), .sf-f select, .sf-f textarea { width: 100%; height: 46px; padding: 0 14px; border: 1.5px solid #C9D5D0; border-radius: 12px; background: #fff; outline: none; }
        .sf-f textarea { height: 130px; padding: 12px 14px; resize: vertical; line-height: 1.5; }
        .sf-f input:focus, .sf-f select:focus, .sf-f textarea:focus { border-color: #00805F; box-shadow: 0 0 0 4px rgba(0, 128, 95, .16); }
        .sf-f ::placeholder { color: #7C8D86; opacity: 1; }
        .sf-help { margin: 6px 0 0; font-size: 14px; line-height: 1.4; color: #4C5F58; }
        .sf-check { display: flex !important; align-items: center; gap: 10px; margin: 10px 0 0 !important; font-weight: 600 !important; cursor: pointer; } .sf-check input { width: 20px; height: 20px; flex: none; accent-color: #00805F; }

        .sf-holidays { margin: 20px 0 0; padding: 0; border: 0; min-width: 0; } .sf-holidays legend { padding: 0; font-weight: 800; } .sf-holidays legend i { font-weight: 500; font-style: normal; color: #5E7069; } .sf-holidays > .sf-help { margin: 2px 0 10px; }
        .sf-holiday { display: grid; grid-template-columns: minmax(0, 5fr) minmax(0, 3fr) minmax(0, 3fr) 46px; gap: 10px 18px; align-items: end; margin-bottom: 12px; }
        .sf-x { width: 46px; height: 46px; border: 0; border-radius: 12px; background: #F1F5F3; color: #A1341F; font-size: 22px; line-height: 1; cursor: pointer; } .sf-x:hover { background: #FDEFEC; } .sf-x span { display: none; } .sf-btn.is-small { min-height: 42px; padding: 0 18px; font-size: 15px; }
        .sf-class { margin: 0 0 18px; padding: 16px 20px 20px; border: 1.5px solid #DDE5E1; border-radius: 18px; background: #FCFDFC; min-width: 0; }
        .sf-class legend { float: left; width: 100%; padding: 0; margin: 0 0 14px; display: flex; justify-content: space-between; align-items: center; gap: 12px; font-size: 18px; font-weight: 800; }
        .sf-class .sf-grid { clear: both; }
        .sf-link { border: 0; background: none; padding: 6px 4px; font-size: 15px; font-weight: 700; color: #A1341F; text-decoration: underline; cursor: pointer; }
        .sf-tips { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; list-style: none; margin: 0 0 16px; padding: 0; }
        .sf-tips li { display: flex; gap: 10px; padding: 10px 14px 12px; border-radius: 14px; background: #EAF6FD; font-size: 14px; line-height: 1.4; color: #12395C; } .sf-tips b { display: block; font-size: 15px; color: #0B2C4A; } .sf-tips li > span { font-size: 24px; line-height: 1.2; }
        .sf-advice { grid-column: 1 / -1; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 8px 16px; padding: 10px 16px; border-radius: 12px; background: #E3F6EE; color: #075E45; font-size: 15px; font-weight: 600; line-height: 1.4; }
        .sf-advice span { flex: 1 1 320px; } .sf-advice .sf-btn { min-height: 42px; padding: 0 18px; font-size: 15px; }
        .sf-advice.is-short { background: #FFF0D6; color: #6B3D00; }
        .sf-add { display: flex; flex-wrap: wrap; align-items: center; gap: 8px 16px; } .sf-add p { margin: 0; }

        .sf-go { display: flex; justify-content: space-between; gap: 12px; margin-top: 18px; } .sf-go > :only-child { margin-left: auto; }
        .sf-btn { display: inline-flex; align-items: center; justify-content: center; min-height: 50px; padding: 0 26px; border: 0; border-radius: 14px; background: #00805F; color: #fff; font-weight: 800; text-decoration: none; cursor: pointer; }
        .sf-btn:hover { background: #016950; } .sf-btn.is-quiet { background: #fff; color: #0F2A22; box-shadow: inset 0 0 0 2px #C9D5D0; } .sf-btn.is-quiet:hover { background: #F1F5F3; }
        .sf-errors { margin: 0 0 20px; padding: 14px 18px; border: 1px solid #F0BDB3; border-radius: 14px; background: #FDEFEC; color: #7D2414; font-weight: 600; } .sf-errors ul { margin: 6px 0 0; padding-left: 20px; }
        .sf-done { display: flex; align-items: center; gap: 18px; margin-bottom: 22px; } .sf-done h2 { margin: 0 0 4px; font-size: 24px; line-height: 1.2; } .sf-done p { margin: 0; } .sf-done > span { font-size: 46px; line-height: 1; }
        .sf-done a:not(.sf-btn) { color: #00664C; font-weight: 700; } .sf-done .sf-btn { margin-left: auto; flex: none; }
        .sf-card h2.sf-sub { margin: 0 0 14px; font-size: 20px; }
        .sf-more { margin-left: 4px; color: #00664C; font-weight: 700; }
        .sf-contract { display: flex; flex-wrap: wrap; align-items: center; gap: 12px 20px; margin: 0 0 24px; padding: 18px 22px 20px; border-radius: 18px; background: #FFF0D6; color: #5E3700; } .sf-contract.is-done { background: #DDF4E9; color: #074D38; } .sf-contract h3 { margin: 0 0 2px; font-size: 20px; line-height: 1.3; } .sf-contract p { margin: 0; } .sf-contract > div:first-child { flex: 1 1 380px; }
        .sf-send { flex: 1 1 100%; padding-top: 14px; border-top: 1.5px solid rgba(94, 55, 0, .18); } .sf-send pre { margin: 8px 0 12px; padding: 12px 16px; border-radius: 12px; background: #fff; color: #0F2A22; font: inherit; font-size: 15px; white-space: pre-wrap; overflow-wrap: anywhere; }
        @media (max-width: 760px) {
            .sf-grid, .sf-row, .sf-tips { grid-template-columns: minmax(0, 1fr); } .s3, .s4, .s6, .s8, .sf-row { grid-column: auto; }
            .sf-holiday { grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); padding-bottom: 14px; border-bottom: 1px solid #DDE5E1; } .sf-holiday > :first-child { grid-column: 1 / -1; } .sf-holiday > .sf-x span { display: inline; font-size: 15px; font-weight: 600; } .sf-holiday > .sf-x { width: 100%; grid-column: 1 / -1; }
            .sf-card { padding: 16px 16px 22px; border-radius: 18px; } .sf-main { padding: 0 10px 40px; } .sf-class { padding: 14px 14px 18px; }
            .sf-steps button { flex-direction: column; align-items: flex-start; gap: 4px; font-size: 14px; line-height: 1.25; } .sf-done { flex-wrap: wrap; } .sf-done .sf-btn { margin-left: 0; width: 100%; }
        }
    </style>
    @include('partials.icons')
</head>
<body class="sf">
<header class="sf-sky">
    <div class="sf-wrap">
        <div class="sf-top">
            <img src="{{ asset('asset/front/images/logo.svg') }}" alt="Zedville">
            {{-- another language keeps what is already written: it sends the form there and back --}}
            <form method="post" action="{{ route('school-form.language', $form->token) }}" class="sf-langs">
                @foreach ($languages as $code => $language)
                    <button name="lang" value="{{ $code }}" title="{{ $language }}" @if ($locale === $code) aria-current="true" @endif
                        @if ($edit) form="sf" formaction="{{ route('school-form.language', $form->token) }}" formnovalidate data-keep @endif>{{ strtoupper($code) }}</button>
                @endforeach
            </form>
        </div>
        <h1>{{ __('school_form.title') }}</h1>
        @if ($edit)<p class="sf-lead">{{ __('school_form.lead') }}</p>@endif
    </div>
</header>

<main class="sf-main">
    <div class="sf-card">
        @if ($edit)
            <form method="post" action="{{ route('school-form.store', $form->token) }}" id="sf">
                <ol class="sf-steps">
                    @foreach (__('school_form.steps') as $step => $label)
                        <li><button type="button" data-go="{{ $step }}" @if ($loop->first) aria-current="step" @endif><b>{{ $loop->iteration }}</b> {{ $label }}</button></li>
                    @endforeach
                </ol>

                @if ($errors->any())
                    <div class="sf-errors" role="alert">{{ __('school_form.errors.intro') }}<ul>@foreach (array_unique($errors->all()) as $error)<li>{{ $error }}</li>@endforeach</ul></div>
                @endif

                <section data-step="school">
                    <div class="sf-grid">
                        <div class="sf-f s6"><label for="s-name">{{ __('school_form.school.name') }}</label><input id="s-name" name="school[name]" value="{{ $school['name'] ?? '' }}" maxlength="255" required autocomplete="organization"></div>
                        <div class="sf-f s3"><label for="s-city">{{ __('school_form.school.city') }}</label><input id="s-city" name="school[city]" value="{{ $school['city'] ?? '' }}" maxlength="120" required autocomplete="address-level2"></div>
                        <div class="sf-f s3"><label for="s-country">{{ __('school_form.school.country') }}</label><input id="s-country" name="school[country]" value="{{ $school['country'] ?? '' }}" maxlength="120" required autocomplete="country-name"></div>
                        <div class="sf-f s4">
                            <label for="s-timezone">{{ __('school_form.school.timezone') }}</label>
                            <select id="s-timezone" name="school[timezone]" required data-timezone>
                                <option value="">{{ __('school_form.choose') }}</option>
                                @foreach ($zones as $region => $list)
                                    <optgroup label="{{ $region }}">@foreach ($list as $zone)<option value="{{ $zone }}" @selected(($school['timezone'] ?? '') === $zone)>{{ str_replace('_', ' ', $zone) }}</option>@endforeach</optgroup>
                                @endforeach
                            </select>
                        </div>
                        @foreach (['start_month', 'end_month'] as $key)
                            <div class="sf-f s4">
                                <label for="s-{{ $key }}">{{ __('school_form.school.' . $key) }}</label>
                                <select id="s-{{ $key }}" name="school[{{ $key }}]" required>
                                    <option value="">{{ __('school_form.choose') }}</option>
                                    @foreach ($names as $n => $month)<option value="{{ $n }}" @selected((int) ($school[$key] ?? 0) === $n)>{{ $month }}</option>@endforeach
                                </select>
                            </div>
                        @endforeach
                        <div class="sf-f s4">
                            <label for="s-contact_name">{{ __('school_form.school.contact_name') }}</label>
                            <input id="s-contact_name" name="school[contact_name]" value="{{ $school['contact_name'] ?? '' }}" maxlength="255" required autocomplete="name">
                        </div>
                        <div class="sf-f s4">
                            <label for="s-contact_email">{{ __('school_form.school.contact_email') }}</label>
                            <input id="s-contact_email" name="school[contact_email]" type="email" value="{{ $school['contact_email'] ?? '' }}" maxlength="255" required autocomplete="email">
                        </div>
                        <div class="sf-f s4">
                            <label for="s-domain">{{ __('school_form.school.domain') }}</label>
                            <input id="s-domain" name="school[domain]" value="{{ $school['domain'] ?? '' }}" maxlength="255" required placeholder="{{ __('school_form.school.domain_example') }}" autocapitalize="none" spellcheck="false">
                            <label class="sf-check"><input type="checkbox" name="school[no_domain]" value="1" @checked(!empty($school['no_domain'])) data-no-domain> {{ __('school_form.school.no_domain') }}</label>
                        </div>
                    </div>
                    {{-- its holidays, once for every class (App\Services\SchoolCalendar): a row to begin with, that can stay empty --}}
                    <fieldset class="sf-holidays">
                        <legend>{{ __('school_form.school.holidays') }} <i>({{ __('school_form.optional') }})</i></legend>
                        <p class="sf-help">{{ __('school_form.school.holidays_help') }}</p>
                        <div data-holidays>@foreach (array_values((array) ($school['holidays'] ?? [])) ?: [[]] as $i => $holiday)@include('school-form._holiday', ['i' => $i, 'holiday' => (array) $holiday])@endforeach</div>
                        <button type="button" class="sf-btn is-quiet is-small" data-add-holiday>+ {{ __('school_form.school.holiday_add') }}</button>
                        <datalist id="sf-holiday-names">@foreach (__('school_form.school.holiday_names') as $name)<option value="{{ $name }}">@endforeach</datalist>
                    </fieldset>
                    <div class="sf-go"><button type="button" class="sf-btn" data-go="classes">{{ __('school_form.next') }}</button></div>
                </section>

                <section data-step="classes">
                    <ul class="sf-tips">
                        @foreach (['time' => '⏱️', 'day' => '📅', 'pisa' => '🎓'] as $tip => $icon)
                            <li><span aria-hidden="true">{{ $icon }}</span><div><b>{{ __("school_form.tips.$tip.title") }}</b>{{ __("school_form.tips.$tip.text") }}</div></li>
                        @endforeach
                    </ul>
                    <div data-classes>
                        @foreach ($classes as $i => $class)
                            @include('school-form._class', ['i' => $i, 'class' => (array) $class])
                        @endforeach
                    </div>
                    <div class="sf-add">
                        <button type="button" class="sf-btn is-quiet" data-add>+ {{ __('school_form.classes.add') }}</button>
                        <p class="sf-help">{{ __('school_form.classes.add_help') }}</p>
                    </div>
                    <div class="sf-go">
                        <button type="button" class="sf-btn is-quiet" data-go="school">{{ __('school_form.back') }}</button>
                        <button type="button" class="sf-btn" data-go="send">{{ __('school_form.next') }}</button>
                    </div>
                </section>

                <section data-step="send">
                    @php $mood = $school['mood'] ?? 'tutor'; @endphp
                    <div class="sf-f" style="margin-bottom: 18px">
                        <label for="s-mood">{{ __('school_form.mood') }}</label>
                        <select id="s-mood" name="school[mood]" required>@foreach (__('school_form.moods') as $value => $label)<option value="{{ $value }}" data-help="{{ __("school_form.moods_help.$value") }}" @selected($mood === $value)>{{ $label }}</option>@endforeach</select>
                        <p class="sf-help" data-mood-help>{{ __('school_form.moods_help.' . $mood) }}</p>
                    </div>
                    <div class="sf-f" style="margin-bottom: 18px">
                        <input type="hidden" name="school[investments]" value="0">
                        <label class="sf-check"><input type="checkbox" name="school[investments]" value="1" @checked($school['investments'] ?? true)> {{ __('school_form.investments') }}</label>
                        <p class="sf-help">{{ __('school_form.investments_help') }}</p>
                    </div>
                    <div class="sf-f">
                        <label for="s-notes">{{ __('school_form.notes') }} <i>({{ __('school_form.optional') }})</i></label>
                        <textarea id="s-notes" name="notes" maxlength="3000">{{ old('notes', $answers['notes'] ?? '') }}</textarea>
                        <p class="sf-help">{{ __('school_form.notes_help') }}</p>
                    </div>
                    <p class="sf-help" style="margin-top: 16px"><b>🔒 {{ __('school_form.privacy') }}</b> <a class="sf-more" href="{{ \App\Support\Legal::url('privacy', $locale) }}" target="_blank" rel="noopener">{{ __('legal.nav.privacy') }}</a></p>
                    @if (\App\Models\LegalDetail::current()->isComplete() && !$contract?->isSigned())<p class="sf-help">{{ __('school_form.contract.note') }}</p>@endif
                    <p class="sf-help">{{ __('school_form.lead_change') }}</p>
                    <div class="sf-go">
                        <button type="button" class="sf-btn is-quiet" data-go="classes">{{ __('school_form.back') }}</button>
                        <button type="submit" class="sf-btn">{{ __('school_form.send') }}</button>
                    </div>
                </section>
            </form>
            <template data-pattern>@include('school-form._class', ['i' => '__i__', 'class' => []])</template>
            <template data-holiday-pattern>@include('school-form._holiday', ['i' => '__i__', 'holiday' => []])</template>
        @elseif ($state === 'closed')
            <div class="sf-done"><span aria-hidden="true">🔒</span><div><h2>{{ __('school_form.closed') }}</h2>@if ($email)<p>{{ __('school_form.write_us') }} <a href="mailto:{{ $email }}">{{ $email }}</a></p>@endif</div></div>
        @else
            <div class="sf-done">
                <span aria-hidden="true">{{ $state === 'ready' ? '🏫' : '✅' }}</span>
                @if ($state === 'ready')
                    <div><h2>{{ __('school_form.ready') }}</h2>@if ($email)<p>{{ __('school_form.write_us') }} <a href="mailto:{{ $email }}">{{ $email }}</a></p>@endif</div>
                @else
                    <div><h2>{{ __('school_form.thanks') }}</h2><p>{{ __('school_form.thanks_text') }}</p></div>
                    <a class="sf-btn is-quiet" href="{{ $form->link() }}?edit=1">{{ __('school_form.change') }}</a>
                @endif
            </div>
            @if ($contract?->isSigned())
                <div class="sf-contract is-done"><div><h3>✅ {{ __('school_form.contract.signed') }}</h3><p>{{ __('school_form.contract.signed_text') }}</p></div><a class="sf-btn is-quiet" href="{{ $contract->link('contract', ['lang' => $locale]) }}">{{ __('school_form.contract.open') }}</a></div>
            @elseif ($contract?->canBeSigned())
                <div class="sf-contract"><div><h3>✍️ {{ __('school_form.contract.title') }}</h3><p>{{ __('school_form.contract.text') }}</p></div><a class="sf-btn" href="{{ $contract->link('contract', ['lang' => $locale]) }}">{{ __('school_form.contract.sign') }}</a>
                    <div class="sf-send"><p><b>{{ __('school_form.contract.send') }}</b></p><pre id="sf-message">{{ $contract->message() }}</pre><button type="button" class="sf-btn is-quiet is-small" data-copy-message>{{ __('school_form.contract.copy') }}</button></div></div>
                <script>
                    document.querySelector('[data-copy-message]').addEventListener('click', async function () {
                        const message = document.getElementById('sf-message'), label = this.textContent;
                        try { await navigator.clipboard.writeText(message.textContent); } catch (e) { getSelection().selectAllChildren(message); document.execCommand('copy'); }
                        this.textContent = @js(__('school_form.contract.copied')) + ' ✓';
                        setTimeout(() => { this.textContent = label; }, 1800);
                    });
                </script>
            @endif
            <h2 class="sf-sub">{{ __('school_form.your_answers') }}</h2>
            @include('school-form._answers', ['form' => $form])
        @endif
    </div>
</main>

@if ($edit)
<script>
(function () {
    const form = document.getElementById('sf');
    const texts = @js(['missing' => __('school_form.errors.missing'), 'email' => __('school_form.errors.email'), 'check' => __('school_form.errors.check'), 'title' => __('school_form.class', ['n' => '__n__']), 'advice' => __('school_form.advice')]);
    const steps = Array.from(form.querySelectorAll('[data-step]'));
    const list = form.querySelector('[data-classes]');
    const pattern = document.querySelector('[data-pattern]');
    form.noValidate = true; // each step is checked below, in the page's language

    // ── one step at a time ──
    let at = steps[0];
    const show = function (step, top) {
        at = step;
        steps.forEach(s => { s.hidden = s !== step; });
        form.querySelectorAll('.sf-steps button').forEach(b => b.dataset.go === step.dataset.step ? b.setAttribute('aria-current', 'step') : b.removeAttribute('aria-current'));
        if (top) window.scrollTo({ top: document.querySelector('.sf-main').offsetTop - 10, behavior: 'smooth' });
    };
    const wrong = step => Array.from(step.querySelectorAll('input, select, textarea')).find(function (field) {
        field.setCustomValidity('');
        return !field.disabled && !field.validity.valid;
    });
    const complain = function (field) {
        const label = field.id && form.querySelector('label[for="' + field.id + '"]');
        const text = field.validity.valueMissing ? texts.missing : (field.type === 'email' ? texts.email : texts.check);
        field.setCustomValidity(text.replace(':attribute', label ? label.textContent.trim() : ''));
        field.reportValidity();
        const forget = () => field.setCustomValidity('');
        field.addEventListener('input', forget, { once: true });
        field.addEventListener('change', forget, { once: true });
    };
    // to a later step only past complete ones
    const go = function (name) {
        const to = steps.find(s => s.dataset.step === name);
        for (const step of steps) {
            if (step === to) break;
            const field = wrong(step);
            if (field) { show(step, step !== at); complain(field); return; }
        }
        show(to, true);
    };
    form.querySelectorAll('[data-go]').forEach(b => b.addEventListener('click', () => go(b.dataset.go)));

    // ── what depends on another answer ──
    const depend = function (card) {
        const level = card.querySelector('[data-level]'), minutes = card.querySelector('[data-minutes]'), language = card.querySelector('[data-language]');
        const is = { level: level.value, minutes: minutes.value };
        card.querySelectorAll('[data-when]').forEach(function (part) {
            const [key, value] = part.dataset.when.split('=');
            part.hidden = is[key] !== value;
            part.querySelectorAll('input, select').forEach(field => { field.disabled = part.hidden; });
        });
        card.querySelector('[data-goal-text]').textContent = level.selectedOptions[0].dataset.goal || '';
        const texts = card.querySelector('[name$="[language_level]"]'), mixed = texts.querySelector('[value="hybrid"]');
        mixed.hidden = mixed.disabled = language.value === 'en';
        if (mixed.disabled && texts.value === 'hybrid') texts.value = 'beginner';
        card.querySelector('[data-texts-help]').textContent = texts.selectedOptions[0].dataset.help || '';
        judge(card);
    };
    // ── is the time enough for PISA? Only the Rookie prepares for it (App\Models\SchoolForm::shortOfTime) ──
    const judge = function (card) {
        const time = Number(card.querySelector('[data-minutes]').value.replace('more', 61)), years = card.querySelector('[name$="[years]"]').value;
        let say = '';
        if (card.querySelector('[data-level]').value === 'rookie' && time) {
            if (years === 'one') say = time < {{ \App\Models\SchoolForm::PISA_MINUTES }} ? 'short' : 'good';
            if (years === 'two' && time === 30) say = 'two';
        }
        const advice = card.querySelector('[data-advice]');
        advice.hidden = !say;
        advice.classList.toggle('is-short', say === 'short');
        advice.querySelector('[data-advice-text]').textContent = texts.advice[say] || '';
        advice.querySelector('[data-more-time]').hidden = say !== 'short';
    };
    const count = function () {
        const cards = list.querySelectorAll('[data-class]');
        cards.forEach(function (card, i) {
            card.querySelector('[data-class-title]').textContent = texts.title.replace('__n__', i + 1);
            card.querySelector('[data-remove]').hidden = cards.length === 1;
        });
        form.querySelector('[data-add]').hidden = cards.length >= {{ \App\Http\Controllers\SchoolFormController::MOST }};
    };
    list.addEventListener('change', e => depend(e.target.closest('[data-class]')));
    list.addEventListener('click', function (e) {
        if (e.target.closest('[data-more-time]')) {
            const card = e.target.closest('[data-class]'), minutes = card.querySelector('[data-minutes]');
            minutes.value = '{{ \App\Models\SchoolForm::PISA_MINUTES }}';
            depend(card);
            minutes.focus();
            return;
        }
        if (!e.target.closest('[data-remove]')) return;
        e.target.closest('[data-class]').remove();
        count();
    });

    let next = list.children.length;
    form.querySelector('[data-add]').addEventListener('click', function () {
        const field = wrong(steps[1]);
        if (field) return complain(field);
        const last = list.lastElementChild, holder = document.createElement('div');
        holder.innerHTML = pattern.innerHTML.replaceAll('__i__', next++);
        const card = holder.firstElementChild;
        card.querySelectorAll('input, select').forEach(function (field) {
            const key = field.name.replace(/^classes\[\d+\]/, '');
            const from = Array.from(last.querySelectorAll('input, select')).find(f => f.name.endsWith(key));
            if (from && key !== '[name]') field.value = from.value;
        });
        list.append(card);
        depend(card);
        count();
        card.scrollIntoView({ behavior: 'smooth', block: 'start' });
        card.querySelector('input').focus({ preventScroll: true });
    });

    // ── the holidays: a row left empty doesn't count, and one that has begun needs its three answers ──
    const holidays = form.querySelector('[data-holidays]');
    const weigh = function (row) {
        const fields = Array.from(row.querySelectorAll('input'));
        const some = fields.some(field => field.value);
        fields.forEach(field => { field.required = some; });
        fields[2].min = fields[1].value;
    };
    holidays.addEventListener('input', e => weigh(e.target.closest('[data-holiday]')));
    holidays.addEventListener('click', function (e) {
        const button = e.target.closest('[data-remove-holiday]');
        if (!button) return;
        const row = button.closest('[data-holiday]');
        if (holidays.children.length > 1) return row.remove();
        row.querySelectorAll('input').forEach(field => { field.value = ''; });
        weigh(row);
    });
    let nextHoliday = holidays.children.length;
    form.querySelector('[data-add-holiday]').addEventListener('click', function () {
        if (holidays.children.length >= {{ \App\Http\Controllers\SchoolFormController::MOST_HOLIDAYS }}) return;
        holidays.insertAdjacentHTML('beforeend', document.querySelector('[data-holiday-pattern]').innerHTML.replaceAll('__i__', nextHoliday++));
        holidays.lastElementChild.querySelector('input').focus();
    });
    Array.from(holidays.children).forEach(weigh);

    const mood = document.getElementById('s-mood');
    mood.addEventListener('change', () => { form.querySelector('[data-mood-help]').textContent = mood.selectedOptions[0].dataset.help; });

    const none = form.querySelector('[data-no-domain]'), domain = document.getElementById('s-domain');
    const addresses = () => { domain.disabled = none.checked; if (none.checked) domain.value = ''; };
    none.addEventListener('change', addresses);
    const zone = form.querySelector('[data-timezone]');
    if (!zone.value) try { zone.value = Intl.DateTimeFormat().resolvedOptions().timeZone; } catch (e) {}

    // ── nothing is lost by closing the page by mistake ──
    let touched = {{ session()->hasOldInput() ? 'true' : 'false' }}, leaving = false;
    form.addEventListener('input', () => { touched = true; });
    window.addEventListener('beforeunload', e => { if (touched && !leaving) e.preventDefault(); });
    form.addEventListener('submit', function (e) {
        if (!(e.submitter && 'keep' in e.submitter.dataset)) {
            const step = steps.find(s => wrong(s));
            if (step) { e.preventDefault(); show(step, true); complain(wrong(step)); return; }
        }
        leaving = true;
    });

    addresses();
    list.querySelectorAll('[data-class]').forEach(depend);
    count();
    show(@js($errors->any()) ? (steps.find(s => wrong(s)) || steps[@js(collect($errors->keys())->contains(fn ($key) => str_starts_with($key, 'school.')) ? 0 : 1)]) : at);
})();
</script>
@endif
</body>
</html>
