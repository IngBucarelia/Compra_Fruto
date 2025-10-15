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
        Schema::create('labores_detalles', function (Blueprint $table) {
            $table->id();
            
            // Relación con la tabla principal de labores_cultivo
            $table->foreignId('labor_cultivo_id')
                  ->constrained('labores_cultivo')
                  ->onDelete('cascade'); // Si se borra la labor, se borran sus chexboxes marcados automáticamente
            
            // Almacena el nombre del bloque (ej: 'polinizacion', 'poda', 'limpieza_calle')
            $table->string('bloque_labor');
            
            // Almacena el número o índice de la opción seleccionada (ej: 1, 2, 3...)
            $table->integer('criterio_index');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('labores_detalles');
    }
};