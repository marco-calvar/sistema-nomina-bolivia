<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nominas', function (Blueprint $table) {
            $table->id();
            $table->string('periodo'); // YYYY-MM
            $table->dateTime('fecha_procesamiento')->nullable();
            $table->foreignId('usuario_procesa')->nullable()->constrained('users');
            $table->enum('estado', ['pendiente', 'validando', 'calculando', 'completado', 'error'])->default('pendiente');
            $table->decimal('monto_total', 12, 2)->default(0);
            $table->integer('empleados_procesados')->default(0);
            $table->text('errores')->nullable(); // JSON con errores encontrados
            $table->timestamps();
            
            $table->unique('periodo'); // Solo una nómina por período
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nominas');
    }
};
