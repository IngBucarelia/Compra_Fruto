<!-- ============================================= -->
<!-- NAVBAR / APP BAR MEJORADO -->
<!-- ============================================= -->
<nav class="navbar navbar-expand-lg navbar-dark shadow-sm fixed-top" 
     style="background: linear-gradient(90deg, #0a2415 0%, #1a4a2a 50%, #0a2415 100%); 
            border-bottom: 2px solid rgba(76, 175, 80, 0.3);
            box-shadow: 0 4px 20px rgba(0,0,0,0.3); 
            height: 56px; 
            padding: 0;">
    <div class="container-fluid" style="padding: 0 20px;">
        
       
<button class="btn btn-sm text-white d-lg-none me-2" onclick="toggleSidebar()" 
        style="background: rgba(255,255,255,0.08); border: none; width: 38px; height: 38px; border-radius: 8px; transition: all 0.2s; cursor: pointer;">
    <i class="fas fa-bars fs-5"></i>
</button>
        
        <!-- Logo y nombre de la empresa -->
      
        
        <!-- Menú de usuario a la derecha -->
        <div class="d-flex align-items-center">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" 
                       role="button" data-bs-toggle="dropdown" 
                       style="color: #e8f5e9; padding: 6px 12px; border-radius: 8px; transition: all 0.2s; background: rgba(255,255,255,0.05);">
                        <div style="width: 30px; height: 30px; background: linear-gradient(135deg, rgba(129, 199, 132, 0.2), rgba(46, 125, 50, 0.2)); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 8px; border: 1px solid rgba(129, 199, 132, 0.2);">
                            <i class="fas fa-user-circle" style="color: #81c784; font-size: 16px;"></i>
                        </div>
                        <span style="font-weight: 500; font-size: 14px;">{{ auth()->user()->name }}</span>
                        <i class="fas fa-chevron-down ms-2" style="font-size: 11px; color: #81c784;"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" 
                        style="background: linear-gradient(180deg, #0f2e1a, #0a2415); 
                               border: 1px solid rgba(129, 199, 132, 0.15);
                               border-radius: 12px;
                               box-shadow: 0 8px 30px rgba(0,0,0,0.4);
                               padding: 8px 0;
                               min-width: 200px;
                               margin-top: 8px;">
                        <li>
                            <a class="dropdown-item" href="#" 
                               style="color: #c8e6c9; padding: 10px 20px; transition: all 0.2s; border-radius: 6px; margin: 2px 6px;">
                                <i class="fas fa-cog me-2" style="color: #81c784; width: 18px;"></i> 
                                Configuración
                            </a>
                        </li>
                        <li><hr class="dropdown-divider" style="border-color: rgba(129, 199, 132, 0.1); margin: 4px 12px;"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item" 
                                        style="color: #ef9a9a; padding: 10px 20px; transition: all 0.2s; border-radius: 6px; margin: 2px 6px; width: 100%; text-align: left; border: none; background: transparent;">
                                    <i class="fas fa-sign-out-alt me-2" style="color: #ef9a9a; width: 18px;"></i> 
                                    Cerrar Sesión
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<style>
    .navbar {
        z-index: 1030 !important;
    }
    
    .logo {
        height: 38px;
        width: auto;
        object-fit: contain;
        filter: brightness(0) invert(1);
        transition: all 0.3s ease;
    }
    
    .logo:hover {
        transform: scale(1.02);
    }
    
    /* Estilos para el dropdown */
    .dropdown-item:hover {
        background: rgba(46, 125, 50, 0.15) !important;
        color: #ffffff !important;
        transform: translateX(4px);
    }
    
    .dropdown-item:active {
        background: rgba(46, 125, 50, 0.25) !important;
    }
    
    /* Botón hamburguesa hover */
    .navbar .btn:hover {
        background: rgba(255,255,255,0.15) !important;
    }
</style>

