<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\InvitationController;
use App\Http\Controllers\Auth\MagicLinkController;
use App\Http\Controllers\Auth\EmailOtpController;
use App\Http\Controllers\Auth\ProfileController;
use App\Http\Controllers\Auth\InterestsController;
use App\Http\Controllers\Auth\PillarsController;

Route::post('/invite', [InvitationController::class, 'invite']);

// Magic link flow
Route::get('/magic-link/user', [MagicLinkController::class, 'getUserByToken']);

// Email + OTP flow
Route::get('/verify-email', [EmailOtpController::class, 'verifyEmail']);
Route::get('/send-otp', [EmailOtpController::class, 'sendOtp']);
Route::get('/verify-otp', [EmailOtpController::class, 'verifyOtp']);

// Authenticated (via simple token middleware)
Route::middleware('token.auth')->group(function () {
    Route::post('/user/profile', [ProfileController::class, 'saveProfile']);
    Route::get('/wellness-interests', [InterestsController::class, 'index']);
    Route::post('/wellness-interests', [InterestsController::class, 'store']);

    Route::get('/wellbeing-pillars', [PillarsController::class, 'index']);
    Route::post('/wellbeing-pillars', [PillarsController::class, 'store']);
});
