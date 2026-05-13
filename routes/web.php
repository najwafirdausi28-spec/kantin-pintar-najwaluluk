<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\LoginController;

// Redirect halaman utama ke menu jika sudah login, ke login jika belum
Route::get('/', function () {
    if (auth()->check()) {
        return redirect('/menu');
    }
    return redirect('/login');
});

// ======================
// LOGIN
// ======================

Route::middleware('guest')->group(function () {

    Route::get('/login', [LoginController::class, 'index'])->name('login');

    Route::post('/login', [LoginController::class, 'authenticate']);

});

// Logout
Route::post('/logout', [LoginController::class, 'logout']);


// ======================
// SISWA
// ======================

// Siswa langsung masuk menu sebagai pembeli
Route::get('/login-form/siswa', function () {
    $user = \App\Models\User::where('role', 'pembeli')->first();
    if ($user) {
        \Illuminate\Support\Facades\Auth::login($user);
        return redirect('/menu');
    }
    return redirect('/login')->with('loginError', 'User siswa tidak ditemukan!');
});

// Semua orang bisa melihat menu makanan
Route::get('/menu', [MenuController::class, 'index']);


// ======================
// ADMIN LOGIN
// ======================

Route::get('/login-form/admin', function () {
    return view('login.admin');
});


// ======================
// FITUR YANG HARUS LOGIN
// ======================

Route::middleware('auth')->group(function () {

    // Keranjang
    Route::post('/cart', [\App\Http\Controllers\CartController::class, 'store'])->name('cart.store');

    Route::get('/cart', [\App\Http\Controllers\CartController::class, 'index'])->name('cart.index');

    Route::delete('/cart/{id}', [\App\Http\Controllers\CartController::class, 'destroy'])->name('cart.destroy');

    // Order
    Route::post('/order/confirm', [\App\Http\Controllers\OrderController::class, 'store'])->name('order.confirm');

    Route::get('/order/pay/{id}', [\App\Http\Controllers\OrderController::class, 'pay'])->name('order.pay');

    // Admin menu
    Route::get('/menu/create', [MenuController::class, 'create']);

    Route::post('/menu/store', [MenuController::class, 'store']);

    Route::get('/menu/edit/{id}', [MenuController::class, 'edit']);

    Route::post('/menu/update/{id}', [MenuController::class, 'update']);

    Route::get('/menu/delete/{id}', [MenuController::class, 'destroy']);
});