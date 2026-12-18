<?php

use App\Http\Controllers\Auth\AdminLoginOtpController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\OtpVerificationController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])
                ->name('register');

    Route::post('register', [RegisteredUserController::class, 'store']);

    Route::get('login', [AuthenticatedSessionController::class, 'create'])
                ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
                ->name('password.request');

    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
                ->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
                ->name('password.reset');

    Route::post('reset-password', [NewPasswordController::class, 'store'])
                ->name('password.store');

    Route::get('admin/verify-otp', [AdminLoginOtpController::class, 'notice'])
                ->name('admin.otp.notice');

    Route::post('admin/verify-otp', [AdminLoginOtpController::class, 'verify'])
                ->middleware('throttle:10,1')
                ->name('admin.otp.verify');

    Route::post('admin/verify-otp/resend', [AdminLoginOtpController::class, 'resend'])
                ->middleware('throttle:6,1')
                ->name('admin.otp.resend');

    Route::post('admin/verify-otp/cancel', [AdminLoginOtpController::class, 'cancel'])
                ->name('admin.otp.cancel');
});

Route::middleware('auth')->group(function () {
    Route::get('verify-email', [OtpVerificationController::class, 'notice'])
                ->name('verification.notice');

    Route::post('verify-email', [OtpVerificationController::class, 'verify'])
                ->middleware('throttle:10,1')
                ->name('verification.verify');

    Route::post('email/verification-notification', [OtpVerificationController::class, 'resend'])
                ->middleware('throttle:6,1')
                ->name('verification.send');

    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
                ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
                ->name('logout');
});
