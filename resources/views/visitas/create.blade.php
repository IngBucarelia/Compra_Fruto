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

    /* HEADER INSTITUCIONAL */
    .header-section {
        background: linear-gradient(135deg, var(--dark-green) 0%, var(--primary-green) 100%);
        border-radius: 12px 12px 0 0;
        padding: 25px;
        color: white;
    }

    /* CARD DE FORMULARIO */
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

    /* GRID DE TIPOS DE VISITA */
    .tipos-visita-container {
        background: #fcfdfc;
        border: 1px solid #edf2ed;
        border-radius: 10px;
        padding: 20px;
    }

    .tipos-visita-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 12px;
    }

    .form-check {
        padding: 10px 10px 10px 35px;
        background: white;
        border: 1px solid #eef1ee;
        border-radius: 8px;
        margin-bottom: 0;
        transition: all 0.2s;
    }

    .form-check:hover {
        border-color: var(--primary-green);
        background: #f0f7f0;
    }

    .form-check-input:checked {
        background-color: var(--primary-green);
        border-color: var(--primary-green);
    }

    /* BOTONES */
    .btn-save {
        background-color: var(--primary-green);
        border: none;
        padding: 12px 30px;
        border-radius: 8px;
        font-weight: 600;
        transition: 0.3s;
    }

    .btn-save:hover {
        background-color: var(--dark-green);
        transform: translateY(-2px);
    }

    /* SELECT2 CUSTOM */
    .select2-container--default .select2-selection--single {
        height: 45px !important;
        border: 1px solid #d1d3e2 !important;
        border-radius: 8px !important;
        padding-top: 8px !important;
    }
</style>

<div class="container form-container">
    <div class="card-form">
        <div class="header-section">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-1"><i class="fas fa-clipboard-list me-2"></i>Nueva Visita Agronómica</h4>
                    <p class="mb-0 opacity-75 small">Diligencie el formulario técnico de campo</p>
                </div>
                <i class="fas fa-seedling fa-2x opacity-50"></i>
            </div>
        </div>

        <div class="card-body p-4">
            @if($errors->any())
                <div class="alert alert-danger border-0 shadow-sm">
                    <ul class="mb-0 small">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('visitas.store') }}" method="POST" id="visita-form">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label">Fecha de Visita</label>
                        <input type="date" name="fecha" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="col-md-6 mb-4">
                        <label class="form-label">Técnico de Campo</label>
                        <select name="tecnico_campo" class="form-select" required>
                            <option value="">Seleccione técnico...</option>
                            @foreach($tecnicos as $tecnico)
                                <option value="{{ $tecnico->id }}">{{ $tecnico->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-4">
                        <label class="form-label">Proveedor</label>
                        <select id="proveedor-select" name="proveedor_id" class="form-control" required>
                            <option value="">Seleccione proveedor...</option>
                            @foreach($proveedores as $proveedor)
                                <option value="{{ $proveedor->id }}">{{ $proveedor->proveedor_nombre }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-4">
                        <label class="form-label">Plantación</label>
                        <select id="plantacion-select" name="plantacion_id" class="form-control" required>
                            <option value="">Seleccione una plantación...</option>
                        </select>
                    </div>

                    <div class="col-12 mb-4">
                        <label class="form-label">Ubicación Geográfica / Vereda</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fas fa-map-marker-alt text-success"></i></span>
                            <input type="text" id="ubicacion" name="ubicacion" class="form-control" placeholder="Ubicación automática o manual" required>
                        </div>
                    </div>

                    <div class="col-12 mb-4">
                        <label class="form-label d-block">Módulos a Inspeccionar (Tipos de Visita)</label>
                        <div class="tipos-visita-container">
                            <div class="tipos-visita-grid">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="tipos_visita[]" value="Inicial" id="tipo_inicial">
                                    <label class="form-check-label" for="tipo_inicial">📍 Inicial</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="tipos_visita[]" value="Seguimiento" id="tipo_seguimiento">
                                    <label class="form-check-label" for="tipo_seguimiento">📋 Seguimiento</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="tipos_visita[]" value="Capacitacion" id="tipo_capacitacion">
                                    <label class="form-check-label" for="tipo_capacitacion">🎓 Capacitación</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="tipos_visita[]" value="Poa" id="tipo_poa">
                                    <label class="form-check-label" for="tipo_poa">📊 POA</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="tipos_visita[]" value="Estudio Credito" id="tipo_estudio">
                                    <label class="form-check-label" for="tipo_estudio">💰 Crédito</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="tipos_visita[]" value="Inclusion a Pequeños" id="tipo_inclusion">
                                    <label class="form-check-label" for="tipo_inclusion">🤝 Inclusión</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="tipos_visita[]" value="Solidaridad" id="tipo_solidaridad">
                                    <label class="form-check-label" for="tipo_solidaridad">❤️ Solidaridad</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="tipos_visita[]" value="Aps" id="tipo_aps">
                                    <label class="form-check-label" for="tipo_aps">✅ APS</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 mb-4">
                        <label class="form-label">Persona que recibe la visita</label>
                        <input type="text" name="recibio_visita" class="form-control" placeholder="Nombre completo del responsable en campo" required>
                    </div>
                </div>

                <input type="hidden" name="es_planificada" value="0">

                <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                    <a href="{{ url()->previous() }}" class="btn btn-outline-secondary px-4 rounded-8">
                        <i class="fas fa-chevron-left me-2"></i>Regresar
                    </a>
                    <button type="submit" class="btn btn-save text-white px-5 shadow-sm" id="submit-btn">
                        <i class="fas fa-save me-2"></i>Finalizar Registro
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    $('#proveedor-select, #plantacion-select').select2({
        width: '100%',
        language: { noResults: () => "No se encontraron resultados" }
    });

    const ubicacionInput = document.getElementById('ubicacion');
    const form = document.getElementById('visita-form');
    const submitBtn = document.getElementById('submit-btn');

    $('#proveedor-select').on('change', function() {
        const proveedorId = $(this).val();
        $('#plantacion-select').empty().append('<option value="">Cargando...</option>').trigger('change');
        ubicacionInput.value = '';

        if (proveedorId) {
            fetch(`/api/plantaciones/${proveedorId}`)
                .then(res => res.json())
                .then(data => {
                    $('#plantacion-select').empty().append('<option value="">Seleccione una plantación</option>');
                    data.forEach(p => {
                        const option = new Option(p.nombre + ' - ' + p.vereda, p.id);
                        $(option).data('ubicacion', p.vereda + ', ' + p.municipio + ', ' + p.departamento);
                        $('#plantacion-select').append(option);
                    });
                    $('#plantacion-select').trigger('change');
                });
        }
    });

    $('#plantacion-select').on('change', function() {
        const selectedOption = $(this).find('option:selected');
        const ubicacion = selectedOption.data('ubicacion');
        ubicacionInput.value = ubicacion || '';
    });

    form.addEventListener('submit', function(e) {
        const checkboxes = document.querySelectorAll('input[name="tipos_visita[]"]:checked');
        if (checkboxes.length === 0) {
            e.preventDefault();
            alert('Por favor seleccione al menos un tipo de visita');
            return false;
        }
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Procesando...';
    });
});
</script>
@endsection