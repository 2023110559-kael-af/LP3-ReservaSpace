<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ProveedorController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth'])->group(function () {
    // Redireccion segun el rol del usuario autenticado
    Route::get('dashboard', function () {
        /** @var \App\Models\User $user */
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
        Route::get('/usuarios/{user}/editar', [AdminController::class, 'editarUsuario'])->name('usuarios.editar');
        Route::put('/usuarios/{user}', [AdminController::class, 'updateUsuario'])->name('usuarios.update');
        Route::post('/usuarios/{user}/toggle', [AdminController::class, 'toggleEstado'])->name('usuarios.toggle');
        Route::get('/reportes', [AdminController::class, 'reportes'])->name('reportes');
    });

    // Rutas para proveedor
    Route::middleware('role:proveedor')->prefix('proveedor')->name('proveedor.')->group(function () {
        Route::get('/dashboard', [ProveedorController::class, 'dashboard'])->name('dashboard');
        Route::get('/espacios', [ProveedorController::class, 'espacios'])->name('espacios');
        Route::get('/espacios/crear', [ProveedorController::class, 'crearEspacio'])->name('espacios.crear');
        Route::post('/espacios', [ProveedorController::class, 'storeEspacio'])->name('espacios.store');
        Route::get('/espacios/{espacio}/editar', [ProveedorController::class, 'editarEspacio'])->name('espacios.editar');
        Route::put('/espacios/{espacio}', [ProveedorController::class, 'updateEspacio'])->name('espacios.update');
        Route::delete('/espacios/{espacio}', [ProveedorController::class, 'eliminarEspacio'])->name('espacios.eliminar');
        Route::post('/espacios/{espacio}/toggle', [ProveedorController::class, 'toggleEstado'])->name('espacios.toggle');
        Route::get('/sedes', [ProveedorController::class, 'sedes'])->name('sedes');
        Route::post('/sedes', [ProveedorController::class, 'storeSede'])->name('sedes.store');
        Route::put('/sedes/{sede}', [ProveedorController::class, 'updateSede'])->name('sedes.update');
    });

    // Rutas para cliente
    Route::middleware('role:cliente')->prefix('cliente')->name('cliente.')->group(function () {
        Route::get('/dashboard', [ClienteController::class, 'dashboard'])->name('dashboard');
        Route::get('/catalogo', [ClienteController::class, 'catalogo'])->name('catalogo');
        Route::get('/reservas', [ClienteController::class, 'reservas'])->name('reservas');
        Route::get('/reservas/solicitar', [ClienteController::class, 'solicitarReserva'])->name('reservas.solicitar');
        Route::post('/reservas', [ClienteController::class, 'storeReserva'])->name('reservas.store');
        Route::post('/reservas/{reserva}/cancelar', [ClienteController::class, 'cancelarReserva'])->name('reservas.cancelar');
        Route::post('/reservas/{reserva}/calificar', [ClienteController::class, 'calificarReserva'])->name('reservas.calificar');
        Route::get('/reservas/{reserva}/ticket', [ClienteController::class, 'ticketReserva'])->name('reservas.ticket');
    });
});

require __DIR__.'/settings.php';
