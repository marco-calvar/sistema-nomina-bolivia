<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use App\Models\Nomina;
use App\Models\Escalafon;
use App\Models\ConceptoSalarial;
use App\Services\CalculadorSalarioService;
use Illuminate\Http\Request;

class RRHHController extends Controller
{
    protected $calculador;

    public function __construct(CalculadorSalarioService $calculador)
    {
        $this->calculador = $calculador;
    }

    // Dashboard específico RRHH
    public function dashboard()
    {
        $empleadosActivos = Empleado::where('estado', 'activo')->count();
        $empleadosInactivos = Empleado::where('estado', 'inactivo')->count();
        $nominasRecientes = Nomina::latest('periodo')->take(5)->get();
        $ultimaNomina = Nomina::latest('periodo')->first();
        
        return view('rrhh.dashboard', compact(
            'empleadosActivos',
            'empleadosInactivos',
            'nominasRecientes',
            'ultimaNomina'
        ));
    }

    // Gestión de Empleados
    public function listarEmpleados(Request $request)
    {
        $query = Empleado::query();

        if ($request->filled('buscar')) {
            $buscar = $request->buscar;
            $query->where('nombre', 'like', "%$buscar%")
                  ->orWhere('cedula', 'like', "%$buscar%");
        }

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        $empleados = $query->paginate(15);
        
        return view('rrhh.empleados.index', compact('empleados'));
    }

    public function crearEmpleado()
    {
        $escalafones = Escalafon::all();
        return view('rrhh.empleados.crear', compact('escalafones'));
    }

    public function guardarEmpleado(Request $request)
    {
        $validated = $request->validate([
            'cedula' => 'required|unique:empleados,cedula',
            'nombre' => 'required|string|max:255',
            'cargo' => 'required|string|max:255',
            'escalafon_id' => 'required|exists:escalafones,id',
            'salario_base' => 'required|numeric|min:0',
            'fecha_ingreso' => 'required|date',
            'departamento' => 'required|string|max:255',
            'zona' => 'required|in:Urbano,Rural',
        ]);

        Empleado::create($validated + ['estado' => 'activo']);

        return redirect()->route('rrhh.empleados.listar')
                       ->with('success', 'Empleado registrado correctamente');
    }

    public function editarEmpleado(Empleado $empleado)
    {
        $escalafones = Escalafon::all();
        return view('rrhh.empleados.editar', compact('empleado', 'escalafones'));
    }

    public function actualizarEmpleado(Request $request, Empleado $empleado)
    {
        $validated = $request->validate([
            'cedula' => "required|unique:empleados,cedula,{$empleado->id}",
            'nombre' => 'required|string|max:255',
            'cargo' => 'required|string|max:255',
            'escalafon_id' => 'required|exists:escalafones,id',
            'salario_base' => 'required|numeric|min:0',
            'fecha_ingreso' => 'required|date',
            'departamento' => 'required|string|max:255',
            'zona' => 'required|in:Urbano,Rural',
        ]);

        $empleado->update($validated);

        return redirect()->route('rrhh.empleados.listar')
                       ->with('success', 'Empleado actualizado correctamente');
    }

    public function cambiarEstadoEmpleado(Request $request, Empleado $empleado)
    {
        $nuevoEstado = $empleado->estado === 'activo' ? 'inactivo' : 'activo';
        $empleado->update(['estado' => $nuevoEstado]);

        return redirect()->back()->with('success', "Empleado marcado como $nuevoEstado");
    }

    // Procesar Nómina
    public function procesarNomina()
    {
        return view('rrhh.nomina.procesar');
    }

    public function ejecutarNomina(Request $request)
    {
        $request->validate(['periodo' => 'required|date_format:Y-m']);

        try {
            $periodo = $request->periodo;
            $empleados = Empleado::where('estado', 'activo')->get();

            $nomina = Nomina::create([
                'periodo' => $periodo,
                'estado' => 'procesada',
                'usuario_procesa' => auth()->id(),
                'monto_total' => 0,
                'empleados_procesados' => 0,
            ]);

            $totalMonto = 0;
            foreach ($empleados as $empleado) {
                $calculo = $this->calculador->calcular($empleado);
                
                $detalle = $nomina->detalles()->create([
                    'empleado_id' => $empleado->id,
                    'salario_base' => $calculo['salario_base'],
                    'total_bonificaciones' => $calculo['total_bonificaciones'],
                    'total_deducciones' => $calculo['total_deducciones'],
                    'salario_liquido' => $calculo['salario_liquido'],
                    'desglose' => json_encode($calculo),
                ]);

                $totalMonto += $calculo['salario_liquido'];
            }

            $nomina->update([
                'monto_total' => $totalMonto,
                'empleados_procesados' => $empleados->count(),
            ]);

            return redirect()->route('rrhh.nomina.listar')
                           ->with('success', "Nómina de $periodo procesada exitosamente");

        } catch (\Exception $e) {
            return redirect()->back()
                           ->with('error', 'Error al procesar nómina: ' . $e->getMessage());
        }
    }

    public function listarNominas()
    {
        $nominas = Nomina::latest('periodo')->paginate(15);
        return view('rrhh.nomina.index', compact('nominas'));
    }

    public function verDetalleNomina(Nomina $nomina)
    {
        $detalles = $nomina->detalles()->paginate(15);
        return view('rrhh.nomina.detalles', compact('nomina', 'detalles'));
    }

    // Configurar Parámetros
    public function parametros()
    {
        $escalafones = Escalafon::all();
        $conceptos = ConceptoSalarial::all();
        
        return view('rrhh.parametros', compact('escalafones', 'conceptos'));
    }

    public function editarConcepto(ConceptoSalarial $concepto)
    {
        return view('rrhh.parametros.editar-concepto', compact('concepto'));
    }

    public function guardarConcepto(Request $request, ConceptoSalarial $concepto)
    {
        $validated = $request->validate([
            'porcentaje' => 'required|numeric|min:0|max:100',
            'activo' => 'boolean',
        ]);

        $concepto->update($validated);

        return redirect()->route('rrhh.parametros')
                       ->with('success', 'Concepto salarial actualizado');
    }

    // Reportes RRHH
    public function reportes()
    {
        $totalEmpleados = Empleado::count();
        $empleadosActivos = Empleado::where('estado', 'activo')->count();
        $totalNominas = Nomina::count();
        $montoPagado = Nomina::sum('monto_total');
        
        return view('rrhh.reportes', compact(
            'totalEmpleados',
            'empleadosActivos',
            'totalNominas',
            'montoPagado'
        ));
    }
}
