@extends('layouts.app')

@section('content')
<style>
    /* VARIABLES DE COLOR INSTITUCIONAL */
    :root {
        --primary-green: #5e8050;
        --dark-green: #073c1a;
        --bg-soft: #f4f7f6;
        --text-main: #2c3e50;
        --text-muted: #7f8c8d;
    }

    body {
        background-color: var(--bg-soft);
    }

    .dashboard-container {
        width: 100%;
        max-width: 1100px;
        margin: 20px auto;
        padding: 0 15px;
    }

    /* HEADER PROFESIONAL */
    .dashboard-header {
        margin-bottom: 40px;
        text-align: left; /* Alineación más ejecutiva */
        border-bottom: 2px solid #e1e8e1;
        padding-bottom: 20px;
    }

    .dashboard-header h1 {
        font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        font-weight: 700;
        font-size: 28px;
        color: var(--text-main);
        margin: 0;
    }

    .dashboard-header p {
        color: var(--text-muted);
        font-size: 16px;
        margin-top: 5px;
    }

    /* GRID DE TARJETAS */
    .dashboard-card {
        background: #ffffff;
        border: 1px solid #e0e0e0;
        border-radius: 12px;
        transition: all 0.3s ease;
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
        box-shadow: 0 2px 4px rgba(0,0,0,0.04);
    }

    .dashboard-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 24px rgba(0,0,0,0.1);
        border-color: var(--primary-green);
    }

    /* IMAGENES DE LAS CARDS */
    .card-image-wrapper {
        width: 100%;
        height: 180px;
        overflow: hidden;
        background: #f0f0f0;
    }

    .card-image-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .dashboard-card:hover .card-image-wrapper img {
        transform: scale(1.08);
    }

    /* CONTENIDO DE LA TARJETA */
    .card-info {
        padding: 20px;
        text-align: center;
        flex-grow: 1;
    }

    .dashboard-title {
        font-family: 'Segoe UI', sans-serif;
        font-size: 18px;
        font-weight: 600;
        color: var(--text-main);
        margin-bottom: 15px;
        text-shadow: none; /* Eliminamos el sombreado antiguo */
    }

    /* BOTÓN INSTITUCIONAL */
    .button-33 {
        background-color: var(--primary-green);
        color: white;
        padding: 10px 20px;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 500;
        text-decoration: none;
        display: inline-block;
        transition: background 0.3s ease;
        border: none;
        width: 100%;
    }

    .button-33:hover {
        background-color: var(--dark-green);
        color: #ffffff;
        transform: none; /* Eliminamos la rotación */
    }

    .dashboard-link {
        text-decoration: none !important;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .dashboard-header {
            text-align: center;
        }
        .dashboard-container {
            margin-top: 10px;
            width: 400px !important;
            margin-left: -30px;
        }
    }
</style>

<div class="dashboard-container" style="width:90%; margin-left: 1px">
 <div class="dashboard-header" 
     style="background: linear-gradient(135deg, #ffffff 0%, #f0f7f0 100%);
            padding: 20px 25px;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
            border-left: 5px solid #2e7d32;
            margin-bottom: 25px;
            transition: all 0.3s ease;">
    
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
        <div>
            <h1 style="color: #1a4a2a; 
                       font-weight: 700; 
                       font-size: 24px; 
                       margin: 0 0 4px 0;
                       letter-spacing: -0.5px;
                       display: flex;
                       align-items: center;
                       gap: 12px;">
                <span style="background: linear-gradient(135deg, #2e7d32, #1b5e20);
                             width: 36px;
                             height: 36px;
                             border-radius: 10px;
                             display: inline-flex;
                             align-items: center;
                             justify-content: center;">
                    <i class="fas fa-th-large" style="color: #a5d6a7; font-size: 16px;"></i>
                </span>
                Panel Principal de Gestión
            </h1>
            <p style="color: #4a6a4a; 
                      font-size: 14px; 
                      margin: 0 0 0 48px;
                      font-weight: 400;">
                <i class="fas fa-circle" style="color: #4caf50; font-size: 8px; margin-right: 8px; vertical-align: middle;"></i>
                Bienvenido, <strong style="color: #1a4a2a; font-weight: 600;">{{ auth()->user()->name }}</strong>. 
                Seleccione un módulo para comenzar.
            </p>
        </div>
        
        <!-- Indicador de estado / fecha -->
        <div style="display: flex; align-items: center; gap: 15px; margin-top: 10px; margin-bottom: 10px;">
            <div style="background: #e8f5e9; 
                        padding: 6px 14px; 
                        border-radius: 20px; 
                        display: flex; 
                        align-items: center; 
                        gap: 8px;
                        border: 1px solid rgba(46, 125, 50, 0.15);">
                <span style="display: inline-block; width: 8px; height: 8px; background: #4caf50; border-radius: 50%; animation: pulse-dot 2s infinite;"></span>
                <span style="color: #2e7d32; font-size: 12px; font-weight: 500;">Sistema Activo</span>
            </div>
            <div style="color: #81a681; font-size: 12px; font-weight: 400;">
                <i class="far fa-calendar-alt me-1"></i>
                {{ now()->format('d/m/Y') }}
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes pulse-dot {
        0% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.5; transform: scale(0.8); }
        100% { opacity: 1; transform: scale(1); }
    }
    
    .dashboard-header:hover {
        box-shadow: 0 6px 30px rgba(0,0,0,0.1);
        transform: translateY(-2px);
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .dashboard-header {
            padding: 15px 18px;
            border-left-width: 4px;
        }
        
        .dashboard-header h1 {
            font-size: 18px;
        }
        
        .dashboard-header h1 span {
            width: 30px;
            height: 30px;
        }
        
        .dashboard-header h1 span i {
            font-size: 13px;
        }
        
        .dashboard-header p {
            font-size: 13px;
            margin-left: 0;
        }
        
        .dashboard-header .d-flex.flex-column.flex-md-row {
            gap: 10px;
        }
    }
    
    @media (max-width: 480px) {
        .dashboard-header h1 {
            font-size: 16px;
        }
        
        .dashboard-header p {
            font-size: 12px;
        }
        
        .dashboard-header .d-flex.align-items-center {
            flex-wrap: wrap;
            gap: 8px !important;
        }
    }
</style>

    <div class="row">
        <div class="col-12 col-md-6 col-lg-3 mb-4">
            <a href="{{ route('visitasHome') }}" class="dashboard-link">
                <div class="dashboard-card">
                    <div class="card-image-wrapper">
                        <img src="{{ asset('images/agronomico.webp') }}" alt="Agronómico">
                    </div>
                    <div class="card-info">
                        <div class="dashboard-title">Agronómico</div>
                        <button class="button-33">Ingresar Módulo</button>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-12 col-md-6 col-lg-3 mb-4">
            <a href="{{ route('visitas_social.homeSocial') }}" class="dashboard-link">
                <div class="dashboard-card">
                    <div class="card-image-wrapper">
                        <img src="{{ asset('images/social.webp') }}" alt="Social">
                    </div>
                    <div class="card-info">
                        <div class="dashboard-title">Social</div>
                        <button class="button-33">Ingresar Módulo</button>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-12 col-md-6 col-lg-3 mb-4">
            <a href="{{ route('visitasHomeAmbiental') }}" class="dashboard-link">
                <div class="dashboard-card">
                    <div class="card-image-wrapper">
                        <img src="{{ asset('images/ambiental_home.png') }}" alt="Ambiental">
                    </div>
                    <div class="card-info">
                        <div class="dashboard-title"> Ambiental</div>
                        <button class="button-33">Ingresar Módulo</button>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-12 col-md-6 col-lg-3 mb-4">
            <a href="{{ route('envios.index') }}" class="dashboard-link">
                <div class="dashboard-card">
                    <div class="card-image-wrapper">
                        <img src="{{ asset('images/envios_home.png') }}" alt="Envíos">
                    </div>
                    <div class="card-info">
                        <div class="dashboard-title">Gestión de Envíos</div>
                        <button class="button-33">Ingresar Módulo</button>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <div class="text-center mt-5">
        <button>
            <a href="{{ route('logout') }}" 
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();" 
           class="text-muted small text-decoration-none">
            <i class="fas fa-sign-out-alt"></i> Finalizar Sesión de Usuario
        </a>
        </button>
    </div>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
        @csrf
    </form>
</div>
@endsection