<?php

namespace App\Http\Controllers;

use App\Models\SchoolContract;
use App\Models\SchoolDomain;
use App\Models\SchoolForm;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Validation\Rule;

/**
 * The school's side of App\Models\SchoolForm: whoever has the link fills it in, without an account, and can
 * change the answers until the school is created. In the language it was made in, or another chosen on the page.
 */
class SchoolFormController extends Controller
{
    /** Classes in one form, and holidays. */
    public const MOST = 40;
    public const MOST_HOLIDAYS = 15;

    /** Addresses anyone can have: they don't say which school a student is from. */
    private const EVERYONES = ['gmail.com', 'googlemail.com', 'outlook.com', 'outlook.es', 'hotmail.com', 'hotmail.es', 'live.com', 'yahoo.com', 'yahoo.es',
        'yahoo.fr', 'icloud.com', 'me.com', 'aol.com', 'gmx.de', 'gmx.net', 'web.de', 't-online.de', 'orange.fr', 'free.fr', 'proton.me', 'protonmail.com', 'mail.com'];

    public function show(Request $request, string $token)
    {
        $form = $this->form($request, $token);
        $edit = $form->isOpen() && (!$form->sent_at || $request->boolean('edit') || $request->session()->hasOldInput());

        return response()->view('school-form.show', ['form' => $form, 'edit' => $edit, 'answers' => $form->answers ?? [],
            'contract' => SchoolContract::where('school_form_id', $form->id)->latest('id')->first()])
            ->header('X-Robots-Tag', 'noindex, nofollow')->header('Cache-Control', 'no-store, private');
    }

    /** The page in another language, with what was already written in it. */
    public function language(Request $request, string $token)
    {
        $form = $this->form($request, $token);
        if (in_array($request->input('lang'), array_keys(config('zedville.languages')), true)) {
            $request->session()->put('school_form_language', $request->input('lang'));
        }

        return redirect()->to($form->link())->withInput($request->except('_token', 'lang'));
    }

    public function store(Request $request, string $token)
    {
        $form = $this->form($request, $token);
        if (!$form->isOpen()) {
            return redirect()->to($form->link());
        }

        $request->merge(['school' => ['domain' => $request->boolean('school.no_domain') ? null : self::domain($request->input('school.domain')),
            // without the rows left empty
            'holidays' => array_values(array_filter((array) $request->input('school.holidays'), fn ($row) => is_array($row) && array_filter($row)))] + (array) $request->input('school'),
            'classes' => array_values((array) $request->input('classes'))]);
        $answers = $request->validate($this->rules(), $this->messages(), $this->labels(count((array) $request->input('classes'))));

        foreach ($answers['classes'] as &$class) {
            // only what belongs to the other answers
            $class['minutes'] = (int) ($class['minutes'] === 'more' ? $class['minutes_more'] : $class['minutes']);
            $class['years'] = $class['level'] === 'rookie' ? $class['years'] : null;
            $class['language_level'] = \App\Support\LanguageLevel::for($class['language'], $class['language_level']);
            unset($class['minutes_more']);
        }
        unset($class);
        $form->update(['answers' => $answers, 'sent_at' => now()]);
        SchoolContract::ofForm($form, App::getLocale());

        return redirect()->to($form->link())->with('sent', true);
    }

    // ────────────────────────────────────────────────────────────────

    private function form(Request $request, string $token): SchoolForm
    {
        $form = SchoolForm::where('token', $token)->firstOrFail();
        App::setLocale($request->session()->get('school_form_language') ?? $form->language);

        return $form;
    }

    /** "https://www.myschool.org/en", "@myschool.org" or "ana@myschool.org" is "myschool.org". */
    private static function domain($written): ?string
    {
        $domain = mb_strtolower(trim((string) $written));
        $domain = preg_replace(['~^[a-z]+://~', '~^.*@~', '~[/?#:].*$~', '~^www\.~'], '', $domain);

        return $domain === '' ? null : $domain;
    }

    private function rules(): array
    {
        $ownDomain = function (string $attribute, $value, Closure $fail) {
            if (!str_contains($value, '.') || !filter_var($value, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME)) {
                $fail(__('school_form.errors.domain'));
            } elseif (in_array($value, self::EVERYONES, true)) {
                $fail(__('school_form.errors.everyones', ['domain' => $value]));
            }
        };

        return [
            'school.name' => 'required|string|max:255',
            'school.city' => 'required|string|max:120',
            'school.country' => 'required|string|max:120',
            'school.timezone' => 'required|timezone',
            'school.start_month' => 'required|integer|between:1,12',
            'school.end_month' => 'required|integer|between:1,12',
            'school.holidays' => 'nullable|array|max:' . self::MOST_HOLIDAYS,
            'school.holidays.*.name' => 'required|string|max:80',
            'school.holidays.*.start_date' => 'required|date_format:Y-m-d',
            'school.holidays.*.end_date' => 'required|date_format:Y-m-d|after_or_equal:school.holidays.*.start_date',
            'school.no_domain' => 'nullable|boolean',
            'school.domain' => ['nullable', 'required_without:school.no_domain', 'string', 'max:255', $ownDomain],
            'school.contact_name' => 'required|string|max:255',
            'school.contact_email' => 'required|email|max:255',
            'school.mood' => ['required', Rule::in(array_keys(SchoolDomain::MOOD))],
            'school.investments' => 'nullable|boolean',
            'classes' => 'required|array|min:1|max:' . self::MOST,
            'classes.*.name' => 'required|string|max:60|distinct:ignore_case',
            'classes.*.level' => ['required', Rule::in([...array_keys(SchoolForm::LEVELS), 'advise'])],
            'classes.*.students' => 'required|integer|between:1,500',
            'classes.*.first' => 'required|date_format:Y-m',
            'classes.*.minutes' => 'required|in:30,45,60,more',
            'classes.*.minutes_more' => 'nullable|required_if:classes.*.minutes,more|integer|between:61,1200',
            'classes.*.years' => ['nullable', 'required_if:classes.*.level,rookie', Rule::in(array_keys(SchoolForm::YEARS))],
            'classes.*.language' => ['required', Rule::in(array_keys(config('zedville.languages')))],
            'classes.*.language_level' => ['required', Rule::in(array_keys(\App\Support\LanguageLevel::OPTIONS))],
            'classes.*.switch' => 'required|in:yes,no',
            'classes.*.tutor_name' => 'nullable|string|max:255',
            'classes.*.tutor_email' => 'nullable|email|max:255',
            'notes' => 'nullable|string|max:3000',
        ];
    }

    private function messages(): array
    {
        $missing = __('school_form.errors.missing');

        return ['required' => $missing, 'required_if' => $missing, 'required_without' => $missing, 'email' => __('school_form.errors.email'),
            'distinct' => __('school_form.errors.distinct')]
            + array_fill_keys(['string', 'max', 'min', 'integer', 'between', 'in', 'timezone', 'date_format', 'after_or_equal', 'array', 'boolean'], __('school_form.errors.check'));
    }

    /** Each answer by its question, those of a class with the class. */
    private function labels(int $classes): array
    {
        $labels = ['classes' => __('school_form.steps.classes'), 'school.mood' => __('school_form.mood'), 'school.investments' => __('school_form.investments')];
        foreach (['name', 'city', 'country', 'timezone', 'start_month', 'end_month', 'domain', 'contact_name', 'contact_email'] as $key) {
            $labels['school.' . $key] = __('school_form.school.' . $key);
        }
        for ($i = 0; $i < self::MOST_HOLIDAYS; $i++) {
            foreach (['name' => 'name', 'start_date' => 'first', 'end_date' => 'last'] as $field => $key) {
                $labels["school.holidays.$i.$field"] = __('school_form.school.holidays') . ', ' . mb_strtolower(__('school_form.school.holiday_' . $key));
            }
        }
        for ($i = 0; $i < $classes; $i++) {
            foreach (['name', 'level', 'students', 'first', 'minutes', 'minutes_more', 'years', 'language', 'language_level', 'switch', 'tutor_name', 'tutor_email'] as $key) {
                $labels["classes.$i.$key"] = __('school_form.class', ['n' => $i + 1]) . ', ' . __('school_form.classes.' . $key);
            }
        }

        return $labels;
    }
}
