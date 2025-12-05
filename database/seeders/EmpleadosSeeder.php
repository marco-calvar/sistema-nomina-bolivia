<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Empleado;
use App\Models\Escalafon;

class EmpleadosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Obtener escalafones
        $prof_inicial = Escalafon::where('nivel', 1)->first() ?? Escalafon::create([
            'nombre' => 'Profesor Inicial',
            'nivel' => 1,
            'salario_base' => 2500.00,
            'descripcion' => 'Personal docente de educación inicial',
        ]);

        $prof_primaria = Escalafon::where('nivel', 2)->first() ?? Escalafon::create([
            'nombre' => 'Profesor Primaria',
            'nivel' => 2,
            'salario_base' => 2800.00,
            'descripcion' => 'Personal docente de educación primaria',
        ]);

        $prof_secundaria = Escalafon::where('nivel', 3)->first() ?? Escalafon::create([
            'nombre' => 'Profesor Secundaria',
            'nivel' => 3,
            'salario_base' => 3200.00,
            'descripcion' => 'Personal docente de educación secundaria',
        ]);

        $director = Escalafon::where('nivel', 4)->first() ?? Escalafon::create([
            'nombre' => 'Director',
            'nivel' => 4,
            'salario_base' => 3800.00,
            'descripcion' => 'Director de establecimiento educativo',
        ]);

        // Crear empleados de prueba
        Empleado::firstOrCreate(
            ['cedula' => '1234567'],
            [
                'nombre' => 'Juan Carlos García López',
                'cargo' => 'Profesor de Educación Inicial',
                'escalafon_id' => $prof_inicial->id,
                'salario_base' => 2500.00,
                'fecha_ingreso' => date('Y-m-d', strtotime('-8 years')),
                'departamento' => 'La Paz',
                'zona' => 'Urbano',
                'estado' => 'activo',
            ]
        );

        Empleado::firstOrCreate(
            ['cedula' => '2345678'],
            [
                'nombre' => 'María Elena Rodríguez Pérez',
                'cargo' => 'Profesor de Educación Primaria',
                'escalafon_id' => $prof_primaria->id,
                'salario_base' => 2800.00,
                'fecha_ingreso' => date('Y-m-d', strtotime('-5 years')),
                'departamento' => 'Cochabamba',
                'zona' => 'Rural',
                'estado' => 'activo',
            ]
        );

        Empleado::firstOrCreate(
            ['cedula' => '3456789'],
            [
                'nombre' => 'Roberto Flores Mendoza',
                'cargo' => 'Profesor de Educación Secundaria',
                'escalafon_id' => $prof_secundaria->id,
                'salario_base' => 3200.00,
                'fecha_ingreso' => date('Y-m-d', strtotime('-3 years')),
                'departamento' => 'Santa Cruz',
                'zona' => 'Urbano',
                'estado' => 'activo',
            ]
        );

        Empleado::firstOrCreate(
            ['cedula' => '4567890'],
            [
                'nombre' => 'Patricia Sánchez Vargas',
                'cargo' => 'Directora de Institución Educativa',
                'escalafon_id' => $director->id,
                'salario_base' => 3800.00,
                'fecha_ingreso' => date('Y-m-d', strtotime('-12 years')),
                'departamento' => 'Oruro',
                'zona' => 'Rural',
                'estado' => 'activo',
            ]
        );

        Empleado::firstOrCreate(
            ['cedula' => '5678901'],
            [
                'nombre' => 'Luis Alberto Morales Gutierrez',
                'cargo' => 'Profesor de Educación Inicial',
                'escalafon_id' => $prof_inicial->id,
                'salario_base' => 2500.00,
                'fecha_ingreso' => date('Y-m-d', strtotime('-2 years')),
                'departamento' => 'Potosí',
                'zona' => 'Rural',
                'estado' => 'activo',
            ]
        );
    }
}
