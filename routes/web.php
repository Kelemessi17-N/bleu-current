
<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return redirect('/home');
});

Route::get('/home', function () {
    return view('home');
})->name('Home');

Route::get('/mission', function () {
    return view('mission');
})->name('Mission');

Route::get('/about-us', function () {
    return view('about-us');
})->name('About-Us');

Route::get('/rankings', function () {
    return view('rankings');
})->name('Rankings');

Route::get('/donate', function () {
    return view('donate');
})->name('Donate');

Route::get('/help-clean-the-ocean', function () {
    return view('help-clean-the-ocean');
})->name('Help-clean-the-ocean');

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::view('/donate', 'donate')->name('donate');

require __DIR__ . '/auth.php';
