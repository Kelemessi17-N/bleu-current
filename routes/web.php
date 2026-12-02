
<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Homepage
Route::get('/', function () {
    return view('donate');
})->name('Home');

// this is pure for the  demo, will be added to middleware auth afterwards.
Route::get('/personal', function () {return view('personal');});
Route::get('/business', function () {return view('business');});

// About Us

// Rankings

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

require __DIR__.'/auth.php';
