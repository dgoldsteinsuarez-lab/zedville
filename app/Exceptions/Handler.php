<?php

namespace App\Exceptions;

use App\Http\Middleware\SetGuestLocale;
use App\Http\Middleware\SetStudentLocale;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of exception types with their corresponding custom log levels.
     *
     * @var array<class-string<\Throwable>, \Psr\Log\LogLevel::*>
     */
    protected $levels = [
        //
    ];

    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<\Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register()
    {
        $this->reportable(function (Throwable $e) {
            //
        });

        $this->renderable(function (HttpException $e, Request $request) {
            if ($e->getStatusCode() === 419) {
                return $this->pageExpired($request);
            }
            $this->speak($request); // for the page that says what happened (views/errors/minimal)

            return null;
        });
    }

    /** From here on in the visitor's language: the student's, or before logging in the one of the log-in page. */
    private function speak(Request $request)
    {
        $user = Auth::user();
        $user ? SetStudentLocale::apply($user) : SetGuestLocale::apply($request);

        return $user;
    }

    /**
     * A form sent from a page that had expired - the session ends after
     * config('session.lifetime') minutes without activity, and logging in
     * renews every form's code - no longer shows Laravel's "419 Page Expired"
     * (Daniel, 2026-11-10/16): back to the page, or to the log-in page, with a
     * notice in the student's language. Nothing of the form was saved.
     */
    private function pageExpired(Request $request)
    {
        $user = $this->speak($request);

        // a page's script: most send JSON without asking for JSON back (fetch's Accept is */*)
        if ($request->expectsJson() || $request->isJson()) {
            // the page's own script keeps the old code, so only a reload helps
            return response()->json(['status' => false, 'message' => __('layout.page_expired_reload')], 419);
        }

        if (!$user) {
            return redirect()->route('login')->withInput($request->only('email'))->with('page_expired', true);
        }

        $back = url()->previous();

        return redirect()->to($back !== $request->fullUrl() ? $back : route('dashboard'))
            ->withInput($request->except(array_merge($this->dontFlash, ['_token', 'pin', 'card_pin'])))
            ->with('error', __('layout.page_expired'));
    }
}
