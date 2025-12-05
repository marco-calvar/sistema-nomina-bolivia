<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Escalafon;
use App\Models\ConceptoSalarial;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Crear escalafones según normativa boliviana del magisterio
        Escalafon::create([
            'nombre' => 'Profesor Inicial',
            'nivel' => 1,
            'salario_base' => 2500.00,
            'descripcion' => 'Personal docente de educación inicial',
        ]);

        Escalafon::create([
            'nombre' => 'Profesor Primaria',
            'nivel' => 2,
            'salario_base' => 2800.00,
            'descripcion' => 'Personal docente de educación primaria',
        ]);

        Escalafon::create([
            'nombre' => 'Profesor Secundaria',
            'nivel' => 3,
            'salario_base' => 3200.00,
            'descripcion' => 'Personal docente de educación secundaria',
        ]);

        Escalafon::create([
            'nombre' => 'Director',
            'nivel' => 4,
            'salario_base' => 3800.00,
            'descripcion' => 'Director de establecimiento educativo',
        ]);

        // Crear conceptos de bonificación
        ConceptoSalarial::create([
            'nombre' => 'Bonificación Antigüedad',
            'tipo' => 'bonificacion',
            'porcentaje' => 5.00,
            'condiciones' => ['antiguedad_minima' => 5],
            'activo' => true,
        ]);

        ConceptoSalarial::create([
            'nombre' => 'Bonificación Titulación',
            'tipo' => 'bonificacion',
            'porcentaje' => 10.00,
            'condiciones' => ['titulacion' => 'Magister'],
            'activo' => true,
        ]);

        ConceptoSalarial::create([
            'nombre' => 'Bonificación Zona Rural',
            'tipo' => 'bonificacion',
            'porcentaje' => 8.00,
            'condiciones' => ['zona' => 'Rural'],
            'activo' => true,
        ]);

        // Crear conceptos de deducción
        ConceptoSalarial::create([
            'nombre' => 'Deducción Ley',
            'tipo' => 'deduccion',
            'porcentaje' => 10.00,
            'condiciones' => ['descripcion' => 'RC-IVA, AFP y otros descuentos legales'],
            'activo' => true,
        ]);

        ConceptoSalarial::create([
            'nombre' => 'Deducción Judicial',
            'tipo' => 'deduccion',
            'valor' => 0.00,
            'condiciones' => ['aplica_judicial' => false],
            'activo' => true,
        ]);
    }
}
