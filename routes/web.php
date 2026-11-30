<?php

use App\Http\Controllers\Admin\ClienteController;
use App\Http\Controllers\Admin\ProdutoController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

// Tela de Shopping (pública, não exige login)
Route::get('/shop', [ShopController::class, 'index'])->name('shop');

Route::middleware(['auth', 'verified'])->group(function () {
   Route::view('dashboard', 'admin.dashboard')->name('dashboard');
});

// Área administrativa (apenas role = admin)
Route::middleware(['auth', 'verified', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('produtos', ProdutoController::class)->except('show');
        Route::resource('clientes', ClienteController::class)->except('show');
    });

require __DIR__.'/settings.php';
