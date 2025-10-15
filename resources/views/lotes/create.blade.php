@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
    :root {
        --primary-green: #2b7833;
        --dark-green: #1d4d1f;
        --soft-bg: #f8f9fc;
        --border-color: #e3e6f0;
    }

    body {
        background-color: var(--soft-bg);
        background-image: linear-gradient(rgba(248, 249, 252, 0.95), rgba(248, 249, 252, 0.95)), url('{{ asset('images/fondo_agronomico.png') }}');
        background-attachment: fixed;
        font-family: 'Inter', sans-serif;
    }

    .form-container {
        max-width: 800px;
        margin: 2rem auto;
        padding-bottom: 5rem;
    }

    .header-section {
        background: linear-gradient(135deg, var(--dark-green) 0%, var(--primary-green) 100%);
        border-radius: 12px 12px 0 0;
        padding: 25px;
        color: white;
    }

    .card-form {
        border: 1px solid var(--border-color);
        border-radius: 12px;
        background: white;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }

    .form-label {
        font-weight: 600;
        color: #4e4e4e;
        font-size: 0.9rem;
        margin-bottom: 8px;
    }

    .form-control, .form-select {
        border-radius: 8px;
        border: 1px solid #d1d3e2;
        padding: 10px 15px;
        transition: all 0.2s;
    }

    .form-control:focus, .form-select:focus {
        border-color: var(--primary-green);
        box-shadow: 0 0 0 0.2rem rgba(43, 120, 51, 0.15);
    }

    .dynamic-fields-box {
        background: #fdfdfd;
        border: 1px dashed #ced4da;
        border-radius: 10px;
        padding: 20px;
        transition: all 0.3s ease;
    }

    .btn-next {
        background-color: var(--primary-green);
        border: none;
        padding: 12px 30px;
        border-radius: 8px;
        font-weight: 600;
        transition: 0.3s;
    }

    .btn-next:hover {
        background-color: var(--dark-green);
        transform: translateY(-2px);
    }
</style>

<div class="container form-container">
    <div class="card-form">
        <div class="header-section">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-1"><i class="fas fa-layer-group me-2"></i>Paso 1: Configuración del Lote</h4>
                    <p class="mb-0 opacity-75 small">Asocie o registre el lote para la plantación: <strong>{{ $visita->plantacion->nombre }}</strong></p>
                </div>
                <span class="badge bg-white text-success p-2">ID Visita: #{{ $visita->id }}</span>
            </div>
        </div>

        <div class="card-body p-4">
            @if(session('error'))
                <div class="alert alert-danger border-0 shadow-sm mb-3">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger border-0 shadow-sm mb-3">
                    <ul class="mb-0 small">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('lotes.store') }}" method="POST" id="lote-form">
                @csrf
                <input type="hidden" name="visita_id" value="{{ $visita->id }}">

                <div class="mb-4">
                    <label class="form-label">¿El lote ya está registrado?</label>
                    <select id="lote_id" name="lote_id" class="form-select">
                        <option value="">-- No, es un lote nuevo (Registrar abajo) --</option>
                        @foreach($lotesExistentes as $lote)
                            <option value="{{ $lote->id }}" 
                                    data-area="{{ $lote->area_total }}"
                                    data-ciclos="{{ $lote->ciclos_cosecha }}"
                                    data-produccion="{{ $lote->produccion_mensual }}">
                                📂 {{ $lote->nombre }}
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted d-block mt-1">Si el lote ya existe, selecciónelo de la lista para omitir el llenado manual.</small>
                </div>

                <div class="dynamic-fields-box" id="fields-box">
                    <h6 class="text-success fw-bold mb-3" id="box-title"><i class="fas fa-plus-circle me-2"></i>Información del Lote Nuevo</h6>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nombre / Identificador del Lote</label>
                            <input type="text" name="nombre" id="nombre" class="form-control" placeholder="Ej: Lote L-10 Norte" value="{{ old('nombre') }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Área Total del Lote (Hectáreas)</label>
                            <input type="number" step="0.01" name="area_total" id="area_total" class="form-control" placeholder="Ej: 15.5" value="{{ old('area_total') }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Ciclos de Cosecha Al Año</label>
                            <input type="number" name="ciclos_cosecha" id="ciclos_cosecha" class="form-control" placeholder="Ej: 4" value="{{ old('ciclos_cosecha') }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Producción Estimada (Toneladas/Mes)</label>
                            <input type="number" step="0.01" name="produccion_mensual" id="produccion_mensual" class="form-control" placeholder="Ej: 120.8" value="{{ old('produccion_mensual') }}">
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                    <a href="{{ url()->previous() }}" class="btn btn-outline-secondary px-4">
                        <i class="fas fa-chevron-left me-2"></i>Regresar
                    </a>
                    <button type="submit" class="btn btn-next text-white px-5 shadow-sm" id="submit-btn">
                        Siguiente: Definir Áreas <i class="fas fa-chevron-right ms-2"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    const fieldsBox = $('#fields-box');
    const boxTitle = $('#box-title');
    const submitBtn = $('#submit-btn');

    function toggleLoteFields() {
        const selectedOption = $('#lote_id').find('option:selected');
        const isExisting = $('#lote_id').val() !== "";

        if (isExisting) {
            // Lote existente: Rellenar campos, bloquear escritura y cambiar estilo a lectura
            $('#nombre').val(selectedOption.text().replace('📂 ', '').trim());
            $('#area_total').val(selectedOption.data('area'));
            $('#ciclos_cosecha').val(selectedOption.data('ciclos'));
            $('#produccion_mensual').val(selectedOption.data('produccion'));

            $('#fields-box input').prop('readonly', true);
            fieldsBox.css({'background-color': '#f8f9fa', 'border-style': 'solid'});
            boxTitle.html('<i class="fas fa-folder-open me-2 text-primary"></i>Datos del Lote Seleccionado (Lectura)');
        } else {
            // Lote nuevo: Vaciar campos, permitir escritura y restaurar diseño original
            $('#nombre').val('');
            $('#area_total').val('');
            $('#ciclos_cosecha').val('');
            $('#produccion_mensual').val('');

            $('#fields-box input').prop('readonly', false);
            fieldsBox.css({'background-color': '#fcfdfc', 'border-style': 'dashed'});
            boxTitle.html('<i class="fas fa-plus-circle me-2 text-success"></i>Información del Lote Nuevo');
        }
    }

    // Escuchar el evento de cambio en el selector
    $('#lote_id').on('change', toggleLoteFields);

    // Ejecutar al cargar la página por si hay datos de validación previos
    if($('#lote_id').val() !== "") {
        toggleLoteFields();
    }

    // Control de doble envío en el envío del formulario
    $('#lote-form').on('submit', function() {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Cargando Paso 2...';
    });
});
</script>
@endsection