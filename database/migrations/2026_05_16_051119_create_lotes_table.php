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
        Schema::create('lotes', function (Blueprint $col) {
    $col->id();
    $col->unsignedBigInteger('plantacion_id');
    $col->string('nombre'); // Ej: Lote A1
    $col->decimal('area_total', 10, 2); 
    $col->integer('ciclos_cosecha');
    $col->decimal('produccion_mensual', 10, 2);
    // Estos campos se actualizarán automáticamente con la suma de las áreas
    $col->decimal('ha_produccion_total', 10, 2)->default(0);
    $col->decimal('ha_desarrollo_total', 10, 2)->default(0);
    $col->integer('palmas_produccion_total')->default(0);
    $col->integer('palmas_desarrollo_total')->default(0);
    $col->timestamps();

    $col->foreign('plantacion_id')->references('id')->on('plantaciones')->onDelete('cascade');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lotes');
    }
};
