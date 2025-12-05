<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Empleado;
use App\Models\User;

class UserEmpleadosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $empleados = Empleado::all();
        
        foreach ($empleados as $emp) {
            if (!$emp->user_id) {
                $user = User::create([
                    'name' => $emp->nombre,
                    'email' => strtolower(str_replace(' ', '.', $emp->nombre)) . '@magisterio.bo',
                    'password' => bcrypt('password123'),
                    'email_verified_at' => now(),
                ]);
                $emp->update(['user_id' => $user->id]);
            }
        }
    }
}
