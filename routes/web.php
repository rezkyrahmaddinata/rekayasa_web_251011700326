<?php

use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductClientController;
use Illuminate\Support\Facades\Route;

// Products (Role Admin) - diletakkan sebelum route {id}
Route::middleware('role:admin')->group(function () {
    Route::get('/products/create', [ProductsController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductsController::class, 'store'])->name('products.store');
    Route::get('/products/{id}/edit', [ProductsController::class, 'edit'])->name('products.edit');
    Route::get('/products/{id}/show', [ProductsController::class, 'show'])->name('products.show');
    Route::put('/products/{id}', [ProductsController::class, 'update'])->name('products.update');
    Route::delete('/products/{id}', [ProductsController::class, 'destroy'])->name('products.destroy');
});

// Products Umum (Semua User Login)
Route::middleware('auth')->group(function () {
Route::get('/products', [ProductsController::class, 'index'])->name('products.index');
Route::get('/products/{id}', [ProductsController::class, 'show'])->name('products.show');
Route::get('/products/{ids}/show', [ProductsController::class, 'show'])->name('products.show');
//
});

Route::get('/', function () {
    return view('welcome');
})->middleware('auth');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Tanpa login
Route::resource('mahasiswa', MahasiswaController::class);

// Dari Dosen

Route::get('/produk', function () {
    return view('produk.index');
})->middleware('checkage')->name('produk.index');

Route::get('/produk/input-usia', function () {
    return view('produk.input-usia');
})->name('produk.input-usia');

Route::get('/produk/detail', function () {
    return view('produk.detail');
})->middleware('checkage')->name('produk.detail');

Route::get('/produk/harga', function () {
    return view('produk.harga');
})->middleware('checkage')->name('produk.harga');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::middleware('auth')->group(function () {
Route::get('/products', [ProductsController::class, 'index'])->name('products.index');
Route::get('/products/{id}', [ProductsController::class, 'show'])->name('products.show');
Route::get('/products/{ids}/show', [ProductsController::class, 'show'])->name('products.show');
});


// ROUTE WEB CLIENT (KONSUMSI REST API)
Route::prefix('client/products')
    ->name('client.products.')
    ->controller(ProductClientController::class)
    ->group(function () {

        // Menampilkan semua produk
        Route::get('/', 'index')->name('index');

        // Form tambah produk
        Route::get('/create', 'create')->name('create');

        // Menyimpan produk melalui API
        Route::post('/', 'store')->name('store');

        // Form edit produk
        Route::get('/{id}/edit', 'edit')->name('edit');

        // Mengubah produk melalui API
        Route::put('/{id}', 'update')->name('update');

        // Menghapus produk melalui API
        Route::delete('/{id}', 'destroy')->name('destroy');

    });


require __DIR__.'/auth.php';
Route::get('/test-dd', function () {

    $produk = [
        'nama' => 'Laptop',
        'harga' => 5000000,
        'stok' => 10
    ];

    dd($produk);
    
});

Route::get('/test-dump', function () {

    $produk = [
        'nama' => 'Kopi',
        'harga' => 15000,
        'stok' => 20
    ];

    dump($produk);

    return 'Proses tetap berjalan setelah dump()';

});

Route::get('/test-exception', function () {

    try {

        // Simulasi kesalahan
        throw new \Exception('Contoh kesalahan untuk pengujian');

    } catch (\Exception $e) {

        // Mencatat kesalahan ke log
        \Illuminate\Support\Facades\Log::error(
            $e->getMessage()
        );

        // Menampilkan pesan kepada pengguna
        return response()->json([
            'success' => false,
            'message' => 'Kesalahan berhasil ditangani',
        ]);
    }

});