<?php

namespace App\Console\Commands;

use App\Models\Nomina;
use App\Models\Empleado;
use App\Models\DetalleNomina;
use App\Models\Comprobante;
use App\Services\CalculadorSalarioService;
use Illuminate\Console\Command;

class ProcesarNominaCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'nomina:procesar 
                            {periodo : Período a procesar (YYYY-MM)} 
                            {--usuario_id=1 : ID del usuario que procesa}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Procesa la nómina mensual del magisterio';

    protected $calculador;

    public function __construct(CalculadorSalarioService $calculador)
    {
        parent::__construct();
        $this->calculador = $calculador;
    }

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $periodo = $this->argument('periodo');
        $usuarioId = $this->option('usuario_id');

        // Validar formato de período
        if (!preg_match('/^\d{4}-\d{2}$/', $periodo)) {
            $this->error('El período debe estar en formato YYYY-MM');
            return Command::FAILURE;
        }

        // Verificar si ya existe
        if (Nomina::where('periodo', $periodo)->exists()) {
            $this->error("Ya existe nómina procesada para $periodo");
            return Command::FAILURE;
        }

        try {
            $this->info("Iniciando procesamiento de nómina para $periodo...");

            // Crear nómina
            $nomina = Nomina::create([
                'periodo' => $periodo,
                'usuario_procesa' => $usuarioId,
                'estado' => 'validando',
            ]);

            // Obtener empleados activos
            $empleados = Empleado::where('estado', 'activo')
                ->with('escalafon')
                ->get();

            if ($empleados->isEmpty()) {
                $this->error('No hay empleados activos para procesar');
                $nomina->delete();
                return Command::FAILURE;
            }

            $this->info("Se encontraron {$empleados->count()} empleados activos");
            $bar = $this->output->createProgressBar($empleados->count());
            $bar->start();

            $totalMonto = 0;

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

                // Generar comprobante básico
                $numeroComprobante = 'CP-' . date('Ymd') . '-' . str_pad($nomina->id, 4, '0', STR_PAD_LEFT) 
                    . '-' . str_pad($empleado->id, 5, '0', STR_PAD_LEFT);
                
                Comprobante::create([
                    'detalle_nomina_id' => $detalleNomina->id,
                    'numero_comprobante' => $numeroComprobante,
                    'contenido_html' => $this->generarHTML($empleado, $calculo),
                ]);

                $bar->advance();
            }

            $bar->finish();
            $this->newLine();

            // Actualizar nómina
            $nomina->update([
                'estado' => 'completado',
                'fecha_procesamiento' => now(),
                'monto_total' => $totalMonto,
                'empleados_procesados' => $empleados->count(),
            ]);

            $this->info("✅ Nómina procesada exitosamente");
            $this->table(['Concepto', 'Valor'], [
                ['Período', $periodo],
                ['Empleados Procesados', $empleados->count()],
                ['Monto Total', 'Bs. ' . number_format($totalMonto, 2)],
                ['Fecha de Procesamiento', $nomina->fecha_procesamiento],
            ]);

            return Command::SUCCESS;

        } catch (\Exception $e) {
            $this->error("Error: {$e->getMessage()}");
            if (isset($nomina)) {
                $nomina->update(['estado' => 'error', 'errores' => [$e->getMessage()]]);
            }
            return Command::FAILURE;
        }
    }

    /**
     * Generar HTML básico del comprobante
     */
    private function generarHTML(Empleado $empleado, array $calculo): string
    {
        $html = '<html><body>';
        $html .= '<h2>COMPROBANTE DE PAGO</h2>';
        $html .= '<p><strong>Empleado:</strong> ' . $empleado->nombre . '</p>';
        $html .= '<p><strong>Cédula:</strong> ' . $empleado->cedula . '</p>';
        $html .= '<p><strong>Cargo:</strong> ' . $empleado->cargo . '</p>';
        $html .= '<hr>';
        $html .= '<h3>DESGLOSE SALARIAL</h3>';
        $html .= '<p>Salario Base: Bs. ' . number_format($calculo['salario_base'], 2) . '</p>';
        $html .= '<p>Bonificaciones: Bs. ' . number_format($calculo['total_bonificaciones'], 2) . '</p>';
        $html .= '<p>Deducciones: Bs. ' . number_format($calculo['total_deducciones'], 2) . '</p>';
        $html .= '<h3>Salario Líquido: Bs. ' . number_format($calculo['salario_liquido'], 2) . '</h3>';
        $html .= '</body></html>';
        
        return $html;
    }
}
