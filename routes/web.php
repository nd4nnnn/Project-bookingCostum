
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerRegisterController;
use App\Http\Controllers\MitraRegistrasiController;

// HALAMAN UTAMA
Route::get('/', function () {
    return redirect()->route('login');
});


// LOGIN DAN REGISTRASI CUSTOMER
Route::middleware('guest')->group(function () {

    // HALAMAN LOGIN
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    // PROSES LOGIN
    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.post');

    // HALAMAN REGISTRASI CUSTOMER
    Route::get('/register', [CustomerRegisterController::class, 'create'])
        ->name('register');

    // PROSES REGISTRASI CUSTOMER
    Route::post('/register', [CustomerRegisterController::class, 'store'])
        ->name('customer.register.store');

});


// REGISTRASI MITRA
Route::middleware('guest')->group(function () {

    // HALAMAN REGISTER MITRA
    Route::get('/register/mitra', [MitraRegistrasiController::class, 'create'])
        ->name('partner.register');

    // PROSES REGISTER MITRA
    Route::post('/register/mitra', [MitraRegistrasiController::class, 'store'])
        ->name('partner.register.store');

});


// LOGOUT
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// DASHBOARD CUSTOMER
Route::get('/customer/dashboard', function () {
    return view('customer.dashboard');
})
    ->middleware('auth')
    ->name('customer.dashboard');


// DASHBOARD UMUM
Route::get('/dashboard', function () {
    return view('dashboard');
})
    ->middleware('auth')
    ->name('dashboard');
