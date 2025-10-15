@extends('layouts.app')

@section('content')

{{-- Incluir los estilos responsivos para formularios --}}
<style>
    :root {
        --primary-green: #2b7833;
        --dark-green: #1d4d1f;
        --soft-bg: #f8f9fc;
        --border-color: #e3e6f0;
    }

    .container.offline-form-container {
        background-color: rgba(129, 165, 114, 0.929);
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    
    .offline-form-container h2.title {
        text-align: center;
        font-family: Arial Black, sans-serif;
        font-weight: bold;
        font-size: 30px;
        color: #fdffe5;
        text-shadow: -1px 0 #000, 0 1px #000, 1px 0 #000, 0 -1px #000;
        margin-bottom: 20px;
    }

    /* Banner Institucional del Lote */
    .context-banner {
        background: rgb(253, 255, 229);
        border-left: 5px solid var(--dark-green);
        color: #2c3e50;
        border-radius: 6px;
    }

    .area-card {
        background: #ffffff;
        border-radius: 8px;
        border: 1px solid var(--border-color);
        transition: transform 0.2s;
    }

    .area-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(0,0,0,0.08);
    }

    .card-header-custom {
        background-color: #2b7833 !important;
        color: white !important;
        font-weight: bold;
        border-radius: 8px 8px 0 0 !important;
    }

    .form-label {
        font-weight: 600;
        color: #333;
    }

    .btn-custom-add {
        background-color: #1d4d1f;
        color: white;
        font-weight: bold;
    }
    .btn-custom-add:hover {
        background-color: #113012;
        color: #fdffe5;
    }
</style>

<div class="container offline-form-container my-4" style="width: 81%;">
    <h2 class="title">PASO 2: REGISTRO DE ÁREAS POR MATERIAL</h2>

    <div class="context-banner p-3 mb-4 shadow-sm">
        <div class="row align-items-center">
            <div class="col-md-7">
                <h5 class="mb-1 text-success fw-bold"><i class="fas fa-industry me-2"></i>{{ $visita->plantacion->nombre }}</h5>
                <p class="mb-0 text-muted">
                    <span class="badge bg-success me-2">LOTE ACTIVO: {{ $lote->nombre }}</span> 
                    ID Visita: <strong>#{{ $visita->id }}</strong> <br> Proveedor: <strong>{{ $visita->proveedor->proveedor_nombre ?? 'N/A' }}</strong>
                </p>
            </div>
            <div class="col-md-5 border-start-md text-md-end mt-2 mt-md-0">
                <span class="d-inline-block me-3 small">📐 Área Lote: <strong>{{ $lote->area_total }} Ha</strong></span>
                <span class="d-inline-block me-3 small">🔄 Ciclos: <strong>{{ $lote->ciclos_cosecha }}</strong></span>
                <span class="d-inline-block small">📊 Prod: <strong>{{ $lote->produccion_mensual }} T/M</strong></span>
            </div>
        </div>
    </div>

    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm mb-3">
            {{ session('error') }}
        </div>
    @endif
    <form id="formRedireccion" class="mt-4">
    <p><strong>Seleccione la Zona a Dirigirse</strong></p>
    <div class="input-group">
        <select id="seccion" class="form-select" required>
            <option value="">Seleccione una sección</option>
            @if ($visita->estado === 'pendiente' || $visita->estado === 'en_ejecucion')
                {{-- Se añade el parámetro lote_id a cada helper route --}}
                <option value="{{ route('areas.create', ['visita_id' => $visita->id, 'lote_id' => $lote->id]) }}">📍 Área</option>
                <option value="{{ route('fertilizaciones.create', ['visita_id' => $visita->id, 'lote_id' => $lote->id]) }}">💧 Fertilización</option>
                <option value="{{ route('polinizaciones.create', ['visita_id' => $visita->id, 'lote_id' => $lote->id]) }}">🌸 Polinización</option>
                <option value="{{ route('sanidades.create', ['visita_id' => $visita->id, 'lote_id' => $lote->id]) }}">🦠 Sanidad</option>
                <option value="{{ route('suelos.create', ['visita_id' => $visita->id, 'lote_id' => $lote->id]) }}">🧪 Análisis de Suelo</option>
                <option value="{{ route('labores_cultivo.create', ['visita_id' => $visita->id, 'lote_id' => $lote->id]) }}">🚜 Labores de Cultivo</option>
                <option value="{{ route('evaluacion.create', ['visita_id' => $visita->id, 'lote_id' => $lote->id]) }}">🌴 Evaluación de Cosecha</option>
                <option value="{{ route('cierre-visitas.create', ['visita_id' => $visita->id, 'lote_id' => $lote->id]) }}">🔏 Cierre de Visita</option>
            @endif
        </select>
        <button type="submit" class="btn btn-primary">Ir</button>
    </div>
</form>

<script>
    document.getElementById('formRedireccion').addEventListener('submit', function (e) {
        e.preventDefault();
        const url = document.getElementById('seccion').value;
        if (url) window.location.href = url;
    });
</script>
    <form action="{{ route('areas.store') }}" method="POST" id="areas-form">
        @csrf
        <input type="hidden" name="visita_id" value="{{ $visita->id }}">
        <input type="hidden" name="lote_id" value="{{ $lote->id }}">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="text-white mb-0 fw-bold"><i class="fas fa-layer-group me-2"></i>Formularios de Áreas</h4>
            <button type="button" class="btn btn-custom-add shadow-sm" id="btn-add-area">
                <i class="fas fa-plus-circle me-1"></i> Añadir Variedad / Material
            </button>
        </div>

        <div id="areas-container">
            <div class="card area-card mb-4 shadow-sm" data-index="0">
                <div class="card-header card-header-custom d-flex justify-content-between align-items-center">
                    <span><i class="fas fa-folder me-2"></i>Área #1</span>
                    <button type="button" class="btn btn-danger btn-sm btn-remove-area d-none"><i class="fas fa-trash-alt"></i></button>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Variedad</label>
                            <select  name="areas[0][variedad]" class="form-control" required>
                            <option value="">Seleccione</option>
                            <option value="guinense">Guinense</option>
                            <option value="hibrido">Híbrido</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Material</label>
                            <select name="areas[0][material]" class="form-control" @change="toggleOtroMaterial(index)" required>
                                <option value="">Seleccione</option>
                                <option value="cuari x lame">cuari x lame</option>
                                <option value="cuari x lame – fortuna">cuari x lame – fortuna</option>
                                <option value="manicore">manicore</option>
                                <option value="taisha">taisha</option>
                                <option value="amazon">amazon</option>
                                <option value="unipalma">unipalma</option>
                                <option value="deli x lame">deli x lame</option>
                                <option value="deli x yangambi">deli x yangambi</option>
                                <option value="kigoma">kigoma</option>
                                <option value=" # s"> # s</option>
                                <option value="# pc"># pc</option>
                                <option value="# c"># c</option>
                                <option value="paraiso">paraiso</option>
                                <option value="otro">otro</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Año de Siembra</label>
                            <input type="text" name="areas[0][anio_siembra]" class="form-control" required maxlength="4" placeholder="Ej: 2018">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Estado del Área</label>
                            <select name="areas[0][estado]" class="form-select select-estado" required>
                                <option value="">-- Seleccionar Estado --</option>
                                <option value="desarrollo">Desarrollo</option>
                                <option value="produccion">Producción</option>
                            </select>
                        </div>

                        <div class="col-md-8 campo-desarrollo d-none">
                            <div class="row">
                                <div class="col-md-6">
                                    <label class="form-label">Área Palmas Desarrollo (Ha)</label>
                                    <input type="number" step="0.01" name="areas[0][area_palmas_desarrollo_hectareas]" class="form-control input-desarrollo" placeholder="Hectáreas">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Número Palmas Desarrollo</label>
                                    <input type="number" name="areas[0][numero_palmas_desarrollo]" class="form-control input-desarrollo" placeholder="Cantidad plantas">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-8 campo-produccion d-none">
                            <div class="row">
                                <div class="col-md-6">
                                    <label class="form-label">Área Palmas Producción (Ha)</label>
                                    <input type="number" step="0.01" name="areas[0][area_palmas_produccion_hectareas]" class="form-control input-produccion" placeholder="Hectáreas">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Número Palmas Producción</label>
                                    <input type="number" name="areas[0][numero_palmas_produccion]" class="form-control input-produccion" placeholder="Cantidad plantas">
                                </div>
                            </div>
                        </div>

                        <div class="col-12 mt-3 pt-3 border-top">
                            <div class="form-check form-switch mb-2">
                                <input class="form-check-input check-plantis" type="checkbox" name="areas[0][aplica_orden_plantis]" value="1" id="plantis-0">
                                <label class="form-check-label fw-bold text-success" for="plantis-0">¿Aplica Orden Plantis en esta variedad?</label>
                            </div>
                            
                            <div class="row g-3 campo-plantis-box d-none">
                                <div class="col-md-4">
                                    <label class="form-label">Número de Orden Plantis</label>
                                    <input type="text" name="areas[0][orden_plantis_numero]" class="form-control input-plantis" placeholder="Ej: ORD-99">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Número de Plantas Plantis</label>
                                    <input type="number" name="areas[0][numero_plantas_orden_plantis]" class="form-control input-plantis" placeholder="Cantidad">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Estado Orden Plantis</label>
                                    <select name="areas[0][estado_oren_plantis]" class="form-select input-plantis">
                                        <option value="">-- Seleccionar Estado --</option>
                                        <option value="desarrollo">Desarrollo</option>
                                        <option value="produccion">Producción</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
            <a href="{{ route('lotes.create', ['visita_id' => $visita->id]) }}" class="btn btn-light border px-4 fw-bold">
                <i class="fas fa-arrow-left me-2"></i> Cambiar Lote
            </a>
            <button type="submit" class="btn btn-warning btn-lg px-5 fw-bold text-dark border-dark shadow">
                GUARDAR ÁREAS Y CONTINUAR <i class="fas fa-chevron-right ms-2"></i>
            </button>
        </div>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    let areaIndex = 1;

    // Asegurar un estado limpio inicial en la primera tarjeta de áreas [0]
    // Quitamos los required nativos de los bloques condicionales para evitar bloqueos del navegador
    $('.area-card').first().find('.input-desarrollo, .input-produccion, .input-plantis').prop('required', false);

    // 1. Añadir nuevo formulario de área dinámico
    $('#btn-add-area').click(function() {
        // Clonar la primera tarjeta de área usando su clase real (.area-card)
        let newCard = $('#areas-container .area-card').first().clone();
        
        // Actualizar los atributos de índice y encabezados visuales
        newCard.attr('data-index', areaIndex);
        newCard.find('.card-header-custom span').html(`<i class="fas fa-folder me-2"></i>Área #${areaIndex + 1}`);
        
        // Habilitar y mostrar botón de eliminar en las tarjetas clonadas
        newCard.find('.btn-remove-area').removeClass('d-none');

        // Renombrar inputs de manera secuencial para el Request de Laravel
        newCard.find('input, select').each(function() {
            let name = $(this).attr('name');
            if(name) {
                let newName = name.replace(/\[\d+\]/, '[' + areaIndex + ']');
                $(this).attr('name', newName);
            }
            
            // Limpiar valores clonados para que el nuevo formulario aparezca vacío
            if($(this).is(':checkbox')) {
                $(this).prop('checked', false).attr('id', `plantis-${areaIndex}`);
                newCard.find('label[for^="plantis-"]').attr('for', `plantis-${areaIndex}`);
            } else {
                $(this).val('');
            }
            
            // Forzar a false cualquier required heredado en el clonado
            $(this).prop('required', false);
        });

        // Asegurar que únicamente los campos estructurales base sean obligatorios en el clon
        newCard.find('input[name*="[variedad]"]').prop('required', true);
        newCard.find('input[name*="[material]"]').prop('required', true);
        newCard.find('input[name*="[anio_siembra]"]').prop('required', true);
        newCard.find('.select-estado').prop('required', true);

        // Ocultar bloques condicionales por defecto en el nuevo clon
        newCard.find('.campo-desarrollo, .campo-produccion, .campo-plantis-box').addClass('d-none');

        // Inyectar al contenedor con una animación suave
        newCard.hide().appendTo('#areas-container').fadeIn(300);
        areaIndex++;
    });

    // 2. Eliminar tarjeta de área
    $(document).on('click', '.btn-remove-area', function() {
        $(this).closest('.area-card').fadeOut(300, function() {
            $(this).remove();
            reindexarTarjetas();
        });
    });

    // 3. Manejo dinámico del Estado (Desarrollo vs Producción)
    $(document).on('change', '.select-estado', function() {
        let card = $(this).closest('.area-card');
        let estado = $(this).val();

        if (estado === 'desarrollo') {
            card.find('.campo-desarrollo').removeClass('d-none');
            card.find('.campo-produccion').addClass('d-none');
            card.find('.input-desarrollo').prop('required', true);
            card.find('.input-produccion').prop('required', false).val('');
        } else if (estado === 'produccion') {
            card.find('.campo-produccion').removeClass('d-none');
            card.find('.campo-desarrollo').addClass('d-none');
            card.find('.input-produccion').prop('required', true);
            card.find('.input-desarrollo').prop('required', false).val('');
        } else {
            card.find('.campo-desarrollo, .campo-produccion').addClass('d-none');
            card.find('.input-desarrollo, .input-produccion').prop('required', false).val('');
        }
    });

    // 4. Manejo dinámico del Switch Orden Plantis
    $(document).on('change', '.check-plantis', function() {
        let card = $(this).closest('.area-card');
        let box = card.find('.campo-plantis-box');
        
        if ($(this).is(':checked')) {
            box.removeClass('d-none');
            box.find('.input-plantis').prop('required', true);
        } else {
            box.addClass('d-none');
            box.find('.input-plantis').prop('required', false).val('');
        }
    });

    // Función auxiliar para mantener los índices ordenados de forma consecutiva (0, 1, 2...)
    function reindexarTarjetas() {
        areaIndex = 0;
        $('#areas-container .area-card').each(function() {
            $(this).attr('data-index', areaIndex);
            $(this).find('.card-header-custom span').html(`<i class="fas fa-folder me-2"></i>Área #${areaIndex + 1}`);
            
            $(this).find('input, select').each(function() {
                let name = $(this).attr('name');
                if(name) {
                    let newName = name.replace(/\[\d+\]/, '[' + areaIndex + ']');
                    $(this).attr('name', newName);
                }
                if($(this).is(':checkbox')) {
                    $(this).attr('id', `plantis-${areaIndex}`);
                    $(this).siblings('label').attr('for', `plantis-${areaIndex}`);
                }
            });
            areaIndex++;
        });
    }

    // 5. Validador Técnico e Institucional (Controla la consistencia antes del Submit)
    $('#areas-form').on('submit', function(e) {
        let isValid = true;
        let errors = [];

        $('#areas-container .area-card').each(function(idx) {
            let card = $(this);
            let estado = card.find('.select-estado').val();
            let anio = card.find('input[name*="[anio_siembra]"]').val();
            let aplicaPlantis = card.find('.check-plantis').is(':checked');

            // Validar año de siembra
            if(!/^\d{4}$/.test(anio)) {
                isValid = false;
                errors.push(`Área #${idx + 1}: El año de siembra debe ser un número de 4 dígitos.`);
            }

            // Validar selección de estado principal
            if(!estado) {
                isValid = false;
                errors.push(`Área #${idx + 1}: Debe seleccionar el estado (Desarrollo/Producción).`);
            }

            // Validar campos según estado seleccionado
            if (estado === 'desarrollo') {
                let areaDes = card.find('input[name*="[area_palmas_desarrollo_hectareas]"]').val();
                let numDes = card.find('input[name*="[numero_palmas_desarrollo]"]').val();
                if (!areaDes || areaDes <= 0 || !numDes || numDes <= 0) {
                    isValid = false;
                    errors.push(`Área #${idx + 1}: Ingrese valores válidos de Hectáreas y Palmas para el estado de Desarrollo.`);
                }
            } else if (estado === 'produccion') {
                let areaProd = card.find('input[name*="[area_palmas_produccion_hectareas]"]').val();
                let numProd = card.find('input[name*="[numero_palmas_produccion]"]').val();
                if (!areaProd || areaProd <= 0 || !numProd || numProd <= 0) {
                    isValid = false;
                    errors.push(`Área #${idx + 1}: Ingrese valores válidos de Hectáreas y Palmas para el estado de Producción.`);
                }
            }

            // Validar sección de Orden Plantis únicamente si el switch está encendido
            if (aplicaPlantis) {
                let ordenNum = card.find('input[name*="[orden_plantis_numero]"]').val();
                let plantasPlantis = card.find('input[name*="[numero_plantas_orden_plantis]"]').val();
                let estadoPlantis = card.find('select[name*="[estado_oren_plantis]"]').val();

                if (!ordenNum || !plantasPlantis || plantasPlantis <= 0 || !estadoPlantis) {
                    isValid = false;
                    errors.push(`Área #${idx + 1}: Activó Orden Plantis, debe completar el número de orden, cantidad de plantas y su estado.`);
                }
            }
        });

        if(!isValid) {
            e.preventDefault(); // Cancela el submit nativo si hay discrepancias técnicas
            alert("❌ Por favor complete los campos obligatorios:\n\n" + errors.join("\n"));
        }
    });
});
</script>
@endsection