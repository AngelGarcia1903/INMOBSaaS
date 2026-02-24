<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PropertyController; // <-- NO OLVIDES ESTA LÍNEA
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// AQUÍ AÑADIMOS TUS PROPIEDADES
Route::get('/propiedades', [PropertyController::class, 'index'])->name('propiedades.index');

Route::middleware('auth')->group(function () {
    // GRUPO DE RUTAS PROTEGIDAS (Solo usuarios logueados)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
