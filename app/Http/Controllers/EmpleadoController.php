<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use App\Models\Escalafon;
use Illuminate\Http\Request;

class EmpleadoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Listar empleados
     */
    public function index(Request $request)
    {
        $query = Empleado::with('escalafon');

        // Filtrar por estado
        if ($request->estado) {
            $query->where('estado', $request->estado);
        }

        // Buscar por cédula o nombre
        if ($request->buscar) {
            $query->where(function ($q) use ($request) {
                $q->where('cedula', 'like', '%' . $request->buscar . '%')
                  ->orWhere('nombre', 'like', '%' . $request->buscar . '%');
            });
        }

        $empleados = $query->paginate(20);
        return view('empleados.index', compact('empleados'));
    }

    /**
     * Crear nuevo empleado
     */
    public function create()
    {
        $escalafones = Escalafon::all();
        return view('empleados.crear', compact('escalafones'));
    }

    /**
     * Guardar empleado
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'cedula' => 'required|unique:empleados,cedula',
            'nombre' => 'required|string',
            'cargo' => 'required|string',
            'escalafon_id' => 'required|exists:escalafones,id',
            'salario_base' => 'required|numeric|min:0',
            'fecha_ingreso' => 'required|date',
            'departamento' => 'required|string',
            'zona' => 'required|in:Urbana,Rural',
        ]);

        Empleado::create($validated);

        return redirect()->route('empleados.index')
            ->with('success', 'Empleado creado exitosamente');
    }

    /**
     * Editar empleado
     */
    public function edit(Empleado $empleado)
    {
        $escalafones = Escalafon::all();
        return view('empleados.editar', compact('empleado', 'escalafones'));
    }

    /**
     * Actualizar empleado
     */
    public function update(Request $request, Empleado $empleado)
    {
        $validated = $request->validate([
            'cedula' => 'required|unique:empleados,cedula,' . $empleado->id,
            'nombre' => 'required|string',
            'cargo' => 'required|string',
            'escalafon_id' => 'required|exists:escalafones,id',
            'salario_base' => 'required|numeric|min:0',
            'fecha_ingreso' => 'required|date',
            'departamento' => 'required|string',
            'zona' => 'required|in:Urbana,Rural',
            'estado' => 'required|in:activo,inactivo,licencia',
        ]);

        $empleado->update($validated);

        return redirect()->route('empleados.index')
            ->with('success', 'Empleado actualizado exitosamente');
    }

    /**
     * Cambiar estado del empleado
     */
    public function cambiarEstado(Request $request, Empleado $empleado)
    {
        $request->validate([
            'estado' => 'required|in:activo,inactivo,licencia'
        ]);

        $empleado->update(['estado' => $request->estado]);

        return back()->with('success', 'Estado actualizado');
    }

    /**
     * Ver historial de pagos del empleado
     */
    public function historial(Empleado $empleado)
    {
        $detalles = $empleado->detallesNomina()
            ->with('nomina')
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('empleados.historial', compact('empleado', 'detalles'));
    }
}
