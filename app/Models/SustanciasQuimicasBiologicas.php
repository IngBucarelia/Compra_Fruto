<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SustanciasQuimicasBiologicas extends Model
{
    protected $table = 'manejo_sustancias';

    protected $fillable = [
        'visita_ambiental_id',
        'cuenta_poes',
        'poes_preview',
        'personal_capacitado',
        'almacenamiento_adecuado',
        'imagen_poes',
        'observaciones',
    ];

    public function visitaAmbiental()
    {
        return $this->belongsTo(VisitaAmbiental::class);
    }
}
