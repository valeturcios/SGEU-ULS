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
        Schema::create('eventos', function (Blueprint $table) {
            $table->id();
            $table->string('titulo', 200);
            $table->text('descripcion');
            $table->dateTime('fecha_inicio');
            $table->dateTime('fecha_fin');
            $table->string('ubicacion', 200);
            $table->enum('categoria', ['academico', 'cultural', 'deportivo', 'social']);
            $table->string('facultad', 100)->nullable();
            $table->integer('capacidad_maxima');
            $table->integer('cupos_disponibles');
            $table->string('imagen_principal')->nullable();
            $table->foreignId('id_organizador')->constrained('usuarios')->onDelete('cascade');
            $table->enum('estado', ['activo', 'cancelado', 'finalizado'])->default('activo');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('eventos');
    }
};
