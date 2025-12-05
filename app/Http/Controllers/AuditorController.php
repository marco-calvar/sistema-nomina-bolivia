<?php

namespace App\Http\Controllers;

use App\Models\Nomina;
use App\Models\Empleado;
use App\Models\DetalleNomina;
use Illuminate\Http\Request;

class AuditorController extends Controller
{
    // Dashboard específico Auditor
    public function dashboard()
    {
        $totalNominas = Nomina::count();
        $nominasAprobadas = Nomina::where('estado', 'aprobada')->count();
        $nominasRechazadas = Nomina::where('estado', 'rechazada')->count();
        $empleadosRegistrados = Empleado::count();
        
        return view('auditor.dashboard', compact(
            'totalNominas',
            'nominasAprobadas',
            'nominasRechazadas',
            'empleadosRegistrados'
        ));
    }

    // Ver todas las nóminas para auditar
    public function listarNominas(Request $request)
    {
        $query = Nomina::latest('periodo');

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->filled('periodo')) {
            $query->where('periodo', $request->periodo);
        }

        $nominas = $query->paginate(15);
        
        return view('auditor.nominas.index', compact('nominas'));
    }

    // Auditar nómina específica
    public function auditarNomina(Nomina $nomina)
    {
        $detalles = $nomina->detalles()->paginate(15);
        $usuario = $nomina->usuario;
        
        $estadisticas = [
            'total_empleados' => $nomina->empleados_procesados,
            'total_base' => $detalles->sum('salario_base'),
            'total_bonificaciones' => $detalles->sum('total_bonificaciones'),
            'total_deducciones' => $detalles->sum('total_deducciones'),
            'total_liquido' => $detalles->sum('salario_liquido'),
        ];

        return view('auditor.nominas.auditar', compact('nomina', 'detalles', 'usuario', 'estadisticas'));
    }

    // Verificar empleado específico en nómina
    public function verifiearEmpleado(Nomina $nomina, Empleado $empleado)
    {
        $detalle = $nomina->detalles()
                         ->where('empleado_id', $empleado->id)
                         ->firstOrFail();

        $desglose = json_decode($detalle->desglose, true);

        return view('auditor.nominas.verificar-empleado', compact('nomina', 'empleado', 'detalle', 'desglose'));
    }

    // Reportes de auditoría
    public function reportes(Request $request)
    {
        $query = Nomina::query();

        if ($request->filled('fecha_desde')) {
            $query->where('periodo', '>=', $request->fecha_desde);
        }

        if ($request->filled('fecha_hasta')) {
            $query->where('periodo', '<=', $request->fecha_hasta);
        }

        $nominas = $query->get();

        $estadisticas = [
            'total_nóminas' => $nominas->count(),
            'monto_total_procesado' => $nominas->sum('monto_total'),
            'promedio_por_nomina' => $nominas->avg('monto_total'),
            'empleados_procesados' => $nominas->sum('empleados_procesados'),
        ];

        $distribucion = [
            'procesada' => Nomina::where('estado', 'procesada')->count(),
            'aprobada' => Nomina::where('estado', 'aprobada')->count(),
            'rechazada' => Nomina::where('estado', 'rechazada')->count(),
            'cancelada' => Nomina::where('estado', 'cancelada')->count(),
        ];

        return view('auditor.reportes.index', compact('estadisticas', 'distribucion'));
    }

    // Consistencia de datos
    public function validarConsistencia()
    {
        $empleados = Empleado::all();
        $inconsistencias = [];

        foreach ($empleados as $emp) {
            // Verificar si tiene historial de nóminas
            if ($emp->detallesNomina()->count() === 0 && $emp->estado === 'activo') {
                $inconsistencias[] = [
                    'tipo' => 'Sin nóminas',
                    'empleado' => $emp->nombre,
                    'cedula' => $emp->cedula,
                ];
            }

            // Verificar salario base válido
            if ($emp->salario_base <= 0) {
                $inconsistencias[] = [
                    'tipo' => 'Salario inválido',
                    'empleado' => $emp->nombre,
                    'cedula' => $emp->cedula,
                ];
            }
        }

        return view('auditor.validacion.consistencia', compact('inconsistencias', 'empleados'));
    }

    // Log de operaciones (simulado)
    public function logOperaciones(Request $request)
    {
        $query = Nomina::query();

        if ($request->filled('usuario')) {
            $query->whereHas('usuario', fn($q) => $q->where('name', 'like', "%{$request->usuario}%"));
        }

        $operaciones = $query->latest('created_at')->paginate(50);

        return view('auditor.logs.operaciones', compact('operaciones'));
    }

    // Comparativa de nóminas
    public function comparar()
    {
        $nominas = Nomina::latest('periodo')->take(12)->get();
        
        return view('auditor.comparativas.index', compact('nominas'));
    }

    // Exportar reporte de auditoría
    public function exportarReporte(Request $request)
    {
        $periodo = $request->periodo ?? date('Y-m');
        $nomina = Nomina::where('periodo', $periodo)->first();

        if (!$nomina) {
            return redirect()->back()->with('error', 'No hay nómina para ese período');
        }

        $contenido = $this->generarReporteAuditoria($nomina);
        $nombreArchivo = "AUDITORIA_" . str_replace('-', '', $periodo) . ".txt";

        return response()->streamDownload(
            fn() => print($contenido),
            $nombreArchivo,
            ['Content-Type' => 'text/plain; charset=utf-8']
        );
    }

    private function generarReporteAuditoria(Nomina $nomina)
    {
        $lineas = [];
        $lineas[] = "========== REPORTE DE AUDITORÍA NÓMINA ==========";
        $lineas[] = "Período: " . $nomina->periodo;
        $lineas[] = "Fecha de Procesamiento: " . $nomina->created_at->format('d/m/Y H:i');
        $lineas[] = "Usuario Procesa: " . $nomina->usuario->name;
        $lineas[] = "Estado: " . strtoupper($nomina->estado);
        $lineas[] = "";
        $lineas[] = "RESUMEN FINANCIERO:";
        $lineas[] = "- Empleados Procesados: " . $nomina->empleados_procesados;
        $lineas[] = "- Monto Total: Bs. " . number_format($nomina->monto_total, 2, ',', '.');
        $lineas[] = "";
        $lineas[] = "DETALLES:";
        
        foreach ($nomina->detalles as $detalle) {
            $lineas[] = sprintf(
                "%s | %s | Base: %.2f | Bonif: %.2f | Deduc: %.2f | Liquido: %.2f",
                $detalle->empleado->cedula,
                $detalle->empleado->nombre,
                $detalle->salario_base,
                $detalle->total_bonificaciones,
                $detalle->total_deducciones,
                $detalle->salario_liquido
            );
        }

        return implode("\n", $lineas);
    }
}
