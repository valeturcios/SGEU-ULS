<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Agregar campo 'carrera' a la tabla eventos
     */
    public function up(): void
    {
        Schema::table('eventos', function (Blueprint $table) {
            $table->string('carrera', 100)->nullable()->after('facultad');
        });
    }

    /**
     * Revertir los cambios
     */
    public function down(): void
    {
        Schema::table('eventos', function (Blueprint $table) {
            $table->dropColumn('carrera');
        });
    }
};
