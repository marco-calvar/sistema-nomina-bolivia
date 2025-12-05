<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('empleados', function (Blueprint $table) {
            $table->id();
            $table->string('cedula')->unique();
            $table->string('nombre');
            $table->string('cargo');
            $table->foreignId('escalafon_id')->constrained('escalafones');
            $table->decimal('salario_base', 10, 2);
            $table->date('fecha_ingreso');
            $table->string('departamento')->default('General');
            $table->string('zona')->default('Urbana'); // Para bonificación zona rural
            $table->enum('estado', ['activo', 'inactivo', 'licencia'])->default('activo');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('empleados');
    }
};
