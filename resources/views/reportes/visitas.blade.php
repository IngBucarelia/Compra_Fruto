@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header" style="background: linear-gradient(90deg, #0a2415 0%, #1a4a2a 50%, #0a2415 100%);">
            <h4 class="mb-0 text-white">
                <i class="fas fa-file-excel me-2"></i>
                Reporte de Visitas
            </h4>
        </div>
        <div class="card-body">
            <!-- Mensajes de error/success -->
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- ============================================================ -->
            <!-- EXPORTAR A EXCEL - IGUAL COMO LO TENÍAS -->
            <!-- ============================================================ -->
            <form action="{{ route('reportes.visitas.excel') }}" method="POST" id="formReporte">
                @csrf
                
                <div class="row g-4">
                    <div class="col-md-5">
                        <div class="form-group">
                            <label class="fw-bold mb-2" style="color: #1a4a2a;">
                                <i class="fas fa-calendar-start me-2" style="color: #4caf50;"></i>
                                Fecha Inicio
                            </label>
                            <input type="date" 
                                   name="fecha_inicio" 
                                   id="fecha_inicio"
                                   class="form-control form-control-lg" 
                                   style="border-radius: 12px; border: 2px solid #e8f5e9;"
                                   required>
                        </div>
                    </div>
                    
                    <div class="col-md-5">
                        <div class="form-group">
                            <label class="fw-bold mb-2" style="color: #1a4a2a;">
                                <i class="fas fa-calendar-end me-2" style="color: #4caf50;"></i>
                                Fecha Fin
                            </label>
                            <input type="date" 
                                   name="fecha_fin" 
                                   id="fecha_fin"
                                   class="form-control form-control-lg" 
                                   style="border-radius: 12px; border: 2px solid #e8f5e9;"
                                   required>
                        </div>
                    </div>
                    
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-success btn-lg w-100" 
                                style="border-radius: 12px; background: linear-gradient(135deg, #2e7d32, #1a4a2a);">
                            <i class="fas fa-file-excel me-2"></i>
                            Exportar
                        </button>
                    </div>
                </div>

                <!-- Información adicional -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="alert alert-info" style="background: #e8f5e9; border-color: #a5d6a7; border-radius: 12px;">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-info-circle me-3" style="font-size: 24px; color: #2e7d32;"></i>
                                <div>
                                    <strong class="d-block" style="color: #1a4a2a;">Información del reporte</strong>
                                    <span style="color: #4a6a4a; font-size: 14px;">
                                        El reporte incluirá: Proveedor, Plantación, Lote, Áreas, Fertilización, 
                                        Polinización, Sanidad, Suelo, Labores, Evaluación de Cosecha, 
                                        Observaciones y Recomendaciones.
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            <!-- ============================================================ -->
            <!-- TABLA CON FILTROS EN TIEMPO REAL -->
            <!-- ============================================================ -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card" style="border-radius: 12px; border: 1px solid #e8f5e9;">
                        <div class="card-header" style="background: #f5f9f5; border-radius: 12px 12px 0 0;">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <h6 class="mb-0" style="color: #1a4a2a;">
                                    <i class="fas fa-list me-2" style="color: #4caf50;"></i>
                                    Listado de Visitas
                                </h6>
                                <div class="d-flex flex-wrap gap-2">
                                    <!-- Buscador en tiempo real -->
                                    <input type="text" id="buscadorTabla" class="form-control form-control-sm" 
                                           placeholder="Buscar..." 
                                           style="border-radius: 8px; border: 2px solid #e8f5e9; width: 200px; height: 34px;">
                                    
                                    <!-- Filtro por Estado -->
                                    <select id="filtroEstadoTabla" class="form-select form-select-sm" 
                                            style="border-radius: 8px; border: 2px solid #e8f5e9; width: 150px; height: 34px;">
                                        <option value="">Todos los estados</option>
                                        <option value="pendiente">Pendiente</option>
                                        <option value="en_ejecucion">En Ejecución</option>
                                        <option value="finalizada">Finalizada</option>
                                        <option value="cancelada">Cancelada</option>
                                    </select>
                                    
                                    <!-- Contador -->
                                    <span class="badge" style="background: #1a4a2a; color: white; padding: 6px 12px; border-radius: 8px; display: flex; align-items: center; height: 34px;">
                                        <i class="fas fa-database me-1"></i>
                                        <span id="totalRegistros">{{ $visitas->count() }}</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive" style="margin-bottom:130px !important">
                                <table class="table table-hover mb-0" id="tablaVisitas" >
                                    <thead style="background: #e8f5e9;">
                                        <tr>
                                            <th>Fecha</th>
                                            <th>Proveedor</th>
                                            <th>Plantación</th>
                                            <th>Técnico</th>
                                            <th>Estado</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tablaBody">
                                        @forelse($visitas as $visita)
                                            <tr data-estado="{{ $visita->estado ?? '' }}">
                                                <td>{{ \Carbon\Carbon::parse($visita->fecha)->format('d/m/Y') }}</td>
                                                <td>{{ $visita->proveedor->proveedor_nombre ?? 'N/A' }}</td>
                                                <td>{{ $visita->plantacion->nombre ?? 'N/A' }}</td>
                                                <td>{{ $visita->tecnico->name ?? 'N/A' }}</td>
                                                <td>
                                                    <span class="badge" style="background: 
                                                        @if($visita->estado === 'finalizada') #4caf50 
                                                        @elseif($visita->estado === 'en_ejecucion') #ff9800 
                                                        @elseif($visita->estado === 'pendiente') #2196f3
                                                        @elseif($visita->estado === 'cancelada') #f44336
                                                        @else #9e9e9e @endif;">
                                                        {{ ucfirst(str_replace('_', ' ', $visita->estado ?? 'N/A')) }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center py-4 text-muted">
                                                    <i class="fas fa-inbox me-2"></i>
                                                    No hay visitas registradas.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // ============================================================
    // 1. FILTROS EN TIEMPO REAL PARA LA TABLA
    // ============================================================
    document.addEventListener('DOMContentLoaded', function() {
        const buscador = document.getElementById('buscadorTabla');
        const filtroEstado = document.getElementById('filtroEstadoTabla');
        const filas = document.querySelectorAll('#tablaBody tr');
        const contador = document.getElementById('totalRegistros');

        function filtrarTabla() {
            const textoBusqueda = buscador.value.toLowerCase();
            const estadoSeleccionado = filtroEstado.value;
            let visibles = 0;

            filas.forEach(fila => {
                const textoFila = fila.textContent.toLowerCase();
                const estadoFila = fila.dataset.estado || '';
                
                const coincideTexto = textoFila.includes(textoBusqueda);
                const coincideEstado = !estadoSeleccionado || estadoFila === estadoSeleccionado;
                
                if (coincideTexto && coincideEstado) {
                    fila.style.display = '';
                    visibles++;
                } else {
                    fila.style.display = 'none';
                }
            });

            contador.textContent = visibles;
        }

        // Eventos en tiempo real
        buscador.addEventListener('keyup', filtrarTabla);
        filtroEstado.addEventListener('change', filtrarTabla);
    });

    // ============================================================
    // 2. VALIDACIÓN DE FECHAS AL EXPORTAR
    // ============================================================
    document.getElementById('formReporte').addEventListener('submit', function(e) {
        const inicio = document.getElementById('fecha_inicio').value;
        const fin = document.getElementById('fecha_fin').value;
        
        if (inicio && fin && fin < inicio) {
            e.preventDefault();
            alert('⚠️ La fecha fin no puede ser menor a la fecha inicio.');
        }
    });

    // ============================================================
    // 3. ESTABLECER FECHAS POR DEFECTO (últimos 30 días)
    // ============================================================
    document.addEventListener('DOMContentLoaded', function() {
        const hoy = new Date();
        const hace30Dias = new Date();
        hace30Dias.setDate(hoy.getDate() - 30);
        
        const fechaFin = document.getElementById('fecha_fin');
        const fechaInicio = document.getElementById('fecha_inicio');
        
        if (!fechaFin.value) fechaFin.value = hoy.toISOString().split('T')[0];
        if (!fechaInicio.value) fechaInicio.value = hace30Dias.toISOString().split('T')[0];
    });
</script>
@endpush

<style>
    .form-control:focus, .form-select:focus {
        border-color: #4caf50 !important;
        box-shadow: 0 0 0 0.2rem rgba(76, 175, 80, 0.25) !important;
    }
    
    .btn-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(46, 125, 50, 0.3);
        transition: all 0.3s ease;
    }
    
    #buscadorTabla:focus {
        border-color: #4caf50 !important;
        box-shadow: 0 0 0 0.2rem rgba(76, 175, 80, 0.25) !important;
    }
    
    #filtroEstadoTabla:focus {
        border-color: #4caf50 !important;
        box-shadow: 0 0 0 0.2rem rgba(76, 175, 80, 0.25) !important;
    }
    
    .table tbody tr {
        transition: all 0.2s ease;
    }
    
    .table tbody tr:hover {
        background-color: #e8f5e9 !important;
    }
    
    .table tbody tr[style*="display: none"] {
        display: none !important;
    }
</style>
@endsection