@extends('layouts.app')

@section('content')
<style>
    /* PALETA INSTITUCIONAL AGRONÓMICA */
    :root {
        --agro-primary: #5e8050;
        --agro-dark: #1d4119;
        --agro-bg: #f8faf9;
        --text-dark: #2c3e50;
        --text-light: #7f8c8d;
        --white: #ffffff;
    }

    body {
        background-color: var(--agro-bg);
        background-image: linear-gradient(rgba(248, 250, 249, 0.9), rgba(248, 250, 249, 0.9)), url('{{ asset('images/fondo_agronomico.png') }}');
        background-size: cover;
        background-attachment: fixed;
    }

    .dashboard-container {
        max-width: 1200px; /* Ancho ideal para albergar las 3 columnas cómodamente */
        margin: 50px auto;
        padding: 0 20px;
    }

    /* CARDS Y CONTENEDORES */
    .dashboard-card {
        background: var(--white);
        border: 1px solid #e1e8e1;
        border-radius: 16px;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        height: 100%;
        display: flex;
        flex-direction: column;
        box-shadow: 0 4px 6px rgba(0,0,0,0.02);
    }

    /* Card informativa del Título (No interactiva como botón de enlace) */
    .title-card {
        background: linear-gradient(135deg, var(--white) 0%, #f4f7f4 100%);
        border-left: 5px solid var(--agro-primary);
        padding: 30px 20px;
        justify-content: center;
        align-items: center;
    }

    .dashboard-card-link:hover .dashboard-card {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(29, 65, 25, 0.12);
        border-color: var(--agro-primary);
    }

    .card-img-container {
        width: 100%;
        height: 120px;
        overflow: hidden;
        position: relative;
    }

    .card-img-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
    }

    .dashboard-card-link:hover .card-img-container img {
        transform: scale(1.1);
    }

    .card-body-content {
        padding: 20px;
        text-align: center;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .dashboard-title-main {
        font-family: 'Segoe UI', system-ui, sans-serif;
        font-weight: 700;
        font-size: 26px;
        color: var(--agro-dark);
        margin-bottom: 12px;
    }

    .dashboard-title {
        font-size: 19px;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 10px;
    }

    .user-badge {
        display: inline-block;
        background: var(--agro-primary);
        color: white;
        padding: 6px 15px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 500;
        margin-top: 15px;
    }

    /* BOTÓN PROFESIONAL */
    .button-33 {
        background-color: var(--agro-primary);
        color: var(--white);
        padding: 12px 25px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 14px;
        border: none;
        width: 100%;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(94, 128, 80, 0.2);
    }

    .dashboard-card-link:hover .button-33 {
        background-color: var(--agro-dark);
        box-shadow: 0 6px 15px rgba(29, 65, 25, 0.3);
    }

    .dashboard-card-link {
        text-decoration: none !important;
        color: inherit;
    }
</style>

<div class="dashboard-container" style="width: 80%;margin-left:1px !important">
    {{-- d-md-flex y align-items-stretch obligan a que las 3 tarjetas tengan exactamente el mismo alto horizontalmente --}}
    <div class="row justify-content-center d-md-flex align-items-stretch">
        
        {{-- RECUADRO 1: TODO LO DEL TÍTULO Y SESIÓN --}}
        <div class="col-12 col-md-4 mb-4">
            <div class="dashboard-card title-card text-center">
                <i class="fas fa-seedling fa-3x mb-3" style="color: var(--agro-primary);"></i>
                <h2 class="dashboard-title-main">Componente Agronómico</h2>
                <p class="text-muted" style="font-size: 15px;">Gestión técnica de visitas y seguimiento de campo</p>
                <div>
                    <span class="user-badge">
                        <i class="fas fa-user-circle me-1"></i> Sesión: {{ auth()->user()->name }}
                    </span>
                </div>
            </div>
        </div>

        {{-- RECUADRO 2: PANEL DE VISITAS --}}
        <div class="col-12 col-md-4 mb-4">
            <a href="{{ route('dashboard.visitas.agro') }}" class="dashboard-card-link d-block h-100">
                <div class="dashboard-card">
                    <div class="card-img-container">
                        <img src="{{ asset('images/visitas.webp') }}" alt="Gestión de Visitas">
                    </div>
                    <div class="card-body-content">
                        <div>
                            <div class="dashboard-title">Panel de Visitas</div>
                            <p class="text-muted small mb-4">Registro, consulta y gestión de visitas técnicas realizadas.</p>
                        </div>
                        <button class="button-33">Acceder al Módulo</button>
                    </div>
                </div>
            </a>
        </div>

        {{-- RECUADRO 3: CALENDARIO DE CAMPO --}}
        <div class="col-12 col-md-4 mb-4">
            <a href="{{ route('planificaciones.calendario') }}" class="dashboard-card-link d-block h-100">
                <div class="dashboard-card">
                    <div class="card-img-container">
                        <img src="{{ asset('images/calendario.webp') }}" alt="Calendario Agronómico">
                    </div>
                    <div class="card-body-content">
                        <div>
                            <div class="dashboard-title">Calendario de Campo</div>
                            <p class="text-muted small mb-4">Cronograma detallado y planificación de actividades futuras.</p>
                        </div>
                        <button class="button-33">Ver Calendario</button>
                    </div>
                </div>
            </a>
        </div>

    </div>

    {{-- BOTÓN DE RETORNO AL FINAL --}}
    <div class="text-center mt-4" style="margin-top: -15px !important;">
        <a href="{{ url()->previous() }}" class="text-decoration-none text-muted small">
            <i class="fas fa-arrow-left me-1"></i> Volver al Menú Principal
        </a>
    </div>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
        @csrf
    </form>
</div>
<style>
    @media (max-width: 768px) {
        .dashboard-header {
            text-align: center;
        }
        .dashboard-container {
            margin-top: 10px;
            width: 400px !important;
            margin-left: -60px !important;
        }
    }
</style>
@endsection