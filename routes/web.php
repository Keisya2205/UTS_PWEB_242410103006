<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [PageController::class, 'login'])->name('login'); // tampilkan form login
Route::post('/login', [PageController::class, 'dashboard'])->name('login.process'); // proses login

Route::get('/dashboard', [PageController::class, 'showDashboard'])->name('dashboard.show');
Route::get('/pengelolaan', [PageController::class, 'pengelolaan'])->name('pengelolaan');
Route::get('/profile', [PageController::class, 'profile'])->name('profile');
Route::post('/logout', [PageController::class, 'logout'])->name('logout');

Route::get('/logout', function () {
    return redirect()->route('login');
});


