<?php

namespace App\Http\Controllers;

use App\Models\Nomina;
use App\Models\DetalleNomina;
use Illuminate\Http\Request;

class FinanzasController extends Controller
{
    // Dashboard específico Finanzas
    public function dashboard()
    {
        $nominasPendientes = Nomina::where('estado', 'procesada')->count();
        $nominasAprobadas = Nomina::where('estado', 'aprobada')->count();
        $ultimaNomina = Nomina::latest('periodo')->first();
        $totalPendiente = Nomina::where('estado', 'procesada')->sum('monto_total');
        
        return view('finanzas.dashboard', compact(
            'nominasPendientes',
            'nominasAprobadas',
            'ultimaNomina',
            'totalPendiente'
        ));
    }

    // Revisar nóminas pendientes
    public function listarNominasRevision()
    {
        $nominas = Nomina::where('estado', 'procesada')
                        ->orWhere('estado', 'aprobada')
                        ->latest('periodo')
                        ->paginate(15);
        
        return view('finanzas.nominas.revision', compact('nominas'));
    }

    // Ver detalles para autorizar
    public function verParaAutorizar(Nomina $nomina)
    {
        $detalles = $nomina->detalles()->paginate(15);
        $resumen = [
            'total_base' => $detalles->sum('salario_base'),
            'total_bonificaciones' => $detalles->sum('total_bonificaciones'),
            'total_deducciones' => $detalles->sum('total_deducciones'),
            'total_liquido' => $detalles->sum('salario_liquido'),
        ];
        
        return view('finanzas.nominas.autorizar', compact('nomina', 'detalles', 'resumen'));
    }

    // Autorizar nómina
    public function autorizarNomina(Request $request, Nomina $nomina)
    {
        if ($nomina->estado !== 'procesada') {
            return redirect()->back()->with('error', 'Esta nómina no está pendiente de autorización');
        }

        $request->validate([
            'observaciones' => 'nullable|string|max:1000',
        ]);

        $nomina->update([
            'estado' => 'aprobada',
            'usuario_autoriza' => auth()->id(),
            'fecha_autorizacion' => now(),
            'observaciones_autorizacion' => $request->observaciones,
        ]);

        return redirect()->route('finanzas.nominas.revision')
                       ->with('success', "Nómina de {$nomina->periodo} autorizada correctamente");
    }

    // Rechazar nómina
    public function rechazarNomina(Request $request, Nomina $nomina)
    {
        $request->validate([
            'motivo' => 'required|string|max:1000',
        ]);

        $nomina->update([
            'estado' => 'rechazada',
            'usuario_rechaza' => auth()->id(),
            'fecha_rechazo' => now(),
            'motivo_rechazo' => $request->motivo,
        ]);

        return redirect()->route('finanzas.nominas.revision')
                       ->with('success', "Nómina rechazada. Se debe reprocesar.");
    }

    // Generar archivo SIGEP
    public function generarSIGEP(Nomina $nomina)
    {
        if ($nomina->estado !== 'aprobada') {
            return redirect()->back()->with('error', 'Solo se pueden exportar nóminas aprobadas');
        }

        try {
            $contenido = $this->construirArchivoSIGEP($nomina);
            $nombreArchivo = "SIGEP_" . str_replace('-', '', $nomina->periodo) . ".txt";

            return response()->streamDownload(
                fn() => print($contenido),
                $nombreArchivo,
                ['Content-Type' => 'text/plain; charset=utf-8']
            );

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error al generar archivo SIGEP: ' . $e->getMessage());
        }
    }

    private function construirArchivoSIGEP(Nomina $nomina)
    {
        $lineas = [];
        
        // Encabezado
        $lineas[] = "SIGEP_NOMINA|" . date('Ymd') . "|" . $nomina->periodo;
        $lineas[] = "TOTAL_EMPLEADOS|" . $nomina->empleados_procesados;
        $lineas[] = "MONTO_TOTAL|" . number_format($nomina->monto_total, 2, '.', '');
        $lineas[] = "===================================================";

        // Detalle por empleado
        foreach ($nomina->detalles as $detalle) {
            $empleado = $detalle->empleado;
            $lineas[] = sprintf(
                "%s|%s|%s|%.2f|%.2f|%.2f|%.2f",
                $empleado->cedula,
                $empleado->nombre,
                $empleado->cargo,
                $detalle->salario_base,
                $detalle->total_bonificaciones,
                $detalle->total_deducciones,
                $detalle->salario_liquido
            );
        }

        return implode("\n", $lineas);
    }

    // Descargar SIGEP
    public function descargarSIGEP(Nomina $nomina)
    {
        return $this->generarSIGEP($nomina);
    }

    // Reportes financieros
    public function reportes()
    {
        $totalAutorizado = Nomina::where('estado', 'aprobada')->sum('monto_total');
        $totalPendiente = Nomina::where('estado', 'procesada')->sum('monto_total');
        $nominasMes = Nomina::where('periodo', date('Y-m'))->first();
        
        return view('finanzas.reportes.index', compact(
            'totalAutorizado',
            'totalPendiente',
            'nominasMes'
        ));
    }

    // Historial de autorizaciones
    public function historialAutorizaciones()
    {
        $autorizaciones = Nomina::whereNotNull('usuario_autoriza')
                               ->latest('fecha_autorizacion')
                               ->paginate(15);
        
        return view('finanzas.reportes.autorizaciones', compact('autorizaciones'));
    }
}
