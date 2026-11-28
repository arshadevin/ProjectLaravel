
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;

// Halaman awal
Route::get('/', function () {
    return redirect('/login');
});

// Halaman login
Route::get('/login', [LoginController::class, 'index']);

// Proses login
Route::post('/login', [LoginController::class, 'login']);

// Halaman yang dilindungi middleware
Route::middleware(['ceklogin'])->group(function () {

    Route::get('/dashboard', [LoginController::class, 'dashboard']);

    Route::post('/logout', [LoginController::class, 'logout']);

});
