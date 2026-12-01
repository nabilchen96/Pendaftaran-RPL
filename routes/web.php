<?php

use App\Http\Controllers\RplApplicationController;
use App\Http\Controllers\RplAuthController;
use App\Http\Controllers\RplReviewController;
use App\Http\Controllers\RplOperationsController;
use App\Http\Controllers\RplPaymentController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'rpl.home')->name('rpl.home');
Route::get('/login', [RplAuthController::class, 'form'])->name('login');
Route::get('/register', [RplAuthController::class, 'form'])->name('rpl.register');
Route::post('/login', [RplAuthController::class, 'login'])->middleware('throttle:10,1')->name('rpl.login.store');
Route::post('/register', [RplAuthController::class, 'register'])->middleware('throttle:5,1')->name('rpl.register.store');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [RplAuthController::class, 'logout'])->name('rpl.logout');
    Route::get('/jadwal', [RplOperationsController::class, 'calendar'])->name('rpl.calendar');
    Route::get('/kelola-jadwal', [RplOperationsController::class, 'schedule'])->name('rpl.schedule');
    Route::post('/kelola-jadwal/{stage}', [RplOperationsController::class, 'saveSchedule'])->name('rpl.schedule.save');
    Route::get('/pembayaran', [RplPaymentController::class, 'index'])->name('rpl.payments');
    Route::get('/pembayaran/{application}', [RplPaymentController::class, 'show'])->name('rpl.payment');
    Route::post('/pembayaran/{application}', [RplPaymentController::class, 'update'])->name('rpl.payment.update');
    Route::get('/dashboard', [RplApplicationController::class, 'index'])->name('rpl.dashboard');
    Route::get('/permohonan', [RplApplicationController::class, 'edit'])->name('rpl.edit');
    Route::post('/permohonan', [RplApplicationController::class, 'submit'])->name('rpl.submit');
    Route::post('/permohonan/tanggapan', [RplReviewController::class, 'respond'])->name('rpl.respond');
    Route::get('/pengelolaan/{application}', [RplReviewController::class, 'show'])->name('rpl.review');
    Route::post('/pengelolaan/{application}', [RplReviewController::class, 'update'])->name('rpl.review.update');
    Route::get('/berkas/{application}/{key}', [RplApplicationController::class, 'download'])->name('rpl.download');
});
