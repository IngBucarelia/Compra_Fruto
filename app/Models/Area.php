<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Area extends Model
{
    use HasFactory;

    protected $fillable = [

        /*
        |--------------------------------------------------------------------------
        | RELACIONES
        |--------------------------------------------------------------------------
        */

        'visita_id',

        'lote_id',

        /*
        |--------------------------------------------------------------------------
        | INFORMACIÓN ÁREA
        |--------------------------------------------------------------------------
        */

        'variedad',

        'material',

        'estado',

        'anio_siembra',

        /*
        |--------------------------------------------------------------------------
        | DESARROLLO
        |--------------------------------------------------------------------------
        */

        'area_palmas_desarrollo_hectareas',

        'numero_palmas_desarrollo',

        /*
        |--------------------------------------------------------------------------
        | PRODUCCIÓN
        |--------------------------------------------------------------------------
        */

        'area_palmas_produccion_hectareas',

        'numero_palmas_produccion',

        /*
        |--------------------------------------------------------------------------
        | UNDERPLANTING
        |--------------------------------------------------------------------------
        */

        'aplica_orden_plantis',

        'orden_plantis_numero',

        'numero_plantas_orden_plantis',

        'estado_oren_plantis',

        /*
        |--------------------------------------------------------------------------
        | OTROS
        |--------------------------------------------------------------------------
        */

        'local_id',

        'estado_orden_plantis',
    ];

    protected $casts = [

        'area_palmas_desarrollo_hectareas' => 'decimal:2',

        'area_palmas_produccion_hectareas' => 'decimal:2',

        'aplica_orden_plantis' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELACIONES
    |--------------------------------------------------------------------------
    */

    public function visita()
    {
        return $this->belongsTo(Visita::class);
    }

    public function lote()
    {
        return $this->belongsTo(Lote::class, 'lote_id');
    }
}