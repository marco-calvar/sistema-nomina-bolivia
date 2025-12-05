<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Comprobante extends Model
{
    use HasFactory;

    protected $table = 'comprobantes';
    protected $fillable = [
        'detalle_nomina_id',
        'numero_comprobante',
        'contenido_html',
        'ruta_pdf',
        'descargado_at'
    ];

    protected $casts = [
        'descargado_at' => 'datetime',
    ];

    public function detalleNomina()
    {
        return $this->belongsTo(DetalleNomina::class, 'detalle_nomina_id');
    }

    /**
     * Marcar como descargado
     */
    public function marcarDescargado()
    {
        $this->update(['descargado_at' => now()]);
    }
}
