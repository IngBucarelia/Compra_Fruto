@extends('layouts.app')

@section('content')
<style> 

.container{
        background-color: rgba(129, 165, 114, 0.929);
        padding: 20px;
    }

    .title{
    text-align: center; 
    font-family: Arial Black; 
    font-weight: bold; 
    font-size: 30px; 
    color: #fdffe5; 
    text-shadow: -1px 0 #000, 0 1px #000, 1px 0 #000, 0 -1px #000;
    }


   @media (max-width: 968px) {

         .container.offline-form-container {
        background-color: rgba(129, 165, 114, 0.929); /* Color de fondo específico para este formulario */
    }
        .button-group-top {
            flex-direction: row;
            justify-content: flex-start;
        }

         .container.offline-form-container {
        padding: 15px;
            margin-top: 15px;
            border-radius: 0;
            box-shadow: none;
            width: 123%;
            max-width: none;
            margin-left: -60px !important;
    }

    .title{
    text-align: center;
    font-family: Arial Black;
    font-weight: bold;
    font-size: 30px;
    color: #fdffe5;
    text-shadow: -1px 0 #000, 0 1px #000, 1px 0 #000, 0 -1px #000;
    margin-bottom: 25px;
}

 .container {
        margin-left: -70px;
        width: 125%;
    

    }

        .dashboard-content {
            max-width: 100%;
        }
        .dashboard-card {
            margin-bottom: 15px;
        }

        .card{
        width: 100%;
    }
    }
</style>
<div class="container" style="width: 70%;" >
    <h3 class="title">✏️ Editar Labores de Cultivo <br> {{ $visita->proveedor->proveedor_nombre }}</h3>

    <form method="POST" action="{{ route('labores-cultivo.update', $labor->id) }}">
    @csrf
    @method('PUT')

        <input type="hidden" name="visita_id" value="{{ $visita->id }}">
    
        <div class="row">
            @php
                $labores = [
                    'polinizacion' => 'Polinización',
                    'limpieza_calle' => 'Limpieza de calle',
                    'limpieza_plato' => 'Limpieza de plato',
                    'poda' => 'Poda',
                    'fertilizacion' => 'Fertilización',
                    'enmiendas' => 'Enmiendas',
                    'ubicacion_tusa_fibra' => 'Ubicación tusa/fibra',
                    'ubicacion_hoja' => 'Ubicación hoja',
                    'lugar_ubicacion_hoja' => 'Lugar ubicación hoja',
                    'plantas_nectariferas' => 'Plantas nectaríferas',
                    'cobertura' => 'Cobertura',
                    'labor_cosecha' => 'Labor cosecha',
                    'calidad_fruta' => 'Calidad fruta',
                    'recoleccion_fruta' => 'Recolección fruta',
                    'drenajes' => 'Drenajes',
                ];
            @endphp
    
            @foreach ($labores as $campo => $label)
                <div class="col-md-6 mb-3">
                    <label>{{ $label }} (%)</label>
                    <input
                        type="number"
                        name="{{ $campo }}"
                        class="form-control"
                        value="{{ old($campo, $labor->$campo) }}"
                        min="0"
                        max="100"
                    >
                </div>
            @endforeach
        </div>
    
        <div class="mb-3">
            <label>Observaciones</label>
            <textarea name="observaciones" class="form-control">{{ old('observaciones', $labor->observaciones) }}</textarea>
        </div>
    
        <button type="submit" class="btn btn-primary">💾 Actualizar</button>
        <button type="button" class="btn btn-secondary" onclick="history.back()">Cancelar</button>
    </form>

</div>
@endsection
