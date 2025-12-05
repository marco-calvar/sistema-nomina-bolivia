<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Models\Nomina;
use App\Models\Empleado;
use App\Models\DetalleNomina;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    // Dashboard Admin - Panel de control del sistema
    public function dashboard()
    {
        $totalUsuarios = User::count();
        $totalEmpleados = Empleado::count();
        $totalNominas = Nomina::count();
        $montoTotalPagado = Nomina::where('estado', 'cancelada')->sum('monto_total');
        
        $usuariosPorRol = User::with('role')
                             ->get()
                             ->groupBy(function ($user) {
                                 return $user->role->nombre ?? 'Sin Rol';
                             })
                             ->map(fn($users) => $users->count());

        $nominasUltimos30Dias = Nomina::where('created_at', '>=', now()->subDays(30))->count();

        return view('admin.dashboard', compact(
            'totalUsuarios',
            'totalEmpleados',
            'totalNominas',
            'montoTotalPagado',
            'usuariosPorRol',
            'nominasUltimos30Dias'
        ));
    }

    // Gestión de usuarios
    public function gestionarUsuarios()
    {
        $usuarios = User::with('role')
                       ->orderBy('name')
                       ->paginate(20);

        return view('admin.usuarios.index', compact('usuarios'));
    }

    // Crear usuario
    public function crearUsuario()
    {
        $roles = Role::all();
        return view('admin.usuarios.crear', compact('roles'));
    }

    // Guardar usuario
    public function guardarUsuario(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'role_id' => 'required|exists:roles,id',
        ]);

        $validated['password'] = bcrypt($validated['password']);
        
        $user = User::create($validated);

        return redirect()->route('admin.usuarios.index')->with('success', 'Usuario creado correctamente');
    }

    // Editar usuario
    public function editarUsuario(User $usuario)
    {
        $roles = Role::all();
        return view('admin.usuarios.editar', compact('usuario', 'roles'));
    }

    // Actualizar usuario
    public function actualizarUsuario(Request $request, User $usuario)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $usuario->id,
            'role_id' => 'required|exists:roles,id',
            'password' => 'nullable|min:8|confirmed',
        ]);

        if ($request->filled('password')) {
            $validated['password'] = bcrypt($validated['password']);
        } else {
            unset($validated['password']);
        }

        $usuario->update($validated);

        return redirect()->route('admin.usuarios.index')->with('success', 'Usuario actualizado correctamente');
    }

    // Eliminar usuario
    public function eliminarUsuario(User $usuario)
    {
        $usuario->delete();
        return redirect()->route('admin.usuarios.index')->with('success', 'Usuario eliminado correctamente');
    }

    // Bloquear/Desbloquear usuario
    public function bloquearUsuario(User $usuario)
    {
        $usuario->update(['email_verified_at' => null]);
        return redirect()->back()->with('success', 'Usuario bloqueado');
    }

    public function desbloquearUsuario(User $usuario)
    {
        $usuario->update(['email_verified_at' => now()]);
        return redirect()->back()->with('success', 'Usuario desbloqueado');
    }

    // Gestión de roles y permisos
    public function rolesPermisos()
    {
        $roles = Role::with('permisos')->get();
        return view('admin.roles.index', compact('roles'));
    }

    // Editar permisos de un rol
    public function editarPermisos(Role $role)
    {
        $permisos = $role->permisos;
        $todosPermisos = \App\Models\Permiso::all();
        
        return view('admin.roles.editar-permisos', compact('role', 'permisos', 'todosPermisos'));
    }

    // Guardar permisos de un rol
    public function guardarPermisos(Request $request, Role $role)
    {
        $validated = $request->validate([
            'permisos' => 'array',
            'permisos.*' => 'exists:permisos,id',
        ]);

        $role->permisos()->sync($validated['permisos'] ?? []);

        return redirect()->route('admin.roles.index')->with('success', 'Permisos actualizados correctamente');
    }

    // Estadísticas generales del sistema
    public function estadisticas()
    {
        // Estadísticas mensuales
        $nominasPorMes = Nomina::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as mes, COUNT(*) as total, SUM(monto_total) as monto')
                              ->groupBy('mes')
                              ->orderBy('mes', 'desc')
                              ->take(12)
                              ->get();

        // Empleados por escalafón
        $empleadosPorEscalafon = Empleado::with('escalafon')
                                        ->get()
                                        ->groupBy(function ($emp) {
                                            return $emp->escalafon->nombre ?? 'Sin escalafón';
                                        })
                                        ->map(fn($emps) => $emps->count());

        // Estados de nóminas
        $estadosNomina = [
            'procesada' => Nomina::where('estado', 'procesada')->count(),
            'aprobada' => Nomina::where('estado', 'aprobada')->count(),
            'rechazada' => Nomina::where('estado', 'rechazada')->count(),
            'cancelada' => Nomina::where('estado', 'cancelada')->count(),
        ];

        // Actividad de usuarios
        $actividadUsuarios = User::with('nominas')
                                ->get()
                                ->map(fn($user) => [
                                    'nombre' => $user->name,
                                    'rol' => $user->role->nombre ?? 'Sin Rol',
                                    'nominas_procesadas' => $user->nominas->count(),
                                ])
                                ->sortByDesc('nominas_procesadas');

        return view('admin.estadisticas.index', compact(
            'nominasPorMes',
            'empleadosPorEscalafon',
            'estadosNomina',
            'actividadUsuarios'
        ));
    }

    // Configuración del sistema
    public function configuracion()
    {
        return view('admin.configuracion.index');
    }

    // Guardar configuración
    public function guardarConfiguracion(Request $request)
    {
        // Guardar en archivo .env o en tabla de configuración
        // Por ahora, aquí va la lógica de guardado
        
        return redirect()->back()->with('success', 'Configuración guardada correctamente');
    }

    // Logs del sistema
    public function logs()
    {
        $logFile = storage_path('logs/laravel.log');
        $logs = file_exists($logFile) ? file_get_contents($logFile) : '';
        
        return view('admin.logs.index', compact('logs'));
    }

    // Respaldar base de datos
    public function respaldarBD()
    {
        $nombreArchivo = 'backup_nominas_' . date('Y-m-d_His') . '.sqlite';
        $origen = database_path('database.sqlite');
        $destino = storage_path('backups/' . $nombreArchivo);

        if (!is_dir(storage_path('backups'))) {
            mkdir(storage_path('backups'), 0755, true);
        }

        copy($origen, $destino);

        return response()->download($destino, $nombreArchivo)->deleteFileAfterSend(true);
    }

    // Salud del sistema
    public function saludSistema()
    {
        $checks = [
            'Base de Datos' => $this->verificarBD(),
            'Almacenamiento' => $this->verificarAlmacenamiento(),
            'Permisos de Archivos' => $this->verificarPermisos(),
        ];

        return view('admin.salud.index', compact('checks'));
    }

    private function verificarBD()
    {
        try {
            \DB::connection()->getPdo();
            return ['estado' => 'ok', 'mensaje' => 'Conexión activa'];
        } catch (\Exception $e) {
            return ['estado' => 'error', 'mensaje' => $e->getMessage()];
        }
    }

    private function verificarAlmacenamiento()
    {
        $path = storage_path();
        if (is_writable($path)) {
            return ['estado' => 'ok', 'mensaje' => 'Almacenamiento escribible'];
        }
        return ['estado' => 'error', 'mensaje' => 'Almacenamiento no escribible'];
    }

    private function verificarPermisos()
    {
        $path = storage_path('logs');
        if (is_writable($path)) {
            return ['estado' => 'ok', 'mensaje' => 'Permisos correctos'];
        }
        return ['estado' => 'error', 'mensaje' => 'Permisos incorrectos'];
    }

    // Reportes del sistema
    public function reportes()
    {
        // Estadísticas principales
        $totalUsuarios = User::count();
        $totalEmpleados = Empleado::count();
        $totalNominas = Nomina::count();
        $montoTotalProcessado = Nomina::sum('monto_total');

        // Nóminas por estado
        $nominasPorEstado = [
            'procesada' => Nomina::where('estado', 'procesada')->count(),
            'aprobada' => Nomina::where('estado', 'aprobada')->count(),
            'rechazada' => Nomina::where('estado', 'rechazada')->count(),
            'cancelada' => Nomina::where('estado', 'cancelada')->count(),
        ];

        // Usuarios por rol
        $usuariosPorRol = User::with('role')->get()
                             ->groupBy(function ($user) {
                                 return $user->role ? $user->role->nombre : 'Sin Rol';
                             })
                             ->map(fn($users) => $users->count());

        // Top 10 empleados por monto pagado
        $topEmpleados = DetalleNomina::with('empleado')
                                     ->select('empleado_id', \DB::raw('SUM(salario_liquido) as total_pagado'))
                                     ->groupBy('empleado_id')
                                     ->orderByDesc('total_pagado')
                                     ->take(10)
                                     ->get();

        // Últimas 10 nóminas
        $nominasRecientes = Nomina::with('usuario')
                                  ->orderBy('created_at', 'desc')
                                  ->take(10)
                                  ->get();

        // Actividad de usuarios (últimos 7 días)
        $actividadUsuarios = User::where('created_at', '>=', now()->subDays(7))
                                 ->with('role')
                                 ->get();

        return view('admin.reportes.index', compact(
            'totalUsuarios',
            'totalEmpleados',
            'totalNominas',
            'montoTotalProcessado',
            'nominasPorEstado',
            'usuariosPorRol',
            'topEmpleados',
            'nominasRecientes',
            'actividadUsuarios'
        ));
    }
}
