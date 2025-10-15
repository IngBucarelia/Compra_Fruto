<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaboresCultivo extends Model
{
    protected $table = 'labores_cultivo';

    protected $fillable = [
        'visita_id',
        'lote_id',
        'tipo_planta',
        'polinizacion',
        'limpieza_calle',
        'limpieza_plato',
        'poda',
        'fertilizacion',
        'enmiendas',
        'ubicacion_tusa_fibra',
        'ubicacion_hoja',
        'lugar_ubicacion_hoja',
        'plantas_nectariferas',
        'cobertura',
        'labor_cosecha',
        'calidad_fruta',
        'recoleccion_fruta',
        'drenajes',
        'observaciones',
        'indexeddb_id',
    ];

    public function detalles()
    {
        return $this->hasMany(LaborDetalle::class, 'labor_cultivo_id');
    }

    public function visita()
    {
        return $this->belongsTo(Visita::class);
    }

    public function lote()
    {
        return $this->belongsTo(Lote::class, 'lote_id');
    }
}
