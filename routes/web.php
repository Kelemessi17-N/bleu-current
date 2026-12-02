<?php

use App\Http\Controllers\PartnerController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('donate');
})->name('Home');

// this is pure for the  demo, will be added to middleware auth afterwards.
Route::get('/personal', function () {return view('personal');});
Route::get('/business', function () {return view('business');});

// About Us

// Rankings
Route::get('/partner', [PartnerController::class, 'index'])->name('partner.index');
Route::post('/partner', [PartnerController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('partner.store');

// Donate
Route::get('/donate', function () {
    return view('donate');
})->name('Donate');

// Help clean the ocean

// Login

// Profile routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::view('/donate', 'donate')->name('donate');

require __DIR__ . '/auth.php';
