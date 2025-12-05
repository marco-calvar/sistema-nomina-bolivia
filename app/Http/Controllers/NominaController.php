<?php

namespace App\Http\Controllers;

use App\Models\Nomina;
use App\Models\Empleado;
use App\Models\DetalleNomina;
use App\Models\Comprobante;
use App\Services\CalculadorSalarioService;
use Illuminate\Http\Request;
use DB;

class NominaController extends Controller
{
    protected $calculador;

    public function __construct(CalculadorSalarioService $calculador)
    {
        $this->calculador = $calculador;
        $this->middleware('auth');
    }

    /**
     * Mostrar formulario para procesar nómina
     */
    public function create()
    {
        return view('nomina.crear');
    }

    /**
     * Procesar nómina mensual
     */
    public function store(Request $request)
    {
        $request->validate([
            'periodo' => 'required|regex:/^\d{4}-\d{2}$/',
        ]);

        $periodo = $request->periodo;

        // Verificar si ya existe nómina para este período
        $nominaExistente = Nomina::where('periodo', $periodo)->first();
        if ($nominaExistente) {
            return back()->with('error', "Ya existe nómina procesada para el período $periodo");
        }

        // Crear nómina en estado pendiente
        $nomina = Nomina::create([
            'periodo' => $periodo,
            'usuario_procesa' => auth()->id(),
            'estado' => 'pendiente',
        ]);

        // Obtener empleados activos
        $empleados = Empleado::where('estado', 'activo')
            ->with('escalafon')
            ->get();

        if ($empleados->isEmpty()) {
            $nomina->update(['estado' => 'error', 'errores' => ['No hay empleados activos']]);
            return back()->with('error', 'No hay empleados activos para procesar');
        }

        try {
            // Cambiar estado a calculando
            $nomina->update(['estado' => 'calculando']);

            $totalMonto = 0;
            $detalles = [];

            // Calcular salario de cada empleado
            foreach ($empleados as $empleado) {
                $calculo = $this->calculador->calcular($empleado);

                $detalleNomina = DetalleNomina::create([
                    'nomina_id' => $nomina->id,
                    'empleado_id' => $empleado->id,
                    'salario_base' => $calculo['salario_base'],
                    'total_bonificaciones' => $calculo['total_bonificaciones'],
                    'total_deducciones' => $calculo['total_deducciones'],
                    'salario_liquido' => $calculo['salario_liquido'],
                    'desglose' => $calculo['desglose'],
                ]);

                $totalMonto += $calculo['salario_liquido'];

                // Generar comprobante
                $numeroComprobante = $this->generarNumeroComprobante($nomina->id, $empleado->id);
                Comprobante::create([
                    'detalle_nomina_id' => $detalleNomina->id,
                    'numero_comprobante' => $numeroComprobante,
                    'contenido_html' => $this->generarHTML($empleado, $calculo, $nomina),
                ]);
            }

            // Actualizar nómina con resultados
            $nomina->update([
                'estado' => 'completado',
                'fecha_procesamiento' => now(),
                'monto_total' => $totalMonto,
                'empleados_procesados' => $empleados->count(),
            ]);

            return redirect()->route('nomina.show', $nomina)
                ->with('success', "Nómina del período $periodo procesada exitosamente");

        } catch (\Exception $e) {
            $nomina->update([
                'estado' => 'error',
                'errores' => [$e->getMessage()]
            ]);
            return back()->with('error', 'Error al procesar la nómina: ' . $e->getMessage());
        }
    }

    /**
     * Ver detalle de la nómina procesada
     */
    public function show(Nomina $nomina)
    {
        $detalles = $nomina->detalles()->with('empleado')->paginate(20);
        return view('nomina.ver', compact('nomina', 'detalles'));
    }

    /**
     * Listar nóminas procesadas
     */
    public function index()
    {
        $nominas = Nomina::orderBy('periodo', 'desc')->paginate(15);
        return view('nomina.index', compact('nominas'));
    }

    /**
     * Generar número de comprobante único
     */
    private function generarNumeroComprobante($nominaId, $empleadoId)
    {
        return 'CP-' . date('Ymd') . '-' . str_pad($nominaId, 4, '0', STR_PAD_LEFT) . 
               '-' . str_pad($empleadoId, 5, '0', STR_PAD_LEFT);
    }

    /**
     * Generar HTML del comprobante
     */
    private function generarHTML(Empleado $empleado, array $calculo, Nomina $nomina): string
    {
        return view('comprobantes.template', [
            'empleado' => $empleado,
            'calculo' => $calculo,
            'periodo' => $nomina->periodo,
        ])->render();
    }

    /**
     * Descargar comprobante en PDF
     */
    public function descargarComprobante(Comprobante $comprobante)
    {
        // Marcar como descargado
        $comprobante->marcarDescargado();

        // Usar librería PDF (ej: DomPDF)
        $pdf = \PDF::loadHTML($comprobante->contenido_html);
        
        return $pdf->download('comprobante-' . $comprobante->numero_comprobante . '.pdf');
    }
}
