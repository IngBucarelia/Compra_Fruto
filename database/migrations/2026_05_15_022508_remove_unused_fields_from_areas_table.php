<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('areas', function (Blueprint $table) {

            $table->dropColumn([

                'area',

                'area_total_finca_hectareas',

                'numero_palmas_total_finca',

                'ciclos_cosecha',

                'produccion_toneladas_por_mes',
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('areas', function (Blueprint $table) {

            $table->decimal('area', 10, 2)
                ->nullable();

            $table->decimal('area_total_finca_hectareas', 10, 2)
                ->nullable();

            $table->integer('numero_palmas_total_finca')
                ->nullable();

            $table->integer('ciclos_cosecha')
                ->nullable();

            $table->decimal('produccion_toneladas_por_mes', 10, 2)
                ->nullable();
        });
    }
};