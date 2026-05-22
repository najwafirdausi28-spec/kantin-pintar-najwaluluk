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

Route::middleware(['guest', 'no-cache'])->group(function () {

    Route::get('/login', [LoginController::class, 'index'])->name('login');

    Route::post('/login', [LoginController::class, 'authenticate']);

});

// Logout
Route::get('/logout', function () {
    return redirect('/login');
})->middleware('no-cache');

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
    if (auth()->check()) {
        return redirect('/menu');
    }
    return view('login.admin');
})->middleware('no-cache');


// ======================
// FITUR YANG HARUS LOGIN
// ======================

Route::middleware(['auth', 'no-cache'])->group(function () {

    // Keranjang
    Route::post('/cart', [\App\Http\Controllers\CartController::class, 'store'])->name('cart.store');

    Route::get('/cart', [\App\Http\Controllers\CartController::class, 'index'])->name('cart.index');

    Route::delete('/cart/{id}', [\App\Http\Controllers\CartController::class, 'destroy'])->name('cart.destroy');

    // Order
    Route::post('/order/confirm', [\App\Http\Controllers\OrderController::class, 'store'])->name('order.confirm');

    Route::get('/order/pay/{id}', [\App\Http\Controllers\OrderController::class, 'pay'])->name('order.pay');
    Route::delete('/order/{id}', [\App\Http\Controllers\OrderController::class, 'destroy'])->name('order.destroy');

    // Admin menu
    Route::middleware('admin')->group(function () {
        Route::patch('/order/{id}/paid', [\App\Http\Controllers\OrderController::class, 'markPaid'])->name('order.markPaid');
        Route::get('/menu/create', [MenuController::class, 'create']);
        Route::post('/menu/store', [MenuController::class, 'store']);
        Route::get('/menu/edit/{id}', [MenuController::class, 'edit']);
        Route::put('/menu/update/{id}', [MenuController::class, 'update']);
        Route::delete('/menu/delete/{id}', [MenuController::class, 'destroy']);
    });
});