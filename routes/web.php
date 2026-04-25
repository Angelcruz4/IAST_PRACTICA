<?php

use App\Http\Controllers\SmsRecoveryController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/sms-recovery', [SmsRecoveryController::class, 'form'])->name('sms-recovery');
Route::post('/sms-send', [SmsRecoveryController::class, 'sendCode']);
Route::post('/sms-verify', [SmsRecoveryController::class, 'verifyCode']);
Route::post('/sms-reset', [SmsRecoveryController::class, 'resetPassword']);
require __DIR__.'/auth.php';
