<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ConceptoSalarial extends Model
{
    use HasFactory;

    protected $table = 'conceptos_salariales';
    protected $fillable = ['nombre', 'tipo', 'valor', 'porcentaje', 'condiciones', 'activo'];

    protected $casts = [
        'valor' => 'decimal:2',
        'porcentaje' => 'decimal:2',
        'condiciones' => 'json',
        'activo' => 'boolean',
    ];

    public function esBonificacion()
    {
        return $this->tipo === 'bonificacion';
    }

    public function esDeduccion()
    {
        return $this->tipo === 'deduccion';
    }
}
