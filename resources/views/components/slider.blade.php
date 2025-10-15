<div class="sidebar-content" style="height: 100%; overflow-y: auto; display: flex; flex-direction: column; padding-top: 56px;">
    
    <!-- Header -->
    <div class="sidebar-header p-3 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid rgba(255,255,255,0.08); background: linear-gradient(90deg, rgba(46, 125, 50, 0.25) 0%, transparent 100%); flex-shrink: 0;">
        <h5 class="mb-0" style="color: #e8f5e9; font-weight: 600; letter-spacing: 0.5px;">
            <i class="fas fa-bars me-2" style="color: #81c784;"></i>Menú
        </h5>
        <button onclick="closeSidebar()" class="btn btn-sm mobile-close-btn" style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.1); color: #a5d6a7; width: 32px; height: 32px; border-radius: 8px; display: none; align-items: center; justify-content: center; cursor: pointer; transition: all 0.2s;">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <!-- Logo -->
    <div class="sidebar-brand p-3" style="border-bottom: 1px solid rgba(255,255,255,0.05); padding: 16px 20px !important; flex-shrink: 0;">
        <a class="navbar-brand d-flex align-items-center text-white text-decoration-none" href="{{ route('dashboard') }}">
            <div style="width: 42px; height: 42px; background: linear-gradient(135deg, #2e7d32, #1b5e20); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-right: 12px; box-shadow: 0 4px 15px rgba(46, 125, 50, 0.3);">
                <i class="fas fa-leaf fs-4" style="color: #a5d6a7;"></i>
            </div>
            <div>
                <span style="color: #ffffff; font-weight: 700; font-size: 18px; letter-spacing: 0.5px; display: block; line-height: 1.2;">Compra Fruto</span>
                <span style="color: #81c784; font-size: 10px; font-weight: 300; letter-spacing: 1px; text-transform: uppercase;">Sistema de Gestión</span>
            </div>
        </a>
    </div>

    <!-- Menú -->
    <div style="flex: 1; overflow-y: auto; padding: 8px 0;">
        <ul class="sidebar-menu list-unstyled p-3 mb-0" style="padding: 8px 16px !important;">
            <!-- Dashboard -->
            <li class="sidebar-item {{ request()->routeIs('evaluaciones-ibt.create')  }} mb-1">
                <a href="{{ route('evaluaciones-ibt.index') }}" class="sidebar-link text-white text-decoration-none py-2 px-3 rounded d-flex align-items-center" style="border-radius: 10px; transition: all 0.25s ease; font-weight: 500; font-size: 14px;">
                    <div style="width: 32px; height: 32px; background: rgba(255,255,255,0.06); border-radius: 8px; display: flex; align-items: center; justify-content: center; margin-right: 12px; transition: all 0.25s ease;">
                        <i class="fas fa-tachometer-alt fs-5" style="color: #81c784;"></i>
                    </div>
                    <span style="color: #c8e6c9;">Evaluación IBT</span>
                </a>
            </li>
           <!-- Reportes -->
<li class="sidebar-item has-submenu mb-1">
    <a href="#reportesSubmenu" data-bs-toggle="collapse" class="sidebar-link text-white text-decoration-none py-2 px-3 rounded d-flex align-items-center justify-content-between" style="border-radius: 10px; transition: all 0.25s ease; font-weight: 500; font-size: 14px;">
        <div class="d-flex align-items-center">
            <div style="width: 32px; height: 32px; background: rgba(255,255,255,0.06); border-radius: 8px; display: flex; align-items: center; justify-content: center; margin-right: 12px; transition: all 0.25s ease;">
                <i class="fas fa-file-alt fs-5" style="color: #81c784;"></i>
            </div>
            <span style="color: #c8e6c9;">Reportes</span>
        </div>
        <i class="fas fa-chevron-down ms-2 fs-6" style="color: #81c784; transition: transform 0.3s ease; font-size: 12px;"></i>
    </a>
    <ul id="reportesSubmenu" class="sidebar-submenu collapse list-unstyled mt-1 ps-4" style="padding-left: 20px; border-left: 2px solid rgba(129, 199, 132, 0.15);">
        <li class="sidebar-item mb-1">
            <a href="{{ route('reportes.visitas') }}" class="sidebar-link text-white text-decoration-none py-2 px-3 rounded d-flex align-items-center" style="border-radius: 6px; transition: all 0.2s ease; font-size: 12.5px; color: #a5d6a7; padding: 6px 12px;">
                <i class="fas fa-file-excel me-3 fs-6" style="color: #81c784; font-size: 11px; width: 16px;"></i>
                <span>Visitas</span>
            </a>
        </li>
    </ul>
</li>
            <!-- Zona Admon -->
            @if(Auth::check() && in_array(Auth::user()->rol, [1,2,3,4]))
            <li class="sidebar-item has-submenu mb-1 {{ request()->routeIs('proveedores.*') || request()->routeIs('plantaciones.*') || request()->routeIs('usuarios.*') || request()->routeIs('auditorias.*') ? 'active' : '' }}">
                <a href="#zonaAdmonSubmenu" data-bs-toggle="collapse" class="sidebar-link text-white text-decoration-none py-2 px-3 rounded d-flex align-items-center justify-content-between" style="border-radius: 10px; transition: all 0.25s ease; font-weight: 500; font-size: 14px;">
                    <div class="d-flex align-items-center">
                        <div style="width: 32px; height: 32px; background: rgba(255,255,255,0.06); border-radius: 8px; display: flex; align-items: center; justify-content: center; margin-right: 12px; transition: all 0.25s ease;">
                            <i class="fas fa-cogs fs-5" style="color: #81c784;"></i>
                        </div>
                        <span style="color: #c8e6c9;">Zona Admon</span>
                    </div>
                    <i class="fas fa-chevron-down ms-2 fs-6" style="color: #81c784; transition: transform 0.3s ease; font-size: 12px;"></i>
                </a>
                <ul id="zonaAdmonSubmenu" class="sidebar-submenu collapse list-unstyled mt-1 ps-4 {{ request()->routeIs('proveedores.*') || request()->routeIs('plantaciones.*') || request()->routeIs('usuarios.*') || request()->routeIs('auditorias.*') ? 'show' : '' }}" style="padding-left: 20px; border-left: 2px solid rgba(129, 199, 132, 0.15);">
                    <!-- Proveedores -->
                    <li class="sidebar-item has-submenu mb-1 {{ request()->routeIs('proveedores.*') ? 'active' : '' }}">
                        <a href="#proveedoresSubmenu" data-bs-toggle="collapse" class="sidebar-link text-white text-decoration-none py-2 px-3 rounded d-flex align-items-center justify-content-between" style="border-radius: 8px; transition: all 0.25s ease; font-size: 13px; color: #a5d6a7;">
                            <div class="d-flex align-items-center">
                                <div style="width: 26px; height: 26px; background: rgba(255,255,255,0.04); border-radius: 6px; display: flex; align-items: center; justify-content: center; margin-right: 10px;">
                                    <i class="fas fa-truck fs-6" style="color: #81c784;"></i>
                                </div>
                                <span>Proveedores</span>
                            </div>
                            <i class="fas fa-chevron-down ms-2 fs-6" style="color: #81c784; transition: transform 0.3s ease; font-size: 10px;"></i>
                        </a>
                        <ul id="proveedoresSubmenu" class="sidebar-submenu collapse list-unstyled mt-1 ps-4 {{ request()->routeIs('proveedores.*') ? 'show' : '' }}" style="padding-left: 16px; border-left: 2px solid rgba(129, 199, 132, 0.08);">
                            <li class="sidebar-item mb-1">
                                <a href="{{ route('proveedores.index') }}" class="sidebar-link text-white text-decoration-none py-2 px-3 rounded d-flex align-items-center" style="border-radius: 6px; transition: all 0.2s ease; font-size: 12.5px; color: #a5d6a7; padding: 6px 12px;">
                                    <i class="fas fa-list me-3 fs-6" style="color: #81c784; font-size: 11px; width: 16px;"></i>
                                    <span>Listar Proveedores</span>
                                </a>
                            </li>
                            @if(Auth::check() && in_array(Auth::user()->rol, [1,4]))
                            <li class="sidebar-item mb-1">
                                <a href="{{ route('proveedores.import.form') }}" class="sidebar-link text-white text-decoration-none py-2 px-3 rounded d-flex align-items-center" style="border-radius: 6px; transition: all 0.2s ease; font-size: 12.5px; color: #a5d6a7; padding: 6px 12px;">
                                    <i class="fas fa-upload me-3 fs-6" style="color: #81c784; font-size: 11px; width: 16px;"></i>
                                    <span>Importar Proveedores</span>
                                </a>
                            </li>
                            @endif
                        </ul>
                    </li>

                    <!-- Plantaciones -->
                    <li class="sidebar-item has-submenu mb-1 {{ request()->routeIs('plantaciones.*') ? 'active' : '' }}">
                        <a href="#plantacionesSubmenu" data-bs-toggle="collapse" class="sidebar-link text-white text-decoration-none py-2 px-3 rounded d-flex align-items-center justify-content-between" style="border-radius: 8px; transition: all 0.25s ease; font-size: 13px; color: #a5d6a7;">
                            <div class="d-flex align-items-center">
                                <div style="width: 26px; height: 26px; background: rgba(255,255,255,0.04); border-radius: 6px; display: flex; align-items: center; justify-content: center; margin-right: 10px;">
                                    <i class="fas fa-seedling fs-6" style="color: #81c784;"></i>
                                </div>
                                <span>Plantaciones</span>
                            </div>
                            <i class="fas fa-chevron-down ms-2 fs-6" style="color: #81c784; transition: transform 0.3s ease; font-size: 10px;"></i>
                        </a>
                        <ul id="plantacionesSubmenu" class="sidebar-submenu collapse list-unstyled mt-1 ps-4 {{ request()->routeIs('plantaciones.*') ? 'show' : '' }}" style="padding-left: 16px; border-left: 2px solid rgba(129, 199, 132, 0.08);">
                            <li class="sidebar-item mb-1">
                                <a href="{{ route('dashboard.plantaciones') }}" class="sidebar-link text-white text-decoration-none py-2 px-3 rounded d-flex align-items-center" style="border-radius: 6px; transition: all 0.2s ease; font-size: 12.5px; color: #a5d6a7; padding: 6px 12px;">
                                    <i class="fas fa-chart-bar me-3 fs-6" style="color: #81c784; font-size: 11px; width: 16px;"></i>
                                    <span>Dashboard Plantaciones</span>
                                </a>
                            </li>
                            @if(Auth::check() && in_array(Auth::user()->rol, [1,4]))
                            <li class="sidebar-item mb-1">
                                <a href="{{ route('plantaciones.create') }}" class="sidebar-link text-white text-decoration-none py-2 px-3 rounded d-flex align-items-center" style="border-radius: 6px; transition: all 0.2s ease; font-size: 12.5px; color: #a5d6a7; padding: 6px 12px;">
                                    <i class="fas fa-upload me-3 fs-6" style="color: #81c784; font-size: 11px; width: 16px;"></i>
                                    <span>Importar Plantaciones</span>
                                </a>
                            </li>
                            @endif
                        </ul>
                    </li>

                    <!-- Usuarios (Solo rol 1) -->
                    @if(Auth::check() && in_array(Auth::user()->rol, [1]))
                    <li class="sidebar-item has-submenu mb-1 {{ request()->routeIs('usuarios.*') || request()->routeIs('auditorias.*') ? 'active' : '' }}">
                        <a href="#usuariosSubmenu" data-bs-toggle="collapse" class="sidebar-link text-white text-decoration-none py-2 px-3 rounded d-flex align-items-center justify-content-between" style="border-radius: 8px; transition: all 0.25s ease; font-size: 13px; color: #a5d6a7;">
                            <div class="d-flex align-items-center">
                                <div style="width: 26px; height: 26px; background: rgba(255,255,255,0.04); border-radius: 6px; display: flex; align-items: center; justify-content: center; margin-right: 10px;">
                                    <i class="fas fa-user fs-6" style="color: #81c784;"></i>
                                </div>
                                <span>Usuarios</span>
                            </div>
                            <i class="fas fa-chevron-down ms-2 fs-6" style="color: #81c784; transition: transform 0.3s ease; font-size: 10px;"></i>
                        </a>
                        <ul id="usuariosSubmenu" class="sidebar-submenu collapse list-unstyled mt-1 ps-4 {{ request()->routeIs('usuarios.*') || request()->routeIs('auditorias.*') ? 'show' : '' }}" style="padding-left: 16px; border-left: 2px solid rgba(129, 199, 132, 0.08);">
                            <li class="sidebar-item mb-1">
                                <a href="{{ route('register') }}" class="sidebar-link text-white text-decoration-none py-2 px-3 rounded d-flex align-items-center" style="border-radius: 6px; transition: all 0.2s ease; font-size: 12.5px; color: #a5d6a7; padding: 6px 12px;">
                                    <i class="fas fa-user-plus me-3 fs-6" style="color: #81c784; font-size: 11px; width: 16px;"></i>
                                    <span>Agregar Usuario</span>
                                </a>
                            </li>
                            <li class="sidebar-item mb-1">
                                <a href="{{ route('usuarios.index') }}" class="sidebar-link text-white text-decoration-none py-2 px-3 rounded d-flex align-items-center" style="border-radius: 6px; transition: all 0.2s ease; font-size: 12.5px; color: #a5d6a7; padding: 6px 12px;">
                                    <i class="fas fa-list me-3 fs-6" style="color: #81c784; font-size: 11px; width: 16px;"></i>
                                    <span>Listar Usuarios</span>
                                </a>
                            </li>
                            <li class="sidebar-item mb-1">
                                <a href="{{ route('auditorias.index') }}" class="sidebar-link text-white text-decoration-none py-2 px-3 rounded d-flex align-items-center" style="border-radius: 6px; transition: all 0.2s ease; font-size: 12.5px; color: #a5d6a7; padding: 6px 12px;">
                                    <i class="fas fa-shield-alt me-3 fs-6" style="color: #81c784; font-size: 11px; width: 16px;"></i>
                                    <span>Auditoria Usuario</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    @endif
                </ul>
            </li>
            @endif

            <!-- Visitas -->
            @if(Auth::check() && in_array(Auth::user()->rol, [1,2,3,4]))
            <li class="sidebar-item has-submenu mb-1 {{ request()->routeIs('visitas.*') || request()->routeIs('visitas_social.*') || request()->routeIs('visitas_ambiental.*') ? 'active' : '' }}">
                <a href="#visitasSubmenu" data-bs-toggle="collapse" class="sidebar-link text-white text-decoration-none py-2 px-3 rounded d-flex align-items-center justify-content-between" style="border-radius: 10px; transition: all 0.25s ease; font-weight: 500; font-size: 14px;">
                    <div class="d-flex align-items-center">
                        <div style="width: 32px; height: 32px; background: rgba(255,255,255,0.06); border-radius: 8px; display: flex; align-items: center; justify-content: center; margin-right: 12px; transition: all 0.25s ease;">
                            <i class="fas fa-clipboard-list fs-5" style="color: #81c784;"></i>
                        </div>
                        <span style="color: #c8e6c9;">Visitas</span>
                    </div>
                    <i class="fas fa-chevron-down ms-2 fs-6" style="color: #81c784; transition: transform 0.3s ease; font-size: 12px;"></i>
                </a>
                <ul id="visitasSubmenu" class="sidebar-submenu collapse list-unstyled mt-1 ps-4 {{ request()->routeIs('visitas.*') || request()->routeIs('visitas_social.*') || request()->routeIs('visitas_ambiental.*') ? 'show' : '' }}" style="padding-left: 20px; border-left: 2px solid rgba(129, 199, 132, 0.15);">
                    <!-- Visita Agronómica -->
                    <li class="sidebar-item has-submenu mb-1 {{ request()->routeIs('visitas.*') ? 'active' : '' }}">
                        <a href="#visitaAgroSubmenu" data-bs-toggle="collapse" class="sidebar-link text-white text-decoration-none py-2 px-3 rounded d-flex align-items-center justify-content-between" style="border-radius: 8px; transition: all 0.25s ease; font-size: 13px; color: #a5d6a7;">
                            <div class="d-flex align-items-center">
                                <div style="width: 26px; height: 26px; background: rgba(255,255,255,0.04); border-radius: 6px; display: flex; align-items: center; justify-content: center; margin-right: 10px;">
                                    <i class="fas fa-seedling fs-6" style="color: #81c784;"></i>
                                </div>
                                <span>Agronómica</span>
                            </div>
                            <i class="fas fa-chevron-down ms-2 fs-6" style="color: #81c784; transition: transform 0.3s ease; font-size: 10px;"></i>
                        </a>
                        <ul id="visitaAgroSubmenu" class="sidebar-submenu collapse list-unstyled mt-1 ps-4 {{ request()->routeIs('visitas.*') ? 'show' : '' }}" style="padding-left: 16px; border-left: 2px solid rgba(129, 199, 132, 0.08);">
                            <li class="sidebar-item mb-1">
                                <a href="{{ route('visitasHome') }}" class="sidebar-link text-white text-decoration-none py-2 px-3 rounded d-flex align-items-center" style="border-radius: 6px; transition: all 0.2s ease; font-size: 12.5px; color: #a5d6a7; padding: 6px 12px;">
                                    <i class="fas fa-home me-3 fs-6" style="color: #81c784; font-size: 11px; width: 16px;"></i>
                                    <span>Home Visitas</span>
                                </a>
                            </li>
                            @if(Auth::check() && in_array(Auth::user()->rol, [1,2]))
                            <li class="sidebar-item mb-1">
                                <a href="{{ route('visitas.import.form') }}" class="sidebar-link text-white text-decoration-none py-2 px-3 rounded d-flex align-items-center" style="border-radius: 6px; transition: all 0.2s ease; font-size: 12.5px; color: #a5d6a7; padding: 6px 12px;">
                                    <i class="fas fa-upload me-3 fs-6" style="color: #81c784; font-size: 11px; width: 16px;"></i>
                                    <span>Importar Individual</span>
                                </a>
                            </li>
                            <li class="sidebar-item mb-1">
                                <a href="{{ route('visitas.full-import.form') }}" class="sidebar-link text-white text-decoration-none py-2 px-3 rounded d-flex align-items-center" style="border-radius: 6px; transition: all 0.2s ease; font-size: 12.5px; color: #a5d6a7; padding: 6px 12px;">
                                    <i class="fas fa-file-import me-3 fs-6" style="color: #81c784; font-size: 11px; width: 16px;"></i>
                                    <span>Importar Componente</span>
                                </a>
                            </li>
                            @endif
                        </ul>
                    </li>

                    <!-- Visita Social -->
                    <li class="sidebar-item has-submenu mb-1 {{ request()->routeIs('visitas_social.*') ? 'active' : '' }}">
                        <a href="#visitaSocialSubmenu" data-bs-toggle="collapse" class="sidebar-link text-white text-decoration-none py-2 px-3 rounded d-flex align-items-center justify-content-between" style="border-radius: 8px; transition: all 0.25s ease; font-size: 13px; color: #a5d6a7;">
                            <div class="d-flex align-items-center">
                                <div style="width: 26px; height: 26px; background: rgba(255,255,255,0.04); border-radius: 6px; display: flex; align-items: center; justify-content: center; margin-right: 10px;">
                                    <i class="fas fa-users fs-6" style="color: #81c784;"></i>
                                </div>
                                <span>Social</span>
                            </div>
                            <i class="fas fa-chevron-down ms-2 fs-6" style="color: #81c784; transition: transform 0.3s ease; font-size: 10px;"></i>
                        </a>
                        <ul id="visitaSocialSubmenu" class="sidebar-submenu collapse list-unstyled mt-1 ps-4 {{ request()->routeIs('visitas_social.*') ? 'show' : '' }}" style="padding-left: 16px; border-left: 2px solid rgba(129, 199, 132, 0.08);">
                            <li class="sidebar-item mb-1">
                                <a href="{{ route('visitas_social.homeSocial') }}" class="sidebar-link text-white text-decoration-none py-2 px-3 rounded d-flex align-items-center" style="border-radius: 6px; transition: all 0.2s ease; font-size: 12.5px; color: #a5d6a7; padding: 6px 12px;">
                                    <i class="fas fa-home me-3 fs-6" style="color: #81c784; font-size: 11px; width: 16px;"></i>
                                    <span>Home Social</span>
                                </a>
                            </li>
                            @if(Auth::check() && in_array(Auth::user()->rol, [1,3]))
                            <li class="sidebar-item mb-1">
                                <a href="{{ route('visitas_social.import.form') }}" class="sidebar-link text-white text-decoration-none py-2 px-3 rounded d-flex align-items-center" style="border-radius: 6px; transition: all 0.2s ease; font-size: 12.5px; color: #a5d6a7; padding: 6px 12px;">
                                    <i class="fas fa-upload me-3 fs-6" style="color: #81c784; font-size: 11px; width: 16px;"></i>
                                    <span>Importar Individual</span>
                                </a>
                            </li>
                            <li class="sidebar-item mb-1">
                                <a href="{{ route('visitas_social.full-import.form') }}" class="sidebar-link text-white text-decoration-none py-2 px-3 rounded d-flex align-items-center" style="border-radius: 6px; transition: all 0.2s ease; font-size: 12.5px; color: #a5d6a7; padding: 6px 12px;">
                                    <i class="fas fa-file-import me-3 fs-6" style="color: #81c784; font-size: 11px; width: 16px;"></i>
                                    <span>Importar Componente</span>
                                </a>
                            </li>
                            @endif
                        </ul>
                    </li>

                    <!-- Visita Ambiental -->
                    <li class="sidebar-item has-submenu mb-1 {{ request()->routeIs('visitas_ambiental.*') ? 'active' : '' }}">
                        <a href="#visitaAmbientalSubmenu" data-bs-toggle="collapse" class="sidebar-link text-white text-decoration-none py-2 px-3 rounded d-flex align-items-center justify-content-between" style="border-radius: 8px; transition: all 0.25s ease; font-size: 13px; color: #a5d6a7;">
                            <div class="d-flex align-items-center">
                                <div style="width: 26px; height: 26px; background: rgba(255,255,255,0.04); border-radius: 6px; display: flex; align-items: center; justify-content: center; margin-right: 10px;">
                                    <i class="fas fa-leaf fs-6" style="color: #81c784;"></i>
                                </div>
                                <span>Ambiental</span>
                            </div>
                            <i class="fas fa-chevron-down ms-2 fs-6" style="color: #81c784; transition: transform 0.3s ease; font-size: 10px;"></i>
                        </a>
                        <ul id="visitaAmbientalSubmenu" class="sidebar-submenu collapse list-unstyled mt-1 ps-4 {{ request()->routeIs('visitas_ambiental.*') ? 'show' : '' }}" style="padding-left: 16px; border-left: 2px solid rgba(129, 199, 132, 0.08);">
                            <li class="sidebar-item mb-1">
                                <a href="{{ route('visitasHomeAmbiental') }}" class="sidebar-link text-white text-decoration-none py-2 px-3 rounded d-flex align-items-center" style="border-radius: 6px; transition: all 0.2s ease; font-size: 12.5px; color: #a5d6a7; padding: 6px 12px;">
                                    <i class="fas fa-home me-3 fs-6" style="color: #81c784; font-size: 11px; width: 16px;"></i>
                                    <span>Home Ambiental</span>
                                </a>
                            </li>
                            @if(Auth::check() && in_array(Auth::user()->rol, [1,3]))
                            <li class="sidebar-item mb-1">
                                <a href="{{ route('visitas_ambiental.import.form') }}" class="sidebar-link text-white text-decoration-none py-2 px-3 rounded d-flex align-items-center" style="border-radius: 6px; transition: all 0.2s ease; font-size: 12.5px; color: #a5d6a7; padding: 6px 12px;">
                                    <i class="fas fa-upload me-3 fs-6" style="color: #81c784; font-size: 11px; width: 16px;"></i>
                                    <span>Importar Individual</span>
                                </a>
                            </li>
                            <li class="sidebar-item mb-1">
                                <a href="{{ route('visitas_ambiental.full-import.form') }}" class="sidebar-link text-white text-decoration-none py-2 px-3 rounded d-flex align-items-center" style="border-radius: 6px; transition: all 0.2s ease; font-size: 12.5px; color: #a5d6a7; padding: 6px 12px;">
                                    <i class="fas fa-file-import me-3 fs-6" style="color: #81c784; font-size: 11px; width: 16px;"></i>
                                    <span>Importar Componente</span>
                                </a>
                            </li>
                            @endif
                        </ul>
                    </li>
                </ul>
            </li>
            @endif

            <!-- Envíos -->
            @if(Auth::check() && in_array(Auth::user()->rol, [1,2,3]))
            <li class="sidebar-item has-submenu mb-1 {{ request()->routeIs('envios.*') ? 'active' : '' }}">
                <a href="#enviosSubmenu" data-bs-toggle="collapse" class="sidebar-link text-white text-decoration-none py-2 px-3 rounded d-flex align-items-center justify-content-between" style="border-radius: 10px; transition: all 0.25s ease; font-weight: 500; font-size: 14px;">
                    <div class="d-flex align-items-center">
                        <div style="width: 32px; height: 32px; background: rgba(255,255,255,0.06); border-radius: 8px; display: flex; align-items: center; justify-content: center; margin-right: 12px; transition: all 0.25s ease;">
                            <i class="fas fa-truck fs-5" style="color: #81c784;"></i>
                        </div>
                        <span style="color: #c8e6c9;">Envíos</span>
                    </div>
                    <i class="fas fa-chevron-down ms-2 fs-6" style="color: #81c784; transition: transform 0.3s ease; font-size: 12px;"></i>
                </a>
                <ul id="enviosSubmenu" class="sidebar-submenu collapse list-unstyled mt-1 ps-4 {{ request()->routeIs('envios.*') ? 'show' : '' }}" style="padding-left: 20px; border-left: 2px solid rgba(129, 199, 132, 0.15);">
                    <li class="sidebar-item mb-1">
                        <a href="{{ route('envios.index') }}" class="sidebar-link text-white text-decoration-none py-2 px-3 rounded d-flex align-items-center" style="border-radius: 6px; transition: all 0.2s ease; font-size: 12.5px; color: #a5d6a7; padding: 6px 12px;">
                            <i class="fas fa-list me-3 fs-6" style="color: #81c784; font-size: 11px; width: 16px;"></i>
                            <span>Listado de Envíos</span>
                        </a>
                    </li>
                    <li class="sidebar-item mb-1">
                        <a href="{{ route('envios.create') }}" class="sidebar-link text-white text-decoration-none py-2 px-3 rounded d-flex align-items-center" style="border-radius: 6px; transition: all 0.2s ease; font-size: 12.5px; color: #a5d6a7; padding: 6px 12px;">
                            <i class="fas fa-plus me-3 fs-6" style="color: #81c784; font-size: 11px; width: 16px;"></i>
                            <span>Nuevo Envío</span>
                        </a>
                    </li>
                </ul>
            </li>
            @endif

            <!-- Planificación -->
            @if(Auth::check() && in_array(Auth::user()->rol, [1,2,3]))
            <li class="sidebar-item has-submenu mb-1 {{ request()->routeIs('planificaciones.*') || request()->routeIs('planificaciones_social.*') ? 'active' : '' }}">
                <a href="#planificacionSubmenu" data-bs-toggle="collapse" class="sidebar-link text-white text-decoration-none py-2 px-3 rounded d-flex align-items-center justify-content-between" style="border-radius: 10px; transition: all 0.25s ease; font-weight: 500; font-size: 14px;">
                    <div class="d-flex align-items-center">
                        <div style="width: 32px; height: 32px; background: rgba(255,255,255,0.06); border-radius: 8px; display: flex; align-items: center; justify-content: center; margin-right: 12px; transition: all 0.25s ease;">
                            <i class="fas fa-calendar-alt fs-5" style="color: #81c784;"></i>
                        </div>
                        <span style="color: #c8e6c9;">Planificación</span>
                    </div>
                    <i class="fas fa-chevron-down ms-2 fs-6" style="color: #81c784; transition: transform 0.3s ease; font-size: 12px;"></i>
                </a>
                <ul id="planificacionSubmenu" class="sidebar-submenu collapse list-unstyled mt-1 ps-4 {{ request()->routeIs('planificaciones.*') || request()->routeIs('planificaciones_social.*') ? 'show' : '' }}" style="padding-left: 20px; border-left: 2px solid rgba(129, 199, 132, 0.15);">
                    <li class="sidebar-item mb-1">
                        <a href="{{ route('planificaciones.calendario') }}" class="sidebar-link text-white text-decoration-none py-2 px-3 rounded d-flex align-items-center" style="border-radius: 6px; transition: all 0.2s ease; font-size: 12.5px; color: #a5d6a7; padding: 6px 12px;">
                            <i class="fas fa-seedling me-3 fs-6" style="color: #81c784; font-size: 11px; width: 16px;"></i>
                            <span>Agronómica</span>
                        </a>
                    </li>
                    <li class="sidebar-item mb-1">
                        <a href="{{ route('planificaciones_social.index') }}" class="sidebar-link text-white text-decoration-none py-2 px-3 rounded d-flex align-items-center" style="border-radius: 6px; transition: all 0.2s ease; font-size: 12.5px; color: #a5d6a7; padding: 6px 12px;">
                            <i class="fas fa-users me-3 fs-6" style="color: #81c784; font-size: 11px; width: 16px;"></i>
                            <span>Social</span>
                        </a>
                    </li>
                </ul>
            </li>
            @endif
        </ul>
    </div>

    <!-- Footer del Sidebar -->
    <div class="sidebar-footer p-3" style="border-top: 1px solid rgba(255,255,255,0.05); flex-shrink: 0; background: rgba(0,0,0,0.15);">
        <div class="d-flex align-items-center" style="color: #a5d6a7;">
            <div style="width: 36px; height: 36px; background: linear-gradient(135deg, rgba(129, 199, 132, 0.15), rgba(46, 125, 50, 0.15)); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 10px; border: 1px solid rgba(129, 199, 132, 0.15);">
                <i class="fas fa-user-circle" style="color: #81c784; font-size: 18px;"></i>
            </div>
            <div>
                <small style="color: #e8f5e9; font-weight: 500; display: block; font-size: 13px;">
                    {{ Auth::user()->name ?? 'Usuario' }}
                </small>
                <small style="color: #81c784; font-size: 10px; opacity: 0.7;">
                    {{ Auth::user()->email ?? '' }}
                </small>
            </div>
        </div>
    </div>
</div>