<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Empleado extends Model
{
    use HasFactory;

    protected $table = 'empleados';
    protected $fillable = [
        'cedula',
        'nombre',
        'cargo',
        'escalafon_id',
        'salario_base',
        'fecha_ingreso',
        'departamento',
        'zona',
        'estado',
        'user_id'
    ];

    protected $casts = [
        'fecha_ingreso' => 'date',
        'salario_base' => 'decimal:2',
    ];

    public function escalafon()
    {
        return $this->belongsTo(Escalafon::class, 'escalafon_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function detallesNomina()
    {
        return $this->hasMany(DetalleNomina::class, 'empleado_id');
    }

    /**
     * Calcular antigüedad en años
     */
    public function getAntiguedadEnAnosAttribute()
    {
        return $this->fecha_ingreso->diffInYears(now());
    }

    /**
     * Verificar si es activo
     */
    public function esActivo()
    {
        return $this->estado === 'activo';
    }
}
