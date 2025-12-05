<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Empleado;

class DebugEmpleadosSeeder extends Seeder
{
    public function run()
    {
        $empleados = Empleado::all();
        
        echo "\n\n=== EMPLEADOS Y USUARIOS ===\n";
        foreach ($empleados as $emp) {
            echo "Empleado: {$emp->nombre} | User ID: {$emp->user_id} | ";
            if ($emp->user_id) {
                $user = $emp->user;
                echo "Email: {$user->email}\n";
            } else {
                echo "SIN USUARIO\n";
            }
        }
        echo "===========================\n\n";
    }
}
