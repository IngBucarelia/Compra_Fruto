<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lotes', function (Blueprint $table) {

            $table->id();

            // RELACIÓN CON PLANTACIÓN
            $table->foreignId('plantacion_id')
                ->constrained('plantaciones')
                ->onDelete('cascade');

            // INFORMACIÓN DEL LOTE
            $table->string('nombre');

            $table->decimal('area_total_hectareas', 10, 2)
                ->default(0);

            $table->integer('ciclos_cosecha')
                ->default(0);

            $table->decimal('produccion_tonelada_mes', 10, 2)
                ->default(0);

            // TOTALES AUTOMÁTICOS
            $table->decimal('total_hectareas_desarrollo', 10, 2)
                ->default(0);

            $table->decimal('total_hectareas_produccion', 10, 2)
                ->default(0);

            $table->integer('total_palmas_desarrollo')
                ->default(0);

            $table->integer('total_palmas_produccion')
                ->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lotes');
    }
};