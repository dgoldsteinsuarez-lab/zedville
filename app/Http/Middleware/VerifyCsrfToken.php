<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        // a school's form, behind its private link: it doesn't use who is logged in (App\Http\Controllers\SchoolFormController)
        'school-form/*',
        // the same for the contract it signs (App\Http\Controllers\LegalController)
        'school-contract/*',
    ];
}
