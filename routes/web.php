<?php

use App\Http\Controllers\ProductoController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\TareaController;


use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');  
})->name('inicio');


/*Route::get('/productos', function () {
    return view('productos');
})->name('productos');*/


/*Route::get('/agenda', function () {
    return view('contactos');  
})->name('agenda');*/

Route::get('/contacto', function () {
    return view('contactanos');  
})->name('contacto');

Route::get('/productos', [ProductoController::class, 'index'])->name('productos.index');

Route::get('/productos/create', [ProductoController::class, 'create'])->name('productos.create');

Route::post('/productos', [ProductoController::class, 'store'])->name('productos.store');

Route::get('/agenda', [AgendaController::class, 'index'])->name('agenda.index');

Route::get('/tarea', [TareaController::class, 'index'])->name('tarea.index');

Route::get('tarea/create', [TareaController::class, 'create'])->name('tarea.create');

Route::post('/tarea', [TareaController::class, 'store'])->name('tarea.store');

Route::get('/tarea/{id}/edit', [TareaController::class, 'edit'])->name('tarea.edit');
Route::put('/tarea/{id}', [TareaController::class, 'update'])->name('tarea.update');
Route::delete('/tarea/{id}', [TareaController::class, 'destroy'])->name('tarea.destroy');

Route::get('/productos/{id}/edit', [ProductoController::class, 'edit'])->name('productos.edit');
Route::put('/productos/{id}', [ProductoController::class, 'update'])->name('productos.update');
Route::delete('/productos/{id}', [ProductoController::class, 'destroy'])->name('productos.destroy');



