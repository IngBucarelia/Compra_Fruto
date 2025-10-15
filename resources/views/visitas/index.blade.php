@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
    :root {
        --primary-green: #2b7833;
        --soft-green: #f0f7f0;
        --border-color: #e3e6f0;
        --text-dark: #2c3e50;
    }

    body {
        background-color: #f8f9fc;
        background-image: linear-gradient(rgba(248, 249, 252, 0.92), rgba(248, 249, 252, 0.92)), url('{{ asset('images/fondo_agronomico.png') }}');
        background-attachment: fixed;
        font-family: 'Inter', sans-serif;
    }

    .main-container {
        width: 90%;
        margin: 0 auto;
        padding-top: 2rem;
        padding-bottom: 5rem;
    }

    /* HEADER INSTITUCIONAL */
    .header-card {
        background: linear-gradient(135deg, #1d4d1f 0%, #2b7833 100%);
        border: none;
        border-radius: 12px;
        color: white;
        box-shadow: 0 4px 15px rgba(29, 77, 31, 0.2);
    }

    .header-card h2 {
        font-weight: 700;
        letter-spacing: -0.5px;
    }

    .stat-pill {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(5px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: 30px;
        padding: 8px 20px;
        color: white;
    }

    /* CARDS DE RESUMEN (KPIs) */
    .kpi-card {
        border: none;
        border-radius: 10px;
        background: white;
        transition: transform 0.2s;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    }

    .kpi-card:hover {
        transform: translateY(-3px);
    }

    .border-left-success { border-left: 5px solid #28a745 !important; }
    .border-left-warning { border-left: 5px solid #ffc107 !important; }
    .border-left-info { border-left: 5px solid #17a2b8 !important; }
    .border-left-primary { border-left: 5px solid #2b7833 !important; }

    /* TABLA PROFESIONAL */
    .table-container {
        background: white;
        border-radius: 12px;
        border: 1px solid var(--border-color);
        overflow: hidden;
    }

    .table thead th {
        background-color: #f8f9fc;
        color: var(--text-dark);
        font-weight: 600;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 15px;
        border-bottom: 2px solid var(--border-color);
    }

    .table tbody td {
        padding: 15px;
        vertical-align: middle;
        color: #4e4e4e;
        border-bottom: 1px solid var(--border-color);
    }

    /* BOTONES Y BADGES */
    .btn-circle {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        transition: 0.3s;
    }

    .badge-soft {
        border-radius: 6px;
        padding: 6px 12px;
        font-weight: 600;
        font-size: 0.75rem;
    }

    .badge-success-soft { background: #eafaf1; color: #28a745; }
    .badge-warning-soft { background: #fffdf2; color: #d39e00; }
    .badge-info-soft { background: #f0faff; color: #007bff; }
    .badge-danger-soft { background: #fdf2f2; color: #dc3545; }

    /* BUSCADOR */
    .search-section {
        background: white;
        border-radius: 12px;
        border: 1px solid var(--border-color);
        padding: 20px;
    }

    .form-control-custom {
        border-radius: 8px;
        border: 1px solid #d1d3e2;
        padding: 10px 15px;
    }

    .form-control-custom:focus {
        border-color: var(--primary-green);
        box-shadow: 0 0 0 0.2rem rgba(43, 120, 51, 0.15);
    }
    @media (max-width: 768px) {
        .dashboard-header {
            text-align: center;
        }
        .main-container {
            margin-top: 10px;
            width: 400px !important;
            margin-left: -70px;
        }
    }
</style>

<div class="main-container" style=" width: 90%; margin-left: -4px; ">
    <div class="card header-card mb-4">
        <div class="card-body p-4" >
            <div class="row align-items-center" >
                <div class="col-md-8">
                    <h2 class="mb-1"><i class="fas fa-microscope me-2"></i>Gestión de Visitas Agronómicas</h2>
                    <p class="mb-0 opacity-75">Panel de seguimiento técnico y control de campo</p>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <div class="stat-pill">
                        <span class="fw-bold fs-5">{{ $visitas->total() }}</span> Registros Totales
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card kpi-card border-left-success h-100 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Nueva Visita</div>
                            <a href="{{ route('visitas.create') }}" class="btn btn-success btn-sm rounded-pill px-3">
                                <i class="fas fa-plus me-1"></i> Registrar
                            </a>
                        </div>
                        <i class="fas fa-plus-circle fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card kpi-card border-left-warning h-100 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Pendientes</div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $totalPendientes }}</div>
                        </div>
                        <i class="fas fa-clock fa-2x text-warning opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card kpi-card border-left-info h-100 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Finalizadas</div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $totalCompletadas }}</div>
                        </div>
                        <i class="fas fa-check-double fa-2x text-info opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card kpi-card border-left-primary h-100 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Planificadas</div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $totalPlanificadas }}</div>
                        </div>
                        <i class="fas fa-calendar-alt fa-2x text-primary opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="search-section mb-4 shadow-sm">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <form method="GET" action="{{ route('visitas.index') }}" id="searchForm">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        <input type="text" name="buscar" class="form-control form-control-custom border-start-0" 
                               placeholder="Buscar por proveedor, técnico o tipo..."
                               value="{{ $buscar }}" oninput="debounceSearch()">
                        <button class="btn btn-primary px-4 ms-2 rounded-8" type="submit">Filtrar</button>
                    </div>
                </form>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <button class="btn btn-outline-dark dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="fas fa-file-export me-2"></i>Reportes
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#"><i class="far fa-file-excel me-2 text-success"></i>Descargar Excel</a></li>
                    <li><a class="dropdown-item" href="#"><i class="far fa-file-pdf me-2 text-danger"></i>Descargar PDF</a></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="table-container shadow-sm">
        <div class="p-3 border-bottom d-flex justify-content-between align-items-center bg-light">
            <h6 class="m-0 font-weight-bold text-dark"><i class="fas fa-table me-2"></i>Registros de Campo</h6>
            @if(Auth::check() && in_array(Auth::user()->rol, [1]))
                <a href="{{ route('visitas.eliminadas') }}" class="btn btn-sm btn-link text-danger text-decoration-none">
                    <i class="fas fa-trash-alt me-1"></i> Papelera
                </a>
            @endif
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="visitasTable">
                <thead>
                    <tr>
                        <th class="text-center">Ref.</th>
                        <th>Fecha Visita</th>
                        <th>Proveedor / Cliente</th>
                        <th>Tipo</th>
                        <th>Estado</th>
                        <th>Origen</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($visitas as $visita)
                    <tr>
                        <td class="text-center">
                            <span class="text-xs font-weight-bold text-muted">#{{ $visita->id }}</span>
                        </td>
                        <td>
                            <div class="fw-bold text-dark">{{ \Carbon\Carbon::parse($visita->fecha)->format('d/m/Y') }}</div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm bg-soft-green text-success rounded-circle d-flex align-items-center justify-content-center me-3" style="width:32px; height:32px;">
                                    <i class="fas fa-user-tag small"></i>
                                </div>
                                <div>
                                    <div class="fw-bold mb-0" style="font-size: 0.9rem;">{{ $visita->proveedor->proveedor_nombre ?? 'N/A' }}</div>
                                    <small class="text-muted">ID: {{ $visita->proveedor_id }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ ucfirst($visita->tipo_visita) }}</span>
                        </td>
                        <td>
                            @php
                                $statusClass = match($visita->estado) {
                                    'pendiente' => 'badge-warning-soft',
                                    'finalizada', 'completada', 'realizada' => 'badge-success-soft',
                                    'cancelada' => 'badge-danger-soft',
                                    default => 'bg-light text-dark'
                                };
                            @endphp
                            <span class="badge-soft {{ $statusClass }}">
                                {{ strtoupper($visita->estado) }}
                            </span>
                        </td>
                        <td>
                            <span class="small text-muted">
                                <i class="fas {{ $visita->planificacion_id ? 'fa-calendar-check text-info' : 'fa-hand-pointer' }} me-1"></i>
                                {{ $visita->planificacion_id ? 'Planificada' : 'Manual' }}
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('visitas.show', $visita->id) }}" class="btn-circle bg-light text-primary" title="Ver Detalles">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if(Auth::user()->rol <= 2)
                                <a href="{{ route('visitas.edit', $visita->id) }}" class="btn-circle bg-light text-warning" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @endif
                                @if(Auth::user()->rol == 1)
                                <form action="{{ route('visitas.destroy', $visita->id) }}" method="POST" class="d-inline delete-form">
                                    @csrf @method('DELETE')
                                    <button type="button" class="btn-circle bg-light text-danger delete-btn border-0">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <img src="https://illustrations.popsy.co/gray/data-report.svg" style="width: 150px;" class="mb-3">
                            <p class="text-muted">No se encontraron resultados para su búsqueda.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3 border-top bg-light">
            {{ $visitas->links('vendor.pagination.bootstrap-5') }}
        </div>
    </div>
</div>

<style>
/* Estilos adicionales que tenías al final */
.card { border-radius: 15px; overflow: hidden; }
.card-header { border-bottom: 2px solid #e3e6f0; }
.btn-circle:hover { transform: translateY(-2px); box-shadow: 0 4px 8px rgba(0,0,0,0.15); }
.badge { font-size: 0.85em; padding: 0.5em 0.8em; border-radius: 10px; }
.table th { border-top: none; font-weight: 600; color: #2b7833; text-transform: uppercase; font-size: 0.85em; }
.table td { border-color: #e3e6f0; }
.border-left-success { border-left: 4px solid #1cc88a !important; }
.border-left-warning { border-left: 4px solid #f6c23e !important; }
.border-left-info { border-left: 4px solid #36b9cc !important; }
.border-left-primary { border-left: 4px solid #99df4e !important; }
.table-hover tbody tr:hover { background-color: rgba(78, 115, 223, 0.05); transform: scale(1.01); transition: all 0.2s ease; }

@media (max-width: 768px) {
    .card-body { padding: 1rem; }
    .btn-circle { width: 30px; height: 30px; }
    .table-responsive { font-size: 0.9em; }
    .input-group { flex-direction: column; }
    .input-group .form-control { margin-bottom: 10px; }
    .dashboard-content { max-width: 100%; }
    .dashboard-card { margin-bottom: 15px; }
    .card { width: 100%; }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Inicializar Tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    })

    // Confirmación de borrado con SweetAlert2
    document.querySelectorAll('.delete-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const form = this.closest('form');
            
            Swal.fire({
                title: '¿Estás seguro?',
                text: "Esta acción eliminará la visita permanentemente",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#2b7833',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            })
        });
    });

    // Búsqueda con debounce
    let searchTimer;
    window.debounceSearch = function() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => {
            document.getElementById('searchForm').submit();
        }, 500);
    }
});
</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection