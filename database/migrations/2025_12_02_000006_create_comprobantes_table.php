<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comprobantes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('detalle_nomina_id')->constrained('detalles_nomina')->onDelete('cascade');
            $table->string('numero_comprobante')->unique();
            $table->longText('contenido_html'); // HTML del comprobante
            $table->string('ruta_pdf')->nullable(); // Path al PDF generado
            $table->dateTime('descargado_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comprobantes');
    }
};
