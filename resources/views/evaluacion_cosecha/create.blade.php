@extends('layouts.app')



@section('content')





<style>

    /* Puedes pegar el contenido del bloque 'Estilos CSS para Formularios Responsivos (Reutilizable)' aquí

       si no lo tienes en un archivo CSS global enlazado en layouts/app.blade.php. */

    .container {

        background-color: rgba(129, 165, 114, 0.929);

        padding: 20px;

        border-radius: 8px; /* Añadido para consistencia */

        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); /* Añadido para consistencia */

        max-width: 800px; /* Limita el ancho en pantallas muy grandes */

        margin-top: 25px; /* Margen superior para separación */

    }

    /* Estilos específicos para este formulario si los necesitas */

    .container.form-container { /* Nueva clase para el contenedor principal */

        background-color: rgba(129, 165, 114, 0.929);

        padding: 20px;

        border-radius: 8px;

        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);

        max-width: 800px; /* Limita el ancho en pantallas muy grandes */

        

        margin-top: 25px;

    }



    .title {

        text-align: center;

        font-family: Arial Black;

        font-weight: bold;

        font-size: 30px;

        color: #fdffe5;

        text-shadow: -1px 0 #000, 0 1px #000, 1px 0 #000, 0 -1px #000;

        margin-bottom: 25px;

    }

     .context-banner {

        background: rgb(253, 255, 229);

        border-left: 5px solid var(--dark-green);

        color: #2c3e50;

        border-radius: 6px;

    }



    .info-visita span {

        color: wheat;

    }



    /* Estilos para los acordeones de área */

    .accordion-item .accordion-button {

        background-color: darkseagreen !important;

        color: aliceblue !important;

        font-weight: bold;

    }

    .accordion-item .accordion-body {

        background-color: rgb(209, 241, 209) !important;

        color: rgb(31, 32, 34);

    }

    .area-info-card {

        background-color: #f0fdf0;

        border: 1px solid #d4edda;

        border-radius: 5px;

        padding: 15px;

        margin-bottom: 15px;

        box-shadow: 0 1px 3px rgba(0,0,0,0.05);

    }

    .area-info-card ul {

        list-style: none;

        padding: 0;

        margin: 0;

    }

    .area-info-card li {

        padding: 5px 0;

        border-bottom: 1px dashed #e2e6ea;

    }

    .area-info-card li:last-child {

        border-bottom: none;

    }



    /* Estilos para el formulario de fertilización */

    .fertilizante-group {

        border: 1px solid #c3e6cb;

        padding: 15px;

        border-radius: 8px;

        margin-bottom: 15px;

        background-color: #f8fdf8;

        position: relative;

    }

    .fertilizante-group .remove-fertilizante-btn {

        background-color: #dc3545;

        color: white;

        border: none;

        border-radius: 50%;

        width: 25px;

        height: 25px;

        font-size: 0.9em;

        display: flex;

        justify-content: center;

        align-items: center;

        cursor: pointer;

        position: absolute;

        top: 10px;

        right: 10px;

    }

    .fertilizante-group .remove-fertilizante-btn:hover {

        background-color: #c82333;

    }



    /* Estilos para botones al final del formulario */

    .button-group {

        display: flex;

        flex-direction: column; /* Apila los botones en móvil */

        gap: 15px; /* Espacio entre botones */

        margin-top: 30px;

    }



    /* Media Queries para Responsividad (móviles) */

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



    <div class="container" style="width: 92%; border-radius: 35px;margin-left:20px" >

 <h2 class="title">PASO 8: REGISTRO DE EVALUACIÓN COSECHA PARA EL LOTE</h2>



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

    </script><br><br>





    {{-- Acordeón con formularios anteriores --}}

    <div class="accordion mb-4" id="acordeonEvaluacion">



        {{-- Área --}}

         <div class="accordion mb-4" id="accordionArea">

    <div class="accordion-item">

        <h2 class="accordion-header" id="headingArea">

            <button style="background-color: darkseagreen !important; color: aliceblue" 

                    class="accordion-button" type="button" 

                    data-bs-toggle="collapse" data-bs-target="#collapseArea" 

                    aria-controls="collapseArea">

                📍 Información del Área(s)

            </button>

        </h2>

        <div id="collapseArea" class="accordion-collapse collapse show" 

             aria-labelledby="headingArea" data-bs-parent="#accordionArea">

            <div class="accordion-body" style="background-color: rgb(209, 241, 209) !important; color: rgb(31, 32, 34)">

                

                @if ($visita->areas->count() > 0)

                    @php

                        $primerArea = $visita->areas->first();

                        $areaTotal = $lote->area_total ?? 0;

                        $palmasTotal = $lote->palmas_produccion_total ?? 0;

                        $ciclosCosecha = $lote->ciclos_cosecha ?? 0;

                        $produccionTotal = $lote->produccion_mensual ?? 0;

                        

                        // Calcular desglose de palmas

                        $totalDesarrollo = $visita->areas->sum('numero_palmas_desarrollo');

                        $totalProduccion = $visita->areas->sum('numero_palmas_produccion');

                        $totalOrdenPlantis = $visita->areas->where('aplica_orden_plantis', true)->sum('numero_plantas_orden_plantis');

                    @endphp

                    

                    <!-- ⭐⭐ INFORMACIÓN GENERAL DE LA FINCA ⭐⭐ -->

                    <div class="mb-4">

                        <div class="card shadow-sm border-success">

                            <div class="card-header bg-success text-white">

                                <h5 class="mb-0">

                                    <i class="fas fa-chart-bar me-2"></i>

                                    Información General de la Finca

                                </h5>

                            </div>

                            <div class="card-body">

                                <div class="row">

                                    <div class="col-md-6">

                                        <div class="info-box-general mb-3">

                                            <label class="fw-bold">

                                                <i class="fas fa-ruler-combined me-2"></i>

                                                Área Total Finca:

                                            </label>

                                            <div class="info-value">

                                                {{ number_format($areaTotal, 2) }} Ha

                                            </div>

                                        </div>

                                    </div>

                                    <div class="info-box-general mb-3">

    <label class="fw-bold">

        <i class="fas fa-tree me-2"></i>

        Total de Palmas:

    </label>

    <div class="info-value">

        {{-- Sumamos los totales reales que ya guardamos de forma estricta en la base de datos --}}

        @php

            $granTotalPalmas = ($lote->palmas_produccion_total ?? 0) + ($lote->palmas_desarrollo_total ?? 0);

        @endphp

        

        {{ number_format($granTotalPalmas, 0) }}

        <small class="text-muted ms-2">(incluye Producción, Desarrollo y Orden Plantis)</small>

    </div>

</div>

                                </div>

                                

                                <div class="row">

                                    <div class="col-md-6">

                                        <div class="info-box-general mb-3">

                                            <label class="fw-bold">

                                                <i class="fas fa-sync-alt me-2"></i>

                                                Ciclos de Cosecha:

                                            </label>

                                            <div class="info-value">

                                                {{ $ciclosCosecha }}

                                            </div>

                                        </div>

                                    </div>

                                    <div class="col-md-6">

                                        <div class="info-box-general mb-3">

                                            <label class="fw-bold">

                                                <i class="fas fa-weight-hanging me-2"></i>

                                                Producción Total:

                                            </label>

                                            <div class="info-value">

                                                {{ number_format($produccionTotal, 2) }} Ton/Mes

                                            </div>

                                        </div>

                                    </div>

                                </div>

                                

                                <!-- Desglose del total de palmas -->

                                <div class="row mt-3 bg-light p-3 rounded">

                                    <div class="col-12">

                                        <h6 class="mb-2">

                                            <i class="fas fa-list-ol me-2"></i>

                                            Desglose del Total de Palmas

                                        </h6>

                                        <div class="row">

                                            <div class="col-md-4">

                                                <small class="d-block">

                                                    <span class="badge bg-info me-2">🌱</span>

                                                    <strong>Desarrollo:</strong> {{ number_format($totalDesarrollo, 0) }}

                                                </small>

                                            </div>

                                            <div class="col-md-4">

                                                <small class="d-block">

                                                    <span class="badge bg-success me-2">🌳</span>

                                                    <strong>Producción:</strong> {{ number_format($totalProduccion, 0) }}

                                                </small>

                                            </div>

                                            <div class="col-md-4">

                                                <small class="d-block">

                                                    <span class="badge bg-warning me-2">📋</span>

                                                    <strong>Orden Plantis:</strong> {{ number_format($totalOrdenPlantis, 0) }}

                                                </small>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                    

                    <!-- ⭐⭐ ÁREAS INDIVIDUALES ⭐⭐ -->

                    <div>

                        <h5 class="mb-3 mt-4">

                            <i class="fas fa-map-marked-alt me-2"></i>

                            Áreas Individuales ({{ $visita->areas->count() }})

                        </h5>

                        

                        <div class="row">

                            @foreach ($visita->areas as $index => $area)

                                <div class="col-md-6 mb-3">

                                    <div class="card h-100 shadow-sm border-primary">

                                        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

                                            <div>

                                                <h6 class="mb-0">

                                                    <i class="fas fa-seedling me-2"></i>

                                                    Área #{{ $index + 1 }}

                                                </h6>

                                                <small class="opacity-75">

                                                    ID: {{ substr($area->id, 0, 8) }}

                                                </small>

                                            </div>

                                            <span class="badge {{ $area->estado === 'produccion' ? 'bg-success' : 'bg-info' }}">

                                                {{ $area->estado === 'produccion' ? 'Producción' : 'Desarrollo' }}

                                            </span>

                                        </div>

                                        

                                        <div class="card-body">

                                            <!-- Información básica -->

                                            <div class="row mb-2">

                                                <div class="col-6">

                                                    <small class="text-muted d-block">Variedad</small>

                                                    <strong>{{ $area->variedad ?? 'N/A' }}</strong>

                                                </div>

                                                <div class="col-6">

                                                    <small class="text-muted d-block">Material</small>

                                                    <strong>{{ $area->material ?? 'N/A' }}</strong>

                                                </div>

                                            </div>

                                            

                                            <div class="row mb-3">

                                                <div class="col-12">

                                                    <small class="text-muted d-block">Año de Siembra</small>

                                                    <strong>{{ $area->anio_siembra ?? 'N/A' }}</strong>

                                                </div>

                                            </div>

                                            

                                            <!-- Información específica según estado -->

                                            @if($area->estado === 'desarrollo')

                                                <div class="bg-info bg-opacity-10 p-2 rounded mb-2">

                                                    <h6 class="text-info mb-2">

                                                        <i class="fas fa-seedling me-2"></i>

                                                        Información de Desarrollo

                                                    </h6>

                                                    <div class="row">

                                                        <div class="col-6">

                                                            <small class="text-muted d-block">Área (Ha)</small>

                                                            <strong>{{ number_format($area->area_palmas_desarrollo_hectareas ?? 0, 2) }}</strong>

                                                        </div>

                                                        <div class="col-6">

                                                            <small class="text-muted d-block">N° Palmas</small>

                                                            <strong>{{ number_format($area->numero_palmas_desarrollo ?? 0, 0) }}</strong>

                                                        </div>

                                                    </div>

                                                </div>

                                            @elseif($area->estado === 'produccion')

                                                <div class="bg-success bg-opacity-10 p-2 rounded mb-2">

                                                    <h6 class="text-success mb-2">

                                                        <i class="fas fa-tree me-2"></i>

                                                        Información de Producción

                                                    </h6>

                                                    <div class="row">

                                                        <div class="col-6">

                                                            <small class="text-muted d-block">Área (Ha)</small>

                                                            <strong>{{ number_format($area->area_palmas_produccion_hectareas ?? 0, 2) }}</strong>

                                                        </div>

                                                        <div class="col-6">

                                                            <small class="text-muted d-block">N° Palmas</small>

                                                            <strong>{{ number_format($area->numero_palmas_produccion ?? 0, 0) }}</strong>

                                                        </div>

                                                    </div>

                                                </div>

                                            @endif

                                            

                                            <!-- Información de Orden Plantis -->

                                            @if($area->aplica_orden_plantis)

                                                <div class="bg-warning bg-opacity-10 p-2 rounded">

                                                    <h6 class="text-warning mb-2">

                                                        <i class="fas fa-clipboard-check me-2"></i>

                                                        Orden Plantis

                                                    </h6>

                                                    <div class="row">

                                                        <div class="col-6">

                                                            <small class="text-muted d-block">N° Orden</small>

                                                            <strong>{{ $area->orden_plantis_numero ?? 'N/A' }}</strong>

                                                        </div>

                                                        <div class="col-6">

                                                            <small class="text-muted d-block">N° Plantas</small>

                                                            <strong>{{ number_format($area->numero_plantas_orden_plantis ?? 0, 0) }}</strong>

                                                        </div>

                                                    </div>

                                                    <div class="row mt-1">

                                                        <div class="col-12">

                                                            <small class="text-muted d-block">Estado</small>

                                                            <span class="badge {{ $area->estado_oren_plantis === 'produccion' ? 'bg-success' : 'bg-info' }}">

                                                                {{ $area->estado_oren_plantis === 'produccion' ? 'Producción' : 'Desarrollo' }}

                                                            </span>

                                                        </div>

                                                    </div>

                                                </div>

                                            @else

                                                <div class="text-center mt-2">

                                                    <small class="text-muted">

                                                        <i class="fas fa-times-circle me-1"></i>

                                                        No aplica Orden Plantis

                                                    </small>

                                                </div>

                                            @endif

                                        </div>

                                        

                                        <div class="card-footer bg-transparent d-flex justify-content-between align-items-center">

                                            <small class="text-muted">

                                                <i class="fas fa-calendar me-1"></i>

                                                {{ $area->created_at->format('d/m/Y H:i') }}

                                            </small>

                                            <a href="{{ route('areas.edit', $area->id) }}" 

                                               class="btn btn-warning btn-sm">

                                                <i class="fas fa-edit me-1"></i> Editar

                                            </a>

                                        </div>

                                    </div>

                                </div>

                            @endforeach

                        </div>

                    </div>

                    

                @else

                    <p class="text-muted">No se ha registrado área para esta visita.</p>

                @endif

                

            </div>

        </div>

    </div>

</div>





         {{-- Fertilizaciones --}}

        <div class="accordion-item">

            <h2 class="accordion-header" id="headingFert">

                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFert">

                    💧 Fertilizaciones registradas

                </button>

            </h2>

            <div id="collapseFert" class="accordion-collapse collapse" data-bs-parent="#acordeonSanidad">

                <div class="accordion-body">

                    @if ($visita->fertilizaciones->count())

                        @foreach ($visita->fertilizaciones as $fertilizacion)

                            <div class="fertilizacion-info-card mb-3">

                                <strong>Fecha General:</strong> {{ $fertilizacion->fecha_fertilizacion }}

                                <ul class="list-group mt-2">

                                    <div class="table-responsive">

                                        <table class="table table-bordered table-striped">

                                            <thead class="thead-dark">

                                                <tr>

                                                    <th>Fertilizante</th>

                                                    <th>Cantidad (kg)</th>

                                                    <th>Fecha de Aplicación</th>

                                                </tr>

                                            </thead>

                                            <tbody>

                                                @foreach ($fertilizacion->fertilizantes as $fertilizante)

                                                    <tr>

                                                        <td>{{ ucfirst($fertilizante->fertilizante) }}</td>

                                                        <td class="text-right">{{ number_format($fertilizante->cantidad, 2) }}</td>

                                                        <td>{{ $fertilizante->fecha_aplicacion ? \Carbon\Carbon::parse($fertilizante->fecha_aplicacion)->format('d/m/Y') : 'N/A' }}</td>

                                                    </tr>

                                                @endforeach

                                            </tbody>

                                        </table>

                                    </div>

                                </ul>

                                <div class="d-flex justify-content-end mt-2">

                                    <a href="{{ route('fertilizaciones.edit', $fertilizacion->id) }}" class="btn btn-warning btn-sm">✏️ Editar esta fertilización</a>

                                </div>

                            </div>

                        @endforeach

                    @else

                        <p class="text-muted">No hay fertilizaciones registradas.</p>

                    @endif

                </div>

            </div>

        </div>



       {{-- Polinizaciones --}}

        <div class="accordion-item">

            <h2 class="accordion-header" id="headingPol">

                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePol">

                    🌸 Polinizaciones registradas

                </button>

            </h2>

            <div id="collapsePol" class="accordion-collapse collapse" data-bs-parent="#acordeonSanidad">

                <div class="accordion-body">

                    @if ($visita->polinizaciones->count())

                        <ul class="list-group">

                            @foreach ($visita->polinizaciones as $poli)

                                <li class="list-group-item polinizacion-info-card">

                                   <div class="table-responsive my-3">

                                    <table class="table table-bordered table-striped">

                                        <thead class="thead-dark">

                                            <tr>

                                                <th>Fecha</th>

                                                <th>Pases</th>

                                                <th>Ciclos</th>

                                                <th>ANA</th>

                                                <th>Cantidad ANA</th>

                                                <th>Talco</th>

                                                <th>Acciones</th>

                                            </tr>

                                        </thead>

                                        <tbody>

                                            <tr>

                                                <td>{{ \Carbon\Carbon::parse($poli->fecha)->format('d/m/Y') }}</td>

                                                <td class="text-center">{{ $poli->n_pases }}</td>

                                                <td class="text-center">{{ $poli->ciclos_ronda }}</td>

                                                <td>{{ $poli->nombre_ana }}</td>

                                                <td>{{ $poli->ana }} ({{ $poli->tipo_ana }})</td>

                                                <td class="text-center">{{ $poli->talco }}</td>

                                                <td class="text-center">

                                                    <a href="{{ route('polinizaciones.edit', $poli->id) }}" 

                                                    class="btn btn-warning btn-sm">

                                                    ✏️ Editar

                                                    </a>

                                                </td>

                                            </tr>

                                        </tbody>

                                    </table>

                                </div>

                                </li>

                            @endforeach

                        </ul>

                    @else

                        <p class="text-muted">No hay polinizaciones registradas.</p>

                    @endif

                </div>

            </div>

        </div>





        {{-- Sanidad --}}

        <div class="accordion-item">

            <h2 class="accordion-header" id="headingSanidad">

                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSanidad">

                    🧪 Sanidades registradas

                </button>

            </h2>

            <div id="collapseSanidad" class="accordion-collapse collapse" data-bs-parent="#acordeonSuelo">

                <div class="accordion-body">

                    @if ($visita->sanidades->count() > 0)

                        @foreach ($visita->sanidades as $sanidad)

                            <div class="sanidad-info-card mb-3 p-3 border rounded shadow-sm">

                                <h5>Sanidad #{{ $loop->index + 1 }}</h5>

                                <ul class="list-unstyled">

                                    

                                    {{-- Enfermedades (nuevas relaciones) --}}

                                    @if ($sanidad->enfermedades && $sanidad->enfermedades->count())

                                        <li>

                                            <strong>Enfermedades:</strong>

                                            <ul class="mb-2" style="list-style: none; padding-left: 0;">

                                                @foreach ($sanidad->enfermedades as $enf)

                                                    <li>

                                                        {{ $enf->nombre_enfermedad }} - 

                                                        <strong>Estado:</strong> {{ $enf->estado ?? '-' }}

                                                    </li>

                                                @endforeach

                                            </ul>

                                        </li>

                                    @endif



                                    {{-- Plagas (nuevas relaciones) --}}

                                    @if ($sanidad->plagas && $sanidad->plagas->count())

                                        <li>

                                            <strong>Plagas:</strong>

                                            <ul class="mb-2" style="list-style: none; padding-left: 0;">

                                                @foreach ($sanidad->plagas as $pla)

                                                    <li>

                                                        {{ $pla->nombre_plaga }} - 

                                                        <strong>Estado:</strong> {{ $pla->estado ?? '-' }}- <strong>Tipo Larva:</strong> {{ $pla->instar ?? '-' }}

                                                    </li>

                                                @endforeach

                                            </ul>

                                        </li>

                                    @endif



                                    {{-- Enfermedades (legacy) --}}

                                    @php

                                        $legacyEnfermedades = [

                                            'opsophanes' => 'Opsophanes',

                                            'pudricion_cogollo' => 'Pudrición del cogollo',

                                            'raspador' => 'Raspador',

                                            'palmarum' => 'Palmarum',

                                            'strategus' => 'Strategus',

                                            'leptopharsa' => 'Leptopharsa',

                                            'pestalotiopsis' => 'Pestalotiopsis',

                                            'pudricion_basal' => 'Pudrición basal',

                                            'pudricion_estipe' => 'Pudrición estipe',

                                        ];

                                    @endphp

                                    @if (collect($legacyEnfermedades)->some(fn($_, $key) => $sanidad->$key))

                                        <li>

                                            <strong>Enfermedades (legacy):</strong>

                                            <ul class="mb-2" style="list-style: none; padding-left: 0;">

                                                @foreach ($legacyEnfermedades as $field => $label)

                                                    @if ($sanidad->$field)

                                                        <li>{{ $label }}: {{ $sanidad->$field }}%</li>

                                                    @endif

                                                @endforeach

                                            </ul>

                                        </li>

                                    @endif



                                    {{-- Plagas (legacy) --}}

                                    @if ($sanidad->plaga)

                                        <li>

                                            <strong>Plaga (legacy):</strong> 

                                            {{ $sanidad->plaga }} 

                                            @if($sanidad->estado_plaga) - ({{ $sanidad->estado_plaga }}) @endif

                                        </li>

                                    @endif



                                    {{-- Otros datos --}}

                                    <li><strong>Otros:</strong> {{ $sanidad->otros ?? '-' }}</li>

                                    <li><strong>Observaciones:</strong> {{ $sanidad->observaciones ?? 'Sin observaciones' }}</li>

                                    <li><strong>Censo de enfermedades:</strong> {{ $sanidad->censo_enfermedades ? 'Sí' : 'No' }}</li>

                                    <li><strong>Ciclos lectura enfermedades:</strong> {{ $sanidad->ciclos_lectura_enfermedades ?? '-' }}</li>

                                    <li><strong>Ciclos lectura plagas:</strong> {{ $sanidad->ciclos_lectura_plagas ?? '-' }}</li>

                                </ul>



                                {{-- Mostrar información de trampas si existen --}}

                                @if ($sanidad->trampas->count() > 0)

                                    <h6 class="mt-4">Datos de Trampas de Palmarum</h6>

                                    <ul class="list-group list-group-flush">

                                        @foreach ($sanidad->trampas as $trampa)

                                            <li class="list-group-item d-flex justify-content-between align-items-center">

                                                <span>Ciclos: {{ $trampa->ciclos ?? '-' }}</span>

                                                <span>Machos capturados: {{ $trampa->machos_capturados ?? '-' }}</span>

                                                <span>Hembras capturadas: {{ $trampa->hembras_capturadas ?? '-' }}</span>

                                            </li>

                                        @endforeach

                                    </ul>

                                @else

                                    <p class="text-muted mt-2">No se registraron trampas de Palmarum para esta sanidad.</p>

                                @endif



                                <div class="d-flex justify-content-end mt-2">

                                    <a href="{{ route('sanidades.edit', $sanidad->id) }}" class="btn btn-warning btn-sm">✏️ Editar esta sanidad</a>

                                </div>

                            </div>

                        @endforeach

                    @else

                        <p class="text-muted">No hay datos de sanidad registrados.</p>

                    @endif

                </div>

            </div>



        {{-- Suelo --}}

        <div class="accordion-item">

            <h2 class="accordion-header" id="headingSuelo">

                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSuelo">

                    🧬 Análisis de Suelo

                </button>

            </h2>

            <div id="collapseSuelo" class="accordion-collapse collapse" data-bs-parent="#acordeonEvaluacion">

                <div class="accordion-body">

                    @if ($visita->suelo)

                        <div class="suelo-info-card mb-3">

                            <ul>

                                <li><strong>Análisis foliar:</strong> {{ ucfirst($visita->suelo->analisis_foliar) }}</li>

                                <li><strong>Análisis suelo:</strong> {{ ucfirst($visita->suelo->analisis_suelo) }}</li>

                                <li><strong>Tipo suelo:</strong> {{ ucfirst($visita->suelo->tipo_suelo) }}</li>

                            </ul>

                            <div class="d-flex justify-content-end mt-2">

                                <a href="{{ route('suelos.edit', $visita->suelo->id) }}" class="btn btn-warning btn-sm">✏️ Editar este análisis</a>

                            </div>

                        </div>

                    @else

                        <p class="text-muted">No hay análisis de suelo registrado.</p>

                    @endif

                </div>

            </div>

        </div>

{{-- Labores de Cultivo --}}

<div class="accordion-item">

    <h2 class="accordion-header" id="headingLabores">

        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseLabores">

            🛠️ Labores de Cultivo

        </button>

    </h2>

    <div id="collapseLabores" class="accordion-collapse collapse" data-bs-parent="#acordeonEvaluacion">

        <div class="accordion-body">

            

            @php

                // 1. Filtrar las labores que pertenecen únicamente al lote actual

                $laboresLoteActual = $visita->laboresCultivo->where('lote_id', $lote->id);



                $laboresLabels = [

                    'polinizacion'         => 'Polinización',

                    'limpieza_calle'       => 'Limpieza de calle',

                    'limpieza_plato'       => 'Limpieza de plato',

                    'poda'                 => 'Poda',

                    'fertilizacion'        => 'Fertilización',                   

                    'ubicacion_tusa_fibra' => 'Ubicación tusa/fibra',

                    'ubicacion_hoja'       => 'Ubicación de la hoja',

                    'plantas_nectariferas' => 'Plantas nectaríferas',

                    'cobertura'            => 'Cobertura',

                    'labor_cosecha'        => 'Labor cosecha',                    

                    'recoleccion_fruta'    => 'Recolección fruta',

                    'drenajes'             => 'Drenajes',

                ];

            @endphp



            @if ($laboresLoteActual->count() > 0)

                

                <div class="accordion shadow-sm" id="subAccordionLabores">

                    @foreach ($laboresLoteActual as $index => $laborEntry)

                        <div class="accordion-item border-muted">

                            

                            <h3 class="accordion-header" id="headingLaborReg{{ $laborEntry->id }}">

                                <button class="accordion-button collapsed bg-white text-dark d-flex justify-content-between align-items-center" 

                                        type="button" 

                                        data-bs-toggle="collapse" 

                                        data-bs-target="#collapseLaborReg{{ $laborEntry->id }}" 

                                        aria-expanded="false" 

                                        aria-controls="collapseLaborReg{{ $laborEntry->id }}">

                                    

                                    <div class="w-100 d-md-flex justify-content-between me-3">

                                        <div>

                                            <span class="badge bg-primary me-2">Registro #{{ $index + 1 }}</span>

                                            <strong>Tipo de Planta:</strong> {{ ucfirst($laborEntry->tipo_planta ?? 'N/A') }}

                                        </div>

                                        <small class="text-muted mt-1 mt-md-0 d-block">

                                            📍 {{ Str::limit($laborEntry->lugar_ubicacion_hoja ?? 'Sin ubicación', 35) }}

                                        </small>

                                    </div>



                                </button>

                            </h3>



                            <div id="collapseLaborReg{{ $laborEntry->id }}" 

                                 class="accordion-collapse collapse" 

                                 aria-labelledby="headingLaborReg{{ $laborEntry->id }}" 

                                 data-bs-parent="#subAccordionLabores">

                                

                                <div class="accordion-body bg-light">

                                    

                                    <div class="card mb-3 border-0 shadow-sm">

                                        <div class="card-body">

                                            <h6 class="card-subtitle mb-2 text-primary border-bottom pb-1 font-weight-bold">

                                                ⚙️ Datos Generales

                                            </h6>

                                            <div class="row">

                                                <div class="col-md-6 mb-2">

                                                    <strong>Tipo de Planta:</strong> 

                                                    <span class="text-secondary">{{ ucfirst($laborEntry->tipo_planta ?? 'N/A') }}</span>

                                                </div>

                                                <div class="col-md-6 mb-2">

                                                    <strong>Lugar Ubicación de Hoja:</strong> 

                                                    <span class="text-secondary">{{ $laborEntry->lugar_ubicacion_hoja ?? 'No especificado' }}</span>

                                                </div>

                                                <div class="col-12 mt-2">

                                                    <strong>Observaciones registradas:</strong>

                                                    <p class="text-muted p-2 bg-white rounded border mt-1 mb-0" style="min-height: 45px;">

                                                        {{ $laborEntry->observaciones ?? 'Sin observaciones adicionales para esta labor.' }}

                                                    </p>

                                                </div>

                                            </div>

                                        </div>

                                    </div>



                                    <div class="card mb-3 border-0 shadow-sm">

                                        <div class="card-body">

                                            <h6 class="card-subtitle mb-3 text-success border-bottom pb-1 font-weight-bold">

                                                📈 Porcentajes de Cumplimiento Técnico

                                            </h6>

                                            

                                            <div class="row">

                                                @foreach ($laboresLabels as $campo => $label)

                                                    <div class="col-sm-6 col-md-4 col-lg-3 mb-2">

                                                        <div class="p-2 bg-white rounded border d-flex justify-content-between align-items-center">

                                                            <small class="text-dark font-weight-500">{{ $label }}</small>

                                                            <span class="badge {{ ($laborEntry->$campo ?? 0) > 0 ? 'bg-success' : 'bg-secondary' }}">

                                                                {{ number_format($laborEntry->$campo ?? 0, 2) }}%

                                                            </span>

                                                        </div>

                                                    </div>

                                                @endforeach

                                            </div>



                                        </div>

                                    </div>



                                    <div class="d-flex justify-content-end gap-2 pt-2 border-top">

                                        <a href="{{ route('labores_cultivo.edit', $laborEntry->id) }}" class="btn btn-warning btn-sm px-3">

                                            ✏️ Editar este registro

                                        </a>

                                    </div>



                                </div>

                            </div>



                        </div>

                    @endforeach

                </div>



            @else

                <div class="alert alert-info text-center mt-2 mb-0 shadow-sm">

                    🎵 No se han registrado labores de cultivo aún para este lote.

                </div>

            @endif

            

        </div>

    </div>

</div>

@if ($errors->any())

    <div class="alert alert-danger alert-dismissible fade show" role="alert">

        <strong>⚠️ Hubo problemas con el envío del formulario:</strong>

        <ul class="mb-0 mt-2">

            @foreach ($errors->all() as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>

    </div>

@endif

    <h3 class="title">🌴 Formulario Evaluación de Cosecha en Campo </h3>



    {{-- Formulario de Evaluación de Cosecha (ahora dinámico) --}}

    <form id="evaluacionCosechaForm" method="POST" action="{{ route('evaluacion.store') }}">

        @csrf

        <input type="hidden" name="visita_id" value="{{ $visita->id }}">

        <input type="hidden" name="lote_id" value="{{ $lote->id }}">



        {{-- Contenedor para los bloques de formularios de evaluación dinámicos --}}

        <div id="evaluacion-forms-container">

            {{-- Los bloques de formularios se añadirán aquí mediante JavaScript --}}

        </div>



        <button type="button" class="btn btn-info mb-3" onclick="addEvaluacionFormBlock()">+ Añadir Otra Evaluación</button>



        <div class="button-group">

            <button type="submit" class="btn btn-primary">💾 Guardar evaluación</button>

            <a href="{{ route('cierre-visitas.create', ['visita_id' => $visita->id]) }}" class="btn btn-success">

                📌 Finalizar Visita

            </a>

            <a href="{{ route('dashboard') }}" class="btn btn-secondary">Cancelar</a>

        </div>

    </form>



    {{-- Mostrar registros si existen --}}

    @if ($visita->evaluacionCosechaCampo->count() > 0)

        <hr>

        <h4 class="title">📋 Evaluaciones registradas</h4>



        @php

            $evaluacionLabels = [

                'variedad_fruto' => 'Variedad del fruto',

                'cantidad_racimos' => 'Cantidad de racimos',

                'verde' => 'Verde',

                'maduro' => 'Maduro',

                'sobremaduro' => 'Sobremaduro',

                'pedunculo' => 'Pedúnculo',

                'conformacion' => 'Conformación', // Nuevo campo

            ];

        @endphp



        @foreach ($visita->evaluacionCosechaCampo as $evaluacionEntry)

            <ul class="list-group mb-4 evaluacion-info-card">

                <li class="list-group-item d-flex justify-content-between">

                    <span>Variedad del fruto</span>

                    <strong>{{ ucfirst($evaluacionEntry->variedad_fruto ?? 'N/A') }}</strong>

                </li>

                <li class="list-group-item">

                    <span><strong>Cantidad de racimos:</strong></span>

                    <p>{{ $evaluacionEntry->cantidad_racimos ?? '0' }}</p>

                </li>

                @foreach (['verde', 'maduro', 'sobremaduro', 'pedunculo'] as $campo)

                    <li class="list-group-item d-flex justify-content-between">

                        <span>{{ $evaluacionLabels[$campo] }}</span>

                        <strong>{{ $evaluacionEntry->$campo ?? '0' }}%</strong>

                    </li>

                @endforeach

                {{-- Modificación de la sección Híbrido/Conformación --}}

                @if ($evaluacionEntry->variedad_fruto === 'hibrido')

                    <li class="list-group-item">

                        <span><strong>Conformación:</strong></span>

                        <div class="mt-2">

                            @if(!empty($evaluacionEntry->conformacion))

                                @php

                                    // Convertimos el string "clase 1:20%, clase 3:50%" en un array de elementos individuales

                                    $clasesRegistradas = explode(',', $evaluacionEntry->conformacion);

                                @endphp

                                

                                <div class="d-flex flex-wrap gap-2">

                                    @foreach($clasesRegistradas as $claseInfo)

                                        @php

                                            // Limpiamos espacios en blanco residuales

                                            $claseInfo = trim($claseInfo);

                                        @endphp

                                        @if(!empty($claseInfo))

                                            <span class="badge bg-info text-dark p-2" style="font-size: 0.9rem; border-radius: 4px;">

                                                📋 {{ ucfirst($claseInfo) }}

                                            </span>

                                        @endif

                                    @endforeach

                                </div>

                            @else

                                <span class="text-muted">No se especificaron clases de conformación.</span>

                            @endif

                        </div>

                    </li>

                @endif

                <li class="list-group-item">

                    <span><strong>Observaciones:</strong></span>

                    <p>{{ $evaluacionEntry->observaciones ?? 'No registradas' }}</p>

                </li>

                <div class="button-group mt-2 d-flex justify-content-end">

                    <a href="{{ route('evaluacion.edit', $evaluacionEntry->id) }}" class="btn btn-warning btn-sm me-2">

                        ✏️ Editar este registro

                    </a>

                    <form method="POST" action="{{ route('evaluacion.destroy', $evaluacionEntry->id) }}" class="d-inline" onsubmit="return confirm('¿Deseas eliminar este registro de Evaluación?')">

                        @csrf

                        @method('DELETE')

                        <button class="btn btn-danger btn-sm">🗑️ Eliminar</button>

                    </form>

                </div>

            </ul>

        @endforeach

        <div class="button-group">

            <a href="{{ route('visitas.show', $visita->id) }}" class="btn btn-secondary">

                ⬅️ Volver al detalle de la visita

            </a>

        </div>

    @else

        <p class="text-muted text-center mt-4">No se han registrado evaluaciones de cosecha aún.</p>

    @endif



</div>



<script>

    // Índice único para bloques

    let evaluacionFormBlockIndex = 0;



    // Clases disponibles para conformación

    const CONFORMACION_CLASSES = ['clase 1','clase 2','clase 3','clase 4'];



    /**

     * Añade un nuevo bloque de formulario de evaluación completo.

     * Precarga conformación si data.conformacion viene en formato "clase 1:20%, clase 3:50%".

     */

    function addEvaluacionFormBlock(data = {}) {

        const container = document.getElementById('evaluacion-forms-container');

        const index = evaluacionFormBlockIndex;

        const block = document.createElement('div');

        block.classList.add('evaluacion-form-block');

        block.setAttribute('data-index', index);



        const variedadFrutoValue = data.variedad_fruto ?? '';

        const cantidadRacimosValue = data.cantidad_racimos ?? '';

        const verdeValue = data.verde ?? '';

        const maduroValue = data.maduro ?? '';

        const sobremaduroValue = data.sobremaduro ?? '';

        const pedunculoValue = data.pedunculo ?? '';

        const conformacionValue = data.conformacion ?? ''; // string legacy o vacío

        const observacionesValue = data.observaciones ?? '';



        // HTML del bloque (incluye el hidden input para enviar el string final)

        block.innerHTML = `

            <button type="button" class="remove-block-btn" onclick="removeEvaluacionFormBlock(this)">✖️</button>



            <div class="mb-3">

                <label for="evaluaciones_${index}_variedad_fruto" class="form-label">Variedad del fruto:</label>

                <select name="evaluaciones[${index}][variedad_fruto]" id="evaluaciones_${index}_variedad_fruto" class="form-select" required onchange="toggleConformacion(this, ${index})">

                    <option value="">Seleccione</option>

                    <option value="guinense" ${variedadFrutoValue === 'guinense' ? 'selected' : ''}>Guinense</option>

                    <option value="hibrido" ${variedadFrutoValue === 'hibrido' ? 'selected' : ''}>Híbrido</option>

                </select>

            </div>



            <div class="mb-3">

                <label for="evaluaciones_${index}_cantidad_racimos" class="form-label">Cantidad de racimos:</label>

                <input type="number" name="evaluaciones[${index}][cantidad_racimos]" id="evaluaciones_${index}_cantidad_racimos" class="form-control" min="0" value="${cantidadRacimosValue}" required>

            </div>



            <div class="row">

                <div class="col-md-6 mb-3">

                    <label for="evaluaciones_${index}_verde" class="form-label">Verde (%):</label>

                    <input type="number" name="evaluaciones[${index}][verde]" id="evaluaciones_${index}_verde" class="form-control" min="0" max="100" value="${verdeValue}" required>

                </div>

                <div class="col-md-6 mb-3">

                    <label for="evaluaciones_${index}_maduro" class="form-label">Maduro (%):</label>

                    <input type="number" name="evaluaciones[${index}][maduro]" id="evaluaciones_${index}_maduro" class="form-control" min="0" max="100" value="${maduroValue}" required>

                </div>

                <div class="col-md-6 mb-3">

                    <label for="evaluaciones_${index}_sobremaduro" class="form-label">Sobremaduro (%):</label>

                    <input type="number" name="evaluaciones[${index}][sobremaduro]" id="evaluaciones_${index}_sobremaduro" class="form-control" min="0" max="100" value="${sobremaduroValue}" required>

                </div>

                <div class="col-md-6 mb-3">

                    <label for="evaluaciones_${index}_pedunculo" class="form-label">Pedúnculo (%):</label>

                    <input type="number" name="evaluaciones[${index}][pedunculo]" id="evaluaciones_${index}_pedunculo" class="form-control" min="0" max="100" value="${pedunculoValue}" required>

                </div>

            </div>



            <!-- CONFORMACIÓN: visible solo si variedad === 'hibrido' -->

            <div class="mb-3 conformacion-group" id="conformacion_group_${index}" style="display: ${variedadFrutoValue === 'hibrido' ? 'block' : 'none'};">

                <label class="form-label">Conformación (múltiple):</label>

                <div class="conformacion-multiple" id="conformacion_multiple_${index}">

                    ${CONFORMACION_CLASSES.map(clase => `

                        <div class="d-flex mb-2 align-items-center">

                            <input 

                                type="checkbox" 

                                class="form-check-input me-2 conformacion-checkbox"

                                data-index="${index}"

                                id="conformacion_${index}_${escapeForId(clase)}"

                                value="${clase}"

                                onchange="updateConformacionString(${index})"

                            >

                            <label for="conformacion_${index}_${escapeForId(clase)}" class="me-2 mb-0">${clase}</label>

                            <input 

                                type="number" 

                                min="0" 

                                max="100" 

                                class="form-control conformacion-percent"

                                style="width: 100px;"

                                placeholder="%"

                                data-clase="${clase}"

                                data-index="${index}"

                                oninput="updateConformacionString(${index})"

                            >

                        </div>

                    `).join('')}

                </div>



                <!-- hidden input que recibe el string final -->

                <input type="hidden" name="evaluaciones[${index}][conformacion]" id="evaluaciones_${index}_conformacion" value="">

            </div>



            <div class="mb-3">

                <label for="evaluaciones_${index}_observaciones" class="form-label">Observaciones (Opcional):</label>

                <textarea name="evaluaciones[${index}][observaciones]" id="evaluaciones_${index}_observaciones" class="form-control" rows="2">${observacionesValue}</textarea>

            </div>

        `;



        container.appendChild(block);



        // Si vino string de conformacion (ej: "clase 1:20%, clase 3:50%"), precargar checks y porcentajes

        if (conformacionValue && conformacionValue.trim() !== '') {

            preloadConformacion(index, conformacionValue);

        } else {

            // inicializar hidden en blanco para este bloque

            document.getElementById(`evaluaciones_${index}_conformacion`).value = '';

        }



        // asegurar visibilidad correcta y actualización del string

        toggleConformacion(document.getElementById(`evaluaciones_${index}_variedad_fruto`), index);

        updateConformacionString(index);



        evaluacionFormBlockIndex++;

    }



    // Elimina bloque y si quedan 0 añade uno vacío

    function removeEvaluacionFormBlock(button) {

        if (!confirm('¿Estás seguro de que quieres eliminar este bloque de formulario de evaluación?')) return;

        button.closest('.evaluacion-form-block').remove();

        if (document.querySelectorAll('.evaluacion-form-block').length === 0) {

            addEvaluacionFormBlock();

        }

    }



    /**

     * Muestra u oculta la sección conformación dependiendo de la variedad.

     * Mantiene limpieza de inputs si se oculta.

     */

    function toggleConformacion(selectElement, index) {

        const group = document.getElementById(`conformacion_group_${index}`);

        if (!group) return;



        if (selectElement.value === 'hibrido') {

            group.style.display = 'block';

        } else {

            // ocultar y limpiar

            group.style.display = 'none';

            document.querySelectorAll(`.conformacion-checkbox[data-index="${index}"]`).forEach(cb => cb.checked = false);

            document.querySelectorAll(`.conformacion-percent[data-index="${index}"]`).forEach(inp => inp.value = '');

            updateConformacionString(index);

        }

    }



    /**

     * Construye el string final de conformacion a partir de checkboxes + porcentajes

     * y lo coloca en el hidden input correspondiente.

     * Formato: "clase 1:20%, clase 3:50%"

     */

    function updateConformacionString(index) {

        const checkboxes = document.querySelectorAll(`.conformacion-checkbox[data-index="${index}"]`);

        const parts = [];



        checkboxes.forEach(cb => {

            if (cb.checked) {

                const clase = cb.value;

                const percentInput = document.querySelector(`.conformacion-percent[data-index="${index}"][data-clase="${clase}"]`);

                let percent = percentInput && percentInput.value !== '' ? String(percentInput.value).trim() : '';

                // normalizar y evitar valores incorrectos

                if (percent !== '') {

                    // limitar entre 0 y 100

                    let n = parseFloat(percent);

                    if (isNaN(n)) n = 0;

                    if (n < 0) n = 0;

                    if (n > 100) n = 100;

                    percent = `${n}%`;

                } else {

                    percent = '0%';

                }

                parts.push(`${clase}:${percent}`);

            }

        });



        const hidden = document.getElementById(`evaluaciones_${index}_conformacion`);

        if (hidden) hidden.value = parts.join(', ');

    }



    /**

     * Precarga string de conformación en checkboxes y porcentajes del bloque.

     * Acepta formatos como "clase 1:20%, clase 3:50%" (espacios tolerados).

     */

    function preloadConformacion(index, conformacionString) {

        if (!conformacionString) return;

        // parsear

        const pairs = conformacionString.split(',').map(s => s.trim()).filter(s => s.length > 0);

        const map = {}; // clase => porcentaje (sin %)

        pairs.forEach(pair => {

            const [rawClase, rawPercent] = pair.split(':').map(x => x && x.trim());

            if (!rawClase) return;

            let percent = '';

            if (rawPercent) {

                percent = rawPercent.replace('%', '').trim();

            }

            map[rawClase] = percent;

        });



        // setear checkboxes y percent inputs si coinciden clases

        CONFORMACION_CLASSES.forEach(clase => {

            const cb = document.querySelector(`.conformacion-checkbox[data-index="${index}"][value="${clase}"]`);

            const inp = document.querySelector(`.conformacion-percent[data-index="${index}"][data-clase="${clase}"]`);

            if (!cb || !inp) return;

            if (map.hasOwnProperty(clase)) {

                cb.checked = true;

                inp.value = map[clase] ?? '';

            } else {

                cb.checked = false;

                inp.value = '';

            }

        });



        // actualizar el hidden

        updateConformacionString(index);

    }



    // Util para ids seguros

    function escapeForId(str) {

        return str.replace(/\s+/g, '_').replace(/[^A-Za-z0-9_]/g, '');

    }



    // DOMContentLoaded: precargar entradas existentes o añadir una vacía

    document.addEventListener('DOMContentLoaded', function() {

        const existingEvaluaciones = @json($visita->evaluacionCosechaCampo);



        if (existingEvaluaciones && existingEvaluaciones.length > 0) {

            existingEvaluaciones.forEach(evaluacionEntry => {

                // nota: aseguramos que la propiedad conformacion venga como string si existe

                addEvaluacionFormBlock({

                    ...evaluacionEntry,

                    conformacion: evaluacionEntry.conformacion ?? ''

                });

            });

        } else {

            addEvaluacionFormBlock();

        }

    });

</script>



@endsection

