<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Escalafon extends Model
{
    use HasFactory;

    protected $table = 'escalafones';
    protected $fillable = ['nombre', 'nivel', 'salario_base', 'descripcion'];

    public function empleados()
    {
        return $this->hasMany(Empleado::class, 'escalafon_id');
    }
}
