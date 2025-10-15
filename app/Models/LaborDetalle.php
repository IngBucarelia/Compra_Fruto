<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaborDetalle extends Model
{
    use HasFactory;

    // Indicamos explícitamente el nombre de la tabla
    protected $table = 'labores_detalles';

    // Campos permitidos para asignación masiva
    protected $fillable = [
        'labor_cultivo_id',
        'bloque_labor',
        'criterio_index'
    ];

    /**
     * Relación inversa: Un detalle pertenece a un registro de Labor de Cultivo principal
     */
    public function laborCultivo()
    {
        return $this->belongsTo(LaboresCultivo::class, 'labor_cultivo_id');
    }
}