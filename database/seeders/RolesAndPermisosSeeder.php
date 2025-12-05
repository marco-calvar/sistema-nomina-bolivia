<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permiso;

class RolesAndPermisosSeeder extends Seeder
{
    public function run()
    {
        // Crear Permisos
        $permisos = [
            // Gestión de Personal
            ['nombre' => 'ver_empleados', 'descripcion' => 'Ver lista de empleados'],
            ['nombre' => 'crear_empleados', 'descripcion' => 'Crear nuevos empleados'],
            ['nombre' => 'editar_empleados', 'descripcion' => 'Editar datos de empleados'],
            ['nombre' => 'eliminar_empleados', 'descripcion' => 'Eliminar empleados'],
            
            // Gestión de Nómina
            ['nombre' => 'procesar_nomina', 'descripcion' => 'Procesar nómina masiva'],
            ['nombre' => 'ver_nomina', 'descripcion' => 'Ver nóminas procesadas'],
            ['nombre' => 'autorizar_nomina', 'descripcion' => 'Autorizar nómina para pago'],
            ['nombre' => 'rechazar_nomina', 'descripcion' => 'Rechazar nómina'],
            
            // Parámetros
            ['nombre' => 'configurar_parametros', 'descripcion' => 'Configurar escalafones, bonos, descuentos'],
            ['nombre' => 'ver_parametros', 'descripcion' => 'Ver configuración de parámetros'],
            
            // Reportes y Auditoría
            ['nombre' => 'ver_reportes', 'descripcion' => 'Ver reportes del sistema'],
            ['nombre' => 'generar_reportes', 'descripcion' => 'Generar reportes'],
            ['nombre' => 'ver_auditoria', 'descripcion' => 'Ver log de auditoría'],
            
            // Archivo SIGEP
            ['nombre' => 'generar_sigep', 'descripcion' => 'Generar archivo para SIGEP'],
            ['nombre' => 'descargar_sigep', 'descripcion' => 'Descargar archivo SIGEP'],
            
            // Gestión de Usuarios
            ['nombre' => 'gestionar_usuarios', 'descripcion' => 'Crear, editar y eliminar usuarios'],
        ];

        foreach ($permisos as $permiso) {
            Permiso::firstOrCreate(['nombre' => $permiso['nombre']], $permiso);
        }

        // Crear Roles según el informe
        $admin = Role::firstOrCreate(
            ['nombre' => 'Administrador'],
            ['descripcion' => 'Administrador del sistema con acceso total']
        );

        $rrhh = Role::firstOrCreate(
            ['nombre' => 'RRHH'],
            ['descripcion' => 'Gestiona personal y parámetros salariales']
        );

        $finanzas = Role::firstOrCreate(
            ['nombre' => 'Finanzas'],
            ['descripcion' => 'Autoriza pagos y genera archivo SIGEP']
        );

        $auditor = Role::firstOrCreate(
            ['nombre' => 'Auditor'],
            ['descripcion' => 'Supervisa y audita operaciones']
        );

        $empleado = Role::firstOrCreate(
            ['nombre' => 'Empleado'],
            ['descripcion' => 'Personal docente que consulta sus pagos']
        );

        // Asignar permisos a Administrador (acceso total)
        $admin->permisos()->sync(Permiso::pluck('id')->toArray());

        // Asignar permisos a RRHH
        $rrhh->permisos()->sync(Permiso::whereIn('nombre', [
            'ver_empleados', 'crear_empleados', 'editar_empleados', 'eliminar_empleados',
            'procesar_nomina', 'ver_nomina', 'configurar_parametros', 'ver_parametros',
            'ver_reportes', 'generar_reportes'
        ])->pluck('id')->toArray());

        // Asignar permisos a Finanzas
        $finanzas->permisos()->sync(Permiso::whereIn('nombre', [
            'ver_empleados', 'ver_nomina', 'autorizar_nomina', 'rechazar_nomina',
            'ver_parametros', 'ver_reportes', 'generar_reportes', 'generar_sigep', 'descargar_sigep',
            'ver_auditoria'
        ])->pluck('id')->toArray());

        // Asignar permisos a Auditor
        $auditor->permisos()->sync(Permiso::whereIn('nombre', [
            'ver_empleados', 'ver_nomina', 'ver_parametros', 'ver_reportes',
            'generar_reportes', 'ver_auditoria'
        ])->pluck('id')->toArray());

        // Asignar permisos a Empleado
        $empleado->permisos()->sync(Permiso::whereIn('nombre', [
            // Solo ver sus propios datos
        ])->pluck('id')->toArray());

        echo "✓ Roles y Permisos creados exitosamente\n";
    }
}
