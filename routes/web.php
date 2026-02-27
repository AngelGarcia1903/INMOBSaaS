<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\Agent\AgentDashboardController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Rutas Públicas
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

// El catálogo es accesible para todos, logueados o no
Route::get('/propiedades', [PropertyController::class, 'index'])->name('propiedades.index');


/*
|--------------------------------------------------------------------------
| Rutas Protegidas (Requieren Inicio de Sesión)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {

    // Redirección inteligente del Dashboard genérico
    Route::get('/dashboard', function () {
        if (Auth::user()->role === 'agent') {
            return redirect()->route('agent.dashboard');
        }
        return view('dashboard');
    })->name('dashboard');

    // Portal específico del Asesor
    Route::get('/asesor/dashboard', [AgentDashboardController::class, 'index'])->name('agent.dashboard');

    // Gestión del Perfil de Usuario
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
