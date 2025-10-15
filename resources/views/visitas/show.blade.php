@extends('layouts.app')

@section('content')
<style>
    :root {
        --agro-primary: #2e7d32;
        --agro-soft: #f1f8e9;
        --agro-dark: #1b5e20;
        --card-shadow: 0 4px 20px rgba(0,0,0,0.08);
    }

    body {
        background-color: #f4f7f6;
        font-family: 'Inter', -apple-system, sans-serif;
    }

    .main-container {
        width: 90%;
        margin: 2rem auto;
         margin-left: 1px;
    }

    /* HEADER CARD */
    .header-card {
        background: linear-gradient(135deg, var(--agro-dark) 0%, var(--agro-primary) 100%);
        border: none;
        border-radius: 15px;
        color: white;
    }

    /* INFO CARDS */
    .info-label {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--agro-primary);
        font-weight: 700;
        margin-bottom: 5px;
    }

    .info-value {
        font-size: 1rem;
        font-weight: 600;
        color: #2c3e50;
        padding: 12px;
        background: var(--agro-soft);
        border-radius: 8px;
        border-left: 4px solid var(--agro-primary);
    }

    /* OFFLINE & ACTIONS CARDS */
    .card-action {
        border: none;
        border-radius: 12px;
        transition: transform 0.3s ease;
    }

    .card-action:hover {
        transform: translateY(-5px);
    }

    /* NAVEGACIÓN DE SECCIONES */
    .section-selector {
        background: white;
        border: 2px solid var(--agro-primary);
        border-radius: 12px;
        overflow: hidden;
    }

    .form-select-custom {
        border: none;
        padding: 15px;
        font-weight: 600;
        color: var(--text-dark);
    }

    /* MAPA */
    #map {
        height: 450px;
        width: 100%;
        border-radius: 0 0 12px 12px;
        z-index: 1;
    }

    .history-item {
        border-left: 3px solid var(--agro-primary);
        margin-bottom: 10px;
        transition: background 0.2s;
    }

    .history-item:hover {
        background: #f1f8e9;
    }

     @media (max-width: 768px) {
        .dashboard-header {
            text-align: center;
        }
        .main-container {
            margin-top: 10px;
            width: 400px !important;
            margin-left: -20px;
        }
    }


</style>

<div class="main-container" style=" margin-left: 30px !important;">
    <div class="card header-card shadow mb-4"  style="margin-top: -50px";>
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap"">
                <div >
                    <h2 class="mb-1"><i class="fas fa-file-invoice me-3"></i>Expediente de Visita</h2>
                    <p class="mb-0 opacity-75">Gestión técnica y supervisión de actividades agronómicas</p>
                </div>
                <div class="badge bg-white text-success p-3 fs-5 shadow-sm">
                    <i class="fas fa-fingerprint me-2"></i>Folio: #{{ $visita->id }}
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-7">
            <div class="card shadow-sm border-0 mb-4" style="border-radius: 15px;">
                <div class="card-header bg-white py-3 border-bottom">
                    <h5 class="mb-0 text-dark fw-bold"><i class="fas fa-database me-2 text-success"></i>Datos Generales</h5>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="info-label">Fecha Programada</div>
                            <div class="info-value"><i class="far fa-calendar-check me-2"></i>{{ $visita->fecha }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-label">Tipo de Intervención</div>
                            <div class="info-value"><i class="fas fa-microscope me-2"></i>{{ $visita->tipo_visita }}</div>
                        </div>
                        <div class="col-12">
                            <div class="info-label">Proveedor / Entidad</div>
                            <div class="info-value"><i class="fas fa-leaf me-2"></i>{{ $visita->proveedor->proveedor_nombre }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-label">Técnico Asignado</div>
                            <div class="info-value"><i class="fas fa-user-tie me-2"></i>{{ $visita->tecnico->name }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-label">Estado Actual</div>
                            @php
                                $statusColor = match($visita->estado) {
                                    'finalizada' => 'success',
                                    'en_ejecucion' => 'warning',
                                    default => 'secondary'
                                };
                            @endphp
                            <div class="info-value bg-{{ $statusColor }} text-white border-0 text-center">
                                <i class="fas fa-sync fa-spin me-2 small"></i>{{ strtoupper($visita->estado) }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if(Auth::check() && in_array(Auth::user()->rol, [1,2]))
            <div class="card card-action bg-dark text-white mb-4">
                <div class="card-body d-flex align-items-center p-4">
                    <div class="flex-shrink-0">
                        <i class="fas fa-wifi-slash fa-3x opacity-50"></i>
                    </div>
                   <div class="flex-grow-1 ms-4">
                        <h5 class="mb-1">Modo de Trabajo Offline</h5>
                        <p class="small mb-2 opacity-75">¿Sin internet en campo? Gestiona lotes y descarga datos.</p>
                        
                    
                        <a href="{{ url('/offline/gestion-lotes?visita_id=' . $visita->id) }}" 
                            class="btn btn-outline-info btn-sm rounded-pill px-4" 
                            target="_blank"
                            onclick="guardarLotesOffline({{ json_encode($visita) }})">
                                <i class="fas fa-download me-2"></i>Comenzar Visita Offline
                            </a>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <div class="col-lg-5">
            @if ($visita->estado !== 'finalizada')
                <div class="card shadow-sm border-0 mb-4 bg-white" style="border-radius: 15px;">
                    <div class="card-body p-4 text-center">
                        <a href="{{ route('lotes.create', ['visita_id' => $visita->id]) }}" class="btn btn-success w-100 py-3 fw-bold rounded-3">
    COMENZAR VISITA AHORA
</a>
                        @if ($visita->estado === 'pendiente')
                            <div class="mb-3"><i class="fas fa-play-circle fa-4xl text-success"></i></div>
                            <h4 class="fw-bold">Iniciar Operación</h4>
                            <p class="text-muted small">Al comenzar, la visita pasará a estado de ejecución activa.</p>
                            <form action="{{ route('visitas.iniciar_agronomica', $visita->id) }}" method="POST">
                                @csrf @method('PUT')
                                <button class="btn btn-success w-100 py-3 fw-bold rounded-3">
                                    COMENZAR VISITA AHORA
                                </button>
                            </form>
                        @else
                            
    @endif

                    </div>
                </div>
            @endif

            <div class="card shadow-sm border-0 mb-4" style="border-radius: 15px;">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="mb-0 fw-bold"><i class="fas fa-history me-2 text-info"></i>Historial en esta Plantación</h6>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse ($visita->plantacion->visitas->where('id', '!=', $visita->id)->take(4) as $otraVisita)
                            <a href="{{ route('visitas.show', $otraVisita->id) }}" class="list-group-item list-group-item-action history-item border-0">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <span class="small fw-bold">ID #{{ $otraVisita->id }}</span><br>
                                        <small class="text-muted">{{ $otraVisita->fecha }}</small>
                                    </div>
                                    <span class="badge bg-{{ $otraVisita->estado === 'finalizada' ? 'success' : 'warning' }} rounded-pill">
                                        {{ $otraVisita->estado }}
                                    </span>
                                </div>
                            </a>
                        @empty
                            <div class="p-4 text-center text-muted small">Sin antecedentes previos.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-4" style="border-radius: 15px; overflow: hidden;">
        <div class="card-header bg-white py-3 border-bottom">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold text-success"><i class="fas fa-map-marked-alt me-2"></i>Referencia Geográfica de Campo</h5>
                <span class="small text-muted" id="coordenadas-display">
                    {{ $visita->plantacion->geolocalizacion ?? 'Sin GPS' }}
                </span>
            </div>
        </div>
        <div class="card-body p-0">
            <div id="map"></div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mt-5 pb-5">
       <button> <a href="{{ route('visitas.index') }}">
            <i class="fas fa-chevron-left me-2"></i>Listado de Visitas
        </a></button> <br><br>
        <a href="{{ route('visitas.detalle', $visita->id) }}" class="btn btn-info text-white px-4">
            Auditar Detalle Completo <i class="fas fa-search-plus ms-2"></i>
        </a>
    </div>
</div>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script src="{{ asset('js/app.js') }}"></script>
<script>
const STORE_NAME = 'lotes';
    function openDB() {
    return new Promise((resolve, reject) => {
        const request = indexedDB.open("bucareli_compra-fruto", 1);

        request.onupgradeneeded = function (event) {
            const db = event.target.result;
            // Creamos los dos almacenes si no existen
            if (!db.objectStoreNames.contains('lotes')) {
                db.createObjectStore('lotes', { keyPath: 'id' });
            }
            if (!db.objectStoreNames.contains('areas')) {
                db.createObjectStore('areas', { keyPath: 'local_id' }); // Usamos local_id para áreas
            }
        };

        request.onsuccess = (event) => resolve(event.target.result);
        request.onerror = (event) => reject('Error abriendo IndexedDB');
    });
}
window.openDB = openDB;


document.addEventListener('DOMContentLoaded', function() {
    const geo = "{{ $visita->plantacion->geolocalizacion ?? '' }}";
    const map = L.map('map').setView([4.5709, -74.2973], 6);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    if (geo && geo.includes(',')) {
        const [lat, lon] = geo.split(',').map(c => parseFloat(c.trim()));
        if (!isNaN(lat) && !isNaN(lon)) {
            const marker = L.marker([lat, lon]).addTo(map);
            marker.bindPopup(`
                <div class="p-2">
                    <strong class="text-success">Lugar de Visita</strong><br>
                    ${lat}, ${lon}
                </div>
            `).openPopup();
            map.setView([lat, lon], 14);
        }
    }
});

async function guardarVisitaOffline(visita) {
    localStorage.setItem('visita_active', JSON.stringify(visita));
    try {
        const response = await fetch(`/api/catalogo-lotes/${visita.plantacion_id}`);
        if (!response.ok) throw new Error("No se pudieron obtener los datos del servidor");
        const lotes = await response.json();

        const db = await window.openDB();
        const tx = db.transaction(STORE_NAME, 'readwrite');
        const store = tx.objectStore(STORE_NAME);
        
        await store.clear();
        lotes.forEach(lote => store.put(lote));

        alert("Modo Offline habilitado. Lotes descargados.");
    } catch (error) {
        console.error("Error:", error);
        alert("Error al descargar lotes: " + error.message);
    }
}

function guardarLoteOffline(lote) {
    localStorage.setItem('lote_active', JSON.stringify(lote));
}

async function guardarLotesOffline(visita) {

    try {

        const response = await fetch(
            `/api/catalogo-lotes/${visita.plantacion_id}`
        );

        const lotes = await response.json();

        console.log("LOTES:", lotes);

        // Lo puedes dejar porque seguramente otras pantallas lo usan
        localStorage.setItem(
            "lotes_active",
            JSON.stringify(lotes)
        );

        // También puedes dejar estos
        localStorage.setItem(
            "visita_activa",
            JSON.stringify(visita)
        );

        localStorage.setItem(
            "plantacion_activa",
            JSON.stringify(visita.plantacion)
        );

        localStorage.setItem(
            "proveedor_activo",
            JSON.stringify(visita.proveedor)
        );

        localStorage.setItem(
            "tecnico_activo",
            JSON.stringify(visita.tecnico)
        );

        // ⭐ ESTE ES EL NUEVO BLOQUE
        const offlineData = {

            visita: {
                id: visita.id,
                fecha: visita.fecha,
                proveedor_id: visita.proveedor_id,
                plantacion_id: visita.plantacion_id,
                ubicacion: visita.ubicacion,
                tecnico_campo: visita.tecnico_campo,
                tipo_visita: visita.tipo_visita,
                recibio_visita: visita.recibio_visita,
                planificacion_id: visita.planificacion_id,
                estado: visita.estado
            },

            proveedor: visita.proveedor,

            plantacion: visita.plantacion,

            tecnico: visita.tecnico,

            lotes: lotes

        };

        localStorage.setItem(
            "offline_data",
            JSON.stringify(offlineData)
        );

        console.log("DATOS OFFLINE GUARDADOS");
        console.log(offlineData);

    } catch (e) {

        console.error(e);

    }

}


document.addEventListener('DOMContentLoaded', () => {
    const btn = document.getElementById('btn-habilitar-offline');
    
    if (btn) {
        btn.addEventListener('click', async (e) => {
            e.preventDefault(); // Detenemos la navegación automática
            
            // 1. Abrimos una ventana "placeholder" inmediata (esto evita bloqueos)
            const nuevaVentana = window.open("", "_blank");
            nuevaVentana.document.write("<h3>Descargando datos, por favor espera...</h3>");

            try {
                // 2. Ejecutamos la lógica de descarga
                const visitaData = JSON.parse(btn.getAttribute('data-visita'));
                await guardarVisitaOffline(visitaData);
                
                // 3. Cuando los datos están listos, redirigimos la ventana
                nuevaVentana.location.href = btn.getAttribute('href');
            } catch (error) {
                nuevaVentana.close();
                alert("Error al preparar el modo offline. Revisa tu conexión.");
            }
        });
    }
});

</script>


<style>
.card {
    border-radius: 15px;
    overflow: hidden;
}

.card-header {
    border-radius: 15px 15px 0 0 !important;
}

.form-control, .form-select {
    border-radius: 10px !important;
    border: 2px solid #e9ecef !important;
    transition: all 0.3s ease;
}

.form-control:focus, .form-select:focus {
    border-color: #36b9cc !important;
    box-shadow: 0 0 0 0.2rem rgba(54, 185, 204, 0.25) !important;
}

.btn-success {
    background: linear-gradient(45deg, #28a745, #20c997);
    border: none;
    border-radius: 10px;
    padding: 12px 30px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-success:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(40, 167, 69, 0.3);
}

.btn-outline-secondary {
    border-radius: 10px;
    padding: 12px 30px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.alert {
    border-radius: 10px;
    border: none;
}

.bg-light {
    background-color: #f8f9fa !important;
    border-radius: 10px;
}

.list-group-item {
    border-radius: 8px !important;
    margin-bottom: 5px;
    border: 1px solid #e9ecef !important;
}

/* Responsive */
@media (max-width: 768px) {
    .container-fluid {
        padding: 10px !important;
        width: 115%;
        margin-left: -40px
    }
    
    .card-body {
        padding: 20px !important;
    }
    
    .btn-lg {
        padding: 10px 20px !important;
        font-size: 0.9rem;
    }
    
    .form-control-lg {
        font-size: 0.9rem !important;
    }
    
    .col-md-6 {
        margin-bottom: 1rem;
    }
    
    #map {
        height: 300px !important;
    }
}

@media (max-width: 576px) {
    #map {
        height: 250px !important;
    }
    
    .input-group.input-group-lg {
        flex-direction: column;
    }
    
    .input-group.input-group-lg .form-select {
        border-radius: 10px !important;
        margin-bottom: 10px;
    }
    
    .input-group.input-group-lg .btn {
        border-radius: 10px !important;
        width: 100%;
    }
}
</style>

<!-- Leaflet CSS & JS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {

    // =========================
    //  🗺️ MAPA SIMPLE LEAFLET
    // =========================
    const geo = "{{ $visita->plantacion->geolocalizacion ?? '' }}";
    const map = L.map('map').setView([4.5709, -74.2973], 6); // Vista inicial: Colombia

    // Capa base OpenStreetMap
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 18,
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    if (geo && geo.includes(',')) {
        const [lat, lon] = geo.split(',').map(v => parseFloat(v.trim()));

        if (!isNaN(lat) && !isNaN(lon)) {
            const marker = L.marker([lat, lon]).addTo(map);

            // Popup con información básica
            const popupContent = `
                <div style="min-width: 260px;">
                    <h4>📍 Visita Social</h4>
                    <p><strong>🌱 Plantación:</strong> {{ $visita->plantacion->nombre ?? 'N/A' }}</p>
                    <p><strong>🏢 Proveedor:</strong> {{ $visita->proveedor->proveedor_nombre ?? 'N/A' }}</p>
                    <p><strong>👨‍💼 Técnico:</strong> {{ $visita->tecnico->name ?? 'N/A' }}</p>
                    <p><strong>📅 Fecha:</strong> {{ $visita->fecha }}</p>
                    <div style="font-family: monospace;">
                        <strong>Coordenadas:</strong><br>
                        Lat: ${lat.toFixed(6)}<br>
                        Lon: ${lon.toFixed(6)}
                    </div>
                </div>
            `;
            marker.bindPopup(popupContent).openPopup();

            // Centrar en la ubicación
            map.setView([lat, lon], 15);

            // Círculo decorativo
            L.circle([lat, lon], {
                color: '#2e7d32',
                fillColor: '#4caf50',
                fillOpacity: 0.15,
                radius: 100,
                weight: 1
            }).addTo(map);

            // Mostrar coordenadas en texto
            const coordText = document.getElementById('coordenadas');
            if (coordText) {
                coordText.textContent = `${lat.toFixed(6)}, ${lon.toFixed(6)}`;
                coordText.style.fontFamily = 'Courier New, monospace';
                coordText.style.color = '#2e7d32';
            }

        } else {
            mostrarMapaSinUbicacion();
        }
    } else {
        mostrarMapaSinUbicacion();
    }

    function mostrarMapaSinUbicacion() {
        const center = map.getCenter();
        L.marker(center).addTo(map)
            .bindPopup("<b>⚠️ Ubicación no disponible</b><br>Actualice las coordenadas de la plantación.")
            .openPopup();

        const coordText = document.getElementById('coordenadas');
        if (coordText) {
            coordText.textContent = 'Coordenadas no disponibles';
            coordText.style.color = '#e74a3b';
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
    const btn = document.getElementById('btn-offline');
    if (btn) {
        btn.addEventListener('click', (event) => {
            const visita = JSON.parse(btn.getAttribute('data-visita'));
            guardarVisitaOffline(visita);
        });
    }
});

});


</script>

@endsection