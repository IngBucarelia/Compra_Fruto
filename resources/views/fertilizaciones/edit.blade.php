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
        background-color: rgba(129, 165, 114, 0.929); /* Color de fondo espec铆fico para este formulario */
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
<div class="container" style="width: 85%;" >
     <h3 class="title">Editar Fetilizacion </h3><h3> <br><br>Fecha Visita: <span style="color: wheat">{{ $visita->fecha}}</span> <br> Proveedor:<span style="color: wheat"> {{ $visita->proveedor->proveedor_nombre }} </span><br> Plantaci贸n:
        <span style="color: wheat">{{ $visita->plantacion->nombre ?? 'Sin nombre de plantaci贸n' }}</span></h3><br>

    <form method="POST" action="{{ route('fertilizaciones.update', $fertilizacion->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Fecha de fertilizaci贸n:</label>
            <input type="date" name="fecha_fertilizacion" class="form-control" value="{{ $fertilizacion->fecha_fertilizacion }}" required>
        </div>

        <h5>Fertilizantes aplicados</h5>
        <div id="fertilizantes-container">
            @php
    $fertilizantesBase = ['urea', 'compost', 'npk', 'otro'];
@endphp

@foreach ($fertilizacion->fertilizantes as $i => $fertilizante)
    <div class="fertilizante-group mb-3">

        <select name="fertilizantes[{{ $i }}][nombre]"
                class="form-control fertilizante-select"
                data-index="{{ $i }}"
                required>

            <option value="">Seleccione fertilizante</option>

            @foreach ($fertilizantesBase as $base)
                <option value="{{ $base }}"
                    {{ $fertilizante->fertilizante === $base ? 'selected' : '' }}>
                    {{ ucfirst($base) }}
                </option>
            @endforeach

            {{-- 👇 SI NO ESTÁ EN LA LISTA, SE AGREGA --}}
            @if (!in_array($fertilizante->fertilizante, $fertilizantesBase))
                <option value="{{ $fertilizante->fertilizante }}" selected>
                    {{ ucfirst($fertilizante->fertilizante) }}
                </option>
            @endif
        </select>

        {{-- INPUT CANTIDAD --}}
        <input type="number"
               name="fertilizantes[{{ $i }}][cantidad]"
               class="form-control mt-2"
               placeholder="Cantidad (kg)"
               value="{{ $fertilizante->cantidad }}"
               required>

        {{-- INPUT OTRO FERTILIZANTE --}}
        <input type="text"
               name="fertilizantes[{{ $i }}][otro_nombre]"
               class="form-control mt-2 otro-fertilizante"
               placeholder="Nombre del fertilizante"
               value="{{ !in_array($fertilizante->fertilizante, $fertilizantesBase) ? $fertilizante->fertilizante : '' }}"
               style="{{ (!in_array($fertilizante->fertilizante, $fertilizantesBase) || $fertilizante->fertilizante === 'otro') ? '' : 'display:none' }}">
    </div>
@endforeach
        </div>

        <button type="submit" class="btn btn-primary">馃捑 Actualizar fertilizaci贸n</button>
        <a href="{{ route('fertilizaciones.create', ['visita_id' => $visita->id]) }}" class="btn btn-secondary">鈫╋笍 Cancelar</a>
    </form>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.fertilizante-select').forEach(select => {

        select.addEventListener('change', function () {

            const group = this.closest('.fertilizante-group');
            const otroInput = group.querySelector('.otro-fertilizante');

            if (this.value === 'otro') {
                otroInput.style.display = 'block';
                otroInput.required = true;
            } else {
                otroInput.style.display = 'none';
                otroInput.required = false;
                otroInput.value = '';
            }
        });

    });

});
</script>

@endsection
