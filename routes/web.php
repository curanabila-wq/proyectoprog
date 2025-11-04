<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\CatGastoController;
use App\Http\Controllers\GastoController;
use App\Http\Controllers\IngresoController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FormaDePagoController;
use App\Http\Controllers\ComparativaController;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// --- RUTAS DE REGISTRO ---
Route::get('/registro', [UsuarioController::class, 'create'])->name('register');
Route::post('/usuarios', [UsuarioController::class, 'store'])->name('usuarios.store');

// --- RUTAS DE LOGIN / LOGOUT ---
Route::get('/login', [UsuarioController::class, 'showLoginForm'])->name('login');
Route::post('/login', [UsuarioController::class, 'login']);
Route::post('/logout', [UsuarioController::class, 'logout'])->name('logout');

// ... (Tus rutas de login, registro, etc. aquí arriba) ...

// --- RUTA PRINCIPAL (DASHBOARD) ---
Route::get('/dashboard', [DashboardController::class, 'index'])
     ->middleware('auth')
     ->name('dashboard');

//Rutas recuperar contraseña
Route::get('/recuperar', [UsuarioController::class, 'showEmailForm'])->name('password.emailForm');
    Route::post('/recuperar', [UsuarioController::class, 'sendResetLink'])->name('password.sendLink');
    Route::get('/restablecer/{token}', [UsuarioController::class, 'showResetForm'])->name('password.resetForm');
    Route::post('/restablecer', [UsuarioController::class, 'updatePassword'])->name('password.resetSave');

    
    
Route::middleware('auth')->group(function () {

    /// --- RUTAS DE GASTOS (CRUD Completo) ---
    // (Movimos estas rutas aquí adentro para protegerlas)
    Route::get('/gastos', [GastoController::class, 'index'])->name('gastos.index');
    Route::get('/gastos/crear', [GastoController::class, 'create'])->name('gastos.create');
    Route::post('/gastos', [GastoController::class, 'store'])->name('gastos.store');
    
    // ¡NUEVA RUTA DE DETALLES!
    Route::get('/gastos/{idGasto}/detalles', [GastoController::class, 'show'])->name('gastos.show');
    
    Route::get('/gastos/{idGasto}/edit', [GastoController::class, 'edit'])->name('gastos.edit');
    Route::put('/gastos/{idGasto}', [GastoController::class, 'update'])->name('gastos.update');
    Route::delete('/gastos/{idGasto}', [GastoController::class, 'destroy'])->name('gastos.destroy');


    // --- RUTAS DE CATEGORÍAS ---
    Route::get('/categorias', [CatGastoController::class, 'index'])->name('catgastos.index');
    Route::post('/categorias', [CatGastoController::class, 'store'])->name('catgastos.store');
    
    // --- RUTAS DE INGRESOS (CRUD Completo) ---
    Route::get('/ingresos', [IngresoController::class, 'index'])->name('ingresos.index');
    Route::get('/ingresos/crear', [IngresoController::class, 'create'])->name('ingresos.create');
    Route::post('/ingresos', [IngresoController::class, 'store'])->name('ingresos.store');
    Route::get('/ingresos/{idIngreso}/edit', [IngresoController::class, 'edit'])->name('ingresos.edit');
    Route::put('/ingresos/{idIngreso}', [IngresoController::class, 'update'])->name('ingresos.update');
    Route::delete('/ingresos/{idIngreso}', [IngresoController::class, 'destroy'])->name('ingresos.destroy');
    // --- RUTAS DE FORMAS DE PAGO ---
    Route::get('/formas-de-pago', [FormaDePagoController::class, 'index'])->name('formasdepago.index');
    Route::post('/formas-de-pago', [FormaDePagoController::class, 'store'])->name('formasdepago.store');
    
    // --- RUTAS DE GASTOS (CRUD Completo) ---
    // ... (tus rutas de gastos .index, .create, .store, .show, .edit, .update, .destroy) ...

    // --- ¡NUEVAS RUTAS DE EXPORTACIÓN! ---
    Route::get('/gastos/{idGasto}/exportar/pdf', [GastoController::class, 'exportPDF'])->name('gastos.export.pdf');
    Route::get('/gastos/{idGasto}/exportar/csv', [GastoController::class, 'exportCSV'])->name('gastos.export.csv');
    
    Route::get('/comparativa', [ComparativaController::class, 'index'])->name('comparativa.index');
    
    // --- RUTA PARA CERRAR SESIÓN
    Route::get('/logout', [UsuarioController::class, 'logout'])->name('logout');


    // --- RUTA PARA GENERAR COPIA DE SEGURIDAD
    Route::get('/backup', [UsuarioController::class, 'generarBackup'])->name('backup');
    Route::get('/backup-json', [UsuarioController::class, 'generarBackupJson'])->name('backup.json');
});
