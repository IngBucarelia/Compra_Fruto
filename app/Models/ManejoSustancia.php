<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManejoSustancia extends Model
{
    protected $fillable = [
        'visita_ambiental_id',
        'local_id',
        'cuenta_poes',
        'poes_preview',
        'personal_capacitado',
        'almacenamiento_adecuado',
        'observaciones'
    ];

    public function visitaAmbiental()
    {
        return $this->belongsTo(VisitaAmbiental::class);
    }
}
