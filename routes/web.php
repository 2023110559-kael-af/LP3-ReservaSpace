<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    // Redireccion segun el rol del usuario autenticado
    Route::get('dashboard', function () {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->isProveedor()) {
            return redirect()->route('proveedor.dashboard');
        }

        return redirect()->route('cliente.dashboard');
    })->name('dashboard');

    // Rutas para administrador
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/usuarios', [AdminController::class, 'usuarios'])->name('usuarios');
        Route::get('/usuarios/crear', [AdminController::class, 'crearUsuario'])->name('usuarios.crear');
        Route::post('/usuarios', [AdminController::class, 'storeUsuario'])->name('usuarios.store');
    });

    // Rutas para proveedor
    Route::middleware('role:proveedor')->prefix('proveedor')->name('proveedor.')->group(function () {
        Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');
        Route::get('/espacios', fn () => view('dashboard'))->name('espacios');
    });

    // Rutas para cliente
    Route::middleware('role:cliente')->prefix('cliente')->name('cliente.')->group(function () {
        Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');
        Route::get('/catalogo', fn () => view('dashboard'))->name('catalogo');
        Route::get('/reservas', fn () => view('dashboard'))->name('reservas');
    });
});

require __DIR__.'/settings.php';
