<?php

use App\Http\Controllers\CarritoController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\FacturaController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\StripeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/auth/login');
});

Route::middleware('auth')->group(function () {
    Route::resource('/productos', ProductoController::class)->middleware('role:admin');
    Route::resource('/categorias', CategoriaController::class)->middleware('role:admin');

    Route::prefix('/pedidos')->group(function () {
        Route::get('/', [PedidoController::class, 'index'])->name('pedidos.index');
        Route::post('/{id}', [PedidoController::class, 'makeInvoice'])->name('pedidos.makeInvoice');
        Route::get('/{id}', [PedidoController::class, 'show'])->name('pedidos.show');
        Route::delete('/{id}', [PedidoController::class, 'cancelOrder'])->name('pedidos.cancel');
    });

    Route::prefix('/comprar')->group(function () {
        Route::get('/', [CarritoController::class, 'showProductsCatalog'])->name('carrito.index');
        Route::post('/add', [CarritoController::class, 'store'])->name('carrito.add');
    });

    Route::prefix('/carrito')->group(function () {
        Route::get('/', [CarritoController::class, 'showCart']);
        Route::post('/checkout', [CarritoController::class, 'checkout'])->name('checkout');
        Route::post('/remove/{id}', [CarritoController::class, 'removeFromCart']);
        Route::put('/update/{id}', [CarritoController::class, 'updateQuantity']);
    });

    Route::prefix('/facturas')->group(function () {
        Route::get('/', [FacturaController::class, 'index'])->name('facturas.index');
        Route::get('/{id}', [FacturaController::class, 'show'])->name('facturas.show');
    })->middleware('role:admin');

    Route::get('/stripe/success', [StripeController::class, 'success'])->name('stripe.success');
    Route::get('/stripe/cancel', [StripeController::class, 'cancel'])->name('stripe.cancel');
});

Route::fallback(function () {
    return redirect('/auth/login');
});


require __DIR__ . '/auth.php';
