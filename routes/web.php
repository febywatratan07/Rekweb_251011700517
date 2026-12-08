<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductClientController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/check', function () {
    return response()->json(['message' => 'Api route works']);
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// Route Mahasiswa
Route::get('/mahasiswa', [MahasiswaController::class, 'index'])->name('mahasiswa.index');
Route::resource('mahasiswa', MahasiswaController::class);

// Products (Role Admin)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
});

// Products Umum (Semua User yang Login)
Route::middleware('auth')->group(function () {
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');
});

// Products Client (Web Client yang mengonsumsi REST API)
Route::prefix('client/products')
    ->name('client.products.')
    ->group(function () {
        Route::get('/', [ProductClientController::class, 'index'])->name('index');
        Route::get('/create', [ProductClientController::class, 'create'])->name('create');
        Route::post('/', [ProductClientController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [ProductClientController::class, 'edit'])->name('edit');
        Route::put('/{id}', [ProductClientController::class, 'update'])->name('update');
        Route::delete('/{id}', [ProductClientController::class, 'destroy'])->name('destroy');
    });