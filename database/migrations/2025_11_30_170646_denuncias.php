<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('denuncias', function (Blueprint $table) {
            $table->id(); 
            $table->string('titulo', 100);
            $table->string('descripcion', 255);
            $table->string('ubicacion', 150);

            // Estado: pendiente, en proceso, resuelto
            $table->string('estado', 20);

            $table->string('ciudadano', 100);
            $table->string('telefono_ciudadano', 15);

            // Fecha y hora de registro
            $table->timestamp('fecha_registro')->useCurrent();



            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('denuncias');
    }
};
