<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Empleado;
use App\Models\User;

class RegenerarUsuariosSeeder extends Seeder
{
    public function run()
    {
        // Limpiar user_id de empleados
        Empleado::whereNotNull('user_id')->update(['user_id' => null]);
        
        // Eliminar usuarios de empleados (mantener admin)
        User::where('email', '!=', 'admin@magisterio.bo')->delete();
        
        // Crear usuarios sin tildes
        $empleados = Empleado::all();
        
        foreach ($empleados as $emp) {
            // Remover tildes y convertir a minúsculas
            $nombre_limpio = $this->removeTildes($emp->nombre);
            $email = strtolower(str_replace(' ', '.', $nombre_limpio)) . '@magisterio.bo';
            
            $user = User::create([
                'name' => $emp->nombre,
                'email' => $email,
                'password' => bcrypt('password123'),
                'email_verified_at' => now(),
            ]);
            
            $emp->update(['user_id' => $user->id]);
            echo "✓ {$emp->nombre} -> {$email}\n";
        }
    }
    
    private function removeTildes($text) {
        $tildes = [
            'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u',
            'Á' => 'A', 'É' => 'E', 'Í' => 'I', 'Ó' => 'O', 'Ú' => 'U',
            'ñ' => 'n', 'Ñ' => 'N'
        ];
        return strtr($text, $tildes);
    }
}
