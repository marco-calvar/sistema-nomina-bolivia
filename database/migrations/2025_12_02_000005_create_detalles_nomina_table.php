<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detalles_nomina', function (Blueprint $table) {
            $table->id();
            $table->foreignId('nomina_id')->constrained('nominas')->onDelete('cascade');
            $table->foreignId('empleado_id')->constrained('empleados');
            $table->decimal('salario_base', 10, 2);
            $table->decimal('total_bonificaciones', 10, 2)->default(0);
            $table->decimal('total_deducciones', 10, 2)->default(0);
            $table->decimal('salario_liquido', 10, 2);
            $table->json('desglose')->nullable(); // Detalles de cada bonificación/deducción
            $table->timestamps();
            
            $table->unique(['nomina_id', 'empleado_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detalles_nomina');
    }
};
