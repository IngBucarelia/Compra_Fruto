<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#1a4a2a">
    <title>@yield('title', 'Compra Fruto - Palmas Oleaginosas Bucarelia')</title>
    
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <style>
        /* =============================================
           RESET Y ESTRUCTURA BASE
        ============================================= */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html, body { height: 100%; margin: 0; padding: 0; }
        
        body {
            padding-top: 56px;
            padding-bottom: 60px;
            background-image: url('{{ asset('images/fondo.webp') }}');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
        }
        
        /* =============================================
           APP WRAPPER
        ============================================= */
        .app-wrapper {
            display: flex;
            min-height: calc(100vh - 56px - 60px);
            position: relative;
        }
        
        /* =============================================
           SIDEBAR - z-index: 1001 (encima del overlay)
        ============================================= */
        .sidebar {
            position: fixed !important;
            top: 56px !important;
            left: 0 !important;
            width: 280px !important;
            height: calc(100vh - 56px - 60px) !important;
            overflow-y: auto !important;
            background: linear-gradient(180deg, #0a2415 0%, #0f2e1a 30%, #1a4a2a 70%, #0f2e1a 100%) !important;
            box-shadow: 4px 0 25px rgba(0, 0, 0, 0.3) !important;
            z-index: 1001 !important;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
            transform: translateX(0) !important;
        }
        
        .sidebar::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-track { background: rgba(255, 255, 255, 0.03); }
        .sidebar::-webkit-scrollbar-thumb { background: rgba(129, 199, 132, 0.25); border-radius: 4px; }
        .sidebar::-webkit-scrollbar-thumb:hover { background: rgba(129, 199, 132, 0.4); }
        
        /* =============================================
           CONTENIDO
        ============================================= */
        .content-area {
            flex: 1;
            margin-left: 280px;
            padding: 20px;
            overflow-y: auto;
            min-height: calc(100vh - 56px - 60px);
            transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        /* =============================================
           OVERLAY - z-index: 1000 (detrás del sidebar)
        ============================================= */
        .sidebar-overlay {
            display: none !important;
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            bottom: 0 !important;
            background: rgba(0, 0, 0, 0.6) !important;
            z-index: 1000 !important;
            backdrop-filter: blur(4px) !important;
        }
        .sidebar-overlay.active {
            display: block !important;
        }
        
        /* =============================================
           FOOTER
        ============================================= */
        footer {
            position: fixed !important;
            bottom: 0 !important;
            left: 0 !important;
            right: 0 !important;
            width: 100% !important;
            z-index: 1050 !important;
            background: linear-gradient(90deg, #0a2415 0%, #1a4a2a 50%, #0a2415 100%) !important;
            border-top: 2px solid rgba(76, 175, 80, 0.15) !important;
            padding: 6px 0 !important;
            box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.3) !important;
            height: 60px !important;
            display: flex !important;
            align-items: center !important;
        }
        footer .container-fluid {
            width: 100% !important;
            max-width: 100% !important;
            padding: 0 20px !important;
            margin: 0 !important;
        }
        
        /* =============================================
           RESPONSIVE - MÓVIL
        ============================================= */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%) !important;
                height: calc(100vh - 56px - 60px) !important;
                top: 56px !important;
            }
            
            .sidebar.mobile-open {
                transform: translateX(0) !important;
            }
            
            .content-area {
                margin-left: 0 !important;
                padding: 15px;
            }
        }
        
        /* =============================================
           ESTILOS DEL MENÚ
        ============================================= */
        .sidebar-item.active {
            background: rgba(46, 125, 50, 0.2);
            border-radius: 10px;
            box-shadow: inset 3px 0 0 #4caf50;
        }
        
        .sidebar-link {
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            border-radius: 10px;
            cursor: pointer;
            position: relative;
        }
        
        .sidebar-link:hover {
            background: rgba(255, 255, 255, 0.06);
            transform: translateX(4px);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
        }
        
        .sidebar-link[aria-expanded="true"] .fa-chevron-down {
            transform: rotate(180deg);
        }
        .sidebar-link .fa-chevron-down {
            transition: transform 0.3s ease;
        }
        
        .sidebar-submenu {
            border-left: 2px solid rgba(129, 199, 132, 0.15);
            transition: all 0.3s ease;
        }
        .sidebar-submenu .sidebar-link {
            border-radius: 8px;
            font-size: 13px;
            color: #a5d6a7 !important;
        }
        .sidebar-submenu .sidebar-link:hover {
            background: rgba(255, 255, 255, 0.04);
            transform: translateX(2px);
            color: #ffffff !important;
        }
        .sidebar-submenu .sidebar-item.active > .sidebar-link {
            background: rgba(46, 125, 50, 0.15);
            box-shadow: inset 2px 0 0 #4caf50;
            color: #ffffff !important;
        }
        .sidebar-submenu .sidebar-submenu .sidebar-link {
            font-size: 12.5px;
            padding: 6px 12px;
            color: #a5d6a7 !important;
        }
        .sidebar-submenu .sidebar-submenu .sidebar-link:hover {
            background: rgba(255, 255, 255, 0.03);
            color: #e8f5e9 !important;
        }
        
        .mobile-close-btn {
            display: none !important;
        }
        @media (max-width: 768px) {
            .mobile-close-btn {
                display: flex !important;
                align-items: center;
                justify-content: center;
            }
        }
    </style>
</head>
<body>

    <!-- APP BAR -->
    @auth
        @include('components.app-bar')
    @endauth

    <!-- WRAPPER -->
    <div class="app-wrapper">
        
        <!-- SIDEBAR - PRIMERO (z-index: 1001) -->
        @auth
            <div class="sidebar" id="mainSidebar">
                @include('components.slider')
            </div>
        @endauth
        
        <!-- OVERLAY - DESPUÉS DEL SIDEBAR (z-index: 1000) -->
        <div class="sidebar-overlay" onclick="closeSidebar()"></div>

        <!-- CONTENIDO -->
        <div class="content-area">
            <div class="container-fluid">
                @yield('content')
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <footer>
        <div class="container-fluid" style="width:100% !important; max-width:100% !important; padding:0 20px !important; margin:0 !important;">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center" style="width:100%; gap:2px;">
                <div class="d-flex align-items-center">
                    <div style="width:24px;height:24px;background:linear-gradient(135deg,#2e7d32,#1b5e20);border-radius:6px;display:flex;align-items:center;justify-content:center;margin-right:8px;flex-shrink:0;">
                        <i class="fas fa-leaf" style="color:#a5d6a7;font-size:11px;"></i>
                    </div>
                    <span style="color:#e8f5e9;font-weight:600;font-size:11px;white-space:nowrap;">
                        Palmas Oleaginosas <span style="color:#81c784;">Bucarelia</span> SAS
                    </span>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-1 gap-md-3 justify-content-center">
                    <div class="d-flex align-items-center" style="color:#a5d6a7;font-size:10px;">
                        <i class="fas fa-phone me-1" style="color:#81c784;font-size:10px;"></i>
                        <span>+57 (7) 123-4567</span>
                    </div>
                    <div class="d-flex align-items-center" style="color:#a5d6a7;font-size:10px;">
                        <i class="fas fa-envelope me-1" style="color:#81c784;font-size:10px;"></i>
                        <span>info@palmasbucarelia.com</span>
                    </div>
                    <div class="d-flex align-items-center" style="color:#a5d6a7;font-size:10px;">
                        <i class="fas fa-map-marker-alt me-1" style="color:#81c784;font-size:10px;"></i>
                        <span>Barrancabermeja</span>
                    </div>
                </div>
                <div style="color:#81c784;font-size:10px;font-weight:300;white-space:nowrap;">
                    <i class="far fa-copyright me-1"></i> {{ date('Y') }}
                </div>
            </div>
            <div style="width:100%;height:1px;background:linear-gradient(90deg,transparent,rgba(76,175,80,0.08),transparent);margin:2px 0;"></div>
            <div class="d-flex justify-content-center align-items-center gap-2 flex-wrap">
                <span style="color:#81c784;font-size:8px;opacity:0.4;"><i class="fas fa-code me-1"></i> v2.0.1</span>
                <span style="color:#81c784;font-size:8px;opacity:0.25;">|</span>
                <span style="color:#81c784;font-size:8px;opacity:0.4;"><i class="fas fa-circle me-1" style="color:#4caf50;font-size:4px;"></i> AgroTech</span>
            </div>
        </div>
    </footer>

    <!-- SCRIPTS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function() {
                navigator.serviceWorker.register('/service-worker.js')
                    .then(function(reg) { console.log('✅ SW registrado con éxito:', reg); })
                    .catch(function(err) { console.log('❌ SW error:', err); });
            });
        }
    </script>

    <!-- SCRIPT DEL SIDEBAR -->
    <script>
        function isMobile() { return window.innerWidth <= 768; }
        
        function openSidebar() {
            const sidebar = document.getElementById('mainSidebar');
            const overlay = document.querySelector('.sidebar-overlay');
            if (sidebar) { sidebar.classList.add('mobile-open'); }
            if (overlay) { overlay.classList.add('active'); }
            document.body.style.overflow = 'hidden';
        }
        
        function closeSidebar() {
            const sidebar = document.getElementById('mainSidebar');
            const overlay = document.querySelector('.sidebar-overlay');
            if (sidebar) { sidebar.classList.remove('mobile-open'); }
            if (overlay) { overlay.classList.remove('active'); }
            document.body.style.overflow = '';
        }
        
        function toggleSidebar() {
            const sidebar = document.getElementById('mainSidebar');
            if (sidebar && sidebar.classList.contains('mobile-open')) {
                closeSidebar();
            } else {
                openSidebar();
            }
        }
        
        window.openSidebar = openSidebar;
        window.closeSidebar = closeSidebar;
        window.toggleSidebar = toggleSidebar;
        
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('mainSidebar');
            const overlay = document.querySelector('.sidebar-overlay');
            if (sidebar) { sidebar.classList.remove('mobile-open'); }
            if (overlay) { overlay.classList.remove('active'); }
            document.body.style.overflow = '';
            
            document.addEventListener('click', function(e) {
                const sidebar = document.getElementById('mainSidebar');
                const isMobile = window.innerWidth <= 768;
                if (isMobile && sidebar && sidebar.classList.contains('mobile-open')) {
                    const isClickInside = sidebar.contains(e.target);
                    const isHamburger = e.target.closest('[onclick="toggleSidebar()"]') || 
                                       e.target.closest('.navbar-toggler');
                    if (!isClickInside && !isHamburger) {
                        closeSidebar();
                    }
                }
            });
        });
    </script>

    @stack('scripts')
</body>
</html>