<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DetalleNomina extends Model
{
    use HasFactory;

    protected $table = 'detalles_nomina';
    protected $fillable = [
        'nomina_id',
        'empleado_id',
        'salario_base',
        'total_bonificaciones',
        'total_deducciones',
        'salario_liquido',
        'desglose'
    ];

    protected $casts = [
        'salario_base' => 'decimal:2',
        'total_bonificaciones' => 'decimal:2',
        'total_deducciones' => 'decimal:2',
        'salario_liquido' => 'decimal:2',
        'desglose' => 'json',
    ];

    public function nomina()
    {
        return $this->belongsTo(Nomina::class, 'nomina_id');
    }

    public function empleado()
    {
        return $this->belongsTo(Empleado::class, 'empleado_id');
    }

    public function comprobante()
    {
        return $this->hasOne(Comprobante::class, 'detalle_nomina_id');
    }
}
