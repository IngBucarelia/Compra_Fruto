@extends('layouts.app')

@section('content')
@php
    // Definición de las opciones para poder mostrarlas en el detalle
    $criteriosConfig = [
        'polinizacion' => [1 => 'Realiza apertura de bráctea mayor al 80%', 2 => 'Se evidencian racimos conformación >70%', 3 => 'Lleva registro de campo'],
        'limpieza_calle' => [1 => 'Realiza corte de malezas', 2 => 'Ancho adecuado para labores', 3 => 'Alto de cobertura no supera 20 cm'],
        'limpieza_plato' => [1 => 'Platos ancho adecuado (1,5-2m)', 2 => 'Libre de hojas y residuos', 3 => 'Se realiza recolección de pepa'],
        'poda' => [1 => 'Corte a < 4cm del estípite', 2 => 'Cantidad adecuada de hojas', 3 => 'Mínimo 36 hojas funcionales'],
        'fertilizacion' => [1 => 'Cuenta con plan de fertilización', 2 => 'Realiza aplicación de enmiendas', 3 => 'Aplicación correcta', 4 => 'Lleva registros'],
        'ubicacion_tusa_fibra' => [1 => 'Lleva registros', 2 => 'Aplicación alrededor del plato', 3 => 'Distribución uniforme'],
        'ubicacion_hoja' => [1 => 'Aprovechamiento materia orgánica', 2 => 'Ubicada en palera', 3 => 'Realiza cortes adecuados'],
        'plantas_nectariferas' => [1 => 'Cuenta con área de producción', 2 => 'Plantas establecidas', 3 => 'Realiza mantenimiento'],
        'cobertura' => [1 => 'Cobertura establecida en calle/palera', 2 => 'Solo en calle palera', 3 => 'No cuenta con cobertura'],
        'labor_cosecha' => [1 => 'Diligencia registros', 2 => 'Corte adecuado de hojas', 3 => 'Dispone hojas adecuadamente', 4 => 'Recolección de pepa', 5 => 'Recolección de todos los racimos'],
        'recoleccion_fruta' => [1 => 'Mismo día (100%)', 2 => '1 a 2 días después (50%)', 3 => '3 o más días (0%)'],
        'drenajes' => [1 => 'Cuenta con sistema de drenajes', 2 => 'Realiza mantenimiento', 3 => 'Cuenta con paso mular']
    ];
@endphp
<style>
    :root {
        --primary-corporate: #1e4620; /* Verde institucional profundo */
        --accent-success: #2e7d32;    /* Verde éxito corporativo */
        --neutral-dark: #2c3e50;      /* Gris oscuro para textos principales */
        --neutral-light: #f8f9fa;     /* Fondo gris ultra claro */
        --border-color: #e9ecef;      /* Bordes suaves */
    }

    body {
        background-color: #f4f6f9;
        color: var(--neutral-dark);
    }

    .main-dashboard-container {
        max-width: 1100px !important;
        margin: 30px auto;
        padding: 0 15px;
    }

    /* Encabezado Principal */
    .view-header-card {
        background: linear-gradient(135deg, var(--primary-corporate) 0%, #2c5e2e 100%);
        border-radius: 12px;
        padding: 30px;
        color: #ffffff;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        margin-bottom: 25px;
    }

    .view-header-card h3 {
        font-size: 22px;
        font-weight: 700;
        letter-spacing: -0.5px;
        margin-bottom: 12px;
    }

    .view-header-card h4 {
        font-size: 15px;
        font-weight: 400;
        opacity: 0.9;
        line-height: 1.5;
    }

    .view-header-card h4 span {
        font-weight: 600;
        color: #e8f5e9;
    }

    /* Rediseño Completo de Acordeones */
    .accordion-modern .accordion-item {
        border: 1px solid var(--border-color) !important;
        border-radius: 10px !important;
        margin-bottom: 15px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.02);
        overflow: hidden;
        background-color: #ffffff;
    }

    .accordion-modern .accordion-button {
        background-color: #ffffff !important;
        color: var(--neutral-dark) !important;
        font-weight: 600;
        font-size: 15px;
        padding: 18px 22px;
        border: none !important;
        box-shadow: none !important;
    }

    .accordion-modern .accordion-button:not(.collapsed) {
        background-color: #f1f8e9 !important;
        color: var(--primary-corporate) !important;
        border-bottom: 1px solid var(--border-color) !important;
    }

    .accordion-modern .accordion-button::after {
        filter: brightness(0.2);
    }

    .accordion-modern .accordion-body {
        background-color: #ffffff !important;
        padding: 25px;
        color: #4a5568;
    }

    /* Tarjetas de Datos Internas */
    .corporate-card {
        background-color: var(--neutral-light);
        border: 1px solid var(--border-color);
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 20px;
    }

    .corporate-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 12px 25px;
    }

    .corporate-list li {
        padding: 6px 0;
        border-bottom: 1px solid #edf2f7;
        font-size: 14px;
    }

    .corporate-list li strong {
        color: #718096;
        font-weight: 500;
    }

    /* Tablas Ejecutivas */
    .table-modern {
        font-size: 14px;
        border-color: var(--border-color);
    }

    .table-modern thead {
        background-color: #f1f3f5;
        color: var(--neutral-dark);
        font-weight: 600;
    }

    /* Firmas y Evidencias */
    .firma-box img {
        max-height: 120px;
        border: 1px solid var(--border-color);
        border-radius: 6px;
        background-color: #fff;
        padding: 5px;
    }

    .evidence-card {
        transition: transform 0.2s;
        border: 1px solid var(--border-color) !important;
    }
    
    .evidence-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.05) !important;
    }
</style>

<div class="main-dashboard-container">
    
    <div class="view-header-card">
        <h3><i class="fas fa-file-alt me-2"></i> Reporte Técnico: Detalle Completo de Visita</h3>
        <h4>
            <i class="fas fa-calendar-alt me-1"></i> <strong>Fecha:</strong> {{ $visita->fecha }} &nbsp;|&nbsp; 
            <i class="fas fa-user-tie me-1"></i> <strong>Proveedor:</strong> <span>{{ $visita->proveedor->proveedor_nombre }}</span> &nbsp;|&nbsp; 
            <i class="fas fa-store-alt me-1"></i> <strong>Plantación:</strong> <span>{{ $visita->plantacion->nombre ?? 'Sin nombre de plantación' }}</span>
        </h4>
    </div>
    
    <div class="accordion accordion-modern" id="acordeonDetalleVisita">

        {{-- 1. SECCIÓN ÁREAS / LOTES --}}
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingAreas">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseAreas" aria-expanded="true">
                    <i class="fas fa-map-marked-alt text-success me-2"></i> Áreas Registradas y Datos de Lotes
                </button>
            </h2>
            <div id="collapseAreas" class="accordion-collapse collapse show" data-bs-parent="#acordeonDetalleVisita">
                <div class="accordion-body">
                    @if ($visita->areas->count() > 0)
                        @foreach ($visita->areas as $area)
                            <div class="corporate-card mb-4">
                                
                                {{-- Bloque del Lote Relacionado --}}
                                @if($area->lote)
                                    <div class="card border-0 shadow-sm mb-4 bg-white">
                                        <div class="card-header bg-light d-flex justify-content-between align-items-center py-3 border-bottom">
                                            <h6 class="mb-0 text-dark font-weight-bold">
                                                <i class="fas fa-tree text-success me-1"></i> Lote: <strong>{{ $area->lote->nombre }}</strong>
                                            </h6>
                                            <span class="badge bg-secondary">Plantación ID: {{ $area->lote->plantacion_id }}</span>
                                        </div>
                                        <div class="card-body p-3">
                                            <div class="row text-center">
                                                <div class="col-md-4 border-end">
                                                    <span class="text-muted small d-block text-uppercase fw-bold" style="font-size: 11px;">Área Total</span>
                                                    <span class="h5 m-0 fw-bold text-dark">{{ $area->lote->area_total ?? '0' }} ha</span>
                                                </div>
                                                <div class="col-md-4 border-end">
                                                    <span class="text-muted small d-block text-uppercase fw-bold" style="font-size: 11px;">Ciclos de Cosecha</span>
                                                    <span class="h5 m-0 fw-bold text-dark">{{ $area->lote->ciclos_cosecha ?? 'N/A' }}</span>
                                                </div>
                                                <div class="col-md-4">
                                                    <span class="text-muted small d-block text-uppercase fw-bold" style="font-size: 11px;">Producción Mensual</span>
                                                    <span class="h5 m-0 fw-bold text-dark">{{ $area->lote->produccion_mensual ?? '0' }}</span>
                                                </div>
                                            </div>

                                            <div class="dropdown-divider my-3"></div>
                                            <span class="text-muted small fw-bold text-uppercase d-block mb-2">Resumen de Totales Acumulados</span>
                                            
                                            <div class="row g-2 text-center" style="font-size: 13px;">
                                                <div class="col-md-3 col-6">
                                                    <div class="p-2 border rounded bg-light">
                                                        <span class="text-muted d-block">Hectareas Producción</span>
                                                        <strong class="text-success">{{ $area->lote->ha_produccion_total ?? 0 }} ha</strong>
                                                    </div>
                                                </div>
                                                <div class="col-md-3 col-6">
                                                    <div class="p-2 border rounded bg-light">
                                                        <span class="text-muted d-block">Hectareas Desarrollo</span>
                                                        <strong class="text-warning">{{ $area->lote->ha_desarrollo_total ?? 0 }} ha</strong>
                                                    </div>
                                                </div>
                                                <div class="col-md-3 col-6">
                                                    <div class="p-2 border rounded bg-light">
                                                        <span class="text-muted d-block">Palmas Producción</span>
                                                        <strong class="text-success">{{ number_format($area->lote->palmas_produccion_total ?? 0) }}</strong>
                                                    </div>
                                                </div>
                                                <div class="col-md-3 col-6">
                                                    <div class="p-2 border rounded bg-light">
                                                        <span class="text-muted d-block">Palmas Desarrollo</span>
                                                        <strong class="text-warning">{{ number_format($area->lote->palmas_desarrollo_total ?? 0) }}</strong>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="alert alert-light border text-muted small d-flex align-items-center mb-3" role="alert">
                                        <i class="fas fa-exclamation-triangle text-warning me-2"></i> Esta área no cuenta con un registro de lote vinculado en la base de datos.
                                    </div>
                                @endif

                                {{-- Lista de Atributos del Área --}}
                                <ul class="corporate-list">
                                    <li><strong>Material:</strong> {{ $area->material }}</li>
                                    <li><strong>Estado:</strong> {{ $area->estado }}</li>
                                    <li><strong>Año siembra:</strong> {{ $area->anio_siembra }}</li>
                                    <li><strong>Estado Underplanting:</strong> {{ $area->estado_orden_plantis }}</li>
                                    <li><strong>Área desarrollo palmas:</strong> {{ $area->area_palmas_desarrollo_hectareas }} ha</li>
                                    <li><strong>Número palmas desarrollo.:</strong> {{ $area->numero_palmas_desarrollo }}</li>
                                    <li><strong>Área producción palmas:</strong> {{ $area->area_palmas_produccion_hectareas }} ha</li>
                                    <li><strong>Número palmas producción.:</strong> {{ $area->numero_palmas_produccion }}</li>
                                    <li><strong>Aplica Underplanting:</strong> {{ $area->aplica_orden_plantis ? 'Sí' : 'No' }}</li>
                                    <li><strong>Plantas Underplanting:</strong> {{ $area->numero_plantas_orden_plantis }}</li>
                                </ul>

                                <div class="d-flex justify-content-end mt-3 border-top pt-2">
                                    <a href="{{ route('areas.edit', $area->id) }}" class="btn btn-outline-secondary btn-sm">
                                        <i class="fas fa-edit me-1"></i> Editar Área
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <p class="text-muted m-0">No se ha registrado información de áreas en esta visita.</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- 2. SECCIÓN FERTILIZACIONES --}}
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingFert">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFert">
                    <i class="fas fa-vial text-success me-2"></i> Historial de Fertilizaciones
                </button>
            </h2>
            <div id="collapseFert" class="accordion-collapse collapse" data-bs-parent="#acordeonDetalleVisita">
                <div class="accordion-body">
                    @if ($visita->fertilizaciones->count())
                        @foreach ($visita->fertilizaciones as $fertilizacion)
                            <div class="p-3 mb-3 bg-light rounded border">
                                <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap">
                                    <h6 class="text-dark font-weight-bold m-0">
                                        <i class="fas fa-map-marker-alt text-secondary me-1"></i> Lote: 
                                        <span class="text-success">{{ $fertilizacion->area->material ?? $fertilizacion->lote->material ?? 'No asignado' }}</span>
                                    </span>
                                    <small class="text-muted"><strong>Fecha Diagnóstico:</strong> {{ $fertilizacion->fecha_fertilizacion }}</small>
                                </div>
                                
                                <div class="table-responsive bg-white rounded border">
                                    <table class="table table-modern table-striped table-hover mb-0">
                                        <thead>
                                            <tr>
                                                <th>Fertilizante</th>
                                                <th class="text-center">Cantidad (kg)</th>
                                                <th>Fecha de Aplicación en Campo</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($fertilizacion->fertilizantes as $fertilizante)
                                                <tr>
                                                    <td class="fw-500">{{ ucfirst($fertilizante->fertilizante) }}</td>
                                                    <td class="text-center fw-bold text-secondary">{{ number_format($fertilizante->cantidad, 2) }}</td>
                                                    <td>{{ $fertilizante->fecha_aplicacion ? \Carbon\Carbon::parse($fertilizante->fecha_aplicacion)->format('d/m/Y') : 'N/A' }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <div class="d-flex justify-content-end mt-2">
                                    <a href="{{ route('fertilizaciones.edit', $fertilizacion->id) }}" class="btn btn-link btn-sm text-secondary text-decoration-none">
                                        <i class="fas fa-pencil-alt me-1"></i> Editar registro
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <p class="text-muted m-0">No hay fertilizaciones registradas.</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- 3. SECCIÓN POLINIZACIONES --}}
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingPol">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePol">
                    <i class="fas fa-seedling text-success me-2"></i> Monitoreo de Polinizaciones
                </button>
            </h2>
            <div id="collapsePol" class="accordion-collapse collapse" data-bs-parent="#acordeonDetalleVisita">
                <div class="accordion-body">
                    @if ($visita->polinizaciones->count())
                        <div class="table-responsive bg-white rounded border">
                            <table class="table table-modern table-striped table-hover mb-0">
                                <thead class="table-dark" style="background-color: var(--neutral-dark);">
                                    <tr>
                                        <th>Lote / Material</th>
                                        <th>Fecha</th>
                                        <th class="text-center">N° Pases</th>
                                        <th class="text-center">Ciclos Ronda</th>
                                        <th>ANA</th>
                                        <th class="text-center">Talco</th>
                                        <th class="text-center">Gestión</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($visita->polinizaciones as $poli)
                                        <tr>
                                            <td class="fw-bold text-success">{{ $poli->area->material ?? $poli->lote->material ?? 'N/A' }}</td>
                                            <td>{{ \Carbon\Carbon::parse($poli->fecha)->format('d/m/Y') }}</td>
                                            <td class="text-center">{{ $poli->n_pases }}</td>
                                            <td class="text-center">{{ $poli->ciclos_ronda }}</td>
                                            <td>{{ $poli->ana }} <small class="text-muted">({{ $poli->tipo_ana }})</small></td>
                                            <td class="text-center">{{ $poli->talco }}</td>
                                            <td class="text-center">
                                                <a href="{{ route('polinizaciones.edit', $poli->id) }}" class="btn btn-sm btn-outline-secondary py-0">
                                                    Editar
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted m-0">No hay polinizaciones registradas en este informe.</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- 4. SECCIÓN SANIDAD --}}
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingSanidad">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSanidad">
                    <i class="fas fa-flask text-success me-2"></i> Registro Sanitario (Plagas y Enfermedades)
                </button>
            </h2>
            <div id="collapseSanidad" class="accordion-collapse collapse" data-bs-parent="#acordeonDetalleVisita">
                <div class="accordion-body">
                    @if ($visita->sanidades->count() > 0)
                        @foreach ($visita->sanidades as $sanidad)
                            <div class="p-3 mb-4 border rounded bg-white shadow-sm">
                                <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
                                    <h6 class="font-weight-bold text-dark m-0">
                                        Evaluación Fitosanitaria #{{ $loop->index + 1 }} &nbsp;|&nbsp; 
                                        <span class="text-success"><i class="fas fa-map-marker-alt"></i> Lote: {{ $sanidad->area->material ?? $sanidad->lote->material ?? 'N/A' }}</span>
                                    </h6>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <span class="text-muted small d-block fw-bold text-uppercase mb-1">Enfermedades Detectadas</span>
                                        @if ($sanidad->enfermedades && $sanidad->enfermedades->count())
                                            <ul class="list-group list-group-flush border rounded bg-light p-2">
                                                @foreach ($sanidad->enfermedades as $enf)
                                                    <li class="d-flex justify-content-between small py-1 bg-transparent">
                                                        <span>• {{ $enf->nombre_enfermedad }}</span>
                                                        <span class="badge bg-danger text-white">{{ $enf->estado ?? '-' }}% Incidencia</span>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @else
                                            <small class="text-muted d-block p-2 bg-light rounded border border-dashed">Sin registro de enfermedades dinámicas.</small>
                                        @endif
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <span class="text-muted small d-block fw-bold text-uppercase mb-1">Plagas Detectadas</span>
                                        @if ($sanidad->plagas && $sanidad->plagas->count())
                                            <ul class="list-group list-group-flush border rounded bg-light p-2">
                                                @foreach ($sanidad->plagas as $pla)
                                                    <li class="small py-1 bg-transparent border-0">
                                                        <strong>• {{ $pla->nombre_plaga }}</strong> 
                                                        <span class="text-secondary">| Estado: {{ $pla->estado ?? '-' }} | Instar: {{ $pla->instar ?? '-' }}</span>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @else
                                            <small class="text-muted d-block p-2 bg-light rounded border border-dashed">Sin registro de plagas dinámicas.</small>
                                        @endif
                                    </div>
                                </div>

                                {{-- Campos Legacy Controlados --}}
                                @php
                                    $legacyEnfermedades = [
                                        'opsophanes' => 'Opsophanes', 'pudricion_cogollo' => 'Pudrición del cogollo',
                                        'raspador' => 'Raspador', 'palmarum' => 'Palmarum', 'strategus' => 'Strategus',
                                        'leptopharsa' => 'Leptopharsa', 'pestalotiopsis' => 'Pestalotiopsis',
                                        'pudricion_basal' => 'Pudrición basal', 'pudricion_estipe' => 'Pudrición estipe',
                                    ];
                                @endphp
                                @if (collect($legacyEnfermedades)->some(fn($_, $key) => $sanidad->$key) || $sanidad->plaga)
                                    <div class="bg-light p-2 rounded mb-3 border border-warning-subtle">
                                        <span class="text-warning-emphasis small fw-bold text-uppercase d-block mb-1" style="font-size: 11px;">Historial Clínico / Datos Legacy</span>
                                        <ul class="list-unstyled row m-0 small text-dark">
                                            @foreach ($legacyEnfermedades as $field => $label)
                                                @if ($sanidad->$field) 
                                                    <li class="col-md-4 py-1">
                                                        @if (is_array($sanidad->$field) || is_object($sanidad->$field))
                                                            <span class="text-danger">⚠️ {{ $label }} (Estructura Mutada)</span>
                                                        @else
                                                            {{ $label }}: <strong class="text-danger">{{ $sanidad->$field }}%</strong>
                                                        @endif
                                                    </li>
                                                @endif
                                            @endforeach

                                            @if ($sanidad->plaga)
                                                <li class="col-md-12 mt-1 pt-1 border-top border-light">
                                                    @if (is_array($sanidad->plaga) || is_object($sanidad->plaga))
                                                        <span class="text-danger">⚠️ Plaga Histórica (Estructura Mutada)</span>
                                                    @else
                                                        <strong>Plaga:</strong> {{ $sanidad->plaga }} @if($sanidad->estado_plaga && !is_array($sanidad->estado_plaga) && !is_object($sanidad->estado_plaga)) <span class="text-muted">({{ $sanidad->estado_plaga }})</span> @endif
                                                    @endif
                                                </li>
                                            @endif
                                        </ul>
                                    </div>
                                @endif

                                <div class="row small mt-2">
                                    <div class="col-md-6"><strong>Otros Hallazgos:</strong> {{ $sanidad->otros ?? '-' }}</div>
                                    <div class="col-md-6"><strong>Censo Enfermedades:</strong> {{ $sanidad->censo_enfermedades ? 'Sí' : 'No' }}</div>
                                    <div class="col-md-6 mt-1"><strong>Ciclos Lectura Enfermedades:</strong> {{ $sanidad->ciclos_lectura_enfermedades ?? '-' }}</div>
                                    <div class="col-md-6 mt-1"><strong>Ciclos Lectura Plagas:</strong> {{ $sanidad->ciclos_lectura_plagas ?? '-' }}</div>
                                    <div class="col-12 mt-2">
                                        <div class="p-2 border rounded bg-light text-muted">
                                            <strong>Observaciones Técnicas:</strong> {{ $sanidad->observaciones ?? 'Sin anotaciones' }}
                                        </div>
                                    </div>
                                </div>

                                @if ($sanidad->trampas->count() > 0)
                                    <h6 class="mt-3 text-secondary font-weight-bold" style="font-size: 13px;">Captura en Trampas de Palmarum</h6>
                                    <div class="row g-2 text-center">
                                        @foreach ($sanidad->trampas as $trampa)
                                            <div class="col-md-4">
                                                <div class="p-2 border rounded bg-light text-dark text-start" style="font-size:12px;">
                                                    <div><strong>Ciclos:</strong> {{ $trampa->ciclos ?? '-' }}</div>
                                                    <div><strong>Machos:</strong> {{ $trampa->machos_capturados ?? '0' }} | <strong>Hembras:</strong> {{ $trampa->hembras_capturadas ?? '0' }}</div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif

                                <div class="d-flex justify-content-end mt-3 pt-2 border-top">
                                    <a href="{{ route('sanidades.edit', $sanidad->id) }}" class="btn btn-outline-secondary btn-sm">✏️ Editar Sanidad</a>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <p class="text-muted m-0">No se detectaron alertas sanitarias en la visita.</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- 5. SECCIÓN SUELO --}}
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingSuelo">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSuelo">
                    <i class="fas fa-vial text-success me-2"></i> Análisis de Suelo y Foliar
                </button>
            </h2>
            <div id="collapseSuelo" class="accordion-collapse collapse" data-bs-parent="#acordeonDetalleVisita">
                <div class="accordion-body">
                    @if ($visita->suelo)
                        <div class="corporate-card mb-0">
                            <ul class="corporate-list">
                                <li><strong>Análisis Foliar Ejecutado:</strong> {{ ucfirst($visita->suelo->analisis_foliar) }}</li>
                                <li><strong>Análisis de Suelo Realizado:</strong> {{ ucfirst($visita->suelo->analisis_suelo) }}</li>
                                <li><strong>Clasificación / Tipo de Suelo:</strong> {{ ucfirst($visita->suelo->tipo_suelo) }}</li>
                            </ul>
                            <div class="d-flex justify-content-end mt-3 border-top pt-2">
                                <a href="{{ route('suelo.edit', $visita->suelo->id) }}" class="btn btn-outline-secondary btn-sm">
                                    <i class="fas fa-edit me-1"></i> Editar Análisis
                                </a>
                            </div>
                        </div>
                    @else
                        <p class="text-muted m-0">No se ha cargado análisis de suelo en esta visita.</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- 6. SECCIÓN LABORES DE CULTIVO --}}
<div class="accordion-item">
    <h2 class="accordion-header" id="headingLabores">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseLabores">
            <i class="fas fa-tools text-success me-2"></i> Evaluación de Labores de Cultivo
        </button>
    </h2>
    <div id="collapseLabores" class="accordion-collapse collapse" data-bs-parent="#acordeonDetalleVisita">
        <div class="accordion-body">
            @php
                $laboresList = $visita->laboresCultivo;
                $laboresLabels = [
                    'polinizacion' => 'Polinización', 'limpieza_calle' => 'Limpieza de calle',
                    'limpieza_plato' => 'Limpieza de plato', 'poda' => 'Poda',
                    'fertilizacion' => 'Fertilización', 'ubicacion_tusa_fibra' => 'Ubicación tusa/fibra',
                    'ubicacion_hoja' => 'Ubicación de la hoja', 'plantas_nectariferas' => 'Plantas nectaríferas',
                    'cobertura' => 'Cobertura', 'labor_cosecha' => 'Labor cosecha',
                ];

                // CONFIGURACIÓN DE TEXTOS (Asegúrate que los índices coincidan con tu formulario)
                $criteriosConfig = [
                    'polinizacion' => [1 => 'Apertura bráctea >80%', 2 => 'Racimos conformación >70%', 3 => 'Registro de campo'],
                    'limpieza_calle' => [1 => 'Corte de malezas', 2 => 'Ancho adecuado', 3 => 'Cobertura <20cm'],
                    'limpieza_plato' => [1 => 'Plato 1.5-2m', 2 => 'Libre residuos', 3 => 'Recolección pepa'],
                    'poda' => [1 => 'Corte <4cm', 2 => 'Cantidad adecuada hojas', 3 => 'Mínimo 36 hojas'],
                    'fertilizacion' => [1 => 'Plan fertilización', 2 => 'Aplicación enmiendas', 3 => 'Aplicación correcta', 4 => 'Registro'],
                    'ubicacion_tusa_fibra' => [1 => 'Registros', 2 => 'Alrededor plato', 3 => 'Distribución uniforme'],
                    'ubicacion_hoja' => [1 => 'Materia orgánica', 2 => 'En palera', 3 => 'Cortes adecuados'],
                    'plantas_nectariferas' => [1 => 'Área producción', 2 => 'Plantas establecidas', 3 => 'Mantenimiento'],
                    'cobertura' => [1 => 'Cobertura establecida', 2 => 'Solo calle palera', 3 => 'Sin cobertura'],
                    'labor_cosecha' => [1 => 'Registros', 2 => 'Corte hojas', 3 => 'Disposición hojas', 4 => 'Recolección pepa', 5 => 'Recolección total'],
                    'recoleccion_fruta' => [1 => 'Mismo día', 2 => '1-2 días', 3 => '3+ días'],
                    'drenajes' => [1 => 'Sistema drenajes', 2 => 'Mantenimiento', 3 => 'Paso mular'],
                ];
            @endphp

            @if ($laboresList->count() > 0)
                <div class="accordion accordion-modern" id="subAccordionLabores">
                    @foreach ($laboresList as $index => $laborEntry)
                        @php $loteObjeto = $laborEntry->lote; @endphp
                        <div class="accordion-item">
                            <h3 class="accordion-header" id="headingLaborReg{{ $laborEntry->id }}">
                                <button class="accordion-button collapsed d-flex justify-content-between align-items-center" type="button" data-bs-toggle="collapse" data-bs-target="#collapseLaborReg{{ $laborEntry->id }}">
                                    <div class="w-100 d-md-flex justify-content-between me-3 align-items-center">
                                        <div>
                                            <span class="badge bg-secondary me-2">Registro #{{ $index + 1 }}</span>
                                            <span class="badge bg-success me-2"><i class="fas fa-tree"></i> Lote: {{ $loteObjeto->nombre ?? 'N/A' }}</span>
                                            <span class="text-dark small"><strong>Planta:</strong> {{ ucfirst($laborEntry->tipo_planta ?? 'N/A') }}</span>
                                        </div>
                                        <small class="text-muted mt-1 mt-md-0 d-block"><i class="fas fa-map-marker-alt"></i> {{ Str::limit($laborEntry->lugar_ubicacion_hoja ?? 'Sin ubicación', 30) }}</small>
                                    </div>
                                </button>
                            </h3>
                            <div id="collapseLaborReg{{ $laborEntry->id }}" class="accordion-collapse collapse" data-bs-parent="#subAccordionLabores">
                                <div class="accordion-body bg-light-subtle">
                                    <div class="row g-2">
                                        @foreach ($laboresLabels as $campo => $label)
                                            <div class="col-sm-12 col-md-6 col-lg-4">
                                                <div class="p-3 bg-white rounded border mb-2 h-100">
                                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                                        <span class="text-secondary fw-bold small">{{ $label }}</span>
                                                        <span class="badge {{ ($laborEntry->$campo ?? 0) > 0 ? 'bg-success' : 'bg-light text-dark border' }}">
                                                            {{ number_format($laborEntry->$campo ?? 0, 2) }}%
                                                        </span>
                                                    </div>
                                                    <ul class="list-unstyled mb-0 small">
                                                        @php
                                                            $detallesFiltrados = $laborEntry->detalles->filter(fn($item) => $item->bloque_labor === $campo);
                                                        @endphp
                                                        @forelse($detallesFiltrados as $detalle)
                                                            <li class="text-dark">
                                                                <i class="fas fa-check-square text-success me-1"></i>
                                                                {{ $criteriosConfig[$campo][$detalle->criterio_index] ?? 'Criterio '.$detalle->criterio_index }}
                                                            </li>
                                                        @empty
                                                            <li class="text-muted fst-italic">Sin ítems marcados</li>
                                                        @endforelse
                                                    </ul>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="d-flex justify-content-end mt-3">
                                        <a href="{{ route('labores_cultivo.edit', $laborEntry->id) }}" class="btn btn-sm btn-outline-warning">✏️ Editar Labor</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-muted m-0">No se han registrado labores de cultivo aún para esta visita.</p>
            @endif
        </div>
    </div>
</div>
        {{-- 7. SECCIÓN EVALUACIÓN DE COSECHA --}}
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingEvaluacionCosecha">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEvaluacionCosecha">
                    <i class="fas fa-cut text-success me-2"></i> Evaluación de Cosecha en Campo
                </button>
            </h2>
            <div id="collapseEvaluacionCosecha" class="accordion-collapse collapse" data-bs-parent="#acordeonDetalleVisita">
                <div class="accordion-body">
                    @if ($visita->evaluacionCosechaCampo->count() > 0)
                        @foreach ($visita->evaluacionCosechaCampo as $evaluacion)
                            <div class="corporate-card mb-3 bg-light-subtle">
                                <h6 class="font-weight-bold text-dark border-bottom pb-2 mb-2">
                                    <i class="fas fa-box text-secondary me-1"></i> Auditoría #{{ $loop->index + 1 }} - Variedad: <span class="text-success">{{ ucfirst($evaluacion->variedad_fruto) }}</span>
                                    <span class="float-md-end text-muted small">Lote: {{ $evaluacion->area->material ?? $evaluacion->lote->material ?? 'N/A' }}</span>
                                </h6>
                                <ul class="corporate-list">
                                    <li><strong>Cantidad de Racimos Evaluados:</strong> {{ $evaluacion->cantidad_racimos }}</li>
                                    <li><strong>Grado de Maduro:</strong> <span class="text-success fw-bold">{{ $evaluacion->maduro }}%</span></li>
                                    <li><strong>Grado de Verde:</strong> {{ $evaluacion->verde }}%</li>
                                    <li><strong>Grado de Sobre Maduro:</strong> {{ $evaluacion->sobremaduro }}%</li>
                                    <li><strong>Porcentaje Pedúnculo Largo:</strong> {{ $evaluacion->pedunculo }}%</li>
                                    @if ($evaluacion->variedad_fruto === 'hibrido')
                                        <li><strong>Conformación del Racimo:</strong> {{ $evaluacion->conformacion ?? 'No especificada' }}</li>
                                    @endif
                                </ul>
                                <div class="mt-2 small text-muted p-2 bg-white rounded border">
                                    <strong>Comentarios del Cosechero:</strong> {{ $evaluacion->observaciones ?? 'Sin novedades registradas.' }}
                                </div>
                                <div class="d-flex justify-content-end mt-2">
                                    <a href="{{ route('evaluacion.edit', $evaluacion->id) }}" class="btn btn-link btn-sm text-secondary text-decoration-none">✏️ Editar Muestra</a>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <p class="text-muted m-0">No se ha auditado cosecha en este recorrido.</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- 8. SECCIÓN CIERRE DE VISITA --}}
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingCierre">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseCierre">
                    <i class="fas fa-lock text-success me-2"></i> Cierre y Validación de Conformidad
                </button>
            </h2>
            <div id="collapseCierre" class="accordion-collapse collapse" data-bs-parent="#acordeonDetalleVisita">
                <div class="accordion-body">
                    @if ($visita->cierreVisita)
                        <div class="corporate-card mb-0 bg-white border-0">
                            <ul class="corporate-list">
                                <li><strong>Fecha Legal de Cierre:</strong> {{ $visita->cierreVisita->fecha_cierre ? $visita->cierreVisita->fecha_cierre->format('d/m/Y') : 'N/A' }}</li>
                                <li><strong>Timestamp Conclusión:</strong> {{ $visita->cierreVisita->finalizada_en ? $visita->cierreVisita->finalizada_en->format('d/m/Y H:i') : 'N/A' }}</li>
                                <li><strong>Ingeniero / Técnico Firmante:</strong> {{ $visita->tecnico->name ?? 'N/A' }}</li>
                                
                                <li><strong>Estado Final de Visita:</strong> 
                                    @if(is_array($visita->cierreVisita->estado_visita) || is_object($visita->cierreVisita->estado_visita))
                                        <span class="text-danger small">⚠️ Estructura Inválida: [Array Data]</span>
                                    @else
                                        <span class="badge bg-success">{{ $visita->cierreVisita->estado_visita ?? 'N/A' }}</span>
                                    @endif
                                </li>
                            </ul>

                            <div class="row mt-3 text-dark small">
                                <div class="col-md-6 mb-2">
                                    <strong>Observaciones Generales de Cierre:</strong>
                                    <div class="p-2 border rounded bg-light mt-1">
                                        @if(is_array($visita->cierreVisita->observaciones_finales) || is_object($visita->cierreVisita->observaciones_finales))
                                            <span class="text-danger text-xs">⚠️ Formato corrupto detectado.</span>
                                        @else
                                            {{ $visita->cierreVisita->observaciones_finales ?? 'Sin registros.' }}
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <strong>Plan de Recomendaciones Técnicas:</strong>
                                    <div class="p-2 border rounded bg-light mt-1">
                                        @if(is_array($visita->cierreVisita->recomendaciones) || is_object($visita->cierreVisita->recomendaciones))
                                            <span class="text-danger text-xs">⚠️ Formato corrupto detectado.</span>
                                        @else
                                            {{ $visita->cierreVisita->recomendaciones ?? 'No especificadas.' }}
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-4 pt-3 border-top text-center text-dark">
                                @if ($visita->cierreVisita->firma_responsable)
                                    <div class="col-md-4 mb-3 firma-box">
                                        <span class="d-block text-muted small fw-bold mb-1">Firma de Auditoría</span>
                                        @if(is_array($visita->cierreVisita->firma_responsable) || is_object($visita->cierreVisita->firma_responsable))
                                            <small class="text-danger d-block">Error estructural</small>
                                        @else
                                            <img src="{{ $visita->cierreVisita->firma_responsable }}" alt="Firma Responsable">
                                        @endif
                                    </div>
                                @endif

                                @if ($visita->cierreVisita->firma_recibe)
                                    <div class="col-md-4 mb-3 firma-box">
                                        <span class="d-block text-muted small fw-bold mb-1">Firma Conforme Proveedor</span>
                                        @if(is_array($visita->cierreVisita->firma_recibe) || is_object($visita->cierreVisita->firma_recibe))
                                            <small class="text-danger d-block">Error estructural</small>
                                        @else
                                            <img src="{{ $visita->cierreVisita->firma_recibe }}" alt="Firma Recibe">
                                        @endif
                                    </div>
                                @endif

                                @if ($visita->cierreVisita->firma_testigo)
                                    <div class="col-md-4 mb-3 firma-box">
                                        <span class="d-block text-muted small fw-bold mb-1">Firma de Testigo Autorizado</span>
                                        @if(is_array($visita->cierreVisita->firma_testigo) || is_object($visita->cierreVisita->firma_testigo))
                                            <small class="text-danger d-block">Error estructural</small>
                                        @else
                                            <img src="{{ $visita->cierreVisita->firma_testigo }}" alt="Firma Testigo">
                                        @endif
                                    </div>
                                @endif
                            </div>

                            @php
                                $imagenes = [];
                                if ($visita->cierreVisita && $visita->cierreVisita->imagenes) {
                                    $imagenes = is_array($visita->cierreVisita->imagenes) 
                                        ? $visita->cierreVisita->imagenes 
                                        : json_decode($visita->cierreVisita->imagenes, true) ?? [];
                                }
                            @endphp

                            @if (count($imagenes) > 0)
                                <div class="mt-4 pt-3 border-top">
                                    <span class="text-dark small fw-bold d-block mb-3 text-uppercase" style="letter-spacing: 0.5px;">Panel de Evidencias Fotográficas Recolectadas</span>
                                    <div class="row g-3">
                                        @foreach ($imagenes as $img)
                                            <div class="col-md-4 col-sm-6">
                                                @php
                                                    $imgObj = (object) $img;
                                                    $urlRescatada = $imgObj->base64 ?? $imgObj->url ?? $imgObj->ruta ?? $imgObj->path ?? null;
                                                    $descripcionRescatada = $imgObj->descripcion ?? $imgObj->texto ?? $imgObj->comment ?? null;
                                                @endphp
                                                
                                                @if ($urlRescatada && is_string($urlRescatada))
                                                    <div class="card h-100 bg-white evidence-card shadow-sm border">
                                                        <img src="{{ $urlRescatada }}" class="card-img-top img-fluid" alt="Evidencia de Campo" style="object-fit: cover; height: 180px;">
                                                        @if ($descripcionRescatada)
                                                            <div class="card-body p-2 border-top bg-light">
                                                                <p class="card-text small text-dark mb-0" style="line-height: 1.3; font-size:12px;">
                                                                    <strong>Ref:</strong> {{ $descripcionRescatada }}
                                                                </p>
                                                            </div>
                                                        @endif
                                                    </div>
                                                @else
                                                    <div class="p-2 border rounded bg-light text-danger small" style="font-size:11px;">
                                                        <strong>Estructura ilegible:</strong>
                                                        <pre class="m-0" style="font-size: 9px;">{{ json_encode($img) }}</pre>
                                                    </div>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    @else
                        <p class="text-muted m-0">No se ha legalizado el cierre formal de esta visita técnica.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex flex-wrap justify-content-center gap-3 mt-4 pt-3" style="margin-bottom: 200px !important;">
        <button onclick="descargarPDFConSweet()" class="btn btn-danger px-4 shadow-sm"><i class="fas fa-file-pdf me-2"></i>Exportar Reporte PDF</button>
        <a href="{{ route('visitas.index') }}" class="btn btn-outline-secondary px-4"><i class="fas fa-arrow-left me-2"></i>Volver al Índice</a>
    </div>

    <iframe id="descargaPDFiframe" style="display:none;"></iframe>
    <iframe id="descargaExcelIframe" style="display: none;"></iframe>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function descargarPDFConSweet() {
            Swal.fire({
                title: 'Generando Documento PDF',
                text: 'Procesando matrices y firmas del servidor...',
                imageUrl: '{{ asset("images/loader.gif") }}',
                showConfirmButton: false, allowOutsideClick: false, allowEscapeKey: false
            });
            const url = "{{ route('visitas.exportar.pdf', $visita->id) }}";
            window.open(url, '_blank');
            setTimeout(() => { Swal.close(); }, 3000);
        }

        function descargarExcelConSweet() {
            Swal.fire({
                title: 'Construyendo Reporte Excel',
                text: 'Compilando registros históricos del lote...',
                imageUrl: '{{ asset("images/loader.gif") }}',
                showConfirmButton: false, allowOutsideClick: false, allowEscapeKey: false
            });
            const url = "{{ route('visitas.exportar.excel', $visita->id) }}";
            window.open(url, '_blank');
            setTimeout(() => { Swal.close(); }, 3000);
        }
    </script>
</div>
@endsection