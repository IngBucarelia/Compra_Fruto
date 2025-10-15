<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('areas', function (Blueprint $table) {
            // 1. Eliminar la llave foránea con el nombre erróneo que detectó MySQL
            $table->dropForeign('areas_lote_id_foreign');
            
            // 2. Volver a crearla apuntando a la tabla correcta 'lotes'
            $table->foreign('lote_id')->references('id')->on('lotes')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('areas', function (Blueprint $table) {
            $table->dropForeign(['lote_id']);
            $table->foreign('lote_id')->references('id')->on('lotesss')->onDelete('cascade');
        });
    }
};