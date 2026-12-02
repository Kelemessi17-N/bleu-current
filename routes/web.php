<?php

use App\Http\Controllers\PartnerController;
use App\Http\Controllers\ProfileController;

use Illuminate\Support\Facades\Route;

// Homepage

Route::get('/', function () {

    return view('donate');

})->name('Home');

// Our Mission

Route::get('/ourMission', function () {

    return view('ourMission');

})->name('ourMission');

// Donate

Route::get('/donate', function () {

    return view('donate');

})->name('Donate');

// Profile routes

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

Route::get('/partner', [PartnerController::class, 'index'])->name('partner.index');
Route::post('/partner', [PartnerController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('partner.store');

require __DIR__ . '/auth.php';


