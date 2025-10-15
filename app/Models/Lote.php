<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Lote extends Model
{
    use HasFactory;

    // Nombre explícito de la tabla (opcional, pero recomendado)
    protected $table = 'lotes';

    /**
     * Los atributos que se pueden asignar de forma masiva (Mass Assignment).
     * Deben coincidir exactamente con las columnas reales de la base de datos.
     */
    protected $fillable = [
        'plantacion_id',
        'nombre',
        
        // Campos base del Paso 1 (Lotes)
        'area_total',
        'ciclos_cosecha',
        'produccion_mensual',

        // Campos de totales acumulados (Impactados en el Paso 2: Áreas)
        'ha_produccion_total',
        'ha_desarrollo_total',
        'palmas_produccion_total',
        'palmas_desarrollo_total',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELACIONES (INTEGRIDAD REFERENCIAL)
    |--------------------------------------------------------------------------
    */

    /**
     * Relación inversa: Un lote pertenece a una única Plantación.
     */
    public function plantacion()
    {
        return $this->belongsTo(Plantacion::class, 'plantacion_id');
    }

    /**
     * Relación directa: Un lote contiene múltiples registros de Áreas/Materiales.
     */
    public function areas()
    {
        return $this->hasMany(Area::class, 'lote_id');
    }
}