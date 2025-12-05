<?php

namespace App\Services;

use App\Models\Empleado;
use App\Models\ConceptoSalarial;

class CalculadorSalarioService
{
    /**
     * Calcular el salario líquido de un empleado
     * 
     * @param Empleado $empleado
     * @return array Desglose completo del cálculo
     */
    public function calcular(Empleado $empleado): array
    {
        // Salario base según escalafón
        $salarioBase = (float) $empleado->escalafon->salario_base;

        // Calcular bonificaciones
        $bonificaciones = $this->calcularBonificaciones($empleado, $salarioBase);
        $totalBonificaciones = array_sum(array_column($bonificaciones, 'monto'));

        // Calcular total ganado
        $totalGanado = $salarioBase + $totalBonificaciones;

        // Calcular deducciones
        $deducciones = $this->calcularDeducciones($empleado, $totalGanado);
        $totalDeducciones = array_sum(array_column($deducciones, 'monto'));

        // Salario líquido
        $salarioLiquido = $totalGanado - $totalDeducciones;

        return [
            'empleado_id' => $empleado->id,
            'salario_base' => round($salarioBase, 2),
            'bonificaciones' => $bonificaciones,
            'total_bonificaciones' => round($totalBonificaciones, 2),
            'deducciones' => $deducciones,
            'total_deducciones' => round($totalDeducciones, 2),
            'salario_liquido' => round(max(0, $salarioLiquido), 2),
            'desglose' => [
                'base' => round($salarioBase, 2),
                'bonificaciones' => $bonificaciones,
                'deducciones' => $deducciones,
            ]
        ];
    }

    /**
     * Calcular todas las bonificaciones aplicables
     */
    private function calcularBonificaciones(Empleado $empleado, float $salarioBase): array
    {
        $bonificaciones = [];
        $conceptos = ConceptoSalarial::where('tipo', 'bonificacion')
            ->where('activo', true)
            ->get();

        foreach ($conceptos as $concepto) {
            $monto = $this->aplicarBonificacion($concepto, $empleado, $salarioBase);
            
            if ($monto > 0) {
                $bonificaciones[] = [
                    'concepto' => $concepto->nombre,
                    'concepto_id' => $concepto->id,
                    'monto' => round($monto, 2),
                    'tipo' => $concepto->tipo,
                ];
            }
        }

        return $bonificaciones;
    }

    /**
     * Aplicar una bonificación según sus condiciones
     */
    private function aplicarBonificacion(ConceptoSalarial $concepto, Empleado $empleado, float $salarioBase): float
    {
        $condiciones = $concepto->condiciones ?? [];
        
        // Bonificación por Antigüedad
        if ($concepto->nombre === 'Bonificación Antigüedad') {
            $antiguedadMinima = $condiciones['antiguedad_minima'] ?? 5;
            if ($empleado->antiguedad_en_anos >= $antiguedadMinima) {
                return $salarioBase * ($concepto->porcentaje / 100);
            }
        }

        // Bonificación por Titulación
        if ($concepto->nombre === 'Bonificación Titulación') {
            if (isset($condiciones['titulacion']) && $condiciones['titulacion'] === 'Magister') {
                return $salarioBase * ($concepto->porcentaje / 100);
            }
        }

        // Bonificación por Zona Rural
        if ($concepto->nombre === 'Bonificación Zona Rural') {
            if ($empleado->zona === 'Rural') {
                return $salarioBase * ($concepto->porcentaje / 100);
            }
        }

        return 0;
    }

    /**
     * Calcular todas las deducciones aplicables
     */
    private function calcularDeducciones(Empleado $empleado, float $totalGanado): array
    {
        $deducciones = [];
        $conceptos = ConceptoSalarial::where('tipo', 'deduccion')
            ->where('activo', true)
            ->get();

        foreach ($conceptos as $concepto) {
            $monto = $this->aplicarDeduccion($concepto, $empleado, $totalGanado);
            
            if ($monto > 0) {
                $deducciones[] = [
                    'concepto' => $concepto->nombre,
                    'concepto_id' => $concepto->id,
                    'monto' => round($monto, 2),
                    'tipo' => $concepto->tipo,
                ];
            }
        }

        return $deducciones;
    }

    /**
     * Aplicar una deducción según sus condiciones
     */
    private function aplicarDeduccion(ConceptoSalarial $concepto, Empleado $empleado, float $totalGanado): float
    {
        $condiciones = $concepto->condiciones ?? [];

        // Deducción por Ley (RC-IVA, AFP, etc.)
        if ($concepto->nombre === 'Deducción Ley') {
            // Aplicar porcentaje del salario ganado
            return $totalGanado * ($concepto->porcentaje / 100);
        }

        // Deducción Judicial
        if ($concepto->nombre === 'Deducción Judicial') {
            // Solo si existe condición judicial
            if (isset($condiciones['aplica_judicial']) && $condiciones['aplica_judicial']) {
                return $concepto->valor ?? 0;
            }
        }

        return 0;
    }
}
