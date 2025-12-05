<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;

class CrearUsuariosPorRolSeeder extends Seeder
{
    public function run()
    {
        $roles = [
            'Administrador' => 'admin@magisterio.bo',
            'RRHH' => 'rrhh@magisterio.bo',
            'Finanzas' => 'finanzas@magisterio.bo',
            'Auditor' => 'auditor@magisterio.bo',
        ];

        foreach ($roles as $rol => $email) {
            $roleObj = Role::where('nombre', $rol)->first();
            
            User::firstOrCreate(
                ['email' => $email],
                [
                    'name' => ucfirst($rol) . ' Sistema',
                    'password' => bcrypt('password123'),
                    'email_verified_at' => now(),
                    'role_id' => $roleObj->id,
                ]
            );
            
            echo "✓ Usuario $rol creado: $email\n";
        }
    }
}
