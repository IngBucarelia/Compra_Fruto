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


    @media (max-width: 768px) {

        .container {
        margin-left: -35px;
        width: 110%;
    

    }

        .dashboard-content {
            max-width: 100%;
        }
        .dashboard-card {
            margin-bottom: 15px;
        }
    }
</style>
<div class="container" style="width: 70%;">
    <h3 class="title">✏️ Editar Análisis de Suelo</h3>
    <h3>{{ $visita->proveedor->proveedor_nombre }}</h3>

    <form method="POST" action="{{ route('suelos.update', $suelo->id) }}">
        @csrf
        @method('PUT')

        {{-- Análisis foliar --}}
        <div class="mb-3">
            <label>¿Análisis foliar?</label>
            <select name="analisis_foliar" class="form-control" required>
                <option value="si" {{ $suelo->analisis_foliar === 'si' ? 'selected' : '' }}>Sí</option>
                <option value="no" {{ $suelo->analisis_foliar === 'no' ? 'selected' : '' }}>No</option>
            </select>
        </div>

        {{-- Análisis suelo --}}
        <div class="mb-3">
            <label>¿Análisis de suelo?</label>
            <select name="analisis_suelo" class="form-control" required>
                <option value="si" {{ $suelo->analisis_suelo === 'si' ? 'selected' : '' }}>Sí</option>
                <option value="no" {{ $suelo->analisis_suelo === 'no' ? 'selected' : '' }}>No</option>
            </select>
        </div>

        {{-- Tipo de suelo --}}
        <div class="mb-3">
            <label>Tipo de suelo</label>
            <select id="tipo_suelo_select" class="form-control" onchange="toggleOtroSuelo()" required>
                @php
                    $tipos = ['arenoso', 'arcilloso', 'franco', 'limoso'];
                    $esOtro = !in_array($suelo->tipo_suelo, $tipos);
                @endphp

                @foreach ($tipos as $tipo)
                    <option value="{{ $tipo }}" {{ $suelo->tipo_suelo === $tipo ? 'selected' : '' }}>
                        {{ ucfirst($tipo) }}
                    </option>
                @endforeach

                <option value="otro" {{ $esOtro ? 'selected' : '' }}>Otro</option>
            </select>
        </div>

        {{-- Input para OTRO --}}
        <div class="mb-3" id="otro_suelo_container" style="display: {{ $esOtro ? 'block' : 'none' }};">
            <label>Especifique tipo de suelo</label>
            <input
                type="text"
                id="otro_suelo_input"
                class="form-control"
                value="{{ $esOtro ? $suelo->tipo_suelo : '' }}"
            >
        </div>

        {{-- Campo real que se envía --}}
        <input type="hidden" name="tipo_suelo" id="tipo_suelo_final">

        <button type="submit" class="btn btn-primary">💾 Actualizar análisis</button>
        <button type="button" class="btn btn-secondary" onclick="history.back()">Cancelar</button>
    </form>
</div>

<script>
function toggleOtroSuelo() {
    const select = document.getElementById('tipo_suelo_select');
    const otroContainer = document.getElementById('otro_suelo_container');

    if (select.value === 'otro') {
        otroContainer.style.display = 'block';
    } else {
        otroContainer.style.display = 'none';
        document.getElementById('otro_suelo_input').value = '';
    }
}

// Antes de enviar el formulario
document.querySelector('form').addEventListener('submit', function () {
    const select = document.getElementById('tipo_suelo_select');
    const inputOtro = document.getElementById('otro_suelo_input');
    const finalInput = document.getElementById('tipo_suelo_final');

    if (select.value === 'otro' && inputOtro.value.trim() !== '') {
        finalInput.value = inputOtro.value.trim();
    } else {
        finalInput.value = select.value;
    }
});
</script>


@endsection
