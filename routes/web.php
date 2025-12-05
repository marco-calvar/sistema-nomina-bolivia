<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

use App\Http\Controllers\NominaController;
use App\Http\Controllers\EmpleadoController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RRHHController;
use App\Http\Controllers\FinanzasController;
use App\Http\Controllers\AuditorController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Auth;

// Login simple
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function () {
    $email = request('email');
    $password = request('password');
    
    if (Auth::attempt(['email' => $email, 'password' => $password])) {
        return redirect('/dashboard');
    }
    
    return back()->withErrors(['email' => 'Credenciales inválidas']);
})->name('login.post');

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout');

Route::get('/', function () {
    if (auth()->guest()) {
        return redirect('/login');
    }
    return redirect('/dashboard');
});

Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ==================== RUTAS RRHH ====================
    Route::middleware('permiso:ver_empleados')->prefix('rrhh')->name('rrhh.')->group(function () {
        Route::get('dashboard', [RRHHController::class, 'dashboard'])->name('dashboard');
        Route::get('empleados', [RRHHController::class, 'listarEmpleados'])->name('empleados.index');
        
        Route::middleware('permiso:crear_empleados')->group(function () {
            Route::get('empleados/crear', [RRHHController::class, 'crearEmpleado'])->name('empleados.crear');
            Route::post('empleados', [RRHHController::class, 'guardarEmpleado'])->name('empleados.guardar');
        });
        
        Route::middleware('permiso:editar_empleados')->group(function () {
            Route::get('empleados/{empleado}/editar', [RRHHController::class, 'editarEmpleado'])->name('empleados.editar');
            Route::put('empleados/{empleado}', [RRHHController::class, 'actualizarEmpleado'])->name('empleados.actualizar');
            Route::post('empleados/{empleado}/estado', [RRHHController::class, 'cambiarEstadoEmpleado'])->name('empleados.estado');
        });

        Route::middleware('permiso:procesar_nomina')->group(function () {
            Route::get('nomina/procesar', [RRHHController::class, 'procesarNomina'])->name('nomina.procesar');
            Route::post('nomina/ejecutar', [RRHHController::class, 'ejecutarNomina'])->name('nomina.ejecutar');
        });

        Route::get('nomina', [RRHHController::class, 'listarNominas'])->name('nomina.index');
        Route::get('nomina/{nomina}/detalle', [RRHHController::class, 'verDetalleNomina'])->name('nomina.detalle');
    });

    // ==================== RUTAS FINANZAS ====================
    Route::middleware('permiso:autorizar_nomina')->prefix('finanzas')->name('finanzas.')->group(function () {
        Route::get('dashboard', [FinanzasController::class, 'dashboard'])->name('dashboard');
        Route::get('nominas-revision', [FinanzasController::class, 'listarNominasRevision'])->name('nominas.revision');
        Route::get('nominas/{nomina}/autorizar', [FinanzasController::class, 'verParaAutorizar'])->name('nominas.autorizar');
        Route::post('nominas/{nomina}/autorizar', [FinanzasController::class, 'autorizarNomina'])->name('nominas.autorizar.post');
        Route::post('nominas/{nomina}/rechazar', [FinanzasController::class, 'rechazarNomina'])->name('nominas.rechazar');
        
        Route::middleware('permiso:generar_sigep')->group(function () {
            Route::get('nominas/{nomina}/generar-sigep', [FinanzasController::class, 'generarSIGEP'])->name('nominas.generar-sigep');
            Route::get('sigep/{periodo}/descargar', [FinanzasController::class, 'descargarSIGEP'])->name('sigep.descargar');
        });

        Route::get('reportes', [FinanzasController::class, 'reportes'])->name('reportes');
        Route::get('historial', [FinanzasController::class, 'historialAutorizaciones'])->name('historial');
    });

    // ==================== RUTAS AUDITOR ====================
    Route::middleware('permiso:ver_auditoria')->prefix('auditor')->name('auditor.')->group(function () {
        Route::get('dashboard', [AuditorController::class, 'dashboard'])->name('dashboard');
        Route::get('nominas', [AuditorController::class, 'listarNominas'])->name('nominas.index');
        Route::get('nominas/{nomina}/auditar', [AuditorController::class, 'auditarNomina'])->name('nominas.auditar');
        Route::get('nominas/{nomina}/empleado/{empleado}', [AuditorController::class, 'verifiearEmpleado'])->name('empleado.verificar');
        Route::get('reportes', [AuditorController::class, 'reportes'])->name('reportes');
        Route::get('validacion', [AuditorController::class, 'validarConsistencia'])->name('validacion');
        Route::get('logs', [AuditorController::class, 'logOperaciones'])->name('logs');
        Route::get('comparativas', [AuditorController::class, 'comparar'])->name('comparativas');
        Route::get('exportar', [AuditorController::class, 'exportarReporte'])->name('exportar');
    });

    // ==================== RUTAS ADMINISTRADOR ====================
    Route::middleware('permiso:gestionar_usuarios')->prefix('admin')->name('admin.')->group(function () {
        Route::get('dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        
        Route::get('usuarios', [AdminController::class, 'gestionarUsuarios'])->name('usuarios.index');
        Route::get('usuarios/crear', [AdminController::class, 'crearUsuario'])->name('usuarios.crear');
        Route::post('usuarios', [AdminController::class, 'guardarUsuario'])->name('usuarios.guardar');
        Route::get('usuarios/{usuario}/editar', [AdminController::class, 'editarUsuario'])->name('usuarios.editar');
        Route::put('usuarios/{usuario}', [AdminController::class, 'actualizarUsuario'])->name('usuarios.actualizar');
        Route::delete('usuarios/{usuario}', [AdminController::class, 'eliminarUsuario'])->name('usuarios.eliminar');
        Route::post('usuarios/{usuario}/bloquear', [AdminController::class, 'bloquearUsuario'])->name('usuarios.bloquear');
        Route::post('usuarios/{usuario}/desbloquear', [AdminController::class, 'desbloquearUsuario'])->name('usuarios.desbloquear');
        
        Route::get('roles-permisos', [AdminController::class, 'rolesPermisos'])->name('roles.index');
        Route::get('roles/{role}/permisos', [AdminController::class, 'editarPermisos'])->name('roles.editar-permisos');
        Route::post('roles/{role}/permisos', [AdminController::class, 'guardarPermisos'])->name('roles.guardar-permisos');
        
        Route::get('estadisticas', [AdminController::class, 'estadisticas'])->name('estadisticas');
        Route::get('reportes', [AdminController::class, 'reportes'])->name('reportes');
        Route::get('logs', [AdminController::class, 'logs'])->name('logs');
        Route::get('respaldar', [AdminController::class, 'respaldarBD'])->name('respaldar');
        Route::get('salud', [AdminController::class, 'saludSistema'])->name('salud');
    });

    // ==================== RUTAS LEGADO (COMPATIBILIDAD) ====================
    // Rutas solo para RRHH, Administrador (Gestión de Empleados)
    Route::middleware('permiso:ver_empleados')->group(function () {
        Route::resource('empleados', EmpleadoController::class)->except(['create', 'store', 'edit', 'update', 'destroy']);
        Route::middleware('permiso:crear_empleados')->post('/empleados', [EmpleadoController::class, 'store'])->name('empleados.store');
        Route::middleware('permiso:crear_empleados')->get('/empleados/create', [EmpleadoController::class, 'create'])->name('empleados.create');
        Route::middleware('permiso:editar_empleados')->get('/empleados/{empleado}/edit', [EmpleadoController::class, 'edit'])->name('empleados.edit');
        Route::middleware('permiso:editar_empleados')->put('/empleados/{empleado}', [EmpleadoController::class, 'update'])->name('empleados.update');
        Route::middleware('permiso:editar_empleados')->post('empleados/{empleado}/cambiar-estado', [EmpleadoController::class, 'cambiarEstado'])->name('empleados.cambiar-estado');
        Route::get('empleados/{empleado}/historial', [EmpleadoController::class, 'historial'])->name('empleados.historial');
    });

    // Rutas solo para Nómina (RRHH, Finanzas, Administrador)
    Route::middleware('permiso:ver_nomina')->group(function () {
        Route::resource('nomina', NominaController::class)->except(['create', 'store']);
        Route::middleware('permiso:procesar_nomina')->get('/nomina/create', [NominaController::class, 'create'])->name('nomina.create');
        Route::middleware('permiso:procesar_nomina')->post('/nomina', [NominaController::class, 'store'])->name('nomina.store');
        Route::middleware('permiso:autorizar_nomina')->get('nomina/{nomina}/descargar-pdf', [NominaController::class, 'descargarNominaPDF'])->name('nomina.descargar-pdf');
    });
    
    // Descargar comprobante (disponible para empleados y admins)
    Route::get('comprobante/{comprobante}/descargar', [NominaController::class, 'descargarComprobante'])->name('comprobante.descargar');
});
