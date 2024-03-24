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

    Route::get('/login', [AuthenticatedSessionController::class, 'create'])
                ->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
    Route::post('reset_password', [AuthenticatedSessionController::class, 'resetPassword'])->name('reset.password');
    Route::get('/reset_password/change/{token}/{email}', [AuthenticatedSessionController::class, 'changePassword'])->name('reset.password.change');
    Route::post('/update', [AuthenticatedSessionController::class, 'updatePassword'])->name('reset.password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
                ->name('logout');
});
