<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;

class AsignarRolesSeeder extends Seeder
{
    public function run()
    {
        $roleAdministrador = Role::where('nombre', 'Administrador')->first();
        $roleEmpleado = Role::where('nombre', 'Empleado')->first();

        // Asignar rol Administrador a admin@magisterio.bo
        User::where('email', 'admin@magisterio.bo')->update(['role_id' => $roleAdministrador->id]);

        // Asignar rol Empleado a los empleados
        User::where('email', 'like', '%magisterio.bo%')
            ->where('email', '!=', 'admin@magisterio.bo')
            ->update(['role_id' => $roleEmpleado->id]);

        echo "✓ Roles asignados a usuarios\n";
    }
}
