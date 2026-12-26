<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    // A whole class signs up at the same time and from the same address: a school is one IP.
    Route::middleware('guest.locale')->group(function () {
        Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
        Route::post('register', [RegisteredUserController::class, 'store'])->middleware('throttle:60,1,register');
    });

    Route::get('login', [AuthenticatedSessionController::class, 'create'])
                ->middleware('guest.locale')
                ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store'])->middleware('guest.locale');

    // A forgotten password, without the school (Daniel, 2026-12-26): a link by e-mail or the tutor's click. The limits
    // have their own names: a whole class asks from one address, and the waiting page asks every few seconds.
    Route::middleware('guest.locale')->group(function () {
        Route::controller(PasswordResetLinkController::class)->group(function () {
            Route::get('forgot-password', 'create')->name('password.request');
            Route::post('forgot-password', 'store')->middleware('throttle:60,1,forgot')->name('password.email');
            Route::get('forgot-password/sent', 'sent')->name('password.sent');
            Route::post('forgot-password/tutor', 'ask')->middleware('throttle:60,1,forgot')->name('password.tutor');
            Route::get('forgot-password/wait', 'wait')->name('password.wait');
            Route::get('forgot-password/state', 'state')->middleware('throttle:1200,1,forgot-state')->name('password.state');
            Route::get('forgot-password/enter', 'enter')->name('password.enter');
        });
        Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
        Route::post('reset-password', [NewPasswordController::class, 'store'])->middleware('throttle:60,1,forgot')->name('password.store');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('verify-email', EmailVerificationPromptController::class)
                ->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
                ->middleware(['signed', 'throttle:6,1'])
                ->name('verification.verify');

    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
                ->middleware('throttle:6,1')
                ->name('verification.send');

    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
                ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
                ->name('logout');
});
