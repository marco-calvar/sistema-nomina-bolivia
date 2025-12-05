<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use App\Models\Nomina;
use App\Models\DetalleNomina;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $rol = $user->role ? $user->role->nombre : null;

        // Redirigir a dashboard específico según rol
        switch ($rol) {
            case 'RRHH':
                return redirect()->route('rrhh.dashboard');
            case 'Finanzas':
                return redirect()->route('finanzas.dashboard');
            case 'Auditor':
                return redirect()->route('auditor.dashboard');
            case 'Administrador':
                return redirect()->route('admin.dashboard');
            case 'Empleado':
                return $this->dashboardEmpleado();
            default:
                return $this->dashboardDefault();
        }
    }

    private function dashboardRRHH()
    {
        $totalEmpleados = Empleado::where('estado', 'activo')->count();
        $empleadosInactivos = Empleado::where('estado', 'inactivo')->count();
        $ultimaNomina = Nomina::where('estado', 'completado')->latest('periodo')->first();
        $nominasPendientes = Nomina::whereIn('estado', ['pendiente', 'procesada'])->count();
        $nominasRecientes = Nomina::latest('periodo')->take(5)->get();

        return view('dashboards.rrhh', compact('totalEmpleados', 'empleadosInactivos', 'ultimaNomina', 'nominasPendientes', 'nominasRecientes'));
    }

    private function dashboardFinanzas()
    {
        $nominasAutorizadas = Nomina::where('estado', 'completado')->count();
        $nominasEnRevision = Nomina::where('estado', 'procesada')->count();
        $nominasRechazadas = Nomina::where('estado', 'rechazada')->count();
        $totalADesembolsar = Nomina::where('estado', 'completado')->sum('monto_total');
        $nominasPendientes = Nomina::where('estado', 'procesada')->get();

        return view('dashboards.finanzas', compact('nominasAutorizadas', 'nominasEnRevision', 'nominasRechazadas', 'totalADesembolsar', 'nominasPendientes'));
    }

    private function dashboardAuditor()
    {
        $totalNominas = Nomina::count();
        $nominasCompletas = Nomina::where('estado', 'completado')->count();
        $nominasConErrores = Nomina::where('estado', 'error')->count();
        $totalEmpleados = Empleado::count();
        $nominasRecientes = Nomina::latest('created_at')->take(10)->get();

        return view('dashboards.auditor', compact('totalNominas', 'nominasCompletas', 'nominasConErrores', 'totalEmpleados', 'nominasRecientes'));
    }

    private function dashboardAdmin()
    {
        $totalEmpleados = Empleado::count();
        $totalUsuarios = \App\Models\User::count();
        $totalNominas = Nomina::count();
        $totalEmpleadosActivos = Empleado::where('estado', 'activo')->count();
        $usuarios = \App\Models\User::with('role')->latest('created_at')->get();

        return view('dashboards.admin', compact('totalEmpleados', 'totalUsuarios', 'totalNominas', 'totalEmpleadosActivos', 'usuarios'));
    }

    private function dashboardEmpleado()
    {
        $user = auth()->user();
        $empleado = Empleado::where('user_id', $user->id)->first();
        
        if ($empleado) {
            $detallesNomina = DetalleNomina::where('empleado_id', $empleado->id)
                ->with('nomina')
                ->latest('created_at')
                ->get();
            
            return view('dashboard-empleado', compact('empleado', 'detallesNomina'));
        }

        return view('dashboards.error', ['mensaje' => 'No tienes perfil de empleado']);
    }

    private function dashboardDefault()
    {
        $totalEmpleados = Empleado::where('estado', 'activo')->count();
        $ultimaNomina = Nomina::where('estado', 'completado')->latest('periodo')->first();
        $nominasRecientes = Nomina::latest('periodo')->take(5)->get();

        return view('dashboard', compact('totalEmpleados', 'ultimaNomina', 'nominasRecientes'));
    }
}
