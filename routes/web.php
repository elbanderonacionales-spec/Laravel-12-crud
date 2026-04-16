<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/products', [ProductController::class, 'index'])->name('product.index');

Route::get('/create-product-list', [ProductController::class, 'create'])->name('product.create');

Route::post('/store-product-list', [ProductController::class, 'store'])->name('product.store');
Route::get('/show-product/{id}', [ProductController::class, 'show'])->name('product.show');

Route::get('/edit-product/{id}', [ProductController::class, 'edit'])->name('product.edit');

Route::put('/update-product/{id}', [ProductController::class, 'update'])->name('product.update');

Route::delete('/destroy-product/{id}', [ProductController::class, 'destroy'])->name('product.destroy');

Route::get('/deleted-product', [ProductController::class, 'trashedProducts'])->name('product.trashed');
Route::patch('/restore-product/{id}', [ProductController::class, 'restoreProduct'])->name('product.restore');
Route::delete('/deleted-product/{id}', [ProductController::class, 'deleteProduct'])->name('product.delete');
