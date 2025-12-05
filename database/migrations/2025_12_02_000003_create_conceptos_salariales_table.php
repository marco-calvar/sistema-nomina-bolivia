<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conceptos_salariales', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->enum('tipo', ['bonificacion', 'deduccion']);
            $table->decimal('valor', 10, 2)->nullable(); // Valor fijo
            $table->decimal('porcentaje', 5, 2)->nullable(); // Porcentaje
            $table->json('condiciones')->nullable(); // JSON: {"antiguedad_minima": 5, "zona": "Rural"}
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conceptos_salariales');
    }
};
