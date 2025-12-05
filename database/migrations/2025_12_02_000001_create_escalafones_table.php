<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('escalafones', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->integer('nivel')->unique();
            $table->decimal('salario_base', 10, 2);
            $table->text('descripcion')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('escalafones');
    }
};
