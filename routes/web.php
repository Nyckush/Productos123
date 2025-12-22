<?php
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductoController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VentasController;



Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/productos/download-pdf', [ProductoController::class, 'downloadPdf'])->name('productos.downloadPdf');

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::resource('productos', ProductoController::class);




Route::patch('ventas/{id}/cancelar', [VentasController::class, 'cancelar'])->name('ventas.cancelar');
Route::get('ventas/producto/{id}', [VentasController::class, 'getProductoInfo'])->name('ventas.producto.info');

Route::get('/ventas/download-pdf', [VentasController::class, 'downloadPdf'])->name('ventas.downloadPdf');
Route::resource('ventas', VentasController::class);


Route::get('/ventas/{id}/ticket', [VentasController::class, 'downloadTicket'])->name('ventas.ticket');