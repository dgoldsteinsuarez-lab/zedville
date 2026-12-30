<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Contact address
    |--------------------------------------------------------------------------
    |
    | The email address on the contact page and in the public pages' footer.
    | Empty: neither shows one.
    |
    */
    'contact_email' => env('ZEDVILLE_CONTACT_EMAIL'),

    /*
    |--------------------------------------------------------------------------
    | Academic Year Start Month
    |--------------------------------------------------------------------------
    |
    | The calendar month (1 = January ... 12 = December) that the academic
    | year rolls over on. Used by badge/point calculations to decide which
    | "academic year" a given month/year belongs to (e.g. month >= this
    | value means the academic year is "$year-" . ($year + 1)).
    |
    | Previously this was hardcoded independently across multiple files
    | with inconsistent values (9 in most places, 4 in FinheroPointService).
    | Confirmed canonical value: April (4).
    |
    */
    'academic_year_start_month' => 4,

    /*
    |--------------------------------------------------------------------------
    | Months per turn, by level (grade_levels.sort_order)
    |--------------------------------------------------------------------------
    | How many real months each month of play is for saved and invested money
    | (Daniel, 2026-11-09: "calcula cuál es la mejor opción para aprender sobre
    | economía y aplícalo"). The salary, the bills and the loans stay monthly.
    | Advance: a quarter - 2.5 years in a school year, savings grow about 18 %,
    | one tax return a simulated year. Advance Economist: half a year - 10 years
    | over its two courses, a whole business cycle, and a central bank decision
    | shows its effect 2 to 4 turns later. Levels not listed: 1 (App\Support\Level::turnMonths).
    */
    'turn_months' => [4 => 3, 5 => 6],

    /*
    |--------------------------------------------------------------------------
    | Monthly Salary
    |--------------------------------------------------------------------------
    |
    | What every student is paid a month until the Owner sets another salary in
    | Admin > City and shops > Monthly salary. Never read it here: what is paid
    | in a month is App\Models\CitySalary::of().
    | A round 3,950 since 2026-12-29 (Daniel: "redondea el sueldo"); it was 3,952.40.
    |
    */
    'monthly_salary' => 3950.00,


    /*
    |--------------------------------------------------------------------------
    | Automatic month-end penalty for ALL students
    |--------------------------------------------------------------------------
    |
    | The penalty (expenses under 91% of the monthly salary) is currently only
    | applied when a student happens to log in on the last day of the month.
    | When this is true, a scheduled job applies it to every student instead,
    | as the Admin Roles & Permissions doc describes ("system event, no admin
    | action"). OFF by default because it changes real balances: switch it on
    | with ZEDVILLE_AUTO_PENALTY=true in .env only after the owner agrees.
    |
    */
    'auto_penalty' => (bool) env('ZEDVILLE_AUTO_PENALTY', false),

    /*
    |--------------------------------------------------------------------------
    | Inactive Student Alert Threshold
    |--------------------------------------------------------------------------
    |
    | Days with no login and no activity_completions row before a Tutor gets
    | an "inactive student" alert (Admin Roles & Permissions doc §2.3).
    |
    */
    'inactive_days_threshold' => 14,

    /*
    |--------------------------------------------------------------------------
    | Emergency Fund Auto-Transfer Percentage
    |--------------------------------------------------------------------------
    |
    | Previously hardcoded only as a fallback default on each individual
    | config('zedville.emargency_fund_persentage', 20) call site - the key
    | itself was never actually defined here, so there was nothing to
    | centrally change. Confirmed canonical value: 20 (the fallback every
    | call site already agreed on).
    |
    */
    'emargency_fund_persentage' => 20,

    /*
    |--------------------------------------------------------------------------
    | Fixed Monthly Bills
    |--------------------------------------------------------------------------
    |
    | Rent and School Fees amounts, previously hardcoded independently
    | across BankController, CitizenActivationController, and
    | CitizenActivationService (11 separate literals across the three
    | files, all agreeing on the same values). Confirmed canonical values:
    | Rent 300, School Fees 1000.
    |
    | Rent 580 since 2026-11-15 (Daniel: "mi idea era que rookie fueran 50%
    | e Intermedio una subida ... subimos el alquiler"): with it a Rookie's
    | needs - the bills and the survey's groceries, lunch and transport - are
    | about half the salary, and the Intermediate's go above that.
    |
    */
    'rent' => 580,
    'school_fees' => 1000,

    /*
    |--------------------------------------------------------------------------
    | VAT
    |--------------------------------------------------------------------------
    |
    | Zedville's VAT, already included in every shop price. The receipt shows
    | how much of the total it is (Daniel, 2026-11-16: "sí" to VAT on the
    | receipt). 10 %, like the invoice of FinHero task 20; real countries
    | have several rates, and food usually pays less.
    |
    */
    'vat' => 0.10,

    /*
    |--------------------------------------------------------------------------
    | Student languages
    |--------------------------------------------------------------------------
    |
    | Languages students can use (lang/<code>/). Each also has a beginner
    | version for A2/B1 learners in lang/<code>_easy/, which only needs the
    | texts that are written more simply - anything missing there comes
    | from the standard version (BeginnerTranslationLoader). A class's
    | teacher chooses standard or beginner (classes.language_level).
    |
    */
    'languages' => [
        'en' => 'English',
        'es' => 'Español',
        'fr' => 'Français',
        'de' => 'Deutsch',
    ],

];
