<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MotocicletaController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\AbonoController;
use App\Http\Controllers\HistorialController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReporteController;

// Raíz
Route::get('/', fn () => redirect('/motocicletas'));

// ── Rutas públicas (solo invitados) ──────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::post('/register', [AuthController::class, 'register'])->name('register');
    Route::get('/forgot-password',        [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password',       [AuthController::class, 'processForgotPassword'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password',        [AuthController::class, 'resetPassword'])->name('password.update');
});

// ── Rutas autenticadas ────────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // ── Todos los roles: solo lectura ─────────────────────────────────────────
    Route::get('/motocicletas',           [MotocicletaController::class, 'index'])->name('motocicletas.index');
    Route::get('/clientes',               [ClienteController::class,     'index'])->name('clientes.index');
    Route::get('/ventas',                 [VentaController::class,        'index'])->name('ventas.index');
    Route::get('/historial',              [HistorialController::class,    'index'])->name('historial.index');

    // ── Admin + Gerente: reportes ─────────────────────────────────────────────
    Route::middleware('role:admin,gerente')->group(function () {
        Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');
    });

    // ── Admin + Vendedor: gestión de clientes (sin eliminar) ──────────────────
    Route::middleware('role:admin,vendedor')->group(function () {
        Route::get('/clientes/create',           [ClienteController::class, 'create'])->name('clientes.create');
        Route::post('/clientes',                 [ClienteController::class, 'store'])->name('clientes.store');
        Route::get('/clientes/{cliente}/edit',   [ClienteController::class, 'edit'])->name('clientes.edit');
        Route::put('/clientes/{cliente}',        [ClienteController::class, 'update'])->name('clientes.update');
        Route::patch('/clientes/{cliente}',      [ClienteController::class, 'update']);

        // Ventas (RF-5, RF-9, RF-10, RF-11)
        Route::get('/ventas/create',  [VentaController::class, 'create'])->name('ventas.create');
        Route::post('/ventas',        [VentaController::class, 'store'])->name('ventas.store');

        // Abonos (RF-13)
        Route::post('/abonos', [AbonoController::class, 'store'])->name('abonos.store');
    });

    // ── Solo Admin: inventario + eliminar + usuarios ──────────────────────────
    Route::middleware('role:admin')->group(function () {

        // Motocicletas CRUD (RF-1, RF-2, RF-3, RF-4)
        Route::get('/motocicletas/create',                [MotocicletaController::class, 'create'])->name('motocicletas.create');
        Route::post('/motocicletas',                      [MotocicletaController::class, 'store'])->name('motocicletas.store');
        Route::get('/motocicletas/{motocicleta}/edit',    [MotocicletaController::class, 'edit'])->name('motocicletas.edit');
        Route::put('/motocicletas/{motocicleta}',         [MotocicletaController::class, 'update'])->name('motocicletas.update');
        Route::patch('/motocicletas/{motocicleta}',       [MotocicletaController::class, 'update']);
        Route::delete('/motocicletas/{motocicleta}',                              [MotocicletaController::class, 'destroy'])->name('motocicletas.destroy');
        Route::delete('/motocicletas/{motocicleta}/imagen',                       [MotocicletaController::class, 'destroyImagenPrincipal'])->name('motocicletas.imagen.destroy');
        Route::delete('/motocicletas/{motocicleta}/imagenes/{motoImagen}',        [MotocicletaController::class, 'destroyImagen'])->name('motocicletas.imagenes.destroy');

        // Eliminar clientes y ventas
        Route::delete('/clientes/{cliente}', [ClienteController::class, 'destroy'])->name('clientes.destroy');
        Route::delete('/ventas/{venta}',     [VentaController::class,   'destroy'])->name('ventas.destroy');

        // Gestión de usuarios
        Route::get('/usuarios',                   [UserController::class, 'index'])->name('usuarios.index');
        Route::get('/usuarios/create',            [UserController::class, 'create'])->name('usuarios.create');
        Route::post('/usuarios',                  [UserController::class, 'store'])->name('usuarios.store');
        Route::get('/usuarios/{usuario}/edit',    [UserController::class, 'edit'])->name('usuarios.edit');
        Route::put('/usuarios/{usuario}',         [UserController::class, 'update'])->name('usuarios.update');
        Route::patch('/usuarios/{usuario}',       [UserController::class, 'update']);
        Route::delete('/usuarios/{usuario}',      [UserController::class, 'destroy'])->name('usuarios.destroy');
    });
});
