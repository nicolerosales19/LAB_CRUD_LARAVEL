<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

// 🔥 AGREGA ESTO
Route::middleware('auth')->group(function () {
    Route::get('/profile', function () {
        return 'Perfil funcionando 🔥';
    })->name('profile.edit');
    Route::resource('products', ProductController::class);
});

require __DIR__.'/auth.php';

