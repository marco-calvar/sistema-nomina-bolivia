<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Nomina extends Model
{
    use HasFactory;

    protected $table = 'nominas';
    protected $fillable = [
        'periodo',
        'fecha_procesamiento',
        'usuario_procesa',
        'estado',
        'monto_total',
        'empleados_procesados',
        'errores'
    ];

    protected $casts = [
        'fecha_procesamiento' => 'datetime',
        'monto_total' => 'decimal:2',
        'errores' => 'json',
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_procesa');
    }

    public function detalles()
    {
        return $this->hasMany(DetalleNomina::class, 'nomina_id');
    }

    /**
     * Verificar si la nómina está completa
     */
    public function estaCompleta()
    {
        return $this->estado === 'completado';
    }

    /**
     * Obtener última nómina procesada
     */
    public static function ultimaNomina()
    {
        return self::where('estado', 'completado')
            ->orderBy('fecha_procesamiento', 'desc')
            ->first();
    }
}
