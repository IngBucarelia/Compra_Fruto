<!-- resources/views/components/footer.blade.php -->
<footer style="background: linear-gradient(90deg, #0a2415 0%, #1a4a2a 50%, #0a2415 100%); 
               border-top: 2px solid rgba(76, 175, 80, 0.15);
               padding: 10px 0 8px 0;
               flex-shrink: 0;
               width: 100%;
               box-shadow: 0 -4px 20px rgba(0,0,0,0.15);
               margin-top: auto;
               position: relative;
               bottom: 0;
               left: 0;
               right: 0;">
    <div class="container-fluid" style="padding: 0 20px; width: 100%; max-width: 100%;">
        
        <!-- Fila 1: Logo, Contacto y Año -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center" style="width: 100%; gap: 6px;">
            
            <!-- Logo y nombre -->
            <div class="d-flex align-items-center">
                <div style="width: 30px; height: 30px; background: linear-gradient(135deg, #2e7d32, #1b5e20); border-radius: 8px; display: flex; align-items: center; justify-content: center; margin-right: 10px; flex-shrink: 0;">
                    <i class="fas fa-leaf" style="color: #a5d6a7; font-size: 13px;"></i>
                </div>
                <span style="color: #e8f5e9; font-weight: 600; font-size: 13px; letter-spacing: 0.3px; white-space: nowrap;">
                    Palmas Oleaginosas <span style="color: #81c784;">Bucarelia</span> SAS
                </span>
            </div>
            
            <!-- Contacto -->
            <div class="d-flex flex-wrap align-items-center gap-2 gap-md-4 justify-content-center">
                <div class="d-flex align-items-center" style="color: #a5d6a7; font-size: 11px;">
                    <i class="fas fa-phone me-2" style="color: #81c784; font-size: 12px;"></i>
                    <span>+57 (7) 123-4567</span>
                </div>
                <div class="d-flex align-items-center" style="color: #a5d6a7; font-size: 11px;">
                    <i class="fas fa-envelope me-2" style="color: #81c784; font-size: 12px;"></i>
                    <span>info@palmasbucarelia.com</span>
                </div>
                <div class="d-flex align-items-center" style="color: #a5d6a7; font-size: 11px;">
                    <i class="fas fa-map-marker-alt me-2" style="color: #81c784; font-size: 12px;"></i>
                    <span>Barrancabermeja, Santander</span>
                </div>
            </div>
            
            <!-- Año -->
            <div style="color: #81c784; font-size: 11px; font-weight: 300; white-space: nowrap;">
                <i class="far fa-copyright me-1"></i> {{ date('Y') }}
            </div>
        </div>
        
        <!-- Línea decorativa -->
        <div style="width: 100%; height: 1px; background: linear-gradient(90deg, transparent, rgba(76, 175, 80, 0.12), transparent); margin: 4px 0 3px 0;"></div>
        
        <!-- Fila 2: Versión y estado -->
        <div class="d-flex justify-content-center align-items-center gap-3 flex-wrap">
            <span style="color: #81c784; font-size: 10px; opacity: 0.4;">
                <i class="fas fa-code me-1"></i> v2.0.1
            </span>
            <span style="color: #81c784; font-size: 10px; opacity: 0.25;">|</span>
            <span style="color: #81c784; font-size: 10px; opacity: 0.4;">
                <i class="fas fa-circle me-1" style="color: #4caf50; font-size: 6px;"></i> Sistema Operativo
            </span>
            <span style="color: #81c784; font-size: 10px; opacity: 0.25;">|</span>
            <span style="color: #81c784; font-size: 10px; opacity: 0.4;">
                <i class="fas fa-leaf me-1" style="color: #4caf50; font-size: 10px;"></i> AgroTech
            </span>
        </div>
    </div>
</footer>

<style>
    /* =============================================
       FOOTER - ESTILOS GLOBALES
    ============================================= */
    footer {
        width: 100% !important;
        max-width: 100% !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
        border-radius: 0 !important;
        display: block !important;
    }
    
    footer .container-fluid {
        width: 100% !important;
        max-width: 100% !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
        padding-left: 20px !important;
        padding-right: 20px !important;
    }
    
    /* Efectos hover */
    footer .d-flex.align-items-center:hover {
        color: #e8f5e9 !important;
        transition: color 0.2s ease;
    }
    
    footer .d-flex.align-items-center:hover i {
        color: #a5d6a7 !important;
    }
    
    /* =============================================
       RESPONSIVE
    ============================================= */
    @media (max-width: 768px) {
        footer .container-fluid {
            padding-left: 15px !important;
            padding-right: 15px !important;
        }
        
        footer .d-flex.flex-column.flex-md-row {
            flex-direction: column !important;
            text-align: center;
            gap: 4px !important;
        }
        
        footer .d-flex.flex-wrap.align-items-center {
            justify-content: center;
            gap: 4px !important;
        }
        
        footer .d-flex.align-items-center {
            justify-content: center;
        }
        
        footer .d-flex.justify-content-center.align-items-center.gap-3 {
            flex-wrap: wrap;
            gap: 2px !important;
        }
        
        footer span {
            font-size: 9px !important;
        }
        
        footer .d-flex.align-items-center span {
            font-size: 10px !important;
        }
    }
    
    @media (max-width: 480px) {
        footer .container-fluid {
            padding-left: 10px !important;
            padding-right: 10px !important;
        }
        
        footer .d-flex.flex-wrap.align-items-center {
            flex-direction: column;
            gap: 2px !important;
        }
    }
</style>