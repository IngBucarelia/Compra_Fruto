<!DOCTYPE html>
<html lang="es">
    @php
    if (!function_exists('v_str')) {
        function v_str($val) {
            if (is_null($val)) return '';
            if (is_array($val)) {
                return implode(', ', array_map(function($item) {
                    return is_array($item) ? json_encode($item) : (string)$item;
                }, $val));
            }
            if (is_object($val) && !method_exists($val, '__toString')) {
                return json_encode($val);
            }
            return (string)$val;
        }
    }
@endphp
<head>
    <meta charset="UTF-8">
    <title>Informe de Visita Técnica</title>
   <style>
        /* ===== PALETA CORPORATIVA Y CONFIGURACIÓN BASE ===== */
        @page {
            margin-top: 45mm;   /* Igual al header */
            margin-bottom: 25mm; /* Igual al footer */
            margin-left: 20mm;
            margin-right: 20mm;
        }

        body { 
            font-family: 'Helvetica Neue', Helvetica, Arial, DejaVu Sans, sans-serif; 
            font-size: 12px;
            color: #2d3748; /* Gris oscuro corporativo en lugar de negro puro */
            margin: 0 !important;
            padding: 0;
            line-height: 1.6;
        }
        
        /* ===== EVITAR TÍTULOS HUÉRFANOS ===== */
        h1, h2, h3, h4, h5 {
            page-break-after: avoid !important;
            break-after: avoid !important;
        }
        
        /* ===== HEADER Y FOOTER (ESTÁTICOS - PRESERVADOS) ===== */
        .pdf-header {
            position: fixed;
            top: -45mm;
            left: 0;
            width: 100%;
            height: 45mm;
        }
        
        .header-image {
            width: 100%;
            height: 45mm;
            object-fit: cover;
        }
        
        .pdf-footer {
            position: fixed;
            bottom: -25mm;
            left: 0;
            width: 100%;
            height: 25mm;
        }
        
        .footer-image {
            width: 100%;
            height: 25mm;
            object-fit: cover;
        }
        
        .content {
            position: relative;
        }
        
        /* ===== JERARQUÍA TIPOGRÁFICA EDITORIAL ===== */
        h1 {
            font-size: 20px;
            font-weight: 700;
            text-align: center;
            color: #1e4620; /* Verde institucional profundo */
            margin: 10px 0 20px 0;
            letter-spacing: -0.5px;
            text-transform: uppercase;
        }
        
        h2 {
            font-size: 14px;
            font-weight: 700;
            color: #1e4620;
            margin: 30px 0 15px 0;
            border-bottom: 1px solid #cbd5e1;
            padding-bottom: 6px;
            letter-spacing: 0.5px;
        }
        
        h3 {
            font-size: 12px;
            font-weight: 700;
            color: #2d3748;
            margin: 20px 0 10px 0;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        
        h4 {
            font-size: 11px;
            font-weight: 700;
            color: #4a5568;
            margin: 15px 0 8px 0;
        }
        
        /* ===== TABLAS EJECUTIVAS MODERNAS ===== */
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
            margin: 12px 0 18px 0;
            page-break-inside: avoid;
        }
        
        /* Tablas tipo Grid (Estructuras de datos cruzados) */
        table.grid-table {
            border: 1px solid #e2e8f0;
        }
        
        table.grid-table th {
            background-color: #1e4620; /* Ajustado al verde esmeralda profundo */
            color: #ffffff;
            font-weight: 600;
            text-align: left;
            padding: 8px 12px;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        table.grid-table td {
            padding: 7px 12px;
            border: 1px solid #e2e8f0;
            vertical-align: middle;
        }

        table.grid-table tr:nth-child(even) {
            background-color: #f8fafc; /* Sutil cebra ejecutiva */
        }
        
        /* Tablas de Información Técnica (Par Clave-Valor) */
        table.data-table {
            border: none;
        }
        
        table.data-table tr td:first-child {
            font-weight: 600;
            color: #4a5568;
            background-color: #f8fafc;
            width: 38%;
            padding: 6px 12px;
            border-right: 2px solid #cbd5e1;
        }
        
        table.data-table tr td {
            padding: 6px 12px;
            border-bottom: 1px solid #f1f5f9;
        }
        
        /* ===== MODERN DATA CARDS (ESTILO PANEL ASISTENTE) ===== */
        .data-card {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-left: 4px solid #2e7d32; /* Línea de acento moderna */
            border-radius: 4px;
            padding: 14px;
            margin-bottom: 18px;
            page-break-inside: avoid;
        }
        
        .data-card h5 {
            background-color: #f1f8e9;
            padding: 6px 12px;
            margin: -14px -14px 14px -18px; /* Ajuste para cubrir la línea de acento */
            border-radius: 3px 3px 0 0;
            color: #1e4620;
            font-size: 12px;
            font-weight: 600;
        }
        
        .title-bar {
            background-color: #f0f7f4;
            padding: 15px;
            margin-bottom: 25px;
            border-radius: 6px;
            text-align: center;
            border: 1px solid #d1e7dd;
        }
        
        /* ===== COMPONENTES DE TEXTO ===== */
        .intro-text {
            font-size: 11.5px;
            line-height: 1.6;
            text-align: justify;
            color: #4a5568;
            margin-bottom: 20px;
        }
        
        .observations {
            font-size: 11px;
            color: #4a5568;
            margin: 12px 0;
            padding: 10px 14px;
            background-color: #f8fafc;
            border-left: 3px solid #64748b;
            border-radius: 0 4px 4px 0;
        }
        
        /* ===== LOGOS Y ELEMENTOS GRÁFICOS ===== */
        .company-logo {
            width: 180px;
            height: auto;
            max-height: 65px;
            display: block;
            margin: 0 auto 10px auto;
        }
        
        .firma-img {
            max-height: 75px;
            max-width: 180px;
            margin: 5px auto;
            display: block;
            border: 1px solid #e2e8f0;
            background-color: #ffffff;
            padding: 3px;
            border-radius: 4px;
        }
        
        /* ===== CONTENEDOR DE FIRMAS ===== */
        .firmas-container {
            margin-top: 35px;
            text-align: center;
            page-break-inside: avoid;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
        }
        
        .firma-item {
            display: inline-block;
            margin: 0 30px;
            text-align: center;
            vertical-align: top;
            min-width: 160px;
        }
        
        .firma-line {
            width: 160px;
            border-top: 1px solid #4a5568;
            margin: 6px auto;
        }
        
        .firma-label {
            font-size: 11px;
            margin-bottom: 8px;
            font-weight: 600;
            color: #4a5568;
            text-transform: uppercase;
        }
        
        /* ===== GALERÍA FOTOGRÁFICA EJECUTIVA ===== */
        .galeria-imagenes {
            text-align: center;
            margin: 20px auto;
            width: 100%;
        }
        
        .fila-imagenes {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 30px;
            page-break-inside: avoid;
        }
        
        .imagen-container {
            flex: 0 0 auto;
            text-align: center;
            margin: 0;
            background-color: #ffffff;
            padding: 6px;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
        }
        
        .imagen-visita {
            max-width: 115mm;
            max-height: 80mm;
            width: auto;
            height: auto;
            border-radius: 4px;
        }
        
        .imagen-numero {
            font-size: 10px;
            margin-top: 6px;
            color: #718096;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        /* ===== COMPONENTE DE PAGINACIÓN INDUSTRIAL ===== */
        .page-number {
            position: fixed;
            bottom: 22mm; /* Resguardado de colisiones con el pie de página */
            right: 20mm;
            font-size: 10px;
            color: #718096;
            z-index: 2000;
            background-color: #ffffff;
            padding: 2px 6px;
            border-radius: 2px;
            border: 1px solid #e2e8f0;
        }
        
        /* ===== UTILIDADES GENERALES ===== */
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-bold { font-weight: bold; }
        .text-italic { font-style: italic; }
        .mb-5 { margin-bottom: 5mm; }
        .mb-10 { margin-bottom: 10mm; }
        .mt-5 { margin-top: 5mm; }
        .mt-10 { margin-top: 10mm; }
        
        hr.separador {
            border: none;
            border-top: 1px dashed #e2e8f0;
            margin: 18px 0;
        }
        
        ul {
            margin: 6px 0 12px 20px;
            padding: 0;
            font-size: 11px;
            color: #4a5568;
        }
        
        li {
            margin-bottom: 4px;
        }
        
        .no-break { page-break-inside: avoid; }
        .break-before { page-break-before: always; }
        .mt-20 { margin-top: 20mm; }
</style>
</head>
<body>
    {{-- ===== HEADER IMAGE (PRESERVADO) ===== --}}
    @if(file_exists(public_path('images/header.png')))
    <div class="pdf-header">
        <img src="{{ public_path('images/header.png') }}" class="header-image" alt="Header">
    </div>
    {{-- Sección 1: INTRODUCCIÓN (TEXTO ESTÁTICO) --}}
        <div class="section">
            <h2>INTRODUCCIÓN</h2>
            <div class="intro-text">
                Palmas Oleaginosas Bucarelia, en pro de seguir apoyando a sus proveedores de fruto en el fortalecimiento de ser productivos y sostenibles, ha decidido continuar en el año 2026, el convenio con el centro de investigación de Cenipalma, con el fin de generar un impacto positivo en los proveedores de racimo de fruto fresca (RFF) de la compañía. Este convenio tiene como finalidad aumentar la productividad de nuestros proveedores de RFF, basados en una agricultura sostenible y amigable con el medio ambiente. Con este objetivo se continúa con las visitas de acompañamiento técnico, agronómico, social y ambiental, brindando apoyo en las labores relacionadas con estos componentes; así mismo impulsar a los proveedores a la adopción de nuevas tecnologías en sus plantaciones, con el único de fin de alcanzar las metas propuestas y alcanzar la sostenibilidad de sus cultivos.
            </div>
        </div>
        
    @else
    <div class="title-bar">
        <h1>INFORME DE VISITA TÉCNICA</h1>
        <p style="font-size: 13px; margin: 5px 0 0 0; color: #4a5568;">Palmas Oleaginosas Bucarelia</p>
    </div>
    @endif
    
    {{-- ===== FOOTER IMAGE (PRESERVADO) ===== --}}
    @if(file_exists(public_path('images/footer.png')))
    <div class="pdf-footer">
        <img src="{{ public_path('images/footer.png') }}" class="footer-image" alt="Footer">
    </div>
    @endif
    
    <div class="content">
        
        {{-- Logo corporativo principal --}}
        @if(file_exists(public_path('images/logo2.webp')))
        <div class="text-center mb-10">
            <img src="{{ public_path('images/logo2.webp') }}" style="margin-top: -250px !important;" class="company-logo" alt="Logo">
            <br>
            <h1>INFORME DE VISITA TÉCNICA</h1>
        </div>
        @endif
        
        {{-- Tabla de información general --}}
        <table class="grid-table">
            <thead>
                <tr>
                    <th>PROVEEDOR</th>
                    <th>PLANTACIÓN</th>
                    <th>UBICACIÓN</th>
                    <th>TÉCNICO</th>
                    <th>FECHA</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="text-bold" style="color: #1e4620;">{{ $visita->proveedor->proveedor_nombre ?? 'No especificado' }}</td>
                    <td>{{ $visita->plantacion->nombre ?? 'No especificado' }}</td>
                    <td>{{ $visita->ubicacion ?? 'No especificada' }}</td>
                    <td>{{ $visita->tecnico->name ?? 'No asignado' }}</td>
                    <td class="text-bold">{{ $visita->fecha ? \Carbon\Carbon::parse($visita->fecha)->format('d/m/Y') : 'N/A' }}</td>
                </tr>
            </tbody>
        </table>

        @foreach ($visita->laboresCultivo as $index => $laborEntry)
    @php $lote = $laborEntry->lote; @endphp
    
    <div class="data-card" style="border: 1px solid #e9ecef; border-radius: 8px; padding: 15px; margin-bottom: 20px; background-color: #ffffff; page-break-inside: avoid;">
        
        {{-- Header: Registro y Lote --}}
        <div style="background-color: #f8f9fa; padding: 10px; border-radius: 5px; margin-bottom: 15px; border-left: 5px solid #2e7d32;">
            <span style="font-weight: bold; color: #333;">Registro #{{ $index + 1 }}</span> | 
            <span style="color: #2e7d32; font-weight: bold;">Lote: {{ $lote->nombre ?? 'N/A' }}</span>
            <span style="float: right; font-size: 12px; color: #555;"><strong>Planta:</strong> {{ ucfirst($laborEntry->tipo_planta ?? 'N/A') }}</span>
        </div>

        {{-- Información completa del Lote --}}
        @if($lote)
        <table style="width: 100%; border-collapse: collapse; font-size: 11px; margin-bottom: 15px;">
            <tr style="background-color: #f1f3f5;">
                <td colspan="4" style="padding: 5px; font-weight: bold; color: #444; border-bottom: 1px solid #ddd;">Detalles Técnicos del Lote</td>
            </tr>
            <tr>
                <td style="padding: 5px; border: 1px solid #eee;"><strong>Área Total:</strong> {{ $lote->area_total ?? 0 }} ha</td>
                <td style="padding: 5px; border: 1px solid #eee;"><strong>Ciclos Cosecha:</strong> {{ $lote->ciclos_cosecha ?? 'N/A' }}</td>
                <td style="padding: 5px; border: 1px solid #eee;"><strong>Prod. Mensual:</strong> {{ $lote->produccion_mensual ?? 0 }}</td>
                <td style="padding: 5px; border: 1px solid #eee;"><strong>Palmas Prod:</strong> {{ $lote->palmas_produccion_total ?? 0 }}</td>
            </tr>
            <tr>
                <td style="padding: 5px; border: 1px solid #eee;"><strong>Ha. Producción:</strong> {{ $lote->ha_produccion_total ?? 0 }}</td>
                <td style="padding: 5px; border: 1px solid #eee;"><strong>Ha. Desarrollo:</strong> {{ $lote->ha_desarrollo_total ?? 0 }}</td>
                <td style="padding: 5px; border: 1px solid #eee;"><strong>Palmas Des.:</strong> {{ $lote->palmas_desarrollo_total ?? 0 }}</td>
                <td style="padding: 5px; border: 1px solid #eee;"><strong>Plantación ID:</strong> {{ $lote->plantacion_id ?? 'N/A' }}</td>
            </tr>
        </table>
        @else
            <p style="font-size: 11px; color: #999;">Información del lote no disponible.</p>
        @endif

        {{-- Aquí iría la lógica de los criterios que definimos anteriormente --}}
    </div>
@endforeach
        
        
        
        
        {{-- Sección 3: ÁREAS INDIVIDUALES --}}
        <div class="section">
            <h2>INFORMACIÓN DE ÁREAS INDIVIDUALES DEL LOTE </h2>

            @forelse ($visita->areas as $index => $area)
                <div class="data-card no-break">
                    <h5>Área #{{ $index + 1 }} — {{ $area->variedad ?? 'Híbrido' }}</h5>

                    <table class="data-table">
                        @if($area->variedad)
                        <tr>
                            <td>Variedad</td>
                            <td>{{ $area->variedad }}</td>
                        </tr>
                        @endif

                        @if($area->material)
                        <tr>
                            <td>Material</td>
                            <td class="text-bold text-success">{{ $area->material }}</td>
                        </tr>
                        @endif

                        @if($area->estado)
                        <tr>
                            <td>Estado</td>
                            <td>{{ $area->estado == 'produccion' ? 'Producción' : 'Desarrollo' }}</td>
                        </tr>
                        @endif

                        @if($area->anio_siembra)
                        <tr>
                            <td>Año Siembra</td>
                            <td>{{ $area->anio_siembra }}</td>
                        </tr>
                        @endif

                        @if(($area->area_total_finca_hectareas ?? 0) > 0)
                        <tr>
                            <td>Área Total Finca (Ha)</td>
                            <td>{{ number_format($area->area_total_finca_hectareas, 2) }} ha</td>
                        </tr>
                        @endif

                        @if(($area->numero_palmas_total_finca ?? 0) > 0)
                        <tr>
                            <td>N° Palmas Total Finca</td>
                            <td>{{ number_format($area->numero_palmas_total_finca) }}</td>
                        </tr>
                        @endif

                        @if(($area->area_palmas_desarrollo_hectareas ?? 0) > 0)
                        <tr>
                            <td>Área Desarrollo (Ha)</td>
                            <td>{{ number_format($area->area_palmas_desarrollo_hectareas, 2) }} ha</td>
                        </tr>
                        @endif

                        @if(($area->numero_palmas_desarrollo ?? 0) > 0)
                        <tr>
                            <td>N° Palmas Desarrollo</td>
                            <td>{{ number_format($area->numero_palmas_desarrollo) }}</td>
                        </tr>
                        @endif

                        @if(($area->area_palmas_produccion_hectareas ?? 0) > 0)
                        <tr>
                            <td>Área Producción (Ha)</td>
                            <td>{{ number_format($area->area_palmas_produccion_hectareas, 2) }} ha</td>
                        </tr>
                        @endif

                        @if(($area->numero_palmas_produccion ?? 0) > 0)
                        <tr>
                            <td>N° Palmas Producción</td>
                            <td>{{ number_format($area->numero_palmas_produccion) }}</td>
                        </tr>
                        @endif

                        @if(!is_null($area->aplica_orden_plantis))
                        <tr>
                            <td>Aplica Underplanting</td>
                            <td>{{ in_array(strtolower($area->aplica_orden_plantis), ['1','true','si','sí']) ? 'Sí' : 'No' }}</td>
                        </tr>
                        @endif

                        @if($area->estado_oren_plantis)
                        <tr>
                            <td>Estado Underplanting</td>
                            <td>{{ $area->estado_oren_plantis }}</td>
                        </tr>
                        @endif

                        @if(($area->numero_plantas_orden_plantis ?? 0) > 0)
                        <tr>
                            <td>N° Plantas Underplanting</td>
                            <td>{{ number_format($area->numero_plantas_orden_plantis) }}</td>
                        </tr>
                        @endif
                    </table>
                </div>

                @if(!$loop->last)
                    <hr class="separador">
                @endif
            @empty
                <p class="text-muted">No se registró información de área.</p>
            @endforelse
        </div>

        {{-- ===== SALTO DE PÁGINA OBLIGATORIO: SECCIÓN NUTRICIÓN ===== --}}
        <div class="break-before mt-20"></div>
        
        <div class="section">
            <h2> NUTRICIÓN EN EL CULTIVO DE PALMA DE ACEITE</h2>
            <div class="intro-text">
                En el cultivo de palma de aceite, uno de los componentes más importantes es la nutrición, ya que de ello depende directamente la sostenibilidad productiva del cultivo a corto, mediano y largo plazo. Para alcanzar las metas y rendimientos esperados en producción, es necesario realizar y dar cumplimiento al plan de nutrición. De esta manera también fortalecemos la tolerancia del cultivo a diversos ataques relacionados con plagas y enfermedades y o factores climáticos.
            </div>
        </div>
        
        @if($visita->fertilizaciones && $visita->fertilizaciones->count() > 0)
        <div class="section">
            <h3>4.1. FERTILIZACIONES APLICADAS</h3>
            
            @foreach($visita->fertilizaciones as $index => $fert)
                <div class="data-card no-break">
                    <h5>Aplicación #{{ $index + 1 }} — Diagnóstico: {{ $fert->fecha_fertilizacion ? \Carbon\Carbon::parse($fert->fecha_fertilizacion)->format('d/m/Y') : 'N/A' }}</h5>
                    
                    @if($fert->detalles && $fert->detalles->count() > 0)
                    <table class="grid-table">
                        <thead>
                            <tr>
                                <th>Fertilizante</th>
                                <th style="text-align: center;">Cantidad</th>
                                <th style="text-align: center;">Unidad</th>
                                <th>Fecha Aplicación en Campo</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($fert->detalles as $f)
                            <tr>
                                <td class="text-bold">{{ ucfirst($f->fertilizante ?? $f->nombre ?? 'N/A') }}</td>
                                <td style="text-align: center;" class="text-bold">{{ $f->cantidad ?? 'N/A' }}</td>
                                <td style="text-align: center; color: #718096;">{{ $f->unidad_medida ?? 'kg' }}</td>
                                <td>{{ $f->fecha_aplicacion ? \Carbon\Carbon::parse($f->fecha_aplicacion)->format('d/m/Y') : 'Pendiente' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @endif
                </div>
            @endforeach
        </div>
        @endif
        
        @if($visita->polinizaciones && $visita->polinizaciones->count() > 0)
        <div class="section">
            <h3>COMPONENTE DE POLINIZACIONES REALIZADAS </h3>
            
            @foreach($visita->polinizaciones as $index => $poli)
                <div class="data-card no-break">
                    <table class="data-table">
                        <tr>
                            <td>Fecha de Muestreo</td>
                            <td>{{ $poli->fecha ? \Carbon\Carbon::parse($poli->fecha)->format('d/m/Y') : 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td>N° Pases Realizados</td>
                            <td>{{ $poli->n_pases ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td>Ciclos de Ronda</td>
                            <td>{{ $poli->ciclos_ronda ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td>Inductor (ANA)</td>
                            <td>{{ $poli->ana ?? 'N/A' }} <span style="color:#718096;">({{ $poli->tipo_ana ?? 'N/A' }})</span></td>
                        </tr>
                        <tr>
                            <td>Mezcla con Talco</td>
                            <td>{{ $poli->talco ?? '0' }} kg</td>
                        </tr>
                    </table>
                </div>
            @endforeach
        </div>
        @endif
        
        {{-- ===== SECCIÓN 5: ESTADO SANITARIO ===== --}}
        @if($visita->sanidades && $visita->sanidades->count() > 0)
        <div class="section">
            <h2> ESTADO SANITARIO Y ALERTAS FITOSANITARIAS</h2>
            
            @foreach($visita->sanidades as $sanidad)
                <div class="data-card no-break" style="border-left-color: #8c2d19;"> {{-- Acento rojizo institucional para sanidad --}}
                    @php
                        $sanidadData = [];
                        if(isset($sanidad->censo_enfermedades)) {
                            $sanidadData[] = ['Censo de enfermedades ejecutado', $sanidad->censo_enfermedades ? 'Sí' : 'No'];
                        }
                        if(!empty($sanidad->ciclos_lectura_enfermedades)) {
                            $sanidadData[] = ['Ciclos lectura enfermedades', $sanidad->ciclos_lectura_enfermedades];
                        }
                        if(!empty($sanidad->ciclos_lectura_plagas)) {
                            $sanidadData[] = ['Ciclos lectura plagas', $sanidad->ciclos_lectura_plagas];
                        }
                        if(!empty($sanidad->otros)) {
                            $sanidadData[] = ['Otros Hallazgos', $sanidad->otros];
                        }
                    @endphp
                    
                    @if(count($sanidadData) > 0)
                    <table class="data-table">
                        @foreach($sanidadData as $data)
                        <tr>
                            <td>{{ $data[0] }}</td>
                            <td>{{ is_array($data[1]) ? implode(', ', $data[1]) : $data[1] }}</td>
                        </tr>
                        @endforeach
                    </table>
                    @endif
                    
                    {{-- Enfermedades Detectadas --}}
                    @if($sanidad->enfermedades && $sanidad->enfermedades->count() > 0)
                    <h4>Enfermedades Detectadas Dinámicas:</h4>
                    <table class="grid-table">
                        <thead>
                            <tr style="background-color: #742a2a; color: white;">
                                <th>Nombre Científico / Común</th>
                                <th style="text-align: center;">Incidencia Estado (%)</th>
                                <th>Observación Específica</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sanidad->enfermedades as $enf)
                            <tr>
                                <td class="text-bold">{{ $enf->nombre_enfermedad ?? '-' }}</td>
                                <td style="text-align: center;" class="text-bold text-italic">{{ $enf->estado ?? '-' }}%</td>
                                <td>{{ $enf->observaciones ?? '-' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @endif
                    
                    {{-- Plagas Detectadas --}}
                    @if($sanidad->plagas && $sanidad->plagas->count() > 0)
                    <h4>Plagas Detectadas Dinámicas:</h4>
                    <table class="grid-table">
                        <thead>
                            <tr style="background-color: #742a2a; color: white;">
                                <th>Nombre Plaga</th>
                                <th style="text-align: center;">Nivel Macroscópico</th>
                                <th>Estado de Desarrollo (Instar)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sanidad->plagas as $pla)
                            <tr>
                                <td class="text-bold">{{ $pla->nombre_plaga ?? '-' }}</td>
                                <td style="text-align: center;">{{ $pla->estado ?? '-' }}</td>
                                <td class="text-italic">{{ $pla->instar ?? 'No registra estado larval o instar' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @endif
                    
                    {{-- Trampas de Palmarum --}}
                    @if($sanidad->trampas && $sanidad->trampas->count() > 0)
                    <h4>Monitoreo Crítico: Trampas de Rhynchophorus palmarum:</h4>
                    <table class="grid-table">
                        <thead>
                            <tr style="background-color: #4a5568; color: white;">
                                <th>Ciclos de Lectura</th>
                                <th style="text-align: center;">Machos Capturados</th>
                                <th style="text-align: center;">Hembras Capturadas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sanidad->trampas as $trampa)
                            <tr>
                                <td>{{ $trampa->cycles ?? $trampa->ciclos ?? '-' }}</td>
                                <td style="text-align: center;" class="text-bold">{{ $trampa->machos_capturados ?? '0' }}</td>
                                <td style="text-align: center;" class="text-bold">{{ $trampa->hembras_capturadas ?? '0' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @endif
                    
                    @if(!empty($sanidad->observaciones))
                    <div class="observations">
                        <strong>Anotaciones Técnicas de Sanidad:</strong><br>
                        {{ $sanidad->observaciones }}
                    </div>
                    @endif
                </div>
            @endforeach
        </div>
        @endif
        
        {{-- ===== SALTO DE PÁGINA OBLIGATORIO: RECORRIDO Y LABORES ===== --}}
        

       
        
       {{-- 7. SECCIÓN LABORES DE CULTIVO (PDF) --}}
@if($visita->laboresCultivo && $visita->laboresCultivo->count() > 0)
<div class="section" style="margin-top: 20px;">
    <h2 style="color: #1e4620; border-bottom: 2px solid #2e7d32; padding-bottom: 10px;">EVALUACIÓN DE LABORES DE CULTIVO</h2>

    @php
        // MISMA CONFIGURACIÓN QUE EN TU VISTA WEB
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
            'drenajes' => [1 => 'Cuenta con sistema de drenajes', 2 => 'Realiza mantenimiento', 3 => 'Cuenta con paso mular']
        ];
    @endphp

    @foreach ($visita->laboresCultivo as $index => $laborEntry)
        <div class="data-card" style="border: 1px solid #e9ecef; border-radius: 8px; padding: 15px; margin-bottom: 20px; background-color: #ffffff; page-break-inside: avoid;">
            
            <div style="background-color: #f8f9fa; padding: 10px; border-radius: 5px; margin-bottom: 15px; border-left: 5px solid #2e7d32;">
                <span style="font-weight: bold; color: #333;">Registro #{{ $index + 1 }}</span> | 
                <span style="color: #2e7d32; font-weight: bold;">Lote: {{ $laborEntry->lote->nombre ?? 'N/A' }}</span>
                <span style="float: right; font-size: 12px; color: #555;"><strong>Planta:</strong> {{ ucfirst($laborEntry->tipo_planta ?? 'N/A') }}</span>
            </div>

            {{-- TABLA DE DETALLES TÉCNICOS IGUAL QUE EN WEB --}}
            <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
                @foreach ($criteriosConfig as $campo => $criterios)
                    @php
                        // Obtenemos el porcentaje de cumplimiento desde el modelo laborEntry
                        $porcentaje = $laborEntry->$campo ?? 0;
                        // Filtramos los detalles de la base de datos para este bloque
                        $detallesSeleccionados = $laborEntry->detalles->where('bloque_labor', $campo);
                    @endphp
                    
                    <tr>
                        <td style="padding: 8px; border: 1px solid #eee; width: 30%; background-color: #fcfcfc;">
                            <div style="font-weight: bold; font-size: 11px;">{{ ucfirst(str_replace('_', ' ', $campo)) }}</div>
                            <div style="font-size: 12px; color: {{ $porcentaje > 0 ? '#28a745' : '#6c757d' }}; font-weight: bold;">
                                {{ number_format($porcentaje, 2) }}%
                            </div>
                        </td>
                        <td style="padding: 8px; border: 1px solid #eee; width: 70%; font-size: 10px;">
                            @if($detallesSeleccionados->count() > 0)
                                <ul style="margin: 0; padding-left: 15px;">
                                    @foreach($detallesSeleccionados as $detalle)
                                        <li style="margin-bottom: 2px;">
                                            {{ $criterios[$detalle->criterio_index] ?? 'Criterio '.$detalle->criterio_index }}
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <span style="color: #999; font-style: italic;">Sin ítems marcados</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </table>
        </div>
    @endforeach
</div>
@endif  
        {{-- Sección 8: EVALUACIÓN DE COSECHA --}}
        @if($visita->evaluacionCosechaCampo && $visita->evaluacionCosechaCampo->count() > 0)
        <div class="section">
            <h2> AUDITORÍA DE CALIDAD DE COSECHA EN CAMPO</h2>
            
            @foreach($visita->evaluacionCosechaCampo as $index => $evaluacion)
                <div class="data-card no-break">
                    <table class="data-table">
                        @if(!empty($evaluacion->variedad_fruto))
                        <tr>
                            <td>Variedad del Fruto Evaluado</td>
                            <td class="text-bold">{{ ucfirst($evaluacion->variedad_fruto) }}</td>
                        </tr>
                        @endif
                        
                        @if(!empty($evaluacion->cantidad_racimos))
                        <tr>
                            <td>Muestra (Cantidad de Racimos)</td>
                            <td class="text-bold">{{ $evaluacion->cantidad_racimos }} uds</td>
                        </tr>
                        @endif
                        
                        @if(isset($evaluacion->verde))
                        <tr>
                            <td>Porcentaje de Racimos Verdes</td>
                            <td style="color:#c53030;">{{ $evaluacion->verde }}%</td>
                        </tr>
                        @endif
                        
                        @if(isset($evaluacion->maduro))
                        <tr>
                            <td>Porcentaje de Racimos Maduros</td>
                            <td style="color:#2f855a;" class="text-bold">{{ $evaluacion->maduro }}% (Óptimo)</td>
                        </tr>
                        @endif
                        
                        @if(isset($evaluacion->sobremaduro))
                        <tr>
                            <td>Porcentaje Sobre-maduros</td>
                            <td>{{ $evaluacion->sobremaduro }}%</td>
                        </tr>
                        @endif
                        
                        @if(isset($evaluacion->pedunculo))
                        <tr>
                            <td>Frecuencia Pedúnculo Largo</td>
                            <td>{{ $evaluacion->pedunculo }}%</td>
                        </tr>
                        @endif
                        
                        @if(!empty($evaluacion->conformacion))
                        <tr>
                            <td>Conformación Estructural Racimo</td>
                            <td>{{ $evaluacion->conformacion }}</td>
                        </tr>
                        @endif
                    </table>
                    
                    @if(!empty($evaluacion->observaciones))
                    <div class="observations">
                        <strong>Comentarios del Evaluador de Cosecha:</strong> {{ $evaluacion->observaciones }}
                    </div>
                    @endif
                </div>
            @endforeach
        </div>
        @endif
         
        {{-- Sección 9: DESCRIPCIÓN DE LA VISITA --}}
        <div class="section">
            <h2> DESCRIPCIÓN DE LA VISITA</h2>
            @php
                $fechaVisita = $visita->fecha ? \Carbon\Carbon::parse($visita->fecha)->format('d/m/Y') : 'N/A';
                $nombreFinca = $visita->plantacion->nombre ?? 'No especificado';
            @endphp
            <div class="intro-text">
                Se realizó un recorrido de campo el {{ $fechaVisita }}, en compañía del administrador y representantes de la unidad de asistencia. La visita se realizó en la plantación {{ $nombreFinca }} con el objetivo de hacer un diagnóstico de las labores del cultivo relacionadas con la cosecha, labores de mantenimiento, y sanidad del cultivo.
            </div>
        </div>
        
        {{-- ===== SECCIÓN CONCLUSIONES, RECOMENDACIONES Y FIRMAS ===== --}}
        @if($visita->cierreVisita && !empty($visita->cierreVisita->observaciones_finales))
        <div class="section no-break">
            <h2> OBSERVACIONES FINALES</h2>
            <div class="intro-text" style="background-color: #f8fafc; padding: 12px; border-radius: 4px; border: 1px solid #e2e8f0;">
                {{ $visita->cierreVisita->observaciones_finales }}
            </div>
        </div>
        @endif
        
        @if($visita->cierreVisita && !empty($visita->cierreVisita->recomendaciones))
        <div class="section no-break">
            <h2>11. RECOMENDACIONES TÉCNICAS</h2>
            <div class="intro-text" style="background-color: #f0fdf4; padding: 12px; border-radius: 4px; border: 1px solid #dcfce7; color: #14532d;">
                {{ $visita->cierreVisita->recomendaciones }}
            </div>
        </div>
        @endif
        
        {{-- PANEL DE FIRMAS ASÍNCROAS --}}
        @if($visita->cierreVisita && 
           (!empty($visita->cierreVisita->firma_responsable) || 
            !empty($visita->cierreVisita->firma_recibe) || 
            !empty($visita->cierreVisita->firma_testigo)))
        <div class="firmas-container no-break">
            <h3>VALIDACIÓN Y CONFORMIDAD DEL REPORTE</h3>
            
            <div style="margin-top: 25px;">
                @if(!empty($visita->cierreVisita->firma_responsable))
                <div class="firma-item">
                    <div class="firma-label">Técnico Responsable</div>
                    <img src="{{ $visita->cierreVisita->firma_responsable }}" class="firma-img" alt="Firma Responsable">
                    <div class="firma-line"></div>
                </div>
                @endif
                
                @if(!empty($visita->cierreVisita->firma_recibe))
                <div class="firma-item">
                    <div class="firma-label">Representante Finca</div>
                    <img src="{{ $visita->cierreVisita->firma_recibe }}" class="firma-img" alt="Firma Recibe">
                    <div class="firma-line"></div>
                </div>
                @endif
                
                @if(!empty($visita->cierreVisita->firma_testigo))
                <div class="firma-item">
                    <div class="firma-label">Testigo Autorizado</div>
                    <img src="{{ $visita->cierreVisita->firma_testigo }}" class="firma-img" alt="Firma Testigo">
                    <div class="firma-line"></div>
                </div>
                @endif
            </div>
        </div>
        @endif
        
        {{-- ===== SECCIÓN: REGISTRO FOTOGRÁFICO DE EVIDENCIAS ===== --}}
@if($visita->cierreVisita && $visita->cierreVisita->imagenes)
    @php
        $imagenes = is_array($visita->cierreVisita->imagenes) 
            ? $visita->cierreVisita->imagenes 
            : json_decode($visita->cierreVisita->imagenes, true);
    @endphp
    
    @if(!empty($imagenes))
    <div class="section">
        <div class="break-before"></div>
        <h2 style="text-align: center; border-bottom: none; margin-bottom: 25px; color:#1e4620;">REGISTRO FOTOGRÁFICO DE LA VISITA</h2>
        
        <div class="galeria-imagenes">
            @foreach($imagenes as $index => $item)
                @php
                    $url = $item['base64'] ?? '';
                    $desc = $item['descripcion'] ?? 'Sin descripción';
                @endphp
                
                {{-- Contenedor de imagen grande (1 por página o 1 por bloque) --}}
                <div style="width: 100%; margin-bottom: 40px; text-align: center; page-break-inside: avoid;">
                    
                    {{-- Imagen al 90-100% del ancho --}}
                    <img src="{{ $url }}" 
                         alt="Foto {{ $index + 1 }}" 
                         style="width: 100%; max-height: 500px; object-fit: contain; border-radius: 5px; border: 1px solid #ccc; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                    
                    {{-- Descripción debajo --}}
                    <div style="font-size: 13px; color: #333; margin-top: 10px; padding: 10px; background: #f9f9f9; border: 1px solid #eee; text-align: left;">
                        <strong>Foto {{ $index + 1 }}:</strong> {{ $desc }}
                    </div>
                </div>

                {{-- Salto de página opcional cada 2 fotos si son muy grandes --}}
                @if(($index + 1) % 2 == 0 && !$loop->last)
                    <div class="break-before"></div>
                @endif
            @endforeach
        </div>
    </div>
    @endif
@endif
        
    </div> {{-- Cierre .content --}}
    
    {{-- COMPONENTE DE PAGINACIÓN FLOTANTE --}}
    <div class="page-number">
        Página <span class="pagenum"></span>
    </div>
</body>
</html>