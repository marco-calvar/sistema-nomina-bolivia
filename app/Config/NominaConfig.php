<?php

namespace App\Config;

/**
 * Configuración centralizada del Sistema de Nóminas
 * Modifica estos valores según la normativa vigente
 */
class NominaConfig
{
    /**
     * Porcentajes de bonificación
     */
    const BONIFICACIONES = [
        'antiguedad' => [
            'porcentaje' => 5.00,
            'antiguedad_minima' => 5, // años
            'activa' => true,
        ],
        'titulacion' => [
            'porcentaje' => 10.00,
            'titulos_aplican' => ['Magister', 'Doctor'],
            'activa' => true,
        ],
        'zona_rural' => [
            'porcentaje' => 8.00,
            'zonas' => ['Rural'],
            'activa' => true,
        ],
    ];

    /**
     * Porcentajes de deducción
     */
    const DEDUCCIONES = [
        'ley' => [
            'porcentaje' => 10.00, // RC-IVA, AFP, etc.
            'descripcion' => 'Descuentos legales (RC-IVA, AFP, otros)',
            'activa' => true,
        ],
        'judicial' => [
            'valor_fijo' => 0.00,
            'descripcion' => 'Descuentos judiciales (si aplica)',
            'activa' => true,
        ],
    ];

    /**
     * Escalafones del Magisterio
     */
    const ESCALAFONES = [
        [
            'nombre' => 'Profesor Inicial',
            'nivel' => 1,
            'salario_base' => 2500.00,
        ],
        [
            'nombre' => 'Profesor Primaria',
            'nivel' => 2,
            'salario_base' => 2800.00,
        ],
        [
            'nombre' => 'Profesor Secundaria',
            'nivel' => 3,
            'salario_base' => 3200.00,
        ],
        [
            'nombre' => 'Director',
            'nivel' => 4,
            'salario_base' => 3800.00,
        ],
    ];

    /**
     * Configuración de procesamiento
     */
    const PROCESAMIENTO = [
        'max_empleados_por_lote' => 1000,
        'timeout_segundos' => 3600,
        'generar_pdf' => true,
        'exportar_excel' => true,
    ];

    /**
     * Moneda y formato
     */
    const FORMATO = [
        'moneda' => 'Bs.', // Bolivianos
        'decimal_separador' => ',',
        'miles_separador' => '.',
        'zona_horaria' => 'America/La_Paz',
    ];

    /**
     * Validaciones
     */
    const VALIDACIONES = [
        'cedula_minima' => 1000000,
        'cedula_maxima' => 9999999,
        'salario_minimo' => 2000.00,
        'salario_maximo' => 50000.00,
        'antiguedad_minima' => 0,
        'antiguedad_maxima' => 50,
    ];

    /**
     * Estados permitidos para empleados
     */
    const ESTADOS_EMPLEADO = [
        'activo' => 'Activo',
        'inactivo' => 'Inactivo',
        'licencia' => 'Licencia',
    ];

    /**
     * Estados del procesamiento de nómina
     */
    const ESTADOS_NOMINA = [
        'pendiente' => 'Pendiente',
        'validando' => 'Validando',
        'calculando' => 'Calculando',
        'completado' => 'Completado',
        'error' => 'Error',
    ];

    /**
     * Zonas del país
     */
    const ZONAS = [
        'Urbana' => 'Zona Urbana',
        'Rural' => 'Zona Rural',
        'Peri-urbana' => 'Zona Peri-urbana',
    ];

    /**
     * Obtener porcentaje de bonificación
     */
    public static function obtenerPorcentajeBonificacion($tipo)
    {
        return self::BONIFICACIONES[$tipo]['porcentaje'] ?? 0;
    }

    /**
     * Obtener porcentaje de deducción
     */
    public static function obtenerPorcentajeDeduccion($tipo)
    {
        return self::DEDUCCIONES[$tipo]['porcentaje'] ?? 0;
    }

    /**
     * Validar cédula
     */
    public static function validarCedula($cedula)
    {
        $num = (int) $cedula;
        return $num >= self::VALIDACIONES['cedula_minima'] && 
               $num <= self::VALIDACIONES['cedula_maxima'];
    }

    /**
     * Validar salario
     */
    public static function validarSalario($salario)
    {
        return $salario >= self::VALIDACIONES['salario_minimo'] && 
               $salario <= self::VALIDACIONES['salario_maximo'];
    }

    /**
     * Validar antigüedad
     */
    public static function validarAntiguedad($anos)
    {
        return $anos >= self::VALIDACIONES['antiguedad_minima'] && 
               $anos <= self::VALIDACIONES['antiguedad_maxima'];
    }

    /**
     * Formatear moneda
     */
    public static function formatearMoneda($cantidad)
    {
        return self::FORMATO['moneda'] . ' ' . 
               number_format($cantidad, 2, 
                   self::FORMATO['decimal_separador'], 
                   self::FORMATO['miles_separador']);
    }
}
